<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');
function amountCalcultion($con, $unique_id, $invNo){
                              $total_amount = 0;
                              $qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty` as dsq, y.`modl_id` as matId, y.`po_no` FROM `prj_dispatch_initial_po_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");
                              while($ftc12 = mysqli_fetch_object($qrt12)){
                                  $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$ftc12->po_no' AND y.`status`='1'");
                                  $fetchmat = mysqli_fetch_object($ftch_mat);
                                  $amount = $ftc12->dsq*$fetchmat->rate;
                                  $gst_amount = ($ftc12->dsq*$fetchmat->rate*$fetchmat->gst_rate)/100;
                                  $total_amount = $total_amount + ($amount+$gst_amount);
                              }
                             return 'Rs. ' .round($total_amount);
                        }

    $mpdf = new mPDF('c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L');  // L - landscape, P - portrait

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}');
    ob_start();
    ?>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Invoice Lists</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th class="sorting">Sl No.</th>
                            <th class="text-center sorting">JD no</th>
                            <th class="text-center sorting">Job Title</th>
                            <th class="text-center sorting">Candidate Name</th>
                            <th class="text-center sorting">Type</th>
                            <th class="text-center sorting">Contact</th>
                            <th class="text-center sorting">Email</th>
                            <th class="text-center sorting">Experience</th>
                            <th class="text-center sorting">Location</th>
                            <th class="text-center sorting">CTC</th>
                            <th class="text-center sorting">Requirement Source</th>
                            <th class="text-center sorting">created Date</th>
                            <th class="text-center sorting">created By</th>
                            <th class="text-center sorting">Followup Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        
                        if(isset($_GET['query'])){
                            $query = $_GET['query'];
                        }
                        $qry = mysqli_query($con,$query);
                            $i=1;
                            while ($result = mysqli_fetch_object($qry))
                            {
                                $po_array = array();
                                $results1 = mysqli_query($con,"SELECT DISTINCT(`po_no`) FROM `prj_dispatch_initial_po_material` WHERE `ref_inv_no`= '$result->inv_no' AND `unique_id`= '$result->unqId' AND `dispatched_qty` > 0");
                                while($fet1=mysqli_fetch_object($results1)){
                                    $po_details = mysqli_query($con,"SELECT `id` FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$fet1->po_no'");
                                    $pr_ftch= mysqli_fetch_object($po_details);
                                    $poIds = $fet1->po_no;
                                    $po_array[] = trim($poIds);
                                }

                                $po_string=implode(",", $po_array);
                                $po_string=trim($po_string);

                        ?>
                            <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo date('d/m/Y', strtotime($result->invc_dte)); ?></td>
                              <td><?php echo amountCalcultion($con, $result->unique_id, $result->inv_no); ?></td>
                              <td><?php echo $po_string; ?></td>
                              <td><?php echo $result->supplier_name; ?></td>
                              <td><?php echo $result->organisation; ?></td>
                              <td><?php echo $result->inventory_name; ?></td>
                           </tr>
                        <?php $i++; } ?>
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
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;

        text-align: left;
    }
    th {
        background-color: #bce8f1;
    }

</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('invoice_list_report.pdf', 'D');
exit;
?>
