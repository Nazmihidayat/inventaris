<?php
include('config/config.php');
?>

<div class="row">
  <div class="col-lg-12">
    <div class="page-header">
      <h1>Data Obat</h1>
      <div class="text-right" style="margin-top: -4%;">
        <a href="pages/obat/cetak.php" target="_blank" class="btn btn-default " styles=""><i class="fa fa-print "></i>
          Print </a>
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
        <a href="index.php?page=obatbaru" class="btn btn-default " styles=""><i class="glyphicon glyphicon-plus "></i>
          Tambah Data </a>
        <div class="text-right" style="margin-top: -4%;">
          <form action="index.php" method="GET">
            <label>Cari </label>
            <input type="hidden" name="page" value="dataobat">
            <input type="text" name="cari" placeholder="cari ..."
              title="Pencarian kode obat, kode inventaris dan status...">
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
              <th>Nama Obat</th>
              <th>Tanggal Kadaluarsa</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Jenis Obat</th>
              <th>Keterangan</th>
              <th>Aksi</th>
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

            function getBaseUrl()
            {
              $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
              $host = $_SERVER['HTTP_HOST'];

              return $protocol . $host;
            }

            $baseUrl = getBaseUrl();

            if (isset($_GET['cari'])) {
              $cari = $_GET['cari'];
              $data = mysqli_query($conn, "select * from obat");
            } else {
              $data = mysqli_query($conn, "select * from obat");
            }

            $no = 1;
            while ($row = mysqli_fetch_array($data)) {

            ?>
              <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $row['nama_obat'] ?></td>
                <td><?php echo formatTanggal($row['tgl_kadaluarsa']) ?></td>
                <td><?php echo $row['harga'] ?></td>
                <td><?php echo $row['stok'] ?></td>
                <td><?php echo $row['jenis_obat'] ?></td>
                <td><?php echo $row['keterangan'] ?></td>
                <td><a href="index.php?page=obatedit&id=<?= $row['id'] ?>">Edit</a> - <a
                    href="pages/obat/proses.php?aksi=hapus&id=<?= $row['id'] ?>"
                    onclick="return confirm('Yakin mau dihapus?');" data-kode="<?= $row['id'] ?>">Hapus</a>
                </td>
              </tr>
            <?php }
            ?>
          </tbody>
        </table>
        <!-- /.table-responsive -->

        <!-- Modal -->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Pemeliharaan sudah dilakukan?</h4>
              </div>
              <div class="modal-body">
                <form action="pages/jadwal/proses.php?aksi=selesai" method="post" enctype="multipart/form-data">
                  <input type="hidden" id="hiddenInput" name="kode">
                  <div class="form-group">
                    <div class="form-group">
                      <label>Keterangan</label>
                      <textarea rows="4" name="keterangan" class="form-control" required></textarea>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <!-- Modal -->
        </div>

        <script>
          // Ambil semua elemen <a> yang membuka modal
          var modalTriggers = document.querySelectorAll('a[data-toggle="modal"]');

          modalTriggers.forEach(function(trigger) {
            trigger.addEventListener('click', function(event) {
              // Cari elemen <a> sebelumnya
              var prevLink = trigger.previousElementSibling;

              // Ambil nilai data-kode dari elemen sebelumnya
              var kode = prevLink.getAttribute('data-kode');

              // Set nilai input hidden di dalam modal
              var hiddenInput = document.getElementById('hiddenInput');
              hiddenInput.value = kode;
            });
          });
        </script>
        <!-- /.panel-body -->
      </div>
      <!-- /.panel -->
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
  <!-- jQuery -->