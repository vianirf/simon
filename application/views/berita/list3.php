  <section class="menu cid-qTkzRZLJNu" once="menu" id="menu1-0">


    <nav class="navbar navbar-expand beta-menu navbar-dropdown align-items-center navbar-fixed-top navbar-toggleable-sm">
        <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
        </button>
        <div class="menu-logo">
            <div class="navbar-brand">
                <span class="navbar-logo" style="font-size: 1.5rem;">
                    <a href="https://mobirise.com">
                        <img src="<?php echo base_url('assets/upload/image/'.$site->logo) ?>" alt="Mobirise" style="height: 3.5rem;">
                    </a>
                </span>
                <span class="navbar-caption-wrap">
                    <a class="navbar-caption text-white display-4" href="<?php echo base_url('berita') ?>" style="font-size: 1.5rem;"> PAJERO
                    </a>
                </span>
            </div>
        </div>


        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav nav-dropdown" data-app-modern-menu="true">
                <li class="nav-item">
                    <a class="nav-link link text-white display-4" href="https://mobirise.com" style="font-size: 1.5rem;">
                        <span class="mbri-home mbr-iconfont mbr-iconfont-btn" style="font-size: 1.5rem;"></span>
                        Services
                    </a>
                </li>
                
            </ul>

        </div>
    </nav>
</section>

<section class="services6 cid-rBazczgSiM" id="services6-j">
    <!---->
    
    <!---->
    <!--Overlay-->
    
    <!--Container-->
    <div class="container">
        <div class="row">
            <!--Titles-->
            <div class="title col-12">
                <br>
                <h2 class="align-left mbr-fonts-style m-0 display-1" style="font-size: 2rem;">
                    <?php echo $title ?>
                </h2>
                <br>
            </div>

            <!--Card-1-->
            <br>
            <div class="card col-12 pb-5">
             <?php foreach($berita as $berita) { ?>
                <div class="card-wrapper media-container-row media-container-row">
                    <div class="card-box">
                        <div class="row">
                            <div class="col-12 col-md-2">
                                <!--Image-->
                                <div class="mbr-figure">
                                    <br>
                                    <img src="<?php echo base_url('assets/upload/image/thumbs/'.$berita->gambar) ?>" alt="<?php echo $berita->judul_berita ?>" class="img-responsive">
                                </div>
                            </div>
                            <div class="col-12 col-md-10">
                                <div class="wrapper">
                                    <div class="top-line pb-3">
                                        <br>
                                        <p class="mbr-text cost mbr-fonts-style m-0" style="font-size: 1rem;">
                                           <span class="category"><?php echo $berita->nama_kategori ?></span>
                                       </p>
                                       <h4 class="card-title mbr-fonts-style display-5">
                                          <a href="<?php echo base_url('berita/read/'.$berita->slug_berita) ?>"> <?php echo $berita->judul_berita ?></a>

                                      </h4>
                                  </div>
                                  <div class="bottom-line">
                                   <p><?php echo strip_tags(character_limiter($berita->isi_berita,160)) ?></p>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       <?php } ?>

</div>
 <div class="clearfix"></div>
<div class="col-md-12 text-center pagination pagin">
    <div class="clearfix"></div>
    <?php if(isset($pagin)) { echo $pagin; }  ?>
    <div class="clearfix"></div>
   </div>
</div>
</div>
</div>



</section>


