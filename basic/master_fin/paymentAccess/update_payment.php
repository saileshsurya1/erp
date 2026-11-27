<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../../workflownotif.php');
    include('../../approvalmatrixfunction.php');
    $msg = '';
    if ($_POST['action'] === 'updatesbmt') {
        $id = mysqli_real_escape_string($con, $_GET['id']);        
        $selectedPayment = mysqli_real_escape_string($con, $_POST['payment_value']);        
        $employees = isset($_POST['employees']) ? $_POST['employees'] : array();
    if (empty($selectedPayment) || empty($employees)) {
        echo "Invalid data provided";
        exit;
    }
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $updated_by = $_SESSION['ERP_SESS_ID'];
    $type = mysqli_real_escape_string($con, $_POST['type_value']); 
    // Fetch existing values from the database
    $fetchQuery = "SELECT `payment`, `employees` FROM `fin_payment_access` WHERE `id`='$id'";
    $fetchResult = mysqli_query($con, $fetchQuery);

    if (!$fetchResult) {
        echo "Error fetching existing values: " . mysqli_error($con);
        exit;
    }

    $existingData = mysqli_fetch_assoc($fetchResult);    
    $existingPayment = $existingData['payment'];   
    $existingEmployees = explode(', ', $existingData['employees']);
    $checkQuery = "SELECT `id` FROM `fin_payment_access` WHERE `payment` = '$existingPayment' AND `employees` = '$existingEmployees' AND `id` <> '$id' AND `type` = '$type'";

    $checkResult = mysqli_query($con, $checkQuery);
    $rowcount = mysqli_num_rows($checkResult);

    if ($rowcount == 0) {
        $employee_names = array();
        foreach ($employees as $employee_id) {
            $emp_query = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE `status`='1' AND `id` = '$employee_id'");
            if ($emp_row = mysqli_fetch_assoc($emp_query)) {
                $employee_names[] = mysqli_real_escape_string($con, $emp_row['id']);
            }
        }
        $employerec = implode(', ', $employee_names);

        // Update the record
        $updateQuery = "UPDATE `fin_payment_access` SET 
                        `payment`='$selectedPayment', 
                        `employees`='$employerec', 
                        `created_on`='$created_on', 
                        `created_by`='$created_by',                         
                        `updated_by`   ='$updated_by', 
                        `type` = '$type',                      
                        `status`='0' 
                        WHERE `id`='$id'";

        $updateResult = mysqli_query($con, $updateQuery);
        if ($updateResult) {
            echo "1"; // Success indicator
        } else {
            echo "2";
        }
    } else {
        echo "Duplicate payment value";
    }
}
?>
