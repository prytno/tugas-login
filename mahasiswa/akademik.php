<?php
include "../config/koneksi.php";
include "../config/auth.php";

require_role(3);
require_permission($conn, "view_mahasiswa_dashboard");

$pages = [
    "jadwal" => [
        "title" => "Jadwal Kuliah",
        "icon" => "fa-calendar-check",
        "desc" => "Jadwal perkuliahan mahasiswa semester ini.",
        "headers" => ["Hari", "Jam", "Mata Kuliah", "Dosen", "Ruang"],
        "rows" => [
            ["Senin", "08.00 - 09.40", "Pemrograman Web", "Budi Santoso, M.Kom", "Lab 1"],
            ["Selasa", "10.00 - 11.40", "Basis Data", "Sari Wulandari, M.Kom", "R.204"],
            ["Kamis", "13.00 - 14.40", "Jaringan Komputer", "Rizky Pratama, M.Kom", "Lab 3"],
        ],
    ],
    "matakuliah" => [
        "title" => "Mata Kuliah",
        "icon" => "fa-book",
        "desc" => "Daftar mata kuliah yang sedang diambil.",
        "headers" => ["Kode", "Mata Kuliah", "SKS", "Dosen"],
        "rows" => [
            ["IF401", "Pemrograman Web", "3", "Budi Santoso, M.Kom"],
            ["IF402", "Basis Data", "3", "Sari Wulandari, M.Kom"],
            ["IF403", "Jaringan Komputer", "3", "Rizky Pratama, M.Kom"],
            ["IF404", "Keamanan Sistem", "3", "Dewi Lestari, M.Kom"],
        ],
    ],
    "nilai" => [
        "title" => "Nilai Akademik",
        "icon" => "fa-chart-line",
        "desc" => "Nilai sementara semester berjalan.",
        "headers" => ["Mata Kuliah", "Tugas", "UTS", "UAS", "Grade"],
        "rows" => [
            ["Pemrograman Web", "88", "90", "92", "A"],
            ["Basis Data", "84", "86", "88", "A-"],
            ["Jaringan Komputer", "80", "82", "85", "B+"],
        ],
    ],
    "pembayaran" => [
        "title" => "Pembayaran UKT",
        "icon" => "fa-credit-card",
        "desc" => "Status tagihan dan riwayat pembayaran UKT.",
        "headers" => ["Semester", "Tagihan", "Dibayar", "Status"],
        "rows" => [
            ["Genap 2025/2026", "Rp 3.500.000", "Rp 3.500.000", "Lunas"],
            ["Ganjil 2025/2026", "Rp 3.500.000", "Rp 3.500.000", "Lunas"],
            ["Genap 2024/2025", "Rp 3.250.000", "Rp 3.250.000", "Lunas"],
        ],
    ],
    "transkrip" => [
        "title" => "Transkrip Nilai",
        "icon" => "fa-file-alt",
        "desc" => "Ringkasan transkrip akademik mahasiswa.",
        "headers" => ["Semester", "Total SKS", "IPS", "IPK"],
        "rows" => [
            ["1", "20", "3.62", "3.62"],
            ["2", "22", "3.71", "3.67"],
            ["3", "20", "3.75", "3.69"],
            ["4", "20", "3.80", "3.72"],
        ],
    ],
    "pengumuman" => [
        "title" => "Pengumuman",
        "icon" => "fa-envelope",
        "desc" => "Informasi terbaru dari kampus dan dosen.",
        "headers" => ["Tanggal", "Judul", "Dari", "Keterangan"],
        "rows" => [
            ["20 Juni 2026", "Pengumpulan Tugas 2", "Dosen Web", "Dikumpulkan minggu ini"],
            ["21 Juni 2026", "Jadwal Kuis", "Dosen Basis Data", "Kuis pertemuan berikutnya"],
            ["22 Juni 2026", "Libur Nasional", "Akademik", "Perkuliahan diliburkan"],
        ],
    ],
];

$key = $_GET["hal"] ?? "jadwal";
$page = $pages[$key] ?? $pages["jadwal"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page["title"] ?> | Mahasiswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Inter, system-ui, sans-serif; background: #f1f5f9; color: #0f172a; min-height: 100vh; }
        .layout { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: linear-gradient(180deg, #0f172a, #1e1b4b); color: white; padding: 2rem 1.5rem; position: fixed; height: 100vh; }
        .logo { border-bottom: 1px solid rgba(255,255,255,.15); padding-bottom: 1.5rem; margin-bottom: 1.5rem; }
        .logo h2 { font-size: 1.5rem; }
        .nav { display: flex; flex-direction: column; gap: .6rem; }
        .nav a { color: #e2e8f0; text-decoration: none; padding: .8rem 1rem; border-radius: 14px; display: flex; gap: 1rem; align-items: center; }
        .nav a.active, .nav a:hover { background: #4f46e5; color: white; }
        .nav a.logout { color: #fecaca; margin-top: 1rem; border-top: 1px solid rgba(255,255,255,.12); }
        main { margin-left: 280px; padding: 2rem; width: 100%; }
        .header, .card { background: white; border-radius: 18px; padding: 1.5rem; box-shadow: 0 8px 24px rgba(15,23,42,.08); margin-bottom: 1.5rem; }
        .header { display: flex; justify-content: space-between; gap: 1rem; align-items: center; flex-wrap: wrap; }
        h1 { color: #1e1b4b; font-size: 1.8rem; }
        p { color: #64748b; margin-top: .35rem; }
        .badge { background: #4f46e5; color: white; padding: .55rem 1rem; border-radius: 999px; font-weight: 700; font-size: .85rem; }
        table { width: 100%; border-collapse: collapse; overflow: hidden; border-radius: 14px; }
        th, td { text-align: left; padding: .9rem 1rem; border-bottom: 1px solid #e2e8f0; font-size: .9rem; }
        th { background: #eef2ff; color: #312e81; }
        tr:hover td { background: #f8fafc; }
        .back { display: inline-flex; gap: .5rem; align-items: center; color: #4f46e5; text-decoration: none; font-weight: 700; margin-top: 1rem; }
        @media (max-width: 768px) { .sidebar { width: 82px; padding: 1rem .5rem; } .logo span, .nav span { display: none; } main { margin-left: 82px; padding: 1rem; } }
    </style>
    <link rel="stylesheet" href="../assets/css/professional.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="logo">
            <img src="../assets/img/unwaha-web.png" alt="Logo UNWAHA" class="sidebar-logo">
            <h2><i class="fas fa-graduation-cap"></i> <span>StudentHub</span></h2>
        </div>
        <nav class="nav">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <?php foreach ($pages as $id => $item) { ?>
                <a class="<?= $id === $key ? 'active' : '' ?>" href="akademik.php?hal=<?= $id ?>"><i class="fas <?= $item["icon"] ?>"></i><span><?= $item["title"] ?></span></a>
            <?php } ?>
            <a href="../auth/logout.php" class="logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </nav>
    </aside>
    <main>
        <section class="header">
            <div>
                <h1><i class="fas <?= $page["icon"] ?>"></i> <?= $page["title"] ?></h1>
                <p><?= $page["desc"] ?></p>
            </div>
            <div class="badge">Mahasiswa</div>
        </section>
        <section class="card">
            <table>
                <thead><tr><?php foreach ($page["headers"] as $header) { ?><th><?= $header ?></th><?php } ?></tr></thead>
                <tbody>
                    <?php foreach ($page["rows"] as $row) { ?>
                        <tr><?php foreach ($row as $cell) { ?><td><?= htmlspecialchars($cell) ?></td><?php } ?></tr>
                    <?php } ?>
                </tbody>
            </table>
            <a class="back" href="dashboard.php"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        </section>
    </main>
</div>
</body>
</html>
