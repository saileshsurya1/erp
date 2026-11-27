<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');
//include_once("../../../mpdf/mpdf/vendor/autoload.php");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$con) {
        die("Database connection failed");
    }
    $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    /*$mpdf = new \Mpdf\Mpdf([
        'mode' => 'c', 
        'format' => 'A4', // Note: Make sure your layout targeting '7' uses a valid string format like 'A4'
        'default_font_size' => 15, 
        'default_font' => 'Arial',
        'margin_left' => 15, 
        'margin_right' => 15, 
        'margin_top' => 16, 
        'margin_bottom' => 16, 
        'margin_header' => 9, 
        'margin_footer' => 9, 
        'orientation' => 'P'
    ]);*/
    $mpdf->setFooter('{PAGENO}');

    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query   = isset($_POST["query"]) ? $_POST["query"] : '';

    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Manual Match Bank Validation Statement List PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="uniqu_id" class="text-center sorting">Unique Id</th>
                            <th id="idd" class="text-center sorting">Id</th>
                            <th id="mat_id" class="text-center sorting">Matched Id</th>
                            <th id="pr_num" class="text-center sorting">PR Number</th>
                            <th id="pay_mode" class="text-center sorting">Payment Mode</th>
                            <th id="utr_number" class="text-center sorting">Reference Number</th>
                            <th id="amount_type" class="text-center sorting">Amount Type</th>  
                            <th id="amount" class="text-center sorting">Amount</th>
                            <th id="import_status" class="text-center sorting">Import Status</th>
                            <th id="org" class="text-center sorting">Organization</th>
                            <th id="Project" class="text-center sorting">Project</th>
                            <th id="sub_p" class="text-center sorting">Sub Project</th>
                            <th id="bank_acc_name" class="text-center sorting">Bank Account Name</th>                           
                            <th id="tran_date" class="text-center sorting">Transaction Date</th>
                            <th id="from_acc_no" class="text-center sorting">From Account Number</th>
                            <th id="to_acc_no" class="text-center sorting">To Account Number</th>                                                  
                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Status</th>
                            <th id="stage" class="text-center sorting">Stage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $result = mysqli_query($con, $query);

                        if (!$result) {
                            die("Query failed: " . mysqli_error($con));
                        }

                        $i = 1;
                        $j      = 1;
                        $url    = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {

                            $bank_id            = $fetch->bank_id?: 'NA';
                            $match_id           = $fetch->match_id?: 'NA';
                            $bank_account_name  = $fetch->bank_account_name?: 'NA';
                            $organisation       = $fetch->organisation?: 'NA'; 
                            $upload_file        = $fetch->upload_file  ?: 'NA';
                            $utr_number         = $fetch->utr_number  ?: 'NA';
                            $account_number     = $fetch->account_number  ?: 'NA';
                            $to_account_number  = $fetch->to_account_number  ?: 'NA';
                            $amount_type        = $fetch->amount_type  ?: 'NA';
                            $amount             = $fetch->amount  ?: 'NA';
                            $pname              = $fetch->pname  ?: 'NA';
                            $spname             = $fetch->spname  ?: 'NA';
                            $bulk_import        = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');
                            $transaction_date   = !empty($fetch->transaction_date) && $fetch->transaction_date != '0000-00-00' && $fetch->transaction_date != '0000-00-00 00:00:00'? date('d-m-Y H:i:s', strtotime($fetch->transaction_date)): 'NA';
                            $description        = $fetch->description  ?: 'NA';
                            $fbi_id             =  $fetch->fbi_id  ?: 'Not Found';
                            $details_id         =  $fetch->details_id  ?:'-';
                            $pr_num             =  $fetch->pr_num  ?: 'Not Found';
                            $payment_mode       =  $fetch->payment_mode  ?: 'Not Found';
                            $new_utr            =  $fetch->new_utr  ?: 'Not Found';  
                            $manual_unique_id   =  $fetch->manual_unique_id  ?: 'na'; 

                            $created_by_id     = $fetch->manual_created_by;
                            $createdby         = !empty(getAllemployeedetails($con, $created_by_id)) ? getAllemployeedetails($con, $created_by_id) : "Not Available";
                            $manual_created_on = (!empty($fetch->manual_created_on) && $fetch->manual_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->manual_created_on)) : '0000-00-00';
        
                            $sessionid       = $_SESSION['ERP_SESS_ID'];
                            $stat            = $fetch->manual_appr_status;
                            $stage_no        = $fetch->manual_stage_no;
                            $dt              = $fetch->manual_created_on;
                            $datefomat       = getdateformat($con); //D-M-Y
                            $dts             = date($datefomat, strtotime($dt));
                            $table           = "single_manual_statement_history";
                            $fieldname       = "manual_id";
                            $refid           = $fetch->match_id;
                            $refcolmn        = "appr_status";
                            $getfield        = "stage_remark";
                            $empid           = $fetch->manual_created_by;
                            $deptid          = getdeptid($con, $empid);
                            $project_id      = $fetch->project_id;
                            $subproj_id      = $fetch->subproject_id;
                            $request_amount  = $fetch->amount;
                            $hstg_nm         = "stage_no";
                            $dtlsapprovercol = "act_prsn";
                            $organization_id = $fetch->org_id;

                            $maintable       = 'single_manual_statement';
                            $maintbl_status  = 'manual_appr_status';
                            $maintbl_stage   = 'manual_stage_no';
                            
                            $group_q          = mysqli_query($con, "SELECT group_id FROM single_manual_statement_history WHERE id = '$refid'");
                            $group_row        = mysqli_fetch_object($group_q);
                            $group_id         = $group_row->group_id;
                            $group_id_nm      = "group_id";

                            $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                            $approver_array[] = $employeeid;
                            
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
                                    
                            if ($stat == 1) {
                                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manual_approve_by'"));
                                $data = "Approved By $upfetch->fullname";
                            } else {
                                $data = ($stat == 0 || $stat == 2)
                                    ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                                    : statuswithother($con, 'single_manual_statement_history', 'manual_id', $fetch->match_id, $stat, 'act_prsn','appr_status');
                            }
                           
                            $st_style = $colors['style'];
                            $stg_cl   = $colors['stage'];



                            if ($pg_type == 'all_pending') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $manual_unique_id; ?></td>
                                        <td><?php echo $details_id; ?></td>
                                        <td><?php echo $fetch->import_id; ?></td>
                                        <td><?php echo $pr_num; ?></td>
                                        <td><?php echo $payment_mode; ?></td>
                                        <td><?php echo $utr_number; ?></td>
                                        <td><?php echo $amount_type; ?></td>
                                        <td><?php echo $amount; ?></td>
                                        <td><?php echo $bulk_import; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $pname; ?></td>
                                        <td><?php echo $spname; ?></td>
                                        <td><?php echo $bank_account_name; ?></td>
                                        <td><?php echo $transaction_date; ?></td>
                                        <td><?php echo $account_number; ?></td>
                                        <td><?php echo $to_account_number; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><b><?php echo $manual_created_on; ?></b></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                        <td><?php echo $manual_unique_id; ?></td>
                                        <td><?php echo $details_id; ?></td>
                                        <td><?php echo $fetch->import_id; ?></td>
                                        <td><?php echo $pr_num; ?></td>
                                        <td><?php echo $payment_mode; ?></td>
                                        <td><?php echo $utr_number; ?></td>
                                        <td><?php echo $amount_type; ?></td>
                                        <td><?php echo $amount; ?></td>
                                        <td><?php echo $bulk_import; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $pname; ?></td>
                                        <td><?php echo $spname; ?></td>
                                        <td><?php echo $bank_account_name; ?></td>
                                        <td><?php echo $transaction_date; ?></td>
                                        <td><?php echo $account_number; ?></td>
                                        <td><?php echo $to_account_number; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><b><?php echo $manual_created_on; ?></b></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                </tr>
                                <?php
                            }
                            $j++;
                        }

                        if (mysqli_num_rows($result) == 0) {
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
    $mpdf->Output('Manual_matchBank_upload_pdf.pdf', 'D');
    exit;
}
?>