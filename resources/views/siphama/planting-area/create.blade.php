@extends('admin.layouts.app')

@section('title', 'Tambah Hamparan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 display-6 text-primary">Tambah Hamparan Baru</h4>
        <a href="{{ route('planting-area.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('planting-area.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="regency_id" class="form-label fw-bold small">Kabupaten/Kota <span class="text-danger">*</span></label>
                        <select id="regency_id" name="regency_id" class="form-select select2" required {{ auth()->user()->regency_id ? 'disabled' : '' }}>
                            <option value="">Pilih Kabupaten</option>
                            @foreach($regencies as $regency)
                                <option value="{{ $regency->id }}" {{ (old('regency_id') == $regency->id || auth()->user()->regency_id == $regency->id) ? 'selected' : '' }}>
                                    {{ $regency->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                            <label for="district_id" class="form-label fw-bold small">Kecamatan <span class="text-danger">*</span></label>
                            <select id="district_id" name="district_id" class="form-select select2" required>
                                <option value="">Pilih Kecamatan</option>
                            </select>
                        </div>

                    <div class="col-md-4 mb-3">
                        <label for="village_id" class="form-label fw-bold small">Desa/Kelurahan <span class="text-danger">*</span></label>
                        <select id="village_id" name="village_id" class="form-select select2" required>
                            <option value="">Pilih Desa</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label required">Periode Observasi</label>
                        <select id="observation_period_id" name="observation_period_id" class="form-select select2" required>
                            <option value="">Pilih Periode</option>
                            @foreach($period as $s)
                                  <option value="{{ $s->id }}" {{ old('observation_period_id') == $s->id ? 'selected' : '' }}>{{ "{$s->name} - {$s->season}" }}
                                  </option>
                            @endforeach
                        </select>
                        @error('observation_period_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Komoditas</label>
                        <select id="commodity_id" name="commodity_id" class="form-select select2" required>
                            <option value="">Pilih Komoditas</option>
                            @foreach($commodity as $s)
                                  <option value="{{ $s->id }}" {{ old('commodity_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}
                                  </option>
                            @endforeach
                        </select>
                        @error('commodity_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Varietas</label>
                        <select id="variety_id" name="variety_id" class="form-select select2">
                            <option value="">Pilih Varietas</option>
                            @foreach($varietas as $s)
                                  <option value="{{ $s->id }}" {{ old('variety_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}
                                  </option>
                            @endforeach
                        </select>
                        @error('variety_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Luas Area (Ha)</label>
                        <input type="number" name="total_area" class="form-control @error('total_area') is-invalid @enderror">
                        @error('total_area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Umur Minimal Tanaman (Hari)</label>
                        <input type="number" name="planting_age_min" class="form-control @error('planting_age_min') is-invalid @enderror">
                        @error('planting_age_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Umur Maximal Tanaman (Hari)</label>
                        <input type="number" name="planting_age_max" class="form-control @error('planting_age_max') is-invalid @enderror">
                        @error('planting_age_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Umur Tanaman Format Text</label>
                        <input type="text" name="planting_age_text" class="form-control @error('planting_age_text') is-invalid @enderror">
                        <small class="text-muted">Contoh : 40-50 HST</small>
                        @error('planting_age_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Latitude</label>
                        <textarea name="latitude" id="latitude" cols="30" rows="3" class="form-control" @error('latitude') is-invalid @enderror"></textarea>
                        @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Longitude</label>
                        <textarea name="longitude" id="longitude" cols="30" rows="3" class="form-control" @error('longitude') is-invalid @enderror"></textarea>
                        @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- <div class="col-md-4">
                        <label class="form-label required">Sumber Data</label>
                        <input type="text" name="data_soure" class="form-control @error('data_soure') is-invalid @enderror">
                        <small class="text-muted">Contoh : Manual</small>
                        @error('data_soure')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div> --}}

                    <div class="col-md-4">
                        <label class="form-label required">Sheet Sumber</label>
                        <input type="text" name="source_sheet" class="form-control @error('source_sheet') is-invalid @enderror">
                        <small class="text-muted">Contoh : BMS, TMG, dll</small>
                        @error('source_sheet')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                     <div class="col-md-4">
                        <label class="form-label required">Keterangan</label>
                        <textarea name="notes" id="notes" cols="30" rows="3" class="form-control" @error('notes') is-invalid @enderror"></textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
    // Initialize Select2
    $('.select2').select2({ theme: 'bootstrap-5' });

    // Dependent Dropdowns
    const regencyId = '{{ auth()->user()->regency_id }}' || $('#regency_id').val();
    
    function loadDistricts(rId) {
        if(!rId) return;
        $.get(`{{ url('/siphama/api/districts') }}/${rId}`, function(data) {
            let options = '<option value="">Pilih Kecamatan</option>';
            data.forEach(item => options += `<option value="${item.id}">${item.name}</option>`);
            $('#district_id').html(options);
        });
    }

    if(regencyId) loadDistricts(regencyId);

    $('#regency_id').change(function() {
        loadDistricts($(this).val());
        $('#village_id').html('<option value="">-</option>');
    });

    $('#district_id').change(function() {
        const districtId = $(this).val();
        if(!districtId) return;
        $.get(`{{ url('/siphama/api/villages') }}/${districtId}`, function(data) {
            let options = '<option value="">Pilih Desa</option>';
            data.forEach(item => options += `<option value="${item.id}">${item.name}</option>`);
            $('#village_id').html(options);
        });
    });

    $('#village_id').change(function() {
        const villageId = $(this).val();
    });

});
</script>
@endpush