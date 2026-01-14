@extends('admin.layouts.app')

@section('title', 'Edit Varietas')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 display-6 text-primary">Edit Varietas</h4>
        <a href="{{ route('varieties.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('varieties.update', $variety->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Komoditas</label>
                        <select name="commodity_id" class="form-select select2 @error('commodity_id') is-invalid @enderror">
                            <option value="">Pilih Komoditas</option>
                            @foreach($commodities as $commodity)
                                <option value="{{ $commodity->id }}" {{ old('commodity_id', $variety->commodity_id) == $commodity->id ? 'selected' : '' }}>{{ $commodity->name }}</option>
                            @endforeach
                        </select>
                        @error('commodity_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kode (Opsional)</label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $variety->code) }}" placeholder="Kode unik varietas">
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    
                    <div class="col-md-12">
                        <label class="form-label required">Nama Varietas</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $variety->name) }}" placeholder="Contoh: Ciherang">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Umur Tanam Minimal (Hari)</label>
                        <input type="number" name="planting_age_min" class="form-control @error('planting_age_min') is-invalid @enderror" value="{{ old('planting_age_min', $variety->planting_age_min) }}">
                        @error('planting_age_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Umur Tanam Maksimal (Hari)</label>
                        <input type="number" name="planting_age_max" class="form-control @error('planting_age_max') is-invalid @enderror" value="{{ old('planting_age_max', $variety->planting_age_max) }}">
                        @error('planting_age_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-12">
                         <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="isActive" name="is_active" value="1" {{ old('is_active', $variety->is_active) ? 'checked' : '' }}>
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
    });
</script>
@endpush
