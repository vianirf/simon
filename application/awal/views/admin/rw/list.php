<!-- <p>
  <a href="<?php echo base_url('admin/rw/koordinat') ?>" class="btn btn-success">
    <i class="fa fa-file-excel-o"></i> Import Koordinat
  </a>
</p>
<br> -->


<p>
  <div class="btn-group">
    <a href="<?php echo base_url('admin/kelurahan/tambah_rw/'.$kelurahan->id_kelurahan) ?>" class="btn btn-primary btn-lg"><i class="fa fa-plus"></i> Tambah RW</a>

    <a href="<?php echo base_url('admin/kelurahan/koordinat_rw/'.$kelurahan->id_kelurahan) ?>" class="btn btn-success btn-lg"><i class="fa fa-map"></i> Update Data Koordinat</a>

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

  <table class="table table-striped table-bordered table-hover" id="example1">
    <thead>
      <tr>
        <th width="5%">#</th>
        <th>Nama Kel.</th>
        <th>RW</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Koordinat</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

      <?php $i=1; foreach($rw as $rw) { ?>

        <tr class="odd gradeX">
          <td><?php echo $i ?></td>
          <td><?php echo $rw->nama_kelurahan ?></td>
          <td><?php echo $rw->rw ?></td>
          <td><?php echo $rw->latitude ?></td>
          <td><?php echo $rw->longitude ?></td>
          <td><textarea><?php echo $rw->koordinat ?></textarea></td>
          <td><?php if($rw->koordinat!='') { echo 'Update'; } ?></textarea></td>
          <td>
            <div class="btn-group">

              <a href="<?php echo base_url('admin/kelurahan/edit_rw/'.$rw->id_rw) ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit"></i>  Edit</a>

                <?php // include('delete.php'); ?>
              </div>

            </td>
          </tr>

          <?php $i++; } ?>

        </tbody>
      </table>