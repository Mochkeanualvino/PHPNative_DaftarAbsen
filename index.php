<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Absensi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1 style="margin-bottom: 10px;">Aplikasi Absensi Pegawai</h1>
    <p style="text-align:center; color:#636e72; margin-bottom: 35px;">
        Silakan pilih menu yang tersedia di bawah ini
    </p>

    <div class="menu-grid">

        <div class="menu-card">
            <a href="absen_masuk.php">🟢 Absen Masuk</a>
        </div>

        <div class="menu-card">
            <a href="absen_pulang.php">🔴 Absen Pulang</a>
        </div>

        <div class="menu-card">
            <a href="cuti.php">📝 Ajukan Cuti</a>
        </div>

        <div class="menu-card">
            <a href="list.php">📄 Daftar Absen & Cuti</a>
        </div>

    </div>
</div>

</body>
</html>
