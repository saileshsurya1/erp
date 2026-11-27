<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');


$id = $_GET['id'];
$pg_type    = isset($_GET['pg_type']) ? $_GET['pg_type'] : '';
$details_id = isset($_GET['details_id']) ? $_GET['details_id'] : 0;


if (in_array($pg_type, ['auto_matching', 'manual_matching'])) {

$result = mysqli_query($con,"SELECT x.*, de.*, de.id as details_id,
        fbi.id AS fbi_id, fbi.pr_num, fpe.payment_mode,
        o.organisation, pr.pname, sp.spname
        FROM single_statement_main_details x
        LEFT JOIN single_statement_details de ON x.id = de.parent_id
        LEFT JOIN fin_banking_imports fbi 
            ON DATE(fbi.transac_dt) = DATE(de.transaction_date) 
            AND fbi.reference = de.utr_number
            AND fbi.account_num = de.account_number
            AND fbi.transac_type = de.amount_type
            AND fbi.transac_amt = de.amount
        LEFT JOIN fin_payment_entry fpe ON fpe.bnkimprt_id = fbi.id
        LEFT JOIN prj_project pr ON x.project_id = pr.id
        LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id
        LEFT JOIN prj_organisation o ON x.organization_id = o.id
        WHERE x.id = '$id'");

} else {

$result = mysqli_query($con,"SELECT x.*, de.*, de.id as details_id,
        o.organisation, pr.pname, sp.spname
        FROM single_statement_main_details x
        LEFT JOIN single_statement_details de ON x.id = de.parent_id
        LEFT JOIN prj_project pr ON x.project_id = pr.id
        LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id
        LEFT JOIN prj_organisation o ON x.organization_id = o.id
        WHERE x.id = '$id'");

}

$fetch = mysqli_fetch_object($result);

$organisation      = $fetch->organisation ? $fetch->organisation : 'NA';
$pname             = $fetch->pname ? $fetch->pname : 'NA';
$spname            = !empty($fetch->spname) ? $fetch->spname : 'NA';
$bank_account_name = !empty($fetch->bank_account_name) ? $fetch->bank_account_name : 'NA';
$upload_file       = !empty($fetch->upload_file) ? $fetch->upload_file : 'NA';
$fbi_id            = $fetch->fbi_id ?: 'NA';
$details_id        = $fetch->details_id ?: 'NA';
$pr_num            = $fetch->pr_num ?: 'NA';
$payment_mode      = $fetch->payment_mode ?: 'NA';
$created_on        = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
$created_by        = !empty($fetch->created_by) ? $fetch->created_by : 'NA';
$createdby         = !empty(getAllemployeedetails($con,$created_by)) ? getAllemployeedetails($con,$created_by) : "Not Available";
$bulk_import       = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');
$type               = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';


header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Bank_statement_upload_Report.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>

<html>
<head>
<meta charset="UTF-8">
<style>
  body{
    font-family: Arial;
    font-size:13px;
  }
  table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
    margin-bottom:12px;
  }
  td,th{
    border:1px solid #999;
    padding:6px;
    vertical-align:top;
    word-break:break-word;
  }
  .main-title{
    background: #E0F7E3;
    font-weight:bold;
    font-size:16px;
    text-align:center;
    padding:10px;
    border:2px solid #176322;
  }
  .section-header{
    background:#E0F7E3;
    font-weight:bold;
    font-size:14px;
    text-align:center;
    border:1px solid #176322;
    padding:8px;
  }
  .info-label{
    font-weight:bold;
    background:#f5f5f5;
    width:180px;
  }
  .table-header th{
    background:#e8e8e8;
    text-align:center;
    font-weight:bold;
  }
  .text-center{
  text-align:center;
  }

</style>
</head>
<body>

<table width="100%" border="1">
  <tr><td class="main-title" colspan="10">Bank Statement Validation Upload Details</td></tr>
</table>

<table>
  <tr><td colspan="4" class="section-header">Basic Details</td></tr>
<?php if(in_array($pg_type,['auto_matching','manual_matching'])){ ?>

  <tr>
    <td class="info-label">Id</td><td><?php echo $details_id;?></td>
    <td class="info-label">Matched Id</td><td><?php echo $fbi_id;?></td>
  </tr>
  <tr>
    <td class="info-label">PR Number</td><td><?php echo $pr_num;?></td>
    <td class="info-label">Payment Mode</td><td><?php echo $payment_mode;?></td>
  </tr>
<?php } ?>
  <tr>
    <td class="info-label">Organisation</td> <td><?php echo $organisation;?></td>
    <td class="info-label">Project</td><td><?php echo $pname;?></td>
  </tr>
  <tr>
    <td class="info-label">Sub Project</td><td><?php echo $spname;?></td>
    <td class="info-label">Bank Account Name</td><td><?php echo $bank_account_name;?></td>
  </tr>
  <tr>
    <td class="info-label">Import Status</td><td><?php echo $bulk_import;?></td>
    <td class="info-label">Created On</td><td><?php echo $created_on;?></td>
  </tr>
  <tr>
    <td class="info-label">Created By</td><td><?php echo $createdby;?></td>
    <?php if(in_array($pg_type,['auto_matching'])){ ?>
      <td class="info-label">Type</td><td><?php echo $type;?></td>
    <?php } ?>
  </tr>
</table>

<table border="1">
  <tr><td colspan="12" class="section-header">Statement Details</td></tr>
  <thead>
    <tr class="table-header">
      <th>Sl No</th>
      <th>Unique ID</th>
      <th>Transaction Date</th>
      <th>Reference Number</th>
      <th>From Account Number</th>
      <th>To Account Number</th>
      <th>Transaction Type</th>
      <th>Amount</th> 
      <th>Closing Balance</th> 
      <th>Payee Name</th>   
      <th>Description</th>
      <th>Duplicate Type</th>
    </tr>
  </thead>
  <tbody>
      <?php
      $details_id = isset($_GET['details_id']) ? $_GET['details_id'] : 0;

      if(in_array($pg_type,['pending','recheck','hold'])){
      $sql_details="SELECT de.* FROM single_statement_details de WHERE de.parent_id='$id' ORDER BY de.id ASC";
      }
      else
      {
      $sql_details="SELECT de.*  FROM single_statement_details de WHERE de.id='$details_id'";
      }

      $result_details=mysqli_query($con,$sql_details);
      if(mysqli_num_rows($result_details)>0)
      {
        $slno=1;
        while($row=mysqli_fetch_object($result_details))
        {
          $single_bank_unique_id = !empty($row->single_bank_unique_id) ? $row->single_bank_unique_id : 'NA';
          $transaction_date  = (!empty($row->transaction_date) && $row->transaction_date!='0000-00-00')? date('d-m-Y H:i:s',strtotime($row->transaction_date)):'NA';
          $account_number    = !empty($row->account_number) ? $row->account_number:'NA';
          $to_account_number = !empty($row->to_account_number) ? $row->to_account_number:'NA';
          $amount_type       = !empty($row->amount_type) ? $row->amount_type:'NA';
          $amount            = !empty($row->amount) ? $row->amount:'NA';  
          $closing_balance   = !empty($row->closing_balance) ? $row->closing_balance : 'NA';        
          $description       = !empty($row->description) ? $row->description:'NA';
          $utr_number        = !empty($row->utr_number) ? $row->utr_number:'NA';
          $payee_name        = !empty($row->payee_name) ? $row->payee_name : 'NA';
          $duplicate_type    = !empty($row->duplicate_type) ? $row->duplicate_type : 'NA';

                        $duplicate_type_name = [
                            0 => 'Normal',
                            1 => 'Database Duplicate',
                            2 => 'Excel Duplicate',
                            3 => 'Database + Excel'
                        ];

                        $duplicate_type = isset($duplicate_type_name[$duplicate_type])
                            ? $duplicate_type_name[$duplicate_type]
                            : 'NA';
          ?>
          <tr>

            <td><?php echo $slno;?></td>
            <td><?php echo $single_bank_unique_id;?></td>
            <td><?php echo $transaction_date;?></td>
            <td><?php echo $utr_number;?></td>
            <td><?php echo $account_number;?></td>
            <td><?php echo $to_account_number;?></td>
            <td><?php echo $amount_type;?></td>
            <td><?php echo $amount;?></td>  
            <td><?php echo $closing_balance;?></td>      
            <td><?php echo $payee_name;?></td>      
            <td><?php echo $description;?></td>
            <td><?php echo $duplicate_type;?></td>

          </tr>
          <?php
          $slno++;
        }
      }
  else{
  echo "<tr>
  <td colspan='12' class='text-center'>No transaction details found</td></tr>";}
  ?>
  </tbody>
</table>

<table>
  <tr><td colspan="6" class="section-header">Action Message</td></tr>
  <tr class="table-header">
    <th>Sl No</th>
    <th>Status</th>
    <th>Action By</th>
    <th>Date</th>
    <th>Message</th>
    <th>IP Address</th>
  </tr>
  <tbody>
    <?php
      $single_statement_id = $_GET['id'];
      $resqry  ="SELECT *FROM single_statement_details_history WHERE single_statement_id='$single_statement_id'ORDER BY id DESC";
      $resultapp = mysqli_query($con,$resqry);

      if(mysqli_num_rows($resultapp)==0){
      echo "<tr><td colspan='6' class='text-center'>No record found</td></tr>";
      }else
      {
        $i=1;
        while($ftchappv = mysqli_fetch_object($resultapp)){
          $action_by = !empty($ftchappv->act_prsn)? getAllemployeedetails($con, $ftchappv->act_prsn): "Not Available";

          ?>
          <tr>
            <td><?php echo $i;?></td>
            <td><?php echo $ftchappv->stage_remark;?></td>
            <td><?php echo $action_by;?></td>
            <td><?php echo date('d-m-Y H:i:s',strtotime($ftchappv->act_time));?></td>
            <td><?php echo $ftchappv->msg;?></td>
            <td><?php echo $ftchappv->ip_add;?></td>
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
exit;
?>