@extends('admin.layouts.app')

@section('title', 'Master Data Jenis OPT')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 display-6 text-primary">Kelola Jenis OPT</h4>
            <p class="text-muted mb-0">Manajemen data Organisme Pengganggu Tanaman (Hama & Penyakit)</p>
        </div>
        <a href="{{ route('pest-types.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="bx bx-plus"></span> Tambah Data
        </a>
    </div>

    <!-- Stats Section -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Jenis OPT</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $totalTypes }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-primary rounded p-2 d-flex align-items-center justify-content-center">
                        <i class="bx bxs-bug fs-3 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Hama</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $pestCount }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-danger rounded p-2 d-flex align-items-center justify-content-center">
                        <i class="bx bxs-skull fs-3 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Penyakit</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $diseaseCount }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-warning rounded p-2 d-flex align-items-center justify-content-center">
                        <i class="bx bxs-virus fs-3 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section (Simple Search) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="input-group input-group-merge">
                <span class="input-group-text bg-transparent border-0 ps-2" id="basic-addon-search31"><i class="bx bx-search"></i></span>
                <input type="text" class="form-control border-0 shadow-none" id="customSearch" placeholder="Cari jenis OPT..." aria-label="Cari jenis OPT..." aria-describedby="basic-addon-search31">
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark"><i class="bx bx-list-ul me-2 text-primary"></i>Daftar Jenis OPT</h5>
            <small class="text-muted">Menampilkan semua data</small>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive text-nowrap mt-3">
                <table id="pest-types-table" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th class="bg-primary text-white" style="border-top-left-radius: 8px;">No</th>
                            <th class="bg-primary text-white">Kode</th>
                            <th class="bg-primary text-white">Nama Umum</th>
                            <th class="bg-primary text-white">Nama Ilmiah</th>
                            <th class="bg-primary text-white">Kategori</th>
                            <th class="bg-primary text-white">Status</th>
                            <th class="bg-primary text-white" style="border-top-right-radius: 8px;">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    var table = $('#pest-types-table').DataTable({
        dom: 'rtip',
        processing: true,
        serverSide: true,
        ajax: '{{ route("pest-types.index") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'code', name: 'code' },
            { data: 'name', name: 'name' },
            { data: 'scientific_name', name: 'scientific_name' },
            { data: 'category', name: 'category' },
            { data: 'is_active', name: 'is_active' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            url: "{{ asset('backend/assets/js/datatables-id.json') }}"
        }
    });

    // Custom Search
    $('#customSearch').on('keyup', function() {
        table.search(this.value).draw();
    });

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
});
</script>
@endpush
