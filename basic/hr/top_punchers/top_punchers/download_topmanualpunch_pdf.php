<?php 
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php'); 
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

if(isset($_GET['query'])) {
  $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
  $mpdf->SetHTMLHeader('
    <h2 align="center">Top punchers Details</h2>');
  $mpdf->setFooter('{PAGENO}');

  ob_start(); // Start output buffering for HTML content
?>
    <div id="page_print">
       <div id="print_header"></div>
       <div id="print_body">
          <div class="full_page">
                <table border="1" cellpadding="16" cellspacing="16" style="border-collapse: collapse; font-family: Arial;">
                  <thead>
                    <tr>
                      <th id="id" class="sorting">SL NO</th>
                      <th id="year" class="text-center sorting">MONTH/YEAR</th>
                      <th id="name" class="text-center sorting">NAME</th>
                      <th id="dep" class="text-center sorting">DEPARTMENT</th>
                      <th id="d_h" class="text-center sorting">DEPARTMENT HEAD</th>
                      <th id="in_time" class="text-center sorting">NO OF IN TIMES</th>
                      <th id="ot_time" class="text-center sorting">NO OF OUT TIMES</th>
                      <th id="all_time" class="text-center sorting">NO OF TIMES</th>
                    </tr>
                  </thead>
                  <tbody>
                     <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $year = $_GET["year"];
                        $month = $_GET["month"];
                        $emp_name = $_GET["emp_name"]; 
                        $dept_head = $_GET["dept_head"];
                        $dept =$_GET["dept"];
                        $search_input_all=$_GET["search_input_all"];
                        $query =$_GET["query"];

                          // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
                          // exit();

                          if($month!='') {
                          $query .= " AND MONTH(x.pdate)='".$month."' ";
                          } 
                          if($year!='') {
                          $query .="  AND YEAR(x.pdate)='".$year."' ";
                          } 
                          if($emp_name!='') {
                          $query .= " AND x.`mstr_emp_id`='".$emp_name."'";
                          } 
                          if($dept!='') {
                              $query .= " AND x.`dept`='".$dept."'";
                          }
                          if($dept_head!='') {
                              $query .= " AND k.`dept_head`='".$dept_head."'";
                          }

                          if ($search_input_all !== '') {
                            $query .= " AND (y.fullname LIKE '%" . $search_input_all . "%' OR dept_name LIKE '%" . $search_input_all . "%' OR d.`fullname` LIKE '%" . $search_input_all . "%')";
                          }
                        $query .= " GROUP BY y.fullname) as a ORDER BY (a.outmecunt + a.intmecunt) DESC";
                        $result = mysqli_query($con, $query);
                            $i=1;
                            $sumf=""; 
                        while ($fetch = mysqli_fetch_object($result)) {
                          $sumf = $fetch->intmecunt + $fetch->outmecunt;

                          $pdate = $fetch->pdate;
                          $intmecunt = $fetch->intmecunt;
                          $outmecunt = $fetch->outmecunt;
                          $requestmnthyr = date('F-Y',strtotime($pdate));

                          $emp_name = $fetch->fullname;
                          $dep =  $fetch->dept_name;
                          $dh_name =  $fetch->dh_name;

                                ?>
                          <tr>
                              <td><?php echo $i++; ?></td>
                              <td><?php echo $requestmnthyr; ?></td>
                              <td><?php echo $emp_name; ?></td>
                              <td><?php echo $dep; ?></td>
                              <td><?php echo $dh_name; ?></td>
                              <td><?php echo $intmecunt; ?></td>
                              <td><?php echo $outmecunt; ?></td>
                              <td><?php echo $sumf; ?></td>
                          </tr>
                          <?php } ?>
                  </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
  $content = ob_get_contents(); // Get the buffered HTML content
  ob_end_clean(); // Clean (erase) the output buffer

  $customCss = '
    .table td, .table th {
        font-size: 11px;
    }
    .bordn{
        border-bottom:none;
    }
  ';

  $mpdf->WriteHTML($customCss, 1);
  $mpdf->WriteHTML($content, 2);

  // Output the PDF as a blob and get the blob content
  $pdfBlob = $mpdf->Output('', 'D');

  // Generate a unique name for the PDF file
  $pdfFileName = "top_punchers_pdf.pdf";

  // Clean output buffer before sending headers
  ob_clean();

  // Send the appropriate headers for PDF download
  header("Content-Type: application/pdf");
  header("Content-Disposition: inline; filename={$pdfFileName}");

  // Output the PDF blob content
  echo $pdfBlob;
}
?>
