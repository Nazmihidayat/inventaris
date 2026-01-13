<!DOCTYPE html>
<html>

<head>
  <title>LAPORAN PEMINJAMAN BARANG</title>
</head>

<body>
  <img style="position: absolute;margin-left: 40px; margin-top: 5px; width: 60px;" src="../img/provinsi.png">
  <center>
    <p>
    <ol style="list-style-type: none; margin-left: 40px;">
      <li>PEMERINTAH PROVINSI KALIMANTAN SELATAN</li>
      <li>DINAS PENDIDIKAN DAN KEBUDAYAAN</li>
      <li style="font-size: larger;"><b> PUSAT LAYANAN DISABILITAS DAN PENDIDIKAN INKLUSI</b></li>
      <li style="font-size: smaller;">Jalan Perdagangan Komp. Bumi Indah Lestari II, Kuin Utara, Kayu Tangi, Banjarmasin
        - Kalimantan Selatan</li>
      <li style="font-size: smaller;">Telp. 0811 5132 424 - email: pldpi.provkalsel@gmail.com</li>
    </ol>
    </p>
    <ol style="list-style-type: none; ">
      <li></li>
      <hr />
      <li></li>
      <hr size="2" style="background-color: black; border-color: black;" />
    </ol>

    <h3>LAPORAN PEMINJAMAN BARANG</h3>
  </center>

  <?php
  include  '../config/config.php';
  session_start();
  ?>

  <table border="1" style="width: 100%">
    <tr>
      <th>No</th>
      <th>Nomor Pinjam</th>
      <th>Tanggal Pinjam</th>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Jumlah Pinjam</th>
      <th>Nama Peminjam</th>
      <th>Nama Ruangan</th>
      <th>Tanggal Kembali</th>
      <th>Keterangan</th>
    </tr>
    <?php
    $no = 1;
    $date = date("d-m-Y");
    $sql = mysqli_query($conn, "select * from tbl_pinjam join tbl_ruangan on tbl_ruangan.id_ruangan = tbl_pinjam.id_ruangan");
    while ($data = mysqli_fetch_array($sql)) {
    ?>
      <tr>
        <td><?php echo $no++; ?></td>
        <td><?= $data['nomor_pinjam'] ?></td>
        <td><?= $data['tgl_pinjam'] ?></td>
        <td><?= $data['kode_barang'] ?></td>
        <td><?= $data['nama_barang'] ?></td>
        <td><?= $data['jumlah_pinjam'] ?></td>
        <td><?= $data['peminjam'] ?></td>
        <td><?= $data['nama_ruangan'] ?></td>
        <td><?= $data['tgl_kembali'] ?></td>
        <td><?= $data['keterangan'] ?></td>
      </tr>
    <?php
    }
    ?>
  </table>

  <div class='footer'>
    <div style='margin-top:10px; text-align: right; '>Banjarmasin, <?= $date ?></div>
    <div style='margin-top:90px; margin-right:5px; text-align: right;'><?= $_SESSION['username'] ?></div>
  </div>
  <!-- <div class='page' align='center'>Hal - .$page.</div>; -->
  </div>

  <script>
    window.print();
  </script>

</body>

</html>