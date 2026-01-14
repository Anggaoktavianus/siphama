<?php

namespace App\Http\Controllers\Siphama;

use App\Http\Controllers\Controller;
use App\Models\Variety;
use App\Models\Commodity;
use Illuminate\Http\Request;

class VarietyController extends Controller
{
    public function index()
    {
        $varieties = Variety::with('commodity')->paginate(10);
        return view('siphama.varieties.index', compact('varieties'));
    }

    public function create()
    {
        $commodities = Commodity::where('is_active', true)->get();
        return view('siphama.varieties.create', compact('commodities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commodity_id' => 'required|exists:commodities,id',
            'code' => 'nullable|unique:varieties,code',
            'name' => 'required',
            'planting_age_min' => 'nullable|integer',
            'planting_age_max' => 'nullable|integer',
        ]);

        Variety::create($request->all());

        return redirect()->route('varieties.index')
            ->with('success', 'Varietas berhasil ditambahkan.');
    }

    public function edit(Variety $variety)
    {
        $commodities = Commodity::where('is_active', true)->get();
        return view('siphama.varieties.edit', compact('variety', 'commodities'));
    }

    public function update(Request $request, Variety $variety)
    {
        $request->validate([
            'commodity_id' => 'required|exists:commodities,id',
            'code' => 'nullable|unique:varieties,code,' . $variety->id,
            'name' => 'required',
            'planting_age_min' => 'nullable|integer',
            'planting_age_max' => 'nullable|integer',
        ]);

        $variety->update($request->all());

        return redirect()->route('varieties.index')
            ->with('success', 'Varietas berhasil diperbarui.');
    }

    public function destroy(Variety $variety)
    {
        $variety->delete();
        return redirect()->route('varieties.index')
            ->with('success', 'Varietas berhasil dihapus.');
    }
}
