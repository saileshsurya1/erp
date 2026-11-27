<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');


$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_lcasgn";
$histrytable = "fin_lcasgn_aprv";
$dtlstable = "fin_lcasgn_aprv";
$status = "aprv_status";
$stage = "current_stage";
$created_by = "created_by";
$tblid = 'id';
$dtlsrefidcol = "fin_lcasgn_id";
$dtlsstatuscol = "aprv_status";
$dtlsapprovercol = "aprver_id";
$url = "finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38";
$menuid = getMenuById($con, $url);
$emp_id = $sessionid;
$amntfield = "totalinvcamnt";
$stageColNmHistory = "stage_no";
$orgnist = "orgid";
$sub_prj_id = "spr_id";
$group_id = "group_id";
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prj_id, $created_by, $histrytable, '', '', $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnist, $group_id);

if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>

<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<link rel="stylesheet" href="table_style_newDesign.css">
<?php $ttype = $_GET['tab_t'];
// echo "<script>alert('$ttype');</script>";
?>
<title>My LC Assigment List : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <?php

                                if ($ttype == 'myreq' || $ttype == '') {
                                    $tabrl = 'active';
                                } else {
                                    $tabrl = '';
                                }
                                if ($ttype == 'myrech') {
                                    $tablivel = 'active';
                                } else {
                                    $tablivel = '';
                                }
                                if ($ttype == 'myhold') {
                                    $tablhld = 'active';
                                } else {
                                    $tablhld = '';
                                }
                                if ($ttype == 'reject') {
                                    $tablrjct = 'active';
                                } else {
                                    $tablrjct = '';
                                }
                                if ($ttype == 'approved') {
                                    $tablAprvd = 'active';
                                } else {
                                    $tablAprvd = '';
                                }

                                $all_list = mysqli_query($con, "SELECT COUNT(id) AS allcount FROM `fin_lcasgn` WHERE `status`='1' ");
                                $resultsp1 = mysqli_fetch_object($all_list);

                                $my_request_list = mysqli_query($con, "SELECT COUNT(id) AS myreqcount FROM fin_lcasgn WHERE status='1' AND created_by='" . $sessionid . "' ");
                                $resultsp2 = mysqli_fetch_object($my_request_list);

                                $recheck_list = mysqli_query($con, "SELECT COUNT(id) AS myrchcount FROM fin_lcasgn WHERE status='1' AND created_by='" . $sessionid . "' AND aprv_status = '3' ");
                                $resultsp = mysqli_fetch_object($recheck_list);

                                $approved_list = mysqli_query($con, "SELECT COUNT(id) AS approved FROM fin_lcasgn WHERE status='1' AND aprv_status='1' AND created_by='" . $sessionid . "' ");
                                $resultsp3 = mysqli_fetch_object($approved_list);

                                $reject_list = mysqli_query($con, "SELECT COUNT(id) AS reject FROM fin_lcasgn WHERE status='1' AND aprv_status='6' AND created_by='" . $sessionid . "' ");
                                $resultsp4 = mysqli_fetch_object($reject_list);

                                $hold_list = mysqli_query($con, "SELECT COUNT(x.id) AS myrchHold FROM fin_lcasgn x LEFT JOIN fin_lcasgn_aprv as h ON x.id = h.fin_lcasgn_id WHERE h.aprv_status = '4' AND x.aprv_status= '4' AND h.aprver_id ='" . $sessionid . " ' AND created_by='" . $sessionid . "'");
                                $resultsp5 = mysqli_fetch_object($hold_list);
                                ?>

                                <!--<li class="<?php echo $altb; ?>"><a href=" lcasgnlist.php">All <span class="badge badge-pill badge-primary   "> <?php echo $resultsp1->allcount; ?></span> </a></li>-->
                                <li class="<?php echo $tabrl; ?>"><a href="lcasgnlist.php?tab_t=myreq">My Request <span class="badge badge-pill badge-primary   "> <?php echo $resultsp2->myreqcount; ?></span></a></li>

                                <li class="<?php echo $tablAprvd; ?>"><a href="lcasgnlist.php?tab_t=approved">Approved<span class="badge badge-pill badge-primary   "> <?php echo $resultsp3->approved; ?></span></a></li>
                                <li class="<?php echo $tablrjct; ?>"><a href="lcasgnlist.php?tab_t=reject">Reject<span class="badge badge-pill badge-primary   "> <?php echo $resultsp4->reject; ?></span></a></li>
                                <li class="<?php echo $tablhld; ?>"><a href="lcasgnlist.php?tab_t=myhold">My Hold<span class="badge badge-pill badge-primary   "> <?php echo $resultsp5->myrchHold; ?></span></a></li>
                                <li class="<?php echo $tablivel; ?>"><a href="lcasgnlist.php?tab_t=myrech">My Recheck <span class="badge badge-pill badge-primary   "> <?php echo $resultsp->myrchcount; ?></span></a></li>
                                <!--<li class="<?php echo $tablpen38; ?>"><a href="lcasgnlist.php?tab_t=pen38"> Pendings <span class="badge badge-pill badge-primary   "> <?php echo $pcount; ?></span></a></li>-->
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">My LC Assigment List</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" onclick="load_data('', '' , 88)" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="lcasgnentry.php" class="btn btn-danger btn-xs fw-bolder">LC Assigment</a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id=" lcentrylist.php">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="form-group">
                                                            <input type="date" name="fdate" class="form-control" id="fdate" value="" placeholder="Date From" oninput="handleDateSelection()">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="form-group">
                                                            <input type="date" name="edate" class="form-control" id="todate" value="" placeholder="Date To" oninput="handleDateSelection()">

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group ">
                                                        <select name="slctorg" class="form-control select2" id="slctorg"
                                                            onChange="load_data('', 0,'')">
                                                            <option value="">Select Oraganisation</option>
                                                            <?php $slctqry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE status = 1");
                                                            while ($fetchorg = mysqli_fetch_object($slctqry)) { ?>
                                                                <option value="<?php echo $fetchorg->id; ?>">
                                                                    <?php echo $fetchorg->organisation; ?></option>
                                                            <?php } ?>

                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="rntcd" class="form-control select2" id="rntcd" onChange="load_data('', 0,'')">
                                                            <option value="">--Select Lc No--</option>
                                                            <?php
                                                            $gtrntcd = mysqli_query($con, "SELECT DISTINCT b.`lcnum`,b.`id` FROM `fin_lcasgn` a INNER JOIN `fin_lce` b ON a.lcnumid = b.id");
                                                            while ($fthrntcd = mysqli_fetch_object($gtrntcd)) {
                                                                $selected = ($fthrntcd->lcnum == $_GET['lcnum'] ? ' selected' : '');
                                                                echo '<option value="' . $fthrntcd->id . '"' . $selected . '>' . $fthrntcd->lcnum . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="purpose" class="form-control select2" id="purpose" onChange="load_data('', 0,'')">
                                                            <option value="">--Select Purpose--</option>
                                                            <option value="Supplier">Supplier</option>
                                                            <option value="Vendor">Vendor</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="splr" class="form-control select2" id="splr" onChange="load_data('', 0,'')">
                                                            <option value="">--Select Party--</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="amnt" class="form-control select2" id="amnt" onChange="load_data('', 0,'')">
                                                            <option value="">--Select Amount--</option>
                                                            <?php
                                                            $gtrntcd = mysqli_query($con, "SELECT DISTINCT a.totalinvcamnt FROM `fin_lcasgn` a WHERE a.`status` = 1");
                                                            while ($fthrntcd = mysqli_fetch_object($gtrntcd)) {
                                                                $selected = ($fthrntcd->totalinvcamnt == $_GET['totalinvcamnt'] ? ' selected' : '');
                                                                echo '<option value="' . $fthrntcd->totalinvcamnt . '"' . $selected . '>' . $fthrntcd->totalinvcamnt . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="created_by" class="form-control select2" id="created_by" onChange="load_data('', 0,'')">
                                                            <option value="">--Select Employee Name--</option>
                                                            <?php
                                                            echo getEmployeeselectOption($con);
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group input-group ">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0,'')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0,'')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-2 col-xs-5 " style="padding: 0 0 0 5px;margin: 0 0 1px 0;">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','')">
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
                                                                                    } ?>>Show All</option>

                                                        </select>
                                                    </div>
                                                </div>


                                                <div class="col-lg-7 col-md-6 col-sm-2 col-xs-4">
                                                    <a class="btn btn-bitbucket pull-left"
                                                        onclick="window.location.reload();">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>
                                                    <span class="pull-right table_filtericon"
                                                        style="width: fit-content; margin-left: auto; display: block; float:right;"
                                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive" style="max-height: 589px; margin-bottom: 6px;">
                                    <table class="table table-striped table-bordered table-hover w-100" id="LCsEntlst" style="overflow-x:auto;">
                                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                            <tr>
                                                <th class="text-center" id="sl">Sl. </th>
                                                <th class="text-center" id="lcn">LC Request No</th>
                                                <th class="text-center" id="lcn">LC Entry No</th>
                                                <th class="text-center" id="lcn">LC Discounting No</th>
                                                <th class="text-center" id="org"> Organisation</th>
                                                <th class="text-center" id="ltyp">Loan Type</th>
                                                <th class="text-center" id="bnam">Bank Name</th>
                                                <th class="text-center" id="acno">A/C No</th>
                                                <th class="text-center" id="supn">Purpose</th>
                                                <th class="text-center" id="supn">Party Name</th>
                                                <th class="text-center" id="sacna">Loan Sanction Name</th>
                                                <th class="text-center" id="rate">Request Amount</th>
                                                <th class="text-center" id="cred">Created Date</th>
                                                <th class="text-center" id="creb">Created By</th>
                                                <th class="text-center" id="creb">Payment Assignment Details</th>
                                                <th class="text-center" id="creb">Payment paid Status</th>
                                                <th class="text-center" id="sts">Status</th>
                                                <th class="text-center" id="sts">Status Details</th>
                                                <th class="text-center" id="sts">Approval Details</th>
                                                <th class="text-center" id="actn">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            // if ($ttype == '') {

                                            //     $query = "SELECT x.*,  Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, Supplier.`supplier_name`, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid`= Org.`id` LEFT JOIN `fin_lce` Lce ON (x.`lcnumid`= Lce.`id` AND x.`bnkid`=Lce.`issuebank`) LEFT JOIN `lclimitentry_type` LmtEntryType ON (Lce.`issuebank`= LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type`=LmtEntryType.`limits`) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name`= LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status`='1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid`=Supplier.`id`) LEFT JOIN `mstr_emp` Emp ON (x.`created_by`=Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status='1' GROUP BY sanc_id)  ";
                                            // }

                                            if ($ttype == 'myreq' || $ttype == '') {
                                                $query = " SELECT x.*, Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, CASE WHEN x.`purpose` = 'Supplier' THEN Supplier.`supplier_name` WHEN x.`purpose` = 'Vendor' THEN Vendor.`vendor_name` END AS party_name, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid` = Org.`id` LEFT JOIN `fin_lce` Lce ON ( x.`lcnumid` = Lce.`id` AND x.`bnkid` = Lce.`issuebank` ) LEFT JOIN `lclimitentry_type` LmtEntryType ON ( Lce.`issuebank` = LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type` = LmtEntryType.`limits` ) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name` = LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` = '1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid` = Supplier.`id` AND x.`purpose` = 'Supplier') LEFT JOIN `prj_vendor` Vendor ON (x.`splrid` = Vendor.`id` AND x.`purpose` = 'Vendor') LEFT JOIN `mstr_emp` Emp ON (x.`created_by` = Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND x.`created_by`='" . $sessionid . "' ";
                                            }

                                            if ($ttype == 'myrech') {
                                                $query = " SELECT x.*, Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, CASE WHEN x.`purpose` = 'Supplier' THEN Supplier.`supplier_name` WHEN x.`purpose` = 'Vendor' THEN Vendor.`vendor_name` END AS party_name, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid` = Org.`id` LEFT JOIN `fin_lce` Lce ON ( x.`lcnumid` = Lce.`id` AND x.`bnkid` = Lce.`issuebank` ) LEFT JOIN `lclimitentry_type` LmtEntryType ON ( Lce.`issuebank` = LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type` = LmtEntryType.`limits` ) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name` = LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` = '1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid` = Supplier.`id` AND x.`purpose` = 'Supplier') LEFT JOIN `prj_vendor` Vendor ON (x.`splrid` = Vendor.`id` AND x.`purpose` = 'Vendor') LEFT JOIN `mstr_emp` Emp ON (x.`created_by` = Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND x.`created_by`='" . $sessionid . "' AND x.aprv_status = '3'  ";
                                            }
                                            if ($ttype == 'approved') {
                                                $query = " SELECT x.*, Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, CASE WHEN x.`purpose` = 'Supplier' THEN Supplier.`supplier_name` WHEN x.`purpose` = 'Vendor' THEN Vendor.`vendor_name` END AS party_name, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid` = Org.`id` LEFT JOIN `fin_lce` Lce ON ( x.`lcnumid` = Lce.`id` AND x.`bnkid` = Lce.`issuebank` ) LEFT JOIN `lclimitentry_type` LmtEntryType ON ( Lce.`issuebank` = LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type` = LmtEntryType.`limits` ) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name` = LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` = '1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid` = Supplier.`id` AND x.`purpose` = 'Supplier') LEFT JOIN `prj_vendor` Vendor ON (x.`splrid` = Vendor.`id` AND x.`purpose` = 'Vendor') LEFT JOIN `mstr_emp` Emp ON (x.`created_by` = Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND x.aprv_status = '1' AND x.`created_by`='" . $sessionid . "' ";
                                            }
                                            if ($ttype == 'reject') {
                                                $query = " SELECT x.*, Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, CASE WHEN x.`purpose` = 'Supplier' THEN Supplier.`supplier_name` WHEN x.`purpose` = 'Vendor' THEN Vendor.`vendor_name` END AS party_name, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid` = Org.`id` LEFT JOIN `fin_lce` Lce ON ( x.`lcnumid` = Lce.`id` AND x.`bnkid` = Lce.`issuebank` ) LEFT JOIN `lclimitentry_type` LmtEntryType ON ( Lce.`issuebank` = LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type` = LmtEntryType.`limits` ) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name` = LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` = '1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid` = Supplier.`id` AND x.`purpose` = 'Supplier') LEFT JOIN `prj_vendor` Vendor ON (x.`splrid` = Vendor.`id` AND x.`purpose` = 'Vendor') LEFT JOIN `mstr_emp` Emp ON (x.`created_by` = Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND x.aprv_status = '6' AND x.`created_by`='" . $sessionid . "' ";
                                            }
                                            if ($ttype == 'myhold') {
                                                $query = " SELECT x.*, Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, CASE WHEN x.`purpose` = 'Supplier' THEN Supplier.`supplier_name` WHEN x.`purpose` = 'Vendor' THEN Vendor.`vendor_name` END AS party_name, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid` = Org.`id` LEFT JOIN `fin_lce` Lce ON ( x.`lcnumid` = Lce.`id` AND x.`bnkid` = Lce.`issuebank` ) LEFT JOIN `lclimitentry_type` LmtEntryType ON ( Lce.`issuebank` = LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type` = LmtEntryType.`limits` ) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name` = LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` = '1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid` = Supplier.`id` AND x.`purpose` = 'Supplier') LEFT JOIN `prj_vendor` Vendor ON (x.`splrid` = Vendor.`id` AND x.`purpose` = 'Vendor') LEFT JOIN `mstr_emp` Emp ON (x.`created_by` = Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND x.aprv_status = '4' AND h.aprv_status = '4' AND h.aprver_id ='" . $sessionid . " ' AND x.`created_by`='" . $sessionid . "'";
                                            }
                                            if ($ttype == 'pen38') {

                                                $stats = "(x.`aprv_status` = '0' OR x.`aprv_status` = '2')";

                                                $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
                                                $res = mysqli_query($con, $sql);
                                                $stage_details = mysqli_fetch_object($res);
                                                $stage_no = $stage_details->stage_no;
                                                $prllel_id = $stage_details->is_parallel;
                                                $min_amnt = $stage_details->min_amt;
                                                $max_amnt = $stage_details->max_amt;
                                                $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);
                                                if ($stage_no == 0) {

                                                    if ($prllel_id == '1' || $prllel_id == '2' || $prllel_id == '3') {
                                                        $stagevalue = $totalapprovalstage - 1;
                                                        $query = "SELECT x.*, Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, CASE WHEN x.`purpose` = 'Supplier' THEN Supplier.`supplier_name` WHEN x.`purpose` = 'Vendor' THEN Vendor.`vendor_name` END AS party_name, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid` = Org.`id` LEFT JOIN `fin_lce` Lce ON ( x.`lcnumid` = Lce.`id` AND x.`bnkid` = Lce.`issuebank` ) LEFT JOIN `lclimitentry_type` LmtEntryType ON ( Lce.`issuebank` = LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type` = LmtEntryType.`limits` ) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name` = LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` = '1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid` = Supplier.`id` AND x.`purpose` = 'Supplier') LEFT JOIN `prj_vendor` Vendor ON (x.`splrid` = Vendor.`id` AND x.`purpose` = 'Vendor') LEFT JOIN `mstr_emp` Emp ON (x.`created_by` = Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND " . $stats . " AND  (x.current_stage = '" . $stagevalue . "' OR x.current_stage < '" . $stagevalue . "')";
                                                    } else {
                                                        $query = "SELECT x.*, Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, CASE WHEN x.`purpose` = 'Supplier' THEN Supplier.`supplier_name` WHEN x.`purpose` = 'Vendor' THEN Vendor.`vendor_name` END AS party_name, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid` = Org.`id` LEFT JOIN `fin_lce` Lce ON ( x.`lcnumid` = Lce.`id` AND x.`bnkid` = Lce.`issuebank` ) LEFT JOIN `lclimitentry_type` LmtEntryType ON ( Lce.`issuebank` = LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type` = LmtEntryType.`limits` ) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name` = LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` = '1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid` = Supplier.`id` AND x.`purpose` = 'Supplier') LEFT JOIN `prj_vendor` Vendor ON (x.`splrid` = Vendor.`id` AND x.`purpose` = 'Vendor') LEFT JOIN `mstr_emp` Emp ON (x.`created_by` = Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND " . $stats . " ";
                                                    }
                                                } else {
                                                    if ($prllel_id == '1' || $prllel_id == '2' || $prllel_id == '3') {
                                                        //$stagevalue = $stage_no - 1;
                                                        //$stageval = $totalapprovalstage - 1;
                                                        $query = "SELECT x.*, Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, CASE WHEN x.`purpose` = 'Supplier' THEN Supplier.`supplier_name` WHEN x.`purpose` = 'Vendor' THEN Vendor.`vendor_name` END AS party_name, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid` = Org.`id` LEFT JOIN `fin_lce` Lce ON ( x.`lcnumid` = Lce.`id` AND x.`bnkid` = Lce.`issuebank` ) LEFT JOIN `lclimitentry_type` LmtEntryType ON ( Lce.`issuebank` = LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type` = LmtEntryType.`limits` ) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name` = LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` = '1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid` = Supplier.`id` AND x.`purpose` = 'Supplier') LEFT JOIN `prj_vendor` Vendor ON (x.`splrid` = Vendor.`id` AND x.`purpose` = 'Vendor') LEFT JOIN `mstr_emp` Emp ON (x.`created_by` = Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND " . $stats . " ";
                                                    } else {

                                                        $query = "SELECT x.*, Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, CASE WHEN x.`purpose` = 'Supplier' THEN Supplier.`supplier_name` WHEN x.`purpose` = 'Vendor' THEN Vendor.`vendor_name` END AS party_name, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid` = Org.`id` LEFT JOIN `fin_lce` Lce ON ( x.`lcnumid` = Lce.`id` AND x.`bnkid` = Lce.`issuebank` ) LEFT JOIN `lclimitentry_type` LmtEntryType ON ( Lce.`issuebank` = LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type` = LmtEntryType.`limits` ) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name` = LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` = '1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid` = Supplier.`id` AND x.`purpose` = 'Supplier') LEFT JOIN `prj_vendor` Vendor ON (x.`splrid` = Vendor.`id` AND x.`purpose` = 'Vendor') LEFT JOIN `mstr_emp` Emp ON (x.`created_by` = Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND " . $stats . " ";
                                                    }
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="table_rows"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
    var module = "Finance";
    var sub_module = "LC Processing";
    var sub_sub_module = "LC Statement";
    var sub_sub_module2 = "LC Assignment";
    var sts_dtls = "Download Excel/PDF";
    var module_dtls = "finance/LC_Processing/lcasgnlist.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });


    // Table column filter dynamic 
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#LCsEntlst th').map(function() {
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
                    $('#LCsEntlst td, #LCsEntlst th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#LCsEntlst td, #LCsEntlst th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#LCsEntlst td, #LCsEntlst th').toggle(status);
            } else {
                $('#LCsEntlst td:nth-child(' + (th.indexOf(value) + 1) + '), #LCsEntlst th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    $(document).on('click', function(e) {
        $(".table_column_filter").removeClass("open");
    });
</script>


<script>
    function srclear() {
        $("#fdate, #todate, #altbsurch").val("");
        $("#slctorg, #rntcd, #splr, #amnt, #created_by")
            .prop("selectedIndex", 0).trigger("change");
        load_data('', 0, '');
    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;

        if (startDate) {
            $("#todate").attr("min", fdate);
        }

        if (endDate) {
            $("#fdate").attr("max", todate);
        }

        if (startDate && endDate && endDate < startDate) {
            $("#todate").val("");
        }

        load_data('', 0, '');
    }

    function load_data(current, start, caltype) {
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";
        if (start === "") {
            start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        $('#LCsEntlst td, #LCsEntlst th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var rntcd = $('#rntcd').val();
        var slctorg = $('#slctorg').val();
        var rate = $('#amnt').val();
        var supplier = $('#splr').val();
        var creb = $('#created_by').val();
        var altbsurch = $('#altbsurch').val();
        var purpose = $('#purpose').val();
        var pcount = "<?php echo $pcount; ?>";




        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`dt` AS DATE) >= '" + fdt + "' AND CAST(x.`dt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`dt` LIKE '%" + fdt + "%'";
        } else if (tdt != '') {
            query += " AND x.`dt` LIKE '%" + tdt + "%'";
        }

        if (slctorg != '') {
            query += " AND x.`orgid`  ='" + slctorg + "'";
        }
        if (rntcd != '') {
            query += " AND x.`lcnumid`  ='" + rntcd + "'";
        }
        if (creb != '') {
            query += " AND x.`created_by`  ='" + creb + "'";
        }
        if (supplier != '') {
            query += " AND x.`splrid`  ='" + supplier + "'";
        }
        if (purpose != '') {
            query += " AND x.`purpose`  ='" + purpose + "'";
        }
        if (rate != '') {
            query += " AND x.`totalinvcamnt`  ='" + rate + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`dt` LIKE '%" + altbsurch + "%' OR  x.`lcnumid` LIKE '%" + altbsurch +
                "%' OR x.`totalinvcamnt` LIKE '%" + altbsurch + "%' OR Org.`organisation` LIKE '%" + altbsurch +
                "%' OR LmtEntryType.`account_no` LIKE '%" + altbsurch + "%' OR Supplier.`supplier_name` LIKE '%" + altbsurch +
                "%' OR Emp.`fullname` LIKE '%" + altbsurch + "%' OR LmtEntryType.`sanc_id_name` LIKE '%" + altbsurch + "%' OR LoanSanc.`fin_inst_type` LIKE '%" + altbsurch + "%' OR Lce.`limits_type` LIKE '%" + altbsurch + "%')";
        }

        var ascsortfield = $(".asc").attr('id');
        var descsortfield = $(".desc").attr('id');
        var sortby, field = '';

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC ";
        }
        if (field == 'sl') {
            query += " ORDER BY x.`id`  ";
        } else if (field == 'lcn') {
            query += " ORDER BY `Lce`.`lcnum`  ";
        } else if (field == 'org') {
            query += " ORDER BY `Org`.`organisation`  ";
        } else if (field == 'ltyp') {
            query += " ORDER BY `LmtEntryType`.`limits`  ";
        } else if (field == 'bnam') {
            query += "  ORDER BY `LoanSanc`.`fin_inst_type`  ";
        } else if (field == 'acno') {
            query += " ORDER BY x.`id`  ";
        } else if (field == 'supn') {
            query += " ORDER BY `x`.`purpose` ";
        } else if (field == 'sacna') {
            query += " ORDER BY `LmtEntryType`.`sanc_id_name` ";
        } else if (field == 'rate') {
            query += " ORDER BY `x`.`totalinvcamnt` ";
        } else if (field == 'cred') {
            query += " ORDER BY `x`.`dt` ";
        } else if (field == 'sts') {
            query += " ORDER BY `x`.`aprv_status` ";
        } else if (field == 'creb') {
            query += " ORDER BY `Emp`.`fullname`  ";
        } else if (field == 'actn') {
            query += " ORDER BY x.`id` ";
        }


        query += sortby;
        //alert(query);
        if (caltype == '99' || caltype == '999') {

            var dk = '<?php echo $ttype; ?>';
            $.ajax({
                url: "LCAssigntblExcelAjax.php",
                method: "POST",
                data: {
                    query: query,
                    type: caltype,
                    pageNam: dk,
                    returntype: 'lst1'
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                responseType: 'blob',
                success: function(data) {
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 1000);
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'LCAssigntblExcelAjax.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    allActivity('Excel Data');
                }
            })


        } else if (caltype == '88') {
            var dk = 'Lc_Assignment_Records';
            var url = "downPDFLcAssignment.php?query=" + encodeURIComponent(query) +
                "&caltype=" + encodeURIComponent(caltype) +
                "&pageNam=" + encodeURIComponent(dk) +
                "&headType=" + encodeURIComponent("LC Assignments");
            window.open(url, '_blank'); // Open in new tab
            allActivity('PDF Data');
        } else {
            $.ajax({
                url: "LCAsigntblDataAjax.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: '<?php echo $ttype; ?>'
                },
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    //console.log(data);
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#table_rows').html(obj['pgHtml']);
                }
            });
        }
    }


    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        // alert('dkd');
        load_data();
        $('#LCsEntlst th').addClass('sorting');
        // $("#entrybtn").click(function() {
        //     window.location.href = '../voucher_entrys.php';
        // })
    });
    $('#LCsEntlst th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#LCsEntlst th').removeClass('desc');
            $('#LCsEntlst th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#LCsEntlst th').removeClass('desc');
            $('#LCsEntlst th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    $('#purpose').on('change', function() {

        var purpose = $(this).val();

        $.ajax({
            url: 'get_party.php',
            type: 'POST',
            data: {
                purpose: purpose
            },

            success: function(response) {

                $('#splr').html(response);

                $('#splr').trigger('change');
            }
        });

    });

    // AJAX function to all activity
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
                console.log('All Activity:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
            }
        });
    }
</script>