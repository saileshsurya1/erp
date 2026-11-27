<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 align="center">Job Order Cancel Report </h2>
    </div>');
$mpdf->setFooter('{PAGENO}');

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
if ($action == "jo_list") {

    $wherecon = "";
    $wherecon1 = "";
   
    // $creator = $_REQUEST['creator'];
    $vendor_name = $_REQUEST['vendor_name'];
    $project = $_REQUEST['project'];
    $subproject = $_REQUEST['subproject'];
    $job_id = $_REQUEST['job_id'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $searchall = trim($_REQUEST['search_input_all']);
    $tab_listdata =  $_REQUEST['tab_listdata'];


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
                              OR DATE(c.approve_date) = '$searchall1') ";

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


    $query = "SELECT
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
       $wherecon  GROUP BY x.id DESC   ";


    $result = mysqli_query($con, $query);
    if (!$result) {
        die('SQL Error: ' . mysqli_error($con));
    }

    // Generate PDF content
?>
    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse; font-family: Arial; font-size: 11px;">
        <thead>
            <tr>
                <th>SL</th>
                <th>JO. Date</th>
                <th>JO. No</th> 
                 <th>Job Order Type</th>
                <th>Project</th>
                <th>Sub Project</th>
                <th>Vendor Name</th>
                <th>Amount</th>
                <th>Work update Amount</th> 
                <th>Status</th>  
                <th>cancel Date</th> 
                <th>Paid Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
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

                    $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) AS work_value FROM prj_dpr_subwork a JOIN ( SELECT unique_id, MAX(approve) AS approve FROM prj_dpr_work GROUP BY unique_id ) b ON a.unique_id = b.unique_id WHERE a.sub_prj_id = $subproj AND  a.jo_no = $jon AND a.status = '1' AND a.activity LIKE '%Completed%' AND b.approve = '1' ORDER BY b.unique_id");

                    //$testing=2;
                    $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
                    $avwrkval = $wrkvalress['work_value'];
                }
                $get_can = mysqli_query($con, "SELECT * FROM  jon_cancel_aprrove WHERE jon_id='$jon' order by jon_id DESC");
                $get_cancel = mysqli_fetch_object($get_can);
                $cancel_date = $get_cancel->approve_date;
                
                $totalAmounts = calculateTotalAmounts($con, $vnd_id, $jon);    // Call the function to get total approved and pending amounts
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


                 echo'<tr>
                 <td>' . $i . '</td>  
                 <td>' . date('d-m-Y', strtotime($row->jondt)) . '</td>     
                 <td>' . $jon . '</td>
                 <td>' . $jobtype . '</td>   
                 <td>' . $row->pname . '</td>
                 <td>' . $row->spname . '</td>
                 <td>' . $row->vndrnm . '</td> 
                 <td class="text-center">' . $totval . '</td>
                 <td class="text-center">' . $avwrkval . '</td>   
                 <td class="text-center">' . ($row->jo_status == '2' ? '<span style="color: #c23611;">Close</span>' : '<span style="color: #c23611;">Cancel</span>') . '</td>                   
                    <td>' . date('d-m-Y', strtotime($cancel_date)) . '</td>  
                    <td>' . $AssignAllAmountVenJob . '</td>

             </tr>';
             
             $i++;
            }

            ?>
       </tbody>
    </table> 
<?php
    $html = ob_get_contents();
    ob_end_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $stylesheet = '<style>
            table {
                border-collapse: collapse;
                width: 100%;
            }
            th, td {
                border: 1px solid black;

                text-align: left;
            }
            th {
                background-color: #bce8f1;
            }

        </style>';

    $mpdf->WriteHTML($stylesheet, 1);

    // send the captured HTML from the output buffer to the mPDF class for processing.
    $mpdf->WriteHTML($html, 2);
    // D is for download, I is for browser output, F is for local save, S is to return as string.
    $mpdf->Output('Job_Order_Cancel.pdf', 'D');
}
?>