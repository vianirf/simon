<!-- Button trigger modal -->
<p><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
  <i class="fa fa-plus"></i> Tambah
</button></p>
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">Tambah Brosur</h4>
      </div>

      <div class="modal-body">

        <?php 
        echo form_open_multipart(base_url('admin/pelayanan/add/'.$pelayanan->id_pelayanan)) 
        ?>

        <div class="form-group">
          <label>Nama Brosur</label>
          <input type="text" name="nama" class="form-control" value="<?php echo set_value('nama') ?>" placeholder="Nama Brosur" required>
        </div>

        <div class="form-group">
          <label>tahun</label>
          <input type="number" name="tahun" class="form-control" value="<?php echo set_value('tahun') ?>" placeholder="Tahun" required>
        </div>

        <div class="form-group">
          <label>Status</label>
          <select name="status" class="form-control" id="status">
            <option value="Aktif">Aktif</option>
            <option value="Tidak">Tidak Aktif</option>
          </select>
          
        </div>

        <div class="form-group">
          <label>Gambar</label>
          <input type="file" name="gambar" class="form-control" required="required" placeholder="Upload gambar">
        </div>


        <div class="form-group">
          <input type="submit" name="submit" class="btn btn-primary" value="Simpan brosur">
        </div>

        <?php
// Form close
        echo form_close();
        ?>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>