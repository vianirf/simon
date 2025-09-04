 
<div class="box-body table-responsive no-padding">
  <table class="table table-responsive-sm table-hover table-outline mb-0">
    <thead class="thead-light">
      <tr>
        <th>nama fasilitas</th>
        <th class="text-center">Alamat</th>
      </tr>
    </thead>
    <tbody>
     <?php $i=1; foreach($fasilitas as $fasilitas) { ?>
      <tr>

        <td>
          <div><?php echo $fasilitas->nama_fasilitas ?></div>
        </td>
        <td class="text-center">
         <?php echo $fasilitas->alamat ?>
       </td>
     </tr>
     <?php $i++; } ?>
   </tbody>
 </table>
</div>
