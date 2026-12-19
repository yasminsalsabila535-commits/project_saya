@extends('layouts.app')

@section('title', $article->title . ' - WaspadaID')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-modern p-4 p-md-5">
                <span class="badge badge-soft-info align-self-start mb-2 px-3 py-2">{{ $article->badge }}</span>
                <h1 class="fw-bold mb-3">{{ $article->title }}</h1>
                <div class="text-muted small mb-4 pb-3 border-bottom">
                    <i class="bi bi-person-circle me-1"></i> Ditulis oleh <strong>{{ $article->author->name ?? 'Tim WaspadaID' }}</strong> &bull;
                    <i class="bi bi-calendar3 ms-2 me-1"></i> {{ $article->created_at->format('d F Y') }}
                </div>
                <div class="lh-lg" style="white-space: pre-line;">{{ $article->content }}</div>
                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('public.education') }}" class="btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Edukasi
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-modern p-4">
                <h5 class="fw-bold mb-3">Artikel Terkait</h5>
                @foreach($others as $other)
                    <div class="mb-3 pb-3 border-bottom">
                        <a href="{{ route('public.education.detail', $other->slug) }}" class="fw-bold text-decoration-none text-dark d-block mb-1">{{ $other->title }}</a>
                        <small class="text-muted">{{ Str::limit($other->summary, 80) }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
