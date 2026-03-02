<?php

namespace App\Http\Controllers\Siphama;

use App\Http\Controllers\Controller;
use App\Models\PestAttack;
use App\Models\PestControl;
use App\Models\ObservationPeriod;
use App\Models\Regency;
use App\Models\Commodity;
use App\Models\PestType;
use App\Exports\PestAttackReportExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class ReportController extends Controller
{
    public function index()
    {        
        $activePeriods = ObservationPeriod::where('is_active', true)->get();
        $observationPeriods = ObservationPeriod::orderBy('start_date', 'desc')->get();
        $commodities = Commodity::where('is_active', true)->orderBy('name')->get();
        $pestTypes = PestType::where('is_active', true)->orderBy('name')->get();
        
        // User Location Scope Logic
        $user = Auth::user();
        
        $regencies = Regency::query()
            ->when($user->regency_id, function ($q) use ($user) {
                $q->where('id', $user->regency_id);
            }, function ($q) {
                $q->where('province_id', '33');
            })
            ->get();

            
        return view('siphama.reports.index', compact(
            'activePeriods', 
            'regencies', 
            'observationPeriods',
            'commodities',
            'pestTypes'
        ));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:attacks,controls',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'regency_id' => 'nullable|exists:regencies,id'
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $regencyId = $request->regency_id;
        $title = $request->report_type === 'attacks' ? 'Laporan Serangan OPT' : 'Laporan Pengendalian OPT';

        if ($request->report_type === 'attacks') {
            $query = PestAttack::with(['plantingArea.village.district.regency', 'commodity', 'pestType', 'observationPeriod', 'pestControls', 'varieties'])
                ->whereBetween('observation_date', [$startDate, $endDate])
                ->leftJoin('planting_areas', 'pest_attacks.planting_area_id', '=', 'planting_areas.id')
                ->join('pest_types', 'pest_attacks.pest_type_id', '=', 'pest_types.id')
                ->leftJoin('regencies', function($join) {
                    $join->on('regencies.id', '=', DB::raw('COALESCE(planting_areas.regency_id, pest_attacks.regency_id)'));
                })
                ->select('pest_attacks.*')
                ->orderBy('pest_types.code')
                ->orderBy('regencies.name');

            if ($regencyId) {
                $query->where(function($q) use ($regencyId) {
                    $q->where('planting_areas.regency_id', $regencyId)
                      ->orWhere('pest_attacks.regency_id', $regencyId);
                });
            }

            $data = $query->get();
            $view = 'siphama.reports.preview_attacks';

        } else {
            $query = PestControl::with(['pestAttack.plantingArea.village.district.regency', 'pestAttack.pestType'])
                ->whereBetween('control_date', [$startDate, $endDate])
                ->join('pest_attacks', 'pest_controls.pest_attack_id', '=', 'pest_attacks.id')
                ->leftJoin('planting_areas', 'pest_attacks.planting_area_id', '=', 'planting_areas.id')
                ->join('pest_types', 'pest_attacks.pest_type_id', '=', 'pest_types.id')
                ->leftJoin('regencies', function($join) {
                    $join->on('regencies.id', '=', DB::raw('COALESCE(planting_areas.regency_id, pest_attacks.regency_id)'));
                })
                ->select('pest_controls.*')
                ->orderBy('pest_types.code')
                ->orderBy('regencies.name');

            if ($regencyId) {
                $query->where(function($q) use ($regencyId) {
                    $q->where('planting_areas.regency_id', $regencyId)
                      ->orWhere('pest_attacks.regency_id', $regencyId);
                });
            }

            $data = $query->get();
            $view = 'siphama.reports.preview_controls';
        }
        
        // Return view for preview
        return view($view, compact('data', 'title', 'startDate', 'endDate'));
    }
    
    /**
     * Generate Excel report matching CSV format
     */
    public function generateExcel(Request $request)
    {
        $request->validate([
            'observation_period_id' => 'nullable|exists:observation_periods,id',
            'regency_id' => 'nullable|string',
            'commodity_id' => 'nullable|exists:commodities,id',
            'pest_type_id' => 'nullable|exists:pest_types,id',
        ]);
        
        $filters = $request->only(['observation_period_id', 'regency_id', 'commodity_id', 'pest_type_id']);
        
        // Get period name for filename
        $periodName = 'All';
        if ($request->observation_period_id) {
            $period = ObservationPeriod::find($request->observation_period_id);
            $periodName = $period ? str_replace([' ', '(', ')'], ['_', '', ''], $period->name) : 'All';
        }
        
        $filename = 'Laporan_Serangan_OPT_' . $periodName . '_' . date('Ymd') . '.xlsx';
        
        return Excel::download(new PestAttackReportExport($filters), $filename);
    }
}