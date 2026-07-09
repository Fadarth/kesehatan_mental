<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationCategory;
use App\Services\EducationCategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationCategoryController extends Controller
{
    public function __construct(
        private readonly EducationCategoryService $categoryService
    ) {}

    public function index(): View
    {
        $categories = EducationCategory::withCount('articles')->latest()->get();

        return view('admin.education.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:education_categories,name',
        ]);

        $this->categoryService->store($validatedData);

        return back()->with('success', 'Kategori edukasi berhasil ditambahkan.');
    }

    public function update(Request $request, EducationCategory $category): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:education_categories,name,' . $category->id,
        ]);

        $this->categoryService->update($category, $validatedData);

        return back()->with('success', 'Kategori edukasi berhasil diperbarui.');
    }

    public function destroy(EducationCategory $category): RedirectResponse
    {
        if ($category->articles()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki artikel edukasi.');
        }

        $this->categoryService->delete($category);

        return back()->with('success', 'Kategori edukasi berhasil dihapus.');
    }
}
