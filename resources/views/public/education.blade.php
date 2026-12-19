@extends('layouts.app')

@section('title', 'Edukasi & Tips Anti Penipuan - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h2 class="fw-bold mb-1">Pusat Edukasi & Tips Keamanan</h2>
            <p class="text-muted mb-0">Pelajari pola kejahatan siber dan langkah pencegahan transaksi online.</p>
        </div>
        <div class="col-md-5">
            <form action="{{ route('public.education') }}" method="GET" class="input-group">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari artikel edukasi...">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse($educations as $edu)
            <div class="col-md-4">
                <div class="card card-modern h-100 p-4">
                    <span class="badge badge-soft-info align-self-start mb-2 px-3 py-1">{{ $edu->badge }}</span>
                    <h5 class="fw-bold">{{ $edu->title }}</h5>
                    <p class="text-muted small flex-grow-1">{{ $edu->summary }}</p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top small">
                        <span class="text-muted">Oleh: {{ $edu->author->name ?? 'Admin' }}</span>
                        <a href="{{ route('public.education.detail', $edu->slug) }}" class="btn btn-sm btn-primary rounded-pill px-3">Baca</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">Belum ada artikel edukasi.</div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $educations->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
