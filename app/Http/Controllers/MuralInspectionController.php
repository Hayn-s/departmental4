<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MuralInspectionController extends Controller
{
    public function index()
    {
        $inspections = MuralInspection::latest('inspection_date')
            ->paginate(10);

        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        return view('inspections.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateInspection($request);

        $validated['follow_up_priority'] = $this->calculatePriority(
            $validated['condition'],
            $validated['affected_area_percent']
        );

        // Assign the authenticated administrator as the creator.
        $request->user()->muralInspections()->create($validated);

        return redirect()->route('inspections.index')
            ->with('success', 'Inspection added successfully.');
    }

    public function show(MuralInspection $inspection)
    {
        return view('inspections.show', compact('inspection'));
    }

    public function edit(MuralInspection $inspection)
    {
        return view('inspections.edit', compact('inspection'));
    }

    public function update(Request $request, MuralInspection $inspection)
    {
        $validated = $this->validateInspection($request, $inspection);

        $validated['follow_up_priority'] = $this->calculatePriority(
            $validated['condition'],
            $validated['affected_area_percent']
        );

        $inspection->update($validated);

        return redirect()->route('inspections.index')
            ->with('success', 'Inspection updated successfully.');
    }

    public function destroy(MuralInspection $inspection)
    {
        $inspection->delete();

        return redirect()->route('inspections.index')
            ->with('success', 'Inspection deleted successfully.');
    }

    private function validateInspection(
        Request $request,
        ?MuralInspection $inspection = null
    ): array {
        $request->merge([
            'mural_code' => strtoupper(trim((string) $request->mural_code)),
        ]);

        // Prevent duplicate mural codes on the same inspection date.
        $uniqueRule = Rule::unique('mural_inspections', 'mural_code')
            ->where('inspection_date', $request->inspection_date);

        if ($inspection) {
            $uniqueRule->ignore($inspection->id);
        }

        return $request->validate([
            'mural_code' => [
                'required',
                'string',
                'max:50',
                $uniqueRule,
            ],
            'mural_name' => 'required|string|max:255',
            'site_type' => [
                'required',
                Rule::in([
                    'Park',
                    'School',
                    'Public Market',
                    'Community Center',
                ]),
            ],
            'inspection_date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'condition' => 'required|in:Good,Faded,Peeling,Damaged',
            'affected_area_percent' => 'required|integer|min:0|max:100',
            'inspection_notes' => 'required|string',
        ], [
            'mural_code.unique' =>
                'An inspection for this mural already exists on the selected date.',
        ]);
    }

    private function calculatePriority(
        string $condition,
        int $affectedArea
    ): string {
        // Evaluate urgent conditions first.
        if ($condition === 'Damaged' || $affectedArea >= 50) {
            return 'Urgent';
        }

        // Evaluate scheduled conditions second.
        if ($condition === 'Peeling' || $affectedArea >= 20) {
            return 'Scheduled';
        }

        return 'Routine';
    }
}