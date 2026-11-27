<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include('function.php');

$reqid = $_POST['reqid'];
$reqfor = $_POST['reqfor'];
$mode = $_POST['mode'];

// echo"$reqid"; exit();

if ($mode == 'online') {
    $paybutton = "Click For Payment";
} elseif ($mode == 'offline') {
    $paybutton = "Manual Confirmation";
} else {
    $paybutton = "Pay";
}


$query = mysqli_query($con,"SELECT x.*,o.organisation, p.pname,sp.spname,bn.beneficiary_nm,bn.account_no,bn.banknm,bn.branchnam,bn.domtic_ifsc,bn.benecode
FROM hr_fnf_settlements x LEFT JOIN prj_organisation o ON o.id=x.organization_id LEFT JOIN prj_project p ON p.id=x.project_id LEFT JOIN prj_subproject sp ON sp.id=x.subproject_id LEFT JOIN fin_beneficiary_accuntdtls bn ON bn.beneficiary_nm = x.emp_id WHERE x.id='$reqid'");

$row = mysqli_fetch_object($query);

$empname       = !empty(getAllemployeedetails($con, $row->emp_id, true)) ? getAllemployeedetails($con, $row->emp_id, true) : "Not Available";
$createdby     = !empty(getAllemployeedetails($con, $row->created_by, true)) ? getAllemployeedetails($con, $row->created_by, true) : "Not Available";
$created_on    = (!empty($row->created_on) && $row->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->created_on)) : '0000-00-00';

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "SELECT $scrchfld FROM $table WHERE $tblcndtion='$srchcndtn' LIMIT 1");
    $fetchs = mysqli_fetch_object($sqlqry);
    return $fetchs ? $fetchs->$scrchfld : '';
}
$beneficiarydetails = mysqli_query($con, "SELECT bn.* FROM fin_beneficiary_accuntdtls bn WHERE bn.beneficiary_nm = '".$row->emp_id."'");
$beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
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
                        <?php echo $row->settlement_unique_id; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Organisation :</strong></label>
                    <div class="modal-value">
                        <?php echo $row->organisation; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Project :</strong></label>
                    <div class="modal-value">
                        <?php echo $row->pname; ?>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label><strong>Sub Project :</strong></label>
                    <div class="modal-value">
                        <?php echo $row->spname; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Request To :</strong></label>
                    <div class="modal-value">
                        <?php echo $empname; ?>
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
                        ₹ <?php echo number_format($row->final_amount, 2); ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label><strong>Remark :</strong></label>
                    <div class="modal-value">
                        <?php echo $row->settlement_remark; ?>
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
                            <td>
                                <?php
                                echo getDtls($con, 'fullname', 'mstr_emp', 'id', $row->beneficiary_nm);
                                ?>
                            </td>
                            <td>
                                <?php
                                if (mysqli_num_rows($beneficiarydetails) > 0) {
                                $account_no = $beneficiarydtls->account_no ? $beneficiarydtls->account_no : '';
                                if ($beneficiarydtls->accunt_type == 'Domestic') {
                                    $ifsc =  $beneficiarydtls->domtic_ifsc;
                                } else if ($beneficiarydtls->accunt_type == 'International') {
                                    $ifsc =  $beneficiarydtls->swift_code;
                                }
                                $subtype = $beneficiarydtls->subtype;
                                $banknm = $beneficiarydtls->banknm;
                                $beneficiary_nmid = $beneficiarydtls->beneficiary_nm;
                                if ($beneficiarydtls->benecode == '') {
                                    $benecode = '<a class="btn btn-primary mr-1" onclick="generateBene(\'' . $account_no . '\', \'' . $ifsc . '\', \'' . $banknm . '\', \'' . $beneficiary_nmid . '\', \'' . $subtype . '\')" style="cursor:pointer; font-size:12px">Generate</a>';
                                } else {
                                    $benecode = $beneficiarydtls->benecode;
                                }
                            }else{
                                $benecode = 'Not Available';
                            }
                            echo $benecode;
                                ?>
                            </td>
                            <td><?php $fin_grouping_subtype = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls->subtype);
                            echo $fin_grouping_subtype ? $fin_grouping_subtype : 'Not Available'; ?></td>
                            <td><?php echo $beneficiarydtls->accunt_type ? $beneficiarydtls->accunt_type : 'Not Available'; ?></td>
                            <td><?php echo $beneficiarydtls->account_no ? $beneficiarydtls->account_no : 'Not Available';; ?></td>
                            <td><?php echo $beneficiarydtls->banknm ? $beneficiarydtls->banknm : 'Not Available'; ?></td>
                            <td>
                                <?php 
                                if ($beneficiarydtls->accunt_type == 'Domestic') {
                                $ifsc =  $beneficiarydtls->domtic_ifsc;
                                } else if ($beneficiarydtls->accunt_type == 'International') {
                                    $ifsc =  $beneficiarydtls->swift_code;
                                }
                                echo $ifsc ? $ifsc : 'Not Available';
                                ?>
                            </td>        
                            <td><?php echo $beneficiarydtls->branchnam ? $beneficiarydtls->branchnam : 'Not Available'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card-footer text-center">
        <?php
        if ( mysqli_num_rows($beneficiarydetails) > 0 && !empty($beneficiarydtls->account_no) ) {

            if (!empty($beneficiarydtls->benecode)) {
                ?>
                <!-- PAYMENT BUTTON -->
                <?php if ($mode == 'online') { ?>
                    <a class="btn btn-primary my-1" data-toggle="modal" data-target="#paymentopenmodal"
                    onclick="paymentfunction(
                            '<?php echo $reqid; ?>',
                            '<?php echo getDtls($con,'fullname','mstr_emp','id',$row->beneficiary_nm); ?>',
                            '<?php echo $row->final_amount; ?>',
                            '<?php echo $beneficiarydtls->account_no; ?>',
                            '<?php echo $ifsc; ?>',
                            '<?php echo $beneficiarydtls->banknm; ?>',
                            '<?php echo $beneficiarydtls->branchnam; ?>',
                            'hr_fnf_settlements',
                            'FNF',
                            '<?php echo $beneficiarydtls->benecode; ?>'
                    )">
                        <?php echo $paybutton; ?>
                    </a>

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
