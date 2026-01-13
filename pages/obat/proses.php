<?php
include('../../config/config.php');

$aksi = $_GET["aksi"];

if ($aksi == "tambah") {

    // bagian tambah
    $nama_obat = $_POST['nama_obat'];
    $tgl_kadaluarsa = $_POST['tgl_kadaluarsa'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $jenis_obat = $_POST['jenis_obat'];
    $keterangan = $_POST['keterangan'];

    mysqli_query($conn, "INSERT INTO obat VALUES (0, '$nama_obat', '$tgl_kadaluarsa', '$harga', '$stok', '$jenis_obat', '$keterangan')");

    echo "<script>alert('Data tersimpan'); window.location.href='../../index.php?page=dataobat';</script>";
} else if ($aksi == "update") {

    // bagian update
    $nama_obat = $_POST['nama_obat'];
    $tgl_kadaluarsa = $_POST['tgl_kadaluarsa'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $jenis_obat = $_POST['jenis_obat'];
    $keterangan = $_POST['keterangan'];
    $id = $_POST["id"];

    mysqli_query($conn, "UPDATE obat SET 
        nama_obat = '$nama_obat',
        tgl_kadaluarsa = '$tgl_kadaluarsa',
        harga = '$harga',
        stok = '$stok',
        jenis_obat = '$jenis_obat',
        keterangan = '$keterangan'
        WHERE id = '$id'
    ");

    echo "<script>alert('Data diupdate'); window.location.href='../../index.php?page=dataobat';</script>";
} else if ($aksi == "hapus") {

    // Bagian hapus
    $id = $_GET["id"];

    mysqli_query($conn, "DELETE FROM obat WHERE id = '$id'");

    echo "<script>alert('Data dihapus'); window.location.href='../../index.php?page=dataobat';</script>";
}
