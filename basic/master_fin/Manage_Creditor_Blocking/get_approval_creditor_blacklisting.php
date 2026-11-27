<?php
// Get Status Details Santosh 10/07/2025
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
include_once('fetch_creditors.php');

$session_id           = $_SESSION['ERP_SESS_ID'];
$limit                = $_POST['limit'];
list($page, $start)   = limitOffsetPagination($limit, 'pg_my_creditor_blacklisting');
$response             = array();
$pgNum                = $_POST['pg_my'];
$query                = $_POST['query'];
$pageName             = $_POST['pageName'];
$type_value           = $_POST['type'];
$_SESSION['pg_my']    = $limit;
$_SESSION['pageName'] = $page;
$filter_query         = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement            = mysqli_query($con, $query);
$total_data           = mysqli_num_rows($statement);
$output               = "";
$tab                  = $_POST['tab'];

function getRowData($con, $fetch, $session_id, $isPending, $pageName, $type_value)
{
    $req_no           = $fetch->req_no;
    $subtype_name     = $fetch->subtype_name ?? 'Not Available';
    $company_name     = $fetch->company_name ?? 'Not Available';
    $contact_person   = !empty($fetch->contact_person) ? $fetch->contact_person : 'Not Available';
    $contact_number   = !empty($fetch->contact_number) ? $fetch->contact_number : 'Not Available';
    $gst_treatment    = !empty($fetch->gst_treatment) ? $fetch->gst_treatment : 'Not Available';
    $gstin_number     = !empty($fetch->gstin_number) ? $fetch->gstin_number : 'Not Available';
    $created_by_name  = getAllemployeedetails($con, $fetch->created_by);
    $created_on       = date("d-m-Y H:i:s", strtotime($fetch->created_on));
    if (!empty($fetch->pan)) {
        $pan_tan       = "PAN : ";
        $pan_tan_list  = $fetch->pan;
    } else {
        $pan_tan       = "TAN : ";
        $pan_tan_list  = $fetch->tan;
    }
    $table     = 'fin_creditor_blacklisting_history';
    $fieldname = 'parent_id';
    $refid     = $fetch->id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */

    $url            = "master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type={$type_value}";
    $menuid         = getMenuById($con, $url);
    $stage_no       = $fetch->stage_no;
    $stat           = $fetch->apv_status;
    $prj_id         = $fetch->prj_id;
    $subprj_id      = $fetch->subprj_id;
    $org_id         = $fetch->org_id;
    $empid          = $fetch->created_by;
    $deptid         = getdeptid($con, $empid);
    $request_amount = '';
    $getfield_id    = 'approve_by';
    $tblid          = 'id';
    $stage_nm       = "stage";
    $group_id_name  = 'group_id';
    $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $groupid        = getDbResult($con, 'group_id', $table, $where);
    $maintable      = 'fin_creditor_blacklisting';
    $maintbl_status = 'apv_status';
    $maintbl_stage  = 'stage_no';
    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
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

    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
    // Approver handling
    $approverarray = [];
    $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
    
    
    
    if (strpos($approver, ',') !== false) {
        $approverarray = array_map('trim', explode(',', $approver));
    } else {
        $approverarray = [$approver];
    }
    
    if (in_array($session_id, $approverarray)) {
        echo $d = count($approver);
    }
    $colors = colorOptionsPagination($stat);
    if ($isPending && !in_array($session_id, $approverarray)) {
        return null;
    } else {
        return [
            'req_no'        => htmlspecialchars($req_no),
            'subtype_name'  => htmlspecialchars($subtype_name),
            'company_name'  => htmlspecialchars($company_name),
            'contact_person' => htmlspecialchars($contact_person),
            'contact_number' => htmlspecialchars($contact_number),
            'gst_treatment' => htmlspecialchars($gst_treatment),
            'gstin_number'  => htmlspecialchars($gstin_number),
            'pan_tan'       => htmlspecialchars($pan_tan),
            'pan_tan_list'  => htmlspecialchars($pan_tan_list),
            'created_by'    => $created_by_name,
            'created_on'    => $created_on,
            'status'        => $status,
            'data'          => $data,
            'remark'        => $stageremark,
            'id'            => $refid,
            'style'         => $colors['style'],
            'stage_clr'     => $colors['stage'],
            'pageName'      => $pageName
        ];
    }
}

$rows = [];
$isPending = ($tab == "pending");
if ($total_data > 0) {
    while ($fetch = mysqli_fetch_object($statement)) {
        $row = getRowData($con, $fetch, $session_id, $isPending, $pageName, $type_value);
        if ($row) $rows[] = $row;
    }
}

if (count($rows) > 0) {
    $j = $start + 1;
    for ($i = $start; $i < min($start + $limit, count($rows)); $i++) {
        $fetch_data = $rows[$i];
        $company_details = $fetch_data['company_name'];

        if ($fetch_data['gstin_number'] || $fetch_data['pan_tan_list']) {
            $company_details .= " (";

            if ($fetch_data['gstin_number']) {
                $company_details .= "GSTIN / UIN : " . $fetch_data['gstin_number'];
            }

            if ($fetch_data['pan_tan_list']) {
                if ($fetch_data['gstin_number']) {
                    $company_details .= ", ";
                }
                $company_details .= $fetch_data['pan_tan'] . $fetch_data['pan_tan_list'];
            }

            $company_details .= ")";
        }
        $pan_tan_display = !empty($fetch_data['pan_tan_list'])
            ? "<b>{$fetch_data['pan_tan']}</b>{$fetch_data['pan_tan_list']}"
            : "Not Available";
        $output .= "<tr class='text-center'>
            <td>{$j}</td>
            <td>{$fetch_data['req_no']}</td>
            <td>{$fetch_data['subtype_name']}</td>
            <td>{$company_details}</td>
            <td>{$fetch_data['contact_person']}</td>
            <td>{$fetch_data['contact_number']}</td>
            <td>{$fetch_data['gst_treatment']}</td>
            <td>{$fetch_data['gstin_number']}</td>
            <td>{$pan_tan_display}</td>
            <td>{$fetch_data['created_by']}</td>
            <td>{$fetch_data['created_on']}</td>
            <td><span class='badgepending' style='{$fetch_data['style']}'>{$fetch_data['status']}</span></td>
            <td><span style='{$fetch_data['stage_clr']}'>{$fetch_data['data']}</span></td>
            <td><span style='color:red;'>{$fetch_data['remark']}</span></td>
            <td><a href='view_creditor_blacklisting.php?type=" . base64_encode($type_value) . "&id=" . base64_encode($fetch_data['id']) . "&pageName=" . base64_encode($fetch_data['pageName']) . "' class='btn btn-success btn-xs mb-1 mr-1'><i class='fa-solid fa-eye'></i> View</a></td>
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
