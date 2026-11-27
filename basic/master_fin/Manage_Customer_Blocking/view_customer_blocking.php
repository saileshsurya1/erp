<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('fetch_customers.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
$type      = base64_decode($_GET['type']);
$type_name = getBlockingType($type);

if (isset($_GET['id'])) {
    $id           = base64_decode($_GET['id']);
    $pageName     = base64_decode($_GET['pageName']);
    $getall_query = "SELECT x.blk_unblk_type, x.type, x.parent_id, x.id, x.req_no, x.created_by, x.stage_no, x.apv_status, g.subtypenm AS subtype_name, x.attmt, x.created_on, m.fullname AS created_by_name, f.companynm AS company_name, f.prmcontnm AS contact_person, f.workph AS contact_number, f.cusmail AS email, f.dsgntn AS designation, f.status AS customer_status, f.gsttreat AS gst_treatment, f.gstin AS gstin, f.pan AS pan, f.tan AS tan, f.bilattn AS attention, f.shpcntry AS country, f.biladd AS address, f.bilcity AS city, s.sname AS state, f.shpzip AS zip_code, f.bilphone AS billing_phone, c.accunt_type AS account_type, c.account_no AS account_no, c.banknm AS bank_name, c.branchnam AS branch_name, c.domtic_ifsc AS ifsc, c.swift_code AS swift FROM fin_customer_blocking x LEFT JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN fin_customers f ON f.id = x.parent_id LEFT JOIN creditor_bank_details c ON c.parent_id = f.id LEFT JOIN prj_state s ON s.id = f.bilstate WHERE x.id = '$id'";
    $get_data     = mysqli_query($con, $getall_query);
    $row          = mysqli_fetch_object($get_data);
    $pan_tnatype  = !empty($row->pan) ? 'PAN' : (!empty($row->tan) ? 'TAN' : '');
    $pan_tan      = !empty($row->pan) ? $row->pan : (!empty($row->tan) ? $row->tan : '');
    $company_name = !empty($row->company_name)
        ? $row->company_name . ($fetch->gstin || $pan_tan ? " (" : "")
        . (!empty($row->gstin) ? "GSTIN/UIN : {$row->gstin} , " : "")
        . (!empty($pan_tan) ? "{$pan_tnatype} : {$pan_tan}" : "") . ($fetch->gstin || $pan_tan ? ")" : "")
        : 'Not Available';
    $table        = 'fin_customer_blocking_history';
    $fieldname    = 'parent_id';
    $refid        = $id;
    $getfield     = "sts_remark";
    $statuscol    = 'status';
    /* function to get status */
    $status       = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
    $arrayPageName = [
        'My_Customer_Blocking'      => 'my_customer_blocking.php?type=' . $type,
        'All_Customer_Blocking'     => 'all_customer_blocking.php?type=' . $type,
        'Pending_Customer_Blocking' => 'pending_customer_blocking.php?type=' . $type
    ];
}
?>
<title>Customer <?= $type_name ?> View</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Customer <?= $type_name ?> View
                    <span class="float-right list_icon mb-2">
                        <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download PDF" target="_blank"><i class="fa-solid fa-file-pdf"
                                style="color: #c12f2f;"></i></a>
                        <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download Excel"><i
                                class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="<?= $arrayPageName[$pageName]; ?>" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                        </h5>
                    </div>
                    <div class="panel-body">
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Request No :</strong> <?= $row->req_no; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Type :</strong> <?= htmlspecialchars($row->subtype_name); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Company Name :</strong> <?= htmlspecialchars($company_name); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Contact Person :</strong> <?= htmlspecialchars($row->contact_person); ?></p>
                                </div>
                            </div>
                            <?php
                            $file = basename($row->attmt);
                            $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                            ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <strong>Attachment :</strong>

                                    <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) : ?>
                                        <a href="uploads/<?= $file; ?>" target="_blank">
                                            <img src="uploads/<?= $file; ?>" height="60" alt="<?= $file; ?>">
                                        </a>

                                    <?php elseif ($ext == 'pdf') : ?>
                                        <a href="uploads/<?= $file; ?>" target="_blank" class="d-block mt-2" title="pdf">
                                            <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                        </a>

                                    <?php else : ?>
                                        <a href="uploads/<?= $file; ?>" target="_blank" class="d-block mt-2" title="document">
                                            <i class="fas fa-file-alt fa-2x text-secondary"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="uploads/<?= $file; ?>" title="Download" download><i class="fa fa-download"></i></a>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Email :</strong> <?= !empty($row->email) ? htmlspecialchars($row->email) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Work Phone :</strong> <?= !empty($row->contact_number) ? htmlspecialchars($row->contact_number) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>GST Treatment:</strong> <?= !empty($row->gst_treatment) ? htmlspecialchars($row->gst_treatment) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>GSTIN / UIN :</strong> <?= !empty($row->gstin) ? htmlspecialchars($row->gstin) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong><?php echo $pan_tnatype; ?> : </strong><?php echo $pan_tan; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Request By :</strong> <?= getAllemployeedetails($con, $row->created_by); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <p><strong>Created On :</strong> <?= !empty($row->created_on) ? date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <p><strong>Status :</strong> <?= $status; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Address Details
                        </h5>
                    </div>
                    <div class="panel-body">
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Attention :</strong> <?= !empty($row->attention) ? htmlspecialchars($row->attention) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Country :</strong> <?= !empty($row->country) ? htmlspecialchars($row->country) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Address :</strong> <?= !empty($row->address) ? htmlspecialchars($row->address) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>City :</strong> <?= !empty($row->city) ? htmlspecialchars($row->city) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>State :</strong> <?= !empty($row->state) ? htmlspecialchars($row->state) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Zip Code :</strong> <?= !empty($row->zip_code) ? htmlspecialchars($row->zip_code) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Phone Number :</strong> <?= !empty($row->billing_phone) ? htmlspecialchars($row->billing_phone) : 'Not Available'; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Bank Details
                        </h5>
                    </div>
                    <div class="panel-body">
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Account Type :</strong> <?= !empty($row->account_type) ? htmlspecialchars($row->account_type) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Account No :</strong> <?= !empty($row->account_no) ? htmlspecialchars($row->account_no) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Bank Name :</strong> <?= !empty($row->bank_name) ? htmlspecialchars($row->bank_name) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Branch Name :</strong> <?= !empty($row->branch_name) ? htmlspecialchars($row->branch_name) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>IFSC Code :</strong> <?= !empty($row->ifsc) ? htmlspecialchars($row->ifsc) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>SWIFT Code :</strong> <?= !empty($row->swift) ? htmlspecialchars($row->swift) : 'Not Available'; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $menuurl            = "master_fin/Manage_Customer_Blocking/pending_customer_blocking.php?type=" . $type;
        $menuid             = getMenuById($con, $menuurl);
        $total_aprv_stage   = getTotalapprovalstage($con, $menuid);
        $main_table_query   = mysqli_query($con, "SELECT req_no,`stage_no`,`apv_status`,`created_by`,`prj_id`,`subprj_id`,`org_id` FROM fin_customer_blocking WHERE  id = '$id' ");
        $custblk_data       = mysqli_fetch_object($main_table_query);
        $stage_no           = $custblk_data->stage_no;
        $created_by         = $custblk_data->created_by;
        $apval_status       = $custblk_data->apv_status;
        $prj_id             = $custblk_data->prj_id;
        $subprj_id          = $custblk_data->subprj_id;
        $org_id             = $custblk_data->org_id;
        $gettable           = 'fin_customer_blocking_history'; //history_table
        $colfield1          = 'parent_id'; //history_table_column
        $colfield2          = 'approve_by'; //history_table_column
        $colfield3          = 'status'; //history_table_column
        $refdata1           = $id;
        $dept_id            = getdeptid($con, $created_by);
        $request_amount     = '';
        $stageColumnHistory = "stage";
        $tblid              = 'id';
        $appfirstid         = checkbutton($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id);
        $empdtls            = explode(',', $appfirstid);
        $actions            = [];
        // print_r($sessionid);
        // print_r($empdtls);
        if (in_array($sessionid, $empdtls)) {
            if ($apval_status == '4') {
                // Show only 'release' if on hold
                $actions['release'] = ['label' => 'Release', 'color' => 'warning'];
            } else {
                // Normal actions if not on hold
                $actions = [
                    'approve' => ['label' => 'Approver', 'color' => 'success'],
                    'recheck' => ['label' => 'Recheck', 'color' => 'info'],
                    'hold'    => ['label' => 'Hold',    'color' => 'warning'],
                    'reject'  => ['label' => 'Reject',  'color' => 'danger']
                ];
            }
        }
        if ($pageName == 'Pending_Customer_Blocking') :
            if ($apval_status != '3' && in_array($sessionid, $empdtls)) : ?>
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
                                                    <input type="hidden" name="parent_id" value="<?= $id; ?>">
                                                    <input type="hidden" name="type" value="<?= $row->type; ?>">
                                                    <input type="hidden" name="blk_unblk" value="<?= $row->blk_unblk_type; ?>">
                                                    <input type="hidden" name="customer_id" value="<?= $row->parent_id; ?>">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>">
                                                    <input type="hidden" name="stage" value="<?= $stage_no; ?>">
                                                    <input type="hidden" name="req_no" value="<?= $row->req_no; ?>">
                                                    <input type="hidden" name="created_by" value="<?= $row->created_by; ?>">
                                                    <input type="hidden" name="prj_id" value="<?= $prj_id; ?>">
                                                    <input type="hidden" name="subprj_id" value="<?= $subprj_id; ?>">
                                                    <input type="hidden" name="org_id" value="<?= $org_id; ?>">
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
        endif;
        $history = "SELECT sts_remark,msg,approve_date,approve_by,appv_ip FROM `fin_customer_blocking_history` WHERE `parent_id` = $id ORDER BY  `id` DESC";
        $history_data = mysqli_query($con, $history);
        if (mysqli_num_rows($history_data) > 0) : $i = 1; ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i
                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail:</h5>
                        </div>
                        <div class="panel-body" style="padding: 5px;">
                            <div class="table-responsive fixed-table-container ">
                                <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                                    <thead>
                                        <tr class="bg-success">
                                            <th>Sl.NO</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action By</th>
                                            <th class="text-center">Message</th>
                                            <th class="text-center">Trail Date and Time</th>
                                            <th class="text-center">IP Address</th>
                                        </tr>
                                    </thead>
                                    <?php while ($row1 = mysqli_fetch_object($history_data)) : ?>
                                        <tbody class="text-center">
                                            <td><?= $i++; ?></td>
                                            <td><?= $row1->sts_remark; ?></td>
                                            <td><?= getAllemployeedetails($con, $row1->approve_by); ?></td>
                                            <td><?= $row1->msg; ?></td>
                                            <td><?= date('d-m-Y H:i:s', strtotime($row1->approve_date)); ?></td>
                                            <td><?= $row1->appv_ip; ?></td>
                                        </tbody>
                                    <?php endwhile; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif;
        $ColorOptions = [
            '0' => [
                'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
                'stage' => 'color:#cf8e09'
            ],
            '6' => [
                'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
                'stage' => 'color:#ed063ed6'
            ],
            '3' => [
                'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
                'stage' => 'color:#a74402'
            ],
            '1' => [
                'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
                'stage' => 'color:#419f0f'
            ]
        ];

        // Default values
        $default = [
            'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
            'stage' => 'color:#696cff'
        ];
        $blk_unblk_history = "SELECT id,created_by,blk_unblk_type,created_on,req_no,apv_status from fin_customer_blocking where type = '$row->type' and parent_id = '$row->parent_id' AND id != '$id' ORDER BY `id` DESC";
        $blk_unblk_history_data = mysqli_query($con, $blk_unblk_history);
        if (mysqli_num_rows($blk_unblk_history_data) > 0) : $i = 1; ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i
                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Blocking / Unblocking Trail:</h5>
                        </div>
                        <div class="panel-body" style="padding: 5px;">
                            <div class="table-responsive fixed-table-container ">
                                <table class="table table-bordered table-fixed thead mb-0">
                                    <thead>
                                        <tr class="bg-success">
                                            <th>Sl.NO</th>
                                            <th class="text-center">Request No.</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Action By</th>
                                            <th class="text-center">Action Date</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <?php while ($row = mysqli_fetch_object($blk_unblk_history_data)) :
                                        $colors   = (is_array($ColorOptions) && isset($ColorOptions[$row->apv_status])) ? $ColorOptions[$row->apv_status] : $default;
                                        $st_style = $colors['style'];
                                        $stg_cl   = $colors['stage'];
                                    ?>

                                        <tbody class="text-center">
                                            <td><?= $i++; ?></td>
                                            <td><?= $row->req_no; ?></td>
                                            <td><?= getBlockingType($row->blk_unblk_type); ?></td>
                                            <td><?= strip_tags(getAllemployeedetails($con, $row->created_by)); ?></td>
                                            <td><?= date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)); ?></td>
                                            <td><span class="badgepending" style="<?= $st_style; ?>"><?= valueToStatus($row->apv_status) ?></span></td>
                                            <td><button type="button"
                                                    class="btn btn-success btn-xs mb-1"
                                                    onclick="historyDetails(this, <?php echo $row->id; ?>)">
                                                    <i class="fa-solid fa-eye"></i> Details
                                                </button></td>
                                        </tbody>
                                    <?php endwhile; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    var type_name = "<?= $type_name ?>";
    var type = "<?= $type ?>";

    function tab_submit(tab_name, button) {
        let tabLower = tab_name.toLowerCase();
        let msg = $('#' + tabLower + 'message').val().trim();
        let rejform = $('#submit' + tabLower);
        let holdDays = '';

        if (!msg || msg.trim() === '') {
            $('#' + tabLower + '_error_msg').html('Please Enter Message');
            $('#' + tabLower + '_error_div').show().delay(6000).fadeOut();
            $('#' + tabLower + 'message').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                $(this).css("border", "");
                next();
            });
            return false;
        }
        if (tabLower === 'hold') {
            holdDays = $('#holddays').val();

            if (!holdDays || isNaN(holdDays) || parseInt(holdDays) <= 0 || parseInt(holdDays) >= 365) {
                $('#error_days_msg').html('Please enter a valid number of hold days (1-365).');
                $("#error_days_div").show().delay(6000).fadeOut();
                $('#holddays').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
        }
        let tabNameColor = {
            "reject": ["Customer " + type_name + " Rejected", "#dc3545"],
            "recheck": ["Customer " + type_name + " Rechecked", "#6c757d"],
            "hold": ["Customer " + type_name + " Hold", "#ffc107"],
            "release": ["Customer " + type_name + " Released", "#28a745"],
            "approve": ["Customer " + type_name + " Approved", "#007bff"]
        };
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Customer_Blocking/submit_view_approval.php",
            type: 'POST',
            data: rejform.serialize() + "&action=" + tab_name + "&hold_days=" + holdDays,
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {

                let res = JSON.parse(data);

                if (res.status === 1) {
                    swal({
                        title: tabNameColor[tabLower][0],
                        text: "Successfully!",
                        type: "success",
                        confirmButtonColor: tabNameColor[tabLower][1]
                    }, function() {
                        window.location.href = "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Customer_Blocking/pending_customer_blocking.php?type=" + type;
                    });
                } else {
                    swal({
                        title: "Error",
                        text: res.message,
                        type: "error",
                        confirmButtonColor: "#dc3545"
                    });
                }
            },
            error: function() {
                swal({
                    title: "Error",
                    text: "Server connection failed!",
                    type: "error",
                    confirmButtonColor: "#dc3545"
                });
            }
        });
    }

    function historyDetails(btn, id) {

        let currentRow = $(btn).closest('tr');

        // Toggle close if already open
        if (currentRow.next().hasClass('history-row')) {
            currentRow.next().remove();
            return;
        }

        // Remove other opened rows
        $('.history-row').remove();

        // Loader row
        let loader = `
        <tr class="history-row">
            <td colspan="7" style="text-align:center; padding:15px;">
                <i class="fa fa-spinner fa-spin" style="font-size:25px;"></i>
            </td>
        </tr>
    `;

        currentRow.after(loader);

        $.ajax({
            url: 'fetch_customers.php',
            type: 'POST',
            data: {
                action: "view_history",
                id: id
            },
            success: function(response) {
                currentRow.next('.history-row').html(`
                <td colspan="7">${response}</td>
            `);
            },
            error: function() {
                currentRow.next('.history-row').html(`
                <td colspan="7" style="color:red; text-align:center;">
                    Failed to load history
                </td>
            `);
            }
        });
    }
    var query = "<?= $getall_query; ?>";
    var history_query = "<?= $history; ?>";
    var history_link = "<?= $blk_unblk_history; ?>" ?? "";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Customer_Blocking/view_excel.php",
            method: "POST",
            data: {
                query: query,
                history_query: history_query,
                history_link: history_link
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'Customer_' + type_name + '.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        var url = "view_pdf.php?query=" + encodeURIComponent(query) + "&history=" + encodeURIComponent(history_query) + "&history_link=" + encodeURIComponent(history_link) + "&type_name=" + encodeURIComponent(type_name);
        window.open(url, '_blank');
    }
</script>