<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('reports')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:100'],
        ]);

        $category = Category::create([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?: 'bi-tag',
        ]);

        ActivityLog::record(
            Auth::id(),
            'CATEGORY_CREATED',
            "Created item category \"{$category->name}\"."
        );

        return back()->with('success', "Category \"{$category->name}\" created successfully.");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:100'],
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?: 'bi-tag',
        ]);

        ActivityLog::record(
            Auth::id(),
            'CATEGORY_UPDATED',
            "Updated item category \"{$category->name}\"."
        );

        return back()->with('success', "Category \"{$category->name}\" updated successfully.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->reports()->exists()) {
            return back()->with('error', "Category \"{$category->name}\" cannot be deleted because it is used by existing reports.");
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::record(
            Auth::id(),
            'CATEGORY_DELETED',
            "Deleted unused item category \"{$name}\"."
        );

        return back()->with('success', "Category \"{$name}\" deleted successfully.");
    }
}
