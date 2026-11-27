<?php
  require_once('../../config.php');
  $filename = 'openingbalance.csv';
  $file = fopen($filename, 'w');
  $column_headers = array("Sl.No.", "Organisation", "Type", "Name of The Type","Amount Type", "Opening Balance Amount","Balance As On Date","Created By","Created On");
  fputcsv($file, $column_headers);
  $result = mysqli_query($con,"SELECT x.*,y.fullname FROM `fin_opening_balance` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC"); 
$total_results = mysqli_num_rows($result);
if ($total_results == 0) 
{
    $Error_message = "NO RECORDS FOUND.";
}
$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
  $orgid = $fetch->orgnsn;
  if ($orgid != 0) {
    $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid'");
    $fchorg = mysqli_fetch_object($gtorg);
    $organ = $fchorg->organisation;
  }else {
    $organ = 'Not Available';
  }
  $hdid=$fetch->opnbalfor;
  $gethd = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE id=$hdid");
  $hdres = mysqli_fetch_object($gethd);
  $hdtype=$hdres->subtypenm; 
  $nmid = $fetch->seltypname;
    if ($fetch->opnbalfor==1 || $fetch->opnbalfor==73) { //Supplier
      $gtsplrqr = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$nmid'");
      $fchsplr = mysqli_fetch_object($gtsplrqr);
      $nameoftype = $fchsplr->supplier_name;
    }
    else if ($fetch->opnbalfor ==2) { //Vendor
      $gtvndrqr = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `id`='$nmid'");
      $fchvndr = mysqli_fetch_object($gtvndrqr);
      $nameoftype = $fchvndr->vendor_name;
    }
    else if ($fetch->opnbalfor ==3) { //Transporter
      $gttrnsprtqr = mysqli_query($con, "SELECT `transport_name` FROM `prj_transport` WHERE `id`='$nmid'");
      $fchtrnsprt = mysqli_fetch_object($gttrnsprtqr);
      $nameoftype = $fchtrnsprt->transport_name;
    }
    else if ($fetch->opnbalfor == 38 || $fetch->opnbalfor == 65 || $fetch->opnbalfor == 66 || $fetch->opnbalfor == 67 || $fetch->opnbalfor == 78) { //EMployee
      $gtemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$nmid'");
      $fchemp = mysqli_fetch_object($gtemp);
      $nameoftype = $fchemp->fullname;
    }
    else if ($fetch->opnbalfor ==11) { //Manufacture Debtors
      $gtdbtr = mysqli_query($con, "SELECT `companynm` FROM `fin_customers` WHERE `id`='$nmid'");
      $fchbtr = mysqli_fetch_object($gtdbtr);
      $nameoftype = $fchbtr->companynm;
    }
    else if ($fetch->opnbalfor ==10) { //GST
      $gtgst = mysqli_query($con, "SELECT `gstslab`,`iotyp` FROM `fin_gst_slab` WHERE `id`='$nmid'");
      $fchgst = mysqli_fetch_object($gtgst);
      $nameoftype = $fchgst->gstslab." ($fchgst->iotyp)";
    }
    $data = array($i,$organ,$hdtype,$nameoftype,$fetch->amt_type,$fetch->opnbalamt,$fetch->opnbal_date,$fetch->fullname,$fetch->created_on);
    fputcsv($file, $data);
    $i++;
}
fclose($file);

header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);
unlink($filename);
exit();

?>