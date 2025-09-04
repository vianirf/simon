
<p><a href="<?php echo base_url('admin/penyakit/tambah') ?>" class="btn btn-primary">
  <i class="fa fa-plus"></i> Tambah</a></p>

  <?php
// Notifikasi
  if($this->session->flashdata('sukses')) {
    echo '<div class="alert alert-success">';
    echo $this->session->flashdata('sukses');
    echo '</div>';
  }
  ?>

  <div class="box-body table-responsive no-padding">
    <table class="table table-striped table-bordered table-hover" id="example1">
      <thead>
        <tr>
          <th>#</th>
          <th>penyakit</th>
          <th>icon</th>
          <th width="15%">Action</th>
        </tr>
      </thead>
      <tbody>

        <?php $i=1; foreach($penyakit as $penyakit) { ?>

          <tr class="odd gradeX">
            <td><?php echo $i ?></td>
            <td><?php echo $penyakit->nama_penyakit ?></td>
            <td>
              <img src="<?php echo base_url('assets/upload/image/thumbs/'.$penyakit->icon) ?>" width="60">
            </td>
            <td>

              <a href="<?php echo base_url('admin/penyakit/edit/'.$penyakit->id_penyakit) ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit">edit</i></a>

                <?php include('hapus.php'); ?>

              </td>
            </tr>

            <?php $i++; } ?>

          </tbody>
        </table>
        <div class="box-body table-responsive no-padding">