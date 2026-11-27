<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once ('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    $sessionid=$_SESSION['ERP_SESS_ID'];
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1">View Details Of Material :</h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="list_icon text-right mt-1">
                    <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <?php	
            $id=$_GET['id'];
            $query = mysqli_query($con,"SELECT * FROM prj_material WHERE id = $id");
            $fetch = mysqli_fetch_object($query);
        ?>	
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Material Basic Info:-</h5>
                <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="inpro">Material Name: </label>
                            <?php if($fetch->material_name!=''){  $material_name=$fetch->material_name; }else{  $material_name="Not Available"; } echo $material_name; ?> 
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="jureq">Unit Of Measurement : </label>
                            <?php echo $fetch->uom; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="inpro">HSN Code: </label>
                            <?php echo $fetch->hsn_code; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="inpro">Last Purchased Price : </label> 
                            <?php echo $fetch->lpp; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="inpro">Last Purchased Date : </label>
                            <?php 
                                $category = mysqli_query($con,"SELECT x.name FROM prj_category x,prj_subgroup y WHERE y.id = $fetch->id AND x.id = y.category_id");
                                $category_s = mysqli_fetch_object($category);
                            ?>  
                            <?php echo $fetch->lpd; ?> 
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="jureq">Under: </label>
                            <?php 
                                if(($fetch->subcategory_id) == 'Primary'){
                                    echo  'Primary';

                                }else{
                                    $category = mysqli_query($con,"SELECT x.name FROM prj_subcategory x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subcategory_id");
                                    $category_s = mysqli_fetch_object($category);
                                    echo $category_s->name;  
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="inpro">Category: </label>
                            <?php 
                                if(($fetch->category_id) != ''){
                                    if(($fetch->category_id) == 'Primary'){
                                        echo  'Primary';

                                    }else{
                                        $category = mysqli_query($con,"SELECT x.name FROM prj_category x,prj_material y WHERE y.id = $fetch->id AND x.id = y.category_id");
                                        $category_s = mysqli_fetch_object($category);
                                        echo $category_s->name;  
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="inpro">Sub Category: </label>
                            <?php 
                                if(($fetch->category_id) != ''){
                                    if(($fetch->category_id) == 'Primary'){
                                    echo  'Primary';

                                    }else{
                                    $category = mysqli_query($con,"SELECT x.name FROM prj_subcategory x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subcategory_id");
                                    $category_s = mysqli_fetch_object($category);
                                    echo $category_s->name;  
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="jureq">Group : </label>
                            <?php 
                                if(($fetch->group_id) != ''){
                                    if(($fetch->group_id) == 'Primary'){
                                        echo  'Primary';
                                    }else{
                                        $category = mysqli_query($con,"SELECT x.name FROM prj_group x,prj_material y WHERE y.id = $fetch->id AND x.id = y.group_id");
                                        $category_s = mysqli_fetch_object($category);
                                        echo $category_s->name;  
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="inpro">Sub Group: </label>
                            <?php 
                                if(($fetch->subgroup_id) != ''){
                                    if(($fetch->subgroup_id) == 'Primary'){
                                        echo  'Primary';
                                    }else{
                                        $subgroup = mysqli_query($con,"SELECT x.name FROM prj_subgroup x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subgroup_id");
                                        $subgroups = mysqli_fetch_object($subgroup);
                                        echo $subgroups->name;  
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="inpro">Code: </label>
                            <?php echo $fetch->code; ?> 
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="cmnt">Comment: </label>
                            <?php if($fetch->comment!=''){  $comment=$fetch->comment; }else{  $comment="Not Available"; } echo $comment; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created On : </label>
                            <?php echo $fetch->created_on; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created By :</label>
                            <?php echo ($fetch->created_by != '' && ($result = $con->query("SELECT fullname FROM mstr_emp WHERE id = '".$fetch->created_by."'")->fetch_assoc())) ? $result['fullname'] : "Not Available"; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                $menuurl = 'master/manage_material/mngmaterial.php';
                $menuid = getMenuById($con,$menuurl); 
                $total_aprv_stage = getTotalapprovalstage($con,$menuid);
                $suplrdocs = mysqli_query($con,"SELECT `stage_no`,`status`,`created_by` FROM prj_material WHERE  id = '$id' ");
                $suplrdocsdata = mysqli_fetch_object($suplrdocs);
                $stage_no =  $suplrdocsdata->stage_no;
                $created_by = $fetch->created_by;
                $apval_status = $suplrdocsdata->status; 
                $gettable = 'prj_material_message_history';
                $colfield1 = 'meterial_id';
                $colfield2 = 'message_by';
                $colfield3 = 'approve_status'; 
                $project = '';
                $subproject = '';
                $request_amount = '';
                $maintableid = $fetch->id;
                $dept_id = getdeptid($con,$created_by);
                $appfirstid =  checkbutton($con,$menuid,$stage_no,$apval_status,"","",$dept_id,"","","","","","",$created_by);
                $approver=explode(',', $appfirstid);
                $cntapprvrs = count($approver);
            ?>
            <!-- Approval Part -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4 )) { ?>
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
                                <?php if ($apval_status != 4) {?>
                                    <!-- Approve -->
                                    <div class="tab-pane fade active in" id="approvel-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitApproverForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="approve_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                                        <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to approve it"></textarea>
                                                        <div class="error-message" id="approve_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="meterial_id" id="meterial_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="message_by" value="<?= $message_by; ?>" id="message_by">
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
                                                        <textarea class="form-control" name="recheck_rf" id="recheck_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Recheck it"></textarea>
                                                        <div class="error-message" id="recheck_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="meterial_id" id="meterial_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="message_by" value="<?= $message_by; ?>" id="message_by">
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
                                                        <textarea class="form-control" name="hold_rf" id="hold_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Hold it"></textarea>
                                                        <div class="error-message" id="hold_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="meterial_id" id="meterial_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="message_by" value="<?= $message_by; ?>" id="message_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="hold_Submit" id="hold_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- Hold End -->
                                <?php } else if ($apval_status == 4 ) { ?>
                                    <!-- Release -->
                                    <div class="tab-pane fade active in" id="release-pills">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitReleaseForm">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                                        <textarea class="form-control" name="release_rf" id="release_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Release it"></textarea>
                                                        <div class="error-message" id="release_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id'];?>" name="meterial_id" id="meterial_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                    <input type="hidden" name="message_by" value="<?= $message_by; ?>" id="message_by">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                    <button type="button" name="release_Submit" id="release_Submit" value="Submit" class="btn btn-success mr-2 mt-4">Submit</button>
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
                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;"  placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                    <div class="error-message" id="cancel_rf_error" style="color: red; display: none;">Please enter a message.</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id'];?>" name="meterial_id" id="meterial_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="status" value="<?= $apval_status; ?>" id="apval_status">
                                                <input type="hidden" name="message_by" value="<?= $message_by; ?>" id="message_by">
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
            <!-- Approval Trail -->
            <?php
                $materialhistry = mysqli_query($con, "SELECT * FROM `prj_material_message_history` WHERE `meterial_id` = $id ORDER BY  `id`  ASC");
                if (mysqli_num_rows($materialhistry) > 0){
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
                                                            <th class="text-center">Approval Action By</th>
                                                            <th class="text-center">Created_At</th>
                                                            <th>Message</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            $i = 1;
                                                            while ($row = mysqli_fetch_object($materialhistry)) {
                                                                $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->message_by");
                                                                $employee = mysqli_fetch_object($employeeQuery);
                                                        ?>
                                                        <tr>
                                                            <td class="text-center"><?php echo $i; ?></td>
                                                            <td class="text-center"><?php echo $row->remark; ?></td>
                                                            <td class="text-center"><?php echo $employee->fullname; ?></td>
                                                            <td class="text-center"><?php echo $row->created_on; ?></td>
                                                            <td class="text-center"><?php echo $row->message; ?></td>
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
                url: "submit_approve.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Material Approved',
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
                url: "submit_approve.php",
                data: rejform.serialize() + "&action=reject",
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Material Rejected',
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
                url: "submit_approve.php",
                data: recfrom.serialize() + "&action=recheck",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Material Recheck',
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
                url: "submit_approve.php",
                data: holform.serialize() + "&action=hold",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Material Hold',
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
                url: "submit_approve.php",
                data: relform.serialize() + "&action=release",
                type: 'POST',
                success: function(data){
                    if(data == 1){
                        swal({
                            title: 'Material Release',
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