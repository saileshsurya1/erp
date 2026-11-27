
<?php require_once('../../config.php'); ?>


<?php
$slt_unitall=array();
$slt_unitall["arr_unit_all"]=array();

if(isset($_POST['m_id']))
{
  $p_id = $_POST['m_id'];
  $s_id = $_POST['sub_proj'];


    $result = mysqli_query($con, "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$p_id' AND `subprj_id` = '$s_id' AND `status` ='1'");
    // echo "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$p_id' AND `subprj_id` = '$s_id' AND `status` ='1'";

    if($result->num_rows > 0)
    {
      while($sub_project_name = mysqli_fetch_object($result))
      {
        $staUnit=array(
          "unitid" => $sub_project_name->id,
          "unitname" => $sub_project_name->unit,
          "nody" =>"1"
        );
        array_push($slt_unitall["arr_unit_all"], $staUnit);
      }
    }
    else
    {
      $staUnit=array(  
        "nody" =>"0"
      );
      array_push($slt_unitall["arr_unit_all"], $staUnit);
    }
    echo json_encode($slt_unitall);
}

?>





