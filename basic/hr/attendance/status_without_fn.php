<?php


// Corrent Month
if(isset($loc_type) && $loc_type == 'office')
{
    $l_id = $loc_id;

    $holi = checkforHoliday($con,$newDate,$loc_id,$year);
    $ConverDateTomatch = checkSunday($newDate);

    $ttlabsent = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (p_in_time='00:00:00' AND (m_in_time='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status IN ('0','2','4','5'))) AND (od_in_time='0000-00-00 00:00:00' OR od_in_time IS NULL))
    AND DAYNAME(pdate) not in ('Sunday')
    AND NOT EXISTS(SELECT x.dated FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$l_id' AND y.`year`='$year' AND x.`dated` = `pdate`)
    AND NOT EXISTS(SELECT j.dated FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$l_id' AND k.`year`='$year' AND j.`dated` = `pdate`)");
    $ttlabsentVls = mysqli_num_rows($ttlabsent);


    $year = date('Y',strtotime($newDate));
    
    // AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR ((od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL) AND (od_in_type='Onduty' OR (od_out_type='Onduty' OR p_out_time!='00:00:00' OR (m_out_time!='0000-00-00 00:00:00' AND out_app_status='3')))))
    $present = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (p_in_time!='00:00:00' OR (m_in_time!='00:00:00' AND in_app_status='3') OR (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND DAYNAME(pdate) not in ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')";
    
    //if absent and full leave (SANJAY)
    $ab_flddn_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (p_in_time='00:00:00' AND m_in_time='00:00:00' AND od_in_time='0000-00-00 00:00:00' AND  p_out_time='00:00:00' AND m_out_time='0000-00-00 00:00:00' AND od_out_time='0000-00-00 00:00:00')
    AND DAYNAME(pdate) not in ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $ab_flddn = mysqli_num_rows($ab_flddn_qry);

    //if manual punch-in Rejected and full leave (SANJAY)
    $reject_manual_punchIn = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (m_in_time!='00:00:00' AND in_app_status='4')
    AND DAYNAME(pdate) not in ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $reject_manual_punchInVls = mysqli_num_rows($reject_manual_punchIn);
    
    //On-Duty (SANJAY)
    $Onduty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Onduty'))
    AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Onduty'))
    AND DAYNAME(pdate) IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')");
    $Onduty = mysqli_num_rows($Onduty_qry);

    //Outstation-Duty (SANJAY)
    // AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Outstation Duty'))
    // AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Outstation Duty'))
    $OutstationDuty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL))
    AND DAYNAME(pdate) IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')");
    $OutstationDuty = mysqli_num_rows($OutstationDuty_qry);
    
    //Off Day (SANJAY)
    // AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL AND od_in_type='Offduty'))
    // AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL AND od_out_type='Offduty'))
    $OffDuty_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND ((p_in_time!='00:00:00' OR m_in_time!='00:00:00' OR (p_in_time='00:00:00' AND m_in_time='00:00:00')) AND (od_in_time!='0000-00-00 00:00:00' AND od_in_time IS NOT NULL))
    AND ((p_out_time!='00:00:00' OR m_out_time!='00:00:00' OR (p_out_time='00:00:00' AND m_out_time='00:00:00')) AND (od_out_time!='0000-00-00 00:00:00' AND od_out_time IS NOT NULL))
    AND DAYNAME(pdate) IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')");
    $OffDuty = mysqli_num_rows($OffDuty_qry);

    //Off Day Present (SANJAY)
    $presendOffday_qry = mysqli_query($con, "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id'
    AND (p_in_time!='00:00:00' OR m_in_time!='00:00:00')
    AND (p_out_time!='00:00:00' OR m_out_time!='00:00:00')
    AND DAYNAME(pdate) IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')");
    $presendOffday = mysqli_num_rows($presendOffday_qry);

    //if present without leave
    $presentWithoutLv_qry = mysqli_query($con, "$present
    AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $presentWithoutLv = mysqli_num_rows($presentWithoutLv_qry);

    //if present and full leave
    $flddn_qry = mysqli_query($con, "$present
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND b.fullday='fullday' AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $flddn = mysqli_num_rows($flddn_qry);

    //if present and 1st half leave
    $first_hlv_fab_ddn_qry = mysqli_query($con, "$present
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.first_half='1st_half' OR b.first_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $first_hlv_fab_ddn = mysqli_num_rows($first_hlv_fab_ddn_qry);

    //if present and 2nd half leave
    $second_hlv_fab_ddn_qry = mysqli_query($con, "$present
    AND pdate IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.second_half='2nd_half' OR b.second_half='0.5') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))");
    $second_hlv_fab_ddn = mysqli_num_rows($second_hlv_fab_ddn_qry);

    // echo $id.'---'.$l_id.'---'.$msdt.'---'.$mldt.'---'.$newDate;

    $pdate = $newDate;
    $mstr_id = $id;

    $manual_punchout_notApprovedVls = manual_punchout_notApproved($con,$id,$msdt,$mldt,$newDate); // SANJAY
    
    $punch_miss = punchout_missing($con,$loc_id,$year,$id,$msdt,$mldt,$newDate);
    $outBfrLunch = present_outBeforeLunch($con,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outLunchLelax = inAftrLunch_outLunchLelax($con,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outLunchInLelax = inAftrLunch_outLunchInLelax($con,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outLunchInLelax_aVls = inAftrLunch_outLunchInLelax_a($con,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outInRelax = inAftrLunch_outInRelax($con,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunch_outWithoutRelax = inAftrLunch_outWithoutRelax($con,$id,$l_id,$msdt,$mldt,$newDate);
    $inAftrLunchLate = inAftrLunchLate($con,$id,$l_id,$msdt,$mldt,$newDate);
    $inWithRelax_outAftrLunchBeforeRelax = inWithRelax_outAftrLunchBeforeRelax($con,$id,$l_id,$msdt,$mldt,$newDate);
    
    
    if($holi>0){
        echo '<span style="color:pink"><b>H</b></span>';
        $att_process_sts = 'H';
    }else if($flddn>0){
        echo '<span style="color:red"><b>FL</b></span>';
        $att_process_sts = 'FL';
    }else if($ab_flddn>0){
        echo '<span style="color:red"><b>FL</b></span>';
        $att_process_sts = 'FL';
    }else if($reject_manual_punchInVls>0){
        echo '<span style="color:red"><b>FL</b></span>';
        $att_process_sts = 'FL';
    }else if($first_hlv_fab_ddn > 0){
        if($punch_miss > 0){ // 1
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL,SHA';
        }else if($outBfrLunch > 0){ // 2
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL,SHA';
        }else if($inAftrLunch_outLunchLelax > 0){ // 3
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL,SHA';
        }else if($inAftrLunch_outLunchInLelax > 0 || $inAftrLunch_outLunchInLelax_aVls > 0){ // 4
            $stsVls = '<b style="color:green">P.</b> FHL';
            $att_process_sts = 'P. FHL';
        }else if($inAftrLunch_outInRelax > 0){ // 5
            $stsVls = '<b style="color:green">P.</b> FHL';
            $att_process_sts = 'P. FHL';
        }else if($inAftrLunch_outWithoutRelax > 0){ // 6
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL,SHA';
        }else if($inAftrLunchLate > 0){ // 7
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL,SHA';
        }else if($inWithRelax_outAftrLunchBeforeRelax > 0){ // 8
            $stsVls = 'FHL,SHA';
            $att_process_sts = 'FHL,SHA';
        }else{
            echo '<span style="color:green"><b>P.</b></span>';
            $att_process_sts = 'P.';
        }
        echo '<span style="color:red"><b>'.$stsVls.'</b></span>';
    }else if($second_hlv_fab_ddn > 0){
        if($punch_miss > 0){ // 1
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL,FHA';
        }else if($outBfrLunch > 0){ // 2
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL,FHA';
        }else if($inAftrLunch_outLunchLelax > 0){ // 3
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL,FHA';
        }else if($inAftrLunch_outLunchInLelax > 0){ // 4
            $stsVls = 'FHA,SHL';
            $att_process_sts = 'FHA,SHL';
        }else if($inAftrLunch_outLunchInLelax_aVls > 0){ // 4
            if($oLIR=='0'){
                $stsVls = '<b style="color:green">P</b>,SHL';
                $att_process_sts = 'P,SHL';
                $oLIR++;
            }else{
                $stsVls = 'FHA,SHL';
                $att_process_sts = 'FHA,SHL';
                $oLIR++;
            }
        }else if($inAftrLunch_outInRelax > 0){ // 5
            $stsVls = 'FHA,SHL';
            $att_process_sts = 'FHA,SHL';
        }else if($inAftrLunch_outWithoutRelax > 0){ // 6
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL,FHA';
        }else if($inAftrLunchLate > 0){ // 7
            $stsVls = 'SHL,FHA';
            $att_process_sts = 'SHL,FHA';
        }else if($inWithRelax_outAftrLunchBeforeRelax > 0){ // 8
            $stsVls = '<b style="color:green">P.</b> SHL';
            $att_process_sts = 'P. SHL';
        }else{
            echo '<span style="color:green"><b>P.</b></span>';
            $att_process_sts = 'P.';
        }
        echo '<span style="color:red"><b>'.$stsVls.'</b></span>';
    }else if($presentWithoutLv > 0){
        // echo 'punch_misssss :- '.$punch_miss.'---'.$ConverDateTomatch.'---'.$OffDuty.'---'.$OutstationDuty;
        if($punch_miss > 0){ // 1
            //  && $OutstationDuty != '0' && $OffDuty != '0'

            if($ConverDateTomatch != "sunday"){
                $stsVls = 'A';
                $att_process_sts = 'A';
            }else if($ConverDateTomatch == "sunday"){
                echo '<span style="color:Fuchsia"><b>S.</b></span>';
                $att_process_sts = 'S';
                if($OffDuty > 0){ // 0
                    echo '<span style="color:orange"><b>OFF OD.</b>';
                    $att_process_sts = 'OFF OD.';
                }if($Onduty > 0){ // 0
                    echo '<span style="color:orange"><b>ON OD.</b></span>';
                    $att_process_sts = 'ON OD.';
                }if($OutstationDuty > 0){ // 0
                    echo '<span style="color:orange"><b>OSD.</b></span>';
                    $att_process_sts = 'OSD.';
                }if($presendOffday > 0){ // 0
                    echo '<span style="color:green"><b>P.</b></span>';
                    $att_process_sts = 'P.';
                }
            }
        }else if($outBfrLunch > 0){ // 2
            $stsVls = 'A';
            $att_process_sts = 'A';
        }else if($inAftrLunch_outLunchLelax > 0){ // 3
            $stsVls = 'A';
            $att_process_sts = 'A';
        }else if($inAftrLunch_outLunchInLelax > 0){ // 4
            $stsVls = '<b style="color:green">P</b>. FHA';
            $att_process_sts = 'P. FHA';
        }else if($inAftrLunch_outLunchInLelax_aVls > 0){ // 4
            if($oLIR_a=='0'){
                $stsVls = '<b style="color:green">P</b>';
                $att_process_sts = 'P';
                $oLIR_a++;
            }else{
                $stsVls = '<b style="color:green">P</b>. FHA';
                $att_process_sts = 'P. FHA';
                $oLIR_a++;
            }
        }else if($inAftrLunch_outInRelax > 0){ // 5
            $stsVls = '<b style="color:green">P</b>. FHA';
            $att_process_sts = 'P. FHA';
        }else if($inAftrLunch_outWithoutRelax > 0){ // 6
            $stsVls = 'A';
            $att_process_sts = 'A';
        }else if($inAftrLunchLate > 0){ // 7
            $stsVls = 'A';
            $att_process_sts = 'A';
        }else if($inWithRelax_outAftrLunchBeforeRelax > 0){ // 8
            $stsVls = '<b style="color:green">P</b>. SHA';
            $att_process_sts = 'P. SHA';
        }else if($manual_punchout_notApprovedVls > 0){ // 0
            $stsVls = 'A';
            $att_process_sts = 'A';
        }else{
            echo '<span style="color:green"><b>P.</b></span>';
            $att_process_sts = 'P.';
        }
        echo '<span style="color:red"><b>'.$stsVls.'</b></span>';
    }else if($ConverDateTomatch == "sunday"){
        echo '<span style="color:Fuchsia"><b>S..</b></span>';
        $att_process_sts = 'S';
        if($OffDuty > 0){ // 0
            echo '<span style="color:orange"><b>OFF OD.</b>';
            $att_process_sts = 'OFF OD.';
        }if($Onduty > 0){ // 0
            echo '<span style="color:orange"><b>ON OD.</b></span>';
            $att_process_sts = 'ON OD.';
        }if($OutstationDuty > 0){ // 0
            echo '<span style="color:orange"><b>OSD.</b></span>';
            $att_process_sts = 'OSD.';
        }if($presendOffday > 0){ // 0
            echo '<span style="color:green"><b>P.</b></span>';
            $att_process_sts = 'P.';
        }
    }else if($ttlabsentVls>0){
        echo '<span style="color:red"><b>A</b></span>';
        $att_process_sts = 'A';
    }else{
        echo '<span style="color:green"><b>P.</b></span>';
        $att_process_sts = 'P';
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
    $dateWithEmpID = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id' ";

    // type = Project, and not in Holiday
    $notHoliday = "AND loc_type = 'project'
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$l_id' AND y.year='$year')
    AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$l_id' AND k.year='$year')";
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


    // $ftchflrs = $flddn
    // $fhl = $first_hlv_fab_ddn

    if($ConverDateTomatch == "sunday"){
        echo '<span style="color:Fuchsia"><b>S.</b></span>';
        $att_process_sts = 'S.';
    }
    else if($holi > 0){
        echo '<span style="color:pink"><b>H.</b></span>';
        $att_process_sts = 'H.';
    }
    else if($adhldy > 0){
        echo '<span style=""><b>AH.</b></span>';
        $att_process_sts = 'AH.';
    }    
    else if($noLeave>0){
        if($fullPresent>0){
            echo '<span style="color:green"><b>P</b></span>';
            $att_process_sts = 'P';
        }else if($FirstHalfPresent>0){
            echo '<span style="color:red"><b>SHA</b></span>';
            $att_process_sts = 'SHA';
        }else if($SecoundHalfPresent>0){
            echo '<span style="color:red"><b>FHA</b></span>';
            $att_process_sts = 'FHA';
        }
        // if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0 && $flddn <= 0)
        else if($ConverDateTomatch != "sunday")
        {
            echo '<span style="color:red"><b>A.</b></span>';
            $att_process_sts = 'A.';
        }
    }else{
        if($fullPresent>0){
            if($flddn>0){
                echo '<span style="color:red"><b>FL</b></span>';
                $att_process_sts = 'FL';
            }else if($first_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>P, FHL</b></span>';
                $att_process_sts = 'P, FHL';
            }else if($second_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>P, SHL</b></span>';
                $att_process_sts = 'P, SHL';
            }
        }else if($FirstHalfPresent>0){
            if($flddn>0){
                echo '<span style="color:red"><b>FL</b></span>';
                $att_process_sts = 'FL';
            }else if($first_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>FHL, SHA</b></span>';
                $att_process_sts = 'FHL, SHA';
            }else if($second_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>P, SHL</b></span>';
                $att_process_sts = 'P, SHL';
            }
        }else if($SecoundHalfPresent>0){
            if($flddn>0){
                echo '<span style="color:red"><b>FL</b></span>';
                $att_process_sts = 'FL';
            }else if($first_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>P, FHL</b></span>';
                $att_process_sts = 'P, FHL';
            }else if($second_hlv_fab_ddn>0){
                echo '<span style="color:red"><b>SHL PHA</b></span>';
                $att_process_sts = 'SHL PHA';
            }
        }
        // if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0 && $flddn <= 0)
        else if($ConverDateTomatch != "sunday"){
            echo '<span style="color:red"><b>A.</b></span>';
            $att_process_sts = 'A.';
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
    $dateWithEmpID = "SELECT DISTINCT pdate FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$mstr_id' ";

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
        if($halfPresent > 0){ // (0.5)
            echo '<span style="color:green"><b>0.5 P</b></span>';
            $att_process_sts = '0.5 P';
        }else if($oneTimePresent > 0){ // (1)
            echo '<span style="color:green"><b>1 P</b></span>';
            $att_process_sts = '1 P';
        }else if($twoTimePresent > 0){ // (2)
            echo '<span style="color:green"><b>2 P</b></span>';
            $att_process_sts = '2 P';
        }else if($threeTimePresent > 0){ // (3)
            echo '<span style="color:green"><b>3 P</b></span>';
            $att_process_sts = '3 P';
        }
    }
    else if($holi > 0){
        echo '<span style="color:pink"><b>H.</b></span>';
        $att_process_sts = 'H.';
        if($halfPresent > 0){ // (0.5)
            echo '<span style="color:green"><b>0.5 P</b></span>';
            $att_process_sts = '0.5 P';
        }else if($oneTimePresent > 0){ // (1)
            echo '<span style="color:green"><b>1 P</b></span>';
            $att_process_sts = '1 P';
        }else if($twoTimePresent > 0){ // (2)
            echo '<span style="color:green"><b>2 P</b></span>';
            $att_process_sts = '2 P';
        }else if($threeTimePresent > 0){ // (3)
            echo '<span style="color:green"><b>3 P</b></span>';
            $att_process_sts = '3 P';
        }
    }
    else if($adhldy > 0){
        echo '<span style=""><b>AH.</b></span>';
        $att_process_sts = 'AH.';
        if($halfPresent > 0){ // (0.5)
            echo '<span style="color:green"><b>0.5 P</b></span>';
            $att_process_sts = '0.5 P';
        }else if($oneTimePresent > 0){ // (1)
            echo '<span style="color:green"><b>1 P</b></span>';
            $att_process_sts = '1 P';
        }else if($twoTimePresent > 0){ // (2)
            echo '<span style="color:green"><b>2 P</b></span>';
            $att_process_sts = '2 P';
        }else if($threeTimePresent > 0){ // (3)
            echo '<span style="color:green"><b>3 P</b></span>';
            $att_process_sts = '3 P';
        }
    }
    else if($flddn > 0){
        echo '<span style="color:red"><b>FL.</b></span>';
        $att_process_sts = 'FL.';
    }
    else if($first_hlv_ab_ddn > 0){
        if($halfPresent_qry > 0 || $oneTimePresent > 0 || $twoTimePresent > 0 || $threeTimePresent > 0){
            echo '<span style="color:green"><b>P.</b></span>';
            $att_process_sts = 'P.';
        }else{
            echo '<span style="color:red"><b>FHL.</b></span>';
            $att_process_sts = 'FHL.';
        }
    }
    else if($second_hlv_ab_ddn > 0){
        if($halfPresent_qry > 0 || $oneTimePresent > 0 || $twoTimePresent > 0 || $threeTimePresent > 0){
            echo '<span style="color:green"><b>P.</b></span>';
            $att_process_sts = 'P.';
        }else{
            echo '<span style="color:red"><b>SHL.</b></span>';
            $att_process_sts = 'SHL.';
        }
    }
    else if($noLeave > 0 && $absent > 0){ // (NL & A)
        echo '<span style="color:red"><b>A.</b></span>';
        $att_process_sts = 'A.';
    }else if($halfPresent > 0){ // (0.5)
        echo '<span style="color:green"><b>0.5 P</b></span>';
        $att_process_sts = '0.5 P';
    }else if($oneTimePresent > 0){ // (1)
        echo '<span style="color:green"><b>1 P</b></span>';
        $att_process_sts = '1 P';
    }else if($twoTimePresent > 0){ // (2)
        echo '<span style="color:green"><b>2 P</b></span>';
        $att_process_sts = '2 P';
    }else if($threeTimePresent > 0){ // (3)
        echo '<span style="color:green"><b>3 P</b></span>';
        $att_process_sts = '3 P';
    }
}

?>