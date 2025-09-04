<button class="btn btn-primary btn-xs" data-toggle="modal" data-target="#Approval<?php echo $i ?>">
    <i class="fa fa-check"></i> Status Approval
</button>
<div class="modal fade" id="Approval<?php echo $i ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">

<div class="modal-content">

<?php echo form_open(base_url('provinsi/pendaftaran/approval')) ?>
<input type="hidden" name="id_member" value="<?php echo $member->id_member ?>">
<input type="hidden" name="id_gelombang" value="<?php echo $member->id_gelombang ?>">
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    <h4 class="modal-title" id="myModalLabel">Update Status Calon Dokter DLP</h4>
</div>
<div class="modal-body">
    <div class="alert alert-info">
    <div class="form-group form-group-lg">
    	<label>Pilih status Approval</label>
    	<select name="approval_provinsi" class="form-control" style="width: 100% !important;">
    		<option value="Pending">Pending</option>
    		<option value="Diterima" <?php if($member->approval_provinsi=="Diterima") { echo "selected"; } ?>>Diterima</option>
    		<option value="Ditolak" <?php if($member->approval_provinsi=="Ditolak") { echo "selected"; } ?>>Ditolak</option>
    	</select>
    </div>

     <div class="form-group form-group-lg">
     	<br>
     	<button class="btn btn-success btn-lg" type="submit">
		<i class="fa fa-save"></i> Update Status Approval
	   </button>
     </div>
     </div>
     <?php include('detail.php') ?>

</div>
<div class="modal-footer">
	
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>  

</div>
<?php echo form_close(); ?>
</div>
</div>
</div>
