<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
if (isset($_GET['id'])) {
    $id           = $_GET['id'];
    $getall_query = "SELECT x.*, CASE WHEN x.from_where = '0' THEN 'Ledger Linking' ELSE s.subtypenm END as from_where_nm FROM `fin_ledger_linking` x LEFT JOIN fin_grouping_subtype s ON s.id = x.from_where WHERE x.`id` = '$id'";
    $get_data     = mysqli_query($con, $getall_query);
    $row          = mysqli_fetch_object($get_data);
    $pan_tan      = ($row->pan_tan == '0') ? 'PAN' : 'TAN';
    $pan_tan_no   = $row->pan_tan_no;
    $table        = 'fin_ledger_linking_history';
    $fieldname    = 'parent_id';
    $refid        = $id;
    $getfield     = "sts_remark";
    $statuscol    = 'status';
    /* function to get status */
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $folder_qry  =  mysqli_query($con, "SELECT lnkwith FROM `fin_grouping_subtype` WHERE id = '$row->from_where'");
    $data_tblnm  = mysqli_fetch_object($folder_qry);

    if ($data_tblnm->lnkwith == 'fin_customers') {

        $panFolder_name = '../../master_fin/customer_attach/';
        $gstFolder_name = '../../master_fin/customer_attach/';
    } elseif (in_array($data_tblnm->lnkwith, ['prj_vendor', 'prj_supplier', 'prj_transport', 'prj_creditor'])) {

        $panFolder_name = '../../master/customer_attach/pan_attach/';
        $gstFolder_name = '../../master/customer_attach/gst_attach/';
    } else {

        $panFolder_name = 'uploads/';
        $gstFolder_name = 'uploads/';
    }
}
?>
<title>Ledger Linking Details : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Ledger Linking Details
                    <span class="float-right list_icon mb-2">
                        <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf"
                                style="color: #c12f2f;"></i></a>
                        <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download Excel"><i
                                class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="javascript:history.back()" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Request No :</strong> <?= $row->req_no; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Company Name :</strong> <?= htmlspecialchars($row->comp_name); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong><?= $pan_tan;  ?> :</strong> <?= htmlspecialchars($pan_tan_no); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <strong><?= $pan_tan; ?> Attachment :</strong>
                                    <?php
                                    $pantan_attmt_safe = htmlspecialchars(basename($row->pantan_attmt));
                                    $pantan_ext        = strtolower(pathinfo($pantan_attmt_safe, PATHINFO_EXTENSION));
                                    if (in_array($pantan_ext, ['jpg', 'png', 'jpeg'])): ?>
                                        <a href="<?php echo $panFolder_name . $pantan_attmt_safe; ?>" target="_blank">
                                            <img src="<?php echo $panFolder_name . $pantan_attmt_safe; ?>" height="60" alt="<?= $pantan_attmt_safe; ?>">
                                        </a>
                                    <?php elseif ($pantan_ext === 'pdf') : ?>
                                        <a href="<?php echo $panFolder_name . $pantan_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-pdf fa-2x" style="color: #c12f2f;"></i>
                                        </a>
                                    <?php elseif (in_array($pantan_ext, ['ppt', 'pptx'])) : ?>
                                        <a href="<?php echo $panFolder_name . $pantan_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-powerpoint fa-2x" style="color:#d24726;"></i>
                                        </a>
                                    <?php elseif (in_array($pantan_ext, ['zip', 'rar', '7z'])) : ?>
                                        <a href="<?php echo $panFolder_name . $pantan_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-zipper fa-2x"></i>
                                        </a>
                                    <?php elseif (in_array($pantan_ext, ['xls', 'xlsx', 'csv'])) : ?>
                                        <a href="<?php echo $panFolder_name . $pantan_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-excel fa-2x" style="color: #1D6F42;"></i>
                                        </a>
                                    <?php elseif (in_array($pantan_ext, ['doc', 'docx'])) : ?>
                                        <a href="<?php echo $panFolder_name . $pantan_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-word fa-2x" style="color: #2B579A;"></i>
                                        </a>
                                    <?php else : ?>
                                        <span>Not Available</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>GST Treatment:</strong> <?= htmlspecialchars($row->gst_treat); ?></p>
                                </div>
                            </div>
                            <?php if (!empty($row->gst_no)): ?>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-3">
                                        <p><strong>GST Number :</strong> <?= htmlspecialchars($row->gst_no); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <strong>GST Attachment :</strong>
                                    <?php
                                    $gst_attmt_safe = htmlspecialchars(basename($row->gst_attmt));
                                    $gst_ext = strtolower(pathinfo($gst_attmt_safe, PATHINFO_EXTENSION));
                                    if (in_array($gst_ext, ['jpg', 'png', 'jpeg', 'gif', 'webp'])): ?>
                                        <a href="<?php echo $gstFolder_name . $gst_attmt_safe; ?>" target="_blank">
                                            <img src="<?php echo $gstFolder_name . $gst_attmt_safe; ?>" height="35" alt="<?= $gst_attmt_safe; ?>">
                                        </a>
                                    <?php elseif ($gst_ext === 'pdf') : ?>
                                        <a href="<?php echo $gstFolder_name . $gst_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-pdf fa-2x" style="color: #c12f2f;"></i>
                                        </a>
                                    <?php elseif (in_array($gst_ext, ['ppt', 'pptx'])) : ?>
                                        <a href="<?php echo $gstFolder_name . $gst_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-powerpoint fa-2x" style="color:#d24726;"></i>
                                        </a>
                                    <?php elseif (in_array($gst_ext, ['zip', 'rar', '7z'])) : ?>
                                        <a href="<?php echo $gstFolder_name . $gst_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-zipper fa-2x"></i>
                                        </a>
                                    <?php elseif (in_array($gst_ext, ['xls', 'xlsx', 'csv'])) : ?>
                                        <a href="<?php echo $gstFolder_name . $gst_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-excel fa-2x" style="color: #1D6F42;"></i>
                                        </a>
                                    <?php elseif (in_array($gst_ext, ['doc', 'docx', 'rtf', 'txt'])) : ?>
                                        <a href="<?php echo $gstFolder_name . $gst_attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-word fa-2x" style="color: #2B579A;"></i>
                                        </a>
                                    <?php else : ?>
                                        <span>Not Available</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Principal Place of Business :</strong> <?= htmlspecialchars($row->biz_place); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Contact Person :</strong> <?= htmlspecialchars($row->cont_person); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Contact Number :</strong> <?= htmlspecialchars($row->conn_no); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Designation :</strong> <?= htmlspecialchars($row->desig); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Owner / Director / CEO :</strong> <?= htmlspecialchars($row->owner_type); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Contact Number :</strong> <?= htmlspecialchars($row->cont_no); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>From Where :</strong> <?= htmlspecialchars($row->from_where_nm); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Request By :</strong> <?= getAllemployeedetails($con, $row->created_by); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <p><strong>Created On :</strong> <?= date('d-m-Y H:i:s', strtotime($row->created_on)); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <p><strong>Status :</strong> <?= $status; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <strong>Attachment :</strong>
                                    <?php
                                    $attmt_safe = htmlspecialchars(basename($row->attmt));
                                    $attch_ext = strtolower(pathinfo($attmt_safe, PATHINFO_EXTENSION));
                                    if (in_array($attch_ext, ['jpg', 'png', 'jpeg', 'gif', 'webp'])): ?>
                                        <a href="uploads/<?= $attmt_safe; ?>" target="_blank">
                                            <img src="uploads/<?= $attmt_safe; ?>" height="35" alt="<?= $attmt_safe; ?>">
                                        </a>
                                    <?php elseif ($attch_ext === 'pdf') : ?>
                                        <a href="uploads/<?= $attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-pdf fa-2x" style="color: #c12f2f;"></i>
                                        </a>
                                    <?php elseif (in_array($attch_ext, ['ppt', 'pptx'])) : ?>

                                        <a href="uploads/<?= $attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-powerpoint fa-2x" style="color:#d24726;"></i>
                                        </a>
                                    <?php elseif (in_array($attch_ext, ['zip', 'rar', '7z'])) : ?>
                                        <a href="uploads/<?= $attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-zipper fa-2x"></i>
                                        </a>
                                    <?php elseif (in_array($attch_ext, ['xls', 'xlsx', 'csv'])) : ?>
                                        <a href="uploads/<?= $attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-excel fa-2x" style="color: #1D6F42;"></i>
                                        </a>
                                    <?php elseif (in_array($attch_ext, ['doc', 'docx', 'rtf', 'txt'])) : ?>
                                        <a href="uploads/<?= $attmt_safe; ?>" target="_blank">
                                            <i class="fa-solid fa-file-word fa-2x" style="color: #2B579A;"></i>
                                        </a>
                                    <?php else : ?>
                                        <span>Not Available</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details for PAN/TAN
                        </h5>
                    </div>
                    <div class="panel-body p-1">
                        <?php
                        $tables = [
                            'prj_supplier'  => ['company_name' => 'supplier_name', 'gst_no' => 'sup_tin_no', 'pan' => 'supplier_pan', 'tan' => 'supplier_tan', 'phone_num' => 'supplier_contact', 'apv_status' => 'sup_status'],
                            'prj_vendor'    => ['company_name' => 'vendor_name', 'gst_no' => 'tin_no', 'pan' => 'vendor_pan', 'tan' => 'vendor_tan', 'phone_num' => 'vendor_contact', 'apv_status' => 'vendor_status'],
                            'prj_transport' => ['company_name' => 'transport_name', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tsnprt_tan', 'phone_num' => 'transport_contact', 'apv_status' => 'tport_status'],
                            'prj_creditor'  => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cred_status'],
                            'fin_customers' => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cust_status'],
                        ];
                        $dataRows = [];
                        $i = 1;

                        foreach ($tables as $table => $value) {
                            $query = mysqli_query($con, "SELECT f.subtypenm as subtypenm , x.{$value['company_name']} AS company , x.{$value['gst_no']} AS gst_no , x.{$value['phone_num']} AS phone , s.sname as state FROM $table x INNER JOIN fin_grouping_subtype f on f.id = x.group_subtype LEFT JOIN prj_state AS s ON s.id = x.bilstate WHERE {$value['pan']} = '$pan_tan_no' OR {$value['tan']} = '$pan_tan_no' AND x.{$value['apv_status']} = '1'");

                            while ($res = mysqli_fetch_object($query)) {
                                $dataRows[] = [
                                    'slno'    => $i++,
                                    'type'    => $res->subtypenm,
                                    'panTan'  => $pan_tan_no,
                                    'company' => $res->company,
                                    'phone'   => $res->phone,
                                    'gst_no'  => $res->gst_no,
                                    'state'   => $res->state,
                                ];
                            }
                        }
                        if (!empty($dataRows)) :
                        ?>
                            <div class="table-responsive fixed-table-container">
                                <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0;">
                                    <thead class="bg-success">
                                        <th class="text-center">Sl.NO</th>
                                        <th class="text-center">Group Type</th>
                                        <th class="text-center">Company Name</th>
                                        <th class="text-center">GSTIN / UIN</th>
                                        <th class="text-center">PAN / TAN</th>
                                        <th class="text-center">State</th>
                                        <th class="text-center">Phone Number</th>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($dataRows as $item): ?>
                                            <tr class="text-center">
                                                <td><?= $item['slno']; ?></td>
                                                <td><?= !empty($item['type']) ? htmlspecialchars($item['type']) : "Not Available"; ?></td>
                                                <td><?= !empty($item['company']) ? htmlspecialchars($item['company']) : "Not Available"; ?></td>
                                                <td><?= !empty($item['gst_no']) ? htmlspecialchars($item['gst_no']) : "Not Available"; ?></td>
                                                <td><?= htmlspecialchars($item['panTan']); ?></td>
                                                <td><?= !empty($item['state']) ? htmlspecialchars($item['state']) : "Not Available"; ?></td>
                                                <td><?= !empty($item['phone']) ? htmlspecialchars($item['phone']) : "Not Available"; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-center text-muted mb-3">No matching <?= $pan_tan;  ?> records found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $menuurl          = "finance/Ledger_Linking/ledger_linking_approval.php";
        $menuid           = getMenuById($con, $menuurl);
        $total_aprv_stage = getTotalapprovalstage($con, $menuid);
        $main_table_query = mysqli_query($con, "SELECT req_no,`stage`,`status`,`created_by`,`org_id`,`prj_id`,`subprj_id` FROM fin_ledger_linking WHERE  id = '$id' ");
        $ldgrlnk_data     = mysqli_fetch_object($main_table_query);
        $stage_no         = $ldgrlnk_data->stage;
        $created_by       = $ldgrlnk_data->created_by;
        $apval_status     = $ldgrlnk_data->status;
        $org_id           = $ldgrlnk_data->org_id;
        $prj_id           = $ldgrlnk_data->prj_id;
        $subprj_id        = $ldgrlnk_data->subprj_id;
        $gettable         = 'fin_ledger_linking_history'; //history_table
        $colfield1        = 'parent_id'; //history_table_column
        $colfield2        = 'approve_by'; //history_table_column
        $colfield3        = 'status'; //history_table_column
        $refdata1         = $id;
        $dept_id          = getdeptid($con, $created_by);
        $request_amount   = '';
        $stageColumnHistory = "stage";
        $tblid            = 'id';
        $group_id_name    = 'group_id';
        $where            = "$colfield1 = '$id' ORDER BY `id` DESC LIMIT 1";
        $groupid          = getDbResult($con, $group_id_name, $gettable, $where);
        $appfirstid       = checkbutton($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id, $group_id_name, $groupid);
        $empdtls          = explode(',', $appfirstid);
        $actions          = [];
        if (in_array($sessionid, $empdtls)) {
            if ($apval_status == '4') {
                $actions['release'] = ['label' => 'Release', 'color' => 'warning'];
            } else {
                $actions = [
                    'approve' => ['label' => 'Approver', 'color' => 'success'],
                    'recheck' => ['label' => 'Recheck', 'color' => 'info'],
                    'hold'    => ['label' => 'Hold',    'color' => 'warning'],
                    'reject'  => ['label' => 'Reject',  'color' => 'danger']
                ];
            }
        }
        if (isset($_GET['pageName']) == 'Ledger_Linking_Approval') :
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
                                                    <input type="hidden" name="parent_id" value="<?= $id ?>">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid ?>">
                                                    <input type="hidden" name="status" value="<?= $apval_status ?>">
                                                    <input type="hidden" name="stage" value="<?= $stage_no ?>">
                                                    <input type="hidden" name="action" value="<?= $action ?>">
                                                    <input type="hidden" name="req_no" value="<?= $row->req_no ?>">
                                                    <input type="hidden" name="created_by" value="<?= $row->created_by ?>">
                                                    <input type="hidden" name="org_id" value="<?= $org_id ?>">
                                                    <input type="hidden" name="prj_id" value="<?= $prj_id ?>">
                                                    <input type="hidden" name="subprj_id" value="<?= $subprj_id ?>">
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
        $history = "SELECT sts_remark,msg,approve_date,approve_by,appv_ip FROM `fin_ledger_linking_history` WHERE `parent_id` = $id ORDER BY  `id` DESC";
        $history_data = mysqli_query($con, $history);
        if (mysqli_num_rows($history_data) > 0) : $i = 1; ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i
                                    class="fa-duotone fa-rectangle-list fa-beat"></i>Approval Trail:</h5>
                        </div>
                        <div class="panel-body p-1">
                            <div class="table-responsive fixed-table-container ">
                                <table class="table table-bordered table-fixed thead text-center" id="example23" style="margin-bottom: 0px;">
                                    <thead class="bg-success">
                                        <th class="text-center">Sl.NO</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action By</th>
                                        <th class="text-center">Message</th>
                                        <th class="text-center">Trail Date and Time</th>
                                        <th class="text-center">IP Address</th>
                                    </thead>
                                    <?php while ($row = mysqli_fetch_object($history_data)) : ?>
                                        <tbody>
                                            <td><?= $i++; ?></td>
                                            <td><?= $row->sts_remark; ?></td>
                                            <td><?= strip_tags(getAllemployeedetails($con, $row->approve_by)); ?></td>
                                            <td><?= $row->msg; ?></td>
                                            <td><?= date('d-m-Y H:i:s', strtotime($row->approve_date)); ?></td>
                                            <td><?= $row->appv_ip; ?></td>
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
        let plus_tabname = '';
        tab_name = tab_name.charAt(0).toUpperCase() + tab_name.slice(1);
        if (tab_name == 'Reject' || tab_name == 'Recheck') {
            plus_tabname += 'ed';
        } else if (tab_name == 'Approve' || tab_name == 'Release') {
            plus_tabname += 'd';
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/submit_ledger_linking.php",
            type: 'POST',
            data: rejform.serialize() + "&hold_days=" + holdDays,
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Ledger Linking ' + tab_name + plus_tabname,
                        text: 'Successfully!',
                        icon: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        window.history.back();
                    });
                } else {
                    swal({
                        title: 'Error',
                        text: 'There was an error processing your request. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        location.reload();
                    });
                }
            },
            error: function() {
                swal({
                    title: 'Error',
                    text: 'Unable to connect to the server at the moment. Please check your internet connection or contact the administrator if the issue persists.\n\nError details: ',
                    icon: 'error',
                    confirmButtonColor: '#DD6B55'
                });
            }
        });
    }
    var query = "<?= $getall_query; ?>";
    var history_query = "<?= $history; ?>";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/view_ledger_linking_excel.php",
            method: "POST",
            data: {
                query: query,
                history_query: history_query,
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'Ledger_Linking_Details.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        var url = "view_ledger_linking_pdf.php?query=" + encodeURIComponent(query) + "&history=" + encodeURIComponent(history_query);
        window.open(url, '_blank');
    }
</script>