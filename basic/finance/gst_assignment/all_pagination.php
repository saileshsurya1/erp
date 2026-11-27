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
      $url = "finance/gst_input_output/all_gst_inout_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
      $i = $start + 1;
      while ($fetch = mysqli_fetch_object($statement)) {
       
        $gstin_of_supplier  = $fetch->gstin_of_supplier?: 'NA';
        $trade_legal_name   = $fetch->trade_legal_name?: 'NA'; 
        $invoice_number     = $fetch->invoice_number  ?: 'NA';
        $invoice_type       = $fetch->invoice_type  ?: 'NA';
        $invoice_value      = $fetch->invoice_value  ?: 'NA';
        $place_of_supply    = $fetch->place_of_supply  ?: 'NA';
        $reverse_charge     = $fetch->reverse_charge  ?: 'NA';
        $taxable_value      = $fetch->taxable_value  ?: 'NA';
        $igst               = $fetch->igst  ?: 'NA';
        $cgst               = $fetch->cgst  ?: 'NA';
        $sgst               =  $fetch->sgst  ?: 'NA';
        $cess               =  $fetch->cess  ?:'-';
        $return_period      =  $fetch->return_period  ?: 'NA';
        //$filing_date        =  $fetch->filing_date  ?: 'NA';
        $reason             =  $fetch->reason  ?: 'NA';
        $tax_rate           =  $fetch->tax_rate  ?: 'NA';
        $source             =  $fetch->source  ?: 'NA';
        $mcreated_by        = $fetch->mcreated_by;
        

        $created_by_id = $fetch->created_by;
        $createdby     = !empty(getAllemployeedetails($con, $created_by_id, true)) ? getAllemployeedetails($con, $created_by_id, true) : "Not Available";
        $filing_date   = (!empty($fetch->filing_date) && $fetch->filing_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->filing_date)) : '0000-00-00';
        $invoice_date  = (!empty($fetch->invoice_date) && $fetch->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->invoice_date)) : '0000-00-00';
        $irn_date      = (!empty($fetch->irn_date) && $fetch->irn_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->irn_date)) : '0000-00-00';
        $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
      
        ////////////////////////////////////////////////////////////////
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->gst_appr_status;
        $stage_no        = $fetch->gst_stage_no;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_gst_inout_approval";
        $fieldname       = "gst_inout_id";
        $refid           = $fetch->gst_inout_id;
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
        $maintable       = 'fin_gst_inout';
        $maintbl_status  = 'gst_appr_status';
        $maintbl_stage   = 'gst_stage_no';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);   

        
        
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->gst_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
          $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_gst_inout_approval', 'gst_inout_id', $fetch->gst_inout_id, $stat, 'act_prsn','appr_status');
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


        // }

        /////////////////////////////////////////////////////////////////////

        $all_menu      = ['all','all_inprogress','all_approve','all_pending','all_recheck','all_hold','all_reject'];
        $approval_menu = ['pending','recheck','hold'];
        $report_menu   = ['auto_matching', 'manual_matching'];

        
        $trade_legal_formatted = breakWords($trade_legal_name, 1);
        $data_formatted        = breakWords($data, 3);
        $stageremark_formatted = breakWords($stageremark, 2);
        $createdby_formatted   = breakWords($createdby, 3);
        $created_on_formatted  = breakWords($created_on, 1);


        $output .= '<tr>                     
                      <td class="text-center">' . $i++ . '</td>
                      <td class="text-center textb">' . $gstin_of_supplier . '</td>
                      <td class="text-center">' . $trade_legal_formatted . '</td>
                      <td class="text-center textb">' . $invoice_number . '</td>
                      <td class="text-center">' . $invoice_type . '</td>
                      <td class="text-center textb">' . $invoice_date . '</td>
                      <td class="text-center textb">' . $invoice_value . '</td>
                                      
                      <td class="text-center">' . $place_of_supply . '</td>
                      <td class="text-center">' . $taxable_value . '</td>
                      <td class="text-center textb">' . $igst . '</td>                    
                      <td class="text-center textb">' . $cgst . '</td>
                      <td class="text-center textb">' . $sgst . '</td>
                      <td class="text-center textb">' . $cess . '</td>                     

                       <td class="text-center">' . $filing_date . '</td>    
                      <td class="text-center">' . $createdby_formatted . '</td>
                      <td class="text-center">' . $created_on_formatted . '</td> 
                      <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
                      <td><span style="'.$stg_cl .'"><b>' . $data_formatted. '</b></span></td>';
                     
                    /////////////////////////////////////////////////////////

                      $viewUrl = 'gstinout_view.php?id=' . $fetch->gstexcel_id . '&pg_type=' . $pg_type;
                      $manual_match = 'gstmatch_raise.php?id=' . $fetch->iTTd . '&gstexcel_id=' . $fetch->gstexcel_id;
                      if ($pg_type == 'pendingmanual') {
                        $output .= '<td class="text-center">';                    
                        $output .= '<a href="' . $manual_match . '" class="btn btn-danger btn-xs mb-1 mr-1">
                                      <i class="fa-solid fa-eye"></i> Manual Match
                                    </a>';
                      }
                          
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
