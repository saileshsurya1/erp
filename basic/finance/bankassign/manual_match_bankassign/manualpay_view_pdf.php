<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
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
/**************  MPDF SETUP **************/
$mpdf = new mPDF(
    'c',       
    'A4-L',    
    10,        
    'Arial',   
    8,         
    8,         
    12,        
    12,        
    3,         
    3,         
    'L'
);

// HEADER
$mpdf->SetHTMLHeader('
    <h2 align="center" style="color:green; font-family:Arial;">Manual Match Payment Assign Statement Upload Details</h2>
');

// // FOOTER
// $mpdf->setFooter('{PAGENO}');

// // WATERMARK
// $mpdf->SetWatermarkImage("../123.jpg");
// $mpdf->showWatermarkImage = true;
// $mpdf->watermarkImageAlpha = 0.1;
// $mpdf->watermarkImgBehind = true;
// $mpdf->watermarkImageSize = 28;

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
        <td class="info-label">Unique Id :</td><td><?php echo $paymanual_unique_id; ?></td>
        <td class="info-label">Id</td><td><?php echo $fbi_id; ?></td>
    </tr>
    <tr>
        <td class="info-label">Matched Id</td> <td><?php echo $details_id; ?></td>
        <td class="info-label">PR Number</td> <td><?php echo $pr_num; ?></td>       
    </tr>
    <tr>
        <td class="info-label">Payment Mode</td> <td><?php echo $payment_mode; ?></td>
        <td class="info-label">Organization</td> <td><?php echo $organisation; ?></td>    
    </tr>
    <tr>
        <td class="info-label">Bank Account Name</td> <td><?php echo $accnm; ?></td>
        <td class="info-label">Created On</td><td><?php echo $created_on; ?></td>     
    </tr>
    <tr>      
        <td class="info-label">Created By</td><td><?php echo $createdby; ?></td>
    </tr>
</table>

<!-- Statement Details Section -->
<div class="category-header">Statement Details</div>
<table class="data-table">
    <thead>
        <tr>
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
            $sql_details = "SELECT * FROM fin_banking_imports WHERE id = '$fbi_id'";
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

                    echo "<tr class='data-row'>
                            <td class='text-center'>{$slno}</td>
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
                echo "<tr><td colspan='8' class='text-center'>No transaction details found.</td></tr>";
            }
        ?>
    </tbody>
</table>

<!-- Modification History Section -->
<div class="category-header">Modification History</div>
<table class="data-table">
    <thead>
        <tr>
            <th>Sl. No</th>                        
            <th>New UTR</th>
            <th>Old UTR</th>
            <th>Modified By</th>
            <th>Modified On</th>  
        </tr>
    </thead>
    <tbody>
        <?php                   
        $sql_details = "SELECT * FROM fin_manual_payment fmp WHERE fmp.id = '$manualpay_id'";                  
        $result_details = mysqli_query($con, $sql_details);

        if (mysqli_num_rows($result_details) > 0) {
            $slno = 1;
            while ($row = mysqli_fetch_object($result_details)) {
                $manualpay_created_on = (!empty($row->manualpay_created_on) && $row->manualpay_created_on !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->manualpay_created_on)) : 'NA';
                $manualpay_create_by = !empty($row->manualpay_create_by)? getAllemployeedetails($con, $row->manualpay_create_by): "Not Available";
                $old_utr           = !empty($row->old_utr) ? $row->old_utr : 'NA';
                $new_utr           = !empty($row->new_utr) ? $row->new_utr : 'NA';

                echo "<tr class='data-row'>
                        <td class='text-center'>{$slno}</td>
                        <td>{$new_utr}</td>
                        <td>{$old_utr}</td>
                        <td>{$manualpay_create_by}</td>
                        <td>{$manualpay_created_on}</td>
                    </tr>";
                $slno++;
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>No modification history found.</td></tr>";
        }
        ?>
    </tbody>
</table>

<!-- Action Message Section -->
<div class="category-header">Action Message</div>
<table class="data-table">
    <thead>
        <tr>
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
        $resqry = "SELECT * FROM fin_manual_payment_approval WHERE manualpay_id='$manualpay_id' ORDER BY id DESC";
        $resultapp = mysqli_query($con, $resqry);
        if (mysqli_num_rows($resultapp) == 0) {
            echo '<tr><td colspan="6" class="text-center">No record found</td></tr>';
        } else {
            $i = 1;
            while ($ftchappv = mysqli_fetch_object($resultapp)) {
                
                $action_by = !empty($ftchappv->act_prsn)? getAllemployeedetails($con, $ftchappv->act_prsn): "Not Available";
                $act_time  = (!empty($ftchappv->act_time) && $ftchappv->act_time != '0000-00-00') ? date('d-m-Y', strtotime($ftchappv->act_time)) : 'NA';
                
                echo "<tr class='data-row'>
                    <td class='text-center'>{$i}</td>
                    <td>{$ftchappv->stage_remark}</td>
                    <td>{$action_by}</td>
                    <td>{$act_time}</td>
                    <td>{$ftchappv->msg}</td>
                    <td>{$ftchappv->ip_add}</td>
                    <td>{$ftchappv->nw_utr}</td>
                </tr>";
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
$mpdf->Output('ManualMatch_paymentAssign_pdf.pdf', 'D'); 

exit;
?>