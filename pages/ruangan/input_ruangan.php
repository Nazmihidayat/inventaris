<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">Kendaraan</h1>
  </div>
  <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        Input Kendaraan Baru
      </div>
      <div class="panel-body">
        <div class="row">
          <div class="col-lg-6">
            <form action="pages/ruangan/proses.php?aksi=tambah" method="post" enctype="multipart/form-data">
              <div class="form-group">
                <label>Kode Ruangan</label>
                <input type="text" name="id_ruangan" value="<?= $hasilkoderuangan ?>" class="form-control" readonly>
              </div>
              <div class="form-group">
                <label>Nama Ruangan</label>
                <input type="text" placeholder="Nama Ruangan" name="nama_ruangan" class="form-control" required>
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