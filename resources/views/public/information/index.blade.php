@extends('layouts.app')

@section('title', $typeLabel)

@section('content')
    <div class="hero-section">
        <div class="container">
            <h1>{{ $typeLabel }}</h1>
            <p>Akses informasi publik yang transparan dan dapat dipertanggungjawabkan</p>
        </div>
    </div>

    <div class="container">
        <!-- Type Description -->
        <div class="alert alert-info mb-4">
            @switch($type)
                @case('berkala')
                    <h5><i class="bi bi-calendar-event"></i> Informasi Berkala</h5>
                    <p>Informasi yang diumumkan secara berkala sesuai dengan ketentuan Undang-Undang Nomor 14 Tahun 2008 tentang
                        Keterbukaan Informasi Publik.</p>
                @break

                @case('setiap_saat')
                    <h5><i class="bi bi-hourglass-split"></i> Informasi Setiap Saat</h5>
                    <p>Informasi yang dapat diakses dan diminta oleh setiap orang sesuai dengan peraturan perundang-undangan yang
                        berlaku.</p>
                @break

                @case('serta_merta')
                    <h5><i class="bi bi-lightning-fill"></i> Informasi Serta Merta</h5>
                    <p>Informasi mengenai peristiwa atau kejadian tertentu yang dapat menimbulkan kehawatiran publik harus segera
                        diumumkan.</p>
                @break

                @case('dikecualikan')
                    <h5><i class="bi bi-lock-fill"></i> Informasi Dikecualikan</h5>
                    <p>Daftar informasi yang dikecualikan dari keterbukaan publik sesuai dengan Undang-Undang KIP dan peraturan
                        pelaksanaannya.</p>
                @break
            @endswitch
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <form action="{{ route('public.information.index', $type) }}" method="GET" class="row g-3">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control form-control-lg"
                        placeholder="Cari informasi..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- Information List -->
        @if ($informationList->count() > 0)
            <div class="row g-4 mb-5">
                @foreach ($informationList as $info)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="article-meta">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ $info->published_at->format('d M Y') }}
                                    <span class="ms-2">
                                        <i class="bi bi-eye"></i> {{ $info->views_count ?? 0 }}
                                    </span>
                                </div>
                                <h5 class="card-title">{{ $info->title }}</h5>
                                <p class="card-text grow">
                                    {{ Str::limit(strip_tags(clean($info->excerpt ?? $info->content, 'richtext')), 100) }}
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('public.information.show', [$type, $info->slug]) }}"
                                        class="btn btn-primary btn-sm grow">
                                        <i class="bi bi-eye"></i> Lihat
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

            <!-- Pagination -->
            <nav aria-label="Page navigation">
                {{ $informationList->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info text-center py-5">
                <i class="bi bi-inbox icon-lg"></i>
                <p class="mt-3 fs-5">Tidak ada informasi yang ditemukan</p>
            </div>
        @endif
    </div>
@endsection
