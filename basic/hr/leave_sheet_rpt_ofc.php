<?php //require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['leave_report']))
{
$filename = "leave_report_sheet.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Emp Name","Emp Code","Location","Date of Join","Leave Start Month","Leave for Months","Leave Balance Previous Yr.","Leave Available Current Yr.","OD Leave","Total Leave as on Date","Halfday","Fullday","Additional off","Leave Taken as on Date","Leave Balance as on Date");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
  
$result = mysqli_query($con,"SELECT w.*, x.lname FROM `hr_employee_service_register` w, `hr_location` x WHERE x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`appointed_for` ='Office' AND w.`status`='1' ORDER BY w.id DESC");

// While loop to fetch the records
while($fetchp = mysqli_fetch_object($result))
	{
		
				$entry_dt = $fetchp->entrydt;
				    //echo $entry_dt;
				    $id = $fetchp->id;
					//echo $id;
					
					$ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1 offset 1");
				    //echo "select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1 offset 1";
					$resltdt = mysqli_fetch_object($ftchdt);
					
					$ref_id_chk = $fetchp->ref_id;
					if($ref_id_chk == 0){
					$emp_id = $fetchp->emp_name; 
					//echo $emp_id;
					} else{
					  $ftchqry = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE mstr_ref_id='$ref_id_chk'");
					  $ftchres = mysqli_fetch_object($ftchqry);
					  $emp_id = $ftchres->id;
					}
					$a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
				    $res1 = mysqli_fetch_object($a1);
					$a = date("d-m-Y", strtotime ($fetchp->date_of_joining ."+90 days"));
					//echo $a."hh";
					$strt_dt = strtotime($res1->strated_from);
				    $strt_dt1 = date("d-m-Y", $strt_dt);
					$current_dt = date('d-m-Y');
					//echo $strt_dt1."here is the data";
					$jd = $fetchp->date_of_joining;
					if(isset($resltdt->strated_from)){
							//echo $resltdt->strated_from."<br>";
							$prv_strt_yr = $resltdt->strated_from;
						} 
						else {
							$prv_strt_yr = '0000-00-00';
						}
                        //echo $prv_strt_yr;
						$gt_year1 = date('Y', strtotime($prv_strt_yr))."<br>";
						//echo $gt_year;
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
						//$c = strtotime($effectiveDate1);
						//echo $c;
						//echo $effectiveDate3;
						$date_format1 = date("d-m-Y", $effectiveDate1);
						//echo $date_format1;
						$strt_yr_dt = $res1->strated_from;
						$gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate1));
						$gt_mnth = date('m', strtotime($gt_prv_mnth));
					// echo $date_format1."hi smit";
					$gt_prv_dt = mysqli_query($con,"SELECT `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date)='$gt_mnth' ORDER BY `per_month_1st_date`");
					//echo "SELECT `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date)='$gt_mnth' ORDER BY `per_month_1st_date`";	
					//echo "SELECT `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date)='$gt_mnth' ORDER BY `per_month_1st_date`";
					$cnt_res1 = mysqli_num_rows($gt_prv_dt); 
				   //parameters calculation start....
					$sql = mysqli_query($con,"SELECT x.`strated_from`, y.`per_month` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
					$res = mysqli_fetch_object($sql);
					
					$dt = $res->strated_from;
					$effectiveDate = strtotime("+12 months", strtotime($dt));
					$time = date("d-m-Y", $effectiveDate);
					
					$cdate = date("d-m-Y");
					//echo $cdate;
					$gt_mnth=date('m', strtotime($cdate));
					//echo $gt_mnth;
					if($gt_mnth<=3) {
					$gt_yearzz = date('Y', strtotime($cdate));
					$gt_year=$gt_yearzz-1;
					}else{
					$gt_year=date('Y', strtotime($cdate));	
					}
					$gt_date = $gt_year."-04-01";
					
					$act_strt_date = date("d-m-Y",strtotime($gt_date));
					
					//echo $act_strt_date;
					
					$gt_year = date('Y', strtotime($act_strt_date))."<br>";
					//echo $gt_year;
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
						//echo $date1 ."<br>";
						//echo $a . "<br>";
						$date2 = $a;
						
						$ts1 = $date1;
						$ts2 = $date2;

						$year1 = date('Y', strtotime($ts1));
						$year2 = date('Y', strtotime($ts2));
						
						//echo $year1;
						//echo $year2;
						 
						$month1 = date('m', strtotime($ts1));
						$month2 = date('m', strtotime($ts2));
						
						//echo $month1;
						//echo $month2;

						$diff11 = (($year1 - $year2) * 12) + ($month1 - $month2);
						//echo $diff;	
					}
					else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00'){
						//echo "high";
						$date1 = date('d-m-Y');
						//echo $date1 ."<br>";
						//echo $a . "<br>";
						//$date2 = date("d-m-Y", strtotime($fetchp->date_of_joining));
						$date2 = $a;
						//echo $date2;
						$ts1 = $date1;
						$ts2 = $date2;

						$year1 = date('Y', strtotime($ts1));
						$year2 = date('Y', strtotime($ts2));
						
						//echo $year1;
						//echo $year2;
						 
						$month1 = date('m', strtotime($ts1));
						$month2 = date('m', strtotime($ts2));
						
						//echo $month1;
						//echo $month2;

						$diff11 = (($year1 - $year2) * 12) + ($month1 - $month2);
						//echo $diff;
						//echo "yooo";
					}
					else if((strtotime($current_dt) < strtotime($a))){
					$diff11 = "Yet to reach leave start date";
					}
					else if(($cnt_res1<1) && ($entry_dt == '0000-00-00') && ((strtotime($jd))<(strtotime($strt_dt1)))){ 
						//echo "check123";
						$diff11 = "Please Enter Leave Balance...";
						//echo $opening_blnc;
				    }
					else if(($cnt_res1>0) && (strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))) { //If start date is greater than previous end date that is = next year
						$date1 = date("d-m-Y");
						$date2 = $strt_dt1;
					    $ts1 = $date1;
						$ts2 = $date2;

						$year1 = date('Y', strtotime($ts1));
						$year2 = date('Y', strtotime($ts2));
						
						//echo "hi";
						//echo $year1;
						//echo $year2;
						 
						$month1 = date('m', strtotime($ts1));
						$month2 = date('m', strtotime($ts2));
						
						//echo $month1;
						//echo $month2;

						$diff11 = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
						//echo $diff11;	
					}
					else if(strtotime($a) < strtotime($strt_dt1) || $entry_dt != '0000-00-00'){
						$date1 = date("d-m-Y");
						$date2 = $entry_dt;
						
						$ts1 = $date1;
						$ts2 = $date2;

						$year1 = date('Y', strtotime($ts1));
						$year2 = date('Y', strtotime($ts2));
						
						//echo $year1;
						//echo $year2;
						 
						$month1 = date('m', strtotime($ts1));
						$month2 = date('m', strtotime($ts2));
						
						//echo $month1;
						//echo $month2;

						$diff11 = (($year1 - $year2) * 12) + ($month1 - $month2);
						//echo $diff11;
					}
						
					else if(($entry_dt != '0000-00-00') && ($mnth_yr_cdt1 == $mnth_yr_cdt2)){
						$diff11=0;
						//echo $lv_per_mnth;	
						}
					
					/*else {
						$date1 = date("d-m-Y");
						$date2 = $strt_dt1;
					    $ts1 = $date1;
						$ts2 = $date2;

						$year1 = date('Y', strtotime($ts1));
						$year2 = date('Y', strtotime($ts2));
						
						//echo "hi";
						//echo $year1;
						//echo $year2;
						 
						$month1 = date('m', strtotime($ts1));
						$month2 = date('m', strtotime($ts2));
						
						//echo $month1;
						//echo $month2;

						$diff11 = ((($year1 - $year2) * 12) + ($month1 - $month2)+1);
						//echo $diff;	
					}*/
					//..............calculation for 'Leave for Months' end........................................................//
					
					//leave per month start...
					$qry = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
					$qry_res = mysqli_fetch_object($qry);
					$lv_pr_mnth = $qry_res->per_month;
					//echo $lv_pr_mnth;
					//leave per month end....
					//..............calculation for 'Leave Balance previous year' start...........................................//
					    $lv_blnc = $fetchp->lv_blnc;
						$current_dt = date('d-m-Y');
						$ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1 offset 1");
						//echo "select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1 offset 1";
						$resltdt = mysqli_fetch_object($ftchdt);
						//$resd = mysqli_num_rows($ftchdt);
						//$prv_strt_yr = $resltdt->strated_from;
						if (isset($resltdt->strated_from)){
							//echo $resltdt->strated_from."<br>";
							
							//echo "hey";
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
						//echo $effectiveDate3;
						$gtmnth = date('m', strtotime($effectiveDate3));
						
					$current_dt = date("d-m-Y");
					$ftch_qry11 = mysqli_query($con,"SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' ORDER BY `per_month_1st_date` desc LIMIT 1"); //match with id $empid
			    
					//echo "SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' ORDER BY `per_month_1st_date` desc LIMIT 1";
					$cnt_res = mysqli_num_rows($ftch_qry11);
					
				   if(($cnt_res1=='0') && ($entry_dt != '0000-00-00')){ //if leave start date is less than year then opening balance will be available
						//echo "check123";
						$opening_blnc = $lv_blnc;
						//echo $opening_blnc;
				    }
				
				   
				   else if(strtotime($current_dt) < strtotime($jd)){
					$opening_blnc=0;
					$opening_blnc1=0;
					//echo $opening_blnc1;
				   }
				else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && ($entry_dt == '0000-00-00')){
					//$opening_blnc=0;
					$query_date = ($jd);
					$get_dt = date('01-m-Y', strtotime($query_date));
					
					
					$days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
					//echo $days_between;
					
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
					
					//echo $year1;
					//echo $year2;
					 
					$month1 = date('m', strtotime($ts1));
					$month2 = date('m', strtotime($ts2));
					
					//echo $month1;
					//echo $month2;

					//$diff1 = (($year1 - $year2) * 12) + ($month1 - $month2)+1; //+1 as per xl consideration and to consider both start month and end month in calculation.
					$diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
					//echo $diff;
					$opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;
					//$opening_blnc =  ($diff*($res1->per_month))-$deduct_lv;
					$opening_blnc = 0;
					//echo $opening_blnc1;
				}
				else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($jd)>=strtotime($prv_strt_yr)) && (strtotime($jd)<=strtotime($effectiveDate3)))){
					$query_date = ($jd);
					$get_dt = date('01-m-Y', strtotime($query_date));
					$days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
					//echo "hello world";
					//$opening_blnc=11;
					//$opening=12;
					//echo $days_between;
					//echo $dt_of_join;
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
					

					//$diff1 = (($year1 - $year2) * 12) + ($month1 - $month2)+1; //+1 as per xl consideration and to consider both start month and end month in calculation.
					$diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
					//echo $diff;
					$opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;
					//$opening_blnc =  ($diff*($res1->per_month))-$deduct_lv;
					
					$prv_yr_end_dt = $effectiveDate1;
					$effective_yr = date('d-m-Y',$effectiveDate1);
					$joining_dt = $doj->date_of_joining;
					//echo $joining_dt;
					//echo $ff;
					//$opening_blnc = 8;
					//echo "www";
					//echo $opening_blnc1;
				//To calculate ob to show for calculating in detailsheet...
				    $query_date = ($joining_dt);
					$get_dt = date('01-m-Y', strtotime($query_date));
					$days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
					//echo $days_between;
					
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
					
					//$diff1 = (($year1 - $year2) * 12) + ($month1 - $month2)+1; //+1 as per xl consideration and to consider both start month and end month in calculation.
					$diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
					//echo $diff;
					$opening_blnc = ($diff*($res1->per_month))-$deduct_lv;
				//To calculate ob to show for calculating in detailsheet...
							
				}
				else if((strtotime($current_dt) < strtotime($a))){
					$opening_blnc=0;
					//echo $opening_blnc;
					//echo "dfdf";
				}
				else if(($cnt_res1<1) && ($entry_dt == '0000-00-00') && ((strtotime($jd))<(strtotime($strt_dt1)))){ 
						//echo "check123";
						$opening_blnc = "Please Enter Leave Balance...";
						//echo $opening_blnc;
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
					//echo $ob;
					} else {
						$ob = 0;
					}
					
					$gt_yr = date("Y")-1;
					$chk_qry1t = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$emp_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$prv_mnth' AND YEAR(a.`leave_date`)= '$gt_yr' order by `leave_date` desc");
						$chk_res1t = mysqli_fetch_assoc($chk_qry1t);
						
						$chk_qry2t = mysqli_query($con,"SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND b.`created_by` = '$emp_id' AND a.cancel_status='0' AND MONTH(a.`dated`) = '$prv_mnth' AND YEAR(a.`dated`)='$gt_yr' order by `dated` desc");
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
						//echo "ghghii";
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
					  
				 
						 
						if($fetchp->ref_id != 0){
						$a1 = $fetchp->emp_name; 
						} else{
							$ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id='$fetchp->emp_name'");
							$ftchres = mysqli_fetch_object($ftchqry);
							$a1 = $ftchres->fullname;
						}
						
						 $b = $fetchp->employee_id;
						 $c = $fetchp->lname; 
						
						 $d = $fetchp->date_of_joining;
						
						
						 $e = date ("Y-m-d", strtotime ($fetchp->date_of_joining ."+90 days"));
						
						
						//leave for months i.e number of months of current year
						$f  = $diff11;
						
						

						if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && ($entry_dt == '0000-00-00')){
						  $g = $opening_blnc1;
						}
						else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($jd)>=strtotime($prv_strt_yr)) && (strtotime($jd)<=strtotime($effectiveDate3)))){
						  $g = $opening_blnc1;	
						} else {
						$g   = $opening_blnc;
						}
						
						//$g = $opening_blnc;
						
						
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
						$h = $deducted_lv;
						}
						else if(($entry_dt != '0000-00-00') && ($mnth_yr_cdt1 == $mnth_yr_cdt2)){
						$lv_cur_yr=($diff11)*($lv_pr_mnth);
						$h = $lv_cur_yr;	
						}
						else
						{
						$lv_cur_yr = ($diff11)*($lv_pr_mnth);
						$h = $lv_cur_yr;
						}
						
						
						    //od leave...
							$cdate_formated = date("Y-m-d",strtotime($current_date));
							$q4=mysqli_query($con, "SELECT COUNT(a.`leave_type`) as cntval FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND `tl_apprv_cl`='TL Approved' AND `hr_apprv_cl` = 'HR Approved' AND leave_date BETWEEN '$gt_date' AND '$cdate_formated'");
							//echo "SELECT COUNT(a.`leave_type`) as cntval FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND `tl_apprv_cl`='TL Approved' AND `hr_apprv_cl` = 'HR Approved' AND leave_type=1 AND leave_date BETWEEN '$gt_date' AND '$cdate_formated'";
							$q5 = mysqli_query($con, "SELECT COUNT(a.`leave_type`) as halfdcntval FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND `tl_apprv_cl`='TL Approved' AND `hr_apprv_cl` = 'HR Approved' AND leave_type='0.5' AND leave_date BETWEEN '$gt_date' AND '$cdate_formated'");
							$res = mysqli_fetch_assoc($q4);
							$res2 = mysqli_fetch_assoc($q5);
							if (isset($res['cntval'])){
								$lv1 = $res['cntval'];
								//echo $lv1."<br>";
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
						  $i = $lv1-($lv2*(0.5));   
				          //echo $cal_od_lv;
						
						
						//total leave as on date...
						
						if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($jd)>=strtotime($prv_strt_yr)) && (strtotime($jd)<=strtotime($effectiveDate3)))){
						$j = $opening_blnc1+$lv_cur_yr+$i;
						}
						else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && ($entry_dt == '0000-00-00')){
						$j = $opening_blnc1+$lv_cur_yr+$i;
						} else {
						$j = $opening_blnc+$lv_cur_yr+$i;
						}
						
						$a_formated = date("Y-m-d",strtotime($a)); 
						//Half-day leave----considering leave start date as taken current year...start
						$q5=mysqli_query($con, "SELECT COUNT(a.`first_half`) as fsthalf FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.`created_by` = '$emp_id' AND a.`first_half` != ''AND a.dated>='$a_formated' AND a.dated BETWEEN '$gt_date' AND '$cdate_formated'");
						//echo "SELECT COUNT(a.`second_half`) as scndhalf FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.`created_by` = '$emp_id' AND a.dated >= '$a_formated' AND a.`second_half` !='' AND a.dated BETWEEN '$gt_date' AND '$cdate_formated'";
						$q6=mysqli_query($con, "SELECT COUNT(a.`second_half`) as scndhalf FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.`created_by` = '$emp_id' AND a.dated>='$a_formated' AND a.`second_half` !='' AND a.dated BETWEEN '$gt_date' AND '$cdate_formated'");
						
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
						$k = ($gtsthfval + $gtscndhfval);
						$k1 = ($k)*(0.5);
						
						//fullday leave calculation considering from the leave start date...
						$q77=mysqli_query($con, "SELECT COUNT(a.`fullday`) as fdyval FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1'AND a.fullday!='' AND a.cancel_status='0' AND b.`created_by` = '$emp_id' AND a.dated>='$a_formated' AND a.dated BETWEEN '$gt_date' AND '$cdate_formated'");
						//echo "SELECT COUNT(a.`fullday`) FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status='0' AND a.fullday!='' AND b.`created_by` = '$emp_id' AND a.dated>='$a_formated' AND a.dated BETWEEN '$gt_date' AND '$cdate_formated'";
						$fdayres = mysqli_fetch_assoc($q77);
						//echo $res3['fullday'];
						if(isset($fdayres['fdyval'])){
							$l = $fdayres['fdyval'];
						} 
						else{
							$l = 0;
						}
						
						//additional off(directly fetch from attendance form entered by hr considering 1hr early/late leave /per month)
						$m = 1;
						
						//leave taken as on date i.e (halfday leave)+(fullday leave)+(additional off)....
						$n = ($k+$l+$m);
						
						//leave balance left as on date...i.e((total leave as on date) - (leave taken as on date))
						$o = (($j)-($n));
						if($o<1){
							$o1=0;
						}else{
							$o1=$o;
						}
						
						/*$fullname = $EmployeeNameFtch->fullname; // Fetches Employee Name 
						if ( ! empty( $PartMemberFtch->nopartmeb ) ) { $nopartmeb = $PartMemberFtch->nopartmeb ; } else { $nopartmeb = 0 ;} 
						if ( ! empty( $GivenRevwFtch->nogvnrvw ) ) { $nogvnrvw = $GivenRevwFtch->nogvnrvw; } else { $nogvnrvw = 0 ;} */

						$lineData = array($a1, $b, $c, $d, $e, $f, $g, $h, $i, $j, $k1, $l, $m, $n, $o1);

						fputcsv($file,$lineData);
							}

						fclose($file); 


						// Download
						header("Content-Description: File Transfer");
						header("Content-Disposition: attachment; filename=".$filename);
						header("Content-Type: application/csv"); 

						readfile($filename);

						// deleting file
						//unlink($filename);
						exit();
																
						} 
						?>