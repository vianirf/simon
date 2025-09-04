<?php 
// Validation errors
echo validation_errors('<p class="alert alert-warning">','</p>');
?>

<form action="<?php echo base_url('admin/laporan') ?>" method="post" class="form-inline">
  <div class="form-group">
    <select name="tahun" class="form-control" id="tahun">
      <option value="">Tahun---</option>
      <?php foreach($tahun as $tahun) { ?>
        <option value="<?php echo $tahun->tahun ?>">
        <?php echo $tahun->tahun ?> - <?php echo $tahun->tahun_ajaran ?>
        </option>
      <?php } ?>
    </select>
  </div>

  <div class="form-group">
    <select name="id_gelombang" class="form-control" id="id_gelombang">
      <option value="">Pilih Gelombang</option>
      <option value="semua" class="<?php foreach($tahun2 as $tahun2) { echo $tahun2->tahun.' '; } ?>">Semua Gelombang</option>
      <?php foreach($gelombang as $gelombang) { ?>
        <option value="<?php echo $gelombang->id_gelombang ?>" class="<?php echo $gelombang->tahun ?>">
        <?php echo $gelombang->judul ?>
        </option>
      <?php } ?>
    </select>
  </div>

  <div class="form-group">
    <select name="status_siswa" class="form-control">
      <option value="">Pilih Status Siswa</option>
      <option value="semua">Semua status---</option>
      <option value="Pending">Pending</option>
      <option value="Diterima">Diterima</option>
      <option value="Tidak Diterima">Tidak Diterima</option>
    </select>
  </div>

  <div class="form-group">
    <button type="submit" name="submit" class="btn btn-success">
    <i class="fa fa-print"></i> Buat Laporan</button>
    <button type="reset" name="reset" class="btn btn-primary">
    <i class="fa fa-print"></i> Reset</button>
  </div>
<?php
echo form_close();
?>
<hr>
<div class="alert alert-success">
Berikut hasil pencarian: Periode <strong><?php echo $year ?></strong> dengan status <strong><?php echo $status_siswa ?></strong> pada <strong><?php if($this->uri->segment(5)=="semua") { echo "Semua gelombang"; }else{ echo $gel->judul; } ?></strong>
</div>

<script>
$("#id_gelombang").chained("#tahun");
</script>


<?php
// Session 
if($this->session->flashdata('sukses')) { 
	echo '<div class="alert alert-success">';
	echo $this->session->flashdata('sukses');
	echo '</div>';
} 
// Error
echo validation_errors('<div class="alert alert-success">','</div>'); 
?>


<div class="panel-body">

<a href="<?php echo base_url('admin/laporan/cetak/'.$year.'/'.$id_gelombang.'/'.$status_siswa) ?>" class="btn btn-success" target="_blank"><i class="fa fa-print"></i> Cetak Laporan</a>

<a href="<?php echo base_url('admin/laporan/excel/'.$year.'/'.$id_gelombang.'/'.$status_siswa) ?>" class="btn btn-primary" target="_blank"><i class="fa fa-file-excel-o"></i> Export ke Excel</a>

</p>


<table class="table table-striped table-bordered table-hover" id="example1" width="100%">
<thead>
    <tr>
        <th>#</th>
        <th>Nama</th>
        <th>Gelombang</th>
        <th>Tempat, tanggal lahir</th>
        <th>Status Siswa</th>
    </tr>
</thead>
<tbody>
	<?php 
date_default_timezone_set("Asia/Jakarta"); 
  $i=1; foreach($siswa as $siswa) { ?>
    <tr class="odd gradeX">
        <td><?php echo $i; ?>.</td>
        <td><?php echo $siswa->nama ?>
        <br>
        <small>Jen.Kelamin: 
        <?php echo $siswa->jenis_kelamin ?></small></td>
        <td><?php echo $siswa->judul ?><br>
        <small>Tgl buka: <?php echo date('d M Y',strtotime( $siswa->tanggal_buka)); ?>
        <br>Tgl tutup: <?php echo date('d M Y',strtotime(       $siswa->tanggal_tutup)); ?>
        <br>Pengumuman: <?php echo date('d M Y',strtotime( $siswa->tanggal_pengumuman)); ?></small>
        </td>
        <td><?php echo $siswa->tempat_lahir.', '.date('d-m-Y',strtotime($siswa->tanggal_lahir)); ?>
          <br><small>
            Foto: <?php if($siswa->gambar=="") { echo 'Belum'; }else{ echo 'Sudah'; } ?> 
                  <sup><a href="<?php echo base_url('admin/siswa/gambar/'.$siswa->id_siswa) ?>" target="_blank"><i class="fa fa-pencil"></i> Edit</a></sup>
            <br>KK: <?php if($siswa->kk=="") {  echo 'Belum'; }else{ ?>Sudah<?php } ?> 
                  <sup><a href="<?php echo base_url('admin/siswa/kk/'.$siswa->id_siswa) ?>" target="_blank"><i class="fa fa-pencil"></i> Edit</a></sup>
            <br>Akta: <?php if($siswa->akta=="") {  echo 'Belum'; }else{ ?>Sudah<?php } ?> 
                  <sup><a href="<?php echo base_url('admin/siswa/akta/'.$siswa->id_siswa) ?>" target="_blank"><i class="fa fa-pencil"></i> Edit</a></sup>
          </small>

        </td>
        <td>

        <?php 
        $sekarang     = date('Y-m-d');
        $pengumuman   = date('Y-m-d',strtotime($siswa->tanggal_pengumuman));
        // Hasil
        if($siswa->status_siswa=="Pending" && date($sekarang) > date($pengumuman)) { 
        ?>
          <span class="btn btn-xs btn-warning">
          <i class="fa fa-times"></i> Pending
          </span>
        <?php 
        }elseif ($siswa->status_siswa=="Diterima") { 
        ?>        
          <span class="btn btn-xs btn-success">
          <i class="fa fa-check"></i> <?php echo $siswa->status_siswa ?>
          </span>
        <?php }else{ ?>
          <span class="btn btn-xs btn-warning">
          <i class="fa fa-clock-o"></i> <?php echo $siswa->status_siswa ?>
          </span>
        <?php } ?>
        </td>
    </tr>
    <?php $i++; } ?>
</tbody>
</table>