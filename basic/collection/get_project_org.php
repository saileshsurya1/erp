
<?php require_once('../config.php'); 

$slt_projectall=array();
$slt_projectall["arr_project_all"]=array();

if(isset($_POST['orgid']))
{
  $orgid = $_POST['orgid'];

  $result = mysqli_query($con, "SELECT DISTINCT x.project_id, y.* FROM prj_billprint x, prj_project y WHERE x.orgn = '$orgid' AND y.id=x.project_id UNION (SELECT DISTINCT a.project_id, b.* FROM coll_cmc_billprint a, prj_project b WHERE a.orgn = '$orgid' AND a.project_id=b.id)");

  if($result->num_rows > 0)
  {
    while($project= mysqli_fetch_object($result))
    {
      $staProject=array(
        "projectid" => $project->project_id,
        "projectname" => $project->pname,
        "nody" =>"1"
      );
      array_push($slt_projectall["arr_project_all"], $staProject);
    }
  }
  else
  {
    $staProject=array(  
      "nody" =>"0"
    );
    array_push($slt_projectall["arr_project_all"], $staProject);
  }
  echo json_encode($slt_projectall);
}

?>





