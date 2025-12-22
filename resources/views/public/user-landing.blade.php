@extends('layouts.app')

@section('title', $landingPage->meta_title ?? $landingPage->title)
@section('meta_description', $landingPage->meta_description)

@section('content')
    <div class="user-landing-page">
        <!-- Hero Section -->
        <section class="hero-section"
            style="background-image: url('{{ $landingPage->banner_image ?? asset('images/default-banner.jpg') }}');">
            <div class="hero-overlay">
                <div class="container">
                    <div class="hero-content">
                        @if ($landingPage->logo)
                            <img src="{{ $landingPage->logo }}" alt="{{ $landingPage->title }}" class="landing-logo">
                        @else
                            <div class="logo-placeholder">
                                <i class="fas fa-user-circle"></i>
                            </div>
                        @endif
                        <h1 class="landing-title">{{ $landingPage->title }}</h1>
                        <p class="landing-description">{!! str($landingPage->description)->sanitizeHtml() !!}</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="container py-5">
            <!-- About Section -->
            @if ($landingPage->description)
                <section class="about-section mb-5">
                    <div class="row">
                        <div class="col-lg-8 offset-lg-2">
                            <h2 class="section-title">Tentang</h2>
                            <p class="section-content">{!! str($landingPage->description)->sanitizeHtml() !!}</p>
                        </div>
                    </div>
                </section>
            @endif

            <!-- PPID Posts Section -->
            @if ($ppidPosts->count() > 0)
                <section class="ppid-posts-section mb-5">
                    <div class="row mb-4">
                        <div class="col-12">
                            <h2 class="section-title">
                                <i class="fas fa-file-alt"></i> Informasi Publik
                            </h2>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($ppidPosts as $post)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card post-card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $post->title }}</h5>
                                        <p class="card-text text-muted small">
                                            {{ Str::limit(strip_tags(clean($post->content, 'richtext')), 100) }}
                                        </p>
                                        @if ($post->type)
                                            <span
                                                class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $post->type)) }}</span>
                                        @endif
                                    </div>
                                    <div class="card-footer bg-transparent border-top">
                                        <small class="text-muted">
                                            {{ $post->created_at->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Information Requests Section -->
            @if ($informationRequests->count() > 0)
                <section class="requests-section mb-5">
                    <div class="row mb-4">
                        <div class="col-12">
                            <h2 class="section-title">
                                <i class="fas fa-envelope"></i> Permohonan Informasi
                            </h2>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Nomor Registrasi</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                            <th>Informasi Diminta</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($informationRequests as $request)
                                            <tr>
                                                <td>{{ $request->registration_number }}</td>
                                                <td>{{ $request->created_at->format('d M Y') }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $request->status === 'completed' ? 'success' : 'warning' }}">
                                                        {{ ucfirst($request->status) }}
                                                    </span>
                                                </td>
                                                <td>{{ Str::limit($request->information_requested, 50) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            <!-- Contact Section -->
            <section class="contact-section mb-5">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <h2 class="section-title">Hubungi Kami</h2>
                        <div class="card">
                            <div class="card-body">
                                @if ($user->email)
                                    <div class="mb-3">
                                        <i class="fas fa-envelope text-primary"></i>
                                        <strong>Email:</strong>
                                        <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                    </div>
                                @endif
                                @if ($user->phone)
                                    <div class="mb-3">
                                        <i class="fas fa-phone text-primary"></i>
                                        <strong>Telepon:</strong>
                                        <a href="tel:{{ $user->phone }}">{{ $user->phone }}</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <style>
        .hero-section {
            position: relative;
            height: 400px;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            margin-bottom: 3rem;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
        }

        .hero-content {
            color: white;
            text-align: center;
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .landing-logo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 20px;
            object-fit: cover;
            border: 5px solid white;
        }

        .logo-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 80px;
        }

        .landing-title {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .landing-description {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
            display: inline-block;
        }

        .post-card {
            border: 1px solid #e0e0e0;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .section-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
        }
    </style>
@endsection
