<?php

// Head
$head_site = $this->konfigurasi_model->listing();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> <?php echo $title ?> </title>
   <!-- Icon website -->
  <link href="<?php echo base_url('assets/upload/image/'.$head_site['icon']) ?>" rel="shortcut icon">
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
  <!-- iCheck -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/plugins/iCheck/square/blue.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <style>
    .login-ku {
      background-color: #666;
    }
    .konten {
      background-color: #fff;
      margin: 40px auto;
      max-width: 800px;
      border-radius: 10px;
      padding: 20px;
    }
    body, .bg-body {
      background: url(<?php echo base_url() ?>assets/img/banner.jpg);
      background-image:  no-repeat center center fixed;
      -webkit-background-size: cover;
      -moz-background-size: cover;
      -o-background-size: cover;
      background-size: cover;
    }
    .login-kamu {
      min-width: 40% !important;
      border-radius: 5px;
    }
  </style>

  <!-- jQuery 3 -->
<script src="<?php echo base_url() ?>assets/admin/bower_components/jquery/dist/jquery.min.js"></script>


<!-- JQUERY UI -->
<link rel="stylesheet" href="<?php echo base_url('assets/jquery-ui/jquery-ui.min.css') ?>">
<script src="<?php echo base_url('assets/jquery-ui/jquery-ui.min.js') ?>" type="text/javascript"></script>
<!-- SWEET ALERT -->
<link rel="stylesheet" href="<?php echo base_url() ?>assets/sweetalert/css/sweetalert.css">
<script src="<?php echo base_url() ?>assets/sweetalert/js/sweetalert.min.js"></script>
</head>


<body class="hold-transition login-page bg-body">
<div class="login-box login-kamu">
  <div class="login-logo">
   
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body" style="border-radius: 5px;">
    <div class="col-md-3 text-center">
      <p class="text-center"><img src="<?php echo base_url('assets/upload/image/'.$site['icon']) ?>" alt="<?php echo $site['namaweb'] ?>" class="img img-responsive text-center"></p>
    </div>
    <div class="col-md-9 text-left">
<h4 class="text-left" style="margin:0; font-size: 24px;">
       <a href="<?php echo base_url() ?>"><b><?php echo $site['namaweb'] ?></b></a>
    <br>
      <span style="font-size: 18px; padding:0; margin:0; line-height: 20px; font-weight: bold;"><?php echo $site['tagline'] ?></span>
    </h4>
    </div>
    <div class="clearfix"></div>
    
    <hr>
    <p class="login-box-msg text-left">Masukkan username dan password Anda</p>
      <?php // Validasi error
echo validation_errors('<div class="alert alert-warning  alert-dismissible"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>','</div>');

// Notifikasi
if($this->session->flashdata('sukses')) {
  echo '<div class="alert alert-success alert-dismissible"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>';
  echo $this->session->flashdata('sukses');
  echo '</div>';
} ?>



   <?php 
   
   echo form_open(base_url('login')); ?>
      <div class="form-group has-feedback">
        <input type="text" name="username" class="form-control" placeholder="Username">
        <span class="fa fa-user form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password" name="password" class="form-control" placeholder="Password">
        <span class="fa fa-lock form-control-feedback"></span>
      </div>

      <div class="row">
        
        <div class="col-xs-12">
          <button type="submit" class="btn btn-primary btn-lg btn-block">Login</button>
        </div>

        <!-- /.col -->
      </div> 
      <br>
      <p class="text-center"><?php echo $site['namaweb'] ?> - <?php echo $site['tagline'] ?></p>
    <?php echo form_close(); ?>


  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

<script>
    jQuery(document).ready(function($){
        $('.delete-link').on('click',function(){
            var getLink = $(this).attr('href');
            swal({
                    title: 'Hapus Data',
                    text: 'Yakin Anda akan menghapus data ini?',
                    html: true,
                    confirmButtonColor: '#d9534f',
                    showCancelButton: true,
                    },function(){
                    window.location.href = getLink
                });
            return false;
        });
    });
</script>
  <?php 
$sek  = date('Y');
$awal = $sek-100;
?>
<script>
$( ".datepicker" ).datepicker({
  inline: true,
  changeYear: true,
  changeMonth: true,
  dateFormat: "yy-mm-dd",
  yearRange: "<?php echo $awal ?>:<?php echo date('Y') ?>"
});

</script>

<!-- jQuery 3 -->
<script src="<?php echo base_url() ?>assets/admin/bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo base_url() ?>assets/admin/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="<?php echo base_url() ?>assets/admin/plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
</script>
</body>
</html>
