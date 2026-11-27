<?php 
  require_once('../auth.php'); 
  require_once('../config.php'); 
?>
<?php 
  $filename = "spbg_register_lreport_sheet.csv";
  $file = fopen($filename,"w");
  $lineData = array("Slno","SPBG NO","Organisation","Tender No","State","Dept","Amount","R. Date","Status");
  fputcsv($file,$lineData);
  $orngcls= $_GET['orgcl']; 
  $tdatel= date('Y-m-d');
  $result = mysqli_query($con,"SELECT * FROM `fin_spbgdtls` WHERE `finalspbg_status`='1' AND `scnds_aprvl`='2' AND `status`='1' AND `orgnstion`='$orngcls' AND '$tdatel' >= `return_dt` ORDER BY `id` DESC"); 
  $total_results = mysqli_num_rows($result);
  if($total_results == 0) // Set For Record Not Found 
  {
      $Error_message="NO RECORDS FOUND.";
  }   
  $i=1; 
  while($fetch=mysqli_fetch_object($result)){
    $slno =  $i;
    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
    $ftporg= mysqli_fetch_object($orgp);
    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->spbg_tender_no'");
    $fted= mysqli_fetch_object($tend);
    $spbgno= "SPBG".$fetch->id;
    $orgns= $ftporg->organisation; 
    $tenderno = $fted->tndrnum;
    $statsq = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `id`='$fetch->state_spbg'");
    $fetchst = mysqli_fetch_object($statsq);
    $state=$fetchst->sname;
    $deptid = $fetch->dept_spbg;
    $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
    $fetchst = mysqli_fetch_object($sqry);
    $dept= $fetchst->department;
    $amount = $fetch->spbg_amnt;
    if($fetch->return_dt != '0000-00-00'){
      $rdate = $fetch->return_dt;
    }else{ 
      $rdate = "Not Available";
    } 
    $status="Live";
    $lineData = array($slno,$spbgno,$orgns,$tenderno,$state,$dept,$amount,$rdate,$status);
    fputcsv($file,$lineData);
    $i++;
  }
  fclose($file); 
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 
readfile($filename);
// deleting file
unlink($filename);
exit();
                                        
 


?>