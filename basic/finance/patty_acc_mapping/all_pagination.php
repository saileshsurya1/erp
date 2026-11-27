<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');
  include_once('function.php');
  // require_once('../function.php');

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
      $url = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {


       
        $acc_name           = $fetch->acc_name?: 'NA';
        $acc_number         = $fetch->acc_number?: 'NA';
        $bank_branch        = $fetch->bank_branch?: 'NA';
        $organisation       = $fetch->organisation  ?: 'NA';
        $pname              = $fetch->pname  ?: 'NA';
        $spname             = $fetch->spname  ?: 'NA';
        $maxtransit_limit   = $fetch->maxtransit_limit  ?: 'NA';
        $remark             = $fetch->remark  ?: 'NA';
        $active_status      = $fetch->active_status?: 'NA';
        $unique_id          = $fetch->unique_id?: 'NA';
        //$active_status      = ($fetch->active_status == '1') ? 'Active' : 'Deactive';

        if ($fetch->active_status == '1') {
            $active_status = '<span style="color: green; font-weight: bold;">Active</span>';
        } else {
            $active_status = '<span style="color: red; font-weight: bold;">Deactive</span>';
        }

        

        if ($fetch->acc_type == 1) {
            $acc_type = 'Bank';
        } elseif ($fetch->acc_type == 2) {
            $acc_type = 'Working Capital';
        } else {
            $acc_type = 'NA';
        } 

        $hist = null;   //  FIX 1
        if ($fetch->patty_appr_status == 6) {
            $hist = getApprovedHistory($con, $fetch->patty_id);
        }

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

        // Max Limit
        $maxtransit_limit = ($hist && !empty($hist->old_maxtransit_limit))? $hist->old_maxtransit_limit: $fetch->maxtransit_limit;

        // Created By
        $createdby = ($hist && !empty($hist->old_created_by))
            ? getAllemployeedetails($con, $hist->old_created_by)
            : getAllemployeedetails($con, $fetch->created_by);

        // // Created On
        $created_on = ($hist && !empty($hist->old_created_on))
            ? date('d-m-Y H:i:s', strtotime($hist->old_created_on))
            : date('d-m-Y H:i:s', strtotime($fetch->created_on));

        
        $upload_file        = $fetch->upload_file ?: 'NA';    
        if (!empty($upload_file) && $upload_file != 'NA') {
            $folder_path = ($fetch->bulk_import == 2) ? 'uploads/excel/' : 'uploads/image/';
            $file_url = SITE_URL . '/basic/finance/patty_request/' . $folder_path . $upload_file;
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

        $isRejected   = ($stat == 6);
        $hasEditTrail  = (!empty($fetch->edit_version) && (int)$fetch->edit_version !== 0);


        if ($isRejected && $hasEditTrail) {
          $status = getLatestApprovedStatus($con, $refid);

        }else{
          $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
        }
        
        
        // For stage...
        if ($isRejected  && $hasEditTrail) {
          $empRes = mysqli_query($con,  "SELECT fullname FROM mstr_emp WHERE id = '{$hist->old_approve_by}' LIMIT 1");
            $empRow = mysqli_fetch_object($empRes);
            $data = "Approved By " . ($empRow->fullname);
        }

         // For stage...
        elseif  ($stat == 1) {
          $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_approve_by'"));
          $data = "Approved By $upfetch->fullname";
        }
         else {
          $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id,$maintable, $maintbl_status, $maintbl_stage)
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

        $displayStat = ($isRejected && $hasEditTrail) ? 1 : $stat;
        $colors   = isset($ColorOptions[$displayStat]) ? $ColorOptions[$displayStat] : $default;

          $st_style = $colors['style'];
          $stg_cl = $colors['stage'];

        // }


        /////////////////////////////////////////////////////////////////////

        $all_menu      = ['all','all_inprogress','all_approve','all_pending','all_recheck','all_hold','all_reject'];
        $approval_menu = ['pending','recheck','hold'];
        $report_menu = ['auto_matching', 'manual_matching'];

        $acc_operator_name_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $acc_operator_name);
        $oper_nm_names_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $oper_nm);
        $createdby_formatted = preg_replace('/((?:[^,]*,){2})/', '$1<br>', $createdby);

        $output .= '<tr>                     
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center">' . $unique_id . '</td>
                      <td class="text-center textb">' . $acc_number . '</td>
                      <td class="text-center">' . $acc_name . '</td>
                      <td class="text-center">' . $bank_branch . '</td>
                      <td class="text-center">' . $organisation . '</td>                        
                      <td class="text-center">' . $acc_type . '</td>
                      <td class="text-center">' . $maxtransit_limit . '</td>
                      <td class="text-center">' . $acc_operator_name_formatted . '</td>  
                      <td class="text-center">' . $oper_nm_names_formatted . '</td>                     
                      <td class="text-center">' . ($createdby_formatted ?: 'Not Available') . '</td>
                      <td class="text-center">' . $created_on . '</td> 
                      <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>                      
                      <td><span style="'.$stg_cl .'"><b>' .($data ?: 'No One assign to this'). '</b></span></td>
                      <td class="text-center">' . $active_status . '</td>';
                    /////////////////////////////////////////////////////////

                      $viewUrl = 'patty_view.php?id=' . $fetch->patty_id . '&pg_type=' . $pg_type;
                      $editUrl = 'patty_request_form.php?id=' . $fetch->patty_id;
                      $output .= '<td class="text-center">';
                      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                                      <i class="fa-solid fa-eye"></i> View
                                    </a>'; 
                        if (($stat != '6' && $stat != '4') || ($stat == '6' && (int)$fetch->edit_version !== 0))
                          {
                            $output .= '
                            <a href="' . $editUrl . '" class="btn btn-warning btn-xs mb-1 mr-1"><i class="fa-solid fa-pen"></i> Edit
                            </a>';
                        }
                          if ($pg_type == 'my' && $fetch->created_by == $sessionid && 
                              ($fetch->patty_appr_status == 1 || ($fetch->patty_appr_status == 6 && (int)$fetch->edit_version > 0))) {                          if ($fetch->active_status == 1) {
                              $output .= '<button class="btn btn-danger btn-xs mb-1 status-toggle-btn"
                                            data-id="' . $fetch->patty_id . '" data-status="0">
                                            <i class="fa-solid fa-ban"></i> Deactive
                                          </button>';
                          } else {
                              $output .= '<button class="btn btn-primary btn-xs mb-1 status-toggle-btn"
                                              data-id="' . $fetch->patty_id . '" data-status="1">
                                              <i class="fa-solid fa-power-off"></i> Active
                                            </button>';
                          }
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
