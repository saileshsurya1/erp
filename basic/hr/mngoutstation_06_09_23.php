<?php //require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   /*"<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg1=$msg"*/
$apprv_dt = date('Y-m-d');
$apprvr_id = $_SESSION['ERP_SESS_ID'];
if(isset($_GET['aid'])){    // query for od approval
$aid = $_GET['aid'];
$last_id_qry = mysqli_query($con,"SELECT od_req_no FROM `hr_outstation_duty` where od_status ='Approved' order by `od_req_no` DESC limit 1;");
$count = mysqli_num_rows($last_id_qry);
if($count >= 1) {
$get_last_id = mysqli_fetch_object($last_id_qry);
$req_auto_id = $get_last_id->od_req_no+1;
} else {
$req_auto_id = 1;
}
$sql_update = mysqli_query($con,"UPDATE hr_outstation_duty SET od_status ='Approved',od_apprv_date='$apprv_dt',od_apprv_by='$apprvr_id',od_req_no ='$req_auto_id' WHERE id='$aid'");
if($sql_update){
//generate od request id
//$sql_updateno = mysqli_query($con,"UPDATE hr_outstation_duty SET od_req_no ='$req_auto_id' WHERE id='$aid';");
//generate od request id
$msg = '1';
?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg1=$msg";</script>
<?php   
   }
   }
   
   //for OUTOD approval/rejection..start
   if(isset($_GET['outaid'])){  // query for od approval
   $outaid = $_GET['outaid'];
   //echo $outaid;
   $sql_outupdate1 = mysqli_query($con,"UPDATE hr_outstation_duty SET outtime_status ='Approved',outod_apprv_dt='$apprv_dt',outod_apprv_by='$apprvr_id' WHERE id='$outaid'");
   if($sql_outupdate1){
    $msg = '8';
    ?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg8=$msg";</script>
<?php   
   }
   }
   
   if(isset($_GET['outrid'])){
   $outrid = $_GET['outrid'];
   $sql_outupdate2 = mysqli_query($con, "UPDATE hr_outstation_duty SET outtime_status = 'Rejected',outod_apprv_dt='$apprv_dt',outod_apprv_by='$apprvr_id' WHERE id = '$outrid'");
   if($sql_outupdate2){
    $msg = '9';
    ?>
<script>window.location.href = "<?php echo SITE_URL;?>/basic/hr/mngoutstation.php?msg8=$msg"; </script>
<?php 
   }
   }
   //for OUTOD approval/rejection..end
   
   if(isset($_GET['rid'])) // Update query for od reject
   {
   $rid = $_GET['rid'];
   $sql_update1 = mysqli_query($con,"UPDATE hr_outstation_duty SET od_status ='Rejected',od_apprv_date='$apprv_dt',od_apprv_by='$apprvr_id' WHERE id='$rid'");
   if($sql_update1){
    $msg = '2';
    ?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg2=$msg";</script>
<?php   
   }
   }
   if(isset($_GET['raid'])) // Update query for reapply
   {
   $raid = $_GET['raid'];
   $sql_update1 = mysqli_query($con,"UPDATE hr_outstation_duty SET od_status ='Pending',od_apprv_date='$apprv_dt',od_apprv_by='$apprvr_id' WHERE id='$raid'");
   if($sql_update1){
    $msg = '3';
    ?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg3=$msg";</script>
<?php   
   }
   }
   if(isset($_GET['claid'])){       // CL approval by TL
   $claid = $_GET['claid'];
   $sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET tl_apprv_cl ='TL Approved',is_apprv ='1',cl_tl_apprv_date='$apprv_dt', tl_apprv_person='$apprvr_id' WHERE row_id='$claid' AND is_apprv='0'");
   //if($sql_update){
   //$sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET is_apprv ='1' WHERE row_id='$claid'"); 
    $msg = '4';
    ?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg4=$msg";</script>
<?php   
   //}
   }
   
   if(isset($_GET['clrid'])){       //CL rejection by TL
   $clrid = $_GET['clrid'];
   $sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET tl_apprv_cl ='TL Rejected',is_apprv ='3', cl_tl_apprv_date='$apprv_dt', tl_apprv_person='$apprvr_id' WHERE row_id='$clrid' AND is_apprv='0'");
   if($sql_update){
    $msg = '5';
    ?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg5=$msg";</script>
<?php   
   }
   }
   
   if(isset($_GET['hraid'])){   // CL approval by HR
   $hraid = $_GET['hraid'];
   
   $sql_update = mysqli_query($con,"UPDATE `hr_outstation_duty_addnl_cl` SET `hr_apprv_cl` ='HR Approved',`is_apprv` ='2',`cl_hr_apprv_date`='$apprv_dt', `hr_apprv_person`='$apprvr_id' WHERE `row_id`='$hraid' AND `is_apprv`='1'");
   
   if($sql_update){
   //$sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET is_apprv ='1' WHERE row_id='$claid'");
   /////////////////////////////////////////Umesh's code////////////////////////////////////////////////////////////////////////////////////    
       //Checking Wheather OB for this id exist or not.
   
       
       $chkob = mysqli_query($con,"SELECT `leave_date`, SUM(leave_type) AS 'leave' FROM `hr_outstation_duty_addnl_cl` WHERE `row_id`='$hraid' AND `is_apprv`='2'");
       while($chkobrs = mysqli_fetch_object($chkob))
       {
           $dates[] = $chkobrs->leave_date;
           $totallv = $chkobrs->leave;
           
       }
       
       $chkob1 = mysqli_query($con,"SELECT `leave_date` FROM `hr_outstation_duty_addnl_cl` WHERE `row_id`='$hraid' AND `is_apprv`='2' ORDER BY `leave_date` ASC LIMIT 1");
       while($chkobrs1 = mysqli_fetch_object($chkob1))
       {
           $dates1[] = $chkobrs1->leave_date; 
       }
       $sdate = $dates[0];
       //Getting servc id from OD table.......
       $chksrvcid = mysqli_query($con,"SELECT `emp_srvc_reg_id`,`p_name` FROM `hr_outstation_duty` WHERE `id`='$hraid' AND `status`='1'");
       $chksrvcidrs = mysqli_fetch_object($chksrvcid);
       $ddate = date('Y-m-01',strtotime($sdate));//1st day of a month......
       $ldtofm = date('Y-m-t', strtotime($sdate));
       $create_on = date('Y-m-d');
       /*$a1 = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$ddate'");
   
           $res1 = mysqli_fetch_object($a1);
           $lvpm = $res1->per_month;
       //If opening balance is not present.......
       if(mysqli_num_rows($a1) <= 0)
       {
           $a2 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM `hr_leave_master` x, `hr_leave_office` y WHERE x.`unique_id`=y.`unique_id` AND x.`type`='office' AND `strated_from` < '$ddate' ORDER BY `strated_from` DESC LIMIT 1;");
           $res1 = mysqli_fetch_object($a2);
           $lvpm = $res1->per_month;
          
           $insleavbl = mysqli_query($con,"INSERT INTO hr_add_monthly_leave(emp_id,per_month_1st_date,leave_per_month,status,created_on,monthly_ob,monthly_cb) VALUES('$chksrvcidrs->emp_srvc_reg_id','$ddate','$lvpm','1','$create_on','$totallv','')");
           
       }//If opening balance present.............
       else
       {*/
           if($ldtofm < $create_on)
           {
                foreach($dates1 as $dt)
               {    
                    $eachdt = $dt;
                    $stdt = date('Y-m-01', strtotime($eachdt));
                    $attMonth = date('m', strtotime($eachdt));
                    $attYear = date('Y', strtotime($eachdt));
                    $enddt = date('Y-m-t', strtotime($eachdt));
                    $enddt = date('Y-m-d', strtotime('+1 day', strtotime($enddt)));
   
                   
                       
                    $ftchlvobcb = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$stdt'");
                    $ftchlvobcbrs = mysqli_fetch_object($ftchlvobcb);
                    
                    //CL against the date....
                    //$ftchcl = mysqli_query($con,"SELECT `leave_type` FROM `hr_outstation_duty_addnl_cl` WHERE `row_id`='$hraid' AND `is_apprv`='2' AND `leave_date`='$eachdt' "); 
   
                                
                    $ftchcl = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$chksrvcidrs->emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved'  AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth' AND YEAR(a.`leave_date`) = '$attYear' ");
                   
                    $ftchclrs = mysqli_fetch_object($ftchcl);
                    //TOTal Leave of that month........
                    
                      $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`fullday`='fullday') AS z");
                           
                           
                           
                           $chk_res2t = mysqli_fetch_assoc($chk_qry2t);
                           
                           
                          
                           $ftch2t= $chk_res2t['fh'];
                           $ftch3t= $chk_res2t['sh'];
                           $ftch4t= $chk_res2t['flh'];
                           
                           
                           if(isset($ftch2t)){
                               $fthlt = $ftch2t * 0.5;
                           }else{
                               $fthlt = 0;
                           }
                           if(isset($ftch3t)){
                               $ftslt = $ftch3t * 0.5;
                           }else{
                               $ftslt = 0;
                           }
                           if(isset($ftch4t)){
                               $ftfldt = $ftch4t;
                           }else{
                               $ftfldt = 0;
                           }
   
                           $allt = $fthlt+$ftslt+$ftfldt;
                    
                    
                    
                    
                    
                   $ttlob = ($ftchlvobcbrs->monthly_ob + $totallv);
                   $ttlcb = (($ftchlvobcbrs->monthly_ob + $totallv)-$allt);
   
                   if($ttlcb<=0){
                           
                           $ttlcb = 0;
                       }
                      
                  $updateob = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$ttlob', `monthly_cb`='$ttlcb' WHERE emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$stdt'");
                  
                   
                        $ftchlvobcbnxtm = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$enddt'");
                        $ftchlvobcbnxtmrs = mysqli_fetch_object($ftchlvobcbnxtm);
                        $attMonth1 = date('m', strtotime($enddt));
                    $attYear1 = date('Y', strtotime($enddt));
                       
                        $ftchcl1 = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$chksrvcidrs->emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved'  AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth1' AND YEAR(a.`leave_date`) = '$attYear1' ");
                    $ftchclrs1 = mysqli_fetch_object($ftchcl1);
   
                    $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                   $res1 = mysqli_fetch_object($a1);
                   $lvpm = $res1->per_month; 
                        
                        $nwob = $ttlcb + $lvpm + $ftchclrs1->odlv;
                        
                        $updateobnm = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$nwob' WHERE emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$enddt'");
                    
                   
                 }   
                 
              
               
           }
           else{
             
                   $ftchlvobcb = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$ddate'");
                   $ftchlvobcbrs = mysqli_fetch_object($ftchlvobcb);
   
                   $attMonth1 = date('m', strtotime($ddate));
                    $attYear1 = date('Y', strtotime($ddate));
                      
                        $ftchcl1 = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$chksrvcidrs->emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth1' AND YEAR(a.`leave_date`) = '$attYear1' ");
                    $ftchclrs1 = mysqli_fetch_object($ftchcl1);
                   $ttlob = $ftchlvobcbrs->monthly_ob + $totallv;
                  
                   $updateob = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$ttlob' WHERE emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$ddate'");
              
           }
           
       //}
       
       
       
       
    $msg = '6';
    ?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg6=$msg";</script>
<?php   
   }
   }
   
   if(isset($_GET['hrrid'])){  //CL rejection by HR
   $hrrid = $_GET['hrrid'];
   $sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET hr_apprv_cl ='HR Rejected',is_apprv ='4', cl_hr_apprv_date='$apprv_dt', hr_apprv_person='$apprvr_id' WHERE row_id='$hrrid' AND is_apprv='1'");
   
   
   
   if($sql_update){
    $msg = '7';
    ?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg7=$msg";</script>
<?php   
   }
   }
   ?>
<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Outstation Duty: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Social Buttons CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap-social.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet" />
      <!-- jQuery -->
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>

      <!-- Data tables start-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!--  Data tables end// -->
      <!-- sweet alert cdn-->
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.min.css">
      <script src="//cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.all.js"></script>
      <!-- //-->
      <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
      </script>
      <script>
         $(function(){
             $('#attncid').click(function(){
                 alert("Out Time has Already been Updated through Attendance PunchIn Time");
             })
         });
      </script>
      <script>
         $(function(){
                 $('#manualid').click(function(){
                     alert("Out Time has Already been Updated Manually");
                 })
             });
      </script>
      <script>
         $(function(){
                 $('#pendingid').click(function(){
                     alert("Out Time is Pending for Approval");
                 })
             });
      </script>
      <script>
         $(function(){
                 $('#disable').click(function(){
                     alert("You haven't Your Previous OD Out Time, So You can't Apply Another OD Now!");
                 })
             });
      </script>
      <script>
         $(document).ready(function() { 
           //startclock ();
           $('#all_request_table').DataTable();
         $('#my_request_table').DataTable();
         $('#pending_request_table').DataTable();
         $('#all_cl_request_table').DataTable();
         $('#my_request_cl_table').DataTable();
         $('#pending_cl_tl_request_table').DataTable();
         $('#pending_cl_hr_request_table').DataTable();
         })
      </script>
      <!--sweet alert start-->
      <script>
         <?php
            if(isset($_GET['msg1'])){
            ?>
           
           $(document).ready(function(){
           swal({
            title: "OD Approval!",
            text: "Approved Successfully!",
            type: "success"
            }). then(function() {
            window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
            });
         
         <?php } ?>
      </script>
      <script>
         <?php
            if(isset($_GET['msg2'])){
            ?>
           
           $(document).ready(function(){
           swal({
            title: "OD Rejection!",
            text: "Rejected Successfully!",
            type: "success"
            }). then(function() {
            window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
            });
         
         <?php } ?>
      </script>
      <script>
         <?php
            if(isset($_GET['msg3'])){
            ?>
           
           $(document).ready(function(){
           swal({
            title: "OD Reapply!",
            text: "Reapplied Successfully!",
            type: "success"
            }). then(function() {
            window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
            });
         
         <?php } ?>
      </script>
      <script>
         <?php
            if(isset($_GET['msg4'])){
            ?>
           
           $(document).ready(function(){
           swal({
            title: "CL Team Lead Approval!",
            text: "CL Approved Successfully!",
            type: "success"
            }). then(function() {
            window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
            });
         
         <?php } ?>
      </script>
      <script>
         <?php
            if(isset($_GET['msg5'])){
            ?>
           
           $(document).ready(function(){
           swal({
            title: "CL Team Lead Rejection!",
            text: "CL Rejected Successfully!",
            type: "success"
            }). then(function() {
            window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
            });
         
         <?php } ?>
         
         <?php
            if(isset($_GET['msg6'])){
            ?>
           
           $(document).ready(function(){
           swal({
            title: "CL Hr Approval!",
            text: "CL Approved Successfully!",
            type: "success"
            }). then(function() {
            window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
            });
         
         <?php } ?>
      </script>
      <script>
         <?php
            if(isset($_GET['msg7'])){
            ?>
           
           $(document).ready(function(){
           swal({
            title: "CL Hr Rejection!",
            text: "CL Rejected Successfully!",
            type: "success"
            }). then(function() {
            window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
            });
         
         <?php } ?>
      </script>
      <!--OUTOD Approval/Rejection start-->
      <script>
         <?php
            if(isset($_GET['msg8'])){
            ?>
           
           $(document).ready(function(){
           swal({
            title: "OD Out Time Approval!",
            text: " Out Time Approvaed Successfully!",
            type: "success"
            }). then(function() {
            window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
            });
         
         <?php } ?>
      </script>
      <script>
         <?php
            if(isset($_GET['msg9'])){
            ?>
           
           $(document).ready(function(){
           swal({
            title: "OD Out Time Rejection!",
            text: " Out Time Rejected Successfully!",
            type: "success"
            }). then(function() {
            window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
            });
            });
         
         <?php } ?>
      </script>
      <script>
         <?php
            if(isset($_GET['msg10'])){
            ?>
           
           $(document).ready(function(){
           swal({
             title: "OD Out Time Applied!",
             text: " Out Station Duty Updated Successfully!",
             type: "success"
             }). then(function() {
             window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
             });
             });
         
         <?php } ?>
      </script>
      <!--OUTOD Approval/rejection end---->
      <script type="text/javascript">
         /*$(document).on('click', '.apprv', function () {
             var id = $(this).data('id');
             swal({
                 title: 'Are you sure?',
                 text: "You won't be able to revert this!",
                 type: 'warning',
                 showCancelButton: true,
                 confirmButtonColor: '#3085d6',
                 cancelButtonColor: '#d33',
                 confirmButtonText: 'Yes, Approve it!',
             }).then((result) => {
                 if (result.value) {
                     $.ajax({
                         url: 'mngoutstation.php?action=apprv',
                         type: 'GET',
                         data: 'aid=' + id,
                         dataType: 'json'
                     })
                         .done(function (response) {
                             swal('Approved!', response.message, response.status);
                             fetch();
                         })
                         .fail(function () {
                             swal('Oops...', 'Something went wrong with ajax !', 'error');
                         });
                 }
         
             })
         
         });*/
      </script>
      <!--sweet alert end-->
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
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h4 class="alert-success p-3">Manage Outstation Duty</h4>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel tabbed-panel panel-info">
                           <div class="panel-heading clearfix">
                              <div class="panel-title pull-left">
                                 <?php 
                                 
                                    $session_id = $_SESSION['ERP_SESS_ID'];
            						$ftch_data_qry = mysqli_query($con,"SELECT COUNT(*) as cntod FROM `hr_outstation_duty` WHERE `outtime`='0000-00-00 00:00:00' AND `od_status`!='Rejected' AND `p_name`='$session_id'");
            						$ftchdata = mysqli_fetch_object($ftch_data_qry);
            						$res = $ftchdata->cntod;
            						if($res == '0'){
                                 ?>
                                 <span>
                                    <button onClick='javascript:location.href="outstationduty.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD OUTSTATION DUTY</button>
                                    
                                    </span>
                                 <?php  } else if($res > '0' && $ftchdata->od_type == 'Onduty'){  ?>
                                 <span>
                                    <button onClick='javascript:location.href="outstationduty.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD OUTSTATION DUTY</button>
                                    </span>                  
                                 <?php }else if($res > '0' && $ftchdata->od_type != 'Onduty'){  ?>
                                 <span>
                                    <button onClick='#' id="disable" class="btn btn-success btn-xs" style="font-weight: bold;">ADD OUTSTATION DUTY</button>
                                    
                                    </span>    
                                 <?php } ?>
                              </div>
                              <div class="pull-right">
                                 <ul class="nav nav-tabs">
                                    <!---OD--->
                                    <?php 
                                       $adminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","216","385","427","72");
                                                              
                                                            
                                       if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                                             { ?>
                                    <li class="active">
                                       <a href="#all" data-toggle="tab"><b>All Out of Office Duty</b></a>
                                    </li>
                                    <?php } ?>
                                    <li class="<?php if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                       { echo '';}else{echo 'active';} ?>"><a href="#my_request" data-toggle="tab"><b>My Request Out of Office Duty</b></a>
                                    </li>
                                    <?php 
                                       $sessionid = $_SESSION['ERP_SESS_ID'];
                                       //$sql_pending = mysqli_query($con,"SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'");
                                       //$count = mysqli_fetch_object($sql_pending);?>
                                    <?php //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  { 
                                       $a = mysqli_query($con,"SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'");
                                       //echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
                                       $b = mysqli_fetch_object($a);
                                       $c = $b->cnt;
                                       //echo $c;
                                       if (isset($c) && $c != '0') {
                                       ?>
                                    <li>
                                       <a href="#pendings" data-toggle="tab"><b>Pendings OD&nbsp;&nbsp;( <?php echo  $c ;?> )</b></a>
                                    </li>
                                    <?php } ?>
                                    <!---OD--->
                                    <!--OD outtime approval start-->
                                    <?php 
                                       $sessionid = $_SESSION['ERP_SESS_ID'];
                                       //$sql_pending = mysqli_query($con,"SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'");
                                       //$count = mysqli_fetch_object($sql_pending);?>
                                    <?php //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  { 
                                       $a1 = mysqli_query($con,"SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`outtime_status`='Pending'");
                                       //echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
                                       $b1 = mysqli_fetch_object($a1);
                                       $c1 = $b1->cnt;
                                       //echo $c;
                                       if (isset($c1) && $c1 != '0') {
                                       ?>
                                    <li>
                                       <a href="#pendingsoutod" data-toggle="tab"><b>Pendings Return Post OD&nbsp;&nbsp;( <?php echo  $c1 ;?> )</b></a>
                                    </li>
                                    <?php } ?>
                                    <!-- OD outtime approval end-->
                                    <!-- CL -->
                                    <?php 
                                       if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                                             { ?>
                                    <li>
                                       <a href="#all_cl" data-toggle="tab"><b>All CL</b></a>
                                    </li>
                                    <?php } ?>
                                    <li><a href="#my_request_cl" data-toggle="tab"><b>My Request CL</b></a>
                                    </li>
                                    <?php 
                                       $sess_id = $_SESSION['ERP_SESS_ID'];
                                       $a = mysqli_query($con,"SELECT `mstr_ref_id` FROM `mstr_emp` WHERE `id`='$sess_id'");
                                       $a1 = mysqli_fetch_object($a);
                                       $a2 = $a1->mstr_ref_id;
                                       
                                       if($a2 == '0'){
                                       $b = mysqli_query($con,"SELECT `hierarchy_level`, `department_id` FROM `hr_employee_service_register` WHERE `emp_name`='$sess_id'");   
                                       $b1 = mysqli_fetch_object($b);
                                       $b2 = $b1->hierarchy_level;
                                       $c2 = $b1->department_id;
                                       
                                       } else if($a2 != '0'){
                                       $b = mysqli_query($con,"SELECT `hierarchy_level`, `department_id` FROM `hr_employee_service_register` WHERE `ref_id`='$a2'");  
                                       $b1 = mysqli_fetch_object($b);
                                       $b2 = $b1->hierarchy_level;
                                       $c2 = $b1->department_id;  
                                       }
                                       
                                       //$sql_pending = mysqli_query($con,"SELECT x.* FROM  hr_outstation_duty_addnl_cl y, hr_outstation_duty x WHERE y.tl_apprv_cl='Pending' AND y.is_apprv = '0' AND x.additional_cl = 'Yes' AND x.id = y.row_id group by x.id");
                                       //$count = mysqli_num_rows($sql_pending);
                                       ?>
                                    <?php 
                                       //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                                             //{ 
                                          if($b2 == '1'){
                                       $sql_pending = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l,hr_outstation_duty_addnl_cl h WHERE x.dept_id = '$c2' AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id AND x.status='1' AND  x.additional_cl = 'Yes' AND  h.row_id=x.id AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");  
                                       $count = mysqli_num_rows($sql_pending);
                                       ?>
                                    <li>
                                       <a href="#pendings_cl_tl" data-toggle="tab"><b>Pendings CL(RA)&nbsp;&nbsp;( <?php echo  $count ;?> )</b></a>
                                    </li>
                                    <?php } ?>
                                    <?php $sql_pending1 = mysqli_query($con,"SELECT x.* FROM  hr_outstation_duty_addnl_cl y, hr_outstation_duty x WHERE y.hr_apprv_cl='Pending' AND y.is_apprv = '1' AND x.additional_cl = 'Yes' AND x.id = y.row_id group by x.id");
                                       $count1 = mysqli_num_rows($sql_pending1);
                                       $hradminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","215","385");
                                       ?>
                                    <?php if (in_array($_SESSION['ERP_SESS_ID'], $hradminID))  
                                       { ?>
                                    <li>
                                       <a href="#pendings_cl_hr" data-toggle="tab"><b>Pendings CL(HR)&nbsp;&nbsp;( <?php echo  $count1 ;?> ) </b></a>
                                    </li>
                                    <?php } ?>
                                    <!-- CL -->
                                 </ul>
                              </div>
                           </div>
                           <div class="p-1 panel-body">
                              <div class="tab-content">
                                 <!-----------------All tabs table --start----------------------------->                            
                                 <div class="tab-pane fade in active" id="all">
                                    <?php
                                       if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                       { ?>
                                    <div class="tab-pane fade in active" id="all">
                                       <div class="table-responsive">
                                          <table class="table table-striped" id="all_request_table">
                                             <thead>
                                                <tr>
                                                   <th>#</th>
                                                   <th>Date</th>
                                                   <th>Name</th>
                                                   <th>Department</th>
                                                   <th>Location</th>
                                                   <th>OD Type</th>
                                                   <th>Authority to Meet</th>
                                                   <th>Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php 
                                                   $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' ORDER BY x.id DESC");
                                                   
                                                         
                                                   
                                                   //$total_results = mysqli_num_rows($query);
                                                   
                                                   
                                                   
                                                   //if($total_results == 0) // Set For Record Not Found 
                                                   
                                                       //{
                                                   
                                                           //$Error_message1="NO RECORDS FOUND.";
                                                   
                                                       //}
                                                   
                                                   
                                                   
                                                       $i=1;
                                                   
                                                   while($fetch1=mysqli_fetch_object($query))
                                                   
                                                       {
                                                   
                                                   ?>
                                                <tr>
                                                   <td><?php echo $i; ?></td>
                                                   <td><?php echo $fetch1->created_on;  ?></td>
                                                   <td><?php echo $fetch1->fullname;  ?></td>
                                                   <td><?php echo $fetch1->dept_name;  ?></td>
                                                   <td><?php echo $fetch1->lname;  ?></td>
                                                   <td><?php echo $fetch1->od_type;  ?></td>
                                                   <td><?php echo $fetch1->auth_person;  ?></td>
                                                   <td><?php echo $fetch1->od_status; ?></td>
                                                   <td><a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   </td>
                                                </tr>
                                                <?php $i++; } ?>
                                                <?php // Error Message For Record Not Found.
                                                   //if(isset($Error_message1))
                                                   
                                                   //{
                                                   
                                                   //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";
                                                   
                                                   //}
                                                   
                                                   ?>
                                             </tbody>
                                          </table>
                                       </div>
                                       <!-- /.table-responsive -->
                                    </div>
                                    <?php } ?>
                                 </div>
                                 <!-------------------All tabs table --end----------------------------------->
                                 <!--------------My Request panel --start---------------------------------->
                                 <?php
                                    //if (in_array($_SESSION['ERP_SESS_ID'], $taskID))  
                                    //{ ?>
                                 <div class="tab-pane fade <?php
                                    if (!in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                    {echo 'in active';} ?>" id="my_request">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="my_request_table">
                                          <thead>
                                             <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php 
                                                $session_id = $_SESSION['ERP_SESS_ID'];
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.p_name='$session_id' ORDER BY x.id DESC");
                                                 
                                                         
                                                
                                                   //$total_results = mysqli_num_rows($query);
                                                
                                                
                                                
                                                   //if($total_results == 0) // Set For Record Not Found 
                                                
                                                       //{
                                                
                                                           //$Error_message1="NO RECORDS FOUND.";
                                                
                                                       //}
                                                
                                                
                                                
                                                       $i=1;
                                                
                                                   while($fetch1=mysqli_fetch_object($query))
                                                
                                                       {
                                                
                                                ?>
                                             <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch1->created_on;  ?></td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;  ?></td>
                                                <td><?php echo $fetch1->od_status; ?></td>
                                                <td width="15%">
                                                   <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   <?php 
                                                      //code to check attendance processing of a month.....start
                                                          $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                                                       $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                                                       $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                                                       
                                                       if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                                                       {
                                                           $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                                                           //echo $month;
                                                       $date = new DateTime($month);
                                                       $date->modify('first day of next month');
                                                      
                                                         
                                                           $ldt = $date->format('Y-m-d');
                                                       }
                                                       else{
                                                           $ldt = '2020-12-31';
                                                       }
                                                       
                                                       //echo $ldt;
                                                       $a = $fetch1->intime;
                                                                                              $b = $fetch1->outtime;
                                                      //code to check attendance processing of a month.....end
                                                      $str = $a; 
                                                      $a = (explode(" ",$str));
                                                                                          $b = (explode(" ",$b));
                                                      //echo $a[0];
                                                      
                                                                                           $startDate = new DateTime($a[0]);
                                                      $endDate = new DateTime($b[0]);
                                                      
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
                                                      
                                                      
                                                      $sql_common = mysqli_query($con,"SELECT y.dated FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$ftechempdtlrs->location_id' AND (y.`dated` BETWEEN '$a[0]' AND '$b[0]') GROUP BY dated");
                                                      
                                                      if(mysqli_num_rows($sql_common) > 0 ){                
                                                          
                                                          while($fetch_common = mysqli_fetch_object($sql_common)){
                                                      
                                                             $dated = $fetch_common->dated;                    
                                                              array_push($holidays,$dated);
                                                              
                                                          }
                                                              
                                                      }
                                                      ?>
                                                   <?php if($fetch1->outtime == '0000-00-00 00:00:00' && $fetch1->od_status == 'Approved' && $a[0]>= $ldt) { ?>
                                                   <a href="outstationduty.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                   <?php } else if($fetch1->outtime != '0000-00-00 00:00:00' && $fetch1->outtime_status == 'Pending' && $a[0]>= $ldt) { ?>
                                                   <a href="#" id="pendingid" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                   <?php } else if($fetch1->od_type == 'Outstation Duty' && $fetch1->outtime != '0000-00-00 00:00:00' && $fetch1->attendance_outtime == '1' && $fetch1->outtime_status=='Approved'){ ?>
                                                   <a href="#" id="attncid" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                   <?php } else if($fetch1->outtime_status=='Approved' && $fetch1->outtime != '0000-00-00 00:00:00' && $fetch1->attendance_outtime == '0'){ ?>
                                                   <a href="#" id="manualid" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                   <?php }else if($a[0] < $ldt){?>
                                                   <a href="#" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Out OD</b></a>
                                                   <?php } ?>
                                                   <?php if(($fetch1->outtime_status == 'Approved') && ($fetch1->additional_cl == 'No' || $fetch1->additional_cl == 'Pending') && $fetch1->outtime !== '0000-00-00 00:00:00' && ($fetch1->od_type == 'Offduty' ) && count($holidays) > 0) { ?>
                                                   <!--<a onclick="window.open('outstation_addnlcl.php?ftchid=<?php //echo $fetch1->id;?>', '_blank', 'location=yes,top=100,left=400,height=550,width=750,scrollbars=yes,status=yes');" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>CL</b></a>-->
                                                   <a href="outstation_addnlcl.php?ftchid=<?php echo $fetch1->id ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>CL</b></a>
                                                   <?php //} //else if($a[0] < $ldt) { ?>
                                                   <!--<a href="#" style="text-decoration:none;" disabled class="btn btn-danger btn-xs"><b>CL</b></a>  -->
                                                   <?php }
                                                      else if($fetch1->additional_cl == 'Yes') { ?>
                                                   <button  class="btn btn-success btn-xs" style="font-weight: bold;">CL Applied</button>
                                                   <?php } ?>
                                                   <?php if($fetch1->od_status == 'Rejected' && $a[0]>= $ldt) { ?>
                                                   <a href="mngoutstation.php?raid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" style="font-weight: bold;" onClick="return confirm('Are you sure to Reapply?');">ReApply</button></a>
                                                   <?php } //else if($a[0] < $ldt){ ?>
                                                   <!--<a href="#"><button  class="btn btn-danger btn-xs" style="font-weight: bold;" disabled onClick="return confirm('Are you sure to Reapply?');">ReApply</button></a>-->
                                                   <?php //} ?>
                                                </td>
                                             </tr>
                                             <?php $i++; } ?>
                                             <?php // Error Message For Record Not Found.
                                                //if(isset($Error_message1))
                                                
                                                //{
                                                
                                                //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";
                                                
                                                //}
                                                
                                                ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- /.table-responsive -->
                                 </div>
                                 <?php //} ?>
                                 <!------------------My Request panel --end---------------------------->
                                 <!--------------Pending Request panel --start-------------------------------->
                                 <?php
                                    //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                    // { ?>
                                 <div class="tab-pane fade" id="pendings">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="pending_request_table">
                                          <thead>
                                             <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php 
                                                $adminID = array("1","2","8", "12","16","19","24","42","43","53","427","74","82","89","175","312","335","216","385");
                                                //$showallarr = array("74","312","385");
                                                //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))
                                                 //{
                                                    //$tlID = array("2","8","16","19","82","89","171","175");                                                                 
                                                   //if (in_array($_SESSION['ERP_SESS_ID'], $tlID))                                  
                                                   //{
                                                   /*$qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                                                    $res = mysqli_fetch_object($qry);
                                                    $a = $res->mstr_ref_id;
                                                   if($a == 0){
                                                      $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `emp_name`='$session_id'");
                                                      $deptfetch=mysqli_fetch_object($result);
                                                       }  
                                                    else {
                                                       $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `ref_id`='$a'");
                                                       $deptfetch=mysqli_fetch_object($result);
                                                   }
                                                   $dept=$deptfetch->department_id;*/
                                                   
                                                   //for showing all od approval for specific ids...
                                                   /*if (in_array($_SESSION['ERP_SESS_ID'], $showallarr)){
                                                   $query = mysqli_query($con, "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l  WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.`od_status`='Pending' AND h.dept_id=k.id AND h.location_id=l.id");
                                                   }*/
                                                   //$query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.od_status='Pending' AND x.dept_id = $dept ORDER BY x.id DESC");
                                                   //else {
                                                   $query = mysqli_query($con, "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT (IF ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0, (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1), ('2021-01-01') ))AS ldt) AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'");
                                                                             
                                                                             
                                                                            
                                                                            // echo "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l  WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending' AND h.dept_id=k.id AND h.location_id=l.id";
                                                   //}
                                                   //matching with dept head id...//
                                                   //$query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.od_status='Pending' AND x.dept_head_id = '$session_id' ORDER BY x.id DESC");
                                                   //} 
                                                   //else {
                                                       
                                                   //$query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.od_status='Pending' ORDER BY x.id DESC");  
                                                   //}
                                                 //}
                                                   
                                                             
                                                
                                                       //$total_results = mysqli_num_rows($query);
                                                
                                                
                                                
                                                       //if($total_results == 0) // Set For Record Not Found 
                                                
                                                           //{
                                                
                                                               //$Error_message1="NO RECORDS FOUND.";
                                                
                                                           //}
                                                
                                                
                                                
                                                           $i=1;
                                                
                                                       while($fetch1=mysqli_fetch_object($query))
                                                
                                                           {
                                                
                                                   ?>
                                             <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch1->created_on;  ?></td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;  ?></td>
                                                <td><?php echo $fetch1->od_status; ?></td>
                                                <td style="width:19%">
                                                   <?php 
                                                      //code to check attendance processing of a month.....start
                                                          $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                                                       $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                                                       $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                                                       
                                                       if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                                                       {
                                                           $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                                                           //echo $month;
                                                       $date = new DateTime($month);
                                                       $date->modify('first day of next month');
                                                      
                                                         
                                                           $ldt = $date->format('Y-m-d');
                                                       }
                                                       else{
                                                           $ldt = '2020-12-31';
                                                       }
                                                       
                                                       //echo $ldt;
                                                       $a = $fetch1->intime;
                                                      //code to check attendance processing of a month.....end
                                                      $str = $a; 
                                                      $a = (explode(" ",$str));
                                                      //echo $a[0];
                                                      ?>
                                                   <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   <?php if($a[0] >= $ldt) { ?>
                                                   <a href="mngoutstation.php?aid=<?php echo $fetch1->id;?>"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                   <a href="mngoutstation.php?rid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                   <?php } else if($a[0] < $ldt){ ?>
                                                   <a href="#"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" disabled style="font-weight: bold;">Approve</button></a>
                                                   <a href="#"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" disabled style="font-weight: bold;">Reject</button></a>                     
                                                   <?php } ?>
                                                </td>
                                             </tr>
                                             <?php $i++; } ?>
                                             <?php // Error Message For Record Not Found.
                                                //if(isset($Error_message1))
                                                
                                                //{
                                                
                                                //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";
                                                
                                                //}
                                                
                                                ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- /.table-responsive -->
                                 </div>
                                 <?php //} ?>
                                 <!------------Pending Request panel --end------------------------------->
                                 <!----------------Pending request OUTOD--start--------------------------->
                                 <div class="tab-pane fade" id="pendingsoutod">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="pending_request_table">
                                          <thead>
                                             <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php 
                                                $adminID = array("1","2","8", "12","16","19","24","42","43","53","427","74","82","89","175","312","335","216","385");
                                                
                                                   $query = mysqli_query($con, "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l  WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND r.`reporting_person`='$sessionid' AND h.`outtime_status`='Pending'");
                                                                             //echo "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l  WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`outtime_status`='Pending' AND h.dept_id=k.id AND h.location_id=l.id";
                                                   
                                                   
                                                           $i=1;
                                                
                                                       while($fetch1=mysqli_fetch_object($query))
                                                
                                                           {
                                                
                                                   ?>
                                             <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch1->created_on;  ?></td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;  ?></td>
                                                <td><?php echo $fetch1->od_status; ?></td>
                                                <td style="width:19%">
                                                   <?php 
                                                      //code to check attendance processing of a month.....start
                                                          $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                                                       $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                                                       $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                                                       
                                                       if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                                                       {
                                                           $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                                                           //echo $month;
                                                       $date = new DateTime($month);
                                                       $date->modify('first day of next month');
                                                      
                                                         
                                                           $ldt = $date->format('Y-m-d');
                                                       }
                                                       else{
                                                           $ldt = '2020-12-31';
                                                       }
                                                       
                                                       //echo $ldt;
                                                       $a = $fetch1->intime;
                                                      //code to check attendance processing of a month.....end
                                                      $str = $a; 
                                                      $a = (explode(" ",$str));
                                                      //echo $a[0];
                                                      ?>
                                                   <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   <?php if($a[0] >= $ldt) { ?>
                                                   <a href="mngoutstation.php?outaid=<?php echo $fetch1->id;?>"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                   <a href="mngoutstation.php?outrid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                   <?php } else if($a[0] < $ldt){ ?>
                                                   <a href="#"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" disabled style="font-weight: bold;">Approve</button></a>
                                                   <a href="#"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" disabled style="font-weight: bold;">Reject</button></a>                     
                                                   <?php } ?>
                                                </td>
                                             </tr>
                                             <?php $i++; } ?>
                                             <?php // Error Message For Record Not Found.
                                                //if(isset($Error_message1))
                                                
                                                //{
                                                
                                                //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";
                                                
                                                //}
                                                
                                                ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- /.table-responsive -->
                                 </div>
                                 <?php //} ?>
                                 <!------------------Pending request OUTOD--end--------------------------------->
                                 <!-------------All_cl tabs table---start--------------------------------->                            
                                 <?php
                                    //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                    // { ?>
                                 <div class="tab-pane fade" id="all_cl">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="all_cl_request_table">
                                          <thead>
                                             <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php 
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.od_type <> 'Onduty' AND (x.additional_cl = 'Yes' OR x.additional_cl = 'No') ORDER BY y.id DESC");
                                                
                                                     
                                                
                                                //$total_results = mysqli_num_rows($query);
                                                
                                                
                                                
                                                //if($total_results == 0) // Set For Record Not Found 
                                                
                                                   //{
                                                
                                                       //$Error_message1="NO RECORDS FOUND.";
                                                
                                                   //}
                                                
                                                
                                                
                                                   $i=1;
                                                
                                                while($fetch1=mysqli_fetch_object($query))
                                                
                                                   {
                                                
                                                ?>
                                             <tr>
                                                <td><?php echo $i; ?></td>
                                                <!--<td><?php
                                                   //$nuq = $fetch1->unique_id;
                                                   //$qry = mysqli_query($con, "SELECT y.created_on FROM //`hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
                                                   //$ftch = mysqli_fetch_object($qry);
                                                   //echo $ftch->created_on;  
                                                   ?>
                                                   </td>-->
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;  ?></td>
                                                <!--<td>
                                                   <?php   
                                                      /*$nuq = $fetch1->unique_id;
                                                      $qry = mysqli_query($con, "SELECT y.leave_type FROM `hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
                                                      
                                                      $j = 1;
                                                       while($fch = mysqli_fetch_object($qry))
                                                           {
                                                               if($fch->leave_type == '0.5'){
                                                               $day = "Halfday";
                                                           }
                                                           else if($fch->leave_type == '1'){
                                                               $day = "Fullday";
                                                           }
                                                               echo $j.") ".$fch->leave_type. "</br>";     
                                                       $j++;   }*/
                                                      ?>
                                                   </td>-->
                                                <?php
                                                   $clnuq = $fetch1->unique_id;
                                                   $clqry = mysqli_query($con, "SELECT y.is_apprv, x.additional_cl FROM `hr_outstation_duty_addnl_cl` y, `hr_outstation_duty` x where y.unique_id = $clnuq AND y.is_apprv='0' AND x.unique_id=y.unique_id");
                                                   $clfch = mysqli_fetch_object($clqry);?>
                                                <td>
                                                   <?php 
                                                      if(isset($clfch->is_apprv) !='' && $clfch->additional_cl == 'Yes'){
                                                       echo "Pending";
                                                      } 
                                                      /*else if($fetch1->additional_cl == 'No'){
                                                       echo "<i style='color:red;'><b>No CL Applied</b></i>";
                                                      }*/
                                                       else {
                                                       echo "<i style='color:red;'><b>Check View for Details</b></i>";
                                                      }
                                                      
                                                      ?>
                                                </td>
                                                <td><a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View CL</b></a></td>
                                             </tr>
                                             <?php $i++; } ?>
                                             <?php // Error Message For Record Not Found.
                                                //if(isset($Error_message1))
                                                
                                                //{
                                                
                                                //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";
                                                
                                                //}
                                                
                                                ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- /.table-responsive -->
                                 </div>
                                 <?php //} ?>
                                 <!-------------------All_cl tabs table --end------------------------------------>
                                 <!---------------------My Request_cl panel --start------------------------->
                                 <?php
                                    //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                    //{ ?>
                                 <div class="tab-pane fade <?php
                                    //if (in_array($_SESSION['ERP_SESS_ID'], $taskID))  
                                    //{ echo '';}else{echo 'in active';} ?>" id="my_request_cl">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="my_request_cl_table">
                                          <thead>
                                             <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Authority to Meet</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php 
                                                $session_id = $_SESSION['ERP_SESS_ID'];
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.od_type <> 'Onduty' AND x.p_name='$session_id' AND (additional_cl = 'Yes' OR additional_cl = 'No') ORDER BY y.id DESC");
                                                 
                                                     
                                                
                                                //$total_results = mysqli_num_rows($query);
                                                
                                                
                                                
                                                //if($total_results == 0) // Set For Record Not Found 
                                                
                                                   //{
                                                
                                                       //$Error_message1="NO RECORDS FOUND.";
                                                
                                                   //}
                                                
                                                
                                                
                                                   $i=1;
                                                
                                                while($fetch1=mysqli_fetch_object($query))
                                                
                                                   {
                                                
                                                ?>
                                             <tr>
                                                <td><?php echo $i; ?></td>
                                                <!--<td>
                                                   <?php
                                                      /*$nuq = $fetch1->unique_id;
                                                      $qry = mysqli_query($con, "SELECT y.created_on FROM `hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
                                                      $ftch = mysqli_fetch_object($qry);
                                                      echo $ftch->created_on; */ 
                                                      ?>
                                                   </td>-->
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td><?php echo $fetch1->auth_person;?></td>
                                                <!--<td>
                                                   <?php   
                                                      /*$nuq = $fetch1->unique_id;
                                                      $qry = mysqli_query($con, "SELECT y.leave_type FROM `hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
                                                      
                                                      $j = 1;
                                                       while($fch = mysqli_fetch_object($qry))
                                                           {
                                                               if($fch->leave_type == '0.5'){
                                                               $day = "Halfday";
                                                           }
                                                           else if($fch->leave_type == '1'){
                                                               $day = "Fullday";
                                                           }
                                                               echo $j.") ".$fch->leave_type. "</br>";     
                                                       $j++;   }*/
                                                      ?>
                                                   </td>-->
                                                <?php 
                                                   $clnuq = $fetch1->unique_id;
                                                   $clqry = mysqli_query($con, "SELECT y.is_apprv, x.additional_cl FROM `hr_outstation_duty_addnl_cl` y, `hr_outstation_duty` x where y.unique_id = $clnuq AND y.is_apprv='0' AND x.unique_id=y.unique_id");
                                                   $clfch = mysqli_fetch_object($clqry);
                                                   ?>
                                                <td>
                                                   <?php 
                                                      if(isset($clfch->is_apprv) !='' && $clfch->additional_cl == 'Yes'){
                                                       echo "Pending";
                                                      } 
                                                      /*else if($fetch1->additional_cl == 'No'){
                                                           echo "<i style='color:red;'><b>No CL Applied</b></i>";
                                                       }*/
                                                       else {
                                                       echo "<i style='color:red;'><b>Check View for Details</b></i>";
                                                      }
                                                      ?>
                                                </td>
                                                <?php 
                                                   //code to check attendance processing of a month.....start
                                                       $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                                                       $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                                                       $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                                                       
                                                       if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                                                       {
                                                           $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                                                           //echo $month;
                                                       $date = new DateTime($month);
                                                       $date->modify('first day of next month');
                                                   
                                                      
                                                           $ldt = $date->format('Y-m-d');
                                                       }
                                                       else{
                                                           $ldt = '2020-12-31';
                                                       }
                                                       
                                                       //echo $ldt;
                                                       $a = $fetch1->intime;
                                                   //code to check attendance processing of a month.....end
                                                   $str = $a; 
                                                   $a = (explode(" ",$str));
                                                   //echo $a[0];
                                                   ?>
                                                <td>
                                                   <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View CL</b></a>
                                                   <?php if(isset($clfch->is_apprv) && $a[0]>= $ldt) { ?>
                                                   <!--<a onclick="window.open('outstation_addnlcl.php?id=<?php echo $fetch1->id; ?>', '_blank', 'location=yes,top=100,left=400,height=550,width=750,scrollbars=yes,status=yes');" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit Pending CL</b></a>-->
                                                   <a href="outstation_addnlcl.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit Pending CL</b></a>
                                                   <?php } else if($a[0] < $ldt){?>
                                                   <a href="#" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Edit Pending CL</b></a>
                                                   <?php } ?>
                                                   <?php //} ?>
                                                   <?php //if($fetch1->od_status == 'Approved') { ?>
                                                   <!--<a href="outstation_addnlcl.php?id=<?php //echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>CL</b></a>-->
                                                   <!--<a onclick="window.open('outstation_addnlcl.php?ftchid=<?php //echo $fetch1->id;?>', '_blank', 'location=yes,top=100,left=400,height=550,width=750,scrollbars=yes,status=yes');" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>CL</b></a>-->
                                                   <?php //} ?>
                                                   <?php //if($fetch1->od_status == 'Rejected') { ?>
                                                   <!--<a href="mngoutstation.php?raid=<?php //echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" style="font-weight: bold;" onClick="return confirm('Are you sure to Reapply?');">ReApply</button></a>-->
                                                   <?php //} ?>
                                                </td>
                                             </tr>
                                             <?php $i++; } ?>
                                             <?php // Error Message For Record Not Found.
                                                //if(isset($Error_message1))
                                                
                                                //{
                                                
                                                //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";
                                                
                                                //}
                                                
                                                ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- /.table-responsive -->
                                 </div>
                                 <?php //} ?>
                                 <!-------------------------My Request_cl panel --end---------------------------->
                                 <!--------------Pending_cl_tl Request panel --start-------------------------->
                                 <?php
                                    $adminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","385");
                                                                //if (in_array($_SESSION['ERP_SESS_ID'], $adminID))  
                                                       // { ?>
                                 <div class="tab-pane fade" id="pendings_cl_tl">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="pending_cl_tl_request_table">
                                          <thead>
                                             <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Casual Leave</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php 
                                                $adminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","385");
                                                /*if (in_array($_SESSION['ERP_SESS_ID'], $adminID))
                                                {
                                                 $tlID = array("2","8","16","19","82","89","171","175");                                                                 
                                                if (in_array($_SESSION['ERP_SESS_ID'], $tlID))                                  
                                                {
                                                $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                                                   $res = mysqli_fetch_object($qry);
                                                   $a = $res->mstr_ref_id;
                                                if($a == 0){
                                                   $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `emp_name`='$session_id'");
                                                   $deptfetch=mysqli_fetch_object($result);
                                                   }  
                                                   else {
                                                   $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `ref_id`='$a'");
                                                   $deptfetch=mysqli_fetch_object($result);
                                                }
                                                $dept=$deptfetch->department_id;
                                                
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l,hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND  x.additional_cl = 'Yes' AND x.dept_id = $dept AND  h.row_id=x.id AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");
                                                } else {
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.additional_cl = 'Yes' AND h.row_id=x.id AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id"); 
                                                }
                                                }*/    
                                                
                                                //DYNAMICALLY GIVING ACCESS FOR DEPT HEAD APPROVAL USING HIERARCHY-LEAVEL START...
                                                /*$sess_id = $_SESSION['ERP_SESS_ID'];
                                                $a = mysqli_query($con,"SELECT `mstr_ref_id` FROM `mstr_emp` WHERE `id`='$sess_id'");
                                                $a1 = mysqli_fetch_object($a);
                                                $a2 = $a1->mstr_ref_id;
                                                
                                                if($a2 == '0'){
                                                $b = mysqli_query($con,"SELECT `hierarchy_level`, `department_id` FROM `hr_employee_service_register` WHERE `emp_name`='$sess_id'");   
                                                $b1 = mysqli_fetch_object($b);
                                                $b2 = $b1->hierarchy_level;
                                                $c2 = $b1->department_id;
                                                
                                                } else if($a2 != '0'){
                                                $b = mysqli_query($con,"SELECT `hierarchy_level`, `department_id` FROM `hr_employee_service_register` WHERE `ref_id`='$a2'");  
                                                $b1 = mysqli_fetch_object($b);
                                                $b2 = $b1->hierarchy_level;
                                                $c2 = $b1->department_id;  
                                                }*/
                                                                            
                                                                        //Access Change to reporting authority...(sradha)
                                                                        $sess_id = $_SESSION['ERP_SESS_ID'];
                                                $a = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l,`hr_outstation_duty_addnl_cl` h WHERE g.`reporting_person` = '$sessionid' AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id  AND  h.row_id=x.id AND date(x.intime) > (SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND x.status='1' AND  x.additional_cl = 'Yes' AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");
                                                                        $ars = mysqli_fetch_object($a);
                                                                        $b2 = $ars->num;  
                                                                            
                                                                         
                                                                            
                                                if($b2 > 0){
                                                //$c = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` WHERE `hierarchy_level`='$b2'");  
                                                //echo "SELECT `department_id` FROM `hr_employee_service_register` WHERE `hierarchy_level`='1'";
                                                //$c1 = mysqli_fetch_object($c);
                                                //$c2 = $c1->department_id;    
                                                //echo $c2;
                                                $query = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE g.`reporting_person` = '$sessionid' AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id AND x.status='1' AND x.additional_cl = 'Yes' AND  h.row_id=x.id AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");
                                                                            
                                                                       
                                                //echo "SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l,hr_outstation_duty_addnl_cl h WHERE x.dept_id = '$c2' AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id AND x.status='1' AND  x.additional_cl = 'Yes' AND  h.row_id=x.id AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id";
                                                }
                                                //DYNAMICALLY GIVING ACCESS FOR DEPT HEAD APPROVAL USING HIERARCHY-LEAVEL END...
                                                
                                                   //$total_results = mysqli_num_rows($query);
                                                
                                                
                                                
                                                   //if($total_results == 0) // Set For Record Not Found 
                                                
                                                       //{
                                                
                                                           //$Error_message1="NO RECORDS FOUND.";
                                                
                                                       //}
                                                
                                                
                                                
                                                       $i=1;
                                                
                                                   while($fetch1=mysqli_fetch_object($query))
                                                
                                                       {
                                                
                                                ?>
                                             <tr>
                                                <td><?php echo $i; ?></td>
                                                <td>
                                                   <?php
                                                      $nuq = $fetch1->unique_id;
                                                      $qry = mysqli_query($con, "SELECT y.created_on FROM `hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
                                                      $ftch = mysqli_fetch_object($qry);
                                                      echo $ftch->created_on;  
                                                      ?>
                                                </td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td>
                                                   <?php   
                                                      $nuq = $fetch1->unique_id;
                                                      $qry = mysqli_query($con, "SELECT y.leave_type FROM `hr_outstation_duty_addnl_cl` y where y.is_apprv ='0' AND y.unique_id = $nuq");
                                                      
                                                      $j = 1;
                                                       while($fch = mysqli_fetch_object($qry))
                                                           {
                                                           if($fch->leave_type == '0.5'){
                                                               $day = "Halfday";
                                                           }
                                                           else if($fch->leave_type == '1'){
                                                               $day = "Fullday";
                                                           }
                                                               echo $j.") ".$day. "</br>";     
                                                       $j++;   }
                                                      ?>
                                                </td>
                                                <td>
                                                   <?php
                                                      if($fetch1->is_apprv == '0'){
                                                       echo "Pending";
                                                      } else if($fetch1->is_apprv == '1'){
                                                       echo "TL Approved";
                                                      } else if($fetch1->is_apprv == '2'){
                                                       echo "HR Approved";
                                                      } else if($fetch1->is_apprv == '3'){
                                                       echo "TL Rejected";
                                                      } else if($fetch1->is_apprv == '4') {
                                                       echo "HR Rejected";
                                                      }
                                                      ?>
                                                </td>
                                                <?php
                                                   $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                                                       $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                                                       $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                                                       
                                                       if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                                                       {
                                                           $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                                                           //echo $month;
                                                       $date = new DateTime($month);
                                                       $date->modify('first day of next month');
                                                   
                                                      
                                                           $ldt = $date->format('Y-m-d');
                                                       }
                                                       else{
                                                           $ldt = '2020-12-31';
                                                       }
                                                       
                                                       //echo $ldt;
                                                       $a = $fetch1->intime;
                                                   //code to check attendance processing of a month.....end
                                                   $str = $a; 
                                                   $a = (explode(" ",$str));
                                                   ?>
                                                <td style="width:19%">
                                                   <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   <?php if($a[0] >= $ldt) { ?>
                                                   <a href="mngoutstation.php?claid=<?php echo $fetch1->id;?>"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                   <a href="mngoutstation.php?clrid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                   <?php } else if($a[0]<$ldt){?>
                                                   <a href="#"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" disabled style="font-weight: bold;">Approve</button></a>
                                                   <a href="#"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" disabled style="font-weight: bold;">Reject</button></a>                 
                                                   <?php } ?>
                                                </td>
                                             </tr>
                                             <?php $i++; } ?>
                                             <?php // Error Message For Record Not Found.
                                                //if(isset($Error_message1))
                                                
                                                //{
                                                
                                                //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";
                                                
                                                //}
                                                
                                                ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- /.table-responsive -->
                                 </div>
                                 <?php //} ?>
                                 <!-------------------------Pending_cl_tl Request panel--end--------------------->
                                 <!------------Pending_cl_HR Request panel --start-------------------->
                                 <?php
                                    $hradminID = array("1","2","8", "12","16","19","24","42","43","53","74","82","89","175","312","335","215","385");
                                                                if (in_array($_SESSION['ERP_SESS_ID'], $hradminID))  
                                                        { ?>
                                 <div class="tab-pane fade" id="pendings_cl_hr">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="pending_cl_hr_request_table">
                                          <thead>
                                             <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>OD Type</th>
                                                <th>Casual Leave</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php 
                                                /*$qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
                                                   $res = mysqli_fetch_object($qry);
                                                   $a = $res->mstr_ref_id;
                                                if($a == 0){
                                                   $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `emp_name`='$session_id'");
                                                   $deptfetch=mysqli_fetch_object($result);
                                                   }  
                                                   else {
                                                   $result = mysqli_query($con,"SELECT `department_id` FROM `hr_employee_service_register` where `ref_id`='$a'");
                                                   $deptfetch=mysqli_fetch_object($result);
                                                }
                                                $dept=$deptfetch->department_id;
                                                "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.additional_cl = 'Yes' AND h.row_id=x.id AND h.is_apprv ='0' GROUP BY x.id"
                                                */
                                                
                                                $query = mysqli_query($con , "SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND h.row_id=x.id AND date(x.(intime)) >(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND x.status='1' AND x.additional_cl = 'Yes' AND h.is_apprv ='1' AND h.hr_apprv_cl='Pending' AND h.tl_apprv_cl='TL Approved' GROUP BY x.id");
                                                 
                                                         
                                                
                                                   //$total_results = mysqli_num_rows($query);
                                                
                                                
                                                
                                                   //if($total_results == 0) // Set For Record Not Found 
                                                
                                                       //{
                                                
                                                           //$Error_message1="NO RECORDS FOUND.";
                                                
                                                       //}
                                                
                                                
                                                
                                                       $i=1;
                                                
                                                   while($fetch1=mysqli_fetch_object($query))
                                                
                                                       {
                                                
                                                ?>
                                             <tr>
                                                <td><?php echo $i; ?></td>
                                                <td>
                                                   <?php
                                                      $nuq = $fetch1->unique_id;
                                                      $qry = mysqli_query($con, "SELECT y.created_on FROM `hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
                                                      $ftch = mysqli_fetch_object($qry);
                                                      echo $ftch->created_on;  
                                                      ?>
                                                </td>
                                                <td><?php echo $fetch1->fullname;  ?></td>
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                                <td><?php echo $fetch1->lname;  ?></td>
                                                <td><?php echo $fetch1->od_type;  ?></td>
                                                <td>
                                                   <?php   
                                                      $nuq = $fetch1->unique_id;
                                                      $qry = mysqli_query($con, "SELECT y.leave_type FROM `hr_outstation_duty_addnl_cl` y where y.is_apprv ='1' AND y.unique_id = $nuq");
                                                      
                                                      $j = 1;
                                                       while($fch = mysqli_fetch_object($qry))
                                                           {
                                                           if($fch->leave_type == '0.5'){
                                                               $day = "Halfday";
                                                           }
                                                           else if($fch->leave_type == '1'){
                                                               $day = "Fullday";
                                                           }
                                                               echo $j.") ".$day. "</br>";     
                                                       $j++;   }
                                                      ?>
                                                </td>
                                                <td>
                                                   <?php 
                                                      if($fetch1->is_apprv == '0'){
                                                       echo "Pending";
                                                      } else if($fetch1->is_apprv == '1'){
                                                       echo "TL Approved";
                                                      } else if($fetch1->is_apprv == '2'){
                                                       echo "HR Approved";
                                                      } else if($fetch1->is_apprv == '3'){
                                                       echo "TL Rejected";
                                                      } else if($fetch1->is_apprv == '4') {
                                                       echo "HR Rejected";
                                                      }
                                                      else{
                                                       echo "";
                                                      }
                                                      ?>
                                                </td>
                                                <?php
                                                   $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                                                       $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                                                       $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                                                       
                                                       if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                                                       {
                                                           $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                                                           //echo $month;
                                                       $date = new DateTime($month);
                                                       $date->modify('first day of next month');
                                                   
                                                      
                                                           $ldt = $date->format('Y-m-d');
                                                       }
                                                       else{
                                                           $ldt = '2020-12-31';
                                                       }
                                                       
                                                       //echo $ldt;
                                                       $a = $fetch1->intime;
                                                   //code to check attendance processing of a month.....end
                                                   $str = $a; 
                                                   $a = (explode(" ",$str));
                                                   ?>
                                                <td style="width:24%">
                                                   <a href="viewoutstation.php?id=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   <?php if($a[0] >= $ldt) { ?>
                                                   <a href="mngoutstation.php?hraid=<?php echo $fetch1->id;?>"><button  class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                   <a href="mngoutstation.php?hrrid=<?php echo $fetch1->id;?>"><button  class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                   <a href="outstation_addnlcl.php?hrid=<?php echo $fetch1->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit CL</b></a>
                                                   <?php } else if($a[0]<$ldt){?>
                                                   <a href="#"><button class="btn btn-success btn-xs" disabled onClick="return confirm('Are you sure to Approve?');" style="font-weight: bold;">Approve</button></a>
                                                   <a href="#"><button  class="btn btn-danger btn-xs" disabled onClick="return confirm('Are you sure to Reject?');" style="font-weight: bold;">Reject</button></a>
                                                   <a href="#" style="text-decoration:none;" disabled class="btn btn-warning btn-xs"><b>Edit CL</b></a>                        
                                                   <?php } ?>
                                                </td>
                                             </tr>
                                             <?php $i++; } ?>
                                             <?php // Error Message For Record Not Found.
                                                //if(isset($Error_message1))
                                                
                                                //{
                                                
                                                //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";
                                                
                                                //}
                                                
                                                ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- /.table-responsive -->
                                 </div>
                                 <?php } ?>
                                 <!--------------Pending_cl_HR Request panel end-------------------->
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </section>
         </div>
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