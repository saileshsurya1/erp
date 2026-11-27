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
    $name =$_GET["name"];
    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">MANUAL PUNCHER'S REPORT of <?php echo $name ; ?></h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                  <thead>
                     <tr>
                        <th class=>S/N</th>
                        <th class="invoicenum">REQUEST DATE</th>
                        <th class="text-center rwqno">APPLIED FOR DATE</th>
                        <th class="text-center rwqno">TYPE</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                        $query =$_GET["query"];
                        $short_by = " ORDER BY pdate DESC";
                        $result = mysqli_query($con, $query . $short_by);
                        $i =1;
                        $b ="";
                        $a="";
                        while ($res = mysqli_fetch_object($result)) {
                         if ($res->in_status == '2'){
                            $raise_date=date('d-m-Y', strtotime($res->pdate));

                            if($res->in_status == '2' && $res->min_entry_time != '0000-00-00 00:00:00'){
                              $indttime = $res->min_entry_time;
                              $requestdt = date('d-m-Y', strtotime($indttime)); 
                            }else{ 
                              $requestdt = '0000-00-00 00:00:00'; 
                            }

                            if($res->in_status == '2'){
                               $b="IN"; $typ="in"; 
                            }else if($res->out_status == '2'){
                              $b="OUT"; $typ="out"; 
                            } 
                      ?>
                              <tr>
                               <td><?php echo $i;?></td>
                               <td><?php echo $raise_date; ?></td>
                               <td><?php echo $requestdt;?></td>
                               <td><?php echo $b; ?></td>
                            </tr>
                      <?php
                              $i++;
                          }

                          if ($res->out_status == '2'){
                            $raise_date=date('d-m-Y', strtotime($res->pdate));

                            if($res->out_status == '2' && $res->mout_entry_time != '0000-00-00 00:00:00'){
                              $outdttime = $res->mout_entry_time; 
                              $requestdt = date('d-m-Y', strtotime($outdttime)); 
                            }else{ 
                              $requestdt = '0000-00-00 00:00:00'; 
                            }

                            if($res->out_status == '2'){$b="OUT"; $typ="out"; }  
                      ?>   
                            <tr>
                               <td><?php echo $i;?></td>
                               <td><?php echo $raise_date; ?></td>
                               <td><?php echo $requestdt;?></td>
                               <td><?php echo $b; ?></td>
                            </tr>
                      <?php 
                              $i++;
                            }
                          //   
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
$mpdf->Output('Manual_punch_in_out_report.pdf', 'D'); 
exit;
?>

