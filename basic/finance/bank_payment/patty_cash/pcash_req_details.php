<?php
require_once('../../../config.php');
global $con;
function getBeneficiaryAccWithDetails($con, $beneficiaryId, $subtype = '')
{
    $beneficiaryId = mysqli_real_escape_string($con, $beneficiaryId);

    $q = mysqli_query($con, "SELECT x.`account_no`,x.`accunt_type`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtype) AND `beneficiary_nm` = '" . $beneficiaryId . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");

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
$orgId = $fetch->org_id ?: '';


$beneObj = getBeneficiaryAccWithDetails($con, $fetch->payment_creditor, $fetch->head);
$bankName = $beneObj->banknm ? $beneObj->banknm : 'Not Available';
$bankBranch = $beneObj->branchnam ? $beneObj->branchnam : 'Not Available';
$ifscCode = $beneObj->domtic_ifsc ? $beneObj->domtic_ifsc : 'Not Available';
$beneCode = $beneObj->benecode ? $beneObj->benecode : 'Not Available';


// echo json_encode($fetch);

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
                                    <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal" onclick="pettyCashPaymentfunction('<?= $reqid; ?>','<?= $fetch->Creditor_name; ?>','<?= $fetch->req_amount; ?>','<?= $beneObj->account_no; ?>',
                                    '<?= $ifsc; ?>',
                                    '<?= $beneObj->banknm; ?>',
                                    '<?= $beneObj->branchnam; ?>',
                                    'fin_patty_cash_request','petty_cash',
                                    '<?= $beneObj->benecode; ?>',
                                    '<?= $beneObj->subtype; ?>',
                                    '<?= $fetch->payment_creditor; ?>', '<?= $orgId; ?>','<?= $organisation ?>',)">
                                        <?= $paybutton; ?>
                                    </a>
                                <?php } else { ?>
                                    <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','fin_patty_cash_request','<?php echo $reqfor; ?>','<?php echo $mode; ?>');"><?php echo $paybutton; ?></a>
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