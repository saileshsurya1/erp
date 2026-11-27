<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");
include_once('get_head.php');
include_once('fetch_payee_name.php');
// include_once('../../../mpdf/mpdf/mpdf.php');


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$con) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed");
    }
    // $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c', 
        'format' => 'A4-L',
        'default_font_size' => 11, 
        'default_font' => 'Calibri',
        'margin_left' => 10, 
        'margin_right' => 10, 
        'margin_top' => 10, 
        'margin_bottom' => 10, 
        'margin_header' => 5, 
        'margin_footer' => 5, 
        'orientation' => 'L'
    ]);
    $mpdf->setFooter('{PAGENO}');
    // Log POST parameters
    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query = isset($_POST["query"]) ? $_POST["query"] : '';


    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Petty Cash Request Deatils PDF</h2>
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
                            <th id="patty_acc_no" class="text-center sorting">PettyCash Account No</th>   
                            <th id="amount" class="text-center sorting">Amount</th> 
                            <th id="amount" class="text-center sorting">Expense Submission TGT Dt</th>
                            <th id="tran_date" class="text-center sorting">Expense RequestNo</th>
                            <th id="tran_date" class="text-center sorting">Total Expense Submitted</th>
                            <th id="tran_date" class="text-center sorting">Expense Need To Submit</th>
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
                        $result = mysqli_query($con, $query);

                        if (!$result) {
                            error_log("Query failed: " . mysqli_error($con));
                            die("Query failed: " . mysqli_error($con));
                        }

                        $i = 1;
                        $j = 1;
                        $url = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {
                            error_log("Processing row: " . json_encode($fetch));

                            $payment_request_for = ($fetch->payment_request_for == '1') ? 'Petty Cash' : 'NA';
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

                            $getRefNo     = mysqli_query($con, "SELECT GROUP_CONCAT(DISTINCT je.ref_no ORDER BY je.id SEPARATOR ', ') AS ref_no , SUM(je.total_amount) AS total_amount FROM exp_journal_expenditure_orginal eo INNER JOIN exp_journal_entry je ON je.id = eo.journal_id LEFT  JOIN exp_jrnl_hstry jh
                            ON jh.journal_id = je.id WHERE eo.patty_request_no = '".$fetch->unique_id."' AND je.finl_aprvl NOT IN ('2','3')");
                            $refData      = mysqli_fetch_assoc($getRefNo);
                            $ref_no       = !empty($refData['ref_no']) ? $refData['ref_no'] : 'NA';
                            $total_amount = !empty($refData['total_amount']) ? $refData['total_amount'] : 0;
                            
                            $balance_amount = $req_amount - $total_amount;

                            $bgColor   = ($balance_amount >= 0) ? '#d4edda' : '#f8d7da';
                            $textColor = ($balance_amount >= 0) ? '#155724' : '#721c24';
                      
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
                            $expense_tgt_dt   = ($fetch->expense_tgt_dt && $fetch->expense_tgt_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->expense_tgt_dt)): 'NA';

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
                            $request_amount  = $fetch->req_amount;
                            $hstg_nm         = "stage_no";
                            $dtlsapprovercol = "act_prsn";
                            $organization_id = $fetch->org_id;
                            $approver_array  = array();

                            $maintable       = 'fin_patty_cash_request';
                            $maintbl_status  = 'patty_pay_appr_status';
                            $maintbl_stage   = 'patty_pay_stageno';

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
                                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                                : statuswithother($con, 'fin_patty_cash_request_approval', 'patty_pay_id', $fetch->patty_pay_id, $stat, 'act_prsn','appr_status');
                            }

                            $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
                            $approver_array[] = $employeeid;
                           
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
                                        <td><?php echo $expense_tgt_dt; ?></td>
                                        <td><?php echo $ref_no; ?></td>
                                        <td><?php echo $total_amount; ?></td>
                                        <td style="background-color:<?php echo $bgColor; ?>; color:<?php echo $textColor; ?>; font-weight:bold; text-align:center;">
                                            <?php echo number_format($balance_amount, 2); ?>
                                        </td>                                   
                                        <td><?php echo $createdby; ?></td>
                                        <td><b><?php echo $created_on; ?></b></td>
                                        <td><b><?php echo $stageremark; ?></b></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                error_log("Rendering row for patty_pay_id: {$fetch->patty_pay_id} (non-pending)");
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
                                    <td><?php echo $expense_tgt_dt; ?></td>
                                    <td><?php echo $ref_no; ?></td>
                                    <td><?php echo $total_amount; ?></td>
                                    <td style="background-color:<?php echo $bgColor; ?>; color:<?php echo $textColor; ?>; font-weight:bold; text-align:center;">
                                        <?php echo number_format($balance_amount, 2); ?>
                                    </td>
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