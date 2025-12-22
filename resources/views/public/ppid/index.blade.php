@extends('layouts.app')

@section('title', 'Informasi PPID')

@section('content')
    <div class="hero-section">
        <div class="container">
            <h1>Informasi PPID</h1>
            <p>Dokumen dan informasi publik yang dapat diakses oleh masyarakat</p>
        </div>
    </div>

    <div class="container">
        <!-- Search & Filter Section -->
        <div class="search-section">
            <form action="{{ route('public.ppid.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control form-control-lg"
                            placeholder="Cari informasi..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="category" class="form-select form-select-lg">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}"
                                    {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- PPID Posts List -->
        @if ($ppidPosts->count() > 0)
            <div class="row g-4 mb-5">
                @foreach ($ppidPosts as $post)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 d-flex flex-column">
                            <div class="card-body d-flex flex-column grow">
                                @if ($post->category)
                                    <div class="mb-3">
                                        <span class="badge badge-custom">{{ $post->category }}</span>
                                    </div>
                                @endif
                                <div class="article-meta">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ $post->published_at->format('d M Y') }}
                                    <span class="ms-2">
                                        <i class="bi bi-eye"></i> {{ $post->views_count ?? 0 }}
                                    </span>
                                </div>
                                <h5 class="card-title">{{ $post->title }}</h5>
                                <p class="card-text grow">
                                    {{ Str::limit(strip_tags(clean($post->excerpt ?? $post->content, 'richtext')), 150) }}
                                </p>
                            </div>
                            <div class="card-footer bg-transparent border-top">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('public.ppid.show', $post->slug) }}"
                                        class="btn btn-primary btn-sm grow">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                    @if ($post->attachment_path)
                                        <a href="{{ asset('storage/' . $post->attachment_path) }}"
                                            class="btn btn-outline-primary btn-sm" download>
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation">
                {{ $ppidPosts->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info text-center py-5">
                <i class="bi bi-inbox icon-lg"></i>
                <p class="mt-3 fs-5">Tidak ada informasi PPID yang ditemukan</p>
            </div>
        @endif
    </div>
@endsection
