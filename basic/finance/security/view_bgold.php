<?php
require_once('../../config.php');
require_once('../../auth.php');
include('../../approvalmatrixfunction.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
require_once ('../../new_header.php');
?>
<title>View BG Details</title>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
                <h4 class="">View Page</h4>
            </div>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                <div class="list_icon text-right mt-1">
                    <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <?php
        $id = $_GET['id'];
        $sql_fetch = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE id='$id'");
        $fetch = mysqli_fetch_object($sql_fetch);
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                    <div class="form-row mt-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="cmpny_nme">Organisation : </label>
                                <?php $slctor = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                $fetorg = mysqli_fetch_object($slctor);
                                echo $fetorg->organisation;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="preby">Prepared By:</label>
                                <?php
                                $emps = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                $fetche = mysqli_fetch_object($emps);
                                echo $fetche->fullname;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pdt">Prepared Date:</label>
                                <?php echo $fetch->created_on; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="docno">Doc No.:</label>
                                <?php echo $fetch->bgdoc_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="wndat">BG Date:</label>
                                    <?php echo $fetch->bgd_dt; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="expdt">Expiry Date:</label>
                                <?php echo $fetch->bgexpr_dt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="expdt">Sanction ID:</label>
                                <?php echo $fetch->sanction_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Bank Name:</label>
                                <?php echo $fetch->bg_bnknm; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Amount</label>
                                <?php echo $fetch->bg_amnt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="dept">Department:</label>
                                <?php echo $fetch->dept_bg; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="isud">Issued To:</label>
                                <?php echo $fetch->isuedto; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="stat">State:</label>
                                <?php
                                $fthqry = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `status`='1' AND `id`='$fetch->state_bg'");
                                $fetcbgs = mysqli_fetch_object($fthqry);
                                echo $fetcbgs->sname;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="prps">Purpose:</label>
                                <?php echo $fetch->purpose_bg; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="prps">In Favour Of:</label>
                                <?php echo $fetch->in_favour_of; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="prps">Claim Date:</label>
                                <?php echo $fetch->bgclaim_dt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="atch">Attachment:</label>
                                <div class="form-group mb-0" id="imgDiv">
                                    <?php
                                    $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                                    $src_file_name = $fetch->bg_attch;
                                    $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                    if (in_array($ext, $supported_image)) {
                                        echo '<div class="form-group mb-0" id="imgDiv"><img src="uploads/' . $fetch->bg_attch . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                    } else {
                                        echo '<a href="uploads/' . $fetch->bg_attch . '" target="_blank" style="color:blue">' . basename($fetch->bg_attch) . '</a>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="atch">Security Type:</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- table Design -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead class="bg-dark">
                            <tr>
                                <th style="width: 53px;">#</th>
                                <th>Security Type</th>
                                <th>Document No.</th>
                                <th>Amount</th>
                                <th>Amount Used</th>
                            </tr>
                        </thead>
                        <?php
                        $sl = 1;
                        $slctapnd = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$fetch->id'");
                        $count_bga = mysqli_num_rows($slctapnd);
                        if ($count_bga > 0) {
                            while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                if ($fetchbgap->secrytpe == "FD") {
                                    $fin_fddDetails = mysqli_query($con, "SELECT fd_no,fd_amt,remaingfd_amt FROM `fin_fddtls` WHERE `id` = '$fetchbgap->document_number'");
                                    $fetchfdDetails = mysqli_fetch_object($fin_fddDetails);
                                    $docnum = $fetchfdDetails->fd_no;
                                    $amount = $fetchfdDetails->fd_amt;
                                    $remaingamt = $fetchfdDetails->remaingfd_amt;
                                } else {
                                    $docnum = $fetchbgap->document_number;
                                    $amount = $fetchbgap->amount_used;
                                    $remaingamt = '0.00';
                                }
                        ?>
                                <tbody>
                                    <tr>
                                        <td><?php echo $sl; ?></td>
                                        <td><?php  echo $fetchbgap->secrytpe; ?></td>
                                        <td><?php echo $docnum; ?></td>
                                        <td><?php echo $amount; ?></td>
                                        <td><?php echo $fetchbgap->amount_used; ?></td>
                                    </tr>
                                </tbody>
                        <?php
                                $sl++;
                            }
                        }
                        ?>
                    </table>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="float: right;">
                    <div class="form-group">
                        <label for="tol">Total Amount</label>
                        <input type="text" name="tol" value="<?php echo $fetch->totl_amnt; ?>" class="form-control" readonly>
                    </div>
                </div>
            </div>

            <?php
            $menuurl = "finance/security/allbg.php";
            $menuid = getMenuById($con, $menuurl);
            $total_aprv_stage = getTotalapprovalstage($con, $menuid);
            $bgdocs = mysqli_query($con, "SELECT `stage_no`,`status`,`created_by` FROM fin_bgdtls WHERE  id = '$id' ");
            $bgdocsdata = mysqli_fetch_object($bgdocs);
            $stage_no =  $bgdocsdata->stage_no;
            $created_by = $fetch->created_by;
            $apval_status = $bgdocsdata->status;
            $gettable = 'fin_bg_enquiry_msgs';
            $colfield1 = 'fin_bg_id';
            $refdata1 = $fetch->id; //main table id
            $colfield2 = 'created_by';
            $colfield3 = 'bg_status';
            $dept_id = getdeptid($con, $created_by);
            $appfirstid =  checkbutton($con, $menuid, $stage_no, $apval_status, "", "", $dept_id, "", $gettable = '', $colfield1 = '', $refdata1 = '', $colfield2 = '', $colfield3 = '', $created_by);
            $approver = explode(',', $appfirstid);
            $cntapprvrs = count($approver);
            ?>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php if ($cntapprvrs != 0 && $apval_status != 1 && $apval_status != 6 && $apval_status != 4) { ?>
                                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                                        <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                        <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                    <?php } else if (in_array($sessionid, $approver) && $apval_status == 4 && $apval_status != 6 && $cntapprvrs != 0) { ?>
                                        <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                                    <?php } ?>
                                    <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php if ($apval_status != 4) { ?>
                                    <!-- Approve -->
                                    <div class="tab-pane fade active in" id="approvel-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitApproverForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="approve_rf">
                                                            <h5 class="fw-bolder m-0">Approver Reason</h5>
                                                        </label>
                                                        <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3" style="resize: none;" placeholder="Mention briefly why you want to approve it"></textarea>
                                                        <div class="error-message" id="approve_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id']; ?>" name="fin_bg_id" id="fin_bg_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="approve_Submit" id="approve_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Approve End -->
                                    <!-- Recheck -->
                                    <div class="tab-pane fade" id="recheck-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRecheckForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="recheck_rf">
                                                            <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                                        </label>
                                                        <textarea class="form-control" name="recheck_rf" id="recheck_rf" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Recheck it"></textarea>
                                                        <div class="error-message" id="recheck_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id']; ?>" name="fin_bg_id" id="fin_bg_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="recheck_Submit" id="recheck_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Recheck End -->
                                    <!-- Hold -->
                                    <div class="tab-pane fade" id="hold-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitHoldForm">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                        <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number of days.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label for="hold_rf">
                                                            <h5 class="fw-bolder m-0">Hold Reason</h5>
                                                        </label>
                                                        <textarea class="form-control" name="hold_rf" id="hold_rf" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Hold it"></textarea>
                                                        <div class="error-message" id="hold_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id']; ?>" name="fin_bg_id" id="fin_bg_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="hold_Submit" id="hold_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Hold End -->
                                <?php } else if ($apval_status == 4) { ?>
                                    <!-- Release Tab -->
                                    <div class="tab-pane fade active in" id="release-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitReleaseForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="release_rf">
                                                            <h5 class="fw-bolder m-0">Release Reason</h5>
                                                        </label>
                                                        <textarea class="form-control" name="release_rf" id="release_rf" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Release it"></textarea>
                                                        <div class="error-message" id="release_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id']; ?>" name="fin_bg_id" id="fin_bg_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="release_Submit" id="release_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Release Tab End -->
                                <?php } ?>
                                <div class="tab-pane fade" id="reject-pills">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRejectForm">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cancel_rf">
                                                        <h5 class="fw-bolder m-0">Reject Reason</h5>
                                                    </label>
                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                    <div class="error-message" id="cancel_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id']; ?>" name="fin_bg_id" id="fin_bg_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                <button type="button" name="reject_Submit" id="reject_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php
            $bghistry = mysqli_query($con, "SELECT * FROM `fin_bg_enquiry_msgs` WHERE `fin_bg_id` = $id  ORDER BY  `id`  ASC");
            if (mysqli_num_rows($bghistry) > 0) {
            ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">Approval Trail:</h5>
                        </div>
                        <div class="panel-body">
                            <div class="panel-group" id="accordion">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                                        </h4>
                                    </div>
                                    <div id="collapseOne" class="panel-collapse collapse in">
                                        <div class="panel-body">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered table-hover">
                                                        <thead>
                                                            <tr class="bg-success">
                                                                <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                                <th class="text-center">Status</th>
                                                                <th class="text-center">Message</th>
                                                                <th class="text-center">Approval Action By</th>
                                                                <th class="text-center">Created_At</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $i = 1;
                                                            while ($row = mysqli_fetch_object($bghistry)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                $employee = mysqli_fetch_object($employeeQuery);
                                                            ?>
                                                                <tr>
                                                                    <td class="text-center"><?php echo $i; ?></td>
                                                                    <td class="text-center"><?php echo $row->remarks; ?></td>
                                                                    <td class="text-center"><?php echo $row->message; ?></td>
                                                                    <td class="text-center"><?php echo $employee->fullname; ?></td>
                                                                    <td class="text-center"><?php echo $row->created_at; ?></td>
                                                                </tr>
                                                            <?php
                                                                $i++;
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
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        $('#approve_Submit').on('click', function(event) {
            var msg = $('#approve_rf').val();
            var aprform = $('#submitApproverForm');
            if (msg == '') {

                $('#approve_rf').css("border", "2px solid #ec1313");
                $('#approve_rf').focus();
                $('#approve_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'BG Approved',
                            text: 'Successfully Approved !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#reject_Submit').on('click', function(event) {
            var msg = $('#cancel_rf').val();
            var rejform = $('#submitRejectForm');

            if (msg == '') {
                $('#cancel_rf').css("border", "2px solid #ec1313");
                $('#cancel_rf').focus();
                $('#cancel_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: rejform.serialize() + "&action=reject",
                type: 'POST',
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'BG Rejected',
                            text: 'Successfully Rejected !',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#recheck_Submit').on('click', function(event) {
            var msg = $('#recheck_rf').val();
            var recfrom = $('#submitRecheckForm');

            if (msg == '') {
                $('#recheck_rf').css("border", "2px solid #ec1313");
                $('#recheck_rf').focus();
                $('#recheck_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: recfrom.serialize() + "&action=recheck",
                type: 'POST',
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'BG Recheck',
                            text: 'Successfully Rechecked!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#hold_Submit').on('click', function(event) {
            var msg = $('#hold_rf').val();
            var holform = $('#submitHoldForm');
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text("Please enter a valid number of days.").show();
                return false;
            }
            if (msg == '') {
                $('#hold_rf').css("border", "2px solid #ec1313");
                $('#hold_rf').focus();
                $('#hold_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: holform.serialize() + "&action=hold",
                type: 'POST',
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'BG Hold',
                            text: 'Successfully Hold!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#release_Submit,.release_Submit').on('click', function(event) {
            var msg = $('#release_rf').val();
            var relform = $('#submitReleaseForm');

            if (msg == '') {
                $('#release_rf').css("border", "2px solid #ec1313");
                $('#release_rf').focus();
                $('#release_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_approve.php",
                data: relform.serialize() + "&action=release",
                type: 'POST',
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'BG Release',
                            text: 'Successfully Release!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('textarea').on('input', function() {
            $(this).css("border", "");
            $(this).next('.error-message').hide();
        });

        $('#hold_days').on('input', function() {
            $(this).css("border", "");
            $('#hold_days_error').hide();
        });
    });
</script>
<!---Image rotate--->
<script type="text/javascript">
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(fetch) {
                console.log(fetch);
            },
            onRotate: function(fetch) {
                console.log(fetch);
            },
        });
    });
</script>