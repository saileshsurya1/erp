<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- 
   ::Page Nomenclature::
   

   # Module Name: HR Module <Module name for which is it used>
   
   # Page Name: leave_rpt.php <self page name>
   
   # About Page: This page is used for fetching data according to organization and office/project.

   # Creation By: Smita Mishra <who created the page>
   
   # Creation Date: 2021-08-03<page creation date>approx.

   # Modification By: Smita Mishra <who recently modified this page>
   
   # Modification Date: 2021-08-19 <page modification date>

   # Linked Page(s): suryainternational_ofc.php<pages name that link with this page>
   
   # Database Tables: hr_employee_service_register, prj_organisation, mstr_emp<tables name that link with this page>

   -->

   <?php require_once('../new_header.php');?>
<title>Manual Punching Report</title>

      <style>
         #abd:active {
         background: red !important;
         }
         #rdobtn{
         background-color: #1519971f;
         border-radius: 35px;
         text-align: center;
         width: 26%;
         box-shadow: 2px 1px 2px 1px;
         }	
         .yranimate {
         background-color: white;
         animation-name: example;
         animation-duration: 2s;
         }
         @keyframes example {
         from {background-color: lightgrey;}
         to {background-color: #ccc;}
         }
      </style>
      
      <script>
         if ( window.history.replaceState ) {
         window.history.replaceState( null, null, window.location.href );
         }
      </script>		
      <script>
         $(document).ready(function() { 

           startclock ();
         });
         
      </script>
   


   
      <div id="page-wrapper">
          <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3" id="headr">Leave Management Report</h4>
               </div>
            </div>

            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="table-responsive">
                     <table class="table table-striped" id='pro_id' border='2'>
                        <?php $sql = mysqli_query($con,"SELECT x.`strated_from`, y.`per_month` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                           $res = mysqli_fetch_object($sql);
                           
                           $cdate = date("d-m-Y");

                           $gt_mnth=date('m', strtotime($cdate));

                           if($gt_mnth<=3) {
                           
                           $gt_yearzz = date('Y', strtotime($cdate));
                           
                           $gt_year=$gt_yearzz-1;
                           
                           }else{
                           
                           $gt_year=date('Y', strtotime($cdate));	
                           
                           }
                           
                           $gt_date = $gt_year."-04-01";
                           
                           $act_date = date("d-m-Y",strtotime($gt_date));
                           
                           $gt_year = date('Y', strtotime($act_date))."<br>";

                           if((($gt_year+1)%4) == 0){
                           
                           $effectiveDate = strtotime("+365 days", strtotime($act_date));//leap year
                           
                           } else if((($gt_year+1)%4) != 0) {
                           
                           $effectiveDate = strtotime("+364 days", strtotime($act_date));//not a leap year	
                           
                           }

                           ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="strtdate" style="padding-bottom:20px;color:maroon;"><u><b style="font-size:16px;">YEAR START : <?php
                                 echo date("d-m-Y", strtotime($act_date));
                                 
                                 ?>
                                 </b></u>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="strtdate" style="padding-bottom:20px;color:maroon;"><u><b style="font-size:16px;">YEAR END : <?php
                                 echo date("d-m-Y",$effectiveDate);
                                 ?>
                                 </b></u>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="strtdate" style="padding-bottom:20px;color:maroon;"><u><b style="font-size:16px;">LEAVE PER MONTH : <?php echo $res->per_month;?></b></u></div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="strtdate" style="padding-bottom:20px;color:maroon;"><u><b style="font-size:16px;">TODAY'S DATE : <?php echo date('d-m-Y');?></b></u></div>
                           </div>
                        </div>

                        <thead>
                           <tr class="bg-dark">
                              <th>Sl.No</th>
                              <th>Emp Name</th>
                              <th>Emp Code</th>
                              <th>Location</th>
                              <th>Date of Joining</th>
                              <th>Leave Started Month</th>
                              <th>Leave for Months</th>
                              <th>Leave Balance Previous Year</th>
                              <th>Leave Available Current Year</th>
                              <th>OD Leave</th>
                              <th>Total Leave as on Date</th>
                              <th>Halfday Leave</th>
                              <th>Fullday Leave</th>
                              <th>Additional Off</th>
                              <th>Leave Taken as on Date</th>
                              <th>Leave Balance as on Date</th>
                              <th>Operation</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php     
                              $emp_id = $_SESSION['ERP_SESS_ID'];       
                              
                              $result = mysqli_query($con, "SELECT a.* FROM (SELECT l.`lname`, y.`fullname`, z.* FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_location` l WHERE z.`ref_id` = 0 AND z.`emp_name` = y.`id` AND z.`location_id`=l.`id` AND y.`id` = '$emp_id' UNION ALL SELECT l.`lname`, y.`fullname`, z.* FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_location` l WHERE z.`ref_id` <> 0 AND y.`mstr_ref_id` = z.`ref_id` AND z.`location_id`=l.`id` AND y.`id` = '$emp_id') AS a ");
                              
                              	$i=1;
                              
                                   $fetchp=mysqli_fetch_object($result);
                              
                                 ?>
                           <?php
                              $entry_dt = $fetchp->entrydt;
                              
                              $id = $fetchp->id;

                              $mnth_yr_cdt1 = date("m-Y", strtotime($cdate));
                              
                              $mnth_yr_cdt2 = date("m-Y", strtotime($entry_dt));
                              
                              $ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1");
                              
                              $resltdt = mysqli_fetch_object($ftchdt);

                              $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                              
                              $res1 = mysqli_fetch_object($a1);
                              
                              $a = date("d-m-Y", strtotime ($fetchp->date_of_joining ."+90 days"));

                              $strt_dt = strtotime($res1->strated_from);
                              
                              $strt_dt1 = date("d-m-Y", $strt_dt);
                              
                              $current_dt = date('d-m-Y');

                              $jd = $fetchp->date_of_joining;
                              
                              if(isset($resltdt->strated_from)){

                              $prv_strt_yr = $resltdt->strated_from;
                              
                              } 
                              
                              else {
                              
                              $prv_strt_yr = '0000-00-00';
                              
                              }

                              $gt_year1 = date('Y', strtotime($prv_strt_yr))."<br>";

                              if (isset($resltdt->strated_from)){
                              
                              if((($gt_year1+1)%4) == 0){
                              
                              $effectiveDate1 = strtotime("+365 days", strtotime($prv_strt_yr));//leap year
                              
                              } else if((($gt_year1+1)%4) != 0) {
                              
                              $effectiveDate1 = strtotime("+364 days", strtotime($prv_strt_yr));//not a leap year	
                              
                              }
                              
                              }else{
                              
                              $effectiveDate1=0;	
                              
                              }

                              if($effectiveDate1 != '0'){
                              
                              $effectiveDate3 = date('Y-m-d', ($effectiveDate1));
                              
                              } else{
                              
                              $effectiveDate3 = '0000-00-00';
                              
                              }

                              $date_format1 = date("d-m-Y", $effectiveDate1);

                              $strt_yr_dt = $res1->strated_from;
                              
                              $gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate1));
                              
                              $gt_mnth = date('m', strtotime($gt_prv_mnth));

                              $gt_prv_dt = mysqli_query($con,"SELECT `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date)='$gt_mnth' ORDER BY `per_month_1st_date`");

                              $cnt_res1 = mysqli_num_rows($gt_prv_dt); 
                              
                              //parameters calculation start....
                              
                              $sql = mysqli_query($con,"SELECT x.`strated_from`, y.`per_month` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                              
                              $res = mysqli_fetch_object($sql);
                              
                              $dt = $res->strated_from;
                              
                              $effectiveDate = strtotime("+12 months", strtotime($dt));
                              
                              $time = date("d-m-Y", $effectiveDate);
                                
                              $cdate = date("d-m-Y");

                              $gt_mnth=date('m', strtotime($cdate));

                              if($gt_mnth<=3) {
                              
                              $gt_yearzz = date('Y', strtotime($cdate));
                              
                              $gt_year=$gt_yearzz-1;
                              
                              }else{
                              
                              $gt_year=date('Y', strtotime($cdate));	
                              
                              }
                              
                              $gt_date = $gt_year."-04-01";
                              
                              $act_strt_date = date("d-m-Y",strtotime($gt_date));
                              
                              $gt_year = date('Y', strtotime($act_strt_date))."<br>";

                              if((($gt_year+1)%4) == 0){
                              
                              $effectiveDate = strtotime("+365 days", strtotime($act_strt_date));//leap year
                              
                              } else if((($gt_year+1)%4) != 0) {
                              
                              $effectiveDate = strtotime("+364 days", strtotime($act_strt_date));//not a leap year	
                              
                              }
                              
                              $date_format = date("d-m-Y", $effectiveDate);
                              
                              $act_end_date = date("d-m-Y", ($effectiveDate));
                              
                              $current_date = date("d-m-Y");
                              

                              //..........calculation for 'Leave for Months' start............................................................
                              
                              
                              
                              if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($jd)>=strtotime($prv_strt_yr)) && (strtotime($jd)<=strtotime($effectiveDate3)))){
                              
                              $date1 = date('d-m-Y');
                              
                              
                              
                              $date2 = $a;
                              
                              
                              
                              $ts1 = $date1;
                              
                              $ts2 = $date2;

                              $year1 = date('Y', strtotime($ts1));
                              
                              $year2 = date('Y', strtotime($ts2));
                              

                              $month1 = date('m', strtotime($ts1));
                              
                              $month2 = date('m', strtotime($ts2));

                              
                              $diff11 = (($year1 - $year2) * 12) + ($month1 - $month2);

                              }
                              
                              else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00'){
                              
                              
                              
                              $date1 = date('d-m-Y');
                              
                              
                              
                              $date2 = $a;
                              
                              
                              
                              $ts1 = $date1;
                              
                              $ts2 = $date2;
                              
                              
                              
                              $year1 = date('Y', strtotime($ts1));
                              
                              $year2 = date('Y', strtotime($ts2));

                              $month1 = date('m', strtotime($ts1));
                              
                              $month2 = date('m', strtotime($ts2));

                              $diff11 = (($year1 - $year2) * 12) + ($month1 - $month2);

                              }
                              
                              else if((strtotime($current_dt) < strtotime($a))){
                              
                              $diff11 = "<i>Yet to reach leave start date</i>";
                              
                              }
                              
                              else if(($cnt_res1<1) && ($entry_dt == '0000-00-00') && ((strtotime($jd))<(strtotime($strt_dt1)))){ 
                              
                              
                              
                              $diff11 = "<i>Please Enter Leave Balance...</i>";
                              
                              
                              
                              }
                              
                              else if(($cnt_res1>0) && (strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))) { //If start date is greater than previous end date that is = next year
                              
                              $date1 = date("d-m-Y");
                              
                              $date2 = $strt_dt1;
                              
                               $ts1 = $date1;
                              
                              $ts2 = $date2;

                              $year1 = date('Y', strtotime($ts1));
                              
                              $year2 = date('Y', strtotime($ts2));

                              $month1 = date('m', strtotime($ts1));
                              
                              $month2 = date('m', strtotime($ts2));

                              $diff11 = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                              

                              }
                              
                              else if(strtotime($a) < strtotime($strt_dt1) || $entry_dt != '0000-00-00'){
                              
                              $date1 = date("d-m-Y");
                              
                              $date2 = $strt_dt1;

                              $ts1 = $date1;
                              
                              $ts2 = $date2;

                              $year1 = date('Y', strtotime($ts1));
                              
                              $year2 = date('Y', strtotime($ts2));

                              $month1 = date('m', strtotime($ts1));
                              
                              $month2 = date('m', strtotime($ts2));
                              
                              $diff11 = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                              
                              
                              }
                              
                              else if(($entry_dt != '0000-00-00') && ($mnth_yr_cdt1 == $mnth_yr_cdt2)){
                              
                              $diff11=0;
                              
                              //echo $lv_per_mnth;	
                              
                              }
                              

                              //..............calculation for 'Leave for Months' end........................................................//
                              
                              //leave per month start...
                              
                              $qry = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                              
                              $qry_res = mysqli_fetch_object($qry);
                              
                              $lv_pr_mnth = $qry_res->per_month;
                              
                              //leave per month end....
                              
                              //..............calculation for 'Leave Balance previous year' start...........................................//
                              
                               $lv_blnc = $fetchp->lv_blnc;
                              
                              $current_dt = date('d-m-Y');						
                              
                              $ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1");
                              
                              
                              
                              $resltdt = mysqli_fetch_object($ftchdt);
                              
                              
                              
                              if (isset($resltdt->strated_from)){
                              
                              
                              
                              $prv_strt_yr = $resltdt->strated_from;
                              
                              }else{
                              
                              $prv_strt_yr = '0000-00-00';
                              
                              }
                              
                              $gt_year1 = date('Y', strtotime($prv_strt_yr))."<br>";
                              
                              if(isset($resltdt->strated_from)){
                              
                              if((($gt_year1+1)%4)==0){
                              
                              
                              
                              $effectiveDate1 = strtotime("+365 days", strtotime($prv_strt_yr));//leap year
                              
                              } else if((($gt_year1+1)%4) != 0) {
                              
                              $effectiveDate1 = strtotime("+364 days", strtotime($prv_strt_yr));//not a leap year
                              
                                     }
                              
                              }else{
                              
                              $effectiveDate1 = 0;	
                              
                              }
                              
                              
                              if($effectiveDate1 != '0'){
                              
                              $effectiveDate3 = date('Y-m-d', ($effectiveDate1));
                              
                              } else{
                              
                              $effectiveDate3 = '0000-00-00';
                              
                              }

                              $gtmnth = date('m', strtotime($effectiveDate3));
                              

                              $current_dt = date("d-m-Y");
                              
                              $ftch_qry11 = mysqli_query($con,"SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' ORDER BY `per_month_1st_date` desc LIMIT 1"); //match with id $empid
                              
                              $cnt_res = mysqli_num_rows($ftch_qry11);
                              
                              
                              
                              if(($cnt_res1=='0') && ($entry_dt != '0000-00-00')){ //if leave start date is less than year then opening balance will be available

                              $opening_blnc = $lv_blnc;
                              
                              
                              }

                              else if(strtotime($current_dt) < strtotime($a)){
                              
                              $opening_blnc=0;
                              
                              $opening_blnc1=0;
                              
                              
                              
                              }
                              
                              else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && ($entry_dt == '0000-00-00')){
                              
                              
                              
                              $query_date = ($jd);
                              
                              $get_dt = date('01-m-Y', strtotime($query_date));
                              

                              $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);

                              if($days_between >=0 && $days_between <6){
                              
                              $deduct_lv = 0;
                              
                              }
                              
                              else if($days_between >=6 && $days_between < 16){
                              
                              $deduct_lv = 0.5;
                              
                              }
                              
                              else if($days_between >= 16 && $days_between <26 ){
                              
                              $deduct_lv = 1;
                              
                              }
                              
                              else {
                              
                              $deduct_lv = 1.5;
                              
                              }
                              
                              $date1 = $a;
                              
                              $date2 = $jd;
                              
                              
                              
                              $ts1 = $date1;
                              
                              $ts2 = $date2;
                              
                              
                              
                              $year1 = date('Y', strtotime($ts1));
                              
                              $year2 = date('Y', strtotime($ts2));

                              $month1 = date('m', strtotime($ts1));
                              
                              $month2 = date('m', strtotime($ts2));
                              
                              $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;

                              $opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;

                              $opening_blnc = 0;
                              
                              
                              
                              }
                              
                              else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($jd)>=strtotime($prv_strt_yr)) && (strtotime($jd)<=strtotime($effectiveDate3)))){
                              
                              $query_date = ($dt_of_join);
                              
                              $get_dt = date('01-m-Y', strtotime($query_date));
                              
                              $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                              
                              
                              
                              if($days_between >=0 && $days_between <6){
                              
                              $deduct_lv = 0;
                              
                              }
                              
                              else if($days_between >=6 && $days_between < 16){
                              
                              $deduct_lv = 0.5;
                              
                              }
                              
                              else if($days_between >= 16 && $days_between <26 ){
                              
                              $deduct_lv = 1;
                              
                              }
                              
                              else {
                              
                              $deduct_lv = 1.5;
                              
                              }
                              
                              $date1 = $a;
                              
                              $date2 = $jd;
                              
                              
                              
                              $ts1 = $date1;
                              
                              $ts2 = $date2;
                              
                              
                              
                              $year1 = date('Y', strtotime($ts1));
                              
                              $year2 = date('Y', strtotime($ts2));
                              
                              $month1 = date('m', strtotime($ts1));
                              
                              $month2 = date('m', strtotime($ts2));
                              

                              $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                              
                              
                              
                              $opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;

                              $prv_yr_end_dt = $effectiveDate1;
                              
                              $effective_yr = date('d-m-Y',$effectiveDate1);
                              
                              $joining_dt = $doj->date_of_joining;
                              
                              
                              
                              //To calculate ob to show for calculating in detailsheet...
                              
                              $query_date = ($joining_dt);
                              
                              $get_dt = date('01-m-Y', strtotime($query_date));
                              
                              $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                              
                              
                              if($days_between >=0 && $days_between <6){
                              
                              $deduct_lv = 0;
                              
                              }
                              
                              else if($days_between >=6 && $days_between < 16){
                              
                              $deduct_lv = 0.5;
                              
                              }
                              
                              else if($days_between >= 16 && $days_between <26 ){
                              
                              $deduct_lv = 1;
                              
                              }
                              
                              else {
                              
                              $deduct_lv = 1.5;
                              
                              }
                              
                              $date1 = $effective_yr;
                              
                              $date2 = $joining_dt;
                              
                              
                              
                              $ts1 = $date1;
                              
                              $ts2 = $date2;
                              
                              
                              
                              $year1 = date('Y', strtotime($ts1));
                              
                              $year2 = date('Y', strtotime($ts2));
                              
                              
                              
                              $month1 = date('m', strtotime($ts1));
                              
                              $month2 = date('m', strtotime($ts2));
                              

                              $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                              
                              
                              
                              $opening_blnc = ($diff*($res1->per_month))-$deduct_lv;
                              
                              //To calculate ob to show for calculating in detailsheet...
                              
                              }
                              
                              else if((strtotime($current_dt) < strtotime($a))){
                              
                              $opening_blnc=0;
                              
                              }

                              else if(($cnt_res1<1) && ($entry_dt == '0000-00-00') && ((strtotime($jd))<(strtotime($strt_dt1)))){ 
                              
                              $opening_blnc = "<i>Please Enter Leave Balance...</i>";

                              }
                              
                              //to carry forward current prv yr balance to next year....
                              
                              else if(isset($resltdt->strated_from)){
                              
                              if((strtotime($current_dt) > strtotime($effectiveDate1)) && ($cnt_res>0)){ //chk for next session,if current date is greater than end year date...and data row exists......
                              
                                  
                              
                              $gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate));
                              
                              $prv_mnth = date('m', strtotime($gt_prv_mnth));
                              
                              $ftch_ob = mysqli_fetch_object($ftch_qry11);
                              
                              //to fetch opening balance of start date previous month  
                              
                              $dt_qry = mysqli_query($con, "SELECT `monthly_cb` FROM `hr_add_monthly_leave` WHERE emp_id='$id' and month(per_month_1st_date) = '$gtmnth' order by year(per_month_1st_date) desc limit 1 offset 0");
                              
                                 $ftch_dta = mysqli_fetch_object($dt_qry);
                              
                              if(isset($ftch_dta)){
                              
                              $ob = $ftch_dta->monthly_cb;
                              
                              
                              
                              } else {
                              
                              $ob = 0;
                              
                              }
                              
                              
                              
                              $gt_yr = date("Y")-1;
                              
                              $chk_qry1t = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$emp_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$prv_mnth' AND YEAR(a.`leave_date`)= '$gt_yr' order by `leave_date` desc");
                              
                              $chk_res1t = mysqli_fetch_assoc($chk_qry1t);
                              
                              
                              
                              $chk_qry2t = mysqli_query($con,"SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND b.`created_by` = '$emp_id' AND MONTH(a.`dated`) = '$prv_mnth' AND YEAR(a.`dated`)='$gt_yr' order by `dated` desc");
                              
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
                              
                              $fthlt = $ftch2t;
                              
                              }else{
                              
                              $fthlt = 0;
                              
                              }
                              
                              if(isset($ftch3t)){
                              
                              $ftslt = $ftch3t;
                              
                              }else{
                              
                              $ftslt = 0;
                              
                              }
                              
                              if(isset($ftch4t)){
                              
                              $ftfldt = $ftch4t;
                              
                              }else{
                              
                              $ftfldt = 0;
                              
                              }
                              
                              
                              
                              $allt = $fthlt+$ftslt+$ftfldt;
                              
                              if((strtotime($effectiveDate3))>=(strtotime($a))){
                              
                              $opening_blnc = ($ftodt+$ob)-($allt);
                              
                              } else if((strtotime($effectiveDate3))<(strtotime($a))){
                              
                              
                              
                              $opening_blnc = $ftodt+$ob;
                              
                              } 
                              
                              if($opening_blnc<=0){
                              
                              $opening_blnc = 0;
                              
                              }
                              
                              
                              
                              }
                              
                              }
                              
                              else if($entry_dt == '0000-00-00') {
                              
                              $opening_blnc = 0;
                              
                              }
                              
                              //..............calculation for 'Leave Balance previous year' end...................................................//
                              
                              ?>  
                           <tr>
                              <td><?php echo $i; ?></td>
                              <td>
                                 <?php 
                                    echo $fetchp->fullname;
                                    
                                    
                                    
                                    ?>
                              </td>
                              <td>
                                 <?php echo $fetchp->employee_id;?>
                              </td>
                              <td>
                                 <?php echo $fetchp->lname; ?>
                              </td>
                              <td>
                                 <?php
                                    $doj = $fetchp->date_of_joining;
                                    
                                    echo $doj;
                                    
                                    ?>
                              </td>
                              <td>
                                 <?php
                                    $a = date ("Y-m-d", strtotime ($fetchp->date_of_joining ."+90 days"));
                                    
                                    echo $a; 
                                    
                                    ?>
                              </td>
                              <td>
                                 <?php
                                    //leave for months i.e number of months of current year
                                    
                                    echo $diff11;
                                    
                                    ?>
                              </td>
                              <td>
                                 <?php 
                                    if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && ($entry_dt == '0000-00-00')){
                                    
                                      echo $opening_blnc1;
                                    
                                    }
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($jd)>=strtotime($prv_strt_yr)) && (strtotime($jd)<=strtotime($effectiveDate3)))){
                                    
                                      echo $opening_blnc1;	
                                    
                                    } else {
                                    
                                    echo $opening_blnc;
                                    
                                    }
                                    
                                    ?>
                              </td>
                              <td>
                                 <?php
                                    //leave available current year...
                                    
                                    $current_date1 = date("d-m-Y");
                                    
                                    $mnth_yr_cdt1 = date("m-Y", strtotime($current_date1));
                                    
                                    $mnth_yr_cdt2 = date("m-Y", strtotime($entry_dt));
                                    
                                    $query_date = ($jd);
                                    
                                    $get_dt = date('01-m-Y', strtotime($query_date));
                                    
                                    $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                                    
                                    
                                    
                                    if($days_between >=0 && $days_between <6){
                                    
                                    	$deduct_lv = 0;
                                    
                                    }
                                    
                                    else if($days_between >=6 && $days_between < 16){
                                    
                                    	$deduct_lv = 0.5;
                                    
                                    }
                                    
                                    else if($days_between >= 16 && $days_between <26 ){
                                    
                                    	$deduct_lv = 1;
                                    
                                    }
                                    
                                    else {
                                    
                                    	$deduct_lv = 1.5;
                                    
                                    }
                                    
                                    if((strtotime($jd)>=strtotime($strt_dt1) && strtotime($jd)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00'){
                                    
                                    $lv_cur_yr = ($diff11)*($lv_pr_mnth);
                                    
                                    $deducted_lv = ($lv_cur_yr)-($deduct_lv);
                                    
                                    echo $deducted_lv;
                                    
                                    }
                                    
                                    else if(($entry_dt != '0000-00-00') && ($mnth_yr_cdt1 == $mnth_yr_cdt2)){
                                    
                                    $lv_cur_yr=($diff11)*($lv_pr_mnth);
                                    
                                    echo $lv_cur_yr;	
                                    
                                    }
                                    
                                    else{
                                    
                                    $lv_cur_yr = ($diff11)*($lv_pr_mnth);
                                    
                                    echo $lv_cur_yr;
                                    
                                    }
                                    
                                    ?>
                              </td>
                              <td>
                                 <?php 
                                    //od leave...
                                    
                                    $cdate_formated = date("Y-m-d",strtotime($current_date));
                                    
                                    $q4=mysqli_query($con, "SELECT COUNT(a.`leave_type`) as cntval FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND `tl_apprv_cl`='TL Approved' AND `hr_apprv_cl` = 'HR Approved' AND leave_date BETWEEN '$gt_date' AND '$cdate_formated'");
                                    
                                    
                                    
                                    $q5 = mysqli_query($con, "SELECT COUNT(a.`leave_type`) as halfdcntval FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND `tl_apprv_cl`='TL Approved' AND `hr_apprv_cl` = 'HR Approved' AND leave_type='0.5' AND leave_date BETWEEN '$gt_date' AND '$cdate_formated'");
                                    
                                    $res = mysqli_fetch_assoc($q4);
                                    
                                    $res2 = mysqli_fetch_assoc($q5);
                                    
                                    if (isset($res['cntval'])){
                                    
                                    $lv1 = $res['cntval'];
                                    
                                    
                                    
                                    }
                                    
                                    else {
                                    
                                    $lv1 = 0;
                                    
                                    //echo $lv1."<br>";
                                    
                                    }
                                    
                                    
                                    
                                         if(isset($res2['halfdcntval'])){
                                    
                                    $lv2 = $res2['halfdcntval'];
                                    
                                    //echo $lv2."<br>"; 
                                    
                                    }	
                                    
                                    else {
                                    
                                    $lv2 = 0;
                                    
                                    //echo $lv2."<br>";			
                                    
                                    }			
                                    
                                    $cal_od_lv = $lv1-($lv2*(0.5));   
                                    
                                        echo $cal_od_lv;
                                    
                                    ?>
                              </td>
                              <td style="color:red;"><b><i>
                                 <?php
                                    //total leave as on date...
                                    
                                    if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($jd)>=strtotime($prv_strt_yr)) && (strtotime($jd)<=strtotime($effectiveDate3)))){
                                    
                                    $ttl_lv_as_on_dt = $opening_blnc1+$lv_cur_yr+$cal_od_lv;
                                    
                                    }
                                    
                                    else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && ($entry_dt == '0000-00-00')){
                                    
                                    
                                    
                                    echo $ttl_lv_as_on_dt = $opening_blnc1+$lv_cur_yr+$cal_od_lv;
                                    
                                    } else {
                                    
                                    $ttl_lv_as_on_dt = $opening_blnc+$lv_cur_yr+$cal_od_lv;
                                    
                                    }
                                    
                                    echo $ttl_lv_as_on_dt."";
                                    
                                    ?></i></b>
                              </td>
                              <td>
                                 <?php 
                                    //Half-day leave----considering leave start date as taken current year...start						
                                    
                                    $q5=mysqli_query($con, "SELECT COUNT(a.`first_half`) as fsthalf FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.`first_half` != ''AND a.dated>='$a' AND a.dated BETWEEN '$gt_date' AND '$cdate_formated'");
                                    
                                    
                                    
                                    $q6=mysqli_query($con, "SELECT COUNT(a.`second_half`) as scndhalf FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated>='$a' AND a.`second_half` !='' AND a.dated>='$a' AND a.dated BETWEEN '$gt_date' AND '$cdate_formated'");
                                    
                                    
                                    
                                    $lvres = mysqli_fetch_assoc($q5);
                                    
                                    
                                    
                                    $lvres2 = mysqli_fetch_assoc($q6);
                                    
                                    
                                    
                                    if(isset($lvres['fsthalf'])){
                                    
                                    $gtsthfval=$lvres['fsthalf'];
                                    
                                    }
                                    
                                    else{
                                    
                                    $gtsthfval=0;	
                                    
                                    }
                                    
                                    if(isset($lvres2['scndhalf'])){
                                    
                                    $gtscndhfval = $lvres2['scndhalf'];	
                                    
                                    } else{
                                    
                                    $gtscndhfval=0;	
                                    
                                    }
                                    
                                    $fdayhalfdaytotal = ($gtsthfval + $gtscndhfval);
                                    
                                    echo $fdayhalfdaytotal;
                                    
                                    $actualhalfdayval = ($fdayhalfdaytotal)*(0.5);
                                    
                                    
                                    
                                    //Half-day leave--taken current year...end
                                    
                                    ?>
                              </td>
                              <td>
                                 <?php 
                                    //fullday leave calculation considering from the leave start date...
                                    
                                    $q77=mysqli_query($con, "SELECT COUNT(a.`fullday`) as fdyval FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND a.fullday!='' AND b.`created_by` = '$emp_id' AND a.dated>='$a' AND a.dated BETWEEN '$gt_date' AND '$cdate_formated'");
                                    
                                    
                                    
                                    $fdayres = mysqli_fetch_assoc($q77);
                                    
                                    //echo $res3['fullday'];
                                    
                                    if(isset($fdayres['fdyval'])){
                                    
                                    	$getfdayval = $fdayres['fdyval'];
                                    
                                    } 
                                    
                                    else{
                                    
                                    	$getfdayval = 0;
                                    
                                    }
                                    
                                    echo $getfdayval;
                                    
                                    ?>
                              </td>
                              <td>
                                 <?php 
                                    //additional off(directly fetch from attendance form entered by hr considering 1hr early/late leave /per month)
                                    
                                    
                                    
                                    $gt_year = date('Y', strtotime($gt_date));
                                    
                                    $c_year =  date('Y', strtotime($cdate_formated));
                                    
                                    $gt_month = date('m', strtotime($gt_date));
                                    
                                    $c_month = date('m', strtotime($cdate_formated));
                                    
                                    
                                    
                                    $ftchao = mysqli_query($con,"SELECT SUM(`ao`) AS ado FROM `hr_attendance_monthly_details` WHERE `mstr_id`='$emp_id' AND (`pyear` BETWEEN '$gt_year' AND '$c_year' ) AND (`pmonth` BETWEEN '$gt_month' AND '$c_month')");		                 
                                    
                                              $ftchaors = mysqli_fetch_object($ftchao); 
                                    
                                                 
                                    
                                                  if($ftchaors->ado>0)
                                    
                                                  {
                                    
                                                     $addnloff = $ftchaors->ado;
                                    
                                                  }
                                    
                                                  else{
                                    
                                                      $addnloff = 0;
                                    
                                                  }
                                    
                                    echo $addnloff;
                                    
                                    ?>
                              </td>
                              <td style="color:blue;"><b><i>
                                 <?php 
                                    //leave taken as on date i.e (halfday leave)+(fullday leave)+(additional off)....
                                    
                                    $lv_taken_asondt_ttl = ($actualhalfdayval+$getfdayval);
                                    
                                    echo $lv_taken_asondt_ttl;
                                    
                                    ?>
                                 </b></i>
                              </td>
                              <td style="color:green;"><b><i>
                                 <?php 
                                    //leave balance left as on date...i.e((total leave as o date) - (leave taken as on date))

                                    $ftchlb = mysqli_query($con,"SELECT monthly_ob FROM hr_add_monthly_leave WHERE emp_id='$id' AND MONTH(per_month_1st_date) = '$c_month' AND YEAR(per_month_1st_date) = '$c_year'");
                                    
                                                $ftchlbrw = mysqli_num_rows($ftchlb);
                                    
                                                $ftchlbrs = mysqli_fetch_object($ftchlb);
                                    
                                                if($ftchlbrw>0)
                                    
                                                {
                                    
                                                   $lb=$ftchlbrs->monthly_ob;
                                    
                                                }
                                    
                                                else
                                    
                                                {
                                    
                                                    $lb=0;
                                    
                                                }
                                    
                                                $chk_qry1t = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$c_month' AND YEAR(a.`leave_date`) = '$c_year'");
                                    
                                    $chk_res1t = mysqli_fetch_assoc($chk_qry1t);
                                    
                                    
                                    $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`fullday`='fullday') AS z");
                                    
                                    
                                    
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
                                    
                                    
                                    
                                    $allt = $fthlt+$ftslt+$ftfldt;
                                    
                                    
                                    
                                    $avl_blnc1 = ($lb-$allt);
                                    
                                            if($avl_blnc1<=0){
                                    
                                    $avl_blnc1 = 0;
                                    
                                    }
                                    
                                       echo $avl_blnc1;
                                    
                                    ?>
                                 </i></b>
                              </td>
                              <td>
                                 <div style="padding-bottom:2px;"><a onclick="window.open('leave_report_view.php?id=<?php echo $fetchp->id;?>', '_blank', 'location=yes,top=100,left=400,height=550,width=750,scrollbars=yes,status=yes');" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- /.table-responsive -->
            </div>
         </section>
      </div>
         <!-- /page-wrapper -->
   <?php require_once('../new_footer.php'); ?>