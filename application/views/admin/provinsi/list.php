<p>
  <a href="<?php echo base_url('admin/provinsi/koordinat') ?>" class="btn btn-success">
    <i class="fa fa-file-excel-o"></i> Import Koordinat</a>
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
        <th>Nama</th>
        <th>Kode</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Highmap Setting</th>
        <th>Aktif</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

      <?php $i=1; foreach($provinsi as $provinsi) { ?>

        <tr class="odd gradeX">
          <td><?php echo $i ?></td>
          <td><?php echo $provinsi->nama_provinsi ?></td>
          <td><?php echo $provinsi->id_provinsi ?></td>
          <td><?php echo $provinsi->latitude ?></td>
          <td><?php echo $provinsi->longitude ?></td>
          <td><small>
            Kode: <?php echo $provinsi->kode_highmap ?>
            <br>Name: <?php echo $provinsi->name_highmap ?>
            <br>Number: <?php echo $provinsi->nomor_highmap ?>
          </small></td>
          <td><?php if($provinsi->aktif==1) { echo 'Aktif'; }else{ echo 'Non Aktif'; } ?></td>
          <td>
            
            <a href="<?php echo base_url('admin/provinsi/edit/'.$provinsi->id_provinsi) ?>" 
              class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>

              <?php include('delete.php'); ?>

            </td>
          </tr>

          <?php $i++; } ?>

        </tbody>
      </table>