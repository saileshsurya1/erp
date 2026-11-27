<?php
require_once('../../../auth.php');
require_once('../../../config.php');
setlocale(LC_MONETARY, 'en_IN');
$history = "-1";
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include('payfunction.php');
require_once '../../../new_header.php';
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<style>
    .clblue{
        color:blue;
        font-weight: 700;
        text-decoration: none;
    }
    .blinking-text {
      color: red;
      font-size: 1.5em;
      font-weight: bold;
      animation: blink 1s infinite;
    }

    @keyframes blink {
      0%, 100% { opacity: 1; }
      50% { opacity: 0; }
    }
    .viewpage{
        background-color: #00e5ff;
    }
</style>
<?php
if (isset($_GET['id'])) {
    $prid = $_GET['id'];
    $getpr = mysqli_query($con, "SELECT x.id,x.payreqdt,x.empcode,x.payreqfor,x.created_on, y.fullname,y.id as empid,z.id AS payid,z.organisation_id,z.bank_payment_sts,z.pr_num,z.payreq_amt,a.supplier_name,z.emergency_pay FROM `fin_payment_request` x JOIN `mstr_emp` y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id JOIN prj_supplier a ON z.party_name = a.id Where x.`status`='1' AND x.`id`='$prid'");
    $fthpr = mysqli_fetch_object($getpr);
    $getempcodedtls = mysqli_query($con, "SELECT y.id as empID, y.fullname as name ,x.department_id as dep,x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' UNION (SELECT y.id as empID, y.fullname as name ,x.department_id as dep,x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
    $getempcode = mysqli_fetch_object($getempcodedtls);
    if ($fthpr->organisation_id != '' && $fthpr->organisation_id != '0') {
        $organisation_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $fthpr->organisation_id);
        $bankorg = $fthpr->organisation_id;
    } else {
        if ($fthpr->payreqfor == 'Supplier') {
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
<title>Supplier payment request</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="">View Payment Request Details</h4>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                <?php if($fthpr->emergency_pay == '1'){?>
               <h4 class="blinking-text">URGENT PAYMENT REQUEST</h4>
               <?php } ?>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                <div class="list_icon text-right mt-1">
                    <a onclick="window.history.go(-1);"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <!-- /.row -->
        <div class="row <?php if($fthpr->emergency_pay == '1') { ?> viewpage <?php } ?>">
            <?php if (isset($msg)) {
                echo "<i style=color:#33D15B;>" . "<strong>" . $msg . "</strong>" . "</i>";
            } ?>
            <div class="row" style="margin: auto;">
                <fieldset>
                    <legend>
                        <h5><b style="color: #2bc59b; margin-left: 20px;">Details</b></h5>
                    </legend>
                    <div class="form-row">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organization Name: </label>
                                <?php echo $organisation_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request No: </label>
                                <b class="clblue"><?php 
                                $pr_numbrs = explode('#', $fthpr->pr_num);
                                $reqstnumb = implode('# ', $pr_numbrs); 
                                 echo $reqstnumb; ?></b>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request Amount (In Words): </label>
                                <b class="clblue">&#x20B9;
                                    <?php
                                        $amount = preg_replace("/[^0-9.]/", "", $fthpr->payreq_amt);
                                        $amountinwords = convertToIndianCurrency((float)$amount);
                                        echo $fthpr->payreq_amt . " (" . $amountinwords . " Only /-) ";
                                    ?>
                                </b>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Supplier Name: </label>
                                <b class="clblue"><?php echo  $fthpr->supplier_name; ?></b>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>PR Number: </label>
                                <b class="clblue"><?php 
                                $pr_numbrs = explode('#', $fthpr->pr_num);
                                $filtered_parts = array_filter($pr_numbrs, function($val) {
                                    return strpos($val, 'S/PR') === 0;
                                });
                                $reqstnumb = implode(', ', $filtered_parts); 
                                    echo $reqstnumb; ?></b>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Transport Number: </label>
                                <b class="clblue"><?php 
                                $pr_numbrs = explode('#', $fthpr->pr_num);
                                $filtered_parts = array_filter($pr_numbrs, function($val) {
                                    return strpos($val, 'ST/PR') === 0;
                                });
                                $reqstnumb = implode(', ', $filtered_parts); 
                                    echo $reqstnumb; ?></b>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request Date: </label>
                                <?php echo $fthpr->payreqdt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request By: </label>
                                <?php echo $fthpr->fullname; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Employee Code of Request By: </label>
                                <?php echo $getempcode->empcode ? $getempcode->empcode : "Not Available"; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Payment Request For: </label>
                                <?php echo $fthpr->payreqfor; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Created On: </label>
                                <?php echo $fthpr->created_on; ?>
                            </div>
                        </div>
                    </div>
                </fieldset>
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
                    <!-- Beneficiary Details Start -->
                    <legend>
                        <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
                    </legend>
                    <div class="table-responsive">
                        <!-- Beneficiary Details here-->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Beneficiary ID</th>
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
                            $bene_id = $fthsplr->splrnm;
                            $lnkwith = 'prj_supplier';
                            $subtypes = getSubtypeIds($con, $lnkwith);
                            $details = getBeneficiaryDetails($con, $subtypes, $bene_id);
                            ?>
                            <tbody>
                                <tr>
                                    <td class="clblue"><?php echo $bene_id;?></td>
                                    <td class="clblue"><?php echo $details['beneficiary_name'];?></td>
                                    <td class="clblue"><?php echo $details['subtype_name']; ?></td>
                                    <td class="clblue"><?php echo $details['accunt_type']; ?></td>
                                    <td class="clblue"><?php echo $details['account_no'];?></td>
                                    <td class="clblue"><?php echo $details['bankname'];?></td>
                                    <td class="clblue"><?php echo $details['ifsccode'];?></td>
                                    <td class="clblue"><?php echo $details['branchname'];?></td>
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
                                    <th>Sub Project</th>
                                    <th>PO Amount</th>
                                    <th>Request Amounts</th>
                                    <th>Paid</th>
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

                                $gtpnm = mysqli_query($con, "SELECT id,pname FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");

                                $fthpnm = mysqli_fetch_object($gtpnm);
                                
                                $gtspnm = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `id`='$pr_ftch->sp_id' AND `pid`='$pr_ftch->prj_id'");

                                $fthspnm = mysqli_fetch_object($gtspnm);

                                $inprocessamount = mysqli_query($con, "SELECT SUM(final_req_amt) as sum_pay FROM fin_payment_request_supplier where po_num = '" . $po_nm . "' and `status`='1'");

                                $processamt = mysqli_fetch_object($inprocessamount);

                                $paidamount = mysqli_query($con, "SELECT SUM(pr_paid_amnt) as paid_sum FROM fin_payment_entry_supplier where ponum = '" . $po_nm . "' and `status`='1'");

                                $paidamt = mysqli_fetch_object($paidamount);

                                $poid = $pr_ftch->id;

                            ?>
                                <tbody>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td class="openpomodal" data-toggle="modal" data-target="#poopenmodal" data-poid="<?php echo $poid; ?>" style="color:#e10b48; cursor:pointer; font-size:14px;font: weight 800px;">
                                            <?php echo $po_nm; ?>
                                            <input type="hidden" class="form-control" name="ponum[]" id="prnum<?php echo $i; ?>" value="<?php echo $po_nm; ?>" readonly>
                                        </td>
                                        <td>
                                          <?php 
                                          $prj_nm = $fthpnm->pname;
                                          if($prj_nm){ ?>
                                              <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $pr_ftch->prj_id; ?>"/>
                                          <?php echo  $prj_nm;
                                          }else{ ?>
                                             <input type="hidden" name="prj_id" id="prj_id" value=""/>
                                          <?php
                                            echo  "Not Available";
                                          }
                                          
                                          ?>
                                        </td>
                                        <td>
                                            <?php 
                                              $sprj_nm = $fthspnm->spname;
                                              if($sprj_nm){ ?>
                                                  <input type="hidden" name="sprj_id" id="sprj_id" value="<?php echo $pr_ftch->sp_id; ?>"/>
                                              <?php echo  $sprj_nm;
                                              }else{ ?>
                                                  <input type="hidden" name="sprj_id" id="sprj_id" value=""/>
                                              <?php
                                                echo  "Not Available";
                                              }
                                              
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
                                                        $process = $processamt->sum_pay - $paidamt->paid_sum;
                                                        echo number_format((float)$process, 2, '.', '');
                                                    } else {
                                                        $process = $processamt->sum_pay - '0.00';
                                                        echo number_format((float)$process, 2, '.', '');
                                                    } ?>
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
                                                <th>Sl. No.</th>
                                                <th>Request No.</th>
                                                <th>PR No.</th>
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

                                            $inprocessamounts = mysqli_query($con, "SELECT SUM(reqamt) as sum_pay FROM fin_payment_request_supplier_pr where po_num = '" . $po_nm . "'");

                                            $processamts = mysqli_fetch_object($inprocessamounts);

                                            $paidamounts = mysqli_query($con, "SELECT SUM(paid_amt) as paid_sum FROM fin_payment_request_supplier_pr where po_num = '" . $po_nm . "' and `status`='1'");

                                            $paidamts = mysqli_fetch_object($paidamounts);

                                            $singleinprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as sum_singpay FROM fin_payment_request_supplier_pr where po_num = '" . $po_nm . "' AND sreqnum = '" . $fthprs->sreqnum . "' and `status`='1'");

                                            $singleprocessamt = mysqli_fetch_object($singleinprocessamount);

                                        ?>
                                            <tbody>
                                                <tr>
                                                    <td><?php echo $a; 
                                                                ?></td>
                                                    <td><?php echo $fthprs->sreqnum; ?></td>
                                                    <td><?php echo $fthprs->prnum; 
                                                                ?></td>
                                                    <td><?php echo $fthprs->subprj ? $fthprs->subprj : "Not Available";; ?></td>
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
                                                    <td>
                                                        &#x20B9;<?php $process = $processamts->sum_pay - $paidamts->paid_sum;
                                                        echo number_format((float)$process, 2, '.', ''); ?>

                                                    </td>
                                                    <td>&#x20B9; <?php $balanc = $fthprs->pramt - $processamts->sum_pay;
                                                                    echo number_format((float)$balanc, 2, '.', ''); ?></td>
                                                </tr>
                                            </tbody>
                                        <?php $a++;
                                        } ?>
                                        <tbody>
                                            <tr>
                                                <th colspan="6">Total: </th>
                                                <th>&#x20B9; <?php echo $fthsplr->total_pramt; ?></th>
                                                <th>&#x20B9; <?php echo $fthsplr->ttl_reqamt; ?></th>
                                                <th> <?php //echo $fthsplr->ttl_paid_amt; ?></th>
                                                <th><?php //echo $fthsplr->ttl_balance; ?></th>
                                                <th><?php //echo $fthsplr->ttl_balance; ?></th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <!-- Transport Details here-->
                    <?php
                        $prq_id = $fthpr->id;

                        $splr_id = $fthsplr->id;

                        $strqr = mysqli_query($con, "SELECT x.*,y.subtypenm FROM `fin_payment_request_supplier_transport` x, `fin_grouping_subtype` y WHERE x.`trns_rsn`=y.`id` AND x.`payreq_id`='$prq_id' AND x.`splr_req_id`='$splr_id'");
                        if (mysqli_num_rows($strqr) > 0) {
                    ?>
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
                    <?php } ?>
                    <!-- end details -->
                    <!-- Messages During Supplier Approval -->
                    <!-- Approval Trail -->
                    <?php
                    $types = $_GET['type'];
                    if (isset($_GET['id']) && $_GET['id'] != "") {
                        $rqstid = $_GET['id'];
                        $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' ORDER BY x.id ASC");
                    }

                    if (mysqli_num_rows($msgqr) > 0) {
                    ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading bg-dark">
                                    <h5 class="fw-bolder m-0">Approval Trail:</h5>
                                </div>
                                <div class="panel-body">
                                    <div class="panel-group" id="accordion">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                                        class="text-decoration-none"> <i
                                                            class="fa-duotone fa-rectangle-list fa-beat"></i> Message / Instructions
                                                        During Approval
                                                        :</a>
                                                </h4>
                                            </div>
                                            <div id="collapseOne" class="panel-collapse collapse in">
                                                <div class="panel-body">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-bordered table-hover">
                                                                <thead class="bg-success">
                                                                    <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                                    <th class="text-center">Status</th>
                                                                    <th class="text-center">Action By</th>
                                                                    <th class="text-center">Message</th>
                                                                    <th class="text-center">Trail Date</th>
                                                                    <th class="text-center">IP Address</th>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i = 1;
                                                                    while ($row = mysqli_fetch_object($msgqr)) {
                                                                        $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->stat_msg_by");
                                                                        $employee = mysqli_fetch_object($employeeQuery);

                                                                        $approveTime = $row->created_on;
                                                                        $newapproveTime = date('h:i A', strtotime($approveTime));
                                                                    ?>
                                                                        <tr>
                                                                            <td class="text-center"><?php echo $i; ?></td>
                                                                            <td class="text-center"><?php echo $row->stage_remark; ?>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <?php echo $employee->fullname; ?></td>
                                                                            <td class="text-center"><?php echo $row->reqaprvlmsg; ?>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <?php
                                                                                $created_on = $row->created_on;
                                                                                $con_datefomat = getdateformat($con); //D-M-Y
                                                                                $con_dt = date($con_datefomat, strtotime($created_on));
                                                                                $your_array = explode(" ", $created_on);
                                                                                ?>
                                                                                <?php echo $con_dt . " " . $newapproveTime; ?></td>
                                                                            <td class="text-center">
                                                                                <?php echo $row->ipaddress; ?></td>
                                                                        </tr>
                                                                    <?php
                                                                        $i++;
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <!-- Approval Trail End -->
                    <!-- End of Messages During Supplier Approval -->
                    <!-- Supplier Review Section -->
                    <?php
                    $all_payreq_qry = mysqli_query($con, "SELECT id FROM `fin_all_pay_request` WHERE `pay_request_id`='$prid'");
                    $get_data = $gtdtls = mysqli_fetch_object($all_payreq_qry);
                    $all_payreq_id = $get_data->id;
                    if (!isset($msg)) {
                        if (isset($_GET['id'])) {
                            $pay_req_id = $_GET['id'];
                            $all_payreq_id = $_GET['reqid'];
                            $gettypes = $_GET['types'];
                            $stage_no = $_GET['stage_no'];
                            $all_payreq_qry = mysqli_query($con, "SELECT id FROM `fin_all_pay_request` WHERE `pay_request_id`='$prid'");
                            $get_data = $gtdtls = mysqli_fetch_object($all_payreq_qry);
                            $all_payreq_id = $get_data->id;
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
                            $gettable = 'fin_payreq_aprvl_msg';
                            $colfield1 = 'allpayreqid';
                            $colfield2 = 'stat_msg_by';
                            $colfield3 = 'payreq_status';
                            $project_id = $fthsplr->prjctnm;
                            $subproj_id = $fthsplr->sprjctnm;
                            $stageColumnHistory = "reqaprvstg";
                            $created_by = $gtdtls->payreq_by_id;
                            $dept_id = getdeptid($con, $created_by);
                            $refdata1 = $all_payreq_id;
                            $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by,$stageColumnHistory);
                            //print_r($action_button_show);
                            $empdtls = explode(',', $action_button_show);
                            
                            $rqstid = $_GET['id'];
                            $chk_hld_by = mysqli_query($con, "SELECT x.stat_msg_by FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$rqstid' AND `payreq_status` = '4'");
                            $row_holdby = mysqli_fetch_object($chk_hld_by);
                            $hold_byid = $row_holdby->stat_msg_by;
                            
                            
                            if ($status_ap != '4' && $status_ap != '6' && in_array($sessionid, $empdtls)) {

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
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','approved','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>')">Approve</button>
                                                        <button class="btn btn-info mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','hold','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>')">Hold</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>')">Reject</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                            <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)  && $hold_byid == $sessionid) { ?>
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
                                                        <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','release','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>')">Release</button>
                                                        <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>')">Reject</button>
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

            </div>
            <!-- payment part -->
            <?php 
            /*
            $pay_req_id = $_GET['id'];
            if ($fthpr->payreqfor == "Supplier") {
                $tablename = 'fin_payment_request_supplier';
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
            } */ ?>
            <!-- payment part -->
            <!-- //Body Ends Here -->
            <!-- Banking Approval starts -->
            <input type="hidden" name="" id="apprvid" value="<?php echo $sessionid; ?>">
            <!--<input type="hidden" name="" id="payment_req_id" value="<?php echo $fthpr->payid; ?>">-->
            <input type="hidden" name="" id="payment_req_id" value="<?php echo $_GET['id']; ?>">
            <?php
            $sql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
            $fetchqapprv1 = mysqli_fetch_object($sql1);
            $fetchqapprv1->first_approver;
            $first = explode(",", $fetchqapprv1->first_approver);
            $fetchqapprv1->sec_approver;
            $second = explode(",", $fetchqapprv1->sec_approver);
            $fetchqapprv1->third_approver;
            $third = explode(",", $fetchqapprv1->third_approver);
            $show = "0";
            $payrquest_status = getDtls($con, 'payreq_status', 'fin_all_pay_request', 'pay_request_id', $_GET['id']);

            if (in_array($sessionid, $first) && $fthpr->bank_payment_sts == "0" && $payrquest_status == '1') {
                $show = '1';
                $frstappvid = $sessionid;
                $apprvstg = "2";
                $rejstg = "4";
            }
            if (in_array($sessionid, $second) && $fthpr->bank_payment_sts == "2" && $fthpr->bank_payment_sts != "3" && $payrquest_status == '1') {
                $show = '1';
                $secondappvid = $sessionid;
                $apprvstg = "3";
                $rejstg = "5";
            }
            if (in_array($sessionid, $third) && $fthpr->bank_payment_sts == "3" && $payrquest_status == '1') {
                $show = '1';
                $secondappvid = $sessionid;
                $apprvstg = "1";
                $rejstg = "6";
            }
            ?>
            <?php
            include '../banking_payment_approval_trail.php';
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
                                        <button class="btn btn-danger mr-2 approvalbtn" data-toggle="modal" data-target="#rejbtn">Reject</button>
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
                                                <div class="form-group">
                                                    <label for="pymnt_dt">Bank Account</label>
                                                    <?php if (in_array($sessionid, $first) && $fthpr->bank_payment_sts == "0") { ?>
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
                                                        $pay_req_id = $_GET['id'];
                                                        
                                                        $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`accnum`,z.bankname FROM `fin_all_payment_finapprv` x, `fin_bank` y , `fin_bankname` z WHERE x.`bank_id`=y.`id` AND z.id = y.nickname AND x.`payreq_id`='$pay_req_id'");
                                                        $getbank = mysqli_fetch_object($msgqr1);
                                                    ?>
                                                        <?php
                                                        if ($getbank->accnum == "") {
                                                            $bnk = "NA";
                                                        } else {
                                                            $bnk = $getbank->accnum;
                                                            $bnk_nm = $getbank->bankname;
                                                        }
                                                        if ($getbank->bank_id == "") {
                                                            $bnkid = "0";
                                                        } else {
                                                            $bnkid = $getbank->bank_id;
                                                        }
                                                        ?>
                                                        <input type="hidden" name="bankacc_id" id="bankacc_id" value="<?php echo $bnkid; ?>">
                                                        <input type="" readonly class="form-control" value="<?php echo $bnk_nm; echo " / " ;echo $bnk; ?>">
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
<!-- <div class="modal fade" id="joborderopenmodal" tabindex="-1" role="dialog">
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
    </div>
</div> -->
<!-- payment modal -->
 <!--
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
                 <button type="button" class="btn btn-default" data-dismiss="modal">x</button>
            </div>
        </div>
    </div>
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
</div> -->
<!-- modal -->
<!-- confirmation modal -->
<!-- <div class="modal fade" id="confirmationModal" role="dialog">
    <div class="modal-dialog">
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
</div> -->
<!-- confirmation modal end -->
<?php require_once('../../../new_footer.php'); ?>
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

    function actionfunction(menuid,action, requestfor, rowid, payrequestid, status, stageno, request_amount = '') {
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
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/paymentapproval_suplier_ajax.php",
                    data: {
                        'reqaprvlmsg': reqaprvlmsg,
                        'menuid': menuid,
                        'action': action,
                        'requestfor': requestfor,
                        'rowid': rowid,
                        'payrequestid': payrequestid,
                        'status': status,
                        'stageno': stageno,
                        'request_amount': request_amount
                    },
                    type: 'POST',
                    success: function(data) {
                        if (data == 1) {
                            swal({
                                title: 'Payment Request!',
                                text: $textmessage,
                                type: 'success',
                                confirmButtonText: 'Ok'
                            }, function() { 
                                <?php if($types == 'listing'){?>
                                        window.location.href = "<?php echo SITE_URL; ?>/basic/finance/payment/mngpayrequest.php";
                                    <?php }else if($types == 'mylisting'){ ?> 
                                        window.location.href = "<?php echo SITE_URL; ?>/basic/finance/payment/mngmypayreq.php";
                                    <?php }else if($types == 'pendings'){ ?>
                                        window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                                <?php }else if($types == 'holds'){ ?>
                                        window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                                <?php }else{ ?>
                                        window.location.reload();
                                <?php } ?>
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
    // $('.openjobordermodal').on('click', function() {
    //     var jobid = $(this).data("jobid");
    //     $.ajax({
    //         type: 'POST',
    //         url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/joborder_details.php",
    //         data: {
    //             jobid: jobid
    //         },
    //         cache: false,
    //         beforeSend: function() {
    //             $('.loader').show(); // Assuming that you have some loader defined
    //         },
    //         success: function(html) {
    //             $("#joborderopenmodal").find(".jobodermodal").empty();
    //             $("#joborderopenmodal").find(".jobodermodal").append(html);
    //         },
    //     });
    // });

    // function paymentfunction(paymentid, suppliername, requestamount, accountnumber, bnkifsc, bnkname, bnkbranch) {
    //     $.ajax({
    //         type: 'POST',
    //         url: "<?php echo SITE_URL; ?>/basic/finance/payment_modaldetails.php",
    //         data: {
    //             paymentid: paymentid,
    //             suppliername: suppliername,
    //             requestamount: requestamount,
    //             accountnumber: accountnumber,
    //             bnkifsc: bnkifsc,
    //             bnkbranch: bnkbranch
    //         },
    //         cache: false,
    //         beforeSend: function() {
    //             $('.loader').show(); // Assuming that you have some loader defined
    //         },
    //         success: function(html) {
    //             $('#paymentopenmodal').modal('show');
    //             $("#paymentopenmodal").find(".paymentmodal-body").empty();
    //             $("#paymentopenmodal").find(".paymentmodal-body").append(html);
    //         },
    //     });
    // }

    function alertfunction() {
        e.preventDefault();
        $('#paymentalertmodal').modal('show');
        // $('.alertloader').show();
    }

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
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/update_status.php",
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
                    alert("Success");
                    window.location.href = "<?php echo SITE_URL; ?>/basic/finance/" + redireurl;
                }
            })
        }
    }
</script>
