<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');
  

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
      $url = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {
       
        $erp_gst_num    = $fetch->erp_gst_num ?: 'NA';
        $bill_type      = $fetch->bill_type ?: 'NA';
        $party_name     = $fetch->party_name ?: 'NA';
        $spname         = $fetch->spname ?: 'NA';
        $sname          = $fetch->sname ?: 'NA';
        $erp_invoice_number = $fetch->erp_invoice_number ?: 'NA';
        $erp_invoice_value  = $fetch->erp_invoice_value ?: 'NA';
        $req_no         = $fetch->req_no ?: 'NA';
        $invoice_date       = (!empty($fetch->invoice_date) && $fetch->invoice_date != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->invoice_date)) : '0000-00-00';
        $bill_type_arr = [
              1 => 'Supplier',
              2 => 'Vendor',
              3 => 'Transporter'
          ];

        $bill_type = $bill_type_arr[$fetch->bill_type];
        //$gstexcel_id = $fetch->gstexcel_id;
        $gst_manual_id = $fetch->gst_manual_id;

        $createdby        = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
        $created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';

      
        ////////////////////////////////////////////////////////////////
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->manual_gst_appr_status;
        $stage_no        = $fetch->manual_gst_stageno;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_manual_erpgst_histry";
        $fieldname       = "gst_manual_id";
        $refid           = $fetch->gst_manual_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->created_by;
        $deptid          = getdeptid($con, $empid);
        $stage_nm        = "stage_no";
        $statuscol       = "appr_status";
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = '';
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->org_id;
        $maintable       = 'fin_manual_erpgst';
        $maintbl_status  = 'manual_gst_appr_status';
        $maintbl_stage   = 'manual_gst_stageno';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);   
        
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manual_gst_approveby'"));
            $data = "Approved By $upfetch->fullname";
        } else {
          $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_manual_erpgst_histry', 'gst_manual_id', $fetch->gst_manual_id, $stat, 'act_prsn','appr_status');
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstg_nm, $refcolmn, $request_amount);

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


        // }


        /////////////////////////////////////////////////////////////////////

        $all_menu      = ['all','all_inprogress','all_approve','all_pending','all_recheck','all_hold','all_reject'];
        $approval_menu = ['pending','recheck','hold'];
        $report_menu   = ['auto_matching', 'manual_matching'];

        
        $party_name_formatted  = breakWords($party_name, 2);
        $data_formatted        = breakWords($data, 3);
        $stageremark_formatted = breakWords($stageremark, 2);
        $createdby_formatted   = breakWords($createdby, 3);
        $created_on_formatted  = breakWords($created_on, 1);


        $output .= '<tr>                     
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center">' . $req_no . '</td>
                      <td class="text-center">' . $erp_gst_num . '</td>
                      <td class="text-center">' . $bill_type . '</td>  
                      <td class="text-center">' . $party_name_formatted . '</td>
                      <td class="text-center">' . $erp_invoice_number . '</td>
                      <td class="text-center">' . $erp_invoice_value . '</td>
                      <td class="text-center">' . $created_on_formatted . '</td> 
                      <td class="text-center">' . $createdby_formatted . '</td> 
                      <td><span style="color:red;">' . $stageremark_formatted . '</span></td>
                      <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
                      <td><span style="'.$stg_cl .'"><b>' . $data_formatted. '</b></span></td>';
                     
                    /////////////////////////////////////////////////////////

                      $viewUrl = 'gstmanual_view.php?id=' . $fetch->gst_manual_id . '&pg_type=' . $pg_type . '&eid=' . $fetch->bulk_excel_gstid;
                      $editUrl = 'gstmatch_raise.php?id=' . $gst_manual_id.'&gstexcel_id=' . $fetch->bulk_excel_gstid;
                      $output .= '<td class="text-center">';
                      $output .= '<a href="' . $viewUrl . '" class="btn btn-success btn-xs mb-1 mr-1">
                                      <i class="fa-solid fa-eye"></i> View
                                    </a>'; 
                        if($pg_type === 'my' || $pg_type === 'my_recheck' || $pg_type === 'all_edit'){
                          if ((($stat == '0')
                                    || $stat == '3'))
                          {
                            $output .= '
                            <a href="' . $editUrl . '" class="btn btn-warning btn-xs mb-1 mr-1"><i class="fa-solid fa-pen"></i> Edit
                            </a>';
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
