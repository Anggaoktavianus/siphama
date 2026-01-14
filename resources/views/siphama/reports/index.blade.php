@extends('admin.layouts.app')

@section('title', 'Laporan SIPHAMA')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Laporan /</span> Generate Laporan</h4>
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header">Filter Laporan</h5>
                <div class="card-body">
                    <form action="{{ route('reports.generate') }}" method="POST" target="_blank">
                        @csrf
                        <div class="mb-3">
                            <label for="report_type" class="form-label">Jenis Laporan</label>
                            <select id="report_type" name="report_type" class="form-select" required>
                                <option value="attacks">Laporan Serangan OPT</option>
                                <option value="controls">Laporan Pengendalian OPT</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Periode Tanggal</label>
                            <div class="input-group">
                                <input type="date" class="form-control" name="start_date" value="{{ date('Y-m-01') }}" required>
                                <span class="input-group-text">s/d</span>
                                <input type="date" class="form-control" name="end_date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="regency_id" class="form-label">Kabupaten / Kota</label>
                            <select id="regency_id" name="regency_id" class="form-select select2">
                                <option value="">Semua Kabupaten</option>
                                @foreach($regencies as $regency)
                                    <option value="{{ $regency->id }}">{{ $regency->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bx bx-printer me-1"></i> Tampilkan Laporan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Excel Export Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header bg-label-success">
                    <i class="bx bx-file-blank me-2"></i>Export Excel - Format CSV
                </h5>
                <div class="card-body">
                    <p class="text-muted">Generate laporan Excel dengan format sesuai CSV original (32 kolom)</p>
                    
                    <form action="{{ route('reports.excel') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="observation_period_id" class="form-label">Periode Pengamatan</label>
                                <select id="observation_period_id" name="observation_period_id" class="form-select">
                                    <option value="">Semua Periode</option>
                                    @foreach($observationPeriods ?? [] as $period)
                                        <option value="{{ $period->id }}">{{ $period->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="excel_regency_id" class="form-label">Kabupaten / Kota</label>
                                <select id="excel_regency_id" name="regency_id" class="form-select">
                                    <option value="">Semua Kabupaten</option>
                                    @foreach($regencies as $regency)
                                        <option value="{{ $regency->id }}">{{ $regency->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="commodity_id" class="form-label">Komoditas</label>
                                <select id="commodity_id" name="commodity_id" class="form-select">
                                    <option value="">Semua Komoditas</option>
                                    @foreach($commodities ?? [] as $commodity)
                                        <option value="{{ $commodity->id }}">{{ $commodity->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="pest_type_id" class="form-label">Jenis OPT</label>
                                <select id="pest_type_id" name="pest_type_id" class="form-select">
                                    <option value="">Semua OPT</option>
                                    @foreach($pestTypes ?? [] as $pestType)
                                        <option value="{{ $pestType->id }}">{{ $pestType->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success">
                            <i class="bx bx-download me-1"></i> Download Excel
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
