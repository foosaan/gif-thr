<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — {{ \App\Models\Setting::get('site_name', 'Photography Portfolio') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0f1117;
            color: #e4e4e7;
            min-height: 100vh;
            display: flex;
        }
        a { color: #a78bfa; text-decoration: none; transition: color 0.2s; }
        a:hover { color: #c4b5fd; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #16181d;
            border-right: 1px solid rgba(255,255,255,0.06);
            padding: 24px 0;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 0 24px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            margin-bottom: 16px;
        }
        .sidebar-brand h2 {
            font-size: 18px;
            font-weight: 700;
            background: linear-gradient(135deg, #a78bfa, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .sidebar-brand small { color: #71717a; font-size: 12px; }
        .sidebar-nav { flex: 1; padding: 0 12px; }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            color: #a1a1aa;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(167, 139, 250, 0.1);
            color: #a78bfa;
        }
        .sidebar-nav a i { width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .sidebar-footer form button {
            background: none;
            border: none;
            color: #71717a;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: inherit;
            transition: color 0.2s;
        }
        .sidebar-footer form button:hover { color: #ef4444; }

        /* Main content */
        .main {
            margin-left: 260px;
            flex: 1;
            padding: 32px;
            min-height: 100vh;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }
        .page-header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #fafafa;
        }

        /* Cards */
        .card {
            background: #16181d;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
        }

        /* Stat cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: #16181d;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #a78bfa, #f59e0b);
        }
        .stat-card .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #fafafa;
        }
        .stat-card .stat-label {
            color: #71717a;
            font-size: 14px;
            margin-top: 4px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
            text-decoration: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            color: #fff;
        }
        .btn-primary:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 4px 20px rgba(167,139,250,0.3); }
        .btn-danger { background: rgba(239,68,68,0.15); color: #ef4444; }
        .btn-danger:hover { background: rgba(239,68,68,0.25); }
        .btn-secondary { background: rgba(255,255,255,0.06); color: #a1a1aa; }
        .btn-secondary:hover { background: rgba(255,255,255,0.1); color: #e4e4e7; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }

        /* Table */
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px 16px; color: #71717a; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid rgba(255,255,255,0.06); }
        td { padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 14px; }
        tr:hover { background: rgba(255,255,255,0.02); }
        .photo-thumb { width: 60px; height: 40px; object-fit: cover; border-radius: 8px; }

        /* Form */
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #a1a1aa;
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: #0f1117;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #e4e4e7;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: #a78bfa;
            box-shadow: 0 0 0 3px rgba(167,139,250,0.1);
        }
        textarea.form-control { min-height: 100px; resize: vertical; }
        select.form-control { appearance: none; cursor: pointer; }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #a78bfa;
        }

        /* Alert */
        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success {
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.2);
            color: #22c55e;
        }
        .alert-danger {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.2);
            color: #ef4444;
        }

        .actions { display: flex; gap: 8px; align-items: center; }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(167,139,250,0.15);
            color: #a78bfa;
        }
        .badge-gold { background: rgba(245,158,11,0.15); color: #f59e0b; }

        /* File input */
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        .file-input-wrapper input[type="file"] {
            width: 100%;
            padding: 12px;
            background: #0f1117;
            border: 2px dashed rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #a1a1aa;
            cursor: pointer;
        }
        .file-input-wrapper input[type="file"]:hover {
            border-color: #a78bfa;
        }

        .img-preview {
            max-width: 200px;
            border-radius: 10px;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2><i class="fas fa-camera-retro"></i> Portfolio</h2>
            <small>Admin Panel</small>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="{{ route('admin.photos.index', ['type' => 'photo']) }}" class="{{ request()->routeIs('admin.photos.*') && request()->query('type', 'photo') == 'photo' ? 'active' : '' }}">
                <i class="fas fa-camera"></i> Foto
            </a>
            <a href="{{ route('admin.photos.index', ['type' => 'video']) }}" class="{{ request()->routeIs('admin.photos.*') && request()->query('type') == 'video' ? 'active' : '' }}">
                <i class="fas fa-video"></i> Video
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-folder"></i> Kategori
            </a>
            <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Pengaturan
            </a>
            <a href="{{ route('portfolio') }}" target="_blank">
                <i class="fas fa-external-link-alt"></i> Lihat Website
            </a>
        </nav>
        <div class="sidebar-footer">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
