<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');

$id = mysqli_real_escape_string($con, $_GET['id']);
$sessionid = $_SESSION['ERP_SESS_ID'];

$result1 = mysqli_query($con, "SELECT x.*, y.`pname`, y.`ptype_org`, z.`spname`, a.`fullname`, o.`organisation`, c.`companynm`, rt.`prj_type` AS pt, st.`sname` FROM `rent_approval` x LEFT JOIN `prj_project` y ON x.`prj_id` = y.`id` LEFT JOIN `prj_subproject` z ON x.`sub_prj_id` = z.`id` LEFT JOIN `mstr_emp` a ON x.`req_no_rt_by` = a.`id` LEFT JOIN `prj_organisation` o ON y.`ptype_org` = o.`id` LEFT JOIN `prj_creditor` c ON x.`owner_id` = c.`id` LEFT JOIN `mstr_rate_rqst_type` rt ON x.`prj_type` = rt.`id` LEFT JOIN `main_state` st ON x.`state` = st.`id` WHERE x.`id` = '$id'");
$fetch = mysqli_fetch_object($result1);
?>
<title>View Rent Approval: Suryam Group</title>
<div id="wrapper">
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    View Rent Approval
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Basic Details
                    </h5>
                </div>
                <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="row" style="margin-left: 2px;">
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Request Date:</label>
                                    <?php
                                    $dts = $fetch->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    if (!empty($dts)) {
                                        $dtsl = date($datefomat, strtotime($dts));
                                        $dtntm = explode(" ", $dts);
                                        echo $dtsl . " " . (isset($dtntm[1]) ? $dtntm[1] : '');
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Request Number:</label>
                                    <?php echo $fetch->req_no_rt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Requested By:</label>
                                    <?php echo getAllemployeedetails($con, $fetch->req_no_rt_by, true); ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Project Type:</label>
                                    <?php echo $fetch->pt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Organization Name:</label>
                                    <?php echo $fetch->organisation; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Project Name:</label>
                                    <?php echo $fetch->pname; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Sub Project Name:</label>
                                    <?php echo $fetch->spname; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Rent Type:</label>
                                    <?php echo $fetch->rent_type; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Purpose:</label>
                                    <?php echo $fetch->purpose; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Owner Name:</label>
                                    <?php echo !empty($fetch->companynm) ? $fetch->companynm : $fetch->owner_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Owner Contact No.:</label>
                                    <?php echo $fetch->owner_cntct_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Owner Alternative Contact No.:</label>
                                    <?php echo $fetch->owner_alt_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Owner Email:</label>
                                    <?php echo $fetch->owner_email; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Owner Address:</label>
                                    <?php echo $fetch->owner_addrs; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Rent Rate (In Words):</label>
                                    <?php
                                    $amount = preg_replace("/[^0-9.]/", "", $fetch->rate);
                                    $amountinwords = convertToIndianCurrency((float)$amount);
                                    echo '₹' . $fetch->rate . ' (' . $amountinwords . ' Only /-)';
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Mode:</label>
                                    <?php echo $fetch->mode; ?>
                                </div>
                            </div>
                            <?php if ($fetch->rent_type == 'Machine') { ?>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Machine Type:</label>
                                        <?php echo $fetch->machine_type; ?>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>House Type:</label>
                                        <?php echo $fetch->house_type; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>House Position:</label>
                                        <?php echo $fetch->house_position; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Locality:</label>
                                        <?php echo $fetch->locality; ?>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Created On:</label>
                                    <?php
                                    $dt = $fetch->created_on;
                                    if (!empty($dt) && $dt !== '0000-00-00') {
                                        echo date($datefomat, strtotime($dt));
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <label>Property Address:</label>
                                    <?php echo htmlspecialchars($fetch->plot_no . ', ' . $fetch->location . ', ' . $fetch->land_mark . ', ' . $fetch->city . ', ' . $fetch->sname . ', ' . $fetch->address . ' - ' . $fetch->pin); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Terms & Conditions -->
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">Terms & Conditions:</h5>
                </div>
                <div class="panel-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 80px;">Sl. No</th>
                                <th>Terms & Conditions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_terms = mysqli_query($con, "SELECT * FROM `rent_approval_terms` WHERE `unique_id` = '" . mysqli_real_escape_string($con, $fetch->unique_id) . "'");
                            $t = 1;
                            while ($terms = mysqli_fetch_object($sql_terms)) { ?>
                                <tr>
                                    <td><?php echo $t; ?></td>
                                    <td><?php echo $terms->terms_condtn; ?></td>
                                </tr>
                            <?php $t++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php
        $created_by = $fetch->req_no_rt_by;
        $url = "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending";
        $menuid = getMenuById($con, $url);
        $deptid = getdeptid($con, $created_by); // to get dept id
        $stage_no = $fetch->stage_no;
        $status = $fetch->check_status;
        $gettable = 'rent_apprvl_stgs'; //reference table
        $colfield1 = 'rent_req_id'; //reference table ref_id column name
        $colfield2 = 'approved_by'; //reference table approver column name
        $colfield3 = 'check_status'; //reference table status column name
        $refdata1 = $fetch->id; //main table id
        $project_id = $fetch->prj_id;
        $subproj_id = $fetch->sub_prj_id;
        $request_amount = $fetch->rate;
        $stageColumnHistory = "stage_no";
        $orgn_id = $fetch->ptype_org;
        $approver_dtls = checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id);
        $approver = explode(",", $approver_dtls);
        $cntapprvrs = count($approver);

        if ($status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $approver_query = mysqli_query($con, "SELECT `approved_by` FROM `rent_apprvl_stgs` WHERE `rent_req_id` = '" . $id . "' AND `check_status` = '4' ORDER BY `created_on` DESC LIMIT 1");
        $hold_approver = mysqli_fetch_object($approver_query);
        $approved_by = $hold_approver ? $hold_approver->approved_by : '';

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" id="loading">
                <?php if (in_array($sessionid, $approver) && ($status == 0 || $status == 2 || $status == 4)) { ?>
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">

                            <div class="nav nav-pills">
                                <?php while ($lyt = mysqli_fetch_array($qry)) {
                                    if ($status != 4 && $lyt['name'] != "Release") {
                                ?>
                                        <a class="btn " href="#tab_<?php echo $lyt['name']; ?>" role="button" data-toggle="tab" aria-expanded="false" style="background-color: <?php echo $lyt['color']; ?>;color:white"><?php echo $lyt['name']; ?></a>
                                    <?php } else if ($lyt['name'] == "Release" && $status == 4 && $approved_by == $sessionid) { ?>
                                        <a class="btn " href="#tab_<?php echo $lyt['name']; ?>" role="button" data-toggle="tab" aria-expanded="false" style="background-color: <?php echo $lyt['color']; ?>;color:white"><?php echo $lyt['name']; ?></a>
                                <?php
                                    }
                                } ?>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-1">
                        <div class="tab-content p-0">
                            <?php
                            $act_rels = "";
                            $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                            while ($fetch1 = mysqli_fetch_array($qry2)) {
                            ?>
                                <div class="tab-pane fade <?php echo $act_rels; ?>" id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <?php if ($fetch1['name'] == "Hold") { ?>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                        <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number
                                                            of days.</div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                Reason</h5>
                                                        </label>

                                                        <textarea class="form-control" name="<?php echo $fetch1['name']; ?>" id="<?php echo $fetch1['name']; ?>" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                        <div class="error-message" id="<?php echo $fetch1['name']; ?>_error" style="color: red; display: none;">Please enter a message.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $id; ?>" name="mainId" id="mainId">
                                                <input type="hidden" name="menuid" value="<?php echo $menuid; ?>" id="menuid">
                                                <input type="hidden" name="aprvl_status" value="<?php echo $status; ?>" id="aprvl_status">
                                                <input type="hidden" name="created_id" value="<?php echo $created_by; ?>" id="created_id">
                                                <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">

                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                    $button_active = $fetch_button['name'];
                                                } ?>
                                                <input type="hidden" name="dynamic_button" value="<?php echo $button_active; ?>" id="dynamic_button">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit" id="<?php echo $fetch1['name']; ?>_Submit" value="Submit" class="btn mr-2 mt-4" onclick="tab_submit('<?php echo $fetch1['name']; ?>')" style="background-color: <?php echo $fetch1['color']; ?>;color:white">Submit
                                                </button>

                                            </div>
                                        </div>
                                    </form>
                                </div>
                            <?php }
                            ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <!-- approval trail -->
        <?php
        $prtyhistry = mysqli_query($con, "SELECT x.*, y.fullname FROM `rent_apprvl_stgs` x, `mstr_emp` y WHERE x.`rent_req_id` = '" . $id . "' AND x.`approved_by` = y.`id` ORDER BY x.`id` DESC");
        if (mysqli_num_rows($prtyhistry) > 0) {
        ?>
            <div class="row">
                <div class="panel tabbed-panel panel-success">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Approval Trail:</h4>
                        </div>
                    </div>
                    <div class="panel-body table-responsive" id="table-container" style="padding: 5px;">
                        <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                            <thead>
                                <tr class="bg-dark">
                                    <th class="text-center">Sl.NO</th>
                                    <th class="text-center">Stage Remark</th>
                                    <th class="text-center">Action By</th>
                                    <th class="text-center">Message</th>
                                    <th class="text-center">Date & Time</th>
                                    <th class="text-center">Ip Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                while ($row = mysqli_fetch_object($prtyhistry)) {
                                    $dt = $row->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    $dtntm = explode(" ", $dt);
                                    if ($row->check_status == '4') {
                                        $rowstatus = 'Hold';
                                    } else if ($row->check_status == '1') {
                                        $rowstatus = 'Approved';
                                    } else if ($row->check_status == '6') {
                                        $rowstatus = 'Reject';
                                    } else if ($row->check_status == '3') {
                                        $rowstatus = 'Recheck';
                                    } else {
                                        $rowstatus = 'Pending';
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i ?></td>
                                        <td class="text-center"><?php echo $row->remark; ?></td>
                                        <td class="text-center"><?php echo getAllemployeedetails($con, $row->approved_by, true); ?></td>
                                        <td class="text-center"><?php echo $row->message; ?></td>
                                        <td class="text-center"><?php echo $dts . " " . (isset($dtntm[1]) ? $dtntm[1] : ''); ?></td>
                                        <td class="text-center"><?php echo $row->ip_address; ?></td>
                                    </tr>
                                <?php $i++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');

        if (tab_name == "Hold") {
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text("Please enter a valid number of days.").show();
                return false;
            }
        }

        if (msg == '') {
            $('#' + tab_name).css("border", "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }

        $.ajax({
            url: "ajax_rent_approval_status_updt.php",
            data: rejform.serialize() + "&action=" + tab_name,
            type: 'POST',
            success: function(data) {
                console.log(data)
                if (data == 1) {
                    swal({
                        title: 'Rent Approval ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#31b0d5'
                    }, function() {
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                        } else {
                            echo 'window.location.href="approve_rent_apprvl.php?rent_type=pending"';
                        }
                        ?>
                    });
                } else {
                    setTimeout(function() {
                        swal({
                            icon: "error",
                            title: "Oops...",
                            text: "Something went wrong in " + tab_name + "Process",
                        }, function() {
                            location.reload();
                        });
                    }, 1000);

                }
            }
        });
    }
</script>