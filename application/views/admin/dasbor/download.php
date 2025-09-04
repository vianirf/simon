


<div class="col-md-6">
<div class="panel panel-default">
    <div class="panel-heading">20 unduhan paling populer</div>
    <div class="panel-body">
<table class="table table-striped table-bordered table-hover dasborku">
<thead>
<tr>
    
    <th width="20%">Hits</th>
    <th>Judul</th>
</tr>
</thead>
<tbody>

<?php $a=1; foreach($download as $download) { ?>

<tr class="odd gradeX">
    
    <td><?php echo $download->hits ?></td>
    <td><?php echo $download->judul_download ?></td>
</tr>

<?php $a++; } ?>

</tbody>
</table>
</div>
</div>

</div>
