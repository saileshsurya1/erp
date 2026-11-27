<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

if(isset($_GET['view_id'])) {
   $mpdf = new mPDF('c',    // mode - default ''
    'A4',    // format - A4 for portrait orientation
    0,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'P');  // P - portrait mode

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}'); 
    ob_start();
    $hldy_id = $_GET["view_id"]; 
    $unique_id = $_GET["unique_id"];
    // echo $hldy_id ."sdtg".$unique_id;exit();
    $sql = mysqli_query($con,"SELECT x.*,y.lname FROM hr_holidays x,hr_location y WHERE x.id ='$hldy_id' AND x.office=y.id");
    $fetch = mysqli_fetch_object($sql);
  ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Final Holiday list </h2>
            
                <label for="Year"><b>Year:</b></label>
                <h3><?php echo $fetch->year;?></h3>
            
                <label for="cmpny_nme"><b>Office:</b></label>
                <h3><?php echo $fetch->lname;?></h3>

                <h4 class="border-bottom fw-bolder">Common Holidays :</h4>
                <table class="table table-striped table-bordered table-hover">
                  <thead>
                     <tr>
                        <th class="invoicenum px-2">DATE</th>
                        <th class="invoicenum px-2">DAY</th>
                        <th class="invoicenum px-2">PROGRAM</th>
                     </tr>
                  </thead>
                  <tbody>
                      <?php
                        $sql_common = mysqli_query($con,"SELECT * FROM hr_common_holidays WHERE unique_id='$unique_id' AND status=1 ORDER BY dated");
                        while($fetch_common = mysqli_fetch_object($sql_common)){
                      ?>
                     <tr>
                        <?php
                          $dates = explode('-', $fetch_common->dated);
                          $fulldate = $dates[2].'-'.$dates[1].'-'.$dates[0];
                        ?>
                        <td><?php echo $fulldate;?></td>
                        <td><?php echo $fetch_common->day;?></td>
                        <td><?php echo $fetch_common->program;?></td>
                     </tr>
                     <?php } ?>
                  </tbody>
                </table>

                <h4 class="border-bottom fw-bolder">Additional Holidays :</h4>
                <table class="table table-striped table-bordered table-hover">
                  <thead>
                     <tr>
                        <th class="invoicenum px-2">DATE</th>
                        <th class="invoicenum px-2">DAY</th>
                        <th class="invoicenum px-2">PROGRAM</th>
                     </tr>
                  </thead>
                  <tbody>
                      <?php
                        $sql_add = mysqli_query($con,"SELECT * FROM hr_addional_holidays WHERE unique_id='$unique_id' AND status=1 ORDER BY dated");
                        while($fetch_add = mysqli_fetch_object($sql_add)){
                      ?>
                     <tr>
                        <?php
                          $dates = explode('-', $fetch_add->dated);
                          $fulldate = $dates[2].'-'.$dates[1].'-'.$dates[0];
                        ?>
                        <td><?php echo $fulldate;?></td>
                        <td><?php echo $fetch_add->day;?></td>
                        <td><?php echo $fetch_add->program;?></td>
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
        // width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px; /* Add margin to separate tables */
    }
    th, td {
        // width: 100%;
        border: 1px solid black;
        text-align: left;
        padding: 8px; /* Add padding for better spacing */
    }
    th {
        background-color: #bce8f1;
    }
    h4, h2 {
        text-decoration: underline;
    }
    h3{
      color:#2e6da4;
    }
</style>';



$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output("Holidays_for_{$fetch->lname}_{$fetch->year}.pdf", 'D');

exit;
?>

