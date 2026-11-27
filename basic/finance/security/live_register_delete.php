<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <Register FD>
   # Page Name: live_register.php <self page name>
   # About Page: This page For Register FD.
           
   # Creation By: Reemarani Prusty <who created the page>
   # Creation Date: 2021-10-25 <page creation date>
   
   # Linked Page(s): live_register.php,fd_regstorgsi.php,fd_closedrg.php,registerfd_dateup.php,vwregstfd.php,view_regv.php,registerfd_date.php <pages name that link with this page>
   # Database Tables: fin_fddtls,fin_fdregister_status.
   #Link Master tables:mst_emp.
    <tables name that link with this page>
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Register FD : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <!-- Data tables-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script type="text/javascript">
         $(document).ready(function(){
           $("#slctorg").change(function(){
             var organsr =$(this).val();
             if(organsr !=''){
               $.ajax({
                 url:"<?php echo SITE_URL; ?>/basic/finance/security/fd_regstorgsl.php",        
                 data:{organisation:organsr},         
                 type:'POST',         
                  success:function(data) {         
                    $("#shwbt").html(data);
                  }
               })
             }
           })
         
         })
      </script> 
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;" >
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3">Register FD</h4>
                  </div>
                  <!-- /.col-lg-12 -->
               </div>
               <span> 
               <?php if(isset($_GET['msg'])) {
                  $msg = $_GET['msg'];
                  echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
                  } ?>
               </span>
               <div class="row"><!------D----->
                  <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"><!------D----->
                     <div class="form-group">
                        <label for="slctorg">Oraganisation:</label>
                        <select name="slctorg" id="slctorg" class="form-control">
                           <option value="">-- Select --</option>
                           <?php 
                              $slctqry =mysqli_query($con, "SELECT x.*,y.`organisation` FROM `fin_fddtls` x, `prj_organisation` y WHERE x.`orgnist`=y.`id` AND  (x.`status`='2' or x.`status`='5' or x.`status`='10') Group By x.`orgnist`");
                              while ($fetchorg= mysqli_fetch_object($slctqry)) {
                               echo '<option value="'.$fetchorg->orgnist.'">'.$fetchorg->organisation.'</option>';
                              }
                               ?>
                        </select>
                     </div>
                  </div>
               </div>
               <!-- /.row -->
               <div class="row" id="shwbt">   
               </div>
               <!-- /.row -->
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
   </body>
</html>