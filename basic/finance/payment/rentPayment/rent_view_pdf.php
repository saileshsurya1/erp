<?php
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
include('rent_function.php');
$mpdf = new mPDF('c',    // mode - default ''
 'A4-L',    // format - A4, for example, default ''
 11,     // font size - default 0
 'Calibri',    // default font family
 10,    // margin_left
 10,    // margin right
 10,    // margin top
 10,    // margin bottom
 5,     // margin header
 5,     // margin footer
 'L');  // L - landscape, P - portrait

$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
   
</div>');
$mpdf->setFooter('{PAGENO}'); 
ob_start();
//$sessionid = $_SESSION['ERP_SESS_ID'];
$id = $_GET["view_id"];
$query = "SELECT z.*,x.bank_payment_sts,x.payreq_status,x.organisation_id,x.pr_num,a.organisation,y.id as empid, y.fullname AS yname,d.*
    FROM `fin_all_pay_request` x
    JOIN `mstr_emp` y ON x.`payreq_by_id`=y.`id`
    JOIN `fin_payment_request` z ON x.`pay_request_id` = z.`id`
    JOIN `fin_payment_request_rent` d ON x.`pay_request_id` = d.`payreq_id`
    JOIN `prj_organisation` a ON x.`organisation_id`=a.`id`
    WHERE x.`pay_request_id`= '$id'";

$result = mysqli_query($con, $query); 
$fthpr = mysqli_fetch_object($result);

$getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' UNION (SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
    $getempcode = mysqli_fetch_object($getempcodedtls);
?> 
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <!--Basic Details-->
                <table> 
                    <thead class="bg-dark">             
                        <tr>
                            <th colspan='9' class="text-center">Rent Details View</th>
                        </tr>
                        <tr>
                            <th colspan='9' class="text-center">Basic</th>  
                        </tr>
                        <tr style="background-color: #e9ecef;">
                            <th>Request No</th>
                            <th>Request Date</th>
                            <th>Employee Code of Request By</th>
                            <th>Payment Request For</th>
                            <th>Created On</th>
                            <th>Request By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $fthpr->pr_num; ?></td>
                            <td><?php 
                                $reqdt = $fthpr->payreqdt;
                                $con_datefomat = getdateformat($con); // D-M-Y
                                $con_dt = date($con_datefomat, strtotime($reqdt));
                                echo $con_dt;
                            ?></td>
                            <td><?php echo $getempcode->empcode ? $getempcode->empcode : "Not Available"; ?></td>
                            <td><?php echo $fthpr->payreqfor; ?></td>
                            <td><?php 
                                $approveTime = $fthpr->created_on;
                                $newapproveTime = date('h:i:s', strtotime($approveTime));
                                $con_datefomat = getdateformat($con); // D-M-Y
                                $con_dt = date($con_datefomat, strtotime($approveTime));
                                echo $con_dt . " " . $newapproveTime;
                            ?></td>
                            <td><?php echo getemployeedetails($con, $fthpr->reqbyid); ?></td>
                        </tr>
                    </tbody>
                </table>

                <!--Action Details-->
                <table>
                    <thead class="bg-dark">
                        <tr>
                            <th colspan='8' class="text-center">Rent Payment Request Details</th>  
                        </tr>
                        <tr style="background-color: #e9ecef;">
                        <th>Organization Name</th>
                        <th>Year</th>
                        <th>Payment Month</th>
                        <th>Payment For Month</th>
                        <th>Type</th>
                        <th>Purpose</th>
                        <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $fthpr->organisation; ?></td>
                            <td><?php echo $fthpr->year; ?></td>
                            <td><?php echo getMonthName($fthpr->month); ?></td>
                            <td><?php echo getPreviousMonth($fthpr->month); ?></td>
                            <td><?php echo $fthpr->type; ?></td>
                            <td><?php echo $fthpr->purpose; ?></td>
                            <td><?php echo $fthpr->reqmsg; ?></td>
                        </tr>
                    </tbody>
                </table>

                <table>
                    <thead class="bg-dark">
                       <tr>
                            <th colspan='11' class="text-center">Rent Details</th>  
                        </tr>
                        <tr>
                            <th>Sl. No.</th>
                            <th>Rent Code</th>
                            <th>Rent EMI Code</th>
                            <th>Payment Date</th>
                            <th>Client</th>
                            <th>Project</th>
                            <th>Sub Project</th>
                            <th>Amount</th>
                         </tr>
                      </thead>
                      <tbody>
                         <?php
                            $dtls_qry =mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`year`,a.`month` FROM `fin_payment_request_rent_details` x,`prj_project` y,`prj_subproject` z,`fin_payment_request_rent` a WHERE x.`p_id`=y.`id` AND x.`sp_id`=z.`id` AND x.`payreq_id`='$id' AND a.`payreq_id`='$id' ");
                            $i =1;

                            while($rn_f = mysqli_fetch_object($dtls_qry)){
                               $ownerdetaisl = mysqli_query($con,"SELECT * FROM `prj_creditor` WHERE id = ".$rn_f->client);
                               $ownerdet = mysqli_fetch_object($ownerdetaisl);
                               $rentdetaisl = mysqli_query($con,"SELECT * FROM `rent_entry_details` WHERE rent_code = '".$rn_f->rnt_code."'");
                               $rentdet = mysqli_fetch_object($rentdetaisl);
                               $paydate = $rentdet->pymnt_dt;
                               $paydate = explode("-", $paydate);
                               //$paymentdate = $paydate[2]."-".$rn_f->month."-".$rn_f->year;
                               $date_format = getDateFormat($con);
                               $paymentdate = date($date_format, strtotime($rn_f->rnt_pymnt_dt));

                            ?>
                         <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $rn_f->rnt_code; ?></td>
                            <td><?php echo $rn_f->rent_emi_code; ?></td>
                            <td><?php echo $paymentdate; ?></td>
                            <td><?php echo $ownerdet->companynm; ?></td>
                            <td><?php echo $rn_f->pname; ?></td>
                            <td><?php echo $rn_f->spname; ?></td>
                            <!-- <td><?php //echo money_format('%!i', $rn_f->rate);?></td> -->
                            <td><?php echo $rn_f->rate;?></td>
                         </tr>
                         <?php $i++;} ?>
                         <tr>
                            <td colspan="5"></td>
                            <td><b>Total Amount :</b></td>
                            <!-- <td><?php //echo money_format('%!i', $ftch_rnt->ttl_rate); ?></td> -->
                            <td><?php //echo $ftch_rnt->ttl_rate; ?><b>
                               <?php
                                   $amount = preg_replace("/[^0-9.]/", "", $fthpr->ttl_rate);
                                   $amountinwords = convertToIndianCurrency((float)$amount);
                                   echo $fthpr->ttl_rate . " (" . $amountinwords . " Only /-) ";
                               ?>
                           </b></td>
                         </tr>
                    </tbody>
                </table>
                <?php
                // if (isset($_GET['view_id']) && $_GET['view_id'] != "") {
                //   $rqstid = $_GET['view_id'];
                //   $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' ORDER BY x.id ASC");
                // }

                // if (mysqli_num_rows($msgqr) > 0) {
                ?>
                <!-- <table>
                    <thead class="bg-dark">
                        <tr>
                            <th colspan='11' class="text-center">Approval Trail</th>  
                        </tr>
                        <tr style="background-color: #e9ecef;">
                        <th style="width: 73px;" class="text-center">Sl.NO</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action By</th>
                        <th class="text-center">Message</th>
                        <th class="text-center">Trail Date</th>
                        <th class="text-center">IP Address</th>
                    </tr>
                    </thead>
                    <tbody>
                      <?php
                        // $i = 1;
                        // while ($gtmsg = mysqli_fetch_object($msgqr)) {
                        //     $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $gtmsg->stat_msg_by");
                        //     $employee = mysqli_fetch_object($employeeQuery);

                        //     $approveTime = $gtmsg->created_on;
                        //     $newapproveTime = date('h:i A', strtotime($approveTime));
                        ?>
                        <tr>
                            <td><?php //echo $i; ?></td>
                            <td class="text-center"><?php //echo $gtmsg->stage_remark; ?></td>
                            <td><?php //echo $gtmsg->fullname; ?></td>
                            <td><?php //echo $gtmsg->reqaprvlmsg; ?></td>
                            <td><?php
                              // $created_on = $gtmsg->created_on;
                              // $con_datefomat = getdateformat($con); //D-M-Y
                              // $con_dt = date($con_datefomat, strtotime($created_on));
                              // $your_array = explode(" ", $created_on);
                              ?>
                              <?php //echo $con_dt . " " . $newapproveTime; ?></td>
                            <td><?php //echo $gtmsg->ipaddress ; ?></td>
                         </tr>
                         <?php $i++;// } }?>
                    </tbody>
                </table> -->
        </div>
    </div>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
$stylesheet = '<style>.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}
/* Common Table Styling */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px; /* Space between tables */
    }

    table th, table td {
        border: 1px solid #dee2e6;
        text-align: center;
        padding: 10px;
    }

    

    /* Light Gray Background for Specific Rows */
    tr[style="background-color: #e9ecef;"] th {
        background-color: #e9ecef;
        color: #333;
    }

    /* Center Text for Header Rows */
    th[colspan="6"].text-center {
        text-align: center;
        background-color: #495057;
        color: white;
        font-size: 1.1em;
    }

    /* Set Equal Heights */
    td {
        vertical-align: middle;
    }

    /* Add Space Between Tables */
    table + table {
        margin-top: 20px;
    }</style>';
$mpdf->WriteHTML($stylesheet,1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('RentDetails.pdf', 'D'); 
exit;
?>
