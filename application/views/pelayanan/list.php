 
<div class="row">
  <?php foreach ($pelayanan as $pelayanan) { ?>

    <div class="col-sm-6 col-md-3">
      <div class="brand-card">

        <!-- <div class="card-body"> -->

          <?php if($pelayanan->gambar != "") { ?>
           <!-- <div class="entry-media"> -->
            <!-- <figure> -->
             <a href="<?php echo base_url('pelayanan/read/'.$pelayanan->id_pelayanan) ?>">
              <img width="330px" src="<?php echo base_url('assets/upload/image/thumbs/'.$pelayanan->gambar) ?>" alt="<?php echo $pelayanan->judul_pelayanan ?>" class="img-responsive img-thumbnail" >
            </a>
            <!-- </figure> -->
            <!-- </div> -->
            <strong>
              <div class="card-footer" style="text-align:center;"><?php echo $pelayanan->judul_pelayanan ?></div>
            </strong>
            <!-- </div> -->
          </div>

        <?php } ?>

      </div>


    <?php } ?>

  </div>
