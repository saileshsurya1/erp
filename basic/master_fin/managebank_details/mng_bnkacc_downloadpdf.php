<?php
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
    include_once("../../mpdf/mpdf/mpdf.php");

    $query = $_GET['query'];
    $bankacc_type = $_REQUEST['bankacc_type'];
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
            <h2 colspan="12" align="center"> Mange Bank Account Number List Details</h2>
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
                    <tr class="bg-dark">
                        <th class="text-center" >Sl No.</th>    
                        <th class="text-center" id="organisation">Organisation</th>
                        <th class="text-center" id="bnkname">Bank Name</th>
                        <th class="text-center" id="branch">Branch</th>
                        <th class="text-center" id="accnum">Account Number</th>
                        <th class="text-center" id="lname">Location</th>
                        <th class="text-center" id="crt_dt">Created On</th>
                        <th class="text-center" id="fullname">Created By</th>
                        <th class="text-center" id="status">Status</th>
                        <th class="text-center" id="aprvlsts">Approval Status Details</th>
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
                            $statusText = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown';
                            $statusClass = 'status-' . $fetch->status;

                            $url ="master_fin/managebank_details/mngbankaccount.php";
                            $menuid = getMenuById($con, $url);
                            $stat = $fetch->status;  
                            $stage_no = $fetch->stage_no;
                            $projectid= '';
                            $subprjectid= '';
                            $requestamt = '';
                            $dt = $fetch->created_on;
                            $datefomat = getdateformat($con); //D-M-Y
                            $dts = date($datefomat, strtotime($dt));
                            $table = "fin_bank_history_details";
                            $fieldname = "parent_id";
                            $refid = $fetch->id;
                            $refcolmn = "approve_status";
                            $empid = $fetch->created_by;
                            $deptid = getdeptid($con, $empid);
                            $approver_array=[];
                            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                            $approver_array[] = $employeeid;
                            if ($stat == 0) {
                                $status = 'Request Raised';
                                $color = 'color:orange';
                            } else {
                                $getfield = "remark";
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                $color = 'color:green';
                            }
                            if ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                $color1 = 'color:Red';
                            } else {
                                $data = statuswithother($con, 'fin_bank_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
                                $color1 = 'color:Green';
                            }
                            $approver_values = explode(',', $employeeid);
                    ?>
                    <?php
                        $statusText = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown';
                        $statusClass = 'status-' . $fetch->status;
                        if($bankacc_type == 'hold'){
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->bankname) ? $fetch->bankname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->branch) ? $fetch->branch : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->accnum) ? $fetch->accnum : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->lname) ? $fetch->lname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        </tr>
                    <?php
                        }else if($bankacc_type == 'approve'){
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->bankname) ? $fetch->bankname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->branch) ? $fetch->branch : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->accnum) ? $fetch->accnum : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->lname) ? $fetch->lname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        </tr>
                    <?php        
                        }else if($bankacc_type == 'reject'){
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->bankname) ? $fetch->bankname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->branch) ? $fetch->branch : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->accnum) ? $fetch->accnum : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->lname) ? $fetch->lname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        </tr>
                    <?php        
                        }else if($bankacc_type == 'recheck'){
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->bankname) ? $fetch->bankname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->branch) ? $fetch->branch : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->accnum) ? $fetch->accnum : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->lname) ? $fetch->lname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        </tr>
                    <?php        
                        }else if(in_array($sessionid, $approver_values)){
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->bankname) ? $fetch->bankname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->branch) ? $fetch->branch : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->accnum) ? $fetch->accnum : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->lname) ? $fetch->lname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                            <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                            <td class="text-center"><font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font></td>
                        </tr>
                    <?php        
                        }else{
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->bankname) ? $fetch->bankname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->branch) ? $fetch->branch : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->accnum) ? $fetch->accnum : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->lname) ? $fetch->lname : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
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
    $mpdf->Output('Manage bank account number.pdf', 'D');
    //exit();   
?>