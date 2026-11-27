<?php
ob_start();
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');


$gst_manual_id = $_GET['id'];
$eid = $_GET['eid'];
$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 


$result = mysqli_query($con, "SELECT m.*,b.*
        FROM fin_gst_inout_bulkupl b
        LEFT JOIN fin_manual_erpgst m ON m.bulk_excel_gstid = b.id
        WHERE b.id = '$eid' AND m.id = '$gst_manual_id'");


  $fetch = mysqli_fetch_object($result);

  $gstin_of_supplier = $fetch->gstin_of_supplier ? $fetch->gstin_of_supplier : 'NA';
  $trade_legal_name  = !empty($fetch->trade_legal_name) ? $fetch->trade_legal_name : 'NA';
  $created_on        = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
  $created_by        = !empty($fetch->created_by) ? $fetch->created_by : 'Na';
  $createdby         = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
  $req_no            =  $fetch->req_no  ?: 'na';
  $invoice_number    =  $fetch->invoice_number  ?:'na';
  $invoice_type      =  $fetch->invoice_type  ?: 'na';
  $invoice_date      =  $fetch->invoice_date  ?: 'na';
  $invoice_value     =  $fetch->invoice_value  ?: 'na';
  $place_of_supply   =  $fetch->place_of_supply  ?:'na';
  $reverse_charge    =  $fetch->reverse_charge  ?:'na';
  $taxable_value     =  $fetch->taxable_value  ?:'na';
  $return_period     =  $fetch->return_period  ?:'na';
  $igst              =  $fetch->igst  ?: 'na';
  $cgst              =  $fetch->cgst  ?: 'na';
  $sgst              =  $fetch->sgst  ?: 'na';
  $cess              =  $fetch->cess  ?: 'na';


  $erp_gst_num        =  $fetch->erp_gst_num  ?:'na';
  $bill_type          =  $fetch->bill_type  ?:'na';
  $party_name         =  $fetch->party_name  ?:'na';
  $erp_invoice_number =  $fetch->erp_invoice_number  ?:'na';
  $erp_invoice_date   =  $fetch->erp_invoice_date  ?:'na';
  $erp_invoice_value  =  $fetch->erp_invoice_value  ?: 'na';
  $erp_pos            =  $fetch->erp_pos  ?: 'na';
  $erp_taxable_value  =  $fetch->erp_taxable_value  ?: 'na';
  $erp_igst           =  $fetch->erp_igst  ?: 'na';
  $erp_cgst           =  $fetch->erp_cgst  ?: 'na';
  $erp_sgst           =  $fetch->erp_sgst  ?: 'na';
  $erp_cess           =  $fetch->erp_cess  ?: 'na';
  $remark           =  $fetch->remark  ?: 'na';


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
    <h2 align="center" style="color:#800000; font-family:Arial;">Gst Input & Output Upload Deatils</h2>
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
<!-- ================= GST UPLOAD DATA ================= -->
<div class="category-header">GST Upload Data</div>
<table class="data-table">
    <tr>
        <th rowspan="2">GSTIN of Supplier</th>
        <th rowspan="2">Trade/Legal Name</th>
        <th colspan="4" class="text-center">Invoice Details</th>
        <th rowspan="2">Place of Supply</th>
    </tr>
    <tr>
        <th>Invoice Number</th>
        <th>Invoice Type</th>
        <th>Invoice Date</th>
        <th>Invoice Value (₹)</th>
    </tr>
    <tr>
        <td><?= $gstin_of_supplier ?></td>
        <td><?= $trade_legal_name ?></td>
        <td><?= $invoice_number ?></td>
        <td><?= $invoice_type ?></td>
        <td><?= $invoice_date ?></td>
        <td><?= $invoice_value ?></td>
        <td><?= $place_of_supply ?></td>
    </tr>

    <!-- SECOND SECTION -->
    <tr>
        <th rowspan="2">Reverse Charge</th>
        <th rowspan="2">Taxable Value (₹)</th>
        <th colspan="4" class="text-center">Tax Amount</th>
        <th rowspan="2">Return Period</th>
    </tr>
    <tr>
        <th>IGST</th>
        <th>CGST</th>
        <th>SGST</th>
        <th>Cess</th>
    </tr>
    <tr>
        <td><?= $reverse_charge ?></td>
        <td><?= $taxable_value ?></td>
        <td><?= $igst ?></td>
        <td><?= $cgst ?></td>
        <td><?= $sgst ?></td>
        <td><?= $cess ?></td>
        <td><?= $return_period ?></td>
    </tr>
</table>

<!-- ================= ERP DATA ================= -->
<div class="category-header">ERP Data</div>
<table class="data-table">
    <tr>
        <th rowspan="2">GST Number</th>
        <th rowspan="2">Bill Type</th>
        <th colspan="4" class="text-center">Invoice Details</th>
        <th rowspan="2">Place of Supply</th>
    </tr>

    <tr>
        <th>Party Name</th>
        <th>Invoice Number</th>
        <th>Invoice Date</th>
        <th>Invoice Value (₹)</th>
    </tr>

    <tr>
        <td><?= $erp_gst_num ?></td>
        <td>
            <?php
                $bill_type_arr = [
                    1 => 'Supplier',
                    2 => 'Vendor',
                    3 => 'Transporter'
                ];
                echo isset($bill_type_arr[$bill_type]) ? $bill_type_arr[$bill_type] : 'NA';
            ?>
        </td>
        <td><?= $party_name ?></td>
        <td><?= $erp_invoice_number ?></td>
        <td><?= $erp_invoice_date ?></td>
        <td><?= $erp_invoice_value ?></td>
        <td><?= $erp_pos ?></td>
    </tr>

    <!-- TAX SECTION -->
    <tr>
        <th rowspan="2">Taxable Value (₹)</th>
        <th colspan="4" class="text-center">Tax Amount</th>
        <th colspan="2" rowspan="2">Remark</th>
    </tr>
    <tr>
        <th>IGST</th>
        <th>CGST</th>
        <th>SGST</th>
        <th>Cess</th>
    </tr>

    <tr>
        <td><?= $erp_taxable_value ?></td>
        <td><?= $erp_igst ?></td>
        <td><?= $erp_cgst ?></td>
        <td><?= $erp_sgst ?></td>
        <td><?= $erp_cess ?></td>
        <td colspan="2"><?= $remark ?></td>
    </tr>
</table>

<div class="category-header">Action Trail</div> 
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
        $resqry = "SELECT * from  fin_manual_erpgst_histry where gst_manual_id ='$gst_manual_id' order by id DESC";
        $resultapp = mysqli_query($con, $resqry);
        if (mysqli_num_rows($resultapp) == 0) {
            echo '<tr><td colspan="6" class="text-center">No record found</td></tr>';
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
$mpdf->Output('Gst_Input_Output_Upload_pdf.pdf', 'D'); 

exit;
?>
