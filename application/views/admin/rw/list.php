

<?php echo form_open(base_url('admin/kelurahan/proses/'.$kelurahan->id_kelurahan)) ?>


<p>
  <div class="btn-group">
    <a href="<?php echo base_url('admin/kelurahan/tambah_rw/'.$kelurahan->id_kelurahan) ?>" class="btn btn-primary btn-lg"><i class="fa fa-plus"></i> Tambah RW</a>

    <a href="<?php echo base_url('admin/kelurahan/koordinat_rw/'.$kelurahan->id_kelurahan) ?>" class="btn btn-success btn-lg"><i class="fa fa-map"></i> Update Data Koordinat</a>

    <button type="submit" class="btn btn-danger btn-lg" name="hapus">
      <i class="fa fa-trash-o"></i> Hapus
    </button>

    <a href="<?php echo base_url('admin/kelurahan') ?>" class="btn btn-info btn-lg"><i class="fa fa-backward"></i> Kembali ke Kelurahan</a>

    
  </div>
</p>


  <?php
// Notifikasi
  if($this->session->flashdata('sukses')) {
    echo '<div class="alert alert-success">';
    echo $this->session->flashdata('sukses');
    echo '</div>';
  }
  ?>

<div class="table-responsive mailbox-messages">
  <table class="table table-striped table-bordered table-hover" id="example1">
    <thead>
      <tr>
        <th width="5%">NO</th>
        <th>Nama Kel.</th>
        <th>RW</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Keterangan</th>
        <th>Coordinats</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

      <?php $i=1; foreach($rw as $rw) { ?>

        <tr class="odd gradeX">
          <td class="text-center"><input type="checkbox" name="id_rw[]" value="<?php echo $rw->id_rw ?>"><br>
            <?php echo $i ?>
          </td>
          <td><?php echo $rw->nama_kelurahan ?></td>
          <td><?php echo $rw->rw ?><br><small>id rw versi EIS:<br><?php echo $rw->rw_id ?></small></td>
          <td><?php echo $rw->latitude ?></td>
          <td><?php echo $rw->longitude ?></td>
          <td><textarea><?php echo $rw->koordinat ?></textarea></td>
          <td><?php if($rw->koordinat!='') { echo 'Update'; } ?></textarea></td>
          <td>
            <div class="btn-group">

              <a href="<?php echo base_url('admin/kelurahan/edit_rw/'.$rw->id_rw) ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit"></i>  Edit</a>
                
              <a href="<?php echo base_url('admin/kelurahan/delete_rw/'.$rw->id_rw.'/'.$rw->id_kelurahan) ?>" class="btn btn-danger btn-xs" onclick="redturn confirm('Yakin ingin menghapus data ini?')"><i class="fa fa-trash-o"></i> Delete</a>

            </div>
            </td>
          </tr>

          <?php $i++; } ?>

        </tbody>
      </table>
</div>

<?php echo form_close(); ?>