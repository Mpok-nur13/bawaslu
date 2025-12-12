@extends('layouts.admin')

@section('title', 'Manajemen Regulasi')

@section('content')
<div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Regulasi</h1>
        <a href="{{ route('regulations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Regulasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter & Search -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('regulations.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Jenis Regulasi</label>
                    <select name="type" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="undang-undang" {{ request('type') == 'undang-undang' ? 'selected' : '' }}>Undang-Undang</option>
                        <option value="pkpu" {{ request('type') == 'pkpu' ? 'selected' : '' }}>PKPU</option>
                        <option value="perbawaslu" {{ request('type') == 'perbawaslu' ? 'selected' : '' }}>PERBAWASLU</option>
                        <option value="kpt" {{ request('type') == 'kpt' ? 'selected' : '' }}>KPT</option>
                        <option value="putusan-mk" {{ request('type') == 'putusan-mk' ? 'selected' : '' }}>Putusan MK</option>
                        <option value="peraturan-lain" {{ request('type') == 'peraturan-lain' ? 'selected' : '' }}>Peraturan Lain</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari judul, nomor, atau deskripsi..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Jenis</th>
                            <th width="20%">Judul</th>
                            <th width="15%">Nomor</th>
                            <th width="10%">Tanggal</th>
                            <th width="10%">File</th>
                            <th width="8%">Download</th>
                            <th width="7%">Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($regulations as $regulation)
                            <tr>
                                <td>{{ $loop->iteration + ($regulations->currentPage() - 1) * $regulations->perPage() }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $regulation->type_label }}</span>
                                </td>
                                <td>{{ $regulation->title }}</td>
                                <td>{{ $regulation->number ?? '-' }}</td>
                                <td>{{ $regulation->issued_date ? $regulation->issued_date->format('d M Y') : '-' }}</td>
                                <td>
                                    @if($regulation->file_path)
                                        <span class="text-muted small">{{ $regulation->file_size_human }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $regulation->download_count }}x</span>
                                </td>
                                <td>
                                    <form action="{{ route('regulations.toggleStatus', $regulation) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-{{ $regulation->is_active ? 'success' : 'secondary' }} border-0">
                                            <i class="fas fa-{{ $regulation->is_active ? 'check' : 'times' }}"></i>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        @if($regulation->file_path)
                                            <a href="{{ route('regulations.download', $regulation) }}" class="btn btn-info" title="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('regulations.edit', $regulation) }}" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('regulations.destroy', $regulation) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus regulasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada data regulasi</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $regulations->links() }}
            </div>
        </div>
    </div>
</div>

    <div class="mt-6">
        <x-back-button />
    </div>
@endsection
