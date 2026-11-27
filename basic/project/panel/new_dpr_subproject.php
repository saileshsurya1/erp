
<?php require_once('../../config.php'); ?>

<?php
$slt_subprojall=array();
$slt_subprojall["arr_subproj_all"]=array();

if(isset($_POST['s_id']))
{
  $s_id = $_POST['s_id'];

$result = mysqli_query($con, "SELECT z.id,z.spname FROM `prj_order_details` x , `prj_order` y, `prj_subproject` z,`prj_order_add` a WHERE x.unique_id =y.unique_id AND x.unique_id =a.unique_id AND  x.sp_name = z.id AND y.project_name = '$s_id' AND y.approve_status='1' GROUP BY z.id");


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





