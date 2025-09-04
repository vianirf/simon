<!-- title row -->
  <div class="row">

    <div class="col-md-12">
      <h2 class="page-header text-uppercase" style="margin-bottom: 20px">
        <small class="text-right">No Pend : 2/10/2014</small>
      </h2>
 <div class="clearfix"></div>
      <table class="table table-bordered table-striped text-uppercase">
        <tbody>
          <tr>
            <td width="30%">NOMOR IDENTITAS</td>
            <td>: <?php echo $member->nomor_identitas; ?></td>
          </tr>
          <tr>
            <td width="30%">NAMA LENGKAP</td>
            <td>: <?php echo $member->nama; ?></td>
          </tr>
          <tr>
            <td>TEMPAT, TANGGAL LAHIR</td>
            <td>: <?php if($member->tempat_lahir != "") { echo $member->tempat_lahir . ', '; } ?><?php if($member->tanggal_lahir != "") { echo date('d M Y', strtotime($member->tanggal_lahir)); } ?></td>
          </tr>
          <tr>
            <td>JENIS KELAMIN</td>
            <td>: <?php echo $member->jenis_kelamin; ?></td>
          </tr>
          <tr>
            <td>AGAMA</td>
            <td>: <?php echo $member->nama_agama; ?></td>
          </tr>
          <tr>
            <td>NOMOR TELEPON/ HP/ FAX</td>
            <td>: <?php echo $member->telepon; ?><?php if($member->hp != "") { echo " / " . $member->hp; } ?><?php if($member->fax != "") { echo " / " . $member->fax; } ?></td>
          </tr>
          <tr>
            <td>ALAMAT</td>
            <td>: <?php echo $member->alamat; ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="col-md-12 table-responsive">
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i> Berikut ini adalah summary informasi data keluarga.
      </div><div class="clearfix"></div>
      <table class="table table-bordered table-striped text-uppercase">
        <thead>
          <tr>
            <th width="5%">NO</th>
            <th>NAMA</th>
            <th>HUB. KELUARGA</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; foreach($keluarga as $keluarga) { ?>
          <tr>
            <td><?php echo $no; ?></td>
            <td><?php echo $keluarga['nama_keluarga']; ?></td>
            <td><?php echo $keluarga['nama_hubkel']; ?></td>
          </tr>
          <?php $no++; } ?>
        </tbody>
      </table>
    </div>
    <!-- /.col -->

  <div class="col-md-12 table-responsive">
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i> Berikut ini adalah summary informasi riwayat pendidikan.
      </div><div class="clearfix"></div>
      <table class="table table-bordered table-striped text-uppercase">
        <thead>
          <tr>
            <th width="5%">NO</th>
            <th>NAMA INSTITUSI</th>
            <th>JENJANG</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; foreach($pendidikan as $pendidikan) { ?>
          <tr>
            <td><?php echo $no; ?></td>
            <td>
              <?php echo $pendidikan['nama_institusi']; ?><br>
              <small>
                Fakultas: <?php echo $pendidikan['fakultas'] ?><br>
                Jurusan: <?php echo $pendidikan['jurusan'] ?>
              </small>
            </td>
            <td><?php echo $pendidikan['jenjang']; ?></td>
          </tr>
          <?php $no++; } ?>
        </tbody>
      </table>
    </div>

    <div class="col-md-12 table-responsive">
      <div class="alert alert-info">
        <i class="fa fa-info-circle"></i> Berikut ini adalah summary informasi riwayat pekerjaan.
      </div><div class="clearfix"></div>
      <table class="table table-bordered table-striped text-uppercase">
        <thead>
          <tr>
            <th width="5%">NO</th>
            <th>UNIT KERJA</th>
            <th>JABATAN</th>
            <th>PENGHARGAAN</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; foreach($pekerjaan as $pekerjaan) { ?>
          <tr>
            <td><?php echo $no; ?></td>
            <td>
              <?php echo $pekerjaan['unit_kerja']; ?><br>
              <small>
                Pegawai: <?php echo $pekerjaan['jenis_pegawai'] ?><br>
                Status: <?php echo $pekerjaan['status_pegawai'] ?>
              </small>
            </td>
            <td><?php echo $pekerjaan['pekerjaan']; ?></td>
            <td><?php echo $pekerjaan['penghargaan']; ?></td>
          </tr>
          <?php $no++; } ?>
        </tbody>
      </table>
    </div>
    <!-- /.col -->
  </div>
