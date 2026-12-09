<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Services\BudgetSpendingCalculator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    public function index(Request $request, BudgetSpendingCalculator $spendingCalculator)
    {
        $userId = $request->user()->id;
        $budgets = Budget::with('category')->where('user_id', $userId)->latest()->get();
        $spentByBudget = $spendingCalculator->totals($budgets, $userId);
        $budgets->each(function ($budget) use ($spentByBudget) {
            $budget->spent = (float) ($spentByBudget[$budget->id] ?? '0.00');
            $budget->percentage = (float) $budget->amount > 0 ? round($budget->spent / (float) $budget->amount * 100, 1) : 0;
        });
        $categories = Category::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $userId))->where('type', 'expense')->get();
        $editing = $request->filled('edit')
            ? Budget::where('user_id', $userId)->findOrFail($request->integer('edit'))
            : null;
        return view('budgets.index', compact('budgets', 'categories', 'editing'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where(fn ($q) => $q->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', $request->user()->id)))],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'period' => ['required', Rule::in(['weekly', 'monthly', 'yearly', 'custom'])],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);
        $data['user_id'] = $request->user()->id;
        Budget::create($data);
        return back()->with('success', 'Anggaran berhasil ditambahkan.');
    }

    public function update(Request $request, Budget $budget)
    {
        abort_unless($budget->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where(fn ($q) => $q->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', $request->user()->id)))],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'period' => ['required', Rule::in(['weekly', 'monthly', 'yearly', 'custom'])],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);
        $budget->update($data);
        return back()->with('success', 'Anggaran berhasil diperbarui.');
    }

    public function destroy(Request $request, Budget $budget)
    {
        abort_unless($budget->user_id === $request->user()->id, 403);
        $budget->delete();
        return back()->with('success', 'Anggaran berhasil dihapus.');
    }
}
