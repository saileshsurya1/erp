<footer class="footer">
   <div class="container-fluid ">
      <div class="row">
         <div class="col-lg-12 col-md-12">
            <p style="margin-top: 15px; text-align: center;"><b>&copy;<?php echo date('Y');?> All2 Rights Reserved | Developed By <a style="text-decoration:none;" href="http://localhost/erp" target="_blank">Suryam Group</a></b></p>
         </div>
      </div>
   </div>
</footer>
<!---------Datepickers---------------->
<script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
<script src="<?php echo SITE_URL;?>/basic/js/lightbox.js"></script>
<!-- Metis Menu Plugin JavaScript -->

<!--------------page loader------------------------------->
<script type="text/javascript">
   // For Demo Purpose Only
   var pageLoad;
   function pageLoadFunction() {
     pageLoad = setTimeout(showPage, 200);
   }
    function showPage() {
        var preloader = document.getElementById("preloader-background");
        var pageContent = document.getElementById("pageContent");
    
        if (preloader) {
            preloader.style.display = "none";
        }
    
        if (pageContent) {
            pageContent.style.display = "block";
        }
    }
</script>
<!--------------End page loader------------------------------->

<!--------------select form------05/04/2023--->
 <script type="text/javascript">
   $(function(){    
    $('.select2').select2();
      });
</script>
<!-------------End select form-----05/04/2023------->

       </div>
        <!-- /#wrapper -->
   <!--------------Script for Date timepicker-------------------------------
        <script src="<?php //echo SITE_URL;?>/basic/js/moment-with-locales.min.js"></script>
        <script src="<?php //echo SITE_URL;?>/basic/js/bootstrap-datetimepicker.min.js"></script>-->
        <script src="<?php echo SITE_URL;?>/basic/js/main.js"></script>
   <!-------------End Script for Date timepicker------------------------------->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="<?php echo SITE_URL;?>/basic/js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="<?php echo SITE_URL;?>/basic/js/startmin.js"></script>
        <!--images zoom and rotate -->
        <script src="<?php echo SITE_URL;?>/basic/js/ezoom.js"></script>

        <!-- DataTables JavaScript -->
        <script src="<?php echo SITE_URL;?>/basic/js/dataTables/jquery.dataTables.min.js"></script>
        <script src="<?php echo SITE_URL;?>/basic/js/dataTables/dataTables.bootstrap.min.js"></script>
        <!-- <script src="<?php //echo SITE_URL;?>/basic/js/dataTables/custom-pagination.js"></script> 
       <script src="<?php //echo SITE_URL;?>/basic/js/dataTables/custom-pagination_umesh.js"></script>-->
    </body>
</html>

<!--<script>
    var allowApprovalPopup = <?php //echo (strtotime($c_date) > $time) ? 'true' : 'false'; ?>;
    // alert(allowApprovalPopup);
    
    document.addEventListener("DOMContentLoaded", function () {
    
        var navPills = document.querySelector('.nav.nav-pills');
    
        if(navPills && allowApprovalPopup){
    
            var elements = navPills.querySelectorAll('[role="button"], [data-toggle="tab"]');
    
            if(elements.length > 0){
    
                var $dialog  = $('#cngpendaprvlpswmodal').find(".modal-dialog"),
                offset       = ($(window).height() - $dialog.height()) / 4,
                topMargin    = parseInt($dialog.css('marginBottom'), 10);
    
                if(offset < topMargin) offset = topMargin;
    
                $dialog.css("top", offset);
    
                $('#cngpendaprvlpswmodal').modal({
                    show: true,
                    backdrop: 'static',
                    keyboard: false
                });
    
                $(".navbar").css('z-index','9999');
    
            }
    
        }
    
    });
</script>-->
<!-- new script Sreedhar-->


