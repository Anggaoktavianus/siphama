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
            $user = Auth::user();
            $query = PestControl::with(['pestAttack.plantingArea.village', 'pestAttack.plantingArea.regency', 'pestAttack.pestType'])
                ->select('pest_controls.*');

            // Role-based filtering
            if ($user->role && $user->role->name == 'penyuluh') {
                $query->whereHas('pestAttack', function($q) use ($user) {
                    if ($user->district_id) {
                        $q->where('district_id', $user->district_id);
                    }
                    if ($user->village_id) {
                        $q->where('village_id', $user->village_id);
                    }
                });
            }
            
             // Approval Flow Filtering
            if ($user->role) {
                if ($user->role->name == 'admin_kecamatan') {
                    $query->whereIn('status', [
                        PestControl::STATUS_SUBMITTED,
                        PestControl::STATUS_APPROVED_DISTRICT,
                        PestControl::STATUS_REVISION
                    ]);
                         
                    // And verify location via relation
                    if ($user->district_id) {
                        $query->whereHas('pestAttack', function($sq) use ($user) {
                            $sq->where('district_id', $user->district_id);
                        });
                    }
                }
                elseif ($user->role->name == 'admin_kabkota') {
                    $query->where(function($q) {
                        $q->where('status', PestControl::STATUS_APPROVED_DISTRICT)
                          ->orWhere('status', PestControl::STATUS_APPROVED_REGENCY)
                          ->orWhere('status', PestControl::STATUS_REVISION);
                    });
                     if ($user->regency_id) {
                        $query->whereHas('pestAttack', function($sq) use ($user) {
                            $sq->where('regency_id', $user->regency_id);
                        });
                     }
                }
                elseif ($user->role->name == 'admin_karisidenan') {
                     $query->where(function($q) {
                        $q->where('status', PestControl::STATUS_APPROVED_REGENCY)
                          ->orWhere('status', PestControl::STATUS_APPROVED_LAB)
                          ->orWhere('status', PestControl::STATUS_REVISION);
                    });
                }
                elseif ($user->role->name == 'admin_provinsi') {
                     $query->where(function($q) {
                        $q->where('status', PestControl::STATUS_APPROVED_LAB)
                          ->orWhere('status', PestControl::STATUS_APPROVED_PROVINCE)
                          ->orWhere('status', PestControl::STATUS_APPROVED)
                          ->orWhere('status', PestControl::STATUS_REVISION);
                    });
                }
                 $query->orderBy('id','desc');
            }

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('control_date', function($row) {
                    return $row->control_date ? $row->control_date->format('d/m/Y') : '-';
                })
                ->addColumn('location', function($row) {
                    $attack = $row->pestAttack;
                    if (!$attack) return '-';

                    $villageName = null;
                    $regencyName = null;

                    // Try plantingArea first
                    $plantingArea = $attack->plantingArea;
                    if ($plantingArea) {
                        $villageName = $plantingArea->village->name ?? null;
                        $regencyName = $plantingArea->regency->name ?? null;
                    }

                    // Fallback to direct location fields on pest_attack
                    if (!$villageName && $attack->village_id) {
                        $villageName = \App\Models\Village::find($attack->village_id)?->name;
                    }
                    if (!$regencyName && $attack->regency_id) {
                        $regencyName = \App\Models\Regency::find($attack->regency_id)?->name;
                    }
                    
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
                    $approveUrl = route('controls.approve', $row->id);
                    $rejectUrl = route('controls.reject', $row->id);
                    $user = Auth::user();
                    $role = $user->role->name ?? '';

                    $canApprove = false;
                    if ($role == 'admin_kecamatan' && $row->status == \App\Models\PestControl::STATUS_SUBMITTED) $canApprove = true;
                    if ($role == 'admin_kabkota' && $row->status == \App\Models\PestControl::STATUS_APPROVED_DISTRICT) $canApprove = true;
                    if ($role == 'admin_karisidenan' && $row->status == \App\Models\PestControl::STATUS_APPROVED_REGENCY) $canApprove = true;
                    if ($role == 'admin_provinsi' && $row->status == \App\Models\PestControl::STATUS_APPROVED_LAB) $canApprove = true;

                    $canEdit = true;
                    $canDelete = true;
                    
                    // Logic: Jika sudah disetujui (status bukan submitted/revision), gabisa edit/hapus
                    // Kecuali Super Admin dan Admin Provinsi
                    $isApproved = !in_array($row->status, [\App\Models\PestControl::STATUS_SUBMITTED, \App\Models\PestControl::STATUS_REVISION]);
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

                    $detailUrl = route('controls.show', $row->id);
                    // Jika tidak bisa edit (sudah disetujui & bukan superadmin), tampilkan tombol Detail/Lihat
                    if (!$canEdit) {
                        $actions .= '<a class="btn btn-icon btn-sm btn-secondary" href="'.$detailUrl.'" title="Detail"><i class="bx bx-show"></i></a>';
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
                    return '<span class="badge bg-label-'.$row->status_badge.'">'.$row->status_label.'</span>';
                })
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

    public function show($id)
    {
        $pestControl = PestControl::with(['pestAttack.pestType', 'pestAttack.plantingArea', 'pestAttack.village', 'pestAttack.observationPeriod'])->findOrFail($id);
        return view('siphama.controls.show', compact('pestControl'));
    }

    public function create()
    {
        $user = Auth::user();
        
        // Get attacks
        $availableAttacks = PestAttack::with(['plantingArea.village', 'pestType', 'observationPeriod'])
            ->whereHas('observationPeriod', function($q) {
                $q->where('end_date', '>=', now());
            });

        // Role-based filtering
        if ($user->role && $user->role->name == 'penyuluh') {
            if ($user->district_id) {
                $availableAttacks->where('district_id', $user->district_id);
            }
            if ($user->village_id) {
                $availableAttacks->where('village_id', $user->village_id);
            }
        }

        $availableAttacks = $availableAttacks->get();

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
        // Get available attacks (including current one)
        $availableAttacks = PestAttack::with(['plantingArea.village', 'pestType', 'observationPeriod'])
            ->whereHas('observationPeriod', function($q) {
                $q->where('end_date', '>=', now());
            })
            ->orWhere('id', $pestControl->pest_attack_id);

        $user = Auth::user();
        if ($user->role && $user->role->name == 'penyuluh') {
            if ($user->district_id) {
                $availableAttacks->where('district_id', $user->district_id);
            }
            if ($user->village_id) {
                $availableAttacks->where('village_id', $user->village_id);
            }
        }
            
        $availableAttacks = $availableAttacks->get();
        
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
            
            // Reset status to submitted if edited
            $control->update([
                'status' => PestControl::STATUS_SUBMITTED,
                'rejection_note' => null,
                'approved_by_district' => null,
                'approved_by_regency' => null,
                'approved_by_lab' => null,
                'approved_by_province' => null,
                'approved_at' => null
            ]);
            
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
        
        $locationName = $attack->plantingArea?->village?->name 
            ?? ($attack->village_id ? \App\Models\Village::find($attack->village_id)?->name : '-');
        $plantingAreaSize = $attack->plantingArea?->total_area ?? 0;

        return response()->json([
            'pest_name' => $attack->pestType->name,
            'location' => $locationName,
            'total_attack' => $attack->total_remaining + $attack->total_new,
            'available_area' => max(0, $availableArea),
            'planting_area' => $plantingAreaSize,
        ]);
    }

    public function approve(Request $request, $id)
    {
        $pestControl = PestControl::findOrFail($id);
        $user = Auth::user();
        $roleName = $user->role->name ?? '';

        switch ($roleName) {
            case 'admin_kecamatan':
                if ($pestControl->status == PestControl::STATUS_SUBMITTED) {
                    $pestControl->update([
                        'status' => PestControl::STATUS_APPROVED_DISTRICT,
                        'approved_by_district' => $user->id
                    ]);
                }
                break;
            case 'admin_kabkota':
                if ($pestControl->status == PestControl::STATUS_APPROVED_DISTRICT) {
                    $pestControl->update([
                        'status' => PestControl::STATUS_APPROVED_REGENCY,
                        'approved_by_regency' => $user->id
                    ]);
                }
                break;
            case 'admin_karisidenan':
                if ($pestControl->status == PestControl::STATUS_APPROVED_REGENCY) {
                    $pestControl->update([
                        'status' => PestControl::STATUS_APPROVED_LAB,
                        'approved_by_lab' => $user->id
                    ]);
                }
                break;
             case 'admin_provinsi':
                if ($pestControl->status == PestControl::STATUS_APPROVED_LAB) {
                    $pestControl->update([
                        'status' => PestControl::STATUS_APPROVED, // Final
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
        
        $pestControl = PestControl::findOrFail($id);
        $pestControl->update([
            'status' => PestControl::STATUS_REVISION,
            'rejection_note' => $request->note
        ]);

        return back()->with('success', 'Data dikembalikan untuk revisi.');
    }
}