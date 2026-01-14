@extends('admin.layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 display-6 text-primary">Tambah Pengguna Baru</h4>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label required">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@contoh.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label required">Role</label>
                        <select name="role_id" id="role_id" class="form-select select2 @error('role_id') is-invalid @enderror">
                            <option value="">Pilih Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" data-role-name="{{ $role->name }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->display_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label required">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Region Fields -->
                    <div class="col-12"><hr class="my-2"></div>
                    <div class="col-12"><h6 class="fw-bold text-muted">Wilayah Kerja (Opsional Sesuai Role)</h6></div>

                    <div class="col-md-6" id="container-karisidenan">
                        <label class="form-label">Karisidenan (Untuk Admin Karisidenan)</label>
                        <select name="karisidenan" class="form-select select2 @error('karisidenan') is-invalid @enderror">
                            <option value="">Pilih Karisidenan</option>
                            @foreach(['Banyumas','Pekalongan','Semarang','Surakarta','Kedu','Pati'] as $residency)
                                <option value="{{ $residency }}" {{ old('karisidenan') == $residency ? 'selected' : '' }}>{{ $residency }}</option>
                            @endforeach
                        </select>
                        @error('karisidenan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                     <div class="col-md-6" id="container-province">
                        <label class="form-label">Provinsi</label>
                        <!-- Automatically set to Jawa Tengah -->
                        <input type="text" class="form-control" value="{{ $province->name ?? 'JAWA TENGAH' }}" readonly>
                        <input type="hidden" name="province_id" id="province_id" value="{{ $province->id ?? '' }}">
                        @error('province_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6" id="container-regency">
                        <label class="form-label">Kabupaten/Kota</label>
                        <select name="regency_id" id="regency_id" class="form-select select2 @error('regency_id') is-invalid @enderror">
                            <option value="">Pilih Kabupaten/Kota</option>
                        </select>
                        @error('regency_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6" id="container-district">
                        <label class="form-label">Kecamatan</label>
                        <select name="district_id" id="district_id" class="form-select select2 @error('district_id') is-invalid @enderror">
                            <option value="">Pilih Kecamatan</option>
                        </select>
                        @error('district_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6" id="container-village">
                        <label class="form-label">Desa/Kelurahan</label>
                        <select name="village_id" id="village_id" class="form-select select2 @error('village_id') is-invalid @enderror">
                            <option value="">Pilih Desa/Kelurahan</option>
                        </select>
                        @error('village_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                     <div class="col-md-12">
                         <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="isActive" name="is_active" value="1" checked>
                            <label class="form-check-label" for="isActive">Status Aktif</label>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4"><i class="bx bx-save me-1"></i>Simpan</button>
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
        function loadRegencies(provinceId) {
            if (provinceId) {
                $.ajax({
                    url: "{{ url('/siphama/ajax/regencies') }}/" + provinceId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#regency_id').empty().append('<option value="">Pilih Kabupaten/Kota</option>');
                        $.each(data, function(key, value) {
                            $('#regency_id').append('<option value="' + key + '">' + value + '</option>');
                        });
                        $('#district_id').empty().append('<option value="">Pilih Kecamatan</option>');
                        $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
                    }
                });
            }
        }

        function loadDistricts(regencyId) {
             if (regencyId) {
                $.ajax({
                    url: "{{ url('/siphama/ajax/districts') }}/" + regencyId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#district_id').empty().append('<option value="">Pilih Kecamatan</option>');
                        $.each(data, function(key, value) {
                            $('#district_id').append('<option value="' + key + '">' + value + '</option>');
                        });
                        $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
                    }
                });
            } else {
                 $('#district_id').empty().append('<option value="">Pilih Kecamatan</option>');
                 $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
            }
        }

        function loadVillages(districtId) {
             if (districtId) {
                $.ajax({
                    url: "{{ url('/siphama/ajax/villages') }}/" + districtId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
                        $.each(data, function(key, value) {
                            $('#village_id').append('<option value="' + key + '">' + value + '</option>');
                        });
                    }
                });
            } else {
                 $('#village_id').empty().append('<option value="">Pilih Desa/Kelurahan</option>');
            }
        }

        // Initial Load
        var fixedProvinceId = $('#province_id').val();
        loadRegencies(fixedProvinceId);
        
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
            loadDistricts(regencyId);
        });

        $('#district_id').change(function() {
            var districtId = $(this).val();
            loadVillages(districtId);
        });
    });
</script>
@endpush
