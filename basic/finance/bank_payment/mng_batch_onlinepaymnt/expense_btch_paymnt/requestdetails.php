<?php 
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    include('../payfunction.php');
    error_reporting(0);
    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1); 

    $action     = $_REQUEST['action']; 
    if($action == "show_details_Expense"){
        // print_r($_POST);exit;
        $orgId             = $_POST['orgId']; 
        $reqNumber_String  = $_POST['reqNos']; 
        $reqid_String      = $_POST['req_ids']; 
        $reqfor            = $_POST['reqfor']; 
        $mode              = $_POST['mode'];
        $tablename         = 'exp_payment_request';
        
        if ($mode == 'online') {
            $paybutton = "Click For payment";
        }elseif ($mode == 'offline') {
            $paybutton = "Manual Confirmation";
        } 

        /* if (strpos($reqNumber_String, ',') !== false) {
            // -- for Multiple 
            $reqNosArray = explode(',', $reqNumber_String);
            $cleanReqNos = array_map(function($num) use ($con) {
                return "'" . mysqli_real_escape_string($con, trim($num)) . "'";
            }, $reqNosArray);
            $inClause = implode(',', $cleanReqNos);            
        } else {
            // -- for Single 
            $inClause = mysqli_real_escape_string($con, trim($reqNumber_String));            
        } */

        if (strpos($reqid_String, ',') !== false) {
            // -- for Multiple 
            $reqIdArray = explode(',', $reqid_String);
            $cleanreqIds = array_map(function($num) use ($con) {
                return "'" . mysqli_real_escape_string($con, trim($num)) . "'";
            }, $reqIdArray);
            $reqid_list = implode(',', $cleanreqIds);            
        } else {
            // -- for Single 
            $reqid_list = mysqli_real_escape_string($con, trim($reqid_String));            
        }
        //$sql = "SELECT * FROM your_expense_table WHERE req_no IN ($inClause) AND prj_org_id = '$orgId'";

        if ($reqfor == "Expense") {
            $exp_qrydetails = mysqli_query($con, "SELECT x.`id` AS main_reqId, x.`req_by`, x.`req_no`, x.`req_for` AS expens_bene_id, x.`purpose`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`prj_org_id`,m.`fullname` AS emp_Name FROM `exp_payment_request` x LEFT JOIN `mstr_emp` m ON x.`req_for`= m.`id` WHERE x.`status`='1' AND x.`is_approve_show` = '1' AND x.`payment_status` !='1' AND x.`id` IN ($reqid_list)");
            
            /* $querydetails  = mysqli_query($con, $sqlquery);
            $resultdetails = mysqli_fetch_object($querydetails);

            $org_nm = $resultdetails->organisation;
            // beneficiary details
            $expens_bene_id  = $resultdetails->expens_bene_id;
            $beneficiarydtls = getBeneficiaryDetails($con,$expens_bene_id,mstr_emp); */

            /* $org_qry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE id = '$resultdetails->prj_org_id'");
            $resultOrg = mysqli_fetch_object($org_qry);


            $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");
            $subtypeids = [];
            while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                    $subtypeids[] = $fetchddd->id;
            }
            $subtypes = implode(',', $subtypeids);
            $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode`
                            FROM `fin_beneficiary_accuntdtls` x 
                            WHERE x.`subtype` IN ($subtypes) 
                            AND `beneficiary_nm` = '" . $resultdetails->req_for . "' 
                            AND x.`primry_ac_stus` = '1' 
                            AND x.`apvl_status` = '1'");
            $beneficiarydtls = mysqli_fetch_object($beneficiarydetails); */

            ?>
            <div class="mb-0 panel panel-default">
                <div class="panel-heading">
                    <h5 class="fw-bolder m-0 text-center"><?php echo $reqfor; ?> Payment Request Details</h5>
                </div>
                <!-- /.panel-heading -->
                <div class="p-1 panel-body">
                    <!-- <fieldset> -->
                    <!-- <legend>
                    <h5><b style="color: #2bc59b; margin-left: 20px;"><?php //echo $reqfor; ?> Payment Request Details</b></h5>
                    </legend> -->
                    <div class="form-row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                            <div class="form-group mb-0">
                                <label>Organisation: </label>
                                <?php
                                echo $organisation = getDtls($con, 'organisation', 'prj_organisation', 'id', $orgId);
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- </fieldset> -->
                    <div class="clearfix"></div>
                    <h5 class="m-1"><b style="color: #2bc59b;">Beneficiary Details</b></h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Request Number</th>
                                    <th>Request For</th>
                                    <th>Total Amount</th>
                                    <th>Beneficiary Name</th>
                                    <th>Benecode</th>
                                    <th>Sub Type</th>
                                    <th>Account Type</th>
                                    <th>Account Number</th>
                                    <th>Bank Name</th>
                                    <th>IFSC/SWIFT Code</th>
                                    <th>Branch Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $missing_account  = false;
                                $missing_benecode = false;
                                $pay_details = []; // Store all pay info

                                if ($exp_qrydetails && mysqli_num_rows($exp_qrydetails) > 0){ 
                                    while ($exp_row = mysqli_fetch_object($exp_qrydetails)){

                                        $req_number     = $exp_row->req_no; 
                                        $emp_Name       = $exp_row->emp_Name; 
                                        $requestamount  = $exp_row->total_amount; 

                                        //-- benificiary details
                                        $expens_bene_id  = $exp_row->expens_bene_id;

                                        $beneficiarydtls = getBeneficiaryDetails($con,$expens_bene_id,"mstr_emp");
                                        //-- benificiary name
                                        $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $beneficiarydtls->beneficiary_nm);

                                        $benifisryNm  = $emp_fullname ? $emp_fullname : ''; 

                                        $account_no = $beneficiarydtls->account_no ? $beneficiarydtls->account_no : '';
                                        if ($beneficiarydtls->accunt_type == 'Domestic') {
                                            $ifsc =  $beneficiarydtls->domtic_ifsc;
                                        } else if ($beneficiarydtls->accunt_type == 'International') {
                                            $ifsc =  $beneficiarydtls->swift_code;
                                        }else {
                                            $ifsc = 'Not Available';
                                        }
                                        $subtype  = $beneficiarydtls->subtype;
                                        $banknm   = $beneficiarydtls->banknm;
                                        $beneficiary_nmid = $beneficiarydtls->beneficiary_nm;
                                        if ($beneficiarydtls->benecode == '') {
                                            $missing_benecode = true;
                                            $benecode = '<a class="btn btn-primary mr-1" onclick="generateBene(\'' . $account_no . '\', \'' . $ifsc . '\', \'' . $banknm . '\', \'' . $beneficiary_nmid . '\', \'' . $subtype . '\')" style="cursor:pointer; font-size:12px">Generate</a>';
                                        } else {
                                            $benecode = $beneficiarydtls->benecode;
                                        }
                                        // collect data for Pay API if both details are present
                                        if ($beneficiarydtls->benecode != '' && !empty($account_no)) {
                                            $pay_details[] = [
                                                'main_reqId'     => $exp_row->main_reqId,
                                                'emp_id'         => $expens_bene_id,
                                                'req_number'     => $req_number,
                                                'emp_Name'       => $emp_Name,
                                                'benifisryNm'    => $benifisryNm,
                                                'requestamount'  => $requestamount,
                                                'benecode'       => $beneficiarydtls->benecode,
                                                'account_number' => $account_no,
                                                'bank_name'      => $banknm,
                                                'ifsc'           => $ifsc,
                                                'branch_name'    => $beneficiarydtls->branchnam,
                                                'subtype'        => $subtype

                                            ];
                                        }
                                        //--subtype
                                        $fin_grouping_subtype = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $subtype);
                                        $fin_group_subtype    = $fin_grouping_subtype ? $fin_grouping_subtype : 'Not Available';
                                        $accunt_type_dtls     = $beneficiarydtls->accunt_type ? $beneficiarydtls->accunt_type : 'Not Available';
                                        $account_no_dtls      = $beneficiarydtls->account_no ? $beneficiarydtls->account_no : 'Not Available';
                                        $banknm_dtls          = $beneficiarydtls->banknm ? $beneficiarydtls->banknm : 'Not Available';
                                        $branchnam_dtls       = $beneficiarydtls->branchnam ? $beneficiarydtls->branchnam : 'Not Available';

                                        if (empty($beneficiarydtls->account_no)) {
                                            $missing_account = true;
                                        }
                                        ?>
                                        <tr style="text-align: center;">
                                            <td><?php echo $req_number; ?></td>
                                            <td><?php echo $emp_Name; ?></td>
                                            <td><?php echo $requestamount; ?></td>
                                            <td><?php echo $benifisryNm; ?></td>
                                            <td><?php echo $benecode; ?></td>
                                            <td><?php echo $fin_group_subtype;; ?></td>
                                            <td><?php echo $accunt_type_dtls; ?></td>
                                            <td><?php echo $account_no_dtls; ?></td>
                                            <td><?php echo $banknm_dtls; ?></td>
                                            <td><?php echo $ifsc; ?></td>
                                            <td><?php echo $branchnam_dtls; ?></td>
                                        </tr>
                                        <?php 
                                    }
                                }else{
                                    echo '<tr style="text-align: center;"><td colspan="12">No records found</td></tr>';
                                } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center">
                        <?php if ($missing_benecode) { ?>
                            <div class="text-center text-danger" style="font-weight:bold">
                                Please Add Benecode !!
                            </div>
                        <?php 
                        } elseif ($missing_account) { ?>
                            <div class="text-center text-danger" style="font-weight:bold">
                                Please Add Beneficiary Account Details !!
                            </div>
                        <?php } elseif (!$missing_benecode && !$missing_account) { // both available
                            ?>
                            <a href="#" class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick='paymentfunction(<?php echo json_encode($pay_details); ?>,"<?php echo $orgId; ?>","<?php echo $reqfor; ?>","<?php echo $tablename; ?>", event)'><?php echo $paybutton; ?></a> 
                        <?php } ?>
                    </div>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
            <?php

        }
    }