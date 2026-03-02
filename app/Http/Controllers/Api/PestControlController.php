<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PestControl;

class PestControlController extends Controller
{
    public function index(Request $request)
    {
        $query = PestControl::with(['pestAttack.village', 'pestAttack.district', 'pestAttack.pestType']);

        // Filter by user's district via pestAttack directly
        if ($request->user()->district_id) {
            $query->whereHas('pestAttack', function($q) use ($request) {
                $q->where('district_id', $request->user()->district_id);
            });
        }

        return response()->json($query->orderBy('control_date', 'desc')->paginate(20));
    }

    public function show($id)
    {
        return PestControl::with([
            'pestAttack.plantingArea.village',
            'pestAttack.plantingArea.commodity',
            'pestAttack.pestType',
            'pesticides',
            'documents'
        ])->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pest_attack_id' => 'required|exists:pest_attacks,id',
            'control_date' => 'required|date',
            'control_method_description' => 'required|string',
            
            // Areas
            'pesticide_chemical_area' => 'nullable|numeric|min:0',
            'pesticide_biological_area' => 'nullable|numeric|min:0',
            'eradication_area' => 'nullable|numeric|min:0',
            'other_method_area' => 'nullable|numeric|min:0',

            // Methods
            'eradication_method' => 'nullable|string',
            'other_method' => 'nullable|string',

            // Cost & Effectiveness
            'cost' => 'nullable|numeric|min:0',
            'effectiveness_percentage' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = $request->user()->id;

        $control = PestControl::create($validated);

        return response()->json($control, 201);
    }

    public function update(Request $request, $id)
    {
        $control = PestControl::findOrFail($id);

        if ($control->created_by !== $request->user()->id) {
            // return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'pest_attack_id' => 'required|exists:pest_attacks,id',
            'control_date' => 'required|date',
            'control_method_description' => 'required|string',
            
            // Areas
            'pesticide_chemical_area' => 'nullable|numeric|min:0',
            'pesticide_biological_area' => 'nullable|numeric|min:0',
            'eradication_area' => 'nullable|numeric|min:0',
            'other_method_area' => 'nullable|numeric|min:0',

            // Methods
            'eradication_method' => 'nullable|string',
            'other_method' => 'nullable|string',

            // Cost & Effectiveness
            'cost' => 'nullable|numeric|min:0',
            'effectiveness_percentage' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        // Reset status to submitted if it was in revision
        if ($control->status === PestControl::STATUS_REVISION) {
            $validated['status'] = PestControl::STATUS_SUBMITTED;
            $validated['rejection_note'] = null;
            $validated['approved_by_district'] = null;
            $validated['approved_by_regency'] = null;
            $validated['approved_by_lab'] = null;
            $validated['approved_by_province'] = null;
            $validated['approved_at'] = null;
        }

        $control->update($validated);

        return response()->json($control);
    }

    public function destroy(Request $request, $id)
    {
        $control = PestControl::findOrFail($id);

        if ($control->created_by !== $request->user()->id) {
            // return response()->json(['message' => 'Unauthorized'], 403);
        }

        $control->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
