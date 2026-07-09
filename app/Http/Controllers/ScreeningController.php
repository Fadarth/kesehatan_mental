<?php

namespace App\Http\Controllers;

use App\Services\ScreeningService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ScreeningController extends Controller
{
    protected ScreeningService $screeningService;

    public function __construct(ScreeningService $screeningService)
    {
        $this->screeningService = $screeningService;
    }

    public function submit(Request $request): JsonResponse
    {
        $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|integer',
            'answers.*.intensity' => 'required|integer|between:0,3',
        ]);


        $questions = $request->input('questions');
        $answers = $request->input('answers');

        $result = $this->screeningService->processScreening($questions, $answers);

        return response()->json([
            'status' => 'success',
            'message' => 'Screening processed successfully.',
            'data' => $result
        ]);
    }
}
