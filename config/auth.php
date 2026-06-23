<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirect_by_role($role_id) {
    if ((int)$role_id === 1) {
        header("Location: ../admin/dashboard.php");
    } elseif ((int)$role_id === 2) {
        header("Location: ../dosen/dashboard.php");
    } else {
        header("Location: ../mahasiswa/dashboard.php");
    }
    exit;
}

function require_login() {
    if (!isset($_SESSION['user_id'], $_SESSION['role_id'])) {
        header("Location: ../auth/login.php");
        exit;
    }
}

function require_role($role_id) {
    require_login();

    if ((int)$_SESSION['role_id'] !== (int)$role_id) {
        http_response_code(403);
        echo "Akses ditolak! Role Anda tidak memiliki akses ke halaman ini.";
        exit;
    }
}

function has_permission($conn, $permission_name) {
    require_login();

    $query = mysqli_prepare($conn, "
        SELECT permissions.id
        FROM role_permissions
        JOIN permissions ON role_permissions.permission_id = permissions.id
        WHERE role_permissions.role_id = ?
        AND permissions.name = ?
        LIMIT 1
    ");

    $role_id = (int)$_SESSION['role_id'];
    mysqli_stmt_bind_param($query, "is", $role_id, $permission_name);
    mysqli_stmt_execute($query);
    mysqli_stmt_store_result($query);

    return mysqli_stmt_num_rows($query) > 0;
}

function require_permission($conn, $permission_name) {
    if (!has_permission($conn, $permission_name)) {
        http_response_code(403);
        echo "Akses ditolak! Anda tidak memiliki permission: " . htmlspecialchars($permission_name);
        exit;
    }
}
