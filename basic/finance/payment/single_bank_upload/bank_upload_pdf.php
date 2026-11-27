<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
//include_once("../../../mpdf/mpdf/vendor/autoload.php");
include_once('../../../mpdf/mpdf/mpdf.php');

/*error_reporting(E_ALL);
ini_set('display_errors', 1);*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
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

    // Log POST parameters
    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query = isset($_POST["query"]) ? $_POST["query"] : '';

    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Bank Statement Validation Upload Details PDF</h2>
                <table border="1" style="border-collapse: collapse; font-family: Arial;">
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <?php if (in_array($pg_type, ['auto_matching','manual_matching'])) { ?>
                                <th id="idd" class="text-center sorting">Id</th>
                                <th id="mat_id" class="text-center sorting">Matched Id</th>
                                <th id="pr_num" class="text-center sorting">PR Number</th>
                                <th id="pr_num" class="text-center sorting">Payment Mode</th>
                            <?php } ?>
                            <?php if (in_array($pg_type, ['auto_matching'])) { ?>
                                <th id="type" class="text-center sorting">Type</th>
                              <?php } ?>
                            <?php if (in_array($pg_type, ['pending', 'recheck', 'hold'])) { ?>
                              <th id="org" class="text-center sorting">Organization</th>
                              <th id="Project" class="text-center sorting">Project</th>
                              <th id="sub_p" class="text-center sorting">Sub Project</th>
                              <th id="import_status" class="text-center sorting">Import Status</th> 
                              <th id="bank_acc_name" class="text-center sorting">Bank Account Name</th>
                              <th id="c_by" class="text-center sorting">Created By</th>
                              <th id="created_on" class="text-center sorting">Created On</th>
                              <th id="status" class="text-center sorting">Status</th>
                              <th id="stage" class="text-center sorting">Stage</th> 
                            <?php } else { ?>
                            <th id="unique_id" class="text-center sorting">Unique ID</th>
                            <th id="utr_number" class="text-center sorting">Reference Number</th>
                            <th id="amount_type" class="text-center sorting">Amount Type</th>  
                            <th id="amount" class="text-center sorting">Amount</th>

                            <?php if (!in_array($pg_type, ['auto_matching','manual_matching'])) { ?>
                                <th id="import_status" class="text-center sorting">Import Status</th>
                            <?php } ?>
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
                            <?php } ?>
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
                        $j = 1;
                        $url = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {

                            $bank_id            = $fetch->bank_id?: 'NA';
                            $bank_account_name  = $fetch->bank_account_name?: 'NA';
                            $organisation       = $fetch->organisation?: 'NA'; 
                            $utr_number         = $fetch->utr_number  ?: 'NA';
                            $account_number     = $fetch->account_number  ?: 'NA';
                            $to_account_number  = $fetch->to_account_number  ?: 'NA';
                            $amount_type        = $fetch->amount_type  ?: 'NA';
                            $amount             = $fetch->amount  ?: 'NA';
                            $pname              = $fetch->pname  ?: 'NA';
                            $spname             = $fetch->spname  ?: 'NA';
                            $transaction_date   = !empty($fetch->transaction_date) && $fetch->transaction_date != '0000-00-00' && $fetch->transaction_date != '0000-00-00 00:00:00' ? date('d-m-Y H:i:s', strtotime($fetch->transaction_date)): 'NA';                            
                            $description        = $fetch->description  ?: 'NA';
                            $bulk_import        = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');            
                            $fbi_id             =  $fetch->fbi_id  ?: 'na';
                            $details_id         =  $fetch->details_id  ?:'na';
                            $pr_num             =  $fetch->pr_num  ?: 'na';
                            $payment_mode       =  $fetch->payment_mode  ?: 'na';  
                            $type               = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';
                            $single_bank_unique_id  =  $fetch->single_bank_unique_id  ?: 'Not Found';


                            $created_by_id   = $fetch->created_by;
                            $createdby       = getAllemployeedetails($con, $created_by_id);
                            $created_on      = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                                                
                            $sessionid       = $_SESSION['ERP_SESS_ID'];
                            $stat            = $fetch->bank_statement_app_status;
                            $stage_no        = $fetch->bank_statemen_stage_no;
                            $dt              = $fetch->created_on;
                            $datefomat       = getdateformat($con); //D-M-Y
                            $dts             = date($datefomat, strtotime($dt));
                            $table           = "single_statement_details_history";
                            $fieldname       = "single_statement_id";
                            $refid           = $fetch->bank_id;
                            $refcolmn        = "appr_status";
                            $getfield        = "stage_remark";
                            $empid           = $fetch->created_by;
                            $deptid          = getdeptid($con, $empid);
                            
                            $approver_array  = array();
                            $project_id      = $fetch->project_id;
                            $subproj_id      = $fetch->subproject_id;
                            $request_amount  = $fetch->amount;
                            $hstg_nm         = "stage_no";
                            $dtlsapprovercol = "act_prsn";
                            $organization_id = $fetch->organization_id;
                            $maintable       = 'single_statement_main_details';
                            $maintbl_status  = 'bank_statement_app_status';
                            $maintbl_stage   = 'bank_statemen_stage_no';

                            $group_id_nm = "group_id";
                            $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
                            $group_id = getDbResult($con, $group_id_nm, $table, $where);
                            
                            $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                            $approver_array[] = $employeeid;
                            
                            $status           = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                            if ($stat == 1) {
                                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->bank_statemen_approve_by'"));
                                $data = "Approved By $upfetch->fullname";
                            } else {
                                $data = ($stat == 0 || $stat == 2)
                                    ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                                    : statuswithother($con, 'single_statement_details_history', 'single_statement_id', $fetch->bank_id, $stat, 'act_prsn','appr_status');
                            }


                           
                            $st_style = $colors['style'];
                            $stg_cl   = $colors['stage'];


                            if ($pg_type == 'pending') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>        
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $pname; ?></td>
                                        <td><?php echo $spname; ?></td>                                                                        
                                        <td><?php echo $bulk_import; ?></td>
                                        <td><?php echo $bank_account_name; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                } 
                            }elseif (in_array($pg_type, ['recheck', 'hold'])) {                              
                                ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>        
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $pname; ?></td>
                                        <td><?php echo $spname; ?></td>                                                                        
                                        <td><?php echo $bulk_import; ?></td>
                                        <td><?php echo $bank_account_name; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                
                            }
                             else {
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <?php if (in_array($pg_type, ['auto_matching','manual_matching'])) { ?>
                                        <td><?php echo $details_id; ?></td>
                                        <td><?php echo $fbi_id; ?></td>
                                        <td><?php echo $pr_num; ?></td>
                                        <td><?php echo $payment_mode; ?></td>
                                    <?php } ?>
                                    <?php if (in_array($pg_type, ['auto_matching'])) { ?>
                                        <td><?php echo $type; ?></td>
                                       
                                    <?php } ?>
                                    <td><?php echo $single_bank_unique_id; ?></td>
                                    <td><?php echo $utr_number; ?></td>
                                    <td><?php echo $amount_type; ?></td>
                                    <td><?php echo $amount; ?></td>                                    
                                    <?php if (!in_array($pg_type, ['auto_matching','manual_matching'])) { ?>
                                        <td><?php echo $bulk_import; ?></td>
                                    <?php } ?>
                                    <td><?php echo $organisation; ?></td>
                                    <td><?php echo $pname; ?></td>
                                    <td><?php echo $spname; ?></td>
                                    <td><?php echo $bank_account_name; ?></td>                                    
                                    <td><?php echo $transaction_date; ?></td>
                                    <td><?php echo $account_number; ?></td>
                                    <td><?php echo $to_account_number; ?></td>                                   
                                    <td><?php echo $createdby; ?></td>
                                    <td><?php echo $created_on; ?></td>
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
    $mpdf->Output('Bank_upload_pdf.pdf', 'D');
    exit;
}
?>