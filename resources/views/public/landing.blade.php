@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1>Selamat Datang</h1>
            <p>Portal Pejabat Pengelola Informasi dan Dokumentasi Publik</p>
            <p class="mt-2">Akses informasi publik yang transparan dan dapat dipertanggungjawabkan
            </p>
        </div>
    </div>

    <div class="container">
        <!-- Statistics Section -->
        <div class="row mb-5">
            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <h3>{{ $newsCount }}</h3>
                    <p>Berita</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <h3>{{ $informationCount }}</h3>
                    <p>Informasi Publik</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <h3>{{ $eventCount }}</h3>
                    <p>Event</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <h3>4</h3>
                    <p>Tipe Informasi</p>
                </div>
            </div>
        </div>

        <!-- Berita Terbaru -->
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title m-0"><i class="bi bi-megaphone"></i> Berita Terbaru</h2>
                <a href="{{ route('public.news.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
            </div>

            @if ($latestNews->count() > 0)
                <div class="row g-4">
                    @foreach ($latestNews as $news)
                        <div class="col-md-6 col-lg-4">
                            <div class="card">
                                @if ($news->featured_image)
                                    <img src="{{ asset('storage/' . $news->featured_image) }}" class="card-img-top"
                                        alt="{{ $news->title }}">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image icon-lg icon-muted"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <div class="article-meta">
                                        <i class="bi bi-calendar-event"></i>
                                        {{ $news->published_at->format('d M Y') }}
                                    </div>
                                    <h5 class="card-title">{{ Str::limit($news->title, 50) }}</h5>
                                    <p class="card-text grow">
                                        {{ Str::limit(strip_tags(clean($news->excerpt ?? $news->content, 'richtext')), 80) }}
                                    </p>
                                    <a href="{{ route('public.news.show', $news->slug) }}"
                                        class="btn btn-primary btn-sm align-self-start">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">Belum ada berita yang dipublikasikan</div>
            @endif
        </section>

        <!-- Informasi Publik -->
        <section class="mb-5">
            <h2 class="section-title"><i class="bi bi-file-earmark-text"></i> Informasi Publik</h2>
            <div class="row g-3 mb-5">
                <!-- Informasi Berkala -->
                <div class="col-md-6">
                    <a href="{{ route('public.information.index', 'berkala') }}" class="text-decoration-none">
                        <div class="category-box">
                            <h5><i class="bi bi-calendar-event"></i> Informasi Berkala</h5>
                            <p>Informasi yang diumumkan secara berkala sesuai dengan ketentuan Undang-Undang KIP</p>
                            <div class="mt-3">
                                <span class="badge bg-primary">Telusuri</span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Informasi Setiap Saat -->
                <div class="col-md-6">
                    <a href="{{ route('public.information.index', 'setiap_saat') }}" class="text-decoration-none">
                        <div class="category-box">
                            <h5><i class="bi bi-hourglass-split"></i> Informasi Setiap Saat</h5>
                            <p>Informasi yang dapat diakses setiap saat oleh masyarakat umum</p>
                            <div class="mt-3">
                                <span class="badge bg-primary">Telusuri</span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Informasi Serta Merta -->
                <div class="col-md-6">
                    <a href="{{ route('public.information.index', 'serta_merta') }}" class="text-decoration-none">
                        <div class="category-box">
                            <h5><i class="bi bi-lightning-fill"></i> Informasi Serta Merta</h5>
                            <p>Informasi yang harus segera diumumkan kepada masyarakat</p>
                            <div class="mt-3">
                                <span class="badge bg-primary">Telusuri</span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Informasi Dikecualikan -->
                <div class="col-md-6">
                    <a href="{{ route('public.information.index', 'dikecualikan') }}" class="text-decoration-none">
                        <div class="category-box">
                            <h5><i class="bi bi-lock-fill"></i> Informasi Dikecualikan</h5>
                            <p>Daftar informasi yang dikecualikan sesuai peraturan perundang-undangan</p>
                            <div class="mt-3">
                                <span class="badge bg-secondary">Lihat Daftar</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Latest Information -->
            @if ($latestInformation->count() > 0)
                <h5 class="mb-3">Informasi Terbaru</h5>
                <div class="row g-4">
                    @foreach ($latestInformation as $info)
                        <div class="col-md-6 col-lg-3">
                            <div class="card">
                                <div class="card-body d-flex flex-column">
                                    <div class="mb-2">
                                        <span class="badge badge-custom">
                                            @switch($info->category)
                                                @case('berkala')
                                                    Berkala
                                                @break

                                                @case('setiap_saat')
                                                    Setiap Saat
                                                @break

                                                @case('serta_merta')
                                                    Serta Merta
                                                @break

                                                @case('dikecualikan')
                                                    Dikecualikan
                                                @break

                                                @default
                                                    {{ $info->category }}
                                            @endswitch
                                        </span>
                                    </div>
                                    <div class="article-meta">
                                        <i class="bi bi-calendar-event"></i>
                                        {{ $info->published_at->format('d M Y') }}
                                    </div>
                                    <h5 class="card-title">{{ Str::limit($info->title, 50) }}</h5>
                                    <p class="card-text grow">
                                        {{ Str::limit(strip_tags(clean($info->excerpt ?? $info->content, 'richtext')), 80) }}
                                    </p>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('public.information.show', [$info->category, $info->slug]) }}"
                                            class="btn btn-primary btn-sm grow">
                                            Lihat
                                        </a>
                                        @if ($info->attachment_path)
                                            <a href="{{ asset('storage/' . $info->attachment_path) }}"
                                                class="btn btn-outline-primary btn-sm" download title="Download">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Events Section -->
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title m-0"><i class="bi bi-calendar-event"></i> Event Mendatang</h2>
                <a href="{{ route('public.events.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
            </div>

            @if ($upcomingEvents->count() > 0)
                <div class="row g-4">
                    @foreach ($upcomingEvents as $event)
                        <div class="col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <span class="badge badge-custom">{{ $event->event_type ?? 'Event' }}</span>
                                    </div>
                                    <h5 class="card-title">{{ Str::limit($event->title, 50) }}</h5>
                                    <div class="article-meta">
                                        <i class="bi bi-calendar"></i>
                                        {{ $event->start_date->format('d M Y') }} -
                                        {{ $event->end_date->format('d M Y') }}
                                    </div>
                                    <div class="article-meta">
                                        <i class="bi bi-geo-alt"></i>
                                        {{ $event->location ?? 'Lokasi TBA' }}
                                    </div>
                                    <p class="card-text">{{ Str::limit($event->description, 80) }}</p>
                                    @if ($event->external_url)
                                        <a href="{{ $event->external_url }}" target="_blank"
                                            class="btn btn-primary btn-sm">
                                            <i class="bi bi-link-45deg"></i> Info Lebih Lanjut
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">Tidak ada event mendatang</div>
            @endif
        </section>

        <!-- About Section -->
        <section class="bg-light p-5 rounded mb-5">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h3 class="mb-3"><i class="bi bi-info-circle"></i> Tentang Portal PPID</h3>
                    <p>Pejabat Pengelola Informasi dan Dokumentasi (PPID) adalah pejabat yang bertanggung jawab dalam
                        pelayanan informasi publik sesuai dengan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan
                        Informasi Publik.</p>
                    <p>Portal ini menyediakan akses mudah ke informasi publik yang transparan dan dapat
                        dipertanggungjawabkan. Masyarakat dapat mengakses berbagai jenis informasi publik sesuai dengan
                        kebutuhan mereka.</p>
                    <p><strong>Empat Jenis Informasi Publik:</strong></p>
                    <ul>
                        <li><strong>Informasi Berkala:</strong> Diumumkan secara berkala sesuai jadwal yang telah ditetapkan
                        </li>
                        <li><strong>Informasi Setiap Saat:</strong> Dapat diakses kapan saja oleh masyarakat</li>
                        <li><strong>Informasi Serta Merta:</strong> Segera diumumkan saat terjadi peristiwa yang penting
                        </li>
                        <li><strong>Informasi Dikecualikan:</strong> Daftar informasi yang tidak dapat diakses publik</li>
                    </ul>
                    <a href="{{ route('public.about') }}" class="btn btn-primary mt-3">Pelajari Lebih Lanjut</a>
                </div>
                <div class="col-md-5 text-center">
                    <i class="bi bi-shield-check icon-2xl icon-primary opacity-30"></i>
                </div>
            </div>
        </section>
    </div>
@endsection
