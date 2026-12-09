<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $categories = Category::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $userId))->orderBy('type')->orderBy('name')->get();
        $editing = $request->filled('edit')
            ? Category::where('user_id', $userId)->findOrFail($request->integer('edit'))
            : null;
        return view('categories.index', compact('categories', 'editing'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);
        $data['user_id'] = $request->user()->id;
        Category::create($data);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        abort_unless($category->user_id === $request->user()->id, 403);
        $category->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]));
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category)
    {
        abort_unless($category->user_id === $request->user()->id, 403);
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
