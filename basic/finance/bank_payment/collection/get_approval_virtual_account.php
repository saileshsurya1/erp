<?php
// Get Status Details Santosh 10/07/2025
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
$session_id           = $_SESSION['ERP_SESS_ID'];
$limit                = $_POST['limit'];
list($page, $start)   = limitOffsetPagination($limit, 'pg_my_creditor_blacklisting');
$response             = array();
$pgNum                = $_POST['pg_my'];
$query                = $_POST['query'];
$pageName             = $_POST['pageName'];
$_SESSION['pg_my']    = $limit;
$_SESSION['pageName'] = $page;
$filter_query         = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement            = mysqli_query($con, $query);
$total_data           = mysqli_num_rows($statement);
$output               = "";
$tab                  = $_POST['tab'];

function getRowData($con, $fetch, $session_id, $isPending, $pageName)
{
    $req_no         = htmlspecialchars($fetch->req_no ?? 'Not Available');
    $subtype_name   = htmlspecialchars($fetch->subtype_name ?? 'Not Available');
    $beneficiary_nm = htmlspecialchars($fetch->beneficiary_nm ?? 'Not Available');
    $bank_name      = htmlspecialchars($fetch->bank_name ?? 'N/A');
    $finbnk_accunt  = htmlspecialchars($fetch->finbnk_accunt ?? 'Not Available');
    $finbnkacunt_num = htmlspecialchars($fetch->finbnkacunt_num ?? 'Not Available');
    $finbnk_brnch   = htmlspecialchars($fetch->finbnk_brnch ?? 'Not Available');
    $finbnk_ifsc    = htmlspecialchars($fetch->finbnk_ifsc ?? 'Not Available');
    $account_no    = htmlspecialchars($fetch->account_no ?? 'Not Available');

    $bulk_import = ($fetch->import_type == 1) ? "Yes" : "No";

    // Created By
    $created_by_name = getAllemployeedetails($con, $fetch->created_by) ?? 'Not Available';

    $created_on = !empty($fetch->creation_on)
        ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->creation_on)))
        : 'Not Available';

    // =======================================
    // Status
    // =======================================
    $table       = 'fin_beneficiary_virtual_accunt_apvl';
    $fieldname   = 'benficary_acunt_id';
    $refid       = $fetch->id;
    $getfield    = "remarks";
    $statuscol   = 'act_status';
    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $url         = "master_fin/virtual_account_addition/pending_virtual_account.php";
    $menuid      = getMenuById($con, $url);

    $stage_no    = $fetch->stage_no;
    $stat        = $fetch->apvl_status;
    $empid       = $fetch->created_by;
    $deptid      = getdeptid($con, $empid);

    $prj_id      = $fetch->prj_id;
    $subprj_id   = $fetch->subprj_id;
    $org_id      = $fetch->org_id;

    $request_amt = '';
    $getfield_id = 'aprvl_id';
    $tblid       = 'id';
    $stage_nm    = "aprvl_stage";

    $group_id_name  = 'group_id';
    $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, 'group_id', $table, $where);
    $maintable      = 'fin_beneficiary_virtual_accuntdtls';
    $maintbl_status = 'apvl_status';
    $maintbl_stage  = 'stage_no';

    // =======================================
    // Status details
    // =======================================
    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
    }

    // =======================================
    // Stage Remark
    // =======================================
    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);

    // =======================================
    // For Finding Approver
    // =======================================
    $approverarray = [];
    $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
    if (strpos($approver, ',') !== false) {
        $approverarray = array_map('trim', explode(',', $approver));
    } else {
        $approverarray = [$approver];
    }

    // =======================================
    // For Color
    // =======================================
    $colors = colorOptionsPagination($stat);

    if ($isPending && !in_array($session_id, $approverarray)) {
        return null;
    } else {
        return [
            'req_no'          => htmlspecialchars($req_no),
            'subtype_name'    => htmlspecialchars($subtype_name),
            'beneficiary_nm'  => htmlspecialchars($beneficiary_nm),
            'bank_name'       => htmlspecialchars($bank_name),
            'finbnk_accunt'   => htmlspecialchars($finbnk_accunt),
            'finbnkacunt_num' => htmlspecialchars($finbnkacunt_num),
            'finbnk_brnch'    => htmlspecialchars($finbnk_brnch),
            'finbnk_ifsc'     => htmlspecialchars($finbnk_ifsc),
            'account_no'      => htmlspecialchars($account_no),
            'bulk_import'     => htmlspecialchars($bulk_import),
            'created_by'      => $created_by_name,
            'created_on'      => $created_on,
            'status'          => $status,
            'data'            => $data,
            'remark'          => $stageremark,
            'id'              => $refid,
            'style'           => $colors['style'],
            'stage_clr'       => $colors['stage'],
            'pageName'        => $pageName
        ];
    }
}

$rows = [];
$isPending = ($tab == "pending");
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        $row = getRowData($con, $fetch, $session_id, $isPending, $pageName);
        if ($row) $rows[] = $row;
    }
}

if (count($rows) > 0) {
    $j = $start + 1;
    for ($i = $start; $i < min($start + $limit, count($rows)); $i++) {
        $fetch_data = $rows[$i];

        $output .= "<tr class='text-center'>
            <td>{$j}</td>
            <td>{$fetch_data['req_no']}</td>
            <td>{$fetch_data['subtype_name']}</td>
            <td>{$fetch_data['beneficiary_nm']}</td>
            <td>{$fetch_data['bank_name']}</td>
            <td>{$fetch_data['finbnk_accunt']}</td>
            <td>{$fetch_data['finbnkacunt_num']}</td>
            <td>{$fetch_data['finbnk_brnch']}</td>
            <td>{$fetch_data['finbnk_ifsc']}</td>
            <td>{$fetch_data['account_no']}</td>
            <td>{$fetch_data['bulk_import']}</td>
            <td>{$fetch_data['created_by']}</td>
            <td>{$fetch_data['created_on']}</td>
            <td><span class='badgepending' style='{$fetch_data['style']}'>{$fetch_data['status']}</span></td>
            <td><span style='{$fetch_data['stage_clr']}'>{$fetch_data['data']}</span></td>
            <td><span style='color:red;'>{$fetch_data['remark']}</span></td>
            <td><a href='view_virtual_account.php?id=" . $fetch_data['id'] . "&pageName=" . $fetch_data['pageName'] . "' class='btn btn-success btn-xs mb-1 mr-1'><i class='fa-solid fa-eye'></i> View</a></td>
        </tr>";
        $j++;
    }
} else {
    $output .= "<tr><td class='text-center' colspan='19' style='color:red;'>No Records Found</td></tr>";
}
//Pagination
$output1 = "";
$end = $limit * $page;
$output1 = endPartPagination($page, $limit, $total_data, $start, count($rows));

$response["tbl"] = $output;
$response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
