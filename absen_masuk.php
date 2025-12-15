<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Absen Masuk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Absen Masuk</h2>

<?php
if (isset($_POST['submit'])) {
    $karyawan_id = $_POST['karyawan'];
    $tanggal = date("Y-m-d");
    $jam = date("H:i:s");

    $cek = mysqli_query($conn, "SELECT * FROM absen WHERE karyawan_id=$karyawan_id AND tanggal='$tanggal'");
    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($conn, "INSERT INTO absen (karyawan_id, tanggal, jam_masuk) 
                            VALUES ($karyawan_id, '$tanggal', '$jam')");
    } else {
        mysqli_query($conn, "UPDATE absen SET jam_masuk='$jam' 
                            WHERE karyawan_id=$karyawan_id AND tanggal='$tanggal'");
    }

    echo "<div class='alert'>Absen masuk berhasil!</div>";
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

    <button type="submit" name="submit">Absen Masuk</button>
</form>
</div>

</body>
</html>
