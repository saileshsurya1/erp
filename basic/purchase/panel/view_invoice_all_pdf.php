<?php
ob_start(); 
require_once('../../auth.php');
    require_once('../../config.php');
    require_once("../../mpdf/mpdf/mpdf.php");
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="7" align="center">INVOICE LIST</h2>
        </div>');
    $mpdf->setFooter('{PAGENO}');
    
    function amountCalcultion($con, $unique_id, $invNo){



    $total_amount = 0;



    $qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty` as dsq, y.`modl_id` as matId, y.`po_no` FROM `prj_dispatch_initial_po_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");



    while($ftc12 = mysqli_fetch_object($qrt12)){



    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$ftc12->po_no' AND y.`status`='1'");

    $fetchmat = mysqli_fetch_object($ftch_mat);



     $amount = (int)$ftc12->dsq*(int)$fetchmat->rate;

     $gst_amount = ((int)$ftc12->dsq*(int)$fetchmat->rate*(int)$fetchmat->gst_rate)/100;

     $total_amount = $total_amount + ($amount+$gst_amount);

 }

     return round($total_amount);



}

    
?>
<div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">Sl.No</th>
                                <th class="text-center">Invoice No.</th>
                                <th class="text-center">Invoice Date</th>
                                <th class="text-center">Total Amount</th>
                                <th class="text-center">PO No</th>
                                <th class="text-center">Supplier Name</th>
                                <th class="text-center">Organisation</th>
                                <th class="text-center">Godown</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php


   if($_GET['tab_pane']=="1"){ 
    
    $query = "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` as unqId FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `prj_dispatch` a, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no`= x.`inv_no` AND a.`suplr_name_id`= x.`suplr_name_id` AND a.`ordr_dte`= x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND a.`status`='1' ORDER BY x.`id` DESC";
                
   }         
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
    $Error_message = "NO RECORDS FOUND.";
    }else{       
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        if ($fetch->status == '0'){ $stus = 'Cancel';} else if($fetch->status ==  1) { $stus = 'Recheck';}else if($fetch->status ==  2){$stus = 'Pending';} else{ $stus = 'Completed';} 
        $po_array = array(); 

                            $results1 = mysqli_query($con,"SELECT DISTINCT(`po_no`) FROM `prj_dispatch_initial_po_material` WHERE `ref_inv_no`= '$fetch->inv_no' AND `unique_id`= '$fetch->unqId' AND `dispatched_qty` > 0"); 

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
                                    <td><?php echo $i;?></td>
                                    <td><?php echo $fetch->inv_no;?></td>
                                    <td><?php echo date('d/m/Y', strtotime($fetch->invc_dte));?></td>
                                    <td><?php echo amountCalcultion($con, $fetch->unique_id, $fetch->inv_no);?></td>
                                    <td><?php echo $po_string;?></td>
                                    <td><?php echo $fetch->supplier_name;?></td>
                                    <td><?php echo $fetch->organisation;?></td>
                                    <td><?php echo $fetch->inventory_name;?></td>
                                    
                                </tr>
    <?php  
        $i++;
    }
}
?>
</tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php
        $content = ob_get_contents();
        ob_end_clean();
        $customCss = '
            table, th, td {
                border: 1px solid black;
                border-collapse: collapse;
            }
            .table td, .table th {
                font-size: 11px;
            }
            .bordn {
                border-bottom: none;
            }
        ';

        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($content, 2);

        $mpdf->Output('InvoiceAllPdf.pdf', 'I');
    
?>
