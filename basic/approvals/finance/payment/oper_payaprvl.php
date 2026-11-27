<?php 
include("../../../config.php"); 
include('../../../approvalmatrixfunction.php');
session_start(); ?>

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
  // used for top scroll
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
        <!-- uy -->
          <div class="tab-content">
            <div class="tab-pane fade active in" id="tab-primary-2">
              <div class="table-responsive">
                <table class="table table-striped table-bordered" id="pays">
                  <thead>
                    <tr> 
                      <th>Operations</th>
                      <th>#</th>
                      <th>Organisation</th>
                      <th>Request For</th>
                      <th>Request Number</th>
                      <th>Request Date</th>
                      <th>Request Amount</th>
                      <th>Request By</th>
                      <th>Creditor Name</th>
                      <th>Project Name</th>
                      <th>Business Unit</th>
                      <th>Status</th>
                      <th>Status Details</th>
                    </tr>
                  </thead> 
                  <tbody>
                    <?php
                      $query = mysqli_query($con , "SELECT * FROM fin_all_pay_request WHERE request_for='Operator' AND (payreq_status = '1' || payreq_status = '2') ORDER BY `id` DESC");
                      while($row=mysqli_fetch_object($query)){
                        $stage_no = $row->current_aprvl_stage;//stage no
                        $stat = $row->payreq_status;
                        $url = 'finance/payapproval_rent.php';
                        $menuid = getMenuById($con,$url);// provide menu id
                        $action_button_show = checkbutton($con,$menuid,$stage_no,$stat,'','','','','','','','','',$row->payreq_by_id);
                        $empdtls = explode(',',$action_button_show);
                        $sessionid = $_SESSION[ERP_SESS_ID];
                        if(in_array($sessionid, $empdtls)){
                          $datefomat = getDateFormat($con);
                          $dts = date($datefomat,strtotime($row->payreq_dt));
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
                        <td style="vertical-align: middle;"><?php echo $row->request_for; ?></td>
                        <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
                        <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
                        <td style="vertical-align: middle;">
                          <?php 
                            $partynm = $row->party_name;
                            echo $partynm;
                          ?>
                        </td>
                        <td style="vertical-align: middle;">
                          <?php 
                          if ($row->is_multiple_prnum == 0) {
                              echo $row->sub_prj;
                            }
                            else {
                              $sbprjs = explode('#', $row->sub_prj);
                              foreach ($sbprjs as $key => $value) {
                                echo "<li>".$value."</li>";
                              }
                            }
                          ?>
                        </td>
                        <td style="vertical-align: middle;">
                          <?php 
                            if ($row->is_multiple_prnum == 0) {
                              echo $row->bms;
                            }
                            else {
                              $bmss = explode('#', $row->bms);
                              foreach ($bmss as $key => $value) {
                                echo "<li>".$value."</li>";
                              }
                            }
                          ?>
                        </td>
                        <td style="vertical-align: middle;"><?php echo $row->order_num; ?></td>
                        <td>
                            <?php
                            if($stat == '0'){
                                $status = 'Request Raised';
                                $color = 'color:Orange';
                            }else{
                                $status =  getstatus($con,'fin_payreq_aprvl_msg','allpayreqid',$fetch->id,'stage_remark','payreq_status');
                                $color = 'color:blue';
                            }
                            ?>
                        <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                        </td>
                      </tr>
                 <?php $i++; }}?>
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
