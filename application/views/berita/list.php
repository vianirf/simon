<div id="content" role="main">
    <div class="page-header dark larger larger-desc">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <br>
                    <h1 style="font-style: italic;"><img src="<?php echo base_url('assets/upload/image/'.$site->logo) ?>" alt="Mobirise" style="height: 5rem;"> <?php echo $title ?></h1>
                    <br>
                </div><!-- End .col-md-6 -->
            </div><!-- End .row -->
        </div><!-- End .container -->
    </div><!-- End .page-header -->

    <div class="mb40"></div><!-- space -->

    <div class="container">
        <div class="row">

            <div class="col-md-8" style="background-color: #dce1dd;">

                <?php foreach($berita as $berita) { ?>
                    <article class="entry">

                        <div class="row">

                            <div class="col-md-4">

                                <?php if($berita->gambar != "") { ?>
                                    <div class="entry-media">
                                      <figure>
                                          <a href="<?php echo base_url('berita/read/'.$berita->slug_berita) ?>">
                                            <img src="<?php echo base_url('assets/upload/image/thumbs/'.$berita->gambar) ?>" alt="<?php echo $berita->judul_berita ?>" class="img-responsive">
                                        </a>
                                    </figure>
                                </div>
                            <?php } ?>

                        </div>

                        <div class="col-md-12">

                            <h4 class="entry-title"><a href="<?php echo base_url('berita/read/'.$berita->slug_berita) ?>" style="color: #ff0000;">
                                <?php echo $berita->judul_berita ?></a></h2>
                                
                            <span class="entry-date"><b style="color: #000000;">
                                <?php echo strtoupper($this->website->hari($berita->tanggal_post)) ?></b>

                                <div class="entry-content">
                                   <p style="color: #000000;"><?php echo strip_tags(character_limiter($berita->isi_berita,160)) ?></p>
                               </div><!-- End .entry-content -->

                               <footer class="entry-footer clearfix">
                                <span class="entry-cats">
                                    <span class="entry-label" style="color: #000000;"><i class="fa fa-tag"></i> Kategori: </span><a href="<?php echo base_url('berita/kategori/'.$berita->slug_kategori) ?>" style="color: #000000;"> <?php echo $berita->nama_kategori ?></a>
                                </span><!-- End .entry-tags -->
                               <!--  <span class="entry-separator">/</span>
                                <a href="#" class="entry-eye" style="color: #ffc107;"><?php echo $berita->hits ?> hits</a> -->
                               <!--  <span class="entry-separator">/</span>
                                Oleh <a href="#" class="entry-author" style="color: #ffc107;"><?php if($berita->nama =="") { echo "Admin"; }else{ echo $berita->nama; } ?></a> -->
                            </footer>
                            <br>
                        </div><!-- End .col-md-6 -->
                    </div><!-- End .row -->

                </article>
            <?php } ?> 

            <div class="clearfix"></div>
<hr>
<div class="col-md-12 text-center pagination pagin">
    <div class="clearfix"></div>
    <?php if(isset($pagin)) { echo $pagin; }  ?>
    <div class="clearfix"></div>
</div>

        </div>

        <div class="col-md-4">

            <div class="panel panel-default">
                <div class="panel-heading"><h4 style="color: #f60606;">Berita Terpopuler</h4></div>
                <div class="panel-body">
                 <div class="widget">
                    <ul class="links" style="padding: 10px 15px; list-style: pointer;">
                        <?php foreach($populer as $populer) { ?>
                            <li style="border-bottom: dotted thin #fcc;"><a href="<?php echo base_url('berita/read/'.$populer->slug_berita) ?>" style="color: #000;"><?php echo $populer->judul_berita ?> (<?php echo number_format($populer->hits,'0',',','.') ?> hits)</a></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</div>



</div><!-- End .row -->
</div><!-- End .container -->

<div class="mb20"></div><!-- space -->

</div><!-- End #content -->