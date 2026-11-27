<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
require_once '../../new_header.php';
?>
<?php $tabtype = $_GET['tab_type']; ?>
<title>Rent Payment Request: Suryam Group</title>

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
    .emgncy{
        background-color: #00e5ff !important;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center"> Rent Payment Request</h4>

            </div>
        </div>
        <div class="row">
            <!-- Body Starts Here -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">

                    <div class="panel-heading clearfix p-0">
                        <?php if (!(isset($_GET['tab_type'])) && $_GET['tab_type'] == "") {
                            $bgc = '#3e28a7';
                            $tc = 'white';
                            $atv = 'active';
                        } else {
                            $bgc = 'white';
                            $tc = '#3e28a7';
                            $atv = "";
                        } ?>
                        <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "apprv") {
                            $abgc = '#28A745';
                            $atc = 'white';
                            $eatv = 'active';
                        } else {
                            $abgc = 'white';
                            $atc = '#28A745';
                            $eatv = "";
                        } ?>
                        <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "reject") {
                            $rbgc = '#DC3545';
                            $ratc = 'white';
                            $ratv = 'active';
                        } else {
                            $rbgc = 'white';
                            $ratc = '#DC3545';
                            $ratv = "";
                        } ?>
                        <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "unassigned") {
                            $a_bg_col = '#17a2b8';
                            $a_col = 'white';
                            $a_active = 'active';
                        } else {
                            $a_bg_col = 'white';
                            $a_col = '#17a2b8';
                            $a_active = "";
                        } ?>
                        <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "p_assigned") {
                            $p_bg_col = '#ffc107';
                            $p_col = 'white';
                            $p_active = 'active';
                        } else {
                            $p_bg_col = 'white';
                            $p_col = '#ffc107';
                            $p_active = "";
                        } ?>
                        <div class="col-lg-7 col-md-6 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <a href="mngpayrequest.php" style="border: 1px solid #007BFF; background-color: #fff ; color: #007BFF;padding: 6px 15px;" class="btn btn-md <?php echo $atv ?>">ALL Request</a>
                            <a href="rent_mngpayrequest.php" style="border: 1px solid #3e28a7; background-color:<?php echo $bgc ?> ; color: <?php echo $tc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $atv ?>">Rent</a>
                            <a href="rent_mngpayrequest.php?tab_type=apprv" style="border: 1px solid #28A745; background-color: <?php echo $abgc ?>; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $eatv ?>">Approved Rent</a>
                            <a href="rent_mngpayrequest.php?tab_type=reject" style="border: 1px solid #DC3545; background-color: <?php echo $rbgc; ?>; color: <?php echo $ratc; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $ratv; ?>">Rejected Rent</a>
                            <a href="rent_mngpayrequest.php?tab_type=unassigned" style="border: 1px solid #17a2b8; background-color: <?php echo $a_bg_col; ?>; color: <?php echo $a_col; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $a_active; ?>">Unassigned Rent</a>
                            <a href="rent_mngpayrequest.php?tab_type=p_assigned" style="border: 1px solid #ffc107; background-color: <?php echo $p_bg_col; ?>; color: <?php echo $p_col; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $p_active; ?>">Partially Assigned Rent</a>
                            
                        </div>
                        <div class="col-lg-3 col-md-2 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <div class="container1">
                                <div class="legend-item" data-class="emgncy">
                                    <div class="box red-box" style="background-color: #00e5ff !important;"></div>
                                    Urgent Payment
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <div class="list_icon text-right " id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id" value=<?php echo $_SESSION['ERP_SESS_ID']; ?>>
                                <a onclick="Rentdownloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Rent Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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

                            <!-- <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="r_number" id="r_number" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Request Number</option>
                                        <?php $fetchdept = mysqli_query($con, "SELECT id,pr_num,is_multiple_prnum  FROM `fin_all_pay_request` WHERE status='1' AND `request_for`='Rent' $condition   ORDER BY `id` DESC");
                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                            if ($fetchdeptrs->is_multiple_prnum == 0) {
                                                $pr_num = $fetchdeptrs->pr_num;
                                            } else {
                                                $prnums = explode('#', $fetchdeptrs->pr_num);
                                                $pr_num =  $prnums[0] . ' - ' . end($prnums);
                                            }
                                        ?>
                                            <option value="<?php echo $fetchdeptrs->id; ?>"><?php echo $pr_num; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div> -->
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="r_number" id="r_number" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Request Number</option>
                                        <?php $fetchreqnum = mysqli_query($con, "SELECT rnt_rqst_num FROM `fin_payment_request_rent_details` WHERE `status`='1' ORDER BY `id` DESC");
                                        while ($fetchdeptrs = mysqli_fetch_object($fetchreqnum)) { ?>
                                            <option value="<?php echo $fetchdeptrs->rnt_rqst_num; ?>"><?php echo $fetchdeptrs->rnt_rqst_num; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="order_number" id="order_number" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Order Number</option>
                                        <?php $fetchorder = mysqli_query($con, "SELECT DISTINCT order_num  FROM `fin_all_pay_request` WHERE status='1' AND `request_for`='Rent' $condition   ORDER BY `id` DESC");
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
                                        <?php $fetchreqamt = mysqli_query($con, "SELECT rate FROM `fin_payment_request_rent_details` WHERE `status`='1' ORDER BY `id` DESC");
                                       while ($fetchdeptrs1 = mysqli_fetch_object($fetchreqamt)) { ?>
                                            <option value="<?php echo $fetchdeptrs1->rate; ?>">&#8377 <?php echo $fetchdeptrs1->rate; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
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
                                    <select name="client_name" id="client_name" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Creditor</option>
                                        <?php $ownerdetaisl = mysqli_query($con, "SELECT DISTINCT pcre.companynm, fr.client FROM fin_payment_request_rent_details fr LEFT JOIN `prj_creditor` pcre ON fr.client = pcre.id");
                                        while ($ownerdetaisls = mysqli_fetch_object($ownerdetaisl)) { ?>
                                            <option value="<?php echo $ownerdetaisls->client; ?>"><?php echo $ownerdetaisls->companynm; ?></option>
                                        <?php } ?>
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
                            
                            
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="status" id="status" class="form-control" <?php if (isset($_GET['tab_type'])) {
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
                                <div class="col-lg-1 col-md-4 col-sm-4 col-xs-4 m-0">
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
                                        <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                                        <th id="rBy" class="text-center status ">Request By</th>
                                        <th id="Creditor" class="text-center platform ">Creditor Name</th>
                                        <th id="Project" class="text-center engineversion ">Project Name</th>
                                        <th id="SubProject" class="text-center engineversion ">Sub Project Name</th>
                                        <th id="Project" class="text-center engineversion ">Business Unit</th>
                                        <th id="Project" class="text-center engineversion ">Order Number</th>
                                        <th id="Status" class="text-center operations ">Last Approval Date</th>
                                        <th id="Status" class="text-center operations ">Last Banking Approval Date</th>
                                        <th id="Status" class="text-center operations ">Status</th>
                                        <th id="dStatus" class="text-center viewp ">Status Details</th>
                                        <th id="dStatus" class="text-center viewp ">Payment Mode</th>
                                        <th id="dStatus" class="text-center viewp ">Reflect in Ledger</th>
                                        
                                        <!--<th id="Status" class="text-center operations ">Banking Approval Status</th>-->
                                        <!-- 23/09/2026 start sailesh -->
                                            <?php 
                                                $histrytable = "fin_payreq_aprvl_msg";
                                                $history_stage = "reqaprvstg";
                                                echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                            ?>
                                        <!-- 23/09/2026 end sailesh -->
                                        <th>Operations</th>
                                    </tr>
                                </thead>
                                <?php
                                $_GET['tab_type'];
                                ?>
                                <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) {
                                    $result1 = "SELECT rnt.p_id, rnt.sp_id, rnt.id AS rnt_id,rnt.rnt_rqst_num,rnt.payment_status as rent_payment_status,rnt.rate,rnt.client,rnt.payreq_id,rnt.rnt_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `fin_payment_request_rent_details` rnt ON rnt.payreq_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for`='Rent'";
                                } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) {
                                    $result1 = "SELECT rnt.p_id, rnt.sp_id, rnt.id AS rnt_id,rnt.rnt_rqst_num,rnt.payment_status as rent_payment_status,rnt.rate,rnt.client,rnt.payreq_id,rnt.rnt_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `fin_payment_request_rent_details` rnt ON rnt.payreq_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '6' AND z.`request_for`='Rent'";
                                } else if(isset($_GET['tab_type']) && ($_GET['tab_type'] == 'unassigned')){
                                    $result1 = "SELECT rnt.p_id, rnt.sp_id, rnt.id AS rnt_id,rnt.rnt_rqst_num,rnt.payment_status AS rent_payment_status,rnt.rate,rnt.client,rnt.payreq_id,rnt.rnt_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `fin_payment_request_rent_details` rnt ON rnt.payreq_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`request_for`='Rent' AND z.`payreq_status` = '1' AND (rnt.rnt_bank_payment_sts = '1' OR rnt.payment_status = '2') AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = rnt.rnt_rqst_num)";
                                }else if(isset($_GET['tab_type']) && ($_GET['tab_type'] == 'p_assigned')){
                                    $result1 = "SELECT rnt.p_id, rnt.sp_id, rnt.id AS rnt_id,rnt.rnt_rqst_num,rnt.payment_status as rent_payment_status,rnt.rate,rnt.client,rnt.payreq_id,rnt.rnt_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `fin_payment_request_rent_details` rnt ON rnt.payreq_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`request_for`='Rent' AND z.`payreq_status` = '1' AND EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = rnt.rnt_rqst_num AND f.pay_approval_stat = '0' AND f.pay_assgn_stat = '1')";
                                }else {
                                    $result1 = "SELECT rnt.p_id, rnt.sp_id, rnt.id AS rnt_id,rnt.rnt_rqst_num,rnt.payment_status as rent_payment_status,rnt.rate,rnt.client,rnt.payreq_id,rnt.rnt_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `fin_payment_request_rent_details` rnt ON rnt.payreq_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`request_for`='Rent'";
                                } ?>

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

<?php require_once('../../new_footer.php'); ?>
<script>
    function storeCurrentPageURL() { //Vendor Payment Request
        sessionStorage.setItem('previousPageURLPmtV', window.location.href);
    }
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
    $("#fdate").on("change", function () {
        let fromDate = $(this).val();
        $("#todate").attr("min", fromDate); // Restrict "To Date" to be >= "From Date"
    });
    // Ensure "To Date" cannot be earlier than "From Date"
    $("#todate").on("change", function () {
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
    function clearForm() {
        let today = new Date();
        let threeMonthsAgo = new Date();
        threeMonthsAgo.setMonth(today.getMonth() - 3);
        let formatDate = (date) => date.toISOString().split("T")[0];
        // Set default values
        $("#fdate").val(formatDate(threeMonthsAgo));
        $("#todate").val(formatDate(today));
        // Ensure "From Date" cannot be later than "To Date"
        $("#fdate").on("change", function () {
            let fromDate = $(this).val();
            $("#todate").attr("min", fromDate); // Restrict "To Date" to be >= "From Date"
        });
        // Ensure "To Date" cannot be earlier than "From Date"
        $("#todate").on("change", function () {
            let toDate = $(this).val();
            $("#fdate").attr("max", toDate); // Restrict "From Date" to be <= "To Date"
        });
        // Set initial min/max constraints
        $("#fdate").attr("max", formatDate(today));
        $("#todate").attr("min", formatDate(threeMonthsAgo));
        $("#emp_name, #org_name, #r_number,#order_number,#r_amount, #status, #client_name, #project_id, #sub_project_id").prop('selectedIndex', 0).trigger('change');
        $("#position").val("");
        load_data('', 0);
        var tabType = <?= json_encode($tabtype) ?>;
        statusfun(tabType);
    }

    function statusfun(button) {
        if (button === 'apprv') {
            document.getElementById("status").selectedIndex = 2;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
        if (button === 'reject') {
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
        <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) { ?>
            var pgNm = "apprv";
        <?php } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) { ?>
            var pgNm = "reject";
        <?php } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'unassigned')) { ?>
            var pgNm = "unassigned";
        <?php } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'p_assigned')) { ?>
            var pgNm = "p_assigned";
        <?php } else { ?>
            var pgNm = "all"
        <?php } ?>
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var emp_name = $('#emp_name').val();
        var org_name = $('#org_name').val();
        var cr_name = '';
        var headname = '';
        var cr_otheName = '';
        var r_number = $('#r_number').val();
        var order_number = $('#order_number').val();
        var r_amount = $('#r_amount').val();
        var status = $('#status').val();
        var client_name = $('#client_name').val();
        var project_id = $('#project_id').val();
        var sub_project_id = $('#sub_project_id').val();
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
        if (client_name != '') {
            query += " AND rnt.`client` ='" + client_name + "' ";
        }
        if (project_id != '') {
            query += " AND rnt.`p_id` ='" + project_id + "' ";
        }
        if (sub_project_id != '') {
            query += " AND rnt.`sp_id` ='" + sub_project_id + "' ";
        }
        if (org_name != '') {
            query  += " AND z.`organisation_id` ='" + org_name + "' ";
        }
        // if (r_number != '') {
        //     query += " AND z.id  ='" + r_number + "'";
        // }
        if (r_number != '') {
            query += " AND rnt.rnt_rqst_num  ='" + r_number + "'";
        }
        if (order_number != '') {
            query += " AND z.order_num  ='" + order_number + "'";
        }
        if (status != '') {
            query += " AND z.`payreq_status` ='" + status + "'";
        }
        // if (r_amount != '') {
        //     query += " AND z.`payreq_amt` LIKE '%" + r_amount + "%' ";
        // }
        if (r_amount != '') {
            query += " AND rnt.`rate` LIKE '%" + r_amount + "%' ";
        }
        if (cr_name !== '') {
            query += " AND z.party_name ='" + cr_name + "'  ";
            var crid = cr_name;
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
            url: "rent_get_data_allpayreq_srp.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                //payreqfor: forcreditor,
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
    function Rentdownloadexcel(){
        var pgNm = "RentExcel";
        /** ---------- FILTERS ---------- **/
        var query = "<?php echo $result1; ?>";
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var emp_name = $('#emp_name').val();
        var org_name = $('#org_name').val();
        var cr_name = '';
        var headname = '';
        var cr_otheName = '';
        var r_number = $('#r_number').val();
        var order_number = $('#order_number').val();
        var r_amount = $('#r_amount').val();
        var status = $('#status').val();
        var client_name = $('#client_name').val();
        var project_id = $('#project_id').val();
        var sub_project_id = $('#sub_project_id').val();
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
        if (client_name != '') {
            query += " AND rnt.`client` ='" + client_name + "' ";
        }
        if (project_id != '') {
            query += " AND rnt.`p_id` ='" + project_id + "' ";
        }
        if (sub_project_id != '') {
            query += " AND rnt.`sp_id` ='" + sub_project_id + "' ";
        }
        if (org_name != '') {
            query  += " AND z.`organisation_id` ='" + org_name + "' ";
        }
        // if (r_number != '') {
        //     query += " AND z.id  ='" + r_number + "'";
        // }
        if (r_number != '') {
            query += " AND rnt.rnt_rqst_num  ='" + r_number + "'";
        }
        if (order_number != '') {
            query += " AND z.order_num  ='" + order_number + "'";
        }
        if (status != '') {
            query += " AND z.`payreq_status` ='" + status + "'";
        }
        // if (r_amount != '') {
        //     query += " AND z.`payreq_amt` LIKE '%" + r_amount + "%' ";
        // }
        if (r_amount != '') {
            query += " AND rnt.`rate` LIKE '%" + r_amount + "%' ";
        }
        if (cr_name !== '') {
            query += " AND z.party_name ='" + cr_name + "'  ";
            var crid = cr_name;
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
        query += sortby;
        $.ajax({
            url: "rent_mngpayrequest_downlaod_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'rentpayrequest.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
    // function Rentdownloadexcel() {
    //     <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) { ?>
    //         var tabid = "1";
    //     <?php } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) { ?>
    //         var tabid = "2";
    //     <?php } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'unassigned')) { ?>
    //         var tabid = "3";
    //     <?php }else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'p_assigned')) { ?>
    //         var tabid = "4";
    //     <?php }else { ?>
    //         var tabid = "10"
    //     <?php } ?>
    //     var session_id = $('#session_id').val();
    //     var fdt = $('#fdate').val();
    //     var tdt = $('#todate').val();
    //     var org_name = $('#org_name').val();
    //     var r_number = $('#r_number').val();
    //     var order_number = $('#order_number').val();
    //     var r_amount = $('#r_amount').val();
    //     var emp_name = $('#emp_name').val();
    //     var status = $('#status').val();
    //     var client_name = $('#client_name').val();
    //     var project_id = $('#project_id').val();
    //     var sub_project_id = $('#sub_project_id').val();

    //     window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/rent_mngpayrequest_downlaod_excel.php?id=" + tabid +
    //         "&sesid=" + session_id + "&from_date=" + fdt +
    //         "&to_date=" + tdt + "&emp_name=" + emp_name + "&org_name=" + org_name + "&r_number=" + r_number +"&order_number=" + order_number +
    //         "&r_amount=" + r_amount + "&status=" + status + "&client=" + client_name + "&p_id=" + project_id + "&sp_id=" + sub_project_id);
    // }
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