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
    <th>Nama kategori_pengaduan</th>
    <th>Urutan</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php 
$i=1; foreach($kategori_pengaduan as $kategori_pengaduan) { 
$id_kategori_pengaduan  = $kategori_pengaduan->id_kategori_pengaduan;
$sub_kategori_pengaduan = $this->sub_kategori_pengaduan_model->kategori_pengaduan($id_kategori_pengaduan);
?>


<tr class="bg-info">
    <td>
    <a href="<?php echo base_url('admin/kategori_pengaduan/detail/'.$kategori_pengaduan->id_kategori_pengaduan) ?>">
    <?php echo $kategori_pengaduan->nama_kategori_pengaduan ?>
    <sup><i class="fa fa-link"></i></sup></a>
    </td>
    <td><?php echo $kategori_pengaduan->urutan ?></td>
    <td>

      <a href="<?php echo base_url('admin/kategori_pengaduan/detail/'.$kategori_pengaduan->id_kategori_pengaduan) ?>" 
      class="btn btn-success btn-xs"><i class="fa fa-plus"></i> Sub Kategori_pengaduan</a>

       <a href="<?php echo base_url('admin/kategori_pengaduan/edit/'.$kategori_pengaduan->id_kategori_pengaduan) ?>" 
      class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>

      <?php include('delete.php'); ?>
    </td>
</tr>

<?php $a=1; foreach($sub_kategori_pengaduan as $sub_kategori_pengaduan) { ?>

<tr class="odd gradeX">
    <td><?php echo $sub_kategori_pengaduan->nama_sub_kategori_pengaduan ?></td>
    <td><?php echo $sub_kategori_pengaduan->urutan ?></td>
    <td>
      
      <a href="<?php echo base_url('admin/sub_kategori_pengaduan/edit/'.$sub_kategori_pengaduan->id_sub_kategori_pengaduan) ?>" 
      class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a>

      <?php //$this->load->view('admin/sub_kategori_pengaduan/delete')   ?>

    </td>
</tr>

<?php $a++; } $i++; } ?>

</tbody>
</table>