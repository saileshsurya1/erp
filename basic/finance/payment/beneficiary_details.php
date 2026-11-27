<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
  include('payfunction.php');
?>
<legend>
     <h5><b style="color: #2bc59b; margin-left: 20px;">Beneficiary Details</b></h5>
  </legend>
<div class="table-responsive">                        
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
     $preqid = $_GET['id'];
        $x = getbeneficiarydeatils($con,'fin_payment_request_supplier','beneficiary_details','payreq_id',$preqid);
        $json = unserialize($x);
        ?>
     <tbody>
        <tr>
        <td><?php

        echo $fthsplr->supplier_name;
         ?></td>

         <td>
         <?php
           $sqlr = mysqli_query($con,"SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='1'");
           $reser = mysqli_fetch_object($sqlr);
           echo $reser->subtypenm;?>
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