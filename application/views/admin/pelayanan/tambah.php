
<script src="<?php echo base_url() ?>assets/tinymce/js/tinymce/tinymce.min.js"></script>
<script type="text/javascript">
	tinymce.init({
		file_browser_callback: function(field, url, type, win) {
			tinyMCE.activeEditor.windowManager.open({
				file: '<?php echo base_url() ?>assets/kcfinder/browse.php?opener=tinymce4&field=' + field + '&type=' + type,
				title: 'KCFinder',
				width: 700,
				height: 500,
				inline: true,
				close_previous: false
			}, {
				window: win,
				input: field
			});
			return false;
		},
		selector: "#isi",
		height: 100,
		plugins: [
		"advlist autolink lists link image charmap print preview anchor",
		"searchreplace visualblocks code fullscreen",
		"insertdatetime media table contextmenu paste"
		],
		toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image"
	});
</script>

<?php
// Validasi error
echo validation_errors('<div class="alert alert-warning">','</div>');

// Error upload
if(isset($error)) {
	echo '<div class="alert alert-warning">';
	echo $error;
	echo '</div>';
}

// Form open
echo form_open_multipart(base_url('admin/pelayanan/tambah'));
?>

<div class="col-md-8">

	<div class="form-group form-group-lg">
		<label>Judul pelayanan</label>
		<input type="text" name="judul_pelayanan" class="form-control" placeholder="Judul pelayanan" value="<?php echo set_value('judul_pelayanan') ?>">
	</div>

</div>

<!-- <div class="col-md-4">

<div class="form-group form-group-lg">
<label>Tampilkan teks pada slider?</label>
<select name="status_text" class="form-control">
	<option value="Ya">Ya, tampilkan</option>
	<option value="Tidak">Tidak, jangan tampilkan teks</option>
</select>
</div>

</div> -->


<div class="col-md-4">
	<div class="form-group">
		<label>Upload gambar</label>
		<input type="file" name="gambar" class="form-control" required="required" placeholder="Upload gambar">
	</div>
</div>

<div class="col-md-12">

	

	<div class="form-group">
		<label>Isi Pelayanan</label>
		<textarea name="isi_pelayanan" class="form-control" id="isi"><?php echo set_value('isi_pelayanan') ?></textarea>
	</div>


	<div class="form-group">
		<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
		<input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
	</div>

</div>

<?php
// Form close
echo form_close();
?>