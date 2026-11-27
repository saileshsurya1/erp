<?php
require_once('../../auth.php');
require_once('../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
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

        if ($fetch->fin_inst_type == 'NBFC/Others') {
            $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $fetch->bank_nbfc_id . " AND `status`='1'");
            $gtnbfc = mysqli_fetch_object($nbfcqr);
            $institutename = $gtnbfc->nbfcname;
        }

        if ($fetch->fin_inst_type == 'Bank') {
            $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $fetch->bank_nbfc_id);
            $getbnkname = mysqli_fetch_object($bnknameqry);
            $institutename = $getbnkname->bankname;
        }

        if ($fetch->account_no != '') {
            $account_no = $fetch->account_no;
        } else {
            $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetch->orgid . "' AND id='" . $fetch->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
            $getbnk_acc = mysqli_fetch_object($bank_account);
            $account_name = $getbnk_acc->accnm;
            $account_no = $getbnk_acc->accntnum . "(" . $account_name . ")";
        }

        if ($fetch->id != '') {
            $payment_assgn = mysqli_query($con, "SELECT lcasgnid, paid_status, IFNULL(NULLIF(TRIM(payment_id), ''), 0) AS payment_id FROM fin_lcasgn_dtls WHERE lcasgnid = '" . $fetch->id . "'");
            $getaccnt_sts = mysqli_fetch_object($payment_assgn);
            $paid_value = $getaccnt_sts->paid_status;
            $payment_id = $getaccnt_sts->payment_id;
            $lcasgn_id = $getaccnt_sts->lcasgnid;

            if ($paid_value == '0') {
                $paidstatus = "Not Paid";
            } else {
                $paidstatus = "Paid";
            }

            if ($payment_id == '0') {
                $paymnt_aasign = "Payment Assignment Pending";
            } else {
                $paymnt_aasign = "Payment Assigned";
            }

            $fetch_LCEdata = mysqli_query($con, "SELECT lcrreqnum FROM fin_lce WHERE id = '$fetch->lcnumid'");
            $getLceData = mysqli_fetch_object($fetch_LCEdata);
            $lc_req_id = $getLceData->lcrreqnum;

            $fetch_LCdisc = mysqli_query($con, "SELECT b.lcd_uniqueId FROM fin_lc_discunt b  WHERE b.lc_no_id = '$fetch->lcnumid'");
            $getLcDisc = mysqli_fetch_object($fetch_LCdisc);

            $lc_discount = (!empty($getLcDisc->lcd_uniqueId)) ? $getLcDisc->lcd_uniqueId : "Not Available";


            $fetchLCR = mysqli_query($con, "SELECT id,lcrno FROM fin_lcr WHERE id = '$lc_req_id'");
            $getLCR = mysqli_fetch_object($fetchLCR);
            $lc_req = (!empty($getLCR->lcrno)) ? $getLCR->lcrno : "Not Available";
        } else {
            $paymnt_aasign = "Payment Assignment Pending";
            $paidstatus = "Not Paid";
            $lc_discount = "Not Available";
            $lc_req = "Not Available";
        }

        if ($fetch->aprv_status == '0') {
            $status = 'Raised';
            $color = 'color:brown';
            $status_details = "Pending With Samarendra Sangram Singh";
        }

        if ($fetch->aprv_status == '1') {
            $status = '1st Stage Approved';
            $color = 'color:blue';
            $status_details = "Pending With PRABODHA KUMAR DASH";
        }

        if ($fetch->aprv_status == '2') {
            $status = '2nd Stage Approved';
            $color = 'color:#6e00ff';
            $status_details = "Final Approved";
        }

        if ($fetch->aprv_status == '3') {
            $status = '1st Stage Recheck';
            $color = 'color:green';
            $status_details = "Recheck";
        }

        if ($fetch->aprv_status == '4') {
            $status = '2nd Stage Recheck';
            $color = 'color:#ff8100';
            $status_details = "Recheck";
        }

        if ($fetch->aprv_status == '5') {
            $status = '1st Stage Cancel';
            $color = 'color:#ff8100';
            $status_details = "Cancel";
        }

        if ($fetch->aprv_status == '6') {
            $status = '2nd Stage Cancel';
            $color = 'color:#ff8100';
            $status_details = "Cancel";
        }

        if ($fetch->do_exp >= $today_date) {
            $show = "<br><b style='color:blue;'>(Live Loan Limit)</b>";
        } else {
            $show = "<br><b style='color:red;'>(Expired Loan Limit)</b>";
        }

        if (($fetch->created_by) == $sessionid) {
            $edit_html = (($fetch->aprv_status == '0') || ($fetch->aprv_status == '3') || ($fetch->aprv_status == '4')) ? '<a href="lcasgnentry.php?lcnumid=' . $fetch->lcnumid . '&id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
        } else {
            $edit_html = '';
        }

        $output .= '<tr>';
        $output .= '<td>' . $i . '</td>';
        $output .= '<td>' . $lc_req . '</td>';
        $output .= '<td>' . $fetch->lcnum . '</td>';
        $output .= '<td>' . $lc_discount . '</td>';
        $output .= '<td>' . $fetch->organisation . '</td>';
        $output .= '<td class="text-center">' . $fetch->limits_type . '</td>';
        $output .= '<td style="text-align:center">' . $institutename . '</td>';
        $output .= '<td>' . $account_no . '</td>';
        $output .= '<td>' . ucwords(strtolower($fetch->supplier_name)) . '</td>';
        $output .= '<td class="text-center">' . $fetch->sanc_id_name . $show . '</td>';
        $output .= '<td>' . $paymnt_aasign . '</td>';
        $output .= '<td>' . $paidstatus . '</td>';
        $output .= '<td style="text-align:center">' . '<span style=' . $color . '><b>' . $status . '</b></span>' . '</td>';
        $output .= '<td style="text-align:center">' . '<span style=' . $color . '><b>' . $status_details . '</b></span>' . '</td>';
        // $output .= '<td class="text-center">' . $fetch->fullname . '</td>';
        $output .= '<td style="text-align:center">' . '<a href="lcasgnview.php?lcnumid=' . $fetch->lcnumid . '&id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-success btn-xs mb-0 mr-1"><i class="fa-solid fa-eye"></i>View</a>' . $edit_html . '</td>';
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
            $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
        }
    } else {
        if ($page_array[$count] == '...') {
            $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
        } else {
            $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">Last</a></li>';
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
