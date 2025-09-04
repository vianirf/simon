<p><a href="<?php echo base_url('admin/petugas/tambah') ?>" class="btn btn-primary">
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
          <th>Foto</th>
          <th>Nama</th>
          <th>Nip</th>
          <th>Jabatan</th>
          <th>Kontak</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>

        <?php $i=1; foreach($petugas as $petugas) { ?>

          <tr class="odd gradeX">
            <td><?php echo $i ?></td>
            <td><img src="<?php echo base_url('assets/upload/image/'.$petugas->foto) ?>" class="img img-responsive img-thumbnail" width="60"></td>
             <!-- <td><img src="<?php echo base_url('assets/upload/image/thumbs/'.$petugas->foto) ?>" class="img img-responsive img-thumbnail" width="60"></td> -->
            <td><?php echo $petugas->nama ?></td>
            <td><?php echo $petugas->nip ?></td>
            <td><?php echo $petugas->nama_jabatan ?></td>
            <td><?php echo $petugas->kontak ?></td>
            <td>
             <div class="btn-group-horizontal">

              <a href="<?php echo base_url('admin/petugas/edit/'.$petugas->id_petugas) ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> ubah</a>

                <?php include('hapus.php'); ?>

                  </div>

                </div>

              </td>
            </tr>

            <?php $i++; } ?>

          </tbody>
        </table>
      </div>