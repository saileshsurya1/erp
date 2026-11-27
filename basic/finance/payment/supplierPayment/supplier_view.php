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
    .clblue {
        color: blue;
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

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }
    }

    .viewpage {
        background-color: #00e5ff;
    }

    .required {
        color: #ff0000;
    }
</style>
<?php
if (isset($_GET['id'])) {
    $prid = $_GET['id'];
    $getpr = mysqli_query($con, "SELECT x.id,x.payreqdt,x.empcode,x.payreqfor,x.created_on, y.fullname,y.id as empid,z.id AS payid,z.organisation_id,z.bank_payment_sts,z.pr_num,z.payreq_amt,z.attachments,z.payment_status,a.supplier_name,z.emergency_pay, z.currency FROM `fin_payment_request` x JOIN `mstr_emp` y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id JOIN prj_supplier a ON z.party_name = a.id Where x.`status`='1' AND x.`id`='$prid'");
    $fthpr = mysqli_fetch_object($getpr);
    $getempcodedtls = mysqli_query($con, "SELECT y.id as empID, y.fullname as name ,x.department_id as dep,x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' UNION (SELECT y.id as empID, y.fullname as name ,x.department_id as dep,x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
    $getempcode = mysqli_fetch_object($getempcodedtls);

    $ex_rate = getDtls($con, 'ex_rate', 'fin_payment_request_supplier', 'payreq_id', $prid);
    $req_amt = getDtls($con, 'req_amt', 'fin_payment_request_supplier', 'payreq_id', $prid);

    $final_req_amt = (float)$ex_rate * (float)$req_amt;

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

// santosh 
$currency_symbols = [
    'INR'  => 'Rs ',
    'USD'  => '$ ',
    'EURO' => '€ ',
    'GBP'  => '£ ',
    'CNY'  => '¥ ',
    'RUB'  => '₽ ',
];

$currency_key = strtoupper(trim((string) $fthpr->currency));
if ($currency_key === '') {
    $currency_key = 'INR';
}
$currency_icon = $currency_symbols[$currency_key] ?? '';
?>
<title>Supplier payment request</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 font-weight-bold text-center">
                    View Payment Request Details

                    <?php if ($fthpr->currency !== 'INR'): ?>
                        <span class="label label-info">
                            <i class="fa fa-globe"></i> Overseas Payment Request
                        </span>
                    <?php endif; ?>

                    <?php if ($fthpr->emergency_pay == '1'): ?>
                        <span class="p-3 blinking-text" style="font-size:14px;">
                            <i class="fa fa-exclamation-triangle"></i> URGENT PAYMENT REQUEST
                        </span>
                    <?php endif; ?>

                    <a onclick="window.history.go(-1);" class="float-right">
                        <i class="fa-duotone fa-square-left fa-xl"></i>
                    </a>
                </h4>
            </div>
        </div>
        <!-- /.row -->
        <div class="row <?php if ($fthpr->emergency_pay == '1') { ?> viewpage <?php } ?>">
            <?php if (isset($msg)) {
                echo "<i style=color:#33D15B;>" . "<strong>" . $msg . "</strong>" . "</i>";
            } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Details
                        </h5>
                    </div>
                    <div class="panel-body">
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
                                    <label>Request Amount <?php if (!empty($fthsplr->currency) && $fthsplr->currency !== 'INR') { ?>(In Words) <?php } ?>:
                                    </label>
                                    <b class="clblue"><span><?php echo $currency_icon; ?></span>
                                        <?php
                                        $amount        = (float) preg_replace('/[^0-9.]/', '', (string) $fthpr->payreq_amt);
                                        $amountinwords = convertAmountToWords($amount, $fthpr->currency);

                                        // "Only /-" is an Indian style, so use it only for INR (or blank)
                                        $currency_key = strtoupper(trim((string) $fthpr->currency));
                                        $ending       = ($currency_key === '' || $currency_key === 'INR') ? 'Only /-' : 'Only';

                                        echo number_format($amount, 2, '.', '') . ' (' . htmlspecialchars($amountinwords) . ' ' . $ending . ')';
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
                    </div>
                    <!-- Supplier Details -->
                    <?php
                    if ($fthpr->payreqfor == "Supplier") {
                        $preqid = $_GET['id'];
                        $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname,sp.spname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z,`prj_subproject` sp WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND sp.id = x.sprjctnm AND x.`payreq_id`='$preqid'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                    ?>
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0">
                                    <i class="fa-duotone fa-file-invoice-dollar fa-beat"></i> Supplier Payment Request Details
                                </h5>
                            </div>
                            <div class="panel-body">
                                <div class="form-row">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Supplier Name: </label>
                                            <?php echo $fthsplr->supplier_name; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Supplier Debit/Credit Balance: </label>
                                            &#x20B9; <?php echo $fthsplr->dcbal; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Supplier Credit Limit: </label>
                                            &#x20B9; <?php echo $fthsplr->crlim; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Supplier InProcess Amount: </label>
                                            &#x20B9; <?php echo $fthsplr->inprocessAmntS; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Supplier Balance Amount: </label>
                                            &#x20B9; <?php echo $fthsplr->balnceAmntSuplr; ?>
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
                                            <label>Sub Project Name: </label>
                                            <?php echo $fthsplr->spname; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project value: </label>
                                            <?php echo $fthsplr->prj_value_amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project Credit Limit: </label>
                                            <?php echo $fthsplr->prj_credit_lmt_amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project Debit/Credit Balance: </label>
                                            <?php echo $fthsplr->prj_drCr_blnc_amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project Inprocess Amount: </label>
                                            <?php echo $fthsplr->prj_inprcs_amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project Balance : </label>
                                            <?php echo $fthsplr->prj_blnc_amnt; ?>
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

                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Message: </label>
                                            <?php echo $fthsplr->reqmsg; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0">
                                    <i class="fa-duotone fa-user-check fa-beat"></i> Beneficiary Details
                                </h5>
                            </div>
                            <div class="panel-body">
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
                                                <td class="clblue"><?php echo $bene_id; ?></td>
                                                <td class="clblue"><?php echo $details['beneficiary_name']; ?></td>
                                                <td class="clblue"><?php echo $details['subtype_name']; ?></td>
                                                <td class="clblue"><?php echo $details['accunt_type']; ?></td>
                                                <td class="clblue"><?php echo $details['account_no']; ?></td>
                                                <td class="clblue"><?php echo $details['bankname']; ?></td>
                                                <td class="clblue"><?php echo $details['ifsccode']; ?></td>
                                                <td class="clblue"><?php echo $details['branchname']; ?></td>
                                            </tr>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                            <!-- Beneficiary Details END -->
                            <div class="clearfix"></div>
                            <div class="panel-body">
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
                                                <th>Currency</th>
                                                <?php if (!empty($fthsplr->currency_cd) && $fthsplr->currency_cd !== 'INR') { ?>
                                                    <th>Exchange Rate</th>
                                                    <!-- <th>Request Amounts</th> -->
                                                <?php } ?>
                                                <th>Request Amounts</th>
                                                <th>Paid</th>
                                                <th>Inprocess Amount</th>
                                                <th>Balance</th>
                                                <?php if (!empty($fthsplr->currency_cd) && $fthsplr->currency_cd !== 'INR') { ?>
                                                    <th>PO Balance (In INR)</th>
                                                <?php } ?>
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

                                            $paidamount = mysqli_query($con, "SELECT po_paid as paid_sum FROM fin_payment_request_supplier where `payreq_id`='$preqid'");

                                            $paidamt = mysqli_fetch_object($paidamount);

                                            $po_inprocess = mysqli_query($con, "SELECT po_inprocess FROM fin_payment_request_supplier where `payreq_id`='$preqid'");

                                            $po_inprocessamt = mysqli_fetch_object($po_inprocess);

                                            $po_balance = mysqli_query($con, "SELECT balance,po_balance FROM fin_payment_request_supplier where `payreq_id`='$preqid'");

                                            $po_balanceamt = mysqli_fetch_object($po_balance);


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
                                                        if ($prj_nm) { ?>
                                                            <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $pr_ftch->prj_id; ?>" />
                                                        <?php echo  $prj_nm;
                                                        } else { ?>
                                                            <input type="hidden" name="prj_id" id="prj_id" value="" />
                                                        <?php
                                                            echo  "Not Available";
                                                        }

                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $sprj_nm = $fthspnm->spname;
                                                        if ($sprj_nm) { ?>
                                                            <input type="hidden" name="sprj_id" id="sprj_id" value="<?php echo $pr_ftch->sp_id; ?>" />
                                                        <?php echo  $sprj_nm;
                                                        } else { ?>
                                                            <input type="hidden" name="sprj_id" id="sprj_id" value="" />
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
                                                    <td><?php echo $fthsplr->currency_cd; ?></td>
                                                    <?php if (!empty($fthsplr->currency_cd) && $fthsplr->currency_cd !== 'INR') { ?> <td> <?php echo $fthsplr->ex_rate; ?></td>
                                                        <!-- <td> <span><?php //echo $currency_icon; ?></span><?php //echo $fthsplr->req_amt; ?></td> -->
                                                    <?php } ?>
                                                    <td>
                                                        <span><?php echo $currency_icon; ?></span><?php
                                                                                                    echo number_format((float)$fthsplr->po_req_amnt, 2, '.', '');

                                                                                                    ?>
                                                    </td>
                                                    <td>
                                                        <span><?php echo $currency_icon; ?></span><?php if ($paidamt->paid_sum != '') {
                                                                                                        echo number_format((float)$paidamt->paid_sum, 2, '.', '');
                                                                                                    } else {
                                                                                                        echo "0.00";
                                                                                                     } ?>
                                                    </td>
                                                    <td>
                                                        <span><?php echo $currency_icon; ?></span><?php if ($po_inprocessamt->po_inprocess != '') {
                                                                                                        $process = $po_inprocessamt->po_inprocess;
                                                                                                        echo number_format((float)$process, 2, '.', '');
                                                                                                    } else {
                                                                                                        $process = '0.00';
                                                                                                        echo number_format((float)$process, 2, '.', '');
                                                                                                    } ?>
                                                    </td>

                                                    <td>
                                                        <span><?php echo $currency_icon; ?></span><?php $balance = $po_balanceamt->balance;
                                                                                                    echo number_format((float)$balance, 2, '.', ''); ?>
                                                    </td>
                                                    <?php if (!empty($fthsplr->currency_cd) && $fthsplr->currency_cd !== 'INR') { ?>
                                                        <td> <span>Rs </span><?php echo number_format((float)$po_balanceamt->po_balance, 2, '.', '');; ?></td>
                                                    <?php } ?>
                                                </tr>
                                            </tbody>
                                        <?php $i++;
                                            unset($sum_ttl);
                                        } ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- PR Details here-->
                        <fieldset>
                            <div id="prdetails" class="bg-light border rounded p-2" data-toggle="collapse" data-target="#prdetailsdiv" style="cursor:pointer;">
                                <span class="text-primary font-weight-bold" style="font-size:12px;">
                                    <i class="fas fa-chevron-right mr-1"></i>
                                    Click Here To See PR Details
                                </span>
                            </div>
                            <div id="prdetailsdiv" class="col-lg-12 collapse">
                                <div class="bg-dark text-white rounded px-3 py-2 mb-3">
                                    <h5 class="font-weight-bold m-0">
                                        <i class="fa-duotone fa-clipboard-list fa-beat mr-2" style="padding-left: 10px;"></i> PR Details
                                    </h5>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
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
                                                        &#x20B9;<?php $process = $fthprs->process_amt;
                                                                echo number_format((float)$process, 2, '.', ''); ?>

                                                    </td>
                                                    <td>&#x20B9; <?php $balanc = $fthprs->remain_bal;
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
                                                <th> <?php //echo $fthsplr->ttl_paid_amt; 
                                                        ?></th>
                                                <th><?php //echo $fthsplr->ttl_balance; 
                                                    ?></th>
                                                <th><?php //echo $fthsplr->ttl_balance; 
                                                    ?></th>
                                            </tr>
                                        </tbody>
                                    </table>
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
                        <!-- <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12"> -->
                        <div class="form-group" id="imgDiv">
                            <div class="panel-heading bg-dark">
                                <h6 style="color: #2bc59b;">Bill_Meet Attachment</h6>
                            </div>
                            <!-- <legend>
                                    <h6><strong style="color: #2bc59b;">Bill_Meet Attachment</strong></h6>
                                </legend> -->
                            <div class="panel-body">
                                <div class="d-flex flex-wrap">
                                    <?php
                                    $otherarr = $fthpr->attachments;
                                    $expldotherarr = explode(",", $otherarr);

                                    foreach ($expldotherarr as $other_value) {
                                        $file_extension = strtolower(pathinfo($other_value, PATHINFO_EXTENSION));
                                        if ($file_extension == 'jpg' || $file_extension == 'jpeg' || $file_extension == 'png' || $file_extension == 'gif') {
                                    ?>
                                            <div class="p-2">
                                                <img src="../uploads/supplierpayment/<?php echo $other_value; ?>" class="img-thumbnail"
                                                    width="150" height="100" alt="BillMeet Data">
                                            </div>
                                        <?php
                                        } elseif ($file_extension == 'pdf') {
                                        ?>
                                            <div class="p-2">
                                                <a href="../uploads/supplierpayment/<?php echo $other_value; ?>" target="_blank">
                                                    <p><?php echo $other_value ?></p>
                                                </a>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <div class="p-2">
                                                <p>No Attachment Found</p>
                                            </div>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <!-- </div> -->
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
                            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> -->
                            <!-- <div class="panel panel-default"> -->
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
                            <!-- </div> -->
                            <!-- </div> -->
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
                                // $url = 'finance/Pending_apvl_payReq/Supplier_payRequest.php';
                                $url = 'finance/payapproval_supplier.php';
                                $menuid = getMenuById($con, $url);
                                $totalstage = getTotalapprovalstage($con, $menuid);
                                $parallel_stage =  $gtdtls->parallel_stage;
                                //$parallel_approver_id =  $gtdtls->parallel_approver_id;
                                $stage = $gtdtls->current_aprvl_stage;
                                $status_ap = $gtdtls->payreq_status;
                                $request_amount = $gtdtls->payreq_amt;
                                $gettable = 'fin_payreq_aprvl_msg';
                                $colfield1 = 'allpayreqid';
                                $colfield2 = 'stat_msg_by';
                                $colfield3 = 'payreq_status';
                                $project_id = $fthsplr->prjctnm;
                                $subproj_id = $fthsplr->sprjctnm;
                                $orgn_id = $fthpr->organisation_id;
                                $stageColumnHistory = "reqaprvstg";
                                $created_by = $gtdtls->payreq_by_id;
                                $dept_id = getdeptid($con, $created_by);
                                $refdata1 = $all_payreq_id;
                                $group_id_nm = "group_id";
                                $tblid = 'id';
                                $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
                                $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
                                $action_button_show = checkbutton($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id);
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
                                                            <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','approved','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>', '<?php echo $subproj_id; ?>', '<?php echo $dept_id; ?>', '<?php echo $created_by; ?>', '<?php echo $orgn_id; ?>','<?php echo $group_id; ?>')">Approve</button>
                                                            <button class="btn btn-info mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','hold','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>', '<?php echo $subproj_id; ?>', '<?php echo $dept_id; ?>', '<?php echo $created_by; ?>', '<?php echo $orgn_id; ?>','<?php echo $group_id; ?>')">Hold</button>
                                                            <button class="btn btn-warning mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','recheck','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>', '<?php echo $subproj_id; ?>', '<?php echo $dept_id; ?>', '<?php echo $created_by; ?>', '<?php echo $orgn_id; ?>','<?php echo $group_id; ?>')">Recheck</button>
                                                            <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>', '<?php echo $subproj_id; ?>', '<?php echo $dept_id; ?>', '<?php echo $created_by; ?>', '<?php echo $orgn_id; ?>','<?php echo $group_id; ?>')">Reject</button>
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
                                                            <button class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','release','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>', '<?php echo $subproj_id; ?>', '<?php echo $dept_id; ?>', '<?php echo $created_by; ?>', '<?php echo $orgn_id; ?>','<?php echo $group_id; ?>')">Release</button>
                                                            <button class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','Supplier','<?php echo $all_payreq_id; ?>','<?php echo $pay_req_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>','<?php echo $request_amount ?>','<?php echo $project_id; ?>', '<?php echo $subproj_id; ?>', '<?php echo $dept_id; ?>', '<?php echo $created_by; ?>', '<?php echo $orgn_id; ?>','<?php echo $group_id; ?>')">Reject</button>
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

            if (in_array($sessionid, $first) && $fthpr->bank_payment_sts == "0" && $payrquest_status == '1' && $fthpr->payment_status == "0") {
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
                $thirdappvid = $sessionid;
                $apprvstg = "1";
                $rejstg = "6";
            }
            ?>
            <?php
            include '../banking_payment_approval_trail.php';
            include '../../Pending_apvl_payReq/banking_overseas_payment/overseas_banking_trail.php';
            if ($show == "1" && $fthpr->currency == 'INR') { ?>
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
                                                    <?php if (in_array($sessionid, $first) && $fthpr->bank_payment_sts == "0" && $fthpr->payment_status == "0") { ?>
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
                                                        <input type="" readonly class="form-control" value="<?php echo $bnk_nm;
                                                                                                            echo " / ";
                                                                                                            echo $bnk; ?>">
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
            <?php } else if ($show == "1" && $fthpr->currency !== 'INR') { ?>
                <div class="col-lg-12 mt-3">
                    <div class="border rounded px-3 py-2">
                        <h5 class="font-weight-bold m-0 text-dark">
                            <i class="fa fa-globe mr-2"></i>
                            <strong>Overseas Payment Approval</strong>
                        </h5>
                    </div>

                    <div class="row mt-3" id="approvalActionButtons">

                        <div class="col-sm-3">
                            <button type="button"
                                class="btn btn-success form-control"
                                id="approveBtn">
                                <i class="fa fa-check mr-1"></i> Approve
                            </button>
                        </div>

                        <div class="col-sm-3">
                            <button type="button"
                                class="btn btn-danger form-control"
                                id="rejectBtn">
                                <i class="fa fa-times mr-1"></i> Reject
                            </button>
                        </div>

                    </div>
                </div>

                <?php if ($frstappvid == $sessionid && $fthpr->bank_payment_sts == "0" && $fthpr->payment_status == "0") { ?>
                    <div class="col-lg-12 mt-3" id="firstApproverForm" style="display:none;">
                        <div class="panel-body">
                            <form method="POST" enctype="multipart/form-data" id="overseasApprovalForm">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Bank Account</label><span class="required">*</span>
                                            <select name="accunt_name" id="accunt_name" class="form-control select2">
                                                <option value=''>--Select Account Name--</option><?php
                                                                                                    $accntnm_qry = "SELECT id, accnm FROM fin_bankaccount WHERE status = '1' ORDER BY accnm ASC";
                                                                                                    $res = mysqli_query($con, $accntnm_qry);
                                                                                                    while ($row = mysqli_fetch_object($res)) {
                                                                                                        echo "<option value='{$row->id}'>{$row->accnm}</option>";
                                                                                                    }
                                                                                                    ?>
                                            </select>
                                            <span id="accunt_name_error" class="modal_error required"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold" for="acc_num">Account Number</label><span class="required">*</span>
                                            <input type="text" name="acc_num" id="acc_num" class="form-control" readonly>
                                            <small id="subtype_error" class="modal_error"></small>
                                            <span id="acc_num_error" class="modal_error required"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Exchange Rate</label><span class="required">*</span>
                                            <input type="text" name="exchange_rate" id="exchange_rate" class="form-control" value="<?php echo $ex_rate; ?>">
                                            <span id="exchange_rate_error" class="modal_error required"></span>
                                        </div>
                                    </div>

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Request Amount</label><span class="required">*</span>
                                            <input type="text" name="req_amount" id="req_amount" class="form-control" value="<?php echo $req_amt; ?>">
                                            <span id="req_amount_error" class="modal_error required"></span>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Final Request Amount</label><span class="required">*</span>
                                            <input type="text" name="final_amount" id="final_amount" class="form-control" readonly value="<?php echo $final_req_amt; ?>">
                                            <span id="final_amount_error" class="modal_error required"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Attachment</label><span class="required">*</span>
                                            <input type="file" name="attachment" id="attachment" class="form-control-file" accept="image/jpeg,image/png,image/gif,image/webp">
                                            <small id="subtype_error" class="modal_error"></small>
                                            <span id="attachment_error" class="modal_error required"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Remark</label><span class="required">*</span>
                                            <textarea name="remark" id="remark" class="form-control" rows="1"></textarea>
                                            <small id="subtype_error" class="modal_error"></small>
                                            <span id="remark_error" class="modal_error required"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group mt-3">
                                            <button type="submit" class="form-control btn btn-success">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php  } else { ?>

                    <div class="col-lg-12 mt-3" id="otherApproverForm" style="display:none;">
                        <form method="POST" enctype="multipart/form-data" id="otherOverseasApprovalForm">
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Attachment</label>
                                        <input type="file"
                                            name="attachment"
                                            id="other_attachment"
                                            class="form-control-file"
                                            accept="image/jpeg,image/png,image/gif,image/webp">

                                        <span id="other_attachment_error" class="modal_error"></span>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Remark</label>
                                        <span class="required">*</span>

                                        <textarea name="remark"
                                            id="remark"
                                            class="form-control"
                                            rows="1"></textarea>

                                        <span id="remark_error" class="modal_error required"></span>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group mt-3">
                                        <button type="submit"
                                            class="btn btn-success form-control">
                                            <i class="fa fa-check mr-1"></i>
                                            Submit Approval
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </form>

                    </div>

                <?php } ?>
                <div class="col-lg-12 mt-3" id="rejectSection" style="display:none;">
                    <div class="border rounded px-3 py-2">
                        <h5 class="font-weight-bold m-0 text-danger">
                            <i class="fa fa-times-circle mr-2"></i>
                            <strong>Reject Payment Request</strong>
                        </h5>
                    </div>

                    <form method="POST" enctype="multipart/form-data" id="rjectForm">
                        <div class="row">

                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label class="font-weight-bold">Reject Remark</label>
                                    <span class="required">*</span>

                                    <textarea name="remark"
                                        id="remark"
                                        class="form-control"
                                        rows="1"></textarea>

                                    <span id="remark_error"
                                        class="modal_error required"></span>
                                </div>
                            </div>

                            <div class="col-sm-3">
                                <div class="form-group mt-3">
                                    <button type="submit"
                                        class="btn btn-danger form-control">
                                        <i class="fa fa-times-circle mr-1"></i>
                                        Reject
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            <?php }
            if (in_array($fthpr->bank_payment_sts, ["4", "5", "6"]) && in_array($sessionid, explode(",", $fetchqapprv1->repayment_apprv))) {
            ?>
                <div class="col-lg-12 mt-3">
                    <div class="border rounded px-3 py-2">
                        <h5 class="font-weight-bold m-0 text-success"><i class="fa fa-check-circle mr-2"></i><strong>Repayment Review</strong></h5>
                    </div>

                    <form method="POST" enctype="multipart/form-data" id="repaymentOverseasApprovalForm">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label class="font-weight-bold">Attachment</label>
                                    <input type="file" name="attachment" id="other_attachment" class="form-control-file" accept="image/jpeg,image/png,image/gif,image/webp">
                                    <span id="other_attachment_error" class="modal_error"></span>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label class="font-weight-bold">Remark</label>
                                    <span class="required">*</span>
                                    <textarea name="remark" id="remark" class="form-control" rows="1"></textarea>
                                    <span id="remark_error" class="modal_error required"></span>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group mt-3">
                                    <button type="submit" class="btn btn-success form-control"><i class="fa fa-check mr-1"></i> Submit Approval</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            <?php
            }
            if (($fthpr->bank_payment_sts == "4" || $fthpr->bank_payment_sts == "5" || $fthpr->bank_payment_sts == "6") && $fetchqapprv1->repayment_apprv == $sessionid && $fthpr->currency == 'INR') {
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
                                        <div class="table-responsive">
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
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader">
    </div>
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

    function actionfunction(menuid, action, requestfor, rowid, payrequestid, status, stageno, request_amount = '', project_id = '', subproj_id = '', dept_id = '', reqby_id = '', orgn_id = '', group_id = '') {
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
            } else if (action == 'recheck') {
                $textmessage = 'Successfully Recheck !';
                $actionmessage = "Do you want to recheck the Payment Request!";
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
                        'request_amount': request_amount,
                        'orgn_id': orgn_id,
                        'reqby_id': reqby_id,
                        'dept_id': dept_id,
                        'subproj_id': subproj_id,
                        'project_id': project_id,
                        'group_id': group_id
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
                                <?php if ($types == 'listing') { ?>
                                    window.location.href = "<?php echo SITE_URL; ?>/basic/finance/payment/mngpayrequest.php";
                                <?php } else if ($types == 'mylisting') { ?>
                                    window.location.href = "<?php echo SITE_URL; ?>/basic/finance/payment/mngmypayreq.php";
                                <?php } else if ($types == 'pendings') { ?>
                                    window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                                <?php } else if ($types == 'holds') { ?>
                                    window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                                <?php } else { ?>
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

    // Santosh || Overseas Supplier
    $("#approveBtn").on("click", function() {
        $("#approvalActionButtons").hide();

        <?php if ($frstappvid == $sessionid && $fthpr->bank_payment_sts == "0" && $fthpr->payment_status == "0") { ?>
            $("#firstApproverForm").show();
        <?php } else { ?>
            $("#otherApproverForm").show();
        <?php } ?>
    });

    $("#rejectBtn").on("click", function() {
        $("#approvalActionButtons").hide();

        $("#firstApproverForm").hide();
        $("#otherApproverForm").hide();

        $("#rejectSection").show();
    });

    $('#accunt_name').on('change', function() {

        const accuntnm_id = $(this).val();

        $.ajax({
            type: 'POST',
            url: '<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/banking_overseas_payment/action.php',
            data: {
                accuntnm_id: accuntnm_id,
                action: "fetchAccountNumber"
            },
            dataType: 'json',

            beforeSend: function() {
                $('.erp-loader').html(`<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>`);
            },

            success: function(data) {

                if (data.error) {
                    swal({
                        title: 'Error',
                        text: data.error,
                        type: 'error',
                        confirmButtonColor: '#d33'
                    });
                    return;
                }

                if (data && Object.keys(data).length > 0) {
                    $('#acc_num').val(data.accunt_num || '');
                } else {
                    $('#acc_num').val('No Data Found');
                }
            },

            error: function(xhr) {

                console.log(xhr.responseText);

                $('#acc_num').val('Error loading data').prop('disabled', false);
            },

            complete: function() {
                $('.erp-loader').html('');
            }
        });
    });

    $(document).ready(function() {
        function calculateFinalAmount() {
            var exchangeRate = parseFloat($("#exchange_rate").val()) || 0;
            var requestAmount = parseFloat($("#req_amount").val()) || 0;

            var finalAmount = exchangeRate * requestAmount;

            $("#final_amount").val(finalAmount.toFixed(2));
        }

        $("#exchange_rate, #req_amount").on("input", calculateFinalAmount);

        calculateFinalAmount();

        submitOverseasApproval("overseasApprovalForm");

        submitOverseasApproval("otherOverseasApprovalForm", {
            bankAccount: false,
            accountNumber: false,
            exchangeRate: false,
            requestAmount: false,
            finalAmount: false
        });

        submitOverseasApproval("rjectForm", {
            bankAccount: false,
            accountNumber: false,
            exchangeRate: false,
            requestAmount: false,
            finalAmount: false
        });

        submitOverseasApproval("repaymentOverseasApprovalForm", {
            bankAccount: false,
            accountNumber: false,
            exchangeRate: false,
            requestAmount: false,
            finalAmount: false
        });

    });

    function submitOverseasApproval(formId, options = {}) {
        $("#" + formId).on("submit", function(e) {
            e.preventDefault();

            var form = this;
            var $form = $(form);

            $form.find(".modal_error").html("").hide();
            $form.find(".form-control, .form-control-file").css("border", "");

            let isValid = true;

            let accunt_name = $form.find("#accunt_name").val()?.trim() || "";
            let acc_num = $form.find("#acc_num").val()?.trim() || "";
            let exchange_rate = $form.find("#exchange_rate").val()?.trim() || "";
            let req_amount = $form.find("#req_amount").val()?.trim() || "";
            let final_amount = $form.find("#final_amount").val()?.trim() || "";
            let attachment = $form.find("#attachment")[0]?.files.length || 0;
            let remark = $form.find("#remark").val()?.trim() || "";

            function showError(field, errorField, message) {
                $form.find(errorField).html(message).show().delay(6000).fadeOut();
                $form.find(field).css("border", "1px solid #ec1313").focus();

                setTimeout(function() {
                    $form.find(field).css("border", "");
                }, 6000);

                isValid = false;
            }

            /* Bank Account */
            if (options.bankAccount !== false && accunt_name === "") {
                $form.find("#accunt_name_error").html("Please select bank account.").show().delay(6000).fadeOut();

                $form.find("#accunt_name").next(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");

                setTimeout(function() {
                    $form.find("#accunt_name").next(".select2-container").find(".select2-selection").css("border", "");
                }, 6000);

                isValid = false;
            }

            /* Account Number */
            if (options.accountNumber !== false && acc_num === "") {
                showError("#acc_num", "#acc_num_error", "Account number is required.");
            }

            /* Exchange Rate */
            if (options.exchangeRate !== false && exchange_rate === "") {
                showError("#exchange_rate", "#exchange_rate_error", "Exchange rate is required.");
            } else if (options.exchangeRate !== false && (!/^\d+(\.\d+)?$/.test(exchange_rate) || parseFloat(exchange_rate) <= 0)) {
                showError("#exchange_rate", "#exchange_rate_error", "Please enter a valid exchange rate.");
            }

            /* Request Amount */
            if (options.requestAmount !== false && req_amount === "") {
                showError("#req_amount", "#req_amount_error", "Request amount is required.");
            } else if (options.requestAmount !== false && (!/^\d+(\.\d+)?$/.test(req_amount) || parseFloat(req_amount) <= 0)) {
                showError("#req_amount", "#req_amount_error", "Please enter a valid request amount.");
            }

            /* Final Amount */
            if (options.finalAmount !== false && final_amount === "") {
                showError("#final_amount", "#final_amount_error", "Final request amount is required.");
            } else if (options.finalAmount !== false && (!/^\d+(\.\d+)?$/.test(final_amount) || parseFloat(final_amount) <= 0)) {
                showError("#final_amount", "#final_amount_error", "Please enter a valid final request amount.");
            }

            /* Attachment */
            if (formId === "overseasApprovalForm" && attachment === 0) {
                showError("#attachment", "#attachment_error", "Attachment is required.");
            }

            /* Attachment - OPTIONAL */
            if (attachment > 0) {
                let file = $form.find("#attachment")[0].files[0];

                let allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];

                if (!allowedTypes.includes(file.type)) {
                    showError("#attachment", "#attachment_error", "Only JPG, PNG, GIF or WEBP images are allowed.");
                } else if (file.size > 5 * 1024 * 1024) {
                    showError("#attachment", "#attachment_error", "Attachment size must be less than 5 MB.");
                }
            }

            /* Remark - REQUIRED */
            if (options.remark !== false && remark === "") {
                showError("#remark", "#remark_error", "Remark is required.");
            }

            if (!isValid) {
                return false;
            }

            var formData = new FormData(form);

            formData.append("form_session_id", "<?php echo $_SESSION['ERP_SESS_ID']; ?>");
            formData.append("payreq_id", "<?php echo $prid; ?>");

            var approvalType = formId === "overseasApprovalForm" ?
                "first_approver" :
                formId === "otherOverseasApprovalForm" ?
                "other_approver" :
                formId === "rjectForm" ?
                "reject" :
                formId === "repaymentOverseasApprovalForm" ?
                "repayment" :
                "";

            formData.append("approval_type", approvalType);
            if (formId === "rjectForm") {
                formData.append("approval_status", "<?php echo $rejstg; ?>");
            } else if (formId === "repaymentOverseasApprovalForm") {
                formData.append("approval_status", "0");
            } else {
                formData.append("approval_status", "<?php echo $apprvstg; ?>");
            }

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/banking_overseas_payment/submit_bank_approval.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,

                beforeSend: function() {
                    $("#preloader-background").remove();

                    $("body").append(
                        '<div id="preloader-background">' +
                        '<div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>' +
                        '<svg id="centre-logo" width="0.833in" height="0.931in">' +
                        '<image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />' +
                        '</svg>' +
                        '</div>'
                    );
                },

                success: function(data) {
                    console.log(data);

                    try {
                        var obj = typeof data === "object" ? data : JSON.parse(data);

                        if (obj.status === "session_expired") {
                            window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
                            return;
                        }

                        if (obj.status === "success") {
                            alert(obj.message || "Payment approved successfully.");
                            location.reload();
                        } else {
                            alert(obj.message || "Failed to process payment approval.");
                        }
                    } catch (e) {
                        console.log("Invalid JSON response:", data);
                        alert("Invalid response received from server.");
                    }
                },

                error: function(xhr, status, error) {
                    console.log("AJAX Error:", error);
                    console.log(xhr.responseText);
                    alert("Failed to submit payment approval.");
                },

                complete: function() {
                    $("#preloader-background").remove();
                }
            });
        });
    }
</script>