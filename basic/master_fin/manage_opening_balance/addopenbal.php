<?php
require_once('../../auth.php');
require_once('../../authadmin.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once "../../erp_reports/all_activity/function.php";
?>
<title><?php if (isset($_GET['id'])) {
            echo "Update Opening Balance Details";
        } else {
            echo "Add Opening Balance Details";
        } ?></title>
<?php
if (isset($_POST['opnbalsbmt'])) // Insert query Santosh 10/07/2025
{
    $orgnsn = mysqli_real_escape_string($con, $_POST['orgnsn']);
    $prjctnm = mysqli_real_escape_string($con, $_POST['prjctnm']); //Santosh 11/07/2025
    $sbprjctnm = mysqli_real_escape_string($con, $_POST['sbprjctnm']); //Santosh 11/07/2025
    $opnbalfor = mysqli_real_escape_string($con, $_POST['opnbalfor']);
    $seltypname = mysqli_real_escape_string($con, $_POST['seltypname']);
    $amt_type = mysqli_real_escape_string($con, $_POST['amt_type']);
    $msg = mysqli_real_escape_string($con, trim($_POST['mymsg']));

    if ($amt_type == "Debit") {
        $opnbalamt = "-" . mysqli_real_escape_string($con, $_POST['opnbalamt']);
    } else {
        $opnbalamt = mysqli_real_escape_string($con, $_POST['opnbalamt']);
    }

    $opnbal_date = mysqli_real_escape_string($con, $_POST['opnbal_date']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    $query = "INSERT INTO `fin_opening_balance` (`orgnsn`, `opnbalfor`, `seltypname`, `amt_type`, `prj_name` , `sprj_name` ,`opnbalamt`,`msg`, `opnbal_date`, `created_by`, `created_on`, `status` , `apv_status`, `stage_no`) VALUES ('$orgnsn', '$opnbalfor', '$seltypname', '$amt_type', '$prjctnm', '$sbprjctnm' , '$opnbalamt','$msg', '$opnbal_date', '$created_by', '$created_on', '0' , '0', '0')";
    $sql = mysqli_query($con, $query);

    if ($sql) {
        $last_insert_id = mysqli_insert_id($con);
        $req_no = "EOB-" . $last_insert_id;
        mysqli_query($con, "UPDATE `fin_opening_balance` SET `req_no`='$req_no' WHERE `id`='$last_insert_id'");
        // History Table Data Insert Santosh 11/07/2025
        $parent_id = $last_insert_id;
        $created_on = date('Y-m-d H:i:s');
        $message = "Opening Balance No: $req_no Has Been Added Successfully";
        $status = 0;
        $stage_no = 0;
        $hold_days = 0;
        $remark     =  "Request Raised";
        $hold_end_date = "0000-00-00";
        $group_id = 1;
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $history_sql = mysqli_query($con, "INSERT INTO `fin_opening_balance_history` (`parent_id`, `approved_by` ,`created_on`, `message`, `status`, `stage_no`, `hold_days`, `remark`, `hold_end_date`, group_id , `ip_address`) VALUES ('$parent_id', '$created_by' , '$created_on', '$message', '$status', '$stage_no', '$hold_days', '$remark', '$hold_end_date', $group_id , '$ip_address')");
        //  End of History Table Data Insert Santosh 11/07/2025
        if ($history_sql) {
            //  After History Inserted Successfully Santosh 11/07/2025
            //  Add Notification
            $menuurl = "master_fin/manage_opening_balance/mngopenbal.php";
            $menuid = getMenuById($con, $menuurl);
            $empid = $created_by;
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $reqamount = $opnbalamt;
            $project_id = $prjctnm;
            $subproj_id = $sbprjctnm;
            //   Get Approver Santosh 11/07/2025
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            //   After Getting Approver Santosh 11/07/2025
            $status_type = "Added";
            $last_id = $last_insert_id;
            $notmsg = "Opening Balance Request No:" . $req_no . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";

            saveNotice($con, $last_id, "Opening Balance", '0', $menuurl, $opnbalamt, $notmsg, $employeeid, $created_by, $created_on);
            // All Activity Details
            $module = "Master Data";
            $sub_module = "Finance";
            $sub_sub_module = "Manage Opening Balance";
            $sub_sub_module2 = "Add Opening Balance";
            $sts_dtls = "Raised"; // put action status details
            $module_dtls = "master_fin/manage_opening_balance/view_mngopenbal.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
            echo '<script>
                  alert("Opening Balance Details Added Successfully.");
                  window.location.href = "raisedopening_balance.php";
              </script>';
        }
    }
}
?>
<!-- Santosh 14/07/2025 -->
<?php
// Santosh 14/07/2025
if (isset($_POST['upopnbalsbmt'])) // Update query
{
    $id = $_GET['id'];
    $orgnsn = mysqli_real_escape_string($con, $_POST['orgnsn']);
    $prjctnm = mysqli_real_escape_string($con, $_POST['prjctnm']);
    $sbprjctnm = mysqli_real_escape_string($con, $_POST['sbprjctnm']);
    $opnbalfor = mysqli_real_escape_string($con, $_POST['opnbalfor']);
    $seltypname = mysqli_real_escape_string($con, $_POST['seltypname']);
    $amt_type = mysqli_real_escape_string($con, $_POST['amt_type']);
    $msg = mysqli_real_escape_string($con, trim($_POST['mymsg']));

    if ($amt_type == "Debit") {
        $opnbalamt = "-" . mysqli_real_escape_string($con, $_POST['opnbalamt']);
    } else {
        $opnbalamt = mysqli_real_escape_string($con, $_POST['opnbalamt']);
    }
    $opnbal_date = mysqli_real_escape_string($con, $_POST['opnbal_date']);
    $apv_status = 0;
    $stage_no = 0;

    $stmt = $con->prepare("UPDATE fin_opening_balance SET orgnsn=?, prj_name=?, sprj_name=?, opnbalfor=?, seltypname=?, amt_type=?,opnbalamt=?,msg=? ,opnbal_date=?, apv_status=?, stage_no=? WHERE id=?");
    $stmt->bind_param("iiiiisdssiii", $orgnsn, $prjctnm, $sbprjctnm, $opnbalfor, $seltypname, $amt_type, $opnbalamt, $msg, $opnbal_date, $apv_status, $stage_no, $id);

    $succes = $stmt->execute();

    // $update_query = mysqli_query($con, "UPDATE fin_opening_balance SET orgnsn='$orgnsn', prj_name = '$prjctnm', sprj_name = '$sbprjctnm', opnbalfor = '$opnbalfor',  seltypname = '$seltypname', amt_type = '$amt_type', opnbalamt = '$opnbalamt' , opnbal_date = '$opnbal_date', apv_status = '$apv_status', stage_no = '$stage_no' WHERE id = '$id'");
    // print_r($update_query);exit;

    if ($succes) {
        $history_recheck =  mysqli_query($con, "UPDATE `fin_opening_balance_history` SET `status` ='94'  WHERE `parent_id` = '$id'");
        if ($history_recheck) {
            $created_by = $_SESSION['ERP_SESS_ID'];
            $created_on = date('Y-m-d H:i:s');
            $message = "Opening Balance No: " . "EOB-" . $id . " Has Been Updated Successfully";
            $status = 0;
            $stage_no = 0;
            $hold_days = 0;
            $remark     =  "Request Updated";
            $hold_end_date = "0000-00-00";
            $group_id = 1;
            $ip_address = $_SERVER['REMOTE_ADDR'];

            $insert_history = mysqli_query($con, "INSERT INTO `fin_opening_balance_history` (`parent_id`, `approved_by` ,`created_on`, `message`, `status`, `stage_no`, `hold_days`, `remark`, `hold_end_date`, group_id , `ip_address`) VALUES ('$id', '$created_by' , '$created_on', '$message', '$status', '$stage_no', '$hold_days', '$remark', '$hold_end_date', $group_id , '$ip_address')");
            if ($insert_history) {
                // All Activity Details
            $module = "Master Data";
            $sub_module = "Finance";
            $sub_sub_module = "Manage Opening Balance";
            $sub_sub_module2 = "Update Opening Balance";
                $sts_dtls = "Updated"; // put action status details
                $module_dtls = "master_fin/manage_opening_balance/view_mngopenbal.php?id=" . $id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
                echo '<script>
                  alert("Opening Balance Details Updated Successfully.");
                  window.location.href = "raisedopening_balance.php";
              </script>';
            }
        }
    }
}
?>
<!-- Santosh 14/07/2025 -->
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $get_data = mysqli_query($con, "SELECT x.orgnsn,x.opnbalfor,x.seltypname,x.amt_type,x.prj_name,x.sprj_name,x.opnbalamt,x.msg,x.opnbal_date,z.`organisation` , w.`subtypenm` , p.`pname` , s.`spname` FROM `fin_opening_balance` x, `mstr_emp` y , `prj_organisation` z , fin_grouping_subtype w , prj_project p , prj_subproject s WHERE x.`created_by`=y.`id` AND x.`orgnsn`=z.`id` AND x.`opnbalfor`=w.`id` AND x.`prj_name`=p.`id` AND x.`sprj_name`=s.`id` AND x.id = '$id'");
    if ($get_data) {
        $row = mysqli_fetch_object($get_data);
        $org = $row->orgnsn;
        $opnbalfor = $row->opnbalfor;
        $seltypname = $row->seltypname;
        if ($seltypname == -1) $head_name = 'N/A';
        $amt_type = $row->amt_type;
        $prj_name = $row->prj_name;
        $sprj_name = $row->sprj_name;
        $opnbalamt = $row->opnbalamt;
        $opnbal_date = $row->opnbal_date;
        $org_name = $row->organisation;
        $subtypenm = $row->subtypenm;
        $pname = $row->pname;
        $spname = $row->spname;
        $msg = $row->msg;

        if ($opnbalfor == 1 || $opnbalfor == 73) { //Supplier
            $gtsplrqr = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$seltypname'");
            $fchsplr = mysqli_fetch_object($gtsplrqr);
            $head_name = $fchsplr->supplier_name;
        } else if ($opnbalfor == 2) { //Vendor
            $gtvndrqr = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `id`='$seltypname'");
            $fchvndr = mysqli_fetch_object($gtvndrqr);
            $head_name = $fchvndr->vendor_name;
        } else if ($opnbalfor == 3) { //Transporter
            $gttrnsprtqr = mysqli_query($con, "SELECT `transport_name` FROM `prj_transport` WHERE `id`='$seltypname'");
            $fchtrnsprt = mysqli_fetch_object($gttrnsprtqr);
            $head_name .= $fchtrnsprt->transport_name;
        } else if ($opnbalfor == 38 || $opnbalfor == 65 || $opnbalfor == 66 || $opnbalfor == 67 || $opnbalfor == 78) { //EMployee
            $gtemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$seltypname'");
            $fchemp = mysqli_fetch_object($gtemp);
            $head_name .= $fchemp->fullname;
        } else if ($opnbalfor == 11) { //Manufacture Debtors
            $gtdbtr = mysqli_query($con, "SELECT `companynm` FROM `fin_customers` WHERE `id`='$seltypname'");
            $fchbtr = mysqli_fetch_object($gtdbtr);
            $head_name .= $fchbtr->companynm;
        } else if ($opnbalfor == 10) { //GST
            $gtgst = mysqli_query($con, "SELECT `gstslab`,`iotyp` FROM `fin_gst_slab` WHERE `id`='$seltypname'");
            $fchgst = mysqli_fetch_object($gtgst);
            $head_name .= $fchgst->gstslab . " ($fchgst->iotyp)";
        }
    }
}
?>
<style>
    @keyframes blink {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    .span {
        color: red;
    }
</style>
<div id="wrapper">
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    <?php if (isset($_GET['id'])) {
                        echo "Update Opening Balance Details";
                    } else {
                        echo "Add Opening Balance Details";
                    } ?>
                    <span class="float-right list_icon mt-1">
                        <a href="raisedopening_balance.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="panel panel-default">
                <div class="panel-body p-1">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <form name="form" method="post" class="forms-sample">
                            <div class="form-group">
                                <label class="pl-2" style="animation: blink 1.5s infinite; color: #9c1111;">
                                    Enter The Details Carefully As<strong><i>&nbsp;These Can Not Be Modified
                                            Later</i></strong>
                                </label>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="orgnsn">Organisation</label>
                                        <span class="span">*</span>
                                        <select class="form-control select2" name="orgnsn" id="orgnsn">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                echo '<option value="' . $org . '" selected>' . $org_name . '</option>';
                                                $orgqr = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE `status`='1' ANd id != '$org'");
                                                while ($fthorg = mysqli_fetch_object($orgqr)) {
                                                    echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                                                }
                                            } else {
                                                echo '<option value="">Select Organisation</option>';
                                                $orgqr = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE `status`='1'");
                                                while ($fthorg = mysqli_fetch_object($orgqr)) {
                                                    echo "<option value='" . $fthorg->id . "' >" . $fthorg->organisation . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <div id="orgerror" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="orgmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="prjctnm">Project</label>
                                        <span class="span">*</span>
                                        <select class="form-control select2" name="prjctnm" id="prjctnm">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                echo '<option value="' . $prj_name . '" selected>' . $pname . '</option>';
                                                $prjqr = mysqli_query($con, "SELECT id,pname FROM prj_project WHERE status='1' AND (ptype_org='$org' OR ptype='Corporate') AND id != '$prj_name'");
                                                while ($prjnm = mysqli_fetch_object($prjqr)) {
                                                    echo "<option value='$prjnm->id'>" . $prjnm->pname . "</option>";
                                                }
                                            } else {
                                                echo '<option value="">Select Project</option>';
                                            }
                                            ?>
                                        </select>
                                        <div id="prjerror" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="prjmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="sbprjctnm">Sub Project</label>
                                        <span class="span">*</span>
                                        <select class="form-control select2" name="sbprjctnm" id="sbprjctnm">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                echo '<option value="' . $sprj_name . '" selected>' . $spname . '</option>';
                                                $spqr = mysqli_query($con, "SELECT id,spname FROM prj_subproject WHERE pid='$prj_name' AND id != '$sprj_name'");
                                                if (mysqli_num_rows($spqr) > 0) {
                                                    echo "<option value=''>Select Sub Project</option>";
                                                    while ($sprjnm = mysqli_fetch_object($spqr)) {
                                                        echo "<option value='" . $sprjnm->id . "'>" . $sprjnm->spname . "</option>";
                                                    }
                                                } else {
                                                    echo "<option value=''>No Sub Project Found</option>";
                                                }
                                            } else {
                                                echo '<option value="">Select Sub Project</option>';
                                            }
                                            ?>
                                        </select>
                                        <div id="subprjerror" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="subprjmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="opnbalfor">Type / Head</label>
                                        <span class="span">*</span>
                                        <select class="form-control select2" name="opnbalfor" id="opnbalfor">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                echo '<option value="' . $opnbalfor . '" selected>' . $subtypenm . '</option>';
                                                $getbmsqr = mysqli_query($con, "select id,subtypenm FROM fin_grouping_subtype where status='1' id != '$opnbalfor'");
                                                while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                    echo '<option value="' . $fthbms->id . '">' . $fthbms->subtypenm . '</option>';
                                                }
                                            } else {
                                                echo '<option value="">Select Balance For</option>';
                                                $getbmsqr = mysqli_query($con, "select id,subtypenm FROM fin_grouping_subtype where status='1'");
                                                while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                    echo '<option value="' . $fthbms->id . '">' . $fthbms->subtypenm . '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                        <div id="addbalerror" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="addbalmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label for="seltypname">Head Name</label>
                                        <span class="span">*</span>
                                        <select class="form-control select2" name="seltypname" id="seltypname">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                echo '<option value="' . $seltypname . '" selected>' . $head_name . '</option>';
                                            } else { ?>
                                                <option value="">Pick Name</option>
                                            <?php } ?>
                                        </select>
                                        <div id="nameerror" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="namemsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label for="amt_type">Amount Type</label>
                                        <span class="span">*</span>
                                        <select class="form-control select2" name="amt_type" id="amt_type">
                                            <?php
                                            if (isset($_GET['id'])) {
                                                echo "<option value='" . $amt_type . "'selected>" . $amt_type . "</option>";
                                                if ($amt_type == 'Debit') {
                                                    echo "<option value='Credit'>Credit</option>";
                                                } else {
                                                    echo "<option value='Debit'>Debit</option>";
                                                }
                                            } else {
                                                echo "<option value=''>Select Amount Type</option>";
                                                echo "<option value='Credit'>Credit</option>";
                                                echo "<option value='Debit'>Debit</option>";
                                            }
                                            ?>
                                        </select>
                                        <div id="amttypeerror" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="amttypemsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label for="opnbalamt">Opening Balance Amount</label>
                                        <span class="span">*</span>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                            <input type="text" class="form-control" name="opnbalamt" id="opnbalamt"
                                                value="<?php if (isset($_GET['id'])) echo abs($opnbalamt); ?>"
                                                placeholder="9999.99" autocomplete="off"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            <div id="amterror" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="amtmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label for="opnbal_date">Balance As On Date</label>
                                        <span class="span">*</span>

                                        <input type="date" name="opnbal_date" id="opnbal_date" class="form-control" max="<?php echo date('Y-m-d'); ?>"
                                            value="<?php if (isset($_GET['id'])) echo $opnbal_date; ?>" onkeydown="return false"
                                            onpaste="return false">

                                        <div id="dateerror" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="datemsg"></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-10 col-md-4 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label for="amount">Message</label> <span class="span">*</span>
                                        <textarea name="mymsg" placeholder="Enter Message" class="form-control" id="mymsg" autocomplete="off"><?php if (isset($_GET['id'])) echo $msg; ?></textarea>
                                        <div id="Errormsg" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 12px;" id="errorMsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6 mt-2">
                                    <div class="form-group float-right mt-2">
                                        <input type="submit"
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $name = "upopnbalsbmt";
                                                $value = "UPDATE";
                                                $class = "btn btn-primary";
                                            } else {
                                                $name = "opnbalsbmt";
                                                $value = "ADD";
                                                $class = "btn btn-success";
                                            }
                                            ?>
                                            name="<?php echo $name; ?>" class="<?php echo $class; ?>" id="opnbalsbmt" value="<?php echo $value; ?>">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        $("#opnbalsbmt").click(function() {
            var orgnsn = $('#orgnsn').val();
            var prjctnm = $('#prjctnm').val();
            var sbprjctnm = $('#sbprjctnm').val();
            var opnbalfor = $("#opnbalfor").val();
            var seltypname = $("#seltypname").val();
            var opnbalamt = $("#opnbalamt").val();
            var amt_type = $("#amt_type").val();
            var opnbal_date = $("#opnbal_date").val();
            var mymsg = $("#mymsg").val();

            var numbers = /^[0-9]+\.?[0-9]*$/;

            if (orgnsn == '') {
                $("#orgmsg").html("Select The Organisation");
                $("#orgerror").show().delay(6000).fadeOut();
                $('#orgnsn').css("border", "1px solid #ec1313");
                $('#orgnsn').focus();
                return false;
            } else if (prjctnm == '') {
                $("#prjmsg").html("Select The Project");
                $("#prjerror").show().delay(6000).fadeOut();
                $('#prjctnm').css("border", "1px solid #ec1313");
                $('#prjctnm').focus();
                return false;
            } else if (sbprjctnm == '') {
                $("#subprjmsg").html("Select The Sub Project");
                $("#subprjerror").show().delay(6000).fadeOut();
                $('#sbprjctnm').css("border", "1px solid #ec1313");
                $('#sbprjctnm').focus();
                return false;
            } else if (opnbalfor == '') {
                $("#addbalmsg").html("Select The Type For Which You Want To Provide Opening Balance");
                $("#addbalerror").show().delay(6000).fadeOut();
                $('#opnbalfor').css("border", "1px solid #ec1313");
                $('#opnbalfor').focus();
                return false;
            } else if (seltypname == '') {
                $("#namemsg").html("Pick The Respected Type Name");
                $("#nameerror").show().delay(6000).fadeOut();
                $('#seltypname').css("border", "1px solid #ec1313");
                $('#seltypname').focus();
                return false;
            } else if (amt_type == '') {
                $("#amttypemsg").html("Select Amount Type");
                $("#amttypeerror").show().delay(6000).fadeOut();
                $('#seltypname').css("border", "1px solid #ec1313");
                $('#seltypname').focus();
                return false;
            } else if (opnbalamt == '' || !opnbalamt.match(numbers)) {
                $("#amtmsg").html("Mention The Exact Opening Balance Amount");
                $("#amterror").show().delay(6000).fadeOut();
                $('#amt_type').css("border", "1px solid #ec1313");
                $('#amt_type').focus();
                return false;
            } else if (opnbal_date == '') {
                $("#datemsg").html("Pick The Date For Which You Have Given The Opening Balance");
                $("#dateerror").show().delay(6000).fadeOut();
                $('#opnbal_date').css("border", "1px solid #ec1313");
                $('#opnbal_date').focus();
                return false;
            } else if (mymsg == '') {
                $("#errorMsg").html("! Please enter a message");
                $("#Errormsg").show().delay(6000).fadeOut();
                $('#mymsg').css("border", "1px solid #ec1313");
                $('#mymsg').focus();
                return false;
            } else {
                return true;
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $("#orgnsn").change(function() {
            var orgnsn = $("#orgnsn").val();
            $("#opnbalfor").val("");
            $("#seltypname").val("");
            $("#seltypname").html('<option>--- Pick Name ---</option>');

            $.ajax({
                url: "getuname.php",
                data: {
                    action: "getvalidhead",
                    orgnsn: orgnsn
                },
                type: 'POST',
                success: function(response) {
                    //var resp = $.trim(response);
                    $("#opnbalfor").html(response);
                }
            });
        });

        $("#opnbalfor").change(function() {
            var openbalfor = $(this).val();
            var orgnsn = $("#orgnsn").val();
            //alert("inside change function="+openbalfor);
            if (openbalfor != '') {
                $.ajax({
                    url: "getuname.php",
                    data: {
                        action: "getuname",
                        opnbaltyp: openbalfor,
                        orgnsn: orgnsn
                    },
                    type: 'POST',
                    success: function(response) {
                        //alert(response);
                        //var resp = $.trim(response);
                        $("#seltypname").html(response);
                    }
                });
            } else {
                $("#seltypname").html('<option>Select A Valid Balance For</option>');
            }
        });
    });
</script>

<?php if (isset($_GET['obid'])) { ?>
    <script>
        $(document).ready(function() {
            getnm();

            function getnm() {
                var openbalfor = $("#opnbalfor").val();

                if (openbalfor != '') {
                    $.ajax({
                        url: "getuname.php",
                        data: {
                            action: "getuname",
                            opnbaltyp: openbalfor,
                            typid: <?php echo $row->seltypname; ?>
                        },
                        type: 'POST',
                        success: function(response) {
                            var resp = $.trim(response);
                            $("#seltypname").html(resp);
                        }
                    });
                } else {
                    $("#seltypname").html('<option>Select A Valid Balance For</option>');
                }
            }
        });
    </script>
<?php } ?>
<script>
    $(function() {
        $("#orgnsn").change(function() {
            var orgid = $(this).val();
            if (orgid != "") {
                $.ajax({
                    url: "get_prj_subprj.php",
                    data: {
                        orgid: orgid,
                        type: 'orgnsn'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#prjctnm").html(rslt);
                    }
                });
            } else {
                $("#prjctnm").html('<option value="" disabled selected>Select Project</option>');
                $("#sbprjctnm").html('<option value="" disabled selected>Select Sub Project</option>');
            }
        });

        $("#prjctnm").change(function() {
            var prjid = $(this).val();
            if (prjid != "") {
                $.ajax({
                    url: "get_prj_subprj.php",
                    data: {
                        prjid: prjid,
                        type: 'prjnm'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#sbprjctnm").html(rslt);
                    }
                });
            } else {
                $("#sbprjctnm").html('<option value="" disabled selected>Select Sub Project</option>');
            }
        });
    });
</script>
<!-- Santosh 9/7/2025 -->