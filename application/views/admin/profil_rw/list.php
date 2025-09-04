<p><a href="<?php echo base_url('admin/profil_rw/tambah') ?>" class="btn btn-primary">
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
          <th>Kelurahan</th>
          <th>RW</th>
          <th>Ketua RW/Kontak</th>
          <th>Nama Pajero/Kontak</th>
          <th>Jumlah Jiwa/Jumlah KK</th>
          <th>Penduduk</th>
          <th>Batas Wilayah</th>
          <th>Data tahun</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>

        <?php $i=1; foreach($rw as $rw) { ?>

          <tr class="odd gradeX">
            <td><?php echo $i ?></td>
            <td><?php echo $rw->nama_kelurahan ?></td>
            <td><?php echo $rw->rw ?></td>
            <td><?php echo $rw->ketua_rw ?><br>HP: <?php echo $rw->kontak ?></td>
            <td><img src="<?php echo base_url('assets/upload/image/thumbs/'.$rw->foto) ?>" class="img img-responsive img-thumbnail" width="60"><br><?php echo $rw->nama ?><br>HP: <?php echo $rw->kontak ?><br> </td>
            <td><?php echo $rw->data_dasar_penduduk ?> Jiwa<br><?php echo $rw->jumlah_kk ?> KK</td>
            <td>Laki-laki: <?php echo $rw->penduduk_laki ?> jiwa<br>Perempuan: <?php echo $rw->penduduk_perempuan ?> jiwa</td>
            <td><?php echo $rw->batas_wilayah ?></td>
            <td><?php echo $rw->data_tahun ?></td>
            <td>
             <div class="btn-group-vertical">
              

              <a href="<?php echo base_url('admin/profil_rw/edit/'.$rw->id_profil_rw) ?>" 
                class="btn btn-warning btn-md"><i class="fa fa-edit"></i> ubah</a>

              <?php if($this->session->userdata('akses_level') == "Admin") { ?>
                <?php include('hapus.php'); ?>
              <?php } ?>
              
                <a href="<?php echo base_url('admin/profil_rw/list_sdm/'.$rw->id_profil_rw) ?>" 
                  class="btn btn-info btn-md"><i class="fa fa-plus"></i> sdm rw</a>

                  <a href="<?php echo base_url('admin/data_penyakit/tambah_penyakit/') ?>" 
                    class="btn btn-success btn-md"><i class="fa fa-plus"></i> Masalah kesehatan</a>

                  </div>

             <!--  
              

             -->


           </div>

         </td>
       </tr>

       <?php $i++; } ?>

     </tbody>
   </table>
 </div>