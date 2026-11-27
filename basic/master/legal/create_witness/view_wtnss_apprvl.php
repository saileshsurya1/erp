<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

$id = $_GET['id'];
$sql_fetch = mysqli_query($con, "SELECT f.id AS witnss_id, f.cs_no, f.party_nm, f.`created_by`, f.`stage_no`, f.`status`, m.case_id, m.case_no, m.regd_date, ct.case_type, st.sname AS state_name, crt.court_name, p.party_name,p.rspnsble_prsn, p.phone_no, p.prty_email_id, p.prty_addrss, pt.party_type FROM leg_crt_witness AS f LEFT JOIN leg_create_case_dtl AS m ON f.cs_no = m.id LEFT JOIN leg_case_type AS ct ON m.case_typ_id = ct.id LEFT JOIN prj_state AS st ON m.state_id = st.id LEFT JOIN leg_create_court AS crt ON m.court_id = crt.id LEFT JOIN leg_create_party AS p ON f.party_nm = p.id LEFT JOIN leg_party_type AS pt ON p.prty_type = pt.id LEFT JOIN `mstr_emp` AS y ON f.`created_by` = y.`id` WHERE f.id = $id");
$fetch = mysqli_fetch_object($sql_fetch);
?>
<title>View Create Witness Approval Details: Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="panel tabbed-panel panel-success">
            <div class="clearfix panel-heading px-2">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <h4 class="fw-bolder m-0 pt-1 text-center">View Create Witness Approval Details</h4>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
                    <div class="list_icon text-right">
                        <a onclick="downloadexcel(<?php echo $id; ?>)" class="btn btn-social-icon" data-toggle="tooltip" title="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/basic/master/legal/create_witness/view_wtnss_pdf.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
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
                    <div class="form-row">
                        <div class="col-lg-12">
                            <h5 class="fw-bolder border-bottom">Case Details:</h5>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Case Id:</label>
                                    <?php echo $fetch->case_id; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Case No:</label>
                                    <?php echo $fetch->case_no; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Case Type:</label>
                                    <?php echo $fetch->case_type; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>State:</label>
                                    <?php echo $fetch->state_name; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Court:</label>
                                    <?php echo $fetch->court_name; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Registration Date:</label>
                                    <?php
                                    $datefomat = getdateformat($con); // Ex: 'd-m-Y'
                                    $regd_dts = date($datefomat, strtotime($fetch->regd_date));
                                    echo $regd_dts;
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-lg-12">
                            <h5 class="fw-bolder border-bottom">Party Details:</h5>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Name:</label>
                                    <?php echo $fetch->party_name; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Type:</label>
                                    <?php echo $fetch->party_type; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Responsible Person:</label>
                                    <?php echo $fetch->rspnsble_prsn; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Phone Number:</label>
                                    <?php echo $fetch->phone_no; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Email Id:</label>
                                    <?php echo $fetch->prty_email_id; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Address:</label>
                                    <?php echo $fetch->prty_addrss; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-lg-12">
                            <h5 class="fw-bolder border-bottom">Witness Details:</h5>
                            <div class="form-row">
                                <?php
                                $query = "SELECT f.wtnss_type AS wtnsstp, m.id AS witness_id, m.witness_type, f.wtnss_name, f.wtnss_ph_no, f.wtnss_email_id, f.wtnss_addrss, f.created_by, f.created_on, f.attachment, y.fullname FROM leg_crt_witness_dtls AS f INNER JOIN `mstr_emp` AS y ON f.`created_by` = y.`id` LEFT JOIN leg_witness_type AS m ON f.wtnss_type = m.id WHERE f.wtnss_dtls_id = $id";
                                $result = mysqli_query($con, $query);
                                if ($result && mysqli_num_rows($result) > 0) {
                                ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ml-2" id="hdslct">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">Sl.NO</th>
                                                        <th class="text-center">Witness Type</th>
                                                        <th class="text-center">Witness Name</th>
                                                        <th class="text-center">Phone Number</th>
                                                        <th class="text-center">Email Id</th>
                                                        <th class="text-center">Address</th>
                                                        <th class="text-center">Created By</th>
                                                        <th class="text-center">Created On</th>
                                                        <th class="text-center">Attachment</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="getdetails">
                                                    <?php
                                                    $i = 1;
                                                    while ($wtnss_dtls = mysqli_fetch_object($result)) {
                                                        $dt = $wtnss_dtls->created_on;
                                                        $datefomat = getdateformat($con);
                                                        $dts = date($datefomat, strtotime($dt));
                                                        $dtntm = explode(" ", $dt);

                                                        $supported_image = ['gif', 'jpg', 'jpeg', 'png'];
                                                        $src_file_name = $wtnss_dtls->attachment;
                                                        $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
                                                        $attachment = '';

                                                        if (!empty($src_file_name)) {
                                                            if (in_array($ext, $supported_image)) {
                                                                $attachment = '<img src="../../legal/wtnss_uploads/' . htmlspecialchars($src_file_name) . '" 
                                                            class="thumbnail" alt="Attachment Image" 
                                                            width="150" height="100" style="margin:0px">';
                                                            } else {
                                                                $attachment = '<a href="../../legal/wtnss_uploads/' . htmlspecialchars($src_file_name) . '" 
                                                            target="_blank" style="color:blue">' . htmlspecialchars(basename($src_file_name)) . '</a>';
                                                            }
                                                        } else {
                                                            $attachment = 'Not Available';
                                                        }
                                                    ?>
                                                        <tr>
                                                            <td class="text-center"><?php echo $i; ?></td>
                                                            <td class="text-center align-middle">
                                                                <?php echo (!empty($wtnss_dtls->witness_type) ? htmlspecialchars($wtnss_dtls->witness_type) : 'Not Available'); ?>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <?php echo (!empty($wtnss_dtls->wtnss_name) ? htmlspecialchars($wtnss_dtls->wtnss_name) : 'Not Available'); ?>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <?php echo (!empty($wtnss_dtls->wtnss_ph_no) ? htmlspecialchars($wtnss_dtls->wtnss_ph_no) : 'Not Available'); ?>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <?php echo (!empty($wtnss_dtls->wtnss_email_id) ? htmlspecialchars($wtnss_dtls->wtnss_email_id) : 'Not Available'); ?>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <?php echo (!empty($wtnss_dtls->wtnss_addrss) ? htmlspecialchars($wtnss_dtls->wtnss_addrss) : 'Not Available'); ?>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <?php echo (!empty(getAllemployeedetails($con, $wtnss_dtls->created_by, true)) ? htmlspecialchars(getAllemployeedetails($con, $wtnss_dtls->created_by, true)) : 'Not Available'); ?>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <?php echo (!empty($dts . " " . $dtntm[1]) ? htmlspecialchars($dts . " " . $dtntm[1]) : 'Not Available'); ?>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <div style="display: flex; justify-content: center; align-items: center; height: 100%;" id="imgDiv">
                                                                    <?php echo $attachment; ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                        $i++;
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                <?php
                                } else {
                                    echo '<p class="text-center">No witness details found.</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                $created_by = $fetch->created_by;
                $url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $created_by); // to get dept id
                $stage_no = $fetch->stage_no;
                $status = $fetch->status;
                $gettable = 'leg_crt_wtnss_history_dtls'; //refference table
                $colfield1 = 'crt_wtnss_id'; //refference table  ref_id column name
                $colfield2 = 'created_by'; //reffernece tbale column name
                $colfield3 = 'check_status'; //reffernce table status column name
                $refdata1 = $fetch->witnss_id; //main table id
                $project_id = '';
                $subproj_id = '';
                $request_amount = '';
                $stageColumnHistory = "stage_no";

                $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory);

                $approvers_array = explode(",", $approver);
               // print_r($approvers_array);
                $cntapprvrs = count($approvers_array);
                $sessionid = $_SESSION['ERP_SESS_ID'];

                $hldqry = mysqli_query($con, "SELECT `created_by` FROM `leg_crt_wtnss_history_dtls` WHERE id = $id");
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
                                                    <input type="hidden" name="crt_wtnss_id" value="<?php echo $id; ?>" id="crt_wtnss_id">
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
                                                    <input type="hidden" name="crt_wtnss_id" value="<?php echo $id; ?>" id="crt_wtnss_id">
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
                                                    <input type="hidden" name="crt_wtnss_id" value="<?php echo $id; ?>" id="crt_wtnss_id">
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
                                                    <input type="hidden" name="crt_wtnss_id" value="<?php echo $id; ?>" id="crt_wtnss_id">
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
                                                <input type="hidden" name="crt_wtnss_id" value="<?php echo $id; ?>" id="crt_wtnss_id">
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
                $prtyhistry = mysqli_query($con, "SELECT x.*, y.fullname FROM `leg_crt_wtnss_history_dtls` x, `mstr_emp` y  WHERE x.`crt_wtnss_id` = " . $id . " AND x.`created_by`= y.`id`  ORDER BY x.`id` DESC");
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
                url: "ajax_wtnss_status_updt.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Witness approved',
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
                    url: "ajax_wtnss_status_updt.php",
                    data: aprform.serialize() + "&action=hold",
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Witness Holded',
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
                url: "ajax_wtnss_status_updt.php",
                data: aprform.serialize() + "&action=recheck",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Witness Rechecked',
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
                    url: "ajax_wtnss_status_updt.php",
                    data: aprform.serialize() + "&action=reject",
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Witness rejected',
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
                    url: "ajax_wtnss_status_updt.php",
                    data: aprform.serialize() + "&action=release",
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Witness Released',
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
<!---Image rotate--->
<script type="text/javascript">
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
    });
</script>
<script>
    function downloadexcel(id) {
        $.ajax({
            url: "view_wtnss_excel.php",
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
                link.download = 'view_witness_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>