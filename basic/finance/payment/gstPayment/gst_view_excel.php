<?php
header("Cache-Control: no-cache, must-revalidate");
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$id = $_GET["view_id"];
$query = "SELECT x.*,z.*,a.organisation,y.id as empid, y.fullname,b.pname,c.spname 
      FROM `fin_all_pay_request` x
      LEFT JOIN `mstr_emp` y ON x.`payreq_by_id`=y.`id`
      LEFT JOIN `fin_payment_request` z ON x.`pay_request_id` = z.`id`
      LEFT JOIN `prj_organisation` a ON x.`organisation_id`=a.`id`
      LEFT JOIN `prj_project` b ON x.`project_id`=b.`id`
      LEFT JOIN `prj_subproject` c ON x.`sub_prj`=c.`id`
      WHERE x.`pay_request_id`= '$id'";

$result = mysqli_query($con, $query); 
$fthpr = mysqli_fetch_object($result);

$getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' UNION (SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
    $getempcode = mysqli_fetch_object($getempcodedtls);
$filename = "GSTDetails.xls";
header("Content-Disposition: attachment; filename=$filename");
?>

<!--Basic Details-->
<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='10' class="text-center">GST Details View</th>
        </tr>
        <tr>
            <th colspan='10' class="text-center">Basic</th>  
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
            <td><?php echo getemployeedetails($con, $fthpr->payreq_by_id); ?></td>
        </tr>
    </tbody>
</table>

<?php
$gstqr = mysqli_query($con, "SELECT x.*, y.sname FROM `fin_payment_request_gst` x, `prj_state` y WHERE x.`statenm`=y.`id` AND x.`payreq_id`='$id'");

$fthgst = mysqli_fetch_object($gstqr);
?>
<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='10' class="text-center">GST Payment Request Details</th>  
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Organization Name</th>
            <th>Creditor Name</th>
            <th>State</th>
            <th>GSTIN No</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Project Name</th>
            <th>Sub Project Name</th>
            <th>Request Amount (In Words)</th>
            <th>Message</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?php echo $fthpr->organisation; ?></td>
            <td><?php  echo 'NA'; ?></td>
            <td><?php echo $fthgst->sname; ?></td>
            <td><?php echo $fthgst->gstin; ?></td>
            <td><?php
                       $fromdt = $fthgst->fromdt;
                       $con_datefomat = getdateformat($con); //D-M-Y
                       $con_dt = date($con_datefomat, strtotime($fromdt));
                       echo $con_dt ; ?></td>
            <td><?php $todt = $fthgst->todt;
                       $con_datefomat = getdateformat($con); //D-M-Y
                       $con_dt = date($con_datefomat, strtotime($todt));
                       echo $con_dt ; ?></td>
            <td><?php echo $fthpr->pname; ?></td>
            <td><?php echo $fthpr->spname; ?></td>
            <td><?php
                   $amount = preg_replace("/[^0-9.]/", "", $fthgst->amnt);
                   $amountinwords = convertToIndianCurrency((float)$amount);
                   echo $fthgst->amnt . " (" . $amountinwords . " Only /-) ";
               ?></td>
            <td><?php echo $fthgst->reqmsg; ?></td>
        </tr>
    </tbody>
</table>

<?php
$i=1;
if (isset($_GET['view_id']) && $_GET['view_id'] != "") {
  $rqstid = $_GET['view_id'];
  $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' ORDER BY x.id ASC");
}

if (mysqli_num_rows($msgqr) > 0) {
?>
<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='10' class="text-center">Approval Trail</th>  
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
        $i = 1;
        while ($gtmsg = mysqli_fetch_object($msgqr)) {
            $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $gtmsg->stat_msg_by");
            $employee = mysqli_fetch_object($employeeQuery);

            $approveTime = $gtmsg->created_on;
            $newapproveTime = date('h:i A', strtotime($approveTime));
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td class="text-center"><?php echo $gtmsg->stage_remark; ?></td>
            <td><?php echo $gtmsg->fullname; ?></td>
            <td><?php echo $gtmsg->reqaprvlmsg; ?></td>
            <td><?php
              $created_on = $gtmsg->created_on;
              $con_datefomat = getdateformat($con); //D-M-Y
              $con_dt = date($con_datefomat, strtotime($created_on));
              $your_array = explode(" ", $created_on);
              ?>
              <?php echo $con_dt . " " . $newapproveTime; ?></td>
            <td><?php echo $gtmsg->ipaddress ; ?></td>
         </tr>
         <?php $i++; } }?>
    </tbody>
    </table>

