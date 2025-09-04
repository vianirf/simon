<script>
function showUser(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("txtHint").innerHTML = this.responseText;
            }
        };
        xmlhttp.open("GET","<?php echo base_url('admin/statistik/kategori_statistik/'.$statistik->id_statistik) ?>/"+str,true);
        xmlhttp.send();
    }
}
</script>
<?php
// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}
?>

<?php echo validation_errors('<div class="alert alert-warning"><i class="fa fa-warning"></i> ', '</div>') ?>


<?php 
$attribute = ' class="panel panel-success"';
echo form_open_multipart(base_url('admin/statistik/import/'.$statistik->slug_statistik),$attribute);
?>

<input type="hidden" name="id_statistik" value="<?php echo $statistik->id_statistik ?>">
<div class="panel-heading">Upload File Excel dan Import data statistik 
<span class="pull-right"><a href="<?php echo base_url('admin/statistik') ?>" class="btn btn-primary btn-xs"><i class="fa fa-backward"></i> Kembali</a></span>
</div>
<div class="panel-body">

<div class="form-group form-group-lg">
  <label>Kategori Data Statistik</label><br>
  <select name="id_kategori_statistik" class="form-control select2 form-control-lg" required="required" onchange="showUser(this.value)">
    <option value="">Pilih Kategori Data</option>
    <?php foreach($kategori_statistik as $kategori_statistik) { ?>
    <option value="<?php echo $kategori_statistik->id_kategori_statistik ?>">
      <?php echo $kategori_statistik->nama_kategori_statistik ?>
    </option>
    <?php } ?>
  </select>
</div>

<div class="form-group form-group-lg">
  <label for="upload">Upload file Excel</label><br>
  <input type="file" name="file_excel" class="form-control" required="required">
</div>

<div class="form-group">
  <button type="submit" class="btn btn-success btn-lg btn-block">
    <i class="fa fa-upload"></i> Upload File Exel dan Import data statistik</button>
  
</div>

<div id="txtHint">
  
</div>

</div>

<?php echo form_close(); ?>

