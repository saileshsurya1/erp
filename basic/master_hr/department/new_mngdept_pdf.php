<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

if(isset($_GET['query'])) {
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
        <h2 align="center">Department Details</h2>
         <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
            <thead>
               <tr>
                  <th class="sn">Slno</th>
                  <th class="invoicenum px-2">Processed By</th>
                  <th class="invoicenum px-2">Department Name</th>
                  <th class="text-center operations px-2">Status</th>
                  <th class="text-center operations px-2">Created On</th>
                  <th class="text-center operations px-2">Pending with</th>
                  <th class="text-center sorting">Action</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $created_by = $_SESSION['ERP_SESS_ID'];
                  $fromDate = $_GET["fromDate"];
                  $toDate = $_GET["toDate"];
                  $deptname = $_GET["deptname"];
                  $Processed_by = $_GET["Processed_by"];
                  $status = $_GET["status"];
                  $dept_type =$_GET["dept_type"];
                  $query =$_GET["query"];
                  $search_input_all=$_GET["search_input_all"];

                  
                  if ($fromDate != '' && $toDate != '') {
                      $query .="  AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' ";
                  } 
                  if ($Processed_by != '') {
                      $query .="  AND x.created_by ='$Processed_by' ";  
                  }
                  if ($deptname != '') {
                    $query .="  AND x.dept_name ='$deptname' ";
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
                          $query .= " AND (x.dept_name LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%' || z.fullname LIKE '%" . $search_input_all . "%')";
                      }
                }
                  $short_by =" ORDER BY x.id DESC";
                  $query .= $short_by;
                  $result = mysqli_query($con, $query);
                
                      $i=1;
                      $j=1;
                    $url = "master_hr/department/approval_mngdept.php?dept_type=pending";
                       $menuid = getMenuById($con, $url);
                          while ($fetch = mysqli_fetch_object($result)) {
                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            $stat = $fetch->app_status;
                            $stage_no = $fetch->stage;
                            $dt = $fetch->created_on;
                            $datefomat = getdateformat($con); //D-M-Y
                            $dts = date($datefomat, strtotime($dt));
                            $table = "hr_department_msg_dtls";
                            $fieldname = "dept_id";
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

                            //for status...
                             switch ($stat) {
                                  case 0:
                                  case 2:
                                      $status = 'Raised';
                                      $color = 'color:Orange';
                                      break;
                                  default:
                                      $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                      $color = 'color:green';
                              }

                            //for stage...
                             switch ($stat) {
                                  case 0:
                                  case 2:
                                      $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                      $color = 'color:Red';
                                      break;
                                  default:
                                      $data = statuswithother($con, 'hr_department_msg_dtls', 'dept_id', $fetch->id, $stat, 'action_by');
                                      $color = 'color:Green';
                              }


                            if ($dept_type == 'pending'){
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values) ) {
   
                          ?>
                                 <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <td><?php echo $fetch->dept_name; ?></td>
                                    <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                    <td><?php echo date('d-m-Y H:i:s', strtotime($fetch->created_on));?></td>
                                    <td><span style="<?php echo $color; ?>">
                                        <b><?php echo $data; ?></b></td>
                                    <td nowrap="">
                                      <a href="new_mngdept_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    </td>
                                 </tr>
                          <?php
                           } 
                         }else{?>
                                  <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $fetch->fullname; ?></td>
                                    <td><?php echo $fetch->dept_name; ?></td>
                                    <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                    <td><?php echo $fetch->created_on;?></td>
                                    <td><span style="<?php echo $color; ?>">
                                        <b><?php echo $data; ?></b></td>
                                    <td nowrap="">
                                      <a href="new_mngdept_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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
}
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); 
$stylesheet = '<style>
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
    
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Department_details.pdf', 'D'); 
exit;
?>


