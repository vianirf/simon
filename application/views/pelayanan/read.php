<div class="card">
  <div class="card-body">
    <div class="carousel slide" id="carouselExampleControls" data-ride="carousel">
      <div class="carousel-inner">
        <?php foreach ($brosur as $brosur) { ?>
          <div class="carousel-item active">
           <img src="<?php echo base_url('assets/upload/image/'.$brosur->gambar) ?>">
         </div>
       <?php } ?>
     </div>
     <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>
</div>
</div>




