<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php');
  include_once('get_head.php');
  include_once('fetch_payee_name.php');


  function breakWords($text, $limit = 2){
      $words = explode(' ', $text);
      return implode('<br>', array_map(function($chunk){
          return implode(' ', $chunk);
      }, array_chunk($words, $limit)));
  }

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
  $pcount = $_POST['pcount'];

  $_SESSION['maxRow'] = $limit;
  $_SESSION['pgNum'] = $page;
  $_SESSION['pg_type'] = $pg_type;


  $statement = mysqli_query($con, $query);
  $total_data = mysqli_num_rows($statement);
  
  $output = "";
  $output1 = "";

   
  // for extension approval page 
    if($pageName == "all_bank") {
      $url = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
        $i = $start + 1;
        $sl = 0;
        while ($fetch = mysqli_fetch_object($statement)) {
          
        /***************** */   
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
        $patty_pay_id        = $fetch->patty_pay_id  ?: 'NA';
        $unique_id           = $fetch->unique_id  ?: 'NA';
        
        $getRefNo     = mysqli_query($con, "SELECT GROUP_CONCAT(DISTINCT je.ref_no ORDER BY je.id SEPARATOR ', ') AS ref_no , SUM(jh.total_amount) AS total_amount FROM exp_journal_expenditure_orginal eo INNER JOIN exp_journal_entry je ON je.id = eo.journal_id INNER JOIN exp_jrnl_hstry jh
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
        $createdby        = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
        $created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
        $head             =  getHeadName($con, $fetch->head);
        $creditor_display = getpartynmFromotherhead($con, $fetch->head, $fetch->payment_creditor);
        $expense_tgt_dt   = ($fetch->expense_tgt_dt && $fetch->expense_tgt_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->expense_tgt_dt)): 'NA';
        ////////////////////////////////////////////////////////////////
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
          $approver_array  = array();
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

          // $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
          $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
          $approver_array[] = $employeeid;

          // For status...
          $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
          $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);


          // For stage...
          if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_pay_approve_by'"));
            $data = "Approved By $upfetch->fullname";
          } else {
            $data = ($stat == 0 || $stat == 2)
              ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id,$maintable, $maintbl_status, $maintbl_stage)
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

            $colors   = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;
            $st_style = $colors['style'];
            $stg_cl = $colors['stage'];

            $viewUrl = 'patty_payment_view.php?id=' . $patty_pay_id . '&pg_type=' . $pg_type;

            $creditor_display_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $creditor_display);
            $createdby_formatted        = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $createdby);       
            
            $org_formatted    = breakWords($organisation, 2);
            $pname_formatted  = breakWords($pname, 3);
            $spname_formatted = breakWords($spname, 3);
            $data_formatted   = breakWords($data, 3);
            $stage_formatted  = breakWords($stageremark, 3);
            $head_formatted   = breakWords($head, 2);
            $ref_no_formatted   = breakWords($ref_no, 2);

            ////////////////////////////////////////////////////////////////
            if ($pg_type == 'pending'){
              $approver_values = explode(',', $approver_array[0]);
              if (in_array($sessionid, $approver_values) ) {
                $all_prj_arr[] = array(
                  "slno"                 =>$id,  
                  "unique_id"            =>$unique_id,               
                  "payment_request_for"  =>$payment_request_for,
                  "pay_type"             =>$pay_type,
                  "organisation"         =>$org_formatted, 
                  "pname"                =>$pname_formatted,
                  "spname"               =>$spname_formatted,
                  "head"                 =>$head,   
                  "creditor_display"     =>$creditor_display_formatted,                 
                  "patty_acc_number"     =>$patty_acc_number, 
                  "req_amount"           =>$req_amount, 
                  "expense_tgt_dt"       =>$expense_tgt_dt,  
                  "ref_no"               =>$ref_no_formatted,  
                  "total_amount"         =>$total_amount,  
                  "balance_amount"       =>$balance_amount, 
                  "createdby"            =>$createdby_formatted,
                  "created_on"           =>$created_on,
                  "stageremark"          =>$stageremark,                 
                  "status_all"           =>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                  "data_all"             =>'<span style="'.$stg_cl .'"><b>' . $data_formatted . '</b></span>',
                  "action_html_all"      => '<a href="'.$viewUrl.'">
                                                            <button type="button" class="btn btn-success btn-xs mb-1">
                                                              <i class="fa-solid fa-eye"></i> View
                                                            </button>
                                                          </a>',                  
                );
                $i++;
              }
            }else {
                $all_prj_arr[] = array(
                  "slno"                 =>$id,    
                  "unique_id"            =>$unique_id,               
                  "payment_request_for"  =>$payment_request_for,
                  "pay_type"             =>$pay_type,
                  "organisation"         =>$org_formatted, 
                  "pname"                =>$pname_formatted,
                  "spname"               =>$spname_formatted,
                  "head"                 =>$head,   
                  "creditor_display"     =>$creditor_display_formatted,                 
                  "patty_acc_number"     =>$patty_acc_number, 
                  "req_amount"           =>$req_amount,   
                  "expense_tgt_dt"       =>$expense_tgt_dt,  
                  "ref_no"               =>$ref_no_formatted, 
                  "total_amount"         =>$total_amount,  
                  "balance_amount"       =>$balance_amount, 
                  "createdby"            =>$createdby_formatted,
                  "created_on"           =>$created_on,
                  "stageremark"          =>$stageremark,               
                  "status_all"           =>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                  "data_all"             =>'<span style="'.$stg_cl .'"><b>' . $data_formatted . '</b></span>',
                  "action_html_all"      => '<a href="'.$viewUrl.'">
                                                            <button type="button" class="btn btn-success btn-xs mb-1">
                                                              <i class="fa-solid fa-eye"></i> View
                                                            </button>
                                                          </a>',   
                );
                  $i++;
              }
            }
        }

      $ke = $sl = 0;
      $end = $limit * $page;
      if($total_data > 0){
        foreach ($all_prj_arr as $key => $value) {
          $sl++;  
          if($ke>=$start && $ke<$end){
            $output .='<tr class="text-center">
                        <td>'.$sl.'</td> 
                        <td>'.$value['unique_id'].'</td>                                           
                        <td>'.$value['payment_request_for'].'</td>
                        <td>'.$value['pay_type'].'</td>     
                        <td>'.$value['organisation'].'</td>
                        <td>'.$value['pname'].'</td> 
                        <td>'.$value['spname'].'</td>  
                        <td>'.$value['head'].'</td>                                                                   
                        <td>'.$value['creditor_display'].'</td>  
                        <td class="textb">'.$value['patty_acc_number'].'</td> 
                        <td class="textb">'.$value['req_amount'].'</td>  
                        <td>'.$value['expense_tgt_dt'].'</td> 
                        <td>'.$value['ref_no'].'</td>      
                        <td class="textb">'.$value['total_amount'].'</td>
                        <td style="background-color:'.$balance_bg.'; color:'.$balance_text.'; font-weight:bold;">
                            '.number_format($value['balance_amount'], 2).'
                        </td>                                               
                        <td>'.$value['createdby'].'</td>
                        <td>'.$value['created_on'].'</td>  
                        <td>'.$value['stageremark'].'</td>                    
                        <td>'.$value['status_all'].'</td>                  
                        <td class="text-left">'.$value['data_all'].'</td>
                        <td class="side">'.$value['action_html_all'].'</td>
                      </tr>';
          }
          $ke++;
        }
        if($sl==0){
          $output .='<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
        } 
      }else{
        $output .='<tr><td colspan="15" style="color:red;"><center>Record Not Found</center></td></tr>';
      }
                
    } 
   // end here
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