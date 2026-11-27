<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: HR
   # Page Name: hr_mobileentry.php
   # About Page: This page is used for mobile no details entry.
   
   # Creation By: Sradha Suman Behera
   # Creation Date: 2021-11-15 
   
   # Modification By: 
   # Modification Date: 
   
   # Linked Page(s): 
   # Database Tables: hr_mobile_entry,hr_mobile_entry_update
   -->
<?php
   if(isset($_POST['addmobnodetails'])) //--------------------------------------- Add query
   {
       //echo 'hi';
   $mob_no = $_POST['mob_no'];
      
   $srvc_provider = $_POST['srvc_provider'];
   $active_from = $_POST['active_from'];
   $plan = $_POST['plan'];
   $features = $_POST['features'];
   date_default_timezone_set('Asia/Kolkata');
   $created_on = date('Y-m-d H:i:s');
   $inactive_dt = '';
       $mobexst=mysqli_query($con,"SELECT id FROM hr_mobile_entry WHERE mob_no='$mob_no' AND status='1'");
       $mobexstrw=mysqli_num_rows($mobexst);
       if($mobexstrw>0){
         $msgext="Mobile Number Already Exist.";   
       }
       else{
   $query="INSERT INTO `hr_mobile_entry` (`mob_no`,`srvc_provider_id`, `active_from`, `plan`, `features`, `created_on`, `status`) 
   VALUES ('$mob_no','$srvc_provider', '$active_from', '$plan', '$features','$created_on', '1')";
   
   $sql = mysqli_query($con , $query);
       $last_id = mysqli_insert_id($con);
           
   if($sql) {
   $query2="INSERT INTO `hr_mobile_entry_update` (`mob_id`,`mob_no`,`psrvc_provider_id`, `pactive_from`, `pinactive_dt`, `plan`, `features`, `created_on`, `status`) 
   VALUES ('$last_id','$mob_no','$srvc_provider', '$active_from', '$inactive_dt','$plan', '$features','$created_on', '1')";
       $sql2 = mysqli_query($con , $query2);
       echo mysqli_error($con);
       if($sql2){
           $msg="Mobile Details Added Successfully."; 
       }
   }
       }
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if(isset($_GET['id'])) { echo "Update Deduction :"; } else { echo "Add Mobile No Details :" ;} ?> : Suryam Group</title>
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
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
      <!-- Script for DateTimepickers -->
      <script>
         $(function () {
          $('#datetimepicker1').datetimepicker({
            format:'YYYY-MM-DD',
          });
         });
      </script>
      <!-- End of Script for DateTimepickers -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         $(document).ready(function(){
         
         $("#cmob_no").keyup(function(){
         var mob_no = $("#mob_no").val();
         var cmob_no = $("#cmob_no").val();
         if (!mob_no.match(cmob_no)){
         
         $('#cmob_no').css("border","2px solid #ec1313");
         alert("Mobile No Not Matched.");
         $('#cmob_no').focus();
          return false;  
         }
         else {
             $('#cmob_no').css("border","1px solid #D3D3D3");
         return true;
         }
         });
         });
         
      </script>
      <script>
         // Form Validation
         $(document).ready(function(){
            
         $("#addmobnodetails").click(function(){
            
         var mob_no = $("#mob_no").val();
         var cmob_no = $("#cmob_no").val();
         var srvc_provider = $("#srvc_provider").val();
         var active_from = $("#active_from").val();
         var plan = $("#plan").val();
         var features = $("#features").val();
         var mobp = /^\d{10}$/;
         
         // Checking for Blank Fields.
         
         if (mob_no == ''){
         $('#mob_no').css("border","2px solid #ec1313");
         alert("Entry Mobile No");
         $('#mob_no').focus();
         return false;
         }
         
         else if(!mob_no.match(mobp)){
         
         $('#mob_no').css("border","2px solid #ec1313");
         alert("Enter Only 10 Digit Mobile No.");
         $('#mob_no').focus();
         return false;
         }
             
         else if(cmob_no ==''){
         $('#mob_no').css("border","1px solid #D3D3D3");
         $('#cmob_no').css("border","2px solid #ec1313");
         alert("Confirm Mobile No.");
         $('#cmob_no').focus();
         return false;
         }
         
          
         else if(srvc_provider ==''){
         $('#cmob_no,#mob_no').css("border","1px solid #D3D3D3");
         $('#srvc_provider').css("border","2px solid #ec1313");
         alert("Enter Service Provider Name.");
         $('#srvc_provider').focus();
         return false;
         }
         
         else if(active_from ==''){
         $('#mob_no, #srvc_provider').css("border","1px solid #D3D3D3");
         $('#active_from').css("border","2px solid #ec1313");
         alert("Enter Activation Date.");
         $('#active_from').focus();
         return false;
         }
         else if(plan ==''){
         $('#mob_no, #srvc_provider, #active_from').css("border","1px solid #D3D3D3");
         $('#plan').css("border","2px solid #ec1313");
         alert("Enter Plans.");
         $('#plan').focus();
         return false;
         }
         else if(features ==''){
         $('#mob_no, #srvc_provider, #active_from,#plan').css("border","1px solid #D3D3D3");
         $('#features').css("border","2px solid #ec1313");
         alert("Enter Features.");
         $('#features').focus();
         return false;
         }
         
         else {
            return true;
         }
         
         });
         });
         
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3"><?php if(isset($_GET['id'])) { echo "Update Deductions :"; } else { echo "Add Mobile Number Details :" ;} ?></h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right mb-2">
                       <button onClick='javascript:location.href="hr_contact_info.php"' class="btn btn-warning btn-xs">Back to List</button>
                  </div>
               </div>

           
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">    
                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; }
                     if(isset($msgext)) { echo "<i style=color:red;><b>".$msgext."</b></i>"; }?>
                  <form name="form" method="post" class="forms-sample">
                    
                     <div class="form-row">
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="deduction_type">Mobile Number</label>
                                 <input type="tell" class="form-control" name="mob_no" id="mob_no" pattern="^\d{10}$" value="" placeholder="Mobile Number" autocomplete='off'>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="deduction_type">Confirm Mobile Number</label>
                                 <input type="tell" class="form-control" name="" id="cmob_no" pattern="^\d{10}$" value="" placeholder="Confirm Mobile Number" autocomplete='off'>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="organisation">Service Provider</label>
                                 <select name="srvc_provider" id="srvc_provider" class="form-control">
                                    <?php
                                       /*if(isset($_GET['id'])) { // Only for Update Purpose
                                        $srvcprvid = $_GET['id'];
                                        $ftchsrvcprovup = mysqli_query($con,"SELECT x.subtype_id, y.subtypenm FROM `hr_mstr_deductions` x, `fin_grouping_subtype` y WHERE x.`id` = '$idp' AND x.subtype_id = y.id ");
                                        $getunitprj = mysqli_fetch_object($unitprj);
                                       
                                        echo '<option value="'. $getunitprj->subtype_id . '">' . $getunitprj->subtypenm .'</option>';
                                        }*/
                                       ?>
                                    <option value="">Select Service Provider Name</option>
                                    <?php 
                                       $ftchsp = "SELECT * from hr_mstr_srvcprov WHERE status= '1' ORDER BY `id` ASC  ";
                                       $ftchspres = mysqli_query($con,$ftchsp); 
                                       while ($ftchsprw = mysqli_fetch_array($ftchspres)) { 
                                       echo "<option value='" . $ftchsprw['id'] ."'>" . $ftchsprw['srvc_provider']."</option>";
                                       } ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="deduction_type">Active From</label>
                                 <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="active_from" id="active_from" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off" >
                                    <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="deduction_type">Plan</label>
                                 <input type="text" class="form-control" name="plan" id="plan" value="" placeholder="Plans" autocomplete='off'>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="deduction_type">Features</label>
                                 <textarea type="text" class="form-control" name="features" id="features" value="" placeholder="Features" autocomplete='off'></textarea>
                              </div>
                           </div>
                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                           <div class="form-group">
                              <input type="submit" name="addmobnodetails" id="addmobnodetails" value="ADD" class="btn btn-success mr-2">
                           </div>
                        </div>
                     </div>
                  </form>
                  </div>  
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
   </body>
</html>