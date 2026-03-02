<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PlantingArea;
use App\Models\PestType;
use App\Models\ObservationPeriod;
use App\Models\Variety;
use App\Models\Commodity;

class DropdownController extends Controller
{
    public function plantingAreas(Request $request)
    {
        $query = PlantingArea::query();
        
        // Filter by user's district if they are penyuluh (assuming penyuluh has district_id)
        if ($request->user()->district_id) {
            $query->whereHas('village', function($q) use ($request) {
                $q->where('district_id', $request->user()->district_id);
            });
        }

        return response()->json($query->with(['village', 'commodity', 'variety'])->get());
    }

    public function regencies(Request $request)
    {
        // For now return all regencies, or filter by user's scope if needed
        return response()->json(\App\Models\Regency::all());
    }

    public function districts(Request $request, $regencyId)
    {
        return response()->json(\App\Models\District::where('regency_id', $regencyId)->get());
    }

    public function villages(Request $request, $districtId)
    {
        return response()->json(\App\Models\Village::where('district_id', $districtId)->get());
    }

    public function pestTypes()
    {
        return response()->json(PestType::all());
    }

    public function observationPeriods()
    {
        // Return active periods or all for now
        return response()->json(ObservationPeriod::where('is_active', true)->get());
    }

    public function varieties(Request $request, $commodityId = null)
    {
        $query = Variety::with('commodity');
        
        if ($commodityId) {
            $query->where('commodity_id', $commodityId);
        } else if ($request->commodity_id) {
             $query->where('commodity_id', $request->commodity_id);
        }
        
        return response()->json($query->get());
    }
    
    public function commodities()
    {
        return response()->json(Commodity::all());
    }
}
