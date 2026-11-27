<?php 
ob_start();

$filename = "Fnfmanual_Excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../../auth.php');
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php');

// Check database connection
if (!$con) {
    die("Database connection failed");
}
ob_clean();

$output = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';

    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
    
    $lineData = ["SL.NO","Organisation Name","Request No","Request By","Request Date","Purpose","Request To","Project","Sub Project","Total Amount","Beneficiary Name","Beneficiary Account","Beneficiary Bank","Bank Branch","IFSC Code","Beneficiary Sub Type","Beneficiary Code","Status","stage"];
    fputcsv($output, $lineData);
    ////////////////////////////

    $i = 1;
    $url = 'finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending';
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $settlement_unique_id = $fetch->settlement_unique_id ?: 'NA';
        $organisation         = $fetch->organisation ?: 'NA';
        $pname                = $fetch->pname ?: 'NA';
        $spname               = $fetch->spname ?: 'NA';
        $final_amount         = $fetch->final_amount ?: 'NA';
        $settlement_remark    = $fetch->settlement_remark ?: 'NA';
        $account_no           = $fetch->account_no ?: 'NA';
        $banknm               = $fetch->banknm ?: 'NA';
        $domtic_ifsc          = $fetch->domtic_ifsc ?: 'NA';
        $branchnam            = $fetch->branchnam ?: 'NA';
        $benecode             = $fetch->benecode ?: 'NA';
        $sub_type             = 'EMPLOYEE ADVANCE';
  
        $empname       = !empty(getAllemployeedetails($con, $fetch->emp_id, true)) ? getAllemployeedetails($con, $fetch->emp_id, true) : "Not Available";
        $createdby     = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
        $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';

    ////////////////////////////////////////////////////////////////
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->banking_status;
        $stage_no        = $fetch->bank_stage;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_manualpro_fnf_approvalhis";
        $fieldname       = "manualfnf_id";
        $refid           = $fetch->id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->emp_id;
        $deptid          = $fetch->department_id;
        $approver_array  = array();
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = $fetch->final_amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->organization_id;
        $maintable       = 'hr_fnf_settlements';
        $maintbl_status  = 'banking_status';
        $maintbl_stage   = 'bank_stage';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
        $approver_array[] = $employeeid;
        
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
        if ($status == "Histrory Remark Not Available" || empty($status)) {
            if ($fetch->banking_status == 0) {
                $status = "Raised";
            }
        }
        
        // For stage...       
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->bank_approveby'"));
            $data = "Approved By $upfetch->fullname";
        } else {
            $data = ($stat == 0 || $stat == 2)
            
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_manualpro_fnf_approvalhis', 'manualfnf_id', $fetch->id, $stat, 'act_prsn','appr_status');
        }

        // Status and Stage color 
        $ColorOptions = [
            '0' => [
            'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
            'stage' => 'color:#cf8e09'
            ],
            '6' => [
            'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
            'stage' => 'color:#ed063ed6'
            ],            
            '3' => [
            'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
            'stage' => 'color:#a74402'
            ],
            '1' => [
            'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
            'stage' => 'color:#419f0f'
            ]
        ];

        // Default values
        $default = [
            'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
            'stage' => 'color:#696cff'
        ];

        $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;

        $st_style = $colors['style'];
        $stg_cl = $colors['stage'];

        /////////////////////////////////////////////////////////////////////              
        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno, $organisation, $settlement_unique_id, $createdby, $created_on, $settlement_remark, $empname, $pname, $spname, $final_amount, $empname, $account_no, $banknm, $branchnam, $domtic_ifsc, $sub_type, $benecode, $status, $data]; 
                fputcsv($output, $lineData);
            }
        } else {
            $slno = $i++;
            $lineData = [$slno, $organisation, $settlement_unique_id, $createdby, $created_on, $settlement_remark, $empname, $pname, $spname, $final_amount, $empname, $account_no, $banknm, $branchnam, $domtic_ifsc, $sub_type, $benecode, $status, $data]; 
            fputcsv($output, $lineData);
        }
            
    }

    if (mysqli_num_rows($result) == 0) {
        error_log("No rows returned by query");
    }
}

fclose($output);
ob_end_flush();
exit();
?>