<?php 
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php'); 
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

if(isset($_GET['query'])) {
  $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
  $mpdf->SetHTMLHeader('
    <h2 align="center">DPR Details PDF</h2>');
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
                        <th class="text-center sorting">SL.NO</th>
                        <th class="text-center sorting">DPR DATE</th>
                        <th class="text-center sorting">EMP NAME</th>
                        <th class="text-center sorting">EMP ID</th>
                        <th class="text-center sorting">UBIQUE ID</th>
                        <th class="text-center sorting">DEPARTMENT</th>
                        <th class="text-center sorting">ORGANIZATION</th>
                        <th class="text-center sorting">PROJECT</th>
                        <th class="text-center sorting">SUB_PROJECT</th>
                        <th class="text-center sorting">BU_UNIT</th>
                        <th class="text-center sorting">PUNCH IN</th>
                        <th class="text-center sorting">PUNCH OUT</th>
                        <th class="text-center sorting">PROCESSED BY</th>
                        <th class="text-center sorting">STATUS</th>
                        <th class="text-center sorting">CREATED ON</th>
                        <th class="text-center sorting">STAGE</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $pg_type = $_GET["pg_type"];
                        $fromDate = $_GET["fromDate"];
                        $toDate = $_GET["toDate"];
                        $emp_name = $_GET["emp_name"]; 
                        $emp_id = $_GET["emp_id"];
                        $unique_id = $_GET["unique_id"];
                        $dept = $_GET["dept"];
                        $org = $_GET["org"];
                        $project = $_GET["project"];
                        $sub_project = $_GET["sub_project"];
                        $bunit = $_GET["bunit"];
                        $Processed_by = $_GET["Processed_by"];
                        $status = $_GET["status"];
                        $search_input_all = $_GET["search_input_all"];
                        $query = $_GET["query"];

                        if ($fromDate != '' && $toDate != '') {
                            $query .= " AND DATE(x.created_on) BETWEEN '" . $fromDate . "' AND '" . $toDate . "' ";
                        }
                        if ($emp_name != '') {
                            $query .= " AND x.emp_id ='" . $emp_name . "' ";
                        }
                        if ($emp_id != '') {
                            $query .= " AND x.employee_id ='" . $emp_id . "' ";
                        }
                        if ($unique_id != '') {
                            $query .= " AND x.unique_id ='" . $unique_id . "' ";
                        }
                        if ($dept != '') {
                            $query .= " AND y.dep_id ='" . $dept . "' ";
                        }
                        if ($org != '') {
                            $query .= " AND y.org_id ='" . $org . "' ";
                        }
                        if ($project != '') {
                            $query .= " AND y.prj_id ='" . $project . "' ";
                        }
                        if ($sub_project != '') {
                            $query .= " AND y.sub_prj ='" . $sub_project . "' ";
                        }
                        if ($bunit != '') {
                            $query .= " AND y.bu_name ='" . $bunit . "' ";
                        }
                        if ($Processed_by != '') {
                            $query .= " AND x.created_by ='" . $Processed_by . "' ";
                        }
                        if ($status != '') {
                            $query .= " AND x.`app_status` IN (" . $status . ") ";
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
                                $query .= " AND (x.unique_id LIKE '%" . $search_input_all . "%' OR a.fullname LIKE '%" . $search_input_all . "%' OR dept_name LIKE '%" . $search_input_all . "%' OR organisation LIKE '%" . $search_input_all . "%' OR pname LIKE '%" . $search_input_all . "%' OR spname LIKE '%" . $search_input_all . "%' OR unit_name LIKE '%" . $search_input_all . "%' OR b.fullname LIKE '%" . $search_input_all . "%' OR x.employee_id LIKE '%" . $search_input_all . "%')";
                            }
                        }

                        $short_by = " ORDER BY x.id DESC";
                        $result = mysqli_query($con, $query . $short_by);

                        $i = 1;
                        $j = 1;
                        $url = "hr/dpr_all/approval_dpr.php?lo_type=pending";
                        $menuid = getMenuById($con, $url);

                        while ($fetch = mysqli_fetch_object($result)) {
                            $dd = $fetch->dpr_date;
                            $query = mysqli_query($con, "SELECT p_in_time, p_out_time, loc_type FROM hr_attendance_mstr WHERE mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND pdate='$dd'");
                            $res = mysqli_fetch_object($query);
                            $punch_in = $res->p_in_time;
                            $punch_out = $res->p_out_time;

                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            $stat = $fetch->app_status;
                            $stage_no = $fetch->stage;
                            $dt = $fetch->created_on;
                            $datefomat = getdateformat($con); //D-M-Y
                            $dts = date($datefomat, strtotime($dt));
                            $table = "hr_emp_dpr_history";
                            $fieldname = "dpr_id";
                            $refid = $fetch->x_id;
                            $refcolmn = "app_status";
                            $getfield = "stage_remark";
                            $empid = $fetch->created_by;
                            $deptid = getdeptid($con, $empid);
                            $approver_array = array();
                            $project_id = '';
                            $subproj_id = '';
                            $request_amount = '';
                            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                            $approver_array[] = $employeeid;

                            if ($stat == '0') {
                                $status = 'Raised';
                            } else {
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                            }

                            if ($stat == 0 || $stat == 2) {
                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                            } elseif ($stat == 1) {
                                $fetchchk = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->action_by'");
                                $upfetch = mysqli_fetch_object($fetchchk);
                                $data = "Approved By $upfetch->fullname";
                            } else {
                                $data = statuswithother($con, 'hr_emp_dpr_history', 'dpr_id', $fetch->x_id, $stat, 'action_by');
                            }

                            $emp_name = $fetch->emp_name;
                            $unique = $fetch->unique_id;
                            $dep = $fetch->dept_name;
                            $org = $fetch->organisation;
                            $prj = $fetch->pname;
                            $sub_prj = $fetch->spname;

                            if ($fetch->bu_name == 0) {
                              $bu_unit ="N/A" ;
                            } else {
                              $bu_unit = $fetch->unit_name;
                            }
                            // $bu_unit = $fetch->unit_name;

                            $createdby = $fetch->c_by;
                            $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                            $d_date = date('d-m-Y', strtotime($fetch->dpr_date));
                            $emp_id = $fetch->employee_id;

                            if ($pg_type == 'pending') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $d_date; ?></td>
                                        <td><?php echo $emp_name; ?></td>
                                        <td><?php echo $emp_id; ?></td>
                                        <td><?php echo $unique; ?></td>
                                        <td><?php echo $dep; ?></td>
                                        <td><?php echo $org; ?></td>
                                        <td><?php echo $prj; ?></td>
                                        <td><?php echo $sub_prj; ?></td>
                                        <td><?php echo $bu_unit; ?></td>
                                        <td><?php echo $punch_in; ?></td>
                                        <td><?php echo $punch_out; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $d_date; ?></td>
                                    <td><?php echo $emp_name; ?></td>
                                    <td><?php echo $emp_id; ?></td>
                                    <td><?php echo $unique; ?></td>
                                    <td><?php echo $dep; ?></td>
                                    <td><?php echo $org; ?></td>
                                    <td><?php echo $prj; ?></td>
                                    <td><?php echo $sub_prj; ?></td>
                                    <td><?php echo $bu_unit; ?></td>
                                    <td><?php echo $punch_in; ?></td>
                                    <td><?php echo $punch_out; ?></td>
                                    <td><?php echo $createdby; ?></td>
                                    <td><b><?php echo $status; ?></b></td>
                                    <td><?php echo $created_on; ?></td>
                                    <td><b><?php echo $data; ?></b></td>
                                </tr>
                                <?php
                            }
                            $j++;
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
  $pdfFileName = "dpr.pdf";

  // Clean output buffer before sending headers
  ob_clean();

  // Send the appropriate headers for PDF download
  header("Content-Type: application/pdf");
  header("Content-Disposition: inline; filename={$pdfFileName}");

  // Output the PDF blob content
  echo $pdfBlob;
}
?>
