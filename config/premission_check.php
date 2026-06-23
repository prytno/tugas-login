<?php
include_once __DIR__ . "/auth.php";

function cek_permission($conn, $role_id, $permission_name) {
    $query = mysqli_prepare($conn, "
        SELECT permissions.name
        FROM role_permissions
        JOIN permissions ON role_permissions.permission_id = permissions.id
        WHERE role_permissions.role_id = ?
        AND permissions.name = ?
        LIMIT 1
    ");

    mysqli_stmt_bind_param($query, "is", $role_id, $permission_name);
    mysqli_stmt_execute($query);
    mysqli_stmt_store_result($query);

    return mysqli_stmt_num_rows($query) > 0;
}
