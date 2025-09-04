<?php 
$this->load->view('admin/layout/head');
$this->load->view('admin/layout/header');
$this->load->view('admin/layout/nav');
?>

<div id="infoMessage"><?php echo $message;?></div>

<?php echo form_open(base_url('admin/profil/change_password'));?>

      <div class="form-group">
            <label for="">Password lama</label>
            <?php echo form_input($old_password);?>
      </div>

      <div class="form-group">
            <label for="">Password baru (Minimal 8 karakter)</label>
            <?php echo form_input($new_password);?>
      </div>

       <div class="form-group">
            <label for="">Konfirmasi Password baru (Minimal 8 karakter)</label>
            <?php echo form_input($new_password_confirm);?>
      </div>

      <div class="form-group">
      <?php echo form_input($user_id);?>
      <input type="submit" class="btn btn-primary btn-success btn-lg" value="Ganti Password">
      </div>


<?php echo form_close();

$this->load->view('admin/layout/footer');
?>
