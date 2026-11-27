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
                <h2 align="center">Loan Apply Pdf List</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th class="sorting">SL.NO</th>
                            <th class="text-center sorting">REQUEST ID</th>
                            <th class="text-center sorting">NAME</th>
                            <th class="text-center sorting">DOJ</th>
                            <th class="text-center sorting">ORGANISATION</th>
                            <th class="text-center sorting">DEPARTMENT</th>
                            <th class="text-center sorting">LOCATION</th>   
                            <th class="text-center sorting">SALARY</th>
                            <th class="text-center sorting">REQUESTED AMOUNT</th>
                            <th class="text-center sorting">APPROVED AMOUNT</th>
                            <th class="text-center sorting">STATUS</th>
                            <th class="text-center sorting">CREATED ON</th>
                            <th class="text-center sorting">STAGE</th>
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
                        $query =$_GET["query"];
                        $search_input_all=$_GET["search_input_all"];
                        $d_name =$_GET["d_name"];
                        $o_name =$_GET["o_name"];
                        $lo_type =$_GET["lo_type"];
                          // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
                          // exit();

                        if ($fromDate != '' && $toDate != '') {
                            $query .="  AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' "; 
                        }
                       if ($Processed_by != '') {
                            $query .="  AND x.fullname_id ='$Processed_by' ";  
                        }
                        if ($lname != '') {
                            $query .="  AND x.location_id ='$lname' ";
                        }
                        if ($loc_type != '') {
                            $query .="  AND x.req_id ='$loc_type' ";
                        }
                        if ($status != '') {
                            $query .= " AND x.`app_status` IN ($status) ";
                        }
                        if ($d_name != '') {
                            $query .= " AND x.department_id ='$d_name' ";
                        }
                        if ($o_name != '') {
                            $query .= " AND x.org_id ='$o_name' ";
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
                                $query .= " AND (x.req_id LIKE '%" . $search_input_all . "%' || l.lname LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%'|| y.`fullname` LIKE '%" . $search_input_all . "%' || dept_name LIKE '%" . $search_input_all . "%' || organisation LIKE '%" . $search_input_all . "%')";
                            }
                        }

                          $short_by =" ORDER BY x.id DESC";
                          $query .= $short_by;
                          $result = mysqli_query($con, $query);
                              $i=1;
                              $j=1;
                               $url = "hr/loan_advance/loan_listing_approve_user.php?lo_type=pending";
                               $menuid = getMenuById($con, $url);
                              while ($fetch = mysqli_fetch_object($result)) {
                                 $req_id = $fetch->req_id;
                                 $approvedamount_query = mysqli_query($con, "SELECT `approved_amount` FROM `hr_advanceloan_cheque_details` WHERE req_id = '$req_id'");
                                  $appamountfetch = mysqli_fetch_object($approvedamount_query);

                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    $stat = $fetch->app_status;
                                    $stage_no = $fetch->stage;
                                    $dt = $fetch->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    $table = "hr_advanceloan_request_history";
                                    $fieldname = "lo_id";
                                    $refid = $fetch->id;
                                    $refcolmn = "app_status";
                                    $getfield = "stage_remark";
                                    $empid = $fetch->fullname_id;
                                    $deptid = getdeptid($con, $empid);
                                    $approver_array = array();
                                    $project_id = '';
                                    $subproj_id = '';
                                    $request_amount ='';
                                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                    $approver_array[] = $employeeid;

                                    //for stage...
                                      switch ($stat) {
                                        case 0:
                                        case 2:
                                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                            break;
                                        default:
                                            $data = statuswithother($con, 'hr_advanceloan_request_history', 'lo_id', $fetch->id, $stat, 'action_by');
                                            break;
                                      }

                                    //for status...//for status color...//for stage color...  

                                      $st_style = '';
                                      $stg_cl = '';
                                      switch ($stat) {
                                        case '0':
                                          $status = 'Raised';
                                          $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                          $stg_cl .= 'color:#cf8e09';
                                            break;
                                        case '6':
                                          $status = 'Reject';
                                          $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                          $stg_cl .= 'color:#ed063ed6';
                                            break;
                                        case '3':
                                          $status = 'Recheck';
                                          $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                          $stg_cl .= 'color:#a74402';
                                            break;
                                        case '4':
                                          $status = 'Hold';
                                          $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                                          $stg_cl .= 'color:#696cff';
                                            break;
                                        case '1':
                                          $status = 'Final Stage';
                                          $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                          $stg_cl .= 'color:#419f0f';
                                            break;
                                        default:
                                          $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                          $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                                          $stg_cl .= 'color:#696cff';
                                      }
                                    
                                    //for data fetching...
                                          $ref=$fetch->req_id;
                                          $created_by = $fetch->fullname;
                                          $doj=date('d-m-Y', strtotime($fetch->doj));
                                          $loc_name = $fetch->lname;
                                          $organisation =$fetch->organisation;
                                          $dept_name =$fetch->dept_name;
                                          $salary =$fetch->salary;
                                          $l_amount =$fetch->l_amount;
                                            if ($appamountfetch->approved_amount =='') {
                                              $ap_amount =0;
                                            } else {
                                              $ap_amount =$appamountfetch->approved_amount;
                                            }
                                          $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                                          $sessionid = $_SESSION['ERP_SESS_ID'];

                                  if ($lo_type == 'pending'){
                                    $approver_values = explode(',', $approver_array[0]);
                                    if (in_array($sessionid, $approver_values) ) {
         
                                ?>
                                       <tr>
                                          <td><?php echo $i++; ?></td>
                                          <td><?php echo $ref; ?></td>
                                          <td><?php echo $created_by; ?></td>
                                          <td><?php echo $doj; ?></td>
                                          <td><?php echo $organisation; ?></td>
                                          <td><?php echo $dept_name; ?></td>
                                          <td><?php echo $loc_name; ?></td>
                                          <td><?php echo $salary; ?></td>
                                          <td><?php echo $l_amount; ?></td>
                                          <td><?php echo $ap_amount; ?></td>
                                          <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                          <td><?php echo $fetch->created_on;?></td>
                                          <td><span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></td>
                                       </tr>
                                <?php
                                 } 
                               }else{?>
                                        <tr>
                                          <td><?php echo $i++; ?></td>
                                          <td><?php echo $ref; ?></td>
                                          <td><?php echo $created_by; ?></td>
                                          <td><?php echo $doj; ?></td>
                                          <td><?php echo $organisation; ?></td>
                                          <td><?php echo $dept_name; ?></td>
                                          <td><?php echo $loc_name; ?></td>
                                          <td><?php echo $salary; ?></td>
                                          <td><?php echo $l_amount; ?></td>
                                          <td><?php echo $ap_amount; ?></td>
                                          <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                          <td><?php echo $fetch->created_on;?></td>
                                          <td><span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></td>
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
$mpdf->Output('loan_apply.pdf', 'D'); 
exit;
?>
