<?php include('form.php') ?>


<div style="width:100%;">
    <canvas id="canvas"></canvas>
</div>
<br>
<br>


<script>
    var MONTHS = [
    <?php foreach ($kecamatan as $kecamatan) { 
        echo $kecamatan->bulan;     
    } ?>];
    
    var config = {
        type: 'line',
        data: {
            labels: [<?php foreach ($kecamatan_satu as $kecamatan_satu) { ?> 
                "<?php echo strtoupper($this->website->romawi($kecamatan_satu->bulan)) ?>",  
                <?php  } ?>],
                datasets: [{
                    label: "Statistik IKS Pasar Rebo",
                    backgroundColor: window.chartColors.red,
                    borderColor: window.chartColors.red,
                    data: [
                    <?php foreach ($kecamatan_dua as $kecamatan_dua) { ?>
                        <?php echo $kecamatan_dua->iks_kecamatan ?>,
                    <?php } ?>

                    ],
                    fill: false,
                }, ]
            },
            options: {
                responsive: true,
                title:{
                    display:true,
                    text:'Statistik Nilai IKS'
                },
                tooltips: {
                    mode: 'index',
                    intersect: false,
                },
               
                scales: {
                    xAxes: [{
                        display: true,
                        scaleLabel: {
                            display: true,
                            labelString: 'Bulan'
                        }
                    }],
                    yAxes: [{
                        display: true,
                        scaleLabel: {
                            display: true,
                            labelString: 'IKS'
                        }
                    }]
                }
            }
        };

        window.onload = function() {
            var ctx = document.getElementById("canvas").getContext("2d");
            window.myLine = new Chart(ctx, config);
        };



        var colorNames = Object.keys(window.chartColors);
       

  

    </script>


    <script>
        $("#id_rw").chained("#id_kelurahan");
    </script>

    <script src="<?php echo base_url('assets/js/jquery.chained.js') ?>"></script>



<div class="box-body table-responsive no-padding">
  <table class="table table-responsive-sm table-hover table-outline mb-0">
    <thead class="thead-light">
      <tr>
        <th class="text-center">Bulan</th>
        <th class="text-center">Nilai IKS</th>
      </tr>
    </thead>
    <tbody>
     <?php $i=1; foreach($tabel_grafik as $tabel_grafik) { ?>
      <tr>

        <td class="text-center">
          <div><?php $tgl=$tabel_grafik->tahun.'-'.$tabel_grafik->bulan.'-01';echo strtoupper($this->website->romawi($tabel_grafik->bulan)) ?></div>
        </td>
        <td class="text-center">
         <?php echo $tabel_grafik->iks_kecamatan ?>
       </td>
     </tr>
     <?php $i++; } ?>
   </tbody>
 </table>
</div>

