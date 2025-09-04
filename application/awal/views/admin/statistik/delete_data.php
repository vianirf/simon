<button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#Hapus">
    <i class="fa fa-trash-o"></i> Hapus Semua Data
</button>
<div class="modal fade" id="Hapus" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    <h4 class="modal-title" id="myModalLabel">Hapus data?</h4>
</div>
<div class="modal-body">
    
    <p class="alert alert-danger">Yakin ingin menghapus data ini?</p>

</div>
<div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
    
    <a href="<?php echo base_url('admin/statistik/delete_all/'.$statistik->id_statistik.'/'.$kategori_statistik->id_kategori_statistik) ?>" class="btn btn-danger">
    <i class="fa fa-trash-o"></i> Ya, Hapus Semua Data</a>

</div>
</div>
</div>
</div>
