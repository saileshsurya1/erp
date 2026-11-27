<?php 
    require_once('../../../auth.php'); 
    require_once('../../../config.php'); 
?>
<?php


if (isset($_POST['parameter_nm']) && isset($_POST['unit_key'])) {
    $parameter_nm = $_POST['parameter_nm'];
    $unit_key = $_POST['unit_key'];
    $sql = "SELECT * FROM resco_parameters WHERE unitkey_id='$unit_key' AND parm_id='$parameter_nm' ";
   
    $results = mysqli_query($con, $sql);
    if (mysqli_num_rows($results) > 0) {
      echo "1"; 
    }else{
    	
        echo '0';
    }
    exit();
}


///print_r($_POST['sub_p']); exit();
// if (isset($_POST['sub_p'])) {
//     $sub_project = $_POST['sub_p'];
//     $project = $_POST['project'];
//     $sql = "SELECT * FROM resco_valuation_add WHERE subproject_id='$sub_project' and project_id='$project'";
//     $results = mysqli_query($con, $sql);
//     if (mysqli_num_rows($results) > 0) {
//       echo "1"; 
//     }else{
//       echo '0';
//     }
//     exit();
//   }
?>