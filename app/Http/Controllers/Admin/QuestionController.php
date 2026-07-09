<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionCategory;
use App\Models\Question;
use App\Services\QuestionService;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    protected QuestionService $questionService;

    public function __construct(QuestionService $questionService)
    {
        $this->questionService = $questionService;
    }

    public function index($categoryId)
    {
        $category = QuestionCategory::findOrFail($categoryId);

        $questions = $this->questionService->getQuestionsByCategory($categoryId);

        return view('admin.questions.index', compact('category', 'questions'));
    }

    public function store(Request $request, $categoryId)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:500',
            'type' => 'required|in:positive,negative',
            'sort_order' => 'required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $this->questionService->createQuestion($categoryId, $validated);

        return redirect()->back()->with('success', 'Pertanyaan berhasil ditambahkan ke kategori ini!');
    }

    public function update(Request $request, $categoryId, $questionId)
    {
        $validated = $request->validate([
            'text' => 'sometimes|required|string|max:500',
            'type' => 'sometimes|required|in:positive,negative',
            'sort_order' => 'sometimes|required|integer|min:1',
            'is_active' => 'boolean'
        ]);

        $this->questionService->updateQuestion($questionId, $validated);

        return redirect()->back()->with('success', 'Pertanyaan berhasil diubah!');
    }
}
