<!-- Programs Hero -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Program Kami</h1>
                <p class="lead">Inisiatif komprehensif yang dirancang untuk menciptakan perubahan positif berkelanjutan di komunitas di seluruh dunia.</p>
            </div>
        </div>
    </div>
</section>

<!-- Filter Tabs -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="d-flex justify-content-center">
            <ul class="nav nav-pills" id="programFilter" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-filter="all" type="button">Semua Program</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pendidikan-tab" data-filter="Pendidikan" type="button">Pendidikan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="dakwah-tab" data-filter="Dakwah" type="button">Dakwah</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="kesehatan-tab" data-filter="Kesehatan" type="button">Kesehatan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sosial-tab" data-filter="Sosial" type="button">Sosial</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="darurat-tab" data-filter="Darurat" type="button">Darurat</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="kemanusiaan-tab" data-filter="Kemanusiaan" type="button">Kemanusiaan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="infrastruktur-tab" data-filter="Infrastruktur" type="button">Infrastruktur</button>
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- Programs Grid -->
<section class="py-5">
    <div class="container">
        <div id="programsGrid">
            <div class="row">
                <?php foreach ($programs as $program): ?>
                <div class="col-lg-4 col-md-6 mb-4 program-item" data-category="<?= htmlspecialchars($program['category']) ?>">
                    <div class="card h-100 shadow-sm program-card">
                        <div class="placeholder-img" style="height: 200px;">
                            <div class="text-center d-flex align-items-center justify-content-center h-100">
                                <div>
                                    <i class="fas fa-heart fa-2x mb-2" style="color: var(--primary-color);"></i>
                                    <p class="mb-0 text-muted"><?= htmlspecialchars($program['category']) ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge mb-2" style="background-color: var(--primary-color);"><?= htmlspecialchars($program['category']) ?></span>
                                <span class="badge" style="background-color: var(--accent-color);"><?= htmlspecialchars($program['status']) ?></span>
                            </div>
                            <h5 class="card-title"><?= htmlspecialchars($program['title']) ?></h5>
                            <p class="card-text flex-grow-1"><?= htmlspecialchars($program['description']) ?></p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <small class="text-muted">
                                        <i class="fas fa-users me-1"></i>
                                        <?= number_format($program['beneficiaries']) ?> penerima manfaat
                                    </small>
                                </div>
                                <div class="d-grid">
                                    <a href="/programs/<?= $program['id'] ?>" class="btn btn-primary">Pelajari Lebih Lanjut</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Program Impact -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Dampak Program</h2>
            <p class="lead">Mengukur kesuksesan melalui metrik yang bermakna</p>
        </div>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="text-center">
                    <div style="color: var(--primary-color);" class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: rgba(74,157,78,0.1);">
                        <i class="fas fa-graduation-cap fa-2x"></i>
                    </div>
                    <h4 class="fw-bold">Pendidikan</h4>
                    <p class="text-muted">2.500+ siswa didukung dengan beasiswa dan perlengkapan sekolah</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="text-center">
                    <div style="color: var(--primary-dark);" class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: rgba(45,90,47,0.1);">
                        <i class="fas fa-heartbeat fa-2x"></i>
                    </div>
                    <h4 class="fw-bold">Layanan Kesehatan</h4>
                    <p class="text-muted">15.000+ konsultasi dan perawatan medis diberikan</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="text-center">
                    <div style="color: var(--accent-color);" class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: rgba(129,199,132,0.1);">
                        <i class="fas fa-hand-holding-heart fa-2x"></i>
                    </div>
                    <h4 class="fw-bold">Bantuan Darurat</h4>
                    <p class="text-muted">5.000+ keluarga dibantu selama bencana dan krisis</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="text-center">
                    <div style="color: var(--primary-light);" class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background-color: rgba(111,179,113,0.1);">
                        <i class="fas fa-tint fa-2x"></i>
                    </div>
                    <h4 class="fw-bold">Air Bersih</h4>
                    <p class="text-muted">8.000+ orang mendapatkan akses air minum yang aman</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How We Work -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Cara Kerja Kami</h2>
            <p class="lead">Pendekatan kami untuk pembangunan komunitas berkelanjutan</p>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="text-center">
                    <div class="bg-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <span class="fw-bold text-primary fs-2">1</span>
                    </div>
                    <h5 class="fw-bold">Menilai</h5>
                    <p>Kami melakukan penilaian komunitas menyeluruh untuk memahami kebutuhan dan tantangan lokal.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="text-center">
                    <div class="bg-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <span class="fw-bold text-primary fs-2">2</span>
                    </div>
                    <h5 class="fw-bold">Merencanakan</h5>
                    <p>Kami mengembangkan solusi yang sesuai budaya dalam kemitraan dengan komunitas lokal.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="text-center">
                    <div class="bg-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <span class="fw-bold text-primary fs-2">3</span>
                    </div>
                    <h5 class="fw-bold">Melaksanakan</h5>
                    <p>Kami menjalankan program dengan partisipasi lokal dan pemantauan berkelanjutan.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="text-center">
                    <div class="bg-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <span class="fw-bold text-primary fs-2">4</span>
                    </div>
                    <h5 class="fw-bold">Mempertahankan</h5>
                    <p>Kami memastikan keberlanjutan jangka panjang melalui pembangunan kapasitas dan kepemilikan lokal.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Get Involved -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Mari Terlibat</h2>
                <p class="lead mb-4">Ada banyak cara Anda dapat mendukung program kami dan membuat perbedaan di komunitas di seluruh dunia.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="/donate" class="btn btn-light btn-lg">
                        <i class="fas fa-heart me-2"></i>Donasi
                    </a>
                    <a href="/contact" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-hands-helping me-2"></i>Relawan
                    </a>
                    <a href="/contact" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-handshake me-2"></i>Bermitra
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>