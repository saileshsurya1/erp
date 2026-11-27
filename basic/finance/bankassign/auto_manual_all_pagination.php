<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');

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
    //$statement->execute(); 
    $total_data = mysqli_num_rows($statement);

    $statement = mysqli_query($con, $filter_query);
    //$statement->execute();

    $total_filter_data = mysqli_num_rows($statement);
    $output ="";
    $output1 ="";     

    

  //From here changes start as per requirment
  if ($pageName == "all_bank") {   
      $url = 'finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending';
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      //error_log("Total Data Found: $total_data");
      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {
       
        $fbi_id             = $fetch->fbi_id?: 'NA';
        $bank_account_name  = $fetch->bank_account_name?: 'NA';
        $organisation       = $fetch->organisation?: 'NA'; 
        $upload_file        = $fetch->upload_file  ?: 'NA';
        $reference          = $fetch->reference  ?: 'NA';
        $accnm              = $fetch->accnm  ?: 'NA';
        $account_num        = $fetch->account_num  ?: 'NA';
        $transac_type       = $fetch->transac_type  ?: 'NA';
        $transac_amt        = $fetch->transac_amt  ?: 'NA';
        $transac_dt         = (!empty($fetch->transac_dt) && $fetch->transac_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->transac_dt)) : 'NA';
        $dscrptn            = $fetch->dscrptn  ?: 'NA';
        $payee_name         = $fetch->payee_name;
        $detail_id          =  $fetch->detail_id  ?:'-';
        $pr_num             =  $fetch->pr_num  ?: 'Not Found';
        $payment_mode       =  $fetch->payment_mode  ?: 'Not Found';
        $type               = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';

        $created_by_id      = $fetch->upload_by;
        $createdby          = !empty(getAllemployeedetails($con, $created_by_id)) ? getAllemployeedetails($con, $created_by_id) : "Not Available";
        $created_on         = (!empty($fetch->upload_dt) && $fetch->upload_dt != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->upload_dt)) : '0000-00-00';
        
        $upload_file_link = '<a href="' . SITE_URL . '/basic/finance/excel_upload/' . $fetch->upload_file . '" download>' . $fetch->upload_file . '</a>';


        ////////////////////////////////////////////////////////////////
        $stat = $fetch->is_approved;
                if ($fetch->is_approved == 0) {
                     $approval_status = "<span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>";
                }
                else if ($fetch->is_approved == 1) {
                    $approval_status = "<span style='font-weight: bold; color: green;'>Approved</span>";
                }
                else {
                    $approval_status = "<span style='font-weight: bold; color: red;'>Rejected</span>";
                }
                if (($fetch->is_approved == 0) && ($_SESSION['ERP_SESS_ID'] == '43' || $_SESSION['ERP_SESS_ID'] == '520') ) { 
                    $operation = "Review"; 
                } else { 
                    $operation = "View"; 
                } 
                if($stat == '0') {
                     $status = 'Request Raised';
                     $color = 'color: Orange';
                }elseif ($stat == '6') {
                        $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                        $color = 'color: red';
                        $status = $status;
                }elseif ($stat != '1') {
                        $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                        $color = 'color: purple';
                        $status = $status;
                }elseif ($stat == '1') {
                        $status = 'Approved';
                        $color = 'color: green';
                }

                $url = 'finance/bankassign/mngbankacc.php';
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $fetch->current_aprvl_stage;
                $prjid = '';
                $sprjid = '';
                $request_amount = '';
                $dtlstable = "bnkimp_req_aprvl_msg";// history table name
                $dtlsrefidcol = "request_id";// history table foreign key
                $getfield_id ="stat_msg_by";// history table approval id store feild
                $dtlsstatuscol = "req_status";// history table approval status
                $tblid = "id";// primary key of main table
                $refid = $fetch->fbi_id;
                $stageColumnHistory = "reqaprvstg";
                $orgn_id = $fetch->orgnstn_id;
               if($stat == 0 || $stat == 2) {
                  $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory,$orgn_id);
               }else{
                  $data = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
               }

                $ColorOptions = [
                  '0' => [
                    'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
                    'stage' => 'color:#cf8e09'
                  ],
                  '6' => [
                    'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
                    'stage' => 'color:#ed063ed6'
                  ],            
                  '3' => [
                    'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
                    'stage' => 'color:#a74402'
                  ],
                  '1' => [
                    'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
                    'stage' => 'color:#419f0f'
                  ]
                ];

             // Default values
              $default = [
                  'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
                  'stage' => 'color:#696cff'
              ];

              $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;

              $st_style = $colors['style'];
              $stg_cl = $colors['stage'];

              $createdby_format     = breakWords($createdby, 3);  
              $data_formatted       = breakWords($data, 3);
              $organisation_format  = breakWords($organisation, 2);
              $reference_format     = breakLetters($reference, 10);
  

              /////////////////////////////////////////////////////////////////////

        $output .= '<tr>
                      <td class="text-center">' . $i++ . '</td>';
                      // if (in_array($pg_type, ['auto_matching', 'manual_matching']))                       
                      $output .= '
                        <td class="text-center">' . $fbi_id . '</td>
                        <td class="text-center">' . $detail_id . '</td>
                        <td class="text-center">' . $pr_num . '</td>
                        <td class="text-center">' . $payment_mode . '</td>';

                        if (in_array($pg_type, ['all_match'])) {
                          $output .= '<td class="text-center textb">' . $type . '</td>';
                        }
                       $output .= '
                        <td class="text-center textb">' . $reference_format . '</td>
                        <td class="text-center">' . $transac_type . '</td>
                        <td class="text-center textb">' . $transac_amt . '</td>
                        <td class="text-center">' . $organisation_format . '</td>
                        <td class="text-center">' . $accnm . '</td>
                        <td class="text-center">' . $transac_dt . '</td>
                        <td class="text-center textb">' . $account_num . '</td>
                        <td class="text-center">' . $upload_file_link . '</td>
                        <td class="text-center">' . $createdby_format. '</td>
                        <td class="text-center">' . ($created_on && $created_on !== "00-00-0000 00:00:00" ? $created_on : '00-00-0000 00:00:00') . '</td>
                        <td><span class="badgepending" style="' . $st_style . '">' . $status  . '</span></td>
                        <td><span style="' . $stg_cl . '"><b>' . $data_formatted . '</b></span></td>';
                      
                      /////////////////////////////////////////////////////////

                      $viewUrl = 'auto_manual_view.php?id=' . $fetch->fbi_id .'&pg_type=' . $pg_type;
                      $editUrl = 'bank_upload_form.php?id=' . $fetch->bank_id;
                      $output .= '<td class="text-center">';
                      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                                      <i class="fa-solid fa-eye"></i> View
                                    </a>';
                      
                      $canMoveToMatched = false;  
          
                      $matchSql = "SELECT fbi.id AS fbi_id, de.id AS detail_id, mp.manualpay_appr_status
                          FROM fin_banking_imports fbi
                          LEFT JOIN single_statement_details de 
                                ON DATE(fbi.transac_dt) = DATE(de.transaction_date)
                                AND fbi.account_num     = de.account_number
                                AND fbi.transac_type    = de.amount_type
                                AND ROUND(fbi.transac_amt,2) = ROUND(de.amount,2)
                          LEFT JOIN fin_manual_payment mp 
                                ON fbi.id = mp.import_id
                          WHERE fbi.id = $fbi_id
                          AND (
                                fbi.reference IS NULL
                                OR fbi.reference = ''
                                OR fbi.reference != de.utr_number
                          )";  

                          $canMoveToMatched = false;
                          $manualpay_appr_status = null;
                          
                        $matchRes = mysqli_query($con, $matchSql);

                        if ($matchRes && mysqli_num_rows($matchRes) > 0) {
                            $matchRow = mysqli_fetch_assoc($matchRes);
                            $manualpay_appr_status = $matchRow['manualpay_appr_status'];
                            $canMoveToMatched = true;
                        }
                        
                        
                        $mandatoryPassed =
                          $pg_type === 'manual_match'                        
                          && $created_by_id == $sessionid && $canMoveToMatched;
                        
                     
                        if (
                          $mandatoryPassed 
                          &&
                            (
                              in_array($manualpay_appr_status, [1,6]) ||
                              $manualpay_appr_status === null || $manualpay_appr_status === ''
                            )
                        ) { 
                          $output .= '
                          <a href="javascript:void(0)" 
                            class="btn btn-primary btn-xs mb-1 mr-1 openMoveModal"                                          
                            data-fbi_id="'.$fetch->fbi_id.'"
                            data-action="insert">
                              <i class="fa-solid fa-pen"></i> Move to Matched
                          </a>';
                        }
                     
                      $output .= '</td>';
                      $output .= '</td>';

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
