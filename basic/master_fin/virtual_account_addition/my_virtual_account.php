<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once('functions.php');
$sessionid  = $_SESSION['ERP_SESS_ID'];

$tab        = $_POST['tab'] ?? 'all';
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apvl_status = '1' THEN id END) AS approve_rows,
        COUNT(CASE WHEN apvl_status = '4' THEN id END) AS hold_rows,
        COUNT(CASE WHEN apvl_status = '3' THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apvl_status in('0','2') THEN id END) AS pending_rows,
        COUNT(CASE WHEN apvl_status = '6' THEN id END) AS reject_rows
    FROM fin_beneficiary_virtual_accuntdtls
    WHERE created_by = '$sessionid'");

$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_my_creditor_blacklisting']);
    exit;
}

$tab_status_map = [
    'pending' => "AND x.apvl_status IN ('0', '2')",
    'approve' => "AND x.apvl_status = '1'",
    'hold'    => "AND x.apvl_status = '4'",
    'recheck' => "AND x.apvl_status = '3'",
    'reject'  => "AND x.apvl_status = '6'",
    'all'     => ""
];

$tab_status_condition = $tab_status_map[$tab] ?? "";
?>
<title>My Virtual Account Addition : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-12 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="<?= ($tab == 'all' || $tab == '') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('all')">
                                        All <span class="badge"><?= $status_list_result->all_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'pending') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('pending')">
                                        Pending <span class="badge"><?= $status_list_result->pending_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'approved') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('approved')">
                                        Approved <span class="badge"><?= $status_list_result->approve_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('hold')">
                                        Hold <span class="badge"><?= $status_list_result->hold_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('recheck')">
                                        Recheck <span class="badge"><?= $status_list_result->recheck_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'reject') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('reject')">
                                        Reject <span class="badge"><?= $status_list_result->reject_rows; ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1">My Virtual Account Addition</h4>
                            <div class="marquee">
                                <p class="mb-0 text-danger">My Virtual Account Addition My Virtual Account Addition
                                </p>
                            </div>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    title="Download PDF"><i class="fa-solid fa-file-pdf"
                                        style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download All Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="add_virtual_account.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
                                <button type="button" class="btn btn-primary rounded-pill btn-xs shadow-sm" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-cloud-upload-alt mr-2"></i>Bulk Import</button>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-2">
                        <div class="tab-content p-0">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading p-1">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control fields"
                                                            id="from_date" title="From Date"
                                                            onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control fields"
                                                            id="to_date" title="To Date" onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="requestNo" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Request No</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT x.req_no FROM `fin_beneficiary_virtual_accuntdtls` x where x.created_by = '$sessionid' $tab_status_condition ORDER BY x.id ASC");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->req_no . "'>" . $row->req_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="subtype" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select SubType</option>
                                                            <?php
                                                            $type_query = mysqli_query($con, "SELECT DISTINCT x.subtype,f.subtypenm FROM `fin_beneficiary_virtual_accuntdtls` x JOIN fin_grouping_subtype f on f.id = x.subtype where x.created_by = '$sessionid' $tab_status_condition ORDER BY f.subtypenm ASC");
                                                            while ($row = mysqli_fetch_object($type_query)) {
                                                                echo "<option value='" . $row->type . "'>" . $row->subtypenm . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="benenm" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Beneficiary Name</option>
                                                            <?php
                                                            $subtypeBene_query = mysqli_query($con, "SELECT DISTINCT x.beneficiary_nm FROM `fin_beneficiary_virtual_accuntdtls` x WHERE x.created_by = '$sessionid' $tab_status_condition ORDER BY x.beneficiary_nm ASC");
                                                            while ($row = mysqli_fetch_object($subtypeBene_query)) {
                                                                if (!empty($row->beneficiary_nm)) {
                                                                    echo "<option value='" . htmlspecialchars($row->beneficiary_nm) . "'>" . htmlspecialchars($row->beneficiary_nm) . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="accnm" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Account Name</option>
                                                            <?php
                                                            $accnm_query = mysqli_query($con, "SELECT DISTINCT x.accnm,y.accnm as account_nm FROM `fin_beneficiary_virtual_accuntdtls` x JOIN fin_bankaccount y on y.id = x.accnm WHERE x.created_by = '$sessionid' $tab_status_condition ORDER BY y.accnm");
                                                            while ($row = mysqli_fetch_object($accnm_query)) {
                                                                if (!empty($row->account_nm)) {
                                                                    echo "<option value='" . $row->accnm . "'>" . $row->account_nm . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="account_no" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Account Number</option>
                                                            <?php
                                                            $accunt_query = mysqli_query($con, "SELECT x.acc_num FROM `fin_beneficiary_virtual_accuntdtls` x where x.created_by = '$sessionid' $tab_status_condition ORDER BY x.acc_num");
                                                            while ($row = mysqli_fetch_object($accunt_query)) {
                                                                if (!empty($row->acc_num)) {
                                                                    echo "<option value='" . $row->acc_num . "'>" . $row->acc_num . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="bnknm" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select Bank Name</option>

                                                            <?php
                                                            $banknm_query = mysqli_query($con, "SELECT DISTINCT CASE WHEN x.acc_typ = 1 THEN b.bnkname WHEN x.acc_typ = 2 THEN wc.bnkname ELSE '' END AS bnkname FROM fin_beneficiary_virtual_accuntdtls x LEFT JOIN fin_bankaccount z ON z.id = x.accnm LEFT JOIN fin_bank b ON x.acc_typ = 1 AND b.id = z.bnkname LEFT JOIN fin_work_capital wc ON x.acc_typ = 2 AND wc.id = z.bnkname WHERE x.acc_typ IN (1, 2) $tab_status_condition ORDER BY bnkname");

                                                            while ($row = mysqli_fetch_object($banknm_query)) {
                                                                if (!empty($row->bnkname)) {
                                                                    echo "<option value='" . htmlspecialchars($row->bnkname) . "'>" . htmlspecialchars($row->bnkname) . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="branchnm" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select Branch Name</option>

                                                            <?php
                                                            $branchnm_query = mysqli_query($con, "SELECT DISTINCT CASE WHEN x.acc_typ = 1 THEN b.branch WHEN x.acc_typ = 2 THEN wc.bnkbranchnm ELSE '' END AS branch FROM fin_beneficiary_virtual_accuntdtls x LEFT JOIN fin_bankaccount z ON z.id = x.accnm LEFT JOIN fin_bank b ON x.acc_typ = 1 AND b.id = z.bnkname LEFT JOIN fin_work_capital wc ON x.acc_typ = 2 AND wc.id = z.bnkname WHERE x.acc_typ IN (1, 2) $tab_status_condition ORDER BY branch");

                                                            while ($row = mysqli_fetch_object($branchnm_query)) {
                                                                if (!empty($row->branch)) {
                                                                    echo "<option value='" . htmlspecialchars($row->branch) . "'>" . htmlspecialchars($row->branch) . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="ifsc" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select IFSC Code</option>

                                                            <?php
                                                            $ifsc_query = mysqli_query($con, "SELECT DISTINCT CASE WHEN x.acc_typ = 1 THEN b.ifsc WHEN x.acc_typ = 2 THEN wc.ifsc ELSE '' END AS ifsc FROM fin_beneficiary_virtual_accuntdtls x LEFT JOIN fin_bankaccount z ON z.id = x.accnm LEFT JOIN fin_bank b ON x.acc_typ = 1 AND b.id = z.bnkname LEFT JOIN fin_work_capital wc ON x.acc_typ = 2 AND wc.id = z.bnkname WHERE x.acc_typ IN (1, 2) $tab_status_condition ORDER BY ifsc");

                                                            while ($row = mysqli_fetch_object($ifsc_query)) {
                                                                if (!empty($row->ifsc)) {
                                                                    echo "<option value='" . htmlspecialchars($row->ifsc) . "'>" . htmlspecialchars($row->ifsc) . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="cifno" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select CIF Number</option>

                                                            <?php
                                                            $cifno_query = mysqli_query($con, "SELECT DISTINCT b.cifno FROM fin_beneficiary_virtual_accuntdtls x LEFT JOIN fin_bankaccount z ON z.id = x.accnm LEFT JOIN fin_bank b ON x.acc_typ = 1 AND b.id = z.bnkname WHERE x.acc_typ = 1 AND b.cifno IS NOT NULL AND b.cifno != '' $tab_status_condition ORDER BY b.cifno");

                                                            while ($row = mysqli_fetch_object($cifno_query)) {
                                                                if (!empty($row->cifno)) {
                                                                    echo "<option value='" . htmlspecialchars($row->cifno) . "'>" . htmlspecialchars($row->cifno) . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="virtual_accunt" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Virtual Account Number</option>
                                                            <?php
                                                            $accuntNo_query = mysqli_query($con, "SELECT DISTINCT x.account_no FROM `fin_beneficiary_virtual_accuntdtls` x where x.created_by = '$sessionid' AND x.account_no IS NOT NULL AND TRIM(x.account_no) != '' $tab_status_condition ORDER BY x.account_no");
                                                            while ($row = mysqli_fetch_object($accuntNo_query)) {
                                                                echo "<option value='" . $row->account_no . "'>" . $row->account_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="blkImport" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select Bulk Import</option>
                                                            <option value='0'>No</option>
                                                            <option value='1'>Yes</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control fields" onblur="load_data()">
                                                        <span class="input-group-btn">
                                                            <a class="btn btn-primary"><i
                                                                    class="fa-solid fa-magnifying-glass"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-6">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_my_virtual_account_addition'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_my_virtual_account_addition'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_my_virtual_account_addition'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_my_virtual_account_addition'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_my_virtual_account_addition'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_my_virtual_account_addition'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="pull-right d-flex">
                                                        <a class="btn btn-bitbucket mr-2 pull-left" id="reset"><i
                                                                class="fa-duotone fa-arrows-rotate"></i></a>
                                                        <span class="pull-left table_filtericon"
                                                            style="width: fit-content; margin-left: auto; display: block;"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control"
                                                                aria-hidden="true"></i>
                                                        </span>
                                                        <div class="table_column_filter">
                                                            <div class="toggles">
                                                                <label>
                                                                    <input type="checkbox" value="all">
                                                                    <span>All</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100"
                                            id="listing_tableID1">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center sorting" data-field="x.req_no">Request No</th>
                                                    <th class="text-center sorting" data-field="y.subtypenm">SubType</th>
                                                    <th class="text-center sorting" data-field="x.beneficiary_nm">Beneficiary Name</th>
                                                    <th class="text-center sorting" data-field="x.acc_typ">Account Type</th>
                                                    <th class="text-center sorting" data-field="z.accnm">Account Name</th>
                                                    <th class="text-center sorting" data-field="x.acc_num">Account Number</th>
                                                    <th class="text-center sorting" data-field="bnkname">Bank Name</th>
                                                    <th class="text-center sorting" data-field="branch">Branch Name</th>
                                                    <th class="text-center sorting" data-field="ifsc">IFSC Code</th>
                                                    <th class="text-center sorting" data-field="cifno">CIF Number</th>
                                                    <th class="text-center sorting" data-field="x.account_no">Virtual Account Number</th>
                                                    <th class="text-center sorting" data-field="x.import_type">Bulk Import</th>
                                                    <th class="text-center sorting" data-field="m.fullname">Created By</th>
                                                    <th class="text-center sorting" data-field="x.creation_on">Created On</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Status Details</th>
                                                    <th class="text-center">Stage Remark</th>
                                                    <th class="text-center">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT x.id, x.req_no, y.subtypenm AS subtype_name, x.beneficiary_nm, CASE WHEN x.acc_typ = 1 THEN 'Bank Account' WHEN x.acc_typ = 2 THEN 'Working Capital' ELSE '' END AS accunt_typ, z.accnm AS account_name, x.acc_num, CASE WHEN x.acc_typ = 1 THEN b.bnkname WHEN x.acc_typ = 2 THEN wc.bnkname ELSE '' END AS bnkname, CASE WHEN x.acc_typ = 1 THEN b.branch WHEN x.acc_typ = 2 THEN wc.bnkbranchnm ELSE '' END AS branch, CASE WHEN x.acc_typ = 1 THEN b.ifsc WHEN x.acc_typ = 2 THEN wc.ifsc ELSE '' END AS ifsc, CASE WHEN x.acc_typ = 1 THEN b.cifno WHEN x.acc_typ = 2 THEN '' ELSE '' END AS cifno, x.account_no, x.import_type, m.fullname AS created_by_name, x.creation_on, x.created_by, x.stage_no, x.apvl_status, x.org_id, x.prj_id, x.subprj_id FROM fin_beneficiary_virtual_accuntdtls x LEFT JOIN fin_grouping_subtype y ON y.id = x.subtype LEFT JOIN fin_bankaccount z ON z.id = x.accnm LEFT JOIN fin_bank b ON x.acc_typ = 1 AND b.id = z.bnkname LEFT JOIN fin_work_capital wc ON x.acc_typ = 2 AND wc.id = z.bnkname LEFT JOIN mstr_emp m ON m.id = x.created_by WHERE x.created_by = '$sessionid'";

                                                $queries = [
                                                    'pending'  => " AND x.apvl_status in ('0','2')",
                                                    'approved' => " AND x.apvl_status = '1'",
                                                    'hold'     => " AND x.apvl_status = '4'",
                                                    'recheck'  => " AND x.apvl_status = '3'",
                                                    'reject'   => " AND x.apvl_status = '6'"
                                                ];
                                                if (isset($queries[$tab])) {
                                                    $query .= $queries[$tab];
                                                } else {
                                                    $statusResult = mysqli_query($con, "SELECT DISTINCT apvl_status FROM fin_beneficiary_virtual_accuntdtls");
                                                    $statusList = [];

                                                    while ($row = mysqli_fetch_object($statusResult)) {
                                                        $statusList[] = $row->apvl_status;
                                                    }

                                                    if (!empty($statusList)) {
                                                        $inClause = "'" . implode("','", $statusList) . "'";
                                                        $query .= " AND x.apvl_status IN ($inClause)";
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div id="rows_count"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- Bulk Import -->
<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-info bulk-head-color">
                <h5 class="modal-title">
                    <i class="fas fa-file-upload mr-2"></i> Bulk Import
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </h5>
            </div>

            <!-- Body -->
            <div class="modal-body">

                <form method="post" enctype="multipart/form-data">

                    <!-- File Upload -->
                    <div class="form-group">
                        <label for="bulk_excel"><b>Upload Bank Details</b></label>

                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="bulk_excel" accept=".xls">
                            <label class="custom-file-label" for="bulk_excel">Choose file...</label>
                        </div>

                        <!-- Error -->
                        <span class="text-danger d-none" id="bulkError_msg"></span>
                    </div>

                    <!-- Info Box -->
                    <div class="alert alert-info small">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Important:</strong><br>

                        • Only <b>.xls</b> files are allowed<br>
                        • Use the provided sample file format only<br>
                        • Do not change column names, sequence, or structure<br>
                        • Fill only the required data fields<br>
                        • Save the file as <b>Excel 97–2003 Workbook (*.xls)</b><br>
                        • Do not upload <b>.xlsx</b>, renamed files, or corrupted files<br>
                    </div>

                    <!-- Sample Download -->
                    <div class="mb-3 text-center">
                        <a href="virtual_account_bulk.xls" class="btn btn-link fw-bold">
                            ⬇ Download Sample Excel
                        </a>
                    </div>

                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-dismiss="modal">
                    Cancel
                </button>

                <button type="button" class="btn btn-primary px-4" id="bulk_submit">
                    <i class="fas fa-upload mr-1"></i> Upload
                </button>
            </div>

        </div>
    </div>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    // All Activity
    var sub_sub_module2 = "My Virtual Account Addition";
    var module_dtls = "master_fin/virtual_account_addition/my_virtual_account.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";
    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'my_virtual_account_addition_' + tab + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                if ($(this).hasClass('select2')) {
                    $(this).val(storedVal).trigger('change');
                } else {
                    $(this).val(storedVal);
                }
            }
        });
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'my_virtual_account_addition_' + tab;
        var currentPage = sessionStorage.getItem(page_current) || 0;
        load_data(currentPage, 0);

        $('#from_date').on('change', function() {
            $('#to_date').attr('min', $(this).val());
        });
        $('#to_date').on('change', function() {
            $('#from_date').attr('max', $(this).val());
        });
        $(".fields").on('change keyup', function() {
            const id = $(this).attr('id');
            const val = $(this).val();
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'my_virtual_account_addition_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<!-- Load data -->
<script src="<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Common_JS/function.js"></script>
<script>
    // Global Query 
    var tab = '';
    var globalQuery = '';
    var pageName = 'My_Virtual_Account_Addition';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'my_virtual_account_addition_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var subtype = $('#subtype').val();
        var benenm = $('#benenm').val();
        var accnm = $('#accnm').val();
        var account_no = $('#account_no').val();
        var bnknm = $('#bnknm').val();
        var branchnm = $('#branchnm').val();
        var ifsc = $('#ifsc').val();
        var cifno = $('#cifno').val();
        var virtual_accunt = $('#virtual_accunt').val();
        var blkImport = $('#blkImport').val();
        var search = $('#search').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += ` AND DATE(x.creation_on) BETWEEN '${from_date}' AND '${to_date}'`;
        }

        query += addFilter('x.req_no', req_no);
        query += addFilter('x.subtype', subtype);
        query += addFilter('x.beneficiary_nm', benenm);
        query += addFilter('x.accnm', accnm);
        query += addFilter('x.acc_num', account_no);
        query += addFilter('x.account_no', virtual_accunt);
        query += addFilter('x.import_type', blkImport);
        query += addFilter("(CASE WHEN x.acc_typ = 1 THEN b.bnkname WHEN x.acc_typ = 2 THEN wc.bnkname ELSE '' END)", bnknm);
        query += addFilter("(CASE WHEN x.acc_typ = 1 THEN b.branch WHEN x.acc_typ = 2 THEN wc.bnkbranchnm ELSE '' END)", branchnm);
        query += addFilter("(CASE WHEN x.acc_typ = 1 THEN b.ifsc WHEN x.acc_typ = 2 THEN wc.ifsc ELSE '' END)", ifsc);
        query += addFilter("(CASE WHEN x.acc_typ = 1 THEN b.cifno ELSE '' END)", cifno);

        if (search !== '') {

            const bulkSearch = bulkSearching(search);
            const isYesNo = ['yes', 'no'].includes(search.toLowerCase());

            query += ` AND (x.req_no LIKE '%${search}%' OR y.subtypenm LIKE '%${search}%' OR x.beneficiary_nm LIKE '%${search}%' OR (CASE WHEN x.acc_typ = 1 THEN 'Bank Account' WHEN x.acc_typ = 2 THEN 'Working Capital' ELSE '' END) LIKE '%${search}%' OR z.accnm LIKE '%${search}%' OR x.acc_num LIKE '%${search}%' OR (CASE WHEN x.acc_typ = 1 THEN b.bnkname WHEN x.acc_typ = 2 THEN wc.bnkname ELSE '' END) LIKE '%${search}%' OR (CASE WHEN x.acc_typ = 1 THEN b.branch WHEN x.acc_typ = 2 THEN wc.bnkbranchnm ELSE '' END) LIKE '%${search}%' OR (CASE WHEN x.acc_typ = 1 THEN b.ifsc WHEN x.acc_typ = 2 THEN wc.ifsc ELSE '' END) LIKE '%${search}%' OR (CASE WHEN x.acc_typ = 1 THEN b.cifno ELSE '' END) LIKE '%${search}%' OR x.account_no LIKE '%${search}%' OR m.fullname LIKE '%${search}%' OR DATE_FORMAT(x.creation_on, '%d-%m-%Y %H:%i:%s') LIKE '%${search}%' OR DATE_FORMAT(x.creation_on, '%d-%m-%Y') LIKE '%${search}%' ${isYesNo ? ` OR x.import_type = ${bulkSearch}` : ''})`;
        }

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").data('field');
        descsortfield = $(".desc").data('field');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field) {
            query += sorting(field);
        }

        query += sortby;
        globalQuery = query;
        // console.log(query)

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/get_virtual_account.php",
            method: "POST",
            data: {
                query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start,
                tab : tab
            },

            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },

            success: function(data) {
                var obj = jQuery.parseJSON(data);

                if (
                    (typeof obj === 'object' && obj.status == 'session_expired') ||
                    (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                ) {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }

                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                applyColumnVisibility();
            }
        });
    }

    const excel_url = "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/virtual_account_excel.php";
    const excel_name = 'my_virtual_account_addition' + '_excel_' + Date.now() + '.csv';
    const allExcel_name = 'my_virtual_account_addition' + '_allexcel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/virtual_account_pdf.php";
</script>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Common_JS/filter.js"></script>