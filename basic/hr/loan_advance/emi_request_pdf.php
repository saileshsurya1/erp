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
                <h2 align="center">Loan Statement Pdf List</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th id="id" class="text-center ">SL.NO</th>
                            <th id="r_no" class="text-center ">LOAN DATE</th> 
                            <th id="r_a" class="text-center ">YEAR</th>
                            <th id="sta" class="text-center ">MONTH</th>
                            <th id="C_on" class="text-center ">AMOUNT</th>
                        </tr>
                    </thead>
                     <tbody>
                     <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $created_by = $_SESSION['ERP_SESS_ID'];
                        $fromDate = $_GET["fromDate"];
                        $toDate = $_GET["toDate"];
                        $query =$_GET["query"];
                        $year =$_GET["year"];
                        $month =$_GET["month"];
                       
                        if ($fromDate != '' && $toDate != '') {
                            $query .="  AND DATE(update_on) BETWEEN '$fromDate' AND '$toDate' "; 
                        }
                        if ($month != '') {
                            $query .="  AND RIGHT(my_details, 2) ='$month' ";
                        }
                       
                        if ($year != '') {
                            $query .= " AND LEFT(my_details, 4) = '$year' ";
                        }
                        
                        $short_by =" GROUP BY my_details ORDER BY update_on DESC";
                        $query .= $short_by;
                        // echo $query;exit();
                        $result = mysqli_query($con, $query);
                            $i=1;    
                            while ($fetch = mysqli_fetch_object($result)) {
                              $slno=$i++;
                              $loan_date=date('d-m-Y H:i:s', strtotime($fetch->update_on));
                              $year=date('Y', strtotime($fetch->my_details));
                              $months=date('F', strtotime($fetch->my_details));
                              $amount = $fetch->amount;

                                ?>
                                       <tr>
                                          <td><?php echo $slno; ?></td>
                                          <td><?php echo $loan_date; ?></td>
                                          <td><?php echo $year; ?></td>
                                          <td><?php echo $months; ?></td>
                                          <td><?php echo $amount; ?></td>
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
$mpdf->Output('loan_statement.pdf', 'D'); 
exit;
?>
