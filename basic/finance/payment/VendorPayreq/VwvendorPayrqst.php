<?php
require_once('../../../auth.php');
require_once('../../../config.php');
setlocale(LC_MONETARY, 'en_IN');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include('../../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
function AmountInWords($con, $amount)
{
    $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
    // Check if there is any number after decimal
    $amt_hundred = null;
    $count_length = strlen($num);
    $x = 0;
    $string = array();
    $change_words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    );
    $here_digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($x < $count_length) {
        $get_divider = ($x == 2) ? 10 : 100;
        $amount = floor($num % $get_divider);
        $num = floor($num / $get_divider);
        $x += $get_divider == 10 ? 1 : 2;
        if ($amount) {
            $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
            $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
            $string[] = ($amount < 21) ? $change_words[$amount] . ' ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred : $change_words[floor($amount / 10) * 10] . ' ' . $change_words[$amount % 10] . ' ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred;
        } else $string[] = null;
    }
    $implode_to_Rupees = implode('', array_reverse($string));
    $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
    return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
}

?>
<title>Vendor Payment Request View</title>
<style>
    /* Ensure table body has a defined height for scrolling */
    .fixed-table-container {
        max-height: 400px;
        overflow-y: auto;
        border: 1px solid #ccc;
    }

    .fixed-table-container table {
        width: 100%;
        border-collapse: collapse;
    }

    .fixed-table-container thead {
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .fixed-table-container th,
    .fixed-table-container td {
        text-align: center;
        vertical-align: middle !important;
        padding: 5px !important;
        border: 1px solid #ddd;
    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .divFildPCl {
        padding-left: 0px !important;
        padding-bottom: 5px;
    }

    .is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }

    .select2-selection.is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }

    table tfoot {
        position: sticky;
        bottom: 0;
        background: #fff;
        z-index: 1;
    }

    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }

    #table-container {
        max-height: 250px;
        overflow-y: auto;
    }

    .vendor-review-heading {
        display: flex;
        justify-content: space-between;
        padding: 10px;
    }

    .pointer-cursor {
        cursor: pointer !important;
    }

    .vendor-review-heading .marquee-container {
        flex-grow: 1;
        overflow: hidden;
        white-space: nowrap;
        position: relative;
    }

    .vendor-review-heading .marquee-text {
        display: inline-block;
        position: absolute;
        animation: marquee 8s linear infinite;
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        90% {
            opacity: 0.5;
        }

        80% {
            opacity: 0.6;
        }

        70% {
            opacity: 0.7;
        }

        60% {
            opacity: 0.8;
        }

        50% {
            opacity: 0;
        }

        40% {
            opacity: 0.5;
        }

        30% {
            opacity: 0.6;
        }

        20% {
            opacity: 0.7;
        }

        10% {
            opacity: 0.8;
        }
    }

    .blinking-text {
        animation: blink 1s infinite;
    }
</style>
<div id="wrapper">
    <?php
    if (isset($_GET['id'])) {
        $prid = $_GET['id'];
        $getpr = mysqli_query($con, "SELECT x.*, y.fullname,y.id as CrbyId FROM `fin_payment_request` x, `mstr_emp` y WHERE x.`reqbyid`=y.`id` AND x.`status`='1' AND x.`id`='$prid'");
        $fthpr = mysqli_fetch_object($getpr);
    }
    ?>
    <?php
    $prid = $_GET['id'];    //fin_all_pay_request tables foregn key column (fin_payment_request -- id)
    $previous = $_GET['prv'];
    $getjobordertypeid = mysqli_query($con, "SELECT jobodrnum FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");
    $joborerid = mysqli_fetch_object($getjobordertypeid); // get job order id from request page
    $getjoborderdetails = mysqli_query($con, "SELECT joborder_type FROM `prj_joborder_req` WHERE `jon`='$joborerid->jobodrnum'");
    $joborerdtls = mysqli_fetch_object($getjoborderdetails); // check job order type
    if ($joborerdtls->joborder_type == '3' || $joborerdtls->joborder_type == '2' || $joborerdtls->joborder_type == '6') {
        $subbmstable = 'prj_sub_bms_rate';
    } else {
        $subbmstable = 'prj_sub_bms';
    }
    $vnqr = mysqli_query($con, "SELECT x.*,y.*,t.payreq_status,t.id as AllpayreTblId,t.current_aprvl_stage,t.organisation_id,t.payment_status,t.bank_payment_sts,t.pr_num,t.payreq_amt,t.emergency_pay,z.vendor_name,a.pname,a.ptype,b.spname,c.sub_bms,u.organisation FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, `fin_all_pay_request` t, `prj_organisation` u, `" . $subbmstable . "` c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND t.pay_request_id =x.payreq_id  AND t.organisation_id = u.id AND x.`payreq_id`='$prid'");

    $fthvndrs = mysqli_fetch_object($vnqr);

    if ($fthvndrs->organisation_id != '' && $fthvndrs->organisation_id != '0') {
        $organisation_name = $fthvndrs->organisation;
        $bankorg = $fthvndrs->organisation_id;
    } else {
        $ptyquery = mysqli_query($con, "SELECT v.ptype_org, u.organisation FROM `prj_project` v INNER JOIN prj_organisation u ON (u.id = v.ptype_org) WHERE v.id='$fthvndrs->prjnm'");
        $row2 = mysqli_num_rows($ptyquery);
        if ($row2 > 0) {
            while ($res2 = mysqli_fetch_object($ptyquery)) {
                $bankorg = $res2->ptype_org;
                $organisation_name = $fthvndrs->organisation;
            }
        } else {
            $bankorg = '0';
            $organisation_name = 'Not available';
        }
    }

    function formatBalance($balance)
    {
        $balance = trim($balance);

        if (strpos($balance, 'Dr') !== false) {
            $numericValue = str_replace('Dr', '', $balance);
        } elseif (strpos($balance, 'Cr') !== false) {
            $numericValue = str_replace('Cr', '', $balance);
        } else {
            $numericValue = $balance;
        }

        $numericValue = trim($numericValue);
        $finalValue = (float)$numericValue;

        return number_format($finalValue, 2, '.', ','); // Format with two decimal places
    }
    ?>

    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    View Payment Request Details
                    <?php if ($fthvndrs->emergency_pay == '1'): ?>
                        <span class="text-danger">(Urgent Payment)</span>
                    <?php endif; ?>
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="panel panel-default ptypeClrBg" style="margin-bottom: 8px;"> <!-- /.Request Details -->
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                    </h5>
                </div>
                <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Payment Request No. (Vendor):</strong> <?php echo $fthvndrs->vreqnum; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Vendor :</strong> <?php echo $fthvndrs->vendor_name; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Job Order No. :</strong> <?php echo $fthvndrs->jobodrnum; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Organiation:</strong> <?php echo $fthvndrs->organisation; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Project :</strong> <?php echo $fthvndrs->pname; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Subproject :</strong> <?php echo $fthvndrs->spname; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Request Amount:</strong> <?php echo $fthvndrs->req_amt; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Request By:</strong> <?php echo $fthpr->fullname; ?></p>
                                <?php $CreatedById = $fthpr->CrbyId; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Created On:</strong> <?php echo $fthpr->created_on; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <p><strong>Requested Amount (as per Indian currency ) : <?php echo AmountInWords($con, $fthvndrs->req_amt);  ?> Only.</strong>
                            </div>
                        </div>
                        <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <?php
                                $msgqr = mysqli_query($con, "SELECT x.reqaprvlmsg FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fthvndrs->payreq_id' AND x.stat_msg_by='$fthpr->CrbyId' ORDER BY x.id DESC LIMIT 1");
                                if (mysqli_num_rows($msgqr) > 0) {
                                    while ($getmsg = mysqli_fetch_object($msgqr)) {
                                        $reqaprvlmsg = $getmsg->reqaprvlmsg;
                                    }
                                } else {
                                    $reqaprvlmsg = $fthvndrs->reqmsg;
                                }
                                ?>
                                <p><strong>Message : <?php echo $reqaprvlmsg;  ?> </strong>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- While request payment Details -->
        <div class="row">
            <div class="panel panel-default ptypeClrBg" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark vendor-review-heading d-flex align-items-center" style="position: relative; overflow: hidden;">
                    <h5 class="fw-bolder m-0" style="color: #bf5306; flex-shrink: 0;"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Vendor Payment Request Review Section </h5>
                    <div class="marquee-container text-center">
                        <label class="blinking-text" style="color:red;">
                            (The records below are based on the request time.)
                        </label>
                    </div>
                </div>
                <div class="panel-body" style="padding:2px 0px 7px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-1">
                        <div class="table-responsive">
                            <table class="table table-bordered " style="margin-bottom:2.5px !important">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="text-center bg-dark">BMS </th>
                                        <th class="text-center bg-dark">Name</th>
                                        <th class="text-center bg-dark">Value</th>
                                        <th class="text-center bg-dark">Paid Amount (Dr) Rs.</th>
                                        <th class="text-center bg-dark">In-process (Dr) Rs.</th>
                                        <th class="text-center bg-dark">Closing Balance Rs.</th>
                                        <th class="text-center bg-dark">Request Amount Rs.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $bmsid = $fthvndrs->bmsid;
                                    // Default in case amt_inproces is not zero or empty
                                    $dk = ($fthvndrs->subprj_val - $fthvndrs->remain_bal);
                                    $inprocess_bms = $dk - $fthvndrs->amt_paid; ?>
                                    <tr>
                                        <td class="text-center"><?php echo $fthvndrs->sub_bms; ?></td>
                                        <td class="text-center"><?php echo $fthvndrs->work_desc; ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->subprj_val); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->amt_paid); ?></td>
                                        <td class="text-right"><?php echo formatBalance($inprocess_bms); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->remain_bal); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->req_amt); ?></td>
                                    </tr>

                                </tbody>


                            </table>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered" style="margin-bottom:2.5px !important">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="text-center bg-dark">Type</th>
                                        <th class="text-center bg-dark">Name</th>
                                        <th class="text-center bg-dark">Dr/Cr Balance</th>
                                        <th class="text-center bg-dark">Credit Limit (Cr)</th>
                                        <th class="text-center bg-dark">In-process (Dr) Rs.</th>
                                        <th class="text-center bg-dark">Closing Balance Rs.</th>
                                        <th class="text-center bg-dark">Request Amount Rs.</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td class="text-center" style="font-weight: bolder;color:darkolivegreen;">Vendor</td>
                                        <td class="text-center"><?php echo $fthvndrs->vendor_name; ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->VndDrCrbal); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->VndCrlimit); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->VendImpsBal); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->VendClosingBal); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->req_amt); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-center" style="font-weight: bolder;color:darkolivegreen;">Project</td>
                                        <td class="text-center"><?php echo $fthvndrs->pname; ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->sprjDrCrBlnc); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->sprjCrLimit); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->sprjImpBlnc); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->sprjClosingBlnc); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->req_amt); ?></td>
                                    </tr>
                                </tbody>


                            </table>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered" style="margin-bottom:2.5px !important">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="text-center bg-dark">Type</th>
                                        <th class="text-center bg-dark">Name</th>
                                        <th class="text-center bg-dark">Jo Value</th>
                                        <th class="text-center bg-dark">Jo Cash Value</th>
                                        <th class="text-center bg-dark">Credit Limit (Cr)</th>
                                        <th class="text-center bg-dark">Invoice Value</th>
                                        <th class="text-center bg-dark">In-process (Dr) Rs.</th>
                                        <th class="text-center bg-dark">Total Paid (Dr) Rs.</th>
                                        <th class="text-center bg-dark">Closing Balance Rs.</th>
                                        <th class="text-center bg-dark">Request Amount Rs.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center" style="font-weight: bolder;color:darkolivegreen;">Job Order</td>
                                        <td class="text-center"> JO- <?php echo $fthvndrs->jobodrnum; ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->jobodrval); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->joCashValue); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->JoCrLimit); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->invcval); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->JoImpsBal); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->paidamt); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->JoClosingBal); ?></td>
                                        <td class="text-right"><?php echo formatBalance($fthvndrs->req_amt); ?></td>
                                    </tr>
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-right" style="font-weight: bold;">After all calculations, the vendor is eligible to request the amount is </td>
                                        <td colspan="4" class="text-center" style="font-weight: bold;">
                                            <?php
                                            $amount = $fthvndrs->ptype == 'EPC' ? $fthvndrs->sprjClosingBlnc : $fthvndrs->VendClosingBal;
                                            $formattedAmount = formatBalance($amount);
                                            $amountColor = $amount >= 0 ? "text-success" : "text-danger"; // Green if positive, Red if negative
                                            ?>
                                            <span class="<?php echo $amountColor; ?>" style="font-size:larger">
                                                <?php echo $formattedAmount; ?>
                                            </span>
                                            <span class="text-muted">
                                                (<?php echo $fthvndrs->ptype == 'EPC' ? 'Since this is an EPC project, the Project Balance is the final eligible amount.' : 'Since this is not an EPC project, the Vendor Balance is the final eligible amount.'; ?>)
                                            </span>
                                        </td>

                                        <td colspan="2" class="text-center" style="font-weight: bold;font-size:larger">Request Amount : <span class="text-danger"><?php echo formatBalance($fthvndrs->req_amt); ?></span> </td>
                                    </tr>
                                    <tr>
                                        <td colspan="10" class="text-center text-danger" style="font-weight:bold;font-size:larger">
                                            Requested Amount in Words (as per Indian currency ) : <?php echo AmountInWords($con, $fthvndrs->req_amt);  ?> Only.
                                        </td>
                                    </tr>

                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Beneficiary Details Div -->
        <div class="row">
            <div class="panel panel-default ptypeClrBg" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Beneficiary Details</h5>
                </div>
                <div class="panel-body" style="padding:2px 0px 7px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-1">
                        <div class="table-responsive">
                            <table class="table table-bordered m-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="text-center bg-dark">Beneficiary Name</th>
                                        <th class="text-center bg-dark">Sub Type</th>
                                        <th class="text-center bg-dark">Account Type</th>
                                        <th class="text-center bg-dark">Account Number</th>
                                        <th class="text-center bg-dark">Bank Name</th>
                                        <th class="text-center bg-dark">IFSC/SWIFT Code</th>
                                        <th class="text-center bg-dark">Branch Name</th>
                                    </tr>
                                </thead>
                                <?php
                                $x = $fthvndrs->beneficiary_details;
                                $json = unserialize($x);
                                ?>
                                <tbody>
                                    <tr>
                                        <td class="text-center"><?php echo $fthvndrs->vendor_name; ?></td>

                                        <td class="text-center">
                                            <?php
                                            $sqlr = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='2'");
                                            $reser = mysqli_fetch_object($sqlr);
                                            echo $reser->subtypenm; ?>
                                        </td>
                                        <td class="text-center"><?php
                                                                echo $json['acc_type'] ? $json['acc_type'] : 'NOT AVAILABLE';
                                                                ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo
                                            $json['acc_number'] ? $json['acc_number'] : 'NOT AVAILABLE';
                                            ?>
                                        </td>
                                        <td class="text-center"><?php echo
                                                                $json['bnk_name'] ? $json['bnk_name'] : 'NOT AVAILABLE';
                                                                ?></td>
                                        <td class="text-center"><?php echo
                                                                $json['bnk_ifsc'] ? $json['bnk_ifsc'] : 'NOT AVAILABLE';
                                                                ?></td>
                                        <td class="text-center"><?php echo
                                                                $json['bnk_brnc'] ? $json['bnk_brnc'] : 'NOT AVAILABLE';
                                                                ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Latest Report Section -->
        <div class="row">
            <div class="panel panel-default ptypeClrBg" style="margin-bottom: 8px;"> <!--- Vendor Request Details Latest as per Curent Date--->
                <div class="panel-heading bg-dark vendor-review-heading d-flex align-items-center" style="position: relative; overflow: hidden;">
                    <h5 class="fw-bolder m-0" style="color:rgb(0, 28, 59); flex-shrink: 0;">
                        Vendor Request Details with Latest Report Values
                    </h5>
                    <div class="marquee-container text-center">
                        <label class="blinking-text" style="color:red;">
                            (The records below are based on the Curent time.)
                        </label>
                    </div>
                </div>
                <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Organisation Name: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-building"></i></span>
                                    <input type="text" id="orgName" class="form-control" value="<?php echo $fthvndrs->organisation; ?>" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Vendor Name: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input type="text" id="vendor_name" class="form-control" value="<?php echo $fthvndrs->vendor_name; ?>" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Vendor Credit Limit: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-credit-card"></i></span>
                                    <input type="text" id="crlimitV" class="form-control pointer-cursor" value="0.00" onclick="extractDetails(1, 'Vcrlimit')" placeholder="Vendor Credit limit" data-toggle="modal" data-target="#myModal2" readonly style="cursor: pointer;">
                                </div>
                                <input type="hidden" id="crlimtid" value="">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Vendor Debit/Credit Balance: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa-solid fa-rupee-sign"></i></span>
                                    <input type="text" id="dt_cr_bal" class="form-control pointer-cursor" value="<?php echo $fthvndrs->VndDrCrbal; ?>" data-toggle="modal" data-target="#myModal2" readonly onclick="showvendorledger()">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Inprocess Amount (Vendor Wise) : </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa-solid fa-rupee-sign"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="totIn-processVend" id="totInprocessVend" onclick="ImpsDetailsModal('', 'vendorWiseDetails')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                                    <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                                    <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="apprv but not paied" readonly>
                                    <input type="hidden" name="bankimport" id="bankimport" value="">
                                    <input type="hidden" name="AdjPending" id="AdjPending" value="">
                                    <input type="hidden" name="JrnlExpPending" id="JrnlExpPending" value="">
                                    <input type="hidden" name="directDbitJoL" id="directDbitJoL">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"> <!--Vendor Overall balance after calculation --->
                            <div class="form-group">
                                <label for="totvendorpaid">Balance (Vendor) </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="balance_vend_Sw" id="balance_vend_Sw" placeholder="0.00" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Project Name: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-briefcase"></i></span>
                                    <input type="text" id="pname" class="form-control" value="<?php echo $fthvndrs->pname; ?>" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Sub-Project Name: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-briefcase"></i></span>
                                    <input type="text" id="spname" class="form-control" value="<?php echo $fthvndrs->spname; ?>" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="totvendorpaid">Project Value </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label for="prjnm">Project Credit Limit </span></label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                                <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="totvendorpaid">Project Debit/Credit Balance </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance" id="sprjDRCRbalance" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----apv but not Asssign--->
                                    <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!----apv but not Asssign--->
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="prjnm">Inprocess Amount (Project Wise) </span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
                                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
                                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label for="sprjnmb">Project Balance </label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Job Order Number: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-file-invoice"></i></span>
                                    <input type="text" id="jobodrnum" class="form-control openjobordermodal pointer-cursor" data-toggle="modal" data-target="#joborderopenmodal" data-jobid="<?php echo $fthvndrs->jobodrnum; ?>" value="<?php echo $fthvndrs->jobodrnum; ?>" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Job Order Value: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa-solid fa-rupee-sign"></i></span>
                                    <input type="text" id="jobodrval" class="form-control openjobordermodal pointer-cursor" data-toggle="modal" data-target="#joborderopenmodal" data-jobid="<?php echo $fthvndrs->jobodrnum; ?>" value="<?php echo $fthvndrs->jobodrval; ?>" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="joCashValue">Job Order Cash Value <span class="text-danger">(Click On value for More Details)</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="joCashValue" id="joCashValue" data-jobid="<?php echo $fthvndrs->jobodrnum; ?>" value="<?php echo $fthvndrs->joCashValue; ?>" placeholder="Job Order Cash Amount" data-toggle="modal" data-target="#myModal2" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Work Value: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-wrench"></i></span>
                                    <input type="text" name="workval" id="workval" class="form-control" placeholder="0.00" value="" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>JO Credit Limit: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa-solid fa-rupee-sign"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="jobCrlimit" id="jobCrlimit" onclick="extractDetails(2, 'jobCrlimit')" value="" placeholder="Job Order Amount" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" id="jocrlimid" value="">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Invoice Value: </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-file-invoice-dollar"></i></span>
                                    <input type="text" id="invcval" class="form-control pointer-cursor" value="<?php echo $fthvndrs->invcval; ?>" placeholder="Invoice Value" onclick="extractDetails(2, 'invcval')" value="" data-toggle="modal" data-target="#myModal2" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="prosAmnt">Inprocess Amount (JO Basis)</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-money-bill-wave"></i></span>
                                    <input type="text" name="prosAmnt" id="prosAmnt" class="form-control pointer-cursor" placeholder="Payment Processed" onclick="ImpsDetailsModal('', 'JoWiseDetailsView')" value="" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                                    <input type="hidden" name="bnkingImpPending" id="bnkingImpPending">
                                    <input type="hidden" name="JoWisPayrqPen" id="JoWisPayrqPen">
                                    <input type="hidden" name="directDbitJo" id="directDbitJo">
                                        <input type="hidden" name="discountingJo" id="discountingJo">
                                    <input type="hidden" name="JoWisPayAssignPen" id="JoWisPayAssignPen">
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="paidamt">Paid amount against(Job Order)</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-hourglass-half"></i></span>
                                    <input type="text" name="paidamt" id="paidamt" class="form-control" value="" placeholder="0.00" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="amtpend">Balance (Job Order)</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                    <input type="text" name="amtpend" id="amtpend" class="form-control" value="" placeholder="0.00" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loader for every -->
            <div id="loader" style="display:none">
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            </div>
        </div>
        <!-- approval history taril  -->
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark"><strong>Approval Trail</strong></div>
                <div class="panel-body " id="table-container" style="padding: 5px;">
                    <div class="table-responsive fixed-table-container ">
                        <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                            <thead>
                                <tr>
                                    <th class="bg-dark text-center">Sl.NO</th>
                                    <th class="bg-dark text-center">Stage Remark</th>
                                    <th class="bg-dark text-center">Action By</th>
                                    <th class="bg-dark text-center">Message/Instructions</th>
                                    <th class="bg-dark text-center">Date</th>
                                    <th class="bg-dark text-center">Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$fthvndrs->payreq_id' ORDER BY x.id ASC");
                                while ($getmsg = mysqli_fetch_object($msgqr)) {
                                    $approveTime = $getmsg->created_on;
                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                    $newdate = date('d-m-Y', strtotime($approveTime)); // Correct date format
                                ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $getmsg->stage_remark ? $getmsg->stage_remark : 'Not Available'; ?></td>
                                        <td><?php echo $getmsg->fullname; ?></td>
                                        <td><?php echo $getmsg->reqaprvlmsg; ?></td>
                                        <td><?php echo $newdate; ?></td>
                                        <td><?php echo $newapproveTime; ?></td>
                                    </tr>
                                <?php $i++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of histtory trail code -->

        <!-- Approval button sectoin -->
        <form name="form" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
            <?php
            $stageNo = $fthvndrs->current_aprvl_stage;
            $status = $fthvndrs->payreq_status;
            $InvAmount = $fthvndrs->req_amt;
            $prjId = $fthvndrs->prjnm;
            $SubprjId = $fthvndrs->subprjid;
            $AllpayreTblId = $fthvndrs->AllpayreTblId;

            $url = 'finance/Pending_apvl_payReq/Vendor_payRequest.php';
            $menuid = getMenuById($con, $url);

            $stagenmHistrytble = 'reqaprvstg';
            $deptid = getdeptid($con, $CreatedById);


            $group_idFrmHis = getDbResult($con, 'group_id', 'fin_payreq_aprvl_msg', "payreqid = '$prid' ORDER BY id DESC LIMIT 1");

            // Authorize User
            $approver = checkbutton($con, $menuid, $stageNo, $status, $prjId, $SubprjId, $deptid, $InvAmount, 'fin_payreq_aprvl_msg', 'payreqid', $prid, 'stat_msg_by', 'payreq_status', $CreatedById, 'reqaprvstg', $bankorg, 'group_id', $group_idFrmHis);
            $approvers_array = array_filter(explode(",", $approver));
            $cntapprvrs = count($approvers_array);

            // print_r($approvers_array);
            // echo "<br>";
            // echo $sessionid;
            ?>

            <?php if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1) { ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">

                        <input type="hidden" name="preqNum" id="preqNum" value="<?php echo $fthvndrs->vreqnum; ?>">
                        <input type="hidden" name="InvCreator" id="InvCreator" value="<?php echo $CreatedById; ?>">
                        <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                        <input type="hidden" name="stageNo" id="stageNo" value="<?php echo $stageNo; ?>">
                        <input type="hidden" name="pay_request_id" id="pay_request_id" value="<?php echo $prid; ?>">
                        <input type="hidden" name="AllpayreTblId" id="AllpayreTblId" value="<?php echo $AllpayreTblId; ?>">
                        <input type="hidden" name="project" id="project" value="<?php echo $prjId; ?>">
                        <input type="hidden" name="subproj" id="subproj" value="<?php echo $SubprjId; ?>">
                        <input type="hidden" name="totalInvAmount" id="totalInvAmount" value="<?php echo $InvAmount; ?>">

                        <div class="panel panel-default" style="margin-bottom: 10px !important;">
                            <div class="panel-heading clearfix p-1 " style="background-color: #e1e0d1;">
                                <div class="pull-left">
                                    <div class="nav nav-pills">
                                        <?php
                                        if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
                                        ?>
                                            <ul class="nav nav-tabs ">
                                                <li class="btn btn-success mr-1" onclick="callme('approve')">Approve</li>

                                                <li class="btn btn-warning mr-1" onclick="callme('recheck')">Recheck</li>

                                                <li class="btn btn-danger mr-1" onclick="callme('reject')">Reject</li>

                                                <li class="btn btn-info mr-1" onclick="callme('hold')">Hold</li>
                                            <?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $status != 6 && $cntapprvrs != 0) { ?>

                                                <li class="btn btn-primary mr-1" onclick="callme('release')">Release</li>
                                            <?php } ?>
                                            </ul>

                                    </div>
                                </div>

                            </div>

                            <div class="panel-body p-1">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 ">

                                    <div class="tab-content p-0" id="tab_cntent">
                                        <?php if ($status != 4) { ?>
                                            <div class="tab-pane fade active in" id="approvel-pills">
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="approve">
                                                                <h5 class="fw-bolder m-0">Approver Message</h5>
                                                            </label>
                                                            <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention Description"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                                                        <button type="submit" name="approve_submit" id="approve_Submit" onclick="return aprve()" class="btn btn-success mr-2 mt-4">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } else { ?>
                                            <div class="tab-pane fade active in" id="release-pills">
                                                <div class="row">
                                                    <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="releaseformdata"> -->
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Release Message</h5>
                                                            </label>
                                                            <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                        <button type="submit" name="release_Submit" id="release_Submit" onclick="return rels()" class="btn btn-success mr-2 mt-4">Submit</button>
                                                    </div>
                                                    <!-- </form> -->
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </form>
        <!-- End of approval button sectoin -->



        <!-- Banking Approval starts -->
        <input type="hidden" name="" id="apprvid" value="<?php echo $sessionid; ?>">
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
        $payrquest_status = $fthvndrs->payreq_status;

        if (in_array($sessionid, $first) && $fthvndrs->bank_payment_sts == "0" && $fthvndrs->payment_status == "0" && $payrquest_status == '1') {
            $show = '1';
            $frstappvid = $sessionid;
            $apprvstg = "2";
            $rejstg = "4";
        }
        if (in_array($sessionid, $second) && $fthvndrs->bank_payment_sts == "2" && $fthvndrs->bank_payment_sts != "3" && $payrquest_status == '1') {
            $show = '1';
            $secondappvid = $sessionid;
            $apprvstg = "3";
            $rejstg = "5";
        }
        if (in_array($sessionid, $third) && $fthvndrs->bank_payment_sts == "3" && $payrquest_status == '1') {
            $show = '1';
            $secondappvid = $sessionid;
            $apprvstg = "1";
            $rejstg = "6";
        }
        ?>
        <?php
        include '../banking_payment_approval_trail.php';
        if ($show == "1") { ?>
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
                                    <button type="button" class="btn btn-success mr-2 approvalbtn " data-toggle="modal" data-target="#apprvbtn" style="cursor: pointer;"> Approve</button>
                                    <button class="btn btn-danger mr-2 approvalbtn " data-toggle="modal" data-target="#rejbtn" style="cursor: pointer;">Reject</button>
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
                                                <?php if (in_array($sessionid, $first) && $fthvndrs->bank_payment_sts == "0") { ?>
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
                                                    $pay_req_id = $prid;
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
        <?php } ?>
        <?php
        if (($fthvndrs->bank_payment_sts == "4" || $fthvndrs->bank_payment_sts == "5" || $fthvndrs->bank_payment_sts == "6")  && $fetchqapprv1->repayment_apprv == $sessionid) {
            include '../banking_payment_approval_trail.php';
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
                                    <button type="button" onclick="Repayment()" class="btn btn-success mr-2 approvalbtn " data-toggle="modal" data-target="#repapprvbtn" style="cursor: pointer;"> Approve</button>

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

</div>
<?php include("popupfordetilsview.php"); // new code by Sreedhar start form hear for work update realted work 9-11-23 
?>
<!-- /#wrapper -->

<!--Sreedhar Modals for Vendor paymentdetials -->
<?php include("popupfordetilsview.php"); ?>
<!--End of Sreedhar Modals for Vendor paymentdetials -->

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
                <h4 class="modal-title" id="JoModalHead">Job Order Details</h4>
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

<?php include('../../../new_footer.php'); ?>

<!--Old Script I have get from old View page as per Live-->
<script type="text/javascript">
    // Form Validation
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

    function alertfunction() {
        e.preventDefault();
        $('#paymentalertmodal').modal('show');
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


<!--End of Old funcation of Old view page as per Live-->

<!--paymnt Details Script New (Sreedhar)-->
<script>
    var count = 0;
    $(document).ready(function() {
        startclock();
        $('.pointer-cursor').attr('title', 'Click here for Details View');
        var targetDiv = $("#SP34");
        if (targetDiv.length > 0) { // Check if the element exists
            targetDiv.removeClass().addClass("row"); // Remove all classes and add "mrow"
        }

        $("#loader").css('display', 'block');
        var vndrid = "<?php echo $fthvndrs->vendornm; ?>"
        var Suproject_id = "<?php echo $fthvndrs->subprjid; ?>";
        var project_id = "<?php echo $fthvndrs->prjnm; ?>";
        var Jo_id = "<?php echo $fthvndrs->jobodrnum; ?>";


        $('#joCashValue').on('click', function(event) {
            // Prevent the default behavior of the input field
            event.preventDefault();
            var joNo = "<?php echo $fthvndrs->jobodrnum; ?>";
            // Check if joNo is empty
            if (joNo !== '') {
                // Proceed to show the modal
                $("#invdtlmodbdy").html('Your Request is in the way. Please wait....');
                $("#invdtlmodhead").html('Your Request is in the way. Please wait....');

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    data: {
                        action: 'JoValueClassfificatoin',
                        joNo: joNo,
                        joValue: $("#jobodrval").val(),
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                    },
                    cache: false,
                    success: function(html) {
                        $("#Loader").html('');
                        $("#invdtlmodhead").empty().html('Job Order Value Classification Details');
                        $("#invdtlmodbdy").empty().html(html);
                        $("#myModal2").modal('show'); // Show the modal
                    },
                });
            } else {
                alert('Please Select Job Order Number 1st... !');
                $("#invdtlmodbdy").html('Invalid Request');
                $("#invdtlmodhead").html('Please Select Job Order Number first');
                $('#myModal2').modal('hide'); // Close the modal if it's open
            }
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
                    $("#JoModalHead").html('Job Order Details');
                    $("#joborderopenmodal").find(".jobodermodal").empty();
                    $("#joborderopenmodal").find(".jobodermodal").append(html);
                },
            });
        });

        FetchVendorDetails(vndrid);
        subprjChangeFun(Suproject_id, project_id);
        fetchJoBasis(Jo_id, project_id, Suproject_id, vndrid);
    });

    function FetchVendorDetails(vndrid) {

        if (vndrid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProject&value',
                    vendornm: vndrid
                },
                type: 'POST',
                success: function(response) {
                    var resp = JSON.parse(response);
                    var crditl = resp.crdtlmt;
                    if (crditl == 'NA') crditl = 0;
                    if (parseFloat(crditl) > 0) {
                        crditl = parseFloat(crditl).toFixed(2);
                        crditl += ' Cr';
                    }
                    $("#crlimitV").val(crditl);
                    $("#crlimtid").val(resp.crdtlmtid);

                }
            });
            $.ajax({ // This part will return you the Inpgoregss amount vendor basis and Debit credit balance
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'totalamtreqVendorBasis',
                    vnd_id: vndrid,
                },
                type: 'POST',
                success: function(response) {
                    var parsedResponse = JSON.parse(response);
                    var DirectDebitPendingPay = parsedResponse.DirectDebitPendingPay; // Direct Debit Payment JO with Ledger & Ledger
                    var ReqPendingAmountAdj = parsedResponse.ReqPendingAmountAdj; // Adjustment Entry Pending (Work Vendor)
                    var ReqPendingAmountJrnlExp = parsedResponse.ReqPendingAmountJrnlExp; // Journal Expense Payment Pending (Work Vendor)
                    var TotPendingPayReq = parsedResponse.TotPendingPayReq; // Payment request pending (Vendor & Work Vendor)
                    var TotPendingPayAssign = parsedResponse.TotPendingPayAssign; // Payment Assignment Pending (Vendor & Work Vendor)
                    var TotPending4BankImport = parsedResponse.TotPending4BankImport; // Pending for banking Import (Approved PayReq - Assign Approved Payments)
                    var debitCrdit = parsedResponse.debitCrdit; // Overall Debit Credit balance (payments & Invoices for the Vendor)
                    var TotInprocss4Vendor = parsedResponse.TotInprocss4Vendor; // (PaymentReq Pending + Assignment Pending)
                    var VendBalance = parsedResponse.VendBalance; // (PaymentReq Pending + Assignment Pending)

                    var vnd_cr_limit = $("#crlimitV").val();
                    var vnd_cr_limit = extractInteger(vnd_cr_limit);

                    vend_balance = Number(vnd_cr_limit) + Number(VendBalance);
                    if (debitCrdit == 0) {
                        debitCreditFrmted = parseFloat(debitCrdit).toFixed(2); // No prefix for 0
                    } else if (debitCrdit > 0) {

                        debitCrdit = parseFloat(debitCrdit).toFixed(2); // Format to 2 decimal places
                        debitCreditFrmted = debitCrdit + ' Cr'; // Append 'Cr' for positive balance
                    } else {
                        debitCreditFrmted = Math.abs(debitCrdit); // Absolute value for negative numbers
                        debitCreditFrmted = parseFloat(debitCreditFrmted).toFixed(2); // Format to 2 decimal places
                        debitCreditFrmted += ' Dr'; // Append 'Dr' for negative balance
                    }

                    if (TotInprocss4Vendor == 0) {
                        TotInprocss4Vendor = parseFloat(TotInprocss4Vendor).toFixed(2);
                    } else {
                        let suffix2 = ' Dr';
                        TotInprocss4Vendor = parseFloat(TotInprocss4Vendor).toFixed(2) + suffix2;
                    }
                    $("#dt_cr_bal").val(debitCreditFrmted);
                    $("#totInprocessVend").val(TotInprocss4Vendor);
                    $("#pendingtoApprove").val(TotPendingPayReq);
                    $("#pendingtoAsign").val(TotPendingPayAssign);
                    $("#bankimport").val(TotPending4BankImport);
                    $("#AdjPending").val(ReqPendingAmountAdj);
                    $("#JrnlExpPending").val(ReqPendingAmountJrnlExp);
                    $("#directDbitJoL").val(DirectDebitPendingPay);

                    let formattedBalance = Math.abs(vend_balance); // Absolute value for balance
                    formattedBalance = parseFloat(formattedBalance).toFixed(2); // Format to 2 decimal places
                    let suffix = vend_balance < 0 ? ' Dr' : ' Cr'; // Add suffix based on balance
                    formattedBalance += vend_balance === 0 ? '' : suffix; // No suffix if balance is 0
                    $("#balance_vend_Sw").val(formattedBalance);
                    LoaderCloseOf();
                }
            })
        }
    }

    function subprjChangeFun(Suproject_id, project_id) {
        if (Suproject_id != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProjectReportValueNew',
                    Sp_id: Suproject_id,
                    p_id: project_id
                },
                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');

                    // Parse the JSON response
                    var parsedResponse = JSON.parse(response);

                    // ==========================================
                    // 1. PROJECT DETAILS (From ProjectDtls array)
                    // ==========================================
                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                    // ==========================================
                    // 2. THE MAIN TOTALS (From totals array)
                    // ==========================================
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);

                    // The Overall Balances
                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                    // The Dr/Cr Balances
                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);


                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                    LoaderCloseOf();
                }
            });

        }
    }

    function fetchJoBasis(j_o_no, p_no, Suproject_id, vnd_id) {

        // alert(vnd_id);
        if (j_o_no != '') {
            var type = "<?php echo $fthvndrs->emergency_pay;?>"
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'inv_amnt',
                    j_o_no: j_o_no,
                    p_no: p_no,
                    vnd_id: vnd_id,
                },
                type: 'POST',
                success: function(response) {
                    var parsedResponse = JSON.parse(response);

                    // Assigning parsed values and ensuring default values for null cases
                    var value1 = parsedResponse.value1 || 0; // Default to 0 if null
                    var value3 = parseFloat(parsedResponse.value3) || 0; // Ensure value is a number, default to 0
                    var value4 = parsedResponse.value4; // JO Credit limit ID
                    var value5 = parseFloat(parsedResponse.value5) || 0; // Default to 0 if null
                    var value6 = parseFloat(parsedResponse.value6) || 0; // Default to 0 if null
                    var value7 = parseFloat(parsedResponse.value7) || 0; // Default to 0 if null
                    var value8 = parseFloat(parsedResponse.value8) || 0; // Default to 0 if null
                    var value90 = parseFloat(parsedResponse.value90) || 0; // Ensure it's a number
                    
                    var directDbitJo = parseFloat(parsedResponse.directDbitJo) || 0; // Ensure it's a number
                    var AssignPendingAmountVenJob = parseFloat(parsedResponse.AssignPendingAmountVenJob) || 0;
                    var JObReqPendingAmountV = parseFloat(parsedResponse.JObReqPendingAmountV) || 0;
                    var disReqPending = parseFloat(parsedResponse.DisCounintgReqPending)
                    
                    
                    var AlertType = parsedResponse.JoCreditLimitAlert;
                    
                    if(AlertType =='1'){
                        alert('This Job Order Number is already canceled or a cancellation has been requested. In this case, the job order credit limit will automatically be considered as zero (0).');
                    }

                    // Setting values in the input fields
                    $("#invcval").val(value1); // Vendor invoice value based on JO
                    $("#jobCrlimit").val(value3.toFixed(2)); // Job order credit limit
                    $("#jocrlimid").val(value4); // Jo Crlimit id
                    $("#workval").val(value5.toFixed(2)); // Job work value
                    $("#JoWisPayrqPen").val(JObReqPendingAmountV.toFixed(2)); // Total Payment request pending Jo wise
                    $("#JoWisPayAssignPen").val(AssignPendingAmountVenJob.toFixed(2)); // Total amount Assignment Pending Jo wise
                    $("#prosAmnt").val(value6.toFixed(2)); // Total in-process amount Job order wise
                    $("#paidamt").val(value7.toFixed(2)); // Total paid amount Job order wise
                    $("#directDbitJo").val(directDbitJo.toFixed(2)); // Total paid amount Job order wise
                    $("#bnkingImpPending").val(value90.toFixed(2)); // Banking import pending JO basis
                    
                    $("#discountingJo").val(disReqPending.toFixed(2)); // Total Discounting  request pending Jo wise

                    var JOValue = parseFloat($("#jobodrval").val()) || 0; // Ensure JOValue is a number
                    var joCashValue = parseFloat($("#joCashValue").val()) || 0; // Ensure JO Cash value is a number
                    // Calculating balance
                    if (type == '1') {
                        var jobalance = joCashValue - (value6 + value7);
                        $("#amtpend").val(jobalance.toFixed(2)); // Balance amount Job Order wise (#Eligible Amount to raise)
                        if (jobalance < 0) {
                            jobalance = Math.abs(jobalance).toFixed(2); // Format to 2 decimal places
                            jobalance += ' Dr'; // Append Dr for negative values
                        } else if (jobalance > 0) {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places
                            jobalance += ' Cr'; // Append Cr for positive values
                        } else {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places if zero
                        }
                        // Setting formatted jobalance
                        $("#amtpend_Sw").val(jobalance); // Balance amount Job Order wise (#Eligible Amount to raise)
                    } else if (type != '1' && joCashValue < value8) {
                        var jobalance = joCashValue - (value6 + value7);
                        $("#amtpend").val(jobalance.toFixed(2)); // Balance amount Job Order wise (#Eligible Amount to raise)
                        if (jobalance < 0) {
                            jobalance = Math.abs(jobalance).toFixed(2); // Format to 2 decimal places
                            jobalance += ' Dr'; // Append Dr for negative values
                        } else if (jobalance > 0) {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places
                            jobalance += ' Cr'; // Append Cr for positive values
                        } else {
                            jobalance = jobalance.toFixed(2); // Format to 2 decimal places if zero
                        }
                        // Setting formatted jobalance
                        $("#amtpend_Sw").val(jobalance); // Balance amount Job Order wise (#Eligible Amount to raise)
                    } else {
                        $("#amtpend").val(value8.toFixed(2)); // Balance amount Job Order wise (#Eligible Amount to raise)

                        if (value8 < 0) {
                            value8 = Math.abs(value8).toFixed(2); // Format to 2 decimal places
                            value8 += ' Dr'; // Append Dr for negative values
                        } else if (value8 > 0) {
                            value8 = value8.toFixed(2); // Format to 2 decimal places
                            value8 += ' Cr'; // Append Cr for positive values
                        } else {
                            value8 = value8.toFixed(2); // Format to 2 decimal places if zero
                        }
                        // Setting formatted value8
                        $("#amtpend_Sw").val(value8); // Balance amount Job Order wise (#Eligible Amount to raise)
                    }
                    LoaderCloseOf();
                }
            })
        } else {
            $("#loader").css('display', 'block');
            /* alert('Something went wrong');*/
            location.reload();
        }
    }

    function extractDetails2(button) {
        $("#loader").css('display', 'block');
        var invid = $(button).siblings('.inv_id').val();
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'vendInvDtls',
                invid: invid,
            },
            success: function(res) {
                $("#invdtlmodbdy3").empty().html(res);
                $("#loader").css('display', 'none');
            }
        });
    }

    function extractDetails(usrtype, clickedInputField) {

        var sp_no = "<?php echo $fthvndrs->subprjid; ?>"

        var VendorcrlimitID = $("#crlimtid").val(); // VendorCrLimitId
        var jocrlimid = $("#jocrlimid").val();
        var vnd_id = "<?php echo $fthvndrs->vendornm; ?>";
        var j_o_no = "<?php echo $fthvndrs->jobodrnum; ?>";
        var p_no = "<?php echo $fthvndrs->prjnm; ?>";

        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable6 = '';
        var variable7 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        if (clickedInputField === 'Vcrlimit') {
            action = "crlDtlsSri";
            variable1 = VendorcrlimitID;

        } else if (clickedInputField === 'invcval') {
            action = "vendinvoices";
            variable1 = vnd_id;
            variable2 = j_o_no;
            variable3 = p_no;

        } else if (clickedInputField == 'jobCrlimit') {
            action = "crlDtlsSri";
            variable1 = jocrlimid;

        } else if (clickedInputField == 'jobodervalue') {
            action = "jobodervalue";
            variable1 = vnd_id;
            variable2 = j_o_no;

        } else if (clickedInputField == 'SubPrjCrlView') {
            action = "SubPrjCrlView";
            variable1 = $('#SprjCrLId').val();
            variable2 = p_no;
            variable3 = "<?php echo $fthvndrs->subprjid; ?>"

        } else if (clickedInputField == 'sprjDtlsview') {
            action = "sprjDtlsview";
            variable1 = p_no;

            variable3 = $("#totInprcesAmntSubprjwise").val();
            variable4 = $("#totPenPayreqSubprjWise").val();
            variable5 = $("#totPenPayAsignSubprjWise").val();
            variable6 = $("#totPenBankImpSubprjWise").val();
            variable2 = $('#H_PendingChequeEntry').val();
            variable7 = $('#I_ApprovedChequeEntryNotIssued').val();

        } else if (clickedInputField == 'sprjDRCRDtlsview') {
            action = "sprjDRCRDtlsview";
            variable1 = p_no;
            variable2 = "<?php echo $fthvndrs->subprjid; ?>"
            variable3 = $('#sprjOveralCollection').val(); //this varible name are not realted to it's name
            variable4 = $('#sprjDRCRbalance').val(); //this varible name are not realted to it's name
            variable5 = $('#sprjOveralPaidAmount').val(); //this varible name are not realted to it's name            

        } else if (clickedInputField == 'getSubdetails') {
            action = "getSubdetails";
            variable1 = p_no;
            variable2 = "<?php echo $fthvndrs->subprjid; ?>"
            variable3 = usrtype;
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
                variable4: variable4,
                variable5: variable5,
                variable6: variable6,
                variable7: variable7,
            },
            success: function(res) {
                if (clickedInputField == 'getSubdetails') {
                    $("#invdtlmodhead3").html("Details view ");
                    $("#invdtlmodbdy3").empty().html(res);
                } else {
                    $("#invdtlmodbdy").empty().html(res);
                    if (clickedInputField == "Vcrlimit") {
                        $("#invdtlmodhead").html('Vendor Credit Limit Details');
                    } else if (clickedInputField == "jobCrlimit") {
                        $("#invdtlmodhead").html('Job Order Credit Limit Details');
                    } else if (clickedInputField == "SubPrjCrlView") {
                        $("#invdtlmodhead").html('Project Credit Limit Details');
                    } else if (clickedInputField == "sprjDtlsview") {
                        $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                    } else if (clickedInputField == 'jobodervalue') {
                        $("#invdtlmodhead").html('Job Oder Details View ');
                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                        $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                    } else if (clickedInputField == 'invcval') {
                        $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                    }
                }

            }
        });
    }

    function ImpsDetailsModal(usrtype, clickedInputField) {

        $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var vnd_id = "<?php echo $fthvndrs->vendornm; ?>"
        var j_o_no = "<?php echo $fthvndrs->jobodrnum; ?>";
        var resButNotApprv = '';
        var penToAssign = '';
        var totInprocessAmount = '';
        var penToBankingImport = '';
        var adjEntry = $("#AdjPending").val();
        var JournalExp = $("#JrnlExpPending").val();
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';

        if (clickedInputField == 'vendorWiseDetails') {
            action = "vendorWiseDetails";
            resButNotApprv = $("#pendingtoApprove").val();
            penToAssign = $("#pendingtoAsign").val();
            totInprocessAmount = $("#totInprocessVend").val();
            penToBankingImport = $("#bankimport").val();
            variable1 = adjEntry;
            variable2 = JournalExp;
            variable3 = $("#directDbitJoL").val();
            $("#invdtlmodhead").html('Total Inprocess Amount Details');
        } else if (clickedInputField == 'JoWiseDetailsView') {
            action = "JoWiseDetailsView";
            resButNotApprv = $("#JoWisPayrqPen").val(); // Total Payment request pending Jo wise
            penToAssign = $("#JoWisPayAssignPen").val(); // Total amount Assignment Pending Jo wise
            penToBankingImport = $("#bnkingImpPending").val(); // Banking import pending jo wise
            totInprocessAmount = $("#prosAmnt").val(); // Total inprocess amount Jo Wise
            variable2 = $("#directDbitJo").val(); // Total pending direct debit payment amount Jo Wise
            variable3 = $("#discountingJo").val(); // Total pending Discounting payment amount Jo Wise
            $("#invdtlmodhead").html('Job Order Wise:Total In-process Amount');
        }

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                vnd_id: vnd_id,
                j_o_no: j_o_no,
                resButNotApprv: resButNotApprv,
                penToAssign: penToAssign,
                penToBankingImport: penToBankingImport,
                totInprocessAmount: totInprocessAmount,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
            },
            success: function(res) {
                $("#invdtlmodbdy").html(res);
            }
        });
    }

    function DetailsViewofThis(Types, category) {


        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

        var vnd_id = "<?php echo $fthvndrs->vendornm; ?>"
        var JoId = "<?php echo $fthvndrs->jobodrnum; ?>";
        var p_no = "<?php echo $fthvndrs->prjnm; ?>";
        var sp_no = "<?php echo $fthvndrs->subprjid; ?>";
        var bmsid = '';
        if ($('#bmsid').length) {
            bmsid = "<?php echo $fthvndrs->bmsid; ?>";
        }

        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,
                sp_no: sp_no,
                vnd_id: vnd_id,
                JoId: JoId,
                bmsid: bmsid,
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    function ExcelDownlod_getSubdetails(Type, prjId, subPrjId) {
        if (Type && prjId) { //&& subPrjId
            var url = `VndpreqExlDownlod4modalData.php?action=ExcelDownlod_getSubdetails&caltype=${Type}&prjId=${prjId}&subPrjId=${subPrjId}`;
            window.open(url, '_blank'); // Open in a new tab
        } else {
            alert('In valid Request ! Try Agai by closing the modal');
        }
    }

    function ExcelDownlod_getSubdetails2(subAction, vnd_id, JoId, prjnm, subPrj, bmsid) {
        if (subAction) {
            var url = `VndpreqExlDownlod4modalData.php?action=ExcelDownlod_getSubdetails2&caltype=${subAction}&vnd_id=${vnd_id}&JoId=${JoId}&prjnm=${prjnm}&subPrj=${subPrj}&bmsid=${bmsid}`;
            window.open(url, '_blank'); // Open in a new tab
        } else {
            alert('In valid Request ! Try Agai by closing the modal');
        }
    }

    function showvendorledger() {
        var vnd_id = "<?php echo $fthvndrs->vendornm; ?>"
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: "showvendorledgerstmt",
                cust_id: vnd_id,
            },
            success: function(res) {
                $(".modal-title").html("Vendor Ledger Statement");
                $(".modal-body").html(res);
            }
        });
    }

    function extractInteger(input) {
        if (typeof input !== "string") {
            console.error("extractInteger received an invalid input:", input);
            return ''; // Return an empty string if input is not valid
        }
        const result = input.match(/\d+/);
        return result ? result[0] : ''; // Return the first match or an empty string if none found
    }

    function LoaderCloseOf() {
        count++;
        if (count == 3) {
            setTimeout(function() {
                $("#loader").css('display', 'none');
            }, 1500);
        }
    }
</script>
<!-- end of Payment details script -->

<!-- Approval Script section -->
<script>
    $(document).ready(function() {
        var payReqType = "<?php echo $fthvndrs->emergency_pay; ?>";
        if (payReqType == '1') {
            $('.ptypeClrBg').css('background-color', '#00e5ff');
            $('.ptypeClrBg .table-bordered, .ptypeClrBg .table-bordered th, .ptypeClrBg .table-bordered td, .ptypeClrBg .table-bordered tr').css('border', '1px solid #0000005c');
        }
        $('#backButton').on('click', navigateBack);
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
        // document.addEventListener('contextmenu', function(e) {
        //        alert('Right Cliks Not Allowed')
        //       e.preventDefault();
        // });
    });

    function navigateBack(event) {
        event.preventDefault();
        var previousPageURLs = sessionStorage.getItem('previousPageURLPmtV');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = '../mngmypayreq.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = '../mngpayrequest.php';
            } else if ($previous == 'lst3') {
                $redirectUrl = SITE_URL . "/basic/finance/Pending_apvl_payReq/Vendor_payRequest.php";
            } else if ($previous == 'lst4') {
                $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
            } else if ($previous == 'lst5') {
                $redirectUrl = SITE_URL . "/basic/finance/payment/finalrequest.php";
            } else {
                $redirectUrl = SITE_URL . "/basic/index.php";
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    }

    function formSubmit(FormType) {
        var formElement = document.querySelector("form[name='form']");
        var formData = new FormData(formElement); // Use form element to populate FormData

        console.log([...formData]); // Log FormData content (converts FormData into an array to visualize)

        formData.append('formType', FormType); // Append formType to the FormData
        formData.append('invno', $("#invno").val());
        if (FormType == 'CancelSubmit') {
            formData.append('invno', $("#invno").val());
        }
        $.ajax({
            url: 'apv_Update_handling.php', // URL to handle the form
            type: 'POST',
            data: formData,
            contentType: false, // Important for file upload
            processData: false, // Important for file upload
            success: function(response) {
                if (typeof response === "string") {
                    response = JSON.parse(response);
                }
                if (response.status == 'success') {
                    alert(response.message);
                } else if (response.status == 'error') {
                    alert(`${response.message}, or contact our support team for assistance.`)
                    console.log(response.message);
                }
                var previousPageURLs = sessionStorage.getItem('previousPageURLPmtV');
                if (previousPageURLs) {
                    window.location.href = previousPageURLs;
                } else {
                    <?php
                    $redirectUrl = '';
                    if ($previous == 'lst1') {
                        $redirectUrl = '../mngmypayreq.php';
                    } else if ($previous == 'lst2') {
                        $redirectUrl = '../mngpayrequest.php';
                    } else if ($previous == 'lst3') {
                        $redirectUrl = SITE_URL . "/basic/finance/Pending_apvl_payReq/Vendor_payRequest.php";
                    } else if ($previous == 'lst4') {
                        $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
                    } else if ($previous == 'lst5') {
                        $redirectUrl = SITE_URL . "/basic/finance/payment/finalrequest.php";
                    } else {
                        $redirectUrl = SITE_URL . "/basic/index.php";
                    }
                    echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                    ?>
                }
            },
            error: function(error) {
                console.error('Error submitting form:', error); // Log errors if any
                alert("There was an error submitting the form Please try again with Closing All the tab.");
                window.location.href = "VwvendorPayrqst.php?id=<?php echo $prid; ?>";
            }
        });
    }


    function callme(type) {
        $.ajax({
            url: "modals.php",
            method: "POST",
            data: {
                type: type
            },
            success: function(data) {
                var $tabContent = $('#tab_cntent');
                $tabContent.empty();
                var obj = JSON.parse(data);
                $tabContent.html(obj['pgHtml']);
            }

        });
    }

    function aprve() {
        var msg = $('#appr_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#appr_msg").css("border", 'red');
            $('#appr_msg').css("border", "1px solid red");
            $('#appr_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Approve ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            event.preventDefault();
            formSubmit('ApproveSubmit')
        }
    }


    function cencel() {
        var msg = $('#cancel_rf').val().trim();
        if (msg === '') {
            $("#cancel_rf").css("border", 'red');
            $("#cancel_rf").css("border", "1px solid red");
            $('#cancel_rf').focus();
            alert('Please provide a reject reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Reject ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('CancelSubmit') // Submit the form if user confirms
        }
    }

    function reck() {
        var msg = $('#rechk_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#rechk_msg").css("border", 'red');
            $('#rechk_msg').css("border", "1px solid red");
            $('#rechk_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Recheck ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            event.preventDefault();
            formSubmit('RecheckSubmit')
        }
    }

    function hold() {
        var hold_days = $("#hold_days").val();
        var msg = $('#hold_msg').val().trim();
        if (hold_days == "") {
            $("#hold_days").css('border', '1px solid red');
            $("#hold_days").focus();
            return false;
        }
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Hold reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Hold ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('HoldSubmit') // Submit the form if user confirms
        }
    }

    function rels() {
        var msg = $('#release_msg').val().trim();
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Release reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Release ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('ReleaseSubmit') // Submit the form if user confirms
        }
    }
</script>