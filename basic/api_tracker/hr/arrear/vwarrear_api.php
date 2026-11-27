<?php
require_once('index.php');
session_start();
$ip_address = $_SERVER['REMOTE_ADDR'];
// ********************************************************

if(isset($input_files->arrear_id))
{
    $arrear_id = $input_files->arrear_id;
    

    $view_data = mysqli_query($con, "SELECT * FROM hr_arrear_enrty WHERE id='$arrear_id'");
    $arrear = mysqli_fetch_object($view_data);

    // Request By
    /*$empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$arrear->emp_id'");
    $empdtls = mysqli_fetch_object($empdetails);*/
    $fullname = getAllemployeedetails($con, $arrear->emp_id);


    // Organisation
    $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id' UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id');");
    $afmstrdata = mysqli_fetch_object($qry);
    $org = $afmstrdata->organisation;
    $loc_id = $afmstrdata->loc_id;
    $loc_type = $afmstrdata->loc_type;
    // echo $org;

    //Location Name
     $location = $afmstrdata->lname;

    // Department Name
    $dept = $afmstrdata->dept_name;

    // Year
    $year = $arrear->year;

    // Month
    $month = date("F", mktime(null, null, null, $arrear->month));

    // Leave Forwarded
    $qryf = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id' UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id');");
    $afmstrdataf = mysqli_fetch_object($qryf);
    $empidf = $afmstrdataf->empID;
    $date = date('Y-m-d', strtotime(date("$arrear->year-$arrear->month")." +1 month"));
    $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empidf' AND `per_month_1st_date` < '$date'  ORDER BY `id` DESC LIMIT 1");
    $obj= mysqli_fetch_object($qry_leave_frwd);
    $monthly_cb = $obj->monthly_cb;



    // Leave Balance
    $qry_l = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id' UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id')");
    $afmstrdata_l = mysqli_fetch_object($qry_l);
    $empid = $afmstrdata_l->empID;
    $qry_ob = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' ORDER BY `id` DESC LIMIT 1");
    $ob_data = mysqli_fetch_object($qry_ob);
    $monthly_ob = $ob_data->monthly_ob;
    $f_date = date('Y-m-01');
    $l_date = date('Y-m-t');
    $qry_fullday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND ((x.from_date BETWEEN '$f_date' AND '$l_date') OR (x.to_date BETWEEN '$f_date' AND '$l_date')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$f_date' AND '$l_date' AND 
    (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND y.cancel_status='0'");
    $full_leave = mysqli_num_rows($qry_fullday_leave);
    $qry_halfday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND x.from_date BETWEEN '$f_date' AND '$l_date' AND x.unique_id=y.unique_id AND 
    y.dated BETWEEN '$f_date' AND '$l_date' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
    $half_leave = mysqli_num_rows($qry_halfday_leave); 
    $half_leave_data = $half_leave * 0.5;
    $total_leave_data = $half_leave_data + $full_leave;
    $lv_blnc = $monthly_ob - $total_leave_data;
    // echo $lv_blnc;


    // Status
    if($arrear->status == 1){
        $sts_vls = "Approved";
    }else if($arrear->status == 2 || $arrear->status == 0){
        $sts_vls = "Pending For Approve";
    }else if($arrear->status == 4){
        $sts_vls = "Hold";
    }else if($arrear->status == 6){
        $sts_vls = "Reject";
    }else if($arrear->status == 3){
        $sts_vls = "Recheck";
    }

    $basic_details[] = ['fullname'=>$fullname,'org'=>$org,'location'=>$location,'dept'=>$dept,'year'=>$year,'month'=>$month,'monthly_cb'=>$monthly_cb,'lv_blnc'=>$lv_blnc,'sts_vls'=>$sts_vls];


    //****************Arrear Days
    $query = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id = '$arrear_id' ORDER BY id ASC");
    $arrear_days = [];
    while($fetch=mysqli_fetch_object($query)){
        $sf_date = $fetch->date;
        $sf_year = $arrear->year;
        $sf_emp = $arrear->emp_id;
        $loc_id = $afmstrdata->loc_id;
        $loc_type = $afmstrdata->loc_type;
        $lcdcnt=0;
        $egdcnt=0;
        $array = attStatus($con,$sf_date,$sf_year,$loc_id,$loc_type,$sf_emp,$lcdcnt,$egdcnt);
        $lcdcnt=$array['ltcnt'];
        $egdcnt=$array['egocnt'];
        $status = $array['status'];
        $starray = explode(".", $status);
        $tdatacnt= count($starray);
        $sts_type_vls = '';
        for($j=0;$j<$tdatacnt;$j++)
        {
            if($starray[$j] == 'A'){
                $leave_type = "Full Day Deduction";
            }else if($starray[$j] == 'HD'){
                $leave_type = "Half Day Deduction";
            }else if($starray[$j] == 'FHA'){
                $leave_type = "1ST Half Deduction";
            }else if($starray[$j] == 'SHA'){
                $leave_type = "2ND Half Deduction";
            }else if($starray[$j] == 'SHP'){
                $leave_type = "1ST Half Deduction";
            }else if($starray[$j] == 'FHP'){
                $leave_type = "2ND Half Deduction";
            }
            /*
            if($tdatacnt==$j){
                $sts_type_vls .= $leave_type;
            }else{
                $sts_type_vls .= $leave_type.", ";
            }
            */
            $sts_type_vls = $leave_type;
        }
        // echo $sts_type_vls;
        //--------
        $morp=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$arrear->emp_id' AND pdate = '$fetch->date' AND status='1'");
        $morp_e = mysqli_fetch_object($morp);
        $entydatatype = $morp_e->in_status;
        $location_status = $morp_e->loc_type;
        if($location_status == 'office'){
            if($entydatatype == '1'){
                $att_entry = "Bio Entry";
            }else if($entydatatype == '2'){
                $att_entry = "Manual Entry";
            }else{
                $att_entry = "NA";
            }
        }else{
            $att_entry = "DPR"; 
        }
        // echo $att_entry;
        //--------
        $ftch=mysqli_query($con,"SELECT * FROM attendance_status WHERE mstr_emp_id='$arrear->emp_id' AND att_date = '$fetch->date'");
        $row=mysqli_fetch_object($ftch);
        $oin = $row->att_in_time;
        /*
        $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$arrear->emp_id' AND pdate = '$fetch->date' AND status='1'");
        $row=mysqli_fetch_array($ftch);
        $newDate = $row['pdate'];
        if($loc_type == 'office'){
            $ftchtm = mysqli_query($con,"SELECT in_time FROM hr_timing WHERE office='$loc_id' AND dated = '$newDate'");
            $ftchtmrs = mysqli_fetch_object($ftchtm);
            $mstrin = $ftchtmrs->in_time;
            $mstrin2 =date('H:i:s',strtotime($mstrin));
            if($row['f_in_time'] != '0000-00-00 00:00:00' )
            {
                $fptm=$row['f_in_time'];
                $oin=date('H:i:s',strtotime($fptm));
                // echo $oin;
            }
            else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']==$mstrin2)
            {
                $ptm=$row['p_in_time'];
                $oin=date('H:i:s',strtotime($ptm));
                // echo $oin;
            }
            else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']>$mstrin2)
            {
                $chkod = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_status='Approved' AND ((od_type='Onduty' AND date(intime)='$newDate' AND ofc_intime='Before') OR (od_type='Outstation Duty' AND date(outtime)='$newDate' AND ofc_outtime='Before'))");
                $chkodrw = mysqli_num_rows($chkod);
                if($chkodrw>0)
                {
                    $oin =$mstrin2;
                    // echo $oin;
                }
                else{
                    $ptm=$row['p_in_time'];
                    $oin=date('H:i:s',strtotime($ptm));
                    // echo $oin;
                }
            }
            else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']<$mstrin2)
            {
                $ptm=$row['p_in_time'];
                $oin=date('H:i:s',strtotime($ptm));
                // echo $oin;
            }
            else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']==$mstrin2)
            {
                $mtm=$row['m_in_time'];
                $oin=date('H:i:s',strtotime($mtm));
                // echo $oin;
            }
            else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']>$mstrin2)
            {
                $chkodmin = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_intime='Before' AND od_status='Approved' and p_name = '$emp_id'");
                $chkodminrw = mysqli_num_rows($chkodmin);
                if($chkodminrw>0)
                {
                    $oin =$mstrin2;
                    // echo $oin;
                }
                else{
                    $mtm=$row['m_in_time'];
                    $oin=date('H:i:s',strtotime($mtm));
                    // echo $oin;
                }
            }
            else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']<$mstrin2)
            {
                $mtm=$row['m_in_time'];
                $oin=date('H:i:s',strtotime($mtm));
                // echo $oin;
            }
            else{
                $oin='00:00:00';
                // echo $oin;
            }
        }
        else
        {
            $oin='00:00:00';
            // echo $oin;
        }
        */
        //--------
        $oout = $row->att_out_time;
        /*
        $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$arrear->emp_id' AND pdate = '$fetch->date' AND status='1'");
        $row=mysqli_fetch_array($ftch);
        $newDate = $row['pdate'];
        if($loc_type == 'office')
        {
            if($row['in_app_status'] == '1' || $row['in_app_status'] == '3' )
            {
                $ftchotm = mysqli_query($con,"SELECT out_time FROM hr_timing WHERE office='$loc_id'");
                $ftchotmrs = mysqli_fetch_object($ftchotm);
                $mstrout=$ftchotmrs->out_time;
                $mstrout2 =date('H:i:s',strtotime($mstrout));
                if($row['f_out_time'] != '0000-00-00 00:00:00')
                {
                    $fotm=$row['f_out_time'];
                    $oout=date('H:i:s',strtotime($fotm));
                    // echo $oout;
                }
                else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2)
                {
                    $potm=$row['p_out_time'];
                    $oout=date('H:i:s',strtotime($potm));
                    // echo $oout;
                }
                else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']<$mstrout2)
                {
                    $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(outtime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                    $chkodotmrw = mysqli_num_rows($chkodotm);
                    if($chkodotmrw>0)
                    {
                        $oout =$mstrout2;
                        // echo $oout;
                    }
                    else{
                        $potm=$row['p_out_time'];
                        $oout=date('H:i:s',strtotime($potm));
                        // echo $oout;
                    }
                }
                else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2)
                {
                    $potm=$row['p_out_time'];
                    $oout=date('H:i:s',strtotime($potm));
                    // echo $oout;
                }
                else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']>$mstrout2)
                {
                    $potm=$row['p_out_time'];
                    $oout=date('H:i:s',strtotime($potm));
                    // echo $oout;
                }
                else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']==$mstrout2 && $row['out_app_status'] == '3')
                {
                    $motm=$row['m_out_time'];
                    $oout=date('H:i:s',strtotime($motm));
                    // echo $oout;
                }
                else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']<$mstrout2 && $row['out_app_status'] == '3')
                {
                    $chkodmout = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                    $chkodmoutrw = mysqli_num_rows($chkodmout);
                    if($chkodmoutrw>0)
                    {
                        $oout =$mstrout2;
                        // echo $oout;
                    }
                    else{
                        $motm=$row['m_out_time'];
                        $oout=date('H:i:s',strtotime($motm));
                        // echo $oout;
                    }
                }
                else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']>$mstrout2 && $row['out_app_status'] == '3')
                {
                    $motm=$row['m_out_time'];
                    $oout=date('H:i:s',strtotime($motm));
                    // echo $oout;
                }
                else if($row['p_out_time'] == '00:00:00' && $row['m_out_time'] == '0000-00-00 00:00:00')
                {  
                    $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(intime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                    $chkodotmrw = mysqli_num_rows($chkodotm);
                    if($chkodotmrw>0)
                    {
                        $oout =$mstrout2;
                        // echo $oout;
                    }
                    else{
                        $potm=$row['p_out_time'];
                        $oout=date('H:i:s',strtotime($potm));
                        // echo $oout;
                    }
                } else {
                    $oout='00:00:00';
                    // echo $oout;
                }
            }
            else
            {
                $oout= '00:00:00';
            }
        }
        else
        {
            $oout= '00:00:00';   
        }
        */
        //--------
        $message = $fetch->message;
        //--------
        $leave_adjest = $fetch->leave_adjest;
        //--------
        $remarks = $fetch->remarks;

        $arrear_days[] = ['dates'=>$sf_date,'sts_type_vls'=>$sts_type_vls,'att_entry'=>$att_entry,'oin'=>$oin,'oout'=>$oout,'message'=>$message,'leave_adjest'=>$leave_adjest,'remarks'=>$remarks];
    }
        //****************Arrear Days

    // Total Arrear Days
    $total_count_leave = $arrear->total_count_leave;

    // Leave Adjusted
    $l_adjast = $arrear->l_adjast;

    // Absent
    $absent = $arrear->absent;

    // Without Leave Adjustment
    $wol = $arrear->wol;

    // Arrear Alow
    $total_no = $arrear->total_no;

    // Remarks
    $remarks = $arrear->remarks;

    $arrear_adjust_dtls[] = ['total_arrear'=>$total_count_leave,'l_adjast'=>$l_adjast,'absent'=>$absent,'wol'=>$wol,'total_no'=>$total_no,'remarks'=>$remarks];

    // Approver Action Message:
    $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$arrear_id' ORDER BY id DESC");
    $approval_trail = []; 
    while($fatch=mysqli_fetch_object($query_action)){
        if($fatch->status == 4){
            $trial_sts = "Hold";
        }else if($fatch->status == 6){
            $trial_sts = "Reject";
        }else if($fatch->status == 3){
            $trial_sts = "Recheck Request";
        }else {
            $trial_sts = $fatch->stage_remark;
        }

        /*$empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
        $empdtlsm = mysqli_fetch_object($empdetailsm);*/
        $trail_fullname = getAllemployeedetails($con, $fatch->emp_id);

        $new_date_created_on = date('d-m-y g:i A', strtotime($fatch->created_on));
        $trail_created_on = $new_date_created_on;

        $trail_message = $fatch->message;
        $approval_trail[] = ['trial_sts'=>$trial_sts,'trail_fullname'=>$trail_fullname,'trail_created_on'=>$trail_created_on,'trail_message'=>$trail_message];
    }
    $api_status='200';
    $api_message='Credential Matched.';
}
else
{
    $api_status='100';
    $api_message='Credential Not Matched.';
}
    $result = ['status'=>$api_status,'message'=>$api_message,'basic_details'=>$basic_details,'arrear_days'=>$arrear_days,'arrear_adjust'=>$arrear_adjust_dtls,'approval_trail'=>$approval_trail];
    
    echo json_encode($result);
?>