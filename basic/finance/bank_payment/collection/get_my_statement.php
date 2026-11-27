<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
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

if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

        $req_no     = safe($fetch->req_no);
        $sub_type   = safe($fetch->sub_type);
        $beneficiary_nm = safe($fetch->beneficiary_nm);

        $account_no = safe($fetch->account_no);
        $amount     = safe($fetch->amount);
        $trans_type = safe($fetch->trans_type);

        $created_by_name = getAllemployeedetails($con, $fetch->created_by) ?? 'Not Available';
        $created_on      = !empty($fetch->created_on)
            ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on)))
            : 'Not Available';

        // Approval and status data
        $table       = 'fin_coll_stmt_map_hstry';
        $fieldname   = 'parent_id';
        $refid       = $fetch->id;

        $getfield    = "sts_remark";
        $hstatus     = 'hstry_status';
        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

        $url         = "finance/bank_payment/collection/pending_statement.php";
        $menuid      = getMenuById($con, $url);

        $stage_no    = $fetch->stage;
        $stat        = $fetch->apv_status;
        $empid       = $fetch->created_by;
        $deptid      = getdeptid($con, $empid);

        $prj_id      = $fetch->prj_id;
        $subprj_id   = $fetch->subprj_id;
        $org_id      = $fetch->org_id;

        $request_amt = '';
        $getfield_id = 'approve_by';
        $tblid       = 'id';
        $hstage      = "hstry_stage";

        $group_id_name  = 'group_id';
        $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
        $groupid        = getDbResult($con, 'group_id', $table, $where);

        $maintable      = 'fin_coll_stmt_map';
        $maintbl_status = 'apv_status';
        $maintbl_stage  = 'stage';
        $hist_status    = getDbResult($con, 'act_status', $table, $where);

        // Status text
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $hstatus);
        }

        // Stage remark
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

        // Status and Stage color 
        $colors = colorOptionsPagination($stat);
        $st_style = $colors['style'];
        $stg_cl = $colors['stage'];

        $output .= '<tr class="text-center">
                        <td>' . $i . '</td>
                        <td>' . $req_no . '</td>
                        <td>' . $sub_type . '</td>
                        <td>' . $beneficiary_nm . '</td>
                        <td>' . $account_no . '</td>
                        <td>' . $amount . '</td>
                        <td>' . $trans_type . '</td>                  
                        <td>' . $created_by_name . '</td>
                        <td>' . $created_on . '</td>
                        <td><span class="badgepending" style="' . $st_style . '">' . $status . '</span></td>
                        <td><span style="' . $stg_cl . '">' . $data . '</span></td>
                        <td><span style="color:red;">' . $stageremark . '</span></td>
                        <td><a href="view_collection_statement.php?id=' . $refid . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</a>';
        if ($_POST['pageName'] == 'My_Virtual_Account_Addition') {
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
$response["testOuput"] = count($mArray);

//If any page you don't want to show pagination
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
