<?php
ob_start(); // Start output buffering

require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php'); 
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

if(isset($_GET['lo_type'])) {
  $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
  $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="9" align="center">Location Details PDF</h2>
    </div>');
  $mpdf->setFooter('{PAGENO}');

  ob_start(); // Start output buffering for HTML content
?>
<div id="page_print">
   <div id="print_header"></div>
   <div id="print_body">
      <div class="full_page">
         <table border="1" cellpadding="9" cellspacing="9" style="border-collapse: collapse;font-family: Arial;">
            <thead>
               <tr>
                  <th class="sn">Slno</th>
                  <th class="invoicenum px-2">Location</th>
                  <th class="invoicenum px-2">YEAR</th>
                  <th class="invoicenum px-2">No.of common days</th>
                  <th class="invoicenum px-2">No.of additional days</th>
                  <th class="invoicenum px-2">Processed By</th>
                  <th class="text-center operations px-2">Status</th>
                  <th class="text-center operations px-2">Created On</th>
                  <th class="text-center operations px-2">Stage</th>
                  <th class="text-center sorting">Action</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $created_by = $_SESSION['ERP_SESS_ID'];
                  $fromDate = $_GET["fromDate"];
                  $toDate = $_GET["toDate"];
                  $lname = $_GET["lname"]; 
                  $Processed_by = $_GET["Processed_by"];
                  $loc_type = $_GET["loc_type"];
                  $status = $_GET["status"];
                  $lo_type =$_GET["lo_type"];
                  $query =$_GET["query"];
                  $search_input_all=$_GET["search_input_all"];

                  
                   if ($fromDate != '' && $toDate != '') {
                        $query .="  AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' "; 
                    }
                   if ($Processed_by != '') {
                        $query .="  AND x.created_by ='$Processed_by' ";  
                    }
                    if ($lname != '') {
                        $query .="  AND x.office ='$lname' ";
                    }
                    if ($loc_type != '') {
                        $query .="  AND x.year ='$loc_type' ";
                    }
                    if ($status != '') {
                        $query .= " AND x.`app_status` IN ($status) ";
                    }
                    if ($search_input_all != '') {
                        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                        $is_date = false;

                        foreach ($possible_formats as $format) {
                            $date = DateTime::createFromFormat($format, $search_input_all);
                            if ($date !== false) {
                                $search_input_all1 = $date->format('Y-m-d');
                                $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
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
              $j=1;
              $url = "master_hr/holidays/holiday_master_all.php";
              $menuid = getMenuById($con, $url);
            while ($fetch = mysqli_fetch_object($result)) {
                $resul_common = mysqli_query($con, "SELECT `id`,`unique_id` FROM `hr_common_holidays` WHERE `unique_id` = '$fetch->unique_id' ");
                $total_common_hld = mysqli_num_rows($resul_common);

                $resul_additional = mysqli_query($con, "SELECT `holiday_id`  FROM `hr_addional_holidays` WHERE `holiday_id` = '$fetch->x_id' ");
                $total_additional_hld = mysqli_num_rows($resul_additional);

                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $stat = $fetch->app_status;
                  $stage_no = $fetch->stage;
                  $dt = $fetch->created_on;
                  $datefomat = getdateformat($con); //D-M-Y
                  $dts = date($datefomat, strtotime($dt));
                  $table = "hr_holidays_history";
                  $fieldname = "lo_id";
                  $refid = $fetch->x_id;
                  $refcolmn = "app_status";
                  $getfield = "stage_remark";
                  $empid = $fetch->created_by;
                  $deptid = getdeptid($con, $empid);
                  $approver_array = array();
                  $project_id = '';
                  $subproj_id = '';
                  $request_amount ='';
                  $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                  $approver_array[] = $employeeid;
                  //for status...                            
                    if ($stat == '0') {
                        $status = 'Raised';
                    } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    }
                  //for stage...
                     if ($stat == 0 || $stat == 2) {
                          $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                         
                      } else {
                          $data = statuswithother($con,'hr_holidays_history','lo_id',$fetch->x_id, $stat, 'action_by');
                      }


                            if ($lo_type == 'pending'){
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values) ) {
   
                          ?>
                                 <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->lname; ?></td>
                                    <td><?php echo $fetch->year; ?></td>
                                    <td><?php echo $total_common_hld; ?></td>
                                    <td><?php echo $total_additional_hld; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                    <td><?php echo $fetch->created_on;?></td>
                                    <td><span style="<?php echo $color; ?>">
                                        <b><?php echo $data; ?></b></td>
                                    <td nowrap="">
                                      <a href="new_mngloc_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    </td>
                                 </tr>
                          <?php
                           } 
                         }else{?>
                                  <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->lname; ?></td>
                                    <td><?php echo $fetch->year; ?></td>
                                    <td><?php echo $total_common_hld; ?></td>
                                    <td><?php echo $total_additional_hld; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                    <td><?php echo $fetch->created_on;?></td>
                                    <td><span style="<?php echo $color; ?>">
                                        <b><?php echo $data; ?></b></td>
                                    <td nowrap="">
                                      <a href="new_mngloc_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    </td>
                                 </tr>
               <?php
               } $j++; } ?>
            </tbody>
         </table>
      </div>
   </div>
</div>


<?php
  $content = ob_get_contents(); // Get the buffered HTML content
  ob_end_clean(); // Clean (erase) the output buffer

 $customCss = '
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
    .table td, .table th {
        font-size: 11px;
    }
    .bordn {
        border-bottom: none;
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

