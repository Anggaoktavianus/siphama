@extends('admin.layouts.app')

@section('title', 'Edit Hamparan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Master Data / Hamparan /</span> Edit</h4>

    <div class="row">
        <div class="col-xl">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Form Edit Hamparan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('siphama.planting-areas.update', $plantingArea->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- PERIODE -->
                        <div class="mb-3">
                            <label class="form-label" for="observation_period_id">Periode Pengamatan <span class="text-danger">*</span></label>
                            <select class="form-select select2" id="observation_period_id" name="observation_period_id" required>
                                <option value="">Pilih Periode</option>
                                @foreach($activePeriods as $period)
                                    <option value="{{ $period->id }}" {{ (old('observation_period_id') ?? $plantingArea->observation_period_id) == $period->id ? 'selected' : '' }}>
                                        {{ $period->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- LOKASI -->
                        <h6 class="mt-4">Lokasi Lahan</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="regency_id">Kabupaten <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="regency_id" name="regency_id" required>
                                    <option value="">Pilih Kabupaten</option>
                                    @foreach($regencies as $regency)
                                        <option value="{{ $regency->id }}" {{ (old('regency_id') ?? $plantingArea->regency_id) == $regency->id ? 'selected' : '' }}>
                                            {{ $regency->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="district_id">Kecamatan <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="district_id" name="district_id" required>
                                    <option value="">Pilih Kecamatan</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}" {{ (old('district_id') ?? $plantingArea->district_id) == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="village_id">Desa <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="village_id" name="village_id" required>
                                    <option value="">Pilih Desa</option>
                                    @foreach($villages as $village)
                                        <option value="{{ $village->id }}" {{ (old('village_id') ?? $plantingArea->village_id) == $village->id ? 'selected' : '' }}>
                                            {{ $village->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- KOMODITAS & DATA LAHAN -->
                        <h6 class="mt-4">Data Lahan</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="commodity_id">Komoditas <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="commodity_id" name="commodity_id" required>
                                    <option value="">Pilih Komoditas</option>
                                    @foreach($commodities as $commodity)
                                        <option value="{{ $commodity->id }}" {{ (old('commodity_id') ?? $plantingArea->commodity_id) == $commodity->id ? 'selected' : '' }}>
                                            {{ $commodity->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="total_area">Luas Lahan (Ha) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" id="total_area" name="total_area" value="{{ old('total_area') ?? $plantingArea->total_area }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="variety_text">Varietas</label>
                                <!-- Using variety_text for now as master data might be incomplete -->
                                <input type="text" class="form-control" id="variety_text" name="variety_text" value="{{ old('variety_text') ?? ($plantingArea->variety->name ?? $plantingArea->variety_text) }}" placeholder="Contoh: IR-64">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="planting_age_text">Umur Tanaman</label>
                                <input type="text" class="form-control" id="planting_age_text" name="planting_age_text" value="{{ old('planting_age_text') ?? $plantingArea->planting_age_text }}" placeholder="Contoh: 7-100 HST">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
                        <a href="{{ route('siphama.planting-areas.index') }}" class="btn btn-secondary mt-3">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2();

        // Location Cascading
        $('#regency_id').change(function() {
            var id = $(this).val();
            $('#district_id').empty().append('<option value="">Pilih Kecamatan</option>');
            $('#village_id').empty().append('<option value="">Pilih Desa</option>');
            
            if(id) {
                $.get("{{ url('siphama/api/districts') }}/" + id, function(data) {
                    $.each(data, function(key, value) {
                        $('#district_id').append('<option value="'+value.id+'">'+value.name+'</option>');
                    });
                });
            }
        });

        $('#district_id').change(function() {
            var id = $(this).val();
            $('#village_id').empty().append('<option value="">Pilih Desa</option>');
            
            if(id) {
                $.get("{{ url('siphama/api/villages') }}/" + id, function(data) {
                    $.each(data, function(key, value) {
                        $('#village_id').append('<option value="'+value.id+'">'+value.name+'</option>');
                    });
                });
            }
        });
    });
</script>
@endpush
@endsection
