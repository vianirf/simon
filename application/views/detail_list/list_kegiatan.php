 
<div class="row">
  <?php foreach ($kegiatan as $kegiatan) { ?>

    <div class="col-sm-6 col-lg-3">
      <div class="brand-card">

        <!-- <div class="card-body"> -->

          <?php if($kegiatan->foto != "") { ?>
           <!-- <div class="entry-media"> -->
            <!-- <figure> -->
             <a href="<?php echo base_url('kegiatan/read/'.$kegiatan->id_kegiatan) ?>">
              <img width="330px" src="<?php echo base_url('assets/upload/image/'.$kegiatan->foto) ?>" alt="<?php echo $kegiatan->nama_kegiatan ?>" class="img-responsive img-thumbnail" >
            </a>
            <!-- </figure> -->
            <!-- </div> -->
            <strong>
              <div class="card-footer" style="text-align:center;"><?php echo $kegiatan->nama_kegiatan ?><br>Pajero : <?php echo $kegiatan->nama ?></div>
            </strong>
            <!-- </div> -->
          </div>

        <?php } ?>

      </div>


    <?php } ?>

  </div>
