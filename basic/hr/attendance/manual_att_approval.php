<?php
    require_once ('../../config.php');
    require_once ('../../auth.php');
    include_once ('../../workflownotif.php');
    include ('../../approvalmatrixfunction.php');
    $ip_address = $_SERVER['REMOTE_ADDR'];
    // Telegram Notification
function sendTelegram($telegram_msg) {
    $token = "7333207672:AAFiLmW9IODkTguzZ61T0yDnakaEctj1jXk"; // Replace with your Telegram bot token
    $chatID = "-4256719596"; // Replace with your chat ID
    $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chatID";
    $url = $url . "&text=" . urlencode($telegram_msg) . "&parse_mode=html";
    $curl = curl_init();

    $optArray = array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true
    );
    curl_setopt_array($curl, $optArray);
    $resp = curl_exec($curl);
    curl_close($curl);
}
    
    if ($_POST['action'] == 'approved') {
        
        $id = $_POST['id'];
        $type = $_POST['type'];
        $pdate = $_POST['pdate'];
        $emp_id = $_POST['emp_id'];
        $reqaprvlmsg = $_POST['reqaprvlmsg'];
        $status = $_POST['status'];
        $stat_msg_by = $_SESSION['ERP_SESS_ID'];
        $stageno = $_POST['stageno'];
        $created_on = date('Y-m-d H:i:s');
        $menuid = $_POST['menuid'];
        $device_id = $_POST['device_id'];
        $session_id = $_POST['sessid'];
        $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
        $getapproval = mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $financial_status = $getapproval->financial_status;
        $cash_range = $getapproval->cash_range_req;

        $splyqr = mysqli_fetch_object(mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $emp_id . "'"));
        $emp_name = $splyqr->fullname;

        if ($financial_status == '0') {
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
            $stage_count = mysqli_num_rows($approval_sqrydtls);
            $getapproval_emp = mysqli_fetch_object($approval_sqrydtls);
        } else if ($financial_status == '1' && $cash_range == '1') {
            $amount_fatch = mysqli_query($con, "SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");
            $amount_data = $getapproval = mysqli_fetch_object($amount_fatch);
            $request_amount = $amount_data->payreq_amt;
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
            $stage_count = mysqli_num_rows($approval_sqrydtls);
            $getapproval_emp = mysqli_fetch_object($approval_sqrydtls);
        }
        $newstage = $getapproval_emp->stage_no;
        $remarksdetails = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '" . $newstage . "'");
        $stageremarks = mysqli_fetch_object($remarksdetails);
        $stage_remarks = $stageremarks->remarks;
        if ($stage_count == '0') {
            // for final approval
            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
            $final_req = mysqli_fetch_object($vendordetails);

            // hrajaxapproval.php
            //--------------Duraction, LateCome, EarlyLeave---Start
            $empLcId_a = mysqli_query($con, "SELECT y.`loc_id` FROM `hr_attendance_mstr` y WHERE y.`mstr_emp_id` = '$emp_id' AND y.`pdate`='$pdate'");
            $empLcId = mysqli_fetch_object($empLcId_a);
            
            $ftchmintm = mysqli_query($con, "SELECT y.`out_time` FROM `hr_timing` y WHERE y.`dated` < '$pdate' AND y.`office`='$empLcId->loc_id' ORDER BY y.`dated` DESC LIMIT 1");
            $ftchmintmrs = mysqli_fetch_object($ftchmintm);
            $ooutm = $ftchmintmrs->out_time;
            $ooutmfrmt = date("H:i:s", strtotime($ooutm));

            $ftchupdtintm = mysqli_query($con, "SELECT `m_in_time` FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$pdate'");
            $ftchupdtintmrs = mysqli_fetch_object($ftchupdtintm);
            $mintime = $ftchupdtintmrs->m_in_time;

            $getouttime = mysqli_query($con, "SELECT DISTINCT TIME(attend_time) AS ottime FROM hr_attend_bio WHERE userid='$emp_id' AND DATE(attend_time)='$pdate' AND TIME(attend_time) = (SELECT MAX(TIME(attend_time)) AS outtime FROM hr_attend_bio WHERE userid='$emp_id' AND DATE(attend_time)='$pdate') AND TIME(attend_time) > '$mintime'");
            $getouttimerw = mysqli_num_rows($getouttime);
            $getouttimers = mysqli_fetch_object($getouttime);

            if ($getouttimerw > 0) {
                $outm = $getouttimers->ottime;
                // if the employee IN time is greater than office IN time then only lateby time will be countable.
                if ($outm < $ooutmfrmt) {
                    $oouttime = new DateTime($ooutmfrmt);
                    $manual_out2 = new DateTime($outm);
                    $difference2 = $manual_out2->diff($oouttime);
                    $earlyby = $difference2->format("%H:%I:%S");
                } else {
                    $earlyby = "00:00:00";
                }

                //Work duration for the day.
                $outtmr = new DateTime($outm);
                $intmr = new DateTime($mintime);
                $duration = $intmr->diff($outtmr);
                $durationr =
                    $duration->format("%h") .
                    " Hrs " .
                    $duration->format("%i") .
                    " Min";

                // $earlyby
                // $durationr
            }



            //--------------Duraction, LateCome, EarlyLeave---End

            if($type == 'IN'){
                $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='1',`in_stage` = '11' WHERE `id`='$id'");
                $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'in', '1', '11','$stage_remarks','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
                $mainfnlstat = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status` ='2',`in_app_status` ='3',`m_in_time`='$final_req->m_in_time', `min_entry_time`='$final_req->min_entry_time' WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$pdate'");
            } else {
                $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='1',`out_stage` = '11' WHERE `id`='$id'");
                $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'out', '1', '11','$stage_remarks','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
                $mainfnlstat = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `out_status` ='2',`out_app_status` ='3',`m_out_time`='$final_req->m_out_time', `mout_entry_time`='$final_req->mout_entry_time' WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$pdate'");
            }
        } else {
            if($type == 'IN'){
                $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='2',`in_stage` = '$newstage' WHERE `id`='$id'");
                $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'in', '2', '$newstage','$stage_remarks','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
            } else {
                $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='2',`out_stage` = '$newstage' WHERE `id`='$id'");
                $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'out', '2', '$newstage','$stage_remarks','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
            }
        }
          
        //workflow notification.......
        if ($sql) {
           
            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
            $approval_stage = $approval_status = $request_time = $raise_dt = '';
            $final_req = mysqli_fetch_object($vendordetails);
            if($type == 'IN'){
                $approval_stage = $final_req->in_stage;
                $approval_status = $final_req->in_app_status;
                $request_time = ($final_req->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_in_time)) : '00:00:00';
                $raise_dt = ($final_req->min_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->min_entry_time)) : '00:00:00';
            } else {
                $approval_stage = $final_req->out_stage;
                $approval_status = $final_req->out_app_status;
                $request_time = ($final_req->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_out_time)) : '00:00:00';
                $raise_dt = ($final_req->mout_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->mout_entry_time)) : '00:00:00';
            }
            if ($approval_status == 1) {
                $req_date = date('d-m-Y',strtotime($pdate));
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $approval_date = date("Y-m-d H:i:s");
                $eqcr = "SELECT `fullname` FROM `mstr_emp` WHERE `id`= '$sessionid'";
                $efqcr = mysqli_query($con, $eqcr);
                $egqcr = mysqli_fetch_object($efqcr);
                $created_by = $egqcr->fullname;
                $employeeid = $final_req->created_by;
                $url = 'hr/attendance/hr_attendance_aprvl.php';
                $menuid = getMenuById($con, $url);
                $last_id = $final_req->id;
                $notificationmsg = "Manual Attendance (".$type.") for ".$req_date." is Finally Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
                saveNotice($con, $last_id, "Manual Attendance", '', "hr/attendance/my_hr_attendance_aprvl.php?attnce_type=approve", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
                // telegram notification
                    $penwith = statuswithother($con, 'hr_att_aprvl_history', 'manual_id', $id, '1', 'created_by');
                    $telegram_msg .= "Request Date: <b>".$req_date."</b>\r\n";
                    $telegram_msg .= "Request Time: <b>".$request_time."</b>\r\n";
                    $telegram_msg .= "Request Type: <b>".$type."</b> \r\n";
                    $telegram_msg .= "Raised By: <b>".$emp_name."</b> \r\n";
                    $telegram_msg .= "Raised Date & Time: <b>".$raise_dt."</b> \r\n";
                    $telegram_msg .= "Message: <b>".$reqaprvlmsg."</b> \r\n";
                    $telegram_msg .= "Status: <b>Approved</b> \r\n";
                    $telegram_msg .= "<b>".$penwith."</b> \r\n";
                    $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
                    sendTelegram($telegram_msg);

            
            } elseif ($approval_status == 2) {
                $req_date = date('d-m-Y',strtotime($pdate));
                $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
                $final_req = mysqli_fetch_object($vendordetails);
                $last_ins_id = $final_req->id;
                $created_on = date('Y-m-d H:i:s');
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $url = 'hr/attendance/hr_attendance_aprvl.php';
                $menuid = getMenuById($con, $url);
                $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id` = '$sessionid'");
                $fetch = mysqli_fetch_object($qry);
                $created_by = $fetch->fullname;
                $deptid = getdeptid($con, $emp_id);
                $apprvrqry = mysqli_fetch_object(mysqli_query($con, "SELECT `mstr_emp_id` FROM `hr_attendance_manual_mstr` WHERE `id` = '$last_ins_id'"));

                $reciever = getapprover($con, $menuid, $approval_stage, $approval_status, '', '', $deptid, '', $emp_id);
                $notificationmsg = "Manual Attendance (".$type.") for ".$req_date." is Approved  by :  " . $created_by . " and is pending for Next stage approval from your side";
                //notification msg
                saveNotice($con, $last_ins_id, "Manual Attendance", '', "hr/attendance/hr_attendance_aprvl.php", '', $notificationmsg, $reciever, $sessionid, $created_on);
                
                // telegram notification
                    $penwith = payliststatuswith($con, $menuid, $approval_stage, $approval_status, '', '', $deptid, '', $emp_id);
                    $telegram_msg .= "Request Date: <b>".$req_date."</b>\r\n";
                    $telegram_msg .= "Request Time: <b>".$request_time."</b>\r\n";
                    $telegram_msg .= "Request Type: <b>".$type."</b> \r\n";
                    $telegram_msg .= "Raised By: <b>".$emp_name."</b> \r\n";
                    $telegram_msg .= "Raised Date & Time: <b>".$raise_dt."</b> \r\n";
                    $telegram_msg .= "Message: <b>".$reqaprvlmsg."</b> \r\n";
                    $telegram_msg .= "Status: <b>Pending</b> \r\n";
                    $telegram_msg .= "<b>".$penwith."</b> \r\n";
                    $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
                    sendTelegram($telegram_msg);
            }
             
            $lstmnthdt =(new DateTime('first day of last month'))->format('Y-m-d');
            $appr_query = mysqli_query($con,"SELECT m.*, z.`dept_name`, y.`fullname`, k.`reporting_person` FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m WHERE m.mstr_emp_id=y.id AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.pdate >= '$lstmnthdt' AND m.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-','01')) as date FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id = b.hamd_req_id AND a.mstr_id = '$stat_msg_by' AND b.m_actn='1' ORDER BY date DESC LIMIT 1),'2023-01-01') AS date) AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND ((m.`in_status`='2' AND (m.`in_app_status`='0' OR m.`in_app_status`='2')) OR ((m.`out_status`='2' AND (m.`out_app_status`='0' OR m.`out_app_status`='2'))))");
            $pnd_cnt  = mysqli_num_rows($appr_query);
            $app_id = $app_type = '';
            $i = 1;
            if($pnd_cnt < 1){
                $app_id = '0';
                $app_type = $type;
                echo $app_id.'*'.$app_type;
            } else {
                while($fetch = mysqli_fetch_object($appr_query)){
                    
                    $man_type = '';
                    if ($fetch->in_status == '2' && ($fetch->in_app_status == '2' || $fetch->in_app_status == '0')) {
                        $stat = $fetch->in_app_status;
                        $stage_no = $fetch->in_stage;
                        $man_type = 'IN';
                    } elseif ($fetch->out_status == '2' && ($fetch->out_app_status == '2' || $fetch->out_app_status == '0')) {
                        $stat = $fetch->out_app_status;
                        $stage_no = $fetch->out_stage;
                        $man_type = 'OUT';
                    }
                    $url = "hr/attendance/hr_attendance_aprvl.php";
                    $menuid = getMenuById($con, $url);
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = array();
                    $project_id = $subproj_id = $request_amount ='';
                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                    $approver_array[] = $employeeid;
                    $approver_values = explode(',', $approver_array[0]);
                    $app_id = $fetch->id;
                        $app_type = $man_type;
                  
                    if (in_array($stat_msg_by, $approver_values)) {
                        $app_id = $fetch->id;
                        $app_type = $man_type;
                        echo $app_id.'*'.$app_type;
                        break;
                    }
                    if ($i == $pnd_cnt){
                        $app_id = '0';
                        $app_type = $man_type;
                        echo $app_id.'*'.$app_type;
                    }
                $i++;
                }
            }
        }
    }
    if ($_POST['action'] == 'hold') {
        $id = $_POST['id'];
        $type = $_POST['type'];
        $pdate = $_POST['pdate'];
        $emp_id = $_POST['emp_id'];
        $reqaprvlmsg = $_POST['reqaprvlmsg'];
        $stat_msg_by = $_SESSION['ERP_SESS_ID'];
        $session_id = $_POST['sessid'];
        $stageno = $_POST['stageno'];
        $created_on = date('Y-m-d H:i:s');
        $menuid = $_POST['menuid'];
        $device_id = $_POST['device_id'];

        $splyqr = mysqli_fetch_object(mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $emp_id . "'"));
        $emp_name = $splyqr->fullname;

        if($type == 'IN'){
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='4',`in_stage` = '$stageno',`in_approve_by` = '$stat_msg_by' WHERE `id`='$id'");
            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'in', '4', '$stageno','Hold','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
        } else {
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='4',`out_stage` = '$stageno',`out_approve_by` = '$stat_msg_by' WHERE `id`='$id'");
            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'out', '4', '$stageno','Hold','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
        }
        if ($sql) {
            /*notification*/
            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
            $approval_stage = $approval_status = $request_time = $raise_dt = '';
            $final_req = mysqli_fetch_object($vendordetails);
            if($type == 'IN'){
                $approval_stage = $final_req->in_stage;
                $approval_status = $final_req->in_app_status;
                $request_time = ($final_req->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_in_time)) : '00:00:00';
                $raise_dt = ($final_req->min_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->min_entry_time)) : '00:00:00';
            } else {
                $approval_stage = $final_req->in_stage;
                $approval_status = $final_req->out_app_status;
                $request_time = ($final_req->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_out_time)) : '00:00:00';
                $raise_dt = ($final_req->mout_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->mout_entry_time)) : '00:00:00';
            }
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $date = date('Y-m-d H:i:s');
            $url = 'hr/attendance/hr_attendance_aprvl.php';
            $menuid = getMenuById($con, $url);
            $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_att_aprvl_history` ORDER BY `id` DESC LIMIT 1");
            $final_req = mysqli_fetch_object($supplierdetails);
            $last_id = $final_req->id;
            $empdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $sessionid . "'");
            $empdtls = mysqli_fetch_object($empdetails);
            $req_date = date('d-m-Y',strtotime($pdate));
            $created_by = $empdtls->fullname; //Action Done by this person
            $notificationmsg = "Manual Attendance (".$type.") for ".$req_date." is Hold by " . $created_by;
            saveNotice($con, $last_id, "Manual Attendance", '', "hr/attendance/hr_attendance_aprvl.php?attnce_type=Hold", '', $notificationmsg, $emp_id, $sessionid, $date);
            // telegram notification
                    $penwith = statuswithother($con, 'hr_att_aprvl_history', 'manual_id', $id, '4', 'created_by');
                    $telegram_msg .= "Request Date: <b>".$req_date."</b>\r\n";
                    $telegram_msg .= "Request Time: <b>".$request_time."</b>\r\n";
                    $telegram_msg .= "Request Type: <b>".$type."</b> \r\n";
                    $telegram_msg .= "Raised By: <b>".$emp_name."</b> \r\n";
                    $telegram_msg .= "Raised Date & Time: <b>".$raise_dt."</b> \r\n";
                    $telegram_msg .= "Message: <b>".$reqaprvlmsg."</b> \r\n";
                    $telegram_msg .= "Status: <b>Hold</b> \r\n";
                    $telegram_msg .= "<b>".$penwith."</b> \r\n";
                    $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
                    sendTelegram($telegram_msg);
        }
    }
    if ($_POST['action'] == 'reject') {
        $id = $_POST['id'];
        $type = $_POST['type'];
        $pdate = $_POST['pdate'];
        $emp_id = $_POST['emp_id'];
        $reqaprvlmsg = $_POST['reqaprvlmsg'];
        $stat_msg_by = $_SESSION['ERP_SESS_ID'];
        $session_id = $_POST['sessid'];
        $stageno = $_POST['stageno'];
        $dateTime = new DateTime();
        $created_on = date('Y-m-d H:i:s');
        $menuid = $_POST['menuid'];
        $device_id = $_POST['device_id'];

        $splyqr = mysqli_fetch_object(mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $emp_id . "'"));
        $emp_name = $splyqr->fullname;

        if($type == 'IN'){
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='6',`in_stage` = '$stageno' WHERE `id`='$id'");
            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'in', '6', '$stageno','Rejected','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
        } else {
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='6',`out_stage` = '$stageno' WHERE `id`='$id'");
            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'out', '6', '$stageno','Rejected','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
        }
        if ($sql) {
            /*notification*/
            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
            $approval_stage = $approval_status = $request_time = $raise_dt = '';
            $final_req = mysqli_fetch_object($vendordetails);
            if($type == 'IN'){
                $approval_stage = $final_req->in_stage;
                $approval_status = $final_req->in_app_status;
                $request_time = ($final_req->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_in_time)) : '00:00:00';
                $raise_dt = ($final_req->min_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->min_entry_time)) : '00:00:00';
            } else {
                $approval_stage = $final_req->in_stage;
                $approval_status = $final_req->out_app_status;
                $request_time = ($final_req->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_out_time)) : '00:00:00';
                $raise_dt = ($final_req->mout_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->mout_entry_time)) : '00:00:00';
            }
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $date = date('Y-m-d H:i:s');
            $url = 'hr/attendance/my_hr_attendance_aprvl.php';
            $menuid = getMenuById($con, $url);
            $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_att_aprvl_history` ORDER BY `id` DESC LIMIT 1");
            $final_req = mysqli_fetch_object($supplierdetails);
            $last_id = $final_req->id;
            $req_date = date('d-m-Y',strtotime($pdate));
            $empdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $sessionid . "'");
            $empdtls = mysqli_fetch_object($empdetails);
            $created_by = $empdtls->fullname; //Action Done by this person
            $notificationmsg = "Manual Attendance (".$type.") for ".$req_date." is Reject by " . $created_by;
            saveNotice($con, $last_id, "Manual Attendance", '', "hr/attendance/my_hr_attendance_aprvl.php?attnce_type=Reject", '', $notificationmsg, $emp_id, $sessionid, $date);
            // telegram notification
                    $penwith = statuswithother($con, 'hr_att_aprvl_history', 'manual_id', $id, '6', 'created_by');
                    $telegram_msg .= "Request Date: <b>".$req_date."</b>\r\n";
                    $telegram_msg .= "Request Time: <b>".$request_time."</b>\r\n";
                    $telegram_msg .= "Request Type: <b>".$type."</b> \r\n";
                    $telegram_msg .= "Raised By: <b>".$emp_name."</b> \r\n";
                    $telegram_msg .= "Raised Date & Time: <b>".$raise_dt."</b> \r\n";
                    $telegram_msg .= "Message: <b>".$reqaprvlmsg."</b> \r\n";
                    $telegram_msg .= "Status: <b>Reject</b> \r\n";
                    $telegram_msg .= "<b>".$penwith."</b> \r\n";
                    $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
                    sendTelegram($telegram_msg);
        }
    }
    if ($_POST['action'] == 'recheck') {

        $id = $_POST['id'];
        $type = $_POST['type'];
        $pdate = $_POST['pdate'];
        $emp_id = $_POST['emp_id'];
        $reqaprvlmsg = $_POST['reqaprvlmsg'];
        $stat_msg_by = $_SESSION['ERP_SESS_ID'];
        $stageno = $_POST['stageno'];
        $session_id = $_POST['sessid'];
        $created_on = date('Y-m-d H:i:s');
        $menuid = $_POST['menuid'];
        $device_id = $_POST['device_id'];

        $splyqr = mysqli_fetch_object(mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $emp_id . "'"));
        $emp_name = $splyqr->fullname; 

        if($type == 'IN'){
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='3',`in_stage` = '$stageno',`in_approve_by` = '$stat_msg_by' WHERE `id`='$id'");
            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'in', '3', '$stageno','Rechecked','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
        } else {
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='3',`out_stage` = '$stageno',`out_approve_by` = '$stat_msg_by' WHERE `id`='$id'");
            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$pdate', 'out', '3', '$stageno','Rechecked','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
        }
        if ($sql) {
            /*notification*/
            // echo "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'";exit;
            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
            $approval_stage = $approval_status = $request_time = $raise_dt = '';
            $final_req = mysqli_fetch_object($vendordetails);
            if($type == 'IN'){
                // echo '1';exit;
                $approval_stage = $final_req->in_stage;
                $approval_status = $final_req->in_app_status;
                $request_time = ($final_req->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_in_time)) : '00:00:00';
                $raise_dt = ($final_req->min_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->min_entry_time)) : '00:00:00';
            } else {

                $approval_stage = $final_req->in_stage;
                $approval_status = $final_req->out_app_status;
                $request_time = ($final_req->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_out_time)) : '00:00:00';
                $raise_dt = ($final_req->mout_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->mout_entry_time)) : '00:00:00';
                // echo $request_time .'---'.$raise_dt;exit;
            }
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $date = date('Y-m-d H:i:s');
            $url = 'hr/attendance/hr_attendance_aprvl.php';
            $menuid = getMenuById($con, $url);
            $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_att_aprvl_history` ORDER BY `id` DESC LIMIT 1");
            $final_req = mysqli_fetch_object($supplierdetails);
            $last_id = $final_req->id;
            $req_date = date('d-m-Y',strtotime($pdate));
            $empdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $sessionid . "'");
            $empdtls = mysqli_fetch_object($empdetails);
            $created_by = $empdtls->fullname; //Action Done by this person
            $notificationmsg = "Manual Attendance (".$type.") for ".$req_date." is Recheck by " . $created_by;
            saveNotice($con, $last_id, "Manual Attendance", '', "hr/attendance/my_hr_attendance_aprvl.php?attnce_type=Recheck", '', $notificationmsg, $emp_id, $sessionid, $date);
            // telegram notification
                    $penwith = statuswithother($con, 'hr_att_aprvl_history', 'manual_id', $id, '3', 'created_by');
                    $telegram_msg .= "Request Date: <b>".$req_date."</b>\r\n";
                    $telegram_msg .= "Request Time: <b>".$request_time."</b>\r\n";
                    $telegram_msg .= "Request Type: <b>".$type."</b> \r\n";
                    $telegram_msg .= "Raised By: <b>".$emp_name."</b> \r\n";
                    $telegram_msg .= "Raised Date & Time: <b>".$raise_dt."</b> \r\n";
                    $telegram_msg .= "Message: <b>".$reqaprvlmsg."</b> \r\n";
                    $telegram_msg .= "Status: <b>Recheck</b> \r\n";
                    $telegram_msg .= "<b>".$penwith."</b> \r\n";
                    $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
                    sendTelegram($telegram_msg);
        }
    }
?>