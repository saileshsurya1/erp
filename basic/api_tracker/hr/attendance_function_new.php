<?php
// require_once('../../auth.php');
 require_once('../../config.php');
//Function to fetch total present days as per status
/*
function holidayCount($pdate,$l_id,$year){
  return "DAYNAME('$pdate') not in ('Sunday')
  AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
  AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')";
}
*/

// AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL) AND (od_in_type='Onduty' OR (od_out_type='Onduty' OR p_out_time!='00:00:00' OR (m_out_time!='00:00:00' AND out_app_status='3')))))
// AND ((p_in_time!='00:00:00' AND in_app_status='1') OR (m_in_time!='00:00:00' AND in_app_status='3') OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))) // correctedLine-07-10-2024
function TotalPresentDay($con,$msdt,$mldt,$l_id,$year,$mstr_id, $l_type) {
    if ($l_type == 'office'){
        //  AND `loc_type`='office'
        $present = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'
        AND ((p_in_time!='00:00:00' AND in_app_status='1') OR (m_in_time!='00:00:00' AND (in_app_status='3' OR (in_app_status='4' AND p_in_time!='00:00:00'))) OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL)))
        AND DAYNAME(pdate) not in ('Sunday')
        AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
        AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')";

        $ttlprsnt = mysqli_query($con, $present);
        $ttlprsntrs = mysqli_num_rows($ttlprsnt);
        return $present = $ttlprsntrs;
    } else if ($l_type == 'project'){
        // ((`in_app_status`='1' OR `out_app_status`='1') OR (`od_in_time` !='0000-00-00 00:00:00' AND `od_out_time` !='0000-00-00 00:00:00'))
        $ttlprsnt = mysqli_query($con, "SELECT DISTINCT `pdate` FROM `hr_attendance_mstr` WHERE
        (`in_app_status`='1' OR `out_app_status`='1')
        AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND DAYNAME(`pdate`) not in ('Sunday')
        AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`comm_app_status` = '1' AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`)
        AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`holiday_id`=k.`id` AND k.`add_app_status` = '1' AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`)
        AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))
        AND `mstr_emp_id` = '$mstr_id' GROUP BY `pdate`");
        return $present = mysqli_num_rows($ttlprsnt);
    } else { // Manufacturing
    // AND `shift`<>'A'
    //  AND DAYNAME(`pdate`) not in ('Sunday')
    //  AND `loc_type`='fact'
        $qrys = " AND `pdate` >= '$msdt' AND `pdate` <= '$mldt'
        AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`comm_app_status` = '1' AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`)
        AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`holiday_id`=k.`id` AND k.`add_app_status` = '1' AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`)
        AND `mstr_emp_id` = '$mstr_id' GROUP BY `pdate`";
        
        $odPresents = " AND `od_in_time` != '0000-00-00 00:00:00' AND `od_out_time` != '0000-00-00 00:00:00'";
        
        // echo "SELECT `pdate` FROM `hr_attendance_mstr` WHERE `duty_no`='1' $qrys";
        
        $ttlHlfPrsnt = mysqli_query($con, "SELECT DISTINCT `pdate` FROM `hr_attendance_mstr` WHERE `duty_no`='0.5' $qrys");
        $hlfPresent = mysqli_num_rows($ttlHlfPrsnt);
        $ttlOnePrsnt = mysqli_query($con, "SELECT DISTINCT `pdate` FROM `hr_attendance_mstr` WHERE `duty_no`='1' $qrys");
        $onePresent = mysqli_num_rows($ttlOnePrsnt);
        $ttlTwoPrsnt = mysqli_query($con, "SELECT DISTINCT `pdate` FROM `hr_attendance_mstr` WHERE `duty_no`='2' $qrys");
        $twoPresent = mysqli_num_rows($ttlTwoPrsnt);
        $ttlThreePrsnt = mysqli_query($con, "SELECT DISTINCT `pdate` FROM `hr_attendance_mstr` WHERE `duty_no`='3' $qrys");
        $threePresent = mysqli_num_rows($ttlThreePrsnt);
        $odPresents_qrys = mysqli_query($con, "SELECT DISTINCT `pdate` FROM `hr_attendance_mstr` WHERE (`duty_no`='' OR `duty_no`=null) $odPresents $qrys");
        $odPresentsssss = mysqli_num_rows($odPresents_qrys);
        return $present = ($hlfPresent*0.5) + $onePresent + ($twoPresent*2) + ($threePresent*3) + $odPresentsssss;
    }

}

// AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL) AND (od_in_type='Onduty' OR od_out_type='Onduty')))
function TotalPresentDay_updated($con,$msdt,$mldt,$l_id,$year,$mstr_id, $l_type) { // New Modification
    if ($l_type == 'office'){
        $ttlprsnt = mysqli_query($con,"SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'
        AND ((p_in_time!='00:00:00' OR p_out_time!='00:00:00') OR ((m_in_time!='00:00:00' AND in_app_status='3') AND ((m_out_time!='0000-00-00 00:00:00' AND out_app_status='3') OR p_out_time!='00:00:00' OR (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Onduty'))) OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Onduty') OR (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Onduty')))
        AND DAYNAME(pdate) not in ('Sunday')
        AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
        AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')");
        $ttlprsntrs = mysqli_num_rows($ttlprsnt);
        $present = $ttlprsntrs;
    } else {
        $ttlprsnt = mysqli_query($con, "SELECT `pdate` FROM `hr_attendance_mstr` WHERE
        (`in_app_status`='1' OR `out_app_status`='1')
        AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND DAYNAME(`pdate`) not in ('Sunday')
        AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`)
        AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`)
        AND `mstr_emp_id` = '$mstr_id' GROUP BY `pdate`");
        $present = mysqli_num_rows($ttlprsnt);
    }
    return $present;
}

// AND pdate IN (SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=hr_attendance_mstr.pdate AND (y.first_half='1st_half' OR y.second_half='2nd_half' OR y.fullday='fullday'))
// AND (p_in_time='00:00:00' AND (m_in_time='00:00:00' OR ((m_in_time!='00:00:00' AND in_app_status IN ('0','2','4','5')) OR (m_in_time!='00:00:00' AND in_app_status = '3' AND ((m_out_time!='00:00:00' AND out_app_status <> '3') AND p_out_time='00:00:00' AND (od_out_time='0000-00-00 00:00:00' OR od_out_time IS NULL))))) AND (od_in_time='0000-00-00 00:00:00' OR od_in_time IS NULL))
function TotalAbsentQuery($msdt,$mldt,$l_id,$year,$mstr_id,$l_type){ // New Modification
    if ($l_type == 'office') {
        // AND NOT EXISTS (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND b.cancel_status='0')
        $ttlabsent = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'
        AND (p_in_time='00:00:00' AND (m_in_time='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status IN ('0','2','4','5'))) AND (od_in_time='0000-00-00 00:00:00' OR od_in_time IS NULL))
        AND DAYNAME(pdate) not in ('Sunday')
        AND NOT EXISTS(SELECT x.dated FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`comm_app_status` = '1' AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `pdate`)
        AND NOT EXISTS(SELECT j.dated FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`add_app_status` = '1' AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `pdate`)";
    }else if ($l_type == 'project'){
        $ttlabsent = "SELECT `pdate` FROM `hr_attendance_mstr` WHERE `in_app_status` IN ('0','5') AND `out_app_status` IN ('0','5') AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND DAYNAME(`pdate`) not in ('Sunday') AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`comm_app_status` = '1' AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE  j.`holiday_id`=k.`id` AND k.`add_app_status` = '1' AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`) AND `mstr_emp_id` = '$mstr_id' AND `loc_type`='$l_type'";
    }else{ // Manufacture
        $ttlabsent = "SELECT `pdate` FROM `hr_attendance_mstr` WHERE (`duty_no` = '' OR `duty_no` = NULL) AND `od_in_time` = '0000-00-00 00:00:00' AND `od_out_time` = '0000-00-00 00:00:00' AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND DAYNAME(`pdate`) not in ('Sunday') AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`comm_app_status` = '1' AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE  j.`holiday_id`=k.`id` AND k.`add_app_status` = '1' AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`) AND `mstr_emp_id` = '$mstr_id' AND `loc_type`='$l_type'";
    }
    return $ttlabsent;
}



function TotalPresentDay_orginial($con,$msdt,$mldt,$l_id,$year,$mstr_id, $l_type)
{
    if ($l_type == 'office') {
    $ttlprsnt = mysqli_query($con,"SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE in_app_status IN ('1','3') AND pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id' 
    AND DAYNAME(pdate) not in ('Sunday') 
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year') 
    AND pdate NOT IN (SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$msdt' AND date(intime) <= '$mldt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id')
    AND pdate NOT IN (SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$msdt' AND date(p.intime) <= '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' )
                UNION ALL SELECT DISTINCT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$msdt'AND date(intime) <= '$mldt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id' AND od_status='Approved' AND outtime_status='Approved'  
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')
      UNION ALL SELECT DISTINCT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$msdt' AND date(p.intime) <= '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' AND od_status='Approved' AND outtime_status='Approved' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')");
         $ttlprsntrs = mysqli_num_rows($ttlprsnt);
    
        $present = $ttlprsntrs;
    }
    else{
         $ttlprsnt = mysqli_query($con, "SELECT `pdate` FROM `hr_attendance_mstr` WHERE (`in_app_status`='1' OR `out_app_status`='1') AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND DAYNAME(`pdate`) not in ('Sunday') AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`) AND `mstr_emp_id` = '$mstr_id' GROUP BY `pdate`");
        $present = mysqli_num_rows($ttlprsnt);
       
    }
   
    
    
    return $present;
}
function TotalPresentDay2($con,$msdt,$mldt,$l_id,$year,$mstr_id, $l_type)
{
    if ($l_type == 'office') {
    $ttlprsnt = mysqli_query($con,"SELECT pdate FROM hr_attendance_mstr WHERE in_app_status IN ('1','3') AND pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id' 
    AND DAYNAME(pdate) not in ('Sunday') 
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year') 
    AND pdate NOT IN (SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$msdt' AND date(intime) <= '$mldt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id')
    AND pdate NOT IN (SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$msdt' AND date(p.intime) <= '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' )
                UNION ALL SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$msdt'AND date(intime) <= '$mldt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id' AND od_status='Approved' AND outtime_status='Approved'  
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')
      UNION ALL SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$msdt' AND date(p.intime) <= '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' AND od_status='Approved' AND outtime_status='Approved' 
                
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
   
   
    
    return $present;
}
//Function to hold query for total absent
function TotalAbsentQuery_original($msdt,$mldt,$l_id,$year,$mstr_id,$l_type)
{
    if ($l_type == 'office') {
                 $ttlabsent = "SELECT b.`pdate` FROM `hr_attendance_mstr` b WHERE b.`in_app_status` IN ('0','2','4','5') AND b.`pdate` >= '$msdt' AND b.`pdate` <= '$mldt' AND `mstr_emp_id` = '$mstr_id' AND `loc_type`='$l_type' 
                 AND DAYNAME(b.`pdate`) not in ('Sunday') 
                 AND NOT EXISTS(SELECT x.dated FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = b.`pdate`) 
                 AND NOT EXISTS(SELECT j.dated FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = b.`pdate`) 
                 AND NOT EXISTS(SELECT pdate FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate`=b.`pdate` AND `in_app_status` IN ('1','3'))
                 AND NOT EXISTS(SELECT date(intime) FROM `hr_outstation_duty` WHERE `p_name`='$mstr_id' AND date(`intime`)=b.`pdate` AND date(`outtime`)=b.`pdate` AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `ofc_intime`='Before' AND `ofc_outtime`='After')
                 
                 AND NOT EXISTS(SELECT date(intime) FROM `hr_outstation_duty` WHERE `p_name`='$mstr_id' AND date(`intime`)=b.`pdate` AND date(`outtime`)=b.`pdate` AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `ofc_intime`='Before' AND TIME(`outtime`)>(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < b.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND TIME(`outtime`)<(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < b.`pdate` ORDER BY `dated` DESC LIMIT 1 )) GROUP BY `pdate`";
    }
    else{
                $ttlabsent = "SELECT `pdate` FROM `hr_attendance_mstr` WHERE `in_app_status` IN ('0','5') AND `out_app_status` IN ('0','5') AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND DAYNAME(`pdate`) not in ('Sunday') AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`) AND `mstr_emp_id` = '$mstr_id' AND `loc_type`='$l_type'";
    }

    
    return $ttlabsent;
}
//Function to check On duty OD without any Punch record
function Onodpresent($con,$mstr_id,$msdt,$mldt,$l_id)
{
    $oddtl = mysqli_query($con,"SELECT pdate FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND `in_status`='0' AND `out_status`='0'
    AND EXISTS(SELECT DATE(intime) FROM `hr_outstation_duty` WHERE date(`intime`) >= '$msdt' AND date(`intime`) <= '$mldt' AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `p_name`='$mstr_id' AND TIME(intime) <= (SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND TIME(OUTTIME) >= (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 ))
    AND EXISTS(SELECT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.name='$mstr_id' AND  y.dated = hr_attendance_mstr.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5') AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2'))");  
    $oddtlrw = mysqli_num_rows($oddtl);
    $oddtl2 = mysqli_query($con,"SELECT pdate FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND `in_status`='0' AND `out_status`='0' AND EXISTS(SELECT DATE(intime) FROM `hr_outstation_duty` WHERE date(`intime`) >= '$msdt' AND date(`intime`) <= '$mldt' AND `od_type`='Onduty' AND `od_status`='Approved' AND `outtime_status`='Approved' AND `p_name`='$mstr_id' AND TIME(intime) <= (SELECT STR_TO_DATE(`to_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND TIME(OUTTIME) >= (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < hr_attendance_mstr.`pdate` ORDER BY `dated` DESC LIMIT 1 )) AND EXISTS(SELECT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.name='$mstr_id' AND y.dated = hr_attendance_mstr.pdate AND (y.first_half='1st_half' OR y.first_half='0.5') AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2'))");
    $oddtl2rw = mysqli_num_rows($oddtl2);
    $odcnt=$oddtlrw + $oddtl2rw;
    return $odcnt;
}
//Function to check OD taken for the date or not(for single dates)
function ODPresentorNot_original($con,$dt,$mstr_id)
{
   $oddtl = mysqli_query($con,"SELECT COUNT(*) AS od FROM `hr_outstation_duty` WHERE ((date(`intime`)<='$dt' AND `outtime`='0000-00-00 00:00:00') OR ('$dt' >= date(`intime`) AND '$dt' <= date(`outtime`))) AND `od_type`='Outstation Duty' AND `od_status`='Approved' AND `p_name`='$mstr_id'");
    
    $oddtlrs = mysqli_fetch_object($oddtl);
    $odtaken = $oddtlrs->od;
    
    return $odtaken;
}

function ODPresentorNot($con, $startdt, $enddt, $loc_id, $mstr_id, $year)
{
    $ttlprsnt = mysqli_query($con,"SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$startdt' AND pdate <= '$enddt' AND mstr_emp_id = '$mstr_id'
    AND ((p_in_time='00:00:00' AND p_out_time='00:00:00') AND (m_in_time='00:00:00' AND in_app_status='0') AND (m_out_time='0000-00-00 00:00:00' AND out_app_status='0') AND ((od_in_time <> '0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Outstation Duty') OR (od_out_time <> '0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Outstation Duty')))
    AND DAYNAME(pdate) not in ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$loc_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$loc_id' AND k.year='$year')");
    $odtaken = mysqli_num_rows($ttlprsnt);
    return $odtaken;
}

//Function to check Leave taken for the date or not(for single dates)
function FullLeaveornot($con,$dt,$mstr_id)
{
   
    $leavetakeornot = mysqli_query($con,"SELECT COUNT(*) AS clv FROM `hr_leave_app` x,`hr_chk_leave` y WHERE x.`name`='$mstr_id' and '$dt' >= x.`from_date` AND '$dt' <= x.`to_date` AND x.`first_approve_status`='1' AND x.`unique_id`=y.`unique_id` AND y.`dated`='$dt' AND y.`cancel_status`='0' AND y.`fullday`='fullday'");
                                
    $leavetakeornotrs = mysqli_fetch_object($leavetakeornot);//-----------------exist in leave or not.
    $leavetakeornotcount = $leavetakeornotrs->clv;
    
    return $leavetakeornotcount;
}
// Function to calculate unapproved deductions
// First deduction for before lunch time punch out....
// Second deduction for punch out missing....
// Third deduction for after break punch out without approval....
//Fourth deduction for before lunch time out but not taken leave....
//Fifth deduction for after lumch time in but not taken first half leave....
function deduction_original($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$present,$srvc_id)
{
    
    //umesh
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
                $ttlhlfabsnt2 = mysqli_query($con,"SELECT x.`pdate` FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND (x.out_app_status='0' || x.out_app_status='2' || x.out_app_status='4' || x.out_app_status='5') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' 
                            AND NOT EXISTS(SELECT k.* FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND k.dated=x.pdate AND k.cancel_status='0') 
                            AND DAYNAME(x.pdate) not in ('Sunday') 
AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) 
AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$l_id' AND n.year='$year' AND m.dated = x.pdate)
AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND (p.ofc_intime='After' OR p.ofc_intime='Before') AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')
AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01') GROUP BY x.pdate");
               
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
          $onoddduct = mysqli_query($con,"SELECT date(p.intime) AS pdate FROM hr_attendance_mstr q, hr_outstation_duty p WHERE q.mstr_emp_id=p.p_name AND q.pdate=DATE(p.intime) AND q.in_status='0' AND q.out_status='0' AND date(p.intime) >= '$msdt' AND date(p.intime) <= '$mldt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year') GROUP BY q.pdate");
          //Fullday deduction after office time punch in......
          $flddctinaout = mysqli_query($con,"SELECT `pdate` FROM `hr_attendance_mstr` WHERE `in_app_status` IN ('1','3') AND `out_app_status` IN ('1','3') AND `p_in_time` > (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$l_id' AND `dated` < `hr_attendance_mstr`.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND `pdate` >= '$msdt' AND `pdate` <= '$mldt' AND `mstr_emp_id`='$mstr_id'
          AND DAYNAME(`pdate`) not in ('Sunday') 
                AND `pdate` NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year') 
                AND `pdate` NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year') 
                AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`intime`)= `hr_attendance_mstr`.`pdate` AND date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Onduty' AND p.`ofc_intime`='Before' AND p.`ofc_outtime`='After' AND `p_name`='$mstr_id' )
                AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Outstation Duty' AND p.`ofc_outtime`='After' AND `p_name`='$mstr_id' )
                AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')GROUP BY `hr_attendance_mstr`.pdate");
		
              $ttlfulabsntrs1 = mysqli_num_rows($ttlfulabsnt1);
              $ttlhlfabsntrs2 = mysqli_num_rows($ttlhlfabsnt2);
              //$ttlhlfabsntpoutrs3 = mysqli_num_rows($ttlhlfabsntpout3);
              $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
		      $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);
              $halfdydctninrw = mysqli_num_rows($halfdydctnin);
              $halfdydctnoutrw = mysqli_num_rows($halfdydctnout);
              $onoddductrw = mysqli_num_rows($onoddduct);
              $flddctinaoutrw = mysqli_num_rows($flddctinaout);
         
                $ddct = ($ttlfulabsntrs1 + $ttlfulabsntrw + $flddctinaoutrw + $ttlhlfabsntrs2 + ($ttlhlfabsntpinrw * 0.5) + ($halfdydctninrw * 0.5) + ($halfdydctnoutrw * 0.5) + ($onoddductrw * 0.5));
                $ttlpresent = $present - $ddct;
       
                $ddctvals = array($ddct,$ttlpresent,$ttlfulabsntrw);
             
               
          
                }
      else{
                //Total fullday deduction as per fullday leave WITH punch in and out present... .
               $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') OR x.out_app_status IN ('1','3')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
        
                //Total halfday deduction as per fullday leave WITH punch in present... .
                $ttlhlfabsntout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('0','5')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5'))");
         
        
                //Total fullday deduction as per fullday leave WITH punch in present... .
                $ttlhlfabsntin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('0','5') AND x.out_app_status IN ('1','3')) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5'))");
               
                //Half day deduction as per punch in status 0.
                $ttlhalfddctin = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('0','5') AND x.out_app_status='1' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5' OR y.fullday='fullday')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) ");
        
        
                //Half day deduction as per punch out status 0.
                $ttlhalfddctout = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('1') AND x.out_app_status IN ('0','5') AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id'
                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5' OR y.fullday='fullday')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) "); 
        
        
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

//*************** New Deduction Start */
function deduction($con,$mstr_id,$l_id,$year,$msdt,$mldt,$l_type,$presents,$srvc_id)
{
    if($l_type=='office'){
        $manual_punchout_notApproved_vls = manual_punchout_notApproved($con,$srvc_id,$mstr_id,$msdt,$mldt);
        $punch_miss_vls = punchout_missing($con,$srvc_id,$l_id,$year,$mstr_id,$msdt,$mldt,'0','1');
        $outBfrLunch_vls = present_outBeforeLunch($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt);
        $inAftrLunch_outLunchLelax_vls = inAftrLunch_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt);
        $inAftrLunch_outLunchInLelax_vls = inAftrLunch_outLunchInLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt);
        $inAftrLunch_outLunchInLelax_vls_b = inAftrLunch_outLunchInLelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt);
        $inAftrLunch_outInRelax_vls = inAftrLunch_outInRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt);
        $inAftrLunch_outWithoutRelax_vls = inAftrLunch_outWithoutRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt);
        // echo 'inAftrLunch_outWithoutRelax :- '.$inAftrLunch_outWithoutRelax.'.<br/>';
        $inAftrLunchLate_vls = inAftrLunchLate($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt);
        $inWithRelax_outAftrLunchBeforeRelax_vls = inWithRelax_outAftrLunchBeforeRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt);

        $inBeforeRelax_with_ninethirty = inBeforeRelax_with_ninethirty($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt);
        
        //if manual punch-in rejected with full leave
        $reject_manual_punchIn = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'
        AND (m_in_time!='00:00:00' AND in_app_status='4')
        AND DAYNAME(pdate) not in ('Sunday')
        AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
        AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
        $reject_manual_punchInFlLv = mysqli_num_rows($reject_manual_punchIn);


        // AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL) AND (od_in_type='Onduty' OR (od_out_type='Onduty' OR p_out_time!='00:00:00' OR (m_out_time!='00:00:00' AND out_app_status='3')))))
        $present = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'
        AND ((p_in_time!='00:00:00' AND in_app_status='1') OR (m_in_time!='00:00:00' AND in_app_status='3') OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL)))
        AND DAYNAME(pdate) not in ('Sunday')
        AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
        AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')";


        //if present without leave then function 1
        $presentWithoutLv_qry = mysqli_query($con, "$present
        AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND b.cancel_status='0')");
        $presentWithoutLv = mysqli_num_rows($presentWithoutLv_qry);
        if($presentWithoutLv>0){
            $dprCheckNoLv = '0'; //DPR
            $check_b_vls = '0';
            $manual_punchout_notApproved_notLv = 0;
            $punch_miss_notLv = 0;
            $outBfrLunch_notLv = 0;
            $inAftrLunch_outLunchLelax_notLv = 0;
            $inAftrLunch_outLunchInLelax_notLv = 0;
            $inAftrLunch_outInRelax_notLv = 0;
            $inAftrLunch_outWithoutRelax_notLv = 0;
            $inAftrLunchLate_notLv = 0;
            $inWithRelax_outAftrLunchBeforeRelax_notLv = 0;
            $inBeforeRelax_with_ninethirty_notLv = 0;
            while($rows = mysqli_fetch_object($presentWithoutLv_qry)){
                $pdate = $rows->pdate;
                
                //DPR Relax
                $dprQry = mysqli_query($con, "SELECT a.* FROM hr_dpr_emp_list a, hr_dpr_emp_main b WHERE a.emp_id='$mstr_id' AND a.main_request_no=b.request_no AND b.from_date <= '$pdate' AND b.last_relaxation_date >= '$pdate' AND b.status='1' AND (a.cancel_created_on='0000-00-00 00:00:00' OR (a.cancel_created_on<>'0000-00-00 00:00:00' AND a.cancel_request_no IN (SELECT c.cancel_request_no FROM hr_dpr_emp_cancel c WHERE c.status<>'1')))");
                $dprQryRow = mysqli_num_rows($dprQry);
                
                //----OT concept otornot
                /*
                $ftch_a = mysqli_query($con,"SELECT `loc_type` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` = '$pdate'");
                $ftch_c = mysqli_fetch_object($ftch_a);
                $ot_l_type = $ftch_c->loc_type;

                $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$mstr_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
                $otQry = mysqli_query($con, $otQry);
                $otQry = mysqli_fetch_object($otQry);
                $otornot = $otQry->otornot;
                if($otornot=='0' && $ot_l_type=='fact'){
                    $ot_att_chk = 1;
                }else{
                    $ot_att_chk = 0;
                }
                if($dprQryRow > 0 || $ot_att_chk == 1){
                }
                */
                //----OT concept

                if($dprQryRow > 0){
                    if ($manual_punchout_notApproved_vls > 0) {
                        $manual_punchout_notApproved_vls_a = manual_punchout_notApproved($con,$srvc_id,$mstr_id,$msdt,$mldt,$pdate);
                        $manual_punchout_notApproved_notLv = $manual_punchout_notApproved_notLv + $manual_punchout_notApproved_vls_a;
                    }
                    
                    //-------
                    if($punch_miss_vls > 0){
                        $punch_miss_a = punchout_missing($con,$srvc_id,$l_id,$year,$mstr_id,$msdt,$mldt,$pdate);
                        $punch_miss_notLv = $punch_miss_notLv + $punch_miss_a;
                    }
                    
                    //-------
                    if($outBfrLunch_vls > 0){
                        $outBfrLunch_a = present_outBeforeLunch($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $outBfrLunch_notLv = $outBfrLunch_notLv+$outBfrLunch_a;
                    }
                    
                    //-------
                    if($inAftrLunch_outLunchLelax_vls > 0){
                        $inAftrLunch_outLunchLelax_a = inAftrLunch_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outLunchLelax_notLv = $inAftrLunch_outLunchLelax_notLv+$inAftrLunch_outLunchLelax_a;
                    }
                    
                    //-------
                    if($inAftrLunch_outLunchInLelax_vls > 0  || $inAftrLunch_outLunchInLelax_vls_b > 0){
                        $inAftrLunch_outLunchInLelax_a = inAftrLunch_outLunchInLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outLunchInLelax_b = inAftrLunch_outLunchInLelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outLunchInLelax_notLv = $inAftrLunch_outLunchInLelax_notLv+$inAftrLunch_outLunchInLelax_a+$inAftrLunch_outLunchInLelax_b;
                        $check_b_vls = $check_b_vls + $inAftrLunch_outLunchInLelax_b;
                    }
                    
                    //-------
                    if($inAftrLunch_outInRelax_vls > 0){
                        $inAftrLunch_outInRelax_a = inAftrLunch_outInRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outInRelax_notLv = $inAftrLunch_outInRelax_notLv+$inAftrLunch_outInRelax_a;
                    }
                    
                    //-------
                    if($inAftrLunch_outWithoutRelax_vls > 0){
                         $inAftrLunch_outWithoutRelax_a = inAftrLunch_outWithoutRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outWithoutRelax_notLv = $inAftrLunch_outWithoutRelax_notLv+$inAftrLunch_outWithoutRelax_a;
                    }
                   
                    //-------
                    if($inAftrLunchLate_vls > 0){
                        $inAftrLunchLate_a = inAftrLunchLate($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunchLate_notLv = $inAftrLunchLate_notLv+$inAftrLunchLate_a;
                    }
                    
                    //-------
                    if($inWithRelax_outAftrLunchBeforeRelax_vls > 0){
                        $inWithRelax_outAftrLunchBeforeRelax_a = inWithRelax_outAftrLunchBeforeRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inWithRelax_outAftrLunchBeforeRelax_notLv = $inWithRelax_outAftrLunchBeforeRelax_notLv+$inWithRelax_outAftrLunchBeforeRelax_a;
                    }
                    //------
                    if($inBeforeRelax_with_ninethirty > 0){
                        $inBeforeRelax_with_ninethirty_a = inBeforeRelax_with_ninethirty($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inBeforeRelax_with_ninethirty_notLv = $inBeforeRelax_with_ninethirty_notLv+$inBeforeRelax_with_ninethirty_a;
                    }
                }else{
                    //DPR
                    $dprQry = mysqli_query($con, "SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$mstr_id' AND app_status='1' AND dpr_date='$pdate'");
                    $dprQryRow = mysqli_num_rows($dprQry);
                    if($dprQryRow > 0){
                        if ($manual_punchout_notApproved_vls > 0) {
                            $manual_punchout_notApproved_vls_a = manual_punchout_notApproved($con,$srvc_id,$mstr_id,$msdt,$mldt,$pdate);
                            $manual_punchout_notApproved_notLv = $manual_punchout_notApproved_notLv + $manual_punchout_notApproved_vls_a;
                        }
                        
                        //-------
                        if($punch_miss_vls > 0){
                            $punch_miss_a = punchout_missing($con,$srvc_id,$l_id,$year,$mstr_id,$msdt,$mldt,$pdate);
                            $punch_miss_notLv = $punch_miss_notLv + $punch_miss_a;
                        }
                        
                        //-------
                        if($outBfrLunch_vls > 0){
                            $outBfrLunch_a = present_outBeforeLunch($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                            $outBfrLunch_notLv = $outBfrLunch_notLv+$outBfrLunch_a;
                        }
                        
                        //-------
                        if($inAftrLunch_outLunchLelax_vls > 0){
                            $inAftrLunch_outLunchLelax_a = inAftrLunch_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                            $inAftrLunch_outLunchLelax_notLv = $inAftrLunch_outLunchLelax_notLv+$inAftrLunch_outLunchLelax_a;
                        }
                        
                        //-------
                        if($inAftrLunch_outLunchInLelax_vls > 0  || $inAftrLunch_outLunchInLelax_vls_b > 0){
                            $inAftrLunch_outLunchInLelax_a = inAftrLunch_outLunchInLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                            $inAftrLunch_outLunchInLelax_b = inAftrLunch_outLunchInLelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                            $inAftrLunch_outLunchInLelax_notLv = $inAftrLunch_outLunchInLelax_notLv+$inAftrLunch_outLunchInLelax_a+$inAftrLunch_outLunchInLelax_b;
                            $check_b_vls = $check_b_vls + $inAftrLunch_outLunchInLelax_b;
                        }
                        
                        //-------
                        if($inAftrLunch_outInRelax_vls > 0){
                            $inAftrLunch_outInRelax_a = inAftrLunch_outInRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                            $inAftrLunch_outInRelax_notLv = $inAftrLunch_outInRelax_notLv+$inAftrLunch_outInRelax_a;
                        }
                        
                        //-------
                        if($inAftrLunch_outWithoutRelax_vls > 0){
                             $inAftrLunch_outWithoutRelax_a = inAftrLunch_outWithoutRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                            $inAftrLunch_outWithoutRelax_notLv = $inAftrLunch_outWithoutRelax_notLv+$inAftrLunch_outWithoutRelax_a;
                        }
                       
                        //-------
                        if($inAftrLunchLate_vls > 0){
                            $inAftrLunchLate_a = inAftrLunchLate($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                            $inAftrLunchLate_notLv = $inAftrLunchLate_notLv+$inAftrLunchLate_a;
                        }
                        
                        //-------
                        if($inWithRelax_outAftrLunchBeforeRelax_vls > 0){
                            $inWithRelax_outAftrLunchBeforeRelax_a = inWithRelax_outAftrLunchBeforeRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                            $inWithRelax_outAftrLunchBeforeRelax_notLv = $inWithRelax_outAftrLunchBeforeRelax_notLv+$inWithRelax_outAftrLunchBeforeRelax_a;
                        }
                        //------
                        if($inBeforeRelax_with_ninethirty > 0){
                            $inBeforeRelax_with_ninethirty_a = inBeforeRelax_with_ninethirty($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                            $inBeforeRelax_with_ninethirty_notLv = $inBeforeRelax_with_ninethirty_notLv+$inBeforeRelax_with_ninethirty_a;
                        }
                    }else{
                        $dprCheckNoLv = $dprCheckNoLv + 1;
                    }
                }
            }
            //********
            // if($check_b_vls>0){
            //     $inAftrLunch_outLunchInLelax_notLv = $inAftrLunch_outLunchInLelax_notLv - 1;
            // }
            
        }

        //if present and full leave
        $flddn_qry = mysqli_query($con, "$present
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND b.cancel_status='0')");
        $flddn = mysqli_num_rows($flddn_qry);
        

        //if present and 1st half leave
        $first_hlv_fab_ddn_qry = mysqli_query($con, "$present
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.first_half='1st_half' OR b.first_half='0.5') AND a.first_approve_status='1' AND b.cancel_status='0')");
        $first_hlv_fab_ddn = mysqli_num_rows($first_hlv_fab_ddn_qry);
        if($first_hlv_fab_ddn>0){
            $dprCheck_1st = '0'; //DPR
            $punch_miss_1st = 0;
            $outBfrLunch_1st = 0;
            $inAftrLunch_outLunchLelax_1st = 0;
            $inAftrLunch_outLunchInLelax_1st = 0;
            $inAftrLunch_outInRelax_1st = 0;
            $inAftrLunch_outWithoutRelax_1st = 0;
            $inAftrLunchLate_1st = 0;
            $inWithRelax_outAftrLunchBeforeRelax_1st = 0;
            while($rows = mysqli_fetch_object($first_hlv_fab_ddn_qry)){
                $pdate = $rows->pdate;
                //DPR Relax
                $dprQry = mysqli_query($con, "SELECT a.* FROM hr_dpr_emp_list a, hr_dpr_emp_main b WHERE a.emp_id='$mstr_id' AND a.main_request_no=b.request_no AND b.from_date <= '$pdate' AND b.last_relaxation_date >= '$pdate' AND b.status='1' AND (a.cancel_created_on='0000-00-00 00:00:00' OR (a.cancel_created_on<>'0000-00-00 00:00:00' AND a.cancel_request_no IN (SELECT c.cancel_request_no FROM hr_dpr_emp_cancel c WHERE c.status<>'1')))");
                $dprQryRow = mysqli_num_rows($dprQry);
                
                //----OT concept otornot
                /*
                $ftch_a = mysqli_query($con,"SELECT `loc_type` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` = '$pdate'");
                $ftch_c = mysqli_fetch_object($ftch_a);
                $ot_l_type = $ftch_c->loc_type;

                $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$mstr_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
                $otQry = mysqli_query($con, $otQry);
                $otQry = mysqli_fetch_object($otQry);
                $otornot = $otQry->otornot;
                if($otornot=='0' && $ot_l_type=='fact'){
                    $ot_att_chk = 1;
                }else{
                    $ot_att_chk = 0;
                }
                if($dprQryRow > 0 || $ot_att_chk == 1){
                }
                */
                //----OT concept
                
                if($dprQryRow > 0){
                    $punch_miss_a = punchout_missing($con,$srvc_id,$l_id,$year,$mstr_id,$msdt,$mldt,$pdate);
                    $punch_miss_1st = $punch_miss_1st + $punch_miss_a;
                    //-------
                    $outBfrLunch_a = present_outBeforeLunch($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $outBfrLunch_1st = $outBfrLunch_1st+$outBfrLunch_a;
                    //-------
                    $inAftrLunch_outLunchLelax_a = inAftrLunch_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunch_outLunchLelax_1st = $inAftrLunch_outLunchLelax_1st+$inAftrLunch_outLunchLelax_a;
                    //-------
                    $inAftrLunch_outLunchInLelax_a = inAftrLunch_outLunchInLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunch_outLunchInLelax_1st = $inAftrLunch_outLunchInLelax_1st+$inAftrLunch_outLunchInLelax_a;
                    //-------
                    $inAftrLunch_outInRelax_a = inAftrLunch_outInRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunch_outInRelax_1st = $inAftrLunch_outInRelax_1st+$inAftrLunch_outInRelax_a;
                    //-------
                    $inAftrLunch_outWithoutRelax_a = inAftrLunch_outWithoutRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunch_outWithoutRelax_1st = $inAftrLunch_outWithoutRelax_1st+$inAftrLunch_outWithoutRelax_a;
                    //-------
                    $inAftrLunchLate_a = inAftrLunchLate($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunchLate_1st = $inAftrLunchLate_1st+$inAftrLunchLate_a;
                    //-------
                    $inWithRelax_outAftrLunchBeforeRelax_a = inWithRelax_outAftrLunchBeforeRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inWithRelax_outAftrLunchBeforeRelax_1st = $inWithRelax_outAftrLunchBeforeRelax_1st+$inWithRelax_outAftrLunchBeforeRelax_a;
                }else{
                    //DPR
                    $dprQry = mysqli_query($con, "SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$mstr_id' AND app_status='1' AND dpr_date='$pdate'");
                    $dprQryRow = mysqli_num_rows($dprQry);
                    if($dprQryRow > 0){
                        $punch_miss_a = punchout_missing($con,$srvc_id,$l_id,$year,$mstr_id,$msdt,$mldt,$pdate);
                        $punch_miss_1st = $punch_miss_1st + $punch_miss_a;
                        //-------
                        $outBfrLunch_a = present_outBeforeLunch($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $outBfrLunch_1st = $outBfrLunch_1st+$outBfrLunch_a;
                        //-------
                        $inAftrLunch_outLunchLelax_a = inAftrLunch_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outLunchLelax_1st = $inAftrLunch_outLunchLelax_1st+$inAftrLunch_outLunchLelax_a;
                        //-------
                        $inAftrLunch_outLunchInLelax_a = inAftrLunch_outLunchInLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outLunchInLelax_1st = $inAftrLunch_outLunchInLelax_1st+$inAftrLunch_outLunchInLelax_a;
                        //-------
                        $inAftrLunch_outInRelax_a = inAftrLunch_outInRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outInRelax_1st = $inAftrLunch_outInRelax_1st+$inAftrLunch_outInRelax_a;
                        //-------
                        $inAftrLunch_outWithoutRelax_a = inAftrLunch_outWithoutRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outWithoutRelax_1st = $inAftrLunch_outWithoutRelax_1st+$inAftrLunch_outWithoutRelax_a;
                        //-------
                        $inAftrLunchLate_a = inAftrLunchLate($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunchLate_1st = $inAftrLunchLate_1st+$inAftrLunchLate_a;
                        //-------
                        $inWithRelax_outAftrLunchBeforeRelax_a = inWithRelax_outAftrLunchBeforeRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inWithRelax_outAftrLunchBeforeRelax_1st = $inWithRelax_outAftrLunchBeforeRelax_1st+$inWithRelax_outAftrLunchBeforeRelax_a;
                    }else{
                        $dprCheck_1st = $dprCheck_1st + 1;
                    }
                }
            }
        }

        //if present and 2nd half leave
        
        $second_hlv_fab_ddn_qry = mysqli_query($con, "$present
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.second_half='2nd_half' OR b.second_half='0.5') AND a.first_approve_status='1' AND b.cancel_status='0')");
        $second_hlv_fab_ddn = mysqli_num_rows($second_hlv_fab_ddn_qry);
        if($second_hlv_fab_ddn>0){
            $dprCheck_2nd = '0'; //DPR
            $punch_miss_2nd = 0;
            $outBfrLunch_2nd = 0;
            $inAftrLunch_outLunchLelax_2nd = 0;
            $inAftrLunch_outLunchInLelax_2nd = 0;
            $inAftrLunch_outInRelax_2nd = 0;
            $inAftrLunch_outWithoutRelax_2nd = 0;
            $inAftrLunchLate_2nd = 0;
            $inWithRelax_outAftrLunchBeforeRelax_2nd = 0;
            while($rows = mysqli_fetch_object($second_hlv_fab_ddn_qry)){
                $pdate = $rows->pdate;
                //DPR Relax
                $dprQry = mysqli_query($con, "SELECT a.* FROM hr_dpr_emp_list a, hr_dpr_emp_main b WHERE a.emp_id='$mstr_id' AND a.main_request_no=b.request_no AND b.from_date <= '$pdate' AND b.last_relaxation_date >= '$pdate' AND b.status='1' AND (a.cancel_created_on='0000-00-00 00:00:00' OR (a.cancel_created_on<>'0000-00-00 00:00:00' AND a.cancel_request_no IN (SELECT c.cancel_request_no FROM hr_dpr_emp_cancel c WHERE c.status<>'1')))");
                $dprQryRow = mysqli_num_rows($dprQry);
                
                //----OT concept otornot
                /*
                $ftch_a = mysqli_query($con,"SELECT `loc_type` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` = '$pdate'");
                $ftch_c = mysqli_fetch_object($ftch_a);
                $ot_l_type = $ftch_c->loc_type;

                $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$mstr_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
                $otQry = mysqli_query($con, $otQry);
                $otQry = mysqli_fetch_object($otQry);
                $otornot = $otQry->otornot;
                if($otornot=='0' && $ot_l_type=='fact'){
                    $ot_att_chk = 1;
                }else{
                    $ot_att_chk = 0;
                }
                if($dprQryRow > 0 || $ot_att_chk == 1){
                }
                */
                //----OT concept
                
                if($dprQryRow > 0){
                    $punch_miss_a = punchout_missing($con,$srvc_id,$l_id,$year,$mstr_id,$msdt,$mldt,$pdate);
                    $punch_miss_2nd = $punch_miss_2nd + $punch_miss_a;
                    //-------
                    $outBfrLunch_a = present_outBeforeLunch($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $outBfrLunch_2nd = $outBfrLunch_2nd+$outBfrLunch_a;
                    //-------
                    $inAftrLunch_outLunchLelax_a = inAftrLunch_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunch_outLunchLelax_2nd = $inAftrLunch_outLunchLelax_2nd+$inAftrLunch_outLunchLelax_a;
                    //-------
                    $inAftrLunch_outLunchInLelax_a = inAftrLunch_outLunchInLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunch_outLunchInLelax_2nd = $inAftrLunch_outLunchInLelax_2nd+$inAftrLunch_outLunchInLelax_a;
                    //-------
                    $inAftrLunch_outInRelax_a = inAftrLunch_outInRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunch_outInRelax_2nd = $inAftrLunch_outInRelax_2nd+$inAftrLunch_outInRelax_a;
                    //-------
                    $inAftrLunch_outWithoutRelax_a = inAftrLunch_outWithoutRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunch_outWithoutRelax_2nd = $inAftrLunch_outWithoutRelax_2nd+$inAftrLunch_outWithoutRelax_a;
                    //-------
                    $inAftrLunchLate_a = inAftrLunchLate($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inAftrLunchLate_2nd = $inAftrLunchLate_2nd+$inAftrLunchLate_a;
                    //-------
                    $inWithRelax_outAftrLunchBeforeRelax_a = inWithRelax_outAftrLunchBeforeRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                    $inWithRelax_outAftrLunchBeforeRelax_2nd = $inWithRelax_outAftrLunchBeforeRelax_2nd+$inWithRelax_outAftrLunchBeforeRelax_a;
                }else{
                    //DPR
                    $dprQry = mysqli_query($con, "SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$mstr_id' AND app_status='1' AND dpr_date='$pdate'");
                    $dprQryRow = mysqli_num_rows($dprQry);
                    if($dprQryRow > 0){
                        $punch_miss_a = punchout_missing($con,$srvc_id,$l_id,$year,$mstr_id,$msdt,$mldt,$pdate);
                        $punch_miss_2nd = $punch_miss_2nd + $punch_miss_a;
                        //-------
                        $outBfrLunch_a = present_outBeforeLunch($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $outBfrLunch_2nd = $outBfrLunch_2nd+$outBfrLunch_a;
                        //-------
                        $inAftrLunch_outLunchLelax_a = inAftrLunch_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outLunchLelax_2nd = $inAftrLunch_outLunchLelax_2nd+$inAftrLunch_outLunchLelax_a;
                        //-------
                        $inAftrLunch_outLunchInLelax_a = inAftrLunch_outLunchInLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outLunchInLelax_2nd = $inAftrLunch_outLunchInLelax_2nd+$inAftrLunch_outLunchInLelax_a;
                        //-------
                        $inAftrLunch_outInRelax_a = inAftrLunch_outInRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outInRelax_2nd = $inAftrLunch_outInRelax_2nd+$inAftrLunch_outInRelax_a;
                        //-------
                        $inAftrLunch_outWithoutRelax_a = inAftrLunch_outWithoutRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunch_outWithoutRelax_2nd = $inAftrLunch_outWithoutRelax_2nd+$inAftrLunch_outWithoutRelax_a;
                        //-------
                        $inAftrLunchLate_a = inAftrLunchLate($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inAftrLunchLate_2nd = $inAftrLunchLate_2nd+$inAftrLunchLate_a;
                        //-------
                        $inWithRelax_outAftrLunchBeforeRelax_a = inWithRelax_outAftrLunchBeforeRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
                        $inWithRelax_outAftrLunchBeforeRelax_2nd = $inWithRelax_outAftrLunchBeforeRelax_2nd+$inWithRelax_outAftrLunchBeforeRelax_a;
                    }else{
                        $dprCheck_2nd = $dprCheck_2nd + 1;
                    }
                }
            }
        }

        // echo '<br>000 - flddnlv :- '.$flddn;


       


        if($reject_manual_punchInFlLv > 0){
            $reject_manual_punchInFlLvVls = $reject_manual_punchInFlLv;
        }
        if($flddn>0){
            $flddnVls = $flddn;
            $stsVls = 'FL';
        }
        if($first_hlv_fab_ddn > 0){
            // $withFirsthlf = $punch_miss_1st + $outBfrLunch_1st + $inAftrLunch_outLunchLelax_1st + ($inAftrLunch_outLunchInLelax_1st * 0.5) + ($inAftrLunch_outInRelax_1st * 0.5) + $inAftrLunch_outWithoutRelax_1st + $inAftrLunchLate_1st + ($inWithRelax_outAftrLunchBeforeRelaxVls_1st * 0.5);
            // $withFirsthlf = $inAftrLunchLate_1st * 0.5; // DPR Not
            $withFirsthlf = ($dprCheck_1st * 0.5) + $inAftrLunchLate_1st * 0.5;
        }
        if($second_hlv_fab_ddn > 0){
            // $withSecondhlf = $punch_miss_2nd + $outBfrLunch_2nd + $inAftrLunch_outLunchLelax_2nd + ($inAftrLunch_outLunchInLelax_2nd * 0.5) + ($inAftrLunch_outInRelax_2nd * 0.5) + $inAftrLunch_outWithoutRelax_2nd + $inAftrLunchLate_2nd + ($inWithRelax_outAftrLunchBeforeRelax_2nd * 0.5);
            // $withSecondhlf = $outBfrLunch_2nd * 0.5; // DPR Not
            $withSecondhlf = ($dprCheck_2nd * 0.5) + ($outBfrLunch_2nd * 0.5);
        }
        if($presentWithoutLv > 0){
            
            // echo 'inWithRelax_outAftrLunchBeforeRelax :- '.$inWithRelax_outAftrLunchBeforeRelax.'.<br/><br/>';
            
            $withFullDay = $dprCheckNoLv + $manual_punchout_notApproved_notLv + $punch_miss_notLv + $outBfrLunch_notLv + $inAftrLunch_outLunchLelax_notLv + ($inAftrLunch_outLunchInLelax_notLv * 0.5) + ($inAftrLunch_outInRelax_notLv * 0.5) + $inAftrLunch_outWithoutRelax_notLv + $inAftrLunchLate_notLv + ($inWithRelax_outAftrLunchBeforeRelax_notLv * 0.5) + ($inBeforeRelax_with_ninethirty_notLv * 0.5);
            
            /*
            $manual_punchout_notApprovedVls = $manual_punchout_notApproved_vls;
            
            $punch_missVls = $punch_miss_vls;
            $outBfrLunchVls = $outBfrLunch_vls;
            $inAftrLunch_outLunchLelaxVls = $inAftrLunch_outLunchLelax_vls;
            $inAftrLunch_outLunchInLelaxVls = $inAftrLunch_outLunchInLelax_vls * 0.5;
            $inAftrLunch_outInRelaxVls = $inAftrLunch_outInRelax_vls * 0.5;
            $inAftrLunch_outWithoutRelaxVls = $inAftrLunch_outWithoutRelax_vls;
            $inAftrLunchLateVls = $inAftrLunchLate_vls;
            $inWithRelax_outAftrLunchBeforeRelaxVls = $inWithRelax_outAftrLunchBeforeRelax_vls * 0.5;
             
            $withFullDay = $manual_punchout_notApprovedVls + $punch_missVls + $outBfrLunchVls + $inAftrLunch_outLunchLelaxVls + $inAftrLunch_outLunchInLelaxVls + $inAftrLunch_outInRelaxVls + $inAftrLunch_outWithoutRelaxVls + $inAftrLunchLateVls + $inWithRelax_outAftrLunchBeforeRelaxVls;
            if($first_hlv_fab_ddn > 0 || $second_hlv_fab_ddn > 0 || $flddnVls > 0){
                $withFullDay = '0';
            }
            */
            
            /*
            echo 'manual_punchout_notApproved_vls :- '.$manual_punchout_notApproved_notLv.'.<br/>';
            echo 'punch_miss_vls :- '.$punch_miss_notLv.'.<br/>';
            echo 'outBfrLunch_vls :- '.$outBfrLunch_notLv.'.<br/>';
            echo 'inAftrLunch_outLunchLelax_vls :- '.$inAftrLunch_outLunchLelax_notLv.'.<br/>';
            echo 'inAftrLunch_outLunchInLelaxVls :- '.$inAftrLunch_outLunchInLelax_notLv * 0.5.'.<br/>';
            echo 'inAftrLunch_outInRelaxVls :- '.$inAftrLunch_outInRelax_notLv * 0.5.'.<br/>';
            echo 'inAftrLunch_outWithoutRelaxVls :- '.$inAftrLunch_outWithoutRelax_notLv.'.<br/>';
            echo 'inAftrLunchLateVls :- '.$inAftrLunchLate_notLv.'.<br/>';
            echo 'inWithRelax_outAftrLunchBeforeRelaxVls :- '.$inWithRelax_outAftrLunchBeforeRelax_notLv * 0.5.'.<br/><br/>';
            */
            
        }

        // echo '<br/>Deduction : '.$flddnVls.'---'.$withFullDay.'---'.($first_hlv_fab_ddn * 0.5).'---'.($second_hlv_fab_ddn * 0.5).'---'.$presents;

        $deductVls = $flddnVls + $withFullDay + ($first_hlv_fab_ddn * 0.5) + ($second_hlv_fab_ddn * 0.5) + $withSecondhlf + $withFirsthlf;
        $ttlpresent = $presents - $deductVls;
        $ddctvals = array($deductVls,$ttlpresent,$flddnVls);
        
        // echo "<script>console.log('Deduction :- ".$presents."');</script>";
        
        
        // $deductValue[]=['stsVls'=>$stsVls,'deductVls'=>$deductVls];

    } else if($l_type=='project'){ // Project

        // from-to date with emp_id
        $dateWithEmpID = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";

        // type = Project, and not in Holiday
        $notHoliday = "AND loc_type = 'project'
        AND DAYNAME(pdate) not in ('Sunday')
        AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
        AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')";

        // if not (off days and holidays and additional holidays location type project)
        $offdayDeduct_qry = mysqli_query($con, "$dateWithEmpID $notHoliday");
        $offdayDeduct = mysqli_num_rows($offdayDeduct_qry);

        // if in=1 and out =1
        $fullPresent_qry = mysqli_query($con, "$dateWithEmpID AND in_app_status='1' AND out_app_status='1' $notHoliday");
        $fullPresent = mysqli_num_rows($fullPresent_qry);

        // if in =1 and out not =1
        $FirstHalfPresent_qry = mysqli_query($con, "$dateWithEmpID AND in_app_status='1' AND out_app_status!='1' $notHoliday");
        $FirstHalfPresent = mysqli_num_rows($FirstHalfPresent_qry);

        // if in Not = 1 and out = 1
        $SecoundHalfPresent_qry = mysqli_query($con, "$dateWithEmpID AND in_app_status!='1' AND out_app_status='1' $notHoliday");
        $SecoundHalfPresent = mysqli_num_rows($SecoundHalfPresent_qry);

        // full leave
        $flddn_qry = mysqli_query($con, "$dateWithEmpID
        AND loc_type = 'project'
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
        $flddn = mysqli_num_rows($flddn_qry);
        
        // 1st half leave
        $first_hlv_fab_ddn_qry = mysqli_query($con, "$dateWithEmpID
        AND loc_type = 'project'
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.first_half='1st_half' OR b.first_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
        $first_hlv_fab_ddn = mysqli_num_rows($first_hlv_fab_ddn_qry);

        // 2nd half leave
        $second_hlv_fab_ddn_qry = mysqli_query($con, "$dateWithEmpID
        AND loc_type = 'project'
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.second_half='2nd_half' OR b.second_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))
        ");
        $second_hlv_fab_ddn = mysqli_num_rows($second_hlv_fab_ddn_qry);

        // No Leave
        $noLeave_qry = mysqli_query($con, "$dateWithEmpID
        AND loc_type = 'project'
        AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
        $noLeave = mysqli_num_rows($noLeave_qry);
        
        
        $noLeave_a_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'
        AND in_app_status='1'
        AND loc_type = 'project'
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND b.second_half='2nd_half' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
        $noLeave_a = mysqli_num_rows($noLeave_a_qry);
        
        $noLeave_b_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'
        AND in_app_status='0'
        AND loc_type = 'project'
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND b.first_half='1st_half' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
        $noLeave_b = mysqli_num_rows($noLeave_b_qry);

        
        /*
        if($noLeave>0){
            if($fullPresent>0){
                $deductVls1 = '0';
            }else if($FirstHalfPresent>0){
                $deductVls2 = ($FirstHalfPresent * 0.5);
            }else if($SecoundHalfPresent>0){
                $deductVls3 = ($SecoundHalfPresent * 0.5);
            }
        }else{
            if($fullPresent>0){
                if($flddn>0){
                    $deductVls1 = $flddn;
                }else if($first_hlv_fab_ddn>0){
                    $deductVls2 = ($first_hlv_fab_ddn * 0.5);
                }else if($second_hlv_fab_ddn>0){
                    $deductVls3 = ($second_hlv_fab_ddn * 0.5);
                }
            }else if($FirstHalfPresent>0){
                if($flddn>0){
                    $deductVls1 = ($flddn * 0.5);
                }else if($first_hlv_fab_ddn>0){
                    $deductVls2 = ($first_hlv_fab_ddn * 0.5);
                }else if($second_hlv_fab_ddn>0){
                    $deductVls3 = '0';
                }
            }else if($SecoundHalfPresent>0){
                if($flddn>0){
                    $deductVls1 = ($flddn * 0.5);
                }else if($first_hlv_fab_ddn>0){
                    $deductVls2 = '0';
                }else if($second_hlv_fab_ddn>0){
                    $deductVls3 = ($second_hlv_fab_ddn * 0.5);
                }
            }
        }
        */
        
        if($noLeave>0){
            if($fullPresent>0){
                $deductVls1 = '0';
                $deductVls2 = ($first_hlv_fab_ddn * 0.5);
                if($noLeave_a=='1'){
                    $deductVls2 = ($first_hlv_fab_ddn * 0.5);
                }
            }else if($FirstHalfPresent>0){
                $deductVls2 = ($FirstHalfPresent * 0.5);
                if($noLeave_a=='1'){
                    $deductVls2 = ($first_hlv_fab_ddn * 0.5);
                }
                // $deductVls2 = ($first_hlv_fab_ddn * 0.5);
            }else if($SecoundHalfPresent>0){
                $deductVls3 = ($SecoundHalfPresent * 0.5);
                if($noLeave_a=='1'){
                    $deductVls2 = '0';
                }
                // $deductVls2 = '0';
            }
        }else{
            if($fullPresent>0){
                if($flddn>0){
                    $deductVls1 = $flddn;
                }else if($first_hlv_fab_ddn>0){
                    $deductVls2 = ($first_hlv_fab_ddn * 0.5);
                }else if($second_hlv_fab_ddn>0){
                    $deductVls3 = ($second_hlv_fab_ddn * 0.5);
                }
            }else if($FirstHalfPresent>0){
                if($flddn>0){
                    $deductVls1 = ($flddn * 0.5);
                }else if($first_hlv_fab_ddn>0){
                    $deductVls2 = ($first_hlv_fab_ddn * 0.5);
                }else if($second_hlv_fab_ddn>0){
                    $deductVls3 = '0';
                }
            }else if($SecoundHalfPresent>0){
                if($flddn>0){
                    $deductVls1 = ($flddn * 0.5);
                }else if($first_hlv_fab_ddn>0){
                    $deductVls2 = '0';
                }else if($second_hlv_fab_ddn>0){
                    $deductVls3 = ($second_hlv_fab_ddn * 0.5);
                }
            }
        }
        
        
        if($noLeave_a >= '1'){
            // $noLeave_a = $noLeave_a*0.5;
            $noLeave_a = '0';
        }else{
            $noLeave_a = '0';
        }

        $deductVls = $deductVls1 + $deductVls2 + $deductVls3 + $noLeave_a;
        $ttlpresent = $presents - $deductVls;
        $ddctvals = array($deductVls,$ttlpresent,$deductVls1);
    }else{ // Manufacturing
        // from-to date with emp_id
        //  AND `shift`<>'A' AND `loc_type`='fact'
        $dateWithEmpID = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";

        // type = manufacture, and not in Holiday
        $notHoliday = "AND loc_type = 'fact'
        AND DAYNAME(pdate) not in ('Sunday')
        AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
        AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')";
        
        $odAbsents = " AND od_in_time = '' AND od_out_time = ''";
        $odPresents = " AND `od_in_time` != '0000-00-00 00:00:00' AND `od_out_time` != '0000-00-00 00:00:00'";

        // if not (off days and holidays and additional holidays location type project)
        $offdayDeduct_qry = mysqli_query($con, "$dateWithEmpID $notHoliday");
        $offdayDeduct = mysqli_num_rows($offdayDeduct_qry);

        // if (Absent)
        $absent_qry = mysqli_query($con, "$dateWithEmpID AND (duty_no='' OR duty_no=NULL) $notHoliday $odAbsents");
        $absent = mysqli_num_rows($absent_qry);
        // if (Absent 0.5)
        $halfPresent_qry = mysqli_query($con, "$dateWithEmpID AND duty_no='0.5' $notHoliday");
        $halfPresent = mysqli_num_rows($halfPresent_qry);
        // if (Absent 1)
        $oneTimePresent_qry = mysqli_query($con, "$dateWithEmpID AND duty_no='1' $notHoliday");
        $oneTimePresent = mysqli_num_rows($oneTimePresent_qry);
        // if (Absent 2)
        $twoTimePresent_qry = mysqli_query($con, "$dateWithEmpID AND duty_no='2' $notHoliday");
        $twoTimePresent = mysqli_num_rows($twoTimePresent_qry);
        // if (Absent 3)
        $threeTimePresent_qry = mysqli_query($con, "$dateWithEmpID AND duty_no='3' $notHoliday");
        $threeTimePresent = mysqli_num_rows($threeTimePresent_qry);
        
        
        // full leave
        $flddn_qry = mysqli_query($con, "$dateWithEmpID
        AND loc_type = 'fact'
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
        $flddn = mysqli_num_rows($flddn_qry);
        
        // 1st half leave
        $first_hlv_ab_ddn_qry = mysqli_query($con, "$dateWithEmpID
        AND loc_type = 'fact'
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.first_half='1st_half' OR b.first_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
        $first_hlv_ab_ddn = mysqli_num_rows($first_hlv_ab_ddn_qry);

        // 2nd half leave
        $second_hlv_ab_ddn_qry = mysqli_query($con, "$dateWithEmpID
        AND loc_type = 'fact'
        AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.second_half='2nd_half' OR b.second_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))
        ");
        $second_hlv_ab_ddn = mysqli_num_rows($second_hlv_ab_ddn_qry);

        // No Leave
        $noLeave_qry = mysqli_query($con, "$dateWithEmpID
        AND loc_type = 'fact'
        AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
        $noLeave = mysqli_num_rows($noLeave_qry);

        
        if($noLeave > 0 && $absent > 0){ // (NL & A)
            $deductVls1 = '0';
        }if($flddn > 0){ // (FL & P)
            $deductVls2 = '0';
        }if($first_hlv_ab_ddn > 0 && ($halfPresent_qry > 0 || $oneTimePresent > 0 || $twoTimePresent > 0 || $threeTimePresent > 0)){ // (FHL & P)
            $deductVls3 = '0.5';
        }if($second_hlv_ab_ddn > 0 && ($halfPresent_qry > 0 || $oneTimePresent > 0 || $twoTimePresent > 0 || $threeTimePresent > 0)){ // (SHL & P)
            $deductVls4 = '0.5';
        }
        /*
        if($halfPresent > 0){ // (0.5)
            $deductVls5 = '0.5';
        }if($oneTimePresent > 0){ // (1)
            $deductVls6 = '1';
        }if($twoTimePresent > 0){ // (2)
            $deductVls7 = '2';
        }if($threeTimePresent > 0){ // (3)
            $deductVls8 = '3';
        }
        */


        // $total_present = $halfPresent_qry + $oneTimePresent + $twoTimePresent + $threeTimePresent;


        $ttlpresent = $presents - ($deductVls1 + $deductVls2 + $deductVls3 + $deductVls4);
        $ddctvals = array($deductVls,$ttlpresent);
    }
    return $ddctvals;
}



// *****************************
// 0 - manual punchout not Approved (SASNJAY)
function manual_punchout_notApproved($con,$srvc_id,$mstr_id,$msdt,$mldt,$pdate='0'){ // Solved
    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND ((p_in_time!='00:00:00') OR (TIME(m_in_time)!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND (od_out_time = '0000-00-00 00:00:00' AND TIME(m_out_time)!='00:00:00' AND out_app_status IN ('0','2','4','5'))
    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')");
    $flddn = mysqli_num_rows($flddn_qry);
    return $flddn;
}


 // 1 - punchout missing (if no punch out)
 function punchout_missing($con,$srvc_id,$l_id,$year,$mstr_id,$msdt,$mldt,$pdate='0',$ntLv='0'){ // Solved
    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        if($ntLv!='0'){
            $ntLvQry = "AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))";
        }
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
    }
    
    $flddn_qry = mysqli_query($con, "$qrys
    AND ((p_in_time!='00:00:00') OR TIME(m_in_time)!='00:00:00' OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND ((p_out_time='00:00:00') AND TIME(m_out_time)='00:00:00' AND (od_out_time='0000-00-00 00:00:00' AND od_out_time IS NULL))
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    $ntLvQry
    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    return $flddn;
}


// 2 -  In in any time but out before Lunch time (punchout<1:30)
function present_outBeforeLunch($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= pdate ORDER BY dated DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR TIME(m_in_time)!='00:00:00' OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND ((p_out_time!='00:00:00' AND out_app_status = '1') OR (TIME(m_out_time)!='00:00:00' AND out_app_status = '3') OR (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) < $fromTimeQry)

    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    // echo "Sanjay :- ".$flddn;
    return $flddn;
}

// 3 - in time after relaxation time (1 time relaxation) punchin>10:45 or more than 1  time 10:30<>=10:45
    //Out after lunch time but before relaxation statisfiction punchout>=1:30 and (<6:15 or more than 1 time 6:15=<>6:30)
function inAftrLunch_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $inTimeQry_a = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    $outTimeQry = "'".$emp_timeline_vls['outTime']."'";

    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";


    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $inTimeQry_a = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= bb.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTimeQry = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))

    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) > $inTimeQry))

    AND (((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00') AND p_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND m_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND TIME(od_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND LEAST(p_in_time, m_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(m_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, m_in_time, TIME(od_in_time)) < $fromTimeQry))

    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(p_in_time,$inTimeQry) > $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(m_in_time,$inTimeQry) > $hr_late4) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(TIME(od_in_time),$inTimeQry) > $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time, TIME(od_in_time)),$inTimeQry) > $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(m_in_time, TIME(od_in_time)),$inTimeQry) > $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time),$inTimeQry) > $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, TIME(od_in_time)),$inTimeQry) > $hr_late4))

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND 
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
         > $fromTimeQry)

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_out_time), (TIMEDIFF($outTimeQry,
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
        ) > (SELECT SEC_TO_TIME(y.early_lv4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)))))

    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);

    $vls = get_data_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    if($vls > 1){
        $flddn = $flddn + ($vls-1);
    }
    $flddn_a = inAftrLunch_outLunchLelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    if($flddn_a > 1){
        $flddn = $flddn + ($flddn_a-1);
    }
    return $flddn;
}

// 3(a) - in time after relaxation time (1 time relaxation) punchin>10:45 or more than 1  time 10:30<>=10:45
    //Out after lunch time but before relaxation statisfiction punchout>=1:30 and (<6:15 or more than 1 time 6:15=<>6:30)
function inAftrLunch_outLunchLelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $inTimeQry_a = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    $outTimeQry = "'".$emp_timeline_vls['outTime']."'";

    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";

    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $inTimeQry_a = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= bb.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTimeQry = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) > $inTimeQry))

    AND (((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00') AND p_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND m_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND TIME(od_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND LEAST(p_in_time, m_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(m_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, m_in_time, TIME(od_in_time)) < $fromTimeQry))

    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(p_in_time,$inTimeQry) > $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(m_in_time,$inTimeQry) > $hr_late4) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(TIME(od_in_time),$inTimeQry) > $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time, TIME(od_in_time)),$inTimeQry) > $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(m_in_time, TIME(od_in_time)),$inTimeQry) > $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time),$inTimeQry) > $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, TIME(od_in_time)),$inTimeQry) > $hr_late4))

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND 
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
            SELECT p_out_time AS vls
            FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
            UNION 
            SELECT TIME(m_out_time) AS vls
            FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
            UNION 
            SELECT TIME(od_out_time) AS vls
            FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
            > $fromTimeQry)

    AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_out_time), (SELECT id FROM hr_late y WHERE y.office='$l_id' AND y.dated <= hr_attendance_mstr.pdate AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND (TIMEDIFF($outTimeQry,
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
            SELECT p_out_time AS vls
            FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
            UNION 
            SELECT TIME(m_out_time) AS vls
            FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
            UNION 
            SELECT TIME(od_out_time) AS vls
            FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
        ) BETWEEN SEC_TO_TIME(y.early_lv3*60) AND SEC_TO_TIME(y.early_lv4*60))) ORDER BY y.dated DESC LIMIT 1)))
    
        AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    $vls = get_data_outLunchLelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    if($vls > 1){
        $flddn = $flddn + ($vls-1);
    }
    return $flddn;
}
// 3 extra function
function get_data_outLunchLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate){
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $inTimeQry_a = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    $outTimeQry = "'".$emp_timeline_vls['outTime']."'";

    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";

    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $inTimeQry_a = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= bb.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTimeQry = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)";
    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) > $inTimeQry))

    AND (((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00') AND p_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND m_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND TIME(od_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND LEAST(p_in_time, m_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(m_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, m_in_time, TIME(od_in_time)) < $fromTimeQry))

    AND (((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(p_in_time,$inTimeQry) < $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(m_in_time,$inTimeQry) < $hr_late4) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(TIME(od_in_time),$inTimeQry) < $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time, TIME(od_in_time)),$inTimeQry) < $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(m_in_time, TIME(od_in_time)),$inTimeQry) < $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time),$inTimeQry) < $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, TIME(od_in_time)),$inTimeQry) < $hr_late4)) AND (SELECT bb.pdate FROM `hr_attendance_mstr` as bb WHERE bb.pdate >= '$msdt' AND bb.pdate <= '$mldt' AND bb.mstr_emp_id = '$mstr_id' AND ((bb.p_in_time!='00:00:00' AND bb.m_in_time='00:00:00' AND TIME(bb.od_in_time)='00:00:00' AND TIMEDIFF(bb.p_in_time,$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time='00:00:00' AND bb.m_in_time!='00:00:00' AND TIME(bb.od_in_time)='00:00:00' AND TIMEDIFF(bb.m_in_time,$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time='00:00:00' AND bb.m_in_time='00:00:00' AND TIME(bb.od_in_time)!='00:00:00' AND TIMEDIFF(TIME(bb.od_in_time),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time!='00:00:00' AND bb.m_in_time!='00:00:00' AND TIME(bb.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(bb.p_in_time, bb.m_in_time, TIME(bb.od_in_time)),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time='00:00:00' AND bb.m_in_time!='00:00:00' AND TIME(bb.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(bb.m_in_time, TIME(bb.od_in_time)),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time!='00:00:00' AND bb.m_in_time!='00:00:00' AND TIME(bb.od_in_time)='00:00:00' AND TIMEDIFF(LEAST(bb.p_in_time, bb.m_in_time),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time!='00:00:00' AND bb.m_in_time='00:00:00' AND TIME(bb.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(bb.p_in_time, TIME(bb.od_in_time)),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4))))
    
    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND 
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
         > $fromTimeQry)

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_out_time), (TIMEDIFF($outTimeQry,
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
        ) > (SELECT SEC_TO_TIME(y.early_lv4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)))))
        
        AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
}
// 3(a) extra function
function get_data_outLunchLelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate){
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $inTimeQry_a = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    $outTimeQry = "'".$emp_timeline_vls['outTime']."'";

    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";

    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $inTimeQry_a = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= bb.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTimeQry = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)";
    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) > $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) > $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) > $inTimeQry))

    AND (((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00') AND p_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND m_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND TIME(od_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND LEAST(p_in_time, m_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(m_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, m_in_time, TIME(od_in_time)) < $fromTimeQry))

    AND (((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(p_in_time,$inTimeQry) < $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(m_in_time,$inTimeQry) < $hr_late4) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(TIME(od_in_time),$inTimeQry) < $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time, TIME(od_in_time)),$inTimeQry) < $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(m_in_time, TIME(od_in_time)),$inTimeQry) < $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time),$inTimeQry) < $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, TIME(od_in_time)),$inTimeQry) < $hr_late4)) AND (SELECT bb.pdate FROM `hr_attendance_mstr` as bb WHERE bb.pdate >= '$msdt' AND bb.pdate <= '$mldt' AND bb.mstr_emp_id = '$mstr_id' AND ((bb.p_in_time!='00:00:00' AND bb.m_in_time='00:00:00' AND TIME(bb.od_in_time)='00:00:00' AND TIMEDIFF(bb.p_in_time,$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time='00:00:00' AND bb.m_in_time!='00:00:00' AND TIME(bb.od_in_time)='00:00:00' AND TIMEDIFF(bb.m_in_time,$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time='00:00:00' AND bb.m_in_time='00:00:00' AND TIME(bb.od_in_time)!='00:00:00' AND TIMEDIFF(TIME(bb.od_in_time),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time!='00:00:00' AND bb.m_in_time!='00:00:00' AND TIME(bb.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(bb.p_in_time, bb.m_in_time, TIME(bb.od_in_time)),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time='00:00:00' AND bb.m_in_time!='00:00:00' AND TIME(bb.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(bb.m_in_time, TIME(bb.od_in_time)),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time!='00:00:00' AND bb.m_in_time!='00:00:00' AND TIME(bb.od_in_time)='00:00:00' AND TIMEDIFF(LEAST(bb.p_in_time, bb.m_in_time),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4) OR (bb.p_in_time!='00:00:00' AND bb.m_in_time='00:00:00' AND TIME(bb.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(bb.p_in_time, TIME(bb.od_in_time)),$inTimeQry_a) BETWEEN $hr_late3 AND $hr_late4))))
    
    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND 
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
         > $fromTimeQry)

    AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_out_time), (SELECT id FROM hr_late y WHERE y.office='$l_id' AND y.dated <= hr_attendance_mstr.pdate AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND (TIMEDIFF($outTimeQry,
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
        ) BETWEEN SEC_TO_TIME(y.early_lv3*60) AND SEC_TO_TIME(y.early_lv4*60))) ORDER BY y.dated DESC LIMIT 1)))
        
        AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
}



    // 4 - in time after relaxation time (1 time relaxation) punchin>10:45 or more than 1  time 10:30<>=10:45
        // Out after lunch time but within relaxation statisfiction punch out >=6:30 or 1 time 6:15=<>6:30
function inAftrLunch_outLunchInLelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $inTimeQry_a = "'".$emp_timeline_vls['inTime']."'";
    $timeDiffs = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    
    $outTimeQry = "'".$emp_timeline_vls['outTime']."'";
    $outTimeQry_a = "'".$emp_timeline_vls['outTime']."'";
    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";

    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $inTimeQry_a = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $timeDiffs = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTimeQry = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTimeQry_a = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= bb.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";

    $singleQry = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late3_a = "(SELECT SEC_TO_TIME(((y.late_cm3+15)*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate = '$pdate' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate >= '$msdt' AND bb.pdate <= '$mldt' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    
    $flddn_qry = mysqli_query($con, "$qrys
    AND ((p_in_time!='00:00:00' AND in_app_status='1') OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    

    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(p_in_time,$inTimeQry) > $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(m_in_time,$inTimeQry) > $hr_late4) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(TIME(od_in_time),$inTimeQry) > $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time, TIME(od_in_time)),$inTimeQry) > $hr_late4) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(m_in_time, TIME(od_in_time)),$inTimeQry) > $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time),$inTimeQry) > $hr_late4) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, TIME(od_in_time)),$inTimeQry) > $hr_late4))

    AND (((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00') AND p_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND m_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND TIME(od_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND LEAST(p_in_time, m_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(m_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, m_in_time, TIME(od_in_time)) < $fromTimeQry))

    AND (((p_out_time!='00:00:00' AND out_app_status='1') OR (TIME(m_out_time)!='00:00:00' AND out_app_status='3') OR TIME(od_out_time)!='00:00:00') AND GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) > $fromTimeQry)

    AND (((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_out_time), (TIMEDIFF($outTimeQry,GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time))) <= (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)))) ) OR ((SELECT COUNT(bb.pdate) FROM `hr_attendance_mstr` as bb WHERE $qry_a AND (SELECT id FROM hr_late y WHERE y.office='$l_id' AND y.dated <= bb.pdate AND ((bb.p_out_time!='00:00:00' OR (TIME(bb.m_out_time)!='00:00:00' AND bb.out_app_status='3') OR TIME(bb.od_out_time)!='00:00:00') AND (TIMEDIFF($outTimeQry_a,GREATEST(bb.p_out_time, TIME(bb.m_out_time), TIME(bb.od_out_time))) BETWEEN SEC_TO_TIME(y.early_lv3*60) AND SEC_TO_TIME(y.early_lv4*60))) ORDER BY y.dated DESC LIMIT 1)) = 1))
        
        AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    $flddn_a = inAftrLunch_outLunchInLelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    if($flddn_a > 1){
        $flddn = $flddn + ($flddn_a-1);
    }
    return $flddn;
}

// 4(a)
function inAftrLunch_outLunchInLelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $inTimeQry_a = "'".$emp_timeline_vls['inTime']."'";
    $timeDiffs = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";

    $outTimeQry = "'".$emp_timeline_vls['outTime']."'";
    $outTimeQry_a = "'".$emp_timeline_vls['outTime']."'";
    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";

    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $inTimeQry_a = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $timeDiffs = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTimeQry = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTimeQry_a = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= bb.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";

    $singleQry = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late3_a = "(SELECT SEC_TO_TIME(((y.late_cm3+15)*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate = '$pdate' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate >= '$msdt' AND bb.pdate <= '$mldt' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    
    $flddn_qry = mysqli_query($con, "$qrys
    AND ((p_in_time!='00:00:00' AND in_app_status='1') OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(hr_attendance_mstr.p_in_time,$inTimeQry_a) BETWEEN $hr_late3_a AND $singleQry) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(hr_attendance_mstr.m_in_time,$inTimeQry_a) BETWEEN $hr_late3_a AND $singleQry) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(TIME(hr_attendance_mstr.od_in_time),$inTimeQry_a) BETWEEN $hr_late3_a AND $singleQry) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, hr_attendance_mstr.m_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry_a) BETWEEN $hr_late3_a AND $singleQry) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.m_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry_a) BETWEEN $hr_late3_a AND $singleQry) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, hr_attendance_mstr.m_in_time),$inTimeQry_a) BETWEEN $hr_late3_a AND $singleQry) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry_a) BETWEEN $hr_late3_a AND $singleQry))

    AND (((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00') AND p_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND m_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND TIME(od_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND LEAST(p_in_time, m_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(m_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, m_in_time, TIME(od_in_time)) < $fromTimeQry))

    AND (((p_out_time!='00:00:00' AND out_app_status='1') OR (TIME(m_out_time)!='00:00:00' AND out_app_status='3') OR TIME(od_out_time)!='00:00:00') AND GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) > $fromTimeQry)

    AND (((p_out_time!='00:00:00' OR (TIME(m_out_time)!='00:00:00' AND out_app_status='3') OR TIME(od_out_time)!='00:00:00') AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_out_time), (TIMEDIFF($outTimeQry,GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time))) <= (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)))) ) OR ((SELECT COUNT(bb.pdate) FROM `hr_attendance_mstr` as bb WHERE $qry_a AND (SELECT id FROM hr_late y WHERE y.office='$l_id' AND y.dated <= bb.pdate AND ((bb.p_out_time!='00:00:00' OR (TIME(bb.m_out_time)!='00:00:00' AND bb.out_app_status='3') OR TIME(bb.od_out_time)!='00:00:00') AND (TIMEDIFF($outTimeQry_a,GREATEST(bb.p_out_time, TIME(bb.m_out_time), TIME(bb.od_out_time))) BETWEEN SEC_TO_TIME(y.early_lv3*60) AND SEC_TO_TIME(y.early_lv4*60))) ORDER BY y.dated DESC LIMIT 1)) = 1))
        
    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);

    return $flddn;
}
     // 5 - Punch in after lunch time but out in relaxation satisfiction 1:30<=punchin>=2:15 and (<=6:30 or 1 time 6:30<>=6:15)
function inAftrLunch_outInRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $frmtimeDiffs = "'".$emp_timeline_vls['fromTime']."'";
    $totimeDiffs = "'".$emp_timeline_vls['toTime']."'";
    $outTime = "'".$emp_timeline_vls['outTime']."'";
    $hr_od_outTime = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)"; //will check

    // $frmtimeDiffs = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $totimeDiffs = "(SELECT STR_TO_DATE(`to_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $hr_od_outTime = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";
    // $outTime = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs))
    
    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_outTime), (TIMEDIFF($outTime,
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
        ) <= (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)))))
        
        AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    $flddn_a = inAftrLunch_outInRelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    if($flddn_a>1){
        $flddn = $flddn + ($flddn_a-1);
    }
    return $flddn;
}
// 5(a) - Punch in after lunch time but out in relaxation satisfiction 1:30<=punchin>=2:15 and (<=6:30 or 1 time 6:30<>=6:15)
function inAftrLunch_outInRelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $frmtimeDiffs = "'".$emp_timeline_vls['fromTime']."'";
    $totimeDiffs = "'".$emp_timeline_vls['toTime']."'";
    $outTime = "'".$emp_timeline_vls['outTime']."'";
    $hr_od_outTime = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)"; //will check

    // $frmtimeDiffs = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $totimeDiffs = "(SELECT STR_TO_DATE(`to_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $hr_od_outTime = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";
    // $outTime = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))

    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs))
    
    AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_outTime), (SELECT id FROM hr_late y WHERE y.office='$l_id' AND y.dated <= hr_attendance_mstr.pdate AND ((hr_attendance_mstr.p_out_time!='00:00:00' OR TIME(hr_attendance_mstr.m_out_time)!='00:00:00' OR TIME(hr_attendance_mstr.od_out_time)!='00:00:00') AND (TIMEDIFF($outTime,
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
        ) BETWEEN SEC_TO_TIME(y.early_lv3*60) AND SEC_TO_TIME(y.early_lv4*60)) ) ORDER BY y.dated DESC LIMIT 1)))
        
        AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    return $flddn;
}


 // 6 - Punch in after lunch time out without relaxation satisfiction 1:30<puncin<2:15  and (>=6:15 or 1 time 6:15-6:30)
function inAftrLunch_outWithoutRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $frmtimeDiffs = "'".$emp_timeline_vls['fromTime']."'";
    $totimeDiffs = "'".$emp_timeline_vls['toTime']."'";

    $outTime = "'".$emp_timeline_vls['outTime']."'";
    $hr_od_outTime = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)"; //will check

    // $frmtimeDiffs = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $totimeDiffs = "(SELECT STR_TO_DATE(`to_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $hr_od_outTime = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";
    // $outTime = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";

    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs))
    
    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00' OR TIME(od_out_time)!='00:00:00') AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_outTime), (TIMEDIFF($outTime,
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
        ) > (SELECT SEC_TO_TIME(y.early_lv4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)))))
        
        AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);

    $flddn_a = inAftrLunch_outWithoutRelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    if($flddn_a>1){
        $flddn = $flddn + ($flddn_a-1);
    }
    return $flddn;
} 

// 6(a) - Punch in after lunch time out without relaxation satisfiction 1:30<puncin<2:15  and (>=6:15 or 1 time 6:15-6:30)
function inAftrLunch_outWithoutRelax_a($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $frmtimeDiffs = "'".$emp_timeline_vls['fromTime']."'";
    $totimeDiffs = "'".$emp_timeline_vls['toTime']."'";

    $outTime = "'".$emp_timeline_vls['outTime']."'";
    $hr_od_outTime = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)"; //will check

    // $frmtimeDiffs = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $totimeDiffs = "(SELECT STR_TO_DATE(`to_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $hr_od_outTime = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";
    // $outTime = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";

    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) BETWEEN $frmtimeDiffs AND $totimeDiffs) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) BETWEEN $frmtimeDiffs AND $totimeDiffs))
    
    AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_outTime), (SELECT id FROM hr_late y WHERE y.office='$l_id' AND y.dated <= hr_attendance_mstr.pdate AND ((hr_attendance_mstr.p_out_time!='00:00:00' OR TIME(hr_attendance_mstr.m_out_time)!='00:00:00' OR TIME(hr_attendance_mstr.od_out_time)!='00:00:00') AND (TIMEDIFF($outTime,
        (SELECT MAX(vls) AS LastUpdatevls
        FROM
        (
          SELECT p_out_time AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(m_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
          UNION 
          SELECT TIME(od_out_time) AS vls
          FROM hr_attendance_mstr WHERE mstr_emp_id='$mstr_id' AND pdate=hr_attendance_mstr.pdate
        ) hr_attendance_mstr)
        ) BETWEEN SEC_TO_TIME(y.early_lv3*60) AND SEC_TO_TIME(y.early_lv4*60))) ORDER BY y.dated DESC LIMIT 1)))
        
        AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    return $flddn;
} 

    // 7-Punch in after lunch  in late punchin >2:15
function inAftrLunchLate($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $singleQry = "'".$emp_timeline_vls['toTime']."'";
    
    // $singleQry = "(SELECT STR_TO_DATE(`to_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    
    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND (p_out_time!='00:00:00' OR (TIME(m_out_time)!='00:00:00' AND out_app_status='3') OR (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time > $singleQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time > $singleQry) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) > $singleQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) > $singleQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) > $singleQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) > $singleQry) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) > $singleQry))
        
    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    return $flddn;
}

    //8-In time within relaxation time but out after lunch start and  before relaxation time 
    //punchin<=10:30 or 1 time 10:30<>=10:45
    //punchout>=1:30 and (<=6:30 or 1 time 6:30<>=6:15)

    // AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND p_in_time >= $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND m_in_time >= $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIME(od_in_time) >= $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, m_in_time, TIME(od_in_time)) >= $inTimeQry) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(m_in_time, TIME(od_in_time)) >= $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND  LEAST(p_in_time, m_in_time) >= $inTimeQry) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND  LEAST(p_in_time, TIME(od_in_time)) >= $inTimeQry))
function inWithRelax_outAftrLunchBeforeRelax($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    $outTime = "'".$emp_timeline_vls['outTime']."'";

    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTime = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated <= hr_attendance_mstr.pdate ORDER BY y.dated DESC LIMIT 1)";

    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.id DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate = '$pdate' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate >= '$msdt' AND bb.pdate <= '$mldt' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(p_in_time,$inTimeQry) <= $hr_late3) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(m_in_time,$inTimeQry) <= $hr_late3) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(TIME(od_in_time),$inTimeQry) <= $hr_late3) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time, TIME(od_in_time)),$inTimeQry) <= $hr_late3) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(m_in_time, TIME(od_in_time)),$inTimeQry) <= $hr_late3) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time),$inTimeQry) <= $hr_late3) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, TIME(od_in_time)),$inTimeQry) <= $hr_late3))

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='0000-00-00 00:00:00' OR TIME(od_out_time)!='00:00:00') AND GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) > $fromTimeQry)

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='0000-00-00 00:00:00' OR TIME(od_out_time)!='00:00:00') AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='1'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) < $hr_od_out_time), (TIMEDIFF($outTime,GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time))) > (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.dated DESC LIMIT 1)))))
        
    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);

    $flddn_a = inWithRelax_outAftrLunchBeforeRelax_aa($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    if($flddn_a > 1){
        $flddn = $flddn + ($flddn_a-1);
    }
    $flddn_a = inWithRelax_outAftrLunchBeforeRelax_bb($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    if($flddn_a > 1){
        $flddn = $flddn + ($flddn_a-1);
    }

    return $flddn;
}

function inWithRelax_outAftrLunchBeforeRelax_aa($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    $outTime = "'".$emp_timeline_vls['outTime']."'";

    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTime = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";

    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.id DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate = '$pdate' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate >= '$msdt' AND bb.pdate <= '$mldt' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(p_in_time,$inTimeQry) <= $hr_late3) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(m_in_time,$inTimeQry) <= $hr_late3) OR (p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(TIME(od_in_time),$inTimeQry) <= $hr_late3) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time, TIME(od_in_time)),$inTimeQry) <= $hr_late3) OR (p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(m_in_time, TIME(od_in_time)),$inTimeQry) <= $hr_late3) OR (p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00' AND TIMEDIFF(LEAST(p_in_time, m_in_time),$inTimeQry) <= $hr_late3) OR (p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(p_in_time, TIME(od_in_time)),$inTimeQry) <= $hr_late3))

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='0000-00-00 00:00:00' OR TIME(od_out_time)!='00:00:00') AND GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) > $fromTimeQry)

    AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_out_time), (SELECT id FROM hr_late y WHERE y.office='$l_id' AND y.dated <= hr_attendance_mstr.pdate AND ((hr_attendance_mstr.p_out_time!='00:00:00' OR TIME(hr_attendance_mstr.m_out_time)!='0000-00-00 00:00:00' OR TIME(hr_attendance_mstr.od_out_time)!='00:00:00') AND (TIMEDIFF($outTime,GREATEST(hr_attendance_mstr.p_out_time, TIME(hr_attendance_mstr.m_out_time), TIME(hr_attendance_mstr.od_out_time))) BETWEEN SEC_TO_TIME(y.early_lv3*60) AND SEC_TO_TIME(y.early_lv4*60))) ORDER BY y.dated DESC LIMIT 1)))
        
    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    return $flddn;
}

function inWithRelax_outAftrLunchBeforeRelax_bb($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    $outTime = "'".$emp_timeline_vls['outTime']."'";

    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTime = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.dated DESC LIMIT 1)";

    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.id DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate = '$pdate' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate >= '$msdt' AND bb.pdate <= '$mldt' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(hr_attendance_mstr.p_in_time,$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(hr_attendance_mstr.m_in_time,$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(TIME(hr_attendance_mstr.od_in_time),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, hr_attendance_mstr.m_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.m_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, hr_attendance_mstr.m_in_time),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4))

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='0000-00-00 00:00:00' OR TIME(od_out_time)!='00:00:00') AND GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) > $fromTimeQry)

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='0000-00-00 00:00:00' OR TIME(od_out_time)!='00:00:00') AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='1'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_out_time), (TIMEDIFF($outTime,GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time))) > (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.dated DESC LIMIT 1)))))
        
    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);

    $flddn_a = inWithRelax_outAftrLunchBeforeRelax_cc($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    if($flddn_a > 1){
        $flddn = $flddn + ($flddn_a-1);
    }

    return $flddn;
}

function inWithRelax_outAftrLunchBeforeRelax_cc($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";
    $outTime = "'".$emp_timeline_vls['outTime']."'";

    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTime = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $hr_od_out_time = "(SELECT STR_TO_DATE(y.`out_time`, '%l:%i %p') AS fl FROM hr_od y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)";

    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <= pdate ORDER BY y.id DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate = '$pdate' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate >= '$msdt' AND bb.pdate <= '$mldt' AND bb.mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
    }
    $flddn_qry = mysqli_query($con, "$qrys
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND ((hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(hr_attendance_mstr.p_in_time,$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(hr_attendance_mstr.m_in_time,$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(TIME(hr_attendance_mstr.od_in_time),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, hr_attendance_mstr.m_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.m_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, hr_attendance_mstr.m_in_time),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry) BETWEEN $hr_late3 AND $hr_late4))

    AND ((p_out_time!='00:00:00' OR TIME(m_out_time)!='0000-00-00 00:00:00' OR TIME(od_out_time)!='00:00:00') AND GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) > $fromTimeQry)

    AND (IF(pdate IN (SELECT dated FROM `hr_od` WHERE office='$l_id'), (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) <= $hr_od_out_time), (SELECT id FROM hr_late y WHERE y.office='$l_id' AND y.dated <= hr_attendance_mstr.pdate AND ((hr_attendance_mstr.p_out_time!='00:00:00' OR TIME(hr_attendance_mstr.m_out_time)!='0000-00-00 00:00:00' OR TIME(hr_attendance_mstr.od_out_time)!='00:00:00') AND (TIMEDIFF($outTime,GREATEST(hr_attendance_mstr.p_out_time, TIME(hr_attendance_mstr.m_out_time), TIME(hr_attendance_mstr.od_out_time))) BETWEEN SEC_TO_TIME(y.early_lv3*60) AND SEC_TO_TIME(y.early_lv4*60))) ORDER BY y.dated DESC LIMIT 1)))
        
    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);
    return $flddn;
}

//****************9:30 concept New added */
// 4(a) function inAftrLunch_outLunchInLelax_a() --- like this function
function inBeforeRelax_with_ninethirty($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){ // Solved
    $emp_timeline_vls = get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate);
    $inTimeQry = "'".$emp_timeline_vls['inTime']."'";
    $inTimeQry_a = "'".$emp_timeline_vls['inTime']."'";
    $timeDiffs = "'".$emp_timeline_vls['inTime']."'";
    $outTimeQry = "'".$emp_timeline_vls['outTime']."'";
    $fromTimeQry = "'".$emp_timeline_vls['fromTime']."'";

    // echo 'inTimeQry : '.$inTimeQry.'---'.$outTimeQry.'---'.$fromTimeQry; 
    
    // $inTimeQry = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $inTimeQry_a = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $timeDiffs = "(SELECT STR_TO_DATE(`in_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $outTimeQry = "(SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated < hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    // $fromTimeQry = "(SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $singleQry = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late3 = "(SELECT SEC_TO_TIME((y.late_cm3*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";
    $hr_late4 = "(SELECT SEC_TO_TIME(y.late_cm4*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";
    $inTimeRelaxStart = "(SELECT STR_TO_DATE(`in_relax_start`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $inTimeRelaxEnd = "(SELECT STR_TO_DATE(`in_relax_end`, '%l:%i %p') FROM `hr_timing` WHERE office='$l_id' AND dated <= hr_attendance_mstr.pdate ORDER BY dated DESC LIMIT 1)";
    $hr_late3_a = "(SELECT SEC_TO_TIME(((y.late_cm3+15)*60)+01) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < hr_attendance_mstr.pdate ORDER BY y.id DESC LIMIT 1)";

    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate = '$pdate' AND bb.mstr_emp_id = '$mstr_id'";
        $time_qry_a = "a.pdate = '$pdate'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $qry_a = "bb.pdate >= '$msdt' AND bb.pdate <= '$mldt' AND bb.mstr_emp_id = '$mstr_id'";
        $time_qry_a = "a.pdate >= '$msdt' AND a.pdate <= '$mldt'";
        $pdateY = date('Y');
    }
    //-------------Time Duration
    $time_qrys = "SELECT TIMEDIFF(STR_TO_DATE(b.out_time, '%l:%i %p'), STR_TO_DATE(b.in_time, '%l:%i %p')) AS timeDiff FROM hr_attendance_mstr a, hr_timing b WHERE a.mstr_emp_id = '$mstr_id' AND $time_qry_a AND a.loc_id=b.office ORDER BY b.id DESC LIMIT 1";
    $time_qrys_run = mysqli_query($con, $time_qrys);
    $time_qrys_rows = mysqli_fetch_object($time_qrys_run);
    $timeDiff = $time_qrys_rows->timeDiff;
    //-------------Time Duration
    
    $flddn_qry = mysqli_query($con, "$qrys
    AND ((p_in_time!='00:00:00' AND in_app_status='1') OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$pdateY')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$pdateY')
    
    AND (((hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(hr_attendance_mstr.p_in_time,$inTimeQry_a) <= $hr_late3_a) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(hr_attendance_mstr.m_in_time,$inTimeQry_a) <= $hr_late3_a) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(TIME(hr_attendance_mstr.od_in_time),$inTimeQry_a) <= $hr_late3_a) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, hr_attendance_mstr.m_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry_a) <= $hr_late3_a) OR (hr_attendance_mstr.p_in_time='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.m_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry_a) <= $hr_late3_a) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time!='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, hr_attendance_mstr.m_in_time),$inTimeQry_a) <= $hr_late3_a) OR (hr_attendance_mstr.p_in_time!='00:00:00' AND hr_attendance_mstr.m_in_time='00:00:00' AND TIME(hr_attendance_mstr.od_in_time)!='00:00:00' AND TIMEDIFF(LEAST(hr_attendance_mstr.p_in_time, TIME(hr_attendance_mstr.od_in_time)),$inTimeQry_a) <= $hr_late3_a)) AND ((p_out_time='00:00:00' AND TIME(m_out_time)='00:00:00' AND TIME(od_out_time)!='00:00:00' AND TIME(od_out_time) != $outTimeQry AND (TIME_TO_SEC(CONCAT(REPLACE(REPLACE(REGEXP_REPLACE(hr_attendance_mstr.duration,'[A-z]',''), '  ', ' '), ' ', ':'), '00')) < TIME_TO_SEC('$timeDiff'))) OR ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00') AND TIME(od_out_time)!='00:00:00' AND ((((GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) = p_out_time) OR (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) = TIME(m_out_time))) AND (TIME_TO_SEC(CONCAT(REPLACE(REPLACE(REGEXP_REPLACE(hr_attendance_mstr.duration,'[A-z]',''), '  ', ' '), ' ', ':'), '00')) < TIME_TO_SEC('$timeDiff'))) OR (GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) = TIME(od_out_time) AND TIME(od_out_time) != $outTimeQry AND (TIME_TO_SEC(CONCAT(REPLACE(REPLACE(REGEXP_REPLACE(hr_attendance_mstr.duration,'[A-z]',''), '  ', ' '), ' ', ':'), '00')) < TIME_TO_SEC('$timeDiff'))))) OR ((p_out_time!='00:00:00' OR TIME(m_out_time)!='00:00:00') AND TIME(od_out_time)='00:00:00') AND (TIME_TO_SEC(CONCAT(REPLACE(REPLACE(REGEXP_REPLACE(hr_attendance_mstr.duration,'[A-z]',''), '  ', ' '), ' ', ':'), '00')) < TIME_TO_SEC('$timeDiff'))))

    AND (((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)='00:00:00') AND p_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND m_in_time < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND TIME(od_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)='00:00:00') AND LEAST(p_in_time, m_in_time) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(m_in_time, TIME(od_in_time)) < $fromTimeQry) OR ((p_in_time!='00:00:00' AND m_in_time!='00:00:00' AND TIME(od_in_time)!='00:00:00') AND LEAST(p_in_time, m_in_time, TIME(od_in_time)) < $fromTimeQry))

    AND (((p_out_time!='00:00:00' AND out_app_status='1') OR (TIME(m_out_time)!='00:00:00' AND out_app_status='3') OR TIME(od_out_time)!='00:00:00') AND GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time)) > $fromTimeQry)

    AND ((p_out_time!='00:00:00' OR (TIME(m_out_time)!='00:00:00' AND out_app_status='3') OR TIME(od_out_time)!='00:00:00') AND (TIMEDIFF($outTimeQry,GREATEST(p_out_time, TIME(m_out_time), TIME(od_out_time))) <= (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < pdate ORDER BY y.dated DESC LIMIT 1)))
        
    AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=hr_attendance_mstr.pdate AND w.`date_of_joining`>'2023-10-01')
    ");
    $flddn = mysqli_num_rows($flddn_qry);

    return $flddn;
}


//*************** New Deduction End */

//****************person wise timeline START ************/
function get_emp_timeline_fn($con,$srvc_id,$mstr_id,$l_id,$msdt,$mldt,$pdate='0'){
    if($pdate!='0'){
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$pdate' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y', strtotime($pdate));
    }else{
        $qrys = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate >= '$msdt' AND pdate <= '$mldt' AND mstr_emp_id = '$mstr_id'";
        $pdateY = date('Y');
        $pdate = $msdt;
    }
    $flddn_qry = mysqli_query($con, $qrys);
    $flddn = mysqli_num_rows($flddn_qry);
    if($flddn > 0){
        $rows = mysqli_fetch_object();
        //-----------hr_time_line_emp_list
        $time_lineQry = "SELECT a.* FROM hr_time_line_emp_list a, hr_time_line b WHERE a.emp_id='$mstr_id' AND a.frm_dt<='$pdate' AND a.to_dt>='$pdate' AND a.request_no=b.request_no AND b.status='1' ORDER BY a.id DESC LIMIT 1";
        $time_line_qry = mysqli_query($con, $time_lineQry);
        if(mysqli_num_rows($time_line_qry)> 0){ // if available in "time_line_emp_list" then continue this.
            $time_line_row = mysqli_fetch_object($time_line_qry);
            $inTime_vls = $time_line_row->frm_time;
            $outTime_vls = $time_line_row->to_time;
            $fromTime_vls = $time_line_row->frm_lunch_tm;
            $toTime_vls = $time_line_row->to_lunch_tm;
        }else{ // if not available in "time_line_emp_list" then continue this.
            $inTimeQry = "SELECT STR_TO_DATE(`in_time`, '%l:%i %p') AS inTime, STR_TO_DATE(`out_time`, '%l:%i %p') AS outTime, STR_TO_DATE(`from_time`, '%l:%i %p') AS fromTime, STR_TO_DATE(`to_time`, '%l:%i %p') AS toTime FROM `hr_timing` WHERE office='$l_id' AND dated <= '$pdate' ORDER BY dated DESC LIMIT 1";
            $inTime_qry = mysqli_query($con, $inTimeQry);
            $inTime_row = mysqli_fetch_object($inTime_qry);
            $inTime_vls = $inTime_row->inTime;
            $outTime_vls = $inTime_row->outTime;
            $fromTime_vls = $inTime_row->fromTime;
            $toTime_vls = $inTime_row->toTime;
        }
    }else{
        $pdate = '';
    }

    $return_data = ['inTime'=>$inTime_vls,'outTime'=>$outTime_vls,'fromTime'=>$fromTime_vls,'toTime'=>$toTime_vls];
    return $return_data;
}

//****************person wise timeline END ************/




//Function to fetch total cl till mentioned date and total leave till mentioned date
function lvdetails($con,$srvc_reg,$mstr_id,$msdt,$mldt,$a,$fl,$hl)
{
    $month=date('m', strtotime($msdt));
    $year=date('Y', strtotime($msdt));
    //Fetch  ob of leave....

        // echo "SELECT monthly_ob FROM hr_add_monthly_leave WHERE emp_id='$srvc_reg' AND MONTH(per_month_1st_date) = '$month' AND YEAR(per_month_1st_date) = '$year' ";

    $ftchlvob = mysqli_query($con,"SELECT monthly_ob FROM hr_add_monthly_leave WHERE emp_id='$srvc_reg' AND MONTH(per_month_1st_date) = '$month' AND YEAR(per_month_1st_date) = '$year' ");
    $ftchlvobrw = mysqli_num_rows($ftchlvob);
    $ftchlvobrs = mysqli_fetch_object($ftchlvob);
    if(isset($ftchlvobrs)){
        $lvbl = $ftchlvobrs->monthly_ob;
    }else{
        $lvbl = 0;
    }
    //Condition for leave start date.....
    // echo '<br>'.$a .'>='. $msdt .'&&'. $a .'<'. $mldt;
    if(($a >= $msdt && $a < $mldt) || ($a > $msdt && $a <= $mldt))
    {
        //Fetch Leave taken between month start date and leave start date.....
        //Fetch full leave...
        // echo "SELECT COUNT(y.id) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$msdt' AND x.from_date <= '$a' AND x.unique_id=y.unique_id AND y.dated >= '$msdt' AND y.dated <= '$a' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')";
        $ftchfllv = mysqli_query($con,"SELECT COUNT(y.id) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$msdt' AND x.from_date <= '$a' AND x.unique_id=y.unique_id AND y.dated >= '$msdt' AND y.dated <= '$a' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
        $ftchfllvrs = mysqli_fetch_object($ftchfllv);
        
        //Fetch half leave......
        $ftchhlflv = mysqli_query($con,"SELECT COUNT(y.id) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$msdt' AND x.from_date <= '$a' AND x.unique_id=y.unique_id AND y.dated >= '$msdt' AND y.dated <= '$a' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
        $ftchhlflvrs = mysqli_fetch_object($ftchhlflv);
        
        //Total leave full+half.......
        $ttlfsthlflv = ($ftchfllvrs->num + ($ftchhlflvrs->num * 0.5));
        
        $lvfrthremnth = 4.5;
        //Leave for rest days(leave start day - month end day)
                
        //Leave between leave start date and month last date...    	
        $days_between = ceil(abs(strtotime($msdt) - strtotime($a)) / 86400);
        if($days_between >=0 && $days_between <6){
            $lvforrestday = 0;
        }else if($days_between >=6 && $days_between < 16){
            $lvforrestday1 = 0.5;
        }else if($days_between >= 16 && $days_between <26 ){
            $lvforrestday1 = 1;
        }else {
            $lvforrestday1 = 1.5;
        }   
        $a1 = mysqli_query($con, "SELECT x.strated_from, y.per_month, y.per_year FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.type IN ('office','fact') ORDER BY strated_from DESC LIMIT 1;");
        $res1 = mysqli_fetch_object($a1);
        $lvpm = $res1->per_month;  
        $lvforrestday =$lvpm-$lvforrestday1;

        //Leave taken during leave start date to month last date...
        $dayaflvsdt = date('Y-m-d', strtotime('+1 day', strtotime($a)));
        //Fetch full leave...
        // $ftchfllvshalf = mysqli_query($con,"SELECT COUNT(y.id) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$dayaflvsdt' AND x.from_date <= '$mldt' AND x.unique_id=y.unique_id AND y.dated >= '$dayaflvsdt' AND y.dated <= '$mldt' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
        $ftchfllvshalf = mysqli_query($con,"SELECT COUNT(y.id) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND ((x.from_date >= '$dayaflvsdt' AND x.from_date <= '$mldt') OR (x.from_date < '$dayaflvsdt' AND (x.to_date >= '$dayaflvsdt' AND x.to_date <= '$mldt'))) AND x.unique_id=y.unique_id AND y.dated >= '$dayaflvsdt' AND y.dated <= '$mldt' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
        $ftchfllvshalfrs = mysqli_fetch_object($ftchfllvshalf);
        
        //Fetch half leave......
        $ftchhlflvshalf = mysqli_query($con,"SELECT COUNT(y.id) as num FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$dayaflvsdt' AND x.from_date <= '$mldt' AND x.unique_id=y.unique_id AND y.dated >= '$dayaflvsdt' AND y.dated <= '$mldt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
        $ftchhlflvshalfrs = mysqli_fetch_object($ftchhlflvshalf);
            
        $ttllvshalf = ($ftchfllvshalfrs->num + ($ftchhlflvshalfrs->num * 0.5));
    }
    else
    {
        // echo "Sanjay";
        $ttlfsthlflv =0;
        $lvforrestday = 0;
        $lvfrthremnth = 0;
        $ttllvshalf = 0;
    }
    $lvdata = array($lvbl,$ttlfsthlflv,$lvforrestday,$lvfrthremnth,$ttllvshalf);
    return $lvdata;
}
//Function to fetch total full leave
function TotalFullLeave($con,$mstr_id,$msdt,$mldt,$l_id,$year)
{
    $ftchfl = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND ((x.from_date >= '$msdt' AND x.from_date <= '$mldt') OR (x.to_date >= '$msdt' AND x.to_date <= '$mldt')) AND x.unique_id=y.unique_id AND y.dated >= '$msdt' AND y.dated <= '$mldt' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND y.cancel_status='0'
    AND dated NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND dated NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    ");
               //y.cncl_status='0'
    //(x.cncl_status='0' OR x.cncl_status='2')
    $ftchflrw = mysqli_num_rows($ftchfl);
    return $ftchflrw;
}
//Function to fetch total half leave
function TotalHalfLeave($con,$mstr_id,$msdt,$mldt,$l_id,$year)
{
    // (x.cncl_status='0' OR x.cncl_status='2')
    $ftchhl = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$msdt' AND x.from_date <= '$mldt' AND x.unique_id=y.unique_id AND y.dated >= '$msdt' AND y.dated <= '$mldt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND ((x.cncl_status='0' OR x.cncl_status='2') AND (y.cancel_status='0' OR y.cancel_status='2'))
    AND dated NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND dated NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    ");
               
    $ftchhlrw = mysqli_num_rows($ftchhl);
    return $ftchhlrw;
}
function Totallatecome($con,$l_id,$mstr_id,$msdt,$mldt,$year)
{  
   //1st late come
    $ttlqry1 = mysqli_query($con,"SELECT COUNT(x.id) AS fstttl FROM hr_attendance_mstr x WHERE x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");
                      
    $ttllvqry1 = mysqli_query($con,"SELECT COUNT(k.id) AS fstlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");

    $ttlodqry1 = mysqli_query($con,"SELECT COUNT(k.id) AS fstodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome <= (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");
 
                  $ttlqryrs = mysqli_fetch_object($ttlqry1);
                  $ttlqry1rs = $ttlqryrs->fstttl;
                  $ttllvqry1rs = mysqli_fetch_object($ttllvqry1);
                  $ttlodqry1rs = mysqli_fetch_object($ttlodqry1);
     $fstlentry = ($ttlqry1rs-($ttllvqry1rs->fstlvttl+$ttlodqry1rs->fstodttl));
   
   //2nd late come
   $ttlqry2 = mysqli_query($con,"SELECT COUNT(x.id) AS scndttl FROM hr_attendance_mstr x WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

   $ttllvqry2 = mysqli_query($con,"SELECT COUNT(k.id) AS scndlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");

   $ttlodqry2 = mysqli_query($con,"SELECT COUNT(k.id) AS scndodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");

                  $ttlqryrs = mysqli_fetch_object($ttlqry2);
                  $ttlqry2rs = $ttlqryrs->scndttl;
                  $ttllvqry2rs = mysqli_fetch_object($ttllvqry2);
                  $ttlodqry2rs = mysqli_fetch_object($ttlodqry2);
    $scndlentry = ($ttlqry2rs - ($ttllvqry2rs->scndlvttl+$ttlodqry2rs->scndodttl));
   //3rd late come
    $ttlqry3 = mysqli_query($con,"SELECT COUNT(x.id) AS thrdttl FROM hr_attendance_mstr x WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

    $ttllvqry3 = mysqli_query($con,"SELECT COUNT(k.id) AS thrdlvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1'");

    $ttlodqry3 = mysqli_query($con,"SELECT COUNT(k.id) AS thrdodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.latecome > (SELECT SEC_TO_TIME(y.late_cm1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome <= (SELECT SEC_TO_TIME(y.late_cm2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated <x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");

                  $ttlqryrs = mysqli_fetch_object($ttlqry3);
                  $ttlqry3rs = $ttlqry3rs->thrdttl;
                  $ttllvqry3rs = mysqli_fetch_object($ttllvqry3);
                  $ttlodqry3rs = mysqli_fetch_object($ttlodqry3);
     $trdlentry = ($ttlqry3rs -($ttllvqry3rs->thrdlvttl+$ttlodqry3rs->thrdodttl));
   //4th late come
   $ttlqry4 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1)) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$mstr_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty')AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.add_app_status = '1' AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) GROUP BY x.pdate");
             
              $ttlqry4rs = mysqli_num_rows($ttlqry4);
   
   $latecomarray = array($ttlqry1rs,$fstlentry,$ttlqry2rs,$scndlentry,$ttlqry3rs,$trdlentry,$ttlqry4rs);
   return $latecomarray;
}
function Totalearlygo($con,$l_id,$mstr_id,$msdt,$mldt,$year)
{
    //1st early go
      $ttlerly1 = mysqli_query($con,"SELECT COUNT(x.id) AS fsterlyttl FROM hr_attendance_mstr x WHERE x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

      $ttlerlylvqry1 = mysqli_query($con,"SELECT COUNT(k.id) AS fsterlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");

      $ttlerlyodqry1 = mysqli_query($con,"SELECT COUNT(k.id) AS fsterlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");

                  $ttlerlyrs = mysqli_fetch_object($ttlerly1); 
                  $ttlerly1rs = $ttlerlyrs->fsterlyttl;
                  $ttlerlylvqry1rs = mysqli_fetch_object($ttlerlylvqry1);
                  $ttlerlyodqry1rs = mysqli_fetch_object($ttlerlyodqry1);
                  $num5 = $ttlerly1rs - ($ttlerlylvqry1rs->fsterlylvttl + $ttlerlyodqry1rs->fsterlyodttl); 
    //2nd early go
       $ttlerly2 = mysqli_query($con,"SELECT COUNT(x.id) AS scnderlyttl FROM hr_attendance_mstr x WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

       $ttlerlylvqry2 = mysqli_query($con,"SELECT COUNT(k.id) AS scnderlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");
       
       $ttlerlyodqry2 = mysqli_query($con,"SELECT COUNT(k.id) AS scnderlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv1*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");


                  $ttlerlyrs = mysqli_fetch_object($ttlerly2);   
                  $ttlerly2rs = $ttlerlyrs->scnderlyttl;
                  $ttlerlylvqry2rs = mysqli_fetch_object($ttlerlylvqry2);
                  $ttlerlyodqry2rs = mysqli_fetch_object($ttlerlyodqry2);
                  $num6 = $ttlerly2rs - ($ttlerlylvqry2rs->scnderlylvttl + $ttlerlyodqry2rs->scnderlyodttl); 
    //3rd early go
      $ttlerly3 = mysqli_query($con,"SELECT COUNT(x.id) AS trderlyttl FROM hr_attendance_mstr x WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.latecome!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id'");

      $ttlerlylvqry3 = mysqli_query($con,"SELECT COUNT(k.id) AS trderlylvttl FROM hr_attendance_mstr x, hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND x.mstr_emp_id=z.name AND x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND (k.second_half='2nd_half' OR k.second_half='0.5') AND z.first_approve_status='1'");

      $ttlerlyodqry3 = mysqli_query($con,"SELECT COUNT(k.id) AS trderlyodttl FROM hr_attendance_mstr x, hr_outstation_duty k WHERE x.earlyleave > (SELECT SEC_TO_TIME(y.early_lv2*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave < (SELECT SEC_TO_TIME(y.early_lv3*60) AS fl FROM hr_late y WHERE y.office='$l_id' AND y.dated < x.pdate ORDER BY y.dated DESC LIMIT 1) AND x.earlyleave!='00:00:00' AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id = '$mstr_id' AND x.mstr_emp_id=k.p_name AND x.pdate=date(k.outtime) AND k.ofc_outtime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty'");

                  $ttlerlyrs = mysqli_fetch_object($ttlerly3);
                  $ttlerly3rs = $ttlerlyrs->trderlyttl;
                  $ttlerlylvqry3rs = mysqli_fetch_object($ttlerlylvqry3);
                  $ttlerlyodqry3rs = mysqli_fetch_object($ttlerlyodqry3);
                  $num7 = $ttlerly3rs - ($ttlerlylvqry3rs->trderlylvttl + $ttlerlyodqry3rs->trderlyodttl);
                  
                
    //4th early go
      $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND x.m_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate >= '$msdt' AND x.pdate <= '$mldt' AND x.mstr_emp_id='$mstr_id' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$l_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$l_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.add_app_status = '1' AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$mstr_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$mstr_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
   
             $ttlerly4rs = mysqli_num_rows($ttlfrtherly);  
            
      $earlygoarray = array($ttlerly1rs,$num5,$ttlerly2rs,$num6,$ttlerly3rs,$num7,$ttlerly4rs);
      
              return $earlygoarray;
}
function Mydetails($emp_id,$con)
   {
   //fetching data for basic details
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

   //fetching data for basic details
   }
/*function checkattendance($con,$unique_id,$mstr_id)
{
    
   $chkatt = mysqli_query($con,"SELECT `id` FROM `hr_attendance_appr_details` WHERE `hamd_req_id`='$unique_id'");
   $chkattrw = mysqli_num_rows($chkatt);
    if($chkattrw > 0)
    {
      $ftchatt = mysqli_query($con,"SELECT * FROM `hr_attendance_monthly_details` WHERE `unique_id`='$unique_id' AND `mstr_id`='$mstr_id'");
      $ftchattrs = mysqli_fetch_object($ftchatt);
      $attendancearray = array($chkattrw,$ftchattrs->flentry,$ftchattrs->slentry,$ftchattrs->tlentry,$ftchattrs->frthlentry,$ftchattrs->feleave,$ftchattrs->seleave,$ftchattrs->teleave,$ftchattrs->frtheleave,$ftchattrs->present,$ftchattrs->ttlabsent,$ftchattrs->offday,$ftchattrs->od,$ftchattrs->totalrpt,$ftchattrs->fl,$ftchattrs->hl,$ftchattrs->ap,$ftchattrs->ab,$ftchattrs->lb,$ftchattrs->la,$ftchattrs->ao,$ftchattrs->ld,$ftchattrs->pd,$ftchattrs->ot,$ftchattrs->att_status,$unique_id,$mstr_id);
    }
    else{
      $attendancearray = array('0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0');
    }
   return $attendancearray;
}*/
function checkattendance($con,$year,$month,$mstr_id)
{
    $chkatt = mysqli_query($con,"SELECT x.* FROM hr_attendance_monthly_details as x, hr_attendance_appr_details as y WHERE x.unique_id = y.hamd_req_id AND y.fyear='$year' AND y.fmonth='$month' AND x.mstr_id='$mstr_id'");
    $chkattrw = mysqli_num_rows($chkatt);
    $ftchattrs = mysqli_fetch_object($chkatt);
    if($chkattrw > 0)
    {
      $attendancearray = array($chkattrw,$ftchattrs->flentry,$ftchattrs->slentry,$ftchattrs->tlentry,$ftchattrs->frthlentry,$ftchattrs->feleave,$ftchattrs->seleave,$ftchattrs->teleave,$ftchattrs->frtheleave,$ftchattrs->present,$ftchattrs->ttlabsent,$ftchattrs->offday,$ftchattrs->od,$ftchattrs->totalrpt,$ftchattrs->fl,$ftchattrs->hl,$ftchattrs->ap,$ftchattrs->ab,$ftchattrs->lb,$ftchattrs->la,$ftchattrs->ao,$ftchattrs->ld,$ftchattrs->pd,$ftchattrs->ot,$ftchattrs->att_status,$unique_id,$mstr_id);
    }
    else{
      $attendancearray = array('0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0');
    }
   return $attendancearray;
}
//Function to check holiday or not
function checkforHoliday($con,$newDate,$loc_id,$year)
{
   $ftchhldy = mysqli_query($con,"SELECT COUNT(y.id) as holidays FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$loc_id' AND y.year='$year' AND x.dated='$newDate'");
   $ftchhldyrs = mysqli_fetch_object($ftchhldy);
   $holi = $ftchhldyrs->holidays;
   return $holi;
  
}
//Function to check sunday or not
function checkSunday($newDate)
{
      $givendate=$newDate;
      $MyGivenDateIn = strtotime($givendate);
      $ConverDate = date("l", $MyGivenDateIn);
      $ConverDateTomatch = strtolower($ConverDate);
   return $ConverDateTomatch;
}
function checkWeekOff($con,$mstr_id,$newDate)
{
    $sltQry = mysqli_query($con, "SELECT * FROM hr_weekoff_emp_list a, hr_weekoff b WHERE a.emp_id='$mstr_id' AND a.frm_dt <= '$newDate' AND a.to_dt >= '$newDate' AND a.request_no=b.request_no AND b.status='1'");
    $wkof_rows = mysqli_num_rows($sltQry);
    if($wkof_rows > 0){
        // $ConverDateTomatch="weekoff";
        $wkofrs = mysqli_fetch_object($sltQry);
        $wkof = $wkofrs->week_day;
        $wkofdt1 = explode(",",$wkof);
        $wkofdt2 = implode("||",$wkofdt1);
        $weekdays[] = daysFullName($wkofdt2);
        $dayOfWeek = date('l', strtotime($newDate));
        // echo 'dayOfWeek : '.in_array($dayOfWeek,$weekdays[0]);
        if (in_array($dayOfWeek,$weekdays[0])) {
            $ConverDateTomatch="weekoff";
        }
    }else{
        $givendate=$newDate;
        $MyGivenDateIn = strtotime($givendate);
        $ConverDate = date("l", $MyGivenDateIn);
        $ConverDateTomatch = strtolower($ConverDate);
        if($ConverDateTomatch == 'sunday'){
            $ConverDateTomatch = "weekoff";
        }
    }
    return $ConverDateTomatch;
}
//Function to check additional holiday or not
function checkAdditionalholiday($con,$newDate,$loc_id,$year)
{
   $ftchadhldy = mysqli_query($con,"SELECT COUNT(y.id) as addholiday FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.add_app_status = '1' AND y.office='$loc_id' AND y.year='$year' AND x.dated = '$newDate'");
                      $ftchadhldyrs = mysqli_fetch_object($ftchadhldy);
                      $adhldy = $ftchadhldyrs->addholiday;
  
   return $adhldy;
                    
}

//Function to check Outstation duty
function checkOutstationduty($con,$ConverDateTomatch,$holi,$adhldy,$newDate,$emp_id)
{
   //Checking for off duty.
                     if($ConverDateTomatch == "sunday" || $holi>0 || $adhldy>0)
                     {
                         //Checking wheather Out Station Duty exist or not...
                        $offoddtl = mysqli_query($con,"SELECT COUNT(id) AS offod FROM hr_outstation_duty WHERE ((date(intime)<='$newDate' AND outtime='0000-00-00 00:00:00') OR ('$newDate' >= date(intime) AND '$newDate' <= date(outtime))) AND od_type='Offduty' AND od_status='Approved' AND p_name='$emp_id'");
                        $offoddtlrs = mysqli_fetch_object($offoddtl);
                        $offod=$offoddtlrs->offod;
                     }
}

//------New modification
//Off Days Calculations

function offDaysCalc($con,$msdt,$mldt,$l_id,$year,$mstr_id){
    $startDate = strtotime($msdt);
    $endDate = strtotime($mldt);
    
    $sundaysc = array();
    
    /*
    while($startDate <= $endDate){
        $dayOfWeek = date('w', $startDate);
        if ($dayOfWeek == 0) {
            $sundaysc[] = date('Y-m-d',$startDate);
        }
        $startDate = strtotime('+1 day', $startDate);
    }
    */

    //---------Emp's weekoff Start
    $sltQry = mysqli_query($con, "SELECT * FROM hr_weekoff_emp_list a, hr_weekoff b WHERE a.emp_id='$mstr_id' AND a.frm_dt <= '$msdt' AND a.to_dt >= '$mldt' AND a.request_no=b.request_no AND b.status='1'");
    $wkof_rows = mysqli_num_rows($sltQry);
    if($wkof_rows > 0){
        $wkofrs = mysqli_fetch_object($sltQry);
        $wkof = $wkofrs->week_day;
        $wkofdt1 = explode(",",$wkof);
        // $wkofdt2 = implode("','",$wkofdt1);
        $wkofdt2 = implode("||",$wkofdt1);
        $weekdays[] = daysFullName($wkofdt2);
        while($startDate <= $endDate){
            $dayOfWeek = date('l', $startDate);
            if (in_array($dayOfWeek,$weekdays)) {
                $sundaysc[] = date('Y-m-d',$startDate);
            }
            $startDate = strtotime('+1 day', $startDate);
        }
    }else{
        while($startDate <= $endDate){
            $dayOfWeek = date('w', $startDate);
            if ($dayOfWeek == 0) {
                $sundaysc[] = date('Y-m-d',$startDate);
            }
            $startDate = strtotime('+1 day', $startDate);
        }
    }
    //---------Emp's weekoff End
    
    //Checking wheather the array is empty or not
    if (empty($sundaysc)) {
        $sundays=0;
    }else{
    //$xy='2023-04-01';
        $date1 = date('Y-m-d', strtotime($msdt.'+5 days'));
        end($sundaysc);         
        // move the internal pointer to the end of the array
    
    // echo 'sundaysc0000 :- ';
    // print_r($sundaysc);
        
        $lkey = key($sundaysc);
        $sundays=0;

        for($x=0;$x <= $lkey;$x++)
        {
            if($sundaysc[$x] == $msdt)
            {
                $qry = mysqli_query($con,"SELECT count(id) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= DATE_ADD('$sundaysc[$x]', INTERVAL 1 DAY) AND `pdate` <= DATE_ADD('$sundaysc[$x]', INTERVAL 5 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') AND od_in_time = '0000-00-00 00:00:00' AND od_out_time = '0000-00-00 00:00:00' AND (`duty_no`='' OR `duty_no`=NULL) AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )");
                $qryrs = mysqli_fetch_object($qry);
                if($qryrs->num != '5')
                {
                    $sundays=$sundays+1;
                }
            }
            else if($msdt < $sundaysc[$x] && $sundaysc[$x] < $date1)
            {
                $qry =  mysqli_query($con,"SELECT `pdate` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= '$msdt' AND ((`pdate` <= DATE_ADD('$msdt', INTERVAL 5 DAY) AND `in_app_status` IN ('1','3')) OR (od_in_time <> '0000-00-00 00:00:00' AND od_out_time <> '0000-00-00 00:00:00') OR (`duty_no`!='' OR `duty_no`!=NULL))
                UNION (SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND `dated` >= '$msdt' AND `dated` <= DATE_ADD('$msdt', INTERVAL 5 DAY) AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )");
                $qrytrw = mysqli_num_rows($qry);
                if($qrytrw > '0')
                { $sundays=$sundays+1; }
            }
            else{
                $qry =  mysqli_query($con,"SELECT count(id) as num FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$mstr_id' AND `pdate` >= DATE_ADD('$sundaysc[$x]', INTERVAL -5 DAY) AND `pdate` <= DATE_ADD('$sundaysc[$x]', INTERVAL -1 DAY) AND `in_app_status` IN ('0','4','5') AND `out_app_status` IN ('0','4','5') AND od_in_time = '0000-00-00 00:00:00' AND od_out_time = '0000-00-00 00:00:00' AND (`duty_no`='' OR `duty_no`=NULL) AND `pdate` NOT IN(SELECT x.`dated` FROM `hr_chk_leave` x, `hr_leave_app` y WHERE x.`unique_id`=y.`unique_id` AND x.`dated`=`hr_attendance_mstr`.`pdate` AND y.name='$mstr_id' AND (y.`first_approve_status`='1' AND x.`cancel_status`='0') )");
                $qryrs = mysqli_fetch_object($qry);
                if($qryrs->num != '5'){
                    $sundays=$sundays+1;
                } 
            }
        }
        $sundays;
    }
    $implodeVls_a = implode("','",$sundaysc);
    $implodeVls = "'".$implodeVls_a."'";
    $ttlhldy = mysqli_query($con,"SELECT COUNT(x.id) as holidays FROM hr_common_holidays x, hr_holidays y  WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.dated >= '$msdt' AND x.dated <= '$mldt' AND x.dated NOT IN ($implodeVls) GROUP BY x.dated");
    $ttlhldyrs = mysqli_fetch_array($ttlhldy);
    // $ttlholidy = $ttlhldyrs['holidays'];
    $ttlholidy = mysqli_num_rows($ttlhldy);
    /*
    $ttladhldy = mysqli_query($con,"SELECT COUNT(x.id) as addholiday FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.office='$l_id' AND y.year='$year' AND x.dated >= '$msdt' AND x.dated <= '$mldt'");
    $ttladhldyrs = mysqli_fetch_array($ttladhldy);
    $ttladholidy = $ttladhldyrs['addholiday'];
    */
    $ttladhldy = mysqli_query($con,"SELECT DISTINCT x.dated FROM hr_addional_holidays x, hr_holidays y WHERE x.holiday_id=y.id AND y.add_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.dated >= '$msdt' AND x.dated <= '$mldt'");
    $ttladholidy = mysqli_num_rows($ttladhldy);

    if($ttlholidy)
    {
        $ttlholidy=$ttlholidy;
    }else{
        $ttlholidy=0;
    }
    if($ttladholidy)
    {
        $ttladholidy=$ttladholidy;
    }else{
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
    return $offday;
}
//Off Days Calculations ends here
function daysFullName($daysname) {
    $daysVls = explode('||', $daysname);
    $daysFullNameVls = [];

    foreach ($daysVls as $day) {
        $day = strtolower(trim($day));
        switch ($day) {
            case 'sun':
            case 'sunday':
                $daysFullNameVls[] = 'Sunday';
                break;
            case 'mon':
            case 'monday':
                $daysFullNameVls[] = 'Monday';
                break;
            case 'tue':
            case 'tuesday':
                $daysFullNameVls[] = 'Tuesday';
                break;
            case 'wed':
            case 'wednesday':
                $daysFullNameVls[] = 'Wednesday';
                break;
            case 'thu':
            case 'thursday':
                $daysFullNameVls[] = 'Thursday';
                break;
            case 'fri':
            case 'friday':
                $daysFullNameVls[] = 'Friday';
                break;
            case 'sat':
            case 'saturday':
                $daysFullNameVls[] = 'Saturday';
                break;
            default:
                $daysFullNameVls[] = 'Unknown';
        }
    }
    return $daysFullNameVls; // Return the array directly
}
//------New modification





//Function to return fetch component of EARLY, LATE and REPORT
function attendanceCalculation($con,$msdt,$mldt,$mstr_id,$year,$l_id,$l_type,$srvc_id)
{ //umesh

    //--------------------OT & Without OT
    // otornot
    $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$mstr_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
    $otQry = mysqli_query($con, $otQry);
    $otQry = mysqli_fetch_object($otQry);
    $otornot = $otQry->otornot;
    if($otornot=='0' && $l_type=='fact'){
        $l_type = 'office';
    }
    //--------------------OT & Without OT

   //Present Days Calculations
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
                  $ttlpresent=$present;
                }
               
       //Present Days Calculations ends here
       //Absent Days Calculations
       
        $ttlabsentqry = TotalAbsentQuery($msdt, $mldt, $l_id, $year, $mstr_id, $l_type);
        $ttlabsent = mysqli_query($con, "$ttlabsentqry"); //total absent count.
        $absent = mysqli_num_rows($ttlabsent);
        if ($l_type == 'office'){
            if ($absent > 0) {
                $tabsent = $absent;
                //echo $tabsent;
                $od = 0;
                while ($ttlabsentrs2 = mysqli_fetch_object($ttlabsent)) {
                    $dt = $ttlabsentrs2->pdate;
                    // $oddtlrs = ODPresentorNot($con, $dt, $mstr_id); //exist in OD or not.
                    $oddtlrs = ODPresentorNot($con, $msdt, $mldt, $l_id, $mstr_id, $year);
                    $odlvdtlrs = FullLeaveornot($con, $dt, $mstr_id); //exist in leave or not.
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
                    // $ttlabsent = ($tabsent + $ddctv) - $od;
                    $ttlabsent = ($tabsent + $ddctv);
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
        }else if ($l_type == 'project') {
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
       //Absent Days Calculations ends here
       //Off Days Calculations
       $offday = offDaysCalc($con,$msdt,$mldt,$l_id,$year,$mstr_id);
       //Off Days Calculations ends here
       //OD(Out Station Duty) Calculations
           if ($od > 0) {
                 $od = $od;
            } else {
                 $od = 0;
            }
       //OD(Out Station Duty) Calculations ends here
       $attcal = array($present,$ttlpresent,$ttlabsent,$offday,$od,$absent);
   return $attcal;
}
//Function to return fetch component of EARLY, LATE and REPORT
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
            //------------ Sanjaya
                $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$mstr_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
                $otQry = mysqli_query($con, $otQry);
                $otQry = mysqli_fetch_object($otQry);
                $otornot = $otQry->otornot;
                if($otornot=='0' && $loc_typ=='fact'){
                    $loc_typ = 'office';
                }
            //------------ Sanjaya
         }
       if($i!=1)
         { // && $loc_id!=$ftchrs->loc_id  //----will check this condition for why to used this
           
            $loc2=$ftchrs->loc_id;
            $startdt2 = $ftchrs->pdate;
            $loc_typ2 = $ftchrs->loc_type;
            //------------ Sanjaya
                $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$mstr_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
                $otQry = mysqli_query($con, $otQry);
                $otQry = mysqli_fetch_object($otQry);
                $otornot = $otQry->otornot;
                if($otornot=='0' && $loc_typ2=='fact'){
                    $loc_typ2 = 'office';
                }
            //------------ Sanjaya
           $enddt = date('Y-m-d', strtotime('-1 day', strtotime($ftchrs->pdate)));


           //Calling function
           $attcom = attendanceCalculation($con,$startdt,$enddt,$mstr_id,$year,$loc_id,$loc_typ,$srvc_id);
            
                //--------Sanjaya
                $inAftrLunch_outLunchInLelax_a = inAftrLunch_outLunchInLelax_a($con,$srvc_id,$mstr_id,$loc_id,$startdt,$enddt);
                if($inAftrLunch_outLunchInLelax_a>0){
                    $fha_cnt=$fha_cnt+$inAftrLunch_outLunchInLelax_a;
                    if($fha_cnt==1){
                        $prsnt_cnt = 1;
                    }else{
                        $prsnt_cnt = $attcom[1];
                    }
                }else{
                    $prsnt_cnt = $attcom[1];
                }
                //--------Sanjaya
                
            $startdt=$startdt2;
            $loc_id=$loc2;
            $loc_typ=$loc_typ2;
            // $ttlpresentdy = $ttlpresentdy+$attcom[1];
            $ttlpresentdy = $ttlpresentdy+$prsnt_cnt;
            $ttlabsentdy = $ttlabsentdy+$attcom[2];
            $offdays = $offdays+$attcom[3];
            $ods = $ods+$attcom[4];
            $absents = $absents+$attcom[5];
    } 
    
    if($i == $num)
    {  
        $enddt = date('Y-m-d',  strtotime($ftchrs->pdate));
        
        $attcom = attendanceCalculation($con,$startdt,$enddt,$mstr_id,$year,$loc_id,$loc_typ,$srvc_id);
            //--------Sanjaya
            $inAftrLunch_outLunchInLelax_a = inAftrLunch_outLunchInLelax_a($con,$srvc_id,$mstr_id,$loc_id,$startdt,$enddt);
            if($inAftrLunch_outLunchInLelax_a>0){
                $fha_cnt=$fha_cnt+$inAftrLunch_outLunchInLelax_a;
                if($fha_cnt==1){
                    $prsnt_cnt = 1;
                }else{
                    $prsnt_cnt = $attcom[1];
                }
            }else{
                $prsnt_cnt = $attcom[1];
            }
            //--------Sanjaya
            
        // $ttlpresentdy = $ttlpresentdy+$attcom[1];
        $ttlpresentdy = $ttlpresentdy+$prsnt_cnt;
        $ttlabsentdy = $ttlabsentdy+$attcom[2];
        $offdays = $offdays+$attcom[3];
        $ods = $ods+$attcom[4];
        $absents = $absents+$attcom[5];
    }
      $i++; 
}
       $attcomponent = array($ttlpresentdy,$ttlabsentdy,$offdays,$ods,$absents);
   return $attcomponent;
}
//Function to return status per day and its details
function attStatus($con, $newDate, $year, $loc_id, $loc_type, $emp_id, $lcdcnt='0', $egdcnt='0'){
    $yrMnth = date('Y-m', strtotime($newDate));
    $uniqueIds = $loc_id.'-'.$loc_type.'-'.$yrMnth;
    $qryStmnt = "SELECT att_status, sts_msg FROM attendance_status WHERE mstr_emp_id='$emp_id' AND att_date='$newDate'";
    $fetchdtl = mysqli_query($con, $qryStmnt);
    $fetchdtl_obj = mysqli_fetch_object($fetchdtl);
    $status = $fetchdtl_obj->att_status;
    $desc = $fetchdtl_obj->sts_msg;
    $datareturn = array("status"=>$status,"desc"=>$desc,"ltcnt"=>$lcdcnt,"egocnt"=>$egdcnt);
    return $datareturn;
}
//---------attStatus_original
function attStatus_original($con, $newDate, $year, $loc_id, $loc_type, $emp_id, $lcdcnt, $egdcnt) {
    $fetchdtl = mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate ='$newDate' AND status='1' GROUP BY pdate");
    $rs = mysqli_fetch_object($fetchdtl);
    $status = array();
    $desc = array();
    $srvc_id = $rs->srvc_reg_id;
    if(isset($loc_type) && $loc_type == 'office') {
             $year = date('Y',strtotime($newDate));
                                    //Checking wheather the day is holiday or not.
                                                      $holi = checkforHoliday($con,$newDate,$loc_id,$year);
                                                   //Checking wheather the day is sunday or not.
                                                    $ConverDateTomatch = checkSunday($newDate);
                                       //Checking wheather the day is Additional holiday or not.
                                                   
                                                   $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
                                      //Checking wheather the day is absent or present.
                                                   //Checking wheather full leave exist or not...
                                                    $ftchflrs = FullLeaveornot($con,$newDate,$emp_id);
                                                  
                                                    if($rs->in_app_status == '0'){
                                                      //Checking On Duty OD
                                                       $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$newDate' AND DATE(outtime) = '$newDate' AND ofc_intime='Before' AND ofc_outtime='After' AND od_status='Approved' AND outtime_status='Approved'");
                                                       $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                                                       $pod = $chkondutyodrs->pod;
                                                      }
                                                    else if($rs->in_app_status == '0' || $rs->in_app_status == '2' || $rs->in_app_status == '4' || $rs->in_app_status == '5'){
                                                       //Checking wheather Out Station Duty exist or not
                                                     
                                                       $od = ODPresentorNot($con,$newDate,$emp_id);
                                                       }
                                                    else{
                                                     
                                                     //Checking On Duty OD
                                                     $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$newDate' AND DATE(outtime) = '$newDate' AND od_status='Approved' ");
                                                     $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                                                     $pod = $chkondutyodrs->pod;
                                                     
                                                     //Checking wheather 1st half leave exist or not
                                                     $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' >= x.from_date AND '$newDate' <= x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                                                     $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                                                     $fhl = $ftch1sthlrw->fsthlf;
                                                     
                                                     //Checking wheather 2nd half leave exist or not
                                                     $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' >= x.from_date AND '$newDate' <= x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                                                     
                                                     $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                                                     $shl = $ftch2ndhlrw->scndhlf;
                                     // Second deduction for punch out missing
                                                    
                                                     $ftchouttime = mysqli_query($con,"SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                                                AND (x.out_app_status='0' || x.out_app_status='2') AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id' 
                                                AND NOT EXISTS(SELECT z.* FROM hr_leave_app z WHERE z.name='$emp_id' AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1') AND DAYNAME(x.pdate) not in ('Sunday') 
                                                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$loc_id' AND n.year='$year' AND m.dated = x.pdate)
                                                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND (p.ofc_intime='After' OR p.ofc_intime='Before') AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
                                                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')AND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
                                                     $ftchouttimerw = mysqli_fetch_object($ftchouttime);
                                                     $outnull = $ftchouttimerw->hlfabs;
                                                     // First deduction for befor lunch time punch out
                                                
                                                     $ttlfulabsnt1 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
                                                AND ((x.out_app_status='1' AND x.p_out_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id'
                                                AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate >= z.from_date AND x.pdate <= z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.`dated`=x.`pdate` AND (y.fullday='fullday' OR y.fullday='1'))
                                                AND DAYNAME(pdate) not in ('Sunday') 
                                                AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
                                                AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
                                                AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
                                                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdateAND NOT EXISTS(SELECT w.`date_of_joining` FROM `hr_employee_service_register` w WHERE w.`id`='$srvc_id' AND w.`date_of_joining`=x.pdate AND w.`date_of_joining`>'2023-10-01')");
                                                     
                                                     $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt1);
                                                 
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
                                                //Late Come Early Go deduction status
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
    else //Condition for Site Employee
    {
           $year = date('Y',strtotime($newDate));
                                                   //Checking wheather the day is holiday or not.
                                                      $holi = checkforHoliday($con,$newDate,$loc_id,$year);
                                                   
                                                    
                                                   //Checking wheather the day is sunday or not.
                                                    $ConverDateTomatch = checkSunday($newDate);
                                         //Checking wheather the day is Additional holiday or not.
                                                   
                                                   $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
                                         //Checking wheather the day is absent or present.
                                                   //Checking wheather full leave exist or not...
                                                    $ftchflrs = FullLeaveornot($con,$newDate,$emp_id);
                                                
                                                  //Checking wheather 1st half leave exist or not...
                                                     $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' >= x.from_date AND '$newDate' <= x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                                                     $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                                                     $fhl = $ftch1sthlrw->fsthlf;
                                                     
                                                     //Checking wheather 2nd half leave exist or not
                                                     $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' >= x.from_date AND '$newDate' <= x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                                                     
                                                     $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                                                     $shl = $ftch2ndhlrw->scndhlf;
                                                   //Deductionssss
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
//Function to return half leave without any present value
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
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$loc_id' AND y.year='$year') 
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$loc_id' AND k.year='$year') 
    AND pdate NOT IN (SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$startdt' AND date(intime) <= '$enddt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id')
    AND pdate NOT IN (SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$startdt' AND date(p.intime) <= '$enddt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' )
                UNION ALL SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$startdt' AND date(intime) <= '$enddt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$loc_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$loc_id' AND k.year='$year')
      UNION ALL SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$startdt' AND date(p.intime) <= '$enddt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$loc_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$loc_id' AND k.year='$year')
)");
            }
            else{
                $chkhlfcnt = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$startdt' AND x.from_date <= '$enddt' AND x.unique_id=y.unique_id AND y.dated >= '$startdt' AND y.dated <= '$enddt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')
AND y.dated NOT IN(

SELECT pdate FROM `hr_attendance_mstr` WHERE (`in_app_status`='1' OR `out_app_status`='1') AND `pdate` >= '$startdt' AND `pdate` <= '$enddt' 
AND DAYNAME(`pdate`) not in ('Sunday') 
AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`comm_app_status` = '1' AND y.`office`='$loc_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) 
AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`unique_id`=k.`unique_id` AND k.`add_app_status` = '1' AND k.`office`='$loc_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`)AND `mstr_emp_id` = '$mstr_id'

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
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$loc_id' AND y.year='$year') 
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$loc_id' AND k.year='$year') 
    AND pdate NOT IN (SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$startdt' AND date(intime) <= '$enddt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id')
    AND pdate NOT IN (SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$startdt' AND date(p.intime) <= '$enddt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' )
                UNION ALL SELECT date(intime) AS pdate FROM hr_outstation_duty WHERE date(intime) >= '$startdt' AND date(intime) <= '$enddt'  AND od_type='Onduty' AND ofc_intime='Before' AND ofc_outtime='After' AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$loc_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$loc_id' AND k.year='$year')
      UNION ALL SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime) >= '$startdt' AND date(p.intime) <= '$enddt'  AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$mstr_id' 
                
                AND DAYNAME(intime) not in ('Sunday') 
                AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$loc_id' AND y.year='$year') 
                AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$loc_id' AND k.year='$year')
)");
            }
            else{
                $chkhlfcnt = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$mstr_id' AND x.from_date >= '$startdt' AND x.from_date <= '$enddt' AND x.unique_id=y.unique_id AND y.dated >= '$startdt' AND y.dated <= '$enddt' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')
AND y.dated NOT IN(

SELECT pdate FROM `hr_attendance_mstr` WHERE (`in_app_status`='1' OR `out_app_status`='1') AND `pdate` >= '$startdt' AND `pdate` <= '$enddt' 
AND DAYNAME(`pdate`) not in ('Sunday') 
AND NOT EXISTS(SELECT x.* FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`comm_app_status` = '1' AND y.`office`='$loc_id' AND y.`year`='$year' AND x.`dated` = `hr_attendance_mstr`.`pdate`) 
AND NOT EXISTS(SELECT j.* FROM `hr_addional_holidays` j, `hr_holidays` k  WHERE j.`unique_id`=k.`unique_id` AND k.`add_app_status` = '1' AND k.`office`='$loc_id' AND k.`year`='$year' AND j.`dated` = `hr_attendance_mstr`.`pdate`)AND `mstr_emp_id` = '$mstr_id'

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