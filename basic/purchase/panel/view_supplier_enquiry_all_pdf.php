<?php
ob_start(); 
require_once('../../auth.php');
    require_once('../../config.php');
    require_once("../../mpdf/mpdf/mpdf.php");
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="7" align="center">SUPPLIER ENQUIRY LIST</h2>
        </div>');
    $mpdf->setFooter('{PAGENO}');
    
 function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
        
        
        
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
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
                                <th class="text-center">Last Date</th>
                                <th class="text-center">Material</th> 
                                <th class="text-center">Organisation</th>
                                <th class="text-center">Project</th>        
                                <th class="text-center">Supplier</th>
                                <th class="text-center">Suppl. GST No.</th>
                                <th class="text-center">Suppl. Address</th>
                                <th class="text-center">Suppl. Mail ID</th>
                                <th class="text-center">Suppl. Contact</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php


 
    
    //$query = "SELECT b.*, z.`material_name`, x.`pname`, DATE(b.`created_on`) as cdate, c.`organisation`, y.`matid` FROM `prj_project` x, `prj_cs_quotation` b, `prj_organisation` c, `prj_cs_quotation_material` y, `prj_material` z WHERE b.`prj_id` = x.`id` AND b.`unique_id` = y.`unique_id` AND b.`status`='1' AND b.`org_id` = c.`id` AND y.`matid` = z.`id` GROUP BY b.`supl_contact` ORDER BY b.`id` DESC";

    $query = "SELECT b.*, z.`material_name`, x.`pname`, DATE(b.`created_on`) as cdate, c.`organisation`, y.`matid` FROM `prj_project` x, `prj_cs_quotation` b, `prj_organisation` c, `prj_cs_quotation_material` y, `prj_material` z WHERE b.`prj_id` = x.`id` AND b.`unique_id` = y.`unique_id` AND b.`status`='1' AND b.`org_id` = c.`id` AND y.`matid` = z.`id`";

    if($_GET['fdate']){
    $fdt = convertDateFormat($_GET['fdate']);
}if($_GET['edate']){
                $tdt = convertDateFormat($_GET['edate']);
            }
      $project = $_GET['project'];
      $supplier_name = $_GET['supplier'];
      $organisation = $_GET['organisation'];
      $material = $_GET['matid'];
      
      $altbsurch = $_GET['search_input_all'];
                
    
                 if(isset($fdt) && isset($tdt)){
                $query .= " AND date(b.`created_on`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                $query .= " AND date(b.`created_on`) = '$fdt'";
               } else if(isset($tdt)){
                $query .= " AND date(b.`created_on`) = '$tdt'";
               }
                if ($project !== '') {
         $query .= " AND b.`prj_id` = '$project'";
      }
      if ($material != '') {
         $query .= " AND y.`matid` = '$material'";
      }
      if ($supplier_name != '') {
         $query .= " AND b.`supl_name` LIKE '%$supplier_name%'";
      }
      if ($organisation != '') {
         $query .= " AND b.`org_id` = '$organisation'";
      }
      
              if($altbsurch !=""){
          $query .= " AND ( DATE_FORMAT(b.`created_on`, '%d/%m/%Y') LIKE '%$altbsurch%' OR  x.`pname` LIKE '%$altbsurch%' OR b.`supl_name` LIKE '%$altbsurch%' OR z.`material_name` LIKE '%$altbsurch%' OR nt.`organisation`` LIKE '%$altbsurch%'  OR c.`organisation` LIKE '%$altbsurch%' OR b.`supl_gst` LIKE '%$altbsurch%' OR b.`supl_address` LIKE '%$altbsurch%' OR b.`supl_mail` LIKE '%$altbsurch%' OR b.`supl_contact` LIKE '%$altbsurch%')";
      } 
     $query .= " GROUP BY b.`supl_contact` ORDER BY b.`id` DESC";
                
            
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
    $Error_message = "NO RECORDS FOUND.";
    }else{       
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
         
        
        ?>
        <tr>
                                    <td><?php echo $i;?></td>
                                    <td><?php echo date("d/m/Y", strtotime($fetch->cdate));?></td>
                                    <td><?php echo $fetch->material_name;?></td>
                                    <td><?php echo $fetch->organisation;?></td>
                                    <td><?php echo $fetch->pname;?></td>
                                    <td><?php echo $fetch->supl_name;?></td>
                                    <td><?php echo $fetch->supl_gst;?></td>
                                    <td><?php echo $fetch->supl_address;?></td>
                                    <td><?php echo $fetch->supl_mail;?></td>
                                    <td><?php echo $fetch->supl_contact;?></td>
                                    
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
$mpdf->Output('SupplierEnquiryAllPdf.pdf', 'D');
exit;
?>
