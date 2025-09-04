

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $title ?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/dist/css/AdminLTE.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/css/print.css">
</head>
<body>
<div class="wrapper">
  <!-- Main content -->
  <section class="invoice">
    <!-- title row -->
    <div class="row">
      <!-- <div class="col-xs-4">
        <img src="<?php echo base_url('assets/upload/image/thumbs/'.$site['icon']) ?>" width="100">
      </div> -->
      <div class="col-xs-12">
<table> 
        <tbody>
          <tr>
            <td width="100"><img src="<?php echo base_url('assets/upload/image/thumbs/'.$site['icon']) ?>" width="100"></td>
            <td><h4 class="text-left">
  <?php echo strtoupper($gelombang->judul) ?>
  <br>TANGGAL: <?php echo date('d-m-Y',strtotime($gelombang->tanggal_buka)) ?> S/D <?php echo date('d-m-Y',strtotime($gelombang->tanggal_tutup)) ?>
  <br>KAMPUS <?php echo strtoupper($kampus->nama_kampus) ?>
  <br>JUMLAH PENDAFTAR: <?php echo count($member) ?> PESERTA
</h4></td>
          </tr>
        </tbody>
      </table>

<hr>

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
            if($member->approval_provinsi=="Pending") { 
                echo '<small class="btn btn-warning btn-xs"><i class="fa fa-clock-o"></i> '. $member->approval_provinsi.'</small>'; 
            }elseif($member->approval_provinsi=="Ditolak") {
                echo '<small class="btn btn-danger btn-xs"><i class="fa fa-times"></i> '. $member->approval_provinsi.'</small>'; 
            }else{
                echo '<small class="btn btn-success btn-xs"><i class="fa fa-check"></i> '. $member->approval_provinsi.'</small>'; 
            }
            ?></td>
    </tr>
    <?php $i++; } ?>
</tbody>
</table>

</div>
    <!-- /.col -->
  </div>


    
  </section>
  <!-- /.content -->
</div>
<!-- ./wrapper -->
</body>
</html>

