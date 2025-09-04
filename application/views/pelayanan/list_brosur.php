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


<div class="row">


  <?php if($brosur->gambar=="") { echo "Belum ada brosur"; }
  else{ ?>
   <div class="col-md-12">
     <div class="entry-media">
      <img class="tengah" width="700px" src="<?php echo base_url('assets/upload/image/'.$brosur->gambar) ?>" alt="<?php echo $brosur->nama ?>" class="img-responsive img-thumbnail" >
    </div>
  </div>
<?php } ?>

</div>



