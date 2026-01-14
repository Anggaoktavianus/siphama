@extends('admin.layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 display-6 text-primary">Edit Pengguna</h4>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label required">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label required">Role</label>
                        <select name="role_id" class="form-select select2 @error('role_id') is-invalid @enderror">
                            <option value="">Pilih Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                    {{ $role->display_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password (Biarkan kosong jika tidak ingin mengubah)</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="******">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                     <!-- Region Fields -->
                    <div class="col-12"><hr class="my-2"></div>
                    <div class="col-12"><h6 class="fw-bold text-muted">Wilayah Kerja</h6></div>

                    <div class="col-md-6">
                        <label class="form-label">Karisidenan (Untuk Admin Karisidenan)</label>
                        <select name="karisidenan" class="form-select select2 @error('karisidenan') is-invalid @enderror">
                            <option value="">Pilih Karisidenan</option>
                            @foreach(['Banyumas','Pekalongan','Semarang','Surakarta','Kedu','Pati'] as $residency)
                                <option value="{{ $residency }}" {{ old('karisidenan', $user->karisidenan) == $residency ? 'selected' : '' }}>{{ $residency }}</option>
                            @endforeach
                        </select>
                        @error('karisidenan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                     <div class="col-md-6">
                        <label class="form-label">Provinsi</label>
                        <!-- Automatically set to Jawa Tengah -->
                        <input type="text" class="form-control" value="{{ $province->name ?? 'JAWA TENGAH' }}" readonly>
                        <input type="hidden" name="province_id" id="province_id" value="{{ $province->id ?? ($user->province_id ?? '') }}">
                        @error('province_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kabupaten/Kota</label>
                        <select name="regency_id" id="regency_id" class="form-select select2 @error('regency_id') is-invalid @enderror">
                            <option value="">Pilih Kabupaten/Kota</option>
                            @if($user->regency)
                                <option value="{{ $user->regency_id }}" selected>{{ $user->regency->name }}</option>
                            @endif
                        </select>
                        @error('regency_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kecamatan</label>
                        <select name="district_id" id="district_id" class="form-select select2 @error('district_id') is-invalid @enderror">
                            <option value="">Pilih Kecamatan</option>
                            @if($user->district)
                                <option value="{{ $user->district_id }}" selected>{{ $user->district->name }}</option>
                            @endif
                        </select>
                        @error('district_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Desa/Kelurahan</label>
                        <select name="village_id" id="village_id" class="form-select select2 @error('village_id') is-invalid @enderror">
                            <option value="">Pilih Desa/Kelurahan</option>
                            @if($user->village)
                                <option value="{{ $user->village_id }}" selected>{{ $user->village->name }}</option>
                            @endif
                        </select>
                        @error('village_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                     <div class="col-md-12">
                         <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="isActive" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">Status Aktif</label>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4"><i class="bx bx-save me-1"></i>Perbarui</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5'
        });

        // Loop triggering
        function loadRegencies(provinceId, selectedId = null) {
            if (provinceId) {
                $.ajax({
                    url: "{{ url('/siphama/ajax/regencies') }}/" + provinceId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        var currentRegency = selectedId || $('#regency_id').val();
                        $('#regency_id').empty().append('<option value="">Pilih Kabupaten/Kota</option>');
                        $.each(data, function(key, value) {
                            var selected = (key == currentRegency) ? 'selected' : '';
                            $('#regency_id').append('<option value="' + key + '" ' + selected + '>' + value + '</option>');
                        });
                        if (!currentRegency) {
                           $('#district_id').empty().append('<option value="">Pilih Kecamatan</option>');
                           $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
                        }
                    }
                });
            }
        }

        function loadDistricts(regencyId, selectedId = null) {
             if (regencyId) {
                $.ajax({
                    url: "{{ url('/siphama/ajax/districts') }}/" + regencyId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                         var currentDistrict = selectedId || $('#district_id').val();
                        $('#district_id').empty().append('<option value="">Pilih Kecamatan</option>');
                        $.each(data, function(key, value) {
                             var selected = (key == currentDistrict) ? 'selected' : '';
                            $('#district_id').append('<option value="' + key + '" ' + selected + '>' + value + '</option>');
                        });
                         if (!currentDistrict) {
                           $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
                        }
                    }
                });
            }
        }

        function loadVillages(districtId, selectedId = null) {
             if (districtId) {
                $.ajax({
                    url: "{{ url('/siphama/ajax/villages') }}/" + districtId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                         var currentVillage = selectedId || $('#village_id').val();
                        $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
                        $.each(data, function(key, value) {
                             var selected = (key == currentVillage) ? 'selected' : '';
                            $('#village_id').append('<option value="' + key + '" ' + selected + '>' + value + '</option>');
                        });
                    }
                });
            }
        }
        
        // Auto load on init
        var fixedProvinceId = $('#province_id').val();
        var userRegencyId = "{{ $user->regency_id }}";
        var userDistrictId = "{{ $user->district_id }}";
        var userVillageId = "{{ $user->village_id }}";

        loadRegencies(fixedProvinceId, userRegencyId);
        // We need to trigger subsequent loads based on existence
        if(userRegencyId) setTimeout(function(){ loadDistricts(userRegencyId, userDistrictId); }, 500);
        if(userDistrictId) setTimeout(function(){ loadVillages(userDistrictId, userVillageId); }, 1000);

         // Dynamic Visibility
        function toggleRegionFields() {
            var selectedRole = $('#role_id').find(':selected').data('role-name');
            
            // Hide all first
            $('#container-karisidenan').addClass('d-none');
            $('#container-province').addClass('d-none');
            $('#container-regency').addClass('d-none');
            $('#container-district').addClass('d-none');
            $('#container-village').addClass('d-none');
            
            if (!selectedRole) return;

            if (selectedRole === 'superadmin') {
                // Show nothing
            } else if (selectedRole === 'admin_karisidenan') {
                $('#container-karisidenan').removeClass('d-none');
            } else if (selectedRole === 'admin_provinsi') {
                $('#container-province').removeClass('d-none');
            } else if (selectedRole === 'admin_kabkota') {
                $('#container-province').removeClass('d-none');
                $('#container-regency').removeClass('d-none');
            } else if (selectedRole === 'admin_kecamatan') {
                $('#container-province').removeClass('d-none');
                $('#container-regency').removeClass('d-none');
                $('#container-district').removeClass('d-none');
            } else if (selectedRole === 'penyuluh') {
                $('#container-province').removeClass('d-none');
                $('#container-regency').removeClass('d-none');
                $('#container-district').removeClass('d-none');
                $('#container-village').removeClass('d-none');
            }
        }

         // Bind change event
        $('#role_id').change(function() {
            toggleRegionFields();
        });

        // Trigger on init
        toggleRegionFields();

        $('#regency_id').change(function() {
            var regencyId = $(this).val();
            if (regencyId) {
               loadDistricts(regencyId);
            } else {
                $('#district_id').empty().append('<option value="">Pilih Kecamatan</option>');
                 $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
            }
        });

        $('#district_id').change(function() {
            var districtId = $(this).val();
             if (districtId) {
               loadVillages(districtId);
            } else {
                 $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
            }
        });
    });
</script>
@endpush
