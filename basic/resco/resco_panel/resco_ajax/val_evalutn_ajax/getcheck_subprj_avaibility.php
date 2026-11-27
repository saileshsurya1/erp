<?php 
    require_once('../../../../auth.php'); 
    require_once('../../../../config.php'); 
?>
<?php

if (isset($_POST['sub_p'])) 
{
    $sub_project = $_POST['sub_p'];
    $project = $_POST['project'];
    $sql = "SELECT * FROM resco_valuation_add WHERE subproject_id='$sub_project' AND project_id='$project' AND apvl_status IN ('0','1','2')";
   
    $results = mysqli_query($con, $sql);
    if (mysqli_num_rows($results) > 0) 
    {
        echo "1"; 
    }
    else
    {
       echo '0';
        
    }
    exit();
}
/// check two table data //////

// if (isset($_POST['sub_p'])) {
//     $sub_project = $_POST['sub_p'];
//     $project = $_POST['project'];
//     $sql = "SELECT * FROM resco_valuation_add WHERE subproject_id='$sub_project' AND project_id='$project' AND apvl_status IN ('0','1','2')";
   
//     $results = mysqli_query($con, $sql);
//     if (mysqli_num_rows($results) > 0) {
//       echo "1"; 
//     }else{
//     	$sql = "SELECT x.* FROM `prj_valuation` x LEFT JOIN prj_project y ON x.project_id = y.id LEFT JOIN prj_subproject z ON x.subprj_id = z.id WHERE x.status ='1' AND y.ptype = 'RESCO' AND subprj_id='$sub_project' and project_id='$project'";
//     	$results = mysqli_query($con, $sql);
//     	if (mysqli_num_rows($results) > 0) {
//     		echo "1";
//     	} 
//     	else{

//          echo '0';
//     	}
//     }
//     exit();
// }

?>