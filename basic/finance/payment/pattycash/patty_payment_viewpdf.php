<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");
include_once('../../../approvalmatrixfunction.php');
include_once('get_head.php');
include_once('fetch_payee_name.php');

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
$employee_code        = !empty($fetch->employee_code) ? $fetch->employee_code : 'NA';
$request_by           = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
//==============================================
$patty_operator = "Not Available";
if (!empty($fetch->patty_operator)) {
  $operatorIds = explode(',', $fetch->patty_operator);
  $operatorList = [];
  foreach ($operatorIds as $index => $empId) {
    $empId = trim($empId);
    if (!empty($empId)) {
      $empDetails = getAllemployeedetails($con, $empId);
      if (!empty($empDetails)) {
          $operatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
      }
    }
  }
  if (!empty($operatorList)) {
      $patty_operator = implode('<br>', $operatorList);
  }
}

//==================================================
//================ Account Operator ==================
$account_operator_name = "Not Available";
if (!empty($fetch->acc_oper)) {
    $accountOperatorIds = explode(',', $fetch->acc_oper);
    $accountOperatorList = [];
    foreach ($accountOperatorIds as $index => $empId) {
        $empId = trim($empId);
        if (!empty($empId)) {
            $empDetails = getAllemployeedetails($con, $empId);
            if (!empty($empDetails)) {
                $accountOperatorList[] = ($index + 1) . '. ' . strip_tags($empDetails);
            }
        }
    }
    if (!empty($accountOperatorList)) {
        $account_operator_name = implode('<br>', $accountOperatorList);
    }
}

//=========================================================
// $patty_operator       = !empty(getAllemployeedetails($con, $fetch->patty_operator)) ? getAllemployeedetails($con, $fetch->patty_operator) : "Not Available";
$request_date         = ($fetch->created_on && $fetch->created_on != '0000-00-00') ? date('Y-m-d', strtotime($fetch->created_on)): '';
$patty_acc_number     = !empty($fetch->patty_acc_number) ? $fetch->patty_acc_number : '';
$payment_request_for  = ($fetch->payment_request_for == '1') ? 'Petty Cash' : 'NA';
$payment_type         = ($fetch->payment_type == '1') ? 'Normal' : 'NA';
$organisation         = !empty($fetch->organisation) ? $fetch->organisation : 'NA';
$pname                = !empty($fetch->pname) ? $fetch->pname : 'NA';
$spname               = !empty($fetch->spname) ? $fetch->spname : 'NA';
$project_id           = !empty($fetch->prj_id) ? $fetch->prj_id    : 'NA';
$subproject_id        = !empty($fetch->subprj_id) ? $fetch->subprj_id : 'NA';
$bank_branch          = !empty($fetch->bank_branch) ? $fetch->bank_branch : 'NA';
$acc_name             = !empty($fetch->acc_name) ? $fetch->acc_name : 'NA';
$patty_maxlimit       = !empty($fetch->patty_maxlimit) ? $fetch->patty_maxlimit : 'NA';
$req_amount           = !empty($fetch->req_amount) ? $fetch->req_amount : 'NA';
$req_amount_words     = ($req_amount > 0) ? convertToIndianCurrency($req_amount) : 'NA';
$utr_no               = !empty($fetch->utr_no) ? $fetch->utr_no : 'NA';
$old_payment_snap     = !empty($fetch->payment_snap) ? $fetch->payment_snap : 'NA';
$old_telegram_attch   = !empty($fetch->telegram_attchment) ? $fetch->telegram_attchment : 'NA';
$old_other_attch      = !empty($fetch->other_attchmnet) ? $fetch->other_attchmnet : 'NA';
$remark               = !empty($fetch->remark) ? $fetch->remark : 'NA';
$unique_id            = !empty($fetch->unique_id) ? $fetch->unique_id : 'NA';
$available_balance    = !empty($fetch->available_balance) ? $fetch->available_balance : 'NA';
$inprocess_amount     = !empty($fetch->inprocess_amount) ? $fetch->inprocess_amount : 'NA';
$approved_amount      = !empty($fetch->approved_amount) ? $fetch->approved_amount : 'NA';
$expense_tgt_dt       = ($fetch->expense_tgt_dt && $fetch->expense_tgt_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->expense_tgt_dt)): 'NA';
$party_credit_limit    = !empty($fetch->party_credit_limit) ? $fetch->party_credit_limit : '0';
$party_drcr_balance    = !empty($fetch->party_drcr_balance) ? $fetch->party_drcr_balance : '0';
$party_inprocess_amount= !empty($fetch->party_inprocess_amount) ? $fetch->party_inprocess_amount : '0';
$party_balance         = !empty($fetch->party_balance) ? $fetch->party_balance : '0';
$SprjCrL               = !empty($fetch->SprjCrL) ? $fetch->SprjCrL : 'NA';
$subprj_value          = !empty($fetch->SprjCrL) ? $fetch->SprjCrL : 'NA';
$sprjDRCRbalance       = !empty($fetch->sprjDRCRbalance) ? $fetch->sprjDRCRbalance : 'NA';
$subprj_Incvalue       = !empty($fetch->subprj_Incvalue) ? $fetch->subprj_Incvalue : 'NA';
$totInprcesAmntSubprjwise = !empty($fetch->totInprcesAmntSubprjwise) ? $fetch->totInprcesAmntSubprjwise : 'NA';



if ($fetch->acc_type == 1) {
    $acc_type = 'Bank';
} elseif ($fetch->acc_type == 2) {
    $acc_type = 'Working Capital';
} else {
    $acc_type = 'NA';
}

//===================remark msg
$parts = explode('|', $remark);
$remark_text      = isset($parts[0]) ? trim($parts[0]) : '';
$problnc_message  = isset($parts[1]) ? trim($parts[1]) : 'Not Available';
$debit_message    = isset($parts[2]) ? trim($parts[2]) : 'Not Available';

$createdby        = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
$created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
$head             =  getHeadName($con, $fetch->head);
$creditor_display = getpartynmFromotherhead($con, $fetch->head, $fetch->payment_creditor);

//======================= Fetch Expense Request No link to this Petty Cash Request
$getRefNo     = mysqli_query($con, "SELECT GROUP_CONCAT(DISTINCT je.ref_no ORDER BY je.id SEPARATOR ', ') AS ref_no , SUM(je.total_amount) AS total_amount FROM exp_journal_expenditure_orginal eo INNER JOIN exp_journal_entry je ON je.id = eo.journal_id LEFT  JOIN exp_jrnl_hstry jh
        ON jh.journal_id = je.id WHERE eo.patty_request_no = '".$fetch->unique_id."' AND je.finl_aprvl NOT IN ('2','3')");
$refData      = mysqli_fetch_assoc($getRefNo);
$ref_no       = !empty($refData['ref_no']) ? $refData['ref_no'] : 'NA';
$total_amount = !empty($refData['total_amount']) ? $refData['total_amount'] : 0;

$balance_amount = $req_amount - $total_amount;

/**************  MPDF SETUP **************/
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

// HEADER
$mpdf->SetHTMLHeader('
    <h2 align="center" style="color:green; font-family:Arial;">Petty Cash Request Deatils</h2>
');

// FOOTER
$mpdf->setFooter('{PAGENO}');

?>
<html>
<head>
<style>
    body {
        font-family: Arial;
        font-size: 10px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 10px;
    }

    th, td {
        padding: 6px;
        text-align: left;
        vertical-align: top;
    }

    .info-table {
        width: 100%;
        border: 1px solid #ddd;
        margin-bottom: 15px;
    }

    .info-table td {
        border: 1px solid #ddd;
        padding: 6px 10px;
    }

    .info-label {
        font-weight: bold;
        width: 180px;
        background-color: #f5f5f5;
    }

    .category-header {
        background-color: #E0F7E3;
        color: green;
        padding: 7px 20px;
        font-size: 15px;
        font-weight: bold;
        margin-top: 8px;
        margin-bottom: 5px;
        border-left: 3px solid #176322ff;
        border-right: 3px solid #176322ff;
    }

    .data-table {
        width: 100%;
        border: 1px solid #ddd;
        margin-bottom: 15px;
    }

    .data-table th {
        background-color: #e8e8e8;
        border: 1px solid #ccc;
        padding: 6px;
        font-size: 10px;
        font-weight: bold;
    }

    .data-table td {
        border: 1px solid #ddd;
        padding: 6px;
        font-size: 10px;
    }

    .data-row {
        background-color: #fafafa;
    }

    .data-row:nth-child(even) {
        background-color: #ffffff;
    }

    .text-center {
        text-align: center;
    }
    
</style>
</head>
<body>

<!-- Basic Details Section -->
<div class="category-header">Basic Details</div>
<table class="info-table">
    <tr>
        <td class="info-label">Request No :</td><td><?php echo $unique_id; ?></td>
        <td class="info-label">Payment Req. For :</td><td><?php echo $payment_request_for; ?></td>
    </tr>
    <tr>
        <td class="info-label">Employee Code :</td><td><?php echo $employee_code; ?></td>
        <td class="info-label">Payment Type :</td><td><?php echo $payment_type; ?></td>
    </tr>
    <tr>
        <td class="info-label">PettyCash Account No :</td><td><?php echo $patty_acc_number; ?></td>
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
        <td class="info-label">Project Value :</td><td><?php echo $subprj_value; ?></td>
        <td class="info-label">Project Credit Limit: :</td><td><?php echo $SprjCrL; ?></td>
    </tr>
    <tr>
        <td class="info-label">Project Debit/Credit Balance:</td><td><?php echo $sprjDRCRbalance; ?></td>
        <td class="info-label">Project Inprocess Amount :</td><td><?php echo $totInprcesAmntSubprjwise; ?></td>
    </tr>
    <tr>
        <td class="info-label">Project Balance :</td><td><?php echo $subprj_Incvalue; ?></td>
        <td class="info-label">Account Type: :</td><td><?php echo $acc_type; ?></td>
    </tr>
    <tr>
        <td class="info-label">Head :</td><td><?php echo $head; ?></td>     
        <td class="info-label">Payment Credited To:</td><td><?php echo $creditor_display; ?></td>  
    </tr>
    <tr>
        <td class="info-label">Max Transaction Limit:</td><td><?php echo $patty_maxlimit; ?></td>
        <td class="info-label">HOCP Name :</td><td><?php echo $patty_operator; ?></td>
    </tr>
    <tr>
        <td class="info-label">Account Operator Name :</td><td><?php echo $account_operator_name; ?></td>
        <td class="info-label">Request Amount :</td><td><?php echo $req_amount; ?></td>
    </tr>
    <tr>
        <td class="info-label">Request Amount in Words :</td><td><?php echo $req_amount_words; ?></td>
        <td class="info-label">Created By :</td><td><?php echo $createdby; ?></td> 
    </tr>  
    <tr>
        <td class="info-label">Created On:</td><td><?php echo $created_on; ?></td>
        <td class="info-label">Expense RequestNo :</td><td><?php echo $ref_no; ?></td>  
    </tr>
    <tr>
        <td class="info-label">Expense Submission TGT Dt :</td><td><?php echo $expense_tgt_dt; ?></td>
        <td class="info-label">Total Expense Submitted: :</td><td><?php echo $total_amount; ?></td>
    </tr>
    <tr>
        <td class="info-label">Expense Need To Submit :</td><td><?php echo $balance_amount; ?></td>
        <td class="info-label">Credit Limit :</td><td><?php echo $party_credit_limit; ?></td>
    </tr>
    <tr>
      <td class="info-label">Debit/Credit Balance :</td><td><?php echo $party_drcr_balance; ?></td>
      <td class="info-label">Inprocess Amount :</td><td><?php echo $party_inprocess_amount; ?></td>
    </tr>
    <tr>
      <td class="info-label">Available Balance :</td><td><?php echo $party_balance; ?></td>
      <td class="info-label">Remark :</td><td><?php echo $remark_text; ?></td>
    </tr>
    <tr>
       <td class="info-label">Project Balance Message :</td><td><?php echo $problnc_message; ?></td>
       <td class="info-label">Debit Balance Message :</td><td><?php echo $debit_message; ?></td>
    </tr>
</table>

<!-- Action Message Section -->
<div class="category-header">Action Message</div>
<table class="data-table">
   <thead>
        <tr class="greenc">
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
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('PattyCash_Request_pdf.pdf', 'D'); 

exit;
?>