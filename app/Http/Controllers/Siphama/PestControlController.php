<?php

namespace App\Http\Controllers\Siphama;

use App\Models\Pesticide;
use App\Models\PestAttack;
use App\Models\PestControl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PestControlController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = PestControl::with(['pestAttack.plantingArea.village', 'pestAttack.plantingArea.regency', 'pestAttack.pestType'])
                ->select('pest_controls.*');

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('control_date', function($row) {
                    return $row->control_date ? $row->control_date->format('d/m/Y') : '-';
                })
                ->addColumn('location', function($row) {
                    $plantingArea = $row->pestAttack->plantingArea ?? null;
                    if (!$plantingArea) return '-';
                    
                    $villageName = $plantingArea->village->name ?? null;
                    $regencyName = $plantingArea->regency->name ?? null;
                    
                    if ($villageName && $regencyName) {
                        return $villageName . ', ' . $regencyName;
                    }
                    return $regencyName ?? $villageName ?? '-';
                })
                ->addColumn('pest_name', function($row) {
                    return $row->pestAttack->pestType->name ?? '-';
                })
                ->addColumn('total_control_display', function($row) {
                    return number_format($row->total_control_area, 2) . ' Ha';
                })
                ->addColumn('cost_display', function($row) {
                    return 'Rp ' . number_format($row->cost, 0, ',', '.');
                })
                ->addColumn('effectiveness_display', function($row) {
                    return $row->effectiveness_percentage ? $row->effectiveness_percentage . '%' : '-';
                })
                ->addColumn('action', function($row) {
                    $editUrl = route('controls.edit', $row->id);
                    $deleteUrl = route('controls.destroy', $row->id);
                    return '
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="'.$editUrl.'"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                <a class="dropdown-item text-danger delete-btn" href="javascript:void(0);" data-url="'.$deleteUrl.'"><i class="bx bx-trash me-1"></i> Delete</a>
                            </div>
                        </div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $totalReports = PestControl::count();
        $totalArea = PestControl::sum('pesticide_chemical_area') + 
                     PestControl::sum('pesticide_biological_area') + 
                     PestControl::sum('eradication_area') + 
                     PestControl::sum('other_method_area');
        $totalCost = PestControl::sum('cost');
        $avgEffectiveness = PestControl::where('effectiveness_percentage', '>', 0)->avg('effectiveness_percentage');

        return view('siphama.controls.index', compact('totalReports', 'totalArea', 'totalCost', 'avgEffectiveness'));
    }

    public function create()
    {
        // Get attacks that still have uncontrolled area
        $availableAttacks = PestAttack::with(['plantingArea.village', 'pestType', 'observationPeriod'])
            ->whereRaw('(remaining_light + remaining_moderate + remaining_severe + remaining_puso + 
                        new_light + new_moderate + new_severe + new_puso - 
                        controlled_area - harvested_area) > 0')
            ->get();

        return view('siphama.controls.create', compact('availableAttacks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pest_attack_id' => 'required|exists:pest_attacks,id',
            'control_date' => 'required|date',
            
            // Control methods
            'pesticide_chemical_area' => 'nullable|numeric|min:0',
            'pesticide_biological_area' => 'nullable|numeric|min:0',
            'eradication_area' => 'nullable|numeric|min:0',
            'other_method_area' => 'nullable|numeric|min:0',
            'total_method' => 'nullable',
            
            // Details
            'control_method_description' => 'nullable|string',
            'eradication_method' => 'nullable|string',
            'other_method' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
            'effectiveness_percentage' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $control = PestControl::create([
                'pest_attack_id' => $validated['pest_attack_id'],
                'control_date' => $validated['control_date'],
                'pesticide_chemical_area' => $validated['pesticide_chemical_area'] ?? 0,
                'pesticide_biological_area' => $validated['pesticide_biological_area'] ?? 0,
                'eradication_area' => $validated['eradication_area'] ?? 0,
                'other_method_area' => $validated['other_method_area'] ?? 0,
                'total_method' => $validated['total_method'] ?? 0,
                'control_method_description' => $validated['control_method_description'],
                'eradication_method' => $validated['eradication_method'],
                'other_method' => $validated['other_method'],
                'cost' => $validated['cost'] ?? 0,
                'effectiveness_percentage' => $validated['effectiveness_percentage'],
                'notes' => $validated['notes'],
                'created_by' => Auth::id(),
            ]);
            
            // Validate areas using model method
            $validation = $control->validateAreas();
            if ($validation !== true) {
                DB::rollBack();
                return back()->withInput()->withErrors(['validation' => $validation]);
            }

            DB::commit();

            return redirect()->route('controls.index')->with('success', 'Data pengendalian berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving pest control: ' . $e->getMessage());
            return back()->withInput()->withErrors(['msg' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $pestControl = PestControl::with(['pestAttack.plantingArea.village', 'pestAttack.pestType'])->findOrFail($id);
        
        // Get available attacks (including current one)
        $availableAttacks = PestAttack::with(['plantingArea.village', 'pestType', 'observationPeriod'])
            ->where('id', $pestControl->pest_attack_id)
            ->orWhereRaw('(remaining_light + remaining_moderate + remaining_severe + remaining_puso + 
                          new_light + new_moderate + new_severe + new_puso - 
                          controlled_area - harvested_area) > 0')
            ->get();
        
        return view('siphama.controls.edit', compact('pestControl', 'availableAttacks'));
    }

    public function update(Request $request, $id)
    {
        $control = PestControl::findOrFail($id);
        
        $validated = $request->validate([
            'pest_attack_id' => 'required|exists:pest_attacks,id',
            'control_date' => 'required|date',
            
            // Control methods
            'pesticide_chemical_area' => 'nullable|numeric|min:0',
            'pesticide_biological_area' => 'nullable|numeric|min:0',
            'eradication_area' => 'nullable|numeric|min:0',
            'other_method_area' => 'nullable|numeric|min:0',
            
            // Details
            'control_method_description' => 'nullable|string',
            'eradication_method' => 'nullable|string',
            'other_method' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
            'effectiveness_percentage' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $control->update([
                'pest_attack_id' => $validated['pest_attack_id'],
                'control_date' => $validated['control_date'],
                'pesticide_chemical_area' => $validated['pesticide_chemical_area'] ?? 0,
                'pesticide_biological_area' => $validated['pesticide_biological_area'] ?? 0,
                'eradication_area' => $validated['eradication_area'] ?? 0,
                'other_method_area' => $validated['other_method_area'] ?? 0,
                'control_method_description' => $validated['control_method_description'],
                'eradication_method' => $validated['eradication_method'],
                'other_method' => $validated['other_method'],
                'cost' => $validated['cost'] ?? 0,
                'effectiveness_percentage' => $validated['effectiveness_percentage'],
                'notes' => $validated['notes'],
            ]);
            
            // Validate areas
            $validation = $control->validateAreas();
            if ($validation !== true) {
                DB::rollBack();
                return back()->withInput()->withErrors(['validation' => $validation]);
            }

            DB::commit();
            return redirect()->route('controls.index')->with('success', 'Data diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['msg' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $control = PestControl::findOrFail($id);
            $control->delete();
            return redirect()->route('controls.index')->with('success', 'Data dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['msg' => 'Gagal menghapus data.']);
        }
    }

    // AJAX: Get attack details
    public function getAttackDetails($id)
    {
        $attack = PestAttack::with(['plantingArea', 'pestType'])->findOrFail($id);
        
        $availableArea = ($attack->remaining_light + $attack->remaining_moderate + 
                         $attack->remaining_severe + $attack->remaining_puso +
                         $attack->new_light + $attack->new_moderate + 
                         $attack->new_severe + $attack->new_puso) -
                         $attack->controlled_area - $attack->harvested_area;
        
        return response()->json([
            'pest_name' => $attack->pestType->name,
            'location' => $attack->plantingArea->village->name ?? '-',
            'total_attack' => $attack->total_remaining + $attack->total_new,
            'available_area' => max(0, $availableArea),
            'planting_area' => $attack->plantingArea->total_area,
        ]);
    }
}