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
      <th>nama jabatan</th>
      <th width="15%">Action</th>
    </tr>
  </thead>
  <tbody>

    <?php $i=1; foreach($jabatan as $jabatan) { ?>

      <tr class="odd gradeX">
        <td><?php echo $i ?></td>
        <td><?php echo $jabatan->nama_jabatan ?></td>
        <td>

          <a href="<?php echo base_url('admin/jabatan/edit/'.$jabatan->id_jabatan) ?>" 
            class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>
            <?php include('delete.php') ?>

          </td>
        </tr>

        <?php $i++; } ?>

      </tbody>
    </table>