<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once '../../new_header.php';
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
//FOR COUNTING.....
$recheck = mysqli_query($con, "SELECT x.`id` FROM `prj_optr_master` x LEFT JOIN `prj_optr_prjdetails` d ON x.`id`=d.`optrmstrid` LEFT JOIN `prj_project` y ON d.`prjid`=y.`id` LEFT JOIN `prj_subproject` z ON d.`subprjid`=z.`id` LEFT JOIN `prj_state` a ON d.`stateid` = a.`id` LEFT JOIN `prj_district` b ON d.`distid` = b.`id` LEFT JOIN `prj_block` c ON d.`blockid` = c.`id` LEFT JOIN `prj_village` h ON d.`villageid` = h.`id` LEFT JOIN `prj_gpanchayat` i ON d.`gpid` = i.`id` LEFT JOIN `prj_order_add` f ON d.`habitatid` = f.`id` LEFT JOIN `mstr_emp` g ON x.`enteredby` = g.`id` LEFT JOIN (SELECT `optrid`, MAX(approvaldate) AS max_time FROM `prj_optr_approval_details` GROUP BY `optrid`) latest_e ON x.`operatorid` = latest_e.`optrid` LEFT JOIN `prj_optr_approval_details` e ON x.`operatorid` = e.`optrid` AND latest_e.max_time = e.`approvaldate` WHERE x.`approvalstatus` = '3' AND e.`approvedby` = '$sessionid'");

$hold = mysqli_query($con, "SELECT x.`id` as xid,d.*,f.id as fId FROM `prj_optr_master` x LEFT JOIN `prj_optr_prjdetails` d ON x.`id`=d.`optrmstrid` LEFT JOIN `prj_project` y ON d.`prjid`=y.`id` LEFT JOIN`prj_subproject` z ON d.`subprjid`=z.`id` LEFT JOIN `prj_state` a ON d.`stateid` = a.`id` LEFT JOIN `prj_district` b ON d.`distid` = b.`id` LEFT JOIN `prj_block` c ON d.`blockid` = c.`id` LEFT JOIN `prj_village` h ON d.`villageid` = h.`id` LEFT JOIN `prj_gpanchayat` i ON d.`gpid` = i.`id` LEFT JOIN `prj_order_add` f ON d.`habitatid` = f.`id` LEFT JOIN `mstr_emp` g ON x.`enteredby` = g.`id` LEFT JOIN `prj_optr_approval_details` e ON x.`operatorid` = e.`optrid` WHERE x.approvalstatus='4' AND e.approvedby = '$sessionid' AND e.approvalstatus= '4'");

$tot_hold = mysqli_num_rows($hold);
$tot_recheck = mysqli_num_rows($recheck);


$oprtr_type      = isset($_GET['oprtr_type']) ? $_GET['oprtr_type'] : 'pending';
$sessionid       = $_SESSION['ERP_SESS_ID'];
$url             = 'finance/addoperator/operator_pending.php';
$menuid          = getMenuById($con, $url);
$table           = "prj_optr_master";
$field           = "approvalstatus";
$field2          = "stage_no";
$sub_prjvar      = 'subprjid';
$crt_empid       = "enteredby";
$historytable    = "prj_optr_approval_details";
$typefield       = '';
$typevalue       = '';
$dtlstable       = "prj_optr_approval_details";
$dtlsrefidcol    = "optrid";
$dtlsapprovercol = "approvedby";
$dtlsstatuscol   = "approvalstatus";
$tblid           = 'operatorid';
$amntfield       = '';
$stgColNmHistory = "stage_no";
$orgnid_nm       = "orgid";
$totl            = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stgColNmHistory, $orgnid_nm);
?>
<style>
    .side {
        display: flex;
        justify-content: flex-end;
    }
</style>
<link rel="stylesheet" type="text/css" href="css/operator.css">
<title>Operator Pending: Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <li class="<?php echo ($oprtr_type == 'pending') ? 'active' : ''; ?>"><a href="operator_pending.php" aria-expanded="true">Pending <span class="badge"><?php echo $totl[0]; ?></span></a></li>
                                <li class="<?php echo ($oprtr_type == 'recheck') ? 'active' : ''; ?>"><a href="operator_pending.php?oprtr_type=recheck" aria-expanded="false">Recheck<span class="badge"><?php echo $tot_recheck; ?></span></a></li>
                                <li class="<?php echo ($oprtr_type == 'hold') ? 'active' : ''; ?>"><a href="operator_pending.php?oprtr_type=hold" aria-expanded="false">Hold<span class="badge"><?php echo $tot_hold; ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <h4 class="fw-bolder m-0 mt-1 pt-1 text-center">Pending Operator List</h4>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <input type="hidden" name="oprtr_type" id="oprtr_type" value="<?php echo $_GET['oprtr_type'] ?>">
                                <input type="hidden" id="tabValue" value="">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcelall()" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <form class="" name="search" method="get" action="">
                                        <div class="row"  style=" padding-right: 10px;">
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <div class="input-group date">
                                                        <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <div class="input-group date">
                                                        <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="oprtnm" id="oprtnm" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Operator Name</option>
                                                        <?php
                                                        $oprt_list = mysqli_query($con, "SELECT DISTINCT id,operatorname FROM prj_optr_master ORDER BY id ASC");
                                                        while ($optr = mysqli_fetch_object($oprt_list)) {
                                                            echo "<option value='$optr->id'>$optr->operatorname</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="orgnm" id="orgnm" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Organisation</option>
                                                        <?php
                                                        $project_list = mysqli_query($con, "SELECT DISTINCT x.orgid, o.organisation FROM prj_optr_prjdetails AS x JOIN prj_organisation AS o ON o.id = x.orgid ORDER BY `organisation`");
                                                        while ($project = mysqli_fetch_object($project_list)) {
                                                            echo "<option value='$project->orgid' $selected>$project->organisation</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="projectnm" id="projectnm" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Project</option>
                                                        <?php
                                                        $project_list = mysqli_query($con, "SELECT DISTINCT o.id, o.pname FROM prj_optr_prjdetails AS x JOIN prj_project AS o ON o.id = x.prjid ORDER BY `pname` ASC");
                                                        while ($project = mysqli_fetch_object($project_list)) {
                                                            echo "<option value='$project->id' $selected>$project->pname</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="subprjnm" id="subprjnm" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Sub Project</option>
                                                        <?php
                                                        $subproject_list = mysqli_query($con, "SELECT DISTINCT o.id, o.spname FROM prj_optr_prjdetails AS x JOIN prj_subproject AS o ON o.id = x.subprjid ORDER BY `spname` ASC");
                                                        while ($subproject = mysqli_fetch_object($subproject_list)) {
                                                            echo "<option value='$subproject->id' $selected>$subproject->spname</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="state" id="state" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">State </option>
                                                        <?php
                                                        $state_list = mysqli_query($con, "SELECT DISTINCT o.id, o.sname FROM prj_optr_prjdetails AS x JOIN prj_state AS o ON o.id = x.stateid ORDER BY `sname` ASC");
                                                        while ($state = mysqli_fetch_object($state_list)) {
                                                            echo "<option value='$state->id' $selected>$state->sname</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="dist" id="dist" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">District </option>
                                                        <?php
                                                        $dist_list = mysqli_query($con, "SELECT DISTINCT o.id, o.distname FROM prj_optr_prjdetails AS x JOIN prj_district AS o ON o.id = x.distid ORDER BY `distname` ASC");
                                                        while ($dist = mysqli_fetch_object($dist_list)) {
                                                            echo "<option value='$dist->id' $selected>$dist->distname</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="block" id="block" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Block </option>
                                                        <?php
                                                        $block_list = mysqli_query($con, "SELECT DISTINCT o.id, o.blockname FROM prj_optr_prjdetails AS x JOIN prj_block AS o ON o.id = x.blockid ORDER BY `blockname` ASC");
                                                        while ($block = mysqli_fetch_object($block_list)) {
                                                            echo "<option value='$block->id' $selected>$block->blockname</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="village" id="village" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Village </option>
                                                        <?php
                                                        $village_list = mysqli_query($con, "SELECT DISTINCT o.id, o.villagename FROM prj_optr_prjdetails AS x JOIN prj_village AS o ON o.id = x.villageid ORDER BY `villagename` ASC");
                                                        while ($village = mysqli_fetch_object($village_list)) {
                                                            echo "<option value='$village->id' $selected>$village->villagename</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="gampach" id="gampach" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Gam panchayat </option>
                                                        <?php
                                                        $gp_list = mysqli_query($con, "SELECT DISTINCT o.id, o.gpname FROM prj_optr_prjdetails AS x JOIN prj_gpanchayat AS o ON o.id = x.gpid ORDER BY `gpname` ASC");
                                                        while ($gp = mysqli_fetch_object($gp_list)) {
                                                            echo "<option value='$gp->id' $selected>$gp->gpname</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="habitat" id="habitat" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Habitat </option>
                                                        <?php
                                                        $habitat_list = mysqli_query($con, "SELECT DISTINCT o.id, o.habitatname FROM prj_optr_prjdetails AS x JOIN prj_order_add AS o ON o.id = x.habitatid ORDER BY `habitatname` ASC");
                                                        while ($habitat = mysqli_fetch_object($habitat_list)) {
                                                            echo "<option value='$habitat->id' $selected>$habitat->habitatname</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <select name="creatby" id="creatby" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Created By</option>
                                                        <?php echo getEmployeeselectOption($con); ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <!-- <label for="status"><b>Status :</b></label> -->
                                                    <select name="status" id="status" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Status</option>
                                                        <option value="'0','2'">Pending</option>
                                                        <option value="1">Approved</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="6">Reject</option>
                                                        <option value="4">Hold</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="input-group mb-1 custom-search-form ">
                                                    <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <div class="form-group mb-1">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onchange="load_data()">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="pull-right">
                                                    <a class="btn btn-info mr-1 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                    </form>
                                </div>
                            </div>
                            <div class="panel-body p-1">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100"
                                        id="listing_tableID1">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center sorting" id="id">Sl No.</th>
                                                <th class="text-center sorting" id="req_no">Request No.</th>
                                                <th class="text-center sorting" id="optrnm">Operator</th>
                                                <th class="text-center sorting" id="orgnm">Organisation</th>
                                                <th class="text-center sorting" id="prjnm">Project</th>
                                                <th class="text-center sorting" id="subprjnm">Sub Project</th>
                                                <th class="text-center sorting" id="state">State</th>
                                                <th class="text-center sorting" id="district">District</th>
                                                <th class="text-center sorting" id="block">Block</th>
                                                <th class="text-center sorting" id="village">Village</th>
                                                <th class="text-center sorting" id="gampach">Gp</th>
                                                <th class="text-center sorting" id="habitat">Habitat</th>
                                                <th class="text-center sorting" id="created_by">Created By</th>
                                                <th class="text-center sorting" id="created_on">Created On</th>
                                                <th class="text-center sorting" id="sts">Status</th>
                                                <th class="text-center sorting" id="stg">Status Details</th>
                                                <th class="text-center sorting" id="act">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody id="all_data">
                                            <?php
                                            if ($_GET['oprtr_type'] == 'hold') {
                                                $res = "SELECT x.*,x.`id` as xid,d.*,f.id as fId FROM `prj_optr_master` x LEFT JOIN `prj_optr_prjdetails` d ON x.`id`=d.`optrmstrid` LEFT JOIN `prj_organisation` o ON d.`orgid` = o.`id` LEFT JOIN `prj_project` y ON d.`prjid`=y.`id` LEFT JOIN`prj_subproject` z ON d.`subprjid`=z.`id` LEFT JOIN `prj_state` a ON d.`stateid` = a.`id` LEFT JOIN `prj_district` b ON d.`distid` = b.`id` LEFT JOIN `prj_block` c ON d.`blockid` = c.`id` LEFT JOIN `prj_village` h ON d.`villageid` = h.`id` LEFT JOIN `prj_gpanchayat` i ON d.`gpid` = i.`id` LEFT JOIN `prj_order_add` f ON d.`habitatid` = f.`id` LEFT JOIN `mstr_emp` g ON x.`enteredby` = g.`id` LEFT JOIN `prj_optr_approval_details` e ON x.`operatorid` = e.`optrid` WHERE x.approvalstatus='4' AND e.approvedby = '$sessionid' AND e.approvalstatus= '4'";
                                            } elseif ($_GET['oprtr_type'] == 'recheck') {
                                                $res = "SELECT x.*,x.`id` as xid,d.*,f.id as fId,f.habitatname FROM `prj_optr_master` x LEFT JOIN `prj_optr_prjdetails` d ON x.`id`=d.`optrmstrid` LEFT JOIN `prj_organisation` o ON d.`orgid` = o.`id` LEFT JOIN `prj_project` y ON d.`prjid`=y.`id` LEFT JOIN `prj_subproject` z ON d.`subprjid`=z.`id` LEFT JOIN `prj_state` a ON d.`stateid` = a.`id` LEFT JOIN `prj_district` b ON d.`distid` = b.`id` LEFT JOIN `prj_block` c ON d.`blockid` = c.`id` LEFT JOIN `prj_village` h ON d.`villageid` = h.`id` LEFT JOIN `prj_gpanchayat` i ON d.`gpid` = i.`id` LEFT JOIN `prj_order_add` f ON d.`habitatid` = f.`id` LEFT JOIN `mstr_emp` g ON x.`enteredby` = g.`id` LEFT JOIN (SELECT `optrid`, MAX(approvaldate) AS max_time FROM `prj_optr_approval_details` GROUP BY `optrid`) latest_e ON x.`operatorid` = latest_e.`optrid` LEFT JOIN `prj_optr_approval_details` e ON x.`operatorid` = e.`optrid` AND latest_e.max_time = e.`approvaldate` WHERE x.`approvalstatus` = '3' AND e.`approvedby` = '$sessionid'";
                                            } else {
                                                $stats = "(x.`approvalstatus` = '0' OR x.`approvalstatus` = '2')";

                                                $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";

                                                $result1 = mysqli_query($con, $sql);
                                                $stage_details = mysqli_fetch_object($result1);
                                                $stage_no = $stage_details->stage_no;
                                                $prllel_id = $stage_details->is_parallel;
                                                $min_amnt = $stage_details->min_amt;
                                                $max_amnt = $stage_details->max_amt;
                                                $totalapprovalstage = getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);
                                                if ($stage_no == 0) {
                                                    if ($prllel_id == '1') {
                                                        $stagevalue = $totalapprovalstage - 1;
                                                        $res = "SELECT x.*,x.`id` AS xid,d.*,f.`id` AS fId FROM `prj_optr_master` x LEFT JOIN `prj_optr_prjdetails` d ON x.`id` = d.`optrmstrid` LEFT JOIN `prj_organisation` o ON d.`orgid` = o.`id` LEFT JOIN `prj_project` y ON d.`prjid` = y.`id` LEFT JOIN `prj_subproject` z ON d.`subprjid` = z.`id` LEFT JOIN `prj_state` a ON d.`stateid` = a.`id` LEFT JOIN `prj_district` b ON d.`distid` = b.`id` LEFT JOIN `prj_block` c ON d.`blockid` = c.`id` LEFT JOIN `prj_village` h ON d.`villageid` = h.`id` LEFT JOIN `prj_gpanchayat` i ON d.`gpid` = i.`id` LEFT JOIN `prj_order_add` f ON d.`habitatid` = f.`id` LEFT JOIN `mstr_emp` g ON x.`enteredby` = g.`id` WHERE $stats AND (x.stage_no = '$stagevalue' OR x.stage_no < '$stagevalue')";
                                                    } else {
                                                        $res = "SELECT x.*,x.`id` AS xid,d.*,f.`id` AS fId FROM `prj_optr_master` x LEFT JOIN `prj_optr_prjdetails` d ON x.`id` = d.`optrmstrid` LEFT JOIN `prj_organisation` o ON d.`orgid` = o.`id` LEFT JOIN `prj_project` y ON d.`prjid` = y.`id` LEFT JOIN `prj_subproject` z ON d.`subprjid` = z.`id` LEFT JOIN `prj_state` a ON d.`stateid` = a.`id` LEFT JOIN `prj_district` b ON d.`distid` = b.`id` LEFT JOIN `prj_block` c ON d.`blockid` = c.`id` LEFT JOIN `prj_village` h ON d.`villageid` = h.`id` LEFT JOIN `prj_gpanchayat` i ON d.`gpid` = i.`id` LEFT JOIN `prj_order_add` f ON d.`habitatid` = f.`id` LEFT JOIN `mstr_emp` g ON x.`enteredby` = g.`id` WHERE $stats";
                                                    }
                                                } else {

                                                    if ($prllel_id == '1') {
                                                        $stagevalue = $stage_no - 1;
                                                        $stageval = $totalapprovalstage - 1;
                                                        $res = "SELECT x.*,x.`id` AS xid,d.*,f.`id` AS fId FROM `prj_optr_master` x LEFT JOIN `prj_optr_prjdetails` d ON x.`id` = d.`optrmstrid` LEFT JOIN `prj_organisation` o ON d.`orgid` = o.`id` LEFT JOIN `prj_project` y ON d.`prjid` = y.`id` LEFT JOIN `prj_subproject` z ON d.`subprjid` = z.`id` LEFT JOIN `prj_state` a ON d.`stateid` = a.`id` LEFT JOIN `prj_district` b ON d.`distid` = b.`id` LEFT JOIN `prj_block` c ON d.`blockid` = c.`id` LEFT JOIN `prj_village` h ON d.`villageid` = h.`id` LEFT JOIN `prj_gpanchayat` i ON d.`gpid` = i.`id` LEFT JOIN `prj_order_add` f ON d.`habitatid` = f.`id` LEFT JOIN `mstr_emp` g ON x.`enteredby` = g.`id` WHERE $stats AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
                                                    } else {
                                                        $res = "SELECT x.*,x.`id` AS xid,d.*,f.`id` AS fId FROM `prj_optr_master` x LEFT JOIN `prj_optr_prjdetails` d ON x.`id` = d.`optrmstrid` LEFT JOIN `prj_organisation` o ON d.`orgid` = o.`id` LEFT JOIN `prj_project` y ON d.`prjid` = y.`id` LEFT JOIN `prj_subproject` z ON d.`subprjid` = z.`id` LEFT JOIN `prj_state` a ON d.`stateid` = a.`id` LEFT JOIN `prj_district` b ON d.`distid` = b.`id` LEFT JOIN `prj_block` c ON d.`blockid` = c.`id` LEFT JOIN `prj_village` h ON d.`villageid` = h.`id` LEFT JOIN `prj_gpanchayat` i ON d.`gpid` = i.`id` LEFT JOIN `prj_order_add` f ON d.`habitatid` = f.`id` LEFT JOIN `mstr_emp` g ON x.`enteredby` = g.`id` WHERE $stats";
                                                    }
                                                }
                                            }

                                            $encodedSql = base64_encode($res);
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                                <!-- </div> -->
                                <!-- </div> -->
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
    //tooltip mouseover PDF / xsl
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    // Table column filter dynamic 
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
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
                $('#listing_tableID1 td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID1 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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
    $(document).ready(function() {
        var genType = getParameterByName('oprtr_type') || 'all';
        var intValue = getTabValueByGenType(genType);
        getPagination(intValue);

        function getPagination(intValue) {
            $("#tabValue").val(intValue);
        }

        function getParameterByName(name, url) {
            if (!url) url = window.location.href;
            name = name.replace(/[\[\]]/g, '\\$&');
            var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                results = regex.exec(url);
            if (!results) return null;
            if (!results[2]) return '';
            return decodeURIComponent(results[2].replace(/\+/g, ' '));
        }

        function getTabValueByGenType(genType) {
            switch (genType) {
                case 'recheck':
                    return '3';
                case 'hold':
                    return '44';
                default:
                    return '0'; // Default to 'all'
            }
        }
    });
    var module = "Finance";
    var sub_module = "Operator Payment";
    var sub_sub_module = "Pending Operator";
    var sub_sub_module2 = "Pending Operator List";
    var module_dtls = "finance/addoperator/operator_pending.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

    function downloadexcel() {
        var query = "<?php echo $encodedSql; ?>";
        var tabValue = $('#tabValue').val();
        var operatornm = $('#oprtnm').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var orgnm = $("#orgnm").val();
        var project = $("#projectnm").val();
        var subprj = $("#subprjnm").val();
        var state = $("#state").val();
        var district = $("#dist").val();
        var block = $("#block").val();
        var village = $("#village").val();
        var gp = $("#gampach").val();
        var habitat = $("#habitat").val();
        var creatby = $('#creatby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/addoperator/operator_excel.php?query=" + query + "&tabValue=" + tabValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&operatornm=" + operatornm + "&orgnm=" + orgnm + "&project=" + project + "&subprj=" + subprj + "&state=" + state + "&district=" + district + "&block=" + block + "&village=" + village + "&gp=" + gp + "&habitat=" + habitat + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all);
        allActivity('Excel Data');
    }

    function downloadexcelall() {
        var query = "<?php echo $encodedSql; ?>";
        var tabValue = $('#tabValue').val();
        var operatornm = $('#oprtnm').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var orgnm = $("#orgnm").val();
        var project = $("#projectnm").val();
        var subprj = $("#subprjnm").val();
        var state = $("#state").val();
        var district = $("#dist").val();
        var block = $("#block").val();
        var village = $("#village").val();
        var gp = $("#gampach").val();
        var habitat = $("#habitat").val();
        var creatby = $('#creatby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/addoperator/operator_excelall.php?query=" + query + "&tabValue=" + tabValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&operatornm=" + operatornm + "&orgnm=" + orgnm + "&project=" + project + "&subprj=" + subprj + "&state=" + state + "&district=" + district + "&block=" + block + "&village=" + village + "&gp=" + gp + "&habitat=" + habitat + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all);
        allActivity('All Excel Data');
    }

    function downloadpdf() {
        var query = "<?php echo $encodedSql; ?>";
        var tabValue = $('#tabValue').val();
        var operatornm = $('#oprtnm').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var orgnm = $("#orgnm").val();
        var project = $("#projectnm").val();
        var subprj = $("#subprjnm").val();
        var state = $("#state").val();
        var district = $("#dist").val();
        var block = $("#block").val();
        var village = $("#village").val();
        var gp = $("#gampach").val();
        var habitat = $("#habitat").val();
        var creatby = $('#creatby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();
        var url = "<?php echo SITE_URL; ?>/basic/finance/addoperator/operator_pdf.php?query=" + query + "&tabValue=" + tabValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&operatornm=" + operatornm + "&orgnm=" + orgnm + "&project=" + project + "&subprj=" + subprj + "&state=" + state + "&district=" + district + "&block=" + block + "&village=" + village + "&gp=" + gp + "&habitat=" + habitat + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all;
        window.open(url, '_blank');
        allActivity('PDF Data');
    }
    // AJAX function to all activity | Santosh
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
    //end

    $('.date').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: 'DD-MM-YYYY',
        icons: {
            time: 'fa-sharp fa-solid fa-alarm-clock',
            date: 'fa-duotone fa-trash-can',
            up: 'fa fa-chevron-up',
            down: 'fa fa-chevron-down',
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-chevron-up',
            clear: 'fa fa-trash',
            close: 'fa fa-close'
        },
    });

    // reverse the date format from dd-mm-yyyy to yyyy-mm-dd due to database format
    function formtoDate(date) {
        return date.split("-").reverse().join("-");
    }

    function load_data(current, start) {
        $('#listing_tableID1 td, #listing_tableID1 th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var operatornm = $('#oprtnm').val();
        var fromDate = formtoDate($("#from_date").val());
        var toDate = formtoDate($("#to_date").val());
        var orgnm = $("#orgnm").val();
        var project = $("#projectnm").val();
        var subprj = $("#subprjnm").val();
        var state = $("#state").val();
        var district = $("#dist").val();
        var block = $("#block").val();
        var village = $("#village").val();
        var gp = $("#gampach").val();
        var habitat = $("#habitat").val();
        var creatby = $('#creatby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.createdon) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (operatornm) {
            query += " AND x.id = '" + operatornm + "' ";
        }
        if (orgnm) {
            query += " AND d.orgid = '" + orgnm + "' ";
        }
        if (project) {
            query += " AND y.id = '" + project + "' ";
        }
        if (subprj) {
            query += " AND z.id  = '" + subprj + "' ";
        }
        if (state) {
            query += " AND a.id = '" + state + "' ";
        }
        if (district) {
            query += " AND b.id = '" + district + "' ";
        }
        if (block) {
            query += " AND c.id = '" + block + "' ";
        }
        if (village) {
            query += " AND h.id = '" + village + "' ";
        }
        if (gp) {
            query += " AND i.id = '" + gp + "' ";
        }
        if (habitat) {
            query += " AND f.id = '" + habitat + "' ";
        }
        if (creatby) {
            query += " AND g.id = '" + creatby + "' ";
        }
        if (status) {
            query += " AND x.`approvalstatus` IN (" + status + ") ";
        }

        if (search_input_all != '') {
            var possible_formats = [
                'DD/MM/YYYY',
                'DD-MM-YYYY',
                'YYYY/MM/DD',
                'YYYY-MM-DD',
                'DD-MM-YYYY HH:mm:ss',
                'DD/MM/YYYY HH:mm:ss'
            ];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND (DATE(x.createdon) = '" + search_input_all1 + "')";

                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND (x.operatorname LIKE '%" + search_input_all + "%' || o.organisation LIKE '%" + search_input_all + "%' || y.pname LIKE '%" + search_input_all + "%' || z.spname LIKE '%" + search_input_all + "%' ||  a.sname LIKE '%" + search_input_all + "%' ||  b.distname LIKE '%" + search_input_all + "%' ||  c.blockname LIKE '%" + search_input_all + "%' ||  h.villagename LIKE '%" + search_input_all + "%' ||  i.gpname LIKE '%" + search_input_all + "%' ||  f.habitatname LIKE '%" + search_input_all + "%' || g.fullname LIKE '%" + search_input_all + "%' )";
            }
        }


        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();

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
        if (field == 'optrnm') {
            query += " ORDER BY x.operatorname";
        }
        if (field == 'orgnm') {
            query += " ORDER BY o.organisation";
        }
        if (field == 'prjnm') {
            query += " ORDER BY y.pname";
        }
        if (field == 'subprjnm') {
            query += " ORDER BY z.spname";
        }
        if (field == 'state') {
            query += " ORDER BY a.sname";
        }
        if (field == 'district') {
            query += " ORDER BY b.distname";
        }
        if (field == 'block') {
            query += " ORDER BY c.blockname";
        }
        if (field == 'village') {
            query += " ORDER BY h.villagename";
        }
        if (field == 'gampach') {
            query += " ORDER BY i.gpname";
        }
        if (field == 'habitat') {
            query += " ORDER BY f.habitatname";
        }
        if (field == 'created_on') {
            query += " ORDER BY x.createdon";
        }
        if (field == 'created_by') {
            query += " ORDER BY x.enteredby";
        }
        if (field == 'sts') {
            query += " ORDER BY x.id";
        }
        if (field == 'stg') {
            query += " ORDER BY x.id";
        }
        if (field == 'id' || field == 'act' || field == 'req_no') {
            query += " ORDER BY x.`id`";
        }

        query += sortby;
        // alert(query);
        $.ajax({
            url: "operator_pagination.php",
            method: "POST",
            data: {
                query: query,
                page: pgNo,
                limit: limit,
                tab_ID: tab_ID,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                //console.log(data);
                var obj = jQuery.parseJSON(data);
                $('#all_data').html(obj['tbl']);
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
        $('#listing_tableID1 th').addClass('sorting');
    });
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
</script>