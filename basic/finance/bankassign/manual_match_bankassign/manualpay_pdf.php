<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');




// Log start of script
error_log("Starting Manualmatch_payment_upload_pdf.php");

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
                <h2 align="center">Manual Match Payment Assign Statement List PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="id" class="text-center sorting">Unique Id</th>
                            <th id="idd" class="text-center sorting">Id</th>
                            <th id="mat_id" class="text-center sorting">Matched Id</th>
                            <th id="pr_num" class="text-center sorting">Payment Request No</th>
                            <th id="pay_mode" class="text-center sorting">Payment Mode</th>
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
                        $url = "finance/bankassign/manual_match_bankassign/manual_payment_report_list.php?lo_type=pending_all";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {
                            error_log("Processing row: " . json_encode($fetch));

                            $manualpay_id       = $fetch->manualpay_id?: 'NA';
                            $accnm              = $fetch->accnm?: 'NA';
                            $organisation       = $fetch->organisation?: 'NA'; 
                            $upload_file        = $fetch->upload_file  ?: 'NA';
                            $reference          = $fetch->reference  ?: 'NA';
                            $account_num        = $fetch->account_num  ?: 'NA';
                            $transac_type       = $fetch->transac_type  ?: 'NA';
                            $transac_amt        = $fetch->transac_amt  ?: 'NA';     
                            $transac_dt         = !empty($fetch->transac_dt) && $fetch->transac_dt != '0000-00-00' && $fetch->transac_dt != '0000-00-00 00:00:00'? date('d-m-Y ', strtotime($fetch->transac_dt)): 'NA';
                            $fbi_id             =  $fetch->fbi_id  ?: 'Not Found';
                            $details_id         =  $fetch->details_id  ?:'-';
                            $pr_num             =  $fetch->pr_num  ?: 'Not Found';
                            $payment_mode       =  $fetch->payment_mode  ?: 'Not Found';
                            $new_utr            =  $fetch->new_utr  ?: 'Not Found'; 
                            $paymanual_unique_id =  $fetch->paymanual_unique_id  ?: 'Not Found';
                            $created_by_id       = $fetch->manualpay_create_by;
                            $createdby           = !empty(getAllemployeedetails($con, $created_by_id)) ? getAllemployeedetails($con, $created_by_id) : "Not Available";
                            $created_on          = (!empty($fetch->manualpay_created_on) && $fetch->manualpay_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->manualpay_created_on)) : '0000-00-00';
                            
                            $upload_file_link = '<a href="' . SITE_URL . '/basic/finance/excel_upload/' . $fetch->upload_file . '" download>' . $fetch->upload_file . '</a>';

                            ////////////////////////////////////////////////////////////////
        
                            $sessionid       = $_SESSION['ERP_SESS_ID'];
                            $stat            = $fetch->manualpay_appr_status;
                            $stage_no        = $fetch->manualpay_stage_no;
                            $dt              = $fetch->manualpay_created_on;
                            $datefomat       = getdateformat($con); //D-M-Y
                            $dts             = date($datefomat, strtotime($dt));
                            $table           = "fin_manual_payment_approval";
                            $fieldname       = "manualpay_id";
                            $refid           = $fetch->manualpay_id;
                            $refcolmn        = "appr_status";
                            $getfield        = "stage_remark";
                            $empid           = $fetch->manualpay_create_by;
                            $deptid          = getdeptid($con, $empid);
                            $project_id      = $fetch->prj_id;
                            $subproj_id      = $fetch->sub_id;
                            $request_amount  = $fetch->transac_amt;
                            $hstg_nm         = "stage_no";
                            $dtlsapprovercol = "act_prsn";
                            $organization_id = $fetch->org_id;

                            $maintable       = 'fin_manual_payment';
                            $maintbl_status  = 'manualpay_appr_status';
                            $maintbl_stage   = 'manualpay_stage_no';
                            
                            $group_id_nm = "group_id";
                            $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
                            $group_id    = getDbResult($con, $group_id_nm, $table, $where);

                            $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                            $approver_array[] = $employeeid;
                            
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
                                    
                            if ($stat == 1) {
                                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manualpay_approve_by'"));
                                $data = "Approved By $upfetch->fullname";
                            } else {
                                $data = ($stat == 0 || $stat == 2)
                                    ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                                    : statuswithother($con, 'fin_manual_payment_approval', 'manualpay_id', $fetch->match_id, $stat, 'act_prsn','appr_status');
                            }
                           
                            $st_style = $colors['style'];
                            $stg_cl   = $colors['stage'];



                            if ($pg_type == 'pending_all') {
                                $approver_values = explode(',', $approver_array[0]);
                                error_log("Approver values for s_id $s_id: " . json_encode($approver_values));
                                error_log("Session ID: $sessionid");
                                if (in_array($sessionid, $approver_values)) {
                                    error_log("Rendering row for s_id: $s_id");
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>  
                                        <td><?php echo $paymanual_unique_id; ?></td>                                     
                                        <td><?php echo $fbi_id; ?></td>
                                        <td><?php echo $details_id; ?></td>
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
                                        <td><b><?php echo $created_on; ?></b></td>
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
                                        <td><?php echo $paymanual_unique_id; ?></td>
                                        <td><?php echo $fbi_id; ?></td>
                                        <td><?php echo $details_id; ?></td>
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
                                        <td><b><?php echo $created_on; ?></b></td>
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
    $mpdf->Output('ManualMatch_payment_pdf.pdf', 'D');
    exit;
}
?>