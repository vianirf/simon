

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
    <th>Pendaftar</th>
    <th>Lulus Provinsi</th>
    <th>Lulus Kemenkes</th>
    <th>Lulus Akademik</th>
    <th>SK</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php 
$i=1; 
foreach($provinsi as $provinsi) { 
$id_gelombang = $gelombang->id_gelombang; 
$id_provinsi  = $provinsi->id_provinsi;
$jumlah       = $this->member_model->gelombang_provinsi_total($id_gelombang,$id_provinsi);
?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $provinsi->nama_provinsi ?></td>
     <td>
            <?php echo $jumlah->total ?> orang
        </td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td>
      
      <a href="<?php echo base_url('provinsi/pendaftaran/provinsi/'.$provinsi->id_provinsi.'/'.$id_gelombang) ?>" 
      class="btn btn-success btn-xs"><i class="fa fa-eye"></i> Lihat Detail</a>


    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>