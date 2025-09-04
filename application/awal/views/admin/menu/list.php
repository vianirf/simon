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

<table class="table table-striped table-bordered table-hover" id="dataTables-exampleS">
<thead>
<tr>
    <th>Nama menu</th>
    <th>Link</th>
    <th>Urutan</th>
    <th>Target</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php 
$i=1; foreach($menu as $menu) { 
$id_menu  = $menu->id_menu;
$sub_menu = $this->sub_menu_model->menu($id_menu);
?>


<tr class="bg-info">
    <td class="bg-info">
    <?php echo $menu->nama_menu ?>
    </td>
    <td class="bg-info"><?php echo $menu->link ?></td>
    <td class="bg-info"><?php echo $menu->urutan ?></td>
    <td class="bg-info"><?php echo $menu->target ?></td>
    <td class="bg-info">

      <a href="<?php echo base_url('admin/menu/detail/'.$menu->id_menu) ?>" 
      class="btn btn-success btn-xs"><i class="fa fa-plus"></i> Sub Menu</a>

       <a href="<?php echo base_url('admin/menu/edit/'.$menu->id_menu) ?>" 
      class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>

      <?php include('delete.php'); ?>
    </td>
</tr>

<?php $a=1; foreach($sub_menu as $sub_menu) { ?>

<tr class="odd gradeX">
    <td><?php echo $sub_menu->nama_sub_menu ?></td>
    <td><?php echo $sub_menu->link ?></td>
    <td><?php echo $sub_menu->urutan ?></td>
    <td><?php echo $sub_menu->target ?></td>
    <td>
      
      <a href="<?php echo base_url('admin/sub_menu/edit/'.$sub_menu->id_sub_menu) ?>" 
      class="btn btn-success btn-xs"><i class="fa fa-edit"></i></a>

       <a href="<?php echo base_url('admin/sub_menu/delete/'.$sub_menu->id_sub_menu) ?>" 
      class="btn btn-danger btn-xs" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fa fa-trash-o"></i></a>

    </td>
</tr>

<?php $a++; } $i++; } ?>

</tbody>
</table>