@extends('layouts.app')

@section('title', 'Berita')

@section('content')
    <div class="hero-section">
        <div class="container">
            <h1>Berita & Pengumuman</h1>
            <p>Informasi terkini seputar PPID dan lembaga kami</p>
        </div>
    </div>

    <div class="container">
        <!-- Search Section -->
        <div class="search-section">
            <form action="{{ route('public.news.index') }}" method="GET" class="row g-3">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control form-control-lg" placeholder="Cari berita..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- News List -->
        @if ($newsList->count() > 0)
            <div class="row g-4 mb-5">
                @foreach ($newsList as $news)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            @if ($news->featured_image)
                                <img src="{{ asset('storage/' . $news->featured_image) }}" class="card-img-top"
                                    alt="{{ $news->title }}">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <div class="article-meta">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ $news->published_at->format('d M Y') }}
                                    <span class="ms-2">
                                        <i class="bi bi-eye"></i> {{ $news->views_count ?? 0 }} Views
                                    </span>
                                </div>
                                <h5 class="card-title">{{ $news->title }}</h5>
                                <p class="card-text grow">
                                    {{ Str::limit(strip_tags(clean($news->excerpt ?? $news->content, 'richtext')), 150) }}
                                </p>
                                <a href="{{ route('public.news.show', $news->slug) }}"
                                    class="btn btn-primary btn-sm align-self-start">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation">
                {{ $newsList->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info text-center py-5">
                <i class="bi bi-inbox icon-lg"></i>
                <p class="mt-3 fs-5">Tidak ada berita yang ditemukan</p>
            </div>
        @endif
    </div>
@endsection
