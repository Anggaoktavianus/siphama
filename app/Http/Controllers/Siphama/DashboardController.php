<?php

namespace App\Http\Controllers\Siphama;

use App\Http\Controllers\Controller;
use App\Models\PestAttack;
use App\Models\PestType;
use App\Models\Regency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Summary Statistics
        $totalAttacks = PestAttack::count();
        $totalAreaAffected = PestAttack::select(DB::raw('SUM(new_light + new_moderate + new_severe + new_puso + remaining_light + remaining_moderate + remaining_severe + remaining_puso) as total'))
            ->value('total') ?? 0;
            
        $regenciesAffected = PestAttack::distinct('planting_area_id')
            ->join('planting_areas', 'pest_attacks.planting_area_id', '=', 'planting_areas.id')
            ->join('regencies', 'planting_areas.regency_id', '=', 'regencies.id')
            ->count('planting_areas.regency_id');

        // 2. Attacks by Pest Type (Top 5)
        $attacksByPestType = PestAttack::select('pest_types.name', DB::raw('count(*) as total'))
            ->join('pest_types', 'pest_attacks.pest_type_id', '=', 'pest_types.id')
            ->groupBy('pest_types.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // 3. Monthly Trend (Last 12 months)
        $monthlyTrend = PestAttack::select(
            DB::raw("DATE_FORMAT(observation_date, '%Y-%m') as month"),
            DB::raw("SUM(new_light + new_moderate + new_severe + new_puso + remaining_light + remaining_moderate + remaining_severe + remaining_puso) as total_area")
        )
        ->where('observation_date', '>=', now()->subYear())
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->map(function ($item) {
            return [
                'month' => \Carbon\Carbon::createFromFormat('Y-m', $item->month)->format('M Y'),
                'total_area' => (float) $item->total_area
            ];
        });

        // 4. Severity Distribution
        $severityDistribution = PestAttack::select('severity_level', DB::raw('count(*) as total'))
            ->groupBy('severity_level')
            ->get();
            
        // 5. Recent Attacks
        $recentAttacks = PestAttack::with(['pestType', 'plantingArea.regency', 'plantingArea.village'])
            ->latest()
            ->limit(5)
            ->get();

        return view('siphama.dashboard', compact(
            'totalAttacks', 
            'totalAreaAffected', 
            'regenciesAffected',
            'attacksByPestType',
            'severityDistribution',
            'monthlyTrend',
            'recentAttacks'
        ));
    }
}
