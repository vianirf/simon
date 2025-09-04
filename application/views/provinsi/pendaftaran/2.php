<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title><?php echo $title ?></title>
<link href="<?php echo base_url() ?>assets/css/css-print.css" rel="stylesheet">
</head>

<body>
<page size="A4" layout="portrait">
<div class="cetak">
<table width="100%" border="0" cellspacing="0" cellpadding="0" class="header">
  <tr>
    <td width="100"><img src="<?php echo base_url('assets/filemanager/userfiles/image/'.$site->icon) ?>" width="100"></td>
    <td width="88%">
    <h2><?php echo $site->namaweb ?></h2>
    <?php echo $site->tagline ?>
    <br>Telepon: <?php echo $site->telepon ?>. HP: <?php echo $site->hp ?>
    <br>Email: <?php echo $site->email ?>
    <br>Website: <?php echo str_replace('http://','www.',$site->website) ?>
    </td>
  </tr>
</table>
<h1>TANDA TERIMA PEMBAYARAN<br>
KURSUS: <?php echo $transaksi->nama_barang ?>
</h1>

<table width="100%" border="0" cellspacing="0" cellpadding="0" class="printer">
  <tr>
    <th>Nama Siswa</th>
    <th>: <?php echo $siswa->nama ?></th>
    <th>Email</th>
    <th>: <?php echo $siswa->email ?></th>
  </tr>
  <tr>
    <th width="16%">Kategori Transaksi</th>
    <th width="33%">: <?php echo $transaksi->nama_barang ?></th>
    <th width="15%">Diskon</th>
    <th width="36%">: <?php echo $transaksi->diskon ?>%</th>
    </tr>
  <tr>
    <th>Biaya Transaksi</th>
    <th>: Rp. <?php echo number_format($transaksi->biaya,'0',',','.') ?></th>
    <th>Tanggal daftar</th>
    <th>: <?php echo $transaksi->tanggal_daftar ?></th>
    </tr>
  <tr>
    <th>Status</th>
    <th>: <?php echo $transaksi->status_transaksi ?></th>
    <th>Tanggal update</th>
    <th>: <?php echo $transaksi->tanggal ?></th>
    </tr>
      </table>

<table width="100%" border="0" cellspacing="0" cellpadding="0" class="printer">
  <tr class="success">
    <th width="3%">#</th>
    <th width="29%">Tanggal</th>
    <th width="16%">Cara Bayar</th>
    <th width="30%">Status Pembayaran</th>
    <th width="22%">Jumlah</th>
  </tr>
  <?php
  $awal =1;
  foreach($bayar as $bayar) {
  ?>
  <tr>
    <td><?php echo $awal ?>.</td>
    <td><?php echo date('d M Y',strtotime($bayar->tanggal_bayar)) ?></td>
    <td><?php echo $bayar->cara_bayar ?></td>
    <td><?php echo $bayar->status_pemasukan ?></td>
    <td>Rp. <?php echo number_format($bayar->jumlah,'0',',','.'); ?></td>
  </tr>
  <?php $awal++; } ?>
  <tr class="info">
    <th colspan="4">Total</th>
    <th>Rp. <?php echo number_format($total->total,'0',',','.'); ?></th>
    </tr>
  <tr class="info">
    <th colspan="4">Kekurangan</th>
    <th>Rp. <?php 
  $kurang = $transaksi->biaya-$total->total;
  echo number_format($kurang,'0',',','.'); ?></th>
    </tr>
  <tr class="info">
    <th colspan="4">Status Pembayaran</th>
    <th><?php if($kurang < 1) { echo "LUNAS"; }else{ echo "BELUM LUNAS"; } ?></th>
    </tr>
</table>

<!-- title row -->
  <div class="row">
    <div class="col-xs-12">
      <h2 class="page-header text-uppercase" style="margin-bottom: 20px">
        <small class="pull-right">No Pend : 2/10/2014</small>
      </h2>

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

    <div class="col-xs-12 table-responsive">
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

  <div class="col-xs-12 table-responsive">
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

    <div class="col-xs-12 table-responsive">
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
<!-- title row -->
  <div class="row">
    <div class="col-xs-12">
      <h2 class="page-header text-uppercase" style="margin-bottom: 20px">
        <small class="pull-right">No Pend : 2/10/2014</small>
      </h2>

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

    <div class="col-xs-12 table-responsive">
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

  <div class="col-xs-12 table-responsive">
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

    <div class="col-xs-12 table-responsive">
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

<p style="text-align: right;">
Depok, <?php echo date('d F Y') ?><br><br><br><br><br><br>
</p>

<p style="text-align: right;">
_______________________<br>
<?php echo $site->namaweb ?></p>

<div class="bawah"><?php echo $site->namaweb ?> | <?php echo date('Y-m-d H:i:s') ?><br>
<?php echo nl2br($site->alamat) ?>
</div>
</div>
</page>
</body>
</html>