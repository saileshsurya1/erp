<?php require_once ('../config.php'); ?>
<?php

$ddate = date('2022-11-01'); //1st day of a month......
$created_on = date('Y-m-d H:i:s');
//leave per month--fetch from master....


$time = date('i'); // Minutes
//select all employee start...................
$emp_qry = mysqli_query($con, "SELECT `id`,`lv_blnc`, `ref_id`, `emp_name`, `entrydt` FROM `hr_employee_service_register` WHERE `date_of_joining` <> '0000-00-00' AND `date_of_joining` < '$ddate' AND `emp_srvc_reg_update`='1'");
$data = mysqli_num_rows($emp_qry);
for ($i = 0;$i < $data;$i++)
{
    $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM `hr_leave_master` x, `hr_leave_office` y WHERE x.`unique_id`=y.`unique_id` AND x.`type`='office' ORDER BY x.`strated_from` DESC LIMIT 1;");
$res1 = mysqli_fetch_object($a1);
$lvpm = $res1->per_month;

    $qry = mysqli_fetch_object($emp_qry);
    $empid = $qry->id;
    $leave_blnc2 = $qry->lv_blnc;
    $entry_dt2 = $qry->entrydt;
    $ref_id_chk = $qry->ref_id;
    
    if ($ref_id_chk == 0)
    {
        $emp_id = $qry->emp_name; 
    }
    else
    {
        $ftchqry = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE `mstr_ref_id`='$ref_id_chk'");        
        $ftchres = mysqli_fetch_object($ftchqry);
        $emp_id = $ftchres->id;
    }

    //fetch joing and leave start date...start
    $result = mysqli_query($con, "SELECT w.`date_of_joining`, w.`addnl_lst_wrking_dt` FROM `hr_employee_service_register` w WHERE w.`id` = '$empid' and w.`emp_srvc_reg_update`='1'");

    $ftch = mysqli_fetch_object($result);
 
    $lv_strt_dt = date ("d-m-Y", strtotime ($ftch->date_of_joining ."+90 days"));

    $current_dt = date ("d-m-Y", strtotime ($ddate));

    //fetch joing and leave start date...end
    $ftch_qry = mysqli_query($con, "SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave_1` WHERE `emp_id`='$empid' ORDER BY `per_month_1st_date` desc LIMIT 1 "); //match with id $empid
    
    $ftch_res = mysqli_num_rows($ftch_qry);

    
    if ($ftch_res > 0)
    {
        $ftch_lv_blnc = mysqli_fetch_object($ftch_qry); 
                
                $gt_dt = $ftch_lv_blnc->per_month_1st_date;//get previous date
                
                $leave_blnc=$ftch_lv_blnc->monthly_ob;
                
                $gt_mnth = date('m', strtotime($gt_dt));//get month of previous date
                $gt_yr = date('Y', strtotime($gt_dt));//get year of previous date

                $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $gt_mnth, $gt_yr);

                $lastDateOfMonth = $gt_yr . '-' . $gt_mnth . '-' . $lastDayOfMonth;  

                $chk_qry1t = mysqli_query($con, "SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$empid' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND (a.`leave_date` BETWEEN '$gt_dt' AND '$lastDateOfMonth')");
            
            $chk_res1t = mysqli_fetch_assoc($chk_qry1t);

            $ftch1t = $chk_res1t['odlv'];

            if (isset($ftch1t))
            {
                $ftodt = $ftch1t;
            }
            else
            {
                $ftodt = 0;
            }

    if(strtotime($current_dt)>=strtotime($lv_strt_dt) && strtotime($gt_dt)<strtotime($lv_strt_dt)) {
                    
                //$ftch_lv_blnc = mysqli_fetch_object($ftch_qry);   //if previous data exists get the closing balance of current i.e ob+1.5-(leave taken in that month).                             
               
        $lv_strt_dt_1 = date ("Y-m-d", strtotime ($ftch->date_of_joining ."+89 days"));
        $lv_strt_dt = date ("Y-m-d", strtotime ($ftch->date_of_joining ."+90 days")); 

             
                 $ob = $leave_blnc+$ftodt;//ob                 
                        
                //fetch leave for the prv month start..................................
                        
                        $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND (a.`dated` BETWEEN '$gt_dt' AND '$lv_strt_dt_1') AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND (a.`dated` BETWEEN '$gt_dt' AND '$lv_strt_dt_1') AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND (a.`dated` BETWEEN '$gt_dt' AND '$lv_strt_dt_1') AND a.`fullday`='fullday') AS z");

                        $chk_qry1t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND (a.`dated` BETWEEN '$lv_strt_dt' AND '$lastDateOfMonth') AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1'AND (a.`dated` BETWEEN '$lv_strt_dt' AND '$lastDateOfMonth') AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1'  AND (a.`dated` BETWEEN '$lv_strt_dt' AND '$lastDateOfMonth') AND a.`fullday`='fullday') AS z");                        
                        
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

                        $chk_res1t = mysqli_fetch_assoc($chk_qry1t);                        
                        
                        $ftch5t= $chk_res1t['fh'];
                        $ftch6t= $chk_res1t['sh'];
                        $ftch7t= $chk_res1t['flh'];                     
                        
                        if(isset($ftch5t)){
                            $fthlt1 = $ftch5t * 0.5;
                        }else{
                            $fthlt1 = 0;
                        }
                        if(isset($ftch6t)){
                            $ftslt1 = $ftch6t * 0.5;
                        }else{
                            $ftslt1 = 0;
                        }
                        if(isset($ftch7t)){
                           $ftfldt1 = $ftch7t;
                        }else{
                            $ftfldt1 = 0;
                        }

                        $allt1 = $fthlt1+$ftslt1+$ftfldt1; 


                $get_dt = date('01-m-Y', strtotime($lv_strt_dt));
                $days_between = ceil(abs(strtotime($lv_strt_dt) - strtotime($get_dt)) / 86400);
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

                  $leave_blncc1 = $lvpm - $deduct_lv;
                    $leave_blncc3 = $ob-$allt;
                    if($leave_blncc3<=0){$leave_blncc3=0;}
                    $leave_blncc2 = $leave_blncc3+$leave_blncc1+(4.5);
                    $cb = $leave_blncc2-$allt1;
                    $leave_blncc = $cb + $lvpm;
                    if($cb<=0){
                        $leave_blncc = $lvpm;
                        $cb = 0;
                    }                   
            
                }
                else if(strtotime($gt_dt)>strtotime($lv_strt_dt)) {
                
                 $ob = $leave_blnc+$ftodt;//ob
                        
                //fetch leave for the prv month start..................................
                        
                        $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$gt_mnth' AND YEAR(a.`dated`) = '$gt_yr' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1'  AND MONTH(a.`dated`) = '$gt_mnth' AND YEAR(a.`dated`) = '$gt_yr' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$gt_mnth' AND YEAR(a.`dated`) = '$gt_yr' AND a.`fullday`='fullday') AS z");                       
                        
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
                
                    $leave_blncc2 = $ob-$allt;
                    $cb = $leave_blncc2;
                    $leave_blncc = $cb + $lvpm;
                    if($cb<=0){
                        $leave_blncc = $lvpm;
                        $cb = 0;
                    }
                    
            
                }
                else if(strtotime($current_dt)<strtotime($lv_strt_dt)) {
                
                 $ob = $leave_blnc+$ftodt;//ob
                 $lvpm = 0;       
                //fetch leave for the prv month start..................................
                        
                        $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$gt_mnth' AND YEAR(a.`dated`) = '$gt_yr' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$gt_mnth' AND YEAR(a.`dated`) = '$gt_yr' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$gt_mnth' AND YEAR(a.`dated`) = '$gt_yr' AND a.`fullday`='fullday') AS z");                       
                        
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
                
                    $leave_blncc2 = $ob-$allt;
                    $cb = $leave_blncc2;
                    $leave_blncc = $cb;
                    if($cb<=0){
                        $leave_blncc = 0;
                        $cb = 0;
                    }
                    
            
                }           
            
            
            
                
            
        }
                    
            else {              
                  if(strtotime($current_dt)<strtotime($lv_strt_dt)) {

                    $jn_dt = $ftch->date_of_joining;
                    $get_dt = date('Y-m-01', strtotime($jn_dt));
                    $gt_mnth = date('m', strtotime($get_dt));//get month of joining date
                $gt_yr = date('Y', strtotime($get_dt));//get year of joining date

                $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $gt_mnth, $gt_yr);

                $lastDateOfMonth = $gt_yr . '-' . $gt_mnth . '-' . $lastDayOfMonth; 
                    $chk_qry1t = mysqli_query($con, "SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$empid' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND (a.`leave_date` BETWEEN '$jn_dt' AND '$lastDateOfMonth')");

                    $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND (a.`dated` BETWEEN '$jn_dt' AND '$lastDateOfMonth') AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND (a.`dated` BETWEEN '$jn_dt' AND '$lastDateOfMonth') AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND (a.`dated` BETWEEN '$jn_dt' AND '$lastDateOfMonth') AND a.`fullday`='fullday') AS z");                        
            
            $chk_res1t = mysqli_fetch_assoc($chk_qry1t);
            $chk_res2t = mysqli_fetch_assoc($chk_qry2t);

             $ftch1t = $chk_res1t['odlv'];
             $ftch2t = $chk_res2t['fh'];
            $ftch3t = $chk_res2t['sh'];
            $ftch4t = $chk_res2t['flh'];

             if (isset($ftch1t))
            {
                $ftodt = $ftch1t;
            }
            else
            {
                $ftodt = 0;
            }
            if (isset($ftch2t))
            {
                $fthlt = $ftch2t * 0.5;
            }
            else
            {
                $fthlt = 0;
            }
            if (isset($ftch3t))
            {
                $ftslt = $ftch3t * 0.5;
            }
            else
            {
                $ftslt = 0;
            }
            if (isset($ftch4t))
            {
                $ftfldt = $ftch4t;
            }
            else
            {
                $ftfldt = 0;
            }

           $allt = $fthlt + $ftslt + $ftfldt;

                    $leave_blncc = $ftodt-$allt;                    
                    
                    if($leave_blncc<=0){
                        $leave_blncc = 0;
                        
                    }
                    
                if(strtotime($ddate)<strtotime($ftch->addnl_lst_wrking_dt) || $ftch->addnl_lst_wrking_dt == '0000-00-00'){
                    $lvpm = 0;
            $insrt_qry = mysqli_query($con, "INSERT INTO `hr_add_monthly_leave_1` (`emp_id`, `per_month_1st_date`, `leave_per_month`, `status`, `created_on`, `monthly_ob`, `monthly_cb`) VALUES ('$empid', '$get_dt', '0', '1', '$created_on', '$leave_blncc', '0')"); 
        }   
            
                }
            }
    


            if(strtotime($ddate)<strtotime($ftch->addnl_lst_wrking_dt) || $ftch->addnl_lst_wrking_dt == '0000-00-00'){
            
     $insrt_qry = mysqli_query($con, "INSERT INTO `hr_add_monthly_leave_1` (`emp_id`, `per_month_1st_date`, `leave_per_month`, `status`, `created_on`, `monthly_ob`, `monthly_cb`) VALUES ('$empid', '$ddate', '$lvpm', '1', '$created_on', '$leave_blncc', '0')");
           
            //update closing balance end.........
            
            }
            
            if( $ftch->addnl_lst_wrking_dt == '0000-00-00' || strtotime($gt_dt)<strtotime($ftch->addnl_lst_wrking_dt)){

            $updt_cb = mysqli_query($con,"UPDATE `hr_add_monthly_leave_1` SET `monthly_cb`='$cb' WHERE `emp_id`='$empid' AND MONTH(per_month_1st_date)='$gt_mnth' AND YEAR(per_month_1st_date)='$gt_yr'");
}
       
                
        }   