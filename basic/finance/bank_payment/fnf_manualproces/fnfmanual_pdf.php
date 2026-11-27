<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
    if (!$con) {
        die("Database connection failed");
    }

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

    // Log POST parameters
    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query = isset($_POST["query"]) ? $_POST["query"] : '';

    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">FNF Manual Payment Process PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="gstinsuppliker" class="text-center sorting">Organisation Name</th>
                            <th id="tradename" class="text-center sorting">Request No</th>
                            <th id="invnum" class="text-center sorting">Request By</th>
                            <th id="invtype" class="text-center sorting">Request Date</th>
                            <th id="invdate" class="text-center sorting">Purpose</th> 
                            <th id="invalue" class="text-center sorting">Request To</th>                          
                            <th id="placesup" class="text-center sorting">Project</th>
                            <th id="placesup" class="text-center sorting">Sub Project</th>
                            <th id="revchar" class="text-center sorting">Total Amount</th>                            
                            <th id="taxval" class="text-center sorting">Beneficiary Name</th>
                            <th id="ingtax" class="text-center sorting">Beneficiary Account</th>
                            <th id="centax" class="text-center sorting">Beneficiary Bank</th> 
                            <th id="statetax" class="text-center sorting">Bank Branch</th>
                            <th id="ces" class="text-center sorting">IFSC Code</th> 
                            <th id="gstrperiod" class="text-center sorting">Beneficiary Sub Type</th>                          
                            <th id="gstrfilldate" class="text-center sorting">Beneficiary Code</th> 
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
                        $j = 1;                
                        $url = 'finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending';
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {

                            $settlement_unique_id = $fetch->settlement_unique_id ?: 'NA';
                            $organisation         = $fetch->organisation ?: 'NA';
                            $pname                = $fetch->pname ?: 'NA';
                            $spname               = $fetch->spname ?: 'NA';
                            $final_amount         = $fetch->final_amount ?: 'NA';
                            $settlement_remark    = $fetch->settlement_remark ?: 'NA';
                            $account_no           = $fetch->account_no ?: 'NA';
                            $banknm               = $fetch->banknm ?: 'NA';
                            $domtic_ifsc          = $fetch->domtic_ifsc ?: 'NA';
                            $branchnam            = $fetch->branchnam ?: 'NA';
                            $benecode             = $fetch->benecode ?: 'NA';
                            $sub_type             = 'EMPLOYEE ADVANCE';
                           
                            $empname       = !empty(getAllemployeedetails($con, $fetch->emp_id, true)) ? getAllemployeedetails($con, $fetch->emp_id, true) : "Not Available";
                            $createdby     = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
                            $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';

                            ////////////////////////////////////////////////////////////////
                                $sessionid       = $_SESSION['ERP_SESS_ID'];
                                $stat            = $fetch->banking_status;
                                $stage_no        = $fetch->bank_stage;
                                $dt              = $fetch->created_on;
                                $datefomat       = getdateformat($con); //D-M-Y
                                $dts             = date($datefomat, strtotime($dt));
                                $table           = "fin_manualpro_fnf_approvalhis";
                                $fieldname       = "manualfnf_id";
                                $refid           = $fetch->id;
                                $refcolmn        = "appr_status";
                                $getfield        = "stage_remark";
                                $empid           = $fetch->emp_id;
                                $deptid          = $fetch->department_id;
                                $approver_array  = array();
                                $project_id      = $fetch->project_id;
                                $subproj_id      = $fetch->subproject_id;
                                $request_amount  = $fetch->final_amount;
                                $hstg_nm         = "stage_no";
                                $dtlsapprovercol = "act_prsn";
                                $organization_id = $fetch->organization_id;
                                $maintable       = 'hr_fnf_settlements';
                                $maintbl_status  = 'banking_status';
                                $maintbl_stage   = 'bank_stage';

                                $group_id_nm = "group_id";
                                $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
                                $group_id    = getDbResult($con, $group_id_nm, $table, $where);

                                $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
                                $approver_array[] = $employeeid;
                                
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
                                if ($status == "Histrory Remark Not Available" || empty($status)) {
                                    if ($fetch->banking_status == 0) {
                                        $status = "Raised";
                                    }
                                }
                                

                                // For stage...       
                                if ($stat == 1) {
                                    $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->bank_approveby'"));
                                    $data = "Approved By $upfetch->fullname";
                                } else {
                                    $data = ($stat == 0 || $stat == 2)
                                    
                                    ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                                    : statuswithother($con, 'fin_manualpro_fnf_approvalhis', 'manualfnf_id', $fetch->id, $stat, 'act_prsn','appr_status');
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

                                /////////////////////////////////////////////////////////////////////                             
                                 
                            if ($pg_type == 'pending') {
                                $approver_values = explode(',', $approver_array[0]);                            
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $settlement_unique_id; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $settlement_remark; ?></td>
                                        <td><?php echo $empname; ?></td>
                                        <td><?php echo $pname; ?></td>
                                        <td><?php echo $spname; ?></td>
                                        <td><?php echo $final_amount; ?></td>
                                        <td><?php echo $empname; ?></td>
                                        <td><?php echo $account_no; ?></td>
                                        <td><?php echo $banknm; ?></td>
                                        <td><?php echo $branchnam; ?></td>
                                        <td><?php echo $domtic_ifsc; ?></td>
                                        <td><?php echo $sub_type; ?></td>
                                        <td><?php echo $benecode; ?></td> 
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                } 
                            } else {
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $organisation; ?></td>
                                    <td><?php echo $settlement_unique_id; ?></td>
                                    <td><?php echo $createdby; ?></td>
                                    <td><?php echo $created_on; ?></td>
                                    <td><?php echo $settlement_remark; ?></td>
                                    <td><?php echo $empname; ?></td>
                                    <td><?php echo $pname; ?></td>
                                    <td><?php echo $spname; ?></td>
                                    <td><?php echo $final_amount; ?></td>
                                    <td><?php echo $empname; ?></td>
                                    <td><?php echo $account_no; ?></td>
                                    <td><?php echo $banknm; ?></td>
                                    <td><?php echo $branchnam; ?></td>
                                    <td><?php echo $domtic_ifsc; ?></td>
                                    <td><?php echo $sub_type; ?></td>
                                    <td><?php echo $benecode; ?></td> 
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
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('FNF_ManualPayment_pdf.pdf', 'D');
    exit;
}
?>