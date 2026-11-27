<?php 
ob_start(); // Start output buffering

require_once('../auth.php');
require_once('../config.php');
include_once('../workflownotif.php'); 
include_once('../approvalmatrixfunction.php');
include_once("../mpdf/mpdf/mpdf.php");

if(isset($_GET['tabValue'])) {
  $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
  $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="7" align="center">Location Details PDF</h2>
    </div>');
  $mpdf->setFooter('{PAGENO}');

  ob_start(); // Start output buffering for HTML content
?>
<div id="page_print">
   <div id="print_header"></div>
   <div id="print_body">
      <div class="full_page">
         <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
            <thead>
               <tr>
                  <th class="sn">Slno</th>
                  <th class="invoicenum px-2">Processed By</th>
                  <th class="invoicenum px-2">Location Name</th>
                  <th class="invoicenum px-2">Location Type</th>
                  <th class="text-center operations px-2">Status</th>
                  <th class="text-center operations px-2">Created On</th>
                  <th class="text-center operations px-2">Stage</th>
                  <th class="text-center sorting">Action</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  $i=1;
                  $created_by = $_SESSION['ERP_SESS_ID'];
                  $tabId = $_GET["tabValue"];
                  $colname = $_GET["colname"];
                  $fromDate = $_GET["fromDate"];
                  $toDate = $_GET["toDate"];
                  $search = $_GET["search"];

                  $wherecon = "";

                  if ($fromDate != '' && $toDate != '') {

                      $wherecon .="  AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' ";
                  }

                  if ($colname =="date" && $search !='') {

                      $wherecon .="  AND Date(x.created_on) ='$search' ";
                  }
                
                  if ($colname =="employee" && $search !='') {

                      $wherecon .="  AND x.created_by ='$search' ";
                  }

                  if ($colname =="lname" && $search !='') {

                      $wherecon .="  AND x.lname ='$search' ";
                  }

                  if ($colname =="ltype" && $search !='') {

                      $wherecon .="  AND x.loc_type ='$search' ";
                  }
                  
                  if($tabId == '1'){

                     $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`status` = '1'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($tabId == '2'){
                     $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '1'".$wherecon." ORDER BY x.`id` DESC");

                   }elseif($tabId == '3'){
                    $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '6'".$wherecon." ORDER BY x.`id` DESC");

                   }elseif($tabId == '4'){

                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           $url = 'master_hr/new_mngloc.php';
                           $menuid = getMenuById($con,$url);
                           $totl = gettotal_pendingcount($con,'hr_location','app_status','stage',$menuid,'','created_by','hr_location_history');
                          
                           if($totl[0]>0) {
                            $peding_stg = "x.`stage`= '$totl[1]' AND (x.`app_status`= '0' OR x.`app_status`= '2')";

                      $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND ".$peding_stg."".$wherecon." ORDER BY x.`id` DESC");
                                                                  
                                                                  
                             }

                   }elseif($tabId == '5'){
                    $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '3'".$wherecon." ORDER BY x.`id` DESC");
                   }elseif($tabId == '6'){
                    $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '4'".$wherecon." ORDER BY x.`id` DESC");
                   }
                  
                      $i=1;
                          while ($fetch = mysqli_fetch_object($result)) {
   
                  ?>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $fetch->fullname; ?></td>
                  <td><?php echo $fetch->lname; ?></td>
                  <td><?php echo $fetch->loc_type; ?></td>
                  <td>
                        <?php
                              $stage_no = $fetch->stage;
                              $stat = $fetch->app_status;
                              $url = 'master_hr/new_mngloc.php';
                              $menuid = getMenuById($con, $url);
                              $table_name = "hr_location_history";
                              $fieldname = "lo_id";
                              $refid = $fetch->id;
                              $refcolmn = "app_status";
                              $getfield = "stage_remark";
                              if ($stat == '0') {
                                  $status = 'Request Raised';
                                  $color = 'color:Orange';
                              } else {
                                  $status = getstatus($con, $table_name, $fieldname, $refid, $getfield, $refcolmn);
                                  $color = 'color:green';
                              }
                            ?>
                            <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                  </td>
                  <td><?php echo $fetch->created_on;?></td>
                  <td>
                        <?php
                            $empid = $fetch->created_by;
                            $url = "master_hr/new_mngloc.php";
                            $menuid = getMenuById($con, $url);
                            $deptid = getdeptid($con, $empid);
                            $stage_no = $fetch->stage;
                            $stat = $fetch->app_status;
                            if ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                $color = 'color:Red';
                            } else {
                                $data = statuswithother($con, 'hr_location_history', 'lo_id', $fetch->id, $stat, 'action_by');
                                $color = 'color:Green';
                            }
                      ?>
                   <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                     </td>
                     <td nowrap=""> 

                          <a href="new_mngloc_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                    </td>
               </tr>
               <?php $i++; } ?>
               <?php // Error Message For Record Not Found.
                  if(isset($Error_message))
                    {
                  echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
                    }
                  ?>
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
  $pdfBlob = $mpdf->Output('', 'S');

  // Generate a unique name for the PDF file
  $pdfFileName = "Location_details.pdf";

  // Clean output buffer before sending headers
  ob_clean();

  // Send the appropriate headers for PDF download
  header("Content-Type: application/pdf");
  header("Content-Disposition: inline; filename={$pdfFileName}");

  // Output the PDF blob content
  echo $pdfBlob;

  // Display JavaScript to open the PDF in a new tab
  echo '<script type="text/javascript">
            var blob = new Blob([new Uint8Array(' . json_encode($pdfBlob) . ')], { type: "application/pdf" });
            var link = document.createElement("a");
            link.href = window.URL.createObjectURL(blob);
            link.target = "_blank";
            link.click();
        </script>';
}
?>

