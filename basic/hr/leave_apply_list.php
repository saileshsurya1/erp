<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('function.php'); ?>
<?php
   if(isset($_GET['approve_id']))
   {
       //Here approve_id is the id of table hr_leave_app.
       $approve_id = $_GET['approve_id'];
   //if($_SESSION['ERP_SESS_ID'] == '216') {
   
       $sql_updateap = mysqli_query($con,"UPDATE hr_leave_app SET first_approve_status ='1',reapply_status ='0' WHERE id='$approve_id'");
       
       /////////////starting of umesh sir's code.////////////////
       //checking wheather it is eligible for updation or not......
       
       $fetchsdate = mysqli_query($con,"SELECT name, srvc_id, unique_id, from_date FROM hr_leave_app WHERE id='$approve_id'");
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
   
        
       $ftch_qry1 = mysqli_query($con,"SELECT `monthly_cb` FROM `hr_add_monthly_leave` WHERE emp_id='$srvc_id'  AND month(per_month_1st_date)='$attMonth' AND year(per_month_1st_date)='$attYear'  ORDER BY `per_month_1st_date` desc LIMIT 1 ");//match with id $empid
      
         
         $cnt_res = mysqli_num_rows($ftch_qry1);
         
         if($cnt_res>0){
   
          
   
         $ftch_lv_blnc1 = mysqli_fetch_object($ftch_qry1); //if previous data exists get the closing balance of current i.e ob+1.5-(leave taken in that month).
   
         $leave_cb=$ftch_lv_blnc1->monthly_cb;
         /*
         if($lv_duration >= $leave_blnc) { 
               $leave_blncc = $lvpm;
              }
         else { 
               $leave_blncc = $ftch_lv_blnc1->monthly_cb  - $lv_duration;
     
            }*/
             
             if($leave_cb == $lv_duration)
             {
                 $lv_cl=$leave_cb - $lv_duration;
                 $lv_ob=$lv_cl+$lvpm;
             }
             else if($leave_cb < $lv_duration)
             {
                 $lv_cl=0;
                 $lv_ob = ($leave_cb+$lvpm)-$leave_cb;
             }
             else if($leave_cb > $lv_duration)
             {
                 $lv_cl= $leave_cb - $lv_duration;
                 $lv_ob = ($leave_cb+$lvpm)-$lv_duration;
             }
         
   $updt_cb = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_cb`='$lv_cl' WHERE `emp_id`='$srvc_id' AND month(per_month_1st_date)='$attMonth' AND YEAR(per_month_1st_date)='$attYear'");
   
   $updt_cb1 = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$lv_ob' WHERE `emp_id`='$srvc_id' AND `per_month_1st_date`='$ddate'");
   } 
   }
       }//Closing of checking if.
   /////////////ending of umesh sir's code.////////////////
       
      
   //}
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
      <title>Leave Apply List: Suryam Group</title>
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
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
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

      <script>
         $(document).ready(function() { 
           startclock ();
           $('.tbl').DataTable();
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
                     <h4 class="alert-success p-3">Leave Apply</h4>
                  </div>
                  <!-- /.col-lg-12 --><?php if(isset($msg)) { echo "<i style=color:#CB391A;><b>".$msg."</b></i>"; } ?>
               </div>

               <div class="row"> 
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                           <span><button onClick='javascript:location.href="leave_apply.php"' class="btn btn-success btn-xs fw-bolder">RAISE REQUEST</button>
                           </span>
                           <?php if($_SESSION['ERP_SESS_ID'] == '287'){?>
                           <span><button onClick='javascript:location.href="leave_apply.php"' class="btn btn-success btn-xs fw-bolder">Leave Details</button>
                           </span>
                           <?php } ?>
                        </div>
                        <!-- /.panel-heading -->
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
                               
                           ?>
                        <div class="panel-body">    
                           <ul class="nav nav-tabs tabtop" >
                              <?php
                                 $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_leave_app");
                                 $count_all = mysqli_num_rows($sql_count_allreq);
                                 ?>
                              <!--------------------Table for all request------------------->
                              <li class="active"> <a href="#tab_default1" data-toggle="tab">All Requests&nbsp;&nbsp;&nbsp;( <?php echo $count_all;?> )</a></li>
                              <?php
                                 $sql_count_myreq = mysqli_query($con,"SELECT * FROM hr_leave_app WHERE created_by='$_SESSION[ERP_SESS_ID]'");
                                 $count_my = mysqli_num_rows($sql_count_myreq);
                                 ?>
                              <!--------------------Table for my request------------------->
                              <li> <a href="#tab_default2" data-toggle="tab">My Request&nbsp;&nbsp;&nbsp;( <?php echo $count_my;?> )</a></li>
                              <!--------------------Table for Pending AND Completed request.------------------->
                              <?php 
                                 if(ReportingorNot($con)>0){
                                     //Query for count pending request for office employee.
                                         $sql_count_mypendingo = mysqli_query($con,"SELECT * FROM hr_leave_app x, hr_employee_service_register y WHERE x.srvc_id=y.id AND x.first_approve_status='0' AND x.reapply_status='0' AND x.cncl_status NOT IN ('1','2') AND y.reporting_person='$_SESSION[ERP_SESS_ID]'");
                                         $count_mypendingo = mysqli_num_rows($sql_count_mypendingo);?>
                              <li> <a href="#tab_default3" data-toggle="tab">Pending&nbsp;&nbsp;&nbsp;( <?php echo  $count_mypendingo ;?> )</a></li>
                              <?php  
                                 $sql_count_completedo = mysqli_query($con,"SELECT * FROM hr_leave_app x, hr_employee_service_register y  WHERE x.srvc_id=y.id AND (x.first_approve_status='1' OR x.first_approve_status='2') AND y.reporting_person='$_SESSION[ERP_SESS_ID]' ");
                                 $count_completedo = mysqli_num_rows($sql_count_completedo);
                                 ?>
                              <li><a href="#tab_default4" data-toggle="tab">Completed &nbsp;&nbsp;&nbsp;( <?php echo  $count_completedo ;?> )</a></li>
                              <?php } ?>
                           </ul>
                           <div class="tab-content">
                              <div class="tab-pane fade in active" id="tab_default1">
                                 <div class="table-responsive">
                                    <!----------All Request Table---------->
                                    <table class="table table-striped table-hover table-bordered tbl">
                                       <thead>
                                          <tr>
                                             <th>SL.NO.</th>
                                             <th>NAME</th>
                                             <th>LOCATION</th>
                                             <th>REQUEST NO</th>
                                             <th>REQUEST DATE</th>
                                             <th>START DATE</th>
                                             <th>END DATE</th>
                                             <th>NO. OF LV DURATION</th>
                                             <th>NO. OF APPLY LV</th>
                                             <th>STATUS</th>
                                             <th>OPERATION</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $z = 1;
                                             $sql_ftch = mysqli_query($con,"SELECT * FROM hr_leave_app ORDER BY id DESC");
                                             while($fetch_list = mysqli_fetch_object($sql_ftch)){
                                             
                                             //--------------------------Fetching data from emoployee service register.
                                             $eid=$fetch_list->name;// Here eid means employ's mstr_emp table id.
                                             
                                             $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid'");
                                             $res = mysqli_fetch_object($qry);
                                             $a = $res->mstr_ref_id;
                                             if($a == 0){
                                             
                                             $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid'");
                                             $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
                                             
                                             } else {
                                             
                                             $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a'");
                                             $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
                                             
                                             
                                             }
                                             
                                             //query to fetch master data
                                               
                                               
                                               ?>
                                          <tr>
                                             <td><?php echo $z;?></td>
                                             <td><?php echo $mstrdata->fullname;?></td>
                                             <td><?php echo $mstrdata->lname;?></td>
                                             <td><?php echo $fetch_list->req_no; ?></td>
                                             <td><?php $cdate = $fetch_list->created_on;
                                                echo $req_date = date('Y-m-d', strtotime($cdate)); ?></td>
                                             <td><?php echo $fetch_list->from_date;?></td>
                                             <td><?php echo $fetch_list->to_date;?></td>
                                             <td><?php echo $fetch_list->lv_duration;?></td>
                                             <td><?php echo $fetch_list->t_lv_apply;?></td>
                                             <td>
                                                <?php 
                                                   if($fetch_list->first_approve_status == '1'){
                                                              echo "<b style='color:green;'>Approved</b>";
                                                          }else if ($fetch_list->first_approve_status == '2') {
                                                              echo "<b style='color:red;'>Rejected</b>";
                                                          }
                                                          else if($fetch_list->first_approve_status == '0' && $fetch_list->reapply_status == '0' && $fetch_list->cncl_status == '2'){
                                                              echo "<b style='color:red;'>Auto Cancelled</b>";
                                                          }
                                                           else if($fetch_list->first_approve_status == '0' && $fetch_list->reapply_status == '0' && $fetch_list->cncl_status != '1'){
                                                              echo "<b style='color:orange;'>Pending</b>";
                                                          }
                                                          else if($fetch_list->first_approve_status == '0' && $fetch_list->reapply_status == '1'){
                                                              echo "<b style='color:#06375c;'>ReApply</b>";
                                                          }
                                                            else if($fetch_list->first_approve_status == '0' && $fetch_list->cncl_status == '1'){
                                                              echo "<b style='color:red;'>Self Cancelled</b>";
                                                          }
                                                          else if($fetch_list->first_approve_status == '1' && $fetch_list->cncl_status == '1'){
                                                              echo "<b style='color:red;'>Leave Cancelled</b>";
                                                          }
                                                          
                                                          ?>
                                             </td>
                                             <td nowrap><a href="leave_view.php?view_id=<?php echo $fetch_list->id;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a></td>
                                          </tr>
                                          <?php $z++;} ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <div class="tab-pane fade in" id="tab_default2">
                                 <div class="table-responsive">
                                    <!----------------------------------My Request Table------------------------------------->
                                    <table class="table table-striped table-hover table-bordered tbl">
                                       <thead>
                                          <tr>
                                             <th>SL.NO.</th>
                                             <th>NAME</th>
                                             <th>LOCATION</th>
                                             <th>REQUEST NO</th>
                                             <th>REQUEST DATE</th>
                                             <th>START DATE</th>
                                             <th>END DATE</th>
                                             <th>NO. OF LV DURATION</th>
                                             <th>NO. OF APPLY LV</th>
                                             <th>STATUS</th>
                                             <th>OPERATION</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $i = 1;
                                             $sql_ftch2 = mysqli_query($con,"SELECT * FROM hr_leave_app WHERE created_by='$_SESSION[ERP_SESS_ID]' ORDER BY id DESC");
                                             while($fetch_list2 = mysqli_fetch_object($sql_ftch2)){
                                                
                                             //--------------------------Fetching data from emoployee service register.
                                             $eid2=$fetch_list2->name;// Here eid means employ's mstr_emp table id.
                                             
                                             $qry2 = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid2'");
                                             $res2 = mysqli_fetch_object($qry2);
                                             $a2 = $res2->mstr_ref_id;
                                             if($a2 == 0){
                                             
                                             $ftchfrmsrvc2 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid2'");
                                             $mstrdata2 =mysqli_fetch_object($ftchfrmsrvc2);
                                             
                                             } else {
                                             
                                             $ftchfrmsrvc2 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a2'");
                                             $mstrdata2 =mysqli_fetch_object($ftchfrmsrvc2);
                                             
                                             
                                             }
                                             
                                             //query to fetch master data
                                             
                                             ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td><?php echo $mstrdata2->fullname;?></td>
                                             <td><?php echo $mstrdata2->lname;?></td>
                                             <td><?php echo $fetch_list2->req_no; ?></td>
                                             <td><?php $cdatem = $fetch_list2->created_on;
                                                echo $req_datem = date('Y-m-d', strtotime($cdatem)); ?></td>
                                             <td><?php echo $fetch_list2->from_date;?></td>
                                             <td><?php echo $fetch_list2->to_date;?></td>
                                             <td><?php echo $fetch_list2->lv_duration;?></td>
                                             <td><?php echo $fetch_list2->t_lv_apply;?></td>
                                             <td>
                                                <?php 
                                                   if($fetch_list2->first_approve_status == '1'){
                                                              echo "<b style='color:green;'>Approved</b>";
                                                          }else if ($fetch_list2->first_approve_status == '2') {
                                                              echo "<b style='color:red;'>Rejected</b>";
                                                          }
                                                           else if($fetch_list2->first_approve_status == '0' && $fetch_list2->reapply_status == '0' && $fetch_list2->cncl_status == '2'){
                                                              echo "<b style='color:red;'>Auto Cancelled</b>";
                                                          }
                                                          
                                                          else if($fetch_list2->first_approve_status == '0' && $fetch_list2->reapply_status == '0' && $fetch_list2->cncl_status != '1'){
                                                              echo "<b style='color:orange;'>Pending</b>";
                                                          }
                                                           else if($fetch_list2->first_approve_status == '0' && $fetch_list2->reapply_status == '1'){
                                                              echo "<b style='color:#06375c;'>ReApply</b>";
                                                          }
                                                          else if($fetch_list2->first_approve_status == '0' && $fetch_list2->cncl_status == '1'){
                                                              echo "<b style='color:red;'>Self Cancelled</b>";
                                                          }
                                                          else if($fetch_list2->first_approve_status == '1' && $fetch_list2->cncl_status == '1'){
                                                              echo "<b style='color:red;'>Leave Cancelled</b>";
                                                          }
                                                          
                                                          ?>
                                             </td>
                                             <td nowrap><a href="leave_view.php?view_id=<?php echo $fetch_list2->id;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a> 
                                                <?php if($fetch_list2->first_approve_status != '2' && $fetch_list2->first_approve_status != '1' && $fetch_list2->cncl_status != '1'){
                                                   if($fetch_list2->from_date > $ldt || $fetch_list2->from_date >=$ldt){ ?>
                                                <a href="leave_apply.php?edit_id=<?php echo $fetch_list2->id;?>"><button  class="btn btn-info btn-xs" style="font-weight: bold;">EDIT</button></a>
                                                <?php }else{
                                                   ?>
                                                <a href="#"><button  class="btn btn-info btn-xs" style="font-weight: bold;" disabled>EDIT</button></a>
                                                <?php
                                                   }} ?>
                                             </td>
                                          </tr>
                                          <?php $i++;} ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <?php 
                                 if (ReportingorNot($con)>0) { ?>
                              <div class="tab-pane fade in" id="tab_default3">
                                 <div class="table-responsive">
                                    <!----------------------------------Pending Table------------------------------------->
                                    <table class="table table-striped table-hover table-bordered tbl">
                                       <thead>
                                          <tr>
                                             <th>SL.NO.</th>
                                             <th>NAME</th>
                                             <th>LOCATION</th>
                                             <th>REQUEST NO</th>
                                             <th>REQUEST DATE</th>
                                             <th>START DATE</th>
                                             <th>END DATE</th>
                                             <th>NO. OF LV DURATION</th>
                                             <th>NO. OF APPLY LV</th>
                                             <th>OPERATION</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $z = 1;
                                             $sql_ftch3 = mysqli_query($con,"SELECT x.* FROM hr_leave_app x, hr_employee_service_register y WHERE x.srvc_id=y.id AND x.to_date >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND x.first_approve_status='0' AND x.reapply_status ='0' AND x.cncl_status NOT IN ('1','2') AND y.reporting_person='$_SESSION[ERP_SESS_ID]' ORDER BY x.id DESC");
                                             while($fetch_list3 = mysqli_fetch_object($sql_ftch3)){
                                                 //--------------------------Fetching data from emoployee service register.
                                             $eid3=$fetch_list3->name;// Here eid means employ's mstr_emp table id.
                                             
                                             $qry3 = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid3'");
                                             $res3 = mysqli_fetch_object($qry3);
                                             $a3 = $res3->mstr_ref_id;
                                             if($a3 == 0){
                                             
                                             $ftchfrmsrvc3 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid3'");
                                             $mstrdata3 =mysqli_fetch_object($ftchfrmsrvc3);
                                             
                                             } else {
                                             
                                             $ftchfrmsrvc3 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a3'");
                                             $mstrdata3 =mysqli_fetch_object($ftchfrmsrvc3);
                                             
                                             
                                             }
                                             
                                             //query to fetch master data
                                             ?>
                                          <tr>
                                             <td><?php echo $z;?></td>
                                             <td><?php echo $mstrdata3->fullname;?></td>
                                             <td><?php echo $mstrdata3->lname;?></td>
                                             <td><?php echo $fetch_list3->req_no; ?></td>
                                             <td><?php $cdatep = $fetch_list3->created_on;
                                                echo $req_datep = date('Y-m-d', strtotime($cdatep)); ?></td>
                                             <td><?php echo $fetch_list3->from_date;?></td>
                                             <td><?php echo $fetch_list3->to_date;?></td>
                                             <td><?php echo $fetch_list3->lv_duration;?></td>
                                             <td><?php echo $fetch_list3->t_lv_apply;?></td>
                                             <td nowrap>
                                                <a href="leave_view.php?view_id=<?php echo $fetch_list3->id;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                                                
                                                <a href="leave_apply_list.php?approve_id=<?php echo $fetch_list3->id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;" onClick="return confirm('Are you sure to Approve?');"  >Approve</button></a>
                                                <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch_list3->id;?>">Reject</button>
                                                
                                                <script>
                                                   $(document).on('click', '#reject<?php echo $fetch_list3->id;?>', function(e) {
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
                                                                            var rej_id = <?php echo $fetch_list3->id;?>;
                                                                           //alert(msg);
                                                                           if(msg != ''){
                                                                               $.ajax({
                                                                                   url:'check_msg.php',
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
                                                                 title: "<b style='color:red;'>Leave Successfully Rejected!</b>",
                                                                 html: 'Your Submitted Message: ' + result.value,
                                                                   
                                                               }).then(function() {
                                                                  window.location = "<?php echo SITE_URL; ?>/basic/hr/leave_apply_list.php";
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
                                    <!----------------------------------Completed Table------------------------------------->
                                    <table class="table table-striped table-hover table-bordered tbl">
                                       <thead>
                                          <tr>
                                             <th>SL.NO.</th>
                                             <th>NAME</th>
                                             <th>LOCATION</th>
                                             <th>REQUEST NO</th>
                                             <th>REQUEST DATE</th>
                                             <th>START DATE</th>
                                             <th>END DATE</th>
                                             <th>NO. OF LV DURATION</th>
                                             <th>NO. OF APPLY LV</th>
                                             <th>STATUS</th>
                                             <th>OPERATION</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $z = 1;
                                             $sql_ftch_reapply = mysqli_query($con,"SELECT x.* FROM hr_leave_app x, hr_employee_service_register y WHERE x.srvc_id=y.id AND (x.first_approve_status='1' OR x.first_approve_status='2')  AND y.reporting_person='$_SESSION[ERP_SESS_ID]' ORDER BY x.id DESC");
                                             while($fetch_list_reapply = mysqli_fetch_object($sql_ftch_reapply)){
                                                 
                                                  //--------------------------Fetching data from emoployee service register.
                                             $eid4=$fetch_list_reapply->name;// Here eid means employ's mstr_emp table id.
                                             
                                             $qry4 = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid4'");
                                             $res4 = mysqli_fetch_object($qry4);
                                             $a4 = $res4->mstr_ref_id;
                                             if($a4 == 0){
                                             
                                             $ftchfrmsrvc4 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid4'");
                                             $mstrdata4 =mysqli_fetch_object($ftchfrmsrvc4);
                                             
                                             } else {
                                             
                                             $ftchfrmsrvc4 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a4'");
                                             $mstrdata4 =mysqli_fetch_object($ftchfrmsrvc4);
                                             
                                             
                                             }
                                             
                                             //query to fetch master data
                                             ?>
                                          <tr>
                                             <td><?php echo $z;?></td>
                                             <td><?php echo $mstrdata4->fullname;?></td>
                                             <td><?php echo $mstrdata4->lname;?></td>
                                             <td><?php echo $fetch_list_reapply->req_no; ?></td>
                                             <td><?php $cdatec = $fetch_list_reapply->created_on;
                                                echo $req_datec = date('Y-m-d', strtotime($cdatec)); ?></td>
                                             <td><?php echo $fetch_list_reapply->from_date;?></td>
                                             <td><?php echo $fetch_list_reapply->to_date;?></td>
                                             <td><?php echo $fetch_list_reapply->lv_duration;?></td>
                                             <td><?php echo $fetch_list_reapply->t_lv_apply;?></td>
                                             <td>
                                                <?php 
                                                   if($fetch_list_reapply->first_approve_status == '1'){
                                                              echo "<b style='color:green;'>Approved</b>";
                                                          }elseif ($fetch_list_reapply->first_approve_status == '2') {
                                                              echo "<b style='color:red;'>Rejected</b>";
                                                          }
                                                           else if($fetch_list2->first_approve_status == '0' && $fetch_list2->reapply_status == '0' && $fetch_list2->cncl_status == '2'){
                                                              echo "<b style='color:red;'>Auto Cancelled</b>";
                                                          }
                                                          
                                                          elseif($fetch_list_reapply->first_approve_status == '0'){
                                                              echo "<b style='color:orange;'>Pending</b>";
                                                          }
                                                           elseif($fetch_list_reapply->first_approve_status == '0' && $fetch_list->reapply_status == '1'){
                                                              echo "<b style='color:#06375c;'>ReApply</b>";
                                                          }
                                                    
                                                   
                                                          ?>
                                             </td>
                                             <td nowrap>
                                                <a href="leave_view.php?view_id=<?php echo $fetch_list_reapply->id;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                                                <?php //if($fetch_list_reapply->first_approve_status != '2'){ ?>
                                                <!--<a href="leave_apply_list.php?reapply_id=<?php echo $fetch_list_reapply->id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">ReApply</button></a>-->
                                                <?php //} ?>
                                             </td>
                                          </tr>
                                          <?php $z++;} ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <?php }
                                 /*else if($loc_typee == 'project'){
                                       $ftchfrmsrvcsite = mysqli_query($con, "SELECT y.id FROM mstr_emp x, hr_employee_service_register y WHERE x.id=y.emp_name AND y.reporting_person='$sid'");
                                                                 $mstrdatasite =mysqli_num_rows($ftchfrmsrvcsite);
                                 
                                                                 //echo $mstrdatasite;
                                                                  
                                                                     
                                                            if($mstrdatasite>0)
                                                               {?>
                              <div class="tab-pane fade in" id="tab_default3">
                                 <div class="table-responsive">
                                    <!----------------------------------Pending Table------------------------------------->
                                    <table class="table table-striped table-hover table-bordered tbl">
                                       <thead>
                                          <tr>
                                             <th>SL.NO.</th>
                                             <th>NAME</th>
                                             <th>LOCATION</th>
                                             <th>START DATE</th>
                                             <th>END DATE</th>
                                             <th>NO. OF LV DURATION</th>
                                             <th>NO. OF APPLY LV</th>
                                             <th>OPERATION</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $z = 1;
                                                                     
                                             $sql_ftch3 = mysqli_query($con,"SELECT x.* FROM hr_leave_app x, hr_employee_service_register y WHERE x.srvc_id=y.id AND x.first_approve_status='0' AND reapply_status ='0' AND cncl_status !='1' AND y.reporting_person='$sid' ORDER BY x.id DESC");
                                             while($fetch_list3 = mysqli_fetch_object($sql_ftch3)){
                                                 //--------------------------Fetching data from emoployee service register.
                                             $eid3=$fetch_list3->name;// Here eid means employ's mstr_emp table id.
                                             
                                             $qry3 = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid3'");
                                             $res3 = mysqli_fetch_object($qry3);
                                             $a3 = $res3->mstr_ref_id;
                                             if($a3 == 0){
                                             
                                             $ftchfrmsrvc3 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid3'");
                                             $mstrdata3 =mysqli_fetch_object($ftchfrmsrvc3);
                                             
                                             } else {
                                             
                                             $ftchfrmsrvc3 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a3'");
                                             $mstrdata3 =mysqli_fetch_object($ftchfrmsrvc3);
                                             
                                             
                                             }
                                             
                                             //query to fetch master data
                                             ?>
                                          <tr>
                                             <td><?php echo $z;?></td>
                                             <td><?php echo $mstrdata3->fullname;?></td>
                                             <td><?php echo $mstrdata3->lname;?></td>
                                             <td><?php echo $fetch_list3->from_date;?></td>
                                             <td><?php echo $fetch_list3->to_date;?></td>
                                             <td><?php echo $fetch_list3->lv_duration;?></td>
                                             <td><?php echo $fetch_list3->t_lv_apply;?></td>
                                             <td nowrap>
                                                <a href="leave_view.php?view_id=<?php echo $fetch_list3->id;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                                                <a href="leave_apply_list.php?approve_id=<?php echo $fetch_list3->id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">Approve</button></a>
                                                <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch_list3->id;?>">Reject</button>
                                                <script>
                                                   $(document).on('click', '#reject<?php echo $fetch_list3->id;?>', function(e) {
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
                                                                            var rej_id = <?php echo $fetch_list3->id;?>;
                                                                           //alert(msg);
                                                                           if(msg != ''){
                                                                               $.ajax({
                                                                                   url:'check_msg.php',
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
                                                                 title: "<b style='color:red;'>Leave Successfully Rejected!</b>",
                                                                 html: 'Your Submitted Message: ' + result.value
                                                               })
                                                   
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
                                    <!----------------------------------Completed Table------------------------------------->
                                    <table class="table table-striped table-hover table-bordered tbl">
                                       <thead>
                                          <tr>
                                             <th>SL.NO.</th>
                                             <th>NAME</th>
                                             <th>LOCATION</th>
                                             <th>START DATE</th>
                                             <th>END DATE</th>
                                             <th>NO. OF LV DURATION</th>
                                             <th>NO. OF APPLY LV</th>
                                             <th>STATUS</th>
                                             <th>OPERATION</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $z = 1;
                                             $sql_ftch_reapply = mysqli_query($con,"
                                             SELECT x.* FROM hr_leave_app x, hr_employee_service_register y WHERE x.srvc_id=y.id AND first_approve_status='1' OR first_approve_status='2' AND y.reporting_person='$sid' ORDER BY x.id DESC");
                                             while($fetch_list_reapply = mysqli_fetch_object($sql_ftch_reapply)){
                                                 
                                                  //--------------------------Fetching data from emoployee service register.
                                             $eid4=$fetch_list_reapply->name;// Here eid means employ's mstr_emp table id.
                                             
                                             $qry4 = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid4'");
                                             $res4 = mysqli_fetch_object($qry4);
                                             $a4 = $res4->mstr_ref_id;
                                             if($a4 == 0){
                                             
                                             $ftchfrmsrvc4 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid4'");
                                             $mstrdata4 =mysqli_fetch_object($ftchfrmsrvc4);
                                             
                                             } else {
                                             
                                             $ftchfrmsrvc4 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a4'");
                                             $mstrdata4 =mysqli_fetch_object($ftchfrmsrvc4);
                                             
                                             
                                             }
                                             
                                             //query to fetch master data
                                             ?>
                                          <tr>
                                             <td><?php echo $z;?></td>
                                             <td><?php echo $mstrdata4->fullname;?></td>
                                             <td><?php echo $mstrdata4->lname;?></td>
                                             <td><?php echo $fetch_list_reapply->from_date;?></td>
                                             <td><?php echo $fetch_list_reapply->to_date;?></td>
                                             <td><?php echo $fetch_list_reapply->lv_duration;?></td>
                                             <td><?php echo $fetch_list_reapply->t_lv_apply;?></td>
                                             <td>
                                                <?php 
                                                   if($fetch_list_reapply->first_approve_status == '1'){
                                                              echo "<b style='color:green;'>Approved</b>";
                                                          }elseif ($fetch_list_reapply->first_approve_status == '2') {
                                                              echo "<b style='color:red;'>Rejected</b>";
                                                          }
                                                          
                                                          elseif($fetch_list_reapply->first_approve_status == '0'){
                                                              echo "<b style='color:orange;'>Pending</b>";
                                                          }
                                                           elseif($fetch_list_reapply->first_approve_status == '0' && $fetch_list->reapply_status == '1'){
                                                              echo "<b style='color:#06375c;'>ReApply</b>";
                                                          }
                                                   
                                                          ?>
                                             </td>
                                             <td nowrap><a href="leave_view.php?view_id=<?php echo $fetch_list_reapply->id;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                                                <?php if($fetch_list_reapply->first_approve_status != '2'){ ?>
                                                <a href="leave_apply_list.php?reapply_id=<?php echo $fetch_list_reapply->id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">ReApply</button></a>
                                                <?php } ?>
                                             </td>
                                          </tr>
                                          <?php $z++;} ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <?php }
                                 }*/?>
                           </div>
                        </div>
                        <!-- /.panel-body -->
                     </div>
                     <!-- /.panel -->
                  </div>
                  <!-- //Body Ends Here -->      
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
<script>
   <?php
      if($sql_updateap){
      ?>
     $(document).ready(function(){
    // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
           //setTimeout(2000); 
   //swal("LEAVE!", "Approved!", "success");
    swal("LEAVE!", "Apply Successfully Updated!", "success").then(function() {
       window.location = "leave_apply_list.php";
   });
   
   });
   <?php } ?>
</script>