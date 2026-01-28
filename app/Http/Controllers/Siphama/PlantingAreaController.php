<?php

namespace App\Http\Controllers\Siphama;

use App\Models\Regency;
use App\Models\Variety;
use App\Models\Commodity;
use App\Models\PlantingArea;
use Illuminate\Http\Request;
use App\Models\ObservationPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\District;
use Illuminate\Support\Facades\Auth;

class PlantingAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         if ($request->ajax()) {
            $query = PlantingArea::query();
            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('observationperiod_id', function($row) {
                    return $row->observationPeriod->name ?? '-';
                })
                ->addColumn('commodity', function($row) {
                    return $row->commodity->name ?? '-';
                })
                ->addColumn('regency', function($row) {
                    return $row->regency->name ?? '-';
                })
                ->addColumn('district', function($row) {
                    return $row->district->name ?? '-';
                })
                ->addColumn('village', function($row) {
                    return $row->village->name ?? '-';
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('planting-area.edit', $row->id);
                    $deleteUrl = route('planting-area.destroy', $row->id);
                    $csrf = csrf_field();
                    $method = method_field('DELETE');
                    
                    return '
                        <div class="d-flex gap-2">
                            <a href="' . $editUrl . '" class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bx bx-edit-alt"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger delete-record" data-route="' . $deleteUrl . '" title="Hapus">
                                <i class="bx bx-trash"></i>
                            </button>
                        </div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('siphama.planting-area.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
         
        $provinces = DB::table('provinces')->where('id', '33')->get(); // Jateng scope
        
        // Initial lists based on user scope
        $regencies = $user->regency_id 
            ? Regency::where('id', $user->regency_id)->get() 
            : Regency::where('province_id', '33')->get();

        $period = ObservationPeriod::all();
        $commodity = Commodity::all();
        $varietas = Variety::all();
        return view('siphama.planting-area.create', compact('regencies', 'period', 'commodity', 'varietas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'observation_period_id' => 'required|exists:observation_periods,id',
            'regency_id'            => 'required|exists:regencies,id',
            'district_id'           => 'required|exists:districts,id',
            'village_id'            => 'required|exists:villages,id',
            'commodity_id'          => 'required|exists:commodities,id',
            'variety_id'            => 'required|exists:varieties,id',
            'total_area'            => 'nullable|numeric|min:0',
            'planting_age_min'      => 'nullable|numeric|min:0',
            'planting_age_max'      => 'nullable|numeric|min:0',
            'planting_age_text'     => 'nullable',
            'latitude'              => 'nullable|string',
            'longitude'             => 'nullable|string',
            'source_sheet'          => 'nullable|string',
            'notes'                 => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $control = PlantingArea::create([
                'observation_period_id' => $validated['observation_period_id'],
                'regency_id'            => $validated['regency_id'],
                'district_id'           => $validated['district_id'],
                'village_id'            => $validated['village_id'],
                'commodity_id'          => $validated['commodity_id'],
                'variety_id'            => $validated['variety_id'],
                'total_area'            => $validated['total_area'] ?? 0,
                'planting_age_min'      => $validated['planting_age_min'] ?? 0,
                'planting_age_max'      => $validated['planting_age_max'] ?? 0,
                'planting_age_text'     => $validated['planting_age_text'] ?? null,
                'latitude'              => $validated['latitude'] ?? null,
                'longitude'             => $validated['longitude'] ?? null,
                'source_sheet'          => $validated['source_sheet'] ?? null,
                'notes'                 => $validated['notes'] ?? null,
                'created_by'            => Auth::id()
            ]);
            
            DB::commit();

            return redirect()->route('planting-area.index')->with('success', 'Data hamparan berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving planting area: ' . $e->getMessage());
            return back()->withInput()->withErrors(['msg' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $planting = PlantingArea::findOrFail($id);
        $user = Auth::user();

        $regencies = $user->regency_id
            ? Regency::where('id', $user->regency_id)->get()
            : Regency::where('province_id', '33')->get();

        $districts = DB::table('districts')
            ->where('regency_id', $planting->regency_id)
            ->get();

        $villages = DB::table('villages')
            ->where('district_id', $planting->district_id)
            ->get();

        $period = ObservationPeriod::all();
        $commodity = Commodity::all();
        $varietas = Variety::all();

        return view('siphama.planting-area.edit', compact(
            'planting',
            'regencies',
            'districts',
            'villages',
            'period',
            'commodity',
            'varietas'
        ));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       $validated = $request->validate([
            'observation_period_id' => 'required|exists:observation_periods,id',
            'regency_id'            => 'required|exists:regencies,id',
            'district_id'           => 'required|exists:districts,id',
            'village_id'            => 'required|exists:villages,id',
            'commodity_id'          => 'required|exists:commodities,id',
            'variety_id'            => 'required|exists:varieties,id',
            'total_area'            => 'nullable|numeric|min:0',
            'planting_age_min'      => 'nullable|numeric|min:0',
            'planting_age_max'      => 'nullable|numeric|min:0',
            'planting_age_text'     => 'nullable',
            'latitude'              => 'nullable|string',
            'longitude'             => 'nullable|string',
            'source_sheet'          => 'nullable|string',
            'notes'                 => 'nullable|string',
        ]);

        // Cari data lama
        $planting = PlantingArea::findOrFail($id);

        // Update Data
       $planting->update([
            'observation_period_id' => $validated['observation_period_id'],
            'regency_id'            => $validated['regency_id'],
            'district_id'           => $validated['district_id'],
            'village_id'            => $validated['village_id'],
            'commodity_id'          => $validated['commodity_id'],
            'variety_id'            => $validated['variety_id'] ?? null,

            'total_area'            => $validated['total_area'] !== null ? (float) $validated['total_area'] : 0,
            'planting_age_min'      => $validated['planting_age_min'] !== null ? (int) $validated['planting_age_min'] : 0,
            'planting_age_max'      => $validated['planting_age_max'] !== null ? (int) $validated['planting_age_max'] : 0,

            'planting_age_text'     => $validated['planting_age_text'] ?? null,
            'latitude'              => $request->latitude !== '' ? (float) $request->latitude : null,
            'longitude'             => $request->longitude !== '' ? (float) $request->longitude : null,
            'source_sheet'          => $validated['source_sheet'] ?? null,
            'notes'                 => $validated['notes'] ?? null,
        ]);

         return redirect()->route('planting-area.index')->with('success', 'Data hamparan berhasil diedit.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        PlantingArea::findOrFail($id)->delete();

        return redirect()
            ->route('planting-area.index')
            ->with('success', 'Data berhasil dihapus');
    }

}