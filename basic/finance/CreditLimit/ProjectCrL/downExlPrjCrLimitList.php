<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
// Start the session
if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];


if (session_id() == "") {
    session_start();
}
$query = $_POST['query'];
$caltype = $_POST['caltype'];
$pageName = $_POST['pageNam'];


header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Project_Credit_Limit_List.csv');
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen('php://output', 'w');

$headers = [
    'Sl. No',
    'Project Name',
    'Project Value',
    'Credit (%)',
    'Credit Amount',
    'Active Date',
    'Expiry Date',
    'Created By',
    'Created On',
    'Status',
    'Status Details'
];
// Santosh new modification
if ($caltype == '99' && $pageName != 'mypen') {
    $maxApprover = getmaxapprover($con, "project_cr_limit_history", "approve_by", "ref_id", "status", "stage");
    $headers     = array_merge($headers, getApprovalCsvHeaders($maxApprover));
}
// end
fputcsv($output, $headers);


$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$url = "finance/CreditLimit/ProjectCrL/projectCrList.php";
$menuid = getMenuById($con, $url);

if ($caltype == '99') {
    if ($pageName == 'mypen') {
        if ($total_data > 0) {
            $i = 1; // Serial number
            while ($fetchp = mysqli_fetch_object($statement)) {
                $id = $fetchp->id;
                $prjid = $fetchp->project_id;
                $credit_amount = $fetchp->credit_amount;
                $status = $fetchp->status;
                $stage_no = $fetchp->stageNo;
                $created_by = $fetchp->created_by;
                $deptid = getdeptid($con, $created_by);
                $approverarray = [];
                $menuid = getMenuById($con, "finance/CreditLimit/ProjectCrL/projectCrList.php");
                $approver = getapprover($con, $menuid, $stage_no, $status, $prjid, $deptid, $credit_amount, $created_by, 'project_cr_limit_history', 'ref_id', $id, 'status', 'stage');

                if (strpos($approver, ',') !== false) {
                    $approverarray = array_map('trim', explode(',', $approver));
                } else {
                    $approverarray = array(trim($approver));
                }

                if (in_array($sessionid, $approverarray)) {
                    $credit_type = $fetchp->credit_type;
                    $req_no = $fetchp->req_no;
                    $Orginal_value = $fetchp->Orginal_value;
                    $credit_prcnt = $fetchp->credit_prcnt;
                    $form_date = date('d-m-Y', strtotime($fetchp->form_date));
                    $exp_date = date('d-m-Y', strtotime($fetchp->exp_date));
                    $created_dt = date('d-m-Y', strtotime($fetchp->created_dt));
                    $fullname = $fetchp->fullname;
                    $pname = $fetchp->pname;

                    $dtlstable = "project_cr_limit_history";
                    $dtlsrefidcol = "ref_id";
                    $dtlsapprovercol = "approve_by";
                    $dtlsstatuscol = "status";
                    $tblid = $id;
                    $refid = 'id';

                    if ($status == 0 || $status == 2) {
                        $data = payliststatuswith($con, $menuid, $stage_no, $status, $prjid, '', $deptid, $credit_amount, $created_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, 'stage');
                    } else {
                        $data = statuswithother($con, 'project_cr_limit_history', 'ref_id', $id, $status, 'approve_by', 'status');
                    }
                    $stname = getstatus($con, 'project_cr_limit_history', 'ref_id', $id, 'remark', 'status');
                    if ($stname == 'Not Available') {
                        $stname = 'Raised';
                    }

                    $row = [$i, $pname, $Orginal_value, $credit_prcnt, $credit_amount, $form_date, $exp_date, $fullname, $created_dt, $stname, $data];

                    fputcsv($output, $row);
                    $i++;
                }
            }
        }
    } else {
        if ($total_data > 0) {
            $i = 1; // Serial number
            // santosh new modification
            $maxStage = getmaxStage($con, "project_cr_limit_history", "stage");
            // end santosh
            while ($fetchp = mysqli_fetch_object($statement)) {
                $id = $fetchp->id;
                $credit_type = $fetchp->credit_type;
                $req_no = $fetchp->req_no;
                $project_id = $fetchp->project_id;
                $Orginal_value = $fetchp->Orginal_value;
                $credit_prcnt = $fetchp->credit_prcnt;
                $credit_amount = $fetchp->credit_amount;
                $form_date = date('d-m-Y', strtotime($fetchp->form_date));
                $exp_date = date('d-m-Y', strtotime($fetchp->exp_date));
                $status = $fetchp->status;
                $stage_no = $fetchp->stageNo;
                $created_by = $fetchp->created_by;
                $created_dt = date('d-m-Y', strtotime($fetchp->created_dt));
                $fullname = $fetchp->fullname;
                $pname = $fetchp->pname;

                $deptid = getdeptid($con, $created_by);
                $dtlstable = "project_cr_limit_history";
                $dtlsrefidcol = "ref_id";
                $dtlsapprovercol = "approve_by";
                $dtlsstatuscol = "status";
                $tblid = $id;
                $refid = 'id';

                if ($status == 0 || $status == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, '', $deptid, $credit_amount, $created_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, 'stage');
                } else {
                    $data = statuswithother($con, 'project_cr_limit_history', 'ref_id', $id, $status, 'approve_by', 'status');
                }
                $stname = getstatus($con, 'project_cr_limit_history', 'ref_id', $id, 'remark', 'status');
                if ($stname == 'Not Available') {
                    $stname = 'Raised';
                }

                // santosh new modification
                    $approver_array = getApprover_delay($con, $dtlstable, $dtlsrefidcol, $dtlsstatuscol, 'stage', $dtlsapprovercol, 'approve_date', $tblid);
                    $approvalData   = getApprovalCsvData($approver_array, $maxApprover);
                // end

                $row = [$i, $pname, $Orginal_value, $credit_prcnt, $credit_amount, $form_date, $exp_date, $fullname, $created_dt, $stname, $data];

                $row = array_merge($row, $approvalData);

                fputcsv($output, $row);
                $i++;
            }
        }
    }
} else if ($caltype == '999') {
    if ($pageName == 'mypen') {
        if ($total_data > 0) {
            $i = 1; // Serial number
            while ($fetchp = mysqli_fetch_object($statement)) {
                $id = $fetchp->id;
                $prjid = $fetchp->project_id;
                $credit_amount = $fetchp->credit_amount;
                $status = $fetchp->status;
                $stage_no = $fetchp->stageNo;
                $created_by = $fetchp->created_by;
                $deptid = getdeptid($con, $created_by);
                $approverarray = [];
                $approver = getapprover($con, $menuid, $stage_no, $status, $prjid, '', $deptid, $credit_amount, $created_by, 'project_cr_limit_history', 'ref_id', $id, 'status', 'stage');


                if (strpos($approver, ',') !== false) {
                    $approverarray = array_map('trim', explode(',', $approver));
                } else {
                    $approverarray = array(trim($approver));
                }

                if (in_array($sessionid, $approverarray)) {
                    $credit_type = $fetchp->credit_type;
                    $req_no = $fetchp->req_no;
                    $Orginal_value = $fetchp->Orginal_value;
                    $credit_prcnt = $fetchp->credit_prcnt;
                    $form_date = date('d-m-Y', strtotime($fetchp->form_date));
                    $exp_date = date('d-m-Y', strtotime($fetchp->exp_date));
                    $created_dt = date('d-m-Y', strtotime($fetchp->created_dt));
                    $fullname = $fetchp->fullname;
                    $pname = $fetchp->pname;
                    $dtlstable = "project_cr_limit_history";
                    $dtlsrefidcol = "ref_id";
                    $dtlsapprovercol = "approve_by";
                    $dtlsstatuscol = "status";
                    $tblid = $id;
                    $refid = 'id';

                    if ($status == 0 || $status == 2) {
                        $data = payliststatuswith($con, $menuid, $stage_no, $status, $prjid, '', $deptid, $credit_amount, $created_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, 'stage');
                    } else {
                        $data = statuswithother($con, 'project_cr_limit_history', 'ref_id', $id, $status, 'approve_by', 'status');
                    }

                    $stname = getstatus($con, 'project_cr_limit_history', 'ref_id', $id, 'remark', 'status');
                    if ($stname == 'Not Available') {
                        $stname = 'Raised';
                    }

                    $row = [$i, $pname, $Orginal_value, ($credit_prcnt . ' %'), $credit_amount, $form_date, $exp_date, $fullname, $created_dt, $stname, $data];

                    fputcsv($output, $row);
                    $i++;
                }
            }
        }
    } else {
        if ($total_data > 0) {
            $i = 1; // Serial number
            while ($fetchp = mysqli_fetch_object($statement)) {
                $id = $fetchp->id;
                $credit_type = $fetchp->credit_type;
                $req_no = $fetchp->req_no;
                $project_id = $fetchp->project_id;
                $Orginal_value = $fetchp->Orginal_value;
                $credit_prcnt = $fetchp->credit_prcnt;
                $credit_amount = $fetchp->credit_amount;
                $form_date = date('d-m-Y', strtotime($fetchp->form_date));
                $exp_date = date('d-m-Y', strtotime($fetchp->exp_date));
                $status = $fetchp->status;
                $stage_no = $fetchp->stageNo;
                $created_by = $fetchp->created_by;
                $created_dt = date('d-m-Y', strtotime($fetchp->created_dt));
                $fullname = $fetchp->fullname;
                $pname = $fetchp->pname;

                $deptid = getdeptid($con, $created_by);
                $dtlstable = "project_cr_limit_history";
                $dtlsrefidcol = "ref_id";
                $dtlsapprovercol = "approve_by";
                $dtlsstatuscol = "status";
                $tblid = $id;
                $refid = 'id';

                if ($status == 0 || $status == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, '', $deptid, $credit_amount, $created_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, 'stage');
                } else {
                    $data = statuswithother($con, 'project_cr_limit_history', 'ref_id', $id, $status, 'approve_by', 'status');
                }
                $stname = getstatus($con, 'project_cr_limit_history', 'ref_id', $id, 'remark', 'status');
                if ($stname == 'Not Available') {
                    $stname = 'Raised';
                }

                $row = [$i, $pname, $Orginal_value, ($credit_prcnt . ' %'), $credit_amount, $form_date, $exp_date, $fullname, $created_dt, $stname, $data];

                fputcsv($output, $row);
                $i++;
            }
        }
    }
}


fclose($output);
exit;
