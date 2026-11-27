<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php');
  include_once('get_head.php');
  include_once('fetch_payee_name.php');

  
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

  // require_once('../function.php');

  function breakWords($text, $limit = 2){
      $words = explode(' ', $text);
      return implode('<br>', array_map(function($chunk){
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
    //$statement->execute();

    $total_filter_data = mysqli_num_rows($statement);
    $output ="";
    $output1 ="";     



  //From here changes start as per requirment
  if ($pageName == "all_bank") {   
      $url = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      $i = $start + 1;

      //------------- rani 22-09-2026
      $histrytable = "fin_patty_cash_request_approval";
      $history_stage = "stage_no";
      $maxStage=getmaxStage($con,$histrytable,$history_stage);
      //--------------- rani 22-09-2026


      while ($fetch = mysqli_fetch_object($statement)) {
       
        $payment_request_for = ($fetch->payment_request_for == '1') ? 'Petty Cash' : 'NA';
        $bank_branch         = $fetch->bank_branch?: 'NA';
        $organisation        = $fetch->organisation  ?: 'NA';
        $pname               = $fetch->pname  ?: 'NA';
        $spname              = $fetch->spname  ?: 'NA';
        $head                = $fetch->head  ?: 'NA';
        $patty_acc_number    = $fetch->patty_acc_number  ?: 'NA';
        $patty_operator      = $fetch->patty_operator?: 'NA';
        $patty_maxlimit      = $fetch->patty_maxlimit?: 'NA';
        $req_amount          = $fetch->req_amount  ?: 'NA';
        $unique_id           = $fetch->unique_id  ?: 'NA';

        $getRefNo     = mysqli_query($con, "SELECT GROUP_CONCAT(DISTINCT je.ref_no ORDER BY je.id SEPARATOR ', ') AS ref_no , SUM(je.total_amount) AS total_amount FROM exp_journal_expenditure_orginal eo INNER JOIN exp_journal_entry je ON je.id = eo.journal_id LEFT  JOIN exp_jrnl_hstry jh
        ON jh.journal_id = je.id WHERE eo.patty_request_no = '".$fetch->unique_id."' AND je.finl_aprvl NOT IN ('2','3')");
        $refData      = mysqli_fetch_assoc($getRefNo);
        $ref_no       = !empty($refData['ref_no']) ? $refData['ref_no'] : 'NA';
        $total_amount = !empty($refData['total_amount']) ? $refData['total_amount'] : 0;

        $balance_amount = $req_amount - $total_amount;

        $balance_bg = ($balance_amount >= 0) ? '#d4edda' : '#f8d7da';
        $balance_text = ($balance_amount >= 0) ? '#155724' : '#721c24';

        if ($fetch->acc_type == 1) {
            $acc_type = 'Bank';
        } elseif ($fetch->acc_type == 2) {
            $acc_type = 'Working Capital';
        } else {
            $acc_type = 'NA';
        } 

        if ($fetch->payment_type == 1) {
            $pay_type = 'Normal';
        } elseif ($fetch->acc_type == 2) {
            $pay_type = 'Urgent';
        } else {
            $pay_type = 'NA';
        } 
        $expense_tgt_dt   = ($fetch->expense_tgt_dt && $fetch->expense_tgt_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->expense_tgt_dt)): 'NA';
        $createdby        = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
        $created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
        $head             =  getHeadName($con, $fetch->head);
        $creditor_display = getpartynmFromotherhead($con, $fetch->head, $fetch->payment_creditor);
        $transaction_date = (!empty($fetch->transaction_date) && $fetch->transaction_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->transaction_date)) : '0000-00-00';

        //============================================================
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->patty_pay_appr_status;
        $stage_no        = $fetch->patty_pay_stageno;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_patty_cash_request_approval";
        $fieldname       = "patty_pay_id";
        $refid           = $fetch->patty_pay_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->created_by;
        $deptid          = getdeptid($con, $empid);
        $stage_nm        = "stage_no";
        $statuscol       = "appr_status";
        $project_id      = $fetch->prj_id;
        $subproj_id      = $fetch->subprj_id;
        $request_amount  = $fetch->req_amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->org_id;

        $maintable       = 'fin_patty_cash_request';
        $maintbl_status  = 'patty_pay_appr_status';
        $maintbl_stage   = 'patty_pay_stageno';

        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);           
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);
        
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_pay_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
          $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_patty_cash_request_approval', 'patty_pay_id', $fetch->patty_pay_id, $stat, 'act_prsn','appr_status');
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

        //===============================================================================

        $all_menu      = ['all','all_inprogress','all_approve','all_pending','all_recheck','all_hold','all_reject'];
        $approval_menu = ['pending','recheck','hold'];
        $report_menu   = ['auto_matching', 'manual_matching'];

        $creditor_display_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $creditor_display);
        $createdby_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $createdby);
        
        $org_formatted    = breakWords($organisation, 2);
        $pname_formatted  = breakWords($pname, 3);
        $spname_formatted = breakWords($spname, 3);
        $data_formatted   = breakWords($data, 3);
        $stage_formatted  = breakWords($stageremark, 3);
        $head_formatted   = breakWords($head, 2);
        $ref_no_formatted   = breakWords($ref_no, 2);

        //---------rani 22-09-2026
        $approver_array=getApprover_delay($con, $table, $fieldname, $refcolmn, $hstg_nm, $dtlsapprovercol, 'act_time', $refid);
        if (in_array($pg_type, $all_menu)) {
          $dynamic_td= getApprover_delay_dynamic_td($approver_array, $maxStage);
        }else{
          $dynamic_td='';
        }
        //---------rani 22-09-2026

        $output .= '<tr>                     
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center">' . $unique_id . '</td>
                      <td class="text-center">' . $payment_request_for . '</td>
                      <td class="text-center">' . $pay_type . '</td>                     
                      <td class="text-center">' . $org_formatted . '</td>  
                      <td class="text-center">' . $pname_formatted . '</td>
                      <td class="text-center">' . $spname_formatted . '</td>  
                      <td class="text-center">' . $head_formatted . '</td>
                      <td class="text-center">' . $creditor_display_formatted . '</td>
                      <td class="text-center textblue">' . $patty_acc_number . '</td>
                      <td class="text-center textblue">' . $req_amount . '</td>
                      <td class="text-center">' . $expense_tgt_dt . '</td>
                      <td class="text-center">' . $ref_no_formatted . '</td>
                      <td class="text-center textblue">' . $total_amount . '</td>
                      <td class="text-center" style="background:'.$balance_bg.'; color:'.$balance_text.'; font-weight:bold;">
                            '.number_format($balance_amount, 2).'
                      </td>
                      <td class="text-center">' . ($createdby_formatted ? $createdby_formatted : 'Not Available') . '</td>
                      <td class="text-center">' . $created_on . '</td> 
                      <td><span style="color:red;">' . $stage_formatted . '</span></td>
                      <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
                      <td><span style="'.$stg_cl .'"><b>' .($data ? $data_formatted : 'No One assign to this'). '</b></span></td> ' . $dynamic_td . '';
                     
                    //==========================================================================

                      $viewUrl = 'patty_payment_view.php?id=' . $fetch->patty_pay_id . '&pg_type=' . $pg_type;
                      $editUrl = 'edit_form.php?id=' . $fetch->patty_pay_id;
                      $output .= '<td class="text-center">';
                      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                                      <i class="fa-solid fa-eye"></i> View
                                    </a>'; 
                          if ((($stat == '0' && ($fetch->patty_approve_by == NULL || $fetch->patty_approve_by == '' || $fetch->patty_approve_by == 0))
                                    || $stat == '3'))
                          {
                            $output .= '
                            <a href="' . $editUrl . '" class="btn btn-warning btn-xs mb-1 mr-1"><i class="fa-solid fa-pen"></i> Edit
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
