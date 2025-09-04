<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title><?php echo $title ?></title>
	<link rel="stylesheet" type="text/css" href="<?php echo base_url()?>assets/css/css-print.css"></link>
</head>

<body onload="print()">
	<page size="A4" layout="landscape">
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
			<h1> <?php echo $title ?> </h1>

			<table width="100%" border="0" cellspacing="0" cellpadding="0" class="printer">
				<thead>
					<tr>
						<th> No. </th>
						<th> Nama Siswa </th>
						<th> Tahun ajaran </th>
						<th> Kode siswa </th>
						<th> Jenis kelamin </th>
						<th> Status siswa </th>
						<th> Jenis identitas </th>
						<th> NIK </th>
						<th> TTL </th>
						<th> Agama </th>
						<th> Ayah </th>
						<th> Ibu </th>
						<th> Telepon </th>
						<th> Alamat </th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$i=1;
						foreach($siswa as $siswa)
						{
					?>
							<tr>
								<td> <?php echo $i ?> </td>
								<td> <?php echo $siswa->nama ?> </td>
								<td> <?php echo $siswa->tahun_ajaran ?> </td>
								<td> <?php echo $siswa->kode_siswa ?> </td>
								<td> <?php echo $siswa->jenis_kelamin ?> </td>
								<td> <?php echo $siswa->status_siswa ?> </td>
								<td> <?php echo $siswa->jenis_identitas ?> </td>
								<td> <?php echo $siswa->nik ?> </td>
								<td> <?php echo $siswa->tempat_lahir .", ". date('d-m-Y',strtotime($siswa->tanggal_lahir)) ?> </td>
								<td> <?php echo $siswa->agama ?> </td>
								<td> <?php echo $siswa->ayah ?> </td>
								<td> <?php echo $siswa->ibu ?> </td>
								<td> <?php echo $siswa->telepon ?> </td>
								<td> <?php echo $siswa->alamat ?> </td>
							</tr>
					<?php	
						$i++;	
						}
					?>
				</tbody>
			</table>
		</div>
	</page>
</body>
</html>