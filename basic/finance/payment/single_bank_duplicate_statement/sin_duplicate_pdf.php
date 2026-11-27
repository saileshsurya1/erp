<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");
// include_once('../../../mpdf/mpdf/mpdf.php');


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
    if (!$con) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed");
        }
        // $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
        $mpdf = new \Mpdf\Mpdf([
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
                <h2 align="center">Bank Statement Validation Duplicate Statement Deatils PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="dup_req_no" class="text-center sorting">Request No</th>                 
                            <th id="org" class="text-center sorting">Organisation</th>
                            <th id="bankacc_nm" class="text-center sorting">Bank Account Name</th>
                            <th id="bankacc_nm" class="text-center sorting">Account Number</th>
                            <th id="s_date" class="text-center sorting">Upload Date</th>
                            <th id="c_by" class="text-center sorting">Uploaded By</th>
                            <th id="status" class="text-center sorting">Approval Status</th>
                            <th id="stage" class="text-center sorting">Pending With</th> 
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
                        $url = "finance/payment/single_bank_duplicate_statement/all_sinbank_duplicate_sts_list.php?lo_type=pending";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {

                            $organisation = $fetch->organisation ?: 'NA';
                            $bankAccount  = $fetch->bank_account_name ?: 'NA';
                            $created_on   = !empty($fetch->created_on)? date(getdateformat($con), strtotime($fetch->created_on)): 'NA';

                            $status               = $fetch->dup_statement_appr_status ?? 0;
                            $from_account_number  = $fetch->from_account_number ?: 'NA';
                            $dup_req_no           = $fetch->dup_req_no ?: 'NA';
                            $created_by           = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";

                           //==============================================================
                            $sessionid       = $_SESSION['ERP_SESS_ID'];
                            $stat            = $fetch->dup_statement_appr_status;
                            $stage_no        = $fetch->dup_statement_stage_no;
                            $dt              = $fetch->created_on;
                            $datefomat       = getdateformat($con); //D-M-Y
                            $dts             = date($datefomat, strtotime($dt));
                            $table           = "fin_singdup_stat_details_approval";
                            $fieldname       = "sindup_stat_id";
                            $refid           = $fetch->sindup_stat_id;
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
                            $organization_id = $fetch->organization_id;
                            $approver_array  = array();
                            $main_tableid  = 'id';

                            $maintable       = 'fin_singdup_main_details';
                            $maintbl_status  = 'dup_statement_appr_status';
                            $maintbl_stage   = 'dup_statement_stage_no';

                            $group_id_nm = "group_id";
                            $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
                            $group_id = getDbResult($con, $group_id_nm, $table, $where);

                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);      
                        
                           
                            if ($stat == 1) {
                                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->dup_statement_approve_by'"));
                                $data = "Approved By $upfetch->fullname";
                            } else {
                            $data = ($stat == 0 || $stat == 2)
                                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $main_tableid, $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                                : statuswithother($con, 'fin_duplicate_stat_details_approval', 'sindup_stat_id', $fetch->sindup_stat_id, $stat, 'act_prsn','appr_status');
                            }

                            $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
                            $approver_array[] = $employeeid;
                           
                            if ($pg_type == 'pending') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td> 
                                        <td><?php echo $dup_req_no; ?></td>                                      
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $bankAccount; ?></td>
                                        <td><?php echo $from_account_number; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $created_by; ?></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                               
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $dup_req_no; ?></td>                                      
                                    <td><?php echo $organisation; ?></td>
                                    <td><?php echo $bankAccount; ?></td>
                                    <td><?php echo $from_account_number; ?></td>
                                    <td><?php echo $created_on; ?></td>
                                    <td><?php echo $created_by; ?></td>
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
                                <td colspan="8">No data available</td>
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

    ini_set('pcre.backtrack_limit', '10000000');
    ini_set('pcre.recursion_limit', '10000000');
    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('Bank_statement_Account.pdf', 'D');
    exit;
}
?>