<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Yayasan Insan Charity' ?></title>
    <meta name="description" content="Yayasan Insan Charity - Lembaga yang concern di dunia dakwah dan kemanusiaan, berkomitmen menciptakan dampak positif berkelanjutan.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/logo-ic-sq.PNG">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/logo-ic-sq.PNG">
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/logo-ic-sq.PNG">
    <link rel="shortcut icon" href="/assets/images/logo-ic-sq.PNG">
    <link rel="manifest" href="/manifest.json">
    
    <!-- Meta Tags for Social Media -->
    <meta property="og:title" content="<?= $title ?? 'Yayasan Insan Charity' ?>">
    <meta property="og:description" content="Lembaga yang concern di dunia dakwah dan kemanusiaan, berkomitmen menciptakan dampak positif berkelanjutan.">
    <meta property="og:image" content="/assets/images/logo-ic-sq.PNG">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary">
    <meta name="theme-color" content="#7fb883">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">
    <link href="/assets/css/placeholder.css" rel="stylesheet">
</head>
<body data-page="<?= $page ?? '' ?>">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/">
                <img src="/assets/images/logo-ic-h.PNG" alt="Yayasan Insan Charity" style="height: 40px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= ($page === 'home') ? 'active' : '' ?>" href="/">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page === 'about') ? 'active' : '' ?>" href="/about">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page === 'programs') ? 'active' : '' ?>" href="/programs">Program</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page === 'contact') ? 'active' : '' ?>" href="/contact">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="/donate">Donasi Sekarang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->