<?php echo form_open(base_url('admin/iks/proses')) ?>

<p>
	<div class="btn-group">
		<a href="<?php echo base_url('admin/iks/tambah') ?>" class="btn btn-success btn-lg"><i class="fa fa-plus"></i> Tambah Data IKS</a>

		<a href="<?php echo base_url('admin/iks/import') ?>" class="btn btn-info btn-lg"><i class="fa fa-file-excel-o"></i> Import Data IKS (Excel)</a>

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
        <th>RW</th>
        <th>TAHUN</th>
        <th>BULAN</th>
        <th>IKS</th>
        <th>PROSES</th>
      </tr>
    </thead>
    <tbody>

      <?php $i=1; foreach($iks as $iks) { ?>

        <tr class="odd gradeX">
          <td class="text-center"><input type="checkbox" name="id_rw[]" value="<?php echo $iks->id_iks ?>"><br>
            <?php echo $i ?>
          </td>
          <td><?php echo $iks->nama_kelurahan ?></td>
          <td><?php echo $iks->rw ?></td>
          <td><?php echo $iks->tahun ?></td>
          <td><?php echo $iks->bulan ?></td>
          <td class="<?php if($iks->iks < 0.5) { echo 'merah'; }elseif($iks->iks < 1) { echo 'kuning'; }else{ echo 'hijau'; } ?>"><?php echo $iks->iks ?></td>
          <td>
            <div class="btn-group">

              <a href="<?php echo base_url('admin/kelurahan/edit_rw/'.$iks->id_iks) ?>" 
                class="btn btn-warning btn-xs"><i class="fa fa-edit"></i>  Edit</a>
                
              <a href="<?php echo base_url('admin/iks/delete_iks/'.$iks->id_iks.'/'.$iks->id_iks) ?>" class="btn btn-danger btn-xs" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fa fa-trash-o"></i> Delete</a>

            </div>
            </td>
          </tr>

          <?php $i++; } ?>

        </tbody>
      </table>
</div>

<?php echo form_close(); ?>