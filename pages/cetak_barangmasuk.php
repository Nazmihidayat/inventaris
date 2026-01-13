<!DOCTYPE html>
<html>

<head>
  <title>LAPORAN BARANG MASUK</title>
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

    <h3>LAPORAN BARANG MASUK</h3>
  </center>

  <?php
    include  '../config/config.php';
    session_start();
    ?>

  <table border="1" style="width: 100%">
    <tr>
      <th>No</th>
      <th>Kode Masuk Barang</th>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Jumlah Masuk</th>
      <th>Tanggal Masuk</th>
      <th>Kode Supplier</th>
    </tr>
    <?php
        $no = 1;
        $date = date("d-m-Y");
        $sql = mysqli_query($conn, "select * from tbl_masukbarang");
        while ($data = mysqli_fetch_array($sql)) {
        ?>
    <tr>
      <td><?php echo $no++; ?></td>
      <td><?= $data['id_masukbarang'] ?></td>
      <td><?= $data['kode_barang'] ?></td>
      <td><?= $data['nama_barang'] ?></td>
      <td><?= $data['jumlah_masuk'] ?></td>
      <td><?= $data['tgl_masuk'] ?></td>
      <td><?= $data['kode_supplier'] ?></td>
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