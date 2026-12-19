@extends('layouts.admin')

@section('page_title', 'Kelola Pengguna, Admin & Kunci Login (Super Admin)')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-admin p-4">
            <h5 class="fw-bold mb-3">Tambah Akun Baru</h5>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label fw-semibold">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold">Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold">Role / Hak Akses *</label>
                    <select name="role" class="form-select" required>
                        <option value="pelapor">Pelapor (Pengguna Biasa)</option>
                        <option value="admin">Admin Verifikator</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Awal (Min. 8 karakter) *</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Buat Akun</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-admin overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama & Email</th>
                            <th>Role</th>
                            <th>Status Akun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $u->name }}</div>
                                    <small class="text-muted">{{ $u->email }}</small>
                                    @if($u->isLocked())
                                        <span class="badge bg-danger d-block mt-1">Terkunci 5 Menit (3x Salah Sandi)</span>
                                    @endif
                                </td>
                                <td>
                                    @if($u->role === 'super_admin')
                                        <span class="badge bg-danger">Super Admin</span>
                                    @elseif($u->role === 'admin')
                                        <span class="badge bg-primary">Admin</span>
                                    @else
                                        <span class="badge bg-secondary">Pelapor</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $u->is_active ? 'bg-success' : 'bg-dark' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @if($u->isLocked() || $u->failed_login_attempts > 0)
                                            <form action="{{ route('admin.users.unlock', $u) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-sm btn-info text-white" title="Buka Kunci Login 5 Menit">
                                                    <i class="bi bi-unlock-fill"></i> Unlock
                                                </button>
                                            </form>
                                        @endif

                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id }}">Edit</button>
                                        @if($u->id !== Auth::id() && $u->role !== 'super_admin')
                                            <form action="{{ route('admin.users.toggle-block', $u) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-sm {{ $u->is_active ? 'btn-dark' : 'btn-success' }}" title="{{ $u->is_active ? 'Blokir Akun' : 'Buka Blokir' }}">
                                                    <i class="bi {{ $u->is_active ? 'bi-slash-circle' : 'bi-check-circle' }}"></i> {{ $u->is_active ? 'Blokir' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        @endif

                                        @if($u->id !== Auth::id())
                                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @endif
                                    </div>

                                    <!-- Modal Edit User -->
                                    <div class="modal fade" id="editUser{{ $u->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.users.update', $u) }}" method="POST" class="modal-content">
                                                @csrf @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Akun: {{ $u->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Lengkap</label>
                                                        <input type="text" name="name" value="{{ $u->name }}" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Role</label>
                                                        <select name="role" class="form-select">
                                                            <option value="pelapor" {{ $u->role == 'pelapor' ? 'selected' : '' }}>Pelapor</option>
                                                            <option value="admin" {{ $u->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                            <option value="super_admin" {{ $u->role == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Status Akun</label>
                                                        <select name="is_active" class="form-select">
                                                            <option value="1" {{ $u->is_active ? 'selected' : '' }}>Aktif</option>
                                                            <option value="0" {{ !$u->is_active ? 'selected' : '' }}>Nonaktif</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Reset Password Baru (Kosongkan jika tidak diubah)</label>
                                                        <input type="password" name="password" class="form-control">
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
            <div class="p-3">{{ $users->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="card card-admin p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-laptop me-2"></i>Daftar Sesi Login Pengguna & Admin</h5>
                <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-sm btn-outline-dark">
                    <i class="bi bi-journal-text me-1"></i> Lihat Activity Log
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pengguna</th>
                            <th>Role</th>
                            <th>IP Address</th>
                            <th>Aktivitas Terakhir</th>
                            <th>Status Sesi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeSessions ?? [] as $ses)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $ses->name }}</div>
                                    <small class="text-muted">{{ $ses->email }}</small>
                                </td>
                                <td><span class="badge bg-secondary">{{ $ses->role }}</span></td>
                                <td><code>{{ $ses->ip_address ?? '-' }}</code></td>
                                <td class="small">{{ $ses->last_activity_at ?? '-' }}</td>
                                <td>
                                    @if($ses->is_revoked)
                                        <span class="badge bg-danger">Dicabut</span>
                                    @else
                                        <span class="badge bg-success">Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$ses->is_revoked && $ses->session_id !== session()->getId())
                                        <form action="{{ route('admin.sessions.revoke', $ses->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Cabut sesi login ini?')">Cabut Sesi</button>
                                        </form>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada data sesi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection