<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once('function.php');

header('Content-Type: application/json');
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
$ip_address = $_SERVER['REMOTE_ADDR'];

// For device ID
ob_start();
system('ipconfig /all');
$mycomsys = ob_get_contents();
ob_clean();
$find_mac = "Physical";
$pmac = strpos($mycomsys, $find_mac);
$macaddress = substr($mycomsys, ($pmac + 36), 17);

$response = [];

if (isset($_POST['type'])) {
    $type = $_POST['type'];
    $emp_id = $_SESSION['ERP_SESS_ID'];
    $emp_qry = mysqli_query($con, "SELECT b.id AS mstr_id,b.fullname,a.id AS srvc_id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE b.status='1' AND b.id = '$emp_id'");
    $emp_data = mysqli_fetch_object($emp_qry);

    $splyqr = mysqli_fetch_object(mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='" . $emp_id . "'"));
    $emp_name = $splyqr->fullname;

    if ($type == 'in') {
        date_default_timezone_set('Asia/Kolkata');
        $ctime = date('Y-m-d H:i:s');
        $manual_in = $_POST['time'];
        $manual_inmsg = $_POST['msg'];
        $date = DateTime::createFromFormat('d/m/Y H:i:s A', $manual_in);
        $cdate = $date->format('Y-m-d');
        $intime = $date->format('H:i:s');

        $chkin = mysqli_query($con, "SELECT `in_status`, `in_app_status` FROM hr_attendance_mstr WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$cdate'");
        $chkinrs = mysqli_fetch_object($chkin);
        if ($chkinrs->in_status == '0' || $chkinrs->in_status == '1') {
            $manual_in_data = $manual_id = '';
            $chkmanin = mysqli_query($con, "SELECT * FROM hr_attendance_manual_mstr WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$cdate'");
            $refid = $emp_data->mstr_id.'-'.$cdate.'-in';

            if(mysqli_num_rows($chkmanin) > 0 || ($chkmanin->in_status == '2' && $chkmanin->in_app_status == '6')){
                $manual_in_data = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `m_in_time`='$intime', `min_entry_time`='$ctime', `in_status`='2',`in_app_status`='0', `in_stage`='0', `refin`='$refid' WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$cdate'");
                $man_data = mysqli_fetch_object($chkmanin);
                $manual_id = $man_data->id;
            } else {
                $manual_in_data = mysqli_query($con, "INSERT INTO `hr_attendance_manual_mstr` (`mstr_emp_id`, `srvc_reg_id`, `pdate`, `m_in_time`, `min_entry_time`, `in_status`, `in_app_status`, `in_stage`,`refin`, `in_approve_by`, `status`, `created_on`, `created_by`) VALUES ('$emp_data->mstr_id', '$emp_data->srvc_id', '$cdate', '$intime', '$ctime', '2', '0', '0', '$refid', '0', '1','$ctime','$emp_id')");
                $manual_id = mysqli_insert_id($con);
            }
            if ($manual_in_data) {

                $msg = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`, `typ`, `aprvl_status`, `aprvl_stage`, `remark`, `message`, `ip_address`, `device_id`, `created_by`, `created_on`, `status`) VALUES ('$emp_id', '$manual_id', '$refid', '$cdate', 'in', '0', '0', 'Request Raised', '$manual_inmsg', '$ip_address', '$macaddress', '$emp_id', '$ctime', '1')");

                if ($msg) {
                    $req_date = date('d-m-Y',strtotime($cdate));
                    $created_on = date('Y-m-d H:i:s');
                    $url = 'hr/attendance/hr_attendance_aprvl.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = $status = 0;
                    $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$emp_id'");
                    $fetch = mysqli_fetch_object($qry);
                    $created_by = $fetch->fullname;
                    $deptid = getdeptid($con, $emp_id);
                    $prj_id=$subprj_id=$requestamt='';

                    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
                    $getapproval = mysqli_fetch_object($approval_sqry);
                    $parent_id = $getapproval->id;
                    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);

                    if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {

                        $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$emp_id' AND y.`auth_dept`='$deptid'");
                        $emplid = [];
                        foreach($splrsql as $value) {
                            $emplid[] = $value['auth_emp_id'];
                        }
            
                        if (in_array(1, $emplid)) {
                           array_push($emplid, 42);
                        }
                        $reciever = implode(",", $emplid);
                        
                    } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                           $reciever=getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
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
                                $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$emp_id);    
                           }
                           if($getapprovaldtls->emp_type == 'RA' ){
         
                              if (in_array(1, $employeeid)) {
                                 array_push($employeeid, 42);
                              }
                              $reciever = implode(",", $employeeid);
                              
                           } else {
                                // $reciever=getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
                                $reciever = implode(",", $employeeid);
                           }
                    }

                    $notificationmsg = "Manual Attendance (IN) for ".$req_date." is Created by: ".$created_by." and pending for Approval on your side.";
                    saveNotice($con, $emp_id, "Manual Attendance", '', "hr/attendance/hr_attendance_aprvl.php", '', $notificationmsg, $reciever, $emp_id, $created_on);

                    // telegram notification
                    $raise_dt = date('d-m-Y H:i:s');
                    $penwith = getApprovalManualData($con, $status, $menuid, $stage_no, $emp_id, $deptid, $refid);

                    $telegram_msg .= "Request Date: <b>".$req_date."</b>\r\n";
                    $telegram_msg .= "Request Time: <b>".$intime."</b>\r\n";
                    $telegram_msg .= "Request Type: <b>IN</b> \r\n";
                    $telegram_msg .= "Raised By: <b>".$emp_name."</b> \r\n";
                    $telegram_msg .= "Raised Date & Time: <b>".$raise_dt."</b> \r\n";
                    $telegram_msg .= "Message: <b>".$manual_inmsg."</b> \r\n";
                    $telegram_msg .= "Status: <b>Pending</b> \r\n";
                    $telegram_msg .= "<b>".$penwith."</b> \r\n";
                    $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
                    sendTelegram($telegram_msg);
                    $response['success'] = 'Request submitted successfully.';
                } else {
                    $response['error'] = 'Failed to record the approval history.';
                }
            } else {
                $response['error'] = 'Failed to update attendance record.';
            }
        } else {
            $response['error'] = 'Please check your attendance data before submitting.';
        }
    } else {
        date_default_timezone_set('Asia/Kolkata');
        $cdtime = date('Y-m-d H:i:s');
        $manual_out = $_POST['time'];
        $manual_outmsg = $_POST['msg'];
        $upd_date = DateTime::createFromFormat('d/m/Y H:i:s A', $manual_out);
        $cdate = $upd_date->format('Y-m-d');
        $outtime = $upd_date->format('Y-m-d H:i:s');
        $out_time = $upd_date->format('H:i:s');

        $chkout = mysqli_query($con, "SELECT `p_in_time`,`m_in_time`,`out_status`, `out_app_status` FROM hr_attendance_mstr WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$cdate'");
        $chkoutrs = mysqli_fetch_object($chkout);

        $chkmanout = mysqli_query($con, "SELECT `m_in_time`,`out_status`, `out_app_status` FROM hr_attendance_manual_mstr WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$cdate'");
        $chkmanoutrs = mysqli_fetch_object($chkmanout);
        if($chkoutrs->p_in_time != '00:00:00'){
            $intime = $chkmanoutrs->p_in_time;
        }else if($chkmanoutrs->m_in_time != '00:00:00'){
            $intime = $chkmanoutrs->m_in_time;
        }
        else{ $intime=''; }
        if (($chkoutrs->out_status == '0' || $chkoutrs->out_status == '1') && ($intime < $out_time)) {
            $manual_out_data = $manual_id = '';
            $chkmanout = mysqli_query($con, "SELECT * FROM hr_attendance_manual_mstr WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$cdate'");
            $refid = $emp_data->mstr_id.'-'.$cdate.'-out';
            if(mysqli_num_rows($chkmanout) > 0 || ($chkmanout->out_status == '2' && $chkmanout->out_app_status == '6')){
                $manual_out_data = mysqli_query($con, "UPDATE `hr_attendance_manual_mstr` SET `m_out_time`='$outtime', `mout_entry_time`='$cdtime', `out_status`='2',`out_app_status`='0', `out_stage`='0', `refout`='$refid' WHERE `mstr_emp_id`='$emp_id' AND `pdate`='$cdate'");
                $man_data = mysqli_fetch_object($chkmanout);
                $manual_id = $man_data->id;
            } else {
                $manual_out_data = mysqli_query($con, "INSERT INTO `hr_attendance_manual_mstr` (`mstr_emp_id`, `srvc_reg_id`, `pdate`, `m_out_time`, `mout_entry_time`, `out_status`, `out_app_status`, `out_stage`, `refout`, `out_approve_by`, `status`, `created_on`, `created_by`) VALUES ('$emp_data->mstr_id', '$emp_data->srvc_id', '$cdate', '$outtime', '$cdtime', '2', '0','0', '$refid', '0','1','$cdtime','$emp_id')");
                $manual_id = mysqli_insert_id($con);
            }

            if ($manual_out_data) {
                $msg = mysqli_query($con, "INSERT INTO `hr_att_aprvl_history` (`mstr_id`, `manual_id`, `refid`, `pdate`, `typ`, `aprvl_status`, `aprvl_stage`, `remark`, `message`, `ip_address`, `device_id`, `created_by`, `created_on`, `status`) VALUES ('$emp_id', '$manual_id', '$refid', '$cdate', 'out', '0', '0', 'Request Raised', '$manual_outmsg', '$ip_address', '$macaddress', '$emp_id', '$cdtime', '1')");

                if ($msg) {
                    $req_date = date('d-m-Y',strtotime($cdate));
                    $created_on = date('Y-m-d H:i:s');
                    $url = 'hr/attendance/hr_attendance_aprvl.php';
                    $menuid = getMenuById($con, $url);
                    $stage_no = $status = 0;
                    $qry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$emp_id'");
                    $fetch = mysqli_fetch_object($qry);
                    $created_by = $fetch->fullname;
                    $deptid = getdeptid($con, $emp_id);
                    $prj_id=$subprj_id=$requestamt='';

                    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
                    $getapproval = mysqli_fetch_object($approval_sqry);
                    $parent_id = $getapproval->id;
                    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                    
                    if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {

                        $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$emp_id' AND y.`auth_dept`='$deptid'");
                        $emplid = [];
                        foreach($splrsql as $value) {
                            $emplid[] = $value['auth_emp_id'];
                        }
            
                        if (in_array(1, $emplid)) {
                           array_push($emplid, 42);
                        }
                        $reciever = implode(",", $emplid);
                        
                    } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                           $reciever=getapprover($con,$menuid,$stage_no,$status,$prj_id,$subprj_id,$deptid,$requestamt,$emp_id);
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
                                $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$emp_id);    
                           }
                           if($getapprovaldtls->emp_type == 'RA' ){
         
                              if (in_array(1, $employeeid)) {
                                 array_push($employeeid, 42);
                              }
                              $reciever = implode(",", $employeeid);
                              
                           }else{
                                // $reciever = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$emp_id);  
                                $reciever = implode(",", $employeeid);
                           }
                    }
                    $notificationmsg = "Manual Attendance (OUT) for ".$req_date." is Created by: ".$created_by." and pending for Approval on your side.";
                    saveNotice($con, $emp_id, "Manual Attendance", '', "hr/attendance/hr_attendance_aprvl.php", '', $notificationmsg, $reciever, $emp_id, $created_on);

                    // telegram notification
                    $raise_dt = date('d-m-Y H:i:s');
                    $penwith = getApprovalManualData($con, $status, $menuid, $stage_no, $emp_id, $deptid, $refid);

                    $telegram_msg .= "Request Date: <b>".$req_date."</b>\r\n";
                    $telegram_msg .= "Request Time: <b>".$out_time."</b>\r\n";
                    $telegram_msg .= "Request Type: <b>OUT</b> \r\n";
                    $telegram_msg .= "Raised By: <b>".$emp_name."</b> \r\n";
                    $telegram_msg .= "Raised Date & Time: <b>".$raise_dt."</b> \r\n";
                    $telegram_msg .= "Message: <b>".$manual_outmsg."</b> \r\n";
                    $telegram_msg .= "Status: <b>Pending</b> \r\n";
                    $telegram_msg .= "<b>".$penwith."</b> \r\n";
                    $telegram_msg .= "[Kindly <a href='https://erpsurya.co.in'> Login to ERP </a> For More Details]";
                    sendTelegram($telegram_msg);
                    $response['success'] = 'Request submitted successfully.';
                } else {
                    $response['error'] = 'Failed to record the approval history.';
                }
            } else {
                $response['error'] = 'Failed to update attendance record.';
            }
        } else {
            $response['error'] = 'Please check your attendance data before submitting or check your in time.';
        }
    }
} else {
    $response['error'] = 'Invalid request type.';
}

echo json_encode($response);
?>
