<!-- Contact Hero -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Hubungi Kami</h1>
                <p class="lead">Hubungi kami. Kami ingin mendengar dari Anda dan menjawab pertanyaan yang mungkin Anda miliki.</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-4">Kirim Pesan kepada Kami</h3>
                        <form id="contactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">Nama Depan *</label>
                                    <input type="text" class="form-control" id="firstName" name="firstName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">Nama Belakang *</label>
                                    <input type="text" class="form-control" id="lastName" name="lastName" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Alamat Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control" id="phone" name="phone">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subjek *</label>
                                <select class="form-select" id="subject" name="subject" required>
                                    <option value="">Pilih subjek...</option>
                                    <option value="donation">Pertanyaan Donasi</option>
                                    <option value="volunteer">Kesempatan Relawan</option>
                                    <option value="partnership">Kemitraan</option>
                                    <option value="media">Pertanyaan Media</option>
                                    <option value="general">Pertanyaan Umum</option>
                                    <option value="other">Lainnya</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan *</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Mohon beri tahu kami bagaimana kami dapat membantu Anda..."></textarea>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter">
                                <label class="form-check-label" for="newsletter">
                                    Saya ingin menerima update tentang karya Yayasan Insan Charity
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                            </button>
                        </form>
                        <div id="contactMessage" class="mt-3"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Informasi Kontak</h3>
                        
                        <div class="mb-4">
                            <h5 class="fw-bold mb-2" style="color: var(--primary-color);">
                                <i class="fas fa-map-marker-alt me-2"></i>Alamat
                            </h5>
                            <p class="mb-0">Jl. Patrol 4 RT10 RW08, Baleendah<br>Kec. Baleendah, Bandung<br>Jawa Barat 40375</p>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="fw-bold mb-2" style="color: var(--primary-color);">
                                <i class="fas fa-phone me-2"></i>Kontak
                            </h5>
                            <p class="mb-1">
                                <i class="fab fa-whatsapp me-1"></i>
                                <a href="https://wa.me/628122334455">+62 812-2334-455</a>
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="fw-bold mb-2" style="color: var(--primary-color);">
                                <i class="fas fa-envelope me-2"></i>Email
                            </h5>
                            <p class="mb-1">info@insancharity.id</p>
                            <p class="mb-0">donate@insancharity.id</p>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="fw-bold mb-2" style="color: var(--primary-color);">
                                <i class="fas fa-clock me-2"></i>Jam Kantor
                            </h5>
                            <p class="mb-1">Senin - Jumat: 09:00 - 18:00</p>
                            <p class="mb-0">Sabtu: 09:00 - 14:00</p>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="fw-bold mb-3" style="color: var(--primary-color);">Ikuti Kami</h5>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Temukan Kami</h3>
            <p class="text-muted">Kunjungi kantor kami di Bandung</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <div class="map-container" style="height: 400px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center text-muted">
                                <i class="fas fa-map fa-3x mb-3"></i>
                                <p>Peta interaktif akan diimplementasikan di sini</p>
                                <p class="small">Jl. Patrol 4 RT10 RW08, Baleendah, Kec. Baleendah, Bandung, Jawa Barat 40375</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Pertanyaan yang Sering Diajukan</h2>
            <p class="lead">Jawaban cepat untuk pertanyaan umum</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                Bagaimana cara saya berdonasi ke Yayasan Harapan?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Anda dapat berdonasi melalui formulir donasi online yang aman, transfer bank, atau dengan mengunjungi kantor kami. Kami menerima donasi sekali dan berulang.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                Bagaimana cara saya menjadi relawan di Yayasan Harapan?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Kami menerima relawan dengan berbagai keterampilan dan komitmen waktu. Silakan isi formulir aplikasi relawan kami atau hubungi kami langsung untuk mendiskusikan peluang.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                Apakah donasi dapat dikurangkan dari pajak?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, Yayasan Harapan adalah organisasi nirlaba terdaftar. Semua donasi dapat dikurangkan dari pajak dan kami akan memberikan tanda terima resmi.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                Bagaimana Anda memastikan transparansi dalam penggunaan dana?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Kami menerbitkan laporan tahunan, laporan keuangan, dan update program secara reguler. Keuangan kami diaudit setiap tahun oleh akuntan publik bersertifikat independen.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>