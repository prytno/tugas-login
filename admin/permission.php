<?php
include "../config/koneksi.php";
include "../config/auth.php";

require_role(1);
require_permission($conn, "manage_permissions");

# =====================
# TAMBAH PERMISSION
# =====================
if (isset($_POST['tambah'])) {
    $name = $_POST['name'];
    mysqli_query($conn, "INSERT INTO permissions (name) VALUES ('$name')");
    header("Location: permission.php");
}

# =====================
# HAPUS PERMISSION
# =====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Hapus relasi dulu
    mysqli_query($conn, "DELETE FROM role_permissions WHERE permission_id=$id");

    // Hapus permission
    mysqli_query($conn, "DELETE FROM permissions WHERE id=$id");

    header("Location: permission.php");
}

# =====================
# AMBIL DATA EDIT
# =====================
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM permissions WHERE id=$id");
    $edit = mysqli_fetch_assoc($result);
}

# =====================
# UPDATE PERMISSION
# =====================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];

    mysqli_query($conn, "UPDATE permissions SET name='$name' WHERE id=$id");
    header("Location: permission.php");
}

# =====================
# PILIH ROLE
# =====================
$selected_role = $_GET['role_id'] ?? null;

# =====================
# SIMPAN ROLE PERMISSION
# =====================
if (isset($_POST['simpan_permission'])) {
    $role_id = $_POST['role_id'];
    $permissions = $_POST['permissions'] ?? [];

    mysqli_query($conn, "DELETE FROM role_permissions WHERE role_id=$role_id");

    foreach ($permissions as $p) {
        mysqli_query($conn, "INSERT INTO role_permissions (role_id, permission_id) VALUES ($role_id, $p)");
    }

    header("Location: permission.php?role_id=$role_id");
}

# =====================
# DATA
# =====================
$roles = mysqli_query($conn, "SELECT * FROM roles");
$permissions = mysqli_query($conn, "SELECT * FROM permissions");

# Ambil permission yang sudah dipilih
$role_permissions = [];
if ($selected_role) {
    $rp = mysqli_query($conn, "SELECT * FROM role_permissions WHERE role_id=$selected_role");
    while ($row = mysqli_fetch_assoc($rp)) {
        $role_permissions[] = $row['permission_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Permission | Admin Panel</title>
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
            margin-bottom: 2.5rem;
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
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 1.2rem;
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

        /* Form Card */
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 1.8rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .form-card h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }

        .form-card h3 i {
            color: #4f46e5;
            font-size: 1.4rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.5rem;
        }

        .form-group label i {
            margin-right: 6px;
            color: #4f46e5;
        }

        .form-group input {
            width: 100%;
            max-width: 400px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            font-family: inherit;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            background: white;
            transition: all 0.2s;
            outline: none;
            color: #1e293b;
        }

        .form-group input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: white;
            border: none;
            padding: 0.75rem 1.8rem;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(79, 70, 229, 0.35);
        }

        .btn-cancel {
            background: #e2e8f0;
            color: #475569;
            border: none;
            padding: 0.75rem 1.8rem;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            margin-left: 0.5rem;
        }

        .btn-cancel:hover {
            background: #cbd5e1;
            transform: translateY(-2px);
        }

        /* Table Card */
        .table-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 1.8rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.6);
            overflow-x: auto;
        }

        .table-card h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }

        .table-card h3 i {
            color: #4f46e5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 16px;
            overflow: hidden;
        }

        th {
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            font-size: 0.85rem;
            color: #1e293b;
            border-bottom: 2px solid #cbd5e1;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.9rem;
            color: #334155;
        }

        tr:hover {
            background: #f8fafc;
        }

        .permission-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #4f46e5;
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .btn-edit {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-edit:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(217, 119, 6, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-delete:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
        }

        /* Select Role Card */
        .select-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .select-card label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #334155;
            margin-right: 1rem;
        }

        .role-select {
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            font-family: inherit;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            background: white;
            min-width: 200px;
            cursor: pointer;
        }

        /* Permission Card */
        .permission-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 1.8rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .permission-card h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            flex-wrap: wrap;
        }

        .permission-card h3 i {
            color: #4f46e5;
        }

        .role-badge-header {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.85rem;
            color: white;
        }

        .permission-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .permission-item {
            background: #f8fafc;
            border-radius: 14px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
            cursor: pointer;
        }

        .permission-item:hover {
            background: #f1f5f9;
            border-color: #c7d2fe;
        }

        .permission-item label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            font-size: 0.9rem;
            color: #334155;
        }

        .permission-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #4f46e5;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.9);
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            text-decoration: none;
            color: #4f46e5;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s;
            margin-top: 1rem;
        }

        .back-link:hover {
            background: white;
            transform: translateX(-3px);
        }

        .footer-note {
            margin-top: 2rem;
            padding: 1rem 0;
            text-align: center;
            font-size: 0.75rem;
            color: #64748b;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #94a3b8;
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
            .main-content {
                margin-left: 80px;
            }
            .permission-grid {
                grid-template-columns: 1fr;
            }
            .action-buttons {
                flex-direction: column;
                gap: 0.4rem;
                align-items: flex-start;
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
                <a href="dashboard.php" class="nav-item">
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
                <a href="permission.php" class="nav-item active">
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
                    <h1><i class="fas fa-shield-alt" style="margin-right: 8px; color: #4f46e5;"></i> Manajemen Permission</h1>
                    <p>Kelola hak izin (permission) untuk setiap role</p>
                </div>
                <div class="admin-badge">
                    <i class="fas fa-user-shield"></i> Administrator
                </div>
            </div>

            <!-- FORM TAMBAH / EDIT PERMISSION -->
            <div class="form-card">
                <h3>
                    <?php if ($edit) { ?>
                        <i class="fas fa-edit"></i> Edit Permission
                    <?php } else { ?>
                        <i class="fas fa-plus-circle"></i> Tambah Permission Baru
                    <?php } ?>
                </h3>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Nama Permission</label>
                        <input type="text" name="name" placeholder="Contoh: create_user, delete_post, view_report" 
                            value="<?= htmlspecialchars($edit['name'] ?? '') ?>" required>
                    </div>
                    <?php if ($edit) { ?>
                        <button type="submit" name="update" class="btn-submit">
                            <i class="fas fa-save"></i> Update Permission
                        </button>
                        <a href="permission.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    <?php } else { ?>
                        <button type="submit" name="tambah" class="btn-submit">
                            <i class="fas fa-save"></i> Tambah Permission
                        </button>
                    <?php } ?>
                </form>
            </div>

            <!-- TABEL DAFTAR PERMISSION -->
            <div class="table-card">
                <h3>
                    <i class="fas fa-list"></i>
                    Daftar Permission
                </h3>
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-key"></i> Nama Permission</th>
                            <th><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($permissions, 0);
                        if(mysqli_num_rows($permissions) > 0) {
                            while($p = mysqli_fetch_assoc($permissions)) { ?>
                                <tr>
                                    <td><?= $p['id'] ?></td>
                                    <td><span class="permission-badge"><i class="fas fa-lock"></i> <?= htmlspecialchars($p['name']) ?></span></td>
                                    <td class="action-buttons">
                                        <a href="permission.php?edit=<?= $p['id'] ?>" class="btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="permission.php?hapus=<?= $p['id'] ?>" class="btn-delete" 
                                            onclick="return confirm('Yakin ingin menghapus permission ini? Menghapus permission akan menghapus juga relasinya dengan role.')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="3" class="empty-state">
                                    <i class="fas fa-info-circle"></i> Belum ada permission. Silakan tambah permission terlebih dahulu.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- PILIH ROLE -->
            <div class="select-card">
                <form method="GET" id="roleForm">
                    <label><i class="fas fa-chevron-right" style="color: #4f46e5;"></i> Pilih Role untuk Assign Permission:</label>
                    <select name="role_id" class="role-select" onchange="this.form.submit()">
                        <option value="">-- Pilih Role --</option>
                        <?php 
                        mysqli_data_seek($roles, 0);
                        while($r = mysqli_fetch_assoc($roles)) { 
                            $roleIcon = '';
                            if($r['name'] == 'admin') $roleIcon = ' ';
                            elseif($r['name'] == 'dosen') $roleIcon = ' ';
                            elseif($r['name'] == 'mahasiswa') $roleIcon = ' ';
                        ?>
                            <option value="<?= $r['id'] ?>" 
                                <?= ($selected_role == $r['id']) ? 'selected' : '' ?>>
                                <?= $roleIcon . ucfirst($r['name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </form>
            </div>

            <!-- ASSIGN PERMISSION KE ROLE -->
            <?php if ($selected_role) { 
                // Ambil nama role untuk ditampilkan
                $role_name = "";
                mysqli_data_seek($roles, 0);
                while($r = mysqli_fetch_assoc($roles)) {
                    if($r['id'] == $selected_role) {
                        $role_name = $r['name'];
                        break;
                    }
                }
                $roleIcon = '';
                if($role_name == 'admin') $roleIcon = '';
                elseif($role_name == 'dosen') $roleIcon = '';
                elseif($role_name == 'mahasiswa') $roleIcon = '';
            ?>
                <div class="permission-card">
                    <h3>
                        <i class="fas fa-check-double"></i>
                        Assign Permission untuk Role 
                        <span class="role-badge-header"><?= $roleIcon ?> <?= ucfirst($role_name) ?></span>
                    </h3>
                    <form method="POST">
                        <input type="hidden" name="role_id" value="<?= $selected_role ?>">

                        <?php 
                        mysqli_data_seek($permissions, 0);
                        if(mysqli_num_rows($permissions) > 0) { 
                        ?>
                            <div class="permission-grid">
                                <?php while($p = mysqli_fetch_assoc($permissions)) { ?>
                                    <div class="permission-item">
                                        <label>
                                            <input type="checkbox" name="permissions[]" value="<?= $p['id'] ?>"
                                                <?= in_array($p['id'], $role_permissions) ? 'checked' : '' ?>>
                                            <i class="fas fa-key" style="color: #4f46e5; font-size: 0.8rem;"></i>
                                            <?= htmlspecialchars($p['name']) ?>
                                        </label>
                                    </div>
                                <?php } ?>
                            </div>
                            <button type="submit" name="simpan_permission" class="btn-submit">
                                <i class="fas fa-save"></i> Simpan Permission untuk Role Ini
                            </button>
                        <?php } else { ?>
                            <div class="empty-state">
                                <i class="fas fa-info-circle" style="font-size: 2rem; margin-bottom: 0.5rem; opacity: 0.5;"></i>
                                <p>Belum ada permission yang tersedia.</p>
                                <p style="font-size: 0.8rem;">Silakan tambah permission terlebih dahulu menggunakan form di atas.</p>
                            </div>
                        <?php } ?>
                    </form>
                </div>
            <?php } else { ?>
                <div class="permission-card">
                    <div class="empty-state">
                        <i class="fas fa-hand-point-left" style="font-size: 2.5rem; margin-bottom: 0.5rem; opacity: 0.5;"></i>
                        <h3 style="margin-bottom: 0.5rem;">Belum memilih Role</h3>
                        <p>Silakan pilih role terlebih dahulu untuk mengatur permission-nya.</p>
                    </div>
                </div>
            <?php } ?>

            <!-- Tombol Kembali -->
            <div>
                <a href="dashboard.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>

            <div class="footer-note">
                <i class="far fa-copyright"></i> 2026 Admin Dashboard • Manajemen Permission
            </div>
        </main>
    </div>
</body>
</html>
