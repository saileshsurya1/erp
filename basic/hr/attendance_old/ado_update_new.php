<?php require_once ('../../config.php'); ?>
<?php
$ddate = date('Y-m-01');//1st day of a month......

$ftchao = mysqli_query($con,"SELECT * FROM `hr_attendance_monthly_details_new` WHERE `unique_id`='$approv_id'");                 
while($ftchaors = mysqli_fetch_object($ftchao)){ 

if(isset($ftchaors->ao))
    {
        $ao = $ftchaors->ao;
    }
    else{
        $ao = 0;
    }
    $srvc_id = $ftchaors->emp_srvc_id;
    $emp_id = $ftchaors->mstr_id;
    $attMonth = $ftchaors->pmonth;
    $attYear = $ftchaors->pyear;

    $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM `hr_leave_master` x, `hr_leave_office` y WHERE x.`unique_id`=y.`unique_id` AND x.`type`='office' AND `strated_from` < '$ddate' ORDER BY `strated_from` DESC LIMIT 1;");
        $res1 = mysqli_fetch_object($a1);
        $lvpm = $res1->per_month;

    //fetch joing and leave start date...start
    $result = mysqli_query($con, "SELECT w.`date_of_joining`, w.`addnl_lst_wrking_dt` FROM `hr_employee_service_register` w WHERE w.`id` = '$srvc_id' and w.`emp_srvc_reg_update`='1'");

    $ftch = mysqli_fetch_object($result);
 
    $lv_strt_dt = date ("d-m-Y", strtotime ($ftch->date_of_joining ."+90 days"));

    $current_dt = date ("d-m-Y", strtotime ($ddate));

    if(strtotime($current_dt)<strtotime($lv_strt_dt)) {

        $lvpm = 0;
    }

    $chk_qry1t = mysqli_query($con, "SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$srvc_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth' AND YEAR(a.`leave_date`) = '$attYear'");
            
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

            $gt_mnth_1 = date('m', strtotime($ddate));//get month of current date
                $gt_yr_1 = date('Y', strtotime($ddate));//get year of current date
            $chk_qry4t = mysqli_query($con, "SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$srvc_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$gt_mnth_1' AND YEAR(a.`leave_date`) = '$gt_yr_1'");
            
            $chk_res4t = mysqli_fetch_assoc($chk_qry4t);

            $ftch4t = $chk_res4t['odlv'];

            if (isset($ftch4t))
            {
                $ftodt1 = $ftch4t;
            }
            else
            {
                $ftodt1 = 0;
            }


    $ftch_qry1 = mysqli_query($con,"SELECT `per_month_1st_date`,`monthly_cb`,`monthly_ob` FROM `hr_add_monthly_leave_new` WHERE emp_id='$srvc_id'  AND month(per_month_1st_date)='$attMonth' AND year(per_month_1st_date)='$attYear'  ORDER BY `per_month_1st_date` desc LIMIT 1 ");//match with id $empid
   
      
      $cnt_res = mysqli_num_rows($ftch_qry1);
      
      if($cnt_res>0){

       

      $ftch_lv_blnc1 = mysqli_fetch_object($ftch_qry1); //if previous data exists get the closing balance of current i.e ob+1.5-(leave taken in that month).

                $gt_dt = $ftch_lv_blnc1->per_month_1st_date;

                $gt_mnth = date('m', strtotime($gt_dt));//get month of previous date
                $gt_yr = date('Y', strtotime($gt_dt));//get year of previous date

                $lastDayOfMonth = cal_days_in_month(CAL_GREGORIAN, $gt_mnth, $gt_yr);

                $lastDateOfMonth = $gt_yr . '-' . $gt_mnth . '-' . $lastDayOfMonth; 
                $leave_ob=$ftch_lv_blnc1->monthly_ob;
      $leave_cb=$ftch_lv_blnc1->monthly_cb;

      if(strtotime($current_dt)>=strtotime($lv_strt_dt) && strtotime($gt_dt)<strtotime($lv_strt_dt)) {

         if($ao > 0){
                    
                //$ftch_lv_blnc = mysqli_fetch_object($ftch_qry);   //if previous data exists get the closing balance of current i.e ob+1.5-(leave taken in that month).                             
               
        $lv_strt_dt_1 = date ("Y-m-d", strtotime ($ftch->date_of_joining ."+89 days"));
        $lv_strt_dt = date ("Y-m-d", strtotime ($ftch->date_of_joining ."+90 days")); 

             
                 $ob = $leave_ob+$ao;//ob                 
                        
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
                    $lv_cl = $leave_blncc2-$allt1;
                    $lv_ob = $lv_cl + $lvpm + $ftodt1;

                    if($lv_cl<=0){
                        $lv_ob = $lvpm+$ftodt1;
                        $lv_cl = 0;
                    }
                      
                    } else{

      
              $lv_cl=$leave_cb + $ao;
              if($lv_cl<0){$lv_cl=0;}
              $lv_ob=$lv_cl+$lvpm+$ftodt1;
         

                       }
                                     
            
                }else{
      
      $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`) = '$attYear' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1'  AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`) = '$attYear' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$emp_id' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`) = '$attYear' AND a.`fullday`='fullday') AS z");                       
                        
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

                       if($ao > 0){

                         $lbao = $leave_ob + $ao - $allt;
      if($lbao > 0 )
          {
              $lv_cl=$lbao ;
              $lv_ob=$lv_cl+$lvpm+$ftodt1;
          }
          
          else
          {
              $lv_cl= 0;
              $lv_ob = $lvpm;
          }

                       } else{

      
              $lv_cl=$leave_cb + $ao;
              if($lv_cl<0){$lv_cl=0;}
              $lv_ob=$lv_cl+$lvpm+$ftodt1;
         

                       }

      }

          $updt_cb = mysqli_query($con,"UPDATE `hr_add_monthly_leave_new` SET `monthly_cb`='$lv_cl' WHERE `emp_id`='$srvc_id' AND month(per_month_1st_date)='$attMonth' AND YEAR(per_month_1st_date)='$attYear'");

          $updt_cb1 = mysqli_query($con,"UPDATE `hr_add_monthly_leave_new` SET `monthly_ob`='$lv_ob' WHERE `emp_id`='$srvc_id' AND `per_month_1st_date`='$ddate'");
      


   }    

      

}
?>