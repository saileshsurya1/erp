<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

if(isset($_GET['lo_type'])) {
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
                <h2 align="center">Final Holiday list </h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                  <thead>
                     <tr>
                        <th class="sn">Slno</th>
                        <th class="invoicenum px-2">Location</th>
                        <th class="invoicenum px-2">YEAR</th>
                        <th class="invoicenum px-2">No.of common days</th>
                        <th class="invoicenum px-2">No.of Additional days</th>
                        <th class="text-center operations px-2">Status</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                        
                        $sessionid = $_SESSION['ERP_SESS_ID'];
      $lname = $_GET["lname"]; 
      $loc_type = $_GET["loc_type"];
      $status = $_GET["status"];
      $lo_type =$_GET["lo_type"];
      $query =$_GET["query"];
      $search_input_all=$_GET["search_input_all"];
    // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
    // exit();

    if ($lname != '') {
        $query .="  AND x.office ='$lname' ";
    }
    if ($loc_type != '') {
        $query .="  AND x.year ='$loc_type' ";
    }

    if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;

        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false) {
                $search_input_all1 = $date->format('Y-m-d');
                $query .= " AND DATE(x.comm_created_on) = '" . $search_input_all1 . "'";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $query .= " AND (x.year LIKE '%" . $search_input_all . "%' OR x.id LIKE '%" . $search_input_all . "%' OR y.lname LIKE '%" . $search_input_all . "%' OR z.`fullname` LIKE '%" . $search_input_all . "%')";
        }
    }

      $short_by =" ORDER BY x.id DESC";
      $query .= $short_by;
      $result = mysqli_query($con, $query);
           $i=1;
          while ($fetch = mysqli_fetch_object($result)) {

              $resul_common = mysqli_query($con, "SELECT `id`,`unique_id` FROM `hr_common_holidays` WHERE `unique_id` = '$fetch->unique_id' AND status=1");
                $total_common_hld = mysqli_num_rows($resul_common);

                $resul_additional = mysqli_query($con, "SELECT `holiday_id` FROM `hr_addional_holidays` WHERE `unique_id` = '$fetch->unique_id' AND status=1 ");
                $total_additional_hld = mysqli_num_rows($resul_additional);
                
                  $slno       =  $i++;
                  $loc_name   =  $fetch->lname;
                  $year       =  $fetch->year;
                  $total_common_hld =$total_common_hld;
                  $total_additional_hld=$total_additional_hld;
                  $status     = "Approved";
                   
                                          ?>
                             <tr>
                                <td><?php echo $slno; ?></td>
                                <td><?php echo $loc_name; ?></td>
                                <td><?php echo  $year; ?></td>
                                <td><?php echo $total_common_hld; ?></td>
                                <td><?php echo $total_additional_hld; ?></td>
                                <td><?php echo $status;?></td>
                             </tr>
                                          
                          <?php } ?>
                  </tbody>
                </table>
            </div>
        </div>
    </div>


<?php
}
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
$mpdf->Output('Final_holiday.pdf', 'D'); 
exit;
?>

