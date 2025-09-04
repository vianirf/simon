<button class="btn btn-primary" data-toggle="modal" data-target="#Tambah">
	<i class="fa fa-plus"></i> Tambah
</button>
<div class="modal fade" id="Tambah" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title" id="myModalLabel">Tambah jenis kegiatan</h4>
			</div>
			<div class="modal-body">

				<?php
// Validasi error
				echo validation_errors('<div class="alert alert-warning">','</div>');

// Form buka 
				echo form_open(base_url('admin/jenis_kegiatan'));
				?>
				<div class="col-md-6">
					<div class="form-group">
						<label>Jenis Kegiatan</label>
						<input type="text" name="nama_kegiatan" class="form-control" placeholder="" value="<?php echo set_value('nama_kegiatan') ?>" required>
					</div>

					<div class="form-group">
						<label>keterangan</label>
						<input type="text" name="keterangan" class="form-control" placeholder="keterangan" value="<?php echo set_value('keterangan') ?>">
					</div>


					<div class="form-group">
						<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
						<button type="button" class="btn btn-default btn-lg" data-dismiss="modal">Close</button>
					</div>
				</div>
				<div class="clearfix"></div>

				<?php
// Form close 
				echo form_close();
				?>

			</div>
			<div class="modal-footer">




			</div>
		</div>
	</div>
</div>
