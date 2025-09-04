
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
      <th>#</th>
      <th>jenis SDM</th>
      <th width="15%">Action</th>
    </tr>
  </thead>
  <tbody>

    <?php $i=1; foreach($jenis_sdm as $jenis_sdm) { ?>

      <tr class="odd gradeX">
        <td><?php echo $i ?></td>
        <td><?php echo $jenis_sdm->jenis_sdm ?></td>
        <td>

          <a href="<?php echo base_url('admin/jenis_sdm_rw/edit/'.$jenis_sdm->id_jenis_sdm) ?>" 
            class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>
            <?php include('delete.php') ?>

          </td>
        </tr>

        <?php $i++; } ?>

      </tbody>
    </table>