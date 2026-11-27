
<?php 
require_once('../../../config.php'); 

$slt_sanctIDall=array();
$slt_sanctIDall["arr_sanctID_all"]=array();

if(isset($_POST['orgid']))
{
  $today_date= date("Y-m-d");
  $result = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` f WHERE f.`org_id` = '".$_POST['orgid']."' AND f.`finaldd_status` = '1' AND f.`do_exp` >= '".$today_date."' AND f.`id` IN ( SELECT MAX(sub_f.`id`) FROM `fin_loan_sanction` sub_f WHERE sub_f.`finaldd_status` = '1' GROUP BY sub_f.`sanc_id` ) AND NOT EXISTS ( SELECT * FROM `fin_lclimit` lc WHERE f.`id` = lc.`sanctionID` ) ORDER BY f.`id` DESC");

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





