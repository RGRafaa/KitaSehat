@extends('templates.app')

@section('content')
    <!-- Hero Section -->
    @error('success')
        {{ $message }}
    @enderror
    <section class="bg-success bg-gradient text-white w-100 p-3 m-3">
        <div class="container p-3 m-3">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Optimalkan Gizimu dengan AplikasiGizi</h1>
                    <p class="lead mb-4">Platform konsultasi gizi terpadu untuk memantau asupan nutrisi, berkonsultasi dengan ahli gizi berpengalaman, dan mendapatkan panduan pola makan sehat yang sesuai dengan kebutuhan Anda.</p>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="AplikasiGizi" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4 mb-md-0">
                    <h3 class="fw-bold text-success">10K+</h3>
                    <p class="text-muted">Pengguna Aktif</p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h3 class="fw-bold text-success">50+</h3>
                    <p class="text-muted">Ahli Gizi</p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h3 class="fw-bold text-success">1000+</h3>
                    <p class="text-muted">Program Gizi</p>
                </div>
                <div class="col-md-3">
                    <h3 class="fw-bold text-success">5K+</h3>
                    <p class="text-muted">Konsultasi Gizi/Bulan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fw-bold mb-3">Apa yang bisa kamu lakukan dengan KitaSehat?</h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle mx-auto mb-3 feature-icon">
                                <i class="bi bi-person-check fs-3"></i>
                            </div>
                            <h5 class="card-title">Konsultasi dengan Ahli Gizi</h5>
                            <p class="card-text text-muted">Konsultasi dengan ahli gizi terpercaya untuk mendapatkan rekomendasi pola makan dan nutrisi yang tepat sesuai kebutuhan kesehatan Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle mx-auto mb-3 feature-icon">
                                <i class="bi bi-shield-check fs-3"></i>
                            </div>
                            <h5 class="card-title">Terverifikasi BPOM</h5>
                            <p class="card-text text-muted">KitaSehat telah terverifikasi oleh BPOM sehingga menjamin keamanan dan kualitas layanan kesehatan yang diberikan kepada pengguna.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle mx-auto mb-3 feature-icon">
                                <i class="bi bi-people fs-3"></i>
                            </div>
                            <h5 class="card-title">800+ Dokter Spesialis</h5>
                            <p class="card-text text-muted">Lebih dari 800 dokter aktif dengan berbagai spesialisasi dan pengalaman luas siap memberikan pelayanan kesehatan terbaik untuk Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keluhan Section -->
    <section id="keluhan" class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="pe-lg-4">
                        <img src="https://res.cloudinary.com/dk0z4ums3/image/upload/v1634502900/attached_image/perhatikan-anjuran-makanan-dari-ahli-gizi-berikut.jpg" alt="Konsultasi Keluhan" class="img-fluid rounded shadow ms-auto">
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-4">
                    <h2 class="fw-bold mb-4">Konsultasi Keluhan Kesehatan</h2>
                    <p class="mb-4">Sampaikan keluhan kesehatan Anda dan dapatkan solusi dari dokter profesional secara online.</p>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-chat-dots-fill text-success fs-5"></i>
                        </div>
                        <div>
                            <h5>Konsultasi Online Maupun Offline</h5>
                            <p class="text-muted">Konsultasi dengan dokter langsung ataupun melalui chat, telepon, atau video call sesuai kenyamanan anda.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-clock-fill text-success fs-5"></i>
                        </div>
                        <div>
                            <h5>24/7 Tersedia</h5>
                            <p class="text-muted">Layanan konsultasi tersedia 24 jam setiap hari, termasuk akhir pekan dan hari libur.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-file-medical-fill text-success fs-5"></i>
                        </div>
                        <div>
                            <h5>Resep Digital</h5>
                            <p class="text-muted">Dapatkan resep obat digital yang dapat ditukarkan di apotek terdekat.</p>
                        </div>
                    </div>

                    <a href="{{ route('login') }}" class="btn btn-success mt-3">Konsultasi Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="fw-bold mb-3">Tentang Kami</h2>
                    <p class="text-muted">Mengenal lebih dekat tim dan visi misi KitaSehat</p>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-4">Visi & Misi KitaSehat</h3>
                    <p class="mb-4">KitaSehat hadir sebagai solusi kesehatan digital yang terintegrasi untuk membantu masyarakat Indonesia hidup lebih sehat dengan akses yang mudah dan terjangkau.</p>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        </div>
                        <div>
                            <h5>Visi Kami</h5>
                            <p class="text-muted">Menjadi platform kesehatan digital terdepan yang meningkatkan kualitas hidup masyarakat Indonesia.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        </div>
                        <div>
                            <h5>Misi Kami</h5>
                            <p class="text-muted">Menyediakan layanan kesehatan yang mudah diakses, terjangkau, dan berkualitas untuk semua kalangan.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        </div>
                        <div>
                            <h5>Nilai Kami</h5>
                            <p class="text-muted">Integritas, inovasi, kepedulian, dan kolaborasi menjadi nilai utama dalam setiap layanan yang kami berikan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://admin.melindahospital.com/storage/images/articles/1707980245677.webp" alt="Tentang KitaSehat" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>
@endsection
