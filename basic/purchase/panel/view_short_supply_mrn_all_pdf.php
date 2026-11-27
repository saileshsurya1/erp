<?php
ob_start(); 
require_once('../../auth.php');
    require_once('../../config.php');
    require_once("../../mpdf/mpdf/mpdf.php");
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="7" align="center">SHORT SUPPLY MRN LIST</h2>
        </div>');
    $mpdf->setFooter('{PAGENO}');

    
?>
<div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">Sl.No</th>
                                <th class="text-center">SMRN No.</th>
                                <th class="text-center">SMRN Date</th>
                                <th class="text-center">MRN No.</th>
                                <th class="text-center">Invoice No</th>
                                <th class="text-center">Supplier Name</th>
                                <th class="text-center">Organisation</th>
                                <th class="text-center">Godown</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php


   if($_GET['tab_pane']=="1"){ 
    
    $query = "SELECT nt.* FROM (SELECT x.`mrn_no`, x.`inv_no`, y.`inventory_name`,x.`suplr_name_id`,x.`godwn_id`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`,b.`org_name_id`, c.`organisation`, a.* FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_smrn` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`ref_mrn_id` = x.`id` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`) AS nt WHERE 1 ORDER BY  nt.`id` DESC";
                
   }         
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
    $Error_message = "NO RECORDS FOUND.";
    }else{       
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        if ($fetch->status == '0'){ $stus = 'Cancel';} else if($fetch->status ==  1) { $stus = 'Recheck';}else if($fetch->status ==  2){$stus = 'Pending';} else{ $stus = 'Completed';} 
        ?>
        <tr>
                                    <td><?php echo $i;?></td>
                                    <td><?php echo $fetch->id;?></td>
                                    <td><?php echo date('d/m/Y', strtotime($fetch->created_on));?></td>
                                    <td><?php echo $fetch->mrn_no;?></td>
                                    <td><?php echo $fetch->inv_no;?></td>
                                    <td><?php echo $fetch->supplier_name;?></td>
                                    <td><?php echo $fetch->organisation;?></td>
                                    <td><?php echo $fetch->inventory_name;?></td>
                                    <td><?php echo $stus;?></td>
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

        $mpdf->Output('shortSupplyMrnAllPdf.pdf', 'I');
    
?>
