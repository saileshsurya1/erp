<?php
require_once('../../auth.php');
require_once('../../config.php');
// 12-11-2026 start by sailesh
require_once('rate_helpers.php');
// 12-11-2026 end by sailesh

$sesuserid = $_SESSION['ERP_SESS_ID'];
$ip_addrs  = $_SERVER['REMOTE_ADDR'];

$succmsg = '';
$errmsg  = '';

// 21-09-2026 start by sailesh
$edit_id = 0;
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $edit_id = (int)$_GET['id'];
} elseif (isset($_GET['opid']) && !empty($_GET['opid'])) {
    $edit_id = (int)$_GET['opid'];
}

if ($edit_id <= 0) {
    header("Location: All_individual_Operator_rate.php");
    exit;
}
// end 21-09-2026

// 11-10-2026 start by sailesh
$new_record_id = 0;
# Code to Renew Operator Rate
if (isset($_POST['renewbtn']) || isset($_POST['updatebtn'])) {
    $new_rate    = mysqli_real_escape_string($con, trim($_POST['seloptrate']));
    // 12-11-2026 start by sailesh
    $fromDate    = mysqli_real_escape_string($con, convertPostToMonthYear($_POST['fromDate'] ?? ''));
    // 12-11-2026 end by sailesh
    // 12-11-2026 start by sailesh
    $toDate      = mysqli_real_escape_string($con, convertPostToMonthYear($_POST['toDate'] ?? ''));
    // 12-11-2026 end by sailesh
    $update_msg  = mysqli_real_escape_string($con, trim($_POST['txtmsg']));

    if ($new_rate === '' || !is_numeric($new_rate) || (float)$new_rate < 0) {
        $errmsg = "Please enter a valid rate amount.";
    } elseif ($fromDate === '' || $toDate === '') {
        $errmsg = "Please select both From Date and To Date.";
    // 12-11-2026 start by sailesh
    } elseif (parseMonthYearYm($toDate) < parseMonthYearYm($fromDate)) {
    // 12-11-2026 end by sailesh
        $errmsg = "To Date cannot be before From Date.";
    } else {
        // Fetch current record to renew
        $curr_res = mysqli_query($con, "SELECT * FROM `fin_individual_operator_rate` WHERE id = '$edit_id'");
        if ($curr_res && mysqli_num_rows($curr_res) > 0) {
            $curr_row = mysqli_fetch_assoc($curr_res);
            $old_rate = $curr_row['optrrate'];
            $uniqueid = date('YmdHis');

            $optrid    = mysqli_real_escape_string($con, $curr_row['operatorid']);
            $orgid     = mysqli_real_escape_string($con, $curr_row['organisation_id']);
            $prjid     = mysqli_real_escape_string($con, $curr_row['projectid']);
            $subprjid  = mysqli_real_escape_string($con, $curr_row['subprojectid']);
            $stateid   = mysqli_real_escape_string($con, $curr_row['stateid']);
            $distid    = mysqli_real_escape_string($con, $curr_row['distid']);
            $blockid   = mysqli_real_escape_string($con, $curr_row['blockid']);
            $gpid      = mysqli_real_escape_string($con, $curr_row['gpid']);

            // Insert new renewed record with is_renew = 1
            $insert_renew_sql = "INSERT INTO `fin_individual_operator_rate`
                (`operatorid`, `organisation_id`, `projectid`, `subprojectid`, `stateid`, `distid`, `blockid`, `gpid`, `optrrate`, `fromdate`, `todate`, `aprvstatus`, `aprvl_stage_no`, `uniqueid`, `status`, `message`, `created_on`, `created_by`, `is_renew`)
                VALUES
                ('$optrid', '$orgid', '$prjid', '$subprjid', '$stateid', '$distid', '$blockid', '$gpid', '$new_rate', '$fromDate', '$toDate', '0', '0', '$uniqueid', '0', '$update_msg', NOW(), '$sesuserid', '1')";

            if (mysqli_query($con, $insert_renew_sql)) {
                $new_record_id = mysqli_insert_id($con);

                // Change previous record's is_renew to 0
                mysqli_query($con, "UPDATE `fin_individual_operator_rate` SET `is_renew` = '0' AND `status` = '0' WHERE `id` = '$edit_id'");

                $history_msg = "Rate renewed from Record #$edit_id (Old Rate: ₹$old_rate, New Rate: ₹$new_rate, From: $fromDate, To: $toDate). " . ($update_msg ? "Remarks: $update_msg" : "");

                $insert_history = "INSERT INTO `fin_individual_operator_rate_approval_details`
                    (`rate_req_id`, `hold_days`, `hold_end_date`, `approvalstatus`, `stage_no`, `group_id`, `approvedby`, `remark`, `aprvl_msg`, `created_on`, `ip_address`)
                    VALUES
                    ('$new_record_id', '0', '0000-00-00 00:00:00', '0', '0', '1', '$sesuserid', 'Request Raised', '$history_msg', NOW(), '$ip_addrs')";

                mysqli_query($con, $insert_history);

                $succmsg = "Operator rate renewed successfully! New Request ID: #$new_record_id";
            } else {
                $errmsg = "Failed to renew record: " . mysqli_error($con);
            }
        } else {
            $errmsg = "Record not found.";
        }
    }
}
// 11-10-2026 end by sailesh

require_once '../../new_header.php';
include_once('../../approvalmatrixfunction.php');

// 21-09-2026 start by sailesh
// Fetch record details AFTER header includes to avoid variable shadowing
$target_fetch_id = ($new_record_id > 0) ? $new_record_id : $edit_id;
$record_sql = "SELECT a.*, 
                      a.optrrate as optrrate,
                      a.message as message,
                      b.organisation, 
                      c.pname, 
                      d.spname, 
                      e.distname, 
                      f.blockname, 
                      g.operatorname, 
                      g.operatorid as optr_code, 
                      h.sname, 
                      j.gpname,
                      emp.fullname as created_by_name
               FROM `fin_individual_operator_rate` a 
               LEFT JOIN `prj_organisation` b ON a.organisation_id = b.id 
               LEFT JOIN `prj_project` c ON a.projectid = c.id 
               LEFT JOIN `prj_subproject` d ON a.subprojectid = d.id 
               LEFT JOIN `prj_state` h ON a.stateid = h.id 
               LEFT JOIN `prj_district` e ON a.distid = e.id 
               LEFT JOIN `prj_block` f ON a.blockid = f.id 
               LEFT JOIN `prj_gpanchayat` j ON a.gpid = j.id 
               LEFT JOIN `prj_optr_master` g ON (a.operatorid = g.id OR a.operatorid = g.operatorid)
               LEFT JOIN `mstr_emp` emp ON a.created_by = emp.id
               WHERE a.id = '$target_fetch_id'
               LIMIT 1";

$record_res = mysqli_query($con, $record_sql);
if (!$record_res || mysqli_num_rows($record_res) == 0) {
    echo "<script>alert('Record not found.'); window.location.href='All_individual_Operator_rate.php';</script>";
    exit;
}
$record = mysqli_fetch_object($record_res);
$row = $record;
// end 21-09-2026
?>
<style type="text/css">
    .form-control {
        border-radius: 0px;
    }

    label {
        font-weight: 600;
        font-size: 12px;
    }

    .span {
        color: red;
    }

    .readonly-box {
        background-color: #f7f7f7 !important;
        cursor: not-allowed;
    }

    #rateInfoMsg {
        font-size: 11px;
        margin-top: 4px;
    }
</style>

<!-- 11-10-2026 start by sailesh -->
<title>Renew Operator Rate #<?php echo $edit_id; ?>: Suryam Group</title>
<!-- 11-10-2026 end by sailesh -->

<div id="page-wrapper">
    <section class="top-sec">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                            <!-- 11-10-2026 start by sailesh -->
                            <h4 class="alert-success fw-bolder p-3 text-center">Renew Operator Rate
                            <!-- 11-10-2026 end by sailesh -->
                                <span class="float-right list_icon">
                                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                                </span>
                            </h4>
                        </div>

                        <?php if (!empty($succmsg)) { ?>
                            <div class="col-lg-12">
                                <div class="alert alert-success alert-dismissible" role="alert">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <strong><i class="fa fa-check-circle"></i> Success!</strong> <?php echo $succmsg; ?>
                                    <div class="mt-2">
                                        <!-- 11-10-2026 start by sailesh -->
                                        <a href="view_individual_operator_rate.php?id=<?php echo ($new_record_id > 0 ? $new_record_id : $edit_id); ?>" class="btn btn-sm btn-info">View Renewed Record</a>
                                        <!-- 11-10-2026 end by sailesh -->
                                        <a href="All_individual_Operator_rate.php" class="btn btn-sm btn-primary">Go to All Request List</a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <?php if (!empty($errmsg)) { ?>
                            <div class="col-lg-12">
                                <div class="alert alert-danger alert-dismissible" role="alert">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <strong><i class="fa fa-exclamation-triangle"></i> Error!</strong> <?php echo $errmsg; ?>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <form name="form" method="POST" id="frmEditOptr">

                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1" style="border:1px solid #ddd; padding:15px; border-radius:5px; background: #fafafa;">

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Organisation Name</label>
                                            <input type="text" class="form-control readonly-box" value="<?php echo htmlspecialchars($record->organisation ?? ''); ?>" readonly />
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Project Name</label>
                                            <input type="text" class="form-control readonly-box" value="<?php echo htmlspecialchars($record->pname ?? ''); ?>" readonly />
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Sub Project</label>
                                            <input type="text" class="form-control readonly-box" value="<?php echo htmlspecialchars($record->spname ?? ''); ?>" readonly />
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>State</label>
                                            <input type="text" class="form-control readonly-box" value="<?php echo htmlspecialchars($record->sname ?? ''); ?>" readonly />
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>District</label>
                                            <input type="text" class="form-control readonly-box" value="<?php echo htmlspecialchars($record->distname ?? ''); ?>" readonly />
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Block</label>
                                            <input type="text" class="form-control readonly-box" value="<?php echo htmlspecialchars($record->blockname ?? ''); ?>" readonly />
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Gram Panchayat</label>
                                            <input type="text" class="form-control readonly-box" value="<?php echo htmlspecialchars($record->gpname ?? ''); ?>" readonly />
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Operator</label>
                                            <?php
                                            $optr_label = !empty($record->operatorname) ? $record->operatorname : '';
                                            $optr_code_val = !empty($record->optr_code) ? $record->optr_code : (!empty($record->operatorid) ? $record->operatorid : '');
                                            if ($optr_code_val) {
                                                $optr_label .= ($optr_label ? ' (' . $optr_code_val . ')' : 'Operator #' . $optr_code_val);
                                            }
                                            ?>
                                            <input type="text" class="form-control readonly-box" value="<?php echo htmlspecialchars($optr_label ?: 'Not Available'); ?>" readonly />
                                        </div>
                                    </div>

                                    <!-- 21-09-2026 start by sailesh -->
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="seloptrate">Operator Rate (₹)</label><span class="span"> *</span>
                                            <input type="number" step="0.01" min="0" class="form-control" name="seloptrate" id="seloptrate" required value="<?php echo htmlspecialchars($record->optrrate ?? ''); ?>" placeholder="Enter Rate Amount" autocomplete="off" />
                                            <strong style='color:red;font-size: 12px;' id='ratemsg'></strong>
                                            <div id="rateInfoMsg"><span class="text-info"><i class="fa fa-info-circle"></i> Enter the renewed operator rate amount here.</span></div>
                                        </div>
                                    </div>
                                    <!-- end 21-09-2026 -->
                                    <!-- 11-10-2026 start by sailesh -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="fromDate">From Date</label><span class="span"> *</span>
                                            <!-- 12-11-2026 start by sailesh -->
                                            <input type="month" class="form-control" name="fromDate" id="fromDate" value="<?php echo htmlspecialchars(parseMonthYearYm($record->fromdate ?? '')); ?>" required />
                                            <!-- 12-11-2026 end by sailesh -->
                                            <strong style='color:red;font-size: 12px;' id='fromdatemsg'></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="toDate">To Date</label><span class="span"> *</span>
                                            <!-- 12-11-2026 start by sailesh -->
                                            <input type="month" class="form-control" name="toDate" id="toDate" value="<?php echo htmlspecialchars(parseMonthYearYm($record->todate ?? '')); ?>" min="<?php echo htmlspecialchars(parseMonthYearYm($record->fromdate ?? '')); ?>" required />
                                            <!-- 12-11-2026 end by sailesh -->
                                            <strong style='color:red;font-size: 12px;' id='todatemsg'></strong>
                                        </div>
                                    </div>

                                    <div class="col-lg-5 col-md-8 col-sm-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="txtmsg">Renew Remarks / Reason</label><span class="span"> *</span>
                                            <textarea class="form-control" name="txtmsg" id="txtmsg" rows="2" placeholder="Provide a reason for renewing the operator rate..." required><?php echo htmlspecialchars($record->message ?? ''); ?></textarea>
                                            <strong style='color:red;font-size: 12px;' id='msgbox'></strong>
                                        </div>
                                    </div>

                                </div>

                                <br />
                                <div class="row">
                                    <div class="col-lg-12 text-right mt-1">
                                        <a href="All_individual_Operator_rate.php" class="btn btn-default btn-sm">Cancel</a>
                                        <button type='submit' class='btn btn-success btn-sm validsubmit' name='renewbtn' id='updatebtn'>
                                            <i class="fa fa-refresh"></i> Renew Record
                                        </button>
                                    </div>
                                </div>
                                <!-- 11-10-2026 end by sailesh -->
                            </form>
                        </div>

                        <!-- History Section -->
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-4">
                            <h5 class="fw-bolder p-2 bg-info text-white"><i class="fa fa-history"></i> Rate & Approval History</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover">
                                    <thead class="bg-dark">
                                        <tr>
                                            <th>#</th>
                                            <!-- 11-10-2026 start by sailesh -->
                                            <th>Request ID</th>
                                            <th>Rate (₹)</th>
                                            <th>From Date</th>
                                            <th>To Date</th>
                                            <!-- 11-10-2026 end by sailesh -->
                                            <th>Action / Remark</th>
                                            <th>Message / Details</th>
                                            <th>Stage</th>
                                            <th>Action By</th>
                                            <th>Date & Time</th>
                                            <th>IP Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // 11-10-2026 start by sailesh
                                        $trail_req_ids = [(int)$target_fetch_id, (int)$edit_id];
                                        $prev_rates_sql = mysqli_query($con, "SELECT id FROM fin_individual_operator_rate WHERE operatorid = '" . mysqli_real_escape_string($con, $record->operatorid) . "' AND organisation_id = '" . mysqli_real_escape_string($con, $record->organisation_id) . "' AND projectid = '" . mysqli_real_escape_string($con, $record->projectid) . "' AND subprojectid = '" . mysqli_real_escape_string($con, $record->subprojectid) . "' AND stateid = '" . mysqli_real_escape_string($con, $record->stateid) . "' AND distid = '" . mysqli_real_escape_string($con, $record->distid) . "' AND blockid = '" . mysqli_real_escape_string($con, $record->blockid) . "' AND gpid = '" . mysqli_real_escape_string($con, $record->gpid) . "' AND id <= '$target_fetch_id' ORDER BY id ASC");
                                        if ($prev_rates_sql && mysqli_num_rows($prev_rates_sql) > 0) {
                                            while ($pr_row = mysqli_fetch_object($prev_rates_sql)) {
                                                $trail_req_ids[] = (int)$pr_row->id;
                                            }
                                        }
                                        $trail_req_ids = array_values(array_unique(array_filter($trail_req_ids)));
                                        $trail_req_ids_str = implode(',', $trail_req_ids);

                                        $hsql = "SELECT h.*, e.fullname as approver_name, r.uniqueid AS req_uniqueid, r.optrrate AS req_rate, r.fromdate AS req_fromdate, r.todate AS req_todate 
                                                 FROM `fin_individual_operator_rate_approval_details` h 
                                                 LEFT JOIN `mstr_emp` e ON h.approvedby = e.id 
                                                 LEFT JOIN `fin_individual_operator_rate` r ON r.id = h.rate_req_id 
                                                 WHERE h.rate_req_id IN ($trail_req_ids_str) 
                                                 ORDER BY h.id ASC";
                                        $hres = mysqli_query($con, $hsql);
                                        if ($hres && mysqli_num_rows($hres) > 0) {
                                            $hi = 1;
                                            while ($hrow = mysqli_fetch_assoc($hres)) {
                                                $req_label = !empty($hrow['req_uniqueid']) ? $hrow['req_uniqueid'] : ('#' . $hrow['rate_req_id']);
                                                // 12-11-2026 start by sailesh
                                                $h_from = formatMonthYearDisplay($hrow['req_fromdate'] ?? '', 'N/A');
                                                // 12-11-2026 end by sailesh
                                                // 12-11-2026 start by sailesh
                                                $h_to = formatMonthYearDisplay($hrow['req_todate'] ?? '', 'N/A');
                                                // 12-11-2026 end by sailesh
                                                echo "<tr>";
                                                echo "<td>$hi</td>";
                                                echo "<td>" . htmlspecialchars($req_label) . "</td>";
                                                echo "<td>₹" . number_format((float)($hrow['req_rate'] ?? 0), 2) . "</td>";
                                                echo "<td>$h_from</td>";
                                                echo "<td>$h_to</td>";
                                                echo "<td><span class='badge badge-primary'>" . htmlspecialchars($hrow['remark'] ?? '') . "</span></td>";
                                                echo "<td>" . htmlspecialchars($hrow['aprvl_msg'] ?? '') . "</td>";
                                                echo "<td>" . (!empty($hrow['stage_no']) ? 'Stage ' . $hrow['stage_no'] : '-') . "</td>";
                                                echo "<td>" . htmlspecialchars($hrow['approver_name'] ? $hrow['approver_name'] : 'User #' . $hrow['approvedby']) . "</td>";
                                                echo "<td>" . date('d-m-Y H:i:s', strtotime($hrow['created_on'])) . "</td>";
                                                echo "<td>" . htmlspecialchars($hrow['ip_address'] ?? '') . "</td>";
                                                echo "</tr>";
                                                $hi++;
                                            }
                                        } else {
                                            echo "<tr><td colspan='11' class='text-center text-muted'>No previous history records found.</td></tr>";
                                        }
                                        // 11-10-2026 end by sailesh
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>
</div>
<?php require_once('../../new_footer.php'); ?>

<script>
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
        // 11-10-2026 end by sailesh

        // Form validation
        $("#updatebtn").click(function(e) {
            var optrate = $("#seloptrate").val().trim();
            // 11-10-2026 start by sailesh
            var fromDate = $("#fromDate").val();
            var toDate   = $("#toDate").val();
            // 11-10-2026 end by sailesh
            var message = $("#txtmsg").val().trim();

            if (optrate === '' || parseFloat(optrate) < 0 || isNaN(optrate)) {
                $('#seloptrate').css("border", "2px solid #ec1313").focus();
                $('#ratemsg').html("Enter a valid Operator Rate!").show().delay(4000).fadeOut();
                return false;
            }

            // 11-10-2026 start by sailesh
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
            // 11-10-2026 end by sailesh

            if (message === '') {
                $('#txtmsg').css("border", "2px solid #ec1313").focus();
                $('#msgbox').html("Please provide a reason or remark for this renewal!").show().delay(4000).fadeOut();
                return false;
            }

            return true;
        });
    });
</script>
