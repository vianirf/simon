<p>
  <a href="<?php echo base_url('admin/pelayanan/tambah') ?>" class="btn btn-success">
    <i class="fa fa-plus"></i> Tambah
  </a>
</p>

<?php 
// Notifikasi
if($this->session->flashdata('sukses')) 
{
  echo '<div class="alert alert-success"><i class="fa fa-check"></i> ';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}
?>

<table id="example1" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>No</th>
      <th>Gambar</th>
      <th>Judul Pelayanan</th>
      <th>Isi Pelayanan</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>

    <?php $no=1; foreach($pelayanan as $pelayanan) { ?>

      <tr>
        <td><?php echo $no; ?></td>
        <td>
          <img src="<?php echo base_url('assets/upload/image/thumbs/'.$pelayanan->gambar) ?>" class="img img-responsive img-thumbnail" width="60">
        </td>
        <td><?php echo $pelayanan->judul_pelayanan ?></td>
        <td><?php echo $pelayanan->isi_pelayanan ?></td>
        <td>

          <a href="<?php echo base_url('admin/pelayanan/add/'.$pelayanan->id_pelayanan) ?>" class="btn btn-primary btn-xs">
            <i class="fa fa-address-card-o"></i> Tambah Brosur
          </a>

          <a href="<?php echo base_url('admin/pelayanan/edit/'.$pelayanan->id_pelayanan) ?>" class="btn btn-warning btn-xs">
            <i class="fa fa-edit"></i> Edit
          </a>

          <a href="<?php echo base_url('admin/pelayanan/delete/'.$pelayanan->id_pelayanan) ?>" class="btn btn-danger btn-xs" onclick="return confirm('Yakin ingin menghapus data ini?')">
            <i class="fa fa-trash-o"></i> Delete
          </a>

        </td>
      </tr>

      <?php $no++; } ?>

    </tbody>
  </table>