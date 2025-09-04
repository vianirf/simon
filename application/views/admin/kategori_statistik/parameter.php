<p>
  <?php include('tambah_parameter.php') ?>
</p>

<?php
// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}
?>

<table class="table table-bordered table-hover table-striped" id="example1">
<thead class="bordered-darkorange">
<tr>
    <th>#</th>
    <th>Nama parameter statistik</th>
    <th>Keterangan</th>
    <th>Urutan</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php $i=1; foreach($parameter_statistik as $parameter_statistik) { ?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $parameter_statistik->nama_parameter_statistik ?></td>
    <td><?php echo $parameter_statistik->keterangan ?></td>
    <td><?php echo $parameter_statistik->urutan ?></td>
    <td>

      <a href="<?php echo base_url('admin/kategori_statistik/edit_parameter/'.$parameter_statistik->id_parameter_statistik) ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>

      <?php include('delete_parameter.php'); ?>

    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>