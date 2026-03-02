@extends('admin.layouts.app')

@section('title', 'Data Pengendalian OPT')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card page-header-card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold text-primary display-6 fs-4"><i class="bx bx-shield-plus text-primary me-2"></i>Data Pengendalian OPT</h5>
                <p class="text-muted mb-0 ms-4 ps-1 small">Laporan upaya pengendalian</p>
            </div>
            <a href="{{ route('controls.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <span class="bx bx-plus"></span> Tambah Pengendalian
            </a>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Laporan</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ $totalReports }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-primary rounded p-2">
                        <i class="bx bxs-report fs-3 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Luas</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalArea, 2) }} <span class="fs-6 text-muted fw-normal">Ha</span></h2>
                    </div>
                    <div class="avatar avatar-md bg-label-success rounded p-2">
                        <i class="bx bxs-area fs-3 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Cost and Effectiveness Stats Hidden
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Biaya</h6>
                        <h2 class="fw-bold mb-0 text-dark">Rp {{ number_format($totalCost, 0, ',', '.') }}</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-warning rounded p-2">
                        <i class="bx bx-money fs-3 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Rata-rata Efektivitas</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($avgEffectiveness ?? 0, 1) }}%</h2>
                    </div>
                    <div class="avatar avatar-md bg-label-info rounded p-2">
                        <i class="bx bx-trending-up fs-3 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
        -->
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="input-group input-group-merge">
                <span class="input-group-text bg-transparent border-0 ps-2"><i class="bx bx-search"></i></span>
                <input type="text" class="form-control border-0 shadow-none" id="customSearch" placeholder="Cari data pengendalian...">
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark"><i class="bx bx-list-ul me-2 text-primary"></i>Daftar Pengendalian</h5>
            <small class="text-muted">Data terbaru</small>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive text-nowrap mt-3">
                <table id="controls-table" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th class="bg-primary text-white">No</th>
                            <th class="bg-primary text-white">Tanggal</th>
                            <th class="bg-primary text-white">Lokasi</th>
                            <th class="bg-primary text-white">OPT</th>
                            <th class="bg-primary text-white">Total Luas</th>
                            {{-- <th class="bg-primary text-white">Biaya</th> --}}
                            {{-- <th class="bg-primary text-white">Efektivitas</th> --}}
                            <th class="bg-primary text-white">Status</th>
                            <th class="bg-primary text-white">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="rejectForm" method="POST" action="">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel1">Tolak Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col mb-3">
                                <label for="note" class="form-label">Alasan Penolakan</label>
                                <textarea name="note" id="note" class="form-control" rows="3" required placeholder="Masukkan alasan penolakan..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Tolak Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    var table = $('#controls-table').DataTable({
        dom: 'rtip',
        processing: true,
        serverSide: true,
        ajax: '{{ route("controls.index") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'control_date', name: 'control_date' },
            { data: 'location', name: 'location', orderable: false },
            { data: 'pest_name', name: 'pestAttack.pestType.name' },
            { data: 'total_control_display', name: 'total_control_area', orderable: false, searchable:false },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            // { data: 'cost_display', name: 'cost' },
            // { data: 'effectiveness_display', name: 'effectiveness_percentage' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[1, 'desc']], // Sort by date descending
        language: {
            url: "{{ asset('backend/assets/js/datatables-id.json') }}"
        }
    });
    
    // Function to set reject URL
    window.setRejectUrl = function(url) {
        $('#rejectForm').attr('action', url);
    };

    // Custom Search
    $('#customSearch').on('keyup', function() {
        table.search(this.value).draw();
    });

    // SweetAlert Success
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    // SweetAlert Delete Confirmation
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const url = $(this).data('url');
        
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Create form and submit
                const form = $('<form>', {
                    'method': 'POST',
                    'action': url
                });
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_token',
                    'value': '{{ csrf_token() }}'
                }));
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_method',
                    'value': 'DELETE'
                }));
                $('body').append(form);
                form.submit();
            }
        });
    });
});
</script>
@endpush
