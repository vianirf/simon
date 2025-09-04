<div id="content" role="main">
<div class="page-header dark larger larger-desc">
<div class="container">
<div class="row">
    <div class="col-md-12">
        <h1><?php echo $title ?></h1>
    </div><!-- End .col-md-6 -->
</div><!-- End .row -->
</div><!-- End .container -->
</div><!-- End .page-header -->

<div class="mb40"></div><!-- space -->

<div class="container">
<div class="row">

    <ul id="portfolio-filter" class="text-left">
        <li class="active"><a href="#" data-filter="*">View All</a></li>
        <?php if(count($kategori)>1) { foreach($kategori as $kategori) { ?>
            <li><a href="#" data-filter=".<?php echo $kategori->slug_kategori_galeri ?>"><?php echo $kategori->nama_kategori_galeri ?></a></li>
            <?php }}else{ ?>

           <!--  <li><a href="#" data-filter=".<?php echo $kategori->slug_kategori_galeri ?>"><?php echo $kategori->nama_kategori_galeri ?></a></li> -->
        <?php } ?>
      </ul>

<div id="portfolio-item-container" class="max-col-4 popup-gallery">
<?php foreach($galeri as $galeri) { ?>
 <div class="portfolio-item portfolio-meta-slideup push <?php echo $galeri->slug_kategori_galeri ?>">
    <figure>
        <a href="<?php echo base_url('assets/filemanager/userfiles/image/'.$galeri->gambar) ?>" class="zoom-item" title="<?php echo $galeri->judul_galeri ?>">
        <img src="<?php echo base_url('assets/filemanager/userfiles/image/thumbs/'.$galeri->gambar) ?>" alt="<?php echo $galeri->judul_galeri ?>"  class="img-responsive">
        </a>
    </figure>  
    <div class="portfolio-meta dark">
        <h2 class="portfolio-title"><a href="<?php echo base_url('galeri/read/'.$galeri->id_galeri) ?>"><?php echo $galeri->judul_galeri ?></a></h2>
        <div class="portfolio-tags"><a href="<?php echo base_url('galeri/kategori/'.$galeri->slug_kategori_galeri) ?>"><?php echo $galeri->nama_kategori_galeri ?></a></div>
        <a class="portfolio-favourite" href="#" title="Favourite">
            <i class="fa fa-heart-o"></i>
            <span><?php echo $galeri->hits ?></span>
        </a>
    </div><!-- End .portfolio-meta -->                            
</div><!-- End .portfolio-item -->

<?php } ?>  
</div>

 </div>
</div>

    <div class="clearfix"></div>
        <div class="col-md-12 text-center pagination pagin">
        <div class="clearfix"></div>
        <?php if(isset($pagin)) { echo $pagin; }  ?>
        <div class="clearfix"></div>
        </div>
 
 </div><!-- End .row -->
</div><!-- End .container -->

<div class="mb20"></div><!-- space -->

</div><!-- End #content -->