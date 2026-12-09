<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $accounts = Account::where('user_id', $userId)->latest()->get();
        $editing = $request->filled('edit')
            ? Account::where('user_id', $userId)->findOrFail($request->integer('edit'))
            : null;
        return view('accounts.index', compact('accounts', 'editing'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['cash', 'bank', 'ewallet', 'deposit', 'investment'])],
            'currency' => ['required', 'string', 'size:3'],
            'balance' => ['required', 'numeric', 'min:0'],
        ]);
        $data['user_id'] = $request->user()->id;
        $data['opening_balance'] = $data['balance'];
        Account::create($data);
        return back()->with('success', 'Akun berhasil ditambahkan.');
    }

    public function update(Request $request, Account $account)
    {
        abort_unless($account->user_id === $request->user()->id, 403);
        $account->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['cash', 'bank', 'ewallet', 'deposit', 'investment'])],
            'currency' => ['required', 'string', 'size:3'],
        ]));
        return back()->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, Account $account)
    {
        abort_unless($account->user_id === $request->user()->id, 403);
        $hasTransactions = Transaction::where('user_id', $request->user()->id)
            ->where(fn ($query) => $query
                ->where('account_id', $account->id)
                ->orWhere('transfer_account_id', $account->id))
            ->exists();
        if ($hasTransactions) {
            $account->update(['is_active' => false]);
            return back()->with('success', 'Akun diarsipkan agar riwayat transaksinya tetap utuh.');
        }
        $account->delete();
        return back()->with('success', 'Akun berhasil dihapus.');
    }
}
