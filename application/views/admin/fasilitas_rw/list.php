 <h3 class="box-title"><i class="fa fa-search"></i> Pencarian Data</h3>
<?php include('form.php') ?>

<p><a href="<?php echo base_url('admin/fasilitas/tambah') ?>" class="btn btn-primary">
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
          <th>Jenis fasilitas</th>
          <th>Nama Fasilitas</th>
          <th>Longitude</th>
          <th>Latitude</th>
          <th>Alamat</th>
          <!-- <th>id</th> -->
          <th>Action</th>
        </tr>
      </thead>
      <tbody>

        <?php $i=1; foreach($fasilitas as $fasilitas) { ?>

          <tr class="odd gradeX">
            <td><?php echo $i ?></td>
            <td><?php echo $fasilitas->nama_kelurahan ?></td>
            <td><?php echo $fasilitas->rw ?></td>
            <td><?php echo $fasilitas->jenis ?></td>
            <td><?php echo $fasilitas->nama_fasilitas ?></td>
            <td><?php echo $fasilitas->longitude ?></td>
            <td><?php echo $fasilitas->latitude ?></td>
            <td><?php echo $fasilitas->alamat ?></td>
            <!-- <td><?php echo $fasilitas->id_fasilitas ?></td> -->
            <td>
              
              <a href="<?php echo base_url('admin/fasilitas/edit/'.$fasilitas->id_fasilitas) ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>

                <?php include('hapus.php'); ?>
              </td>
            </tr>

            <?php $i++; } ?>

          </tbody>
        </table>
      </div>

      <script>
        $("#id_rw").chained("#id_kelurahan");
      </script>

      <script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>