<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL paymnet request. By Sreedhar Panigrahi
# About Page: This page is used for All payment request php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Database Tables: pfr,pfr_details,pfr_history,fin_payment_request_other
//======================================================================================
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
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";


if ($pageName == "al") {
    if ($total_data > 0) {
        $url = "finance/pfr/pfrapproval.php";
        $menuid = getMenuById($con, $url);
        $sl = $start;
        $sl = $sl + 1;

        while ($row = mysqli_fetch_assoc($statement)) {
            $is_sub = $row['is_sub'];
            $pay_request_id = $row['pay_request_id'];
            $payreq_dt = $row['payreq_dt'];
            $org_id = $row['organisation_id'];
            $orgn_name = $row['organisation']; //$db->ShowNamefromid("organisation", "prj_organisation", "id='$org_id'");
            $prjid = $row['prjid'];
            $project_name = $row['projectName']; //$db->ShowNamefromid("pname", "prj_project", "id='$prjid'");
            $subprj_id = $row['subprj_id'];
            $sub_prj_name = $row['spname']; 
            $payreq_amt = $row['reqst_amt'];
            $pfr_comp_time = $row['pfr_comp_time'];
            if ($pfr_comp_time != '') {
                $pfr_comp_time = date('d-m-Y', strtotime($pfr_comp_time));
            } else $pfr_comp_time = "Not Available";
            $payreq_by_id = $row['payreq_by_id'];
            $payreq_by_name = $row['creator'];
            $res_person_id = $row['res_person'];
            $res_person_name = $row['responsiblePerson'];
            

            $otherid = $row['OtherTabId'];
            $pr_num = $row['oreqnum'];
            $status = $row['apv_status'];
            $stage_no = $row['current_aprvl_stage'];
            if ($status == "") {
                $status = 101;
            } else if ($status == 6) {
                $invno = $cinvno;
            }
            $pfr_id = $row['pfrid'];

            $deptid = getdeptid($con, $res_person_id);

            if ($status == 0 || $status == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $status, '', '', $deptid, '', $res_person_id,'');
            } else if ($status == 101) {
                $data = ' Details not Submittid ';
            } else {
                $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $status, 'created_by','act_status');
            }
            $stname =  getstatus($con, 'pfr_history', 'pfr_id', $pfr_id, 'remarks','act_status');

            $SpStatusFun  = getStsandStsdtlsStyle($status);
            $ststyle = $SpStatusFun['ststyle'];
            $stsbatch = $SpStatusFun['stsbatch'];
            $detststyle = $SpStatusFun['detststyle'];


            $output .= '<tr >';
            $output .= '<td>' . $sl . '</td>';
            // $output .= '<td>' .  $pay_request_id  . '</td>';
            $output .= '<td>' .  $orgn_name . '</td>';
            $output .= '<td>' . $project_name  . '</td>';
            $output .= '<td>' . $sub_prj_name  . '</td>';
            $output .= '<td>' .  $pr_num  . '</td>';
            $output .= '<td>' . date('d-m-Y', strtotime($payreq_dt))  . '</td>';
            $output .= '<td>' . $payreq_amt  . '</td>';
            $output .= '<td>';
            if ($asignamnt = $row['total_amnt']) {
                $output .= $asignamnt;
            } else {
                $output .= '0.00';
            }

            $output .= '</td>';
            $output .= '<td>' . $pfr_comp_time  . '</td>';
            $output .= '<td>' .  $payreq_by_name  . '</td>';
            $output .= '<td>' .  $res_person_name  . '</td>';
            $output .= '<td class="text-center fw-bold" style="text-align: center; vertical-align: middle;"><span class="' . $stsbatch . ' ' . $ststyle . '" style="width:100%;">'  . $stname . '</span> </td>';
            $output .= '<td class="text-center ' . $detststyle . '">' . $data . '</td>';
            $output .= '<td style="text-align: center; vertical-align: middle; width:150px">
                        <a class="btn btn-primary btn-xs mr-1" style="font-weight: 600;" href="update_pfr_details.php?id=' . $otherid . '&prv=lst1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i> View </a>';
            
            if ( ($status != '1' && $status != '0' && $status != '2' && $status != '4' || ($is_sub == null))) {
                $output .= '<button type="button" class="btn btn-danger btn-xs" style="font-weight: 600;" data-toggle="modal" data-target="#ReAssignModal" onclick="getReassignDet('.$otherid.','.$pfr_id.')"> Re-Assign </button>';
                // $output .= '<button type="button" class="btn btn-danger btn-xs" style="font-weight: 600;" data-toggle="modal" data-target="#ReAssignModal" > Re-Assign </button>';
            }
            $output .= '</td>';
            $output .= '</tr>';
            $sl++; // Increment $sl for the next iteration
        }
    } else {
        $output .= '<tr align="center"><td colspan="13" ><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
    }
}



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
$response["pgHtml"] = $output1;

echo json_encode($response);
