<?php 
include("../../config.php");
include('../../approvalmatrixfunction.php');
session_start(); 
?>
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
<?php  
function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
  {
  	$sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
  	 while ($fetchs = mysqli_fetch_object($sqlqry)) 
  	 {
  		 $returnfld = $fetchs->$scrchfld;
  	 }
  	 return $returnfld;
  }
?>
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
                      <th>Request No</th>
                      <th>Request By</th>
                      <th>Request Date</th>
                      <th>Request Amount</th>
                      <th>Party Name</th>
                      <th>Status</th>
                    </tr>
                  </thead> 
                  <tbody>
                  <?php
                        $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$_SESSION[ERP_SESS_ID]."' AND w.payreq_status='4' AND a.request_for = 'Withdraw'";
                        $res = mysqli_query($con, $sql);
                        $count = mysqli_num_rows($res);
                        if ($count > 0) {
                        $i = 1;
                        while ($row = mysqli_fetch_object($res)) {
                            $stat = $row->payreq_status;
                            if ($stat == '0') {
                                  $status = 'Request Raised';
                                  $color = 'color: Orange';
                            } else {
                                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $row->id, 'stage_remark', 'payreq_status');
                                  $color = 'color: blue';
                            }
                  ?>

                    <tr>
                      <td style="vertical-align: middle;">
                        <a href="../finance/payment/vwpayrequest.php?id=<?php echo $row->pay_request_id; ?>&reqid=<?php echo $row->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Review</b></a>
                      </td>
                      <td style="vertical-align: middle;"><?php echo $i; ?></td>
                      <td style="vertical-align: middle;">
                        <?php echo $row->pr_num;?>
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
                      <td style="vertical-align: middle;">
                        <?php 
                          $partynm = $row->party_name;
                          echo $partynm;
                        ?>
                      </td>
                      <td style="font-weight: bolder; vertical-align: middle;">
                           <?php
                              $stat = $row->payreq_status;
                              if($stat == '0'){
                                  $status = 'Request Raised';
                                  $color = 'color:Orange';
                              }else{
                                  $status =  getstatus($con,'fin_payreq_aprvl_msg','allpayreqid',$fetch->id,'stage_remark','payreq_status');
                                  $color = 'color:blue';
                              }?>
                           <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                        </td>
                    </tr>
                  <?php $i++; } } else { ?>
                    <tr align='center'>
                      <td colspan="14">No Records Found</td>
                    </tr>
                  <?php }?>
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
