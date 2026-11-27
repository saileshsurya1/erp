<?php
    require_once('../../config.php');
    $filename = 'Expense Register List.csv';
    $file = fopen($filename, 'w');

    function getdateformat($con){ // get currency form dynamic table
      $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");
      $getdate = mysqli_fetch_assoc($getdateformatdetails);
      return $getdate['value'];
    }

    $column_headers = array("Sl.No.", "Reference No.","Expense date","Expense For","Expense Head","Sub Category","Project Name","Sub Project Name","Organization Name","Total Amount","Department","Status","Created By","Created on");
    fputcsv($file, $column_headers);

    $query = $_GET['query'];

    $result= mysqli_query($con,$query);

    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) 
    {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)){
        if($fetch->finl_aprvl=='1'){
            $approvalStatus = "Approved";
        }
        
        $column=$fetch->col_nm;
        if($fetch->expense_reasons_subgroup==0){
        $subrsn='NA';
        }else{
        $subqry=mysqli_query($con,"SELECT $column  from $fetch->lnkwith WHERE id='$fetch->expense_reasons_subgroup'");
        $submitdt=mysqli_fetch_object($subqry);
        $subrsn=$submitdt->$column;
        }
        $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->employee_name' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->employee_name')");
        $fetchdept = mysqli_fetch_object($deptquery);
        $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
        $fetchdptnm = mysqli_fetch_object($dptnmquery);
        if ($fetch->subproject=='0') {
            $subprj = "NA";
        }else{
            $subprj = $fetch->spname;
        }
        $datefomat = getdateformat($con); //D-M-Y
        $expdts = date($datefomat, strtotime($fetch->exp_dt));
        $created_on = date($datefomat, strtotime($fetch->created_on));

        $data = array($i, $fetch->ref_no,$expdts,$fetch->fullname,$fetch->subtypenm,$subrsn,$fetch->pname,$subprj,$fetch->orgname, $fetch->amount, $fetchdptnm->dept_name, $approvalStatus, $fetch->fullname, $created_on);
        fputcsv($file, $data);
        $i++;
    }
    fclose($file);

    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");

    readfile($filename);
    unlink($filename);
    exit();
?>
