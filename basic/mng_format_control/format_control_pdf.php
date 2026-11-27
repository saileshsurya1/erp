<?php
// require_once('../../auth.php');
session_start();
require_once('../config.php');
include_once('../mpdf/mpdf/mpdf.php');
include_once('../approvalmatrixfunction.php');

if($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                <h2 align="center">Format Control PDF </h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                  <thead>
                    <tr>
                      <th id="id" class="text-center sorting">SL.NO</th>
                      <th id="frm_name" class="text-center sorting">Format Name</th>
                      <th id="dept_usd" class="text-center sorting">Dept to be used</th>
                      <th id="nfv" class="text-center sorting">No of Version</th>
                      <th id="v_name" class="text-center sorting">Version Name</th>
                      <th id="p_by" class="text-center sorting">Created By</th>
                      <th id="sta" class="text-center sorting">Status</th>
                      <th id="c_on" class="text-center sorting">Created On</th>
                      <th id="stg" class="text-center sorting">Stage</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $sessionid = $_SESSION['ERP_SESS_ID'];
                      $pg_type = $_POST["pg_type"] ?? '';
                      $fromDate = $_POST["fromDate"] ?? '';
                      $toDate = $_POST["toDate"] ?? '';
                      $frm_n = $_POST["frm_n"] ?? '';
                      $vers_n = $_POST["vers_n"] ?? '';
                      $dept = $_POST["dept"] ?? '';
                      $createby = $_POST["createby"] ?? '';
                      $status = $_POST["status"] ?? '';
                      $search_input_all = $_POST["search_input_all"] ?? '';
                      $query = $_POST["query"] ?? '';

                      if($fromDate != '' && $toDate != '') {
                        $query .= " AND DATE(x.created_on) BETWEEN '" . $fromDate . "' AND '" . $toDate . "' ";
                      }
                      if($frm_n != '') {
                        $query .= " AND x.format_name ='" . $frm_n . "' ";
                      }
                      if($vers_n != '') {
                        $query .= " AND x.version_name ='" . $vers_n . "' ";
                      }
                      if($dept != '') {
                        $query .=" AND FIND_IN_SET('" . $dept . "', x.format_used_dept) > 0";
                      }
                      if($createby != '') {
                        $query .= " AND x.`created_by` ='" . $createby . "' ";
                      }
                      if($status != '') {
                        $query .= " AND x.app_status IN (". $status .") ";
                      }

                      if($search_input_all != '') {
                        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                        $is_date = false;
                        foreach ($possible_formats as $format) {
                          $date = DateTime::createFromFormat($format, $search_input_all);
                          if($date !== false) {
                            $search_input_all1 = $date->format('Y-m-d');
                            $query .= "AND (DATE(x.created_on) = '" . $search_input_all1 . "')";
                            $is_date = true;
                            break;
                          }
                        }
                      }
                      $query .= " GROUP BY x.id ";

                      if (!$is_date && $search_input_all !== '') {
                        $query .= " HAVING (mstr_type_value LIKE '%".$search_input_all."%'".
                         "OR dept_names LIKE '%" . $search_input_all . "%' " .
                         "OR version_name LIKE '%" . $search_input_all . "%' " .
                         "OR total_count LIKE '%" . $search_input_all . "%' " .
                         "OR created_by_name LIKE '%" . $search_input_all . "%')";
                      }

                      $query .= " ORDER BY x.id DESC ";
                      $result = mysqli_query($con, $query);
                      $i=1;$j=1;
                      $url ="mng_format_control/all_format_control_list.php?lo_type=pending";
                      $menuid = getMenuById($con, $url);
                      $i=1;$j=1;
                      while ($fetch = mysqli_fetch_object($result)) {
                        //for data fetching...
                          $format_name = $fetch->mstr_type_value;
                          $dept_names = $fetch->dept_names; 
                          $no_of_version = $fetch->total_count; 
                          $version_name = $fetch->version_name; 
                          $createdby =$fetch->created_by_name;
                          $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                          
                          $sessionid = $_SESSION['ERP_SESS_ID'];
                          $stat = $fetch->app_status;
                          $stage_no = $fetch->stage;
                          $dt = $fetch->dt;
                          $datefomat = getdateformat($con); //D-M-Y
                          $dts = date($datefomat, strtotime($dt));
                          $table = "raise_format_control_history";
                          $fieldname = "rfc_id";
                          $refid = $fetch->id;
                          $refcolmn = "app_status";
                          $getfield = "stage_remark";
                          $empid = $fetch->created_by;
                          $deptid = getdeptid($con, $empid);
                          $approver_array = array();
                          $project_id = $fetch->prj_id;
                          $subproj_id = $fetch->sp_id;
                          $request_amount ='';
                          $hstg_nm = "stage_no";
                          $dtlsapprovercol = "approve_by";
                           
                          $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);
                                       
                          $approver_array[] = $employeeid;

                          // For status...
                            $status = ($stat == '0') 
                                ? 'Raised' 
                                : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                          // For stage...
                            if ($stat == 1) {
                                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->approve_by'"));
                                $data = "Approved By $upfetch->fullname";
                            } else {
                                $data = ($stat == 0 || $stat == 2)
                                    ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm)
                                    : statuswithother($con, 'raise_format_control_history', 'rfc_id', $fetch->id, $stat, 'approve_by','app_status');
                            }

                          // Status and Stage color 
                            $ColorOptions = [
                              '0' => [
                                'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
                                'stage' => 'color:#cf8e09'
                              ],
                              '6' => [
                                'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
                                'stage' => 'color:#ed063ed6'
                              ],
                              '3' => [
                                'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
                                'stage' => 'color:#a74402'
                              ],
                              '1' => [
                                'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
                                'stage' => 'color:#419f0f'
                              ]
                            ];

                          // Default values
                            $default = [
                                'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
                                'stage' => 'color:#696cff'
                            ];

                            $colors = $ColorOptions[$stat] ?? $default;
                            $st_style = $colors['style'];
                            $stg_cl = $colors['stage'];

                          if ($pg_type == 'pending') {
                            $approver_values = explode(',', $approver_array[0]);
                            if (in_array($sessionid, $approver_values)) {
                    ?>
                              <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $format_name; ?></td>
                                <td><?php echo $dept_names; ?></td>
                                <td><?php echo $no_of_version; ?></td>
                                <td><b><?php echo $version_name; ?></b></td>
                                <td><?php echo $createdby; ?></td>
                                <td><b><?php echo $status; ?></b></td>
                                <td><b><?php echo $created_on; ?></b></td>
                                <td><?php echo $data; ?></td>
                              </tr>
                    <?php   }
                          } else {
                                ?>
                                <tr>
                                  <td><?php echo $i++; ?></td>
                                  <td><?php echo $format_name; ?></td>
                                  <td><?php echo $dept_names; ?></td>
                                  <td><?php echo $no_of_version; ?></td>
                                  <td><b><?php echo $version_name; ?></b></td>
                                  <td><?php echo $createdby; ?></td>
                                  <td><b><?php echo $status; ?></b></td>
                                  <td><b><?php echo $created_on; ?></b></td>
                                  <td><?php echo $data; ?></td>
                                </tr>
                    <?php   }
                            $j++;
                        }
                        ?>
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
$mpdf->Output('Format_Control.pdf', 'D'); 
exit;
?>

