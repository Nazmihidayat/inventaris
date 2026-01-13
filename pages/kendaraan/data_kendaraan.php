<?php
include('config/config.php');
?>

<div class="row">
  <div class="col-lg-12">
    <div class="page-header">
      <h1>Data Kendaraan</h1>
      <div class="text-right" style="margin-top: -4%;">
        <a href="pages/kendaraan/cetak.php" target="_blank" class="btn btn-default " styles=""><i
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
        <a href="index.php?page=kendaraanbaru" class="btn btn-default " styles=""><i
            class="glyphicon glyphicon-plus "></i>
          Tambah Data </a>
        <div class="text-right" style="margin-top: -4%;">
          <form action="index.php" method="GET">
            <label>Cari </label>
            <input type="hidden" name="page" value="datakendaraan">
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
              <th>Kode Kendaraan</th>
              <th>Nama Kendaraan</th>
              <th>Merek</th>
              <th>Spesifikasi</th>
              <th>Lokasi Penyimpanan</th>
              <th>Jumlah</th>
              <th>Kategori</th>
              <th>Kondisi</th>
              <th>Batas Perawatan (meter)</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php

            function getBaseUrl()
            {
              $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
              $host = $_SERVER['HTTP_HOST'];

              return $protocol . $host;
            }

            $baseUrl = getBaseUrl();

            if (isset($_GET['cari'])) {
              $cari = $_GET['cari'];
              $data = mysqli_query($conn, "select * from tbl_kendaraan where kode like '%" . $cari . "%' || nama like '%" . $cari . "%'");
            } else {
              $data = mysqli_query($conn, "select * from tbl_kendaraan");
            }

            $no = 1;
            while ($row = mysqli_fetch_array($data)) {

            ?>
            <tr>
              <td><?php echo $no++ ?></td>
              <td><?php echo $row['kode'] ?></td>
              <td><?php echo $row['nama'] ?></td>
              <td><?php echo $row['merek'] ?></td>
              <td><?php echo $row['spesifikasi'] ?></td>
              <td><?php echo $row['lokasi'] ?></td>
              <td><?php echo $row['jumlah'] ?></td>
              <td><?php echo $row['kategori'] ?></td>
              <td><?php echo $row['kondisi'] ?></td>
              <td><?php echo $row['meter_perawatan'] ?></td>
              <td><a href="index.php?page=kendaraanedit&id=<?= $row['kode'] ?>">Edit</a> - <a
                  href="pages/kendaraan/proses.php?aksi=hapus&kode=<?= $row['kode'] ?>"
                  onclick="return confirm('Yakin mau dihapus?');">Hapus</a>
              </td>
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
<!-- jQuery -->