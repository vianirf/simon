<p><a href="<?php echo base_url('admin/statistik/tambah') ?>" class="btn btn-success btn-lg">
<i class="fa fa-plus"></i> Tambah Judul Baru</a> 
<?php 
$url_navigasi = $this->uri->segment(2); 
if($this->uri->segment(3) != "") { 
 ?>
<a href="<?php echo base_url('admin/'.$url_navigasi) ?>">
 <small class="btn btn-info btn-lg"><i class="fa fa-arrow-circle-left"></i> Kembali</small></a>
 <?php } ?>
</p>

<?php
// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}
?>

<table class="table table-bordered table-hover table-striped" id="example1">
<thead class="bordered-darkorange">
<tr>
    <th>NO</th>
    <th width="22%">ACTION</th>
    <th>JUDUL</th>
    <th>TAHUN</th>
    <th width="15%">STATUS - BERANDA</th>
    <th>DATA</th>
    <th>VIEW</th>
    <th>AUTHOR</th>
</tr>
</thead>
<tbody>

<?php 
$i=1; foreach($statistik_dasbor as $statistik_dasbor) { 
$id_statistik         = $statistik_dasbor->id_statistik;
$data_statistik       = $this->data_statistik_model->statistik($id_statistik);
$kategori_statistik   = $this->data_statistik_model->kategori_statistik($id_statistik);
?>

<tr class="odd gradeX">
    <td><?php echo $i ?></td>
    <td>

       <div class="btn-group">
          <button type="button" class="btn btn-success btn-xs"><i class="fa fa-search"></i> Lihat Data</button>
          <button type="button" class="btn btn-success btn-xs dropdown-toggle" data-toggle="dropdown">
            <span class="caret"></span>
            <span class="sr-only">Toggle Dropdown</span>
          </button>
          <ul class="dropdown-menu" role="menu">
            <?php $x=1; foreach($kategori_statistik as $kategori_statistik) { ?>
            <li><a href="<?php echo base_url('admin/statistik/data_statistik/'.$kategori_statistik->id_kategori_statistik.'/'.$statistik_dasbor->id_statistik) ?>"><i class="fa fa-check"></i> <?php echo $kategori_statistik->nama_kategori_statistik.' ('.$x.')'; ?></a></li>
            <?php $x++; } ?>
            
          </ul>
        </div>

      <a href="<?php echo base_url('admin/statistik/import/'.$statistik_dasbor->slug_statistik) ?>" 
      class="btn btn-primary btn-xs"><i class="fa fa-file-excel-o"></i> Import</a>

      <!-- <a href="<?php echo base_url('statistik/read/'.$statistik_dasbor->slug_statistik) ?>" 
      class="btn btn-success btn-xs" target="_blank"><i class="fa fa-eye"></i></a> -->

      <a href="<?php echo base_url('admin/statistik/edit/'.$statistik_dasbor->id_statistik) ?>" 
      class="btn btn-warning btn-xs"><i class="fa fa-edit"></i></a>


    </td>
    <td>
   <!--  <a href="<?php echo base_url('admin/statistik/edit/'.$statistik_dasbor->id_statistik) ?>">
    <?php echo $statistik_dasbor->judul_statistik ?> <sup><i class="fa fa-pencil"></i></sup>
    </a>
      <small>
        <br>Update: <?php echo date('d M Y H:i: s',strtotime($statistik_dasbor->tanggal)) ?>
        <br>Urutan: <?php echo $statistik_dasbor->urutan ?>
        <br>Periode: <?php echo $statistik_dasbor->periode ?>
      </small> -->
    </td>
   
    <td><?php echo $statistik_dasbor->tahun ?></td>
    <td>
   <a href="<?php echo base_url('admin/statistik/status_statistik/'.$statistik_dasbor->status_statistik) ?>"><?php echo $statistik_dasbor->status_statistik ?><sup><i class="fa fa-link"></i></sup>
    </a> - <?php echo $statistik_dasbor->tampil_depan ?></td>
    <td><?php echo number_format(count($data_statistik)) ?> Data</td>
   
    <td><?php echo $statistik_dasbor->jenis_tampilan ?></td>
     <td>
   <!--  <a href="<?php echo base_url('admin/statistik/author/'.$statistik_dasbor->id_user) ?>">
    <?php echo $statistik_dasbor->nama ?><sup><i class="fa fa-link"></i></sup>
    </a> --></td>
    
</tr>

<?php $i++; } ?>

</tbody>
</table>
