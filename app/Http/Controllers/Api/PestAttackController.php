<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PestAttack;

class PestAttackController extends Controller
{
    public function index(Request $request)
    {
        $query = PestAttack::with(['plantingArea', 'village', 'district', 'regency', 'commodity', 'varieties', 'pestType', 'observationPeriod']);

        // Filter by user's district
        if ($request->user()->district_id) {
            $query->where('district_id', $request->user()->district_id);
        }

        return response()->json($query->orderBy('observation_date', 'desc')->paginate(20));
    }

    public function show($id)
    {
        return PestAttack::with([
            'plantingArea', 
            'village', 
            'district', 
            'regency', 
            'commodity', 
            'varieties', 
            'pestType', 
            'observationPeriod', 
            'pestControls', 
            'documents'
        ])->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'planting_area_id' => 'nullable|exists:planting_areas,id',
            'regency_id' => 'required|exists:regencies,id',
            'district_id' => 'required|exists:districts,id',
            'village_id' => 'required|exists:villages,id',
            'commodity_id' => 'required|exists:commodities,id',
            'variety_ids' => 'nullable|array',
            'variety_ids.*' => 'exists:varieties,id',
            'pest_type_id' => 'required|exists:pest_types,id',
            'observation_period_id' => 'required|exists:observation_periods,id',
            'observation_date' => 'required|date',
            // Detailed Fields
            'remaining_light' => 'nullable|numeric|min:0',
            'remaining_moderate' => 'nullable|numeric|min:0',
            'remaining_severe' => 'nullable|numeric|min:0',
            'remaining_puso' => 'nullable|numeric|min:0',
            'new_light' => 'nullable|numeric|min:0',
            'new_moderate' => 'nullable|numeric|min:0',
            'new_severe' => 'nullable|numeric|min:0',
            'new_puso' => 'nullable|numeric|min:0',
            'controlled_area' => 'nullable|numeric|min:0',
            'harvested_area' => 'nullable|numeric|min:0',
            'alert_area' => 'nullable|numeric|min:0',
            'final_light' => 'nullable|numeric|min:0',
            'final_moderate' => 'nullable|numeric|min:0',
            'final_severe' => 'nullable|numeric|min:0',
            'final_puso' => 'nullable|numeric|min:0',
            'total_attack_area' => 'required|numeric|min:0',
            'total_area' => 'required|numeric|min:0', // Luas Hamparan
            'notes' => 'nullable|string',
        ]);
        
        $validated['created_by'] = $request->user()->id;
        $validated['status'] = PestAttack::STATUS_SUBMITTED;
        
        // Month
        $validated['observation_month'] = date('n', strtotime($validated['observation_date']));

        $attack = PestAttack::create($validated);
        
        if (!empty($validated['variety_ids'])) {
            $attack->varieties()->sync($validated['variety_ids']);
        }

        return response()->json($attack, 201);
    }

    public function update(Request $request, $id)
    {
        $attack = PestAttack::findOrFail($id);

        // Ensure user owns the data or has permission (optional, based on reqs)
        if ($attack->created_by !== $request->user()->id) {
             // return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'planting_area_id' => 'nullable|exists:planting_areas,id',
            'regency_id' => 'required|exists:regencies,id',
            'district_id' => 'required|exists:districts,id',
            'village_id' => 'required|exists:villages,id',
            'commodity_id' => 'required|exists:commodities,id',
            'variety_ids' => 'nullable|array',
            'variety_ids.*' => 'exists:varieties,id',
            'pest_type_id' => 'required|exists:pest_types,id',
            'observation_period_id' => 'required|exists:observation_periods,id',
            'observation_date' => 'required|date',
            // Detailed Fields
            'remaining_light' => 'nullable|numeric|min:0',
            'remaining_moderate' => 'nullable|numeric|min:0',
            'remaining_severe' => 'nullable|numeric|min:0',
            'remaining_puso' => 'nullable|numeric|min:0',
            'new_light' => 'nullable|numeric|min:0',
            'new_moderate' => 'nullable|numeric|min:0',
            'new_severe' => 'nullable|numeric|min:0',
            'new_puso' => 'nullable|numeric|min:0',
            'controlled_area' => 'nullable|numeric|min:0',
            'harvested_area' => 'nullable|numeric|min:0',
            'alert_area' => 'nullable|numeric|min:0',
            'final_light' => 'nullable|numeric|min:0',
            'final_moderate' => 'nullable|numeric|min:0',
            'final_severe' => 'nullable|numeric|min:0',
            'final_puso' => 'nullable|numeric|min:0',
            'total_attack_area' => 'required|numeric|min:0',
            'total_area' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);
        
        $validated['observation_month'] = date('n', strtotime($validated['observation_date']));

        // Reset status to submitted if it was in revision
        if ($attack->status === PestAttack::STATUS_REVISION) {
            $validated['status'] = PestAttack::STATUS_SUBMITTED;
            $validated['rejection_note'] = null;
            $validated['approved_by_district'] = null;
            $validated['approved_by_regency'] = null;
            $validated['approved_by_lab'] = null;
            $validated['approved_by_province'] = null;
            $validated['approved_at'] = null;
        }

        $attack->update($validated);
        
        if (isset($validated['variety_ids'])) {
            $attack->varieties()->sync($validated['variety_ids']);
        }

        return response()->json($attack);
    }

    public function destroy(Request $request, $id)
    {
        $attack = PestAttack::findOrFail($id);
        
        // Check ownership
        if ($attack->created_by !== $request->user()->id) {
            // return response()->json(['message' => 'Unauthorized'], 403);
        }

        $attack->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
