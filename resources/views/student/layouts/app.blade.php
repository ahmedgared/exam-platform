<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>بوابة الطلاب - منصة الاختبارات</title>
    
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: #f0f4f8;
            --text-main: #2d3748;
            --card-bg: #ffffff;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #ec4899;
        }

        [data-theme="dark"] {
            --bg-main: #0f172a;
            --text-main: #f8fafc;
            --card-bg: #1e293b;
            --primary: #6366f1;
            --primary-hover: #818cf8;
            --secondary: #f472b6;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: 'Almarai', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        /* Animated Background Pattern */
        .bg-pattern {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: -1;
            opacity: 0.05;
            background-image: radial-gradient(var(--primary) 2px, transparent 2px);
            background-size: 30px 30px;
        }

        .navbar-student {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        [data-theme="dark"] .navbar-student {
            background: rgba(30, 41, 59, 0.8);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary) !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .theme-toggle {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            width: 40px; height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center; justify-content: center;
            transition: 0.3s;
        }
        .theme-toggle:hover {
            background: var(--primary);
            color: #fff;
        }

        .card-premium {
            background: var(--card-bg);
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        [data-theme="dark"] .card-premium {
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        /* Decorative blobs */
        .card-premium::before {
            content: '';
            position: absolute;
            top: -50px; right: -50px;
            width: 150px; height: 150px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            opacity: 0.1;
            z-index: 0;
        }

        .card-content {
            position: relative;
            z-index: 1;
        }

        /* Inputs and Buttons */
        .form-control, .form-select {
            background: var(--bg-main);
            border: 2px solid transparent;
            color: var(--text-main);
            border-radius: 16px;
            padding: 15px 20px;
            font-size: 1.1rem;
            transition: 0.3s;
        }

        .form-control:focus, .form-select:focus {
            background: var(--card-bg);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            color: var(--text-main);
        }

        .btn-start {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            padding: 15px 30px;
            border-radius: 16px;
            font-size: 1.2rem;
            font-weight: 700;
            width: 100%;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
        }

        .btn-start:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(79, 70, 229, 0.4);
            color: white;
        }

        /* Options for exam */
        .option-label {
            display: block;
            padding: 20px;
            background: var(--bg-main);
            border: 2px solid transparent;
            border-radius: 16px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .option-label:hover {
            border-color: var(--primary);
            background: var(--card-bg);
        }

        input[type="radio"]:checked + .option-label {
            border-color: var(--primary);
            background: rgba(79, 70, 229, 0.05);
            color: var(--primary);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.1);
        }
        
        .timer-box {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 1.5rem;
            display: inline-block;
        }

        /* Mobile Responsiveness */
        @media (max-width: 767.98px) {
            .card-premium { padding: 25px; border-radius: 16px; }
            .navbar-brand { font-size: 1.2rem; }
            .btn-start { padding: 12px 20px; font-size: 1.1rem; }
            .page-title { font-size: 1.5rem; }
            .fs-5 { font-size: 1.1rem !important; }
        }
    </style>
</head>
<body>

<div class="bg-pattern"></div>

<nav class="navbar-student sticky-top mb-5">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="{{ route('student.index') }}">
            <i class="fa-solid fa-rocket"></i> منصة إكزامي
        </a>
        <button class="theme-toggle" id="themeToggle">
            <i class="fa-solid fa-moon"></i>
        </button>
    </div>
</nav>

<div class="container flex-grow-1 d-flex align-items-center justify-content-center">
    @yield('content')
</div>

<footer class="text-center py-4 mt-auto">
    <small class="text-muted fw-bold">إكزامي &copy; {{ date('Y') }} - مستقبلك يبدأ هنا 🌟</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const themeToggle = document.getElementById('themeToggle');
    const currentTheme = localStorage.getItem('studentTheme') || 'light';
    
    if (currentTheme === 'dark') {
        document.body.setAttribute('data-theme', 'dark');
        themeToggle.innerHTML = '<i class="fa-solid fa-sun"></i>';
    }

    themeToggle.addEventListener('click', () => {
        let theme = document.body.getAttribute('data-theme');
        if (theme === 'dark') {
            document.body.removeAttribute('data-theme');
            localStorage.setItem('studentTheme', 'light');
            themeToggle.innerHTML = '<i class="fa-solid fa-moon"></i>';
        } else {
            document.body.setAttribute('data-theme', 'dark');
            localStorage.setItem('studentTheme', 'dark');
            themeToggle.innerHTML = '<i class="fa-solid fa-sun"></i>';
        }
    });
</script>
@stack('scripts')
</body>
</html>
