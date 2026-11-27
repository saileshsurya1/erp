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
                <h2 align="center">Edited Role and Responsibility </h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                  <thead>
                     <tr>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="emp" class="text-center sorting">EMP NAME</th>
                            <th id="uni" class="text-center sorting">UBIQUE ID</th>
                            <th id="dep" class="text-center sorting">DEPARTMENT</th>
                            <th id="org" class="text-center sorting">ORGANIZATION</th>
                            <th id="prj" class="text-center sorting">PROJECT</th>
                            <th id="subprj" class="text-center sorting">SUB_PROJECT</th>
                            <th id="bu" class="text-center sorting">BU_UNIT</th>
                            <th id="p_by" class="text-center sorting">PROCESSED BY</th>     
                            <th id="sta" class="text-center sorting">STATUS</th>
                            <th id="c_on" class="text-center sorting">CREATED ON</th>
                            <th id="stg" class="text-center sorting">STAGE</th>
                         </tr>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                        
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $pg_type =$_GET["pg_type"];
                        $fromDate = $_GET["fromDate"];
                        $toDate = $_GET["toDate"];
                        $emp_name = $_GET["emp_name"]; 
                        $unique_id = $_GET["unique_id"];
                        $dept =$_GET["dept"];
                        $org =$_GET["org"];
                        $project =$_GET["project"];
                        $sub_project =$_GET["sub_project"];
                        $bunit =$_GET["bunit"];
                        $Processed_by = $_GET["Processed_by"];
                        $status = $_GET["status"];
                        $search_input_all=$_GET["search_input_all"];
                        $query =$_GET["query"];

                          // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
                          // exit();

                          if ($fromDate != '' && $toDate != '') {
                              $query .= " AND DATE(x.created_on) BETWEEN '" . $fromDate . "' AND '" . $toDate . "' ";
                          }
                          if ($emp_name != '') {
                              $query .= " AND x.emp_id ='" . $emp_name . "' ";
                          }
                           if ($unique_id != '') {
                              $query .= " AND x.unique_id ='" . $unique_id . "' ";
                          }
                           if ($dept != '') {
                              $query .= " AND x.dep_id ='" . $dept . "' ";
                          }
                           if ($org != '') {
                              $query .= " AND x.org_id ='" . $org . "' ";
                          }
                           if ($project != '') {
                              $query .= " AND x.prj_id ='" . $project . "' ";
                          }
                           if ($sub_project != '') {
                              $query .= " AND x.sub_prj ='" . $sub_project . "' ";
                          }
                          if ($bunit != '') {
                              $query .= " AND x.bu_name ='" . $bunit . "' ";
                          }
                          if ($Processed_by != '') {
                              $query .= " AND x.created_by ='" . $Processed_by . "' ";
                          }
                          if ($status != '') {
                              $query .= " AND x.`app_status` IN (". $status .") ";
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
                              if ($search_input_all == 'N/A') {
                                    $query.= " AND x.bu_name =''";
                              } else {
                                $query .= " AND (x.unique_id LIKE '%" . $search_input_all . "%' OR a.fullname LIKE '%" . $search_input_all . "%' OR dept_name LIKE '%" . $search_input_all . "%' OR organisation LIKE '%" . $search_input_all . "%' OR pname LIKE '%" . $search_input_all . "%' OR spname LIKE '%" . $search_input_all . "%' OR unit_name LIKE '%" . $search_input_all . "%' OR b.fullname LIKE '%" . $search_input_all . "%')";
                              }
                          }
                      }

                        $short_by =" ORDER BY x.id DESC";
                        $query .= $short_by;
                        $result = mysqli_query($con, $query);
                            $i=1;
                            $j=1;
                             $url = "master_hr/roles_resp/pending_roles_resp.php?lo_type=pending";
                             $menuid = getMenuById($con, $url);
                            while ($fetch = mysqli_fetch_object($result)) {
                              $sessionid = $_SESSION['ERP_SESS_ID'];
                              $stat = $fetch->app_status;
                              $stage_no = $fetch->stage;
                              $dt = $fetch->created_on;
                              $datefomat = getdateformat($con); //D-M-Y
                              $dts = date($datefomat, strtotime($dt));
                              $table = "hr_emp_role_history";
                              $fieldname = "role_edited";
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
                                     
                                  }elseif ($stat == 1) {
                                      $fetchchk = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->action_by'");
                                      $upfetch = mysqli_fetch_object($fetchchk);
                                      $data = "Approved By $upfetch->fullname";
                                     
                                  } else {
                                      $data = statuswithother($con,'hr_emp_role_history','role_edited',$fetch->x_id, $stat, 'action_by');
                                  }
                              //for data fetching...
                                  $emp_name = $fetch->emp_name;
                                  $unique = $fetch->unique_id;
                                  $dep = $fetch->dept_name ;
                                  $org = $fetch->organisation ;
                                  $prj = $fetch->pname ;
                                  $sub_prj =$fetch->spname ;

                                  if ($fetch->bu_name == 0) {
                                    $bu_unit ="N/A" ;
                                  } else {
                                    $bu_unit = $fetch->unit_name;
                                  }
                                  
                                  $createdby =$fetch->c_by;
                                  $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));

                                            if ($pg_type == 'pending'){
                                                $approver_values = explode(',', $approver_array[0]);
                                                if (in_array($sessionid, $approver_values) ) {
                   
                                          ?>
                                                 <tr>
                                                    <td><?php echo $i++; ?></td>
                                                    <td><?php echo $emp_name; ?></td>
                                                    <td><?php echo $unique; ?></td>
                                                    <td><?php echo $dep; ?></td>
                                                    <td><?php echo $org; ?></td>
                                                    <td><?php echo $prj; ?></td>
                                                    <td><?php echo $sub_prj; ?></td>
                                                    <td><?php echo $bu_unit; ?></td>
                                                    <td><?php echo $createdby; ?></td>
                                                    <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                                    <td><?php echo $created_on;?></td>
                                                    <td><span style="<?php echo $color; ?>">
                                                        <b><?php echo $data; ?></b></td>
                                                 </tr>
                                          <?php
                                           } 
                                         }else{?>
                                                  <tr>
                                                    <td><?php echo $i++; ?></td>
                                                    <td><?php echo $emp_name; ?></td>
                                                    <td><?php echo $unique; ?></td>
                                                    <td><?php echo $dep; ?></td>
                                                    <td><?php echo $org; ?></td>
                                                    <td><?php echo $prj; ?></td>
                                                    <td><?php echo $sub_prj; ?></td>
                                                    <td><?php echo $bu_unit; ?></td>
                                                    <td><?php echo $createdby; ?></td>
                                                    <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                                    <td><?php echo $created_on;?></td>
                                                    <td><span style="<?php echo $color; ?>">
                                                        <b><?php echo $data; ?></b></td>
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
$mpdf->Output('edited_role_resp.pdf', 'D'); 
exit;
?>

