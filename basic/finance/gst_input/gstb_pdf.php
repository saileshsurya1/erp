<?php
ob_start();
session_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
    if (!$con) {
        die("Database connection failed");
    }

    $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    $mpdf->setFooter('{PAGENO}');


    $mpdf->SetWatermarkImage("123.jpg");
    $mpdf->showWatermarkImage = true;
    $mpdf->watermarkImageAlpha = 0.1;
    $mpdf->watermarkImgBehind = true;
    $mpdf->watermarkImageSize = 28;



    // Log POST parameters
    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query = isset($_POST["query"]) ? $_POST["query"] : '';




    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">GSTR2B GstInput Details List PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="gstinsuppliker" class="text-center sorting">GSTIN Of Supplier</th>
                            <th id="tradename" class="text-center sorting">Trade/Legal Name</th>
                            <th id="invnum" class="text-center sorting">Invoice Number</th>
                            <th id="invtype" class="text-center sorting">Invoice Type</th>
                            <th id="invdate" class="text-center sorting">Invoice Date</th> 
                            <th id="invalue" class="text-center sorting">Invoice Value(₹)</th>                          
                            <th id="placesup" class="text-center sorting">Place Of Supply</th>
                            <th id="revchar" class="text-center sorting">Supply Attract Reverse Charge</th>                            
                            <th id="taxval" class="text-center sorting">Taxable Value(₹)</th>
                            <th id="ingtax" class="text-center sorting">Integrated Tax(₹)</th>
                            <th id="centax" class="text-center sorting">Central Tax(₹)</th> 
                            <th id="statetax" class="text-center sorting">State/UT Tax(₹)</th>
                            <th id="ces" class="text-center sorting">Cess</th> 
                            <th id="gstrperiod" class="text-center sorting">GSTR-1/1A/IFF/GSTR-5 Period</th>                          
                            <th id="gstrfilldate" class="text-center sorting">GSTR-1/1A/IFF/GSTR-5 FilingDate</th>
                            <th id="itcav" class="text-center sorting">ITC Availability</th>                            
                            <th id="reason" class="text-center sorting">Reason</th>
                            <th id="apptaxr" class="text-center sorting">Applicable % Of Tax Rate</th>
                            <th id="sourc" class="text-center sorting">Source</th>
                            <th id="irnn" class="text-center sorting">IRN</th>
                            <th id="irndate" class="text-center sorting">IRN Date</th>
                            <th id="mat_id" class="text-center sorting">Matching</th>

                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $result = mysqli_query($con, $query);

                        if (!$result) {
                            die("Query failed: " . mysqli_error($con));
                        }

                        $i = 1;
                        $j = 1;
                
                        while ($fetch = mysqli_fetch_object($result)) {

                            $gstin_of_supplier = $fetch->gstin_of_supplier ?: 'NA';
                            $trade_legal_name  = $fetch->trade_legal_name ?: 'NA';
                            $invoice_number    = $fetch->invoice_number ?: 'NA';
                            $invoice_type      = $fetch->invoice_type ?: 'NA';
                            $invoice_value     = $fetch->invoice_value ?: 'NA';
                            $place_of_supply   = $fetch->place_of_supply ?: 'NA';
                            $reverse_charge    = $fetch->reverse_charge ?: 'NA';
                            $taxable_value     = $fetch->taxable_value ?: 'NA';
                            $igst              = $fetch->igst ?: 'NA';
                            $cgst              = $fetch->cgst ?: 'NA';  
                            $sgst              = $fetch->sgst ?: 'NA';
                            $cess              = $fetch->cess ?: 'NA'; 
                            $return_period     = $fetch->return_period ?: 'NA';
                            $itc_availability  = $fetch->itc_availability ?: 'NA';
                            $reason            = $fetch->reason ?: 'NA';
                            $tax_rate          = $fetch->tax_rate ?: 'NA';  
                            $source            = $fetch->source ?: 'NA';
                            $irn               = $fetch->irn ?: 'NA'; 
                            $match_status      = $fetch->match_status ?: 'NA';

                            $createdby    = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
                            $created_on   = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
                            $filing_date  = (!empty($fetch->filing_date) && $fetch->filing_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->filing_date)) : '0000-00-00';
                            $invoice_date = (!empty($fetch->invoice_date) && $fetch->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->invoice_date)) : '0000-00-00';
                            $irn_date     = (!empty($fetch->irn_date) && $fetch->irn_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->irn_date)) : '0000-00-00';
                                            
                           //====================================                               
                                    ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $gstin_of_supplier; ?></td>
                                    <td><?php echo $trade_legal_name; ?></td>
                                    <td><?php echo $invoice_number; ?></td>
                                    <td><?php echo $invoice_type; ?></td>
                                    <td><?php echo $invoice_date; ?></td>
                                    <td><?php echo $invoice_value; ?></td>
                                    <td><?php echo $place_of_supply; ?></td>
                                    <td><?php echo $reverse_charge; ?></td>
                                    <td><?php echo $taxable_value; ?></td>
                                    <td><?php echo $igst; ?></td>
                                    <td><?php echo $cgst; ?></td>
                                    <td><?php echo $sgst; ?></td>
                                    <td><?php echo $cess; ?></td>
                                    <td><?php echo $return_period; ?></td>
                                    <td><?php echo $filing_date; ?></td>
                                    <td><?php echo $itc_availability; ?></td>
                                    <td><?php echo $reason; ?></td>
                                    <td><?php echo $tax_rate; ?></td>
                                    <td><?php echo $source; ?></td>
                                    <td><?php echo $irn; ?></td>
                                    <td><?php echo $irn_date; ?></td>
                                    <td><?php echo $match_status; ?></td>
                                    <td><?php echo $createdby; ?></td>
                                    <td><?php echo $created_on; ?></td>
                                </tr>
                                    <?php                               
                            $i++;
                        }

                        if (mysqli_num_rows($result) == 0) {
                            ?>
                            <tr>
                                <td colspan="25">No data available</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php
    $html = ob_get_contents();
    ob_end_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $stylesheet = '<style>
    table {
        border-collapse: collapse !important;
        width: 100%;
        font-family: Arial;
        border: 1px solid #464646ff; 
    }
    th, td {
        border: 1px solid #424242ff !important;  
        padding: 6px;
        font-size: 30px;
    }
    thead th {
        background-color: #bce8f1   !important; 
        color: #000 !important;           
        font-weight: bold;
        text-align: center;
    }
</style>';


    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('Erp GstInput Details_pdf.pdf', 'D');
    exit;
}
?>