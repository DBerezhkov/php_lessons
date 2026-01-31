<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Курс PHP</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Кастомные стили -->
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #8b5cf6;
            --dark-color: #1e293b;
            --light-color: #f8fafc;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .container {
            max-width: 1550px !important;
            overflow-x: hidden;
        }

        .main-header {
            background: linear-gradient(135deg, var(--dark-color) 0%, #334155 100%);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-bottom: 3px solid var(--primary-color);
            overflow: hidden;
        }

        .main-header .header-inner {
            flex-wrap: wrap;
            gap: 8px;
        }

        .main-header h1 {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: bold;
            margin: 0;
            min-width: 0;
            flex: 1 1 auto;
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            margin: 20px 0;
            padding: 15px 20px;
        }

        .navbar-custom .nav-link {
            color: var(--dark-color);
            font-weight: 500;
            padding: 8px 16px;
            margin: 0 5px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            /*font-size: 14px;*/
        }

        .navbar-custom .nav-link:hover {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.3);
        }

        .navbar-custom .nav-link.active {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            box-shadow: 0 2px 6px rgba(99, 102, 241, 0.4);
        }

        .content-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin: 30px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            min-height: 500px;
        }

        .content-card h1, .content-card h2 {
            color: var(--dark-color);
            font-weight: bold;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .content-card h1::after, .content-card h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 2px;
        }

        .footer-custom {
            background: linear-gradient(135deg, var(--dark-color) 0%, #334155 100%);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
            box-shadow: 0 -4px 6px rgba(0, 0, 0, 0.1);
        }

        .footer-custom p {
            margin: 0;
            font-size: 14px;
        }

        .footer-custom .footer-icon {
            font-size: 24px;
            margin: 0 10px;
            color: var(--primary-color);
        }

        /* Анимация для плавного появления */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-card {
            animation: fadeInUp 0.6s ease;
        }

        /* Кастомный скроллбар */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--dark-color);
        }

        /* Адаптивка: гамбургер на экранах до 1200px (планшеты, мобилки) */
        .navbar-custom {
            overflow-x: hidden;
        }

        .nav-links {
            flex-wrap: wrap;
            gap: 4px;
        }

        @media (max-width: 1199px) {
            .navbar-custom .nav-toggle-wrap {
                display: flex !important;
                align-items: center;
                width: 100%;
                margin-bottom: 0;
            }

            .navbar-custom .hamburger-btn {
                display: flex !important;
                align-items: center;
                justify-content: center;
            }

            .navbar-custom .nav-links {
                display: none !important;
                flex-direction: column;
                width: 100%;
                padding-top: 15px;
                border-top: 1px solid rgba(0,0,0,0.1);
                margin-top: 0;
            }

            .navbar-custom .nav-links.show {
                display: flex !important;
            }

            .navbar-custom .nav-link {
                margin: 5px 0;
                padding: 12px 16px;
                width: 100%;
                text-align: left;
            }

            .navbar-custom {
                flex-wrap: wrap;
            }

            .content-card {
                padding: 20px 15px;
                margin: 15px 0;
            }

            .main-header {
                padding: 12px 0 !important;
            }

            .main-header h1 {
                font-size: 1rem !important;
                line-height: 1.3;
                word-break: break-word;
            }

            .main-header .bi-code-slash {
                font-size: 1.5rem !important;
                flex-shrink: 0;
            }

            .main-header .header-inner {
                min-width: 0;
            }

            /* Убираем артефакты градиента на мобилках */
            .main-header h1 {
                background: none;
                -webkit-background-clip: unset;
                -webkit-text-fill-color: #fbbf24;
                background-clip: unset;
            }
        }

        @media (min-width: 1200px) {
            .navbar-custom .nav-toggle-wrap {
                display: none !important;
            }

            .navbar-custom .nav-links {
                width: 100%;
                justify-content: center;
            }
        }

        .nav-toggle-wrap {
            display: none;
        }

        .hamburger-btn {
            display: none;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            border-radius: 8px;
            padding: 10px 14px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .hamburger-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        .hamburger-btn i {
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

    <!-- Шапка сайта -->
    <header class="main-header py-4">
        <div class="container">
            <div class="d-flex align-items-center header-inner">
                <i class="bi bi-code-slash fs-1 text-warning me-2 me-md-3 flex-shrink-0"></i>
                <h1 class="fs-3 mb-0">Курс PHP: с нуля до уровня Middle</h1>
            </div>
        </div>
    </header>

    <!-- Навигация -->
    <div class="container">
        <nav class="navbar-custom d-flex flex-wrap align-items-center">
            <div class="nav-toggle-wrap">
                <button type="button" class="hamburger-btn" id="hamburgerBtn" aria-label="Меню глав">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            <div class="nav-links d-flex justify-content-center flex-wrap" id="navLinks">
                <a href="{{ route('course.introduction') }}" class="nav-link">
                    <i class="bi bi-house-door me-1"></i>Введение
                </a>
                <a href="{{ route('course.start') }}" class="nav-link">
                    <i class="bi bi-file-code me-1"></i>Начало
                </a>
                <a href="{{ route('course.basics') }}" class="nav-link">
                    <i class="bi bi-file-code me-1"></i>Базовый синтаксис
                </a>
                <a href="{{ route('course.variables') }}" class="nav-link">
                    <i class="bi bi-box me-1"></i>Переменные
                </a>
                <a href="{{ route('course.operators') }}" class="nav-link">
                    <i class="bi bi-calculator me-1"></i>Операторы
                </a>
                <a href="{{ route('course.arrays') }}" class="nav-link">
                    <i class="bi bi-list-ul me-1"></i>Массивы
                </a>
                <a href="{{ route('course.control_structures') }}" class="nav-link">
                    <i class="bi bi-diagram-3 me-1"></i>Управляющие структуры
                </a>
                <a href="{{ route('course.functions') }}" class="nav-link">
                    <i class="bi bi-gear me-1"></i>Функции
                </a>
                <a href="{{ route('course.file_handling') }}" class="nav-link">
                    <i class="bi bi-file-earmark-text me-1"></i>Работа с файлами
                </a>
                <a href="{{ route('course.oop') }}" class="nav-link">
                    <i class="bi bi-layers me-1"></i>ООП
                </a>
            </div>
        </nav>
    </div>

    <!-- Основной контент -->
    <main class="container">
        <div class="content-card">
            @yield('content') <!-- Здесь будет контент каждой страницы -->
        </div>
    </main>

    <!-- Подвал -->
    <footer class="footer-custom">
        <div class="container text-center">
            <div class="mb-3">
                <i class="bi bi-code-square footer-icon"></i>
                <i class="bi bi-heart-fill footer-icon text-danger"></i>
                <i class="bi bi-cup-hot footer-icon"></i>
            </div>
            <p>&copy; 2025 Курс PHP. Все права защищены.</p>
            <p class="text-muted small mt-2">Изучайте PHP с удовольствием!</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var hamburgerBtn = document.getElementById('hamburgerBtn');
            var navLinks = document.getElementById('navLinks');
            if (hamburgerBtn && navLinks) {
                hamburgerBtn.addEventListener('click', function() {
                    navLinks.classList.toggle('show');
                    var icon = hamburgerBtn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('bi-list');
                        icon.classList.toggle('bi-x-lg');
                    }
                });
                navLinks.querySelectorAll('.nav-link').forEach(function(link) {
                    link.addEventListener('click', function() {
                        if (window.innerWidth <= 1199) {
                            navLinks.classList.remove('show');
                            var icon = hamburgerBtn.querySelector('i');
                            if (icon) {
                                icon.classList.add('bi-list');
                                icon.classList.remove('bi-x-lg');
                            }
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>
