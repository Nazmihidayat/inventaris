<!DOCTYPE html>
<html>

<head>
  <title>LAPORAN OBAT</title>

  <style>
    table,
    tr,
    td,
    th {
      border-collapse: collapse;
      border: 1px solid black;
      padding: 3px;
    }
  </style>
</head>

<body>
  <img style="position: absolute;margin-left: 40px; margin-top: 5px; width: 60px;" src="../../img/provinsi.png">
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

    <h3>LAPORAN OBAT</h3>
  </center>

  <?php
  include('../../config/config.php');
  session_start();
  ?>

  <table border="1" style="width: 100%;">
    <tr>
      <th width="1%">No</th>
      <th>Nama Obat</th>
      <th>Tanggal Kadaluarsa</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Jenis Obat</th>
      <th>Keterangan</th>
    </tr>
    <?php
    function formatTanggal($tanggal)
    {
      // Ubah tanggal ke format Unix timestamp
      $timestamp = strtotime($tanggal);

      // Daftar nama bulan dalam bahasa Indonesia
      $bulanIndo = array(
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
      );

      // Pisahkan bagian hari, bulan, dan tahun dari tanggal
      $hari = date('j', $timestamp);
      $bulan = $bulanIndo[(int)date('n', $timestamp)];
      $tahun = date('Y', $timestamp);

      // Susun kembali dalam format "d MMMM y"
      return $hari . ' ' . $bulan . ' ' . $tahun;
    }

    $no = 1;
    $date = date("d-m-Y");
    $sql = mysqli_query($conn, "select * from obat");
    while ($data = mysqli_fetch_array($sql)) {
    ?>
      <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['nama_obat'] ?></td>
        <td><?php echo formatTanggal($data['tgl_kadaluarsa']) ?></td>
        <td><?php echo $data['harga'] ?></td>
        <td><?php echo $data['stok'] ?></td>
        <td><?php echo $data['jenis_obat'] ?></td>
        <td><?php echo $data['keterangan'] ?></td>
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