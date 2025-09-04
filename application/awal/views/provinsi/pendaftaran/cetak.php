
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
        <table class="table table-bordered">
          <tbody>
            <tr>
              <td width="70%">
                <h4>
          <i class="fa fa-globe"></i> <?php echo $site['namaweb'] ?> - <?php echo $site['tagline'] ?>
        </h4><br>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
              tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
              quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
              consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
              cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
              proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
              <br><p>
                <?php echo nl2br($site['alamat']) ?>
              </p>
              </td>
              <td>
                <img src="<?php echo base_url('assets/admin/dist/img/user2-160x160.jpg') ?>" width="200">
              </td>
            </tr>
          </tbody>
        </table>
        
        
      </div>
      <!-- /.col -->
    </div>

    <!-- title row -->
  <div class="row">
    <div class="col-xs-12">
      <h2 class="page-header text-uppercase" style="margin-bottom: 20px">
        <small class="pull-right">No Pend : 2/10/2014</small>
      </h2>

      <table class="table table-bordered table-striped text-uppercase">
        <tbody>
          <tr>
            <td width="30%">NOMOR IDENTITAS</td>
            <td>: <?php echo $member->nomor_identitas; ?></td>
          </tr>
          <tr>
            <td width="30%">NAMA LENGKAP</td>
            <td>: <?php echo $member->nama; ?></td>
          </tr>
          <tr>
            <td>TEMPAT, TANGGAL LAHIR</td>
            <td>: <?php if($member->tempat_lahir != "") { echo $member->tempat_lahir . ', '; } ?><?php if($member->tanggal_lahir != "") { echo date('d M Y', strtotime($member->tanggal_lahir)); } ?></td>
          </tr>
          <tr>
            <td>JENIS KELAMIN</td>
            <td>: <?php echo $member->jenis_kelamin; ?></td>
          </tr>
          <tr>
            <td>AGAMA</td>
            <td>: <?php echo $member->nama_agama; ?></td>
          </tr>
          <tr>
            <td>NOMOR TELEPON/ HP/ FAX</td>
            <td>: <?php echo $member->telepon; ?><?php if($member->hp != "") { echo " / " . $member->hp; } ?><?php if($member->fax != "") { echo " / " . $member->fax; } ?></td>
          </tr>
          <tr>
            <td>ALAMAT</td>
            <td>: <?php echo $member->alamat; ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="col-xs-12 table-responsive">
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i> Berikut ini adalah summary informasi data keluarga.
      </div><div class="clearfix"></div>
      <table class="table table-bordered table-striped text-uppercase">
        <thead>
          <tr>
            <th width="5%">NO</th>
            <th>NAMA</th>
            <th>HUB. KELUARGA</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; foreach($keluarga as $keluarga) { ?>
          <tr>
            <td><?php echo $no; ?></td>
            <td><?php echo $keluarga['nama_keluarga']; ?></td>
            <td><?php echo $keluarga['nama_hubkel']; ?></td>
          </tr>
          <?php $no++; } ?>
        </tbody>
      </table>
    </div>
    <!-- /.col -->

  <div class="col-xs-12 table-responsive">
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i> Berikut ini adalah summary informasi riwayat pendidikan.
      </div><div class="clearfix"></div>
      <table class="table table-bordered table-striped text-uppercase">
        <thead>
          <tr>
            <th width="5%">NO</th>
            <th>NAMA INSTITUSI</th>
            <th>JENJANG</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; foreach($pendidikan as $pendidikan) { ?>
          <tr>
            <td><?php echo $no; ?></td>
            <td>
              <?php echo $pendidikan['nama_institusi']; ?><br>
              <small>
                Fakultas: <?php echo $pendidikan['fakultas'] ?><br>
                Jurusan: <?php echo $pendidikan['jurusan'] ?>
              </small>
            </td>
            <td><?php echo $pendidikan['jenjang']; ?></td>
          </tr>
          <?php $no++; } ?>
        </tbody>
      </table>
    </div>

    <div class="col-xs-12 table-responsive">
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i> Berikut ini adalah summary informasi riwayat pekerjaan.
      </div><div class="clearfix"></div>
      <table class="table table-bordered table-striped text-uppercase">
        <thead>
          <tr>
            <th width="5%">NO</th>
            <th>UNIT KERJA</th>
            <th>JABATAN</th>
            <th>PENGHARGAAN</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; foreach($pekerjaan as $pekerjaan) { ?>
          <tr>
            <td><?php echo $no; ?></td>
            <td>
              <?php echo $pekerjaan['unit_kerja']; ?><br>
              <small>
                Pegawai: <?php echo $pekerjaan['jenis_pegawai'] ?><br>
                Status: <?php echo $pekerjaan['status_pegawai'] ?>
              </small>
            </td>
            <td><?php echo $pekerjaan['pekerjaan']; ?></td>
            <td><?php echo $pekerjaan['penghargaan']; ?></td>
          </tr>
          <?php $no++; } ?>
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
