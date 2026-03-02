@extends('admin.layouts.app')

@section('title', 'Detail Data Pengendalian')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card page-header-card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold text-primary display-6 fs-4"><i class="bx bx-file text-primary me-2"></i>Detail Pengendalian OPT</h5>
                <p class="text-muted mb-0 ms-4 ps-1 small">Lihat detail data pengendalian</p>
            </div>
            <a href="{{ route('controls.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-info text-white p-3">
            <h5 class="mb-0 text-white"><i class="bx bx-info-circle me-2"></i>Detail Data Pengendalian</h5>
        </div>
        
        <div class="card-body p-4">
            
            {{-- Status Alert --}}
            <div class="card mb-4 bg-light border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-1">Status Laporan: <span class="badge bg-label-{{ $pestControl->status_badge }}">{{ $pestControl->status_label }}</span></h6>
                                @if($pestControl->approved_at)
                                <small class="text-muted d-block mt-2">Disetujui penuh pada: {{ \Carbon\Carbon::parse($pestControl->approved_at)->format('d/m/Y H:i') }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section 1: Informasi Dasar -->
            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3"><i class="bx bx-bug me-1"></i> Informasi Serangan & Waktu</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Serangan OPT</label>
                        <div class="form-control bg-white">
                            {{ $pestControl->pestAttack->pestType->name }} - 
                            {{ $pestControl->pestAttack->plantingArea->village->name ?? ($pestControl->pestAttack->village->name ?? '-') }} 
                            ({{ $pestControl->pestAttack->observationPeriod->name }})
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Tanggal Pengendalian</label>
                        <input type="text" class="form-control bg-white" value="{{ $pestControl->control_date->format('d F Y') }}" readonly disabled>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- Section 2: Metode Pengendalian -->
            <div class="mb-4">
                <h6 class="fw-bold text-success mb-3"><i class="bx bx-shield-plus me-1"></i> Metode & Luas Pengendalian</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="card bg-label-primary border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Pestisida Kimia</label>
                                <h5 class="mb-0">{{ $pestControl->pesticide_chemical_area }} Ha</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-success border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Pestisida Hayati</label>
                                <h5 class="mb-0">{{ $pestControl->pesticide_biological_area }} Ha</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-warning border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Pemberantasan</label>
                                <h5 class="mb-0">{{ $pestControl->eradication_area }} Ha</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-info border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Metode Lain</label>
                                <h5 class="mb-0">{{ $pestControl->other_method_area }} Ha</h5>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-primary mt-3">
                    <strong>Total Luas Pengendalian:</strong> <span class="fw-bold fs-5">{{ $pestControl->total_method }}</span> Ha
                </div>
            </div>

            <hr class="my-4">

            <!-- Section 3: Detail Metode -->
            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3"><i class="bx bx-detail me-1"></i> Detail Metode</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">Deskripsi Metode</label>
                        <div class="p-2 bg-light border rounded">
                            {{ $pestControl->control_method_description ?? '-' }}
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">Metode Pemberantasan</label>
                        <input type="text" class="form-control" value="{{ $pestControl->eradication_method ?? '-' }}" readonly disabled>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold small">Metode Lain</label>
                        <input type="text" class="form-control" value="{{ $pestControl->other_method ?? '-' }}" readonly disabled>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- Section 4: Biaya & Efektivitas -->
            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3"><i class="bx bx-money me-1"></i> Biaya & Efektivitas</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Biaya Pengendalian</label>
                        <input type="text" class="form-control" value="Rp {{ number_format($pestControl->cost, 0, ',', '.') }}" readonly disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Efektivitas</label>
                        <input type="text" class="form-control" value="{{ $pestControl->effectiveness_percentage }}%" readonly disabled>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- Notes -->
            <div class="mb-4">
                <label class="form-label fw-bold">Catatan Tambahan</label>
                <div class="p-3 bg-light rounded border">
                    {{ $pestControl->notes ?? 'Tidak ada catatan.' }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
