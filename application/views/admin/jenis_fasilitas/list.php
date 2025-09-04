
<p><a href="<?php echo base_url('admin/jenis_fasilitas/tambah') ?>" class="btn btn-primary">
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
          <th>jenis fasilitas</th>
          <th>icon</th>
          <th width="15%">Action</th>
        </tr>
      </thead>
      <tbody>

        <?php $i=1; foreach($jenis as $jenis) { ?>

          <tr class="odd gradeX">
            <td><?php echo $i ?></td>
            <td>
              <img src="<?php echo base_url('assets/upload/image/thumbs/'.$jenis->icon) ?>" width="60">
            </td>
            <td><?php echo $jenis->jenis ?></td>
            <td>

              <a href="<?php echo base_url('admin/jenis_fasilitas/edit/'.$jenis->id_jenis_fasilitas) ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>

                <?php include('delete.php'); ?>

              </td>
            </tr>

            <?php $i++; } ?>

          </tbody>
        </table>
        <div class="box-body table-responsive no-padding">