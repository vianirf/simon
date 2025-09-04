<p>
  <a href="<?php echo base_url('admin/kecamatan/koordinat') ?>" class="btn btn-success">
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
    <th>Nama</th>
    <th>Kode</th>
    <th>Kabupaten</th>
    <th>Latitude</th>
    <th>Longitude</th>
    <th>Keterangan</th>
    <th>Koordinat</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php $i=1; foreach($kecamatan as $kecamatan) { ?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $kecamatan->nama_kecamatan ?></td>
    <td><?php echo $kecamatan->id_kecamatan ?></td>
    <td><?php echo $kecamatan->nama_provinsi ?><br><small><?php echo $kecamatan->nama_kabupaten ?></small></td>
    <td><?php echo $kecamatan->latitude ?></td>
    <td><?php echo $kecamatan->longitude ?></td>
    <td><textarea><?php echo $kecamatan->keterangan ?></textarea></td>
    <td><textarea><?php echo $kecamatan->json_data ?></textarea></td>
    <td>
      
      <a href="<?php echo base_url('admin/kecamatan/edit/'.$kecamatan->id_kecamatan) ?>" 
      class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a>

      <?php //include('delete.php'); ?>

    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>