<?php //session_start();//require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Employee Service: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!----Deenabandhu----->
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
       <!----End Deenabandhu----->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function(){ 
          		startclock ();
         });
      </script>
      <script type="text/javascript">
         $(function () {
             $("#emp_type").change(function () {
         var emptype = document.getElementById("emp_type").value; 
         //alert(emptype);
         
         if (emptype == 'new'){
           window.location.replace("mngempsrvc_new.php");
         }
         else if (emptype == 'old'){
         //alert("dog");
          	window.location.replace("mngempsrvc_old.php");	
         }
         else if (emptype == 'resigned_old'){
         //alert("dog");
          	window.location.replace("mngempsrvc_resigned_old.php");	
         }
         else if (emptype == 'resigned_new'){
         //alert("dog");
          	window.location.replace("mngempsrvc_resigned_new.php");	
         }
             });
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12">
                  <h4 class="alert-success p-3 fw-bolder">Manage Employee Service Register</h4>
              </div>
            </div>

            <div class="row">
               <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>  
               <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <label>Choose Employee Type</label>
                  <select name="emp_type" id="emp_type" class="form-control">
                     <option value="">--Select Employee Type--</option>
                     <?php 
                        //$hrID = array("312","218");
                        //if(in_array($_SESSION['ERP_SESS_ID'], $hrID))
                        //{?>
                     <option value="old">Old</option>
                     <option value="new">New</option>
                     <option value="resigned_old">Resigned(Old)</option>
                     <option value="resigned_new">Resigned(New)</option>
                     <?php 
                        //}?> 
                  </select>
               </div>
               <div class="row"></div>
            </div>
         </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
   </body>
</html>