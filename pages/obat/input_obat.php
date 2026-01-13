<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">Obat</h1>
  </div>
  <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        Input Obat Baru
      </div>
      <div class="panel-body">
        <div class="row">
          <div class="col-lg-6">
            <form action="pages/obat/proses.php?aksi=tambah" method="post" enctype="multipart/form-data">
              <div class="form-group">
                <label>Nama Obat</label>
                <input type="text" name="nama_obat" class="form-control">
              </div>
              <div class="form-group">
                <label>Tanggal Kadaluarsa</label>
                <input type="date" name="tgl_kadaluarsa" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" required>
              </div>
              <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" required>
              </div>
              <div class="form-group">
                <button type="submit" name="submit" value="Simpan" class="btn btn-default"
                  style="background-color: #333; color: #fff;">Submit</button>
                <a href='?page=datajadwal' class="btn btn-default">Batal</a>
              </div>
          </div>
          <!-- /.col-lg-6 (nested) -->
          <div class="col-lg-6">
            <div class="form-group">
              <label>Jenis Obat</label>
              <select name="jenis_obat" class="form-control" required>
                <option value="">Pilih Jenis</option>
                <option value="Antihistamin">Antihistamin</option>
                <option value="Antibiotik">Antibiotik</option>
                <option value="Analgesik">Analgesik</option>
              </select>
            </div>
            <div class="form-group">
              <label>Keterangan</label>
              <input type="text" name="keterangan" class="form-control">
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