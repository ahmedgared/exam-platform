<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المدرس - منصة الاختبارات</title>
    
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-body: #f4f7fe;
            --bg-sidebar: linear-gradient(180deg, #111c43 0%, #20316d 100%);
            --text-sidebar: #fff;
            --bg-card: #ffffff;
            --text-main: #2b3674;
            --text-muted: #a3aed1;
            --primary-color: #4318FF;
            --hover-bg: rgba(255, 255, 255, 0.1);
        }

        [data-theme="dark"] {
            --bg-body: #0b1437;
            --bg-sidebar: linear-gradient(180deg, #111c43 0%, #1a2550 100%);
            --text-sidebar: #fff;
            --bg-card: #111c43;
            --text-main: #ffffff;
            --text-muted: #a3aed1;
            --primary-color: #7551FF;
            --hover-bg: rgba(255, 255, 255, 0.05);
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Cairo', sans-serif;
            transition: all 0.3s ease;
            overflow-x: hidden;
        }

        .sidebar {
            min-height: 100vh;
            background: var(--bg-sidebar);
            color: var(--text-sidebar);
            box-shadow: 4px 0 20px rgba(0,0,0,0.05);
            border-radius: 0 0 0 20px;
        }

        .sidebar .brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 1px;
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .sidebar .nav-link {
            color: var(--text-sidebar);
            opacity: 0.7;
            border-radius: 12px;
            margin: 5px 15px;
            padding: 12px 20px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            font-weight: 600;
        }

        .sidebar .nav-link i {
            width: 25px;
            font-size: 1.2rem;
            margin-left: 10px;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            opacity: 1;
            background: var(--hover-bg);
            transform: translateX(-5px);
        }

        .card {
            background-color: var(--bg-card);
            border: none;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }

        [data-theme="dark"] .card {
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .navbar-custom {
            background: transparent;
            padding: 20px 0;
            margin-bottom: 30px;
        }

        .page-title {
            font-weight: 700;
            font-size: 2rem;
            color: var(--text-main);
        }

        .theme-btn {
            background: var(--bg-card);
            color: var(--text-main);
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .theme-btn:hover {
            transform: scale(1.1);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: #fff;
        }

        /* Glassmorphism helpers */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
        }
        [data-theme="dark"] .glass {
            background: rgba(17, 28, 67, 0.7);
        }

        /* Table improvements */
        .table {
            color: var(--text-main);
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        .table thead th {
            border: none;
            color: var(--text-muted);
            font-weight: 600;
            padding: 10px 15px;
        }
        .table tbody tr {
            background: var(--bg-card);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            border-radius: 12px;
            transition: all 0.2s;
        }
        .table tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .table tbody td {
            border: none;
            padding: 15px;
            vertical-align: middle;
        }
        .table tbody td:last-child { border-radius: 12px 0 0 12px; }

        /* Mobile Responsiveness */
        @media (max-width: 767.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                right: -100%;
                width: 260px;
                z-index: 1050;
                transition: right 0.3s ease-in-out;
                height: 100vh;
                overflow-y: auto;
                border-radius: 0;
            }
            .sidebar.mobile-open {
                right: 0;
            }
            .sidebar-overlay {
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
                display: none;
            }
            .sidebar-overlay.mobile-open {
                display: block;
            }
            .page-title {
                font-size: 1.4rem;
            }
            .navbar-custom {
                padding: 10px 0;
            }
            .table-responsive {
                border: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar" id="sidebarMenu">
            <div class="position-sticky">
                <div class="brand">
                    <i class="fa-solid fa-graduation-cap text-warning"></i> إكـزامـي
                    <button class="btn text-white d-md-none float-end" id="closeSidebar"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fa-solid fa-chart-pie"></i> نظرة عامة
                        </a>
                    </li>
                    <li class="nav-item mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}" href="{{ route('admin.exams.index') }}">
                            <i class="fa-solid fa-file-signature"></i> إدارة الاختبارات
                        </a>
                    </li>
                    <li class="nav-item mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}" href="{{ route('admin.students.index') }}">
                            <i class="fa-solid fa-users"></i> إدارة الطلاب
                        </a>
                    </li>
                    <li class="nav-item mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}" href="{{ route('admin.admins.index') }}">
                            <i class="fa-solid fa-shield-halved"></i> إدارة المديرين
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-5 py-3 px-3">
            <!-- Navbar -->
            <header class="navbar-custom d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-light d-md-none rounded-3" id="openSidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h2 class="page-title m-0">@yield('header', 'لوحة التحكم')</h2>
                        <p class="text-muted m-0 d-none d-md-block">أهلاً بك مجدداً، أستاذ {{ view()->shared('currentAdmin')->name ?? 'مدير النظام' }}</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <button class="theme-btn" id="themeToggle">
                        <i class="fa-solid fa-moon"></i>
                    </button>
                    <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn-logout px-2 px-md-4">
                            <i class="fa-solid fa-power-off"></i> <span class="d-none d-md-inline">خروج</span>
                        </button>
                    </form>
                </div>
            </header>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                </div>
            @endif

            @yield('content')
            
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Sidebar Mobile Toggle
    const sidebar = document.getElementById('sidebarMenu');
    const overlay = document.getElementById('sidebarOverlay');
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');

    function toggleSidebar() {
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('mobile-open');
    }

    if(openBtn) openBtn.addEventListener('click', toggleSidebar);
    if(closeBtn) closeBtn.addEventListener('click', toggleSidebar);
    if(overlay) overlay.addEventListener('click', toggleSidebar);
    const themeToggle = document.getElementById('themeToggle');
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    if (currentTheme === 'dark') {
        document.body.setAttribute('data-theme', 'dark');
        themeToggle.innerHTML = '<i class="fa-solid fa-sun text-warning"></i>';
    }

    themeToggle.addEventListener('click', () => {
        let theme = document.body.getAttribute('data-theme');
        if (theme === 'dark') {
            document.body.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');
            themeToggle.innerHTML = '<i class="fa-solid fa-moon"></i>';
        } else {
            document.body.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            themeToggle.innerHTML = '<i class="fa-solid fa-sun text-warning"></i>';
        }
    });
</script>
@stack('scripts')
</body>
</html>
