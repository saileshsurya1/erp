<?php
require_once('../../../auth.php');
require_once('../../../config.php');
//include_once('../../../approvalmatrixfunction.php');
require_once('../payfunction.php');
include('function.php');

$reqid  = $_POST['reqid'];  //-- primary id of hr_fnf_settlements table
$reqfor = $_POST['reqfor']; 
$mode   = $_POST['mode'];

// echo"$reqid"; exit();

if ($mode == 'online') {
    $paybutton = "Click For Payment";
} elseif ($mode == 'offline') {
    $paybutton = "Manual Confirmation";
} else {
    $paybutton = "Pay";
}

$query = mysqli_query($con,"SELECT x.`id`, x.`settlement_unique_id`, x.`settlement_remark`, x.`emp_id`, x.`final_amount`, x.`created_on`, x.`created_by`, x.`organization_id`, x.`project_id`, x.`subproject_id`, x.`payment_status`, x.`banking_status`, o.`organisation`, p.`pname`, sp.`spname` FROM `hr_fnf_settlements` x LEFT JOIN `prj_organisation` o ON x.`organization_id` = o.`id` LEFT JOIN `prj_project` p ON x.`project_id` = p.`id` LEFT JOIN `prj_subproject` sp ON x.`subproject_id` = sp.`id` WHERE x.`settlement_app_status`='1' AND x.`payment_status` = '0' AND x.`banking_status` = '0' AND x.`id`='$reqid'");
$row = mysqli_fetch_object($query);

$reqst_To      = !empty(getAllemployeedetails($con, $row->emp_id, true)) ? getAllemployeedetails($con, $row->emp_id, true) : "Not Available";
$createdby     = !empty(getAllemployeedetails($con, $row->created_by, true)) ? getAllemployeedetails($con, $row->created_by, true) : "Not Available";
$created_on    = (!empty($row->created_on) && $row->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->created_on)) : '0000-00-00';

$settlement_unique_id = $row->settlement_unique_id;
$org_name     = $row->organisation;
$prj_nnm      = $row->pname;
$subprj_nm    = $row->spname;
$final_amount = $row->final_amount;
$settlement_remark = $row->settlement_remark;
$bene_id      = mysqli_real_escape_string($con, $row->emp_id);
//Beneficiary details
$benedeatils     = getBeneficiaryDetails($con, $bene_id, "mstr_emp");
//== Benificiary name
$benificiary_name= getBeneficiaryName($con, $benedeatils);

?>

<div class="modal-body mt-2">
    <!-- Payment Details -->
    <div class="card border-primary mb-3">
        <div class="card-header">
            <div class="info-box">
                <label><strong>Payment Details</strong></label>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label><strong>Request No :</strong></label>
                    <div class="modal-value">
                        <?php echo $settlement_unique_id; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Organisation :</strong></label>
                    <div class="modal-value">
                        <?php echo $org_name; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Project :</strong></label>
                    <div class="modal-value">
                        <?php echo $prj_nnm; ?>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label><strong>Sub Project :</strong></label>
                    <div class="modal-value">
                        <?php echo $subprj_nm; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Request To :</strong></label>
                    <div class="modal-value">
                        <?php echo $reqst_To; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Request By :</strong></label>
                    <div class="modal-value">
                        <?php echo $createdby; ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <label><strong>Request Date :</strong></label>
                    <div class="modal-value">
                        <?php echo $created_on; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Total Amount :</strong></label>
                    <div class="modal-value">
                        ₹ <?php echo number_format($final_amount, 2); ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Purpose :</strong></label>
                    <div class="modal-value">
                        <?php echo $settlement_remark; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Beneficiary Details -->
    <div class="card border-success">
        <div class="card-header">
            <h5 class="mb-0" style = "font-weight:bold;">Beneficiary Details</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0 w-100">
                    <thead>
                        <tr>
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
                        <tr>
                            <td class="text-primary"><?php echo $benificiary_name; ?>
                            </td>
                            <td>
                                <?php
                                if ($benedeatils) {
                                    $account_no = !empty($benedeatils->account_no) ? $benedeatils->account_no : '';
                                    if ($benedeatils->accunt_type == 'Domestic') {
                                        $ifsc =  $benedeatils->domtic_ifsc;
                                    } else if ($benedeatils->accunt_type == 'International') {
                                        $ifsc =  $benedeatils->swift_code;
                                    }else {
                                        $ifsc = '';
                                    }
                                    $subtype = $benedeatils->subtype;
                                    $banknm  = $benedeatils->banknm;
                                    $beneficiary_nmid = $benedeatils->beneficiary_nm;
                                    //if ($benedeatils->benecode == '') {
                                    if (empty($benedeatils->benecode)) {
                                        $benecode = '<a class="btn btn-primary mr-1" onclick="generateBene(\'' . $account_no . '\', \'' . $ifsc . '\', \'' . $banknm . '\', \'' . $beneficiary_nmid . '\', \'' . $subtype . '\')" style="cursor:pointer; font-size:12px">Generate</a>';
                                    } else {
                                        $benecode = $benedeatils->benecode;
                                    }
                                }else{
                                    $benecode = 'Not Available';
                                }
                                echo $benecode;
                                ?>
                            </td>
                            <td>
                                <?php 
                                $fin_grouping_subtype = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
                                echo $fin_grouping_subtype ? $fin_grouping_subtype : 'Not Available'; 
                                ?>
                            </td>
                            <td><?php echo $benedeatils->accunt_type ? $benedeatils->accunt_type : 'Not Available'; ?></td>
                            <td class="text-primary"><?php echo $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';; ?></td>
                            <td><?php echo $benedeatils->banknm ? $benedeatils->banknm : 'Not Available'; ?></td>
                            <td class="text-primary">
                                <?php 
                                if ($benedeatils->accunt_type == 'Domestic') {
                                    $ifsc =  $benedeatils->domtic_ifsc;
                                } else if ($benedeatils->accunt_type == 'International') {
                                    $ifsc =  $benedeatils->swift_code;
                                }
                                echo $ifsc ? $ifsc : 'Not Available'; 
                                ?>
                            </td>        
                            <td><?php echo $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card-footer text-center">
        <?php
        if ( $benedeatils && !empty($benedeatils->account_no) ) {

            if (!empty($benedeatils->benecode)) {
                //========PAYMENT BUTTON
                ?>
                <?php if ($mode == 'online' && !empty($benedeatils->account_no) && !empty($benedeatils->subtype)) { ?>
                    <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal"
                    onclick="paymentfunction('<?php echo $reqid; ?>','<?php echo $benificiary_name; ?>','<?php echo $row->final_amount; ?>','<?php echo $benedeatils->account_no; ?>','<?php echo $ifsc; ?>','<?php echo $benedeatils->banknm; ?>', '<?php echo $benedeatils->branchnam; ?>','hr_fnf_settlements','FNF','<?php echo $benedeatils->benecode; ?>')"> <?php echo $paybutton; ?> </a>

                <?php } else { ?>
                    <a class="btn btn-primary my-1" onclick="offlinesubmit('<?php echo $reqid; ?>','hr_fnf_settlements','FNF','<?php echo $mode; ?>');"><?php echo $paybutton; ?>
                    </a>

                <?php } 
            } else {
                // NO BENE CODE
                ?>
                <?php if ($mode == 'online') { ?>
                    <a class="btn btn-warning" data-toggle="modal" data-target="#paymentalertmodal" onclick="alertfunction()">
                        Pay
                    </a>
                <?php } else { ?>
                    <a class="btn btn-primary my-1"
                    onclick="offlinesubmit('<?php echo $reqid; ?>','hr_fnf_settlements','FNF','<?php echo $mode; ?>');">
                        <?php echo $paybutton; ?>
                    </a>
                <?php } ?>

                <div class="text-center text-danger mt-2" style="font-weight:bold">
                    Please Add Benecode !!
                </div>

                <?php
            }

        } else {
            ?>
            <div class="text-center text-danger" style="font-weight:bold">
                Please Add Beneficiary Account Details !!
            </div>
            <?php
        }
        ?>
    </div> 
</div>
