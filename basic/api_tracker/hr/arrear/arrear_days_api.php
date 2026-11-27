<?php
require_once('index.php');
session_start();
$ip_address = $_SERVER['REMOTE_ADDR'];
// ********************************************************

if(isset($input_files->emp_id) && isset($input_files->newyr) && isset($input_files->newmnth))
{
    $emp_id = mysqli_real_escape_string($con, $input_files->emp_id);
    $newyr = mysqli_real_escape_string($con, $input_files->newyr);
    $newmnth = mysqli_real_escape_string($con, $input_files->newmnth);
    // $loc_id = mysqli_real_escape_string($con, $input_files->loc_id);
    // $loc_type = mysqli_real_escape_string($con, $input_files->loc_type);

    $month = $newmnth;
    $year = $newyr;
    $pmonth = sprintf("%02d", $month);

    $app_month = mysqli_query($con,"SELECT x.*,y.* FROM hr_attendance_appr_details x,hr_attendance_monthly_details y WHERE y.mstr_id = '$emp_id' AND y.pyear = '$year' AND y.pmonth = '$pmonth' AND y.unique_id = x.hamd_req_id AND x.m_actn = '1'");
    $app_month_count = mysqli_num_rows($app_month); 
    if($app_month_count > 0){
        $valc = mysqli_query($con,"SELECT * FROM hr_arrear_enrty WHERE emp_id = $emp_id AND year = $year AND month = $month");
        $count = mysqli_num_rows($valc); 
        if($count == 0){
            $emp_id = mysqli_real_escape_string($con, $emp_id);
            $year = mysqli_real_escape_string($con, $newyr);
            $month = mysqli_real_escape_string($con, $newmnth);
            // $loc_id = mysqli_real_escape_string($con, $loc_id);
            // $loc_type = mysqli_real_escape_string($con, $loc_type);
            $f_date = date('Y-m-d', strtotime(date("$year-$month")));
            $l_date = date('Y-m-t', strtotime(date("$year-$month")));
            $lcdcnt=0;
            $egdcnt=0;
            $col_array = [];
            $newDate_chk = '';
            for ($x = (date($f_date)); $x <= (date($l_date)); $x++) {
                $date = date('d', strtotime($x));
                $array = attStatus($con, $x, $year, $loc_id, $loc_type,$emp_id,$lcdcnt,$egdcnt);
                $lcdcnt=$array['ltcnt'];
                $egdcnt=$array['egocnt'];
                $status = $array['status'];
                $des = $array['desc'];
                $desarray = explode(".", $des);
                $starray = explode(".", $status);
                $tdatacnt = count($starray);
                for ($j = 0; $j < $tdatacnt; $j++) {
                    if(($starray[$j] == 'A') || ($starray[$j] == 'HD') || ($starray[$j] == 'FHA') || ($starray[$j] == 'SHA') || ($starray[$j] == 'FHP') || ($starray[$j] == 'SHP')){
                        $newDate = date("d-m-Y", strtotime($x));

                        if($starray[$j] == 'A'){$leave_type =  "Full Day Deduction";}
                        else if($starray[$j] == 'HD'){$leave_type =  "Half Day Deduction";}
                        else if($starray[$j] == 'FHA'){$leave_type =  "1ST Half Deduction";}
                        else if($starray[$j] == 'SHA'){$leave_type =  "2ND Half Deduction";}
                        else if($starray[$j] == 'SHP'){$leave_type =  "1ST Half Deduction";}
                        else if($starray[$j] == 'FHP'){$leave_type =  "2ND Half Deduction";}


                        $morp=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$x' AND status='1'");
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
                        $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$x' AND status='1'");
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
                        $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate = '$x' AND status='1'");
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


                        // Deduction Type
                        $message = $desarray[$j];


                        // Leave Adjustment
                        $chkleaveapply = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$emp_id' AND ((x.from_date BETWEEN '$x' AND '$x') OR (x.to_date BETWEEN '$x' AND '$x')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$x' AND '$x' AND (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='0' AND y.cancel_status='0'");
                        $chkodotmrw = mysqli_num_rows($chkleaveapply);
                        $chkleaveapplyhalf = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$emp_id' AND x.from_date BETWEEN '$x' AND '$x' AND x.unique_id=y.unique_id AND y.dated BETWEEN '$x' AND '$x' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='0' AND (x.cncl_status='0' OR x.cncl_status='0')");
                        $chkodotmrwh = mysqli_num_rows($chkleaveapplyhalf);
                        if($chkodotmrwh == 0 && $chkodotmrw == 0 ){
                            $lv_adjust_yes_no = '0';
                        }else{
                            $lv_adjust_yes_no = '1';
                        }
                    }
                    
                    if($starray[$j]=='A'){
                        $leave_type_code = 1;
                    }else{
                        $leave_type_code = 0;
                    }
                    
                    $status = $starray[$j];
                    $newDate = $newDate;
                    $leave_type = $leave_type;
                    $punching_from = $punching_from;
                    $deduction_type = $message;
                    $in_time = isset($oin) ? $oin : '00:00:00';
                    $out_time = isset($oout) ? $oout : '00:00:00';
                    $leave_adjustment = $lv_adjust_yes_no;
                    $location_status=$location_status;
                }
                
                    if($newDate_chk!=$newDate){
                        $newDate_chk = $newDate;
                        $col_array[] = ['newDate'=>$newDate,'leave_type'=>$leave_type,'leave_type_code'=>$leave_type_code,'punching_from'=>$punching_from,'deduction_type'=>$deduction_type,'in_time'=>$in_time,'out_time'=>$out_time,'leave_adjustment'=>$leave_adjustment,'status'=>$status,'location_status'=>$location_status];
                    }
            }
        }
    }
    $api_status='200';
    $api_message='Credential Matched.';
}else{
    $api_status='100';
    $api_message='Credential Not Matched.';
}
    $results = ['status'=>$api_status,'message'=>$api_message,'data_details'=>$col_array];
    echo json_encode($results);    
?>