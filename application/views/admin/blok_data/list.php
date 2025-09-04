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
    <th>Nama Blok Data</th>
    <th>Slug</th>
    <th>Urutan</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php $i=1; foreach($blok_data as $blok_data) { ?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $blok_data->nama_blok_data ?></td>
    <td><?php echo $blok_data->slug_blok_data ?></td>
    <td><?php echo $blok_data->urutan ?></td>
    <td>
      
      <a href="<?php echo base_url('admin/blok_data/edit/'.$blok_data->id_blok_data) ?>" 
      class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>

      <?php include('delete.php'); ?>

    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>