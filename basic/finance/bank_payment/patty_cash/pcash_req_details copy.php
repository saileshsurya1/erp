<?php
require_once('../../../config.php');

function getBeneficiaryAccWithDetails($con, $beneficiaryId, $subtype = '')
{
    $beneficiaryId = mysqli_real_escape_string($con, $beneficiaryId);

    $q = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtype) AND `beneficiary_nm` = '" . $beneficiaryId . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");

    $benedeatils = mysqli_fetch_object($q);
    return $benedeatils;
}

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
$reqid = $_POST['reqid'];
$reqfor = $_POST['reqfor'];
$mode = $_POST['mode'];

$paybutton = "Click For payment";

// // Sql Query and Fetch information for Petty Cash-------------------------------------------------


$sqlquery = "SELECT x.*, x.id AS patty_pay_id, o.organisation, p.pname, sp.spname, emp.fullname AS createdby_name, cred.fullname AS Creditor_name, fg.subtypenm FROM fin_patty_cash_request AS x LEFT JOIN prj_organisation AS o ON x.org_id = o.id LEFT JOIN prj_project AS p ON x.prj_id = p.id LEFT JOIN prj_subproject AS sp ON x.subprj_id = sp.id LEFT JOIN mstr_emp AS emp ON emp.id = x.created_by LEFT JOIN mstr_emp AS cred ON cred.id = x.payment_creditor LEFT JOIN fin_grouping_subtype AS fg ON fg.id = x.head  WHERE x.id = '$reqid'";

$querydetails = mysqli_query($con, $sqlquery);
$fetch = mysqli_fetch_object($querydetails);
// echo json_encode($fetch);
// exit;


$reqfor = ($fetch->payment_request_for == '1') ? 'Petty Cash' : 'NA';
$bank_branch         = $fetch->bank_branch ?: 'NA';
$organisation        = $fetch->organisation  ?: 'NA';
$pname               = $fetch->pname  ?: 'NA';
$spname              = $fetch->spname  ?: 'NA';
$head                = $fetch->head  ?: 'NA';
$patty_acc_number    = $fetch->patty_acc_number  ?: 'NA';
$patty_operator      = $fetch->patty_operator ?: 'NA';
$patty_maxlimit      = $fetch->patty_maxlimit ?: 'NA';
$req_amount          = $fetch->req_amount  ?: 'NA';
$unique_id           = $fetch->unique_id  ?: 'NA';



$beneObj = getBeneficiaryAccWithDetails($con, $fetch->payment_creditor, $fetch->head);
$bankName = $beneObj->banknm ? $beneObj->banknm : 'Not Available';
$bankBranch = $beneObj->branchnam ? $beneObj->branchnam : 'Not Available';
$ifscCode = $beneObj->domtic_ifsc ? $beneObj->domtic_ifsc : 'Not Available';
$beneCode = $beneObj->benecode ? $beneObj->benecode : 'Not Available';


// echo json_encode($fetch);



$from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
$to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
$from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
$to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
$from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
$to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';


$from_acc_name_id = $fetch->from_acc_name_id;
$to_acc_name_id  = $fetch->to_acc_name_id;
$from_acc_number = !empty($fetch->from_acc_number) ? $fetch->from_acc_number : 'Not Available';
$to_acc_number   = !empty($fetch->to_acc_number) ? $fetch->to_acc_number : 'Not Available';


$defaultType = '<span style="color:red;">Not Available</span>';

$from_type = $accountTypes[$fetch->fromaccount_type] ?? $defaultType;
$to_type   = $accountTypes[$fetch->toaccount_type] ?? $defaultType;

//===== Get From Bank Name
if ($fetch->fromaccount_type == '1') {
    $from_bnk = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
} else if ($fetch->fromaccount_type == '2') {
    $sql_wc = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$fetch->from_bank_name_id' LIMIT 1");
    if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
        $row = mysqli_fetch_object($sql_wc);
        $from_bnk = $row->bnkname;
    } else {
        $from_bnk = 'Not Available';
    }
} else {
    $from_bnk = 'Not Available';
}

//==== Get To Bank Name
if ($fetch->toaccount_type == '1') {
    $to_bnk = !empty($fetch->to_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
    $to_ifsc = !empty($fetch->to_bank_name_id) ? getDtls($con, 'ifsc', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
    $to_branch = !empty($fetch->to_bank_name_id) ? getDtls($con, 'branch', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
} else if ($fetch->toaccount_type == '2') {
    $sql_wc = mysqli_query($con, "SELECT x.id, x.bnkname, x.bnkbranchnm, x.ifsc FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$fetch->to_bank_name_id' LIMIT 1");
    if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
        $row = mysqli_fetch_object($sql_wc);
        $to_bnk = $row->bnkname;
        $to_ifsc = $row->ifsc;
        $to_branch = $row->bnkbranchnm;
    } else {
        $to_bnk = 'Not Available';
        $to_ifsc = 'Not Available';
        $to_branch = 'Not Available';
    }
} else {
    $to_bnk = 'Not Available';
}
//==== Get From main Bank name
if ($fetch->fromaccount_type == '1') {
    $main_banknm_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$fetch->from_bank_id'");
    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
        $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
        $from_mainBnkNm = $ftch_mnbnknm->bankname;
    } else {
        $mainBnkNm = "Not Available";
    }
} else if ($fetch->fromaccount_type == '2') {
    $main_banknm_q = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x WHERE x.scndstg_apv='1' AND x.id ='$fetch->from_bank_id' ");
    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
        $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
        $from_mainBnkNm = $ftch_mnbnknm->alies_name;
    } else {
        $from_mainBnkNm = "Not Available";
    }
} else {
    $from_mainBnkNm = 'Not Available';
}
//==== Get to main Bank name
if ($fetch->toaccount_type == '1') {
    $main_banknm_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$fetch->to_bank_id'");
    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
        $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
        $to_mainBnkNm = $ftch_mnbnknm->bankname;
    } else {
        $to_mainBnkNm = "Not Available";
    }
} else if ($fetch->toaccount_type == '2') {
    $main_banknm_q = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$fetch->to_bank_id' ");
    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
        $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
        $to_mainBnkNm = $ftch_mnbnknm->alies_name;
    } else {
        $to_mainBnkNm = "Not Available";
    }
} else {
    $to_mainBnkNm = 'Not Available';
}
//==== Get From Account Name
if ($fetch->fromaccount_type == '1') {
    $from_bnk_acc = !empty($from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $from_acc_name_id) : 'Not Available';
} else if ($fetch->fromaccount_type == '2') {
    $acno_sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$from_acc_name_id' ");
    if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
        $row = mysqli_fetch_object($acno_sql);
        $from_bnk_acc = $row->alies_name;
    } else {
        $from_bnk_acc = "Not Available";
    }
} else {
    $from_bnk_acc = 'Not Available';
}
//==== Get To Account Name
if ($fetch->toaccount_type == '1') {
    $to_bnk_acc = !empty($to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $to_acc_name_id) : 'Not Available';
} else if ($fetch->toaccount_type == '2') {
    $acno_sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE x.scndstg_apv='1' AND x.id ='$to_acc_name_id' ");
    if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
        $row = mysqli_fetch_object($acno_sql);
        $to_bnk_acc = $row->alies_name;
    } else {
        $to_bnk_acc = "Not Available";
    }
} else {
    $to_bnk_acc = $defaultType;
}





$req_no = $fetch->request_num;
$transfer_amt = $fetch->transfer_amt;



// Sql Query and Fetch information for IFT-------------------------------------------------


?>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <!-- <fieldset> -->
                <legend>
                    <h5><b style="color: #2bc59b; margin-left: 20px;"><?php echo $reqfor; ?> Payment Request Details</b></h5>
                </legend>
                <?php if ($reqfor == 'Petty Cash') { ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request Number: </label>
                                <?= strtoupper($fetch->unique_id); ?>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organization Name: </label>
                                <?= $fetch->organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request By: </label>
                                <?=
                                $fetch->createdby_name;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request For: </label>
                                <?= $fetch->Creditor_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Total Amount: </label>
                                <?= $fetch->req_amount; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Expense Purpose: </label>
                                <?= $fetch->subtypenm; ?>
                            </div>
                        </div>
                    </div>
                <?php } else if ($reqfor == "Supplier") {
                    $org_id = $resultOrg->organisation_id; ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Supplier Name: </label>
                                <?php echo $resultdetails->supplier_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organization Name: </label>
                                <?php echo $resultOrg->organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Debit/Credit Balance: </label>
                                &#x20B9; <?php echo $resultdetails->dcbal; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Credit Limit: </label>
                                &#x20B9; <?php echo $resultdetails->crlim; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Project Name: </label>
                                <?php echo $resultdetails->pname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>PO Number: </label>
                                <?php echo $resultdetails->po_num; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>PO Date: </label>
                                <?php echo $resultdetails->podt; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>PO Amount: </label>
                                &#x20B9; <?php echo $resultdetails->poamt; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Transportation Amount: </label>
                                &#x20B9; <?php echo $resultdetails->trnsprtamt; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Inspection Amount: </label>
                                &#x20B9; <?php echo $resultdetails->inspcamt; ?>
                            </div>
                        </div>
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
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <label>Message: </label>
                                <?php echo $resultdetails->reqmsg; ?>
                            </div>
                        </div>
                    </div>
                <?php } else if ($reqfor == "Vendor") {
                    $org_id = $resultOrg->organisation_id; ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Vendor Name: </label>
                                <?php echo $resultdetails->vendor_name; ?>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organization Name: </label>
                                <?php echo $resultOrg->organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Debit/Credit Balance: </label>
                                &#x20B9; <?php echo $resultdetails->dtcrbal; ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Vendor Credit Limit: </label>
                                &#x20B9; <?php echo $resultdetails->crlimit; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Project Name: </label>
                                <?php echo $resultdetails->pname; ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Job Order Number: </label>
                                <?php echo $resultdetails->jobodrnum; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Job Order Value: </label>
                                &#x20B9; <?php echo $resultdetails->jobodrval; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Work Value: </label>
                                &#x20B9; <?php echo $resultdetails->workval; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Invoice Value: </label>
                                &#x20B9; <?php echo $resultdetails->invcval; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Amount Paid: </label>
                                &#x20B9; <?php echo $resultdetails->paidamt; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Amount pending: </label>
                                &#x20B9; <?php echo $resultdetails->amtpend; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request Amount: </label>
                                &#x20B9; <?php echo $resultdetails->payreq_amt; ?>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <label>Message: </label>
                                <?php echo $resultdetails->reqmsg; ?>
                            </div>
                        </div>
                    </div>
                <?php } else if ($reqfor == "Transporter") {
                    $org_id = $resultOrg->organisation_id; ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Transporter Name: </label>
                                <?php echo $resultdetails->transport_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organization Name: </label>
                                <?php echo $resultOrg->organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Debit/Credit Balance: </label>
                                &#x20B9; <?php echo $resultdetails->dt_cr_bal; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Credit Limit: </label>
                                &#x20B9; <?php echo $resultdetails->cr_lmt; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Project Name: </label>
                                <?php echo $resultdetails->pname; ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Sub Project Name: </label>
                                <?php echo $resultdetails->spname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Billing Milestone: </label>
                                <?php echo $resultdetails->sub_bms; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>PO Number: </label>
                                <?php echo $resultdetails->po_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Place From: </label>
                                <?php echo $resultdetails->plc_from; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Place To: </label>
                                <?php echo $resultdetails->place_to; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Distance: </label>
                                <?php echo $resultdetails->distance . " km"; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Material: </label>
                                <?php echo $resultdetails->material; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Material Weight: </label>
                                <?php echo $resultdetails->mat_weight . " kg"; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Total Amount: </label>
                                &#x20B9; <?php echo $resultdetails->amount; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Rate Per KM: </label>
                                &#x20B9; <?php echo $resultdetails->rate_per_km; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Rate Per KG: </label>
                                &#x20B9; <?php echo $resultdetails->rate_per_kg; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Advance Amount: </label>
                                &#x20B9; <?php echo $resultdetails->adv_amnt; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Final Amount: </label>
                                &#x20B9; <?php echo $resultdetails->final_amnt; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request Amount: </label>
                                &#x20B9; <?php echo $resultdetails->rqst_amnt; ?>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <label>Message: </label>
                                <?php echo $resultdetails->reqmsg; ?>
                            </div>
                        </div>
                    </div>
                <?php } else if ($reqfor == "Rent") {
                    $org_id = $resultdetails->org_id; ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organisation: </label>
                                <?php echo $resultdetails->organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Year: </label>
                                <?php echo $resultdetails->year; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Payment Month: </label>
                                <?php
                                $mnth = $resultdetails->month;
                                $timestamp = strtotime("{$mnth}/1/2030");
                                echo date("F", $timestamp);
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Payment For Month: </label>
                                <?php
                                $mnth = $resultdetails->month;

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

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Type: </label>
                                <?php echo $resultdetails->type; ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Purpose: </label>
                                <?php echo $resultdetails->purpose; ?>
                            </div>
                        </div>
                        <?php
                        $ownerdetaisl = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE id = " . $resultdetails->client);

                        $ownerdet = mysqli_fetch_object($ownerdetaisl);
                        $rentdetaisl = mysqli_query($con, "SELECT * FROM `rent_entry_details` WHERE rent_code = '" . $resultdetails->rnt_code . "'");

                        $rentdet = mysqli_fetch_object($rentdetaisl);

                        $paydate = $rentdet->pymnt_dt;

                        $paydate = explode("-", $paydate);

                        $paymentdate = $paydate[2] . "-" . $resultdetails->month . "-" . $resultdetails->year;

                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Rent Code : </label>
                                <?php echo $resultdetails->rnt_code; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Client : </label>
                                <?php echo $ownerdet->companynm; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Project : </label>
                                <?php echo $resultdetails->pname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Sub Project : </label>
                                <?php echo $resultdetails->spname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Place : </label>
                                <?php echo $rentdet->rent_place; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Amount : </label>
                                <?php echo $resultdetails->particularrate ?>
                            </div>
                        </div>

                    </div>
                <?php } else if ($reqfor == "Others") {
                    $org_id = $resultOrg->organisation_id; ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Head: </label>
                                <?php echo (!empty($resultdetails->subtypenm)) ? $resultdetails->subtypenm : 'Not Available'; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organization Name: </label>
                                <?php echo $resultOrg->organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Payment to be Credit to: </label>
                                <?php
                                if ($resultdetails->prtclr != 0) {
                                    $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$resultdetails->othrhead'");
                                    $res = mysqli_fetch_object($sql);
                                    $lnkwith = $res->lnkwith;
                                    $col_nm = $res->col_nm;
                                    $prclrid = $resultdetails->prtclr;
                                    $gtprtclr = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$prclrid'");
                                    $fthprtclr = mysqli_fetch_object($gtprtclr);
                                    $name = $fthprtclr->$col_nm;
                                    echo $name;
                                } else {
                                    echo "Not Available";
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request Amount: </label>
                                <?php echo !empty($resultdetails->reqst_amt) ? '&#x20B9; ' . $resultdetails->reqst_amt : 'Not Available'; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Project Name: </label>
                                <?php
                                $gtprtclr = mysqli_query($con, "SELECT pname FROM prj_project WHERE id='" . $resultdetails->prjid . "'");
                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                                echo !empty($fthprtclr->pname) ? $fthprtclr->pname : 'Not Available';
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <div class="form-group">
                                    <label>Sub project Name: </label>
                                    <?php
                                    $gtprtclr = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id='" . $resultdetails->subprj_id . "'");
                                    $fthprtclr = mysqli_fetch_object($gtprtclr);
                                    echo !empty($fthprtclr->spname) ? $fthprtclr->spname : 'Not Available';
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="customer_id">Responsible Person : </label>
                                <?php
                                $resid = $resultdetails->res_person;
                                $resname = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='" . $resid . "'");
                                $ro = mysqli_fetch_object($resname);
                                echo !empty($ro->fullname) ? $ro->fullname : 'Not Available';
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <label>Message/Remarks: </label>
                                <?php echo !empty($resultdetails->reqmsg) ? $resultdetails->reqmsg : 'Not Available'; ?>
                            </div>
                        </div>
                    </div>
                <?php } else if ($reqfor == "Expense") {
                    $org_id = $resultOrg->id; ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request Number: </label>
                                <?php echo $resultdetails->req_no; ?>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organization Name: </label>
                                <?php echo $resultOrg->organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request By: </label>
                                <?php
                                $emp_id = getDtls($con, 'id', 'mstr_emp', 'id', $resultdetails->req_by);
                                echo $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $emp_id);
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Request For: </label>
                                <?php
                                $emp_id = getDtls($con, 'id', 'mstr_emp', 'id', $resultdetails->req_for);
                                echo $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $emp_id);
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Total Amount: </label>
                                <?php echo $resultdetails->total_amount; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Expense Purpose: </label>
                                <?php echo $resultdetails->purpose; ?>
                            </div>
                        </div>
                    </div>
                <?php } else if ($reqfor == "HR") { ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>EMP ID: </label>
                                <?php echo $hr_resultdetails->employ_id; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Employee Name: </label>
                                <?php

                                echo $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $hr_resultdetails->emp_id);
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organisation: </label>
                                <?php

                                echo $organisation = getDtls($con, 'organisation', 'prj_organisation', 'id', $hr_resultdetails->org_nm);
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Department: </label>
                                <?php
                                $dept = $hr_resultdetails->department_id;
                                $deptp = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$dept'");
                                $ftpdept = mysqli_fetch_object($deptp);
                                echo $ftpdept->dept_name;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Location: </label>
                                <?php
                                $loc = $hr_resultdetails->location_id;
                                $locp = mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                                $ftploc = mysqli_fetch_object($locp);
                                echo $ftploc->lname;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Total Amount: </label>
                                <?php echo  $hr_resultdetails->net_pay; ?>
                            </div>
                        </div>
                    </div>
                <?php } else if ($reqfor == "Arrear_Assignment") {
                    $org_id = $arr_resultdetails->org_nm;

                ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>EMP ID: </label>
                                <?php echo $arr_resultdetails->employ_id; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Employee Name: </label>
                                <?php

                                echo $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $arr_resultdetails->emp_id);
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organisation: </label>
                                <?php

                                echo $organisation = getDtls($con, 'organisation', 'prj_organisation', 'id', $arr_resultdetails->org_nm);
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Department: </label>
                                <?php
                                $dept = $arr_resultdetails->department_id;
                                $deptp = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$dept'");
                                $ftpdept = mysqli_fetch_object($deptp);
                                echo $ftpdept->dept_name;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Location: </label>
                                <?php
                                $loc = $arr_resultdetails->location_id;
                                $locp = mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                                $ftploc = mysqli_fetch_object($locp);
                                echo $ftploc->lname;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Total Amount: </label>
                                <?php echo  $arr_resultdetails->net_pay; ?>
                            </div>
                        </div>
                    </div>
                <?php } else if ($reqfor == "Operator") {
                    $org_id = $resultdetails->organisation_id; ?>
                    <div class="form-row">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Organisation: </label>
                                <?php echo $resultdetails->organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Year: </label>
                                <?php echo $year_data; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Payment Month: </label>
                                <?php
                                $mnth = $month_data;
                                $timestamp = strtotime("{$mnth}/1/2030");
                                echo date("F", $timestamp);
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Payment For Month: </label>
                                <?php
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
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Client : </label>
                                <?php echo $operatorname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Project : </label>
                                <?php echo $prj_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Sub Project : </label>
                                <?php echo $subprj_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label>Amount : </label>
                                <?php echo $rqst_amount ?>
                            </div>
                        </div>

                    </div>

                <?php } ?>
                <!-- </fieldset> -->
                <div class="clearfix"></div>
                <legend>
                    <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
                </legend>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Beneficiary Name</th>
                                <th>Benecode</th>
                                <th>Account Type</th>
                                <th>Account Number</th>
                                <th>Bank Name</th>
                                <th>IFSC Code</th>
                                <th>Branch Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="text-align: center;">
                                <td>
                                    <?= $fetch->Creditor_name; ?>
                                </td>
                                <td>
                                    <?= $beneCode; ?>
                                </td>
                                <td>
                                    <?= $beneObj->accunt_type ? $beneObj->accunt_type : 'Not Available';
                                    ?>
                                </td>
                                <td>
                                    <?= $beneObj->account_no ? $beneObj->account_no : 'Not Available';;
                                    ?>
                                </td>
                                <td>
                                    <?= $beneObj->banknm ? $beneObj->banknm : 'Not Available';
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    if ($beneObj->accunt_type == 'Domestic') {
                                        $ifsc =  $beneObj->domtic_ifsc;
                                    } else if ($beneObj->accunt_type == 'International') {
                                        $ifsc =  $beneObj->swift_code;
                                    }
                                    echo $ifsc ? $ifsc : 'Not Available';
                                    ?>
                                </td>
                                <td>
                                    <?= $beneObj->branchnam ? $beneObj->branchnam : 'Not Available';
                                    ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <?php
                if (!empty($beneObj)) {
                    if ($beneObj->benecode != '') { ?>
                        <!-- Beneficiary Details END -->
                        <div class="text-center">
                            <?php
                            // Safely check if the object exists and has an account number to prevent Fatal Errors
                            $has_account = (!empty($beneObj) && !empty($beneObj->account_no));

                            if ($reqfor == 'Petty Cash' && $has_account) {
                                if ($mode == 'online') { ?>
                                    <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $fetch->Creditor_name; ?>','<?php echo $fetch->req_amount; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','exp_payment_request','expense','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                                <?php } else { ?>
                                    <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','exp_payment_request','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                                <?php }
                            } else if ($reqfor == 'Expense' && $has_account) {
                                if ($mode == 'online') { ?>
                                    <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $emp_fullname; ?>','<?php echo $resultdetails->total_amount; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','exp_payment_request','expense','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                                <?php } else { ?>
                                    <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','exp_payment_request','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                                <?php }
                            } else if ($reqfor == 'HR' && $has_account) {
                                if ($mode == 'online') { ?>
                                    <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $emp_fullname; ?>','<?php echo $hr_resultdetails->net_pay; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','hr_employee_salary_report','HR','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                                <?php } else { ?>
                                    <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','hr_employee_salary_report','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                                <?php }
                            } else if ($reqfor == 'Arrear_Assignment' && $has_account) {
                                if ($mode == 'online') { ?>
                                    <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $emp_fullname; ?>','<?php echo $arr_resultdetails->net_pay; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','hr_employee_salary_arrear_report','Arrear_Assignment','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                                <?php } else { ?>
                                    <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','hr_employee_salary_report','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                                <?php }
                            } else if (!empty($resultdetails->supplier_name) && $has_account) {
                                if ($reqid == '17290' || $reqid == '17291' || $reqid == '17279') { ?>
                                    <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->supplier_name; ?>','<?php echo $resultdetails->ttl_trns_amt; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                                <?php } else { ?>
                                    <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->supplier_name; ?>','<?php echo $resultdetails->final_req_amt; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                                <?php }
                            } else if (!empty($resultdetails->vendor_name) && $has_account) { ?>
                                <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->vendor_name; ?>','<?php echo $resultdetails->payreq_amt; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                            <?php } else if (!empty($resultdetails->transport_name) && $has_account) { ?>
                                <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $resultdetails->transport_name; ?>','<?php echo $resultdetails->rqst_amnt; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                            <?php } else if (!empty($name) && $has_account) { ?>
                                <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $name; ?>','<?php echo $resultdetails->reqst_amt; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','fin_all_pay_request','finance','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                            <?php } else if (!empty($ownerdet->companynm) && $has_account) { ?>
                                <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $ownerdet->companynm; ?>','<?php echo $resultdetails->particularrate; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','fin_payment_request_rent_details','rent','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                            <?php } else if (!empty($operatorname) && $has_account) { ?>
                                <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $operatorname; ?>','<?php echo $rqst_amount; ?>','<?php echo $beneObj->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $beneObj->banknm; ?>','<?php echo $beneObj->branchnam; ?>','prj_optr_payrqst','operator','<?php echo $beneObj->benecode; ?>','<?php echo $beneObj->subtype; ?>','<?php echo $bene_id; ?>')"><?php echo $paybutton; ?></a>
                                <?php } else {
                                if ($mode == 'online') { ?>
                                    <a class="btn btn-primary" data-toggle="modal" data-target="#paymentalertmodal" onclick="alertfunction()">Pay</a>
                                <?php } else if ($mode == 'offline') { ?>
                                    <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','exp_payment_request','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
                            <?php }
                            } ?>
                        </div>
                    <?php } else { ?>
                        <div class="text-center text-danger" style="font-weight:bold">
                            Please Add Benecode !!
                        </div>
                    <?php }
                } else { ?>
                    <div class="text-center text-danger" style="font-weight:bold">
                        Please Add Beneficiary Account Details !!
                    </div>

                <?php } ?>
            </div>
            <!-- /.panel-body -->



        </div>
        <!-- /.panel -->
    </div>
</div>
<!-- Modal -->