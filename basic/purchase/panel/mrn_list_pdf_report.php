<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');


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
                <h2 align="center">MRN Lists</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th class="sorting" id="id">Sl. No.</th>
                                               <th class="sorting" id="supplier_name">Supplier Name</th>
                                               <th class="sorting" id="org_name_id">Organisation Name</th>                                             
                                               <th>PO No</th>                                              
                                               <th>PR No</th>
                                                <th class="sorting" id="inv_no">Invoice Name</th>
                                                <th class="sorting" id="godwn_id">Godown Name</th>
                                                <th class="sorting" id="arrival_dte">Arrival Date</th>
                                                <th class="sorting" id="dispatch_cntact_no">Contact No.</th>
                                                 <th class="sorting" id="mrn_no">MRN No.</th>
                                                 <th class="sorting" id="mrn_dte">MRN Date</th>
                                                 <th class="sorting" id="mrn_status">MRN Status</th>                                                 
                                                 <th class="sorting" id="fullname">Responsible Person</th>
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
                                $pr_no = array();
              $po_no = array();
              $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE y.`ref_inv_no` = '$result->inv_no' AND x.`suplr_name_id` = '$result->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$result->unique_id' AND x.`status` = '1' AND y.`dispatched_qty_pr` <> '' GROUP BY y.`pr_no`");
                while ($ft_po = mysqli_fetch_object($po_qry)){
                    array_push($pr_no, $ft_po->pr_no);
                    array_push($po_no, $ft_po->ref_po_no);
                }

                if($result->mrn_status == '0' ){ $mrn_no = 'NA';} else { $mrn_no = $result->mrn_no; } 
                if($result->mrn_dte == '0000-00-00'){ $dt = 'NA';} else{ $dt = date("d/m/Y", strtotime($result->mrn_dte));} 
                if ($result->mrn_status == '0'){ $stus = 'No';} else if($result->mrn_status ==  1) { $stus = 'Recheck';}else if($result->mrn_status ==  2){$stus = 'Submitted';} else{ $stus = 'Approved';} 
                                

                        ?>
                            <tr>                              
            <td><?php echo $i;?></td>
            <td><?php echo $result->supplier_name;?></td>
            <td><?php echo $result->organisation;?></td>
            '<td><?php echo implode("<br />", $po_no);?></td>
            <td><?php echo implode("<br />", $pr_no);?></td>
            <td><?php echo $result->inv_no;?></td>
            <td><?php echo $result->inventory_name;?></td>
            <td><?php echo date("d/m/Y", strtotime($result->arrival_dte));?></td>
            <td><?php echo $result->dispatch_cntact_no;?></td>
            
            <td><?php echo $mrn_no;?></td>
            <td><?php echo $dt;?></td> 
    
            
             <td class="text-center" nowrap><?php echo $stus;?></td>
            <td><?php echo $result->fullname;?></td>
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
$mpdf->Output('Mrn_list_report.pdf', 'D');
exit;
?>
