<?php 
   require_once('../auth.php');
   require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
   require_once('../config.php'); 
   include_once "../erp_reports/all_activity/function.php";
   ?>
<?php //Queries
   // inset Query
     if((isset($_POST['zonesbmt']))){
       $prps = $_POST['prps'];
       $zname = mysqli_real_escape_string($con, $_POST['zname']);
       $created_by = $_SESSION['ERP_SESS_ID'];// Created by
       $created_on = date('Y-m-d H:i:s');// Created On
   
       $dupcheck = mysqli_query($con, "SELECT * FROM module_zone WHERE zone_name LIKE '%".$_POST['zname']."%'");
       if ((mysqli_num_rows($dupcheck)) > 0) {
         $existmsg = "Zone_Already_Exits.";
         echo"<script>";
         echo"document.location='add_zone.php?existmsg=".$existmsg."'";
         echo"</script>";
         exit;
       }else {
         $resulti = mysqli_query($con, "INSERT INTO module_zone(zone_name,purpose,created_on,created_by,status) VALUES('$zname','$prps',NOW(),'$created_by','1')");
            if($resulti){
              $last_insert_id = mysqli_insert_id($con);
              $dtls_update_query = mysqli_query($con, "INSERT INTO module_zone_records(zone_id,updated_by,updated_on,status) VALUES('$last_insert_id','$created_by',NOW(),'1')");
              $module = "Master Data";
              $sub_module = "Module Approval";
              $sub_sub_module = "Zone Creation";
              $sub_sub_sub_module = "";
              $sts_dtls = "Added";
              $ipaddress = $_SERVER['REMOTE_ADDR'];
              $reqbyid = $_SESSION['ERP_SESS_ID'];
              $module_dtls = "master_module_approval/add_zone.php?id=" . $last_insert_id;
              storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
            }
         $existmsg = "Zone_Added_Successfully";
         echo"<script>";
         echo"document.location='zone_creation.php?existmsg=".$existmsg."'";
         echo"</script>";
       }
     } 
   
   // Get-Id
     if(isset($_GET['id'])){
       $id = $_GET['id'];
       $get_data = mysqli_query($con,"SELECT * FROM module_zone WHERE `id` = '$id'");
       $fetch = mysqli_fetch_object($get_data);
     }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Add Zone: Suryam Group</title>
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- script and css for search select box -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- alert -->  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
      <!-- JS Validation-->  
      <script>
         function lettersOnly() {
           var charCode = event.keyCode;
           if (charCode > 42 && (charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122)) {
             return false;
           }
           return true;
         }
      </script>
      <!-- JQuery Validation-->
      <script>
         $(document).ready(function () {
           //Input field validaton 
           $("#create").click(function(){ 
             var zname = $("#zname").val();
             var prps = $("#prps").val();
             if(zname ==''){
               $("#znmsg").html("* Zone name can not be Blank");
               $("#errorzn").show().delay(6000).fadeOut();
               $('#zname').css("border","1px solid #ec1313");
               $('#zname').focus();
               return false;
             }else if(prps ==''){
               $("#prpsmsg").html("* Purpose can not be Blank");
               $("#errorprps").show().delay(6000).fadeOut();
               $('#prps').css("border","1px solid #ec1313");
               $('#prps').focus();
               return false;
             }else {
               return true;
             }
           });
         });
      </script>
      <!-- Datepicker -->
      <script>
         $(function() {
           $('#datepicker1, #datepicker2').datetimepicker({
             format:'YYYY-MM-DD',
           });
         });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');  // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3 fw-bolder" style="color:#900c09;">CREATE ZONE</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                     <button onClick='javascript:location.href="zone_creation.php"' class="btn btn-warning mr-2">Back To List</button>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <center>
                        <span>
                           <?php if (isset($_GET['existmsg'])){ ?>
                           <script>
                              swal.fire({
                                title: "Already Exist...!",
                                text: "You clicked the button!",
                                icon: "error"
                              });
                           </script>
                           <?php } ?>
                        </span>
                     </center>
                     <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                     
                           <div class="form-row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="zname">ZONE NAME:</label>
                                    <input type="text" name="zname" id="zname" class= "form-control zname" autocomplete="off" onfocusout="checkName(this)" onkeypress="return lettersOnly(event)">
                                    <div class="col-md-12" id="errorzn" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 11px;" id="znmsg"></strong>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="prps">PURPOSE :</label>
                                    <input type="text" name="prps" id="prps" class= "form-control prps" autocomplete="off" onfocusout="checkName(this)" onkeypress="return lettersOnly(event)">
                                    <div class="col-md-12" id="errorprps" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 11px;" id="prpsmsg"></strong>
                                    </div>
                                 </div>
                              </div>
                           </div>
                      
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <input type="submit" name="zonesbmt" id="create" value="CREATE" class="btn btn-success mr-2">
                           <a href="add_zone.php" type="submit" class="btn btn-info">REFRESH <span class = "fa fa-refresh"><span></a>
                        </div>
                     </form>
                  </div>
               </div>
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
      <script src="../js/metisMenu.min.js"></script>
      <script src="../js/startmin.js"></script>
   </body>
</html>