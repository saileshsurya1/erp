<?php
ob_start();
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

$id = $_GET['id'];

$result = mysqli_query($con, "SELECT fbi.*,fbi.id AS fbi_id,fpe.payment_mode,de.auto_manual_type, de.id AS detail_id,fsp.*,y.organisation,z.accnm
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

  $organisation      = $fetch->organisation ? $fetch->organisation : 'NA';
  $accnm             = !empty($fetch->accnm) ? $fetch->accnm : 'NA';
  $upload_file       = !empty($fetch->upload_file) ? $fetch->upload_file : 'NA';
  $created_on         = (!empty($fetch->upload_dt) && $fetch->upload_dt != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->upload_dt)) : '0000-00-00';
  $created_by         = !empty($fetch->upload_by) ? $fetch->upload_by : 'Na';
  $createdby          = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
  $fbi_id             =  $fetch->fbi_id  ?: 'na';
  $detail_id          =  $fetch->detail_id  ?:'na';
  $pr_num             =  $fetch->pr_num  ?: 'na';
  $payment_mode       =  $fetch->payment_mode  ?: 'na'; 
  $type               = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';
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

/* all your existing PHP variables remain same */

/**************  UPDATED MPDF DESIGN **************/

$mpdf = new mPDF(
    'c',       // mode
    'A4-L',    // landscape format
    11,        // font size
    'Arial',   // font family (same as sample)
    8,         // margin left
    8,         // margin right
    12,        // margin top
    12,        // margin bottom
    3,         // margin header
    3,         // margin footer
    'L'
);

// ************* HEADER ***************
$mpdf->SetHTMLHeader('
    <h2 align="center" style="color:#800000; font-family:Arial;">Payment Assign Statement Details</h2>
');

// ************* FOOTER ***************
// $mpdf->setFooter('{PAGENO}');

// // ************* WATERMARK ***************
// $mpdf->SetWatermarkImage("123.jpg");
// $mpdf->showWatermarkImage = true;
// $mpdf->watermarkImageAlpha = 0.1;
// $mpdf->watermarkImgBehind = true;
// $mpdf->watermarkImageSize = 28;

/*************************************************/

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
        <td class="info-label">Id :</td> <td><?php echo $fbi_id; ?></td>
        <td class="info-label">Matched Id :</td><td><?php echo $detail_id; ?></td>
    </tr>
    <tr>
        <td class="info-label">Payment Mode :</td><td><?php echo $payment_mode; ?></td>
        <td class="info-label">Type :</td><td><?php echo $type; ?></td>
    
    </tr>
    <tr>
        <td class="info-label">Organization :</td><td><?php echo $organisation; ?></td>
        <td class="info-label">Bank Account Name :</td><td><?php echo $accnm; ?></td>
        
    </tr>
    <tr>
        <td class="info-label">Created On :</td><td><?php echo $created_on; ?></td>
        <td class="info-label">Created By :</td><td><?php echo $createdby; ?></td>
        
    </tr>
    <tr>
        <td class="info-label">Approval Status :</td><td><?php echo $status; ?></td>
        <td class="info-label">Approval Status Details :</td><td><?php echo $data; ?></td>
    </tr>
</table>

<div class="category-header">Statement Details</div>
<table class="data-table">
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
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Payment_Assign_upload_pdf.pdf', 'D');

exit;
?>
