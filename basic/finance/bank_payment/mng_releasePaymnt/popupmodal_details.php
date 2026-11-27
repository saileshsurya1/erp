<?php
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    if (session_id() == "") {
        session_start();
    }
    $action  = $_REQUEST['action'];
    if($action === "Confirmation_details") {
        $sessionid          = $_SESSION['ERP_SESS_ID'];
        $request_number     = $_POST['request_number'] ?? '';
        $request_for        = $_POST['request_for'] ?? '';
        $tran_dts           = $_POST['tran_dts'] ?? '';
        $requ_num           = $_POST['requ_num'] ?? '';
        $IBLRefNo           = $_POST['IBLRefNo'] ?? '';
        $main_id            = $_POST['main_id']  ?? '';
        $organ_name         = $_POST['organ_name'] ?? '';
        $bene_ficiary_name  = $_POST['bene_ficiary_name'] ?? '';
        $bene_ficiary_acc   = $_POST['bene_ficiary_account_number'] ?? '';
        $customer_refnum    = $_POST['customer_refnum'] ?? '';
        $debit_account      = $_POST['debit_account'] ?? '';
        $orgId              = $_POST['orgId'] ?? '';
        $apvl_stage_no      = $_POST['apvl_stage_no'] ?? '';
        $aproval_status     = $_POST['aproval_status'] ?? '';
        $request_by         = $_POST['request_by'] ?? '';
        $request_amount     = $_POST['request_amount'] ?? '';
        $group_id           = $_POST['group_id'] ?? '';
        $menuid             = $_POST['menuid'] ?? '';  //--menu id

        ?>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <tr>
                    <th class="text-left" style="width:45%;background:#f5f5f5;">Organisation</th>
                    <td class="text-left"><?= htmlspecialchars($organ_name) ?></td>
                </tr>
                <tr>
                    <th class="text-left" style="background:#f5f5f5;">Request Number</th>
                    <td class="text-left"><b><?= htmlspecialchars($request_number) ?></b></td>
                </tr>
                <tr>
                    <th class="text-left" style="background:#f5f5f5;">Request For</th>
                    <td class="text-left"><?= htmlspecialchars($request_for) ?></td>
                </tr>
                <tr>
                    <th class="text-left" style="background:#f5f5f5;">Beneficiary Name</th>
                    <td class="text-left"><?= htmlspecialchars($bene_ficiary_name) ?></td>
                </tr>
                <tr>
                    <th class="text-left" style="background:#f5f5f5;">Beneficiary Account</th>
                    <td class="text-left"><?= htmlspecialchars($bene_ficiary_acc) ?></td>
                </tr>
                <tr>
                    <th class="text-left" style="background:#f5f5f5;">Debit Account</th>
                    <td class="text-left"><?= htmlspecialchars($debit_account) ?></td>
                </tr>
                <tr>
                    <th class="text-left" style="background:#f5f5f5;">Customer Ref No</th>
                    <td class="text-left"><?= htmlspecialchars($customer_refnum) ?></td>
                </tr>
                <tr>
                    <th class="text-left" style="background:#f5f5f5;">Transaction Date</th>
                    <td class="text-left"><?= htmlspecialchars($tran_dts) ?></td>
                </tr>
                <tr>
                    <th class="text-left" style="background:#f5f5f5;">IBL Ref No</th>
                    <td class="text-left" style="color:blue;font-weight:800;"><?= htmlspecialchars($IBLRefNo) ?></td>
                </tr>
            </table>
        </div>
        <?php
        $prj_id        = '';
        $subprj_id     = '';
        $deptid        = getdeptid($con, $request_by);


        //- status with
        $main_id_name      = "id";
        $histrytable       = "fin_all_payment_finapprv"; //- history table 
        $history_fornid    = "payreq_id"; //-- history table foreign id 
        $histry_apvlid     = "apprv_by"; //= history table aproval_status by id
        $histry_act_status = 'act_status'; //= history table where aproval_status status store
        $histry_remrk      = "remarks"; //history table 
        $stageColumnHistory= "act_stageno"; //- history table stage no
        $group_id_name     = 'group_id';   //-- history table column

        //$where             = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
        //$group_id          = getDbResult($con, 'group_id', $histrytable, $where);
        
        $approver_dtls = checkbutton($con, $menuid, $apvl_stage_no, $aproval_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $request_by, $stageColumnHistory,$orgId, $group_id_name, $group_id);
        $empdtls            = explode(',', $approver_dtls);
        $actions            = [];
        if (in_array($sessionid, $empdtls)) {
            if ($aproval_status == '4') {
                $actions['release'] = ['label' => 'Release', 'color' => 'warning'];
            } else {
                $actions = [
                    'approve' => ['label' => 'Approver', 'color' => 'success'],
                    /* 'recheck' => ['label' => 'Recheck', 'color' => 'info'],
                    'hold'    => ['label' => 'Hold',    'color' => 'warning'],
                    'reject'  => ['label' => 'Reject',  'color' => 'danger'] */
                ];
            }
        }

        if ($aproval_status != '3' && in_array($sessionid, $empdtls)) : ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-info panel-tight">
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php foreach ($actions as $act => $info): ?>
                                        <a class="btn btn-<?= $info['color'] ?>" href="#<?= $act ?>-pills" data-toggle="tab" name="<?= $act ?>" id="<?= $id ?>"><?= ucfirst($act) ?></a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content">
                                <?php foreach ($actions as $action => $data): ?>
                                    <div class="tab-pane fade <?= $action == 'approve' || $action == 'release' ? 'active in' : '' ?>" id="<?= $action ?>-pills">
                                        <div class="row">
                                            <form id="submit<?= $action ?>" method="post" class="forms-sample" enctype="multipart/form-data">
                                                <!-- Hidden Fields -->
                                                <input type="hidden" name="menuid" value="<?= htmlspecialchars($menuid) ?>">
                                                <input type="hidden" name="parent_id" value="<?= htmlspecialchars($main_id) ?>">
                                                <input type="hidden" name="orgId" value="<?= htmlspecialchars($orgId) ?>">
                                                <input type="hidden" name="prj_id" value="<?= htmlspecialchars($prj_id) ?>">
                                                <input type="hidden" name="subprj_id" value="<?= htmlspecialchars($subprj_id) ?>">
                                                <input type="hidden" name="old_sessionid" value="<?= htmlspecialchars($sessionid) ?>">
                                                <input type="hidden" name="apvl_stage_no"  value="<?= htmlspecialchars($apvl_stage_no) ?>">
                                                <input type="hidden" name="aproval_status" value="<?= htmlspecialchars($aproval_status) ?>">
                                                <input type="hidden" name="request_by" value="<?= htmlspecialchars($request_by) ?>">
                                                <input type="hidden" name="request_amount"  value="<?= htmlspecialchars($request_amount) ?>">
                                                <input type="hidden" name="request_number"  value="<?= htmlspecialchars($request_number) ?>">
                                                <input type="hidden" name="request_for" value="<?= htmlspecialchars($request_for) ?>">
                                                <input type="hidden" name="IBLRefNo" value="<?= htmlspecialchars($IBLRefNo) ?>">
                                                <input type="hidden" name="group_id" value="<?= htmlspecialchars($group_id) ?>">
                                                <input type="hidden" name="customer_refnum" value="<?= htmlspecialchars($customer_refnum) ?>">
                                                <input type="hidden" name="debit_account" value="<?= htmlspecialchars($debit_account) ?>">
                                                <input type="hidden" name="tran_dts" value="<?= htmlspecialchars($tran_dts) ?>">

                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                        <div class="form-group">
                                                            <label>
                                                                <h5 class="fw-bolder m-0"><?= $data['label'] ?> Reason</h5>
                                                            </label>
                                                            <textarea class="form-control" id="<?= $action ?>message" name="message" rows="3" style="resize: none;" placeholder="Enter your message here..." required></textarea>
                                                            <div class="col-md-12" id="<?= $action ?>_error_div" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 12px;" id="<?= $action ?>_error_msg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <?php if ($action === 'hold'): ?>
                                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                            <div class="form-group">
                                                                <label>
                                                                    <h5 class="fw-bolder m-0">Hold Days</h5>
                                                                </label>
                                                                <input type="number" id="holddays" name="hold_days" class="form-control" min="1" max="365" placeholder="Enter hold duration in days" onkeyup="this.value=this.value.replace(/[^1-9]|(?!^)\./g,'')" required>
                                                                <div class="col-md-12" id="error_days_div" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="error_days_msg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 mt-3 p-0">
                                                        <input type="button"
                                                            class="btn btn-warning fw-bolder"
                                                            data-action="<?= $action ?>" onclick="tab_submit('<?= $action ?>',this)"
                                                            value="SUBMIT">
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; 
        ?>
        <!-- <div class="form-group mt-2">
            <label class="font-weight-bold">Remark <span class="text-danger">*</span></label>
            <textarea id="release_remark" class="form-control" rows="3" placeholder="Enter remark here..."></textarea>
            <small id="remark_error" class="text-danger" style="display:none;">Remark is required.</small>
        </div>
        <button type="button" class="btn btn-primary" onclick="submitRelease()">Submit</button> -->

        <!-- Hidden fields -->
        <input type="hidden" id="rel_request_number" value="<?= htmlspecialchars($request_number) ?>">
        <input type="hidden" id="rel_request_for" value="<?= htmlspecialchars($request_for) ?>">
        <input type="hidden" id="rel_requ_num" value="<?= htmlspecialchars($requ_num) ?>">
        <input type="hidden" id="rel_IBLRefNo" value="<?= htmlspecialchars($IBLRefNo) ?>">
        

        <?php
    }

?>