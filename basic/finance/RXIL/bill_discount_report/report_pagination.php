<?php
require_once('../../../auth.php');
require_once('../../../config.php');
?>
<?php

if (session_id() == ""){
      session_start(); 
    }
$sessionid = $_SESSION['ERP_SESS_ID'];

$tabValue = $_POST['tabValue'];
$tab_ID = $_POST['tab_ID'];
// echo "$tabValue";exit;
$limit = $_POST['limit'];

$page = 1;
if($_POST['page']){
if($_POST['page'] > 1)
{
  $start = (($_POST['page'] - 1) * $limit);
  $page = $_POST['page'];
}else{
  $start = 0;
}
} 
else if(isset($_SESSION['pgNum'])){

  if($_POST['start']==0){
    $start = 0;
  }else{
  $start = (($_SESSION['pgNum'] - 1) * $limit);
  $page = $_SESSION['pgNum'];
}
  
}
else{
  $start = 0;
}

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;
$filter_query = $query;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$output ="";
$output1 ="";

  if ($pageName == "report_dtls") { 
    if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {
        // Query to get the total limit
        // $request_amount_qry = mysqli_query($con, "SELECT SUM(request_amount) AS request_amount FROM fin_rxil_discounting WHERE finacer_id = $fetch->finacer_id");
        // $request_amount_row = mysqli_fetch_object($request_amount_qry);
        // $request_amount = $request_amount_row->request_amount ? $request_amount_row->request_amount : 0.00;

        // $financer_id = mysqli_real_escape_string($con, $fetch->finacer_id);
        // $organ_id = mysqli_real_escape_string($con, $fetch->organ_id);

        // $limit_qry = mysqli_query($con, "SELECT total_amount FROM fin_rxil_financer WHERE financer_id = '$financer_id' AND orgnz_id='$organ_id' AND status = 1");

        // if ($limit_qry) {
        //     $limit_qry_row = mysqli_fetch_object($limit_qry);
        //     $totallimit_qry = $limit_qry_row->total_amount ? $limit_qry_row->total_amount : 0.00;
        // } else {
        //     $totallimit_qry = 0.00;
        // }


         $totallimit_qry = 0;
         //$totalLimit1 = 0;

          $financer_id = mysqli_real_escape_string($con, $fetch->finacer_id);
          $organ_id = mysqli_real_escape_string($con, $fetch->organ_id);
          $Limit = 0.00;
          $today = date('Y-m-d'); // Define $today

          $banks = [];
          $sql = "SELECT d.bank_id 
                  FROM fin_rxil_financer_dtls d
                  JOIN fin_rxil_financer a ON a.id = d.financer_id
                  WHERE a.financer_id = $financer_id AND a.orgnz_id = $organ_id AND a.valid_dt <= '$today' AND a.valid_upto >= '$today' AND a.status = 1";

          $result = mysqli_query($con, $sql);
          if ($result) {
              while ($row = mysqli_fetch_assoc($result)) {
                  $banks[] = $row;
              }
          }

          foreach ($banks as $bank) {
              $bank_id = intval($bank['bank_id']);

              $limitqry = mysqli_query($con, "
                  SELECT limit_val, valid_dt, valid_upto 
                  FROM fin_rxil_bnk_limit 
                  WHERE bank_id = $bank_id 
                    AND orgnz_id = $organ_id 
                    AND status = 1 
                    AND valid_dt <= '$today' 
                    AND valid_upto >= '$today' 
                  ORDER BY id DESC 
                  LIMIT 1
              ");

              if ($limitqry && mysqli_num_rows($limitqry) > 0) {
                  $limitdata = mysqli_fetch_assoc($limitqry);
                  $limit = floatval($limitdata['limit_val']);
              } else {
                  $totallimit_qry = 0.00;
              }

              $totallimit_qry += $limit;
          }


        // Query to get the used limit
        $limit_used_qry = mysqli_query($con, "SELECT SUM(request_amount) AS limit_used FROM fin_rxil_discounting WHERE finacer_id = $fetch->finacer_id AND organ_id = $organ_id AND status = 1");
        $limit_used_row = mysqli_fetch_object($limit_used_qry);
        $totalLimit_used = $limit_used_row->limit_used ? $limit_used_row->limit_used : 0.00;

        // Query to get the processing limit
        $limit_process_qry = mysqli_query($con, "SELECT SUM(request_amount) AS limit_process FROM fin_rxil_discounting WHERE finacer_id = $fetch->finacer_id AND organ_id = $organ_id AND status NOT IN(1,6)");
        $limit_process_row = mysqli_fetch_object($limit_process_qry);
        $totalLimit_process = $limit_process_row->limit_process ? $limit_process_row->limit_process : 0.00;

        // Calculate available limit
        $limit_available = $totallimit_qry - ($totalLimit_used + $totalLimit_process);
        //$limit_available = $totallimit_qry - $request_amount;

        $arr_asset_all[] = array(
            "created_by" =>$fetch->fullname,
            "created_on" => date('d-m-Y H:i:s', strtotime($fetch->created_on)),
            "organisation" => $fetch->organisation,
            "banknm" => $fetch->companynm,  
            "totallimit_qry" => '₹' . number_format($totallimit_qry,2),
            "limit_used" => '₹' . number_format($totalLimit_used,2),
            "limit_process" => '₹' . number_format($totalLimit_process,2),
            "limit_available" => '₹' . number_format($limit_available,2),
            "action_html_all" => '<a href="report_view.php?fin_id='. $fetch->finacer_id .'&org_id='. $fetch->organ_id .'"><button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
        );
    } 
}  
    $ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($arr_asset_all as $key => $value) {
            $sl++;
            if($ke>=$start && $ke<$end){
                $output .= '<tr>
                <td>' . $sl . '</td>
                <td><span style="white-space: pre-wrap;">' . htmlspecialchars($value['banknm']) . '</span></td>
                <td>' . $value['organisation'] . '</td>
                <td>' . $value['totallimit_qry'] . '</td>
                <td>' . $value['limit_used'] . '</td>
                <td>' . $value['limit_process'] . '</td>
                <td class="text-center">' . $value['limit_available'].'</td>
                <td>' . $value['action_html_all']. '</td>
                </tr>';
            }
            $ke++;
        }

    }
}


  
//changes end here

//$end = $limit * $page;
$string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($sl/$limit);
$previous_link = '';
$next_link = '';
$page_link = '';

//echo $total_links;

if($total_links > 4)
{
  if($page < 5)
  {
    for($count = 1; $count <= 5; $count++)
    {
      $page_array[] = $count;
    }
    $page_array[] = '...';
    $page_array[] = $total_links;
  }
  else
  {
    $end_limit = $total_links - 5;
    if($page > $end_limit)
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $end_limit; $count <= $total_links; $count++)
      {
        $page_array[] = $count;
      }
    }
    else
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $page - 1; $count <= $page + 1; $count++)
      {
        $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
    }
  }
}
else
{
  for($count = 1; $count <= $total_links; $count++)
  {
    $page_array[] = $count;
  }
}

for($count = 0; $count < count($page_array); $count++)
{ 
  if($page == $page_array[$count])
  {
    $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
    </li>
    ';

    $previous_id = $page_array[$count] - 1;
    if($previous_id > 0)
    {
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
    }
    else
    {
      $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
    }
    $next_id = $page_array[$count] + 1;
    if($next_id >= $total_links)
    {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
    }
    else
    {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
    }
  }
  else
  {
    if($page_array[$count] == '...')
    {
      $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
    }
    else
    {
      $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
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
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>
