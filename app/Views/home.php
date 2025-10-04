<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold text-white mb-4">
                    Bersama Kita Dapat Membuat Perubahan
                </h1>
                <p class="lead text-white-50 mb-4">
                    Memberdayakan masyarakat melalui program pendidikan, kesehatan, dan pembangunan berkelanjutan yang menciptakan dampak positif jangka panjang.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="/donate" class="btn btn-primary btn-lg">Donasi Sekarang</a>
                    <a href="/programs" class="btn btn-outline-light btn-lg">Program Kami</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                    </div>
                    <div class="carousel-inner rounded shadow-lg">
                        <div class="carousel-item active">
                            <div class="placeholder-img" style="height: 400px;">
                                <div class="text-center text-white">
                                    <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                                    <p>Program Pendidikan</p>
                                    <small>Memberdayakan melalui pendidikan</small>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="placeholder-img" style="height: 400px;">
                                <div class="text-center text-white">
                                    <i class="fas fa-heartbeat fa-3x mb-3"></i>
                                    <p>Layanan Kesehatan</p>
                                    <small>Akses kesehatan untuk semua</small>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="placeholder-img" style="height: 400px;">
                                <div class="text-center text-white">
                                    <i class="fas fa-hands-helping fa-3x mb-3"></i>
                                    <p>Bantuan Komunitas</p>
                                    <small>Membangun komunitas yang kuat</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                        <span class="visually-hidden">Selanjutnya</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quranic Inspiration -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <i class="fas fa-quran-book fa-3x text-primary mb-4"></i>
                        <blockquote class="blockquote mb-4">
                            <p class="mb-0 fs-5 fw-light" style="line-height: 1.8;">
                                "وَمَنْ أَحْيَاهَا فَكَأَنَّمَا أَحْيَا النَّاسَ جَمِيعًا"
                            </p>
                            <footer class="blockquote-footer mt-3">
                                <cite title="Al-Quran">"Dan barangsiapa yang menghidupkannya, maka seolah-olah dia telah menghidupkan manusia seluruhnya." (QS. Al-Maidah: 32)</cite>
                            </footer>
                        </blockquote>
                        <p class="lead text-muted">
                            Setiap bantuan yang Anda berikan adalah bentuk dakwah dan kemanusiaan yang akan menjadi investasi akhirat.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact Statistics -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Dampak Kami</h2>
            <p class="lead">Angka nyata, perubahan nyata</p>
        </div>
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-users fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h3 class="fw-bold"><?= number_format($impact['lives_impacted']) ?>+</h3>
                    <p class="text-muted">Kehidupan Terbantu</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-graduation-cap fa-3x mb-3" style="color: var(--primary-dark);"></i>
                    <h3 class="fw-bold"><?= number_format($impact['students_supported']) ?>+</h3>
                    <p class="text-muted">Siswa Dibantu</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-heartbeat fa-3x mb-3" style="color: var(--accent-color);"></i>
                    <h3 class="fw-bold"><?= number_format($impact['medical_assistance']) ?>+</h3>
                    <p class="text-muted">Bantuan Medis</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <i class="fas fa-home fa-3x mb-3" style="color: var(--primary-light);"></i>
                    <h3 class="fw-bold"><?= number_format($impact['communities_served']) ?>+</h3>
                    <p class="text-muted">Komunitas Dilayani</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Program Kami</h2>
            <p class="lead">Membuat perbedaan melalui inisiatif terarah</p>
        </div>
        <div class="row">
            <?php foreach ($programs as $program): ?>
            <div class="col-lg-4 mb-4">
                <div class="card h-100 shadow-sm program-card" data-program-id="<?= $program['id'] ?>">
                    <div class="placeholder-img" style="height: 250px;">
                        <div class="text-center">
                            <i class="fas fa-graduation-cap fa-2x mb-2"></i>
                            <p class="mb-0"><?= htmlspecialchars($program['title']) ?></p>
                        </div>
                    </div>
                    <div class="card-body">
                        <span class="badge mb-2" style="background-color: var(--primary-color);"><?= htmlspecialchars($program['category']) ?></span>
                        <h5 class="card-title"><?= htmlspecialchars($program['title']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($program['description']) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-users me-1"></i>
                                <?= number_format($program['beneficiaries']) ?> penerima manfaat
                            </small>
                            <a href="/programs/<?= $program['id'] ?>" class="btn btn-primary btn-sm">Pelajari Lebih Lanjut</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/programs" class="btn btn-outline-primary btn-lg">Lihat Semua Program</a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h3 class="fw-bold mb-3">Tetap Terhubung dengan Dakwah</h3>
                <p class="mb-4">Berlangganan newsletter kami untuk menerima update tentang program dakwah, kemanusiaan, dan kisah inspiratif dari lapangan.</p>
                <form id="newsletterForm" class="d-flex gap-2 flex-wrap justify-content-center">
                    <input type="email" class="form-control flex-grow-1" placeholder="Masukkan email Anda" required style="max-width: 300px;">
                    <button type="submit" class="btn btn-light">Berlangganan</button>
                </form>
                <div id="newsletterMessage" class="mt-3"></div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Siap Menjadi Bagian Dakwah & Kemanusiaan?</h2>
                <p class="lead mb-4">
                    "خَيْرُ النَّاسِ أَنْفَعُهُمْ لِلنَّاسِ"<br>
                    <em>"Sebaik-baik manusia adalah yang paling bermanfaat bagi manusia lainnya."</em><br>
                    (HR. Ahmad)
                </p>
                <p class="mb-4">Bergabunglah dengan misi dakwah dan kemanusiaan kami untuk menciptakan dampak positif berkelanjutan di umat Islam dan masyarakat luas.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="/donate" class="btn btn-primary btn-lg">
                        <i class="fas fa-heart me-2"></i>Infaq/Sedekah Hari Ini
                    </a>
                    <a href="/contact" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-envelope me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>