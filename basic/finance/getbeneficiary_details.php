<?php 
// this file also used to add value after security type changed 
require_once('../auth.php');
require_once('../config.php');  
$requesttype = $_GET['requesttype'];
$beneficiaryid = $_GET['id'];
$subtype = $_GET['subtype'];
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
                $sqltotalresult = mysqli_query($con,"SELECT * FROM `fin_beneficiary_accuntdtls` x WHERE `primry_ac_stus`= '1' AND `beneficiary_nm` = ".$beneficiaryid);
                    $fetch = mysqli_fetch_object($sqltotalresult); ?>
                <td>
                  <?php
                    $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
                    $res = mysqli_fetch_object($sql);
                    $lnkwith=$res->lnkwith;
                    $col_nm=$res->col_nm;
                    $beneficiary_nmid = $beneficiaryid;
                    $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='".$beneficiary_nmid."'");
                    $fthbnficiary = mysqli_fetch_object($gtbnficiary);
                    echo $fthbnficiary->$col_nm; 
                  ?>
                </td>
                <td><?php  
                    $sqlr = mysqli_query($con,"SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
                    $reser = mysqli_fetch_object($sqlr);
                    echo $reser->subtypenm;?>
                </td>
                <td><?php echo $fetch->accunt_type ? $fetch->accunt_type :'NOT AVAILABLE'; ?></td>
                <td><?php echo $fetch->account_no ? $fetch->account_no :'NOT AVAILABLE'; ?></td>
                <td><?php echo $fetch->banknm ? $fetch->banknm :'NOT AVAILABLE'; ?></td>
                <td>
                  <?php 
                  if($fetch->accunt_type == '') {
                    echo 'NOT AVAILABLE';
                  }else if($fetch->accunt_type == 'Domestic') {
                    echo $fetch->domtic_ifsc;
                  }else if($fetch->accunt_type == 'International') {
                    echo $fetch->swift_code;
                  }
                  ?>
                </td>
                <td><?php echo $fetch->branchnam ? $fetch->branchnam :'NOT AVAILABLE'; ?></td>
            </tbody>
        </table>
    </div>
</div>