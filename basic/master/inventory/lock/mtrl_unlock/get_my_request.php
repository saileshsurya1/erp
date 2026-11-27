<?php
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    include_once('../../../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == "") {
    session_start();
}

$menulink_url = 'master/inventory/lock/mtrl_unlock/my_pending.php';
$menuid = getMenuById($con, $menulink_url);// provide menu id

$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];

$page = 1;
if ($_POST['page']) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
    } else {
        $start = 0;
    }
} else if (isset($_SESSION['pgNumIMMUNLK'])) {
    if ($_POST['start'] == 0) {
        $start = 0;
    } else {
        $start = (($_SESSION['pgNumIMMUNLK'] - 1) * $limit);
        $page = $_SESSION['pgNumIMMUNLK'];
    }
} else {
    $start = 0;
}
$response = array();

$query = $_POST['query'];

$pageName = $_POST['pageName'];
$ltr_tab = $_POST['ltr_tab'];


$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum0IMMUNLK'] = $page;
$_SESSION['ltr_tab'] = $ltr_tab;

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

if ($pageName == "invt_my_mtrl_unlock") {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $dt = $fetch->created_on;
            $dts = date("d-m-Y H:i:s", strtotime($dt));
            $emp_host = $fetch->created_by;
            $emp_name = getAllemployeedetails($con, $emp_host);
            $req_dt = $fetch->eff_date;
            $req_dts = date("d-m-Y", strtotime($req_dt));

            $table = 'invt_mtrl_unlock_hist';
            $fieldname = 'par_id';
            $refid = $fetch->id;
            $getfield = "remark";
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
            $maintable = "invt_mtrl_unlock";
            $maintable_status = "status";
            $maintable_stage = "stage";
            $org_id = $fetch->orgn_name;
            $group_id_name = "group_id";
            $prj_id = $fetch->prj_name;
            $sub_prj_id = $fetch->sub_prj_name;

            $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
            $group_id = getDbResult($con, 'group_id', $table, $where);

            if($stat == 1){
                $act_stat = "Unlocked";
                $act_stat_code = "1";
            }else{
                $act_stat = "Locked";
                $act_stat_code = "6";
            }

            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);
            } else {
                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            }
            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
            // Status and Stage color 
            $ColorOptions = [
                '0' => ['style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100', 'stage' => 'color:#cf8e09'],
                '6' => ['style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100', 'stage' => 'color:#ed063ed6'],
                '3' => ['style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100', 'stage' => 'color:#a74402'],
                '1' => ['style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100', 'stage' => 'color:#419f0f']
            ];
            // Default values
            $default = ['style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100', 'stage' => 'color:#696cff'];
            $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;
            $act_stat_colors = isset($ColorOptions[$act_stat_code]) ? $ColorOptions[$act_stat_code] : $default;

            $act_st_style = $act_stat_colors['style'];
            $st_style = $colors['style'];
            $stg_cl = $colors['stage'];
            $wheres = "$fieldname = $refid ORDER BY id DESC LIMIT 1";
            $hist_status = getDbResult($con, $statuscol, $table, $wheres);

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->unq_id) ? $fetch->unq_id : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->material_name) ? $fetch->material_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->hsn_code) ? $fetch->hsn_code : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($fetch->uom) ? $fetch->uom : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($req_dts) ? $req_dts : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($emp_name) ? $emp_name : 'Not Available') . '</td>';
            $output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
            $output .= '<td class="text-center"><span class="badgepending" style="' . $act_st_style . '">' . (!empty($act_stat) ? $act_stat : 'Not Available') . '</span></td>';
            $output .= '<td class="text-center"><span class="badgepending" style="' . $st_style . '">' . (!empty($status) ? $status : 'Not Available') . '</span></td>';
            $output .= '<td class="text-center"><span style="' . $stg_cl . '">' . (!empty($data) ? $data : 'Not Available') . '</span></td>';
            $output .= '<td><span style="color:red;">' . (!empty($stageremark) ? $stageremark : 'Not Available') . '</span></td>';
            $output .= '<td class="dropdown-header">';
            $output .= '<a href="vw_mtrl_unlock.php?id=' . $fetch->id . '" class="btn btn-success btn-xs" style="text-decoration:none; margin-right:5px;">View</a>';
            if (($stat == '0' || $stat == '3') && $empid == $sessionid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')){
                $output .= '<a href="add_mtrl_unlock.php?id=' . $fetch->id . '" class="btn btn-warning btn-xs" style="text-decoration:none;">Edit</a>';
            }
            $output .= '</td></tr>';
            $i++;
        }if ($i == 1 || $i == 0) {
            $output .= '<tr>';
            $output .= '<td class="text-center"  colspan="11"><b style="color:red;">No Record Found</b></td>';
            $output .= '</tr>';
        }
    }else {

        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="13"><b style="color:red;text-align:center">No Record Found</b></td>';
        $output .= '</tr>';
    }
}

$total_links = ceil($total_data / $limit);
$page_links = [];
$side_count = 1;
$start = max(1, $page - $side_count);
$end = min($total_links, $page + $side_count);
if ($start > 2) {
    $page_links[] = 1;
    $page_links[] = 2;
    $page_links[] = '...';
} else {
    for ($i = 1; $i < $start; $i++) {
        $page_links[] = $i;
    }
}

for ($i = $start; $i <= $end; $i++) {
    $page_links[] = $i;
}
if ($end < $total_links - 2) {
    $page_links[] = '...';
    $page_links[] = $total_links - 1;
    $page_links[] = $total_links;
} else {
    for ($i = $end + 1; $i <= $total_links; $i++) {
        $page_links[] = $i;
    }
}

$start_entry = ($page - 1) * $limit + 1;
$end_entry = min($start_entry + $limit - 1, $total_data);

if($total_data > 0){
    $output1 .= '
    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">Showing ' . $start_entry . ' to ' . $end_entry . ' of ' . $total_data . ' entries</div>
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
$response = [
        "tbl" => $output,
        "pgHtml" => ($pageName == "PTI Apprv") ? '' : $output1,
        "modals" => $modals
    ];
    
    echo json_encode($response);
?>