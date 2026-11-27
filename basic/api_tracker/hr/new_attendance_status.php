<?php

    //******New Weekoff Function Added
    $weekoff = getWeekOffList_dayNm($con, $id, $newDate);
    // echo "weekoff : ".$weekoff;
    //******New Weekoff Function Added

// Corrent Month

// $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
$otQry = "SELECT c.otornot FROM mstr_emp a, hr_employee_service_register b, hr_assignment_promotion_archive_new c WHERE a.id='$id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id)) AND b.id=c.row_id AND c.from_dt<='$newDate' AND c.status_action='1' ORDER BY c.id DESC LIMIT 1";
$otQry = mysqli_query($con, $otQry);
$otQry = mysqli_fetch_object($otQry);
$otornot = $otQry->otornot;
if($otornot=='0' && $loc_type == 'fact'){
    $loc_type = 'office';
}else{
    $loc_type = $l_type;
}

if(isset($loc_type) && $loc_type == 'office')
{
    $year = date('Y',strtotime($newDate));
    $l_id = $loc_id;

    $holi = checkforHoliday($con,$newDate,$loc_id,$year);
    $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
    // $ConverDateTomatch = checkSunday($newDate);
    $ConverDateTomatch = checkWeekOff($con,$id,$newDate);

    $ttlabsent = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time='00:00:00' OR (p_in_time!='00:00:00' AND in_app_status IN ('0','2'))) AND (m_in_time='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status IN ('0','2','4','5'))) AND (od_in_time='0000-00-00 00:00:00' OR od_in_time IS NULL))
    AND DAYNAME(pdate) not in ('$weekoff')
    AND NOT EXISTS(SELECT x.dated FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`comm_app_status` = '1' AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `pdate` AND x.`status`='1')
    AND NOT EXISTS(SELECT j.dated FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`add_app_status` = '1' AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `pdate` AND j.`status`='1')");
    $ttlabsentVls = mysqli_num_rows($ttlabsent);


    $year = date('Y',strtotime($newDate));
    
    // AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL) AND (od_in_type='Onduty' OR (od_out_type='Onduty' OR p_out_time!='00:00:00' OR (m_out_time!='0000-00-00 00:00:00' AND out_app_status='3')))))
    //DPR Relax
    $dprQry = mysqli_query($con, "SELECT a.* FROM hr_dpr_emp_list a, hr_dpr_emp_main b WHERE a.emp_id='$id' AND a.main_request_no=b.request_no AND b.from_date <= '$newDate' AND b.last_relaxation_date >= '$newDate' AND b.status='1' AND (a.cancel_created_on='0000-00-00 00:00:00' OR (a.cancel_created_on<>'0000-00-00 00:00:00' AND a.cancel_request_no IN (SELECT c.cancel_request_no FROM hr_dpr_emp_cancel c WHERE c.status<>'1')))");
    $dprQryRow = mysqli_num_rows($dprQry);
    if($dprQryRow > 0){
        $dprChk = "";
    }else{
        $dprChk = " AND (pdate <= '2024-10-31' OR (pdate >= '2024-11-01' AND pdate IN (SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$id' AND app_status='1')))";
    }
    $presentDPR_a = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' AND in_app_status='1') OR (m_in_time!='00:00:00' AND (in_app_status='3' OR (in_app_status='4' AND p_in_time!='00:00:00'))) OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND DAYNAME(pdate) not in ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.status='1')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year' AND j.status='1') $dprChk");
    $presentDPR = mysqli_num_rows($presentDPR_a);
    
    //----OT concept otornot
    /*
    $ftch_a = mysqli_query($con,"SELECT `loc_type` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$id' AND `pdate` = '$newDate'");
    $ftch_c = mysqli_fetch_object($ftch_a);
    $ot_l_type = $ftch_c->loc_type;

    $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
    $otQry = mysqli_query($con, $otQry);
    $otQry = mysqli_fetch_object($otQry);
    $otornot = $otQry->otornot;
    if($otornot=='0' && $ot_l_type=='fact'){
        $ot_att_chk = 1;
    }else{
        $ot_att_chk = 0;
    }
    */
    //----OT concept
    
     
    $present = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' AND in_app_status='1') OR (m_in_time!='00:00:00' AND (in_app_status='3' OR (in_app_status='4' AND p_in_time!='00:00:00'))) OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND DAYNAME(pdate) not in ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.status='1')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year' AND j.status='1')";
    
    //if absent and full leave (SANJAY)
    $ab_flddn_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (p_in_time='00:00:00' AND m_in_time='00:00:00' AND od_in_time='0000-00-00 00:00:00' AND  p_out_time='00:00:00' AND m_out_time='0000-00-00 00:00:00' AND od_out_time='0000-00-00 00:00:00')
    AND DAYNAME(pdate) not in ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.status='1')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year' AND j.status='1')
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $ab_flddn = mysqli_num_rows($ab_flddn_qry);

    //if manual punch-in Rejected and full leave (SANJAY)
    $reject_manual_punchIn = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (m_in_time!='00:00:00' AND in_app_status='4')
    AND DAYNAME(pdate) not in ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.status='1')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year' AND j.status='1')
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $reject_manual_punchInVls = mysqli_num_rows($reject_manual_punchIn);
    
    //On-Duty (SANJAY)
    $Onduty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Onduty'))
    AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Onduty'))
    AND DAYNAME(pdate) IN ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.status='1')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year' AND j.status='1')");
    $Onduty = mysqli_num_rows($Onduty_qry);

    //Outstation-Duty (SANJAY)
    // AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Outstation Duty'))
    // AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Outstation Duty'))
    $OutstationDuty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL))
    AND DAYNAME(pdate) IN ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.status='1')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year' AND j.status='1')");
    $OutstationDuty = mysqli_num_rows($OutstationDuty_qry);
    
    //Off Day (SANJAY)
    // AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Offduty'))
    // AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Offduty'))
    $OffDuty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL))
    AND DAYNAME(pdate) IN ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.status='1')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year' AND j.status='1')");
    $OffDuty = mysqli_num_rows($OffDuty_qry);

    //Off Day Present (SANJAY)
    $presendOffday_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (p_in_time!='00:00:00' OR m_in_time!='00:00:00')
    AND (p_out_time!='00:00:00' OR m_out_time!='00:00:00')
    AND DAYNAME(pdate) IN ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.status='1')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year' AND j.status='1')");
    $presendOffday = mysqli_num_rows($presendOffday_qry);

    //if present without leave
    $presentWithoutLv_qry = mysqli_query($con, "$present
    AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $presentWithoutLv = mysqli_num_rows($presentWithoutLv_qry);

    //if present and full leave
    
    
    $flddn_qry = mysqli_query($con, "
    SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND DAYNAME(pdate) not in ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year' AND x.status='1')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year' AND j.status='1')
    
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND b.cancel_status='0')");
    $flddn = mysqli_num_rows($flddn_qry);

    //if present and 1st half leave
    $first_hlv_fab_ddn_qry = mysqli_query($con, "$present
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.first_half='1st_half' OR b.first_half='0.5') AND a.first_approve_status='1' AND b.cancel_status='0')");
    $first_hlv_fab_ddn = mysqli_num_rows($first_hlv_fab_ddn_qry);

    //if present and 2nd half leave
    $second_hlv_fab_ddn_qry = mysqli_query($con, "$present
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.second_half='2nd_half' OR b.second_half='0.5') AND a.first_approve_status='1' AND b.cancel_status='0')");
    $second_hlv_fab_ddn = mysqli_num_rows($second_hlv_fab_ddn_qry);

   
    // echo $id.'---'.$l_id.'---'.$msdt.'---'.$mldt.'---'.$newDate;
    
    $manual_punchout_notApprovedVls = manual_punchout_notApproved($con,$srvc_reg_id,$id,$msdt,$mldt,$newDate); // SANJAY
    
    $punch_miss = punchout_missing($con,$srvc_reg_id,$loc_id,$year,$id,$msdt,$mldt,$newDate);
    $outBfrLunch = present_outBeforeLunch($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outLunchLelax = inAftrLunch_outLunchLelax($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outLunchInLelax = inAftrLunch_outLunchInLelax($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outLunchInLelax_aVls = inAftrLunch_outLunchInLelax_a($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inAfterRelax_outInLelax_nty = inAfterRelax_outInLelax_nty($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outInRelax = inAftrLunch_outInRelax($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outWithoutRelax = inAftrLunch_outWithoutRelax($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunchLate = inAftrLunchLate($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inWithRelax_outAftrLunchBeforeRelax = inWithRelax_outAftrLunchBeforeRelax($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inWithRelax_outAftrLunchBeforeRelax_bb = inWithRelax_outAftrLunchBeforeRelax_bb($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inBeforeRelax_with_ninethirty_a = inBeforeRelax_with_ninethirty($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    
    
    if($holi>0){
        $result11['status_msg']='H';
    }else if($adhldy>0){
        $result11['status_msg']='AH';
    }else if($flddn>0){
        $result11['status_msg']='FL';
    }else if($ab_flddn>0){
        $result11['status_msg']='FL';
    }else if($reject_manual_punchInVls>0){
        $result11['status_msg']='FL';
    }else if($first_hlv_fab_ddn > 0){
        if($presentDPR > 0){
            if($punch_miss > 0){ // 1
                $stsVls = 'FHL,SHA';
            }else if($outBfrLunch > 0){ // 2
                $stsVls = 'FHL,SHA';
            }else if($inAftrLunch_outLunchLelax > 0){ // 3
                $stsVls = 'FHL,SHA';
            }else if($inAftrLunch_outLunchInLelax > 0 || $inAftrLunch_outLunchInLelax_aVls > 0 || $inBeforeRelax_with_ninethirty_a > 0){ // 4
                $stsVls = 'P. FHL';
            }else if($inAftrLunch_outInRelax > 0){ // 5
                $stsVls = 'P. FHL';
            }else if($inAftrLunch_outWithoutRelax > 0){ // 6
                $stsVls = 'FHL,SHA';
            }else if($inAftrLunchLate > 0){ // 7
                $stsVls = 'FHL,SHA';
            }else if($inWithRelax_outAftrLunchBeforeRelax > 0 || $inWithRelax_outAftrLunchBeforeRelax_bb > 0){ // 8
                $stsVls = 'FHL,SHA';
            }else{
                $result11['status_msg']='P. FHL';
            }
        }else{
            $stsVls = 'A';
        }
        $result11['status_msg']=$stsVls; // continue from this line
    }else if($second_hlv_fab_ddn > 0){
        if($presentDPR > 0){
            if($punch_miss > 0){ // 1
                $stsVls = 'SHL,FHA';
            }else if($outBfrLunch > 0){ // 2
                $stsVls = 'SHL,FHA';
            }else if($inAftrLunch_outLunchLelax > 0){ // 3
                $stsVls = 'SHL,FHA';
            }else if($inAftrLunch_outLunchInLelax > 0 || $inBeforeRelax_with_ninethirty_a > 0){ // 4
                $stsVls = 'SHL,FHA';
            }else if($inAftrLunch_outLunchInLelax_aVls > 0){ // 4
                if($oLIR=='0'){
                    $stsVls = 'P. SHL';
                    if($inAfterRelax_outInLelax_nty>0){
                        $stsVls = 'SHL,FHA';
                    }
                    $oLIR++;
                }else{
                    $stsVls = 'SHL,FHA';
                    $oLIR++;
                }
            }else if($inAftrLunch_outInRelax > 0){ // 5
                $stsVls = 'SHL,FHA';
            }else if($inAftrLunch_outWithoutRelax > 0){ // 6
                $stsVls = 'SHL,FHA';
            }else if($inAftrLunchLate > 0){ // 7
                $stsVls = 'SHL,FHA';
            }else if($inWithRelax_outAftrLunchBeforeRelax > 0 || $inWithRelax_outAftrLunchBeforeRelax_bb > 0){ // 8
                $stsVls = 'P. SHL';
            }else{
                $result11['status_msg']='P. SHL';
            }
        }else{
            $stsVls = 'A';
        }
        $result11['status_msg']=$stsVls;
    }else if($presentWithoutLv > 0){
        if($presentDPR > 0){
            if($punch_miss > 0){ // 1
                //  && $OutstationDuty != '0' && $OffDuty != '0'
                if($ConverDateTomatch != "weekoff"){
                    $stsVls = 'A';
                }else if($ConverDateTomatch == "weekoff"){
                    $result11['status_msg']='W';
                    if($OffDuty > 0){ // 0
                        $result11['status_msg']='OFF OD.';
                    }else if($Onduty > 0){ // 0
                        $result11['status_msg']='ON OD.';
                    }else if($OutstationDuty > 0){ // 0
                        $result11['status_msg']='OSD.';
                    }else if($presendOffday > 0){ // 0
                        $result11['status_msg']='P';
                    }
                }
            }else if($outBfrLunch > 0){ // 2
                $stsVls = 'A';
            }else if($inAftrLunch_outLunchLelax > 0){ // 3
                $stsVls = 'A';
            }else if($inAftrLunch_outLunchInLelax > 0 || $inBeforeRelax_with_ninethirty_a > 0){ // 4
                $stsVls = 'P. FHA';
            }else if($inAftrLunch_outLunchInLelax_aVls > 0){ // 4
                if($oLIR_a=='0'){
                    $stsVls = 'P';
                    if($inAfterRelax_outInLelax_nty>0){
                        $stsVls = 'P. FHA';
                    }
                    $oLIR_a++;
                }else{
                    $stsVls = 'P. FHA';
                    $oLIR_a++;
                }
            }else if($inAftrLunch_outInRelax > 0){ // 5
                $stsVls = 'P. FHA';
            }else if($inAftrLunch_outWithoutRelax > 0){ // 6
                $stsVls = 'A';
            }else if($inAftrLunchLate > 0){ // 7
                $stsVls = 'A';
            }else if($inWithRelax_outAftrLunchBeforeRelax > 0 || $inWithRelax_outAftrLunchBeforeRelax_bb > 0){ // 8
                $stsVls = 'P. SHA';
            }else if($manual_punchout_notApprovedVls > 0){ // 0
                $stsVls = 'A';
            }else{
                $stsVls = 'P';
            }
        }else{
            $stsVls = 'A';
        }
        $result11['status_msg']=$stsVls;
    }else if($ConverDateTomatch == "weekoff"){
        $result11['status_msg']='W';
        if($OffDuty > 0){ // 0
            $result11['status_msg']='OFF OD.';
        }else if($Onduty > 0){ // 0
            $result11['status_msg']='ON OD.';
        }else if($OutstationDuty > 0){ // 0
            $result11['status_msg']='OSD.';
        }else if($presendOffday > 0){ // 0
            $result11['status_msg']='P';
        }
    }else if($ttlabsentVls>0){
        $result11['status_msg']='A';
    }else{
        /*
        if($presentDPR > 0){
            $result11['status_msg']='P';
        }else{
            $result11['status_msg']='A';
        }
        */
        if($presentDPR > 0){
            if($punch_miss > 0){ // 1
                if($ConverDateTomatch != "weekoff"){
                    $result11['status_msg']='A';
                }else if($ConverDateTomatch == "weekoff"){
                    $result11['status_msg']='W';
                    if($OffDuty > 0){ // 0
                        $result11['status_msg']='OFF.OD.';
                    }else if($Onduty > 0){ // 0
                        $result11['status_msg']='ON OD.';
                    }else if($OutstationDuty > 0){ // 0
                        $result11['status_msg']='OSD.';
                    }else if($presendOffday > 0){ // 0
                        $result11['status_msg']='P';
                    }
                }
            }else{
                $result11['status_msg']='P';
            }
        }else{
            if($dprQryRow > 0){
                $result11['status_msg']='P';
            }else{
                $result11['status_msg']='A';
            }
        }
    }
    $stsVls = '';
    // $att_process_sts = '';
}
else if($loc_type == 'project'){ // project - Condition for Site Employee

    $l_id = $loc_id;
    $year = date('Y',strtotime($newDate));
    $holi = checkforHoliday($con,$newDate,$loc_id,$year);
    $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
    // $ConverDateTomatch = checkSunday($newDate);
    $ConverDateTomatch = checkWeekOff($con,$id,$newDate);

    // from-to date with emp_id
    $dateWithEmpID = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'";

    // type = Project, and not in Holiday
    $notHoliday = "AND loc_type = 'project'
    AND DAYNAME(pdate) NOT IN ('$weekoff')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')";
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
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $flddn = mysqli_num_rows($flddn_qry);
    
    // 1st half leave
    $first_hlv_fab_ddn_qry = mysqli_query($con, "$dateWithEmpID
    AND loc_type = 'project'
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.first_half='1st_half' OR b.first_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $first_hlv_fab_ddn = mysqli_num_rows($first_hlv_fab_ddn_qry);

    // 2nd half leave
    $second_hlv_fab_ddn_qry = mysqli_query($con, "$dateWithEmpID
    AND loc_type = 'project'
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.second_half='2nd_half' OR b.second_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))
    ");
    $second_hlv_fab_ddn = mysqli_num_rows($second_hlv_fab_ddn_qry);

    // No Leave
    $noLeave_qry = mysqli_query($con, "$dateWithEmpID
    AND loc_type = 'project'
    AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $noLeave = mysqli_num_rows($noLeave_qry);
    
    //-OD Start
    /*
    $Onduty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (`od_in_time` !='0000-00-00 00:00:00' AND `od_out_time` !='0000-00-00 00:00:00' AND od_in_type='Onduty')
    $notHoliday");
    $Onduty = mysqli_num_rows($Onduty_qry);


    $OffDuty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (`od_in_time` !='0000-00-00 00:00:00' AND `od_out_time` !='0000-00-00 00:00:00' AND od_in_type='Offduty')
    AND loc_type = 'project'
    AND DAYNAME(pdate) IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    ");
    $OffDuty = mysqli_num_rows($OffDuty_qry);

    $OutstationDuty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (`od_in_time` !='0000-00-00 00:00:00' AND `od_out_time` !='0000-00-00 00:00:00' AND od_in_type='Outstation Duty')");
    $OutstationDuty = mysqli_num_rows($OutstationDuty_qry);
    */
    //-OD End


    // $ftchflrs = $flddn
    // $fhl = $first_hlv_fab_ddn

    if($ConverDateTomatch == "weekoff"){
        $result11['status_msg']='W';
    }
    else if($holi > 0){
        $result11['status_msg']='H';
    }
    else if($adhldy > 0){
        $result11['status_msg']='AH';
    }  
    else if($flddn>0){
        $result11['status_msg']='FL';
    }else if($first_hlv_fab_ddn>0){
        $result11['status_msg']='P. FHL';
    }else if($second_hlv_fab_ddn>0){
        $result11['status_msg']='P. SHL';
    }
    else if($noLeave>0){
        if($fullPresent>0){
            $result11['status_msg']='P';
        }else if($FirstHalfPresent>0){
            $result11['status_msg']='SHA';
        }else if($SecoundHalfPresent>0){
            $result11['status_msg']='FHA';
        }
        else if($ConverDateTomatch != "weekoff")
        {
            $result11['status_msg']='A';
        }
    }else{
        if($fullPresent>0){
            if($flddn>0){
                $result11['status_msg']='FL';
            }else if($first_hlv_fab_ddn>0){
                $result11['status_msg']='P. FHL';
            }else if($second_hlv_fab_ddn>0){
                $result11['status_msg']='P. SHL';
            }
        }else if($FirstHalfPresent>0){
            if($flddn>0){
                $result11['status_msg']='FL';
            }else if($first_hlv_fab_ddn>0){
                $result11['status_msg']='FHL, SHA';
            }else if($second_hlv_fab_ddn>0){
                $result11['status_msg']='P. SHL';
            }
        }else if($SecoundHalfPresent>0){
            if($flddn>0){
                $result11['status_msg']='FL';
            }else if($first_hlv_fab_ddn>0){
                $result11['status_msg']='P. FHL';
            }else if($second_hlv_fab_ddn>0){
                $result11['status_msg']='SHL,FHA';
            }
        }
        // if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0 && $flddn <= 0)
        else if($ConverDateTomatch != "weekoff"){
            $result11['status_msg']='A';
        }
    }
}else{ // Manufacture
    $mstr_id = $id;
    $l_id = $loc_id;
    $year = date('Y',strtotime($newDate));
    $holi = checkforHoliday($con,$newDate,$loc_id,$year);
    $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
    // $ConverDateTomatch = checkSunday($newDate);
    $ConverDateTomatch = checkWeekOff($con,$id,$newDate);

    // from-to date with emp_id
    $dateWithEmpID = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$mstr_id'";

    // type = manufacture, and not in Holiday
    // AND DAYNAME(pdate) not in ('Sunday')
    
    // AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    // AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')
    // $notHoliday = "AND loc_type = 'fact' ";
    $notHoliday = "";
    
    $odAbsents = " AND od_in_time = '' AND od_out_time = ''";
    $odPresents = " AND `od_in_time` != '0000-00-00 00:00:00' AND `od_out_time` != '0000-00-00 00:00:00'";

    // if not (off days and holidays and additional holidays location type project)
    $offdayDeduct_qry = mysqli_query($con, "$dateWithEmpID $notHoliday");
    $offdayDeduct = mysqli_num_rows($offdayDeduct_qry);

    // if (Absent)
    $absent_qry = mysqli_query($con, "$dateWithEmpID AND (duty_no='' OR duty_no='0' OR duty_no=NULL) $notHoliday");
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
    
    $prst_qry = mysqli_query($con, "$dateWithEmpID AND (duty_no='' OR duty_no=NULL) $notHoliday $odPresents");
    $prst = mysqli_num_rows($prst_qry);
    
    
    // full leave
    // AND loc_type = 'fact'
    $flddn_qry = mysqli_query($con, "$dateWithEmpID
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $flddn = mysqli_num_rows($flddn_qry);
    
    // 1st half leave
    // AND loc_type = 'fact'
    $first_hlv_ab_ddn_qry = mysqli_query($con, "$dateWithEmpID
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.first_half='1st_half' OR b.first_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $first_hlv_ab_ddn = mysqli_num_rows($first_hlv_ab_ddn_qry);

    // 2nd half leave
    // AND loc_type = 'fact'
    $second_hlv_ab_ddn_qry = mysqli_query($con, "$dateWithEmpID
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.second_half='2nd_half' OR b.second_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))
    ");
    $second_hlv_ab_ddn = mysqli_num_rows($second_hlv_ab_ddn_qry);

    // No Leave
    // AND loc_type = 'fact'
    $noLeave_qry = mysqli_query($con, "$dateWithEmpID
    AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$mstr_id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $noLeave = mysqli_num_rows($noLeave_qry);

    if($ConverDateTomatch == "weekoff"){
        $result11['status_msg']='W';
        if($halfPresent > 0){ // (0.5)
            $result11['status_msg']='0.5 P';
        }else if($oneTimePresent > 0){ // (1)
            $result11['status_msg']='1 P';
        }else if($twoTimePresent > 0){ // (2)
            $result11['status_msg']='2 P';
        }else if($threeTimePresent > 0){ // (3)
            $result11['status_msg']='3 P';
        }
    }
    else if($holi > 0){
        $result11['status_msg']='H';
        if($halfPresent > 0){ // (0.5)
            $result11['status_msg']='0.5 P';
        }else if($oneTimePresent > 0){ // (1)
            $result11['status_msg']='1 P';
        }else if($twoTimePresent > 0){ // (2)
            $result11['status_msg']='2 P';
        }else if($threeTimePresent > 0){ // (3)
            $result11['status_msg']='3 P';
        }
    }
    else if($adhldy > 0){
        $result11['status_msg']='AH';
        if($halfPresent > 0){ // (0.5)
            $result11['status_msg']='0.5 P';
        }else if($oneTimePresent > 0){ // (1)
            $result11['status_msg']='1 P';
        }else if($twoTimePresent > 0){ // (2)
            $result11['status_msg']='2 P';
        }else if($threeTimePresent > 0){ // (3)
            $result11['status_msg']='3 P';
        }
    }
    else if($flddn > 0){
        $result11['status_msg']='FL';
    }
    
    else if($noLeave > 0 && $absent > 0 && $prst==0){ // (NL & A)
        $result11['status_msg']='A';
    }else if($halfPresent > 0){ // (0.5)
        $result11['status_msg']='0.5 P';
    }else if($oneTimePresent > 0){ // (1)
        $result11['status_msg']='1 P';
    }else if($twoTimePresent > 0){ // (2)
        $result11['status_msg']='2 P';
    }else if($threeTimePresent > 0){ // (3)
        $result11['status_msg']='3 P';
    }
    if($first_hlv_ab_ddn > 0){
        $result11['status_msg']=' FHL';
    }
    if($second_hlv_ab_ddn > 0){
        $result11['status_msg']=' SHL';
    }
    else if($prst > 0){ // (1)
        $result11['status_msg']='1 P';
    }else{
        // echo "SKR absent : ".$absent;
    }
}

?>