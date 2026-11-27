<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('functions.php');
include_once('Common_Pagination/pagination.php');

$session_id         = $_SESSION['ERP_SESS_ID'];
$limit              = $_POST['limit'];
list($page, $start) = limitOffsetPagination($limit, 'pg_my_virtual_account_addition');

$response           = array();
$pgNum              = $_POST['pg_my_virtual_account_addition'];
$query              = $_POST['query'];

$filter_query       = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement          = mysqli_query($con, $query);
$total_data         = mysqli_num_rows($statement);

$statement          = mysqli_query($con, $filter_query);
$total_filter_data  = mysqli_num_rows($statement);
$output             = "";
$pagename           = $_POST['pageName'] ?? '';
$tab                = $_POST['tab'] ?? '';

if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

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

        // Approval and status data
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
        $hist_status    = getDbResult($con, 'act_status', $table, $where);

        // Status text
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

        // Status
        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        // Stage remark
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);

        // Status and Stage color 
        $colors = colorOptionsPagination($stat);
        $st_style = $colors['style'];
        $stg_cl = $colors['stage'];

        $output .= '<tr class="text-center">
    <td>' . $i . '</td>
    <td>' . $req_no . '</td>
    <td>' . customWrap($subtype_name, 10) . '</td>
    <td>' . customWrap($beneficiary_nm, 10) . '</td>
    <td>' . customWrap($accunt_typ, 10) . '</td>
    <td>' . customWrap($accnm, 10) . '</td>
    <td>' . $acc_num . '</td>
    <td>' . customWrap($bnkname, 10) . '</td>
    <td>' . customWrap($branch, 10) . '</td>
    <td>' . $ifsc . '</td>
    <td>' . customWrap($cifno, 10) . '</td>
    <td>' . customWrap($account_no, 10) . '</td>
    <td>' . $bulk_import . '</td>
    <td>' . $created_by_name . '</td>
    <td>' . customWrap($created_on, 10) . '</td>
    <td>
        <span class="badgepending" style="' . $st_style . '">' . $status . '</span>
    </td>
    <td>
        <span style="' . $stg_cl . '">' . customWrap($data) . '</span>
    </td>
    <td>
        <span style="color:red;">' . customWrap($stageremark, 20) . '</span>
    </td>
    <td>
        <a href="view_virtual_account.php?id=' . $refid . '&pageName=' . urlencode($pagename) . '&tab=' . urlencode($tab) . '" class="btn btn-success btn-xs mb-1 mr-1">
            <i class="fa-solid fa-eye"></i> View
        </a>';
        if ($pagename == 'My_Virtual_Account_Addition') {
            if ($empid == $session_id && ($stat == 3 || $stat == 0) && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')) {
                $output .= '<a href="add_virtual_account.php?id=' . $refid . '" class="btn btn-warning btn-xs mb-1">
                                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                                        </a>';
            }
        }
        $output .= '</td></tr>';
        $i++;
    }
} else {
    $noRes = "No Records Found";
    $output .= '<tr>';
    $output .= '<td class="text-center" colspan="19" style="color: #ff0000;">' . $noRes . '</td>
                      </tr>';
}
//Pagination
$output1 = "";
$output1 = endPartPagination($page, $limit, $total_data, $start);

$response["tbl"] = $output;
// $response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
