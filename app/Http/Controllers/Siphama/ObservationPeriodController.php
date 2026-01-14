<?php

namespace App\Http\Controllers\Siphama;

use App\Http\Controllers\Controller;
use App\Models\ObservationPeriod;
use Illuminate\Http\Request;

class ObservationPeriodController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = ObservationPeriod::query();
            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('start_date', function ($row) {
                    return \Carbon\Carbon::parse($row->start_date)->translatedFormat('d F Y');
                })
                ->editColumn('end_date', function ($row) {
                    return \Carbon\Carbon::parse($row->end_date)->translatedFormat('d F Y');
                })
                ->addColumn('season_year', function ($row) {
                    return $row->season . ' ' . $row->year;
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('observation-periods.edit', $row->id);
                    $deleteUrl = route('observation-periods.destroy', $row->id);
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

        return view('siphama.observation-periods.index');
    }

    public function create()
    {
        return view('siphama.observation-periods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:observation_periods,code',
            'name' => 'required',
            'season' => 'required',
            'year' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        ObservationPeriod::create($request->all());

        return redirect()->route('observation-periods.index')
            ->with('success', 'Periode pengamatan berhasil ditambahkan.');
    }

    public function edit(ObservationPeriod $observationPeriod)
    {
        return view('siphama.observation-periods.edit', compact('observationPeriod'));
    }

    public function update(Request $request, ObservationPeriod $observationPeriod)
    {
        $request->validate([
            'code' => 'required|unique:observation_periods,code,' . $observationPeriod->id,
            'name' => 'required',
            'season' => 'required',
            'year' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $observationPeriod->update($request->all());

        return redirect()->route('observation-periods.index')
            ->with('success', 'Periode pengamatan berhasil diperbarui.');
    }

    public function destroy(ObservationPeriod $observationPeriod)
    {
        $observationPeriod->delete();
        return redirect()->route('observation-periods.index')
            ->with('success', 'Periode pengamatan berhasil dihapus.');
    }
}
