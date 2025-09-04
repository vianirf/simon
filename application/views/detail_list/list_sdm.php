 
<div class="box-body table-responsive no-padding">
  <table class="table table-responsive-sm table-hover table-outline mb-0">
    <thead class="thead-light">
      <tr>
        <th class="text-center">Nama</th>
        <th class="text-center">Jenis SDM</th>
        <th class="text-center">Tempat SDM</th>
        <th class="text-center">RT</th>
        <th class="text-center">Kontak</th>
      </tr>
    </thead>
    <tbody>
     <?php $i=1; foreach($sdm as $sdm) { ?>
      <tr>

        <td class="text-center">
          <div><?php echo $sdm->nama ?></div>
        </td>
        <td class="text-center">
         <?php echo $sdm->jenis_sdm ?>
       </td> 

        <td class="text-center">
         <?php echo $sdm->nama_fasilitas ?>
       </td>

        <td class="text-center">
         RT <?php echo $sdm->RT ?>
       </td>

       <td class="text-center">
         <?php echo $sdm->kontak ?>
       </td>
     </tr>
     <?php $i++; } ?>
   </tbody>
 </table>
</div>
