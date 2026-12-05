<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include('../../workflownotif.php');
  include_once('../../approvalmatrixfunction.php');
?>
<?php require_once('../../new_header.php'); 
   $empid = $_SESSION['ERP_SESS_ID'];
?>

<script>
$(document).ready(function() {
    startclock();
})
</script>

<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<style type="text/css">
    #page-wrapper,
    #pageContent,
    .tabbed-panel,
    #alltab {
        max-width: 100%;
    }

    #alltab #listing_reqtab.table-responsive {
        width: 100%;
        max-width: 100%;
        max-height: 68vh;
        overflow-x: auto !important;
        overflow-y: auto !important;
        display: block;
    }

    #pro_id {
        width: 100%;
        margin-bottom: 0;
    }

    #pro_id th,
    #pro_id td {
        white-space: nowrap;
        vertical-align: middle;
    }

    #pro_id td.approval-stage {
        white-space: normal;
        min-width: 190px;
    }

    #pro_id thead,
    #pro_id thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #cccaca;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #pro_id thead,
        #pro_id thead th {
            top: 0px;
        }
    }
</style>
<title>RENT APPROVAL : Suryam Group</title>
<?php

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "rent_approval";
$histrytable = "rent_apprvl_stgs";
$dtlstable="rent_apprvl_stgs";
$status = "check_status";
$stage = "stage_no";
$created_by = "req_no_rt_by";
$tblid = 'id';
$dtlsrefidcol = "rent_req_id";
$dtlsstatuscol = "check_status";
$dtlsapprovercol ="approved_by";
$url = "rent/panel/mng_rent_apprvl.php";
$menuid = getMenuById($con, $url);
$emp_id = $sessionid;
$amntfield = "rate";
$stageColNmHistory = "stage_no";
$orgnist = "orgnist";
$sub_prj_id = "sub_prj_id";
$group_id = "group_id";
$pending_count = gettotal_pendingcount($con,$maintable,$status,$stage,$menuid,$sub_prj_id,$created_by,$histrytable, '','',$dtlstable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnist,$group_id);

if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 pull-left px-2">
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type']?>">

                        <?php
                                    $allquery = mysqli_query($con,"SELECT id FROM rent_approval");
                                    $allrec = mysqli_num_rows($allquery);
                                    
                                    $apprvquery = mysqli_query($con,"SELECT id FROM rent_approval WHERE `check_status` = '1' AND `req_no_rt_by`='$sessionid' ");
                                    $apprvrec = mysqli_num_rows($apprvquery);

                                    $holdquery = mysqli_query($con,"SELECT x.id as rentid, h.rent_req_id as foreingid, h.check_status, h.approved_by as hc_by FROM rent_approval x LEFT JOIN rent_apprvl_stgs as h ON x.id = h.rent_req_id WHERE h.check_status = '4' AND x.check_status= '4' AND h.approved_by ='" . $sessionid . " '");
                                    $holdrec = mysqli_num_rows($holdquery);

                                    $recheckquery = mysqli_query($con,"SELECT x.id FROM rent_approval x WHERE x.`req_no_rt_by`='$sessionid' AND `check_status`='3'");
                                    $rchkrec = mysqli_num_rows($recheckquery);

                                    $rejcquery = mysqli_query($con,"SELECT x.id FROM rent_approval x WHERE x.`check_status` = '6'");
                                    $rejcrec = mysqli_num_rows($rejcquery);
                                    
                                ?>
                            <ul class="nav nav-tabs"  id="menu">
                                <li class="active" id="menu_all"><a href="mng_rent_apprvl.php?pg_type=all" class="btn btn-md" onclick="tabfunction('10')">All <span class="badge"><?php echo $allrec; ?></span></a></li>

                                <li class="" id="menu_apprv"><a href="mng_rent_apprvl.php?pg_type=approve" class="btn btn-md" onclick="tabfunction('1')">Approved <span class="badge">  <?php echo $apprvrec; ?></span></a></li>

                                <li class="" id="menu_pending"><a href="mng_rent_apprvl.php?pg_type=pending" class="btn btn-md" onclick="tabfunction('0')">My Pending <span class="badge"><?php   echo $pcount; ?></span></a></li>

                                <li class="" id="menu_hold"><a href="mng_rent_apprvl.php?pg_type=hold" class="btn btn-md" onclick="tabfunction('2')">My Hold <span class="badge"><?php echo $holdrec; ?>
                                </span></a></li>

                                <li class="" id="menu_cancel"><a href="mng_rent_apprvl.php?pg_type=reject" class="btn btn-md" onclick="tabfunction('3')">My Reject <span class="badge"> <?php echo $rejcrec; ?></span></a></li>

                                <li class="" id="menu_recheck"><a href="mng_rent_apprvl.php?pg_type=recheck" class="btn btn-md" onclick="tabfunction('4')">My Recheck <span class="badge"><?php echo $rchkrec; ?></span></a></li>
                            </ul>

                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Manage Rent Approval</h4>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id"
                                    value=<?php echo $_SESSION['ERP_SESS_ID'];?>>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="add_rent_apprvl.php" class="btn btn-primary btn-xs fw-bolder">Add Rent
                                Approval</a>
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>

                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <div class="row" style="margin-left: 0; margin-right: 0; padding: 10px 5px 0 5px;">
                                        <input type="hidden" id="currentstatus" value="">
                                        <input type="hidden" id="sess_id" value="<?php echo $empid; ?>">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="from_date" id="from_date" class="form-control"
                                                    placeholder="From Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="to_date" id="to_date" class="form-control"
                                                    placeholder="To Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group ">
                                                <select name="slctorg" class="form-control select2" id="slctorg"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Oraganisation</option>
                                                    <?php $slctqry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation");
                                                    while ($fetchorg= mysqli_fetch_object($slctqry)) { ?>
                                                    <option value="<?php echo $fetchorg->id; ?>">
                                                        <?php echo $fetchorg->organisation; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="rntcd" class="form-control select2" id="rntcd" onChange="load_data('', 0)">
                                                    <option value="">--Select Req No--</option>
                                                    <?php
                                                        $gtrntcd = mysqli_query($con, "SELECT `req_no_rt` FROM `rent_approval` ORDER BY `req_no_rt` ASC");
                                                        while ($fthrntcd = mysqli_fetch_object($gtrntcd)) {
                                                        $selected = ( $fthrntcd->req_no_rt==$_GET['req_no_rt'] ? ' selected' : '' );
                                                        echo '<option value="'.$fthrntcd->req_no_rt.'"'.$selected.'>'.$fthrntcd->req_no_rt.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="req_no_rt_by" class="form-control select2" id="req_no_rt_by" onChange="load_data('', 0)">
                                                    <option value="">--Select Req By--</option>
                                                    <?php
                                                        $gtreqby = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                                        while ($fthtreqby = mysqli_fetch_object($gtreqby)) {
                                                        $selected = ( $fthtreqby->id==$_GET['req_no_rt_by'] ? ' selected' : '' );
                                                        echo '<option value="'.$fthtreqby->id.'"'.$selected.'>'.$fthtreqby->fullname.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select class="form-control select2" name="projectnm" id="projectnm" onChange="load_data('', 0)">
                                                    <option value="">-- Select Project-- </option>
                                                    <?php
                                                        $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` ORDER BY `pname` ASC");
                                                        while ($fthpnm = mysqli_fetch_object($gtpnm)) {
                                                        $selected = ( $fthpnm->id==$_GET['projectnm'] ? ' selected' : '' );
                                                        echo '<option value="'.$fthpnm->id.'"'.$selected.'>'.$fthpnm->pname.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select id="subprojectid" name="subproject" class="form-control select2" onChange="load_data('', 0)">
                                                    <option value="">--Select sub project--</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="rent_type" class="form-control select2" id="rent_type" onChange="load_data('', 0)">
                                                    <option value="">--- Select Type---</option>
                                                    <option value="Machine">Machine</option>
                                                    <option value="House & Building">House & Building</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="purpose" class="form-control select2" id="purpose" onChange="load_data('', 0)">
                                                    <option value="">--Select purpose--</option>
                                                    <option value="Project Work">Project Work</option>
                                                    <option value="For Office">For Office</option>
                                                    <option value="For Godown">For Godown</option>
                                                    <option value="For Staff room">For Staff room</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="owner_id" id="owner_id" class="form-control select2" onChange="load_data('', 0)">
                                                    <option value="">--Select Owner--</option>
                                                    <?php
                                                        $ownr = mysqli_query($con, "SELECT * FROM  `prj_creditor` WHERE `group_subtype`='73' AND `cred_status`='1' AND `status` = '1' ");
                                                        while ($rowownr = mysqli_fetch_object($ownr)) {
                                                        $selected = ( $rowownr->id==$_GET['owner_id'] ? ' selected' : '' );
                                                        echo '<option value="'.$rowownr->id.'"'.$selected.'>'.$rowownr->companynm.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="rntrt" id="rntrt" class="form-control select2" onChange="load_data('', 0)">
                                                    <option value="">--Select Rent Rate --</option>
                                                    <?php
                                                        $rate = mysqli_query($con, "SELECT rate FROM  `rent_approval`");
                                                        while ($rowrate = mysqli_fetch_object($rate)) {
                                                        $selected = ( $rowrate->rate==$_GET['rate'] ? ' selected' : '' );
                                                        echo '<option value="'.$rowrate->rate.'"'.$selected.'>'.$rowrate->rate.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <select name="mode" id="mode" class="form-control select2" onChange="load_data('', 0)">
                                                    <option value="">--Select Mode--</option>
                                                    <option value="Hour">Hour</option>
                                                    <option value="Day">Day</option>
                                                    <option value="Week">Week</option>
                                                    <option value="Month">Month</option>
                                                    <option value="Quarterly">Quarterly</option>
                                                    <option value="Half Yearly">Half Yearly</option>
                                                    <option value="Annually">Annually</option>
                                                </select>
                                            </div>
                                        </div>
                                        <?php
                                        $tttype = $_GET['pg_type'] ;?>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="status" class="form-control select2" id="status"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Status</option>
                                                    <option value="0">Pending</option>
                                                    <option value="1">Approved</option>
                                                    <option value="4">Hold</option>
                                                    <option value="3">Recheck</option>
                                                    <option value="6">Reject</option>

                                                </select>

                                            </div>

                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group input-group ">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control"
                                                    placeholder="Search " onkeyup="load_data('', 0)">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                        onClick="load_data('', 0)"><i
                                                            class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6">
                                            <div class="num_rows">
                                                <select class="form-control" name="state" id="maxRows"
                                                    onChange="load_data()">
                                                    
                                                    <option value="10"
                                                        <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10
                                                    </option>
                                                    <option value="25"
                                                        <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25
                                                    </option>
                                                    <option value="50"
                                                        <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50
                                                    </option>
                                                    <option value="100"
                                                        <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100
                                                    </option>
                                                    <option value="200"
                                                        <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-2 col-xs-4" style="position: relative;">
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
                                </div>
                                <input id="query" type="hidden" />
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">
                                            <th class="text-center" id="sl_no">Sl. No.</th>
                                            <th class="text-center" id="org">Organisation.</th>
                                            <th class="text-center" id="req_no">Req No.</th>
                                            <th class="text-center" id="cdate">Created Dt.</th>
                                            <th class="text-center" id="req_by">Req By</th>
                                            <th class="text-center" id="project">Project</th>
                                            <th class="text-center" id="sub_project">Sub Project</th>
                                            <th class="text-center" id="type">Type</th>
                                            <th class="text-center" id="purpose">Purpose</th>
                                            <th class="text-center" id="owner">Owner</th>
                                            <th class="text-center" id="rate">Rent Rate</th>
                                            <th class="text-center" id="mode">Mode</th>
                                            <th class="text-center" id="status">Status</th>
                                            <th class="text-center" id="status_details">Status Details</th>
                                            <th class="text-center" id="status_details">Stage Remark</th>
                                            <!-- 05/12/2026 start sailesh -->
                                                <?php 
                                                if($_GET['pg_type'] != 'pending'){
                                                   $histrytable = "rent_apprvl_stgs";
                                                    $history_stage = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                }
                                                
 
                                                ?>
                                            <!-- 05/12/2026 end sailesh -->
                                            <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>

	
                                        <?php
                                            if($_GET['pg_type'] == 'approve') {
                                                $result1 = "SELECT x.*,y.`pname`,y.ptype_org,z.`spname`,a.`fullname`,o.`organisation`,c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.`prj_id` = y.`id` LEFT JOIN prj_subproject z ON x.`sub_prj_id` = z.`id` LEFT JOIN mstr_emp a ON x.`req_no_rt_by` = a.`id` LEFT JOIN prj_organisation o ON y.`ptype_org` = o.`id` LEFT JOIN prj_creditor c ON x.`owner_id` = c.`id` WHERE x.`check_status` = '1' AND x.`req_no_rt_by`= '" . $sessionid . "'";
                                            }else if($_GET['pg_type'] == 'pending'){
                                                    $stats = "(x.`check_status` = '0' OR x.`check_status` = '2')";
                                                    
                                                    $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
                                                    $res = mysqli_query($con, $sql);
                                                    $stage_details = mysqli_fetch_object($res);
                                                    $stage_no = $stage_details->stage_no;
                                                    $prllel_id = $stage_details->is_parallel;
                                                    $min_amnt = $stage_details->min_amt;
                                                    $max_amnt = $stage_details->max_amt;
                                                    $totalapprovalstage =  getTotalapprovalstage($con, $menuid,$min_amnt,$max_amnt);
                                                    if ($stage_no == 0) {
                                                    
                                                    if($prllel_id == '1' || $prllel_id == '2' || $prllel_id == '3'){
                                                        $stagevalue = $totalapprovalstage - 1;
                                                        $result1 = "SELECT x.*, y.pname, y.ptype_org, z.spname, a.fullname, o.organisation, c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.prj_id = y.id LEFT JOIN prj_subproject z ON x.sub_prj_id = z.id LEFT JOIN mstr_emp a ON x.req_no_rt_by = a.id LEFT JOIN prj_organisation o ON y.ptype_org = o.id LEFT JOIN prj_creditor c ON x.owner_id = c.id  WHERE $stats AND  (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
                                                    }else{
                                                        $result1 = "SELECT x.*, y.pname, y.ptype_org, z.spname, a.fullname, o.organisation, c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.prj_id = y.id LEFT JOIN prj_subproject z ON x.sub_prj_id = z.id LEFT JOIN mstr_emp a ON x.req_no_rt_by = a.id LEFT JOIN prj_organisation o ON y.ptype_org = o.id LEFT JOIN prj_creditor c ON x.owner_id = c.id  WHERE $stats ";
                                                    }

                                                    
                                                    } else {  
                                                        if($prllel_id == '1' || $prllel_id == '2' || $prllel_id == '3'){
                                                            //$stagevalue = $stage_no - 1;
                                                            //$stageval = $totalapprovalstage - 1;
                                                            $result1 = "SELECT x.*, y.pname, y.ptype_org, z.spname, a.fullname, o.organisation, c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.prj_id = y.id LEFT JOIN prj_subproject z ON x.sub_prj_id = z.id LEFT JOIN mstr_emp a ON x.req_no_rt_by = a.id LEFT JOIN prj_organisation o ON y.ptype_org = o.id LEFT JOIN prj_creditor c ON x.owner_id = c.id  WHERE $stats";
                                                        }else{
                                                            
                                                            $result1 = "SELECT x.*, y.pname, y.ptype_org, z.spname, a.fullname, o.organisation, c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.prj_id = y.id LEFT JOIN prj_subproject z ON x.sub_prj_id = z.id LEFT JOIN mstr_emp a ON x.req_no_rt_by = a.id LEFT JOIN prj_organisation o ON y.ptype_org = o.id LEFT JOIN prj_creditor c ON x.owner_id = c.id  WHERE $stats";
                                                        }       

                                                }
                                            }else if($_GET['pg_type'] == 'reject'){
                                                $result1 = "SELECT x.*,y.`pname`,y.ptype_org,z.`spname`,a.`fullname`,o.`organisation`,c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.`prj_id` = y.`id` LEFT JOIN prj_subproject z ON x.`sub_prj_id` = z.`id` LEFT JOIN mstr_emp a ON x.`req_no_rt_by` = a.`id` LEFT JOIN prj_organisation o ON y.`ptype_org` = o.`id` LEFT JOIN prj_creditor c ON x.`owner_id` = c.`id` WHERE x.`check_status` = '6' ";
                                            }else if($_GET['pg_type'] == 'recheck'){
                                                $result1 ="SELECT x.*,y.`pname`,y.ptype_org,z.`spname`,a.`fullname`,o.`organisation`,c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.`prj_id` = y.`id` LEFT JOIN prj_subproject z ON x.`sub_prj_id` = z.`id` LEFT JOIN mstr_emp a ON x.`req_no_rt_by` = a.`id` LEFT JOIN prj_organisation o ON y.`ptype_org` = o.`id` LEFT JOIN prj_creditor c ON x.`owner_id` = c.`id` WHERE x.`check_status` = '3' AND x.`req_no_rt_by`= '" . $sessionid . "'";
                                            }else if($_GET['pg_type'] == 'hold'){
                                                $result1 = "SELECT x.*,y.pname,y.ptype_org, z.spname, a.fullname, h.rent_req_id, h.check_status, h.approved_by as hc_by , o.organisation,c.companynm FROM rent_approval as x LEFT JOIN rent_apprvl_stgs as h ON x.id = h.rent_req_id LEFT JOIN prj_project y ON x.`prj_id` = y.`id` LEFT JOIN prj_subproject z ON x.`sub_prj_id` = z.`id` LEFT JOIN mstr_emp as a on a.id = x.req_no_rt_by LEFT JOIN mstr_emp as emp on emp.id = h.approved_by LEFT JOIN prj_organisation o ON o.id = y.ptype_org LEFT JOIN prj_creditor c ON x.`owner_id` = c.`id` WHERE h.check_status = '4' AND x.check_status = '4' AND h.approved_by ='" . $sessionid . "'";
                                            }
                                            else {
                                                $result1 = "SELECT x.*,y.`pname`,z.`spname`,a.`fullname`,o.`organisation`,c.companynm,y.`ptype_org` FROM rent_approval x LEFT JOIN prj_project y ON x.`prj_id` = y.`id` LEFT JOIN prj_subproject z ON x.`sub_prj_id` = z.`id` LEFT JOIN mstr_emp a ON x.`req_no_rt_by` = a.`id` LEFT JOIN prj_organisation o ON y.`ptype_org` = o.`id` LEFT JOIN prj_creditor c ON x.`owner_id` = c.`id` WHERE x.`id` != '' ";
                                            }
                                        ?>
                                        <tbody>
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
    </section>
</div>
<!-- /#page-wrapper -->
<?php
  require_once('../../new_footer.php');
?>
<script>
//tooltip mouseover PDF / xsl
$(function() {
    $('[data-toggle="tooltip"]').tooltip()
});
$(document).ready(function() {

    var tab_link = window.location.href;
    var tab = tab_link.split('=')[1];
    if (tab == 'approve') {
        $('#menu_apprv').addClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');
        sessionStorage.setItem('current_status', 1);

    } else if (tab == 'pending') {
        sessionStorage.setItem('current_status', 0);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').addClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'reject') {
        sessionStorage.setItem('current_status', 6);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').addClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'recheck') {
        sessionStorage.setItem('current_status', 3);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').addClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'hold') {
        sessionStorage.setItem('current_status', 4);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').addClass('active');
    } else {
        sessionStorage.setItem('current_status', 10);
        $('#menu_apprv').removeClass('active');
        $('#menu_all').addClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    }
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
            $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(
                value) + 1) + ')').toggle();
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
    current = (current === undefined || current === null) ? '' : current;
    start = (start === undefined || start === null) ? 0 : start;
    
    localStorage.setItem("current", current);
    localStorage.setItem("start", start);
    
    var limit = $('#maxRows').val();
    $('#pro_id td, #pro_id th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var pgNm = "mngrent";
    var pg_type = $('#pg_type').val();
    if (start != "") {
        var start = "<?php echo $_SESSION['pgNum'];?>";
    }
    var query = "<?php echo $result1;?>";

    // Search panel section..............
    var sess_id = $('#sess_id').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var rntcd = $('#rntcd').val();
    var req_no_rt_by = $('#req_no_rt_by').val();
    var projectnm = $('#projectnm').val();
    var subproject = $('#subprojectid').val();
    var rent_type = $('#rent_type').val();
    var purpose = $('#purpose').val();
    var owner_id = $('#owner_id').val();
    var rntrt = $('#rntrt').val();
    var mode = $('#mode').val();
    var status = $('#status').val();
    var org = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();
    var pcount = "<?php echo $pcount;?>";


    if (fdt != '' && tdt != '') {
        query += " AND CAST(x.`created_on` AS DATE) >= '" + fdt + "' AND CAST(x.`created_on` AS DATE) <= '" + tdt + "'";
    } else if (fdt != '') {
        query += " AND x.`created_on` LIKE '%" + fdt + "%'";
    } else if (tdt != '') {
        query += " AND x.`created_on` LIKE '%" + tdt + "%'";
    }
    if (org != '') {
        query += " AND x.`orgnist`  ='" + org + "'";
    }
    if (rntcd != '') {
        query += " AND x.`req_no_rt`  ='" + rntcd + "'";
    }
    if (req_no_rt_by != '') {
        query += " AND x.`req_no_rt_by`  ='" + req_no_rt_by + "'";
    }
    if (projectnm != '') {
        query += " AND x.`prj_id`  ='" + projectnm + "'";
    }
    if (subproject != '') {
        query += " AND x.`sub_prj_id`  ='" + subproject + "'";
    }
    if (rent_type != '') {
        query += " AND x.`rent_type`  ='" + rent_type + "'";
    }
    if (purpose != '') {
        query += " AND x.`purpose`  ='" + purpose + "'";
    }
    if (owner_id != '') {
        query += " AND x.`owner_id`  ='" + owner_id + "'";
    }
    if (rntrt != '') {
        query += " AND x.`rate`  ='" + rntrt + "'";
    }
    if (mode != '') {
        query += " AND x.`mode`  ='" + mode + "'";
    }
    if (status != '') {
        if (status == '0') {
            query += " AND (x.`check_status` ='" + 0 + "' OR x.`check_status` ='" + 2 + "') ";
        } else {
            query += " AND x.`check_status` ='" + status + "' ";
        }
    }
    if (altbsurch != '') {
        query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`req_no_rt` LIKE '%" + altbsurch +
            "%' OR y.`pname` LIKE '%" + altbsurch + "%' OR z.`spname` LIKE '%" + altbsurch +
            "%' OR x.`rent_type` LIKE '%" + altbsurch + "%' OR x.`purpose` LIKE '%" + altbsurch +
            "%' OR c.`prmcontact` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR a.`fullname` LIKE '%" + altbsurch + "%' OR x.`rate` LIKE '%" + altbsurch + "%' OR x.`mode` LIKE '%" + altbsurch + "%')";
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
        sortby = "ORDER BY x.`id` DESC ";
    }

    if (field == 'sl_no') {
        query += " ORDER BY x.`id` ";
    }
    if (field == 'req_no') {
        query += " ORDER BY x.`req_no_rt` ";
    }
    if (field == 'cdate') {
        query += " ORDER BY x.`created_on` ";
    }
    if (field == 'req_by') {
        query += " ORDER BY x.`req_no_rt_by` ";
    }
    if (field == 'project') {
        query += " ORDER BY x.`prj_id` ";
    }
    if (field == 'sub_project') {
        query += " ORDER BY x.`sub_prj_id` ";
    }
    if (field == 'type') {
        query += " ORDER BY x.`rent_type` ";
    }
    if (field == 'purpose') {
        query += " ORDER BY x.`purpose` ";
    }
    if (field == 'owner') {
        query += " ORDER BY x.`owner_id` ";
    }
    if (field == 'rate') {
        query += " ORDER BY x.`rate` ";
    }
    if (field == 'mode') {
        query += " ORDER BY x.`mode` ";
    }
    if (field == 'status') {
        query += " ORDER BY x.`check_status` ";
    }
    if (field == 'status_details') {
        query += " ORDER BY x.`check_status` ";
    }
    if (field == 'org') {
        query += " ORDER BY o.`organisation` ";
    }

    query += sortby;
    // console.log(query);
    $('#query').val(query);
    let reloadCount = localStorage.getItem("reloadCount") || 0;
    $.ajax({
        url: "get_rent_data.php",
        method: "POST",
        data: {
            query: query,
            page: current,
            limit: limit,
            pageName: pgNm,
            start: start,
            pg_type: pg_type,
            pcount: pcount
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
            
        // Convert count to number
        reloadCount = parseInt(reloadCount);

        // ✅ Reload only once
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

function tabfunction(val) {
    var tabvalue = val;
    sessionStorage.setItem('current_status', tabvalue);
}


</script>
<script type="text/javascript">
$("#projectnm").change(function() {
    var projectnm = $("#projectnm").val();
    if (projectnm != '') {
        $.ajax({
            url: "projectnm.php",
            data: {
                pnm: projectnm
            },
            type: 'POST',
            success: function(hulk) {
                var pd = $.trim(hulk);
                $("#subprojectid").html(pd);
            }
        });
    }
})

function updateStatusActive(id, status) {
    if ($('#currentstatus').val() == '') {
        var currentstatus = 10;
    } else {
        var currentstatus = $('#currentstatus').val();
    }
    var id = id;
    var status = status;
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    var rntcd = $('#rntcd').val();
    var rntrt = $('#rntrt').val();
    var owner_id = $('#owner_id').val();
    var org = $('#org').val();
    var projectnm = $('#projectnm').val();
    var subproject = $('#subprojectid').val();
    $.ajax({
        url: "changestatusajax.php",
        data: {
            action: "updaterentapprv",
            id: id,
            status: status
        },
        type: 'POST',
        success: function(data) {
        load_data();
        }
    });
}

function downloadexcel() {
    var val = $('#pg_type').val();
    var pg_type = (!val || val.trim() === '') ? 'all' : val;
    var session_id = $('#session_id').val();
    var query = $('#query').val();

    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/rent/panel/rent_approval_excel.php",
        method: "POST",
        data: {
            query: query,
            sesid: session_id,
            pg_type:pg_type
        },
        responseType: 'blob',
        success: function(data) {
            var blob = new Blob([data], {
                type: 'text/csv'
            });
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'rent_approval_excel.csv';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            allActivity("Download File");
        }
    });

}



function downloadexcel_all() {
    var val = $('#pg_type').val();
    var pg_type = (!val || val.trim() === '') ? 'all' : val;
    var session_id = $('#session_id').val();
    var query = $('#query').val();

    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/rent/panel/rent_approval_all_excel.php",
        method: "POST",
        data: {
            query: query,
            sesid: session_id,
            pg_type:pg_type
        },
        responseType: 'blob',
        success: function(data) {
            var blob = new Blob([data], {
                type: 'text/csv'
            });
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'rent_approval_all_excel.csv';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            allActivity("Download File");
        }
    });

}
  var module          = "Rent";
  var sub_module      = "Rent Approval";
  var sub_sub_module  = "";
  var sub_sub_module2 = "";
  var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
  var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
  var module_dtls     = "rent/panel/mng_rent_apprvl.php";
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
          success: function (response) {
            console.log('All Activity logged:', response);
          },
          error: function (xhr, status, error) {
            console.error('Error in All Activity AJAX request:', error);
          }
        });
    }

</script>