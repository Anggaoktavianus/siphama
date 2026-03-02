@extends('admin.layouts.app')

@section('title', 'Data Serangan OPT')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card page-header-card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold text-primary display-6 fs-4"> <i class="bx bx-table text-primary me-2"></i>Data Serangan OPT</h5>
                <p class="text-muted mb-0 ms-4 ps-1 small">Laporan serangan hama & penyakit</p>
            </div>
            <a href="{{ route('attacks.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <span class="bx bx-plus"></span> Tambah Laporan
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
                        <i class="bx bxs-report fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Serangan</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalAttackArea, 2) }} <span class="fs-6 text-muted fw-normal">Ha</span></h2>
                    </div>
                    <div class="avatar avatar-md bg-label-danger rounded p-2">
                        <i class="bx bxs-bug fs-2 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Luas Waspada</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalAlertArea, 2) }} <span class="fs-6 text-muted fw-normal">Ha</span></h2>
                    </div>
                    <div class="avatar avatar-md bg-label-warning rounded p-2">
                        <i class="bx bxs-x-circle fs-2 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Luas Terkendali</h6>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalControlledArea, 2) }} <span class="fs-6 text-muted fw-normal">Ha</span></h2>
                    </div>
                    <div class="avatar avatar-md bg-label-success rounded p-2">
                        <i class="bx bxs-check-circle fs-2 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="input-group input-group-merge">
                <span class="input-group-text bg-transparent border-0 ps-2"><i class="bx bx-search"></i></span>
                <input type="text" class="form-control border-0 shadow-none" id="customSearch" placeholder="Cari data serangan...">
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark"><i class="bx bx-list-ul me-2 text-primary"></i>Daftar Serangan</h5>
            <small class="text-muted">Data terbaru</small>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive text-nowrap mt-3">
                <table id="attacks-table" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th class="bg-primary text-white">No</th>
                            <th class="bg-primary text-white">Aksi</th>
                            <th class="bg-primary text-white">Status</th>
                            <th class="bg-primary text-white">Tanggal</th>
                            <th class="bg-primary text-white">Bulan</th>
                            <th class="bg-primary text-white">Lokasi</th>
                            <th class="bg-primary text-white">OPT</th>
                            <th class="bg-primary text-white">Sisa</th>
                            <th class="bg-primary text-white">Tambah</th>
                            <th class="bg-primary text-white">Akhir</th>
                            <th class="bg-primary text-white">Total</th>
                            
                            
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
    var table = $('#attacks-table').DataTable({
        dom: 'rtip',
        processing: true,
        serverSide: true,
        ajax: '{{ route("attacks.index") }}',
       columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            
            { data: 'action', searchable: false, orderable: false },
             { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            { data: 'observation_date', name: 'observation_date' },
            { data: 'observation_month_name', searchable: false, orderable: false },
            { data: 'location', searchable: false, orderable: false },
            { data: 'pest_name', name: 'pestType.name' },
            { data: 'total_remaining_display', searchable: false, orderable: false },
            { data: 'total_new_display', searchable: false, orderable: false },
            { data: 'total_final_display', searchable: false, orderable: false },
            { data: 'total_attack_display', name: 'total_attack_area', searchable: false },
           
           
           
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
