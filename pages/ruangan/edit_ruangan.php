<?php

// Ambil data
$kode  = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tbl_ruangan WHERE id_ruangan='$kode' LIMIT 1");
$data  = mysqli_fetch_assoc($query);
?>

<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">Ruangan</h1>
  </div>
  <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        Edit Ruangan
      </div>
      <div class="panel-body">
        <div class="row">
          <div class="col-lg-6">
            <form action="pages/ruangan/proses.php?aksi=update" method="post" enctype="multipart/form-data">
              <div class="form-group">
                <label>Kode Ruangan</label>
                <input type="text" name="id_ruangan" value="<?= $data['id_ruangan'] ?>" class="form-control" readonly>
              </div>
              <div class="form-group">
                <label>Nama Ruangan</label>
                <input type="text" placeholder="Masukan Kendaraan" value="<?= $data['nama_ruangan'] ?>" name="nama_ruangan"
                  class="form-control" required>
              </div>
              <div class="form-group">
                <button type="submit" name="submit" value="Simpan" class="btn btn-default"
                  style="background-color: #333; color: #fff;">Submit</button>
                <a href='?page=dataruangan' class="btn btn-default">Batal</a>
              </div>
          </div>
          </form>
        </div>
        <!-- /.col-lg-6 (nested) -->
      </div>
      <!-- /.row (nested) -->
    </div>
    <!-- /.panel-body -->
  </div>
  <!-- /.panel -->
</div>
<!-- /.col-lg-12 -->
</div>
<!-- /.row -->