<?php 

$statistik_menu           = $this->statistik_model->home();
$id_statistik_nav         = $statistik_menu->id_statistik;

$nav_blog_data            = $this->data_statistik_model->statistik_blok($id_statistik_nav);
$kategori_statistik_menu  = $this->kategori_statistik_model->statistik_home($id_statistik_nav);
// $id_kategori_statistik_nav= $kategori_statistik_menu->id_kategori_statistik;
// $nomornya_menu            = $kategori_statistik_menu->urutan;
// $menu                     = $this->grafik_model->parameter_statistik($id_statistik_nav,$id_kategori_statistik_nav);
 ?>
<div class="app-body">
  <div class="sidebar">
    <nav class="sidebar-nav">
      <ul class="nav">

        <!-- HOME -->
        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url() ?>">
            <i class="fa fa-home"></i> BERANDA
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('iks') ?>">
            <i class="fa fa-bar-chart"></i> MONITORING DATA PENYAKIT
          </a>
        </li>

       <!-- <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('perbandingan') ?>">
            <i class="fa fa-globe"></i> PROFIL PUSKESMAS
          </a>
        </li> -->

        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('pelayanan') ?>">
            <i class="fa fa-calendar-check-o"></i> PELAYANAN WARGA
          </a>
        </li>

          <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('berita') ?>">
            <i class="fa fa-podcast"></i> BULETIN SEHAT
          </a>
        </li>

         <!-- <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('pelayanan') ?>">
            <i class="fa fa-calendar-check-o"></i> PELAYANAN
          </a>
        </li> -->

          <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('login') ?>">
            <i class="fa fa-podcast"></i> LOGIN
          </a>
        </li>

       <!--  <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('berita') ?>">
            <i class="fa fa-spinner"></i> SPM
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('perbandingan') ?>">
            <i class="fa fa-key"></i> PKP
          </a>
        </li>

         <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('perbandingan') ?>">
            <i class="fa fa-magic"></i> INOVASI
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('perbandingan') ?>">
            <i class="fa fa-google-wallet"></i> PROGRAM ESENSIAL
          </a>
        </li>

         <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('perbandingan') ?>">
            <i class="fa fa-child"></i> PROGRAM PENGEMBANGAN
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url('perbandingan') ?>">
            <i class="fa fa-archive"></i> KOTAK SARAN
          </a>
        </li> -->
        

        
      </ul>
    </nav>
    <button class="sidebar-minimizer brand-minimizer" type="button"></button>
  </div>
  <main class="main">
    <!-- Breadcrumb-->
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?php echo base_url() ?>">HOME</a></li>
      <?php if($this->uri->segment(1) != "") { ?>
      <li class="breadcrumb-item">
        <a href="<?php echo base_url($this->uri->segment(1)) ?>"><?php echo strtoupper(str_replace('_', ' ', $this->uri->segment(1))) ?></a>
      </li>
    <?php } ?>
      <li class="breadcrumb-item active"><?php echo strtoupper($title) ?></li>
      <!-- Breadcrumb Menu-->
      
    </ol>
    <div class="container-fluid">
      <div class="animated fadeIn">
        <div class="row">

<div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <i class="fa fa-align-justify"></i> <?php echo strtoupper($title) ?>
        <!-- <div class="card-header-actions">
          <a class="card-header-action" href="http://coreui.io/docs/components/bootstrap-breadcrumb/" target="_blank">
            <small class="text-muted">docs</small>
          </a>
        </div> -->
      </div>
      <div class="card-body">
