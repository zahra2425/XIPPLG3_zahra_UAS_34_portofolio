<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Zahra Thanya Dewi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            background: linear-gradient(135deg, #35302e 0%, #35302e 100%);
        }
        
        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #000000, #353336) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .navbar-scrolled {
            background: #000000 !important;
        }
        .nav-link {
            color: white !important;
            font-weight: 500;
            transition: opacity 0.3s;
        }
        .nav-link:hover {
            opacity: 0.8;
        }
        
        /* HERO SECTION */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: white;
        }
        .profile-img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 4px solid white;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }
        .profile-img:hover {
            transform: scale(1.05);
        }
        
        /* SHORT BIO CARD */
        .short-bio-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px 30px;
            margin-top: 25px;
            border: 1px solid rgba(255,255,255,0.2);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .short-bio-card p {
            margin-bottom: 0;
            font-size: 1rem;
            line-height: 1.6;
        }
        .short-bio-card i {
            margin-right: 8px;
            opacity: 0.8;
        }
        
        /* CARD */
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        
        /* PROGRESS BAR */
        .progress-bar {
            background: linear-gradient(90deg, #3a322d, #3a322d);
            border-radius: 10px;
        }
        .progress {
            border-radius: 10px;
            height: 10px;
        }
        
        /* SECTION */
        .section {
            padding: 80px 0;
        }
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            font-weight: bold;
            color: white;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #ffffff;
            margin: 10px auto 0;
            border-radius: 3px;
        }
        
        /* BG LIGHT */
        .bg-light-custom {
            background: #f8f9fa;
        }
        .bg-light-custom .section-title {
            color: #2d3436;
        }
        .bg-light-custom .section-title::after {
            background: #3a322d;
        }
        
        /* CONTACT ICON */
        .contact-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #3a322d, #3a322d);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            transition: transform 0.3s;
        }
        .contact-icon i {
            font-size: 24px;
            color: white;
        }
        .contact-card:hover .contact-icon {
            transform: scale(1.1);
        }
        
        /* BUTTON */
        .btn-light {
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: 500;
        }
        
        /* NAVIGASI BADGE AKTIF */
        .nav-link.active-nav {
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
        }
        
        /* FOOTER */
        footer {
            background: #3a322d;
            color: white;
            padding: 30px 0;
            text-align: center;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .section {
                padding: 50px 0;
            }
            .hero-section {
                min-height: 80vh;
            }
            .profile-img {
                width: 140px;
                height: 140px;
            }
            h1 {
                font-size: 28px;
            }
            .short-bio-card {
                margin: 20px 15px 0;
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>

<!-- ==================== NAVIGASI BAR ==================== -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="#">Zahra Thanya Dewi</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">🏠 Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">📖 About</a></li>
                <li class="nav-item"><a class="nav-link" href="#skills">💻 Skills</a></li>
                <li class="nav-item"><a class="nav-link" href="#experience">📋 Experiences</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects">🚀 Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">📞 Contacts</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ==================== HOME + SHORT BIO ==================== -->
<section id="home" class="hero-section">
    <div class="container text-center">
        <img src="https://ui-avatars.com/api/?name=Zahra&background=ffffff&color=667eea&size=180&bold=true" 
             class="profile-img" alt="Profile">
        <h1 class="display-4 fw-bold">{{ $user->name }}</h1>
        
        <!-- SHORT BIO - Ditambahkan sesuai permintaan -->
        <div class="short-bio-card">
            <p>
                <i class="fas fa-quote-left"></i> 
                {{ $user->short_bio ?? 'Mahasiswa Informatika yang antusias dalam pengembangan web dan teknologi kreatif. Berpengalaman dalam Laravel, Bootstrap, dan desain UI/UX. Selalu bersemangat belajar hal baru dan berkontribusi dalam proyek open-source.' }}
                <i class="fas fa-quote-right"></i>
            </p>
        </div>
        
        <a href="#contact" class="btn btn-light btn-lg px-4 mt-4">
            <i class="fas fa-envelope me-2"></i>Hubungi Saya
        </a>
    </div>
</section>

<!-- ==================== TENTANG / ABOUT ==================== -->
<section id="about" class="bg-light-custom section">
    <div class="container">
        <h2 class="section-title">Tentang Saya</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-5">
                        <p class="lead">{{ $user->about->description ?? 'Saya adalah pengembang web yang berdedikasi dengan pengalaman membangun aplikasi web responsif dan dinamis. Memiliki ketertarikan besar pada teknologi backend dan frontend modern.' }}</p>
                        <hr class="my-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt text-primary fa-2x me-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-muted">Lokasi</h6>
                                        <p class="mb-0 fw-bold">{{ $user->about->location ?? 'Tasikmalaya, Indonesia' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar-alt text-primary fa-2x me-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-muted">Tanggal Lahir</h6>
                                        <p class="mb-0 fw-bold">
                                            @if(isset($user->about->date_of_birth))
                                                {{ date('d F Y', strtotime($user->about->date_of_birth)) }}
                                            @else
                                                1 Januari 2005
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== SKILL / KEAHLIAN ==================== -->
<section id="skills" class="section">
    <div class="container">
        <h2 class="section-title">Keahlian</h2>
        <div class="row">
            @forelse($user->skills ?? [] as $skill)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0">{{ $skill->skill_name }}</h5>
                            <span class="badge bg-primary rounded-pill">{{ $skill->proficiency_level }}%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar" style="width: {{ $skill->proficiency_level }}%"></div>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-tag me-1"></i> {{ $skill->category ?? 'Umum' }}
                        </small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-white">
                <p>Belum ada data skill. Silakan tambahkan melalui dashboard.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ==================== PENGALAMAN / EXPERIENCE ==================== -->
<section id="experience" class="bg-light-custom section">
    <div class="container">
        <h2 class="section-title">Pengalaman</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @forelse($user->experiences ?? [] as $exp)
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <h4 class="mb-1">{{ $exp->position_title }}</h4>
                                <h6 class="text-primary">{{ $exp->organization_name }}</h6>
                            </div>
                            <span class="badge bg-info">
                                <i class="far fa-calendar-alt me-1"></i>
                                {{ date('M Y', strtotime($exp->start_date)) }} - 
                                {{ $exp->is_current ? 'Sekarang' : date('M Y', strtotime($exp->end_date)) }}
                                @if($exp->is_current)
                                <span class="badge bg-success ms-1">Aktif</span>
                                @endif
                            </span>
                        </div>
                        <p class="mt-3 mb-0">{{ $exp->description }}</p>
                    </div>
                </div>
                @empty
                <div class="card">
                    <div class="card-body text-center">
                        <p>Belum ada data pengalaman. Silakan tambahkan melalui dashboard.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- ==================== PROYEK / PROJECTS ==================== -->
<section id="projects" class="section">
    <div class="container">
        <h2 class="section-title">Proyek</h2>
        <div class="row">
            @forelse($user->projects ?? [] as $project)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $project->project_title }}</h5>
                        <div class="mb-3">
                            <span class="badge bg-primary me-1">{{ $project->project_type ?? 'Proyek' }}</span>
                            <span class="badge bg-info">{{ $project->role ?? 'Developer' }}</span>
                        </div>
                        <p class="card-text text-muted">{{ $project->description }}</p>
                        <div class="mb-3">
                            @php
                                $technologies = is_array($project->technologies) ? $project->technologies : explode(',', $project->technologies ?? '');
                            @endphp
                            @foreach($technologies as $tech)
                            <span class="badge bg-secondary me-1 mb-1">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                        @if(!empty($project->github_url))
                        <a href="{{ $project->github_url }}" class="btn btn-sm btn-dark" target="_blank">
                            <i class="fab fa-github me-1"></i> GitHub
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-white">
                <p>Belum ada data proyek. Silakan tambahkan melalui dashboard.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ==================== KONTAK / CONTACT ==================== -->
<section id="contact" class="bg-light-custom section">
    <div class="container">
        <h2 class="section-title">Kontak Saya</h2>
        <div class="row justify-content-center">
            @forelse($publicContacts ?? [] as $contact)
            <div class="col-md-3 col-6 mb-4">
                <div class="card contact-card text-center h-100">
                    <div class="card-body">
                        <div class="contact-icon mx-auto">
                            <i class="fas 
                                @if($contact->contact_type == 'email') fa-envelope
                                @elseif($contact->contact_type == 'phone' || $contact->contact_type == 'whatsapp') fa-phone-alt
                                @elseif($contact->contact_type == 'instagram') fa-instagram
                                @elseif($contact->contact_type == 'github') fa-github
                                @elseif($contact->contact_type == 'linkedin') fa-linkedin
                                @else fa-link
                                @endif
                            "></i>
                        </div>
                        <h5 class="text-uppercase">{{ $contact->contact_type }}</h5>
                        <p class="mb-0 small">{{ $contact->contact_value }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Data kontak belum tersedia.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer>
    <div class="container">
        <p>&copy; 2025 Zahra Thanya Dewi - Portofolio Berbasis Laravel</p>
        <small>Dibangun dengan <i class="fas fa-heart text-danger"></i> untuk展示 kemampuan terbaik</small>
    </div>
</footer>

<!-- ==================== SCRIPTS ==================== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ==================== SMOOTH SCROLL & NAVIGASI AKTIF ====================
    // Smooth scroll untuk semua link dengan href="#"
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href !== '#' && href.startsWith('#')) {
                e.preventDefault();
                const targetId = href.substring(1);
                const target = document.getElementById(targetId);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Tutup navbar mobile setelah klik
                    const navbarCollapse = document.querySelector('.navbar-collapse');
                    if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                        navbarCollapse.classList.remove('show');
                    }
                }
            }
        });
    });
    
    // ==================== NAVBAR SCROLL EFFECT ====================
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.background = '#000000 !important';
            navbar.style.boxShadow = '0 2px 15px rgba(0,0,0,0.3)';
        } else {
            navbar.style.background = 'linear-gradient(135deg, #000000, #353336) !important';
        }
        
        // Aktifkan navigasi berdasarkan scroll position
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 100;
            const sectionHeight = section.clientHeight;
            if (pageYOffset >= sectionTop && pageYOffset < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active-nav');
            const href = link.getAttribute('href');
            if (href && href.substring(1) === current) {
                link.classList.add('active-nav');
            }
        });
    });
    
    // ==================== ANIMASI PROGRESS BAR ====================
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBars = entry.target.querySelectorAll('.progress-bar');
                progressBars.forEach(bar => {
                    const width = bar.style.width;
                    bar.style.width = '0%';
                    setTimeout(() => {
                        bar.style.width = width;
                    }, 100);
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });
    
    const skillsSection = document.querySelector('#skills');
    if (skillsSection) {
        observer.observe(skillsSection);
    }
    
    // Inisialisasi progress bar yang terlihat saat load
    setTimeout(() => {
        const visibleProgressBars = document.querySelectorAll('#skills .progress-bar');
        visibleProgressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.width = width;
            }, 200);
        });
    }, 500);
</script>
</body>
</html>