<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

    $filename = 'All_Payment_Request.csv';
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "Request By.", "Request No", "Request for.","Debit Credit Balance","Bill Milestone", "Total amount", "Request by Employee code", "Request For Employee Code", "Credit Limit", "Project Name","Sub Project Name","Department Name", "Purpose", "Request Date","Organisation Name" , "Approval Status","Approval Status Details","Payemnt Mode");
    fputcsv($file, $column_headers);
    //$sessionid = $_GET['empid'];
    $query = $_POST['query'];
    $result= mysqli_query($con,$query);

    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) 
    {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)){
        $req_by = $fetch->req_by;
        $req_for = $fetch->req_for;
        $requesterFullname = getAllemployeedetails($con, $req_by, true);
        $requesterforFullname = getAllemployeedetails($con, $req_for, true);

        $billmilestoneid=$fetch->bill_milestone;
        if($billmilestoneid==0)
        { 
            $billmilestone = '0'; 
        }else{  
            $sqlbill=mysqli_query($con,"SELECT sub_bms from prj_sub_bms WHERE id=$billmilestoneid");
            $fetchbillmilestone=mysqli_fetch_object($sqlbill); 
            $billmilestone =  $fetchbillmilestone->sub_bms; 
        }
        
        if ($fetch->pay_type == 'Infra') {
			$url = "expense/panel/payment_reqst_by_me/infrapayreqbyme.php";	
		} else {
			$url = "expense/panel/payment_reqst_by_me/payreqbyme.php";	
		}
        $menuid = getMenuById($con, $url);
        $stat = $fetch->is_approve_show;  
        $stage_no = $fetch->stg_count_progrs; 
        $projectid= $fetch->project_id;
        $subprjectid= $fetch->sub_project_id;
        $requestamt = $fetch->total_amount;
        $payment_mode_status = $fetch->payment_status;
        $bankstats = $fetch->bank_payment_sts;
        $table = "exp_pyrq_aprvl_rcrd ";
        $fieldname = "exp_pyrq_id";
        $refcolmn = "approve_status";
        $empid = $fetch->created_by;
        $refid = $fetch->id;
        $deptid = getdeptid($con, $empid);
        $approver_array=[];
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        $approver_array[] = $employeeid;
        //$payid =  $fetch->id ;
        // echo "SELECT id  FROM exp_pyrq_aprvl_rcrd WHERE exp_pyrq_id = '$payid' AND aprvr_id = '$sessionid' AND approve_status IN ('99','1','2') ";
        // print_r($refid);
        // echo "<br>";exit;
        if ($stat == '0' && $bankstats == '0') {
            $status = 'Request Raised';
        } elseif ($stat != '1' && $bankstats == '0') {
            $getfield = "action";
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        } elseif ($stat == '1' && $bankstats == '0') {
            $getfield = "action";
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            $status .= "\nFirst Stage Banking Approval Pending";
        } elseif ($stat != '0' && $bankstats != '0') {
            if ($bankstats == '2') {
                $status = 'Second Stage Banking Approval Pending';
            } elseif ($bankstats == '3') {
                $status = 'Third Stage Banking Approval Pending';
            } elseif ($bankstats == '1') {
                $status = 'Banking Approval Approved';
            } elseif ($stat == '6' && $bankstats == '4') {
                $status = 'Rejected by First Stage Banking Approver';
            } elseif ($bankstats == '5') {
                $status = 'Rejected by Second Stage Banking Approver';
            } elseif ($bankstats == '6') {
                $status = 'Rejected by Third Stage Banking Approver';
            }
        }
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        } else {
            $message = ''; 
            $bankdatat = ''; 

            if ($bankstats == '0' && $stat == '1') {
                $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $refid, $stat, 'aprvr_id');
                $bankdatat = 'Banking Approval Pending by Rohit Mallik, Vishwajeet Kumar, Umesh Chandra Rout, Rahul Sharma';
            } elseif ($bankstats == '2') {
                $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $refid, $stat, 'aprvr_id');
                $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
            } elseif ($bankstats == '3') {
                $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $refid, $stat, 'aprvr_id');
                $bankdatat = 'Banking Approval Pending by Babita Singh';
            } elseif ($bankstats == '1') {
                $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $refid, $stat, 'aprvr_id');
                $bankdatat = 'Banking Approval Approved';
            } elseif ($stat == '6' && $bankstats == '4') {
                $message = '';
                $bankdatat = 'Reject By First Stage Banking Approver';
            } elseif ($stat == '6' && $bankstats == '0') {
                $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $refid, $stat, 'aprvr_id');
                $bankdatat = '';
            } elseif ($bankstats == '5') {
                $message = '';
                $bankdatat = 'Reject By Samarendra Sangram Singh';
            } elseif ($bankstats == '6') {
                $message = '';
                $bankdatat = 'Reject By Babita Singh';
            }

            $data1 = $message . "\n\n" . strtoupper($bankdatat);
        }
         $payments_mode_status = '';

        if ($payment_mode_status != 0 && $bankstats == 0 && $fetch->is_approve_show == 1) {
            $msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'");
            $getbank = mysqli_fetch_object($msgqr1);
            $totalCount = $getbank->total;
        
            if ($totalCount > 0) {
                 $status = ($getbank->pay_approval_stat == '2') ? 'payment completed (Assigned)' : (($getbank->pay_approval_stat == '3') ? 'payment in process rejected' : 'payment in process');
                $payments_mode_status = 'Online - ' . $status;
            } else {
                $payments_mode_status = 'Online - Not Yet Started';
            }
        } elseif ($payment_mode_status == 0 && $bankstats != 0 && $fetch->is_approve_show == 1) {
            $msgqr2 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'");
            $getbank2 = mysqli_fetch_object($msgqr2);
            $totalCount2 = $getbank2->total;
        
            if ($totalCount2 > 0) {
                $status = ($getbank2->pay_approval_stat == '2') ? 'payment completed (Assigned)' : (($getbank2->pay_approval_stat == '3') ? 'payment in process rejected' : 'payment in process');
                $payments_mode_status = 'Offline - ' . $status;
            } else {
                $payments_mode_status = 'Offline - Not Yet Started';
            }
        } else {
            $payments_mode_status = 'Not Yet Started';
        }
        $data = array($i,$requesterFullname, $fetch->req_no, $requesterforFullname,$fetch->dr_cr_balnc,$billmilestone,$fetch->total_amount,$fetch->req_by_emp_code,$fetch->req_for_emp_code, $fetch->credit_limit, $fetch->pname, $fetch->spname,$fetch->dept_name,$fetch->purpose,$fetch->created_on,$fetch->organisation,$status,$data1,$payments_mode_status);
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