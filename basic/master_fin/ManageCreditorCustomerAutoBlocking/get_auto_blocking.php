<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
$session_id = $_SESSION['ERP_SESS_ID'];

$limit = $_POST['limit'];
list($page, $start) = limitOffsetPagination($limit, 'pg_my_auto_blocking');
$response = array();
$pgNum = $_POST['pg_my_auto_blocking'];
$query = $_POST['query'];

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);

$total_filter_data = mysqli_num_rows($statement);

$output = "";

if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {
        $head_name = [
            1 => 'Supplier',
            2 => 'Vendor',
            3 => 'Transport',
            4 => 'Creditor',
            5 => 'Customer'
        ];
        $req_no          = $fetch->req_no;
        $head            = $head_name[$fetch->head];
        $no_of_days      = $fetch->no_of_days;
        $created_by_name = getAllemployeedetails($con, $fetch->created_by);
        $created_on      = date("d-m-Y H:i:s", strtotime($fetch->created_on));
        // Approval and status data
        $table       = 'fin_creditor_customer_auto_blocking_history';
        $fieldname   = 'parent_id';
        $refid       = $fetch->id;
        $getfield    = "sts_remark";
        $statuscol   = 'status';
        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
        $url         = "master_fin/ManageCreditorCustomerAutoBlocking/pending_auto_blocking.php";
        $menuid      = getMenuById($con, $url);
        $prj_id      = $fetch->prj_id;
        $subprj_id   = $fetch->subprj_id;
        $org_id      = $fetch->org_id;
        $stage_no    = $fetch->stage_no;
        $stat        = $fetch->apv_status;
        $empid       = $fetch->created_by;
        $deptid      = getdeptid($con, $empid);
        $request_amt = '';
        $getfield_id = 'approve_by';
        $tblid       = 'id';
        $stage_nm    = "stage";
        
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);
        $colors      = colorOptionsPagination($stat);
        $st_style    = $colors['style'];
        $stg_cl      = $colors['stage'];
        $output .= '<tr class="text-center">
                <td>' . $i . '</td>
                <td>' . $req_no . '</td>
                <td>' . $head . '</td>
                <td>' . $no_of_days . '</td>
                <td>' . $created_by_name . '</td>
                <td>' . $created_on . '</td>';

        if ($fetch->status == 0) {

            $st_style = '--bg-clr:#e5e7eb;--font-clr-white-rglr:#374151;--width100';
            $stg_cl = 'color:#374151';

            // Archive Status
            $output .= '<td>
                    <span class="badgepending" style="' . $st_style . '">
                        Archived
                    </span>
                </td>';

            // Archive Status Details
            $output .= '<td>
                    <span style="' . $stg_cl . '">
                        Archived By ' . $created_by_name . '
                    </span>
                </td>';

            // Archive Remark
            $output .= '<td>
                    <span style="color:#374151;">
                        Record archived successfully
                    </span>
                </td>';
        } else {

            $output .= '<td>
                    <span class="badgepending" style="' . $st_style . '">
                        ' . $status . '
                    </span>
                </td>';

            $output .= '<td>
                    <span style="' . $stg_cl . '">' . $data . '</span>
                </td>

                <td>
                    <span style="color:red;">' . $stageremark . '</span>
                </td>';
        }

        $output .= '<td>
                <a href="view_auto_blocking.php?id=' . $refid . '" 
                   class="btn btn-success btn-xs mb-1 mr-1">
                    <i class="fa-solid fa-eye"></i> View
                </a>';

        if ($_POST['pageName'] == 'My_Auto_Blocking') {
            if ($empid == $session_id && ($stat == 3 || $stat == 0)) {
                $output .= '<a href="add_auto_blocking.php?id=' . $refid . '" class="btn btn-warning btn-xs mb-1">
                                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                                        </a>';
            }
        }
        if ($_POST['pageName'] == 'All_Auto_Blocking' && $stat == 1 && $fetch->status == 1 && $empid == $session_id) {
            $output .= '<a class="btn btn-danger btn-xs mb-1" onclick="archiveHead(\'' . $refid . '\')">
                <i class="fa-solid fa-box-archive"></i> Archive</a>';
        }
        $output .= '</td></tr>';
        $i++;
    }
} else {
    $noRes = "No Records Found";
    $output .= '<tr>';
    $output .= '<td class="text-center" colspan="10" style="color: #ff0000;">' . $noRes . '</td>
                      </tr>';
}
//Pagination
$output1 = '';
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
