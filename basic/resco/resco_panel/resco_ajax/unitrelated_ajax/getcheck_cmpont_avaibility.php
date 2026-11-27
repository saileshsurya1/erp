<?php 
    require_once('../../../../auth.php'); 
    require_once('../../../../config.php'); 
?>
<?php

    if(isset($_POST['component'])){
       $component = mysqli_real_escape_string($con, $_POST['component']);
       $prj_nmid = $_POST['prj_nmid'];
       $subprj_nmid = $_POST['subprj_nmid'];

       $query = "SELECT * FROM resco_add_components WHERE project_id='$prj_nmid' AND subproject_id='$subprj_nmid' AND components='$component'";

        $result = mysqli_query($con,$query);
        if (mysqli_num_rows($result) > 0) {
            echo "1";
        } 
        else{

            echo '0';
        }

       
       exit();
    }
    // if(isset($_POST['unitnm'])){
    //    $unitnm = mysqli_real_escape_string($con, $_POST['unitnm']);
    //    $prj_nmid = $_POST['prj_nmid'];
    //    $subprj_nmid = $_POST['subprj_nmid'];

    //    $query = "SELECT count(*) as unitname FROM resco_prjdetails WHERE prj_id='$prj_nmid' AND subprj_id='$subprj_nmid' AND unit='$unitnm'";

    //     $result = mysqli_query($con,$query);
    //     $response = "<span style='color: green;'>Available.</span>";
    //     if(mysqli_num_rows($result)){
    //         $row = mysqli_fetch_array($result);

    //         $count = $row['unitname'];
        
    //         if($count > 0){
    //             $response = "<span style='color: red;'>Not Available.</span>";
    //         }
       
    //     }

    //    echo $response;
    //    die;
    // }

    
?>