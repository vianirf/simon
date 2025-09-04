    <?php $head_site = $this->konfigurasi_model->listing(); ?>
    </div>
    </div>
  </div>

    </div>
            <!-- /.row-->
          </div>
        </div>
      </main>
      <aside class="aside-menu">
        <ul class="nav nav-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#timeline" role="tab">
              <i class="icon-list"></i>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#messages" role="tab">
              <i class="icon-speech"></i>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#settings" role="tab">
              <i class="icon-settings"></i>
            </a>
          </li>
        </ul>
              </aside>
    </div>
    <footer class="app-footer">
      <div>
        <a href="<?php echo $head_site['website'] ?>"><?php echo $head_site['namaweb'] ?></a>
        <span> | <?php echo $head_site['tagline'] ?>.</span>
      </div>
      <div class="ml-auto">
        <span>Powered by</span>
        <a href="https://javawebmedia.com">Java Web Media</a>
      </div>
    </footer>
    <!-- CoreUI and necessary plugins-->
   
    <script src="<?php echo base_url() ?>assets/core-ui/node_modules/popper.js/dist/umd/popper.min.js"></script>
    <script src="<?php echo base_url() ?>assets/core-ui/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url() ?>assets/core-ui/node_modules/pace-progress/pace.min.js"></script>
    <script src="<?php echo base_url() ?>assets/core-ui/node_modules/perfect-scrollbar/dist/perfect-scrollbar.min.js"></script>



<!-- DataTables -->
<script src="<?php echo base_url() ?>assets/admin/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url() ?>assets/admin/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo base_url() ?>assets/core-ui/node_modules/@coreui/coreui/dist/js/coreui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/core-ui/src/js/main.js"></script>

<!-- Select2 -->
<script src="<?php echo base_url() ?>assets/admin/bower_components/select2/dist/js/select2.full.min.js"></script>
    <script>
  $(function () {
    $('.textarea').wysihtml5()
  })
</script>

<!-- page script -->
<script>
  $(function () {
     //Initialize Select2 Elements
    $('.select2').select2()

    $('#example1').DataTable({
      "lengthMenu": [[100, 250, 500, -1], [100, 250, 500, "All"]],
    })
    $('.semua').DataTable()
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
</script>


  </body>
</html>
