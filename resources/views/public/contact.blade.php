@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
    <div class="hero-section">
        <div class="container">
            <h1>Hubungi Kami</h1>
            <p>Kami siap melayani pertanyaan dan kebutuhan informasi Anda</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4"><i class="bi bi-envelope-open"></i> Kirim Pesan</h3>
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control" id="phone">
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label">Subjek</label>
                                <input type="text" class="form-control" id="subject" required>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan</label>
                                <textarea class="form-control" id="message" rows="5" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send"></i> Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="row g-3">
                    <!-- Office Address -->
                    <div class="col-12">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title mb-3">
                                    <i class="bi bi-geo-alt icon-primary"></i> Kantor PPID
                                </h5>
                                <p class="card-text small">
                                    Alamat Kantor<br>
                                    Kota/Kabupaten<br>
                                    Provinsi
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="col-12">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title mb-3">
                                    <i class="bi bi-telephone icon-primary"></i> Telepon
                                </h5>
                                <p class="card-text">
                                    <a href="tel:+62" class="text-decoration-none">+62 xxx xxxx xxxx</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-12">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title mb-3">
                                    <i class="bi bi-envelope icon-primary"></i> Email
                                </h5>
                                <p class="card-text">
                                    <a href="mailto:info@ppid.gov.id" class="text-decoration-none">info@ppid.gov.id</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Hours -->
                    <div class="col-12">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title mb-3">
                                    <i class="bi bi-clock icon-primary"></i> Jam Operasional
                                </h5>
                                <p class="card-text small">
                                    <strong>Senin - Jumat</strong><br>
                                    08:00 - 16:00 WIB<br><br>
                                    <strong>Sabtu & Minggu</strong><br>
                                    Tutup
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <h3 class="mb-4">
                    <i class="bi bi-question-circle"></i> Pertanyaan yang Sering Diajukan
                </h3>

                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq1">
                                Bagaimana cara meminta informasi publik?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Anda dapat meminta informasi publik melalui portal ini, menghubungi kantor PPID secara
                                langsung, atau mengirimkan surat permohonan informasi ke alamat kantor kami.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq2">
                                Berapa lama waktu pemprosesan permohonan informasi?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Sesuai dengan Undang-Undang KIP, permohonan informasi diproses paling lama 30 hari kerja
                                sejak diterimanya permohonan.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq3">
                                Apakah ada biaya untuk meminta informasi publik?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Permintaan informasi publik dasar bersifat gratis. Namun, biaya penggandaan dokumen mungkin
                                dikenakan sesuai dengan ketentuan yang berlaku.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq4">
                                Bagaimana jika permohonan informasi ditolak?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Anda memiliki hak untuk mengajukan banding atau pengaduan ke Komisi Informasi dalam waktu 30
                                hari kerja sejak diterimanya keputusan penolakan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
