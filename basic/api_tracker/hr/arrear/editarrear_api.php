<?php
require_once('index.php');
session_start();
$ip_address = $_SERVER['REMOTE_ADDR'];
// ********************************************************
if(isset($input_files->arrear_id) && $input_files->arrear_id != '')
{

    $id = $input_files->arrear_id;
    $edit_data = mysqli_query($con, "SELECT * FROM `hr_arrear_enrty` WHERE `id` = $id");
    $edit_value = mysqli_fetch_object($edit_data);
    $arrear_id = $edit_value->id;
    $emp_id = $edit_value->emp_id;
    $newyr = $edit_value->year;
    $newmnth = $edit_value->month;
    $newmnth_nm = date("F", mktime(null, null, null, $newmnth));
    $l_adjast = $edit_value->l_adjast;
    $absent = $edit_value->absent;
    $wol = $edit_value->wol;
    $total_count_leave = $edit_value->total_count_leave;
    $total_no = $edit_value->total_no;
    $remarks = $edit_value->remarks;
    
    $mstr_qry = "SELECT x.id as empID, y.fullname,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type,p.id as org_id,z.id as dep_id FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k, prj_organisation p WHERE ((ref_id = 0 AND x.emp_name = y.id) OR (ref_id <> 0 AND y.mstr_ref_id = x.ref_id)) AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$emp_id'";
    $qry = mysqli_query($con, $mstr_qry);
    $afmstrdata = mysqli_fetch_object($qry);
    $dept = $afmstrdata->dept_name;
    $dep_id = $afmstrdata->dep_id;
    $org_id = $afmstrdata->org_id;
    $location = $afmstrdata->lname;
    $org = $afmstrdata->organisation;
    $empid = $afmstrdata->empID;
    $loc_id = $afmstrdata->loc_id;
    $loc_type = $afmstrdata->loc_type;
    $qry_ob = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' ORDER BY `id` DESC LIMIT 1");
    $ob_data = mysqli_fetch_object($qry_ob);
    $monthly_ob = $ob_data->monthly_ob;
    $f_date = date('Y-m-01');
    $l_date = date('Y-m-t');
    $qry_fullday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND ((x.from_date BETWEEN '$f_date' AND '$l_date') OR (x.to_date BETWEEN '$f_date' AND '$l_date')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$f_date' AND '$l_date' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND y.cancel_status='0'");
    $full_leave = mysqli_num_rows($qry_fullday_leave);

    $qry_halfday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND x.from_date BETWEEN '$f_date' AND '$l_date' AND x.unique_id=y.unique_id AND y.dated BETWEEN '$f_date' AND '$l_date' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
    $half_leave = mysqli_num_rows($qry_halfday_leave);
    $half_leave_data = $half_leave * 0.5;
    $total_leave_data = $half_leave_data + $full_leave;
    $lv_blnc = $monthly_ob - $total_leave_data;

    // Request By
    $fullname = $afmstrdata->fullname;

    // Department
    $dept;
    $dep_id; // hidden pass

    // Organization
    $org;
    $org_id; // hidden pass

    
    // Leave Forwarded
    $qryf = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$edit_value->emp_id' UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$edit_value->emp_id')");
    $edit_valueafmstrdataf = mysqli_fetch_object($qryf);
    $edit_valueempidf = $edit_valueafmstrdataf->empID;
    $editdate = date('Y-m-d', strtotime(date("$edit_value->year-$edit_value->month")." +1 month"));
    $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$edit_valueempidf' AND `per_month_1st_date` < '$editdate'  ORDER BY `id` DESC LIMIT 1");
    $obj= mysqli_fetch_object($qry_leave_frwd);
    $monthly_cb = $obj->monthly_cb;
    // Leave Forwarded


    // Arrear Days List
    $arrear_days = [];
    $arrear_data = mysqli_query($con, "SELECT * FROM `hr_arrear_detail` WHERE `arrear_id` = $arrear_id");
    while($arrear_rows=mysqli_fetch_object($arrear_data)){
        $arrearDate = $arrear_rows->date;
        
        if($arrear_rows->status=='A'){
            $leave_type_code = 1;
        }else{
            $leave_type_code = 0;
        }
        
        if($arrear_rows->status == 'A'){$leave_type =  "Full Day Deduction";}
        else if($arrear_rows->status == 'HD'){$leave_type =  "Half Day Deduction";}
        else if($arrear_rows->status == 'FHA'){$leave_type =  "1ST Half Deduction";}
        else if($arrear_rows->status == 'SHA'){$leave_type =  "2ND Half Deduction";}
        else if($arrear_rows->status == 'SHP'){$leave_type =  "1ST Half Deduction";}
        else if($arrear_rows->status == 'FHP'){$leave_type =  "2ND Half Deduction";}

        $morp=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$arrear_rows->date' AND status='1'");
        $morp_e = mysqli_fetch_object($morp);
        $entydatatype = $morp_e->in_status;
        $location_status = strtoupper($morp_e->loc_type);
        if($location_status == 'OFFICE' || $location_status == 'FACT'){
            if($entydatatype == '1'){
                $punching_from = "Bio Entry";
            }else if($entydatatype == '2'){
                $punching_from = "Manual Entry";
            }else{
                $punching_from = "NA";
            }
        }else{
            $punching_from = "DPR";
        }

        //----In-time
        $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$arrear_rows->date' AND status='1'");
        $row=mysqli_fetch_array($ftch);
        $newDate = $row['pdate'];
        if($loc_type == 'office' || $loc_type == 'fact'){
            $ftchtm = mysqli_query($con,"SELECT in_time FROM hr_timing WHERE office='$loc_id' AND dated = '$newDate'");
            $ftchtmrs = mysqli_fetch_object($ftchtm);
            $mstrin = $ftchtmrs->in_time;
            $mstrin2 =date('H:i:s',strtotime($mstrin));
            if($row['f_in_time'] != '0000-00-00 00:00:00'){
                $fptm=$row['f_in_time'];
                $oin=date('H:i:s',strtotime($fptm));
            }else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']==$mstrin2){
                $ptm=$row['p_in_time'];
                $oin=date('H:i:s',strtotime($ptm));
            }else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']>$mstrin2){
                $chkod = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_status='Approved' AND ((od_type='Onduty' AND date(intime)='$newDate' AND ofc_intime='Before') OR (od_type='Outstation Duty' AND date(outtime)='$newDate' AND ofc_outtime='Before'))");
                $chkodrw = mysqli_num_rows($chkod);
                if($chkodrw>0){
                    $oin =$mstrin2;
                }else{
                    $ptm=$row['p_in_time'];
                    $oin=date('H:i:s',strtotime($ptm));
                }
            }else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']<$mstrin2){
                $ptm=$row['p_in_time'];
                $oin=date('H:i:s',strtotime($ptm));
            }else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']==$mstrin2){
                $mtm=$row['m_in_time'];
                $oin=date('H:i:s',strtotime($mtm));
            }else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']>$mstrin2){
                $chkodmin = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_intime='Before' AND od_status='Approved' and p_name = '$emp_id'");
                $chkodminrw = mysqli_num_rows($chkodmin);
                if($chkodminrw>0){
                    $oin =$mstrin2;
                }else{
                    $mtm=$row['m_in_time'];
                    $oin=date('H:i:s',strtotime($mtm));
                }
            }else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']<$mstrin2){
                $mtm=$row['m_in_time'];
                $oin=date('H:i:s',strtotime($mtm));
            }else{
                $oin='00:00:00';
            }
        }else{
            $oin='00:00:00';
        }



        //----Out-time
        $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$arrear_rows->date' AND status='1'");
        $row=mysqli_fetch_array($ftch);
        $newDate = $row['pdate'];
        if($loc_type == 'office' || $loc_type == 'fact'){
            if($row['in_app_status'] == '1' || $row['in_app_status'] == '3' ){
                $ftchotm = mysqli_query($con,"SELECT out_time FROM hr_timing WHERE office='$loc_id'");
                $ftchotmrs = mysqli_fetch_object($ftchotm);
                $mstrout=$ftchotmrs->out_time;
                $mstrout2 =date('H:i:s',strtotime($mstrout));
                if($row['f_out_time'] != '0000-00-00 00:00:00'){
                    $fotm=$row['f_out_time'];
                    $oout=date('H:i:s',strtotime($fotm));
                }else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2){
                    $potm=$row['p_out_time'];
                    $oout=date('H:i:s',strtotime($potm));
                }else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']<$mstrout2){
                    $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(outtime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                    $chkodotmrw = mysqli_num_rows($chkodotm);
                    if($chkodotmrw>0){
                        $oout =$mstrout2;
                    }else{
                        $potm=$row['p_out_time'];
                        $oout=date('H:i:s',strtotime($potm));
                    }
                }else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2){
                    $potm=$row['p_out_time'];
                    $oout=date('H:i:s',strtotime($potm));
                }else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']>$mstrout2){
                    $potm=$row['p_out_time'];
                    $oout=date('H:i:s',strtotime($potm));
                }else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']==$mstrout2 && $row['out_app_status'] == '3'){
                    $motm=$row['m_out_time'];
                    $oout=date('H:i:s',strtotime($motm));
                }else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']<$mstrout2 && $row['out_app_status'] == '3'){
                    $chkodmout = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                    $chkodmoutrw = mysqli_num_rows($chkodmout);
                    if($chkodmoutrw>0){
                        $oout =$mstrout2;
                    }else{
                        $motm=$row['m_out_time'];
                        $oout=date('H:i:s',strtotime($motm));
                    }
                }else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']>$mstrout2 && $row['out_app_status'] == '3'){
                    $motm=$row['m_out_time'];
                    $oout=date('H:i:s',strtotime($motm));
                }else if($row['p_out_time'] == '00:00:00' && $row['m_out_time'] == '0000-00-00 00:00:00'){
                    $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(intime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                    $chkodotmrw = mysqli_num_rows($chkodotm);
                    if($chkodotmrw>0){
                        $oout =$mstrout2;
                    }else{
                        $potm=$row['p_out_time'];
                        $oout=date('H:i:s',strtotime($potm));
                    }
                }else{
                    $oout='00:00:00';
                }
            }else{
                $oout= '00:00:00';
            }
        }else{
            $oout= '00:00:00'; 
        }

        if($arrear_rows->leave_adjest=='YES'){
            $leave_adjustment = '1';
            // Leave Adjustment
            $chkleaveapply = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$emp_id' AND ((x.from_date BETWEEN '$arrearDate' AND '$arrearDate') OR (x.to_date BETWEEN '$arrearDate' AND '$arrearDate')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$arrearDate' AND '$arrearDate' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='0' AND y.cancel_status='0'");
            $chkodotmrw = mysqli_num_rows($chkleaveapply);
            $chkleaveapplyhalf = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$emp_id' AND x.from_date BETWEEN '$arrearDate' AND '$arrearDate' AND x.unique_id=y.unique_id AND y.dated BETWEEN '$arrearDate' AND '$arrearDate' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='0' AND (x.cncl_status='0' OR x.cncl_status='0')");
            $chkodotmrwh = mysqli_num_rows($chkleaveapplyhalf);
            if($chkodotmrwh == 0 && $chkodotmrw == 0 ){
                // $lv_adjust_yes_no = '0';
                $leave_adjustment = '2';
            } 
        }else{
            $leave_adjustment = '0';
        }
        
        $arrear_days[] = [
            'check_name' => $arrear_rows->date,
            'status' => $arrear_rows->status,
            'leave_type' => $leave_type,
            'leave_type_code' => $leave_type_code,
            'punching_from' => $punching_from,
            'in_time'=>$oin,
            'out_time'=>$oout,
            'message' => $arrear_rows->message,
            'messagechild' => $arrear_rows->remarks,
            'lvad' => $arrear_rows->leave_adjest,
            'leave_adjustment'=>$leave_adjustment,
            'status_location' => $arrear_rows->arrear_att_type
        ];
    }

    
        $result[] = ['emp_id'=>$emp_id,'fullname'=>$fullname,'dept_nm'=>$dept,'dep_id'=>$dep_id,'org_nm'=>$org,'org_id'=>$org_id,'pyear'=>$newyr,'pmonth'=>$newmnth,'pmonth_nm'=>$newmnth_nm,'monthly_cb'=>$monthly_cb,'lv_blnc'=>$lv_blnc,'l_adjast'=>$l_adjast,'absent'=>$absent,'wol'=>$wol,'total_count_leave'=>$total_count_leave,'total_no'=>$total_no,'remarks'=>$remarks,'arrear_days'=>$arrear_days];
        $api_status='200';
        $api_message='Credential Matched.';
}else{
    $api_status='100';
    $api_message='Credential Not Matched.';
}
    $results = ['status'=>$api_status,'message'=>$api_message,'data_details'=>$result];
    echo json_encode($results);


?>