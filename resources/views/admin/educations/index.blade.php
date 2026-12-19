@extends('layouts.admin')

@section('page_title', 'Kelola Konten Edukasi & Tips')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-admin p-4">
            <h5 class="fw-bold mb-3">Tulis Artikel Edukasi Baru</h5>
            <form action="{{ route('admin.educations.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Artikel *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Label / Badge *</label>
                    <input type="text" name="badge" value="Tips Keamanan" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ringkasan Singkat *</label>
                    <textarea name="summary" rows="2" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Artikel Lengkap *</label>
                    <textarea name="content" rows="5" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Terbitkan Artikel</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-admin overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Judul & Ringkasan</th>
                        <th>Badge</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($educations as $edu)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $edu->title }}</div>
                                <small class="text-muted">{{ Str::limit($edu->summary, 90) }}</small>
                            </td>
                            <td><span class="badge bg-info text-dark">{{ $edu->badge }}</span></td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editEdu{{ $edu->id }}">Edit</button>
                                <form action="{{ route('admin.educations.destroy', $edu) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>

                                <div class="modal fade" id="editEdu{{ $edu->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <form action="{{ route('admin.educations.update', $edu) }}" method="POST" class="modal-content">
                                            @csrf @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Artikel Edukasi</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Judul</label>
                                                    <input type="text" name="title" value="{{ $edu->title }}" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Badge</label>
                                                    <input type="text" name="badge" value="{{ $edu->badge }}" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Ringkasan</label>
                                                    <textarea name="summary" rows="2" class="form-control" required>{{ $edu->summary }}</textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Isi Konten</label>
                                                    <textarea name="content" rows="6" class="form-control" required>{{ $edu->content }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-3">{{ $educations->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection
