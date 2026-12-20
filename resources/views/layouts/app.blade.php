<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'أطلب - Otlob | أشهى الوجبات')</title>
    <!-- Bootstrap 5 RTL CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-brand { font-weight: bold; color: #ff5722 !important; }
        .nav-link.active { font-weight: bold; color: #ff5722 !important; border-bottom: 2px solid #ff5722; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- شريط التنقل -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fs-4" href="{{ route('home') }}">🍔 أطلب Otlob</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')])>الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('products.index') }}" @class(['nav-link', 'active' => request()->routeIs('products.*')])>قائمة الوجبات</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" @class(['nav-link', 'active' => request()->routeIs('about')])>من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')])>تواصل معنا</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('faq') }}" @class(['nav-link', 'active' => request()->routeIs('faq')])>الأسئلة الشائعة</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- منطقة المحتوى -->
    <main class="container flex-grow-1 mb-5">
        @yield('content')
    </main>

    <!-- التذييل -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <p class="mb-0">جميع الحقوق محفوظة &copy; {{ date('Y') }} - موقع <strong>أطلب (Otlob)</strong></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>