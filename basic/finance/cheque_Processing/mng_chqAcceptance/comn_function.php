<?php 
    require_once('../../../config.php');
    
    
    //--Receive by Id whith department and position----
    function getEmployeeselectOption_All_Details($con, $selectedID = 0) {
        $sql = mysqli_query($con, "
            SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name 
            FROM hr_employee_service_register x 
            JOIN mstr_emp y ON x.emp_name = y.id 
            JOIN hr_department d ON x.department_id = d.id 
            WHERE x.ref_id = 0 AND y.status = '1' 
    
            UNION  
    
            SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name 
            FROM hr_employee_service_register x 
            JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
            JOIN hr_department d ON x.department_id = d.id 
            WHERE x.ref_id <> 0 AND y.status = '1'  
    
            ORDER BY id ASC
        ");
    
        $options = '<option value="">---- Select Employee ----</option>';
        
        while ($data = mysqli_fetch_object($sql)) {
            $optionName = ($data->id == '0') ? "Other" : $data->name . " (" . $data->dept_name . ", " . $data->position . ", " . $data->employee_id . ")";
            $selected = ($selectedID != 0 && $selectedID == $data->id) ? 'selected' : '';
            $options .= "<option value='{$data->id}' $selected>$optionName</option>";
        }
    
        return $options;
    }
?>