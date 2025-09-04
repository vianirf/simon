<?php  

?>
<p>
  <a href="<?php echo base_url('admin/kelurahan/koordinat') ?>" class="btn btn-success">
    <i class="fa fa-file-excel-o"></i> Import Koordinat</a>
  </p>
  <?php
// Notifikasi
  if($this->session->flashdata('sukses')) {
    echo '<div class="alert alert-success">';
    echo $this->session->flashdata('sukses');
    echo '</div>';
  }
  ?>

  <table class="table table-striped table-bordered table-hover" id="example1">
    <thead>
      <tr>
        <th width="5%">#</th>
        <th>Nama</th>
        <th>Kode</th>
        <th>Kecamtan</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Data RW</th>
        <th>Coordinats</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

      <?php $i=1; foreach($kelurahan as $kelurahan) { 
        $id_kelurahan = $kelurahan->id_kelurahan;
        $rw           = $this->rw_model->bykelurahan($id_kelurahan);
        ?>

        <tr class="odd gradeX">
          <td><?php echo $i ?></td>
          <td><?php echo $kelurahan->nama_kelurahan ?></td>
          <td><?php echo $kelurahan->id_kelurahan ?><br><small>kode kelurahan versi eis:<br> <?php echo $kelurahan->kelurahan_id ?></small></td>
          <td><?php echo $kelurahan->nama_kecamatan ?><br><?php echo $kelurahan->nama_provinsi ?><br><small><?php echo $kelurahan->nama_kabupaten ?></small></td>
          <td><?php echo $kelurahan->latitude ?></td>
          <td><?php echo $kelurahan->longitude ?></td>
          <td>
            <?php if($rw) { $no=1; foreach($rw as $rw) { ?>

              <?php  if($rw->koordinat=="" || $rw->koordinat=='[]') { ?>
                <span class="text-warning"><i class="fa fa-times"></i></span><?php }else{ ?>
                <span class="text-success"><i class="fa fa-check"></i></span>
               <?php } echo ' RW '.$rw->rw; ?>
              <br>

            <?php $no++; }}else{ echo '<span class="btn btn-danger btn-xs">Belum ada data RW</span>'; } ?>
          </td>
          <td><?php if($kelurahan->json_data!='') { echo 'Update'; } ?></textarea></td>

          <!-- <td><?php if($kelurahan->aktif==1) { echo 'Aktif'; }else{ echo 'Non Aktif'; } ?></td> -->
          <td>
            <div class="btn-group">
              
            <a href="<?php echo base_url('admin/kelurahan/edit/'.$kelurahan->id_kelurahan) ?>" 
              class="btn btn-warning btn-xs"><i class="fa fa-edit"></i>  Edit</a>

              <a href="<?php echo base_url('admin/kelurahan/listrw/'.$kelurahan->id_kelurahan) ?>" 
                class="btn btn-info btn-xs"><i class="fa fa-edit"></i>  Data RW</a>

                <?php // include('delete.php'); ?>
            </div>

              </td>
            </tr>

            <?php $i++; } ?>

          </tbody>
        </table>