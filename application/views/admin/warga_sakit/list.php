

  <p><a href="<?php echo base_url('admin/warga_sakit/tambah/') ?>" class="btn btn-primary">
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
      <table id="example1" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Kelurahan</th>
            <th>RW</th>
            <th>Jenis penyakit</th>
            <th>Jumlah</th>
            <th>Tahun</th>
            <th>Longitude</th>
            <th>Latitude</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>

          <?php $i=1; foreach($warga as $warga) { ?>

            <tr class="odd gradeX">
              <td><?php echo $i ?></td>
              <td><?php echo $warga->nama ?></td>
              <td><?php echo $warga->tgl_lahir ?></td>
              <td><?php echo $warga->nama_kelurahan ?></td>
              <td><?php echo $warga->rw ?></td>
              <td><?php echo $warga->alamat ?></td>
              <td><?php echo $warga->diagnosa ?></td>
              <td><?php echo $warga->nama_penyakit ?></td>
              <td>
                
                <a href="<?php echo base_url('admin/warga_sakit/edit/'.$warga->id_data_penyakit) ?>" 
                  class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Ubah</a>

                  
                  <!-- <?php include('hapus.php'); ?> -->
                </td>
              </tr>

              <?php $i++; } ?>

            </tbody>
          </table>
          <div class="box-body table-responsive no-padding">