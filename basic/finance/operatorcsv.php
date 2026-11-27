<?php
$filename = "Operator_Details_".time().".csv";
header("Content-Type: text/csv");
?>
<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
include "operator_payment/clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);
?>

<?php
$file = fopen($filename,"w");

$projid = $_GET['selprojname'];
$subprojid = $_GET['selsubprj'];

if(isset($_GET['selprojname']) && $_GET['selprojname']!="" && isset($_GET['selsubprj']) && $_GET['selsubprj']!="")
{
  $mainsql = "SELECT 
        pom.id, pom.operatorid, pom.operatorname, pom.status, pom.approvalstatus, pom.holdstatus, podtls.prjid, podtls.subprjid, podtls.stateid, 
        podtls.distid, podtls.blockid, podtls.habitatid, pom.enteredby
        FROM prj_optr_master pom, prj_optr_prjdetails podtls
        WHERE pom.operatorid=podtls.optrid AND podtls.prjid='$projid' AND podtls.subprjid='$subprojid'";

  $fetchdata = mysqli_query($con, $mainsql);
  $numrows = mysqli_num_rows($fetchdata);
}

$lineData = array("SLNO","OPERATOR NAME","PROJECT NAME","SUB-PROJECT NAME","STATE","DISTRICT","BLOCK","HABITAT"); 
fputcsv($file,$lineData);

if($numrows > 0){
  $i = 1;

  while($datas = mysqli_fetch_object($fetchdata)){
    $operatorName = $datas->operatorname;
    $ProjectName = $objOptrPayment->getProjectName($datas->prjid);
    $SubProject = $objOptrPayment->getSubProjectName($datas->subprjid, $datas->prjid);
    $State = $objOptrPayment->getStateName($datas->stateid);
    $District = $objOptrPayment->getDistrictName($datas->distid, $datas->stateid);
    $Block = $objOptrPayment->getBlockName($datas->blockid, $datas->stateid, $datas->distid);
    $Habitat = $objOptrPayment->getHabitatName($datas->habitatid, $datas->stateid, $datas->distid, $datas->blockid);
  
    $lineData2 = array($i,$operatorName,$ProjectName,$SubProject,$State,$District,$Block,$Habitat);                    
    fputcsv($file,$lineData2);
    $i++;
  }
  fclose($file);
}
if($file)
{
header("Content-Description: File Transfer");
readfile($filename);
unlink($filename);
exit();
}
?>

