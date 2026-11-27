<?php
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
if(isset($_GET['tabValue'])) {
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

$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
    <h4 colspan="7" align="center">Bill Discounting Report</h4>
</div>');
$mpdf->setFooter('{PAGENO}'); 
ob_start();
?> 
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="10" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr bgcolor="#bce8f1;">
                         <th class="text-center" id="id">Sl No.</th>
                        <th class="text-center" id="financer_id">Financer</th>
                        <th class="text-center" id="orgnz_id">Organisation</th>
                        <th class="text-center" id="total_limit">Total Limit</th>
                        <th class="text-center" id="limit_used">Limit Used</th>
                        <th class="text-center" id="limit_process">Limit Process</th>
                        <th class="text-center" id="limit_available">Limit Available</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sl=1;
                    $tabId = $_GET["tabValue"];
                    $query = $_GET['query'];
                    $search_input_all = $_GET['search_input_all'];
                    $sortby =  " GROUP BY y.companynm ORDER BY x.`id` DESC";
                    $wherecon = "";
                    if ($_GET["organisation"] == '') {
                        $wherecon .="";
                    }else{
                        $wherecon .=" AND x.organ_id = '".$_GET["organisation"]."' ";
                    }
                    if ($_GET["financer"] == '') {
                        $wherecon .="";
                    }else{
                        $wherecon .=" AND x.finacer_id = '".$_GET["financer"]."' ";
                    }
                    
                    if ($search_input_all != '') {
                            $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                            $is_date = false;
                            foreach ($possible_formats as $format) {
                                $date = DateTime::createFromFormat($format, $search_input_all);
                                if ($date !== false && !array_sum($date::getLastErrors())) {
                                    $search_input_all1 = $date->format('Y-m-d');
                                    $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                                    $is_date = true;
                                    // break;
                                }
                            }
                            if (!$is_date) {
                                $query .= " AND (c.organisation LIKE '%" . $search_input_all . "%' OR y.companynm LIKE '%" . $search_input_all . "%')";
                            }
                        }

                        $query.= $wherecon;
                        $query.=$sortby;
                        $result =mysqli_query($con,$query);
                                       
                        while ($fetch = mysqli_fetch_object($result)) {
                           //total limit
                            $financer_id = mysqli_real_escape_string($con, $fetch->finacer_id);
                            $organ_id = mysqli_real_escape_string($con, $fetch->organ_id);
                            $limit_qry = mysqli_query($con, "SELECT total_amount FROM fin_rxil_financer WHERE financer_id = '$financer_id' AND orgnz_id='$organ_id' AND status = 1");

                            if ($limit_qry) {
                                $limit_qry_row = mysqli_fetch_object($limit_qry);
                                $totallimit_qry = $limit_qry_row->total_amount ? $limit_qry_row->total_amount : 0.00;
                            } else {
                                $totallimit_qry = 0.00;
                            } 
                            //limit used
                            $limit_used_qry = mysqli_query($con, "SELECT SUM(request_amount) AS limit_used FROM fin_rxil_discounting WHERE finacer_id = $fetch->finacer_id AND status = 1");
                            $limit_used_row = mysqli_fetch_object($limit_used_qry);
                            $totalLimit_used = $limit_used_row->limit_used ? $limit_used_row->limit_used : 0.00;
                            //limit process
                            $limit_process_qry = mysqli_query($con, "SELECT SUM(request_amount) AS limit_process FROM fin_rxil_discounting WHERE finacer_id = $fetch->finacer_id AND status IN (0, 2)");
                            $limit_process_row = mysqli_fetch_object($limit_process_qry);
                            $totalLimit_process = $limit_process_row->limit_process ? $limit_process_row->limit_process : 0.00;

                            $limit_available = $totallimit_qry - ($totalLimit_used + $totalLimit_process);  
                            ?>
                        <tr>
                             <td><?php echo $sl++; ?></td>
                             <td><?php echo $fetch->companynm; ?></td>
                             <td><?php echo $fetch->organisation; ?></td>
                             <td><?php echo number_format($totallimit_qry,2); ?></td>
                             <td><?php echo number_format($totalLimit_used,2); ?></td>
                             <td><?php echo number_format($totalLimit_process,2); ?></td>
                             <td><?php echo number_format($limit_available, 2); ?></td>
                        </tr>
                        <?php $i++; } ?> 
                   </tbody>
                </table>
            </div>
         </div>
      </div>
   </div>               
<?php
}
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
$stylesheet = '<style>.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}</style>';
$mpdf->WriteHTML($stylesheet,1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Bill Discounting Report.pdf', 'D'); 
exit;
?>