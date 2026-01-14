@extends('admin.layouts.app')

@section('title', 'Master Data Periode Pengamatan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 display-6 text-primary">Kelola Periode Pengamatan</h4>
            <p class="text-muted mb-0">Atur periode waktu pengamatan serangan OPT (Musim Tanam/TB)</p>
        </div>
        <a href="{{ route('observation-periods.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="bx bx-plus"></span> Tambah Data
        </a>
    </div>



    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark"><i class="bx bx-calendar me-2 text-primary"></i>Daftar Periode</h5>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive text-nowrap mt-3">
                <table id="periods-table" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th class="bg-primary text-white" style="border-top-left-radius: 8px;">No</th>
                            <th class="bg-primary text-white">Kode</th>
                            <th class="bg-primary text-white">Nama Periode</th>
                            <th class="bg-primary text-white">Musim</th>
                            <th class="bg-primary text-white">Tanggal Mulai</th>
                            <th class="bg-primary text-white">Tanggal Selesai</th>
                            <th class="bg-primary text-white" style="border-top-right-radius: 8px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data fetched via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#periods-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('observation-periods.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'code', name: 'code', render: function(data) {
                    return '<span class="badge bg-label-primary">' + data + '</span>';
                }},
                { data: 'name', name: 'name', className: 'fw-bold' },
                { data: 'season_year', name: 'season' },
                { data: 'start_date', name: 'start_date' },
                { data: 'end_date', name: 'end_date' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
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
            },
            order: [[4, 'desc']] // Sort by start_date desc by default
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
