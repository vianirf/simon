<div class="bg-lightgrayv2 pt60 pb10-xs bg-statistik">

    <div class="container">
        <h2 class="title-underblock dark text-center mb50">Statistik</h2>
        <div class="row">

        <?php 
        foreach($statistik as $statistik) { 
            $id_statistik       = $statistik->id_statistik;
            $data_statistik     = $this->data_statistik_model->statistik_home($id_statistik);
        ?>

            <div class="col-md-3 col-xs-6 count-container smaller text-center">
                <span class="count" data-from="0" data-to="<?php echo $data_statistik->nilai_total ?>" data-speed="3000" data-refresh-interval="50"><?php echo $data_statistik->nilai_total ?></span>
                <h4><?php echo character_limiter($statistik->judul_statistik,24) ?></h4>
                <p><a href="<?php echo base_url('statistik/read/'.$statistik->slug_statistik) ?>" class="btn btn-success btn-xs"><i class="fa fa-link"></i> Lihat detail</a></p>
            </div><!-- End .count-container -->

        <?php } ?>

        </div><!-- End .row -->
    </div><!-- End .container -->
    <div class="mb50"></div>
</div>