<?php 
    require_once('../../../../auth.php'); 
    require_once('../../../../config.php'); 
?>
<?php

//print_r($_POST['mterial_nm']); exit();
if (isset($_POST['mterial_nm'])) {
    $mterial_nm_id = $_POST['mterial_nm'];
    $sub_project = $_POST['sub_p'];
    $project = $_POST['project'];

    $sql = "SELECT * FROM resco_material_add WHERE project_id='$project' AND subproject_id='$sub_project' AND material='$mterial_nm_id' AND status='1'";
    $results = mysqli_query($con, $sql);
    if (mysqli_num_rows($results) > 0) {
      echo "1"; 
    }else{
        echo '0';
    	
    }
    exit();
}

?>