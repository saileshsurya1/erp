<?php
    require_once('../../../auth.php'); 
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
    include_once('../../../workflownotif.php');
    require_once '../../../new_header.php';
    include('mng_loc_count_fuction.php'); 
?>
<title>Expense: Payment Request By Me: Suryam Group</title>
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
  /*  */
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
    .table_column_filter{
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }
    .table_column_filter.open{
        display:block;
    }

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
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
        position:relative;
        display:inline-block;
    }
    .dropdown-filter-icon:hover {
        cursor:pointer;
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
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        padding-bottom:5px;
        padding-top:5px;
        padding-right:5px;
        padding-left:5px;
        top: 26px;
    }
    .dropdown-filter-content div {
        margin-top:5px;
        margin-left:5px;
        margin-right:5px;
        margin-bottom:5px;
    }
    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom:10px;
        margin-top:10px;
    }
    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top:5px;
        padding-bottom:5px;
    }
    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color:#e1e5e7;
        cursor:pointer;
    }
    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right:5px;
        margin-left:5px;
        margin-top:5px;
        margin-bottom:5px;
        color:#000000;
    }
    .pagination > li {
        float:left;
        list-style-type: none;
        cursor: pointer;
    }
    @media (min-width: 320px) and (max-width: 767px){
        #listing_tableID thead{
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #pro_id thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #pro_id thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
    .emgncy{
        background-color: #00e7ff  !important;
        /* color: #fff !important; */
    }
</style>
<?php

    $sessionid = $_SESSION['ERP_SESS_ID'];    
    // $maintable = "exp_payment_request";
    // $histrytable = "exp_pyrq_aprvl_rcrd";
    // $status = "is_approve_show";
    // $stage = "stg_count_progrs";
    // $subprojectid = "sub_project_id";
    // $created_by = "created_by";
    // $typefield = "pay_type";
    // $typevalue="Payment";

    // $url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
    // $menuid = getMenuById($con, $url);
    // //$pending_count = gettotal_pendingcount_paymentreqst($con, $maintable, $status, $stage, $menuid, $subprojectid, $created_by, $histrytable, '', '', " != 'Surya Infrastructure Pvt Ltd'");
    // $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $subprojectid, $created_by, $histrytable, $typefield, $typevalue);
    // if ($pending_count[0] > 0) {
    //     $pcount = $pending_count[0];
    // } else {
    //     $pcount = 0;
    // }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                            <ul class="nav nav-tabs">
                                <?php
                                    if (!(isset($_GET['payment_type'])) && $_GET['payment_type'] == ""){
                                        $atv = 'active';
                                    }else $atv = "";
                                    if ((isset($_GET['payment_type'])) && $_GET['payment_type'] == "approve"){
                                        $aatv = 'active';
                                    }else $aatv = "";
                                    if ((isset($_GET['payment_type'])) && $_GET['payment_type'] == "pending") {
                                        $patv = 'active';
                                    } else $patv = "";
                                    if ((isset($_GET['payment_type'])) && $_GET['payment_type'] == "reject") {
                                        $ratv = 'active';
                                    } else $ratv = "";
                                    if ((isset($_GET['payment_type'])) && $_GET['payment_type'] == "hold") {
                                        $hatv = 'active';
                                    } else $hatv = "";
                                    if ((isset($_GET['payment_type'])) && $_GET['payment_type'] == "recheck") {
                                        $reatv = 'active';
                                    } else $reatv = "";  
                                    
                                ?>
                                <li class="<?php echo  $atv; ?>"><a href="payreqbyme.php" onclick="tabfunction('10')">All <span class="badge"><?php echo $count = paymentdataAllcount($con, $sessionid); ?></span></a> </li>
                                <li class="<?php echo $aatv; ?>"><a href="payreqbyme.php?payment_type=approve" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  paymentdatacount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="payreqbyme.php?payment_type=pending" onclick="tabfunction('0')">Pending <span class="badge"><?php echo $count =  paymentpendingdatacount($con, $sessionid, '0','2'); ?></span></a></li>
                                <li class="<?php echo  $ratv; ?>"><a href="payreqbyme.php?payment_type=reject" onclick="tabfunction('6')">Reject <span class="badge"><?php echo $count =  paymentdatacount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="payreqbyme.php?payment_type=hold" onclick="tabfunction('4')">Hold <span class="badge"><?php echo $count =  paymentdataholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="payreqbyme.php?payment_type=recheck" onclick="tabfunction('3')">Recheck <span class="badge"><?php echo $count =  paymentdatacount($con, $sessionid, '3'); ?></span></a></li>
                                
                            </ul>
                        </div>
                        <input type="hidden" name="payment_type" id="payment_type" value="<?php echo $_GET['payment_type'] ?>">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder  text-center">Payment Request By Me</h4>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <div class="container1">
                                <div class="legend-item" data-class="emgncy">
                                    <div class="box red-box" style="background-color: #00e7ff !important;"></div>
                                    Urgent Payment
                                </div>
                            </div>
                        </div>
                        <div class=" col-lg-3 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_payreqbyme(<?php echo $sessionid;?>);" target="_blank" ><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="addpaymentrequest.php" class="btn btn-primary btn-xs fw-bolder">Add Payment Request</a>
                                <!-- <a href="addinfrapaymentrequest.php" class="btn btn-primary btn-xs fw-bolder">Add Ifra Payment Request</a> -->
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div id="listing_reqtab">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <div class="form-row">
                                                <input type="hidden" id="currentstatus" value="">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Created From:</label>
                                                        <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Created To:</label>
                                                        <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)"/>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="rqst_fr">Request For:</label>
                                                        <select name="rqst_fr" id="rqst_fr" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Name---</option>
                                                            <?php
                                                                $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_for`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,   a.`fullname`,    b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1'  GROUP BY x.`req_for` DESC");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->req_for . '">' . $fetch->fullname . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="fullname">Request By:</label>
                                                        <select class="form-control select2" name="rqst_by" id="rqst_by" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Name---</option>
                                                            <?php
                                                                // $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_for`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,   a.`fullname`,    b.`pname` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_by`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1'  GROUP BY x.`req_by` DESC");
                                                                // while ($fetch = mysqli_fetch_object($result)) {
                                                                //     echo '<option value="' . $fetch->req_by . '">' . $fetch->fullname . '</option>';
                                                                // }
                                                            ?>
                                                            <option value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"><?php echo $_SESSION['ERP_SESS_FULLNAME'];?></option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="purpose">Purpose:</label>
                                                        <select class="form-control select2" name="purpose" id="purpose" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Purpose---</option>
                                                            <?php
                                                                $result =  mysqli_query($con, "SELECT `purpose`,`pay_type` FROM `exp_payment_request` WHERE `status`='1' AND `pay_type`='Payment' GROUP BY `purpose`");
                                                                while ($fetch = mysqli_fetch_object($result)) 
                                                                {
                                                                    echo '<option value="'.$fetch->purpose.'">'. $fetch->purpose.'</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="req_no">Request No:</label>
                                                        <select class="form-control select2" name="req_no" id="req_no" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Request No---</option>
                                                            <?php
                                                                $result =  mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,   a.`fullname`,    b.`pname`,`pay_type` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`   AND x.`status`='1' AND `pay_type`='Payment'  order by x.`id` desc");
                                                                while ($fetch = mysqli_fetch_object($result)) 
                                                                {
                                                                    echo '<option value="'.$fetch->req_no.'">'. $fetch->req_no.'</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="orgname">Organisation:</label>
                                                        <select class="form-control select2" name="orgname" id="orgname" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Organisation---</option>
                                                            <?php
                                                                $result =  mysqli_query($con,"SELECT x.`id`,x.`prj_org_id`,b.`organisation` FROM `exp_payment_request` x,`prj_organisation` b WHERE x.`prj_org_id`=b.`id` AND x.`status`IN (0, 1, 2, 3, 4, 6) AND b.`organisation` != 'Surya Infrastructure Pvt Ltd' GROUP BY b.`organisation` DESC");
                                                                while ($fetch = mysqli_fetch_object($result)) 
                                                                {
                                                                    echo '<option value="'.$fetch->organisation.'">'. $fetch->organisation.'</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="tamnt">Total amount:</label>
                                                        <input type="text" class="form-control" id="searchTamnt" name="searchTamnt" placeholder="Search  Amount" onChange="load_data('', 0)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="status">Status:</label>
                                                        <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Status---</option>
                                                            <?php
                                                                $fetchsts = mysqli_query($con, "SELECT DISTINCT `is_approve_show` FROM exp_payment_request WHERE is_approve_show != 5  GROUP BY is_approve_show");
                                                                while ($fetchdapsts = mysqli_fetch_object($fetchsts))
                                                                {
                                                            ?>
                                                                <?php
                                                                    if($fetchdapsts->is_approve_show == 0){
                                                                        $status =  "Request Raised";
                                                                    }elseif ($fetchdapsts->is_approve_show == 2){
                                                                        $status = "Pending";
                                                                    }elseif ($fetchdapsts->is_approve_show == 1) {
                                                                        $status = "Approved";
                                                                    }elseif ($fetchdapsts->is_approve_show == 6) {
                                                                        $status = "Reject";
                                                                    }elseif($fetchdapsts->is_approve_show == 3){
                                                                        $status = "Recheck";
                                                                    }elseif($fetchdapsts->is_approve_show == 4){
                                                                        $status = "Hold";
                                                                    }
                                                                ?>
                                                                <option value="<?php echo $fetchdapsts->is_approve_show; ?>"><?php echo $status; ?></option>
                                                            <?php
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="orgname">Payment Type:</label>
                                                        <select class="form-control select2" name="payment_types" id="payment_types" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Payment Type---</option>
                                                            <option value="1">Urgent Payment</option>
                                                            <option value="0">Normal Payment</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                            <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                            <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                            <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                            <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                            <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                    <label for="pname">Search:</label>
                                                    <div class="form-group input-group">
                                                        <input type="text" name="altbsurch" id="altbsurch" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                                    <div class="text-center">
                                                        <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-10 col-md-9 col-sm-4 col-xs-12 mt-2"></div>
                                                <div class="col-lg-2 col-md-9 col-sm-4 col-xs-12 mt-1 mb-1">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.href='payreqbyme.php'"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                        <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                        </span>
                                                        <div class="table_column_filter">
                                                        <div class="toggles">
                                                            <label>
                                                                <input type="checkbox" value="all" >
                                                                <span>All</span>
                                                            </label>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th class="text-center" >Sl No.</th>
                                                    <th class="text-center" id="reqst_no">Request No.</th>
                                                    <th class="text-center" id="fullname">Request By.</th>
                                                    <th class="text-center" id="reqst_for">Request for.</th>
                                                    <th class="text-center" id="tmtamt">Total amount</th>
                                                    <th class="text-center" id="purposed">Purpose</th>
                                                    <th class="text-center" id="orgname">Organisation</th>
                                                    <th class="text-center" id="reqst_dt">Request Date</th>
                                                    <th class="text-center" id="apstatus">Approval Status</th>
                                                    <th class="text-center" id="apsstatus">Approval Status Details</th>
                                                    <th class="text-center" id="payment_types">Payment Type</th>
                                                    <th class="text-center">Operation</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                if(isset($_GET['payment_type']) && $_GET['payment_type'] == 'approve'){
                                                    $result1 = "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.req_for_emp_code,x.`created_on`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.created_by,x.dr_cr_balnc,x.credit_limit,x.bill_milestone,x.emergency_pay, a.`fullname`, b.`pname`,o.`organisation`,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE  o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND x.`is_approve_show` = '1' AND x.`req_by`= '" . $sessionid . "'";
                                                }else if($_GET['payment_type'] == 'pending'){
                                                    $result1 = "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.req_for_emp_code,x.`created_on`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.created_by,x.`purpose`,x.approved_by,x.dr_cr_balnc,x.credit_limit,x.bill_milestone,x.emergency_pay, a.`fullname`, b.`pname`,o.`organisation`,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE  o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND (x.is_approve_show = '2' OR x.is_approve_show = '0') AND x.`req_by`= '" . $sessionid . "'";
                                                }else if($_GET['payment_type'] == 'reject'){
                                                    $result1 = "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.req_for_emp_code,x.`created_on`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.created_by,x.approved_by,x.emergency_pay, a.`fullname`,x.dr_cr_balnc,x.credit_limit,x.bill_milestone, b.`pname`,o.`organisation`,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE  o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND x.`is_approve_show` = '6' AND x.`req_by`= '" . $sessionid . "' ";
                                                }else if($_GET['payment_type'] == 'hold'){
                                                    $result1 = "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.req_for_emp_code,x.`created_on`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.created_by,x.approved_by,x.emergency_pay, a.`fullname`,x.dr_cr_balnc,x.credit_limit,x.bill_milestone, b.`pname`,o.`organisation`,sp.spname,d.id AS detailsid,e.fullname AS fullname,emp.fullname AS fullname FROM exp_payment_request AS x LEFT JOIN exp_pyrq_aprvl_rcrd AS d ON x.id = d.exp_pyrq_id LEFT JOIN mstr_emp AS e ON e.id = x.created_by LEFT JOIN mstr_emp AS emp ON emp.id = d.aprvr_id  INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id`  INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id`  WHERE  o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND x.is_approve_show = '4' AND d.aprvr_id  ='" . $sessionid . "'";
                                                }else if($_GET['payment_type'] == 'recheck'){
                                                    $result1 = "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.req_for_emp_code,x.`created_on`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.created_by,x.approved_by,x.dr_cr_balnc,x.credit_limit,x.bill_milestone,x.emergency_pay, a.`fullname`, b.`pname`,o.`organisation`,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE  o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND x.`is_approve_show` = '3' AND x.`req_by`= '" . $sessionid . "'";
                                                }else{
                                                    $result1 = "SELECT x.id,x.`req_for`, x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`purpose`, x.`is_approve_show`,x.`nxt_aprvl_stage`,x.`amt_range_id`,x.`status`,x.`total_amount`,x.req_for_emp_code,x.`created_on`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.created_by,x.approved_by,x.dr_cr_balnc,x.credit_limit,x.bill_milestone,x.emergency_pay, a.`fullname`, b.`pname`,o.`organisation`,sp.spname FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE o.`organisation` != 'Surya Infrastructure Pvt Ltd' AND  x.`req_by`= '" . $sessionid . "'";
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
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
       var module = "Expense";
       var sub_module = "Payment Request";
       var sub_sub_module = "Request By Me";
       var sub_sub_module2 = "";
       var sts_dtls = "Download Excel/PDF";
       var module_dtls = "expense/panel/payment_reqst_by_me/payreqbyme.php";
       var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
       var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    function FilterkeyWord_all_table(){
        // Count td if you want to search on all table instead of specific column
        var count = $('table').children('tbody').children('tr:first-child').children('td').length;
        // Declare variables
        var input, filter, table, tr, td, i;
        input = document.getElementById("altbsurch");
        var input_value = document.getElementById("altbsurch").value;
        filter = input.value.toLowerCase();
        if (input_value != ''){
            var table = document.getElementById("pro_id");
            var tr = table.getElementsByTagName("tr");
            // Loop through all table rows, and hide those who don't match the search query
            for (i = 1; i < tr.length; i++){
                var flag = 0;
                for (j = 0; j < count; j++){
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td){
                        var td_text = td.innerHTML;
                        if (td.innerHTML.toLowerCase().indexOf(filter) > -1){
                            flag = 1;
                        }else{
                            //DO NOTHING
                        }
                    }
                }
                if (flag == 1){
                    tr[i].style.display = "";
                }else{
                    tr[i].style.display = "none";
                }
            }
        }else {
            //RESET TABLE
            $('#maxRows').trigger('change');
        }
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
            }else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function(){
        $(".table_column_filter").toggleClass("open");
    });
    var menuItems = document.querySelectorAll('.nav.nav-tabs li');
    menuItems.forEach(function (menuItem){
        menuItem.addEventListener('click', function () {
            // Remove the 'active' class from all menu items
            menuItems.forEach(function (item) {
                item.classList.remove('active');
            });
            // Add the 'active' class to the clicked menu item
            this.classList.add('active');
        });
    });
    document.getElementById('searchTamnt').addEventListener('input', function() {
        // Get the search value
        var searchValue = this.value.toLowerCase();
        // Get all options in the select dropdown
        var options = document.getElementById('tamnt').options;
        // Iterate through each option and hide/show based on the search value
        for (var i = 0; i < options.length; i++) {
            var optionText = options[i].text.toLowerCase();
            var optionValue = options[i].value.toLowerCase();
            var option = options[i];
            if (optionText.includes(searchValue) || optionValue.includes(searchValue)) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        }
    });
    
</script>
<script>
    function load_data(current, start) {
        localStorage.setItem("current", current);
        localStorage.setItem("start", start);
        
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var pgNm = "reqByme";
        var payment_type = $('#payment_type').val();
        //alert(payment_type);
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum'];?>";
        }
        var query = "<?php echo $result1;?>";
        // Search panel section..............
        var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var rqst_fr = $('#rqst_fr').val();
        var rqst_by = $('#rqst_by').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val(); 
        var purpose = $('#purpose').val();
        var total_amount =  $('#searchTamnt').val();     
        var req_no = $('#req_no').val(); //done  
        var orgname =$('#orgname').val();   
        var status = $('#status').val(); 
        var payment_types = $('#payment_types').val();
        var pcount = "<?php echo $pcount;?>";
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (rqst_fr != '') {
            query += " AND x.`req_for` = '" + rqst_fr + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname`= '" + fullname + "'";
        }
        if (rqst_by != '') {
            query += " AND x.`req_by` = '" + rqst_by + "'";
        }
        if (req_no != '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (orgname != '') {
            query += " AND o.`organisation` = '" + orgname + "'";
        }
        if (status != '') {
            query += " AND x.`is_approve_show` = '" + status + "'";
        }
        if(payment_types != ''){
            query +=" AND x.`emergency_pay` = '"+ payment_types +"'";
        }
        if (altbsurch != '') {
            let conditionParts = [];
            // Check for emergency_pay
            if (altbsurch.toLowerCase() === 'urgent') {
                conditionParts.push("x.`emergency_pay` = '1'");
            } else if (altbsurch.toLowerCase() === 'normal') {
                conditionParts.push("x.`emergency_pay` = '0'");
            } else {
                conditionParts.push(
                    "x.`created_on` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_for` LIKE '%" + altbsurch + "%' " +
                    "OR x.`total_amount` LIKE '%" + altbsurch + "%' " +
                    "OR o.`organisation` LIKE '%" + altbsurch + "%' " +
                    "OR x.`is_approve_show` LIKE '%" + altbsurch + "%' " +
                    "OR x.`purpose` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_no` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_by` LIKE '%" + altbsurch + "%'"
                );
            }
            query += " AND (" + conditionParts.join(" OR ") + ")";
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
            if (payment_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (payment_type == "pending") {
                sortby = "ORDER BY x.`id` DESC";
            } else {
                sortby = "ORDER BY x.`id` DESC";
            }
        }
        if (field == 'reqst_for') {
            query += " ORDER BY x.`req_for`";
        }
        if (field == 'reqst_no') {
            query += " ORDER BY x.`req_no`";
        }
        if (field == 'purposed') {
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'reqst_dt') {
            query += " ORDER BY x.req_time";
        }
        if (field == 'tmtamt') {
            query += " ORDER BY x.total_amount";
        }
        if (field == 'fullname') {
            query += " ORDER BY a.`fullname`";
        }
        if (field == 'orgname') {
            query += " ORDER BY o.`organisation`";
        }
        if (field == 'apstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'payment_types') {
            query += " ORDER BY x.emergency_pay";
        }
        query += sortby;
        //alert(query);
        //console.log(query);
        let reloadCount = localStorage.getItem("reloadCount") || 0;
        $.ajax({
            url: "get_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                payment_type: payment_type,
                pcount: pcount
            },
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                    );
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                //console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);

                // Convert count to number
                reloadCount = parseInt(reloadCount);

                
                if (reloadCount < 1) {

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

    //  live search of total amount 
    $('#searchTamnt').on('input', function() {
        var searchValue = $(this).val().toLowerCase();
        $('#pro_id tbody tr').each(function() {
            var totalAmount = $(this).find('td:eq(4)').text().toLowerCase();
            if (totalAmount.includes(searchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
</script>

<script>
    function downloadexcel(empid) {
        var query = "<?php echo $result1;?>";
        // Search panel section..............
        var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var rqst_fr = $('#rqst_fr').val();
        var rqst_by = $('#rqst_by').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val(); 
        var purpose = $('#purpose').val();
        var total_amount =  $('#searchTamnt').val();     
        var req_no = $('#req_no').val(); //done  
        var orgname =$('#orgname').val();   
        var status = $('#status').val(); 
        var payment_types = $('#payment_types').val();
        var pcount = "<?php echo $pcount;?>";
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (rqst_fr != '') {
            query += " AND x.`req_for` = '" + rqst_fr + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname`= '" + fullname + "'";
        }
        if (rqst_by != '') {
            query += " AND x.`req_by` = '" + rqst_by + "'";
        }
        if (req_no != '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (orgname != '') {
            query += " AND o.`organisation` = '" + orgname + "'";
        }
        if (status != '') {
            query += " AND x.`is_approve_show` = '" + status + "'";
        }
        if(payment_types != ''){
            query +=" AND x.`emergency_pay` = '"+ payment_types +"'";
        }
        if(altbsurch != ''){
            let conditionParts = [];
            // Check for emergency_pay
            if (altbsurch.toLowerCase() === 'urgent') {
                conditionParts.push("x.`emergency_pay` = '1'");
            } else if (altbsurch.toLowerCase() === 'normal') {
                conditionParts.push("x.`emergency_pay` = '0'");
            } else {
                conditionParts.push(
                    "x.`created_on` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_for` LIKE '%" + altbsurch + "%' " +
                    "OR x.`total_amount` LIKE '%" + altbsurch + "%' " +
                    "OR o.`organisation` LIKE '%" + altbsurch + "%' " +
                    "OR x.`is_approve_show` LIKE '%" + altbsurch + "%' " +
                    "OR x.`purpose` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_no` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_by` LIKE '%" + altbsurch + "%'"
                );
            }
            query += " AND (" + conditionParts.join(" OR ") + ")";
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
            if (payment_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (payment_type == "pending") {
                sortby = "ORDER BY x.`id` DESC";
            } else {
                sortby = "ORDER BY x.`id` DESC";
            }
        }
        if (field == 'reqst_for') {
            query += " ORDER BY x.`req_for`";
        }
        if (field == 'reqst_no') {
            query += " ORDER BY x.`req_no`";
        }
        if (field == 'purposed') {
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'reqst_dt') {
            query += " ORDER BY x.req_time";
        }
        if (field == 'tmtamt') {
            query += " ORDER BY x.total_amount";
        }
        if (field == 'fullname') {
            query += " ORDER BY a.`fullname`";
        }
        if (field == 'orgname') {
            query += " ORDER BY o.`organisation`";
        }
        if (field == 'apstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'payment_types') {
            query += " ORDER BY x.emergency_pay";
        }
        query += sortby;
        //alert(query);


        $.ajax({
            url: "payreqbymeexcel.php",
            method: "POST",
            data: {
                query: query
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'payment_request_by_me.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                allActivity('Excel Data');
            }
        })

    }

    function downloadexcel_all() {
        var query = "<?php echo $result1;?>";
        // Search panel section..............
        var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var rqst_fr = $('#rqst_fr').val();
        var rqst_by = $('#rqst_by').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val(); 
        var purpose = $('#purpose').val();
        var total_amount =  $('#searchTamnt').val();     
        var req_no = $('#req_no').val(); //done  
        var orgname =$('#orgname').val();   
        var status = $('#status').val(); 
        var payment_types = $('#payment_types').val();
        var pcount = "<?php echo $pcount;?>";
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (rqst_fr != '') {
            query += " AND x.`req_for` = '" + rqst_fr + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname`= '" + fullname + "'";
        }
        if (rqst_by != '') {
            query += " AND x.`req_by` = '" + rqst_by + "'";
        }
        if (req_no != '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (orgname != '') {
            query += " AND o.`organisation` = '" + orgname + "'";
        }
        if (status != '') {
            query += " AND x.`is_approve_show` = '" + status + "'";
        }
        if(payment_types != ''){
            query +=" AND x.`emergency_pay` = '"+ payment_types +"'";
        }
        if(altbsurch != ''){
            let conditionParts = [];
            // Check for emergency_pay
            if (altbsurch.toLowerCase() === 'urgent') {
                conditionParts.push("x.`emergency_pay` = '1'");
            } else if (altbsurch.toLowerCase() === 'normal') {
                conditionParts.push("x.`emergency_pay` = '0'");
            } else {
                conditionParts.push(
                    "x.`created_on` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_for` LIKE '%" + altbsurch + "%' " +
                    "OR x.`total_amount` LIKE '%" + altbsurch + "%' " +
                    "OR o.`organisation` LIKE '%" + altbsurch + "%' " +
                    "OR x.`is_approve_show` LIKE '%" + altbsurch + "%' " +
                    "OR x.`purpose` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_no` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_by` LIKE '%" + altbsurch + "%'"
                );
            }
            query += " AND (" + conditionParts.join(" OR ") + ")";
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
            if (payment_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (payment_type == "pending") {
                sortby = "ORDER BY x.`id` DESC";
            } else {
                sortby = "ORDER BY x.`id` DESC";
            }
        }
        if (field == 'reqst_for') {
            query += " ORDER BY x.`req_for`";
        }
        if (field == 'reqst_no') {
            query += " ORDER BY x.`req_no`";
        }
        if (field == 'purposed') {
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'reqst_dt') {
            query += " ORDER BY x.req_time";
        }
        if (field == 'tmtamt') {
            query += " ORDER BY x.total_amount";
        }
        if (field == 'fullname') {
            query += " ORDER BY a.`fullname`";
        }
        if (field == 'orgname') {
            query += " ORDER BY o.`organisation`";
        }
        if (field == 'apstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'payment_types') {
            query += " ORDER BY x.emergency_pay";
        }
        query += sortby;
        //alert(query);


        $.ajax({
            url: "payreqbymeexcelall.php",
            method: "POST",
            data: {
                query: query
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'payment_request_allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                allActivity('Excel Data');
            }
        })

    }

</script>


<!-- Download PDF -->
<script>
    function downloadpdf_payreqbyme() {
        var query = "<?php echo $result1;?>";
        // Search panel section..............
        var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var rqst_fr = $('#rqst_fr').val();
        var rqst_by = $('#rqst_by').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val(); 
        var purpose = $('#purpose').val();
        var total_amount =  $('#searchTamnt').val();     
        var req_no = $('#req_no').val(); //done  
        var orgname =$('#orgname').val();   
        var status = $('#status').val(); 
        var payment_types = $('#payment_types').val();
        var pcount = "<?php echo $pcount;?>";
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (rqst_fr != '') {
            query += " AND x.`req_for` = '" + rqst_fr + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname`= '" + fullname + "'";
        }
        if (rqst_by != '') {
            query += " AND x.`req_by` = '" + rqst_by + "'";
        }
        if (req_no != '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (orgname != '') {
            query += " AND o.`organisation` = '" + orgname + "'";
        }
        if (status != '') {
            query += " AND x.`is_approve_show` = '" + status + "'";
        }
        if(payment_types != ''){
            query +=" AND x.`emergency_pay` = '"+ payment_types +"'";
        }
        if(altbsurch != ''){
            let conditionParts = [];
            // Check for emergency_pay
            if (altbsurch.toLowerCase() === 'urgent') {
                conditionParts.push("x.`emergency_pay` = '1'");
            } else if (altbsurch.toLowerCase() === 'normal') {
                conditionParts.push("x.`emergency_pay` = '0'");
            } else {
                conditionParts.push(
                    "x.`created_on` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_for` LIKE '%" + altbsurch + "%' " +
                    "OR x.`total_amount` LIKE '%" + altbsurch + "%' " +
                    "OR o.`organisation` LIKE '%" + altbsurch + "%' " +
                    "OR x.`is_approve_show` LIKE '%" + altbsurch + "%' " +
                    "OR x.`purpose` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_no` LIKE '%" + altbsurch + "%' " +
                    "OR x.`req_by` LIKE '%" + altbsurch + "%'"
                );
            }
            query += " AND (" + conditionParts.join(" OR ") + ")";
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
            if (payment_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (payment_type == "pending") {
                sortby = "ORDER BY x.`id` DESC";
            } else {
                sortby = "ORDER BY x.`id` DESC";
            }
        }
        if (field == 'reqst_for') {
            query += " ORDER BY x.`req_for`";
        }
        if (field == 'reqst_no') {
            query += " ORDER BY x.`req_no`";
        }
        if (field == 'purposed') {
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'reqst_dt') {
            query += " ORDER BY x.req_time";
        }
        if (field == 'tmtamt') {
            query += " ORDER BY x.total_amount";
        }
        if (field == 'fullname') {
            query += " ORDER BY a.`fullname`";
        }
        if (field == 'orgname') {
            query += " ORDER BY o.`organisation`";
        }
        if (field == 'apstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'payment_types') {
            query += " ORDER BY x.emergency_pay";
        }
        query += sortby;
        //alert(query);

        window.location.href = 'payreqbyme_download_pdf.php?query=' + encodeURIComponent(query);
        allActivity('PDF Data');
    }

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