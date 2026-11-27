<?php include("../../config.php");include('../../approvalmatrixfunction.php');  ?>
<?php session_start(); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<!-- used for top scroll -->
<style>
   .dataTables_scrollBody {
   transform:rotateX(180deg);
   }
   .dataTables_scrollBody table {
   transform:rotateX(180deg);
   }
</style>
<script>
  $(document).ready(function() {
    $('#pays').DataTable({
      pagingType: "full_numbers",
      // stateSave: true
    }); 
  });
</script>
<div class ="row">
   <div class="col-lg-12">
      <div class="panel panel-default">
         <div class="panel-body">
            <div class="tab-content">
               <div class="tab-pane fade active in" id="tab-primary-2">
                  <div class="table-responsive">
                     <table class="table table-striped table-bordered" id="pays">
                        <thead>
                           <tr>
                              <th>Operations</th>
                              <th>#</th>
                              <th>Request No</th>
                              <th>Request By</th>
                              <th>Request Date</th>
                              <th>Request Amount</th>
                              <th>Amount Type</th>
                              <th>Party Name</th>
                              <th>Sub-Project</th>
                              <th>Order No</th>
                           </tr>
                        </thead>
                        <tbody>
                              <?php 
                                /*$paystat = "(x.`payreq_status`='4')";
                                $url = 'finance/payapproval_vendor.php';
                                $menuid = getMenuById($con,$url);
                                $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$_SESSION[ERP_SESS_ID]."'";
                               $res = mysqli_query($con, $sql);
                                $stage_details = mysqli_fetch_object($res);
                                $stage_no = $stage_details->stage_no;
                                if($stage_no != 0){
                                    $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` ASC";
                                }else{
                                    $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` ASC";
                                }*/
                                $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$_SESSION[ERP_SESS_ID]."' AND w.payreq_status='4' AND a.request_for = 'Vendor'";
                                $res = mysqli_query($con, $sql);
                                $count = mysqli_num_rows($res);
                                if ($count > 0) {
                                $i = 1;
                                while ($row = mysqli_fetch_object($res)) {
                              ?>
                           <tr>
                              <td style="vertical-align: middle;">
                                 <a href="../finance/payment/vwpayrequest.php?id=<?php echo $row->pay_request_id; ?>&reqid=<?php echo $row->id; ?>&types=pendings" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Review</b></a>
                              </td>
                              <td style="vertical-align: middle;"><?php echo $i; ?></td>
                              <td style="vertical-align: middle;">
                                 <?php 
                                    if ($row->is_multiple_prnum == 0) {
                                      echo $row->pr_num;
                                    }
                                    else {
                                      $prnums = explode('#', $row->pr_num);
                                      foreach ($prnums as $key => $value) {
                                        echo "<li>".$value."</li>";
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
                              <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
                              <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
                              <td style="vertical-align: middle;">
                                 <?php 
                                    $partynm = $row->party_name;
                                    if ($row->request_for == "Vendor") {
                                      $getpnm = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$partynm'");
                                      $pnm = mysqli_fetch_object($getpnm);
                                      echo $pnm->vendor_name;
                                    }
                                    ?>
                              </td>
                              <td style="vertical-align: middle;">
                                 <?php 
                                    $spnmid = $row->sub_prj;
                                    $getspnm = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spnmid'");
                                    $spnm = mysqli_fetch_object($getspnm);
                                    echo $spnm->spname;
                                    ?>
                              </td>
                              <td style="vertical-align: middle;"><?php echo $row->order_num; ?></td>
                           </tr>
                           <?php $i++; } } else { ?>
                           <tr align='center'>
                              <td colspan="14">No Records Found</td>
                           </tr>
                           <?php } ?>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
            <!-- uy -->
            <!-- /.table-responsive -->
         </div>
         <!-- panel body ends-->
      </div>
   </div>
</div>