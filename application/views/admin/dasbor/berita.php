<div class="col-md-6">
<div class="panel panel-default">
    <div class="panel-heading">20 berita terbaru</div>
    <div class="panel-body">
<table class="table table-striped table-bordered table-hover dasborku">
<thead class="bordered-darkorange">
<tr>
    <th width="15%">Hits</th>
    <th width="30%">Judul</th>
    
</tr>
</thead>
<tbody>

<?php $i=1; foreach($hits as $hits) { ?>

<tr class="odd gradeX">  
    <td><?php echo number_format($hits->hits) ?> views</td> 
    <td>
    <a href="<?php echo base_url('admin/berita/edit/'.$hits->id_berita) ?>">
    <?php echo $hits->judul_berita ?> <sup><i class="fa fa-pencil"></i></sup>
    </a>
    </td>
   
</tr>

<?php $i++; } ?>

</tbody>
</table>
</div>
</div>

</div>