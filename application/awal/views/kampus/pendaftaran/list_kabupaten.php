
<p>
   <a href="<?php echo base_url('kampus/pendaftaran/export_pdf/'.$gelombang->id_gelombang) ?>" class="btn btn-success btn-lg">
       <i class="fa fa-file-pdf-o"></i> Export ke PDF
   </a>
   <a href="<?php echo base_url('kampus/pendaftaran/export_excel/'.$gelombang->id_gelombang) ?>" class="btn btn-primary btn-lg">
       <i class="fa fa-file-excel-o"></i> Export ke Excel
   </a>
</p>
<?php
// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success">';
  echo $this->session->flashdata('sukses');
  echo '</div>';
}
?>


<?php $attribute = ' class="form-inline"'; echo form_open(base_url('kampus/pendaftaran/cari'),$attribute); ?>
<div class="alert alert-success">
  <div class="form-group form-group-lg">
    <label>Cari data pendaftar (Nama, Nomor Identitas)</label><br>
    <input type="text" name="s" class="form-control col-md-6" placeholder="Cari data">
    <input type="submit" name="jamaah" class="btn btn-primary btn-lg" value="Cari data">
   
  </div>
</div>

<?php echo form_close(); ?>


<table class="table table-striped table-bordered table-hover semua" width="100%">
<thead>
    <tr>
        <th width="5%">NO</th>
        <th>Nama</th>
        <th>Puskesmas</th>
        <th>Kecamatan</th>
        <th>Kabupaten</th>
        <th>Provinsi</th>
        <th>Status</th>
        <th width="20%">Action</th>
    </tr>
</thead>
<tbody>
  <?php $i=1; foreach($member as $member) { 
$user_id    = $member->id_member;
        $site       = $this->konfigurasi_model->home();
        $keluarga   = $this->keluarga_model->member($user_id);
        $pendidikan = $this->riwayat_pendidikan_model->member($user_id);
        $pekerjaan  = $this->riwayat_pekerjaan_model->member($user_id);
?>
    <tr class="odd gradeX">
        <td><?php echo $i; ?>.</td>
        <td><?php echo $member->nama ?>
            <small><br>Kode: </small>
        </td>
        <td><?php echo $member->nama_puskesmas ?></td>
        <td><?php echo $member->nama_kecamatan; ?></td>
         <td><?php echo $member->nama_kabupaten; ?></td>
        <td><?php echo $member->nama_provinsi; ?></td>
        <td><?php 
            if($member->approval_kampus=="Pending") { 
                echo '<small class="btn btn-warning btn-xs"><i class="fa fa-clock-o"></i> '. $member->approval_kampus.'</small>'; 
            }elseif($member->approval_kampus=="Ditolak") {
                echo '<small class="btn btn-danger btn-xs"><i class="fa fa-times"></i> '. $member->approval_kampus.'</small>'; 
            }else{
                echo '<small class="btn btn-success btn-xs"><i class="fa fa-check"></i> '. $member->approval_kampus.'</small>'; 
            }
            ?></td>
        <td>

        <?php include('approval.php') ?>
        <a href="<?php echo base_url('kampus/pendaftaran/detail/'.$member->id_member) ?>" class="btn btn-success btn-xs" target="_blank"><i class="fa fa-eye"></i> Detail</a>
        <a href="<?php echo base_url('kampus/pendaftaran/cetak/'.$member->id_member) ?>" class="btn btn-info btn-xs" target="_blank"><i class="fa fa-print"></i> Cetak</a>
        <!-- <a href="<?php echo base_url('kampus/pendaftaran/edit/'.$member->id_member) ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a> -->
         <a href="<?php echo base_url('kampus/pendaftaran/akses/'.$member->id_member) ?>" class="btn btn-danger btn-xs" target="_blank"><i class="fa fa-lock"></i> Buka Akses</a>
        
      
       
        </td>
    </tr>
    <?php $i++; } ?>
</tbody>
</table>

