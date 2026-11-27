<?php
    ob_start();
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
    include_once("../../mpdf/mpdf/mpdf.php");

    $query = $_GET['query'];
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
            <h2 colspan="12" align="center">Payment Request For Me List Details</h2>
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
                        <th class="text-center" >Sl No.</th>
                        <th class="text-center" >Request No.</th>
                        <th class="text-center" >Request By.</th>
                        <th class="text-center" >Request for.</th>
                        <th class="text-center" >Total amount</th>
                        <th class="text-center" >Purpose</th>
                        <th class="text-center" >Organisation</th>
                        <th class="text-center" >Request Date</th>
                        <th class="text-center" >Approval Status</th>
                        <th class="text-center" >Approval Status Details</th>
                        <th class="text-center" >Payemnt Mode</th>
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
                            $req_for = $fetch->req_for;
                            if ($fetch->pay_type == 'Infra') {
                                $url = "expense/panel/payment_reqst_by_me/infrapayreqbyme.php";	
                            } else {
                                $url = "expense/panel/payment_reqst_by_me/payreqbyme.php";	
                            }
                            $menuid = getMenuById($con, $url); 
                            $stat = $fetch->is_approve_show;  
                            $stage_no = $fetch->stg_count_progrs; 
                            $projectid= $fetch->project_id;
                            $subprjectid= $fetch->sub_project_id;
                            $requestamt = $fetch->total_amount;
                            $payment_mode_status = $fetch->payment_status;
				            $bankstats = $fetch->bank_payment_sts;
                            $table = "exp_pyrq_aprvl_rcrd ";
                            $fieldname = "exp_pyrq_id";
                            $refcolmn = "approve_status";
                            $dt = $fetch->created_on;
                            $datefomat = getdateformat($con); //D-M-Y
                            $dts = date($datefomat, strtotime($dt));
                            $empid = $fetch->created_by;
                            //$req_by = $fetch->req_by;
                            $refid = $fetch->id;
                            $deptid = getdeptid($con, $empid);
                            $approver_array=[];
                            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                            $approver_array[] = $employeeid;
                            
                            
                            $statusText = isset($statusMapping[$fetch->is_approve_show]) ? $statusMapping[$fetch->is_approve_show] : 'Unknown';
                            $statusClass = 'status-' . $fetch->is_approve_show;
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $i; ?></td>
                        <td class="text-center"><?php echo (!empty($fetch->req_no) ? $fetch->req_no : 'Not Available'); ?></td>
                        <td class="text-center"><?php echo getAllemployeedetails($con, $req_by); ?></td>
                        <td class="text-center"><?php echo getAllemployeedetails($con, $req_for); ?></td>
                        <td class="text-center"><?php echo (!empty($fetch->total_amount) ? $fetch->total_amount : 'Not Available'); ?></td>
                        <td class="text-center"><?php echo (!empty($fetch->purpose) ? $fetch->purpose : 'Not Available'); ?></td>
                        <td class="text-center"><?php echo (!empty($fetch->organisation) ? $fetch->organisation : 'Not Available'); ?></td>
                        <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                        <td class="text-center">
                            <?php
                                if ($stat == '0' && $bankstats == '0') {
                                    $status = 'Request Raised';
                                    $color = 'color: Orange';
                                    echo '<span style="' . $color . '">' . $status . '</span>';
                                } elseif ($stat != '1' && $bankstats == '0') {
                                    $getfield = "action";
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color: Red';
                                    echo '<span style="' . $color . '">' . $status . '</span>';
                                } elseif ($stat == '1' && $bankstats == '0') {
                                    $getfield = "action";
                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                    $color = 'color: green';
                                    $status .= "<br><br> First Stage Banking approval pending";
                                    echo '<span style="' . $color . '">' . $status . '</span>';
                                } elseif ($stat != '0' && $bankstats != '0') {
                                    if ($bankstats == '2') {
                                        $status = 'Second Stage Banking Approval Pending';
                                    } elseif ($bankstats == '3') {
                                        $status = 'Third Stage Banking Approval Pending';
                                    } elseif ($bankstats == '1') {
                                        $status = 'Banking Approval Approved';
                                    } elseif ($stat == '6' && $bankstats == '4') {
                                        $status = 'Reject By First Stage Banking Approver';
                                    } elseif ($bankstats == '5') {
                                        $status = 'Reject By Second Stage Banking Approver';
                                    } elseif ($bankstats == '6') {
                                        $status = 'Reject By Third Stage Banking Approver';
                                    }
                                    $color = 'color: blue';
                                    echo '<span style="' . $color . '">' . $status . '</span>';
                                }
                            ?>
                        </td>
                        <td class="text-center">
                            <?php
                                $color = ''; 
                                $data = '';

                                if ($stat == 0 || $stat == 2) {
                                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
                                    $color = 'color:Red';
                                } else {
                                    $message = ''; 
                                    $bankdatat = ''; 

                                    if ($bankstats == '0' && $stat == '1') {
                                        $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
                                        $bankdatat = 'Banking Approval Pending by Rohit Mallik, Vishwajeet Kumar, Umesh Chandra Rout, Rahul Sharma';
                                    } elseif ($bankstats == '2') {
                                        $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
                                        $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                                    } elseif ($bankstats == '3') {
                                        $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
                                        $bankdatat = 'Banking Approval Pending by Babita Singh';
                                    } elseif ($bankstats == '1') {
                                        $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
                                        $bankdatat = 'Banking Approval Approved';
                                    } elseif ($stat == '6' && $bankstats == '4') {
                                        $message = '';
                                        $bankdatat = 'Reject By First Stage Banking Approver';
                                    } elseif ($stat == '6' && $bankstats == '0') {
                                        $message = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
                                        $bankdatat = '';
                                    } elseif ($bankstats == '5') {
                                        $message = '';
                                        $bankdatat = 'Reject By Samarendra Sangram Singh';
                                    } elseif ($bankstats == '6') {
                                        $message = '';
                                        $bankdatat = 'Reject By Babita Singh';
                                    }

                                    $data = $message . "<br><br><b>" . $bankdatat . "</b>";
                                    $color = 'color:Green';
                                }

                                echo '<span style="' . $color . '"><b>' . $data . '</b></span>';
                            ?>
                        </td>
                        <td class="text-center">
                            <?php 
                                if ($payment_mode_status != 0 && $bankstats == 0 && $fetch->is_approve_show == 1) {
                                    $msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'");
                                    $getbank = mysqli_fetch_object($msgqr1);
                                    $totalCount = $getbank->total;

                                    if ($totalCount > 0) {
                                        $status = ($getbank->pay_approval_stat == '2') ? 'payment completed (Assigned)' : 'payment in process';
                                        echo '<span style="color: Orange;"><b>Online</b></span><br><span style="color: Green; font-weight: 800;"><b>' . $status . '</b></span>';
                                    } else {
                                        echo '<span style="color: Orange;"><b>Online</b></span><br><span style="color: blue;"><b>Not Yet Started</b></span>';
                                    }
                                } elseif ($payment_mode_status == 0 && $bankstats != 0 && $fetch->is_approve_show == 1) {
                                    $msgqr2 = mysqli_query($con, "SELECT COUNT(*) AS total, `pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '$fetch->req_no'");
                                    $getbank2 = mysqli_fetch_object($msgqr2);
                                    $totalCount2 = $getbank2->total;

                                    if ($totalCount2 > 0) {
                                        $status = ($getbank2->pay_approval_stat == '2') ? 'payment completed (Assigned)' : 'payment in process';
                                        echo '<span style="color: Orange;"><b>Offline</b></span><br><span style="color: Green; font-weight: 800;"><b>' . $status . '</b></span>';
                                    } else {
                                        echo '<span style="color: Orange;"><b>Offline</b></span><br><span style="color: blue;"><b>Not Yet Started</b></span>';
                                    }
                                } else {
                                    echo '<span style="color: blue;"><b>Not Yet Started</b></span>';
                                }
                            ?>
                        </td>
                        <?php
                            $i++;
                            //}
                        ?>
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
    //$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $mpdf->WriteHTML($html);
    $mpdf->Output('Payment requestforme.pdf', 'D');
    //exit();    
?>