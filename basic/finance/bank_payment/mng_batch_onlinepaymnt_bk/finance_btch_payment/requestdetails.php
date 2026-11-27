<?php 
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    include('../payfunction.php');
    error_reporting(0);
    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1); 

    $action     = $_REQUEST['action']; 
    if($action == "show_details_Finance"){
        // print_r($_POST); exit();


        $orgId             = $_POST['orgId']; 
        $reqNumber_String  = $_POST['reqNos']; 
        $finpay_ids  = $_POST['finpay_ids']; 
        $reqid_String      = $_POST['req_ids']; 
        $reqfor            = $_POST['reqfor']; 
        $mode              = $_POST['mode'];
        $tablename         = 'fin_all_pay_request';
        
        if ($mode == 'online') {
            $paybutton = "Click For payment";
        }elseif ($mode == 'offline') {
            $paybutton = "Manual Confirmation";
        } 

       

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
        

        if ($reqfor == "Supplier") {
        
            // $exp_qrydetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id` IN ($reqid_list)  ORDER BY `pr_num` ASC ");

           $sqlquery = mysqli_query($con,"SELECT x.*,f.*,y.supplier_name,y.id as beneid,z.pname FROM `fin_payment_request_supplier` x INNER JOIN  `prj_supplier` y ON x.`splrnm`=y.`id` INNER JOIN `prj_project` z  ON x.`prjctnm`=z.`id`  INNER JOIN `fin_payment_request` f ON f.`id`=x.`payreq_id` WHERE x.`payreq_id` IN  ($reqid_list)") ;

         //         echo "SELECT
                //     x.*,
                //     f.*,
                //     y.supplier_name,
                //     y.id AS beneid,
                //     z.pname
                // FROM `fin_payment_request_supplier` x
                // INNER JOIN `prj_supplier` y
                //     ON x.`splrnm` = y.`id`
                // INNER JOIN `prj_project` z
                //     ON x.`prjctnm` = z.`id`
                // INNER JOIN `fin_payment_request` f
                //     ON f.`id` = x.`payreq_id`
                // WHERE x.`payreq_id` IN ($reqid_list);"; die();

            

            ?>
            <div class="mb-0 panel panel-default">
                <div class="panel-heading">
                    <h5 class="fw-bolder m-0 text-center"><?php echo $reqfor; ?> Payment Request Details</h5>
                </div>
                <!-- /.panel-heading -->
                <div class="p-1 panel-body">
                    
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
                                    <!-- <th>Sub Type</th> -->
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

                                if ($sqlquery && mysqli_num_rows($sqlquery) > 0){ 
                                    while ($resultdetails = mysqli_fetch_object($sqlquery)){

                                          $bene_id = $resultdetails->beneid;
                                          $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'prj_supplier'");
                                           $subtypeids = [];
                                           while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                                               //do something
                                               $subtypeids[] = $fetchddd->id;
                                           }
                                           $subtypes = implode(',', $subtypeids);
                                           $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtypes) AND `beneficiary_nm` = '" . $bene_id . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");
                                           $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);

                                            $main_reqId     = $resultdetails->payreq_id;
                                            $req_number = getDtls($con, 'pr_num', 'fin_all_pay_request', 'pay_request_id', $main_reqId);
                                            $fin_all_pay_ids = getDtls($con, 'id', 'fin_all_pay_request', 'pay_request_id', $main_reqId);
                                
                                            $requestamount  = $resultdetails->ttl_reqamt;
                                            $request_for    = $resultdetails->payreqfor;
                                            $benecode     = $beneficiarydtls->benecode;
                                            $beneficiary_nm     = $beneficiarydtls->beneficiary_nm;
                                            $account_no     = $beneficiarydtls->account_no;
                                            $accunt_type     = $beneficiarydtls->accunt_type;
                                            $branchnam     = $beneficiarydtls->branchnam;
                                            $banknm     = $beneficiarydtls->banknm;
                                            $domtic_ifsc     = $beneficiarydtls->domtic_ifsc;
                                            $emp_fullname = getDtls($con, 'supplier_name', 'prj_supplier', 'id', $beneficiary_nm);
                                        

                                        // // Collect data for Pay API
                                        if (!empty($benecode) && !empty($account_no)) {

                                            $pay_details[] = array(
                                                'main_reqId'      => $main_reqId,
                                                'emp_id'          => $beneficiary_nm,
                                                'req_number'      => $req_number,
                                                'emp_Name'        => $emp_fullname,
                                                'request_for'     => $request_for,
                                                'beneficiaryName' => $emp_fullname,
                                                'requestamount'   => $requestamount,
                                                'account_type'    => $accunt_type,
                                                'benecode'        => $benecode,
                                                'account_number'  => $account_no,
                                                'bank_name'       => $banknm,
                                                'ifsc'            => $domtic_ifsc,
                                                'branch_name'     => $branchnam,
                                                'subtype'         => $subtype,
                                                'finpay_ids'      => $fin_all_pay_ids,
                                            );
                                        }

                                        // print_r($pay_details);

                                       
                                        ?>
                                        <tr style="text-align: center;">
                                            <td><?php echo $req_number; ?></td>
                                            <td><?php echo $request_for; ?></td>
                                            <td><?php echo $requestamount; ?></td>
                                            <td><?php echo $emp_fullname; ?></td>
                                            <td><?php echo $benecode; ?></td>
                                            <!-- <td><?php echo $fin_group_subtype; ?></td> -->
                                            <td><?php echo $accunt_type; ?></td>
                                            <td><?php echo $account_no; ?></td>
                                            <td><?php echo $banknm; ?></td>
                                            <td><?php echo $domtic_ifsc; ?></td>
                                            <td><?php echo $branchnam; ?></td>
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
                    <?php if (empty($benecode)) { ?>

                        <div class="text-center text-danger" style="font-weight:bold">
                            Please Add Benecode !!
                        </div>

                    <?php } elseif (empty($account_no)) { ?>

                        <div class="text-center text-danger" style="font-weight:bold">
                            Please Add Beneficiary Account Details !!
                        </div>

                    <?php } else { ?>

                        <a href="#"
                           class="btn btn-primary my-1"
                           data-toggle="modal"
                           data-target="#paymentopenmodal"
                           onclick='paymentfunction(<?php echo json_encode($pay_details); ?>,
                                                    "<?php echo $orgId; ?>",
                                                    "<?php echo $reqfor; ?>",
                                                    "<?php echo $tablename; ?>",
                                                    event)'>
                            <?php echo $paybutton; ?>
                        </a>

                    <?php } ?>
                </div>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
            <?php

        }
    }