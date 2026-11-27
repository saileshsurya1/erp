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
                <h2 align="center">Erp GstInput Details List PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="uniqu_id" class="text-center sorting">Name Of The Party</th>
                            <th id="idd" class="text-center sorting">Party Gst No</th>
                            <th id="mat_id" class="text-center sorting">Party Type</th>
                            <th id="mat_id" class="text-center sorting">Organisation</th>
                            <th id="pr_num" class="text-center sorting">State</th> 
                            <th id="idd" class="text-center sorting">Organisation Gst No</th>                           
                            <th id="mat_id" class="text-center sorting">Invoice No</th>
                            <th id="pr_num" class="text-center sorting">Invoice Date</th>                        
                            <th id="idd" class="text-center sorting">Invoice Amount</th>
                            <th id="mat_id" class="text-center sorting">Basic</th>
                            <th id="pr_num" class="text-center sorting">GST</th> 
                            <th id="ingtax" class="text-center sorting">Integrated Tax(₹)</th>
                            <th id="centax" class="text-center sorting">Central Tax(₹)</th> 
                            <th id="statetax" class="text-center sorting">State/UT Tax(₹)</th>
                            <th id="ces" class="text-center sorting">Cess</th> 
                            <th id="idd" class="text-center sorting">GSTR-1/1A/IFF/GSTR-5 Filing Date</th>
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

                            $party_name       = $fetch->party_name ?: 'NA';
                            $organisation     = $fetch->organisation ?: 'NA';
                            $pname            = $fetch->pname ?: 'NA';
                            $spname           = $fetch->spname ?: 'NA';
                            $sname            = $fetch->sname ?: 'NA';
                            $party_gst        = $fetch->party_gst ?: 'NA';
                            $parent_type      = $fetch->parent_type ?: 'NA';
                            $invoice_number   = $fetch->invoice_number ?: 'NA';
                            $invoice_value    = $fetch->invoice_value ?: 'NA';
                            $basic            = $fetch->basic ?: 'NA';
                            $gst              = $fetch->gst ?: 'NA';  
                            $match_status     = $fetch->match_status ?: 'NA';
                            $created_by_id    = $fetch->created_by ?: 'NA';
                            $org_gst          = $fetch->org_gst ?: 'NA'; 
                            $createdby        = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
                            $gstr_filing_date = (!empty($fetch->gstr_filing_date) && $fetch->gstr_filing_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->gstr_filing_date)) : '0000-00-00';
                            $invoice_date     = (!empty($fetch->invoice_date) && $fetch->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->invoice_date)) : '0000-00-00';
                            $created_on       = (!empty($fetch->created_date) && $fetch->created_date != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_date)) : '0000-00-00';
                            $igst              = $fetch->igst ?: 'NA';
                            $cgst              = $fetch->cgst ?: 'NA';  
                            $sgst              = $fetch->sgst ?: 'NA';
                            $cess              = $fetch->cess ?: 'NA';
                            
                            $parent_typename = 'NA';
                            if ($fetch->parent_type == 1) {
                                $parent_typename = 'Supplier';
                            } elseif ($fetch->parent_type == 2) {
                                $parent_typename = 'Vendor';
                            } elseif ($fetch->parent_type == 3) {
                                $parent_typename = 'Transport';
                            }
                          //====================================                       
                                    ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $party_name; ?></td>
                                    <td><?php echo $party_gst; ?></td>
                                    <td><?php echo $parent_typename; ?></td>
                                    <td><?php echo $organisation; ?></td>
                                    <td><?php echo $sname; ?></td>
                                    <td><?php echo $org_gst; ?></td>
                                    <td><?php echo $invoice_number; ?></td>
                                    <td><?php echo $invoice_date; ?></td>
                                    <td><?php echo $invoice_value; ?></td>
                                    <td><?php echo $basic; ?></td>
                                    <td><?php echo $gst; ?></td>
                                    <td><?php echo $igst; ?></td>
                                    <td><?php echo $cgst; ?></td>
                                    <td><?php echo $sgst; ?></td>
                                    <td><?php echo $cess; ?></td>
                                    <td><?php echo $gstr_filing_date; ?></td>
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
                                <td colspan="9">No data available</td>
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