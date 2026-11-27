<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

$filename = 'allcpbg_excel.csv';
$file = fopen($filename, 'w');

//rani start 24-09-2026 delay function 
$histrytable            = "fin_cpbg_enquiry_msgs";
$history_action_by      = "created_by";
$history_refclmn_name   = "cpbg_id";
$history_stage          = "stage_no";
$history_approve_status = "check_status";
//rani end  24-09-2026 end


$column_headers = array("Sl.No.", "CPBG Id", "Organisation", "Prepared By", "Prepared Date", "Return Date", "Amount", "Department", "State", "Tender", "Status", "Status Details");

// rani 24-09-2026 start
$maxApprover = getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage);
$approvalHeading=getApprovalCsvHeaders($maxApprover);
$column_headers = array_merge($column_headers,$approvalHeading);
// rani 24-09-2026 end

fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "mngcpbg") {
    $url = "finance/security/cpbg_processing/allcpbg.php";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = 1;
        
        $tender = '';
        $status = '';

        while ($fetch = mysqli_fetch_object($statement)) {

            $stat = $fetch->status;
			$stage_no = $fetch->stage_no;
			$dt1 = $fetch->cpbgpreprd_dt;
			$datefomat = getdateformat($con); //D-M-Y
			$dts = date($datefomat, strtotime($dt1));
			$dt2 = $fetch->return_dt;
			$datefomat = getdateformat($con); //D-M-Y
			$dtr = date($datefomat, strtotime($dt2));
			$table = "fin_cpbg_enquiry_msgs";
			$fieldname = "cpbg_id";
			$refid = $fetch->id;
			$refcolmn = "check_status";
			$empid = $fetch->created_by;
			$deptid = getdeptid($con, $empid);
			$project_id = '';
			$subproj_id = '';
			$request_amount = '';
			$approver_array = [];
			$employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
			$approver_array[] = $employeeid;

			// rani 24-09-2026
			$stageColumnHistory = 'stage_no';
			$dtlsapprovercol = "created_by"; // rani 24-09-2026

			if ($stat == 0) {
				$status = 'Request Raised';
				$color = 'color:orange';
			} else {
				$getfield = "remarks";
				$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
				$color = 'color:green';
			}
			if ($stat == 0 || $stat == 2) {
				$data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
				$color1 = 'color:Red';
			} else {
				$data = statuswithother($con, 'fin_cpbg_enquiry_msgs', 'cpbg_id', $fetch->id, $stat, 'created_by');
				$color1 = 'color:Green';
			}

            $data = array($i, "CPBG" . $fetch->id, $fetch->orgn, $fetch->raiser, $dts, $dtr, $fetch->cpbg_amnt, $fetch->dptmnt, $fetch->stte, $fetch->tndrnm, $status, $data);
            
			// rani 24-09-2026
			$approver_array = getApprover_delay($con, $table, $fieldname, $refcolmn, $stageColumnHistory, $dtlsapprovercol, 'created_on', $refid);
			$approvalData   = getApprovalCsvData($approver_array, $maxApprover);
			$data           = array_merge($data, $approvalData);
			// rani 24-09-2026 end
			
			fputcsv($file, $data);
            $i++;
        }
    }
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
