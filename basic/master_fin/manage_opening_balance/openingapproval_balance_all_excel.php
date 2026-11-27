<?php
// Santosh 12/07/2025
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'openingapproval_balance_all_excel.csv';

$file = fopen($filename, 'w');
$column_headers = ["Sl.No.", "Oraganisation", "Project", "Sub Project", "Type / Head", "Head Name", "Amount Type", "Opening Balance Amount", "Balance As On Date", "Created By", "Created On", "Status", "Status Details", "Stage Remark", "Req_no"];
fputcsv($file, $column_headers);

$query = $_POST['query'];
$tab   = $_POST['tab'];

$url = "master_fin/manage_opening_balance/mngopenbal.php";
$menuid = getMenuById($con, $url);

$result = mysqli_query($con, $query);
$total_data = mysqli_num_rows($result);

if ($tab == "pending" || $tab == '') {
    if ($total_data > 0) {
        $i = 1; // Assuming no pagination
        while ($fetch = mysqli_fetch_object($result)) {
            $row_data = array();
            $id = $fetch->id;
            $org = $fetch->organisation;
            $prj = $fetch->pname;
            $sub_prj = $fetch->sprj_name;
            $type_head = $fetch->subtypenm;
            // Head Name Santosh 23/07/2025
            if ($fetch->seltypname == -1) {
                $head_name = "N/A";
            } else if ($fetch->supplier_name != '') { //Supplier
                $head_name = $fetch->supplier_name;
            } else if ($fetch->vendor_name != '') { //Vendor
                $head_name = $fetch->vendor_name;
            } else if ($fetch->transport_name != '') { //Transporter
                $head_name = $fetch->transport_name;
            } else if ($fetch->fullname != '') { //Employee
                $head_name = $fetch->fullname;
            } else if ($fetch->companynm != '') { //Manufacture Debtors
                $head_name = $fetch->companynm;
            } else if ($fetch->gstslab != '') { //GST
                $head_name = $fetch->gstslab . " ($fetch->iotyp)";
            }
            // Amount Type Santosh 23/07/2025
            if ($fetch->amt_type == "Debit") {
                $amt_type = $fetch->amt_type;
            } else {
                $amt_type = $fetch->amt_type;
            }
            // Santosh 23/07/2025
            $stage_no = $fetch->stage_no;
            $status = $fetch->apv_status;
            $project_id = $fetch->prj_name;
            $subproj_id = $fetch->sprj_name;
            $empid = $fetch->created_by;
            $request_amount = $fetch->opnbalamt;
            $deptid = getdeptid($con, $empid);
            $approverarray = [];
            $approver = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            if (strpos($approver, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $approver));
            } else {
                $approverarray = array(trim($approver));
            }
            if (in_array($sessionid, $approverarray)) {
                if ($status == 0 || $status == 2) {
                    $menuid               = $menuid;
                    $stage_no             = $stage_no;
                    $status               = $status;
                    $project_id           = $project_id;
                    $subproj_id           = $subproj_id;
                    $dept_id              = $deptid;
                    $request_amount       = $request_amount;
                    $creat_by             = $empid;
                    $dtlstable            = 'fin_opening_balance_history';
                    $dtlsrefidcol         = 'parent_id';
                    $dtlsapprovercol      = 'approved_by';
                    $dtlsstatuscol        = 'status';
                    $tblid                = 'id';
                    $refid                =  $id;
                    $stageColumnHistory   = 'stage_no';

                    $stsdetails = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                } else {
                    $table               = 'fin_opening_balance_history';
                    $fieldname           = 'parent_id';
                    $refid               = $id;
                    $stat                = $status;
                    $getfield            = 'approved_by';
                    $statusColumnHistory = 'status';

                    $stsdetails = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield, $statusColumnHistory);
                }
                $table      = 'fin_opening_balance_history';
                $fieldname  = 'parent_id';
                $refid      =  $id;
                $getfield   = 'remark';
                $refcolmn   = 'status';

                $statusNm = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

                $row_data[] = $i;
                $row_data[] = $org;
                $row_data[] = $prj;
                $row_data[] = $sub_prj;
                $row_data[] = $type_head;
                $row_data[] = $head_name;
                $row_data[] = $amt_type;
                $row_data[] = $request_amount;
                $row_data[] = $fetch->opnbal_date;
                $row_data[] = $fetch->fullname;
                $row_data[] = $fetch->created_on;
                $row_data[] = $statusNm;
                $row_data[] = $stsdetails;
                $row_data[] = $parallel_stageremark;
                $row_data[] = $fetch->req_no;
                fputcsv($file, $row_data);
                $i++;
            }
        }
        $table             = 'fin_opening_balance';
        $field             = 'apv_status';
        $field2            = 'stage_no';
        $url               = "master_fin/manage_opening_balance/mngopenbal.php";
        $menuid            =  getMenuById($con, $url);
        $sub_prjvar        = 'sprj_name';
        $crt_empid         = 'created_by';
        $historytable      = 'fin_opening_balance_history';
        $typefield         = '';
        $typevalue         = '';
        $dtlstable         = 'fin_opening_balance_history';
        $dtlsrefidcol      = 'parent_id';
        $dtlsapprovercol   = 'approved_by';
        $dtlsstatuscol     = 'status';
        $tblid             = 'id';
        $amntfield         = 'opnbalamt';
        $stageColNmHistory = 'stage_no';
        $org               = 'orgnsn';

        $pendingcount = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
        $pendingcount = $pendingcount[0];
        if ($pendingcount == 0) {
            $Error_message = ["NO RECORDS FOUND."];
            fputcsv($file, $Error_message);
        }
    }
} else {
    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $row_data = array();
            // print_r($fetch);exit;
            // Head Name
            if ($fetch->seltypname == -1) {
                $head_name = "N/A";
            } else if ($fetch->supplier_name != '') { //Supplier
                $head_name = $fetch->supplier_name;
            } else if ($fetch->vendor_name != '') { //Vendor
                $head_name = $fetch->vendor_name;
            } else if ($fetch->transport_name != '') { //Transporter
                $head_name = $fetch->transport_name;
            } else if ($fetch->fullname != '') { //Employee
                $head_name = $fetch->fullname;
            } else if ($fetch->companynm != '') { //Manufacture Debtors
                $head_name = $fetch->companynm;
            } else if ($fetch->gstslab != '') { //GST
                $head_name = $fetch->gstslab . " ($fetch->iotyp)";
            }
            // Status And Status Details Approver All data Santosh 12/07/2025
            $stage_no = $fetch->stage_no;
            $stat = $fetch->apv_status;
            $project_id = $fetch->prj_name;
            $subproj_id = $fetch->sprj_name;
            $empid = $fetch->created_by;
            $request_amount = $fetch->opnbalamt;
            $deptid = getdeptid($con, $empid);
            $table = 'fin_opening_balance_history';
            $fieldname = 'parent_id';
            $getfield_id = 'approved_by';
            $statuscol = 'status';
            $tblid = 'id';
            $refid = $fetch->id;
            $stage_nm = "stage_no";
            $orgn_id = $fetch->orgnsn;
            $group_id_nm = "group_id";
            $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $table, $where);
            $getfield = "remark";
            /* function to get status */
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            /* function to get next approver */
            if ($stat == 1) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            } elseif ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id);
            } elseif ($stat == 6) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            } elseif ($stat == 4) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            } elseif ($stat == 3) {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            }
            $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

            $row_data[] = $i;
            $row_data[] = $fetch->organisation;
            $row_data[] = $fetch->pname;
            $row_data[] = $fetch->spname;
            $row_data[] = $fetch->subtypenm;
            $row_data[] = $head_name;
            $row_data[] = $fetch->amt_type;
            $row_data[] = $fetch->opnbalamt;
            $row_data[] = $fetch->opnbal_date;
            $row_data[] = $fetch->fullname;
            $row_data[] = $fetch->created_on;
            $row_data[] = $status;
            $row_data[] = $data;
            $row_data[] = $parallel_stageremark;
            $row_data[] = $fetch->req_no;
            fputcsv($file, $row_data);
            $i++;
        }
    } else {
        $Error_message = ["NO RECORDS FOUND."];
        fputcsv($file, $Error_message);
    }
}

fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();
