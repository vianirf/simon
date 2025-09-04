<p><a href="<?php echo base_url('admin/p_esensial/tambah') ?>" class="btn btn-primary">
  <i class="fa fa-plus"></i> Tambah</a></p>

  <?php
// Notifikasi
  if($this->session->flashdata('sukses')) {
    echo '<div class="alert alert-info">';
    echo $this->session->flashdata('sukses');
    echo '</div>';
  }
  ?>

  <div class="box-body table-responsive no-padding">
    <table class="table table-striped table-bordered table-hover" id="example1">
      <thead>
        <tr>
          <th>#</th>
          <th>Jenis Kegiatan</th>
          <th>Informasi</th>
          <th>Foto</th>
          <th>Tanggal</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>

        <?php $i=1; foreach($p_esensial as $p_esensial) { ?>

          <tr class="odd gradeX">
            <td><?php echo $i ?></td>
            <td><?php echo $p_esensial->nama_esensial ?></td>
            <td><?php echo $p_esensial->informasi ?></td>
            <td><img src="<?php echo base_url('assets/upload/image/thumbs/'.$p_esensial->foto) ?>" class="img img-responsive img-thumbnail" width="60"></td>
            <td><?php echo $p_esensial->tanggal ?></td>
            <td>
             <div class="btn-group-horizontal">

              <a href="<?php echo base_url('admin/p_esensial/edit/'.$p_esensial->id_data_esensial) ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> ubah</a>

                <!-- <?php include('hapus.php'); ?> -->

                  </div>

                </div>

              </td>
            </tr>

            <?php $i++; } ?>

          </tbody>
        </table>
      </div>