<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../../workflownotif.php');
    include('../../approvalmatrixfunction.php');
    $msg = '';
    $paymentQuery = "SELECT DISTINCT mtd.mstr_type_value
                        FROM master_type_dtls mtd
                        LEFT JOIN fin_payment_access fpa ON mtd.mstr_type_value = fpa.payment
                        WHERE mtd.status = '1'
                        AND mtd.parent_id = 26
                        AND (fpa.payment IS NULL OR fpa.status <> '1')";

    $paymentResult = mysqli_query($con, $paymentQuery);
    if (!$paymentResult) {
        echo "Error fetching payment values: " . mysqli_error($con);
        exit;
    }
    $paymentOptions = array();
    while ($paymentRow = mysqli_fetch_assoc($paymentResult)) {
        $paymentOptions[] = $paymentRow['mstr_type_value'];
    }  
    if ($_POST['action'] === 'usrsbmt') {
        $type = mysqli_real_escape_string($con, $_POST['type']);
        $selectedPayment = mysqli_real_escape_string($con, $_POST['payment']);    
        $checkDuplicateQuery = "SELECT `id` FROM `fin_payment_access` WHERE `payment` = '$selectedPayment' AND `status` = '0' AND `type` = '$type'";
        $checkDuplicateResult = mysqli_query($con, $checkDuplicateQuery);
        $duplicateRowCount = mysqli_num_rows($checkDuplicateResult);
        $employees = isset($_POST['employees']) ? $_POST['employees'] : array(); // An array of selected employees    
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $checkQuery = "SELECT `id` FROM `fin_payment_access` WHERE `payment` = '$selectedPayment'";
        $checkResult = mysqli_query($con, $checkQuery);
        $rowcount = mysqli_num_rows($checkResult);

        if ($duplicateRowCount  > 0) {  
            echo "2"; // Duplicate payment value
        } else {
            $employee_names = array();
            foreach ($employees as $employee_id) {
                $emp_query = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE `status`='1' AND `id` = '$employee_id'");
                if ($emp_row = mysqli_fetch_assoc($emp_query)) {
                    $employee_names[] = mysqli_real_escape_string($con, $emp_row['id']);
                }
            }
            $employerec = implode(', ', $employee_names);
            $insquery = "INSERT INTO `fin_payment_access` (`payment`, `employees`, `created_on`, `created_by`, `type`, `status`) VALUES ('$selectedPayment', '$employerec', '$created_on', '$created_by', '$type', '0')";
            $sql = mysqli_query($con, $insquery);
            if ($sql) {
                echo "1"; // Success indicator
            } else {
                echo "3"; // Error message
                echo mysqli_error($con);
            }
        }
    }
?>
