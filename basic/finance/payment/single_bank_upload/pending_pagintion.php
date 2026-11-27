<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php');

  // error_reporting(E_ALL);
  // ini_set('display_errors', 1);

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
  $query    = $_POST['query'];
  $pageName = $_POST['pageName'];
  $pg_type  = $_POST['pg_type'];
  $pcount   = $_POST['pcount'] ?? '';

  $_SESSION['maxRow']  = $limit;
  $_SESSION['pgNum']   = $page;
  $_SESSION['pg_type'] = $pg_type;

  $statement = mysqli_query($con, $query);
  $total_data = mysqli_num_rows($statement);
  
  $output = "";
  $output1 = "";

  // for extension approval page 
    if($pageName == "all_bank") {
      $url = 'finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending';
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
        $i = $start + 1;
        $sl = 0;
        while ($fetch = mysqli_fetch_object($statement)) {
          
          /***************** */
          //for data fetching...
        $bank_id            = $fetch->bank_id?: 'NA';
        $bank_account_name  = $fetch->bank_account_name?: 'NA';
        $organisation       = $fetch->organisation?: 'NA';        
        $pname              = $fetch->pname  ?: 'NA';
        $spname             = $fetch->spname  ?: 'NA';
        $bulk_import        = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');        
        $transaction_date   = !empty($fetch->transaction_date) && $fetch->transaction_date != '0000-00-00' && $fetch->transaction_date != '0000-00-00 00:00:00'? date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) : 'NA';        
        $description        = $fetch->description  ?: 'NA';
        
        $upload_file        = $fetch->upload_file ?: 'NA';    
        if (!empty($upload_file) && $upload_file != 'NA') {
            $folder_path = ($fetch->bulk_import == 2) ? 'uploads/excel/' : 'uploads/image/';
            $file_url = SITE_URL . '/basic/finance/payment/single_bank_upload/' . $folder_path . $upload_file;
            $upload_file_link = '<a href="' . $file_url . '" target="_blank" style="color:blue;text-decoration:underline;">'
                                . basename($upload_file) . '</a>';
        } else {
            $upload_file_link = 'No file uploaded';
        }

        $created_by_id = $fetch->created_by;
        $createdby     = !empty(getAllemployeedetails($con, $created_by_id, true)) ? getAllemployeedetails($con, $created_by_id, true) : "Not Available";
        $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
        

          $sessionid       = $_SESSION['ERP_SESS_ID'];
          $stat            = $fetch->bank_statement_app_status;
          $stage_no        =  $fetch->bank_statemen_stage_no;
          $dt              = $fetch->created_on;
          $datefomat       = getdateformat($con); //D-M-Y
          $dts             = date($datefomat, strtotime($dt));
          $table           = "single_statement_details_history";
          $fieldname       = "single_statement_id";
          $refid           = $fetch->bank_id;
          $refcolmn        = "appr_status";
          $getfield        = "stage_remark";
          $empid           = $fetch->created_by;
          $deptid          = getdeptid($con, $empid);
          $approver_array  = array();
          $project_id      = $fetch->project_id;
          $subproj_id      = $fetch->subproject_id;
          $request_amount  = $fetch->amount;
          $hstg_nm         = "stage_no";
          $dtlsapprovercol = "act_prsn";
          $organization_id = $fetch->organization_id;
          $maintable       = 'single_statement_main_details';
          $maintbl_status  = 'bank_statement_app_status';
          $maintbl_stage   = 'bank_statemen_stage_no';


          $group_id_nm = "group_id";
          $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
          $group_id    = getDbResult($con, $group_id_nm, $table, $where);


          $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
          $approver_array[] = $employeeid;

          // For status...
            $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

          // For stage...
            if ($stat == 1) {
                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->bank_statemen_approve_by'"));
                $data = "Approved By $upfetch->fullname";
            } else {
                $data = ($stat == 0 || $stat == 2)
                    ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                    : statuswithother($con, 'single_statement_details_history', 'single_statement_id', $fetch->id, $stat, 'act_prsn','appr_status');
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

            $viewUrl = 'bank_upload_view.php?id=' . $fetch->bank_id .'&pg_type=' . $pg_type;

            $org_formatted        = breakWords($organisation, 2);
            $pname_formatted      = breakWords($pname, 1);
            $spname_formatted     = breakWords($spname, 1);
            $data_formatted       = breakWords($data, 3);
            $createdby_formatted  = breakWords($createdby, 3);
            $createdon_formatted  = breakWords($created_on, 1);
            

            //////////////////////////////////////////////////////////
            if ($pg_type == 'pending'){
              $approver_values = explode(',', $approver_array[0]);
              if (in_array($sessionid, $approver_values) ) {
                $all_prj_arr[] = array(
                  "slno"                 =>$i,
                  "organisation"         =>$org_formatted,
                  "pname"                =>$pname_formatted,
                  "spname"               =>$spname_formatted, 
                  "bank_account_name"    =>$bank_account_name,
                  "bulk_import"          =>$bulk_import,  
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
                  "organisation"         =>$org_formatted,
                  "pname"                =>$pname_formatted,
                  "spname"               =>$spname_formatted, 
                  "bank_account_name"    =>$bank_account_name,
                  "bulk_import"          =>$bulk_import,  
                  "upload_file"          =>$upload_file_link,            
                  "createdby"            =>$createdby_formatted,
                  "created_on"           =>$createdon_formatted,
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
                        <td>'.$value['organisation'].'</td>
                        <td>'.$value['pname'].'</td>
                        <td>'.$value['spname'].'</td>                                                                   
                        <td>'.$value['bulk_import'].'</td> 
                        <td>'.$value['bank_account_name'].'</td>  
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