<?php
ob_start(); // Start output buffering

require_once('../auth.php');
require_once('../config.php');
include_once('../workflownotif.php'); 
include_once('../approvalmatrixfunction.php');
include_once("../mpdf/mpdf/mpdf.php");

if(isset($_GET['lo_type'])) {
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
                  
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $created_by = $_SESSION['ERP_SESS_ID'];
                  $fromDate = $_GET["fromDate"];
                  $toDate = $_GET["toDate"];
                  $lname = $_GET["lname"];
                  $Processed_by = $_GET["Processed_by"];
                  $loc_type = $_GET["loc_type"];
                  $status = $_GET["status"];
                  $lo_type =$_GET["lo_type"];
                 

                  $wherecon = "";
                  if ($fromDate != '' && $toDate != '') {
                      $wherecon .="  AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' ";
                  } 
                  if ($Processed_by != '') {
                      $wherecon .="  AND x.created_by ='$Processed_by' ";  
                  }
                  if ($lname != '') {
                    $wherecon .="  AND x.lname ='$lname' ";
                  }
                  if ($loc_type != '') {
                      $wherecon .="  AND x.loc_type ='$loc_type' ";
                  }
                  if ($status != '') {
                      $wherecon .= " AND x.`app_status` IN ($status) ";
                  }

                  if($lo_type == 'all'){

                     $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id`".$wherecon." ORDER BY x.`id` DESC ");
                     
                   }elseif($lo_type == 'all_approve'){
                     $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id`AND x.`app_status` = '1'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'all_pending'){
                    $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` IN ( '0','2')".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'all_hold'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id`AND x.`app_status` = '4'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'all_recheck'){
                    $result = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '3'".$wherecon." ORDER BY x.`id` DESC ");
                   }elseif($lo_type == 'all_reject'){
                    $result = mysqli_query($con, "SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '6'".$wherecon." ORDER BY x.`id` DESC ");
                   }elseif($lo_type == 'user_all'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`created_by` = '$sessionid'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'user_approve'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id`AND x.`app_status` = '1' AND x.`created_by` = '$sessionid'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'user_pending'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` IN ( '0','2') AND x.`created_by` = '$sessionid'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'user_hold'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id`AND x.`app_status` = '4' AND x.`created_by` = '$sessionid'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'user_recheck'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '3' AND x.`created_by` = '$sessionid'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'user_reject'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` = '6' AND x.`created_by` = '$sessionid'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'pending'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname` FROM `hr_location` x, `mstr_emp` z WHERE x.`created_by` = z.`id` AND x.`app_status` IN ( '0','2')".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'Recheck'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname`, y.`action_by` FROM `hr_location` x JOIN `mstr_emp` z ON x.`created_by` = z.`id` JOIN (SELECT `lo_id`, MAX(`created_on`) AS max_created_on FROM `hr_location_history` GROUP BY `lo_id`) latest_y ON x.`id` = latest_y.`lo_id` JOIN `hr_location_history` y ON x.`id` = y.`lo_id` AND latest_y.`max_created_on` = y.`created_on` WHERE x.`app_status` = '3' AND y.`action_by` = '$sessionid'".$wherecon." ORDER BY x.`id` DESC ");

                   }elseif($lo_type == 'Hold'){
                      $result = mysqli_query($con,"SELECT x.*, z.`fullname`, y.`action_by` FROM `hr_location` x JOIN `mstr_emp` z ON x.`created_by` = z.`id` JOIN (SELECT `lo_id`, MAX(`created_on`) AS max_created_on FROM `hr_location_history` GROUP BY `lo_id`) latest_y ON x.`id` = latest_y.`lo_id` JOIN `hr_location_history` y ON x.`id` = y.`lo_id` AND latest_y.`max_created_on` = y.`created_on` WHERE x.`app_status` = '4' AND y.`action_by` = '$sessionid'".$wherecon." ORDER BY x.`id` DESC ");

                   }
                      $i=1;
                      $j=1;
                       $url = "master_hr/new_mngloc.php?lo_type=all";
                       $menuid = getMenuById($con, $url);
                          while ($fetch = mysqli_fetch_object($result)) {
                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            $stat = $fetch->app_status;
                            $stage_no = $fetch->stage;
                            $dt = $fetch->created_on;
                            $datefomat = getdateformat($con); //D-M-Y
                            $dts = date($datefomat, strtotime($dt));
                            $table = "hr_location_history";
                            $fieldname = "lo_id";
                            $refid = $fetch->id;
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

                            if ($lo_type == 'pending'){
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values) ) {
   
                          ?>
                                 <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <td><?php echo $fetch->lname; ?></td>
                                    <td><?php echo $fetch->loc_type; ?></td>
                                    <td>
                                          <?php
                                                
                                                if ($stat == '0') {
                                                    $status = 'Request Raised';
                                                    $color = 'color:Orange';
                                                } else {
                                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                    $color = 'color:green';
                                                }
                                              ?>
                                        <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td><?php echo $fetch->created_on;?></td>
                                    <td>
                                          <?php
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
                          <?php
                           } 
                         }else{?>
                                  <tr>
                                    <td><?php echo $j; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <td><?php echo $fetch->lname; ?></td>
                                    <td><?php echo $fetch->loc_type; ?></td>
                                    <td>
                                          <?php
                                                
                                                if ($stat == '0') {
                                                    $status = 'Request Raised';
                                                    $color = 'color:Orange';
                                                } else {
                                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                    $color = 'color:green';
                                                }
                                              ?>
                                        <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td><?php echo $fetch->created_on;?></td>
                                    <td>
                                          <?php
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

