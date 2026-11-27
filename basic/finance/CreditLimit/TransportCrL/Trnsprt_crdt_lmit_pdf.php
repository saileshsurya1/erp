<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('get_head.php');
include_once('fetch_payee_name.php');


error_log("Starting Patty_cash_Request_pdf.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
    if (!$con) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed");
    }

    $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    $mpdf->setFooter('{PAGENO}');


    $mpdf->SetWatermarkImage("../123.jpg");
    $mpdf->showWatermarkImage = true;
    $mpdf->watermarkImageAlpha = 0.1;
    $mpdf->watermarkImgBehind = true;
    $mpdf->watermarkImageSize = 28;



    // Log POST parameters
    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query = isset($_POST["query"]) ? $_POST["query"] : '';
    error_log("POST parameters: pg_type=$pg_type");




    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Patty Cash Request Deatils PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="req_no" class="text-center sorting">Request No</th>
                            <th id="pay_req" class="text-center sorting">Payment Req.For</th>
                            <th id="pay_type" class="text-center sorting">Payment Type</th>
                            <th id="org" class="text-center sorting">Organisation</th>
                            <th id="Project" class="text-center sorting">Project</th>
                            <th id="sub_p" class="text-center sorting">Sub Project</th>
                            <th id="head" class="text-center sorting">Head</th>
                            <th id="pay_credited" class="text-center sorting">Payment Credited To</th> 
                            <th id="patty_acc_no" class="text-center sorting">PattyCash Account No</th>   
                            <th id="amount" class="text-center sorting">Amount</th> 
                            <th id="req_by" class="text-center sorting">Created By</th>
                            <th id="req_on" class="text-center sorting">Created On</th>
                            <th id="ass_status" class="text-center sorting">Assignment Status</th>
                            <th id="status" class="text-center sorting">Approval Status</th>
                            <th id="stage" class="text-center sorting">Pending With</th>  
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        error_log("Final query: $query");
                        $result = mysqli_query($con, $query);


                        if (!$result) {
                            error_log("Query failed: " . mysqli_error($con));
                            die("Query failed: " . mysqli_error($con));
                        }
                        error_log("Rows returned: " . mysqli_num_rows($result));

                        $i = 1;
                        $j = 1;
                        $url = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {
                            error_log("Processing row: " . json_encode($fetch));

                            $payment_request_for = ($fetch->payment_request_for == '1') ? 'Patty Cash' : 'NA';
                            $bank_branch         = $fetch->bank_branch?: 'NA';
                            $organisation        = $fetch->organisation  ?: 'NA';
                            $pname               = $fetch->pname  ?: 'NA';
                            $spname              = $fetch->spname  ?: 'NA';
                            $head                = $fetch->head  ?: 'NA';
                            $patty_acc_number    = $fetch->patty_acc_number  ?: 'NA';
                            $patty_operator      = $fetch->patty_operator?: 'NA';
                            $patty_maxlimit      = $fetch->patty_maxlimit?: 'NA';
                            $req_amount          = $fetch->req_amount  ?: 'NA';
                            $unique_id           = $fetch->unique_id  ?: 'NA';

                            if ($fetch->acc_type == 1) {
                                $acc_type = 'Bank';
                            } elseif ($fetch->acc_type == 2) {
                                $acc_type = 'Working Capital';
                            } else {
                                $acc_type = 'NA';
                            } 

                            if ($fetch->payment_type == 1) {
                                $pay_type = 'Normal';
                            } elseif ($fetch->acc_type == 2) {
                                $pay_type = 'Urgent';
                            } else {
                                $pay_type = 'NA';
                            } 
                            $createdby        = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
                            $created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
                            $head             =  getHeadName($con, $fetch->head);
                            $creditor_display = getpartynmFromotherhead($con, $fetch->head, $fetch->payment_creditor);
                        
                            ////////////////////////////////////////////////////////////////
        
                            $sessionid       = $_SESSION['ERP_SESS_ID'];
                            $stat            = $fetch->patty_pay_appr_status;
                            $stage_no        = $fetch->patty_pay_stageno;
                            $dt              = $fetch->created_on;
                            $datefomat       = getdateformat($con); //D-M-Y
                            $dts             = date($datefomat, strtotime($dt));
                            $table           = "fin_patty_cash_request_approval";
                            $fieldname       = "patty_pay_id";
                            $refid           = $fetch->patty_pay_id;
                            $refcolmn        = "appr_status";
                            $getfield        = "stage_remark";
                            $empid           = $fetch->created_by;
                            $deptid          = getdeptid($con, $empid);
                            $stage_nm        = "stage_no";
                            $statuscol       = "appr_status";
                            $project_id      = $fetch->prj_id;
                            $subproj_id      = $fetch->subprj_id;
                            $request_amount  = '';
                            $hstg_nm         = "stage_no";
                            $dtlsapprovercol = "act_prsn";
                            $organization_id = $fetch->org_id;

                            $group_id_nm = "group_id";
                            $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
                            $group_id = getDbResult($con, $group_id_nm, $table, $where);


                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);      
                            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);

                            
                            if ($stat == 1) {
                                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_pay_approve_by'"));
                                $data = "Approved By $upfetch->fullname";
                            } else {
                            $data = ($stat == 0 || $stat == 2)
                                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id)
                                : statuswithother($con, 'fin_patty_cash_request_approval', 'patty_pay_id', $fetch->patty_pay_id, $stat, 'act_prsn','appr_status');
                            }
                           
                        

                            if ($pg_type == 'pending') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td> 
                                        <td><?php echo $unique_id; ?></td>                                      
                                        <td><?php echo $payment_request_for; ?></td>
                                        <td><?php echo $pay_type; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $pname; ?></td>
                                        <td><?php echo $spname; ?></td>
                                        <td><?php echo $head; ?></td>
                                        <td><?php echo $creditor_display; ?></td>
                                        <td><?php echo $patty_acc_number; ?></td>
                                        <td><?php echo $req_amount; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><b><?php echo $created_on; ?></b></td>
                                        <td><b><?php echo $stageremark; ?></b></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                error_log("Rendering row for s_id: $s_id (non-pending)");
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $unique_id; ?></td> 
                                    <td><?php echo $payment_request_for; ?></td>
                                    <td><?php echo $pay_type; ?></td>
                                    <td><?php echo $organisation; ?></td>
                                    <td><?php echo $pname; ?></td>
                                    <td><?php echo $spname; ?></td>
                                    <td><?php echo $head; ?></td>
                                    <td><?php echo $creditor_display; ?></td>
                                    <td><?php echo $patty_acc_number; ?></td>
                                    <td><?php echo $req_amount; ?></td>
                                    <td><?php echo $createdby; ?></td>
                                    <td><b><?php echo $created_on; ?></b></td>
                                    <td><b><?php echo $stageremark; ?></b></td>
                                    <td><b><?php echo $status; ?></b></td>
                                    <td><b><?php echo $data; ?></b></td>
                                </tr>
                                <?php
                            }
                            $j++;
                        }

                        if (mysqli_num_rows($result) == 0) {
                            error_log("No rows returned by query");
                            ?>
                            <tr>
                                <td colspan="20">No data available</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php
    $html = ob_get_contents();
    error_log("Captured HTML: $html");
    ob_end_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $stylesheet = '<style>
    table {
        border-collapse: collapse !important;
        width: 100%;
        font-family: Arial;
        border: 1px solid #464646ff; 
    }
    th, td {
        border: 1px solid #424242ff !important;  
        padding: 6px;
        font-size: 30px;
    }
    thead th {
        background-color: #bce8f1   !important; 
        color: #000 !important;           
        font-weight: bold;
        text-align: center;
    }
</style>';


    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('Patty_cash_Account.pdf', 'D');
    exit;
}
?>