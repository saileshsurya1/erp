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
$query = "SELECT z.payreqdt,z.empcode,z.payreqfor,z.created_on,x.bank_payment_sts,x.payreq_status,x.organisation_id,x.pr_num,x.payreq_by_id,a.organisation,b.pname,c.spname,d.id as dId,d.companynm, e.subtypenm,f.rqst_amnt,f.reqmsg,f.attachments,f.client_nm,f.crdtbal,f.dbtr_typ,y.id as empid
FROM `fin_all_pay_request` x
JOIN `fin_payment_request` z ON x.`pay_request_id` = z.`id`
JOIN `prj_organisation` a ON x.`organisation_id` = a.`id`
JOIN `prj_project` b ON x.`project_id` = b.`id`
JOIN `prj_subproject` c ON x.`sub_prj` = c.`id`
JOIN `fin_payment_request_collection` f ON x.`pay_request_id` = f.`payreq_id`
JOIN `fin_customers` d ON f.`client_nm` = d.`id`
JOIN `fin_grouping_subtype` e ON f.`dbtr_typ` = e.`id`
JOIN `mstr_emp` y ON z.`reqbyid` = y.`id`
WHERE x.`pay_request_id` = '$id'";

$result = mysqli_query($con, $query); 
$fthpr = mysqli_fetch_object($result);

$getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' UNION (SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
    $getempcode = mysqli_fetch_object($getempcodedtls);
$filename = "CollectionDetails.xls";
header("Content-Disposition: attachment; filename=$filename");
?>

<!--Basic Details-->
<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='9' class="text-center">Collection Details View</th>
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
            <td><?php echo getemployeedetails($con, $fthpr->payreq_by_id); ?></td>
        </tr>
    </tbody>
</table>


<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='8' class="text-center">Collection Payment Request Details</th>  
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Organization Name</th>
            <th>Project Name</th>
            <th>Sub Project Name</th>
            <th>Debtor Type</th>
            <th>Client Name</th>
            <th>Debit/Credit Balance</th>
            <th>Request Amount (In Words)</th>
            <th>Message</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?php echo $fthpr->organisation; ?></td>
            <td><?php echo $fthpr->pname; ?></td>
            <td><?php echo $fthpr->spname; ?></td>
            <td><?php echo $fthpr->subtypenm; ?></td>
            <td><?php
                $id = $fthpr->client_nm;
                $partynm = 'companynm';
                $pancol = 'pan';
                $tancol = 'tan';
                $lnkwith = 'fin_customers';
                $debtor_type =  $fthpr->dbtr_typ;
                echo getDebtorTypeDetails($con,$id, $partynm,$pancol,$tancol,$lnkwith,$debtor_type);
            ?></td>
            <td>&#x20B9; <?php echo $fthpr->crdtbal; ?></td>
            <td><?php
                $amount = preg_replace("/[^0-9.]/", "", $fthpr->rqst_amnt);
                $amountinwords = convertToIndianCurrency((float)$amount);
                echo $fthpr->rqst_amnt . " (" . $amountinwords . " Only /-) ";
            ?></td>
            <td><?php echo $fthpr->reqmsg; ?></td>
        </tr>
    </tbody>
</table>

<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='11' class="text-center">Beneficiary Details</th>  
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Beneficiary Name</th>
            <th>Sub Type</th>
            <th>Account Type</th>
            <th>Account Number</th>
            <th>Bank Name</th>
            <th>IFSC/SWIFT Code</th>
            <th>Branch Name</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $bene_id = $fthpr->client_nm;
        $lnkwith = 'fin_customers';
        $subtypes = getSubtypeIds($con, $lnkwith);
        $details = getBeneficiaryDetails($con, $subtypes, $bene_id);
        ?>
        <tbody>
            <tr>
                <td class="clblue"><?php echo $details['beneficiary_name'];?></td>
                <td class="clblue"><?php echo $details['subtype_name']; ?></td>
                <td class="clblue"><?php echo $details['accunt_type']; ?></td>
                <td class="clblue"><?php echo $details['account_no'];?></td>
                <td class="clblue"><?php echo $details['bankname'];?></td>
                <td class="clblue"><?php echo $details['ifsccode'];?></td>
                <td class="clblue"><?php echo $details['branchname'];?></td>
            </tr>
        </tbody>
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

<?php
// for details of pan,department of party name
function getDebtorTypeDetails($con, $id,$partyColumn, $panColumn, $tanColumn, $lnkwith, $dbtrtype='') {
    $table = mysqli_real_escape_string($con, $lnkwith);

    $query_str = "SELECT id, `$partyColumn`, `$panColumn`, `$tanColumn`, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$table` WHERE `status`='1' AND `id` = $id";

    if ($dbtrtype) {
        $query_str .= " AND group_subtype='" . mysqli_real_escape_string($con, $dbtrtype) . "'";
    }

    $query = mysqli_query($con, $query_str);
    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $pan = '';
            if ($row['pan_or_tan_prefer'] == 0) {
                $pan = $row[$panColumn];
            } elseif ($row['pan_or_tan_prefer'] == 1) {
                $pan = $row[$tanColumn];
            }

            // Get state name
            $state = '';
            $getstate = mysqli_query($con, "SELECT sname FROM prj_state WHERE id='" . mysqli_real_escape_string($con, $row['supplyplace']) . "'");
            if ($statede = $getstate->fetch_object()) {
                $state = $statede->sname;
            }

            $phone = htmlspecialchars($row['bilphone']);
            $depart = htmlspecialchars($row['dprtmnt']);
            $partyName = htmlspecialchars($row[$partyColumn]);

            $employeedetails = $partyName."(".$pan.",".$state.",".$phone. "," . $depart . ")";
            return $employeedetails;
        }
    }
}

?>
