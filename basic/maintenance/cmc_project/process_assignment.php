<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once "../../erp_reports/all_activity/function.php";

$session_id = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR'];
$p_id = $_POST['p_id'];
$s_id = $_POST['s_id'];
$habitat = $_POST['h1'];

// ==================== TESTING ASSIGNMENT SUBMIT ====================
if(isset($_POST['testsbmt'])) {
    $empid = $_SESSION['ERP_SESS_ID'];
    $project_type = $_POST['type_project'];
    $periodic_test = $_POST['periodically_test'];
    $assign_to = $_POST['person_assigned'];
    $mode = $_POST['mode'];
    $initial_month = $_POST['1st_month'];
    $update_date = date('Y-m-d');
    $unique_id = date('Ymdhis');
    
    $test = mysqli_query($con, "INSERT INTO `main_test` 
        (`project_id`, `subp_id`, `habitat`, `project_type`, `req_testing`, 
         `assign_person`, `mode`, `initial_month`, `status`, `today_date`, 
         `unique_id`, `created_by`) 
        VALUES 
        ('$p_id', '$s_id', '$habitat', '$project_type', '$periodic_test', 
         '$assign_to', '$mode', '$initial_month', '1', '$update_date', 
         '$unique_id', '$empid')");
    
    $test_archive = mysqli_query($con, "INSERT INTO `main_test_archive` 
        (`project_id`, `subp_id`, `habitat`, `project_type`, `req_testing`, 
         `assign_person`, `mode`, `initial_month`, `status`, `today_date`) 
        VALUES 
        ('$p_id', '$s_id', '$habitat', '$project_type', '$periodic_test', 
         '$assign_to', '$mode', '$initial_month', '1', '$update_date')");
    
    $last_id = mysqli_insert_id($con);
    
    // Store activity
    $module = "Maintenance";
    $sub_module = "CMC Project Testing Assignment";
    $sts_dtls = "Raised";
    $module_dtls = "maintenance/cmc_project/cmc_prj_dlts.php?pid=" . $p_id . "&sub_id=" . $s_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
    
    if($test && $test_archive) {
        // Get department head for notification
        $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name, x.dept_head 
            FROM hr_employee_service_register x, mstr_emp y 
            WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id = '$assign_to' AND y.status='1' 
            UNION 
            (SELECT y.id as empID, x.emp_name as name, x.dept_head 
             FROM hr_employee_service_register x, mstr_emp y 
             WHERE x.ref_id <> 0 AND y.id = '$assign_to' AND y.mstr_ref_id = x.ref_id AND y.status='1')");
        $fetchsql = mysqli_fetch_object($ftchmstrdata);
        $nam = $fetchsql->dept_head;
        
        // Get project name
        $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $p_id);
        $efq = mysqli_fetch_object($eq);
        $prj_name = $efq->pname;
        
        // Send workflow notification
        $apprv_id = "$assign_to,$nam";
        $created_id = $_SESSION['ERP_SESS_ID'];
        $msg = "New Testing Assignment of " . $habitat . " Habitat is Added by " . 
               $_SESSION['ERP_SESS_FULLNAME'] . " for " . $prj_name;
        $page_url = "maintenance/cmc_project/cmc_prj_dlts.php?pid=" . $p_id . "&sub_id=" . $s_id;
        sendWfnotification($con, $msg, $last_id, "Testing Assignment Message", "", "", $apprv_id, $page_url, $created_id);
        
        $message = "Testing Assignment succeed";
        echo "<script>
            alert('$message');
            window.location.href='cmc_prj_dlts.php?pid=$p_id&sub_id=$s_id';
        </script>";
    } else {
        echo "<script>
            alert('Testing Assignment failed...retry again');
            window.history.back();
        </script>";
    }
}

// ==================== TESTING ASSIGNMENT UPDATE ====================
if(isset($_POST['testupdate'])) {
    $project_type = $_POST['type_project'];
    $periodic_test = $_POST['periodically_test'];
    $assign_to = $_POST['person_assigned'];
    $mode = $_POST['mode'];
    $initial_month = $_POST['1st_month'];
    $update_date = date('Y-m-d');
    
    $update = mysqli_query($con, "UPDATE main_test 
        SET `assign_person` = '$assign_to' 
        WHERE `project_id`= '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$habitat'");
    
    $test_archive = mysqli_query($con, "INSERT INTO `main_test_archive` 
        (`project_id`, `subp_id`, `habitat`, `project_type`, `req_testing`, 
         `assign_person`, `mode`, `initial_month`, `status`, `today_date`) 
        VALUES 
        ('$p_id', '$s_id', '$habitat', '$project_type', '$periodic_test', 
         '$assign_to', '$mode', '$initial_month', '1', '$update_date')");
    
    $last_id = mysqli_insert_id($con);
    
    // Store activity
    $module = "Maintenance";
    $sub_module = "CMC Project Testing Assignment";
    $sts_dtls = "Updated";
    $module_dtls = "maintenance/cmc_project/cmc_prj_dlts.php?pid=" . $p_id . "&sub_id=" . $s_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
    
    if($update && $test_archive) {
        // Get department head
        $xyz = mysqli_query($con, "SELECT y.id as empID, y.fullname as name, x.dept_head 
            FROM hr_employee_service_register x, mstr_emp y 
            WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id = '$assign_to' AND y.status='1' 
            UNION 
            (SELECT y.id as empID, x.emp_name as name, x.dept_head 
             FROM hr_employee_service_register x, mstr_emp y 
             WHERE x.ref_id <> 0 AND y.id = '$assign_to' AND y.mstr_ref_id = x.ref_id AND y.status='1')");
        $abc = mysqli_fetch_object($xyz);
        $def = $abc->dept_head;
        
        // Get project name
        $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $p_id);
        $efq = mysqli_fetch_object($eq);
        $prj_name = $efq->pname;
        
        // Send notification
        $apprv_id = "$assign_to,$def";
        $created_id = $_SESSION['ERP_SESS_ID'];
        $msg = "Testing Assignment of " . $habitat . " Habitat is Updated by " . 
               $_SESSION['ERP_SESS_FULLNAME'] . " for " . $prj_name;
        $page_url = "maintenance/cmc_project/cmc_prj_dlts.php?pid=" . $p_id . "&sub_id=" . $s_id;
        sendWfnotification($con, $msg, $last_id, "Testing Assignment Message", "", "", $apprv_id, $page_url, $created_id);
        
        $message = "Testing Assignment updated";
        echo "<script>
            alert('$message');
            window.location.href='cmc_prj_dlts.php?pid=$p_id&sub_id=$s_id';
        </script>";
    } else {
        echo "<script>
            alert('Testing Assignment update failed...retry again');
            window.history.back();
        </script>";
    }
}

// ==================== BACKWASH ASSIGNMENT SUBMIT ====================
if(isset($_POST['washsbmt'])) {
    $empid = $_SESSION['ERP_SESS_ID'];
    $periodic_test = $_POST['main_periodic'];
    $assign_to = $_POST['person_operating'];
    $mode = $_POST['mode_back_wash'];
    $initial_month = $_POST['weekday'];
    $update_date = date('Y-m-d');
    $unique_id = date('Ymdhis');
    
    $backwash = mysqli_query($con, "INSERT INTO `main_backwash` 
        (`project_id`, `subp_id`, `habitat`, `req_testing`, `assign_person`, 
         `mode`, `weekday`, `unique_id`, `status`, `today_date`, `created_by`) 
        VALUES 
        ('$p_id', '$s_id', '$habitat', '$periodic_test', '$assign_to', 
         '$mode', '$initial_month', '$unique_id', '1', '$update_date', '$empid')");
    
    $backwash_archive = mysqli_query($con, "INSERT INTO `main_backwash_archive` 
        (`project_id`, `subp_id`, `habitat`, `req_testing`, `assign_person`, 
         `mode`, `weekday`, `status`, `today_date`) 
        VALUES 
        ('$p_id', '$s_id', '$habitat', '$periodic_test', '$assign_to', 
         '$mode', '$initial_month', '1', '$update_date')");
    
    $last_id = mysqli_insert_id($con);
    
    // Store activity
    $module = "Maintenance";
    $sub_module = "CMC Project Backwash Testing";
    $sts_dtls = "Raised";
    $module_dtls = "maintenance/cmc_project/cmc_prj_dlts.php?pid=" . $p_id . "&sub_id=" . $s_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
    
    if($backwash && $backwash_archive) {
        // Get department head
        $ftchmstr = mysqli_query($con, "SELECT y.id as empID, y.fullname as name, x.dept_head 
            FROM hr_employee_service_register x, mstr_emp y 
            WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id = '$assign_to' AND y.status='1' 
            UNION 
            (SELECT y.id as empID, x.emp_name as name, x.dept_head 
             FROM hr_employee_service_register x, mstr_emp y 
             WHERE x.ref_id <> 0 AND y.id = '$assign_to' AND y.mstr_ref_id = x.ref_id AND y.status='1')");
        $fetchs = mysqli_fetch_object($ftchmstr);
        $nams = $fetchs->dept_head;
        
        // Get project name
        $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $p_id);
        $efq = mysqli_fetch_object($eq);
        $prj_name = $efq->pname;
        
        // Send notification
        $apprv_id = "$assign_to,$nams";
        $created_id = $_SESSION['ERP_SESS_ID'];
        $msg = "New Backwash Assignment of " . $habitat . " Habitat is Added by " . 
               $_SESSION['ERP_SESS_FULLNAME'] . " for " . $prj_name;
        $page_url = "maintenance/cmc_project/cmc_prj_dlts.php?pid=" . $p_id . "&sub_id=" . $s_id;
        sendWfnotification($con, $msg, $last_id, "Backwash Assignment Message", "", "", $apprv_id, $page_url, $created_id);
        
        $message = "Backwash Testing succeed";
        echo "<script>
            alert('$message');
            window.location.href='cmc_prj_dlts.php?pid=$p_id&sub_id=$s_id';
        </script>";
    } else {
        echo "<script>
            alert('Backwash Testing failed...retry again');
            window.history.back();
        </script>";
    }
}

// ==================== BACKWASH ASSIGNMENT UPDATE ====================
if(isset($_POST['washupdate'])) {
    $periodic_test = $_POST['main_periodic'];
    $assign_to = $_POST['person_operating'];
    $mode = $_POST['mode_back_wash'];
    $initial_month = $_POST['weekday'];
    $update_date = date('Y-m-d');
    
    $update_wash = mysqli_query($con, "UPDATE main_backwash 
        SET `assign_person` = '$assign_to' 
        WHERE `project_id`= '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$habitat'");
    
    $backwash_archive = mysqli_query($con, "INSERT INTO `main_backwash_archive` 
        (`project_id`, `subp_id`, `habitat`, `req_testing`, `assign_person`, 
         `mode`, `weekday`, `status`, `today_date`) 
        VALUES 
        ('$p_id', '$s_id', '$habitat', '$periodic_test', '$assign_to', 
         '$mode', '$initial_month', '1', '$update_date')");
    
    $last_id = mysqli_insert_id($con);
    
    // Store activity
    $module = "Maintenance";
    $sub_module = "CMC Project Backwash Assignment";
    $sts_dtls = "Updated";
    $module_dtls = "maintenance/cmc_project/cmc_prj_dlts.php?pid=" . $p_id . "&sub_id=" . $s_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
    
    if($update_wash && $backwash_archive) {
        // Get department head
        $fgh = mysqli_query($con, "SELECT y.id as empID, y.fullname as name, x.dept_head 
            FROM hr_employee_service_register x, mstr_emp y 
            WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id = '$assign_to' AND y.status='1' 
            UNION 
            (SELECT y.id as empID, x.emp_name as name, x.dept_head 
             FROM hr_employee_service_register x, mstr_emp y 
             WHERE x.ref_id <> 0 AND y.id = '$assign_to' AND y.mstr_ref_id = x.ref_id AND y.status='1')");
        $klm = mysqli_fetch_object($fgh);
        $ghi = $klm->dept_head;
        
        // Get project name
        $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $p_id);
        $efq = mysqli_fetch_object($eq);
        $prj_name = $efq->pname;
        
        // Send notification
        $apprv_id = "$assign_to,$ghi";
        $created_id = $_SESSION['ERP_SESS_ID'];
        $msg = "Backwash Assignment of " . $habitat . " Habitat is Updated by " . 
               $_SESSION['ERP_SESS_FULLNAME'] . " for " . $prj_name;
        $page_url = "maintenance/cmc_project/cmc_prj_dlts.php?pid=" . $p_id . "&sub_id=" . $s_id;
        sendWfnotification($con, $msg, $last_id, "Backwash Assignment Message", "", "", $apprv_id, $page_url, $created_id);
        
        $message = "Backwash updated";
        echo "<script>
            alert('$message');
            window.location.href='cmc_prj_dlts.php?pid=$p_id&sub_id=$s_id';
        </script>";
    } else {
        echo "<script>
            alert('Backwash update failed...retry again');
            window.history.back();
        </script>";
    }
}
?>