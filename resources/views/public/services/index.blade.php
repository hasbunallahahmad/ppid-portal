@extends('layouts.app')

@section('title', 'Layanan Publik')

@section('content')
    <div class="hero-section">
        <div class="container">
            <h1>Layanan Publik</h1>
            <p>Informasi dan panduan layanan publik yang disediakan oleh PPID</p>
        </div>
    </div>

    <div class="container">
        <!-- Services List -->
        @if ($services->count() > 0)
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('public.services.show', $service->id) }}" class="text-decoration-none">
                            <div class="category-box h-100">
                                <h5>
                                    @if ($service->service_type == 'informasi')
                                        <i class="bi bi-info-circle"></i>
                                    @elseif($service->service_type == 'permohonan')
                                        <i class="bi bi-file-earmark"></i>
                                    @elseif($service->service_type == 'pengaduan')
                                        <i class="bi bi-exclamation-triangle"></i>
                                    @else
                                        <i class="bi bi-gear"></i>
                                    @endif
                                    {{ $service->service_name }}
                                </h5>
                                <p>{{ Str::limit($service->description, 100) }}</p>
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="bi bi-hourglass-split"></i>
                                        {{ $service->processing_time ?? 'Waktu proses: -' }}
                                    </small>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center py-5">
                <i class="bi bi-inbox icon-lg"></i>
                <p class="mt-3 fs-5">Tidak ada layanan yang tersedia</p>
            </div>
        @endif
    </div>
@endsection
