<?php include("../../config.php"); ?>
<?php
  if($_POST['from_str'] == '' || $_POST['orgn_id'] == ''){
    echo 0;
  }
  else{
    $childSql1 = "SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance FROM prj_store_material_transaction_svp WHERE 
    transac_material = '".$_POST['m_id']."' AND transac_organisation='".$_POST['orgn_id']."' AND transac_store='".$_POST['from_str']."' AND transac_stat = 1";
    $childFetchQuery1 = mysqli_query($con,$childSql1);
    $childFetch1 = mysqli_fetch_object($childFetchQuery1);
    if($childFetch1->openingBalance != ''){
      $openningBalance = $childFetch1->openingBalance;
    }
    else{
      $openningBalance = 0;
    }
    echo $openningBalance;
  }
	
?>
