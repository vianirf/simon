

<div class="container features18 popup-btn-cards cid-rBa7RsBenj" id="features18-3">
  <h5 class="mbr-section-title pb-3 align-center mbr-fonts-style display-2" style="font-size: 2.5rem;">
  Artikel Pajero</h5>
  <div class="row">
      <?php foreach($berita as $berita) { ?>
        <div class="col-sm-6 col-md-3">
          <div class="brand-card">
            <div class="card-wrapper">
              <div class="card-img">
                <div class="mbr-overlay"></div>
                <div class="mbr-section-btn text-center">

                  <a href="<?php echo base_url('berita/read/'.$berita->slug_berita) ?>" class="btn btn-primary display-4">Baca..</a>
                </div>

                <?php if($berita->gambar != "") { ?>
                  <div class="entry-media">
                    <figure>
                      <a href="<?php echo base_url('berita/read/'.$berita->slug_berita) ?>">
                        <img src="<?php echo base_url('assets/upload/image/thumbs/'.$berita->gambar) ?>" alt="<?php echo $berita->judul_berita ?>" class="img-responsive">
                      </a>
                    </figure>
                  </div>
                <?php } ?>
                <div class="card-box">
                  <h4 class="card-title mbr-fonts-style display-7">
                   <?php echo $berita->judul_berita ?>
                 </h4>
                 <p><?php echo strip_tags(character_limiter($berita->isi_berita,160)) ?></p>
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

