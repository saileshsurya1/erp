<?php
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
    include_once("../../mpdf/mpdf/mpdf.php");

    $query = $_GET['query'];
    $paymentaprl_type = $_REQUEST['paymentaprl_type'];
    $sessionid = $_SESSION['ERP_SESS_ID']; 
    $mpdf = new mPDF(
        'c',    // mode - default ''
        '',    // format - A4, for example, default ''
        9,     // font size - default 0
        'Calibri',    // default font family
        15,    // margin_left
        15,    // margin right
        16,    // margin top
        16,    // margin bottom
        9,     // margin header
        9,     // margin footer
        'P'    // L - landscape, P - portrait
    );

    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="12" align="center">Expense Payment Approval List Details</h2>
        </div>');
    $mpdf->SetHTMLFooter('
        <div style="text-align: center;">
            Page {PAGENO} of {nbpg}
        </div>');
    $statusMapping = array(
        '1' => 'Approve',
        '0' => 'Request Raise',
        '2' => 'Pending',
        '3' => 'Recheck',
        '6' => 'Reject',
        '4' => 'Hold'
    );
?>
<style>
   .mt-1 { margin-top: 5px !important; }
    table { border-collapse: collapse; }
    table, td, th { border: 1px solid black; }
    td, th { padding: 5px; }
    .status-0 { color: #fc9003; }
    .status-1 { color: ##19A519; }
    .status-2 { color: #960000; }
    .status-3 { color: #fc6b03; }
    .status-4 { color: #0394fc; }
    .status-6 { color: #fc0303; }
</style>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table class="table table-bordered" style="width:100%" ;>
                <thead>
                    <tr>
                        <th class="text-center" id="slno">Sl No.</th>
                        <th class="text-center" id="reqst_no">Request No.</th>
                        <th class="text-center" id="fullname">Request By.</th>
                        <th class="text-center" id="reqst_for">Request for.</th>
                        <th class="text-center" id="tmtamt">Total amount</th>
                        <th class="text-center" id="prjname">Project</th>
                        <th class="text-center" id="orgname">Organisation</th>
                        <th class="text-center" id="deptname">Department</th>
                        <th class="text-center" id="purposeprj">Purpose</th>
                        <th class="text-center" id="reqst_dt">Request Date</th>
                        <th class="text-center" id="apstatus">Status</th>
                        <th class="text-center" id="apsstatus">Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $result= mysqli_query($con,$query);
                        $total_results = mysqli_num_rows($result);
                        if ($total_results == 0) 
                        {
                            $Error_message = "NO RECORDS FOUND.";
                        }
                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)){
                            $statusText = isset($statusMapping[$fetch->is_approve_show]) ? $statusMapping[$fetch->is_approve_show] : 'Unknown';
                            $statusClass = 'status-' . $fetch->is_approve_show;

                            $req_by = $fetch->req_by;
                            $sqlqwerty = mysqli_query($con, "SELECT x.`req_by`, a.`fullname` FROM `exp_payment_request` x, `mstr_emp` a WHERE x.req_by = a.id AND x.req_by ='$req_by'");
                            $fetchqwerty = mysqli_fetch_object($sqlqwerty); 
                        
                            if ($fetchqwerty) {
                                $requesterFullname = $fetchqwerty->fullname;
                            } 
                            $url = "expense/panel/payment_reqst_by_me/infrapayreqbyme.php";
                            $menuid = getMenuById($con, $url);  
                            $stat = $fetch->is_approve_show;  
                            $stage_no = $fetch->stg_count_progrs; 
                            $projectid= $fetch->project_id;
                            $subprjectid= $fetch->sub_project_id;
                            $requestamt = $fetch->total_amount;
                            $table = "exp_pyrq_aprvl_rcrd ";
                            $fieldname = "exp_pyrq_id";
                            $refcolmn = "approve_status";
                            $dt = $fetch->created_on;
                            $datefomat = getdateformat($con); //D-M-Y
                            $dts = date($datefomat, strtotime($dt));
                            $created_by = $fetch->created_by;
                            $refid = $fetch->id;
                            $deptid = getdeptid($con, $created_by);
                            $approver_array=[];
                            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $created_by);
                            $approver_array[] = $employeeid;

                            if ($stat == 0) {
                                $status = 'Request Raised';
                                $color = 'color:orange';
                            } else {
                                $getfield = "action";
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                $color = 'color:green';
                            }
                            if ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $created_by);
                                $color1 = 'color:Red';
                            } else {
                                $data = statuswithother($con, 'exp_pyrq_aprvl_rcrd ', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
                                $color1 = 'color:Green';
                            }
                            
                            $approver_values = explode(',', $employeeid);

                    ?>
                    <?php
                        $statusText = isset($statusMapping[$fetch->is_approve_show]) ? $statusMapping[$fetch->is_approve_show] : 'Unknown';
                        $statusClass = 'status-' . $fetch->is_approve_show;
                        if($paymentaprl_type == 'hold'){
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->req_no) ? $fetch->req_no : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($requesterFullname) ? $requesterFullname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->pname) ? $fetch->pname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->dept_name) ? $fetch->dept_name : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        </tr>
                    <?php
                        }else if(in_array($sessionid, $approver_values)){
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->req_no) ? $fetch->req_no : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($requesterFullname) ? $requesterFullname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->pname) ? $fetch->pname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->dept_name) ? $fetch->dept_name : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        </tr>
                    <?php        
                        }
                    ?>
                    <?php
                        $i++;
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
    //$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $mpdf->WriteHTML($html);
    $mpdf->Output('Infra Payment Approval.pdf', 'D');
    //exit();    
?>