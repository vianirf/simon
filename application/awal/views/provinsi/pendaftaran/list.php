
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
<table class="table table-striped table-bordered table-hover" id="example1" width="100%">
<thead>
    <tr>
        <th width="5%">#</th>
        <th>Judul Periode</th>
        <th>Status</th>
        <th>Periode</th>
        <th>Pendaftar</th>
        <th>Lulus Provinsi</th>
        <th>Lulus Kemenkes</th>
        <th>Lulus Akademik</th>
        <th>SK</th>
        <th width="15%"></th>
    </tr>
</thead>
<tbody>
	<?php $i=1; foreach($gelombang as $gelombang) { 
        $id_provinsi    = $this->session->userdata('referensi');
        $id_gelombang   = $gelombang->id_gelombang;
        $jumlah         = $this->dasbor_provinsi_model->member_gelombang($id_gelombang,$id_provinsi);
        $app_provinsi   = $this->member_model->gelombang_provinsi_approval($id_gelombang,$id_provinsi);
        $app_kampus     = $this->member_model->gelombang_kampus_approval($id_gelombang,$id_provinsi);
        $app_pusat      = $this->member_model->gelombang_pusat_approval($id_gelombang,$id_provinsi);
        $app_sk         = $this->member_model->gelombang_sk_approval($id_gelombang,$id_provinsi);
        ?>
    <tr class="odd gradeX">
        <td><?php echo $i; ?>.</td>
        <td><a href="<?php echo base_url('provinsi/pendaftaran/kelola/'.$gelombang->id_gelombang) ?>"><?php echo $gelombang->judul ?> <sup><i class="fa fa-eye"></i></sup></a></td>
        <td><?php echo $gelombang->status_gelombang; ?></td>
        <td><?php echo date('d M Y',strtotime( $gelombang->tanggal_buka)); ?> s/d <?php echo date('d M Y',strtotime( 			$gelombang->tanggal_tutup)); ?>
            <br><small>Tgl Pengumuman: <?php echo date('d M Y',strtotime( $gelombang->tanggal_pengumuman)); ?></small>
        </td>
        <td>
            <?php echo count($jumlah) ?>
        </td>
        <td><?php echo $app_provinsi->total ?></td>
        
        <td><?php echo $app_pusat->total ?></td>
        <td><?php echo $app_kampus->total ?></td>
        <td><?php echo $app_sk->total ?></td>

        <td>

        

        <a href="<?php echo base_url('provinsi/pendaftaran/kelola/'.$gelombang->id_gelombang) ?>" class="btn btn-success btn-xs"><i class="fa fa-eye"></i> Kelola</a>
      
       
        </td>
    </tr>
    <?php $i++; } ?>
</tbody>
</table>