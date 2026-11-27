<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php');
  require_once("get_head_list.php");
  include_once("get_payee_list.php");

    // error_reporting(E_ALL);
    // ini_set('display_errors', 1); 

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
    $limit     = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
    $page      = (isset($_POST['page']) && is_numeric($_POST['page']))? (int)$_POST['page']: 1;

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
    $output  ="";
    $output1 ="";     
  
    //========================================================================
  if ($pageName == "all_bank") {   
      $url = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      $i = $start + 1;
      //------------- rani 22-09-2026
      $histrytable = "single_manual_statement_history";
      $history_stage = "stage_no";
      $maxStage=getmaxStage($con,$histrytable,$history_stage);
      //--------------- rani 22-09-2026


      while ($fetch = mysqli_fetch_object($statement)) {
       
        $bank_id            = $fetch->bank_id?: 'NA';
        $match_id           = $fetch->match_id?: 'NA';
        $bank_account_name  = $fetch->bank_account_name?: 'NA';
        $organisation       = $fetch->organisation?: 'NA'; 
        $upload_file        = $fetch->upload_file  ?: 'NA';
        $utr_number         = $fetch->utr_number  ?: 'NA';
        $account_number     = $fetch->account_number  ?: 'NA';
        $to_account_number  = $fetch->to_account_number  ?: 'NA';
        $amount_type        = $fetch->amount_type  ?: 'NA';
        $amount             = $fetch->amount  ?: 'NA';
        $pname              = $fetch->pname  ?: 'NA';
        $spname             = $fetch->spname  ?: 'NA';
        $bulk_import        = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');
        $transaction_date   = !empty($fetch->transaction_date) && $fetch->transaction_date != '0000-00-00' && $fetch->transaction_date != '0000-00-00 00:00:00'? date('d-m-Y H:i:s', strtotime($fetch->transaction_date)): 'NA';
        $description        = $fetch->description  ?: 'NA';
        $fbi_id             =  $fetch->fbi_id  ?: 'Not Found';
        $details_id         =  $fetch->details_id  ?:'-';
        $pr_num             =  $fetch->pr_num  ?: 'Not Found';
        $payment_mode       =  $fetch->payment_mode  ?: 'Not Found';
        $new_utr            =  $fetch->new_utr  ?: 'Not Found';
        $manual_unique_id   =  $fetch->manual_unique_id  ?: 'Not Found';

        $created_by_id      = $fetch->manual_created_by;
        $createdby          = !empty(getAllemployeedetails($con, $created_by_id, true)) ? getAllemployeedetails($con, $created_by_id, true) : "Not Available";
        $manual_created_on  = (!empty($fetch->manual_created_on) && $fetch->manual_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->manual_created_on)) : '0000-00-00';

        $upload_file        = $fetch->upload_file ?: 'NA';    
        if (!empty($upload_file) && $upload_file != 'NA') {
            $folder_path = ($fetch->bulk_import == 2) ? 'uploads/excel/' : 'uploads/image/';
            $file_url = SITE_URL . '/basic/finance/payment/single_bank_upload/' . $folder_path . $upload_file;
            $upload_file_link = '<a href="' . $file_url . '" target="_blank" style="color:blue;text-decoration:underline;">'
                                . basename($upload_file) . '</a>';
        } else {
            $upload_file_link = 'No file uploaded';
        }

        //================================================================
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->manual_appr_status;
        $stage_no        = $fetch->manual_stage_no;
        $dt              = $fetch->manual_created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "single_manual_statement_history";
        $fieldname       = "manual_id";
        $refid           = $fetch->match_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->manual_created_by;
        $deptid          = getdeptid($con, $empid);
        $approver_array  = array();
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = $fetch->amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->org_id;

        $maintable       = 'single_manual_statement';
        $maintbl_status  = 'manual_appr_status';
        $maintbl_stage   = 'manual_stage_no';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);
        
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
         
        // For stage...
          
        if ($stat == 1) {
          $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manual_approve_by'"));
          $data = "Approved By $upfetch->fullname";
        } else {
          $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'single_manual_statement_history', 'manual_id', $fetch->match_id, $stat, 'act_prsn','appr_status');
        }

        // Status and Stage color 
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

        $org_formatted        = breakWords($organisation, 2);
        $pname_formatted      = breakWords($pname, 2);
        $spname_formatted     = breakWords($spname, 2);
        $data_formatted       = breakWords($data, 3);
        $createdby_formatted  = breakWords($createdby, 3);
        $createdon_formatted  = breakWords($manual_created_on, 1);
        $trnction_date_format = breakWords($transaction_date, 1);
        $utr_number_format     = breakLetters($utr_number, 15);
        //=======================================================================

        $all_menu      = ['all','all_inprogress','all_approve','all_pending','all_recheck','all_hold','all_reject'];
        $approval_menu = ['pending','recheck','hold'];
        $report_menu = ['auto_matching', 'manual_matching'];
        //---------rani 22-09-2026 start
        $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'act_time', $refid);
        if (in_array($pg_type, $all_menu)) {
          $dynamic_td= getApprover_delay_dynamic_td($approver_array, $maxStage);
        }else{
          $dynamic_td='';
        }

        $output .= '<tr>                     
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center">' . $manual_unique_id . '</td>
                      <td class="text-center">' . $details_id . '</td>
                      <td class="text-center">' . $fbi_id . '</td>
                      <td class="text-center">' . $pr_num . '</td>
                      <td class="text-center">' . $payment_mode . '</td>    
                      <td class="text-center textb">' . $utr_number_format . '</td>
                      <td class="text-center">' . $amount_type . '</td>
                      <td class="text-center textb">' . $amount . '</td>
                      <td class="text-center">' . $bulk_import . '</td>               
                      <td class="text-center">' . $org_formatted . '</td>
                      <td class="text-center">' . $pname_formatted . '</td>
                      <td class="text-center">' . $spname_formatted . '</td>
                      <td class="text-center">' . $bank_account_name . '</td>                    
                      <td class="text-center">' . $trnction_date_format . '</td>
                      <td class="text-center textb">' . $account_number . '</td>
                      <td class="text-center textb">' . $to_account_number . '</td>                     
                      <td class="text-center">' . $upload_file_link . '</td>
                      <td class="text-center">' . $createdby_formatted . '</td>
                      <td class="text-center">' . $createdon_formatted . '</td>
                      <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
                      <td><span style="'.$stg_cl .'"><b>' .($data_formatted ?: 'No One assign to this'). '</b></span></td>'  . $dynamic_td . ''; 
                     
                    //===========================================================================

                      $viewUrl = 'manual_statement_view.php?id=' . $fetch->bank_id . '&manual_id=' . $fetch->match_id . '&pg_type=' . $pg_type;
                      $editUrl = 'bank_upload_form.php?id=' . $fetch->bank_id;
                      $output .= '<td class="text-center">';
                      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                                      <i class="fa-solid fa-eye"></i> View
                                    </a>';
                            //echo"$fetch->manual_approve_by ". 'status' ;exit();

                          if ((($stat == '0')
                                    || $stat == '3')&& $fetch->manual_created_by == $sessionid)
                          {
                            $output .= '
                              <a href="javascript:void(0)" 
                                class="btn btn-warning btn-xs mb-1 openMoveModal"
                                data-bank="'.$fetch->bank_id.'" 
                                data-details="'.$fetch->details_id.'"
                                data-action="edit">
                                  <i class="fa-solid fa-pen"></i> Edit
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
