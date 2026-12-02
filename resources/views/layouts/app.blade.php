<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MotoCare Pro — Sistem Manajemen Bengkel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f1f5f9;
            --bg-surface: #ffffff;
            --bg-navbar: #0f172a;
            --primary: #ea580c;
            --primary-hover: #c2410c;
            --primary-soft: #fff7ed;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            color: var(--text-main);
            background: var(--bg-body);
            line-height: 1.5;
        }

        /* Navbar Modern */
        nav {
            background: var(--bg-navbar);
            border-bottom: 3px solid var(--primary);
            padding: 0 40px;
            min-height: 66px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
        }

        nav .brand {
            color: #ffffff;
            font-weight: 700;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.02em;
        }

        nav .brand-badge {
            background: var(--primary);
            color: #fff;
            padding: 5px 9px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 6px;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }

        nav ul li a {
            color: #94a3b8;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.18s ease;
            display: inline-block;
        }

        nav ul li a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        nav ul li a.active {
            color: #fb923c;
            background: rgba(234, 88, 12, 0.16);
            font-weight: 600;
        }

        nav .navbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            font-size: 13px;
            background: rgba(255, 255, 255, 0.06);
            padding: 6px 12px;
            border-radius: 999px;
        }

        nav .btn-logout {
            background: #ef4444;
            border: none;
            color: #ffffff;
            padding: 4px 11px;
            border-radius: 999px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: background 0.18s ease;
        }

        nav .btn-logout:hover {
            background: #dc2626;
        }

        /* Container Utama */
        main {
            max-width: 1180px;
            margin: 28px auto;
            background: var(--bg-surface);
            padding: 32px 36px;
            border-radius: 14px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 18px;
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.02em;
            padding-bottom: 12px;
            border-bottom: 2px solid #f1f5f9;
        }

        h2, h3 {
            color: var(--text-main);
            letter-spacing: -0.01em;
        }

        /* Tabel Modern */
        table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            margin-top: 18px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        td a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        td a:hover {
            text-decoration: underline;
        }

        /* Alert */
        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border-left: 4px solid #10b981;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        /* Tombol */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            background: var(--primary);
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.18s ease;
            box-shadow: 0 1px 2px rgba(234, 88, 12, 0.25);
        }

        .btn:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-success {
            background: #059669;
            box-shadow: 0 1px 2px rgba(5, 150, 105, 0.25);
        }

        .btn-success:hover {
            background: #047857;
        }

        .btn-danger {
            background: #ef4444;
            padding: 5px 11px;
            font-size: 12.5px;
            box-shadow: none;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: 5px 11px;
            font-size: 12.5px;
        }

        /* Form & Input */
        form.inline { display: inline; }

        .form-group {
            max-width: 560px;
            background: #f8fafc;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-top: 14px;
        }

        label {
            display: block;
            margin-top: 14px;
            font-weight: 600;
            font-size: 13.5px;
            color: #334155;
        }

        .form-group label:first-of-type {
            margin-top: 0;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="email"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
        }

        .error {
            color: #dc2626;
            font-size: 12.5px;
            font-weight: 500;
            margin-top: 5px;
        }

        /* Badge Status */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-warning { background: #fef3c7; color: #b45309; }
        .badge-success { background: #d1fae5; color: #047857; }
        .badge-info { background: #e0f2fe; color: #0369a1; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }

        /* Kartu Statistik Dashboard */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-top: 22px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--primary);
            border-radius: 12px;
            padding: 20px 22px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .stat-card .value {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-main);
        }

        .stat-card .label {
            margin-top: 4px;
            color: var(--text-muted);
            font-size: 13.5px;
            font-weight: 500;
        }

        /* Pagination */
        .pagination {
            margin-top: 20px;
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination .pagination-current,
        .pagination .pagination-disabled {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13.5px;
            border: 1px solid var(--border-color);
        }

        .pagination a {
            color: var(--text-main);
            background: #ffffff;
            text-decoration: none;
            font-weight: 500;
        }

        .pagination a:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .pagination .pagination-current {
            font-weight: 700;
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        .pagination .pagination-disabled {
            color: #94a3b8;
            background: #f8fafc;
        }

        footer {
            text-align: center;
            padding: 24px;
            color: var(--text-muted);
            font-size: 13px;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main>
        @include('partials.alert')

        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} <strong>MotoCare Pro</strong> &mdash; Sistem Manajemen Servis &amp; Suku Cadang Bengkel Motor
    </footer>
</body>
</html>