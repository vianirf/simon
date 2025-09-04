<p><a href="<?php echo base_url('admin/profil_rw/tambah_sdm/'.$profil_rw->id_profil_rw) ?>" class="btn btn-primary">
<i class="fa fa-plus"></i> Tambah</a></p>

<?php
// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}
?>

 <div class="box-body table-responsive no-padding">
<table id="example1" class="table table-bordered table-striped">
<thead>
<tr>
    <th>#</th>
    <th>Kelurahan</th>
    <th>RW</th>
    <th>Jenis SDM</th>
    <th>Keterangan</th>
    <th>Nama/Kontak</th>
    <th>Jenis Fasilitas</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php $i=1; foreach($sdm as $sdm) { ?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $sdm->nama_kelurahan ?></td>
    <td><?php echo $sdm->rw ?></td>
    <td><?php echo $sdm->jenis_sdm ?></td>
    <td>RT <?php echo $sdm->RT ?></td>
    <td><?php echo $sdm->nama.'<br>'.$sdm->kontak ?></td>
    <td><?php echo $sdm->nama_fasilitas ?></td>
    <td>
      
      <a href="<?php echo base_url('admin/profil_rw/edit_sdm/'.$sdm->id_profil_sdm) ?>" 
      class="btn btn-warning btn-xs"><i class="fa fa-edit"></i>Ubah</a>

      <a href="<?php echo base_url('admin/profil_rw/delete_sdm/'.$sdm->id_profil_sdm.'/'.$sdm->id_profil_rw) ?>" class="btn btn-danger btn-xs delete-link" ><i class="fa fa-trash-o"></i> Delete</a>
    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>
 <div class="box-body table-responsive no-padding">