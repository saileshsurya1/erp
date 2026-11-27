<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
require_once '../../new_header.php';

?>
<?php $tabtype = $_GET['tab_type']; ?>
<title>Manage Payment Request: Suryam Group</title>

<style type="text/css">
    /* color code  */
    .container1 {
        font-family: sans-serif;
        margin: 10px;
    }

    .legend-item {
        display: inline-flex;
        align-items: center;
        margin-right: 15px;
        cursor: pointer;
    }

    .box {
        width: 16px;
        height: 16px;
        margin-right: 6px;
        border-radius: 3px;
    }

    /* end color code */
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

    #sre_id th.sorting:after,
    #sre_id th.sorting.asc:after,
    #sre_id th.sorting.desc:after {
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
        margin-left: 0.5em;
    }

    #sre_id th.sorting:after {
        content: "\f0dc";
    }

    #sre_id th.sorting.asc:after {
        content: "\f0de";

    }

    #sre_id th.sorting.desc:after {
        content: "\f0dd";

    }

    #sre_id th.actv,
    #sre_id td.actv {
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

    .roller::-webkit-scrollbar-track {
        background: #d3c9c9;
    }

    .roller::-webkit-scrollbar-thumb {
        background: #bbb;

    }

    .roller::-webkit-scrollbar {
        width: 5px;
    }

    .emgncy {
        background-color: #00e5ff !important;
    }

    .emgncyoth {
        background-color: #00ff7b !important;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center"> All Payment Request</h4>

            </div>
        </div>
        <div class="row">
            <!-- Body Starts Here -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">

                    <div class="panel-heading clearfix p-0">
                        <?php
                        // if (!(isset($_GET['tab_type'])) && $_GET['tab_type'] == "") {
                        //     $bgc = '#007BFF';
                        //     $tc = 'white';
                        //     $atv = 'active';
                        // } else {
                        //     $bgc = 'white';
                        //     $tc = '#007BFF';
                        //     $atv = "";
                        // } 
                        ?>
                        <?php
                        // if (isset($_GET['tab_type']) && $_GET['tab_type'] == "apprv") {
                        //     $abgc = '#28A745';
                        //     $atc = 'white';
                        //     $eatv = 'active';
                        // } else {
                        //     $abgc = 'white';
                        //     $atc = '#28A745';
                        //     $eatv = "";
                        // } 
                        ?>
                        <?php
                        //  if (isset($_GET['tab_type']) && $_GET['tab_type'] == "reject") {
                        //     $rbgc = '#DC3545';
                        //     $ratc = 'white';
                        //     $ratv = 'active';
                        // } else {
                        //     $rbgc = 'white';
                        //     $ratc = '#DC3545';
                        //     $ratv = "";
                        // } 
                        ?>
                        <?php
                        // if (isset($_GET['tab_type']) && $_GET['tab_type'] == "assigned") {
                        //     $a_bg_col = '#17a2b8';
                        //     $a_col = 'white';
                        //     $a_active = 'active';
                        // } else {
                        //     $a_bg_col = 'white';
                        //     $a_col = '#17a2b8';
                        //     $a_active = "";
                        // } 
                        ?>
                        <?php
                        //  if (isset($_GET['tab_type']) && $_GET['tab_type'] == "p_assigned") {
                        //     $p_bg_col = '#ffc107';
                        //     $p_col = 'white';
                        //     $p_active = 'active';
                        // } else {
                        //     $p_bg_col = 'white';
                        //     $p_col = '#ffc107';
                        //     $p_active = "";
                        // } 
                        ?>
                        <?php
                        // if (isset($_GET['tab_type']) && $_GET['tab_type'] == "overseas") {
                        //     $obgc = '#6F42C1';   // Purple background
                        //     $otc  = 'white';     // White text
                        //     $oatv = 'active';
                        // } else {
                        //     $obgc = 'white';
                        //     $otc  = '#6F42C1';
                        //     $oatv = "";
                        // }
                        ?>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <!-- santosh -->
                            <ul class="nav nav-tabs">
                                <li class="<?php echo (!isset($_GET['tab_type']) || $_GET['tab_type'] == '') ? 'active' : '' ?>">
                                    <a href="mngpayrequest.php">All Request</a>
                                </li>

                                <li class="<?php echo (isset($_GET['tab_type']) && $_GET['tab_type'] == 'apprv') ? 'active' : '' ?>">
                                    <a href="mngpayrequest.php?tab_type=apprv">Approved</a>
                                </li>

                                <li class="<?php echo (isset($_GET['tab_type']) && $_GET['tab_type'] == 'reject') ? 'active' : '' ?>">
                                    <a href="mngpayrequest.php?tab_type=reject">Reject</a>
                                </li>

                                <li class="<?php echo ($_GET['tab_type'] == 'assigned') ? 'active' : '' ?>">
                                    <a href="assigned_pay_req.php" target="_blank">Not Assigned</a>
                                </li>

                                <li class="<?php echo ($_GET['tab_type'] == 'p_assigned') ? 'active' : '' ?>">
                                    <a href="partiallyassn.php" target="_blank">Partially Assigned</a>
                                </li>

                                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'rent_mngpayrequest.php' ? 'active' : '' ?>">
                                    <a href="rent_mngpayrequest.php" target="_blank">Rent</a>
                                </li>

                                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'optr_mngpayrequest.php' ? 'active' : '' ?>">
                                    <a href="optr_mngpayrequest.php" target="_blank">Operator</a>
                                </li>

                                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'security_mngpayrequest.php' ? 'active' : '' ?>">
                                    <a href="security_mngpayrequest.php" target="_blank">Security</a>
                                </li>

                                <li class="<?php echo (isset($_GET['tab_type']) && $_GET['tab_type'] == 'overseas') ? 'active' : '' ?>">
                                    <a href="mngpayrequest.php?tab_type=overseas" target="_blank">Overseas</a>
                                </li>
                            </ul>
                            <!-- <a href="mngpayrequest.php" style="border: 1px solid #007BFF; background-color:<?php echo $bgc ?> ; color: <?php echo $tc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $atv ?>">ALL Request</a>
                            <a href="mngpayrequest.php?tab_type=apprv" style="border: 1px solid #28A745; background-color: <?php echo $abgc ?>; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $eatv ?>">Approved</a>
                            <a href="mngpayrequest.php?tab_type=reject" style="border: 1px solid #DC3545; background-color: <?php echo $rbgc; ?>; color: <?php echo $ratc; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $ratv; ?>">Reject</a>
                            <a href="assigned_pay_req.php" style="border: 1px solid #17a2b8; background-color: <?php echo $a_bg_col; ?>; color: <?php echo $a_col; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $a_active; ?>" target="_blank">Not Assigned</a>
                            <a href="partiallyassn.php" style="border: 1px solid #ffc107; background-color: <?php echo $p_bg_col; ?>; color: <?php echo $p_col; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $p_active; ?>" target="_blank">Partially Assigned</a>
                            <a href="rent_mngpayrequest.php" style="border: 1px solid #3e28a7; background-color: #fff; color: #3e28a7;padding: 6px 15px;" class="btn btn-md" target="_blank">Rent</a>
                            <a href="optr_mngpayrequest.php" style="border: 1px solid #3e28a7; background-color: #fff; color: #3e28a7;padding: 6px 15px;" class="btn btn-md" target="_blank">Operator</a>
                            <a href="security_mngpayrequest.php" style="border: 1px solid #3e28a7; background-color: #fff; color: #3e28a7;padding: 6px 15px;" class="btn btn-md" target="_blank">Security</a>
                            <a href="mngpayrequest.php?tab_type=overseas" style="border: 1px solid #ecebf2; background-color: #fff; color: #000000;padding: 6px 15px;" class="btn btn-md" target="_blank">Overseas</a>Santosh 15-07-2026 -->

                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <div class="container1">
                                <div class="legend-item" data-class="emgncy">
                                    <div class="box red-box" style="background-color: #00e5ff !important;"></div>
                                    Urgent Payment
                                </div>
                                <?php if ($_GET['tab_type'] != 'overseas') { ?>
                                    <div class="legend-item" data-class="bg-org ">
                                        <div class="box green-box" style="background-color: #ff6f005e;"></div>
                                        Others Payment
                                    </div>
                                    <div class="legend-item" data-class="bg-org ">
                                        <div class="box green-box" style="background-color: #00ff7b;"></div>
                                        Quick Payment
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <div class="list_icon text-right " id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id" value=<?php echo $_SESSION['ERP_SESS_ID']; ?>>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                </a>
                                <a onclick="PRdownloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="PR Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php $tab = $_GET['tab_type'];
                    if ($tab == '') {
                        $condition = '';
                    } else if ($tab == 'apprv') {
                        $condition = ' AND `payreq_status` ="1" ';
                    } else if ($tab == 'reject') {
                        $condition = ' AND `payreq_status` ="6" ';
                    }
                    ?>
                    <div class="panel-heading clearfix">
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
                                <div class="form-group mb-1">
                                    <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Select Organisation</option>

                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="r_number" id="r_number" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Request Number</option>
                                        <?php $fetchdept = mysqli_query($con, "SELECT id,pr_num,is_multiple_prnum  FROM `fin_all_pay_request` WHERE status='1' AND (`request_for`!='Rent' AND `request_for`!='Operator') AND payment_type != '2' $condition   ORDER BY `id` DESC");
                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                            // if ($fetchdeptrs->is_multiple_prnum == 0) {
                                            //     $pr_num = $fetchdeptrs->pr_num;
                                            // } else {
                                            //     $prnums = explode('#', $fetchdeptrs->pr_num);
                                            //     $pr_num =  $prnums[0] . ' - ' . end($prnums);
                                            // }
                                            $pr_num = $fetchdeptrs->pr_num;
                                        ?>
                                            <option value="<?php echo $fetchdeptrs->id; ?>"><?php echo $pr_num; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="order_number" id="order_number" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Order Number</option>
                                        <?php $fetchorder = mysqli_query($con, "SELECT DISTINCT order_num  FROM `fin_all_pay_request` WHERE status='1' AND (`request_for`!='Rent' AND `request_for`!='Operator' AND `payment_type`!='2') AND payment_type != '2' $condition   ORDER BY `id` DESC");
                                        while ($fetchrders = mysqli_fetch_object($fetchorder)) {
                                            $ordernumber = $fetchrders->order_num;
                                        ?>
                                            <option value="<?php echo $ordernumber; ?>"><?php echo $ordernumber; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1 ">
                                    <select name="r_amount" id="r_amount" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Request Amount</option>
                                        <?php $fetchdept = mysqli_query($con, "SELECT DISTINCT payreq_amt FROM `fin_all_pay_request`  WHERE status='1' AND (`request_for`!='Rent' AND `request_for`!='Operator') AND payment_type != '2' $condition   ORDER BY `id` DESC");
                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                            $payreq_amt = $fetchdeptrs->payreq_amt;
                                        ?>
                                            <option value="<?php echo $payreq_amt; ?>">&#8377 <?php echo $payreq_amt; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <select name="emp_name" id="emp_name" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Pay Request By - (Employee)</option>
                                        <?php $fetchemp = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <select name="status" id="status" class="form-control" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] != 'overseas') {
                                                                                                echo 'disabled';
                                                                                            } ?> onChange="load_data('', 0)">
                                        <option value="">All Status</option>
                                        <option value="0">Pending</option>
                                        <option value="1" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'apprv') {
                                                                echo 'selected';
                                                            } ?>>Approved</option>
                                        <option value="6" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'reject') {
                                                                echo 'selected';
                                                            } ?>>Reject</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <select class="form-control select2" name="payreqfor" id="payreqfor" onChange="load_data('', 0)">
                                        <option value="">Payment Request For</option>
                                        <option value="Supplier">Supplier</option>
                                        <?php if ($_GET['tab_type'] != 'overseas') { ?>
                                            <option value="Vendor">Vendor</option>
                                            <option value="Transporter">Transporter</option>
                                            <option value="GST">GST</option>
                                            <option value="Withdraw">Withdraw</option>
                                            <option value="Collection">Collection</option>
                                            <option value="Others">Others</option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="creditor">
                                <!-- this is required do not remove this div-->
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <select name="project_id" id="project_id" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Project Name</option>
                                        <?php $fetcprjs = mysqli_query($con, "SELECT DISTINCT id,pname FROM prj_project");
                                        while ($fetcprj = mysqli_fetch_object($fetcprjs)) {
                                        ?>
                                            <option value="<?php echo $fetcprj->id; ?>"><?php echo $fetcprj->pname; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <select name="sub_project_id" id="sub_project_id" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Sub Project Name</option>
                                        <?php $fetcprjs = mysqli_query($con, "SELECT DISTINCT id,spname FROM prj_subproject");
                                        while ($fetcprj = mysqli_fetch_object($fetcprjs)) {
                                        ?>
                                            <option value="<?php echo $fetcprj->id; ?>"><?php echo $fetcprj->spname; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select class="form-control select2" name="payment_type" id="payment_type" onChange="load_data('', 0)">
                                        <option value="">Payment Type</option>
                                        <option value="0">Normal</option>
                                        <option value="1">Urgent / Quick</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                                <div class="num_rows">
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
                            <div class="col-lg-1 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                <div class="text-center">
                                    <input type="button" value="Clear" class="btn btn-success form-control" onclick="clearForm()">
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-2 col-sm-4 col-xs-4">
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
                    </div>
                    <div class="panel-body p-1">
                        <div class="table-responsive roller" style="max-height:539px;">
                            <table class="table table-striped table-bordered table-hover w-100" id='sre_id' style="overflow-x:auto;">
                                <thead style="background-color: antiquewhite;position: sticky; top: 0; z-index: 1;">
                                    <tr>
                                        <th>#</th>
                                        <th id="Organisation" class="text-center">Organisation Name </th>
                                        <th id="Request" class="text-center">Request For</th>
                                        <th id="rNumber" class="text-center pi ">Request Number</th>
                                        <th id="rDate" class="invoicenum ">Request Date</th>
                                        <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "overseas") { ?>
                                            <th id="currency" class="text-center currency ">Currency</th>
                                            <th id="ex_rate" class="text-center ex_rate ">Exchange Rate</th>
                                        <?php } ?>
                                        <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                                        <th id="rBy" class="text-center status ">Request By</th>
                                        <th id="Creditor" class="text-center platform ">Creditor Type</th>
                                        <th id="Creditor" class="text-center platform ">Creditor Name</th>
                                        <th id="Project" class="text-center engineversion ">Project Name</th>
                                        <th id="SubProject" class="text-center engineversion ">Sub Project Name</th>
                                        <th id="Project" class="text-center engineversion ">Business Unit</th>
                                        <th id="Project" class="text-center engineversion ">Order Number</th>
                                        <!-- cmnt 16-9-26 start -->
                                        <!-- <th id="Status" class="text-center operations ">Last Approval Date</th>
                                        <th id="Status" class="text-center operations ">Last Banking Approval Date</th> -->
                                        <th id="paymenType" class="text-center type">Payment Type</th>
                                        <th id="Status" class="text-center operations ">Status</th>
                                        <th id="dStatus" class="text-center viewp ">Status Details</th>
                                        <!-- 21/09/2026 start sailesh -->
                                        <?php
                                        $histrytable = "fin_payreq_aprvl_msg";
                                        $history_stage = "reqaprvstg";
                                        echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                        ?>
                                        <!-- 21/09/2026 end sailesh -->
                                        <th id="dStatus" class="text-center viewp ">Payment Mode</th>
                                        <th id="dStatus" class="text-center viewp ">Reflect in Ledger</th>
                                        <!--<th id="Status" class="text-center operations ">Banking Approval Status</th>-->
                                        <th class="text-center operations ">Approval History</th>
                                        <th>Operations</th>
                                    </tr>
                                </thead>
                                <?php
                                $_GET['tab_type'];
                                ?>
                                <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) {
                                    $condition = " AND z.`payreq_status` = '1'";
                                } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) {
                                    $condition = " AND z.`payreq_status` = '6'";
                                } else {
                                    $condition = "";
                                }
                                if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'overseas')) {
                                    $result1 = "SELECT x.payreqfor, x.id, x.payreqdt, x.reqbyid, y.fullname, z.payreq_status, z.pay_request_id, z.organisation_id, z.project_id, z.sub_prj, z.is_multiple_prnum, z.pr_num, z.payreq_amt, z.current_aprvl_stage, z.total_aprv_stage, z.nxt_aprvl_stage, z.currency, z.order_num, z.payment_status, z.bank_payment_sts, z.emergency_pay, /* organisation */ s.organisation, /* Others Payment */ p.othrhead, p.prtclr, /* Supplier Payment */ fs.splrnm, fs.prjctnm, fs.po_num, fs.currency_cd AS supplier_currency, fs.ex_rate, ps.supplier_name, pj.pname , psj.spname, (SELECT fpm.created_on FROM fin_payreq_aprvl_msg fpm WHERE fpm.payreqid = x.id ORDER BY fpm.id DESC LIMIT 1) AS last_approval_date, (SELECT fav.created_on FROM fin_all_payment_finapprv fav WHERE fav.payreq_id = x.id ORDER BY fav.id DESC LIMIT 1) AS bank_approval_date FROM fin_payment_request x INNER JOIN mstr_emp y ON y.id = x.reqbyid INNER JOIN fin_all_pay_request z ON z.pay_request_id = x.id LEFT JOIN prj_organisation s ON s.id = z.organisation_id LEFT JOIN fin_payment_request_others p ON p.payreq_id = z.pay_request_id LEFT JOIN fin_payment_request_supplier fs ON fs.payreq_id = z.pay_request_id LEFT JOIN prj_supplier ps ON ps.id = fs.splrnm LEFT JOIN prj_project pj ON pj.id = z.project_id LEFT JOIN prj_subproject psj ON psj.id = z.sub_prj WHERE x.status = '1' AND x.payreqfor = 'Supplier' AND fs.currency_cd IS NOT NULL AND fs.currency_cd <> '' AND fs.currency_cd <> 'INR'";
                                } else {
                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,z.id as allreq_id,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE z.request_for !='Advance Rent' AND x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND (z.`request_for`!='Rent') AND z.payment_type != '2' $condition";
                                }
                                ?>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div class="col-lg-12 mt-1" id="rows_count"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- START: 19-09-2026 - Approval History Modal -->
<div class="modal fade" id="approvalHistoryModal" tabindex="-1" role="dialog" aria-labelledby="approvalHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="width: 85%;">
        <div class="modal-content">
            <div class="modal-header bg-primary" style="background-color: #337ab7; color: #fff; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="approvalHistoryModalLabel"><i class="fa fa-history"></i> Approval & Action History</h4>
            </div>
            <div class="modal-body" id="approvalHistoryModalBody" style="max-height: 75vh; overflow-y: auto;">
                <div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i>
                    <p style="margin-top: 10px;">Loading history...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- END: 19-09-2026 -->

<?php require_once('../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        let th = $('#sre_id th').map(function() {
            return $(this).text();
        }).get();
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
            }).join('')
        );
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            if (value == 'all') {
                if (status) {
                    $('#sre_id td, #sre_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#sre_id td, #sre_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#sre_id td, #sre_id th').toggle(status);
            } else {
                $('#sre_id td:nth-child(' + (th.indexOf(value) + 1) + '), #sre_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    let today = new Date();
    let threeMonthsAgo = new Date();
    threeMonthsAgo.setMonth(today.getMonth() - 3);
    let formatDate = (date) => date.toISOString().split("T")[0];
    // Set default values
    $("#fdate").val(formatDate(threeMonthsAgo));
    $("#todate").val(formatDate(today));
    // Ensure "From Date" cannot be later than "To Date"
    $("#fdate").on("change", function() {
        let fromDate = $(this).val();
        $("#todate").attr("min", fromDate); // Restrict "To Date" to be >= "From Date"
    });
    // Ensure "To Date" cannot be earlier than "From Date"
    $("#todate").on("change", function() {
        let toDate = $(this).val();
        $("#fdate").attr("max", toDate); // Restrict "From Date" to be <= "To Date"
    });
    // Set initial min/max constraints
    $("#fdate").attr("max", formatDate(today));
    $("#todate").attr("min", formatDate(threeMonthsAgo));
</script>
<script>
    function sreecall() {
        if ($('#cr_otheName').length) {
            $('#cr_otheName').prop('selectedIndex', 0).trigger('change');
        }
        load_data('', 0);
    }

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLdrpay', window.location.href);
    }

    function clearForm() {
        let today = new Date();
        let threeMonthsAgo = new Date();
        threeMonthsAgo.setMonth(today.getMonth() - 3);
        let formatDate = (date) => date.toISOString().split("T")[0];
        // Set default values
        $("#fdate").val(formatDate(threeMonthsAgo));
        $("#todate").val(formatDate(today));
        // Ensure "From Date" cannot be later than "To Date"
        $("#fdate").on("change", function() {
            let fromDate = $(this).val();
            $("#todate").attr("min", fromDate); // Restrict "To Date" to be >= "From Date"
        });
        // Ensure "To Date" cannot be earlier than "From Date"
        $("#todate").on("change", function() {
            let toDate = $(this).val();
            $("#fdate").attr("max", toDate); // Restrict "From Date" to be <= "To Date"
        });
        // Set initial min/max constraints
        $("#fdate").attr("max", formatDate(today));
        $("#todate").attr("min", formatDate(threeMonthsAgo));
        $("#emp_name, #org_name, #payreqfor, #r_number,#order_number,#r_amount, #status, #project_id, #sub_project_id, #payment_type").prop('selectedIndex', 0).trigger('change');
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
        load_data('', 0);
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
        $('#sre_id td, #sre_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var pgNm = "";
        var type = "<?php echo $_GET['tab_type']; ?>";
        if (type == 'overseas') {
            pgNm = 'overseas';
        } else {
            pgNm = 'allpayreq';
        }

        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var emp_name = $('#emp_name').val();
        var org_name = $('#org_name').val();
        var payreqfor = $('#payreqfor').val();
        var forcreditor = $('#payreqfor').val();
        var payment_type = $('#payment_type').val();
        var project_id = $('#project_id').val();
        var sub_project_id = $('#sub_project_id').val();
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
        var order_number = $('#order_number').val();
        var r_amount = $('#r_amount').val();
        var status = $('#status').val();
        var pf = $('#pf').val();
        if (fdt != '' && tdt != '') {
            query += " AND x.`payreqdt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
        } else if (fdt != '') {
            query += " AND x.`payreqdt` = '" + fdt + "' ";
        } else if (tdt != '') {
            query += " AND x.`payreqdt` = '" + tdt + "' ";
        }
        if (emp_name != '') {
            query += " AND x.`reqbyid` ='" + emp_name + "' ";
        }
        if (org_name != '') {
            query += " AND z.`organisation_id` ='" + org_name + "' ";
        }
        if (payreqfor != '') {
            query += " AND x.payreqfor  LIKE '%" + payreqfor + "%' ";
        }
        if (payment_type != '') {
            query += " AND z.emergency_pay ='" + payment_type + "' ";
        }
        if (project_id != '') {
            query += " AND z.project_id ='" + project_id + "' ";
        }
        if (sub_project_id != '') {
            query += " AND z.sub_prj ='" + sub_project_id + "' ";
        }
        if (r_number != '') {
            query += " AND z.id  ='" + r_number + "'";
        }
        if (order_number != '') {
            query += " AND z.order_num  ='" + order_number + "'";
        }
        if (status != '') {
            query += " AND z.`payreq_status` ='" + status + "'";
        }
        if (r_amount != '') {
            query += " AND z.`payreq_amt` LIKE '%" + r_amount + "%' ";
        }
        if (cr_name !== '') {
            query += " AND z.party_name ='" + cr_name + "'  ";
            var crid = cr_name;
        }
        if (headname !== '') {
            query += " AND p.`othrhead` ='" + headname + "'  ";
        }
        if (cr_otheName !== '') {
            query += " AND p.`prtclr` ='" + cr_otheName + "'  ";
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
        if (field == 'Organisation') {
            query += " ORDER BY `s`.`organisation` ";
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
        $.ajax({
            url: "get_data_allpayreq_srp.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                payreqfor: forcreditor,
                crid: crid,
                headname: headname,
                cr_otheName: cr_otheName,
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

    function downloadexcel() {
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        const date1 = new Date(fdt);
        const date2 = new Date(tdt);
        const diffInMs = date2 - date1;
        const diffInDays = diffInMs / (1000 * 60 * 60 * 24);

        if (diffInDays >= 365) {
            Swal.fire({
                title: 'Large Data Warning!',
                text: 'You are going to download data for 1 year or more.',
                icon: 'warning',
                confirmButtonText: 'Proceed',
                confirmButtonColor: '#3085d6',
                showCancelButton: true,
                cancelButtonText: 'Cancel',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the download
                    performDownload();
                }
            });
        } else {
            performDownload(); // No warning needed
        }

        function performDownload() {
            <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) { ?>
                var tabid = "1";
            <?php } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) { ?>
                var tabid = "6";
            <?php } else { ?>
                var tabid = "10"
            <?php } ?>
            var session_id = $('#session_id').val();
            var org_name = $('#org_name').val();
            var r_number = $('#r_number').val();
            var order_number = $('#order_number').val();
            var r_amount = $('#r_amount').val();
            var emp_name = $('#emp_name').val();
            var status = $('#status').val();
            var payreqfor = $('#payreqfor').val();
            var payment_type = $('#payment_type').val();
            var project_id = $('#project_id').val();
            var sub_project_id = $('#sub_project_id').val();
            var headname = '';
            var cr_otheName = '';
            var cr_name = '';
            if (payreqfor == 'Supplier') {
                if ($('#cr_nameSupplier').length) {
                    cr_name = $('#cr_nameSupplier').val();
                }
            } else if (payreqfor == 'Vendor') {
                if ($('#cr_nameVendor').length) {
                    cr_name = $('#cr_nameVendor').val();
                }
            } else if (payreqfor == 'Transporter') {
                if ($('#cr_nameTransporter').length) {
                    cr_name = $('#cr_nameTransporter').val();
                }
            } else if (payreqfor == 'Others') {
                if ($('#cr_nameHead').length) {
                    headname = $('#cr_nameHead').val();
                    if ($('#cr_otheName').length) {
                        cr_otheName = $('#cr_otheName').val();
                        // alert(cr_otheName)
                    }
                }
            }
            window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/mngpayrequest_downlaod_excel.php?id=" + tabid +
                "&sesid=" + session_id + "&from_date=" + fdt +
                "&to_date=" + tdt + "&emp_name=" + emp_name + "&org_name=" + org_name + "&r_number=" + r_number + "&order_number=" + order_number +
                "&r_amount=" + r_amount + "&status=" + status + "&payreqfor=" + payreqfor + "&payment_type=" + payment_type + "&project=" + project_id + "&subproject=" + sub_project_id + "&cr_otheName=" + cr_otheName + "&headname=" + headname + "&cr_name=" + cr_name);
        }

    }

    function PRdownloadexcel() {
        var tabid = "10";
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/prpayrequest_downlaod_excel.php?id=" + tabid);
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');

        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data();
        $('#sre_id th').addClass('sorting');
    });
    $('#sre_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#sre_id th').removeClass('desc');
            $('#sre_id th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#sre_id th').removeClass('desc');
            $('#sre_id th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    // START: 19-09-2026
    function getApprovalHistoryTable(tableName, foreignKeyName, id, created_on, order) {
        if (!order) {
            order = 'DESC';
        }
        if ($('#approvalHistoryModal').length === 0) {
            var modalHtml = `
            <div class="modal fade" id="approvalHistoryModal" tabindex="-1" role="dialog" aria-labelledby="approvalHistoryModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="width: 85%;">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white" style="background-color: #337ab7; color: #fff; border-top-left-radius: 4px; border-top-right-radius: 4px;">
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.9;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 class="modal-title" id="approvalHistoryModalLabel"><i class="fa fa-history"></i> Approval & Action History</h4>
                        </div>
                        <div class="modal-body" id="approvalHistoryModalBody" style="max-height: 75vh; overflow-y: auto;">
                            <div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Loading history...</p></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>`;
            $('body').append(modalHtml);
        }

        $('#approvalHistoryModalBody').html('<div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i><p style="margin-top: 10px;">Loading approval history...</p></div>');
        $('#approvalHistoryModal').modal('show');

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/get_data_allpayreq_srp.php",
            type: "POST",
            data: {
                action: 'get_approval_history',
                tableName: tableName,
                foreignKeyName: foreignKeyName,
                id: id,
                order: order,
                created_on: created_on
            },
            success: function(response) {
                $('#approvalHistoryModalBody').html(response);
            },
            error: function(xhr, status, error) {
                $('#approvalHistoryModalBody').html('<div class="alert alert-danger text-center">Failed to load approval history. Please try again.</div>');
            }
        });
    }
    // END: 19-09-2026
</script>
<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL paymnet request. 
# About Page: This page is used for All payment request listing.
# Creation By: Gayatri Gochhayat
# Creation Date: 
# Modification By: Sreedhar Panigrahi (Php pagination and all New design and filter surching)
# Modification Date: 19-10-2023 
# Linked Page(s): mngpayrequest.php
# Database Tables: 
//======================================================================================
?>