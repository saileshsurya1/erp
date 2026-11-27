<?php
 $unique_id = date("Ymdhis");

$created_on = date('Y-m-d H:i:s');
$apprv_dt = date('Y-m-d');
//Function to create .txt log file for leave record.
function writeLog($message)
{
    $file = "dpr_cl_log.txt";

    $text = "[" . date("Y-m-d H:i:s") . "] " . $message . PHP_EOL;

    file_put_contents($file, $text, FILE_APPEND | LOCK_EX);
}
// echo"INSERT INTO `hr_outstation_duty` SET `unique_id` = '$unique_id', `emp_srvc_reg_id` = '$emp_srvc_reg_id', `p_name` = '$created_ide', `location_id` = '$location', `dept_id` = '$dept_id', `dept_head_id` = '$dept_head', `od_type` = 'DPR', `intime` = '$pdate', `ofc_intime` = 'Before', `outtime` = '$pdate', `ofc_outtime` = 'After', `additional_cl` = 'Yes', `created_on` = '$created_on', `od_status` = 'Approved', `status` = '1', `od_apprv_date` = '$apprv_dt', `outtime_status` = 'Approved'";
$sql_dta = mysqli_query($con,"INSERT INTO `hr_outstation_duty` SET `unique_id` = '$unique_id', `emp_srvc_reg_id` = '$emp_srvc_reg_id', `p_name` = '$created_ide', `location_id` = '$location', `dept_id` = '$dept_id', `dept_head_id` = '$dept_head', `od_type` = 'DPR', `intime` = '$pdate', `ofc_intime` = 'Before', `outtime` = '$pdate', `ofc_outtime` = 'After', `additional_cl` = 'Yes', `created_on` = '$created_on', `od_status` = 'Approved', `status` = '1', `od_apprv_date` = '$apprv_dt', `outtime_status` = 'Approved'");
$lastId = mysqli_insert_id($con);
$message=' mastr_id '.$created_ide;
if(isset($_POST['Present']) && $_POST['Present'] == 'Present'){
    $lv_type = '1';
} if(isset($_POST['FirstHalf']) && $_POST['FirstHalf'] == 'FirstHalf'){
    $lv_type = '0.5';
}if(isset($_POST['SecondHalf']) && $_POST['SecondHalf'] == 'SecondHalf'){
    $lv_type = '0.5';
}
$totallv = $lv_type;
$message .=PHP_EOL.' DPR FOR '.$lv_type;
// echo"INSERT INTO `hr_outstation_duty_addnl_cl`(`row_id`, `unique_id`, `leave_date`, `leave_type`, `created_on`, `status`, `is_apprv`, `tl_apprv_cl`, `hr_apprv_cl`, `cl_tl_apprv_date`, `cl_hr_apprv_date`) VALUES ('$lastId', '$unique_id', '$pdate', '$lv_type', '$created_on', '1', '2','TL Approved','HR Approved','$apprv_dt','$apprv_dt')";exit;
$ins = mysqli_query($con, "INSERT INTO `hr_outstation_duty_addnl_cl`(`row_id`, `unique_id`, `leave_date`, `leave_type`, `created_on`, `status`, `is_apprv`, `tl_apprv_cl`, `hr_apprv_cl`, `cl_tl_apprv_date`, `cl_hr_apprv_date`) VALUES ('$lastId', '$unique_id', '$pdate', '$lv_type', '$created_on', '1', '2','TL Approved','HR Approved','$apprv_dt','$apprv_dt')");
$dates1[] = $pdate;
if($ins){
    //Getting servc id from OD table.......    
    $ddate = date('Y-m-01',strtotime($pdate));//1st day of a month......
    $ldtofm = date('Y-m-t', strtotime($pdate));
    $create_on = date('Y-m-d');    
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
                    
                 $ftchlvobcb = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`, `monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND `emp_id` = '$emp_srvc_reg_id' AND `per_month_1st_date`='$stdt'");
                 $ftchlvobcbrs = mysqli_fetch_object($ftchlvobcb);
                 
                 //TOTal Leave of that month........
                 
                   $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_ide` = '$created_ide' AND b.`first_approve_status`='1' AND a.`cancel_status`='0' AND b.`cncl_status`='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_ide` = '$created_ide' AND b.`first_approve_status`='1' AND a.`cancel_status`='0' AND b.`cncl_status`='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_ide` = '$created_ide' AND b.`first_approve_status`='1' AND a.`cancel_status`='0' AND b.`cncl_status`='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`fullday`='fullday') AS z");                        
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
$message .=PHP_EOL.' IF 1 prvs FL '.$ftfldt.' IF 1 prvs FHL '.$fthlt.' IF 1 prvs SHL '.$ftslt;
                        $allt = $fthlt+$ftslt+$ftfldt;                  
                 
                        $ttlob = ($ftchlvobcbrs->monthly_ob + $totallv);
                        $ttlcb = (($ftchlvobcbrs->monthly_ob + $totallv)-$allt);

                        if($ttlcb<=0){                                
                                $ttlcb = 0;
                            }
                            $message .=PHP_EOL.' IF 1 dpr LV '.$totallv.' IF 1 prvs LV OB '.$ftchlvobcbrs->monthly_ob.' IF 1 bfr updt OB '.$ttlob.' IF 1 bfr updt CB '.$ttlcb.' leave update date '.$stdt;
                   
                        $updateob = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$ttlob', `monthly_cb`='$ttlcb' WHERE `emp_id`='$emp_srvc_reg_id' AND `per_month_1st_date`='$stdt'");               
                
                     
                     $attMonth1 = date('m', strtotime($enddt));
                     $attYear1 = date('Y', strtotime($enddt));
                    
                     $ftchcl1 = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id` = b.`unique_id` AND b.`emp_srvc_reg_id` = '$emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved'  AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth1' AND YEAR(a.`leave_date`) = '$attYear1'");
                    $ftchclrs1 = mysqli_fetch_object($ftchcl1);

                 $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM `hr_leave_master` x, `hr_leave_office` y WHERE x.`unique_id` = y.`unique_id` AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                $res1 = mysqli_fetch_object($a1);
                $lvpm = $res1->per_month; 
                     
                     $nwob = $ttlcb + $lvpm + $ftchclrs1->odlv;
                     $message .=PHP_EOL.' IF 2 bfr updt CB '.$ttlcb.' IF 2 bfr updt LPM '.$lvpm.' IF 2 bfr updt ttl CL '.$ftchclrs1->odlv.' IF 2 bfr updt OB '.$nwob.' leave update date '.$enddt;
                     $updateobnm = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$nwob' WHERE `emp_id`='$emp_srvc_reg_id' AND `per_month_1st_date`='$enddt'");   

                }               
        }
        else{
            $ftchlvobcb = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND `emp_id` = '$emp_srvc_reg_id' AND `per_month_1st_date`='$ddate'");
                $ftchlvobcbrs = mysqli_fetch_object($ftchlvobcb);

                $attMonth1 = date('m', strtotime($ddate));
                 $attYear1 = date('Y', strtotime($ddate));
                 $message .=PHP_EOL.' ElSE 1 prvs OB '.$ftchlvobcbrs->monthly_ob;
                 $message .=PHP_EOL.' ElSE 1 OB BFRUP '.$ttlob.' MNTH strt dt '.$ddate;
                     
                $ttlob = $ftchlvobcbrs->monthly_ob + $totallv;
               
                $updateob = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$ttlob' WHERE `emp_id`='$emp_srvc_reg_id' AND `per_month_1st_date`='$ddate'");
        }
        writeLog($message);
    }

?>