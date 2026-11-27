<?php
    $filename = "all_login_logs_report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../../auth.php');
    require_once('../../config.php');
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    // Get query parameters if they exist
    if(isset($_GET['query'])){
        $query = $_GET['query'];
    } else {
        // Default query if none provided
        $query = "SELECT t.*, b.fullname, a.employee_id, b1.fullname AS reporting_person, a.position, l.lname, d.dept_name 
                 FROM tbl_erp_login_log t 
                 JOIN mstr_emp b ON t.emp_id = b.id 
                 LEFT JOIN hr_employee_service_register a ON ((a.ref_id = 0 AND a.emp_name = b.id) OR (a.ref_id != 0 AND b.mstr_ref_id = a.ref_id)) 
                 JOIN mstr_emp b1 ON a.reporting_person = b1.id 
                 LEFT JOIN hr_department d ON a.department_id = d.id 
                 LEFT JOIN hr_location l ON a.location_id = l.id 
                 WHERE a.status = '1'";
    }
    
    $file = fopen($filename, "w");
    
    // Define CSV headers
    $lineData = array(
        "Sl No", 
        "Employee Name", 
        "Employee ID", 
        "Department", 
        "Location", 
        "Position", 
        "Reporting Authority", 
        "Login Date", 
        "Login Time", 
        "IP Address"
    );
    
    fputcsv($file, $lineData);
    
    // Apply filters if they exist
    if(isset($_GET['action'])){
        $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
        $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
        $srcname = isset($_GET['srcname']) ? $_GET['srcname'] : '';
        $srcempid = isset($_GET['srcempid']) ? $_GET['srcempid'] : '';
        $srcdepartment = isset($_GET['srcdepartment']) ? $_GET['srcdepartment'] : '';
        $srclocation = isset($_GET['srclocation']) ? $_GET['srclocation'] : '';
        $srcposition = isset($_GET['srcposition']) ? $_GET['srcposition'] : '';
        $srcauthname = isset($_GET['srcauthname']) ? $_GET['srcauthname'] : '';
        $time = isset($_GET['time']) ? $_GET['time'] : '';
        $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';
        
        if ($newfrmDate !== 'null' && $newtoDate !== 'null' && $newfrmDate !== '' && $newtoDate !== '') {
            $query .= " AND date(t.`date_time`) BETWEEN '$newfrmDate' AND '$newtoDate'";
        } else if ($newfrmDate !== 'null' && $newfrmDate !== '') {
            $query .= " AND t.`date_time` LIKE '%$newfrmDate%'";
        } else if ($newtoDate !== 'null' && $newtoDate !== '') {
            $query .= " AND t.`date_time` LIKE '%$newtoDate%'";
        }
        
        if ($srcname != '') {
            $query .= " AND b.`id`='$srcname'";
        }
        
        if ($srcempid != '') {
            $query .= " AND a.`employee_id`='$srcempid'";
        }
        
        if ($srcdepartment != '') {
            $query .= " AND d.`id`='$srcdepartment'";
        }
        
        if ($srclocation != '') {
            $query .= " AND l.`id`='$srclocation'";
        }
        
        if ($srcposition != '') {
            $query .= " AND a.`position`='$srcposition'";
        }
        
        if ($srcauthname != '') {
            $query .= " AND a.`reporting_person`='$srcauthname'";
        }
        
        if ($time != '') {
            $query .= " AND DATE_FORMAT(t.`date_time`, '%H:%i') = '$time'";
        }
        
        if ($search_input_all != '') {
            $query .= " AND (b.`fullname` LIKE '%" . $search_input_all . "%' 
                OR a.`employee_id` LIKE '%" . $search_input_all . "%' 
                OR d.`dept_name` LIKE '%" . $search_input_all . "%' 
                OR l.`lname` LIKE '%" . $search_input_all . "%' 
                OR a.`position` LIKE '%" . $search_input_all . "%' 
                OR b1.`fullname` LIKE '%" . $search_input_all . "%'
                OR DATE_FORMAT(t.`date_time`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%'
                OR DATE_FORMAT(t.`date_time`, '%H:%i') LIKE '%" . $search_input_all . "%'
                OR t.`ip_addr` LIKE '%" . $search_input_all . "%')";
        }
        
        $sortby = " ORDER BY t.`date_time` DESC";
        $query .= $sortby;
        $result = mysqli_query($con, $query);
    } else {
        $newquery = $query . " ORDER BY t.`date_time` DESC";
        $result = mysqli_query($con, $newquery);
    }
    
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $slno = $i;
        $fullname = $fetch->fullname;
        $employee_id = $fetch->employee_id;
        $dept_name = $fetch->dept_name;
        $location = $fetch->lname;
        $position = $fetch->position;
        $reporting_person = $fetch->reporting_person;
        $ip_addr = $fetch->ip_addr;
        $login_date = date('d-m-Y', strtotime($fetch->date_time));
        $login_time = date('h:ia', strtotime($fetch->date_time));
        
        $lineData = array(
            $slno, 
            $fullname, 
            $employee_id, 
            $dept_name, 
            $location, 
            $position, 
            $reporting_person, 
            $login_date, 
            $login_time, 
            $ip_addr
        );
        
        fputcsv($file, $lineData);
        $i++;
    }

    fclose($file);
    readfile($filename);
    // deleting file
    unlink($filename);
    exit();
?>