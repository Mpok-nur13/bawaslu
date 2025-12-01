@extends('layouts.admin')

@section('title', 'Edit Regulasi')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Regulasi</h1>
        <a href="{{ route('regulations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('regulations.update', $regulation) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="type" class="form-label">Jenis Regulasi <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">Pilih Jenis</option>
                            <option value="undang-undang" {{ old('type', $regulation->type) == 'undang-undang' ? 'selected' : '' }}>Undang-Undang</option>
                            <option value="pkpu" {{ old('type', $regulation->type) == 'pkpu' ? 'selected' : '' }}>PKPU</option>
                            <option value="perbawaslu" {{ old('type', $regulation->type) == 'perbawaslu' ? 'selected' : '' }}>PERBAWASLU</option>
                            <option value="kpt" {{ old('type', $regulation->type) == 'kpt' ? 'selected' : '' }}>KPT</option>
                            <option value="putusan-mk" {{ old('type', $regulation->type) == 'putusan-mk' ? 'selected' : '' }}>Putusan MK</option>
                            <option value="peraturan-lain" {{ old('type', $regulation->type) == 'peraturan-lain' ? 'selected' : '' }}>Peraturan Lain</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="number" class="form-label">Nomor Regulasi</label>
                        <input type="text" name="number" id="number" class="form-control @error('number') is-invalid @enderror" value="{{ old('number', $regulation->number) }}" placeholder="Contoh: UU No. 7 Tahun 2017">
                        @error('number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Judul Regulasi <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $regulation->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $regulation->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="issued_date" class="form-label">Tanggal Terbit</label>
                        <input type="date" name="issued_date" id="issued_date" class="form-control @error('issued_date') is-invalid @enderror" value="{{ old('issued_date', $regulation->issued_date?->format('Y-m-d')) }}">
                        @error('issued_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="issued_by" class="form-label">Diterbitkan Oleh</label>
                        <input type="text" name="issued_by" id="issued_by" class="form-control @error('issued_by') is-invalid @enderror" value="{{ old('issued_by', $regulation->issued_by) }}" placeholder="Contoh: Presiden RI">
                        @error('issued_by')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">File PDF</label>
                    @if($regulation->file_path)
                        <div class="alert alert-info mb-2">
                            <i class="fas fa-file-pdf"></i> File saat ini: <strong>{{ $regulation->file_name }}</strong> ({{ $regulation->file_size_human }})
                        </div>
                    @endif
                    <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf">
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah file. Format: PDF, Maksimal 10MB</small>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $regulation->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="form-check-label">Aktif (Tampilkan di website)</label>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('regulations.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
