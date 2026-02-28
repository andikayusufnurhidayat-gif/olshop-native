<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$conn = mysqli_connect("localhost", "root", "", "olshop");
if (!$conn) {
    die("Koneksi gagal");
}

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

    function uploadGambar($kategori) {
    $namaFile = $_FILES['gambar']['name'];
    $tmpName = $_FILES['gambar']['tmp_name'];
    $error = $_FILES['gambar']['error'];
    $size = $_FILES['gambar']['size'];

    if ($error === 4) return false;

    $extValid = ['jpg','jpeg','png'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ext, $extValid)) return false;

    // BATAS UKURAN 2MB
    if ($size > 2000000) {
        echo "Ukuran terlalu besar";
        exit;
    }

    $namaBaru = uniqid().'.'.$ext;
    move_uploaded_file($tmpName, "images/$kategori/$namaBaru");
    return $namaBaru;
}

function tambah($data){
    global $conn;

    $kategori = htmlspecialchars($data["kategori"]);
    $nama = htmlspecialchars($data["nama"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);
    $ukuran = htmlspecialchars($data["ukuran"]);
    $warna = htmlspecialchars($data["warna"]);

    $gambar = uploadGambar($kategori);
    if (!$gambar) {
        echo "Upload gagal";
        exit;
    }

    $query = "INSERT INTO barang
        (kategori,nama,harga,stok,ukuran,warna,gambar)
        VALUES
        ('$kategori','$nama','$harga','$stok','$ukuran','$warna','$gambar')";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function ubah($data){
    global $conn;

    $id = $data["id"];
    $kategori = htmlspecialchars($data["kategori"]);
    $nama = htmlspecialchars($data["nama"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);
    $ukuran = htmlspecialchars($data["ukuran"]);
    $warna = htmlspecialchars($data["warna"]);
    $gambarLama = $data["gambarLama"];

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        // hapus gambar lama
        $barang = query("SELECT kategori FROM barang WHERE id=$id")[0];
        unlink("images/".$barang['kategori']."/".$gambarLama);

        // upload gambar baru
        $gambar = uploadGambar($kategori);
    }

    $query = "UPDATE barang SET
        kategori='$kategori',
        nama='$nama',
        harga='$harga',
        stok='$stok',
        ukuran='$ukuran',
        warna='$warna',
        gambar='$gambar'
        WHERE id=$id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function hapus($id){
    global $conn;

    // ambil data gambar dulu
    $barang = query("SELECT kategori, gambar FROM barang WHERE id = $id")[0];

    // hapus file gambar
    $path = "images/".$barang['kategori']."/".$barang['gambar'];
    if (file_exists($path)) {
        unlink($path);
    }

    // hapus data DB
    mysqli_query($conn, "DELETE FROM barang WHERE id = $id");

    return mysqli_affected_rows($conn);
}
