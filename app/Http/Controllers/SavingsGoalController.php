<?php

namespace App\Http\Controllers;

use App\Models\SavingsContribution;
use App\Models\SavingsGoal;
use App\Models\SavingStreak;
use Brick\Math\BigDecimal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SavingsGoalController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $goals = SavingsGoal::where('user_id', $userId)->latest()->get();
        $editing = $request->filled('edit')
            ? SavingsGoal::where('user_id', $userId)->findOrFail($request->integer('edit'))
            : null;
        return view('saving-goals.index', compact('goals', 'editing'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:50'],
            'target_amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
        ]);
        $data['user_id'] = $request->user()->id;
        SavingsGoal::create($data);
        return back()->with('success', 'Target tabungan berhasil dibuat.');
    }

    public function update(Request $request, SavingsGoal $savingGoal)
    {
        abort_unless($savingGoal->user_id === $request->user()->id, 403);
        $savingGoal->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:50'],
            'target_amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'deadline' => ['nullable', 'date'],
        ]));
        return back()->with('success', 'Target tabungan berhasil diperbarui.');
    }

    public function destroy(Request $request, SavingsGoal $savingGoal)
    {
        abort_unless($savingGoal->user_id === $request->user()->id, 403);
        $savingGoal->delete();
        return back()->with('success', 'Target tabungan berhasil dihapus.');
    }

    public function contribute(Request $request, SavingsGoal $savingGoal)
    {
        abort_unless($savingGoal->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'type' => ['required', 'in:deposit,withdrawal'],
            'contribution_date' => ['required', 'date', 'before_or_equal:'.now($request->user()->timezone)->toDateString()],
        ]);
        DB::transaction(function () use ($request, $savingGoal, $data) {
            $goal = SavingsGoal::whereKey($savingGoal->id)->lockForUpdate()->firstOrFail();
            $amount = BigDecimal::of($data['amount'])->toScale(2);
            $currentAmount = BigDecimal::of($goal->current_amount);
            if ($data['type'] === 'withdrawal' && $amount->isGreaterThan($currentAmount)) {
                throw ValidationException::withMessages(['amount' => 'Jumlah penarikan melebihi saldo target tabungan.']);
            }

            $contribution = SavingsContribution::create([
                'user_id' => $request->user()->id,
                'savings_goal_id' => $goal->id,
                'amount' => (string) $amount,
                'type' => $data['type'],
                'contribution_date' => $data['contribution_date'],
            ]);
            if ($data['type'] === 'deposit') {
                $currentAmount = $currentAmount->plus($amount);
                $minimum = (string) ($request->user()->setting?->minimum_saving_streak ?? '10000.00');
                if ($amount->isGreaterThanOrEqualTo($minimum)) {
                    $streak = SavingStreak::where('user_id', $request->user()->id)
                        ->where('activity_date', $data['contribution_date'])
                        ->first();
                    if ($streak) {
                        $streak->increment('amount', (string) $amount);
                    } else {
                        SavingStreak::create([
                            'user_id' => $request->user()->id,
                            'activity_date' => $data['contribution_date'],
                            'amount' => (string) $amount,
                            'savings_contribution_id' => $contribution->id,
                        ]);
                    }
                }
            } else {
                $currentAmount = $currentAmount->minus($amount);
            }
            $goal->update([
                'current_amount' => (string) $currentAmount,
                'is_completed' => $currentAmount->isGreaterThanOrEqualTo(BigDecimal::of($goal->target_amount)),
            ]);
        });
        return back()->with('success', 'Kontribusi tabungan berhasil disimpan.');
    }
}
