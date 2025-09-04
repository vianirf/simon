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
// Session 
if($this->session->flashdata('sukses')) { 
	echo '<div class="alert alert-success">';
	echo $this->session->flashdata('sukses');
	echo '</div>';
} 
// Error
echo validation_errors('<div class="alert alert-success">','</div>'); 
?>

<?php echo form_open(base_url('admin/dasbor/pesan_cetak')) ?>

<input type="hidden" name="id_konfigurasi" value="<?php echo $site['id_konfigurasi'] ?>">

<div class="col-md-12">
<div class="alert alert-warning text-center">
    <h4>PERINGATAN</h4>
    <p>Pesan ini akan ditampilkan pada formulir pendaftaran peserta/calon yang mendaftar</p>
</div>
 <div class="form-group">
    <label>Summary of the company</label>
    <textarea name="pesan_cetak" rows="3" class="form-control" placeholder="Pesan Cetak" id="isi"><?php echo $site['pesan_cetak'] ?></textarea>
    </div>

 <div class="form-group">
	<input type="submit" name="submit" value="Save Configuration" class="btn btn-primary btn-lg">
    <input type="reset" name="reset" value="Reset" class="btn btn-primary btn-lg">
</div>
</div>
</form>