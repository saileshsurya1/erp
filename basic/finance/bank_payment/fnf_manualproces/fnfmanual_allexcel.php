<?php 
ob_start();
$filename = "fnf_all_Excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../../auth.php');
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php');

//   error_reporting(E_ALL);
//   ini_set('display_errors', 1);

// Check database connection
if (!$con) {
    die("Database connection failed");
}

$output = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';

    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }

    //////////////////////////////////////////////////////
    // BASIC HEADER (ONLY ONCE)
    //////////////////////////////////////////////////////

    if ($pg_type === 'all_pending') {
        $basicHeader = [
            "SL.NO","Organisation Name","Request No","Request By","Request Date","Purpose","Request To",
            "Project","Sub Project","Total Amount","Beneficiary Name","Beneficiary Account",
            "Beneficiary Bank","Bank Branch","IFSC Code",
            "Beneficiary Sub Type","Beneficiary Code","Status","Stage"
        ];
    } else {
        $basicHeader = [
            "SL.NO","Organisation Name","Request No","Request By","Request Date","Purpose","Request To",
            "Project","Sub Project","Total Amount","Beneficiary Name","Beneficiary Account",
            "Beneficiary Bank","Bank Branch","IFSC Code",
            "Beneficiary Sub Type","Beneficiary Code","Status","Stage"
        ];
    }

    fputcsv($output, $basicHeader);

    // SETTLEMENT HEADER (Horizontal)
    //////////////////////////////////////////////////////
    $settlementHeader = [

    // Earnings
    "Finance Earnings Extract","Finance Earnings Allowed","Finance Earnings Amount",
    "Salary Pending Extract","Salary Pending Allowed","Salary Pending Amount",
    "Leave Encashment Extract","Leave Encashment Allowed","Leave Encashment Amount",
    "Notice Earnings Extract","Notice Earnings Allowed","Notice Earnings Amount",
    "Other Earnings Extract","Other Earnings Allowed","Other Earnings Amount",
    "Total Earnings",

    // Deductions
    "Department Deduction Extract","Department Deduction Allowed","Department Deduction Amount",
    "Finance Deduction Extract","Finance Deduction Allowed","Finance Deduction Amount",
    "Management Deduction Extract","Management Deduction Allowed","Management Deduction Amount",
    "HR Deduction Extract","HR Deduction Allowed","HR Deduction Amount",
    "Notice Deduction Extract","Notice Deduction Allowed","Notice Deduction Amount",
    "Other Deduction Extract","Other Deduction Allowed","Other Deduction Amount",
    "Total Deduction",

    // Final
    "Final Amount Be Paid To The Employee"
];

    $i      =  1;
    $url    = "hr/fnf/fnf_manage/all_fnf_list.php?lo_type=approval_pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $dept_name         = $fetch->dept_name ?: 'NA';
        $location          = $fetch->lname ?: 'NA';
        $emp_id            = $fetch->emp_id ?: 'NA';  
        $fullname          = !empty($fetch->emp_id) ? getAllemployeedetails($con, $fetch->emp_id, true) : 'NA';
        $employee_id       = $fetch->employee_id;
        $dsgntn            = $fetch->dsgntn  ?: 'NA';
        $organisation      = $fetch->organisation  ?: 'NA';
        $pname             = $fetch->pname  ?: 'NA';
        $spname            = $fetch->spname  ?: 'NA';
        $fnf_unique_id     = $fetch->fnf_unique_id  ?: 'NA';
        $totalprd          = $fetch->totalprd  ?: 'NA';
        $noticeprd_apc     = $fetch->noticeprd_apc  ?: 'NA';
        $noticeprd         = $fetch->noticeprd  ?: 'NA';
        $notice_deviation  = $fetch->notice_deviation  ?: 'NA';
        $reg_id            = $fetch->reg_id;
        $joindt            = !empty($fetch->joindt) && $fetch->joindt != '0000-00-00' ? date('d-m-Y', strtotime($fetch->joindt)) : 'NA';
        $regndt            = !empty($fetch->regndt) && $fetch->regndt != '0000-00-00' ? date('d-m-Y', strtotime($fetch->regndt)) : 'NA';
        $lastdt            = !empty($fetch->lastdt) && $fetch->lastdt != '0000-00-00' ? date('d-m-Y', strtotime($fetch->lastdt)) : 'NA';
        $final_amount      = $fetch->final_amount  ?: 'NA';
        $dept_review       = $fetch->dept_clearance_status  ?: 'NA';
        $account_review    = $fetch->acc_clearance_status  ?: 'NA';
        $mangment_review   = $fetch->man_clearance_status ?: 'NA';
        $settlement_remark = !empty($fetch->settlement_remark) ? $fetch->settlement_remark : 'NA';
        $settlement_unique_id = $fetch->settlement_unique_id ?: 'NA';


        // Fetch Employee ID from Service Register
        $serviceEmp = mysqli_fetch_assoc(mysqli_query($con, "SELECT x.employee_id
            FROM hr_employee_service_register x
            LEFT JOIN mstr_emp y ON (x.ref_id = 0 AND x.emp_name = y.id)
        OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id) WHERE y.id = '$emp_id' LIMIT 1"));
        $employee_id = !empty($serviceEmp['employee_id']) ? $serviceEmp['employee_id'] : 'NA';

        $empname       = !empty(getAllemployeedetails($con, $fetch->emp_id, true)) ? getAllemployeedetails($con, $fetch->emp_id, true) : "Not Available";
        $createdby_raw  = getAllemployeedetails($con, $fetch->created_by) ?: 'NA';
        $createdby      = strip_tags($createdby_raw);
        $created_on = !empty($fetch->created_on)? date('d-m-Y H:i:s', strtotime($fetch->created_on)): 'NA';
        //=============================================================================
        // BENEFICIARY DETAILS
        $beneficiaryQry = mysqli_query($con, "SELECT bn.beneficiary_nm,bn.account_no,bn.banknm,bn.branchnam,bn.domtic_ifsc,bn.subtype,bn.benecode
            FROM hr_fnf_settlements x LEFT JOIN fin_beneficiary_accuntdtls bn  ON bn.beneficiary_nm = x.emp_id  AND bn.subtype = '78' WHERE x.id = '{$fetch->setid}' LIMIT 1");

        $beneficiaryRow = mysqli_fetch_assoc($beneficiaryQry);
        $ben_fullname   = !empty($beneficiaryRow['beneficiary_nm'])? strip_tags(getAllemployeedetails($con, $beneficiaryRow['beneficiary_nm'], true)): 'NA';
        $beneficiary_account  = $beneficiaryRow['account_no'] ?? 'NA';
        $beneficiary_bank     = $beneficiaryRow['banknm'] ?? 'NA';
        $bank_branch          = $beneficiaryRow['branchnam'] ?? 'NA';
        $ifsc_code            = $beneficiaryRow['domtic_ifsc'] ?? 'NA';
        $beneficiary_subtype  = "EMPLOYEE ADVANCE";
        $beneficiary_code     = $beneficiaryRow['benecode'] ?? 'NA';
                            
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->banking_status;
        $stage_no        = $fetch->bank_stage; 
         //echo"$stage_no";exit;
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
        $request_amount  = $final_amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->organization_id;

        $maintable       = 'hr_fnf_settlements';
        $maintbl_status  = 'banking_status';
        $maintbl_stage   = 'bank_stage';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = '1';
        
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

        
        $st_style    = $colors['style'];
        $stg_cl      = $colors['stage'];

        // BASIC DETAILS ROW
        //////////////////////////////////////////////////////
        if ($pg_type === 'all_pending') {
            $basicRow = [
                $i++,$organisation,$settlement_unique_id,$createdby,$created_on,$settlement_remark,
                $empname,$pname,$spname,$final_amount,$empname,
                $account_no,$beneficiary_bank,$bank_branch,$ifsc_code,
                $beneficiary_subtype,$beneficiary_code,$status,$data
            ];
        } else {
            $basicRow = [
                $i++,$organisation,$settlement_unique_id,$createdby,$created_on,$settlement_remark,
                $empname,$pname,$spname,$final_amount,$empname,
                $account_no,$beneficiary_bank,$bank_branch,$ifsc_code,
                $beneficiary_subtype,$beneficiary_code,$status,$data
            ];
        }
        fputcsv($output, $basicRow);
        fputcsv($output, []);
        //======================================
        // EMPLOYEE DETAILS
        //======================================
        fputcsv($output, ["EMPLOYEE DETAILS"]);
        $employeeHeader = ["Employee Name","Employee ID","Department","Designation","Date Of Joining","Date Of Resignation","Last Working Day","Service Length","Notice Period As Per Company","Worked Notice Days","Notice Deviation","Last Working Location","Organisation","Project","Sub Project","Created By","Created On","Settlement ID","Remark"];

        fputcsv($output, $employeeHeader);
        $employeeRow = [$fullname,$employee_id,$dept_name,$dsgntn,$joindt,$regndt,$lastdt,$totalprd,$noticeprd_apc,$noticeprd,$notice_deviation,$location,$organisation,$pname,$spname,$createdby,$created_on,$settlement_unique_id,$settlement_remark];

        fputcsv($output, $employeeRow);
        fputcsv($output, []);
        // SETTLEMENT DETAILS
        //======================================
        $centerHeading = array_fill(0, count($settlementHeader), "");
        $centerHeading[intval(count($settlementHeader)/2)] = "SETTLEMENT DETAILS";

        fputcsv($output, $centerHeading);
        fputcsv($output, $settlementHeader);
        fputcsv($output, ["SETTLEMENT DETAILS"]);
        //////////////////////////////////////////////////////
        $settlementRow = [
            !empty($fetch->finance_extract_earning) ? $fetch->finance_extract_earning : '0.00',
            !empty($fetch->finance_allowed_earning) ? $fetch->finance_allowed_earning : '0.00',
            !empty($fetch->finance_amount_earning) ? $fetch->finance_amount_earning : '0.00',
            !empty($fetch->salary_pending_extract) ? $fetch->salary_pending_extract : '0.00',
            !empty($fetch->salary_pending_allowed) ? $fetch->salary_pending_allowed : '0.00',
            !empty($fetch->salary_pending_amount) ? $fetch->salary_pending_amount : '0.00',
            !empty($fetch->leave_encashment_extract) ? $fetch->leave_encashment_extract : '0.00',
            !empty($fetch->leave_encashment_allowed) ? $fetch->leave_encashment_allowed : '0.00',
            !empty($fetch->leave_encashment_amount) ? $fetch->leave_encashment_amount : '0.00',
            !empty($fetch->notice_earnings_extract) ? $fetch->notice_earnings_extract : '0.00',
            !empty($fetch->notice_earnings_allowed) ? $fetch->notice_earnings_allowed : '0.00',
            !empty($fetch->notice_period_amount) ? $fetch->notice_period_amount : '0.00',
            !empty($fetch->other_earnings_extract) ? $fetch->other_earnings_extract : '0.00',
            !empty($fetch->other_earnings_allowed) ? $fetch->other_earnings_allowed : '0.00',
            !empty($fetch->other_earnings_amount) ? $fetch->other_earnings_amount : '0.00',
            !empty($fetch->total_earnings) ? $fetch->total_earnings : '0.00',
            !empty($fetch->department_extract) ? $fetch->department_extract : '0.00',
            !empty($fetch->department_allowed) ? $fetch->department_allowed : '0.00',
            !empty($fetch->department_amount) ? $fetch->department_amount : '0.00',
            !empty($fetch->finance_extract) ? $fetch->finance_extract : '0.00',
            !empty($fetch->finance_allowed) ? $fetch->finance_allowed : '0.00',
            !empty($fetch->finance_amount) ? $fetch->finance_amount : '0.00',
            !empty($fetch->management_extract) ? $fetch->management_extract : '0.00',
            !empty($fetch->management_allowed) ? $fetch->management_allowed : '0.00',
            !empty($fetch->management_amount) ? $fetch->management_amount : '0.00',
            !empty($fetch->hr_extract) ? $fetch->hr_extract : '0.00',
            !empty($fetch->hr_allowed) ? $fetch->hr_allowed : '0.00',
            !empty($fetch->hr_amount) ? $fetch->hr_amount : '0.00',
            !empty($fetch->notice_deduction_extract) ? $fetch->notice_deduction_extract : '0.00',
            !empty($fetch->notice_deduction_allowed) ? $fetch->notice_deduction_allowed : '0.00',
            !empty($fetch->notice_deduction_amount) ? $fetch->notice_deduction_amount : '0.00',
            !empty($fetch->other_deduction_extract) ? $fetch->other_deduction_extract : '0.00',
            !empty($fetch->other_deduction_allowed) ? $fetch->other_deduction_allowed : '0.00',
            !empty($fetch->other_deduction_amount) ? $fetch->other_deduction_amount : '0.00',
            !empty($fetch->total_deduction_amount) ? $fetch->total_deduction_amount : '0.00',
            !empty($fetch->final_amount) ? $fetch->final_amount : '0.00'
        ];

        fputcsv($output, $settlementRow);
        fputcsv($output, []);

        //======================================
        fputcsv($output, ["BENEFICIARY DETAILS"]);
        $beneficiaryHeader = ["Beneficiary Name","Beneficiary Account","Beneficiary Bank","Bank Branch","IFSC Code","Beneficiary Sub Type","Beneficiary Code"];
        fputcsv($output, $beneficiaryHeader);
        $beneficiaryRowData = [$ben_fullname,$beneficiary_account,$beneficiary_bank,$bank_branch,$ifsc_code,$beneficiary_subtype,$beneficiary_code];
        fputcsv($output, $beneficiaryRowData);
        fputcsv($output, []);

        fputcsv($output, []);
        fputcsv($output, []);
    }
}

fclose($output);
ob_end_flush();
exit();
?>
