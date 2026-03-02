@extends('admin.layouts.app')

@section('title', 'Edit Data Pengendalian')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Card -->
    <div class="card page-header-card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold text-primary display-6 fs-4"><i class="bx bx-edit text-primary me-2"></i>Edit Pengendalian OPT</h5>
                <p class="text-muted mb-0 ms-4 ps-1 small">Perbarui data pengendalian</p>
            </div>
            <a href="{{ route('controls.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white p-3">
            <h5 class="mb-0 text-white"><i class="bx bx-file me-2"></i>Form Edit Pengendalian</h5>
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

            <form action="{{ route('controls.update', $pestControl->id) }}" method="POST" id="controlForm">
                @csrf
                @method('PUT')

                {{-- Status Alert --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="mb-1">Status Laporan: <span class="badge bg-label-{{ $pestControl->status_badge }}">{{ $pestControl->status_label }}</span></h6>
                                @if($pestControl->status == 'revision')
                                    <div class="alert alert-danger mt-3 mb-0">
                                        <i class="bx bx-error me-2"></i> <strong>Catatan Revisi:</strong> {{ $pestControl->rejection_note }}
                                    </div>
                                @elseif($pestControl->status != 'submitted')
                                     <div class="alert alert-warning mt-3 mb-0">
                                        <i class="bx bx-info-circle me-2"></i> <strong>Perhatian:</strong> Mengubah data ini akan mengulang proses verifikasi dari awal (Status kembali menjadi Menunggu Verifikasi).
                                    </div>
                                @endif
                                 @if($pestControl->approved_at)
                                    <small class="text-muted d-block mt-2">Disetujui penuh pada: {{ \Carbon\Carbon::parse($pestControl->approved_at)->format('d/m/Y H:i') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Section 1: Pilih Serangan -->
                <div class="mb-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bx bx-bug me-1"></i> Pilih Serangan OPT</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="pest_attack_id" class="form-label fw-bold small">Serangan OPT <span class="text-danger">*</span></label>
                            <select id="pest_attack_id" name="pest_attack_id" class="form-select select2" required>
                                <option value="">Pilih Serangan...</option>
                                @foreach($availableAttacks as $attack)
                                    @php
                                        $locationName = $attack->plantingArea?->village?->name 
                                            ?? ($attack->village_id ? \App\Models\Village::find($attack->village_id)?->name : '-');
                                    @endphp
                                    <option value="{{ $attack->id }}" 
                                        data-pest="{{ $attack->pestType->name }}"
                                        data-location="{{ $locationName }}"
                                        data-total="{{ $attack->total_remaining + $attack->total_new }}"
                                        {{ old('pest_attack_id', $pestControl->pest_attack_id) == $attack->id ? 'selected' : '' }}>
                                        {{ $attack->pestType->name }} - {{ $locationName }} ({{ $attack->observationPeriod->name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="control_date" class="form-label fw-bold small">Tanggal Pengendalian <span class="text-danger">*</span></label>
                            <input type="date" id="control_date" name="control_date" class="form-control" value="{{ old('control_date', $pestControl->control_date ? $pestControl->control_date->format('Y-m-d') : date('Y-m-d')) }}" required>
                        </div>
                    </div>
                    
                    <div id="attack_info" class="alert alert-info mt-2" style="display:none;">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>OPT:</strong> <span id="info_pest">-</span>
                            </div>
                            <div class="col-md-4">
                                <strong>Lokasi:</strong> <span id="info_location">-</span>
                            </div>
                            <div class="col-md-4">
                                <strong>Total Serangan:</strong> <span id="info_total">0</span> Ha
                            </div>
                            {{-- <div class="col-md-3">
                                <strong>Area Tersedia:</strong> <span id="info_available" class="fw-bold text-success">0</span> Ha
                            </div> --}}
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Section 2: Metode Pengendalian -->
                <div class="mb-4">
                    <h6 class="fw-bold text-success mb-3"><i class="bx bx-shield-plus me-1"></i> Metode Pengendalian</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card bg-label-primary border-0">
                                <div class="card-body p-3">
                                    <label for="pesticide_chemical_area" class="form-label small fw-bold mb-1">Pestisida Kimia</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="pesticide_chemical_area" name="pesticide_chemical_area" class="form-control calc-field" value="{{ old('pesticide_chemical_area', $pestControl->pesticide_chemical_area) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-success border-0">
                                <div class="card-body p-3">
                                    <label for="pesticide_biological_area" class="form-label small fw-bold mb-1">Pestisida Hayati</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="pesticide_biological_area" name="pesticide_biological_area" class="form-control calc-field" value="{{ old('pesticide_biological_area', $pestControl->pesticide_biological_area) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-warning border-0">
                                <div class="card-body p-3">
                                    <label for="eradication_area" class="form-label small fw-bold mb-1">Pemberantasan</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="eradication_area" name="eradication_area" class="form-control calc-field" value="{{ old('eradication_area', $pestControl->eradication_area) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-info border-0">
                                <div class="card-body p-3">
                                    <label for="other_method_area" class="form-label small fw-bold mb-1">Metode Lain</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" id="other_method_area" name="other_method_area" class="form-control calc-field" value="{{ old('other_method_area', $pestControl->other_method_area) }}">
                                        <span class="input-group-text">Ha</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-primary mt-3">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Total Luas Pengendalian:</strong> <span id="total_control_display" class="fw-bold fs-5">0.00</span> Ha
                            </div>
                            <div class="col-md-6 text-end">
                                <span id="validation_message" class="text-muted small">-</span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Section 3: Detail Metode -->
                <div class="mb-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bx bx-detail me-1"></i> Detail Metode</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="control_method_description" class="form-label fw-bold small">Deskripsi Metode</label>
                            <textarea class="form-control" id="control_method_description" name="control_method_description" rows="3" placeholder="Jelaskan metode pengendalian...">{{ old('control_method_description', $pestControl->control_method_description) }}</textarea>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="eradication_method" class="form-label fw-bold small">Metode Pemberantasan</label>
                            <input type="text" class="form-control" id="eradication_method" name="eradication_method" value="{{ old('eradication_method', $pestControl->eradication_method) }}" placeholder="Contoh: Cabut & Bakar">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="other_method" class="form-label fw-bold small">Metode Lain</label>
                            <input type="text" class="form-control" id="other_method" name="other_method" value="{{ old('other_method', $pestControl->other_method) }}" placeholder="Contoh: Perangkap Feromon">
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Section 4: Biaya & Efektivitas -->
                <div class="mb-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bx bx-money me-1"></i> Biaya & Efektivitas</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cost" class="form-label fw-bold small">Biaya Pengendalian (Rp)</label>
                            <input type="number" step="1000" class="form-control" id="cost" name="cost" value="{{ old('cost', $pestControl->cost) }}" placeholder="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="effectiveness_percentage" class="form-label fw-bold small">Efektivitas (%)</label>
                            <input type="number" step="0.1" min="0" max="100" class="form-control" id="effectiveness_percentage" name="effectiveness_percentage" value="{{ old('effectiveness_percentage', $pestControl->effectiveness_percentage) }}" placeholder="0-100">
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Notes -->
                <div class="mb-4">
                    <label for="notes" class="form-label fw-bold">Catatan Tambahan</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Tambahkan catatan jika perlu...">{{ old('notes', $pestControl->notes) }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('controls.index') }}" class="btn btn-secondary px-4">
                        <i class="bx bx-x me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bx bx-save me-1"></i> Update Data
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

    // Show attack info when selected
    $('#pest_attack_id').change(function() {
        const selected = $(this).find(':selected');
        const pest = selected.data('pest');
        
        if(pest) {
            $('#info_pest').text(pest);
            $('#info_location').text(selected.data('location'));
            $('#info_total').text(parseFloat(selected.data('total')).toFixed(2));
            // $('#info_available').text(parseFloat(selected.data('available')).toFixed(2));
            $('#attack_info').slideDown();
            calculateTotal();
        } else {
            $('#attack_info').slideUp();
        }
    });

    // Trigger on load
    if($('#pest_attack_id').val()) {
        $('#pest_attack_id').trigger('change');
    }

    // AUTO-CALCULATION
    $('.calc-field').on('input', calculateTotal);
    
    // Initial calculation
    calculateTotal();

    function calculateTotal() {
        const chemical = parseFloat($('#pesticide_chemical_area').val() || 0);
        const biological = parseFloat($('#pesticide_biological_area').val() || 0);
        const eradication = parseFloat($('#eradication_area').val() || 0);
        const other = parseFloat($('#other_method_area').val() || 0);
        
        const total = chemical + biological + eradication + other;
        $('#total_control_display').text(total.toFixed(2));
        
        // Validation
        const available = parseFloat($('#info_available').text() || 0);
        
        if(total > available && available > 0) {
            $('#validation_message').removeClass('text-muted text-success').addClass('text-danger');
            $('#validation_message').html('<i class="bx bx-error-circle"></i> Melebihi area tersedia!');
            $('#total_control_display').removeClass('text-primary').addClass('text-danger');
        } else if(total > 0) {
            $('#validation_message').removeClass('text-muted text-danger').addClass('text-success');
            $('#validation_message').html('<i class="bx bx-check-circle"></i> Valid');
            $('#total_control_display').removeClass('text-danger').addClass('text-primary');
        } else {
            $('#validation_message').removeClass('text-success text-danger').addClass('text-muted');
            $('#validation_message').text('-');
            $('#total_control_display').removeClass('text-danger').addClass('text-primary');
        }
    }
});
</script>
@endpush
