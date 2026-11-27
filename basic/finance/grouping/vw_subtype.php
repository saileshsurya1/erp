<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php'); 
    require_once('../../authadmin.php');
    require_once ('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    $sessionid=$_SESSION['ERP_SESS_ID'];
?>
<title>Manage Type View : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Sub Type Details :</h4>                
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="list_icon text-right mt-1">
                    <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                </div>
            </div> -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Sub Type Details :
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4> 
            </div>
        </div>
        <?php 
            $id=$_GET['id'];
            $query = mysqli_query($con,"SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on, x.status, x.stage_no, m.fullname FROM `fin_grouping_subtype` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.id='$id'");
            $fetch = mysqli_fetch_object($query); 
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom"><h4 class="m-1"><span style="color: #191970">Sub Type Basic Info:-</span></h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Sub Typ Name : </label>
                            <?php echo $fetch->subtypenm; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Groupping Name : </label>
                            <?php
                                $undgr = $fetch->undergrp;
                                $typnmid = $fetch->grptypnm;
                                if ($undgr == "Head") {
                                    $hdqr = mysqli_query($con, "SELECT `id`, `headnm`, `created_by`, `created_on`, `status`, `stage_no` FROM `fin_grouping_head` WHERE `id`='$typnmid'");
                                    if ($hdqr && mysqli_num_rows($hdqr) > 0) {
                                        $fchhd = mysqli_fetch_object($hdqr);
                                        echo $fchhd->headnm . " ($undgr)";
                                    }
                                } elseif ($undgr == "Group") {
                                    $grpqr = mysqli_query($con, "SELECT x.id,x.groupnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid, y.headnm FROM `fin_grouping_group` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`id`='$typnmid'");
                                    if ($grpqr && mysqli_num_rows($grpqr) > 0) {
                                        $fchgrp = mysqli_fetch_object($grpqr);
                                        echo $fchgrp->groupnm . " ($undgr)<br/>&#10149; " . $fchgrp->headnm . " (Head)";
                                    }
                                } elseif ($undgr == "Sub Group") {
                                    $sbgrqr = mysqli_query($con, "SELECT x.id,x.subgrpnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid, g.groupnm, y.headnm FROM `fin_grouping_subgroup` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` WHERE x.`id`='$typnmid'");
                                    if ($sbgrqr && mysqli_num_rows($sbgrqr) > 0) {
                                        $fchsbgrp = mysqli_fetch_object($sbgrqr);
                                        echo $fchsbgrp->subgrpnm . " ($undgr)<br/>&#10149; " . $fchsbgrp->groupnm . " (Group)<br/>&nbsp; &#10149; " . $fchsbgrp->headnm . " (Head)";
                                    }
                                } elseif ($undgr == "Type") {
                                    $typqr = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE x.`id`='$typnmid'");
                                    if ($typqr && mysqli_num_rows($typqr) > 0) {
                                        $fchtyp = mysqli_fetch_object($typqr);
                                        echo $fchtyp->typenm . " ($undgr)<br/>&#10149; " . $fchtyp->subgrpnm . " (Sub Group)<br/>&nbsp; &#10149; " . $fchtyp->groupnm . " (Group)<br/>&nbsp;&nbsp;&nbsp; &#10149; " . $fchtyp->headnm . " (Head)";
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Indivisual/Link With Master Table : </label>
                            <?php
                                $tblnm = $fetch->lnkwith;
                                $mstr_tbl_id = $fetch->mstr_tbl_id;
                                if ($tblnm != '') {
                                    if ($tblnm != 'Indivisual') {
                                        $prpsqr = mysqli_query($con, "SELECT  `id`, `master_tbl_name`, `column_name`, `module_name`, `purpose_for`, `subtype_id` FROM `all_master_tables` WHERE `id`='$mstr_tbl_id'");
                                        $fthprps = mysqli_fetch_object($prpsqr);
                                        echo $fthprps->purpose_for;
                                    }
                                    else {
                                        echo $tblnm;
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created By : </label>
                            <?php echo $fetch->fullname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created On : </label>
                            <?php  $date = new DateTime($fetch->created_on); echo $date->format('d-m-Y H:i:s'); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                $menuurl = "finance/grouping/mngsubtype.php";
                $menuid = getMenuById($con,$menuurl);
                $total_aprv_stage = getTotalapprovalstage($con,$menuid);  
                $headdocs = mysqli_query($con,"SELECT `stage_no`,`status`,`created_by` FROM fin_grouping_subtype WHERE  id = '$id' ");
                $headdocsdata = mysqli_fetch_object($headdocs);
                $stage_no =  $headdocsdata->stage_no;
                $created_by = $headdocsdata->created_by;
                $apval_status = $headdocsdata->status;
                $gettable = 'fin_grouping_subtype_hstry_dtls';
                $colfield1 = 'parent_id';
                $colfield2 = 'created_by';
                $colfield3 = 'approve_status'; 
                $dept_id = getdeptid($con,$created_by);
                $appfirstid =  checkbutton($con,$menuid,$stage_no,$apval_status,"","",$dept_id,"",$gettable,$colfield1 ,"" ,$colfield2 ,$colfield3,$created_by);
                $approver=explode(',', $appfirstid);
                $cntapprvrs = count($approver);
            ?>
            <!-- Approval Section -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4 )) {?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php if ($cntapprvrs != 0 && $apval_status != 1 && $apval_status != 6 && $apval_status != 4) {?>
                                    <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                                    <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                    <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                    <?php }else if (in_array($sessionid, $approver) && $apval_status == 4 && $apval_status != 6 && $cntapprvrs != 0) { ?>
                                        <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                                    <?php }?>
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
                                                        <label for="approve_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                                        <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to approve it"></textarea>
                                                        <div class="error-message" id="approve_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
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
                                                        <label for="recheck_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                                        <textarea class="form-control" name="recheck_rf" id="recheck_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                                                        <div class="error-message" id="recheck_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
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
                                                        <label for="hold_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                                        <textarea class="form-control" name="hold_rf" id="hold_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                                                        <div class="error-message" id="hold_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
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
                                <?php } else if ($apval_status == 4 ) { ?>
                                    <!-- Release -->
                                    <div class="tab-pane fade " id="release-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitReleaseForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                                        <textarea class="form-control" name="release_rf" id="release_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Release it"></textarea>
                                                        <div class="error-message" id="release_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="release_Submit" id="release_Submit" value="Submit" class="btn btn-success mr-2 mt-4 release_Submit">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Release End -->
                                <?php } ?>
                                <!-- Reject -->
                                <div class="tab-pane fade" id="reject-pills">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRejectForm">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                    <div class="error-message" id="cancel_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id'];?>" name="parent_id" id="parent_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                <button type="button" name="reject_Submit" id="reject_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <!-- Reject End -->
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php
                $headhistry = mysqli_query($con, "SELECT `id`, `parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address` FROM `fin_grouping_subtype_hstry_dtls` WHERE `parent_id` = $id ORDER BY  `id`  ASC");
                if (mysqli_num_rows($headhistry) > 0){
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
                                                                <th class="text-center">Stage Remark</th>
                                                                <th class="text-center">Approval Action By</th>
                                                                <th class="text-center">Created_At</th>
                                                                <th class="text-center">Message</th>
                                                                <th class="text-center">IP Address</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                                $i = 1; 
                                                                while ($row = mysqli_fetch_object($headhistry)) {
                                                                    $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                    $employee = mysqli_fetch_object($employeeQuery);
                                                            ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $row->remark; ?></td>
                                                                <td class="text-center"><?php echo $employee->fullname; ?></td>
                                                                <td class="text-center"><?php $date = new DateTime($row->created_at);echo $date->format('d-m-Y H:i:s');?></td>
                                                                <td class="text-center"><?php echo $row->message; ?></td>
                                                                <td class="text-center"><?php echo $row->ip_address; ?></td>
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
<?php require_once('../../new_footer.php');?>
<script>
    $(document).ready(function(){
        $('#approve_Submit').on('click', function(event){
            var msg = $('#approve_rf').val();
            var aprform = $('#submitApproverForm');
            if (msg == '') {
                $('#approve_rf').css("border", "2px solid #ec1313");
                $('#approve_rf').focus();
                $('#approve_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_subtype.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Sub Type Approved',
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

        $('#reject_Submit').on('click', function(event){
            var msg = $('#cancel_rf').val();
            var rejform = $('#submitRejectForm');

            if (msg == '') {
                $('#cancel_rf').css("border", "2px solid #ec1313");
                $('#cancel_rf').focus();
                $('#cancel_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_subtype.php",
                data: rejform.serialize() + "&action=reject",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Sub ype Rejected',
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

        $('#recheck_Submit').on('click', function(event){
            var msg = $('#recheck_rf').val();
            var recfrom =$('#submitRecheckForm');

            if(msg == ''){
                $('#recheck_rf').css("border", "2px solid #ec1313");
                $('#recheck_rf').focus();
                $('#recheck_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_subtype.php",
                data: recfrom.serialize() + "&action=recheck",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Sub Type Recheck',
                            text: 'Successfully Rechecked!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#hold_Submit').on('click', function(event){
            var msg = $('#hold_rf').val();
            var holform = $('#submitHoldForm');
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text("Please enter a valid number of days.").show();
                return false;
            }
            if(msg == ''){
                $('#hold_rf').css("border", "2px solid #ec1313");
                $('#hold_rf').focus();
                $('#hold_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_subtype.php",
                data: holform.serialize() + "&action=hold",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Sub Type Hold',
                            text: 'Successfully Hold!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
                            window.history.back();
                        });
                    }
                }
            });
        });

        $('#release_Submit,.release_Submit').on('click', function(event){
            var msg = $('#release_rf').val();
            var relform = $('#submitReleaseForm');

            if(msg == ''){
                $('#release_rf').css("border", "2px solid #ec1313");
                $('#release_rf').focus();
                $('#release_rf_error').text("Please enter a message.").show();
                return false;
            }
            $.ajax({
                url: "submit_subtype.php",
                data: relform.serialize() + "&action=release",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Sub Type Release',
                            text: 'Successfully Release!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function(){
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