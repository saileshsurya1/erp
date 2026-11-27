<?php
require_once('../../auth.php');
require_once('../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
include("securityvalidation.php");
?>

<title><?php if (isset($_GET['id'])) {
            echo "Update spbg :";
        } else {
            echo "spbg Details :";
        } ?> : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<?php
if (isset($_POST['spbgsbmt'])) { //Submit
    $field['orgnstion'] = $_POST['orgnstion']; //organisation
    $field['spbgpreprd_dt'] = $_POST['spbgpreprd_dt']; //spbg prepare date
    $field['spbgd_dt'] = $_POST['spbgd_dt']; //spbg end date
    $field['spbg_amnt'] = $_POST['spbg_amnt']; //spbg amount
    $field['spbg_tender_no'] = $_POST['spbg_tender_no']; //spbg  tender name
    $field['spbg_dept'] = $_POST['spbg_dept']; //spbg  dept name
    $field['state_spbg'] = $_POST['state_spbg']; //spbg  state name
    $field['totl_amnt'] = $_POST['totl_amnt']; //spbg  total amount
    $field['return_dt'] = $_POST['return_dt']; //spbg  total amount
    $field['created_by'] = $_SESSION['ERP_SESS_ID'];
    $field['created_on'] = date('Y-m-d H:i:s');
    $field['stage_no'] = "0";
    $field['status'] = "0";

    $spbg_insert_id = $db->addRecordtoDatabase($field, "fin_spbgdtls");
    if ($spbg_insert_id) {
        $cnt = count($_POST['secrytpe']);
        for ($i = 0; $i < $cnt; $i++) {
            if ($_POST['secrytpe'][$i] != "") {
                $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
                $created_by = $_SESSION['ERP_SESS_ID'];
                $created_on = date('Y-m-d H:i:s');
                //fd section
                if ($_POST['secrytpe'][$i] == "FD") {
                    $doc_no = $_POST['doc_no'][$i];
                    $secrytpe = $_POST['secrytpe'][$i];
                    $amtfd = $_POST['spbg_amnt'][$i];
                    $avl_remn_amt = $_POST['avl_remn_amt'][$i];
                    $fdamount = $_POST['amtfd_emd'][$i];
                    $amt_usdg = $_POST['spbg_amnt'][$i];
                    $ramt_emd = $_POST['ramt_emd'][$i];
                    $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                    $ramtfd_emd = $_POST['ramtfd_emd'][$i]; //not in used
                    $spbg_fdinsert_id = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `docno_emd`, `secrytpe`, `amtfd_emd`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_emd`, `created_by`, `created_on`, `status`) VALUES ('$spbg_insert_id', '$doc_no', '$secrytpe', '$fdamount', '$ramtfd_emd', '$fdamt_usdg', '0', '$created_by', '$created_on','0')");
                    if ($spbg_fdinsert_id > 0) {
                        $fdid = $_POST['doc_no'][$i]; //fd id
                        $fddetails = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdid'");
                        $fddetai = mysqli_fetch_object($fddetails);
                        $emdamount = $_POST['spbg_amnt']; //emd amount
                        $orgnstion = $_POST['orgnstion'];
                        $state = $_POST['state_spbg'];
                        $dept = $_POST['spbg_dept'];
                        $fdamount = $_POST['amtfd_emd'][$i];
                        $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                        $ramtfd_emd = $_POST['ramtfd_emd'][$i]; //not in used
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdid,'FD','" . $spbg_fdinsert_id . "','SPBG','" . $spbgid . "','" . $emdamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $fdamount . "','" . $fdamt_usdg . "','" . $ramtfd_emd . "','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_fd_useddetail` WHERE `fd_id`='$fdid' and `status` != '2'");
                            $rmnvl = mysqli_fetch_object($slctqrmn);
                            $fdusdamt = $rmnvl->fd_usedamt;
                            $strrmn = $fddetai->fd_amt - $fdusdamt;
                            $updtfde = mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='" . $fdusdamt . "',`remaingfd_amt`='$strrmn' WHERE `id`='$fdid'");
                            /* notification for fd*/
                            $menuurl = "finance/security/allspbg.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $_SESSION['ERP_SESS_ID'];
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $_POST['spbg_amnt'];
                            $project_id = '';
                            $subproj_id = '';
                            $request_amount = '';
                            $emdamount = $_POST['spbg_amnt'];
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $last_id = $spbg_insert_id;
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "FD Number :" . $fddetai->fd_no . " Has Been Used Under SPBG Document : SPBG_" . $spbg_insert_id;
                            saveNotice($con, $spbg_insert_id, "SPBG", $req_no, $menuurl, $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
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
                            $field2['spbg_id'] = $spbg_insert_id;
                            $field2['type_details_id'] = $bgdetai->id; //from which security id is converted
                            $field2['converted_from_type'] = 'BG'; //from which security type is converted
                            $field2['secrytpe'] = "BG";
                            $field2['docno_emd'] = $_POST['doc_no'][$i]; //Bg id 
                            $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                            $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                            $field2['created_by'] = $created_by;
                            $field2['created_on'] = $created_on;
                            $spbg_bginsert_id = $db->addRecordtoDatabase($field2, "fin_spbgapndtls");
                        }
                        if ($spbg_bginsert_id > 0) {
                            $bgdetailstables = mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='3' WHERE `bg_id`='$bgid'");
                            $bgtable = mysqli_query($con, "UPDATE `fin_bgdtls` SET `bg_used_status`='1' WHERE `id`='$bgid'");
                            $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
                            $bgdetai = mysqli_fetch_object($bgdetails);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $spbg_insert_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','" . $spbg_insert_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $bgdetai->bg_amnt . "','" . $bgdetai->bg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for bg*/
                    $menuurl = "finance/security/allspbg.php";
                    $menuid = getMenuById($con, $menuurl);
                    $empid = $_SESSION['ERP_SESS_ID'];
                    $dept_id = getdeptid($con, $empid);
                    $stage_no = '0';
                    $status = '0';
                    $reqamount = $_POST['spbg_amnt'];
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = '';
                    $emdamount = $_POST['spbg_amnt'];
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                    $last_id = $spbg_insert_id;
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "BG Number :" . $bgdetai->bgdoc_no . " Has Been Used Under SPBG Document : SPBG_" . $spbg_insert_id;
                    saveNotice($con, $spbg_insert_id, "SPBG", $req_no, $menuurl, $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
                    /* end */
                }
                //DD Section 
                elseif ($_POST['secrytpe'][$i] == "DD") {
                    $ddfield['spbg_id'] = $spbg_insert_id;
                    $ddfield['docno_emd'] = $_POST['doc_no'][$i];
                    $ddfield['secrytpe'] = $secrytpe;
                    $ddfield['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $ddfield['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                    $ddfield['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $ddfield['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                    $ddfield['created_by'] = $created_by;
                    $ddfield['created_on'] = $created_on;
                    $spbg_ddinsert_id = $db->addRecordtoDatabase($ddfield, "fin_spbgapndtls");
                    if ($spbg_ddinsert_id > 0) {
                        $ddid = $_POST['doc_no'][$i];
                        $secamount = $_POST['amtfd_emd'][$i];
                        $securityno = "SPBG_" . $spbg_insert_id;
                        $dddetails = mysqli_query($con, "SELECT * FROM `fin_dddtls` WHERE `id`='$ddid'");
                        $dddetai = mysqli_fetch_object($dddetails);
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','" . $spbg_insert_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $dddetai->dd_amt . "','" . $dddetai->dd_amt . "','','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `dd_used_status`='1' WHERE `id`='$ddid'");
                            $dddtetaisl = mysqli_fetch_object($updtfde);
                            /* notification for fd*/
                            $menuurl = "finance/security/allspbg.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $_SESSION['ERP_SESS_ID'];
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $_POST['spbg_amnt'];
                            $project_id = '';
                            $subproj_id = '';
                            $request_amount = '';
                            $emdamount = $_POST['spbg_amnt'];
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "DD Number :" . $dddetai->dd_no . " Has Been Used Under SPBG Document : " . $ddid;
                            saveNotice($con, $spbg_ddinsert_id, "SPBG", $req_no, "finance/security/allspbg.php", $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
                            /* end */
                        }
                    }
                }
                //Emd Section
                elseif ($_POST['secrytpe'][$i] == "EMD") {
                    $emd_id = $_POST['doc_no'][$i]; //Bg id 
                    $emddetails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$emd_id'");
                    if (mysqli_num_rows($emddetails) > 0) {
                        while ($emddetai = mysqli_fetch_object($emddetails)) {
                            $field2['spbg_id'] = $spbg_insert_id;
                            $field2['type_details_id'] = $emddetai->id; //from which security id is converted
                            $field2['converted_from_type'] = 'EMD'; //from which security type is converted
                            $field2['secrytpe'] = "EMD";
                            $field2['docno_emd'] = $_POST['doc_no'][$i]; //EMD id 
                            $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                            $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                            $field2['created_by'] = $created_by;
                            $field2['created_on'] = $created_on;
                            $spbg_bginsert_id = $db->addRecordtoDatabase($field2, "fin_spbgapndtls");
                        }
                        if ($spbg_bginsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='3' WHERE `emd_id`='$emd_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_emddtls` SET `emd_used_status`='1' WHERE `id`='$emd_id'");
                            $emddetails = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emd_id'");
                            $emddetai = mysqli_fetch_object($emddetails);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $spbg_insert_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_emd_useddetail`(`emd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($emd_id,'BG','" . $spbg_insert_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $emddetai->emd_amnt . "','" . $emddetai->emd_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for emd*/
                    $menuurl = "finance/security/allspbg.php";
                    $menuid = getMenuById($con, $menuurl);
                    $empid = $_SESSION['ERP_SESS_ID'];
                    $dept_id = getdeptid($con, $empid);
                    $stage_no = '0';
                    $status = '0';
                    $reqamount = $_POST['spbg_amnt'];
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = '';
                    $emdamount = $_POST['spbg_amnt'];
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "EMD Number : EMD_" . $emddetai->id . " Has Been Used Under SPBG Document : SPBG_" . $spbg_insert_id;
                    saveNotice($con, $spbg_insert_id, "SPBG", $req_no, $menuurl, $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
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
                            $aps_cpbginsert_id = $db->addRecordtoDatabase($field2, "fin_apsapndtls");
                        }
                        if ($aps_cpbginsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_cpbgapndtls` SET `status`='3' WHERE `cpbg_id`='$cpbg_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_cpbgdtls` SET `cpbg_used_status`='1' WHERE `id`='$cpbg_id'");
                            $cpbgdetailss = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id`='$cpbg_id'");
                            $cpbgddetai = mysqli_fetch_object($cpbgdetailss);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $spbg_insert_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_cpbg_useddetail`(`cpbg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($cpbg_id,'CPBG','" . $spbg_insert_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $cpbgddetai->emd_amnt . "','" . $cpbgddetai->cpbg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for cpbg*/
                    $menuurl = "finance/security/allspbg.php";
                    $menuid = getMenuById($con, $menuurl);
                    $empid = $_SESSION['ERP_SESS_ID'];
                    $dept_id = getdeptid($con, $empid);
                    $stage_no = '0';
                    $status = '0';
                    $reqamount = $_POST['spbg_amnt'];
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = '';
                    $emdamount = $_POST['spbg_amnt'];
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "CPBG Number :" .  $cpbg_id . " Has Been Used Under SPBG Document : " . $aps_insert_id;
                    saveNotice($con, $spbg_insert_id, "SPBG", $req_no, $menuurl, $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
                    /* end */
                }
                //TC section
                elseif ($_POST['secrytpe'][$i] == "TC") {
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
                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$spbg_insert_id','$secrytpe','$tc_no','$tc_amty','$created_by','$created_on','1','$filename')");
                }
                //TD account
                elseif ($_POST['secrytpe'][$i] == "TD") {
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
                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$spbg_insert_id','$secrytpe','$td_no','$td_amty','$created_by','$created_on','1','$filename')");
                }
                //RTGS Account
                elseif ($_POST['secrytpe'][$i] == "RTGS") {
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
                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$spbg_insert_id','$secrytpe','$rtgs_no','$rtgs_amt','$created_by','$created_on','1','$filename')");
                }
                //Others Account
                elseif ($_POST['secrytpe'][$i] == "Others") {
                    $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                    $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                    if ($_FILES['attach_file']['name'][$i] != '' || !empty($_FILES['attach_file']['name'][$i])) {
                        $image = $_FILES['attach_file']['name'][$i];

                        $filename = $image;

                        $attach_file = "../uploads/" . $filename;

                        $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $attach_file);
                    } else {
                        $filename = "";
                    }
                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$spbg_insert_id','$secrytpe','$othr_no','$othr_amt','$created_by','$created_on','1','$filename')");
                }
            }
        }
        $last_id = $spbg_insert_id;
        $message = "SPBG Number : SPBG_" . $last_id . " Has Been Added Successfully";
        $hold_days = "0";
        $hold_end_date = "0000-00-00";
        $remark =  "Request Raised";
        $stage_no = "0";
        $check_status = "0";
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $history_query = "INSERT INTO `fin_spbg_enquiry_msgs`(`spbg_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `check_status`, `ip_address`) VALUES ('$last_id', '$message', '$hold_days', '$created_on', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$check_status', '$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_sql) {
            ///*******notification add*********///
            $menuurl = "finance/security/allspbg.php";
            $menuid = getMenuById($con, $menuurl);
            $empid = $_SESSION['ERP_SESS_ID'];
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $reqamount = $_POST['spbg_amnt'];
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $emdamount = $_POST['spbg_amnt'];
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            $status_type = "Added";
            $req_no = '';
            $spbgamount = $_POST['spbg_amnt'];
            $approval_date = date("Y-m-d H:i:s");
            $notificationmsg = "SPBG Number : SPBG_" . $last_id . "of Amount RS" . $spbgamount . " is pending for 1st approval";
            saveNotice($con, $spbg_insert_id, "SPBG", $req_no, $menuurl, $request_amount, $notificationmsg, $employeeid, $empid, $approval_date);
            echo "<script>alert('SPBG Data Has Been Added Successfully')</script>";
            echo "<script>";
            echo "document.location='allspbg.php?'";
            echo "</script>";
        }
    } else {
        $msg = "SPBG Data Can't Be Added";
    }
    echo "<script>";
    echo "document.location='allspbg.php?msg=" . $msg . "'";
    echo "</script>";
}
if (isset($_POST['upsprsbmt'])) { // Update
    $spbg_id = $_GET['id'];
    $orgnstion = mysqli_real_escape_string($con, $_POST['orgnstion']);
    $spbgpreprd_dt = mysqli_real_escape_string($con, $_POST['spbgpreprd_dt']);
    $spbgd_dt = mysqli_real_escape_string($con, $_POST['spbgd_dt']);
    $spbg_amnt = mysqli_real_escape_string($con, $_POST['spbg_amnt']);
    $spbg_tender_no = mysqli_real_escape_string($con, $_POST['spbg_tender_no']);
    $spbg_dept  = mysqli_real_escape_string($con, $_POST['spbg_dept']);
    $state_spbg = mysqli_real_escape_string($con, $_POST['state_spbg']);
    $totl_amnt = mysqli_real_escape_string($con, $_POST['totl_amnt']);
    $return_dt = mysqli_real_escape_string($con, $_POST['return_dt']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $updtmn = mysqli_query($con, "UPDATE `fin_spbgdtls` SET `orgnstion`='$orgnstion',`spbgpreprd_dt`='$spbgpreprd_dt',`spbgd_dt`='$spbgd_dt',`spbg_amnt`='$spbg_amnt',`spbg_tender_no`='$spbg_tender_no',`spbg_dept`='$spbg_dept ',`state_spbg`='$state_spbg',`totl_amnt`='$totl_amnt',`status`='0',`stage_no`='0',`return_dt`='$return_dt' WHERE `id`='$spbg_id'");
    if ($updtmn) {
        $cnt = count($_POST['secrytpe']);
        for ($i = 0; $i < $cnt; $i++) {
            if ($_POST['secrytpe'][$i] != "") {
                $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
                $created_by = $_SESSION['ERP_SESS_ID'];
                $created_on = date('Y-m-d H:i:s');
                $spbgid = "SPBG_" . $spbg_id;
                //fd section
                if ($_POST['secrytpe'][$i] == "FD") {
                    $field1['spbg_id'] = $spbg_id;
                    $field1['docno_emd'] = $_POST['doc_no'][$i];
                    $field1['secrytpe'] = $secrytpe;
                    $field1['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $field1['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                    $field1['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $field1['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                    $field1['created_by'] = $created_by;
                    $field1['created_on'] = $created_on;
                    $spbg_fdinsert_id = $db->addRecordtoDatabase($field1, "fin_spbgapndtls");
                    if ($spbg_fdinsert_id > 0) {
                        $fdid = $_POST['doc_no'][$i]; //fd id
                        $fddetails = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdid'");
                        $fddetai = mysqli_fetch_object($fddetails);
                        $emdamount = $_POST['spbg_amnt']; //emd amount
                        $orgnstion = $_POST['orgnstion'];
                        $state = $_POST['state_spbg'];
                        $dept = $_POST['spbg_dept'];
                        $fdamount = $_POST['amtfd_emd'][$i];
                        $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                        $ramtfd_emd = $_POST['ramtfd_emd'][$i]; //not in used
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdid,'FD','" . $spbg_fdinsert_id . "','SPBG','" . $spbgid . "','" . $emdamount . "','" . $orgnstion . "','" . $state . "','" . $dept . "','" . $fdamount . "','" . $fdamt_usdg . "','" . $ramtfd_emd . "','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_fd_useddetail` WHERE `fd_id`='$fdid' and `status` != '2'");
                            $rmnvl = mysqli_fetch_object($slctqrmn);
                            $fdusdamt = $rmnvl->fd_usedamt;
                            $strrmn = $fddetai->fd_amt - $fdusdamt;
                            $updtfde = mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='" . $fdusdamt . "',`remaingfd_amt`='$strrmn' WHERE `id`='$fdid'");
                            /* notification for fd*/
                            $menuurl = "finance/security/allspbg.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $_SESSION['ERP_SESS_ID'];
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $_POST['spbg_amnt'];
                            $project_id = '';
                            $subproj_id = '';
                            $request_amount = '';
                            $emdamount = $_POST['spbg_amnt'];
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $last_id = $spbg_insert_id;
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "FD Number :" . $fddetai->fd_no . " Has Been Used Under SPBG Document : SPBG_" . $spbgid;
                            saveNotice($con, $spbg_insert_id, "SPBG", $req_no, $menuurl, $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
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
                            $field2['spbg_id'] = $spbg_id;
                            $field2['type_details_id'] = $bgdetai->id; //from which security id is converted
                            $field2['converted_from_type'] = 'BG'; //from which security type is converted
                            $field2['secrytpe'] = "BG";
                            $field2['docno_emd'] = $_POST['doc_no'][$i]; //Bg id 
                            $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                            $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                            $field2['created_by'] = $created_by;
                            $field2['created_on'] = $created_on;
                            $spbg_bginsert_id = $db->addRecordtoDatabase($field2, "fin_spbgapndtls");
                        }
                        if ($spbg_bginsert_id > 0) {
                            $bgdetailstables = mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='3' WHERE `bg_id`='$bgid'");
                            $bgtable = mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='3' WHERE `id`='$bgid'");
                            $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
                            $bgdetai = mysqli_fetch_object($bgdetails);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $spbg_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','" . $spbg_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $bgdetai->bg_amnt . "','" . $bgdetai->bg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for fd*/
                    $menuurl = "finance/security/allspbg.php";
                    $menuid = getMenuById($con, $menuurl);
                    $empid = $_SESSION['ERP_SESS_ID'];
                    $dept_id = getdeptid($con, $empid);
                    $stage_no = '0';
                    $status = '0';
                    $reqamount = $_POST['spbg_amnt'];
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = '';
                    $emdamount = $_POST['spbg_amnt'];
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                    $last_id = $spbg_insert_id;
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "BG Number :" . $bgdetai->bgdoc_no . " Has Been Used Under SPBG Document : SPBG_" . $spbg_insert_id;
                    saveNotice($con, $spbg_bginsert_id, "SPBG", $req_no, $menuurl, $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
                    /* end */
                }
                //DD Section 
                elseif ($_POST['secrytpe'][$i] == "DD") {
                    $ddfield['spbg_id'] = $spbg_id;
                    $ddfield['docno_emd'] = $_POST['doc_no'][$i];
                    $ddfield['secrytpe'] = $secrytpe;
                    $ddfield['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                    $ddfield['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                    $ddfield['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                    $ddfield['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                    $ddfield['created_by'] = $created_by;
                    $ddfield['created_on'] = $created_on;
                    $spbg_ddinsert_id = $db->addRecordtoDatabase($ddfield, "fin_spbgapndtls");
                    if ($spbg_ddinsert_id > 0) {
                        $ddid = $_POST['doc_no'][$i];
                        $secamount = $_POST['amtfd_emd'][$i];
                        $securityno = "SPBG_" . $spbg_id;
                        $dddetails = mysqli_query($con, "SELECT * FROM `fin_dddtls` WHERE `id`='$ddid'");
                        $dddetai = mysqli_fetch_object($dddetails);
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','" . $spbg_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $dddetai->dd_amt . "','" . $dddetai->dd_amt . "','','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='3' WHERE `id`='$ddid'");
                            $dddtetaisl = mysqli_fetch_object($updtfde);
                            /* notification for fd*/
                            $menuurl = "finance/security/allspbg.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $_SESSION['ERP_SESS_ID'];
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $_POST['spbg_amnt'];
                            $project_id = '';
                            $subproj_id = '';
                            $request_amount = '';
                            $emdamount = $_POST['spbg_amnt'];
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $req_no = '';
                            $approval_date = date("Y-m-d H:i:s");
                            $notificationmsg = "DD Number :" . $dddetai->dd_no . " Has Been Used Under SPBG Document : " . $ddid;
                            saveNotice($con, $spbg_ddinsert_id, "SPBG", $req_no, "finance/security/allspbg.php", $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
                            /* end */
                        }
                    }
                }
                //Emd Section
                elseif ($_POST['secrytpe'][$i] == "EMD") {
                    $emd_id = $_POST['doc_no'][$i]; //Bg id 
                    $emddetails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$emd_id'");
                    if (mysqli_num_rows($emddetails) > 0) {
                        while ($emddetai = mysqli_fetch_object($emddetails)) {
                            $field2['spbg_id'] = $spbg_id;
                            $field2['type_details_id'] = $emddetai->id; //from which security id is converted
                            $field2['converted_from_type'] = 'EMD'; //from which security type is converted
                            $field2['secrytpe'] = "EMD";
                            $field2['docno_emd'] = $_POST['doc_no'][$i]; //EMD id 
                            $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                            $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                            $field2['created_by'] = $created_by;
                            $field2['created_on'] = $created_on;
                            $spbg_bginsert_id = $db->addRecordtoDatabase($field2, "fin_spbgapndtls");
                        }
                        if ($spbg_bginsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='3' WHERE `emd_id`='$emd_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='3' WHERE `id`='$emd_id'");
                            $emddetails = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emd_id'");
                            $emddetai = mysqli_fetch_object($emddetails);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $spbg_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_emd_useddetail`(`emd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($emd_id,'BG','" . $spbg_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $emddetai->emd_amnt . "','" . $emddetai->emd_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for emd*/
                    $menuurl = "finance/security/allspbg.php";
                    $menuid = getMenuById($con, $menuurl);
                    $empid = $_SESSION['ERP_SESS_ID'];
                    $dept_id = getdeptid($con, $empid);
                    $stage_no = '0';
                    $status = '0';
                    $reqamount = $_POST['spbg_amnt'];
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = '';
                    $emdamount = $_POST['spbg_amnt'];
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "EMD Number : EMD_" . $emddetai->id . " Has Been Used Under SPBG Document : SPBG_" . $spbg_insert_id;
                    saveNotice($con, $spbg_insert_id, "SPBG", $req_no, $menuurl, $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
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
                            $aps_cpbginsert_id = $db->addRecordtoDatabase($field2, "fin_apsapndtls");
                        }
                        if ($aps_cpbginsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_cpbgapndtls` SET `status`='3' WHERE `cpbg_id`='$cpbg_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_cpbgdtls` SET `status`='3' WHERE `id`='$cpbg_id'");
                            $cpbgdetailss = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id`='$cpbg_id'");
                            $cpbgddetai = mysqli_fetch_object($cpbgdetailss);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $spbg_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_cpbg_useddetail`(`cpbg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($cpbg_id,'CPBG','" . $spbg_insert_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $cpbgddetai->emd_amnt . "','" . $cpbgddetai->cpbg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                    /* notification for cpbg*/
                    $menuurl = "finance/security/allspbg.php";
                    $menuid = getMenuById($con, $menuurl);
                    $empid = $_SESSION['ERP_SESS_ID'];
                    $dept_id = getdeptid($con, $empid);
                    $stage_no = '0';
                    $status = '0';
                    $reqamount = $_POST['spbg_amnt'];
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = '';
                    $emdamount = $_POST['spbg_amnt'];
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                    $req_no = '';
                    $approval_date = date("Y-m-d H:i:s");
                    $notificationmsg = "CPBG Number :" .  $cpbg_id . " Has Been Used Under SPBG Document : " . $aps_insert_id;
                    saveNotice($con, $spbg_insert_id, "SPBG", $req_no, $menuurl, $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
                    /* end */
                }
                //TC
                elseif ($_POST['secrytpe'][$i] == "TC") {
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
                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$spbg_id','$secrytpe','$tc_no','$tc_amty','$created_by','$created_on','1','$filename')");
                }
                //TD
                elseif ($_POST['secrytpe'][$i] == "TD") {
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
                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$spbg_id','$secrytpe','$td_no','$td_amty','$created_by','$created_on','1','$filename')");
                }
                //RTGS
                elseif ($_POST['secrytpe'][$i] == "RTGS") {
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
                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$spbg_id','$secrytpe','$rtgs_no','$rtgs_amt','$created_by','$created_on','1','$filename')");
                }
                //Others
                elseif ($_POST['secrytpe'][$i] == "Others") {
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
                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$spbg_id','$secrytpe','$othr_no','$othr_amt','$created_by','$created_on','1','$filename')");
                }
            }
            /* notification for fd*/
            $last_id = $spbg_id;
            $empid = $_SESSION['ERP_SESS_ID'];
            $dept_id = getdeptid($con, $empid);
            $menuurl = "finance/security/allspbg.php";
            $menuid = getMenuById($con, $menuurl);
            $req_no = '';
            $stage_no = '0';
            $status = '0';
            $project_id = '';
            $subproj_id = '';
            $reqamount = $_POST['spbg_amnt'];
            $approval_date = date("Y-m-d H:i:s");
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            $notificationmsg = "SPBG Number : SPBG_" . $last_id . " of Amount RS" . $spbg_amnt . " is pending for 1st approval";
            sendWfnotification($con, $notificationmsg, $last_id, "SPBG", $req_no, $field['spbg_amnt'], 20, "finance/security/allspbg.php", $created_by);
            saveNotice($con, $spbg_insert_id, "SPBG", $req_no, $menuurl, $field['spbg_amnt'], $notificationmsg, $employeeid, $empid, $approval_date);
            /* end */
            $msg = "SPBG Data Has Been Update Successfully";
        }
        $last_id = $spbg_id;
        $message = "SPBG Number : SPBG_" . $last_id . " Has Been Updated Successfully";
        $hold_days = "0";
        $hold_end_date = "0000-00-00";
        $remark =  "Request Updated";
        $stage_no = "0";
        $check_status = "0";
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $history_query = "INSERT INTO `fin_spbg_enquiry_msgs`(`spbg_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `check_status`, `ip_address`) VALUES ('$last_id', '$message', '$hold_days', '$created_on', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$check_status', '$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_sql) {
            ///*******notification add*********///
            $menuurl = "finance/security/allspbg.php";
            $menuid = getMenuById($con, $menuurl);
            $empid = $_SESSION['ERP_SESS_ID'];
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $reqamount = $_POST['spbg_amnt'];
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            $status_type = "Updated";
            $req_no = '';
            $last_id = $spbg_insert_id;
            $approval_date = date("Y-m-d H:i:s");
            $notificationmsg = "SPBG Number : SPBG_" . $last_id . "of Amount RS" . $reqamount . " is updated and pending for 1st approval";
            saveNotice($con, $spbg_insert_id, "BG", $req_no, $menuurl, $request_amount, $notificationmsg, $employeeid, $empid, $approval_date);
            echo "<script>alert('SPBG Data Has Been Added Successfully')</script>";
            echo "<script>";
            echo "document.location='allspbg.php?'";
            echo "</script>";
        }
    } else {
        echo "<script>alert('SPBG Data Can't Be Update')</script>";
        echo "<script>";
        echo "document.location='allspbg.php?'";
        echo "</script>";
    }
}
if (isset($_GET['id'])) {
    $spbg_id = $_GET['id'];
    $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_spbgdtls` WHERE `id`='$spbg_id'");
    $row = mysqli_fetch_object($sqlctqu);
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
                                                                    echo "Update spbg";
                                                                } else {
                                                                    echo "ADD SPBG";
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
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="org">Tender</label>
                                                    <select name="spbg_tender_no" id="spbg_tender_no" class="form-control select2">
                                                        <?php
                                                        if (isset($_GET['id'])) {
                                                            if ($row->spbg_tender_no != 0) {
                                                                $getbc = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `status`='1' AND `id`='$row->spbg_tender_no'");
                                                                $fthbc = mysqli_fetch_object($getbc);
                                                                echo '<option value="' . $fthbc->id . '">' . $fthbc->tndrnum . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                        <option value="">---Select---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT * FROM `tend_searching`WHERE `status`='1' ORDER BY `id` DESC");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo "<option value='$fetch->id'>" . $fetch->tndrnum . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="col-md-12" id="errortender" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 14px;" id="tendermsg"></strong>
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
                                                    <label for="spbgpreprd_dt">Prepared Date</label>
                                                    <input type="text" name="spbgpreprd_dt" id="spbgpreprd_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $row->spbgpreprd_dt;
                                                                                                                                                                    } else {
                                                                                                                                                                        echo date('Y-m-d');
                                                                                                                                                                    } ?>" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group" id="oranisation_section">
                                                    <label for="spbg_dt">Organisation</label>
                                                    <!-- <input type="text" id="orgnstion" name="orgnstion" class="form-control" placeholder="Enter Organisation" autocomplete="off" readonly value=""> -->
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
                                                    <strong style="color:red;font-size: 14px;" id="orgnstionmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="spbg_dept">Department</label>
                                                    <?php

                                                    if (isset($_GET['id'])) {
                                                        $getbc = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$row->spbg_dept'");
                                                        $departments = mysqli_fetch_object($getbc);
                                                    ?>
                                                        <input type="text" id="spbg_depts" class="form-control" placeholder="Enter Department" value="<?php if (!empty($departments->department)) {
                                                                                                                                                            echo $departments->department;
                                                                                                                                                        } ?>" autocomplete="off" readonly>
                                                        <input type="hidden" name="spbg_dept" id="spbg_dept" value="<?php echo $row->spbg_dept; ?>">
                                                    <?php } else { ?>
                                                        <input type="hidden" name="spbg_dept" id="spbg_dept">
                                                        <input type="text" id="spbg_depts" class="form-control" placeholder="Enter Department" value="" autocomplete="off" readonly>
                                                    <?php } ?>
                                                    <div class="col-md-12" id="errordept" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 14px;" id="deptmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="state_spbg">State</label>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $getstate = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$row->state_spbg'");
                                                        $statename = mysqli_fetch_object($getstate);
                                                    ?>
                                                        <input type="hidden" name="state_spbg" id="state_spbg" value="<?php if (!empty($statename)) {
                                                                                                                            echo $statename->id;
                                                                                                                        } ?>">
                                                        <input type="text" id="state_spbgv" class="form-control" placeholder="Enter State" value="<?php if (!empty($statename)) {
                                                                                                                                                        echo $statename->sname;
                                                                                                                                                    } ?>" autocomplete="off" readonly>
                                                    <?php } else { ?>
                                                        <input type="hidden" name="state_spbg" id="state_spbg" value="">
                                                        <input type="text" id="state_spbgv" class="form-control" placeholder="Enter State" value="" autocomplete="off" readonly>
                                                    <?php } ?>
                                                    <div class="col-md-12" id="errorstate" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 14px;" id="statemsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="spbg_amnt">Amount</label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                        <input type="text" name="spbg_amnt" id="spbg_amnt" class="form-control" placeholder="Enter Amount" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $row->spbg_amnt;
                                                                                                                                                                    } ?>" autocomplete="off">
                                                    </div>
                                                    <div class="col-md-12" id="erroramount" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 14px;" id="amountmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="spbgd_dt">Date</label>
                                                    <div class='input-group date' id='datetimepicker3'>
                                                        <input type="text" name="spbgd_dt" id="spbgd_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $row->spbgd_dt;
                                                                                                                                                                } ?>" autocomplete="off">
                                                        <span class="input-group-addon">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-12" id="errordate" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 14px;" id="datemsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12">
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
                                                        <strong style="color:red;font-size: 14px;" id="rtdatemsg"></strong>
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
                                                            <option value="CPBG">CPBG</option>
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
                                                $spbg_id = $_GET['id'];
                                                $sqlbgapd = mysqli_query($con, "SELECT x.*, y.* FROM `fin_spbgdtls` x, `fin_spbgapndtls` y WHERE x.`id`= y.`spbg_id` AND y.`spbg_id` ='$spbg_id'");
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
                                                                                <th>FD Doc No</th>
                                                                                <th>Amount</th>
                                                                                <th>Actual Remaining Amt</th>
                                                                                <th>Used Amount</th>
                                                                                <th>Expiry Date</th>
                                                                                <th>Bank Name</th>
                                                                                <th>Bank Ifsc</th>
                                                                                <th>Status</th>
                                                                                <th>Attach</th>
                                                                                <th>Action</th>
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
                                                                                        <input type="text" class="form-control tolval" placeholder="Amount Used" value="<?php echo $usedamt; ?>" readonly>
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
                                                                                <td>
                                                                                    <div>
                                                                                        <button class="btn btn-danger" onclick="deletedata('<?php echo $getbgapv['id']; ?>','FD','<?php echo $usedamt; ?>');" style="margin-top: 22px;">X</button>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                <?php }
                                                                } ?>
                                                                <?php if ($getbgapv['secrytpe'] == 'BG') {
                                                                    $organisation = $getbgapv['orgnstion'];
                                                                    $bgno_emd = $getbgapv['docno '];
                                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'") or die(mysqli_error($con));
                                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                                        $name = $details['bgdoc_no'];
                                                                        $amount = $getbgapv['amtfd_emd'];
                                                                        $ramtfd_emd = 0.00;
                                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                                        $id = $details['id'];
                                                                    }
                                                                ?>
                                                                    <table id="aptbl" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th>BG Doc No</th>
                                                                            <th>Amount</th>
                                                                            <th>Actual Remaining Amt</th>
                                                                            <th>Used Amount</th>
                                                                            <th>Expiry Date</th>
                                                                            <th>Bank Name</th>
                                                                            <th>Status</th>
                                                                            <th>Attach</th>
                                                                            <th>Action</th>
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
                                                                                    <input type="text" class="form-control tolval" readonly placeholder="Amount Used" value="<?php echo $usedamt; ?>">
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
                                                                            <td>
                                                                                <div>
                                                                                    <button class="btn btn-danger" onclick="deletedata('<?php echo $getbgapv['id']; ?>','BG','<?php echo $getbgapv['amtbg_emd']; ?>');" style="margin-top: 22px;">X</button>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                <?php } ?>
                                                                <?php if ($getbgapv['secrytpe'] == 'DD') {
                                                                    $organisation = $getbgapv['orgnstion'];
                                                                    $ddno_emd = $getbgapv['docno '];
                                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$ddno_emd'") or die(mysqli_error($con));
                                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                                        $name = $details['orgns_dd'];
                                                                    }
                                                                ?>
                                                                    <table id="aptbl" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th>DD Doc No</th>
                                                                            <th>Amount</th>
                                                                            <th>Actual Remaining Amt</th>
                                                                            <th>Used Amount</th>
                                                                            <th>Remaining Amt</th>
                                                                            <th>Expiry Date</th>
                                                                            <th>Bank Name</th>
                                                                            <th>Bank Ifsc</th>
                                                                            <th>Status</th>
                                                                            <th>Attach</th>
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
                                                                                    <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $remaingfd_amt; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" readonly placeholder="Amount Used" autocomplete="off" required>
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="ramtfd_cpbg[]" id="ramtfd_cpbg" readonly class="form-control" placeholder="Remaining Amount" autocomplete="off" required>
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
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" required>
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <button class="btn btn-danger" onclick="deletedata('<?php echo $getbgapv['id']; ?>','DD','<?php echo 5; ?>');" style="margin-top: 22px;">X</button>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                <?php } ?>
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
                                                                            <th width="21%"><?php echo $docname; ?> Doc No</th>
                                                                            <th width="21%">Amount</th>
                                                                            <th width="28%">Attach</th>
                                                                            <th width="18%">Action</th>
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $getbgapv['docno_emd']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" readonly placeholder="Actual Amount" value="<?php echo $getbgapv['amtfd_emd']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" value="<?php echo $getbgapv['attach_file']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <button class="btn btn-danger" onclick="deletedata('<?php echo $getbgapv['id']; ?>','fd','<?php echo $getbgapv['td_amt']; ?>');" style="margin-top: 22px;">X</button>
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
                                                            <option value="EMD">EMD</option>
                                                            <option value="CPBG">CPBG</option>
                                                            <option value="TC">TC</option>
                                                            <option value="TD">TD</option>
                                                            <option value="RTGS">RTGS</option>
                                                            <option value="Others">Others</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 14px;" id="secmsg"></strong>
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
                                                        <strong style="color:red;font-size: 14px;" id="typemsg"></strong>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <!-- edit section end-->
                                            <div class="col-lg-3" style="float: right;">
                                                <div class="form-group">
                                                    <label for="totl_amnt">Total Amount</label>
                                                    <input type="text" name="totl_amnt" id="totl_amnt" value="<?php if (isset($_GET['id'])) {
                                                                                                                    echo $count_bg->totl_amnt;
                                                                                                                } ?>" class="form-control totl_amnt" placeholder="Total Amount" readonly>
                                                    <div class="col-md-12" id="errortotlamnt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 14px;" id="totlamntmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "upsprsbmt";
                                                                } else {
                                                                    echo "spbgsbmt";
                                                                } ?>" id="<?php if (isset($_GET['id'])) {
                                                                                echo "upsprsbmt";
                                                                            } else {
                                                                                echo "spbgsbmt";
                                                                            } ?>" value="<?php if (isset($_GET['id'])) {
                                                                                                echo "UPDATE";
                                                                                            } else {
                                                                                                echo "Submit";
                                                                                            } ?>" class="btn btn-success float-right mb-2 mr-2">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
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
            var tender = $("#spbg_tender_no").val();
            var orgnstion = $("#orgnstion").val();
            if (tender != '' && secrytpe != '') {
                if (x < max_fields) { //max input box allowed
                    x++; //text box increment
                    a++;
                    $(wrapper).append('<div class="col-lg-12" id="append" style="padding:5px;"><div class="col-lg-4" id="hdslct"><div class="form-group"><label for="secrytpe" style="font-size: 10px; font-weight: 700;">Secury Type</label><select name="secrytpe[]" id="secrytpe' + x + '" data-id="' + x + '" class="form-control secrytpe"><option value="">---Select---</option><option value="FD">FD</option><option value="BG">BG</option><option value="EMD">EMD</option><option value="CPBG">CPBG</option><option value="DD">DD</option><option value="TC">TC</option><option value="TD">TD</option><option value="RTGS">RTGS</option><option value="Others">Others</option></select></div></div><button class="btn btn-danger remove_crdgn"  style="margin-top: 22px;" id="' + a + '" >X</button><div id="getdetails' + x + '" ></div></div>');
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
                $('#spbg_tender_no').css("border", "1px solid #ec1313");
                $('#spbg_tender_no').focus();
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
        // security details on change og security type changes
        $(".secrytpe").change(function() {
            var secrytpe = $("#secrytpe").val();
            var spbg_tender_no = $("#spbg_tender_no").val();
            var orgnstion = $("#orgnstion").val();
            if (secrytpe != "" && spbg_tender_no != "") {
                $('.getdetails').load('getsecurity_details.php?secrytpe=' + secrytpe + '&id=' + 1 + '&organisation=' + orgnstion).fadeIn('fast');
            } else if (secrytpe == "" || orgnstion == "") {
                $("#orgnstionmsg").html("! Please Select Organization");
                $("#errororgnstion").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            }
        });
        // security details on organisation changes
        $("#orgnstion").change(function() {
            var secrytpe = $("#secrytpe").val();
            var spbg_tender_no = $("#spbg_tender_no").val();
            var orgnstion = $("#orgnstion").val();
            if (secrytpe != "" && spbg_tender_no != "") {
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
<script type="text/javascript">
    function deletedata(val, type, amt) {
        var totalamt = $('#totl_amnt').val();
        var parameter = 'deletespbgaction';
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

    $(function() {
        $('#datetimepicker,#datetimepicker2,#datetimepicker3,#datetimepicker4').datetimepicker({
            format: 'YYYY-MM-DD',
        });
    });
</script>