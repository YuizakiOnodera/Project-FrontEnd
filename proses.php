<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Input Laporan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Hasil Input Laporan</h1>
</header>

<main>
<section>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST["nama"]);
    $perangkat = htmlspecialchars($_POST["perangkat"]);
    $kerusakan = htmlspecialchars($_POST["kerusakan"]);
    $lokasi = htmlspecialchars($_POST["lokasi"]);
    $keterangan = htmlspecialchars($_POST["keterangan"]);
}
?>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Nama Pelapor</th>
            <th>Jenis Perangkat</th>
            <th>Jenis Kerusakan</th>
            <th>Lokasi</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?= $nama ?></td>
            <td><?= $perangkat ?></td>
            <td><?= $kerusakan ?></td>
            <td><?= $lokasi ?></td>
            <td><?= $keterangan ?></td>
        </tr>
    </tbody>
</table>

<br>
<a href="index.html" class="btn-kembali">Kembali ke Form</a>

</section>
</main>

</body>
</html>
