<?php echo form_open(base_url('admin/data_penyakit/pencarian'),array('method'=>'get')); ?>

<div class="row">


    <div class="col-sm-3">
        <select name="id_kelurahan" class="form-control form-control-lg" id="id_kelurahan" onchange="showUser(this.value)" required="required">

            <option value="">PILIH KELURAHAN</option>

              <option value="Semua" <?php if(isset($_GET['id_kelurahan']) && $_GET['id_kelurahan']=="Semua") 
                    { 
                        echo "selected"; 
                    } ?>>SEMUA KELURAHAN</option>

            <?php foreach($kelurahan as $kelurahan) { ?>
                <option value="<?php echo $kelurahan->id_kelurahan ?>" 
                    <?php if(isset($_GET['id_kelurahan']) && $_GET['id_kelurahan']==$kelurahan->id_kelurahan) 
                    { 
                        echo "selected"; 
                    } ?>
                    >
                    <?php echo $kelurahan->nama_kelurahan ?>
                </option>
            <?php } ?> 
        </select>
    </div>



    <div class="col-sm-3">
        <select name="id_rw" class="form-control form-control-lg" id="id_rw" required="required">
            <option value="">PILIH RW</option>

            <option value="Semua" class="<?php foreach($kelurahan_dua as $kelurahan_dua) { echo $kelurahan_dua->id_kelurahan.' '; } ?> Semua" 
                <?php if(isset($_GET['id_rw']) && $_GET['id_rw']=="Semua") 
                    { 
                        echo "selected"; 
                    } ?>>SEMUA RW</option>

              <?php foreach($rw as $rw) { ?>
                <option value="<?php echo $rw->id_rw ?>" class="<?php echo $rw->id_kelurahan ?>" 

                    <?php if(isset($_GET['id_rw']) && $_GET['id_rw']==$rw->id_rw) 
                    { 
                        echo "selected"; 
                    } ?>
                    >
                    RW <?php echo $rw->rw ?>
                </option>
            <?php } ?>
            
        </select>
    </div>



    <div class="col-sm-3">
        <select name="id_penyakit" class="form-control form-control-lg" required="required">
            <option value="">PILIH MASALAH KESEHATAN</option>
              <option value="Semua" <?php if(isset($_GET['id_penyakit']) && $_GET['id_penyakit']=="Semua") 
                    { 
                        echo "selected"; 
                    } ?>>SEMUA MASALAH KESEHATAN</option>


            <?php foreach($jenis as $jenis) { ?>
                <option value="<?php echo $jenis->id_penyakit ?>"
                    <?php if(isset($_GET['id_penyakit']) && $_GET['id_penyakit']==$jenis->id_penyakit)
                    {
                        echo "selected";
                    } ?>
                    >

                    <?php 
                    echo $jenis->nama_penyakit;
                    ?>
                </option>
            <?php } ?>
            
        </select>
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-success btn-md" name="submit">
            <i class="fa fa-search"></i> Cari Data
        </button>
    </div>
</div>
<hr>
<?php echo form_close(); ?>