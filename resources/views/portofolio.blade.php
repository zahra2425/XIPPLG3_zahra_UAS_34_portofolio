<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Zahra Thanya Dewi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #fef9f0 0%, #fae6cf 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Card Portofolio Utama */
        .portfolio-card {
            background: white;
            border-radius: 2rem;
            overflow: hidden;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease;
        }

        .portfolio-card:hover {
            transform: translateY(-5px);
        }

        /* Header Section */
        .profile-header {
            background: linear-gradient(120deg, #fff7ef, #fff0e2);
            padding: 2rem 2rem 1.8rem;
            text-align: center;
            border-bottom: 3px solid #f0dbc9;
        }

        .avatar-circle {
            background: #e9c9ae;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .avatar-circle:hover {
            transform: scale(1.05);
        }

        .avatar-circle span {
            font-size: 3.5rem;
            font-weight: 700;
            color: #855831;
            letter-spacing: 2px;
        }

        .profile-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #37271b;
            margin-bottom: 0.3rem;
        }

        .badge {
            background: #e9d9cb;
            display: inline-block;
            padding: 0.4rem 1.2rem;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #5c3f28;
            margin-top: 0.5rem;
        }

        .user-welcome {
            background: #dbbd9f;
            color: white;
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            font-size: 0.8rem;
            margin-left: 0.5rem;
        }

        /* Konten Utama */
        .content {
            padding: 2rem;
        }

        /* Grid Section */
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-section {
            background: #fbf6f0;
            border-radius: 1.2rem;
            padding: 1.3rem;
            border-left: 5px solid #b45f2b;
            transition: all 0.2s;
        }

        .info-section:hover {
            background: #fff8f2;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .info-section h3 {
            color: #b45f2b;
            margin-bottom: 0.8rem;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-section p {
            color: #4a3727;
            line-height: 1.6;
            margin: 0.5rem 0;
        }

        .skill-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin-top: 0.8rem;
        }

        .skill-tag {
            background: #e9cfb5;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 500;
            color: #5c3e26;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin: 0.7rem 0;
            padding: 0.5rem;
            border-radius: 1rem;
            transition: background 0.2s;
        }

        .contact-item:hover {
            background: #f0e4d8;
        }

        .contact-icon {
            font-size: 1.3rem;
            min-width: 35px;
        }

        /* Tombol Logout */
        .logout-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px dashed #eedbcb;
        }

        .btn-logout {
            background: #b45f2b;
            color: white;
            border: none;
            padding: 0.7rem 2rem;
            border-radius: 2rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .btn-logout:hover {
            background: #9c4e20;
            transform: scale(0.97);
        }

        /* Footer */
        footer {
            text-align: center;
            margin-top: 2rem;
            padding: 1rem;
            color: #a28c76;
            font-size: 0.75rem;
        }

        /* Responsive */
        @media (max-width: 700px) {
            body {
                padding: 1rem;
            }
            .grid-2 {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .profile-header h1 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="portfolio-card">
            <!-- Header Profil -->
            <div class="profile-header">
                <div class="avatar-circle">
                    <span>ZA</span>
                </div>
                <h1>
                    Zahra Thanya Dewi
                    <span class="user-welcome">✨ {{ $user->name }}</span>
                </h1>
                <div class="badge">🚀 Fullstack Web Developer | UI/UX Enthusiast</div>
            </div>

            <!-- Konten Utama -->
            <div class="content">
                <div class="grid-2">
                    <!-- Tentang Saya -->
                    <div class="info-section">
                        <h3>📖 Tentang Saya</h3>
                        <p>Saya adalah siswa kelas XII PPLG di SMKN 4 Tasikmalaya yang memiliki passion dalam dunia pengembangan web. Saya suka menciptakan pengalaman digital yang indah, fungsional, dan berorientasi pada pengguna.</p>
                        <p>Saat ini saya mendalami Laravel, Tailwind CSS, dan JavaScript modern. Saya percaya bahwa teknologi yang baik adalah yang memberikan manfaat bagi banyak orang.</p>
                    </div>

                    <!-- Informasi User -->
                    <div class="info-section">
                        <h3>👤 Informasi Akun</h3>
                        <p><strong>📧 Email:</strong> {{ $user->email }}</p>
                        <p><strong>📅 Bergabung:</strong> {{ $user->created_at->format('d F Y') }}</p>
                        <p><strong>🆔 ID Member:</strong> #{{ $user->id }}</p>
                        <p><strong>⭐ Status:</strong> <span style="color:#b45f2b;">Aktif</span></p>
                    </div>
                </div>

                <div class="grid-2">
                    <!-- Keahlian -->
                    <div class="info-section">
                        <h3>⚙️ Tech Stack</h3>
                        <div class="skill-list">
                            <span class="skill-tag">Laravel</span>
                            <span class="skill-tag">PHP</span>
                            <span class="skill-tag">JavaScript</span>
                            <span class="skill-tag">Tailwind CSS</span>
                            <span class="skill-tag">MySQL</span>
                            <span class="skill-tag">Git</span>
                            <span class="skill-tag">Figma</span>
                            <span class="skill-tag">Bootstrap</span>
                        </div>
                    </div>

                    <!-- Project Highlights -->
                    <div class="info-section">
                        <h3>🏆 Proyek Unggulan</h3>
                        <p>✅ <strong>Sistem Informasi Perpustakaan</strong> - Laravel + MySQL</p>
                        <p>✅ <strong>E-Commerce UMKM</strong> - Midtrans Payment Gateway</p>
                        <p>✅ <strong>Portofolio Dinamis</strong> - Dengan sistem login & admin</p>
                        <p>✅ <strong>Aplikasi Absensi QR Code</strong> - Real-time</p>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="info-section" style="margin-bottom: 0;">
                    <h3>📱 Kontak & Sosial Media</h3>
                    <div class="contact-item">
                        <span class="contact-icon">📧</span>
                        <span>zahra.thanya@smkn4tsm.sch.id</span>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📷</span>
                        <span>@zahra.thanyad (Instagram)</span>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">💼</span>
                        <span>Zahra Thanya Dewi (LinkedIn)</span>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">🐙</span>
                        <span>github.com/zahra-thanya</span>
                    </div>
                </div>

                <!-- Tombol Logout -->
                <div class="logout-section">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout">
                            🚪 Logout / Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <footer>
            © 2024 Zahra Thanya Dewi - UAS Praktik PPLG SMKN 4 Tasikmalaya | Sistem Informasi Portofolio
        </footer>
    </div>
</body>
</html>