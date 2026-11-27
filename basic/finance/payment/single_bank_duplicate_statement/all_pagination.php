<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php');

  //   error_reporting(E_ALL);
  // ini_set('display_errors', 1);

  function breakWords($text, $limit = 2) {
    $text = trim($text);

    if (empty($text)) {
        return 'NA';
    }

    $words = preg_split('/[\s_]+/', $text);
    return implode('<br>', array_map(function($chunk) {
        return implode(' ', $chunk);
    }, array_chunk($words, $limit)));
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
    $total_filter_data = mysqli_num_rows($statement);
    $output ="";
    $output1 ="";     


  //From here changes start as per requirment
  if ($pageName == "all_bank") {   
      $url = "finance/payment/single_bank_duplicate_statement/all_sinbank_duplicate_sts_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      $i = $start + 1;
      //------------- rani 22-09-2026
      $histrytable   = "fin_singdup_stat_details_approval";
      $history_stage = "stage_no";
      $maxStage      = getmaxStage($con,$histrytable,$history_stage);
      //--------------- rani 22-09-2026

      while ($fetch = mysqli_fetch_object($statement)) {
        $previewId    = $fetch->preview_id ?? '';
        $organisation = $fetch->organisation ?: 'NA';
        $bankAccount  = $fetch->bank_account_name ?: 'NA';
        $created_on   = !empty($fetch->created_on)? date(getdateformat($con), strtotime($fetch->created_on)): 'NA';

        $status               = $fetch->dup_statement_appr_status ?? 0;
        $from_account_number  = $fetch->from_account_number ?: 'NA';
        $dup_req_no           = $fetch->dup_req_no ?: 'NA';
        $created_by           = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";

        $uploadFile = trim($fetch->upload_file ?? '');

        if (!empty($uploadFile)) {
            $fileUrl = '../single_bank_upload/uploads/excel/' . rawurlencode($uploadFile);
            $uploadFile_formatted = htmlspecialchars($uploadFile, ENT_QUOTES, 'UTF-8');
            $uploadFile_formatted = breakWords($uploadFile_formatted, 2);
            $fileLink = '<a href="' . htmlspecialchars($fileUrl, ENT_QUOTES, 'UTF-8') . '"
                            download="' . htmlspecialchars($uploadFile, ENT_QUOTES, 'UTF-8') . '"
                            title="' . htmlspecialchars($uploadFile, ENT_QUOTES, 'UTF-8') . '"
                            style="white-space: normal !important; overflow-wrap: anywhere; word-break: break-all; display:inline-block;">
                            ' . $uploadFile_formatted . '
                        </a>';
        } else {
            $fileLink = 'No File';
        }
        
        //================================================================
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->dup_statement_appr_status;
        $stage_no        = $fetch->dup_statement_stage_no;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_singdup_stat_details_approval";
        $fieldname       = "sindup_stat_id";
        $refid           = $fetch->sindup_stat_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->created_by;
        $deptid          = getdeptid($con, $empid);
        
        $approver_array  = array();
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = '';
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->organization_id;
        $main_tableid    = 'id';

        $maintable       = 'fin_singdup_main_details';
        $maintbl_status  = 'dup_statement_appr_status';
        $maintbl_stage   = 'dup_statement_stage_no';

        $group_id_nm = "group_id";
        $where    = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);
        
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn); 
        

        // For stage...
        if  ($stat == 1) {
          $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->dup_statement_approve_by'"));
          $data = "Approved By $upfetch->fullname";
        }
         else {
          $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $main_tableid, $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id,$maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_singdup_stat_details_approval', 'sindup_stat_id', $fetch->sindup_stat_id, $stat, 'act_prsn','appr_status');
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

        //$displayStat = ($isRejected && $hasEditTrail) ? 1 : $stat;
        $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;

        $st_style = $colors['style'];
        $stg_cl = $colors['stage'];

        $data_formatted      = breakWords($data, 3);
        $org_formatted       = breakWords($organisation, 3);
        $bankAccount_format  = breakWords($bankAccount, 2);
        $upload_by_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $created_by);
        
        //=========================================================================

        $all_menu      = ['all','all_inprogress','all_approve','all_pending','all_recheck','all_hold','all_reject'];
        //---------rani 29-09-2026
        $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'act_time', $refid);
        if (in_array($pg_type, $all_menu)) {
          $dynamic_td= getApprover_delay_dynamic_td($approver_array, $maxStage);
        }else{
          $dynamic_td='';
        }
        //---------rani 29-09-2026

        $output .= '<tr>                     
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center textb">' . $dup_req_no . '</td>
                      <td class="text-center">' . $org_formatted . '</td>
                      <td class="text-center textb">' . $bankAccount_format . '</td>
                      <td class="text-center textb">' . $from_account_number . '</td>
                      <td class="text-center">' . $created_on  . '</td>
                      <td class="text-center">' . $upload_by_formatted . '</td>
                      <td class="text-center textb" style="white-space: normal !important;
                                word-break: break-all; overflow-wrap: anywhere; min-width: 150px; max-width: 180px;">' . $fileLink . '</td>
                      <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
                      <td><span style="'.$stg_cl .'"><b>' .($data ? $data_formatted : 'No One assign to this'). '</b></span></td>'. $dynamic_td . '';
                    //==============================================================

                      $viewUrl = 'sindup_view.php?id=' . $fetch->sindup_stat_id . '&pg_type=' . $pg_type;
                      $editUrl = 'patty_request_form.php?id=' . $fetch->sindup_stat_id;
                      $output .= '<td class="text-center">';
                      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                                      <i class="fa-solid fa-eye"></i> View
                                    </a>';
                          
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
