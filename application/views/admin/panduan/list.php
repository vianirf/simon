<p><a href="<?php echo base_url('admin/dasbor') ?>" class="btn btn-primary">
<i class="fa fa-angle-double-left"></i> Kembali ke Dasbor</a></p>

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
    <th>Judul</th>
    <th>Keterangan</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php $i=1; foreach($download as $download) { ?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $download->judul_download ?>
      
      <!-- <br><small>
      Link:<br> 
      <textarea name="aa"><?php echo base_url('assets/upload/image/'.$download->gambar) ?></textarea>
      </small> -->

    </td>
    <td><?php echo $download->isi ?></td>
    <td>
      <a href="<?php echo base_url('admin/download/unduh/'.$download->id_download) ?>" class="btn btn-success btn-xs" target="_blank"><i class="fa fa-download"></i> Download</a>
    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>