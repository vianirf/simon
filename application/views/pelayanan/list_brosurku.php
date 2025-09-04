<style type="text/css" media="screen">

 img.tengah{
  display: block;
  margin-left: auto;
  margin-right: auto;
  text-align: center;
  width: 75%;
  border-top-left-radius: calc(.25rem - 1px);
  border-top-right-radius: calc(.25rem - 1px);
}
</style>

    <div class="fadeOut owl-carousel owl-theme">
      <?php foreach ($brosur as $brosur) { ?>
        <div class="item">
          <img class="tengah" width="700px" src="<?php echo base_url('assets/upload/image/'.$brosur->gambar) ?>" alt="<?php echo $brosur->nama ?>" class="img-responsive img-thumbnail">
        </div>
      <?php } ?>
    </div>

<script>
    jQuery(document).ready(function($) {
      $('.fadeOut').owlCarousel({
        items: 1,
        animateOut: 'fadeOut',
        loop: true,
        margin: 10,
    });
      $('.custom1').owlCarousel({
        animateOut: 'slideOutDown',
        animateIn: 'flipInX',
        items: 1,
        margin: 30,
        stagePadding: 30,
        smartSpeed: 450
    });
  });
</script>