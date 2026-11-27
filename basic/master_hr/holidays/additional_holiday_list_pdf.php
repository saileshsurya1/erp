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
                <h2 align="center">Additional Holiday list </h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                  <thead>
                     <tr>
                        <th class="sn">Slno</th>
                        <th class="invoicenum px-2">Location</th>
                        <th class="invoicenum px-2">YEAR</th>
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
                        // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
                        // exit();

                        if ($fromDate != '' && $toDate != '') {
                            $query .="  AND DATE(x.add_created_on) BETWEEN '$fromDate' AND '$toDate' "; 
                        }
                       if ($Processed_by != '') {
                            $query .="  AND x.add_created_by ='$Processed_by' ";  
                        }
                        if ($lname != '') {
                            $query .="  AND x.office ='$lname' ";
                        }
                        if ($loc_type != '') {
                            $query .="  AND x.year ='$loc_type' ";
                        }
                        if ($status != '') {
                            $query .= " AND x.`add_app_status` IN ($status) ";
                        }
                        if ($search_input_all != '') {
                            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                            $is_date = false;

                            foreach ($possible_formats as $format) {
                                $date = DateTime::createFromFormat($format, $search_input_all);
                                if ($date !== false) {
                                    $search_input_all1 = $date->format('Y-m-d');
                                    $query .= " AND DATE(x.add_created_on) = '" . $search_input_all1 . "'";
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
                                    $resul_additional = mysqli_query($con, "SELECT `holiday_id`  FROM `hr_addional_holidays` WHERE `holiday_id` = '$fetch->x_id' ");
                                    $total_additional_hld = mysqli_num_rows($resul_additional);

                                      $sessionid = $_SESSION['ERP_SESS_ID'];
                                      $stat = $fetch->add_app_status;
                                      $stage_no = $fetch->add_stage;
                                      $dt = $fetch->add_created_on;
                                      $datefomat = getdateformat($con); //D-M-Y
                                      $dts = date($datefomat, strtotime($dt));
                                      $table = "hr_additional_holidays_history";
                                      $fieldname = "lo_id";
                                      $refid = $fetch->x_id;
                                      $refcolmn = "app_status";
                                      $getfield = "stage_remark";
                                      $empid = $fetch->add_created_by;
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
                                              $data = statuswithother($con,'hr_additional_holidays_history','lo_id',$fetch->x_id, $stat, 'action_by');
                                          }


                                            if ($lo_type == 'pending'){
                                                $approver_values = explode(',', $approver_array[0]);
                                                if (in_array($sessionid, $approver_values) ) {
                   
                                          ?>
                                                 <tr>
                                                    <td><?php echo $i++; ?></td>
                                                    <td><?php echo $fetch->lname; ?></td>
                                                    <td><?php echo $fetch->year; ?></td>
                                                    <td><?php echo $total_additional_hld; ?></td>
                                                    <td><?php echo $fetch->fullname; ?></td>
                                                    <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                                    <td><?php echo $fetch->add_created_on;?></td>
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
                                                    <td><?php echo $total_additional_hld; ?></td>
                                                    <td><?php echo $fetch->fullname; ?></td>
                                                    <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                                    <td><?php echo $fetch->add_created_on;?></td>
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
$mpdf->Output('Holiday_location.pdf', 'D'); 
exit;
?>

