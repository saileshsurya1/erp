<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('fetch_creditors.php');
include_once('Common_Pagination/pagination.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
$type      = base64_decode($_GET['type']);
$type_name = getBlacklistingType($type);

if (!isset($_GET['id']) && !isset($_GET['pageName']) && !isset($_GET['type'])) {
    echo "<script>window.history.back();</script>";
} else {
    $id           = base64_decode($_GET['id']);
    $pageName     = base64_decode($_GET['pageName']);
    $getall_query = "SELECT x.id,x.blk_unblk_type,x.type,x.parent_id,x.req_no,x.created_by,x.stage_no,x.apv_status,g.subtypenm AS subtype_name,x.attmt,x.created_on,m.fullname AS created_by_name,b.accunt_type,b.account_no,b.banknm,b.branchnam,b.domtic_ifsc,b.swift_code,CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_name WHEN 'prj_vendor' THEN v.vendor_name WHEN 'prj_transport' THEN t.transport_name WHEN 'prj_creditor' THEN c.companynm END AS company_name,CASE g.lnkwith WHEN 'prj_supplier' THEN s.contact_person WHEN 'prj_vendor' THEN v.contact_name WHEN 'prj_transport' THEN t.transport_person WHEN 'prj_creditor' THEN c.prmcontact END AS contact_person,CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_contact WHEN 'prj_vendor' THEN v.vendor_contact WHEN 'prj_transport' THEN t.transport_contact WHEN 'prj_creditor' THEN c.workph END AS contact_number,CASE g.lnkwith WHEN 'prj_supplier' THEN s.gsttreat WHEN 'prj_vendor' THEN v.gsttreat WHEN 'prj_transport' THEN t.gsttreat WHEN 'prj_creditor' THEN c.gsttreat END AS gst_treatment,CASE g.lnkwith WHEN 'prj_supplier' THEN s.sup_tin_no WHEN 'prj_vendor' THEN v.tin_no WHEN 'prj_transport' THEN t.gstin WHEN 'prj_creditor' THEN c.gstin END AS gstin_number,CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_mail WHEN 'prj_vendor' THEN v.vendor_mail WHEN 'prj_transport' THEN t.transport_mail WHEN 'prj_creditor' THEN c.cusmail END AS email,CASE g.lnkwith WHEN 'prj_supplier' THEN s.dsgntn WHEN 'prj_vendor' THEN v.desgn WHEN 'prj_transport' THEN t.dsgntn WHEN 'prj_creditor' THEN c.dsgntn END AS designation,CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_pan WHEN 'prj_vendor' THEN v.vendor_pan WHEN 'prj_transport' THEN t.tsnprt_tan WHEN 'prj_creditor' THEN c.pan END AS pan,CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_tan WHEN 'prj_vendor' THEN v.vendor_tan WHEN 'prj_transport' THEN t.tsnprt_tan WHEN 'prj_creditor' THEN c.tan END AS tan,CASE g.lnkwith WHEN 'prj_supplier' THEN s.bilattn WHEN 'prj_vendor' THEN v.bilattn WHEN 'prj_transport' THEN t.bilattn WHEN 'prj_creditor' THEN c.bilattn END AS attention,CASE g.lnkwith WHEN 'prj_supplier' THEN s.shpcntry WHEN 'prj_vendor' THEN v.shpcntry WHEN 'prj_transport' THEN t.shpcntry WHEN 'prj_creditor' THEN c.shpcntry END AS country,CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_address WHEN 'prj_vendor' THEN v.vendor_address WHEN 'prj_transport' THEN t.transport_address WHEN 'prj_creditor' THEN c.biladd END AS address,CASE g.lnkwith WHEN 'prj_supplier' THEN s.bilcity WHEN 'prj_vendor' THEN v.bilcity WHEN 'prj_transport' THEN t.bilcity WHEN 'prj_creditor' THEN c.bilcity END AS city,CASE g.lnkwith WHEN 'prj_supplier' THEN s.bilstate WHEN 'prj_vendor' THEN v.bilstate WHEN 'prj_transport' THEN t.bilstate WHEN 'prj_creditor' THEN c.bilstate END AS state,CASE g.lnkwith WHEN 'prj_supplier' THEN s.shpzip WHEN 'prj_vendor' THEN v.shpzip WHEN 'prj_transport' THEN t.shpzip WHEN 'prj_creditor' THEN c.shpzip END AS zip_code,CASE g.lnkwith WHEN 'prj_supplier' THEN s.bilphone WHEN 'prj_vendor' THEN v.bilphone WHEN 'prj_transport' THEN t.bilphone WHEN 'prj_creditor' THEN c.bilphone END AS phone_number FROM fin_creditor_blacklisting x LEFT JOIN mstr_emp m ON m.id=x.created_by LEFT JOIN fin_grouping_subtype g ON g.id=x.type LEFT JOIN prj_supplier s ON s.id=x.parent_id LEFT JOIN prj_vendor v ON v.id=x.parent_id LEFT JOIN prj_transport t ON t.id=x.parent_id LEFT JOIN prj_creditor c ON c.id=x.parent_id LEFT JOIN creditor_bank_details b ON b.parent_id=x.parent_id WHERE x.id='$id'";

    $get_data  = mysqli_query($con, $getall_query);
    $row       = mysqli_fetch_object($get_data);

    $pan_tnatype = !empty($row->pan) ? 'PAN' : (!empty($row->tan) ? 'TAN' : '');
    $pan_tan     = !empty($row->pan) ? $row->pan : (!empty($row->tan) ? $row->tan : '');

    $company_name = !empty($row->company_name)
        ? $row->company_name . ($fetch->gstin_number || $pan_tan ? " (" : "")
        . (!empty($row->gstin_number) ? "GSTIN/UIN : {$row->gstin_number} , " : "")
        . (!empty($pan_tan) ? "{$pan_tnatype} : {$pan_tan}" : "") . ($fetch->gstin_number || $pan_tan ? ")" : "")
        : 'Not Available';

    $table     = 'fin_creditor_blacklisting_history';
    $fieldname = 'parent_id';
    $refid     = $id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $arrayPageName = [
        'My_Creditor_Blacklisting'      => 'my_creditor_blacklisting.php?type=' . $type,
        'All_Creditor_Blacklisting'     => 'all_creditor_blacklisting.php?type=' . $type,
        'Pending_Creditor_Blacklisting' => 'pending_creditor_blacklisting.php?type=' . $type
    ];
}
?>
<title>Creditor <?= $type_name ?> View</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Creditor <?= $type_name ?> View
                    <span class="float-right list_icon mb-2">
                        <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf"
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
                                    <p><strong>Request No :</strong> <?= $row->req_no ?? 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Type :</strong> <?= !empty($row->subtype_name) ? htmlspecialchars($row->subtype_name) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Company Name :</strong> <?= htmlspecialchars($company_name); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Contact Person :</strong> <?= !empty($row->contact_person) ? htmlspecialchars($row->contact_person) : 'Not Available'; ?></p>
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
                                    <p><strong>Designation :</strong> <?= !empty($row->designation) ? htmlspecialchars($row->designation) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>GST Treatment :</strong> <?= !empty($row->gst_treatment) ? htmlspecialchars($row->gst_treatment) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>GSTIN / UIN :</strong> <?= !empty($row->gstin_number) ? htmlspecialchars($row->gstin_number) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong><?php echo $pan_tnatype; ?> : </strong><?php echo $pan_tan; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <strong>Attachment :</strong>
                                    <?php $ext = strtolower(pathinfo($row->attmt, PATHINFO_EXTENSION));
                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) { ?>
                                        <a href="uploads/<?= $row->attmt; ?>" target="_blank">
                                            <img src="uploads/<?= $row->attmt; ?>" height="60" width="80" alt="<?= !empty($row->attmt) ? $row->attmt : 'Not Available'; ?>">
                                        </a>
                                    <?php } elseif ($ext === 'pdf') { ?>
                                        <a href="uploads/<?= $row->attmt; ?>" target="_blank">
                                            <i class="fa-solid fa-file-pdf fa-2x" style="color: #c12f2f;"></i>
                                        </a>
                                    <?php } elseif ($ext === 'zip') { ?>
                                        <a href="uploads/<?= $row->attmt; ?>" target="_blank">
                                            <i class="fa-solid fa-file-zipper fa-2x"></i>
                                        </a>
                                    <?php } else { ?>
                                        <span>Not Available</span>
                                    <?php }
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <p><strong>Requested By :</strong> <?= $row->created_by_name ?? 'Not Available'; ?></p>
                            </div>

                            <div class="col-md-3">
                                <p><strong>Created On :</strong> <?= formatDateTime($row->created_on, getdateformat($con) . ' H:i:s'); ?></p>
                            </div>

                            <div class="col-md-3">
                                <p><strong>Status :</strong> <?= $status ?? 'Not Available'; ?></p>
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
                                    <p><strong>State :</strong> <?= fetchState($con, $row->state); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Zip Code :</strong> <?= !empty($row->zip_code) ? htmlspecialchars($row->zip_code) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Phone Number :</strong> <?= !empty($row->phone_number) ? htmlspecialchars($row->phone_number) : 'Not Available'; ?></p>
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
                                    <p><strong>Account Type :</strong> <?= !empty($row->accunt_type) ? htmlspecialchars($row->accunt_type) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Account No :</strong> <?= !empty($row->account_no) ? htmlspecialchars($row->account_no) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Bank Name :</strong> <?= !empty($row->banknm) ? htmlspecialchars($row->banknm) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Branch Name :</strong> <?= !empty($row->branchnam) ? htmlspecialchars($row->branchnam) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>IFSC Code :</strong> <?= !empty($row->domtic_ifsc) ? htmlspecialchars($row->domtic_ifsc) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>SWIFT Code :</strong> <?= !empty($row->swift_code) ? htmlspecialchars($row->swift_code) : 'Not Available'; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $menuurl            = "master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type={$type}";
        $menuid             = getMenuById($con, $menuurl);
        $total_aprv_stage   = getTotalapprovalstage($con, $menuid);
        $main_table_query   = mysqli_query($con, "SELECT req_no,`stage_no`,`apv_status`,`created_by`,`org_id`,`prj_id`,`subprj_id` FROM fin_creditor_blacklisting WHERE  id = '$id'");
        $blacklist          = mysqli_fetch_object($main_table_query);
        $stage_no           = $blacklist->stage_no;
        $created_by         = $blacklist->created_by;
        $apval_status       = $blacklist->apv_status;
        $org_id             = $blacklist->org_id;
        $prj_id             = $blacklist->prj_id;
        $subprj_id          = $blacklist->subprj_id;
        $gettable           = 'fin_creditor_blacklisting_history'; //history_table
        $colfield1          = 'parent_id'; //history_table_column
        $colfield2          = 'approve_by'; //history_table_column
        $colfield3          = 'status'; //history_table_column
        $refdata1           = $id;
        $dept_id            = getdeptid($con, $created_by);
        $request_amount     = '';
        $stageColumnHistory = "stage";
        $tblid              = 'id';
        $group_id_name      = 'group_id';
        $where              = "$colfield1 = '$refdata1' ORDER BY `id` DESC LIMIT 1";
        $groupid            = getDbResult($con, 'group_id', $gettable, $where);
        $appfirstid         = checkbutton($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id, $group_id_name, $groupid);
        $empdtls            = explode(',', $appfirstid);
        $actions            = [];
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
        if ($pageName == 'Pending_Creditor_Blacklisting') :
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
                                                    <input type="hidden" name="parent_id" value="<?php echo $id; ?>">
                                                    <input type="hidden" name="type" value="<?php echo $row->type; ?>">
                                                    <input type="hidden" name="blk_unblk" value="<?php echo $row->blk_unblk_type; ?>">
                                                    <input type="hidden" name="creditor_id" value="<?php echo $row->parent_id; ?>">
                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>">
                                                    <input type="hidden" name="status" value="<?php echo $apval_status; ?>">
                                                    <input type="hidden" name="stage" value="<?php echo $stage_no; ?>">
                                                    <input type="hidden" name="action" value="<?php echo $action; ?>">
                                                    <input type="hidden" name="req_no" value="<?php echo $row->req_no; ?>">
                                                    <input type="hidden" name="created_by" value="<?php echo $row->created_by; ?>">
                                                    <input type="hidden" name="type_name" value="<?php echo $type_name; ?>">
                                                    <input type="hidden" name="org_id" value="<?php echo $org_id; ?>">
                                                    <input type="hidden" name="prj_id" value="<?php echo $prj_id; ?>">
                                                    <input type="hidden" name="subprj_id" value="<?php echo $subprj_id; ?>">
                                                    <input type="hidden" name="old_sessionid" value="<?php echo $sessionid; ?>">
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
        $history = "SELECT sts_remark,msg,approve_date,approve_by,appv_ip FROM `fin_creditor_blacklisting_history` WHERE `parent_id` = $id ORDER BY  `id` DESC";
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
                                            <td><?= formatDateTime($row1->approve_date, getdateformat($con) . ' H:i:s'); ?></td>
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
        $blk_unblk_history = "SELECT id, created_by, blk_unblk_type, created_on, req_no, apv_status, 'BLOCKING' AS module FROM fin_creditor_blocking WHERE type = '$row->type' AND parent_id = '$row->parent_id' UNION ALL SELECT id, created_by, blk_unblk_type, created_on, req_no, apv_status, 'BLACKLISTING' AS module FROM fin_creditor_blacklisting WHERE type = '$row->type' AND parent_id = '$row->parent_id' AND id != '$id' ORDER BY created_on DESC";
        $blk_unblk_history_data = mysqli_query($con, $blk_unblk_history);
        if (mysqli_num_rows($blk_unblk_history_data) > 0) : $i = 1; ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i
                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Blocking / Unblocking / Blacklisting / Whitelisting Trail:</h5>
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
                                        $colors   = colorOptionsPagination($row->apv_status);
                                        $st_style = $colors['style'];
                                    ?>

                                        <tbody class="text-center">
                                            <td><?= $i++; ?></td>
                                            <td><?= $row->req_no; ?></td>
                                            <td><?= ($row->module == 'BLOCKING') ? getBlockingType($row->blk_unblk_type) : getBlacklistingType($row->blk_unblk_type); ?></td>
                                            <td><?= getAllemployeedetails($con, $row->created_by); ?></td>
                                            <td><?= formatDateTime($row->created_on, getdateformat($con) . ' H:i:s'); ?></td>
                                            <td><span class="badgepending" style="<?= $st_style; ?>"><?= valueToStatus($row->apv_status) ?></span></td>
                                            <td><button type="button"
                                                    class="btn btn-success btn-xs mb-1"
                                                    onclick="historyDetails(this, <?php echo $row->id; ?>,'<?php echo $row->module; ?>')">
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
<script src="<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blacklisting/Common_JS/function.js"></script>
<script>
    const main_id = "<?php echo $id; ?>";
    const pageName = "<?php echo $pageName; ?>";
    const session_id = "<?php echo $sessionid; ?>";
    if (pageName === "Pending_Creditor_Blacklisting") {
        const key = "tab_" + session_id + main_id;
        if (localStorage.getItem(key)) {
            alert("This record is already opened in another tab!");
            window.location.href = "<?php echo $arrayPageName["Pending_Creditor_Blacklisting"]; ?>";
        } else {
            localStorage.setItem(key, "opened");
        }
        window.addEventListener("beforeunload", function() {
            localStorage.removeItem(key);
        });
    }

    function historyDetails(btn, id, module) {
        let currentRow = $(btn).closest('tr');
        if (currentRow.next().hasClass('history-row')) {
            currentRow.next().remove();
            return;
        }
        $('.history-row').remove();
        let loader = `<tr class="history-row"> <td colspan="7" style="text-align:center; padding:15px;"> <img src="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" alt="Loading..." style="width:40px; height:40px;"> </td></tr>`;
        currentRow.after(loader);
        $.ajax({
            url: 'fetch_creditors.php',
            type: 'POST',
            data: {
                action: "view_history",
                id: id,
                module: module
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

    function tab_submit(tab_name, button) {
        let tabLower = tab_name.toLowerCase();
        let msg = $('#' + tabLower + 'message').val().trim();
        let rejform = $('#submit' + tabLower);
        let holdDays = '';
        let type_name = "<?= $type_name ?>";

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

        const tabName = {
            approve: [' Approved', '#28a745 !important'],
            recheck: [' Rechecked', '#17a2b8 !important'],
            reject: [' Rejected', '#dc3545 !important'],
            hold: [' Hold', '#ffc107 !important'],
            release: [' Released', '#fd7e14 !important']
        };

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blacklisting/submit_view_approval.php",
            type: 'POST',
            data: rejform.serialize() + "&action=" + tab_name + "&hold_days=" + holdDays,
            dataType: 'json',

            beforeSend: function() {

                $("#loader").html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );

            },

            success: function(res) {

                if (
                    (typeof res === 'object' && res.status == 'session_expired') ||
                    (typeof res === 'string' && res.indexOf('"status":"session_expired"') !== -1)
                ) {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }

                if (res.status == 1) {

                    swal({
                        title: 'Creditor ' + type_name + tabName[tab_name][0],
                        text: 'Successfully!',
                        type: 'success',
                        confirmButtonColor: tabName[tab_name][1]
                    }, function() {

                        window.location.href = <?php echo json_encode($arrayPageName[$pageName] ?? ""); ?>;

                    });

                } else {

                    swal({
                        title: 'Error',
                        text: res.message || 'Something went wrong',
                        type: 'error',
                        confirmButtonColor: '#dc3545'
                    });

                }
            },

            error: function(xhr, status, error) {

                console.log(xhr.responseText);

                swal({
                    title: 'Error',
                    text: 'Server response failed',
                    type: 'error',
                    confirmButtonColor: '#dc3545'
                });

            },

            complete: function() {

                $("#loader").html('');

            }
        });
    }

    var query = "<?= $getall_query; ?>";
    var history_query = "<?= $history; ?>";
    var history_link = "<?= $blk_unblk_history; ?>" ?? "";
    var type = "<?= $type; ?>" ?? "";
    var type_name = "<?= $type_name; ?>" ?? "";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blacklisting/view_excel.php",
            method: "POST",
            data: {
                query: query,
                history_query: history_query,
                history_link: history_link,
                type_name: type_name
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'Creditor_'+type_name+'_Details.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        var url = "view_pdf.php?query=" + encodeURIComponent(query) + "&history=" + encodeURIComponent(history_query) + "&history_link=" + encodeURIComponent(history_link) + "&type=" + encodeURIComponent(type) + "&type_name=" + encodeURIComponent(type_name);
        window.open(url, '_blank');
    }
</script>