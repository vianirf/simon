<!-- PAGE TITLE SECTION-->
<style type="text/css" media="screen">
  #map iframe {
    width: 100%;
    height: auto;
    min-height: 400px;
  }
  .mapku {
    border-bottom: solid 2px #000;
  }
  .mapku iframe {
    max-height: 100px;
    width: 100%;

  }
</style>
<div class="row kontak">
  <div class="col-md-4">
        <p><strong><?php echo $site->namaweb ?></strong>
          <br><?php echo nl2br($site->alamat) ?></p>

        <p><strong>TELEPON/HP:</strong><br>
          <i class="fa fa-phone"></i> <?php echo $site->telepon ?>
        <br><i class="fa fa-mobile"></i> <?php echo $site->hp ?>
        <br><i class="fa fa-envelope"></i> <?php echo $site->email ?></a>  
        </p>
  </div>

  <div class="col-md-8">      
  <style type="text/css" media="screen">
   iframe {
      width: 100%;
      height: 300px;
      margin-top: 30px;
    }
  </style>

        <?php echo $site->google_map ?>

    </div>
  </div>
</div>

