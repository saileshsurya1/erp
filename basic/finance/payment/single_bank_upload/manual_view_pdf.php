<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
//include_once("../../../mpdf/mpdf/vendor/autoload.php");



$id = $_GET['id'];
$manual_id = isset($_GET['manual_id']) ? $_GET['manual_id'] : 0; 
$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 

$result = mysqli_query($con, "SELECT 
            x.*, de.*,ms.*, de.id as details_id, fbi.id AS fbi_id, fbi.pr_num, fpe.payment_mode,
            o.organisation, pr.pname, sp.spname
        FROM single_statement_main_details x
        LEFT JOIN single_statement_details de ON x.id = de.parent_id
        LEFT JOIN single_manual_statement ms ON ms.single_deatils_id = de.id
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

$fetch             = mysqli_fetch_object($result);
$organisation      = $fetch->organisation ? $fetch->organisation : 'NA';
$pname             = $fetch->pname ? $fetch->pname : 'NA';
$spname            = !empty($fetch->spname) ? $fetch->spname : 'NA';
$bank_account_name = !empty($fetch->bank_account_name) ? $fetch->bank_account_name : 'NA';
$upload_file       = !empty($fetch->upload_file) ? $fetch->upload_file : 'NA';
$fbi_id            =  $fetch->fbi_id  ?: 'na';
$details_id        =  $fetch->details_id  ?:'na';
$pr_num            =  $fetch->pr_num  ?: 'na';
$payment_mode      =  $fetch->payment_mode  ?: 'na'; 
$manual_unique_id  =  $fetch->manual_unique_id  ?: 'na'; 
$created_on        = (!empty($fetch->manual_created_on) && $fetch->manual_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
$created_by        = !empty($fetch->manual_created_by) ? $fetch->manual_created_by : 'Na';
$createdby         = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
$bulk_import       = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');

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

/* $mpdf = new \Mpdf\Mpdf([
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
]);*/
// ************* HEADER ***************
$mpdf->SetHTMLHeader('
    <h2 align="center" style="color:#800000; font-family:Arial;">Manual Match Bank Validation Statement Upload Details</h2>
');

// ************* FOOTER ***************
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

/* Basic details table */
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

/* Section heading */
.category-header {
    background-color: #E0F7E3;
    color: green;
    padding: 7px 20px;
    font-size: 15px;
    font-weight: bold;
    margin-top: 8px;
    margin-bottom: 5px;
    border-left: 3px solid #176322;
    border-right: 3px solid #176322;
}

/* Data tables */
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
        <td class="info-label">Unique Id:</td><td><?php echo $manual_unique_id; ?></td>  
        <td class="info-label">Id :</td><td><?php echo $details_id; ?></td>       
    </tr>
    <tr>
        <td class="info-label">Matched Id :</td><td><?php echo $fbi_id; ?></td>
        <td class="info-label">PR Number :</td><td><?php echo $pr_num; ?></td>       
    </tr>
    <tr>
        <td class="info-label">Payment Mode :</td><td><?php echo $payment_mode; ?></td>
        <td class="info-label">Organization :</td><td><?php echo $organisation; ?></td>       
    </tr>
    <tr>
        <td class="info-label">Project :</td><td><?php echo $pname; ?></td>
        <td class="info-label">Sub Project:</td><td><?php echo $spname; ?></td>
    </tr>
    <tr>
        <td class="info-label">Bank Account Name :</td><td><?php echo $bank_account_name; ?></td>
        <td class="info-label">Import Status: :</td><td><?php echo $bulk_import; ?></td>      
    </tr>
    <tr>
        <td class="info-label">Created On :</td><td><?php echo $created_on; ?></td>
        <td class="info-label">Created By: :</td><td><?php echo $createdby; ?></td>
    </tr>
</table>

<div class="category-header">Statement Details</div> 
<table class="data-table">
    <thead>
        <tr class="greenc">
            <th>Sl. No</th>
            <th>Transaction Date</th>
            <th>Reference Number</th>
            <th>From Account Number</th>
            <th>To Account Number</th>
            <th>Amount Type</th>
            <th>Amount</th>     
            <th>Payee Name</th>    
            <th>Description / Remark</th>
        </tr>
    </thead>
    <tbody>
        <?php          
            if (in_array($pg_type, ['pending', 'recheck', 'hold'])) {
                $sql_details = "SELECT de.* FROM single_statement_details de WHERE de.parent_id = '$id' ORDER BY de.id ASC";
            } else {
                $sql_details = "SELECT de.* FROM single_statement_details de WHERE de.id = '$details_id'";
            }

            $result_details = mysqli_query($con, $sql_details);
            if (mysqli_num_rows($result_details) > 0) {
                $slno = 1;
                while ($row = mysqli_fetch_object($result_details)) {
                    $transaction_date  = (!empty($row->transaction_date) && $row->transaction_date != '0000-00-00' && $row->transaction_date != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->transaction_date)) : 'NA';
                    $account_number    = !empty($row->account_number) ? $row->account_number : 'NA';
                    $to_account_number = !empty($row->to_account_number) ? $row->to_account_number : 'NA';
                    $amount_type       = !empty($row->amount_type) ? $row->amount_type : 'NA';
                    $amount            = !empty($row->amount) ? $row->amount : 'NA';
                    $description       = !empty($row->description) ? $row->description : 'NA';
                    $utr_number        = !empty($row->utr_number) ? $row->utr_number : 'NA';
                    $payee_name        = !empty($row->payee_name) ? $row->payee_name : 'NA';
                    echo "<tr>
                            <td>{$slno}</td>
                            <td>{$transaction_date}</td>
                            <td>{$utr_number}</td>
                            <td>{$account_number}</td>
                            <td>{$to_account_number}</td>
                            <td>{$amount_type}</td>
                            <td>{$amount}</td>     
                            <td>{$payee_name}</td>                      
                            <td>{$description}</td>
                        </tr>";
                    $slno++;
                }
            } else {
                echo "<tr><td colspan='9' class='text-center'>No transaction details found.</td></tr>";
            }
        ?>
    </tbody>
</table>

<div class="category-header">Modification History</div> 
<table class="data-table">
    <thead>
        <tr class="greenc">
            <th>Sl. No</th>                        
            <th>New Reference</th>
            <th>Old Reference</th>
            <th>Modified By</th>
            <th>Modified On</th>  
        </tr>
    </thead>
    <tbody>
        <?php                   
        $sql_details = "SELECT ms.* FROM single_manual_statement ms  WHERE ms.id = '$manual_id'";                  
        $result_details = mysqli_query($con, $sql_details);

        if (mysqli_num_rows($result_details) > 0) {
            $slno = 1;
            while ($row = mysqli_fetch_object($result_details)) {
                $manual_created_on = (!empty($row->manual_created_on) && $row->manual_created_on !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->manual_created_on)) : 'NA';
                $manual_created_by = !empty($row->manual_created_by)? getAllemployeedetails($con, $row->manual_created_by): "Not Available";
                $old_utr           = !empty($row->old_utr) ? $row->old_utr : 'NA';
                $new_utr           = !empty($row->new_utr) ? $row->new_utr : 'NA';
                

                echo "<tr>
                        <td>{$slno}</td>
                        <td>{$new_utr}</td>
                        <td>{$old_utr}</td>
                        <td>{$manual_created_by}</td>
                        <td>{$manual_created_on}</td>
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
            <th>Reference Number</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $manual_id = $_GET['manual_id'];
        $resqry = "SELECT * from  single_manual_statement_history where manual_id='$manual_id' order by id DESC";
        $resultapp = mysqli_query($con, $resqry);
        if (mysqli_num_rows($resultapp) == 0) {
            echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
        } else {
            $i = 1;
            while ($ftchappv = mysqli_fetch_object($resultapp)) {
                $action_by = !empty($ftchappv->act_prsn)? getAllemployeedetails($con, $ftchappv->act_prsn): "Not Available";

            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td class="text-warning2 fw-bolder">
                <?php echo $ftchappv->stage_remark; ?>
                </td>
                <td><?php echo $action_by; ?></td>
                <td>
                <?php echo (!empty($ftchappv->act_time) && $ftchappv->act_time != '0000-00-00 00:00:00')
                    ? date('d-m-Y H:i:s', strtotime($ftchappv->act_time))
                    : 'NA'; ?>
                </td>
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
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Manual_matchBank_upload_pdf.pdf', 'D'); 

exit;
?>
