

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
$id_kampus    = $kampus->id_kampus;
$jumlah       = $this->member_model->gelombang_provinsi_total($id_gelombang,$id_kampus);
$jumlah         = $this->member_model->gelombang_total($id_gelombang);
$app_provinsi   = $this->member_model->provinsi_approval($id_gelombang);
$app_kampus     = $this->member_model->kampus_approval($id_gelombang);
$app_pusat      = $this->member_model->pusat_approval($id_gelombang);
$app_sk         = $this->member_model->sk_approval($id_gelombang);
?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $kampus->nama_kampus ?></td>
     <td>
            <?php echo $jumlah->total ?> orang
        </td>
    <td><?php echo $app_provinsi->total ?></td>
    <td><?php echo $app_pusat->total ?></td>
    <td><?php echo $app_kampus->total ?></td>
    <td><?php echo $app_sk->total ?></td>
    <td>
      
      <a href="<?php echo base_url('kampus/pendaftaran/kampus/'.$provinsi->id_provinsi.'/'.$id_gelombang) ?>" 
      class="btn btn-success btn-xs"><i class="fa fa-eye"></i> Lihat Detail</a>


    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>