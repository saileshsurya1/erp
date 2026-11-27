<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  $beneAccNum = $_POST['beneficiaryaccountno'];
  $beneid = $_POST['beneficiaryId'];
  $beneIfscCode = $_POST['beneficiaryifsc'];
  $subtype = $_POST['subtype'];
  $benecodegen = rand(10000, 99999);
  $beneCode = 'ERP00'.$benecodegen.$beneid;
  $updateqry = mysqli_query($con, "UPDATE `fin_beneficiary_accuntdtls` SET `benecode`='".$beneCode."' WHERE (account_no ='".$beneAccNum."' AND domtic_ifsc = '".$beneIfscCode."') OR (account_no ='".$beneAccNum."' AND swift_code = '".$beneIfscCode."')");
echo 1;
exit;