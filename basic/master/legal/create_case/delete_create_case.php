<?php
require_once('../../../config.php');

if (isset($_POST['row_id']) && isset($_POST['create_ref_id'])) {
    $rowId = intval($_POST['row_id']); // Sanitize input
    $create_ref_id = intval($_POST['create_ref_id']);
    
    if ($rowId > 0 && $create_ref_id > 0) {        
        // Prepare the SQL query to delete the row
        $sql = "DELETE FROM leg_create_case_party WHERE id = '$rowId' AND create_ref_id='$create_ref_id'";
        $dlt_qry=mysqli_query($con,$sql);
    

        if ($dlt_qry) {
            // Return success response
            echo "success";
        } else {
            // Return failure response
            echo "error";
        } 
    }
}
?>
<?php
require_once('../../../config.php'); 

if (isset($_POST['dpndrow_id']) && isset($_POST['create_ref_id'])) {
    $dpndrowId = intval($_POST['dpndrow_id']); 
    $create_ref_id = intval($_POST['create_ref_id']); 
    if ($dpndrowId > 0 && $create_ref_id > 0) {
        // Prepare the SQL query to delete the row
        $sql = "DELETE FROM leg_depend_dtl WHERE id = '$dpndrowId' AND create_ref_id = '$create_ref_id'";
        $dlt_qry1 = mysqli_query($con, $sql);
    

        if ($dlt_qry1) {
            // Return success response
            echo "success";
        } else {
            // Log error if query fails (optional) and return failure response
            echo "error";
        }
    }
   
} 
?>

<?php

if (isset($_POST['dtlsrow_id']) && isset($_POST['create_ref_id'])) {
    $dtlrowId = intval($_POST['dtlsrow_id']); 
    $create_ref_id = intval($_POST['create_ref_id']); 

    if ($dtlrowId > 0 && $create_ref_id > 0) {
        // Prepare the SQL query to delete the row
        $sql = "DELETE FROM leg_dtls_desc WHERE id = '$dtlrowId' AND create_ref_id = '$create_ref_id'";
        $dlt_qry2 = mysqli_query($con, $sql);
    
        if ($dlt_qry2) {
            // Return success response
            echo "success";
        } else {
            // Return failure response if query fails
            echo "error";
        } 
    }  
} 
?>
