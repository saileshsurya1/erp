<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

header('Content-Type: application/json; charset=utf-8');

/* html-escape helper for plain DB values */
function rent_e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

/* safe single-row fetch (a failed query returns null instead of a fatal error) */
function rent_fetch_one($con, $sql)
{
    $r = mysqli_query($con, $sql);
    return $r ? mysqli_fetch_object($r) : null;
}

/* removes the employee code from a name,
   e.g. "Name (Agm, IT, SGC/000002) (Active Employee)" -> "Name (Agm, IT) (Active Employee)" */
function rent_strip_emp_code($text)
{
    $text = preg_replace('/\s*\(\s*[A-Za-z]+\/\d+\s*\)/', '', $text);
    $text = preg_replace('/\(\s*[A-Za-z]+\/\d+\s*,\s*/', '(', $text);
    $text = preg_replace('/\s*,\s*[A-Za-z]+\/\d+\s*(?=\))/', '', $text);
    return $text;
}

$sessionid = $_SESSION['ERP_SESS_ID'];

$limit     = isset($_POST['limit']) ? max(1, (int)$_POST['limit']) : 10;
$req_page  = isset($_POST['page']) ? (int)$_POST['page'] : 0;
$restore   = !empty($_POST['start']);
$query     = isset($_POST['query']) ? trim($_POST['query']) : '';
$pageName  = isset($_POST['pageName']) ? $_POST['pageName'] : '';
$rent_type = isset($_POST['rent_type']) ? $_POST['rent_type'] : '';
if ($rent_type == '' && $pageName == 'apprv_pmnt') {
    $rent_type = 'pending';
}

// only a SELECT on rent_approval is allowed
if (
    !preg_match('/^select\s.+?\sfrom\s+`?rent_approval`?(\s|$)/is', $query)
    || preg_match('/\binto\s+(outfile|dumpfile)\b/i', $query)
) {
    http_response_code(400);
    echo json_encode(array("tbl" => '', "pgHtml" => '', "modals" => '', "error" => 'Invalid request'));
    exit;
}

$statement = mysqli_query($con, $query);
if (!$statement) {
    echo json_encode(array(
        "tbl" => '<tr align="center"><td colspan="16"><b style="color:red;">SQL Error: ' . rent_e(mysqli_error($con)) . '</b></td></tr>',
        "pgHtml" => "",
        "modals" => ""
    ));
    exit;
}

/* ---------- pagination ---------- */
$total_data  = mysqli_num_rows($statement);
$total_links = max(1, (int)ceil($total_data / $limit));

if ($req_page > 0) {
    $page = $req_page;
} elseif ($restore && isset($_SESSION['pgNum0B'])) {
    $page = (int)$_SESSION['pgNum0B'];
} else {
    $page = 1;
}
if ($page < 1 || $page > $total_links) {
    $page = 1;   // e.g. page size changed and the old page no longer exists
}
$start = ($page - 1) * $limit;

$_SESSION['maxRow']   = $limit;
$_SESSION['pgNum0B']  = $page;
$_SESSION['pgNumB2']  = $page;

// pending list is already restricted to the logged-in user inside the SQL (x.id IN (...)),
// so LIMIT can be used for every tab
$rows_stmt = mysqli_query($con, $query . ' LIMIT ' . $start . ', ' . $limit);

$output  = "";
$output1 = "";
$modals  = "";

$url = "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending";
$menuid = getMenuById($con, $url);
if (empty($menuid)) {
    $menuid = getMenuById($con, "basic/rent/rent_approval/approve_rent_apprvl.php?rent_type=pending");
}
$datefomat = getdateformat($con); //D-M-Y

if ($total_data > 0 && $rows_stmt) {
    $irrr = $start + 1;
    while ($fetch = mysqli_fetch_object($rows_stmt)) {
        $stat     = $fetch->check_status;
        $stage_no = $fetch->stage_no;
        $dt       = $fetch->created_on;
        $dts      = !empty($dt) ? date($datefomat, strtotime($dt)) : '';
        $dtntm    = explode(" ", (string)$dt);
        $time     = isset($dtntm[1]) ? $dtntm[1] : '';
        $table      = "rent_apprvl_stgs";
        $fieldname  = "rent_req_id";
        $refid      = $fetch->id;
        $hstg_nm    = "stage_no";
        $empid      = $fetch->req_no_rt_by;
        $deptid     = getdeptid($con, $empid);
        $refcolmn   = "check_status";
        $getfield   = "remark";
        $project_id = $fetch->prj_id;
        $subproj_id = $fetch->sub_prj_id;
        $request_amount   = $fetch->rate;
        $dtlsapprovercol  = "approved_by";
        $orgn_id    = $fetch->ptype_org;

        // payliststatuswith() parameters (same as 1st file)
        $group_id_nm    = "group_id";
        $maintable      = "rent_approval";
        $maintbl_status = "check_status";
        $maintbl_stage  = "stage_no";
        $group_id = getDbResult($con, $group_id_nm, $table, "$fieldname = '$refid' ORDER BY id DESC LIMIT 1");

        // ---------- STATUS ----------
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

        $badgeClass = 'badgereview';
        $bgColor    = '#e7e7ff';
        $fontColor  = '#696cff';
        $color1     = 'blue';
        $data       = '';

        if ($stat == 1) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
            $badgeClass = 'badgeapproved';
            $bgColor    = '#4ee1043d';
            $fontColor  = '#419f0f';
            $color1     = 'primary';
        } elseif ($stat == 0 || $stat == 2) {
            // Pending With (payliststatuswith already returns the "Pending With ..." text)
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $orgn_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage);
            $badgeClass = 'badgepending';
            $bgColor    = '#fbb10f3d';
            $fontColor  = '#cf8e09';
            $color1     = '#e8a807';
        } elseif ($stat == 6) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
            $badgeClass = 'badgecancelled';
            $bgColor    = '#f5c0cd';
            $fontColor  = '#ed063ed6';
            $color1     = 'red';
        } elseif ($stat == 4) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
            $badgeClass = 'badgereview';
            $bgColor    = '#e7e7ff';
            $fontColor  = '#696cff';
            $color1     = 'blue';
        } elseif ($stat == 3) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $dtlsapprovercol, $refcolmn);
            $badgeClass = 'badgereview';
            $bgColor    = '#ffbe93';
            $fontColor  = '#a74402';
            $color1     = '#fc5603';
        }
        // ---------- /STATUS ----------

        // Stage Remark = last remark from history
        $stage_remark = '';
        $rmrow = rent_fetch_one($con, "SELECT COALESCE(NULLIF(`remark`, ''), `message`) AS remark FROM `rent_apprvl_stgs` WHERE `rent_req_id` = '" . mysqli_real_escape_string($con, $refid) . "' ORDER BY `id` DESC LIMIT 1");
        if ($rmrow) {
            $stage_remark = $rmrow->remark;
        }

        $owner = !empty($fetch->companynm) ? $fetch->companynm : (!empty($fetch->owner_name) ? $fetch->owner_name : 'Not Available');
        $created_txt = trim($dts . " " . $time);
        $view_link = '<a href="approve_vw_rent_aprvl.php?id=' . (int)$fetch->id . '" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i>View</a>';

        $output .= '<tr>';
        $output .= '<td class="text-center">' . $irrr . '</td>';
        $output .= '<td class="text-center">' . rent_e(!empty($fetch->organisation) ? $fetch->organisation : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . rent_e(!empty($fetch->req_no_rt) ? $fetch->req_no_rt : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . rent_e($created_txt !== '' ? $created_txt : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . rent_e(!empty($fetch->fullname) ? $fetch->fullname : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . rent_e(!empty($fetch->pname) ? $fetch->pname : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . rent_e(!empty($fetch->spname) ? $fetch->spname : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . rent_e(!empty($fetch->rent_type) ? $fetch->rent_type : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . rent_e(!empty($fetch->purpose) ? $fetch->purpose : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . rent_e($owner) . '</td>';
        $output .= '<td class="text-center">' . rent_e(!empty($fetch->rate) ? $fetch->rate : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . rent_e(!empty($fetch->mode) ? $fetch->mode : 'Not Available') . '</td>';
        $output .= '<td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>';
        $output .= '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
        $output .= '<td class="text-center">' . rent_e(!empty($stage_remark) ? $stage_remark : 'Not Available') . '</td>';
        $output .= '<td class="text-center">' . $view_link . '</td>';
        $output .= '</tr>';
        $irrr++;
    }
}
if ($output === '') {
    $output = '<tr align="center"><td colspan="16"><b style="color:red;">"No data found"</b></td></tr>';
}

/* ---------- pagination links ---------- */
$page_links = array();
$side_count = 1;
$p_from = max(1, $page - $side_count);
$p_to   = min($total_links, $page + $side_count);
if ($p_from > 2) {
    $page_links[] = 1;
    $page_links[] = 2;
    $page_links[] = '...';
} else {
    for ($i = 1; $i < $p_from; $i++) {
        $page_links[] = $i;
    }
}
for ($i = $p_from; $i <= $p_to; $i++) {
    $page_links[] = $i;
}
if ($p_to < $total_links - 2) {
    $page_links[] = '...';
    $page_links[] = $total_links - 1;
    $page_links[] = $total_links;
} else {
    for ($i = $p_to + 1; $i <= $total_links; $i++) {
        $page_links[] = $i;
    }
}

$start_entry = $total_data ? ($page - 1) * $limit + 1 : 0;
$end_entry   = min($start_entry + $limit - 1, $total_data);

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

echo json_encode(array(
    "tbl"    => $output,
    "pgHtml" => ($pageName == "PTI Apprv") ? '' : $output1,
    "modals" => $modals
));