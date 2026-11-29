<?php
$pageTitleSafe = isset($title) ? trim((string)$title, " -|") : 'Home Care Services';
$body_class    = $body_class ?? '';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover">

    <!-- SEO meta tags -->
    <title><?= htmlspecialchars($pageTitleSafe, ENT_QUOTES, 'UTF-8'); ?> — Care That Feels Like Home</title>
    <meta name="description" content="Care That Feels Like Home — North Dakota Qualified Service Provider delivering compassionate, dependable home care, transportation, and skilled support in Bismarck–Mandan.">
    <meta name="keywords" content="Homecare, Bismarck ND, QSP, Medicaid HCBS, elderly care, personal care, companionship, medical transportation">
    <meta name="author" content="Care That Feels Like Home">

    <!-- Favicon / App icons -->
    <link rel="icon" type="image/jpg" href="<?= PROOT; ?>assets/media/logo/logo.jpg" sizes="32x32">
    <link rel="apple-touch-icon" href="<?= PROOT; ?>assets/media/logo/logo.jpg">

    <!-- Theme switcher (color modes) -->
    <script src="<?= PROOT; ?>assets/js/theme-switcher.js"></script>

    <!-- Modern Typography: Plus Jakarta Sans + Fraunces Display Serif -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons & Plugins -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" media="screen" href="<?= PROOT; ?>assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?= PROOT; ?>assets/icons/around-icons.min.css">
    <link rel="stylesheet" href="<?= PROOT; ?>assets/icons/aos.css">

    <!-- Theme styles + Bootstrap -->
    <link rel="stylesheet" media="screen" href="<?= PROOT; ?>assets/css/theme.min.css">

    <!-- Care That Feels Like Home Revamped Design System -->
    <link rel="stylesheet" href="<?= PROOT; ?>assets/css/care.css?v=2.1">

    <!-- Page loading styles -->
    <style>
        .page-loading {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            transition: all .35s .1s ease-in-out;
            background-color: #faf9f6;
            opacity: 0;
            visibility: hidden;
            z-index: 9999;
        }
        [data-bs-theme="dark"] .page-loading { background-color: #0b1120; }
        .page-loading.active { opacity: 1; visibility: visible; }
        .page-loading-inner {
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            text-align: center;
            transform: translateY(-50%);
            transition: opacity .2s ease-in-out;
            opacity: 0;
        }
        .page-loading.active > .page-loading-inner { opacity: 1; }
        .page-spinner {
            display: inline-block;
            width: 2.5rem;
            height: 2.5rem;
            margin-bottom: .6rem;
            border: 3px solid rgba(13, 148, 136, 0.2);
            border-top-color: #0d9488;
            border-radius: 50%;
            animation: ctSpin .75s linear infinite;
        }
        @keyframes ctSpin { to { transform: rotate(360deg); } }
    </style>

    <script>
        (function () {
            window.addEventListener('load', function () {
                const preloader = document.querySelector('.page-loading');
                if (!preloader) return;
                preloader.classList.remove('active');
                setTimeout(function () { preloader.remove(); }, 600);
            });
        })();
    </script>

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-MB5J878T');</script>
    <!-- End Google Tag Manager -->
</head>

<body class="<?= htmlspecialchars((string)$body_class, ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MB5J878T"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

    <!-- Page loading spinner -->
    <div class="page-loading active">
        <div class="page-loading-inner">
            <div class="page-spinner"></div>
            <span class="d-block small fw-semibold text-muted">Care That Feels Like Home</span>
        </div>
    </div>
