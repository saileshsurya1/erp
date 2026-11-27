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

  if (session_id() == "") {
        session_start();
  }
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $limit     = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
  $page      = (isset($_POST['page']) && is_numeric($_POST['page']))? (int)$_POST['page']: 1;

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
  $query    = $_POST['query'];
  $pageName = $_POST['pageName'];
  $pg_type  = $_POST['pg_type'];
  $pcount   = $_POST['pcount'] ?? '';

  $_SESSION['maxRow'] = $limit;
  $_SESSION['pgNum'] = $page;
  $_SESSION['pg_type'] = $pg_type;

  $statement = mysqli_query($con, $query);
  $total_data = mysqli_num_rows($statement);
  
  $output = "";
  $output1 = "";
   
  //===================================================================
    if($pageName == "all_bank") {
      $url = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
        $i = $start + 1;
        $sl = 0;
        while ($fetch = mysqli_fetch_object($statement)) {
          
          $bank_id            = $fetch->bank_id?: 'NA';
          $match_id            = $fetch->match_id?: 'NA';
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
          $description        =  $fetch->description  ?: 'NA';
          $fbi_id             =  $fetch->fbi_id  ?: 'Not Found';
          $details_id         =  $fetch->details_id  ?:'-';
          $pr_num             =  $fetch->pr_num  ?: 'Not Found';
          $payment_mode       =  $fetch->payment_mode  ?: 'Not Found';
          $new_utr            =  $fetch->new_utr  ?: 'Not Found';
          $manual_unique_id   =  $fetch->manual_unique_id  ?: 'Not Found';


          $created_by_id = $fetch->manual_created_by;
          $createdby     = !empty(getAllemployeedetails($con, $created_by_id, true)) ? getAllemployeedetails($con, $created_by_id, true) : "Not Available";
          $manual_created_on    = (!empty($fetch->manual_created_on) && $fetch->manual_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->manual_created_on)) : '0000-00-00';
          
          $upload_file        = $fetch->upload_file ?: 'NA';    
          if (!empty($upload_file) && $upload_file != 'NA') {
              $folder_path = ($fetch->bulk_import == 2) ? 'uploads/excel/' : 'uploads/image/';
              $file_url = SITE_URL . '/basic/finance/payment/single_bank_upload/' . $folder_path . $upload_file;
              $upload_file_link = '<a href="' . $file_url . '" target="_blank" style="color:blue;text-decoration:underline;">'
                                  . basename($upload_file) . '</a>';
          } else {
              $upload_file_link = 'No file uploaded';
          }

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

          $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
          $approver_array[] = $employeeid;

          //======================================= For status...
            $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

          //============================================ For stage...
            if ($stat == 1) {
                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manual_approve_by'"));
                $data = "Approved By $upfetch->fullname";
            } else {
                $data = ($stat == 0 || $stat == 2)
                     ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                    : statuswithother($con, 'single_manual_statement_history', 'manual_id', $fetch->match_id, $stat, 'act_prsn','appr_status');
            }

          //===================================== Status and Stage color 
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

            $viewUrl = 'manual_statement_view.php?id=' . $fetch->bank_id . '&manual_id=' . $fetch->match_id . '&pg_type=' . $pg_type;
            
            $org_formatted        = breakWords($organisation, 2);
            $pname_formatted      = breakWords($pname, 2);
            $spname_formatted     = breakWords($spname, 2);
            $data_formatted       = breakWords($data, 3);
            $createdby_formatted  = breakWords($createdby, 3);
            $createdon_formatted  = breakWords($manual_created_on, 1);
            $trnction_date_format = breakWords($transaction_date, 1);
            $utr_number_format    = breakLetters($utr_number, 15);

           //=================================================================
            if ($pg_type == 'all_pending'){
              $approver_values = explode(',', $approver_array[0]);
              if (in_array($sessionid, $approver_values) ) {
                $all_prj_arr[] = array(
                  "slno"                 =>$i,
                  "manual_unique_id"     =>$manual_unique_id,
                  "details_id"           =>$details_id,
                  "fbi_id"               =>$fetch->import_id,
                  "pr_num"               =>$pr_num, 
                  "payment_mode"         =>$payment_mode,
                  "utr_number"           =>$utr_number_format,
                  "amount_type"          =>$amount_type,
                  "amount"               =>$amount, 
                  "bulk_import"          =>$bulk_import,
                  "organisation"         =>$org_formatted,
                  "pname"                =>$pname_formatted,
                  "spname"               =>$spname_formatted, 
                  "bank_account_name"    =>$bank_account_name,
                  "transaction_date"     =>$trnction_date_format,
                  "account_number"       =>$account_number,
                  "to_account_number"    =>$to_account_number,
                  "upload_file"          =>$upload_file_link,                        
                  "createdby"            =>$createdby_formatted,
                  "created_on"           =>$createdon_formatted,
                  
                  "status_all"      =>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                  "data_all"        =>'<span style="'.$stg_cl .'"><b>' . $data_formatted . '</b></span>',
                  "action_html_all" => '<a href="'.$viewUrl.'">
                                                            <button type="button" class="btn btn-success btn-xs mb-1">
                                                              <i class="fa-solid fa-eye"></i> View
                                                            </button>
                                                          </a>',                  
                );
                $i++;
              }
            }else {
                $all_prj_arr[] = array(
                  "slno"                 =>$i,
                  "manual_unique_id"     =>$manual_unique_id,
                  "details_id"           =>$details_id,
                  "fbi_id"               =>$fetch->import_id,
                  "pr_num"               =>$pr_num, 
                  "payment_mode"         =>$payment_mode,
                  "utr_number"           =>$utr_number_format,
                  "amount_type"          =>$amount_type,
                  "amount"               =>$amount, 
                  "bulk_import"          =>$bulk_import,
                  "organisation"         =>$org_formatted,
                  "pname"                =>$pname_formatted,
                  "spname"               =>$spname_formatted, 
                  "bank_account_name"    =>$bank_account_name,
                  "transaction_date"     =>$trnction_date_format,
                  "account_number"       =>$account_number,
                  "to_account_number"    =>$to_account_number,
                  "upload_file"          =>$upload_file_link,                        
                  "createdby"            =>$createdby_formatted,
                  "created_on"           =>$createdon_formatted,
                  
                  "status_all"      =>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                  "data_all"        =>'<span style="'.$stg_cl .'"><b>' . $data_formatted . '</b></span>',
                  "action_html_all" => '<a href="'.$viewUrl.'">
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
                        <td>'.$value['manual_unique_id'].'</td>
                        <td>'.$value['details_id'].'</td>
                        <td>'.$value['fbi_id'].'</td>
                        <td>'.$value['pr_num'].'</td>                                                                   
                        <td>'.$value['payment_mode'].'</td> 
                        <td class="textb">'.$value['utr_number'].'</td>  
                        <td>'.$value['amount_type'].'</td>  
                        <td class="textb">'.$value['amount'].'</td>
                        <td>'.$value['bulk_import'].'</td>
                        <td>'.$value['organisation'].'</td>
                        <td>'.$value['pname'].'</td>
                        <td>'.$value['spname'].'</td>                                                                                                                                                                      
                        <td>'.$value['bank_account_name'].'</td>  
                        <td>'.$value['transaction_date'].'</td>  
                        <td class="textb">'.$value['account_number'].'</td>
                        <td class="textb">'.$value['to_account_number'].'</td>  
                        <td>'.$value['upload_file'].'</td>                                
                        <td>'.$value['createdby'].'</td>
                        <td>'.$value['created_on'].'</td>                     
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

$total_links   = ceil($sl/$limit);
$previous_link = '';
$next_link     = '';
$page_link     = '';
$page_array    = [];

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