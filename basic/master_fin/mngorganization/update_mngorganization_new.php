<?php

require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');

// echo "<pre>"; print_r($_POST);exit;
if ($_POST['action'] === 'updatesbmt') {
 
    $id = $_GET['id'];

    // Fetch the organization details from the database based on the $id
    $sql = "SELECT * FROM prj_organisation WHERE id = $id";
    $result = mysqli_query($con, $sql);
    // echo $result;exit;
    if($result) {
    //    echo "hello";exit;
        $row = mysqli_fetch_assoc($result); 
        
            // Get the updated data from the form
            $organisation = mysqli_real_escape_string($con, $_POST['organisation']);
        
            $description = mysqli_real_escape_string($con, $_POST['description']);
            $cin_no = mysqli_real_escape_string($con, $_POST['cin_no']);
            $created_by = $_SESSION['ERP_SESS_ID'];
            
            if (isset($_FILES['fa_id_pic'])) {
              $file_name = $_FILES['fa_id_pic']['name'];
              $file_tmp = $_FILES['fa_id_pic']['tmp_name'];
  
              // Specify the directory for the image and move it to the destination
              $file_destination = 'photo_id/' . $file_name;
              move_uploaded_file($file_tmp, $file_destination);
          }

          // Handle "Stamp Image" file upload
          if (isset($_FILES['stmp_id_pic'])) {
            $stmp_file_name = $_FILES['stmp_id_pic']['name'];
            $stmp_file_tmp = $_FILES['stmp_id_pic']['tmp_name'];

            // Specify the directory for the image and move it to the destination
            $stmp_file_destination = 'photo_id/' . $stmp_file_name;
            move_uploaded_file($stmp_file_tmp, $stmp_file_destination);
        }
        
            // Update the organization's data in the database
            $update_sql = "UPDATE prj_organisation SET organisation = '$organisation', cin_no = '$cin_no', description = '$description', ltrhead_image = '$file_name', stmp_id_pic = '$stmp_file_name' WHERE id = $id";
            $update_result = mysqli_query($con, $update_sql);

            if ($update_result) {
                echo "1"; // Success
            } else {
                echo "0"; // Failure
            }
        
    } else {
        $msg = "Error fetching organization details: " . mysqli_error($con);
    }
}
?>