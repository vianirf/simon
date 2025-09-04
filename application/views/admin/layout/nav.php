<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">

    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu" data-widget="tree">
      <li class="header">MAIN NAVIGATION</li>

      <!-- DATA PEGAWAI -->
      <li>
        <a href="<?php echo base_url('admin/dasbor') ?>">
          <i class="fa fa-dashboard"></i> <span>DASHBOARD</span>
        </a></li>

        <!-- DATA IKS -->
        <li>
          <a href="<?php echo base_url('admin/iks') ?>">
            <i class="fa fa-bar-chart"></i> <span>DATA IKS PER-RW</span>
          </a></li>

          <!-- DATA IKS KELURAHAN -->
          <li>
            <a href="<?php echo base_url('admin/iks_kelurahan') ?>">
              <i class="fa fa-bar-chart"></i> <span>DATA IKS PER-KELURAHAN</span>
            </a></li>


        <!-- DATA STATISTIK 
        <li class="treeview">
          <a href="#">
            <i class="fa fa-bar-chart"></i> <span>DATA STATISTIK</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?php echo base_url('admin/statistik') ?>"><i class="fa fa-table"></i> Data Statistik</a></li>
            <li><a href="<?php echo base_url('admin/kategori_statistik') ?>"><i class="fa fa-plus"></i> Kategori Statistik</a></li>
            <li><a href="<?php echo base_url('admin/blok_data') ?>"><i class="fa fa-upload"></i> Blok Data Statistik</a></li>
          </ul>
        </li>
      -->

      <!-- DATA REFERENSI -->
      <li class="treeview">
        <a href="#">
          <i class="fa fa-table"></i> <span>REFERENSI DATA</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <!--   <li><a href="<?php echo base_url('admin/puskesmas') ?>"><i class="fa fa-hospital-o"></i> Data Puskesmas</a></li>
            <li><a href="<?php echo base_url('admin/hubkel') ?>"><i class="fa fa-group"></i> Data Hubungan Keluarga</a></li>
            <li><a href="<?php echo base_url('admin/kampus') ?>"><i class="fa fa-graduation-cap"></i> Data Perguruan Tinggi</a></li> -->
            <?php if($this->session->userdata('akses_level') == "Admin") { ?>
            <li><a href="<?php echo base_url('admin/provinsi') ?>"><i class="fa fa-tags"></i> Data Provinsi</a></li>
            <li><a href="<?php echo base_url('admin/kabupaten') ?>"><i class="fa fa-tags"></i> Data Kabupaten</a></li>
            <li><a href="<?php echo base_url('admin/kecamatan') ?>"><i class="fa fa-tags"></i> Data Kecamatan</a></li>
            <li><a href="<?php echo base_url('admin/kelurahan') ?>"><i class="fa fa-tags"></i> Data Kelurahan</a></li>
          <?php } ?>
            <li><a href="<?php echo base_url('admin/profil_rw') ?>"><i class="fa fa-tags"></i> Data Profil RW</a></li>
            
            
            <!-- <li><a href="<?php echo base_url('admin/rw') ?>"><i class="fa fa-tags"></i> Data Jenjang Pendidikan</a></li>
              <li><a href="<?php echo base_url('admin/pekerjaan') ?>"><i class="fa fa-tags"></i> Data Jenis Pekerjaan</a></li> -->
            </ul>
          </li>


          <!-- DATA PROFIL SDM -->
        <!--   <li class="treeview">
            <a href="#">
              <i class="fa fa-map"></i> <span>DATA PROFIL SDM RW</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">

              <li><a href="<?php echo base_url('admin/profil_sdm') ?>"><i class="fa fa-bars"></i> Data SDM RW</a></li>
              <li><a href="<?php echo base_url('admin/fasilitas/tambah') ?>"><i class="fa fa-plus"></i>Tambah Data SDM</a></li>
              
              <li><a href="<?php echo base_url('admin/jenis_fasilitas') ?>"><i class="fa fa-tree"></i>Jenis Sarpras</a></li>
            </ul>
          </li> -->



          <!-- DATA REFERENSI -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-map"></i> <span>SARANA DAN PRASARANA</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url('admin/fasilitas') ?>"><i class="fa fa-bars"></i> Data Sarpras RW</a></li>
              <li><a href="<?php echo base_url('admin/fasilitas/tambah') ?>"><i class="fa fa-plus"></i>Tambah Data Sarpras</a></li>
            </ul>
          </li>


          <!-- DATA PENYAKIT -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-thermometer-4"></i> <span>MASALAH KESEHATAN</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url('admin/data_penyakit') ?>"><i class="fa fa-bars"></i> Data Masalah Kesehatan</a></li>
              <li><a href="<?php echo base_url('admin/fasilitas/tambah') ?>"><i class="fa fa-plus"></i>Tambah Data</a></li>
            </ul>
          </li>

           <!-- DATA WARGA SAKIT -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-user-circle-o"></i> <span>Warga Sakit</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url('admin/warga_sakit') ?>"><i class="fa fa-bars"></i>Data Warga Sakit</a></li>
              <li><a href="<?php echo base_url('admin/warga_sakit/tambah') ?>"><i class="fa fa-plus"></i>Tambah Data Warga Sakit</a></li>
            </ul>
          </li>


          <!-- DATA REFERENSI -->
          <li class="treeview">
            <a href="#">
              <i class="fa fa-calendar-check-o"></i> <span>KEGIATAN SUPERVISOR</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">

              <li><a href="<?php echo base_url('admin/kegiatan') ?>"><i class="fa fa-object-group"></i> Data Kegiatan Pajero</a></li>
              <li><a href="<?php echo base_url('admin/kegiatan/tambah') ?>"><i class="fa fa-plus"></i>Tambah Data Sarpras</a></li>
              <?php if($this->session->userdata('akses_level') == "Admin") { ?>
              <li><a href="<?php echo base_url('admin/jenis_kegiatan') ?>"><i class="fa fa-info-circle"></i>Master Data Kegiatan</a></li>
            <?php } ?>
              
            </ul>
          </li>

          


          <!-- KEGIATAN PAJERO -->
          <!-- <li class="treeview">
            <a href="#">
              <i class="fa fa-calendar-check-o"></i> <span>KEGIATAN PAJERO</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">

              <li><a href="<?php echo base_url('admin/fasilitas') ?>"><i class="fa fa-bars"></i> Data Kegiatan</a></li>
              <li><a href="<?php echo base_url('admin/fasilitas/tambah') ?>"><i class="fa fa-plus"></i>Tambah Data Kegiatan</a></li>
              <li><a href="<?php echo base_url('admin/jenis_kegiatan') ?>"><i class="fa  fa-calendar"></i>Jenis Kegiatan</a></li>
            </ul>
          </li> -->

          <li class="treeview">
            <a href="#">
              <i class="fa fa-group"></i><span>PELAYANAN WARGA</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url('admin/pelayanan') ?>"><i class="fa fa-bars"></i>Data Pelayanan</a></li>
              <li><a href="<?php echo base_url('admin/pelayanan/tambah') ?>"><i class="fa fa-plus"></i>Tambah Data Pelayanan</a></li>
            </ul>
          </li>


          <li class="treeview">
            <a href="#">
              <i class="fa fa-eercast"></i><span>PROGRAM UKM</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url('admin/p_esensial') ?>"><i class="fa fa-bars"></i>Data Program Esensial</a></li>
              <li><a href="<?php echo base_url('admin/pelayanan/tambah') ?>"><i class="fa fa-plus"></i>Tambah Data Pelayanan</a></li>
              <li><a href="<?php echo base_url('admin/m_pengembangan') ?>"><i class="fa fa-plus"></i>Master Program Pengembangan</a></li>
              <?php if($this->session->userdata('akses_level') == "Admin") { ?>
                <li><a href="<?php echo base_url('admin/m_esensial') ?>"><i class="fa fa-address-card"></i>Master Program Esensial</a></li>
              <?php } ?>
            </ul>
          </li>

          <?php if($this->session->userdata('akses_level') == "Admin") { ?>

            <li class="treeview">
              <a href="#">
                <i class="fa fa-group"></i><span>MASTER DATA</span>
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
              <ul class="treeview-menu">
               <li><a href="<?php echo base_url('admin/jenis_fasilitas') ?>"><i class="fa fa-tree"></i>Jenis Sarpras</a></li>
               <li><a href="<?php echo base_url('admin/jenis_sdm_rw') ?>"><i class="fa fa-tree"></i>Jenis SDM</a></li>
               <li><a href="<?php echo base_url('admin/penyakit') ?>"><i class="fa fa-recycle"></i>Jenis Penyakit</a></li>
               <li><a href="<?php echo base_url('admin/jabatan') ?>"><i class="fa fa-tags"></i>Master Data Jabatan</a></li>
               <li><a href="<?php echo base_url('admin/petugas') ?>"><i class="fa fa-child"></i>Master Data Petugas</a></li>

             </ul>
           </li>
         <?php } ?>




           <!-- DATA PEGAWAI -->
        <!-- <li>
          <a href="<?php echo base_url('admin/popup') ?>">
            <i class="fa fa-tree"></i> <span>GAMBAR POP UP</span>
        </a></li>
      -->

      
      <!-- DATA BERITA -->
      <li class="treeview">
        <a href="#">
          <i class="fa fa-newspaper-o"></i> <span>BULETIN SEHAT</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li><a href="<?php echo base_url('admin/berita') ?>"><i class="fa fa-table"></i> Data Berita</a></li>
          <li><a href="<?php echo base_url('admin/berita/tambah') ?>"><i class="fa fa-plus"></i> Tambah Berita</a></li>
          <li><a href="<?php echo base_url('admin/kategori') ?>"><i class="fa fa-tags"></i> Kategori Berita</a></li>
        </ul>
      </li>


      <!-- DATA GALERI -->
     <!--  <li class="treeview">
        <a href="#">
          <i class="fa fa-image"></i> <span>GALERI DAN BANNER</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li><a href="<?php echo base_url('admin/galeri') ?>"><i class="fa fa-table"></i> Data Galeri</a></li>
          <li><a href="<?php echo base_url('admin/galeri/tambah') ?>"><i class="fa fa-plus"></i> Tambah Galeri</a></li>
          <li><a href="<?php echo base_url('admin/kategori_galeri') ?>"><i class="fa fa-tags"></i> Kategori Galeri</a></li>
        </ul>
      </li> -->



      <!-- DATA DOWNLOAD -->
     <!--  <li class="treeview">
        <a href="#">
          <i class="fa fa-download"></i> <span>DOWNLOAD FILE</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li><a href="<?php echo base_url('admin/download') ?>"><i class="fa fa-table"></i> Data Download</a></li>
          <li><a href="<?php echo base_url('admin/download/tambah') ?>"><i class="fa fa-plus"></i> Tambah Download</a></li>
          <li><a href="<?php echo base_url('admin/kategori_download') ?>"><i class="fa fa-tags"></i> Kategori Download</a></li>
        </ul>
      </li>
    -->
    <!-- DATA VIDEI -->
     <!--  <li class="treeview">
        <a href="#">
          <i class="fa fa-youtube"></i> <span>VIDEO YOUTUBE</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li><a href="<?php echo base_url('admin/video') ?>"><i class="fa fa-table"></i> Data Video</a></li>
          <li><a href="<?php echo base_url('admin/video/tambah') ?>"><i class="fa fa-plus"></i> Tambah Video</a></li>
        </ul>
      </li> -->
      <?php if($this->session->userdata('akses_level') == "Admin") { ?>
        <!-- DATA USER -->
        <li class="treeview">
          <a href="#">
            <i class="fa fa-lock"></i> <span>PENGGUNA SISTEM</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?php echo base_url('admin/user') ?>"><i class="fa fa-table"></i> Data Pengguna Sistem</a></li>
            <li><a href="<?php echo base_url('admin/user/tambah') ?>"><i class="fa fa-plus"></i> Tambah Pengguna Sistem</a></li>
          </ul>
        </li>
      <?php } ?>



      <?php if($this->session->userdata('akses_level') == "Admin") { ?>

        <!-- DATA KONFIGURASI -->
        <li class="treeview">
          <a href="#">
            <i class="fa fa-wrench"></i> <span>KONFIGURASI</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
           <li><a href="<?php echo base_url('admin/dasbor/konfigurasi') ?>"><i class="fa fa-plus"></i> Konfigurasi Umum</a></li>
           <li><a href="<?php echo base_url('admin/dasbor/icon') ?>"><i class="fa fa-home"></i> Ganti Icon</a></li>
           <li><a href="<?php echo base_url('admin/dasbor/logo') ?>"><i class="fa fa-image"></i> Ganti Logo</a></li>
           <li><a href="<?php echo base_url('admin/dasbor/pesan_cetak') ?>"><i class="fa fa-comments"></i> Pesan di Formulir Pendaftaran</a></li>
           <li><a href="<?php echo base_url('admin/dasbor/banner') ?>"><i class="fa fa-book"></i> Ganti Banner</a></li>
         </ul>
       </li>
     <?php } ?>



   <!-- DATA PEGAWAI -->
   <li>
    <a href="<?php echo base_url('admin/panduan') ?>">
      <i class="fa fa-question"></i> <span>BUKU PANDUAN</span>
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
      <?php echo word_limiter($title,6) ?>
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo base_url('admin/dasbor') ?>"><i class="fa fa-dashboard"></i> Dasbor</a></li>
      <li><a href="<?php echo base_url('admin/'.$this->uri->segment(2)) ?>"><?php echo ucfirst(str_replace('_', ' ', $this->uri->segment(2))) ?></a></li>
      <li class="active"><?php echo character_limiter($title,10) ?></li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <!-- Info boxes -->
    <div class="row">
      <div class="col-xs-12">
        <div class="box">
          <div class="box-body" style="min-height: 500px;">
