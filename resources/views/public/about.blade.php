@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <div class="hero-section">
        <div class="container">
            <h1>Tentang PPID Portal</h1>
            <p>Pejabat Pengelola Informasi dan Dokumentasi</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- About Section -->
                <section class="mb-5">
                    <h2 class="mb-4"><i class="bi bi-info-circle"></i> Tentang PPID</h2>
                    <p class="lead">
                        Pejabat Pengelola Informasi dan Dokumentasi (PPID) adalah pejabat yang bertanggung jawab dalam
                        pelayanan informasi publik sesuai dengan Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan
                        Informasi Publik (UU KIP).
                    </p>
                    <p>
                        PPID berkomitmen untuk memastikan bahwa setiap informasi publik dapat diakses oleh masyarakat secara
                        mudah, cepat, transparan, dan dapat dipertanggungjawabkan. Kami percaya bahwa transparansi
                        pemerintahan adalah kunci untuk membangun kepercayaan masyarakat.
                    </p>
                </section>

                <!-- Visi & Misi -->
                <section class="mb-5">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded-3 h-100">
                                <h3 class="mb-3"><i class="bi bi-telescope"></i> Visi</h3>
                                <p>
                                    Menjadi pusat penyediaan informasi publik yang transparan, terpercaya, dan mudah diakses
                                    oleh seluruh masyarakat guna mendukung good governance dan pembangunan berkelanjutan.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-light p-4 rounded-3 h-100">
                                <h3 class="mb-3"><i class="bi bi-bullseye"></i> Misi</h3>
                                <p>
                                    Menyediakan akses informasi publik yang lengkap, akurat, dan tepat waktu untuk mendukung
                                    partisipasi masyarakat dalam proses pengambilan keputusan.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Core Values -->
                <section class="mb-5">
                    <h2 class="mb-4"><i class="bi bi-heart"></i> Nilai-Nilai Inti</h2>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="text-center">
                                <div class="icon-lg icon-primary mb-3">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <h5>Transparansi</h5>
                                <p>Keterbukaan penuh dalam memberikan informasi publik kepada masyarakat</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <div class="icon-lg icon-primary mb-3">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                </div>
                                <h5>Akuntabilitas</h5>
                                <p>Pertanggungjawaban penuh atas setiap informasi yang diberikan</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <div class="icon-lg icon-primary mb-3">
                                    <i class="bi bi-lightning-fill"></i>
                                </div>
                                <h5>Responsif</h5>
                                <p>Tanggap terhadap kebutuhan masyarakat akan informasi publik</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Legal Basis -->
                <section class="mb-5">
                    <h2 class="mb-4"><i class="bi bi-file-earmark-text"></i> Dasar Hukum</h2>
                    <ul class="list-group">
                        <li class="list-group-item">
                            <strong>Undang-Undang Nomor 14 Tahun 2008</strong> tentang Keterbukaan Informasi Publik
                        </li>
                        <li class="list-group-item">
                            <strong>Peraturan Pemerintah Nomor 61 Tahun 2010</strong> tentang Pelaksanaan UU KIP
                        </li>
                        <li class="list-group-item">
                            <strong>Peraturan Komisi Informasi Nomor 1 Tahun 2010</strong> tentang Standar Layanan Informasi
                            Publik
                        </li>
                    </ul>
                </section>

                <!-- Contact Section -->
                <section class="bg-light p-5 rounded-3">
                    <h2 class="mb-4"><i class="bi bi-chat-dots"></i> Hubungi Kami</h2>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h5>Kantor PPID</h5>
                            <p>
                                <i class="bi bi-geo-alt"></i> Alamat Kantor<br>
                                Kota/Kabupaten, Provinsi
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5>Kontak</h5>
                            <p>
                                <i class="bi bi-telephone"></i> Telepon: +62 xxx xxxx xxxx<br>
                                <i class="bi bi-envelope"></i> Email: <a href="mailto:info@ppid.gov.id">info@ppid.gov.id</a>
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
