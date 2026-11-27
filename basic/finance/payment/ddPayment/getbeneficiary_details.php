<?php 
// this file also used to add value after security type changed 
require_once('../../../auth.php');
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php');	
$requesttype = $_GET['requesttype'];
$beneficiaryid = $_GET['id'];
$subtype = $_GET['subtype'];
$qry = mysqli_query($con,"SELECT lnkwith FROM fin_grouping_subtype WHERE id='$subtype'");
$qry_fetch = mysqli_fetch_object($qry);
?>
<div class="col-lg-12">
    <div class="table-responsive">
        <table id="aptbl" width="100%" class="table table-bordered" border="1">
            <thead>
                <tr> 
                  <th>Beneficiary Name</th>
                  <th>SubType</th>
                  <th>Account Type</th>
                  <th>Account Number</th>
                  <th>Bank Name</th>
                  <th>IFSC/SWIFT Code</th>
                  <th>Branch Name</th>
                </tr> 
            </thead>
            <tbody>
            <?php
                $bene_id = $beneficiaryid;
                $lnkwith = $qry_fetch->lnkwith;
                $subtypes = getSubtypeIds($con, $lnkwith);
                $details = getBeneficiaryDetails($con, $subtypes, $bene_id);
                ?>
                <tr>
                    <td class="clblue"><?php echo $details['beneficiary_name'];?></td>
                    <td class="clblue"><?php echo $details['subtype_name']; ?></td>
                    <td class="clblue"><?php echo $details['accunt_type']; ?></td>
                    <input type="hidden" name="acc_type"  value="<?php echo $details['accunt_type']; ?>">
                    <td class="clblue"><?php echo $details['account_no'];?></td>
                    <input type="hidden" name="acc_number" value="<?php echo $details['account_no'];?>">
                    <td class="clblue"><?php echo $details['bankname'];?></td>
                    <input type="hidden" name="bnk_name" value="<?php echo $details['bankname']; ?>">
                    <td class="clblue"><?php echo $details['ifsccode'];?></td>
                    <input type="hidden" name="bnk_ifsc" value="<?php echo $details['ifsccode'];?>" readonly>
                    <td class="clblue"><?php echo $details['branchname'];?></td>
                    <input type="hidden" name="bnk_brnc" value="<?php echo $details['branchname'] ; ?>">
                </tr>
            </tbody>
        </table>
    </div>
</div>