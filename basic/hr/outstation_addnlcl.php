<?php require_once('../auth.php'); ?>
<!--  <?php //require_once('../check.php'); ?> -->
<?php require_once('../config.php'); ?>
<?php 
   if(isset($_POST['outdutycl'])) { 
   if(isset($_GET['ftchid'])){
    $ftchid = $_GET['ftchid'];
   }
   //$randno = rand(10000,99999);
   $addnl_cl = $_POST['addnl_cl'];
   $sql_dta = mysqli_query($con,"UPDATE hr_outstation_duty SET additional_cl ='$addnl_cl' WHERE id='$ftchid'");
   
   if($addnl_cl == 'Yes') { 
   $is_apprv = 0;
   $tl_apprv_cl = 'Pending';
   $hr_apprv_cl = 'Pending';
   //$cl_apprv_stus = 'Pending';
   $tl_apprv_date = '';
   $cl_hr_apprv_date = '';
   $unique_id = $_POST['unique_id'];
   $lv_date1 = count($_POST['cl_date']);
   $created_on = date('Y-m-d H:i:s');
   
       for($i=0; $i<$lv_date1 ; $i++)
   
       {
   
           $lv_date = mysqli_real_escape_string($con, $_POST['cl_date'][$i]);
   
           $lv_type = mysqli_real_escape_string($con,$_POST['leave_type'][$i]);
   
          $ins = mysqli_query($con, "INSERT INTO hr_outstation_duty_addnl_cl(row_id,unique_id,leave_date,leave_type,created_on,status,is_apprv,tl_apprv_cl,hr_apprv_cl,cl_tl_apprv_date,cl_hr_apprv_date,tl_apprv_person,hr_apprv_person) VALUES ('$ftchid','$unique_id','$lv_date','$lv_type','$created_on','1','$is_apprv','$tl_apprv_cl','$hr_apprv_cl','$tl_apprv_date','$cl_hr_apprv_date','','')");
            //$msgerr = mysqli_error($con);
       }
    //if($ins){
    //$sql_update = mysqli_query($con,"UPDATE hr_outstation_duty SET tl_apprv_cl ='Pending',hr_apprv_cl = 'Pending',cl_apprv_status = 'Pending' WHERE id='$ftchid'");
     
   echo "<script>window.location.href = 'mngoutstation.php';</script>";
   //$msg="CL Applied Successfully";    //}
   }
   ?>
<?php }
   if(isset($_POST['upoutdutycl'])) {
    
   $deleteqry2 =mysqli_query($con , "DELETE from `hr_outstation_duty_addnl_cl` where `unique_id`='$_POST[unique_id]' AND `is_apprv`='0'");
   
   if(isset($_GET['id'])){
    $editid = $_GET['id'];
   }
   $addnl_cl = $_POST['addnl_cl'];
   $sql_dta1 = mysqli_query($con,"UPDATE hr_outstation_duty SET additional_cl ='$addnl_cl' WHERE id='$editid'");
   
   if($sql_dta1) { 
   $is_apprv = 0;
   $tl_apprv_cl = 'Pending';
   $hr_apprv_cl = 'Pending';
   $tl_apprv_date = '';
   $cl_hr_apprv_date = '';
   $unique_id = $_POST['unique_id'];
   $lv_date2 = count($_POST['cl_date']);
   $created_on = $_POST['creation_dt'];
   
       for($j=0; $j<$lv_date2 ; $j++)
   
       {
   
           $u_lv_date = mysqli_real_escape_string($con, $_POST['cl_date'][$j]);
   
           $u_lv_type = mysqli_real_escape_string($con,$_POST['leave_type'][$j]);
   
          $ins = mysqli_query($con, "INSERT INTO hr_outstation_duty_addnl_cl(row_id,unique_id,leave_date,leave_type,created_on,status,is_apprv,tl_apprv_cl,hr_apprv_cl,cl_tl_apprv_date,cl_hr_apprv_date,tl_apprv_person,hr_apprv_person) VALUES ('$editid','$unique_id','$u_lv_date','$u_lv_type','$created_on','1','$is_apprv','$tl_apprv_cl','$hr_apprv_cl','$tl_apprv_date','$cl_hr_apprv_date','','')");
   
       }
    //if($ins){
    //$sql_update = mysqli_query($con,"UPDATE hr_outstation_duty SET tl_apprv_cl ='Pending',hr_apprv_cl = 'Pending',cl_apprv_status = 'Pending' WHERE id='$ftchid'");
     
    
    //}
   }
   $msg="CL Updated Successfully";  
     
   }
   
   if(isset($_POST['upoutdutychr'])) {
    
   $deleteqry2 =mysqli_query($con , "DELETE from `hr_outstation_duty_addnl_cl` where `unique_id`='$_POST[unique_id]' AND `is_apprv`='1'");
   
   if(isset($_GET['hrid'])){
    $hrid = $_GET['hrid'];
   }
   $addnl_cl = $_POST['addnl_cl'];
   $sql_dta1 = mysqli_query($con,"UPDATE hr_outstation_duty SET additional_cl ='$addnl_cl' WHERE id='$hrid'");
   
   if($sql_dta1) { 
   $is_apprv = 1;
   $tl_apprv_cl = 'TL Approved';
   $hr_apprv_cl = 'Pending';
   $tl_apprv_date = $_POST['cl_tl_apprv_date'];
   $cl_hr_apprv_date = '';
   $unique_id = $_POST['unique_id'];
   $lv_date2 = count($_POST['cl_date']);
   $created_on = $_POST['creation_dt'];
   
       for($k=0; $k<$lv_date2 ; $k++)
   
       {
   
           $u_lv_date = mysqli_real_escape_string($con, $_POST['cl_date'][$k]);
   
           $u_lv_type = mysqli_real_escape_string($con,$_POST['leave_type'][$k]);
   
          $ins = mysqli_query($con, "INSERT INTO hr_outstation_duty_addnl_cl(row_id,unique_id,leave_date,leave_type,created_on,status,is_apprv,tl_apprv_cl,hr_apprv_cl,cl_tl_apprv_date,cl_hr_apprv_date,tl_apprv_person,hr_apprv_person) VALUES ('$hrid','$unique_id','$u_lv_date','$u_lv_type','$created_on','1','$is_apprv','$tl_apprv_cl','$hr_apprv_cl','$tl_apprv_date','$cl_hr_apprv_date','','')");
       
        //echo "INSERT INTO hr_outstation_duty_addnl_cl(row_id,unique_id,leave_date,leave_type,created_on,status,is_apprv) VALUES ('$hrid','$unique_id','$u_lv_date','$u_lv_type','$created_on','1','$is_apprv','$tl_apprv_cl','$hr_apprv_cl','$tl_apprv_date','$cl_hr_apprv_date')";
       }
    //if($ins){
    //$sql_update = mysqli_query($con,"UPDATE hr_outstation_duty SET tl_apprv_cl ='Pending',hr_apprv_cl = 'Pending',cl_apprv_status = 'Pending' WHERE id='$ftchid'");
     
    
    //}
   }
   $msg="CL Updated Successfully";  
     
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>OD Approval : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet" />
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>-->
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <!--for datetimepicker -->
      <script src="https://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
      <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
      <!--for datetimepicker  -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
  
      <!--Clock-->
      <script>
         if ( window.history.replaceState ) {
               window.history.replaceState( null, null, window.location.href );
           }
      </script>
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <?php //if(isset($_GET['id'])) { ?>
      <script type="text/javascript">
         $(document).ready(function() {
         //alert("hii");
             $("#leave_div").hide();
             
             $("#addnl_cl").change(function(){
                 
                 if($('#addnl_cl').val() == 'Yes') {
                     
                     $("#leave_div").show(300);
                     
                 } else {
                     
                     $("#leave_div").hide(200);
                 }
             });
         });
         
      </script> 
      <?php //} ?>
      <script>
         $(window).on('load', function() {
             if($('#addnl_cl').val() == 'Yes') {
                         
                         $("#leave_div").show(300);
                         
                     } else {
                         
                         $("#leave_div").hide(200);
                     }
         })
      </script>
      <?php
         //fetch from data base indate and outdate//
         if(isset($_GET['ftchid'])){
            $ftchid = $_GET['ftchid'];
         $qry = "SELECT     intime, outtime FROM hr_outstation_duty WHERE id = '$ftchid'";  
         }
         
         if(isset($_GET['id'])){
            $id = $_GET['id'];
         $qry = "SELECT intime, outtime FROM hr_outstation_duty WHERE id = '$id'";  
         }
         
         if(isset($_GET['hrid'])){
            $hrid = $_GET['hrid'];
         $qry = "SELECT intime, outtime FROM hr_outstation_duty WHERE id = '$hrid'";    
         }
         
         $sql_qry_prcs = mysqli_query($con, $qry);
         $res = mysqli_fetch_object($sql_qry_prcs);
         
         $inDate = strtotime($res->intime);
         $conv_inDate = date("Y-m-d",$inDate);
         //echo $conv_inDate;
         
         $outDate = strtotime($res->outtime);
         $conv_outDate = date("d-m-Y",$outDate);
         //echo $conv_outDate;
           
         // Declare two dates
         $Date1 = $conv_inDate;
         $Date2 = $conv_outDate;
           
         // Declare an empty array
         $array = array();
           
         // Use strtotime function
         $Variable1 = strtotime($Date1);
         $Variable2 = strtotime($Date2);
           
         // Use for loop to store dates into array
         // 86400 sec = 24 hrs = 60*60*24 = 1 day
         for ($currentDate = $Variable1; $currentDate <= $Variable2; 
                                         $currentDate += (86400)) {
                                               
         $Store = date('Y-m-d', $currentDate);
         $array[] = $Store;
         }
           
         // Display the dates in array format
         //print_r($array);
         ?>
      <!--disable taken dates -->
      <?php
         //if(isset($_GET['ftchid'])){ 
         if(!isset($_GET['id']) && !isset($_GET['hrid'])) { 
         $disable_date = array();
         $sql_disble_date = mysqli_query($con,"SELECT x.leave_date FROM hr_outstation_duty_addnl_cl x WHERE x.tl_apprv_cl != 'TL Rejected' AND x.hr_apprv_cl != 'HR Rejected' AND x.row_id = '$ftchid' GROUP BY x.leave_date");
         
         if(mysqli_num_rows($sql_disble_date) > 0){
         while($fetch_disble_date = mysqli_fetch_object($sql_disble_date)){
           $disable_date[] = $fetch_disble_date->leave_date;
         }
         ?>
      <?php
         }else{
           $disable_date[] = '';
           ?>
      <?php } }
         ?>
      <!-- disable taken dates-->
      <script>
         $(document).ready(function() {
         //var availableDates = <?php echo json_encode($array); ?>;
         <?php if(!isset($_GET['id']) && !isset($_GET['hrid'])) { ?>
         var dates = <?php echo json_encode($disable_date);?>;
         //alert(dates);
         <?php } ?>
         //alert(availableDates);
         $("#cl_date").datepicker({
             dateFormat: 'yy-mm-dd',
             minDate: '<?php echo $conv_inDate; ?>', 
            <?php /*if(!isset($_GET['id']) && !isset($_GET['hrid'])) { ?>
            beforeShowDay: function(date){
                 var string = jQuery.datepicker.formatDate('yy-mm-dd', date);
                 return [ dates.indexOf(string) == -1 ]
             }
            <?php } */?>
            //disabledDates:dates
             /*beforeShowDay: function(d) {        
                 var year = d.getFullYear(),
                     month = ("0" + (d.getMonth() + 1)).slice(-2),
                     day = ("0" + (d.getDate())).slice(-2);
         
                 var formatted = year + '-' + month + '-' + day;
         
                 if ($.inArray(formatted, availableDates) != -1) {
                     return [true, "","Available"]; 
                 } else{
                     return [false,"","unAvailable"]; 
                 }
             }*/
         });
         });
      </script>
      <script type="text/javascript">
         $(document).ready(function() {
         
             var max         = 5; //Educational  Field
         
             var wrap        = $(".input_fields_wrapidprf"); 
         
             var add         = $(".addidprf_field_button"); 
         
            //var availableDates = <?php echo json_encode($array); ?>;
            <?php if(!isset($_GET['id']) && !isset($_GET['hrid'])) { ?>
            var dates = <?php echo json_encode($disable_date);?>;
            <?php } ?>
             var x = 1; 
            var q = 10;
         
             $(add).click(function(e){ 
         
                 e.preventDefault();
         
                 if(x < max){ 
         
                     x++;                                
         
                     
         
                    $(wrap).append('<div id="appendidprf" class="col-lg-12"><div class="col-lg-3"><div class="form-group"><div class="input-group"><div class="input-group-addon"><i class="fa fa-calendar"></i></div><input type="text" name="cl_date[]" id="cl_date'+q+'" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off"></div></div></div><div class="col-lg-3"><div class="form-group"><select name="leave_type[]" id="leave_type" class="form-control"><option value="">--Select--</option><option value="0.5">Halfday</option><option value="1">Fullday</option></select></div></div><button class="btn btn-danger btn-xs removeidprf_field" style="margin-top:3px;">X</button></div></div>'); 
         
                 }
                
                $('#cl_date'+q,).datepicker({ 
                dateFormat: 'yy-mm-dd', 
                minDate: '<?php echo $conv_inDate; ?>',
                <?php if(!isset($_GET['id']) && !isset($_GET['hrid'])) { ?>
                beforeShowDay: function(date){
                 var string = jQuery.datepicker.formatDate('yy-mm-dd', date);
                 return [ dates.indexOf(string) == -1 ]
             }
                <?php } ?>
                /*beforeShowDay: function(d) {        
                 var year = d.getFullYear(),
                     month = ("0" + (d.getMonth() + 1)).slice(-2),
                     day = ("0" + (d.getDate())).slice(-2);
         
                 var formatted = year + '-' + month + '-' + day;
         
                 if ($.inArray(formatted, availableDates) != -1) {
                     return [true, "","Available"]; 
                 } else{
                     return [false,"","unAvailable"]; 
                 }
             }*/
                });
                 q++;
         
             });
         
            
         
             $(wrap).on("click",".removeidprf_field", function(e){ //user click on remove text
         
                 e.preventDefault(); 
         
                 $(this).parent('#appendidprf').remove(); x--;
         
             })
         
         });
         
      </script>
      <?php //} ?>
      <?php //if(isset($_GET['id'])){ ?>
      <!--<script>
         $(document).ready(function() {
         $("#cl_date").datepicker({
             dateFormat: 'yy-mm-dd',
             minDate: '<?php //echo $conv_inDate; ?>',
            
         });
         });
         </script>
         <?php //} ?>
         
         <?php //if(isset($_GET['id'])){ ?>
         <script type="text/javascript">
         
         $(document).ready(function() {
         
             var max         = 5; //Educational  Field
         
             var wrap        = $(".input_fields_wrapidprf"); 
         
             var add         = $(".addidprf_field_button"); 
         
            //var availableDates = <?php //echo json_encode($array); ?>;
            //var dates = <?php //echo json_encode($disable_date);?>;
             var y = 1; 
            var r = 10;
         
             $(add).click(function(e){ 
         
                 e.preventDefault();
         
                 if(y < max){ 
         
                     y++;                                
         
                     
         
                    $(wrap).append('<div id="appendidprf" class="col-lg-12"><div class="col-lg-3"><div class="form-group"><div class="input-group"><div class="input-group-addon"><i class="fa fa-calendar"></i></div><input type="text" name="cl_date[]" id="cl_date'+r+'" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off"></div></div></div><div class="col-lg-3"><div class="form-group"><select name="leave_type[]" id="leave_type" class="form-control"><option value="">--Select--</option><option value="0.5">Halfday</option><option value="1">Fullday</option></select></div></div><button class="btn btn-danger btn-xs removeidprf_field" style="margin-top:3px;">X</button></div></div>'); 
         
                 }
                
                $('#cl_date'+r,).datepicker({ 
                dateFormat: 'yy-mm-dd', 
                minDate: '<?php //echo $conv_inDate; ?>',
                });
                
                 r++;
         
             });
         
            
         
             $(wrap).on("click",".removeidprf_field", function(e){ //user click on remove text
         
                 e.preventDefault(); 
         
                 $(this).parent('#appendidprf').remove(); y--;
         
             })
         
         });
         
         </script>-->
      <?php //} ?>
   </head>
   <body>
      <div id="wrapper">
         <nav class="bg-primary navbar navbar-fixed-top" role="navigation">
            <div class="text-center"><h4 class="fw-bolder">Welcome to Group Surya</h4></div>
            <?php //require_once('../header.php'); // include Header Portion ?>
            <?php //require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <!-- Navigation -->
         <div id="page-wrapper" style="margin-left:2px;">
            <section class="top-sec">
                <div class="row">
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h4 class="alert-success p-3">Apply for Additional CL</h4>
                      <!--<marquee><div style="color:red;"><i><b>**After form Submit, Please Close the Window</b></i></div></marquee>-->
                      <span style="float:right;">
                        <button onClick='javascript:window.location.href="mngoutstation.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button>
                     </span>
                   </div>
                </div>
                <div class="row">
                   <!-- Body Starts Here -->    
                   <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>";  } ?>
                   <form name="approve" method="post" onsubmit="return test()">
                      <?php 
                         if (isset($_GET['id'])) {
                         $id = $_GET['id'];
                         $qry = "SELECT additional_cl FROM hr_outstation_duty WHERE id = '$id'";
                         $ftch = mysqli_query($con,$qry);
                         $result = mysqli_fetch_object($ftch);
                         }
                         
                         if(isset($_GET['ftchid'])){
                         $ftchid = $_GET['ftchid'];
                         $qry1 = "SELECT additional_cl, intime, outtime, od_type FROM hr_outstation_duty WHERE id = '$ftchid'";
                         $ftch1 = mysqli_query($con,$qry1);
                         $result1 = mysqli_fetch_object($ftch1);
                                     $od_type = $result1->od_type;
                                     $in_time = date('Y-m-d', strtotime($result1->intime));
                                     $out_time = date('Y-m-d', strtotime($result1->outtime));
                         }
                         
                         if(isset($_GET['hrid'])){
                         $hrid = $_GET['hrid'];
                         $qry2 = "SELECT additional_cl FROM hr_outstation_duty WHERE id = '$hrid'";
                         $ftch2 = mysqli_query($con,$qry2);
                         $result2 = mysqli_fetch_object($ftch2);
                         }
                         ?>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                         <?php //if(isset($_GET['id'])) { ?>
                         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <?php if(!isset($_GET['id']) && !isset($_GET['hrid'])) { ?>
                               <label for="additional_cl">Choose to Apply for Additional CL</label>
                               <select name="addnl_cl" id="addnl_cl" class="form-control">
                                  <option value="">--Select--</option>
                                  <option value="Yes">Yes</option>
                                  <?php if ($result1->additional_cl == 'Yes') { ?>
                                  <option value="No" disabled>No</option>
                                  <?php } else { ?>
                                  <option value="No">No</option>
                                  <?php } ?>
                               </select>
                               <?php } ?>
                               <?php if(isset($_GET['id'])) { ?>
                               <select name="addnl_cl" id="addnl_cl" class="form-control">
                                  <?php echo '<option value="'. $result->additional_cl .'">'. $result->additional_cl .'</option> ';?>
                                  <option value="">--Select--</option>
                                  <option value="Yes">Yes</option>
                                  <option value="No">No</option>
                               </select>
                               <?php } ?>
                               <?php if(isset($_GET['hrid'])) { ?>
                               <select name="addnl_cl" id="addnl_cl" class="form-control">
                                  <?php echo '<option value="'. $result2->additional_cl .'">'. $result2->additional_cl .'</option> ';?>
                                  <option value="">--Select--</option>
                                  <option value="Yes">Yes</option>
                                  <?php if ($result2->additional_cl == 'Yes') { ?>
                                  <option value="No" disabled>No</option>
                                  <?php } else { ?>
                                  <option value="No">No</option>
                                  <?php } ?>
                               </select>
                               <?php } ?>
                            </div>
                         </div>
                         <?php //} ?>
                      </div>
                      <div class = "input_fields_wrapidprf" id="leave_div">
                         <?php if($od_type=="Offduty") {    ?>          
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <?php //if(!isset($_GET['id']) && !isset($_GET['hrid'])) { ?>
                                  <label for="cl_date">Date</label>
                                  <div class='input-group'>
                                     <div class="input-group-addon">
                                        <i class="fa fa-calendar">
                                        </i>
                                     </div>
                                     <input type="text" name="cl_date[]" id="cl_date" class="form-control" placeholder="YYYY-MM-DD" disabled value="<?php echo $in_time;?>"  autocomplete="off">
                                     <input type="hidden" name="cl_date[]" value="<?php echo $in_time;?>">
                                  </div>
                                  <!--<input type="text" name='datetimepicker9' class="form-control"  value="Select date" id="datetimepicker9" ng-required="true" placeholder="MM/DD/YYYY" >
                                     <span class="fa fa-calendar"></span>-->
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <?php //if(!isset($_GET['id']) && !isset($_GET['hrid'])) { ?>
                                  <label for="leave_type">Leave Type</label>
                                  <select name="leave_type[]" id="leave_type" class="form-control">
                                     <option value="">--Select--</option>
                                     <option value="0.5">Halfday</option>
                                     <option value="1">Fullday</option>
                                  </select>
                                  <?php //} ?>
                               </div>
                            </div>
                            <!--<div class="col-lg-2">
                               <div class="form-group">
                               
                                <button class="btn btn-primary btn-xs addidprf_field_button">+</button>
                               
                               </div>
                               
                               </div>-->
                         </div>
                         <?php } else if($od_type=="Outstation Duty") { 
                            function getWeek($week, $year)
                                {
                                   $dto = new \DateTime();
                                   $result = $dto->setISODate($year, $week, 0)->format('Y-m-d');
                                   return $result;
                                }
                            
                                $startDate = new DateTime($in_time);
                            $endDate = new DateTime($out_time);
                            
                            $holidays = array();
                            
                            while ($startDate <= $endDate) {
                                if ($startDate->format('w') == 0) {
                                    $sundays = $startDate->format('Y-m-d');
                                    array_push($holidays,$sundays);
                                }
                                
                                $startDate->modify('+1 day');
                            }
                            
                               
                            
                                        $sid = $_SESSION['ERP_SESS_ID']; 
                                      $ftechempdtl = mysqli_query($con,"SELECT x.location_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name=y.id AND x.emp_name='$sid' UNION (SELECT a.location_id FROM hr_employee_service_register a, mstr_emp b WHERE a.ref_id <> 0 AND b.mstr_ref_id = a.ref_id AND b.id='$sid' )");        
                                    $ftechempdtlrs = mysqli_fetch_object($ftechempdtl);
                            
                                      
                                        $sql_common = mysqli_query($con,"SELECT y.dated FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$ftechempdtlrs->location_id' AND (y.`dated` BETWEEN '$in_time' AND '$out_time') GROUP BY dated");
                            
                                        if(mysqli_num_rows($sql_common) > 0 ){                
                                            
                                            while($fetch_common = mysqli_fetch_object($sql_common)){
                            
                                               $dated = $fetch_common->dated;                    
                                                array_push($holidays,$dated);
                                            }
                                                
                                        } 
                                           
                                       foreach( $holidays as $o ){
                                       ?>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <div class='input-group'>
                                     <div class="input-group-addon">
                                        <i class="fa fa-calendar">
                                        </i>
                                     </div>
                                     <input type="text" name="cl_date[]" id="cl_date" class="form-control" placeholder="YYYY-MM-DD" disabled value="<?php echo $o;?>"  autocomplete="off">
                                     <input type="hidden" name="cl_date[]" value="<?php echo $o;?>">
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                               <div class="form-group">
                                  <select name="leave_type[]" id="leave_type" class="form-control" required>
                                     <option value="">--Select--</option>
                                     <option value="0.5">Halfday</option>
                                     <option value="1">Fullday</option>
                                  </select>
                               </div>
                            </div>
                         </div>
                         <?php } }?>
                         <?php 
                            if (isset($_GET['id'])) {
                                $id = $_GET['id'];
                            
                            $ftcqry=mysqli_query($con, "SELECT x.*,y.unique_id, y.additional_cl FROM hr_outstation_duty_addnl_cl x, hr_outstation_duty y WHERE y.id=$id AND y.unique_id = x.unique_id AND x.is_apprv='0'");
                            
                                $k = 1;      
                            
                                while($qryres=mysqli_fetch_object($ftcqry)) { 
                            
                                ?>
                         <div id="appendidprf" class="col-lg-12">
                            <div class="col-lg-3">
                               <div class="form-group">
                                  <label for="leave_date">Date</label>
                                  <?php 
                                     if(isset($_GET['id']))
                                     
                                     {?>
                                  <!--<div class='input-group date' id='datetimepicker9'>
                                     <input type="text" name="cl_date[]" id="cl_date" class="form-control" placeholder="YYYY-MM-DD"   autocomplete="off" value="<?php //echo $qryres->leave_date;?>">
                                     
                                     <span class="input-group-addon">
                                     
                                        <span class="glyphicon glyphicon-calendar"></span>
                                     
                                     </span>
                                     
                                     </div>-->
                                  <div class='input-group'>
                                     <div class="input-group-addon">
                                        <i class="fa fa-calendar">
                                        </i>
                                     </div>
                                     <input type="text" name="cl_date[]" id="cl_date" class="form-control" placeholder="YYYY-MM-DD"   autocomplete="off" value="<?php echo $qryres->leave_date;?>">
                                  </div>
                                  <?php }?>
                               </div>
                            </div>
                            <div class="col-lg-3">
                               <div class="form-group">
                                  <label for="leave_type">Leave Type</label>
                                  <select name="leave_type[]" id="leave_type"  class="form-control" >
                                     <?php 
                                        if(isset($_GET['id']))
                                        
                                        {
                                        if($qryres->leave_type == '0.5') {
                                            $lv_typ = "Halfday";
                                        }
                                        if($qryres->leave_type == '1'){
                                            $lv_typ = "Fullday";
                                        }
                                        echo '<option value="'.$qryres->leave_type.'">'.$lv_typ.'</option>';
                                            
                                        }
                                        
                                        ?>
                                     <option value="">--Select--</option>
                                     <option value="0.5">Halfday</option>
                                     <option value="1">Fullday</option>
                                  </select>
                               </div>
                            </div>
                            <?php if($k > 1) { ?>
                            <button class="btn btn-danger btn-xs removeidprf_field" style="margin-top:3px;">X</button>
                            <?php } ?>  
                         </div>
                         <?php $k++; } } ?>
                         <!--edit for HR field-->
                         <?php 
                            if (isset($_GET['hrid'])) {
                                $id = $_GET['hrid'];
                            
                            $ftcqry1=mysqli_query($con, "SELECT x.*,y.unique_id, y.additional_cl FROM hr_outstation_duty_addnl_cl x, hr_outstation_duty y WHERE y.id=$hrid AND y.unique_id = x.unique_id AND x.is_apprv='1'");
                            
                                $k = 1;      
                            
                                while($qryres1=mysqli_fetch_object($ftcqry1)) { 
                            
                                ?>
                         <div id="appendidprf" class="col-lg-12">
                            <div class="col-lg-3">
                               <div class="form-group">
                                  <label for="leave_date">Date</label>
                                  <?php 
                                     if(isset($_GET['hrid']))
                                     
                                     {?>
                                  <!--<div class='input-group date' id='datetimepicker9'>
                                     <input type="text" name="cl_date[]" id="cl_date" class="form-control" placeholder="YYYY-MM-DD"   autocomplete="off" value="<?php //echo $qryres->leave_date;?>">
                                     
                                     <span class="input-group-addon">
                                     
                                        <span class="glyphicon glyphicon-calendar"></span>
                                     
                                     </span>
                                     
                                     </div>-->
                                  <div class='input-group'>
                                     <div class="input-group-addon">
                                        <i class="fa fa-calendar">
                                        </i>
                                     </div>
                                     <input type="text" name="cl_date[]" id="cl_date" class="form-control" placeholder="YYYY-MM-DD"   autocomplete="off" value="<?php echo $qryres1->leave_date;?>">
                                  </div>
                                  <?php }?>
                               </div>
                            </div>
                            <div class="col-lg-3">
                               <div class="form-group">
                                  <label for="leave_type">Leave Type</label>
                                  <select name="leave_type[]" id="leave_type"  class="form-control" >
                                     <?php 
                                        if(isset($_GET['hrid']))
                                        
                                        {
                                        if($qryres1->leave_type == '0.5') {
                                            $lv_typ = "Halfday";
                                        }
                                        if($qryres1->leave_type == '1'){
                                            $lv_typ = "Fullday";
                                        }
                                        echo '<option value="'.$qryres1->leave_type.'">'.$lv_typ.'</option>';
                                            
                                        }
                                        
                                        ?>
                                     <option value="">--Select--</option>
                                     <option value="0.5">Halfday</option>
                                     <option value="1">Fullday</option>
                                  </select>
                               </div>
                            </div>
                            <?php if($k > 1) { ?>
                            <button class="btn btn-danger btn-xs removeidprf_field" style="margin-top:3px;">X</button>
                            <?php } ?>  
                         </div>
                         <?php $k++; } } ?>
                         <!--edit for HR field-->           
                      </div>
                      <?php if(isset($_GET['ftchid']) ) {
                         $fid = $_GET['ftchid'];
                         
                         $qry=mysqli_query($con, "SELECT y.unique_id FROM hr_outstation_duty y WHERE y.id = '$fid'");
                         
                            $res=mysqli_fetch_object($qry);
                         
                         }
                         if(isset($_GET['id'])){
                         $fid1 = $_GET['id'];
                         
                         $qry=mysqli_query($con, "SELECT y.unique_id,x.created_on FROM hr_outstation_duty y, hr_outstation_duty_addnl_cl x WHERE x.unique_id = y.unique_id AND y.id = '$fid1'");
                         
                            $res=mysqli_fetch_object($qry);
                         }
                         
                         if(isset($_GET['hrid'])) {
                           $fid2 = $_GET['hrid'];
                         
                         $qry=mysqli_query($con, "SELECT y.unique_id, x.created_on, x.cl_tl_apprv_date FROM hr_outstation_duty y, hr_outstation_duty_addnl_cl x WHERE x.unique_id = y.unique_id AND y.id = '$fid2'");
                         
                            $res=mysqli_fetch_object($qry); 
                         }
                         
                         ?>             
                      <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $res->unique_id; ?>">
                      <?php if(isset($_GET['hrid']) || isset($_GET['id'])) { ?>
                      <input type="hidden" name="creation_dt" id="creation_dt" value="<?php echo $res->created_on; ?>">
                      <?php } ?>
                      <?php if(isset($_GET['hrid'])) { ?>
                      <input type="hidden" name="cl_tl_apprv_date" id="cl_tl_apprv_date" value="<?php echo $res->cl_tl_apprv_date; ?>">
                      <?php } ?>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                         <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upoutdutycl"; } else if(isset($_GET['hrid'])) { echo "upoutdutychr"; } else { echo "outdutycl" ;} ?>" id="outduty"
                            value="<?php if(isset($_GET['id'])) { echo  "UPDATE CL" ; } else if(isset($_GET['hrid'])) { echo "UPDATE"; } else { echo "ADD CL" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                      </div>
                   </form>
                   <!-- //Body Ends Here -->        
                </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
      </div>
      <?php require_once('../footer.php'); ?>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>