<p><a href="<?php echo base_url('admin/kegiatan/tambah') ?>" class="btn btn-primary">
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
          <th>Nama Pajero</th>
          <th>Jenis Kegiatan</th>
          <th>Tanggal</th>
          <th>Lokasi</th>
          <th>Foto</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>

        <?php $i=1; foreach($kegiatan as $kegiatan) { ?>

          <tr class="odd gradeX">
            <td><?php echo $i ?></td>
            <td><?php echo $kegiatan->nama ?></td>
            <td><?php echo $kegiatan->nama_kegiatan ?></td>
            <td><?php echo $kegiatan->tanggal ?></td>
            <td>Kelurahan: <?php echo $kegiatan->nama_kelurahan ?><br>RW : <?php echo $kegiatan->rw ?><br><?php echo $kegiatan->lokasi ?></td>
            <td><img src="<?php echo base_url('assets/upload/image/thumbs/'.$kegiatan->foto) ?>" class="img img-responsive img-thumbnail" width="60"></td>
            <td>
             <div class="btn-group-horizontal">

              <a href="<?php echo base_url('admin/kegiatan/edit/'.$kegiatan->id_kegiatan) ?>" 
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