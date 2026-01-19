<?php

namespace App\Http\Controllers\Siphama;

use App\Http\Controllers\Controller;
use App\Models\PlantingArea;
use App\Models\Commodity;
use App\Models\Variety;
use App\Models\ObservationPeriod;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PlantingAreaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = PlantingArea::with(['village.district.regency', 'commodity', 'variety', 'observationPeriod'])
                ->select('planting_areas.*');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('location', function($row) {
                    $village = $row->village->name ?? '-';
                    $district = $row->village->district->name ?? '-';
                    $regency = $row->village->district->regency->name ?? '-';
                    return "$village, $district, $regency";
                })
                ->addColumn('commodity_name', function($row) {
                    return $row->commodity->name ?? '-';
                })
                ->addColumn('period', function($row) {
                    return $row->observationPeriod->name ?? '-';
                })
                ->addColumn('area_display', function($row) {
                    return number_format($row->total_area, 2) . ' Ha';
                })
                ->addColumn('action', function($row) {
                    $editUrl = route('siphama.planting-areas.edit', $row->id);
                    $deleteUrl = route('siphama.planting-areas.destroy', $row->id);
                    return '
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="'.$editUrl.'"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                <form action="'.$deleteUrl.'" method="POST" class="d-inline" onsubmit="return confirm(\'Apakah Anda yakin ingin menghapus data ini?\')">
                                    '.csrf_field().'
                                    '.method_field('DELETE').'
                                    <button type="submit" class="dropdown-item text-danger"><i class="bx bx-trash me-1"></i> Delete</button>
                                </form>
                            </div>
                        </div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('siphama.planting_areas.index');
    }

    public function create()
    {
        $activePeriods = ObservationPeriod::where('is_active', true)->get();
        $commodities = Commodity::where('is_active', true)->get();
        
        $user = auth()->user();
        $regencies = $user->regency_id 
            ? Regency::where('id', $user->regency_id)->get() 
            : Regency::where('province_id', '33')->get();

        return view('siphama.planting_areas.create', compact('activePeriods', 'commodities', 'regencies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'observation_period_id' => 'required|exists:observation_periods,id',
            'regency_id' => 'required|exists:regencies,id',
            'district_id' => 'required|exists:districts,id',
            'village_id' => 'required|exists:villages,id',
            'commodity_id' => 'required|exists:commodities,id',
            'variety_id' => 'nullable|exists:varieties,id',
            'variety_text' => 'nullable|string|max:200',
            'total_area' => 'required|numeric|min:0',
            'planting_age_min' => 'nullable|integer|min:0',
            'planting_age_max' => 'nullable|integer|min:0',
            'planting_age_text' => 'nullable|string|max:50',
        ]);

        // Create or find Variety if text provided and ID not
        if (empty($validated['variety_id']) && !empty($validated['variety_text'])) {
             // Logic to find variety by name or create new could go here if needed
             // For now we just store the text reference in variety_text
             
             // Or better: auto-create variety master data
             $variety = Variety::firstOrCreate(
                ['name' => $validated['variety_text'], 'commodity_id' => $validated['commodity_id']],
                ['is_active' => true]
             );
             $validated['variety_id'] = $variety->id;
        }

        PlantingArea::create($validated + ['data_source' => 'manual']);

        return redirect()->route('siphama.planting-areas.index')->with('success', 'Data Hamparan berhasil ditambahkan.');
    }

    public function edit(PlantingArea $plantingArea)
    {
        $activePeriods = ObservationPeriod::all(); // Show all periods for edit
        $commodities = Commodity::where('is_active', true)->get();
        
        $user = auth()->user();
        $regencies = $user->regency_id 
            ? Regency::where('id', $user->regency_id)->get() 
            : Regency::where('province_id', '33')->get();
            
        $districts = District::where('regency_id', $plantingArea->regency_id)->get();
        $villages = Village::where('district_id', $plantingArea->district_id)->get();
        
        // Ensure variety list matches commodity
        $varieties = Variety::where('commodity_id', $plantingArea->commodity_id)->get();

        return view('siphama.planting_areas.edit', compact(
            'plantingArea', 'activePeriods', 'commodities', 'regencies', 'districts', 'villages', 'varieties'
        ));
    }

    public function update(Request $request, PlantingArea $plantingArea)
    {
        $validated = $request->validate([
            'observation_period_id' => 'required|exists:observation_periods,id',
            'regency_id' => 'required|exists:regencies,id',
            'district_id' => 'required|exists:districts,id',
            'village_id' => 'required|exists:villages,id',
            'commodity_id' => 'required|exists:commodities,id',
            'variety_id' => 'nullable|exists:varieties,id',
            'variety_text' => 'nullable|string|max:200',
            'total_area' => 'required|numeric|min:0',
            'planting_age_min' => 'nullable|integer|min:0',
            'planting_age_max' => 'nullable|integer|min:0',
            'planting_age_text' => 'nullable|string|max:50',
        ]);
        
        // Auto-create variety if text changed/provided
        if (empty($validated['variety_id']) && !empty($validated['variety_text'])) {
             $variety = Variety::firstOrCreate(
                ['name' => $validated['variety_text'], 'commodity_id' => $validated['commodity_id']],
                ['is_active' => true]
             );
             $validated['variety_id'] = $variety->id;
        }

        $plantingArea->update($validated);

        return redirect()->route('siphama.planting-areas.index')->with('success', 'Data Hamparan berhasil diperbarui.');
    }

    public function destroy(PlantingArea $plantingArea)
    {
        try {
            $plantingArea->delete();
            return redirect()->route('siphama.planting-areas.index')->with('success', 'Data Hamparan berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data. Mungkin data sedang digunakan.');
        }
    }
    
    // AJAX Helpers
    public function getVarieties($commodityId)
    {
        return Variety::where('commodity_id', $commodityId)->where('is_active', true)->orderBy('name')->get();
    }
}
