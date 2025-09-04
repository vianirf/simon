<p>
  <?php include('tambah_sub_menu.php') ?>
</p>

<?php
// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}
?>

<table class="table table-striped table-bordered table-hover" id="dataTables-example">
<thead>
<tr>
    <th>#</th>
    <th>Nama menu</th>
    <th>Menu Utama</th>
    <th>Link</th>
    <th>Urutan</th>
    <th>Target</th>
    <th>Action</th>
</tr>
</thead>
<tbody>



<?php $a=1; foreach($sub_menu as $sub_menu) { ?>

<tr class="odd gradeX">
    <td><?php echo $a ?></td>
    <td><?php echo $sub_menu->nama_sub_menu ?></td>
     <td><?php echo $sub_menu->nama_menu ?></td>
    <td><?php echo $sub_menu->link ?></td>
    <td><?php echo $sub_menu->urutan ?></td>
    <td><?php echo $sub_menu->target ?></td>
    <td>
      
      <a href="<?php echo base_url('admin/sub_menu/edit/'.$sub_menu->id_sub_menu) ?>" 
      class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a>

       <a href="<?php echo base_url('admin/sub_menu/delete/'.$sub_menu->id_sub_menu) ?>" 
      class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a>

    </td>
</tr>

<?php $a++; } ?>

</tbody>
</table>