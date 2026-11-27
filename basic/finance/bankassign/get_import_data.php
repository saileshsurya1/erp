<?php
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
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
$pg_type = $_POST['pg_type'];

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$_SESSION['pg_type'] = $pg_type;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);

$total_filter_data = mysqli_num_rows($statement);

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $returnfld = "Not Available";

    $sqlqry = mysqli_query($con, "SELECT $scrchfld FROM $table WHERE $tblcndtion='$srchcndtn'");

    if ($sqlqry && mysqli_num_rows($sqlqry) > 0) {
        $fetchs = mysqli_fetch_object($sqlqry);

        if (!empty($fetchs->$scrchfld)) {
            $returnfld = $fetchs->$scrchfld;
        }
    }

    return $returnfld;
}

function showValue($value)
{
    return (isset($value) && trim((string)$value) !== '')
        ? $value
        : 'Not Available';
}

$output = "";
$output1 = "";
if ($pageName == "importbnk") {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $bankdetails = mysqli_query($con, "SELECT `nickname`,`bnkname` As aliasname from `fin_bank` where id ='" . $fetch->bnkname . "'");
            $bankdtls = mysqli_fetch_object($bankdetails);
            $banknamdetails = mysqli_query($con, "SELECT `bankname` from `fin_bankname` where id ='" . $bankdtls->nickname . "'");
            $banknamdtls = mysqli_fetch_object($banknamdetails);
            $createdetails = mysqli_query($con, "SELECT `fullname` from `mstr_emp` where id ='" . $fetch->created_by . "'");
            $createdtls = mysqli_fetch_object($createdetails);

            $preview_id = $fetch->preview_id;
            $uploadbankacc_id = getDtls($con, 'bnkacc_id', 'fin_statement_preview', 'id', $preview_id) ?: '';
            $uploadbankacc_name = getDtls($con, 'accntnum', 'fin_bankaccount', 'id', $uploadbankacc_id) ?: 'Not Available';

            if ($fetch->pay_approval_stat == '0' && $fetch->pr_num == '') {
                $status = "Initial Stage";
                $assignstatus = "Pending For Assign";
                $pendingwith = "Pending With Sasmita And Deepak";
                $color = 'Red';
            } elseif ($fetch->pay_approval_stat == '0' && $fetch->pr_num != '') {
                $assignstatus = "Auto Assiged";
                $pendingwith = "Pending With Sasmita And Deepak";
                $color = 'Red';
            } elseif ($fetch->pay_approval_stat == '1') {
                $assignstatus = "Initial Assign Completed";
                $pendingwith = "Pending With Babaji Gouda,SATYABRATA SUBUDHI,S Srinivas Patra ";
                $color = 'blue';
            } elseif ($fetch->pay_approval_stat == '2' && $fetch->pmt_no != '' && $fetch->sec_apprv != '') {
                $pendingwith = "Confirmation Done by Babaji Gouda";
                $assignstatus = "Fully Assigned";
                $color = 'green';
            } elseif ($fetch->pay_approval_stat == '3') {
                $pendingwith = "Reject";
                $assignstatus = "Reject";
                $color = 'Organge';
            } else {
                $assignstatus = "Not Found";
                $pendingwith = "Not Found";
            }
            $paymentmode = !empty($fetch->payment_mode) ? $fetch->payment_mode : 'Not Available';
            $pmtnumber = !empty($fetch->pmt_no) ? $fetch->pmt_no : 'Not Available';

            $datefomat = getdateformat($con); //D-M-Y
            $req_dts = date($datefomat, strtotime($fetch->transac_dt));
            $req_dtsInWords = date('d-M-Y', strtotime($fetch->transac_dt));

            $output .= '<tr>';
            $output .= '<td class="text-center">' . $i . '</td>
                        <td class="text-center">' . $paymentmode . '</td>
                        <td class="text-center">' . showValue($fetch->transac_type) . '</td>
                        <td class="text-center">' . showValue($req_dts) . '</td>
                        <td class="text-center">' . $pmtnumber . '</td>
                        <td class="text-center">' . (!empty($fetch->entryreq) ? $fetch->entryreq : 'Not Available') . '</td>
                        <td class="text-center">' . (!empty($fetch->pr_num) ? $fetch->pr_num : 'Not Available') . '</td>
                        <td class="text-center tol">' . showValue($fetch->accnm) . '</td>
                        <td class="text-center">' . showValue($uploadbankacc_name) . '</td>
                        <td class="text-center">' . showValue($fetch->trnscto) . '</td>
                        <td class="text-center">' . showValue($fetch->transac_amt) . '</td>
                        <td class="text-center">' . showValue($fetch->payee_name) . '</td>
                        <td class="text-center">' . showValue($fetch->dscrptn) . '</td>
                        <td class="text-center">' . showValue($fetch->reference) . '</td>
                        <td class="text-center" style="color:' . $color . '"><b>' . $assignstatus . '</b></td>
                        <td class="text-center">' . $pendingwith . '</td>
                        <td class="text-center">' . showValue($fetch->organisation) . '</td>
                        <td class="text-center">' . showValue($banknamdtls->bankname ?? null) . '</td>
                        <td class="text-center">' . showValue($bankdtls->aliasname ?? null) . '</td>
                        <td class="text-center">' . showValue($fetch->accdesc) . '</td>
                        <td class="text-center">' . showValue($fetch->preview_id) . '</td>
                        <td class="text-center">' . showValue($fetch->entryid) . '</td>
                        <td class="text-center">' . showValue($fetch->id) . '</td>
                        <td class="text-center">' . showValue($fetch->bankacc_id) . '</td>
                        </tr>';

            $i++;
        }
    } else {
        $noRes = "No Records Found";
        $output .= '<tr>';

        $output .= '<td class="text-center" colspan="13">' . $noRes . '</td>

      </tr>';
        $output3 .= 0;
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
for ($count = 0; $count < count($page_array ?? []); $count++) {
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
if ($pageName == " ") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>