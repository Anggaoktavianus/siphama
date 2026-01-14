@extends('admin.layouts.app')

@section('title', 'Master Data Pestisida')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 display-6 text-primary">Kelola Pestisida</h4>
            <p class="text-muted mb-0">Atur database pestisida dan bahan pengendali (Kimia, Hayati, Organik)</p>
        </div>
        <a href="{{ route('pesticides.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="bx bx-plus"></span> Tambah Data
        </a>
    </div>

    <!-- Stats Section -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Data</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $totalPesticides }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-primary rounded p-2 d-flex align-items-center justify-content-center">
                        <i class="bx bx-cube-alt fs-3 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Pestisida Kimia</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $chemicalPesticides }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-danger rounded p-2 d-flex align-items-center justify-content-center">
                        <i class="bx bx-droplet fs-3 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Hayati & Organik</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $organicPesticides }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-success rounded p-2 d-flex align-items-center justify-content-center">
                        <i class="bx bx-leaf fs-3 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark"><i class="bx bx-list-ul me-2 text-primary"></i>Daftar Pestisida</h5>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive text-nowrap mt-3">
                <table id="pesticides-table" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th class="bg-primary text-white" style="border-top-left-radius: 8px;">No</th>
                            <th class="bg-primary text-white">Kode</th>
                            <th class="bg-primary text-white">Nama Merk</th>
                            <th class="bg-primary text-white">Jenis</th>
                            <th class="bg-primary text-white">Bahan Aktif</th>
                            <th class="bg-primary text-white">Target OPT</th>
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
    var table = $('#pesticides-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("pesticides.index") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'code', name: 'code', render: function(data) {
                return '<span class="fw-semibold">' + (data || '-') + '</span>';
            }},
            { data: 'name', name: 'name', className: 'fw-bold' },
            { data: 'type', name: 'type' },
            { data: 'active_ingredient', name: 'active_ingredient' },
            { data: 'target_pest', name: 'target_pest' },
            { data: 'status', name: 'is_active' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            // Inline Bahasa Indonesia
            "sEmptyTable":   "Tidak ada data yang tersedia pada tabel ini",
            "sProcessing":   "Sedang memproses...",
            "sLengthMenu":   "Tampilkan _MENU_ entri",
            "sZeroRecords":  "Tidak ditemukan data yang sesuai",
            "sInfo":         "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            "sInfoEmpty":    "Menampilkan 0 sampai 0 dari 0 entri",
            "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
            "sInfoPostFix":  "",
            "sSearch":       "Cari:",
            "sUrl":          "",
            "oPaginate": {
                "sFirst":    "Pertama",
                "sPrevious": "Sebelumnya",
                "sNext":     "Selanjutnya",
                "sLast":     "Terakhir"
            }
        }
    });

    // SweetAlert Success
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
