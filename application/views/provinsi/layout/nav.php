<!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
     
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>

        <!-- DATA DASHBOARD -->
        <li>
          <a href="<?php echo base_url('provinsi/dasbor') ?>">
            <i class="fa fa-dashboard"></i> <span>DASHBOARD</span>
        </a></li>

         <!-- DATA PENDAFTARAN -->
        <li>
          <a href="<?php echo base_url('provinsi/pendaftaran') ?>">
            <i class="fa fa-stethoscope"></i> <span>DATA PENDAFTARAN</span>
        </a></li>

        <!-- PENCARIAN -->
        <li>
          <a href="<?php echo base_url('provinsi/pendaftaran/cari') ?>">
            <i class="fa fa-search"></i> <span>PENCARIAN DATA</span>
        </a></li>

        <!-- DATA PANDUAN -->
        <li>
          <a href="<?php echo base_url('provinsi/dasbor/panduan') ?>">
            <i class="fa fa-question"></i> <span>BUKU PANDUAN</span>
        </a></li>

        <!-- PASSWORD -->
        <li>
          <a href="<?php echo base_url('provinsi/dasbor/profil') ?>">
            <i class="fa fa-lock"></i> <span>UPDATE PROFIL USER</span>
        </a></li>

        <!-- LOGOOUT -->
        <li>
          <a href="<?php echo base_url('login/logout') ?>">
            <i class="fa fa-sign-out"></i> <span>KELUAR</span>
        </a></li>

      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <?php echo $title ?>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo base_url('admin/dasbor') ?>"><i class="fa fa-dashboard"></i> Dasbor</a></li>
        <li><a href="<?php echo base_url('admin/'.$this->uri->segment(2)) ?>"><?php echo ucfirst(str_replace('_', ' ', $this->uri->segment(2))) ?></a></li>
        <li class="active"><?php echo $title ?></li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Info boxes -->
      <div class="row">
        <div class="col-xs-12">
        <div class="box">
          <div class="box-body" style="min-height: 500px;">
