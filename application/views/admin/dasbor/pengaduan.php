
<div class="col-md-12">
<div class="panel panel-default">
    <div class="panel-heading">Pengaduan Baru</div>
    <div class="panel-body">

<?php if(count($pengaduan) < 1) {  ?>

<p class="alert alert-success">Belum ada pengaduan</p>

<?php }else{ ?>
<table class="table table-striped table-bordered table-hover dasborku" id="simpledatatable">
<thead>
<tr>
    <th>#</th>
    <th>Judul</th>
    <th width="15%">Action</th>
</tr>
</thead>
<tbody>

<?php $i=1; foreach($pengaduan as $pengaduan) { ?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td><?php echo $pengaduan->judul ?></td>
    <td>
      <a href="<?php echo base_url('admin/pengaduan/read/'.$pengaduan->id_pengaduan) ?>" 
      class="btn btn-success btn-xs" target="_blank"><i class="fa fa-eye"></i></a>
    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>
<?php } ?>

    </div>
</div>
</div>