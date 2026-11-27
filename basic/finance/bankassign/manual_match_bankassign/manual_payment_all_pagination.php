<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php');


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
      $url = "finance/bankassign/manual_match_bankassign/manual_payment_report_list.php?lo_type=pending_all";
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      //error_log("Total Data Found: $total_data");
      $i = $start + 1;

      //------------- rani 22-09-2026
      $histrytable = "fin_manual_payment_approval";
      $history_stage = "stage_no";
      $maxStage=getmaxStage($con,$histrytable,$history_stage);
      //--------------- rani 22-09-2026


      while ($fetch = mysqli_fetch_object($statement)) {
       
        $manualpay_id       = $fetch->manualpay_id?: 'NA';
        $accnm              = $fetch->accnm?: 'NA';
        $organisation       = $fetch->organisation?: 'NA'; 
        $upload_file        = $fetch->upload_file  ?: 'NA';
        $reference          = $fetch->reference  ?: 'NA';
        $account_num        = $fetch->account_num  ?: 'NA';
        $transac_type       = $fetch->transac_type  ?: 'NA';
        $transac_amt        = $fetch->transac_amt  ?: 'NA';     
        $transac_dt         = !empty($fetch->transac_dt) && $fetch->transac_dt != '0000-00-00' && $fetch->transac_dt != '0000-00-00 00:00:00'? date('d-m-Y ', strtotime($fetch->transac_dt)): 'NA';
        $fbi_id             =  $fetch->fbi_id  ?: 'Not Found';
        $details_id         =  $fetch->details_id  ?:'-';
        $pr_num             =  $fetch->pr_num  ?: 'Not Found';
        $payment_mode       =  $fetch->payment_mode  ?: 'Not Found';
        $new_utr            =  $fetch->new_utr  ?: 'Not Found';
        $paymanual_unique_id =  $fetch->paymanual_unique_id  ?: 'Not Found';


        //$created_by_id = $fetch->manualpay_create_by;
        $createdby            = !empty(getAllemployeedetails($con, $fetch->manualpay_create_by)) ? getAllemployeedetails($con, $fetch->manualpay_create_by) : "Not Available";
        $manualpay_created_on = (!empty($fetch->manualpay_created_on) && $fetch->manualpay_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->manualpay_created_on)) : '0000-00-00';
        
        $upload_file_link = '<a href="' . SITE_URL . '/basic/finance/excel_upload/' . $fetch->upload_file . '" download>' . $fetch->upload_file . '</a>';
          
        ////////////////////////////////////////////////////////////////
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->manualpay_appr_status;
        $stage_no        = $fetch->manualpay_stage_no;
        $dt              = $fetch->manualpay_created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_manual_payment_approval";
        $fieldname       = "manualpay_id";
        $refid           = $fetch->manualpay_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->manualpay_create_by;
        $deptid          = getdeptid($con, $empid);        
        $request_amount  = $fetch->amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->org_id;
        $project_id      = $fetch->prj_id;
        $subproj_id      = $fetch->sub_id;

        $maintable       = 'fin_manual_payment';
        $maintbl_status  = 'manualpay_appr_status';
        $maintbl_stage   = 'manualpay_stage_no';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);
        
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
         
        // For stage...

          
        if ($stat == 1) {
          $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manualpay_approve_by'"));
          $data = "Approved By $upfetch->fullname";
        } else {
          $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_manual_payment_approval', 'manualpay_id', $fetch->manualpay_id, $stat, 'act_prsn','appr_status');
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


          $data_formatted       = breakWords($data, 3);
          $createdby_format     = breakWords($createdby, 3);
          $createdon_formatted  = breakWords($manualpay_created_on, 1);
          $trnction_date_format = breakWords($transac_dt, 1);
          $organisation_format  = breakWords($organisation, 2);
          $reference_format     = breakLetters($reference, 10);


          //---------rani 22-09-2026
          $all_menu      = ['all', 'all_approve', 'all_pending', 'all_recheck', 'all_hold', 'all_reject'];

          $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'act_time', $refid);
          if (in_array($pg_type, $all_menu)) {
            $dynamic_td= getApprover_delay_dynamic_td($approver_array, $maxStage);
          }else{
            $dynamic_td='';
          }
          //---------rani 22-09-2026

        ///////////////////////////////////////////////////////////////////////

        $output .= '<tr>                     
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center">' . $paymanual_unique_id . '</td>
                      <td class="text-center">' . $fbi_id . '</td>
                      <td class="text-center">' . $details_id . '</td>
                      <td class="text-center">' . $pr_num . '</td>
                      <td class="text-center">' . $payment_mode . '</td>    
                      <td class="text-center textb">' . $reference_format . '</td>
                      <td class="text-center">' . $transac_type . '</td>
                      <td class="text-center textb">' . $transac_amt . '</td>
                      <td class="text-center">' . $organisation_format . '</td>                    
                      <td class="text-center">' . $accnm . '</td>                    
                      <td class="text-center">' . $trnction_date_format . '</td>
                      <td class="text-center textb">' . $account_num . '</td>
                      <td class="text-center">' . $upload_file_link . '</td>
                            
                      <td class="text-center">' . $createdby_format . '</td>
                      <td class="text-center">' .  $createdon_formatted . '</td>
                      <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
                      <td><span style="'.$stg_cl .'"><b>' .($data_formatted ?: 'No One assign to this'). '</b></span></td>'. $dynamic_td . ''; // add by rani 23-09-2026
                      
                    /////////////////////////////////////////////////////////

                      $viewUrl = 'manual_payment_view.php?manualpay_id=' . $fetch->manualpay_id . '&pg_type=' . $pg_type;
                      $editUrl = 'bank_upload_form.php?id=' . $fetch->bank_id;
                      $output .= '<td class="text-center">';
                      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                                      <i class="fa-solid fa-eye"></i> View
                                    </a>';
                          if ((($stat == '0')
                                    || $stat == '3')&& $fetch->manualpay_create_by == $sessionid)
                          {
                            $output .= '
                              <a href="javascript:void(0)" 
                                class="btn btn-warning btn-xs mb-1 openMoveModal"
                                data-fbi_id="'.$fetch->fbi_id.'"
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
