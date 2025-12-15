<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajukan Cuti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Ajukan Cuti</h2>

<?php
if (isset($_POST['submit'])) {
    $karyawan_id = $_POST['karyawan'];
    $tanggal = $_POST['tanggal'];
    $alasan = $_POST['alasan'];

    mysqli_query($conn, "INSERT INTO cuti (karyawan_id, tanggal, alasan)
                         VALUES ($karyawan_id, '$tanggal', '$alasan')");

    echo "<div class='alert'>Pengajuan cuti berhasil!</div>";
}
?>

<form method="POST">
    <label>Pilih Karyawan:</label>
    <select name="karyawan">
        <?php
        $q = mysqli_query($conn, "SELECT * FROM karyawan");
        while ($r = mysqli_fetch_assoc($q)) {
            echo "<option value='".$r['id']."'>".$r['nama']."</option>";
        }
        ?>
    </select>

    <label>Tanggal Cuti:</label>
    <input type="date" name="tanggal">

    <label>Alasan:</label>
    <textarea name="alasan"></textarea>

    <button type="submit" name="submit">Ajukan</button>
</form>
</div>

</body>
</html>
