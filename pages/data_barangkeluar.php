<?php
include('config/config.php');
?>
<div class="row">
  <div class="col-lg-12">
    <div class="page-header">
      <h1>Data Barang Keluar</h1>
      <div class="text-right" style="margin-top: -4%;">
        <a href="pages/cetak_barangkeluar.php" target="_blank" class="btn btn-default " styles=""><i
            class="fa fa-print "></i> Print </a>
      </div>
    </div>
  </div>
  <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <div class="text-right" style="margin-top: -0%;">
          <form action="barangkeluar.php?page=databarangkeluar" method="GET">
            <label>Cari </label>
            <input type="text" name="cari">
            <input type="submit" value="Search">
          </form>

          <?php
          if (isset($_GET['cari'])) {
            $cari = $_GET['cari'];
            echo "<b>Hasil pencarian : " . $cari . "</b>";
          }
          ?>
        </div>
      </div>
      <!-- /.panel-heading -->
      <div class="panel-body">
        <table width="100%" class="table table-striped table-bordered table-hover" cellpadding="0" cellspacing="0"
          id="dataTables-example">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Transaksi</th>
              <th>Kode Barang</th>
              <th>Nama Barang</th>
              <th>Tanggal Keluar</th>
              <th>Penerima</th>
              <th>Jumlah Keluar</th>
            </tr>
          </thead>
          <tbody>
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

            if (isset($_GET['cari'])) {
              $cari = $_GET['cari'];
              $data = mysqli_query($conn, "select * from tbl_keluarbarang where kode_barang like '%" . $cari . "%' || penerima like '%" . $cari . "%' || nama_barang like '%" . $cari . "%'");
            } else {
              $data = mysqli_query($conn, "select * from tbl_keluarbarang");
            }

            $no = 1;
            while ($row = mysqli_fetch_array($data)) {

            ?>
            <tr>
              <td><?php echo $no++ ?></td>
              <td><?php echo $row['no_transaksi'] ?></td>
              <td><?php echo $row['kode_barang'] ?></td>
              <td><?php echo $row['nama_barang'] ?></td>
              <td><?php echo formatTanggal($row['tgl_keluar']) ?></td>
              <td><?php echo $row['penerima'] ?></td>
              <td><?php echo $row['jumlah_keluar'] ?></td>
            </tr>
            <?php }
            ?>
          </tbody>
        </table>
        <!-- /.table-responsive -->

      </div>
      <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
  </div>
  <!-- /.col-lg-12 -->
</div>
<!-- /.row -->