<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    protected ArticleService $articleService;

    public function __construct(ArticleService $articleService)
    {
        $this->articleService = $articleService;
    }

    public function index()
    {
        $articles = $this->articleService->getAllArticles();
        return view('admin.articles.index', compact('articles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:artikel,tips',
            'excerpt' => 'required|string|max:500',
            'content'         => 'required_if:category,artikel|nullable|string',
            'thumbnail_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_published' => 'boolean'
        ]);

        $imageFile = $request->file('thumbnail_image');
        $this->articleService->createArticle($validated, $imageFile);

        return redirect()->back()->with('success', 'Artikel berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|in:artikel,tips',
            'excerpt' => 'sometimes|required|string|max:500',
            'content'         => 'required_if:category,artikel|nullable|string',
            'thumbnail_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_published' => 'boolean'
        ]);

        $imageFile = $request->file('thumbnail_image');
        $this->articleService->updateArticle($id, $validated, $imageFile);

        return redirect()->back()->with('success', 'Artikel berhasil diperbarui!');
    }
}