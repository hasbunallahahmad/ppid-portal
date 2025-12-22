@extends('layouts.app')

@section('title', $news->title)

@section('content')
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Article Header -->
                <article>
                    @if ($news->featured_image)
                        <img src="{{ asset('storage/' . $news->featured_image) }}" class="img-fluid rounded mb-4"
                            alt="{{ $news->title }}">
                    @endif

                    <h1 class="mb-4">{{ $news->title }}</h1>

                    <div class="article-meta mb-4">
                        <span class="me-4">
                            <i class="bi bi-calendar-event"></i>
                            {{ $news->published_at->format('d F Y') }}
                        </span>
                        <span class="me-4">
                            <i class="bi bi-eye"></i>
                            {{ $news->views_count ?? 0 }} Views
                        </span>
                        @if ($news->source)
                            <span>
                                <i class="bi bi-link-45deg"></i>
                                Sumber: {{ $news->source }}
                            </span>
                        @endif
                    </div>

                    <hr>

                    <!-- Article Content -->
                    <div class="article-content fs-5 lh-lg">
                        {!! clean($news->content, 'richtext') !!}
                    </div>

                    @if ($news->external_url)
                        <div class="mt-4">
                            <a href="{{ $news->external_url }}" target="_blank" class="btn btn-primary">
                                <i class="bi bi-box-arrow-up-right"></i> Kunjungi Sumber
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
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($news->title) }}&url={{ urlencode(request()->url()) }}"
                                target="_blank" class="btn btn-outline-primary">
                                <i class="bi bi-twitter-x"></i> Twitter
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($news->title . ' ' . request()->url()) }}"
                                target="_blank" class="btn btn-outline-primary">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Related News -->
                @if ($relatedNews->count() > 0)
                    <section class="mt-5 pt-5 border-top">
                        <h3 class="mb-4"><i class="bi bi-newspaper"></i> Berita Terkait</h3>
                        <div class="row g-4">
                            @foreach ($relatedNews as $relatedItem)
                                <div class="col-md-6">
                                    <div class="card h-100">
                                        @if ($relatedItem->featured_image)
                                            <img src="{{ asset('storage/' . $relatedItem->featured_image) }}"
                                                class="card-img-top" alt="{{ $relatedItem->title }}">
                                        @else
                                            <div
                                                class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                                <i class="bi bi-image icon-lg icon-muted"></i>
                                            </div>
                                        @endif
                                        <div class="card-body d-flex flex-column">
                                            <div class="article-meta">
                                                <i class="bi bi-calendar-event"></i>
                                                {{ $relatedItem->published_at->format('d M Y') }}
                                            </div>
                                            <h5 class="card-title">{{ Str::limit($relatedItem->title, 50) }}</h5>
                                            <p class="card-text grow">
                                                {{ Str::limit(strip_tags(clean($relatedItem->excerpt ?? $relatedItem->content, 'richtext')), 80) }}
                                            </p>
                                            </p>
                                            <a href="{{ route('public.news.show', $relatedItem->slug) }}"
                                                class="btn btn-primary btn-sm align-self-start">
                                                Baca Selengkapnya
                                            </a>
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
