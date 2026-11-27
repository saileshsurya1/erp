<?php
// Get Status Details Santosh 10/07/2025
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
include_once('functions.php');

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
    $req_no         = safe($fetch->req_no);
    $subtype_name   = safe($fetch->subtype_name);
    $beneficiary_nm = safe($fetch->beneficiary_nm);
    $accunt_typ     = safe($fetch->accunt_typ);
    $accnm          = safe($fetch->account_name);
    $acc_num        = safe($fetch->acc_num);
    $bnkname        = safe($fetch->bnkname);
    $branch         = safe($fetch->branch);
    $ifsc           = safe($fetch->ifsc);
    $cifno          = safe($fetch->cifno);
    $account_no     = safe($fetch->account_no);

    $bulk_import = ($fetch->import_type == '1') ? "Yes" : "No";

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

    // getting main table data for status and stage information
    list($status, $stage) = getMainTblData($con, $refid);

    if ($stage != $stage_no) {
        $stage_no = $stage;
        $stat     = $status;

        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
    }

    $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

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
            'req_no'          => $req_no,
            'subtype_name'    => $subtype_name,
            'beneficiary_nm'  => $beneficiary_nm,
            'accunt_typ'      => $accunt_typ,
            'accnm'           => $accnm,
            'acc_num'         => $acc_num,
            'bnkname'         => $bnkname,
            'branch'          => $branch,
            'ifsc'            => $ifsc,
            'cifno'           => $cifno,
            'account_no'      => $account_no,
            'bulk_import'     => $bulk_import,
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
            <td>" . $fetch_data['req_no'] . "</td>
            <td>" . customWrap($fetch_data['subtype_name'], 10) . "</td>
            <td>" . customWrap($fetch_data['beneficiary_nm'], 10) . "</td>
            <td>" . customWrap($fetch_data['accunt_typ'], 10) . "</td>
            <td>" . customWrap($fetch_data['accnm']) . "</td>
            <td>" . $fetch_data['acc_num'] . "</td>
            <td>" . customWrap($fetch_data['bnkname'], 10) . "</td>
            <td>" . customWrap($fetch_data['branch']) . "</td>
            <td>" . $fetch_data['ifsc'] . "</td>
            <td>" . customWrap($fetch_data['cifno']) . "</td>
            <td>" . customWrap($fetch_data['account_no']) . "</td>
            <td>" . $fetch_data['bulk_import'] . "</td>
            <td>" . $fetch_data['created_by'] . "</td>
            <td>" . customWrap($fetch_data['created_on']) . "</td>
            <td><span class='badgepending' style='{$fetch_data['style']}'>" . customWrap($fetch_data['status']) . "</span></td>
            <td><span style='{$fetch_data['stage_clr']}'>" . customWrap($fetch_data['data']) . "</span></td>
            <td><span style='color:red;'>" . customWrap($fetch_data['remark'], 20) . "</span></td>
            <td><a href='view_virtual_account.php?id=" . $fetch_data['id'] . "&pageName=" . $fetch_data['pageName'] . "&tab=" . $tab . "' class='btn btn-success btn-xs mb-1 mr-1'><i class='fa-solid fa-eye'></i> View</a></td>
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
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
