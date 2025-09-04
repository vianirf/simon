<?php

	header("Content-type : application/octet-stream");
	header("Content-Disposition: attachment; filename=$title.xls");
	header("Pragma : no-cache");
	header("Expires : 0"); 
?>

<table border="1" width="100%">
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