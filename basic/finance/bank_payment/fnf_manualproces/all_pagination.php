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
      $url = 'finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending';
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      //error_log("Total Data Found: $total_data");
      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {
       
        $settlement_unique_id = $fetch->settlement_unique_id ?: 'NA';
        $organisation         = $fetch->organisation ?: 'NA';
        $pname                = $fetch->pname ?: 'NA';
        $spname               = $fetch->spname ?: 'NA';
        $final_amount         = $fetch->final_amount ?: 'NA';
        $settlement_remark    = $fetch->settlement_remark ?: 'NA';
        $account_no           = $fetch->account_no ?: 'NA';
        $banknm               = $fetch->banknm ?: 'NA';
        $domtic_ifsc          = $fetch->domtic_ifsc ?: 'NA';
        $branchnam            = $fetch->branchnam ?: 'NA';
        $benecode             = $fetch->benecode ?: 'NA';
        $sub_type             = 'EMPLOYEE ADVANCE';
        $reg_id             = $fetch->reg_id ?: 'NA';

        $empname       = !empty(getAllemployeedetails($con, $fetch->emp_id, true)) ? getAllemployeedetails($con, $fetch->emp_id, true) : "Not Available";
        $createdby     = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
        $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';

        ////////////////////////////////////////////////////////////////
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->banking_status;
        $stage_no        = $fetch->bank_stage; 
         //echo"$stage_no";exit;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_manualpro_fnf_approvalhis";
        $fieldname       = "manualfnf_id";
        $refid           = $fetch->id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->emp_id;
        $deptid          = $fetch->department_id;
        $approver_array  = array();
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = $final_amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->organization_id;

        $maintable       = 'hr_fnf_settlements';
        $maintbl_status  = 'banking_status';
        $maintbl_stage   = 'bank_stage';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);
        
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
        if ($status == "Histrory Remark Not Available" || empty($status)) {
          if ($fetch->banking_status == 0) {
            $status = "Raised";
          }
        }

        // For stage...       
          if ($stat == 1) {
              $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->bank_approveby'"));
              $data = "Approved By $upfetch->fullname";
          } else {
            $data = ($stat == 0 || $stat == 2)
              ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
              : statuswithother($con, 'fin_manualpro_fnf_approvalhis', 'manualfnf_id', $fetch->id, $stat, 'act_prsn','appr_status');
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

        $org_formatted         = breakWords($organisation, 2);
        $pname_formatted       = breakWords($pname, 1);
        $spname_formatted      = breakWords($spname, 1);
        $data_formatted        = breakWords($data, 3);
        $createdby_formatted   = breakWords($createdby, 3);
        $created_on_formatted  = breakWords($created_on, 1);       
        $empname_formatted     = breakWords($empname, 3);


        /////////////////////////////////////////////////////////////////////

        $all_menu      = ['all','all_inprogress','all_approve','all_pending','all_recheck','all_hold','all_reject'];
        $approval_menu = ['pending','recheck','hold'];
        $report_menu = ['auto_matching', 'manual_matching'];
        $output .= '<tr>
                      <td class="text-center">' . $i++ . '</td>                                   
                      <td class="text-center">' . $org_formatted . '</td>
                      <td class="text-center textb">' . $settlement_unique_id . '</td>
                      <td class="text-center">' . $createdby_formatted . '</td>
                      <td class="text-center">' . $created_on_formatted . '</td>                    
                      <td class="text-center">' . $settlement_remark . '</td>
                      <td class="text-center textb">' . $empname_formatted . '</td>
                      <td class="text-center">' . $pname_formatted . '</td>
                      <td class="text-center">' . $spname_formatted . '</td>
                      <td class="text-center textb">' . $final_amount . '</td>
                      <td class="text-center textb">' . $empname_formatted . '</td> 
                      <td class="text-center textb">' . $account_no . '</td>
                      <td class="text-center ">' . $banknm . '</td>
                      <td class="text-center">' . $branchnam . '</td>
                      <td class="text-center">' . $domtic_ifsc . '</td>
                      <td class="text-center textb">' . $sub_type . '</td> 
                      <td class="text-center textb">' . $benecode . '</td>                  
                      <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
                      <td><span style="'.$stg_cl .'"><b>' . $data_formatted . '</b></span></td>';
                     
                    /////////////////////////////////////////////////////////
                      $viewUrl = '../../../hr/fnf/fnf_manage/fnf_view.php?id=' . $fetch->id .'&emp_id=' . $fetch->emp_id .'&amp;reg_id=' . $reg_id .'&pg_type=' . urlencode($pg_type);
                      $output .= '<td class="text-center">';

                      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1">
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
