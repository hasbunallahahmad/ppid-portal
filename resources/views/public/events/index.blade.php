@extends('layouts.app')

@section('title', 'Event Kota')

@section('content')
    <div class="hero-section">
        <div class="container">
            <h1>Event Kota</h1>
            <p>Acara dan kegiatan yang akan dilaksanakan di kota</p>
        </div>
    </div>

    <div class="container">
        <!-- Search Section -->
        <div class="search-section">
            <form action="{{ route('public.events.index') }}" method="GET" class="row g-3">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control form-control-lg" placeholder="Cari event..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- Events List -->
        @if ($events->count() > 0)
            <div class="row g-4 mb-5">
                @foreach ($events as $event)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-3">
                                    <span class="badge badge-custom">{{ $event->event_type ?? 'Event' }}</span>
                                    @if ($event->is_featured)
                                        <span class="badge bg-warning ms-2">Unggulan</span>
                                    @endif
                                </div>

                                <h5 class="card-title">{{ $event->title }}</h5>

                                <div class="article-meta">
                                    <i class="bi bi-calendar"></i>
                                    {{ $event->start_date->format('d M Y') }}
                                    @if ($event->start_date->format('Y-m-d') != $event->end_date->format('Y-m-d'))
                                        - {{ $event->end_date->format('d M Y') }}
                                    @endif
                                </div>

                                <div class="article-meta">
                                    <i class="bi bi-geo-alt"></i>
                                    {{ $event->location ?? 'Lokasi TBA' }}
                                </div>

                                <div class="article-meta">
                                    @if ($event->organizer)
                                        <i class="bi bi-person"></i>
                                        {{ $event->organizer }}
                                    @endif
                                </div>

                                <p class="card-text grow">{{ Str::limit($event->description, 100) }}</p>

                                @if ($event->external_url)
                                    <a href="{{ $event->external_url }}" target="_blank" class="btn btn-primary btn-sm">
                                        <i class="bi bi-link-45deg"></i> Info Lebih Lanjut
                                    </a>
                                @elseif($event->contact_person)
                                    <small class="text-muted">
                                        <i class="bi bi-telephone"></i> Kontak: {{ $event->contact_person }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation">
                {{ $events->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info text-center py-5">
                <i class="bi bi-calendar-x icon-lg"></i>
                <p class="mt-3 fs-5">Tidak ada event yang ditemukan</p>
            </div>
        @endif
    </div>
@endsection
