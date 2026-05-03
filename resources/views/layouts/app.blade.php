<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare — Hospital System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #f0f4ff;
            --surface:  #ffffff;
            --surface2: #eef2ff;
            --border:   #e0e7ff;
            --border2:  #c7d2fe;
            --text:     #1e1b4b;
            --muted:    #6b7280;
            --muted2:   #4b5563;
            --accent:   #4f46e5;
            --accent2:  #4338ca;
            --sky:      #0ea5e9;
            --green:    #059669;
            --amber:    #d97706;
            --red:      #dc2626;
            --rose:     #e11d48;
            --purple:   #7c3aed;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        .layout { display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            width: 248px;
            background: var(--text);
            position: fixed; top: 0; left: 0; bottom: 0;
            display: flex; flex-direction: column;
            padding: 0; z-index: 100; overflow-y: auto;
        }

        .sidebar-top {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .logo {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; margin-bottom: 16px;
        }

        .logo-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--sky), var(--accent));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }

        .logo-text {
            font-family: 'Instrument Serif', serif;
            font-size: 20px; color: #fff; letter-spacing: -0.3px;
        }

        .logo-text span { color: var(--sky); }

        /* User card in sidebar */
        .user-card {
            background: rgba(255,255,255,0.07);
            border-radius: 10px; padding: 10px 12px;
            display: flex; align-items: center; gap: 10px;
        }

        .user-card-av {
            width: 36px; height: 36px; border-radius: 50%;
            object-fit: cover; border: 2px solid rgba(255,255,255,0.2);
        }

        .user-card-name {
            font-size: 13px; font-weight: 600; color: #fff;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .role-chip {
            display: inline-block; font-size: 10px; font-weight: 600;
            padding: 1px 7px; border-radius: 20px; margin-top: 2px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        .chip-admin   { background: rgba(220,38,38,0.25);  color: #fca5a5; }
        .chip-doctor  { background: rgba(14,165,233,0.25); color: #7dd3fc; }
        .chip-patient { background: rgba(5,150,105,0.25);  color: #6ee7b7; }

        /* Nav */
        .nav-section {
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1px; color: rgba(255,255,255,0.3);
            padding: 14px 20px 4px;
        }

        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 20px; color: rgba(255,255,255,0.55);
            text-decoration: none; font-size: 13px; font-weight: 500;
            transition: all 0.15s; border-left: 2px solid transparent;
        }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,0.06); }
        .nav-link.active {
            color: #fff; background: rgba(79,70,229,0.3);
            border-left-color: var(--sky); font-weight: 600;
        }
        .nav-icon { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-footer {
            margin-top: auto; padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .logout-form button {
            width: 100%; display: flex; align-items: center; gap: 8px;
            padding: 9px 14px; background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px; color: rgba(255,255,255,0.6);
            font-size: 13px; font-weight: 500; font-family: inherit;
            cursor: pointer; transition: all 0.15s;
        }
        .logout-form button:hover { background: rgba(220,38,38,0.2); border-color: rgba(220,38,38,0.4); color: #fca5a5; }

        /* ── Main ── */
        .main { margin-left: 248px; flex: 1; padding: 28px 32px; }

        /* Page header */
        .page-hd {
            display: flex; justify-content: space-between; align-items: flex-start;
            margin-bottom: 24px;
        }
        .page-hd h1 {
            font-family: 'Instrument Serif', serif;
            font-size: 26px; font-weight: 400; color: var(--text);
        }
        .page-hd p { font-size: 13px; color: var(--muted); margin-top: 3px; }

        /* Stats */
        .stats-grid { display: grid; gap: 16px; margin-bottom: 24px; }
        .stats-3 { grid-template-columns: repeat(3,1fr); }
        .stats-4 { grid-template-columns: repeat(4,1fr); }

        .stat {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 12px; padding: 18px 20px;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .stat:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(79,70,229,0.1); }
        .stat-icon { font-size: 22px; margin-bottom: 10px; }
        .stat-lbl { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; color: var(--muted); }
        .stat-val { font-family: 'Instrument Serif', serif; font-size: 30px; margin-top: 4px; line-height: 1; }

        /* Card */
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
        .card-hd { padding: 14px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-hd h3 { font-size: 14px; font-weight: 600; }
        .card-body { padding: 20px; }

        /* Table */
        .tbl-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--muted); padding: 9px 14px; background: var(--surface2); border-bottom: 1px solid var(--border); }
        tbody tr { border-bottom: 1px solid var(--border); transition: background 0.1s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--surface2); }
        tbody td { padding: 11px 14px; vertical-align: middle; }

        /* User cell */
        .u-cell { display: flex; align-items: center; gap: 10px; }
        .u-av { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border); }
        .u-name { font-weight: 500; font-size: 13px; }
        .u-sub { font-size: 11px; color: var(--muted); }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: 8px;
            font-size: 13px; font-weight: 500; font-family: inherit;
            border: none; cursor: pointer; text-decoration: none;
            transition: all 0.15s; white-space: nowrap;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent2); color: #fff; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79,70,229,0.3); }
        .btn-sky { background: var(--sky); color: #fff; }
        .btn-sky:hover { background: #0284c7; color: #fff; }
        .btn-outline { background: transparent; color: var(--muted2); border: 1.5px solid var(--border2); }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }
        .btn-ghost { background: var(--surface2); color: var(--muted2); border: 1px solid var(--border); }
        .btn-ghost:hover { color: var(--text); }
        .btn-green { background: rgba(5,150,105,0.1); color: var(--green); border: 1px solid rgba(5,150,105,0.25); }
        .btn-green:hover { background: rgba(5,150,105,0.18); }
        .btn-amber { background: rgba(217,119,6,0.1); color: var(--amber); border: 1px solid rgba(217,119,6,0.25); }
        .btn-amber:hover { background: rgba(217,119,6,0.18); }
        .btn-danger { background: rgba(220,38,38,0.08); color: var(--red); border: 1px solid rgba(220,38,38,0.2); }
        .btn-danger:hover { background: rgba(220,38,38,0.15); }
        .btn-sm { padding: 5px 12px; font-size: 12px; border-radius: 7px; }
        .btn-xs { padding: 3px 9px; font-size: 11px; border-radius: 6px; }

        /* Badges */
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-pending   { background: rgba(217,119,6,0.1);  color: var(--amber); }
        .badge-confirmed { background: rgba(14,165,233,0.1); color: var(--sky);   }
        .badge-completed { background: rgba(5,150,105,0.1);  color: var(--green); }
        .badge-cancelled { background: rgba(220,38,38,0.1);  color: var(--red);   }
        .dot { width: 6px; height: 6px; border-radius: 50%; display: inline-block; background: currentColor; }

        /* Alerts */
        .alert-success { background: rgba(5,150,105,0.08); border: 1px solid rgba(5,150,105,0.25); color: var(--green); border-radius: 10px; padding: 12px 16px; margin-bottom: 18px; font-size: 13px; display: flex; justify-content: space-between; }
        .alert-error { background: rgba(220,38,38,0.08); border: 1px solid rgba(220,38,38,0.25); color: var(--red); border-radius: 10px; padding: 12px 16px; margin-bottom: 18px; font-size: 13px; }
        .alert-errors { background: rgba(220,38,38,0.06); border: 1px solid rgba(220,38,38,0.2); border-radius: 10px; padding: 14px 16px; margin-bottom: 20px; }
        .alert-errors p { color: var(--red); font-size: 13px; margin: 2px 0; }
        .close-btn { background: none; border: none; cursor: pointer; font-size: 18px; opacity: 0.6; }

        /* Filters */
        .filter-bar { display: flex; gap: 8px; margin-bottom: 18px; flex-wrap: wrap; }
        .fi { height: 36px; background: var(--surface); border: 1.5px solid var(--border); border-radius: 8px; padding: 0 12px; font-size: 13px; color: var(--text); font-family: inherit; outline: none; transition: border 0.15s; }
        .fi-lg { flex: 1; min-width: 180px; }
        .fi::placeholder { color: var(--muted); }
        .fi:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,70,229,0.1); }

        /* Form */
        .form-wrap { max-width: 680px; }
        .fg-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .field { margin-bottom: 16px; }
        .field > label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--muted2); margin-bottom: 6px; }
        .field input, .field select, .field textarea { width: 100%; background: var(--surface2); border: 1.5px solid var(--border); border-radius: 8px; padding: 9px 12px; font-size: 14px; color: var(--text); font-family: inherit; outline: none; transition: all 0.15s; }
        .field input::placeholder, .field textarea::placeholder { color: var(--muted); }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,70,229,0.1); background: var(--surface); }
        .field input.err, .field select.err { border-color: var(--red); }
        .field textarea { min-height: 90px; resize: vertical; }
        .field-error { color: var(--red); font-size: 12px; margin-top: 4px; }
        .req { color: var(--rose); }
        .sep { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: var(--muted); display: flex; align-items: center; gap: 10px; margin: 4px 0 16px; }
        .sep::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        /* Pagination */
        .pg-wrap { display: flex; justify-content: space-between; align-items: center; margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border); }
        .pg-info { font-size: 12px; color: var(--muted); }
        .pg-links { display: flex; gap: 4px; }
        .pg-btn { min-width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border: 1.5px solid var(--border); border-radius: 7px; font-size: 13px; font-weight: 500; color: var(--muted2); text-decoration: none; transition: all 0.15s; }
        .pg-btn:hover { border-color: var(--accent); color: var(--accent); }
        .pg-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }
        .pg-btn.disabled { opacity: 0.35; pointer-events: none; }

        /* Grid layout */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; }

        /* Empty state */
        .empty { text-align: center; padding: 48px 20px; color: var(--muted); }
        .empty-icon { font-size: 42px; margin-bottom: 12px; opacity: 0.35; }
        .empty h3 { font-size: 15px; color: var(--muted2); margin-bottom: 4px; }

        /* Role select */
        .role-sel { background: var(--surface2); border: 1px solid var(--border); border-radius: 6px; padding: 4px 8px; font-size: 12px; color: var(--text); outline: none; }
    </style>
</head>
<body>
<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-top">
            <a href="{{ route('dashboard') }}" class="logo">
                <div class="logo-icon">🏥</div>
                <span class="logo-text">Medi<span>Care</span></span>
            </a>

            @auth
            <div class="user-card">
                <img src="{{ auth()->user()->avatarUrl() }}" class="user-card-av" alt="">
                <div style="min-width:0">
                    <div class="user-card-name">{{ auth()->user()->name }}</div>
                    <span class="role-chip chip-{{ auth()->user()->role }}">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </div>
            @endauth
        </div>

        @auth
        <nav style="flex:1; padding-top:8px;">
            <div class="nav-section">General</div>

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active':'' }}">
                <span class="nav-icon">🏠</span> Dashboard
            </a>

            <a href="{{ route('appointments.index') }}"
               class="nav-link {{ request()->routeIs('appointments.*') ? 'active':'' }}">
                <span class="nav-icon">📅</span> Appointments
            </a>

            <a href="{{ route('records.index') }}"
               class="nav-link {{ request()->routeIs('records.*') ? 'active':'' }}">
                <span class="nav-icon">📋</span> Medical Records
            </a>

            {{-- Patient: book appointment --}}
            @if(auth()->user()->isPatient())
            <div class="nav-section">Patient</div>
            <a href="{{ route('appointments.create') }}"
               class="nav-link {{ request()->routeIs('appointments.create') ? 'active':'' }}">
                <span class="nav-icon">➕</span> Book Appointment
            </a>
            @endif

            {{-- Doctor: add record --}}
            @if(auth()->user()->isDoctorOrAdmin())
            <div class="nav-section">Doctor</div>
            <a href="{{ route('records.create') }}"
               class="nav-link {{ request()->routeIs('records.create') ? 'active':'' }}">
                <span class="nav-icon">📝</span> New Record
            </a>
            @endif

            {{-- Admin only --}}
            @if(auth()->user()->isAdmin())
            <div class="nav-section">Admin</div>
            <a href="{{ route('admin.users') }}"
               class="nav-link {{ request()->routeIs('admin.*') ? 'active':'' }}">
                <span class="nav-icon">👥</span> Manage Users
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit">🚪 Sign Out</button>
            </form>
        </div>
        @endauth
    </aside>

    <!-- Main -->
    <main class="main">
        @if(session('success'))
        <div class="alert-success">
            <span>✓ {{ session('success') }}</span>
            <button class="close-btn" onclick="this.parentElement.remove()">&times;</button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert-error">⚠ {{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>