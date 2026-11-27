<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('function.php'); ?>
<?php
   if(isset($_GET['approve_id']))
   {
       $approve_id = $_GET['approve_id'];
   //if($_SESSION['ERP_SESS_ID'] == '216') {
   
       $sql_update = mysqli_query($con,"UPDATE hr_leave_cancel SET first_approve_status ='1' WHERE id='$approve_id'");
   
       $sql_cnl = mysqli_query($con,"SELECT x.lv_app_req,x.id AS cid,x.created_by,y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id = y.unique_id AND x.id='$approve_id'");
       
        while($fetch_cnl = mysqli_fetch_object($sql_cnl))
        {
        $sql_mtch_lv = mysqli_query($con,"SELECT x.unique_id,x.fullday AS fdy,x.halfday,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id = y.unique_id AND x.created_by='$fetch_cnl->created_by' AND x.req_no='$fetch_cnl->lv_app_req' AND y.dated='$fetch_cnl->dated'");
        /*s*/
        $fetch_mtch_lv = mysqli_fetch_object($sql_mtch_lv);
   
        /*$sq_upt_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'");
           //echo "UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'";*/
   
        if($fetch_mtch_lv->fullday == 'fullday' || $fetch_mtch_lv->fullday == '1'){
        /* echo $fetch_mtch_lv->fullday;
            echo '<br>';*/
           $full = 1;
         }else{
            $full = 0;
         }
         if(($fetch_mtch_lv->first_half == '1st_half' || $fetch_mtch_lv->first_half == '0.5') || ($fetch_mtch_lv->second_half == '2nd_half' || $fetch_mtch_lv->second_half == '0.5')){
            /* echo $fetch_mtch_lv->first_half;
             echo '<br>';*/
             $half = 0.5;
         }else{
            $half = 0;
         }
            $initial_halfday=$fetch_mtch_lv->halfday;
            $cal_hlfdy=$initial_halfday/2;
           $full_day = $fetch_mtch_lv->fdy - $full;
           $half_day = $cal_hlfdy - $half;
           //echo $full."<br>";
           //echo $full_day."<br>";
           $total = $full_day +  $half_day ;
            $aftrcal_hlfday=$half_day/0.5;
            
         $sq_upt_status = mysqli_query($con,"UPDATE hr_leave_app SET cncl_status='1',fullday='$full_day',halfday='$aftrcal_hlfday',t_lv_apply='$total' WHERE unique_id='$fetch_mtch_lv->unique_id'");
         $sq_upt_cancel_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE id='$fetch_mtch_lv->id' AND dated='$fetch_cnl->dated'");
           /* echo $fetch_mtch_lv->fdy;
            echo '<br>';
            echo $full_day;
            echo '<br>';
            echo $fetch_mtch_lv->halfday;
            echo '<br>';
            echo $half_day;
            echo '<br>';
             echo $total;
            echo '<br>';
   */
   }
       
         // $sq_upt_self_status = mysqli_query($con,"UPDATE hr_leave_cancel SET self_cnl_status='1' WHERE id='$fetch_cnl->id'");
   //}
       ///////Starting of Umesh sir's code/////// 
       //checking wheather it is eligible for updation or not......
       $fetchsdate = mysqli_query($con,"SELECT name, srvc_id, unique_id,from_date FROM hr_leave_app WHERE id='$approve_id'");
       $fetchsdaters = mysqli_fetch_object($fetchsdate);
       $lstdate = date('Y-m-t', strtotime($fetchsdaters->from_date));
       $cdate = date('Y-m-d');
       if(strtotime($lstdate)<strtotime($cdate))
       {
       $attMonth = date('m', strtotime($fetchsdaters->from_date));
       $attYear = date('Y', strtotime($fetchsdaters->from_date));
       
       //This code is calculation  opening balance  when opening balance is generated then applying leave 
   //It is putted at the time of final approval of leave application
   $ddate = date('Y-m-01');//1st day of a month......
   
   $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM `hr_leave_master` x, `hr_leave_office` y WHERE x.`unique_id`=y.`unique_id` AND x.`type`='office' AND `strated_from` < '$ddate' ORDER BY `strated_from` DESC LIMIT 1;");
           $res1 = mysqli_fetch_object($a1);
           $lvpm = $res1->per_month;
   
           $srvc_id = $fetchsdaters->srvc_id;
           $mstr_id = $fetchsdaters->name;
           $unique_id = $fetchsdaters->unique_id;

           $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$mstr_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1'  AND a.`unique_id` = '$unique_id' AND a.`first_half` = '1st_half' AND b.`id` = '$approve_id' AND MONTH(a.`dated`)='$attMonth' AND YEAR(a.`dated`)='$attYear') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$mstr_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND a.`unique_id` = '$unique_id' AND a.`second_half` = '2nd_half' AND b.`id` = '$approve_id' AND MONTH(a.`dated`)='$attMonth' AND YEAR(a.`dated`)='$attYear') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id`AND b.`created_by` = '$mstr_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND a.`unique_id` = '$unique_id' AND a.`fullday`='fullday' AND b.`id` = '$approve_id' AND MONTH(a.`dated`)='$attMonth' AND YEAR(a.`dated`)='$attYear') AS z");
   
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
   
               $lv_duration = $fthlt+$ftslt+$ftfldt; // Count for the previous month leaves 
   
   $result = mysqli_query($con,"SELECT `date_of_joining` FROM `hr_employee_service_register` WHERE `id` = '$srvc_id' AND `emp_srvc_reg_update`='1'");
           
           $ftch = mysqli_fetch_object($result);
   
           $lv_strt_dt = date ("Y-m-d", strtotime ($ftch->date_of_joining ."+90 days"));
          if(strtotime($ddate)>=strtotime($lv_strt_dt)) {   
       $ftch_qry1 = mysqli_query($con,"SELECT `monthly_ob`, `monthly_cb` FROM `hr_add_monthly_leave` WHERE emp_id='$srvc_id'  AND month(per_month_1st_date)='$attMonth' AND year(per_month_1st_date)='$attYear'  ORDER BY `per_month_1st_date` desc LIMIT 1 ");//match with id $empid
        
         $cnt_res = mysqli_num_rows($ftch_qry1);
         
         if($cnt_res>0){
   
         $ftch_lv_blnc1 = mysqli_fetch_object($ftch_qry1); //if previous data exists get the closing balance of current i.e ob+1.5-(leave taken in that month).
   
         $leave_cb=$ftch_lv_blnc1->monthly_cb;
         $leave_ob=$ftch_lv_blnc1->monthly_ob;
           
            if($leave_cb > 0)
             {
                 $lv_cl=$leave_cb + $lv_duration;
                 $lv_ob=$lv_cl+$lvpm;
             }
             else if($leave_cb == 0){
             
           
               $chk_qry1t = mysqli_query($con, "SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$empid' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`)='$attMonth' AND YEAR(a.`leave_date`)='$attYear'");
   
               $chk_res1t = mysqli_fetch_assoc($chk_qry1t);
   
             $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$mstr_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$mstr_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$mstr_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`fullday`='fullday') AS z");
                           
                           
                           
                   $chk_res2t = mysqli_fetch_assoc($chk_qry2t);
                   
                   $ftch1t= $chk_res1t['odlv'];
                   $ftch2t= $chk_res2t['fh'];
                   $ftch3t= $chk_res2t['sh'];
                   $ftch4t= $chk_res2t['flh'];
                   
                   if(isset($ftch1t)){
                       $ftodt = $ftch1t;
                   }else{
                       $ftodt = 0;
                   }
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

                   $allt = $ftodt+$fthlt+$ftslt+$ftfldt;

                   if($leave_ob>$allt){
                   $lv_cl=$leave_ob - $allt;
                   $lv_ob=$lv_cl+$lvpm;
                   }
                   else if($leave_ob==$allt){
                   $lv_cl=0;
                   $lv_ob=$lv_cl+$lvpm;
                   }
                   else if($leave_ob<$allt){
                   $lv_cl=0;
                   $lv_ob=$lv_cl+$lvpm;
                   }
             }    
             
   $updt_cb = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_cb`='$lv_cl' WHERE `emp_id`='$srvc_id' AND month(per_month_1st_date)='$attMonth' AND YEAR(per_month_1st_date)='$attYear'");
   
   $updt_cb1 = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$lv_ob' WHERE `emp_id`='$srvc_id' AND `per_month_1st_date`='$ddate'");
   } 
   }
       
       }//closing of checking if...
       ///////Ending of Umesh sir's code/////// 
   }
   
   ?>
<?php
   if(isset($_GET['reapply_id']))
   {
       $reapply_id = $_GET['reapply_id'];
   //if($_SESSION['ERP_SESS_ID'] == '216') {
   
       $sql_update = mysqli_query($con,"UPDATE hr_leave_app SET reapply_status ='1',first_approve_status ='0' WHERE id='$reapply_id'");
   //}
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Leave Cancel List: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <style type="text/css">
          .tabtop .active a {
                background-color: #e31837 !important;
                color: #FFF !important;
            }
      </style>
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
                     <h4 class="alert-success p-3">Leave Cancel Apply</h4>
                  </div>
                  <!-- /.col-lg-12 --><?php if(isset($msg)) { echo $msg; } ?>
               </div>
                <div class="row">  
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <div class="panel panel-default">
                         <div class="panel-heading bg-dark">
                            <span><button onClick='javascript:location.href="leave_cancel.php"' class="btn btn-success btn-xs fw-bolder">RAISE CANCEL REQUEST</button>
                            </span>
                         </div>
                         <!-- /.panel-heading -->
                         <div class="panel-body">                     
                            <ul class="nav nav-tabs tabtop" >
                               <?php
                                  $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_leave_cancel");
                                  $count_all = mysqli_num_rows($sql_count_allreq);
                                  ?>
                               <!--------------------Table for all request------------------->
                               <li class="active"> <a href="#tab_default1" data-toggle="tab">All Requests&nbsp;&nbsp;&nbsp;( <?php echo $count_all;?> )</a></li>
                               <?php
                                  $sql_count_myreq = mysqli_query($con,"SELECT * FROM hr_leave_cancel WHERE created_by='$_SESSION[ERP_SESS_ID]'");
                                  $count_my = mysqli_num_rows($sql_count_myreq);
                                  ?>
                               <!--------------------Table for my request------------------->
                               <li> <a href="#tab_default2" data-toggle="tab">My Request&nbsp;&nbsp;&nbsp;( <?php echo $count_my;?> )</a></li>
                               <?php 
                                  //--------------------------Fetching data from function.php by calling ReportingorNot .
                                                   
                                                      if(ReportingorNot($con)>0){
                                                          //Query for count pending request for office employee.
                                                              $sql_count_mypendingo = mysqli_query($con,"SELECT DISTINCT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y, hr_employee_service_register z WHERE x.lv_app_req=y.req_no AND  x.first_approve_status ='0' AND  x.self_cnl_status !='1' AND y.from_date >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=y.`name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=y.`name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND y.cncl_status NOT IN('2') AND y.srvc_id=z.id AND z.reporting_person='$_SESSION[ERP_SESS_ID]' ORDER BY x.id DESC");

                                                              $count_mypendingo = mysqli_num_rows($sql_count_mypendingo);?>
                               <li> <a href="#tab_default3" data-toggle="tab">Pending&nbsp;&nbsp;&nbsp;( <?php echo  $count_mypendingo ;?> )</a></li>
                               <?php  
                                  $sql_count_completedo = mysqli_query($con,"SELECT DISTINCT x.* FROM hr_leave_cancel x, hr_leave_app y, hr_employee_service_register z WHERE x.lv_app_req=y.req_no AND x.first_approve_status='1' OR x.first_approve_status='2' AND y.srvc_id-z.id AND z.reporting_person='$_SESSION[ERP_SESS_ID]'");
                                  $count_completedo = mysqli_num_rows($sql_count_completedo);
                                  ?>
                               <li><a href="#tab_default4" data-toggle="tab">Completed &nbsp;&nbsp;&nbsp;( <?php echo  $count_completedo ;?> )</a></li>
                               <?php }
                                  ?>
                            </ul>
                            <?php 
                               //code to check attendance processing of a month.....start
                                 $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`mstr_emp_id` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
                                   $chkattmnthrw = mysqli_num_rows($chkattmnth);
                                   $chkattmnthrs = mysqli_fetch_object($chkattmnth);
                                  if($chkattmnthrw >0)
                                     {
                                       $ldt =  $chkattmnthrs->dater;
                                      }
                                   else
                                      { 
                                        $ldt = '2020-12-31';
                                       }
                                
                               ?>
                            <div class="tab-content">
                               <div class="tab-pane fade in active" id="tab_default1">
                                  <div class="table-responsive">
                                     <table class="table table-striped table-hover table-bordered tbla">
                                        <thead>
                                           <tr>
                                              <th class="text-center">SL.NO.</th>
                                              <th class="text-center">NAME</th>
                                              <th class="text-center">LOCATION</th>
                                              <th class="text-center">REQ NO.</th>
                                              <th class="text-center">REQ DATE</th>
                                              <th class="text-center">START DATE</th>
                                              <th class="text-center">END DATE</th>
                                              <!--<th>NO. OF LV DURATION</th> 
                                                 <th>NO. OF AAPLY LV</th>  -->
                                              <th class="text-center">STATUS</th>
                                              <th class="text-center">Operation</th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <?php
                                              $z = 1;
                                              $sql_ftchat = mysqli_query($con,"SELECT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y WHERE  x.lv_app_req=y.req_no  ORDER BY x.id DESC");
                                              while($fetch_listat = mysqli_fetch_object($sql_ftchat)){
                                              //--------------------------------------------------Fetching full name and location name.
                                              $eidat=$fetch_listat->name;// Here eid means employ's mstr_emp table id.
                                              
                                              $qryat = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidat'");
                                              $resat = mysqli_fetch_object($qryat);
                                              $aat = $resat->mstr_ref_id;
                                              if($aat == 0){
                                              
                                              $ftchfrmsrvcat = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidat'");
                                              $mstrdataat =mysqli_fetch_object($ftchfrmsrvcat);
                                              
                                              } else {
                                              
                                              $ftchfrmsrvcat = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$aat'");
                                              $mstrdataat =mysqli_fetch_object($ftchfrmsrvcat);
                                              
                                              
                                              }
                                              
                                              //query to fetch master data
                                              
                                              ?>
                                           <tr>
                                              <td class="text-center"><?php echo $z;?></td>
                                              <td class="text-center"><?php echo $mstrdataat->fullname;?></td>
                                              <td class="text-center"><?php echo $mstrdataat->lname;?></td>
                                              <td class="text-center"><?php echo $fetch_listat->req_no;?></td>
                                              <td><?php $cdate = $fetch_listat->created_on;
                                                 echo $req_date = date('Y-m-d', strtotime($cdate)); ?></td>
                                              <td><?php echo $fetch_listat->from_date;?></td>
                                              <td><?php echo $fetch_listat->to_date;?></td>
                                              <!--<td><?php echo $fetch_listat->lv_duration;?></td>
                                                 <td><?php echo $fetch_listat->t_lv_apply;?></td> -->
                                              <td class="text-center">
                                                 <?php 
                                                    if($fetch_listat->first == '1'){
                                                               echo "<b style='color:green;'>Approved</b>";
                                                           }
                                                           elseif ($fetch_listat->first == '2') {
                                                               echo "<b style='color:red;'>Rejected</b>";
                                                           }elseif ($fetch_listat->self_cnl_status == '1') {
                                                               echo "<b style='color:red;'>Self Canceled</b>";
                                                           }
                                                           
                                                            elseif($fetch_listat->first == '0' && $fetch_listat->self_cnl_status == '0'){
                                                               echo "<b style='color:orange;'>Pending</b>";
                                                           }
                                                          
                                                    
                                                           ?>
                                              </td>
                                              <td class="text-center" nowrap><a href="leave_cnl_view.php?view_id=<?php echo $fetch_listat->cnl_id;?>&req=<?php echo $fetch_listat->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a></td>
                                           </tr>
                                           <?php $z++;} ?>
                                        </tbody>
                                     </table>
                                  </div>
                               </div>
                               <div class="tab-pane fade in" id="tab_default2">
                                  <div class="table-responsive">
                                     <!----------------------MY Request TAB-------------->       
                                     <table class="table table-striped table-hover table-bordered tblb">
                                        <thead>
                                           <tr>
                                              <th class="text-center">SL.NO.</th>
                                              <th class="text-center">NAME</th>
                                              <th class="text-center">LOCATION</th>
                                              <th class="text-center">REQ NO.</th>
                                              <th class="text-center">REQ DATE</th>
                                              <th class="text-center">START DATE</th>
                                              <th class="text-center">END DATE</th>
                                              <!--<th>NO. OF LV DURATION</th> 
                                                 <th>NO. OF AAPLY LV</th>  -->
                                              <th class="text-center">STATUS</th>
                                              <th class="text-center">Operation</th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <?php
                                              $i = 1;
                                              $sql_ftchmp = mysqli_query($con,"SELECT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status ,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y WHERE  x.lv_app_req=y.req_no AND x.created_by='$_SESSION[ERP_SESS_ID]'  ORDER BY x.id DESC");
                                              while($fetch_listmp = mysqli_fetch_object($sql_ftchmp)){
                                                  //--------------------------------------------------Fetching full name and location name.
                                              $eidmp=$fetch_listmp->name;// Here eid means employ's mstr_emp table id.
                                              
                                              $qrymp = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidmp'");
                                              $resmp = mysqli_fetch_object($qrymp);
                                              $amp = $resmp->mstr_ref_id;
                                              if($amp == 0){
                                              
                                              $ftchfrmsrvcmp = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidmp'");
                                              $mstrdatamp =mysqli_fetch_object($ftchfrmsrvcmp);
                                              
                                              } else {
                                              
                                              $ftchfrmsrvcmp = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$amp'");
                                              $mstrdatamp =mysqli_fetch_object($ftchfrmsrvcmp);
                                              
                                              
                                              }
                                              
                                              //query to fetch master data
                                              
                                              ?>
                                           <tr>
                                              <td style="text-align: center;"><?php echo $i;?></td>
                                              <td style="text-align: center;"><?php echo $mstrdatamp->fullname;?></td>
                                              <td style="text-align: center;"><?php echo $mstrdatamp->lname;?></td>
                                              <td style="text-align: center;"><?php echo $fetch_listmp->req_no;?></td>
                                              <td><?php $cdate = $fetch_listmp->created_on;
                                                 echo $req_date = date('Y-m-d', strtotime($cdate)); ?></td>
                                              <td><?php echo $fetch_listmp->from_date;?></td>
                                              <td><?php echo $fetch_listmp->to_date;?></td>
                                              <!--<td><?php echo $fetch_list->lv_duration;?></td>
                                                 <td><?php echo $fetch_list->t_lv_apply;?></td> -->
                                              <td style="text-align: center;">
                                                 <?php 
                                                    if($fetch_listmp->first == '1'){
                                                               echo "<b style='color:green;'>Approved</b>";
                                                           }elseif ($fetch_listmp->first == '2') {
                                                               echo "<b style='color:red;'>Rejected</b>";
                                                           }elseif ($fetch_listmp->self_cnl_status == '1') {
                                                               echo "<b style='color:red;'>Self Canceled</b>";
                                                           }
                                                           
                                                           elseif($fetch_listmp->first == '0' && $fetch_listmp->reapply_status == '0'){
                                                               echo "<b style='color:orange;'>Pending</b>";
                                                           }
                                                            elseif($fetch_listmp->first == '0' && $fetch_listmp->reapply_status == '1'){
                                                               echo "<b style='color:#06375c;'>ReApply</b>";
                                                           }
                                                           ?>
                                              </td>
                                              <td style="text-align: center;" nowrap>
                                                 <a href="leave_cnl_view.php?view_id=<?php echo $fetch_listmp->cnl_id;?>&req=<?php echo $fetch_listmp->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a> 
                                                 <!-- <?php if($fetch_list->first_approve_status != '2' && $fetch_list->first_approve_status != '1'){?>
                                                    <a href="leave_cancel.php?edit_id=<?php echo $fetch_list->cnl_id;?>"><button  class="btn btn-info btn-xs" style="font-weight: bold;">EDIT</button></a></td>
                                                    <?php }?> -->
                                           </tr>
                                           <?php $i++;} ?>
                                        </tbody>
                                     </table>
                                  </div>
                               </div>
                               <?php 
                                  if(ReportingorNot($con)>0){ ?>
                               <div class="tab-pane fade in" id="tab_default3">
                                  <div class="table-responsive">
                                     <!---------------------pending tab---------------------->        
                                     <table class="table table-striped table-hover table-bordered tblc">
                                        <thead>
                                           <tr>
                                              <th style="text-align: center;">SL.NO.office</th>
                                              <th style="text-align: center;">NAME</th>
                                              <th style="text-align: center;">LOCATION</th>
                                              <th style="text-align: center;">REQ NO.</th>
                                              <th style="text-align: center;">REQ DATE.</th>
                                              <th>START DATE</th>
                                              <th>END DATE</th>
                                              <!-- <th>NO. OF LV DURATION</th> 
                                                 <th>NO. OF AAPLY LV</th> -->
                                              <th style="text-align: center;">Operation</th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <?php
                                              $z = 1;
                                              $sql_ftchpn = mysqli_query($con,"SELECT DISTINCT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y, hr_employee_service_register z WHERE x.lv_app_req=y.req_no AND  x.first_approve_status ='0' AND  x.self_cnl_status !='1' AND y.from_date >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=y.`name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=y.`name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND y.cncl_status NOT IN('2') AND y.srvc_id=z.id AND z.reporting_person='$_SESSION[ERP_SESS_ID]' ORDER BY x.id DESC");
 
                                              
                                              while($fetch_listpn = mysqli_fetch_object($sql_ftchpn)){  
                                              //--------------------------------------------------Fetching full name and location name.
                                              $eidpn=$fetch_listpn->name;// Here eid means employ's mstr_emp table id.
                                              
                                              $qrypn = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidpn'");
                                              $respn = mysqli_fetch_object($qrypn);
                                              $apn = $respn->mstr_ref_id;
                                              if($apn == 0){
                                              
                                              $ftchfrmsrvcpn = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidpn'");
                                              $mstrdatapn =mysqli_fetch_object($ftchfrmsrvcpn);
                                              
                                              } else {
                                              
                                              $ftchfrmsrvcpn = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$apn'");
                                              $mstrdatapn =mysqli_fetch_object($ftchfrmsrvcpn);
                                              
                                              
                                              }
                                              
                                              //query to fetch master data
                                              
                                              ?>
                                           <tr>
                                              <td style="text-align: center;"><?php echo $z;?></td>
                                              <td style="text-align: center;"><?php echo $mstrdatapn->fullname;?></td>
                                              <td style="text-align: center;"><?php echo $mstrdatapn->lname;?></td>
                                              <td style="text-align: center;"><?php echo $fetch_listpn->req_no;?></td>
                                              <td><?php $cdate = $fetch_listpn->created_on;
                                                 echo $req_date = date('Y-m-d', strtotime($cdate)); ?></td>
                                              <td><?php echo $fetch_listpn->from_date;?></td>
                                              <td><?php echo $fetch_listpn->to_date;?></td>
                                              <!-- <td><?php echo $fetch_list->lv_duration;?></td>
                                                 <td><?php echo $fetch_list->t_lv_apply;?></td> -->
                                              <td  style="text-align: center;" nowrap>
                                                 <a href="leave_cnl_view.php?view_id=<?php echo $fetch_listpn->cnl_id;?>&req=<?php echo $fetch_listpn->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                                                 <?php if($fetch_listpn->from_date > $ldt || $fetch_listpn->from_date >= $ldt){ ?>
                                                 <a href="leave_cancel_list.php?approve_id=<?php echo $fetch_listpn->cnl_id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;" onClick="return confirm('Are you sure to Approve?');">Approve</button></a>
                                                 <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch_listpn->cnl_id;?>">Reject</button>
                                                 <?php }else{ ?>
                                                 <a href="#"><button  class="btn btn-primary btn-xs" style="font-weight: bold;" onClick="return confirm('Are you sure to Approve?');" disabled>Approve</button></a>
                                                 <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="" disabled>Reject</button>
                                                 <?php } ?>
                                                 <script>
                                                    $(document).on('click', '#reject<?php echo $fetch_listpn->cnl_id;?>', function(e) {
                                                            swal({
                                                              title: 'Message',
                                                              input: 'textarea',
                                                              inputPlaceholder: 'Please type Your Message',
                                                              showCancelButton: true,
                                                              confirmButtonText: 'Submit',
                                                              showLoaderOnConfirm: true,
                                                              preConfirm: (email) => {
                                                                return new Promise((resolve) => {
                                                                  setTimeout(() => {
                                                                    if (email === 'example@email.com') {
                                                                      swal.showValidationError(
                                                                        'This email is already taken.'
                                                                      )
                                                                    }
                                                                    resolve()
                                                                  }, 2000)
                                                                })
                                                              },
                                                              allowOutsideClick: false
                                                            }).then((result) => {
                                                              if (result.value) {
                                                                
                                                                             var msg = result.value;
                                                                             var rej_id = <?php echo $fetch_listpn->cnl_id;?>;
                                                                            //alert(msg);
                                                                            if(msg != ''){
                                                                                $.ajax({
                                                                                    url:'check_cnl_msg.php',
                                                                                    data:{message:msg,reject_id:rej_id},
                                                                                    type:'POST',
                                                                                    success:function(bat){
                                                                                        var sd = $.trim(bat);
                                                                                        //$('#spid').html(sd);
                                                                                      //alert(sd);
                                                                                    }
                                                    
                                                                                });
                                                                            }
                                                                      
                                                    
                                                                swal({
                                                                  type: 'success',
                                                                  title: "<b style='color:red;'>Leave Cancel Successfully Rejected!</b>",
                                                                  html: 'Your Submitted Message: ' + result.value
                                                                }).then(function() {
                                                                   window.location = "<?php echo SITE_URL; ?>/basic/hr/leave_cancel_list.php";
                                                                  });
                                                    
                                                              }
                                                            });
                                                        });
                                                 </script>
                                              </td>
                                           </tr>
                                           <?php $z++;} ?>
                                        </tbody>
                                     </table>
                                  </div>
                               </div>
                               <div class="tab-pane fade in" id="tab_default4">
                                  <div class="table-responsive">
                                     <!--------------------------------Completed table--------------------->          
                                     <table class="table table-striped table-hover table-bordered " id="tbl" >
                                        <thead>
                                           <tr>
                                              <th style="text-align: center;">SL.NO.office</th>
                                              <th style="text-align: center;">NAME</th>
                                              <th style="text-align: center;">LOCATION</th>
                                              <th style="text-align: center;">REQ NO.</th>
                                              <th style="text-align: center;">REQ DATE</th>
                                              <th>START DATE</th>
                                              <th>END DATE</th>
                                              <!--<th>NO. OF LV DURATION</th> 
                                                 <th>NO. OF AAPLY LV</th>  -->
                                              <th style="text-align: center;">STATUS</th>
                                              <th style="text-align: center;">Operation</th>
                                           </tr>
                                        </thead>
                                        <tbody>
                                           <?php
                                              $z = 1;
                                              
                                              $sql_ftch_cm = mysqli_query($con,"SELECT DISTINCT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first,y.cncl_status FROM hr_leave_cancel x,hr_leave_app y, hr_employee_service_register z WHERE  x.lv_app_req=y.req_no AND x.first_approve_status !='0' AND y.cncl_status!='2' AND y.srvc_id-z.id AND z.reporting_person='$_SESSION[ERP_SESS_ID]' ORDER BY x.id DESC");
                                              while($fetch_list_cm = mysqli_fetch_object($sql_ftch_cm)){
                                              //--------------------------------------------------Fetching full name and location name.
                                              $eidcm=$fetch_list_cm->name;// Here eid means employ's mstr_emp table id.
                                              
                                              $qrycm = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidcm'");
                                              $rescm = mysqli_fetch_object($qrycm);
                                              $acm = $rescm->mstr_ref_id;
                                              if($acm == 0){
                                              
                                              $ftchfrmsrvccm = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidcm'");
                                              $mstrdatacm =mysqli_fetch_object($ftchfrmsrvccm);
                                              
                                              } else {
                                              
                                              $ftchfrmsrvccm = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$acm'");
                                              $mstrdatacm =mysqli_fetch_object($ftchfrmsrvccm);
                                              
                                              
                                              }
                                              
                                              //query to fetch master data
                                              
                                              ?>
                                           <tr>
                                              <td style="text-align: center;"><?php echo $z;?></td>
                                              <td style="text-align: center;"><?php echo $mstrdatacm->fullname;?></td>
                                              <td style="text-align: center;"><?php echo $mstrdatacm->lname;?></td>
                                              <td style="text-align: center;"><?php echo $fetch_list_cm->req_no;?></td>
                                              <td><?php $cdate = $fetch_list_cm->created_on;
                                                 echo $req_date = date('Y-m-d', strtotime($cdate)); ?></td>
                                              <td><?php echo $fetch_list_cm->from_date;?></td>
                                              <td><?php echo $fetch_list_cm->to_date;?></td>
                                              <!-- <td><?php echo $fetch_list_cm->lv_duration;?></td>
                                                 <td><?php echo $fetch_list_cm->t_lv_apply;?></td> -->
                                              <td style="text-align: center;">
                                                 <?php 
                                                    if($fetch_list_cm->first == '1'){
                                                               echo "<b style='color:green;'>Approved</b>";
                                                           }
                                                    elseif ($fetch_list_cm->first == '2') {
                                                               echo "<b style='color:red;'>Rejected</b>";
                                                           }
                                                     elseif ($fetch_list_cm->first == '0' && $fetch_list_cm->cncl_status == '2' ) {
                                                               echo "<b style='color:red;'>Auto Cancelled</b>";
                                                           }
                                                           
                                                           // elseif($fetch_list_cm->first == '0'){
                                                           //     echo "<b style='color:orange;'>Pending</b>";
                                                           // }
                                                           //  elseif($fetch_list_cm->first == '0' && $fetch_list->reapply_status == '1'){
                                                           //     echo "<b style='color:#06375c;'>ReApply</b>";
                                                           // }
                                                    
                                                           ?>
                                              </td>
                                              <td style="text-align: center;" nowrap>
                                                 <a href="leave_cnl_view.php?view_id=<?php echo $fetch_list_cm->cnl_id;?>&req=<?php echo $fetch_list_cm->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                                                 <!-- <?php if($fetch_list_cm->first != '2'){ ?>
                                                    <a href="leave_apply_list.php?reapply_id=<?php echo $fetch_list_cm->id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">ReApply</button></a>
                                                    <?php } ?> -->
                                              </td>
                                           </tr>
                                           <?php $z++;} ?>
                                        </tbody>
                                     </table>
                                  </div>
                               </div>
                               <?php }
                                  ?>
                            </div>
                         </div>
                         <!-- /.panel-body -->
                      </div>
                      <!-- /.panel -->
                   </div>  
                </div>
            </select>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <script>
         <?php
            if(isset($_GET['approve_id'])){
            ?>
           $(document).ready(function(){
          // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
                 //setTimeout(2000); 
         swal("LEAVE CANCEL!", "Approved!", "success").then(function() {
             window.location = "leave_cancel_list.php";
         });
         
         });
         <?php } ?>
      </script>
      <script>
         $(document).ready(function() { 
          
           $('.tbla').DataTable();
             $('.tblb').DataTable();
             $('.tblc').DataTable();
              $('#tbl').DataTable();
         });
      </script>
   </body>
</html>