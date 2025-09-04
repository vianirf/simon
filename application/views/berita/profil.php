
<div class="row">
<div class="col-md-8 col-md-offset-2">

    <article class="entry single">
        <h1 class="entry-title"><?php echo $title ?></h1>
        <hr>
        <?php if($berita->gambar !="") { ?>
        
        <div class="entry-media">
            <figure>
                <img src="<?php echo base_url('assets/upload/image/'.$berita->gambar) ?>" class="img img-responsive img-thumbnail"  alt="<?php echo $title ?>">
            </figure>
        </div> 

        <?php } ?>        

        <div class="entry-content">
            <?php echo $berita->isi_berita ?>
        </div><!-- End .entry-content -->


    </article>
    </div>
</div>
