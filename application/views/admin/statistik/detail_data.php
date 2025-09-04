
<?php
// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}
?>

<?php echo validation_errors('<div class="alert alert-warning"><i class="fa fa-warning"></i> ', '</div>') ?>
<table class="table table-bordered table-hover table-striped" width="100%">
<thead class="bordered-darkorange">
<tr>
    <th>NO</th>
    <th>Judul Heading</th>
    <th>Nilai Data</th>
    <th>Keterangan</th>
    <th>Urutan</th>
</tr>
</thead>
<tbody>



<?php 
$a=1; foreach($data_statistik as $data_statistik) { 
?>
<?php 
echo form_open(base_url('admin/statistik/edit_data/'.$data_statistik->id_data_statistik));
?>

<tr class="odd gradeX">
    <td><?php echo $a ?></td>
    <td>
      <?php echo $data_statistik->judul ?>
    </td>
    <td>
      <?php echo $data_statistik->nilai ?>
    </td>
    <td>
      <?php echo $data_statistik->keterangan ?>
    </td>

    <td>
      <?php echo $data_statistik->urutan ?>
    </td>
</tr>
<?php echo form_close(); ?>
<?php $a++; } ?>

</tbody>
</table>

