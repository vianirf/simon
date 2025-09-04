<p>
  <div class="btn-group">
    <a href="<?php echo base_url('admin/profil_rw/tambah/') ?>" class="btn btn-primary btn-lg"><i class="fa fa-plus"></i> Tambah Profil RW</a>

    <a href="<?php echo base_url('admin/profil_rw') ?>" class="btn btn-info btn-lg"><i class="fa fa-backward"></i> Kembali</a>
  </div>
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
        <th>Nama Kel.</th>
        <th>RW</th>
        <th>Batas Wilayah</th>
        <th>Penduduk</th>
        <th>Posyandu Balita</th>
        <th>Posyandu Lansia</th>
        <th>Posbindu</th>
        <th>Data Tahun</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

        <tr class="odd gradeX">
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td>
            <div class="btn-group">

              <a href="<?php echo base_url('admin/profil_rw/edit') ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit"></i>  Edit</a>

                <?php // include('delete.php'); ?>
              </div>

            </td>
          </tr>

          <?php $i++; } ?>

        </tbody>
      </table>