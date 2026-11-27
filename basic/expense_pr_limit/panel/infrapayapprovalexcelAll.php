<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

    $filename = 'infrapayapprovalexcelAll.csv';
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "Request By.", "Request No", "Request for.","Debit Credit Balance","Bill Milestone", "Total amount", "Request by Employee code", "Request For Employee Code", "Credit Limit", "Project Name","Sub Project Name","Department Name", "Purpose", "Request Date","Organisation Name" , "Status", "Status Details");
    fputcsv($file, $column_headers);

    $sessionid = $_SESSION['ERP_SESS_ID']; 
    $query = $_POST['query'];
    $paymentaprl_type = $_POST['paymentaprl_type'];

    $result= mysqli_query($con,$query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) 
    {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;

    while ($fetch = mysqli_fetch_object($result)){
        $url = "expense/panel/payment_reqst_by_me/infrapayreqbyme.php";
        $menuid = getMenuById($con, $url);

        $req_by = $fetch->req_by;
        $status = isset($statusMapping[$fetch->is_approve_show]) ? $statusMapping[$fetch->is_approve_show] : 'Unknown';
        $sqlqwerty = mysqli_query($con, "SELECT x.`req_by`, a.`fullname` FROM `exp_payment_request` x, `mstr_emp` a WHERE x.req_by = a.id AND x.req_by ='$req_by'");
        $fetchqwerty = mysqli_fetch_object($sqlqwerty); 
    
        if ($fetchqwerty) {
            $requesterFullname = $fetchqwerty->fullname;
        } 
        $billmilestoneid=$fetch->bill_milestone;
        if($billmilestoneid==0)
        { 
            $billmilestone = '0'; 
        }else{  
            $sqlbill=mysqli_query($con,"SELECT sub_bms from prj_sub_bms WHERE id=$billmilestoneid");
            $fetchbillmilestone=mysqli_fetch_object($sqlbill); 
            $billmilestone =  $fetchbillmilestone->sub_bms; 
        }

        $stat = $fetch->is_approve_show;  
        $stage_no = $fetch->stg_count_progrs; 
        $projectid= $fetch->project_id;
        $subprjectid= $fetch->sub_project_id;
        $requestamt = $fetch->total_amount;
        $table = "exp_pyrq_aprvl_rcrd ";
        $fieldname = "exp_pyrq_id";
        $refcolmn = "approve_status";
        $empid = $fetch->created_by;
        $refid = $fetch->id;
        $deptid = getdeptid($con, $empid);
        $approver_array=[];
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        $approver_array[] = $employeeid;

        if ($stat == 0) {
            $status = 'Request Raised';
            $color = 'color:orange';
        } else {
            $getfield = "action";
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            $color = 'color:green';
        }
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
            $color1 = 'color:Red';
        } else {
            $data = statuswithother($con, 'exp_pyrq_aprvl_rcrd ', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
            $color1 = 'color:Green';
        }
        
        $approver_values = explode(',', $employeeid);

        if($paymentaprl_type == 'hold'){
            $data = array($i,$requesterFullname, $fetch->req_no, $fetch->fullname,$fetch->dr_cr_balnc,$billmilestone,$fetch->total_amount,$fetch->req_by_emp_code,$fetch->req_for_emp_code, $fetch->credit_limit, $fetch->pname, $fetch->spname,$fetch->dept_name,$fetch->purpose,$fetch->created_on,$fetch->organisation,$status,$data);
            fputcsv($file, $data);
        }else if(in_array($sessionid, $approver_values)){
            $data = array($i,$requesterFullname, $fetch->req_no, $fetch->fullname,$fetch->dr_cr_balnc,$billmilestone,$fetch->total_amount,$fetch->req_by_emp_code,$fetch->req_for_emp_code, $fetch->credit_limit, $fetch->pname, $fetch->spname,$fetch->dept_name,$fetch->purpose,$fetch->created_on,$fetch->organisation,$status,$data);
            fputcsv($file, $data);
        }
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