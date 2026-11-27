<?php //require_once('auth.php'); ?>

<!-- Footer Portion -->

<!--<footer class="footer" style="height: 40px; left: 0; bottom: 0; width: 100%; text-align: center;">

   <div class="container-fluid clearfix">

      <center><p style="margin-top: 15px;"><b>&copy;<?php echo date('Y');?> All Rights Reserved | Developed By <a style="text-decoration:none;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></b></p></center>

   </div>

   </footer>-->

<footer class="footer">

   <div class="container-fluid ">

      <div class="row">

         <div class="col-lg-12 col-md-12">

            <p style="margin-top: 15px; text-align: center;"><b>&copy;<?php echo date('Y');?> All Rights Reserved | Developed By <a style="text-decoration:none;" href="http://localhost/erp" target="_blank">Suryam Group</a></b></p>

         </div>

      </div>

   </div>

</footer>

<!---------Datepickers---------------->



<script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>

<!-- Metis Menu Plugin JavaScript -->



<!--------------page loader------------------------------->

<script type="text/javascript">

   // For Demo Purpose Only

   var pageLoad;

   function pageLoadFunction() {

     pageLoad = setTimeout(showPage, 2000);

   }

   function showPage() {

     document.getElementById("preloader-background").style.display = "none";

     document.getElementById("pageContent").style.display = "block";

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

   <!--------------Script for Date timepicker------------------------------->

        <script src="<?php echo SITE_URL;?>/basic/js/moment-with-locales.min.js"></script>

        <!--<script src="<?php echo SITE_URL;?>/basic/js/bootstrap-datetimepicker.min.js"></script>-->

        <script src="<?php echo SITE_URL;?>/basic/js/main.js"></script>

   <!-------------End Script for Date timepicker------------------------------->



        <!-- Metis Menu Plugin JavaScript -->

        <script src="<?php echo SITE_URL;?>/basic/js/metisMenu.min.js"></script>

        <script src="<?php echo SITE_URL;?>/basic/js/dataTables.js"></script>

        <!-- Custom Theme JavaScript -->

        <script src="<?php echo SITE_URL;?>/basic/js/startmin.js"></script>

        <!--images zoom and rotate -->

        <script src="<?php echo SITE_URL;?>/basic/js/ezoom.js"></script>

        <!-- <script src="<?php echo SITE_URL;?>/basic/js/wow.min.js"></script> -->



        <!-- DataTables JavaScript -->
         <script src="<?php echo SITE_URL;?>/basic/js/dataTables/custom_paginations_new.js"></script><!----by sreedhar new script for table sorting and listing and pagination-->

        <!--<script src="<?php echo SITE_URL;?>/basic/js/dataTables/custom-pagination.js"></script>-->

        <script src="<?php echo SITE_URL;?>/basic/js/dataTables/jquery.dataTables.min.js"></script>

        <script src="<?php echo SITE_URL;?>/basic/js/dataTables/dataTables.bootstrap.min.js"></script>

        

    </body>

</html>

     

