<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php');

  error_reporting(E_ALL);
  ini_set('display_errors', 1);

  function breakWords($text, $limit = 2){
    $words = explode(' ', $text);
    return implode('<br>', array_map(function($chunk){
        return implode(' ', $chunk);
    }, array_chunk($words, $limit)));
  }

  function breakLetters($text, $charLimit = 10) {
    $text = trim($text);
    if (strlen($text) < $charLimit) {
        return $text;
    }
    return implode('<br>', str_split($text, $charLimit));
  }

  // Badge helper for the three possible statuses coming from fin_bank_statement_matching_report
  function statusBadge($status) {
    if ($status === 'OK') {
      return '<span class="text-success"><i class="fa fa-check-circle"></i> <b>OK</b></span>';
    } elseif ($status === 'WRONG') {
      return '<span class="text-danger"><i class="fa fa-times-circle"></i> <b>WRONG</b></span>';
    }
    return '<span class="text-muted"><i class="fa fa-minus-circle"></i> <b>NA</b></span>';
  }

  if(session_id() == ""){
    session_start();
  }

  $sessionid = $_SESSION['ERP_SESS_ID'];
  $limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
  $page = (isset($_POST['page']) && is_numeric($_POST['page']))? (int)$_POST['page']: 1;

  if($_POST['page']){
    if($_POST['page'] > 1)
    {
      $start = (($_POST['page'] - 1) * $limit);
      $page  = $_POST['page'];
    }else{
      $start = 0;
    }
  } else if(isset($_SESSION['pgNum'])){
    if($_POST['start']==0){
      $start = 0;
    }else{
    $start = (($_SESSION['pgNum'] - 1) * $limit);
    $page  = $_SESSION['pgNum'];
  }

  }else{
    $start = 0;
  }

  $response = array();
  $query    = $_POST['query'];
  $pageName = $_POST['pageName'];
  $pg_type  = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';

  $_SESSION['maxRow']=$limit;
  $_SESSION['pgNum']=$page;

  $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

  $statement  = mysqli_query($con, $query);
  $total_data = mysqli_num_rows($statement);
  $statement  = mysqli_query($con, $filter_query);
  $total_filter_data = mysqli_num_rows($statement);
  $output  = "";
  $output1 = "";

  //=========================================================
  if ($pageName == "all_bank") {
      $url = 'finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending';
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {

        //================= BU FINANCE UPLOAD =================
        $bu_id      = !empty($fetch->bu_id) ? $fetch->bu_id : 'NA';
        $bu_date      = !empty($fetch->bu_date) ? date('d-m-Y', strtotime($fetch->bu_date)) : 'NA';
        $bu_account   = $fetch->bu_account ?: 'NA';
        $bu_type      = $fetch->bu_type ?: 'NA';
        $bu_amount    = ($fetch->bu_amount !== null && $fetch->bu_amount !== '') ? number_format($fetch->bu_amount, 2) : 'NA';
        $bu_reference = $fetch->bu_reference ?: 'NA';
        $bu_dscrptn = $fetch->bu_dscrptn ?: 'NA';

        //================= VALIDATION UPLOAD =================
        $validation_id   = $fetch->validation_id ?: 'NA';
        $validation_date      = !empty($fetch->validation_date) ? date('d-m-Y', strtotime($fetch->validation_date)) : 'NA';
        $validation_account   = $fetch->validation_account ?: 'NA';
        $validation_type      = $fetch->validation_type ?: 'NA';
        $validation_amount    = ($fetch->validation_amount !== null && $fetch->validation_amount !== '') ? number_format($fetch->validation_amount, 2) : 'NA';
        $validation_reference = $fetch->validation_reference ?: 'NA';
        $validation_description = $fetch->validation_description ?: 'NA';

        //================ MATCH RESULT =================
        $date_status_display      = statusBadge($fetch->date_status);
        $account_status_display   = statusBadge($fetch->account_status);
        $type_status_display      = statusBadge($fetch->type_status);
        $amount_status_display    = statusBadge($fetch->amount_status);
        $reference_status_display = statusBadge($fetch->reference_status);

        $validation_reference_formatted = breakLetters($validation_reference, 15);
        $bu_reference_formatted         = breakLetters($bu_reference, 15);
        $validation_description_formatted = breakLetters($validation_description, 15);
        $bu_dscrptn_formatted         = breakLetters($bu_dscrptn, 15);
        //==================================================================================
        $output .= '<tr>
                      <td class="text-center" style="background-color:#e2f0e5; color:#1b4332;">' . $i++ . '</td>
                      <td class="text-center" style="background-color:#edf7ee; color:#1b4332;">' . $bu_id . '</td>
                      <td class="text-center" style="background-color:#edf7ee; color:#1b4332;">' . $bu_date . '</td>
                      <td class="text-center" style="background-color:#edf7ee; color:#1b4332;">' . $bu_account . '</td>
                      <td class="text-center" style="background-color:#edf7ee; color:#1b4332;">' . $bu_type . '</td>
                      <td class="text-right"  style="background-color:#edf7ee; color:#1b4332;">' . $bu_amount . '</td>
                      <td class="text-center" style="background-color:#edf7ee; color:#1b4332;">' . $bu_reference_formatted . '</td>
                      <td class="text-center" style="background-color:#edf7ee; color:#1b4332;">' . $bu_dscrptn_formatted . '</td>
                      <td class="text-center" style="background-color:#d8f3dc; color:#1b4332;">' . $validation_id . '</td>
                      <td class="text-center" style="background-color:#d8f3dc; color:#1b4332;">' . $validation_date . '</td>
                      <td class="text-center" style="background-color:#d8f3dc; color:#1b4332;">' . $validation_account . '</td>
                      <td class="text-center" style="background-color:#d8f3dc; color:#1b4332;">' . $validation_type . '</td>
                      <td class="text-right"  style="background-color:#d8f3dc; color:#1b4332;">' . $validation_amount . '</td>
                      <td class="text-center" style="background-color:#d8f3dc; color:#1b4332;">' . $validation_reference_formatted . '</td>
                      <td class="text-center" style="background-color:#d8f3dc; color:#1b4332;">' . $validation_description_formatted . '</td>
                      <td class="text-center">' . $date_status_display . '</td>
                      <td class="text-center">' . $account_status_display . '</td>
                      <td class="text-center">' . $type_status_display . '</td>
                      <td class="text-center">' . $amount_status_display . '</td>
                      <td class="text-center">' . $reference_status_display . '</td>
                    </tr>';
                    //====================================================================

                  }
                }else{
                  $output .= '<tr><td colspan="16" class="text-center">No record found</td></tr>';
                }
              }
     //changes end here

    $end = min($start + $limit, $total_data);
    $string = "Showing " . ($total_data > 0 ? ($start + 1) : 0) . " to $end of $total_data entries";

    $output1 = '
  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
  <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
      <div class="pagination-container">
          <nav>
              <ul class="pagination">';

    $total_links = ceil($total_data / $limit);
    $page_array = [];
    $page_link = $previous_link = $next_link = '';

    if ($total_links > 4) {
        if ($page < 5) {
            for ($count = 1; $count <= 5; $count++)
                $page_array[] = $count;
            $page_array[] = '...';
            $page_array[] = $total_links;
        } elseif ($page > $total_links - 4) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $total_links - 4; $count <= $total_links; $count++)
                $page_array[] = $count;
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - 1; $count <= $page + 1; $count++)
                $page_array[] = $count;
            $page_array[] = '...';
            $page_array[] = $total_links;
        }
    } else {
        for ($count = 1; $count <= $total_links; $count++)
            $page_array[] = $count;
    }

    foreach ($page_array as $p) {
        if ($page == $p) {
            $page_link .= '<li class="page-item active"><a class="page-link" href="#">' . $p . ' <span class="sr-only">(current)</span></a></li>';
            $prev_id = $p - 1;
            $next_id = $p + 1;
            $previous_link = ($prev_id > 0) ? '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $prev_id . ')">Previous</a></li>' : '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
            $next_link = ($next_id > $total_links) ? '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>' : '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $next_id . ')">Next</a></li>';
        } elseif ($p === '...') {
            $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
        } else {
            $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
        }
    }

    $output1 .= $previous_link . $page_link . $next_link;
    $output1 .= '
            </ul>
        </nav>
    </div>
</div>';

    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
    exit;
?>
