<p>
    <?php include('tambah.php') ?>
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
        <th>Nama Kegiatan</th>
        <th>Keterangan</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

      <?php $i=1; foreach($jenis_keg as $jenis_keg) { ?>

        <tr class="odd gradeX">
          <td><?php echo $i ?></td>
          <td><?php echo $jenis_keg->nama_kegiatan ?></td>
          <td><?php echo $jenis_keg->keterangan ?></td>
          <td>
            
            <a href="<?php echo base_url('admin/jenis_kegiatan/edit/'.$jenis_keg->id_jenis_keg) ?>" 
              class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>

              <!-- <?php include('delete.php'); ?> -->

            </td>
          </tr>

          <?php $i++; } ?>

        </tbody>
      </table>