<?php
include_once '../config/database.php';
include_once '../class/nama.php';

$database = new Database();
$db = $database->getConnection();

$produk = new Produk($db);
$data = $produk->tampilkanData();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Produk Jenis di Makanan</h2>

<table>
    <tr>
        <th>Produk</th>
        <th>Jenis</th>
        <th>Pembuat</th>
        <th>Rasa</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($row = $data->fetch(PDO::FETCH_ASSOC)) : ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['Jenis'] ?></td>
        <td><?= $row['pembuat'] ?></td>
        <td><?= $row['Rasa'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>