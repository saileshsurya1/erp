<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL paymnet request. 
# About Page: This page is used for Bank Approval List listing.
# Creation By: Banita Swain
# Creation Date: 
# Linked Page(s): finalrequest.php
# Database Tables: 
//======================================================================================
require_once('../../auth.php');
require_once('../../authadmin.php');
require_once('../../config.php');

include('../../approvalmatrixfunction.php');
include('payfunction.php');
require_once '../../new_header.php';
?>
<?php $tabtype = $_GET['tab_type']; ?>
<?php 
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $sql1=mysqli_query($con,"SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
    $fetchqapprv1=mysqli_fetch_object($sql1);
    $fetchqapprv1->first_approver;
    $first = explode(",", $fetchqapprv1->first_approver);

    $fetchqapprv1->sec_approver;
    $second = explode(",", $fetchqapprv1->sec_approver);
    $third = $fetchqapprv1->repayment_apprv;
    
    if (in_array($sessionid, $first)) {
        $frstappvid = $sessionid;
    }
    if (in_array($sessionid, $second)) {
        $secondappvid = $sessionid;
    }
    $fetchqapprv1->third_approver;
    $third = explode(",", $fetchqapprv1->third_approver);


    $fetchqapprv1->repayment_apprv;
    $repay_apprv = explode(",", $fetchqapprv1->repayment_apprv);
    
    if (in_array($sessionid, $first)) {
        $frstappvid = $sessionid;
        $show = "1";
    }
    if (in_array($sessionid, $second)) {
        $secondappvid = $sessionid;
        $show = "1";
    }
    if (in_array($sessionid, $third)) {
        $thirdappvid = $sessionid;
        $show = "1";
    }
    if ($sessionid== $repay_apprv) {
        $repay_apprvid = $sessionid;
        $show = "1";
    }
    if($sessionid == $frstappvid || $sessionid == $repay_apprvid){
        $appcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1'  AND ap.created_on >='2024-01-01' AND ap.created_on >='2024-01-01' AND x.bank_payment_sts ='2' AND ap.aprvl_stg = '11' ";

            $appstatement = mysqli_query($con, $appcntresult1);
            $total_app_data = mysqli_num_rows($appstatement);


     $pendcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1' AND ap.created_on >='2024-01-01' AND (x.bank_payment_sts ='0' OR x.bank_payment_sts ='4' OR x.bank_payment_sts ='5' OR x.bank_payment_sts ='6') AND ap.aprvl_stg = '11'";

        $pendstatement = mysqli_query($con, $pendcntresult1);
        $total_pend_data = mysqli_num_rows($pendstatement);

     $rejcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1' AND ap.created_on >='2024-01-01' AND x.bank_payment_sts ='4' AND ap.aprvl_stg = '11'";

        $rejdstatement = mysqli_query($con, $rejcntresult1);
        $total_rej_data = mysqli_num_rows($rejdstatement);

    }
    if($sessionid == $secondappvid){
    $appcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1' AND ap.created_on >='2024-01-01' AND x.bank_payment_sts ='3' AND ap.aprvl_stg = '11'";
        $appstatement = mysqli_query($con, $appcntresult1);
        $total_app_data = mysqli_num_rows($appstatement);


    $pendcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1' AND ap.created_on >='2024-01-01' AND x.bank_payment_sts ='2' AND ap.aprvl_stg = '11'";
    $pendstatement = mysqli_query($con, $pendcntresult1);
    $total_pend_data = mysqli_num_rows($pendstatement);

    
     $rejcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1' AND ap.created_on >='2024-01-01' AND x.bank_payment_sts ='5' AND ap.aprvl_stg = '11'";

        $rejdstatement = mysqli_query($con, $rejcntresult1);
        $total_rej_data = mysqli_num_rows($rejdstatement);
    }
    if($sessionid == $thirdappvid){
    $appcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1' AND ap.created_on >='2024-01-01' AND x.bank_payment_sts ='1' AND ap.aprvl_stg = '11'";
        $appstatement = mysqli_query($con, $appcntresult1);
        $total_app_data = mysqli_num_rows($appstatement);

    $pendcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1' AND ap.created_on >='2024-01-01' AND x.bank_payment_sts ='3' AND ap.aprvl_stg = '11'";
    $pendstatement = mysqli_query($con, $pendcntresult1);
    $total_pend_data = mysqli_num_rows($pendstatement);

     $rejcntresult1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1' AND ap.created_on >='2024-01-01' AND x.bank_payment_sts ='6' AND ap.aprvl_stg = '11'";

        $rejdstatement = mysqli_query($con, $rejcntresult1);
        $total_rej_data = mysqli_num_rows($rejdstatement);
    }

?>
<title>Manage Payment Request: Suryam Group</title>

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

    #pro_id th,
    #pro_id td {
        white-space: nowrap;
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
</style>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <a href="finalrequest.php" style="border: 1px solid #28A745; background-color: <?php echo $abgc ?>; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $atv ?>">Finance Request</a>
                            <a href="finalexprequest.php" style="border: 1px solid #28A745; background-color: <?php echo $abgc ?>; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $eatv ?>">Expense Request</a>
                            <a href="finalinfr_payrqst.php" style="border: 1px solid #007BFF; background-color:#007BFF ; color: white;padding: 6px 15px;"  class="btn btn-md <?php echo $infreatv ?>">Infra Payment Request</a>
                        </div>
                    </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                            <ul class="nav nav-tabs">
                                <?php if (!(isset($_GET['payment_type'])) && $_GET['payment_type'] == "") { 
                                    $atv = 'active';
                                } else $atv = "";
                                if ((isset($_GET['payment_type'])) && $_GET['payment_type'] == "approve") {
                                    $aatv = 'active';
                                } else $aatv = "";
                                if ((isset($_GET['payment_type'])) && $_GET['payment_type'] == "reject") {
                                    $patv = 'active';
                                } else $renatv = "";  // End of  Sreedhar code for the tab active as per Url
                                
                                ?>

                                <?php 
                                if (in_array($sessionid, $first)) { ?>
                                    <li class="<?php echo  $atv; ?>"><a href="finalinfr_payrqst.php" onclick="tabfunction('10')">My Pending  <span class="badge"><?php echo $total_pend_data; ?></span> </a> </li>
                                   <li class="<?php echo $aatv; ?>"><a href="finalinfr_payrqst.php?payment_type=approve" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $total_app_data; ?></span></a></li>
                                   <li class="<?php echo $patv; ?>"><a href="finalinfr_payrqst.php?payment_type=reject" onclick="tabfunction('2')">Reject <span class="badge"><?php echo $total_rej_data; ?></span></a></li>
                                <?php  }?>
                                <?php  if (in_array($sessionid, $second)) {?>
                                    <li class="<?php echo  $atv; ?>"><a href="finalinfr_payrqst.php" onclick="tabfunction('10')">My Pending  <span class="badge"><?php echo $total_pend_data; ?></span> </a> </li>
                                   <li class="<?php echo $aatv; ?>"><a href="finalinfr_payrqst.php?payment_type=approve" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $total_app_data; ?></span></a></li>
                                   <li class="<?php echo $patv; ?>"><a href="finalinfr_payrqst.php?payment_type=reject" onclick="tabfunction('2')">Reject <span class="badge"><?php echo $total_rej_data; ?></span></a></li>
                                <?php  }?>
                                <?php  if (in_array($sessionid, $third)) {?>
                                    <li class="<?php echo  $atv; ?>"><a href="finalinfr_payrqst.php" onclick="tabfunction('10')">My Pending  <span class="badge"><?php echo $total_pend_data; ?></span> </a> </li>
                                   <li class="<?php echo $aatv; ?>"><a href="finalinfr_payrqst.php?payment_type=approve" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $total_app_data; ?></span></a></li>
                                   <li class="<?php echo $patv; ?>"><a href="finalinfr_payrqst.php?payment_type=reject" onclick="tabfunction('2')">Reject <span class="badge"><?php echo $total_rej_data; ?></span></a></li>
                                <?php  }?>
                                <?php  if ($sessionid== $third) {?>
                                    <li class="<?php echo  $atv; ?>"><a href="finalinfr_payrqst.php" onclick="tabfunction('10')">My Pending  <span class="badge"><?php echo $total_pend_data; ?></span> </a> </li>
                                <?php  }?>

                                
                                
                            </ul>
                        </div>
                        <input type="hidden" name="tab_type" id="tab_type" value="<?php echo $_GET['payment_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-left">Bank Approval List</h4>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in table-responsive" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" name="" id="gettab" value="1">
                                            <input type="hidden" name="" id="firstids" value="<?php echo $frstappvid;?>">
                                            <input type="hidden" name="" id="secids" value="<?php echo $secondappvid;?>">
                                            <input type="hidden" name="" id="third" value="<?php echo $thirdappvid;?>">
                                            <input type="hidden" name="" id="repay_apprids" value="<?php echo $repay_apprvid;?>">
                                            <input type="hidden" id="currentstatus" value="">
                                            <input type="hidden" id="sess_id" value="<?php echo $sessionid; ?>">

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
                                                <div class="form-group mb-1">
                                                    <select name="r_number" id="r_number" class="form-control select2" onChange="load_data('', 0)">
                                                        <<option class="w3-opacity" value=""> ---Select Request No.--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT `req_no` FROM `infra_exp_payment_request` ORDER BY id ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->req_no . '">' . $fetch->req_no . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1 ">
                                                    <select name="r_amount" id="r_amount" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value=""> ---Select Amount--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT DISTINCT `total_amount` FROM `infra_exp_payment_request` ORDER BY `id` ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->total_amount . '">' . $fetch->total_amount . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="emp_name" id="emp_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Pay Request By - (Employee)</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" onChange="load_data('', 0)" name="projectnm" id="projectnm">
                                                       <option class="w3-opacity" value=""> ---Select Project ---  </option>
                                                       <?php
                                                       $result =  mysqli_query($con, "SELECT y.`pname`, y.`id` FROM `infra_exp_payment_request` x,`prj_project` y WHERE x.`project_id`=y.`id` AND  x.`status`='1' Group BY y.`pname`");
                                                       while ($fetch = mysqli_fetch_object($result)) 
                                                       {
                                                          echo '<option value="'.$fetch->pname.'">'. $fetch->pname.'</option>';
                                                       }
                                                       ?>
                                                     </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" name="payreqfor" id="payreqfor" onChange="load_data('', 0)">
                                                        <option value="">Pay Request For - (Employee)</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                                    <div class="text-center">
                                                        <input type="button" value="Clear" class="btn btn-success form-control" onclick="clearForm()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="dropdown">
                                                        <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <!-- <div class="form-group mb-1">
                                                        <?php if (!(isset($_GET['payment_type'])) && $_GET['payment_type'] == '') { ?>
                                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" href="<?php echo SITE_URL; ?>/basic/finance/payment/all_payment_excel_downlod.php?action=alltab"><i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                        <?php }
                                                        if (isset($_GET['payment_type']) && $_GET['payment_type'] == 'apprv') { ?>
                                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" href="<?php echo SITE_URL; ?>/basic/finance/payment/all_payment_excel_downlod.php?action=approv"><i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                        <?php }
                                                        if (isset($_GET['payment_type']) && $_GET['payment_type'] == 'reject') { ?>
                                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" href="<?php echo SITE_URL; ?>/basic/finance/payment/all_payment_excel_downlod.php?action=reject"><i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                        <?php } ?>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-3"></div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows">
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
                                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">
                                                    <div class="dropdown">
                                                        <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead>
                                            <tr style="background-color:#ADD8E6;">
                                                <th>#</th>
                                                <th id="Request" class="text-center">Request For</th>
                                                <th id="rNumber" class="text-center pi ">Request Number</th>
                                                <th id="rDate" class="invoicenum ">Request Date</th>
                                                <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                                                <th id="rBy" class="text-center status ">Request By</th>
                                                <th id="Creditor" class="text-center platform ">Creditor Name</th>
                                                <th id="Project" class="text-center engineversion ">Project Name</th>
                                                <th id="Project" class="text-center engineversion ">Approve Date</th>
                                                <th id="dStatus" class="text-center viewp ">Status Details</th>
                                                
                                                <th>Operations</th>
                                               
                                            </tr>
                                        </thead>
                                        <?php 
                                            if ($show == "1") {
                                               $result1 = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `infra_exp_payment_request` x JOIN `infra_exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='1' AND ap.created_on >='2024-01-01' AND ap.aprvl_stg = '11' ";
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
<?php require_once('../../new_footer.php'); ?>
<script>
    function tabfunction(val) {
        var tabvalue = val;
        document.getElementById("gettab").value=tabvalue;
        load_data(1);
    }
    function expupdtsts(val){
        var stsval = val;
        var frst = $('#firstids').val();
        var secnd = $('#secids').val();
        var req_type = $('#reqtype'+stsval).val();
        var apprvmesg = $('#apprvmesg'+stsval).val();
        var apprvr = $('#sess_id').val();
        if(apprvr == frst){
            var apprvstg = "2";
        }
        if(apprvr == secnd){
            var apprvstg = "1";
        }
         $.ajax({
            url: "infr_update_status.php",
            method: "POST",
            data: {
                stsval: stsval,
                apprvmesg: apprvmesg,
                apprvr: apprvr,
                apprvstg: apprvstg,
                req_type: req_type,
            },
            success: function(data) {
                if (data='1') {
                    alert("Approved Success");
                    load_data();
                }else{
                    alert("Failed");
                    load_data();
                }
            }
        })
    }
    $(document).ready(function(){
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function (){
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
            $.map(th, function (ele) {
                return `<label>
                            <input type="checkbox" value="${ele}">
                            <span>${ele}</span>
                        </label>`;
            }).join('')
        );
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');
        function toggleColumn(event){
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all'){
                if (status){
                    $('#pro_id td, #pro_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                }else{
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
    $(".table_filtericon").click("on", function(){
        $(".table_column_filter").toggleClass("open");
    });
</script>
<script>
    function sreecall() {
        if ($('#cr_otheName').length) {
            $('#cr_otheName').prop('selectedIndex', 0).trigger('change');
        }
        load_data('', 0);
    }

    function clearForm() {
        $("#fdate, #todate").val("");
        $("#emp_name, #payreqfor, #r_number, #r_amount, #status").prop('selectedIndex', 0).trigger('change');
        $("#position").val("");
        if ($("#cr_nameVendor").length) {
            $("#cr_nameVendor").prop('selectedIndex', 0).trigger('change');
        }
        if ($("#cr_nameSupplier").length) {
            $("#cr_nameSupplier").prop('selectedIndex', 0).trigger('change');
        }
        if ($("#cr_nameTransporter").length) {
            $("#cr_nameTransporter").prop('selectedIndex', 0).trigger('change');
        }
        if ($("#cr_nameHead").length) {
            $("#cr_nameHead").prop('selectedIndex', 0).trigger('change');
        }
        if ($("#cr_otheName").length) {
            $("#cr_otheName").prop('selectedIndex', 0).trigger('change');
        }
        load_data(1, 0);
        var tabType = <?= json_encode($tabtype) ?>;
        statusfun(tabType);
    }

    function statusfun(sri) {
        if (sri === 'apprv') {
            document.getElementById("status").selectedIndex = 2;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
        if (sri === 'reject') {
            document.getElementById("status").selectedIndex = 3;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        
            var pgNm = "infrxpense";
       
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var apprvr = $('#sess_id').val();
        var query = "<?php echo $result1; ?>";
        var frst = $('#firstids').val();
        var secnd = $('#secids').val();
        var third = $('#third').val();
        var repay = $('#repay_apprids').val();
        var gettab = $('#tab_type').val();
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var emp_name = $('#emp_name').val();
        var payreqfor = $('#payreqfor').val();
        var projectnm = $('#projectnm').val();
        var cr_name = '';
        var headname = '';
        var cr_otheName = '';
        var forcreditor = $('#payreqfor').val();
        var cr_name = '';
        var headname = '';
        var cr_otheName = '';
        if (forcreditor == '') {
            forcreditor = 'blank';
        } else if (forcreditor == 'Supplier') {
            if ($('#cr_nameSupplier').length) {
                cr_name = $('#cr_nameSupplier').val();
            }
        } else if (forcreditor == 'Vendor') {
            if ($('#cr_nameVendor').length) {
                cr_name = $('#cr_nameVendor').val();
            }
        } else if (forcreditor == 'Transporter') {
            if ($('#cr_nameTransporter').length) {
                cr_name = $('#cr_nameTransporter').val();
            }
        } else if (forcreditor == 'Others') {
            if ($('#cr_nameHead').length) {
                headname = $('#cr_nameHead').val();
                if ($('#cr_otheName').length) {
                    cr_otheName = $('#cr_otheName').val();
                    // alert(cr_otheName)
                }
            }
        }
        var r_number = $('#r_number').val();
        var r_amount = $('#r_amount').val();
        var pf = $('#pf').val();
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '"+fdt+"'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '"+tdt+"'";
        }
        if (emp_name != '') {
            query += " AND a.`fullname` = '"+emp_name+"'";
        }
        if (payreqfor != '') {
            query += " AND cr.`fullname` = '"+payreqfor+"'";
        }
        if(projectnm!=''){
            query += " AND b.`pname` = '"+projectnm+"'";
        }
        if (r_number != '') {
            query += " AND x.`req_no` = '"+r_number+"'";
        }
        if (r_amount != '') {
            query += " AND x.`total_amount` = '"+r_amount+"'";
        }
        if (headname !== '') {
            query += " AND p.`othrhead` ='" + headname + "'  ";
        }
        if (cr_otheName !== '') {
            query += " AND p.`prtclr` ='" + cr_otheName + "'  ";
        }
        if(apprvr == frst || apprvr == repay){
            if(gettab=='approve') {
                 query += " AND x.bank_payment_sts ='2'  ";
            }else if(gettab=='reject') {
                 query += " AND x.bank_payment_sts ='4' ";
            }else{
                 query += " AND ( x.bank_payment_sts ='0' OR x.bank_payment_sts ='4' OR x.bank_payment_sts ='5' OR x.bank_payment_sts ='6') ";
            }
        }
        if(apprvr == secnd){
            if(gettab=='approve') {
                 query += " AND x.bank_payment_sts ='3'  ";
            }else if(gettab=='reject') {
                 query += " AND x.bank_payment_sts ='5' ";
            }else {
                 query += " AND x.bank_payment_sts ='2' ";
            }
        }
        if(apprvr == third){
            if(gettab=='approve') {
                 query += " AND x.bank_payment_sts ='1'  ";
            }else if(gettab=='reject') {
                 query += " AND x.bank_payment_sts ='6' ";
            }else {
                 query += " AND x.bank_payment_sts ='3' ";
            }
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
            sortby = "ORDER BY `x`.`id` DESC ";
        }
        if (field == 'Request') {
            query += " ORDER BY a.`fullname`";
        }
        if (field == 'rNumber') {
            query += " ORDER BY x.`req_no`";
        }
        if (field == 'rDate') {
            query += "ORDER BY x.`created_on`";
        }
        if (field == 'rAmount') {
            query += " ORDER BY x.`total_amount` ";
        }
        if (field == 'rBy') {
            query += " ORDER BY cr.`fullname`";
        }
        if (field == 'Creditor') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'Project') {
            query += " ORDER BY b.`pname` ";
        }
        if (field == 'Status') {
            query += " ORDER BY `z`.`payreq_status`";
        }
        if (field == 'dStatus') {
            query += " ORDER BY `z`.`payreq_status`";
        }
        query += sortby;
        console.log(query)
        // alert(cr_otheName)
        $.ajax({
            url: "get_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                payreqfor: forcreditor,
                headname: headname,
                cr_otheName: cr_otheName,
                gettab: gettab,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);

                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                $('#creditor').html(obj['creditors']);
                $('#removesection').remove();
                if (obj['Othercreditors']) {
                    $('#creditor').after(obj['Othercreditors']);
                } else {
                    $('#removesection').remove();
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
        load_data(1,0);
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
        load_data(1,0);
    });

    function downloadexcel_all() {
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        
            var pgNm = "infrxpense";
       
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var apprvr = $('#sess_id').val();
        var query = "<?php echo $result1; ?>";
        var frst = $('#firstids').val();
        var secnd = $('#secids').val();
        var third = $('#third').val();
        var repay = $('#repay_apprids').val();
        var gettab = $('#tab_type').val();
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var emp_name = $('#emp_name').val();
        var payreqfor = $('#payreqfor').val();
        var projectnm = $('#projectnm').val();
        var cr_name = '';
        var headname = '';
        var cr_otheName = '';
       
        var r_number = $('#r_number').val();
        var r_amount = $('#r_amount').val();
        var pf = $('#pf').val();
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '"+fdt+"'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '"+tdt+"'";
        }
        if (emp_name != '') {
            query += " AND a.`fullname` = '"+emp_name+"'";
        }
        if (payreqfor != '') {
            query += " AND cr.`fullname` = '"+payreqfor+"'";
        }
        if(projectnm!=''){
            query += " AND b.`pname` = '"+projectnm+"'";
        }
        if (r_number != '') {
            query += " AND x.`req_no` = '"+r_number+"'";
        }
        if (r_amount != '') {
            query += " AND x.`total_amount` = '"+r_amount+"'";
        }
        if (headname !== '') {
            query += " AND p.`othrhead` ='" + headname + "'  ";
        }
        if (cr_otheName !== '') {
            query += " AND p.`prtclr` ='" + cr_otheName + "'  ";
        }
        if(apprvr == frst || apprvr == repay){
            if(gettab=='approve') {
                 query += " AND x.bank_payment_sts ='2'  ";
            }else if(gettab=='reject') {
                 query += " AND x.bank_payment_sts ='4' ";
            }else{
                 query += " AND ( x.bank_payment_sts ='0' OR x.bank_payment_sts ='4' OR x.bank_payment_sts ='5' OR x.bank_payment_sts ='6') ";
            }
        }
        if(apprvr == secnd){
            if(gettab=='approve') {
                 query += " AND x.bank_payment_sts ='3'  ";
            }else if(gettab=='reject') {
                 query += " AND x.bank_payment_sts ='5' ";
            }else {
                 query += " AND x.bank_payment_sts ='2' ";
            }
        }
        if(apprvr == third){
            if(gettab=='approve') {
                 query += " AND x.bank_payment_sts ='1'  ";
            }else if(gettab=='reject') {
                 query += " AND x.bank_payment_sts ='6' ";
            }else {
                 query += " AND x.bank_payment_sts ='3' ";
            }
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
            sortby = "ORDER BY `x`.`id` DESC ";
        }
        if (field == 'Request') {
            query += " ORDER BY `x`.`payreqfor`";
        }
        if (field == 'rNumber') {
            query += " ORDER BY `z`.`pr_num`";
        }
        if (field == 'rDate') {
            query += "ORDER BY `x`.`payreqdt`";
        }
        if (field == 'rAmount') {
            query += " ORDER BY `z`.`payreq_amt`";
        }
        if (field == 'rBy') {
            query += " ORDER BY `y`.`fullname`";
        }
        if (field == 'Creditor') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'Project') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'Status') {
            query += " ORDER BY `z`.`payreq_status`";
        }
        if (field == 'dStatus') {
            query += " ORDER BY `z`.`payreq_status`";
        }
        query += sortby;
       // alert(query);
        
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/all_final_expreq_excel.php?query=" + query + "&gettab=" + gettab + "&apprvr=" + apprvr);
    }
</script>