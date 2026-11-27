<?php
ob_start(); 
require_once('../../auth.php');
    require_once('../../config.php');
    require_once("../../mpdf/mpdf/mpdf.php");
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="7" align="center">SHORT SUPPLY INVOICE LIST</h2>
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
                                <th class="text-center">MRN No.</th>
                                <th class="text-center">MRN Date</th>
                                <th class="text-center">Invoice Date.</th>
                                <th class="text-center">Invoice No</th>
                                <th class="text-center">Supplier Name</th>
                                <th class="text-center">Organisation Name</th>
                                <th class="text-center">Godown</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php


   if($_GET['tab_pane']=="1"){
       
        $dte  = date('Y-m-d');                           
    $emp_qry = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id` IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id` IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
          while($emp=mysqli_fetch_object($emp_qry)){
              $emp_ar[] = $emp->empID;
          }
    
    $query = 'SELECT nt.* FROM (';
                                       if (in_array($sessionId, $emp_ar)) {
                                          
                                        

                                     

                                    $query .= "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_organisation` c, `prj_smrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3'  AND a.`org_name_id` = c.`id` AND x.`id` = b.`unique_id` GROUP BY b.`unique_id` HAVING all_shrt > 0 UNION ALL ";
                            
                            
                            $query .= "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_organisation` c, `prj_mrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND a.`org_name_id` = c.`id` AND x.`id` = b.`unique_id` $rfrn4 GROUP BY b.`unique_id` HAVING all_shrt > 0 UNION ALL ";
                         }

                        $query .= "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_organisation` c, `prj_smrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND a.`org_name_id` = c.`id` AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`id` = b.`unique_id` $rfrn4 $rfrn7 GROUP BY b.`unique_id` HAVING all_shrt > 0 UNION ALL ";
                             
                           
                             $query .= "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte`, c.`organisation`,a.`org_name_id`, SUM(b.`shrt_excs`) as `all_shrt` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a,  `prj_organisation` c, `prj_mrn_material_received` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` AND a.`inv_no` = x.`inv_no` AND x.`mrn_status` = '3' AND a.`org_name_id` = c.`id` AND (y.`godown_keeper` = '$sessionId' OR y.`godown_mngr` = '$sessionId' OR y.`godown_incharge` = '$sessionId') AND x.`id` = b.`unique_id` $rfrn4 $rfrn6 $rfrn7 GROUP BY b.`unique_id` HAVING all_shrt > 0) as nt WHERE 1";
                
   }         
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
    $Error_message = "NO RECORDS FOUND.";
    }else{       
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $sql_fetchm = mysqli_query($con, "SELECT sum(y.`shrt_excs`) as `all_fnl` FROM `prj_mrn_material_received` y WHERE  y.`unique_id` = " . $result->id . " GROUP BY y.`unique_id`");
                    $show1 = mysqli_fetch_object($sql_fetchm);
                    $shrt_nw_qry = mysqli_query($con, "SELECT SUM(x.`shrt_excs`)as`all_shrt` FROM `prj_smrn_material_received` x,`prj_smrn` a  WHERE x.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ref_mrn_id` ='" . $result->id . "' GROUP BY  x.`unique_id`");
                    $row1 = mysqli_fetch_object($shrt_nw_qry);
                    $show = false;
                    if (mysqli_affected_rows($con) > 0)
                    {
                      $tot_shrt = $row1->all_shrt;
                      if ($tot_shrt > 0)
                      {
                        $show = true;
                        $stus = 'Pending';
                      } else{
                        $stus = 'Completed';
                      }
                    }
                    else
                    {
                      if ($show1->all_fnl > 0)
                      {
                        $show = true;
                        $stus = 'Pending';
                      }
                    }
                    if ($show)
                    {
        ?>
        <tr>
                                    <td><?php echo $i;?></td>
                                    <td><?php echo $fetch->mrn_no;?></td>
                                    <td><?php echo date('d/m/Y', strtotime($fetch->mrn_dte));?></td>
                                    <td><?php echo date('d/m/Y', strtotime($fetch->invc_dte));?></td>
                                    <td><?php echo $fetch->supplier_name;?></td>
                                   
                                    <td><?php echo $fetch->organisation;?></td>
                                    <td><?php echo $fetch->inventory_name;?></td>
                                    <td><?php echo $stus;?></td>
                                </tr>
    <?php  
        $i++;
                    }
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
