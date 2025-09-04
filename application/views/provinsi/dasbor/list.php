<!-- Info boxes -->
  <div class="row">
    <div class="col-md-3 col-sm-6 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-aqua"><i class="ion ion-ios-people-outline"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Pendaftar</span>
          <span class="info-box-number"><?php echo number_format(count($member),'0',',','.') ?><small> orang</small></span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <!-- /.col -->
    <div class="col-md-3 col-sm-6 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-red"><i class="fa fa-phone"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Periode Pendaftaran</span>
          <span class="info-box-number"><?php echo number_format(count($gelombang),'0',',','.') ?><small> Gelombang</small></span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <!-- /.col -->

    <!-- fix for small devices only -->
    <div class="clearfix visible-sm-block"></div>

    <div class="col-md-3 col-sm-6 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-green"><i class="fa fa-plane"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Kampus</span>
          <span class="info-box-number"><?php echo number_format(count($kampus),'0',',','.') ?> <small>kampus</small></span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <!-- /.col -->
    <div class="col-md-3 col-sm-6 col-xs-12">
      <div class="info-box">
        <span class="info-box-icon bg-yellow"><i class="ion ion-ios-people-outline"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Puskesmas</span>
          <span class="info-box-number"><?php echo number_format(count($puskesmas),'0',',','.') ?><small> Puskesmas</small></span>
        </div>
        <!-- /.info-box-content -->
      </div>
      <!-- /.info-box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->

<div class="panel panel-info">
	<div class="panel-heading">DATA PENDAFTAR</div>

<div class="panel-body">

<?php $attribute = ' class="form-inline"'; echo form_open(base_url('provinsi/pendaftaran/cari'),$attribute); ?>
<div class="alert alert-success">
	<div class="form-group form-group-lg">
    <label>Cari data pendaftar (Nama, Nomor Identitas)</label><br>
    <input type="text" name="s" class="form-control col-md-6" placeholder="Cari data">
    <input type="submit" name="jamaah" class="btn btn-primary btn-lg" value="Cari data">
   
  </div>
</div>

<?php echo form_close(); ?>

<h4 class="alert alert-info">
	<i class="fa fa-warning"></i> Berikut ini adalah data pendaftaran DLP
</h4>
<?php $this->load->view('provinsi/pendaftaran/list'); ?>
</div>
</div>