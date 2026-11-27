<?php
require_once("../../../auth.php");
require_once("../../../config.php");
include_once('../../../approvalmatrixfunction.php');
require_once("../../../new_header.php");
// include_once "../../../erp_reports/all_activity/function.php";



?>
<title>All Create Case Details : Suryam Group</title>
<?php
$menulink_url = 'master/legal/create_case/create_case_ForApproval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id*/

$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }

    .table_column_filter {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }

    .table_column_filter.open {
        display: block;
    }

    #pro_id th {
        cursor: pointer;
    }

    #pro_id th.sorting:after,
    #pro_id th.sorting.asc:after,
    #pro_id th.sorting.desc:after {
        float: none;
        margin-left: 0.5em;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
    }

    #pro_id th.sorting:after {
        content: "\f0dc";
    }

    #pro_id th.sorting.asc:after {
        content: "\f0de";
    }

    #pro_id th.sorting.desc:after {
        content: "\f0dd";
    }

    #pro_id th.actv,
    #pro_id td.actv {
        display: table-cell;
        white-space: nowrap;
    }

    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }

    .table_column_filter .toggles span {
        font-size: 12px;
    }

    /*Deenabandhu*/
    .dropdown-filter-dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-filter-icon:hover {
        cursor: pointer;
    }

    .checkbox-container {
        max-height: 400px;
        overflow-y: scroll;
    }

    .dropdown-filter-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        padding-bottom: 5px;
        padding-top: 5px;
        padding-right: 5px;
        padding-left: 5px;
        top: 26px;
    }

    .dropdown-filter-content div {
        margin-top: 5px;
        margin-left: 5px;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom: 10px;
        margin-top: 10px;
    }

    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color: #e1e5e7;
        cursor: pointer;
    }

    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right: 5px;
        margin-left: 5px;
        margin-top: 5px;
        margin-bottom: 5px;
        color: #000000;
    }

    .pagination>li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }

    /*#pro_id thead{
            position: sticky;
            top: 50px;
            z-index: 999;
            background: #f9f9f9;
            }
        .table-responsive {
            overflow-x: unset;
        }
        table.table-bordered tbody td {
            border-left-width: 0;
            border-bottom-width: 0;
            max-width: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
        }*/
    #listing_reqtab {
        max-height: 600px;
        overflow-y: auto;
    }

    table thead tr th {
        position: sticky !important;
        background-color: #e1e0e0;
        top: 0;
    }

    .h-7 {
        height: 28px;
    }

    .case-desc {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <?php
                        $val_tab_list = $_GET['tab_list'];
                        if ($val_tab_list != '') {
                            if ($val_tab_list == 'pending_tab') $acive_class1 = 'active';
                            else $acive_class1 = '';
                            if ($val_tab_list == 'approval_tab') $acive_class2 = 'active';
                            else $acive_class2 = '';
                            if ($val_tab_list == 'recheck_tab') $acive_class3 = 'active';
                            else $acive_class3 = '';
                            if ($val_tab_list == 'reject_tab') $acive_class4 = 'active';
                            else $acive_class4 = '';
                            if ($val_tab_list == 'hold_tab') $acive_class5 = 'active';
                            else $acive_class5 = '';
                        } else {
                            $acive_class = 'active';
                        }

                        ////-all-///
                        $all_cunt = mysqli_query($con, "SELECT x.*, t.`case_type`, s.`court_name`, l.`lawyer_name`, p.`sname`  FROM `leg_create_case_dtl` x LEFT JOIN `leg_case_type` t ON x.`case_typ_id` = t.`id` LEFT JOIN `leg_create_court` s ON x.`court_id` = s.`id` LEFT JOIN `leg_create_lawyer` l ON x.`assign_lawyer_id` = l.`id` LEFT JOIN `prj_state` p ON x.`state_id` = p.`id`");

                        ///-pending-///
                        $pend_cunt = mysqli_query($con, "SELECT x.`id` FROM `leg_create_case_dtl` x  WHERE x.`approve_status` IN ('0','2')");

                        //-approval-//
                        $apvl_cunt = mysqli_query($con, "SELECT x.*, t.`case_type`, s.`court_name`, l.`lawyer_name`, p.`sname`  FROM `leg_create_case_dtl` x LEFT JOIN `leg_case_type` t ON x.`case_typ_id` = t.`id` LEFT JOIN `leg_create_court` s ON x.`court_id` = s.`id` LEFT JOIN `leg_create_lawyer` l ON x.`assign_lawyer_id` = l.`id` LEFT JOIN `prj_state` p ON x.`state_id` = p.`id` WHERE x.`approve_status`='1'");

                        ///-rechek-///
                        $rechk_cunt = mysqli_query($con, "SELECT x.`id` FROM `leg_create_case_dtl` x WHERE x.`approve_status`='3'");

                        /////-reject-///
                        $rejct_cunt = mysqli_query($con, "SELECT x.`id` FROM `leg_create_case_dtl` x WHERE x.`approve_status`='6'");

                        /////-Hold-///
                        $hold_cunt = mysqli_query($con, "SELECT x.`id` FROM `leg_create_case_dtl` x WHERE x.`approve_status`='4'");

                        ?>

                        <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid; ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?= $acive_class ?>">
                                    <a href="create_case_ForAll.php">ALL <span id="all_tab" class="badge badge-light"><?= $all_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?= $acive_class1 ?>">
                                    <a href="create_case_ForAll.php?tab_list=<?php echo 'pending_tab'; ?>">Pending <span id="pending_tab" class="badge badge-light"><?= $pend_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?= $acive_class2 ?>">
                                    <a href="create_case_ForAll.php?tab_list=<?php echo 'approval_tab'; ?>">Approved <span id="approval_tab" class="badge badge-light"><?= $apvl_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?= $acive_class3 ?>">
                                    <a href="create_case_ForAll.php?tab_list=<?php echo 'recheck_tab'; ?>">Recheck <span id="recheck_tab" class="badge badge-light"><?= $rechk_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?= $acive_class5 ?>">
                                    <a href="create_case_ForAll.php?tab_list=<?php echo 'hold_tab'; ?>">Hold <span id="hold_tab" class="badge badge-light"><?= $hold_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?= $acive_class4 ?>">
                                    <a href="create_case_ForAll.php?tab_list=<?php echo 'reject_tab'; ?>">Reject <span id="reject_tab" class="badge badge-light"><?= $rejct_cunt->num_rows; ?></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 pull-right">All List Create Case</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All List Create Case</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(3)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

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
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group">
                                                        <input type="text" name="from_date" class="form-control" id="from_date" value="" placeholder="From Date" onblur="load_data('',0)" autocomplete="off">

                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- To Date -->
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group">
                                                        <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Select case_no -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="search_case_no_type" name="search_case_no_type" onchange="load_data('',0);">
                                                        <option value=""> -- Select Case No -- </option>
                                                        <?php
                                                        $getcase_no = mysqli_query($con, "SELECT case_no, id FROM leg_create_case_dtl  ORDER BY id ");
                                                        $numrows = mysqli_num_rows($getcase_no);
                                                        if ($numrows > 0) {

                                                            while ($result = mysqli_fetch_object($getcase_no)) {

                                                                $case_num = $result->case_no;
                                                        ?>
                                                                <option value="<?= $result->case_no; ?>"> <?= $case_num; ?> </option>
                                                        <?php }
                                                        } ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Select case_Id -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="search_case_id_type" name="search_case_id_type" onchange="load_data('',0);">
                                                        <option value=""> -- Select Case Id -- </option>
                                                        <?php
                                                        $getcase_idtype = mysqli_query($con, "SELECT DISTINCT `case_id`, `id` FROM `leg_create_case_dtl` WHERE `case_id` IS NOT NULL ORDER BY `id` DESC");
                                                        $numrows = mysqli_num_rows($getcase_idtype);
                                                        if ($numrows > 0) {

                                                            while ($result = mysqli_fetch_object($getcase_idtype)) {

                                                                $caseid = $result->case_id;
                                                        ?>
                                                                <option value="<?= $result->case_id; ?>"> <?= $caseid; ?> </option>
                                                        <?php }
                                                        } ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Select Case Year -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="search_case_year_type" name="search_case_year_type" onchange="load_data('',0);">
                                                        <option value=""> -- Select Case Year -- </option>
                                                        <?php
                                                        $getcase_no = mysqli_query($con, "SELECT DISTINCT case_year FROM leg_create_case_dtl  WHERE case_year IS NOT NULL AND case_year <> '' ORDER BY case_year");
                                                        $numrows = mysqli_num_rows($getcase_no);
                                                        if ($numrows > 0) {

                                                            while ($result = mysqli_fetch_object($getcase_no)) {

                                                                $case_num = $result->case_year;
                                                        ?>
                                                                <option value="<?= $result->case_year; ?>"> <?= $case_num; ?> </option>
                                                        <?php }
                                                        } ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Select Case Type -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="search_case_type" id="search_case_type" class="form-control select2" onchange="load_data('',0);">
                                                        <option value="">-- Select Case Type --</option>
                                                        <?php
                                                        $getcrtcasetype = mysqli_query($con, "SELECT DISTINCT y.`case_type`, y.`id` FROM `leg_create_case_dtl` x LEFT JOIN `leg_case_type` y ON x.`case_typ_id` = y.`id` WHERE y.`id` IS NOT NULL ORDER BY x.`case_typ_id` DESC");
                                                        $numrows = mysqli_num_rows($getcrtcasetype);
                                                        if ($numrows > 0) {
                                                            while ($fetchcrtcasedtls = mysqli_fetch_object($getcrtcasetype)) {
                                                                $crtcase_type = $fetchcrtcasedtls->case_type;
                                                        ?>
                                                                <option value=<?= $fetchcrtcasedtls->id; ?>> <?= $crtcase_type; ?> </option>

                                                        <?php
                                                            }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!--Select Section -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="search_section_type" name="search_section_type" onchange="load_data('',0);">
                                                        <option value=""> -- Select Section -- </option>
                                                        <?php
                                                        $getcase_no = mysqli_query($con, "SELECT section_name, id FROM leg_create_case_dtl  ORDER BY id ");
                                                        $numrows = mysqli_num_rows($getcase_no);
                                                        if ($numrows > 0) {

                                                            while ($result = mysqli_fetch_object($getcase_no)) {

                                                                $case_num = $result->section_name;
                                                        ?>
                                                                <option value="<?= $result->section_name; ?>"> <?= $case_num; ?> </option>
                                                        <?php }
                                                        } ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <!--Select State -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="search_state_type" name="search_state_type" onchange="load_data('',0);">
                                                        <option value=""> -- Select State -- </option>
                                                        <?php
                                                        $getcrtstatetype = mysqli_query($con, " SELECT DISTINCT y.`sname`, y.`id` FROM `leg_create_case_dtl` x LEFT JOIN `prj_state` y ON x.`state_id` = y.id WHERE y.`id` IS NOT NULL ORDER BY y.`sname` ASC ");

                                                        $numrows = mysqli_num_rows($getcrtstatetype);
                                                        if ($numrows > 0) {

                                                            while ($result = mysqli_fetch_object($getcrtstatetype)) {

                                                                $state_name = $result->sname;
                                                        ?>
                                                                <option value="<?= $result->id; ?>"> <?= $state_name; ?> </option>
                                                        <?php }
                                                        } ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Select Court -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="search_court_type" name="search_court_type" onchange="load_data('',0);">
                                                        <option value=""> -- Select Court -- </option>
                                                        <?php
                                                        $getcrtstatetype = mysqli_query($con, " SELECT DISTINCT y.`court_name`, y.`id` FROM `leg_create_case_dtl` x LEFT JOIN `leg_create_court` y ON x.`court_id` = y.id WHERE y.`id` IS NOT NULL ORDER BY x.`court_id` DESC ");

                                                        $numrows = mysqli_num_rows($getcrtstatetype);
                                                        if ($numrows > 0) {

                                                            while ($result = mysqli_fetch_object($getcrtstatetype)) {

                                                                $court_name = $result->court_name;
                                                        ?>
                                                                <option value="<?= $result->id; ?>"> <?= $court_name; ?> </option>
                                                        <?php }
                                                        } ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Select Petitioner ID -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="search_Petitioner_id_type" name="search_Petitioner_id_type" onchange="load_data('',0);">
                                                        <option value=""> -- Select Petitioner ID-- </option>
                                                        <?php
                                                        $getcase_idtype = mysqli_query($con, "SELECT petner_id ,id FROM leg_create_case_dtl ORDER BY id ");
                                                        $numrows = mysqli_num_rows($getcase_idtype);
                                                        if ($numrows > 0) {

                                                            while ($result = mysqli_fetch_object($getcase_idtype)) {

                                                                $caseid = $result->petner_id;
                                                        ?>
                                                                <option value="<?= $result->petner_id; ?>"> <?= $caseid; ?> </option>
                                                        <?php }
                                                        } ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Select Petitioner Name -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="search_petitioner_type" name="search_petitioner_type" onchange="load_data('',0);">
                                                        <option value=""> -- Select Petitioner Name-- </option>
                                                        <?php
                                                        $getcase_idtype = mysqli_query($con, "SELECT petner_name ,id FROM leg_create_case_dtl ORDER BY id ");
                                                        $numrows = mysqli_num_rows($getcase_idtype);
                                                        if ($numrows > 0) {

                                                            while ($result = mysqli_fetch_object($getcase_idtype)) {

                                                                $caseid = $result->petner_name;
                                                        ?>
                                                                <option value="<?= $result->petner_name; ?>"> <?= $caseid; ?> </option>
                                                        <?php }
                                                        } ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Select Lawyer -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="search_lawyer_type" name="search_lawyer_type" onchange="load_data('',0);">
                                                        <option value=""> -- Select Lawyer -- </option>
                                                        <?php
                                                        $getlawyertype = mysqli_query($con, "SELECT lawyer_name ,id FROM leg_create_lawyer ORDER BY id ");
                                                        $numrows = mysqli_num_rows($getlawyertype);
                                                        if ($numrows > 0) {

                                                            while ($result = mysqli_fetch_object($getlawyertype)) {

                                                                $lawyer_type = $result->lawyer_name;
                                                        ?>
                                                                <option value="<?= $result->id; ?>"> <?= $lawyer_type; ?> </option>
                                                        <?php }
                                                        } ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Select Created By -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="creator" name="creator" onchange="load_data('',0);">
                                                    <option value=""> --- Select Created By --- </option>
                                                        <?php echo getallEmployeeselectOption($con); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- STATUS -->
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="sts" id="sts" class="form-control" onchange="load_data('',0);">
                                                        <option value="">All Status</option>
                                                        <option value="0">Pending</option>
                                                        <option value="1">Approved</option>
                                                        <option value="6">Rejected</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="4">Hold</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Master search_input -->
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="num_rows mb-1">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control " name="state" id="maxRows" onChange="load_data('',0);">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="5000">Show ALL Rows</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <span class="pull-left table_filtericon mr-2" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                <div class="panel-body p-0">
                                    <div class="table-responsive" id="listing_reqtab">
                                        <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th>Sl No</th>
                                                    <th id="x.case_no" class="text-center sorting">Case No</th>
                                                    <th id="x.case_id" class="text-center sorting">Case Id </th>
                                                    <th id="x.regd_date" class="text-center sorting">Registration Date </th>
                                                    <th id="x.case_year" class="text-center sorting">Case Year</th>
                                                    <th id="t.case_type" class="text-center sorting">Case Type</th>
                                                    <th id="x.section_name" class="text-center sorting">Section</th>
                                                    <th id="p.sname" class="text-center sorting">State </th>
                                                    <th id="s.court_name" class="text-center sorting">Court</th>
                                                    <th id="x.petner_id" class="text-center sorting">Petitioner Id</th>
                                                    <th id="x.petner_name" class="text-center sorting">Petitioner Name</th>
                                                    <th id="l.lawyer_name" class="text-center sorting">Assign Lawyer</th>
                                                    <th id="x.hearing_date" class="text-center sorting">1st Hearing Date</th>
                                                    <th id="x.case_desc" class="text-center sorting">Case Description</th>
                                                    <th id="m.fullname" class="text-center sorting">Created By</th>
                                                    <th id="x.regd_date" class="text-center sorting">Creation Date</th>
                                                    <th id="x.approve_status" class="text-center sorting">Status</th>
                                                    <th id="x.id" class="text-center sorting">Status Details</th>
                                                    <?php
                                                    echo getApprover_delay_dynamic_th($con, "leg_create_history_dtl", "apvl_stage");
                                                    ?>
                                                    <th id="x.id" class="text-center sorting">Operation</th>
                                                    <input type="hidden" id="col" name="col" value="">
                                                    <input type="hidden" id="ord" name="ord" value="desc">
                                                </tr>
                                            </thead>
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
        </div>
    </section>
</div>

<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
    $('#from_date,#to_date').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: 'DD/MM/YYYY',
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
</script>
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>
<script>
    // Table column filter dynamic             
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO filterR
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
</script>

<script>
    $('#pro_id th.sorting').on("click", function() {
        var col = $('#col').val();
        var ord = $('#ord').val();
        if (col == "") {
            // Reset sorting classes for all headers
            $('#pro_id th').removeClass('desc asc');
            // Add ascending class to the clicked header
            $(this).addClass('asc');
            // Set column and order values
            var col = $(this).attr("id");
            var ord = "asc";
            $('#col').val(col);
            $('#ord').val(ord);
        } else {
            if ($(this).hasClass('asc')) {
                // Reset sorting classes for all headers
                $('#pro_id th').removeClass('desc asc');
                // Add descending class to the clicked header
                $(this).addClass('desc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "desc";
                $('#col').val(col);
                $('#ord').val(ord);
            } else {
                // Reset sorting classes for all headers
                $('#pro_id th').removeClass('desc asc');
                // Add ascending class to the clicked header
                $(this).addClass('asc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "asc";
                $('#col').val(col);
                $('#ord').val(ord);
            }
        }
        load_data();
    });

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var search_case_no_type = $('#search_case_no_type').val();
        var search_case_id_type = $('#search_case_id_type').val();
        var search_case_year_type = $('#search_case_year_type').val();
        var search_case_type = $('#search_case_type').val();
        var search_section_type = $('#search_section_type').val();
        var search_state_type = $('#search_state_type').val();
        var search_court_type = $('#search_court_type').val();
        var search_Petitioner_id_type = $('#search_Petitioner_id_type').val();
        var search_petitioner_type = $('#search_petitioner_type').val();
        var search_lawyer_type = $('#search_lawyer_type').val();
        var creator = $('#creator').val();
        var search_input_all = $('#search_input_all').val();
        var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
                                echo $val_tab_list;
                            } else {
                                echo '';
                            } ?>";
        var menuid = $('#menuid').val();
        var from_dt = $('#from_date').val().replace(/-/g, '/');
        if (from_dt) {
            var parts = from_dt.split('/');
            from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        var to_dt = $('#to_date').val().replace(/-/g, '/');
        if (to_dt) {
            var parts = to_dt.split('/');
            to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        $.ajax({
            url: "create_caseFor_All_Ajax.php",
            method: "POST",
            data: {
                action: "case_details",
                page: current,
                limit: limit,
                start: start,
                sts: sts,
                srch_case_no_type: search_case_no_type,
                srch_case_id_type: search_case_id_type,
                srch_case_year_type: search_case_year_type,
                srch_case_type: search_case_type,
                srch_section_type: search_section_type,
                srch_state_type: search_state_type,
                srch_court_type: search_court_type,
                srch_Petitioner_id_type: search_Petitioner_id_type,
                srch_petitioner_type: search_petitioner_type,
                srch_lawyer_type: search_lawyer_type,
                creator: creator,
                srch_input_all: search_input_all,
                col: col,
                ord: ord,
                from_dt: from_dt,
                to_dt: to_dt,
                tab_listdata: tab_listdata,
                menuid: menuid
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('#pro_id tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        load_data();
        //$('#pro_id th').addClass('sorting');            

    });
</script>
<script>
    // Success message
    <?php if (isset($_SESSION['msg'])) : ?>
        swal({
            title: "Success",
            text: "<?php echo $_SESSION['msg']; ?>",
            icon: "success",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['msg']); ?>
        });
    <?php endif; ?>

    // Error message
    <?php if (isset($_SESSION['existmsg'])) : ?>
        swal({
            title: "Error",
            text: "<?php echo $_SESSION['existmsg']; ?>",
            icon: "error",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['existmsg']); ?>
        });
    <?php endif; ?>
</script>
<script>
    function download_excelpdf(option) {
        // var limit = $('#maxRows').val();
        var search_case_no_type = $('#search_case_no_type').val();
        var search_case_id_type = $('#search_case_id_type').val();
        var search_case_year_type = $('#search_case_year_type').val();
        var search_case_type = $('#search_case_type').val();
        var search_section_type = $('#search_section_type').val();
        var search_state_type = $('#search_state_type').val();
        var search_court_type = $('#search_court_type').val();
        var search_Petitioner_id_type = $('#search_Petitioner_id_type').val();
        var search_petitioner_type = $('#search_petitioner_type').val();
        var search_lawyer_type = $('#search_lawyer_type').val();
        var creator = $('#creator').val();
        var search_input_all = $('#search_input_all').val();
        var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
                                echo $val_tab_list;
                            } else {
                                echo '';
                            } ?>";
        var menuid = $('#menuid').val();
        var from_dt = $('#from_date').val().replace(/-/g, '/');
        if (from_dt) {
            var parts = from_dt.split('/');
            from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        var to_dt = $('#to_date').val().replace(/-/g, '/');
        if (to_dt) {
            var parts = to_dt.split('/');
            to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        if (option == 1) {
            var all_list_dtls = 'all_list_dtls';
            window.location.replace("create_case_allList_pdf.php?action=" + all_list_dtls + "&search_case_type=" + search_case_type + "&search_state_type=" + search_state_type + "&search_case_year_type=" + search_case_year_type + "&search_section_type=" + search_section_type + "&search_Petitioner_id_type=" + search_Petitioner_id_type + "&search_petitioner_type=" + search_petitioner_type + "&search_case_no_type=" + search_case_no_type + "&search_case_id_type=" + search_case_id_type + "&creator=" + creator + "&search_lawyer_type=" + search_lawyer_type + "&search_court_type=" + search_court_type + "&search_input_all=" + search_input_all + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata + "&menuid=" + menuid);
        allActivity('PDF Data');
            
        }
        if (option == 2) {
            var all_list_dtls = 'all_list_dtls';
            window.location.replace("create_case_allList_excel.php?action=" + all_list_dtls + "&search_case_type=" + search_case_type + "&search_state_type=" + search_state_type + "&search_case_year_type=" + search_case_year_type + "&search_section_type=" + search_section_type + "&search_Petitioner_id_type=" + search_Petitioner_id_type + "&search_petitioner_type=" + search_petitioner_type + "&search_case_no_type=" + search_case_no_type + "&search_case_id_type=" + search_case_id_type + "&creator=" + creator + "&search_lawyer_type=" + search_lawyer_type + "&search_court_type=" + search_court_type + "&search_input_all=" + search_input_all + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata + "&menuid=" + menuid);
        allActivity('Excel Data');
            
        }
        if (option == 3) {
            var all_list_dtls = 'all_list_dtls';
            window.location.replace("create_case_allList_excel_all.php?action=" + all_list_dtls + "&search_case_type=" + search_case_type + "&search_state_type=" + search_state_type + "&search_case_year_type=" + search_case_year_type + "&search_section_type=" + search_section_type + "&search_Petitioner_id_type=" + search_Petitioner_id_type + "&search_petitioner_type=" + search_petitioner_type + "&search_case_no_type=" + search_case_no_type + "&search_case_id_type=" + search_case_id_type + "&creator=" + creator + "&search_lawyer_type=" + search_lawyer_type + "&search_court_type=" + search_court_type + "&search_input_all=" + search_input_all + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&tab_listdata=" + tab_listdata + "&menuid=" + menuid);
        
            allActivity('Excel All Data');
        }
    }
    
    
    var module = "Master";
    var sub_module = "General";
    var sub_sub_module = "Legal";
    var sub_sub_module2 = "Create case";
    var module_dtls = "basic/master/legal/create_case/create_case_ForAll.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    
    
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
                console.log('All Activity:', response);
            },
            error: function (xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
            }
        });
    }
    
</script>