<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

    $filename = 'manage_bankaccount_with_all_excel.csv';
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "Organisation Name","Bank Name","CIF No.","Alias Name","Branch Name","Account Number","IFSC Code","Location","Created On", "Created By","Status","Approval Status","Remark");
    fputcsv($file, $column_headers);

    $sessionid = $_SESSION['ERP_SESS_ID']; 
    $query = $_POST['query'];
    $bankacc_type = $_POST['bankacc_type'];

    $result= mysqli_query($con,$query);

    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) 
    {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;

    while ($fetch = mysqli_fetch_object($result)){
        $url ="master_fin/managebank_details/mngbankaccount.php";
        $menuid = getMenuById($con, $url);
        $stat = $fetch->status;  
        $stage_no = $fetch->stage_no;
        $projectid= '';
        $subprjectid= '';
        $requestamt = '';
        $dt = $fetch->created_on;
        $datefomat = getdateformat($con); //D-M-Y
        $dts = date($datefomat, strtotime($dt));
        $table = "fin_bank_history_details";
        $fieldname = "parent_id";
        $refid = $fetch->id;
        $refcolmn = "approve_status";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array=[];
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        $approver_array[] = $employeeid;
        if ($stat == 0) {
            $status = 'Request Raised';
            $color = 'color:orange';
        } else {
            $getfield = "remark";
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
            $color = 'color:green';
        }
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            $color1 = 'color:Red';
        } else {
            $data = statuswithother($con, 'fin_bank_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
            $color1 = 'color:Green';
        }

        if($bankacc_type == 'approve'){
            $data = array($i, $fetch->organisation,$fetch->bankname,$fetch->cifno,$fetch->bnkname,$fetch->branch,$fetch->accnum,$fetch->ifsc, $fetch->lname, $fetch->created_on, $fetch->fullname,$status,$data,$fetch->remark,$fetch->remark,$fetch->remark,$fetch->remark,$fetch->remark,$fetch->remark);
            fputcsv($file, $data);
        }else if($bankacc_type == 'reject'){
            $data = array($i, $fetch->organisation,$fetch->bankname,$fetch->cifno,$fetch->bnkname,$fetch->branch,$fetch->accnum,$fetch->ifsc, $fetch->lname, $fetch->created_on, $fetch->fullname,$status,$data,$fetch->remark,$fetch->remark,$fetch->remark,$fetch->remark,$fetch->remark);
            fputcsv($file, $data);
        }else if($bankacc_type == 'recheck'){
            $data = array($i, $fetch->organisation,$fetch->bankname,$fetch->cifno,$fetch->bnkname,$fetch->branch,$fetch->accnum,$fetch->ifsc, $fetch->lname, $fetch->created_on, $fetch->fullname,$status,$data,$fetch->remark,$fetch->remark,$fetch->remark,$fetch->remark);
            fputcsv($file, $data);
        }else if($bankacc_type == 'hold'){
            $data = array($i, $fetch->organisation,$fetch->bankname,$fetch->cifno,$fetch->bnkname,$fetch->branch,$fetch->accnum,$fetch->ifsc, $fetch->lname, $fetch->created_on, $fetch->fullname,$status,$data,$fetch->remark,$fetch->remark,$fetch->remark);
            fputcsv($file, $data);
        }else if(in_array($sessionid, $approver_values)){
            $data = array($i, $fetch->organisation,$fetch->bankname,$fetch->cifno,$fetch->bnkname,$fetch->branch,$fetch->accnum,$fetch->ifsc, $fetch->lname, $fetch->created_on, $fetch->fullname,$status,$data,$fetch->remark,$fetch->remark);
            fputcsv($file, $data);
        }else{
            $data = array($i, $fetch->organisation,$fetch->bankname,$fetch->cifno,$fetch->bnkname,$fetch->branch,$fetch->accnum,$fetch->ifsc, $fetch->lname, $fetch->created_on, $fetch->fullname,$status,$data,$fetch->remark);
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