<?php 
    require_once('../../../auth.php'); 
    require_once('../../../config.php'); 
?>
<?php

///print_r($_POST['sub_p']); exit();
if (isset($_POST['mat_nameid'])) {
    $project = $_POST['project'];
    $sub_p = $_POST['sub_p'];
    $mat_nameid = $_POST['mat_nameid'];
    // $sql = "SELECT * FROM `resco_pr_req_details` WHERE material ='$mat_nameid' AND apvl_stus IN ('0','1','2')";
    $sql = "SELECT x.*, y.material FROM `resco_pr_req` x 
            LEFT JOIN resco_pr_req_details y ON x.unique_id = y.unique_id
            WHERE x.project_id = '$project' AND x.subprj_id='$sub_p' AND y.material ='$mat_nameid' AND x.approval IN ('0','1','2') AND y.apvl_stus IN ('0','1','2')";
    $results = mysqli_query($con, $sql);
    if (mysqli_num_rows($results) > 0) {
      echo "1"; 
    }else{
        echo '0';
    }
    exit();
}

?>