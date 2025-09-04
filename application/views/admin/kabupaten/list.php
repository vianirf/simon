<p>
  <a href="<?php echo base_url('admin/kabupaten/koordinat') ?>" class="btn btn-success">
    <i class="fa fa-file-excel-o"></i> Import Koordinat</a>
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
    <th width="5%">#</th>
    <th>Action</th>
    <th>Nama</th>
    <th>Kode</th>
    <th>Kabupaten</th>
    <th>Latitude</th>
    <th>Longitude</th>
    <th>Keterangan</th>
    <th>Koordinat</th>
    
</tr>
</thead>
<tbody>

<?php $i=1; foreach($kabupaten as $kabupaten) { ?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td>
      
      <a href="<?php echo base_url('admin/kabupaten/edit/'.$kabupaten->id_kabupaten) ?>" 
      class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a>

      <?php //include('delete.php'); ?>

    </td>
    <td><?php echo $kabupaten->nama_kabupaten ?></td>
    <td><?php echo $kabupaten->id_kabupaten ?></td>
    <td><?php echo $kabupaten->nama_provinsi ?></td>
    <td><?php echo $kabupaten->latitude ?></td>
    <td><?php echo $kabupaten->longitude ?></td>
    <td><textarea><?php echo $kabupaten->keterangan ?></textarea></td>
    <td><textarea><?php echo $kabupaten->json_data ?></textarea></td>
    
</tr>

<?php $i++; } ?>

</tbody>
</table>