<?php
require_once('../../../auth.php');
require_once('../../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module  (LC processing)
# Page Name: LC Entry list . By Sreedhar Panigrahi
# About Page: This page is used for LC entry list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 12-02-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 12-02-2024
# Database Tables: 
//======================================================================================
if (session_id() == "") {
      session_start();
}

$query = $_POST['query'];
$limit = $_POST['limit'];
$pageName = $_POST['pageNam'];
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
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

$output = '';
$output1 = '';

if ($total_data > 0) {

      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {

            if ($fetch->aprv_status == '0') {
                  $status = 'Raised';
                  $color = 'color:brown';
                  $status_details = 'Pending With Samarendra Sangram Singh,Sailesh Dakua ';
            }

            if ($fetch->aprv_status == '1') {
                  $status = '1st Stage Approved';
                  $color = 'color:blue';
                  $status_details = 'Pending With PRABODHA KUMAR DASH,Gayatri Gochhayat ';
            }

            if ($fetch->aprv_status == '2') {
                  $status = '2nd Stage Approved';
                  $color = 'color:#07cb1e';
                  $status_details = 'Final Approved ';
            }

            if ($fetch->aprv_status == '3') {
                  $status = '1st Stage Recheck';
                  $color = 'color:green';
                  $status_details = 'Recheck ';
            }

            if ($fetch->aprv_status == '4') {
                  $status = '2nd Stage Recheck';
                  $color = 'color:#ff8100';
                  $status_details = 'Recheck ';
            }

            if ($fetch->aprv_status == '5') {
                  $status = '1st Stage Rejected';
                  $color = 'color:#ff8100';
                  $status_details = 'Rejected ';
            }

            if ($fetch->aprv_status == '6') {
                  $status = '2nd Stage Rejected';
                  $color = 'color:#ff8100';
                  $status_details = 'Rejected ';
            }

            if ($fetch->aprv_status == '7') {
                  $status = 'Raise to Cancel LC';
                  $color = 'color:#ff005e';
                  $status_details = 'Cancel ';
            }

            if ($fetch->aprv_status == '8') {
                  $status = '2nd Stage Cancelled';
                  $color = 'color:#ff005e';
                  $status_details = 'Cancel ';
                  
            }

            if ($fetch->status == '0') {
                  $showstatus = 'Closed';
                  $colorstatus = 'color:red';
            } else {
                  $showstatus = '';
                  $colorstatus = '';
            }

            $deptmntqry = mysqli_query($con, "SELECT DISTINCT x.id AS lc_limit_id, x.`orgid`, x.sanctionID, x.sanc_id_name, z.`org_id`, z.sanc_id, z.fin_inst_type, z.bank_nbfc_id 
            FROM `fin_lclimit` x
            LEFT JOIN `fin_loan_sanction` z ON (x.sanctionID=z.id AND x.orgid=z.org_id)
            WHERE x.`orgid`='" . $fetch->orgid . "' AND x.`id`='" . $fetch->issuebank . "' AND x.`status`='1' AND z.`status`='1' ORDER BY x.`id` DESC");
            $data = mysqli_fetch_object($deptmntqry);

            if ($data->fin_inst_type == 'NBFC/Others') {
                  $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $data->bank_nbfc_id . " AND `status`='1'");
                  $gtnbfc = mysqli_fetch_object($nbfcqr);

                  $bank_nbfc = $gtnbfc->nbfcname;
                  $bank_nbfc_id = $gtnbfc->id;
            }

            if ($data->fin_inst_type == 'Bank') {
                  $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $data->bank_nbfc_id);
                  $getbnkname = mysqli_fetch_object($bnknameqry);

                  $bank_nbfc = $getbnkname->bankname;
                  $bank_nbfc_id = $getbnkname->id;
            }

            //get account no.
            $lclimit_type = mysqli_query($con, "SELECT * FROM `lclimitentry_type`  WHERE `limits`='" . $fetch->limits_type . "' AND `fin_lclimit_id`='" . $fetch->issuebank . "' ");
            if ($lclimit_type->num_rows > 0) {
                  $row_lclimit_type = mysqli_fetch_object($lclimit_type);
                  // echo "<pre>";print_r($row_lclimit_type );

                  if ($row_lclimit_type->account_no != '') {
                        $account_no = $row_lclimit_type->account_no;
                  } else {
                        $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetch->orgid . "' AND id='" . $row_lclimit_type->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
                        $getbnk_acc = mysqli_fetch_object($bank_account);
                        $account_name = $getbnk_acc->accnm;
                        $account_no = $getbnk_acc->accntnum;

                        //echo "(".$account_name.")";
                  }
            }

            if (($fetch->created_by) == $sessionid) {
                  $edit_html = (($fetch->aprv_status == '0') || ($fetch->aprv_status == '3') || ($fetch->aprv_status == '4')) ? '<a href="lcentry.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
            } else {
                  $edit_html = '';
            }

            $amend_html = (($fetch->created_by) == $sessionid && ($fetch->aprv_status == '2')) ? '<a href="lcentryview.php?id=' . $fetch->id . '&amend=1" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Amend</b></a>' : '';

            if ($fetch->status == '1' && $fetch->aprv_status != '0' && $_POST['tab_type'] == 'cancel_pending_list') {
                  $cancel_html = ((in_array($_SESSION['ERP_SESS_ID'], $first_do_cancel) && $fetch->aprv_status != '7') || (in_array($_SESSION['ERP_SESS_ID'], $second_cancel_approve) && $fetch->aprv_status == '7')) ? '<a href="lcentryview.php?id=' . $fetch->id . '&cancel=1" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Cancel</b></a>' : '';
            } else {
                  $cancel_html = '';
            }




            $output .= '<tr>';
            $output .= '<td>' . $i . '</td>';
            $output .= '<td>' . $fetch->lcrno . '</td>';
            $output .= '<td>' . $fetch->lcnum . '</td>';
            $output .= '<td>' . $fetch->amnt . '</td>';
            $output .= '<td style="text-align:center">' . date('d-m-Y', strtotime($fetch->issudt)) . '</td>';
            $output .= '<td>' . date('d-m-Y', strtotime($fetch->lstshipmntdt)) . '</td>';
            $output .= '<td>' . $fetch->exprdt . '</td>';
            $output .= '<td>' . $fetch->cday . '</td>';
            $output .= '<td>' . $bank_nbfc . '</td>';
            $output .= '<td>' . $account_no . '</td>';
            $output .= '<td>' . ucwords(strtolower($fetch->supplier_name)) . '</td>';
            $output .= '<td>' . $fetch->fullname . '</td>';
            $output .= '<td style="text-align:center">' . '<span style=' . $color . '><b>' . $status . '</b><br><b style=' . $colorstatus . '>' . $showstatus . '</b></span>' . '</td>';
            $output .= '<td style="text-align:center">' . '<span style=' . $color . '><b>' . $status_details . '</b></span>' . '</td>';
            $output .= '<td style="text-align:center">' . '<a href="../lcentryview.php?id=' . $fetch->id . '&pndpg=pndpg" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>' . $amend_html . '</td>';
            $output .= '</tr>';




            $i++;
      }
} else {
      $output .= '<tr align="center"><td colspan="14"><b style="color:red;">" No data was found. Please try your request again ! please check it again "</b></td></tr>';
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
$sr_flink = '';
$sa_llink = '';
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
                  $sr_flink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1)">First</a></li>';
                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                  $sr_flink = '<li class="page-item disabled"> <a class="page-link" href="#">First</a></li>';
                  $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            }
            $next_id = $page_array[$count] + 1;
            
            if ($next_id >= $total_links) {
                  $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                  $sa_llink = '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
            } else {
                  $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'. $page_array[$count].'" onClick="navPage('.$page_array[$count].')">Last</a></li>';
                  $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
      } else {
            if ($page_array[$count] == '...') {
                  $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
            } else {
                  $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'. $page_array[$count].'" onClick="navPage('.$page_array[$count].')">Last</a></li>';
                  $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
      }
}
$output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
$output1 .= '</ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;
$response["pgHtml"] = $output1;
echo json_encode($response);
