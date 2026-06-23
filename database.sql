CREATE DATABASE IF NOT EXISTS project_rbac;
USE project_rbac;

DROP TABLE IF EXISTS role_permissions;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS permissions;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE role_permissions (
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
);

INSERT INTO roles (id, name) VALUES
(1, 'admin'),
(2, 'dosen'),
(3, 'mahasiswa');

INSERT INTO permissions (id, name) VALUES
(1, 'view_admin_dashboard'),
(2, 'manage_users'),
(3, 'manage_roles'),
(4, 'manage_permissions'),
(5, 'view_dosen_dashboard'),
(6, 'view_mahasiswa_dashboard');

INSERT INTO role_permissions (role_id, permission_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6),
(2, 5),
(3, 6);

INSERT INTO users (id, username, password, role_id) VALUES
(1, 'admin', '$2y$10$iwqJiXon2jcasXiW.7QGdOvgZVBFVKGUjjUnW.X6OmYxwc6BaYQ3K', 1),
(2, 'dosen', '$2y$10$x.XoKNkeJKRzBmyxwqKdgOrxHDrInlQnR6j.RfpdLtAyV2IEXm/O.', 2),
(3, 'mahasiswa', '$2y$10$eonygqGBZ.4uFCYl/IeUJOhCEf1H7x8TDYxOsGcPPLXUIplmBKViG', 3);
