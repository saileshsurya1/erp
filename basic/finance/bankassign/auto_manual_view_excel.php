<?php
ob_start(); // 
session_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');



$id = $_GET['id'];
$result = mysqli_query($con, "SELECT fbi.*,fbi.id AS fbi_id,fpe.payment_mode,de.auto_manual_type,de.id AS detail_id,fsp.*,y.organisation,z.accnm
                                            FROM fin_banking_imports fbi
                                            LEFT JOIN fin_statement_preview fsp 
                                                ON fsp.id = fbi.preview_id
                                            LEFT JOIN single_statement_details de 
                                                ON DATE(de.transaction_date) = DATE(fbi.transac_dt)
                                                AND de.utr_number = fbi.reference
                                                AND de.account_number = fbi.account_num
                                                AND de.amount_type = fbi.transac_type
                                                AND de.amount = fbi.transac_amt
                                            LEFT JOIN fin_payment_entry fpe 
                                                ON fpe.bnkimprt_id = fbi.id
                                            LEFT JOIN prj_organisation y 
                                                ON y.id = fsp.orgnstn_id
                                            LEFT JOIN fin_bankaccount z 
                                                ON fsp.bnkacc_id = z.id
                                            WHERE fbi.id = '$id'");
  


  $fetch = mysqli_fetch_object($result);

  $organisation     = $fetch->organisation ? $fetch->organisation : 'NA';
  $accnm            = !empty($fetch->accnm) ? $fetch->accnm : 'NA';
  $upload_file      = !empty($fetch->upload_file) ? $fetch->upload_file : 'NA';
  $created_on       = (!empty($fetch->upload_dt) && $fetch->upload_dt != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->upload_dt)) : '0000-00-00';
  $created_by       = !empty($fetch->upload_by) ? $fetch->upload_by : 'Na';
  $createdby        = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
  $fbi_id           =  $fetch->fbi_id  ?: 'na';
  $detail_id        =  $fetch->detail_id  ?:'na';
  $pr_num           =  $fetch->pr_num  ?: 'na';
  $payment_mode         =  $fetch->payment_mode  ?: 'na'; 
  $type                 = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';
  $main_table_id        = $fetch->fbi_id;
  $url                  = 'finance/bankassign/mngbankacc.php';
  $menuid               = getMenuById($con, $url);
  $total_aprv_stage     = getTotalapprovalstage($con, $menuid);
  $parallel_stage       =  $fetch->parallel_stage;
  $parallel_approver_id =  $fetch->parallel_approver_id;
  $stage                = $fetch->current_aprvl_stage;
  $status_ap            = $fetch->is_approved;
  $request_amount       = '';
  $gettable             = 'bnkimp_req_aprvl_msg';
  $colfield1            = 'request_id';
  $colfield2            = 'stat_msg_by';
  $colfield3            = 'req_status';
  $project_id           = '';
  $subproj_id           = '';
  $stageColumnHistory   = "reqaprvstg";
  $created_by           = $fetch->upload_by;
  $dept_id              = getdeptid($con, $created_by);
  $refdata1             = $fetch->id;
  $approver_query       = mysqli_query($con, "SELECT `stat_msg_by` FROM bnkimp_req_aprvl_msg WHERE  request_id = '$main_table_id' AND req_status = '4' ORDER BY `created_on` DESC LIMIT 1");
  $approver             = mysqli_fetch_object($approver_query);
  $hold_byid            = $approver->stat_msg_by;
  $orgn_id              = $fetch->orgnstn_id;
  $action_button_show   = checkbutton($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory,$orgn_id);
  $empdtls              = explode(',', $action_button_show);

  $tblid = "id"; // primary key of main table
  $refid = $fetch->id;
  if ($status_ap == 0 || $status_ap == 2) {
      $data =  payliststatuswith($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $created_by, $gettable, $colfield1, $colfield2, $colfield3, $tblid, $refid, $stageColumnHistory,$orgn_id);
  } else {
      $data = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $status_ap, 'stat_msg_by');
  }
  if ($status_ap == '0') {
      $status = 'Request Raised';
      $color = 'color: Orange';
  } elseif ($status_ap != '1') {
      $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
      $color = 'color: Red';
      $status = $status;
  } elseif ($status_ap == '1') {
      $status = 'Approved';
      $color = 'color: green';
  }


// Excel Header
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Payment_Assign_Statement_Report.xls");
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

  .main-title {
      background-color: #E0F7E3;
      color: black;
      font-size: 16px;
      font-weight: bold;
      text-align: center;
      padding: 10px;
      border: 2px solid #176322;
      margin-bottom: 10px;
  }

  .section-header {
      background-color: #E0F7E3;
      color: #14532d;
      font-weight: bold;
      font-size: 14px;
      text-align: center;
      padding: 8px;
      border: 1px solid #176322;
  }

  .info-label {
      font-weight: bold;
      background-color: #f5f5f5;
      width: 180px;
  }

  .table-header th {
      background-color: #e8e8e8;
      font-weight: bold;
      text-align: center;
  }

  .text-center {
      text-align: center;
  }
</style>
</head>
<body>

<table width="100%" border="1">
    <tr><td class="main-title" colspan="9">Payment Assign Statement Details</td></tr>
</table>
<table>
  <tr><td colspan="4" class="section-header">Basic Details</td></tr>
  <tr>
    <td><span class="label">Id:</span><?php echo $fbi_id; ?></td>
    <td><span class="label">Matched Id:</span> <?php echo $details_id ?></td>   
    <td><span class="label">Payment Mode: </span><?php echo $payment_mode ?></td>
    <td><span class="label">Organization:</span><?php echo $organisation; ?></td>
  </tr>
  <tr>
    <td><span class="label">Type:</span><?php echo $type; ?></td>
    <td><span class="label">Bank Account Name: </span><?php echo $accnm ?></td>
    <td><span class="label">Created On: </span><?php echo $created_on ?></td>
    <td><span class="label">Created By:</span> <?php echo $createdby ?></td>
  </tr>
  <tr>
    <td><span class="label">Approval Status: </span><?php echo $status ?></td>
    <td><span class="label">Approval Status details: </span><?php echo $data ?></td>
  </tr>
</table>

<table border="1" class="action-table" style="border-collapse: collapse; font-family: Arial;" width="100%">
    <tr>
      <td colspan="9" class="section-header">Statement Details</td>
    </tr>
    <thead>
        <tr class="greenc">
            <th>Sl. No</th>
            <th>Transaction Date</th>
            <th>Payment Request No</th>
            <th>UTR/Reference Number</th>
            <th>Account Number</th>
            <th>Transaction Type</th>
            <th>Amount</th>
            <th>Description / Remark</th>
        </tr>
    </thead>
    <tbody>
        <?php          
            $sql_details = "SELECT fbi.* FROM fin_banking_imports fbi WHERE id = '$id'  ORDER BY fbi.id ASC";
            $result_details = mysqli_query($con, $sql_details);

             if (mysqli_num_rows($result_details) > 0) {
                $slno = 1;
                while ($row = mysqli_fetch_object($result_details)) {
                    $transac_dt    = (!empty($row->transac_dt) && $row->transac_dt != '0000-00-00' && $row->transaction_date != '0000-00-00') ? date('d-m-Y', strtotime($row->transac_dt)) : 'NA';
                    $account_num   = !empty($row->account_num) ? $row->account_num : 'NA';
                    $reference     = !empty($row->reference) ? $row->reference : 'NA';
                    $transac_type  = !empty($row->transac_type) ? $row->transac_type : 'NA';
                    $transac_amt   = !empty($row->transac_amt) ? $row->transac_amt : 'NA';
                    $dscrptn       = !empty($row->dscrptn) ? $row->dscrptn : 'NA';
                    $pr_num        = !empty($row->pr_num) ? $row->pr_num : 'NA';


                    echo "<tr>
                            <td>{$slno}</td>
                            <td>{$transac_dt}</td>
                            <td>{$pr_num}</td>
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
    <tr><td colspan="6" class="section-header">Action Message</td></tr>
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
        $id = $_GET['id'];
        $resqry = "SELECT * from  bnkimp_req_aprvl_msg where request_id='$id' order by id DESC";
        $resultapp = mysqli_query($con, $resqry);

        if (mysqli_num_rows($resultapp) == 0) {
          echo '<tr><td colspan="6" class="text-center">No record found</td></tr>';
        } else {
          $i = 1;
          while ($ftchappv = mysqli_fetch_object($resultapp)) {
            // Fetch employee name
            $splyqr = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$ftchappv->stat_msg_by' AND status = '1'");
            $fthst = mysqli_fetch_object($splyqr);
            $emp_name = isset($fthst->fullname) ? $fthst->fullname : 'NA';
      ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td class="text-warning2 fw-bolder"><?php echo $ftchappv->stage_remark; ?></td>
          <td><?php echo $emp_name; ?></td>
          <td><?php echo date('d-m-Y H:i:s', strtotime($ftchappv->created_on)); ?></td>
          <td><?php echo $ftchappv->reqaprvlmsg; ?></td>
          <td><?php echo $ftchappv->ipaddress; ?></td>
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