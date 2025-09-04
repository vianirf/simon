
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
echo form_open_multipart(base_url('admin/statistik/edit/'.$statistik->id_statistik));
?>

<div class="col-md-3">

<div class="form-group">
<label>Jenis Tampilan</label>
<select name="jenis_tampilan" class="form-control" id="periode">
	<option value="Grafis">Grafis</option>
	<option value="Tabel" <?php if($statistik->jenis_tampilan=="Tabel") { echo "selected"; } ?>>Tabel Data</option>
</select>
</div>
</div>

<div class="col-md-3">

<div class="form-group">
<label>Periode Statistik</label>
<select name="periode" class="form-control" id="periode">
	<option value="Tahunan">Tahunan</option>
	<option value="Bulanan" <?php if($statistik->periode=="Bulanan") { echo "selected"; } ?>>Bulanan</option>
</select>
</div>
</div>

<div class="col-md-6">

<div class="form-group">
<label>Tahun Statistik</label>
<input type="number" class="form-control" placeholder="Tahun" name="tahun" value="<?php echo $statistik->tahun ?>" required>
</div>



</div>

<div class="col-md-6">

<div class="form-group">
<label>Judul statistik</label>
<input type="text" name="judul_statistik" class="form-control" placeholder="Judul statistik" required="required" value="<?php echo $statistik->judul_statistik ?>">
</div>


<div class="form-group">
<label>Tampil di Beranda?</label>
<select name="tampil_depan" class="form-control" id="periode">
	<option value="Tidak">Tidak</option>
	<option value="Ya" <?php if($statistik->tampil_depan=="Ya") { echo "selected"; } ?>>Ya</option>
</select>
</div>
</div>

<div class="col-md-2">

<div class="form-group">
<label>Status Statistik</label>
<select name="status_statistik" class="form-control">
	<option value="Publish">Publikasikan</option>
	<option value="Draft" <?php if($statistik->status_statistik=="Draft") { echo "selected"; } ?>>Simpan sebagai draft</option>
</select>

</div>
</div>


<div class="col-md-4">

<div class="form-group">

<div class="row">
  <div class="col-md-6">
    <label>Tanggal Publish</label>
    <input type="text" name="tanggal_publish" class="form-control date-picker" placeholder="Tanggal publikasi" value="<?php if(isset($_POST['tanggal_publish'])) { echo $statistik->tanggal_publish; }else{ echo date('Y-m-d'); } ?>" data-date-format="yyyy-mm-dd">
  </div>
  <div class="col-md-6">
  <label>Jam Publish</label>
  <input type="text" name="jam_publish" class="form-control time-picker" placeholder="Jam publikasi" value="<?php if(isset($_POST['jam_publish'])) { echo $statistik->jam_publish; }else{ echo date('H:i:s'); } ?>">
  </div>
</div>
</div>

</div>




<div class="col-md-6">
<div class="form-group">
<label>Upload gambar</label>
<input type="file" name="gambar" class="form-control" placeholder="Upload gambar">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Keywords (untuk pencarian Google)</label>
<textarea name="keywords" class="form-control" placeholder="Keywords (untuk pencarian Google)"><?php echo $statistik->keywords ?></textarea>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Keterangan statistik</label>
<textarea name="keterangan" class="form-control" placeholder="Keterangan statistik"><?php echo $statistik->keterangan ?></textarea>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
<input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
</div>

</div>

<?php
// Form close
echo form_close();
?>