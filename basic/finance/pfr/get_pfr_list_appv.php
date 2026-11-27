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
# Database Tables: 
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
$UrlNo = $_POST['URL'];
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
$subprj_id = '';

if ($pageName == "pn") {
      if ($total_data > 0) {
            $url = "finance/pfr/pfrapproval.php";
            $menuid = getMenuById($con, $url);

            $i = $start + 1;
            $sReeAry = array();
            $statement = mysqli_query($con, $query);
            while ($fetchp = mysqli_fetch_object($statement)) {
                  $approverarray = [];
                  $pfr_id = $fetchp->pfrid;
                  $otherid = $fetchp->otherid;
                  $organisation = $fetchp->organisation;
                  $pname = $fetchp->pname;
                  $prjid = $fetchp->prjid;
                  $spname = $fetchp->spname;
                  $subprj_id = $fetchp->subprj_id;
                  $payreq_dt = $fetchp->payreq_dt;
                  $payreq_amt = $fetchp->payreq_amt;
                  $total_amnt = $fetchp->total_amnt;
                  $pfr_comp_time = $fetchp->pfr_comp_time;
                  $rqstperson = $fetchp->rqstperson;
                  $res_person_id = $fetchp->res_person;
                  $stage_no = $fetchp->current_aprvl_stage;
                  $status = $fetchp->apv_status;
                  $pfr_comp_time = date('d-m-Y', strtotime($pfr_comp_time));
                  $payreq_dt = date('d-m-Y', strtotime($payreq_dt));

                  if ($res_person_id != '') {
                        $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$res_person_id'");
                        $row2 = mysqli_fetch_assoc($squery);
                        $res_person_name = $row2['fullname'];
                  }

                  $deptid = getdeptid($con, $res_person_id);

                  $approver = getapprover($con, $menuid, $stage_no, $status, $prjid, $subprj_id, $deptid, $total_amnt, $res_person_id);
                  if (strpos($approver, ',') !== false) {
                        $approverarray = array_map('trim', explode(',', $approver));
                  } else {
                        $approverarray = array(trim($approver));
                  }
                  if (in_array($sessionid, $approverarray)) {
                        if ($status == 0 || $status == 2) {
                              $data = payliststatuswith($con, $menuid, $stage_no, $status, '', '', $deptid, '', $res_person_id);
                        } else if ($status == 101) {
                              $data = ' Details not Submittid ';
                        } else {
                              $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $status, 'created_by','act_status');
                        }
                        $stname =  getstatus($con, 'pfr_history', 'pfr_id', $pfr_id, 'remarks', 'act_status');

                        $SpStatusFun  = getStsandStsdtlsStyle($status);
                        $ststyle = $SpStatusFun['ststyle'];
                        $stsbatch = $SpStatusFun['stsbatch'];
                        $detststyle = $SpStatusFun['detststyle'];


                        $sPaRy = array(
                              'sl' => $i,
                              'organisation' => $organisation,
                              'pname' => $pname,
                              'spname' => $spname,
                              'payreq_dt' => $payreq_dt,
                              'payreq_amt' => $payreq_amt,
                              'total_amnt' => $total_amnt,
                              'pfr_comp_time' => $pfr_comp_time,
                              'rqstperson' => $rqstperson,
                              'res_person_name' => $res_person_name,
                              'ststyle' => $ststyle,
                              'stsbatch' => $stsbatch,
                              'detststyle' => $detststyle,
                              'data' => $data,
                              'stname' => $stname,
                              'otherid' => $otherid
                        );
                        $sReeAry[] = $sPaRy;
                  }
                  $i++;
            }
            $total_data = count($sReeAry);
            $irrr = ($start + 1);
            for ($i = $start; $i < min($start + $limit, $total_data); $i++) {
                  $SrE = $sReeAry[$i];

                  $output .= '<tr>';
                  $output .= '<td class="text-center">' . $irrr . '</td>';
                  $output .= '<td class="text-center">' . $SrE['organisation'] . '</td>';
                  $output .= '<td class="text-center">' . $pname . '</td>';
                  $output .= '<td>' . $SrE['spname'] . '</td>';
                  $output .= '<td>' . $SrE['payreq_dt'] . '</td>';
                  $output .= '<td>' . $SrE['payreq_amt'] . '</td>';
                  $output .= '<td>' . $SrE['total_amnt'] . '</td>';
                  $output .= '<td class="text-center">' . $SrE['pfr_comp_time'] . '</td>';
                  $output .= '<td class="text-center">' . $SrE['rqstperson'] . '</td>';
                  $output .= '<td class="text-center">' . $SrE['res_person_name'] . '</td>';
                  $output .= '<td class="text-center fw-bold"><span class="' . $SrE['stsbatch'] . ' ' . $SrE['ststyle'] . '" style="width:100%">'  . $SrE['stname'] . '</span> </td>';
                  $output .= '<td class="text-center ' . $SrE['detststyle'] . '">' . $SrE['data'] . '</td>';
                  $output .= '<td class="text-center">';

                  $output .= '<a href="appv_pfr_report.php?id=' . $SrE['otherid'] . '&prv=lst'. $UrlNo .'" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i>View</a>';

                  $output .= '</td>';
                  $output .= '</tr>';
                  $irrr++;
            }
            if (count($sReeAry) == '') {
                  $output .= '<tr align="center"><td colspan="13" ><b style="color:red;">" There is no data available at this time. Please try again later !! "</b></td></tr>';
            }
      } else {
            $output .= '<tr align="center"><td colspan="13" ><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
      }
} else {
      if ($total_data > 0) {
            $url = "finance/pfr/pfrapproval.php";
            $menuid = getMenuById($con, $url);
            $i = $start + 1;
            while ($fetchp = mysqli_fetch_object($statement)) {
                  $pfr_id = $fetchp->pfrid;
                  $otherid = $fetchp->otherid;
                  $organisation = $fetchp->organisation;
                  $pname = $fetchp->pname;
                  $prjid = $fetchp->prjid;
                  $spname = $fetchp->spname;
                  $subprj_id = $fetchp->subprj_id;
                  $payreq_dt = $fetchp->payreq_dt;
                  $payreq_amt = $fetchp->payreq_amt;
                  $total_amnt = $fetchp->total_amnt;
                  $pfr_comp_time = $fetchp->pfr_comp_time;
                  $rqstperson = $fetchp->rqstperson;
                  $res_person_id = $fetchp->res_person;
                  $stage_no = $fetchp->current_aprvl_stage;
                  $status = $fetchp->apv_status;
                  $pfr_comp_time = date('d-m-Y', strtotime($pfr_comp_time));
                  $payreq_dt = date('d-m-Y', strtotime($payreq_dt));

                  if ($res_person_id != '') {
                        $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$res_person_id'");
                        $row2 = mysqli_fetch_assoc($squery);
                        $res_person_name = $row2['fullname'];
                  }

                  $deptid = getdeptid($con, $res_person_id);



                  if ($status == 0 || $status == 2) {
                        $data = payliststatuswith($con, $menuid, $stage_no, $status, '', '', $deptid, '', $res_person_id);
                  } else if ($status == 101) {
                        $data = ' Details not Submittid ';
                  } else {
                        $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $status, 'created_by','act_status');
                  }
                  $stname =  getstatus($con, 'pfr_history', 'pfr_id', $pfr_id, 'remarks', 'act_status');

                  $SpStatusFun  = getStsandStsdtlsStyle($status);
                  $ststyle = $SpStatusFun['ststyle'];
                  $stsbatch = $SpStatusFun['stsbatch'];
                  $detststyle = $SpStatusFun['detststyle'];


                  $output .= '<tr>';
                  $output .= '<td class="text-center">' . $i . '</td>';
                  $output .= '<td class="text-center">' . $organisation . '</td>';
                  $output .= '<td class="text-center">' . $pname . '</td>';
                  $output .= '<td>' . $spname . '</td>';
                  $output .= '<td>' . $payreq_dt . '</td>';
                  $output .= '<td>' . $payreq_amt . '</td>';
                  $output .= '<td>' . $total_amnt . '</td>';
                  $output .= '<td class="text-center">' . $pfr_comp_time . '</td>';
                  $output .= '<td class="text-center">' . $rqstperson . '</td>';
                  $output .= '<td class="text-center">' . $res_person_name . '</td>';
                  $output .= '<td class="text-center fw-bold"><span class="' . $stsbatch . ' ' . $ststyle . '" style="width:100%">'  . $stname . '</span> </td>';
                  $output .= '<td class="text-center ' . $detststyle . '">' . $data . '</td>';
                  $output .= '<td class="text-center">';

                  $output .= '<a href="appv_pfr_report.php?id=' . $otherid . '&prv=lst'. $UrlNo .'" class="btn btn-success btn-xs mb-1" onclick="storeCurrentPageURL()"><i class="fa-solid fa-eye"></i>View</a>';

                  $output .= '</td>';
                  $output .= '</tr>';
                  $i++;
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
