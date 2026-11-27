
<?php require_once('../config.php'); 

$slt_sanctIDall=array();
$slt_sanctIDall["arr_sanctID_all"]=array();

if(isset($_POST['orgid']))
{
  $today_date= date("Y-m-d");
  $result = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `org_id`='".$_POST['orgid']."' AND ((`firstg_apv`='1' AND `scndstg_apv`='2') AND (`firstg_cancl`='0' AND `scndstg_cancl`='0')) AND do_exp >='".$today_date."' ORDER BY sanc_id ASC");

  if($result->num_rows > 0)
  {
    while($sanctionID= mysqli_fetch_object($result))
    {
      $staSanctID=array(
        "sanctionID" => $sanctionID->id,
        "sanc_id_name" => $sanctionID->sanc_id,
        "institute_type" => $sanctionID->fin_inst_type,
        "nody" =>"1"
      );
      array_push($slt_sanctIDall["arr_sanctID_all"], $staSanctID);
    }
  }
  else
  {
    $staSanctID=array(  
      "nody" =>"0"
    );
    array_push($slt_sanctIDall["arr_sanctID_all"], $staSanctID);
  }
  echo json_encode($slt_sanctIDall);
}

?>





