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
                <h2 align="center">Dispatch Lists</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th>Sl. No.</th>
                            <th>Transit Date</th>
                                               <th>Dispatch Date</th>

                                                            <th>Invoice No.</th>

                                                            <th>Supplier Name</th>

                                                            <th>Organisation</th>

                                                            <th>Project Name</th>

                                                            <th>Godown Name</th>
                                                            <th>From</th>
                                                            <th class="sorting" id="godown_id">To</th>
                                                            <th>Arrival Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        
                        


    
                                       
    $query = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1'";

 
    
    

  

    if($_GET['fdate']){
    $fdt = convertDateFormat($_GET['fdate']);
}if($_GET['edate']){
                $tdt = convertDateFormat($_GET['edate']);
            }
      
      $altbsurch = $_GET['search_input_all'];
      $inv_no = $_GET['inv_no'];
      $supplier_name = $_GET['supplier_name'];
      $organisation = $_GET['organisation'];
      $pname = $_GET['pname'];
      $godwn_id = $_GET['godown_name'];
                
    
                 if(isset($fdt) && isset($tdt)){
                $query .= " AND date(b.`created_on`) BETWEEN '$fdt' AND '$tdt'";
               } else if(isset($fdt)){
                $query .= " AND date(b.`created_on`) = '$fdt'";
               } else if(isset($tdt)){
                $query .= " AND date(b.`created_on`) = '$tdt'";
               }
                if ($pname !== '') {
         $query .= " AND z.id = '$pname'";
      }
      if ($inv_no != '') {
         $query .= " AND x.`inv_no` LIKE '%$inv_no%'";
      }
      if ($supplier_name != '') {
         $query .= " AND x.`suplr_name_id` = '$supplier_name'";
      }
      if ($organisation != '') {
         $query .= " AND x.`org_name_id` = '$organisation'";
      }
      if ($godwn_id != '') {
         $query .= " AND x.`godwn_id` = '$godwn_id'";
      }
      
              if($altbsurch !=""){
          
          $query .= " AND ( DATE_FORMAT(x.`dispatch_date`, '%d/%m/%Y') LIKE '%$altbsurch%' OR  x.`inv_no` LIKE '%$altbsurch%' OR z.`pname` LIKE '%$altbsurch%' OR y.`supplier_name` LIKE '%$altbsurch%' OR a.`organisation` LIKE '%$altbsurch%'  OR b.`inventory_name` LIKE '%$altbsurch%')";
      } 
     $query .= " ORDER BY x.`id` DESC";
            
          
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
    $Error_message = "NO RECORDS FOUND.";
    }else{       
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
         
        $fetqry = mysqli_query($con,"SELECT `inv_no`, `invc_dte` FROM `prj_dispatch` WHERE  `status`='1' AND `unique_id`='".$fetch->unique_id."'");

            while($fetres = mysqli_fetch_object($fetqry)){

              
              $inv_no = $fetres->inv_no." dated. ".date("d/m/Y", strtotime($fetres->invc_dte))."<br />";
               

            }
        
                                

                        ?>
                            <tr>                              
            <td><?php echo $i;?></td>
            <td><?php echo date("d/m/Y", strtotime($fetch->created_on));?></td>
            <td><?php echo date("d/m/Y", strtotime($fetch->dispatch_date));?></td>
            <td><?php echo $inv_no;?></td>
            '<td><?php echo $fetch->supplier_name;?></td>
            <td><?php echo $fetch->organisation;?></td>
            <td><?php echo $fetch->pname;?></td>
            <td><?php echo $fetch->inventory_name;?></td>
             <td><?php echo $fetch->dispatch_from;?></td>
            <td><?php echo $fetch->dispatch_to;?></td>
            <td><?php echo date("d/m/Y", strtotime($fetch->arrval_date));?></td>
            
                           </tr>
                        <?php $i++; }} ?>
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
$mpdf->Output('Dispatch_list_report.pdf', 'D');
exit;
?>
