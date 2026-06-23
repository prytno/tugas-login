<?php
include "../config/koneksi.php";
include "../config/auth.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$query = mysqli_prepare($conn, "
    SELECT users.id, users.username, users.password, users.role_id, roles.name AS role_name
    FROM users
    JOIN roles ON users.role_id = roles.id
    WHERE users.username = ?
    LIMIT 1
");
mysqli_stmt_bind_param($query, "s", $username);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if ($data && (password_verify($password, $data['password']) || md5($password) === $data['password'])) {
    if (md5($password) === $data['password']) {
        $new_password = password_hash($password, PASSWORD_DEFAULT);
        $update = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($update, "si", $new_password, $data['id']);
        mysqli_stmt_execute($update);
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $data['id'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['role_id'] = $data['role_id'];
    $_SESSION['role_name'] = $data['role_name'];

    redirect_by_role($data['role_id']);
} else {
    header("Location: login.php?error=1");
    exit;
}
