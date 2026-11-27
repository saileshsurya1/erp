<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once("../../mpdf/mpdf/vendor/autoload.php");



    $mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4-L',
    'default_font_size' => 11,
    'default_font' => 'Calibri',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 10,
    'margin_bottom' => 10,
    'margin_header' => 5,
    'margin_footer' => 5,
    'orientation' => 'L'
]);

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}');
    ob_start();
    ?>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Supplier Lists</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th>Sl. No.</th>
                                                <th>Supplier Name</th>
                                               <th>Contact Person</th>
                                                                                           
                                               <th>Designation</th>
                                                <th>Contact No.</th>
                                                <th>Email</th>
                                                <th>TIN</th>
                                                <th>PAN</th>
                                                <th>Created By</th>
                                                <th>Created On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        
      $fdt = $_GET['fdt'];
      $tdt = $_GET['tdt'];
      $altbsurch = $_GET['search_input_all'];
      
      $desgnt = $_GET['desgnt'];
      $contact_no = $_GET['contact_no'];
      $email =$_GET['email'];
      $tin = $_GET['tin'];
      $pan = $_GET['pan'];
      $supplier_name = $_GET['supplier_name'];
      
      $contact_name = $_GET['contact_name'];
      $raised_by = $_GET['raised_by'];
                        
                        /*if(isset($_GET['query'])){
                            $query = $_GET['query'];
                        }*/
                        $query = "SELECT x.*, a.`fullname` FROM `pur_supplier` x LEFT JOIN `mstr_emp` a ON a.`id` = x.`created_by`  WHERE  x.`status`='1'";
                        
      if ($email != '') {  
         $query .= " AND x.`supplier_mail` LIKE '%$email%'";
      }      
      if ($desgnt !== '') {
         $query .= " AND x.`dsgntn` LIKE '%$desgnt%'";
      }
      if ($contact_no != '') {
         $query .= " AND (x.`supplier_contact` LIKE '%$contact_no%' OR x.`supplier_altno` LIKE '%$contact_no%')";
      }
      if ($supplier_name != '') {
         $query .= " AND x.`supplier_name` LIKE '%$supplier_name%'";
      }
      if ($contact_name != '') {
         $query .= " AND x.`contact_person` LIKE '%$contact_name%'";
      } 
      if ($tin != '') {
         $query .= " AND (x.`sup_tin_no` LIKE '%$tin%')";
      }
      if ($pan != '') {
         $query .= " AND (x.`supplier_pan` LIKE '%$pan%')";
      }
      if ($raised_by != '') {
         $query .= " AND (x.`created_by` = '$raised_by')";
      }
            if($fdt!='' && $tdt!=''){
            $query .= " AND date(x.`created_on`) BETWEEN '$fdt' AND '$tdt'";
            } else if($fdt!=''){
            $query .= " AND date(x.`created_on`) = '$fdt'";
            } else if($tdt!=''){
            $query .= " AND date(x.`created_on`) = '$tdt'";
            }            
        if($altbsurch !=""){
         $query .= " AND ( DATE_FORMAT(x.`created_on`, '%d/%m/%Y') LIKE '%$altbsurch%' OR  x.`supplier_contact` LIKE '%$altbsurch%' OR  x.`supplier_altno` LIKE '%$altbsurch%' OR  x.`dsgntn` LIKE '%$altbsurch%' OR x.`supplier_name` LIKE '%$altbsurch%' OR x.`supplier_mail` LIKE '%$altbsurch%' OR a.`fullname` LIKE '%$altbsurch%' OR x.`contact_person` LIKE '%$altbsurch%' OR x.`sup_tin_no` LIKE '%$altbsurch%' OR x.`supplier_pan` LIKE '%$altbsurch%')";
        }
              $query .= "  ORDER BY x.`id` DESC";           
                        $qry = mysqli_query($con,$query);
                            $i=1;
                            while ($result = mysqli_fetch_object($qry))
                            {
                                
                                

                        ?>
                            <tr>                              
            <td><?php echo $i;?></td>
            <td><?php echo $result->supplier_name;?></td>
            <td><?php echo $result->contact_person;?></td>
                      
            <td><?php echo $result->dsgntn;?></td>
            <td><?php echo $result->supplier_contact;?></td>
            
            <td><?php echo str_replace(',','<br />',$result->supplier_mail);?></td>
            
            <td><?php echo $result->sup_tin_no;?></td>
            <td><?php echo $result->supplier_pan;?></td> 
    
            
             
            <td><?php echo $result->fullname;?></td>
            <td><?php echo date('d/m/Y h:i A',strtotime($result->created_on));?></td>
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
$mpdf->Output('Supplier_list_report.pdf', 'D');
exit;
?>
