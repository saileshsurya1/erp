<?php
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    require_once('../../../../new_header.php');
    require_once('../../../../workflownotif.php');
    include_once('../../../../approvalmatrixfunction.php');
    include_once "../../../../erp_reports/all_activity/function.php";
?>

<?php
    $id = $_GET['id'];
    $is_update = isset($_GET['id']);
    $tab_type = $_GET['tab_type'];
    
    if($is_update) {
        $allqry = mysqli_query($con,"SELECT x.*, y.fullname, v.vendor_name, v.tin_no FROM invt_vndr_crdlmt x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN prj_vendor v ON x.vndr_id = v.id WHERE x.id = '$id'");
        $ftcallq = mysqli_fetch_object($allqry);

        $existing_materials = [];
        $mtrl_sel = mysqli_query($con, "SELECT a.*, b.material_name, b.hsn_code, b.uom 
                                        FROM invt_vndr_crdlmt_mtrl a 
                                        JOIN prj_material b ON a.mtrl_name = b.id 
                                        WHERE a.par_id = '$id'");
        while ($row = mysqli_fetch_object($mtrl_sel)) {
            $existing_materials[] = $row;
        }
    }
?>

<title>View Vendor Credit Limit Details: Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    VENDOR CREDIT LIMIT DETAILS
                    <span class="float-right list_icon mt-1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadfile(2);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a onclick="downloadfile(3)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="<?php echo (!empty($_SERVER['HTTP_REFERER'])) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : 'javascript:history.back();'; ?>" id="backButton">
                            <i class="fa-solid fa-square-left fa-xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h5 class="fw-bolder border-bottom">Basic:</h5>
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="org_nm">Request ID :</label>
                                        <?php echo $ftcallq->req_id; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="org_nm">Vendor Name :</label>
                                        <?php echo $ftcallq->vndr_name; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="crt_by">Created by : </label>
                                        <?php 
                                            $emp_host = $ftcallq->created_by;
                                            $emp_name = getAllemployeedetails($con, $emp_host); 
                                            echo $emp_name
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="crt_dt">Created On : </label>
                                        <?php $dt =  $ftcallq->created_on;
                                            $dts = date('d-m-Y H:i:s', strtotime($dt));
                                            echo $dts;
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                            <h5 class="fw-bolder border-bottom">Material Details:</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="bg-primary">
                                        <tr id="disp">
                                            <th>Material Name</th>
                                            <th>HSN Code</th>
                                            <th>UOM</th>
                                            <th>Minimum</th>
                                            <th>Maximum</th>
                                            <th>Stock Availability Planing</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($existing_materials)): ?>
                                            <?php foreach($existing_materials as $mtrl): ?>
                                                <tr>
                                                    <td><?php echo $mtrl->material_name; ?></td>
                                                    <td><?php echo $mtrl->hsn_code; ?></td>
                                                    <td><?php echo $mtrl->uom; ?></td>
                                                    <td><?php echo $mtrl->min; ?></td>
                                                    <td><?php echo $mtrl->max; ?></td>
                                                    <td><?php echo $mtrl->sap; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php if($tab_type == 'pending'){ ?>
                            <?php
                                $url = "master/inventory/credit_limit/vndr_credit_limit/my_pending.php";
                                $menuid = getMenuById($con, $url);
                                $total_aprv_stage = getTotalapprovalstage($con, $menuid);
                                $stage_no = $ftcallq->stage;
                                $created_by = $ftcallq->created_by;
                                $apval_status = $ftcallq->status;
                                $histrytable = 'invt_vndr_crdlmt_hist'; //history_table
                                $history_fornid = 'par_id';
                                $colfield1 = 'created_by'; //history_table_column
                                $histry_apvlid = 'created_by'; //history_table_column
                                $histry_act_status = 'status'; //history_table_column
                                $maintbl_id = $ftcallq->id;
                                $dept_id = getdeptid($con, $created_by);
                                $request_amount = "";
                                $stagenocol = "stage";
                                $tblid = 'id';
                                $org = $ftcallq->orgn_name;
                                $project_id = $ftcallq->prj_name;
                                $subproject_name = $ftcallq->sub_prj_name;
                                $group_id_nm = "group_id";
                                $where = "$history_fornid = '$maintbl_id' ORDER BY `id` DESC LIMIT 1";
                                $group_id = getDbResult($con, 'group_id', $histrytable, $where);
                                if ($apval_status == '4') {
                                    $query = "SELECT created_by FROM invt_vndr_crdlmt_hist WHERE par_id='$maintbl_id' ORDER BY id DESC LIMIT 1";
                                    $asql = mysqli_query($con, $query);
                                    $fetchs = mysqli_fetch_object($asql);
                                    $approver = array($fetchs->created_by);
                                    $val_Approver = $approver;
                                    //print_r($val_Approver);
                                    // exit;
                                }else {

                                    $approver_dtls = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproject_name, $dept_id, $request_amount, $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol, $org, 'group_id', $group_id );
                                    //getapprover($con, $menuid, $stage_no, $apval_status, $project_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol, $histry_apvlid, $org, 'group_id', $group_id);

                                    // $approver = getapprover($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol, $histry_apvlid, $org, 'group_id', $group_id);

                                    $approver = explode(',', $approver_dtls);
                                    //print_r($approver);
                                    // exit;
                                }
                                $cntapprvrs = count($approver);
                                // echo $cntapprvrs;
                                // exit;
                                if ($status == 1) {
                                    $appr_code = "post";
                                } else {
                                    $appr_code = "during";
                                }
                                $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                                $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                            ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="panel panel-default">
                                    <?php if (($apval_status == 0 || $apval_status == 2 || $apval_status == 4) && in_array($sessionid, $approver)) { ?>
                                        <div class="panel-heading clearfix p-1 bg-dark">
                                            <div class="pull-left">
                                                <div class="nav nav-pills">
                                                    <?php if ($cntapprvrs != 0 && $apval_status != 1 && $apval_status != 6 && $apval_status != 4) { ?>
                                                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab"
                                                            aria-expanded="false">Approve</a>
                                                        <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab"
                                                            aria-expanded="false">Recheck</a>
                                                        <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab"
                                                            aria-expanded="false">Hold</a>
                                                        <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab"
                                                            aria-expanded="false">Reject</a>
                                                    <?php } ?>
                                                    <?php
                                                        // echo $sessionid, $approver , $apval_status == 4 , $apval_status != 6 , $cntapprvrs != 0 ;
                                                        // print_r (in_array($sessionid, $approver));
                                                        if (in_array($sessionid, $approver) && $apval_status == 4 && $apval_status != 6 && $cntapprvrs != 0) { ?>
                                                            <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel-body p-1">
                                            <div class="tab-content p-0">
                                                <?php if ($apval_status != 4) { ?>
                                                    <div class="tab-pane fade active in" id="approvel-pills">
                                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitApproverForm">
                                                            <div class="row">
                                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                    <div class="form-group">
                                                                        <label for="approve_rf">
                                                                            <h5 class="fw-bolder m-0">Approver Reason</h5>
                                                                        </label>
                                                                        <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3"
                                                                             required=""
                                                                            placeholder="Mention briefly why you want to approve it"></textarea>
                                                                        <div class="error-message" id="approve_rf_error" style="color: red; display: none;">
                                                                            Please enter a message.</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                                    <input type="hidden" value="<?php echo $maintbl_id; ?>" name="parent_id" id="parent_id">
                                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                                    <input type="hidden" name="req_amt" value="<?php echo $request_amount; ?>">
                                                                    <input type="hidden" name="apval_status" value="<?php echo $apval_status; ?>" id="apval_status">
                                                                    <input type="hidden" name="created_by" value="<?php echo $created_by; ?>" id="created_by">
                                                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                                    <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                                                                    <input type="hidden" name="url" value="<?php echo $url; ?>">
                                                                    <button type="button" name="approve_Submit" id="approve_Submit" value="Submit"
                                                                    class="btn btn-success mr-2 mt-4">Submit</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="tab-pane fade" id="recheck-pills">
                                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRecheckForm">
                                                            <div class="row">
                                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                    <div class="form-group">
                                                                    <label for="recheck_rf">
                                                                        <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                                                    </label>
                                                                    <textarea class="form-control" name="recheck_rf" id="recheck_rf" rows="3"
                                                                         required=""
                                                                        placeholder="Mention briefly why you want to Recheck it"></textarea>
                                                                    <div class="error-message" id="recheck_rf_error" style="color: red; display: none;">
                                                                        Please enter a message.</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                                    <input type="hidden" value="<?php echo $maintbl_id; ?>" name="parent_id" id="parent_id">
                                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                                    <input type="hidden" name="req_amt" value="<?php echo $request_amount; ?>">
                                                                    <input type="hidden" name="apval_status" value="<?php echo $apval_status; ?>" id="apval_status">
                                                                    <input type="hidden" name="created_by" value="<?php echo $created_by; ?>" id="created_by">
                                                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                                    <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                                                                    <input type="hidden" name="url" value="<?php echo $url; ?>">
                                                                    <button type="button" name="recheck_Submit" id="recheck_Submit" value="Submit"
                                                                    class="btn btn-success mr-2 mt-4">Submit</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="tab-pane fade" id="hold-pills">
                                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                                        id="submitHoldForm">
                                                            <div class="row">
                                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                                    <div class="form-group">
                                                                        <label>Hold Days</label>
                                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                                        <div class="error-message" id="hold_days_error" style="color: red; display: none;">
                                                                            Please enter a valid number of
                                                                            days.</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                                    <div class="form-group">
                                                                        <label for="hold_rf">
                                                                            <h5 class="fw-bolder m-0">Hold Reason</h5>
                                                                        </label>
                                                                        <textarea class="form-control" name="hold_rf" id="hold_rf" rows="3" 
                                                                            required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                                                                        <div class="error-message" id="hold_rf_error" style="color: red; display: none;">
                                                                            Please enter a message.</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                                    <input type="hidden" value="<?php echo $maintbl_id; ?>" name="parent_id" id="parent_id">
                                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                                    <input type="hidden" name="req_amt" value="<?php echo $request_amount; ?>">
                                                                    <input type="hidden" name="apval_status" value="<?php echo $apval_status; ?>" id="apval_status">
                                                                    <input type="hidden" name="created_by" value="<?php echo $created_by; ?>" id="created_by">
                                                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                                    <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                                                                    <input type="hidden" name="url" value="<?php echo $url; ?>">
                                                                    <button type="button" name="hold_Submit" id="hold_Submit" value="Submit"
                                                                    class="btn btn-success mr-2 mt-4">Submit</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                <?php } else if ($apval_status == 4) {  ?>
                                                    <div class="tab-pane fade " id="release-pills">
                                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitReleaseForm">
                                                            <div class="row">
                                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                    <div class="form-group">
                                                                        <label for="release_rf">
                                                                        <h5 class="fw-bolder m-0">Release Reason</h5>
                                                                        </label>
                                                                        <textarea class="form-control" name="release_rf" id="release_rf" rows="3"
                                                                         required=""
                                                                        placeholder="Mention briefly why you want to Release it"></textarea>
                                                                        <div class="error-message" id="release_rf_error" style="color: red; display: none;">
                                                                        Please enter a message.</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                                    <input type="hidden" value="<?php echo $maintbl_id; ?>" name="parent_id" id="parent_id">
                                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                                    <input type="hidden" name="req_amt" value="<?php echo $request_amount; ?>">
                                                                    <input type="hidden" name="apval_status" value="<?php echo $apval_status; ?>" id="apval_status">
                                                                    <input type="hidden" name="created_by" value="<?php echo $created_by; ?>" id="created_by">
                                                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                                    <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                                                                    <input type="hidden" name="url" value="<?php echo $url; ?>">
                                                                    <button type="button" name="release_Submit" id="release_Submit" value="Submit"
                                                                        class="btn btn-success mr-2 mt-4">Submit</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                <?php } ?>
                                                <div class="tab-pane fade" id="reject-pills">
                                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submitRejectForm">
                                                        <div class="row">
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="cancel_rf">
                                                                    <h5 class="fw-bolder m-0">Reject Reason</h5>
                                                                    </label>
                                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" 
                                                                    required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                                    <div class="error-message" id="cancel_rf_error" style="color: red; display: none;">
                                                                    Please enter a message.</div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                                <input type="hidden" value="<?php echo $maintbl_id; ?>" name="parent_id" id="parent_id">
                                                                <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                                <input type="hidden" name="req_amt" value="<?php echo $request_amount; ?>">
                                                                <input type="hidden" name="apval_status" value="<?php echo $apval_status; ?>" id="apval_status">
                                                                <input type="hidden" name="created_by" value="<?php echo $created_by; ?>" id="created_by">
                                                                <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                                <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                                                                <input type="hidden" name="url" value="<?php echo $url; ?>">
                                                                <button type="button" name="reject_Submit" id="reject_Submit" value="Submit"
                                                                    class="btn btn-success mr-2 mt-4">Submit</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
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
                                                                        <th class="text-center">Sl.No</th>
                                                                        <th class="text-center">Status</th>
                                                                        <th class="text-center">Approval Action By</th>
                                                                        <th class="text-center">Date</th>
                                                                        <th class="text-center">Messgae</th>
                                                                        <th class="text-center">IP Address</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                        $sql3="SELECT invt_vndr_crdlmt_hist.* FROM invt_vndr_crdlmt_hist
                                                                        WHERE invt_vndr_crdlmt_hist.par_id = '$id' ORDER BY id DESC";

                                                                        $res3 = mysqli_query($con,$sql3);
                                                                        $i = 0;
                                                                        while($fetchtq = mysqli_fetch_object($res3)){ $i++;
                                                                            $crt_at = $fetchtq->created_on;
                                                                            $crt_ats = date("d-m-Y H:i:s", strtotime($crt_at));
                                                                            $approve_prsn = getAllemployeedetails($con,$fetchtq->created_by);
                                                                            $stat = $fetchtq->remark;
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $i ?></td>
                                                                        <td><?php echo $stat; ?></td>
                                                                        <td><?php echo $approve_prsn; ?></td>
                                                                        <td><?php echo $crt_ats; ?></td>
                                                                        <td><?php echo $fetchtq->dtl_msg; ?></td>
                                                                        <td><?php echo $fetchtq->ip_address; ?></td>
                                                                    </tr>
                                                                    <?php } ?>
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
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../../new_footer.php'); ?>

<script>
    $(document).ready(function () {
        $('#approve_Submit').on('click', function (event) {
        //event.preventdefault; 
        var msg = $('#approve_rf').val();
        var aprform = $('#submitApproverForm');
        var action_type = $('#action_type').val();
        // alert(action_type);
        if (msg == '') {
            $('#approve_rf').css("border", "2px solid #ec1313");
            $('#approve_rf').focus();
            $('#approve_rf_error').text("Please enter a message.").show();
            return false;
        }
        $.ajax({
            url: "vw_vndr_crdlmt_approve.php",
            data: aprform.serialize() + "&action=approve",
            type: 'POST',
            beforeSend: function () {
            $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function (data) {
            if (data == 1) {
                swal({
                title: 'Vendor Credit Limit Request Approved',
                text: 'Successfully Approved !',
                type: 'success',
                confirmButtonColor: '#DD6B55'
                }, function () {
                window.history.go(-1);
                });
            }
            // console.log(data);
            }
        });
        });

        $('#reject_Submit').on('click', function (event) {
        var msg = $('#cancel_rf').val();
        var rejform = $('#submitRejectForm');
        var action_type = $('#action_type').val();

        if (msg == '') {
            $('#cancel_rf').css("border", "2px solid #ec1313");
            $('#cancel_rf').focus();
            $('#cancel_rf_error').text("Please enter a message.").show();
            return false;
        }
        $.ajax({
            url: "vw_vndr_crdlmt_approve.php",
            data: rejform.serialize() + "&action=Reject",
            type: 'POST',
            success: function (data) {
            if (data == 1) {
                swal({
                title: ' Vendor Credit Limit Request Rejected',
                text: 'Successfully Rejected !',
                type: 'success',
                confirmButtonColor: '#DD6B55'
                }, function () {
                window.history.go(-1);
                });
            }
            }
        });
        });

        $('#recheck_Submit').on('click', function (event) {
        var msg = $('#recheck_rf').val();
        var recfrom = $('#submitRecheckForm');
        var action_type = $('#action_type').val();

        if (msg == '') {
            $('#recheck_rf').css("border", "2px solid #ec1313");
            $('#recheck_rf').focus();
            $('#recheck_rf_error').text("Please enter a message.").show();
            return false;
        }
        $.ajax({
            url: "vw_vndr_crdlmt_approve.php",
            data: recfrom.serialize() + "&action=Recheck",
            type: 'POST',
            success: function (data) {
            if (data == 1) {
                swal({
                title: 'Vendor Credit Limit Request Recheck',
                text: 'Successfully Rechecked!',
                type: 'success',
                confirmButtonColor: '#DD6B55'
                }, function () {
                window.history.go(-1);
                });
            }
            }
        });
        });

        $('#hold_Submit').on('click', function (event) {
        var msg = $('#hold_rf').val();
        var holform = $('#submitHoldForm');
        var holdDays = $('#hold_days').val();
        var action_type = $('#action_type').val();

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
            url: "vw_vndr_crdlmt_approve.php",
            data: holform.serialize() + "&action=Hold",
            type: 'POST',
            success: function (data) {
            if (data == 1) {
                swal({
                title: 'Vendor Credit Limit Request Hold',
                text: 'Successfully Hold!',
                type: 'success',
                confirmButtonColor: '#DD6B55'
                }, function () {
                window.history.go(-1);
                });
            }
            }
        });
        });

        $('#release_Submit,.release_Submit').on('click', function (event) {
        var msg = $('#release_rf').val();
        var relform = $('#submitReleaseForm');
        var action_type = $('#action_type').val();

        if (msg == '') {
            $('#release_rf').css("border", "2px solid #ec1313");
            $('#release_rf').focus();
            $('#release_rf_error').text("Please enter a message.").show();
            return false;
        }
        $.ajax({
            url: "vw_vndr_crdlmt_approve.php",
            data: relform.serialize() + "&action=Release",
            type: 'POST',
            success: function (data) {
            if (data == 1) {
                swal({
                title: 'Vendor Credit Limit Request Release',
                text: 'Successfully Released!',
                type: 'success',
                confirmButtonColor: '#DD6B55'
                }, function () {
                window.history.go(-1);
                });
            }
            }
        });
        });

        $('textarea').on('input', function () {
        $(this).css("border", "");
        $(this).next('.error-message').hide();
        });

        $('#hold_days').on('input', function () {
        $(this).css("border", "");
        $('#hold_days_error').hide();
        });
    });
</script>

<script>
    function downloadfile(type)
    {
        if(type === 3)
        {
            var id = "<?php echo $_GET['id']; ?>";
            window.location.href = "vw_vndr_crdlmt_excel.php?id=" + id;
        }else if(type === 2){
            var id = "<?php echo $_GET['id']; ?>";
            window.open(
                "vw_vndr_crdlmt_pdf.php?id=" + id,
                "_blank"
            );
        }
    }
</script>