<?php echo form_open(base_url('iks/statistik'),array('method'=>'get')); ?>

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
        <select name="id_rw" class="form-control form-control-lg" id="id_rw">
            <option value="">PILIH RW</option>

            <option value="Semua" class="<?php foreach($kelurahan_dua as $kelurahan_dua) { echo $kelurahan_dua->id_kelurahan.' '; } ?> Semua" 
                <?php if(isset($_GET['id_rw']) && $_GET['id_rw']=="Semua") 
                    { 
                        echo "selected"; 
                    } ?>>SEMUA RW</option>

              <?php foreach($rw_list as $rw_list) { ?>
                <option value="<?php echo $rw_list->id_rw ?>" class="<?php echo $rw_list->id_kelurahan ?>" 

                    <?php if(isset($_GET['id_rw']) && $_GET['id_rw']==$rw_list->id_rw) 
                    { 
                        echo "selected"; 
                    } ?>
                    >
                    RW <?php echo $rw_list->rw ?>
                </option>
            <?php } ?>
            
        </select>
    </div>


    <div class="col-sm-3">
        <select name="tahun" class="form-control form-control-lg" required="required">
            <option value="">PILIH TAHUN</option>
            <?php foreach($list_tahun as $list_tahun) { ?>
                <option value="<?php echo $list_tahun->tahun ?>"
                    <?php if(isset($_GET['tahun']) && $_GET['tahun']==$list_tahun->tahun)
                    {
                        echo "selected";
                    } ?>
                    >

                    <?php 
                    echo $list_tahun->tahun;
                    ?>
                </option>
            <?php } ?>
            
        </select>
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-success btn-lg" name="submit">
            <i class="fa fa-search"></i> Lihat Data
        </button>
    </div>
</div>
<hr>
<?php echo form_close(); ?>