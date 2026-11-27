<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include("securityvalidation.php");
// All Activity Details Santosh
include_once("../../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "All Security Type";
$sub_sub_module  = "EMD";
// End
?>

<title><?php if (isset($_GET['id'])) {
            echo "Update EMD Details:";
        } else {
            echo " Add EMD Details :";
        } ?> : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">

<?php
if (isset($_POST['usrsbmt'])) { //Submit
    $field['orgnstion'] = $_POST['orgnstion']; //organisation
    $field['emdpreprd_dt'] = $_POST['emdpreprd_dt']; //emd prepare date
    $field['emdd_dt'] = $_POST['emdd_dt']; //emd end date
    $field['emd_amnt'] = $_POST['emd_amnt']; //emd amount
    $field['emd_tender_no'] = $_POST['emd_tender_no']; //emd  tender name
    $field['dept_emd'] = $_POST['dept_emd']; //emd  dept name
    $field['state_emd'] = $_POST['state_emd']; //emd  state name
    $field['totl_amnt'] = $_POST['totl_amnt']; //emd  total amount
    $field['created_by'] = $_SESSION['ERP_SESS_ID'];
    $field['created_on'] = date('Y-m-d H:i:s');
    $field['stage_no'] = "0";
    $field['status'] = "0";
    $field['emd_used_status'] = "0";
    $emd_insert_id = $db->addRecordtoDatabase($field, "fin_emddtls");

    if ($emd_insert_id > 0) {
        $cnt = count($_POST['secrytpe']);
        $attach_files = []; // Array to track uploaded files for non-FD types

        // Pre-process file uploads for non-FD security types
        for ($i = 0; $i < $cnt; $i++) {
            $secrytpe = $_POST['secrytpe'][$i];

            if (isset($_FILES['attach_file']['name'][$i]) && !empty($_FILES['attach_file']['name'][$i])) {
                $filename = basename($_FILES['attach_file']['name'][$i]);
                $upload_dir = "../uploads/";
                $upload_file = $upload_dir . $filename;

                if (move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $upload_file)) {
                    $attach_files[$i] = $filename; // Store by index
                } else {
                    echo "File upload failed for file: $filename";
                }
            }
        }
        $attacharray = 0;
        for ($i = 0; $i < $cnt; $i++) {
            //if ($_POST['secrytpe'][$i] != "") {
            $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
            $created_by = $_SESSION['ERP_SESS_ID'];
            $created_on = date('Y-m-d H:i:s');
            $emdid = "EMD_" . $emd_insert_id;

            //$attach_file = isset($attach_files[$i]) ? $attach_files[$i] : "notget-[$i]";

            // FD section handling
            if ($secrytpe == "FD") {
                $docno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                $amtfd_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                $avl_remnfd_amt = mysqli_real_escape_string($con, $_POST['fdremnamt'][$i]);
                $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                $ramtfd_emd = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);

                // Fetch the FD attachment from `fin_fddtls`
                $fd_query = "SELECT `fd_attch` FROM `fin_fddtls` WHERE `id` = '$docno_emd'";
                $fd_result = mysqli_query($con, $fd_query);
                $fd_data = mysqli_fetch_assoc($fd_result);
                $fd_attachment = $fd_data['fd_attch'];

                //echo "INSERT INTO `fin_emdapndtls` (`emd_id`, `docno_emd`, `secrytpe`, `amtfd_emd`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_emd`, `created_by`, `created_on`, `attach_file`) VALUES ('$emd_insert_id', '$docno_emd', '$secrytpe', '$amtfd_emd', '$avl_remnfd_amt', '$fdamt_usdg', '$ramtfd_emd', '$created_by', '$created_on', '$fd_attachment')";
                // Insert into `fin_emdapndtls` with FD attachment

                $emd_fdinsert_id = mysqli_query($con, "INSERT INTO `fin_emdapndtls` (`emd_id`, `docno_emd`, `secrytpe`, `amtfd_emd`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_emd`, `created_by`, `created_on`, `attach_file`) VALUES ('$emd_insert_id', '$docno_emd', '$secrytpe', '$amtfd_emd', '$avl_remnfd_amt', '$fdamt_usdg', '$ramtfd_emd', '$created_by', '$created_on', '$fd_attachment')");

                if ($emd_fdinsert_id > 0) {
                    $fdid = $_POST['doc_no'][$i]; //fd id
                    $fddetails = mysqli_query($con, "SELECT `id`, `fd_no`, `created_by`, `fd_amt` FROM `fin_fddtls` WHERE `id`='$fdid'");
                    $fddetai = mysqli_fetch_object($fddetails);
                    $emdamount = $_POST['emd_amnt']; //emd amount
                    $orgnstion = $_POST['orgnstion'];
                    $state = $_POST['state_emd'];
                    $dept = $_POST['dept_emd'];
                    $fdamount = $_POST['amtfd_emd'][$i];
                    $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                    $ramtfd_emd = $_POST['ramtfd_emd'][$i]; //not in used
                    $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdid,'FD','" . $emd_insert_id . "','EMD','" . $emdid . "','" . $emdamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $fdamount . "','" . $fdamt_usdg . "','" . $ramtfd_emd . "','" . $created_on . "','0')"); //insert to fd used table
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
                        $last_id = $emd_insert_id;
                        $req_no = '';
                        $approval_date = date("Y-m-d H:i:s");
                        $notificationmsg = "FD Number :" . $fddetai->fd_no . " Has Been Used Under EMD Document : " . $emdid;
                        saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                        /* end */
                    }
                }
            }
            //Bg section
            elseif ($secrytpe == "BG") {
                $docno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                $amtfd_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                $created_by = $_SESSION['ERP_SESS_ID'];
                $created_on = date('Y-m-d H:i:s');

                // Fetch the FD attachment from `fin_bgapndtls`
                $bg_query = "SELECT `attach_file` FROM `fin_bgapndtls` WHERE `id` = '$docno_emd'";
                $bg_result = mysqli_query($con, $bg_query);
                $bg_data = mysqli_fetch_assoc($bg_result);
                $bg_attachment = $bg_data['attach_file'];

                // Prepare the insert query
                $insert_query = "INSERT INTO `fin_emdapndtls` (`emd_id`, `docno_emd`, `secrytpe`, `amtfd_emd`, `fdamt_usdg`, `created_by`, `created_on`, `attach_file`) VALUES ('$emd_insert_id', '$docno_emd', 'BG', '$amtfd_emd', '$fdamt_usdg', '$created_by', '$created_on', '$bg_attachment')";

                // Execute the insert query
                $emd_bginsert_id = mysqli_query($con, $insert_query);
                if ($emd_bginsert_id > 0) {
                    $bgid = $_POST['doc_no'][$i];
                    $secamount = $_POST['amtfd_emd'][$i];
                    $securityno = "EMD_" . $emd_insert_id;
                    $orgnstion = $_POST['orgnstion'];
                    $state = $_POST['state_emd'];
                    $dept = $_POST['dept_emd'];
                    $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
                    $bgdetai = mysqli_fetch_object($bgdetails);
                    $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','" . $emd_insert_id . "','EMD','" . $securityno . "','" . $secamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $bgdetai->bg_amnt . "','" . $bgdetai->bg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                    if ($ifdusd) {
                        $updtfde = mysqli_query($con, "UPDATE `fin_bgdtls` SET `bg_used_status`='1' WHERE `id`='$bgid'");
                        $bgdtetaisl = mysqli_fetch_object($updtfde);
                        /* notification for fd*/
                        $last_id = $emd_insert_id;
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
                        $last_id = $emd_insert_id;
                        $req_no = '';
                        $approval_date = date("Y-m-d H:i:s");
                        $notificationmsg = "BG Number :" . $bgdetai->bgdoc_no . " Has Been Used Under EMD Document : " . $emdid;
                        saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                        /* end */
                    }
                }
            } elseif ($secrytpe == "DD") {
                $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
                $docno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                $amtfd_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                $avl_remnfd_amt = mysqli_real_escape_string($con, $_POST['fdremnamt'][$i]);
                $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                $ramtfd_emd = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);
                $created_by = $_SESSION['ERP_SESS_ID'];
                $created_on = date('Y-m-d H:i:s');

                // Fetch the BG attachment from `fin_bgapndtls`
                $dd_query = "SELECT `dd_attch` FROM `fin_ddtls` WHERE `id` = '$docno_emd'";
                $dd_result = mysqli_query($con, $dd_query);
                $dd_data = mysqli_fetch_assoc($dd_result);
                $dd_attachment = $dd_data['dd_attch']; // Fixed variable name from $bg_data to $dd_data

                // Prepare the insert query
                $insert_query = "INSERT INTO `fin_emdapndtls` (`emd_id`, `docno_emd`, `secrytpe`, `amtfd_emd`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_emd`, `created_by`, `created_on`, `attach_file`) VALUES ('$emd_insert_id', '$docno_emd', '$secrytpe', '$amtfd_emd', '$avl_remnfd_amt', '$fdamt_usdg', '$ramtfd_emd', '$created_by', '$created_on', '$dd_attachment')";

                if ($emd_ddinsert_id > 0) {
                    $ddid = $_POST['doc_no'][$i];
                    $secamount = $_POST['amtfd_emd'][$i];
                    $securityno = "EMD_" . $emd_insert_id;
                    $orgnstion = $_POST['orgnstion'];
                    $state = $_POST['state_emd'];
                    $dept = $_POST['dept_emd'];
                    $dddetails = mysqli_query($con, "SELECT `id`, `dd_no`, `created_by` FROM `fin_ddtls` WHERE `id`='$ddid'");
                    $dddetai = mysqli_fetch_object($dddetails);
                    $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','" . $emd_insert_id . "','EMD','" . $securityno . "','" . $secamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $dddetai->dd_amt . "','" . $dddetai->dd_amt . "','','" . $created_on . "','0')"); //insert to fd used table
                    if ($ifdusd) {
                        $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `dd_used_status`='1' WHERE `id`='$ddid'");
                        $dddtetaisl = mysqli_fetch_object($updtfde);

                        /* notification for dd*/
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
                        $last_id = $emd_insert_id;
                        $req_no = '';
                        $approval_date = date("Y-m-d H:i:s");
                        $notificationmsg = "DD Number :" . $dddetai->dd_no . " Has Been Used Under EMD Document : " . $emdid;
                        saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                        /* end */
                    }
                }
            } elseif ($secrytpe == "TC") {
                $attach_file = $_FILES['attach_file']['name'][$attacharray];
                $attacharray++;

                //echo "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id', '$secrytpe', '$td_no', '$td_amty', '$created_by', '$created_on', '1', '$attach_file')";
                $tc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                $tc_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                $insrtc = mysqli_query($con, "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id','$secrytpe','$tc_no','$tc_amty','$created_by','$created_on','1','$attach_file')");

                if (!$insrtc) {
                    echo "Database insert failed: " . mysqli_error($con);
                } else {
                    /* Notification for tc */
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
                    $last_id = $emd_insert_id;
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "TC Number :" . $tc_no . " Has Been Used Under EMD Document : " . $emdid;
                    saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                    /* End */
                }
            } elseif ($secrytpe == "TD") {
                $attach_file = $_FILES['attach_file']['name'][$attacharray];
                $attacharray++;
                $td_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                $td_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                //echo "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id', '$secrytpe', '$td_no', '$td_amty', '$created_by', '$created_on', '1', '$attach_file')";
                $insrotd = mysqli_query($con, "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id', '$secrytpe', '$td_no', '$td_amty', '$created_by', '$created_on', '1', '$attach_file')");

                if (!$insrotd) {
                    echo "Database insert failed for TD: " . mysqli_error($con);
                } else {
                    /* Notification for td */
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
                    $last_id = $emd_insert_id;
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "TD Number :" . $td_no . " Has Been Used Under EMD Document : " . $emdid;
                    saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                    /* End */
                }
            } elseif ($secrytpe == "RTGS") {
                $attach_file = $_FILES['attach_file']['name'][$attacharray];
                $attacharray++;

                $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                //echo "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id', '$secrytpe', '$rtgs_no', '$rtgs_amt', '$created_by', '$created_on', '1', '$attach_file')";
                //exit;
                $insrotrtgs = mysqli_query($con, "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id', '$secrytpe', '$rtgs_no', '$rtgs_amt', '$created_by', '$created_on', '1', '$attach_file')");

                if (!$insrotrtgs) {
                    echo "Database insert failed for RTGS: " . mysqli_error($con);
                } else {
                    /* Notification for rtgs */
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
                    $last_id = $emd_insert_id;
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "RTGS Number :" . $rtgs_no . " Has Been Used Under EMD Document : " . $emdid;
                    saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                    /* End */
                }
            } elseif ($secrytpe == "Others") {
                $attach_file = $_FILES['attach_file']['name'][$attacharray];
                $attacharray++;

                $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                $insroth = mysqli_query($con, "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id', '$secrytpe', '$othr_no', '$othr_amt', '$created_by', '$created_on', '1', '$attach_file')");

                if (!$insroth) {
                    echo "Database insert failed for Others: " . mysqli_error($con);
                } else {
                    /* Notification for others */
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
                    $last_id = $emd_insert_id;
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "Other Document Number :" . $othr_no . " Has Been Used Under EMD Document : " . $emdid;
                    saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                    /* End */
                }
            }
            // }
        }

        $last_id = $emd_insert_id;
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
        $sub_sub_module2 = "ADD EMD";
        $module_dtls     = "finance/security/view_bg.php?id=" . $last_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
        // End

        if ($history_sql) {
            ///*******notification add*********///
            $menuurl = "finance/security/emd_processing/allemd.php";
            $menuid = getMenuById($con, $menuurl);
            $empid = $_SESSION['ERP_SESS_ID'];
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $reqamount = $_POST['emd_amnt'];
            $project_id = '';
            $subproj_id = '';
            $deptid = getdeptid($con, $sessionid);
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $status_type = "Added";
            $last_id = $emd_insert_id;
            $req_no = '';
            $approval_date = date("Y-m-d H:i:s");
            $notificationmsg = "EMD Number : EMD_" . $last_id . " of Amount RS " . $reqamount . " is created by :  " . $created_nm . " is Pending for approval in your side";
            saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
            echo "<script>alert('EMD Data Has Been Added Successfully')</script>";
            echo "<script>";
            echo "document.location='allemd.php'";
            echo "</script>";
        } else {
            echo "<script>alert('EMD Data Can't Be Added')</script>";
            echo "<script>";
            echo "document.location='allemd.php'";
            echo "</script>";
        }
    }
}

if (isset($_POST['upusrsbmt'])) { // Update

    $emd_id = $_GET['id'];

    $orgnstion = mysqli_real_escape_string($con, $_POST['orgnstion']);

    $emdpreprd_dt = mysqli_real_escape_string($con, $_POST['emdpreprd_dt']);

    $emdd_dt = mysqli_real_escape_string($con, $_POST['emdd_dt']);

    $emd_amnt = mysqli_real_escape_string($con, $_POST['emd_amnt']);

    $emd_tender_no = mysqli_real_escape_string($con, $_POST['emd_tender_no']);

    $dept_emd = mysqli_real_escape_string($con, $_POST['dept_emd']);

    $state_emd = mysqli_real_escape_string($con, $_POST['state_emd']);

    $totl_amnt = mysqli_real_escape_string($con, $_POST['totl_amnt']);

    $updtmn = mysqli_query($con, "UPDATE `fin_emddtls` SET `orgnstion`='$orgnstion',`emdpreprd_dt`='$emdpreprd_dt',`emdd_dt`='$emdd_dt',`emd_amnt`='$emd_amnt',`emd_tender_no`='$emd_tender_no',`dept_emd`='$dept_emd',`state_emd`='$state_emd',`totl_amnt`='$totl_amnt',`status`='0',`stage_no` = '0' WHERE `id`='$emd_id'");
    if ($updtmn) {
        $cnt = count($_POST['secrytpe']);
        for ($i = 0; $i < $cnt; $i++) {
            if ($_POST['secrytpe'][$i] != "") {
                $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
                $created_by = $_SESSION['ERP_SESS_ID'];
                $created_on = date('Y-m-d H:i:s');
                $emdid = "EMD_" . $emd_id;
                //fd section
                if ($_POST['secrytpe'][$i] == "FD") {
                    $field1['emd_id'] = $emd_id;
                    $field1['docno_emd'] = $_POST['doc_no'][$i];
                    $field1['secrytpe'] = $secrytpe;
                    $field1['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $field1['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                    $field1['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $field1['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                    $field1['created_by'] = $created_by;
                    $field1['created_on'] = $created_on;
                    $emd_fdinsert_id = $db->addRecordtoDatabase($field1, "fin_emdapndtls");
                    if ($emd_fdinsert_id > 0) {
                        $fdid = $_POST['doc_no'][$i]; //fd id
                        $fddetails = mysqli_query($con, "SELECT `id`, `fd_no`, `fd_amt`, `created_by` FROM `fin_fddtls` WHERE `id`='$fdid'");
                        $fddetai = mysqli_fetch_object($fddetails);
                        $emdamount = $_POST['emd_amnt']; //emd amount
                        $orgnstion = $_POST['orgnstion'];
                        $state = $_POST['state_emd'];
                        $dept = $_POST['dept_emd'];
                        $fdamount = $_POST['amtfd_emd'][$i];
                        $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                        $ramtfd_emd = $_POST['ramtfd_emd'][$i]; //not in used
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdid,'FD','" . $emd_id . "','EMD','" . $emdid . "','" . $emdamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $fdamount . "','" . $fdamt_usdg . "','" . $ramtfd_emd . "','" . $created_on . "','0')"); //insert to fd used table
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
                            $status_type = "Updated";
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "FD Number :" . $fddetai->fd_no . " Has Been updated Under EMD Document : " . $emdid;
                            saveNotice($con, $emd_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                            /* end */
                        }
                    }
                }
                //Bg section
                elseif ($_POST['secrytpe'][$i] == "BG") {
                    $field2['emd_id'] = $emd_id;
                    $field2['docno_emd'] = $_POST['doc_no'][$i];
                    $field2['secrytpe'] = "BG";
                    $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $field2['created_by'] = $created_by;
                    $field2['created_on'] = $created_on;
                    $emd_bginsert_id = $db->addRecordtoDatabase($field2, "fin_emdapndtls");
                    if ($emd_bginsert_id > 0) {
                        $bgid = $_POST['doc_no'][$i];
                        $secamount = $_POST['amtfd_emd'][$i];
                        $securityno = "EMD_" . $emd_id;
                        $bgdetails = mysqli_query($con, "SELECT `id`, `bgdoc_no`, `created_by` FROM `fin_bgdtls` WHERE `id`='$bgid'");
                        $bgdetai = mysqli_fetch_object($bgdetails);
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','" . $emd_id . "','EMD','" . $securityno . "','" . $secamount . "','','','','" . $bgdetai->bg_amnt . "','" . $bgdetai->bg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_bgdtls` SET `bg_used_status`='1' WHERE `id`='$bgid'");
                            $bgdtetaisl = mysqli_fetch_object($updtfde);
                            /* notification for bg*/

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
                            $status_type = "Updated";
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "BG Number :" . $bgdetai->bgdoc_no . " Has Been updated Under EMD Document : " . $emdid;
                            saveNotice($con, $emd_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                            /* end */
                        }
                    }
                } elseif ($_POST['secrytpe'][$i] == "DD") {
                    $ddfield['emd_id'] = $emd_id;
                    $ddfield['docno_emd'] = $_POST['doc_no'][$i];
                    $ddfield['secrytpe'] = $secrytpe;
                    $ddfield['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $ddfield['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                    $ddfield['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $ddfield['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                    $ddfield['created_by'] = $created_by;
                    $ddfield['created_on'] = $created_on;
                    $emd_ddinsert_id = $db->addRecordtoDatabase($ddfield, "fin_emdapndtls");
                    if ($emd_ddinsert_id > 0) {
                        $ddid = $_POST['doc_no'][$i];
                        $secamount = $_POST['amtfd_emd'][$i];
                        $securityno = "EMD_" . $emd_id;
                        $dddetails = mysqli_query($con, "SELECT `id`, `dd_no`, `created_by` FROM `fin_ddtls` WHERE `id`='$ddid'");
                        $dddetai = mysqli_fetch_object($dddetails);
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','" . $emd_id . "','EMD','" . $securityno . "','" . $secamount . "','','','','" . $dddetai->dd_amt . "','" . $dddetai->dd_amt . "','','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `dd_used_status`='1' WHERE `id`='$ddid'");
                            $dddtetaisl = mysqli_fetch_object($updtfde);
                            /* notification for dd*/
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
                            $status_type = "Updated";
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "DD Number :" . $dddetai->dd_no . " Has Been Updated Under EMD Document : " . $emdid;
                            saveNotice($con, $emd_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                            /* end */
                        }
                    }
                } elseif ($secrytpe == "TC") {
                    $tc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $tc_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $insrtc = mysqli_query($con, "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id','$secrytpe','$tc_no','$tc_amty','$created_by','$created_on','1','$attach_file')");

                    if (!$insrtc) {
                        echo "Database insert failed: " . mysqli_error($con);
                    } else {
                        /* Notification for tc */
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
                        $last_id = $emd_insert_id;
                        $req_no = '';
                        $approval_date = date("Y-m-d H:i:s");
                        $notificationmsg = "TC Number :" . $tc_no . " Has Been Used Under EMD Document : " . $emdid;
                        saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                        /* End */
                    }
                } elseif ($secrytpe == "TD") {
                    $td_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $td_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $insrotd = mysqli_query($con, "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id', '$secrytpe', '$td_no', '$td_amty', '$created_by', '$created_on', '1', '$attach_file')");

                    if (!$insrotd) {
                        echo "Database insert failed for TD: " . mysqli_error($con);
                    } else {
                        /* Notification for td */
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
                        $last_id = $emd_insert_id;
                        $req_no = '';
                        $approval_date = date("Y-m-d H:i:s");
                        $notificationmsg = "TD Number :" . $td_no . " Has Been Used Under EMD Document : " . $emdid;
                        saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                        /* End */
                    }
                } elseif ($secrytpe == "RTGS") {
                    $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $insrotrtgs = mysqli_query($con, "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id', '$secrytpe', '$rtgs_no', '$rtgs_amt', '$created_by', '$created_on', '1', '$attach_file')");

                    if (!$insrotrtgs) {
                        echo "Database insert failed for RTGS: " . mysqli_error($con);
                    } else {
                        /* Notification for rtgs */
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
                        $last_id = $emd_insert_id;
                        $req_no = '';
                        $approval_date = date("Y-m-d H:i:s");
                        $notificationmsg = "RTGS Number :" . $rtgs_no . " Has Been Used Under EMD Document : " . $emdid;
                        saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                        /* End */
                    }
                } elseif ($secrytpe == "Others") {
                    $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $insroth = mysqli_query($con, "INSERT INTO `fin_emdapndtls`(`emd_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$emd_insert_id', '$secrytpe', '$othr_no', '$othr_amt', '$created_by', '$created_on', '1', '$attach_file')");

                    if (!$insroth) {
                        echo "Database insert failed for Others: " . mysqli_error($con);
                    } else {
                        /* Notification for others */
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
                        $last_id = $emd_insert_id;
                        $req_no = '';
                        $approval_date = date("Y-m-d H:i:s");
                        $notificationmsg = "Other Document Number :" . $othr_no . " Has Been Used Under EMD Document : " . $emdid;
                        saveNotice($con, $emd_insert_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
                        /* End */
                    }
                }
            }
        }
        $last_id = $_GET['id'];
        // All Activity Details Santosh
        $sts_dtls        = "Updated";
        $sub_sub_module2 = "Update EMD";
        $module_dtls     = "finance/security/emd_processing/viewemd.php?id=" . $last_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
        // End
        $message = "EMD Number : EMD_" . $last_id . " Has Been Updated Successfully";
        $hold_days = "0";
        $hold_end_date = "0000-00-00";
        $remark =  "Request Updated";
        $stage_no = "0";
        $check_status = "0";
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $history_query = "INSERT INTO `fin_emd_enquiry_msgs`(`emd_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `created_by`, `remarks`, `stage_no`,  `check_status`, `ip_address`) VALUES ('$last_id', '$message', '$hold_days', '$created_on', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$check_status', '$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_sql) {
            ///*******notification add*********///
            $menuurl = "finance/security/emd_processing/allemd.php";
            $menuid = getMenuById($con, $menuurl);
            $empid = $_SESSION['ERP_SESS_ID'];
            $dept_id = getdeptid($con, $empid);
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $stage_no = '0';
            $status = '0';
            $reqamount = $_POST['emd_amnt'];
            $project_id = '';
            $subproj_id = '';
            $req_no = '';
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            $status_type = "Updated";
            $approval_date = date("Y-m-d H:i:s");
            $notificationmsg = "EMD Number : EMD_" . $last_id . " of Amount RS " . $reqamount . " is updated by :  " . $created_nm . " and is pending for Approval in your side";
            saveNotice($con, $last_id, "EMD", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $empid, $approval_date);
            echo "<script>alert('EMD Data Has Been Updated Successfully');</script>";
            echo "<script>document.location='allemd.php';</script>";
        }
    } else {
        echo "<script>alert('EMD Data Can't Be Updated')</script>";
        echo "<script>";
        echo "document.location='allemd.php'";
        echo "</script>";
    }
}


if (isset($_GET['id'])) {

    $emd_id = $_GET['id'];

    $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emd_id'");

    $row = mysqli_fetch_object($sqlctqu);
}
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                <div class="panel tabbed-panel panel-info">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder"><?php if (isset($_GET['id'])) {
                                                                    echo "Update EMD";
                                                                } else {
                                                                    echo "Add EMD";
                                                                } ?></h4>

                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <?php if (isset($msg)) {
                                    echo "<b style=color:#2e5f77;>" . $msg . "</b>";
                                    echo "<br>";
                                } ?>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
                            <div class="list_icon text-right">
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="row">
                            <!-- Body Starts Here -->
                            <?php if (isset($msg)) {
                                echo "<p style=color:#33D15B;>" . $msg . "</p>";
                            } ?>
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="orgnstion">Organisation</label>
                                                    <select name="orgnstion" id="orgnstion" class="form-control select2">
                                                        <?php
                                                        if (isset($_GET['id'])) {

                                                            if ($row->orgnstion != 0) {

                                                                $getbc = mysqli_query($con, "SELECT `id`, `status`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`='$row->orgnstion' ORDER BY `id` DESC");

                                                                $fthbc = mysqli_fetch_object($getbc);

                                                                echo '<option value="' . $fthbc->id . '">' . $fthbc->organisation . '</option>';
                                                            }
                                                        }

                                                        ?>
                                                        <option value="">---Select---</option>
                                                        <?php
                                                        $sqlforg = mysqli_query($con, "SELECT `id`, `status`, `organisation` FROM `prj_organisation` WHERE `status`='1' ORDER BY `id` DESC");

                                                        while ($fthorg = mysqli_fetch_object($sqlforg)) {

                                                            echo "<option value='$fthorg->id'>" . $fthorg->organisation . "</option>";
                                                        }

                                                        ?>
                                                    </select>
                                                    <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 10px;" id="orgmsg"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="preprd_by">Prepared By</label>
                                                    <input type="text" name="preprd_by" id="preprd_by" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        $prdby = $row->created_by;
                                                                                                                                        $slctpby = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$prdby'");
                                                                                                                                        $fetflnm = mysqli_fetch_object($slctpby);
                                                                                                                                        echo $fetflnm->fullname;
                                                                                                                                    } else {
                                                                                                                                        echo  $_SESSION['ERP_SESS_FULLNAME'];
                                                                                                                                    } ?>" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="emdpreprd_dt">Prepared Date</label>
                                                    <input type="text" name="emdpreprd_dt" id="emdpreprd_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $row->emdpreprd_dt;
                                                                                                                                                                    } else {
                                                                                                                                                                        echo date('Y-m-d');
                                                                                                                                                                    } ?>" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="emdd_dt">Date</label>
                                                    <div class='input-group date' id='datetimepicker3'>
                                                        <input type="text" name="emdd_dt" id="emdd_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $row->emdd_dt;
                                                                                                                                                            } ?>" autocomplete="off">
                                                        <span class="input-group-addon">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-12" id="errordate" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="datemsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="emd_amnt">EMD Amount</label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                        <input type="text" name="emd_amnt" id="emd_amnt" class="form-control" placeholder="Amount" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $row->emd_amnt;
                                                                                                                                                            } ?>" autocomplete="off" onkeypress="return isNumber(event)">
                                                    </div>
                                                    <div class="col-md-12" id="erroremd" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="emdmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group">
                                                    <label for="orgnstion">Tender Number</label>
                                                    <select name="emd_tender_no" id="emd_tender_no" class="form-control select2">
                                                        <?php
                                                        if (isset($_GET['id'])) {
                                                            if ($row->emd_tender_no != 0) {
                                                                $getbc = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `id`='$row->emd_tender_no' ORDER BY `id` DESC");
                                                                $fthbc = mysqli_fetch_object($getbc);
                                                                echo '<option value="' . $fthbc->id . '">' . $fthbc->tndrnum . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                        <option value="">---Select---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT * FROM `tend_searching`WHERE 1=1 ORDER BY `id` DESC");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo "<option value='$fetch->id'>" . $fetch->tndrnum . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="col-md-12" id="errortenderno" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="tendernomsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="tender_code">Tender Code</label>
                                                    <input type="text" id="tender_code" class="form-control" value="" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="state_emd">Tender ID</label>
                                                    <input type="text" id="tender_id" class="form-control" value="" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="dept_work_location">Work Location: </label>
                                                    <input type="text" id="wrkloct" class="form-control" value="" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="dept_emd">Department</label>
                                                    <?php
                                                    if (isset($_GET['id'])) {

                                                        $getbc = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$row->dept_emd'");

                                                        $departments = mysqli_fetch_object($getbc);

                                                    ?>
                                                        <input type="text" id="dept_emds" class="form-control" placeholder="Enter Department" value="<?php if (!empty($departments->department)) {
                                                                                                                                                            echo $departments->department;
                                                                                                                                                        } ?>" autocomplete="off" readonly>
                                                        <input type="hidden" name="dept_emd" id="dept_emd" value="<?php echo $row->dept_emd; ?>">
                                                    <?php } else { ?>
                                                        <input type="hidden" name="dept_emd" id="dept_emd">
                                                        <input type="text" id="dept_emds" class="form-control" placeholder="Enter Department" value="" autocomplete="off" readonly>
                                                    <?php } ?>
                                                    <div class="col-md-12" id="errordeptemd" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="deptemdmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="state_emd">State</label>
                                                    <?php
                                                    if (isset($_GET['id'])) {

                                                        $getstate = mysqli_query($con, "SELECT `id`,sname FROM `prj_state` WHERE `id`='$row->state_emd'");

                                                        $statename = mysqli_fetch_object($getstate);

                                                    ?>
                                                        <input type="hidden" name="state_emd" id="state_emd" value="<?php if (!empty($statename)) {
                                                                                                                        echo $statename->id;
                                                                                                                    } ?>">
                                                        <input type="text" id="state_emdv" class="form-control" placeholder="Enter State" value="<?php if (!empty($statename)) {
                                                                                                                                                        echo $statename->sname;
                                                                                                                                                    } ?>" autocomplete="off" readonly>
                                                    <?php } else { ?>
                                                        <input type="hidden" name="state_emd" id="state_emd" value="">
                                                        <input type="text" id="state_emdv" class="form-control" placeholder="Enter State" value="" autocomplete="off" readonly>
                                                    <?php } ?>
                                                    <div class="col-md-12" id="errorstateemd" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="stateemdmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <?php if (!isset($_GET['id'])) { ?>
                                                <div class="col-lg-3" id="hdslct">
                                                    <div class="form-group">
                                                        <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                                                        <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe select2">
                                                            <option value="">---Select---</option>
                                                            <option value="FD">FD</option>
                                                            <option value="BG">BG</option>
                                                            <option value="DD">DD</option>
                                                            <option value="TC">TC</option>
                                                            <option value="TD">TD</option>
                                                            <option value="RTGS">RTGS</option>
                                                            <option value="Others">Others</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="secmsg"></strong>
                                                    </div>
                                                </div>
                                                <div class="addDetails" id="addDetails">
                                                    <div>
                                                        <div class="form-group">
                                                            <label for="" style="font-size: 10px; font-weight: 700;">Add</label>
                                                            <div id="Addfdtls">
                                                                <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="getdetails" class="getdetails"></div>
                                                    <div class="col-md-12" id="errortype" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="typemsg"></strong>
                                                    </div>
                                                    <div class="col-md-12" id="errorattach_file" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="attach_filemsg"></strong>
                                                    </div>
                                                </div>
                                                <!-- edit section -->
                                                <?php } else if (isset($_GET['id'])) {
                                                $emdid = $_GET['id'];

                                                $sqlbgapd = mysqli_query($con, "SELECT x.*, y.* FROM `fin_emddtls` x, `fin_emdapndtls` y WHERE x.`id`= y.`emd_id` AND y.`emd_id` ='$emdid'");

                                                $count_bg = mysqli_num_rows($sqlbgapd);

                                                if ($count_bg > 0) {

                                                    $x = 1;

                                                    while ($getbgapv = mysqli_fetch_array($sqlbgapd)) {

                                                ?>
                                                        <div class="col-lg-12">
                                                            <div class="table-responsive">
                                                                <?php if ($getbgapv['secrytpe'] == 'FD') {
                                                                    $organisation = $getbgapv['orgnstion'];
                                                                    $fdno_emd = $getbgapv['docno_emd'];
                                                                    $sqs = mysqli_query($con, "SELECT `fd_no`, `id`, `fd_attch` FROM `fin_fddtls` WHERE `id`='$fdno_emd'") or die(mysqli_error($con));
                                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                                        $name = $details['fd_no'];
                                                                        $amount = $getbgapv['amtfd_emd'];
                                                                        $ramtfd_emd = $getbgapv['ramtfd_emd'];
                                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                                ?>
                                                                        <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                            <tr>
                                                                                <th>FD Doc No</th>
                                                                                <th>Amount</th>
                                                                                <th>Actual Remaining Amt</th>
                                                                                <th>Used Amount</th>
                                                                                <th>Expiry Date</th>
                                                                                <th>Bank Name</th>
                                                                                <th>Bank Ifsc</th>
                                                                                <th>Status</th>
                                                                                <th>Attach</th>
                                                                                <!-- <th width="8%">Action</th> -->
                                                                            </tr>
                                                                            <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                                <td>
                                                                                    <div class="loadsub1">
                                                                                        <input class="form-control" value="<?php echo $name; ?>" readonly>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv['id']; ?>" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="ramtfd_emd[]" readonly class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" class="form-control tolval" placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $details['fdexpr_date']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Bank Name" readonly value="<?php echo $details['fd_banknm']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control" placeholder="Bank IFSC" readonly value="<?php echo $details['bank_ifsc']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="status[]" id="status" class="form-control" placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="fdattach_file[]" id="attach_file" class="form-control" placeholder="Attach File" readonly value="<?php echo $details['fd_attch']; ?>">

                                                                                        <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" value="<?php echo $details['fd_attch']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <!--<td>
                                                                                    <div>
                                                                                        <button class="btn btn-danger" onclick="deletedata('<?php //echo $_GET['id']; 
                                                                                                                                            ?>','<?php //echo $getbgapv['id'];
                                                                                                                                                    ?>','FD','<?php //echo $getbgapv['docno_emd'];
                                                                                                                                                                ?>','<?php //echo $usedamt;
                                                                                                                                                                        ?>');" style="margin-top: 22px;">X</button>
                                                                                    </div>
                                                                                </td>-->
                                                                            </tr>
                                                                        </table>
                                                                <?php }
                                                                } ?>
                                                                <?php if ($getbgapv['secrytpe'] == 'BG') {
                                                                    $organisation = $getbgapv['orgnstion'];

                                                                    $bgno_emd = $getbgapv['docno_emd'];

                                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'") or die(mysqli_error($con));
                                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                                        $name = $details['bgdoc_no'];
                                                                        $amount = $getbgapv['amtfd_emd'];
                                                                        $ramtfd_emd = 0.00;
                                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                                        $id = $details['id'];
                                                                    }

                                                                ?>
                                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th width="11%">BG Doc No</th>
                                                                            <th width="11%">Amount</th>
                                                                            <th width="11%">Actual Remaining Amt</th>
                                                                            <th width="5%">Used Amount</th>
                                                                            <th width="8%">Expiry Date</th>
                                                                            <th width="8%">Bank Name</th>
                                                                            <th width="9%">Status</th>
                                                                            <th width="8%">Attach</th>
                                                                            <!--  <th width="8%">Action</th> -->
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div class="loadsub1">
                                                                                    <input class="form-control" value="<?php echo $name; ?>" readonly>
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv['id']; ?>" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $getbgapv['expiry_date']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Bank Name" readonly value="<?php echo $getbgapv['bnknm']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="status[]" id="status<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="bg_attch[]" id="bg_attch" class="form-control" placeholder="Attach File" readonly value="<?php echo $details['attach_file']; ?>">
                                                                                    <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" value="<?php echo $details['fd_attch']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <!-- <td>
                                                <div>
                                                    <button class="btn btn-danger" onclick="deletedata('<?php //echo $_GET['id']; 
                                                                                                        ?>','<?php //echo $getbgapv['id'];
                                                                                                                ?>','BG','','<?php //echo $amount;
                                                                                                                                ?>');" style="margin-top: 22px;">X</button>
                                                </div>
                                            </td> -->
                                                                        </tr>
                                                                    </table>
                                                                <?php } ?>
                                                                <?php if ($getbgapv['secrytpe'] == 'DD') {
                                                                    $organisation = $getbgapv['orgnstion'];
                                                                    $ddno_emd = $getbgapv['docno_emd'];
                                                                    $sqs = mysqli_query($con, "SELECT `id`, `dd_no`, `dd_amt`, `ddexpr_date`, `dd_banknm` FROM `fin_ddtls` WHERE `id`='$ddno_emd'") or die(mysqli_error($con));
                                                                    while ($dddetails = mysqli_fetch_array($sqs)) {
                                                                        $name = $dddetails['dd_no'];
                                                                        $amount = $dddetails['dd_amt'];
                                                                        $usedamt = $dddetails['dd_amt'];
                                                                        $expirydate = $dddetails['ddexpr_date'];
                                                                        $id = $details['id'];
                                                                        $dd_banknm = $dddetails['dd_banknm'];
                                                                    }

                                                                ?>
                                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th>DD Doc No</th>
                                                                            <th>Amount</th>
                                                                            <th>Used Amount</th>
                                                                            <th>Expiry Date</th>
                                                                            <th>Bank Name</th>
                                                                            <!-- <th width="8%">Attach</th> -->
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div class="loadsub1">
                                                                                    <input class="form-control" readonly value="<?php echo $name; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" readonly value="<?php echo $amount; ?>" class="form-control detailsamt" required placeholder="Amount" value="">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" placeholder="Amount Used" autocomplete="off" value="<?php echo $usedamt; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" readonly value="<?php echo $expirydate; ?>" class="form-control" placeholder="Expiry Date" autocomplete="off">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" value="<?php echo $dd_banknm; ?>" class="form-control" placeholder="Bank Name" autocomplete="off" readonly>

                                                                                    <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" value="<?php echo $details['fd_attch']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <!--<td>
                                                                                <div>
                                                                                    <button class="btn btn-danger" onclick="deletedata('<?php //echo $_GET['id']; 
                                                                                                                                        ?>','<?php //echo $getbgapv['id'];
                                                                                                                                                ?>','BG','','<?php //echo $amount;
                                                                                                                                                                ?>');" style="margin-top: 22px;">X</button>
                                                                                </div>
                                                                            </td>-->
                                                                        </tr>
                                                                    </table>
                                                                <?php } ?>
                                                                <?php
                                                                if (in_array($getbgapv['secrytpe'], ['TD', 'TC', 'RTGS', 'Others'])) {
                                                                    $scrtyqry = "SELECT x.*, y.* FROM `fin_emddtls` x, `fin_emdapndtls` y WHERE x.`id`= y.`emd_id` AND y.status = '1' AND y.`emd_id` ='$emdid'";
                                                                    $scrtyResult = mysqli_query($con, $scrtyqry);
                                                                    $count_tctdrtgs = mysqli_num_rows($scrtyResult);

                                                                    if ($count_tctdrtgs > 0) {
                                                                        while ($getscrtydtls = mysqli_fetch_array($scrtyResult)) {
                                                                            // Determine the document name based on the security type
                                                                            $docname = $getscrtydtls['secrytpe'];
                                                                ?>
                                                                            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                                <tr>
                                                                                    <th><?php echo $docname; ?> Doc No</th>
                                                                                    <th>Amount</th>
                                                                                    <th width="28%">Attach</th>
                                                                                </tr>
                                                                                <tr id="loadalldeatils<?php echo $getscrtydtls['id']; ?>">
                                                                                    <td>
                                                                                        <div>
                                                                                            <!-- Display document number -->
                                                                                            <input type="text" class="form-control detailsamt" readonly placeholder="Document Number" value="<?php echo isset($getscrtydtls['docno_emd']) ? $getscrtydtls['docno_emd'] : ''; ?>">
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div>
                                                                                            <!-- Display actual amount -->
                                                                                            <input type="text" class="form-control tolval" placeholder="Actual Amount" value="<?php echo isset($getscrtydtls['amtfd_emd']) ? $getscrtydtls['amtfd_emd'] : ''; ?>">
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div>
                                                                                            <!-- File input for attachment -->
                                                                                            <input type="file" name="attach_file[]" id="attach_file1" class="form-control attchfl" placeholder="Attach File" autocomplete="off">

                                                                                            <!-- Display link to existing file if available -->
                                                                                            <?php if (!empty($getscrtydtls['attach_file'])) { ?>
                                                                                                <br>
                                                                                                <span><a href="../uploads/<?php echo $getscrtydtls['attach_file']; ?>" target="_blank"><?php echo $getscrtydtls['attach_file']; ?></a></span>

                                                                                            <?php } ?>
                                                                                            <div class="col-md-12" id="errorattach_file" style="display:none;" align="center">
                                                                                                <strong style="color:red;font-size: 11px;" id="attach_filemsg"></strong>
                                                                                            </div>
                                                                                        </div>

                                                                                    </td>
                                                                                </tr>
                                                                            </table>
                                                                <?php
                                                                        } // End while loop
                                                                    } // End if ($count_tctdrtgs > 0)
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                <?php }
                                                } ?>
                                                <div class="col-lg-3" id="hdslct">
                                                    <div class="form-group">
                                                        <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                                                        <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe">
                                                            <option value="">---Select---</option>
                                                            <option value="FD">FD</option>
                                                            <option value="BG">BG</option>
                                                            <option value="DD">DD</option>
                                                            <option value="TC">TC</option>
                                                            <option value="TD">TD</option>
                                                            <option value="RTGS">RTGS</option>
                                                            <option value="Others">Others</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="secmsg"></strong>
                                                    </div>
                                                </div>
                                                <div class="addDetails" id="addDetails">
                                                    <div>
                                                        <div class="form-group">
                                                            <label for="" style="font-size: 10px; font-weight:700;">Add</label>
                                                            <div id="Addfdtls">
                                                                <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="getdetails" class="getdetails"></div>
                                                    <div class="col-md-12" id="errortype" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 11px;" id="typemsg"></strong>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 float-right">
                                                <div class="form-group">
                                                    <label for="totl_amnt">Total Amount</label>
                                                    <input type="text" name="totl_amnt" id="totl_amnt" value="<?php if (isset($_GET['id'])) {
                                                                                                                    echo $row->totl_amnt;
                                                                                                                } ?>" class="form-control totl_amnt" placeholder="Total Amount" readonly>
                                                    <div class="col-md-12" id="errortotlamnt" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="totlamntmsg"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "upusrsbmt";
                                                                } else {
                                                                    echo "usrsbmt";
                                                                } ?>" id="<?php if (isset($_GET['id'])) {
                                                                                echo "upusrsbmt";
                                                                            } else {
                                                                                echo "usrsbmt";
                                                                            } ?>" value="<?php if (isset($_GET['id'])) {
                                                                                                echo "UPDATE";
                                                                                            } else {
                                                                                                echo "Submit";
                                                                                            } ?>" class="btn btn-success mr-2 mb-2" style="float:right;">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<!-- /#wrapper -->
<script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 20; //Maximum input boxes allowed
        var wrapper = $(".addDetails"); //Fields wrapper
        var add_button = $(".Addfdtls"); //Add button ID
        var x = 1; //initlal text box count
        var a = 1;
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            var secrytpe = $("#secrytpe").val();
            var orgnstion = $("#orgnstion").val();
            if (orgnstion != '' && secrytpe != '') {
                if (x < max_fields) { //max input box allowed
                    x++; //text box increment
                    a++;
                    $(wrapper).append('<div class="col-lg-12" id="append" style="padding:5px;"><div class="col-lg-3" id="hdslct"><div class="form-group"><label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label><select name="secrytpe[]" id="secrytpe' + x + '" data-id="' + x + '" class="form-control secrytpe"><option value="">---Select---</option><option value="FD">FD</option><option value="BG">BG</option><option value="DD">DD</option><option value="TC">TC</option><option value="TD">TD</option><option value="RTGS">RTGS</option><option value="Others">Others</option></select></div></div><button class="btn btn-danger remove_crdgn"  style="margin-top: 22px;" id="' + a + '" >X</button><div id="getdetails' + x + '" ></div></div>');
                    $(".secrytpe").change(function() {
                        var b = $(this).data('id');
                        var secrytpe = $("#secrytpe" + b).val();
                        if (secrytpe != "" && orgnstion != "") {
                            $('#getdetails' + b).load('getsecurity_details.php?secrytpe=' + secrytpe + '&id=' + b + '&organisation=' + orgnstion).fadeIn('fast');
                        }
                    });
                } else {
                    alert('Maximum ' + max_fields + ' security are allowed.');
                }
            } else if (orgnstion == '') {

                $("#orgmsg").html("! Please Select Organization");

                $("#errororg").show().delay(2000).fadeOut();

                $('#orgnstion').css("border", "1px solid #ec1313");

                $('#orgnstion').focus();

                $("#secrytpe").val('');

            } else if (secrytpe == '' || secrytpe == 'null') {

                $("#secmsg").html("! Please Select Security Type");

                $("#errorsec").show().delay(2000).fadeOut();

                $('#secrytpe').css("border", "1px solid #ec1313");

                $('#secrytpe').focus();
            }

            var a = 1;
            $(wrapper).on("click", ".remove_crdgn", function(e) {

                e.preventDefault();

                var id = parseInt($(this).attr('id'));

                $(this).parent('#append').remove();
                x--;
                a--;
            });

        });
        // on security change
        $(".secrytpe").change(function() {
            var secrytpe = $("#secrytpe").val();
            var orgnstion = $("#orgnstion").val();
            if (secrytpe != "" && orgnstion != "") {
                $('.getdetails').load('getsecurity_details.php?secrytpe=' + secrytpe + '&id=' + 1 + '&organisation=' + orgnstion).fadeIn('fast');
            } else if (secrytpe == "" || orgnstion == "") {
                $("#orgmsg").html("! Please Select Organization");
                $("#errororg").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            }
        });
    });

    function deletedata(emdid, val, type, typeid, amt) {
        var totalamt = $('#totl_amnt').val();
        var parameter = 'deleteemdaction';
        var amt = amt;
        var restamt = parseInt(totalamt) - parseInt(amt);
        if (confirm('Are you sure you want to remove this record ?')) {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/security/emd_processing/getajaxfile_dtl.php",
                data: {
                    emdid: emdid,
                    val: val,
                    type: type,
                    typeid: typeid,
                    parameter: parameter,
                    amt: amt
                },
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        alert("Remove Successfully");
                        $('#totl_amnt').val(restamt);
                        window.location.reload();
                    } else if (data == 2) {
                        alert("Please Try Again");
                    }
                }
            });
        }
    }
</script>
<script>
    $(document).ready(function() {
        var sum = 0;
        $(".tolval").each(function() {
            if (!isNaN(this.value) && this.value.length != 0) {

                sum += parseFloat(this.value);
            }
        });
        document.getElementById('totl_amnt').value = sum;
    });

    function docnochangefunc(docid, sectype, rowid, organisation) {
        $('.loadaptbl').load('getothersdetails.php?docid=' + docid + '&sectype=' + sectype + '&rowid=' + rowid + '&organisation=' + organisation).fadeIn('fast');
    }
</script>