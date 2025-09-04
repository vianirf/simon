<p>
  <?php include('tambah_sub_kategori_pengaduan.php') ?>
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
    <th>Nama kategori_pengaduan</th>
    <th>Menu Utama</th>
    <th>Link</th>
    <th>Urutan</th>
    <th>Target</th>
    <th>Action</th>
</tr>
</thead>
<tbody>



<?php $a=1; foreach($sub_kategori_pengaduan as $sub_kategori_pengaduan) { ?>

<tr class="odd gradeX">
    <td><?php echo $a ?></td>
    <td><?php echo $sub_kategori_pengaduan->nama_sub_kategori_pengaduan ?></td>
     <td><?php echo $sub_kategori_pengaduan->nama_kategori_pengaduan ?></td>
    <td><?php echo $sub_kategori_pengaduan->link ?></td>
    <td><?php echo $sub_kategori_pengaduan->urutan ?></td>
    <td><?php echo $sub_kategori_pengaduan->target ?></td>
    <td>
      
      <a href="<?php echo base_url('admin/sub_kategori_pengaduan/edit/'.$sub_kategori_pengaduan->id_sub_kategori_pengaduan) ?>" 
      class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a>

       <a href="<?php echo base_url('admin/sub_kategori_pengaduan/delete/'.$sub_kategori_pengaduan->id_sub_kategori_pengaduan) ?>" 
      class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a>

    </td>
</tr>

<?php $a++; } ?>

</tbody>
</table>