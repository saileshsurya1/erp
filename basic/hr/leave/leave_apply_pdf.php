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
                <h2 align="center">Leave Apply Pdf List</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th class="sorting">SL.NO</th>
                            <th class="text-center sorting">NAME</th>
                            <th class="text-center sorting">LOCATION</th>
                            <th class="text-center sorting">LOCATION TYPE</th>
                            <th class="text-center sorting">DEPARTMENT</th>
                            <th class="text-center sorting">ORGANISATION</th>
                            <th class="text-center sorting">REPORTING PERSON</th>
                            <th class="text-center sorting">REQUEST NO</th>
                            <th class="text-center sorting">START DATE</th>
                            <th class="text-center sorting">END DATE</th>
                            <th class="text-center sorting">NO. OF LV DURATION</th>
                            <th class="text-center sorting">NO. OF APPLY LV</th>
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
                        $lo_type =$_GET["lo_type"];
                        $query =$_GET["query"];
                        $search_input_all=$_GET["search_input_all"];
                        $d_name =$_GET["d_name"];
                        $o_name =$_GET["o_name"];
                        $l_type =$_GET["l_type"];
                        $rp_name =$_GET["rp_name"];
                          // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
                          // exit();

                        if ($fromDate != '' && $toDate != '') {
                            $query .="  AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' "; 
                        }
                       if ($Processed_by != '') {
                            $query .="  AND x.created_by ='$Processed_by' ";  
                        }
                        if ($lname != '') {
                            $query .="  AND x.location ='$lname' ";
                        }
                        if ($loc_type != '') {
                            $query .="  AND x.req_no ='$loc_type' ";
                        }
                        if ($status != '') {
                            $query .= " AND x.`app_status` IN ($status) ";
                        }
                        if ($d_name != '') {
                            $query .= " AND d.id ='$d_name' ";
                        }
                        if ($o_name != '') {
                            $query .= " AND o.id ='$o_name' ";
                        }
                        if ($l_type != '') {
                            $query .= " AND x.type ='$l_type' ";
                        }
                        if ($rp_name != '') {
                            $query .= " AND r.reporting_person ='$rp_name' ";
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
                                $query .= " AND (x.req_no LIKE '%" . $search_input_all . "%' OR x.id LIKE '%" . $search_input_all . "%' OR y.lname LIKE '%" . $search_input_all . "%' OR z.`fullname` LIKE '%" . $search_input_all . "%' OR x.lv_duration LIKE '%" . $search_input_all . "%' OR x.t_lv_apply LIKE '%" . $search_input_all . "%' OR x.type LIKE '%" . $search_input_all . "%' OR m.`fullname` LIKE '%" . $search_input_all . "%' OR organisation LIKE '%" . $search_input_all . "%' OR dept_name LIKE '%" . $search_input_all . "%' )";
                            }
                        }

                          $short_by =" ORDER BY x.id DESC";
                          $query .= $short_by;
                          $result = mysqli_query($con, $query);
                              $i=1;
                              $j=1;
                               $url = "hr/leave/leave_apply_list_all.php";
                               $menuid = getMenuById($con, $url);
                              while ($fetch = mysqli_fetch_object($result)) {
                                  $eid=$fetch->name;
                                  $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,z.dept_name, k.lname, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid'");
                                  $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
                                  $dhead = $fetch->dept_head;
                                  $deph_name=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$dhead'");
                                  $deph_namers=mysqli_fetch_object($deph_name);

                                  $sessionid = $_SESSION['ERP_SESS_ID'];
                                  $stat = $fetch->first_approve_status;
                                  $stage_no = $fetch->stage;
                                  $dt = $fetch->created_on;
                                  $datefomat = getdateformat($con); //D-M-Y
                                  $dts = date($datefomat, strtotime($dt));
                                  $table = "hr_leave_app_history";
                                  $fieldname = "lv_id";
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
                                  
                                      //for stage...
                                        switch ($stat) {
                                          case 0:
                                          case 2:
                                              $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                            break;
                                          case 7:
                                          $data = "Self canceled by $fetch->c_name";
                                            break;
                                          default:
                                              $data = statuswithother($con, 'hr_leave_app_history', 'lv_id', $fetch->x_id, $stat, 'action_by');
                                              break;
                                        }
                                        //for status...//for status color...//for stage color...  
                                        switch ($stat) {
                                          case '0':
                                            $status = 'Raised';
                                              break;
                                          case '6':
                                            $status = 'Reject';
                                              break;
                                          case '3':
                                            $status = 'Recheck';
                                              break;
                                          case '4':
                                            $status = 'Hold';
                                              break;
                                          case '1':
                                            $status = 'Final Stage';
                                              break;
                                          case '7':
                                            $status = 'Self Cancel';
                                              break;
                                          default:
                                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                        }
                                        $loc_type = $fetch->type;
                                        $dept = $fetch->dept_name;
                                        $org = $fetch->organisation;
                                        $rep = $fetch->r_name;

                                  if ($lo_type == 'pending'){
                                    $approver_values = explode(',', $approver_array[0]);
                                    if (in_array($sessionid, $approver_values) ) {
         
                                ?>
                                       <tr>
                                          <td><?php echo $i++; ?></td>
                                          <td><?php echo $fetch->c_name; ?></td>
                                          <td><?php echo $fetch->lname; ?></td>
                                          <td><?php echo $loc_type; ?></td>
                                          <td><?php echo $dept; ?></td>
                                          <td><?php echo $org; ?></td>
                                          <td><?php echo $rep; ?></td>
                                          <td><?php echo $fetch->req_no; ?></td>
                                          <td><?php echo date('d-m-Y', strtotime($fetch->from_date)); ?></td>
                                          <td><?php echo date('d-m-Y', strtotime($fetch->to_date)); ?></td>
                                          <td><?php echo $fetch->lv_duration; ?></td>
                                          <td><?php echo $fetch->t_lv_apply; ?></td>
                                          <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                          <td><?php echo $fetch->created_on;?></td>
                                          <td><span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></td>
                                       </tr>
                                <?php
                                 } 
                               }else{?>
                                        <tr>
                                          <td><?php echo $i++; ?></td>
                                          <td><?php echo $fetch->c_name; ?></td>
                                          <td><?php echo $fetch->lname; ?></td>
                                          <td><?php echo $loc_type; ?></td>
                                          <td><?php echo $dept; ?></td>
                                          <td><?php echo $org; ?></td>
                                          <td><?php echo $rep; ?></td>
                                          <td><?php echo $fetch->req_no; ?></td>
                                          <td><?php echo date('d-m-Y', strtotime($fetch->from_date)); ?></td>
                                          <td><?php echo date('d-m-Y', strtotime($fetch->to_date)); ?></td>
                                          <td><?php echo $fetch->lv_duration; ?></td>
                                          <td><?php echo $fetch->t_lv_apply; ?></td>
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
$mpdf->Output('leave_apply.pdf', 'D'); 
exit;
?>
