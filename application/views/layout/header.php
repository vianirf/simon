<?php 
$site           = $this->konfigurasi_model->home();
$id_member      = $this->session->userdata('id_member');
$member         = $this->member_model->detail($id_member);
// nav profile
$nav_profil     = $this->nav_model->nav_profil();
 ?>
<header class="app-header navbar">
      <button class="navbar-toggler sidebar-toggler d-lg-none mr-auto" type="button" data-toggle="sidebar-show">
        <span class="navbar-toggler-icon"></span>
      </button>
      <a class="navbar-brand" href="<?php echo base_url() ?>">
        <img class="navbar-brand-full" src="<?php echo base_url('assets/upload/image/'.$site->logo) ?>" width="50" heigh="50" alt="CoreUI Logo">
        <img class="navbar-brand-minimized" src="<?php echo base_url('assets/upload/image/'.$site->logo) ?>"  width="50" heigh="50" alt="CoreUI Logo">
      </a>
      <button class="navbar-toggler sidebar-toggler d-md-down-none" type="button" data-toggle="sidebar-lg-show">
        <span class="navbar-toggler-icon"></span>
      </button>
      <ul class="nav navbar-nav d-md-down-none">
        <li class="nav-item px-3">
          <a class="nav-link" href="<?php echo base_url() ?>"><?php echo $site->namaweb ?> - <?php echo $site->tagline ?></a>
        </li>
        
      </ul>
      <ul class="nav navbar-nav ml-auto">

        
        <!-- Home -->
        <li class="nav-item px-3">
          <a class="nav-link" href="<?php echo base_url() ?>">HOME</a>
        </li>

       <!--  <?php foreach($nav_profil as $nav_profil) { ?>
          <li class="nav-item px-3">
          <a class="nav-link" href="<?php echo base_url('berita/profil/'.$nav_profil->slug_berita) ?>"><?php echo strtoupper($nav_profil->judul_berita) ?></a>
        </li>
        <?php } ?> -->

       <!--  <li class="nav-item px-3">
          <a class="nav-link" href="<?php echo base_url('perbandingan') ?>">
            PERBANDINGAN
          </a>
        </li> -->

        <!-- Kontak -->
       <!--  <li class="nav-item px-3">
          <a class="nav-link" href="<?php echo base_url('kontak') ?>">CONTACT</a>
        </li> -->

      </ul>
      <button class="navbar-toggler sidebar-toggler d-lg-none mr-auto" type="button" data-toggle="sidebar-show">
        <span class="navbar-toggler-icon"></span>
      </button>
      <button class="navbar-toggler sidebar-toggler d-md-down-none" type="button" data-toggle="sidebar-lg-show">
        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- <button class="navbar-toggler aside-menu-toggler d-md-down-none" type="button" data-toggle="aside-menu-lg-show">
        <span class="navbar-toggler-icon"></span>
      </button>
      <button class="navbar-toggler aside-menu-toggler d-lg-none" type="button" data-toggle="aside-menu-show">
        <span class="navbar-toggler-icon"></span>
      </button> -->
    </header>
