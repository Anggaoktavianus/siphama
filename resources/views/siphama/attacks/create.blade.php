@extends('admin.layouts.app')

@section('title', 'Input Data Serangan OPT')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card page-header-card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold text-primary display-6 fs-4"> <i class="bx bx-plus text-primary me-2"></i>Input Serangan OPT</h5>
                <p class="text-muted mb-0 ms-4 ps-1 small">Buat laporan baru serangan hama & penyakit</p>
            </div>
            <a href="{{ route('attacks.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white p-3">
            <h5 class="mb-0 text-white"><i class="bx bx-file me-2"></i>Form Laporan Serangan</h5>
        </div>
        
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('attacks.store') }}" method="POST" id="attackForm">
                @csrf
                
                <!-- Section 1: Informasi Dasar -->
                <div class="mb-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bx bx-calendar me-1"></i> Informasi Pengamatan</h6>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="observation_period_id" class="form-label fw-bold small">Periode <span class="text-danger">*</span></label>
                            <select id="observation_period_id" name="observation_period_id" class="form-select select2" required>
                                <option value="">Pilih Periode</option>
                                @foreach($activePeriods as $period)
                                    <option value="{{ $period->id }}" {{ old('observation_period_id') == $period->id ? 'selected' : '' }}>
                                        {{ $period->name }} ({{ $period->start_date->format('d/m') }} - {{ $period->end_date->format('d/m') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="observation_date" class="form-label fw-bold small">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="observation_date" name="observation_date" class="form-control" value="{{ old('observation_date', date('Y-m-d')) }}" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="observation_month" class="form-label fw-bold small">Bulan <span class="text-danger">*</span></label>
                            <select id="observation_month" name="observation_month" class="form-select" required>
                                <option value="">Pilih Bulan</option>
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ old('observation_month', date('n')) == $i ? 'selected' : '' }}>
                                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="pest_type_id" class="form-label fw-bold small">Jenis OPT <span class="text-danger">*</span></label>
                            <select id="pest_type_id" name="pest_type_id" class="form-select select2" required>
                                <option value="">Cari OPT...</option>
                            </select>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Section 2: Lokasi & Hamparan -->
                <div class="mb-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bx bx-map-pin me-1"></i> Lokasi & Hamparan</h6>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="regency_id" class="form-label fw-bold small">Kabupaten/Kota <span class="text-danger">*</span></label>
                            <select id="regency_id" name="regency_id" class="form-select select2" required {{ auth()->user()->regency_id ? 'disabled' : '' }}>
                                <option value="">Pilih Kabupaten</option>
                                @foreach($regencies as $regency)
                                    <option value="{{ $regency->id }}" {{ (old('regency_id') == $regency->id || auth()->user()->regency_id == $regency->id) ? 'selected' : '' }}>
                                        {{ $regency->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if(auth()->user()->regency_id)
                                <input type="hidden" name="regency_id" value="{{ auth()->user()->regency_id }}">
                            @endif
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="district_id" class="form-label fw-bold small">Kecamatan <span class="text-danger">*</span></label>
                            <select id="district_id" name="district_id" class="form-select select2" required {{ auth()->user()->district_id ? 'disabled' : '' }}>
                                <option value="">Pilih Kecamatan</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}" {{ (old('district_id') == $district->id || auth()->user()->district_id == $district->id) ? 'selected' : '' }}>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if(auth()->user()->district_id)
                                <input type="hidden" name="district_id" value="{{ auth()->user()->district_id }}">
                            @endif
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="village_id" class="form-label fw-bold small">Desa/Kelurahan <span class="text-danger">*</span></label>
                            <select id="village_id" name="village_id" class="form-select select2" required {{ auth()->user()->village_id ? 'disabled' : '' }}>
                                <option value="">Pilih Desa</option>
                                @foreach($villages as $village)
                                    <option value="{{ $village->id }}" {{ (old('village_id') == $village->id || auth()->user()->village_id == $village->id) ? 'selected' : '' }}>
                                        {{ $village->name }}
                                    </option>
                                @endforeach
                            </select>
                            @if(auth()->user()->village_id)
                                <input type="hidden" name="village_id" value="{{ auth()->user()->village_id }}">
                            @endif
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="commodity_id" class="form-label fw-bold small">Komoditas <span class="text-danger">*</span></label>
                            <select id="commodity_id" name="commodity_id" class="form-select select2" required>
                                <option value="">Pilih Komoditas</option>
                                @foreach($commodities as $commodity)
                                    <option value="{{ $commodity->id }}" {{ old('commodity_id') == $commodity->id ? 'selected' : '' }}>
                                        {{ $commodity->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="variety_ids" class="form-label fw-bold small">Varietas <span class="text-danger">*</span></label>
                            <select id="variety_ids" name="variety_ids[]" class="form-select select2" multiple="multiple" required>
                                <option value="">Pilih Varietas</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="total_area" class="form-label fw-bold small">Luas Hamparan (Ha) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" id="total_area" name="total_area" class="form-control" value="{{ old('total_area') }}" placeholder="0.00" required>
                                <span class="input-group-text">Ha</span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Section 3: SISA SERANGAN -->
                <div class="mb-4">
                    <h6 class="fw-bold text-warning mb-3"><i class="bx bx-history me-1"></i> SISA SERANGAN (dari periode sebelumnya)</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card bg-label-info border-0">
                                <div class="card-body p-3">
                                    <label for="remaining_light" class="form-label small fw-bold mb-1">Ringan</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="remaining_light" name="remaining_light" class="form-control calc-field" value="{{ old('remaining_light', 0) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-warning border-0">
                                <div class="card-body p-3">
                                    <label for="remaining_moderate" class="form-label small fw-bold mb-1">Sedang</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="remaining_moderate" name="remaining_moderate" class="form-control calc-field" value="{{ old('remaining_moderate', 0) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-danger border-0">
                                <div class="card-body p-3">
                                    <label for="remaining_severe" class="form-label small fw-bold mb-1">Berat</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="remaining_severe" name="remaining_severe" class="form-control calc-field" value="{{ old('remaining_severe', 0) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-dark text-white border-0">
                                <div class="card-body p-3">
                                    <label for="remaining_puso" class="form-label small fw-bold mb-1 text-white">PUSO</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="remaining_puso" name="remaining_puso" class="form-control calc-field" value="{{ old('remaining_puso', 0) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-secondary mt-2">
                        <strong>Jumlah Sisa:</strong> <span id="total_remaining" class="fw-bold">0.00</span> Ha
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="controlled_area" class="form-label fw-bold small">Luas Terkendali (Ha)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" id="controlled_area" name="controlled_area" class="form-control calc-field" value="{{ old('controlled_area', 0) }}">
                                <span class="input-group-text">Ha</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="harvested_area" class="form-label fw-bold small">Luas Panen (Ha)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" id="harvested_area" name="harvested_area" class="form-control calc-field" value="{{ old('harvested_area', 0) }}">
                                <span class="input-group-text">Ha</span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Section 4: TAMBAH SERANGAN -->
                <div class="mb-4">
                    <h6 class="fw-bold text-danger mb-3"><i class="bx bx-plus-circle me-1"></i> TAMBAH SERANGAN (serangan baru periode ini)</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card bg-label-info border-0">
                                <div class="card-body p-3">
                                    <label for="new_light" class="form-label small fw-bold mb-1">Ringan</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="new_light" name="new_light" class="form-control calc-field" value="{{ old('new_light', 0) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-warning border-0">
                                <div class="card-body p-3">
                                    <label for="new_moderate" class="form-label small fw-bold mb-1">Sedang</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="new_moderate" name="new_moderate" class="form-control calc-field" value="{{ old('new_moderate', 0) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-danger border-0">
                                <div class="card-body p-3">
                                    <label for="new_severe" class="form-label small fw-bold mb-1">Berat</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="new_severe" name="new_severe" class="form-control calc-field" value="{{ old('new_severe', 0) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-dark text-white border-0">
                                <div class="card-body p-3">
                                    <label for="new_puso" class="form-label small fw-bold mb-1 text-white">PUSO</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="new_puso" name="new_puso" class="form-control calc-field" value="{{ old('new_puso', 0) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-secondary mt-2">
                        <strong>Jumlah Tambah:</strong> <span id="total_new" class="fw-bold">0.00</span> Ha
                    </div>
                </div>

                <hr class="my-4">

                <!-- Section 5: KEADAAN SERANGAN AKHIR -->
                <div class="mb-4">
                    <h6 class="fw-bold text-success mb-3"><i class="bx bx-check-circle me-1"></i> KEADAAN SERANGAN (status akhir)</h6>
                    
                    <div class="row mb-3">
                        {{-- <div class="col-md-4">
                            <label for="controlled_area" class="form-label fw-bold small">Terkendali</label>
                            <div class="input-group">
                                <input type="number" step="0.01" id="controlled_area" name="controlled_area" class="form-control calc-field" value="{{ old('controlled_area', 0) }}">
                                <span class="input-group-text">Ha</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="harvested_area" class="form-label fw-bold small">Panen</label>
                            <div class="input-group">
                                <input type="number" step="0.01" id="harvested_area" name="harvested_area" class="form-control calc-field" value="{{ old('harvested_area', 0) }}">
                                <span class="input-group-text">Ha</span>
                            </div>
                        </div> --}}
                        <div class="col-md-4">
                            <label for="alert_area" class="form-label fw-bold small">Luas Area Waspada (Ha)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" id="alert_area" name="alert_area" class="form-control" value="{{ old('alert_area', 0) }}">
                                <span class="input-group-text">Ha</span>
                            </div>
                        </div>
                    </div>
                    
                    <label class="form-label fw-bold small mb-2">Status Serangan Akhir (Auto-calculated)</label>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card border border-info">
                                <div class="card-body p-2">
                                    <label class="form-label small mb-1">Ringan</label>
                                    <input type="number" step="0.01" id="final_light" name="final_light" class="form-control form-control-sm" value="{{ old('final_light', 0) }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border border-warning">
                                <div class="card-body p-2">
                                    <label class="form-label small mb-1">Sedang</label>
                                    <input type="number" step="0.01" id="final_moderate" name="final_moderate" class="form-control form-control-sm" value="{{ old('final_moderate', 0) }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border border-danger">
                                <div class="card-body p-2">
                                    <label class="form-label small mb-1">Berat</label>
                                    <input type="number" step="0.01" id="final_severe" name="final_severe" class="form-control form-control-sm" value="{{ old('final_severe', 0) }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border border-dark">
                                <div class="card-body p-2">
                                    <label class="form-label small mb-1">PUSO</label>
                                    <input type="number" step="0.01" id="final_puso" name="final_puso" class="form-control form-control-sm" value="{{ old('final_puso', 0) }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-primary mt-3">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Total Luas Serangan:</strong> <span id="total_attack_area_display" class="fw-bold fs-5">0.00</span> Ha
                                <input type="hidden" id="total_attack_area" name="total_attack_area" value="0">
                            </div>                           
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Notes -->
                <div class="mb-4">
                    <label for="notes" class="form-label fw-bold">Catatan Tambahan</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Tambahkan catatan jika perlu...">{{ old('notes') }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('attacks.index') }}" class="btn btn-secondary px-4">
                        <i class="bx bx-x me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bx bx-save me-1"></i> Simpan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({ theme: 'bootstrap-5' });

    // Dependent Dropdowns
    const regencyId = '{{ auth()->user()->regency_id }}' || $('#regency_id').val();
    
    function loadDistricts(rId) {
        if(!rId) return;
        $.get(`{{ url('/siphama/api/districts') }}/${rId}`, function(data) {
            let options = '<option value="">Pilih Kecamatan</option>';
            data.forEach(item => options += `<option value="${item.id}">${item.name}</option>`);
            $('#district_id').html(options);
        });
    }

    if(regencyId && $('#district_id option').length <= 1) {
        loadDistricts(regencyId);
    }

    $('#regency_id').change(function() {
        loadDistricts($(this).val());
        $('#village_id').html('<option value="">-</option>');
    });

    $('#district_id').change(function() {
        const districtId = $(this).val();
        if(!districtId) return;
        $.get(`{{ url('/siphama/api/villages') }}/${districtId}`, function(data) {
            let options = '<option value="">Pilih Desa</option>';
            data.forEach(item => options += `<option value="${item.id}">${item.name}</option>`);
            $('#village_id').html(options);
        });
    });

    // Commodity Change -> Load Varieties
    $('#commodity_id').change(function() {
        const commodityId = $(this).val();
        const $varietySelect = $('#variety_ids');
        
        $varietySelect.empty().append('<option value="">Pilih Varietas</option>');
        
        if(!commodityId) return;

        $.get(`{{ url('/siphama/api/varieties') }}/${commodityId}`, function(data) {
            data.forEach(item => {
                const option = new Option(item.name, item.id, false, false);
                $varietySelect.append(option);
            });
            $varietySelect.trigger('change');
        });
    });

    // Search Pest Types
    $('#pest_type_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Cari OPT...',
        ajax: {
            url: '{{ route("api.search-pest-types") }}',
            dataType: 'json',
            delay: 250,
            data: params => ({ term: params.term }),
            processResults: data => ({ results: data.results }),
            cache: true
        }
    });

    // AUTO-CALCULATION LOGIC
    $('.calc-field, #total_area').on('input', calculateAll);

    function calculateAll() {
        // 1. Jumlah Sisa
        const totalRemaining = 
            parseFloat($('#remaining_light').val() || 0) +
            parseFloat($('#remaining_moderate').val() || 0) +
            parseFloat($('#remaining_severe').val() || 0) +
            parseFloat($('#remaining_puso').val() || 0);
        $('#total_remaining').text(totalRemaining.toFixed(2));

        // 2. Jumlah Tambah
        const totalNew = 
            parseFloat($('#new_light').val() || 0) +
            parseFloat($('#new_moderate').val() || 0) +
            parseFloat($('#new_severe').val() || 0) +
            parseFloat($('#new_puso').val() || 0);
        $('#total_new').text(totalNew.toFixed(2));

        // 3. Keadaan Akhir = (Sisa + Tambah) - Terkendali - Panen
        const controlled = parseFloat($('#controlled_area').val() || 0);
        const harvested = parseFloat($('#harvested_area').val() || 0);
        
        const totalBeforeControl = totalRemaining + totalNew;
        const finalTotal = Math.max(0, totalBeforeControl);

        // Distribute final total proportionally (simplified: keep same ratio)
        $('#final_light').val(((parseFloat($('#remaining_light').val() || 0) + parseFloat($('#new_light').val() || 0)) * (finalTotal / totalBeforeControl || 0)).toFixed(2));
        $('#final_moderate').val(((parseFloat($('#remaining_moderate').val() || 0) + parseFloat($('#new_moderate').val() || 0)) * (finalTotal / totalBeforeControl || 0)).toFixed(2));
        $('#final_severe').val(((parseFloat($('#remaining_severe').val() || 0) + parseFloat($('#new_severe').val() || 0)) * (finalTotal / totalBeforeControl || 0)).toFixed(2));
        $('#final_puso').val(((parseFloat($('#remaining_puso').val() || 0) + parseFloat($('#new_puso').val() || 0)) * (finalTotal / totalBeforeControl || 0)).toFixed(2));

        // 4. Total Attack Area
        $('#total_attack_area').val(finalTotal.toFixed(2));
        $('#total_attack_area_display').text(finalTotal.toFixed(2));

        // 5. Validation Warning
        const totalArea = parseFloat($('#total_area').val() || 0);
        if(finalTotal > totalArea && totalArea > 0) {
            $('#total_attack_area_display').removeClass('text-primary').addClass('text-danger');
        } else {
            $('#total_attack_area_display').removeClass('text-danger').addClass('text-primary');
        }
    }

    // Auto-set month from date
    $('#observation_date').change(function() {
        const date = new Date($(this).val());
        if(!isNaN(date)) {
            $('#observation_month').val(date.getMonth() + 1);
        }
    });
});
</script>
@endpush
