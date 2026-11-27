<?php 

session_start();
    // require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../new_header.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
    

?>
    <title> View Expired Online Payment Details : Suryam Group</title>
<?php
    function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn){
        $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
        while ($fetchs = mysqli_fetch_object($sqlqry)) {
            $returnfld = $fetchs->$scrchfld;
        }
        return $returnfld;
    }
    function getDtlsTwo($con, $scrchfld2, $table2, $condition) {
        $query = mysqli_query($con,"SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($con));  
        while ($row = mysqli_fetch_object($query)) {
            $returnfld2 = $row->$scrchfld2;
        }
        return $returnfld2;
    }

    $menulink_url = 'finance/bank_payment/online_payment_false_report.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];
   
    $id           = $_GET['id'];
    $tab_list     = $_GET['requestfor'];
    $wherecon     = '';

    //------------Retrive all data------------
    $query = mysqli_query($con, "SELECT x.*,y.organisation,z.fullname FROM `fin_online_payment_details` x LEFT JOIN `prj_organisation` y ON x.organisation_id = y.id LEFT JOIN `mstr_emp` z ON x.`request_by` = z.id WHERE x.`id`='$id'" );

    $fetch = mysqli_fetch_object($query);
    $main_id          = $fetch->id;
    $orgId           = $fetch->organisation_id;
    $request_by      = $fetch->request_by;
    $payment_by      = $fetch->payment_by;
    $IBLRefNo        = $fetch->IBLRefNo;
    $requestType     = $fetch->request_for;
    $req_for         = strtolower($fetch->request_for);
    $requ_num        = $fetch->request_num;
    $request_number  = $fetch->request_number;
    $request_amount  = $fetch->request_amount; //--amount 
    $bene_ficiary_name = $fetch->bene_ficiary_name;
    $bene_ficiary_account_number = $fetch->bene_ficiary_account_number;
    $debit_account      = $fetch->debit_account;
    $customer_refnum    = $fetch->customer_refnum;
    $status_description = $fetch->status_description;




    $organ_name = !empty($orgId) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $orgId): 'Not Available'; 

    $req_by     = (!empty($request_by)) ? getAllemployeedetails($con, $request_by) : 'Not Available';
    $payment_by = (!empty($payment_by)) ? getAllemployeedetails($con, $payment_by) : 'Not Available';
    //$req_by     = !empty($request_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $request_by): 'Not Available';
    //$payment_by = !empty($payment_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $payment_by): 'Not Available';

    $dt         = $fetch->request_date;
    $datefomat  = getdateformat($con); //D-M-Y
    $req_dts    = date($datefomat, strtotime($dt));
    $trandt     = $fetch->transaction_date;
    $tran_dts   = date($datefomat, strtotime($trandt));

    if($req_for == 'supplier'){
        $condtn = "pay_request_id = $requ_num AND request_for = 'Supplier'";
        $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
        
        $req_for_data = getDtls($con, 'supplier_name', 'prj_supplier', 'id', $fin_all_p);

    } else if($req_for == 'transporter') {
        $condtn = "pay_request_id = $requ_num AND request_for = 'Transporter'";
        $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);                  
        $req_for_data = getDtls($con, 'transport_name', 'prj_transport', 'id', $fin_all_p);

    } else if($req_for == 'vendor') {

        $condtn = "pay_request_id = $requ_num AND request_for = 'Vendor'";
        $fin_all_p = getDtlsTwo($con, 'party_name', 'fin_all_pay_request', $condtn);
        $req_for_data = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fin_all_p);

    } else if($req_for == 'operator') {
        $opr_qry = mysqli_query($con, "SELECT p.operatorid FROM fin_all_pay_request f LEFT JOIN prj_optr_payrqst p ON f.pay_request_id = p.pay_request_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Operator'");
        $opr_result = mysqli_fetch_object($opr_qry);
        $req_for_data = getDtls($con, 'operatorname', 'prj_optr_master', 'operatorid', $opr_result->operatorid);

    } else if($req_for == 'expense') {
        $fin_all_p = getDtls($con, 'req_for', 'exp_payment_request', 'id', $requ_num);
        $req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);

    } else if($req_for == 'rent') {
        $fin_all_p = getDtls($con, 'client', 'fin_payment_request_rent_details', 'payreq_id', $requ_num);
        $req_for_data = getDtls($con, 'companynm', 'prj_creditor', 'id', $fin_all_p);

    } else if($req_for == 'others') {
        
        $oth_qry = mysqli_query($con, "SELECT p.othrhead,p.prtclr FROM fin_all_pay_request f LEFT JOIN fin_payment_request_others p ON f.pay_request_id = p.payreq_id WHERE f.pay_request_id = '$requ_num' AND f.request_for = 'Others'");
        $oth_result = mysqli_fetch_object($oth_qry);
        $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm`,`lnkwith` FROM `fin_grouping_subtype` WHERE `id`='$oth_result->othrhead' AND `status`='1'");
        $fchhd = mysqli_fetch_object($gethdqr);
        if($fchhd->lnkwith == 'Indivisual' && $fchhd->lnkwith == ''){
            $req_for_data = $fchhd->subtypenm;
        } else {
            $sql2 = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$oth_result->othrhead'");
            $result1 = mysqli_fetch_object($sql2);
            $col_nm  = $result1->col_nm;
            $lnkwith = $result1->lnkwith;
            $gtprtclr= mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$oth_result->prtclr'");
            $fthprtclr= mysqli_fetch_object($gtprtclr);
            $req_for_data = $fthprtclr->$col_nm;
        }   
    } else if($req_for == 'hr') {
        $fin_all_p    = getDtls($con, 'emp_id', 'hr_employee_salary_report', 'id', $requ_num);
        $req_for_data = getDtls($con, 'fullname', 'mstr_emp', 'id', $fin_all_p);
    } else{
        $req_for_data = '';
    }
    // check request number is assigned 
    $gethdqr = mysqli_query($con, "SELECT `preqnum`,`pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum`='".$request_number."' AND `pay_approval_stat`='2'");
    $assignedcount = mysqli_num_rows($gethdqr);


    //======== for Approval related details =====
    $prj_id        = '';
    $subprj_id     = '';

    $apvl_stage_no  = $fetch->apvl_stage_no;
    $aproval_status = $fetch->aproval_status;
    $deptid         = getdeptid($con, $request_by);

    //- status with
    $main_id_name      = "id";
    $histrytable       = "fin_online_payment_details_release_histry"; //- history table 
    $history_fornid    = "payreq_id"; //-- history table foreign id 
    $histry_apvlid     = "apprv_by"; //= history table aproval_status by id
    $histry_act_status = 'act_status'; //= history table where aproval_status status store
    $histry_remrk      = "remarks"; //history table 
    $stageColumnHistory= "act_stageno"; //- history table stage no
    $group_id_name     = 'group_id';   //-- history table column
    
    $maintable         = 'fin_online_payment_details';
    $maintbl_status    = 'aproval_status';
    $maintbl_stage     = 'apvl_stage_no';

    $where             = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
    $group_id          = getDbResult($con, 'group_id', $histrytable, $where);
    
    if ($tab_list == 'released') {

        $release_status = '<font color="#15d635"><b>Released</b></font>';

        $check_his = mysqli_query($con, "SELECT `id` FROM `fin_online_payment_details_release_histry` WHERE `payreq_id`='$id'");

        if (mysqli_num_rows($check_his) > 0) {
            $processStatus = true;
        } else {
            $stat = 'Approved';
            $data = 'Approved';
            $processStatus = false;
        }

    } else {

        $release_status = '<font color="#eecb1a"><b>Pending</b></font>';
        $processStatus = true;
    }

    if ($processStatus) {

        // Status
        $stat = ($aproval_status == '0')
            ? 'Request Raised'
            : getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);

        // Status Details
        $data = in_array($aproval_status, ['0', '2'])
            ? payliststatuswith(
                $con, $menuid, $apvl_stage_no, $aproval_status,
                $prj_id, $subprj_id, $deptid, $request_amount,
                $request_by, $histrytable, $history_fornid,
                $histry_apvlid, $histry_act_status,
                $main_id_name, $main_id, $stageColumnHistory,
                $orgId, $group_id_name, $group_id
            )
            : statuswithother(
                $con, $histrytable, $history_fornid, $main_id,
                $aproval_status, $histry_apvlid, $stageColumnHistory
            );

        // Stage Remark
        // $parallel_stageremark = getapprovalremark(
        //     $con, $menuid, $histrytable, $main_id, $stage_no,
        //     $history_fornid, $stageColumnHistory,
        //     $histry_act_status, $request_amount
        // );

        // Status & Stage Colors
        $statusColors = [
            '0' => [
                'style' => '--bg-clr:#fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
                'color' => 'color:#cf8e09'
            ],
            '6' => [
                'style' => '--bg-clr:#f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
                'color' => 'color:#ed063ed6'
            ],
            '3' => [
                'style' => '--bg-clr:#ffbe93;--font-clr-white-rglr:#a74402;--width100',
                'color' => 'color:#a74402'
            ],
            '1' => [
                'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr:#419f0f;--width100',
                'color' => 'color:#419f0f'
            ]
        ];

        $st_style = $statusColors[$aproval_status]['style']
            ?? '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';

        $stg_cl = $statusColors[$aproval_status]['color']
            ?? 'color:#696cff';
    }


    // added shiva 
    // $bankaccId = getDtls($con, 'typeto_name', 'fin_dyanamic_maping', 'ac_no', $debit_account);
    // $bankid = getDtls($con, 'bnkname', 'fin_bankaccount', 'id', $bankaccId);
    // $bankname = getDtls($con, 'bankname', 'fin_bankname', 'id', $bankid);
    
?>

    <style>
        /* Highlight the input fields that have errors */
        .error {
            border: 2px solid red;
        }

        /* Style the error message */
        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center">View Online Payment Details 
                        <span class="float-right list_icon mt-1">
                            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </span>
                    </h4> 
                </div>
            </div> 
            <div class="row">   
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="panel-body p-2">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <!-- <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(1)" id="datapdfformat" title="" data-original-title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(2)" title="" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div> -->
                            <h5 class="fw-bolder border-bottom" style="color:rgb(185, 14, 98);">Basic:</h5>
                        </div>
                        
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Organization : </label>
                                    <?php echo $organ_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Request Type :</label>
                                    <?php echo $requestType; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Request Number : </label>
                                    <?php echo $request_number; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Request To/For :</label>
                                    <?php echo $req_for_data; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Request BY :</label>
                                    <?php echo $req_by; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Request Date :</label>
                                <?php
                                $req_dts = trim($req_dts); $show_req_date = 'Not Available';
                                if (!empty($req_dts)) {
                                    $timestamp = strtotime($req_dts);
                                    if ($timestamp !== false && date('Y', $timestamp) > 1970 ) {
                                        $show_req_date = date('d-m-Y', $timestamp);
                                    }
                                }
                                echo $show_req_date;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Request Amount : </label>
                                    <?php echo $request_amount; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Beneficiary Name :</label>
                                    <?php echo $bene_ficiary_name;?>
                                </div>
                            </div>
                            
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Beneficiary Account :</label>
                                    <?php echo $bene_ficiary_account_number; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Demant Account :</label>
                                    <?php echo $debit_account;?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Customer Refnum : </label>
                                    <?php echo $customer_refnum; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Transaction Date : </label>
                                    <?php echo $tran_dts; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>IBLRefNo :</label>
                                    <b style="color:blue;font-weight:800;"><?php echo $IBLRefNo;?></b>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Payment By : </label>
                                    <?php echo $payment_by; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Status Description : </label>
                                    <?php echo $status_description; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Release Status :</label>
                                    <b style="color:blue;font-weight:800;"><?php echo $release_status;?></b>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Status : </label>
                                    <?php echo $stat; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Status Details : </label>
                                    <?php echo $data; ?>
                                </div>
                            </div>
                        </div>
                         
                            <!-- History Trail -->
                        
                        <?php
                        // Bank-wise table & field mapping
                        // axis bank
                        if ($debit_account == '920030057733759') {
                            $table          = 'fin_online_payment_details_axis';
                            $customer_field = 'customer_refnum';
                            $ibl_field      = 'IBLRefNo';
                            $batch_field    = 'batch_num';
                            $status_field   = 'status_code';
                            $desc_field     = 'status_description';
                        } elseif ($debit_account == '125002084639' || $debit_account == '120001274405' || $debit_account == '120000122419') {
                            // canara bank
                            $table          = 'fin_online_payment_details_canara';
                            $customer_field = 'ExternalReferenceNo';
                            $ibl_field      = 'BatchRequestID';
                            $batch_field    = 'batch_num';
                            $status_field   = 'status_code';
                            $desc_field     = 'rdesc';
                        } elseif ($debit_account == '61500200000013' || $debit_account == '61500500000028') {
                            // bob bank
                            $table          = 'fin_online_payment_details_bob';
                            $customer_field = 'customer_refnum';
                            $ibl_field      = 'bankRef';
                            $batch_field    = '';
                            $status_field   = 'clientCode';
                            $desc_field     = 'statusDesc';
                        } else {
                            $table = '';
                        }
                        ?>
                        <?php if (!empty($table)) { ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                            <div class="panel panel-default">
                                <div class="panel-heading bg-dark">
                                    <h5 class="fw-bolder m-0">
                                        <i class="fa-duotone fa-rectangle-list fa-beat"></i>
                                        History Trail:
                                    </h5>
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive" style="max-height:230px">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead class="bg-dark" style="position:sticky;top:0;z-index:1;">
                                                <tr class="bg-success">
                                                    <th style="width:73px;">Sl. No.</th>
                                                    <th>Customer Reference Number</th>
                                                    <th>IBLRef No</th>
                                                    <th>Batch No</th>
                                                    <th>Status Code</th>
                                                    <th>Status Description</th>
                                                    <th>Created At</th>
                                                    <th>Created By</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $resultapp = mysqli_query($con, "SELECT * FROM $table WHERE onlinepay_id = '$id' ORDER BY id DESC");
                                            if ($resultapp && mysqli_num_rows($resultapp) > 0) {
                                                $i = 1;
                                                while ($row = mysqli_fetch_object($resultapp)) {
                                                    $customer_refnum = !empty($row->{$customer_field}) ? $row->{$customer_field} : 'Not Available';
                                                    $IBLRefNo = !empty($row->{$ibl_field}) ? $row->{$ibl_field} : 'Not Available';
                                                    $batch_num = !empty($batch_field) && !empty($row->{$batch_field}) ? $row->{$batch_field} : 'Not Available';
                                                    $status_code = !empty($row->{$status_field}) ? $row->{$status_field} : 'Not Available';
                                                    $status_description = !empty($row->{$desc_field}) ? $row->{$desc_field} : 'Not Available';
                                                    $created_at = ( !empty($row->created_at) &&
                                                        $row->created_at != '0000-00-00 00:00:00' && strtotime($row->created_at) !== false )
                                                        ? date('d-m-Y H:i:s', strtotime($row->created_at)) : 'Not Available';
                                                    $fullname = !empty($row->created_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $row->created_by) : 'Not Available';
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo htmlspecialchars($customer_refnum); ?></td>
                                                        <td><?php echo htmlspecialchars($IBLRefNo); ?></td>
                                                        <td><?php echo htmlspecialchars($batch_num); ?></td>
                                                        <td><?php echo htmlspecialchars($status_code); ?></td>
                                                        <td><?php echo htmlspecialchars($status_description); ?></td>
                                                        <td><?php echo htmlspecialchars($created_at); ?></td>
                                                        <td><?php echo htmlspecialchars($fullname); ?></td>
                                                    </tr>
                                                    <?php
                                                    $i++;
                                                }
                                            } else {
                                                echo '<tr>
                                                        <td colspan="8" style="color:red;text-align:center;">
                                                            Record Not Found
                                                        </td>
                                                      </tr>';
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>

                          <!-----History Trail End---------> 
                        <!---- Approval Trail Start------->                        
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                            <div class="panel panel-default">
                                <div class="panel-heading bg-dark">
                                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Approval Trail:</h5>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive" style="max-height:230px">
                                        <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                            <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                                <tr class="bg-success">
                                                    <th style="width: 73px;">Sl.NO</th>
                                                    <th>Request For</th>
                                                    <th>Status</th>
                                                    <th>Action By</th>
                                                    <th>Created Date</th>
                                                    <th>Message</th>
                                                    <th>IP Address</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $resultapp = mysqli_query($con,"SELECT x.* FROM fin_online_payment_details_release_histry x WHERE x.`payreq_id`='$id' ORDER BY x.id DESC");
                                                if($resultapp->num_rows > 0){
                          
                                                    $i = 1; 
                                                    while ($row = mysqli_fetch_object($resultapp)) {
                                                        $reqstfor_data= $row->reqstfor;
                                                        $message_all  = $row->apprv_msg;
                                                        $updated_on   = ($row->created_on != '') ? date('d-m-Y H:i:s', strtotime($row->created_on)) : '';
                                                        $remark_stat  = $row->remarks;
                                                        $action_by    = getAllemployeedetails($con, $row->apprv_by);
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo $reqstfor_data;?></td>
                                                            <td><?php echo $remark_stat;?></td>
                                                            <td><?php echo $action_by;?></td>
                                                            <td><?php echo $updated_on; ?></td>
                                                            <td><?php echo $message_all; ?></td>
                                                            <td><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                                        </tr>
                                                        <?php
                                                        $i++;
                                                    }
                                                }else{
                                                    echo '<tr><td colspan="7" style="color:red;"><center>Record Not Found</center></td></tr>';
                                                } 
                                                ?>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-----Approval Trail End--------->
                    </div>
                    <!-- /.panel -->
                </div>
                <!--// Body Ends Here -->
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../new_footer.php'); ?>
    <script>
        $(document).ready(function() {
            ezoom.onInit($('#imgDiv img'), {
                hideControlBtn: false,
                onClose: function(result) {
                    console.log(result);
                },
                onRotate: function(result) {
                    console.log(result);
                },
            });
        });
    </script>
    <script>
        /* function get_excelpdf(option){
            //alert(option);
            var id= "<?php echo $id;?>";
            if(option ==1){
                var viewAll = 'viewAll';
                window.location.replace("view_expired_payment_report_pdf.php?action=" + viewAll + "&id=" + id );
            }if(option ==2){
                var viewAll = 'viewAll';
                window.location.replace("view_expired_payment_report_excel.php?action=" + viewAll + "&id=" + id );
            }  
        } */
    </script>
   
    
