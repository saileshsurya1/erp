<?php
ob_start();
session_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');


// Log start of script
error_log("Starting Bank_upload_pdf.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
    if (!$con) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed");
    }

    $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    $mpdf->setFooter('{PAGENO}');


    $mpdf->SetWatermarkImage("123.jpg");
    $mpdf->showWatermarkImage = true;
    $mpdf->watermarkImageAlpha = 0.1;
    $mpdf->watermarkImgBehind = true;
    $mpdf->watermarkImageSize = 28;

    

    // Log POST parameters
    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query   = isset($_POST["query"]) ? $_POST["query"] : '';
    error_log("POST parameters: pg_type=$pg_type");




    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center"> PAYMENT STATEMENT REPORT PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="idd" class="text-center sorting">Id</th>
                            <th id="mat_id" class="text-center sorting">Matched Id</th>
                            <th id="pr_num" class="text-center sorting">Payment Request No</th>
                            <th id="pay_mode" class="text-center sorting">Payment Mode</th>
                            <?php if (in_array($pg_type, ['all_match'])) { ?>
                              <th id="type" class="text-center sorting">Type</th>
                            <?php } ?> 
                            <th id="utr_number" class="text-center sorting">UTR / Reference Number</th>
                            <th id="amount_type" class="text-center sorting">Transaction Type</th>  
                            <th id="amount" class="text-center sorting">Amount</th>                      
                            <th id="org" class="text-center sorting">Organization</th>                 
                            <th id="bank_acc_name" class="text-center sorting">Bank Account Name</th>                           
                            <th id="tran_date" class="text-center sorting">Transaction Date</th>
                            <th id="to_acc_no" class="text-center sorting">Account Number</th>                                                  
                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Status</th>
                            <th id="stage" class="text-center sorting">Stage</th>                            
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
                        $url = 'finance/bankassign/mngbankacc.php';
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {
                            error_log("Processing row: " . json_encode($fetch));

                            $fbi_id             = $fetch->fbi_id?: 'NA';
                            $bank_account_name  = $fetch->bank_account_name?: 'NA';
                            $organisation       = $fetch->organisation?: 'NA'; 
                            $upload_file        = $fetch->upload_file  ?: 'NA';
                            $reference          = $fetch->reference  ?: 'NA';
                            $accnm              = $fetch->accnm  ?: 'NA';
                            $account_num        = $fetch->account_num  ?: 'NA';
                            $transac_type       = $fetch->transac_type  ?: 'NA';
                            $transac_amt        = $fetch->transac_amt  ?: 'NA';
                            $transac_dt         = (!empty($fetch->transac_dt) && $fetch->transac_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->transac_dt)) : 'NA';
                            $dscrptn            = $fetch->dscrptn  ?: 'NA';
                            $detail_id          = $fetch->detail_id  ?:'-';
                            $pr_num             = $fetch->pr_num  ?: 'Not Found';
                            $payment_mode       = $fetch->payment_mode  ?: 'Not Found';
                            $created_by_id      = $fetch->upload_by;
                            $createdby          = !empty(getAllemployeedetails($con, $created_by_id)) ? getAllemployeedetails($con, $created_by_id) : "Not Available";
                            $created_on         = (!empty($fetch->upload_dt) && $fetch->upload_dt != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->upload_dt)) : '0000-00-00';                           
                            $upload_file_link   = '<a href="' . SITE_URL . '/basic/finance/excel_upload/' . $fetch->upload_file . '" download>' . $fetch->upload_file . '</a>'; 
                            $type               = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';

                            
                            $stat = $fetch->is_approved;
                            if ($fetch->is_approved == 0) {
                                $approval_status = "<span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>";
                            }
                            else if ($fetch->is_approved == 1) {
                                $approval_status = "<span style='font-weight: bold; color: green;'>Approved</span>";
                            }
                            else {
                                $approval_status = "<span style='font-weight: bold; color: red;'>Rejected</span>";
                            }
                            if (($fetch->is_approved == 0) && ($_SESSION['ERP_SESS_ID'] == '43' || $_SESSION['ERP_SESS_ID'] == '520') ) { 
                                $operation = "Review"; 
                            } else { 
                                $operation = "View"; 
                            } 
                            if($stat == '0') {
                                $status = 'Request Raised';
                                $color = 'color: Orange';
                            }elseif ($stat == '6') {
                                    $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                                    $color = 'color: red';
                                    $status = $status;
                            }elseif ($stat != '1') {
                                    $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                                    $color = 'color: purple';
                                    $status = $status;
                            }elseif ($stat == '1') {
                                    $status = 'Approved';
                                    $color = 'color: green';
                            }

                            $menuid = getMenuById($con, $url);
                            $deptid = getdeptid($con, $empid);
                            $stage_no = $fetch->current_aprvl_stage;
                            $prjid = '';
                            $sprjid = '';
                            $request_amount = '';
                            $dtlstable = "bnkimp_req_aprvl_msg";// history table name
                            $dtlsrefidcol = "request_id";// history table foreign key
                            $getfield_id ="stat_msg_by";// history table approval id store feild
                            $dtlsstatuscol = "req_status";// history table approval status
                            $tblid = "id";// primary key of main table
                            $refid = $fetch->fbi_id;
                            $stageColumnHistory = "reqaprvstg";
                            $orgn_id = $fetch->orgnstn_id;
                        if($stat == 0 || $stat == 2) {
                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory,$orgn_id);
                        }else{
                            $data = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                        }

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


                            if ($pg_type == 'all_match') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>        
                                        <td><?php echo $fbi_id; ?></td>
                                        <td><?php echo $detail_id; ?></td>
                                        <td><?php echo $pr_num; ?></td>                                                                        
                                        <td><?php echo $payment_mode; ?></td>
                                        <td><?php echo $type; ?></td>
                                        <td><?php echo $reference; ?></td>
                                        <td><?php echo $transac_type; ?></td>    
                                        <td><?php echo $transac_amt; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $accnm; ?></td>    
                                        <td><?php echo $transac_dt; ?></td>
                                        <td><?php echo $account_num; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><?php echo $created_on; ?></td>                                        
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                } 
                            }
                            elseif ($pg_type == 'manual_match') {                            
                                ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>        
                                        <td><?php echo $fbi_id; ?></td>
                                        <td><?php echo $detail_id; ?></td>
                                        <td><?php echo $pr_num; ?></td>                                                                        
                                        <td><?php echo $payment_mode; ?></td>
                                        <td><?php echo $reference; ?></td>
                                        <td><?php echo $transac_type; ?></td>    
                                        <td><?php echo $transac_amt; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $accnm; ?></td>    
                                        <td><?php echo $transac_dt; ?></td>
                                        <td><?php echo $account_num; ?></td>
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
                                    <td><?php echo $fbi_id; ?></td>
                                    <td><?php echo $detail_id; ?></td>
                                    <td><?php echo $pr_num; ?></td>                                                                        
                                    <td><?php echo $payment_mode; ?></td>
                                    <td><?php echo $type; ?></td>
                                    <td><?php echo $reference; ?></td>
                                    <td><?php echo $transac_type; ?></td>    
                                    <td><?php echo $transac_amt; ?></td>
                                    <td><?php echo $organisation; ?></td>
                                    <td><?php echo $accnm; ?></td>    
                                    <td><?php echo $transac_dt; ?></td>
                                    <td><?php echo $account_num; ?></td>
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
        font-size: 12px;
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
    $mpdf->Output('Payment_Assign_upload_pdf.pdf', 'D');
    exit;
}
?>