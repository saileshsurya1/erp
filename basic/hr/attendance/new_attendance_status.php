<?php

// Corrent Month
if(isset($loc_type) && $loc_type == 'office')
{
    $l_id = $loc_id;

    $holi = checkforHoliday($con,$newDate,$loc_id,$year);
    $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
    $ConverDateTomatch = checkSunday($newDate);

    $ttlabsent = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (p_in_time='00:00:00' AND (m_in_time='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status IN ('0','2','4','5'))) AND (od_in_time='0000-00-00 00:00:00' OR od_in_time IS NULL))
    AND DAYNAME(pdate) not in ('Sunday')
    AND NOT EXISTS(SELECT x.dated FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`comm_app_status` = '1' AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `pdate`)
    AND NOT EXISTS(SELECT j.dated FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`unique_id`=k.`unique_id` AND k.`add_app_status` = '1' AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `pdate`)");
    $ttlabsentVls = mysqli_num_rows($ttlabsent);


    $year = date('Y',strtotime($newDate));
    
    // AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL) AND (od_in_type='Onduty' OR (od_out_type='Onduty' OR p_out_time!='00:00:00' OR (m_out_time!='0000-00-00 00:00:00' AND out_app_status='3')))))
    $present = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' AND in_app_status='1') OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND DAYNAME(pdate) not in ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    AND (pdate <= '2024-09-30' OR (pdate >= '2024-10-01' AND pdate IN (SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$id' AND app_status='1')))";
    
    //if absent and full leave (SANJAY)
    $ab_flddn_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (p_in_time='00:00:00' AND m_in_time='00:00:00' AND od_in_time='0000-00-00 00:00:00' AND  p_out_time='00:00:00' AND m_out_time='0000-00-00 00:00:00' AND od_out_time='0000-00-00 00:00:00')
    AND DAYNAME(pdate) not in ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $ab_flddn = mysqli_num_rows($ab_flddn_qry);

    //if manual punch-in Rejected and full leave (SANJAY)
    $reject_manual_punchIn = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (m_in_time!='00:00:00' AND in_app_status='4')
    AND DAYNAME(pdate) not in ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $reject_manual_punchInVls = mysqli_num_rows($reject_manual_punchIn);
    
    //On-Duty (SANJAY)
    $Onduty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Onduty'))
    AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Onduty'))
    AND DAYNAME(pdate) IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    AND (pdate <= '2024-09-30' OR (pdate >= '2024-10-01' AND pdate IN (SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$id' AND app_status='1')))");
    $Onduty = mysqli_num_rows($Onduty_qry);

    //Outstation-Duty (SANJAY)
    // AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Outstation Duty'))
    // AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Outstation Duty'))
    $OutstationDuty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL))
    AND DAYNAME(pdate) IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    AND (pdate <= '2024-09-30' OR (pdate >= '2024-10-01' AND pdate IN (SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$id' AND app_status='1')))");
    $OutstationDuty = mysqli_num_rows($OutstationDuty_qry);
    
    //Off Day (SANJAY)
    // AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Offduty'))
    // AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Offduty'))
    $OffDuty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL))
    AND DAYNAME(pdate) IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    AND (pdate <= '2024-09-30' OR (pdate >= '2024-10-01' AND pdate IN (SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$id' AND app_status='1')))");
    $OffDuty = mysqli_num_rows($OffDuty_qry);

    //Off Day Present (SANJAY)
    $presendOffday_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (p_in_time!='00:00:00' OR m_in_time!='00:00:00')
    AND (p_out_time!='00:00:00' OR m_out_time!='00:00:00')
    AND DAYNAME(pdate) IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    AND (pdate <= '2024-09-30' OR (pdate >= '2024-10-01' AND pdate IN (SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$id' AND app_status='1')))");
    $presendOffday = mysqli_num_rows($presendOffday_qry);

    //if present without leave
    $presentWithoutLv_qry = mysqli_query($con, "$present
    AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $presentWithoutLv = mysqli_num_rows($presentWithoutLv_qry);

    //if present and full leave
    
    
    $flddn_qry = mysqli_query($con, "
    SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND DAYNAME(pdate) not in ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')
    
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
    $inAftrLunch_outInRelax = inAftrLunch_outInRelax($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outWithoutRelax = inAftrLunch_outWithoutRelax($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunchLate = inAftrLunchLate($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inWithRelax_outAftrLunchBeforeRelax = inWithRelax_outAftrLunchBeforeRelax($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    $inWithRelax_outAftrLunchBeforeRelax_bb = inWithRelax_outAftrLunchBeforeRelax_bb($con,$srvc_reg_id,$id,$l_id,$msdt,$mldt,$newDate);
    
    // echo $punch_miss;
    
    if($holi>0){
        echo '<span style="color:pink"><b>H</b></span>';
        $att_process_sts = 'H';
        $sts_msg = 'This day is Holiday.';
    }else if($adhldy>0){
        echo '<span style="color:pink"><b>AH</b></span>';
        $att_process_sts = 'AH';
        $sts_msg = 'This day is Addional Holiday.';
    }else if($flddn>0){
        echo '<span style="color:red"><b>FL</b></span>';
        $att_process_sts = 'FL';
        $sts_msg = 'You have taken full leave for this day.';
    }else if($ab_flddn>0){
        echo '<span style="color:red"><b>FL</b></span>';
        $att_process_sts = 'FL';
        $sts_msg = 'You have taken full leave for this day.';
    }else if($reject_manual_punchInVls>0){
        echo '<span style="color:red"><b>FL</b></span>';
        $att_process_sts = 'FL';
        $sts_msg = 'You have taken full leave for this day.';
    }else if($first_hlv_fab_ddn > 0){
        if($punch_miss > 0){ // 1
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL.SHA.';
            $sts_msg = 'You have taken first half leave for this day. And data is not available for 2nd half.';
        }else if($outBfrLunch > 0){ // 2
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL.SHA.';
            $sts_msg = 'You have taken first half leave for this day. And data is not available for 2nd half.';
        }else if($inAftrLunch_outLunchLelax > 0){ // 3
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL.SHA.';
            $sts_msg = 'You have taken first half leave for this day. And data is not available for 2nd half.';
        }else if($inAftrLunch_outLunchInLelax > 0 || $inAftrLunch_outLunchInLelax_aVls > 0){ // 4
            $stsVls = '<b style="color:green">P.</b> FHL';
            $att_process_sts = 'P.FHL';
            $sts_msg = 'You have taken first half leave for this day.';
        }else if($inAftrLunch_outInRelax > 0){ // 5
            $stsVls = '<b style="color:green">P.</b> FHL';
            $att_process_sts = 'P.FHL';
            $sts_msg = 'You have taken first half leave for this day.';
        }else if($inAftrLunch_outWithoutRelax > 0){ // 6
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL.SHA.';
            $sts_msg = 'You have taken first half leave for this day. And data is not available for 2nd half.';
        }else if($inAftrLunchLate > 0){ // 7
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL.SHA.';
            $sts_msg = 'You have taken first half leave for this day. And data is not available for 2nd half.';
        }else if($inWithRelax_outAftrLunchBeforeRelax > 0 || $inWithRelax_outAftrLunchBeforeRelax_bb > 0){ // 8
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL.SHA.';
            $sts_msg = 'You have taken first half leave for this day. And data is not available for 2nd half.';
        }else{
            echo '<span style="color:green"><b>P.</b> <b style="color:red">FHL</b></span>';
            $att_process_sts = 'P.FHL.';
            $sts_msg = 'You are present for this day. You have taken first half leave for this day.';
        }
        echo '<span style="color:red"><b>'.$stsVls.'</b></span>';
    }else if($second_hlv_fab_ddn > 0){
        if($punch_miss > 0){ // 1
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL.FHA.';
            $sts_msg = 'You have taken second half leave for this day. And data is not available for 1st half.';
        }else if($outBfrLunch > 0){ // 2
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL.FHA.';
            $sts_msg = 'You have taken second half leave for this day. And data is not available for 1st half.';
        }else if($inAftrLunch_outLunchLelax > 0){ // 3
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL.FHA.';
            $sts_msg = 'You have taken second half leave for this day. And data is not available for 1st half.';
        }else if($inAftrLunch_outLunchInLelax > 0){ // 4
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL.FHA.';
            $sts_msg = 'You have taken second half leave for this day. And data is not available for 1st half.';
        }else if($inAftrLunch_outLunchInLelax_aVls > 0){ // 4
            if($oLIR=='0'){
                $stsVls = '<b style="color:green">P</b>,SHL';
                $att_process_sts = 'P.SHL.';
                $sts_msg = 'You are present for this day. You have taken second half leave for this day.';
                $oLIR++;
            }else{
                $stsVls = 'SHL,FHA';
                $att_process_sts = 'SHL.FHA.';
                $sts_msg = 'You have taken second half leave for this day. And data is not available for 1st half.';
                $oLIR++;
            }
        }else if($inAftrLunch_outInRelax > 0){ // 5
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL.FHA.';
            $sts_msg = 'You have taken second half leave for this day. And data is not available for 1st half.';
        }else if($inAftrLunch_outWithoutRelax > 0){ // 6
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL.FHA.';
            $sts_msg = 'You have taken second half leave for this day. And data is not available for 1st half.';
        }else if($inAftrLunchLate > 0){ // 7
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL.FHA.';
            $sts_msg = 'You have taken second half leave for this day. And data is not available for 1st half.';
        }else if($inWithRelax_outAftrLunchBeforeRelax > 0 || $inWithRelax_outAftrLunchBeforeRelax_bb > 0){ // 8
            $stsVls = '<b style="color:green">P.</b> SHL';
            $att_process_sts = 'P.SHL';
            $sts_msg = 'You are present for this day. You have taken second half leave for this day.';
        }else{
            echo '<span style="color:green"><b>P.</b></span>';
            $att_process_sts = 'P.';
            $sts_msg = 'You are present for this day.';
        }
        echo '<span style="color:red"><b>'.$stsVls.'</b></span>';
    }else if($presentWithoutLv > 0){
        if($punch_miss > 0){ // 1
            //  && $OutstationDuty != '0' && $OffDuty != '0'
            if($ConverDateTomatch != "sunday"){
                $stsVls = 'A';
                $att_process_sts = 'A';
                $sts_msg = 'You are absent for this Day.';
            }else if($ConverDateTomatch == "sunday"){
                echo '<span style="color:Fuchsia"><b>S. </b></span>';
                $att_process_sts = 'S';
                $sts_msg = '';
                if($OffDuty > 0){ // 0
                    echo '<span style="color:orange"><b>OFF OD.</b>';
                    $att_process_sts = 'OFF.OD.';
                    $sts_msg = 'You have taken Off duty OD for this day.';
                }else if($Onduty > 0){ // 0
                    echo '<span style="color:orange"><b>ON OD.</b></span>';
                    $att_process_sts = 'ON.OD.';
                    $sts_msg = 'You have taken on duty OD for this day.';
                }else if($OutstationDuty > 0){ // 0
                    echo '<span style="color:orange"><b>OSD.</b></span>';
                    $att_process_sts = 'OSD.';
                    $sts_msg = 'You have taken Out station duty OD for this day.';
                }else if($presendOffday > 0){ // 0
                    echo '<span style="color:green"><b>P.</b></span>';
                    $att_process_sts = 'P.';
                    $sts_msg = 'You are present for this day.';
                }
            }
        }else if($outBfrLunch > 0){ // 2
            $stsVls = 'A';
            $att_process_sts = 'A';
            $sts_msg = 'You are absent for this Day.';
        }else if($inAftrLunch_outLunchLelax > 0){ // 3
            $stsVls = 'A';
            $att_process_sts = 'A';
            $sts_msg = 'You are absent for this Day.';
        }else if($inAftrLunch_outLunchInLelax > 0){ // 4
            $stsVls = '<b style="color:green">P</b>. FHA';
            $att_process_sts = 'P.FHA.';
            $sts_msg = 'You are present for this day. Data is not available for 1st half.';
        }else if($inAftrLunch_outLunchInLelax_aVls > 0){ // 4
            if($oLIR_a=='0'){
                $stsVls = '<b style="color:green">P</b>';
                $att_process_sts = 'P';
                $sts_msg = 'You are present for this day.';
                $oLIR_a++;
            }else{
                $stsVls = '<b style="color:green">P</b>. FHA';
                $att_process_sts = 'P.FHA.';
                $sts_msg = 'You are present for this day. Data is not available for 1st half.';
                $oLIR_a++;
            }
        }else if($inAftrLunch_outInRelax > 0){ // 5
            $stsVls = '<b style="color:green">P</b>. FHA';
            $att_process_sts = 'P.FHA.';
            $sts_msg = 'You are present for this day. Data is not available for 1st half.';
        }else if($inAftrLunch_outWithoutRelax > 0){ // 6
            $stsVls = 'A';
            $att_process_sts = 'A';
            $sts_msg = 'You are absent for this Day.';
        }else if($inAftrLunchLate > 0){ // 7
            $stsVls = 'A';
            $att_process_sts = 'A';
            $sts_msg = 'You are absent for this Day.';
        }else if($inWithRelax_outAftrLunchBeforeRelax > 0 || $inWithRelax_outAftrLunchBeforeRelax_bb > 0){ // 8
            $stsVls = '<b style="color:green">P</b>. SHA';
            $att_process_sts = 'P.SHA.';
            $sts_msg = 'You are present for this day. Data is not available for 2nd half.';
        }else if($manual_punchout_notApprovedVls > 0){ // 0
            $stsVls = 'A';
            $att_process_sts = 'A';
            $sts_msg = 'You are absent for this Day.';
        }else{
            echo '<span style="color:green"><b>P.</b></span>';
            $att_process_sts = 'P.';
            $sts_msg = 'You are present for this day.';
        }
        echo '<span style="color:red"><b>'.$stsVls.'</b></span>';
    }else if($ConverDateTomatch == "sunday"){
        echo '<span style="color:Fuchsia"><b>S. </b></span>';
        $att_process_sts = 'S';
        $sts_msg = 'This day is Sunday.';
        if($OffDuty > 0){ // 0
            echo '<span style="color:orange"><b>OFF OD.</b>';
            $att_process_sts = 'OFF.OD.';
            $sts_msg = 'You have taken Off duty OD for this day.';
        }else if($Onduty > 0){ // 0
            echo '<span style="color:orange"><b>ON OD.</b></span>';
            $att_process_sts = 'ON.OD.';
            $sts_msg = 'You have taken on duty OD for this day.';
        }else if($OutstationDuty > 0){ // 0
            echo '<span style="color:orange"><b>OSD.</b></span>';
            $att_process_sts = 'OSD.';
            $sts_msg = 'You have taken Out station duty OD for this day.';
        }else if($presendOffday > 0){ // 0
            echo '<span style="color:green"><b>P.</b></span>';
            $att_process_sts = 'P.';
            $sts_msg = 'You are present for this day.';
        }
    }else if($ttlabsentVls>0){
        echo '<span style="color:red"><b>A</b></span>';
        $att_process_sts = 'A';
        $sts_msg = 'You are absent for this Day.';
    }else{
        echo '<span style="color:green"><b>P.</b></span>';
        $att_process_sts = 'P';
        $sts_msg = 'You are present for this day.';
    }
    $stsVls = '';
    // $att_process_sts = '';
}
else if($loc_type == 'project'){ // project - Condition for Site Employee

    $l_id = $loc_id;
    $year = date('Y',strtotime($newDate));
    $holi = checkforHoliday($con,$newDate,$loc_id,$year);
    $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
    $ConverDateTomatch = checkSunday($newDate);

    // from-to date with emp_id
    $dateWithEmpID = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
     AND (pdate <= '2024-09-30' OR (pdate >= '2024-10-01' AND pdate IN (SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$id' AND app_status='1')))";

    // type = Project, and not in Holiday
    $notHoliday = "AND loc_type = 'project'
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')";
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


    // $ftchflrs = $flddn
    // $fhl = $first_hlv_fab_ddn

    if($ConverDateTomatch == "sunday"){
        echo '<span style="color:Fuchsia"><b>S.</b></span>';
        $att_process_sts = 'S.';
        $sts_msg = '.';
    }
    else if($holi > 0){
        echo '<span style="color:pink"><b>H.</b></span>';
        $att_process_sts = 'H.';
        $sts_msg = 'This day is Holiday.';
    }
    else if($adhldy > 0){
        echo '<span style=""><b>AH.</b></span>';
        $att_process_sts = 'AH.';
        $sts_msg = 'This day is Addional Holiday.';
    }  
    else if($flddn>0){
        echo '<span style="color:red"><b>FL</b></span>';
        $att_process_sts = 'FL';
        $sts_msg = 'You have taken full leave for this day.';
    }else if($first_hlv_fab_ddn>0){
        echo '<span style="color:red"><b>P, FHL</b></span>';
        $att_process_sts = 'P.FHL.';
        $sts_msg = 'You are present for this day. You have taken first half leave for this day.';
    }else if($second_hlv_fab_ddn>0){
        echo '<span style="color:red"><b>P, SHL</b></span>';
        $att_process_sts = 'P.SHL.';
        $sts_msg = 'You are present for this day. You have taken second half leave for this day.';
    }
    else if($noLeave>0){
        if($fullPresent>0){
            echo '<span style="color:green"><b>P</b></span>';
            $att_process_sts = 'P';
            $sts_msg = 'You are present for this day.';
        }else if($FirstHalfPresent>0){
            echo '<span style="color:red"><b>SHA</b></span>';
            $att_process_sts = 'SHA.';
            $sts_msg = 'Data is not available for 2nd half.';
        }else if($SecoundHalfPresent>0){
            echo '<span style="color:red"><b>FHA</b></span>';
            $att_process_sts = 'FHA.';
            $sts_msg = 'Data is not available for 1st half.';
        }
        // if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0 && $flddn <= 0)
        else if($ConverDateTomatch != "sunday")
        {
            echo '<span style="color:red"><b>A.</b></span>';
            $att_process_sts = 'A.';
            $sts_msg = 'You are absent for this Day.';
        }
    }else{
        if($fullPresent>0){
            if($flddn>0){
                echo '<span style="color:red"><b>FL</b></span>';
                $att_process_sts = 'FL';
                $sts_msg = 'You have taken full leave for this day.';
            }else if($first_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>P, FHL</b></span>';
                $att_process_sts = 'P.FHL.';
                $sts_msg = 'You are present for this day. You have taken first half leave for this day.';
            }else if($second_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>P, SHL</b></span>';
                $att_process_sts = 'P.SHL.';
                $sts_msg = 'You are present for this day. You have taken second half leave for this day.';
            }
        }else if($FirstHalfPresent>0){
            if($flddn>0){
                echo '<span style="color:red"><b>FL</b></span>';
                $att_process_sts = 'FL';
                $sts_msg = 'You have taken full leave for this day.';
            }else if($first_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>FHL, SHA</b></span>';
                $att_process_sts = 'FHL.SHA.';
                $sts_msg = 'You have taken first half leave for this day. And data is not available for 2nd half.';
            }else if($second_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>P, SHL</b></span>';
                $att_process_sts = 'P.SHL.';
                $sts_msg = 'You are present for this day. You have taken second half leave for this day.';
            }
        }else if($SecoundHalfPresent>0){
            if($flddn>0){
                echo '<span style="color:red"><b>FL</b></span>';
                $att_process_sts = 'FL';
                $sts_msg = 'You have taken full leave for this day.';
            }else if($first_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>P, FHL</b></span>';
                $att_process_sts = 'P.FHL.';
                $sts_msg = 'You are present for this day. You have taken first half leave for this day.';
            }else if($second_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>SHL FHA</b></span>';
                $att_process_sts = 'SHL.FHA.';
                $sts_msg = 'You have taken second half leave for this day. Data is not available for 1st half.';
            }
        }
        // if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0 && $flddn <= 0)
        else if($ConverDateTomatch != "sunday"){
            echo '<span style="color:red"><b>A.</b></span>';
            $att_process_sts = 'A.';
            $sts_msg = 'You are absent for this Day.';
        }
    }
}else{ // Manufacture
    $mstr_id = $id;
    $l_id = $loc_id;
    $year = date('Y',strtotime($newDate));
    $holi = checkforHoliday($con,$newDate,$loc_id,$year);
    $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
    $ConverDateTomatch = checkSunday($newDate);

    // from-to date with emp_id
    $dateWithEmpID = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$mstr_id' AND (pdate <= '2024-09-30' OR (pdate >= '2024-10-01' AND pdate IN (SELECT dpr_date FROM hr_emp_dpr WHERE emp_id='$id' AND app_status='1')))";

    // type = manufacture, and not in Holiday
    // AND DAYNAME(pdate) not in ('Sunday')
    
    // AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    // AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')
    $notHoliday = "AND loc_type = 'fact' ";

    // if not (off days and holidays and additional holidays location type project)
    $offdayDeduct_qry = mysqli_query($con, "$dateWithEmpID $notHoliday");
    $offdayDeduct = mysqli_num_rows($offdayDeduct_qry);

    // if (Absent)
    $absent_qry = mysqli_query($con, "$dateWithEmpID AND (duty_no='' OR duty_no=NULL) $notHoliday");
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

    if($ConverDateTomatch == "sunday"){
        echo '<span style="color:Fuchsia"><b>S.</b></span>';
        $att_process_sts = 'S.';
        $sts_msg = 'This day is Sunday.';
        if($halfPresent > 0){ // (0.5)
            echo '<span style="color:green"><b>0.5 P</b></span>';
            $att_process_sts = '0.5P';
            $sts_msg = 'You are present for this day.';
        }else if($oneTimePresent > 0){ // (1)
            echo '<span style="color:green"><b>1 P</b></span>';
            $att_process_sts = '1P';
            $sts_msg = 'You are present for this day.';
        }else if($twoTimePresent > 0){ // (2)
            echo '<span style="color:green"><b>2 P</b></span>';
            $att_process_sts = '2P';
            $sts_msg = 'You are present for this day.';
        }else if($threeTimePresent > 0){ // (3)
            echo '<span style="color:green"><b>3 P</b></span>';
            $att_process_sts = '3P';
            $sts_msg = 'You are present for this day.';
        }
    }
    else if($holi > 0){
        echo '<span style="color:pink"><b>H.</b></span>';
        $att_process_sts = 'H.';
        $sts_msg = 'This day is Holiday.';
        if($halfPresent > 0){ // (0.5)
            echo '<span style="color:green"><b>0.5 P</b></span>';
            $att_process_sts = '0.5P';
            $sts_msg = 'You are present for this day.';
        }else if($oneTimePresent > 0){ // (1)
            echo '<span style="color:green"><b>1 P</b></span>';
            $att_process_sts = '1P';
            $sts_msg = 'You are present for this day.';
        }else if($twoTimePresent > 0){ // (2)
            echo '<span style="color:green"><b>2 P</b></span>';
            $att_process_sts = '2P';
            $sts_msg = 'You are present for this day.';
        }else if($threeTimePresent > 0){ // (3)
            echo '<span style="color:green"><b>3 P</b></span>';
            $att_process_sts = '3P';
            $sts_msg = 'You are present for this day.';
        }
    }
    else if($adhldy > 0){
        echo '<span style=""><b>AH.</b></span>';
        $att_process_sts = 'AH.';
        $sts_msg = 'This day is Addional Holiday.';
        if($halfPresent > 0){ // (0.5)
            echo '<span style="color:green"><b>0.5 P</b></span>';
            $att_process_sts = '0.5P';
            $sts_msg = 'You are present for this day.';
        }else if($oneTimePresent > 0){ // (1)
            echo '<span style="color:green"><b>1 P</b></span>';
            $att_process_sts = '1P';
            $sts_msg = 'You are present for this day.';
        }else if($twoTimePresent > 0){ // (2)
            echo '<span style="color:green"><b>2 P</b></span>';
            $att_process_sts = '2P';
            $sts_msg = 'You are present for this day.';
        }else if($threeTimePresent > 0){ // (3)
            echo '<span style="color:green"><b>3 P</b></span>';
            $att_process_sts = '3P';
            $sts_msg = 'You are present for this day.';
        }
    }
    else if($flddn > 0){
        echo '<span style="color:red"><b>FL.</b></span>';
        $att_process_sts = 'FL.';
        $sts_msg = 'You have taken full leave for this day.';
    }
    
    else if($noLeave > 0 && $absent > 0){ // (NL & A)
        echo '<span style="color:red"><b>A.</b></span>';
        $att_process_sts = 'A.';
        $sts_msg = 'You are absent for this Day.';
    }else if($halfPresent > 0){ // (0.5)
        echo '<span style="color:green"><b>0.5 P</b></span>';
        $att_process_sts = '0.5P';
        $sts_msg = 'You are present for this day.';
    }else if($oneTimePresent > 0){ // (1)
        echo '<span style="color:green"><b>1 P</b></span>';
        $att_process_sts = '1P';
        $sts_msg = 'You are present for this day.';
    }else if($twoTimePresent > 0){ // (2)
        echo '<span style="color:green"><b>2 P</b></span>';
        $att_process_sts = '2P';
        $sts_msg = 'You are present for this day.';
    }else if($threeTimePresent > 0){ // (3)
        echo '<span style="color:green"><b>3 P</b></span>';
        $att_process_sts = '3P';
        $sts_msg = 'You are present for this day.';
    }
    if($first_hlv_ab_ddn > 0){
        echo '<span style="color:red"><b> FHL.</b></span>';
        $att_process_sts = 'FHL.';
        $sts_msg = 'You have taken first half leave for this day.';
    }
    if($second_hlv_ab_ddn > 0){
        echo '<span style="color:red"><b> SHL.</b></span>';
        $att_process_sts = 'SHL.';
        $sts_msg = 'You have taken second half leave for this day.';
    }
}

?>