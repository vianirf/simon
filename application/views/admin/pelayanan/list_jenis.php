
<?php
// Pesan notifikasi
echo validation_errors('<div class="alert alert-success">','</div>');

// Pesan sukses
if($this->session->flashdata('sukses')) {
 echo '<div class="alert alert-success">';
 echo $this->session->flashdata('sukses');
 echo '</div>';
}

include('tambah_brosur.php');
?>

<p>
  <div class="btn-group">
   <a href="<?php echo base_url('admin/pelayanan') ?>" class="btn btn-danger btn-md"><i class="fa fa-backward"></i> Kembali</a>
 </div>
</p>

<table id="example1" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Gambar</th>
      <th>Tahun</th>
      <th>Nama</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach($jenis as $jenis) { ?>
      <tr>
        <td><?php echo $i ?></td>
        <td>
          <img src="<?php echo base_url('assets/upload/image/thumbs/'.$jenis->gambar) ?>" class="img img-responsive img-thumbnail" width="60">
        </td>
        <td><?php echo $jenis->tahun ?></td>
        <td><?php echo $jenis->nama ?></td>
        <td><?php echo $jenis->status ?></td>
        <td>

          <a href="<?php echo base_url('admin/pelayanan/edit_brosur/'.$jenis->id_jenis) ?>" class="btn btn-primary btn-sm">
            <i class="fa fa-pencil"></i> ubah</a>

            <a href="<?php echo base_url('admin/pelayanan/delete_brosur/'.$jenis->id_jenis.'/'.$jenis->id_pelayanan) ?>" class="btn btn-primary btn-sm" onClick="return confirm('Yakin ingin menghapus brosur ini?')">
              <i class="fa fa-trash"></i> hapus</a>

            </td>
          </tr>
          <?php $i++; } ?> 
        </tbody>
        <tfoot>
          <tr>
           <th>#</th>
           <th>Gambar</th>
           <th>Tahun</th>
           <th>Nama</th>
           <th>Status</th>
           <th>Aksi</th>
         </tr>
       </tfoot>
     </table>