<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include_once('../../../approvalmatrixfunction.php');

  if (session_id() == "") {
        session_start();
  }
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $limit     = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
  $page      = isset($_POST['page']) ? (int)$_POST['page'] : 1;
  if (isset($_POST['page']) ? (int)$_POST['page'] : 1) {
    if ($page > 1) {
      $start = (($_POST['page'] - 1) * $limit);
      $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
    } else {
          $start = 0;
    }
  } else if (isset($_SESSION['pgNum'])) {
    if (isset($_POST['start']) && $_POST['start'] == 0) {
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
  $pcount   = isset($_POST['pcount']) ? $_POST['pcount'] : 0;

  $_SESSION['maxRow'] = $limit;
  $_SESSION['pgNum']  = $page;
  $_SESSION['pg_type']= $pg_type;

  $statement  = mysqli_query($con, $query);
  $total_data = mysqli_num_rows($statement);
  
  $output  = "";
  $output1 = "";


  // for transport credit limit approval page 
  if($pageName == "trns_crdt_lmt") {

      $url    = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
      $menuid = getMenuById($con, $url);

      if ($total_data > 0) {
        $i           = $start + 1;
        $sl          = 0;
        $all_prj_arr = [];

        while ($fetch = mysqli_fetch_object($statement)) {
          
          $unique_id      = $fetch->unique_id       ?: 'NA';
          $transport_name = $fetch->transport_name  ?: 'NA';
          $fromdt         = $fetch->fromdt          ?: 'NA';
          $exp_dt         = $fetch->exp_dt          ?: 'NA';
          $req_amount     = $fetch->trnsprt_crdt_lmt_amnt ?: 'NA';

          $createdby  = !empty(getAllemployeedetails($con, $fetch->created_by)) 
                          ? getAllemployeedetails($con, $fetch->created_by) 
                          : "Not Available";
          $created_on = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') 
                          ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) 
                          : '0000-00-00';

          $sessionid       = $_SESSION['ERP_SESS_ID'];
          $stat            = $fetch->approve_status;
          $stage_no        = $fetch->stage_no;
          $dt              = $fetch->created_on;
          $datefomat       = getdateformat($con);
          $dts             = date($datefomat, strtotime($dt));
          $refid           = $fetch->id;
          $empid           = $fetch->created_by;
          $deptid          = getdeptid($con, $empid);
          $project_id      = $fetch->prj_id;
          $subproj_id      = $fetch->sub_prj_id;
          $request_amount  = $fetch->trnsprt_crdt_lmt_amnt;
          $organization_id = $fetch->org_id;

          $table           = "fin_transport_credit_lmt_histry";
          $fieldname       = "trnsprt_crdt_lmt_id";
          $refcolmn        = "aprv_status";
          $getfield        = "remark";
          $stage_nm        = "stage_no";
          $main_table_nm   = "fin_transport_credit_lmt";
          $statuscol       = "approve_status";
          $stagenocol      = "stage_no";
          $hstg_nm         = "stage_no";
          $dtlsapprovercol = "approve_by";
          $group_id_nm     = "group_id";

          $where    = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
          $group_id = getDbResult($con, $group_id_nm, $table, $where);

          // Get current row's approver directly (no array accumulation)
          $employeeid = getapprover(
                          $con, $menuid, $stage_no, $stat, $project_id, 
                          $subproj_id, $deptid, $request_amount, $empid, 
                          $table, $fieldname, $refid, $refcolmn, $hstg_nm, 
                          $dtlsapprovercol, $organization_id, $group_id_nm, $group_id
                        );

          // For status
          $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
          $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $refcolmn, $request_amount);

          // For stage
          if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->final_approved_by'"));
            $data    = "Approved By $upfetch->fullname";
          } else {
            $data = ($stat == 0 || $stat == 2)
              ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $main_table_nm, $statuscol, $stagenocol)
              : statuswithother($con, 'fin_transport_credit_lmt_histry', 'trnsprt_crdt_lmt_id', $fetch->id, $stat, 'approve_by', 'aprv_status');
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

          $default  = [
            'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
            'stage' => 'color:#696cff'
          ];

          $colors   = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;
          $st_style = $colors['style'];
          $stg_cl   = $colors['stage'];

          $viewUrl = 'transport_crdt_lmt_view.php?id=' . $fetch->id . '&pg_type=' . $pg_type;

          if ($pg_type == 'pending') {
            // FIX: Use $employeeid directly instead of $approver_array[0]
            $approver_values = explode(',', $employeeid);
            if (in_array($sessionid, $approver_values)) {
              $all_prj_arr[] = array(
                "slno"            => $i,
                "unique_id"       => $unique_id,
                "transport_name"  => $transport_name,
                "exp_dt"          => $exp_dt,
                "fromdt"          => $fromdt,
                "req_amount"      => $req_amount,
                "createdby"       => $createdby,
                "created_on"      => $created_on,
                "stageremark"     => $stageremark,
                "status_all"      => '<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                "data_all"        => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
                "action_html_all" => '<a href="'.$viewUrl.'">
                                        <button type="button" class="btn btn-success btn-xs mb-1">
                                          <i class="fa-solid fa-eye"></i> View
                                        </button>
                                      </a>',
              );
              $i++;
            }
          } else {
              
            $all_prj_arr[] = array(
              "slno"            => $i,
              "unique_id"       => $unique_id,
              "transport_name"  => $transport_name,
              "exp_dt"          => $exp_dt,
              "fromdt"          => $fromdt,
              "req_amount"      => $req_amount,
              "createdby"       => $createdby,
              "created_on"      => $created_on,
              "stageremark"     => $stageremark,
              "status_all"      => '<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
              "data_all"        => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
              "action_html_all" => '<a href="'.$viewUrl.'">
                                      <button type="button" class="btn btn-success btn-xs mb-1">
                                        <i class="fa-solid fa-eye"></i> View
                                      </button>
                                    </a>',
            );
            $i++;
          }

        } // end while
      } // end if total_data > 0
     
      $ke  = $sl = 0;
      $end = $limit * $page;

      if($total_data > 0){
        foreach ($all_prj_arr as $key => $value) {
          $sl++;  
          if($ke >= $start && $ke < $end){
            $output .= '<tr class="text-center">
                          <td>'.$sl.'</td> 
                          <td>'.$value['unique_id'].'</td>    
                          <td>'.$value['transport_name'].'</td>  
                          <td>'.$value['fromdt'].'</td>
                          <td>'.$value['exp_dt'].'</td>                                     
                          <td class="textb">'.$value['req_amount'].'</td>                                                      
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
        if($sl == 0){
          $output .= '<tr><td colspan="12" style="color:red;"><center>Record Not Found</center></td></tr>';
        } 
      } else {
        $output .= '<tr><td colspan="12" style="color:red;"><center>Record Not Found</center></td></tr>';
      }

  } // end pageName check


  $string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";
      
  $output1 .= '
  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
  <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
      <div class="pagination-container">
          <nav>
              <ul class="pagination">';

  $total_links   = ceil($sl / $limit);
  $previous_link = '';
  $next_link     = '';
  $page_link     = '';
  $page_array    = array();

  if($total_links > 4) {
    if($page < 5) {
      for($count = 1; $count <= 5; $count++) {
        $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
    } else {
      $end_limit = $total_links - 5;
      if($page > $end_limit) {
        $page_array[] = 1;
        $page_array[] = '...';
        for($count = $end_limit; $count <= $total_links; $count++) {
          $page_array[] = $count;
        }
      } else {
        $page_array[] = 1;
        $page_array[] = '...';
        for($count = $page - 1; $count <= $page + 1; $count++) {
          $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
      }
    }
  } else {
    for($count = 1; $count <= $total_links; $count++) {
      $page_array[] = $count;
    }
  }

  for($count = 0; $count < count($page_array); $count++) { 
    if($page == $page_array[$count]) {
      $page_link .= '
      <li class="page-item active">
        <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
      </li>';

      $previous_id = $page_array[$count] - 1;
      if($previous_id > 0) {
        $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
      } else {
        $previous_link = '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
      }

      $next_id = $page_array[$count] + 1;
      if($next_id >= $total_links) {
        $next_link = '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
      } else {
        $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
      }

    } else {
      if($page_array[$count] == '...') {
        $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
      } else {
        $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
      }
    }  
  }

  $output1 .= $previous_link . $page_link . $next_link;
  $output1 .= '</ul>
          </nav>
      </div>
  </div>';

  $response["tbl"] = $output;

  if($pageName == "PTI Apprv") {
    $response["pgHtml"] = '';
  } else {
    $response["pgHtml"] = $output1;
  }

  echo json_encode($response);
?>