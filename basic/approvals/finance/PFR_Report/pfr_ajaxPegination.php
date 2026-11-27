<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$query = $_POST['query'];
$limit = $_POST['limit'];
$pageName = $_POST['caltype'];
$page = 1;
$start = 0;

if (isset($_POST['page']) && $_POST['page'] > 1) {
    $page = $_POST['page'];
    $start = (($page - 1) * $limit);
} else if (isset($_POST['start']) && $_POST['start'] == 0) {
    $start = 0;
    $page = 1;
} else if (isset($_SESSION['pgNum'])) {
    $page = $_SESSION['pgNum'];
    if ($page == 1) {
        $start = 0;
    } else {
        $start = (($page - 1) * $limit);
    }
}

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$UrlNo = $_POST['URL'];

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);

$output = '';
$output1 = '';

$dateFormat = getdateformat($con);

if ($pageName == "Appendingpfr") {
    $url = "finance/pfr/pfrapproval.php";
    $menuid = getMenuById($con, $url);
    $table = "pfr_history";
    $fieldname = "pfr_id";
    $refcolmn = "act_status";
    $getfield = "remarks";
    if ($total_data > 0) {
        $FinalDataArray = [];
        $statement = mysqli_query($con, $query);
        while ($fetch = mysqli_fetch_object($statement)) {
            $approver_array = [];
            $pfr_id = $fetch->pfrid;
            $res_person_id = $fetch->res_person;
            $stageNo = $fetch->current_aprvl_stage;
            $stat = $fetch->apv_status;
            $prjid = $fetch->prjid;
            $subprj_id = $fetch->subprj_id;
            $total_amnt = $fetch->amnt_asign;
            $Asigntotal_amnt = $fetch->total_amnt;

            $deptid = getdeptid($con, $res_person_id);


            $approversId = getapprover($con, $menuid, $stageNo, $stat, $prjid, $subprj_id, $deptid, $total_amnt, $res_person_id);
            $approver_array[] = $approversId;

            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {

                $organisation = $fetch->organisation;
                $pname = $fetch->pname;
                $spname = $fetch->spname;
                $payreq_dt = $fetch->payreq_dt;
                $payreq_dt = date($dateFormat, strtotime($payreq_dt));
                $pfr_comp_time = $fetch->pfr_comp_time;
                $pfr_comp_time = date($dateFormat, strtotime($pfr_comp_time));
                $otherid = $fetch->otherid;
                $rqstperson = $fetch->rqstperson;
                $res_person_name = $fetch->resperson_fullname;
                $refid = $pfr_id;

                switch ($stat) {
                    case 0:
                    case 2:
                        $data = payliststatuswith($con, $menuid, $stageNo, $stat, '', '', $deptid, '', $res_person_id);
                        break;
                    default:
                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, 'created_by');
                        break;
                }
                $st_style = '';
                $stg_cl = '';
                switch ($stat) {
                    case '0':
                        $status = 'Raised';
                        $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                        $stg_cl .= 'color:#cf8e09';
                        break;

                    default:
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                        $stg_cl .= 'color:#696cff';
                }

                $dataArry = array(
                    'organisation' => $organisation,
                    'pname' => $pname,
                    'spname' => $spname,
                    'payreq_dt' => $payreq_dt,
                    'total_amnt' => $total_amnt,
                    'Asigntotal_amnt' => $Asigntotal_amnt,
                    'pfr_comp_time' => $pfr_comp_time,
                    'rqstperson' => $rqstperson,
                    'res_person_name' => $res_person_name,
                    'st_style' => $st_style,
                    'status' => $status,
                    'stg_cl' => $stg_cl,
                    'data' => $data,
                    'otherid' => $otherid
                );
                $FinalDataArray[] = $dataArry;
            }
        }

        $total_data = count($FinalDataArray);
        $irrr = ($start + 1);
        for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
            $subArray = $FinalDataArray[$i];

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $irrr . '</td>';
            $output .= '<td class="text-center">' . $subArray['organisation'] . '</td>';
            $output .= '<td class="text-center">' . $subArray['pname'] . '</td>';
            $output .= '<td class="text-center">' . $subArray['spname'] . '</td>';
            $output .= '<td class="text-right">&#8377 ' . $subArray['total_amnt'] . '</td>';
            $output .= '<td class="text-right">&#8377 ' . $subArray['Asigntotal_amnt'] . '</td>';
            $output .= '<td class="text-center">' . $subArray['rqstperson'] . '</td>';
            $output .= '<td class="text-center">' . $subArray['res_person_name'] . '</td>';
            $output .= '<td class="text-center">' . $subArray['pfr_comp_time'] . '</td>';

            $output .= '<td class="text-center fw-bold"><span class="badgepending" style="' . $subArray['st_style'] . '">'  . $subArray['status'] . '</span></td>';
            $output .= '<td><span style="' . $subArray['stg_cl'] . '"><b>' . $subArray['data'] . '</b></span></td>';
            $output .= '<td><a href="' . SITE_URL . '/basic/finance/pfr/appv_pfr_report.php?id=' . $subArray['otherid'] . '&prv=lst'. $UrlNo .'" onclick="storeCurrentPageURL()"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a></td>';
            $output .= '</tr>';
            $irrr++;
        }
        if (empty($FinalDataArray)) {
            $output .= '<tr align="center"><td colspan="9"><b style="color:red;">" There is no data available at this time For you. Please try again later  !! "</b></td></tr>';
        }
    } else {
        $output .= '<tr align="center"><td colspan="9"><b style="color:red;">" There is no Pending data available for approve at this time . Please try again later  !! "</b></td></tr>';
    }
} else if ($pageName == "Mypn") {
    $url = "finance/pfr/pfrapproval.php";
    $menuid = getMenuById($con, $url);
    $table = "pfr_history";
    $fieldname = "pfr_id";
    $refcolmn = "act_status";
    $getfield = "remarks";
    $irrr = ($start + 1);
    if ($total_data > 0) {
        while ($fetch = mysqli_fetch_object($statement)) {
            $approver_array = [];
            $pfr_id = $fetch->pfrid;
            $res_person_id = $fetch->res_person;
            $stageNo = $fetch->current_aprvl_stage;
            $stat = $fetch->apv_status;
            $prjid = $fetch->prjid;
            $subprj_id = $fetch->subprj_id;
            $total_amnt = $fetch->amnt_asign;
            $Asigntotal_amnt = $fetch->total_amnt;
            $is_sub = $fetch->is_sub;

            $deptid = getdeptid($con, $res_person_id);

            $organisation = $fetch->organisation;
            $pname = $fetch->pname;
            $spname = $fetch->spname;
            $payreq_dt = $fetch->payreq_dt;
            $payreq_dt = date($dateFormat, strtotime($payreq_dt));
            $pfr_comp_time = $fetch->pfr_comp_time;
            $pfr_comp_time = date($dateFormat, strtotime($pfr_comp_time));
            $otherid = $fetch->otherid;
            $rqstperson = $fetch->rqstperson;
            $res_person_name = $fetch->resperson_fullname;

            if ($stat == "") {
                $stat = 101;
            }
            $pfr_id = $row['pfrid'];

            $deptid = getdeptid($con, $res_person_id);

            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $res_person_id);
            } else if ($stat == 101) {
                $data = ' Details not Submittid ';
            } else {
                $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $stat, 'created_by');
            }
            $status =  getstatus($con, 'pfr_history', 'pfr_id', $pfr_id, 'remarks', 'act_status');

            $SpStatusFun  = getStsandStsdtlsStyle($stat);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $irrr . '</td>';
            $output .= '<td class="text-center">' . $organisation . '</td>';
            $output .= '<td class="text-center">' . $pname . '</td>';
            $output .= '<td class="text-center">' . $spname . '</td>';
            $output .= '<td class="text-right">&#8377 ' . $total_amnt . '</td>';
            $output .= '<td class="text-right">&#8377 ' . $Asigntotal_amnt . '</td>';
            $output .= '<td class="text-center">' . $rqstperson . '</td>';
            $output .= '<td class="text-center">' . $res_person_name . '</td>';
            $output .= '<td class="text-center">' . $pfr_comp_time . '</td>';

            $output .= '<td class="text-center fw-bold"><span class="' . $stsbatch . ' ' . $ststyle . '" style="width:100%">'  . $status . '</span> </td>';
            $output .= '<td class="text-center ' . $detststyle . ' ' . $ststyle . '">' . $data . '</td>';

            $output .= '<td style="text-align: center; vertical-align: middle; width:150px">
            <a class="btn btn-success btn-xs " href="' . SITE_URL . '/basic/finance/pfr/update_pfr_details.php?id=' . $otherid . '&prv=lst'. $UrlNo .'" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> View</a>';

            if ($sessionid == $res_person_id && ($stat == '6' || $stat == '3' || $is_sub == null) && $Asigntotal_amnt >0) {
                $output .= '<a class="btn btn-danger btn-xs ml-1" style="font-weight: 600;" href="' . SITE_URL . '/basic/finance/pfr/edit_pfr_update.php?id=' . $otherid . '&prv=lst'. $UrlNo .'" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> Edit </a>';
            }
            $output .= '</td>';


            $output .= '</tr>';
            $irrr++;
        }
    } else {
        $output .= '<tr align="center"><td colspan="9"><b style="color:red;">" There is no data available at this time. Please try again later !! "</b></td></tr>';
    }
}


$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination p-0 m-0
            ">';

$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
$range = 2; // Number of pages to show before and after the current page

if ($total_links > ($range * 2)) {
    if ($page < $range + 1) {
        for ($count = 1; $count <= ($range * 2); $count++) {
            $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
    } else {
        $end_limit = $total_links - $range;
        if ($page > $end_limit) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - $range; $count <= $page + $range; $count++) {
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
$response["pgHtml"] = $output1;
echo json_encode($response);
