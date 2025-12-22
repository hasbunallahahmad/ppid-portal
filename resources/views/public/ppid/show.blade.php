@extends('layouts.app')

@section('title', $ppidPost->title)

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Article Header -->
                <article>
                    <div class="mb-4">
                        @if ($ppidPost->category)
                            <span class="badge badge-custom mb-3">{{ $ppidPost->category }}</span>
                        @endif
                    </div>

                    <h1 class="mb-4">{{ $ppidPost->title }}</h1>

                    <div class="article-meta mb-4">
                        <span class="me-4">
                            <i class="bi bi-calendar-event"></i>
                            {{ $ppidPost->published_at->format('d F Y') }}
                        </span>
                        <span class="me-4">
                            <i class="bi bi-eye"></i>
                            {{ $ppidPost->views_count ?? 0 }} Views
                        </span>
                    </div>

                    <hr>

                    <!-- Article Content -->
                    <div class="article-content fs-5 lh-lg prose prose-sm md:prose-base max-w-none">
                        {!! clean($ppidPost->content, 'richtext') !!}
                    </div>

                    <!-- Attachment Download -->
                    @if ($ppidPost->attachment_path)
                        <div class="alert alert-primary mt-4">
                            <h5 class="alert-heading"><i class="bi bi-file-earmark"></i> Dokumen Terlampir</h5>
                            <a href="{{ asset('storage/' . $ppidPost->attachment_path) }}" class="btn btn-primary btn-lg"
                                download>
                                <i class="bi bi-download"></i> Unduh Dokumen
                            </a>
                        </div>
                    @endif

                    <hr class="my-5">

                    <!-- Share Section -->
                    <div class="mb-5">
                        <h5 class="mb-3"><i class="bi bi-share"></i> Bagikan</h5>
                        <div class="btn-group" role="group">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                                target="_blank" class="btn btn-outline-primary">
                                <i class="bi bi-facebook"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($ppidPost->title) }}&url={{ urlencode(request()->url()) }}"
                                target="_blank" class="btn btn-outline-primary">
                                <i class="bi bi-twitter-x"></i> Twitter
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($ppidPost->title . ' ' . request()->url()) }}"
                                target="_blank" class="btn btn-outline-primary">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Related Posts -->
                @if ($relatedPosts->count() > 0)
                    <section class="mt-5 pt-5 border-top">
                        <h3 class="mb-4"><i class="bi bi-file-text"></i> Informasi Terkait</h3>
                        <div class="row g-4">
                            @foreach ($relatedPosts as $relatedPost)
                                <div class="col-md-6">
                                    <div class="card h-100">
                                        <div class="card-body d-flex flex-column">
                                            @if ($relatedPost->category)
                                                <div class="mb-2">
                                                    <span class="badge badge-custom">{{ $relatedPost->category }}</span>
                                                </div>
                                            @endif
                                            <div class="article-meta">
                                                <i class="bi bi-calendar-event"></i>
                                                {{ $relatedPost->published_at->format('d M Y') }}
                                            </div>
                                            <h5 class="card-title">{{ Str::limit($relatedPost->title, 50) }}</h5>
                                            <p class="card-text grow">
                                                {{ Str::limit(strip_tags(clean($relatedPost->excerpt ?? $relatedPost->content, 'richtext')), 80) }}
                                            </p>
                                            <div>
                                                <a href="{{ route('public.ppid.show', $relatedPost->slug) }}"
                                                    class="btn btn-primary btn-sm">
                                                    Lihat Selengkapnya
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection
