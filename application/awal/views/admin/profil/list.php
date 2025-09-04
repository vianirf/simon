
<?php
// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}
?>

<?php echo form_open(base_url('admin/profil'));?>                                                                                                           

<div class="col-md-6">

      <div class="form-group">
        <label>Nama lengkap</label>
        <input type="text" name="full_name" id="full_name"  class="form-control" placeholder="Nama lengkap" value="<?php echo $user->full_name ?>" required/>
      </div>

      <div class="form-group">
        <label>Nama tampil di halaman depan</label>
        <input type="text" name="first_name" id="first_name" value="<?php echo $user->first_name ?>"  class="form-control" placeholder="First name" required/>
      </div>

      <div class="form-group">
        <label>Nama bidang/unit kerja</label>
        <input type="text" name="company" value="<?php echo $user->company ?>" id="company"  class="form-control" placeholder="Nama bidang/unit kerja" required/>
      </div>

      <div class="form-group">
        <label>Telepon</label>
        <input type="text" name="phone" value="<?php echo $user->phone ?>" id="phone"  class="form-control" placeholder="Telepon" required/>
      </div>

</div>

<div class="col-md-6">

       <div class="form-group">
        <label>Email/Username</label>
        <input type="email" name="email" value="<?php echo $user->email ?>" id="email"  class="form-control" placeholder="Email/Username" required/>
      </div>

      <div class="form-group">
        <label>Username</label>
        <input type="text" name="identity" value="<?php echo $user->username ?>" id="Username"  class="form-control" placeholder="Username" readonly required/>
      </div>
  



<?php echo form_hidden('id', $user->id);?>
      
  
     
    <div class="form-group">
    <input type="submit" name="submit" value="Perbarui Profil" class="btn btn-success btn-lg"  />
    </div>
</div>
<?php echo form_close();?>
