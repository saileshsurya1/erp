<?php
require_once('../../auth.php');
require_once('../../config.php');
    
require_once('rate_helpers.php');
require_once '../../new_header.php';
include_once('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");

$sesuserid = $_SESSION['ERP_SESS_ID'];
$ip_addrs  = $_SERVER['REMOTE_ADDR'];

$succmsg = '';
$errmsg  = '';

    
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
    

# Code to Update Operator Rate
if (isset($_POST['updatebtn'])) {
    $new_rate    = mysqli_real_escape_string($con, trim($_POST['seloptrate']));
        
    $fromDateRaw = trim($_POST['fromDate'] ?? '');
    $toDateRaw   = trim($_POST['toDate'] ?? '');
    $fromYm      = parseMonthYearYm($fromDateRaw);
    $toYm        = parseMonthYearYm($toDateRaw);
    $fromDate    = mysqli_real_escape_string($con, convertPostToMonthYear($fromDateRaw));
    $toDate      = mysqli_real_escape_string($con, convertPostToMonthYear($toDateRaw));
        
    $update_msg  = mysqli_real_escape_string($con, trim($_POST['txtmsg']));

        
    if ($new_rate === '' || !is_numeric($new_rate) || (float)$new_rate < 0) {
            
        $errmsg = "Please enter a valid rate amount.";
            
    } elseif ($fromYm === '' || $toYm === '') {
        $errmsg = "Please select both From Date and To Date.";
    } elseif ($toYm < $fromYm) {
        $errmsg = "To Date cannot be before From Date.";
            
    } else {
        // Fetch current record to compare
        $curr_res = mysqli_query($con, "SELECT * FROM `fin_individual_operator_rate` WHERE id = '$edit_id'");
        if ($curr_res && mysqli_num_rows($curr_res) > 0) {
            $curr_row = mysqli_fetch_assoc($curr_res);
            $old_rate = $curr_row['optrrate'];
            $stage_no = !empty($curr_row['aprvl_stage_no']) ? $curr_row['aprvl_stage_no'] : 0;
            $aprv_sts = 0;

                
            $update_sql = "UPDATE `fin_individual_operator_rate` 
                           SET `optrrate` = '$new_rate', 
                               `fromdate` = '$fromDate',
                               `todate`   = '$toDate',
                               `message`  = '$update_msg' 
                           WHERE `id` = '$edit_id'";
                

            if (mysqli_query($con, $update_sql)) {
                $history_msg = "Rate updated from ₹$old_rate to ₹$new_rate. " . ($update_msg ? "Remarks: $update_msg" : "");
                
                $mainmsg_sql =  "UPDATE fin_individual_operator_rate SET aprvstatus ='0' AND aprvl_stage_no = '0'  WHERE id = '" . $edit_id . "'";
                $sql_querym5 = mysqli_query($con, $mainmsg_sql);
                
                $expnmsg_sql =  "UPDATE fin_individual_operator_rate_approval_details SET approvalstatus ='94'  WHERE rate_req_id = '" . $edit_id . "'";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                $insert_history = "INSERT INTO `fin_individual_operator_rate_approval_details`
                    (`rate_req_id`, `hold_days`, `hold_end_date`, `approvalstatus`, `stage_no`, `group_id`, `approvedby`, `remark`, `aprvl_msg`, `created_on`, `ip_address`)
                    VALUES
                    ('$edit_id', '0', '0000-00-00 00:00:00', '$aprv_sts', '$stage_no', '1', '$sesuserid', 'Operator Rate Updated', '$history_msg', NOW(), '$ip_addrs')";

                    if (mysqli_query($con, $insert_history)) {
                        $module = "Finance";
                        $sub_module = "Operator Payment";
                        $sub_sub_module = "Individual Operator Rate";
                        $sub_sub_sub_module = "My Request";
                        $sts_dtls = "Updated"; // put action status details 
                        $module_dtls = "individual_Operator_rate/view_individual_operator_rate.php?id=" . $edit_id;
                        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sesuserid, $sub_sub_module, $sub_sub_sub_module);
                    }

                $succmsg = "Operator rate updated successfully from ₹$old_rate to ₹$new_rate!";
            } else {
                $errmsg = "Failed to update record: " . mysqli_error($con);
            }
        } else {
            $errmsg = "Record not found.";
        }
    }
}



    
// Fetch record details AFTER header includes to avoid variable shadowing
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
               WHERE a.id = '$edit_id'
               LIMIT 1";

$record_res = mysqli_query($con, $record_sql);
if (!$record_res || mysqli_num_rows($record_res) == 0) {
    echo "<script>alert('Record not found.'); window.location.href='All_individual_Operator_rate.php';</script>";
    exit;
}
$record = mysqli_fetch_object($record_res);
$row = $record;
    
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

<title>Update Operator Rate #<?php echo $edit_id; ?>: Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                            <h4 class="alert-success fw-bolder p-3 text-center">Update Operator Rate
                                <span class="float-right list_icon">
                                    <!-- <a href="view_individual_operator_rate.php?id=<?php echo $edit_id; ?>" title="View Details"><i class="fa-lg fa-duotone fa-eye"></i></a>
                                    <a href="All_individual_Operator_rate.php" title="All Operator Rates"><i class="fa-lg fa-duotone fa-list"></i></a> -->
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
                                        <a href="view_individual_operator_rate.php?id=<?php echo $edit_id; ?>" class="btn btn-sm btn-info">View Updated Record</a>
                                        <a href="All_individual_Operator_rate.php" class="btn btn-sm btn-primary">Go to All Request List</a>
                                    </div>
                                </div>
                            </div>
                            <script>
                                setTimeout(function() {
                                    window.location.href = "My_individual_Operator_rate.php";
                                }, 1000); // Redirects after 3 seconds
                            </script>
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
                                            <div id="rateInfoMsg"><span class="text-info"><i class="fa fa-info-circle"></i> Edit the operator rate amount here.</span></div>
                                        </div>
                                    </div>
                                    <!-- end 21-09-2026 -->
                                    <!-- 12-11-2026 start by sailesh -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="fromDate">From Date</label><span class="span"> *</span>
                                            <input type="month" class="form-control" name="fromDate" id="fromDate" value="<?php echo htmlspecialchars(parseMonthYearYm($record->fromdate ?? '')); ?>" required />
                                            <strong style='color:red;font-size: 12px;' id='fromdatemsg'></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="toDate">To Date</label><span class="span"> *</span>
                                            <input type="month" class="form-control" name="toDate" id="toDate" value="<?php echo htmlspecialchars(parseMonthYearYm($record->todate ?? '')); ?>" min="<?php echo htmlspecialchars(parseMonthYearYm($record->fromdate ?? '')); ?>" required />
                                            <strong style='color:red;font-size: 12px;' id='todatemsg'></strong>
                                        </div>
                                    </div>
                                    <!-- 12-11-2026 end by sailesh -->

                                    <div class="col-lg-5 col-md-8 col-sm-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="txtmsg">Update Remarks / Reason</label><span class="span"> *</span>
                                            <textarea class="form-control" name="txtmsg" id="txtmsg" rows="2" placeholder="Provide a reason for updating the operator rate..." required><?php echo htmlspecialchars($record->message ?? ''); ?></textarea>
                                            <strong style='color:red;font-size: 12px;' id='msgbox'></strong>
                                        </div>
                                    </div>

                                </div>

                                <br />
                                <div class="row">
                                    <div class="col-lg-12 text-right mt-1">
                                        <a href="All_individual_Operator_rate.php" class="btn btn-default btn-sm">Cancel</a>
                                        <button type='submit' class='btn btn-success btn-sm validsubmit' name='updatebtn' id='updatebtn'>
                                            <i class="fa fa-check"></i> Update Record
                                        </button>
                                    </div>
                                </div>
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
                                        $hsql = "SELECT h.*, e.fullname as approver_name 
                                                 FROM `fin_individual_operator_rate_approval_details` h 
                                                 LEFT JOIN `mstr_emp` e ON h.approvedby = e.id 
                                                 WHERE h.rate_req_id = '$edit_id' 
                                                 ORDER BY h.id ASC";
                                        $hres = mysqli_query($con, $hsql);
                                        if ($hres && mysqli_num_rows($hres) > 0) {
                                            $hi = 1;
                                            while ($hrow = mysqli_fetch_assoc($hres)) {
                                                echo "<tr>";
                                                echo "<td>$hi</td>";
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
                                            echo "<tr><td colspan='7' class='text-center text-muted'>No previous history records found.</td></tr>";
                                        }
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
            

        // Form validation
        $("#updatebtn").click(function(e) {
            var optrate = $("#seloptrate").val().trim();
                
            var fromDate = $("#fromDate").val();
            var toDate = $("#toDate").val();
                
            var message = $("#txtmsg").val().trim();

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
                

            if (message === '') {
                $('#txtmsg').css("border", "2px solid #ec1313").focus();
                $('#msgbox').html("Please provide a reason or remark for this update!").show().delay(4000).fadeOut();
                return false;
            }

            return true;
        });
    });
</script>