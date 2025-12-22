@extends('layouts.app')

@section('title', $service->service_name)

@section('content')
    <div class="hero-section">
        <div class="container">
            <h1>{{ $service->service_name }}</h1>
            <p>{{ $service->service_type == 'informasi' ? 'Layanan Informasi' : ($service->service_type == 'permohonan' ? 'Layanan Permohonan' : 'Layanan') }}
            </p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <article>
                    <h2 class="mb-4">{{ $service->service_name }}</h2>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded">
                                <h5 class="mb-3"><i class="bi bi-hourglass-split"></i> Waktu Pemrosesan</h5>
                                <p class="fs-5">{{ $service->processing_time ?? 'Belum ditentukan' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded">
                                <h5 class="mb-3"><i class="bi bi-tag"></i> Tipe Layanan</h5>
                                <p class="fs-5">
                                    @switch($service->service_type)
                                        @case('informasi')
                                            Layanan Informasi
                                        @break

                                        @case('permohonan')
                                            Layanan Permohonan Informasi
                                        @break

                                        @case('pengaduan')
                                            Layanan Pengaduan
                                        @break

                                        @default
                                            {{ ucfirst($service->service_type) }}
                                    @endswitch
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <section class="mb-5">
                        <h3 class="section-title">Deskripsi Layanan</h3>
                        <p>{{ $service->description }}</p>
                    </section>

                    <!-- Documents Required -->
                    @if ($service->required_documents && count($service->required_documents) > 0)
                        <section class="mb-5">
                            <h3 class="section-title"><i class="bi bi-file-earmark-check"></i> Dokumen yang Diperlukan</h3>
                            <div class="alert alert-info">
                                <ul class="mb-0">
                                    @foreach ($service->required_documents as $doc)
                                        <li>{{ $doc }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </section>
                    @endif

                    <!-- Service Flow -->
                    @if ($service->service_flow && count($service->service_flow) > 0)
                        <section class="mb-5">
                            <h3 class="section-title"><i class="bi bi-arrow-right-circle"></i> Alur Layanan</h3>
                            <div class="alert alert-light border">
                                <ol>
                                    @foreach ($service->service_flow as $step)
                                        <li class="mb-2">{{ $step }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </section>
                    @endif

                    <!-- Contact Info -->
                    @if ($service->contact_info && is_array($service->contact_info) && count($service->contact_info) > 0)
                        <section class="mb-5">
                            <h3 class="section-title"><i class="bi bi-telephone"></i> Informasi Kontak</h3>
                            <div class="row g-3">
                                @foreach ($service->contact_info as $contact)
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-body">
                                                @if (is_array($contact))
                                                    @foreach ($contact as $key => $value)
                                                        <p><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</p>
                                                    @endforeach
                                                @else
                                                    <p>{{ $contact }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <hr class="my-5">

                    <!-- Back Button -->
                    <div>
                        <a href="{{ route('public.services.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Layanan
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
@endsection
