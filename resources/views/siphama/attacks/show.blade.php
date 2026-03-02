@extends('admin.layouts.app')

@section('title', 'Detail Data Serangan OPT')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card page-header-card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold text-primary display-6 fs-4"> <i class="bx bx-file text-primary me-2"></i>Detail Serangan OPT</h5>
                <p class="text-muted mb-0 ms-4 ps-1 small">Lihat detail laporan serangan hama & penyakit</p>
            </div>
            <a href="{{ route('attacks.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-info text-white p-3">
            <h5 class="mb-0 text-white"><i class="bx bx-info-circle me-2"></i>Detail Laporan Serangan</h5>
        </div>
        
        <div class="card-body p-4">
            
            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3"><i class="bx bx-calendar me-1"></i> Informasi Pengamatan</h6>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Periode</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->observationPeriod->name }} ({{ $pestAttack->observationPeriod->start_date->format('d/m') }} - {{ $pestAttack->observationPeriod->end_date->format('d/m') }})" readonly disabled>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Tanggal</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->observation_date->format('d F Y') }}" readonly disabled>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Bulan</label>
                        <input type="text" class="form-control" value="{{ DateTime::createFromFormat('!m', $pestAttack->observation_month)->format('F') }}" readonly disabled>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Jenis OPT</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->pestType->name }}" readonly disabled>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="mb-4">
                <h6 class="fw-bold text-primary mb-3"><i class="bx bx-map-pin me-1"></i> Lokasi & Hamparan</h6>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Kabupaten/Kota</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->regency->name }}" readonly disabled>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Kecamatan</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->district->name }}" readonly disabled>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Desa/Kelurahan</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->village->name ?? '-' }}" readonly disabled>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Komoditas</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->commodity->name }}" readonly disabled>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Varietas</label>
                        <div class="form-control disabled bg-light">
                            @foreach($pestAttack->varieties as $variety)
                                <span class="badge bg-label-primary">{{ $variety->name }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold small">Luas Hamparan (Ha)</label>
                        <div class="input-group">
                            <input type="text" class="form-control" value="{{ $pestAttack->total_area }}" readonly disabled>
                            <span class="input-group-text">Ha</span>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- Information Cards for Areas -->
            <div class="mb-4">
                <h6 class="fw-bold text-warning mb-3"><i class="bx bx-history me-1"></i> SISA SERANGAN</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="card bg-label-info border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Ringan</label>
                                <h5 class="mb-0">{{ $pestAttack->remaining_light }} Ha</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-warning border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Sedang</label>
                                <h5 class="mb-0">{{ $pestAttack->remaining_moderate }} Ha</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-danger border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Berat</label>
                                <h5 class="mb-0">{{ $pestAttack->remaining_severe }} Ha</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-dark text-white border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1 text-white">PUSO</label>
                                <h5 class="mb-0 text-white">{{ $pestAttack->remaining_puso }} Ha</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <strong>Total Sisa:</strong> {{ $pestAttack->total_remaining }} Ha
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-danger mb-3"><i class="bx bx-plus-circle me-1"></i> TAMBAH SERANGAN</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="card bg-label-info border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Ringan</label>
                                <h5 class="mb-0">{{ $pestAttack->new_light }} Ha</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-warning border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Sedang</label>
                                <h5 class="mb-0">{{ $pestAttack->new_moderate }} Ha</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-label-danger border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1">Berat</label>
                                <h5 class="mb-0">{{ $pestAttack->new_severe }} Ha</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-dark text-white border-0">
                            <div class="card-body p-3">
                                <label class="small fw-bold mb-1 text-white">PUSO</label>
                                <h5 class="mb-0 text-white">{{ $pestAttack->new_puso }} Ha</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <strong>Total Tambah:</strong> {{ $pestAttack->total_new }} Ha
                </div>
            </div>

             <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card border border-success">
                        <div class="card-body">
                             <h6 class="fw-bold text-success mb-2">Luas Terkendali</h6>
                             <h4 class="mb-0">{{ $pestAttack->controlled_area }} Ha</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border border-primary">
                        <div class="card-body">
                             <h6 class="fw-bold text-primary mb-2">Luas Panen</h6>
                             <h4 class="mb-0">{{ $pestAttack->harvested_area }} Ha</h4>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="mb-4">
                <h6 class="fw-bold text-success mb-3"><i class="bx bx-check-circle me-1"></i> STATUS SERANGAN AKHIR</h6>
                 <div class="alert alert-primary">
                     <div class="row align-items-center">
                         <div class="col-md-6">
                             <h5 class="mb-0">Total Luas Serangan: <strong>{{ $pestAttack->total_attack_area }} Ha</strong></h5>
                         </div>
                         <div class="col-md-6 text-end">
                            <span class="badge bg-label-{{ $pestAttack->status_badge }} fs-6">{{ $pestAttack->status_label }}</span>
                         </div>
                     </div>
                 </div>
                 
                 <div class="row g-3">
                    <div class="col-md-3">
                        <label class="small fw-bold mb-1">Akhir Ringan</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->final_light }} Ha" readonly disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold mb-1">Akhir Sedang</label>
                       <input type="text" class="form-control" value="{{ $pestAttack->final_moderate }} Ha" readonly disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold mb-1">Akhir Berat</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->final_severe }} Ha" readonly disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold mb-1">Akhir PUSO</label>
                        <input type="text" class="form-control" value="{{ $pestAttack->final_puso }} Ha" readonly disabled>
                    </div>
                 </div>
                 
                 <div class="mt-3">
                     <label class="fw-bold small">Luas Waspada:</label> {{ $pestAttack->alert_area }} Ha
                 </div>
            </div>

            <hr class="my-4">

            <div class="mb-4">
                <label class="form-label fw-bold">Catatan Tambahan</label>
                <div class="p-3 bg-light rounded border">
                    {{ $pestAttack->notes ?? 'Tidak ada catatan.' }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
