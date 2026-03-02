@extends('admin.layouts.app')

@section('title', 'Dashboard SIPHAMA')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Welcome Message -->
        <div class="col-lg-8 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat Datang, {{ auth()->user()->name }}! 🎉</h5>
                            <p class="mb-4">
                                Anda login sebagai <span class="fw-bold">{{ auth()->user()->name }}</span>.
                                @if(auth()->user()->province)
                                    Wilayah: {{ auth()->user()->province->name }}
                                @endif
                                @if(auth()->user()->regency)
                                    - {{ auth()->user()->regency->name }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="col-lg-4 col-md-4 order-1">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-bug"></i></span>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Serangan</span>
                            <h3 class="card-title mb-2">{{ number_format($totalAttacks) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-map"></i></span>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Luas Terkena</span>
                            <h3 class="card-title mb-2">{{ number_format($totalAreaAffected, 1) }} Ha</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Monthly Trend Chart -->
        <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Tren Luas Serangan (12 Bulan Terakhir)</h5>
                </div>
                <div class="card-body">
                    <div id="trendChart"></div>
                </div>
            </div>
        </div>

        <!-- Severity Distribution Chart -->
        <div class="col-12 col-lg-4 order-2 order-md-3 order-lg-2 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Distribusi Tingkat Serangan</h5>
                </div>
                <div class="card-body">
                    <div id="severityChart"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ... (Existing Top Pest Types & Recent Attacks sections) ... -->
    <div class="row">
        <!-- Top Pest Types -->
        <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between pb-0">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2">Sebaran Jenis OPT</h5>
                        <small class="text-muted">Top 5 Jenis Serangan</small>
                    </div>
                </div>
                <div class="card-body">
                    @if(count($attacksByPestType) > 0)
                    <ul class="p-0 m-0 mt-3">
                        @foreach($attacksByPestType as $stat)
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-bug"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">{{ $stat->name }}</h6>
                                </div>
                                <div class="user-progress">
                                    <small class="fw-semibold">{{ $stat->total }} Kasus</small>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <div class="text-center p-4">
                        <span class="text-muted">Belum ada data serangan</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Attacks Table -->
        <div class="col-md-6 col-lg-8 order-2 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Serangan Terbaru</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>OPT</th>
                                <th>Luas</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttacks as $attack)
                            <tr>
                                <td>{{ $attack->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if($attack->plantingArea?->village)
                                        {{ $attack->plantingArea->village->name }}<br>
                                        <small class="text-muted">{{ $attack->plantingArea->regency->name ?? '-' }}</small>
                                    @elseif($attack->village_id)
                                        {{ \App\Models\Village::find($attack->village_id)?->name ?? '-' }}<br>
                                        <small class="text-muted">{{ $attack->regency_id ? \App\Models\Regency::find($attack->regency_id)?->name : '-' }}</small>
                                    @else
                                        Lokasi Tidak Diketahui
                                    @endif
                                </td>
                                <td>{{ $attack->pestType->name ?? '-' }}</td>
                                <td>{{ number_format($attack->total_damage_area, 2) }} Ha</td>
                                <td>
                                    <span class="badge bg-label-{{ match($attack->severity_level) {
                                        'ringan' => 'info',
                                        'sedang' => 'warning',
                                        'berat' => 'danger',
                                        'puso' => 'dark',
                                        default => 'secondary'
                                    } }}">
                                        {{ ucfirst($attack->severity_level ?? 'New') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Belum ada data serangan terbaru</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('backend/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Trend Chart
        const trendOptions = {
            series: [{
                name: "Total Luas Serangan (Ha)",
                data: @json($monthlyTrend->pluck('total_area'))
            }],
            chart: {
                height: 350,
                type: 'area',
                toolbar: { show: false }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth' },
            xaxis: {
                categories: @json($monthlyTrend->pluck('month')),
            },
            colors: ['#696cff'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.9,
                    stops: [0, 90, 100]
                }
            }
        };
        const trendChart = new ApexCharts(document.querySelector("#trendChart"), trendOptions);
        trendChart.render();

        // Severity Chart
        const severityData = @json($severityDistribution);
        const severityLabels = severityData.map(d => d.severity_level.charAt(0).toUpperCase() + d.severity_level.slice(1));
        const severitySeries = severityData.map(d => d.total);
        const severityColors = severityData.map(d => {
            switch(d.severity_level) {
                case 'ringan': return '#03c3ec'; // Info/Cyan
                case 'sedang': return '#ffab00'; // Warning/Orange
                case 'berat': return '#ff3e1d'; // Danger/Red
                case 'puso': return '#233446'; // Dark
                default: return '#8592a3';
            }
        });

        const severityOptions = {
            series: severitySeries,
            labels: severityLabels,
            chart: {
                type: 'donut',
                height: 300
            },
            colors: severityColors,
            legend: {
                position: 'bottom'
            },
            plotOptions: {
                pie: {
                    donut: {
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            }
        };
        const severityChart = new ApexCharts(document.querySelector("#severityChart"), severityOptions);
        severityChart.render();
    });
</script>
@endpush
@endsection
