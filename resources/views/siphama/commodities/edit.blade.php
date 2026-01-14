@extends('admin.layouts.app')

@section('title', 'Edit Komoditas')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card page-header-card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold text-primary display-6 fs-4"> <i class="bx bx-edit text-primary me-2"></i>Edit Komoditas</h5>
                <p class="text-muted mb-0 ms-4 ps-1 small">Perbarui data komoditas yang ada</p>
            </div>
            <a href="{{ route('commodities.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <!-- Green Header -->
        <div class="card-header bg-primary text-white p-3">
            <h5 class="mb-0 text-white"><i class="bx bx-info-circle me-2"></i>Informasi Komoditas</h5>
        </div>
        
        <div class="card-body p-4">
            <form action="{{ route('commodities.update', $commodity->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="code" class="form-label fw-bold text-uppercase" style="font-size: 0.8rem;">Kode Komoditas <span class="text-danger">*</span></label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text bg-white border-end-0"><i class="bx bx-barcode"></i></span>
                            <input type="text" class="form-control border-start-0 ps-1" id="code" name="code" value="{{ $commodity->code }}" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="name" class="form-label fw-bold text-uppercase" style="font-size: 0.8rem;">Nama Komoditas <span class="text-danger">*</span></label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text bg-white border-end-0"><i class="bx bxs-leaf"></i></span>
                            <input type="text" class="form-control border-start-0 ps-1" id="name" name="name" value="{{ $commodity->name }}" required>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4">
                        <label for="description" class="form-label fw-bold text-uppercase" style="font-size: 0.8rem;">Keterangan</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text bg-white border-end-0 align-items-start pt-2"><i class="bx bx-detail"></i></span>
                            <textarea class="form-control border-start-0 ps-1" id="description" name="description" rows="3">{{ $commodity->description }}</textarea>
                        </div>
                    </div>
                    
                    <!-- Is Active Toggle -->
                    <div class="col-md-12 mb-2">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ $commodity->is_active ? 'checked' : '' }}>
                            <label class="form-check-label text-dark fw-bold" for="is_active">Aktif</label>
                            <div class="form-text mt-0">Komoditas akan ditampilkan dalam pilihan jika aktif.</div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="{{ route('commodities.index') }}" class="btn btn-secondary px-4">
                        <i class="bx bx-x me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bx bx-save me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
