<?php
require_once('../../auth.php');
require_once('../../config.php');
setlocale(LC_MONETARY, 'en_IN');
$history = "-1";
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
require_once '../../new_header.php';
$sessionid = $_SESSION[ERP_SESS_ID];
?>
<?php
if (isset($_GET['id'])) {
    $prid = $_GET['id'];
    $getpr = mysqli_query($con, "SELECT x.payreqdt,x.empcode,x.payreqfor,x.created_on, y.fullname,y.id as empid,z.id AS payid,z.organisation_id,z.bank_payment_sts,z.payreq_status,z.pay_request_id,z.payment_status FROM `fin_payment_request` x JOIN `mstr_emp` y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id Where x.`status`='1' AND x.`id`='$prid'");
    $fthpr = mysqli_fetch_object($getpr);
    $getempcodedtls = mysqli_query($con, "SELECT y.id as empID, y.fullname as name ,x.department_id as dep,x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' UNION (SELECT y.id as empID, y.fullname as name ,x.department_id as dep,x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
    $getempcode = mysqli_fetch_object($getempcodedtls);
    if ($fthpr->organisation_id != '' && $fthpr->organisation_id != '0') {
        $organisation_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $fthpr->organisation_id);
        $bankorg = $fthpr->organisation_id;
    } else {
        if ($fthpr->payreqfor == 'Vendor') {
            $job_order = getDtls($con, 'jobodrnum', 'fin_payment_request_vendor', 'payreq_id', $prid);
            $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $job_order);
            $organisation_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id);
            $bankorg = $organisation_id;
        } elseif ($fthpr->payreqfor == 'Supplier') {
            $po_num = getDtls($con, 'po_num', 'fin_payment_request_supplier', 'payreq_id', $prid);
            $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
            $organisation_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id);
            $bankorg = $organisation_id;
        } else {
            $organisation_name = 'Not Available';
        }
    }
}
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="">View Payment Request Details</h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="list_icon text-right mt-1">
                    <a onclick="window.history.go(-1);"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <!-- /.row -->
        <div class="row">
            <?php if (isset($msg)) {
                echo "<i style=color:#33D15B;>" . "<strong>" . $msg . "</strong>" . "</i>";
            } ?>
            <div class="row" style="margin: auto;">
                <fieldset>
                    <legend>
                        <h5><b style="color: #2bc59b; margin-left: 20px;">Details</b></h5>
                    </legend>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organization Name: </label>
                                <?php echo $organisation_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request Date: </label>
                                <?php echo $fthpr->payreqdt; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request By: </label>
                                <?php echo $fthpr->fullname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Employee Code of Request By: </label>
                                <?php echo $getempcode->empcode ? $getempcode->empcode : "Not Available"; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Payment Request For: </label>
                                <?php echo $fthpr->payreqfor; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Created On: </label>
                                <?php echo $fthpr->created_on; ?>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <!-- Supplier Details -->
                <?php
                if ($fthpr->payreqfor == "Test_supplier") {
                    $preqid = $_GET['id'];
                    $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$preqid'");
                    $fthsplr = mysqli_fetch_object($splrqr);
                ?>
                    <fieldset>
                        <legend>
                            <h5><b style="color: #2bc59b; margin-left: 20px;">Supplier Payment Request Details</b></h5>
                        </legend>
                        <div class="form-row">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Supplier Name: </label>
                                    <?php echo $fthsplr->supplier_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Debit/Credit Balance: </label>
                                    &#x20B9; <?php echo $fthsplr->dcbal; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Credit Limit: </label>
                                    &#x20B9; <?php echo $fthsplr->crlim; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Project Name: </label>
                                    <?php echo $fthsplr->pname; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>PO Number: </label>
                                    <?php echo $fthsplr->po_num; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>PO Date: </label>
                                    <?php echo $fthsplr->podt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>PO Amount: </label>
                                    &#x20B9; <?php echo $fthsplr->poamt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Transportation Amount: </label>
                                    &#x20B9; <?php echo $fthsplr->trnsprtamt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Inspection Amount: </label>
                                    &#x20B9; <?php echo $fthsplr->inspcamt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Message: </label>
                                    <?php echo $fthsplr->reqmsg; ?>
                                </div>
                            </div>
                        </div>
                    </fieldset>


                    <div class="clearfix"></div>
                    <legend>
                        <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
                    </legend>
                    <div class="table-responsive">
                        <!-- Beneficiary Details here-->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Beneficiary Name</th>
                                    <th>Sub Type</th>
                                    <th>Account Type</th>
                                    <th>Account Number</th>
                                    <th>Bank Name</th>
                                    <th>IFSC/SWIFT Code</th>
                                    <th>Branch Name</th>
                                </tr>
                            </thead>
                            <?php

                            $x = $fthsplr->beneficiary_details;

                            $json = unserialize($x);
                            ?>
                            <tbody>
                                <tr>
                                    <td><?php

                                        echo $fthsplr->supplier_name;
                                        ?></td>

                                    <td>
                                        <?php
                                        $sqlr = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='1'");
                                        $reser = mysqli_fetch_object($sqlr);
                                        echo $reser->subtypenm; ?>
                                    </td>
                                    <td><?php
                                        echo $json['acc_type'] ? $json['acc_type'] : 'NOT AVAILABLE';
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo
                                        $json['acc_number'] ? $json['acc_number'] : 'NOT AVAILABLE';
                                        ?>
                                    </td>
                                    <td><?php echo
                                        $json['bnk_name'] ? $json['bnk_name'] : 'NOT AVAILABLE';
                                        ?></td>
                                    <td><?php echo
                                        $json['bnk_ifsc'] ? $json['bnk_ifsc'] : 'NOT AVAILABLE';
                                        ?></td>
                                    <td><?php echo
                                        $json['bnk_brnc'] ? $json['bnk_brnc'] : 'NOT AVAILABLE';
                                        ?></td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                    <!-- Beneficiary Details END -->



                    <div class="clearfix"></div>
                    <div class="table-responsive">
                        <!-- PO Details here-->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl. No.</th>
                                    <th>PO No.</th>
                                    <th>Project</th>
                                    <th>PO Amount</th>
                                    <th>Request Amounts</th>
                                    <th>Paid</th>
                                    <th>Payment Pending</th>
                                    <th>Inprocess Amount</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <?php
                            $po_nm = $fthsplr->po_num;

                            $po_details = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");

                            $i = 1;

                            $alltotal = 0;

                            while ($pr_ftch = mysqli_fetch_object($po_details)) {

                                $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");

                                $fthpnm = mysqli_fetch_object($gtpnm);

                                $inprocessamount = mysqli_query($con, "SELECT SUM(final_req_amt) as sum_pay FROM fin_payment_request_supplier where po_num = '" . $po_nm . "' and `status`='1'");

                                $processamt = mysqli_fetch_object($inprocessamount);

                                $paidamount = mysqli_query($con, "SELECT SUM(pr_paid_amnt) as paid_sum FROM fin_payment_entry_supplier where ponum = '" . $po_nm . "' and `status`='1'");

                                $paidamt = mysqli_fetch_object($paidamount);

                                $poid = $pr_ftch->id;

                            ?>
                                <tbody>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td class="openpomodal" data-toggle="modal" data-target="#poopenmodal" data-poid="<?php echo $poid; ?>" style="color:#0000FF; cursor:pointer; font-size:12px">
                                            <?php echo $po_nm; ?>
                                            <input type="hidden" class="form-control" name="ponum[]" id="prnum<?php echo $i; ?>" value="<?php echo $po_nm; ?>" readonly>
                                        </td>
                                        <td>
                                            <?php
                                            echo $fthpnm->pname;

                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            echo $pr_ftch->total_sum_all;

                                            ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php
                                                    echo $fthsplr->ttl_reqamt;

                                                    ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php if ($paidamt->paid_sum != '') {
                                                        echo $paidamt->paid_sum;
                                                    } else {
                                                        echo "0.00";
                                                    } ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php if ($paidamt->paid_sum != '') {
                                                        echo $processamt->sum_pay - $paidamt->paid_sum;
                                                    } else {
                                                        echo $processamt->sum_pay - '0.00';
                                                    } ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php $process = $processamt->sum_pay - $paidamt->paid_sum;
                                                    echo number_format((float)$process, 2, '.', ''); ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php $balance = $pr_ftch->total_sum_all - $processamt->sum_pay;
                                                    echo number_format((float)$balance, 2, '.', ''); ?>
                                        </td>
                                    </tr>
                                </tbody>
                            <?php $i++;
                                unset($sum_ttl);
                            } ?>
                        </table>
                    </div>
                    <!-- PR Details here-->
                    <fieldset>
                        <div id="prdetails" class="well well-sm" data-toggle="collapse" data-target="#prdetailsdiv">
                            <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px">
                                <i class="fa fa-hand-o-right"></i> Click Here To See PR Details
                            </span>
                        </div>
                        <div id="prdetailsdiv" class="col-lg-12 collapse">
                            <legend>
                                <h6><b style="color: #2bc59b; margin-left: 20px;">PR Details</b></h6>
                            </legend>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-responsive">
                                        <thead>
                                            <tr>
                                                <!-- <th>Sl. No.</th> -->
                                                <th>Request No.</th>
                                                <!-- <th>PR No.</th> -->
                                                <th>Sub Project</th>
                                                <th>BMS</th>
                                                <th>Work Desc (Alias)</th>
                                                <th>PR Amount</th>
                                                <th>Request Amounts</th>
                                                <th>Paid</th>
                                                <th>In Process</th>
                                                <th>Balance</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        //$rqstid = $fthpr->id;
                                        $rqstid = $prid;
                                        $splrid = $fthsplr->id;

                                        $prqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_pr` WHERE `payreq_id`='$rqstid' AND `splr_req_id`='$splrid' AND `po_num`='$po_nm' ");

                                        $a = 1;

                                        while ($fthprs = mysqli_fetch_object($prqr)) {

                                            $inprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as sum_pay FROM fin_payment_request_supplier_pr where po_num = '" . $po_nm . "' and `status`='1'");

                                            $processamt = mysqli_fetch_object($inprocessamount);

                                            $paidamount = mysqli_query($con, "SELECT SUM(paid_amt) as paid_sum FROM fin_payment_request_supplier_pr where po_num = '" . $po_nm . "' and `status`='1'");

                                            $paidamt = mysqli_fetch_object($paidamount);

                                            $singleinprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as sum_singpay FROM fin_payment_request_supplier_pr where po_num = '" . $po_nm . "' AND sreqnum = '" . $fthprs->sreqnum . "' and `status`='1'");

                                            $singleprocessamt = mysqli_fetch_object($singleinprocessamount);

                                        ?>
                                            <tbody>
                                                <tr>
                                                    <!-- <td><?php //echo $a; 
                                                                ?></td> -->
                                                    <td><?php echo $fthprs->sreqnum; ?></td>
                                                    <!-- <td><?php //echo $fthprs->prnum; 
                                                                ?></td> -->
                                                    <td><?php echo $fthprs->subprj; ?></td>
                                                    <td><?php echo $fthprs->bmsnm ? $fthprs->bmsnm : "Not Available"; ?></td>
                                                    <td><?php
                                                        $sub_projectid = mysqli_query($con, "SELECT y.`id` FROM `prj_subproject` y WHERE  y.`spname`='$fthprs->subprj'");

                                                        $spftchd = mysqli_fetch_object($sub_projectid);

                                                        $bms_qry = mysqli_query($con, "SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$fthprs->bmsnm' AND  y.`project_id`='$fthsplr->prjctnm' AND y.`sproject_id` = '$spftchd->id'");

                                                        $bms_ftch = mysqli_fetch_object($bms_qry);

                                                        if (!empty($bms_ftch->alias_name)) {
                                                            echo $bms_ftch->alias_name;
                                                        } else {
                                                            echo "Not Available";
                                                        };

                                                        ?>
                                                    </td>
                                                    <td>&#x20B9; <?php echo $fthprs->pramt; ?></td>
                                                    <td>&#x20B9; <?php echo $fthprs->reqamt; ?></td>
                                                    <td>&#x20B9; <?php echo $fthprs->paid_amt; ?></td>
                                                    <td>&#x20B9;<?php $process = $processamt->sum_pay - $paidamt->paid_sum;
                                                                echo number_format((float)$process, 2, '.', ''); ?></td>
                                                    <td>&#x20B9; <?php $balanc = $fthprs->pramt - $processamt->sum_pay;
                                                                    echo number_format((float)$balanc, 2, '.', ''); ?></td>
                                                </tr>
                                            </tbody>
                                        <?php $a++;
                                        } ?>
                                        <tbody>
                                            <tr>
                                                <th colspan="4">Total: </th>
                                                <th>&#x20B9; <?php echo $fthsplr->total_pramt; ?></th>
                                                <th>&#x20B9; <?php echo $fthsplr->ttl_reqamt; ?></th>
                                                <th> <?php //echo $fthsplr->ttl_paid_amt; 
                                                        ?></th>
                                                <th><?php //echo $fthsplr->ttl_balance; 
                                                    ?></th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <!-- Transport Details here-->
                    <fieldset>
                        <div id="transportdetails" class="well well-sm" data-toggle="collapse" data-target="#transportdetailsdiv">
                            <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px">
                                <i class="fa fa-hand-o-right"></i> Click Here To See Other Details
                            </span>
                        </div>
                        <div id="transportdetailsdiv" class="col-lg-12 collapse">
                            <div class="row">
                                <div class="col-lg-9">
                                    <legend>
                                        <h6><b style="color: #2bc59b; margin-left: 20px;">Other Details</b></h6>
                                    </legend>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-responsive">
                                                <thead>
                                                    <tr>
                                                        <th>Sl No.</th>
                                                        <th>Request No.</th>
                                                        <th>Other Reason</th>
                                                        <th>Request Amount</th>
                                                        <th>Paid Amount</th>
                                                        <th>Balance Amount</th>
                                                    </tr>
                                                </thead>
                                                <?php
                                                $prq_id = $fthpr->id;

                                                $splr_id = $fthsplr->id;



                                                $strqr = mysqli_query($con, "SELECT x.*,y.subtypenm FROM `fin_payment_request_supplier_transport` x, `fin_grouping_subtype` y WHERE x.`trns_rsn`=y.`id` AND x.`payreq_id`='$prq_id' AND x.`splr_req_id`='$splr_id'");

                                                $q = 1;

                                                while ($fchtr = mysqli_fetch_object($strqr)) {

                                                ?>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $q; ?></td>
                                                            <td><?php echo $fchtr->streqnum; ?></td>
                                                            <td><?php echo $fchtr->subtypenm; ?></td>
                                                            <td>&#x20B9; <?php echo $fchtr->trans_req; ?></td>
                                                            <td>&#x20B9;<?php echo 0; //echo $fchtr->trans_req; 
                                                                        ?></td>
                                                            <td>&#x20B9;<?php echo 0; //echo $fchtr->trans_req; 
                                                                        ?></td>
                                                        </tr>
                                                    </tbody>
                                                <?php $q++;
                                                } ?>
                                                <tbody>
                                                    <tr>
                                                        <th colspan="3">Total Transportation Amount: </th>
                                                        <th>&#x20B9; <?php echo $fthsplr->ttl_trns_amt; ?></th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <legend>
                                        <h6><b style="color: #2bc59b; margin-left: 20px;">Final Amount</b></h6>
                                    </legend>
                                    <div class="form-group">
                                        <label>Final Request Amount: </label>
                                        &#x20B9; <?php echo $fthsplr->final_req_amt; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <!-- end details -->
                    <!-- Messages During Supplier Approval -->
                    <?php
                    include 'payment_approval_trail.php';
                    ?>
                    <!-- End of Messages During Supplier Approval -->
                    <!-- Supplier Review Section -->
                    <?php
                    if (!isset($msg)) {
                        if (isset($_GET['id']) && isset($_GET['reqid'])) {
                            $pay_req_id = $_GET['id'];
                            $all_payreq_id = $_GET['reqid'];
                            $gettypes = $_GET['types'];
                            $stage_no = $_GET['stage_no'];
                            $stagedetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_payreq_id'");
                            $gtdtls = mysqli_fetch_object($stagedetails);
                            $url = 'finance/payapproval_supplier.php';
                            $menuid = getMenuById($con, $url);
                            $totalstage = getTotalapprovalstage($con, $menuid);
                            $parallel_stage =  $gtdtls->parallel_stage;
                            $parallel_approver_id =  $gtdtls->parallel_approver_id;
                            $stage = $gtdtls->current_aprvl_stage;
                            $status_ap = $gtdtls->payreq_status;
                            $request_amount = $gtdtls->payreq_amt;
                            $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, '', '', '', '', '', '', '', '', '', $gtdtls->payreq_by_id);
                            $empdtls = explode(',', $action_button_show);
                            if ($status_ap != '4' && in_array($sessionid, $empdtls)) {

                    ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Supplier Review Section</h5>
                                        </center>
                                    </legend>
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                    <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Approve</button>
                                                        <button class="btn btn-info mr-2 approvalbtn" onclick="actionfunction('hold','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Hold</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                            <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)) { ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Supplier Review Section</h5>
                                        </center>
                                    </legend>
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Message</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                    <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Release and Approve</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                    <?php }
                        }
                    } ?>
                    <!-- End of Supplier Review Section -->
                <?php } ?>
                <!-- End of Supplier Details -->
                <!-- Supplier Details -->
                <?php
                if ($fthpr->payreqfor == "Supplier") {
                    $preqid = $_GET['id'];
                    $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$preqid'");
                    $fthsplr = mysqli_fetch_object($splrqr);
                ?>
                    <fieldset>
                        <legend>
                            <h5><b style="color: #2bc59b; margin-left: 20px;">Supplier Payment Request Details</b></h5>
                        </legend>
                        <div class="form-row">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Supplier Name: </label>
                                    <?php echo $fthsplr->supplier_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Debit/Credit Balance: </label>
                                    &#x20B9; <?php echo $fthsplr->dcbal; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Credit Limit: </label>
                                    &#x20B9; <?php echo $fthsplr->crlim; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Project Name: </label>
                                    <?php echo $fthsplr->pname; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>PO Number: </label>
                                    <?php echo $fthsplr->po_num; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>PO Date: </label>
                                    <?php echo $fthsplr->podt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>PO Amount: </label>
                                    &#x20B9; <?php echo $fthsplr->poamt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Transportation Amount: </label>
                                    &#x20B9; <?php echo $fthsplr->trnsprtamt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Inspection Amount: </label>
                                    &#x20B9; <?php echo $fthsplr->inspcamt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Message: </label>
                                    <?php echo $fthsplr->reqmsg; ?>
                                </div>
                            </div>
                        </div>
                    </fieldset>


                    <div class="clearfix"></div>
                    <legend>
                        <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
                    </legend>
                    <div class="table-responsive">
                        <!-- Beneficiary Details here-->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Beneficiary Name</th>
                                    <th>Sub Type</th>
                                    <th>Account Type</th>
                                    <th>Account Number</th>
                                    <th>Bank Name</th>
                                    <th>IFSC/SWIFT Code</th>
                                    <th>Branch Name</th>
                                </tr>
                            </thead>
                            <?php

                            $x = $fthsplr->beneficiary_details;

                            $json = unserialize($x);
                            ?>
                            <tbody>
                                <tr>
                                    <td><?php

                                        echo $fthsplr->supplier_name;
                                        ?></td>

                                    <td>
                                        <?php
                                        $sqlr = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='1'");
                                        $reser = mysqli_fetch_object($sqlr);
                                        echo $reser->subtypenm; ?>
                                    </td>
                                    <td><?php
                                        echo $json['acc_type'] ? $json['acc_type'] : 'NOT AVAILABLE';
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo
                                        $json['acc_number'] ? $json['acc_number'] : 'NOT AVAILABLE';
                                        ?>
                                    </td>
                                    <td><?php echo
                                        $json['bnk_name'] ? $json['bnk_name'] : 'NOT AVAILABLE';
                                        ?></td>
                                    <td><?php echo
                                        $json['bnk_ifsc'] ? $json['bnk_ifsc'] : 'NOT AVAILABLE';
                                        ?></td>
                                    <td><?php echo
                                        $json['bnk_brnc'] ? $json['bnk_brnc'] : 'NOT AVAILABLE';
                                        ?></td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                    <!-- Beneficiary Details END -->



                    <div class="clearfix"></div>
                    <div class="table-responsive">
                        <!-- PO Details here-->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl. No.</th>
                                    <th>PO No.</th>
                                    <th>Project</th>
                                    <th>PO Amount</th>
                                    <th>Request Amounts</th>
                                    <th>Paid</th>
                                    <th>Payment Pending</th>
                                    <th>Inprocess Amount</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <?php
                            $po_nm = $fthsplr->po_num;

                            $po_details = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");

                            $i = 1;

                            $alltotal = 0;

                            while ($pr_ftch = mysqli_fetch_object($po_details)) {

                                $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");

                                $fthpnm = mysqli_fetch_object($gtpnm);

                                $inprocessamount = mysqli_query($con, "SELECT SUM(final_req_amt) as sum_pay FROM fin_payment_request_supplier where po_num = '" . $po_nm . "' and `status`='1'");

                                $processamt = mysqli_fetch_object($inprocessamount);

                                $paidamount = mysqli_query($con, "SELECT SUM(pr_paid_amnt) as paid_sum FROM fin_payment_entry_supplier where ponum = '" . $po_nm . "' and `status`='1'");

                                $paidamt = mysqli_fetch_object($paidamount);

                                $poid = $pr_ftch->id;

                            ?>
                                <tbody>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td class="openpomodal" data-toggle="modal" data-target="#poopenmodal" data-poid="<?php echo $poid; ?>" style="color:#0000FF; cursor:pointer; font-size:12px">
                                            <?php echo $po_nm; ?>
                                            <input type="hidden" class="form-control" name="ponum[]" id="prnum<?php echo $i; ?>" value="<?php echo $po_nm; ?>" readonly>
                                        </td>
                                        <td>
                                            <?php
                                            echo $fthpnm->pname;

                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            echo $pr_ftch->total_sum_all;

                                            ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php
                                                    echo $fthsplr->ttl_reqamt;

                                                    ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php if ($paidamt->paid_sum != '') {
                                                        echo $paidamt->paid_sum;
                                                    } else {
                                                        echo "0.00";
                                                    } ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php if ($paidamt->paid_sum != '') {
                                                        echo $processamt->sum_pay - $paidamt->paid_sum;
                                                    } else {
                                                        echo $processamt->sum_pay - '0.00';
                                                    } ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php $process = $processamt->sum_pay - $paidamt->paid_sum;
                                                    echo number_format((float)$process, 2, '.', ''); ?>
                                        </td>
                                        <td>
                                            &#x20B9;<?php $balance = $pr_ftch->total_sum_all - $processamt->sum_pay;
                                                    echo number_format((float)$balance, 2, '.', ''); ?>
                                        </td>
                                    </tr>
                                </tbody>
                            <?php $i++;
                                unset($sum_ttl);
                            } ?>
                        </table>
                    </div>
                    <!-- PR Details here-->
                    <fieldset>
                        <div id="prdetails" class="well well-sm" data-toggle="collapse" data-target="#prdetailsdiv">
                            <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px">
                                <i class="fa fa-hand-o-right"></i> Click Here To See PR Details
                            </span>
                        </div>
                        <div id="prdetailsdiv" class="col-lg-12 collapse">
                            <legend>
                                <h6><b style="color: #2bc59b; margin-left: 20px;">PR Details</b></h6>
                            </legend>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-responsive">
                                        <thead>
                                            <tr>
                                                <!-- <th>Sl. No.</th> -->
                                                <th>Request No.</th>
                                                <!-- <th>PR No.</th> -->
                                                <th>Sub Project</th>
                                                <th>BMS</th>
                                                <th>Work Desc (Alias)</th>
                                                <th>PR Amount</th>
                                                <th>Request Amounts</th>
                                                <th>Paid</th>
                                                <th>In Process</th>
                                                <th>Balance</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        //$rqstid = $fthpr->id;
                                        $rqstid = $prid;
                                        $splrid = $fthsplr->id;

                                        $prqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_pr` WHERE `payreq_id`='$rqstid' AND `splr_req_id`='$splrid' AND `po_num`='$po_nm' ");

                                        $a = 1;

                                        while ($fthprs = mysqli_fetch_object($prqr)) {

                                            $inprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as sum_pay FROM fin_payment_request_supplier_pr where po_num = '" . $po_nm . "' and `status`='1'");

                                            $processamt = mysqli_fetch_object($inprocessamount);

                                            $paidamount = mysqli_query($con, "SELECT SUM(paid_amt) as paid_sum FROM fin_payment_request_supplier_pr where po_num = '" . $po_nm . "' and `status`='1'");

                                            $paidamt = mysqli_fetch_object($paidamount);

                                            $singleinprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as sum_singpay FROM fin_payment_request_supplier_pr where po_num = '" . $po_nm . "' AND sreqnum = '" . $fthprs->sreqnum . "' and `status`='1'");

                                            $singleprocessamt = mysqli_fetch_object($singleinprocessamount);

                                        ?>
                                            <tbody>
                                                <tr>
                                                    <!-- <td><?php //echo $a; 
                                                                ?></td> -->
                                                    <td><?php echo $fthprs->sreqnum; ?></td>
                                                    <!-- <td><?php //echo $fthprs->prnum; 
                                                                ?></td> -->
                                                    <td><?php echo $fthprs->subprj; ?></td>
                                                    <td><?php echo $fthprs->bmsnm ? $fthprs->bmsnm : "Not Available"; ?></td>
                                                    <td><?php
                                                        $sub_projectid = mysqli_query($con, "SELECT y.`id` FROM `prj_subproject` y WHERE  y.`spname`='$fthprs->subprj'");

                                                        $spftchd = mysqli_fetch_object($sub_projectid);

                                                        $bms_qry = mysqli_query($con, "SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$fthprs->bmsnm' AND  y.`project_id`='$fthsplr->prjctnm' AND y.`sproject_id` = '$spftchd->id'");

                                                        $bms_ftch = mysqli_fetch_object($bms_qry);

                                                        if (!empty($bms_ftch->alias_name)) {
                                                            echo $bms_ftch->alias_name;
                                                        } else {
                                                            echo "Not Available";
                                                        };

                                                        ?>
                                                    </td>
                                                    <td>&#x20B9; <?php echo $fthprs->pramt; ?></td>
                                                    <td>&#x20B9; <?php echo $fthprs->reqamt; ?></td>
                                                    <td>&#x20B9; <?php echo $fthprs->paid_amt; ?></td>
                                                    <td>&#x20B9;<?php $process = $processamt->sum_pay - $paidamt->paid_sum;
                                                                echo number_format((float)$process, 2, '.', ''); ?></td>
                                                    <td>&#x20B9; <?php $balanc = $fthprs->pramt - $processamt->sum_pay;
                                                                    echo number_format((float)$balanc, 2, '.', ''); ?></td>
                                                </tr>
                                            </tbody>
                                        <?php $a++;
                                        } ?>
                                        <tbody>
                                            <tr>
                                                <th colspan="4">Total: </th>
                                                <th>&#x20B9; <?php echo $fthsplr->total_pramt; ?></th>
                                                <th>&#x20B9; <?php echo $fthsplr->ttl_reqamt; ?></th>
                                                <th> <?php //echo $fthsplr->ttl_paid_amt; 
                                                        ?></th>
                                                <th><?php //echo $fthsplr->ttl_balance; 
                                                    ?></th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <!-- Transport Details here-->
                    <fieldset>
                        <div id="transportdetails" class="well well-sm" data-toggle="collapse" data-target="#transportdetailsdiv">
                            <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px">
                                <i class="fa fa-hand-o-right"></i> Click Here To See Other Details
                            </span>
                        </div>
                        <div id="transportdetailsdiv" class="col-lg-12 collapse">
                            <div class="row">
                                <div class="col-lg-9">
                                    <legend>
                                        <h6><b style="color: #2bc59b; margin-left: 20px;">Other Details</b></h6>
                                    </legend>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-responsive">
                                                <thead>
                                                    <tr>
                                                        <th>Sl No.</th>
                                                        <th>Request No.</th>
                                                        <th>Other Reason</th>
                                                        <th>Request Amount</th>
                                                        <th>Paid Amount</th>
                                                        <th>Balance Amount</th>
                                                    </tr>
                                                </thead>
                                                <?php
                                                $prq_id = $fthpr->id;

                                                $splr_id = $fthsplr->id;



                                                $strqr = mysqli_query($con, "SELECT x.*,y.subtypenm FROM `fin_payment_request_supplier_transport` x, `fin_grouping_subtype` y WHERE x.`trns_rsn`=y.`id` AND x.`payreq_id`='$prq_id' AND x.`splr_req_id`='$splr_id'");

                                                $q = 1;

                                                while ($fchtr = mysqli_fetch_object($strqr)) {

                                                ?>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $q; ?></td>
                                                            <td><?php echo $fchtr->streqnum; ?></td>
                                                            <td><?php echo $fchtr->subtypenm; ?></td>
                                                            <td>&#x20B9; <?php echo $fchtr->trans_req; ?></td>
                                                            <td>&#x20B9;<?php echo 0; //echo $fchtr->trans_req; 
                                                                        ?></td>
                                                            <td>&#x20B9;<?php echo 0; //echo $fchtr->trans_req; 
                                                                        ?></td>
                                                        </tr>
                                                    </tbody>
                                                <?php $q++;
                                                } ?>
                                                <tbody>
                                                    <tr>
                                                        <th colspan="3">Total Transportation Amount: </th>
                                                        <th>&#x20B9; <?php echo $fthsplr->ttl_trns_amt; ?></th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <legend>
                                        <h6><b style="color: #2bc59b; margin-left: 20px;">Final Amount</b></h6>
                                    </legend>
                                    <div class="form-group">
                                        <label>Final Request Amount: </label>
                                        &#x20B9; <?php echo $fthsplr->final_req_amt; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <!-- end details -->
                    <!-- Messages During Supplier Approval -->
                    <?php
                    include 'payment_approval_trail.php';
                    ?>
                    <!-- End of Messages During Supplier Approval -->
                    <!-- Supplier Review Section -->
                    <?php
                    if (!isset($msg)) {
                        if (isset($_GET['id']) && isset($_GET['reqid'])) {
                            $pay_req_id = $_GET['id'];
                            $all_payreq_id = $_GET['reqid'];
                            $gettypes = $_GET['types'];
                            $stage_no = $_GET['stage_no'];
                            $stagedetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_payreq_id'");
                            $gtdtls = mysqli_fetch_object($stagedetails);
                            $url = 'finance/payapproval_supplier.php';
                            $menuid = getMenuById($con, $url);
                            $totalstage = getTotalapprovalstage($con, $menuid);
                            $parallel_stage =  $gtdtls->parallel_stage;
                            $parallel_approver_id =  $gtdtls->parallel_approver_id;
                            $stage = $gtdtls->current_aprvl_stage;
                            $status_ap = $gtdtls->payreq_status;
                            $request_amount = $gtdtls->payreq_amt;
                            $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, '', '', '', '', '', '', '', '', '', $gtdtls->payreq_by_id);
                            $empdtls = explode(',', $action_button_show);
                            if ($status_ap != '4' && in_array($sessionid, $empdtls)) {

                    ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Supplier Review Section</h5>
                                        </center>
                                    </legend>
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                    <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Approve</button>
                                                        <button class="btn btn-info mr-2 approvalbtn" onclick="actionfunction('hold','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Hold</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                            <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)) { ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Supplier Review Section</h5>
                                        </center>
                                    </legend>
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Message</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                    <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Release and Approve</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_supplier.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                    <?php }
                        }
                    } ?>
                    <!-- End of Supplier Review Section -->
                <?php } ?>
                <!-- End of Supplier Details -->
                <!-- Vendor Details -->
                <?php
                if ($fthpr->payreqfor == "Vendor") {

                    $prid = $_GET['id'];

                    $getjobordertypeid = mysqli_query($con, "SELECT jobodrnum FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");

                    $joborerid = mysqli_fetch_object($getjobordertypeid); // get job order id from request page

                    $getjoborderdetails = mysqli_query($con, "SELECT joborder_type FROM `prj_joborder_req` WHERE `jon`='$joborerid->jobodrnum'");

                    $joborerdtls = mysqli_fetch_object($getjoborderdetails); // check job order type

                    if ($joborerdtls->joborder_type == '3' || $joborerdtls->joborder_type == '2' || $joborerdtls->joborder_type == '6') {

                        $subbmstable = 'prj_sub_bms_rate';
                    } else {

                        $subbmstable = 'prj_sub_bms';
                    }

                    $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms, u.payreq_dt FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `fin_all_pay_request` u , `prj_vendor` z, `prj_project` a, `prj_subproject` b, `" . $subbmstable . "` c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND u.pay_request_id = x.payreq_id AND y.`bmsid`=c.`id` AND x.`payreq_id`='$prid'");  // #Changed Sree on 18-11-2024

                    $fthvndrs = mysqli_fetch_object($vnqr);
                    $JobOrderNum = $fthvndrs->jobodrnum;
                    $VendorId = $fthvndrs->vendornm;
                    $bmsid = $fthvndrs->bmsid;
                    $subprjid = $fthvndrs->subprjid;
                    $payreq_id = $fthvndrs->payreq_id;
                    $payreq_dt = $fthvndrs->payreq_dt;


                    $joquery = mysqli_query($con, "SELECT a.id FROM `prj_joborder_req` WHERE a.jon ='$JobOrderNum'  ");
                    $JobOrderId = '';
                    $row = mysqli_num_rows($joquery);
                    if ($row > 0) {
                        while ($res = mysqli_fetch_object($joquery)) {
                            $JobOrderId = $res->id;
                        }
                    }

                    // #sree 18-11-2024 (Payment Pending & Paid amount calculation) Start hears      ================== Start Calculation ==========
                    $totalPaidAmount_Vendor = 0;
                    $totalPendingAmount_Vendor = 0;
                    $totalPaidAmount_jo = 0;
                    $totalPendingAmount_jo = 0;
                    $totalPaidAmount_BMS = 0;  // BMS or Sub-prj
                    $totalPendingAmount_BMS = 0; // BMS or Sub-prj

                    //#Vendor Assignment
                    $ttlpaidamountVnd = mysqli_query($con, "SELECT x.id,x.preqnum,x.trnscto,x.payee_nm,x.pay_approval_stat, y.pay_rqst_id,y.vndrnm,y.jobodr_num,y.bmsnm,y.subprjct_nm,y.paid_amnt  FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_vendor y ON (x.id = y.payent_id) WHERE x.trnsc_type LIKE '%Debit%' AND x.pay_approval_stat IN ('0','1','2','3') AND y.vndrnm = '$VendorId' AND y.pay_rqst_id != '$payreq_id'"); //#Sree 18-11-2024   
                    while ($rowAssignTable = mysqli_fetch_object($ttlpaidamountVnd)) {   // Fetching from Payment_entry part (Assignment part) both Vendor & JO
                        $pay_approval_stat = $rowAssignTable->pay_approval_stat; // pay assign appv sts
                        $jobodr_num = $rowAssignTable->jobodr_num; // jo id
                        $bmsnm = $rowAssignTable->bmsnm; // BMS id 
                        $subprjct_nm = $rowAssignTable->subprjct_nm; // sp id
                        $paid_amnt = $rowAssignTable->paid_amnt; // pay assign amount

                        if ($pay_approval_stat == '2') { #Pay Assign Approved
                            $totalPaidAmount_Vendor += $paid_amnt;  // Vendor wise
                            if ($JobOrderId == $jobodr_num) {  // JO wise
                                $totalPaidAmount_jo += $paid_amnt;
                            }
                            if (($bmsid == $bmsnm) && ($subprjid == $subprjct_nm)) { // BMS Wise payment
                                $totalPaidAmount_BMS += $paid_amnt;
                            }
                        } else { #Pay Assign Pending
                            $totalPendingAmount_Vendor += $paid_amnt; // Vendor wise
                            if ($JobOrderId == $jobodr_num) { // JO wise
                                $totalPendingAmount_jo += $paid_amnt;
                            }
                            if (($bmsid == $bmsnm) && ($subprjid == $subprjct_nm)) { // BMS Wise payment
                                $totalPendingAmount_BMS += $paid_amnt;
                            }
                        }
                    }
                    //#Other Assignment
                    $ttlpaidamountOth = mysqli_query($con, "SELECT x.id,x.preqnum,x.trnscto,x.payee_nm,x.pay_approval_stat, y.pay_rqst_id,y.othrhd,y.particlr,y.subproj_id,y.proj_id,y.paid_othr_amt FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_others` y ON (x.id = y.payent_id) WHERE x.trnsc_type LIKE '%Debit%' AND x.pay_approval_stat IN ('0','1','2','3') AND y.othrhd = '2' AND y.particlr = '$VendorId' AND y.pay_rqst_id != '$payreq_id'");

                    while ($rowAssignTable = mysqli_fetch_object($ttlpaidamountVnd)) {   // Fetching from Payment_entry part (Assignment part) both Vendor & JO
                        $pay_approval_stat = $rowAssignTable->pay_approval_stat; // pay assign appv sts
                        $paid_othr_amt = $rowAssignTable->paid_othr_amt; // pay assign amount

                        if ($pay_approval_stat == '2') { #Pay Assign Approved
                            $totalPaidAmount_Vendor += $paid_othr_amt;  // Vendor wise
                        } else { #Pay Assign Pending
                            $totalPendingAmount_Vendor += $paid_othr_amt; // Vendor wise
                        }
                    }

                    $BankingImpPendingAmount_Vendor = 0;
                    $BankingImpPendingAmount_jo = 0;
                    $BankingImpPendingAmount_BMS = 0;

                    //#Vendor Banking Import
                    $sqlBnkimpVendor = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, x.jobodrnum, m.subprjid,m.bmsid FROM fin_all_pay_request f LEFT JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN fin_payment_request_vendor_subprj m ON m.payreqid = f.pay_request_id WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND x.payreq_id !='$payreq_id' AND f.payreq_dt > '2024-01-01' AND x.vendornm = '$VendorId' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a WHERE f.pr_num = a.preqnum ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_vendor b WHERE f.pay_request_id = b.pay_rqst_id ) ");

                    while ($rowbnkImpTablev = mysqli_fetch_object($sqlBnkimpVendor)) {   // Fetching from Payment_entry part (Assignment part) both Vendor & JO
                        $jobodr_num = $rowbnkImpTablev->jobodrnum; // jo id
                        $bmsnm = $rowbnkImpTablev->bmsid; // BMS id 
                        $subprjct_nm = $rowbnkImpTablev->subprjid; // sp id
                        $bnkingImpPending = $rowbnkImpTablev->payreq_amt;

                        $BankingImpPendingAmount_Vendor += $bnkingImpPending;  // Vendor wise
                        if ($JobOrderId == $jobodr_num) {  // JO wise
                            $BankingImpPendingAmount_jo += $bnkingImpPending;
                        }
                        if (($bmsid == $bmsnm) && ($subprjid == $subprjct_nm)) { // BMS Wise payment
                            $BankingImpPendingAmount_BMS += $bnkingImpPending;
                        }
                    }

                    //#Other Banking Import
                    $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt FROM `fin_all_pay_request` a LEFT JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id)  WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND a.payreq_dt > '2024-01-01' AND b.othrhead ='2' AND b.prtclr = '$VendorId' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y WHERE a.pay_request_id = y.pay_rqst_id ) ");

                    while ($rowbnkImpTableO = mysqli_fetch_object($sqlBnkimpOthr)) {   // Fetching from Payment_entry part (Assignment part) both Vendor & JO
                        $bnkingImpPending = $rowbnkImpTableO->payreq_amt;
                        $BankingImpPendingAmount_Vendor += $bnkingImpPending;  // OtherPayment Request wise
                    }


                    $PaymentReqPending_Vendor = 0;
                    $PaymentReqPending_jo = 0;
                    $PaymentReqPending_BMS = 0; // BMS or Sub-prj

                    //#Vendor Payment Request
                    $sqlPayReqVendor = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, x.jobodrnum, m.subprjid,m.bmsid FROM fin_all_pay_request f LEFT JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN fin_payment_request_vendor_subprj m ON m.payreqid = f.pay_request_id WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status IN ('0','2','4','5')  AND x.payreq_id !='$payreq_id'  AND x.vendornm = '$VendorId'  ");

                    while ($rowPayRqTableVnd = mysqli_fetch_object($sqlPayReqVendor)) {   // Fetching from Payment_Request part 
                        $payreq_status = $rowPayRqTableVnd->payreq_status; // jo id
                        $jobodr_num9 = $rowPayRqTableVnd->jobodrnum; // jo id
                        $bmsnm9 = $rowPayRqTableVnd->bmsid; // BMS id 
                        $subprjct_nm9 = $rowPayRqTableVnd->subprjid; // sp id
                        $payreq_amt = $rowPayRqTableVnd->payreq_amt;

                        $PaymentReqPending_Vendor += $payreq_amt;  // Vendor wise
                        if ($JobOrderId == $jobodr_num9) {  // JO wise
                            $PaymentReqPending_jo += $payreq_amt;
                        }
                        if (($bmsid == $bmsnm9) && ($subprjid == $subprjct_nm9)) { // BMS Wise payment
                            $PaymentReqPending_BMS += $payreq_amt;
                        }
                    }

                    //#Other Payment Request
                    $sqlPayReqOther = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt FROM `fin_all_pay_request` a LEFT JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id)  WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND b.othrhead ='2' AND b.prtclr = '$VendorId'  ");

                    while ($rowPayRqTableOth = mysqli_fetch_object($sqlPayReqOther)) {   // Fetching from Payment_Request part 
                        $payreq_status = $rowPayRqTableOth->payreq_status;
                        $payreq_amt = $rowPayRqTableOth->payreq_amt;

                        if ($payreq_status == '1') {
                            $PaymentReqApproved_Vendor += $payreq_amt;  // Vendor wise
                        } else {
                            $PaymentReqPending_Vendor += $payreq_amt;  // Vendor wise
                        }
                    }


                    $Job_InvoiceValue = 0;
                    $VndInvoiceSQl = mysqli_query($con, "SELECT a.id,a.joborder FROM fin_voucher a   WHERE a.status ='1' AND a.vendornm='$VendorId' AND a.joborder ='$JobOrderId'");
                    $sumtot = 0;
                    while ($rslt = mysqli_fetch_object($VndInvoiceSQl)) {
                        $id = $rslt->id;
                        $VendInvDtls = mysqli_query($con, "SELECT SUM(totl) as totl FROM `fin_voucher_details` WHERE `voucher_id` =$id");
                        $rslt2 = mysqli_fetch_object($VendInvDtls);
                        $total = $rslt2->totl;
                        $Job_InvoiceValue += $total;
                    }

                    $VendorCreditLimit = 0;
                    $JobOrderCreditLimit = 0;

                    // Get Active Vendor credit limit on the payment request date.
                    $vndrqr = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr` WHERE `vndr_id`='$VendorId' AND `status`='1' AND `credit_type`='Overalllimt'");

                    if (mysqli_num_rows($vndrqr) > 0) {
                        $currentDate = $payreq_dt; // Assign payment request date directly
                        $selectedRecord = null;

                        while ($fthcrlim = mysqli_fetch_object($vndrqr)) {
                            $fromDate = $fthcrlim->fromdt;
                            $expiryDate = $fthcrlim->todt_Expdt;

                            // Check if the current date falls within the range
                            if ($currentDate >= $fromDate && $currentDate <= $expiryDate) {
                                if ($selectedRecord === null || $fromDate > $selectedRecord->fromdt) {
                                    $selectedRecord = $fthcrlim;
                                }
                            }
                        }

                        if ($selectedRecord !== null) {
                            $VendorCreditLimit = number_format($selectedRecord->vendor_amount, 2, ".", "");
                        } else {
                            $VendorCreditLimit = '0.00';
                        }
                    } else {
                        $VendorCreditLimit = "0.00";
                    }

                    // Get Active JobOrder credit limit on the payment request date.
                    $joCrlimit = mysqli_query($con, " SELECT x.* FROM prj_credit_lmt_vndr x INNER JOIN prj_joborder_req y ON x.jo_no = y.jon WHERE x.credit_type='Joborder'   AND x.status='1'   AND x.vndr_id=$VendorId   AND y.id=$JobOrderId ");

                    if (mysqli_num_rows($joCrlimit) > 0) {
                        $currentDate = $payreq_dt; // Payment request date from database
                        $selectedRecord = null;

                        while ($fthcrlim = mysqli_fetch_object($joCrlimit)) {
                            $fromDate = $fthcrlim->fromdt;
                            $expiryDate = $fthcrlim->todt_Expdt;

                            // Check if the current date is within the valid range
                            if ($currentDate >= $fromDate && $currentDate <= $expiryDate) {
                                if ($selectedRecord === null || $fromDate > $selectedRecord->fromdt) {
                                    $selectedRecord = $fthcrlim;
                                }
                            }
                        }

                        if ($selectedRecord !== null) {
                            $JobOrderCreditLimit = number_format($selectedRecord->gst_amount, 2, ".", "");
                        } else {
                            $JobOrderCreditLimit = '0.00';
                        }
                    } else {
                        $JobOrderCreditLimit = '0.00';
                    }


                    #Final Calculation Except (Excluding present Request) 
                    $OverAllVendor_wise_Paid = $totalPaidAmount_Vendor;  // Total Vendor Wise paid Amount
                    $OverallVendor_wise_Pending = $totalPendingAmount_Vendor + $BankingImpPendingAmount_Vendor + $PaymentReqPending_Vendor;  // Total Pending (Assign_pending + BankingImp_pending + Payment_request_pending)
                    $OverallJobOrder_wise_paid = $totalPaidAmount_jo;  // Total Job order wise Paid Amount
                    $OverallJobOrder_wise_pending = $totalPendingAmount_jo + $BankingImpPendingAmount_jo + $PaymentReqPending_jo; // Total Pending (Assign_pending + BankingImp_pending + Payment_request_pending)
                    $OverallBMS_wise_paid = $totalPaidAmount_BMS; // Total Vendor Wise paid Amount
                    $OverallBMS_wise_pending = $totalPendingAmount_BMS + $BankingImpPendingAmount_BMS + $PaymentReqPending_BMS; // Total Pending (Assign_pending + BankingImp_pending + Payment_request_pending)

                    $dtcrbal = (float)$fthvndrs->dtcrbal; // Cast to float
                    $VendorCreditLimit = (float)$VendorCreditLimit;

                    $OverAllbalance_Vendor = ($dtcrbal + $VendorCreditLimit) - ($OverAllVendor_wise_Paid + $OverallVendor_wise_Pending);

                    $OverAllBalance_Jo = ($JobOrderCreditLimit + $Job_InvoiceValue);
                    if ($OverAllBalance_Jo > $fthvndrs->jobodrval) $OverAllBalance_Jo = $fthvndrs->jobodrval;
                    $OverAllBalance_Jo = ($OverAllBalance_Jo - ($OverallJobOrder_wise_paid + $OverallJobOrder_wise_pending));


                    // #sree 18-11-2024 (Payment Pending & Paid amount calculation) End hears      ================== End Calculation ==========

                ?>
                    <fieldset>
                        <legend>
                            <h5><b style="color: #148c98; margin-left: 20px;">Vendor Payment Request Details</b></h5>
                        </legend>
                        <!-- 18-11-2024 -->
                        <div class="col-lg-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Vendor Name: </label>
                                    <?php echo $fthvndrs->vendor_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Project Name: </label>
                                    <?php echo $fthvndrs->pname; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Debit/Credit Balance: </label>
                                    &#x20B9; <?php echo $fthvndrs->dtcrbal; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Vendor Credit Limit (As on Payment Request Date): </label>
                                    &#x20B9; <?php echo $VendorCreditLimit; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Vendor Wise Amount Paid: </label>
                                    &#x20B9; <?php echo $OverAllVendor_wise_Paid; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Vendor Wise Inprocess Amount: </label>
                                    &#x20B9; <?php echo $OverallVendor_wise_Pending; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Vendor Wise Balance Amount: </label>
                                    &#x20B9; <?php echo $OverallVendor_wise_Pending; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Job Order Number: </label>
                                    <?php echo $fthvndrs->jobodrnum; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Job Order Value: </label>
                                    &#x20B9; <?php echo $fthvndrs->jobodrval; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Jo Wise Invoice Value: </label>
                                    &#x20B9; <?php echo $Job_InvoiceValue; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Job Order Credit Limit (As on Payment Request Date): </label>
                                    &#x20B9; <?php echo $JobOrderCreditLimit; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>JO Wise Paid Amount: </label>
                                    &#x20B9; <?php echo $OverallJobOrder_wise_paid; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>JO Wise Inprocess Amount: </label>
                                    &#x20B9; <?php echo $OverallJobOrder_wise_pending; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>JO Wise Balance Amount: </label>
                                    &#x20B9; <?php echo $OverAllBalance_Jo; ?>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label>Message: </label>
                                    <?php echo $fthvndrs->reqmsg; ?>
                                </div>
                            </div>
                        </div>

                    </fieldset>
                    <div class="clearfix"></div>
                    <legend>
                        <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
                    </legend>
                    <div class="table-responsive">
                        <!-- Beneficiary Details here-->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Beneficiary Name</th>
                                    <th>Sub Type</th>
                                    <th>Account Type</th>
                                    <th>Account Number</th>
                                    <th>Bank Name</th>
                                    <th>IFSC/SWIFT Code</th>
                                    <th>Branch Name</th>
                                </tr>
                            </thead>
                            <?php


                            $x = $fthvndrs->beneficiary_details;
                            $json = unserialize($x);
                            ?>
                            <tbody>
                                <tr>
                                    <td><?php
                                        echo $fthvndrs->vendor_name;

                                        ?></td>

                                    <td>
                                        <?php
                                        $sqlr = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='2'");
                                        $reser = mysqli_fetch_object($sqlr);
                                        echo $reser->subtypenm; ?>
                                    </td>
                                    <td><?php
                                        echo $json['acc_type'] ? $json['acc_type'] : 'NOT AVAILABLE';
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo
                                        $json['acc_number'] ? $json['acc_number'] : 'NOT AVAILABLE';
                                        ?>
                                    </td>
                                    <td><?php echo
                                        $json['bnk_name'] ? $json['bnk_name'] : 'NOT AVAILABLE';
                                        ?></td>
                                    <td><?php echo
                                        $json['bnk_ifsc'] ? $json['bnk_ifsc'] : 'NOT AVAILABLE';
                                        ?></td>
                                    <td><?php echo
                                        $json['bnk_brnc'] ? $json['bnk_brnc'] : 'NOT AVAILABLE';
                                        ?></td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                    <!-- Beneficiary Details END -->
                    <!-- Job Order Details here-->
                    <?php
                    // check job order type

                    $joucqr = mysqli_query($con, "SELECT `joborder_type` FROM `prj_joborder_req` WHERE `jon`='$fthvndrs->jobodrnum'");

                    $fthuc = mysqli_fetch_object($joucqr);

                    $jobordertype = $fthuc->joborder_type;

                    ?>
                    <fieldset>
                        <div class="col-lg-12">
                            <legend>
                                <h6><strong style="color: #36790d;">Job Order Details</strong></h6>
                            </legend>
                            <div class="table-responsive">
                                <table class="table table-bordered table-responsive">
                                    <thead>
                                        <tr>
                                            <th>Job Order No.</th>
                                            <th>Project</th>
                                            <th>JO Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Already In Process</th>
                                            <th>Request Amounts</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        #Sree changed commented this part on 18-11-2024
                                        $fthvndrs->req_amt;
                                        // $requestamount = mysqli_query($con, "SELECT SUM(req_amt) as sum_request FROM fin_payment_request_vendor_subprj subproject INNER JOIN fin_payment_request_vendor vendorrequest ON vendorrequest.id = subproject.vndr_req_id where  vendorrequest.jobodrnum = '" . $fthvndrs->jobodrnum . "' AND vendorrequest.status = '1'");
                                        // $requestamt = mysqli_fetch_object($requestamount);

                                        // $ttlpaidamount = mysqli_query($con, "SELECT SUM(amt_paid) as amt_paid FROM fin_payment_request_vendor_subprj subproject INNER JOIN fin_payment_request_vendor vendorrequest ON vendorrequest.id = subproject.vndr_req_id where vendorrequest.jobodrnum = '" . $fthvndrs->jobodrnum . "'AND vendorrequest.status = '1'");          // Commented this as wrong data showing #sree

                                        // $tpaidamt = mysqli_fetch_object($ttlpaidamount);
                                        // $tpaidvalue = $tpaidamt->amt_paid;

                                        // $balance = $fthvndrs->jobodrval - $requestamt->sum_request;
                                        ?>
                                        <tr>
                                            <td class="openjobordermodal" data-toggle="modal" data-target="#joborderopenmodal" data-jobid="<?php echo $fthvndrs->jobodrnum; ?>" style="color:#0000FF; cursor:pointer; font-size:14px;font-weight: 900;">
                                                <?php echo $fthvndrs->jobodrnum; ?>
                                            </td>
                                            <td> <?php echo $fthvndrs->pname; ?> </td>
                                            <td> &#x20B9; <?php echo $fthvndrs->jobodrval; ?> </td>
                                            <td> &#x20B9; <?php echo  $OverallJobOrder_wise_paid; ?> </td>
                                            <td> &#x20B9; <?php echo  $OverallJobOrder_wise_pending; ?> </td>
                                            <td style="color:blue;">&#x20B9; <?php echo $fthvndrs->req_amt; ?></td>
                                            <td>&#x20B9; <?php echo $OverAllBalance_Jo; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                    <!-- Sub Project Details here-->
                    <fieldset>
                        <div class="col-lg-12">
                            <legend>
                                <h6><strong style="color: #36790d;">Sub Project Details</strong></h6>
                            </legend>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Sub Project</th>
                                            <th>BMS</th>
                                            <th>Work Desc (Alias)</th>
                                            <th>Value</th>
                                            <th>Alredy Inprocess Amount</th>
                                            <th>Paid</th>
                                            <th>Request Amount</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $bmsid = $fthvndrs->bmsid;

                                        $subprjid = $fthvndrs->subprjid;

                                        #Sree 18-11-2024

                                        // $inprocessamount = mysqli_query($con, "SELECT SUM(req_amt) as sum_request FROM fin_payment_request_vendor_subprj subproject INNER JOIN fin_payment_request_vendor vendorrequest ON vendorrequest.id = subproject.vndr_req_id where subprjid = '" . $subprjid . "' AND bmsid = '" . $bmsid . "' AND jobodrnum = '" . $fthvndrs->jobodrnum . "' AND vendorrequest.status = '1'");
                                        // $processamt = mysqli_fetch_object($inprocessamount);

                                        // $paidamount = mysqli_query($con, "SELECT SUM(amt_paid) as amt_paid FROM fin_payment_request_vendor_subprj subproject INNER JOIN fin_payment_request_vendor vendorrequest ON vendorrequest.id = subproject.vndr_req_id where subprjid = '" . $subprjid . "' AND bmsid = '" . $bmsid . "' AND jobodrnum = '" . $fthvndrs->jobodrnum . "' AND vendorrequest.status = '1'");
                                        // $paidamt = mysqli_fetch_object($paidamount);

                                        // $paidvalue = $paidamt->amt_paid;
                                        // $processamnt = $processamt->sum_request;

                                        $paidvalue = $OverallBMS_wise_paid;
                                        $processamnt = $OverallBMS_wise_pending;

                                        $totalamt = $fthvndrs->subprj_val;

                                        $balance = $fthvndrs->subprj_val - ($paidvalue + $processamnt);

                                        ?>
                                        <tr>
                                            <td><?php echo $fthvndrs->spname; ?></td>
                                            <td><?php echo $fthvndrs->sub_bms; ?></td>
                                            <td><?php echo $fthvndrs->work_desc; ?></td>
                                            <td>&#x20B9; <?php echo $fthvndrs->subprj_val; ?></td>
                                            <td>&#x20B9; <?php echo $processamnt; ?></td>
                                            <td>&#x20B9; <?php echo $paidvalue; ?></td>
                                            <td style="color:blue;">&#x20B9; <?php echo  $fthvndrs->req_amt; ?></td>
                                            <td>&#x20B9; <?php echo $balance; ?></td>
                                        </tr>
                                        <?php
                                        $prid = $fthpr->id;

                                        $statqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='$prid'");

                                        $getstat = mysqli_fetch_object($statqr);

                                        if ($getstat->payreq_status == 3) {

                                        ?>
                                            <tr>
                                                <th colspan="5">TDS Deduction</th>
                                                <td><?php echo $fthvndrs->tds_cent; ?> &#37;</td>
                                                <td>&#x20B9; <?php echo $fthvndrs->tds_val; ?></td>
                                            </tr>
                                            <tr>
                                                <th colspan="6">Final Payable Amount</th>
                                                <td>&#x20B9; <?php echo $fthvndrs->payable_amt; ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </fieldset>
                    <!-- Messages During Approval -->
                    <?php
                    include 'payment_approval_trail.php';
                    ?>
                    <!-- End of Messages During Approval -->
                    <!-- Vendor Review Section -->
                    <?php
                    if (!isset($msg)) {
                        if (isset($_GET['id']) && isset($_GET['reqid'])) {
                            $pay_req_id = $_GET['id'];
                            $all_payreq_id = $_GET['reqid'];
                            $gettypes = $_GET['types'];
                            $stage_no = $_GET['stage_no'];
                            $stagedetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='" . $all_payreq_id . "'");
                            $gtdtls = mysqli_fetch_object($stagedetails);
                            $url = 'finance/payapproval_vendor.php';
                            $menuid = getMenuById($con, $url);
                            $totalstage = getTotalapprovalstage($con, $menuid);
                            $parallel_stage =  $gtdtls->parallel_stage;
                            $parallel_approver_id =  $gtdtls->parallel_approver_id;
                            $stage = $gtdtls->current_aprvl_stage;
                            $status_ap = $gtdtls->payreq_status;
                            $request_amount = $gtdtls->payreq_amt;
                            $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, '', '', '', '', '', '', '', '', '', $gtdtls->payreq_by_id);
                            $empdtls = explode(',', $action_button_show);
                            if ($status_ap != '4' && in_array($sessionid, $empdtls)) {
                    ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Vendor Review Section </h5>
                                        </center>
                                    </legend>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <?php if ($laststage == $stage) { ?>
                                                <div class="col-lg-3">
                                                    <div class="form-group">
                                                        <label>Sub-Project Value</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="spval" id="spval" onkeyup="calculation()" value="<?php echo $fthvndrs->subprj_val; ?>" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Request Amount</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="reqamt" id="reqamt" onkeyup="calculation()" value="<?php echo $fthvndrs->req_amt; ?>" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>TDS Deduction</label>
                                                        <div class="input-group">
                                                            <input type="number" name="tds_cent" id="tds_cent" class="form-control" onkeyup="calculation()" placeholder="9.99" autocomplete="off" required>
                                                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>TDS Value</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="tds_val" id="tds_val" placeholder="Total TDS Value" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="form-group">
                                                        <label>Final Payable Amount</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="payable_amt" id="payable_amt" placeholder="Final Payable Amount" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                    <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                </div>
                                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                            </div>
                                            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                <div style="float: right;">
                                                    <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','Vendor','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_vendor.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Approve</button>
                                                    <button class="btn btn-info mr-2 approvalbtn" onclick="actionfunction('hold','Vendor','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_vendor.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Hold</button>
                                                    <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Vendor','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_vendor.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)) { ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Vendor Review Section</h5>
                                        </center>
                                    </legend>
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Message</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                    <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','Vendor','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_vendor.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Release and Approve</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Vendor','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_vendor.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                    <?php }
                        }
                    } ?>
                    <!-- End of Vendor Review Section -->
                <?php } ?>
                <!-- End of Vendor Details -->
                <!-- Start of Transporter Details -->
                <?php
                if ($fthpr->payreqfor == "Transporter") {
                    $pr_id = $_GET['id'];
                    $all_payreq_id = $_GET['reqid'];
                    //$tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$pr_id'");
                    $tnsprtqr = mysqli_query($con, "SELECT x.*,y.*,z.* FROM fin_payment_request x JOIN fin_all_pay_request y ON x.id = y.pay_request_id JOIN fin_payment_request_transporter z ON x.id = z.payreq_id where x.id = '" . $pr_id . "'");
                    $fthtrns = mysqli_fetch_object($tnsprtqr);
                    $transport_name = getDtls($con, 'transport_name', 'prj_transport', 'id', $fthtrns->trnsprtnm);
                    $project_name = getDtls($con, 'pname', 'prj_project', 'id', $fthtrns->prjid);
                    $subproject_name = getDtls($con, 'spname', 'prj_subproject', 'id', $fthtrns->subprj_id);
                    $subbms = getDtls($con, 'sub_bms', 'prj_sub_bms', 'id', $fthtrns->bms_id);

                ?>
                    <fieldset>
                        <legend>
                            <h5><b style="color: #148c98; margin-left: 20px;">Transporter Payment Request Details</b></h5>
                        </legend>
                        <div class="col-lg-12">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Transporter Name: </label>
                                    <?php echo $transport_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Credit Limit: </label>
                                    &#x20B9; <?php echo $fthtrns->cr_lmt; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Debit/Credit Balance: </label>
                                    &#x20B9; <?php echo $fthtrns->dt_cr_bal; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Project Name: </label>
                                    <?php echo $project_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Sub Project Name: </label>
                                    <?php echo $subproject_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Billing Milestone: </label>
                                    <?php echo $subbms; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>PO Number: </label>
                                    <?php echo $fthtrns->po_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Place From: </label>
                                    <?php echo $fthtrns->plc_from; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Place To: </label>
                                    <?php echo $fthtrns->place_to; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Distance: </label>
                                    <?php echo $fthtrns->distance . " km"; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Material: </label>
                                    <?php echo $fthtrns->material; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Material Weight: </label>
                                    <?php echo $fthtrns->mat_weight . " kg"; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Service Type: </label>
                                    <?php echo $fthtrns->srvc_typ; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Lorry Model: </label>
                                    <?php echo $fthtrns->lorry_model; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Dala Type: </label>
                                    <?php echo $fthtrns->dala_type; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Carrying Capacity: </label>
                                    <?php echo $fthtrns->carry_cap . " kg"; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Total Amount: </label>
                                    &#x20B9; <?php echo $fthtrns->amount; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Rate Per KM: </label>
                                    &#x20B9; <?php echo $fthtrns->rate_per_km; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Rate Per KG: </label>
                                    &#x20B9; <?php echo $fthtrns->rate_per_kg; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Advance Percentage: </label>
                                    <?php echo $fthtrns->adv_cent; ?> &#37;
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Advance Amount: </label>
                                    &#x20B9; <?php echo $fthtrns->adv_amnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Final Amount: </label>
                                    &#x20B9; <?php echo $fthtrns->final_amnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Request Amount: </label>
                                    &#x20B9; <?php echo $fthtrns->rqst_amnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label>Message: </label>
                                    <?php echo $fthtrns->reqmsg; ?>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <div class="clearfix"></div>
                    <legend>
                        <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
                    </legend>
                    <div class="table-responsive">
                        <!-- Beneficiary Details here-->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Beneficiary Name</th>
                                    <th>Sub Type</th>
                                    <th>Account Type</th>
                                    <th>Account Number</th>
                                    <th>Bank Name</th>
                                    <th>IFSC/SWIFT Code</th>
                                    <th>Branch Name</th>
                                </tr>
                            </thead>
                            <?php


                            $x = $fthtrns->beneficiary_details;
                            $json = unserialize($x);
                            ?>
                            <tbody>
                                <tr>
                                    <td>
                                        <?php echo $transport_name; ?>
                                    </td>

                                    <td>
                                        <?php
                                        $sqlr = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='3'");
                                        $reser = mysqli_fetch_object($sqlr);
                                        echo $reser->subtypenm; ?>
                                    </td>
                                    <td><?php
                                        echo $json['acc_type'] ? $json['acc_type'] : 'NOT AVAILABLE';
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo
                                        $json['acc_number'] ? $json['acc_number'] : 'NOT AVAILABLE';
                                        ?>
                                    </td>
                                    <td><?php echo
                                        $json['bnk_name'] ? $json['bnk_name'] : 'NOT AVAILABLE';
                                        ?></td>
                                    <td><?php echo
                                        $json['bnk_ifsc'] ? $json['bnk_ifsc'] : 'NOT AVAILABLE';
                                        ?></td>
                                    <td><?php echo
                                        $json['bnk_brnc'] ? $json['bnk_brnc'] : 'NOT AVAILABLE';
                                        ?></td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                    <!-- Beneficiary Details END -->
                    <!-- Messages During Transporter Approval -->
                    <?php
                    include 'payment_approval_trail.php';
                    ?>
                    <!-- End of Messages During Transporter Approval -->
                    <!-- Transporter Review Section -->
                    <?php
                    if (!isset($msg)) {
                        if (isset($_GET['id']) && isset($_GET['reqid'])) {
                            $pay_req_id = $_GET['id'];
                            $all_payreq_id = $_GET['reqid'];
                            $gettypes = $_GET['types'];
                            $stage_no = $_GET['stage_no'];
                            $stagedetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_payreq_id'");
                            $gtdtls = mysqli_fetch_object($stagedetails);
                            $url = 'finance/payapproval_transporter.php';
                            $menuid = getMenuById($con, $url);
                            $parallel_stage =  $gtdtls->parallel_stage;
                            $parallel_approver_id =  $gtdtls->parallel_approver_id;
                            $stage = $gtdtls->current_aprvl_stage;
                            $status_ap = $gtdtls->payreq_status;
                            $request_amount = $gtdtls->payreq_amt;
                            $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, '', '', '', $request_amount);
                            $empdtls = explode(',', $action_button_show);
                            if ($status_ap != '4' && in_array($sessionid, $empdtls)) { ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Transporter Review Section</h5>
                                        </center>
                                    </legend>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                    <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                </div>
                                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                            </div>
                                            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                <div style="float: right;">
                                                    <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','Transporter','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_transporter.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Approve</button>
                                                    <button class="btn btn-info mr-2 approvalbtn" onclick="actionfunction('hold','Transporter','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_transporter.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Hold</button>
                                                    <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Transporter','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_transporter.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)) { ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Transporter Review Section</h5>
                                        </center>
                                    </legend>
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="holdobjmsg">Message</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                    <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','Transporter','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_transporter.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Release and Approve</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Transporter','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_transporter.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                    <?php }
                        }
                    } ?>
                    <!-- End of Transporter Review Section -->
                <?php } ?>
                <!-- End of Transporter Details -->
                <!-- Start of GST Details -->
                <?php
                if ($fthpr->payreqfor == "GST") {

                    $payrq = $_GET['id'];

                    $gstqr = mysqli_query($con, "SELECT x.*, y.organisation, z.sname FROM `fin_payment_request_gst` x, `prj_organisation` y, `prj_state` z WHERE x.`orgnstn`=y.`id` AND x.`statenm`=z.`id` AND x.`payreq_id`='$payrq'");

                    $fthgst = mysqli_fetch_object($gstqr);

                ?>
                    <fieldset>
                        <legend>
                            <h5><b style="color: #148c98; margin-left: 20px;">GST Payment Request Details</b></h5>
                        </legend>
                        <div class="col-lg-12">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Organisation: </label>
                                    <?php echo $fthgst->organisation; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Creditor Name: </label>
                                    <?php echo "Goods and Service Tax of India"; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>State: </label>
                                    <?php echo $fthgst->sname; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>GSTIN No: </label>
                                    <?php echo $fthgst->gstin; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Request Amount: </label>
                                    &#x20B9; <?php echo $fthgst->amnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label>Message: </label>
                                    <?php echo $fthgst->reqmsg; ?>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <!-- Messages During GST Approval -->
                    <?php
                    include 'payment_approval_trail.php';
                    ?>
                    <!-- End of Messages During GST Approval -->
                    <!-- GST Review Section -->
                    <?php
                    if (!isset($msg)) {
                        if (isset($_GET['id']) && isset($_GET['reqid'])) {
                            $pay_req_id = $_GET['id'];
                            $all_payreq_id = $_GET['reqid'];
                            $gettypes = $_GET['types'];
                            $stage_no = $_GET['stage_no'];
                            $stagedetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_payreq_id'");
                            $gtdtls = mysqli_fetch_object($stagedetails);
                            $url = 'finance/payapproval_gst.php';
                            $menuid = getMenuById($con, $url);
                            $totalstage = getTotalapprovalstage($con, $menuid);
                            $parallel_stage =  $gtdtls->parallel_stage;
                            $parallel_approver_id =  $gtdtls->parallel_approver_id;
                            $stage = $gtdtls->stage_no;
                            $status_ap = $gtdtls->payreq_status;
                            $request_amount = $gtdtls->payreq_amt;
                            $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, '', '', '', $request_amount);
                            $empdtls = explode(',', $action_button_show);
                            if ($status_ap != '4' && in_array($sessionid, $empdtls)) {

                    ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">GST Review Section</h5>
                                        </center>
                                    </legend>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                    <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                </div>
                                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                            </div>
                                            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                <div style="float: right;">
                                                    <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','GST','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_gst.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Approve</button>

                                                    <button class="btn btn-primary mr-2 approvalbtn" onclick="actionfunction('hold','<?php echo $dtls->nxt_aprvl_stage; ?>','<?php echo $dtls->total_aprv_stage; ?>','GST','<?php echo $prq; ?>','<?php echo $pay_req_id; ?>','payapproval_gst.php','<?php echo $gettypes; ?>','')">Hold</button>
                                                    <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','<?php echo $dtls->nxt_aprvl_stage; ?>','<?php echo $dtls->total_aprv_stage; ?>','GST','<?php echo $prq; ?>','<?php echo $pay_req_id; ?>','payapproval_gst.php','<?php echo $gettypes; ?>','')">Reject</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)) {  ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">GST Review Section</h5>
                                        </center>
                                    </legend>
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="holdobjmsg">Message</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                    <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','<?php echo $dtls->nxt_aprvl_stage; ?>','<?php echo $dtls->total_aprv_stage; ?>','GST','<?php echo $prq; ?>','<?php echo $pay_req_id; ?>','payapproval_gst.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Release & Approve</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','<?php echo $dtls->nxt_aprvl_stage; ?>','<?php echo $dtls->total_aprv_stage; ?>','GST','<?php echo $prq; ?>','<?php echo $pay_req_id; ?>','payapproval_gst.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Reject</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                    <?php }
                        }
                    } ?>
                    <!-- End of GST Review Section -->
                <?php } ?>
                <!-- End of GST Details -->
                <!-- Start of Withdraw Details -->
                <?php
                if ($fthpr->payreqfor == "Withdraw") {

                    $pay_rq = $_GET['id'];

                    $wdqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_request_withdraw` x, `mstr_emp` y WHERE x.`drwrnm`=y.`id` AND x.`payreq_id`='$pay_rq'");

                    $fthwdr = mysqli_fetch_object($wdqr);

                ?>
                    <fieldset>
                        <legend>
                            <h5><b style="color: #148c98; margin-left: 20px;">Withdraw Payment Request Details</b></h5>
                        </legend>
                        <div class="col-lg-12">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Name: </label>
                                    <?php echo $fthwdr->fullname; ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <label>Request Amount: </label>
                                    &#x20B9; <?php echo $fthwdr->req_amnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <label>Message: </label>
                                    <?php echo $fthwdr->reqmsg; ?>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <!-- Messages During Withdraw Approval -->
                    <?php
                    $rqid = $_GET['id'];
                    $review_qr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqid'");
                    if (mysqli_num_rows($review_qr) > 0) {

                    ?>
                        <fieldset>
                            <legend>
                                <h5><b style="color: #bf5306; margin-left: 20px;">Messages/Instructions During Approval</b></h5>
                            </legend>
                            <div class="col-lg-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Approval Stage</th>
                                                <th>Approved By</th>
                                                <th>Message/Instructions</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php }
                                    while ($gt_rvw = mysqli_fetch_object($review_qr)) {
                                        $approveTime = $gt_rvw->created_on;
                                        $newapproveTime = date('h:i A', strtotime($approveTime));
                                        $newdate = date('Y:m:d', strtotime($approveTime));
                                        ?>
                                            <tr>
                                                <td><?php echo $gt_rvw->reqaprvstg; ?></td>
                                                <td><?php echo $gt_rvw->fullname; ?></td>
                                                <td><?php echo $gt_rvw->reqaprvlmsg; ?></td>
                                                <td><?php echo $newdate; ?></td>
                                                <td><?php echo $newapproveTime; ?></td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </fieldset>
                        <!-- End of Messages During Withdraw Approval -->
                        <!-- Withdraw Review Section -->
                        <?php
                        if (!isset($msg)) {

                            if (isset($_GET['id']) && isset($_GET['reqid'])) {
                                $pay_req_id = $_GET['id'];
                                $p_rq = $_GET['reqid'];
                                $gettypes = $_GET['types'];
                                $stage_no = $_GET['stage_no'];
                                $d_qr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$p_rq'");

                                if (mysqli_num_rows($d_qr) > 0) {

                                    $all_dtls = mysqli_fetch_object($d_qr);

                                    if (($all_dtls->total_aprv_stage != $all_dtls->current_aprvl_stage) && ($all_dtls->payreq_status == '0' || $all_dtls->payreq_status == '2')) {

                        ?>
                                        <div class="col-lg-12">
                                            <legend>
                                                <center>
                                                    <h5 style="font-weight: bolder; color: #bf5306;">Withdraw Review Section</h5>
                                                </center>
                                            </legend>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                            <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                        </div>
                                                        <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                    </div>
                                                    <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                        <div style="float: right;">
                                                            <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','<?php echo $all_dtls->nxt_aprvl_stage; ?>','<?php echo $all_dtls->total_aprv_stage; ?>','Withdraw','<?php echo $p_rq; ?>','<?php echo $pay_req_id; ?>','payapproval_withdraw.php','<?php echo $gettypes; ?>','')">Approve</button>
                                                            <button class="btn btn-primary mr-2 approvalbtn" onclick="actionfunction('hold','<?php echo $all_dtls->nxt_aprvl_stage; ?>','<?php echo $all_dtls->total_aprv_stage; ?>','Withdraw','<?php echo $p_rq; ?>','<?php echo $pay_req_id; ?>','payapproval_withdraw.php','<?php echo $gettypes; ?>','')">Hold</button>
                                                            <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','<?php echo $all_dtls->nxt_aprvl_stage; ?>','<?php echo $all_dtls->total_aprv_stage; ?>','Withdraw','<?php echo $p_rq; ?>','<?php echo $pay_req_id; ?>','payapproval_withdraw.php','<?php echo $gettypes; ?>','')">Reject</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } else if (($all_dtls->total_aprv_stage != $all_dtls->current_aprvl_stage) && ($all_dtls->payreq_status == '4' || $all_dtls->payreq_status == '5')) { ?>
                                        <div class="col-lg-12">
                                            <legend>
                                                <center>
                                                    <h5 style="font-weight: bolder; color: #bf5306;">Withdraw Review Section</h5>
                                                </center>
                                            </legend>
                                            <fieldset>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-12">
                                                            <div class="form-group">
                                                                <label for="holdobjmsg">Message</label>
                                                                <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                            </div>
                                                            <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                        </div>
                                                        <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                            <div style="float: right;">
                                                                <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','<?php echo $all_dtls->nxt_aprvl_stage; ?>','<?php echo $all_dtls->total_aprv_stage; ?>','Withdraw','<?php echo $p_rq; ?>','<?php echo $pay_req_id; ?>','payapproval_withdraw.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Release & Approve</button>
                                                                <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','<?php echo $all_dtls->nxt_aprvl_stage; ?>','<?php echo $all_dtls->total_aprv_stage; ?>','Withdraw','<?php echo $p_rq; ?>','<?php echo $pay_req_id; ?>','payapproval_withdraw.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Reject</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </div>
                        <?php }
                                }
                            }
                        } ?>
                        <!-- End of Withdraw Review Section -->
                    <?php } ?>
                    <!-- End of Withdraw Details -->
                    <!-- Start of Collection Details -->
                    <?php
                    if ($fthpr->payreqfor == "Collection") {

                        $pyrq = $_GET['id'];

                        $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$pyrq'");

                        $fthcln = mysqli_fetch_object($clnqr);

                    ?>
                        <fieldset>
                            <legend>
                                <h5><b style="color: #148c98; margin-left: 20px;">Collection Payment Request Details</b></h5>
                            </legend>
                            <div class="col-lg-12">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label>Debtor Type: </label>
                                        <?php echo $fthcln->subtypenm; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label>Client Name: </label>
                                        <?php echo $fthcln->companynm; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label>Debit/Credit Balanace: </label>
                                        &#x20B9; <?php echo $fthcln->crdtbal; ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label>Request Amount: </label>
                                        &#x20B9; <?php echo $fthcln->rqst_amnt; ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label>Message: </label>
                                        <?php echo $fthcln->reqmsg; ?>
                                    </div>
                                </div>
                            </div>
                        </fieldset>




                        <div class="clearfix"></div>
                        <legend>
                            <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
                        </legend>
                        <div class="table-responsive">
                            <!-- Beneficiary Details here-->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Beneficiary Name</th>
                                        <th>Sub Type</th>
                                        <th>Account Type</th>
                                        <th>Account Number</th>
                                        <th>Bank Name</th>
                                        <th>IFSC/SWIFT Code</th>
                                        <th>Branch Name</th>
                                    </tr>
                                </thead>
                                <?php


                                $x = $fthcln->beneficiary_details;
                                $json = unserialize($x);
                                ?>
                                <tbody>
                                    <tr>
                                        <td>
                                            <?php echo $fthcln->companynm; ?>
                                        </td>

                                        <td>
                                            <?php
                                            $sqlr = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$fthcln->dbtr_typ'");
                                            $reser = mysqli_fetch_object($sqlr);
                                            echo $reser->subtypenm; ?>
                                        </td>
                                        <td><?php
                                            echo $json['acc_type'] ? $json['acc_type'] : 'NOT AVAILABLE';
                                            ?>
                                        </td>
                                        <td>
                                            <?php echo
                                            $json['acc_number'] ? $json['acc_number'] : 'NOT AVAILABLE';
                                            ?>
                                        </td>
                                        <td><?php echo
                                            $json['bnk_name'] ? $json['bnk_name'] : 'NOT AVAILABLE';
                                            ?></td>
                                        <td><?php echo
                                            $json['bnk_ifsc'] ? $json['bnk_ifsc'] : 'NOT AVAILABLE';
                                            ?></td>
                                        <td><?php echo
                                            $json['bnk_brnc'] ? $json['bnk_brnc'] : 'NOT AVAILABLE';
                                            ?></td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        <!-- Beneficiary Details END -->
                        <!-- Messages During Approval -->
                        <?php
                        include 'payment_approval_trail.php';
                        ?>
                        <!-- End of Messages During Approval -->
                        <!-- Collection Review Section -->
                        <?php
                        if (!isset($msg)) {
                            if (isset($_GET['id']) && isset($_GET['reqid'])) {
                                $pay_req_id = $_GET['id'];
                                $prqid = $_GET['reqid'];
                                $gettypes = $_GET['types'];
                                $stage_no = $_GET['stage_no'];
                                $rqstqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$prqid'");
                                if (mysqli_num_rows($rqstqr) > 0) {
                                    $req_dtls = mysqli_fetch_object($rqstqr);
                                    if (($req_dtls->total_aprv_stage != $req_dtls->current_aprvl_stage) && ($req_dtls->payreq_status == '0' || $req_dtls->payreq_status == '2')) {
                        ?>
                                        <div class="col-lg-12">
                                            <legend>
                                                <center>
                                                    <h5 style="font-weight: bolder; color: #bf5306;">Collection Review Section</h5>
                                                </center>
                                            </legend>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                            <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                        </div>
                                                        <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                    </div>
                                                    <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                        <div style="float: right;">
                                                            <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','<?php echo $req_dtls->nxt_aprvl_stage; ?>','<?php echo $req_dtls->total_aprv_stage; ?>','Collection','<?php echo $prqid; ?>','<?php echo $pay_req_id; ?>','payapproval_collection.php','<?php echo $gettypes; ?>','')">Approve</button>
                                                            <button class="btn btn-primary mr-2 approvalbtn" onclick="actionfunction('hold','<?php echo $req_dtls->nxt_aprvl_stage; ?>','<?php echo $req_dtls->total_aprv_stage; ?>','Collection','<?php echo $prqid; ?>','<?php echo $pay_req_id; ?>','payapproval_collection.php','<?php echo $gettypes; ?>','')">Hold</button>
                                                            <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','<?php echo $req_dtls->nxt_aprvl_stage; ?>','<?php echo $req_dtls->total_aprv_stage; ?>','Collection','<?php echo $prqid; ?>','<?php echo $pay_req_id; ?>','payapproval_collection.php','<?php echo $gettypes; ?>','')">Reject</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } else if (($req_dtls->total_aprv_stage != $req_dtls->current_aprvl_stage) && ($req_dtls->payreq_status == '4' || $req_dtls->payreq_status == '5')) { ?>
                                        <div class="col-lg-12">
                                            <legend>
                                                <center>
                                                    <h5 style="font-weight: bolder; color: #bf5306;">Collection Review Section</h5>
                                                </center>
                                            </legend>
                                            <fieldset>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-12">
                                                            <div class="form-group">
                                                                <label for="holdobjmsg">Message</label>
                                                                <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                            </div>
                                                            <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                        </div>
                                                        <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                            <div style="float: right;">
                                                                <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','<?php echo $req_dtls->nxt_aprvl_stage; ?>','<?php echo $req_dtls->total_aprv_stage; ?>','Collection','<?php echo $prqid; ?>','<?php echo $pay_req_id; ?>','payapproval_collection.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Release & Approve</button>
                                                                <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','<?php echo $req_dtls->nxt_aprvl_stage; ?>','<?php echo $req_dtls->total_aprv_stage; ?>','Collection','<?php echo $prqid; ?>','<?php echo $pay_req_id; ?>','payapproval_collection.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Reject</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </div>
                        <?php }
                                }
                            }
                        } ?>
                        <!-- End of Collection Review Section -->
                    <?php } ?>
                    <!-- End of Collection Details -->
                    <!-- Start of Rent Details -->
                    <?php
                    if ($fthpr->payreqfor == "Rent") {

                        $pyrq = $_GET['id'];

                        $rnt_qry = mysqli_query($con, "SELECT x.*,y.`organisation` FROM `fin_payment_request_rent` x,`prj_organisation` y WHERE x.`org_id`=y.`id` AND x.`payreq_id`='$pyrq' AND x.`status`='1'");

                        $ftch_rnt = mysqli_fetch_object($rnt_qry);

                    ?>
                        <fieldset>
                            <legend>
                                <h5><b style="color: #148c98; margin-left: 20px;">Rent Payment Request Details</b></h5>
                            </legend>
                            <div class="col-md-12 row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Organisation: </label>
                                        <?php echo $ftch_rnt->organisation; ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Year: </label>
                                        <?php echo $ftch_rnt->year; ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Payment Month: </label>
                                        <?php
                                        $mnth = $ftch_rnt->month;

                                        if ($mnth == '01') {

                                            $mn_nm = 'Janaury';
                                        } else if ($mnth == '02') {

                                            $mn_nm = 'February';
                                        } else if ($mnth == '03') {

                                            $mn_nm = 'March';
                                        } else if ($mnth == '04') {

                                            $mn_nm = 'April';
                                        } else if ($mnth == '05') {

                                            $mn_nm = 'May';
                                        } else if ($mnth == '06') {

                                            $mn_nm = 'June';
                                        } else if ($mnth == '07') {

                                            $mn_nm = 'July';
                                        } else if ($mnth == '08') {

                                            $mn_nm = 'August';
                                        } else if ($mnth == '09') {

                                            $mn_nm = 'September';
                                        } else if ($mnth == '10') {

                                            $mn_nm = 'October';
                                        } else if ($mnth == '11') {

                                            $mn_nm = 'November';
                                        } else if ($mnth == '12') {

                                            $mn_nm = 'December';
                                        }

                                        echo $mn_nm;

                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Payment For Month: </label>
                                        <?php
                                        $mnth = $ftch_rnt->month;

                                        if ($mnth == '01') {
                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '02') {

                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '03') {

                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '04') {

                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '05') {
                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '06') {
                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '07') {
                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '08') {
                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '09') {
                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '10') {
                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '11') {
                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        } else if ($mnth == '12') {
                                            $currentMonth = date("F", mktime(0, 0, 0, $mnth, 10));
                                            $premnth = Date('F', strtotime($currentMonth . " last month"));
                                        }

                                        echo $premnth;

                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Type: </label>
                                        <?php echo $ftch_rnt->type; ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label32q>Purpose: </label>
                                        <?php echo $ftch_rnt->purpose; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 row">
                                <table class="table table-bordered table-responsive">
                                    <thead>
                                        <tr>
                                            <th>Sl. No.</th>
                                            <th>Rent Request Number</th>
                                            <th>Rent Code</th>
                                            <th>Payment Date</th>
                                            <th>Client</th>
                                            <th>Project</th>
                                            <th>Sub Project</th>
                                            <th>Place</th>
                                            <th>Amount</th>
                                            <th>Payment Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        /* old code

                                    $dtls_qry =mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname` FROM `fin_payment_request_rent_details` x,`prj_project` y,`prj_subproject` z WHERE x.`p_id`=y.`id` AND x.`sp_id`=z.`id` AND x.`payreq_id`='$pyrq' ");*/
                                    if(isset($_GET['rnt_id'])){
                                        $dtls_qry = mysqli_query($con, "SELECT x.*,y.`pname`,z.`spname`,a.`year`,a.`month` FROM `fin_payment_request_rent_details` x,`prj_project` y,`prj_subproject` z,`fin_payment_request_rent` a WHERE x.`p_id`=y.`id` AND x.`sp_id`=z.`id` AND x.`payreq_id`='$pyrq' AND x.id = ".$_GET['rnt_id']." AND a.`payreq_id`='$pyrq' ");
                                    }else{
                                        $dtls_qry = mysqli_query($con, "SELECT x.*,y.`pname`,z.`spname`,a.`year`,a.`month` FROM `fin_payment_request_rent_details` x,`prj_project` y,`prj_subproject` z,`fin_payment_request_rent` a WHERE x.`p_id`=y.`id` AND x.`sp_id`=z.`id` AND x.`payreq_id`='$pyrq' AND a.`payreq_id`='$pyrq' ");
                                    }
                                        $i = 1;

                                        while ($rn_f = mysqli_fetch_object($dtls_qry)) {

                                            $ownerdetaisl = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE id = " . $rn_f->client);

                                            $ownerdet = mysqli_fetch_object($ownerdetaisl);
                                            $rentdetaisl = mysqli_query($con, "SELECT * FROM `rent_entry_details` WHERE rent_code = '" . $rn_f->rnt_code . "'");

                                            $rentdet = mysqli_fetch_object($rentdetaisl);

                                            $paydate = $rentdet->pymnt_dt;

                                            $paydate = explode("-", $paydate);

                                            $paymentdate = $paydate[2] . "-" . $rn_f->month . "-" . $rn_f->year;
                                            $rnt_req_num = $rn_f->rnt_rqst_num;
                                            $rate = $rn_f->rate;
                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $rn_f->rnt_rqst_num; ?></td>
                                                <td><?php echo $rn_f->rnt_code; ?></td>
                                                <td><?php echo $paymentdate; ?></td>
                                                <td><?php echo $ownerdet->companynm; ?></td>
                                                <td><?php echo $rn_f->pname; ?></td>
                                                <td><?php echo $rn_f->spname; ?></td>
                                                <td><?php echo $rentdet->rent_place; ?></td>
                                                <td><?php echo $rn_f->rate; ?></td>
                                                <td>
                                                    <?php
                                                      if($rn_f->payment_status == '0'){
                                                        $pay_status = 'Not Paid';
                                                      }else if($rn_f->payment_status == '1'){
                                                        $pay_status = 'Offline';
                                                      }else if($rn_f->payment_status == '2'){
                                                        $pay_status = 'Online';
                                                      }else{
                                                        $pay_status = 'Not Available';
                                                      }
                                                      echo $pay_status;
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php $i++;
                                        } ?>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td><b>Total Amount :</b></td>
                                            <td>
                                            <?php 
                                                if(isset($_GET['rnt_id'])){
                                                echo $rate; 
                                                }else{
                                                echo $ftch_rnt->ttl_rate;  
                                                }
                                            ?>
                                            </td>
                                            
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                        <!-- Messages During Approval -->
                        <?php
                        include 'payment_approval_trail.php';
                        ?>
                        <!-- End of Messages During Approval -->
                        <?php
                        if (!isset($msg)) {
                            if (isset($_GET['id']) && isset($_GET['reqid'])) {
                                $pay_req_id = $_GET['id'];
                                $all_payreq_id = $_GET['reqid'];
                                $gettypes = $_GET['types'];
                                $stage_no = $_GET['stage_no'];
                                $stagedetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_payreq_id'");
                                $gtdtls = mysqli_fetch_object($stagedetails);
                                $url = 'finance/payapproval_rent.php';
                                $menuid = getMenuById($con, $url);
                                $totalstage = getTotalapprovalstage($con, $menuid);
                                $parallel_stage =  $gtdtls->parallel_stage;
                                $parallel_approver_id =  $gtdtls->parallel_approver_id;
                                $stage = $gtdtls->current_aprvl_stage;
                                $status_ap = $gtdtls->payreq_status;
                                $request_amount = $gtdtls->payreq_amt;
                                $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, '', '', '', '', '', '', '', '', '', $gtdtls->payreq_by_id);
                                $empdtls = explode(',', $action_button_show);
                                if ($status_ap != '4' && in_array($sessionid, $empdtls)) {

                        ?>
                                    <div class="col-lg-12">
                                        <legend>
                                            <center>
                                                <h5 style="font-weight: bolder; color: #bf5306;">Rent Review Section</h5>
                                            </center>
                                        </legend>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                    <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','Rent','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_rent.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Approve</button>
                                                        <button class="btn btn-info mr-2 approvalbtn" onclick="actionfunction('hold','Rent','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_rent.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Hold</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Rent','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_rent.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)) { ?>
                                    <div class="col-lg-12">
                                        <legend>
                                            <center>
                                                <h5 style="font-weight: bolder; color: #bf5306;">Rent Review Section</h5>
                                            </center>
                                        </legend>
                                        <fieldset>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="holdobjmsg">Message</label>
                                                            <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                        </div>
                                                        <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                    </div>
                                                    <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                        <div style="float: right;">
                                                            <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','<?php echo $rntreq_dtls->nxt_aprvl_stage; ?>','<?php echo $rntreq_dtls->total_aprv_stage; ?>','Rent','<?php echo $prqid; ?>','<?php echo $pay_req_id; ?>','payapproval_rent.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Release & Approve</button>
                                                            <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','<?php echo $rntreq_dtls->nxt_aprvl_stage; ?>','<?php echo $rntreq_dtls->total_aprv_stage; ?>','Rent','<?php echo $prqid; ?>','<?php echo $pay_req_id; ?>','payapproval_rent.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Reject</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <<?php }
                                }
                            } ?>
                                        <?php } ?>
                                        <!-- End of Rent Details -->
                                        <!-- Start of Charity Details -->
                                        <?php
                                        if ($fthpr->payreqfor == "charity") {


                                        ?>
                                            <div class="tab-content" style="margin:10px;">
                                                <!--------------------------------------All tabs table --start--------------------------------------------------------------->
                                                <div class="tab-pane fade in active" id="all" class="panel panel-success">
                                                    <div class="tab-pane fade in active" id="all">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped" id="my_request_table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Sl No</th>
                                                                        <th>Date</th>
                                                                        <th>Name</th>
                                                                        <th>Location</th>
                                                                        <th>Charity Type</th>
                                                                        <th>Charity Amount</th>
                                                                        <th>Paytime Amount</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="all_data_show_new">
                                                                    <?php
                                                                    $result = mysqli_query($con, "SELECT DISTINCT y.*,x.amount as newamount FROM fin_payment_request_charity x , fin_charity_details y WHERE x.org_id = y.creditor_id AND x.payreq_id = $fthpr->id;");



                                                                    $i = 1;

                                                                    while ($fetch = mysqli_fetch_object($result)) {

                                                                    ?>
                                                                        <tr>
                                                                            <td><?php echo $i; ?></td>
                                                                            <td><?php
                                                                                $new_date_created_on = date('d-m-Y g:i A', strtotime($fetch->created_on));
                                                                                echo $new_date_created_on ?>
                                                                            </td>
                                                                            <td>
                                                                                <?php
                                                                                $t_data = mysqli_query($con, "SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $fetch->creditor_id");

                                                                                $fetct_cre = mysqli_fetch_object($t_data);

                                                                                echo $fetct_cre->companynm; ?>
                                                                            </td>
                                                                            <td><?php echo $fetct_cre->bilattn ?></td>
                                                                            <td>
                                                                                <?php if (($fetch->charity_type) == 1) {
                                                                                    echo "Regular Charity";
                                                                                } else if (($fetch->charity_type) == 2) {
                                                                                    echo "Irregular Charity";
                                                                                } ?>
                                                                            </td>
                                                                            <td><?php echo $fetch->amount ?></td>
                                                                            <td><?php echo $fetch->newamount ?></td>
                                                                        </tr>
                                                                    <?php $i++;
                                                                    } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <!-- /.table-responsive -->
                                                    </div>
                                                </div>
                                                <!------------------------All tabs table --end----------------->
                                            </div>
                                            <fieldset>
                                                <?php
                                                $orgn = mysqli_query($con, "SELECT * FROM fin_all_pay_request WHERE pay_request_id = $fthpr->id;");

                                                $roworg = mysqli_fetch_object($orgn)


                                                ?>
                                                <div class="row col-md-12">
                                                    <div class="col-md-8">
                                                        <div class="form-group">
                                                            <label>Remarks: </label>
                                                            <?php echo $roworg->remarks; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Total Amount: </label>
                                                            <?php echo $roworg->payreq_amt; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>


                                            <!-- Charity Review Section -->
                                            <?php
                                            if (!isset($msg)) {
                                                if (isset($_GET['id']) && isset($_GET['reqid'])) {
                                                    $pr_id = $_GET['id'];
                                                    $all_preq_id = $_GET['reqid'];
                                                    $gettypes = $_GET['types'];
                                                    $stage_no = $_GET['stage_no'];
                                                    $dtls_qr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_preq_id'");
                                                    if (mysqli_num_rows($dtls_qr) > 0) {
                                                        $get_dtls = mysqli_fetch_object($dtls_qr);
                                                        if (($get_dtls->total_aprv_stage != $get_dtls->current_aprvl_stage) && ($get_dtls->payreq_status == '0' || $get_dtls->payreq_status == '2')) {

                                            ?>
                                                            <div class="col-lg-12">
                                                                <legend>
                                                                    <center>
                                                                        <h5 style="font-weight: bolder; color: #bf5306;">Charity Review Section</h5>
                                                                    </center>
                                                                </legend>
                                                                <div class="row">
                                                                    <div class="col-lg-12">
                                                                        <div class="col-lg-12">
                                                                            <div class="form-group">
                                                                                <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                                                <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                                            </div>
                                                                            <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                                        </div>
                                                                        <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                                            <div style="float: right;">
                                                                                <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','<?php echo $get_dtls->nxt_aprvl_stage; ?>','<?php echo $get_dtls->total_aprv_stage; ?>','charity','<?php echo $all_preq_id; ?>','<?php echo $pr_id; ?>','payapproval_charity.php','<?php echo $gettypes; ?>','')">Approve</button>
                                                                                <button class="btn btn-primary mr-2 approvalbtn" onclick="actionfunction('hold','<?php echo $get_dtls->nxt_aprvl_stage; ?>','<?php echo $get_dtls->total_aprv_stage; ?>','charity','<?php echo $all_preq_id; ?>','<?php echo $pr_id; ?>','payapproval_charity.php','<?php echo $gettypes; ?>','')">Hold</button>
                                                                                <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','<?php echo $get_dtls->nxt_aprvl_stage; ?>','<?php echo $get_dtls->total_aprv_stage; ?>','charity','<?php echo $all_preq_id; ?>','<?php echo $pr_id; ?>','payapproval_charity.php','<?php echo $gettypes; ?>','')">Reject</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php } else if (($get_dtls->total_aprv_stage != $get_dtls->current_aprvl_stage) && ($get_dtls->payreq_status == '4' || $get_dtls->payreq_status == '5')) { ?>
                                                            <div class="col-lg-12">
                                                                <legend>
                                                                    <center>
                                                                        <h5 style="font-weight: bolder; color: #bf5306;">Transporter Review Section</h5>
                                                                    </center>
                                                                </legend>
                                                                <fieldset>
                                                                    <div class="row">
                                                                        <div class="col-lg-12">
                                                                            <div class="col-lg-12">
                                                                                <div class="form-group">
                                                                                    <label for="holdobjmsg">Message</label>
                                                                                    <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                                                </div>
                                                                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                                            </div>
                                                                            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                                                <div style="float: right;">

                                                                                    <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','<?php echo $get_dtls->nxt_aprvl_stage; ?>','<?php echo $get_dtls->total_aprv_stage; ?>','charity','<?php echo $all_preq_id; ?>','<?php echo $pr_id; ?>','payapproval_charity.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Release & Approve</button>
                                                                                    <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','<?php echo $get_dtls->nxt_aprvl_stage; ?>','<?php echo $get_dtls->total_aprv_stage; ?>','charity','<?php echo $all_preq_id; ?>','<?php echo $pr_id; ?>','payapproval_charity.php','<?php echo $gettypes; ?>','<?php echo $stage_no; ?>')">Reject</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                            <?php }
                                                    }
                                                }
                                            } ?>
                                            <!-- End of Charity Review Section -->


                                        <?php } ?>
                                        <!-- END of Charity Details -->
                                        <!-- Start of Others Details -->
                                        <?php
                                        if ($fthpr->payreqfor == "Others") {

                                            $pay_rq = $_GET['id'];

                                            $othrqr = mysqli_query($con, "SELECT x.*, y.subtypenm FROM `fin_payment_request_others` x, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id` AND x.`payreq_id`='$pay_rq'");

                                            $fthothr = mysqli_fetch_object($othrqr);

                                        ?>
                                            <div class="bg-org">
                                                <fieldset>
                                                    <legend>
                                                        <h5><b style="color: #148c98; margin-left: 20px;">Others Payment Request Details</b></h5>
                                                    </legend>

                                                    <!-- <div class="form-row mt-1">
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                   <div class="form-group">
                                                      <label>Head: </label>
                                                      <?php echo $fthothr->subtypenm; ?>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                   <div class="form-group">
                                                      <label>Payment to be Credit to: </label>
                                                      <?php
                                                        if ($fthothr->prtclr != 0) {
                                                            $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                                            $res = mysqli_fetch_object($sql);
                                                            $lnkwith = $res->lnkwith;
                                                            $col_nm = $res->col_nm;
                                                            $prclrid = $fthothr->prtclr;
                                                            $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                                                            $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                            echo $fthprtclr->$col_nm;
                                                        } else {
                                                            echo "NA";
                                                        }
                                                        ?>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                   <div class="form-group">
                                                      <label>Request Amount: </label>
                                                      &#x20B9; <?php echo $fthothr->reqst_amt; ?>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                   <div class="form-group">
                                                      <label>Project Name: </label>
                                                      <?php
                                                        $gtprtclr = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE `id`='" . $fthothr->prjid . "'");
                                                        $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                        echo $fthprtclr->pname;
                                                        ?>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                   <div class="form-group">
                                                      <label>Sub project Name: </label>
                                                      <?php
                                                        $gtprtclr = mysqli_query($con, "SELECT `spname` FROM prj_subproject WHERE `id`='" . $fthothr->subprj_id . "'");
                                                        $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                        echo $fthprtclr->spname;
                                                        ?>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                   <div class="form-group">
                                                      <label for="customer_id">Responsible Person : </label>
                                                      <?php $resid = $fthothr->res_person;
                                                        $resname = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='" . $resid . "'");
                                                        $ro = mysqli_fetch_object($resname);
                                                        echo $ro->fullname;
                                                        ?>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                   <div class="form-group">
                                                      <label for="po_date">PFR Completion Time : </label>
                                                      <?php
                                                        $datefomat = getDateFormat($con);
                                                        $dts = date($datefomat, strtotime($fthothr->pfr_comp_time));
                                                        ?>
                                                   </div>
                                                </div>
                                                <div class="col-lg-8 col-md-6 col-sm-12 col-xs-12">
                                                   <div class="form-group">
                                                      <label>Message/Remarks: </label>
                                                      <?php echo $fthothr->reqmsg; ?>
                                                   </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                   <label for="Product">Images: </label><br>
                                                   
                                                      <?php
                                                        $paths = explode(",", $fthothr->attachments);
                                                        foreach ($paths as $path) {
                                                            $path = trim($path);
                                                            if (!empty($path)) {
                                                                echo '<div class="form-group mb-0" style="display: inline-block;"><img src="' . $path . '" class="thumbnail" alt="Image" onclick="openImage(\'' . $path . '\')" width="150" class="thumbnail" height="100"></div>';
                                                            }
                                                        }
                                                        ?>
                                                   
                                                </div>
                                             </div> -->
                                                    <div class="form-row mt-1">
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label>Head: </label>
                                                                <?php echo (!empty($fthothr->subtypenm)) ? $fthothr->subtypenm : 'Not Available'; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label>Payment to be Credit to: </label>
                                                                <?php
                                                                if ($fthothr->prtclr != 0) {
                                                                    $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$fthothr->othrhead'");
                                                                    $res = mysqli_fetch_object($sql);
                                                                    $lnkwith = $res->lnkwith;
                                                                    $col_nm = $res->col_nm;
                                                                    $prclrid = $fthothr->prtclr;
                                                                    $gtprtclr = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$prclrid'");
                                                                    $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                                    echo $fthprtclr->$col_nm;
                                                                } else {
                                                                    echo "Not Available";
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label>Request Amount: </label>
                                                                <?php echo !empty($fthothr->reqst_amt) ? '&#x20B9; ' . $fthothr->reqst_amt : 'Not Available'; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label>Project Name: </label>
                                                                <?php
                                                                $gtprtclr = mysqli_query($con, "SELECT pname FROM prj_project WHERE id='" . $fthothr->prjid . "'");
                                                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                                echo !empty($fthprtclr->pname) ? $fthprtclr->pname : 'Not Available';
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label>Sub project Name: </label>
                                                                <?php
                                                                $gtprtclr = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id='" . $fthothr->subprj_id . "'");
                                                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                                echo !empty($fthprtclr->spname) ? $fthprtclr->spname : 'Not Available';
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="customer_id">Responsible Person : </label>
                                                                <?php
                                                                $resid = $fthothr->res_person;
                                                                $resname = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='" . $resid . "'");
                                                                $ro = mysqli_fetch_object($resname);
                                                                echo !empty($ro->fullname) ? $ro->fullname : 'Not Available';
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="po_date">PFR Completion Time : </label>
                                                                <?php echo !empty($fthothr->pfr_comp_time) ? $fthothr->pfr_comp_time : 'Not Available'; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-8 col-md-6 col-sm-12 col-xs-12">
                                                            <div class="form-group">
                                                                <label>Message/Remarks: </label>
                                                                <?php echo !empty($fthothr->reqmsg) ? $fthothr->reqmsg : 'Not Available'; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                            <label for="Product">Attachments: </label><br>
                                                            <?php
                                                            $paths = explode(",", $fthothr->attachments);
                                                            $images = array();
                                                            $pdfs = array();
                                                            $otherDocs = array();

                                                            foreach ($paths as $path) {
                                                                $path = trim($path);
                                                                if (!empty($path)) {
                                                                    $fileInfo = pathinfo($path);
                                                                    $extension = strtolower($fileInfo['extension']);

                                                                    // Check if it's an image file (jpeg, jpg, png, gif)
                                                                    if (in_array($extension, array('jpeg', 'jpg', 'png', 'gif'))) {
                                                                        $images[] = $path;
                                                                    } elseif (in_array($extension, array('pdf'))) {
                                                                        $pdfs[] = $path;
                                                                    } elseif (in_array($extension, array('xls', 'xlsx', 'doc', 'docx'))) {
                                                                        $otherDocs[] = $path;
                                                                    }
                                                                }
                                                            }

                                                            // Display images in one line  sreedhar
                                                            echo '<div class="form-group" style="display: flex;">';
                                                            foreach ($images as $path) {
                                                                echo '<div class="m-0" style="height:100px;width:150px" id="imgDiv">';
                                                                echo '<img src="' . $path . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100">';
                                                                echo '</div>';
                                                            }
                                                            echo '</div>';

                                                            // Display PDFs and other documents with a label in a separate line
                                                            if (!empty($pdfs) || !empty($otherDocs)) {
                                                                echo '<div class="">';
                                                                if (!empty($pdfs)) {
                                                                    echo '<label for="pdfLabel">PDF: </label><br>';
                                                                    foreach ($pdfs as $path) {
                                                                        echo '<a href="' . $path . '" target="_blank" style="color:blue">' . basename($path) . '</a><br>';
                                                                    }
                                                                }
                                                                if (!empty($otherDocs)) {
                                                                    echo '<label for="otherDocsLabel">Other Documents: </label><br>';
                                                                    foreach ($otherDocs as $path) {
                                                                        echo '<a href="' . $path . '" target="_blank" style="color:blue">' . basename($path) . '</a><br>';
                                                                    }
                                                                }
                                                                echo '</div>';
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                                <div class="clearfix"></div>
                                                <legend>
                                                    <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
                                                </legend>
                                                <div class="table-responsive">
                                                    <!-- Beneficiary Details here-->
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Beneficiary Name</th>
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
                                                            $x = $fthothr->beneficiary_details;
                                                            $json = unserialize($x);
                                                            ?>
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <?php
                                                                    if ($fthothr->prtclr != 0) {

                                                                        $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                                                        $res = mysqli_fetch_object($sql);
                                                                        $lnkwith = $res->lnkwith;
                                                                        $col_nm = $res->col_nm;
                                                                        $prclrid = $fthothr->prtclr;
                                                                        $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                                                                        $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                                        echo $fthprtclr->$col_nm;
                                                                    } else {

                                                                        echo "NA";
                                                                    }

                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $sqlr = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                                                    $reser = mysqli_fetch_object($sqlr);
                                                                    echo $reser->subtypenm; ?>
                                                                </td>
                                                                <td><?php
                                                                    echo $json['acc_type'] ? $json['acc_type'] : 'NOT AVAILABLE';
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo
                                                                    $json['acc_number'] ? $json['acc_number'] : 'NOT AVAILABLE';
                                                                    ?>
                                                                </td>
                                                                <td><?php echo
                                                                    $json['bnk_name'] ? $json['bnk_name'] : 'NOT AVAILABLE';
                                                                    ?></td>
                                                                <td><?php echo
                                                                    $json['bnk_ifsc'] ? $json['bnk_ifsc'] : 'NOT AVAILABLE';
                                                                    ?></td>
                                                                <td><?php echo
                                                                    $json['bnk_brnc'] ? $json['bnk_brnc'] : 'NOT AVAILABLE';
                                                                    ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- Messages During Others Approval -->
                                                <?php
                                                include 'payment_approval_trail.php';
                                                ?>
                                                <!-- End of Messages During Supplier Approval -->
                                                <!-- Others Review Section -->
                                                <?php
                                                if (!isset($msg)) {
                                                    if (isset($_GET['id']) && isset($_GET['reqid'])) {
                                                        $pay_req_id = $_GET['id'];
                                                        $all_payreq_id = $_GET['reqid'];
                                                        $gettypes = $_GET['types'];
                                                        $stage_no = $_GET['stage_no'];
                                                        $stagedetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_payreq_id'");
                                                        $gtdtls = mysqli_fetch_object($stagedetails);
                                                        $url = 'finance/payapproval_others.php';
                                                        $menuid = getMenuById($con, $url);
                                                        $totalstage = getTotalapprovalstage($con, $menuid);
                                                        $parallel_stage =  $gtdtls->parallel_stage;
                                                        $parallel_approver_id =  $gtdtls->parallel_approver_id;
                                                        $stage = $gtdtls->current_aprvl_stage;
                                                        $status_ap = $gtdtls->payreq_status;
                                                        $request_amount = $gtdtls->payreq_amt;
                                                        $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, '', '', '', '', '', '', '', '', '', $gtdtls->payreq_by_id);
                                                        $empdtls = explode(',', $action_button_show);

                                                        if ($status_ap != '4' && in_array($sessionid, $empdtls)) {

                                                ?>
                                                            <div class="col-lg-12">
                                                                <legend>
                                                                    <center>
                                                                        <h5 style="font-weight: bolder; color: #bf5306;">Others Review Section</h5>
                                                                    </center>
                                                                </legend>
                                                                <div class="row">
                                                                    <div class="col-lg-12">
                                                                        <div class="col-lg-12">
                                                                            <div class="form-group">
                                                                                <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                                                <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                                            </div>
                                                                            <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                                        </div>
                                                                        <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                                            <div style="float: right;">
                                                                                <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('approved','Others','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_others.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Approve</button>
                                                                                <button class="btn btn-info mr-2 approvalbtn" onclick="actionfunction('hold','Others','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_others.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Hold</button>
                                                                                <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Others','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_others.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php } else if ($status_ap == '4') { ?>
                                                            <div class="col-lg-12">
                                                                <legend>
                                                                    <center>
                                                                        <h5 style="font-weight: bolder; color: #bf5306;">Others Review Section<?php echo $status_ap; ?></h5>
                                                                    </center>
                                                                </legend>
                                                                <fieldset>
                                                                    <div class="row">
                                                                        <div class="col-lg-12">
                                                                            <div class="col-lg-12">
                                                                                <div class="form-group">
                                                                                    <label for="holdobjmsg">Message</label>
                                                                                    <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                                                </div>
                                                                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                                                                            </div>
                                                                            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                                                <div style="float: right;">
                                                                                    <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('release','Others','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_others.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Release and Approve</button>
                                                                                    <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('reject','Others','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','payapproval_others.php','<?php echo $gettypes; ?>','<?php echo $stage; ?>','<?php echo $parallel_stage; ?>','<?php echo $parallel_approver_id; ?>','<?php echo $menuid ?>')">Reject</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                <?php }
                                                    }
                                                } ?>
                                                <!-- End of Others Review Section -->
                                            </div>
                                        <?php } ?>
                                        <!-- End of Others Details -->
            </div>
            <!-- payment part -->
            <?php
            $pay_req_id = $_GET['id'];
            if ($fthpr->payreqfor == "Supplier") {
                $tablename = 'fin_payment_request_supplier';
                $feildname = 'payreq_id';
            } elseif ($fthpr->payreqfor == "Vendor") {
                $tablename = 'fin_payment_request_vendor';
                $feildname = 'payreq_id';
            }

            $getbeneficiaryde = mysqli_query($con, "SELECT * FROM " . $tablename . " WHERE `" . $feildname . "`='" . $pay_req_id . "'");
            $getbene_details = mysqli_fetch_object($getbeneficiaryde);
            if ($_SESSION['ERP_SESS_ID'] == '43' && $_GET['types'] == 'online_payments') {
                $beneficiadtls = $getbene_details->beneficiary_details;
                $beneficiary = unserialize($beneficiadtls);
                if ((!empty($fthsplr->supplier_name)) && (!empty($beneficiary['acc_number'])) && (!empty($beneficiary['bnk_ifsc'])) && $fthsplr->ttl_reqamt > 0) {
            ?>
                    <a class="btn btn-primary" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $prid; ?>','<?php echo $fthsplr->supplier_name; ?>','<?php echo $fthsplr->ttl_reqamt; ?>','<?php echo $beneficiary['acc_number']; ?>','<?php echo $beneficiary['bnk_ifsc']; ?>','<?php echo $beneficiary['bnk_name']; ?>','<?php echo $beneficiary['bnk_brnc']; ?>')" style="cursor:pointer; font-size:12px">Pay Now</a>
                <?php } else { ?>
                    <a class="btn btn-primary" data-toggle="modal" data-target="#paymentalertmodal" onclick="alertfunction()">Pay </a>
            <?php }
            } ?>
            <!-- payment part -->
            <!-- //Body Ends Here -->
            <!-- Banking Approval starts -->
            <input type="hidden" name="" id="apprvid" value="<?php echo $sessionid; ?>">
            <!--<input type="hidden" name="" id="payment_req_id" value="<?php echo $fthpr->payid; ?>">-->
            <input type="hidden" name="" id="payment_req_id" value="<?php echo $_GET['id']; ?>">
            <?php
            $sql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM `fin_payment_reqst_aprv` WHERE id='1'");
            $fetchqapprv1 = mysqli_fetch_object($sql1);
            $fetchqapprv1->first_approver;
            $first = explode(",", $fetchqapprv1->first_approver);
            $fetchqapprv1->sec_approver;
            $second = explode(",", $fetchqapprv1->sec_approver);
            $fetchqapprv1->third_approver;
            $third = explode(",", $fetchqapprv1->third_approver);
            $show = "0";
            $payrquest_status = getDtls($con, 'payreq_status', 'fin_all_pay_request', 'pay_request_id', $_GET['id']);
            if(isset($_GET['rnt_id'])){
                $rnt_query = mysqli_query($con,"SELECT * FROM fin_payment_request_rent_details WHERE payreq_id = '$fthpr->pay_request_id' AND id = '".$_GET['rnt_id']."'");
                $rnt_result = mysqli_fetch_object($rnt_query);
                if (in_array($sessionid, $first) && $rnt_result->rnt_bank_payment_sts == "0" && $payrquest_status == '1' && $rnt_result->payment_status == '0') {
                    $show = '1';
                    $frstappvid = $sessionid;
                    $apprvstg = "2";
                    $rejstg = "4";
                }
                if (in_array($sessionid, $second) && $rnt_result->rnt_bank_payment_sts == "2" && $rnt_result->rnt_bank_payment_sts != "3" && $payrquest_status == '1' && $rnt_result->payment_status == '0') {
                    $show = '1';
                    $secondappvid = $sessionid;
                    $apprvstg = "3";
                    $rejstg = "5";
                }
                if (in_array($sessionid, $third) && $rnt_result->rnt_bank_payment_sts == "3" && $payrquest_status == '1' && $rnt_result->payment_status == '0') {
                    $show = '1';
                    $secondappvid = $sessionid;
                    $apprvstg = "1";
                    $rejstg = "6";
                }
            }else{
                if (in_array($sessionid, $first) && $fthpr->bank_payment_sts == "0" && $payrquest_status == '1' && $fthpr->payment_status == '0') {
                    $show = '1';
                    $frstappvid = $sessionid;
                    $apprvstg = "2";
                    $rejstg = "4";
                }
                if (in_array($sessionid, $second) && $fthpr->bank_payment_sts == "2" && $fthpr->bank_payment_sts != "3" && $payrquest_status == '1' && $fthpr->payment_status == '0') {
                    $show = '1';
                    $secondappvid = $sessionid;
                    $apprvstg = "3";
                    $rejstg = "5";
                }
                if (in_array($sessionid, $third) && $fthpr->bank_payment_sts == "3" && $payrquest_status == '1' && $fthpr->payment_status == '0') {
                    $show = '1';
                    $secondappvid = $sessionid;
                    $apprvstg = "1";
                    $rejstg = "6";
                }
            }
            ?>
            <?php
            include 'banking_payment_approval_trail.php';
            if ($show == "1") {

            ?>
                <div class="col-lg-12">
                    <legend>
                        <center>
                            <h5 style="font-weight: bolder; color: #bf5306;">Banking Review Section</h5>
                        </center>
                    </legend>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="col-lg-12">
                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                            </div>
                            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">

                                <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;"></div>
                                <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;">
                                    <div>
                                        <button type="button" class="btn btn-success mr-2 approvalbtn" data-toggle="modal" data-target="#apprvbtn"> Approve</button>
                                        <!-- <button class="btn btn-danger mr-2 approvalbtn" data-toggle="modal" data-target="#rejbtn">Reject</button>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal" id="apprvbtn">
                        <div class="modal-dialog modal-lg" style="width: 600px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
                                        <div class="form-row">
                                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                <?php if(isset($_GET['rnt_id'])) { ?> 
                                                   <div class="form-group">
                                                      <label for="rnt_req_num">Rent request number</label>
                                                      <input type="text"  class="form-control" value="<?php echo $rnt_req_num; ?>" readonly>
                                                    </div>
                                                <?php } ?>
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Bank Account</label>
                                                    <?php if (in_array($sessionid, $first) && ($fthpr->bank_payment_sts == "0" || $rnt_result->rnt_bank_payment_sts == "0")) { ?>
                                                        <select class="form-control select2" name="bankacc_id" id="bankacc_id">
                                                            <option value="">--- Select Bank ---</option>
                                                            <?php
                                                            /* 25 june 2024 = $banksnqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `orgid`='$bankorg' AND `status`='1'");*/
                                                            $banksnqr = mysqli_query($con, "SELECT x.id,x.nickname,x.`orgname`,x.accnum,x.bnkname as alias,y.bankname FROM fin_bank x INNER JOIN fin_bankname y ON x.nickname=y.id WHERE x.`orgname`='" . $bankorg . "' AND x.`status`='1'");
                                                            while ($fthbanksn = mysqli_fetch_object($banksnqr)) {
                                                                echo "<option value='" . $fthbanksn->id . "'>" . $fthbanksn->bankname . ' / ' . $fthbanksn->accnum . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    <?php } else {
                                                        if(isset($_GET['rnt_id'])){
                                                            $rent_id_get = mysqli_query($con, "SELECT `id` FROM `fin_payment_request_rent_details`  WHERE `payreq_id`='$prid' AND id='".$_GET['rnt_id']."'");
                                                            $fthgst = mysqli_fetch_object($rent_id_get);
                                                            $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`accnm` FROM `fin_all_payment_finapprv` x, `fin_bankaccount` y WHERE x.`bank_id`=y.`id` AND x.`rent_id`='$fthgst->id'");
                                                            $getbank = mysqli_fetch_object($msgqr1);
                                                        }else{
                                                          $gstqr = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request`  WHERE `pay_request_id`='$req_id'");
                                                          $fthgst = mysqli_fetch_object($gstqr);
                                                          $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`accnm` FROM `fin_all_payment_finapprv` x, `fin_bankaccount` y WHERE x.`bank_id`=y.`id` AND x.`payreq_id`='$fthgst->id'");
                                                          $getbank = mysqli_fetch_object($msgqr1);
                                                        }
                                                    ?>
                                                        <?php
                                                        if ($getbank->accnm == "") {
                                                            $bnk = "NA";
                                                        } else {
                                                            $bnk = $getbank->accnm;
                                                        }
                                                        if ($getbank->bank_id == "") {
                                                            $bnkid = "0";
                                                        } else {
                                                            $bnkid = $getbank->bank_id;
                                                        }
                                                        ?>
                                                        <input type="hidden" name="bankacc_id" id="bankacc_id" value="<?php echo $bnkid; ?>">
                                                        <input type="" readonly class="form-control" value="<?php echo $bnk; ?>">
                                                    <?php } ?>
                                                    <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Approve Message</label>
                                                    <textarea name="apprvmesg" id="apprvmesg" class="form-control"></textarea>
                                                    <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class=" table-responsive">
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <input type="hidden" id="reqtype" value="1">
                                                <input type="hidden" name="" id="appstg" value="<?php echo $apprvstg; ?>">
                                                <button type="button" onclick="updtsts(1)" class="btn btn-danger submitBtn">Approve</button>
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal" id="rejbtn">
                        <div class="modal-dialog modal-lg" style="width: 600px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
                                        <div class="form-row">
                                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Reject Message</label>
                                                    <input type="hidden" id="reqtype" value="1">
                                                    <textarea name="rejmesg" id="rejmesg" class="form-control"></textarea>
                                                    <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                    </div>
                                                    <input type="hidden" name="" id="rejappstg" value="<?php echo $rejstg; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class=" table-responsive">
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <button type="button" onclick="updtsts(2)" class="btn btn-danger submitBtn">Reject</button>
                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <?php
            if (($fthpr->bank_payment_sts == "4" || $fthpr->bank_payment_sts == "5" || $fthpr->bank_payment_sts == "6")  && $fetchqapprv1->repayment_apprv == $sessionid) {
                include 'banking_payment_approval_trail.php';
            ?>
                <div class="col-lg-12">
                    <legend>
                        <center>
                            <h5 style="font-weight: bolder; color: #bf5306;">Repayment Review Section</h5>
                        </center>
                    </legend>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="col-lg-12">
                                <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                            </div>
                            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">

                                <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;"></div>
                                <div class="col-lg-4" style="margin-top: 10px; margin-bottom: 20px;">
                                    <div>
                                        <button type="button" onclick="Repayment()" class="btn btn-success mr-2 approvalbtn" data-toggle="modal" data-target="#repapprvbtn"> Approve</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal" id="repapprvbtn">
                        <div class="modal-dialog modal-lg" style="width: 600px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <form name="form" id="newModalForm" method="POST" class="forms-sample" action="" enctype="multipart/form-data">
                                        <div class="form-row">
                                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Repayment Approve Message</label>
                                                    <input type="hidden" id="reqtype" value="1">
                                                    <textarea name="rep_apprvmesg" id="rep_apprvmesg" class="form-control"></textarea>
                                                    <div class="col-md-12" id="errorpymnt_dt" style="display:none;" align="center">
                                                        <strong style="color:red;font-size: 12px;" id="pymnt_dtmsg"></strong>
                                                    </div>
                                                    <input type="hidden" name="" id="rep_appstg" value="0">
                                                </div>
                                            </div>
                                        </div>
                                        <div class=" table-responsive">
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <button type="button" onclick="updtsts(3)" class="btn btn-danger" data-dismiss="modal">Approve</button>
                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <!-- Banking Approval end -->
        </div>
    </section>
</div>
<!-- /#page-wrapper -->

<!-- modal -->
<div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">PO Details</h4>
            </div>
            <div class="modal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- end -->
<!-- job order modal -->
<div class="modal fade" id="joborderopenmodal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Job Order Details</h4>
            </div>
            <div class="modal-body jobodermodal">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- payment modal -->
<div class="modal fade" id="paymentopenmodal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment Details</h4>
            </div>
            <div class="paymentmodal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">x</button> -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="paymentalertmodal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="bg-info modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title  text-center">Payment Alert</h4>
            </div>
            <div class="modal-body">
                <p class="fw-bolder"> Please add Beneficiary details.</p>
            </div>
            <div class="modal-footer">
            </div>
        </div>
    </div>
</div>
<!-- modal -->
<!-- confirmation modal -->
<div class="modal fade" id="confirmationModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="bg-info modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title text-center">confirmation</h4>
            </div>
            <div class="confirmationModal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
        </div>
    </div>
</div>
<!-- confirmation modal end -->
<?php require_once('../../new_footer.php'); ?>
<script type="text/javascript">
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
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
<script type="text/javascript">
    $(document).ready(function() {
        startclock();
    });
    // Form Validation
    /*function actionfunction(action,requestfor,rowid,payrequestid,redirecturl,gettypes,stageno,parallel_stage='',parallel_approver_id='',menuid=''){
        var reqaprvlmsg = $("#reqaprvlmsg").val();
        if(reqaprvlmsg =='') {
          $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
          $(".reqaprvlmsgmsg").delay(4000).fadeOut();
          $('#reqaprvlmsg').css("border","1px solid #ec1313");
          $('#reqaprvlmsg').focus();
          return false;
        }else{
          if(action == 'approved'){
            $textmessage = 'Successfully Approved !';
            $actionmessage = "Do You want to aproved the Payment Request!";
          }else if(action == 'hold'){
            $textmessage = 'Successfully Hold !';
            $actionmessage = "Do You want to Hold the Payment Request!";
          }else if(action == 'reject'){
            $textmessage = 'Successfully Rejected !';
            $actionmessage = "Do You want to Rejected the Payment Request!";
          }else if(action == 'release'){
            $textmessage = 'Successfully Released !';
            $actionmessage = "Do You want to Released the Payment Request!";
          }
          if(gettypes == 'pendings'){
            var redireurl = '../approvals/pendingapprovals.php';
          }else{
             var redireurl = redirecturl;
          }
          var confirmation = confirm($actionmessage);
          if (confirmation == true) {
            $(".approvalbtn").attr('disabled', 'disabled');
            $.ajax({
              url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/paymentapprovalajax.php",
              data: {
                   'reqaprvlmsg': reqaprvlmsg,
                   'requestfor': requestfor,
                   'action': action,
                   'rowid':rowid,
                   'payrequestid':payrequestid,
                   'stageno':stageno,
                   'parallel_stage':parallel_stage,
                   'parallel_approver_id':parallel_approver_id,
                   'menuid':menuid
              },
              type: 'POST',
              success: function(data) {
                if (data == 1) {
                    swal({
                       title: 'Payment Request!',
                       text: $textmessage,
                       type: 'success',
                       confirmButtonColor: '#27934b',
                       confirmButtonText: 'Ok'
                    }).then((result) => {
                       if (result.value == true) {
                          window.location.href = "<?php echo SITE_URL; ?>/basic/finance/"+redireurl;
                       }
                    });
                }if (data == 2) {
                    swal({
                       title: 'Payment Request!',
                       text: $textmessage,
                       type: 'error',
                       confirmButtonColor: '#27934b',
                       confirmButtonText: 'Ok'
                    }).then((result) => {
                       if (result.value == true) {
                          window.location.href = "<?php echo SITE_URL; ?>/basic/finance/"+redireurl;
                       }
                    });
                }
              }
            });
          } else {
              doc = "Please try again";
          }
        }
    }*/
    function actionfunction(action, requestfor, rowid, payrequestid, redirecturl, gettypes, stageno, parallel_stage = '', parallel_approver_id = '', menuid = '') {
        var reqaprvlmsg = $("#reqaprvlmsg").val();

        if (reqaprvlmsg == '') {
            $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
            $(".reqaprvlmsgmsg").delay(4000).fadeOut();
            $('#reqaprvlmsg').css("border", "1px solid #ec1313");
            $('#reqaprvlmsg').focus();
            return false;
        } else {
            var $textmessage, $actionmessage;

            if (action == 'approved') {
                $textmessage = 'Successfully Approved !';
                $actionmessage = "Do you want to approve the Payment Request!";
            } else if (action == 'hold') {
                $textmessage = 'Successfully Hold !';
                $actionmessage = "Do you want to hold the Payment Request!";
            } else if (action == 'reject') {
                $textmessage = 'Successfully Rejected !';
                $actionmessage = "Do you want to reject the Payment Request!";
            } else if (action == 'release') {
                $textmessage = 'Successfully Released !';
                $actionmessage = "Do you want to release the Payment Request!";
            }

            //var redireurl = (gettypes == 'pendings') ? '../approvals/pendingapprovals.php' : redirecturl;

            var confirmation = confirm($actionmessage);
            if (confirmation == true) {
                $(".approvalbtn").attr('disabled', 'disabled'); // Disable the button immediately

                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/paymentapprovalajax.php",
                    data: {
                        'reqaprvlmsg': reqaprvlmsg,
                        'requestfor': requestfor,
                        'action': action,
                        'rowid': rowid,
                        'payrequestid': payrequestid,
                        'stageno': stageno,
                        'parallel_stage': parallel_stage,
                        'parallel_approver_id': parallel_approver_id,
                        'menuid': menuid
                    },
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Payment Request!',
                                text: $textmessage,
                                type: 'success',
                                confirmButtonText: 'Ok'
                            }, function() { // This is the callback function
                                // window.location.href = "<?php //echo SITE_URL; 
                                                            ?>/basic/approvals/pendingapprovals.php";
                                location.reload(); // Refreshes the page
                            });
                        } else if (data == 2) {
                            swal({
                                title: 'Payment Request!',
                                text: $textmessage,
                                type: 'error',
                                confirmButtonText: 'Ok'
                            }, function() { // This is the callback function
                                location.reload(); // Refreshes the page
                            });
                        }
                    },
                    error: function() {
                        swal("Error", "There was an issue with your request. Please try again.", "error");
                    }
                });
            } else {
                $(".approvalbtn").removeAttr('disabled'); // Re-enable button if the action is canceled
                return false;
            }
        }
    }
    $('.openpomodal').on('click', function() {
        var poid = $(this).data("poid");
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
            data: {
                poid: poid
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(html) {
                $("#poopenmodal").find(".modal-body").empty();
                $("#poopenmodal").find(".modal-body").append(html);
            },
        });
    });
    $('.openjobordermodal').on('click', function() {
        var jobid = $(this).data("jobid");
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/joborder_details.php",
            data: {
                jobid: jobid
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(html) {
                $("#joborderopenmodal").find(".jobodermodal").empty();
                $("#joborderopenmodal").find(".jobodermodal").append(html);
            },
        });
    });

    function paymentfunction(paymentid, suppliername, requestamount, accountnumber, bnkifsc, bnkname, bnkbranch) {
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/payment_modaldetails.php",
            data: {
                paymentid: paymentid,
                suppliername: suppliername,
                requestamount: requestamount,
                accountnumber: accountnumber,
                bnkifsc: bnkifsc,
                bnkbranch: bnkbranch
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(html) {
                $('#paymentopenmodal').modal('show');
                $("#paymentopenmodal").find(".paymentmodal-body").empty();
                $("#paymentopenmodal").find(".paymentmodal-body").append(html);
            },
        });
    }

    function alertfunction() {
        e.preventDefault();
        $('#paymentalertmodal').modal('show');
        // $('.alertloader').show();
    }
    /*function updtsts(val){
         if (val=="1") {
            var apprvmesg = $('#apprvmesg').val();
            var apprvstg = $('#appstg').val();
         }if (val=="2") {
            var apprvmesg = $('#rejmesg').val();
            var apprvstg = $('#rejappstg').val();
         }if (val=="3") {
            var apprvmesg = $('#rep_apprvmesg').val();
            var apprvstg = "0";
         }
         
         var apprvr = $('#apprvid').val();
         var reqid = $('#payment_req_id').val();
         var bankid = $('#bankacc_id').val();
         var req_type = "1";
         var redireurl = 'payment/finalrequest.php';
         
         if(bankid==""){
            alert('Bank can not be empty.');
            $('#bankacc_id').focus();
         }
        else if(val=="1" && apprvmesg==""){
            alert('Message can not be empty.');
            $('#apprvmesg').focus();
         }
        else if(val=="2" && apprvmesg==""){
            alert('Message can not be empty.');
            $('#rejmesg').focus();
         }
        else if(val=="3" && apprvmesg==""){
            alert('Message can not be empty.');
            $('#rep_apprvmesg').focus();
         }else{
             var stsval = val;
             $.ajax({
                url: "update_status.php",
                method: "POST",
                data: {
                    stsval: stsval,
                    apprvmesg: apprvmesg,
                    reqid: reqid,
                    apprvr: apprvr,
                    bankid: bankid,
                    apprvstg: apprvstg,
                    req_type: req_type,
                },
                success: function(data) {
                    alert("Approved Success");
                    window.location.href = "<?php echo SITE_URL; ?>/basic/finance/"+redireurl;
                }
            })
         }
    }*/
    function updtsts(val) {
        if (val == "1") {
            var apprvmesg = $('#apprvmesg').val();
            var apprvstg = $('#appstg').val();
        }
        if (val == "2") {
            var apprvmesg = $('#rejmesg').val();
            var apprvstg = $('#rejappstg').val();
        }
        if (val == "3") {
            var apprvmesg = $('#rep_apprvmesg').val();
            var apprvstg = "0";
        }

        if (val == "1" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#apprvmesg').focus();
        } else if (val == "2" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#rejmesg').focus();
        } else if (val == "3" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#rep_apprvmesg').focus();
        } else {
            var stsval = val;
            var apprvr = $('#apprvid').val();
            var reqid = $('#payment_req_id').val();
            var bankid = $('#bankacc_id').val();
            var req_type = "1";
            var redireurl = 'payment/finalrequest.php';
            var rent_id = "<?php echo isset($_GET['rnt_id']) ? $_GET['rnt_id'] : ''; ?>";
            $.ajax({
                url: "update_status.php",
                method: "POST",
                data: {
                    stsval: stsval,
                    apprvmesg: apprvmesg,
                    reqid: reqid,
                    apprvr: apprvr,
                    bankid: bankid,
                    rent_id: rent_id,
                    apprvstg: apprvstg,
                    req_type: req_type,
                },
                success: function(data) {
                    alert("Success");
                    window.location.href = "<?php echo SITE_URL; ?>/basic/finance/" + redireurl;
                }
            })
        }
    }
</script>