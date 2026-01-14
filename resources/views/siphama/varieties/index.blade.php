@extends('admin.layouts.app')

@section('title', 'Master Data Varietas')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 display-6 text-primary">Kelola Varietas</h4>
            <p class="text-muted mb-0">Atur data varietas tanaman untuk setiap komoditas</p>
        </div>
        <a href="{{ route('varieties.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <span class="bx bx-plus"></span> Tambah Data
        </a>
    </div>



    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark"><i class="bx bx-list-ul me-2 text-primary"></i>Daftar Varietas</h5>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive text-nowrap mt-3">
                <table class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th class="bg-primary text-white" style="border-top-left-radius: 8px;">Komoditas</th>
                            <th class="bg-primary text-white">Kode</th>
                            <th class="bg-primary text-white">Nama Varietas</th>
                            <th class="bg-primary text-white">Umur Tanam (Hari)</th>
                            <th class="bg-primary text-white">Status</th>
                            <th class="bg-primary text-white" style="border-top-right-radius: 8px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($varieties as $variety)
                        <tr>
                            <td>
                                @if($variety->commodity)
                                <span class="badge bg-label-info">{{ $variety->commodity->name }}</span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $variety->code ?? '-' }}</td>
                            <td class="fw-bold">{{ $variety->name }}</td>
                            <td>
                                @if($variety->planting_age_min)
                                    {{ $variety->planting_age_min }} - {{ $variety->planting_age_max }} HST
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($variety->is_active)
                                    <span class="badge bg-label-success">Aktif</span>
                                @else
                                    <span class="badge bg-label-danger">Non-Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('varieties.edit', $variety->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-record" data-route="{{ route('varieties.destroy', $variety->id) }}" title="Hapus">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Belum ada data varietas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 d-flex justify-content-end">
                {{ $varieties->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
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
        var token = "{{ csrf_token() }}";
        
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
