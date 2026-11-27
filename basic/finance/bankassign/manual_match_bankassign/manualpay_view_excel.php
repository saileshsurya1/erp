<?php
ob_start(); // 
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');


$id = $_GET['id'];
$manualpay_id = isset($_GET['manualpay_id']) ? $_GET['manualpay_id'] : 0; 
$pg_type      = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 

$result = mysqli_query($con, "SELECT 
        fmp.*, fbi.id AS fbi_id,fbi.pr_num, fpe.payment_mode, de.id As details_id,fbi.transac_dt,fbi.reference,fbi.transac_type,fbi.transac_amt,fbi.payee_name,
        o.organisation,z.accnm, fsp.upload_file
    FROM fin_manual_payment fmp
    LEFT JOIN fin_banking_imports fbi ON fmp.import_id = fbi.id
    LEFT JOIN fin_statement_preview fsp ON fbi.preview_id = fsp.id
    LEFT JOIN single_statement_details de 
        ON DATE(fbi.transac_dt) = DATE(de.transaction_date) 
        AND fbi.reference = de.utr_number
        AND fbi.account_num = de.account_number
        AND fbi.transac_type = de.amount_type
        AND fbi.transac_amt = de.amount
    LEFT JOIN fin_payment_entry fpe ON fpe.bnkimprt_id = fbi.id
    LEFT JOIN prj_organisation o ON fmp.org_id = o.id
    LEFT JOIN fin_bankaccount z ON fsp.bnkacc_id = z.id
    WHERE fmp.id = '$manualpay_id'");
$fetch = mysqli_fetch_object($result);

$organisation      = $fetch->organisation ? $fetch->organisation : 'NA';
$accnm             = !empty($fetch->accnm) ? $fetch->accnm : 'NA';
$created_on        = (!empty($fetch->manualpay_created_on) && $fetch->manualpay_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->manualpay_created_on)) : '0000-00-00';
$created_by        = !empty($fetch->manualpay_create_by) ? $fetch->manualpay_create_by : 'Na';
$createdby         = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
$fbi_id            =  $fetch->fbi_id  ?: 'na';
$details_id        =  $fetch->details_id  ?:'na';
$pr_num            =  $fetch->pr_num  ?: 'na';
$payment_mode      =  $fetch->payment_mode  ?: 'na'; 
$upload_file       = !empty($fetch->upload_file) ? $fetch->upload_file : 'NA';
$paymanual_unique_id =  $fetch->paymanual_unique_id  ?: 'Not Found'; 

// Excel Header
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Manualmatch_paymentAssign_Report.xls");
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
      background-color: #E0F7E3;
      color: black;
      font-size: 16px;
      font-weight: bold;
      text-align: center;
      padding: 10px;
      border: 1px solid #176322;
      margin-bottom: 10px;
  }

  /* Section headers  */
  .section-header {
      background-color: #E0F7E3;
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
    <tr><td class="main-title" colspan="8">Manual Match Payment Assign Statement Upload Details</td></tr>
</table>
<table>
  <tr>
    <td colspan="4" class="section-header">Basic Details</td>
  </tr>
   <tr>
      <td class="info-label">Unique Id :</td><td><?php echo $paymanual_unique_id; ?></td>
      <td class="info-label">Id :</td><td><?php echo $fbi_id; ?></td>
    </tr>
    <tr>
      <td class="info-label">Matched Id :</td><td><?php echo $details_id; ?></td>
      <td class="info-label">PR Number :</td><td><?php echo $pr_num; ?></td>    
    </tr>
    <tr>
      <td class="info-label">Payment Mode :</td><td><?php echo $payment_mode; ?></td>
      <td class="info-label">Organization :</td><td><?php echo $organisation; ?></td>
    </tr>
    <tr>
      <td class="info-label">Bank Account Name :</td><td><?php echo $accnm; ?></td>
      <td class="info-label">Created On :</td><td><?php echo $created_on; ?></td>   
    </tr>
    <tr>   
      <td class="info-label">Created By: :</td><td><?php echo $createdby; ?></td>
    </tr>
</table>

<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; font-family: Arial; font-size:13px;" width="100%">
    <tr>
      <td colspan="8" class="section-header">Statement Details</td>
    </tr>
    <thead>
        <tr class="table-header">
            <th>Sl. No</th>
            <th>Transaction Date</th>
            <th>UTR/Reference Number</th>
            <th>Account Number</th>
            <th>Transaction Type</th>
            <th>Amount</th>
            <th>Description / Remark</th>
        </tr>
    </thead>
    <tbody>
        <?php          
            
            $sql_details = "SELECT * FROM fin_banking_imports  WHERE id = '$fbi_id'";
           

            $result_details = mysqli_query($con, $sql_details);

            if (mysqli_num_rows($result_details) > 0) {
                $slno = 1;
                while ($row = mysqli_fetch_object($result_details)) {
                    $transac_dt        = !empty($fetch->transac_dt) && $fetch->transac_dt != '0000-00-00' && $fetch->transac_dt != '0000-00-00 00:00:00'? date('d-m-Y ', strtotime($fetch->transac_dt)): 'NA';
                    $account_num       = !empty($row->account_num) ? $row->account_num : 'NA';
                    $dscrptn           = !empty($row->dscrptn) ? $row->dscrptn : 'NA';
                    $reference         = $fetch->reference  ?: 'NA';
                    $transac_type      = $fetch->transac_type  ?: 'NA';
                    $transac_amt       = $fetch->transac_amt  ?: 'NA';  

                    echo "<tr>
                            <td>{$slno}</td>
                            <td>{$transac_dt}</td>
                            <td>{$reference}</td>
                            <td>{$account_num}</td>
                            <td>{$transac_type}</td>
                            <td>{$transac_amt}</td>                          
                            <td>{$dscrptn}</td>
                        </tr>";
                    $slno++;
                }
            } else {
                echo "<tr><td colspan='9' class='text-center'>No transaction details found.</td></tr>";
            }
        ?>
    </tbody>
</table>

<table border="1" class="action-table" style="border-collapse: collapse; font-family: Arial;" width="100%">
    <tr>
      <td colspan="5" class="section-header">Modification History</td>
    </tr>
    <thead>
        <tr class="table-header">
            <th>Sl. No</th>                        
            <th>New UTR</th>
            <th>Old UTR</th>
            <th>Modified By</th>
            <th>Modified On</th>  
        </tr>
    </thead>
    <tbody>
        <?php                   
        $sql_details = "SELECT * FROM fin_manual_payment fmp  WHERE fmp.id = '$manualpay_id'";                  
        $result_details = mysqli_query($con, $sql_details);

        if (mysqli_num_rows($result_details) > 0) {
            $slno = 1;
            while ($row = mysqli_fetch_object($result_details)) {
                $manualpay_created_on = (!empty($row->manualpay_created_on) && $row->manualpay_created_on !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->manualpay_created_on)) : 'NA';
                $manualpay_create_by  = !empty($row->manualpay_create_by)? getAllemployeedetails($con, $row->manualpay_create_by): "Not Available";
                $old_utr              = !empty($row->old_utr) ? $row->old_utr : 'NA';
                $new_utr              = !empty($row->new_utr) ? $row->new_utr : 'NA';
                

                echo "<tr>
                        <td>{$slno}</td>
                        <td>{$new_utr}</td>
                        <td>{$old_utr}</td>
                        <td>{$manualpay_create_by}</td>
                        <td>{$manualpay_created_on}</td>
                    </tr>";
                $slno++;
            }
        } else {
            echo "<tr><td colspan='9' class='text-center'>No transaction details found.</td></tr>";
        }
        ?>
    </tbody>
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
            <th>UTR Number</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $manualpay_id = $_GET['manualpay_id'];
        $resqry = "SELECT * from  fin_manual_payment_approval where manualpay_id='$manualpay_id' order by id DESC";
        $resultapp = mysqli_query($con, $resqry);
        if (mysqli_num_rows($resultapp) == 0) {
            echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
        } else {
            $i = 1;
            while ($ftchappv = mysqli_fetch_object($resultapp)) {
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td class="text-warning2 fw-bolder">
                <?php echo $ftchappv->stage_remark; ?>
                </td>
                <td>
                <?php
                $action_by = !empty($ftchappv->act_prsn)? getAllemployeedetails($con, $ftchappv->act_prsn): "Not Available";
                echo $action_by;
                ?>
                </td>
                <td><?php echo (!empty($ftchappv->act_time) && $ftchappv->act_time != '0000-00-00') ? date('d-m-Y', strtotime($ftchappv->act_time)): 'NA'; ?></td>
                <td><?php echo $ftchappv->msg; ?></td>
                <td><?php echo $ftchappv->ip_add; ?></td>
                <td><?php echo $ftchappv->nw_utr; ?></td>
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