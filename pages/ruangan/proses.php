<?php
include('../../config/config.php');

$aksi = $_GET["aksi"];

if ($aksi == "tambah") {

    $id_ruangan = $_POST["id_ruangan"];
    $nama_ruangan = $_POST["nama_ruangan"];

    mysqli_query($conn, "INSERT INTO tbl_ruangan VALUES('$id_ruangan', '$nama_ruangan')");

    echo "<script>alert('Data tersimpan'); window.location.href='../../index.php?page=dataruangan';</script>";
} else if ($aksi == "update") {

    $id_ruangan = $_POST["id_ruangan"];
    $nama_ruangan = $_POST["nama_ruangan"];


    mysqli_query($conn, "UPDATE tbl_ruangan SET nama_ruangan='$nama_ruangan'WHERE id_ruangan='$id_ruangan'");

    echo "<script>alert('Data diupdate'); window.location.href='../../index.php?page=dataruangan';</script>";
} else if ($aksi == "hapus") {

    $id_ruangan = $_GET["id_ruangan"];

    mysqli_query($conn, "DELETE FROM tbl_ruangan WHERE id_ruangan='$id_ruangan'");

    echo "<script>alert('Data dihapus'); window.location.href='../../index.php?page=dataruangan';</script>";
}
