<?php

namespace App\Http\Controllers\Siphama;

use App\Http\Controllers\Controller;
use App\Models\Commodity;
use Illuminate\Http\Request;

class CommodityController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Commodity::query();
            
            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('is_active', function($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-label-success">Aktif</span>' 
                        : '<span class="badge bg-label-secondary">Nonaktif</span>';
                })
                ->addColumn('action', function($row) {
                    $editUrl = route('commodities.edit', $row->id);
                    $deleteUrl = route('commodities.destroy', $row->id);
                    $csrfToken = csrf_token();
                    return '
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="'.$editUrl.'"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                <button type="button" class="dropdown-item text-danger delete-record" data-route="'.$deleteUrl.'"><i class="bx bx-trash me-1"></i> Delete</button>
                            </div>
                        </div>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        $totalCommodities = Commodity::count();
        $activeCommodities = Commodity::where('is_active', true)->count();
        $inactiveCommodities = Commodity::where('is_active', false)->count();

        return view('siphama.commodities.index', compact('totalCommodities', 'activeCommodities', 'inactiveCommodities'));
    }

    public function create()
    {
        return view('siphama.commodities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:commodities,code|max:20',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Commodity::create($validated);

        return redirect()->route('commodities.index')->with('success', 'Data Komoditas berhasil ditambahkan.');
    }

    public function edit(Commodity $commodity)
    {
        return view('siphama.commodities.edit', compact('commodity'));
    }

    public function update(Request $request, Commodity $commodity)
    {
        $validated = $request->validate([
            'code' => 'required|max:20|unique:commodities,code,' . $commodity->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        
        $validated['is_active'] = $request->has('is_active');

        $commodity->update($validated);

        return redirect()->route('commodities.index')->with('success', 'Data Komoditas berhasil diperbarui.');
    }

    public function destroy(Commodity $commodity)
    {
        $commodity->delete();
        return redirect()->route('commodities.index')->with('success', 'Data Komoditas berhasil dihapus.');
    }
}
