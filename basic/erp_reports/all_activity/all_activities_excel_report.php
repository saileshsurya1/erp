<?php
    $filename = "all_activities_report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('function.php');
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    // Get query parameters if they exist
    if(isset($_POST['query'])){
        $query = $_POST['query'];
    } else {
        // Default query if none provided
        $query = "SELECT t.*, b.fullname, a.employee_id, a.position, l.lname, d.dept_name 
                 FROM tbl_all_activity t 
                 JOIN mstr_emp b ON t.emp_id = b.id 
                 LEFT JOIN hr_employee_service_register a ON ((a.ref_id = 0 AND a.emp_name = b.id) OR (a.ref_id != 0 AND b.mstr_ref_id = a.ref_id)) 
                 LEFT JOIN hr_department d ON a.department_id = d.id 
                 LEFT JOIN hr_location l ON a.location_id = l.id 
                 WHERE t.status = '1'";
    }
    
    // Check if specific tab is requested
    if(isset($_POST['tab'])){
        $tab = $_POST['tab'];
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
        "Module", 
        "Sub Module",
        "Sub Sub Module",
        "Sub Sub Module 2",
        "Status", 
        "IP Address", 
        "Created On"
    );
    
    fputcsv($file, $lineData);
    
    // Apply filters if they exist
    if(isset($_POST['action'])){
        $newfrmDate = isset($_POST['fromDate']) ? $_POST['fromDate'] : '';
        $newtoDate = isset($_POST['toDate']) ? $_POST['toDate'] : '';
        $srcname = isset($_POST['srcname']) ? $_POST['srcname'] : '';
        $srcempid = isset($_POST['srcempid']) ? $_POST['srcempid'] : '';
        $srcdepartment = isset($_POST['srcdepartment']) ? $_POST['srcdepartment'] : '';
        $srclocation = isset($_POST['srclocation']) ? $_POST['srclocation'] : '';
        $srcposition = isset($_POST['srcposition']) ? $_POST['srcposition'] : '';
        $srcmodule = isset($_POST['srcmodule']) ? $_POST['srcmodule'] : '';
        $srcsubmodule = isset($_POST['srcsubmodule']) ? $_POST['srcsubmodule'] : '';
        $search_input_all = isset($_POST['search_input_all']) ? $_POST['search_input_all'] : '';
        
        if ($newfrmDate !== 'null' && $newtoDate !== 'null' && $newfrmDate !== '' && $newtoDate !== '') {
            $query .= " AND date(t.`created_on`) BETWEEN '$newfrmDate' AND '$newtoDate'";
        } else if ($newfrmDate !== 'null' && $newfrmDate !== '') {
            $query .= " AND t.`created_on` LIKE '%$newfrmDate%'";
        } else if ($newtoDate !== 'null' && $newtoDate !== '') {
            $query .= " AND t.`created_on` LIKE '%$newtoDate%'";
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
        
        if ($srcmodule != '') {
            $query .= " AND t.`module`='$srcmodule'";
        }
        
        if ($srcsubmodule != '') {
            $query .= " AND t.`sub_module`='$srcsubmodule'";
        }
        
        if ($search_input_all != '') {
            $query .= " AND (b.`fullname` LIKE '%" . $search_input_all . "%' 
                OR a.`employee_id` LIKE '%" . $search_input_all . "%' 
                OR d.`dept_name` LIKE '%" . $search_input_all . "%' 
                OR l.`lname` LIKE '%" . $search_input_all . "%' 
                OR a.`position` LIKE '%" . $search_input_all . "%' 
                OR t.`module` LIKE '%" . $search_input_all . "%' 
                OR t.`sub_module` LIKE '%" . $search_input_all . "%' 
                OR t.`sub_sub_module` LIKE '%" . $search_input_all . "%' 
                OR t.`sub_sub_module2` LIKE '%" . $search_input_all . "%' 
                OR t.`status_details` LIKE '%" . $search_input_all . "%' 
                OR t.`ip_address` LIKE '%" . $search_input_all . "%' 
                OR DATE_FORMAT(t.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%')";
        }
        
        $sortby = " ORDER BY t.`created_on` DESC";
        $query .= $sortby;
        $result = mysqli_query($con, $query);
    } else {
        $newquery = $query . " ORDER BY t.`created_on` DESC";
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
        $module = $fetch->module;
        $sub_module = $fetch->sub_module;
        $sub_sub_module = $fetch->sub_sub_module ? $fetch->sub_sub_module : 'N/A';
        $sub_sub_module2 = $fetch->sub_sub_module2 ? $fetch->sub_sub_module2 : 'N/A';
        $status_details = $fetch->status_details;
        $ip_address = $fetch->ip_address;
        $created_on = date('d-m-Y h:ia', strtotime($fetch->created_on));
        $module_details = $fetch->module_details;
        // $operation = SITE_URL . '/basic/' . $module_details;
        
        $lineData = array(
            $slno, 
            $fullname, 
            $employee_id, 
            $dept_name, 
            $location, 
            $position, 
            $module, 
            $sub_module, 
            $sub_sub_module,
            $sub_sub_module2,
            $status_details, 
            $ip_address, 
            $created_on
            // $operation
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