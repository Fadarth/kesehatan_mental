<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\QuestionCategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected QuestionCategoryService $categoryService;

    public function __construct(QuestionCategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }


    public function index()
    {
        $categories = $this->categoryService->getAllCategories();
        return view('admin.categories.index', compact('categories'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $this->categoryService->createCategory($validated);

        return redirect()->back()->with('success', 'Kategori Pertanyaan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'sort_order' => 'sometimes|required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $this->categoryService->updateCategory($id, $validated);

        return redirect()->back()->with('success', 'Kategori Pertanyaan berhasil diubah!');
    }
}
