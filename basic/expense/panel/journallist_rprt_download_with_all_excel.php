<?php
require_once('../../config.php');

$filename = 'All Journal Expense List.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Reference No.", "Expense date", "Expense Sheet Number", "Expense For", "Total Amount", "Project Name", "Sub Project Name", "Organization Name", "Created By", "Created on", "Approval Status Details");
fputcsv($file, $column_headers);

$query = $_GET['query'];

$result = mysqli_query($con, $query);

$total_results = mysqli_num_rows($result);
if ($total_results == 0) {
    $Error_message = "NO RECORDS FOUND.";
}
$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $req_for = $fetch->employee_name;
    $sqlqwerty1 = mysqli_query($con, "SELECT x.ref_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, p.employee_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_journal_entry p ON p.employee_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name ='$req_for' UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, p.employee_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_journal_entry p ON p.employee_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id ='$req_for'");
    $fetchqwerty1 = mysqli_fetch_object($sqlqwerty1);
    if ($fetchqwerty1) {
        if ($req_for == '0') {
            $requesterforFullname = 'Other';
        } else {
            $requesterforFullname = $fetchqwerty1->name . ' (' . $fetchqwerty1->position . ', ' . $fetchqwerty1->dept_name . ')';
        }
    }
    $empname = mysqli_query($con, "SELECT fullname from `mstr_emp` where id = '$fetch->entered_by'");
    $fetchempname = mysqli_fetch_object($empname);

    $qry = mysqli_query($con, "SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
    $res = mysqli_fetch_object($qry);
    if (mysqli_num_rows($qry) > 0) {
        $prj_co = $res->fullname;
    } else {
        $qry = mysqli_query($con, "SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
        $res = mysqli_fetch_object($qry);
        $prj_co = $res->emp_name;
    }
    $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
    $mstrdata = mysqli_fetch_object($expfordetail);
    $emp_type = $mstrdata->emp_type;
    $prj_co = $mstrdata->prj_co;
    $dept_head = $mstrdata->dept_head;
    $organisationdtls = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE id='" . $fetch->organisation . "'");
    $organisationdetails = mysqli_fetch_object($organisationdtls);
    $organizationname = $organisationdetails->organisation;
    $approvalStatus = '';
    if ($fetch->is_new == '1') {
        $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$fetch->id' ORDER BY `id` DESC");
        $fetchqapprv = mysqli_fetch_object($sql);
        if ($emp_type == "0") {
            $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
            $fetchqwerty = mysqli_fetch_object($sqlqwerty);
            $frstapprvrid = $fetchqwerty->id;
            $frstapprvr = $fetchqwerty->fullname;
            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
            $sectapprvrid = $secfetchqwerty->id;
            $sectapprvr = $secfetchqwerty->fullname;
        } else {
            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
            $sectapprvrid = $secfetchqwerty->id;
            $sectapprvr = $secfetchqwerty->fullname;
        }
        if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $fetch->finl_aprvl == '0') {
            $approvalStatus = 'Pending with ' . $frstapprvr . '';
        }
        if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $fetch->finl_aprvl == '0') {
            $approvalStatus = 'Pending with ' . $sectapprvr . '';
        }
        if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
            $approvalStatus = 'Pending with ' . $sectapprvr . '';
        }
        if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
            $approvalStatus = 'Pending with ' . $sectapprvr . '';
        }

        // if ($fetchqapprv->aprvl_stg=="2" && $fetch->finl_aprvl=='0') {   # this old condition code is wrong as there is no filter for organisaiton #sree
        //     $approvalStatus = 'Pending with Sasmita Pradhan';
        // }
        if ($fetch->organisation != "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
            $approvalStatus .= 'Pending with Sasmita Pradhan';
        }
        if ($fetch->organisation == "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
            $approvalStatus .= 'Pending with Rahul Sharma';
        }
        //   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
        if ($fetchqapprv->aprvl_stg == "9" && $fetch->finl_aprvl == '9') {
            $approvalStatus .= '<span style="color:red">Pending with Kamlesh K Singh </span>';
        }

        if ($fetch->finl_aprvl == '1') {
            $approvalStatus = "Approved";
        } else if ($fetch->finl_aprvl == '2') {
            $approvalStatus = "Cancelled";
        } else if ($fetch->finl_aprvl == '3') {
            $approvalStatus = "Rechecked";
        }
    } else {
        $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id'");
        $fetchqapprv = mysqli_fetch_object($sql);
        if ($emp_type == "0") {
            $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
            $fetchqwerty = mysqli_fetch_object($sqlqwerty);
            $frstapprvrid = $fetchqwerty->id;
            $frstapprvr = $fetchqwerty->fullname;
            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
            $sectapprvrid = $secfetchqwerty->id;
            $sectapprvr = $secfetchqwerty->fullname;
        } else {
            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
            $sectapprvrid = $secfetchqwerty->id;
            $sectapprvr = $secfetchqwerty->fullname;
        }
        if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetch->finl_aprvl == '0') {
            $approvalStatus = 'Pending with ' . $frstapprvr . '';
        }
        if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
            $approvalStatus = 'Pending with ' . $sectapprvr . '';
        }
        if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
            $approvalStatus = 'Pending with ' . $sectapprvr . '';
        }

        // if($fetchqapprv->depthd_status=="1" && $fetchqapprv->comm_emp_status=="0" && $fetch->finl_aprvl=='0'){
        //     $approvalStatus = 'Pending with Sasmita Pradhan'; 
        // }
        if ($fetch->organisation != "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
            $approvalStatus = '<span style="color:red">Pending with Sasmita Pradhan</span>';
        }
        if ($fetch->organisation == "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
            $approvalStatus = '<span style="color:red">Pending with Rahul Sharma</span>';
        }
        //#sree   // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024
        if ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "1" && $fetch->finl_aprvl == '9') {
            $approvalStatus .= '<span style="color:red">Pending with Kamlesh K Singh </span>';
        }

        if ($fetch->finl_aprvl == '1') {
            $approvalStatus = "Approved";
        } else if ($fetch->finl_aprvl == '2') {
            $approvalStatus = "Cancelled";
        } else if ($fetch->finl_aprvl == '3') {
            $approvalStatus = "Rechecked";
        }
    }
    $data = array($i, $fetch->ref_no, $fetch->dt, $fetch->shtno, $requesterforFullname, $fetch->total_amount, $fetch->pname, $fetch->spname, $organizationname, $fetchempname->fullname, date("Y-m-d", strtotime($fetch->created_on)), $approvalStatus);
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
