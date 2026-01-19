@extends('admin.layouts.app')

@section('title', 'Data Hamparan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Master Data /</span> Hamparan</h4>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Hamparan</h5>
            <a href="{{ route('siphama.planting-areas.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah Hamparan
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover" id="plantingAreasTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Lokasi (Desa, Kec, Kab)</th>
                            <th>Komoditas</th>
                            <th>Luas (Ha)</th>
                            <th>Periode</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#plantingAreasTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('siphama.planting-areas.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'location', name: 'village.name' },
                { data: 'commodity_name', name: 'commodity.name' },
                { data: 'area_display', name: 'total_area' },
                { data: 'period', name: 'observationPeriod.name' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endpush
@endsection
