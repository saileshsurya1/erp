<?php
require_once('../../auth.php');
require_once('../../config.php');

function calculateTotalAmounts($con, $vnd_id,$j_o_no) {
      $totalApprovedAmount = 0.0;
      $totalPendingAmount = 0.0;

      $query = "SELECT x.payreq_dt, x.payreq_status, x.payreq_amt  FROM `fin_all_pay_request` x  INNER JOIN `fin_payment_request_vendor` y ON y.payreq_id = x.pay_request_id  WHERE x.request_for LIKE 'Vendor'  AND y.vendornm = '$vnd_id' AND y.jobodrnum = '$j_o_no' AND  x.payreq_status !='6' ";  

      $result = mysqli_query($con, $query);
      if ($result) {
          while ($res = mysqli_fetch_object($result)) {
              // Add to approved amount (with date condition)
              if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01') {
                  $totalApprovedAmount += $res->payreq_amt;
              }
              // Add to pending amount (without date condition)
              if ($res->payreq_status != '1' ) {
                  $totalPendingAmount += $res->payreq_amt;
              }
          }
      }
      return [
          'totalApprovedAmount' => $totalApprovedAmount ?: '0.0',
          'totalPendingAmount' => $totalPendingAmount ?: '0.0',
      ];

      //return $query;
  }


  function calculateAssignedAmounts($table,$col_name, $vnd_id,$j_o_no, $request_for, $paid_amount_column, $con) {
      $sql = " SELECT x.id AS EntId,  x.$paid_amount_column AS PaidAmnt,   y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE x.$col_name = '$vnd_id' AND x.jobodr_num='$j_o_no'  AND y.trnscto = '$request_for' AND y.trnsc_type = 'Debit'  AND y.pay_approval_stat NOT IN ('3', '6')";
      
      $sqAssignEnt = mysqli_query($con, $sql);
      $amounts = [
          'AssignAllAmount' => 0.0,
          'AssignPendingAmount' => 0.0,
          'AssignApprovedAmount' => 0.0
      ];
  
      if ($sqAssignEnt) {
          while ($res = mysqli_fetch_object($sqAssignEnt)) {
              $PaidAmnt = $res->PaidAmnt;
              $PayRequestNum = $res->PayRequestNum;
              $PayRequestId = $res->PayRequestId;
              $AssignStatus = $res->pay_approval_stat;
              $BankTranscDate = $res->BankTranscDate;
  
              // Add to pending by default, unless it is an approved record
              if ($AssignStatus != '2') {
                  $amounts['AssignPendingAmount'] += $PaidAmnt;
              } else if ($AssignStatus == '2') {
                  $amounts['AssignApprovedAmount'] += $PaidAmnt;
              } 
              if($BankTranscDate > '2024-01-01') {
                  // For approved payments, check if BankTranscDate and PayRequest conditions are met
                  if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                      $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum'";
                      $sqlCheckResult = mysqli_query($con, $sqlCheck);
                      if ($sqlCheckResult) {
                          while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                              $payreq_dt = $resCheck->payreq_dt;
                              // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                              if ($payreq_dt > '2024-01-01') {
                                  $amounts['AssignAllAmount'] += $PaidAmnt;
                              }
                          }
                      }
                  }
              }
          }
      }
      return $amounts;
  }

$action = $_REQUEST['action'];
//print_r($_POST); exit();
if ($action == "jo_list") {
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

    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;

    $output = "";
    $output1 = "";
    $wherecon = "";
    $wherecon1 = "";
    $all_data_arr = array();

    $vendor_name = $_POST['vendor_name'];
    $project = $_POST['project'];
    $subproject = $_POST['subproject'];
    $job_id = $_POST['job_id'];
    $from_dt = $_POST['from_dt'];
    $to_dt = $_POST['to_dt'];
    $searchall = trim($_POST['search_input_all']);
    $tab_listdata =  $_POST['tab_listdata'];

    if ($vendor_name != "") {
        $wherecon .= "AND a.id = '$vendor_name'";
    } else if ($project != "") {
        $wherecon .= "AND z.id ='$project'";
    } else if ($subproject != "") {
        $wherecon .= "AND f.id ='$subproject'";
    }  else if ($job_id != "") {
        $wherecon .= "AND x.jon ='$job_id'";
    }else {
        $wherecon .= "";
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`jondt`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
    }
    //- for all search
    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                // Successfully parsed the date
                $searchall1 = $date->format('Y-m-d');
                  $wherecon .= " AND (DATE(x.jondt) = '$searchall1' 
                               OR DATE(c.approve_date) = '$searchall1')
                              ";

                $is_date = true;
                break;
            }
        }
        if (!$is_date) {

            $wherecon .= " AND (
                    z.pname LIKE '%$searchall%' OR 
                    f.spname LIKE '%$searchall%' OR 
                    a.vendor_name LIKE '%$searchall%' OR   
                    x.jon LIKE '%$searchall%' OR   
                    p.total_amnt LIKE '%$searchall%' 
                    
                )";
        }
    }
    
    $col = $_POST['col'];
    $ord = $_POST['ord'];

    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }

    $test = "SELECT
    z.pname, 
    f.spname,
    a.vendor_name as vndrnm,
    p.total_amnt,
    MAX(c.approve_date) AS approve_date, -- Use MAX to get the latest approve_date
    x.*, 
    y.*
FROM 
    prj_joborder_req x 
    LEFT JOIN prj_joborder_req_dtls p ON x.uniqval = p.uniqcode	 
    LEFT JOIN prj_dpr_subwork y ON x.jon = y.jo_no  
    LEFT JOIN prj_dpr_work w ON y.unique_id = w.unique_id
    LEFT JOIN prj_project z ON x.proj_id = z.id 
    LEFT JOIN prj_subproject f ON p.sub_proj_id = f.id 
    LEFT JOIN prj_vendor a ON x.vendor = a.id  
    LEFT JOIN jon_cancel_aprrove c ON x.job_req_no = c.jon_id  

WHERE 
       x.first_stage_approve='1' 
    AND x.second_stage_approve='1' 
    AND x.jon!='' 
    AND x.jo_status!='0'  
    $wherecon  
 GROUP BY x.jon  $order_by";

    $filter_query = $test . ' LIMIT ' . $start . ', ' . $limit;

    $result1 = mysqli_query($con, $test);
    $total_data = mysqli_num_rows($result1);
    $result = mysqli_query($con, $filter_query);

    if ($total_data > 0) {
        $i = $start + 1;
        // Initialize counter
        $output = '';
    
        if ($result->num_rows > 0) {
            while ($row = mysqli_fetch_object($result)) {
                $uniqval = $row->uniqval;
                $vnd_id =  $row->vendor;
                $ssq = mysqli_query($con, "SELECT sub_proj_id, SUM(total) as tot FROM prj_joborder_req_dtls WHERE uniqcode='$uniqval'");
                $ro = mysqli_fetch_object($ssq);
                $totval = $ro->tot;
                $subproj = $ro->sub_proj_id;

                if ($row->joborder_type == 1) {
                    $jobtype = 'Normal Job Order';
                } else if ($row->joborder_type == 2) {
                    $jobtype = 'Rate Contract';
                } else if ($row->joborder_type == 3) {
                    $jobtype = 'Aditional Job order';
                } else if ($row->joborder_type == 4) {
                    $jobtype = 'Loose Type Job order';
                } else if ($row->joborder_type == 5) {
                    $jobtype = 'Job Order without rate';
                } else if ($row->joborder_type == 6) {
                    $jobtype = 'Aditional Job order without rate';
                } else if ($row->joborder_type == 7) {
                    $jobtype = 'Loose Type Job order without rate';
                }

                $jon = $row->jon;
                $subproj = $row->subproj;

                if ($joborder_type == 2 || $joborder_type == 3 || $joborder_type == 6 || ($joborder_type == 1 && $ptype == "Corporate") || ($joborder_type == 5 && $ptype == "Corporate")) {
                    $wrkvalqry = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON  x.unique_id = y.unique_id WHERE x.sub_prj_id=$subproj  AND x.jo_no=$jon AND x.status='1' AND activity LIKE '%Completed%' AND y.status='1'");
                    $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
                    $avwrkval = $wrkvalress['work_value'];
                    if (is_null($avwrkval)) {
                        $wrkvalqry2 = mysqli_query($con, "SELECT SUM(x.work_value) as work_value FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work y ON x.unique_id = y.unique_id WHERE  x.sub_prj_id=$subproj  AND x.jo_no=$jon AND x.status='1' AND y.status='1'");
                        $wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
                        $avwrkval = $wrkvalress2['work_value'];
                    }
                } else {

                    $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN ( SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id ) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id =$subproj AND  a.jo_no = $jon AND  a.status = '1' AND a.activity LIKE '%Completed%' AND b.approve = '1' ORDER BY b.unique_id");

                    //$testing=2;
                    $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
                    $avwrkval = $wrkvalress['work_value'];
                }

                // $get_can = mysqli_query($con, "SELECT c.* FROM  jon_cancel_aprrove c WHERE jon_id='$jon' order by jon_id DESC");
                // $get_cancel = mysqli_fetch_object($get_can);
                // $cancel_date = $get_cancel->approve_date;

                $totalAmounts = calculateTotalAmounts($con, $vnd_id, $jon);   // Call the function to get total approved and pending amounts
                // Store the combined results in your variables
                $JObReqApvAmountV = $totalAmounts['totalApprovedAmount'];
                $JObReqPendingAmountV = $totalAmounts['totalPendingAmount'];
                $vendorAmounts = calculateAssignedAmounts('fin_payment_entry_vendor', 'vndrnm', $vnd_id, $jon, 'Vendor', 'paid_amnt', $con);

                //Paid amunt against jo
                $AssignAllAmountVenJob = $vendorAmounts['AssignAllAmount'];

                $AssignPendingAmountVenJob = $vendorAmounts['AssignPendingAmount'];
                $AssignApvAmountVenJob = $vendorAmounts['AssignApprovedAmount'];


                $TotPendingBnkImprt = $JObReqApvAmountV - ($AssignAllAmountVenJob);
                if ($TotPendingBnkImprt < 0) $TotPendingBnkImprt = 0;

                ///9900-0--0

                //inprocess Amount
                $TotJoWiseImpsAmnt = $TotPendingBnkImprt + $AssignPendingAmountVenJob + $JObReqPendingAmountV;

                // Append row to output
                $output .= '<tr>
                    <td>' . $i . '</td>  
                    <td>' . date('d-m-Y', strtotime($row->jondt)) . '</td>                  
                    <td>' . $jon . '</td>
                    <td>' . $jobtype . '</td>
                    <td>' . $row->pname . '</td>
                    <td>' . $row->spname . '</td>
                    <td>' . $row->vndrnm . '</td>
                    <td>' . $totval . '</td>
                    <td>' . $avwrkval . '</td>

                    <td class="text-center">' . ($row->jo_status == '2' ? '<span style="color: #c23611;">Close</span>' : '<span style="color: #c23611;">Cancel</span>') . '</td>                   
                    <td>' . date('d-m-Y', strtotime($row->approve_date)) . '</td>  
                    <td>' . $AssignAllAmountVenJob . '</td>
  
                    <td class="text-center">
                        <a href="job_order_report.php?id=' . $jon . '" class="btn btn-success btn-xs">View</a>
                    </td>
                </tr>';

                $i++;
            }
        }
    } else {
        $output .= '<tr><td colspan="17" style="color:red;"><center>Record Not Found</center></td></tr>';
    }

    //echo $table_data;
    //echo $count_num ;
    //changes end here 

    $end = $limit * $page;
    $string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

    $output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
        <div class="pagination-container">
            <nav>
                <ul class="pagination">';

    $total_links = ceil($total_data / $limit);
    $previous_link = '';
    $next_link = '';
    $page_link = '';

    //echo $total_links;

    if ($total_links > 4) {
        if ($page < 5) {
            for ($count = 1; $count <= 5; $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        } else {
            $end_limit = $total_links - 5;
            if ($page > $end_limit) {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $end_limit; $count <= $total_links; $count++) {
                    $page_array[] = $count;
                }
            } else {
                $page_array[] = 1;
                $page_array[] = '...';
                for ($count = $page - 1; $count <= $page + 1; $count++) {
                    $page_array[] = $count;
                }
                $page_array[] = '...';
                $page_array[] = $total_links;
            }
        }
    } else {
        for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
        }
    }

    for ($count = 0; $count < count($page_array); $count++) {
        if ($page == $page_array[$count]) {
            $page_link .= '
                            <li class="page-item active">
                              <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
                            </li>';

            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                $previous_link = '
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Previous</a>
                                </li>
                              ';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                $next_link = '
                                <li class="page-item disabled">
                                    <a class="page-link" href="#">Next</a>
                                </li>';
            } else {
                $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
        } else {
            if ($page_array[$count] == '...') {
                $page_link .= '
                            <li class="page-item disabled">
                                <a class="page-link" href="#">...</a>
                            </li>';
            } else {
                $page_link .= '
                            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>';
            }
        }
    }

    $output1 .= $previous_link . $page_link . $next_link;
    $output1 .= '
                </ul>
            </nav>
        </div>
    </div>
</div>';

    //$response["tbl"] = $d;
    //$response["tbl"] = $query ;
    $response["tbl"] = $output;
    $response["pgHtml"] = $output1;
    echo json_encode($response);
}
