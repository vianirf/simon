<?php 
echo form_open_multipart('admin/pelayanan/edit_brosur/'.$jenis->id_jenis) 
?>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="<?php echo $jenis->nama ?>" placeholder="Nama sub kategori" required>
    </div>

    <div class="form-group">
        <label>Tahun</label>
        <input type="text" name="tahun" class="form-control" value="<?php echo $jenis->tahun ?>" placeholder="Keterangan">
    </div>

    <div class="form-group">
        <label>gambar</label>
        <input type="file" name="gambar" class="form-control" required>
    </div>

    <div class="form-group">
        <input type="submit" name="submit" class="btn btn-primary" value="Simpan Sub Kategori">
    </div>

<?php echo form_close(); ?>
