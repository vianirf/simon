<h1><?php echo lang('deactivate_heading');?></h1>
<p><?php echo sprintf(lang('deactivate_subheading'), $user->username);?></p>

<?php echo form_open(base_url('admin/user/deactivate/'.$user->id));?>


<div class="form-group">
  	<label for="confirm">Aktifkan User</label>
  	<select name="confirm" id="confirm" class="form-control">
  		<option value="yes">Yes</option>
  		<option value="no">No</option>
  	</select>
  </div>

  <?php echo form_hidden(array('id'=>$user->id)); ?>

  <div class="form-group">
  	<input type="submit" name="submit" value="Submit" class="btn btn-primary"  />
  </div>

<?php echo form_close();?>