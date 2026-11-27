<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
$session_id         = $_SESSION['ERP_SESS_ID'];
$limit              = $_POST['limit'];
list($page, $start) = limitOffsetPagination($limit, 'pg_all_customer_blocking');
$response           = array();
$pgNum              = $_POST['pg_all_customer_blocking'];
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
        $req_no           = $fetch->req_no;
        $subtype_name     = $fetch->subtype_name;
        $company_name     = $fetch->company_name;
        $contact_person   = !empty($fetch->contact_person) ? $fetch->contact_person : 'Not Available';
        $contact_number   = !empty($fetch->contact_number) ? $fetch->contact_number : 'Not Available';
        $gst_treatment    = !empty($fetch->gst_treatment) ? $fetch->gst_treatment : 'Not Available';
        $gstin_number     = !empty($fetch->gstin_number) ? $fetch->gstin_number : 'Not Available';
        $created_by_name  = getAllemployeedetails($con, $fetch->created_by);
        $created_on       = !empty($fetch->created_on) ? date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on)) : 'Not Available';
        if (!empty($fetch->pan)) {
            $pan_tan       = "PAN : ";
            $pan_tan_list  = $fetch->pan;
        } else {
            $pan_tan       = "TAN : ";
            $pan_tan_list  = $fetch->tan;
        }
        $company_name .= ($fetch->gstin_number || $pan_tan_list ? "(" : "") . ($fetch->gstin_number ? "GSTIN / UIN : " . $fetch->gstin_number . "," : "") . ($pan_tan_list ? $pan_tan . $pan_tan_list : "") . ($fetch->gstin_number || $pan_tan_list ? ")" : "");
        // Approval and status data
        $table       = 'fin_customer_blocking_history';
        $fieldname   = 'parent_id';
        $refid       = $fetch->id;
        $getfield    = "sts_remark";
        $statuscol   = 'status';
        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        $url         = "master_fin/Manage_Customer_Blocking/pending_customer_blocking.php?type=" . $_POST['type'];
        $menuid      = getMenuById($con, $url);
        $stage_no    = $fetch->stage_no;
        $stat        = $fetch->apv_status;
        $empid       = $fetch->created_by;
        $prj_id      = $fetch->prj_id;
        $subprj_id   = $fetch->subprj_id;
        $org_id      = $fetch->org_id;
        $deptid      = getdeptid($con, $empid);
        $request_amt = '';
        $getfield_id = 'approve_by';
        $tblid       = 'id';
        $stage_nm    = "stage";

        // Status text
        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }

        // Stage remark
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);

        // Status and Stage color 
        $colors = colorOptionsPagination($stat);
        $st_style = $colors['style'];
        $stg_cl = $colors['stage'];

        $output .= '<tr class="text-center">
                        <td>' . $i . '</td>
                        <td>' . $req_no . '</td>
                        <td>' . $subtype_name . '</td>
                        <td>' . $company_name . '</td>
                        <td>' . $contact_person . '</td>
                        <td>' . $contact_number . '</td>
                        <td>' . $gst_treatment . '</td>
                        <td>' . $gstin_number . '</td>
                        <td>' . (!empty($pan_tan_list) ? '<b>' . $pan_tan . '</b>' . $pan_tan_list : 'Not Available') . '</td>
                        <td>' . strip_tags($created_by_name) . '</td>
                        <td>' . $created_on . '</td>
                        <td><span class="badgepending" style="' . $st_style . '">' . $status . '</span></td>
                        <td><span style="' . $stg_cl . '">' . $data . '</span></td>
                        <td><span style="color:red;">' . $stageremark . '</span></td>
                        <td><a href="view_customer_blocking.php?type=' . base64_encode($_POST['type']) . '&id=' . base64_encode($refid) . '&pageName=' . base64_encode($_POST['pageName']) . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</a>';
        if ($_POST['pageName'] == 'My_Customer_Blocking') {
            if ($empid == $session_id && ($stat == 3 || $stat == 0)) {
                $output .= '<a href="add_customer_blocking.php?type=' . base64_encode($_POST['type']) .  '&id=' . base64_encode($refid) . '" class="btn btn-warning btn-xs mb-1">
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
