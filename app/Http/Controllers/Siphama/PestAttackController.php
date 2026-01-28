<?php

namespace App\Http\Controllers\Siphama;

use App\Models\Regency;
use App\Models\Village;
use App\Models\District;
use App\Models\PestType;
use App\Models\PestAttack;
use App\Models\PlantingArea;
use Illuminate\Http\Request;
use App\Models\ObservationPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PestAttackController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = PestAttack::with(['plantingArea.village', 'plantingArea.regency', 'pestType', 'observationPeriod'])
                ->select('pest_attacks.*');

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('observation_date', function($row) {
                    return $row->observation_date->format('d/m/Y');
                })
                ->addColumn('observation_month_name', function($row) {
                    return $row->observation_month_name;
                })
                ->addColumn('location', function($row) {
                    $plantingArea = $row->plantingArea;
                    if (!$plantingArea) return '-';
                    
                    $villageName = $plantingArea->village->name ?? null;
                    $regencyName = $plantingArea->regency->name ?? null;
                    
                    if ($villageName && $regencyName) {
                        return $villageName . ', ' . $regencyName;
                    }
                    return $regencyName ?? $villageName ?? '-';
                })
                ->addColumn('pest_name', function($row) {
                    return $row->pestType->name ?? '-';
                })
                ->addColumn('total_remaining_display', function($row) {
                    return number_format($row->total_remaining, 2) . ' Ha';
                })
                ->addColumn('total_new_display', function($row) {
                    return number_format($row->total_new, 2) . ' Ha';
                })
                ->addColumn('total_final_display', function($row) {
                    return number_format($row->total_final, 2) . ' Ha';
                })
                ->addColumn('total_attack_display', function($row) {
                    return number_format($row->total_attack_area, 2) . ' Ha';
                })
                ->addColumn('intensity_badge', function($row) {
                    $color = match($row->severity_level) {
                        'ringan' => 'info',
                        'sedang' => 'warning',
                        'berat' => 'danger',
                        'puso' => 'dark',
                        'waspada' => 'secondary',
                        default => 'secondary'
                    };
                    return '<span class="badge bg-label-'.$color.'">'.ucfirst($row->severity_level ?? '-').'</span>';
                })
                ->addColumn('action', function($row) {
                    $editUrl = route('attacks.edit', $row->id);
                    $deleteUrl = route('attacks.destroy', $row->id);
                    return '
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="'.$editUrl.'"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                <a class="dropdown-item text-danger delete-btn" href="javascript:void(0);" data-url="'.$deleteUrl.'"><i class="bx bx-trash me-1"></i> Delete</a>
                            </div>
                        </div>';
                })
                ->rawColumns(['intensity_badge', 'action'])
                ->make(true);
        }

        $totalReports = PestAttack::count();
        $totalAlertArea = PestAttack::sum('alert_area');
        $totalControlledArea = PestAttack::sum('controlled_area');
        $totalAttackArea = PestAttack::sum('total_attack_area');

        return view('siphama.attacks.index', compact('totalReports', 'totalAlertArea', 'totalControlledArea','totalAttackArea' ));
    }

    public function create()
    {
        $activePeriods = ObservationPeriod::where('is_active', true)->get();
        // Assuming current user context for location filtering
        $user = Auth::user();
        
        $provinces = DB::table('provinces')->where('id', '33')->get(); // Jateng scope
        
        // Initial lists based on user scope
        $regencies = $user->regency_id 
            ? Regency::where('id', $user->regency_id)->get() 
            : Regency::where('province_id', '33')->get();
            
        return view('siphama.attacks.create', compact('activePeriods', 'provinces', 'regencies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'planting_area_id' => 'required|exists:planting_areas,id',
            'pest_type_id' => 'required|exists:pest_types,id',
            'observation_period_id' => 'required|exists:observation_periods,id',
            'observation_date' => 'required|date',
            'observation_month' => 'required|integer|min:1|max:12',
            
            // SISA SERANGAN
            'remaining_light' => 'nullable|numeric|min:0',
            'remaining_moderate' => 'nullable|numeric|min:0',
            'remaining_severe' => 'nullable|numeric|min:0',
            'remaining_puso' => 'nullable|numeric|min:0',
            
            // TAMBAH SERANGAN
            'new_light' => 'nullable|numeric|min:0',
            'new_moderate' => 'nullable|numeric|min:0',
            'new_severe' => 'nullable|numeric|min:0',
            'new_puso' => 'nullable|numeric|min:0',
            
            // KEADAAN AKHIR
            'controlled_area' => 'nullable|numeric|min:0',
            'harvested_area' => 'nullable|numeric|min:0',
            'alert_area' => 'nullable|numeric|min:0',
            'final_light' => 'nullable|numeric|min:0',
            'final_moderate' => 'nullable|numeric|min:0',
            'final_severe' => 'nullable|numeric|min:0',
            'final_puso' => 'nullable|numeric|min:0',
            'total_attack_area' => 'nullable|numeric|min:0',
            
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // $plantingArea = PlantingArea::findOrFail($validated['planting_area_id']);

            $plantingArea = null;

            if (!empty($validated['planting_area_id'])) {
                $plantingArea = PlantingArea::find($validated['planting_area_id']);
            }
            
            // Determine max intensity category
            $intensity = 'ringan';
            if (($validated['final_puso'] ?? 0) > 0) $intensity = 'puso';
            elseif (($validated['final_severe'] ?? 0) > 0) $intensity = 'berat';
            elseif (($validated['final_moderate'] ?? 0) > 0) $intensity = 'sedang';

            $attack = PestAttack::create([
                'planting_area_id' => $validated['planting_area_id'],
                'pest_type_id' => $validated['pest_type_id'],
                'observation_period_id' => $validated['observation_period_id'],
                'observation_date' => $validated['observation_date'],
                'observation_month' => $validated['observation_month'],
                
                // SISA SERANGAN
                'remaining_light' => $validated['remaining_light'] ?? 0,
                'remaining_moderate' => $validated['remaining_moderate'] ?? 0,
                'remaining_severe' => $validated['remaining_severe'] ?? 0,
                'remaining_puso' => $validated['remaining_puso'] ?? 0,
                
                // TAMBAH SERANGAN
                'new_light' => $validated['new_light'] ?? 0,
                'new_moderate' => $validated['new_moderate'] ?? 0,
                'new_severe' => $validated['new_severe'] ?? 0,
                'new_puso' => $validated['new_puso'] ?? 0,
                
                // KEADAAN AKHIR
                'controlled_area' => $validated['controlled_area'] ?? 0, // terkendali
                'harvested_area' => $validated['harvested_area'] ?? 0, // panen
                'alert_area' => $validated['alert_area'] ?? 0, // waspada
                'final_light' => $validated['final_light'] ?? 0, 
                'final_moderate' => $validated['final_moderate'] ?? 0,
                'final_severe' => $validated['final_severe'] ?? 0,
                'final_puso' => $validated['final_puso'] ?? 0,
                'total_attack_area' => $validated['total_attack_area'] ?? 0, // total luas serangan
                
                'severity_level' => $intensity,
                'notes' => $validated['notes'],
                'data_source' => 'manual',
                'created_by' => Auth::id()
            ]);
            
            // Validate totals using model method
            $validation = $attack->validateTotals();
            if ($validation !== true) {
                DB::rollBack();
                return back()->withInput()->withErrors(['validation' => $validation]);
            }

            DB::commit();

            return redirect()->route('attacks.index')->with('success', 'Data serangan berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving pest attack: ' . $e->getMessage());
            return back()->withInput()->withErrors(['msg' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $pestAttack = PestAttack::with('plantingArea.village.district.regency')->findOrFail($id);
        $activePeriods = ObservationPeriod::where('is_active', true)->get();
        // Include the period of the attack even if inactive now
        if (!$activePeriods->contains('id', $pestAttack->observation_period_id)) {
            $period = ObservationPeriod::find($pestAttack->observation_period_id);
            if ($period) $activePeriods->push($period);
        }

        $user = Auth::user();
        $regencies = $user->regency_id 
            ? Regency::where('id', $user->regency_id)->get() 
            : Regency::where('province_id', '33')->get();

        // Pre-load dependent data for the form
        $plantingArea = $pestAttack->plantingArea;
        $selectedDistrictId = $plantingArea->district_id ?? null;
        $selectedRegencyId = $plantingArea->regency_id ?? null;
        $selectedVillageId = $plantingArea->village_id ?? null;

        $districts = $selectedRegencyId ? District::where('regency_id', $selectedRegencyId)->get() : collect();
        $villages = $selectedDistrictId ? Village::where('district_id', $selectedDistrictId)->get() : collect();
        
        $plantingAreas = PlantingArea::with(['commodity', 'variety'])
            ->where('village_id', $selectedVillageId)
            ->where('observation_period_id', $pestAttack->observation_period_id)
            ->get();
        
        // Ensure the current planting area is in the list (e.g. if logic changes)
        if (!$plantingAreas->contains('id', $pestAttack->planting_area_id)) {
            $plantingAreas->push($plantingArea);
        }

        return view('siphama.attacks.edit', compact(
            'pestAttack', 'activePeriods', 'regencies', 'districts', 'villages', 'plantingAreas'
        ));
    }

    public function update(Request $request, $id)
    {
        $pestAttack = PestAttack::findOrFail($id);

        $validated = $request->validate([
            'planting_area_id' => 'required|exists:planting_areas,id',
            'pest_type_id' => 'required|exists:pest_types,id',
            'observation_period_id' => 'required|exists:observation_periods,id',
            'observation_date' => 'required|date',
            'observation_month' => 'required|integer|min:1|max:12',
            
            // SISA SERANGAN
            'remaining_light' => 'nullable|numeric|min:0',
            'remaining_moderate' => 'nullable|numeric|min:0',
            'remaining_severe' => 'nullable|numeric|min:0',
            'remaining_puso' => 'nullable|numeric|min:0',
            
            // TAMBAH SERANGAN
            'new_light' => 'nullable|numeric|min:0',
            'new_moderate' => 'nullable|numeric|min:0',
            'new_severe' => 'nullable|numeric|min:0',
            'new_puso' => 'nullable|numeric|min:0',
            
            // KEADAAN AKHIR
            'controlled_area' => 'nullable|numeric|min:0',
            'harvested_area' => 'nullable|numeric|min:0',
            'alert_area' => 'nullable|numeric|min:0',
            'final_light' => 'nullable|numeric|min:0',
            'final_moderate' => 'nullable|numeric|min:0',
            'final_severe' => 'nullable|numeric|min:0',
            'final_puso' => 'nullable|numeric|min:0',
            'total_attack_area' => 'nullable|numeric|min:0',
            
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Determine max intensity category
            $intensity = 'ringan';
            if (($validated['final_puso'] ?? 0) > 0) $intensity = 'puso';
            elseif (($validated['final_severe'] ?? 0) > 0) $intensity = 'berat';
            elseif (($validated['final_moderate'] ?? 0) > 0) $intensity = 'sedang';

            $pestAttack->update([
                'planting_area_id' => $validated['planting_area_id'],
                'pest_type_id' => $validated['pest_type_id'],
                'observation_period_id' => $validated['observation_period_id'],
                'observation_date' => $validated['observation_date'],
                'observation_month' => $validated['observation_month'],
                
                // SISA SERANGAN
                'remaining_light' => $validated['remaining_light'] ?? 0,
                'remaining_moderate' => $validated['remaining_moderate'] ?? 0,
                'remaining_severe' => $validated['remaining_severe'] ?? 0,
                'remaining_puso' => $validated['remaining_puso'] ?? 0,
                
                // TAMBAH SERANGAN
                'new_light' => $validated['new_light'] ?? 0,
                'new_moderate' => $validated['new_moderate'] ?? 0,
                'new_severe' => $validated['new_severe'] ?? 0,
                'new_puso' => $validated['new_puso'] ?? 0,
                
                // KEADAAN AKHIR
                'controlled_area' => $validated['controlled_area'] ?? 0,
                'harvested_area' => $validated['harvested_area'] ?? 0,
                'alert_area' => $validated['alert_area'] ?? 0,
                'final_light' => $validated['final_light'] ?? 0,
                'final_moderate' => $validated['final_moderate'] ?? 0,
                'final_severe' => $validated['final_severe'] ?? 0,
                'final_puso' => $validated['final_puso'] ?? 0,
                'total_attack_area' => $validated['total_attack_area'] ?? 0,
                
                'severity_level' => $intensity,
                'notes' => $validated['notes'],
            ]);
            
            // Validate totals using model method
            $validation = $pestAttack->validateTotals();
            if ($validation !== true) {
                DB::rollBack();
                return back()->withInput()->withErrors(['validation' => $validation]);
            }

            DB::commit();

            return redirect()->route('attacks.index')->with('success', 'Data serangan berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating pest attack: ' . $e->getMessage());
            return back()->withInput()->withErrors(['msg' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $pestAttack = PestAttack::findOrFail($id);
            $pestAttack->delete();
            return redirect()->route('attacks.index')->with('success', 'Data serangan berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['msg' => 'Gagal menghapus data.']);
        }
    }

    // AJAX Endpoints
    public function getDistricts($regencyId)
    {
        return District::where('regency_id', $regencyId)->get();
    }

    public function getVillages($districtId)
    {
        return Village::where('district_id', $districtId)->get();
    }

    public function getPlantingAreas(Request $request)
    {
        $user = Auth::user();
        
        $query = PlantingArea::with(['commodity', 'variety'])
            ->where('village_id', $request->village_id);
            
        if ($request->observation_period_id) {
            $query->where('observation_period_id', $request->observation_period_id);
        }

        return $query->get();
    }
    
    // Search Pest Types (Select2 AJAX)
    public function searchPestTypes(Request $request)
    {
        $search = $request->term;
        $query = PestType::where('name', 'LIKE', "%{$search}%");
        
        // If editing, exclude current if needed? No.
        
        $pests = $query->limit(20)->get(['id', 'name as text']);
            
        return response()->json(['results' => $pests]);
    }
}