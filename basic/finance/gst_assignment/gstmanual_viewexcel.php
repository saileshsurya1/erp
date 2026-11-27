<?php
ob_start(); // 
session_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');


$gst_manual_id = $_GET['id'];
$eid = $_GET['eid'];
$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 

$result = mysqli_query($con, "SELECT m.*,b.*
        FROM fin_gst_inout_bulkupl b
        LEFT JOIN fin_manual_erpgst m ON m.bulk_excel_gstid = b.id
        WHERE b.id = '$eid' AND m.id = '$gst_manual_id'");


  $fetch = mysqli_fetch_object($result);

  $organisation   = $fetch->organisation ? $fetch->organisation : 'NA';
  $sname          = !empty($fetch->sname) ? $fetch->sname : 'NA';
  $created_on     = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
  $created_by     = !empty($fetch->created_by) ? $fetch->created_by : 'Na';
  $createdby      = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
  $req_no         =  $fetch->req_no  ?: 'na';
  $gst_no         =  $fetch->gst_no  ?:'na';
  $pr_num         =  $fetch->pr_num  ?: 'na';
  $msg            =  $fetch->msg  ?: 'na';


// Excel Header
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Gst_Input_Output_Upload_Report.xls");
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
  <tr><td class="main-title" colspan="7">Gst Input & Output Upload Deatils</td></tr>
</table>

<!-- ================= GST UPLOAD DATA ================= -->
<table>
  <tr>
    <td colspan="7" class="section-header">GST Upload Data</td>
  </tr>

  <tr class="table-header">
    <th rowspan="2">GSTIN of Supplier</th>
    <th rowspan="2">Trade/Legal Name</th>
    <th colspan="4">Invoice Details</th>
    <th rowspan="2">Place of Supply</th>
  </tr>
  <tr class="table-header">
    <th>Invoice Number</th>
    <th>Invoice Type</th>
    <th>Invoice Date</th>
    <th>Invoice Value (₹)</th>
  </tr>

  <tr>
    <td><?= $fetch->gstin_of_supplier ?></td>
    <td><?= $fetch->trade_legal_name  ?></td>
    <td><?= $fetch->invoice_number  ?></td>
    <td><?= $fetch->invoice_type  ?></td>
    <td><?= $fetch->invoice_date  ?></td>
    <td><?= $fetch->invoice_value ?></td>
    <td><?= $fetch->place_of_supply ?></td>
  </tr>

  <!-- TAX SECTION -->
  <tr class="table-header">
    <th rowspan="2">Reverse Charge</th>
    <th rowspan="2">Taxable Value (₹)</th>
    <th colspan="4">Tax Amount</th>
    <th rowspan="2">Return Period</th>
  </tr>

  <tr class="table-header">
    <th>IGST</th>
    <th>CGST</th>
    <th>SGST</th>
    <th>Cess</th>
  </tr>

  <tr>
    <td><?= $fetch->reverse_charge  ?></td>
    <td><?= $fetch->taxable_value  ?></td>
    <td><?= $fetch->igst  ?></td>
    <td><?= $fetch->cgst  ?></td>
    <td><?= $fetch->sgst  ?></td>
    <td><?= $fetch->cess  ?></td>
    <td><?= $fetch->return_period  ?></td>
  </tr>
</table>

<!-- ================= ERP DATA ================= -->
<table>
  <tr>
    <td colspan="7" class="section-header">ERP Data</td>
  </tr>

  <tr class="table-header">
    <th rowspan="2">GST Number</th>
    <th rowspan="2">Bill Type</th>
    <th colspan="4">Invoice Details</th>
    <th rowspan="2">Place of Supply</th>
  </tr>

  <tr class="table-header">
    <th>Party Name</th>
    <th>Invoice Number</th>
    <th>Invoice Date</th>
    <th>Invoice Value (₹)</th>
  </tr>

  <tr>
    <td><?= $fetch->erp_gst_num  ?></td>
    <td>
      <?php
        $bill_type_arr = [
          1 => 'Supplier',
          2 => 'Vendor',
          3 => 'Transporter'
        ];
        echo isset($bill_type_arr[$fetch->bill_type]) ? $bill_type_arr[$fetch->bill_type] : 'NA';
      ?>
    </td>
    <td><?= $fetch->party_name  ?></td>
    <td><?= $fetch->erp_invoice_number  ?></td>
    <td><?= $fetch->erp_invoice_date  ?></td>
    <td><?= $fetch->erp_invoice_value  ?></td>
    <td><?= $fetch->erp_pos ?></td>
  </tr>

  <!-- TAX SECTION -->
  <tr class="table-header">
    <th rowspan="2">Taxable Value (₹)</th>
    <th colspan="4">Tax Amount</th>
    <th colspan="2" rowspan="2">Remark</th>
  </tr>

  <tr class="table-header">
    <th>IGST</th>
    <th>CGST</th>
    <th>SGST</th>
    <th>Cess</th>
  </tr>

  <tr>
    <td><?= $fetch->erp_taxable_value ?></td>
    <td><?= $fetch->erp_igst ?></td>
    <td><?= $fetch->erp_cgst ?></td>
    <td><?= $fetch->erp_sgst ?></td>
    <td><?= $fetch->erp_cess  ?></td>
    <td colspan="2"><?= $fetch->remark ?></td>
  </tr>
</table>

<table>
  <tr>
    <td colspan="6" class="section-header">Action Trail</td>
  </tr>
  <tr class="table-header">
    <th>Sl. No</th>
    <th>Status</th>
    <th>Action By</th>
    <th>Date</th>
    <th>Message</th>
    <th>IP Address</th>
  </tr>
  <tbody>
        <?php
        $gst_manual_id = $_GET['id'];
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
exit; // <-- ADD EXIT
?>