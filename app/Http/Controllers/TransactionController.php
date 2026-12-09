<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['account', 'category'])->where('user_id', $request->user()->id);
        if ($request->filled('type')) $query->where('type', $request->string('type'));
        if ($request->filled('search')) $query->where('name', 'like', '%' . $request->string('search') . '%');
        $transactions = $query->latest('transaction_date')->latest('id')->paginate(15)->withQueryString();
        return view('transactions.index', compact('transactions'));
    }

    public function create(Request $request)
    {
        $userId = $request->user()->id;
        return view('transactions.form', [
            'transaction' => null,
            'accounts' => Account::where('user_id', $userId)->where('is_active', true)->get(),
            'categories' => Category::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $userId))->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateTransaction($request);
        unset($data['attachment']);
        DB::transaction(function () use ($request, $data) {
            $data['user_id'] = $request->user()->id;
            $data['tags'] = $request->filled('tags') ? array_map('trim', explode(',', $request->tags)) : null;
            $transaction = Transaction::create($data);
            $this->applyAccountBalance($transaction, 1);
            if ($request->hasFile('attachment')) {
                $transaction->update(['attachment' => $request->file('attachment')->store('transaction-attachments', 'local')]);
            }
        });
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
        $userId = $request->user()->id;
        return view('transactions.form', [
            'transaction' => $transaction,
            'accounts' => Account::where('user_id', $userId)->where('is_active', true)->get(),
            'categories' => Category::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $userId))->get(),
        ]);
    }

    public function update(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
        $data = $this->validateTransaction($request);
        $upload = $data['attachment'] ?? null;
        unset($data['attachment']);
        $oldAttachment = $transaction->attachment;
        DB::transaction(function () use ($request, $transaction, $data) {
            $this->applyAccountBalance($transaction, -1);
            $data['tags'] = $request->filled('tags') ? array_map('trim', explode(',', $request->tags)) : null;
            $transaction->update($data);
            if ($request->hasFile('attachment')) {
                $transaction->update(['attachment' => $request->file('attachment')->store('transaction-attachments', 'local')]);
            }
            $this->applyAccountBalance($transaction, 1);
        });
        if ($upload && $oldAttachment) {
            Storage::disk('local')->delete($oldAttachment);
        }
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
        $attachment = $transaction->attachment;
        DB::transaction(function () use ($transaction) {
            $this->applyAccountBalance($transaction, -1);
            $transaction->delete();
        });
        if ($attachment) {
            Storage::disk('local')->delete($attachment);
        }
        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validateTransaction(Request $request): array
    {
        $userId = $request->user()->id;
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'type' => ['required', Rule::in(['income', 'expense', 'transfer', 'savings'])],
            'account_id' => ['required', Rule::exists('accounts', 'id')->where(fn ($q) => $q->where('user_id', $userId)->whereNull('deleted_at'))],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where(function ($query) use ($userId) {
                    $query->whereNull('user_id')->orWhere('user_id', $userId);
                })),
            ],
            'transfer_account_id' => [
                'nullable',
                'required_if:type,transfer',
                'different:account_id',
                Rule::exists('accounts', 'id')->where(fn ($q) => $q->where('user_id', $userId)->whereNull('deleted_at')),
            ],
            'transaction_date' => ['required', 'date'],
            'transaction_time' => ['nullable'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'tags' => ['nullable', 'string', 'max:500'],
            'is_recurring' => ['nullable', 'boolean'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);
    }

    private function applyAccountBalance(Transaction $transaction, int $direction): void
    {
        $ids = array_filter([$transaction->account_id, $transaction->transfer_account_id]);
        $accounts = Account::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        $account = $accounts->get($transaction->account_id);
        if (!$account || (int) $account->user_id !== (int) $transaction->user_id) {
            throw ValidationException::withMessages(['account_id' => 'Akun transaksi tidak valid.']);
        }
        $amount = (string) $transaction->amount;
        if ($transaction->type === 'income') {
            $direction > 0 ? $account->increment('balance', $amount) : $account->decrement('balance', $amount);
        } elseif (in_array($transaction->type, ['expense', 'savings'], true)) {
            $direction > 0 ? $account->decrement('balance', $amount) : $account->increment('balance', $amount);
        } elseif ($transaction->type === 'transfer') {
            $direction > 0 ? $account->decrement('balance', $amount) : $account->increment('balance', $amount);
            $to = $accounts->get($transaction->transfer_account_id);
            if (!$to || (int) $to->user_id !== (int) $transaction->user_id) {
                throw ValidationException::withMessages(['transfer_account_id' => 'Akun tujuan tidak valid.']);
            }
            $direction > 0 ? $to->increment('balance', $amount) : $to->decrement('balance', $amount);
        }
    }
}
