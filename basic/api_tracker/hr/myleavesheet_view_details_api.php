<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once('../attendance_function.php');

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $id = $data->id;
    $sdt = $data->sdt;
    $edt = $data->edt;
    $auth = $data->auth; 
    $yrnw= $data->yrnw;
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();
    $response3=array();
    $response4=array();
    $response5=array();
    $response6=array();
    $response7=array();
    $response8=array();
    $response9=array();
    $response10=array();
    $response11=array();
    $response12=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 



            $query = mysqli_query($con, "SELECT `ref_id`, `emp_name` FROM `hr_employee_service_register` WHERE id='$id'");
            $res = mysqli_fetch_object($query);
          if($res->ref_id != 0){
          $nm = $res->emp_name; 
          } else{
            $ftchqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$res->emp_name'");
            $ftchres = mysqli_fetch_object($ftchqry);
            $nm = $ftchres->fullname;
          }				

          $result5['fullname']= strtoupper($nm);
          array_push($response5,$result5);

          $gt_yr = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
            $dt_res = mysqli_fetch_object($gt_yr);
            $strt_frm = $dt_res->strated_from;
            $gt_mnth = date('m',strtotime($strt_frm));				
            if($gt_mnth=='4'){
                   if($yrnw != ""){
                    $selectyear= $yrnw;
                    }else { 
                    $selectyear='';
                    }
            }else if($gt_mnth=='1') {
                 $selectyear='';
            }
            $result2['select_year']= $selectyear;
            array_push($response2,$result2);
          if($yrnw == ""){ 
                $resultqry = mysqli_query($con,"SELECT w.lv_blnc, w.entrydt, w.lv_start_dt, w.date_of_joining, w.id FROM `hr_employee_service_register` w WHERE w.id = '$id'");	
                $ftch = mysqli_fetch_object($resultqry);
                $lv_blnc = $ftch->lv_blnc;
                $entry_dt = $ftch->entrydt;
                $lv_strt_dt = $ftch->lv_start_dt;
                $dt_of_joining = $ftch->date_of_joining;
                $emp_reg_id = $ftch->id;		
                
                $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                $res1 = mysqli_fetch_object($a1);
                $leavepermonth= $res1->per_month;
            $result4['leave_per_month']=$leavepermonth;
                $strt_dt = strtotime($res1->strated_from);
                $strt_dt1 = date("d-m-Y", $strt_dt);
            $result4['year_start']=$strt_dt1;
                $dt = $res1->strated_from;
                $gt_year = date('Y', strtotime($dt))."<br>";
                //echo $gt_year;
                if((($gt_year+1)%4) == 0){
                $effectiveDate = strtotime("+365 days", strtotime($dt));//leap year
                } else if((($gt_year+1)%4) != 0) {
                $effectiveDate = strtotime("+364 days", strtotime($dt));//not a leap year	
                }
                //$effectiveDate = strtotime("+364 days", strtotime($dt));
                  $date_format = date("d-m-Y", $effectiveDate);
            $result4['year_end']=$date_format;
                $resultqry2 = mysqli_query($con,"SELECT w.date_of_joining, w.ref_id, w.emp_name FROM `hr_employee_service_register` w WHERE w.id = '$id'");
                $doj = mysqli_fetch_object($resultqry2);
                $ref_id_chk = $doj->ref_id;
                if($ref_id_chk == 0){
                    $emp_id = $doj->emp_name; 
                } else{
                      $ftchqry = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE mstr_ref_id='$ref_id_chk'");
                      $ftchres = mysqli_fetch_object($ftchqry);
                      $emp_id = $ftchres->id;
                    }
                $jd = strtotime($doj->date_of_joining); 
                $dt_of_join = date("d-m-Y", $jd);
            $result4['date_of_joining']=$dt_of_join;        
                $a = date ("d-m-Y", strtotime ($doj->date_of_joining ."+90 days"));
            $result4['leave_start_date']=$a;
            $result4['today_date']=date("d-m-Y");
            $result4['empi_id']=$emp_id;

                $current_dt = date('d-m-Y');
                $ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1 offset 1"); //to get the second highest `started_from` date...						
                
                $resltdt = mysqli_fetch_object($ftchdt);						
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
                
                if($cnt_res1<1 && $entry_dt != '0000-00-00'){
                
                  $opening_dt = $entry_dt;
                  $opening_date= $opening_dt;
                }
                
                else if((strtotime($a) >= strtotime($strt_dt1) && strtotime($a) <= strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a))){ //
                //if end year date
                  $opening_dt = $a;
                  $opening_date= $opening_dt;
                }
                
                else if((strtotime($current_dt) < strtotime($a))){
                  $opening_dt = '0000-00-00';
                $opening_date= $opening_dt;
                    }
                
                else if($cnt_res1>0 && strtotime($current_dt)>strtotime($effectiveDate1)){ //check if previous year data exist...for next session
                  
                  $dt_format = date('Y-m-d', strtotime($date_format));
                  $ftch_dta = $dt;
                  $opening_dt = date('Y-m-d', strtotime('-1 day', strtotime($ftch_dta)));
                  $opening_date= $opening_dt;
                  
                }
                else if((strtotime($a) >= strtotime($strt_dt1) && strtotime($a) <= strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= $a)){ //
                //if end year date
                  $opening_dt = $a;
                  $opening_date= $opening_dt;
                }
                else {
                  $opening_dt='0000-00-00';
                  $opening_date= $opening_dt;
                }	
          $result4['opening_date']=$opening_date;

                $current_dt = date('d-m-Y');
                  $ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' order by `strated_from` desc limit 1 offset 1");
                  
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
                if($cnt_res1>0 && strtotime($current_dt)>strtotime($effectiveDate1)){ //check if previous year data exist...for next session
                    
                    $dt = date('Y-m-1', strtotime($effectiveDate3));
                    
                   $dtqry=  "SELECT `monthly_cb` FROM `hr_add_monthly_leave` WHERE `emp_id`='$id' and `per_month_1st_date` = '$dt' order by `per_month_1st_date` DESC LIMIT 1 offset 0";
                $dt_qry = mysqli_query($con,$dtqry);
                $ftch_dta = mysqli_fetch_object($dt_qry);
                    
                    $opening_blnc = $ftch_dta->monthly_cb;
                    $opening_balance= $opening_blnc;
                    
                  }
              else if(($cnt_res1>0) && $entry_dt != '0000-00-00'){ //if leave start date is less than year then opening balance will be entered balance
                  
                  $opening_blnc = $lv_blnc;
                  $opening_balance= $opening_blnc;
              }
              
              else if(strtotime($current_dt) < strtotime($a)){
                $opening_blnc=0;
                $opening_blnc1=0;
                $opening_balance= $opening_blnc1;
              }
              
                else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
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
                $date2 = $dt_of_join;
                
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
                
                $opening_balance= $opening_blnc1;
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
                else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt)) >= strtotime($a)){
                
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
                $date2 = $dt_of_join;
                
                $ts1 = $date1;
                $ts2 = $date2;

                $year1 = date('Y', strtotime($ts1));
                $year2 = date('Y', strtotime($ts2));					
                
                
                $month1 = date('m', strtotime($ts1));
                $month2 = date('m', strtotime($ts2));
                
                
                $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;					
                $opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;					
                $opening_blnc = 0;
                $opening_balance= $opening_blnc1;
              }
              
              //ob for conjuctive sessions........start				
              
              //ob for conjuctive session.........end
              
              else if((strtotime($current_dt) < strtotime($a))){
                $opening_blnc=0;
                $opening_balance= $opening_blnc;
                
              }
              
              //to carry forward current prv yr balance to next year....
              else if(isset($resltdt->strated_from)){
              if((strtotime($current_dt) > strtotime($effectiveDate1)) && ($cnt_res>0)){ //chk for next session,if current date is greater than end year date...and data row exists......
                      
                $gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate));
                $prv_mnth = date('m', strtotime($gt_prv_mnth));
                $ftch_ob = mysqli_fetch_object($ftch_qry11);
                $dt_qry = mysqli_query($con, "SELECT `monthly_ob` FROM `hr_add_monthly_leave` WHERE emp_id='$id' and month(per_month_1st_date) = '$gtmnth' order by year(per_month_1st_date) desc limit 1 offset 0");
                
                $ftch_dta = mysqli_fetch_object($dt_qry);
                if(isset($ftch_dta)){
                $ob = $ftch_dta->monthly_ob;					
                } else {
                  $ob = 0;
                }

                $gt_yr = date("Y")-1;
                $chk_qry1t = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$emp_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$prv_mnth' AND YEAR(a.`leave_date`)= '$gt_yr' order by `leave_date` desc");						
                  $chk_res1t = mysqli_fetch_assoc($chk_qry1t);
                  
                  $chk_qry2t = mysqli_query($con,"SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.cancel_status='0' AND MONTH(a.`dated`) = '$prv_mnth' AND YEAR(a.`dated`)='$gt_yr' order by `dated` desc");						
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
                
                $opening_blnc = ($ftodt+$ob)-($allt); 
                if($opening_blnc<=0){
                  $opening_blnc = 0;
                }
                
                $opening_balance= $opening_blnc;
              }
              }
              
              
                else {
                $opening_blnc = 0;
              }
        $result4['opening_balance']=$opening_balance;

            if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
              $date1 = date('d-m-Y');
                
                $date2 = $a;
                
                $ts1 = $date1;
                $ts2 = $date2;

                $year1 = date('Y', strtotime($ts1));
                $year2 = date('Y', strtotime($ts2));
                
                
                
                $month1 = date('m', strtotime($ts1));
                $month2 = date('m', strtotime($ts2));
                
                

                $diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                $monthasondate= $diff;	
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
                
                

                $diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                $monthasondate= $diff;
              }
              
              else if((strtotime($current_dt) < strtotime($a))){
              $monthasondate= "Yet to reach to Leave start date";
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
                
                

                $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                $monthasondate= $diff;	
              }
              else if(strtotime($a) < strtotime($strt_dt1) || $entry_dt != '0000-00-00'){
                $date1 = date("d-m-Y");
                $date2 = $entry_dt;
                
                $ts1 = $date1;
                $ts2 = $date2;

                $year1 = date('Y', strtotime($ts1));
                $year2 = date('Y', strtotime($ts2));
                
                
                
                $month1 = date('m', strtotime($ts1));
                $month2 = date('m', strtotime($ts2));
                
                

                $diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                $monthasondate= $diff;
              }
        $result4['month_as_on_date']=$monthasondate;

              if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))) {
                $lv_as_on_month = $diff*($res1->per_month);
                      $leave_for_month= $lv_as_on_month;
              }
              else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)))
                
              {
              $lv_as_on_month = $diff*($res1->per_month);
                      $leave_for_month= $lv_as_on_month;	
              }
              
              else if((strtotime($current_dt) < strtotime($a))){
                $leave_for_month= "Yet to reach to Leave start date";
              }
              
              else if((strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))) {
                
              $lv_as_on_month = $diff*($res1->per_month);
                      $leave_for_month= $lv_as_on_month;
              //$leave_for_month= "gfgf";
              }
              
              else if(strtotime($a) < strtotime($strt_dt1)){
                
              $lv_as_on_month = $diff*($res1->per_month);
                      $leave_for_month= $lv_as_on_month;
              }
        $result4['leave_for_month']=$leave_for_month;

              if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                $total_lv = $lv_as_on_month+$opening_blnc;
              $total_leave= $total_lv;
              }
              else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00') {
                
              $total_lv = $lv_as_on_month+$opening_blnc1;
              $total_leave= $total_lv;
              
              }
              
              else if((strtotime($current_dt) < strtotime($a))){
                $total_leave= "Yet to reach to Leave start date";
              }
              
              else if(($cnt_res1>0) && (strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))){
              
              
              
              $total_lv1 = ($lv_as_on_month)+($opening_blnc);//adding ob in purpose of showing in basic information (total leave)
              $total_leave= $total_lv1;
              
              }
              
              else if((strtotime($a) < strtotime($strt_dt1)) || $entry_dt != '0000-00-00') {
              
              $total_lv = $lv_as_on_month+$opening_blnc;
              $total_leave= $total_lv;	
              }
        $result4['total_leave']=$total_leave;
                if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                  $strtdt = $resltdt->strated_from;
                  $gtstrtyr = date('Y', strtotime($strtdt));
                  
                  if((($gtstrtyr+1)%4) == 0){
                  $resdt = strtotime("+365 days", strtotime($strtdt));//leap year
                  } else if((($gtstrtyr+1)%4) != 0) {
                  $resdt = strtotime("+364 days", strtotime($strtdt));//not a leap year	
                  }
                  else{
                  $resdt=0;	
                  }
                  $opening_fr_as_on_dt =date("d-m-Y",($resdt));
                  
                  $leave_cal_as_on_date= $opening_fr_as_on_dt;

                } else {
                $leave_cal_as_on_date= $opening_dt;
                }
        $result4['leave_cal_as_on_date']=$leave_cal_as_on_date;    
        $result4['opening_balance_scnd']=$opening_blnc;    
                $avl_blnc=$opening_blnc;//smita
                $avl_blnc1=$opening_blnc;//smita
                
                $strt_yr_dt = date('Y-m-d',strtotime($strt_dt1));
                $end_yr_dt = date('Y-m-d',strtotime($date_format));
                
                $find_dates_query_qry="SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$id' AND `per_month_1st_date` >= '$strt_yr_dt' AND `per_month_1st_date`<= '$end_yr_dt' order by `per_month_1st_date` asc";
                $find_dates_query = mysqli_query($con,$find_dates_query_qry);
                $p = 0;
                while($row1 = mysqli_fetch_object($find_dates_query)){
                               
                            
                              $ftchao1qry="SELECT x.`ao` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE x.`mstr_id`='$emp_id' AND x.`pyear`='$yr' AND x.`pmonth`='$mnth' AND y.`m_actn` = '1' AND x.`unique_id` = y.`hamd_req_id`";                 
                              $ftchao1 = mysqli_query($con,$ftchao1qry);
                              $ftchaors1 = mysqli_fetch_object($ftchao1); 
                              
                                $ao1 = $ftchaors1->ao;
                                if($ao1 > 0 ){
                                  $result7['leave_date']= $dt;
                                  $result7['additional_od_leave']= 0;
                                  $result7['halfday_leave']= 0;
                                  $result7['full_day_leave']= 0;
                                  $result7['additional_off']= $ao1;
                                  $result7['available_balance']= $avl_blnc = $avl_blnc + $ao1;
                                  array_push($response7,$result7);
                                }
                            $yr = date('Y', strtotime($dt));

                            $mnth = date('m', strtotime($dt));
                            $q1=mysqli_query($con, "SELECT a.`leave_date` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND YEAR(leave_date) = '$yr' AND a.`tl_apprv_cl`= 'TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(leave_date) = '$mnth'");
                            //$q1=mysqli_query($con, "SELECT a.`leave_date` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND YEAR(leave_date) = '$yr' AND a.`tl_apprv_cl`= 'TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(leave_date) = '$mnth' UNION ALL SELECT a.`dated` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.unique_id=b.unique_id AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.created_by = '$emp_id' AND YEAR(dated) = '$yr' AND MONTH(dated) = '$mnth' ORDER BY leave_date asc");
                                $count = mysqli_num_rows($q1);
                              
                            if($count > 0){ 
                              
                              while($row = mysqli_fetch_object($q1)){
                                $result8['leave_date2']= $row->leave_date;
                                    $q4=mysqli_query($con, "SELECT a.`leave_type` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND `tl_apprv_cl`='TL Approved' AND `hr_apprv_cl` = 'HR Approved' AND a.leave_date='$row->leave_date' ORDER BY a.leave_date asc");
                                    $res = mysqli_fetch_assoc($q4);
                                    if (isset($res['leave_type'])){
                                        $lv = $res['leave_type'];
                                      $lv_typ= $lv;
                                    } else {
                                      $lv = 0;
                                      $lv_typ= $lv;
                                    }
                                $result8['additional_od_leave2']= $lv_typ;
                                $result8['halfday_leave2']= 0;
                                $result8['full_day_leave2']= 0;
                                $result8['additional_off2']= 0;
                                      if($avl_blnc<0){ //smita
                                        //$avl_blnc = 0;
                                      }
                                      if($avl_blnc<=0){$avl_blnc=0;}
                                                  $avl_blnc = $avl_blnc+$lv;
                                      $available_balance= $avl_blnc;
                                      $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
                                      $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                                $result8['available_balance2']= $available_balance;
                                array_push($response8,$result8);
                                $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
                                $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                              }
                            }
                              $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $mnth, $yr);
                              $lastDateOfMonth = $yr . '-' . $mnth . '-' . $lastDayOfMonth;
                              $acnvtd = date("Y-m-d", strtotime($a));
                              $today = date("Y-m-d");
                              $q8=mysqli_query($con, "SELECT a.`dated` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.unique_id=b.unique_id AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.created_by = '$emp_id' AND YEAR(dated) = '$yr' AND MONTH(dated) = '$mnth' ORDER BY dated asc");
                              $count8 = mysqli_num_rows($q8);
                              if($count8 > 0){ 
                                $mid_month = false;
                                while($row8 = mysqli_fetch_object($q8)){
                                  $result9['leave_date3']= $row8->dated;
                                  $result8['additional_od_leave3']=0;
                                          $q5=mysqli_query($con, "SELECT a.`fullday`,a.`first_half`, a.`second_half` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row8->dated'");
                                          $res2 = mysqli_fetch_assoc($q5);
                                          if($res2['fullday'] != ''){
                                            $lv1 = 0;
                                          }else if($res2['first_half'] != ''){
                                            $lv1 = 0.5;
                                          }else if($res2['second_half'] != ''){
                                            $lv1 = 0.5;
                                          }else if($res2['second_half'] == ''){
                                            $lv1 = 0;
                                          }else if($res2['first_half'] == ''){
                                            $lv1 = 0;
                                          }else {
                                            $lv1 = 0;
                                          }
                                          $halfday3= $lv1;
                                $result8['halfday_leave3']= $halfday3;
                                            $q6=mysqli_query($con, "SELECT a.`fullday` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row8->dated'");
                                            $res3 = mysqli_fetch_assoc($q6);
                                            if($res3['fullday'] != ''){
                                              $lv2 = 1;
                                              $fullday_leave3= $lv2;
                                            } 
                                            else {
                                              $lv2 = 0;
                                              $fullday_leave3= $lv2;
                                            }
                                $result8['full_day_leave3']= $fullday_leave3;
                                $result7['additional_off3']= 0;
                                            $time = date('i'); // Minutes
                                            $lv_strt = $row8->dated;
                                            $leave_dts = (strtotime($lv_strt));
                                            //echo $lv_strt."<br>";
                                            $acnvtd = date("Y-m-d", strtotime($a));
                                            $leave_start_dt = (strtotime($a));
                                            $gt_cmnth = strtotime($dt); //per month 1st date
                                            $gt_lvstmnth = strtotime($a);//leave start month
                                            $all = $lv1+$lv2+$lv3;
                                            if(strtotime($lv_strt)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && $mid_month == false) {

                                            $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
                                                    if($days_between >=1 && $days_between <6){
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

                                                        $leave_blncc1 = $res1->per_month - $deduct_lv;
                                                      
                                                        if($avl_blnc<=0){$avl_blnc=0;}
                                                        $avl_blnc = $avl_blnc+$leave_blncc1+(4.5)-$all;
                                            $mid_month = true;
                                            }
                                            //if(($leave_dts<$leave_start_dt)){
                                            else if(strtotime($lv_strt) < strtotime($acnvtd)){	
                                            $avl_blnc = ($avl_blnc);
                                            if($avl_blnc<0 && $avl_blnc!='-0.5'){
                                                echo $all;
                                                } else if($avl_blnc == '-0.5') {  
                                                $lvall = '0.5';
                                                echo $lvall;
                                                } else if($avl_blnc == '1'){
                                                $lval3 = '1';
                                                echo $lval3;
                                                }else if($avl_blnc == '0.5'){
                                                  $lval4 = '0.5';
                                                echo $lval4;
                                                }
                                                else {
                                                $val2 = $all;
                                                //echo $val2;
                                                }
                                                if($avl_blnc<=0){$avl_blnc=0;}
                                                $avl_blnc = $avl_blnc-$all;
                                            }//smita
                                            else if(strtotime($lv_strt) >= strtotime($acnvtd)){
                                              $avl_blnc = ($avl_blnc-$all);
                                              $val2 = 0;
                                            } 
                                            $availablebal= $avl_blnc;
                                            $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
                                            $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                                  $result7['available_balance3']= $availablebal;    
                                }
                                if(strtotime($lastDateOfMonth)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && strtotime($today) >= strtotime($acnvtd)  && $mid_month == false) {					
                                  $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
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
                          
                                              $leave_blncc1 = $res1->per_month - $deduct_lv;
                                            
                                              if($avl_blnc<=0){$avl_blnc=0;}
                                              $avl_blnc = $avl_blnc+$leave_blncc1+(4.5);
                                  
                                  }
                            }else if($count8 == '0'){ 
                                    if(strtotime($lastDateOfMonth)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && strtotime($today) >= strtotime($lastDateOfMonth)) {					
                                      $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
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
                              
                                                  $leave_blncc1 = $res1->per_month - $deduct_lv;
                                                
                                                  if($avl_blnc<=0){$avl_blnc=0;}
                                                  $avl_blnc = $avl_blnc+$leave_blncc1+(4.5);
                                      
                                      }
                                $result4['no_leave']="No Leaves has been taken during this Time Period!";
                            }
                                        $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $mnth, $yr);

                                        $lastDateOfMonth = $yr . '-' . $mnth . '-' . $lastDayOfMonth;
                                        

                                        $ftchao = mysqli_query($con,"SELECT x.`ao` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE x.`mstr_id`='$emp_id' AND x.`pyear`='$yr' AND x.`pmonth`='$mnth' AND y.`m_actn` = '1' AND x.`unique_id` = y.`hamd_req_id`");                 
                                                $ftchaors = mysqli_fetch_object($ftchao); 
                                                  $ftchaorw = mysqli_num_rows($ftchao);
                                                  if($ftchaors->ao <= 0 ){
                                                    if($ftchaorw>0)
                                                    {
                                                        $ao = $ftchaors->ao;
                                                    }
                                                    else{
                                                        $ao = 0;
                                                    }
                                                  }
                            $result6['date']= $row1->per_month_1st_date . "<br>"; $dt = $row1->per_month_1st_date;
                            $result6['regular_leave']= $row1->leave_per_month;$avl_blnc+=$row1->leave_per_month;
                            $result6['leavedate_4']= $lastDateOfMonth;                   
                            $result6['additional_od_leave_4']= 0;                   
                            $result6['half_day_leave_4']= 0;                   
                            $result6['full_day_leave_4']= 0;                   
                            $result6['additional_off_4']= $ao;                   
                            $result6['balance_4']= $avl_blnc + $ao;;                   
                            array_push($response6,$result6);
                  $p++; 
                }                      

          }

         if($yrnw != ""){
          $datayr = explode('-',$yrnw,2);
          $year1 = $datayr[0];
          $month1 = '04';
          $day1 = '01';
          $year2 = $datayr[1];
          $month2 = '03';
          $day2 = '31';
          
          $strt_dt_fltr = $year1 . "-" . str_pad($month1, 2, "0", STR_PAD_LEFT) . "-" . str_pad($day1, 2, "0", STR_PAD_LEFT);
          $end_dt_fltr  = $year2 . "-" . str_pad($month2, 2, "0", STR_PAD_LEFT) . "-" . str_pad($day2, 2, "0", STR_PAD_LEFT);
          $result = mysqli_query($con,"SELECT w.lv_blnc, w.entrydt, w.lv_start_dt, w.date_of_joining, w.id FROM `hr_employee_service_register` w WHERE w.id = '$id'");
          $ftch = mysqli_fetch_object($result);
          $lv_blnc = $ftch->lv_blnc;
          $entry_dt = $ftch->entrydt;
          $lv_strt_dt = $ftch->lv_start_dt;
          $dt_of_joining = $ftch->date_of_joining;
          $emp_reg_id = $ftch->id;

                $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE strated_from='$strt_dt_fltr' AND x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                $res1 = mysqli_fetch_object($a1);
                if(isset($res1->per_month)){
                $leavepermonth= $res1->per_month;
                } else {
                $leavepermonth= "No data exists!";
                }
          $result4['leave_per_month']=$leavepermonth;
                if(isset($res1->strated_from)){
                  $strt_dt = strtotime($res1->strated_from);	
                  $strt_dt1 = date("d-m-Y", $strt_dt);
                  $year_start= $strt_dt1;
                  }else {
                  $strt_dt1='00-00-0000';	
                  $year_start= "No data exists!";	
                  }
          $result4['year_start']=$year_start;
                if(isset($res1->strated_from)){
                  $dt = $res1->strated_from;	
                  $gt_year = date('Y', strtotime($dt))."<br>";
                  
                  if((($gt_year+1)%4)==0){//leap year
                  
                  $effectiveDate = strtotime("+365 days", strtotime($dt));//leap year
                  } 
                  else if((($gt_year+1)%4) != 0) { //not a leap year
                  
                  $effectiveDate = strtotime("+364 days", strtotime($dt));//not a leap year	
                  }
                  
                    $date_format = date("d-m-Y", $effectiveDate);
                  $year_end= $date_format;
                  } else {
                    $date_format = '00-00-0000';
                    $year_end= "No data exists!";
                  }
           $result4['year_end']=$year_end;
                    $resultqry5 = mysqli_query($con,"SELECT w.date_of_joining, w.ref_id, w.emp_name FROM `hr_employee_service_register` w WHERE w.id = '$id'");
                    $doj = mysqli_fetch_object($$resultqry5);
                    
                    $ref_id_chk = $doj->ref_id;
                    if($ref_id_chk == 0){
                          $emp_id = $doj->emp_name; 
                          } else{
                            $ftchqry = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE mstr_ref_id='$ref_id_chk'");
                            $ftchres = mysqli_fetch_object($ftchqry);
                            $emp_id = $ftchres->id;
                          }
                    $jd = strtotime($doj->date_of_joining); 
                    $dt_of_join = date("d-m-Y", $jd);
                    $date_of_joining= $dt_of_join;
            $result4['date_of_joining']=$date_of_joining;
                    $a = date ("d-m-Y", strtotime ($doj->date_of_joining ."+90 days"));
            $result4['leave_start_date']=$a;           
            $result4['as_current_date_of_year']=$end_dt_fltr;
                    $current_dt = $end_dt_fltr;
                    $ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `strated_from`<'$strt_dt_fltr' AND `type`='office' order by `strated_from` desc limit 1"); //to get the second highest `started_from` date...
                    
                    $resltdt = mysqli_fetch_object($ftchdt);
                    
                    if(isset($resltdt->strated_from)){
                      
                      $prv_strt_yr = $resltdt->strated_from;
                    } 
                    else {
                      $prv_strt_yr = '0000-00-00';
                    }
                                
                    $gt_year1 = date('Y', strtotime($prv_strt_yr))."<br>";
                    
                    if (isset($resltdt->strated_from)){
                    if((($gt_year1+1)%4)==0){
                    $effectiveDate1 = strtotime("+365 days", strtotime($prv_strt_yr));//leap year
                    } else if((($gt_year1+1)%4) != 0) {
                    $effectiveDate1 = strtotime("+364 days", strtotime($prv_strt_yr));//not a leap year	
                    }
                    }else{
                    $effectiveDate1=0;	
                    }
                    
                    $date_format1 = date("d-m-Y", $effectiveDate1);
                    
                    if(isset($res1->strated_from)){
                    $strt_yr_dt = $res1->strated_from;
                    } else{
                    $strt_yr_dt = '0000-00-00'; 	
                    }
                    
                    $gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate1));
                    $gt_mnth = date('m', strtotime($gt_prv_mnth));
                    $gt_prv_yr11 = date('Y', strtotime($strt_yr_dt));
                    $gt_prv_dt = mysqli_query($con,"SELECT `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date)='$gt_mnth' AND YEAR(per_month_1st_date)='$gt_prv_yr11' order by year(per_month_1st_date) desc");
                    
                    $cnt_res1 = mysqli_num_rows($gt_prv_dt);  
                    
                    if($cnt_res1<1 && $entry_dt != '0000-00-00'){
                    
                      $opening_dt = $entry_dt;
                      $opening_date= $opening_dt;
                    }
                    
                    else if((strtotime($a) >= strtotime($strt_dt1) && strtotime($a) <= strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a))){ //
                    //if end year date
                      $opening_dt = $a;
                      $opening_date= $opening_dt;
                    }
                    
                    else if((strtotime($current_dt) < strtotime($a))){
                      $opening_dt = '0000-00-00';
                    $opening_date= $opening_dt;
                        }
                    
                    else if($cnt_res1>0 && strtotime($current_dt)>strtotime($effectiveDate1)){ //check if previous year data exist...for next session
                      
                      $dt_format = date('Y-m-d', strtotime($date_format));
                      $ftch_dta = $dt;
                      $opening_dt = date('Y-m-d', strtotime('-1 day', strtotime($ftch_dta)));
                      $opening_date= $opening_dt;
                      
                    }
                    else if((strtotime($a) >= strtotime($strt_dt1) && strtotime($a) <= strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= $a)){ //
                    //if end year date
                      $opening_dt = $a;
                      $opening_date= $opening_dt;
                    }
                    else {
                      $opening_dt='0000-00-00';
                      $opening_date= $opening_dt;
                    }
             $result4['opening_date']=$opening_date;
                    $current_dt = $end_dt_fltr;
                    $ftchdt = mysqli_query($con,"select strated_from from `hr_leave_master` WHERE `type`='office' AND `strated_from`<'$strt_dt_fltr' order by `strated_from` desc LIMIT 1");						
                    $resltdt = mysqli_fetch_object($ftchdt);
                    
                    if (isset($resltdt->strated_from)){
                      
                      $prv_strt_yr = $resltdt->strated_from;
                    }else{
                      $prv_strt_yr = '0000-00-00';
                    }
                    
                    $gt_year1 = date('Y', strtotime($prv_strt_yr))."<br>";
                    
                    if (isset($resltdt->strated_from)){
                    if((($gt_year1+1)%4)==0){
                      
                    $effectiveDate1 = strtotime("+365 days", strtotime($prv_strt_yr));//leap year
                    } else if((($gt_year1+1)%4)!=0) {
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
                    
                  $current_dt = $end_dt_fltr;
                  $ftch_qry11 = mysqli_query($con,"SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND (`per_month_1st_date` BETWEEN '$strt_dt_fltr' AND '$end_dt_fltr') ORDER BY `per_month_1st_date` desc LIMIT 1"); //match with id $empid
                  
                  $cnt_res = mysqli_num_rows($ftch_qry11);
                if(($cnt_res1=='0') && $entry_dt != '0000-00-00'){ //if leave start date is less than year then opening balance will be entered balance//echo $strt_dt_fltr."<br>";
                  
                    $opening_blnc = $lv_blnc;
                    $opening_balance= $opening_blnc;
                }
                
                else if(strtotime($current_dt) < strtotime($a)){
                  $opening_blnc=0;
                  $opening_blnc1=0;
                  $opening_balance= $opening_blnc1;
                }
                
                else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                  $query_date = ($dt_of_join);
                  $get_dt = date('01-m-Y', strtotime($query_date));
                  $days_between = ceil(abs(strtotime($query_date) - strtotime($get_dt)) / 86400);
                  
                  if($days_between >=0 && $days_between <6){
                    $deduct_lv = 0;
                  }
                  else if($days_between >=6 && $days_between < 16){
                    $deduct_lv = 0.5;
                  }
                  else if($days_between >= 16 && $days_between <26){
                    $deduct_lv = 1;
                  }
                  else {
                    $deduct_lv = 1.5;
                  }
                  $date1 = $a;
                  $date2 = $dt_of_join;
                  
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
                  
                  $opening_balance= $opening_blnc1;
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
                
                  else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt)) >= strtotime($a)){
                  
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
                  $date2 = $dt_of_join;
                  
                  $ts1 = $date1;
                  $ts2 = $date2;

                  $year1 = date('Y', strtotime($ts1));
                  $year2 = date('Y', strtotime($ts2));
                  
                  
                  
                  $month1 = date('m', strtotime($ts1));
                  $month2 = date('m', strtotime($ts2));
                  
                  

                  
                  $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                  
                  $opening_blnc1 = ($diff*($res1->per_month))-$deduct_lv;
                  
                  $opening_blnc = 0;
                  $opening_balance= $opening_blnc1;
                }
                
                //ob for conjuctive sessions........start
                
                
                //ob for conjuctive session.........end
                
                else if((strtotime($current_dt) < strtotime($a))){
                  $opening_blnc=0;
                  $opening_balance= $opening_blnc;
                  
                }
                
                //to carry forward current prv yr balance to next year....
                else if(isset($resltdt->strated_from)){
                if((strtotime($current_dt) > strtotime($effectiveDate1)) && ($cnt_res>0)){ //chk for next session,if current date is greater than end year date...and data row exists......
                        
                  $gt_prv_mnth = date("Y-m-d", strtotime('-1 month' , $effectiveDate));
                  $prv_mnth = date('m', strtotime($gt_prv_mnth));
                  $ftch_ob = mysqli_fetch_object($ftch_qry11);
                  
                  
                  $get_yr1=date('Y',strtotime($strt_dt_fltr));
                  //to fetch opening balance of start date previous month
                  //$opening_balance=   "SELECT `monthly_ob` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date) = '$gtmnth' AND YEAR(per_month_1st_date)= '$get_yr1' ORDER BY year(per_month_1st_date) desc";
                  $dt_qry = mysqli_query($con, "SELECT `monthly_ob` FROM `hr_add_monthly_leave` WHERE emp_id='$id' AND month(per_month_1st_date) = '$gtmnth' AND YEAR(per_month_1st_date)= '$get_yr1' ORDER BY year(per_month_1st_date) desc");
                                            
                  
                  $ftch_dta = mysqli_fetch_object($dt_qry);
                  if(isset($ftch_dta)){
                  $ob = $ftch_dta->monthly_ob;
                  
                  } else {
                    $ob = 0;
                  }
                  
                  //to fetch opening balance of start date previous month  
                  
                  
                  //get ob of previous month when going to next session.....end--------*---------
                  $get_yr=date('Y',strtotime($strt_dt_fltr));
                  
                  //fetch closing balance of year end date month
                  $chk_qry1t = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$emp_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$prv_mnth' AND YEAR(a.`leave_date`)= '$get_yr' order by `leave_date` desc");
                    
                    $chk_res1t = mysqli_fetch_assoc($chk_qry1t);
                    
                    $chk_qry2t = mysqli_query($con,"SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.cancel_status='0' AND MONTH(a.`dated`) = '$prv_mnth' AND YEAR(a.`dated`)= '$get_yr' order by `dated` desc");
                    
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
                  
                  $opening_blnc = ($ftodt+$ob)-($allt); 
                  if($opening_blnc<=0){
                    $opening_blnc = 0;
                  }
                  
                  $opening_balance= $opening_blnc;
                }
                }
                else if(($cnt_res1>0) && ($entry_dt != '0000-00-00')){ //if leave start date is less than year then opening balance will be available
                    
                    $opening_balance= $opening_blnc = $lv_blnc;
                    
                    }
                
                  else {
                  $opening_blnc = 0;
                }
        $result4['opening_balance']=$opening_balance;
                if((strtotime($current_dt) < strtotime($a))){
                  $monthasondate= "Yet to reach to Leave start date";
                  
                }
                  
                  else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                    $date1 = $end_dt_fltr;
                    
                      $date2 = $a;
                      
                      $ts1 = $date1;
                      $ts2 = $date2;
        
                      $year1 = date('Y', strtotime($ts1));
                      $year2 = date('Y', strtotime($ts2));
                      
                      
                      
                      $month1 = date('m', strtotime($ts1));
                      $month2 = date('m', strtotime($ts2));
                      
                      
        
                      $diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                      $monthasondate= $diff;	
                      
                    }
                  
                  else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00'){
                    $date1 = $end_dt_fltr;
                    
                    $date2 = $a;
                    
                    $ts1 = $date1;
                    $ts2 = $date2;
        
                    $year1 = date('Y', strtotime($ts1));
                    $year2 = date('Y', strtotime($ts2));
                    
                    
                    
                    $month1 = date('m', strtotime($ts1));
                    $month2 = date('m', strtotime($ts2));
                    
                    
        
                    $diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                    $monthasondate= $diff;
                    
                  }
                  
                  
                  
                else if(($cnt_res1>0) && (strtotime($strt_dt1) > strtotime($effectiveDate3)) && (($resltdt->strated_from)!='')) { //If start date is greater than previous end date that is = next year
                    $date1 = $end_dt_fltr;
                    $date2 = $strt_dt1;
                      $ts1 = $date1;
                    $ts2 = $date2;
                    
                    $year1 = date('Y', strtotime($ts1));
                    $year2 = date('Y', strtotime($ts2));
                    
                    
                    
                    $month1 = date('m', strtotime($ts1));
                    $month2 = date('m', strtotime($ts2));
                    
                    
        
                    $diff = (($year1 - $year2) * 12) + ($month1 - $month2)+1;
                    $monthasondate= $diff;	
                    
                  }
                  else if(strtotime($a) < strtotime($strt_dt1) || $entry_dt != '0000-00-00'){
                    $date1 = $end_dt_fltr;
                    $date2 = $entry_dt;
                    
                    $ts1 = $date1;
                    $ts2 = $date2;
        
                    $year1 = date('Y', strtotime($ts1));
                    $year2 = date('Y', strtotime($ts2));
                    
                    
                    
                    $month1 = date('m', strtotime($ts1));
                    $month2 = date('m', strtotime($ts2));
                    
                    
        
                    $diff = (($year1 - $year2) * 12) + ($month1 - $month2);
                    $monthasondate= $diff;
                    
                  }
          $result4['month_as_on_date']=$monthasondate;
                  if((strtotime($current_dt) < strtotime($a))){
                    $leave_for_month= "Yet to reach to Leave start date";
                  }
                  
                  else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))) {
                      $lv_as_on_month = $diff*($res1->per_month);
                    $leave_for_month= $lv_as_on_month;
                    }
                  
                  else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)))
                  {
                  $lv_as_on_month = $diff*($res1->per_month);
                          $leave_for_month= $lv_as_on_month;	
                  }
                  
                  else if((strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))) {
                    
                  $lv_as_on_month = $diff*($res1->per_month);
                          $leave_for_month= $lv_as_on_month;
                  }
                  
                  else if(strtotime($a) < strtotime($strt_dt1)){
                    
                  $lv_as_on_month = $diff*($res1->per_month);
                          $leave_for_month= $lv_as_on_month;
                  }
          $result4['leave_for_month']=$leave_for_month;
                  if((strtotime($current_dt) < strtotime($a))){
                    $total_leave= "Yet to reach to Leave start date";
                  }
                  
                  
                  else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                      //$total_leave= $resltdt->strated_from;
                      $total_lv = $lv_as_on_month+$opening_blnc;
                      $total_leave= $total_lv;
                    }
                  
                  else if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (strtotime($current_dt) >= strtotime($a)) && $entry_dt == '0000-00-00') {
                  
                  $total_lv = $lv_as_on_month+$opening_blnc1;
                  $total_leave= $total_lv;
                  
                  }
                  
                  
                  else if(($cnt_res1>0) && (strtotime($strt_dt1) > strtotime($effectiveDate3)) && (isset($resltdt->strated_from))){
                  
                  
                  
                  $total_lv1 = ($lv_as_on_month)+($opening_blnc);//adding ob in purpose of showing in basic information (total leave)
                  $total_leave= $total_lv1;
                  }
                  
                  else if((strtotime($a) < strtotime($strt_dt1)) || $entry_dt != '0000-00-00') {
                  
                  $total_lv = $lv_as_on_month+$opening_blnc;
                  $total_leave= $total_lv;	
                  }
            $result4['total_leave']=$total_leave;

                    $yrvw = $yrnw;
                    $datayr2 = explode('-',$yrvw,2);
                    
                    $year1 = $datayr2[0];
                    $month1 = '04';
                    $day1 = '01';
                    
                    
                    $year2 = $datayr2[1];
                    $month2 = '03';
                    $day2 = '31';
                    
                    $strt_dt = $year1 . "-" . str_pad($month1, 2, "0", STR_PAD_LEFT) . "-" . str_pad($day1, 2, "0", STR_PAD_LEFT);
                    $end_dt  = $year2 . "-" . str_pad($month2, 2, "0", STR_PAD_LEFT) . "-" . str_pad($day2, 2, "0", STR_PAD_LEFT);
                    if((strtotime($a)>=strtotime($strt_dt1) && strtotime($a)<=strtotime($date_format)) && (isset($resltdt->strated_from)) && ($entry_dt == '0000-00-00') && (strtotime($current_dt) >= strtotime($a)) && ((strtotime($dt_of_join)>=strtotime($prv_strt_yr)) && (strtotime($dt_of_join)<=strtotime($effectiveDate3)))){
                      $strtdt = $resltdt->strated_from;
                      $gtstrtyr = date('Y', strtotime($strtdt));
                      //echo $gtstrtyr;
                      if((($gtstrtyr+1)%4) == 0){
                      $resdt = strtotime("+365 days", strtotime($strtdt));//leap year
                      } else if((($gtstrtyr+1)%4) != 0) {
                      $resdt = strtotime("+364 days", strtotime($strtdt));//not a leap year	
                      }
                      else{
                      $resdt=0;	
                      }
                      $opening_fr_as_on_dt =date("d-m-Y",($resdt));						  
                      $leave_cal_as_on_date= $opening_fr_as_on_dt;
                      } else {
                      $leave_cal_as_on_date= $opening_dt;
                      }
            $result4['leave_cal_as_on_date']=$leave_cal_as_on_date;  
            $result4['opening_balance_scnd']=$opening_blnc;
                    $avl_blnc=$opening_blnc;//smita
                    $avl_blnc1=$opening_blnc;//smita
                    $find_dates_query = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$id' AND `per_month_1st_date` >= '$strt_dt' AND `per_month_1st_date`<= '$end_dt'");
                    
                    
                      $p = 0;
                      while($row = mysqli_fetch_object($find_dates_query)){
                            $ftchao1 = mysqli_query($con,"SELECT x.`ao` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE x.`mstr_id`='$emp_id' AND x.`pyear`='$yr' AND x.`pmonth`='$mnth' AND y.`m_actn` = '1' AND x.`unique_id` = y.`hamd_req_id`");                 
                            $ftchaors1 = mysqli_fetch_object($ftchao1); 
                              $ao1 = $ftchaors1->ao;
                              if($ao1 > 0 ){
                                $result7['leave_date']= $dt;
                                $result7['additional_od_leave']= 0;
                                $result7['halfday_leave']= 0;
                                $result7['full_day_leave']= 0;
                                $result7['additional_off']= $ao1;
                                $result7['available_balance']= $avl_blnc = $avl_blnc + $ao1;
                                array_push($response7,$result7);
                              }
                              $yr = date('Y', strtotime($dt));
                              
                              $mnth = date('m', strtotime($dt));
                              $q1=mysqli_query($con, "SELECT a.`leave_date` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND YEAR(leave_date) = '$yr' AND a.`tl_apprv_cl`= 'TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(leave_date) = '$mnth'");
                              $count = mysqli_num_rows($q1);
                              if($count > 0){ 
                                  while($row = mysqli_fetch_object($q1)){
                                    $result8['leave_date2']= $row->leave_date;
                                      $q4=mysqli_query($con, "SELECT a.`leave_type` FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$id' AND `tl_apprv_cl`='TL Approved' AND `hr_apprv_cl` = 'HR Approved' AND a.leave_date='$row->leave_date' ORDER BY a.leave_date asc");
                                      $res = mysqli_fetch_assoc($q4);
                                      if (isset($res['leave_type'])){
                                          $lv = $res['leave_type'];
                                        $lv_typ= $lv;
                                      } else {
                                        $lv = 0;
                                        $lv_typ= $lv;
                                      }
                                  $result8['additional_od_leave2']= $lv_typ;
                                  $result8['halfday_leave2']= 0;
                                  $result8['full_day_leave2']= 0;
                                  $result8['additional_off2']= 0;
                                        if($avl_blnc<0){ //smita
                                          //$avl_blnc = 0;
                                        }
                                        if($avl_blnc<=0){$avl_blnc=0;}
                                                    $avl_blnc = $avl_blnc+$lv;
                                        $available_balance= $avl_blnc;
                                        $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
                                        $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                                  $result8['available_balance2']= $available_balance;
                                  array_push($response8,$result8);
                                  $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
				                          $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                                }
                              }
                              $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $mnth, $yr);
                              $lastDateOfMonth = $yr . '-' . $mnth . '-' . $lastDayOfMonth;
                              $acnvtd = date("Y-m-d", strtotime($a));
                              $today = date("Y-m-d");
                              $q8=mysqli_query($con, "SELECT a.`dated` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.unique_id=b.unique_id AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.created_by = '$emp_id' AND YEAR(dated) = '$yr' AND MONTH(dated) = '$mnth' ORDER BY dated asc");
                              $count8 = mysqli_num_rows($q8);
                              if($count8 > 0){ 
                                $mid_month = false;
                                  while($row8 = mysqli_fetch_object($q8)){
                                    $result9['leave_date3']= $row8->dated;
                                    $result8['additional_od_leave3']=0;
                                            $q5=mysqli_query($con, "SELECT a.`fullday`,a.`first_half`, a.`second_half` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row8->dated'");
                                            $res2 = mysqli_fetch_assoc($q5);
                                            if($res2['fullday'] != ''){
                                              $lv1 = 0;
                                            }else if($res2['first_half'] != ''){
                                              $lv1 = 0.5;
                                            }else if($res2['second_half'] != ''){
                                              $lv1 = 0.5;
                                            }else if($res2['second_half'] == ''){
                                              $lv1 = 0;
                                            }else if($res2['first_half'] == ''){
                                              $lv1 = 0;
                                            }else {
                                              $lv1 = 0;
                                            }
                                            $halfday3= $lv1;
                                  $result8['halfday_leave3']= $halfday3;
                                              $q6=mysqli_query($con, "SELECT a.`fullday` FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND b.`created_by` = '$emp_id' AND a.dated='$row8->dated'");
                                              $res3 = mysqli_fetch_assoc($q6);
                                              if($res3['fullday'] != ''){
                                                $lv2 = 1;
                                                $fullday_leave3= $lv2;
                                              } 
                                              else {
                                                $lv2 = 0;
                                                $fullday_leave3= $lv2;
                                              }
                                  $result8['full_day_leave3']= $fullday_leave3;
                                  $result7['additional_off3']= 0;
                                              $time = date('i'); // Minutes
                                              $lv_strt = $row8->dated;
                                              $leave_dts = (strtotime($lv_strt));
                                              //echo $lv_strt."<br>";
                                              $acnvtd = date("Y-m-d", strtotime($a));
                                              $leave_start_dt = (strtotime($a));
                                              $gt_cmnth = strtotime($dt); //per month 1st date
                                              $gt_lvstmnth = strtotime($a);//leave start month
                                              $all = $lv1+$lv2+$lv3;
                                              if(strtotime($lv_strt)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && $mid_month == false) {

                                              $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
                                                      if($days_between >=1 && $days_between <6){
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

                                                          $leave_blncc1 = $res1->per_month - $deduct_lv;
                                                        
                                                          if($avl_blnc<=0){$avl_blnc=0;}
                                                          $avl_blnc = $avl_blnc+$leave_blncc1+(4.5)-$all;
                                              $mid_month = true;
                                              }
                                              //if(($leave_dts<$leave_start_dt)){
                                              else if(strtotime($lv_strt) < strtotime($acnvtd)){	
                                              $avl_blnc = ($avl_blnc);
                                              if($avl_blnc<0 && $avl_blnc!='-0.5'){
                                                  echo $all;
                                                  } else if($avl_blnc == '-0.5') {  
                                                  $lvall = '0.5';
                                                  echo $lvall;
                                                  } else if($avl_blnc == '1'){
                                                  $lval3 = '1';
                                                  echo $lval3;
                                                  }else if($avl_blnc == '0.5'){
                                                    $lval4 = '0.5';
                                                  echo $lval4;
                                                  }
                                                  else {
                                                  $val2 = $all;
                                                  //echo $val2;
                                                  }
                                                  if($avl_blnc<=0){$avl_blnc=0;}
                                                  $avl_blnc = $avl_blnc-$all;
                                              }//smita
                                              else if(strtotime($lv_strt) >= strtotime($acnvtd)){
                                                $avl_blnc = ($avl_blnc-$all);
                                                $val2 = 0;
                                              } 
                                              $availablebal= $avl_blnc;
                                              $gt_cmnth = date("Y-m",strtotime($dt)); //1st day of each month
                                              $gt_lvstmnth = date("Y-m", strtotime($a));//leave start month
                                    $result7['available_balance3']= $availablebal;    
                                  }
                                  if(strtotime($lastDateOfMonth)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && strtotime($today) >= strtotime($acnvtd)  && $mid_month == false) {					
                                    $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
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
                            
                                                $leave_blncc1 = $res1->per_month - $deduct_lv;
                                              
                                                if($avl_blnc<=0){$avl_blnc=0;}
                                                $avl_blnc = $avl_blnc+$leave_blncc1+(4.5);
                                    
                                    }
                              }else if($count8 == '0'){ 
                                if(strtotime($lastDateOfMonth)>=strtotime($acnvtd) && strtotime($dt)<=strtotime($acnvtd) && strtotime($today) >= strtotime($lastDateOfMonth)) {					
                                  $days_between = ceil(abs(strtotime($acnvtd) - strtotime($dt)) / 86400);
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
                          
                                              $leave_blncc1 = $res1->per_month - $deduct_lv;
                                            
                                              if($avl_blnc<=0){$avl_blnc=0;}
                                              $avl_blnc = $avl_blnc+$leave_blncc1+(4.5);
                                  
                                  }
                            $result4['no_leave']="No Leaves has been taken during this Time Period!";
                        }
                                      $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $mnth, $yr);

                                      $lastDateOfMonth = $yr . '-' . $mnth . '-' . $lastDayOfMonth;
                                      

                                      $ftchao = mysqli_query($con,"SELECT x.`ao` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE x.`mstr_id`='$emp_id' AND x.`pyear`='$yr' AND x.`pmonth`='$mnth' AND y.`m_actn` = '1' AND x.`unique_id` = y.`hamd_req_id`");                 
                                              $ftchaors = mysqli_fetch_object($ftchao); 
                                                $ftchaorw = mysqli_num_rows($ftchao);
                                                if($ftchaors->ao <= 0 ){
                                                  if($ftchaorw>0)
                                                  {
                                                      $ao = $ftchaors->ao;
                                                  }
                                                  else{
                                                      $ao = 0;
                                                  }
                                                }
                                      $result6['date']= $row1->per_month_1st_date . "<br>"; $dt = $row1->per_month_1st_date;
                                      $result6['regular_leave']= $row1->leave_per_month;$avl_blnc+=$row1->leave_per_month;
                                      $result6['leavedate_4']= $lastDateOfMonth;                   
                                      $result6['additional_od_leave_4']= 0;                   
                                      $result6['half_day_leave_4']= 0;                   
                                      $result6['full_day_leave_4']= 0;                   
                                      $result6['additional_off_4']= $ao;                   
                                      $result6['balance_4']= $avl_blnc + $ao;;                   
                                      array_push($response6,$result6);
                              $p++; 
                      }
            
        }
          
        array_push($response4,$result4);
    


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['empname'] = $response5;
        $result['select_year'] = $response2;
        $result['data_details'] = $response4;
        $result['leave-data1'] = $response7;
        $result['leave-data2'] = $response8;
        $result['leave-data3'] = $response6;
        // $result['abc'] = $abc;

         $result['query'] = $abc;

        }else{
                http_response_code(401);
                $result['status'] = "401";
                $result['message'] = "Credential mis Matched.";    
            } 
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>