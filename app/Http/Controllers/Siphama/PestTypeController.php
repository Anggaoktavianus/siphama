<?php

namespace App\Http\Controllers\Siphama;

use App\Http\Controllers\Controller;
use App\Models\PestType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PestTypeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = PestType::query(); // Corrected from select('pest_types.*')

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('is_active', function($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-label-success">Aktif</span>' 
                        : '<span class="badge bg-label-secondary">Nonaktif</span>';
                })
                ->addColumn('action', function($row) {
                    $editUrl = route('pest-types.edit', $row->id);
                    $deleteUrl = route('pest-types.destroy', $row->id);
                    $csrfToken = csrf_token();
                    return '
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="'.$editUrl.'"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                <form action="'.$deleteUrl.'" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="_token" value="'.$csrfToken.'">
                                    <button type="submit" class="dropdown-item text-danger"><i class="bx bx-trash me-1"></i> Delete</button>
                                </form>
                            </div>
                        </div>';
                })
                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        $totalTypes = PestType::count();
        $pestCount = PestType::where('category', 'hama')->count();
        $diseaseCount = PestType::where('category', 'penyakit')->count();

        return view('siphama.pest-types.index', compact('totalTypes', 'pestCount', 'diseaseCount'));
    }

    public function create()
    {
        return view('siphama.pest-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:pest_types,code|max:20',
            'name' => 'required|string|max:255',
            'scientific_name' => 'nullable|string|max:200',
            'category' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        PestType::create($validated);

        return redirect()->route('pest-types.index')->with('success', 'Data Jenis OPT berhasil ditambahkan.');
    }

    public function edit(PestType $pestType)
    {
        return view('siphama.pest-types.edit', compact('pestType'));
    }

    public function update(Request $request, PestType $pestType)
    {
        $validated = $request->validate([
            'code' => 'required|max:20|unique:pest_types,code,' . $pestType->id,
            'name' => 'required|string|max:255',
            'scientific_name' => 'nullable|string|max:200',
            'category' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        
        // Handle checkbox boolean
        $validated['is_active'] = $request->has('is_active');

        $pestType->update($validated);

        return redirect()->route('pest-types.index')->with('success', 'Data Jenis OPT berhasil diperbarui.');
    }

    public function destroy(PestType $pestType)
    {
        $pestType->delete();
        return redirect()->route('pest-types.index')->with('success', 'Data Jenis OPT berhasil dihapus.');
    }
}
