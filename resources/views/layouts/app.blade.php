<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مطعم الزيتونة')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <style>
        body { background: #f7f8f3; }
        .navbar, footer { background: #3f4d2a; color: #fff; }
        .nav-link { color: #dfe5d0; }
        .nav-link:hover, .nav-link.active { color: #fff; }
        .nav-link.active { border-bottom: 3px solid #c7372f; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark navbar-expand">
        <div class="container flex-wrap">
            <a class="navbar-brand" href="{{ route('home') }}">مطعم الزيتونة</a>
            <div class="navbar-nav flex-wrap">
                @foreach (['home' => 'الرئيسية', 'meals.index' => 'قائمة الطعام', 'about' => 'من نحن', 'contact' => 'تواصل معنا', 'hours' => 'أوقات العمل'] as $route => $label)
                    <a href="{{ route($route) }}" @class(['nav-link', 'active' => request()->routeIs($route === 'meals.index' ? 'meals.*' : $route)])>{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="text-center py-3">&copy; {{ date('Y') }} مطعم الزيتونة</footer>
</body>
</html>
