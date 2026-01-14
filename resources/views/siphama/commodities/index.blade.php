@extends('admin.layouts.app')

@section('title', 'Master Data Komoditas')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 display-6 text-primary">Kelola Komoditas</h4>
            <p class="text-muted mb-0">Buat dan kelola data komoditas tanaman untuk organisasi yang lebih baik</p>
        </div>
        <a href="{{ route('commodities.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="bx bx-plus"></span> Tambah Data
        </a>
    </div>

    <!-- Stats Section -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Komoditas</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $totalCommodities }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-primary rounded p-2 d-flex align-items-center justify-content-center">
                        <i class="bx bxs-leaf fs-3 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Aktif</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $activeCommodities }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-success rounded p-2 d-flex align-items-center justify-content-center">
                        <i class="bx bx-show fs-3 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Non-Aktif</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $inactiveCommodities }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-warning rounded p-2 d-flex align-items-center justify-content-center">
                        <i class="bx bx-hide fs-3 text-warning"></i>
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
                <input type="text" class="form-control border-0 shadow-none" id="customSearch" placeholder="Cari data komoditas..." aria-label="Cari data komoditas..." aria-describedby="basic-addon-search31">
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark"><i class="bx bx-list-ul me-2 text-primary"></i>Daftar Komoditas</h5>
            <small class="text-muted">Menampilkan semua data</small>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive text-nowrap mt-3">
                <table id="commodities-table" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th class="bg-primary text-white" style="border-top-left-radius: 8px;">No</th>
                            <th class="bg-primary text-white">Kode</th>
                            <th class="bg-primary text-white">Nama Komoditas</th>
                            <th class="bg-primary text-white">Keterangan</th>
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
    var table = $('#commodities-table').DataTable({
        dom: 'rtip', // Hide default search box and info, keep processing, table, pagination
        processing: true,
        serverSide: true,
        ajax: '{{ route("commodities.index") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'code', name: 'code' },
            { data: 'name', name: 'name' },
            { data: 'description', name: 'description' },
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
            showConfirmButton: false,
            customClass: { confirmButton: 'btn btn-primary' },
            buttonsStyling: false
        });
    @endif

    // SweetAlert Delete Confirmation
    $(document).on('click', '.delete-record', function() {
        var url = $(this).data('route');
        var token = $('meta[name="csrf-token"]').attr('content');
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                confirmButton: 'btn btn-primary me-3',
                cancelButton: 'btn btn-label-secondary'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.isConfirmed) {
                var form = $('<form action="' + url + '" method="POST">' +
                    '<input type="hidden" name="_method" value="DELETE">' +
                    '<input type="hidden" name="_token" value="' + token + '">' +
                    '</form>');
                $('body').append(form);
                form.submit();
            }
        });
    });
});
</script>
@endpush
