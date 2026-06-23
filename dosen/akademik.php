<?php
include "../config/koneksi.php";
include "../config/auth.php";

require_role(2);
require_permission($conn, "view_dosen_dashboard");

$pages = [
    "jadwal" => [
        "title" => "Jadwal Mengajar",
        "icon" => "fa-calendar-check",
        "desc" => "Daftar jadwal perkuliahan yang diampu dosen.",
        "headers" => ["Hari", "Jam", "Mata Kuliah", "Kelas", "Ruang"],
        "rows" => [
            ["Senin", "08.00 - 09.40", "Pemrograman Web", "TI-4A", "Lab 1"],
            ["Selasa", "10.00 - 11.40", "Basis Data", "TI-2B", "R.204"],
            ["Rabu", "13.00 - 14.40", "Keamanan Sistem", "TI-6A", "Lab 2"],
            ["Jumat", "09.00 - 10.40", "Rekayasa Perangkat Lunak", "TI-4B", "R.301"],
        ],
    ],
    "bimbingan" => [
        "title" => "Mahasiswa Bimbingan",
        "icon" => "fa-users",
        "desc" => "Daftar mahasiswa yang sedang dibimbing.",
        "headers" => ["NIM", "Nama", "Topik", "Status"],
        "rows" => [
            ["221001", "Aulia Rahman", "Sistem Informasi Akademik", "Proposal"],
            ["221014", "Dinda Putri", "Aplikasi Inventory", "Revisi Bab 3"],
            ["221027", "Fajar Nugroho", "RBAC Web App", "Bimbingan Aktif"],
        ],
    ],
    "penilaian" => [
        "title" => "Penilaian",
        "icon" => "fa-edit",
        "desc" => "Rekap nilai mahasiswa pada mata kuliah yang diampu.",
        "headers" => ["NIM", "Nama", "Tugas", "UTS", "UAS", "Nilai Akhir"],
        "rows" => [
            ["221001", "Aulia Rahman", "85", "88", "90", "A"],
            ["221002", "Bima Saputra", "78", "80", "82", "B+"],
            ["221003", "Citra Lestari", "92", "90", "94", "A"],
        ],
    ],
    "laporan" => [
        "title" => "Laporan Akademik",
        "icon" => "fa-file-pdf",
        "desc" => "Ringkasan laporan akademik kelas.",
        "headers" => ["Laporan", "Periode", "Jumlah Data", "Status"],
        "rows" => [
            ["Rekap Nilai", "Semester Genap 2025/2026", "126 Mahasiswa", "Siap Dicetak"],
            ["Rekap Kehadiran", "Semester Genap 2025/2026", "16 Pertemuan", "Lengkap"],
            ["Evaluasi Kelas", "Semester Genap 2025/2026", "4 Kelas", "Draft"],
        ],
    ],
    "presensi" => [
        "title" => "Presensi",
        "icon" => "fa-clipboard-check",
        "desc" => "Rekap kehadiran mahasiswa per pertemuan.",
        "headers" => ["Pertemuan", "Tanggal", "Mata Kuliah", "Hadir", "Tidak Hadir"],
        "rows" => [
            ["1", "03 Juni 2026", "Pemrograman Web", "31", "2"],
            ["2", "10 Juni 2026", "Pemrograman Web", "32", "1"],
            ["3", "17 Juni 2026", "Pemrograman Web", "30", "3"],
        ],
    ],
    "pengumuman" => [
        "title" => "Pengumuman",
        "icon" => "fa-envelope",
        "desc" => "Pengumuman yang dikirim ke mahasiswa.",
        "headers" => ["Judul", "Tujuan", "Tanggal", "Status"],
        "rows" => [
            ["Pengumpulan Tugas 2", "TI-4A", "20 Juni 2026", "Terkirim"],
            ["Jadwal Kuis", "TI-2B", "21 Juni 2026", "Terkirim"],
            ["Materi Tambahan", "TI-6A", "22 Juni 2026", "Draft"],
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
    <title><?= $page["title"] ?> | Dosen</title>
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
            <h2><i class="fas fa-chalkboard-user"></i> <span>DosenHub</span></h2>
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
            <div class="badge">Dosen</div>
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
