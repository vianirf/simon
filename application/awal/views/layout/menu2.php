<?php 
$nav_statistik            = $this->statistik_model->home();
$id_statistik_nav         = $nav_statistik->id_statistik;
$nav_blog_data            = $this->data_statistik_model->statistik_blok($id_statistik_nav);

 ?>
<div class="app-body">
  <div class="sidebar">
    <nav class="sidebar-nav">
      <ul class="nav">
        <!-- <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url() ?>">
            <i class="fa fa-home"></i> HOMEPAGE
          </a>
        </li> -->

        <?php 
        foreach($nav_blog_data as $nav_blog_data) {
          $id_blok_data_nav         = $nav_blog_data->id_blok_data;
          $menu_kategori_statistik  = $this->kategori_statistik_model->aktif($id_statistik_nav,$id_blok_data_nav);
        ?>
        <!-- MENU <?php echo strtoupper($nav_blog_data->nama_blok_data) ?>-->
        <li class="nav-item nav-dropdown">
          <a class="nav-link nav-dropdown-toggle" href="#">
            <i class="fa fa-pie-chart"></i> <?php echo strtoupper($nav_blog_data->nama_blok_data) ?></a>
          <ul class="nav-dropdown-items">
            <?php foreach($menu_kategori_statistik as $menu_kategori_statistik) { ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo base_url('grafik/kategori/'.$menu_kategori_statistik->slug_statistik.'/'.$menu_kategori_statistik->slug_kategori_statistik) ?>"><i class="fa fa-search"></i> <?php echo $menu_kategori_statistik->nama_kategori_statistik ?></a></li>
            <?php } ?>            
          </ul>
        </li>
        <?php } ?>
        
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
