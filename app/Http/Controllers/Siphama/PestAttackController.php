<?php

namespace App\Http\Controllers\Siphama;

use App\Models\Regency;
use App\Models\Village;
use App\Models\District;
use App\Models\PestType;
use App\Models\PestAttack;
use App\Models\PlantingArea;
use App\Models\Commodity;
use App\Models\Variety;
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
            $user = Auth::user();
            $query = PestAttack::with(['plantingArea.village', 'plantingArea.regency', 'pestType', 'observationPeriod'])
                ->select('pest_attacks.*');

            // Role-based filtering
            if ($user->role && $user->role->name == 'penyuluh') {
                if ($user->district_id) {
                    $query->where('district_id', $user->district_id);
                }
                if ($user->village_id) {
                    $query->where('village_id', $user->village_id);
                }
            }
            
            // Approval Flow Filtering
            if ($user->role) {
                if ($user->role->name == 'admin_kecamatan') {
                    // Admin Kec sees submitted and approved_district (history)
                    $query->whereIn('status', [
                        PestAttack::STATUS_SUBMITTED,
                        PestAttack::STATUS_APPROVED_DISTRICT,
                        PestAttack::STATUS_REVISION
                    ]);
                        
                    // Filter by their district
                    if ($user->district_id) {
                        $query->where('district_id', $user->district_id);
                    }
                }
                elseif ($user->role->name == 'admin_kabkota') {
                    $query->where(function($q) {
                        $q->where('status', PestAttack::STATUS_APPROVED_DISTRICT)
                          ->orWhere('status', PestAttack::STATUS_APPROVED_REGENCY)
                          ->orWhere('status', PestAttack::STATUS_REVISION);
                    });
                     // Filter by regency if assigned
                    if ($user->regency_id) {
                        $query->where('regency_id', $user->regency_id);
                    }
                }
                elseif ($user->role->name == 'admin_karisidenan') {
                     $query->where(function($q) {
                        $q->where('status', PestAttack::STATUS_APPROVED_REGENCY)
                          ->orWhere('status', PestAttack::STATUS_APPROVED_LAB)
                          ->orWhere('status', PestAttack::STATUS_REVISION);
                    });
                }
                elseif ($user->role->name == 'admin_provinsi') {
                     $query->where(function($q) {
                        $q->where('status', PestAttack::STATUS_APPROVED_LAB)
                          ->orWhere('status', PestAttack::STATUS_APPROVED_PROVINCE)
                          ->orWhere('status', PestAttack::STATUS_APPROVED)
                          ->orWhere('status', PestAttack::STATUS_REVISION);
                    });
                }
                $query->orderBy('id','desc');
            }

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('observation_date', function($row) {
                    return $row->observation_date->format('d/m/Y');
                })
                ->addColumn('observation_month_name', function($row) {
                    return $row->observation_month_name;
                })
                ->addColumn('location', function($row) {
                    // Try direct location fields first
                    $villageName = null;
                    $regencyName = null;
                    
                    if ($row->village_id) {
                        $villageName = \App\Models\Village::find($row->village_id)?->name;
                    }
                    if ($row->regency_id) {
                        $regencyName = \App\Models\Regency::find($row->regency_id)?->name;
                    }
                    
                    // Fallback to plantingArea
                    if (!$villageName && !$regencyName && $row->plantingArea) {
                        $villageName = $row->plantingArea->village->name ?? null;
                        $regencyName = $row->plantingArea->regency->name ?? null;
                    }
                    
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
                ->addColumn('action', function($row) {
                    $editUrl = route('attacks.edit', $row->id);
                    $deleteUrl = route('attacks.destroy', $row->id);
                    $approveUrl = route('attacks.approve', $row->id);
                    $rejectUrl = route('attacks.reject', $row->id);
                    $user = Auth::user();
                    $role = $user->role->name ?? '';

                    $canApprove = false;
                    if ($role == 'admin_kecamatan' && $row->status == \App\Models\PestAttack::STATUS_SUBMITTED) $canApprove = true;
                    if ($role == 'admin_kabkota' && $row->status == \App\Models\PestAttack::STATUS_APPROVED_DISTRICT) $canApprove = true;
                    if ($role == 'admin_karisidenan' && $row->status == \App\Models\PestAttack::STATUS_APPROVED_REGENCY) $canApprove = true;
                    if ($role == 'admin_provinsi' && $row->status == \App\Models\PestAttack::STATUS_APPROVED_LAB) $canApprove = true;

                    $canEdit = true;
                    $canDelete = true;
                    
                    // Logic: Jika sudah disetujui (status bukan submitted/revision), gabisa edit/hapus
                    // Kecuali Super Admin dan Admin Provinsi
                    $isApproved = !in_array($row->status, [\App\Models\PestAttack::STATUS_SUBMITTED, \App\Models\PestAttack::STATUS_REVISION]);
                    $isSuperOrProv = in_array($role, ['superadmin', 'admin_provinsi']);

                    if ($isApproved && !$isSuperOrProv) {
                        $canEdit = false;
                        $canDelete = false;
                    }

                    $actions = '<div class="d-flex gap-1">';
                    
                    if ($canApprove) {
                        $actions .= '<a class="btn btn-icon btn-sm btn-success" href="'.$approveUrl.'" title="Setujui"><i class="bx bx-check"></i></a>';
                        $actions .= '<a class="btn btn-icon btn-sm btn-warning reject-btn" href="javascript:void(0);" data-url="'.$rejectUrl.'" data-bs-toggle="modal" data-bs-target="#rejectModal" onclick="setRejectUrl(\''.$rejectUrl.'\')" title="Tolak"><i class="bx bx-x"></i></a>';
                    }

                    $detailUrl = route('attacks.show', $row->id);
                    // Jika tidak bisa edit (sudah disetujui & bukan superadmin), tampilkan tombol Detail/Lihat
                    if (!$canEdit) {
                        $actions .= '<a class="btn btn-icon btn-sm btn-secondary" href="'.$detailUrl.'" title="Detail"><i class="bx bx-eye"></i></a>';
                    }

                    if ($canEdit) {
                        $actions .= '<a class="btn btn-icon btn-sm btn-info" href="'.$editUrl.'" title="Edit"><i class="bx bx-edit-alt"></i></a>';
                    }
                    if ($canDelete) {
                        $actions .= '<a class="btn btn-icon btn-sm btn-danger delete-btn" href="javascript:void(0);" data-url="'.$deleteUrl.'" title="Hapus"><i class="bx bx-trash"></i></a>';
                    }
                    
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action', 'status_badge'])
                ->addColumn('status_badge', function($row) {
                    $status = '<span class="badge bg-label-'.$row->status_badge.'">'.$row->status_label.'</span>';
                    
                    $color = match($row->severity_level) {
                        'ringan' => 'info',
                        'sedang' => 'warning',
                        'berat' => 'danger',
                        'puso' => 'dark',
                        'waspada' => 'secondary',
                        default => 'secondary'
                    };
                    $intensity = '<span class="badge bg-label-'.$color.' ms-1">'.ucfirst($row->severity_level ?? '-').'</span>';
                    
                    return $status . '<br>' . $intensity;
                })
                ->make(true);
        }

        $totalReports = PestAttack::count();
        $totalAlertArea = PestAttack::sum('alert_area');
        $totalControlledArea = PestAttack::sum('controlled_area');
        $totalAttackArea = PestAttack::sum('total_attack_area');

        return view('siphama.attacks.index', compact('totalReports', 'totalAlertArea', 'totalControlledArea','totalAttackArea' ));
    }

    public function getVarieties($commodityId)
    {
        $varieties = Variety::where('commodity_id', $commodityId)
            ->where('is_active', true)
            ->orderBy('name')
            ->select('id', 'name')
            ->get();
        return response()->json($varieties);
    }

    public function show($id)
    {
        $pestAttack = PestAttack::with(['pestType', 'commodity', 'varieties', 'observationPeriod', 'regency', 'district', 'village'])->findOrFail($id);
        return view('siphama.attacks.show', compact('pestAttack'));
    }

    public function create()
    {
        $activePeriods = ObservationPeriod::where('is_active', true)
            ->where('end_date', '>=', now())
            ->get();
        // Assuming current user context for location filtering
        $user = Auth::user();
        
        $provinces = DB::table('provinces')->where('id', '33')->get(); // Jateng scope
        $commodities = Commodity::where('is_active', true)->orderBy('name')->get();
        
        // Initial lists based on user scope
        $regencies = $user->regency_id 
            ? Regency::where('id', $user->regency_id)->get() 
            : Regency::where('province_id', '33')->get();
            
        // Pre-load districts and villages if user has them set
        $districts = collect();
        $villages = collect();
        
        if ($user->regency_id) {
             if ($user->district_id) {
                 $districts = District::where('id', $user->district_id)->get();
             } else {
                 $districts = District::where('regency_id', $user->regency_id)->get();
             }
        }
        
        if ($user->district_id) {
            if ($user->village_id) {
                $villages = Village::where('id', $user->village_id)->get();
            } else {
                $villages = Village::where('district_id', $user->district_id)->get();
            }
        }
            
        return view('siphama.attacks.create', compact('activePeriods', 'provinces', 'regencies', 'commodities', 'districts', 'villages'));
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
            'variety_text' => 'nullable|string', // Keep optional text input fallback if needed or remove? keeping for now
            'total_area' => 'required|numeric|min:0',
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

            $attack = PestAttack::create([
                'planting_area_id' => $validated['planting_area_id'] ?? null, // Keep for backward compat if somehow selected
                'regency_id' => $validated['regency_id'],
                'district_id' => $validated['district_id'],
                'village_id' => $validated['village_id'],
                'commodity_id' => $validated['commodity_id'],
                'variety_text' => $validated['variety_text'] ?? null,
                'total_area' => $validated['total_area'],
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
            
            // Sync varieties
            if (!empty($validated['variety_ids'])) {
                $attack->varieties()->sync($validated['variety_ids']);
            }
            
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
        $pestAttack = PestAttack::with(['plantingArea.village.district.regency', 'varieties'])->findOrFail($id);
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

        // Pre-load dependent data from pest_attack's own location fields
        $selectedRegencyId = $pestAttack->regency_id;
        $selectedDistrictId = $pestAttack->district_id;
        $selectedVillageId = $pestAttack->village_id;

        // Fallback to plantingArea location if pest_attack doesn't have direct location
        $plantingArea = $pestAttack->plantingArea;
        
        // Filter districts
        $districts = collect();
        if ($selectedRegencyId) {
            $districtsQuery = District::where('regency_id', $selectedRegencyId);
            if ($user->district_id) {
                $districtsQuery->where('id', $user->district_id);
            }
            $districts = $districtsQuery->get();
        }

        // Filter villages
        $villages = collect();
        if ($selectedDistrictId) {
            $villagesQuery = Village::where('district_id', $selectedDistrictId);
            if ($user->village_id) {
                $villagesQuery->where('id', $user->village_id);
            }
            $villages = $villagesQuery->get();
        }
        $commodities = Commodity::where('is_active', true)->orderBy('name')->get();

        return view('siphama.attacks.edit', compact(
            'pestAttack', 'activePeriods', 'regencies', 'districts', 'villages', 'commodities',
            'selectedRegencyId', 'selectedDistrictId', 'selectedVillageId'
        ));
    }

    public function update(Request $request, $id)
    {
        $pestAttack = PestAttack::findOrFail($id);

        $validated = $request->validate([
            'planting_area_id' => 'nullable|exists:planting_areas,id',
            'regency_id' => 'required|exists:regencies,id',
            'district_id' => 'required|exists:districts,id',
            'village_id' => 'required|exists:villages,id',
            'commodity_id' => 'required|exists:commodities,id',
            'variety_ids' => 'nullable|array',
            'variety_ids.*' => 'exists:varieties,id',
            'variety_text' => 'nullable|string',
            'total_area' => 'required|numeric|min:0',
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
                'planting_area_id' => $validated['planting_area_id'] ?? null,
                'regency_id' => $validated['regency_id'],
                'district_id' => $validated['district_id'],
                'village_id' => $validated['village_id'],
                'commodity_id' => $validated['commodity_id'],
                'variety_text' => $validated['variety_text'] ?? null,
                'total_area' => $validated['total_area'],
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
            // Validate totals using model method
            $validation = $pestAttack->validateTotals();
            if ($validation !== true) {
                DB::rollBack();
                return back()->withInput()->withErrors(['validation' => $validation]);
            }

            // Reset status to submitted if edited
            $pestAttack->update([
                'status' => PestAttack::STATUS_SUBMITTED,
                'rejection_note' => null,
                'approved_by_district' => null,
                'approved_by_regency' => null,
                'approved_by_lab' => null,
                'approved_by_province' => null,
                'approved_at' => null
            ]);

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

    public function approve(Request $request, $id)
    {
        $pestAttack = PestAttack::findOrFail($id);
        $user = Auth::user();
        $roleName = $user->role->name ?? '';

        switch ($roleName) {
            case 'admin_kecamatan':
                if ($pestAttack->status == PestAttack::STATUS_SUBMITTED) {
                    $pestAttack->update([
                        'status' => PestAttack::STATUS_APPROVED_DISTRICT,
                        'approved_by_district' => $user->id
                    ]);
                }
                break;
            case 'admin_kabkota':
                if ($pestAttack->status == PestAttack::STATUS_APPROVED_DISTRICT) {
                    $pestAttack->update([
                        'status' => PestAttack::STATUS_APPROVED_REGENCY,
                        'approved_by_regency' => $user->id
                    ]);
                }
                break;
            case 'admin_karisidenan':
                if ($pestAttack->status == PestAttack::STATUS_APPROVED_REGENCY) {
                    $pestAttack->update([
                        'status' => PestAttack::STATUS_APPROVED_LAB,
                        'approved_by_lab' => $user->id
                    ]);
                }
                break;
             case 'admin_provinsi':
                if ($pestAttack->status == PestAttack::STATUS_APPROVED_LAB) {
                    $pestAttack->update([
                        'status' => PestAttack::STATUS_APPROVED, // Final
                        'approved_by_province' => $user->id,
                        'approved_at' => now()
                    ]);
                }
                break;
        }

        return back()->with('success', 'Data berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate(['note' => 'required|string']);
        
        $pestAttack = PestAttack::findOrFail($id);
        $pestAttack->update([
            'status' => PestAttack::STATUS_REVISION,
            'rejection_note' => $request->note
        ]);

        return back()->with('success', 'Data dikembalikan untuk revisi.');
    }
}