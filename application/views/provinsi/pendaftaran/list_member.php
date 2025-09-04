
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

<p>
    <button type="button" class="btn btn-info">
        <strong>1)</strong> Provinsi
    </button>
    <button type="button" class="btn btn-primary">
        <strong>2)</strong> Kampus
    </button>
    <button type="button" class="btn btn-warning">
        <strong>3)</strong> Kemenkes
    </button>
</p>


<table class="table table-striped table-bordered table-hover" id="example1" width="100%">
<thead>
    <tr>
        <th width="5%">#</th>
        <th>Nama</th>
        <th>Puskesmas</th>
        <th>Kabupaten</th>
        <th>Kecamatan</th>
        <th>Status</th>
        <th>Pendaftar</th>
        <th>Lulus Provinsi</th>
        <th>Lulus Kemenkes</th>
        <th>Lulus Akademik</th>
        <th>SK</th>
        <!-- <th width="15%">Approval</th> -->
        <th width="20%">Action</th>
    </tr>
</thead>
<tbody>
	<?php $i=1; foreach($member as $member) { ?>
    <tr class="odd gradeX">
        <td><?php echo $i; ?>.</td>
        <td><?php echo $member->nama ?>
            <small><br>Kode: </small>
        </td>
        <td><?php echo $member->nama_puskesmas ?></td>
        <td><?php echo $member->nama_kabupaten; ?></td>
        <td><?php echo $member->nama_kecamatan; ?></td>
        <td><?php echo $member->status_akun; ?></td>
        <td><?php echo $member->approval_provinsi; ?></td>
        <td><?php echo $member->approval_pusat; ?></td>
        <td><?php echo $member->approval_kampus; ?></td>
        <td><?php echo $member->approval_sk; ?></td>
        <!-- <td>
            <button class="btn btn-success btn-xs"><i class="fa fa-check"></i> 1</button>
            <button class="btn btn-default btn-xs"><i class="fa fa-check"></i> 2</button>
            <button class="btn btn-warning btn-xs"><i class="fa fa-check"></i> 3</button>
            <button class="btn btn-warning btn-xs"><i class="fa fa-check"></i> 4</button>
        </td> -->
        <td>

        <a href="<?php echo base_url('provinsi/pendaftaran/detail/'.$member->id_member) ?>" class="btn btn-success btn-xs" target="_blank"><i class="fa fa-eye"></i> Detail</a>
        <a href="<?php echo base_url('provinsi/pendaftaran/cetak/'.$member->id_member) ?>" class="btn btn-info btn-xs" target="_blank"><i class="fa fa-print"></i> Cetak</a>
        <a href="<?php echo base_url('provinsi/pendaftaran/edit/'.$member->id_member) ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a>
         <a href="<?php echo base_url('provinsi/pendaftaran/akses/'.$member->id_member) ?>" class="btn btn-danger btn-xs" target="_blank"><i class="fa fa-lock"></i> Buka Akses</a>
        <a href="<?php echo base_url('provinsi/pendaftaran/delete/'.$member->id_member) ?>" class="btn btn-default btn-xs"><i class="fa fa-trash"></i> Delete</a>
      
       
        </td>
    </tr>
    <?php $i++; } ?>
</tbody>
</table>