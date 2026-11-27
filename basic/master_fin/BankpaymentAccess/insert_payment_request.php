<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../../workflownotif.php');
    include('../../approvalmatrixfunction.php');
    $msg = '';
   
    if ($_POST['action'] === 'usrsbmt') {
        $employees1 = isset($_POST['employees1']) ? $_POST['employees1'] : array();
        $employees = isset($_POST['employees']) ? $_POST['employees'] : array();
        $employees2 = isset($_POST['employees2']) ? $_POST['employees2'] : array();
        $rep_employees = isset($_POST['rep_employees']) ? $_POST['rep_employees'] : array();
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
      
            $employee_names = array();
            foreach ($employees as $employee_id) {
                $emp_query = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE `status`='1' AND `id` = '$employee_id'");
                if ($emp_row = mysqli_fetch_assoc($emp_query)) {
                    $employee_names[] = mysqli_real_escape_string($con, $emp_row['id']);
                }
            }
            $first_approver = array();
            foreach ($employees1 as $employee_id1) {
                $emp_query1 = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE `status`='1' AND `id` = '$employee_id1'");
                if ($emp_row1 = mysqli_fetch_assoc($emp_query1)) {
                    $first_approver[] = mysqli_real_escape_string($con, $emp_row1['id']);
                }
            }
            $third_approver = array();
            foreach ($employees2 as $employee_id2) {
                $emp_query2 = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE `status`='1' AND `id` = '$employee_id2'");
                if ($emp_row2 = mysqli_fetch_assoc($emp_query2)) {
                    $third_approver[] = mysqli_real_escape_string($con, $emp_row2['id']);
                }
            }
            $repayment_approver = array();
            foreach ($rep_employees as $employee_id2) {
                $emp_query2 = mysqli_query($con, "SELECT `id` FROM `mstr_emp` WHERE `status`='1' AND `id` = '$employee_id2'");
                if ($emp_row2 = mysqli_fetch_assoc($emp_query2)) {
                    $repayment_approver[] = mysqli_real_escape_string($con, $emp_row2['id']);
                }
            }
            $employerec1 = implode(', ', $first_approver);
            $employerec = implode(', ', $employee_names);
            $employerec2 = implode(', ', $third_approver);
            $employerec3 = implode(', ', $repayment_approver);

            $insquery = "INSERT INTO `fin_payment_reqst_aprv` (`first_approver`, `sec_approver`, `third_approver`, `repayment_apprv`, `created_on`, `created_by`, `status`) VALUES ('$employerec1', '$employerec', '$employerec2', '$employerec3', '$created_on', '$created_by', '0')";
            $sql = mysqli_query($con, $insquery);
            if ($sql) {
                echo "1"; // Success indicator
            } else {
                echo "3"; // Error message
                echo mysqli_error($con);
            }
    }
?>
