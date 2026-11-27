<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

$id = $_GET['id'];
$sql_fetch = mysqli_query($con, "SELECT x.*, pt.party_type AS party_type_name, emp.fullname AS created_by_name, sub.subtypenm AS creditor_type_name, supp.supplier_name, vend.vendor_name, trans.transport_person, cred.prmcontact FROM leg_create_party x LEFT JOIN leg_party_type pt ON pt.id = x.prty_type LEFT JOIN mstr_emp emp ON emp.id = x.created_by LEFT JOIN fin_grouping_subtype sub ON sub.id = x.creditor_type LEFT JOIN prj_supplier supp ON supp.id = x.creditor_name LEFT JOIN prj_vendor vend ON vend.id = x.creditor_name LEFT JOIN prj_transport trans ON trans.id = x.creditor_name LEFT JOIN prj_creditor cred ON cred.id = x.creditor_name WHERE x.id = $id");
$fetch = mysqli_fetch_object($sql_fetch);
?>
<title>View Create Party Approval Details: Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="panel tabbed-panel panel-success">
            <div class="clearfix panel-heading px-2">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <h4 class="fw-bolder m-0 pt-1 text-center">View Create Party Approval Details</h4>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
                    <div class="list_icon text-right">
                        <a onclick="downloadexcel(<?php echo $id; ?>)" class="btn btn-social-icon" data-toggle="tooltip" title="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/view_crt_prty_pdf.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
                            <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                        </a>
                        <a href="<?php echo isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '#'; ?>">
                            <i class="fa-solid fa-square-left fa-2xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Basic:</h5>
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Type: </label>
                                    <?php
                                    echo $fetch->party_type_name;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Name: </label>
                                    <?php
                                    echo $fetch->party_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Responsible Person: </label>
                                    <?php
                                    echo $fetch->rspnsble_prsn; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Govt. Id No.: </label>
                                    <?php
                                    echo $fetch->gvtId_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Phone Number: </label>
                                    <?php
                                    echo $fetch->phone_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Email Id:</label>
                                    <?php
                                    echo $fetch->prty_email_id;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Address:</label>
                                    <?php
                                    echo $fetch->prty_addrss;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Party Description:</label>
                                    <?php
                                    echo $fetch->prty_dscrption;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="preby">Created By:</label>
                                    <?php
                                    echo getAllemployeedetails($con, $fetch->created_by, true);
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Created On:</label>
                                    <?php
                                    $dt = $fetch->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    $dtntm = explode(" ", $dt);
                                    echo $dts . " " . $dtntm[1]; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Is he our exting party:</label>
                                    <?php
                                    echo $fetch->existing_prty;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Creditor Type:</label>
                                    <?php
                                    if ($fetch->existing_prty == 'yes') {
                                        echo $fetch->creditor_type_name;
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Creditor Name:</label>
                                    <?php
                                    $crdtr_type = $fetch->creditor_type_name;
                                    if ($crdtr_type == 'MATERIAL SUPPLIER') {
                                        echo $fetch->supplier_name ?: 'Not Available';
                                    } elseif ($crdtr_type == 'WORK VENDOR') {
                                        echo $fetch->vendor_name ?: 'Not Available';
                                    } elseif ($crdtr_type == 'TRANSPORTER') {
                                        echo $fetch->transport_person ?: 'Not Available';
                                    } else {
                                        echo $fetch->prmcontact ?: 'Not Available';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    $created_by = $fetch->created_by;
                    $url = "master/legal/create_party/approve_party_type.php?create_type=pending";
                    $menuid = getMenuById($con, $url);
                    $deptid = getdeptid($con, $created_by); // to get dept id
                    $stage_no = $fetch->stage_no;
                    $status = $fetch->status;
                    $gettable = 'leg_create_party_history_dtls'; //refference table
                    $colfield1 = 'crt_prty_id'; //refference table  ref_id column name
                    $colfield2 = 'created_by'; //reffernece tbale column name
                    $colfield3 = 'check_status'; //reffernce table status column name
                    $refdata1 = $fetch->id; //main table id
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = '';
                    $stageColumnHistory = "stage_no";

                    $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory);

                    $approvers_array = explode(",", $approver);
                    $cntapprvrs = count($approvers_array);
                    $sessionid = $_SESSION['ERP_SESS_ID'];

                    $hldqry = mysqli_query($con, "SELECT `created_by` FROM `leg_create_party_history_dtls` WHERE id = $id");
                    $hldsql = mysqli_fetch_object($hldqry);
                    ?>

                    <div class="col-lg-12">
                        <?php if (in_array($sessionid, $approvers_array) && ($status == 0 || $status == 2 || $status == 4)) { ?>
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="nav nav-pills">
                                    <?php
                                    if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
                                    ?>
                                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                                        <a class="btn btn-primary" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                        <a class="btn btn-warning" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                    <?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $status != 6 && $cntapprvrs != 0) { ?>
                                        <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                                    <?php } ?>
                                    <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                </div>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body p-1">
                                <div class="tab-content p-0">
                                    <?php if ($status != 4) {
                                    ?>
                                        <div class="tab-pane fade active in" id="approvel-pills">
                                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="approveformdata">
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Approve Message</h5>
                                                            </label>
                                                            <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                        </div>
                                                        <div class="col-md-12" id="errorappr_msg" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 10px;" id="appr_msgmsg"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                        <input type="hidden" name="crt_prty_id" value="<?php echo $id; ?>" id="crt_prty_id">
                                                        <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                        <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                        <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                        <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                        <button type="button" name="approve_Submit" id="approve_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="hold-pills">
                                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="holdformdata">
                                                <div class="row">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group">
                                                            <label>Hold Days</label>
                                                            <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                        </div>
                                                        <div class="col-md-3" id="errorhold_days" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 10px;" id="hold_daysmsg"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Hold Message</h5>
                                                            </label>
                                                            <textarea class="form-control" name="hold_msg" id="hold_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <input type="hidden" name="crt_prty_id" value="<?php echo $id; ?>" id="crt_prty_id">
                                                        <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                        <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                        <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                        <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                        <button type="button" name="hold_Submit" id="hold_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade " id="recheck-pills">
                                            <form name="form" method="post" enctype="multipart/form-data" id="recheckformdata">
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                                            </label>
                                                            <textarea class="form-control" name="rechk_msg" id="rechk_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                        </div>
                                                        <div class="col-md-12" id="errorrechk_msg" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 10px;" id="rechk_msgmsg"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                        <input type="hidden" name="crt_prty_id" value="<?php echo $id; ?>" id="crt_prty_id">
                                                        <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                        <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                        <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                        <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                        <button type="button" name="recheck_Submit" id="recheck_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    <?php } else if ($status == 4) { ?>
                                        <div class="tab-pane fade active in" id="release-pills">
                                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="releaseformdata">
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Release Message</h5>
                                                            </label>
                                                            <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                        </div>
                                                        <div class="col-md-12" id="errorrelease_msg" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 10px;" id="release_msgmsg"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                        <input type="hidden" name="crt_prty_id" value="<?php echo $id; ?>" id="crt_prty_id">
                                                        <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                        <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                        <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                        <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                        <button type="button" name="release_Submit" id="release_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4 approvalbtn">SUBMIT</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    <?php } ?>
                                    <div class="tab-pane fade " id="reject-pills">
                                        <form name="form" method="post" enctype="multipart/form-data" id="rejectformdata">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0">Reject Reason</h5>
                                                        </label>
                                                        <textarea class="form-control" name="rejct_msg" id="rejct_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                    </div>
                                                    <div class="col-md-12" id="errorrejct_msg" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 10px;" id="rejct_msgmsg"></strong>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" name="crt_prty_id" value="<?php echo $id; ?>" id="crt_prty_id">
                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                    <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                    <button type="button" name="reject_Submit" id="reject_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4 approvalbtn">SUBMIT</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <!-- /.panel-body -->
                    </div>
                    <!-- approval trail -->
                    <?php
                    $prtyhistry = mysqli_query($con, "SELECT x.`id`, x.`crt_prty_id`, x.`message`, x.`hold_days`, x.`hold_end_date`, x.`remarks`, x.`created_by`, x.`created_on`, x.`check_status`, x.`stage_no`, x.`ip_address`, x.`device_id`, y.fullname FROM `leg_create_party_history_dtls` x, `mstr_emp` y  WHERE x.`crt_prty_id` = " . $id . " AND x.`created_by`= y.`id`  ORDER BY x.`id` DESC");
                    if (mysqli_num_rows($prtyhistry) > 0) {
                    ?>
                        <div class="col-lg-12">
                            <div class="panel tabbed-panel panel-success">
                                <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <h4 class="fw-bolder text-center">Approval Trail:</h4>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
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
                                                if ($row->check_status == '2') {
                                                    $status = 'Pending';
                                                } else if ($row->check_status == '4') {
                                                    $status = 'Hold';
                                                } else if ($row->check_status == '1') {
                                                    $status = 'Approved';
                                                } else if ($row->check_status == '6') {
                                                    $status = 'Reject';
                                                } else if ($row->check_status == '3') {
                                                    $status = 'Recheck';
                                                }
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i ?></td>
                                                    <td class="text-center"><?php echo $row->remarks; ?></td>
                                                    <td class="text-center"><?php echo getAllemployeedetails($con, $row->created_by, true); ?></td>
                                                    <td class="text-center"><?php echo $row->message; ?></td>
                                                    <td class="text-center"><?php echo $dts . " " . $dtntm[1]; ?></td>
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
    </section>
</div>
<?php
require_once('../../../new_footer.php');
?>

<script>
    //view page check button
    $(document).ready(function() {
        $('#approve_Submit').on('click', function(event) {
            var msg = $('#appr_msg').val();
            var aprform = $('#approveformdata');

            if (msg == '') {
                $("#appr_msgmsg").html("! Enter Message!");
                $("#errorappr_msg").show().delay(6000).fadeOut();
                $('#appr_msg').css("border", "1px solid #ec1313");
                $('#appr_msg').focus();
                return false;
            }
            $.ajax({
                url: "ajax_party_status_updt.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Party approved',
                            text: 'Successfully Approved !',
                            type: 'success',
                            confirmButtonColor: '#27934b'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });
        $('#hold_Submit').on('click', function(event) {
            var msg = $('#hold_msg').val();
            var hold_days = $('#hold_days').val();
            var aprform = $('#holdformdata');

            if (hold_days == '') {
                $("#hold_daysmsg").html("! Enter Hold days!");
                $("#errorhold_days").show().delay(6000).fadeOut();
                $('#hold_days').css("border", "1px solid #ec1313");
                $('#hold_days').focus();
                return false;
            } else if (msg == '') {
                $("#hold_msgmsg").html("! Enter Message!");
                $("#errorhold_msg").show().delay(6000).fadeOut();
                $('#hold_msg').css("border", "1px solid #ec1313");
                $('#hold_msg').focus();
                return false;
            } else {
                $.ajax({
                    url: "ajax_party_status_updt.php",
                    data: aprform.serialize() + "&action=hold",
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Party Holded',
                                text: 'Successfully Holded !',
                                type: 'success',
                                confirmButtonColor: '#27934b'
                            }, function() {
                                window.history.back();
                            });
                        }
                    }
                });
            }
        });
        $('#recheck_Submit').on('click', function(event) {
            var msg = $('#rechk_msg').val();
            var aprform = $('#recheckformdata');
            if (msg == '') {
                $('#rechk_msg').css("border", "2px solid #ec1313");
                $('#rechk_msg').focus();
                return false;
            }
            $.ajax({
                url: "ajax_party_status_updt.php",
                data: aprform.serialize() + "&action=recheck",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Party Rechecked',
                            text: 'Successfully Rechecked !',
                            type: 'success',
                            confirmButtonColor: '#27934b'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });
        $('#reject_Submit').on('click', function(event) {
            var msg = $('#rejct_msg').val();
            var aprform = $('#rejectformdata');
            if (msg == '') {
                $("#rejct_msgmsg").html("! Enter Message!");
                $("#errorrejct_msg").show().delay(6000).fadeOut();
                $('#rejct_msg').css("border", "1px solid #ec1313");
                $('#rejct_msg').focus();
                return false;
            } else {
                $(".approvalbtn").attr('disabled', 'disabled');
                $.ajax({
                    url: "ajax_party_status_updt.php",
                    data: aprform.serialize() + "&action=reject",
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Party rejected',
                                text: 'Successfully rejected !',
                                type: 'success',
                                confirmButtonColor: '#27934b'
                            }, function() {
                                window.history.back();
                            });
                        }
                    }
                });
            }
        });
        $('#release_Submit').on('click', function(event) {
            var msg = $('#release_msg').val();
            var aprform = $('#releaseformdata');
            if (msg == '') {
                $("#release_msgmsg").html("! Enter Message!");
                $("#errorrelease_msg").show().delay(6000).fadeOut();
                $('#release_msg').css("border", "1px solid #ec1313");
                $('#release_msg').focus();
                return false;
            } else {
                $(".approvalbtn").attr('disabled', 'disabled');
                $.ajax({
                    url: "ajax_party_status_updt.php",
                    data: aprform.serialize() + "&action=release",
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Party Released',
                                text: 'Successfully Released !',
                                type: 'success',
                                confirmButtonColor: '#27934b'
                            }, function() {
                                window.history.back();
                            });
                        }
                    }
                });
            }
        });
    });
</script>
<script>
    function downloadexcel(id) {
        $.ajax({
            url: "view_crt_prty_excel.php",
            method: "POST",
            data: {
                id: id
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'view_crt_party_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>