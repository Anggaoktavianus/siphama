@extends('admin.layouts.app')

@section('title', 'Edit Data Pestisida')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bx bx-edit me-2 text-primary"></i>Edit Data Pestisida</h5>
                    <a href="{{ route('pesticides.index') }}" class="btn btn-label-secondary">
                        <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('pesticides.update', $pesticide->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <!-- Informasi Utama -->
                            <div class="col-12">
                                <h6 class="fw-bold text-muted mt-3">Informasi Utama</h6>
                                <hr class="mt-0">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="code">Kode Registrasi / SKU <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $pesticide->code) }}" placeholder="Contoh: PST-001" required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="name">Nama Merk Dagang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $pesticide->name) }}" placeholder="Contoh: Dithane M-45" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="type">Jenis Pestisida <span class="text-danger">*</span></label>
                                <select class="form-select select2 @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="" disabled>Pilih Jenis</option>
                                    <option value="kimia" {{ old('type', $pesticide->type) == 'kimia' ? 'selected' : '' }}>Kimia (Sintetis)</option>
                                    <option value="hayati" {{ old('type', $pesticide->type) == 'hayati' ? 'selected' : '' }}>Hayati (Biopestisida)</option>
                                    <option value="organik" {{ old('type', $pesticide->type) == 'organik' ? 'selected' : '' }}>Nabati / Organik</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="registration_number">Nomor Pendaftaran RI</label>
                                <input type="text" class="form-control @error('registration_number') is-invalid @enderror" id="registration_number" name="registration_number" value="{{ old('registration_number', $pesticide->registration_number) }}" placeholder="Contoh: RI. 01020120042075">
                                @error('registration_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Detail Teknis -->
                            <div class="col-12">
                                <h6 class="fw-bold text-muted mt-4">Detail Teknis</h6>
                                <hr class="mt-0">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="active_ingredient">Bahan Aktif</label>
                                <textarea class="form-control @error('active_ingredient') is-invalid @enderror" id="active_ingredient" name="active_ingredient" rows="2" placeholder="Contoh: Mankozeb 80%">{{ old('active_ingredient', $pesticide->active_ingredient) }}</textarea>
                                @error('active_ingredient')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="target_pest">Target OPT</label>
                                <textarea class="form-control @error('target_pest') is-invalid @enderror" id="target_pest" name="target_pest" rows="2" placeholder="Contoh: Bercak Daun, Busuk Buah">{{ old('target_pest', $pesticide->target_pest) }}</textarea>
                                @error('target_pest')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="dosage">Dosis Anjuran</label>
                                <input type="text" class="form-control @error('dosage') is-invalid @enderror" id="dosage" name="dosage" value="{{ old('dosage', $pesticide->dosage) }}" placeholder="Contoh: 1.5 - 2 gr/liter">
                                @error('dosage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="application_method">Cara Aplikasi</label>
                                <input type="text" class="form-control @error('application_method') is-invalid @enderror" id="application_method" name="application_method" value="{{ old('application_method', $pesticide->application_method) }}" placeholder="Contoh: Penyemprotan volume tinggi">
                                @error('application_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="safety_period">Masa Tunggu Panen (Hari)</label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('safety_period') is-invalid @enderror" id="safety_period" name="safety_period" value="{{ old('safety_period', $pesticide->safety_period) }}" min="0">
                                    <span class="input-group-text">Hari</span>
                                </div>
                                <div class="form-text">Jarak waktu minimum penyemprotan terakhir sebelum panen.</div>
                                @error('safety_period')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Status -->
                            <div class="col-12">
                                <h6 class="fw-bold text-muted mt-4">Status & Konfigurasi</h6>
                                <hr class="mt-0">
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="is_registered" name="is_registered" value="1" {{ old('is_registered', $pesticide->is_registered) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_registered">Terdaftar Resmi (Kementan)</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $pesticide->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Status Aktif (Dapat digunakan dalam input data)</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-label-secondary">Reset</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'default',
            width: '100%'
        });
    });
</script>
@endpush
