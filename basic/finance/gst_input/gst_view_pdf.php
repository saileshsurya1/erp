<?php
ob_start();
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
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

  $organisation  = $fetch->organisation ? $fetch->organisation : 'NA';
  $sname         = !empty($fetch->sname) ? $fetch->sname : 'NA';
  $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
  $created_by    = !empty($fetch->created_by) ? $fetch->created_by : 'Na';
  $createdby     = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
  $req_no        =  $fetch->req_no  ?: 'na';
  $gst_no        =  $fetch->gst_no  ?:'na';
  $pr_num        =  $fetch->pr_num  ?: 'na';
  $msg           =  $fetch->msg  ?: 'na';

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
    <h2 align="center" style="color:#800000; font-family:Arial;">Gst Input Upload Deatils</h2>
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
        <td class="info-label">Request No:</td><td><?php echo $req_no; ?></td> 
        <td class="info-label">GST No:</td><td><?php echo $gst_no; ?></td>     
    </tr>
    <tr>
        <td class="info-label">Organisation :</td><td><?php echo $organisation; ?></td> 
        <td class="info-label">State :</td><td><?php echo $sname; ?></td>
              
    </tr>
    <tr>
        <td class="info-label">Message :</td><td><?php echo $msg; ?></td> 
        <td class="info-label">Created On :</td><td><?php echo $created_on; ?></td>
        
    </tr>
    <tr>
        <td class="info-label">Created By: :</td><td><?php echo $createdby; ?></td>
    </tr>
    
</table>

<div class="category-header">GST Details</div> 
<table class="data-table">
    <thead>
        <tr class="greenc">
           <th>Sl. No</th>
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
    </thead>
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
        $resqry = "SELECT * from  fin_gst_inout_approval where gst_inout_id ='$id' order by id DESC";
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
$mpdf->Output('Gst_Input_Upload_pdf.pdf', 'D'); 

exit;
?>
