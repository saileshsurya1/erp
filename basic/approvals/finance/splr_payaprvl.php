<?php
include("../../config.php");
include('../../approvalmatrixfunction.php');
session_start(); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
   $(document).ready(function() {
      $('#spays').DataTable({
         pagingType: "full_numbers",
         // stateSave: true
      });
   });
</script>
<div class="row">
   <div class="col-lg-12">
      <div class="panel panel-default">
         <div class="panel-body">
            <!-- uy -->
            <div class="tab-content">
               <div class="tab-pane fade active in" id="tab-primary-2">
                  <div class="table-responsive">
                     <table class="table table-striped table-bordered" id="spays">
                        <thead>
                           <tr class="bg-dark">
                              <th>Operations</th>
                              <th>SL NO#</th>
                              <th>Request Num</th>
                              <th>Request By</th>
                              <th>Request Date</th>
                              <th>Request For</th>
                              <th>Request Amount</th>
                              <th>Party Name</th>
                              <th>Project Name</th>
                              <th>Order No</th>
                              <th>Status</th>
                              <th>Status Details</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $stats = "(`payreq_status` = '0' OR `payreq_status` = '2')";
                              $url = 'finance/payapproval_supplier.php';
                              $menuid = getMenuById($con, $url);
                              $sessionid = $_SESSION['ERP_SESS_ID'];
                              $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
                              $res = mysqli_query($con, $sql);
                              $stage_details = mysqli_fetch_object($res);
                              $stage_no = $stage_details->stage_no;
                              $prllel_id = $stage_details->is_parallel;
                              $min_amnt = $stage_details->min_amt;
                              $max_amnt = $stage_details->max_amt;
                              $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);
                              if ($stage_no == 0) {

                                 if ($prllel_id == '1') {
                                    $stagevalue = $totalapprovalstage - 1;
                                    $result1 = "SELECT * FROM fin_all_pay_request WHERE request_for='Supplier' AND $stats AND  (current_aprvl_stage = '" . $stagevalue . "' OR current_aprvl_stage < '" . $stagevalue . "') ORDER BY `id` DESC";
                                 } else {
                                    $result1 = "SELECT * FROM fin_all_pay_request WHERE request_for='Supplier' AND $stats ORDER BY `id` DESC";
                                 }
                              } else {
                                 if ($prllel_id == '1') {

                                    $result1 = "SELECT * FROM fin_all_pay_request WHERE request_for='Supplier' AND $stats ORDER BY `id` DESC";
                                 }
                              }
                              $query = mysqli_query($con,$result1);
                              //echo $result1;
                           $i = 1;
                           while ($row = mysqli_fetch_object($query)) {
                              $stage_no = $row->current_aprvl_stage; //stage no 
                              $stat = $row->payreq_status;
                              $url = 'finance/payapproval_supplier.php';
                              $menuid = getMenuById($con, $url); // provide menu id
                              $request_amount = $row->payreq_amt;
                              $gettable = 'fin_payreq_aprvl_msg';
                              $colfield1 = 'allpayreqid';
                              $colfield2 = 'stat_msg_by';
                              $colfield3 = 'payreq_status';
                              $stageColumnHistory = 'reqaprvstg';
                              $created_by = $row->payreq_by_id;
                              $dept_id = getdeptid($con, $created_by);
                              $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$row->pay_request_id'");
                              $fthsplr = mysqli_fetch_object($splrqr);
                              $cre_to = $fthsplr->supplier_name;
                              $prjname = $fthsplr->pname;
                              $project_id = $row->project_id;
                              $subproj_id = $row->sub_prj;
                              $action_button_show = checkbutton($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $colfield2, $colfield3, $created_by,$stageColumnHistory);
                              $empdtls = explode(',', $action_button_show);
                              $sessionid = $_SESSION['ERP_SESS_ID'];

                              if ($fthsplr->po_num) {
                                 $ordernumber = "PO Num : " . $fthsplr->po_num;
                              } else {
                                 $ordernumber = "Not Available";
                              }

                              if (in_array($sessionid, $empdtls)) {
                                 $datefomat = getDateFormat($con);
                                 $dts = date($datefomat, strtotime($row->payreq_dt));
                           ?>
                                 <tr>
                                    <td style="vertical-align: middle;">
                                       <a href="../finance/payment/supplierPayment/supplier_view.php?id=<?php echo $row->pay_request_id; ?>&types=pendings" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    </td>
                                    <td style="vertical-align: middle;"><?php echo $i; ?></td>
                                    <td style="vertical-align: middle;">
                                       <?php
                                       if ($row->is_multiple_prnum == 0) {
                                          echo $row->pr_num;
                                       } else {
                                          $prnums = explode('#', $row->pr_num);
                                          foreach ($prnums as $key => $value) {
                                             echo "<li>" . $value . "</li>";
                                          }
                                       }
                                       ?>
                                    </td>
                                    <td style="vertical-align: middle;">
                                       <?php
                                       $rbid = $row->payreq_by_id;
                                       $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
                                       $empnm = mysqli_fetch_object($empqr);
                                       echo $empnm->fullname;
                                       ?>
                                    </td>
                                    <td style="vertical-align: middle;"><?php echo $row->payreq_dt; ?></td>
                                    <td style="vertical-align: middle;"><?php echo $row->request_for; ?></td>
                                    <td style="vertical-align: middle;"><?php echo $currency . " " . $row->payreq_amt; ?></td>
                                    <td style="vertical-align: middle;">
                                       <?php if ($cre_to) {
                                          echo $cre_to;
                                       } else {
                                          echo "Not Available";
                                       } ?>
                                    </td>
                                    <td style="vertical-align: middle;">
                                       <?php if ($prjname) {
                                          echo $prjname;
                                       } else {
                                          echo "Not Available";
                                       } ?>
                                    </td>
                                    <td style="vertical-align: middle;"><?php echo $ordernumber; ?></td>
                                    <td style="font-weight: bolder; vertical-align: middle;">
                                       <?php
                                       $stat = $row->payreq_status;
                                       if ($stat == '0') {
                                          $status = 'Request Raised';
                                          $color = 'color:Orange';
                                       } else {
                                          $status =  getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');
                                          $color = 'color:blue';
                                       } ?>
                                       <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                    </td>
                                    <td>
                                       <?php
                                       if ($stat == 0 || $stat == 2) {
                                          $tblid = "id";
                                          $stageColumnHistory = "reqaprvstg";
                                          $dtlstable = "fin_payreq_aprvl_msg";
                                          $dtlsrefidcol = "payreqid";
                                          $refid = $row->pay_request_id;
                                          $dtlsstatuscol = "payreq_status";
                                          $getfield_id ="stat_msg_by";
                                          $project_id = $row->project_id;
                                          $subproj_id = $row->sub_prj;

                                          $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id,$subproj_id, $dept_id,$request_amount, $created_by,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);

                                          //$data = payliststatuswith($con, $menuid, $stage_no, $stat,'','', $deptid, '', $sessionid);

                                          $badgeClass = 'badgepending';
                                          $bgColor = '#fbb10f3d';
                                          $fontColor = '#cf8e09';
                                          $color1 = '#e8a807';
                                       }
                                       ?>
                                       <span style="color:<?php echo $color1; ?>"><b><?php echo $data; ?></b></span>
                                    </td>

                                 </tr>
                           <?php $i++;
                              }
                           } ?>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
         <!-- panel body ends-->
      </div>
   </div>
</div>