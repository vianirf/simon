<button class="btn btn-info btn-xs" data-toggle="modal" data-target="#Data<?php echo $i ?>">
    <i class="fa fa-plus"></i> Data
</button>
<div class="modal fade" id="Data<?php echo $i ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    <h4 class="modal-title" id="myModalLabel">Detail data: <?php echo $statistik->judul_statistik ?></h4>
</div>
<div class="modal-body">

	<p><a href="<?php echo base_url('admin/statistik/data/'.$statistik->slug_statistik) ?>" class="btn btn-success"><i class="fa fa-table"></i> Kelola data</a>
        <a href="<?php echo base_url('admin/statistik/import/'.$statistik->slug_statistik) ?>" class="btn btn-primary"><i class="fa fa-file-excel-o"></i> Import data dari file Excel/CSV</a>
       <!--  <a href="<?php echo base_url('admin/statistik/edit_all_data/'.$statistik->id_statistik) ?>" class="btn btn-warning" target="_blank"><i class="fa fa-edit"></i> Edit Semua Data</a> -->
    </p>

    <?php if(count($data_statistik) < 1) { ?>

    <p class="alert alert-success">Belum ada data</p>

    <?php }else{ ?>
    
    <p class="alert alert-success">Berikut data statistik yang telah dientri</p>
    <?php include('detail_data.php'); ?>
    <?php } ?>

</div>
<div class="modal-footer">
   
    
    <a href="<?php echo base_url('admin/statistik/data/'.$statistik->slug_statistik) ?>" class="btn btn-success">
    <i class="fa fa-table"></i> Kelola data</a>

     <!-- <a href="<?php echo base_url('admin/statistik/edit_all_data/'.$statistik->id_statistik) ?>" class="btn btn-warning" target="_blank"><i class="fa fa-edit"></i> Edit Semua Data</a>
 -->
      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

</div>
</div>
</div>
</div>
