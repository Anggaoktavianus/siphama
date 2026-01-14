<?php

namespace App\Http\Controllers\Siphama;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::with('role');
            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('role_display', function ($row) {
                    return $row->role ? '<span class="badge bg-label-info text-uppercase">' . $row->role->display_name . '</span>' : '<span class="badge bg-label-secondary">-</span>';
                })
                ->addColumn('status_display', function ($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-label-success">Aktif</span>' 
                        : '<span class="badge bg-label-secondary">Non-Aktif</span>';
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('users.edit', $row->id);
                    $deleteUrl = route('users.destroy', $row->id);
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
                ->rawColumns(['role_display', 'status_display', 'action'])
                ->make(true);
        }

        return view('siphama.users.index');
    }

    public function create()
    {
        $roles = \App\Models\Role::where('is_active', true)->get();
        // Try to find by name, fallback to ID 33 (Jawa Tengah standard code)
        $province = Province::where('name', 'JAWA TENGAH')->orWhere('id', '33')->first();
        return view('siphama.users.create', compact('roles', 'province'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
            'province_id' => 'required|exists:provinces,id',
            'regency_id' => 'nullable|exists:regencies,id',
            'district_id' => 'nullable|exists:districts,id',
            'village_id' => 'nullable|exists:villages,id',
            'karisidenan' => 'nullable|in:Banyumas,Pekalongan,Semarang,Surakarta,Kedu,Pati',
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($request->password);
        $data['is_active'] = $request->has('is_active');

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = \App\Models\Role::where('is_active', true)->get();
        $province = Province::where('name', 'JAWA TENGAH')->orWhere('id', '33')->first();
        return view('siphama.users.edit', compact('user', 'roles', 'province'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'name' => 'required',
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|min:6',
            'province_id' => 'nullable|exists:provinces,id',
            'regency_id' => 'nullable|exists:regencies,id',
            'district_id' => 'nullable|exists:districts,id',
            'village_id' => 'nullable|exists:villages,id',
            'karisidenan' => 'nullable|in:Banyumas,Pekalongan,Semarang,Surakarta,Kedu,Pati',
        ]);

        $data = $request->except(['password']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $data['is_active'] = $request->has('is_active');

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
    
    public function getRegencies($provinceId)
    {
        $regencies = Regency::where('province_id', $provinceId)->pluck('name', 'id');
        return response()->json($regencies);
    }

    public function getDistricts($regencyId)
    {
        $districts = District::where('regency_id', $regencyId)->pluck('name', 'id');
        return response()->json($districts);
    }

    public function getVillages($districtId)
    {
        $villages = Village::where('district_id', $districtId)->pluck('name', 'id');
        return response()->json($villages);
    }
}
