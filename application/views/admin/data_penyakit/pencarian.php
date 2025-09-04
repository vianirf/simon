 <h3 class="box-title"><i class="fa fa-search"></i> Pencarian Data</h3>
<?php include('form.php') ?>

<p><a href="<?php echo base_url('admin/data_penyakit/tambah') ?>" class="btn btn-primary">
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

          <?php $i=1; foreach($penyakit as $penyakit) { ?>

            <tr class="odd gradeX">
              <td><?php echo $i ?></td>
              <td><?php echo $penyakit->nama_kelurahan ?></td>
              <td><?php echo $penyakit->rw ?></td>
              <td><?php echo $penyakit->nama_penyakit ?></td>
              <td><?php echo $penyakit->jumlah ?></td>
              <td><?php echo $penyakit->tahun ?></td>
              <td><?php echo $penyakit->longitude ?></td>
              <td><?php echo $penyakit->latitude ?></td>
              <td>
                
                <a href="<?php echo base_url('admin/data_penyakit/edit_penyakit/'.$penyakit->id_data_penyakit) ?>" 
                  class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Ubah</a>

                  
                  <?php include('hapus.php'); ?>
                </td>
              </tr>

              <?php $i++; } ?>

            </tbody>
          </table>
          <div class="box-body table-responsive no-padding">


      <script>
        $("#id_rw").chained("#id_kelurahan");
    </script>

    <script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>