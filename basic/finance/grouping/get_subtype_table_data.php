<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == "") {
    session_start();
}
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
} else if (isset($_SESSION['pgNum'])) {
    if ($_POST['start'] == 0) {
        $start = 0;
    } else {
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = $_SESSION['pgNum'];
    }
} else {
    $start = 0;
}
$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$subgrptyp_type = $_POST['subgrptyp_type'];
$pcount = $_POST['pcount'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['subgrptyp_type'] = $subgrptyp_type;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = mysqli_num_rows($statement);

$output = "";
$output1 = "";

if ($pageName == "mngsubtype") {
    $url = "finance/grouping/mngsubtype.php";
    $menuid = getMenuById($con, $url);
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->status;
            $accessBility_vprtl = $fetch->accessBility_vprtl;
            $stage_no = $fetch->stage_no;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "fin_grouping_subtype_hstry_dtls";
            $fieldname = "parent_id";
            $refid = $fetch->id;
            $refcolmn = "approve_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = [];
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            $approver_array[] = $employeeid;
            if ($stat == 0) {
                $status = 'Request Raised';
                //$color = 'color:orange';
            } else {
                $getfield = "remark";
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                //$color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {

                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'fin_grouping_subtype_hstry_dtls', 'parent_id', $fetch->id, $stat, 'created_by');
                $color1 = 'color:Green';
            }
            if ($subgrptyp_type == 'pending') {
                //$subtypid =  $fetch->id ;
                //$approval_count = mysqli_query($con, "SELECT id  FROM fin_grouping_subtype_hstry_dtls WHERE parent_id = '$subtypid' AND created_by = '$sessionid' AND approve_status IN ('99','1','2')");
                //if(mysqli_num_rows($approval_count) == 0){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)) {
                    $output .= '<tr>';
                    $output .= '<td class="text-center">' . $i . '</td>';
                    $output .= '<td class="text-center">ERPSUB_' . $refid . '</td>';
                    $output .= '<td class="text-center">' . (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available') . '</td>';
                    $output .= '<td class="text-center">';
                    $undgr = $fetch->undergrp;
                    $typnmid = $fetch->grptypnm;
                    if ($undgr == "Head") {
                        $hdqr = mysqli_query($con, "SELECT `id`, `headnm`, `created_by`, `created_on`, `status`, `stage_no` FROM `fin_grouping_head` WHERE `id`='$typnmid'");
                        if ($hdqr && mysqli_num_rows($hdqr) > 0) {
                            $fchhd = mysqli_fetch_object($hdqr);
                            $output .= $fchhd->headnm . " <strong style='color:red;'>($undgr)</strong>";
                        }
                    } elseif ($undgr == "Group") {
                        $grpqr = mysqli_query($con, "SELECT x.id,x.groupnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid, y.headnm FROM `fin_grouping_group` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`id`='$typnmid'");
                        if ($grpqr && mysqli_num_rows($grpqr) > 0) {
                            $fchgrp = mysqli_fetch_object($grpqr);
                            $output .= $fchgrp->groupnm . " <strong style='color:red;'>($undgr)</strong><br/>&#10149; " . $fchgrp->headnm . " <strong style='color:red;'>(Head)</strong>";
                        }
                    } elseif ($undgr == "Sub Group") {
                        $sbgrqr = mysqli_query($con, "SELECT x.id,x.subgrpnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid, g.groupnm, y.headnm FROM `fin_grouping_subgroup` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` WHERE x.`id`='$typnmid'");
                        if ($sbgrqr && mysqli_num_rows($sbgrqr) > 0) {
                            $fchsbgrp = mysqli_fetch_object($sbgrqr);
                            $output .= $fchsbgrp->subgrpnm . " <strong style='color:red;'>($undgr)</strong><br/>&#10149; " . $fchsbgrp->groupnm . " <strong style='color:red;'>(Group)</strong><br/>&nbsp; &#10149; " . $fchsbgrp->headnm . " <strong style='color:red;'>(Head)</strong>";
                        }
                    } elseif ($undgr == "Type") {
                        $typqr = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE x.`id`='$typnmid'");
                        if ($typqr && mysqli_num_rows($typqr) > 0) {
                            $fchtyp = mysqli_fetch_object($typqr);
                            $output .= $fchtyp->typenm . " <strong style='color:red;'>($undgr)</strong><br/>&#10149; " . $fchtyp->subgrpnm . " <strong style='color:red;'>(Sub Group)</strong><br/>&nbsp; &#10149; " . $fchtyp->groupnm . " <strong style='color:red;'>(Group)</strong><br/>&nbsp;&nbsp;&nbsp; &#10149; " . $fchtyp->headnm . "  <strong style='color:red;'>(Head)</strong>";
                        }
                    }
                    $output .= '</td>';
                    $output .= '<td class="text-center">';
                    $tblnm = $fetch->lnkwith;
                    $mstr_tbl_id = $fetch->mstr_tbl_id;
                    if ($tblnm != '') {
                        if ($tblnm != 'Indivisual') {
                            $prpsqr = mysqli_query($con, "SELECT `id`, `master_tbl_name`, `column_name`, `module_name`, `purpose_for`, `subtype_id` FROM `all_master_tables` WHERE `id`='$mstr_tbl_id'");
                            $fthprps = mysqli_fetch_object($prpsqr);
                            $output .= $fthprps->purpose_for;
                        } else {
                            $output .= $tblnm;
                        }
                    }
                    $output .= '</td>';
                    $output .= '<td class="text-center">' . (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available') . '</td>';
                    $output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
                    $output .= '<td class="text-center">';
                    if ($stat == '0') {
                        $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100; padding: 3px; display: inline-block; max-width: 100px; overflow: hidden; text-overflow: ellipsis;">' . $status . '</span>';
                    } elseif ($stat == '6') {
                        $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';
                    } elseif ($stat == '3') {
                        $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';
                    } elseif ($stat == '1') {
                        $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
                    } else {
                        $output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status .  '</span>';
                    }
                    $output .= '</td>';
                    $output .= '<td class="text-center"><font color="' . $color1 . '">' . (!empty($data) ? $data : 'Not Available') . '</font></td>';
                    // sreedhar Changed hear for the Vendor portal tds acess option on 31-01-2025
                    // $output .= '<td class="text-center">
                    //             <form method="post" action="tds_accessbilityForm.php">
                    //                 <input type="radio" name="option" value="1" onchange="this.form.submit();"' . ($accessBility_vprtl == '1' ? ' checked' : '') . '> Yes
                    //                 <input type="radio" name="option" value="0" onchange="this.form.submit();"' . ($accessBility_vprtl == '0' ? ' checked' : '') . '> No
                    //                 <input type="hidden" name="row_id" value="' . $fetch->id . '">
                    //             </form>
                    //         </td>';
                    $output .= '<td class="text-center">';
                    if (($fetch->status == '0' || $fetch->status == '3') && $fetch->created_by == $sessionid) {
                        $output .= '<a href="addsubtype.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>';
                    }
                    $output .= '<a href="vw_subtype.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
                    $output .= '</td></tr>';
                    $i++;
                }
                //}
            } else {
                $output .= '<tr>';
                $output .= '<td class="text-center">' . $i . '</td>';
                $output .= '<td class="text-center">ERPSUB_' . $refid . '</td>';
                $output .= '<td class="text-center">' . (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available') . '</td>';
                $output .= '<td class="text-center">';
                $undgr = $fetch->undergrp;
                $typnmid = $fetch->grptypnm;
                if ($undgr == "Head") {
                    $hdqr = mysqli_query($con, "SELECT `id`, `headnm`, `created_by`, `created_on`, `status`, `stage_no` FROM `fin_grouping_head` WHERE `id`='$typnmid'");
                    if ($hdqr && mysqli_num_rows($hdqr) > 0) {
                        $fchhd = mysqli_fetch_object($hdqr);
                        $output .= $fchhd->headnm . " <strong style='color:red;'>($undgr)</strong>";
                    }
                } elseif ($undgr == "Group") {
                    $grpqr = mysqli_query($con, "SELECT x.id,x.groupnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid, y.headnm FROM `fin_grouping_group` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`id`='$typnmid'");
                    if ($grpqr && mysqli_num_rows($grpqr) > 0) {
                        $fchgrp = mysqli_fetch_object($grpqr);
                        $output .= $fchgrp->groupnm . " <strong style='color:red;'>($undgr)</strong><br/>&#10149; " . $fchgrp->headnm . " <strong style='color:red;'>(Head)</strong>";
                    }
                } elseif ($undgr == "Sub Group") {
                    $sbgrqr = mysqli_query($con, "SELECT x.id,x.subgrpnm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid, g.groupnm, y.headnm FROM `fin_grouping_subgroup` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` WHERE x.`id`='$typnmid'");
                    if ($sbgrqr && mysqli_num_rows($sbgrqr) > 0) {
                        $fchsbgrp = mysqli_fetch_object($sbgrqr);
                        $output .= $fchsbgrp->subgrpnm . " <strong style='color:red;'>($undgr)</strong><br/>&#10149; " . $fchsbgrp->groupnm . " <strong style='color:red;'>(Group)</strong><br/>&nbsp; &#10149; " . $fchsbgrp->headnm . " <strong style='color:red;'>(Head)</strong>";
                    }
                } elseif ($undgr == "Type") {
                    $typqr = mysqli_query($con, "SELECT x.id,x.typenm,x.status,x.created_on,x.stage_no,x.created_by,x.headid,x.groupid,x.subgrpid,y.headnm,g.groupnm,s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE x.`id`='$typnmid'");
                    if ($typqr && mysqli_num_rows($typqr) > 0) {
                        $fchtyp = mysqli_fetch_object($typqr);
                        $output .= $fchtyp->typenm . " <strong style='color:red;'>($undgr)</strong><br/>&#10149; " . $fchtyp->subgrpnm . " <strong style='color:red;'>(Sub Group)</strong><br/>&nbsp; &#10149; " . $fchtyp->groupnm . " <strong style='color:red;'>(Group)</strong><br/>&nbsp;&nbsp;&nbsp; &#10149; " . $fchtyp->headnm . "  <strong style='color:red;'>(Head)</strong>";
                    }
                }
                $output .= '</td>';
                $output .= '<td class="text-center">';
                $tblnm = $fetch->lnkwith;
                $mstr_tbl_id = $fetch->mstr_tbl_id;
                if ($tblnm != '') {
                    if ($tblnm != 'Indivisual') {
                        $prpsqr = mysqli_query($con, "SELECT `id`, `master_tbl_name`, `column_name`, `module_name`, `purpose_for`, `subtype_id` FROM `all_master_tables` WHERE `id`='$mstr_tbl_id'");
                        $fthprps = mysqli_fetch_object($prpsqr);
                        $output .= $fthprps->purpose_for;
                    } else {
                        $output .= $tblnm;
                    }
                }
                $output .= '</td>';
                $output .= '<td class="text-center">' . (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available') . '</td>';
                $output .= '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
                $output .= '<td class="text-center">';
                if ($stat == '0') {
                    $output .= '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100; padding: 3px; display: inline-block; max-width: 100px; overflow: hidden; text-overflow: ellipsis;">' . $status . '</span>';
                } elseif ($stat == '6') {
                    $output .= '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100;">' . $status . '</span>';
                } elseif ($stat == '3') {
                    $output .= '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100;">' . $status . '</span>';
                } elseif ($stat == '1') {
                    $output .= '<span class="badgeapproved" style="--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100;">' . $status . '</span>';
                } else {
                    $output .= '<span class="badgereview" style="--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100;">' . $status .  '</span>';
                }
                $output .= '</td>';
                $output .= '<td class="text-center"><font color="' . $color1 . '">' . (!empty($data) ? $data : 'Not Available') . '</font></td>';
                // sreedhar Changed hear for the Vendor portal tds acess option on 31-01-2025
                // $output .= '<td class="text-center">
                //             <form method="post" action="tds_accessbilityForm.php">
                //                 <input type="radio" name="option" value="1" onchange="this.form.submit();"' . ($accessBility_vprtl == '1' ? ' checked' : '') . '> Yes
                //                 <input type="radio" name="option" value="0" onchange="this.form.submit();"' . ($accessBility_vprtl == '0' ? ' checked' : '') . '> No
                //                 <input type="hidden" name="row_id" value="' . $fetch->id . '">
                //             </form>
                //         </td>';
                $output .= '<td class="text-center">';
                if (($fetch->status == '0' || $fetch->status == '3') && $fetch->created_by == $sessionid) {
                    $output .= '<a href="addsubtype.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> <b>Edit</b></a>';
                }
                $output .= '<a href="vw_subtype.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> <b>View</b></a>';
                $output .= '</td></tr>';
                $i++;
            }
        }
        if ($i == 1 || $i == 0) {
            $output .= '<tr>';
            $output .= '<td class="text-center"  colspan="6"><b style="color:red;">No Record Found</b></td>';
            $output .= '</tr>';
        }
    } else {

        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="8"><b style="color:red;text-align:center">No Record Found</b></td>';
        $output .= '</tr>';
    }
}
//Pagination 
$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
$output1 .= '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
            <div class="pagination-container">
                <nav>
                    <ul class="pagination">';
$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
if ($total_links > 4) {
    if ($page < 5) {
        for ($count = 1; $count <= 5; $count++) {
            $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
    } else {
        $end_limit = $total_links - 5;
        if ($page > $end_limit) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $end_limit; $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - 1; $count <= $page + 1; $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        }
    }
} else {
    for ($count = 1; $count <= $total_links; $count++) {
        $page_array[] = $count;
    }
}
for ($count = 0; $count < count($page_array); $count++) {
    if ($page == $page_array[$count]) {
        $page_link .= '
                <li class="page-item active">
                <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
                </li>
                ';
        $previous_id = $page_array[$count] - 1;
        if ($previous_id > 0) {
            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
        } else {
            $previous_link = '
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Previous</a>
                    </li>
                    ';
        }
        $next_id = $page_array[$count] + 1;
        if ($next_id >= $total_links) {
            $next_link = '
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Next</a>
                    </li>
                        ';
        } else {
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
        }
    } else {
        if ($page_array[$count] == '...') {
            $page_link .= '
                    <li class="page-item disabled">
                        <a class="page-link" href="#">...</a>
                    </li>
                    ';
        } else {
            $page_link .= '
                    <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
                    ';
        }
    }
}
$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
                </nav>
            </div>
        </div>';
$response["tbl"] = $output;

//If any page you don't want to show pagination
if ($pageName == "PTI Apprv") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>