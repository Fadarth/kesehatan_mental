<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationArticle;
use App\Models\EducationCategory;
use App\Services\EducationArticleService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationArticleController extends Controller
{
    public function __construct(
        private readonly EducationArticleService $articleService
    ) {}

    public function index(): View
    {
        $articles = EducationArticle::with('category')->latest()->get();
        $categories = EducationCategory::all();
        return view('admin.education.articles.index', compact('articles', 'categories'));
    }

    public function create(): View
    {
        $categories = EducationCategory::all();

        return view('admin.education.articles.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'education_category_id' => 'required|exists:education_categories,id',
            'title'                 => 'required|string|max:255',
            'subtitle'              => 'nullable|string|max:255',
            'content'               => 'required|string',
            'image'                 => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $this->articleService->store($validatedData);

        return redirect()->route('admin.education.articles.index')
            ->with('success', 'Education article created successfully.');
    }

    public function edit(EducationArticle $article): View
    {
        $categories = EducationCategory::all();

        return view('admin.education.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, EducationArticle $article): RedirectResponse
    {
        $validatedData = $request->validate([
            'education_category_id' => 'required|exists:education_categories,id',
            'title'                 => 'required|string|max:255',
            'subtitle'              => 'nullable|string|max:255',
            'content'               => 'required|string',
            'image'                 => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $this->articleService->update($article, $validatedData);

        return redirect()->route('admin.education.articles.index')
            ->with('success', 'Education article updated successfully.');
    }

    public function destroy(EducationArticle $article): RedirectResponse
    {
        $this->articleService->delete($article);

        return redirect()->route('admin.education.articles.index')
            ->with('success', 'Education article deleted successfully.');
    }
}
