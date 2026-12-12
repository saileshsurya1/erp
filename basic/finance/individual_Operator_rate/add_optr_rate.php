<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('rate_helpers.php');
require_once '../../new_header.php';
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once('operatorajax.php');
include_once("../../erp_reports/all_activity/function.php");

if ((isset($_GET['id']) && $_GET['id'] != '') || (isset($_GET['opid']) && $_GET['opid'] != '')) {
    $redir_id = !empty($_GET['id']) ? $_GET['id'] : $_GET['opid'];
    header("Location: edit_optr_rate.php?id=" . urlencode($redir_id));
    exit;
}

$sesuserid = $_SESSION['ERP_SESS_ID'];
$currdate  = date('Ymd');
$ip_addrs  = $_SERVER['REMOTE_ADDR'];

$succmsg = '';
$errmsg  = '';

# Code to Save Operator Rate
if (isset($_POST['sbmtbtn'])) {
    $orgid        = mysqli_real_escape_string($con, trim($_POST['org']));
    $prjid_raw    = mysqli_real_escape_string($con, trim($_POST['selprojname']));
    $subprjid_raw = mysqli_real_escape_string($con, trim($_POST['selsubprj']));
    $stateid      = mysqli_real_escape_string($con, trim($_POST['selstate']));
    $distid       = mysqli_real_escape_string($con, trim($_POST['seldist']));
    $blockid      = mysqli_real_escape_string($con, trim($_POST['selblock']));
    $gpid         = mysqli_real_escape_string($con, trim($_POST['selgp']));
    $optrid       = mysqli_real_escape_string($con, trim($_POST['seloptr']));
    $optrrate     = mysqli_real_escape_string($con, trim($_POST['seloptrate']));

    $fromDate     = mysqli_real_escape_string($con, convertPostToMonthYear($_POST['fromDate'] ?? ''));

    $toDate       = mysqli_real_escape_string($con, convertPostToMonthYear($_POST['toDate'] ?? ''));

    $message      = mysqli_real_escape_string($con, trim($_POST['txtmsg']));

    $prjid_parts = explode('#', $prjid_raw);
    $prjid       = $prjid_parts[0];

    $subprjid_parts = explode('#', $subprjid_raw);
    $subprjid       = $subprjid_parts[0];


    if ($orgid == '' || $prjid == '' || $subprjid == '' || $stateid == '' || $distid == '' || $blockid == '' || $gpid == '' || $optrid == '' || $optrrate == '' || $fromDate == '' || $toDate == '') {
        $errmsg = "Please fill in all required fields.";
    
    } elseif (parseMonthYearYm($toDate) < parseMonthYearYm($fromDate)) {
    
        $errmsg = "To Date cannot be before From Date.";
    } else {
        // Check if this operator already has a rate request for the same org/project/subproject/state/dist/block/gp
        $check_dup = "SELECT id FROM `fin_individual_operator_rate`
            WHERE operatorid = '$optrid'
              AND organisation_id = '$orgid'
              AND projectid = '$prjid'
              AND subprojectid = '$subprjid'
              AND stateid = '$stateid'
              AND distid = '$distid'
              AND blockid = '$blockid'
              AND gpid = '$gpid'
              AND is_renew = '1'
              AND aprvstatus IN ('0', '1', '2')
            LIMIT 1";

        $check_result = mysqli_query($con, $check_dup);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $errmsg = "An operator rate request already exists for this operator in the selected location.";
        } else {
            $uniqueid = date('YmdHis');

            $insert_main = "INSERT INTO `fin_individual_operator_rate`
                (`operatorid`, `organisation_id`, `projectid`, `subprojectid`, `stateid`, `distid`, `blockid`, `gpid`, `optrrate`, `fromdate`, `todate`, `aprvstatus`, `aprvl_stage_no`, `uniqueid`, `status`, `message`, `created_on`, `created_by`, `is_renew`)
                VALUES
                ('$optrid', '$orgid', '$prjid', '$subprjid', '$stateid', '$distid', '$blockid', '$gpid', '$optrrate', '$fromDate', '$toDate', '0', '0', '$uniqueid', '0', '$message', NOW(), '$sesuserid', '1')";
            

            if (mysqli_query($con, $insert_main)) {
                $inserted_id = mysqli_insert_id($con);

                $insert_history = "INSERT INTO `fin_individual_operator_rate_approval_details`
                    (`rate_req_id`, `hold_days`, `hold_end_date`, `approvalstatus`, `stage_no`, `group_id`, `approvedby`, `remark`, `aprvl_msg`, `created_on`, `ip_address`)
                    VALUES
                    ('$inserted_id', '0', '0000-00-00 00:00:00', '0', '0', '1', '$sesuserid', 'Request Raised', '$message', NOW(), '$ip_addrs')";
                    if (mysqli_query($con, $insert_history)) {
                        $module = "Finance";
                        $sub_module = "Operator Payment";
                        $sub_sub_module = "Individual Operator Rate";
                        $sub_sub_sub_module = "My Request";
                        $sts_dtls = "Raised"; // put action status details 
                        $module_dtls = "individual_Operator_rate/view_individual_operator_rate.php?id=" . $inserted_id;
                        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sesuserid, $sub_sub_module, $sub_sub_sub_module);
                    }
                


                $succmsg = "Operator rate request #$inserted_id added successfully!";
            } else {
                $errmsg = "Error saving operator rate: " . mysqli_error($con);
            }
        }
    }
}


?>
<style type="text/css">
    .form-control {
        border-radius: 0px;
    }

    label {
        font-weight: 100
    }

    .bg-heading {
        background: #31708f;
        color: #fff;
        padding: 3px;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        padding-right: 40px;
        /* space for eye icon */
    }

    .toggle-eye {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #6c757d;
    }

    .toggle-eye:hover {
        color: #000;
    }

    .masked-input {
        -webkit-text-security: disc;
        text-security: disc;
        /* fallback */
    }

    .span {
        color: red;
    }
</style>

<title>Add Operator Rate: Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                            <h4 class="alert-success fw-bolder p-3 text-center"><?php if (isset($_GET['id'])) {
                                                                                    echo "Update Operator Rate ";
                                                                                } else {
                                                                                    echo "Add Operator Rate ";
                                                                                } ?>
                                <span class="float-right list_icon">
                                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                                </span>
                            </h4>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <?php if (!empty($succmsg)) { ?>
                                <div class="alert alert-success alert-dismissible" role="alert">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <strong><i class="fa fa-check-circle"></i> Success!</strong> <?php echo $succmsg; ?>
                                    <div class="mt-2">
                                        <a href="All_individual_Operator_rate.php" class="btn btn-sm btn-primary">Go to All Request List</a>
                                        <a href="My_individual_Operator_rate.php" class="btn btn-sm btn-info">Go to My Request List</a>
                                        <a href="add_optr_rate.php" class="btn btn-sm btn-default">Add Another Rate</a>
                                    </div>
                                </div>
                            <?php } ?>

                            <?php if (!empty($errmsg)) { ?>
                                <div class="alert alert-danger alert-dismissible" role="alert">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <strong><i class="fa fa-exclamation-triangle"></i> Error!</strong> <?php echo $errmsg; ?>
                                </div>
                            <?php } ?>

                            <form name="form" method="POST" enctype="multipart/form-data" id="frmOptr">

                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1" style="border:1px solid #ddd; padding:5px; border-radius:5px;">

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="org">Organisation Name</label><span class="span"> *</span>

                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selprojname' id='selprojname' disabled>";
                                                $sql1 = "SELECT id, organisation FROM `prj_organisation` WHERE id='$orgid' AND status='1'";
                                                $result1 = mysqli_query($con, $sql1);
                                                $numrows = mysqli_num_rows($result1);
                                                if ($numrows > 0) {
                                                    while ($orgdata = mysqli_fetch_object($result1)) {
                                                        echo "<option value='$orgdata->id' selected> $orgdata->organisation </option>";
                                                    }
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='org' id='org' required>";
                                                echo "<option value=''>--Select--</option>";
                                                $sql2 = "SELECT DISTINCT x.orgn_name, y.organisation FROM `prj_order` x JOIN `prj_organisation` y ON x.`orgn_name` = y.`id` AND x.approve_status !=6 AND y.`status` = '1' ORDER BY y.organisation";
                                                $result2 = mysqli_query($con, $sql2);

                                                if (mysqli_num_rows($result2) > 0) {
                                                    while ($orgdata = mysqli_fetch_object($result2)) {
                                                        echo "<option value='{$orgdata->orgn_name}'>" .
                                                            htmlspecialchars($orgdata->organisation) .
                                                            "</option>";
                                                    }
                                                } else {
                                                    echo "<option value=''>Not Available</option>";
                                                }
                                            }
                                            ?>
                                            </select>
                                            <strong style='color:red;font-size: 12px;' id='orgmsg'></strong>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="project">Project Name</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selprojname' id='selprojname' disabled>";
                                                $sql1 = "SELECT id, pname FROM `prj_project` WHERE id='$prjid' AND status='1'";
                                                $result1 = mysqli_query($con, $sql1);
                                                $numrows = mysqli_num_rows($result1);
                                                if ($numrows > 0) {
                                                    while ($projdata = mysqli_fetch_object($result1)) {
                                                        echo "<option value='$projdata->id' selected> $projdata->pname </option>";
                                                    }
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selprojname' id='selprojname' required onchange='getProjectName()'>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='projmsg'></strong>";
                                            } ?>

                                            <input type="hidden" name="hidprjname" id="hidprjname" readonly />
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="subprj">Sub Project</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selsubprj' id='selsubprj' disabled>";
                                                $sql2 = "SELECT id, spname FROM `prj_subproject` WHERE pid='$prjid' AND id='$subprjid' AND status='1'";
                                                $result2 = mysqli_query($con, $sql2);
                                                $numrows = mysqli_num_rows($result2);
                                                if ($numrows > 0) {
                                                    while ($subprojdata = mysqli_fetch_object($result2)) {
                                                        echo "<option value='$subprojdata->id' selected> $subprojdata->spname </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selsubprj' id='selsubprj' required onchange='getSubProjectName()'>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='subprojmsg'></strong>";
                                            } ?>

                                            <input type="hidden" name="hidsbprjname" id="hidsbprjname" readonly />
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="rate">State</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selstate' id='selstate' disabled>";
                                                $sql3 = "SELECT id, sname FROM `prj_state` WHERE id='$stateid' AND status='1' ORDER BY sname";
                                                $result3 = mysqli_query($con, $sql3);
                                                $numrows = mysqli_num_rows($result3);
                                                if ($numrows > 0) {
                                                    while ($statedata = mysqli_fetch_object($result3)) {
                                                        echo "<option value='$statedata->id' selected> $statedata->sname </option>";
                                                    }
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selstate' id='selstate' required><option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='statemsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="rate">District</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='seldist' id='seldist' disabled>";
                                                $sql4 = "SELECT id, distname FROM `prj_district` WHERE sid='$stateid' AND id='$distid' AND status='1'";
                                                $result4 = mysqli_query($con, $sql4);
                                                $numrows = mysqli_num_rows($result4);
                                                if ($numrows > 0) {
                                                    while ($distdata = mysqli_fetch_object($result4)) {
                                                        echo "<option value='$distdata->id' selected> $distdata->distname </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='seldist' id='seldist' required>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='distmsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="rate">Block</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selblock' id='selblock' disabled>";
                                                $sql5 = "SELECT id, blockname FROM `prj_block` WHERE sid='$stateid' AND did='$distid' AND id='$blockid' AND status='1'";
                                                $result5 = mysqli_query($con, $sql5);
                                                $numrows = mysqli_num_rows($result5);
                                                if ($numrows > 0) {
                                                    while ($blockdata = mysqli_fetch_object($result5)) {
                                                        echo "<option value='$blockdata->id' selected> $blockdata->blockname </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selblock' id='selblock' required>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='blockmsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="rate">Grama Panchayat</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selgp' id='selgp' disabled>";
                                                $sql5 = "SELECT id, gpname FROM `prj_gpanchayat` WHERE sid='$stateid' AND did='$distid' AND bid='$blockid' AND status='1'";
                                                $result5 = mysqli_query($con, $sql5);
                                                $numrows = mysqli_num_rows($result5);
                                                if ($numrows > 0) {
                                                    while ($gpdata = mysqli_fetch_object($result5)) {
                                                        echo "<option value='$gpdata->id' selected> $gpdata->gpname </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selgp' id='selgp' required>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='gpidmsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="rate">Operator</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='seloptr' id='seloptr' disabled>";
                                                $sql5 = "SELECT id, gpname FROM `prj_gpanchayat` WHERE sid='$stateid' AND did='$distid' AND bid='$blockid' AND status='1'";
                                                $result5 = mysqli_query($con, $sql5);
                                                $numrows = mysqli_num_rows($result5);
                                                if ($numrows > 0) {
                                                    while ($gpdata = mysqli_fetch_object($result5)) {
                                                        echo "<option value='$gpdata->id' selected> $gpdata->gpname </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='seloptr' id='seloptr' required>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='optrmsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="seloptrate">Operator Rate (₹)</label><span class="span"> *</span>
                                            <div class="input-group">
                                                <input type="number" step="0.01" min="0" class="form-control" name="seloptrate" id="seloptrate" required placeholder="Rate Amount" autocomplete="off" />
                                                <span class="input-group-btn">
                                                    <button type="button" class="btn btn-warning" id="btn_edit_rate" style="display:none;" title="Click to edit operator rate">
                                                        <i class="fa fa-pencil"></i> Edit
                                                    </button>
                                                </span>
                                            </div>
                                            <strong style='color:red;font-size: 12px;' id='ratemsg'></strong>
                                            <div id="rateInfoMsg" style="font-size: 11px; margin-top: 4px;"></div>
                                        </div>
                                    </div>
                                    <!-- 11-10-2026 start by sailesh -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="fromDate">From Date</label><span class="span"> *</span>
                                            <input type="month" class="form-control" name="fromDate" id="fromDate" required />
                                            <strong style='color:red;font-size: 12px;' id='fromdatemsg'></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="toDate">To Date</label><span class="span"> *</span>
                                            <input type="month" class="form-control" name="toDate" id="toDate" required />
                                            <strong style='color:red;font-size: 12px;' id='todatemsg'></strong>
                                        </div>
                                    </div>
                                    <!-- 11-10-2026 end by sailesh -->
                                    <div class="col-lg-5 col-md-8 col-sm-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="txtmsg">Remarks / Message</label>
                                            <textarea class="form-control" name="txtmsg" id="txtmsg" rows="2" placeholder="Enter remarks or reason for rate here..."></textarea>
                                        </div>
                                    </div>

                                </div>

                                <br />
                                <div class="row">
                                    <div class="mt-1 pull-right">
                                        <button type="reset" class="btn btn-default btn-sm" onclick="location.reload();">Reset</button>
                                        <button type='submit' class='btn btn-success btn-sm validsubmit' name='sbmtbtn' id='sbmtbtn'>
                                            <i class="fa fa-save"></i> Submit
                                        </button>
                                    </div>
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
<script>
    // Form Validation
    $(document).ready(function() {
        // 11-10-2026 start by sailesh
        $("#fromDate").on("change", function() {
            var fromDate = $(this).val();
            if (fromDate) {
                $("#toDate").attr("min", fromDate);
                $("#fromDate").css("border", "");
                $("#fromdatemsg").hide();
                var toDate = $("#toDate").val();
                if (toDate && toDate < fromDate) {
                    $("#toDate").val("").css("border", "2px solid #ec1313");
                    $("#todatemsg").html("To Date cannot be before From Date!").show().delay(4000).fadeOut();
                }
            }
        });

        $("#toDate").on("change", function() {
            var fromDate = $("#fromDate").val();
            var toDate = $(this).val();
            if (fromDate && toDate && toDate < fromDate) {
                $(this).val("").css("border", "2px solid #ec1313").focus();
                $("#todatemsg").html("To Date cannot be before From Date!").show().delay(4000).fadeOut();
            } else {
                $(this).css("border", "");
                $("#todatemsg").hide();
            }
        });

        $("#sbmtbtn").click(function(e) {
            var org_nm    = $("#org").val();
            var prj_nm    = $("#selprojname").val();
            var subprj_nm = $("#selsubprj").val();
            var state     = $("#selstate").val();
            var district  = $("#seldist").val();
            var block     = $("#selblock").val();
            var gampach   = $("#selgp").val();
            var optr      = $("#seloptr").val();
            var optrate   = $("#seloptrate").val();
            
            var fromDate  = $("#fromDate").val();
            var toDate    = $("#toDate").val();
            

            if (!org_nm) {
                $('#org').css("border", "2px solid #ec1313").focus();
                $('#orgmsg').html("Select Organisation!").show().delay(4000).fadeOut();
                return false;
            }
            if (!prj_nm) {
                $('#selprojname').css("border", "2px solid #ec1313").focus();
                $('#projmsg').html("Select Project!").show().delay(4000).fadeOut();
                return false;
            }
            if (!subprj_nm) {
                $('#selsubprj').css("border", "2px solid #ec1313").focus();
                $('#subprojmsg').html("Select Sub Project!").show().delay(4000).fadeOut();
                return false;
            }
            if (!state) {
                $('#selstate').css("border", "2px solid #ec1313").focus();
                $('#statemsg').html("Select State!").show().delay(4000).fadeOut();
                return false;
            }
            if (!district) {
                $('#seldist').css("border", "2px solid #ec1313").focus();
                $('#distmsg').html("Select District!").show().delay(4000).fadeOut();
                return false;
            }
            if (!block) {
                $('#selblock').css("border", "2px solid #ec1313").focus();
                $('#blockmsg').html("Select Block!").show().delay(4000).fadeOut();
                return false;
            }
            if (!gampach) {
                $('#selgp').css("border", "2px solid #ec1313").focus();
                $('#gpidmsg').html("Select Gram Panchayat!").show().delay(4000).fadeOut();
                return false;
            }
            if (!optr) {
                $('#seloptr').css("border", "2px solid #ec1313").focus();
                $('#optrmsg').html("Select Operator!").show().delay(4000).fadeOut();
                return false;
            }
            if (optrate === '' || parseFloat(optrate) < 0 || isNaN(optrate)) {
                $('#seloptrate').css("border", "2px solid #ec1313").focus();
                $('#ratemsg').html("Enter a valid Operator Rate!").show().delay(4000).fadeOut();
                return false;
            }
            
            if (!fromDate) {
                $('#fromDate').css("border", "2px solid #ec1313").focus();
                $('#fromdatemsg').html("Select From Date!").show().delay(4000).fadeOut();
                return false;
            }
            if (!toDate) {
                $('#toDate').css("border", "2px solid #ec1313").focus();
                $('#todatemsg').html("Select To Date!").show().delay(4000).fadeOut();
                return false;
            }
            if (toDate < fromDate) {
                $('#toDate').css("border", "2px solid #ec1313").focus();
                $('#todatemsg').html("To Date cannot be before From Date!").show().delay(4000).fadeOut();
                return false;
            }
            
            return true;
        });

    });
</script>

<script language="javascript">
    $(document).ready(function() {

        //Fetching Project Name
        $('#org').on('change', function() {
            $("#selprojname,#selsubprj,#selstate,#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var orgVal = $(this).val();
            if (!orgVal) {
                return;
            }

            $.ajax({
                url: "operatorajax.php",
                type: "GET",
                data: {
                    org_id: orgVal
                },
                success: function(data) {

                    if (data && data.trim() !== '') {
                        $("#selprojname").html(data);
                    } else {
                        $("#selprojname").html('<option value="">No Project Available</option>');
                    }

                },
                error: function() {
                    $("#selprojname").html('<option value="">Error loading projects</option>');
                }
            });
        });

        //Fetching Sub Project Name
        $('#selprojname').on('change', function() {
            $("#selsubprj,#selstate,#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var prjVal = $("#selprojname").val();
            var aarval = prjVal.split("#");
            var optVal = aarval[0];

            $.ajax({
                url: "operatorajax.php",
                type: "GET",
                data: {
                    proj_id: optVal
                },
                success: function(data) {
                    if (data && data.trim() !== '') {
                        $("#selsubprj").html(data);
                    } else {
                        $("#selsubprj").html('<option value="">--Select--</option>');
                    }
                }
            });
        });

        //Fetching state name from sub project
        $('#selsubprj').on('change', function() {
            $("#selstate,#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var subprjVal = $("#selsubprj").val();
            var aarval = subprjVal.split("#");
            var optVal = aarval[0];

            $.ajax({
                url: "operatorajax.php",
                type: "GET",
                data: {
                    subproj_id: optVal
                },
                success: function(data) {
                    $("#selstate").html(data);
                }
            });
        });


        //Fetching Project's District Name
        $('#selstate').on('change', function() {
            $("#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var stateid = $("#selstate").val();
            $.get("operatorajax.php", {
                dist_stid: stateid
            }, function(data) {
                $("#seldist").html(data);
            });
        });

        //Fetching Project's Block Name
        $('#seldist').on('change', function() {
            $("#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var distictid = $("#seldist").val();

            if (distictid != "") {
                $.get("operatorajax.php", {
                    blk_distid: distictid
                }, function(data) {
                    $("#selblock").html(data);
                });
            }
        });

        //Fetching Project's GP Name
        $('#selblock').on('change', function() {
            $("#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var blockid = $("#selblock").val();

            if (blockid != "") {
                $.get("operatorajax.php", {
                    gp_blkid: blockid
                }, function(data) {
                    $("#selgp").html(data);
                });
            }
        });

        // Fetching Project's operator Name
        $('#selgp').on('change', function() {
            $("#seloptr").html('<option value="">--Select--</option>');
            $("#seloptrate").val('').prop('readonly', false).css("background-color", "#fff");
            $("#btn_edit_rate").hide();
            $("#rateInfoMsg").hide().html('');

            var gpid = $("#selgp").val();
            if (gpid != "") {
                $.get("operatorajax.php", {
                    selgp: gpid
                }, function(data) {
                    $("#seloptr").html(data);
                });
            }
        });

        // Fetching Project's operator Rate
        $('#seloptr').on('change', function() {
            var optrid = $("#seloptr").val();
            var rateField = $("#seloptrate");
            var editBtn = $("#btn_edit_rate");
            var rateInfo = $("#rateInfoMsg");

            rateField.val('').prop('readonly', false).css("background-color", "#fff");
            editBtn.hide();
            rateInfo.hide().html('');

            if (optrid != "") {
                $.ajax({
                    url: "operatorajax.php",
                    type: "GET",
                    data: {
                        seloptrate: optrid
                    },
                    dataType: "json",
                    success: function(resp) {
                        if (resp && resp.found && resp.rate !== '' && parseFloat(resp.rate) > 0) {
                            rateField.val(resp.rate).prop('readonly', true).css("background-color", "#f0f0f0");
                            editBtn.show();
                            rateInfo.html("<span class='text-success fw-bold'><i class='fa fa-check-circle'></i> Rate ₹" + resp.rate + " found in prj_optr_rate (Read-only). Click 'Edit' to change.</span>").show();
                        } else {
                            rateField.val('').prop('readonly', false).css("background-color", "#fff");
                            editBtn.hide();
                            rateInfo.html("<span class='text-muted'><i class='fa fa-info-circle'></i> No previous rate record found. Please enter rate amount manually.</span>").show();
                        }
                    },
                    error: function() {
                        rateField.val('').prop('readonly', false).css("background-color", "#fff");
                        editBtn.hide();
                        rateInfo.hide().html('');
                    }
                });
            }
        });

        // Click Edit button to remove readonly and enable input
        $("#btn_edit_rate").on('click', function(e) {
            e.preventDefault();
            $("#seloptrate").prop('readonly', false).css("background-color", "#fff").focus();
            $("#rateInfoMsg").html("<span class='text-warning fw-bold'><i class='fa fa-pencil'></i> Read-only removed. You can now input custom rate amount.</span>").show();
        });


    });

    function getProjectName() {
        var selprojname = $("#selprojname option:selected").text();
        $("#hidprjname").val(selprojname);
    }

    function getSubProjectName() {
        var selsubprj = $("#selsubprj option:selected").text();
        $("#hidsbprjname").val(selsubprj);
    }

</script>