<div class="col-md-12">
<div class="panel panel-default">
    <div class="panel-heading">20 Berita Paling dibaca</div>
    <div class="panel-body">
<table class="table table-striped table-bordered table-hover dasborku">
<thead class="bordered-darkorange">
<tr>
    <th width="25%">Hits</th>
    <th>Judul</th>
    
</tr>
</thead>
<tbody>

<?php $i=1; foreach($top_news as $top_news) { ?>

<tr class="odd gradeX">  
    <td><?php echo number_format($top_news->hits) ?> views</td> 
    <td>
    <a href="<?php echo base_url('admin/berita/edit/'.$top_news->id_berita) ?>">
    <?php echo $top_news->judul_berita ?> <sup><i class="fa fa-pencil"></i></sup>
    </a>
    </td>
   
</tr>

<?php $i++; } ?>

</tbody>
</table>
</div>
</div>

</div>