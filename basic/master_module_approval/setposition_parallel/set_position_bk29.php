<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
function totalcount($con,$type){
    if($type == 'RA'){
        $getresult = mysqli_query($con, "SELECT * FROM `module_set_reporting_auth` WHERE abbreviation = '$type' AND status = '1' GROUP BY auth_dept");
    }else{
        $getresult = mysqli_query($con, "SELECT * FROM `module_set_position` WHERE abbreviation = '$type' AND status = '1'");
    }
    $totcount = mysqli_num_rows($getresult);
    return $totcount;
}

// include('mng_function.php');

// if (isset($_GET['id'])) // Status query
// {
//     $id = $_GET['id'];
//     $cust_status = $_GET['cust_status'];
//     $del = "UPDATE `fin_customers` SET `cust_status`='$cust_status' WHERE `id`=" . $id;
//     $delsql = mysqli_query($con, $del);
// }

// $sessionid = $_SESSION['ERP_SESS_ID'];
// $maintable = "fin_customers";
// $histrytable = "fin_customers_history_details";
// $status = "cust_status";
// $stage = "stage_no";master_module_approval/
// $created_by = "created_by";
// $url = "master_fin/customer/mngcustomer.php";
// $menuid = getMenuById($con, $url);
// $sub_prjvar='';
// $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable);
// if ($pending_count[0] > 0) {
//     $pcount = $pending_count[0];
// } else {
//     $pcount = 0;
// }
?>
<link href="<?php echo SITE_URL; ?>/basic/master_module_approval/css/moduleapproval.css" rel="stylesheet">
<title>Position Listing : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">

                    <!-- Alert on Insert-->
                    <?php if (isset($_GET['existmsg'])) { ?>
                        <script>
                            swal.fire({
                                title: "Saved Successfully",
                                text: "You clicked the button!",
                                icon: "success"
                            });
                        </script>
                    <?php } ?>
                    <div class="panel-heading clearfix p-0">
                        <?php if (!(isset($_GET['cust_type'])) && $_GET['cust_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "zonal_head") {
                            $zhtv = 'active';
                        } else $zhtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "dept_head") {
                            $dpatv = 'active';
                        } else $dpatv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "verti_head") {
                            $vrhtv = 'active';
                        } else $vrhtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "prj_mngr") {
                            $prmtv = 'active';
                        } else $prmtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "prj_ichrg") {
                            $prjtv = 'active';
                        } else $prjtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "reprt_auth") {
                            $reptv = 'active';
                        } else $reptv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "seg_mngr") {
                            $segtv = 'active';
                        } else $segtv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "fact_mngr") {
                            $factv = 'active';
                        } else $factv = "";
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "loc_mngr") {
                            $locactv = 'active';
                        }   else $locactv = "";                     
                        if ((isset($_GET['cust_type'])) && $_GET['cust_type'] == "om_mngr") {
                            $orgactv = 'active';
                        } else $orgactv = "";
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php">Business Head(<?php echo totalcount($con,'BH');?>)</a></li>
                                <li class="<?php echo $zhtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=zonal_head">Zonal Head(<?php echo totalcount($con,'ZH');?>)</a></li>
                                <li class="<?php echo $dpatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=dept_head">Department Head(<?php echo totalcount($con,'DH');?>)</a></li>
                                <li class="<?php echo $vrhtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=verti_head">Vertical Head(<?php echo totalcount($con,'VH');?>)</a></li>
                                <li class="<?php echo $prmtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=prj_mngr">Project Manager(<?php echo totalcount($con,'PM');?>)</a></li>
                                <li class="<?php echo $prjtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=prj_ichrg">Project Incharge(<?php echo totalcount($con,'PI');?>)</a></li>
                                <li class="<?php echo $reptv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=reprt_auth">Reporting Authority(<?php echo totalcount($con,'RA');?>)</a></li>
                                <li class="<?php echo $segtv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=seg_mngr">segment manager(<?php echo totalcount($con,'SM');?>)</a></li>
                                <li class="<?php echo $factv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=fact_mngr">factory manager(<?php echo totalcount($con,'FM');?>)</a></li>
                                <li class="<?php echo $locactv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=loc_mngr">Location manager(<?php echo totalcount($con,'LM');?>)</a></li>
                                <li class="<?php echo $orgactv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position.php?cust_type=om_mngr">Organisation manager(<?php echo totalcount($con,'OM');?>)</a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="cust_type" id="cust_type" value="<?php if (isset($_GET['cust_type'])) {
                                                                                        echo $_GET['cust_type'];
                                                                                    } else {
                                                                                        echo 'bsns_head';
                                                                                    }   ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Position Listing</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Position Listing Position Listing</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id" value=<?php echo $sessionid; ?>>
                                <!-- <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/set_position_add.php" class="btn btn-primary btn-xs fw-bolder">Add set position </a>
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

                                            <?php
                                            if (!isset($_GET['cust_type'])) {
                                            ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <label for="Primary Contact"><b>Select Business Unit:</b></label>
                                                    <div class="form-group">
                                                        <select name="unit_name" id="unit_name" class="form-control" onChange="load_data('', 0)">
                                                            <option value="">-- Select Business Unit-- </option>
                                                            <?php
                                                            $bsns_unit = mysqli_query($con, "SELECT id,unit_name FROM module_bsns_unit ");
                                                            while ($getdptj = mysqli_fetch_object($bsns_unit)) {
                                                                echo '<option value="' . $getdptj->id . '">' . $getdptj->unit_name . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?php if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'zonal_head') { ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="Company Name"><b>Select Zone:</b></label>
                                                        <select name="zone_name" id="zone_name" class="form-control" onChange="load_data('', 0)">
                                                            <option value="">-- Select Zone-- </option>
                                                            <?php
                                                            $zone = mysqli_query($con, "SELECT id,zone_name FROM module_zone ");
                                                            while ($getdptjz = mysqli_fetch_object($zone)) {
                                                                echo '<option value="' . $getdptjz->id . '">' . $getdptjz->zone_name . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php } else if ($_GET['cust_type'] == 'dept_head' || $_GET['cust_type'] == 'verti_head') { ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="Sub Type"><b>Select Department :</b></label>
                                                        <select name="dept_name" id="dept_name" class="form-control" onChange="load_data('', 0)">
                                                            <option value="">-- Select Department-- </option>
                                                            <?php
                                                            $dept = mysqli_query($con, "SELECT id,dept_name FROM `hr_department` ");
                                                            while ($fthplc = mysqli_fetch_object($dept)) {
                                                                echo "<option value='" . $fthplc->id . "'>" . $fthplc->dept_name . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php } else if ($_GET['cust_type'] == 'seg_mngr' ) { ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="Sub Type"><b>Select Segment :</b></label>
                                                        <select name="seg_name" id="seg_name" class="form-control" onChange="load_data('', 0)">
                                                            <option value="">-- Select Segment-- </option>
                                                            <?php
                                                            $seg = mysqli_query($con, "SELECT id,segment_name FROM `module_segment` ");
                                                            while ($fthplc = mysqli_fetch_object($seg)) {
                                                                echo "<option value='" . $fthplc->id . "'>" . $fthplc->segment_name . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php } else if ($_GET['cust_type'] == 'prj_mngr' || $_GET['cust_type'] == 'prj_ichrg' ) { ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="Work Phone"><b>Select Project :</b></label>
                                                        <select name="pname" id="pname" class="form-control" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value="">--- Select Project ---</option>
                                                            <?php
                                                            $prj = mysqli_query($con, "SELECT id,pname FROM prj_project ");
                                                            while ($fetch = mysqli_fetch_object($prj)) {
                                                                echo '<option value="' . $fetch->id . '">' . $fetch->pname . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="Work Phone"><b>Select Sub Project :</b></label>
                                                        <select name="spname" id="spname" class="form-control" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value="">--- Select Sub Project ---</option>
                                                            <?php
                                                            $sub_prj = mysqli_query($con, "SELECT id,spname FROM prj_subproject ");
                                                            while ($fetch = mysqli_fetch_object($sub_prj)) {
                                                                echo '<option value="' . $fetch->id . '">' . $fetch->spname . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php }else if ($_GET['cust_type'] == 'om_mngr' ) {  ?>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="omname"><b>Select Menu :</b></label>
                                                        <select name="mnuname" id="mnuname" class="form-control" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value="">--- Select Menu ---</option>
                                                            <?php
                                                            $menunm = mysqli_query($con, "SELECT id,menu_nme FROM master_menu ");
                                                            while ($fetch = mysqli_fetch_object($menunm)) {
                                                                echo '<option value="' . $fetch->id . '">' . $fetch->menu_nme . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="omname"><b>Select Organisation :</b></label>
                                                        <select name="omname" id="omname" class="form-control" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value="">--- Select Organisation ---</option>
                                                            <?php
                                                            $orgnm = mysqli_query($con, "SELECT id,organisation FROM prj_organisation ");
                                                            while ($fetch = mysqli_fetch_object($orgnm)) {
                                                                echo '<option value="' . $fetch->id . '">' . $fetch->organisation . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Work Phone"><b>Select Emoloyee :</b></label>
                                                    <select name="empnm" id="empnm" class="form-control" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Emoloyee ---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` ");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->id . '">' . $fetch->fullname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="pname">Search:</label>
                                                <div class="form-group input-group">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstrsearch()">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onkeyup="mstrsearch()"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <!-- From Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="datepicker1"><b>Created From :</b></label>
                                                <div class='date' id='datepicker1'>
                                                    <input type="date" name="date1" id="from_date" class="form-control" placeholder="From   YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" oninput=handleDateSelection()>
                                                </div>
                                            </div>
                                            <!-- To Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="datepicker2"><b>Created To :</b></label>
                                                <div class='date' id='datepicker2'>
                                                    <input type="date" name="date2" id="to_date" class="form-control" placeholder="To    YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" oninput=handleDateSelection()>
                                                </div>
                                            </div>

                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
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
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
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
                                <div class="table-responsive" id="listing_reqtab ">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <?php
                                            if (!isset($_GET['cust_type'])) {
                                            ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="bunitnm">Business Unit</th>
                                                    <th class="text-center" id="bheadnm">Business Head</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } ?>
                                            <?php if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'zonal_head') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="zunitnm">Zone</th>
                                                    <th class="text-center" id="zheadnm">Zonal Head</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'dept_head') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="ddptnm">Department</th>
                                                    <th class="text-center" id="ddpthd">Department Head</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'verti_head') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="vdpt">Department</th>
                                                    <th class="text-center" id="vrthd">Vertical Head</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'prj_mngr') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="prjnm">Project</th>
                                                    <th class="text-center" id="subprj">Sub-Project</th>
                                                    <th class="text-center" id="prjmngr">Project Manager</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'prj_ichrg') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="iprj">Project</th>
                                                    <th class="text-center" id="isubprj">Sub-Project</th>
                                                    <th class="text-center" id="iprjinchrg">Project Incharge</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'reprt_auth') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="rdpt">Department</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'seg_mngr') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="segnm">Segment</th>
                                                    <th class="text-center" id="seghd">segment manger</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'fact_mngr') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="segnm">Factory</th>
                                                    <th class="text-center" id="seghd">Factory manger</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'loc_mngr') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="segnm">Location</th>
                                                    <th class="text-center" id="seghd">Location manger</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } else if ($_GET['cust_type'] == 'om_mngr') { ?>
                                                <tr style=" background-color:#ADD8E6;">
                                                    <th class="text-center" id="sl_no">Sl.NO</th>
                                                    <th class="text-center" id="menunm">Main Menu Name</th>
                                                    <th class="text-center" id="menunm">Next Menu Name</th>
                                                    <th class="text-center" id="menunm">Next sub Menu Name</th>
                                                    <th class="text-center" id="omnm">Organisation Name</th>
                                                    <th class="text-center" id="orghd">Organisation manger</th>
                                                    <th class="text-center" id="crtdby">Created By</th>
                                                    <th class="text-center" id="crtdon">Craeted On</th>
                                                    <th>Action</th>
                                                </tr>
                                            <?php } ?>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'bsns_head') {
                                            $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'BH' AND status = '1'  ";
                                            if (isset($_GET['cust_type']) && $_GET['cust_type'] == 'zonal_head') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'ZH' AND status = '1' ";
                                            } else if ($_GET['cust_type'] == 'dept_head') {
                                                $result1 =  "SELECT * FROM `module_set_position` WHERE abbreviation = 'DH' AND status = '1' ";
                                            } else if ($_GET['cust_type'] == 'verti_head') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'VH' AND status = '1' ";
                                            } else if ($_GET['cust_type'] == 'prj_mngr') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'PM'  AND status = '1' ";
                                            } else if ($_GET['cust_type'] == 'prj_ichrg') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'PI'  AND status = '1' ";
                                            } else if ($_GET['cust_type'] == 'reprt_auth') {
                                                $result1 = "SELECT * FROM `module_set_reporting_auth` WHERE abbreviation = 'RA' AND status = '1' GROUP BY auth_dept  ";
                                            } else if ($_GET['cust_type'] == 'seg_mngr') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'SM' AND status = '1' ";
                                            } else if ($_GET['cust_type'] == 'fact_mngr') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'FM' AND status = '1' ";
                                            }else if ($_GET['cust_type'] == 'loc_mngr') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'LM' AND status = '1' ";
                                            }else if ($_GET['cust_type'] == 'om_mngr') {
                                                $result1 = "SELECT * FROM `module_set_position` WHERE abbreviation = 'OM' AND status = '1' ";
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
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

   <!-- Datepicker -->
   <script>
      $(function() {
         $('#datepicker1, #datepicker2').datetimepicker({
            format: 'YYYY-MM-DD',
         });
      });
   </script>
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

        var pgNm = "setposition";
        var cust_type = $('#cust_type').val();
        if (cust_type == "") {
            var cust_type = 'bsns_head';
        }
        //alert(cust_type);
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        //  var prmcontnm = $('#prmcontnm').val();
        //  var companynm = $('#companynm').val();
        var unit_name = $('#unit_name').val();
        if (cust_type == 'zonal_head') {
            var zone_name = $('#zone_name').val();
            if (zone_name != '') {
                query += " AND position = '" + zone_name + "'";
            }
        }
        if (cust_type == 'dept_head' || cust_type == 'verti_head') {
            var dept_name = $('#dept_name').val();
            if (dept_name != '') {
                query += " AND position  ='" + dept_name + "'";
            }
        }
        if (cust_type == 'prj_mngr' || cust_type == 'prj_ichrg') {
            var pname = $('#pname').val();
            var spname = $('#spname').val();
            if (pname != '') {
                query += " AND position  ='" + pname + "'";
            }
            if (spname != '') {
                query += " AND position  ='" + spname + "'";
            }
        }
        if (cust_type == 'seg_mngr' ) {
            var seg_name = $('#seg_name').val();
            if (seg_name != '') {
                query += " AND position  ='" + seg_name + "'";
            }
        }
        if (cust_type == 'om_mngr' ) {
            var mnuname = $('#mnuname').val();
            var omname = $('#omname').val();
            if (mnuname != '') {
                query += " AND main_menu_id  ='" + mnuname + "'";
            }
            if (omname != '') {
                query += " AND position  ='" + omname + "'";
            }
        }
        var empnm = $('#empnm').val();
        var frmdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var altbsurch = $('#altbsurch').val();
        if (cust_type == 'bsns_head') {
            if (unit_name != '') {
                query += " AND position ='" + unit_name + "' ";
            }
        }
        if (empnm != '') {
            query += " AND head_name  ='" + empnm + "'";
        }
        if (frmdt != '' && tdt != '') {
            query += "AND CAST(created_on AS date) BETWEEN '" + frmdt + "' AND '" + tdt + "'";
        }
        query += " ORDER BY id DESC";


        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        }
        //  if (field == 'sl_no') {
        //      query += " ORDER BY `id` ";
        //  }
        //  if (field == 'prmry_cntct') {
        //      query += " ORDER BY `x`.`prmcontnm` ";
        //  }
        //  if (field == 'cmpny_name') {
        //      query += " ORDER BY `x`.`companynm`";
        //  }
        //  if (field == 'subtype') {
        //      query += " ORDER BY `x`.`group_subtype`";
        //  }
        //  if (field == 'wrkphone') {
        //      query += " ORDER BY `x`.`workph`";
        //  }
        //  if (field == 'gsttrmnt') {
        //      query += " ORDER BY `x`.`gsttreat`";
        //  }
        //  if (field == 'gstinn') {
        //      query += " ORDER BY `x`.`gstin`";
        //  }
        //  query += sortby;
        $.ajax({
            url: "get_setposition_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                cust_type: cust_type,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                // console.log(obj)
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        });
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
        // tabfunction();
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
        var tabvalue = sessionStorage.getItem('current_status');
        var cust_type = $('#cust_type').val();
        var sessid = $('#session_id').val();
        var frmdt = $('#from_date').val();
        var tdt = $('#to_date').val();

        if (cust_type == 'bsns_head') {
            var unit_name = $('#unit_name').val();
        } else {
            var unit_name = "";
        }
        if (cust_type == 'zonal_head') {
            var zone_name = $('#zone_name').val();
        }else {
            var zone_name = "";
        }
        if (cust_type == 'dept_head' || cust_type == 'verti_head') {
            var dept_name = $('#dept_name').val();
        } else {
            var dept_name = "";
        }
        if (cust_type == 'prj_mngr' || cust_type == 'prj_ichrg') {
            var pname = $('#pname').val();
            var spname = $('#spname').val();
        } else {
            var pname = "";
            var spname = "";
        }
        if (cust_type == 'om_mngr' ) {
            var mnuname = $('#mnuname').val();
            var omname = $('#omname').val();
            if (mnuname != '') {
                query += " AND menu_id  ='" + mnuname + "'";
            }
            if (omname != '') {
                query += " AND position  ='" + omname + "'";
            }
        } else {
            var mnuname = "";
            var omname = "";
        }
        var empnm = $('#empnm').val();


        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        allActivity("Download Excel");
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/mngposition_excel.php?id=" + tabid + "&cust_type=" + cust_type + "&unit_name=" + unit_name + "&zone_name=" + zone_name + "&dept_name=" + dept_name + "&pname=" + pname + "&spname=" + spname + "&mnuname=" + mnuname + "&omname=" + omname + "&empnm=" + empnm + "&sessid=" + sessid + "&altbsurch=" + altbsurch + "&date1=" + frmdt + "&date2=" + tdt + "& altbsurch=" + altbsurch);
    }

    function downloadexcel_all() {
        // var tabvalue = sessionStorage.getItem('current_status'); 
        var cust_type = $('#cust_type').val();
        var sessid = $('#session_id').val();
        if (cust_type = 'zonal_head') {
            var zone_name = $('#zone_name').val();
        }
        if (cust_type == 'dept_head' || cust_type == 'verti_head') {
            var dept_name = $('#dept_name').val();
        }
        if (cust_type == 'prj_mngr' || cust_type == 'prj_ichrg') {
            var pname = $('#pname').val();
            var spname = $('#spname').val();
        }
        if (cust_type == 'om_mngr' ) {
            var mnuname = $('#mnuname').val();
            var omname = $('#omname').val();
            if (mnuname != '') {
                query += " AND menu_id  ='" + mnuname + "'";
            }
            if (omname != '') {
                query += " AND position  ='" + omname + "'";
            }
        } else {
            var mnuname = "";
            var omname = "";
        }
        var empnm = $('#empnm').val();
        if (cust_type == '') {
            var unit_name = $('#unit_name').val();
        }
        allActivity("Download Excel");
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/mngposition_all_excel.php?cust_type=" + cust_type + "&unit_name=" + unit_name + "&zone_name=" + zone_name + "&dept_name=" + dept_name + "&pname=" + pname + "&spname=" + spname + "&mnuname=" + mnuname + "&omname=" + omname + "&empnm=" + empnm + "&sessid=" + sessid + "&altbsurch=" + altbsurch);
    }
    $(document).ready(function() {
        $('#unit_name,#zone_name,#dept_name,#pname,#spname,#empnm,#mnuname,#omname').select2();
    });


      var module          = "Master Data";
      var sub_module      = "Module Approval";
      var sub_sub_module  = "Set Position";
      var sub_sub_module2 = "";
      var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
      var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
      var module_dtls     = "master_module_approval/setposition_parallel/set_position.php";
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