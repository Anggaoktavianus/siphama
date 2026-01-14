@extends('admin.layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 display-6 text-primary">Kelola Pengguna</h4>
            <p class="text-muted mb-0">Atur akses pengguna sistem (Admin, Dinas, PPL, dll)</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="bx bx-plus"></span> Tambah Pengguna
        </a>
    </div>



    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark"><i class="bx bx-user me-2 text-primary"></i>Daftar Pengguna</h5>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive text-nowrap mt-3">
                <table id="users-table" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th class="bg-primary text-white" style="border-top-left-radius: 8px;">No</th>
                            <th class="bg-primary text-white">Nama Lengkap</th>
                            <th class="bg-primary text-white">Email</th>
                            <th class="bg-primary text-white">Role</th>
                            <th class="bg-primary text-white">Status</th>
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
        $('#users-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('users.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'role_display', name: 'role.display_name' },
                { data: 'status_display', name: 'is_active' },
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
            }
        });

        // SweetAlert Success
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                customClass: { confirmButton: 'btn btn-primary' },
                buttonsStyling: false,
                timer: 3000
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
