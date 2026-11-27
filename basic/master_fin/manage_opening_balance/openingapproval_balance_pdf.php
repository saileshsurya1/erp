<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
if (session_id() == "") {
      session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$tab = $_GET['tab'];

if (empty($query)) {
      die("Invalid input.");
}
$statement = mysqli_query($con, $query);
if (!$statement) {
      die("Error in query: " . mysqli_error($con));
}

$total_data = mysqli_num_rows($statement);
$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');

header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Opening Balance Invoice</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();
$url = "master_fin/manage_opening_balance/mngopenbal.php";
$menuid = getMenuById($con, $url);
?>
<style>
      h2 {
            color: darkred;
      }


      table {
            border-collapse: collapse;
            width: 100%;
      }

      th,
      td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
      }

      th {
            background-color: #b0ccc9ff;
      }
</style>

<div id="page_print">
      <div id="print_body">
            <div class="full_page">
                  <table border="1">
                        <thead>
                              <tr class="text-center">
                                    <th>Sl No.</th>
                                    <th>Organisation</th>
                                    <th>Project</th>
                                    <th>Sub Project</th=>
                                    <th>Type / Head</th>
                                    <th>Head Name</th>
                                    <th>Amount Type</th>
                                    <th>Opening Balance Amount</th>
                                    <th>Balance As On Date</th>
                                    <th>Created By</th>
                                    <th>Created On</th>
                                    <th>Status</th>
                                    <th>Status Details</th>
                                    <th>Stage Remark</th>
                              </tr>
                        </thead>
                        <tbody>
                              <?php
                              if ($tab == 'pending' || $tab == '') {
                                    if ($total_data > 0) {
                                          $i = 1; // Assuming no pagination
                                          while ($fetch = mysqli_fetch_object($statement)) {
                                                $id = $fetch->id;
                                                $org = $fetch->organisation;
                                                $prj = $fetch->pname;
                                                $sub_prj = $fetch->sprj_name;
                                                $type_head = $fetch->subtypenm;
                                                // Head Name Santosh 23/07/2025
                                                if ($fetch->seltypname == -1) {
                                                      $head_name = "N/A";
                                                } else if ($fetch->supplier_name != '') { //Supplier
                                                      $head_name = $fetch->supplier_name;
                                                } else if ($fetch->vendor_name != '') { //Vendor
                                                      $head_name = $fetch->vendor_name;
                                                } else if ($fetch->transport_name != '') { //Transporter
                                                      $head_name = $fetch->transport_name;
                                                } else if ($fetch->fullname != '') { //Employee
                                                      $head_name = $fetch->fullname;
                                                } else if ($fetch->companynm != '') { //Manufacture Debtors
                                                      $head_name = $fetch->companynm;
                                                } else if ($fetch->gstslab != '') { //GST
                                                      $head_name = $fetch->gstslab . " ($fetch->iotyp)";
                                                }
                                                // Amount Type Santosh 23/07/2025
                                                if ($fetch->amt_type == "Debit") {
                                                      $amt_type = $fetch->amt_type;
                                                } else {
                                                      $amt_type = $fetch->amt_type;
                                                }
                                                // Santosh 23/07/2025
                                                $stage_no = $fetch->stage_no;
                                                $status = $fetch->apv_status;
                                                $project_id = $fetch->prj_name;
                                                $subproj_id = $fetch->sprj_name;
                                                $empid = $fetch->created_by;
                                                $request_amount = $fetch->opnbalamt;
                                                $deptid = getdeptid($con, $empid);
                                                $approverarray = [];
                                                $approver = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                                if (strpos($approver, ',') !== false) {
                                                      $approverarray = array_map('trim', explode(',', $approver));
                                                } else {
                                                      $approverarray = array(trim($approver));
                                                }
                                                if (in_array($sessionid, $approverarray)) {
                                                      if ($status == 0 || $status == 2) {
                                                            $menuid               = $menuid;
                                                            $stage_no             = $stage_no;
                                                            $status               = $status;
                                                            $project_id           = $project_id;
                                                            $subproj_id           = $subproj_id;
                                                            $dept_id              = $deptid;
                                                            $request_amount       = $request_amount;
                                                            $creat_by             = $empid;
                                                            $dtlstable            = 'fin_opening_balance_history';
                                                            $dtlsrefidcol         = 'parent_id';
                                                            $dtlsapprovercol      = 'approved_by';
                                                            $dtlsstatuscol        = 'status';
                                                            $tblid                = 'id';
                                                            $refid                =  $id;
                                                            $stageColumnHistory   = 'stage_no';

                                                            $stsdetails = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                                                      } else {
                                                            $table               = 'fin_opening_balance_history';
                                                            $fieldname           = 'parent_id';
                                                            $refid               = $id;
                                                            $stat                = $status;
                                                            $getfield            = 'approved_by';
                                                            $statusColumnHistory = 'status';

                                                            $stsdetails = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield, $statusColumnHistory);
                                                      }
                                                      $table      = 'fin_opening_balance_history';
                                                      $fieldname  = 'parent_id';
                                                      $refid      =  $id;
                                                      $getfield   = 'remark';
                                                      $refcolmn   = 'status';

                                                      $statusNm = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                                                      $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

                              ?>

                                                      <tr class="text-center">
                                                            <td><?= $i++; ?></td>
                                                            <td><?= $org; ?></td>
                                                            <td><?= $prj; ?></td>
                                                            <td><?= $sub_prj; ?></td>
                                                            <td><?= $type_head; ?></td>
                                                            <td><?= $head_name; ?></td>
                                                            <td><?= $amt_type; ?></td>
                                                            <td><?= $request_amount; ?></td>
                                                            <td><?= $fetch->opnbal_date; ?></td>
                                                            <td><?= $fetch->fullname; ?></td>
                                                            <td><?= $fetch->created_on; ?></td>
                                                            <td><?= $statusNm; ?></td>
                                                            <td><?= $stsdetails; ?></td>
                                                            <td><?= $parallel_stageremark; ?></td>
                                                      </tr>
                                                <?php
                                                }
                                          }
                                          $table             = 'fin_opening_balance';
                                          $field             = 'apv_status';
                                          $field2            = 'stage_no';
                                          $url               = "master_fin/manage_opening_balance/mngopenbal.php";
                                          $menuid            =  getMenuById($con, $url);
                                          $sub_prjvar        = 'sprj_name';
                                          $crt_empid         = 'created_by';
                                          $historytable      = 'fin_opening_balance_history';
                                          $typefield         = '';
                                          $typevalue         = '';
                                          $dtlstable         = 'fin_opening_balance_history';
                                          $dtlsrefidcol      = 'parent_id';
                                          $dtlsapprovercol   = 'approved_by';
                                          $dtlsstatuscol     = 'status';
                                          $tblid             = 'id';
                                          $amntfield         = 'opnbalamt';
                                          $stageColNmHistory = 'stage_no';
                                          $org               = 'orgnsn';

                                          $pendingcount = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
                                          $pendingcount = $pendingcount[0];
                                          if ($pendingcount == 0) {
                                                echo '<tr align="center"><td colspan="14">No data available</td></tr>';
                                          }
                                    } else {
                                          echo '<tr align="center"><td colspan="14">No data available</td></tr>';
                                    }
                              } else {
                                    if ($total_data > 0) {
                                          $i = 1; // Assuming no pagination
                                          while ($fetch = mysqli_fetch_object($statement)) {

                                                if ($fetch->seltypname == -1) {
                                                      $head_name = "N/A";
                                                } else if ($fetch->supplier_name != '') { //Supplier
                                                      $head_name = $fetch->supplier_name;
                                                } else if ($fetch->vendor_name != '') { //Vendor
                                                      $head_name = $fetch->vendor_name;
                                                } else if ($fetch->transport_name != '') { //Transporter
                                                      $head_name = $fetch->transport_name;
                                                } else if ($fetch->fullname != '') { //Employee
                                                      $head_name = $fetch->fullname;
                                                } else if ($fetch->companynm != '') { //Manufacture Debtors
                                                      $head_name = $fetch->companynm;
                                                } else if ($fetch->gstslab != '') { //GST
                                                      $head_name = $fetch->gstslab . " ($fetch->iotyp)";
                                                }

                                                if ($fetch->amt_type == "Debit") {
                                                      $amt_type = $fetch->amt_type;
                                                } else {
                                                      $amt_type = $fetch->amt_type;
                                                }

                                                $url = "master_fin/manage_opening_balance/mngopenbal.php";
                                                $menuid = getMenuById($con, $url);
                                                $stage_no = $fetch->stage_no;
                                                $stat = $fetch->apv_status;
                                                $project_id = $fetch->prj_name;
                                                $subproj_id = $fetch->sprj_name;
                                                $empid = $fetch->created_by;
                                                $request_amount = $fetch->opnbalamt;
                                                $deptid = getdeptid($con, $empid);
                                                $table = 'fin_opening_balance_history';
                                                $fieldname = 'parent_id';
                                                $getfield_id = 'approved_by';
                                                $statuscol = 'status';
                                                $tblid = 'id';
                                                $refid = $fetch->id;
                                                $stage_nm = "stage_no";
                                                $orgn_id = $fetch->orgnsn;
                                                $group_id_nm = "group_id";
                                                $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                                                $group_id = getDbResult($con, $group_id_nm, $table, $where);
                                                $getfield = "remark";
                                                /* function to get status */
                                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                                                /* function to get next approver */
                                                if ($stat == 1) {
                                                      $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                                                } elseif ($stat == 0 || $stat == 2) {
                                                      $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id);
                                                } elseif ($stat == 6) {
                                                      $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                                                } elseif ($stat == 4) {
                                                      $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                                                } elseif ($stat == 3) {
                                                      $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                                                }
                                                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
                                                ?>
                                                <tr>
                                                      <td><?= $i++; ?></td>
                                                      <td><?= $fetch->organisation; ?></td>
                                                      <td><?= $fetch->pname; ?></td>
                                                      <td><?= $fetch->spname; ?></td>
                                                      <td><?= $fetch->subtypenm; ?></td>
                                                      <td><?= $head_name; ?></td>
                                                      <td><?= $amt_type; ?></td>
                                                      <td><?= $fetch->opnbalamt; ?></td>
                                                      <td><?= $fetch->opnbal_date; ?></td>
                                                      <td><?= $fetch->fullname; ?></td>
                                                      <td><?= $fetch->created_on; ?></td>
                                                      <td><?= $status; ?></td>
                                                      <td><?= $data; ?></td>
                                                      <td><?= $parallel_stageremark; ?></td>
                                                </tr>
                              <?php
                                          }
                                    } else {
                                          echo '<tr align="center"><td colspan="14">No data available</td></tr>';
                                    }
                              } ?>
                        </tbody>
                  </table>
            </div>
      </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Opening_Balance_Report.pdf', 'D');
exit();
?>