<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');
  

  // require_once('../function.php');

  function breakWords($text, $limit = 2){
      $words = explode(' ', $text);
      return implode('<br>', array_map(function($chunk){
          return implode(' ', $chunk);
      }, array_chunk($words, $limit)));
  }

   function splitText($text, $length = 8) {
        return implode('<br>', str_split($text, $length));
    }

    if(session_id() == ""){
      session_start(); 
    }
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $limit     = $_POST['limit'];
    $page      = 1;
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

    //error_log("Received pg_type: " . $pg_type);


    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

    $statement = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);

    $statement = mysqli_query($con, $filter_query);
    //$statement->execute();

    $total_filter_data = mysqli_num_rows($statement);
    $output ="";
    $output1 ="";    
    

  //From here changes start as per requirment
  if ($pageName == "all_bank") {   

    if ($total_data > 0) {
      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {

        $gstin_of_supplier = $fetch->gstin_of_supplier ?: 'NA';
        $trade_legal_name  = $fetch->trade_legal_name ?: 'NA';
        $invoice_number    = $fetch->invoice_number ?: 'NA';
        $invoice_type      = $fetch->invoice_type ?: 'NA';
        $invoice_value     = $fetch->invoice_value ?: 'NA';
        $place_of_supply   = $fetch->place_of_supply ?: 'NA';
        $reverse_charge    = $fetch->reverse_charge ?: 'NA';
        $taxable_value     = $fetch->taxable_value ?: 'NA';
        $igst              = $fetch->igst ?: 'NA';
        $cgst              = $fetch->cgst ?: 'NA';  
        $sgst              = $fetch->sgst ?: 'NA';
        $cess              = $fetch->cess ?: 'NA'; 
        $return_period     = $fetch->return_period ?: 'NA';
        $itc_availability  = $fetch->itc_availability ?: 'NA';
        $reason            = $fetch->reason ?: 'NA';
        $tax_rate          = $fetch->tax_rate ?: 'NA';  
        $source            = $fetch->source ?: 'NA'; 
        $irn               = $fetch->irn ?: 'NA'; 
        $match_status      = $fetch->match_status ?: 'NA'; 
   
        $createdby    = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
        $created_on   = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
        $filing_date  = (!empty($fetch->filing_date) && $fetch->filing_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->filing_date)) : '0000-00-00';
        $invoice_date = (!empty($fetch->invoice_date) && $fetch->invoice_date != '0000-00-00 ') ? date('d-m-Y', strtotime($fetch->invoice_date)) : '0000-00-00';
        $irn_date     = (!empty($fetch->irn_date) && $fetch->irn_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->irn_date)) : '0000-00-00';

        //=============================================================================
    
        $org_formatted         = breakWords($organisation, 2);
        $createdby_formatted   = breakWords($createdby, 2);
        $created_on_formatted  = breakWords($created_on, 1);
        $tradelegal_formatted  = breakWords($trade_legal_name, 1);
        $sname_formatted       = breakWords($sname, 1);

        if ($match_status == "Matched") {
            $textClass = "matchText";
        } elseif ($match_status == "Assignment Match") {
            $textClass = "assignText";
        } else {
            $textClass = "unmatchText";
        }

        $output .= '<tr>                     
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center '. $textClass.'">' . $gstin_of_supplier . '</td>  
                      <td class="text-center">' . $tradelegal_formatted . '</td> 
                      <td class="text-center '. $textClass.'">' . $invoice_number . '</td>                     
                      <td class="text-center">' . $invoice_type . '</td>
                      <td class="text-center '. $textClass.'">' . $invoice_date . '</td>  
                      <td class="text-center '. $textClass.'">' . $invoice_value . '</td>
                      <td class="text-center">' . $place_of_supply . '</td>  
                      <td class="text-center">' . $reverse_charge . '</td>
                      <td class="text-center">' . $taxable_value . '</td>
                      <td class="text-center '. $textClass.'">' . $igst . '</td>
                      <td class="text-center '. $textClass.'">' . $cgst . '</td>  
                      <td class="text-center '. $textClass.'">' . $sgst . '</td>
                      <td class="text-center '. $textClass.'">' . $cess . '</td>  
                      <td class="text-center">' . $return_period . '</td>
                      <td class="text-center">' . $filing_date . '</td>
                      <td class="text-center">' . $itc_availability . '</td>
                      <td class="text-center">' . $reason . '</td>  
                      <td class="text-center">' . $tax_rate . '</td>
                      <td class="text-center">' . $source . '</td>
                      <td class="text-center">' . splitText($irn, 15) . '</td>   
                      <td class="text-center">' . $irn_date . '</td>
                      <td class="text-center">
                        <span style="
                            padding:4px 10px; border-radius:4px; font-weight:bold;
                            border:1px solid ' . ($match_status == "Matched" ? "#28a745" : ($match_status == "Unmatched" ? "#dc3545" : "darkviolet")) . ';
                            color:' . ($match_status == "Matched" ? "#28a745" : ($match_status == "Unmatched" ? "#dc3545" : "darkviolet")) . ';
                            background-color:' . ($match_status == "Matched" ? "#e2f8e8" : ($match_status == "Unmatched" ? "#fce7e7" : "#f3e8ff")) . ';
                        ">
                            ' . $match_status . '
                        </span>
                      </td>
                      <td class="text-center">' . $createdby_formatted . '</td>
                      <td class="text-center">' . $created_on_formatted . '</td>';
                     
                    //=========================================================================
                  }    
                }else{
                  $output .= '<tr><td colspan="15" class="text-center">No record found</td></tr>';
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
