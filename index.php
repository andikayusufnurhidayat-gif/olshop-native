<?php
require 'functions.php';
$barang = query("SELECT * FROM barang");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="tampilan.css">
</head>
<body>

<h1>Daftar Produk</h1>
<a href="tambahdata.php" class="tambah">+ Tambah Data Barang</a>

<div class="badan utama">
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Nama Produk</th>
            <th>harga</th>
            <th>stok</th>
            <th>Size</th>
            <th>Warna</th>
            <th>Aksi</th>
            <th>Gambar</th>
        </tr>

        <?php $i = 1; ?>
        <?php foreach ($barang as $row) : ?>
        <tr>
            <td><?= $i; ?></td>
            <td><?= $row["kategori"]; ?></td>
            <td><?= $row["nama"]; ?></td>
            <td><?=$row["harga"]; ?></td>
            <td><?=$row["stok"]; ?></td>
            <td><?= $row["ukuran"]; ?></td>
            <td><?= $row["warna"]; ?></td>
            <td>
                <a href="ubah.php?id=<?= $row['id']; ?>">Ubah</a> |
                <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('YAKIN?');">Hapus</a>          
                </td>
                <td>
                <?php if ($row['gambar']) : ?>
                <img src="images/<?= $row['kategori']; ?>/<?= $row['gambar']; ?>" width="80">
                <?php else : ?>
                <small>Tidak ada gambar</small>
                <?php endif; ?>
                </td>

        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
