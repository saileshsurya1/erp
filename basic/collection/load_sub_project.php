
<?php require_once('../config.php'); ?>

<?php
$slt_subprojall=array();
$slt_subprojall["arr_subproj_all"]=array();

if(isset($_POST['prjid']))
{
  $prjid = $_POST['prjid'];

    $result = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `pid` = '$prjid' AND `status`='1'");
    // echo "SELECT * FROM `prj_subproject` WHERE `pid` = '$s_id' AND `status`='1'";

    if($result->num_rows > 0)
    {
      while($sub_project_name = mysqli_fetch_object($result))
      {
        $sta_sub_proj=array(
          "subproj_id" => $sub_project_name->id,
          "subproj_name" => $sub_project_name->spname,
          "nody" =>"1"
        );
        array_push($slt_subprojall["arr_subproj_all"], $sta_sub_proj);
      }
    }
    else
    {
      $sta_sub_proj=array(  
        "nody" =>"0"
      );
      array_push($slt_subprojall["arr_subproj_all"], $sta_sub_proj);
    }
    echo json_encode($slt_subprojall);
}
?>





