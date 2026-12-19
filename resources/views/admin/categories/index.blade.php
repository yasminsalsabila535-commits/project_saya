@extends('layouts.admin')

@section('page_title', 'Kelola Kategori Penipuan')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-admin p-4">
            <h5 class="fw-bold mb-3">Tambah Kategori Baru</h5>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori *</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Penipuan Tiket Konser" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Simpan Kategori</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-admin overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Jumlah Laporan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $cat->name }}</div>
                                <small class="text-muted">{{ $cat->description }}</small>
                            </td>
                            <td><span class="badge bg-info text-dark">{{ $cat->reports_count }} laporan</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}">Edit</button>
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.categories.update', $cat) }}" method="POST" class="modal-content">
                                            @csrf @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Kategori</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama Kategori</label>
                                                    <input type="text" name="name" value="{{ $cat->name }}" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Deskripsi</label>
                                                    <textarea name="description" rows="3" class="form-control">{{ $cat->description }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
