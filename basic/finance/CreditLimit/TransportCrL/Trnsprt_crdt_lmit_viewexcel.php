<?php
ob_start(); // 
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');


$id           = $_GET['id'];
$pg_type      = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 

$result = mysqli_query($con, "SELECT x.*, o.organisation,pr.pname,sp.spname,fp.bank_branch,fp.acc_name,fp.acc_type
                        FROM 
                            fin_patty_cash_request x  
                        LEFT JOIN 
                            fin_patty_cash fp ON fp.acc_number = x.patty_acc_number                 
                        LEFT JOIN 
                            mstr_emp y ON x.created_by = y.id
                        
                        LEFT JOIN 
                            prj_project pr ON x.prj_id = pr.id 
                        LEFT JOIN 
                            prj_subproject sp ON x.subprj_id = sp.id                       
                        LEFT JOIN 
                            prj_organisation o ON x.org_id = o.id                        
                        WHERE 
                            x.id = '$id'");


$fetch = mysqli_fetch_object($result);

$employee_code        = !empty($fetch->employee_code) ? $fetch->employee_code : '';
$request_by           = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
$patty_operator       = !empty(getAllemployeedetails($con, $fetch->patty_operator)) ? getAllemployeedetails($con, $fetch->patty_operator) : "Not Available";
$request_date         = ($fetch->created_on && $fetch->created_on != '0000-00-00') ? date('Y-m-d', strtotime($fetch->created_on)): '';
$patty_acc_number     = !empty($fetch->patty_acc_number) ? $fetch->patty_acc_number : '';
$payment_request_for  = ($fetch->payment_request_for == '1') ? 'Patty Cash' : 'NA';
$payment_type         = ($fetch->payment_type == '1') ? 'Normal' : 'NA';
$organisation         = !empty($fetch->organisation) ? $fetch->organisation : '';
$pname                = !empty($fetch->pname) ? $fetch->pname : '';
$spname               = !empty($fetch->spname) ? $fetch->spname : '';
$project_id           = !empty($fetch->prj_id) ? $fetch->prj_id    : '';
$subproject_id        = !empty($fetch->subprj_id) ? $fetch->subprj_id : '';
$bank_branch          = !empty($fetch->bank_branch) ? $fetch->bank_branch : '';
$acc_name             = !empty($fetch->acc_name) ? $fetch->acc_name : '';
$patty_maxlimit       = !empty($fetch->patty_maxlimit) ? $fetch->patty_maxlimit : '';
$req_amount           = !empty($fetch->req_amount) ? $fetch->req_amount : '';
$req_amount_words     = ($req_amount > 0) ? convertToIndianCurrency($req_amount) : '';
$utr_no               = !empty($fetch->utr_no) ? $fetch->utr_no : '';
$old_payment_snap     = !empty($fetch->payment_snap) ? $fetch->payment_snap : '';
$old_telegram_attch   = !empty($fetch->telegram_attchment) ? $fetch->telegram_attchment : '';
$old_other_attch      = !empty($fetch->other_attchmnet) ? $fetch->other_attchmnet : '';
$remark               = !empty($fetch->remark) ? $fetch->remark : '';
$unique_id            = !empty($fetch->unique_id) ? $fetch->unique_id : '';
$available_balance    = !empty($fetch->available_balance) ? $fetch->available_balance : '';
$inprocess_amount     = !empty($fetch->inprocess_amount) ? $fetch->inprocess_amount : '';
$approved_amount      = !empty($fetch->approved_amount) ? $fetch->approved_amount : '';



if ($fetch->acc_type == 1) {
    $acc_type = 'Bank';
} elseif ($fetch->acc_type == 2) {
    $acc_type = 'Working Capital';
} else {
    $acc_type = 'NA';
}

$createdby        = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
$created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';



// Excel Header
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Patty_Cash_Request.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<html>
<head>
<meta charset="UTF-8">
<style>
body {
    font-family: Arial, sans-serif;
    font-size: 13px;
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    margin-bottom: 12px;
}

td, th {
    border: 1px solid #999;
    padding: 6px;
    text-align: left;
    vertical-align: top;
    white-space: normal;
    word-break: break-word;
}

/* Main report title */
.main-title {
    background-color: #deece5ff;
    color: black;
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    padding: 10px;
    border: 2px solid #176322;
    margin-bottom: 10px;
}

/* Section headers  */
.section-header {
    background-color: #c1eed5;
    color: #14532d;
    font-weight: bold;
    font-size: 14px;
    text-align: center;
    padding: 8px;
    border: 2px solid #176322;
}

/* Label cells */
.info-label {
    font-weight: bold;
    background-color: #f5f5f5;
    width: 180px;
}

/* Table column headers */
.table-header th {
    background-color: #e8e8e8;
    font-weight: bold;
    text-align: center;
}

/* Center alignment */
.text-center {
    text-align: center;
}
</style>
</head>
<body>
<table width="100%" border="1">
    <tr><td class="main-title" colspan="6">Patty Cash Request Deatils</td></tr>
</table>

<table>
  <tr><td colspan="4" class="section-header">Basic Details</td></tr>
   <tr>
      <td class="info-label">Request No :</td><td><?php echo $unique_id; ?></td>
      <td class="info-label">Payment Req. For :</td><td><?php echo $payment_request_for; ?></td>
    </tr>
    <tr>
      <td class="info-label">Employee Code :</td><td><?php echo $employee_code; ?></td>
      <td class="info-label">Payment Type :</td><td><?php echo $payment_type; ?></td>
    </tr>
    <tr>
      <td class="info-label">PattyCash Account No :</td><td><?php echo $patty_acc_number; ?></td>
      <td class="info-label">Account Name :</td><td><?php echo $acc_name; ?></td>
    </tr>
    <tr>
      <td class="info-label">Organisation:</td><td><?php echo $organisation; ?></td>
      <td class="info-label">Project :</td><td><?php echo $pname; ?></td>
    </tr>
    <tr>
      <td class="info-label">Sub Project :</td><td><?php echo $spname; ?></td>
      <td class="info-label">Bank & Branch :</td><td><?php echo $bank_branch; ?></td>
    </tr>
    <tr>
      <td class="info-label">Account Type: :</td><td><?php echo $acc_type; ?></td>
      <td class="info-label">Head :</td><td><?php echo $head; ?></td>       
    </tr>
    <tr>
      <td class="info-label">Payment Credited To:</td><td><?php echo $creditor_display; ?></td>
      <td class="info-label">UTR NO :</td><td><?php echo $utr_no; ?></td>
    </tr>
    <tr>
      <td class="info-label">Max Transaction Limit:</td><td><?php echo $patty_maxlimit; ?></td>
      <td class="info-label">Account Operator Name :</td><td><?php echo $patty_operator; ?></td>
    </tr>
    <tr>
      <td class="info-label">Request Amount :</td><td><?php echo $req_amount; ?></td>
      <td class="info-label">Request Amount in Words :</td><td><?php echo $req_amount_words; ?></td>
    </tr>
    <tr>
      <td class="info-label">Created On:</td><td><?php echo $created_on; ?></td> 
      <td class="info-label">Created By :</td><td><?php echo $createdby; ?></td>
    </tr>
    <tr>
      <td class="info-label">Remark :</td><td><?php echo $remark; ?></td>
    </tr>
</table>


<table border="1" class="action-table" style="border-collapse: collapse; font-family: Arial;" width="100%">
    <tr>
      <td colspan="6" class="section-header">Action Message</td>
    </tr>
    <thead>
        <tr class="table-header">
            <th>Sl. NO</th>
            <th>Status</th>
            <th>Action By</th>
            <th>Date</th>
            <th>Message</th>
            <th>IP Address</th>           
        </tr>
    </thead>
    <tbody>
      <?php
        $pattyPay_id = $_GET['id'];
        $resqry = "SELECT * from  fin_patty_cash_request_approval where patty_pay_id='$pattyPay_id' order by id DESC";
        $resultapp = mysqli_query($con, $resqry);

        if (mysqli_num_rows($resultapp) == 0) {
          echo '<tr><td colspan="6" class="text-center">No record found</td></tr>';
        } else {
          $i = 1;
          while ($ftchappv = mysqli_fetch_object($resultapp)) {
            // Fetch employee name
            $splyqr = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$ftchappv->act_prsn' AND status = '1'");
            $fthst = mysqli_fetch_object($splyqr);
            $emp_name = isset($fthst->fullname) ? $fthst->fullname : 'NA';
      ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td class="text-warning2 fw-bolder"><?php echo $ftchappv->stage_remark; ?></td>
          <td><?php echo $emp_name; ?></td>
          <td><?php echo date('d-m-Y H:i:s', strtotime($ftchappv->act_time)); ?></td>
          <td><?php echo $ftchappv->msg; ?></td>
          <td><?php echo $ftchappv->ip_add; ?></td>
        </tr>
      <?php
            $i++;
          }
        }
      ?>
    </tbody>
</table>



</body>
</html>
<?php
exit; // <-- ADD EXIT
?>