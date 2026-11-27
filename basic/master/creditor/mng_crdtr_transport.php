<?php
require_once('../../auth.php');
require_once('../../new_header.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include('mng_function.php');

if (isset($_GET['id'])) // Status query
{
    $id = $_GET['id'];
    $tport_status = $_GET['tport_status'];
    $by_id = $_SESSION['ERP_SESS_ID'];
    $del = "UPDATE `prj_transport` SET `tport_status`='$tport_status',`tport_status_by`='$by_id' WHERE `id`=" . $id;
    $delsql = mysqli_query($con, $del);
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "prj_transport";
$histrytable = "prj_creditor_history_details";
$status = "tport_status";
$stage = "stage_no";
$created_by = "created_by";
$url = "master/creditor/mngcreditor.php";
$menuid = getMenuById($con, $url);

//for pending count
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
<link href="<?php echo SITE_URL; ?>/basic/master/creditor/css/mng_creditor.css" rel="stylesheet">
<title>Manage Creditor : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <ul class="nav nav-tabs">
                                <li class=""><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mngcreditor.php" class="btn btn-default btn-md active" style="margin-bottom: 5px;">Supplier</a></li>
                                <li class=""><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mng_crdtr_vendor.php" class="btn btn-info btn-xs" style="margin-bottom: 5px;">Vendor</a></li>
                                <li class="active"><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mng_crdtr_transport.php" class="btn btn-info btn-xs" style="margin-bottom: 5px;">Transport</a></li>
                                <li class=""><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mng_crdtr_other.php" class="btn btn-info btn-xs" style="margin-bottom: 5px;">Others</a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="trnsprt_type" id="trnsprt_type" value="<?php echo $_GET['trnsprt_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Manage Creditor</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Manage Creditor Listing</p>
                            </marquee>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="downloadexcel(<?php echo $sessionid; ?>)"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/master/creditor/add_creditor.php" class="btn btn-primary btn-xs fw-bolder">ADD CREDITOR</a>
                                <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>

                        <?php if (!(isset($_GET['trnsprt_type'])) && $_GET['trnsprt_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['trnsprt_type'])) && $_GET['trnsprt_type'] == "approve") {
                            $aatv = 'active';
                        } else $aatv = "";
                        if ((isset($_GET['trnsprt_type'])) && $_GET['trnsprt_type'] == "pending") {
                            $patv = 'active';
                        } else $patv = "";
                        if ((isset($_GET['trnsprt_type'])) && $_GET['trnsprt_type'] == "reject") {
                            $ratv = 'active';
                        } else $ratv = "";
                        if ((isset($_GET['trnsprt_type'])) && $_GET['trnsprt_type'] == "hold") {
                            $hatv = 'active';
                        } else $hatv = "";
                        if ((isset($_GET['trnsprt_type'])) && $_GET['trnsprt_type'] == "recheck") {
                            $reatv = 'active';
                        } else $reatv = "";
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 pull-left">
                                <ul class="nav nav-tabs">
                                    <li class="<?php echo  $atv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mng_crdtr_transport.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allcount($con, $maintable); ?></span></a></li>
                                    <li class="<?php echo $aatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mng_crdtr_transport.php?trnsprt_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checktransportcount($con, $sessionid, '1'); ?></span></a></li>
                                    <li class="<?php echo $patv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mng_crdtr_transport.php?trnsprt_type=pending" onclick="tabfunction('0')">pending<span class="badge"><?php echo $pcount; ?></span></a></li>
                                    <li class="<?php echo  $ratv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mng_crdtr_transport.php?trnsprt_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checktransportcount($con, $sessionid, '6'); ?></a></span></li>
                                    <li class="<?php echo $hatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mng_crdtr_transport.php?trnsprt_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checktransportholdcount($con, $sessionid, '4'); ?></a></span></li>
                                    <li class="<?php echo $reatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/creditor/mng_crdtr_transport.php?trnsprt_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checktransportcount($con, $sessionid, '3'); ?></span></a></li>
                                </ul>
                            </div>
                            <div class="col-lg-8 col-md-4 col-sm-6 col-xs-12"></div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" id="currentstatus" value="">
                                            <!-- From Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="from_date">Created From:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <!-- To Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="to_date">Created To:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <!-- Primary Contact -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="Primary Contact"><b>Primary Contact:</b></label>
                                                <div class="form-group mb-1">
                                                    <select name="transport_person" id="transport_person" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Primary Contact ---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT `id`,`status`,`transport_person` FROM `prj_transport` WHERE `status`= '1' ORDER BY `id` DESC ");

                                                        while ($fetch = mysqli_fetch_object($result)) {

                                                            echo '<option value="' . $fetch->transport_person . '">' . $fetch->transport_person . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Company Name -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Company Name"><b>Company Name:</b></label>
                                                    <select name="transport_name" id="transport_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">-- Select Company Name --</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT `id`,`status`,`transport_name` FROM `prj_transport` WHERE `status`= '1' ORDER BY `id` DESC ");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->transport_name . '">' . $fetch->transport_name . '</option>';
                                                        }

                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Sub-Type -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Sub Type"><b>Sub Type :</b></label>
                                                    <select class="form-control select2" name="subtypenm" id="subtypenm" onChange="load_data('', 0)">
                                                        <option value="">--- Select Sub Type---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT `undergrp`,`grptypnm`,`subtypenm`,`status` FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='3' and  `status`='1'");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            $select = '';
                                                            echo "<option value='" . $fetch->subtypenm . "'" . $select . ">" . $fetch->subtypenm . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Work phone -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Work Phone"><b>Work Phone :</b></label>
                                                    <select name="transport_contact" id="transport_contact" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Work Phone ---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT `id`,`status`,`transport_contact` FROM `prj_transport` WHERE `status`= '1' ORDER BY `id` DESC ");

                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->transport_contact . '">' . $fetch->transport_contact . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- GST Treatment -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="gsttreat"><b>GST Treatment :</b></label>
                                                    <select class="form-control select2" name="gsttreat" id="gsttreat" onChange="load_data('', 0)">
                                                        <?php
                                                        if (isset($_GET['id'])) {
                                                            echo "<option value='" . $fetch->id . "'>" . $fetch->gsttreat . "</option>";
                                                        }
                                                        ?>
                                                        <option value="">--- Select ---</option>
                                                        <option value="Registered Business - Regular">Registered Business - Regular</option>
                                                        <option value="Registered Business - Composition">Registered Business - Composition</option>
                                                        <option value="Unregistered Business">Unregistered Business</option>
                                                        <option value="Consumer">Consumer</option>
                                                        <option value="Overseas">Overseas</option>
                                                        <option value="Special Economic Zone">Special Economic Zone</option>
                                                        <option value="Deemed Export">Deemed Export</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="gstin">GSTIN / UIN :</label>
                                                    <select name="gstin" id="gstin" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select GSTIN/UIN No-- </option>
                                                        <?php
                                                        $gstqry = "SELECT DISTINCT `gstin`,`status` FROM `prj_transport` WHERE `status`= '1' GROUP BY `gstin` ORDER BY `gstin` ASC";
                                                        $fetchgstqry = mysqli_query($con, $gstqry);
                                                        while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                            echo '<option value="' . $getgstin->gstin . '">' . $getgstin->gstin . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Created By -->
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
                                                    <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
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
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstrsearch()">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onkeyup="mstrsearch()"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-2">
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
                                            <div class="col-lg-12 col-md-6 col-sm-10 col-xs-12 mb-1">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block; float:right;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                    <th class="text-center" id="crtd_on">Created On</th>
                                                    <th class="text-center" id="status">Status</th>
                                                    <th class="text-center" id="status_details">Status Details</th>
                                                    <!-- Santosh -->
                                                    <?php
                                                    $histrytable   = "prj_creditor_history_details";
                                                    $history_stage = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                    ?>
                                                    <!-- Santosh -->
                                                    <th class="text-center">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (isset($_GET['trnsprt_type']) && $_GET['trnsprt_type'] == 'approve') {
                                                    $result1 = "SELECT x.*, y.`subtypenm`, z.`typenm`, m.fullname as raiser, s1.sname AS `supplyplace`, s2.sname AS `bilstate`, s3.sname AS `shpstate` FROM `prj_transport` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id LEFT JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id LEFT JOIN fin_grouping_type z ON x.`group_type`= z.`id` WHERE x.`tport_status` = '1' AND x.`created_by`= '" . $sessionid . "' ";
                                                } else if ($_GET['trnsprt_type'] == 'pending') {
                                                    $result1 = "SELECT x.*, y.`subtypenm`, z.`typenm`, m.fullname as raiser, s1.sname AS `supplyplace`, s2.sname AS `bilstate`, s3.sname AS `shpstate` FROM `prj_transport` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id LEFT JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id LEFT JOIN fin_grouping_type z ON x.`group_type`= z.`id` WHERE x.`tport_status` = '2' OR x.tport_status = '0' ";
                                                } else if ($_GET['trnsprt_type'] == 'reject') {
                                                    $result1 = "SELECT x.*, y.`subtypenm`, z.`typenm`, m.fullname as raiser, s1.sname AS `supplyplace`, s2.sname AS `bilstate`, s3.sname AS `shpstate` FROM `prj_transport` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id LEFT JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id LEFT JOIN fin_grouping_type z ON x.`group_type`= z.`id` WHERE x.`tport_status` = '6' AND x.`created_by`= '" . $sessionid . "' ";
                                                } else if ($_GET['trnsprt_type'] == 'hold') {
                                                    $result1 = "SELECT x.*, y.`subtypenm`, z.`typenm`, d.`parent_id`, e.`fullname` as raiser, emp.fullname as approver, s1.sname AS `supplyplace`, s2.sname AS `bilstate`, s3.sname AS `shpstate` FROM prj_transport as x LEFT JOIN prj_creditor_history_detaild as d on x.id = d.parent_id LEFT JOIN mstr_emp as e ON e.`id` = x.`created_by` LEFT JOIN mstr_emp as emp on emp.`id` = d.`created_by` LEFT JOIN `fin_grouping_subtype` AS y ON x.group_subtype = y.id LEFT JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id LEFT JOIN fin_grouping_type z ON x.`group_type`= z.`id` WHERE x.`tport_status` = '4' AND d.`created_by` ='" . $sessionid . "' ";
                                                } else if ($_GET['trnsprt_type'] == 'recheck') {
                                                    $result1 = "SELECT x.*, y.`subtypenm`, z.`typenm`, m.fullname as raiser, s1.sname AS `supplyplace`, s2.sname AS `bilstate`, s3.sname AS `shpstate` FROM `prj_transport` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id LEFT JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id LEFT JOIN fin_grouping_type z ON x.`group_type`= z.`id` WHERE x.`tport_status` = '3' AND x.`created_by`= '" . $sessionid . "' ";
                                                } else {
                                                    $result1 = "SELECT x.*, y.`subtypenm`, z.`typenm`, m.fullname as raiser, s1.sname AS `supplyplace`, s2.sname AS `bilstate`, s3.sname AS `shpstate` FROM `prj_transport` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `fin_grouping_subtype` y ON x.group_subtype = y.id LEFT JOIN `prj_state` AS s1 ON x.supplyplace = s1.id LEFT JOIN `prj_state` AS s2 ON x.bilstate = s2.id LEFT JOIN `prj_state` AS s3 ON x.shpstate = s3.id LEFT JOIN fin_grouping_type z ON x.`group_type`= z.`id` WHERE x.`status` = '1'";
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

<script type="text/javascript">
    $(document).ready(function() {

        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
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
        var pgNm = "mng_crdtr_transport";
        var trnsprt_type = $('#trnsprt_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var transport_person = $('#transport_person').val();
        var transport_name = $('#transport_name').val();
        var subtypenm = $('#subtypenm').val();
        var transport_contact = $('#transport_contact').val();
        var gsttreat = $('#gsttreat').val();
        var gstin = $('#gstin').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (transport_person != '') {
            query += " AND x.`transport_person` ='" + transport_person + "' ";
        }
        if (transport_name != '') {
            query += " AND x.`transport_name` = '" + transport_name + "'";
        }
        if (subtypenm != '') {
            query += " AND y.`subtypenm`  ='" + subtypenm + "'";
        }
        if (transport_contact != '') {
            query += " AND x.`transport_contact`  ='" + transport_contact + "'";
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
        if (status != '') {
            if (status == 2) {
                query += " AND (x.tport_status = '0' OR x.tport_status = '2')";
            } else {
                query += " AND x.tport_status = '" + status + "'";
            }
        }

        if (altbsurch != '') {
            query += " AND (x.created_on LIKE '%" + altbsurch + "%' OR  x.`transport_person` LIKE '%" + altbsurch +
                "%' OR  x.`transport_name` LIKE '%" + altbsurch + "%' OR y.`subtypenm` LIKE '%" + altbsurch +
                "%' OR x.`transport_contact` LIKE '%" + altbsurch + "%' OR x.`gsttreat` LIKE '%" + altbsurch +
                "%' OR x.`created_by` LIKE '%" + altbsurch + "%' OR x.`gstin` LIKE '%" + altbsurch +
                "%' OR x.`gstin` LIKE '%" + altbsurch + "%' OR x.`tport_status` LIKE '%" + altbsurch + "%')";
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
            query += " ORDER BY `x`.`transport_person` ";
        } else if (field == 'cmpny_name') {
            query += " ORDER BY `x`.`transport_name`";
        } else if (field == 'subtype') {
            query += " ORDER BY `x`.`group_subtype`";
        } else if (field == 'wrkphone') {
            query += " ORDER BY `x`.`transport_contact`";
        } else if (field == 'gsttrmnt') {
            query += " ORDER BY `x`.`gsttreat`";
        } else if (field == 'gstinn') {
            query += " ORDER BY `x`.`gstin`";
        } else if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        } else if (field == 'crtd_on') {
            query += " ORDER BY `x`.`created_on` ";
        } else if (status != '') {
            if (status == 2) {
                query += " AND (x.tport_status = '0' OR x.tport_status = '2')";
            } else {
                query += " AND x.tport_status = '" + status + "'";
            }
        } else {
            query += " ORDER BY x.`id` ";
        }

        query += sortby;
        $.ajax({
            url: "get_transport_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                trnsprt_type: trnsprt_type,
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

    function mstrsearch() {
        var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
        var input, filter, table, tr, td, i;
        input = document.getElementById("altbsurch");
        var input_value = document.getElementById("altbsurch").value;
        filter = input.value.toLowerCase();
        if (input_value != '') {
            table = document.getElementById("pro_id");
            tr = table.getElementsByTagName("tr");

            // Loop through all table rows, and hide those who don't match the search query
            for (i = 1; i < tr.length; i++) {
                var flag = 0;
                for (j = 0; j < count; j++) {
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td) {
                        var td_text = td.innerHTML;
                        if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                            //var td_text = td.innerHTML;  
                            //td.innerHTML = 'shaban';
                            flag = 1;
                        } else {
                            //DO NOTHING
                        }
                    }
                }
                if (flag == 1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        } else {
            //RESET TABLE
            $('#maxRows').trigger('change');
        }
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
        var pgNm = "mng_crdtr_transport";
        var trnsprt_type = $('#trnsprt_type').val();
        var query = "<?php echo $result1; ?>";

        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var transport_person = $('#transport_person').val();
        var transport_name = $('#transport_name').val();
        var subtypenm = $('#subtypenm').val();
        var transport_contact = $('#transport_contact').val();
        var gsttreat = $('#gsttreat').val();
        var gstin = $('#gstin').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (transport_person != '') {
            query += " AND x.`transport_person` ='" + transport_person + "' ";
        }
        if (transport_name != '') {
            query += " AND x.`transport_name` = '" + transport_name + "'";
        }
        if (subtypenm != '') {
            query += " AND y.`subtypenm`  ='" + subtypenm + "'";
        }
        if (transport_contact != '') {
            query += " AND x.`transport_contact`  ='" + transport_contact + "'";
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
        if (status != '') {
            if (status == 2) {
                query += " AND (x.tport_status = '0' OR x.tport_status = '2')";
            } else {
                query += " AND x.tport_status = '" + status + "'";
            }
        }

        if (altbsurch != '') {
            query += " AND (x.created_on LIKE '%" + altbsurch + "%' OR  x.`transport_person` LIKE '%" + altbsurch +
                "%' OR  x.`transport_name` LIKE '%" + altbsurch + "%' OR y.`subtypenm` LIKE '%" + altbsurch +
                "%' OR x.`transport_contact` LIKE '%" + altbsurch + "%' OR x.`gsttreat` LIKE '%" + altbsurch +
                "%' OR x.`created_by` LIKE '%" + altbsurch + "%' OR x.`gstin` LIKE '%" + altbsurch +
                "%' OR x.`gstin` LIKE '%" + altbsurch + "%' OR x.`tport_status` LIKE '%" + altbsurch + "%')";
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
            query += " ORDER BY `x`.`transport_person` ";
        } else if (field == 'cmpny_name') {
            query += " ORDER BY `x`.`transport_name`";
        } else if (field == 'subtype') {
            query += " ORDER BY `x`.`group_subtype`";
        } else if (field == 'wrkphone') {
            query += " ORDER BY `x`.`transport_contact`";
        } else if (field == 'gsttrmnt') {
            query += " ORDER BY `x`.`gsttreat`";
        } else if (field == 'gstinn') {
            query += " ORDER BY `x`.`gstin`";
        } else if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        } else if (field == 'crtd_on') {
            query += " ORDER BY `x`.`created_on` ";
        } else if (status != '') {
            if (status == 2) {
                query += " AND (x.tport_status = '0' OR x.tport_status = '2')";
            } else {
                query += " AND x.tport_status = '" + status + "'";
            }
        } else {
            query += " ORDER BY x.`id` ";
        }

        query += sortby;
        $.ajax({
            url: "excels/mng_crdtr_transport_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                trnsprt_type: trnsprt_type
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
                link.download = 'mng_crdtr_transport_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            },
            complete: function() {
                $('.erp-loader').html('');
            }
        })
        allActivity("Excel Data");
    }

    function downloadexcel_all() {
        var pgNm = "mng_crdtr_transport";
        var trnsprt_type = $('#trnsprt_type').val();
        var query = "<?php echo $result1; ?>";

        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var transport_person = $('#transport_person').val();
        var transport_name = $('#transport_name').val();
        var subtypenm = $('#subtypenm').val();
        var transport_contact = $('#transport_contact').val();
        var gsttreat = $('#gsttreat').val();
        var gstin = $('#gstin').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (transport_person != '') {
            query += " AND x.`transport_person` ='" + transport_person + "' ";
        }
        if (transport_name != '') {
            query += " AND x.`transport_name` = '" + transport_name + "'";
        }
        if (subtypenm != '') {
            query += " AND y.`subtypenm`  ='" + subtypenm + "'";
        }
        if (transport_contact != '') {
            query += " AND x.`transport_contact`  ='" + transport_contact + "'";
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
        if (status != '') {
            if (status == 2) {
                query += " AND (x.tport_status = '0' OR x.tport_status = '2')";
            } else {
                query += " AND x.tport_status = '" + status + "'";
            }
        }

        if (altbsurch != '') {
            query += " AND (x.created_on LIKE '%" + altbsurch + "%' OR  x.`transport_person` LIKE '%" + altbsurch +
                "%' OR  x.`transport_name` LIKE '%" + altbsurch + "%' OR y.`subtypenm` LIKE '%" + altbsurch +
                "%' OR x.`transport_contact` LIKE '%" + altbsurch + "%' OR x.`gsttreat` LIKE '%" + altbsurch +
                "%' OR x.`created_by` LIKE '%" + altbsurch + "%' OR x.`gstin` LIKE '%" + altbsurch +
                "%' OR x.`gstin` LIKE '%" + altbsurch + "%' OR x.`tport_status` LIKE '%" + altbsurch + "%')";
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
            query += " ORDER BY `x`.`transport_person` ";
        } else if (field == 'cmpny_name') {
            query += " ORDER BY `x`.`transport_name`";
        } else if (field == 'subtype') {
            query += " ORDER BY `x`.`group_subtype`";
        } else if (field == 'wrkphone') {
            query += " ORDER BY `x`.`transport_contact`";
        } else if (field == 'gsttrmnt') {
            query += " ORDER BY `x`.`gsttreat`";
        } else if (field == 'gstinn') {
            query += " ORDER BY `x`.`gstin`";
        } else if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        } else if (field == 'crtd_on') {
            query += " ORDER BY `x`.`created_on` ";
        } else if (status != '') {
            if (status == 2) {
                query += " AND (x.tport_status = '0' OR x.tport_status = '2')";
            } else {
                query += " AND x.tport_status = '" + status + "'";
            }
        } else {
            query += " ORDER BY x.`id` ";
        }

        query += sortby;
        $.ajax({
            url: "excels/mng_crdtr_transport_all_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                trnsprt_type: trnsprt_type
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
                link.download = 'mng_crdtr_transport_all_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            },
            complete: function() {
                $('.erp-loader').html('');
            }
        })
        allActivity("All Excel Data");
    }

    // All Activity
    var module = "Master Data";
    var sub_module = "General";
    var sub_sub_module = "Manage Creditors";
    var sub_sub_module2 = "Manage Creditor";
    var module_dtls = "master/creditor/mng_crdtr_transport.php";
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
</script>