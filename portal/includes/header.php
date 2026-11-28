<?php
// Shared Portal HTML Header (Bootstrap 5.3 + Plus Jakarta Sans + Teal/Slate Clinical Theme)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>Care Portal</title>
    <link rel="icon" type="image/jpg" href="<?= PROOT; ?>assets/media/logo/logo.jpg" sizes="32x32">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --portal-bg: #f1f5f9;
            --portal-surface: #ffffff;
            --portal-primary: #0d9488;
            --portal-primary-hover: #0f766e;
            --portal-primary-soft: rgba(13, 148, 136, 0.12);
            --portal-text: #0f172a;
            --portal-muted: #64748b;
            --portal-border: #e2e8f0;
            --sidebar-width: 274px;
        }
        * { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
        body { background-color: var(--portal-bg); color: var(--portal-text); min-height: 100vh; overflow-x: hidden; }
        .portal-wrapper { display: flex; min-height: 100vh; }

        .portal-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0f172a 0%, #134e4a 100%);
            color: #f8fafc;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.12);
        }
        .sidebar-brand {
            padding: 1.25rem 1.35rem;
            display: flex; align-items: center; gap: 0.85rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-decoration: none; color: #fff;
        }
        .sidebar-brand img {
            width: 40px; height: 40px; border-radius: 10px; object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.22);
        }
        .sidebar-nav { padding: 1.1rem 0.85rem; flex: 1; overflow-y: auto; }
        .sidebar-section-label {
            font-size: 0.67rem; text-transform: uppercase; letter-spacing: 0.08em;
            color: #99f6e4; opacity: 0.7; font-weight: 700;
            padding: 0.5rem 0.8rem 0.35rem; margin-top: 0.4rem;
        }
        .sidebar-link {
            display: flex; align-items: center; justify-content: space-between;
            padding: 0.7rem 0.9rem; color: #cbd5e1; text-decoration: none;
            border-radius: 10px; font-weight: 500; font-size: 0.88rem;
            margin-bottom: 0.24rem; transition: all 0.18s ease;
        }
        .sidebar-link-left { display: flex; align-items: center; gap: 0.72rem; }
        .sidebar-link i { width: 20px; text-align: center; font-size: 0.98rem; color: #5eead4; }
        .sidebar-link:hover { background: rgba(255, 255, 255, 0.08); color: #ffffff; }
        .sidebar-link.active {
            background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            color: #ffffff; font-weight: 600;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.38);
        }
        .sidebar-link.active i { color: #ffffff; }
        .sidebar-link.locked { opacity: 0.52; }
        .sidebar-footer {
            padding: 0.95rem 1.05rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(15, 23, 42, 0.35);
        }

        .portal-main { flex: 1; margin-left: var(--sidebar-width); display: flex; flex-direction: column; min-width: 0; }
        .portal-topbar {
            height: 68px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--portal-border);
            padding: 0 1.65rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1020;
        }
        .portal-content { padding: 1.65rem; flex: 1; }

        .card-modern {
            background: var(--portal-surface);
            border: 1px solid var(--portal-border);
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03), 0 4px 12px rgba(15, 23, 42, 0.02);
        }
        .btn-teal { background-color: var(--portal-primary); border-color: var(--portal-primary); color: #fff; font-weight: 600; }
        .btn-teal:hover, .btn-teal:focus { background-color: var(--portal-primary-hover); border-color: var(--portal-primary-hover); color: #fff; }
        .text-teal { color: var(--portal-primary) !important; }
        .bg-teal-soft { background: var(--portal-primary-soft); color: var(--portal-primary-hover); }

        .badge-soft {
            padding: 0.36em 0.74em; font-weight: 600; font-size: 0.74rem;
            border-radius: 999px; display: inline-flex; align-items: center; gap: 0.35rem;
        }
        .badge-soft-warning   { background: #fef3c7; color: #b45309; }
        .badge-soft-info      { background: #e0f2fe; color: #0369a1; }
        .badge-soft-primary   { background: #ccfbf1; color: #0f766e; }
        .badge-soft-success   { background: #dcfce7; color: #15803d; }
        .badge-soft-danger    { background: #fee2e2; color: #b91c1c; }
        .badge-soft-secondary { background: #f1f5f9; color: #475569; }

        .table-modern { margin-bottom: 0; vertical-align: middle; }
        .table-modern thead th {
            background: #f8fafc; color: #475569; font-size: 0.73rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.05em; padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--portal-border); white-space: nowrap;
        }
        .table-modern tbody td { padding: 0.85rem 1rem; border-bottom: 1px solid #f1f5f9; font-size: 0.88rem; }

        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); z-index: 1035; }
        @media (max-width: 991.98px) {
            .portal-sidebar { transform: translateX(-100%); }
            .portal-sidebar.show { transform: translateX(0); }
            .sidebar-backdrop.show { display: block; }
            .portal-main { margin-left: 0; }
            .portal-topbar { padding: 0 1rem; }
            .portal-content { padding: 1.1rem; }
        }
    </style>
</head>
<body>
<div class="portal-wrapper">
