<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once('function.php');

$ip_address = $_SERVER['REMOTE_ADDR'];
// Telegram Notification
function sendTelegram($telegram_msg)
{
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
        if ($type == 'IN') {
            $refid = $emp_id.'-'.$pdate.'-in';
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='1',`in_stage` = '11' WHERE `id`='$id'");

            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'in', '1', '11','$stage_remarks','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
            $mainfnlstat = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status` ='2',`in_app_status` ='3',`m_in_time`='$final_req->m_in_time',`min_entry_time`='$final_req->min_entry_time' WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$pdate'");

            if($mainfnlstat){
                //--------------Duraction, LateCome, EarlyLeave---Start

                // late by code start
                $chkdtls = mysqli_query($con, "SELECT x.* FROM `hr_attendance_mstr` x, `hr_employee_service_register` y,`mstr_emp` z WHERE x.`srvc_reg_id`=y.id AND x.`mstr_emp_id`=z.id AND x.`mstr_emp_id`='$emp_id' AND x.`pdate`='$pdate'");
                $chkdtlsrs = mysqli_fetch_object($chkdtls);
                $attdls = mysqli_query($con, "SELECT `m_in_time`,`m_out_time` FROM `hr_attendance_manual_mstr` WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$pdate'");
                $attdlsrs = mysqli_fetch_object($attdls);

                if ($chkdtlsrs->od_in_time != "0000-00-00 00:00:00" && $chkdtlsrs->m_in_time != "00:00:00") {
                    $intm = min(
                        date("H:i:s", strtotime($chkdtlsrs->od_in_time)),
                        $chkdtlsrs->m_in_time
                    );
                    $ointime = date("H:i:s", $intm);
                } elseif ($chkdtlsrs->od_in_time != "0000-00-00 00:00:00") {
                    $ointime = date("H:i:s", strtotime($chkdtlsrs->od_in_time));
                } elseif ($chkdtlsrs->m_in_time != "00:00:00") {
                    $ointime = $chkdtlsrs->m_in_time;
                }

                $ftchmintm = mysqli_query($con, "SELECT y.`in_time` FROM `hr_timing` y WHERE y.`dated` < '$pdate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1");
                $ftchmintmrs = mysqli_fetch_object($ftchmintm);
                $ofcintime = date("H:i:s", strtotime($ftchmintmrs->in_time));
                if ($ointime > $ofcintime) {
                    $ointime1 = new DateTime($ofcintime);
                    $manual_in1 = new DateTime($ointime);
                    $differencelate = $ointime1->diff($manual_in1);
                    $lateby = $differencelate->format("%H:%I:%S");
                } else {
                    $lateby = "00:00:00";
                }
                // late by code end

                // early leave code start
                //Getting office out time.......
                $fetchoouttm = mysqli_query($con,"SELECT y.`out_time` FROM `hr_timing` y WHERE y.`dated` < '$pdate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1");
                $fetchoouttmrs = mysqli_fetch_object($fetchoouttm);

                //Getting office out time from od master...

                $ftchodoutm = mysqli_query($con,"SELECT `out_time` FROM `hr_od` WHERE `office`='$chkdtlsrs->loc_id' AND `dated`='$pdate' ORDER BY `dated` DESC LIMIT 1");
                $ftchodoutrw = mysqli_num_rows($ftchodoutm);
                $ftchodoutrs = mysqli_fetch_object($ftchodoutm);

                //Getting in time...
                $intm = $outtm = '';
                if ($chkdtlsrs->od_in_time != "0000-00-00 00:00:00" && $chkdtlsrs->m_in_time != "00:00:00") {
                    $intm = min(
                        date("H:i:s", strtotime($chkdtlsrs->od_in_time)),
                        $chkdtlsrs->m_in_time
                    );
                } elseif ($chkdtlsrs->od_in_time != "0000-00-00 00:00:00") {
                    $intm = date("H:i:s", strtotime($chkdtlsrs->od_in_time));
                } elseif ($chkdtlsrs->m_in_time != "00:00:00") {
                    $intm = $chkdtlsrs->m_in_time;
                }

                //Getting office out time.....
                if ($ftchodoutrw > 0) {
                    $oouttm = date("H:i:s", strtotime($ftchodoutrs->out_time));
                } else {
                    $oouttm = date("H:i:s", strtotime($fetchoouttmrs->out_time));
                }

                $ofcout = date("H:i:s", strtotime($oouttm));

                //Getting out time.........
                
                if ($chkdtlsrs->od_out_time != "0000-00-00 00:00:00" && $chkdtlsrs->m_out_time != "0000-00-00 00:00:00" && $chkdtlsrs->p_out_time != "00:00:00.000000" && $chkdtlsrs->p_out_time != "00:00:00") {

                    // Manual time is present, take maximum from od_out_time and m_out_time
                    $outtm = max(
                        date("H:i:s", strtotime($chkdtlsrs->od_out_time)),
                        date("H:i:s", strtotime($chkdtlsrs->m_out_time))
                    );
                } elseif ($chkdtlsrs->od_out_time != "0000-00-00 00:00:00" && $chkdtlsrs->p_out_time != "00:00:00.000000" && $chkdtlsrs->p_out_time != "00:00:00") {

                    // Manual time is not present, take maximum from od_out_time and p_out_time
                    $outtm = max(
                        date("H:i:s", strtotime($chkdtlsrs->od_out_time)),
                        $chkdtlsrs->p_out_time
                    );
                } elseif ($chkdtlsrs->od_out_time != "0000-00-00 00:00:00" && $chkdtlsrs->m_out_time != "00:00:00.000000" && $chkdtlsrs->m_out_time != "00:00:00") {
                    // Manual time is present, take maximum from od_out_time and m_out_time
                    $outtm = max(
                        date("H:i:s", strtotime($chkdtlsrs->od_out_time)),
                        $chkdtlsrs->m_out_time
                    );
                } elseif ($chkdtlsrs->od_out_time != "0000-00-00 00:00:00") {

                    // Only od_out_time is present
                    $outtm = date("H:i:s", strtotime($chkdtlsrs->od_out_time));
                } elseif ($chkdtlsrs->m_out_time != "0000-00-00 00:00:00") {

                    // Only m_out_time (manual) is present
                    $outtm = date("H:i:s", strtotime($chkdtlsrs->m_out_time));
                } elseif ($chkdtlsrs->p_out_time != "00:00:00.000000" && $chkdtlsrs->p_out_time != "00:00:00") {
                    // Only p_out_time is present
                    $outtm = $chkdtlsrs->p_out_time;
                } else {
                    $outtm = "00:00:00";
                }                

                if ($outtm < $ofcout) {
                    $ofouttime = new DateTime($ofcout);
                    $manual_outa = new DateTime($outtm);
                    $differencea = $manual_outa->diff($ofouttime);
                    $earlyby = $differencea->format("%H:%I:%S");
                } else {
                    $earlyby = "00:00:00";
                }
                //Work duration for the day.
                if ($outtm == '00:00:00' || $outtm == '0000-00-00 00:00:00' || $outtm == '') {
                    $durationdr = "00 Hrs 00 Min";
                } elseif ($intm == '00:00:00' || $intm == '') {
                    $durationdr = "00 Hrs 00 Min";
                } else {
                    // If both times are valid, calculate the duration
                    $outtmdr = new DateTime($outtm);
                    $intmdr = new DateTime($intm);
                    $durationa = $intmdr->diff($outtmdr);
                    $durationdr = $durationa->format("%h") . " Hrs " . $durationa->format("%i") . " Min";
                }
                $mainfnlstat2 = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `latecome`='$lateby', `duration`='$durationdr' WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$pdate'");
                
                //--------------Duraction, LateCome, EarlyLeave---End    
            }
            
        } else {
            $refid = $emp_id.'-'.$pdate.'-out';
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='1',`out_stage` = '11' WHERE `id`='$id'");

            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'out', '1', '11','$stage_remarks','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");

            $mainfnlstat = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `out_status` ='2',`out_app_status` ='3',`m_out_time`='$final_req->m_out_time', `mout_entry_time`='$final_req->mout_entry_time' WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$pdate'");

            if($mainfnlstat){
                //--------------Duraction, LateCome, EarlyLeave---Start
                $chkdtls = mysqli_query($con, "SELECT x.* FROM `hr_attendance_mstr` x, `hr_employee_service_register` y,`mstr_emp` z WHERE x.`srvc_reg_id`=y.id AND x.`mstr_emp_id`=z.id AND x.`mstr_emp_id`='$emp_id' AND x.`pdate`='$pdate'");
                $chkdtlsrs = mysqli_fetch_object($chkdtls);
                // early leave code start
                //Getting office out time.......
                $fetchoouttm = mysqli_query($con,"SELECT y.`out_time` FROM `hr_timing` y WHERE y.`dated` < '$pdate' AND y.`office`='$chkdtlsrs->loc_id' ORDER BY y.dated DESC LIMIT 1");
                $fetchoouttmrs = mysqli_fetch_object($fetchoouttm);

                //Getting office out time from od master...

                $ftchodoutm = mysqli_query($con,"SELECT `out_time` FROM `hr_od` WHERE `office`='$chkdtlsrs->loc_id' AND `dated`='$pdate' ORDER BY `dated` DESC LIMIT 1");
                $ftchodoutrw = mysqli_num_rows($ftchodoutm);
                $ftchodoutrs = mysqli_fetch_object($ftchodoutm);

                //Getting in time...
                $intm = $outtm = '';
                if ($chkdtlsrs->od_in_time != "0000-00-00 00:00:00" && $chkdtlsrs->m_in_time != "00:00:00" && $chkdtlsrs->p_in_time != "00:00:00.000000" && $chkdtlsrs->p_in_time != "00:00:00") {
                    // Manual time is present, take minimum from od_in_time and m_in_time
                    $intm = min(
                        date("H:i:s", strtotime($chkdtlsrs->od_in_time)),
                        $chkdtlsrs->m_in_time
                    );
                } elseif ($chkdtlsrs->od_in_time != "0000-00-00 00:00:00" && $chkdtlsrs->p_in_time != "00:00:00.000000" && $chkdtlsrs->p_in_time != "00:00:00") {
                    // Manual time is not present, take minimum from od_in_time and p_in_time
                    $intm = min(
                        date("H:i:s", strtotime($chkdtlsrs->od_in_time)),
                        $chkdtlsrs->p_in_time
                    );
                } elseif ($chkdtlsrs->od_in_time != "0000-00-00 00:00:00" && $chkdtlsrs->m_in_time != "00:00:00.000000" && $chkdtlsrs->m_in_time != "00:00:00") {
                    // Manual time is present, take minimum from od_in_time and m_in_time
                    $intm = min(
                        date("H:i:s", strtotime($chkdtlsrs->od_in_time)),
                        $chkdtlsrs->m_in_time
                    );
                } elseif ($chkdtlsrs->od_in_time != "0000-00-00 00:00:00") {
                    // Only od_in_time is present
                    $intm = date("H:i:s", strtotime($chkdtlsrs->od_in_time));
                } elseif ($chkdtlsrs->m_in_time != "00:00:00") {
                    // Only m_in_time (manual) is present
                    $intm = $chkdtlsrs->m_in_time;
                } elseif ($chkdtlsrs->p_in_time != "00:00:00.000000" && $chkdtlsrs->p_in_time != "00:00:00") {
                    // Only p_in_time is present
                    $intm = $chkdtlsrs->p_in_time;
                }else {
                    $intm = "00:00:00";
                }
                

                //Getting office out time.....
                if ($ftchodoutrw > 0) {
                    $oouttm = date("H:i:s", strtotime($ftchodoutrs->out_time));
                } else {
                    $oouttm = date("H:i:s", strtotime($fetchoouttmrs->out_time));
                }

                $ofcout = date("H:i:s", strtotime($oouttm));

                //Getting out time.........
                if ($chkdtlsrs->od_out_time != "0000-00-00 00:00:00" && $chkdtlsrs->m_out_time != "0000-00-00 00:00:00") {
                    $outtm = max(
                        date("H:i:s", strtotime($chkdtlsrs->od_out_time)),
                        date("H:i:s", strtotime($chkdtlsrs->m_out_time))
                    );
                } elseif ($chkdtlsrs->od_out_time != "0000-00-00 00:00:00") {
                    $outtm = date("H:i:s", strtotime($chkdtlsrs->od_out_time));
                } elseif ($chkdtlsrs->m_out_time != "0000-00-00 00:00:00") {
                    $outtm = date("H:i:s", strtotime($chkdtlsrs->m_out_time));
                }

                if ($outtm < $ofcout) {
                    $ofouttime = new DateTime($ofcout);
                    $manual_outa = new DateTime($outtm);
                    $differencea = $manual_outa->diff($ofouttime);
                    $earlyby = $differencea->format("%H:%I:%S");
                } else {
                    $earlyby = "00:00:00";
                }
                
                //Work duration for the day.
                if ($outtm == '00:00:00' || $outtm == '0000-00-00 00:00:00' || $outtm == '') {
                    $durationdr = "00 Hrs 00 Min";
                } elseif ($intm == '00:00:00' || $intm == '') {
                    $durationdr = "00 Hrs 00 Min";
                } else {
                    // If both times are valid, calculate the duration
                    $outtmdr = new DateTime($outtm);
                    $intmdr = new DateTime($intm);
                    $durationa = $intmdr->diff($outtmdr);
                    $durationdr = $durationa->format("%h") . " Hrs " . $durationa->format("%i") . " Min";
                }
                //--------------Duraction, LateCome, EarlyLeave---End
                $mainfnlstat2 = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `earlyleave`='$earlyby', `duration`='$durationdr' WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$pdate'");
            }
        }
    } else {
        if ($type == 'IN') {
            $refid = $emp_id.'-'.$pdate.'-in';
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='2',`in_stage` = '$newstage' WHERE `id`='$id'");
            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'in', '2', '$newstage','$stage_remarks','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
        } else {
            $refid = $emp_id.'-'.$pdate.'-out';
            $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='2',`out_stage` = '$newstage' WHERE `id`='$id'");
            $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'out', '2', '$newstage','$stage_remarks','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
        }
    }

    //workflow notification.......
    if ($sql) {

        $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
        $approval_stage = $approval_status = $request_time = $raise_dt = '';
        $final_req = mysqli_fetch_object($vendordetails);
        $empdetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
        $emp_final_req = mysqli_fetch_object($empdetails);
        if ($type == 'IN') {
            $approval_stage = $final_req->in_stage;
            $approval_status = $final_req->in_app_status;
            $request_time = ($final_req->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_in_time)) : '00:00:00';
            $raise_dt = ($final_req->min_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->min_entry_time)) : '00:00:00';
            $stageno = $emp_final_req->in_stage;
        } else {
            $approval_stage = $final_req->out_stage;
            $approval_status = $final_req->out_app_status;
            $request_time = ($final_req->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->m_out_time)) : '00:00:00';
            $raise_dt = ($final_req->mout_entry_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($final_req->mout_entry_time)) : '00:00:00';
            $stageno = $emp_final_req->out_stage;

        }
        if ($approval_status == 1) {
            $req_date = date('d-m-Y', strtotime($pdate));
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
            $notificationmsg = "Manual Attendance (" . $type . ") for " . $req_date . " is Finally Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            saveNotice($con, $last_id, "Manual Attendance", '', "hr/attendance/my_hr_attendance_aprvl.php?attnce_type=approve", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
            // telegram notification
            $ref_id = '"'.$refid.'"';
            $penwith = statuswithother($con, 'hr_att_aprvl_history', 'refid', $ref_id, '1', 'created_by');
            $telegram_msg .= "Request Date: <b>" . $req_date . "</b>\r\n";
            $telegram_msg .= "Request Time: <b>" . $request_time . "</b>\r\n";
            $telegram_msg .= "Request Type: <b>" . $type . "</b> \r\n";
            $telegram_msg .= "Raised By: <b>" . $emp_name . "</b> \r\n";
            $telegram_msg .= "Raised Date & Time: <b>" . $raise_dt . "</b> \r\n";
            $telegram_msg .= "Message: <b>" . $reqaprvlmsg . "</b> \r\n";
            $telegram_msg .= "Status: <b>Approved</b> \r\n";
            $telegram_msg .= "<b>" . $penwith . "</b> \r\n";
            $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
            sendTelegram($telegram_msg);
        } elseif ($approval_status == 2) {
            $req_date = date('d-m-Y', strtotime($pdate));
            $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
            $final_req = mysqli_fetch_object($vendordetails);
            $last_ins_id = $final_req->id;
            $created_on = date('Y-m-d H:i:s');
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'hr/attendance/hr_attendance_aprvl.php';
            $menuid = getMenuById($con, $url);
            $apprvrqry = mysqli_fetch_object(mysqli_query($con, "SELECT `mstr_emp_id` FROM `hr_attendance_manual_mstr` WHERE `id` = '$last_ins_id'"));

            $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$sessionid'");
                    $fetch = mysqli_fetch_object($qry);
                    $created_by = $fetch->fullname;
                    $deptid = getdeptid($con, $emp_id);
                    $prj_id=$subprj_id=$requestamt='';

                    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
                    $getapproval = mysqli_fetch_object($approval_sqry);
                    $parent_id = $getapproval->id;
                    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
                    $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                  
                    if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {

                    $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$emp_id' AND y.`auth_dept`='$deptid'");
                        $emplid = [];
                        while ($row = mysqli_fetch_object($splrsql)) {
                            $emplid[] = $row->auth_emp_id;
                        }
            
                        if (in_array(1, $emplid)) {
                            array_push($emplid, 42);
                        }
                        $reciever = implode(",", $emplid);
                    } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {

                       $reciever=getapprover($con,$menuid,$approval_stage,$approval_status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
                    } else {
                       $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

                        $dtlsparentid = $getapprovaldtls->id;
                        $employeeid = [];
                        if($getapprovaldtls->emp_type == 'IN'){
        
                            $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
            
                            $emplid = array();
            
                            while ($row = mysqli_fetch_object($approval_empdtls)) {
                                $emplid[] = $row->emp_id;
                            }
                            $employeeid[] = implode(",", $emplid);
        
                        }else{
                            $employeeid[]=getapprover($con,$menuid,$approval_stage,$approval_status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);

                        }

                        if($getapprovaldtls->emp_type == 'RA' ){

                            if (in_array(1, $employeeid)){

                                array_push($employeeid, 42);
                            }
                            $reciever = implode(",", $employeeid);
                            
                        } else {
                            // $reciever=getapprover($con,$menuid,$approval_stage,$approval_status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
                            $reciever = implode(",", $employeeid);

                        }
                    }
            $notificationmsg = "Manual Attendance (" . $type . ") for " . $req_date . " of " . $emp_name . " is Approved by :  " . $created_by . " and is pending for Next stage approval from your side";
            //notification msg
            saveNotice($con, $last_ins_id, "Manual Attendance", '', "hr/attendance/hr_attendance_aprvl.php", '', $notificationmsg, $reciever, $sessionid, $created_on);

            // telegram notification
            $penwith = getApprovalManualData($con, $approval_status, $menuid, $approval_stage, $emp_id, $deptid, $refid);

            $telegram_msg .= "Request Date: <b>" . $req_date . "</b>\r\n";
            $telegram_msg .= "Request Time: <b>" . $request_time . "</b>\r\n";
            $telegram_msg .= "Request Type: <b>" . $type . "</b> \r\n";
            $telegram_msg .= "Raised By: <b>" . $emp_name . "</b> \r\n";
            $telegram_msg .= "Raised Date & Time: <b>" . $raise_dt . "</b> \r\n";
            $telegram_msg .= "Message: <b>" . $reqaprvlmsg . "</b> \r\n";
            $telegram_msg .= "Status: <b>Pending</b> \r\n";
            $telegram_msg .= "<b>" . $penwith . "</b> \r\n";
            $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
            sendTelegram($telegram_msg);
        }

        $lstmnthdt = (new DateTime('first day of last month'))->format('Y-m-d');
        $appr_query = mysqli_query($con, "SELECT m.*, z.dept_name, y.fullname, k.reporting_person, p.organisation FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.pdate >= '$lstmnthdt' AND m.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-','01')) as date FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id = b.hamd_req_id AND a.mstr_id = '$emp_id' AND b.m_actn='1' ORDER BY date DESC LIMIT 1),'2023-01-01') AS date) AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND (((m.in_status='2' AND (m.in_app_status='0' OR m.in_app_status='2')) AND ((m.out_status ='1' OR m.out_status = '2' OR m.out_status='0') AND (m.out_app_status = '8' OR m.out_app_status = '0' OR m.out_app_status = '1')) ) OR (((m.in_status ='1' OR m.in_status = '2' OR m.in_status='0') AND (m.in_app_status = '8' OR m.in_app_status = '0' OR m.in_app_status = '1')) AND (m.out_status='2' AND (m.out_app_status='0' OR m.out_app_status='2'))))");
        
        $pnd_cnt  = mysqli_num_rows($appr_query);
        $app_id = $app_type = '';
        $i = 1;
        if ($pnd_cnt < 1) {
            $app_id = '0';
            $app_type = $type;
            echo $app_id . '*' . $app_type;
        } else {
            while ($fetch = mysqli_fetch_object($appr_query)) {
                $man_type = '';
                if ($fetch->in_status == '2' && ($fetch->out_status == '2')) {
                    if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')) {
                      $man_type = 'OUT';
                      $stat = $fetch->out_app_status;
                      $stage_no = $fetch->out_stage;
                    } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')) {
                      $man_type = 'IN';
                      $stat = $fetch->in_app_status;
                      $stage_no = $fetch->in_stage;
                    }
                } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
                $man_type = 'IN';
                $stat = $fetch->in_app_status;
                $stage_no = $fetch->in_stage;
                } elseif ($fetch->out_status == '2' && ($fetch->out_app_status != '')) {
                $man_type = 'OUT';
                $stat = $fetch->out_app_status;
                $stage_no = $fetch->out_stage;
                }
                $url = "hr/attendance/hr_attendance_aprvl.php";
                $menuid = getMenuById($con, $url);
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount = '';
                $approver_values = [];

                $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
                $getapproval = mysqli_fetch_object($approval_sqry);
                $parent_id = $getapproval->id;
                $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                $empdtls = [];

                if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
                    $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$empid' AND y.`auth_dept`='$deptid'");
                    $emplid = [];
                    foreach($splrsql as $value) {
                        $emplid[] = $value['auth_emp_id'];
                    }
        
                    if (in_array(1, $emplid)) {
                        array_push($emplid, 42);
                    }
                    $employeeid = implode(",", $emplid);
                    $approver_values = explode(',', $employeeid);

                } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                    $approver_array[] = $employeeid;
                    $approver_values = explode(',', $approver_array[0]);

                } else {
                    $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                    $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                    $dtlsparentid = $getapprovaldtls->id;
                    $employeeid = [];
                    if($getapprovaldtls->emp_type == 'IN'){
    
                        $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
        
                        $emplid = array();
        
                        while ($row = mysqli_fetch_object($approval_empdtls)) {
                            $emplid[] = $row->emp_id;
                        }
                     $employeeid[] = implode(",", $emplid);
    
                    }else{
                        $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$empid);    
                
                    }
                    if($getapprovaldtls->emp_type == 'RA' ){
                        if (in_array(1, $employeeid)) {
                            array_push($employeeid, 42);
                        }
                        $employees = implode(",", $employeeid);
                        $approver_values = explode(',', $employees);
                    }else{
                        // $approver_values=getapprover($con,$menuid,$approval_stage,$approval_status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
                        $employees = implode(",", $employeeid);
                        $approver_values = explode(',', $employees);
                    }
                }

                $app_id = $fetch->id;
                $app_type = $man_type;
                if (in_array($stat_msg_by, $approver_values)) {
                    $app_id = $fetch->id;
                    $app_type = $man_type;
                    echo $app_id . '*' . $app_type;
                    break;
                }
                if ($i == $pnd_cnt){
                    $app_id = '0';
                    $app_type = $man_type;
                    echo $app_id . '*' . $app_type;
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

    if ($type == 'IN') {
        $refid = $emp_id.'-'.$pdate.'-in';
        $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='4',`in_stage` = '$stageno',`in_approve_by` = '$stat_msg_by' WHERE `id`='$id'");
        $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'in', '4', '$stageno','Hold','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
    } else {
        $refid = $emp_id.'-'.$pdate.'-out';
        $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='4',`out_stage` = '$stageno',`out_approve_by` = '$stat_msg_by' WHERE `id`='$id'");
        $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'out', '4', '$stageno','Hold','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
    }
    if ($sql) {
        /*notification*/
        $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
        $approval_stage = $approval_status = $request_time = $raise_dt = '';
        $final_req = mysqli_fetch_object($vendordetails);
        if ($type == 'IN') {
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
        $req_date = date('d-m-Y', strtotime($pdate));
        $created_by = $empdtls->fullname; //Action Done by this person
        $notificationmsg = "Manual Attendance (" . $type . ") for " . $req_date . " is Hold by " . $created_by;
        saveNotice($con, $last_id, "Manual Attendance", '', "hr/attendance/my_hr_attendance_aprvl.php?attnce_type=Hold", '', $notificationmsg, $emp_id, $sessionid, $date);
        // telegram notification
        $ref_id = '"'.$refid.'"';
        $penwith = statuswithother($con, 'hr_att_aprvl_history', 'refid', $ref_id, '4', 'created_by');
        $telegram_msg .= "Request Date: <b>" . $req_date . "</b>\r\n";
        $telegram_msg .= "Request Time: <b>" . $request_time . "</b>\r\n";
        $telegram_msg .= "Request Type: <b>" . $type . "</b> \r\n";
        $telegram_msg .= "Raised By: <b>" . $emp_name . "</b> \r\n";
        $telegram_msg .= "Raised Date & Time: <b>" . $raise_dt . "</b> \r\n";
        $telegram_msg .= "Message: <b>" . $reqaprvlmsg . "</b> \r\n";
        $telegram_msg .= "Status: <b>Hold</b> \r\n";
        $telegram_msg .= "<b>" . $penwith . "</b> \r\n";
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

    if ($type == 'IN') {
        $refid = $emp_id.'-'.$pdate.'-in';
        $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='6',`in_stage` = '$stageno' WHERE `id`='$id'");
        $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'in', '6', '$stageno','Rejected','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
    } else {
        $refid = $emp_id.'-'.$pdate.'-out';
        $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='6',`out_stage` = '$stageno' WHERE `id`='$id'");
        $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'out', '6', '$stageno','Rejected','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
    }
    if ($sql) {
        /*notification*/
        $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
        $approval_stage = $approval_status = $request_time = $raise_dt = '';
        $final_req = mysqli_fetch_object($vendordetails);
        if ($type == 'IN') {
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
        $req_date = date('d-m-Y', strtotime($pdate));
        $empdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $sessionid . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $created_by = $empdtls->fullname; //Action Done by this person
        $notificationmsg = "Manual Attendance (" . $type . ") for " . $req_date . " is Reject by " . $created_by;
        saveNotice($con, $last_id, "Manual Attendance", '', "hr/attendance/my_hr_attendance_aprvl.php?attnce_type=Reject", '', $notificationmsg, $emp_id, $sessionid, $date);
        // telegram notification
        $ref_id = '"'.$refid.'"';
        $penwith = statuswithother($con, 'hr_att_aprvl_history', 'refid', $ref_id, '6', 'created_by');
        $telegram_msg .= "Request Date: <b>" . $req_date . "</b>\r\n";
        $telegram_msg .= "Request Time: <b>" . $request_time . "</b>\r\n";
        $telegram_msg .= "Request Type: <b>" . $type . "</b> \r\n";
        $telegram_msg .= "Raised By: <b>" . $emp_name . "</b> \r\n";
        $telegram_msg .= "Raised Date & Time: <b>" . $raise_dt . "</b> \r\n";
        $telegram_msg .= "Message: <b>" . $reqaprvlmsg . "</b> \r\n";
        $telegram_msg .= "Status: <b>Reject</b> \r\n";
        $telegram_msg .= "<b>" . $penwith . "</b> \r\n";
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

    if ($type == 'IN') {
        $refid = $emp_id.'-'.$pdate.'-in';
        $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `in_app_status` ='3',`in_stage` = '$stageno',`in_approve_by` = '$stat_msg_by' WHERE `id`='$id'");
        $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'in', '3', '$stageno','Rechecked','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
    } else {
        $refid = $emp_id.'-'.$pdate.'-out';
        $fnlstat = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `out_app_status` ='3',`out_stage` = '$stageno',`out_approve_by` = '$stat_msg_by' WHERE `id`='$id'");
        $sql = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`,`typ`,`aprvl_status`,`aprvl_stage`,`remark`,`message`,`ip_address`,`device_id`,`created_by`,`created_on`,`status`) VALUES ('$emp_id', '$id', '$refid', '$pdate', 'out', '3', '$stageno','Rechecked','$reqaprvlmsg','$ip_address', '$device_id','$stat_msg_by','$created_on','1')");
    }
    if ($sql) {
        $vendordetails = mysqli_query($con, "SELECT * FROM `hr_attendance_manual_mstr` WHERE `id` = '" . $id . "'");
        $approval_stage = $approval_status = $request_time = $raise_dt = '';
        $final_req = mysqli_fetch_object($vendordetails);
        if ($type == 'IN') {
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
        $req_date = date('d-m-Y', strtotime($pdate));
        $empdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $sessionid . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $created_by = $empdtls->fullname; //Action Done by this person
        $notificationmsg = "Manual Attendance (" . $type . ") for " . $req_date . " is Recheck by " . $created_by;
        saveNotice($con, $last_id, "Manual Attendance", '', "hr/attendance/my_hr_attendance_aprvl.php?attnce_type=Recheck", '', $notificationmsg, $emp_id, $sessionid, $date);
        // telegram notification
        $ref_id = '"'.$refid.'"';
        $penwith = statuswithother($con, 'hr_att_aprvl_history', 'refid', $ref_id, '3', 'created_by');
        $telegram_msg .= "Request Date: <b>" . $req_date . "</b>\r\n";
        $telegram_msg .= "Request Time: <b>" . $request_time . "</b>\r\n";
        $telegram_msg .= "Request Type: <b>" . $type . "</b> \r\n";
        $telegram_msg .= "Raised By: <b>" . $emp_name . "</b> \r\n";
        $telegram_msg .= "Raised Date & Time: <b>" . $raise_dt . "</b> \r\n";
        $telegram_msg .= "Message: <b>" . $reqaprvlmsg . "</b> \r\n";
        $telegram_msg .= "Status: <b>Recheck</b> \r\n";
        $telegram_msg .= "<b>" . $penwith . "</b> \r\n";
        $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
        sendTelegram($telegram_msg);
    }
}
