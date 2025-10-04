<!-- Donate Hero -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Berikan Donasi</h1>
                <p class="lead">"Perumpamaan orang yang menginfakkan hartanya di jalan Allah seperti sebutir biji yang menumbuhkan tujuh tangkai, pada setiap tangkai ada seratus biji. Allah melipat gandakan bagi siapa yang Dia kehendaki." (QS. Al-Baqarah: 261)</p>
            </div>
        </div>
    </div>
</section>

<!-- Donation Impact -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Dampak Infaq & Sedekah Anda</h2>
            <p class="lead">Lihat bagaimana infaq dan sedekah Anda dapat membuat perbedaan dalam program dakwah dan kemanusiaan</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <span class="fw-bold fs-4">50rb</span>
                        </div>
                        <h5 class="fw-bold">Santunan Guru Ngaji</h5>
                        <p>Mendukung guru ngaji selama satu bulan untuk program Muliakan Guru Ngaji.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <div class="bg-success text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <span class="fw-bold fs-4">100rb</span>
                        </div>
                        <h5 class="fw-bold">Paket Berbuka/Sahur</h5>
                        <p>Menyediakan paket berbuka puasa atau sahur untuk keluarga dhuafa selama sebulan.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <div class="bg-info text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <span class="fw-bold fs-4">500rb</span>
                        </div>
                        <h5 class="fw-bold">Bantuan Bencana</h5>
                        <p>Paket bantuan darurat untuk korban bencana dari Dompet Siaga Bencana.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Donation Form -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <h3 class="fw-bold text-center mb-4">Pilih Jumlah Infaq/Sedekah Anda</h3>
                        
                        <form id="donationForm">
                            <!-- Donation Type -->
                            <div class="mb-4">
                                <div class="btn-group w-100" role="group" data-bs-toggle="buttons">
                                    <input type="radio" class="btn-check" name="donationType" id="oneTime" value="one-time" checked>
                                    <label class="btn btn-outline-primary" for="oneTime">Sekali</label>
                                    
                                    <input type="radio" class="btn-check" name="donationType" id="monthly" value="monthly">
                                    <label class="btn btn-outline-primary" for="monthly">Bulanan</label>
                                </div>
                            </div>
                            
                            <!-- Donation Amount -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Jumlah Donasi</label>
                                <div class="row g-2 mb-3">
                                    <div class="col">
                                        <input type="radio" class="btn-check" name="amount" id="amount25" value="25">
                                        <label class="btn btn-outline-success w-100" for="amount25">Rp 50,000</label>
                                    </div>
                                    <div class="col">
                                        <input type="radio" class="btn-check" name="amount" id="amount50" value="50">
                                        <label class="btn btn-outline-success w-100" for="amount50">Rp 100,000</label>
                                    </div>
                                    <div class="col">
                                        <input type="radio" class="btn-check" name="amount" id="amount100" value="100">
                                        <label class="btn btn-outline-success w-100" for="amount100">Rp 250,000</label>
                                    </div>
                                    <div class="col">
                                        <input type="radio" class="btn-check" name="amount" id="amount250" value="250">
                                        <label class="btn btn-outline-success w-100" for="amount250">Rp 500,000</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <input type="radio" class="btn-check" name="amount" id="customAmount" value="custom">
                                    <label class="btn btn-outline-success" for="customAmount">Jumlah Khusus</label>
                                    <input type="number" class="form-control mt-2" id="customAmountInput" placeholder="Masukkan jumlah khusus" min="1" style="display: none;">
                                </div>
                            </div>
                            
                            <!-- Program Selection -->
                            <div class="mb-4">
                                <label for="program" class="form-label fw-bold">Pilih Program (Opsional)</label>
                                <select class="form-select" id="program" name="program">
                                    <option value="general">Yang paling dibutuhkan</option>
                                    <option value="teringat-hak-ruhama">Teringat Hak Ruhama (Lansia)</option>
                                    <option value="berbagi-sahur-berbuka">Berbagi Sahur Berbuka</option>
                                    <option value="muliakan-guru-ngaji">Muliakan Guru Ngaji</option>
                                    <option value="beasiswa">Beasiswa & Tebus Ijazah</option>
                                    <option value="dompet-siaga-bencana">Dompet Siaga Bencana</option>
                                    <option value="wakaf-tabung-oksigen">Wakaf Tabung Oksigen</option>
                                    <option value="berseri">Berseri (Sedekah Harian)</option>
                                    <option value="bela-palestina">Bela Palestina</option>
                                    <option value="jumat-berbagi">Jumat Berbagi</option>
                                    <option value="wakaf-padu">Wakaf PADU</option>
                                </select>
                            </div>
                            
                            <!-- Donor Information -->
                            <div class="mb-4">
                                <h5 class="fw-bold mb-3">Informasi Donatur</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="donorFirstName" class="form-label">Nama Depan *</label>
                                        <input type="text" class="form-control" id="donorFirstName" name="firstName" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="donorLastName" class="form-label">Nama Belakang *</label>
                                        <input type="text" class="form-control" id="donorLastName" name="lastName" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="donorEmail" class="form-label">Alamat Email *</label>
                                        <input type="email" class="form-control" id="donorEmail" name="email" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="donorPhone" class="form-label">Nomor Telepon</label>
                                        <input type="tel" class="form-control" id="donorPhone" name="phone">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Privacy Options -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="anonymous" name="anonymous">
                                    <label class="form-check-label" for="anonymous">
                                        Buat donasi ini anonim
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="updates" name="updates" checked>
                                    <label class="form-check-label" for="updates">
                                        Saya ingin menerima update tentang karya Yayasan Insan Charity
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Donate Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-heart me-2"></i>Infaq/Sedekah Sekarang
                                </button>
                            </div>
                            
                            <p class="text-center text-muted mt-3">
                                <small>
                                    <i class="fas fa-lock me-1"></i>
                                    Donasi Anda aman dan terenkripsi. Yayasan Insan Charity adalah organisasi terdaftar dengan SK Kemenkumham RI No.: AHU-0000595.AH.01.2018.
                                </small>
                            </p>
                        </form>
                        
                        <div id="donationMessage" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Other Ways to Give -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Cara Lain untuk Memberi</h2>
            <p class="lead">Berbagai pilihan untuk mendukung misi kami</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="fas fa-university fa-3x text-primary mb-3"></i>
                        <h5 class="fw-bold">Transfer Bank</h5>
                        <p>Transfer langsung ke rekening bank kami untuk donasi yang lebih besar.</p>
                        <p class="small text-muted">
                            <strong>Bank Mandiri:</strong><br>
                            <strong>Rekening:</strong> 1310018585855<br>
                            <strong>Nama:</strong> Yayasan Insan Charity<br><br>
                            <strong>Bank Syariah Indonesia:</strong><br>
                            <strong>Rekening:</strong> 7224222204<br>
                            <strong>Nama:</strong> Yayasan Insan Charity
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="fas fa-gift fa-3x text-success mb-3"></i>
                        <h5 class="fw-bold">Sponsorship Korporat</h5>
                        <p>Bermitra dengan kami melalui program tanggung jawab sosial perusahaan.</p>
                        <a href="/contact" class="btn btn-outline-success">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="fas fa-calendar-alt fa-3x text-info mb-3"></i>
                        <h5 class="fw-bold">Acara Penggalangan Dana</h5>
                        <p>Mengorganisir atau berpartisipasi dalam acara penggalangan dana di komunitas Anda.</p>
                        <a href="/contact" class="btn btn-outline-info">Mulai</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Transparency -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-4">Transparansi & Akuntabilitas</h2>
                <p class="lead mb-4">Kami percaya pada transparansi penuh tentang bagaimana donasi Anda digunakan. Lihat laporan keuangan dan pernyataan dampak kami.</p>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="text-center">
                            <div class="bg-primary text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <span class="fw-bold">85%</span>
                            </div>
                            <p class="small">Program & Layanan</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-center">
                            <div class="bg-success text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <span class="fw-bold">10%</span>
                            </div>
                            <p class="small">Administrasi</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-center">
                            <div class="bg-info text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <span class="fw-bold">5%</span>
                            </div>
                            <p class="small">Penggalangan Dana</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="#" class="btn btn-outline-primary me-2">
                        <i class="fas fa-file-pdf me-1"></i>Laporan Tahunan
                    </a>
                    <a href="#" class="btn btn-outline-primary">
                        <i class="fas fa-chart-bar me-1"></i>Laporan Keuangan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>