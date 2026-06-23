<?php
include "../config/koneksi.php";
include "../config/auth.php";

require_role(3);
require_permission($conn, "view_mahasiswa_dashboard");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | Student Portal</title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            background: linear-gradient(135deg, #e0e7ff 0%, #f1f5f9 100%);
            color: #0f172a;
            min-height: 100vh;
        }

        /* Layout Dashboard */
        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
            backdrop-filter: blur(10px);
            color: white;
            padding: 2rem 1.5rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .logo-area {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        .logo-area h2 {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff, #a5b4fc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
        }

        .logo-area p {
            font-size: 0.7rem;
            color: #a5b4fc;
            margin-top: 0.3rem;
            letter-spacing: 1px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 1rem;
            color: #e2e8f0;
            text-decoration: none;
            border-radius: 14px;
            transition: all 0.25s ease;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .nav-item i {
            width: 24px;
            font-size: 1.2rem;
            text-align: center;
        }

        .nav-item:hover {
            background: linear-gradient(90deg, rgba(255,255,255,0.12), rgba(255,255,255,0.05));
            color: white;
            transform: translateX(6px);
        }

        .nav-item.active {
            background: linear-gradient(90deg, #4f46e5, #6366f1);
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .nav-item.logout {
            margin-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 1rem;
            color: #fca5a5;
        }

        .nav-item.logout:hover {
            background: rgba(220, 38, 38, 0.15);
            color: #fecaca;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
        }

        /* Header */
        .top-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 1.25rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .page-title h1 {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #0f172a, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .page-title p {
            color: #475569;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .mahasiswa-badge {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 600;
            color: white;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(226, 232, 240, 0.6);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4f46e5, #06b6d4);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.15);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i {
            font-size: 1.8rem;
            color: #4f46e5;
        }

        .stat-title {
            color: #64748b;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #0f172a, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-top: 0.5rem;
        }

        /* Menu Grid */
        .menu-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 1.8rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .menu-section h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }

        .menu-section h3 i {
            color: #4f46e5;
            font-size: 1.4rem;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.2rem;
        }

        .menu-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.2rem 1.5rem;
            background: white;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .menu-card:hover {
            transform: translateX(8px);
            border-color: #c7d2fe;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.12);
            background: linear-gradient(135deg, #ffffff, #f8fafc);
        }

        .menu-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #4f46e5, #818cf8);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-icon i {
            font-size: 1.5rem;
            color: white;
        }

        .menu-info h4 {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }

        .menu-info p {
            font-size: 0.75rem;
            color: #64748b;
        }

        /* Info Card */
        .info-card {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border-radius: 24px;
            padding: 1.5rem;
            color: white;
            margin-top: 1rem;
        }

        .info-card h4 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-card p {
            font-size: 0.85rem;
            opacity: 0.9;
            line-height: 1.5;
        }

        .footer-note {
            margin-top: 2rem;
            padding: 1rem 0;
            text-align: center;
            font-size: 0.75rem;
            color: #64748b;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #4f46e5;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                padding: 1rem 0.5rem;
            }
            .logo-area h2, .logo-area p, .nav-item span:last-child {
                display: none;
            }
            .nav-item {
                justify-content: center;
                padding: 0.8rem;
            }
            .nav-item i {
                font-size: 1.4rem;
            }
            .main-content {
                margin-left: 80px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/professional.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo-area">
                <img src="../assets/img/unwaha-web.png" alt="Logo UNWAHA" class="sidebar-logo">
                <h2><i class="fas fa-graduation-cap" style="font-size: 1.3rem;"></i> StudentHub</h2>
                <p>STUDENT PORTAL</p>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-item active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="akademik.php?hal=jadwal" class="nav-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Jadwal Kuliah</span>
                </a>
                <a href="akademik.php?hal=matakuliah" class="nav-item">
                    <i class="fas fa-book"></i>
                    <span>Mata Kuliah</span>
                </a>
                <a href="akademik.php?hal=nilai" class="nav-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Nilai Akademik</span>
                </a>
                <a href="akademik.php?hal=pembayaran" class="nav-item">
                    <i class="fas fa-credit-card"></i>
                    <span>Pembayaran UKT</span>
                </a>
                <a href="akademik.php?hal=transkrip" class="nav-item">
                    <i class="fas fa-file-alt"></i>
                    <span>Transkrip Nilai</span>
                </a>
                <a href="akademik.php?hal=pengumuman" class="nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>Pengumuman</span>
                </a>
                <a href="../auth/logout.php" class="nav-item logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>

        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-header">
                <div class="page-title">
                    <h1><i class="fas fa-graduation-cap" style="margin-right: 8px; color: #4f46e5;"></i> Dashboard Mahasiswa</h1>
                    <p>Selamat datang kembali, Mahasiswa. Pantau aktivitas perkuliahan Anda di sini.</p>
                </div>
                <div class="mahasiswa-badge">
                    <i class="fas fa-user-graduate"></i> Mahasiswa
                </div>
            </div>

            <!-- Statistik Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                    </div>
                    <div class="stat-title">Mata Kuliah Aktif</div>
                    <div class="stat-value">6</div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-title">SKS Semester Ini</div>
                    <div class="stat-value">20</div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-chart-simple"></i>
                        </div>
                    </div>
                    <div class="stat-title">IPK Semester</div>
                    <div class="stat-value">3.75</div>
                </div>
            </div>

            <!-- Menu Akses Cepat Mahasiswa -->
            <div class="menu-section">
                <h3>
                    <i class="fas fa-th-large"></i>
                    Menu Akademik
                </h3>
                <div class="menu-grid">
                    <a href="akademik.php?hal=jadwal" class="menu-card">
                        <div class="menu-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="menu-info">
                            <h4>Jadwal Kuliah</h4>
                            <p>Lihat jadwal perkuliahan</p>
                        </div>
                    </a>
                    <a href="akademik.php?hal=matakuliah" class="menu-card">
                        <div class="menu-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="menu-info">
                            <h4>Mata Kuliah</h4>
                            <p>Daftar mata kuliah semester ini</p>
                        </div>
                    </a>
                    <a href="akademik.php?hal=nilai" class="menu-card">
                        <div class="menu-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="menu-info">
                            <h4>Nilai Akademik</h4>
                            <p>Lihat hasil studi & KHS</p>
                        </div>
                    </a>
                    <a href="akademik.php?hal=pembayaran" class="menu-card">
                        <div class="menu-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="menu-info">
                            <h4>Pembayaran UKT</h4>
                            <p>Cek tagihan & riwayat bayar</p>
                        </div>
                    </a>
                    <a href="akademik.php?hal=transkrip" class="menu-card">
                        <div class="menu-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="menu-info">
                            <h4>Transkrip Nilai</h4>
                            <p>Cetak transkrip akademik</p>
                        </div>
                    </a>
                    <a href="akademik.php?hal=pengumuman" class="menu-card">
                        <div class="menu-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="menu-info">
                            <h4>Pengumuman</h4>
                            <p>Informasi dari kampus</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="info-card">
                <h4>
                    <i class="fas fa-bell"></i>
                    Informasi Akademik
                </h4>
                <p>• Ujian Tengah Semester (UTS) akan dilaksanakan pada minggu ke-8.<br>
                   • Batas akhir pembayaran UKT: 15 November 2025.<br>
                   • Pengisian KRS semester depan dibuka mulai 1 Desember 2025.<br>
                   • Libur akhir semester: 20 Desember 2025 - 5 Januari 2026.</p>
            </div>

            <div class="footer-note">
                <i class="far fa-copyright"></i> 2026 Student Portal • Mahasiswa Access
            </div>
        </main>
    </div>
</body>
</html>
