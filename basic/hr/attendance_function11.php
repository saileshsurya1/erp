<?php
// require_once('../auth.php');
// require_once('../config.php');



//Function to fetch total present days as per status...........................................................................................

function TotalPresentDay($con,$msdt,$mldt,$l_id,$year,$mstr_id, $l_type)
{
    if ($l_type == 'office') {
    $ttlprsnt = mysqli_query($con,"SELECT pdate FROM hr_attendance_mstr WHERE in_app_status IN ('1','3') AND pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id' 
    AND DAYNAME(pdate) not in ('Sunday') 
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year') 
    AND pdate NOT IN (SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$msdt'AND date(intime) <= '$mldt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id')
    AND pdate NOT IN (SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$msdt'AND date(p.intime) <= '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' )
                UNION ALL SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$msdt'AND date(intime) <= '$mldt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id' AND od_status='Approved' AND outtime_status='Approved'  
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')
      UNION ALL SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$msdt'AND date(p.intime) <= '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' AND od_status='Approved' AND outtime_status='Approved' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')");
         $ttlprsntrs = mysqli_num_rows($ttlprsnt);
    
        $present = $ttlprsntrs;
    }
    else{
         $ttlprsnt = mysqli_query($con, "SELECT COUNT(*) as ttlpresent FROM `hr_attendance_mstr` WHERE (`in_app_status`='1' OR `out_app_status`='1') AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND DAYNAME(`pdate`) not in ('Sunday') AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`)AND `mstr_emp_id` = '$mstr_id'");
        $ttlprsntrs = mysqli_fetch_object($ttlprsnt);
        $present = $ttlprsntrs->ttlpresent;
    }
   
    // SELECT COUNT(*) as ttlpresent FROM `hr_attendance_mstr` WHERE (`in_app_status`='1' OR `out_app_status`='1') AND `pdate` >= '2023-10-01' AND `pdate` <= '2023-10-31' AND DAYNAME(`pdate`) not in ('Sunday') AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='16' AND y.`year`='2023' AND x.`dated` = `hr_attendance_mstr`.`pdate`) AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='16' AND k.`year`='2023' AND j.`dated` = `hr_attendance_mstr`.`pdate`)AND `mstr_emp_id` = '582'
    
    return $present;
}

//Function to hold query for total absent......................................................................................................

function TotalAbsentQuery($msdt,$mldt,$l_id,$year,$mstr_id,$l_type)
{
    if ($l_type == 'office') {
                 $ttlabsent = "SELECT b.`pdate` FROM `hr_attendance_mstr` b WHERE b.`in_app_status` IN ('0','2','4','5') AND b.`pdate` >= '$msdt' AND b.`pdate` <= '$mldt' AND `mstr_emp_id` = '$mstr_id' AND `loc_type`='$l_type' 
                 AND DAYNAME(b.`pdate`) not in ('Sunday') 
                 AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = b.`pdate`) 
                 AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = b.`pdate`) 
                 AND NOT EXISTS(SELECT pdate FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate`=b.`pdate` AND `in_app_status` IN ('1','3'))
                 AND NOT EXISTS(SELECT date(intime) FROM `hr_outstation_duty` WHERE `p_name`='$mstr_id' AND date(`intime`)=b.`pdate` AND date(`outtime`)=b.`pdate` AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `ofc_intime`='Before' AND `ofc_outtime`='After')
                 
                 AND NOT EXISTS(SELECT date(intime) FROM `hr_outstation_duty` WHERE `p_name`='$mstr_id' AND date(`intime`)=b.`pdate` AND date(`outtime`)=b.`pdate` AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `ofc_intime`='Before' AND TIME(`outtime`)>(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < b.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND TIME(`outtime`)<(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < b.`pdate` ORDER BY `dated` DESC LIMIT 1 )) GROUP BY `pdate`";
    }
    else{
                $ttlabsent = "SELECT `pdate` FROM `hr_attendance_mstr` WHERE `in_app_status` IN ('0','5') AND `out_app_status` IN ('0','5') AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND DAYNAME(`pdate`) not in ('Sunday') AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`) AND `mstr_emp_id` = '$mstr_id' AND `loc_type`='$l_type'";
    }

    
    return $ttlabsent;
}

//Function to check On duty OD without any Punch record.....
function Onodpresent($con,$mstr_id,$msdt,$mldt,$l_id)
{
  $oddtl = mysqli_query($con,"SELECT pdate FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND `in_status`='0' AND `out_status`='0'
AND EXISTS(SELECT DATE(intime) FROM `hr_outstation_duty` WHERE date(`intime`) >= '$msdt' AND date(`intime`) >= '$mldt' AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `p_name`='$mstr_id' AND TIME(intime) <= (SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND TIME(OUTTIME) >= (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 ))
AND EXISTS(SELECT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.name='$mstr_id' AND  y.dated = hr_attendance_mstr.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5') AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2'))");  
$oddtlrw = mysqli_num_rows($oddtl);


$oddtl2 = mysqli_query($con,"SELECT pdate FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND `in_status`='0' AND `out_status`='0' AND EXISTS(SELECT DATE(intime) FROM `hr_outstation_duty` WHERE date(`intime`) >= '$msdt' AND date(`intime`) <= '$mldt' AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `p_name`='$mstr_id' AND TIME(intime) <= (SELECT STR_TO_DATE(`to_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND TIME(OUTTIME) >= (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 )) AND EXISTS(SELECT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.name='$mstr_id' AND y.dated = hr_attendance_mstr.pdate AND (y.first_half='1st_half' OR y.first_half='0.5') AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2'))");
$oddtl2rw = mysqli_num_rows($oddtl2);

$odcnt=$oddtlrw + $oddtl2rw;

return $odcnt;
}

//Function to check OD taken for the date or not(for single dates).............................................................................

function ODPresentorNot($con,$dt,$mstr_id)
{
   $oddtl = mysqli_query($con,"SELECT COUNT(*) AS od FROM `hr_outstation_duty` WHERE ((date(`intime`)<='$dt' AND `outtime`='0000-00-00 00:00:00') OR ('$dt' >= date(`intime`) AND '$dt' <= date(`outtime`))) AND `od_type`='Outstation Duty' AND `od_status`='Approved' AND `p_name`='$mstr_id'");
    
    $oddtlrs = mysqli_fetch_object($oddtl);
    $odtaken = $oddtlrs->od;
    
    return $odtaken;
}
 
//Function to check Leave taken for the date or not(for single dates)..........................................................................
function FullLeaveornot($con,$dt,$mstr_id)
{
   
    $leavetakeornot = mysqli_query($con,"SELECT COUNT(*) AS clv FROM `hr_leave_app` x,`hr_chk_leave` y WHERE x.`name`='$mstr_id' and '$dt' >= x.`from_date` AND '$dt' <= x.`to_date` AND x.`first_approve_status`='1' AND x.`unique_id`=y.`unique_id` AND y.`dated`='$dt' AND y.`cancel_status`='0' AND y.`fullday`='fullday'");
                                
    $leavetakeornotrs = mysqli_fetch_object($leavetakeornot);//-----------------exist in leave or not.
    $leavetakeornotcount = $leavetakeornotrs->clv;
    
    return $leavetakeornotcount;
}
// Function to calculate unapproved deductions.................................................................................................
// First deduction for before lunch time punch out....
// Second deduction for punch out missing....
// Third deduction for after break punch out without approval....
//Fourth deduction for before lunch time out but not taken leave....
//Fifth deduction for after lumch time in but not taken first half leave....


function deduction($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present,$srvc_id)
{
      if($l_type == 'office' && $present > 0)
                {
               //First deduction for before lunch time punch out....
              $ttlfulabsnt1 = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN ('1','3') 
AND ((x.`out_app_status`='1' AND x.`p_out_time` < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )) OR (x.`out_app_status`='3' AND TIME(x.`m_out_time`) < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ))) AND x.`pdate` >= '$msdt' AND x.`pdate` <= '$mldt' AND x.`mstr_emp_id`='$mstr_id'
AND NOT EXISTS(SELECT y.`dated` FROM `hr_leave_app` z, `hr_chk_leave` y WHERE z.`unique_id`=y.`unique_id` AND x.`pdate` >= z.`from_date` AND x.`pdate` <= z.`to_date` AND z.`name`='$mstr_id' AND z.`first_approve_status` = '1' AND z.`cncl_status` <> '1' AND y.`dated`=x.`pdate` AND (y.`fullday`='fullday' OR y.`fullday`='1'))
AND DAYNAME(`pdate`) not in ('Sunday') 
AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$l_id' AND l.`year`='$year' AND k.`dated` = x.`pdate`) 
AND NOT EXISTS(SELECT n.`dated` FROM `hr_holidays` m, `hr_addional_holidays` n WHERE m.`id`=n.`holiday_id` AND m.`office`='$l_id' AND m.`year`='$year' AND n.`dated` = x.`pdate`)
AND NOT EXISTS(SELECT DATE(p.`intime`) AS oddate1 FROM `hr_outstation_duty` p WHERE p.`p_name`='$mstr_id' AND p.`od_type`='Onduty' AND DATE(p.`intime`)=x.`pdate` AND p.`ofc_intime`='After' AND DATE(p.`outtime`)=x.`pdate` AND p.`ofc_outtime`='Before' AND (TIME(p.`outtime`) > (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1)) AND p.`od_status`= 'Approved')
AND NOT EXISTS(SELECT DATE(q.`intime`) AS oddate2 FROM `hr_outstation_duty` q WHERE q.`p_name`='$mstr_id' AND q.`od_type`='Outstation Duty' AND DATE(q.`intime`)=x.`pdate` AND q.`ofc_intime`='After' AND q.`od_status`= 'Approved')GROUP BY x.`pdate`
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
         
                
             //Total fullday deduction as per punch_out missing without any leave.
                $ttlhlfabsnt2 = mysqli_query($con,"SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND (x.out_app_status='0' || x.out_app_status='2' || x.out_app_status='4' || x.out_app_status='5') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
                            AND NOT EXISTS(SELECT z.* FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND k.dated=x.pdate AND k.cancel_status='0') 
                            AND DAYNAME(x.pdate) not in ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$l_id' AND n.year='$year' AND m.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND (p.ofc_intime='After' OR p.ofc_intime='Before') AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
               
     //Total fullday deduction as per fullday leave WITH punch in present... .
                $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
		  
		  
		  //Total halfday deduction as per punch in after break time but not taken any first half leave... .
                $ttlhlfabsntpin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.p_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.m_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.fullday='fullday'))
AND DAYNAME(pdate) NOT IN ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='Before' AND DATE(p.outtime)=x.pdate AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND (TIME(q.`outtime`) >= (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1)) AND q.od_status= 'Approved')
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
		  
		  
		  //Half day deduction for in time between 1 hr 10 minutes to 1:30 pm///
         $halfdydctnin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$mstr_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty')
         AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
         AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved')
         AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
		  
		  //Half day deduction for out time between 1.30 pm to early 45 minutes..
         $halfdydctnout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') 
AND ((x.out_app_status='1' AND x.p_out_time >= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) AND x.p_out_time < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$l_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$l_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AS out_time)) OR (x.out_app_status='3' AND TIME(x.m_out_time) >= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1 ) AND TIME(x.m_out_time) < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$l_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$l_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AS out_time ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5' OR y.`fullday`='fullday' OR y.`fullday`='1')) 
AND DAYNAME(pdate) NOT IN ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) 
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
          
          
          
///OD deduction......
          $onoddduct = mysqli_query($con,"SELECT date(p.intime) AS pdate FROM hr_attendance_mstr q, hr_outstation_duty p WHERE q.mstr_emp_id=p.p_name AND q.pdate=DATE(p.intime) AND q.in_status='0' AND q.out_status='0' AND date(p.intime) >= '$msdt'AND date(p.intime) <= '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year') GROUP BY q.pdate");
          //Fullday deduction after office time punch in......
          $flddctinaout = mysqli_query($con,"SELECT `pdate` FROM `hr_attendance_mstr` WHERE `in_app_status` IN ('1','3') AND `out_app_status` IN ('1','3') AND `p_in_time` > (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < `hr_attendance_mstr`.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND `mstr_emp_id`='$mstr_id'
          AND DAYNAME(`pdate`) not in ('Sunday') 
                AND `pdate` NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year') 
                AND `pdate` NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year') 
                AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`intime`)= `hr_attendance_mstr`.`pdate` AND date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Onduty' AND p.`ofc_intime`='Before' AND p.`ofc_outtime`='After' AND `p_name`='$mstr_id' )
                AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Outstation Duty' AND p.`ofc_outtime`='After' AND `p_name`='$mstr_id' )");
		
              $ttlfulabsntrs1 = mysqli_num_rows($ttlfulabsnt1);
              $ttlhlfabsntrs2 = mysqli_fetch_object($ttlhlfabsnt2);
              //$ttlhlfabsntpoutrs3 = mysqli_num_rows($ttlhlfabsntpout3);
              $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
		      $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);
              $halfdydctninrw = mysqli_num_rows($halfdydctnin);
              $halfdydctnoutrw = mysqli_num_rows($halfdydctnout);
              $onoddductrw = mysqli_num_rows($onoddduct);
              $flddctinaoutrw = mysqli_num_rows($flddctinaout);
         
                $ddct = ($ttlfulabsntrs1 + $ttlfulabsntrw + $flddctinaoutrw + $ttlhlfabsntrs2->hlfabs + ($ttlhlfabsntpinrw * 0.5) + ($halfdydctninrw * 0.5) + ($halfdydctnoutrw * 0.5) + ($onoddductrw * 0.5));
                $ttlpresent = $present - $ddct;
       
                $ddctvals = array($ddct,$ttlpresent,$ttlfulabsntrw);
             
                
          
                }
      else{
                //Total fullday deduction as per fullday leave WITH punch in and out present... .
                $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
        
                //Total halfday deduction as per fullday leave WITH punch in present... .
                $ttlhlfabsntout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('0','5')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5'))");
        
        
                //Total fullday deduction as per fullday leave WITH punch in present... .
                $ttlhlfabsntin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('0','5') AND x.out_app_status IN ('1','3')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5'))");
               
                //Half day deduction as per punch in status 0.
                $ttlhalfddctin = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('0','5') AND x.out_app_status='1' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) ");
        
        
                //Half day deduction as per punch out status 0.
                $ttlhalfddctout = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('1') AND x.out_app_status IN ('0','5') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) "); 
        
        
                $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
                $ttlhlfabsntoutrw = mysqli_num_rows($ttlhlfabsntout);
                $ttlhlfabsntinrw = mysqli_num_rows($ttlhlfabsntin);
                $ttlhalfddctinrw = mysqli_num_rows($ttlhalfddctin);
                $ttlhalfddctoutrw = mysqli_num_rows($ttlhalfddctout);
             $ddct = $ttlfulabsntrw + ($ttlhlfabsntoutrw * 0.5) + ($ttlhlfabsntinrw * 0.5) + ($ttlhalfddctinrw * 0.5) +  ($ttlhalfddctoutrw * 0.5);
             
             $ttlpresent = $present - $ddct;
        
            $ddctvals = array($ddct,$ttlpresent,$ttlfulabsntrw);
           
    }
      return $ddctvals;
}

/*function deduction2($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present,$srvc_id)
{
      if($l_type == 'office' && $present > 0)
                {
               //First deduction for before lunch time punch out....
              $ttlfulabsnt1 = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN ('1','3') 
AND ((x.`out_app_status`='1' AND x.`p_out_time` < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )) OR (x.`out_app_status`='3' AND TIME(x.`m_out_time`) < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ))) AND x.`pdate` >= '$msdt' AND x.`pdate` <= '$mldt' AND x.`mstr_emp_id`='$mstr_id'
AND NOT EXISTS(SELECT y.`dated` FROM `hr_leave_app` z, `hr_chk_leave` y WHERE z.`unique_id`=y.`unique_id` AND x.`pdate` BETWEEN z.`from_date` AND z.`to_date` AND z.`name`='$mstr_id' AND z.`first_approve_status` = '1' AND z.`cncl_status` <> '1' AND y.`dated`=x.`pdate` AND (y.`fullday`='fullday' OR y.`fullday`='1'))
AND DAYNAME(`pdate`) not in ('Sunday') 
AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$l_id' AND l.`year`='$year' AND k.`dated` = x.`pdate`) 
AND NOT EXISTS(SELECT n.`dated` FROM `hr_holidays` m, `hr_addional_holidays` n WHERE m.`id`=n.`holiday_id` AND m.`office`='$l_id' AND m.`year`='$year' AND n.`dated` = x.`pdate`)
AND NOT EXISTS(SELECT DATE(p.`intime`) AS oddate1 FROM `hr_outstation_duty` p WHERE p.`p_name`='$mstr_id' AND p.`od_type`='Onduty' AND DATE(p.`intime`)=x.`pdate` AND p.`ofc_intime`='After' AND DATE(p.`outtime`)=x.`pdate` AND p.`ofc_outtime`='Before' AND (TIME(p.`outtime`) > (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1)) AND p.`od_status`= 'Approved')
AND NOT EXISTS(SELECT DATE(q.`intime`) AS oddate2 FROM `hr_outstation_duty` q WHERE q.`p_name`='$mstr_id' AND q.`od_type`='Outstation Duty' AND DATE(q.`intime`)=x.`pdate` AND q.`ofc_intime`='After' AND q.`od_status`= 'Approved')GROUP BY x.`pdate`
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
         
                
             //Total fullday deduction as per punch_out missing without any leave.
                $ttlhlfabsnt2 = mysqli_query($con,"SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND (x.out_app_status='0' || x.out_app_status='2' || x.out_app_status='4' || x.out_app_status='5') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
                            AND NOT EXISTS(SELECT z.* FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND k.dated=x.pdate AND k.cancel_status='0') 
                            AND DAYNAME(x.pdate) not in ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$l_id' AND n.year='$year' AND m.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND (p.ofc_intime='After' OR p.ofc_intime='Before') AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
               
     //Total fullday deduction as per fullday leave WITH punch in present... .
                $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
		  
		  
		  //Total halfday deduction as per punch in after break time but not taken any first half leave... .
                $ttlhlfabsntpin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.p_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.m_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.fullday='fullday'))
AND DAYNAME(pdate) NOT IN ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='Before' AND DATE(p.outtime)=x.pdate AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND (TIME(q.`outtime`) >= (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1)) AND q.od_status= 'Approved')
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
		  
		  
		  //Half day deduction for in time between 1 hr 10 minutes to 1:30 pm///
         $halfdydctnin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$mstr_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty')
         AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
         AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved')
         AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
		  
		  //Half day deduction for out time between 1.30 pm to early 45 minutes..
         $halfdydctnout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') 
AND ((x.out_app_status='1' AND x.p_out_time >= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) AND x.p_out_time < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$l_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$l_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AS out_time)) OR (x.out_app_status='3' AND TIME(x.m_out_time) >= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1 ) AND TIME(x.m_out_time) < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$l_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$l_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AS out_time ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5' OR y.`fullday`='fullday' OR y.`fullday`='1')) 
AND DAYNAME(pdate) NOT IN ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) 
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
          
          
          
///OD deduction......
          $onoddduct = mysqli_query($con,"SELECT date(p.intime) AS pdate FROM hr_attendance_mstr q, hr_outstation_duty p WHERE q.mstr_emp_id=p.p_name AND q.pdate=DATE(p.intime) AND q.in_status='0' AND q.out_status='0' AND date(p.intime) BETWEEN '$msdt'AND '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year') GROUP BY q.pdate");
          //Fullday deduction after office time punch in......
          $flddctinaout = mysqli_query($con,"SELECT `pdate` FROM `hr_attendance_mstr` WHERE `in_app_status` IN ('1','3') AND `out_app_status` IN ('1','3') AND `p_in_time` > (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < `hr_attendance_mstr`.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND `mstr_emp_id`='$mstr_id'
          AND DAYNAME(`pdate`) not in ('Sunday') 
                AND `pdate` NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year') 
                AND `pdate` NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year') 
                AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`intime`)= `hr_attendance_mstr`.`pdate` AND date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Onduty' AND p.`ofc_intime`='Before' AND p.`ofc_outtime`='After' AND `p_name`='$mstr_id' )
                AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Outstation Duty' AND p.`ofc_outtime`='After' AND `p_name`='$mstr_id' )");
		$xn = "SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time <= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$mstr_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty')
         AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
         AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved')
         AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate";
              $ttlfulabsntrs1 = mysqli_num_rows($ttlfulabsnt1);
              $ttlhlfabsntrs2 = mysqli_fetch_object($ttlhlfabsnt2);
              //$ttlhlfabsntpoutrs3 = mysqli_num_rows($ttlhlfabsntpout3);
              $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
		      $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);
              $halfdydctninrw = mysqli_num_rows($halfdydctnin);
              $halfdydctnoutrw = mysqli_num_rows($halfdydctnout);
              $onoddductrw = mysqli_num_rows($onoddduct);
              $flddctinaoutrw = mysqli_num_rows($flddctinaout);
         
                $ddct = ($ttlfulabsntrs1 + $ttlfulabsntrw + $flddctinaoutrw + $ttlhlfabsntrs2->hlfabs + ($ttlhlfabsntpinrw * 0.5) + ($halfdydctninrw * 0.5) + ($halfdydctnoutrw * 0.5) + ($onoddductrw * 0.5));
                $ttlpresent = $present - $ddct;
       
                $ddctvals = array($onoddductrw,$ttlpresent,$ttlfulabsntrw);
             
                
          
                }
      else{
                //Total fullday deduction as per fullday leave WITH punch in and out present... .
                $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
        
                //Total halfday deduction as per fullday leave WITH punch in present... .
                $ttlhlfabsntout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('0','5')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5'))");
        
        
                //Total fullday deduction as per fullday leave WITH punch in present... .
                $ttlhlfabsntin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('0','5') AND x.out_app_status IN ('1','3')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5'))");
               
                //Half day deduction as per punch in status 0.
                $ttlhalfddctin = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('0','5') AND x.out_app_status='1' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) ");
        
        
                //Half day deduction as per punch out status 0.
                $ttlhalfddctout = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('1') AND x.out_app_status IN ('0','5') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) "); 
        
        
                $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
                $ttlhlfabsntoutrw = mysqli_num_rows($ttlhlfabsntout);
                $ttlhlfabsntinrw = mysqli_num_rows($ttlhlfabsntin);
                $ttlhalfddctinrw = mysqli_num_rows($ttlhalfddctin);
                $ttlhalfddctoutrw = mysqli_num_rows($ttlhalfddctout);
             $ddct = $ttlfulabsntrw + ($ttlhlfabsntoutrw * 0.5) + ($ttlhlfabsntinrw * 0.5) + ($ttlhalfddctinrw * 0.5) +  ($ttlhalfddctoutrw * 0.5);
             
             $ttlpresent = $present - $ddct;
        
            $ddctvals = array($ddct,$ttlpresent,$ttlfulabsntrw);
           
    }
      return $ddctvals;
}
*/


function deduction2($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present)
{
      if($l_type == 'office' && $present > 0)
                {
               //First deduction for before lunch time punch out....
              $ttlfulabsnt1 = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN ('1','3') 
AND ((x.`out_app_status`='1' AND x.`p_out_time` < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )) OR (x.`out_app_status`='3' AND TIME(x.`m_out_time`) < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ))) AND x.`pdate` >= '$msdt' AND x.`pdate` <= '$mldt' AND x.`mstr_emp_id`='$mstr_id'
AND NOT EXISTS(SELECT y.`dated` FROM `hr_leave_app` z, `hr_chk_leave` y WHERE z.`unique_id`=y.`unique_id` AND x.`pdate` >= z.`from_date` AND x.`pdate` <= z.`to_date` AND z.`name`='$mstr_id' AND z.`first_approve_status` = '1' AND z.`cncl_status` <> '1' AND y.`dated`=x.`pdate` AND (y.`fullday`='fullday' OR y.`fullday`='1'))
AND DAYNAME(`pdate`) not in ('Sunday') 
AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$l_id' AND l.`year`='$year' AND k.`dated` = x.`pdate`) 
AND NOT EXISTS(SELECT n.`dated` FROM `hr_holidays` m, `hr_addional_holidays` n WHERE m.`id`=n.`holiday_id` AND m.`office`='$l_id' AND m.`year`='$year' AND n.`dated` = x.`pdate`)
AND NOT EXISTS(SELECT DATE(p.`intime`) AS oddate1 FROM `hr_outstation_duty` p WHERE p.`p_name`='$mstr_id' AND p.`od_type`='Onduty' AND DATE(p.`intime`)=x.`pdate` AND p.`ofc_intime`='After' AND DATE(p.`outtime`)=x.`pdate` AND p.`ofc_outtime`='Before' AND (TIME(p.`outtime`) > (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1)) AND p.`od_status`= 'Approved')
AND NOT EXISTS(SELECT DATE(q.`intime`) AS oddate2 FROM `hr_outstation_duty` q WHERE q.`p_name`='$mstr_id' AND q.`od_type`='Outstation Duty' AND DATE(q.`intime`)=x.`pdate` AND q.`ofc_intime`='After' AND q.`od_status`= 'Approved')GROUP BY x.`pdate`");
         
                
             //Total fullday deduction as per punch_out missing without any leave.
                $ttlhlfabsnt2 = mysqli_query($con,"SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND (x.out_app_status='0' || x.out_app_status='2' || x.out_app_status='4' || x.out_app_status='5') 
                         AND (x.out_app_status='0' OR x.out_app_status='2') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
                            AND NOT EXISTS(SELECT z.* FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND k.dated=x.pdate AND k.cancel_status='0') 
                            AND DAYNAME(x.pdate) not in ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$l_id' AND n.year='$year' AND m.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND (p.ofc_intime='After' OR p.ofc_intime='Before') AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')");
               // echo "SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x,hr_leave_app z WHERE x.out_app_status='0' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND x.mstr_emp_id=z.name AND ((x.pdate NOT BETWEEN z.from_date AND z.to_date) OR (x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.first_approve_status='1' AND cncl_status='0')) AND DAYNAME(x.pdate) not in ('Sunday') AND NOT EXISTS(SELECT k.* FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT m.* FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$l_id' AND n.year='$year' AND m.dated = x.pdate)";
                    
             //Total halfday deduction as per punch out after break time without any approval.
               /* $ttlhlfabsntpout3 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','2','3') 
AND ((x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR ((x.out_app_status='2' OR x.out_app_status='3') AND x.m_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.m_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5'))
AND DAYNAME(pdate) NOT IN ('Sunday') 
AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$l_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");*/
                  //echo "SELECT COUNT(*) AS hlfabs2 FROM hr_attendance_mstr x, hr_timing y, hr_leave_app z WHERE x.pdate=y.dated AND x.loc_id=y.office AND (x.f_out_time > y.from_time OR x.p_out_time > y.from_time OR x.m_out_time > y.from_time) AND y.dated < x.pdate AND y.dated > x.pdate AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND x.mstr_emp_id=z.name AND ((x.pdate NOT BETWEEN z.from_date AND z.to_date) OR (x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.first_approve_status='1' AND cncl_status='0')) AND DAYNAME(pdate) not in ('Sunday') AND NOT EXISTS(SELECT k.* FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate)";
     //Total fullday deduction as per fullday leave WITH punch in present... .
                $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
		  
		  
		  //Total halfday deduction as per punch in after break time but not taken any first half leave... .
                $ttlhlfabsntpin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.p_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
AND x.m_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.fullday='fullday'))
AND DAYNAME(pdate) NOT IN ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='Before' AND DATE(p.outtime)=x.pdate AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND (TIME(q.`outtime`) >= (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1)) AND q.od_status= 'Approved')GROUP BY x.pdate");
		  
		  
		  //Half day deduction for in time between 1 hr 10 minutes to 1:30 pm///
         $halfdydctnin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$mstr_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty')
         AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)
         AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved')GROUP BY x.pdate");
		  
		  //Half day deduction for out time between 1.30 pm to early 45 minutes..
         $halfdydctnout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
AND ((x.out_app_status='1' AND x.p_out_time >= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) AND x.p_out_time < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$l_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$l_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AS out_time)) OR (x.out_app_status='3' AND TIME(x.m_out_time) >= (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1 ) AND TIME(x.m_out_time) < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$l_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$l_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AS out_time ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) 
AND DAYNAME(pdate) NOT IN ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) 
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
          
          
          
///OD deduction......
          $onoddduct = mysqli_query($con,"SELECT date(p.intime) AS pdate FROM hr_attendance_mstr q, hr_outstation_duty p WHERE q.mstr_emp_id=p.p_name AND q.pdate=DATE(p.intime) AND q.in_status='0' AND q.out_status='0' AND date(p.intime) >= '$msdt'AND date(p.intime) <= '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year') GROUP BY q.pdate;");
          //Fullday deduction after office time punch in......
          $flddctinaout = mysqli_query($con,"SELECT `pdate` FROM `hr_attendance_mstr` WHERE `in_app_status` IN ('1','3') AND `out_app_status` IN ('1','3') AND `p_in_time` > (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < `hr_attendance_mstr`.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND `mstr_emp_id`='$mstr_id'
          AND DAYNAME(`pdate`) not in ('Sunday') 
                AND `pdate` NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year') 
                AND `pdate` NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year') 
                AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`intime`)= `hr_attendance_mstr`.`pdate` AND date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Onduty' AND p.`ofc_intime`='Before' AND p.`ofc_outtime`='After' AND `p_name`='$mstr_id' )
                AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Outstation Duty' AND p.`ofc_outtime`='After' AND `p_name`='$mstr_id' )");
		
              $ttlfulabsntrs1 = mysqli_num_rows($ttlfulabsnt1);
              $ttlhlfabsntrs2 = mysqli_fetch_object($ttlhlfabsnt2);
              //$ttlhlfabsntpoutrs3 = mysqli_num_rows($ttlhlfabsntpout3);
              $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
		      $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);
              $halfdydctninrw = mysqli_num_rows($halfdydctnin);
              $halfdydctnoutrw = mysqli_num_rows($halfdydctnout);
              $onoddductrw = mysqli_num_rows($onoddduct);
              $flddctinaoutrw = mysqli_num_rows($flddctinaout);
         
                $ddct = ($ttlfulabsntrs1 + $ttlfulabsntrw + $flddctinaoutrw + $ttlhlfabsntrs2->hlfabs + ($ttlhlfabsntpinrw * 0.5) + ($halfdydctninrw * 0.5) + ($halfdydctnoutrw * 0.5) + ($onoddductrw * 0.5));
                $ttlpresent = $present - $ddct;
       
                $ddctvals = array($onoddductrw,$ttlpresent,$ttlfulabsntrw);
             
                
          
                }
      else{
                //Total fullday deduction as per fullday leave WITH punch in and out present... .
                $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
        
                //Total halfday deduction as per fullday leave WITH punch in present... .
                $ttlhlfabsntout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('0','5')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5'))");
        
        
                //Total fullday deduction as per fullday leave WITH punch in present... .
                $ttlhlfabsntin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('0','5') AND x.out_app_status IN ('1','3')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5'))");
               
                //Half day deduction as per punch in status 0.
                $ttlhalfddctin = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('0','5') AND x.out_app_status='1' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) ");
        
        
                //Half day deduction as per punch out status 0.
                $ttlhalfddctout = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('1') AND x.out_app_status IN ('0','5') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) "); 
        
        
                $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
                $ttlhlfabsntoutrw = mysqli_num_rows($ttlhlfabsntout);
                $ttlhlfabsntinrw = mysqli_num_rows($ttlhlfabsntin);
                $ttlhalfddctinrw = mysqli_num_rows($ttlhalfddctin);
                $ttlhalfddctoutrw = mysqli_num_rows($ttlhalfddctout);
             $ddct = $ttlfulabsntrw + ($ttlhlfabsntoutrw * 0.5) + ($ttlhlfabsntinrw * 0.5) + ($ttlhalfddctinrw * 0.5) +  ($ttlhalfddctoutrw * 0.5);
             
             $ttlpresent = $present - $ddct;
        
            $ddctvals = array($ddct,$ttlpresent,$ttlfulabsntrw);
           
    }
      return $ddctvals;
}

//Function to fetch total cl till mentioned date and total leave till mentioned date...........................................................
function lvdetails($con,$srvc_reg,$mstr_id,$msdt,$mldt,$a,$fl,$hl)
{
    
                    $month=date('m', strtotime($msdt));
                    $year=date('Y', strtotime($msdt));
                    //Fetch  ob of leave....
                    $ftchlvob = mysqli_query($con,"SELECT monthly_ob FROM hr_add_monthly_leave WHERE emp_id='$srvc_reg' AND MONTH(per_month_1st_date) = '$month' AND YEAR(per_month_1st_date) = '$year' ");
                    $ftchlvobrw = mysqli_num_rows($ftchlvob);
                    $ftchlvobrs = mysqli_fetch_object($ftchlvob);
                    if(isset($ftchlvobrs))
                    {
                    $lvbl = $ftchlvobrs->monthly_ob;
                    }else{
                       $lvbl = 0;
                    }
                //Condition for leave start date.....
                if(($a >= $msdt && $a < $mldt) || ($a > $msdt && $a <= $mldt))
                {
                   
                 
                    //Fetch Leave taken between month start date and leave start date.....
                    //Fetch full leave...
                    $ftchfllv = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$msdt' AND x.from_date <= '$a' AND x.unique_id=y.unique_id AND y.dated >= '$msdt' AND y.dated <= '$a' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
                    $ftchfllvrs = mysqli_fetch_object($ftchfllv);
                    
                    //Fetch half leave......
                    $ftchhlflv = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$msdt' AND x.from_date <= '$a' AND x.unique_id=y.unique_id AND y.dated >= '$msdt' AND y.dated <= '$a' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
                    $ftchhlflvrs = mysqli_fetch_object($ftchhlflv);
                    
                    //Total leave full+half.......
                    $ttlfsthlflv = ($ftchfllvrs->num + ($ftchhlflvrs->num * 0.5));
                   
                   
                         $lvfrthremnth = 4.5;
                        //Leave for rest days(leave start day - month end day)
                          
                    //Leave between leave start date and month last date...    	
				    $days_between = ceil(abs(strtotime($msdt) - strtotime($a)) / 86400);
                     if($days_between >=0 && $days_between <6){
                            $lvforrestday = 0;
                         }
                     else if($days_between >=6 && $days_between < 16){
                           $lvforrestday1 = 0.5;
                         }
                     else if($days_between >= 16 && $days_between <26 ){
                           $lvforrestday1 = 1;
                         }
                     else {
                          $lvforrestday1 = 1.5;
                          }   
                    $a1 = mysqli_query($con, "SELECT x.strated_from, y.per_month, y.per_year FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.type='office' ORDER BY strated_from DESC LIMIT 1;");

                      $res1 = mysqli_fetch_object($a1);

                      $lvpm = $res1->per_month;  
                         $lvforrestday =$lvpm-$lvforrestday1;
                    //Leave taken during leave start date to month last date...
                    $dayaflvsdt = date('Y-m-d', strtotime('+1 day', strtotime($a)));
                     //Fetch full leave...
                    $ftchfllvshalf = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$dayaflvsdt' AND x.from_date <= '$mldt' AND x.unique_id=y.unique_id AND y.dated >= '$dayaflvsdt' AND y.dated <= '$mldt' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
                    $ftchfllvshalfrs = mysqli_fetch_object($ftchfllvshalf);
                    
                    //Fetch half leave......
                    $ftchhlflvshalf = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$dayaflvsdt' AND x.from_date <= '$mldt' AND x.unique_id=y.unique_id AND y.dated >= '$dayaflvsdt' AND y.dated <= '$mldt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
                    $ftchhlflvshalfrs = mysqli_fetch_object($ftchhlflvshalf);
                     
                    $ttllvshalf = ($ftchfllvshalfrs->num + ($ftchhlflvshalfrs->num * 0.5));
                }
            else
               {
                   $ttlfsthlflv =0;
                   $lvforrestday = 0;
                   $lvfrthremnth = 0;
                   $ttllvshalf = 0;
                }
              
             $lvdata = array($lvbl,$ttlfsthlflv,$lvforrestday,$lvfrthremnth,$ttllvshalf);
    return $lvdata;
   
}
                                   
//Function to fetch total full leave...........................................................................................................

function TotalFullLeave($con,$mstr_id,$msdt,$mldt)
{
    $ftchfl = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND ((x.from_date >= '$msdt' AND x.from_date <= '$mldt') OR (x.to_date >= '$msdt' AND x.to_date <= '$mldt')) AND x.unique_id=y.unique_id AND y.dated >= '$msdt' AND y.dated <= '$mldt' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND y.cancel_status='0'");
               //y.cncl_status='0'
    //(x.cncl_status='0' OR x.cncl_status='2')
    $ftchflrw = mysqli_num_rows($ftchfl);
    return $ftchflrw;
}

//Function to fetch total half leave...........................................................................................................

function TotalHalfLeave($con,$mstr_id,$msdt,$mldt)
{
    $ftchhl = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$msdt' AND x.from_date <= '$mldt' AND x.unique_id=y.unique_id AND y.dated >= '$msdt' AND y.dated <= '$mldt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
               
    $ftchhlrw = mysqli_num_rows($ftchhl);
    return $ftchhlrw;
}
function Totallatecome($con,$l_id,$mstr_id,$msdt,$mldt,$year)
{   
   //1st late come.................................................................................
    $ttlqry1 = mysqli_query($con,"SELECT COUNT(*) AS fstttl FROM hr_attendance_mstr x WHERE x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      //$x = "SELECT COUNT(*) AS fstttl FROM hr_attendance_mstr x WHERE x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'";

    $ttllvqry1 = mysqli_query($con,"SELECT COUNT(*) AS fstlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");

    $ttlodqry1 = mysqli_query($con,"SELECT COUNT(*) AS fstodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");

                  $ttlqry1rs = mysqli_fetch_object($ttlqry1);
                  $ttllvqry1rs = mysqli_fetch_object($ttllvqry1);
                  $ttlodqry1rs = mysqli_fetch_object($ttlodqry1);
     $fstlentry = ($ttlqry1rs->fstttl-($ttllvqry1rs->fstlvttl+$ttlodqry1rs->fstodttl));
   
   //2nd late come................................................................................
   $ttlqry2 = mysqli_query($con,"SELECT COUNT(*) AS scndttl FROM hr_attendance_mstr x WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

   $ttllvqry2 = mysqli_query($con,"SELECT COUNT(*) AS scndlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");

   $ttlodqry2 = mysqli_query($con,"SELECT COUNT(*) AS scndodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");

                  $ttlqry2rs = mysqli_fetch_object($ttlqry2);
                  $ttllvqry2rs = mysqli_fetch_object($ttllvqry2);
                  $ttlodqry2rs = mysqli_fetch_object($ttlodqry2);
    $scndlentry = ($ttlqry2rs->scndttl-($ttllvqry2rs->scndlvttl+$ttlodqry2rs->scndodttl));
   
   //3rd late come.................................................................................
    $ttlqry3 = mysqli_query($con,"SELECT COUNT(*) AS thrdttl FROM hr_attendance_mstr x WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

    $ttllvqry3 = mysqli_query($con,"SELECT COUNT(*) AS thrdlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");

    $ttlodqry3 = mysqli_query($con,"SELECT COUNT(*) AS thrdodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");

                  $ttlqry3rs = mysqli_fetch_object($ttlqry3);
                  $ttllvqry3rs = mysqli_fetch_object($ttllvqry3);
                  $ttlodqry3rs = mysqli_fetch_object($ttlodqry3);
     $trdlentry = ($ttlqry3rs->thrdttl-($ttllvqry3rs->thrdlvttl+$ttlodqry3rs->thrdodttl));
   
   
   //4th late come.................................................................................
    $ttlqry4 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1)) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$mstr_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty')AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate)");
                      
              //$ttllvqry4 = mysqli_query($con,"SELECT COUNT(*) AS frthlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome > (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");
                      
              //$ttlodqry4 = mysqli_query($con,"SELECT COUNT(*) AS frthodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
              $ttlqry4rs = mysqli_num_rows($ttlqry4);
   
   $latecomarray = array($ttlqry1rs,$fstlentry,$ttlqry2rs,$scndlentry,$ttlqry3rs,$trdlentry,$ttlqry4rs);
   return $latecomarray;
}
function Totalearlygo($con,$l_id,$mstr_id,$msdt,$mldt,$year)
{
    //1st early go..........................................................................................
      $ttlerly1 = mysqli_query($con,"SELECT COUNT(*) AS fsterlyttl FROM hr_attendance_mstr x WHERE x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

      $ttlerlylvqry1 = mysqli_query($con,"SELECT COUNT(*) AS fsterlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");

      $ttlerlyodqry1 = mysqli_query($con,"SELECT COUNT(*) AS fsterlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");

                  $ttlerly1rs = mysqli_fetch_object($ttlerly1);   
                  $ttlerlylvqry1rs = mysqli_fetch_object($ttlerlylvqry1);
                  $ttlerlyodqry1rs = mysqli_fetch_object($ttlerlyodqry1);
                  $num5 = $ttlerly1rs->fsterlyttl - ($ttlerlylvqry1rs->fsterlylvttl + $ttlerlyodqry1rs->fsterlyodttl); 
    //2nd early go......................................................................................... 
       $ttlerly2 = mysqli_query($con,"SELECT COUNT(*) AS scnderlyttl FROM hr_attendance_mstr x WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

       $ttlerlylvqry2 = mysqli_query($con,"SELECT COUNT(*) AS scnderlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");
       
       $ttlerlyodqry2 = mysqli_query($con,"SELECT COUNT(*) AS scnderlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");


                   $ttlerly2rs = mysqli_fetch_object($ttlerly2);   
                  $ttlerlylvqry2rs = mysqli_fetch_object($ttlerlylvqry2);
                  $ttlerlyodqry2rs = mysqli_fetch_object($ttlerlyodqry2);
                  $num6 = $ttlerly2rs->scnderlyttl - ($ttlerlylvqry2rs->scnderlylvttl + $ttlerlyodqry2rs->scnderlyodttl); 
    //3rd early go.............................................................................................
      $ttlerly3 = mysqli_query($con,"SELECT COUNT(*) AS trderlyttl FROM hr_attendance_mstr x WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

      $ttlerlylvqry3 = mysqli_query($con,"SELECT COUNT(*) AS trderlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");

      $ttlerlyodqry3 = mysqli_query($con,"SELECT COUNT(*) AS trderlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");

                  $ttlerly3rs = mysqli_fetch_object($ttlerly3);   
                  $ttlerlylvqry3rs = mysqli_fetch_object($ttlerlylvqry3);
                  $ttlerlyodqry3rs = mysqli_fetch_object($ttlerlyodqry3);
                  $num7 = $ttlerly3rs->trderlyttl - ($ttlerlylvqry3rs->trderlylvttl + $ttlerlyodqry3rs->trderlyodttl); 
    //4th early go.............................................................................................
      $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND x.m_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$l_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
   
             $ttlerly4rs = mysqli_num_rows($ttlfrtherly);   
      $earlygoarray = array($ttlerly1rs,$num5,$ttlerly2rs,$num6,$ttlerly3rs,$num7,$ttlerly4rs);
              return $earlygoarray;
}
function Mydetails($emp_id,$con)
   {
   //fetching data for basic details.........        
   //$emp_id=$_SESSION['ERP_SESS_ID'];

   $qry2 = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$emp_id'");

   $res2 = mysqli_fetch_object($qry2);
   $m_ref2 = $res2->mstr_ref_id;
   if($m_ref2 == 0){

   $ftchmstrdata2 = mysqli_query($con,"SELECT x.id, x.fullname,y.date_of_joining, y.position,z.dept_name, k.lname, k.loc_type, y.addnl_lst_wrking_dt FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$emp_id'");


   } else {

   $ftchmstrdata2 = mysqli_query($con,"SELECT x.id, x.fullname, y.date_of_joining,  y.position,z.dept_name, k.lname,k.loc_type, y.addnl_lst_wrking_dt FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref2'");

   }
   $afmstrdata2 = mysqli_fetch_array($ftchmstrdata2);
   return $afmstrdata2;

   //fetching data for basic details.........   
   }
function checkattendance($con,$unique_id,$mstr_id)
{
   $chkatt = mysqli_query($con,"SELECT `id` FROM `hr_attendance_appr_details` WHERE `hamd_req_id`='$unique_id'");
   $chkattrw = mysqli_num_rows($chkatt);
    if($chkattrw > 0)
   {
      $ftchatt = mysqli_query($con,"SELECT * FROM `hr_attendance_monthly_details` WHERE `unique_id`='$unique_id' AND `mstr_id`='$mstr_id'");
      $ftchattrs = mysqli_fetch_object($ftchatt);
      $attendancearray = array($chkattrw,$ftchattrs->flentry,$ftchattrs->slentry,$ftchattrs->tlentry,$ftchattrs->frthlentry,$ftchattrs->feleave,$ftchattrs->seleave,$ftchattrs->teleave,$ftchattrs->frtheleave,$ftchattrs->present,$ftchattrs->ttlabsent,$ftchattrs->offday,$ftchattrs->od,$ftchattrs->totalrpt,$ftchattrs->fl,$ftchattrs->hl,$ftchattrs->ap,$ftchattrs->ab,$ftchattrs->lb,$ftchattrs->la,$ftchattrs->ao,$ftchattrs->ld,$ftchattrs->pd,$unique_id,$mstr_id);
   }
   else{
      $attendancearray = array('0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0');
   }
   return $attendancearray;
}

//Function to check holiday or not.............................................................................................................
function checkforHoliday($con,$newDate,$loc_id,$year)
{
   $ftchhldy = mysqli_query($con,"SELECT COUNT(*) as holidays FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year' AND x.dated='$newDate'");
   $ftchhldyrs = mysqli_fetch_object($ftchhldy);
   $holi = $ftchhldyrs->holidays;
   return $holi;
  
}

//Function to check sunday or not..............................................................................................................
function checkSunday($newDate)
{
      $givendate=$newDate;
      $MyGivenDateIn = strtotime($givendate);
      $ConverDate = date("l", $MyGivenDateIn);
      $ConverDateTomatch = strtolower($ConverDate);
   return $ConverDateTomatch;
}
//Function to check additional holiday or not..................................................................................................
function checkAdditionalholiday($con,$newDate,$loc_id,$year)
{
   $ftchadhldy = mysqli_query($con,"SELECT COUNT(*) as addholiday FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.office='$loc_id' AND y.year='$year' AND x.dated = '$newDate'");
                      $ftchadhldyrs = mysqli_fetch_object($ftchadhldy);
                      $adhldy = $ftchadhldyrs->addholiday;
  
   return $adhldy;
                    
}
//Function to check Outstation duty.............................................................................................................
function checkOutstationduty($con,$ConverDateTomatch,$holi,$adhldy,$newDate,$emp_id)
{
   //Checking for off duty.
                     if($ConverDateTomatch == "sunday" || $holi>0 || $adhldy>0)
                     {
                         //Checking wheather Out Station Duty exist or not...
                        $offoddtl = mysqli_query($con,"SELECT COUNT(*) AS offod FROM hr_outstation_duty WHERE ((date(intime)<='$newDate' AND outtime='0000-00-00 00:00:00') OR ('$newDate' >= date(intime) AND '$newDate' <= date(outtime))) AND od_type='Offduty' AND od_status='Approved' AND p_name='$emp_id'");
                        $offoddtlrs = mysqli_fetch_object($offoddtl);
                        $offod=$offoddtlrs->offod;
                     }
}
//Function to return fetch component of EARLY, LATE and REPORT.....................................................................................
function attendanceCalculation($con,$msdt,$mldt,$mstr_id,$year,$l_id,$l_type,$srvc_id)
{
   //Present Days Calculations.......................................................
          $present = TotalPresentDay($con, $msdt, $mldt, $l_id, $year, $mstr_id, $l_type);

               if($l_type == 'office' && $present > 0)
                {
                  $prsnt = deduction($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present,$srvc_id);
                  $ttlpresent = $prsnt[1];
                }
                else if($l_type=='project' && $present > 0){
                  $prsnt = deduction($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present,$srvc_id);
                  $ttlpresent=$prsnt[1];
                }
                else{
                  $ttlpresent=0;
                }
               
       //Present Days Calculations ends here.................................................
       //Absent Days Calculations............................................................
        $ttlabsentqry = TotalAbsentQuery($msdt, $mldt, $l_id, $year, $mstr_id, $l_type);
        $ttlabsent = mysqli_query($con, "$ttlabsentqry"); //--------------------total absent count.
        $absent = mysqli_num_rows($ttlabsent);
        if ($l_type == 'office') {
        if ($absent > 0) {
        $tabsent = $absent;
        //echo $tabsent;
        $od = 0;
        while ($ttlabsentrs2 = mysqli_fetch_object($ttlabsent)) {
        $dt = $ttlabsentrs2->pdate;
        $oddtlrs = ODPresentorNot($con, $dt, $mstr_id); //--------------------exist in OD or not.
        $odlvdtlrs = FullLeaveornot($con, $dt, $mstr_id); //-----------------exist in leave or not.
        if ($oddtlrs > 0) {
        if ($odlvdtlrs > 0) {
        $od = $od + 0;
        } else {
        $od = $od + 1;
        }
        } else {
        $od = $od + 0;
        }
        } //ending of while
        if ($l_type == 'office' && $present > 0) {
        $ddct = deduction($con, $mstr_id, $l_id, $year, $msdt, $mldt, $l_type, $present,$srvc_id);
        $ddctv = $ddct[0];
        $ttlabsent = ($tabsent + $ddctv) - $od;
        } else if ($l_type == 'office' && ($tabsent == $od || ($tabsent != $od && $od > 2))) {
        $ttlabsent = $tabsent - $od;
        } else {
        $ttlabsent = $tabsent;
        }
        } // ending of if.
        else if ($absent <= 0 && $present > 0) {
        $ddct = deduction($con, $mstr_id, $l_id, $year, $msdt, $mldt, $l_type, $present,$srvc_id);
        $ttlabsent = $ddct[0];
        $od = 0;
        } else {
        $ttlabsent = 0;
        $od = 0;
        }
        } else if ($l_type == 'project') {
        if ($absent > 0) {
        $ddctn = deduction($con, $mstr_id, $l_id, $year, $msdt, $mldt, $l_type, $present,$srvc_id);
        $ttlabsent = $absent + $ddctn[0];
        } // ending of if.
        else if ($absent <= 0 && $present > 0) {
        $ddctn = deduction($con, $mstr_id, $l_id, $year, $msdt, $mldt, $l_type, $present,$srvc_id);
        $ttlabsent = $ddctn[0];
        } else {
        $ttlabsent = 0;
        }
        } else {
        $ttlabsent = 0;
        }
       //Absent Days Calculations ends here..................................................
       //Off Days Calculations...............................................................
                 
    
                    $startDate = strtotime($msdt);
                    $endDate = strtotime($mldt);
                    
                    $sundaysc = array();
                    
                    while($startDate <= $endDate){
                      $dayOfWeek = date('w', $startDate);
                        if ($dayOfWeek == 0) {
                           $sundaysc[] = date('Y-m-d',$startDate);
                          }
                      $startDate = strtotime('+1 day', $startDate);
                    }
                //Checking wheather the array is empty or not...
                if (empty($sundaysc)) {
                    $sundays=0;
                }else{
                //$xy='2023-04-01';
                $date1 = date('Y-m-d', strtotime($msdt.'+5 days'));
                end($sundaysc);         // move the internal pointer to the end of the array
                $lkey = key($sundaysc);
                $sundays=0;
              
                 for($x=0;$x<=$lkey;$x++)
                   {     
                     if($sundaysc[$x] == $msdt)
                       {
                          
                         $qry = mysqli_query($con,"SELECT COUNT(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= DATE_ADD('$sundaysc[$x]', INTERVAL 1 DAY) AND `pdate` <= DATE_ADD('$sundaysc[$x]', INTERVAL 5 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                         AND `pdate` NOT IN(SELECT a.`pdate` FROM `hr_attendance_mstr` a, `hr_outstation_duty` b WHERE b.`p_name`=a.`mstr_emp_id` AND a.`pdate`=`hr_attendance_mstr`.`pdate` AND a.`mstr_emp_id`=`hr_attendance_mstr`.`mstr_emp_id` AND a.`pdate` >= date(b.`intime`) AND a.`pdate` <= date(b.`outtime`) AND b.`od_status`='Approved')");
                         $qryrs = mysqli_fetch_object($qry);
                         if($qryrs->num != '5')
                          { $sundays=$sundays+1; }
                       }
                     else if($msdt < $sundaysc[$x] && $sundaysc[$x] < $date1)
                       {
                          $qry =  mysqli_query($con,"SELECT `pdate` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= '$msdt' AND `pdate` <= DATE_ADD('$msdt', INTERVAL 5 DAY) AND `in_app_status` IN ('1','3') 
                         UNION (SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated` >= '$msdt' AND `dated` <= DATE_ADD('$msdt', INTERVAL 5 DAY) AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                         UNION (SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`mstr_emp_id`='$mstr_id' AND x.`pdate` >= '$msdt' AND x.`pdate` <= DATE_ADD('$msdt', INTERVAL 5 DAY) 
                             AND EXISTS(SELECT x.`pdate` FROM `hr_outstation_duty` y WHERE y.`p_name`='$mstr_id' AND x.`pdate` >= date(y.`intime`) AND x.`pdate` <= date(y.`outtime`) AND y.`od_status`='Approved'))");
                        $qrytrw = mysqli_num_rows($qry);
                         
                         
                         if($qrytrw > '0')
                         { $sundays=$sundays+1; }
                        // echo "SELECT count(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='427' AND `pdate` BETWEEN '$xy' AND '$sundays[$x]' AND `in_app_status` IN ('1','3') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='427' AND (y.`first_approve_status`='1' AND x.`cancel_status`='1') )";
                      }
                    else{
                         $qry =  mysqli_query($con,"SELECT COUNT(*) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= DATE_ADD('$sundaysc[$x]', INTERVAL -5 DAY) AND `pdate` <= DATE_ADD('$sundaysc[$x]', INTERVAL -1 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )
                         AND `pdate` NOT IN(SELECT a.`pdate` FROM `hr_attendance_mstr` a, `hr_outstation_duty` b WHERE b.`p_name`=a.`mstr_emp_id` AND a.`pdate`=`hr_attendance_mstr`.`pdate` AND a.`mstr_emp_id`=`hr_attendance_mstr`.`mstr_emp_id` AND a.`pdate` >= date(b.`intime`) AND a.`pdate` <= date(b.`outtime`) AND b.`od_status`='Approved')");
                        $qryrs = mysqli_fetch_object($qry);
                       if($qryrs->num != '5')
                         { $sundays=$sundays+1; }
                        }
                      }
                 $sundays;
                }
    
              $ttlhldy = mysqli_query($con,"SELECT COUNT(*) as holidays FROM hr_common_holidays x, hr_holidays y  WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year' AND x.dated >= '$msdt' AND x.dated <= '$mldt'");
                
                 
              $ttlhldyrs = mysqli_fetch_array($ttlhldy);
			   $ttlholidy = $ttlhldyrs['holidays'];
              $ttladhldy = mysqli_query($con,"SELECT COUNT(*) as addholiday FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.office='$l_id' AND y.year='$year' AND x.dated >= '$msdt' AND x.dated <= '$mldt'");
              
              $ttladhldyrs = mysqli_fetch_array($ttladhldy);
			   $ttladholidy = $ttladhldyrs['addholiday'];
    
                  if($ttlholidy)
                  { $ttlholidy=$ttlholidy; }else{
                     $ttlholidy=0;
                  }
                  if($ttladholidy)
                  { $ttladholidy=$ttladholidy; }else{
                     $ttladholidy=0;
                  }
                  
                  
                // Off days=total holidays+total_additional_holidays_sundays
              $offdays=$ttlholidy+$ttladholidy+$sundays;
            if($l_type == 'office'){
                 if($offdays>0 && ($ttlpresent>0 || $tabsent == $od || ($tabsent != $od && $od > 2)))
                 {
                  $offday=$offdays;
                 }
                 else{
                  $offday = 0;
                 }
              }
            else{
                 if($offdays>0 && ($ttlpresent>0 || $tabsent == $od || ($tabsent != $od && $od > 2)))
                 {
                  $offday=$offdays;
                 }
                 else{
                  $offday = 0;
                 }  
              }
             
       //Off Days Calculations ends here...............................................................
       //OD(Out Station Duty) Calculations.............................................................
           if ($od > 0) {
                 $od = $od;
            } else {
                 $od = 0;
            }
       //OD(Out Station Duty) Calculations ends here.............................................................
       $attcal = array($present,$ttlpresent,$ttlabsent,$offday,$od,$absent);
   return $attcal;
}
//Function to return fetch component of EARLY, LATE and REPORT.....................................................................................
function attendanceComponents($con,$msdt,$mldt,$mstr_id,$year)
{
       $ftch = mysqli_query($con,"SELECT `srvc_reg_id`,`pdate`, `loc_id`, `loc_type` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= '$msdt' AND `pdate` <= '$mldt'");
       //$ftchrs = mysqli_fetch_object($ftch);
       $num=mysqli_num_rows($ftch);
       $i=1;
       $ttlpresentdy=0;
       $ttlabsentdy=0;
       $offdays=0;
       $ods=0;
       $absents =0;
       while($ftchrs = mysqli_fetch_object($ftch))
       {
           $srvc_id = $ftchrs->srvc_reg_id;
        if($i == 1)
        {  
           $loc_id=$ftchrs->loc_id;
           $startdt = $ftchrs->pdate;
           $loc_typ = $ftchrs->loc_type;
         }
       if($i!=1 && $loc_id!=$ftchrs->loc_id)
         {
           
           $loc2=$ftchrs->loc_id;
           $startdt2 = $ftchrs->pdate;
           $loc_typ2 = $ftchrs->loc_type;
           $enddt = date('Y-m-d', strtotime('-1 day', strtotime($ftchrs->pdate)));
           //Calling function
           $attcom = attendanceCalculation($con,$startdt,$enddt,$mstr_id,$year,$loc_id,$loc_typ,$srvc_id);
           
            $startdt=$startdt2;
            $loc_id=$loc2;
            $loc_typ=$loc_typ2;
            $ttlpresentdy = $ttlpresentdy+$attcom[1];
            $ttlabsentdy = $ttlabsentdy+$attcom[2];
            $offdays = $offdays+$attcom[3];
            $ods = $ods+$attcom[4];
            $absents = $absents+$attcom[5];
    }
    
    if($i == $num)
    {  
        $enddt = date('Y-m-d',  strtotime($ftchrs->pdate));
        $attcom = attendanceCalculation($con,$startdt,$enddt,$mstr_id,$year,$loc_id,$loc_typ,$srvc_id);
                                      
        $ttlpresentdy = $ttlpresentdy+$attcom[1];
        $ttlabsentdy = $ttlabsentdy+$attcom[2];
        $offdays = $offdays+$attcom[3];
        $ods = $ods+$attcom[4];
        $absents = $absents+$attcom[5];
    }
      $i++; 
}
       $attcomponent = array($ttlpresentdy,$ttlabsentdy,$offdays,$ods,$absents);
       // $attcomponent = array($startdt,$enddt,$mstr_id,$year,$loc_id,$loc_typ,$srvc_id);
   return $attcomponent;
}
//Function to return status per day and its details.................................................................................
function attStatus($con, $newDate, $year, $loc_id, $loc_type, $emp_id, $lcdcnt, $egdcnt) {
    $fetchdtl = mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate ='$newDate' AND status='1' GROUP BY pdate");
    $rs = mysqli_fetch_object($fetchdtl);
    $status = array();
    $desc = array();
    $srvc_id = $rs->srvc_reg_id;
    if(isset($loc_type) && $loc_type == 'office') {
             $year = date('Y',strtotime($newDate));
                                                   //---------------------------------------Checking wheather the day is holiday or not.
                                                      $holi = checkforHoliday($con,$newDate,$loc_id,$year);
                                                    // echo $holi;
                                                   //if($ftchhldyrs>0){echo $holiday = 'H'; }
                                                    
                                                   //---------------------------------------Checking wheather the day is sunday or not.
                                                    $ConverDateTomatch = checkSunday($newDate);
                                                   
                                                   
                                                   //---------------------------------------Checking wheather the day is Additional holiday or not.
                                                   
                                                   $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
                                                    
                                                   
                                                   //---------------------------------------Checking wheather the day is absent or present.
                                                   //Checking wheather full leave exist or not...
                                                    $ftchflrs = FullLeaveornot($con,$newDate,$emp_id);
                                                  
                                                    if($rs->in_app_status == '0'){
                                                      //Checking On Duty OD..
                                                       $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$newDate' AND DATE(outtime) = '$newDate' AND ofc_intime='Before' AND ofc_outtime='After' AND od_status='Approved' AND outtime_status='Approved'");
                                                       $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                                                       $pod = $chkondutyodrs->pod;
                                                      }
                                                    else if($rs->in_app_status == '0' || $rs->in_app_status == '2' || $rs->in_app_status == '4' || $rs->in_app_status == '5'){
                                                       //Checking wheather Out Station Duty exist or not...
                                                     
                                                       $od = ODPresentorNot($con,$newDate,$emp_id);
                                                       }
                                                    else{
                                                     
                                                     //Checking On Duty OD..
                                                     $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$newDate' AND DATE(outtime) = '$newDate' AND od_status='Approved' ");
                                                     $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                                                     $pod = $chkondutyodrs->pod;
                                                     
                                                     //Checking wheather 1st half leave exist or not...
                                                     $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' >= x.from_date AND '$newDate' <= x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                                                     $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                                                     $fhl = $ftch1sthlrw->fsthlf;
                                                     
                                                     //Checking wheather 2nd half leave exist or not...
                                                     $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' >= x.from_date AND '$newDate' <= x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                                                     
                                                     $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                                                     $shl = $ftch2ndhlrw->scndhlf;

                                                     
                                                     // Second deduction for punch out missing....
                                                    
                                                     $ftchouttime = mysqli_query($con,"SELECT COUNT(*) AS hlfabs FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                                                AND (x.out_app_status='0' || x.out_app_status='2') AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id' 
                                                AND NOT EXISTS(SELECT z.* FROM hr_leave_app z WHERE z.name='$emp_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1') AND DAYNAME(x.pdate) not in ('Sunday') 
                                                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$loc_id' AND n.year='$year' AND m.dated = x.pdate)
                                                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND (p.ofc_intime='After' OR p.ofc_intime='Before') AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
                                                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
                                                     $ftchouttimerw = mysqli_fetch_object($ftchouttime);
                                                     $outnull = $ftchouttimerw->hlfabs;
                                                     
                                                     
                                                     
                                                     // First deduction for befor lunch time punch out....
                                                
                                                     $ttlfulabsnt1 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                                                AND ((x.out_app_status='1' AND x.p_out_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id'
                                                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.`dated`=x.`pdate` AND (y.fullday='fullday' OR y.fullday='1'))
                                                AND DAYNAME(pdate) not in ('Sunday') 
                                                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
                                                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
                                                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdateAND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
                                                     
                                                     $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt1);
                                                     
                                                     
                                                     
                                                     // Third deduction for after break punch out without approval....
                                                     /*$ttlhlfabsntpout3 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','2','3') 
                                                AND ((x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
                                                AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR ((x.out_app_status='2' OR x.out_app_status='3') AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
                                                AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id' 
                                                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND (y.second_half='2nd_half' OR y.second_half='0.5'))
                                                AND DAYNAME(pdate) NOT IN ('Sunday')
                                                AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= '$newDate' AND a.out_time > (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
                                                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
                                                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
                                                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                                                     $ttlhlfabsntpoutrw = mysqli_fetch_object($ttlhlfabsntpout3);
                                                     $ttlhlfabsntpoutrws = mysqli_num_rows($ttlhlfabsntpout3);
                                                
                                                */
                                                
                                                
                                                //Total halfday deduction as per punch in after break time but not taken any first half leave... .
                                                $ttlhlfabsntpin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                                                AND ((x.in_app_status='1' AND x.p_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
                                                AND x.p_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
                                                AND x.m_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' 
                                                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.second_half='0.5'))
                                                AND DAYNAME(pdate) NOT IN ('Sunday') 
                                                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
                                                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='Before' AND DATE(p.outtime)=x.pdate AND p.od_status= 'Approved')
                                                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved') AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate ");
                                                       
                                                
                                                     $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);

                                                      //Half day deduction for in time between 1 hr 10 minutes to 1:30 pm///
                                                $halfdydctnin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
                                                    
                                                     
                                                     $halfdydctninrw = mysqli_num_rows($halfdydctnin);
                                                
                                                if($newDate >'2023-02-28'){
                                                //Due to changes in query result may vary, thats why here two types of queries are used with date condition .  
                                                //Half day deduction for out time between 1.30 pm to early 45 minutes..
                                                $halfdydctnout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                                                AND (
                                                (x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$loc_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$loc_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < '$newDate' ORDER BY dated DESC LIMIT 1))) AS out_time)
                                                ) 
                                                OR 
                                                (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$loc_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$loc_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < '$newDate' ORDER BY dated DESC LIMIT 1))) AS out_time)
                                                )
                                                ) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' 
                                                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) 
                                                AND DAYNAME(pdate) NOT IN ('Sunday') 
                                                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
                                                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved') AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
                                                }else{
                                                $halfdydctnout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                                                AND (
                                                (x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
                                                ) 
                                                OR 
                                                (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
                                                )
                                                ) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' 
                                                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) 
                                                AND DAYNAME(pdate) NOT IN ('Sunday') 
                                                AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
                                                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
                                                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved') AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY x.pdate");
                                                }
                                                     $halfdydctnoutrw = mysqli_num_rows($halfdydctnout);
                                                
                                                     }
                                                
                                                 //Checking for off duty.
                                                  if($ConverDateTomatch == "sunday" || $holi>0 || $adhldy>0)
                                                  {
                                                      //Checking wheather Out Station Duty exist or not...
                                                     $offoddtl = mysqli_query($con,"SELECT COUNT(*) AS offod FROM hr_outstation_duty WHERE ((date(intime)<='$newDate' AND outtime='0000-00-00 00:00:00') OR ('$newDate' >= date(intime) AND '$newDate' <= date(outtime))) AND od_type='Offduty' AND od_status='Approved' AND p_name='$emp_id'");
                                                     $offoddtlrs = mysqli_fetch_object($offoddtl);
                                                     $offod=$offoddtlrs->offod;
                                                  }
                                                //Late Come Early Go deduction status.......................................
                                                
                                                
                                                //Late Come Count...
                                                $ttlqry4 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1)) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)");
                                                
                                                $latecmrw = mysqli_num_rows($ttlqry4);
                                                
                                                
                                                
                                                //Early Go Count......
                                                $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                                                
                                                $earlygorw = mysqli_num_rows($ttlfrtherly);
                                                
                                                
                                                //Sunday or not..
                                                //Holiday or not..
                                                //Additional Holiday....
                                                // echo $halfdydctnoutrw;
                                                if($ConverDateTomatch == "sunday"){ 
                                                   if($offod > 0) {
                                                        $statusa =  'OFF OD';
                                                        $stsdesca = 'You have taken Off duty OD for this day.';
                                                        
                                                    }else{
                                                        $statusa = 'S';
                                                        $stsdesca = 'This day is Sunday.';
                                                        
                                                    }
                                                     array_push($status,$statusa);
                                                     array_push($desc,$stsdesca);
                                                } 
                                                else if($holi>0){
                                                   if ($offod > 0) {
                                                        $statusa = 'OFF OD';
                                                        $stsdesca = 'You have taken Off duty OD for this day.';
                                                      }
                                                   else{
                                                        $statusa = 'H';
                                                        $stsdesca = 'This is a holiday.';
                                                       }
                                                        array_push($status,$statusa);
                                                        array_push($desc,$stsdesca);
                                                }
                                                else if($adhldy>0){
                                                    if ($offod > 0) {
                                                        $statusa = 'OFF OD';
                                                        $stsdesca = 'You have taken Off duty OD for this day.';
                                                    }
                                                     else{
                                                         $statusa = 'AH';
                                                         $stsdesca = 'This is a additional holiday.';
                                                    }
                                                     array_push($status,$statusa);
                                                     array_push($desc,$stsdesca);
                                                }
                                               
                                                
                                                if($rs->in_app_status == '0' || $rs->in_app_status == '2' || $rs->in_app_status == '4' || $rs->in_app_status == '5'){
                                                //echo 'hi';
                                                if($pod > 0)
                                                  {
                                                      $statusb = 'ON OD';
                                                      $stsdescb = 'You have taken on duty OD for this day.';
                                                  }
                                                else if($ftchflrs > 0)
                                                {
                                                      $statusb = 'FL';
                                                      $stsdescb = 'You have taken full leave for this day.';
                                                
                                                }
                                                else if($od>0)
                                                {
                                                
                                                      $statusb = 'OSD';
                                                      $stsdescb = 'You have taken outstation duty for this day.';
                                                }
                                                else if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0)
                                                {
                                                      $statusb = 'A';
                                                      $stsdescb = 'You are absent for this day. ';
                                                }
                                                else{
                                                    $statusb = '';
                                                      $stsdescb = '';
                                                }
                                                 array_push($status,$statusb);
                                                 array_push($desc,$stsdescb);
                                                
                                                }
                                                else{
                                                   
                                                if($ftchflrs>0)
                                                {
                                                      $statusc = 'FL';
                                                      $stsdescc = 'You have taken full leave for this day.';
                                                
                                                }
                                                else if($ttlfulabsntrw > 0 || $outnull>0)
                                                {
                                                
                                                      $statusc = 'A';
                                                      $stsdescc = 'Deduction is for before lunch time punch out or punch out missing for this day. ';
                                                
                                                }
                                                else if($ttlhlfabsntpinrw > 0 || $halfdydctninrw > 0 || $halfdydctnoutrw > 0)
                                                {
                                                $sum = $ttlhlfabsntpinrw + $halfdydctninrw + $halfdydctnoutrw;
                                                   if($sum > 1)
                                                    {   
                                                      $statusc = 'A';
                                                     }
                                                   else{
                                                  
                                                      $statusc = 'HD';
                                                     }
                                                    $stsdescc = 'Deduction is for punch in after break time and not taken any first half leave or deduction is for punch in between 1 hr 10 mnt to starting of lunch time or Half day deduction for out time between 1.30 pm to early 45 minutes. ';
                                                }
                                                else if($ttlfulabsntrw > 0)
                                                {
                                                
                                                    $statusc = 'A';
                                                    $stsdescc = 'Deduction for before lunch time punch out';
                                                
                                                }
                                                else{
                                                    $statusc = 'P';
                                                    $stsdescc = 'You are present for this day';
                                                }
                                                 array_push($status,$statusc);
                                                 array_push($desc,$stsdescc);
                                                
                                                 //echo $latecmrw;
                                                //echo $earlygorw;
                                                //Late Come deduction....
                                                
                                               if($latecmrw > 0 && $lcdcnt == 0)
                                                {
                                                
                                                $lcdcnt ++;
                                                }
                                                else if($latecmrw > 0 && $lcdcnt != 0)
                                                {
                                                   $statusd = 'FHD';
                                                   $stsdescd = 'Deduction for half day due to 1 hr late entry for more than 1 time.';
                                                   array_push($status,$statusd);
                                                   array_push($desc,$stsdescd);
                                                }
                                                
                                                //Early Go deduction....
                                                if($earlygorw > 0 && $egdcnt == 0)
                                                {
                                                
                                                $egdcnt ++;
                                                }
                                                else if($earlygorw > 0 && $egdcnt != 0)
                                                {
                                                    $statuse = 'SHD';
                                                    $stsdesce = 'Deduction for half day due to 1 hr early go for more than 1 time .';
                                                    array_push($status,$statuse);
                                                    array_push($desc,$stsdesce);
                                                }
                                                
                                                
                                                
                                                if($pod >0)
                                                {
                                                    $statusf = 'ON OD';
                                                    $stsdescf = 'You have taken on duty OD for this day.';
                                                }
                                                else if($fhl>0)
                                                {
                                                    $statusf = 'FHL';
                                                    $stsdescf = 'You have taken first half leave for this day.';
                                                }
                                                else if($shl>0)
                                                {
                                                    $statusf = 'SHL';
                                                    $stsdescf = 'You have taken second half leave for this day.';
                                                }
                                                
                                                array_push($status,$statusf);
                                                 array_push($desc,$descf);
                                                }
    } 
    else //Condition for Site Employee....
    {
           $year = date('Y',strtotime($newDate));
                                                   //---------------------------------------Checking wheather the day is holiday or not.
                                                      $holi = checkforHoliday($con,$newDate,$loc_id,$year);
                                                   
                                                    
                                                   //---------------------------------------Checking wheather the day is sunday or not.
                                                    $ConverDateTomatch = checkSunday($newDate);
                                                   
                                                   
                                                   //---------------------------------------Checking wheather the day is Additional holiday or not.
                                                   
                                                   $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
                                                
                                                
                                                   //---------------------------------------Checking wheather the day is absent or present.
                                                   //Checking wheather full leave exist or not...
                                                    $ftchflrs = FullLeaveornot($con,$newDate,$emp_id);
                                                
                                                  //Checking wheather 1st half leave exist or not...
                                                     $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' >= x.from_date AND '$newDate' <= x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                                                     $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                                                     $fhl = $ftch1sthlrw->fsthlf;
                                                     
                                                     //Checking wheather 2nd half leave exist or not...
                                                     $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' >= x.from_date AND '$newDate' <= x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                                                     
                                                     $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                                                     $shl = $ftch2ndhlrw->scndhlf;
                                                   
                                                   
                                                   
                                                   //Deductionssss...................
                                                    //Total fullday deduction as per fullday leave WITH punch in and out present... .
                                                $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3')) AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
                                                
                                                //Total halfday deduction as per fullday leave WITH punch in present... .
                                                $ttlhlfabsntout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('0','5')) AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5'))");
                                                
                                                
                                                //Total fullday deduction as per fullday leave WITH punch in present... .
                                                $ttlhlfabsntin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('0','5') AND x.out_app_status IN ('1','3')) AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5'))");
                                                
                                                //Half day deduction as per punch in status 0.
                                                $ttlhalfddctin = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('0','5') AND x.out_app_status='1' AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id'
                                                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) ");
                                                
                                                
                                                //Half day deduction as per punch out status 0.
                                                $ttlhalfddctout = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('1') AND x.out_app_status IN ('0','5') AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id'
                                                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) "); 
                                                
                                                
                                                $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
                                                $ttlhlfabsntoutrw = mysqli_num_rows($ttlhlfabsntout);
                                                $ttlhlfabsntinrw = mysqli_num_rows($ttlhlfabsntin);
                                                $ttlhalfddctinrw = mysqli_num_rows($ttlhalfddctin);
                                                $ttlhalfddctoutrw = mysqli_num_rows($ttlhalfddctout);
                                                     
                                                  
                                                   if($ConverDateTomatch == "sunday"){ 
                                                            $statush = 'S';
                                                            $stsdesch = 'This day is Sunday.';
                                                       
                                                   } 
                                                   else if($holi>0){ 
                                                   
                                                            $statush = 'H';
                                                            $stsdesch = 'This day is Holiday.';
                                                   }
                                                   else if($adhldy>0){ 
                                                   
                                                            $statush = 'AH';
                                                            $stsdesch = 'This day is Addional Holiday.';
                                                   }
                                                   else if($ftchflrs >0){ 
                                                   
                                                            $statush = 'FL';
                                                            $stsdesch = 'You have taken full leave for this day..';
                                                   }
                                                   else if($fhl>0){ 
                                                            $statush = 'FHL';
                                                            $stsdesch = 'You have taken first half leave for this day.';
                                                       
                                                   }
                                                   else if($shl>0){ 
                                                   
                                                            $statush = 'SHL';
                                                            $stsdesch = 'You have taken second half leave for this day..';
                                                   }
                                                       array_push($status,$statush);
                                                       array_push($desc,$stsdesch);
                                                
                                                    if($rs->in_app_status == '1' && $rs->out_app_status != '1')
                                                    {
                                                         
                                                        if($fhl >0)
                                                         {
                                                            
                                                             $statusg = 'A';
                                                             $stsdescg = 'You have taken second half leave for this day.';
                                                         }
                                                        else if($ftchflrs <= 0){
                                                            $statusg = 'FHP';
                                                            $stsdescg = 'You have taken second half leave for this day.';
                                                        }
                                                    }
                                                    else if($rs->in_app_status != '1' && $rs->out_app_status == '1')
                                                    {
                                                        if($shl >0)
                                                         {
                                                            $statusg = 'A';
                                                            $stsdescg = 'You have taken second half leave for this day.';
                                                         }
                                                        else if($ftchflrs <= 0){
                                                            $statusg = 'SHP';
                                                            $stsdescg = 'You have taken second half leave for this day.';
                                                        }
                                                    }
                                                    else if($rs->in_app_status == '1' && $rs->out_app_status == '1' && $ftchflrs <= 0)
                                                    {
                                                            $statusg = 'P';
                                                            $stsdescg = 'You have taken second half leave for this day.';
                                                        
                                                    }
                                                    else
                                                    {
                                                         if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0 && $ftchflrs <= 0)
                                                         {
                                                            $statusg = 'A';
                                                            $stsdescg = 'You are absent for this Day.';
                                                         }
                                                
                                                    }
                                                    array_push($status,$statusg);
                                                    array_push($desc,$stsdescg);
    }
   
  
    //$datareturn =array($xyz,$stsdesc,$lcdcnt,$egdcnt);
    $datareturn = array("status"=>$status,"desc"=>$desc,"ltcnt"=>$lcdcnt,"egocnt"=>$egdcnt);
    return $datareturn;
}
//Function to return half leave without any present value.................................................................................
function xyz($con, $msdt, $mldt, $mstr_id, $year) {
    $ftch = mysqli_query($con, "SELECT `pdate`, `loc_id`, `loc_type` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= '$msdt' AND `pdate` <= '$mldt'");
    //$ftchrs = mysqli_fetch_object($ftch);
    $num = mysqli_num_rows($ftch);
    $i = 1;
    $ttlpresentdy = 0;
    $ttlabsentdy = 0;
    $offdays = 0;
    $ods = 0;
    $absents = 0;
    while ($ftchrs = mysqli_fetch_object($ftch)) {
        if ($i == 1) {
            $loc_id = $ftchrs->loc_id;
            $startdt = $ftchrs->pdate;
            $loc_typ = $ftchrs->loc_type;
        }
        if ($i != 1 && $loc_id != $ftchrs->loc_id) {
            $loc2 = $ftchrs->loc_id;
            $startdt2 = $ftchrs->pdate;
            $loc_typ2 = $ftchrs->loc_type;
            $enddt = date('Y-m-d', strtotime('-1 day', strtotime($ftchrs->pdate)));
            //Calling function
           // $attcom = attendanceCalculation($con, $startdt, $enddt, $mstr_id, $year, $loc_id, $loc_typ);
            
            if($loc_typ == 'office'){
                $chkhlfcnt = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$startdt' AND x.from_date <= '$enddt' AND x.unique_id=y.unique_id AND y.dated >= '$startdt' AND y.dated <= '$enddt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')
AND y.dated NOT IN(

SELECT pdate FROM hr_attendance_mstr WHERE in_app_status IN ('1','3') AND pdate >= '$startdt' AND pdate <= '$enddt' AND mstr_emp_id = '$mstr_id' 
    AND DAYNAME(pdate) not in ('Sunday') 
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year') 
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$loc_id' AND k.year='$year') 
    AND pdate NOT IN (SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$startdt'AND date(intime) <= '$enddt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id')
    AND pdate NOT IN (SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$startdt'AND date(p.intime) <= '$enddt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' )
                UNION ALL SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$startdt'AND date(intime) <= '$enddt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$loc_id' AND k.year='$year')
      UNION ALL SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$startdt' AND date(p.intime) <= '$enddt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$loc_id' AND k.year='$year')
)");
            }
            else{
                $chkhlfcnt = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$startdt' AND x.from_date <= '$enddt' AND x.unique_id=y.unique_id AND y.dated >= '$startdt' AND y.dated <= '$enddt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')
AND y.dated NOT IN(

SELECT pdate FROM `hr_attendance_mstr` WHERE (`in_app_status`='1' OR `out_app_status`='1') AND `pdate` >= '$startdt' AND `pdate` <= '$enddt' 
AND DAYNAME(`pdate`) not in ('Sunday') 
AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) 
AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`)AND `mstr_emp_id` = '$mstr_id'

)");
            }
            $chkhlfcntrw = mysqli_num_rows($chkhlfcnt);
            $chkhlfcntrs = mysqli_fetch_object($chkhlfcnt);
            if($chkhlfcntrw > 0)
            {
                $hdyc = $chkhlfcntrw;
            }
            else{
                $hdyc=0;
            }
            
            $startdt = $startdt2;
            $loc_id = $loc2;
            $loc_typ = $loc_typ2;
            
        }
        if ($i == $num) {
            $enddt = date('Y-m-d', strtotime($ftchrs->pdate));
            //$attcom = attendanceCalculation($con, $startdt, $enddt, $mstr_id, $year, $loc_id, $loc_typ);
            if($loc_typ == 'office'){
                $chkhlfcnt = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$startdt' AND x.from_date <= '$enddt' AND x.unique_id=y.unique_id AND y.dated >= '$startdt' AND y.dated <= '$enddt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')
AND y.dated NOT IN(

SELECT pdate FROM hr_attendance_mstr WHERE in_app_status IN ('1','3') AND pdate >= '$startdt' AND pdate <= '$enddt' AND mstr_emp_id = '$mstr_id' 
    AND DAYNAME(pdate) not in ('Sunday') 
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year') 
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$loc_id' AND k.year='$year') 
    AND pdate NOT IN (SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$startdt'AND date(intime) <= '$enddt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id')
    AND pdate NOT IN (SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$startdt' AND date(p.intime) <= '$enddt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' )
                UNION ALL SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$startdt' AND date(intime) <= '$enddt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$loc_id' AND k.year='$year')
      UNION ALL SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$startdt' AND date(p.intime) <= '$enddt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$loc_id' AND k.year='$year')
)");
            }
            else{
                $chkhlfcnt = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$startdt' AND x.from_date <= '$enddt' AND x.unique_id=y.unique_id AND y.dated >= '$startdt' AND y.dated <= '$enddt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')
AND y.dated NOT IN(

SELECT pdate FROM `hr_attendance_mstr` WHERE (`in_app_status`='1' OR `out_app_status`='1') AND `pdate` >= '$startdt' AND `pdate` <= '$enddt' 
AND DAYNAME(`pdate`) not in ('Sunday') 
AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) 
AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`)AND `mstr_emp_id` = '$mstr_id'

)");
            }
            $chkhlfcntrw = mysqli_num_rows($chkhlfcnt);
            $chkhlfcntrs = mysqli_fetch_object($chkhlfcnt);
            if($chkhlfcntrw > 0)
            {
                $hdyc = $chkhlfcntrw;
            }
            else{
                $hdyc=0;
            }
        }
        $i++;
    }
    
    return $hdyc;
}
?>