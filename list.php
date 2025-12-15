<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Absen & Cuti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Daftar Absen</h2>

<table>
    <tr>
        <th>Nama</th>
        <th>Tanggal</th>
        <th>Masuk</th>
        <th>Pulang</th>
    </tr>

    <?php
    $q = mysqli_query($conn, "SELECT a.*, k.nama 
                              FROM absen a 
                              JOIN karyawan k ON a.karyawan_id=k.id");
    while ($r = mysqli_fetch_assoc($q)) {
        echo "
        <tr>
            <td>{$r['nama']}</td>
            <td>{$r['tanggal']}</td>
            <td>{$r['jam_masuk']}</td>
            <td>{$r['jam_pulang']}</td>
        </tr>";
    }
    ?>
</table>

<h2>Daftar Cuti</h2>

<table>
    <tr>
        <th>Nama</th>
        <th>Tanggal</th>
        <th>Alasan</th>
    </tr>

    <?php
    $q = mysqli_query($conn, "SELECT c.*, k.nama 
                              FROM cuti c 
                              JOIN karyawan k ON c.karyawan_id=k.id");
    while ($r = mysqli_fetch_assoc($q)) {
        echo "
        <tr>
            <td>{$r['nama']}</td>
            <td>{$r['tanggal']}</td>
            <td>{$r['alasan']}</td>
        </tr>";
    }
    ?>
</table>
</div>

</body>
</html>
