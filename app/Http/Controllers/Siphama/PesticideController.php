<?php

namespace App\Http\Controllers\Siphama;

use App\Http\Controllers\Controller;
use App\Models\Pesticide;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PesticideController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Pesticide::query();
            
            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('type', function($row) {
                    $badges = [
                        'kimia' => '<span class="badge bg-label-danger">Kimia</span>',
                        'hayati' => '<span class="badge bg-label-success">Hayati</span>',
                        'organik' => '<span class="badge bg-label-primary">Organik</span>',
                    ];
                    return $badges[$row->type] ?? $row->type;
                })
                ->addColumn('status', function($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-label-success">Aktif</span>'
                        : '<span class="badge bg-label-secondary">Non-Aktif</span>';
                })
                ->addColumn('action', function($row) {
                    $editUrl = route('pesticides.edit', $row->id);
                    $deleteUrl = route('pesticides.destroy', $row->id);
                    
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
                ->rawColumns(['type', 'status', 'action'])
                ->make(true);
        }

        $totalPesticides = Pesticide::count();
        $chemicalPesticides = Pesticide::where('type', 'kimia')->count();
        $organicPesticides = Pesticide::whereIn('type', ['hayati', 'organik'])->count();

        return view('siphama.pesticides.index', compact('totalPesticides', 'chemicalPesticides', 'organicPesticides'));
    }

    public function create()
    {
        return view('siphama.pesticides.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:pesticides,code',
            'name' => 'required|string|max:200',
            'type' => 'required|in:kimia,hayati,organik',
            'active_ingredient' => 'nullable|string',
            'target_pest' => 'nullable|string',
            'dosage' => 'nullable|string|max:100',
            'application_method' => 'nullable|string',
            'safety_period' => 'nullable|integer',
            'registration_number' => 'nullable|string|max:100',
        ]);

        $validated['is_registered'] = $request->has('is_registered');
        $validated['is_active'] = $request->has('is_active');

        Pesticide::create($validated);

        return redirect()->route('pesticides.index')->with('success', 'Data Pestisida berhasil ditambahkan.');
    }

    public function edit(Pesticide $pesticide)
    {
        return view('siphama.pesticides.edit', compact('pesticide'));
    }

    public function update(Request $request, Pesticide $pesticide)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:pesticides,code,' . $pesticide->id,
            'name' => 'required|string|max:200',
            'type' => 'required|in:kimia,hayati,organik',
            'active_ingredient' => 'nullable|string',
            'target_pest' => 'nullable|string',
            'dosage' => 'nullable|string|max:100',
            'application_method' => 'nullable|string',
            'safety_period' => 'nullable|integer',
            'registration_number' => 'nullable|string|max:100',
        ]);

        $validated['is_registered'] = $request->has('is_registered');
        $validated['is_active'] = $request->has('is_active');

        $pesticide->update($validated);

        return redirect()->route('pesticides.index')->with('success', 'Data Pestisida berhasil diperbarui.');
    }

    public function destroy(Pesticide $pesticide)
    {
        $pesticide->delete();
        return redirect()->route('pesticides.index')->with('success', 'Data Pestisida berhasil dihapus.');
    }
}
