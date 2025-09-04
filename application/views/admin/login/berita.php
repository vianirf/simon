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
  </style>
</head>
<body class="hold-transition login-ku">
  
<div class="container konten">

  <div class="login-logo">
    <a href="<?php echo base_url() ?>">
      <img src="<?php echo base_url('assets/upload/image/'.$site['banner']) ?>" alt="<?php echo $title ?>" class="img img-responsive img-thumbnail">
    </a>
  </div>

<div class="row">
  <div class="col-md-12">
    <p class="text-right">
      <a href="<?php echo base_url('login') ?>" class="btn btn-success btn-sm">
        <i class="fa fa-angle-double-left"></i> Kembali
      </a>
    </p>
    <h2><?php echo $title ?></h2><hr>

    <!-- /.box-header -->
                  <div class="box-body">
                    <ul class="products-list product-list-in-box">

                      <?php foreach($berita as $berita) { ?>
                      <li class="item">
                        <div class="product-img">
                          <img src="<?php echo base_url('assets/upload/image/'.$berita->gambar) ?>" alt="<?php echo $berita->judul_berita ?>">
                        </div>
                        <div class="product-info">
                          <a href="<?php echo base_url('read/'.$berita->slug_berita) ?>" class="product-title"><?php echo $berita->judul_berita ?>
                            <span class="label label-warning pull-right"><?php echo date('d M Y',strtotime($berita->tanggal_update)) ?></span></a>
                          <span class="product-description">
                               <?php echo character_limiter($berita->isi_berita,200) ?>
                              </span>
                        </div>
                      </li>

                      <?php } ?>

                      <li><div class="product-info text-right"><br>
                        <a href="<?php echo base_url('berita') ?>" class="btn btn-success btn-xs product-title"><i class="fa fa-newspaper-o"></i> Indeks berita... </a>
                      </div>
                      </li>
                     
                      
                    </ul>
                  </div>
                <!-- end berita -->
</div>
  <div class="col-md-12 text-center">
    <hr><p><?php echo $site['namaweb'] ?> - <?php echo date('Y') ?></p>
  </div>
  </div>
</div>


  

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
