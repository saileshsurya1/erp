<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once('fetch_creditors.php');
$sessionid  = $_SESSION['ERP_SESS_ID'];
$type_value = $_GET['type'];
$type_text  = getBlockingType($type_value);
$tab        = $_POST['tab'] ?? 'all';
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apv_status = 1 THEN id END) AS approve_rows,
        COUNT(CASE WHEN apv_status = 4 THEN id END) AS hold_rows,
        COUNT(CASE WHEN apv_status = 3 THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apv_status in(0,2) THEN id END) AS pending_rows,
        COUNT(CASE WHEN apv_status = 6 THEN id END) AS reject_rows
    FROM fin_creditor_blocking
    WHERE created_by = '$sessionid' AND blk_unblk_type ='$type_value'");

$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_my_creditor_blocking']);
    exit;
}
?>
<title>My Creditor <?= $type_text ?> : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-6 pull-left px-2">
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
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-2">
                            <h4 class="fw-bolder m-0 pt-1">My Creditor <?= $type_text ?></h4>
                            <marquee>
                                <p class="mb-0 text-danger">My Creditor <?= $type_text ?> My Creditor <?= $type_text ?></p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-4 panel-title pull-right p-0">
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
                                <a href="add_creditor_blocking.php?type=<?= base64_encode($type_value); ?>" class="btn btn-primary btn-xs fw-bolder">Raise</a>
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
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control fields"
                                                            id="from_date" title="From Date"
                                                            onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control fields"
                                                            id="to_date" title="To Date" onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="requestNo" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Request No</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT req_no FROM `fin_creditor_blocking` where created_by = '$sessionid' AND blk_unblk_type ='$type_value' ORDER BY id ASC");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->req_no . "'>" . $row->req_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="type" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Type</option>
                                                            <?php
                                                            $type_query = mysqli_query($con, "SELECT DISTINCT x.type,f.subtypenm FROM `fin_creditor_blocking` x JOIN fin_grouping_subtype f on f.id = x.type where x.created_by = '$sessionid' AND x.blk_unblk_type ='$type_value' ORDER BY f.subtypenm ASC");
                                                            while ($row = mysqli_fetch_object($type_query)) {
                                                                echo "<option value='" . $row->type . "'>" . $row->subtypenm . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="comp_name" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Comapeny Name</option>
                                                            <?php
                                                            $comp_query = mysqli_query($con, "SELECT DISTINCT CASE WHEN g.lnkwith = 'prj_supplier' THEN s.supplier_name WHEN g.lnkwith = 'prj_vendor' THEN v.vendor_name WHEN g.lnkwith = 'prj_transport' THEN t.transport_name WHEN g.lnkwith = 'prj_creditor' THEN c.companynm ELSE NULL END AS company_name , CASE WHEN g.lnkwith = 'prj_supplier' THEN s.sup_tin_no WHEN g.lnkwith = 'prj_vendor' THEN v.tin_no WHEN g.lnkwith = 'prj_transport' THEN t.gstin WHEN g.lnkwith = 'prj_creditor' THEN c.gstin ELSE NULL END AS gstin_number , CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_pan WHEN 'prj_vendor' THEN v.vendor_pan WHEN 'prj_transport' THEN t.pan WHEN 'prj_creditor' THEN c.pan ELSE NULL END AS pan, CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_tan WHEN 'prj_vendor' THEN v.vendor_tan WHEN 'prj_transport' THEN t.tsnprt_tan WHEN 'prj_creditor' THEN c.tan ELSE NULL END AS tan FROM fin_creditor_blocking x JOIN mstr_emp m ON m.id = x.created_by JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN prj_supplier s ON s.id = x.parent_id AND g.lnkwith = 'prj_supplier' LEFT JOIN prj_vendor v ON v.id = x.parent_id AND g.lnkwith = 'prj_vendor' LEFT JOIN prj_transport t ON t.id = x.parent_id AND g.lnkwith = 'prj_transport' LEFT JOIN prj_creditor c ON c.id = x.parent_id AND g.lnkwith = 'prj_creditor' WHERE x.created_by = '$sessionid' AND x.blk_unblk_type = '$type_value' ORDER BY company_name ASC");
                                                            while ($row = mysqli_fetch_object($comp_query)) {
                                                                $pan_tan     = !empty($row->pan) ? $row->pan : $row->tan;
                                                                $pan_tnatype = !empty($row->pan) ? 'PAN' : (!empty($row->tan) ? 'TAN' : '');
                                                                $details = [];
                                                                if (!empty($row->gstin_number)) {
                                                                    $details[] = "GSTIN/UIN : {$row->gstin_number}";
                                                                }

                                                                if (!empty($pan_tan)) {
                                                                    $details[] = "{$pan_tnatype} : {$pan_tan}";
                                                                }

                                                                // Final display name
                                                                $display_name = $row->company_name;
                                                                if (!empty($details)) {
                                                                    $display_name .= " (" . implode(', ', $details) . ")";
                                                                }
                                                                echo "<option value='" . htmlspecialchars($row->company_name) . "'>"
                                                                    . htmlspecialchars($display_name) .
                                                                    "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="primary_cont" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select Primary Contact</option>
                                                            <?php
                                                            $pmcont_query = mysqli_query($con, "SELECT DISTINCT CASE  WHEN g.lnkwith = 'prj_supplier'  THEN s.contact_person WHEN g.lnkwith = 'prj_vendor' THEN v.contact_name WHEN g.lnkwith = 'prj_transport' THEN t.transport_person WHEN g.lnkwith = 'prj_creditor'  THEN c.prmcontact ELSE NULL END AS contact_person FROM fin_creditor_blocking x JOIN mstr_emp m ON m.id = x.created_by JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN prj_supplier s ON s.id = x.parent_id AND g.lnkwith = 'prj_supplier' LEFT JOIN prj_vendor v ON v.id = x.parent_id AND g.lnkwith = 'prj_vendor' LEFT JOIN prj_transport t ON t.id = x.parent_id AND g.lnkwith = 'prj_transport' LEFT JOIN prj_creditor c ON c.id = x.parent_id AND g.lnkwith = 'prj_creditor' WHERE x.created_by = '$sessionid' AND x.blk_unblk_type = '$type_value' ORDER BY contact_person ASC");
                                                            while ($row = mysqli_fetch_object($pmcont_query)) {
                                                                if (!empty($row->contact_person)) {
                                                                    echo "<option value='" . $row->contact_person . "'>" . $row->contact_person . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="workph" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Work Phone</option>
                                                            <?php
                                                            $workph_query = mysqli_query($con, "SELECT DISTINCT CASE WHEN g.lnkwith = 'prj_supplier' THEN s.supplier_contact WHEN g.lnkwith = 'prj_vendor' THEN v.vendor_contact WHEN g.lnkwith = 'prj_transport' THEN t.transport_contact WHEN g.lnkwith = 'prj_creditor' THEN c.workph ELSE NULL END AS contact_number FROM fin_creditor_blocking x JOIN mstr_emp m ON m.id = x.created_by JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN prj_supplier s ON s.id = x.parent_id AND g.lnkwith = 'prj_supplier' LEFT JOIN prj_vendor v ON v.id = x.parent_id AND g.lnkwith = 'prj_vendor' LEFT JOIN prj_transport t ON t.id = x.parent_id AND g.lnkwith = 'prj_transport' LEFT JOIN prj_creditor c ON c.id = x.parent_id AND g.lnkwith = 'prj_creditor' WHERE x.created_by = '$sessionid' AND x.blk_unblk_type = '$type_value' ORDER BY contact_number ASC");
                                                            while ($row = mysqli_fetch_object($workph_query)) {
                                                                if (!empty($row->contact_number)) {
                                                                    echo "<option value='" . $row->contact_number . "'>" . $row->contact_number . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="gst_treat" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select GST Treatment</option>
                                                            <?php
                                                            $workph_query = mysqli_query($con, "SELECT DISTINCT CASE WHEN g.lnkwith = 'prj_supplier' THEN s.gsttreat WHEN g.lnkwith = 'prj_vendor' THEN v.gsttreat WHEN g.lnkwith = 'prj_transport' THEN t.gsttreat WHEN g.lnkwith = 'prj_creditor' THEN c.gsttreat ELSE NULL END AS gst_treatment FROM fin_creditor_blocking x JOIN mstr_emp m ON m.id = x.created_by JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN prj_supplier s ON s.id = x.parent_id AND g.lnkwith = 'prj_supplier' LEFT JOIN prj_vendor v ON v.id = x.parent_id AND g.lnkwith = 'prj_vendor' LEFT JOIN prj_transport t ON t.id = x.parent_id AND g.lnkwith = 'prj_transport' LEFT JOIN prj_creditor c ON c.id = x.parent_id AND g.lnkwith = 'prj_creditor' WHERE x.created_by = '$sessionid' AND x.blk_unblk_type ='$type_value' ORDER BY gst_treatment ASC");
                                                            while ($row = mysqli_fetch_object($workph_query)) {
                                                                if (!empty($row->gst_treatment)) {
                                                                    echo "<option value='" . $row->gst_treatment . "'>" . $row->gst_treatment . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="gstin" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select GSTIN / UIN</option>
                                                            <?php
                                                            $workph_query = mysqli_query($con, "SELECT DISTINCT CASE WHEN g.lnkwith = 'prj_supplier' THEN s.sup_tin_no WHEN g.lnkwith = 'prj_vendor' THEN v.tin_no WHEN g.lnkwith = 'prj_transport' THEN t.gstin WHEN g.lnkwith = 'prj_creditor' THEN c.gstin ELSE NULL END AS gstin_number FROM fin_creditor_blocking x JOIN mstr_emp m ON m.id = x.created_by JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN prj_supplier s ON s.id = x.parent_id AND g.lnkwith = 'prj_supplier' LEFT JOIN prj_vendor v ON v.id = x.parent_id AND g.lnkwith = 'prj_vendor' LEFT JOIN prj_transport t ON t.id = x.parent_id AND g.lnkwith = 'prj_transport' LEFT JOIN prj_creditor c ON c.id = x.parent_id AND g.lnkwith = 'prj_creditor' WHERE x.created_by = '$sessionid' AND x.blk_unblk_type ='$type_value' ORDER BY gstin_number ASC");
                                                            while ($row = mysqli_fetch_object($workph_query)) {
                                                                if (!empty($row->gstin_number)) {
                                                                    echo "<option value='" . $row->gstin_number . "'>" . $row->gstin_number . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="pan_tan" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select PAN / TAN</option>

                                                            <?php
                                                            $workph_query = mysqli_query($con, "SELECT DISTINCT CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_pan WHEN 'prj_vendor' THEN v.vendor_pan WHEN 'prj_transport' THEN t.pan WHEN 'prj_creditor' THEN c.pan ELSE NULL END AS pan, CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_tan WHEN 'prj_vendor' THEN v.vendor_tan WHEN 'prj_transport' THEN t.tsnprt_tan WHEN 'prj_creditor' THEN c.tan ELSE NULL END AS tan FROM fin_creditor_blocking x JOIN mstr_emp m ON m.id = x.created_by JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN prj_supplier s ON s.id = x.parent_id AND g.lnkwith = 'prj_supplier' LEFT JOIN prj_vendor v ON v.id = x.parent_id AND g.lnkwith = 'prj_vendor' LEFT JOIN prj_transport t ON t.id = x.parent_id AND g.lnkwith = 'prj_transport' LEFT JOIN prj_creditor c ON c.id = x.parent_id AND g.lnkwith = 'prj_creditor' WHERE x.created_by = '$sessionid' AND x.blk_unblk_type ='$type_value'");

                                                            while ($row = mysqli_fetch_object($workph_query)) {

                                                                if (!empty($row->pan)) {
                                                                    echo "<option value='{$row->pan}'>PAN : {$row->pan}</option>";
                                                                }

                                                                if (!empty($row->tan)) {
                                                                    echo "<option value='{$row->tan}'>TAN : {$row->tan}</option>";
                                                                }
                                                            }
                                                            ?>

                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control fields" onkeyup="load_data()">
                                                        <span class="input-group-btn">
                                                            <a class="btn btn-primary"><i
                                                                    class="fa-solid fa-magnifying-glass"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-3">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_my_creditor_blocking'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_my_creditor_blocking'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_my_creditor_blocking'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_my_creditor_blocking'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_my_creditor_blocking'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_my_creditor_blocking'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-4">
                                                    <div class="pull-right">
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
                                                    <th class="text-center sorting" id="sl_no">Sl No.</th>
                                                    <th class="text-center sorting" id="req_no">Request No</th>
                                                    <th class="text-center sorting" id="Type">Type</th>
                                                    <th class="text-center sorting" id="cmpny_name">Company Name</th>
                                                    <th class="text-center sorting" id="pm_cont">Contact Person</th>
                                                    <th class="text-center sorting" id="wrkphone">Work Phone</th>
                                                    <th class="text-center sorting" id="gsttrmnt">GST Treatment</th>
                                                    <th class="text-center sorting" id="gstinn">GSTIN / UIN</th>
                                                    <th class="text-center sorting" id="pan_tan">PAN / TAN</th>
                                                    <th class="text-center sorting" id="fullname">Created By</th>
                                                    <th class="text-center sorting" id="crtd_on">Created On</th>
                                                    <th class="text-center sorting" id="stus">Status</th>
                                                    <th class="text-center sorting" id="stus_dtls">Status Details</th>
                                                    <th class="text-center sorting" id="stg_mrk">Stage Remark</th>
                                                    <th class="text-center sorting" id="oprtns">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT x.id ,x.blk_unblk_type , x.req_no , x.created_by , x.stage_no , x.apv_status , x.org_id , x.prj_id , x.subprj_id, g.subtypenm AS subtype_name, x.attmt, x.created_on, m.fullname AS created_by_name, CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_name WHEN 'prj_vendor' THEN v.vendor_name WHEN 'prj_transport' THEN t.transport_name WHEN 'prj_creditor' THEN c.companynm ELSE NULL END AS company_name, CASE g.lnkwith WHEN 'prj_supplier' THEN s.contact_person WHEN 'prj_vendor' THEN v.contact_name WHEN 'prj_transport' THEN t.transport_person WHEN 'prj_creditor' THEN c.prmcontact ELSE NULL END AS contact_person, CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_contact WHEN 'prj_vendor' THEN v.vendor_contact WHEN 'prj_transport' THEN t.transport_contact WHEN 'prj_creditor' THEN c.workph ELSE NULL END AS contact_number, CASE g.lnkwith WHEN 'prj_supplier' THEN s.gsttreat WHEN 'prj_vendor' THEN v.gsttreat WHEN 'prj_transport' THEN t.gsttreat WHEN 'prj_creditor' THEN c.gsttreat ELSE NULL END AS gst_treatment, CASE g.lnkwith WHEN 'prj_supplier' THEN s.sup_tin_no WHEN 'prj_vendor' THEN v.tin_no WHEN 'prj_transport' THEN t.gstin WHEN 'prj_creditor' THEN c.gstin ELSE NULL END AS gstin_number , CASE g.lnkwith WHEN 'prj_supplier' THEN s.status WHEN 'prj_vendor' THEN v.status WHEN 'prj_transport' THEN t.status WHEN 'prj_creditor' THEN c.status ELSE NULL END AS all_status, CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_pan WHEN 'prj_vendor' THEN v.vendor_pan WHEN 'prj_transport' THEN t.pan WHEN 'prj_creditor' THEN c.pan ELSE NULL END AS pan , CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_tan WHEN 'prj_vendor' THEN v.vendor_tan WHEN 'prj_transport' THEN t.tsnprt_tan WHEN 'prj_creditor' THEN c.tan ELSE NULL END AS tan FROM fin_creditor_blocking x LEFT JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN prj_supplier s ON s.id = x.parent_id LEFT JOIN prj_vendor v ON v.id = x.parent_id LEFT JOIN prj_transport t ON t.id = x.parent_id LEFT JOIN prj_creditor c ON c.id = x.parent_id WHERE x.blk_unblk_type ='$type_value' AND x.created_by = '$sessionid'";
                                                $queries = [
                                                    'pending'  => " AND x.apv_status in (0,2)",
                                                    'approved' => " AND x.apv_status = '1'",
                                                    'hold'     => " AND x.apv_status = '4'",
                                                    'recheck'  => " AND x.apv_status = '3'",
                                                    'reject'   => " AND x.apv_status = '6'"
                                                ];
                                                if (isset($queries[$tab])) {
                                                    $query .= $queries[$tab];
                                                } else {
                                                    $statusResult = mysqli_query($con, "SELECT DISTINCT apv_status FROM fin_creditor_blocking");
                                                    $statusList = [];

                                                    while ($row = mysqli_fetch_object($statusResult)) {
                                                        $statusList[] = $row->apv_status;
                                                    }

                                                    if (!empty($statusList)) {
                                                        $inClause = implode(',', $statusList);
                                                        $query .= " AND x.apv_status IN ($inClause)";
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                        <div id="rows_count"></div>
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
<!-- PAN/TAN Modal -->
<?php require_once('../../new_footer.php'); ?>
<!-- filtration and frontend session -->
<script>
    // For Filtration Start GET ALL COLUMN NAMES
    let th = $('#listing_tableID1 th').map(function() {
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

    function saveVisibleColumns() {
        let visible = $('.table_column_filter .toggles :checkbox:checked').map(function() {
            return $(this).val();
        }).get();

        sessionStorage.setItem('visibleColumns', JSON.stringify(visible));
    }

    function applyColumnVisibility() {
        let savedColumns = JSON.parse(sessionStorage.getItem('visibleColumns') || 'null');
        if (!savedColumns) return;
        savedColumns = savedColumns.filter(col => col !== "all");

        let th = $('#listing_tableID1 th').map(function() {
            return $(this).text().trim();
        }).get();

        th.forEach(function(columnName, index) {
            let isVisible = savedColumns.includes(columnName);
            $('#listing_tableID1 td:nth-child(' + (index + 1) + '), #listing_tableID1 th:nth-child(' + (index + 1) + ')')
                .toggle(isVisible);
            $('.table_column_filter .toggles :checkbox[value="' + columnName + '"]').prop('checked', isVisible);
        });
        if (savedColumns.length === th.length) {
            $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', true);
        } else {
            $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', false);
        }
    }

    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
    $('.table_column_filter .toggles :checkbox').prop('checked', true);
    let $form = $('.table_column_filter .toggles :checkbox');

    function toggleColumn(event) {
        let value = event.target.value;
        let status = event.target.checked;
        // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
        if (value == 'all') {
            if (status) {
                $('#listing_tableID1 td, #listing_tableID1 th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
                $('#listing_tableID1 td, #listing_tableID1 th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_tableID1 td, #listing_tableID1 th').toggle(status);
        } else {
            $('#listing_tableID1 td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID1 th:nth-child(' + (th
                .indexOf(
                    value) + 1) + ')').toggle();
        }
        saveVisibleColumns();
    }
    $form.on('change', toggleColumn);
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    $(document).on("click", function(event) {
        var trigger = $(".table_filtericon");
        var panel = $(".table_column_filter");
        if (!trigger.is(event.target) && trigger.has(event.target).length === 0 &&
            !panel.is(event.target) && panel.has(event.target).length === 0) {
            panel.removeClass("open");
        }
    });
    applyColumnVisibility();
    // End
    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'my_creditor_blocking_' + tab + '_' + id;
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
        var page_current = 'my_creditor_blocking_' + tab;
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
            const key = 'my_creditor_blocking_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<!-- Load data -->
<script>
    // Global Query 
    var globalQuery = '';
    var pageName = 'My_Creditor_Blocking';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'my_creditor_blocking_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var type = $('#type').val();
        var comp_name = $('#comp_name').val();
        var pm_cont = $('#primary_cont').val();
        var workph = $('#workph').val();
        var gst_treat = $('#gst_treat').val();
        var gstin = $('#gstin').val();
        var pan_tan = $('#pan_tan').val();
        var search = $('#search').val().trim();

        const selectMap = {
            comp_name: ` AND (CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_name WHEN 'prj_vendor' THEN v.vendor_name WHEN 'prj_transport' THEN t.transport_name WHEN 'prj_creditor' THEN c.companynm ELSE NULL END) =`,

            pm_cont: ` AND (CASE g.lnkwith WHEN 'prj_supplier' THEN s.contact_person WHEN 'prj_vendor' THEN v.contact_name WHEN 'prj_transport' THEN t.transport_person WHEN 'prj_creditor' THEN c.prmcontact ELSE NULL END) =`,

            workph: ` AND (CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_contact WHEN 'prj_vendor' THEN v.vendor_contact WHEN 'prj_transport' THEN t.transport_contact WHEN 'prj_creditor' THEN c.workph ELSE NULL END) =`,

            gst_treat: ` AND (CASE g.lnkwith WHEN 'prj_supplier' THEN s.gsttreat WHEN 'prj_vendor' THEN v.gsttreat WHEN 'prj_transport' THEN t.gsttreat WHEN 'prj_creditor' THEN c.gsttreat ELSE NULL END) =`,

            gstin: ` AND (CASE g.lnkwith WHEN 'prj_supplier' THEN s.sup_tin_no WHEN 'prj_vendor' THEN v.tin_no WHEN 'prj_transport' THEN t.gstin WHEN 'prj_creditor' THEN c.gstin ELSE NULL END) =`,

            pan_tan: ` AND (CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_pan WHEN 'prj_vendor' THEN v.vendor_pan WHEN 'prj_transport' THEN t.pan WHEN 'prj_creditor' THEN c.pan END = VALUE OR CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_tan WHEN 'prj_vendor' THEN v.vendor_tan WHEN 'prj_transport' THEN t.tsnprt_tan WHEN 'prj_creditor' THEN c.tan END = VALUE)`
        };
        const searchMap = {
            comp_name: `CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_name WHEN 'prj_vendor' THEN v.vendor_name WHEN 'prj_transport' THEN t.transport_name WHEN 'prj_creditor' THEN c.companynm ELSE NULL END`,

            pm_cont: `CASE g.lnkwith WHEN 'prj_supplier' THEN s.contact_person WHEN 'prj_vendor' THEN v.contact_name WHEN 'prj_transport' THEN t.transport_person WHEN 'prj_creditor' THEN c.prmcontact ELSE NULL END`,

            workph: `CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_contact WHEN 'prj_vendor' THEN v.vendor_contact WHEN 'prj_transport' THEN t.transport_contact WHEN 'prj_creditor' THEN c.workph ELSE NULL END`,

            gst_treat: `CASE g.lnkwith WHEN 'prj_supplier' THEN s.gsttreat WHEN 'prj_vendor' THEN v.gsttreat WHEN 'prj_transport' THEN t.gsttreat WHEN 'prj_creditor' THEN c.gsttreat ELSE NULL END`,

            gstin: `CASE g.lnkwith WHEN 'prj_supplier' THEN s.sup_tin_no WHEN 'prj_vendor' THEN v.tin_no WHEN 'prj_transport' THEN t.gstin WHEN 'prj_creditor' THEN c.gstin ELSE NULL END`,

            pan: `CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_pan  WHEN 'prj_vendor' THEN v.vendor_pan WHEN 'prj_transport' THEN t.pan WHEN 'prj_creditor' THEN c.pan END`,

            tan: `CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_tan WHEN 'prj_vendor' THEN v.vendor_tan WHEN 'prj_transport' THEN t.tsnprt_tan WHEN 'prj_creditor' THEN c.tan END`
        };


        if (from_date !== '' && to_date !== '') {
            query += ` AND DATE(x.created_on) BETWEEN '${from_date}' AND '${to_date}'`;
        }
        if (req_no !== '') {
            query += ` AND x.req_no = '${req_no}'`;
        }
        if (type !== '') {
            query += ` AND x.type = '${type}'`;
        }
        if (comp_name !== '') {
            query += selectMap.comp_name + `'${comp_name}'`;
        }
        if (pm_cont !== '') {
            query += selectMap.pm_cont + `'${pm_cont}'`;
        }
        if (workph !== '') {
            query += selectMap.workph + `'${workph}'`;
        }
        if (gst_treat !== '') {
            query += selectMap.gst_treat + `'${gst_treat}'`;
        }
        if (gstin !== '') {
            query += selectMap.gstin + `'${gstin}'`;
        }
        if (pan_tan !== '') {
            query += selectMap.pan_tan.replaceAll('VALUE', `'${pan_tan}'`);
        }
        if (search !== '') {
            query += ` AND ( x.req_no LIKE '%${search}%' OR g.subtypenm LIKE '%${search}%' OR ${searchMap.comp_name} LIKE '%${search}%' OR ${searchMap.pm_cont} LIKE '%${search}%' OR ${searchMap.workph} LIKE '%${search}%' OR ${searchMap.gst_treat} LIKE '%${search}%' OR ${searchMap.gstin} LIKE '%${search}%' OR ${searchMap.pan} LIKE '%${search}%' OR ${searchMap.tan} LIKE '%${search}%' OR m.fullname LIKE '%${search}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%${search}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%${search}%')`;
        }


        var ascsortfield, ascsortfield, sortby, field = '';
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
        if (field) {
            const orderBy = {
                type: " ORDER BY g.subtypenm ",

                cmpny_name: ` ORDER BY ( CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_name WHEN 'prj_vendor' THEN v.vendor_name WHEN 'prj_transport' THEN t.transport_name WHEN 'prj_creditor' THEN c.companynm ELSE NULL END )`,

                pm_cont: ` ORDER BY (CASE g.lnkwith WHEN 'prj_supplier' THEN s.contact_person WHEN 'prj_vendor' THEN v.contact_name WHEN 'prj_transport' THEN t.transport_person WHEN 'prj_creditor' THEN c.prmcontact ELSE NULL END)`,

                wrkphone: ` ORDER BY (CASE g.lnkwith WHEN 'prj_supplier' THEN s.supplier_contact WHEN 'prj_vendor' THEN v.vendor_contact WHEN 'prj_transport' THEN t.transport_contact WHEN 'prj_creditor' THEN c.workph ELSE NULL END)`,

                gsttrmnt: ` ORDER BY (CASE g.lnkwith WHEN 'prj_supplier' THEN s.gsttreat WHEN 'prj_vendor' THEN v.gsttreat WHEN 'prj_transport' THEN t.gsttreat WHEN 'prj_creditor' THEN c.gsttreat ELSE NULL END)`,

                gstinn: ` ORDER BY (CASE g.lnkwith WHEN 'prj_supplier' THEN s.sup_tin_no WHEN 'prj_vendor' THEN v.tin_no WHEN 'prj_transport' THEN t.gstin WHEN 'prj_creditor' THEN c.gstin ELSE NULL END)`,

                fullname: " ORDER BY m.fullname ",

                crtd_on: " ORDER BY x.created_on "
            };
            query += orderBy[field] ?? " ORDER BY x.id ";
        }

        query += sortby;
        globalQuery = query;
        // alert(query)
        // console.log(query);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blocking/get_creditor_blocking.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start,
                type: '<?php echo $type_value; ?>'
            },
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                applyColumnVisibility();
            }
        })
    }
</script>
<!-- Function code -->
<script>
    // For Pagination Santosh 10/07/2025
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $('#listing_tableID1 th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    function tabType(tab) {
        const $form = $('<form>', {
            action: 'my_creditor_blocking.php?type=<?= $type_value ?>',
            method: 'POST'
        });
        $('<input>', {
            type: 'hidden',
            name: 'tab',
            value: tab
        }).appendTo($form);

        $('body').append($form);
        $form.submit();
    }

    $("#reset").click(function() {
        sessionStorage.clear();
        $.post(window.location.href, {
            reset: 1
        }, function() {
            const baseUrl = window.location.origin + window.location.pathname;
            window.location.href = baseUrl + '?type=<?= $type_value; ?>';
        });
    });
</script>
<!-- pdf excel & all excel -->
<script>
    var type = "<?= $type_value ?>";
    var type_text = "<?= $type_text ?>";

    function downloadexcel() {
        const query = globalQuery;
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blocking/creditor_blocking_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pageName,
                type: type,
                type_text: type_text
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'creditor_' + type_text.toLowerCase() + '_excel_' + Date.now() + '.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadexcel_all() {
        const query = globalQuery;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blocking/creditor_blocking_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pageName,
                type: type,
                type_text: type_text,
                excelType: 'allExcel'
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'creditor_' + type_text.toLowerCase() + '_allexcel_' + Date.now() + '.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        const query = globalQuery;

        const $form = $('<form>', {
            action: 'creditor_blocking_pdf.php',
            method: 'POST',
            target: '_blank'
        });

        $('<input>', {
            type: 'hidden',
            name: 'query',
            value: query
        }).appendTo($form);

        $('<input>', {
            type: 'hidden',
            name: 'pageName',
            value: pageName
        }).appendTo($form);

        $('<input>', {
            type: 'hidden',
            name: 'type',
            value: type
        }).appendTo($form);

        $('<input>', {
            type: 'hidden',
            name: 'typeText',
            value: type_text
        }).appendTo($form);

        $('body').append($form);
        $form.submit();
        $form.remove();
    }
</script>