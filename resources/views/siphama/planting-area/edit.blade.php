@extends('admin.layouts.app')

@section('title', 'Edit Hamparan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 display-6 text-primary">Edit Hamparan Baru</h4>
        <a href="{{ route('planting-area.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('planting-area.update', $planting->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="regency_id" class="form-label fw-bold small">Kabupaten/Kota <span class="text-danger">*</span></label>
                        <select id="regency_id" name="regency_id" class="form-select select2" required {{ auth()->user()->regency_id ? 'disabled' : '' }}>
                            <option value="">Pilih Kabupaten</option>
                            @foreach ($regencies as $c)
                                <option value="{{ $c->id }}"
                                    {{ old('regency_id', $planting->regency_id ?? '') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="district_id" class="form-label fw-bold small">Kecamatan <span class="text-danger">*</span></label>
                        <select id="district_id" name="district_id" class="form-select select2" required>
                            <option value="">Pilih Kecamatan</option>
                            @foreach ($districts as $c)
                                <option value="{{ $c->id }}"
                                    {{ old('district_id', $planting->district_id) == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="village_id" class="form-label fw-bold small">Desa/Kelurahan <span class="text-danger">*</span></label>
                        <select id="village_id" name="village_id" class="form-select select2" required>
                            <option value="">Pilih Desa</option>
                            @foreach ($villages as $c)
                                <option value="{{ $c->id }}"
                                    {{ old('village_id', $planting->village_id) == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label required">Periode Observasi</label>
                        <select id="observation_period_id" name="observation_period_id" class="form-select select2" required>
                            <option value="">Pilih Periode</option>
                            @foreach($period as $s)
                                  <option value="{{ $s->id }}" {{ old('observation_period_id', $planting->observation_period_id) == $s->id ? 'selected' : '' }}>{{ "{$s->name} - {$s->season}" }}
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
                                  <option value="{{ $s->id }}" {{ old('commodity_id', $planting->commodity_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}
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
                                  <option value="{{ $s->id }}" {{ old('variety_id', $planting->variety_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}
                                  </option>
                            @endforeach
                        </select>
                        @error('variety_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Luas Area (Ha)</label>
                        <input type="number" name="total_area" value="{{ $planting->total_area ?? 0 }}" class="form-control  @error('total_area') is-invalid @enderror">
                        @error('total_area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Umur Minimal Tanaman (Hari)</label>
                        <input type="number" name="planting_age_min" value="{{ $planting->planting_age_min ?? 0 }}" class="form-control @error('planting_age_min') is-invalid @enderror">
                        @error('planting_age_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Umur Maximal Tanaman (Hari)</label>
                        <input type="number" name="planting_age_max" value="{{ $planting->planting_age_max ?? 0 }}" class="form-control @error('planting_age_max') is-invalid @enderror">
                        @error('planting_age_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Umur Tanaman Format Text</label>
                        <input type="text" name="planting_age_text" value="{{ $planting->planting_age_text }}"  class="form-control @error('planting_age_text') is-invalid @enderror">
                        <small class="text-muted">Contoh : 40-50 HST</small>
                        @error('planting_age_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Latitude</label>
                        <textarea name="latitude" id="latitude" cols="30" rows="3" class="form-control" @error('latitude') is-invalid @enderror">{{ $planting->latitude ?? '-' }}</textarea>
                        @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label required">Longitude</label>
                        <textarea name="longitude" id="longitude" cols="30" rows="3" class="form-control" @error('longitude') is-invalid @enderror">{{ $planting->longitude ?? '-' }}</textarea>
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
                        <input type="text" name="source_sheet" class="form-control @error('source_sheet') is-invalid @enderror" value="{{ $planting->source_sheet ?? '-' }}">
                        <small class="text-muted">Contoh : BMS, TMG, dll</small>
                        @error('source_sheet')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                     <div class="col-md-4">
                        <label class="form-label required">Keterangan</label>
                        <textarea name="notes" id="notes" cols="30" rows="3" class="form-control" @error('notes') is-invalid @enderror">{{ $planting->notes ?? '-' }}</textarea>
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
    $('.select2').select2({ theme: 'bootstrap-5' });

    $('#regency_id').on('change', function () {
        const regencyId = $(this).val();
        if (!regencyId) return;

        $.get(`{{ url('/siphama/api/districts') }}/${regencyId}`, function(data) {
            let options = '<option value="">Pilih Kecamatan</option>';
            data.forEach(item => {
                options += `<option value="${item.id}">${item.name}</option>`;
            });
            $('#district_id').html(options).trigger('change');
        });
    });

    $('#district_id').on('change', function () {
        const districtId = $(this).val();
        if (!districtId) return;

        $.get(`{{ url('/siphama/api/villages') }}/${districtId}`, function(data) {
            let options = '<option value="">Pilih Desa</option>';
            data.forEach(item => {
                options += `<option value="${item.id}">${item.name}</option>`;
            });
            $('#village_id').html(options);
        });
    });
});

</script>
@endpush