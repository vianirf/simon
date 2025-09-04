<?php 
$konfigurasi  = $this->konfigurasi_model->listing();
// Load data user yg sudah login
$id_user    = $this->session->userdata('id');
$user_login = $this->user_model->detail($id_user);
$site_header = $this->konfigurasi_model->listing();
?>
<header class="main-header">

    <!-- Logo -->
    <a href="<?php echo base_url('admin/dasbor') ?>" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
     <span class="logo-mini"><?php echo $konfigurasi['namaweb'] ?></span>
  <!-- logo for regular state and mobile devices -->
  <span class="logo-lg"><?php echo $konfigurasi['namaweb'] ?></span>
    </a>

    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
      <!-- Navbar Right Menu -->
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">

          <!-- User Account: style can be found in dropdown.less -->
          <li><a href="<?php echo base_url() ?>" class="btn btn-warning" target="_blank">
            <i class="fa fa-home"></i> Beranda
          </a></li>
          
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="<?php echo base_url() ?>assets/admin/dist/img/user2-160x160.jpg" class="user-image" alt="User Image">
              <span class="hidden-xs"><?php echo $user_login->nama ?> (<?php echo $user_login->akses_level ?>)</span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="<?php echo base_url() ?>assets/admin/dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">

                <p>
                 <?php echo $user_login->nama ?> (<?php echo $user_login->akses_level ?>)
                  <small>Last updated: <?php echo date('d M Y',strtotime($user_login->tanggal)) ?></small>
                </p>
              </li>
              
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="<?php echo base_url('provinsi/dasbor/profil') ?>" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right">
                  <a href="<?php echo base_url('login/logout') ?>" class="btn btn-default btn-flat">Sign out</a>
                </div>
              </li>
            </ul>
          </li>
         
        </ul>
      </div>

    </nav>
  </header>