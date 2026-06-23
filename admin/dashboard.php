<?php
include "../config/koneksi.php";
include "../config/auth.php";

require_role(1);
require_permission($conn, "view_admin_dashboard");

// =======================
// HITUNG DATA
// =======================
$user_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$user_data = mysqli_fetch_assoc($user_query);
$user_count = $user_data['total'] ?? 0;

$role_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM roles");
$role_data = mysqli_fetch_assoc($role_query);
$role_count = $role_data['total'] ?? 0;

$permission_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM permissions");
$permission_data = mysqli_fetch_assoc($permission_query);
$permission_count = $permission_data['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Control Panel</title>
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

        .admin-badge {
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
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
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
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #0f172a, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-top: 0.5rem;
        }

        /* Menu Section */
        .menu-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 1.8rem;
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
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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
                <h2><i class="fas fa-crown" style="font-size: 1.3rem;"></i> AdminHub</h2>
                <p>SECURE CONTROL PANEL</p>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-item active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="user.php" class="nav-item">
                    <i class="fas fa-users"></i>
                    <span>Manajemen User</span>
                </a>
                <a href="role.php" class="nav-item">
                    <i class="fas fa-key"></i>
                    <span>Manajemen Role</span>
                </a>
                <a href="permission.php" class="nav-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Manajemen Permission</span>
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
                    <h1><i class="fas fa-chart-line" style="margin-right: 8px; color: #4f46e5;"></i> Dashboard Admin</h1>
                    <p>Ringkasan dan kendali akses sistem</p>
                </div>
                <div class="admin-badge">
                    <i class="fas fa-user-shield"></i> Administrator
                </div>
            </div>

            <!-- STATISTIK CARDS (Data real dari database) -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-user-friends"></i>
                        </div>
                    </div>
                    <div class="stat-title">Total User</div>
                    <div class="stat-value"><?= $user_count ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                    <div class="stat-title">Role Aktif</div>
                    <div class="stat-value"><?= $role_count ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>
                    <div class="stat-title">Total Permission</div>
                    <div class="stat-value"><?= $permission_count ?></div>
                </div>
            </div>

            <!-- MENU AKSES CEPAT -->
            <div class="menu-section">
                <h3>
                    <i class="fas fa-cog"></i>
                    Manajemen Sistem
                </h3>
                <div class="menu-grid">
                    <a href="user.php" class="menu-card">
                        <div class="menu-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="menu-info">
                            <h4>Manajemen User</h4>
                            <p>Kelola akun & profil pengguna</p>
                        </div>
                    </a>
                    <a href="role.php" class="menu-card">
                        <div class="menu-icon">
                            <i class="fas fa-user-tag"></i>
                        </div>
                        <div class="menu-info">
                            <h4>Manajemen Role</h4>
                            <p>Atur level dan hak akses</p>
                        </div>
                    </a>
                    <a href="permission.php" class="menu-card">
                        <div class="menu-icon">
                            <i class="fas fa-shield-virus"></i>
                        </div>
                        <div class="menu-info">
                            <h4>Manajemen Permission</h4>
                            <p>Detail izin & keamanan sistem</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="footer-note">
                <i class="far fa-copyright"></i> 2026 Admin Dashboard • Super Admin Access
            </div>
        </main>
    </div>
</body>
</html>
