<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include('mng_function.php');

// Report all PHP errors, warnings, and notices
/*error_reporting(E_ALL);

// Display errors on the screen
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');*/

$sessionid = $_SESSION['ERP_SESS_ID'];
$main_id_name= "id"; //- main table primary id name
$maintable   = "fin_customers"; //- main table name
$histrytable = "fin_customers_history_details"; //- history table 
$status      = "cust_status";  //- main table approval status 
$stage       = "stage_no";     //- main table stage no 
$created_by  = "created_by";   //- main table created by
$amntfield   = "";
$history_fornid    = "fin_cust_id"; //-history table foreign id
$histry_apvlid     = "created_by"; //= history table aproval_status by id
$histry_act_status = "act_status"; //= history table where aproval_status status store
$stagenocol        = "stage_no"; //- history table stage no
$orgId             = ""; //- main table orgnisation column name
$url = "master_fin/customer/mngcustomer.php";
$menuid = getMenuById($con, $url);
$sub_prjvar = '';
$typefield           = ""; //- If we retrieve any type of data from the table, then we can use it. 
$typevalue           = "";
$group_id_nm         = "group_id";

$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable,$typefield, $typevalue, $histrytable,$history_fornid,$histry_apvlid,$histry_act_status,$main_id_name,$amntfield,$stagenocol,$orgId,$group_id_nm);


if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}

if (isset($_GET['id'])) // Status query
{
    $id = $_GET['id'];
    $cust_status = $_GET['cust_status'];
    $del = "UPDATE `fin_customers` SET `cust_status`='$cust_status' WHERE `id`=" . $id;
    $delsql = mysqli_query($con, $del);
}
?>
<link href="<?php echo SITE_URL; ?>/basic/master_fin/customer/css/mngcustomer.css" rel="stylesheet">
<title>Manage Customer : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">

                        <?php if (!(isset($_GET['cust_type'])) && $_GET['cust_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "approve") {
                            $aatv = 'active';
                        } else $aatv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "pending") {
                            $patv = 'active';
                        } else $patv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "reject") {
                            $ratv = 'active';
                        } else $ratv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "hold") {
                            $hatv = 'active';
                        } else $hatv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "recheck") {
                            $reatv = 'active';
                        } else $reatv = "";
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allcount($con, $maintable); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer.php?cust_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checkcustomercount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer.php?cust_type=pending" onclick="tabfunction('0')">pending<span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo $ratv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer.php?cust_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkcustomercount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer.php?cust_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkcustomerholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer.php?cust_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkcustomercount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="cust_type" id="cust_type" value="<?php echo $_GET['cust_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Manage Customer</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Manage Customer Listing</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id" value=<?php echo $sessionid; ?>>
                                <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/master_fin/customer/addcustomer.php" class="btn btn-primary btn-xs fw-bolder">ADD Customer</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <!-- From Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Created From:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <!-- To Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Created To:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="Primary Contact"><b>Primary Contact:</b></label>
                                                <div class="form-group mb-1">
                                                    <select name="prmcontnm" id="prmcontnm" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Primary Contact-- </option>
                                                        <?php
                                                        $dptqry = "SELECT `prmcontnm`,`status` FROM `fin_customers` WHERE `status`= '1' GROUP BY `prmcontnm` ORDER BY `prmcontnm` ASC";
                                                        $fetdptqry = mysqli_query($con, $dptqry);
                                                        while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                            echo '<option value="' . $getdptj->prmcontnm . '">' . $getdptj->prmcontnm . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Company Name"><b>Company Name:</b></label>
                                                    <select name="companynm" id="companynm" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Company Name-- </option>
                                                        <?php
                                                        $dptqry = "SELECT `id`,`status`,`companynm` FROM `fin_customers` WHERE `status`= '1' ORDER BY `id` DESC";
                                                        $fetdptqry = mysqli_query($con, $dptqry);
                                                        while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                            echo '<option value="' . $getdptj->companynm . '">' . $getdptj->companynm . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Sub Type"><b>Sub Type :</b></label>
                                                    <select name="subtypenm" id="subtypenm" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Sub Type-- </option>
                                                        <?php
                                                        $plcqr = mysqli_query($con, "SELECT `id`,`subtypenm`,`undergrp`,`grptypnm`,`status` FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='5' and  `status`='1'");
                                                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                            $select = '';

                                                            echo "<option value='" . $fthplc->subtypenm . "'" . $select . ">" . $fthplc->subtypenm . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Work Phone"><b>Work Phone :</b></label>
                                                    <select name="workph" id="workph" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Work Phone ---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT `status`,`workph` FROM `fin_customers` WHERE `status`= '1' GROUP BY `workph` ORDER BY `workph` DESC");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->workph . '">' . $fetch->workph . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="gsttreat"><b>GST Treatment :</b></label>
                                                    <select class="form-control select2" name="gsttreat" id="gsttreat">
                                                        <option value="">--- Select GST Treatment---</option>
                                                        <?php
                                                        if (isset($_GET['id'])) {
                                                            echo "<option value='" . $row->gsttreat . "'>" . $row->gsttreat . "</option>";
                                                        }
                                                        $master_type = "GSTTREATMENT";
                                                        $gsttreat_sql = getmaster_typedetails($con, $master_type);
                                                        while ($gsttreat_res = mysqli_fetch_array($gsttreat_sql)) { ?>
                                                            <option value="<?php echo $gsttreat_res['mstr_type_value']; ?>"><?php echo $gsttreat_res['mstr_type_value']; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="gstin">GSTIN / UIN :</label>
                                                    <select name="gstin" id="gstin" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select GSTIN/UIN No-- </option>
                                                        <?php
                                                        $gstqry = "SELECT DISTINCT `gstin`,`status` FROM `fin_customers` WHERE `status`= '1' GROUP BY `gstin` ORDER BY `gstin` ASC";
                                                        $fetchgstqry = mysqli_query($con, $gstqry);
                                                        while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                            echo '<option value="' . $getgstin->gstin . '">' . $getgstin->gstin . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname"><b>Created By :</b></label>
                                                    <select name="fullname" id="fullname" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Created By-- </option>
                                                        <?php echo getallEmployeeselectOption($con); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="status">Status:</label>
                                                    <select name="cust_status" class="form-control select2" id="cust_status" onChange="load_data('', 0)">
                                                        <option value="">Status</option>
                                                        <option value="1">Approved</option>
                                                        <option value="2">Pending</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="4">Hold</option>
                                                        <option value="6">Reject</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="pname">Search:</label>
                                                <div class="form-group input-group mb-1">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data()">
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
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-md-2 col-sm-2 col-xs-6">
                                                <div class="pull-right mb-1">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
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
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="text-center" id="sl_no">Sl No.</th>
                                                    <th class="text-center" id="bene_id">Bene ID.</th>
                                                    <th class="text-center" id="prmry_cntct">Primary Contact</th>
                                                    <th class="text-center" id="cmpny_name">Company Name</th>
                                                    <th class="text-center" id="subtype">Sub Type</th>
                                                    <th class="text-center" id="wrkphone">Work Phone</th>
                                                    <th class="text-center" id="gsttrmnt">GST Treatment</th>
                                                    <th class="text-center" id="gstinn">GSTIN / UIN</th>
                                                    <th class="text-center" id="fullnme">Created By</th>
                                                    <th class="text-center" id="from_date">Created On</th>
                                                    <th class="text-center" id="lead_status">Lead Status</th>
                                                    <th class="text-center" id="stts">Status</th>
                                                    <th class="text-center" id="status_details">Status Details</th>
                                                    <!-- Santosh -->
                                                    <?php
                                                    $histrytable   = "fin_customers_history_details";
                                                    $history_stage = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                    ?>
                                                    <!-- Santosh -->
                                                    <th class="text-center">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'approve') {
                                                    $result1 = "SELECT x.`id`, x.`prmcontnm`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`, x.`cstmrtype`, x.`cusmail`, x.dsgntn, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`supplyplace`, x.`pan`, x.`tan`, x.`exmrsn`, x.`bilattn`, x.`bilcntry`, x.`biladd`, x.`bilcity`, x.`bilstate`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpstate`, x.`shpzip`, x.`shpphone`, x.`shpfax`, y.fullname as raiser, a.typenm, b.subtypenm, s1.sname AS `supplyplace`, s2.sname AS `bilstte`, s3.sname AS `shpstte` FROM fin_customers x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id INNER JOIN fin_grouping_type a ON x.group_type = a.id INNER JOIN fin_grouping_subtype b ON x.group_subtype = b.id WHERE x.`cust_status` = '1' AND x.`created_by`= '" . $sessionid . "' ";
                                                } else if ($_GET['cust_type'] == 'pending') {
                                                    $result1 = "SELECT x.`id`, x.`prmcontnm`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`, x.`cstmrtype`, x.`cusmail`, x.dsgntn, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`supplyplace`, x.`pan`, x.`tan`, x.`exmrsn`, x.`bilattn`, x.`bilcntry`, x.`biladd`, x.`bilcity`, x.`bilstate`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpstate`, x.`shpzip`, x.`shpphone`, x.`shpfax`, y.fullname as raiser, a.typenm, b.subtypenm, s1.sname AS `supplyplace`, s2.sname AS `bilstte`, s3.sname AS `shpstte` FROM fin_customers x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id INNER JOIN fin_grouping_type a ON x.group_type = a.id INNER JOIN fin_grouping_subtype b ON x.group_subtype = b.id WHERE (x.`cust_status` = '2' OR x.cust_status = '0')";
                                                } else if ($_GET['cust_type'] == 'reject') {
                                                    $result1 = "SELECT x.`id`, x.`prmcontnm`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`, x.`cstmrtype`, x.`cusmail`, x.dsgntn, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`supplyplace`, x.`pan`, x.`tan`, x.`exmrsn`, x.`bilattn`, x.`bilcntry`, x.`biladd`, x.`bilcity`, x.`bilstate`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpstate`, x.`shpzip`, x.`shpphone`, x.`shpfax`, y.fullname as raiser, a.typenm, b.subtypenm, s1.sname AS `supplyplace`, s2.sname AS `bilstte`, s3.sname AS `shpstte` FROM fin_customers x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id INNER JOIN fin_grouping_type a ON x.group_type = a.id INNER JOIN fin_grouping_subtype b ON x.group_subtype = b.id WHERE x.`cust_status` = '6' AND x.`created_by`= '" . $sessionid . "' ";
                                                } else if ($_GET['cust_type'] == 'hold') {
                                                    $result1 = "SELECT x.`id`, x.`prmcontnm`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`, x.`cstmrtype`, x.`cusmail`, x.dsgntn, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`supplyplace`, x.`pan`, x.`tan`, x.`exmrsn`, x.`bilattn`, x.`bilcntry`, x.`biladd`, x.`bilcity`, x.`bilstate`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpstate`, x.`shpzip`, x.`shpphone`, x.`shpfax`, y.`fullname` as raiser, y.fullname as approver, b.`subtypenm`, s1.sname AS `supplyplace`, s2.sname AS `bilstte`, s3.sname AS `shpstte`, d.`fin_cust_id` FROM fin_customers as x LEFT JOIN fin_customers_history_details as d on x.id = d.fin_cust_id LEFT JOIN mstr_emp y ON x.created_by = y.id LEFT JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id LEFT JOIN fin_grouping_type a ON x.group_type = a.id LEFT JOIN fin_grouping_subtype b ON x.group_subtype = b.id WHERE x.`cust_status` = '4' AND d.`created_by` ='" . $sessionid . "' ";
                                                } else if ($_GET['cust_type'] == 'recheck') {
                                                    $result1 = "SELECT x.`id`, x.`prmcontnm`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`, x.`cstmrtype`, x.`cusmail`, x.dsgntn, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`supplyplace`, x.`pan`, x.`tan`, x.`exmrsn`, x.`bilattn`, x.`bilcntry`, x.`biladd`, x.`bilcity`, x.`bilstate`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpstate`, x.`shpzip`, x.`shpphone`, x.`shpfax`, y.fullname as raiser, a.typenm, b.subtypenm, s1.sname AS `supplyplace`, s2.sname AS `bilstte`, s3.sname AS `shpstte` FROM fin_customers x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id INNER JOIN fin_grouping_type a ON x.group_type = a.id INNER JOIN fin_grouping_subtype b ON x.group_subtype = b.id WHERE x.`cust_status` = '3' AND x.`created_by`= '" . $sessionid . "' ";
                                                } else {
                                                    $result1 = "SELECT x.`id`, x.`prmcontnm`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`, x.`cstmrtype`, x.`cusmail`, x.dsgntn, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`supplyplace`, x.`pan`, x.`tan`, x.`exmrsn`, x.`bilattn`, x.`bilcntry`, x.`biladd`, x.`bilcity`, x.`bilstate`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpstate`, x.`shpzip`, x.`shpphone`, x.`shpfax`, y.fullname as raiser, a.typenm, b.subtypenm, s1.sname AS `supplyplace`, s2.sname AS `bilstte`, s3.sname AS `shpstte` FROM fin_customers x INNER JOIN mstr_emp y ON x.created_by = y.id INNER JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id INNER JOIN fin_grouping_type a ON x.group_type = a.id INNER JOIN fin_grouping_subtype b ON x.group_subtype = b.id WHERE x.`status` = '1'";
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
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader"></div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function() {

        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
            return $(this).text();
        }).get();
        var tab_link = window.location.href;
        var tab = tab_link.split('=')[1];
        if (tab == 'approve') {
            sessionStorage.setItem('current_status', 2);
        } else if (tab == 'pending') {
            sessionStorage.setItem('current_status', 0);
        } else if (tab == 'reject') {
            sessionStorage.setItem('current_status', 6);
        } else if (tab == 'recheck') {
            sessionStorage.setItem('current_status', 8);
        } else if (tab == 'hold') {
            sessionStorage.setItem('current_status', 4);
        } else {
            sessionStorage.setItem('current_status', 10);
        }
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
                    $('#pro_id td, #pro_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#pro_id td, #pro_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_id td, #pro_id th').toggle(status);
            } else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });


    function handleDateSelection() {
        var startDate = document.getElementById("from_date").value;
        var endDate = document.getElementById("to_date").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "mngcustomer";
        var cust_type = $('#cust_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var prmcontnm = $('#prmcontnm').val();
        var companynm = $('#companynm').val();
        var subtypenm = $('#subtypenm').val();
        var workph = $('#workph').val();
        var gsttreat = $('#gsttreat').val();
        var gstin = $('#gstin').val();
        var fullname = $('#fullname').val();
        var cust_status = $('#cust_status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (prmcontnm != '') {
            query += " AND x.`prmcontnm` ='" + prmcontnm + "' ";
        }
        if (companynm != '') {
            query += " AND x.`companynm` = '" + companynm + "'";
        }
        if (subtypenm != '') {
            query += " AND b.`subtypenm`  ='" + subtypenm + "'";
        }
        if (workph != '') {
            query += " AND x.`workph`  ='" + workph + "'";
        }
        if (gsttreat != '') {
            query += " AND x.`gsttreat`  ='" + gsttreat + "'";
        }
        if (gstin != '') {
            query += " AND x.`gstin`  ='" + gstin + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (cust_status != '') {
            if (cust_status == 2) {
                query += " AND (x.cust_status = '0' OR x.cust_status = '2')";
            } else {
                query += " AND x.cust_status = '" + cust_status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%Y-%m-%d') LIKE '%" + altbsurch + "%' OR  x.`prmcontnm` LIKE '%" + altbsurch +
                "%' OR  x.`companynm` LIKE '%" + altbsurch + "%' OR b.`subtypenm` LIKE '%" + altbsurch +
                "%' OR x.`workph` LIKE '%" + altbsurch + "%' OR x.`gsttreat` LIKE '%" + altbsurch +
                "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`gstin` LIKE '%" + altbsurch +
                "%' OR x.`cust_status` LIKE '%" + altbsurch + "%')";
        }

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
            sortby = " DESC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        } else if (field == 'prmry_cntct') {
            query += " ORDER BY `x`.`id` ";
        } else if (field == 'cmpny_name') {
            query += " ORDER BY `x`.`id`";
        } else if (field == 'subtype') {
            query += " ORDER BY `x`.`group_subtype`";
        } else if (field == 'wrkphone') {
            query += " ORDER BY `x`.`workph`";
        } else if (field == 'gsttrmnt') {
            query += " ORDER BY `x`.`gsttreat`";
        } else if (field == 'gstinn') {
            query += " ORDER BY `x`.`gstin`";
        } else if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        } else if (field == 'from_date') {
            query += " ORDER BY `x`.`created_on` ";
        } else if (field == 'stts') {
            query += " ORDER BY `x`.`cust_status`";
        } else {
            query += " ORDER BY x.`id` ";
        }

        //alert(query);
        query += sortby;
        $.ajax({
            url: "get_cstmr_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                cust_type: cust_type,
                pcount: pcount
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj)
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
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
        $('#pro_id th').addClass('sorting');
    });
    $('#pro_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    function downloadexcel() {

        var pgNm = "mngcustomer";
        var cust_type = $('#cust_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var prmcontnm = $('#prmcontnm').val();
        var companynm = $('#companynm').val();
        var subtypenm = $('#subtypenm').val();
        var workph = $('#workph').val();
        var gsttreat = $('#gsttreat').val();
        var gstin = $('#gstin').val();
        var fullname = $('#fullname').val();
        var cust_status = $('#cust_status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (prmcontnm != '') {
            query += " AND x.`prmcontnm` ='" + prmcontnm + "' ";
        }
        if (companynm != '') {
            query += " AND x.`companynm` = '" + companynm + "'";
        }
        if (subtypenm != '') {
            query += " AND b.`subtypenm`  ='" + subtypenm + "'";
        }
        if (workph != '') {
            query += " AND x.`workph`  ='" + workph + "'";
        }
        if (gsttreat != '') {
            query += " AND x.`gsttreat`  ='" + gsttreat + "'";
        }
        if (gstin != '') {
            query += " AND x.`gstin`  ='" + gstin + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (cust_status != '') {
            if (cust_status == 2) {
                query += " AND (x.cust_status = '0' OR x.cust_status = '2')";
            } else {
                query += " AND x.cust_status = '" + cust_status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`prmcontnm` LIKE '%" + altbsurch +
                "%' OR  x.`companynm` LIKE '%" + altbsurch + "%' OR b.`subtypenm` LIKE '%" + altbsurch +
                "%' OR x.`workph` LIKE '%" + altbsurch + "%' OR x.`gsttreat` LIKE '%" + altbsurch +
                "%' OR x.`created_by` LIKE '%" + altbsurch + "%' OR x.`gstin` LIKE '%" + altbsurch +
                "%' OR x.`cust_status` LIKE '%" + altbsurch + "%')";
        }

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
            sortby = " DESC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        } else if (field == 'prmry_cntct') {
            query += " ORDER BY `x`.`id` ";
        } else if (field == 'cmpny_name') {
            query += " ORDER BY `x`.`id`";
        } else if (field == 'subtype') {
            query += " ORDER BY `x`.`group_subtype`";
        } else if (field == 'wrkphone') {
            query += " ORDER BY `x`.`workph`";
        } else if (field == 'gsttrmnt') {
            query += " ORDER BY `x`.`gsttreat`";
        } else if (field == 'gstinn') {
            query += " ORDER BY `x`.`gstin`";
        } else if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        } else if (field == 'from_date') {
            query += " ORDER BY `x`.`created_on` ";
        } else if (field == 'stts') {
            query += " ORDER BY `x`.`cust_status`";
        } else {
            query += " ORDER BY x.`id` ";
        }

        query += sortby;
        $.ajax({
            url: "mngcustomer_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                cust_type: cust_type
            },
            beforeSend: function() {
                $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'mngcustomer_excel.csv';
                document.body.appendChild(link);
                link.click();
                allActivity('Excel Data');
                document.body.removeChild(link);
            },
            complete: function() {
                $('.erp-loader').html('');
            }
        });
    }


    function downloadexcel_all() {
        var pgNm = "mngcustomer";
        var cust_type = $('#cust_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var prmcontnm = $('#prmcontnm').val();
        var companynm = $('#companynm').val();
        var subtypenm = $('#subtypenm').val();
        var workph = $('#workph').val();
        var gsttreat = $('#gsttreat').val();
        var gstin = $('#gstin').val();
        var fullname = $('#fullname').val();
        var cust_status = $('#cust_status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (prmcontnm != '') {
            query += " AND x.`prmcontnm` ='" + prmcontnm + "' ";
        }
        if (companynm != '') {
            query += " AND x.`companynm` = '" + companynm + "'";
        }
        if (subtypenm != '') {
            query += " AND b.`subtypenm`  ='" + subtypenm + "'";
        }
        if (workph != '') {
            query += " AND x.`workph`  ='" + workph + "'";
        }
        if (gsttreat != '') {
            query += " AND x.`gsttreat`  ='" + gsttreat + "'";
        }
        if (gstin != '') {
            query += " AND x.`gstin`  ='" + gstin + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (cust_status != '') {
            if (cust_status == 2) {
                query += " AND (x.cust_status = '0' OR x.cust_status = '2')";
            } else {
                query += " AND x.cust_status = '" + cust_status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`prmcontnm` LIKE '%" + altbsurch +
                "%' OR  x.`companynm` LIKE '%" + altbsurch + "%' OR b.`subtypenm` LIKE '%" + altbsurch +
                "%' OR x.`workph` LIKE '%" + altbsurch + "%' OR x.`gsttreat` LIKE '%" + altbsurch +
                "%' OR x.`created_by` LIKE '%" + altbsurch + "%' OR x.`gstin` LIKE '%" + altbsurch +
                "%' OR x.`cust_status` LIKE '%" + altbsurch + "%')";
        }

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
            sortby = " DESC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        } else if (field == 'prmry_cntct') {
            query += " ORDER BY `x`.`id` ";
        } else if (field == 'cmpny_name') {
            query += " ORDER BY `x`.`id`";
        } else if (field == 'subtype') {
            query += " ORDER BY `x`.`group_subtype`";
        } else if (field == 'wrkphone') {
            query += " ORDER BY `x`.`workph`";
        } else if (field == 'gsttrmnt') {
            query += " ORDER BY `x`.`gsttreat`";
        } else if (field == 'gstinn') {
            query += " ORDER BY `x`.`gstin`";
        } else if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        } else if (field == 'from_date') {
            query += " ORDER BY `x`.`created_on` ";
        } else if (field == 'stts') {
            query += " ORDER BY `x`.`cust_status`";
        } else {
            query += " ORDER BY x.`id` ";
        }

        query += sortby;
        $.ajax({
            url: "mngcustomer_all_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                cust_type: cust_type
            },
            beforeSend: function() {
                $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'Manage_customer_All.csv';
                document.body.appendChild(link);
                link.click();
                //Rashmi's All activity start
                allActivity('All Excel Data');
                //Rashmi's All activity end
                document.body.removeChild(link);
            },
            complete: function() {
                $('.erp-loader').html('');
            }
        })
    }

    //Rashmi's All activity start
    var module = "Master Data";
    var sub_module = "General";
    var sub_sub_module = "Manage Customers";
    var sub_sub_module2 = "Manage Customer";
    var module_dtls = "master_fin/customer/mngcustomer.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    function allActivity(action) {
        $.ajax({
            url: activity_url,
            method: "POST",
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid,
            },
            success: function(response) {
                console.log("All Activity:", response);
            },
            error: function(xhr, status, error) {
                console.error("Error in All Activity AJAX request:", error);
            },
        });
    }
    //Rashmi's All activity end
</script>


<script>
    var currentLeadId = '';

    function goToLead(id) {
        currentLeadId = id;
        $('#firmModal').modal('show'); // open modal
    }

    function closeModal() {
        $('#firmModal').modal('hide'); // close modal
    }

    function submitFirmType() {
        var type = document.getElementById('popup_firm_type').value;

        if (type === '') {
            alert('Please select a type');
            return;
        }

        window.location.href = "dd_crm_customer_access.php?id=" + currentLeadId + "&firm_type=" + type;
    }
</script>