<?php require_once ('../config.php'); ?>
<?php
//$lv_for_month = $res1->per_month;
$ddate = date('2022-06-01'); //1st day of a month......
$created_on = date('Y-m-d H:i:s');
//leave per month--fetch from master....
$a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
$res1 = mysqli_fetch_object($a1);
$lvpm = $res1->per_month; 
$start_from = $res1->strated_from;
$time = date('i'); // Minutes
//select all employee start...................

$emp_qry = mysqli_query($con, "SELECT `id`,`lv_blnc`, `ref_id`, `emp_name`, `entrydt` FROM `hr_employee_service_register` WHERE `date_of_joining` <> '0000-00-00' AND `date_of_joining` < '$ddate' AND `emp_srvc_reg_update`='1'");
$data = mysqli_num_rows($emp_qry);
for ($i = 0;$i < $data;$i++)
{
    $qry = mysqli_fetch_object($emp_qry);
    $empid = $qry->id;
    $leave_blnc2 = $qry->lv_blnc;
    $entry_dt2 = $qry->entrydt;
    $ref_id_chk = $qry->ref_id;
    //echo $ref_id_chk;
    if ($ref_id_chk == 0)
    {
        $emp_id = $qry->emp_name;
        //echo $emp_id;
        
    }
    else
    {
        $ftchqry = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE mstr_ref_id='$ref_id_chk'");
        //echo "SELECT `id` FROM `mstr_emp` WHERE mstr_ref_id='$ref_id_chk'";
        $ftchres = mysqli_fetch_object($ftchqry);
        $emp_id = $ftchres->id;
    }

    //fetch joing and leave start date...start
    $result = mysqli_query($con, "SELECT w.date_of_joining FROM `hr_employee_service_register` w WHERE w.id = '$empid' and `emp_srvc_reg_update`='1'");

    $ftch = mysqli_fetch_object($result);
 
    $lv_strt_dt = date("Y-m-d", strtotime($ftch->date_of_joining . "+90 days"));

    $current_dt = date('d-m-Y');
    //fetch joing and leave start date...end
    $ftch_qry = mysqli_query($con, "SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$empid' ORDER BY `per_month_1st_date` desc LIMIT 1 "); //match with id $empid
    //echo "SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$empid' ORDER BY `per_month_1st_date` desc LIMIT 1";
    $ftch_res = mysqli_num_rows($ftch_qry);

    //echo "SELECT `monthly_ob` FROM `hr_add_monthly_leave` ORDER BY `per_month_1st_date` desc LIMIT 1'";
    if ($ftch_res > 0)
    {

        $ftch_lv_blnc = mysqli_fetch_object($ftch_qry);
        $current_dt = '2022-06-01'; //get previous date
        $gt_dt = $ftch_lv_blnc->per_month_1st_date; //get previous date
        $leave_blnc = $ftch_lv_blnc->monthly_ob;
        //echo $ftch_res->monthly_ob;


      
           
                 
               /* $gt_year = date('Y', strtotime($start_from));
                
                if((($gt_year+1)%4)==0){//leap year
                
                $effectiveDate = strtotime("+365 days", strtotime($start_from));//leap year
                } 
                else if((($gt_year+1)%4) != 0) { //not a leap year
                
                $effectiveDate = strtotime("+364 days", strtotime($start_from));//not a leap year   
                }
                
                $date_format = date("d-m-Y", $effectiveDate);
                
                     
                    
                    
                    
                    
                    
                    




        if($entry_dt2 != '0000-00-00'){
            $year1 = date('Y', strtotime($current_dt));
            $year2 = date('Y', strtotime($entry_dt2));
                        
            $month1 = date('m', strtotime($current_dt));
            $month2 = date('m', strtotime($entry_dt2));
            $mnt_cnt = (($year1 - $year2) * 12) + ($month1 - $month2);
            //$lvpm1 = $lvpm * $mnt_cnt;
            $lvpm1 = 0;
        } else if(strtotime($start_from) >= strtotime($lv_strt_dt) && $entry_dt2 == '0000-00-00' && strtotime($gt_dt) >= strtotime($lv_strt_dt) && strtotime($lv_strt_dt) <= strtotime($date_format)){

            $year1 = date('Y', strtotime($gt_dt));
            $year2 = date('Y', strtotime($lv_strt_dt));
                        
            $month1 = date('m', strtotime($gt_dt));
            $month2 = date('m', strtotime($lv_strt_dt));
            echo $mnt_cnt = (($year1 - $year2) * 12) + ($month1 - $month2);
            $lvpm1 = $lvpm * ($mnt_cnt + 3);

        }
        else if($entry_dt2 == '0000-00-00' && strtotime($gt_dt) < strtotime($lv_strt_dt)){
            $year1 = date('Y', strtotime($gt_dt));
            $year2 = date('Y', strtotime($ftch->date_of_joining));
                        
            $month1 = date('m', strtotime($gt_dt));
            $month2 = date('m', strtotime($ftch->date_of_joining));
            $mnt_cnt = (($year1 - $year2) * 12) + ($month1 - $month2);
            $lvpm1 = $lvpm * $mnt_cnt;
        }*/
        if (strtotime($ddate) >= strtotime($lv_strt_dt))
        {

            $ftch_lv_blnc = mysqli_fetch_object($ftch_qry); //if previous data exists get the closing balance of current i.e ob+1.5-(leave taken in that month).
            //$gt_dt = $ftch_lv_blnc->per_month_1st_date;//get previous date
            $gt_mnth = date('m', strtotime($gt_dt)); //get month of previous date
            $gt_yr = date('Y', strtotime($gt_dt)); //get year of previous date
            

            $ob = ($leave_blnc) ; //ob+1.5


           

            //fetch leave for the prv month start..................................
            $chk_qry1t = mysqli_query($con, "SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$empid' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`)='05' AND YEAR(a.`leave_date`)='2022' AND a.`leave_date` > '$lv_strt_dt'");

            //$chk_qry1t = mysqli_query($con, "SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$empid' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND a.`leave_date` < '2022-05-01'");

            //$chk_res1t = mysqli_fetch_assoc($chk_qry1t);
            $chk_res1t = mysqli_fetch_assoc($chk_qry1t);

            //$chk_qry2t = mysqli_query($con,"SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$gt_mnth'");
            $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND MONTH(a.`dated`) = '$gt_mnth' AND YEAR(a.`dated`) = '$gt_yr' AND a.`dated` > '$lv_strt_dt' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND a.`dated` > '$lv_strt_dt' AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND MONTH(a.`dated`) = '$gt_mnth' AND YEAR(a.`dated`) = '$gt_yr' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status IN ('0', '2') AND MONTH(a.`dated`) = '$gt_mnth' AND YEAR(a.`dated`) = '$gt_yr' AND a.`dated` > '$lv_strt_dt' AND a.`fullday`='fullday') AS z");
            //$chk_qry2t = mysqli_query($con, "SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND format(a.`dated`,'MM/yyyy') = '05/2022' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND format(a.`dated`,'MM/yyyy')='05/2022' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND format(a.`dated`,'MM/yyyy')='05/2022' AND a.`fullday`='fullday') AS z");

            //$chk_qry2t = mysqli_query($con, "SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND a.`dated` < '2022-05-01' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND a.`dated` < '2022-05-01' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND a.`dated` < '2022-05-01' AND a.`fullday`='fullday') AS z");


            //echo "SELECT SUM(a.`first_half`) as fh, SUM(a.`second_half`) as sh, SUM(a.`fullday`) as flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$gt_mnth'";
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
            //echo "Leave balance = ".$emp_id.".<br>.".$allt."<br>";//1
            //echo "Opening Balance = ".$ob."<br>";//1
            //echo $allt;


            $leave_blncc2 = ($ob + $ftodt) - ($allt);
            $cb = $leave_blncc2;
            $leave_blncc = $cb + $lvpm;
            if ($leave_blncc2 <= 0)
            {
                $leave_blncc = $lvpm;
                $cb = 0;
            }
        }
        else if ((strtotime($gt_dt)) < strtotime($lv_strt_dt))
        {
            $ob = $leave_blnc;
            $leave_blncc = $ob + $lvpm;
            $cb = $ob;
        }
    }
    else
    {
          if(strtotime($ddate) >= strtotime($ftch->date_of_joining)){ 
        //update closing balance start.......
        //$updt_cb = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_cb`='0' WHERE `emp_id`='$empid'");

        $leave_blncc = $lvpm;        
        $cb = $leave_blnc;
    }
}
     $insrt_qry = mysqli_query($con, "INSERT INTO `hr_add_monthly_leave` (`emp_id`, `per_month_1st_date`, `leave_per_month`, `status`, `created_on`, `monthly_ob`, `monthly_cb`) VALUES ('$empid', '$ddate', '$lvpm', '1', '$created_on', '$leave_blncc', '0')");
           
            //update closing balance end.........
            
            /*$ftch_qry1 = mysqli_query($con,"SELECT `monthly_ob`, `per_month_1st_date` FROM `hr_add_monthly_leave` WHERE emp_id='$empid' ORDER BY `per_month_1st_date` desc LIMIT 1 ");//match with id $empid
            
            $cnt_res = mysqli_num_rows($ftch_qry1);
            
            if($cnt_res>0){
            $ftch_lv_blnc1 = mysqli_fetch_object($ftch_qry1);   //if previous data exists get the closing balance of current i.e ob+1.5-(leave taken in that month).
            
            $gt_dt1 = $ftch_lv_blnc1->per_month_1st_date;//get previous date
            
            $gt_prv_mnth = date("Y-m-d", strtotime ( '-1 month' , strtotime ( $gt_dt1 ) )) ;//get previous month of a date given...
            //echo $gt_dt1."<br>";
            //echo $gt_prv_mnth."<br>";
            $prv_mnth = date('m', strtotime($gt_prv_mnth));
            //echo $prv_mnth."<br>";
            //echo $prv_mnth;*/

            $updt_cb = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_cb`='$cb' WHERE `emp_id`='$empid' AND MONTH(per_month_1st_date)='$gt_mnth' AND YEAR(per_month_1st_date)='$gt_yr'");
}