<?php
require_once('../../auth.php');
require_once('../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
?>
<title>Edit BG : Suryam Group</title>
<?php
// Update
if (isset($_POST['editbgsbmt'])) {
    $bg_id = $_GET['id'];
    $orgnstion = mysqli_real_escape_string($con, $_POST['orgnstion']);
    $bgpreprd_dt = mysqli_real_escape_string($con, $_POST['bgpreprd_dt']);
    $bgdoc_no = mysqli_real_escape_string($con, $_POST['bgdoc_no']);
    $bgd_dt = mysqli_real_escape_string($con, $_POST['bgd_dt']);
    $bg_bnknm = mysqli_real_escape_string($con, $_POST['bg_bnknm']);
    $bg_amnt = mysqli_real_escape_string($con, $_POST['bg_amnt']);
    $bgexpr_dt = mysqli_real_escape_string($con, $_POST['bgexpr_dt']);
    $dept_bg = mysqli_real_escape_string($con, $_POST['dept_bg']);
    $isuedto = mysqli_real_escape_string($con, $_POST['isuedto']);
    $state_bg = mysqli_real_escape_string($con, $_POST['state_bg']);
    $purpose_bg = mysqli_real_escape_string($con, $_POST['purpose_bg']);
    $in_favour_of = mysqli_real_escape_string($con, $_POST['in_favour_of']);
    $bgclaim_dt = mysqli_real_escape_string($con, $_POST['bgclaim_dt']);
    $message = $_POST['bg_bnknm'] . " BG Number:" . $_POST['bgdoc_no'] .  " updated successfully. ";
    $created_on = date("Y-m-d");
    $created_by = $_SESSION['ERP_SESS_ID'];
    $stage_no = '0';
    $bg_status = '0';
    $remark = "Request updated";

    if ($_FILES['bg_attch']['name'] != '' || !empty($_FILES['bg_attch']['name'])) {
        $image = $_FILES['bg_attch']['name'];
        $filename = $image;
        $attach_file = "../uploads/" . $filename;
        $isUploaded = move_uploaded_file($_FILES["bg_attch"]["tmp_name"], $attach_file);
    } else {
        $filename = $_POST['old_bg_attch'];
    }
    $totl_amnt = mysqli_real_escape_string($con, $_POST['totl_amnt']);
    $sanction_name = mysqli_real_escape_string($con, $_POST['sanction_name']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $updtbg = mysqli_query($con, "UPDATE `fin_bgdtls` SET `orgnstion`='$orgnstion',`bgpreprd_dt`='$bgpreprd_dt',`bgdoc_no`='$bgdoc_no',`bgd_dt`='$bgd_dt',`bg_bnknm`='$bg_bnknm',`bg_amnt`='$bg_amnt',`bgexpr_dt`='$bgexpr_dt',`dept_bg`='$dept_bg',`isuedto`='$isuedto',`state_bg`='$state_bg',`purpose_bg`='$purpose_bg',`in_favour_of`='$in_favour_of',`bgclaim_dt`='$bgclaim_dt',`bg_attch`='$filename',`totl_amnt`='$totl_amnt',`status`='0', `sanction_name`='" . $sanction_name . "' WHERE `id`='$bg_id'");
    $up_bg_sql = mysqli_query($con, $updtbg);
    $remark = "Request updated";
    $hold_days = "0";
    $hold_end_date = "0000-00-00";
    $created_on = date("Y-m-d H:i:s");
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $updt_bg_history_details = "INSERT INTO `fin_bg_enquiry_msgs`(`bg_id`, `message`, `hold_days`, `created_on`, `hold_end_date`, `created_by`, `remarks`, `stage_no`,  `bg_status`, `ip_address`) VALUES ('$bg_id', '$message', '$hold_days', '$created_on', '$hold_end_date', '$created_by', '$remark', '$stage_no',  '$bg_status', '$ip_address')";
    $updt_bg_history_details_sql = mysqli_query($con, $updt_bg_history_details);
    $lstinst_id = mysqli_insert_id($con);
    if ($up_bg_sql && $updt_bg_history_details_sql) {
        $cnt = count($_POST['secrytpe']);
        for ($i = 0; $i < $cnt; $i++) {
            for ($i = 0; $i < $cnt; $i++) {
                if ($_POST['secrytpe'][$i] != "") {
                    $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
                    $created_by = $_SESSION['ERP_SESS_ID'];
                    $created_on = date('Y-m-d H:i:s');
                    if ($_POST['secrytpe'][$i] == "FD") {
                        $fdno_bg = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $fdamount = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
                        $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        $ramtfd_bg = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);
                        $insqry = mysqli_query($con, "INSERT INTO `fin_bgapndtls`(`bg_id`, `secrytpe`, `document_number`, `fd_amount`, `avl_remaining_amt`, `amount_used`, `remaining_amount`, `created_by`, `created_on`, `status`) VALUES ($lstinst_id,'" . $secrytpe . "','" . $fdno_bg . "','" . $fdamount . "','0','" . $fdamt_usdg . "','" . $ramtfd_bg . "','" . $created_by . "','" . $created_on . "','1')");
                        if ($insqry) {
                            $fddetails = mysqli_query($con, "SELECT `id`, `fd_no`, `fd_amt`, `created_by` FROM `fin_fddtls` WHERE `id`='$fdno_bg'");
                            $fddetai = mysqli_fetch_object($fddetails);
                            $bgdoc = $_POST['bgdoc_no'];
                            $bgamount = $_POST['bg_amnt'];
                            $bdorgan = $_POST['orgnstion'];
                            $bgstate = $_POST['state_bg'];
                            $bgdept = $_POST['dept_bg'];
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdno_bg,'FD','" . $lstinst_id . "','BG','" . $bgdoc . "','" . $bgamount . "','" . $bdorgan . "','" . $bgstate . "','" . $bgdept . "','" . $fddetai->fd_amt . "','" . $fdamt_usdg . "','','" . $created_on . "','0')"); //insert to fd used table
                            if ($ifdusd) {
                                $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_fd_useddetail` WHERE `fd_id`='$fdno_bg'");
                                $rmnvl = mysqli_fetch_object($slctqrmn);
                                $fdusdamt = $rmnvl->fd_usedamt;
                                $strrmn = $fddetai->fd_amt - $fdusdamt;
                                $updtfde = mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='" . $fdusdamt . "',`remaingfd_amt`='$strrmn' WHERE `id`='$fdno_bg'");
                                /* notification for fd*/
                                $id = $_GET['id'];
                                $created_by = $_SESSION['ERP_SESS_ID'];
                                $menuurl = "finance/security/allbg.php";
                                $menuid = getMenuById($con, $menuurl);
                                $deptid = getdeptid($con, $created_by);
                                $stage_no = '0';
                                $status = '0';
                                $project_id = '';
                                $subproj_id = '';
                                $request_amount = $_POST['bg_amnt'];
                                $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
                                $status_type = "Updated";
                                $req_no = '';
                                $approval_date = date("Y-m-d H:i:s");
                                $notificationmsg = "FD Number :" . $fddetai->fd_no . " Has Been Used Under BG Document : " . $_POST['bgdoc_no'];
                                saveNotice($con, $id, "FD", $req_no, $menuurl, $request_amount, $notificationmsg, $employeeid, $created_by, $approval_date);
                                /* end */
                            }
                        }
                    } else if ($_POST['secrytpe'][$i] == "Others") {
                        $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        foreach ($_FILES['attach_file']['name'] as $i => $filename) {
                            if (!empty($filename)) {
                                $filename = basename($filename);
                                $upload_dir = "../uploads/";
                                $upload_file = $upload_dir . $filename;

                                if (move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i], $upload_file)) {
                                    $othr_attch = $filename;
                                } else {
                                    $othr_attch = "";
                                    echo "File upload failed for file: $filename";
                                }
                            } else {
                                $othr_attch = "";
                            }
                            $insroth = mysqli_query($con, "UPDATE `fin_bgapndtls` SET `bg_id`='$lstinst_id',`secrytpe`='$secrytpe',`document_number`='$othr_no',`amount_used`='$othr_amt',`created_by`='$created_by',`created_on`='$created_on',`status`='1',`attach_file`='$othr_attch' WHERE `id`='$bg_id'");
                        }
                    }
                }
            }
        }
    }
    $id = $_GET['id'];
    $created_by = $_SESSION['ERP_SESS_ID'];
    $menuurl = "finance/security/allbg.php";
    $menuid = getMenuById($con, $menuurl);
    $deptid = getdeptid($con, $created_by);
    $stage_no = '0';
    $status = '0';
    $project_id = '';
    $subproj_id = '';
    $request_amount = $_POST['bg_amnt'];
    $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $created_by);
    $status_type = "Updated";
    $req_no = '';
    $approval_date = date("Y-m-d H:i:s");
    $notificationmsg = $_POST['bg_bnknm'] . " BG Number:" . $_POST['bgdoc_no'] . " of Amount RS " . $request_amount . " is updated";
    saveNotice($con, $id, "BG", $req_no, $menuurl, $request_amount, $notificationmsg, $employeeid, $created_by, $approval_date);
    // All Activity Details Santosh
    $module          = "Finance";
    $sub_module      = "All Security Type";
    $sub_sub_module  = "BG";
    $sts_dtls        = "Updated"; // put action status details
    $sub_sub_module2 = "Update BG Details";
    $module_dtls     = "finance/security/view_bg.php?id=" . $id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
    // End
    /*notification */
    echo "<script>alert('BG Data Has Been Updated Successfully.')</script>";
    echo "<script>";
    echo "document.location='allbg.php'";
    echo "</script>";
}

if (isset($_GET['id'])) {
    $bg_id = $_GET['id'];
    $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bg_id'");
    $row = mysqli_fetch_object($sqlctqu);
}
?>

<script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
<!-- End of Script for DateTimepickers -->

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder"><?php if (isset($_GET['id'])) {
                                                                    echo "Update BG Details";
                                                                } ?></h4>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
                            <div class="list_icon text-right mt-1">
                                <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php if (isset($msg)) {
                        echo "<i style=color:#33D15B;>" . $msg . "</i>";
                    } ?>
                    <div class="panel-body p-0">
                        <div class="row">
                            <!-- Body Starts Here -->
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="orgnstion">Organisation</label>
                                                    <select name="orgnstion" id="orgnstion" class="form-control select2" onchange="BG_sanctionID();">
                                                        <?php
                                                        if (isset($_GET['id'])) {
                                                            if ($row->orgnstion != 0) {
                                                                $getbc = mysqli_query($con, "SELECT `id`, `status`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`='$row->orgnstion'");
                                                                $fthbc = mysqli_fetch_object($getbc);
                                                                echo '<option value="' . $fthbc->id . '">' . $fthbc->organisation . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                        <option value="">---Select---</option>
                                                        <?php
                                                        $sqlforg = mysqli_query($con, "SELECT `id`, `status`, `organisation` FROM `prj_organisation` WHERE `status`='1'");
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
                                                    <label for="bgpreprd_dt">Prepared Date</label>
                                                    <input type="text" name="bgpreprd_dt" id="bgpreprd_dt" class="form-control" placeholder="DD-MM-YYYY" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $row->bgpreprd_dt;
                                                                                                                                                                } else {
                                                                                                                                                                    echo date('d-m-Y');
                                                                                                                                                                } ?>" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="bgdoc_no">Doc No.</label>
                                                    <input type="text" name="bgdoc_no" id="bgdoc_no" class="form-control" placeholder="Doc No" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $row->bgdoc_no;
                                                                                                                                                        } ?>" autocomplete="off">
                                                    <div class="col-md-12" id="errorbgdocno" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="bgdocnomsg"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="bgd_dt">BG Date</label>
                                                    <div class='form-group'>
                                                        <input type="date" name="bgd_dt" id="bgd_dt" class="form-control " placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $row->bgd_dt;
                                                                                                                                                            } ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-md-12" id="errorbgddt" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="bgddtmsg"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group">
                                                    <label for="bgexpr_dt">Expiry Date</label>
                                                    <div class='form-group date'>
                                                        <input type="date" name="bgexpr_dt" id="bgexpr_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $row->bgexpr_dt;
                                                                                                                                                                } ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-md-12" id="errorbgexprdt" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="bgexprdtmsg"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="bg_sanction_id">Sanction ID</label>

                                                    <select name="bg_sanction_id" id="bg_sanction_id" class="form-control select2" onchange="get_bank_name(this.value);">
                                                        <option value="">-Select Sanction ID-</option>
                                                    </select>

                                                    <input type="hidden" name="sanction_name" id="sanction_name" value="<?php if (isset($_GET['id'])) {
                                                                                                                            echo $row->sanction_name;
                                                                                                                        } ?>">
                                                    <div class="col-md-12" id="errorbg_sanction_id" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="bg_sanction_idmsg"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="bg_bnknm">Bank</label>
                                                    <input type="text" name="bg_bnknm" id="bg_bnknm" class="form-control" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="bg_amnt">Amount</label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                        <input type="number" name="bg_amnt" id="bg_amnt" class="form-control" placeholder="Amount" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $row->bg_amnt;
                                                                                                                                                            } ?>" data-numrows="" autocomplete="off" step=".01">
                                                        <input type="hidden" id="hidden_bg_amnt" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $row->bg_amnt;
                                                                                                                                } ?>">
                                                    </div>
                                                    <div class="col-md-12" id="errorbgamnt" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 10px;" id="bgamntmsg"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="available_limit">Total Limit</label>
                                                    <input type="text" name="total_limit" value="" class="form-control" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="available_limit">Available Limit</label>
                                                    <input type="text" name="available_limit" value="" class="form-control" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="available_limit">Used Limit</label>
                                                    <input type="text" name="all_used_limit" id="all_used_limit" value="" class="form-control" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="available_limit">Processed Limit</label>
                                                    <input type="text" name="processed_limit" id="processed_limit" value="" class="form-control" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="dept_bg">Department</label>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $dept_bg = $row->dept_bg;
                                                    } else {
                                                        $dept_bg = '';
                                                    }
                                                    ?>
                                                    <select name="dept_bg" id="dept_bg" class="form-control select2" onchange="get_issued_to();">
                                                        <option value="">---Select Department---</option>
                                                        <option value="Finance" <?php echo ($dept_bg == 'Finance') ? 'selected="selected"' : ''; ?>>Finance</option>
                                                        <option value="Purchase" <?php echo ($dept_bg == 'Purchase') ? 'selected="selected"' : ''; ?>>Purchase</option>
                                                        <option value="Project" <?php echo ($dept_bg == 'Project') ? 'selected="selected"' : ''; ?>>Project</option>
                                                        <option value="Tender" <?php echo ($dept_bg == 'Tender') ? 'selected="selected"' : ''; ?>>Tender</option>
                                                    </select>
                                                    <div class="col-md-12" id="errordeptbg" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="deptbgmsg"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="isuedto">Issued To</label>
                                                    <input type="hidden" id='issue' value="<?php if (isset($_GET['id'])) {
                                                                                                echo $row->isuedto;
                                                                                            }  ?>">
                                                    <select name="isuedto" id="isuedto" class="form-control select2">
                                                        <?php
                                                        if (isset($_GET['id'])) {
                                                            if ($row->isuedto != '') {
                                                                echo '<option value="' . $row->isuedto . '">' . $row->isuedto . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                        <option value="">---Select ---</option>
                                                    </select>
                                                    <div class="col-md-12" id="errorisuedto" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="isuedtomsg"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="state_bg">State</label>
                                                    <select name="state_bg" id="state_bg" class="form-control select2">
                                                        <?php
                                                        if (isset($_GET['id'])) { // update purpose

                                                            if ($row->state_bg != '') {
                                                                $fthqry = mysqli_query($con, "SELECT `id`, `sname`, `status` FROM `prj_state` WHERE `status`='1' AND `id`='$row->state_bg'");
                                                                $getqry = mysqli_fetch_object($fthqry);

                                                                echo '<option value="' . $getqry->id . '">' . $getqry->sname . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                        <option value="">---Select State--</option>
                                                        <?php
                                                        $slctst = mysqli_query($con, "SELECT `id`, `sname`, `status` FROM `prj_state` WHERE `status`='1'");

                                                        while ($fetst = mysqli_fetch_object($slctst)) {

                                                            echo '<option value= "' . $fetst->id . '">' . $fetst->sname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="col-md-12" id="errorstatebg" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="statebgmsg"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="purpose_bg">Purpose</label>
                                                    <input type="text" name="purpose_bg" id="purpose_bg" class="form-control" placeholder="Purpose" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $row->purpose_bg;
                                                                                                                                                            } ?>" autocomplete="off">
                                                </div>
                                                <div class="col-md-12" id="errorpurposebg" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="purposebgmsg"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="isuedto">In Favour Of</label>
                                                    <input type="text" name="in_favour_of" id="in_favour_of" class="form-control" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $row->in_favour_of;
                                                                                                                                                            } ?>">
                                                    <div class="col-md-12" id="errorin_favour_of" style="display:none;" align="center">
                                                        <span style="color:red;font-size: 12px;" id="in_favour_ofmsg"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="bgclaim_dt">Claim Date</label>
                                                    <div class='form-group'>
                                                        <input type="date" name="bgclaim_dt" id="bgclaim_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $row->bgclaim_dt;
                                                                                                                                                                    } ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-md-12" id="errorbgclaim_dt" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="bgclaim_dtmsg"></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                <label for="bg_attch">Attachment</label><br>
                                                <input type="file" class="form-control" name="bg_attch" id="bg_attch" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                                <?php if (isset($_GET['id'])) { ?>
                                                    <br>
                                                    <span><a href="../uploads/<?php echo $row->bg_attch;  ?>" target="_blank"><?php echo $row->bg_attch;  ?></a></span>

                                                    <input type="hidden" name="bg_attch_u" value="<?php if ($row->bg_attch != '') {
                                                                                                        echo $row->bg_attch;
                                                                                                    } else {
                                                                                                        echo ' ';
                                                                                                    } ?>" class="form-control">
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="bg_status" id="bg_status" value="<?php if (isset($_GET['id'])) {
                                                                                                    echo $row->status;
                                                                                                } ?>">
                                    <div class="col-lg-12" style="padding:5px;">
                                        <?php if (!isset($_GET['id'])) { ?>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="hdslct">
                                                <div class="form-group">
                                                    <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                                                    <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe select2">
                                                        <option value="">---Select---</option>
                                                        <option value="FD">FD</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="secmsg"></span>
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
                                                    <span style="color:red;font-size: 12px;" id="typemsg"></span>
                                                </div>
                                            </div>
                                            <!-- edit section -->
                                            <?php } else if (isset($_GET['id'])) {
                                            $bgid = $_GET['id'];
                                            $sqlbgapd = mysqli_query($con, "SELECT x.*, y.* FROM `fin_bgdtls` x, `fin_bgapndtls` y WHERE x.`id`= y.`bg_id` AND y.`bg_id` ='$bgid'");
                                            $count_bg = mysqli_num_rows($sqlbgapd);
                                            if ($count_bg > 0) {
                                                $x = 1;
                                                while ($getbgapv = mysqli_fetch_array($sqlbgapd)) {
                                            ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="table-responsive">
                                                            <?php if ($getbgapv['secrytpe'] == 'FD') {
                                                                $organisation = $getbgapv['orgnstion'];
                                                                $fdno = $getbgapv['document_number'];
                                                                $sqs = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdno'") or die(mysqli_error($con));
                                                                while ($details = mysqli_fetch_array($sqs)) {
                                                                    $name = $details['fd_no'];
                                                                    $amount = $details['fd_amt'];
                                                                    $ramtfd_emd = $details['remaingfd_amt'];
                                                                    $usedamt = $getbgapv['amount_used'];
                                                            ?>
                                                                    <table id="aptbl" class="table table-striped table-bordered table-hover order_teb">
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
                                                                                    <input type="text" class="form-control tolval" id="usd_amt" placeholder="Amount Used" value="<?php echo $usedamt; ?>" readonly>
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
                                                            <?php if ($getbgapv['secrytpe'] == 'Others') {
                                                                $docname = 'Others';
                                                                $bg_id = $_GET['id'];
                                                                $attachother = mysqli_query($con, "SELECT `id`,`attach_file`,`bg_id`,`document_number`,`amount_used` FROM `fin_bgapndtls` WHERE `bg_id` = $bg_id ORDER BY `id` ");
                                                                while ($fetch_othr_dtls = mysqli_fetch_array($attachother)) {
                                                            ?>
                                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                        <tr>
                                                                            <th><?php echo $docname; ?> Doc No</th>
                                                                            <th>Amount</th>
                                                                            <th>Attach</th>
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $fetch_othr_dtls['document_number']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" id="oamnt" readonly placeholder="Actual Amount" value="<?php echo $fetch_othr_dtls['amount_used']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" value="<?php if ($_GET['id']) {
                                                                                                                                                                                                        echo $fetch_othr_dtls['attach_file'];
                                                                                                                                                                                                    } ?>">
                                                                                    <?php if (isset($_GET['id'])) { ?>
                                                                                        <br>
                                                                                        <span><a href="../uploads/<?php echo $fetch_othr_dtls['attach_file'];  ?>" target="_blank"><?php echo $fetch_othr_dtls['attach_file'];  ?></a></span>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </td>

                                                                        </tr>
                                                                    </table>
                                                            <?php }
                                                            } ?>
                                                        </div>
                                                    </div>
                                            <?php }
                                            } ?>
                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="hdslct">
                                                <div class="form-group">
                                                    <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                                                    <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe select2">
                                                        <option value="">---Select---</option>
                                                        <option value="FD">FD</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12" id="errorsecrytpe" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="secrytpemsg"></span>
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
                                                    <span style="color:red;font-size: 12px;" id="typemsg"></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <!-- edit section end-->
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
                                    <div class="clearfix"></div>
                                    <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "editbgsbmt";
                                                                } ?>" id="<?php if (isset($_GET['id'])) {
                                                                                echo "editbgsbmt";
                                                                            } ?>" value="<?php if (isset($_GET['id'])) {
                                                                                                echo "UPDATE";
                                                                                            } ?>" onclick="check_balance();" class="btn btn-success float-right mb-2 mr-2">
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
<!--For Select Organisation -->
<script type="text/javascript">
    $(document).ready(function() {
        BG_sanctionID();
        get_bank_name();
        get_issued_to();
    });

    $('#orgnstion').change(function() {
        BG_sanctionID();
        get_bank_name();
        get_issued_to();
        $("#total_limit").val('');
    })

    function BG_sanctionID() {
        var orgnstion = $('#orgnstion').val();
        var sanc_name = $('#sanction_name').val();
        let bg_sanctionhtml = '';

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/security/BG_sanction_id.php",
            data: {
                orgid: orgnstion
            },
            dataType: "json",
            type: 'POST',
            success: function(data) {
                bg_sanctionhtml += '<option value="">--Select Sanction ID--</option>';
                $.each(data.arr_sanctID_all, function() {
                    if (this.nody == "1") {
                        if (sanc_name == this.sanc_id_name) {
                            //for edit part
                            bg_sanctionhtml += '<option value="' + this.sanc_id_name + '" selected>' + this.sanc_id_name + '</option>';
                        } else {
                            bg_sanctionhtml += '<option value="' + this.sanc_id_name + '">' + this.sanc_id_name + '</option>';
                        }
                    }
                    if (this.nody == "0") {
                        bg_sanctionhtml += '<option value="">No Sanction ID...</option>';

                        $('#bg_bnknm, #sanction_name, input[name="available_limit"], input[name="all_used_limit"], #purpose_bg, #secrytpe, #totl_amnt').val('');
                        $('#fdamt_usdg').val(''); //security type field
                        $(".append").hide();
                    }
                    $('#bg_sanction_id').html(bg_sanctionhtml);
                });
            }
        });
    }

    function get_bank_name(sanct_id) {
        var organisation = $('#orgnstion').val();
        if (sanct_id == undefined) {
            sanct_id = $('#sanction_name').val(); //get hidden value for edit
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/security/getbg_bnknm.php",
            dataType: "json",
            data: {
                sanction_id: sanct_id,
                orgid: organisation
            },
            type: 'POST',
            success: function(data) {
                $.each(data.loansanction_all, function() {
                    if (this.nody == "1") {
                        $('#bg_bnknm').val(this.institute_type);
                        $('#sanction_name').val(this.sanc_name);
                        $('input[name="total_limit"]').val(this.total_limit);
                        $('input[name="available_limit"]').val(this.available_limit);
                        $('input[name="all_used_limit"]').val(this.all_used_limit);
                        $('input[name="processed_limit"]').val(this.processed_limit);
                    }
                    if (this.nody == "0") {
                        $('#bg_bnknm').val('');
                        $('#sanction_name').val('');
                        $('input[name="available_limit"]').val('');
                        $('input[name="all_used_limit"]').val('');
                        $('input[name="processed_limit"]').val('');
                    }
                });
            }
        });
    }

    function get_issued_to() {
        var bgdtls_id = $('input[name="fin_bgdtls_id"]').val();
        var dpt = $('#dept_bg :selected').val();
        var iss = $("#issue").val();
        //alert(iss)
        if (dpt != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/getmstrdeptval.php",
                data: {
                    chkdept: dpt,
                    bgdtls_id: bgdtls_id
                },
                type: 'POST',
                success: function(data) {
                    $('#isuedto').html(data);
                    if (iss != '') {
                        $('#isuedto').val(iss);
                    }
                }
            })
        } else {
            $('#isuedto').html("<option value=''>---Select---</option>");
        }
    }
</script>

<!--Start Of Validation -->
<script type="text/javascript">
    $(document).ready(function() {

        $("#editbgsbmt").click(function(e) {
            var orgns = $("#orgnstion").val();
            var prdby = $("#preprd_by").val();
            var prddt = $("#bgpreprd_dt").val();
            var bgdno = $("#bgdoc_no").val();
            var bgdt = $("#bgd_dt").val();
            var bnknmbg = $("#bg_bnknm").val();
            var bgamt = $("#bg_amnt").val();
            var bgexpdt = $("#bgexpr_dt").val();
            var deptbg = $("#dept_bg").val();
            var isudto = $("#isuedto").val();
            var state_bg = $("#state_bg").val();
            var propsbg = $("#purpose_bg").val();
            var totl_amnt = $("#totl_amnt").val();
            var secrytpe = $("#secrytpe").val();
            var in_favour_of = $("#in_favour_of").val();
            var bgclaim_dt = $("#bgclaim_dt").val();
            var usedamount = $("#fdamt_usdg").val();
            var oamount = $("#oamnt").val();
            var usd_amtfd = $("#usd_amt").val();
            var numbers = /^[0-9]+\.?[0-9]*$/;
            let hidden_bg_amnt = $("#hidden_bg_amnt").val();
            let available_limit = $("input[name='available_limit']").val();
            let all_used_limit = $("input[name='all_used_limit']").val();
            let processed_limit = $("input[name='processed_limit']").val();
            let total_limit = $("input[name='total_limit']").val();
            let check_limit = (parseFloat(bgamt) + parseFloat(all_used_limit) + parseFloat(processed_limit)) - parseFloat(hidden_bg_amnt);

            if (orgns == '') {
                $("#orgmsg").html("! Please Select Organization");
                $("#errororg").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                return false;
            } else if (bgdno == '') {
                $("#bgdocnomsg").html("! Please Provide The BG No");
                $("#errorbgdocno").show().delay(6000).fadeOut();
                $('#bgdoc_no').css("border", "1px solid #ec1313");
                $('#bgdoc_no').focus();
                return false;
            } else if (bgdt == '') {
                $("#bgddtmsg").html("! Please Provide The BG Date");
                $("#errorbgddt").show().delay(6000).fadeOut();
                $('#bgd_dt').css("border", "1px solid #ec1313");
                $('#bgd_dt').focus();
                return false;
            } else if (bnknmbg == '') {
                $("#bgbnknmmsg").html("! Select The Bank Name");
                $("#errorbgbnknm").show().delay(6000).fadeOut();
                $('#bg_bnknm').css("border", "1px solid #ec1313");
                $('#bg_bnknm').focus();
                return false;
            } else if (bgamt == '' || bgamt == '0') {
                $("#bgamntmsg").html("! Provide The BG Amount");
                $("#errorbgamnt").show().delay(6000).fadeOut();
                $('#bg_amnt').css("border", "1px solid #ec1313");
                $('#bg_amnt').focus();
                return false;
            } else if (bgexpdt == '') {
                $("#bgexprdtmsg").html("! Provide The Expiry Date");
                $("#errorbgexprdt").show().delay(6000).fadeOut();
                $('#bgexpr_dt').css("border", "1px solid #ec1313");
                $('#bgexpr_dt').focus();
                return false;
            } else if (Date.parse(bgdt) > Date.parse(bgexpdt)) {
                $("#bgexprdtmsg").html("! Expiry Date should be greater than BG Date");
                $("#errorbgexprdt").show().delay(6000).fadeOut();
                $('#bgexpr_dt').css("border", "1px solid #ec1313");
                $('#bgexpr_dt').focus();
                return false;
            } else if (deptbg == '') {
                $("#deptbgmsg").html("! Provide The Department");
                $("#errordeptbg").show().delay(6000).fadeOut();
                $('#dept_bg').css("border", "1px solid #ec1313");
                $('#dept_bg').focus();
                return false;
            } else if (isudto == '') {
                $("#isuedtomsg").html("! Provide The Issued To");
                $("#errorisuedto").show().delay(6000).fadeOut();
                $('#isuedto').css("border", "1px solid #ec1313");
                $('#isuedto').focus();
                return false;
            } else if (state_bg == '') {
                $("#statebgmsg").html("! SELECT The State");
                $("#errorstatebg").show().delay(6000).fadeOut();
                $('#state_bg').css("border", "1px solid #ec1313");
                $('#state_bg').focus();
                return false;
            } else if (propsbg == '') {
                $("#purposebgmsg").html("! Provide The Purpose");
                $("#errorpurposebg").show().delay(6000).fadeOut();
                $('#purpose_bg').css("border", "1px solid #ec1313");
                $('#purpose_bg').focus();
                return false;
            } else if (in_favour_of == '') {
                $("#in_favour_ofmsg").html("! Provide In Favour Of");
                $("#errorin_favour_of").show().delay(6000).fadeOut();
                $('#in_favour_of').css("border", "1px solid #ec1313");
                $('#in_favour_of').focus();
                return false;
            } else if (bgclaim_dt == '') {
                $("#bgclaim_dtmsg").html("! Provide Claim Date");
                $("#errorbgclaim_dt").show().delay(6000).fadeOut();
                $('#bgclaim_dt').css("border", "1px solid #ec1313");
                $('#bgclaim_dt').focus();
                return false;
            } else if (secrytpe != '' && doc_no == '') {
                $("#typemsg").html("! Enter Required Data ");
                $("#errortype").show().delay(6000).fadeOut();
                $('#doc_no').css("border", "1px solid #ec1313");
                $('#doc_no').focus();
                return false;
            } else if (secrytpe != '' && usedamount == '') {
                $("#typemsg").html("! Please Enter Amount ");
                $("#errortype").show().delay(6000).fadeOut();
                $('#fdamt_usdg').css("border", "1px solid #ec1313");
                $('#fdamt_usdg').focus();
                return false;
            } else if (totl_amnt == '') {
                $("#totlamntmsg").html("! Please Enter Total Amount");
                $("#errortotlamnt").show().delay(6000).fadeOut();
                $('#totl_amnt').css("border", "1px solid #ec1313");
                $('#totl_amnt').focus();
                return false;
            } else if (bgamt != '') {
                if (parseFloat(bgamt) > parseFloat(total_limit)) {
                    $("#bgamntmsg").html("! Enterd Amount Should be Less Or Equal to Total Limit");
                    $("#errorbgamnt").show().delay(6000).fadeOut();
                    $('#bg_amnt').css("border", "1px solid #ec1313");
                    $('#bg_amnt').focus();
                    return false;
                }
                if ((parseFloat(check_limit) > parseFloat(total_limit))) {
                    $("#bgamntmsg").html("! BG Amount Shouldn't Exceed Available Limit");
                    $("#errorbgamnt").show().delay(6000).fadeOut();
                    $('#bg_amnt').css("border", "1px solid #ec1313");
                    $('#bg_amnt').focus();
                    return false;
                }
                if (available_limit == 0) {
                    if (bgamt == hidden_bg_amnt || parseFloat(check_limit) <= parseFloat(total_limit)) {
                        return true;
                    } else {
                        $("#bgamntmsg").html("! Your Available Limit " + available_limit);
                        $("#errorbgamnt").show().delay(6000).fadeOut();
                        $('#bg_amnt').css("border", "1px solid #ec1313");
                        $('#bg_amnt').focus();
                        return false;
                    }
                }
            } else {
                return true;
            }
        });
    });
</script>
<!--End Of Validation -->

<!--  Start Of FD Details in BG  -->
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
                    $(wrapper).append('<div class="col-lg-12 append" id="append" style="padding:5px;"><div class="col-lg-4" id="hdslct"><div class="form-group"><label for="secrytpe" style="font-size: 10px; font-weight: 700;">Secury Type</label><select name="secrytpe[]" id="secrytpe' + x + '" data-id="' + x + '" class="form-control secrytpe"><option value="">---Select---</option><option value="FD">FD</option><option value="Others">Others</option></select></div></div><button class="btn btn-danger remove_crdgn"  style="margin-top: 22px;" id="' + a + '" >X</button><div id="getdetails' + x + '" ></div></div>');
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
        $("#orgnstion").change(function() {
            var secrytpe = $("#secrytpe").val();
            var orgnstion = $("#orgnstion").val();
            if (secrytpe != "" && orgnstion != "") {
                $('.getdetails').load('getsecurity_details.php?secrytpe=' + secrytpe + '&id=' + 1 + '&organisation=' + orgnstion).fadeIn('fast');
            } else if (orgnstion == "") {
                $("#orgmsg").html("! Please Select Organization");
                $("#errororg").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            } else if (secrytpe == "") {
                $("#secmsg").html("! Please Select Security");
                $("#errorsec").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            }
        });
    });
</script>
<!-- End Of FD Details In BG -->

<!-- total value-->
<script type="text/javascript">
    $(document).on("keyup", "input[type='text']", function() {
        var sumtolv = 0;
        $(".tolval").each(function() {
            sumtolv += +$(this).val();
        });
        $(".totl_amnt").val(sumtolv.toFixed(2));
    });
</script>
<script type="text/javascript">
    function deletedata(val, type, amt) {
        var totalamt = $('#totl_amnt').val();
        var parameter = 'deletebgaction';
        var amt = amt;
        var restamt = parseInt(totalamt) - parseInt(amt);
        if (confirm('Are you sure you want to remove this record ?')) {
            $.ajax({
                url: "getajaxfile_dtl.php",
                data: {
                    val: val,
                    type: type,
                    parameter: parameter,
                    amt: amt,
                    totalamt: totalamt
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