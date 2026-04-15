<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portofolio - Zahra Thanya Dewi')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #201b19 0%, #816868 100%);
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #201b19, #816868) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .nav-link {
            color: white !important;
            font-weight: 500;
            transition: opacity 0.3s;
        }
        .nav-link:hover {
            opacity: 0.8;
        }
        .nav-link.active {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(36, 25, 25, 0.1);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .progress-bar {
            background: linear-gradient(90deg, #201b19, #816868);
        }
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            font-weight: bold;
            color: white;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #271d1d;
            margin: 10px auto 0;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #201b19, #816868);
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
            color: white;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.3s;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            color: white;
        }
        footer {
            background: #181212;
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
        }
        .contact-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #35302e, #816868);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        .contact-icon i {
            font-size: 24px;
            color: white;
        }
        @media (max-width: 768px) {
            .section-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<!-- NAVIGASI -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="{{ route('home') }}">Zahra Thanya Dewi</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">👥 Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">📖 About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('skills') ? 'active' : '' }}" href="{{ route('skills') }}">💻 Skills</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('experience') ? 'active' : '' }}" href="{{ route('experience') }}">📋 Experience</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('projects') ? 'active' : '' }}" href="{{ route('projects') }}">🚀 Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">📞 Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<!-- KONTEN HALAMAN -->
<main>
    @yield('content')
</main>

<!-- FOOTER -->
<footer>
    <div class="container">
        <p>&copy; 2024 Zahra Thanya Dewi - UAS Praktik PPLG SMKN 4 Tasikmalaya</p>
        <small>Website Portofolio Multi Page</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>