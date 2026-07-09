<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CounselingCenterService;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    protected CounselingCenterService $counselingService;

    public function __construct(CounselingCenterService $counselingService)
    {
        $this->counselingService = $counselingService;
    }

    public function index()
    {
        $centers = $this->counselingService->getAllCenters();
        return view('admin.consultations.index', compact('centers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rating' => 'nullable|numeric|between:0,5',
            'review_count' => 'nullable|integer|min:0',
            'psychologist_name' => 'nullable|string|max:255',
            'address' => 'required|string',
            'contact' => 'required|string|max:50',
            'operational_hours' => 'required|string|max:255',
            'services' => 'required|string',
            'suitable_for' => 'required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $this->counselingService->createCenter($validated);

        return redirect()->back()->with('success', 'Tempat Konsultasi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'rating' => 'nullable|numeric|between:0,5',
            'review_count' => 'nullable|integer|min:0',
            'psychologist_name' => 'nullable|string|max:255',
            'address' => 'sometimes|required|string',
            'contact' => 'sometimes|required|string|max:50',
            'operational_hours' => 'sometimes|required|string|max:255',
            'services' => 'sometimes|required|string',
            'suitable_for' => 'sometimes|required|string|max:255',
            'is_active' => 'boolean'
        ]);

        $this->counselingService->updateCenter($id, $validated);

        return redirect()->back()->with('success', 'Data Tempat Konsultasi berhasil diperbarui!');
    }
}
