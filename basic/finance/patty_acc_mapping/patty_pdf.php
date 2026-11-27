<?php
ob_start();
session_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('function.php');


error_log("Starting Patty_cash_Account_pdf.php");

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
                <h2 align="center">Petty Cash Account Deatils Pdf</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="unique_id" class="text-center sorting">Unique Id</th>
                            <th id="idd" class="text-center sorting">Account Number</th>
                            <th id="mat_id" class="text-center sorting">Account Name</th>
                            <th id="pr_num" class="text-center sorting">Bank & Branch</th>
                            <th id="utr_number" class="text-center sorting">Organisation</th>                        
                            <th id="amount_type" class="text-center sorting">Account Type</th>  
                            <th id="max_limit" class="text-center sorting">Max Transaction Limit</th> 
                            <th id="hocp" class="text-center sorting">HOCP Name</th>            
                            <th id="accop" class="text-center sorting">Account Operator Name</th>               
                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Approval Status</th>                          
                            <th id="stage" class="text-center sorting">Pending With</th>
                            <th id="act_status" class="text-center sorting">Status</th>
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
                        $url = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {
                            error_log("Processing row: " . json_encode($fetch));

                            $patty_id           = $fetch->patty_id?: 'NA';    
                            $acc_name           = $fetch->acc_name?: 'NA';
                            $acc_number         = $fetch->acc_number?: 'NA';
                            $bank_branch        = $fetch->bank_branch?: 'NA';
                            $organisation       = $fetch->organisation  ?: 'NA';
                            $pname              = $fetch->pname  ?: 'NA';
                            $spname             = $fetch->spname  ?: 'NA';
                            $unique_id          = $fetch->unique_id?: 'NA';
                            $active_status      = ($fetch->active_status == '1') ? 'Active' : 'Deactive';

                            if ($fetch->acc_type == 1) {
                                $acc_type = 'Bank';
                            } elseif ($fetch->acc_type == 2) {
                                $acc_type = 'Working Capital';
                            } else {
                                $acc_type = 'NA';
                            }

                            $hist = null;   
                            if ($fetch->patty_appr_status == 6) {
                                $hist = getApprovedHistory($con, $fetch->patty_id);
                            }

                            //=================================show account opertor
                            $operatorIds = ($hist && !empty($hist->old_acc_operator_name))? $hist->old_acc_operator_name: $fetch->acc_operator_name;
                            $acc_operator_names = [];
                            foreach (explode(',', $operatorIds) as $empId) {
                                $empId = trim($empId);
                                if (!empty($empId)) {
                                    $empName = getAllemployeedetails($con, $empId);
                                    if ($empName) {
                                        $acc_operator_names[] = $empName;
                                    }
                                }
                            }
                            $acc_operator_name = '';
                            foreach ($acc_operator_names as $key => $name) {
                                $acc_operator_name .= ($key + 1) . '. ' . $name . '<br>';
                            }

                            //===================================================================
                            //=================================show operator name (oper_nm)
                            $operNmIds = ($hist && !empty($hist->old_oper_nm)) ? $hist->old_oper_nm : $fetch->oper_nm;
                            $oper_nm_names = [];
                            foreach (explode(',', $operNmIds) as $empId) {
                                $empId = trim($empId);
                                if (!empty($empId)) {
                                    $empName = getAllemployeedetails($con, $empId);
                                    if ($empName) {
                                        $oper_nm_names[] = $empName;
                                    }
                                }
                            }
                            $oper_nm = '';
                            foreach ($oper_nm_names as $key => $name) {
                                $oper_nm .= ($key + 1) . '. ' . $name . '<br>';
                            }
                            //=========================================================

                            // $acc_operator_name = ($hist && !empty($hist->old_acc_operator_name))? getAllemployeedetails($con, $hist->old_acc_operator_name) : getAllemployeedetails($con, $fetch->acc_operator_name);
                            $maxtransit_limit  = ($hist && !empty($hist->old_maxtransit_limit))? $hist->old_maxtransit_limit : $fetch->maxtransit_limit;
                            $createdby         = ($hist && !empty($hist->old_created_by))? getAllemployeedetails($con, $hist->old_created_by) : getAllemployeedetails($con, $fetch->created_by);
                            $created_on        = ($hist && !empty($hist->old_created_on)) ? date('d-m-Y H:i:s', strtotime($hist->old_created_on)) : date('d-m-Y H:i:s', strtotime($fetch->created_on));
                            $remark            = ($hist && !empty($hist->old_remark))? $hist->old_remark : $fetch->remark;           
                        
                            ////////////////////////////////////////////////////////////////
        
                            $sessionid       = $_SESSION['ERP_SESS_ID'];
                            $stat            = $fetch->patty_appr_status;
                            $stage_no        = $fetch->patty_stage_no;
                            $dt              = $fetch->created_on;
                            $datefomat       = getdateformat($con); //D-M-Y
                            $dts             = date($datefomat, strtotime($dt));
                            $table           = "fin_patty_cash_approval";
                            $fieldname       = "patty_id";
                            $refid           = $fetch->patty_id;
                            $refcolmn        = "appr_status";
                            $getfield        = "stage_remark";
                            $empid           = $fetch->created_by;
                            $deptid          = getdeptid($con, $empid);
                            
                            $approver_array  = array();
                            $project_id      = $fetch->prj_id;
                            $subproj_id      = $fetch->subprj_id;
                            $request_amount  = $fetch->maxtransit_limit;
                            $hstg_nm         = "stage_no";
                            $dtlsapprovercol = "act_prsn";
                            $organization_id = $fetch->org_id;

                            $maintable       = 'fin_patty_cash';
                            $maintbl_status  = 'patty_appr_status';
                            $maintbl_stage   = 'patty_stage_no';

                            $group_id_nm = "group_id";
                            $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
                            $group_id = getDbResult($con, $group_id_nm, $table, $where);


                            $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id,$maintable, $maintbl_status, $maintbl_stage);
                            $approver_array[] = $employeeid;
                            
                            $isRejected   = ($stat == 6);
                            $hasEditTrail  = (!empty($fetch->edit_version) && (int)$fetch->edit_version !== 0); 
                            
                            if ($isRejected && $hasEditTrail) {
                            $status = getLatestApprovedStatus($con, $refid);

                            }else{
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
                            }
                            
                            
                            // For stage...
                            if ($isRejected  && $hasEditTrail) {
                            $empRes = mysqli_query($con,  "SELECT fullname FROM mstr_emp WHERE id = '{$hist->old_approve_by}' LIMIT 1");
                                $empRow = mysqli_fetch_object($empRes);
                                $data = "Approved By " . ($empRow->fullname);
                            }

                            // For stage...
                            elseif  ($stat == 1) {
                            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_approve_by'"));
                            $data = "Approved By $upfetch->fullname";
                            }
                            else {
                            $data = ($stat == 0 || $stat == 2)
                                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id)
                                : statuswithother($con, 'fin_patty_cash_approval', 'patty_id', $fetch->patty_id, $stat, 'act_prsn','appr_status');
                            }

                            
                            $displayStat = ($isRejected && $hasEditTrail) ? 1 : $stat;

                            $colors   = isset($ColorOptions[$displayStat]) ? $ColorOptions[$displayStat] : $default;

                            $st_style = $colors['style'];
                            $stg_cl = $colors['stage'];



                            if ($pg_type == 'pending') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td> 
                                        <td><?php echo $unique_id; ?></td>                                      
                                        <td><?php echo $acc_number; ?></td>
                                        <td><?php echo $acc_name; ?></td>
                                        <td><?php echo $bank_branch; ?></td>
                                        <td><?php echo $organisation; ?></td>                                       
                                        <td><?php echo $acc_type; ?></td>
                                        <td><?php echo $maxtransit_limit; ?></td>
                                        <td><?php echo $acc_operator_name; ?></td>  
                                        <td><?php echo $oper_nm; ?></td>                                  
                                        <td><?php echo $createdby; ?></td>
                                        <td><b><?php echo $created_on; ?></b></td>
                                        <td><b><?php echo $status; ?></b></td>                                      
                                        <td><b><?php echo $data; ?></b></td>
                                        <td><?php echo $active_status; ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                error_log("Rendering row for s_id: $s_id (non-pending)");
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $unique_id; ?></td>
                                    <td><?php echo $acc_number; ?></td>
                                    <td><?php echo $acc_name; ?></td>
                                    <td><?php echo $bank_branch; ?></td>
                                    <td><?php echo $organisation; ?></td>                                    
                                    <td><?php echo $acc_type; ?></td>
                                    <td><?php echo $maxtransit_limit; ?></td>
                                    <td><?php echo $acc_operator_name; ?></td> 
                                    <td><?php echo $oper_nm; ?></td>                                   
                                    <td><?php echo $createdby; ?></td>
                                    <td><b><?php echo $created_on; ?></b></td>
                                    <td><b><?php echo $status; ?></b></td>                                   
                                    <td><b><?php echo $data; ?></b></td>
                                    <td><?php echo $active_status; ?></td>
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