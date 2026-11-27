<?php
ob_start(); // 
session_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');



$id = $_GET['gst_inout_id'];
$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 

$result = mysqli_query($con, "SELECT 
            x.*, x.id AS gst_inout_id, o.organisation, sname 
        FROM fin_gst_inout x
        LEFT JOIN prj_state prs ON x.state_id = prs.id
        LEFT JOIN prj_organisation o ON x.org_id = o.id
        WHERE x.id = '$id'");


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
header("Content-Disposition: attachment; filename=Gst_Input_Upload_Report.xls");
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
  .wrap-text {
    white-space: normal !important;
    word-wrap: break-word !important;
    overflow-wrap: break-word !important;
    max-width: 150px;
}

</style>
</head>
<body>

<table width="100%" border="1">
  <tr><td class="main-title" colspan="10">Gst Input Upload Deatils</td></tr>
</table>

<table>
  <tr>
    <td colspan="4" class="section-header">Basic Details</td>
  </tr>
  <tr>
    <td><span class="label">Request No:</span><?php echo $req_no; ?></td>
    <td><span class="label">GST No:</span><?php echo $gst_no; ?></td>
    <td><span class="label">Organisation:</span><?php echo $organisation; ?></td>
    <td><span class="label">State:</span> <?php echo $sname ?></td>
    
  </tr>
   <tr>
    <td><span class="label">Message:</span> <?php echo $msg ?></td>
    <td><span class="label">Created On :</span><?php echo $created_on; ?></td>
    <td><span class="label">Created By:</span><?php echo $createdby; ?></td>
  </tr>
</table>

<table>
  <tr><td colspan="22" class="section-header">GST Details</td></tr>
  <tr class="table-header">
      <th>Sl No</th>
      <th>GSTIN Of Supplier</th>
      <th>Trade/Legal Name</th>
      <th>Invoice Number</th>
      <th>Invoice Type</th>
      <th>Invoice Date</th>
      <th>Invoice Value(₹)</th>
      <th>Place Of Supply</th>
      <th>Supply Attract Reverse Charge</th>
      <th>Taxable Value (₹)</th>
      <th>Integrated Tax(₹)</th>
      <th>Central Tax(₹)</th>
      <th>State/UT Tax(₹)</th>
      <th>Cess(₹)</th>
      <th>GSTR-1/1A/IFF/GSTR-5 Period</th>
      <th>GSTR-1/1A/IFF/GSTR-5 Filing Date</th>
      <th>ITC Availability</th>
      <th>Reason</th>
      <th>Applicable % Of Tax Rate</th>
      <th>Source</th>
      <th>IRN</th>
      <th>IRN Date</th>
  </tr>
    <tbody>
      <?php
        $sql_details = "SELECT fsi.* FROM fin_gst_inout_bulkupl fsi  WHERE fsi.gst_inout_id = '$id'";            
        $result_details = mysqli_query($con, $sql_details);

        if (mysqli_num_rows($result_details) > 0) {
            $slno = 1;
            while ($row = mysqli_fetch_object($result_details)) {
                $inv_date    = (!empty($row->invoice_date) && $row->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($row->invoice_date)) : 'NA';
                $filing_date = (!empty($row->filing_date) && $row->filing_date != '0000-00-00') ? date('d-m-Y', strtotime($row->filing_date)) : 'NA';
                $irn_date    = (!empty($row->irn_date) && $row->irn_date != '0000-00-00') ? date('d-m-Y', strtotime($row->irn_date)) : 'NA';

                echo "<tr>
                    <td>{$slno}</td>
                    <td>{$row->gstin_of_supplier}</td>
                    <td>{$row->trade_legal_name}</td>
                    <td>{$row->invoice_number}</td>
                    <td>{$row->invoice_type}</td>
                    <td>{$inv_date}</td>
                    <td>{$row->invoice_value}</td>
                    <td>{$row->place_of_supply}</td>
                    <td>{$row->reverse_charge}</td>
                    <td>{$row->taxable_value}</td>
                    <td>{$row->igst}</td>
                    <td>{$row->cgst}</td>
                    <td>{$row->sgst}</td>
                    <td>{$row->cess}</td>
                    <td>{$row->return_period}</td>
                    <td>{$filing_date}</td>
                    <td>{$row->itc_availability}</td>
                    <td>{$row->reason}</td>
                    <td>{$row->tax_rate}</td>
                    <td>{$row->source}</td>
                    <td>{$row->irn}</td>
                    <td>{$irn_date}</td>
                </tr>";

                $slno++;
            }
        } else {
            echo "<tr><td colspan='21' class='text-center'>No transaction details found.</td></tr>";
        }
      ?>
  </tbody>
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
        $gst_inout_id = $_GET['gst_inout_id'];
        $resqry = "SELECT * from  fin_gst_inout_approval where gst_inout_id ='$gst_inout_id' order by id DESC";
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