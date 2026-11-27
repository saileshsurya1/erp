<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');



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
      $url = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
        $i = $start + 1;
        $sl = 0;
        while ($fetch = mysqli_fetch_object($statement)) {
          
        /***************** */   
        $patty_id           = $fetch->patty_id?: 'NA';    
        $acc_name           = $fetch->acc_name?: 'NA';
        $acc_number         = $fetch->acc_number?: 'NA';
        $bank_branch        = $fetch->bank_branch?: 'NA';
        $organisation       = $fetch->organisation  ?: 'NA';
        $pname              = $fetch->pname  ?: 'NA';
        $spname             = $fetch->spname  ?: 'NA';
        $maxtransit_limit   = $fetch->maxtransit_limit  ?: 'NA';
        $remark             = $fetch->remark  ?: 'NA';
        $unique_id          = $fetch->unique_id?: 'NA';
        $acc_operator_name  = !empty(getAllemployeedetails($con, $fetch->acc_operator_name )) ? getAllemployeedetails($con, $fetch->acc_operator_name) : "Not Available";

        if ($fetch->acc_type == 1) {
            $acc_type = 'Bank';
        } elseif ($fetch->acc_type == 2) {
            $acc_type = 'Working Capital';
        } else {
            $acc_type = 'NA';
        }

        if ($fetch->active_status == '1') {
            $active_status = '<span style="color: green; font-weight: bold;">Active</span>';
        } else {
            $active_status = '<span style="color: red; font-weight: bold;">Deactive</span>';
        }

        $created_by_id = $fetch->created_by;
        $createdby     = !empty(getAllemployeedetails($con, $created_by_id)) ? getAllemployeedetails($con, $created_by_id) : "Not Available";
        $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
        
        $upload_file        = $fetch->upload_file ?: 'NA';    
        if (!empty($upload_file) && $upload_file != 'NA') {
            $folder_path = ($fetch->bulk_import == 2) ? 'uploads/excel/' : 'uploads/image/';
            $file_url = SITE_URL . '/basic/finance/patty_cash/patty_acc_mapping/' . $folder_path . $upload_file;
            $upload_file_link = '<a href="' . $file_url . '" target="_blank" style="color:blue;text-decoration:underline;">'
                                . basename($upload_file) . '</a>';
        } else {
            $upload_file_link = 'No file uploaded';
        }


        ////////////////////////////////////////////////////////////////
          $sessionid       = $_SESSION['ERP_SESS_ID'];
          $stat            = $fetch->patty_appr_status;
          $stage_no        = $fetch->patty_stage_no;
          $dt              = $fetch->created_on;
          $datefomat       = getdateformat($con); //D-M-Y
          $dts             = date($datefomat, strtotime($dt));
          $table           = "fin_patty_cash_approval";
          $fieldname       = "patty_id";
          $refid           = $fetch->patty_id;
          $refcolmn        = "appr_status";
          $getfield        = "stage_remark";
          $empid           = $fetch->created_by;
          $deptid          = getdeptid($con, $empid);
          $approver_array  = array();
          $project_id      = $fetch->prj_id;
          $subproj_id      = $fetch->subprj_id;
          $request_amount  = $fetch->maxtransit_limit;
          $hstg_nm         = "stage_no";
          $dtlsapprovercol = "act_prsn";
          $organization_id = $fetch->org_id;

          $maintable       = 'fin_patty_cash';
          $maintbl_status  = 'patty_appr_status';
          $maintbl_stage   = 'patty_stage_no';

          $group_id_nm = "group_id";
          $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
          $group_id = getDbResult($con, $group_id_nm, $table, $where);

          //=================================show account opertor
          $operatorIds = ($hist && !empty($hist->old_acc_operator_name))? $hist->old_acc_operator_name: $fetch->acc_operator_name;
          $acc_operator_names = [];
          foreach (explode(',', $operatorIds) as $empId) {
              $empId = trim($empId);
              if (!empty($empId)) {
                  $empName = getAllemployeedetails($con, $empId);
                  if ($empName) {
                      $acc_operator_names[] = $empName;
                  }
              }
          }
          $acc_operator_name = '';
          foreach ($acc_operator_names as $key => $name) {
              $acc_operator_name .= ($key + 1) . '. ' . $name . '<br>';
          }

          //===================================================================
          //=================================show operator name (oper_nm)
          $operNmIds = ($hist && !empty($hist->old_oper_nm)) ? $hist->old_oper_nm : $fetch->oper_nm;
          $oper_nm_names = [];
          foreach (explode(',', $operNmIds) as $empId) {
              $empId = trim($empId);
              if (!empty($empId)) {
                  $empName = getAllemployeedetails($con, $empId);
                  if ($empName) {
                      $oper_nm_names[] = $empName;
                  }
              }
          }
          $oper_nm = '';
          foreach ($oper_nm_names as $key => $name) {
              $oper_nm .= ($key + 1) . '. ' . $name . '<br>';
          }
          //=========================================================
          $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id,$maintable, $maintbl_status, $maintbl_stage);                   
          $approver_array[] = $employeeid;

          // For status...
            $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

          // For stage...
           if ($stat == 1) {
              $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_approve_by'"));
              $data = "Approved By $upfetch->fullname";
            } else {
              $data = ($stat == 0 || $stat == 2)
                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id)
                : statuswithother($con, 'fin_patty_cash_approval', 'patty_id', $fetch->patty_id, $stat, 'act_prsn','appr_status');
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

            $viewUrl = 'patty_view.php?id=' . $patty_id . '&pg_type=' . $pg_type;

            $acc_operator_name_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $acc_operator_name);
            $oper_nm_names_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $oper_nm);
            $createdby_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $createdby);


            // print_r($appfirstid);
            // echo "**1**". $menuid."**2**". $stage_no."**3**". $stat."**4**". $prj_id."**5**". $subprj_id."**6**". $dptid."**7**". $createdby_id."**8**"; exit();
            if ($pg_type == 'pending'){
              $approver_values = explode(',', $approver_array[0]);
              if (in_array($sessionid, $approver_values) ) {
                $all_prj_arr[] = array(
                  "slno"                 =>$id,  
                  "unique_id"            =>$unique_id,               
                  "acc_number"           =>$acc_number,
                  "acc_name"             =>$acc_name,
                  "bank_branch"          =>$bank_branch, 
                  "organisation"         =>$organisation,                 
                  "acc_type"             =>$acc_type,   
                  "maxtransit_limit"     =>$maxtransit_limit,                 
                  "acc_operator_name"    =>$acc_operator_name_formatted, 
                  "oper_nm_names"        =>$oper_nm_names_formatted, 
                  "active_status"        =>$active_status,                                           
                  "createdby"            =>$createdby_formatted,
                  "created_on"           =>$created_on,
                  
                  "status_all"      =>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                  "data_all"        =>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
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
                  "slno"                 =>$id,    
                  "unique_id"            =>$unique_id,               
                  "acc_number"           =>$acc_number,
                  "acc_name"             =>$acc_name,
                  "bank_branch"          =>$bank_branch, 
                  "organisation"         =>$organisation,                
                  "acc_type"             =>$acc_type,   
                  "maxtransit_limit"     =>$maxtransit_limit,                
                  "acc_operator_name"    =>$acc_operator_name_formatted, 
                  "oper_nm_names"        =>$oper_nm_names_formatted,  
                  "active_status"        =>$active_status,                                        
                  "createdby"            =>$createdby_formatted,
                  "created_on"           =>$created_on,
                  
                  "status_all"      =>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                  "data_all"        =>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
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
                        <td>'.$value['unique_id'].'</td>                                           
                        <td class="textb">'.$value['acc_number'].'</td>
                        <td>'.$value['acc_name'].'</td>     
                        <td>'.$value['bank_branch'].'</td>
                        <td>'.$value['organisation'].'</td>                                                                                           
                        <td>'.$value['acc_type'].'</td>  
                        <td>'.$value['maxtransit_limit'].'</td> 
                        <td>'.$value['acc_operator_name'].'</td>  
                        <td>'.$value['oper_nm_names'].'</td>                                                                             
                        <td>'.$value['createdby'].'</td>
                        <td>'.$value['created_on'].'</td>                     
                        <td>'.$value['status_all'].'</td>                                        
                        <td class="text-left">'.$value['data_all'].'</td>
                        <td>'.$value['active_status'].'</td>  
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