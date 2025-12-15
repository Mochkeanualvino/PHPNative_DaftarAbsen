<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Absen Pulang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Absen Pulang</h2>

<?php
if (isset($_POST['submit'])) {
    $karyawan_id = $_POST['karyawan'];
    $tanggal = date("Y-m-d");
    $jam = date("H:i:s");

    mysqli_query($conn, "UPDATE absen SET jam_pulang='$jam'
                         WHERE karyawan_id=$karyawan_id AND tanggal='$tanggal'");

    echo "<div class='alert'>Absen pulang berhasil!</div>";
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

    <button type="submit" name="submit">Absen Pulang</button>
</form>
</div>

</body>
</html>
