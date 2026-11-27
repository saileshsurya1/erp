<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
// All Activity Details Santosh
include_once("../../../erp_reports/all_activity/function.php");
$module          = "Finance";
$sub_module      = "All Security Type";
$sub_sub_module  = "CPBG";
// End
?>

<title><?php if (isset($_GET['id'])) {
            echo "Update CPBG :";
        } else {
            echo "CPBG Details :";
        } ?> : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
<?php
if (isset($_POST['cpbgsbmt'])) { //Submit
    $field['orgnstion'] = mysqli_real_escape_string($con, $_POST['orgnstion']); //organisation
    $field['cpbgpreprd_dt'] = mysqli_real_escape_string($con, $_POST['cpbgpreprd_dt']); //cpbg prepare date
    $field['cpbgd_dt'] = mysqli_real_escape_string($con, $_POST['cpbgd_dt']); //cpbg end date
    $field['cpbg_amnt'] = mysqli_real_escape_string($con, $_POST['cpbg_amnt']); //cpbg amount
    $field['cpbg_tender_no'] = mysqli_real_escape_string($con, $_POST['cpbg_tender_no']); //cpbg  tender name
    $field['dept_cpbg'] = mysqli_real_escape_string($con, $_POST['dept_cpbg']); //cpbg  dept name
    $field['state_cpbg'] = mysqli_real_escape_string($con, $_POST['state_cpbg']); //cpbg  state name
    $field['totl_amnt'] = mysqli_real_escape_string($con, $_POST['totl_amnt']); //cpbg  total amount
    $field['return_dt'] = mysqli_real_escape_string($con, $_POST['return_dt']); //cpbg  total amount
    $field['created_by'] = $_SESSION['ERP_SESS_ID'];
    $field['created_on'] = date('Y-m-d H:i:s');
    $field['stage_no'] = "0";
    $field['status'] = "0";
    $field['cpbg_used_status'] = "0";
    $tcCount = '';
    $tdCount = '';
    $rtgsCount = '';
    $othrsCount = '';
    $cpbg_insert_id = $db->addRecordtoDatabase($field, "fin_cpbgdtls");
    if ($cpbg_insert_id > 0) {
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
            if ($_POST['secrytpe'][$i] != "") {
                $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
                $created_by = $_SESSION['ERP_SESS_ID'];
                $created_on = date('Y-m-d H:i:s');
                $cpbgid = "CPBG_" . $cpbg_insert_id;
                //fd section
                if ($_POST['secrytpe'][$i] == "FD") {
                    $cpbg_id = $cpbg_insert_id;
                    $docno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $amtfd_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                    $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $ramtfd_emd = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);
                    $avl_remnfd_amt = $ramtfd_emd - $fdamt_usdg;
                    $fd_query = "SELECT `fd_attch` FROM `fin_fddtls` WHERE `id` = '$docno_emd'";
                    $fd_result = mysqli_query($con, $fd_query);
                    $fd_data = mysqli_fetch_assoc($fd_result);
                    $fd_attachment = $fd_data['fd_attch'];
                    $cpbg_fdinsert_id = mysqli_query($con, "INSERT INTO `fin_cpbgapndtls` (`cpbg_id`,`docno_emd`,`secrytpe`,`amtfd_emd`,`avl_remnfd_amt`,`fdamt_usdg`,`ramtfd_emd`,`created_by`,`created_on`, `attach_file`) VALUES ('$cpbg_id', '$docno_emd', '$secrytpe', '$amtfd_emd', '$avl_remnfd_amt', '$fdamt_usdg', '$ramtfd_emd', '$created_by', '$created_on', '$fd_attachment')");
                    if ($cpbg_fdinsert_id > 0) {
                        $fdid = $_POST['doc_no'][$i]; //fd id
                        $fddetails = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdid'");
                        $fddetai = mysqli_fetch_object($fddetails);
                        $emdamount = mysqli_real_escape_string($con, $_POST['cpbg_amnt']); //emd amount
                        $orgnstion = mysqli_real_escape_string($con, $_POST['orgnstion']);
                        $state = mysqli_real_escape_string($con, $_POST['state_cpbg']);
                        $dept = mysqli_real_escape_string($con, $_POST['dept_cpbg']);
                        $fdamount = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                        $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        $ramtfd_emd = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]); //not in used
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdid,'FD','" . $cpbg_fdinsert_id . "','CPBG','" . $cpbgid . "','" . $emdamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $bgdetai->bg_amnt . "','" . $fdamt_usdg . "','" . $ramtfd_emd . "','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_fd_useddetail` WHERE `fd_id`='$fdid' and `status` != '2'");
                            $rmnvl = mysqli_fetch_object($slctqrmn);
                            $fdusdamt = $rmnvl->fd_usedamt;
                            $strrmn = $fddetai->fd_amt - $fdusdamt;
                            $updtfde = mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='" . $fdusdamt . "',`remaingfd_amt`='$strrmn' WHERE `id`='$fdid'");
                        }
                    }
                }
                //Bg section
                elseif ($_POST['secrytpe'][$i] == "BG") {
                    $bgid = $_POST['doc_no'][$i]; //Bg id 
                    //echo "<script>alert($bgid)</script>";
                    $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$bgid'");
                    $bgdetails = mysqli_num_rows($bgdetails);
                    //echo "<script>alert($row33s)</script>";
                    //if (mysqli_num_rows($bgdetails) > 0) {
                    // while ($bgdetai = mysqli_fetch_object($bgdetails)) {
                    $cpbg_id = $cpbg_insert_id;
                    $docno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $amtfd_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                    $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $ramtfd_emd = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);
                    $avl_remnfd_amt = $ramtfd_emd - $fdamt_usdg;
                    $cpbg_bginsert_id = mysqli_query($con, "INSERT INTO `fin_cpbgapndtls`(`cpbg_id`,`docno_emd`,`secrytpe`,`amtfd_emd`,`avl_remnfd_amt`,`fdamt_usdg`,`ramtfd_emd`,`created_by`,`created_on`) VALUES ('$cpbg_id', '$docno_emd', '$secrytpe', '$amtfd_emd', '$avl_remnfd_amt', '$fdamt_usdg', '$ramtfd_emd', '$created_by', '$created_on')");
                    if ($cpbg_bginsert_id > 0) {
                        $bgdetailstables = mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='3' WHERE `bg_id`='$bgid'");

                        $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
                        $bgdetai = mysqli_fetch_object($bgdetails);
                        $rmngfdamnt = $bgdetai->remaingbg_amt;
                        $bgtable = mysqli_query($con, "UPDATE `fin_bgdtls` SET `bg_used_status`='1' WHERE `id`='$bgid'");

                        $cpbgid = $_GET['id'];
                        $cpbgtbl = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `id`='$cpbgid'");
                        $cpbgdtl = mysqli_fetch_object($cpbgtbl);
                        $secamount = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                        $securityno = "CPBG_" . $cpbg_insert_id;
                        $orgnstion = mysqli_real_escape_string($con, $_POST['orgnstion']);
                        $state = mysqli_real_escape_string($con, $_POST['state_cpbg']);
                        $dept = mysqli_real_escape_string($con, $_POST['dept_cpbg']);
                        $cpbg_amnt = mysqli_real_escape_string($con, $_POST['cpbg_amnt']);
                        // $rmng_amnt = $remaing_fdamt - $cpbg_amnt;
                        $ifbgusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','" . $cpbg_insert_id . "','CPBG','" . $securityno . "','" . $secamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $cpbgdtl->amtfd_emd . "','" . $cpbg_amnt . "','" . $rmngfdamnt . "','" . $created_on . "','0')"); //insert to bg used table
                        $lstinst_id = mysqli_insert_id($con);
                        if ($ifbgusd) {
                            $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_bg_useddetail` WHERE `bg_id`='$lstinst_id' and `status` != '2'");
                            $rmnvl = mysqli_fetch_object($slctqrmn);
                            $fdusdamt = $rmnvl->fd_usedamt;
                            $fdamnt = $cpbgdtl->amtfd_emd;
                            $strrmn = $fdamnt - $fdusdamt;
                            $updtfde = mysqli_query($con, "UPDATE `fin_bgdtls` SET `remaingbg_amt`='$strrmn' WHERE `id`='$lstinst_id'");
                            //}
                        }
                    }
                }
                //Emd Section
                elseif ($_POST['secrytpe'][$i] == "EMD") {
                    $emd_id = $_POST['doc_no'][$i]; //Bg id 
                    $emddetails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$emd_id'");
                    if (mysqli_num_rows($emddetails) > 0) {
                        //while ($emddetai = mysqli_fetch_object($emddetails)) {
                        $cpbg_id = $cpbg_insert_id;
                        $docno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $amtfd_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                        $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        $ramtfd_emd = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);
                        $avl_remnfd_amt = $ramtfd_emd - $fdamt_usdg;
                        $cpbg_emdinsert_id = mysqli_query($con, "INSERT INTO `fin_cpbgapndtls`(`cpbg_id`,`docno_emd`,`secrytpe`,`amtfd_emd`,`avl_remnfd_amt`,`fdamt_usdg`,`ramtfd_emd`,`created_by`,`created_on`) VALUES ('$cpbg_id', '$docno_emd', '$secrytpe', '$amtfd_emd', '$avl_remnfd_amt', '$fdamt_usdg', '$ramtfd_emd', '$created_by', '$created_on')");
                        // }
                        if ($cpbg_emdinsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='3' WHERE `emd_id`='$emd_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_emddtls` SET `emd_used_status`='1' WHERE `id`='$emd_id'");
                            $emddetails = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emd_id'");
                            $emddetai = mysqli_fetch_object($emddetails);
                            $secamount = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                            $securityno = "CPBG_" . $cpbg_insert_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_emd_useddetail`(`emd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($emd_id,'BG','" . $cpbg_insert_id . "','CPBG','" . $securityno . "','" . $secamount . "','','','','" . $emddetai->emd_amnt . "','" . $emddetai->emd_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                }
                //DD Section 
                elseif ($_POST['secrytpe'][$i] == "DD") {
                    $cpbg_id = $cpbg_insert_id;
                    $docno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $amtfd_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                    $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    $ramtfd_emd = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);
                    $avl_remnfd_amt = $ramtfd_emd - $fdamt_usdg;
                    $cpbg_bginsert_id = mysqli_query($con, "INSERT INTO `fin_cpbgapndtls` (`cpbg_id`,`docno_emd`,`secrytpe`,`amtfd_emd`,`avl_remnfd_amt`,`fdamt_usdg`,`ramtfd_emd`,`created_by`,`created_on`) VALUES ('$cpbg_id', '$docno_emd', '$secrytpe', '$amtfd_emd', '$avl_remnfd_amt', '$fdamt_usdg', '$ramtfd_emd', '$created_by', '$created_on')");
                    if ($cpbg_bginsert_id > 0) {
                        $ddid = $_POST['doc_no'][$i];
                        $secamount = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                        $securityno = "CPBG_" . $cpbg_insert_id;
                        $dddetails = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$ddid'");
                        $dddetai = mysqli_fetch_object($dddetails);
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','" . $cpbg_insert_id . "','CPBG','" . $securityno . "','" . $secamount . "','','','','" . $dddetai->dd_amt . "','" . $dddetai->dd_amt . "','','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `dd_used_status`='1' WHERE `id`='$ddid'");
                            $dddtetaisl = mysqli_fetch_object($updtfde);
                        }
                    }
                } elseif ($_POST['secrytpe'][$i] == "TC") {
                    if ($tcCount == '') {
                        $tcCount = 0;
                    } else {
                        $tcCount++;
                    }
                    $attach_file = $_FILES['attach_file']['name'][$attacharray];
                    $attacharray++;
                    $tc_no = mysqli_real_escape_string($con, $_POST['doc_no_add_tc'][$i]);
                    $tc_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                    $insroth = mysqli_query($con, "INSERT INTO `fin_cpbgapndtls`(`cpbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$cpbg_insert_id','$secrytpe','" . $_POST['doc_no_add_tc'][$tcCount] . "','$tc_amty','$created_by','$created_on','1','$attach_file')");
                    if (!$insroth) {
                        echo "Database insert failed: " . mysqli_error($con);
                    }
                } elseif ($_POST['secrytpe'][$i] == "TD") {
                    if ($tdCount == '') {
                        $tdCount = 0;
                    } else {
                        $tdCount++;
                    }
                    $attach_file = $_FILES['attach_file']['name'][$attacharray];
                    $attacharray++;
                    $td_no = mysqli_real_escape_string($con, $_POST['doc_no_add_td'][$i]);
                    $td_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                    $insroth = mysqli_query($con, "INSERT INTO `fin_cpbgapndtls`(`cpbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$cpbg_insert_id','$secrytpe','" . $_POST['doc_no_add_td'][$tdCount] . "','$td_amty','$created_by','$created_on','1','$attach_file')");
                    if (!$insroth) {
                        echo "Database insert failed: " . mysqli_error($con);
                    }
                } elseif ($_POST['secrytpe'][$i] == "RTGS") {
                    if ($rtgsCount == '') {
                        $rtgsCount = 0;
                    } else {
                        $rtgsCount++;
                    }
                    $attach_file = $_FILES['attach_file']['name'][$attacharray];
                    $attacharray++;
                    $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no_add_rtgs'][$i]);
                    $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                    $insroth = mysqli_query($con, "INSERT INTO `fin_cpbgapndtls`(`cpbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$cpbg_insert_id','$secrytpe','" . $_POST['doc_no_add_rtgs'][$rtgsCount] . "','$rtgs_amt','$created_by','$created_on','1','$attach_file')");
                    if (!$insroth) {
                        echo "Database insert failed: " . mysqli_error($con);
                    }
                } elseif ($_POST['secrytpe'][$i] == "Others") {
                    if ($othrsCount == '') {
                        $othrsCount = 0;
                    } else {
                        $othrsCount++;
                    }
                    $attach_file = $_FILES['attach_file']['name'][$attacharray];
                    $attacharray++;
                    $othr_no = mysqli_real_escape_string($con, $_POST['doc_no_add_othrs'][$i]);
                    $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                    $insroth = mysqli_query($con, "INSERT INTO `fin_cpbgapndtls`(`cpbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$cpbg_insert_id','$secrytpe','" . $_POST['doc_no_add_othrs'][$othrsCount] . "','$othr_amt','$created_by','$created_on','1','$attach_file')");
                    if (!$insroth) {
                        echo "Database insert failed: " . mysqli_error($con);
                    }
                }
            }
        }
        $last_id = $cpbg_insert_id;
        $message = "CPBG Number : CPBG_" . $last_id . " Has Been Added Successfully";
        $hold_days = "0";
        $hold_end_date = "0000-00-00";
        $remark =  "Request Raised";
        $stage_no = "0";
        $check_status = "0";
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $history_query = "INSERT INTO `fin_cpbg_enquiry_msgs`(`cpbg_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `check_status`, `ip_address`) VALUES ('$last_id', '$message', '$hold_days', '$created_on', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$check_status', '$ip_address')";
        $history_sql = mysqli_query($con, $history_query);
        // All Activity Details Santosh
        $sts_dtls        = "Raised";
        $sub_sub_module2 = "ADD CPBG";
        $module_dtls     = "finance/security/cpbg_processing/viewcpbg.php?id=" . $last_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
        // End

        if ($history_sql) {
            ///*******notification add*********///
            $menuurl = "finance/security/cpbg_processing/allcpbg.php";
            $menuid = getMenuById($con, $menuurl);
            $empid = $_SESSION['ERP_SESS_ID'];
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $reqamount = $_POST['cpbg_amnt'];
            $project_id = '';
            $subproj_id = '';
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $deptid = getdeptid($con, $sessionid);
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            $status_type = "Added";
            $req_no = '';
            $approval_date = date("Y-m-d H:i:s");
            $notificationmsg = "CPBG Number : CPBG_" . $last_id . " of Amount RS " . $reqamount . " is created by: " . $created_nm . " and is Pending for approval in your side";
            saveNotice($con, $cpbg_insert_id, "CPBG", $req_no, $menuurl, $reqamount, $notificationmsg, $employeeid, $sessionid, $approval_date);
            echo "<script>alert('CPBG Data Has Been Added Successfully')</script>";
            echo "<script>";
            echo "document.location='allcpbg.php?'";
            echo "</script>";
        } else {
            echo "<script>alert('CPBG Data Can't Be Added')</script>";
            echo "<script>";
            echo "document.location='allcpbg.php?'";
            echo "</script>";
        }
    }
}

?>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                <div class="panel tabbed-panel panel-info">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder"><?php if (isset($_GET['id'])) {
                                                                    echo "Update CPBG";
                                                                } else {
                                                                    echo "Add CPBG";
                                                                } ?></h4>

                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
                            <div class="list_icon text-right">
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="row mt-4 ">
                            <!-- Body Starts Here -->
                            <?php
                            if (isset($msg)) {
                                echo "<b style=color:#2e5f77;>" . $msg . "</b>";
                                echo "<br>";
                            }
                            ?>
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group">
                                                    <label for="org">Tender</label>
                                                    <select name="cpbg_tender_no" id="cpbg_tender_no" class="form-control select2">
                                                        <?php
                                                        echo '<option value="">---Select---</option>';

                                                        if (isset($_GET['id']) && $row->cpbg_tender_no != 0) {
                                                            $result = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `id`='$row->cpbg_tender_no' ORDER BY `id` DESC");

                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                $selected = ($fetch->id == $row->cpbg_tender_no) ? "selected" : "";
                                                                echo "<option value='$fetch->id' $selected>" . $fetch->tndrnum . "</option>";
                                                            }
                                                        }

                                                        $result = mysqli_query($con, "SELECT * FROM `tend_searching` ORDER BY `id` DESC");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo "<option value='$fetch->id'>" . $fetch->tndrnum . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="col-md-12" id="errortender" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="tendermsg"></strong>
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
                                                    <input type="text" name="cpbgpreprd_dt" id="cpbgpreprd_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $row->cpbgpreprd_dt;
                                                                                                                                                                    } else {
                                                                                                                                                                        echo date('Y-m-d');
                                                                                                                                                                    } ?>" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group" id="oranisation_section">
                                                    <label for="spbg_dt">Organisation</label>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $getbc = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$row->orgnstion'");
                                                        $prj_organisation = mysqli_fetch_object($getbc);
                                                    ?>
                                                        <input type="text" id="orgnstions" class="form-control" placeholder="Enter Organisation" value="<?php if (!empty($prj_organisation->organisation)) {
                                                                                                                                                            echo $prj_organisation->organisation;
                                                                                                                                                        } ?>" autocomplete="off" readonly>
                                                        <input type="hidden" name="orgnstion" id="orgnstion" value="<?php echo $row->orgnstion; ?>">
                                                    <?php } else { ?>
                                                        <input type="hidden" name="orgnstion" id="orgnstion">
                                                        <input type="text" id="orgnstions" class="form-control" placeholder="Enter Organisation" value="" autocomplete="off" readonly>
                                                    <?php } ?>
                                                </div>
                                                <div class="col-md-12" id="errororgnstion" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="orgnstionmsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="dept_cpbg">Department</label>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $getbc = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$row->dept_cpbg'");
                                                        $departments = mysqli_fetch_object($getbc);
                                                    ?>
                                                        <input type="text" id="dept_cpbgs" class="form-control" placeholder="Enter Department" value="<?php if (!empty($departments->department)) {
                                                                                                                                                            echo $departments->department;
                                                                                                                                                        } ?>" autocomplete="off" readonly>
                                                        <input type="hidden" name="dept_cpbg" id="dept_cpbg" value="<?php echo $row->dept_cpbg; ?>">
                                                    <?php } else { ?>
                                                        <input type="hidden" name="dept_cpbg" id="dept_cpbgs">
                                                        <input type="text" id="dept_cpbg" class="form-control" placeholder="Enter Department" value="" autocomplete="off" readonly>
                                                    <?php } ?>
                                                    <div class="col-md-12" id="errordept" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="deptmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="state_cpbg">State</label>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $getstate = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$row->state_cpbg'");
                                                        $statename = mysqli_fetch_object($getstate);
                                                    ?>
                                                        <input type="hidden" name="state_cpbg" id="state_cpbg" value="<?php if (!empty($statename)) {
                                                                                                                            echo $statename->id;
                                                                                                                        } ?>">
                                                        <input type="text" id="state_cbpgv" class="form-control" placeholder="Enter State" value="<?php if (!empty($statename)) {
                                                                                                                                                        echo $statename->sname;
                                                                                                                                                    } ?>" autocomplete="off" readonly>
                                                    <?php } else { ?>
                                                        <input type="hidden" name="state_cpbg" id="state_cpbg" value="">
                                                        <input type="text" id="state_cpbgv" class="form-control" placeholder="Enter State" value="" autocomplete="off" readonly>
                                                    <?php } ?>
                                                    <div class="col-md-12" id="errorstate" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="statemsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cpbg_amnt">CPBG Amount</label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                        <input type="text" name="cpbg_amnt" id="cpbg_amnt" class="form-control" placeholder="Enter Amount" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $row->cpbg_amnt;
                                                                                                                                                                    } ?>" autocomplete="off" onkeypress="return isNumber(event)">
                                                    </div>
                                                    <div class="col-md-12" id="erroramount" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="amountmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cpbgd_dt">Date</label>
                                                    <div class='input-group date' id='datetimepicker3'>
                                                        <input type="text" name="cpbgd_dt" id="cpbgd_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $row->cpbgd_dt;
                                                                                                                                                                } ?>" autocomplete="off">
                                                        <span class="input-group-addon">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-12" id="errordate" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="datemsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="return_dt">Returnable Date</label>
                                                    <div class='input-group date' id='datetimepicker3'>
                                                        <input type="text" name="return_dt" id="return_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $row->return_dt;
                                                                                                                                                                } ?>" autocomplete="off">
                                                        <span class="input-group-addon">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-12" id="errorrtdate" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="rtdatemsg"></strong>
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
                                                            <option value="EMD">EMD</option>
                                                            <option value="TC">TC</option>
                                                            <option value="TD">TD</option>
                                                            <option value="RTGS">RTGS</option>
                                                            <option value="Others">Others</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="secmsg"></strong>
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
                                                </div>
                                                <!-- edit section -->
                                                <?php } else if (isset($_GET['id'])) {
                                                $cpbg_id = $_GET['id'];
                                                $sqlbgapd = mysqli_query($con, "SELECT x.*, y.* FROM `fin_cpbgdtls` x, `fin_cpbgapndtls` y WHERE x.`id`= '$cpbg_id' AND y.`cpbg_id` ='$cpbg_id'");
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
                                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdno_emd'") or die(mysqli_error($con));
                                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                                        $name = $details['fd_no'];
                                                                        $amount = $getbgapv['amtfd_emd'];
                                                                        $ramtfd_emd = $getbgapv['ramtfd_emd'];
                                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                                ?>
                                                                        <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                            <tr>
                                                                                <th width="11%">FD Doc No</th>
                                                                                <th width="11%">Amount</th>
                                                                                <th width="11%">Actual Remaining Amt</th>
                                                                                <th width="5%">Used Amount</th>
                                                                                <th width="8%">Expiry Date</th>
                                                                                <th width="8%">Bank Name</th>
                                                                                <th width="8%">Bank Ifsc</th>
                                                                                <th width="9%">Status</th>
                                                                                <th width="8%">Attach</th>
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
                                                                                        <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" readonly class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" class="form-control tolval" placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $details['fdexpr_date']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" readonly value="<?php echo $details['fd_banknm']; ?>">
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
                                                                                        <input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" readonly value="<?php echo $details['fd_attch']; ?>">
                                                                                    </div>
                                                                                </td>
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
                                                                        $ramtfd_emd = $getbgapv['remaing_fdamt'];
                                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                                        $id = $details['id'];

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
                                                                                        <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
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
                                                                                        <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $getbgapv['expiry_date']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" readonly value="<?php echo $getbgapv['bnknm']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="status[]" id="status" class="form-control" placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bg_attch[]" id="bg_attch" class="form-control" placeholder="Attach File" readonly value="<?php echo $details['attach_file']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                <?php }
                                                                } ?>
                                                                <?php if ($getbgapv['secrytpe'] == 'DD') {
                                                                    $organisation = $getbgapv['orgnstion'];
                                                                    $ddno_emd = $getbgapv['docno_emd'];
                                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$ddno_emd'") or die(mysqli_error($con));
                                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                                        $name = $details['orgns_dd'];

                                                                ?>
                                                                        <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                            <tr>
                                                                                <th width="11%">DD Doc No</th>
                                                                                <th width="11%">Amount</th>
                                                                                <th width="5%">Used Amount</th>
                                                                                <th width="8%">Expiry Date</th>
                                                                                <th width="8%">Bank Name</th>
                                                                                <th width="8%">Bank Ifsc</th>
                                                                                <th width="9%">Status</th>
                                                                            </tr>
                                                                            <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                                <td>
                                                                                    <div class="loadsub1">
                                                                                        <input class="form-control" value="<?php echo $name; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" required placeholder="Amount" value="">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" class="form-control tolval" placeholder="Amount Used" autocomplete="off" required>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" autocomplete="off" required>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" autocomplete="off" required>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control" placeholder="Bank IFSC" autocomplete="off" required>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="status[]" id="status" class="form-control" placeholder="Status" autocomplete="off" required>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                <?php }
                                                                } ?>
                                                                <?php if ($getbgapv['secrytpe'] == 'EMD') {
                                                                    $organisation = $getbgapv['orgnstion'];
                                                                    $emdid = $getbgapv['docno_emd'];
                                                                    $emdsqs = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emdid'") or die(mysqli_error($con));
                                                                    while ($emddetails = mysqli_fetch_array($emdsqs)) {
                                                                        $name = "EMD_" . $emddetails['id'];
                                                                        $amount = $emddetails['emd_amnt'];

                                                                ?>
                                                                        <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                            <tr>
                                                                                <th width="11%">EMD Doc No</th>
                                                                                <th width="11%">Amount</th>
                                                                                <th width="5%">Used Amount</th>
                                                                            </tr>
                                                                            <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                                <td>
                                                                                    <div class="loadsub1">
                                                                                        <input class="form-control" readonly value="<?php echo $name; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" class="form-control" value="<?php echo $amount; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" class="form-control tolval" readonly placeholder="Amount Used" autocomplete="off" value="<?php echo $amount; ?>">
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                <?php }
                                                                } ?>
                                                                <?php if ($getbgapv['secrytpe'] == 'TD' || $getbgapv['secrytpe'] == 'TC' || $getbgapv['secrytpe'] == 'RTGS' || $getbgapv['secrytpe'] == 'Others') {
                                                                    if ($getbgapv['secrytpe'] == 'TD') {
                                                                        $docname = 'TD';
                                                                    } elseif ($getbgapv['secrytpe'] == 'TC') {
                                                                        $docname = 'TC';
                                                                    } elseif ($getbgapv['secrytpe'] == 'RTGS') {
                                                                        $docname = 'RTGS';
                                                                    } elseif ($getbgapv['secrytpe'] == 'Others') {
                                                                        $docname = 'Others';
                                                                    }
                                                                ?>
                                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th><?php echo $docname; ?> Doc No</th>
                                                                            <th>Amount</th>
                                                                            <th>Attachment</th>
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control detailsamt" name="doc_no" id="doc_no" readonly placeholder="Document Numbert" value="<?php echo $getbgapv['docno_emd']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" name="fdamt_usdg" id="fdamt_usdg" placeholder="Actual Amount" value="<?php echo $getbgapv['amtfd_emd']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File">
                                                                                    <?php if (!empty($getbgapv['attach_file'])) { ?>
                                                                                        <br>
                                                                                        <span><a href="../uploads/<?php echo $getbgapv['attach_file']; ?>" target="_blank"><?php echo $getbgapv['attach_file']; ?></a></span>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                <?php } ?>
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
                                                </div>
                                            <?php } ?>
                                            <!-- edit section end-->
                                            <div class="col-lg-3" style="float: right;">
                                                <div class="form-group">
                                                    <label for="totl_amnt">Total Amount</label>
                                                    <input type="text" name="totl_amnt" id="totl_amnt" value="<?php if (isset($_GET['id'])) {
                                                                                                                    echo $row->totl_amnt;
                                                                                                                } ?>" class="form-control totl_amnt" placeholder="Total Amount" readonly>
                                                    <div class="col-md-12" id="errortotlamnt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="totlamntmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "cpbgeditsbmt";
                                                                } else {
                                                                    echo "cpbgsbmt";
                                                                } ?>" id="<?php if (isset($_GET['id'])) {
                                                                                echo "upcprsbmt";
                                                                            } else {
                                                                                echo "cpbgsbmt";
                                                                            } ?>" value="<?php if (isset($_GET['id'])) {
                                                                                                echo "UPDATE";
                                                                                            } else {
                                                                                                echo "Submit";
                                                                                            } ?>" class="btn btn-success mr-2 mb-2" style="float:right;">
                                </div>
                            </form>
                            <!-- //Body Ends Here -->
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
    function deletedata(val, type, amt) {
        var totalamt = $('#totl_amnt').val();
        var parameter = 'deletecpbgaction';
        var amt = amt;
        var restamt = parseInt(totalamt) - parseInt(amt);
        if (confirm('Are you sure you want to remove this record ?')) {
            $.ajax({
                url: "getajaxfile_dtl.php",
                data: {
                    val: val,
                    type: type,
                    parameter: parameter,
                    amt: amt
                },
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        alert("Remove Successfully");
                        $('#totl_amnt').val(restamt);
                    } else if (data == 2) {
                        alert("Please Try Again");
                    }
                }
            });
        }
    }
</script>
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
            var tender = $("#cpbg_tender_no").val();
            var orgnstion = $("#orgnstion").val();
            if (tender != '' && secrytpe != '') {
                if (x < max_fields) { //max input box allowed
                    x++; //text box increment
                    a++;
                    $(wrapper).append('<div class="col-lg-12" id="append" style="padding:5px;"><div class="col-lg-4" id="hdslct"><div class="form-group"><label for="secrytpe" style="font-size: 10px; font-weight: 700;">Secury Type</label><select name="secrytpe[]" id="secrytpe' + x + '" data-id="' + x + '" class="form-control secrytpe"><option value="">---Select---</option><option value="FD">FD</option><option value="BG">BG</option><option value="EMD">EMD</option><option value="DD">DD</option><option value="TC">TC</option><option value="TD">TD</option><option value="RTGS">RTGS</option><option value="Others">Others</option></select></div></div><button class="btn btn-danger remove_crdgn"  style="margin-top: 22px;" id="' + a + '" >X</button><div id="getdetails' + x + '" ></div></div>');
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
            } else if (tender == '') {
                $("#tendermsg").html("! Please Select Tender");
                $("#errortender").show().delay(2000).fadeOut();
                $('#cpbg_tender_no').css("border", "1px solid #ec1313");
                $('#cpbg_tender_no').focus();
                $("#secrytpe").val('');
            } else if (orgnstion == '') {
                $("#orgnstionmsg").html("! Please Select Organization");
                $("#errororgnstion").show().delay(6000).fadeOut();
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
        $(".secrytpe").change(function() {
            var secrytpe = $("#secrytpe").val();
            var cpbg_tender_no = $("#cpbg_tender_no").val();
            var orgnstion = $("#orgnstion").val();
            if (secrytpe != "" && cpbg_tender_no != "") {
                $('.getdetails').load('getsecurity_details.php?secrytpe=' + secrytpe + '&id=' + 1 + '&organisation=' + orgnstion).fadeIn('fast');
            } else if (secrytpe == "" || orgnstion == "") {
                $("#orgnstionmsg").html("! Please Select Organization");
                $("#errororgnstion").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            }
        });
        $("#orgnstion").change(function() {
            var secrytpe = $("#secrytpe").val();
            var cpbg_tender_no = $("#cpbg_tender_no").val();
            var orgnstion = $("#orgnstion").val();
            if (secrytpe != "" && cpbg_tender_no != "") {
                $('.getdetails').load('getsecurity_details.php?secrytpe=' + secrytpe + '&id=' + 1 + '&organisation=' + orgnstion).fadeIn('fast');
            } else if (secrytpe == "" || orgnstion == "") {
                $("#orgnstionmsg").html("! Please Select Organization");
                $("#errororgnstion").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            }
        });
    });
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
        $('.loadaptbl' + rowid).load('getothersdetails.php?docid=' + docid + '&sectype=' + sectype + '&rowid=' + rowid + '&organisation=' + organisation).fadeIn('fast');
    }

    $(function() {
        $('#datetimepicker,#datetimepicker2,#datetimepicker3,#datetimepicker4').datetimepicker({
            format: 'YYYY-MM-DD',
        });
    });
</script>