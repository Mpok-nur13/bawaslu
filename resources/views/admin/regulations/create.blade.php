@extends('layouts.admin')

@section('title', 'Tambah Regulasi')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-plus-circle text-primary"></i> Tambah Regulasi Baru
            </h1>
            <p class="text-muted mb-0">Lengkapi formulir di bawah untuk menambahkan regulasi baru</p>
        </div>
        <a href="{{ route('regulations.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('regulations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Informasi Dasar -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-gradient-primary text-white py-3">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-info-circle"></i> Informasi Dasar
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label fw-bold">
                                    <i class="fas fa-tag text-primary"></i> Jenis Regulasi 
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">-- Pilih Jenis Regulasi --</option>
                                    <option value="undang-undang" {{ old('type') == 'undang-undang' ? 'selected' : '' }}>
                                        📜 Undang-Undang
                                    </option>
                                    <option value="pkpu" {{ old('type') == 'pkpu' ? 'selected' : '' }}>
                                        📋 PKPU
                                    </option>
                                    <option value="perbawaslu" {{ old('type') == 'perbawaslu' ? 'selected' : '' }}>
                                        📄 PERBAWASLU
                                    </option>
                                    <option value="kpt" {{ old('type') == 'kpt' ? 'selected' : '' }}>
                                        📝 KPT
                                    </option>
                                    <option value="putusan-mk" {{ old('type') == 'putusan-mk' ? 'selected' : '' }}>
                                        ⚖️ Putusan MK
                                    </option>
                                    <option value="peraturan-lain" {{ old('type') == 'peraturan-lain' ? 'selected' : '' }}>
                                        📑 Peraturan Lain
                                    </option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="number" class="form-label fw-bold">
                                    <i class="fas fa-hashtag text-primary"></i> Nomor Regulasi
                                </label>
                                <input type="text" name="number" id="number" 
                                    class="form-control @error('number') is-invalid @enderror" 
                                    value="{{ old('number') }}" 
                                    placeholder="Contoh: UU No. 7 Tahun 2017">
                                @error('number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Opsional
                                </small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">
                                <i class="fas fa-heading text-primary"></i> Judul Regulasi 
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" id="title" 
                                class="form-control @error('title') is-invalid @enderror" 
                                value="{{ old('title') }}" 
                                placeholder="Masukkan judul lengkap regulasi"
                                required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-0">
                            <label for="description" class="form-label fw-bold">
                                <i class="fas fa-align-left text-primary"></i> Deskripsi
                            </label>
                            <textarea name="description" id="description" rows="5" 
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Masukkan deskripsi singkat tentang regulasi ini (opsional)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Deskripsi singkat untuk memudahkan pencarian
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Detail Penerbitan -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-gradient-info text-white py-3">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-calendar-alt"></i> Detail Penerbitan
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="issued_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-day text-info"></i> Tanggal Terbit
                                </label>
                                <input type="date" name="issued_date" id="issued_date" 
                                    class="form-control @error('issued_date') is-invalid @enderror" 
                                    value="{{ old('issued_date') }}">
                                @error('issued_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-0">
                                <label for="issued_by" class="form-label fw-bold">
                                    <i class="fas fa-user-tie text-info"></i> Diterbitkan Oleh
                                </label>
                                <input type="text" name="issued_by" id="issued_by" 
                                    class="form-control @error('issued_by') is-invalid @enderror" 
                                    value="{{ old('issued_by') }}" 
                                    placeholder="Contoh: Presiden RI, Ketua Bawaslu">
                                @error('issued_by')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upload File -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-gradient-success text-white py-3">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-file-pdf"></i> Upload Dokumen
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-0">
                            <label for="file" class="form-label fw-bold">
                                <i class="fas fa-upload text-success"></i> File PDF 
                                <span class="text-danger">*</span>
                            </label>
                            <div class="upload-area border-2 border-dashed rounded p-4 text-center bg-light" 
                                id="uploadArea"
                                style="border-color: #28a745; cursor: pointer; transition: all 0.3s;">
                                <i class="fas fa-cloud-upload-alt fa-3x text-success mb-3"></i>
                                <p class="mb-2 fw-bold">Klik untuk memilih file atau drag & drop</p>
                                <p class="text-muted small mb-0">Format: PDF | Maksimal: 10MB</p>
                                <input type="file" name="file" id="file" 
                                    class="d-none @error('file') is-invalid @enderror" 
                                    accept=".pdf" required>
                                <div id="fileName" class="mt-3 text-primary fw-bold"></div>
                            </div>
                            @error('file')
                                <div class="text-danger small mt-2">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Status -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-gradient-warning text-white py-3">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-toggle-on"></i> Status Publikasi
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" id="is_active" 
                                class="form-check-input" 
                                value="1" 
                                {{ old('is_active', true) ? 'checked' : '' }}
                                style="width: 3rem; height: 1.5rem; cursor: pointer;">
                            <label for="is_active" class="form-check-label ms-2 fw-bold" style="cursor: pointer;">
                                <i class="fas fa-eye text-success"></i> Aktif & Tampilkan di Website
                            </label>
                        </div>
                        <small class="text-muted d-block mt-2">
                            <i class="fas fa-info-circle"></i> Nonaktifkan jika regulasi masih dalam proses review
                        </small>
                    </div>
                </div>

                <!-- Panduan -->
                <div class="card shadow-sm mb-4 border-left-primary">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary mb-3">
                            <i class="fas fa-lightbulb"></i> Panduan Pengisian
                        </h6>
                        <ul class="small text-muted mb-0 ps-3">
                            <li class="mb-2">Pilih jenis regulasi yang sesuai</li>
                            <li class="mb-2">Isi judul lengkap dan jelas</li>
                            <li class="mb-2">Nomor regulasi bersifat opsional</li>
                            <li class="mb-2">Upload file PDF dengan ukuran maksimal 10MB</li>
                            <li class="mb-0">Pastikan status aktif sebelum menyimpan</li>
                        </ul>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-2">
                            <i class="fas fa-save"></i> Simpan Regulasi
                        </button>
                        <a href="{{ route('regulations.index') }}" class="btn btn-outline-secondary btn-lg w-100">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
}
.bg-gradient-info {
    background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
}
.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
}
.bg-gradient-warning {
    background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
}
.border-left-primary {
    border-left: 4px solid #4e73df !important;
}
.upload-area:hover {
    background-color: #e8f5e9 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.card {
    border: none;
    border-radius: 0.5rem;
}
.card-header {
    border-radius: 0.5rem 0.5rem 0 0 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('file');
    const fileName = document.getElementById('fileName');

    // Click to upload
    uploadArea.addEventListener('click', function() {
        fileInput.click();
    });

    // File selected
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const size = (file.size / 1024 / 1024).toFixed(2);
            fileName.innerHTML = `
                <i class="fas fa-file-pdf text-danger"></i> 
                ${file.name} 
                <span class="badge bg-info">${size} MB</span>
            `;
        }
    });

    // Drag and drop
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = '#1cc88a';
        this.style.backgroundColor = '#d4edda';
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.style.borderColor = '#28a745';
        this.style.backgroundColor = '#f8f9fa';
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = '#28a745';
        this.style.backgroundColor = '#f8f9fa';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            const event = new Event('change');
            fileInput.dispatchEvent(event);
        }
    });
});
</script>
@endsection
