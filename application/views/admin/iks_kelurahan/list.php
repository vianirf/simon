<?php echo form_open(base_url('admin/iks_kelurahan/proses')) ?>

<p>
	<div class="btn-group">
		<a href="<?php echo base_url('admin/iks_kelurahan/tambah') ?>" class="btn btn-success btn-lg"><i class="fa fa-plus"></i> Tambah Data IKS Kelurahan</a>

		<a href="<?php echo base_url('admin/iks_kelurahan/import') ?>" class="btn btn-info btn-lg"><i class="fa fa-file-excel-o"></i> Import Data IKS Kelurahan (Excel)</a>

    <a href="<?php echo base_url('admin/import_api/import') ?>" class="btn btn-primary btn-lg"><i class="fa fa-globe"></i> Ambil Dari Sistem EIS</a>

		<button type="submit" class="btn btn-danger btn-lg" name="hapus">
	      <i class="fa fa-trash-o"></i> Hapus
	    </button>
	</div>
</p>

<?php
// Notifikasi
  if($this->session->flashdata('sukses')) {
    echo '<div class="alert alert-success">';
    echo $this->session->flashdata('sukses');
    echo '</div>';
  }
  ?>

<div class="table-responsive mailbox-messages">
  <table class="table table-striped table-bordered table-hover" id="example1">
    <thead>
      <tr>
        <th width="5%">NO</th>
        <th>KELURAHAN</th>
        <th>TAHUN</th>
        <th>BULAN</th>
        <th>IKS Kelurahan</th>
        <th>PROSES</th>
      </tr>
    </thead>
    <tbody>

      <?php $i=1; foreach($iks_kelurahan as $iks_kelurahan) { ?>

        <tr class="odd gradeX">
          <td class="text-center"><input type="checkbox" name="id_rw[]" value="<?php echo $iks_kelurahan->id_iks_kelurahan ?>"><br>
            <?php echo $i ?>
          </td>
          <td><?php echo $iks_kelurahan->nama_kelurahan ?></td>
          <td><?php echo $iks_kelurahan->tahun ?></td>
          <td><?php echo $this->website->romawi($iks_kelurahan->bulan) ?></td>
          <td class="<?php if($iks_kelurahan->iks_kelurahan < 0.5) { echo 'merah'; }elseif($iks_kelurahan->iks_kelurahan < 1) { echo 'kuning'; }else{ echo 'hijau'; } ?>"><?php echo $iks_kelurahan->iks_kelurahan ?></td>
          <td>
            <div class="btn-group">

              <a href="<?php echo base_url('admin/kelurahan/edit_rw/'.$iks_kelurahan->id_iks_kelurahan) ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit"></i>  Edit</a>
                
              <a href="<?php echo base_url('admin/kelurahan/delete_rw/'.$iks_kelurahan->id_iks_kelurahan.'/'.$iks_kelurahan->id_kelurahan) ?>" class="btn btn-danger btn-xs" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fa fa-trash-o"></i> Delete</a>

            </div>
            </td>
          </tr>

          <?php $i++; } ?>

        </tbody>
      </table>
</div>

<?php echo form_close(); ?>