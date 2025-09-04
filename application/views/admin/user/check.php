<?php
// Validasi error
echo validation_errors('<div class="alert alert-success">','</div>');

// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}

$hidden = array(
        'name' => $this->security->get_csrf_token_name(),
        'hash' => $this->security->get_csrf_hash()
);

// Form open
echo form_open(base_url('admin/user/check'),$hidden);
?>



<div class="form-group">
<label>Password</label>
<input type="password" name="password" class="form-control" placeholder="Password" required="required" minlength="6" maxlength="32" value="<?php echo  set_value('password'); ?>">
</div>

<div class="form-group">
<input type="submit" name="submit" class="btn btn-success btn-lg" value="Simpan Data">
<input type="reset" name="reset" class="btn btn-default btn-lg" value="Reset">
</div>



<?php
// Close form
echo form_close();
?>