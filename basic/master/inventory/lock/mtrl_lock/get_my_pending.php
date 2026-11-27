<?php
    require_once('../../../../auth.php');
    require_once('../../../../config.php'); 
    include_once('../../../../approvalmatrixfunction.php');
?>

<?php
if (session_id() == "") {
    session_start();
}
$menulink_url = 'master/inventory/lock/mtrl_lock/my_pending.php';
$menuid = getMenuById($con, $menulink_url);
$session_id = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
    } else {
        $start = 0;
    }
} else if (isset($_SESSION['pgNumIMPMLK'])) {
    if ($_POST['start'] == 0) {
        $start = 0;
    } else {
        $start = (($_SESSION['pgNumIMPMLK'] - 1) * $limit);
        $page = $_SESSION['pgNumIMPMLK'];
    }
} else {
    $start = 0;
}
$response = array();

$query = $_POST['query'];

$pageName = $_POST['pageName'];
$ltr_tab = $_POST['ltr_tab'];


$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum0IMPMLK'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
// echo "<script>console.log($statement)</script>";
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";
$modals = '';
$tab = $ltr_tab;

function getRowData($con, $fetch, $session_id, $isPending, $pageName, $menuid)
{
    $dt = $fetch->created_on;
    $dts = date("d-m-Y H:i:s", strtotime($dt));
    $emp_host = $fetch->created_by;
    $emp_name = getAllemployeedetails($con, $emp_host);
    $req_dt = $fetch->eff_date;
    $req_dts = date("d-m-Y", strtotime($req_dt));

    $table = 'invt_mtrl_lock_hist';
    $fieldname = 'par_id';
    $refid = $fetch->id;
    $getfield = 'remark';
    $statuscol = 'status';
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $stage_no = $fetch->stage;
    $stat = $fetch->status;
    $empid = $fetch->created_by;
    $deptid = getdeptid($con, $empid);
    $request_amount = "";
    $getfield_id = 'created_by';
    $tblid = 'id';
    $stage_nm = "stage";
    $maintable = "invt_mtrl_lock";
    $maintable_status = "status";
    $maintable_stage = "stage";
    $org_id = $fetch->orgn_name;
    $group_id_name = "group_id";
    $prj_id = $fetch->prj_name;
    $sub_prj_id = $fetch->sub_prj_name;

    $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, 'group_id', $table, $where);

    if($fetch->act_status == 1){
        $act_stat = "Locked";
        $act_stat_code = "6";
    }else{
        $act_stat = "Unlocked";
        $act_stat_code = "1";
    }


    if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
    }

    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

    $approverarray = [];
    $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $group_id);

    if (strpos($approver, ',') !== false) {
        $approverarray = array_map('trim', explode(',', $approver));
    } else {
        $approverarray = [$approver];
    }

    $ColorOptions = [
        '0' => ['style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
        '6' => ['style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'stage' => 'color:#ed063ed6'],
        '3' => ['style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100', 'stage' => 'color:#a74402'],
        '1' => ['style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100', 'stage' => 'color:#419f0f']
    ];
    
    $default = ['style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'stage' => 'color:#696cff'];
    $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;
    $act_stat_colors = isset($ColorOptions[$act_stat_code]) ? $ColorOptions[$act_stat_code] : $default;

    if ($isPending && !in_array($session_id, $approverarray)) {
        return null;
    }else{
        return [
            'id' => htmlspecialchars(isset($fetch->id) ? $fetch->id : ''),
            'unq_id' => htmlspecialchars(isset($fetch->unq_id) ? $fetch->unq_id : ''),
            'material_name' => htmlspecialchars(isset($fetch->material_name) ? $fetch->material_name : ''),
            'hsn_code' => htmlspecialchars(isset($fetch->hsn_code) ? $fetch->hsn_code : ''),
            'uom' => htmlspecialchars(isset($fetch->uom) ? $fetch->uom : ''),
            'req_dt' => $req_dts,
            'act_stat' => $act_stat,
            'emp_name' => $emp_name,
            'created_on' => $dts,
            'status' => $status,
            'data' => $data,
            'stageremark' => $stageremark,
            'act_status' => $act_stat,
            'act_st_style' => $act_stat_colors['style'],
            'style' => $colors['style'],
            'stage_clr' => $colors['stage'],
            'pageName' => $pageName
        ];
    }
}
// ---------------- MAIN CODE ----------------
$rows = [];
$isPending = ($tab == "pending");

if ($total_data > 0) {
    $statement = mysqli_query($con, $query);
    while ($fetch = mysqli_fetch_object($statement)) {
        $row = getRowData($con, $fetch, $session_id, $isPending, $pageName, $menuid);
        if ($row)
            $rows[] = $row;
    }
}
if (count($rows) > 0) {
    $j = $start + 1;
    for ($i = $start; $i < min($start + $limit, count($rows)); $i++) {
        $fetch_data = $rows[$i];
        $output .= "<tr class='text-center'>
        <td>{$j}</td>
        <td>" . (!empty($fetch_data['unq_id']) ? $fetch_data['unq_id'] : 'Not Available') . "</td>
        <td>" . (!empty($fetch_data['material_name']) ? $fetch_data['material_name'] : 'Not Available') . "</td>
        <td>" . (!empty($fetch_data['hsn_code']) ? $fetch_data['hsn_code'] : 'Not Available') . "</td>
        <td>" . (!empty($fetch_data['uom']) ? $fetch_data['uom'] : 'Not Available') . "</td>
        <td>" . (!empty($fetch_data['req_dt']) ? $fetch_data['req_dt'] : 'Not Available') . "</td>
        <td>" . (!empty($fetch_data['emp_name']) ? $fetch_data['emp_name'] : 'Not Available') . "</td>
        <td>" . (!empty($fetch_data['created_on']) ? $fetch_data['created_on'] : 'Not Available') . "</td>
        <td><span class='badgepending' style='" . (isset($fetch_data['act_st_style']) ? $fetch_data['act_st_style'] : '') . "'>" . (!empty($fetch_data['act_status']) ? $fetch_data['act_status'] : 'Not Available') . "</span></td>
        <td><span class='badgepending' style='" . (isset($fetch_data['style']) ? $fetch_data['style'] : '') . "'>" . (!empty($fetch_data['status']) ? $fetch_data['status'] : 'Not Available') . "</span></td>
        <td><span style='" . (isset($fetch_data['stage_clr']) ? $fetch_data['stage_clr'] : '') . "'>" . (!empty($fetch_data['data']) ? $fetch_data['data'] : 'Not Available') . "</span></td>
        <td><span style='color:red;'>" . (!empty($fetch_data['stageremark']) ? $fetch_data['stageremark'] : 'Not Available') . "</span></td>
        <td>
            <a href='vw_mtrl_lock.php?id={$fetch_data['id']}&tab_type=pending' class='btn btn-success btn-xs' style='text-decoration:none;'>View</a>
        </td>
        </tr>";
        $j++;
    }
}else {
    $output .= "<tr><td class='text-center' colspan='13' style='color:red;'><b>No Record Found</b></td></tr>";
}

// Pagination
$total_links = ceil(count($rows) / $limit);
$page_links = [];
$side_count = 1;
$start_page = max(1, $page - $side_count);
$end_page = min($total_links, $page + $side_count);

if ($start_page > 2) {
    $page_links[] = 1;
    $page_links[] = 2;
    $page_links[] = '...';
} else {
    for ($i = 1; $i < $start_page; $i++) {
        $page_links[] = $i;
    }
}

for ($i = $start_page; $i <= $end_page; $i++) {
    $page_links[] = $i;
}

if ($end_page < $total_links - 2) {
    $page_links[] = '...';
    $page_links[] = $total_links - 1;
    $page_links[] = $total_links;
} else {
    for ($i = $end_page + 1; $i <= $total_links; $i++) {
        $page_links[] = $i;
    }
}

$start_entry = ($page - 1) * $limit + 1;
$end_entry = min($start_entry + $limit - 1, count($rows));

if (count($rows) > 0){
    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">Showing ' . $start_entry . ' to ' . $end_entry . ' of ' . count($rows) . ' entries</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination m-0">';

    if ($page > 1) {
        $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(1)">First</a></li>';
        $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page - 1) . ')">Previous</a></li>';
    } else {
        $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
        $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
    }

    foreach ($page_links as $p) {
        if ($p === '...') {
            $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
        } elseif ($p == $page) {
            $output1 .= '<li class="page-item active"><a class="page-link" href="#">' . $p . '</a></li>';
        } else {
            $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
        }
    }

    if ($page < $total_links) {
        $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page + 1) . ')">Next</a></li>';
        $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $total_links . ')">Last</a></li>';
    } else {
        $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
        $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
    }

    $output1 .= '</ul></nav></div></div>';
}
$response["tbl"] = $output;

// If any page you don't want to show pagination
if ($pageName == "PTI Apprv") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}

echo json_encode($response);
?>
