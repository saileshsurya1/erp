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
$sub_sub_module  = "SPBG";
// End
?>

<title><?php if (isset($_GET['id'])) {
            echo "Update spbg :";
        } else {
            echo "spbg Details :";
        } ?> : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
<?php
if (isset($_POST['upsprsbmt'])) { //Submit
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
    $tcCount = '';
    $tdCount = '';
    $rtgsCount = '';
    $othrsCount = '';

    $updtmn = mysqli_query($con, "UPDATE `fin_spbgdtls` SET `orgnstion` = '$orgnstion', `spbgpreprd_dt` = '$spbgpreprd_dt', `spbgd_dt` = '$spbgd_dt', `spbg_amnt` = '$spbg_amnt', `spbg_tender_no` = '$spbg_tender_no', `spbg_dept` = '$spbg_dept', `state_spbg` = '$state_spbg', `totl_amnt` = '$totl_amnt', `return_dt` = '$return_dt', `created_by` = '$created_by', `created_on` = '$created_on', `stage_no` = '$stage_no', `status` = '$status' WHERE `id` = '$spbg_id'");
    if ($updtmn) {
        $z = count($_POST['seconderyid']);
        $attacharray = 0;
        for ($x = 0; $x < $z; $x++) {
            if ($_POST['seconderyid'][$x] != '') {
                $seconderyid = $_POST['seconderyid'][$x];
                $getdata = mysqli_query($con, "SELECT `secrytpe` FROM `fin_spbgapndtls` WHERE `id` = $seconderyid ");
                $ftch = mysqli_fetch_object($getdata);
                $security_typedata = $ftch->secrytpe;
                if ($security_typedata == 'FD') {
                    $fdamt_usdg = mysqli_real_escape_string($con, $_POST['usd_amntfd'][$x]);
                    $updateQuery = mysqli_query($con, "UPDATE `fin_spbgapndtls` SET `fdamt_usdg` = '" . $fdamt_usdg . "' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'");
                } elseif ($security_typedata == 'DD') {
                    $ddamt_usdg = mysqli_real_escape_string($con, $_POST['amtusd_dd'][$x]);
                    $updateQuerydd = mysqli_query($con, "UPDATE `fin_spbgapndtls` SET `fdamt_usdg` = '" . $ddamt_usdg . "' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'");
                } elseif ($security_typedata == "TC") {
                    if ($tcCount == '') {
                        $tcCount = 0;
                    } else {
                        $tcCount++;
                    }
                    $attach_file = $_FILES['attach_file_edit']['name'][$attacharray];
                    $tc_no = mysqli_real_escape_string($con, $_POST['doc_no_edit_tc'][$x]);
                    $tc_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg_tc'][$x]);

                    // Check if a new file was uploaded; if not, retain the existing file.
                    $attach_file = !empty($_FILES['attach_file_edit']['name'][$attacharray]) ? $_FILES['attach_file_edit']['name'][$attacharray] : null;

                    if ($attach_file) {
                        // If there's a new file, proceed with the full update including the attach_file field.
                        $updateQuery = "UPDATE `fin_spbgapndtls` SET `docno_emd`='" . $_POST['doc_no_edit_tc'][$tcCount] . "', `amtfd_emd`= '" . $_POST['fdamt_usdg_tc'][$tcCount] . "', `attach_file`='$attach_file' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'";
                        $updateResult = mysqli_query($con, $updateQuery);
                    } else {
                        // If no new file, update without modifying the attach_file field.
                        $updateQuery = "UPDATE `fin_spbgapndtls` SET `docno_emd`='" . $_POST['doc_no_edit_tc'][$tcCount] . "', `amtfd_emd`= '" . $_POST['fdamt_usdg_tc'][$tcCount] . "' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'";
                        $updateResult = mysqli_query($con, $updateQuery);
                    }

                    if (!$updateResult) {
                        echo "Database update failed: " . mysqli_error($con);
                    }
                    $attacharray++;
                } elseif ($security_typedata == "TD") {
                    if ($tdCount == '') {
                        $tdCount = 0;
                    } else {
                        $tdCount++;
                    }
                    $attach_file = $_FILES['attach_file_edit']['name'][$attacharray];
                    $td_no = mysqli_real_escape_string($con, $_POST['doc_no_edit_td'][$x]);
                    $td_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg_td'][$x]);
                    // Check if a new file was uploaded; if not, retain the existing file.
                    $attach_file = !empty($_FILES['attach_file_edit']['name'][$attacharray]) ? $_FILES['attach_file_edit']['name'][$attacharray] : null;

                    if ($attach_file) {
                        // If there's a new file, proceed with the full update including the attach_file field.
                        $updateQuery = "UPDATE `fin_spbgapndtls` SET `docno_emd`='" . $_POST['doc_no_edit_td'][$tdCount] . "', `amtfd_emd`= '" . $_POST['fdamt_usdg_td'][$tdCount] . "', `attach_file`='$attach_file' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'";
                        $updateResult = mysqli_query($con, $updateQuery);
                    } else {
                        // If no new file, update without modifying the attach_file field.
                        $updateQuery = "UPDATE `fin_spbgapndtls` SET `docno_emd`='" . $_POST['doc_no_edit_td'][$tdCount] . "', `amtfd_emd`= '" . $_POST['fdamt_usdg_td'][$tdCount] . "' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'";
                        $updateResult = mysqli_query($con, $updateQuery);
                    }
                    if (!$updateResult) {
                        echo "Database update failed: " . mysqli_error($con);
                    }
                    $attacharray++;
                } elseif ($security_typedata == "RTGS") {
                    if ($rtgsCount == '') {
                        $rtgsCount = 0;
                    } else {
                        $rtgsCount++;
                    }
                    $attach_file = $_FILES['attach_file_edit']['name'][$attacharray];
                    $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no_edit_rtgs'][$x]);
                    $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg_rtgs'][$x]);
                    $attach_file = !empty($_FILES['attach_file_edit']['name'][$attacharray]) ? $_FILES['attach_file_edit']['name'][$attacharray] : null;

                    if ($attach_file) {
                        // If there's a new file, proceed with the full update including the attach_file field.
                        $updateQuery = "UPDATE `fin_spbgapndtls` SET `docno_emd`='" . $_POST['doc_no_edit_rtgs'][$rtgsCount] . "', `amtfd_emd`= '" . $_POST['fdamt_usdg_rtgs'][$rtgsCount] . "', `attach_file`='$attach_file' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'";
                    } else {
                        // If no new file, update without modifying the attach_file field.
                        $updateQuery = "UPDATE `fin_spbgapndtls` SET `docno_emd`='" . $_POST['doc_no_edit_rtgs'][$rtgsCount] . "', `amtfd_emd`= '" . $_POST['fdamt_usdg_rtgs'][$rtgsCount] . "' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'";
                    }
                    $updateResult = mysqli_query($con, $updateQuery);

                    if (!$updateResult) {
                        echo "Database update failed: " . mysqli_error($con);
                    }
                    $attacharray++;
                } elseif ($security_typedata == "Others") {
                    if ($othrsCount == '') {
                        $othrsCount = 0;
                    } else {
                        $othrsCount++;
                    }
                    $attach_file = $_FILES['attach_file_edit']['name'][$attacharray];
                    $othr_no = mysqli_real_escape_string($con, $_POST['doc_no_edit_othrs'][$x]);
                    $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg_others'][$x]);
                    $attach_file = !empty($_FILES['attach_file_edit']['name'][$attacharray]) ? $_FILES['attach_file_edit']['name'][$attacharray] : null;

                    if ($attach_file) {
                        // If there's a new file, proceed with the full update including the attach_file field.
                        $updateQuery = "UPDATE `fin_spbgapndtls` SET `docno_emd`='" . $_POST['doc_no_edit_othrs'][$othrsCount] . "', `amtfd_emd`= '" . $_POST['fdamt_usdg_others'][$othrsCount] . "', `attach_file`='$attach_file' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'";
                    } else {
                        // If no new file, update without modifying the attach_file field.
                        $updateQuery = "UPDATE `fin_spbgapndtls` SET `docno_emd`='" . $_POST['doc_no_edit_othrs'][$othrsCount] . "', `amtfd_emd`= '" . $_POST['fdamt_usdg_others'][$othrsCount] . "' WHERE `id` = '" . $seconderyid . "' AND `secrytpe` = '" . $security_typedata . "'";
                    }
                    $updateResult = mysqli_query($con, $updateQuery);

                    if (!$updateResult) {
                        echo "Database update failed: " . mysqli_error($con);
                    }
                    $attacharray++;
                }
            }
        }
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
                $spbgid = "SPBG_" . $spbg_id;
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
                    $avl_remnfd_amt = $fdamount - $fdamt_usdg;
                    $fd_query = "SELECT `fd_attch` FROM `fin_fddtls` WHERE `id` = '$docno_emd'";
                    $fd_result = mysqli_query($con, $fd_query);
                    $fd_data = mysqli_fetch_assoc($fd_result);
                    $fd_attachment = $fd_data['fd_attch'];
                    $spbg_fdinsert_id = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `docno_emd`, `secrytpe`, `amtfd_emd`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$spbg_id', '$doc_no', '$secrytpe', '$fdamount', '$ramtfd_emd', '$fdamt_usdg', '0', '$created_by', '$created_on', '0', '$fd_attachment')");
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
                        }
                    }
                }
                //Bg section

                elseif ($_POST['secrytpe'][$i] == "BG") {
                    $bgid = $_POST['doc_no'][$i]; //Bg id 
                    $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$bgid'");
                    if (mysqli_num_rows($bgdetails) > 0) {
                        // while ($bgdetai = mysqli_fetch_object($bgdetails)) {
                        $doc_no = $_POST['doc_no'][$i];
                        $secrytpe = $_POST['secrytpe'][$i];
                        $amtfd = $_POST['spbg_amnt'][$i];
                        $avl_remn_amt = $_POST['avl_remn_amt'][$i];
                        $fdamount = $_POST['amtfd_emd'][$i];
                        $amt_usdg = $_POST['spbg_amnt'][$i];
                        $ramt_emd = $_POST['ramt_emd'][$i];
                        $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                        $ramtfd_emd = $_POST['ramtfd_emd'][$i]; //not in used
                        $bgdtlsid = $bgdetai->id; //from which security id is converted
                        $spbg_bginsert_id = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `docno_emd`, `secrytpe`, `amtfd_emd`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_emd`, `created_by`, `created_on`, `status`) VALUES ('$spbg_id', '$doc_no', '$secrytpe', '$fdamount', '$ramtfd_emd', '$fdamt_usdg', '0', '$created_by', '$created_on','0')");
                        //  }
                        if ($spbg_bginsert_id > 0) {
                            $bgdetailstables = mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='3' WHERE `bg_id`='$bgid'");
                            $bgtable = mysqli_query($con, "UPDATE `fin_bgdtls` SET `bg_used_status`='1' WHERE `id`='$bgid'");
                            $bgdetailss = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
                            $bgdetail = mysqli_fetch_object($bgdetailss);
                            $secamount = $_POST['amtfd_emd'][$i];
                            //$rmng_amount = $bgdetai->fd_amount - $bgdetai->fd_usedamt;
                            $securityno = "SPBG_" . $spbg_id;
                            $bgamount = $_POST['fd_amount'][$i];
                            $bgamt_usdg = $_POST['fdremnamt'][$i];
                            $ramtfd_emd = $_POST['remaing_fdamt'][$i]; //not in used

                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','" . $spbg_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $bgamount . "','" . $bgamt_usdg . "','" . $ramtfd_emd . "','" . $created_on . "','0')"); //insert to fd used table
                            if ($ifdusd) {
                                $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_bg_useddetail` WHERE `bg_id`='$bgid' and `status` != '2'");
                                $rmnvl = mysqli_fetch_object($slctqrmn);
                                //$bgusdamt = $rmnvl->fd_usedamt;
                                $ttlamount = $bgdetail->totl_amnt;
                                $strrmn = $bgdetail->totl_amnt - $fdamt_usdg;
                                $updtfde = mysqli_query($con, "UPDATE `fin_bgdtls` SET `totl_amnt`='" . $ttlamount . "',`remaingbg_amt`='$strrmn' WHERE `id`='$bgid'");
                            }
                        }
                    }
                }
                //DD Section 
                elseif ($_POST['secrytpe'][$i] == "DD") {
                    $docno_emd = $_POST['doc_no'][$i];
                    $secrytpe = $_POST['secrytpe'][$i];
                    $amtfd_emd = $_POST['amtfd_emd'][$i];
                    $avl_remnfd_amt = $_POST['fdremnamt'][$i];
                    $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                    if (isset($_POST['amtfd_emd'][$i], $_POST['fdamt_usdg'][$i])) {
                        $ramtfd_emd = $_POST['amtfd_emd'][$i] - $_POST['fdamt_usdg'][$i];
                    } else {
                        $ramtfd_emd = 0; // or handle appropriately
                    }
                    $spbg_ddinsert_id = mysqli_query($con, "INSERT INTO fin_spbgapndtls (spbg_id, docno_emd, secrytpe, amtfd_emd, avl_remnfd_amt, fdamt_usdg, ramtfd_emd, created_by, created_on) VALUES ('$spbg_id', '$docno_emd', '$secrytpe', '$amtfd_emd', '$avl_remnfd_amt', '$fdamt_usdg', '$ramtfd_emd', '$created_by', '$created_on')");
                    if ($spbg_ddinsert_id > 0) {
                        $ddid = $_POST['doc_no'][$i];
                        $secamount = $_POST['amtfd_emd'][$i];
                        $securityno = "SPBG_" . $spbg_id;
                        $dddetails = mysqli_query($con, "SELECT * FROM `fin_dddtls` WHERE `id`='$ddid'");
                        $dddetai = mysqli_fetch_object($dddetails);
                        $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','" . $spbg_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $dddetai->dd_amt . "','" . $dddetai->dd_amt . "','','" . $created_on . "','0')"); //insert to fd used table
                        if ($ifdusd) {
                            $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `dd_used_status`='1' WHERE `id`='$ddid'");
                            $dddtetaisl = mysqli_fetch_object($updtfde);
                        }
                    }
                }
                //Emd Section
                elseif ($_POST['secrytpe'][$i] == "EMD") {
                    $emd_id = $_POST['doc_no'][$i]; //Bg id 
                    $emddetails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$emd_id'");
                    if (mysqli_num_rows($emddetails) > 0) {
                        // while ($emddetai = mysqli_fetch_object($emddetails)) {
                        $type_details_id = $emddetai->id; // from which security id is converted
                        $converted_from_type = 'EMD'; // from which security type is converted
                        $secrytpe = "EMD";
                        $docno_emd = $_POST['doc_no'][$i]; // EMD id
                        $amtfd_emd = $_POST['amtfd_emd'][$i];
                        $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                        $spbg_emdinsert_id = mysqli_query($con, "INSERT INTO fin_spbgapndtls (`spbg_id`, `type_details_id`, `converted_from_type`, `secrytpe`, `docno_emd`, `amtfd_emd`, `fdamt_usdg`, `created_by`, `created_on`) VALUES ('$spbg_id', '$type_details_id', '$converted_from_type', '$secrytpe', '$docno_emd', '$amtfd_emd', '$fdamt_usdg', '$created_by', '$created_on')");
                        // }
                        if ($spbg_emdinsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='3' WHERE `emd_id`='$emd_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_emddtls` SET `emd_used_status`='1' WHERE `id`='$emd_id'");
                            $emddetails = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emd_id'");
                            $emddetai = mysqli_fetch_object($emddetails);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $spbg_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_emd_useddetail`(`emd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($emd_id, 'EMD','" . $spbg_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $emddetai->emd_amnt . "','" . $emddetai->emd_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                }
                //CPBG section
                elseif ($_POST['secrytpe'][$i] == "CPBG") {
                    $cpbg_id = $_POST['doc_no'][$i]; //Bg id 
                    $cpbgdetails = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$cpbg_id'");
                    if (mysqli_num_rows($cpbgdetails) > 0) {
                        //while ($cpbgdetai = mysqli_fetch_object($cpbgdetails)) {
                        $type_details_id = $cpbgdetai->id; // from which security id is converted
                        $converted_from_type = 'CPBG'; // from which security type is converted
                        $secrytpe = "CPBG";
                        $docno_emd = $_POST['doc_no'][$i]; // EMD id
                        $amtfd_emd = $_POST['amtfd_emd'][$i];
                        $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                        $aps_cpbginsert_id = mysqli_query($con, "INSERT INTO fin_spbgapndtls (spbg_id, type_details_id, converted_from_type, secrytpe, docno_emd, amtfd_emd, fdamt_usdg, created_by, created_on) VALUES ('$spbg_id', '$type_details_id', '$converted_from_type', '$secrytpe', '$docno_emd', '$amtfd_emd', '$fdamt_usdg', '$created_by', '$created_on')");
                        //}
                        if ($aps_cpbginsert_id > 0) {
                            $emddetailstables = mysqli_query($con, "UPDATE `fin_cpbgapndtls` SET `status`='3' WHERE `cpbg_id`='$cpbg_id'");
                            $emdtable = mysqli_query($con, "UPDATE `fin_cpbgdtls` SET `cpbg_used_status`='1' WHERE `id`='$cpbg_id'");
                            $cpbgdetailss = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id`='$cpbg_id'");
                            $cpbgddetai = mysqli_fetch_object($cpbgdetailss);
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_" . $spbg_id;
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_cpbg_useddetail`(`cpbg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($cpbg_id,'CPBG','" . $spbg_id . "','SPBG','" . $securityno . "','" . $secamount . "','','','','" . $cpbgddetai->emd_amnt . "','" . $cpbgddetai->cpbg_amnt . "','','" . $created_on . "','0')"); //insert to fd used table
                        }
                    }
                }
                //TC section
                elseif ($secrytpe == "TC") {
                    if ($tcCount == '') {
                        $tcCount = 0;
                    } else {
                        $tcCount++;
                    }
                    $attach_file = $_FILES['attach_file']['name'][$attacharray];
                    $attacharray++;
                    $tc_no = mysqli_real_escape_string($con, $_POST['doc_no_add_tc'][$i]);
                    $tc_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$spbg_id', '$secrytpe', '" . $_POST['doc_no_add_tc'][$tcCount] . "', '$tc_amty', '$created_by', '$created_on', '1', '$attach_file')");
                    if (!$insroth) {
                        echo "Database insert failed: " . mysqli_error($con);
                    }
                } elseif ($secrytpe == "TD") {
                    if ($tdCount == '') {
                        $tdCount = 0;
                    } else {
                        $tdCount++;
                    }
                    $attach_file = $_FILES['attach_file']['name'][$attacharray];
                    $attacharray++;
                    $td_no = mysqli_real_escape_string($con, $_POST['doc_no_add_td'][$i]);
                    $td_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$spbg_id', '$secrytpe', '" . $_POST['doc_no_add_td'][$tdCount] . "', '$td_amty', '$created_by', '$created_on', '1', '$attach_file')");
                    if (!$insroth) {
                        echo "Database insert failed: " . mysqli_error($con);
                    }
                } elseif ($secrytpe == "RTGS") {
                    if ($rtgsCount == '') {
                        $rtgsCount = 0;
                    } else {
                        $rtgsCount++;
                    }
                    $attach_file = $_FILES['attach_file']['name'][$attacharray];
                    $attacharray++;
                    $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no_add_rtgs'][$i]);
                    $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$spbg_id', '$secrytpe', '" . $_POST['doc_no_add_rtgs'][$rtgsCount] . "', '$rtgs_amt', '$created_by', '$created_on', '1', '$attach_file')");
                    if (!$insroth) {
                        echo "Database insert failed: " . mysqli_error($con);
                    }
                } elseif ($secrytpe == "Others") {
                    if ($othrsCount == '') {
                        $othrsCount = 0;
                    } else {
                        $othrsCount++;
                    }
                    $attach_file = $_FILES['attach_file']['name'][$attacharray];
                    $attacharray++;
                    $othr_no = mysqli_real_escape_string($con, $_POST['doc_no_add_othrs'][$i]);
                    $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

                    $insroth = mysqli_query($con, "INSERT INTO `fin_spbgapndtls`(`spbg_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`, `status`, `attach_file`) VALUES ('$spbg_id', '$secrytpe', '" . $_POST['doc_no_add_othrs'][$othrsCount] . "', '$othr_amt', '$created_by', '$created_on', '1', '$attach_file')");
                    if (!$insroth) {
                        echo "Database insert failed: " . mysqli_error($con);
                    }
                }
            }
        }
        //$last_id = $spbg_insert_id;
        $message = "SPBG Number : SPBG_" . $spbg_id . " Has Been Updated Successfully";
        $hold_days = "0";
        $hold_end_date = "0000-00-00";
        $remark =  "Request Updated";
        $stage_no = "0";
        $check_status = "0";
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $history_query = "INSERT INTO `fin_spbg_enquiry_msgs`(`spbg_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `check_status`, `ip_address`) VALUES ('$spbg_id', '$message', '$hold_days', '$created_on', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$check_status', '$ip_address')";
        $history_sql = mysqli_query($con, $history_query);
        // All Activity Details Santosh
        $sts_dtls        = "Updated";
        $sub_sub_module2 = "Update SPBG";
        $module_dtls     = "finance/security/spbg_processing/viewspbg.php?id=" . $spbg_id ;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
        // End

        if ($history_sql) {
            ///*******notification add*********///
            $menuurl = "finance/security/spbg_processing/allspbg.php";
            $menuid = getMenuById($con, $menuurl);
            $empid = $_SESSION['ERP_SESS_ID'];
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $reqamount = mysqli_real_escape_string($con, $_POST['spbg_amnt']);
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $emp_dtls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            $status_type = "Updated";
            $req_no = '';
            $spbgamount = $_POST['spbg_amnt'];
            $approval_date = date("Y-m-d H:i:s");
            $notificationmsg = "SPBG Number : SPBG_" . $spbg_id . "of Amount RS" . $spbgamount . " is created by:  " . $created_nm . " and is pending for 1st approval in your side";
            saveNotice($con, $spbg_id, "SPBG", $req_no, $menuurl, $request_amount, $notificationmsg, $employeeid, $empid, $approval_date);
            echo "<script>alert('SPBG Data Has Been Updated Successfully')</script>";
            echo "<script>";
            echo "document.location='allspbg.php?'";
            echo "</script>";
        } else {
            echo "<script>alert('SPBG Data Can't Be Updated')</script>";
            echo "<script>";
            echo "document.location='allspbg.php?'";
            echo "</script>";
        }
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

                                                $sqlbgapd = mysqli_query($con, "SELECT x.*, y.id AS seconderyid, y.* FROM `fin_spbgdtls` x, `fin_spbgapndtls` y WHERE x.`id`= y.`spbg_id` AND y.`spbg_id` ='$spbg_id'");
                                                $count_bg = mysqli_num_rows($sqlbgapd);
                                                if ($count_bg > 0) {
                                                    $x = 1;
                                                    while ($getbgapv = mysqli_fetch_array($sqlbgapd)) {

                                                ?>
                                                        <input type="hidden" name="seconderyid[]" id="seconderyid" value="<?php echo $getbgapv['seconderyid']; ?>">
                                                        <div class="col-lg-12">
                                                            <div class="table-responsive">
                                                                <?php if ($getbgapv['secrytpe'] == 'FD') {
                                                                    $organisation = $getbgapv['orgnstion'];
                                                                    $fdno_emd = $getbgapv['docno_emd'];
                                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdno_emd'") or die(mysqli_error($con));
                                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                                        $name = $details['fd_no'];
                                                                        $amount = $getbgapv['amtfd_emd'];
                                                                        $ramtfd_emd = $getbgapv['avl_remnfd_amt'];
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
                                                                                        <input class="form-control" name="doc_no[]" value="<?php echo $name; ?>" readonly>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" readonly class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $details['remaingfd_amt']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="usd_amntfd[]" class="form-control tolval" placeholder="Amount Used" value="<?php echo $usedamt; ?>">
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
                                                                    $bgno_emd = $getbgapv['docno_emd'];
                                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'");
                                                                    while ($detailsbg = mysqli_fetch_array($sqs)) {
                                                                        $name = $detailsbg['bgdoc_no'];
                                                                        $amount = $detailsbg['bg_amnt'];
                                                                        $ramtfd_emd = 0.00;
                                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                                        $id = $detailsbg['id'];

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
                                                                                <!--<th>Attach</th>
                                                                                <th>Action</th>-->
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
                                                                                        <input type="text" readonly id="usd_amt" class="form-control tolval" placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $detailsbg['bgexpr_dt']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" readonly value="<?php echo $detailsbg['bg_bnknm']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="status[]" id="status" class="form-control" placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <!--<td>
                                                                                    <div>
                                                                                        <input type="text" name="bg_attch[]" id="bg_attch" class="form-control" placeholder="Attach File" readonly value="<?php //echo $detailsbg['bg_attch']; 
                                                                                                                                                                                                            ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id']; 
                                                                                                                                            ?>','BG','<?php //echo $getbgapv['amtbg_emd']; 
                                                                                                                                                        ?>');" style="margin-top: 22px;">X</button>
                                                                                    </div>
                                                                                </td>-->
                                                                            </tr>
                                                                        </table>
                                                                <?php }
                                                                } ?>
                                                                <?php if ($getbgapv['secrytpe'] == 'DD') {
                                                                    $organisation = $getbgapv['orgnstion'];
                                                                    $ddno_emd = $getbgapv['docno_emd'];
                                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$ddno_emd'") or die(mysqli_error($con));
                                                                    while ($detailsdd = mysqli_fetch_array($sqs)) {
                                                                        $name = $detailsdd['dd_no'];
                                                                        $amount = $detailsdd['dd_amt'];
                                                                        $ramtdd_spbg = 0.00;
                                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                                        $id = $detailsdd['id'];
                                                                ?>
                                                                        <table id="aptbl" class="table table-bordered" border="1">
                                                                            <tr>
                                                                                <th>DD Doc No</th>
                                                                                <th>Amount</th>
                                                                                <!--<th>Actual Remaining Amt</th>-->
                                                                                <th>Used Amount</th>
                                                                                <!--<th>Remaining Amt</th>-->
                                                                                <th>Expiry Date</th>
                                                                                <th>Bank Name</th>
                                                                                <th>Bank Ifsc</th>
                                                                                <th>Status</th>
                                                                                <th>Attach</th>
                                                                            </tr>
                                                                            <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                                <td>
                                                                                    <div class="loadsub1">
                                                                                        <input class="form-control" readonly value="<?php echo $name; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" required placeholder="Amount" value="<?php echo $detailsdd['dd_amt']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <!-- <td>
                                                                                    <div>
                                                                                        <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php //echo $detailsdd['dd_amt']; 
                                                                                                                                                                                                                                        ?>">
                                                                                    </div>
                                                                                </td>-->
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="amtusd_dd[]" class="form-control tolval" placeholder="Amount Used" autocomplete="off" value="<?php echo $getbgapv['fdamt_usdg']; ?>" required>
                                                                                    </div>
                                                                                </td>
                                                                                <!-- <td>
                                                                                    <div>
                                                                                        <input type="text" name="ramtfd_cpbg[]" id="ramtfd_cpbg" readonly class="form-control" placeholder="Remaining Amount" autocomplete="off" required value="<?php //echo $ramtdd_spbg; 
                                                                                                                                                                                                                                                    ?>">
                                                                                    </div>
                                                                                </td>-->
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="expirybd_date[]" id="expirybd_date" readonly class="form-control" placeholder="Expiry Date" autocomplete="off" required value="<?php echo $detailsdd['ddexpr_date']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bank_name[]" id="bank_name" readonly class="form-control" placeholder="Bank Name" autocomplete="off" required value="<?php echo $detailsdd['dd_banknm']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="bank_ifsc[]" id="bank_ifsc" readonly class="form-control" placeholder="Bank IFSC" autocomplete="off" required value="<?php echo $detailsdd['dd_bnkifsc']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="status[]" id="status" readonly class="form-control" placeholder="Status" autocomplete="off" required value="<?php echo "Live"; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="attach_file[]" id="attach_file" readonly class="form-control" placeholder="Attach File" autocomplete="off" required value="<?php echo $detailsdd['dd_attch']; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <!--<td>
                                                                                    <div>
                                                                                        <button class="btn btn-danger" onclick="deletedata('<?php echo $getbgapv['id']; ?>','DD','<?php echo 5; ?>');" style="margin-top: 22px;">X</button>
                                                                                    </div>
                                                                                </td>-->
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
                                                                                        <input type="text" name="amtfd_emd[]" class="form-control" readonly value="<?php echo $amount; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="amtusd_emd[]" id="usd_amt" class="form-control tolval" readonly placeholder="Amount Used" autocomplete="off" value="<?php echo $amount; ?>">
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                <?php }
                                                                } ?>
                                                                <?php if ($getbgapv['secrytpe'] == 'CPBG') {
                                                                    $organisation = $getbgapv['orgnstion'];
                                                                    $emdid = $getbgapv['docno_emd'];
                                                                    $emdsqs = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id`='$emdid'") or die(mysqli_error($con));
                                                                    while ($cpbgdetails = mysqli_fetch_array($emdsqs)) {
                                                                        $name = "CPBG_" . $cpbgdetails['id'];
                                                                        $amount = $cpbgdetails['cpbg_amnt'];

                                                                ?>
                                                                        <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                            <tr>
                                                                                <th width="11%">CPBG Doc No</th>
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
                                                                                        <input type="text" name="amtfd_emd[]" class="form-control" readonly value="<?php echo $amount; ?>">
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <div>
                                                                                        <input type="text" name="amtusd_emd[]" id="usd_amt" class="form-control tolval" readonly placeholder="Amount Used" autocomplete="off" value="<?php echo $amount; ?>">
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                <?php }
                                                                } ?>
                                                                <?php
                                                                if ($getbgapv['secrytpe'] == 'TD') {
                                                                    $docname = 'TD';
                                                                ?>
                                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th width="21%"><?php echo $docname; ?> Doc No</th>
                                                                            <th width="21%">Amount</th>
                                                                            <th width="28%">Attach</th>
                                                                            <!--<th width="18%">Action</th>-->
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control detailsamt" name="doc_no_edit_td[]" id="doc_no" placeholder="Document Numbert" value="<?php echo $getbgapv['docno_emd']; ?>">
                                                                                    <!--<input type="hidden" name="secrytpe[]" id="secrytpe" value="TD" class="form-control">-->
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" name="fdamt_usdg_td[]" id="fdamt_usdg" placeholder="Actual Amount" value="<?php echo $getbgapv['amtfd_emd']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="file" name="attach_file_edit[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" value="<?php echo $getbgapv['attach_file']; ?>">
                                                                                    <?php if (isset($_GET['id'])) { ?>
                                                                                        <br>
                                                                                        <span><a href="../uploads/<?php echo $getbgapv['attach_file'];  ?>" target="_blank"><?php echo $getbgapv['attach_file'];  ?></a></span>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </td>
                                                                            <!--<td>
                                                                                <div>
                                                                                    <button class="btn btn-danger" onclick="deletedata('<?php // echo $getbgapv['id']; 
                                                                                                                                        ?>','fd','<?php //echo $getbgapv['td_amt']; 
                                                                                                                                                    ?>');" style="margin-top: 22px;">X</button>
                                                                                </div>
                                                                            </td>-->
                                                                        </tr>
                                                                    </table>
                                                                <?php } elseif ($getbgapv['secrytpe'] == 'TC') {
                                                                    $docname = 'TC';
                                                                ?>
                                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th width="21%"><?php echo $docname; ?> Doc No</th>
                                                                            <th width="21%">Amount</th>
                                                                            <th width="28%">Attach</th>
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control detailsamt" name="doc_no_edit_tc[]" id="doc_no" placeholder="Document Number" value="<?php echo $getbgapv['docno_emd']; ?>">
                                                                                    <!--<input type="hidden" name="secrytpe[]" id="secrytpe" value="TC" class="form-control">-->
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" name="fdamt_usdg_tc[]" id="fdamt_usdg" placeholder="Actual Amount" value="<?php echo $getbgapv['amtfd_emd']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="file" name="attach_file_edit[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off">
                                                                                    <?php if (isset($_GET['id']) && !empty($getbgapv['attach_file'])) { ?>
                                                                                        <br>
                                                                                        <span><a href="../uploads/<?php echo $getbgapv['attach_file']; ?>" target="_blank"><?php echo $getbgapv['attach_file']; ?></a></span>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                <?php } elseif ($getbgapv['secrytpe'] == 'RTGS') {
                                                                    $docname = 'RTGS';
                                                                ?>
                                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th width="21%"><?php echo $docname; ?> Doc No</th>
                                                                            <th width="21%">Amount</th>
                                                                            <th width="28%">Attach</th>
                                                                            <!--<th width="18%">Action</th>-->
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control detailsamt" name="doc_no_edit_rtgs[]" id="doc_no" placeholder="Document Numbert" value="<?php echo $getbgapv['docno_emd']; ?>">
                                                                                    <!--<input type="hidden" name="secrytpe[]" id="secrytpe" value="RTGS" class="form-control">-->
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" name="fdamt_usdg_rtgs[]" id="fdamt_usdg" placeholder="Actual Amount" value="<?php echo $getbgapv['amtfd_emd']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="file" name="attach_file_edit[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" value="<?php echo $getbgapv['attach_file']; ?>">
                                                                                    <?php if (isset($_GET['id'])) { ?>
                                                                                        <br>
                                                                                        <span><a href="../uploads/<?php echo $getbgapv['attach_file'];  ?>" target="_blank"><?php echo $getbgapv['attach_file'];  ?></a></span>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </td>
                                                                            <!--<td>
                                                                                <div>
                                                                                    <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id']; 
                                                                                                                                        ?>','fd','<?php //echo $getbgapv['td_amt']; 
                                                                                                                                                    ?>');" style="margin-top: 22px;">X</button>
                                                                                </div>
                                                                            </td>-->
                                                                        </tr>
                                                                    </table>
                                                                <?php } elseif ($getbgapv['secrytpe'] == 'Others') {
                                                                    $docname = 'Others';
                                                                ?>
                                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th width="21%"><?php echo $docname; ?> Doc No</th>
                                                                            <th width="21%">Amount</th>
                                                                            <th width="28%">Attach</th>
                                                                            <!--<th width="18%">Action</th>-->
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control detailsamt" name="doc_no_edit_othrs[]" id="doc_no" placeholder="Document Numbert" value="<?php echo $getbgapv['docno_emd']; ?>">
                                                                                    <!--<input type="hidden" name="secrytpe[]" id="secrytpe" value="Others" class="form-control">-->
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" name="fdamt_usdg_others[]" id="fdamt_usdg" placeholder="Actual Amount" value="<?php echo $getbgapv['amtfd_emd']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="file" name="attach_file_edit[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" value="<?php echo $getbgapv['attach_file']; ?>">
                                                                                    <?php if (isset($_GET['id'])) { ?>
                                                                                        <br>
                                                                                        <span><a href="../uploads/<?php echo $getbgapv['attach_file'];  ?>" target="_blank"><?php echo $getbgapv['attach_file'];  ?></a></span>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </td>
                                                                            <!--<td>
                                                                                <div>
                                                                                    <button class="btn btn-danger" onclick="deletedata('<?php //echo $getbgapv['id']; 
                                                                                                                                        ?>','fd','<?php //echo $getbgapv['td_amt']; 
                                                                                                                                                    ?>');" style="margin-top: 22px;">X</button>
                                                                                </div>
                                                                            </td>-->
                                                                        </tr>
                                                                    </table>
                                                                <?php
                                                                } ?>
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