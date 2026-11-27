<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once "../../../erp_reports/all_activity/function.php";
global $con;
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

//FOR COUNTING.....
$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';

$my_menu       = ['my', 'my_approve', 'my_recheck', 'my_hold', 'my_reject', 'my_pending'];
$approval_menu = ['pending', 'recheck', 'hold'];
$all_menu      = ['all', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject'];

function breakWords($text, $limit = 2)
{
    $words = explode(' ', $text);
    return implode('<br>', array_map(function ($chunk) {
        return implode(' ', $chunk);
    }, array_chunk($words, $limit)));
}


// This is for All menu counting 
if (in_array($lo_type, $my_menu)) {
    $my_all  = mysqli_query($con, "SELECT * FROM fin_patty_cash_request WHERE created_by='$sessionid' ORDER BY `id` DESC");
    $my_pending = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status IN (0,2) AND x.created_by='$sessionid' ORDER BY `id` DESC");
    $my_recheck = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '3' AND x.created_by='$sessionid' ORDER BY `id` DESC");
    $my_hold    = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '4' AND x.created_by='$sessionid' ORDER BY `id` DESC");
    $my_reject  = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '6' AND x.created_by='$sessionid' ORDER BY `id` DESC");
    $my_approve = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '1' AND x.created_by='$sessionid' ORDER BY `id` DESC");

    $my_all_total     = mysqli_num_rows($my_all);
    $my_pending_total = mysqli_num_rows($my_pending);
    $my_recheck_total = mysqli_num_rows($my_recheck);
    $my_hold_total    = mysqli_num_rows($my_hold);
    $my_reject_total  = mysqli_num_rows($my_reject);
    $my_approve_total = mysqli_num_rows($my_approve);
}
if (in_array($lo_type, $all_menu)) {
    $all         = mysqli_query($con, "SELECT * FROM fin_patty_cash_request  ORDER BY `id` DESC");
    $all_approve = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '1'");
    $all_pending = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status IN (0,2)");
    $all_recheck = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '3'");
    $all_hold    = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '4'");
    $all_reject  = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '6'");

    $all_total         = mysqli_num_rows($all);
    $all_pending_total = mysqli_num_rows($all_pending);
    $all_recheck_total = mysqli_num_rows($all_recheck);
    $all_hold_total    = mysqli_num_rows($all_hold);
    $all_reject_total  = mysqli_num_rows($all_reject);
    $all_approve_total = mysqli_num_rows($all_approve);
}

// This is for Approval menu counting 
if (in_array($lo_type, $approval_menu)) {

    $url               = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
    $menuid            = getMenuById($con, $url);
    $table             = 'fin_patty_cash_request'; //- main table name
    $tblid             = 'id'; //- main table id Column
    $field             = 'patty_pay_appr_status'; //- main table approval status 
    $field2            = 'patty_pay_stageno'; //- main table stage no 
    $crt_empid         = "created_by"; //- main table created by 
    $historytable      = "fin_patty_cash_request_approval"; //- history table 
    $dtlsrefidcol      = "patty_pay_id"; //- history table parent id
    $dtlsapprovercol   = "act_prsn"; //- history table approval id
    $dtlsstatuscol     = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue         = '';
    $amntfield         = 'req_amount';
    $sub_prjvar        = 'subprj_id';
    $orgnid_nm         = 'org_id';
    $group_id_nm       = "group_id";

    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $recheck = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '3' AND  x.patty_pay_approve_by='$sessionid'  ORDER BY x.`id` DESC");
    $hold    = mysqli_query($con, "SELECT x.patty_pay_appr_status FROM fin_patty_cash_request x WHERE x.patty_pay_appr_status = '4' AND  x.patty_pay_approve_by='$sessionid'  ORDER BY x.`id` DESC");

    $total_pending = $pcount;
    $total_recheck = mysqli_num_rows($recheck);
    $total_hold = mysqli_num_rows($hold);
}

// } 
?>
<?php

$tabs = [
    'all' => [
        'label' => 'ALL',
        'badge_count' => $all_total,
        'header' => '<b>All Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $all_menu),
        'view_type' => 'show',
        'query_cond' => "",
        'query_fetch' => "",
        'query_append' => "",
    ],
    // 'all_pending' => [
    //     'label' => 'PENDING',
    //     'badge_count' => isset($all_pending_total) ? $all_pending_total : 0,
    //     'header' => '<b>All Petty Cash Request List</b>',
    //     'condition' => in_array($lo_type, $all_menu),
    //     'view_type' => 'show',
    //     'query_cond' => " AND  x.patty_pay_appr_status IN (0,2) ",
    //     'query_fetch' => " ",
    //     'query_append' => " ",
    // ],
    // 'all_approve' => [
    //     'label' => 'APPROVE',
    //     'badge_count' => isset($all_approve_total) ? $all_approve_total : 0,
    //     'header' => '<b>All Petty Cash Request List</b>',
    //     'condition' => in_array($lo_type, $all_menu),
    //     'view_type' => 'show',
    //     'query_cond' => "AND  x.patty_pay_appr_status = '1' ",
    //     'query_fetch' => " ",
    //     'query_append' => " ",
    // ],
    // 'all_recheck' => [
    //     'label' => 'RECHECK',
    //     'badge_count' => isset($all_recheck_total) ? $all_recheck_total : 0,
    //     'header' => '<b>All Petty Cash Request List</b>',
    //     'condition' => in_array($lo_type, $all_menu),
    //     'view_type' => 'show',
    //     'query_cond' => "AND  x.patty_pay_appr_status = '3' ",
    //     'query_fetch' => " ",
    //     'query_append' => " ",
    // ],
    // 'all_hold' => [
    //     'label' => 'HOLD',
    //     'badge_count' => isset($all_hold_total) ? $all_hold_total : 0,
    //     'header' => '<b>All Petty Cash Request List</b>',
    //     'condition' => in_array($lo_type, $all_menu),
    //     'view_type' => 'show',
    //     'query_cond' => "AND  x.patty_pay_appr_status = '4' ",
    //     'query_fetch' => " ",
    //     'query_append' => " ",
    // ],
    // 'all_reject' => [
    //     'label' => 'REJECT',
    //     'badge_count' => isset($all_reject_total) ? $all_reject_total : 0,
    //     'header' => '<b>All Petty Cash Request List</b>',
    //     'condition' => in_array($lo_type, $all_menu),
    //     'view_type' => 'show',
    //     'query_cond' => "AND  x.patty_pay_appr_status = '6' ",
    //     'query_fetch' => " ",
    //     'query_append' => " ",
    // ],
    'my' => [
        'label' => 'All',
        'badge_count' => $my_all_total,
        'header' => '<b>My Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $my_menu),
        'view_type' => 'show',
        'query_cond' => "AND x.created_by='$sessionid'",
        'query_fetch' => " ",
        'query_append' => " ",
    ],
    'my_approve' => [
        'label' => 'APPROVE',
        'badge_count' => $my_approve_total,
        'header' => '<b>My Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $my_menu),
        'view_type' => 'show',
        'query_cond' => " AND  x.patty_pay_appr_status = '1' AND x.created_by='$sessionid'",
        'query_fetch' => " ",
        'query_append' => " ",
    ],
    'my_pending' => [
        'label' => 'PENDING',
        'badge_count' => $my_pending_total,
        'header' => '<b>My Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $my_menu),
        'view_type' => 'show',
        'query_cond' => " AND  x.patty_pay_appr_status IN (0,2) AND x.created_by='$sessionid'",
        'query_fetch' => " ",
        'query_append' => " ",
    ],
    'my_recheck' => [
        'label' => 'RECHECK',
        'badge_count' => $my_recheck_total,
        'header' => '<b>My Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $my_menu),
        'view_type' => 'show',
        'query_cond' => " AND  x.patty_pay_appr_status = '3' AND x.created_by='$sessionid' ",
        'query_fetch' => " ",
        'query_append' => " ",
    ],
    'my_hold' => [
        'label' => 'HOLD',
        'badge_count' => $my_hold_total,
        'header' => '<b>My Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $my_menu),
        'view_type' => 'show',
        'query_cond' => " AND x.patty_pay_appr_status = '4' AND x.created_by='$sessionid'",
        'query_fetch' => " ",
        'query_append' => " ",
    ],
    'my_reject' => [
        'label' => 'REJECT',
        'badge_count' => $my_reject_total,
        'header' => '<b>My Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $my_menu),
        'view_type' => 'show',
        'query_cond' => " AND x.patty_pay_appr_status = '6' AND x.created_by='$sessionid' ",
        'query_fetch' => " ",
        'query_append' => " ",
    ],
    'pending' => [
        'label' => 'PENDING',
        'badge_count' =>  isset($total_pending) ? $total_pending : 0,
        'header' => '<b>Pending Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $approval_menu),
        'view_type' => 'show',
        'query_cond' => "AND x.patty_pay_appr_status IN ('0','2') ",
        'query_fetch' => " ",
        'query_append' => " ",
    ],
    'recheck' => [
        'label' => 'RECHECK',
        'badge_count' => isset($total_recheck) ? $total_recheck : 0,
        'header' => '<b>Recheck Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $approval_menu),
        'view_type' => 'show',
        'query_cond' => " AND  x.patty_pay_appr_status = '3' AND x.patty_pay_approve_by='$sessionid' ",
        'query_fetch' => " ",
        'query_append' => " ",
    ],
    'hold' => [
        'label' => 'HOLD',
        'badge_count' => isset($total_hold) ? $total_hold : 0,
        'header' => '<b>Hold Petty Cash Request List</b>',
        'condition' => in_array($lo_type, $approval_menu),
        'view_type' => 'show',
        'query_cond' => " AND  x.patty_pay_appr_status = '4' AND x.patty_pay_approve_by='$sessionid' ",
        'query_fetch' => " ",
        'query_append' => " ",
    ],
];

function getActiveEmployeeselectOption($con, $selected_id = '')
{
    $query = "SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' UNION SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name, y.status FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' ORDER BY id ASC";

    $sql = mysqli_query($con, $query);
    $options = '';

    while ($data = mysqli_fetch_object($sql)) {
        if ($data->id == '0') {
            $details = "Other";
        } else {
            $details = $data->name;
            if (!empty($data->dept_name) && !empty($data->position)) {
                $details .= " ({$data->dept_name}, {$data->position}, {$data->employee_id})";
            }
        }

        $selected = ($data->id == $selected_id) ? 'selected' : '';
        $options .= '<option value="' . $data->id . '" ' . $selected . '>' . $details . '</option>';
    }

    return $options;
}


// Get the current tab from the URL
$current_tab = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
?>

<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
    <title><?php echo strip_tags($tabs[$current_tab]['header']) ?></title>
<?php endif; ?>
<link rel="stylesheet" type="text/css" href="../../payment/single_bank_upload/list.css">
<style>
    .swal-bold-text {
        font-weight: bold;
        font-size: 16px;
        color: #333;
    }

    .swal-title-red {
        font-weight: bold;
        font-size: 18px;
        color: red;
    }

    .textblue {
        color: blue;
        font-weight: bold;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
                    <h4 class="alert-success my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4>
                <?php endif; ?>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
                            <!-- <h4 class="my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4> -->
                        <?php endif; ?>
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <!-- <ul class="nav nav-tabs" id="tab">
                                <?php foreach ($tabs as $key => $tab): ?>
                                    <?php if ($tab['condition']): ?>
                                        <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                                            <?php
                                            $view_param = (isset($_GET['view']) && $_GET['view'] === 'report') ? '&view=report' : '';
                                            ?>
                                            <a href="patty_cash_payment.php?lo_type=<?php echo $key . $view_param; ?>" aria-expanded="true">
                                                <?php echo $tab['label']; ?>
                                                <span class="badge"><?php echo $tab['badge_count']; ?></span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul> -->
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                            <div class="list_icon text-right mr-1">
                                <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type'] ?>">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"
                                    onclick="downloadFile('patty_payment_pdf.php', 'Patty_Cash_Payment_<?= strtotime(date('d-m-Y H:i:d')); ?>.pdf', {}, 'Download PDF');"><i
                                        class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"
                                    onclick="downloadFile('patty_payment_excel.php', 'Patty_Cash_Payment_Excel_<?= strtotime(date('d-m-Y H:i:d')); ?>.csv', {}, 'Download Excel');"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    title="Download Excel with all field"
                                    onclick="downloadFile('patty_payment_allexcel.php', 'Patty_Cash_Account_all_Excel.csv', {}, 'Download All Excel');"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                </a> -->
                                <?php
                                $visible_tabs = ['my', 'my_approve', 'my_pending', 'my_recheck', 'my_hold', 'my_reject'];
                                if (in_array($current_tab, $visible_tabs)) { ?>
                                    <a href="../addpayrequest.php" class="btn btn-primary btn-xs fw-bolder" id="add_audit">Add Petty Request</a>
                                <?php } ?>

                            </div>
                        </div>
                    </div>
                    <!--...... table.... -->
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <form class="" name="search" method="get" action="">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="from_date" class="form-control " id="from_date" value=""
                                                        placeholder="From Date" onchange="load_data('',0)">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="to_date" class="form-control" id="to_date" value=""
                                                        placeholder="To Date" onchange="load_data('',0)">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="request_no" id="request_no" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">--Request No--</option>
                                                        <?php
                                                        $reqQuery = "SELECT DISTINCT unique_id FROM fin_patty_cash_request WHERE unique_id IS NOT NULL  AND unique_id != '' ORDER BY unique_id ASC";
                                                        $result = mysqli_query($con, $reqQuery);
                                                        while ($row = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . htmlspecialchars($row->unique_id) . '">'
                                                                . htmlspecialchars($row->unique_id) .
                                                                '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="org" id="orgn" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">--ORGANIZATION--</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT organisation,id FROM prj_organisation ORDER BY organisation ASC");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->id . '">' . $fetch->organisation . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="project" id="project" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">--PROJECT--</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT pname,id FROM prj_project ORDER BY pname ASC");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->id . '">' . $fetch->pname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="subproject" id="subproject" class="form-control-select_subproject select2"
                                                        onchange="load_data('',0)">
                                                        <option value="">--SUB PROJECT--</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT spname,id FROM prj_subproject ORDER BY spname ASC");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->id . '">' . $fetch->spname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="pay_type" id="pay_type" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">--Payment Type--</option>
                                                        <option value="1">Normal</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                <div class="num_rows mb-1">
                                                    <select class="form-control select2" name="head_id" id="head_id"
                                                        onChange="load_data()">
                                                        <option value="">--Head--</option>
                                                        <?php
                                                        $sql = "SELECT id, subtypenm FROM fin_grouping_subtype WHERE status = '1' AND lnkwith != 'Indivisual' AND lnkwith != '' ORDER BY subtypenm ASC";
                                                        $result = mysqli_query($con, $sql);
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->id . '">' . $fetch->subtypenm . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                <div class="num_rows mb-1">
                                                    <select class="form-control select2" name="credited_to" id="credited_to"
                                                        onChange="load_data()">
                                                        <option value="">--Payment Credited To--</option>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="acc_number" id="acc_number" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">--Patty Cash Account Number--</option>
                                                        <?php
                                                        $prQuery = "SELECT DISTINCT pc.acc_number FROM fin_patty_cash pc INNER JOIN fin_patty_cash_approval pca  ON pca.patty_id = pc.id WHERE pca.appr_status = '1'  AND pc.active_status = '1' ORDER BY pc.acc_number ASC";
                                                        $result = mysqli_query($con, $prQuery);
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->acc_number  . '">' . $fetch->acc_number  . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 d-none">
                                                <div class="form-group mb-1">
                                                    <select name="expense_req_no" id="expense_req_no" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">--Expense Request No--</option>
                                                        <?php
                                                        $res = mysqli_query($con, "SELECT DISTINCT ref_no FROM exp_journal_entry WHERE finl_aprvl NOT IN (2, 3) ORDER BY ref_no ASC");
                                                        while ($row = mysqli_fetch_object($res)) {
                                                            echo '<option value="' . $row->ref_no . '">' . $row->ref_no . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="created_by" class="form-control select2" id="created_by"
                                                        onchange="load_data('',0)">
                                                        <option value="">--CREATED BY--</option>
                                                        <?php echo getallEmployeeselectOption($con); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 d-none">
                                                <div class="form-group mb-1">
                                                    <select name="status" class="form-control select2" id="status" onchange="load_data()">
                                                        <option value=''>---APPROVAL STATUS---</option>
                                                        <option value="0,2">Pending</option>
                                                        <option value="1">Approved</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="4">Hold</option>
                                                        <option value="6">Reject</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" id="search_input_all" placeholder="Search.." class="form-control"
                                                        onkeyup="load_data('', 0);">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                <div class="num_rows mb-1">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control select2" name="state" id="maxRows" onChange="load_data()">
                                                        <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                                echo "selected";
                                                                            } ?>>10</option>
                                                        <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                                echo "selected";
                                                                            } ?>>25</option>
                                                        <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                                echo "selected";
                                                                            } ?>>50</option>
                                                        <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                                echo "selected";
                                                                            } ?>>100</option>
                                                        <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                                echo "selected";
                                                                            } ?>>200</option>
                                                        <option value="5000" <?php if ($_SESSION['maxRow'] == '5000') {
                                                                                    echo "selected";
                                                                                } ?>>Show ALL Rows</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                <div class="pull-rightt">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                    </span>
                                                    <div class="table_column_filter">
                                                        <div class="toggles">
                                                            <label><input type="checkbox" value="all"><span>All</span></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="panel-body p-0" id="resultDetails">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="tab-info-1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered w-100" id="listing_tab">
                                                <thead class="bg-dark">
                                                    <tr>
                                                        <th id="id" class="text-center sorting">SL.NO</th>
                                                        <th id="created_on" class="text-center sorting"><?= breakWords('Created Date', 1); ?></th>
                                                        <th id="req_no" class="text-center sorting"><?= breakWords('Request No', 1); ?></th>
                                                        <th id="pay_req" class="text-center sorting"><?= breakWords('Payment Req.For', 1); ?></th>
                                                        <th id="pay_type" class="text-center sorting"><?= breakWords('Payment Type', 1); ?></th>
                                                        <th id="org" class="text-center sorting">Organisation</th>
                                                        <th id="Project" class="text-center sorting">Project</th>
                                                        <th id="sub_p" class="text-center sorting">Sub Project</th>
                                                        <th id="head" class="text-center sorting">Head</th>
                                                        <th id="pay_credited" class="text-center sorting"><?= breakWords('Payment Credited To', 2); ?></th>
                                                        <th id="patty_acc_no" class="text-center sorting"><?= breakWords('PettyCash Account No', 2); ?></th>
                                                        <th id="amount" class="text-center sorting"><?= breakWords('Request Amount', 1); ?></th>
                                                        <th id="beneBank" class="text-center sorting"><?= breakWords('Beficiary Bank', 1); ?></th>
                                                        <th id="bankBranch" class="text-center sorting"><?= breakWords('Bank Branch', 1); ?></th>
                                                        <th id="bankIFSC" class="text-center sorting"><?= breakWords('Ifsc Code', 1); ?></th>
                                                        <th id="act" class="text-center sorting">Operations</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="all_data">
                                                    <?php
                                                    if (isset($tabs[$current_tab]) && !empty($tabs[$current_tab]['condition'])) {
                                                        // Without dynamic maping check
                                                        // 1st query
                                                        $allquery = [$current_tab => "SELECT x.*, x.id AS patty_pay_id, x.created_on, o.organisation, p.pname, sp.spname, emp.fullname AS createdby_name, cred.fullname AS Creditor_name, fg.subtypenm FROM fin_patty_cash_request AS x LEFT JOIN prj_organisation AS o ON x.org_id = o.id LEFT JOIN prj_project AS p ON x.prj_id = p.id LEFT JOIN prj_subproject AS sp ON x.subprj_id = sp.id LEFT JOIN mstr_emp AS emp ON emp.id = x.created_by LEFT JOIN mstr_emp AS cred ON cred.id = x.payment_creditor LEFT JOIN fin_grouping_subtype AS fg ON fg.id = x.head  WHERE x.id != ''  {$tabs[$current_tab]['query_cond']}"];
                                                    }
                                                    $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : '';
                                                    $res = isset($allquery[$lo_type]) ? $allquery[$lo_type] : $allquery['my_tab'];

                                                    // $dataArr = [];
                                                    // $querydetails = mysqli_query($con, $res);

                                                    // // $total_data = mysqli_num_rows($querydetails);
                                                    // // echo $total_data;
                                                    // while ($fetch = mysqli_fetch_object($querydetails)) {
                                                    //     $dataArr[] = $fetch;
                                                    // }
                                                    // echo json_encode($dataArr);

                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div id="rows_count"></div>
                                        <div id="modal"></div>
                                        <div id="dynamicModalContainer"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Modal Start -->
    <div class="modal fade" id="payment_request_details" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" style="width: 50%;"> <!-- Set the width as per your requirement -->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Payment Details</h4>
                </div>
                <div class="modal-body payment_details_body">
                    <div class="loader">
                        Please wait, Your request is processing.....
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="paymentopenmodal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Payment Details</h4>
                </div>
                <div class="modal-body paymentmodal-body">
                    <div class="loader">
                        Your request is processing.....please wait
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">x</button> -->
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="paymentalertmodal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="bg-info modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title  text-center">Payment Alert</h4>
                </div>
                <div class="modal-body">
                    <p class="fw-bolder"> Please add Beneficiary details.</p>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>
    <!-- confirmation modal -->
    <div class="modal fade" id="confirmationModal" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="bg-info modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title text-center">Confirmation</h4>
                </div>
                <div class="modal-body confirmationModal-body">
                    <div class="loader">
                        Your request is processing.....please wait
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- confirmation modal end -->
    <!-- Reject modal end -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Request</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" id="rejct_modlBody">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Reject modal end -->
    <!-- Modal End -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
    function paymentDetailsfunction(reqid, reqfor, mode, currentmonth = '', reqNumber) {
        $.ajax({
            type: 'POST',
            url: 'Checkpayments.php',
            data: {
                action: 'checkPaymentStatus',
                rqNumber: reqNumber,
                reqfor: reqfor
            },
            cache: false,
            success: function(response) {
                // Trim any accidental whitespace
                var trimmedresponse = $.trim(response);
                // console.log('tr '+trimmedresponse);


                // Handle numeric and error cases
                if (trimmedresponse === '0') {
                    // alert(reqfor)
                    // Not paid — proceed to show payment details
                    let req_url = '<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/pcash_req_details.php';

                    $.ajax({
                        type: 'POST',
                        url: req_url,
                        data: {
                            reqid: reqid,
                            reqfor: reqfor,
                            mode: mode,
                            current_month: currentmonth
                        },
                        cache: false,
                        success: function(html) {
                            // console.log(html);

                            $('#payment_request_details').modal('show');
                            $("#payment_request_details .payment_details_body").html(html);
                        },
                        error: function() {
                            $('#payment_request_details').modal('show');
                            $("#payment_request_details .payment_details_body").html(
                                "<h4 class='text-danger'>Error loading payment details. Please try again.</h4>"
                            );
                        }
                    });
                } else if (parseInt(trimmedresponse) > 0) {
                    // Already paid
                    $('#payment_request_details').modal('show');
                    $("#payment_request_details .payment_details_body").html(
                        "<center><h4 class='text-warning'>This payment request is already paid!<br>Please check the report.</h4><center>"
                    );
                    // Optional auto-refresh after 3 sec
                    setTimeout(() => location.reload(), 3000);
                } else {
                    // Error
                    $('#payment_request_details').modal('show');
                    $("#payment_request_details .payment_details_body").html(
                        "<center><h4 class='text-danger'>There was an error while checking payment status. Please contact support.</h4><center>"
                    );
                }
            },
            error: function() {
                $('#payment_request_details').modal('show');
                $("#payment_request_details .payment_details_body").html(
                    "<center><h4 class='text-danger'>Request failed. Please check your network or contact support.</h4><center>"
                );
            }
        });
    }

    //Bibhu
    function pettyCashPaymentfunction(paymentid, suppliername, requestamount, accountnumber, bnkifsc, bnkname, bnkbranch, tablename, modulename, benecode, Subtypid, bene_id, orgId, orgName) {

        $.ajax({
            type: 'POST',
            url: "patty_payment_modaldetails.php",
            data: {
                paymentid: paymentid,
                suppliername: suppliername,
                requestamount: requestamount,
                accountnumber: accountnumber,
                bnkifsc: bnkifsc,
                bnkbranch: bnkbranch,
                bankname: bnkname,
                tablename: tablename,
                modulename: modulename,
                benecode: benecode,
                Subtypid: Subtypid,
                bene_id: bene_id,
                orgId: orgId,
                orgName: orgName,
                mode: 'online'
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(html) {
                $('#payment_request_details').modal('hide');
                $('#paymentopenmodal').modal('show');
                $("#paymentopenmodal").find(".paymentmodal-body").empty();
                $("#paymentopenmodal").find(".paymentmodal-body").append(html);
            },
        });
    }
    // Bibhu
</script>
<script>
    $(function() {
        $('#from_date').on('change', function() {
            var from = $(this).val();
            $('#to_date').attr('min', from);
        });
        $('#to_date').on('change', function() {
            var to = $(this).val();
            $('#from_date').attr('max', to);
        });
    });

    //tooltip mouseover PDF / xsl
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    // Table column filter dynamic 
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#listing_tab th').map(function() {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                  <input type="checkbox" value="${ele}">
                  <span>${ele}</span>
                </label>`;
            }).join('')
        );
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
                if (status) {
                    $('#listing_tab td, #listing_tab th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#listing_tab td, #listing_tab th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#listing_tab td, #listing_tab th').toggle(status);
            } else {
                $('#listing_tab td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tab th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    $(document).on('click', function(e) {
        // $(".table_column_filter").removeClass("open");
    });
</script>
<script>
    var global = "";

    function load_data(current = 1, start = 0) {

        localStorage.setItem("current", current);
        localStorage.setItem("start", start);

        // alert(start);
        $('#listing_tab td, #listing_tab th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var pg_type = $('#lo_type').val();
        var fromDate = $("#from_date").val() || '';
        var toDate = $("#to_date").val() || '';
        var orgn = $('#orgn').val();
        var project = $('#project').val();
        var subproject = $('#subproject').val();
        var created_by = $('#created_by').val();
        var status = $('#status').val();
        var request_no = $('#request_no').val();
        var credited_to = $('#credited_to').val();
        var acc_number = $('#acc_number').val();
        var head_id = $('#head_id').val();
        var pay_type = $('#pay_type').val();
        var expense_req_no = $("#expense_req_no").val();
        var search_input_all = $('#search_input_all').val().trim();
        //alert("Selected payee_id: " + payee_id);

        // ---------------- Filters ----------------
        if (fromDate != '' && toDate != '') query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        if (orgn != '') query += " AND x.org_id = '" + orgn + "' ";
        if (project != '') query += " AND x.prj_id = '" + project + "' ";
        if (subproject != '') query += " AND x.subprj_id = '" + subproject + "' ";
        if (request_no != '') query += " AND x.unique_id = '" + request_no + "' ";
        if (created_by != '') query += " AND x.created_by  = '" + created_by + "' ";
        if (acc_number != '') query += " AND x.patty_acc_number  = '" + acc_number + "' ";
        if (credited_to != '') query += " AND x.payment_creditor  = '" + credited_to + "' ";
        if (head_id != '') query += " AND x.head  = '" + head_id + "' ";
        if (status != '') query += " AND x.patty_pay_appr_status = '" + status + "' ";
        if (pay_type != '') query += " AND x.payment_type = '" + pay_type + "' ";
        if (expense_req_no != '') {
            query += `AND EXISTS (SELECT 1 FROM exp_journal_expenditure_orginal eo
                INNER JOIN exp_journal_entry je ON je.id = eo.journal_id
                WHERE eo.patty_request_no = x.unique_id AND je.ref_no LIKE '%${expense_req_no}%' AND je.finl_aprvl NOT IN (2, 3))`;
        }
        //alert("query: " + query);
        // ---------------- Master Search ----------------
        if (search_input_all !== '') {
            var possible_formats = [
                'DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD',
                'DD/MM/YYYY HH:mm:ss', 'DD-MM-YYYY HH:mm:ss',
                'YYYY/MM/DD HH:mm:ss', 'YYYY-MM-DD HH:mm:ss'
            ];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);

                if (date.isValid()) {
                    var search_input_all1 = format.includes('HH') ? date.format('YYYY-MM-DD HH:mm:ss') : date.format('YYYY-MM-DD');
                    query += " AND " + (
                        format.includes('HH') ?
                        "(x.created_on = '" + search_input_all1 + "' OR x.transaction_date = '" + search_input_all1 + "')" :
                        "(DATE(x.created_on) = '" + search_input_all1 + "' OR x.transaction_date = '" + search_input_all1 + "')"
                    );
                    is_date = true;
                    break;
                }
            }

            if (!is_date) {
                query += " AND (" +
                    "LOWER(o.organisation) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(p.pname) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(sp.spname) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(x.unique_id) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(emp.fullname) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(CASE " +
                    "WHEN x.payment_type = 1 THEN 'normal' " +
                    "WHEN x.payment_type = 2 THEN 'urgent' " +
                    "END) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(CASE " +
                    "WHEN x.payment_request_for = 1 THEN 'patty cash' " +
                    "ELSE 'na' " +
                    "END) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(cred.fullname) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(x.patty_acc_number) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(x.req_amount) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR LOWER(fg.subtypenm) LIKE LOWER('%" + search_input_all + "%') " +
                    "OR EXISTS ( " + "SELECT 1 " + "FROM exp_journal_expenditure_orginal eo " +
                    "INNER JOIN exp_journal_entry je ON je.id = eo.journal_id " +
                    "WHERE eo.patty_request_no = x.unique_id " +
                    "AND LOWER(je.ref_no) LIKE LOWER('%" + search_input_all + "%') " +
                    "AND je.finl_aprvl NOT IN (2, 3) " + ")" +
                    "OR EXISTS ( " +
                    "SELECT 1 " +
                    "FROM exp_journal_expenditure_orginal eo " +
                    "INNER JOIN exp_journal_entry je ON je.id = eo.journal_id " +
                    "INNER JOIN exp_jrnl_hstry jh ON jh.journal_id = je.id " +
                    "WHERE eo.patty_request_no = x.unique_id " +
                    "AND je.finl_aprvl NOT IN (2, 3) " +
                    "GROUP BY eo.patty_request_no " +
                    "HAVING CAST(COALESCE(SUM(jh.total_amount),0) AS CHAR) LIKE '%" + search_input_all + "%' " + ") " +
                    "OR EXISTS ( " +
                    "SELECT 1 " +
                    "FROM exp_journal_expenditure_orginal eo " +
                    "INNER JOIN exp_journal_entry je ON je.id = eo.journal_id " +
                    "INNER JOIN exp_jrnl_hstry jh ON jh.journal_id = je.id " +
                    "WHERE eo.patty_request_no = x.unique_id " +
                    "AND je.finl_aprvl NOT IN (2, 3) " +
                    "GROUP BY eo.patty_request_no " +
                    "HAVING CAST((x.req_amount - COALESCE(SUM(jh.total_amount),0)) AS CHAR) LIKE '%" + search_input_all + "%' " + ")" +
                    ")";
            }
        }


        //console.log("Final Query: " + query);
        query += "";
        // query += " GROUP BY x.emp";
        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#lo_type").val();

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field === 'org') {
            query += " ORDER BY o.organisation";
        }
        //console.log("Final Query: " + query);
        if (field === 'Project') {
            query += " ORDER BY p.pname";
        }
        if (field === 'sub_p') {
            query += " ORDER BY sp.spname";
        }
        if (field === 'req_no') {
            query += " ORDER BY x.unique_id";
        }
        if (field === 'pay_type') {
            query += " ORDER BY x.payment_type";
        }
        if (field === 'pay_req') {
            query += " ORDER BY x.payment_request_for";
        }
        if (field === 'head') {
            query += " ORDER BY fg.subtypenm";
        }
        if (field === 'pay_credited') {
            query += " ORDER BY Creditor_name";
        }
        if (field === 'patty_acc_no') {
            query += " ORDER BY CAST(x.patty_acc_number AS UNSIGNED)";
        }
        if (field === 'amount') {
            query += " ORDER BY x.req_amount";
        }
        if (field === 'req_by') {
            query += " ORDER BY emp.fullname";
        }
        if (field === 'req_on') {
            query += " ORDER BY x.created_on";
        }
        if (field === 'exp_trandt') {
            query += " ORDER BY x.expense_tgt_dt";
        }
        if (field === 'exp_req') {
            query += ` ORDER BY (SELECT GROUP_CONCAT(DISTINCT je.ref_no ORDER BY je.ref_no SEPARATOR ', ')
            FROM exp_journal_expenditure_orginal eo INNER JOIN exp_journal_entry je ON je.id = eo.journal_id
            WHERE eo.patty_request_no = x.unique_id AND je.finl_aprvl NOT IN (2, 3))`;
        }
        if (field === 'total_req') {
            query += ` ORDER BY (SELECT COALESCE(SUM(jh.total_amount), 0) FROM exp_journal_expenditure_orginal eo
          INNER JOIN exp_journal_entry je ON je.id = eo.journal_id
          INNER JOIN exp_jrnl_hstry jh ON jh.journal_id = je.id
          WHERE eo.patty_request_no = x.unique_id AND je.finl_aprvl NOT IN (2, 3))`;
        }
        if (field === 'exp_need') {
            query += ` ORDER BY (x.req_amount - (SELECT COALESCE(SUM(jh.total_amount), 0)FROM exp_journal_expenditure_orginal eo
              INNER JOIN exp_journal_entry je ON je.id = eo.journal_id
              INNER JOIN exp_jrnl_hstry jh ON jh.journal_id = je.id
              WHERE eo.patty_request_no = x.unique_id AND je.finl_aprvl NOT IN (2, 3)))`;
        }

        if (field == 'id' || field == 'act' || field == 'status' || field == 'stage' || field == 'ass_status') {
            query += " ORDER BY x.`id`";
        }
        var url = "all_patty_cash_data.php";
        query += sortby;
        global = query;

        // console.log(query);
        // return false;
        let reloadCount = localStorage.getItem("reloadCount") || 0;
        $.ajax({
            url: url,
            method: "POST",
            data: {
                query: query,
                page: pgNo,
                limit: limit,
                pageName: 'all_bank',
                tab_ID: tab_ID,
                start: start,
                pg_type: pg_type,
                view: 'report'
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                // console.log(data);
                //alert(data);
                var obj = jQuery.parseJSON(data);
                $('#all_data').html(obj['tbl']);
                $('#modal').html(obj['tbl1']);
                $('#rows_count').html(obj['pgHtml']);

                // Convert count to number
                reloadCount = parseInt(reloadCount);

                //  Reload only once
                if (reloadCount < 1) {
                    $('tbody').html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px"
                            xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
                    localStorage.setItem("reloadCount", reloadCount + 1);
                    setTimeout(() => {
                        let st = localStorage.getItem("start");
                        let cr = localStorage.getItem("current");
                        load_data(cr, st);
                        // Remove AFTER using
                        localStorage.removeItem("start");
                        localStorage.removeItem("current");
                    }, 1000);
                    //alert("Hi");
                } else {
                    // Reset the count so next time it can reload again
                    localStorage.removeItem("reloadCount");
                    localStorage.removeItem("start");
                    localStorage.removeItem("current");
                }
            }
        })
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        load_data();
        $('#listing_tab th').addClass('sorting');
    });
    $('#listing_tab th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tab th').removeClass('desc');
            $('#listing_tab th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tab th').removeClass('desc');
            $('#listing_tab th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>
<script type="text/javascript">
    var module_dtls = '';
    var lo_type = "<?php echo isset($_GET['lo_type']) ? $_GET['lo_type'] : 'my_all'; ?>";

    // Optionally, map lo_type to a tab or endpoint if needed
    var fnf_tab = (lo_type === 'my') ? 'my' :
        (lo_type === 'my_approve') ? 'my_approve' :
        (lo_type === 'my_pending') ? 'my_pending' :
        (lo_type === 'my_recheck') ? 'my_recheck' :
        (lo_type === 'my_hold') ? 'my_hold' :
        (lo_type === 'my_reject') ? 'my_reject' :
        (lo_type === 'all') ? 'all' :
        (lo_type === 'all_pending') ? 'all_pending' :
        (lo_type === 'all_approve') ? 'all_approve' :
        (lo_type === 'all_recheck') ? 'all_recheck' :
        (lo_type === 'all_hold') ? 'all_hold' :
        (lo_type === 'all_reject') ? 'all_reject' :
        (lo_type === 'pending') ? 'pending' :
        (lo_type === 'recheck') ? 'recheck' :
        (lo_type === 'hold') ? 'hold' :
        (lo_type === '') ? 'all' :
        'other';

    // Set module_dtls based on the tab
    if (fnf_tab == 'my') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=my";
    } else if (fnf_tab == 'my_approve') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=my_approve";
    } else if (fnf_tab == 'my_pending') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=my_pending";
    } else if (fnf_tab == 'my_recheck') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=my_recheck";
    } else if (fnf_tab == 'my_hold') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=my_hold";
    } else if (fnf_tab == 'my_reject') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=my_reject";
    } else if (fnf_tab == 'all') {
        module_dtls = "finance/bank_payment/patty_cash/patty_cash_payment.php?lo_type=all";
    } else if (fnf_tab == 'all_pending') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=all_pending";
    } else if (fnf_tab == 'all_recheck') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=all_recheck";
    } else if (fnf_tab == 'all_hold') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=all_hold";
    } else if (fnf_tab == 'all_approve') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=all_approve";
    } else if (fnf_tab == 'all_reject') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=all_reject";
    } else if (fnf_tab == 'pending') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
    } else if (fnf_tab == 'recheck') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=recheck";
    } else if (fnf_tab == 'hold') {
        module_dtls = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=hold";
    }

    var module = "Finance";
    var sub_module = "Payment";
    var sub_sub_module = "Pattycash Request";
    var sub_sub_module2 = "";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";


    function downloadFile(endpoint, filename, filters = {}, actionLabel = "") {
        // alert();

        var lo_type = $('#lo_type').val();
        var query = global;
        // alert(query);return false;

        const formData = new FormData();
        formData.append('pg_type', lo_type);
        formData.append('query', query);

        for (const key in filters) {
            formData.append(key, filters[key]);
        }

        var xhr = new XMLHttpRequest();
        xhr.open('POST', "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/" + endpoint, true);
        xhr.responseType = 'blob';
        xhr.onload = function() {
            if (xhr.status === 200) {
                var blob = xhr.response;
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = filename;
                link.click();
                allActivity(actionLabel || "Download File");
            } else {
                console.log(xhr);

                alert('Failed to download file. Please try again.');
            }
        };

        xhr.send(formData);
    }

    function allActivity(action) {
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid
            },
            success: function(response) {
                console.log('All Activity logged:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
            }
        });
    }
</script>
<script>
    $("#head_id").change(function() {
        let headId = $(this).val();

        if (headId !== "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
                type: "POST",
                data: {
                    othrhead: headId
                },
                success: function(response) {
                    $("#credited_to").html(response);
                },
                error: function() {
                    $("#credited_to").html("<option value=''>Error loading payee list</option>");
                }
            });
        } else {
            $("#credited_to").html("<option value=''>-- Select Payee Name --</option>");
        }
    });
</script>