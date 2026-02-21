<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name','GestioPresence') }} — @yield('title','Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #1a2744;
            --navy-light: #243260;
            --gold: #c9a84c;
            --gold-light: #e8c97a;
            --cream: #f8f5ef;
            --white: #ffffff;
            --gray-100: #f2f0eb;
            --gray-200: #e5e2da;
            --gray-400: #9e9a8e;
            --gray-600: #6b6760;
            --green: #2e7d52;
            --green-light: #e8f5ed;
            --red: #b83232;
            --red-light: #fdeaea;
            --orange: #c06020;
            --orange-light: #fef0e6;
            --shadow-sm: 0 1px 4px rgba(26, 39, 68, 0.08);
            --shadow-md: 0 4px 16px rgba(26, 39, 68, 0.12);
            --radius: 6px;
            --radius-lg: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Source Sans 3', sans-serif;
            background: var(--cream);
            color: var(--navy);
            min-height: 100vh;
            font-size: 15px;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 240px;
            background: var(--navy);
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            color: var(--white);
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(201, 168, 76, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-icon svg {
            width: 18px;
            height: 18px;
            fill: var(--gold);
        }

        .sidebar-brand p {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.35);
            margin-top: 4px;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .sidebar-user {
            padding: 14px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(201, 168, 76, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: var(--gold);
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .sidebar-user-info .name {
            color: var(--white);
            font-size: 13px;
            font-weight: 600;
        }

        .sidebar-user-info .role-badge {
            color: rgba(255, 255, 255, 0.4);
            font-size: 11px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 12px 0;
            overflow-y: auto;
        }

        .nav-section {
            padding: 8px 20px 4px;
            font-size: 10px;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.25);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 20px;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 13.5px;
            transition: all .15s;
            border-left: 3px solid transparent;
        }

        .nav-item svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.06);
            color: var(--white);
        }

        .nav-item.active {
            background: rgba(201, 168, 76, 0.12);
            color: var(--gold);
            border-left-color: var(--gold);
        }

        .sidebar-footer {
            padding: 14px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .btn-logout {
            width: 100%;
            padding: 8px;
            border: 1.5px solid rgba(255, 255, 255, 0.15);
            background: transparent;
            color: rgba(255, 255, 255, 0.5);
            border-radius: var(--radius);
            font-size: 12.5px;
            cursor: pointer;
            font-family: inherit;
            transition: all .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-logout:hover {
            border-color: rgba(255, 255, 255, 0.4);
            color: var(--white);
        }

        /* MAIN */
        .main {
            margin-left: 240px;
            min-height: 100vh;
            padding: 32px 36px;
        }

        .topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .topbar h2 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: var(--navy);
        }

        .topbar p {
            font-size: 13px;
            color: var(--gray-400);
            margin-top: 3px;
        }

        .topbar-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .text-danger {
            color: var(--red);
        }

        .text-navy {
            color: var(--navy);
        }

        /* STATS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
            animation: fadeUp .4s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .stat-card:nth-child(2) {
            animation-delay: .05s
        }

        .stat-card:nth-child(3) {
            animation-delay: .1s
        }

        .stat-card:nth-child(4) {
            animation-delay: .15s
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--accent-bg, rgba(26, 39, 68, 0.04));
            transform: translate(20px, -20px);
        }

        .stat-label {
            font-size: 11.5px;
            font-weight: 500;
            color: var(--gray-400);
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--navy);
            margin: 6px 0 4px;
            line-height: 1;
        }

        .stat-value span {
            font-size: 18px;
        }

        .stat-trend {
            font-size: 12px;
            color: var(--gray-400);
        }

        .stat-trend.up {
            color: var(--green);
        }

        .stat-trend.down {
            color: var(--red);
        }

        /* CARDS */
        .card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            margin-bottom: 20px;
            animation: fadeUp .4s ease both;
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--navy);
        }

        .card-subtitle {
            font-size: 12px;
            color: var(--gray-400);
            margin-top: 2px;
        }

        .card-body {
            padding: 22px;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            text-align: left;
            padding: 10px 16px;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--gray-400);
            background: var(--gray-100);
            border-bottom: 1px solid var(--gray-200);
        }

        tbody tr {
            border-bottom: 1px solid var(--gray-100);
            transition: background .15s;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: var(--gray-100);
        }

        tbody td {
            padding: 11px 16px;
            font-size: 13.5px;
            vertical-align: middle;
        }

        /* BADGES */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
        }

        .badge-present {
            background: var(--green-light);
            color: var(--green);
        }

        .badge-absent {
            background: var(--red-light);
            color: var(--red);
        }

        .badge-justified {
            background: var(--orange-light);
            color: var(--orange);
        }

        .badge-admin {
            background: #e8f0ff;
            color: #2952b3;
        }

        .badge-teacher {
            background: #f0e8ff;
            color: #6b2db3;
        }

        .badge-student {
            background: var(--gray-100);
            color: var(--gray-600);
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: var(--radius);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            font-family: inherit;
            transition: all .2s;
            text-decoration: none;
        }

        .btn svg {
            width: 15px;
            height: 15px;
        }

        .btn-primary {
            background: var(--navy);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--navy-light);
            color: var(--white);
        }

        .btn-outline {
            background: transparent;
            color: var(--navy);
            border: 1.5px solid var(--gray-200);
        }

        .btn-outline:hover {
            border-color: var(--navy);
        }

        .btn-danger {
            background: var(--red-light);
            color: var(--red);
        }

        .btn-danger:hover {
            background: var(--red);
            color: var(--white);
        }

        .btn-sm {
            padding: 5px 11px;
            font-size: 12px;
        }

        /* FORMS */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-field {
            margin-bottom: 16px;
        }

        .form-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 500;
            margin-bottom: 5px;
            color: var(--navy);
        }

        .form-field input,
        .form-field select,
        .form-field textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius);
            font-size: 13.5px;
            font-family: inherit;
            background: var(--white);
            transition: border-color .2s;
        }

        .form-field input:focus,
        .form-field select:focus {
            outline: none;
            border-color: var(--navy);
        }

        .form-field .error {
            font-size: 12px;
            color: var(--red);
            margin-top: 4px;
        }

        /* ALERTS */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            font-size: 13px;
            margin-bottom: 16px;
        }

        .alert-success {
            background: var(--green-light);
            color: var(--green);
            border: 1px solid #b3dfc5;
        }

        .alert-error {
            background: var(--red-light);
            color: var(--red);
            border: 1px solid #f0b8b8;
        }

        /* CHARTS */
        .chart-bar-group {
            margin-bottom: 14px;
        }

        .chart-bar-label {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .chart-bar-track {
            height: 10px;
            background: var(--gray-200);
            border-radius: 5px;
            overflow: hidden;
        }

        .chart-bar-fill {
            height: 100%;
            border-radius: 5px;
            transition: width 1.2s cubic-bezier(.4, 0, .2, 1);
        }

        .bar-green {
            background: var(--green)
        }

        .bar-red {
            background: var(--red)
        }

        .bar-gold {
            background: var(--gold)
        }

        .bar-navy {
            background: var(--navy)
        }

        /* PRESENCE TOGGLE */
        .pres-toggle {
            display: flex;
            gap: 6px;
        }

        .pres-btn {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 500;
            border: 1.5px solid var(--gray-200);
            background: transparent;
            color: var(--gray-600);
            cursor: pointer;
            font-family: inherit;
            transition: all .15s;
        }

        .pres-btn.sel-present {
            border-color: var(--green);
            background: var(--green-light);
            color: var(--green);
        }

        .pres-btn.sel-absent {
            border-color: var(--red);
            background: var(--red-light);
            color: var(--red);
        }

        .pres-btn.sel-justifie {
            border-color: var(--orange);
            background: var(--orange-light);
            color: var(--orange);
        }

        /* MISC */
        .search-input {
            padding: 8px 12px;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius);
            font-size: 13.5px;
            font-family: inherit;
            width: 220px;
            background: var(--white);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--navy);
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .avatar-sm {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--gray-400);
        }

        .empty-state svg {
            width: 40px;
            height: 40px;
            margin: 0 auto 12px;
            display: block;
            opacity: .3;
        }

        .progress-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .progress-bar {
            width: 80px;
            height: 6px;
            background: var(--gray-200);
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 3px;
        }
    </style>
    @stack('styles')
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-name">
                <div class="brand-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 2a8 8 0 110 16A8 8 0 0112 4zm-1 4v5.28l4.47 2.67-.75 1.26L10 14.5V8h2z" />
                    </svg>
                </div>
                GestioPresence
            </div>
            <p>Gestion des présences</p>
        </div>

        <div class="sidebar-user">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</div>
            <div class="sidebar-user-info">
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role-badge">
                    @if(auth()->user()->role==='admin') Administrateur
                    @elseif(auth()->user()->role==='enseignant') Enseignant
                    @else Étudiant
                    @endif
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            @if(auth()->user()->role === 'admin')
            <div class="nav-section">Vue générale</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 3h8v8H3zm0 10h8v8H3zm10-10h8v8h-8zm0 10h8v8h-8z" />
                </svg>
                Tableau de bord
            </a>
            <div class="nav-section">Gestion</div>
            <a href="{{ route('classes.index') }}" class="nav-item {{ request()->routeIs('classes.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z" />
                </svg>
                Classes
            </a>
            <a href="{{ route('matieres.index') }}" class="nav-item {{ request()->routeIs('matieres.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z" />
                </svg>
                Matières
            </a>
            <a href="{{ route('etudiants.index') }}" class="nav-item {{ request()->routeIs('etudiants.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                </svg>
                Étudiants
            </a>
            <a href="{{ route('enseignants.index') }}" class="nav-item {{ request()->routeIs('enseignants.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20 17a2 2 0 002-2V4a2 2 0 00-2-2H9.46c.35.61.54 1.3.54 2h10v11h-9v2h9zM15 7H4a2 2 0 00-2 2v13l4-4h9a2 2 0 002-2V9a2 2 0 00-2-2z" />
                </svg>
                Enseignants
            </a>
            <a href="{{ route('users.create') }}" class="nav-item {{ request()->routeIs('users.create') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6z" />
                </svg>
                Ajouter utilisateur
            </a>

            @elseif(auth()->user()->role === 'enseignant')
            <div class="nav-section">Vue générale</div>
            <a href="{{ route('enseignant.dashboard') }}" class="nav-item {{ request()->routeIs('enseignant.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 3h8v8H3zm0 10h8v8H3zm10-10h8v8h-8zm0 10h8v8h-8z" />
                </svg>
                Tableau de bord
            </a>
            <div class="nav-section">Mes cours</div>
            <a href="{{ route('mes.matieres') }}" class="nav-item {{ request()->routeIs('mes.matieres') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z" />
                </svg>
                Mes matières
            </a>

            @else
            <div class="nav-section">Mon espace</div>
            <a href="{{ route('etudiant.dashboard') }}" class="nav-item {{ request()->routeIs('etudiant.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 3h8v8H3zm0 10h8v8H3zm10-10h8v8h-8zm0 10h8v8h-8z" />
                </svg>
                Tableau de bord
            </a>
            <a href="{{ route('presences.moi') }}" class="nav-item {{ request()->routeIs('presences.moi') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z" />
                </svg>
                Mes présences
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
                    </svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.querySelectorAll('.chart-bar-fill[data-width]').forEach(el => {
                    el.style.width = el.dataset.width + '%';
                });
            }, 200);
        });

        function filterTable(input, tableId) {
            const val = input.value.toLowerCase();
            document.querySelectorAll('#' + tableId + ' tbody tr').forEach(tr => {
                tr.style.display = tr.textContent.toLowerCase().includes(val) ? '' : 'none';
            });
        }

        function setPres(uid, statut, btn) {
            const container = document.getElementById('pres-' + uid);
            container.querySelectorAll('.pres-btn').forEach(b => b.className = 'pres-btn');
            btn.classList.add('sel-' + statut);
            document.getElementById('statut-' + uid).value = statut;
        }
    </script>
    @stack('scripts')
</body>

</html>