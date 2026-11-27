<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php');
    include_once('../../../approvalmatrixfunction.php');
    
?> 
    <title> Pending For Release Payment : Suryam Group</title>
<?php
    $menulink_url = 'finance/bank_payment/mng_releasePaymnt/expired_payment.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    
    
    $requestfor = isset($_GET['requestfor']) ? $_GET['requestfor'] : 'Supplier';

    /* $requestTypes = ['Supplier', 'Vendor', 'Transporter','Rent','Operator','Others','Expense','HR'];
    $pendingCounts = [];
    foreach ($requestTypes as $type) {
        $query = "SELECT COUNT(*) AS count FROM fin_online_payment_details  WHERE `request_for` = '$type' AND `status_code` = 'j' AND expire_status = '0' AND DATEDIFF(CURDATE(), STR_TO_DATE(transaction_date, '%Y-%m-%d')) <= 7 AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = request_number AND fpe.`pay_approval_stat`='2')";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);
        $pendingCounts[$type] = $row['count'];
    }

    // Assign pending counts
    $supplierpending = $pendingCounts['Supplier'];
    $vendorpending = $pendingCounts['Vendor'];
    $transpending = $pendingCounts['Transporter'];
    $rentpending = $pendingCounts['Rent'];
    $operatorpending = $pendingCounts['Operator'];
    $otherspending = $pendingCounts['Others'];
    $expensepending = $pendingCounts['Expense'];
    $hrpending = $pendingCounts['HR']; */


    //-----------------------------------------------------------------------------------------
    
    $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
    $res = mysqli_query($con, $sql);
    $stage_details = mysqli_fetch_object($res);
    $stage_no = $stage_details->stage_no;
    $prllel_id = $stage_details->is_parallel;
    $min_amnt = $stage_details->min_amt;
    $max_amnt = $stage_details->max_amt;
    $totalapprovalstage =  getTotalapprovalstage($con, $menuid,$min_amnt,$max_amnt);

    if ($stage_no == 0) {
    
    if($prllel_id == '1'){
        $stagevalue = $totalapprovalstage - 1;
        $conditionData .=" AND x.`aproval_status` IN ('0','2') AND (x.apvl_stage_no = '" . $stagevalue . "' OR x.apvl_stage_no < '" . $stagevalue . "')";
    }else{
        $conditionData .=" AND x.`aproval_status` IN ('0','2') ";
    }

    
    } else {  
        if($prllel_id == '1'){
            $stagevalue = $stage_no - 1;
            $stageval = $totalapprovalstage - 1;
            // $conditionData .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
            $conditionData .=" AND x.`aproval_status` IN ('0','2') ";
        }else{
            
            $conditionData .=" AND x.`aproval_status` IN ('0','2') ";
        }       
    }
    $wherecon1 .=" $conditionData AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = request_number AND fpe.`pay_approval_stat`='2')";

    $requestTypes  = ['Supplier', 'Vendor', 'Transporter', 'Rent', 'Operator', 'Others', 'Expense', 'HR'];
    $pendingCounts = [];
    
    foreach ($requestTypes as $type) {
        $pend_cunt = 0;

        //$pendQuery = "SELECT x.`id`, x.`request_amount`, x.`apvl_stage_no`, x.`aproval_status`, x.`request_by` FROM fin_online_payment_details x  WHERE x.`request_for` = '$type' AND x.`expire_status` = '0' AND DATEDIFF(CURDATE(), STR_TO_DATE(x.`transaction_date`, '%Y-%m-%d')) <= 7 AND ( (x.debit_account IN ('61500200000013', '61500500000028') AND (x.pending_status = 'Rejected by Bank' OR x.status_description = 'Rejected by Bank')) OR (x.debit_account = '920030057733759' AND x.status_code = 'REJECTED') OR (x.`status_code` = 'J') ) $wherecon1";
        $pendQuery = "SELECT x.`id`, x.`request_amount`, x.`apvl_stage_no`, x.`aproval_status`, x.`request_by` FROM fin_online_payment_details x  WHERE x.`request_for` = '$type' AND x.`expire_status` = '0' AND DATEDIFF(CURDATE(), STR_TO_DATE(x.`transaction_date`, '%Y-%m-%d')) <= 7 AND ( (x.`debit_account` IN ('61500200000013', '61500500000028') AND ( (x.`pending_status` = 'Rejected by Bank' AND x.`status_code` != 'S') OR (x.`pending_status` = 'Pending for Authorization/Release' AND (x.`status_code` != 'S' AND x.`status_code` IS NOT NULL)) OR (x.`pending_status` = 'Rejected by Bank' AND (x.`status_code` = '' OR x.`status_code` IS NULL))) ) OR (x.`debit_account` = '920030057733759' AND x.`status_code` = 'REJECTED') OR (x.`status_code` = 'J') ) $wherecon1";
        $pendResult = mysqli_query($con, $pendQuery);
        while ($fetch = mysqli_fetch_object($pendResult)) {

            $main_id       = $fetch->id;
            $request_amount= $fetch->request_amount;
            $orgId         = $fetch->organisation_id;
            $prj_id        = '';
            $subprj_id     = '';

            $apvl_stage_no  = $fetch->apvl_stage_no;
            $aproval_status = $fetch->aproval_status;
            $request_by     = $fetch->request_by;
            $deptid         = getdeptid($con, $request_by);


            //- status with
            $main_id_name      = "id";
            $histrytable       = "fin_all_payment_finapprv"; //- history table 
            $history_fornid    = "payreq_id"; //-- history table foreign id 
            $histry_apvlid     = "apprv_by"; //= history table aproval_status by id
            $histry_act_status = 'act_status'; //= history table where aproval_status status store
            $histry_remrk      = "remarks"; //history table 
            $stageColumnHistory= "act_stageno"; //- history table stage no
            $group_id_name     = 'group_id';   //-- history table column

            $where             = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
            $group_id          = getDbResult($con, 'group_id', $histrytable, $where);

            $approverarray = [];
            $approver = getapprover($con, $menuid, $apvl_stage_no, $aproval_status, $prj_id, $subprj_id, $deptid, $request_amount, $request_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stageColumnHistory, $histry_apvlid, $orgId, $group_id_name, $group_id);
            if (strpos($approver, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $approver));
            } else {
                $approverarray = [$approver];
            }

            if (in_array($sessionid, $approverarray)) {
                $pend_cunt++;
            }
            

            /* $approver_dtls = checkbutton($con, $menuid, $apvl_stage_no, $aproval_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $request_by, $stageColumnHistory,$orgId, $group_id_name, $group_id);
            $approvers_array = explode(",", $approver_dtls);
            if(in_array($sessionid, $approvers_array)){ 
                $pend_cunt++;
            } */

            $pendingCounts[$type] = $pend_cunt; // real count after checkbutton filter
        }
    }

    // Assign pending for request for according counts
    $supplierpending  = $pendingCounts['Supplier'];
    $vendorpending    = $pendingCounts['Vendor'];
    $transpending     = $pendingCounts['Transporter'];
    $rentpending      = $pendingCounts['Rent'];
    $operatorpending  = $pendingCounts['Operator'];
    $otherspending    = $pendingCounts['Others'];
    $expensepending   = $pendingCounts['Expense'];
    $hrpending        = $pendingCounts['HR'];
    
    ?>
    <?php
        $query = "SELECT bene_ficiary_account_number, request_number, debit_account, bene_ficiary_name FROM `fin_online_payment_details` WHERE `request_for` = '".$requestfor."' AND expire_status = '0' AND transaction_date >= '2025-05-01' AND expire_status = '0' AND ( (debit_account IN ('61500200000013', '61500500000028') AND ( (pending_status = 'Rejected by Bank' AND status_code != 'S') OR (pending_status = 'Pending for Authorization/Release' AND (status_code != 'S' AND status_code IS NOT NULL)) OR (pending_status = 'Rejected by Bank' AND (status_code = '' OR status_code IS NULL))) ) OR (debit_account = '920030057733759' AND status_code = 'REJECTED') OR (`status_code` = 'J') ) AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = request_number AND fpe.`pay_approval_stat`='2')";
        $fetch_data = mysqli_query($con, $query);
        // Store the results in an array
        $all_data = [];
        while ($row = mysqli_fetch_object($fetch_data)) {
            $all_data[] = $row;
        }
    ?>
    <style>
        .table-responsive {
            max-height: calc(100vh - 150px); 
            overflow-x: auto;
            overflow-y: auto;
            width: 100%;
            position: relative;
        }
    
        /* Show both horizontal and vertical scrollbars */
        .table-responsive::-webkit-scrollbar {
            height: 8px; /* Horizontal scrollbar */
            width: 8px;  /* Vertical scrollbar */
            background: #f1f1f1;
        }
    
        .table-responsive::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
    
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    
        
        #listing_tableID thead {
            position: sticky;
            top: 0px; 
            z-index: 999;
            background: #f9f9f9;
        }
        #listing_tableID {
            width: 100%;
            table-layout: auto;
        }
    
        .table td, .table th {
            padding: 8px;
            text-align: center;
        }
    
        @media (max-width: 768px) {
            #listing_tableID {
                display: table;
            }
    
            #listing_tableID th, #listing_tableID td {
                display: table-cell;
            }
        }
    
        @media (max-width: 480px) {
            .table-responsive {
                overflow-x: auto;
            }
        }
    
        .side {
            display: flex; 
            justify-content: flex-end;
        }
    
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
            max-height: 287px;
            overflow: auto;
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

        #showledgerstmtdiv{
            max-height: 400px;   
            overflow-y: auto;
        }
        #showledgerstmtdiv thead th{
            position: sticky;
            top: 0;
            background: #d0d1d3;  
            color:white;
            z-index: 10;
        }
        #showledgerstmtdiv tfoot th{
            position: sticky;
            bottom: 0;
            background:#f0f8ff;
            z-index: 2;
        }
    </style>

    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 px-2">
                                <ul class="nav nav-tabs">
                                    <?php //echo $pendstatement1;?>
                                    <li class="<?php if($requestfor == 'Supplier'){?>active<?php }?>"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true" onclick="addToUrl('Supplier')">Supplier<span class="redcls"> <?php echo "(".$supplierpending.")";?></span></a></li>
                                    <li class="<?php if($requestfor == 'Vendor'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Vendor')">Vendor<span class="redcls"> <?php echo "(".$vendorpending.")";?></span></a></li>
                                    <li class="<?php if($requestfor == 'Transporter'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Transporter')">Transporter<span class="redcls"> <?php echo "(".$transpending.")";?></span></a></li>
                                    <li class="<?php if($requestfor == 'Rent'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Rent')">Rent<span class="redcls"> <?php echo "(".$rentpending.")";?></span></a></li>
                                    <li class="<?php if($requestfor == 'Operator'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Operator')">Operator<span class="redcls"> <?php echo "(".$operatorpending.")";?></span></a></li>
                                    <li class="<?php if($requestfor == 'Others'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Others')">Others<span class="redcls"> <?php echo "(".$otherspending.")";?></span></a></li>
                                    <li class="<?php if($requestfor == 'Expense'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Expense')">Expense<span class="redcls"> <?php echo "(".$expensepending.")";?></span></a></li>
                                    <li class="<?php if($requestfor == 'HR'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('HR')">HR<span class="redcls"> <?php echo "(".$hrpending.")";?></span></a></li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php //echo $menuid;?>"> <!--menu-->
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 px-2 text-center">
                                <h5 class="fw-bolder m-0 pt-1 text-center">Release Online Payment</h5>
                                <marquee><p class="mb-0 text-danger">Release Online Payment / Release Online Payment /Release Online Payment</p></marquee>
                                
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                                <div class="list_icon text-right mr-1">
                                    <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excel(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="downloadexcel_all()" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>
                        </div>
                        <!--...... table.... --> 
                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <input name="requestfor" value="<?php echo $requestfor; ?>" id="requestfor" type ="hidden">
                                <div class="panel-heading">
                                    <div class="row">
                                        <!-- <form class="" name="search" method="get" action=""> -->
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control " id="from_date" placeholder="From Date" onchange="load_data('',0)" value="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control" id="to_date" placeholder="To Date" onchange="load_data('',0)" value="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Organisation</option>
                                                            <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="req_num" id="req_num" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Request Number</option>
                                                            <?php
                                                                $unique_req_num = [];
                                                                foreach ($all_data as $row1) {
                                                                    if ($row1->request_number != '' && !in_array($row1->request_number, $unique_req_num)) {
                                                                        $unique_req_num[] = $row1->request_number;
                                                                        echo '<option value="' . $row1->request_number . '">' . $row1->request_number . '</option>';
                                                                    }
                                                                }
                                                            ?>
                                                            </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="ben_acc_num" id="ben_acc_num" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Beneficiary Account</option>
                                                            <?php
                                                                $unique_ben_acc = [];
                                                                foreach ($all_data as $rowf) {
                                                                    if ($rowf->bene_ficiary_account_number != '' && !in_array($rowf->bene_ficiary_account_number, $unique_ben_acc)) {
                                                                        $unique_ben_acc[] = $rowf->bene_ficiary_account_number;
                                                                        echo '<option value="' . $rowf->bene_ficiary_account_number . '">' . $rowf->bene_ficiary_account_number . '</option>';
                                                                    }
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="ben_acc_nm" id="ben_acc_nm" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Beneficiary Name</option>
                                                            <?php
                                                                $unique_ben_name = [];
                                                                foreach ($all_data as $rowbenm) {
                                                                    if ($rowbenm->bene_ficiary_name != '' && !in_array($rowbenm->bene_ficiary_name, $unique_ben_name)) {
                                                                        $unique_ben_name[] = $rowbenm->bene_ficiary_name;
                                                                        echo '<option value="' . $rowbenm->bene_ficiary_name . '">' . $rowbenm->bene_ficiary_name . '</option>';
                                                                    }
                                                                }
                                                            ?>
                                                        </select> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="dem_acc" id="dem_acc" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Demant Account</option>
                                                            <?php
                                                                $unique_dem_acc = [];
                                                                foreach ($all_data as $row3) {
                                                                    if ($row3->debit_account != '' && !in_array($row3->debit_account, $unique_dem_acc)) {
                                                                        $unique_dem_acc[] = $row3->debit_account;
                                                                        echo '<option value="' . $row3->debit_account . '">' . $row3->debit_account . '</option>';
                                                                    }
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="input-group mb-1 custom-search-form">
                                                        <input type="text" id="altbsurch" name="altbsurch" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);" autocomplete="off">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-0"></div>
                                                <div class="col-lg-2 col-0">
                                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 5px;">
                                                        
                                                        <div style="flex-grow: 1;">
                                                            <select class="form-control select2" name="state" id="maxRows" onChange="load_data('',0);" style="width: 100%;">
                                                                <option value="10">10</option>
                                                                <option value="25">25</option>
                                                                <option value="50">50</option>
                                                                <option value="100">100</option>
                                                                <option value="200">200</option>
                                                                <option value="500">All (Max 500)</option>
                                                            </select>
                                                        </div>
                                                
                                                        <div style="display: flex; gap: 4px;">
                                                            <!-- <a class="btn btn-bitbucket" onClick="window.location.reload();" title="Reload" style="padding: 6px 10px;"> -->
                                                            <a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/expired_payment.php?requestfor=Supplier" class="btn btn-bitbucket" title="Reload" style="padding: 6px 10px;">
                                                                <i class="fa-duotone fa-arrows-rotate"></i>
                                                            </a>
                                                
                                                            <div style="position: relative;">
                                                                <span class="table_filtericon" style="cursor: pointer; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="fa fa-filter btn btn-success form-control" aria-hidden="true" style="width: auto; padding: 6px 10px;"></i>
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
                                        <!-- </form> -->
                                    </div>
                                </div>
                                <div class="panel-body p-0" id="resultDetails">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="tab-info-1">
                                            <div class="table-responsive">
                                                <table class="table table-bordered w-100" id="listing_tableID">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th class="text-center" id="slno">Sl. No.</th>
                                                            <th class="text-center sorting" id="orgId">Organization  Name</th>
                                                            <th class="text-center sorting" id="reqstno">Request Number</th>
                                                            <th class="text-center sorting" id="reqfor">Request To/For</th>
                                                            <th class="text-center sorting" id="reqstby">Request BY</th>
                                                            <th class="text-center sorting" id="reqdt">Request Date</th>
                                                            <th class="text-center sorting" id="reqAmnt">Request Amount</th>
                                                            <th class="text-center sorting" id="beneNm">Beneficiary Name</th>
                                                            <th class="text-center sorting" id="benAcunt">Beneficiary Account</th>
                                                            <th class="text-center sorting" id="demntacunt">Demant Account</th>
                                                            <th class="text-center sorting" id="custmrrefer">Customer Refnum</th>
                                                            <th class="text-center sorting" id="transtnDate">Transaction Date</th>
                                                            <th class="text-center sorting" id="IBLRefNo">IBLRefNo</th>
                                                            <th class="text-center sorting" id="statusDis">Status Description</th>
                                                            <th class="text-center sorting" id="paymntby">Payment By</th>
                                                            <th class="text-center sorting" id="stat">Status</th>
                                                            <th class="text-center sorting" id="stsDtls">Status Details</th>
                                                            <th class="text-center sorting" id="stsremrk">Stage Remark</th>
                                                            <th class="text-center" id="option">Operation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody> 
                                                        <?php 
                                                        //$baseQuery = "SELECT x.*,y.organisation,z.fullname FROM `fin_online_payment_details` x LEFT JOIN `prj_organisation` y ON x.organisation_id = y.id LEFT JOIN `mstr_emp` z ON x.`request_by` = z.id WHERE x.`request_for` = '".$requestfor."' AND DATEDIFF(CURDATE(), STR_TO_DATE(x.transaction_date, '%Y-%m-%d')) <= 7 AND x.expire_status = '0' AND ( (x.debit_account IN ('61500200000013', '61500500000028') AND (x.pending_status = 'Rejected by Bank' OR x.status_description = 'Rejected by Bank')) OR (x.debit_account = '920030057733759' AND x.status_code = 'REJECTED') OR (x.`status_code` = 'J') ) AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = x.request_number AND fpe.`pay_approval_stat`='2')";

                                                        $baseQuery = "SELECT x.*,y.organisation,z.fullname FROM `fin_online_payment_details` x LEFT JOIN `prj_organisation` y ON x.organisation_id = y.id LEFT JOIN `mstr_emp` z ON x.`request_by` = z.id WHERE x.`request_for` = '".$requestfor."' AND DATEDIFF(CURDATE(), STR_TO_DATE(x.`transaction_date`, '%Y-%m-%d')) <= 7 AND x.`expire_status` = '0' AND ( (x.`debit_account` IN ('61500200000013', '61500500000028') AND ( (x.`pending_status` = 'Rejected by Bank' AND x.`status_code` != 'S') OR (x.`pending_status` = 'Pending for Authorization/Release' AND (x.`status_code` != 'S' AND x.`status_code` IS NOT NULL)) OR (x.`pending_status` = 'Rejected by Bank' AND (x.`status_code` = '' OR x.`status_code` IS NULL))) ) OR (x.`debit_account` = '920030057733759' AND x.`status_code` = 'REJECTED') OR (x.`status_code` = 'J') ) AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = x.request_number AND fpe.`pay_approval_stat`='2')";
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
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <!-- Start trail modal -->
    <div class="modal fade" id="releaseModal" tabindex="-1" aria-labelledby="releaseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="releaseModalLabel">Enter Remark</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="bodythml">
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end trail modal -->
    <?php require_once('../../../new_footer.php'); ?>
    <script>
        //tooltip mouseover PDF / xsl
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });

        // Table column filter dynamic 
        $(document).ready(function () {
            //GET ALL COLUMN NAMES
            let th = $('#listing_tableID th').map(function () {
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
            function toggleColumn(event) {
                let value = event.target.value;
                let status = event.target.checked;
                // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                if (value == 'all') {
                    if (status){
                        $('#listing_tableID td, #listing_tableID th').show();
                        $('.table_column_filter .toggles :checkbox').prop('checked', true);
                    } else {
                        $('#listing_tableID td, #listing_tableID th').hide();
                        $('.table_column_filter .toggles :checkbox').prop('checked', false);
                    }
                    $('#listing_tableID td, #listing_tableID th').toggle(status);
                } else {
                    $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                }
            }
            $form.on('change', toggleColumn);
        });
      
        $(".table_filtericon").click("on", function(){
            $(".table_column_filter").toggleClass("open");
        });
        $(document).on('click',function(e){
            // $(".table_column_filter").removeClass("open");
        });     
    </script>

    <script type="text/javascript">
        $(document).ready(function(){
        $('#listing_tableID th').addClass('sorting');  
            load_data('',0);
        });

        $('#listing_tableID th').on("click", function(){                 
            if ($(this).hasClass("desc")){
                $('#listing_tableID th').removeClass('desc');
                $('#listing_tableID th').removeClass('asc');
                $(this).addClass('asc');
                
            } else{
                $('#listing_tableID th').removeClass('desc');
                $('#listing_tableID th').removeClass('asc');
                $(this).addClass('desc');

                
            }
            load_data(); 
        }); 
        function load_data(current, start){
            var limit = $('#maxRows').val();
            var pgNm = "expirepaymentlist";
            if(start!=""){
                var start= "<?php echo $_SESSION['pgNum'];?>"; }
                var query = "<?php echo $baseQuery;?>";
                var requestfor = $('#requestfor').val();  
                var org_name = $('#org_name').val(); 
                var req_num = $('#req_num').val();
                var ben_acc_num = $('#ben_acc_num').val();
                var ben_acc_nm = $('#ben_acc_nm').val();
                var dem_acc = $('#dem_acc').val();
                var altbsurch = $('#altbsurch').val();
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();
                if( org_name!=''){
                    query += " AND organisation_id = '"+org_name+"'";
                }
                if (req_num != '') {
                    query += " AND request_number like '" + req_num + "' ";
                }
                if (ben_acc_num != '') {
                    query += " AND bene_ficiary_account_number like '" + ben_acc_num + "' ";
                }
                if (dem_acc != '') {
                    query += " AND debit_account like '" + dem_acc + "' ";
                }
                if (ben_acc_nm != '') {
                    query += " AND bene_ficiary_name like '" + ben_acc_nm + "' ";
                }
                if (altbsurch != '') {
                    query += " AND (request_number LIKE '%" + altbsurch +
                        "%' OR bene_ficiary_account_number LIKE '%" + altbsurch + "%' OR debit_account LIKE '%" + altbsurch +
                        "%' OR bene_ficiary_name LIKE '%" + altbsurch + "%' OR organisation LIKE '%" + altbsurch + "%' OR fullname LIKE '%" + altbsurch + "%' OR DATE_FORMAT(request_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(transaction_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR request_amount LIKE '%" + altbsurch + "%' OR customer_refnum LIKE '%" + altbsurch + "%' OR status_description LIKE '%" + altbsurch + "%')";
                }
                if (from_date != '' && to_date != '') {
                    query += " AND DATE(x.transaction_date) BETWEEN '" + from_date + "' AND '" + to_date + "'";
                } else if (from_date != '') {
                    query += " AND DATE(x.transaction_date) >= '" + from_date + "'";
                } else if (to_date != '') {
                    query += " AND DATE(x.transaction_date) <= '" + to_date + "'";
                }
                /* var ascsortfield, ascsortfield, sortby, field = '';
                ascsortfield = $(".asc").attr('id');
                descsortfield = $(".desc").attr('id');
                if (ascsortfield) {
                    sortby = " ASC";
                    field = ascsortfield;
                } else if (descsortfield) {
                    sortby = " DESC";
                    field = descsortfield;
                } else {
                    sortby = " ORDER BY id DESC";
                } */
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
                sortby = "ORDER BY x.`id` DESC";
            }
            if (field == 'orgId') {
                query += " ORDER BY y.`organisation` ";
            }
            if (field == 'reqstno') {
                query += " ORDER BY x.`request_number` ";
            }
            if (field == 'reqfor') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'reqstby') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'reqdt') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'reqAmnt') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'beneNm') {
                query += " ORDER BY x.`bene_ficiary_name` ";
            }
            if (field == 'benAcunt') {
                query += " ORDER BY x.`bene_ficiary_account_number` ";
            }
            if (field == 'demntacunt') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'custmrrefer') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'transtnDate') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'IBLRefNo') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'statusDis') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'paymntby') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'stat') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'stsDtls') {
                query += " ORDER BY x.`id` ";
            }
            if (field == 'stsremrk') {
                query += " ORDER BY x.`id` ";
            }
            query += sortby;
            console.log(query);
            $.ajax({
                url:"get_expirepayment.php",
                method:"POST",                   
                data:{query:query,page:current,limit:limit,pageName:pgNm,start:start,requestfor:requestfor},                    
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },                  
                success:function(data)
                {
                    var obj = jQuery.parseJSON(data);
                    //var obj = JSON.stringify(data);
                    console.log(obj['tbl']);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                }
            })
        }
        function navPage(current){
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
        }

    </script>
    <!-- script to disable right click -->
    <script>
        // document.addEventListener("contextmenu", function(event) {
        //     event.preventDefault();
        // });
    </script>
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function () {
            const tables = document.querySelectorAll(
                "#listing_tableID, #listing_vendor, #listing_transport, #listing_rent, #listing_operator, #listing_others"
            );

            tables.forEach((table) => {
                const thead = table.querySelector("thead");

                if (thead) {
                    const tableContainer = table.closest(".table-responsive");

                    tableContainer.addEventListener("scroll", function () {
                        let scrollTop = tableContainer.scrollTop;
                        thead.style.position = "sticky";
                        thead.style.top = "0"; // Stick to the top of the container
                        thead.style.zIndex = "999";
                        thead.style.background = "#f9f9f9"; // Ensure visibility
                    });
                }
            });
        });
        function addToUrl(requestfor) {
            let url = new URL(window.location.href);
            url.searchParams.set('requestfor', requestfor);
            window.location.href = url.toString(); // Reloads the page with updated URL
        }
        function downloadexcel_all() {
            var pgNm = "expirepaymentlist";
            var query = "<?php echo $baseQuery;?>";
            var requestfor = $('#requestfor').val();  
            var org_name = $('#org_name').val(); 
            var req_num = $('#req_num').val();
            var ben_acc_num = $('#ben_acc_num').val();
            var ben_acc_nm = $('#ben_acc_nm').val();
            var dem_acc = $('#dem_acc').val();
            var altbsurch = $('#altbsurch').val();
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();
            if( org_name!=''){
                query += " AND organisation_id = '"+org_name+"'";
            }
            if (req_num != '') {
                query += " AND request_number like '" + req_num + "' ";
            }
            if (ben_acc_num != '') {
                query += " AND bene_ficiary_account_number like '" + ben_acc_num + "' ";
            }
            if (dem_acc != '') {
                query += " AND debit_account like '" + dem_acc + "' ";
            }
            if (ben_acc_nm != '') {
                query += " AND bene_ficiary_name like '" + ben_acc_nm + "' ";
            }
            if (altbsurch != '') {
                query += " AND (request_number LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_account_number LIKE '%" + altbsurch + "%' OR debit_account LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_name LIKE '%" + altbsurch + "%' OR organisation LIKE '%" + altbsurch + "%' OR fullname LIKE '%" + altbsurch + "%' OR DATE_FORMAT(request_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(transaction_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR request_amount LIKE '%" + altbsurch + "%' OR customer_refnum LIKE '%" + altbsurch + "%' OR status_description LIKE '%" + altbsurch + "%')";
            }
            if (from_date != '' && to_date != '') {
                query += " AND DATE(x.transaction_date) BETWEEN '" + from_date + "' AND '" + to_date + "'";
            } else if (from_date != '') {
                query += " AND DATE(x.transaction_date) >= '" + from_date + "'";
            } else if (to_date != '') {
                query += " AND DATE(x.transaction_date) <= '" + to_date + "'";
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
                sortby = " ORDER BY id ASC";
            }
            
            query += sortby;
            $.ajax({
                url: "expay_excel_download.php",
                method: "POST",
                data:{query:query,pageName:pgNm,requestfor:requestfor},    
                success: function(data) {
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'expiry_payment_All.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        }
    </script>
    <script>
        $(document).ready(function () {
            // When FROM DATE is selected
            $("#from_date").on("change", function () {
                var fromDate = $(this).val();
                $("#to_date").attr("min", fromDate); // Set min date for To Date
            });

            // When TO DATE is selected
            $("#to_date").on("change", function () {
                var toDate = $(this).val();
                $("#from_date").attr("max", toDate); // Set max date for From Date
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        
        $(document).on('click', '.btn-release', function () {
            var btn = $(this);
            var request_number              = btn.data('request_number');
            var request_for                 = btn.data('request_for');
            var requ_num                    = btn.data('requ_num');
            var IBLRefNo                    = btn.data('iblrefno');
            var main_id                     = btn.data('main_id');
            var organ_name                  = btn.data('organ_name');
            var bene_ficiary_name           = btn.data('bene_ficiary_name');
            var bene_ficiary_account_number = btn.data('bene_ficiary_account_number');
            var customer_refnum             = btn.data('customer_refnum');
            var debit_account               = btn.data('debit_account');
            var tran_dts                    = btn.data('tran_dts');
            var orgId                       = btn.data('orgid');
            var apvl_stage_no               = btn.data('apvl_stage_no');
            var aproval_status              = btn.data('aproval_status');
            var request_by                  = btn.data('request_by');
            var request_amount              = btn.data('request_amount');
            var group_id                    = btn.data('group_id');
            var menuid                      = btn.data('menuid');

            // Step 1: SweetAlert confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to release this payment?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Proceed!',
                cancelButtonText: 'No, Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'popupmodal_details.php',
                        method: 'POST',
                        data: {
                            "action" : "Confirmation_details",
                            request_number : request_number,
                            request_for : request_for,
                            requ_num : requ_num,
                            IBLRefNo : IBLRefNo,
                            main_id  : main_id,
                            organ_name : organ_name,
                            bene_ficiary_name : bene_ficiary_name,
                            bene_ficiary_account_number : bene_ficiary_account_number,
                            customer_refnum : customer_refnum,
                            debit_account : debit_account,
                            tran_dts : tran_dts,
                            orgId : orgId,
                            apvl_stage_no : apvl_stage_no,
                            aproval_status : aproval_status,
                            request_by : request_by,
                            request_amount : request_amount,
                            group_id : group_id,
                            menuid : menuid
                        },
                        success: function (html) {
                            $('#bodythml').html(html);
                            $('#releaseModalLabel').text('Release Payment - ' + request_number);
                            $('#releaseModal').modal('show');
                        },
                        error: function () {
                            Swal.fire('Error!', 'Could not load details. Try again.', 'error');
                        }
                    });
                }
            });
        });


        //=======Release submit======/
        function tab_submit(tab_name, button) {
            button = $(button); 
            let tabLower = tab_name.toLowerCase();
            let msg = $('#' + tabLower + 'message').val().trim();
            let rejform = $('#submit' + tabLower);
            let holdDays = '';

            if (!msg || msg.trim() === '') {
                $('#' + tabLower + '_error_msg').html('Please Enter Message');
                $('#' + tabLower + '_error_div').show().delay(6000).fadeOut();
                $('#' + tabLower + 'message').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }

            if (tabLower === 'hold') {
                holdDays = $('#holddays').val();
                if (!holdDays || isNaN(holdDays) || parseInt(holdDays) <= 0 || parseInt(holdDays) >= 365) {
                    $('#error_days_msg').html('Please enter a valid number of hold days (1-365).');
                    $("#error_days_div").show().delay(6000).fadeOut();
                    $('#holddays').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                        $(this).css("border", "");
                        next();
                    });
                    return false;
                }
            }

            let plus_tabname = '';
            tab_name = tab_name.charAt(0).toUpperCase() + tab_name.slice(1);
            if (tab_name == 'Reject' || tab_name == 'Recheck') {
                plus_tabname += 'ed';
            } else if (tab_name == 'Approve' || tab_name == 'Release') {
                plus_tabname += 'd';
            }
            
            //--Get current tbody 
            var tbodyBackup = $('tbody').html();

            button.prop('disabled', true).text('Submitting...');

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_releasePaymnt/submit_release.php",
                type: 'POST',
                data: rejform.serialize() + "&action=" + tab_name + "&hold_days=" + holdDays,
                beforeSend: function() {
                    //show the loader in modal
                    $('#bodythml').append('<div id="modal_loader" class="text-center mt-2"><i class="fa fa-spinner fa-spin fa-2x"></i> Processing...</div>');
                    button.prop('disabled', true).text('Submitting...');
                },
                success: function(data) {
                    // --- remove modal header
                    $('#modal_loader').remove();

                    let res;
                    try {
                        res = JSON.parse(data);
                    } catch(e) {
                        //--- JSON error
                        button.prop('disabled', false).text('SUBMIT');
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            html: '<b>Invalid response from server:</b><br><pre style="text-align:left;font-size:12px;max-height:200px;overflow:auto;">' + $('<div>').text(data.substring(0, 500)).html() + '</pre>'
                        });
                        return;
                    }
                    if (res.status === 1) {
                        $('#releaseModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: tab_name + plus_tabname + ' Successfully!',
                            text: res.message || 'Operation completed.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload(); //---reload
                        });

                    } else {
                        // --- Error show the SweetAlert, loader will not show 
                        button.prop('disabled', false).text('SUBMIT');
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed!',
                            text: res.message || 'Something went wrong.',
                            confirmButtonColor: '#d33'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // --remove model header
                    $('#modal_loader').remove();
                    button.prop('disabled', false).text('SUBMIT');

                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error!',
                        html: 'Status: <b>' + status + '</b><br>' +
                            'Error: <b>' + error + '</b><br>' +
                            'Please check your internet connection or contact administrator.',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }       
    </script>

    
    
    
   
   






