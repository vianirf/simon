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

<table class="table table-bordered table-hover table-striped" id="example1">
<thead class="bordered-darkorange">
<tr>
    <th>NO</th>
    <th>JUDUL</th>
    <th>BLOK</th>
    <!-- <th>SLUG</th> -->
    <th>URUTAN</th>
    <th width="32%">ACTION</th>
</tr>
</thead>
<tbody>

<?php $i=1; foreach($kategori_statistik as $kategori_statistik) { 
$id_kategori_statistik  = $kategori_statistik->id_kategori_statistik;
$parameter_statistik    = $this->parameter_statistik_model->kategori_statistik($id_kategori_statistik);
?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $kategori_statistik->nama_kategori_statistik ?></td>
    <td><?php echo $kategori_statistik->nama_blok_data ?></td>
    <!-- <td><?php echo $kategori_statistik->slug_kategori_statistik ?></td> -->
    <td><?php echo $kategori_statistik->urutan ?></td>
    <td>
      
      <a href="<?php echo base_url('admin/kategori_statistik/parameter/'.$kategori_statistik->id_kategori_statistik) ?>" class="btn btn-success btn-xs"><i class="fa fa-check"></i> Variabel/Parameter <?php if($kategori_statistik) { echo '('.count($parameter_statistik).')'; } ?></a>

      <?php if($kategori_statistik && count($parameter_statistik) >0) { ?>
         <a href="<?php echo base_url('admin/kategori_statistik/unduh/'.$kategori_statistik->id_kategori_statistik) ?>" class="btn btn-primary btn-xs"><i class="fa fa-check"></i> Unduh Template</a>
      <?php } ?>

      <a href="<?php echo base_url('admin/kategori_statistik/edit/'.$kategori_statistik->id_kategori_statistik) ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>

      <?php include('delete.php'); ?>

    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>