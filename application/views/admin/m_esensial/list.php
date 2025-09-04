<p>
    <?php include('tambah.php') ?>
  </p>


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
          <th>Nama Program</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>

        <?php $i=1; foreach($esensial as $esensial) { ?>

          <tr class="odd gradeX">
            <td><?php echo $i ?></td>
            <td><?php echo $esensial->nama_esensial ?></td>
            <td>
             <div class="btn-group-horizontal">

              <a href="<?php echo base_url('admin/m_esensial/edit/'.$esensial->id_esensial) ?>" 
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