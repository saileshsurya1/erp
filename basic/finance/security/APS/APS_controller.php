<?php
// All Activity Details Santosh
include_once("../../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "All Security Type";
$sub_sub_module  = "APS";
// End
if (isset($_POST['apssbmt'])) { //Submit
    $field['orgnstion'] = $_POST['orgnstion']; //organisation
    $field['apspreprd_dt'] = $_POST['apspreprd_dt']; //cpbg prepare date
    $adate = trim($_POST['apsd_dt']);
    $field['apsd_dt'] = date('Y-m-d', strtotime($adate));
    //$field['apsd_dt'] = $_POST['apsd_dt'];//APS end date
    $field['aps_amnt'] = $_POST['aps_amnt']; //APS amount
    $field['aps_tender_no'] = $_POST['aps_tender_no']; //APS  tender name
    $field['dept_aps'] = $_POST['dept_aps']; //APS  dept name
    $field['state_aps'] = $_POST['state_aps']; //APS  state name
    $field['totl_amnt'] = $_POST['totl_amnt']; //APS  total amount
    $rdate = trim($_POST['return_dt']);
    $field['return_dt'] = date('Y-m-d', strtotime($rdate));
    //$field['return_dt'] = $_POST['return_dt'];//APS  total amount
    $field['created_by'] = $_SESSION['ERP_SESS_ID'];
    $field['stage_no'] = 0;
    $field['created_on'] = date('Y-m-d H:i:s');
    $aps_insert_id = $db->addRecordtoDatabase($field, "fin_apsdtls");

    if ($aps_insert_id > 0) {
        $field_1['aps_id'] = $aps_insert_id;
        $field_1['message'] = "APS NO: $aps_insert_id Has Been Added Successfully";
        $field_1['hold_days'] = 0;
        $field_1['remark'] =  "Request Raised";
        $field_1['stage_no'] = 0;
        $field_1['status'] = 0;
        $field_1['hold_end_date'] = "0000-00-00";
        $field_1['check_status'] = 0;
        $field_1['created_by'] = $_SESSION['ERP_SESS_ID'];
        $field_1['created_on'] = date('Y-m-d H:i:s');
        $field_1['ip_address'] = getUserIpAddr();

        $fd_insert_history_id = $db->addRecordtoDatabase($field_1, "fin_aps_enquiry_msgs");
    }
    if ($aps_insert_id) {
        $cnt = count($_POST['secrytpe']);
        for ($i = 0; $i < $cnt; $i++) {
            if ($_POST['secrytpe'][$i] != "") {
                $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
                $created_by = $_SESSION['ERP_SESS_ID'];
                $created_on = date('Y-m-d H:i:s');
                $apsid = "APS_" . $aps_insert_id;

                if ($_POST['secrytpe'][$i] == "FD") {
                    $field1['aps_id'] = $aps_insert_id;
                    $field1['docno_emd'] = $_POST['doc_no'][$i];
                    $field1['secrytpe'] = $secrytpe;
                    $field1['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $field1['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                    $field1['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $field1['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                    $field1['created_by'] = $created_by;
                    $field1['created_on'] = $created_on;
                    $aps_fdinsert_id = $db->addRecordtoDatabase($field1, "fin_apsapndtls");

                    if ($aps_fdinsert_id > 0) {
                        $fdid = $_POST['doc_no'][$i]; //fd id
                        $fddetails = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdid'");
                        $fddetai = mysqli_fetch_object($fddetails);
                        $apsamount = $_POST['aps_amnt']; //aps amount
                        $orgnstion = $_POST['orgnstion'];
                        $state = $_POST['state_aps'];
                        $dept = $_POST['dept_aps'];
                        $fdamount = $_POST['amtfd_emd'][$i];
                        $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                        $ramtfd_emd = $_POST['ramtfd_emd'][$i]; //not in used

                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdid,'FD','" . $aps_fdinsert_id . "','APS','" . $apsid . "','" . $apsamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $fdamount . "','" . $fdamt_usdg . "','" . $ramtfd_emd . "','" . $created_on . "','0')"); //insert to fd used table

                        if ($ifdusd) {
                            $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_fd_useddetail` WHERE `fd_id`='$fdid' and `status` != '2'");
                            $rmnvl = mysqli_fetch_object($slctqrmn);
                            $fdusdamt = $rmnvl->fd_usedamt;
                            $strrmn = $fddetai->fd_amt - $fdusdamt;
                            $updtfde = mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='" . $fdusdamt . "',`remaingfd_amt`='$strrmn' WHERE `id`='$fdid'");
                            /* notification for fd*/
                            $last_id = $aps_insert_id;
                            $notificationmsg = "FD Number :" . $fddetai->fd_no . " Has Been Used Under APS Document : " . $apsid;
                            sendWfnotification($con, $notificationmsg, $last_id, "FD", '', '', $fddetai->created_by, "finance/security/APS/allaps.php", $created_by);
                            /* end */
                        }
                    }
                }
                //Bg section
                elseif ($_POST['secrytpe'][$i] == "BG") {
                    $field2['aps_id'] = $aps_insert_id;
                    $field2['docno_emd'] = $_POST['doc_no'][$i];
                    $field2['secrytpe'] = "BG";
                    $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $field2['created_by'] = $created_by;
                    $field2['created_on'] = $created_on;
                    $aps_bginsert_id = $db->addRecordtoDatabase($field2, "fin_apsapndtls");
                    if ($aps_bginsert_id > 0) {
                        $bgid = $_POST['doc_no'][$i];
                        $secamount = $_POST['amtfd_emd'][$i];
                        $securityno = "APS_" . $aps_insert_id;
                        $orgnstion = $_POST['orgnstion'];
                        $state = $_POST['state_aps'];
                        $dept = $_POST['dept_aps'];
                        $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
                        $bgdetai = mysqli_fetch_object($bgdetails);
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','" . $aps_insert_id . "','APS','" . $securityno . "','" . $secamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $bgdetai->bg_amnt . "','" . $bgdetai->bg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_bgdtls` SET `bg_used_status`='1' WHERE `id`='$bgid'");
                            $bgdtetaisl = mysqli_fetch_object($updtfde);
                            /* notification for fd*/
                            $last_id = $aps_insert_id;
                            $menuurl = "finance/security/APS/allaps.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $_SESSION['ERP_SESS_ID'];
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $_POST['aps_amnt'];
                            $project_id = '';
                            $subproj_id = '';
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $status_type = "Added";
                            $last_id = $aps_insert_id;
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "BG Number :" . $bgdetai->bgdoc_no . " Has Been Used Under APS Document : " . $apsid;
                            saveNotice($con, $aps_insert_id, "APS", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                            /* end */
                        }
                    }
                }
                //Emd Section


                elseif ($_POST['secrytpe'][$i] == "EMD") {
                    $field2['aps_id'] = $aps_insert_id;
                    $field2['docno_emd'] = $_POST['doc_no'][$i];
                    $field2['secrytpe'] = "EMD";
                    $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $field2['created_by'] = $created_by;
                    $field2['created_on'] = $created_on;
                    $aps_emdinsert_id = $db->addRecordtoDatabase($field2, "fin_apsapndtls");

                    if ($aps_emdinsert_id > 0) {
                        $emd_id = $_POST['doc_no'][$i];
                        $secamount = $_POST['amtfd_emd'][$i];
                        $securityno = "APS_" . $aps_insert_id;
                        $orgnstion = $_POST['orgnstion'];
                        $state = $_POST['state_aps'];
                        $dept = $_POST['dept_aps'];
                        $emddetails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `id`='$emd_id'");
                        $emddetai = mysqli_fetch_object($emddetails);

                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_emd_useddetail`(`emd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($emd_id,'EMD','" . $aps_insert_id . "','APS','" . $securityno . "','" . $secamount . "','','','','" . $emddetai->emd_amnt . "','" . $emddetai->emd_amnt . "','','" . $created_on . "','0')"); //insert to fd used table

                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='1' WHERE `id`='$bgid'");
                            $bgdtetaisl = mysqli_fetch_object($updtfde);
                            /* notification for fd*/
                            $last_id = $aps_insert_id;
                            $menuurl = "finance/security/APS/allaps.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $_SESSION['ERP_SESS_ID'];
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $_POST['aps_amnt'];
                            $project_id = '';
                            $subproj_id = '';
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $status_type = "Added";
                            $last_id = $aps_insert_id;
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "EMD Number :" . $emddetai->docno_emd . " Has Been Used Under APS Document : " . $apsid;
                            saveNotice($con, $aps_insert_id, "APS", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $apsid, $approval_date);
                            /* end */
                        }
                    }
                }

                //CPBG section
                elseif ($_POST['secrytpe'][$i] == "CPBG") {
                    $cpbg_id = $_POST['doc_no'][$i]; //Bg id 
                    $cpbgdetails = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$cpbg_id'");
                    if (mysqli_num_rows($cpbgdetails) > 0) {
                        while ($cpbgdetai = mysqli_fetch_object($cpbgdetails)) {
                            $field2['aps_id'] = $aps_insert_id;
                            $field2['type_details_id'] = $cpbgdetai->id; //from which security id is converted
                            $field2['converted_from_type'] = 'CPBG'; //from which security type is converted
                            $field2['secrytpe'] = "CPBG";
                            $field2['docno_emd'] = $_POST['doc_no'][$i]; //EMD id 
                            $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                            $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                            $field2['created_by'] = $created_by;
                            $field2['created_on'] = $created_on;
                            $aps_emdinsert_id = $db->addRecordtoDatabase($field2, "fin_apsapndtls");
                        }
                        if ($aps_emdinsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_cpbgapndtls` SET `status`='3' WHERE `cpbg_id`='$cpbg_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_cpbgdtls` SET `status`='3' WHERE `id`='$cpbg_id'");
                            $cpbgdetailss = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id`='$cpbg_id'");
                            $cpbgddetai = mysqli_fetch_object($cpbgdetailss);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "APS_" . $aps_insert_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_cpbg_useddetail`(`cpbg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($cpbg_id,'CPBG','" . $aps_insert_id . "','APS','" . $securityno . "','" . $secamount . "','','','','" . $cpbgddetai->emd_amnt . "','" . $cpbgddetai->cpbg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for fd*/
                    $last_id = $aps_insert_id;
                    $notificationmsg = "CPBG Number : CPBG_" . $emddetai->id . " Has Been Used Under APS Document : APS_" . $aps_insert_id;
                    sendWfnotification($con, $notificationmsg, $last_id, "APS", '', '', $emddetai->created_by, "finance/security/APS/allaps.php", $created_by);
                    /* end */
                }
                //DD Section 
                elseif ($_POST['secrytpe'][$i] == "DD") {
                    $ddfield['aps_id'] = $aps_insert_id;
                    $ddfield['docno_emd'] = $_POST['doc_no'][$i];
                    $ddfield['secrytpe'] = $secrytpe;
                    $ddfield['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $ddfield['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                    $ddfield['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $ddfield['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                    $ddfield['created_by'] = $created_by;
                    $ddfield['created_on'] = $created_on;
                    $aps_ddinsert_id = $db->addRecordtoDatabase($ddfield, "fin_apsapndtls");
                    if ($aps_ddinsert_id > 0) {
                        $ddid = $_POST['doc_no'][$i];
                        $secamount = $_POST['amtfd_emd'][$i];
                        $securityno = "APS_" . $aps_insert_id;
                        $orgnstion = $_POST['orgnstion'];
                        $state = $_POST['state_aps'];
                        $dept = $_POST['dept_aps'];
                        $dddetails = mysqli_query($con, "SELECT `id`, `dd_no`, `created_by` FROM `fin_ddtls` WHERE `id`='$ddid'");
                        $dddetai = mysqli_fetch_object($dddetails);
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','" . $aps_insert_id . "','APS','" . $securityno . "','" . $secamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $dddetai->dd_amt . "','" . $dddetai->dd_amt . "','','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `dd_used_status`='1' WHERE `id`='$ddid'");
                            $dddtetaisl = mysqli_fetch_object($updtfde);

                            /* notification for dd*/
                            $menuurl = "finance/security/APS/allaps.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $_SESSION['ERP_SESS_ID'];
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $_POST['aps_amnt'];
                            $project_id = '';
                            $subproj_id = '';
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $status_type = "Added";
                            $last_id = $aps_insert_id;
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "DD Number :" . $dddetai->dd_no . " Has Been Used Under EMD Document : " . $apsid;
                            saveNotice($con, $aps_insert_id, "APS", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                            /* end */
                        }
                    }
                } elseif ($_POST['secrytpe'][$i] == "TC") {
                    $tc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $tc_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $othr_attch = ""; // Initialize the attachment variable

                    foreach ($_FILES['attach_file']['name'] as $index => $filename) {
                        if (!empty($filename)) {
                            $filename = basename($filename);
                            $upload_dir = "../uploads/";
                            $upload_file = $upload_dir . $filename;

                            if (move_uploaded_file($_FILES["attach_file"]["tmp_name"][$index], $upload_file)) {
                                $othr_attch = $filename; // Store the last successful uploaded filename
                            } else {
                                "File upload failed for file: $filename";
                            }
                        }
                    }


                    $insrtc = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$aps_insert_id','$secrytpe','$tc_no','$tc_amty','$created_by','$created_on','1','$othr_attch')");

                    if (!$insrtc) {
                        echo "Database insert failed: " . mysqli_error($con);
                    } else {
                        /* Notification for tc */
                        $menuurl = "finance/security/APS/allaps.php";
                        $menuid = getMenuById($con, $menuurl);
                        $empid = $_SESSION['ERP_SESS_ID'];
                        $dept_id = getdeptid($con, $empid);
                        $stage_no = '0';
                        $status = '0';
                        $reqamount = $_POST['aps_amnt'];
                        $project_id = '';
                        $subproj_id = '';
                        $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                        $status_type = "Added";
                        $last_id = $aps_insert_id;
                        $req_no = '';
                        $approval_date = date("Y-m-d H:i:s");
                        $notificationmsg = "TC Number :" . $tc_no . " Has Been Used Under EMD Document : " . $apsid;
                        saveNotice($con, $aps_insert_id, "APS", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                        /* End */
                    }
                } elseif ($_POST['secrytpe'][$i] == "TD") {

                    $td_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $td_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $othr_attch = "11"; // Initialize the attachment variable

                    foreach ($_FILES['attach_file']['name'] as $index => $filename) {
                        if (!empty($filename)) {
                            $filename = basename($filename);
                            $upload_dir = "../uploads/";
                            $upload_file = $upload_dir . $filename;

                            if (move_uploaded_file($_FILES["attach_file"]["tmp_name"][$index], $upload_file)) {
                                $othr_attch = $filename; // Store the last successful uploaded filename
                            } else {
                                echo "File upload failed for file: $filename";
                            }
                        }
                    }


                    $insrotd = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$aps_insert_id','$secrytpe','$td_no','$td_amty','$created_by','$created_on','1','$othr_attch')");

                    if (!$insrotd) {
                        echo "Database insert failed: " . mysqli_error($con);
                    } else {
                        /* Notification for td */
                        $menuurl = "finance/security/APS/allaps.php";
                        $menuid = getMenuById($con, $menuurl);
                        $empid = $_SESSION['ERP_SESS_ID'];
                        $dept_id = getdeptid($con, $empid);
                        $stage_no = '0';
                        $status = '0';
                        $reqamount = $_POST['aps_amnt'];
                        $project_id = '';
                        $subproj_id = '';
                        $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                        $status_type = "Added";
                        $last_id = $aps_insert_id;
                        $req_no = '';
                        $approval_date = date("Y-m-d H:i:s");
                        $notificationmsg = "TD Number :" . $td_no . " Has Been Used Under EMD Document : " . $apsid;
                        saveNotice($con, $aps_insert_id, "APS", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                        /* End */
                    }
                } elseif ($_POST['secrytpe'][$i] == "RTGS") {
                    $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    if ($_FILES['attach_file']['name'][$i] != '' || !empty($_FILES['attach_file']['name'][$i])) {
                        $image = $_FILES['attach_file']['name'][$i];
                        $filename = $image;
                        $attach_file = "uploads/" . $filename;
                        $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $attach_file);
                    } else {
                        $filename = "";
                    }
                    $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$rtgs_no','$rtgs_amt','$created_by','$created_on','1','$filename')");
                } elseif ($_POST['secrytpe'][$i] == "Others") {
                    $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    if ($_FILES['attach_file']['name'][$i] != '' || !empty($_FILES['attach_file']['name'][$i])) {
                        $image = $_FILES['attach_file']['name'][$i];

                        $filename = $image;

                        $attach_file = "uploads/" . $filename;

                        $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $attach_file);
                    } else {
                        $filename = "";
                    }
                    $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$othr_no','$othr_amt','$created_by','$created_on','1','$filename')");
                }
            }
        }
    }


    $last_id = $aps_insert_id;
    $message = "EMD Number : EMD_" . $last_id . " Has Been Added Successfully";
    $hold_days = "0";
    $hold_end_date = "0000-00-00";
    $remark =  "Request Raised";
    $stage_no = "0";
    $check_status = "0";
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $history_query = "INSERT INTO `fin_emd_enquiry_msgs`(`emd_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `created_by`, `remarks`, `stage_no`,  `check_status`, `ip_address`) VALUES ('$last_id', '$message', '$hold_days', '$created_on', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$check_status', '$ip_address')";
    $history_sql = mysqli_query($con, $history_query);
    // All Activity Details Santosh
    $sts_dtls        = "Raised";
    $sub_sub_module2 = "ADD APS";
    $module_dtls     = "finance/security/APS/viewaps.php?id=" . $last_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
    // End
    //  echo "<br>". die;
    if ($history_sql) {
        ///*******notification add*********///
        $menuurl = "finance/security/APS/allaps.php";
        $menuid = getMenuById($con, $menuurl);
        $empid = $_SESSION['ERP_SESS_ID'];
        $dept_id = getdeptid($con, $empid);
        $stage_no = '0';
        $status = '0';
        $reqamount = $_POST['aps_amnt'];
        $project_id = '';
        $subproj_id = '';
        $deptid = getdeptid($con, $sessionid);
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
        $aps_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $aps_created = mysqli_fetch_object($aps_dtls);
        $created_nm = $aps_created->fullname;
        $status_type = "Added";
        $last_id = $aps_insert_id;
        $req_no = '';
        $approval_date = date("Y-m-d H:i:s");
        $notificationmsg = "APS Number : APS_" . $last_id . " of Amount RS " . $reqamount . " is created by :  " . $created_nm . " is Pending for approval in your side";
        saveNotice($con, $aps_insert_id, "APS", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
        echo "<script>alert('APS Data Has Been Added Successfully')</script>";
        echo "<script>";
        echo "document.location='allaps.php'";
        echo "</script>";
    }
    /* notification for fd*/
    //  $last_id = $aps_insert_id;
    // $notificationmsg = "APS Number : APS_". $last_id." is pending for 1st approval";
    // sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',20,"finance/security/APS/allaps.php",$created_by);
    /* end */
    // $msg = "APS Data Has Been Added Successfully";
} else {
    $msg = "APS Data Can't Be Added";
}
echo "<script>";
echo "document.location='allaps.php?msg=" . $msg . "'";
echo "</script>";

if (isset($_POST['apseditsbmt'])) { // Update
    $aps_id = $_GET['id'];
    $orgnstion = mysqli_real_escape_string($con, $_POST['orgnstion']);
    $apspreprd_dt = mysqli_real_escape_string($con, $_POST['apspreprd_dt']);
    $return_dt = mysqli_real_escape_string($con, $_POST['return_dt']);
    $apsd_dt = mysqli_real_escape_string($con, $_POST['apsd_dt']);
    $aps_amnt = mysqli_real_escape_string($con, $_POST['aps_amnt']);
    $aps_tender_no = mysqli_real_escape_string($con, $_POST['aps_tender_no']);
    $dept_aps = mysqli_real_escape_string($con, $_POST['dept_aps']);
    $state_aps = mysqli_real_escape_string($con, $_POST['state_aps']);
    $totl_amnt = mysqli_real_escape_string($con, $_POST['totl_amnt']);
    $return_dt = mysqli_real_escape_string($con, $_POST['return_dt']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    $updtmn = mysqli_query($con, "UPDATE `fin_apsdtls` SET `orgnstion`='$orgnstion',`apspreprd_dt`='$apspreprd_dt',`return_dt`='$return_dt',`apsd_dt`='$apsd_dt',`aps_amnt`='$aps_amnt',`aps_tender_no`='$aps_tender_no',`dept_aps`='$dept_aps',`state_aps`='$state_aps',`totl_amnt`='$totl_amnt',`status`='0' WHERE `id`='$aps_id'");
    if ($updtmn > 0) {
        $field_1['aps_id'] = $_GET['id'];
        $field_1['message'] = "APS NO: $aps_id Has Been Updated Successfully";
        $field_1['hold_days'] = 0;
        $field_1['remark'] =  "Updated Request Raised";
        $field_1['stage_no'] = 0;
        $field_1['status'] = 0;
        $field_1['hold_end_date'] = "0000-00-00";
        $field_1['check_status'] = 0;
        $field_1['created_by'] = $_SESSION['ERP_SESS_ID'];
        $field_1['created_on'] = date('Y-m-d H:i:s');
        $field_1['ip_address'] = getUserIpAddr();

        $fd_insert_history_id = $db->addRecordtoDatabase($field_1, "fin_aps_enquiry_msgs");
        // die;
    }
    if ($updtmn && isset($_POST['secrytpe'])) {
        $cnt = count($_POST['secrytpe']);
        for ($i = 0; $i < $cnt; $i++) {
            if ($_POST['secrytpe'][$i] != "") {
                $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
                $created_by = $_SESSION['ERP_SESS_ID'];
                $created_on = date('Y-m-d H:i:s');
                $apsid = "APS_" . $aps_insert_id;
                //fd section
                if ($_POST['secrytpe'][$i] == "FD") {
                    $field1['aps_id'] = $aps_insert_id;
                    $field1['docno_emd'] = $_POST['doc_no'][$i];
                    $field1['secrytpe'] = $secrytpe;
                    $field1['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $field1['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                    $field1['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $field1['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                    $field1['created_by'] = $created_by;
                    $field1['created_on'] = $created_on;
                    $aps_fdinsert_id = $db->addRecordtoDatabase($field1, "fin_apsapndtls");
                    if ($aps_fdinsert_id > 0) {
                        $fdid = $_POST['doc_no'][$i]; //fd id
                        $fddetails = mysqli_query($con, "SELECT `id`, `fd_no`, `created_by`, `fd_amt` FROM `fin_fddtls` WHERE `id`='$fdid'");
                        $fddetai = mysqli_fetch_object($fddetails);
                        $apsamount = $_POST['aps_amnt']; //emd amount
                        $orgnstion = $_POST['orgnstion'];
                        $state = $_POST['state_aps'];
                        $dept = $_POST['dept_aps'];
                        $fdamount = $_POST['amtfd_emd'][$i];
                        $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                        $ramtfd_emd = $_POST['ramtfd_emd'][$i]; //not in used
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdid,'FD','" . $aps_insert_id . "','APS','" . $apsid . "','" . $apsamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $fdamount . "','" . $fdamt_usdg . "','" . $ramtfd_emd . "','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_fd_useddetail` WHERE `fd_id`='$fdid' and `status` != '2'");
                            $rmnvl = mysqli_fetch_object($slctqrmn);
                            $fdusdamt = $rmnvl->fd_usedamt;
                            $strrmn = $fddetai->fd_amt - $fdusdamt;
                            $updtfde = mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='" . $fdusdamt . "',`remaingfd_amt`='$strrmn' WHERE `id`='$fdid'");

                            /* notification for fd*/
                            $menuurl = "finance/security/emd_processing/allemd.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $_SESSION['ERP_SESS_ID'];
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $_POST['emd_amnt'];
                            $project_id = '';
                            $subproj_id = '';
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $status_type = "Added";
                            $last_id = $aps_insert_id;
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "FD Number :" . $fddetai->fd_no . " Has Been Used Under EMD Document : " . $emdid;
                            saveNotice($con, $aps_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                            /* end */
                        }
                    }
                }
                //Bg section
                elseif ($_POST['secrytpe'][$i] == "BG") {
                    $bgid = $_POST['doc_no'][$i]; //Bg id 
                    $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$bgid'");
                    if (mysqli_num_rows($bgdetails) > 0) {
                        while ($bgdetai = mysqli_fetch_object($bgdetails)) {
                            $field2['aps_id'] = $aps_insert_id;
                            $field2['type_details_id'] = $bgdetai->id; //from which security id is converted
                            $field2['converted_from_type'] = 'BG'; //from which security type is converted
                            $field2['secrytpe'] = "BG";
                            $field2['docno_emd'] = $_POST['doc_no'][$i]; //Bg id 
                            $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                            $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                            $field2['created_by'] = $created_by;
                            $field2['created_on'] = $created_on;
                            $aps_bginsert_id = $db->addRecordtoDatabase($field2, "fin_apsapndtls");
                        }
                        if ($aps_bginsert_id > 0) {
                            $bgdetailstables = mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='3' WHERE `bg_id`='$bgid'");
                            $bgtable = mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='3' WHERE `id`='$bgid'");
                            $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
                            $bgdetai = mysqli_fetch_object($bgdetails);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $aps_insert_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','" . $aps_insert_id . "','APS','" . $securityno . "','" . $secamount . "','','','','" . $bgdetai->bg_amnt . "','" . $bgdetai->bg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for fd*/
                    $last_id = $aps_insert_id;
                    $notificationmsg = "BG Number :" . $bgdetai->bgdoc_no . " Has Been Used Under APS Document : APS_" . $aps_insert_id;
                    sendWfnotification($con, $notificationmsg, $last_id, "APS", '', '', $bgdetai->created_by, "finance/security/APS/allaps.php", $created_by);
                    /* end */
                }
                //Emd Section
                elseif ($_POST['secrytpe'][$i] == "EMD") {
                    $emd_id = $_POST['doc_no'][$i]; //Bg id 
                    $emddetails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$emd_id'");
                    if (mysqli_num_rows($emddetails) > 0) {
                        while ($emddetai = mysqli_fetch_object($emddetails)) {
                            $field2['aps_id'] = $aps_insert_id;
                            $field2['type_details_id'] = $emddetai->id; //from which security id is converted
                            $field2['converted_from_type'] = 'EMD'; //from which security type is converted
                            $field2['secrytpe'] = "EMD";
                            $field2['docno_emd'] = $_POST['doc_no'][$i]; //EMD id 
                            $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                            $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                            $field2['created_by'] = $created_by;
                            $field2['created_on'] = $created_on;
                            $aps_emdinsert_id = $db->addRecordtoDatabase($field2, "fin_apsapndtls");
                        }
                        if ($aps_emdinsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='3' WHERE `emd_id`='$emd_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='3' WHERE `id`='$emd_id'");
                            $emddetails = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emd_id'");
                            $emddetai = mysqli_fetch_object($emddetails);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $aps_insert_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_emd_useddetail`(`emd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($emd_id,'EMD','" . $aps_insert_id . "','APS','" . $securityno . "','" . $secamount . "','','','','" . $emddetai->emd_amnt . "','" . $emddetai->emd_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for fd*/
                    $last_id = $aps_insert_id;
                    $notificationmsg = "EMD Number : EMD_" . $emddetai->id . " Has Been Used Under APS Document : APS_" . $aps_insert_id;
                    sendWfnotification($con, $notificationmsg, $last_id, "APS", '', '', $emddetai->created_by, "finance/security/APS/allaps.php", $created_by);
                    /* end */
                }
                //CPBG section
                elseif ($_POST['secrytpe'][$i] == "CPBG") {
                    $cpbg_id = $_POST['doc_no'][$i]; //Bg id 
                    $cpbgdetails = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$cpbg_id'");
                    if (mysqli_num_rows($cpbgdetails) > 0) {
                        while ($cpbgdetai = mysqli_fetch_object($cpbgdetails)) {
                            $field2['aps_id'] = $aps_insert_id;
                            $field2['type_details_id'] = $cpbgdetai->id; //from which security id is converted
                            $field2['converted_from_type'] = 'CPBG'; //from which security type is converted
                            $field2['secrytpe'] = "CPBG";
                            $field2['docno_emd'] = $_POST['doc_no'][$i]; //EMD id 
                            $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                            $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                            $field2['created_by'] = $created_by;
                            $field2['created_on'] = $created_on;
                            $aps_emdinsert_id = $db->addRecordtoDatabase($field2, "fin_apsapndtls");
                        }
                        if ($aps_emdinsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_cpbgapndtls` SET `status`='3' WHERE `cpbg_id`='$cpbg_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_cpbgdtls` SET `status`='3' WHERE `id`='$cpbg_id'");
                            $cpbgdetailss = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id`='$cpbg_id'");
                            $cpbgddetai = mysqli_fetch_object($cpbgdetailss);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "APS_" . $aps_insert_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_cpbg_useddetail`(`cpbg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($cpbg_id,'CPBG','" . $aps_insert_id . "','APS','" . $securityno . "','" . $secamount . "','','','','" . $cpbgddetai->emd_amnt . "','" . $cpbgddetai->cpbg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for fd*/
                    $last_id = $aps_insert_id;
                    $notificationmsg = "CPBG Number : CPBG_" . $emddetai->id . " Has Been Used Under APS Document : APS_" . $aps_insert_id;
                    sendWfnotification($con, $notificationmsg, $last_id, "APS", '', '', $emddetai->created_by, "finance/security/APS/allaps.php", $created_by);
                    /* end */
                }
                //DD Section 
                elseif ($_POST['secrytpe'][$i] == "DD") {
                    $ddfield['aps_id'] = $aps_insert_id;
                    $ddfield['docno_emd'] = $_POST['doc_no'][$i];
                    $ddfield['secrytpe'] = $secrytpe;
                    $ddfield['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $ddfield['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                    $ddfield['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $ddfield['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                    $ddfield['created_by'] = $created_by;
                    $ddfield['created_on'] = $created_on;
                    $aps_ddinsert_id = $db->addRecordtoDatabase($ddfield, "fin_apsapndtls");
                    if ($aps_ddinsert_id > 0) {
                        $ddid = $_POST['doc_no'][$i];
                        $secamount = $_POST['amtfd_emd'][$i];
                        $securityno = "SPBG_" . $aps_insert_id;
                        $dddetails = mysqli_query($con, "SELECT * FROM `fin_dddtls` WHERE `id`='$ddid'");
                        $dddetai = mysqli_fetch_object($dddetails);
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','" . $aps_insert_id . "','APS','" . $securityno . "','" . $secamount . "','','','','" . $dddetai->dd_amt . "','" . $dddetai->dd_amt . "','','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='3' WHERE `id`='$ddid'");
                            $dddtetaisl = mysqli_fetch_object($updtfde);
                            /* notification for fd*/
                            $last_id = $aps_insert_id;
                            $notificationmsg = "DD Number :" . $dddetai->dd_no . " Has Been Used Under APS Document : " . $securityno;
                            sendWfnotification($con, $notificationmsg, $last_id, "DD", '', '', $dddetai->created_by, "finance/security/APS/allaps.php", $created_by);
                            /* end */
                        }
                    }
                } elseif ($_POST['secrytpe'][$i] == "TC") {
                    $tc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $tc_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    if ($_FILES['attach_file']['name'][$i] != '' || !empty($_FILES['attach_file']['name'][$i])) {
                        $image = $_FILES['attach_file']['name'][$i];
                        $filename = $image;
                        $attach_file = "uploads/" . $filename;
                        $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $attach_file);
                    } else {
                        $filename = "";
                    }
                    $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$tc_no','$tc_amty','$created_by','$created_on','1','$filename')");
                } elseif ($_POST['secrytpe'][$i] == "TD") {
                    $td_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $td_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    if ($_FILES['attach_file']['name'][$i] != '' || !empty($_FILES['attach_file']['name'][$i])) {
                        $image = $_FILES['attach_file']['name'][$i];
                        $filename = $image;
                        $attach_file = "uploads/" . $filename;
                        $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $attach_file);
                    } else {
                        $filename = "";
                    }
                    $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$td_no','$td_amty','$created_by','$created_on','1','$filename')");
                } elseif ($_POST['secrytpe'][$i] == "RTGS") {
                    $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    if ($_FILES['attach_file']['name'][$i] != '' || !empty($_FILES['attach_file']['name'][$i])) {
                        $image = $_FILES['attach_file']['name'][$i];
                        $filename = $image;
                        $attach_file = "uploads/" . $filename;
                        $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $attach_file);
                    } else {
                        $filename = "";
                    }
                    $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$rtgs_no','$rtgs_amt','$created_by','$created_on','1','$filename')");
                } elseif ($_POST['secrytpe'][$i] == "Others") {
                    $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    if ($_FILES['attach_file']['name'][$i] != '' || !empty($_FILES['attach_file']['name'][$i])) {
                        $image = $_FILES['attach_file']['name'][$i];

                        $filename = $image;

                        $attach_file = "uploads/" . $filename;

                        $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $attach_file);
                    } else {
                        $filename = "";
                    }
                    $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$othr_no','$othr_amt','$created_by','$created_on','1','$filename')");
                }
            }
        }
        // All Activity Details Santosh
        $ip_address      = $_SERVER['REMOTE_ADDR'];
        $sts_dtls        = "Updated";
        $sub_sub_module2 = "Update APS";
        $module_dtls     = "finance/security/APS/viewaps.php?id=" . $aps_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
        // End
        $msg = "APS Data Has Been Update Successfully";
    } else {
        $msg = "APS Data Can't Be Update";
    }
    echo "<script>";
    echo "document.location='allaps.php?msg=" . $msg . "'";
    echo "</script>";
}
if (isset($_GET['id'])) {
    $emd_id = $_GET['id'];
    $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `id`='$emd_id'");
    $row = mysqli_fetch_object($sqlctqu);
}
