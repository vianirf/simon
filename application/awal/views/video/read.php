<div id="content" role="main">
<div class="page-header dark">
</div><!-- End .container -->
</div><!-- End .page-header -->

<div class="container">
<div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12 isotopeSelector">
            <article class="">
              <h2><?php echo $video->judul ?></h2>
              <p><?php echo nl2br($video->keterangan) ?></p>
              <div class="embed-responsive embed-responsive-16by9">
                <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/<?php echo $video->video ?>"></iframe>
              </div>
            </article>
            <div class="clearfix"></div>
          </div>
        </div>
</div>

 
 </div><!-- End .row -->
</div><!-- End .container -->

<div class="mb20"></div><!-- space -->

</div><!-- End #content -->