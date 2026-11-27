<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  require_once('../../new_header.php');
  include_once('../../approvalmatrixfunction.php');
  include_once('../../workflownotif.php');
?>

        <style>
          .glyphicon{
            line-height: 0 !important;
          }
          #signs{
            margin-top: 40px;
            text-align: center;
          }
          @media print {
            #printPageButton {
              display: none;
            }
          }
        </style>
        <title>PO Replan Details : Suryam Group</title>
          <div id="page-wrapper" style="margin-left: 0px; ">
            <h4 class="alert-success p-3 text-center"> <b>PURCHASE ORDER</b>
               <span class="float-right list_icon mt-1">
                  <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
              <div class="row">
                <div class="container" style="width: 100%;">
                  <form method="POST">
                    <div class="table-responsive">
                      <table class="table table-bordered table-hover" >
                        <?php
                          $ide = $_GET['id'];
                          $get_plan= mysqli_query($con,"SELECT x.total_sum_all,x.po_no,y.* FROM `prj_po_order` x, `pur_po_terms` y WHERE x.`id` = '$ide' AND x.`quote_no` = y.`quotn_id`" );
                          $fetch_plan = mysqli_fetch_object($get_plan);
                        ?>

                        <?php
                          $get_po_no = mysqli_fetch_object(mysqli_query($con,"SELECT po_no FROM `prj_po_order` WHERE `id` = ".$ide));
                          $chq_data = mysqli_fetch_object(mysqli_query($con,"SELECT a.chq_rqentryid,b.id,SUM(b.amount) as ttl_chq_amount FROM `chq_rqentry_apnd` a INNER JOIN `chq_rqentry` b ON a.chq_rqentryid = b.id WHERE `pono` = '$get_po_no->po_no' AND b.`aprvl_status`='3'"));
                          $ttl_chq = $chq_data->ttl_chq_amount;

                          $cash_data = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(y.pr_paid_amnt) AS ttl_cash_amount FROM fin_payment_entry x, fin_payment_entry_supplier y WHERE x.id= y.payent_id AND x.pay_approval_stat='2' AND x.trnscto = 'Supplier' AND y.ponum='$get_po_no->po_no'"));

                          $cash_data = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(c.payreq_amt) as ttl_cash_amount FROM `fin_payment_request` a INNER JOIN `fin_payment_request_supplier` b ON a.reqbyid = b.payreq_id INNER JOIN `fin_all_pay_request` c ON a.id = c.pay_request_id WHERE a.`status` = '1' AND c.`payreq_status`='1' AND b.`po_num`='$get_po_no->po_no'"));
                          $ttl_cash = $cash_data->ttl_cash_amount;

                          $get_amount = mysqli_fetch_object(mysqli_query($con,"SELECT x.* FROM `po_replan_amount` x WHERE `po_no` ='$get_po_no->po_no' ORDER BY id DESC LIMIT 1"));
                        ?>

                          <tr class="bg-dark">
                            <td>
                              <a href="#" class="text-primary fw-bolder" data-toggle="modal" data-id="<?= $ide ?>" data-target="#poopenmodal" onClick="openpomodal(<?= $ide ?>)"><b>PO Details (<?= $fetch_plan->po_no; ?>)</b></a>
                              <div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
                                 <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                       <div class="modal-header">
                                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                          <h5 class="modal-title"><p style="color: darkred;font-size:25px;">PO Details</p></h5>
                                       </div>
                                       <div class="modal-body">
                                       </div>
                                    </div>
                                 </div>
                              </div>
                            </td>
                            <td><b>Planning Amount</b></td>
                            <td><b>Paid Amount</b></td>
                            <td align="center"><b>Replanning Amount</b></td>
                            <td align="center"><b>Replanning Days</b></td>
                          </tr>
                          <tr>
                            <td>LC amount</td>
                            <td><?php echo $fetch_plan->lc_amnt; ?></td>
                            <td><?php echo '0.00'; ?></td>
                            <td>
                              <div class="input-group">
                                <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                                <input type="text" name="lc_amnt" id="lc_amnt" class="form-control" autocomplete="off" placeholder="Enter LG/BG Amount" value="<?= $get_amount->lc_amnt; ?>" readonly>
                              </div>
                            </td>
                            <td>
                              <div class="input-group">
                                <input type="number" name="lc_days" id="lc_days" class="form-control" autocomplete="off" placeholder="Enter Days" value="<?= $get_amount->lc_days; ?>" readonly>
                                <span class="input-group-addon"><b>Days</b></span>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>Cheque amount</td>
                            <td><?php echo $fetch_plan->chque_amnt; ?></td>
                            <td><?php echo $ttl_chq ? $ttl_chq : '0.00'; ?></td>
                            <td>
                              <div class="input-group">
                                <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                                <input type="text" name="chque_amnt" id="chque_amnt" class="form-control" autocomplete="off" placeholder="Cheque" readonly value="<?= $get_amount->chque_amnt; ?>">
                              </div>
                            </td>
                            <td>
                              <div class="input-group">
                                <input type="number" name="chque_days" id="chque_days" class="form-control" autocomplete="off" placeholder="Enter Days" value="<?= $get_amount->chque_days; ?>" readonly>
                                <span class="input-group-addon"><b>Days</b></span>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>Credit amount</td>
                            <td><?php echo $fetch_plan->crdt_amnt; ?></td>
                            <td><?php echo '0.00'; ?></td>
                            <td>
                              <div class="input-group">
                                <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                                <input type="text" name="crdt_amnt" id="crdt_amnt" class="form-control" autocomplete="off" placeholder="Credit Amount" value="<?= $get_amount->crdt_amnt; ?>" readonly>
                              </div>
                            </td>
                            <td>
                              <div class="input-group">
                                <input type="number" name="crdt_days" id="crdt_days" class="form-control" autocomplete="off" placeholder="Enter Days" value="<?= $get_amount->crdt_days; ?>" readonly>
                                <span class="input-group-addon"><b>Days</b></span>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td>Advance amount</td>
                            <td><?php echo $fetch_plan->advnc_amt; ?></td>
                            <td><?php echo '0.00'; ?></td>
                            <td>
                              <div class="input-group">
                                <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                                <input type="text" name="advnc_amt" id="advnc_amt" class="form-control" autocomplete="off" placeholder="Enter Advance Amount" value="<?= $get_amount->advnc_amt; ?>" readonly>
                              </div>
                            </td>
                            <td></td>
                          </tr>
                          <tr>
                            <td>Interim amount</td>
                            <td><?php echo $fetch_plan->intrm_amt; ?></td>
                            <td><?php echo '0.00'; ?></td>
                            <td>
                              <div class="input-group">
                                <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                                <input type="text" name="intrm_amt" id="intrm_amt" class="form-control" autocomplete="off" placeholder="Enter Interim Amount" value="<?= $get_amount->intrm_amt; ?>" readonly>
                              </div>
                            </td>
                            <td></td>
                          </tr>
                          <tr>
                            <td>Final amount</td>
                            <td><?php echo $fetch_plan->final_amt; ?></td>
                            <td><?php echo '0.00'; ?></td>
                            <td>
                              <div class="input-group">
                                <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                                <input type="text" name="final_amt" id="final_amt" class="form-control" placeholder="Enter Final Amount" autocomplete="off" value="<?= $get_amount->final_amt; ?>" readonly>
                              </div>
                            </td>
                            <td></td>
                          </tr>
                          <tr>
                            <td>Total Cash</td>
                            <td><?php echo $ttl_cash; ?></td>
                            <td><?php echo $ttl_cash ? $ttl_cash : '0.00'; ?><input type="hidden" id="ttl_paid_cash_amt"  name="ttl_paid_cash_amt" value="<?php echo $ttl_cash;?>" /></td>
                            <td>
                              <div class="input-group">
                                <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                                <input type="text" name="ttl_amt" id="ttl_paid_cash_amt1" class="form-control" placeholder="Total Cash Amount" autocomplete="off" value="<?= $get_amount->crdt_amnt+$get_amount->advnc_amt+$get_amount->intrm_amt+$get_amount->final_amt; ?>" readonly>
                              </div>
                            </td>
                            <td></td>
                          </tr>
                          <tr>
                            <td>Total amount</td>
                            <td><?php echo $fetch_plan->total_sum_all; ?></td>
                            <td><?php echo $ttl_cash+$ttl_chq ? $ttl_cash+$ttl_chq : '0.00'; ?></td>
                            <td>
                              <div class="input-group">
                                <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                                <input type="text" name="ttl_amt" id="ttl_replanning_amt" class="form-control" placeholder="Total Replanning Amount" autocomplete="off" value="<?= $get_amount->total_sum_all; ?>" readonly>
                              </div>
                            </td>
                            <td></td>
                          </tr>

                      </table>
                    </div>
                  </form>
                  <h4 class="alert-success p-3 text-center"><b>REPLANNING AMOUNT LIST</b></h4>
                  <?php
                    $get_amount= mysqli_query($con,"SELECT x.*,y.`fullname` FROM `po_replan_amount` x,`mstr_emp` y WHERE `po_no` ='$get_po_no->po_no' AND x.`created_by`=y.`id` ORDER BY created_on DESC");
                  ?>
                    <table class="table table-striped table-bordered table-hover w-100">
                      <thead>
                        <tr class="bg-dark">
                          <th>Sl No.</th>
                          <th>LC Amount</th>
                          <th>LC Days</th>
                          <th>Cheque Amount</th>
                          <th>Cheque Days</th>
                          <th>Credit Amount</th>
                          <th>Credit Days</th>
                          <th>Advance Amount</th>
                          <th>Interim Amount</th>
                          <th>Final Amount</th>
                          <th>Total Cash</th>
                          <th>Created Date & Time</th>
                          <th>Created By</th>
                          <th>Status</th>
                          <th>Operation</th>
                        </tr>
                      </thead>
                      <?php
                        if(mysqli_num_rows($get_amount) > 0){
                      ?>
                      <tbody>
                        <?php
                          $i = 1;
                          while($fetch_replan = mysqli_fetch_object($get_amount)){
                        ?>
                          <tr>
                            <td><?= $i ;?></td>
                            <td><?= $fetch_replan->lc_amnt ;?></td>
                            <td><?= $fetch_replan->lc_days ;?></td>
                            <td><?= $fetch_replan->chque_amnt ;?></td>
                            <td><?= $fetch_replan->chque_days ;?></td>
                            <td><?= $fetch_replan->crdt_amnt ;?></td>
                            <td><?= $fetch_replan->crdt_days ;?></td>
                            <td><?= $fetch_replan->advnc_amt ;?></td>
                            <td><?= $fetch_replan->intrm_amt ;?></td>
                            <td><?= $fetch_replan->final_amt ;?></td>
                            <td><?= $fetch_replan->crdt_amnt+$fetch_replan->advnc_amt+$fetch_replan->intrm_amt+$fetch_replan->final_amt ;?></td>
                            <td><?= date("d-m-Y g:i A", strtotime($fetch_replan->created_on)) ;?></td>
                            <td><?= $fetch_replan->fullname ;?></td>
                            <td>
                              <?php
                                if($fetch_replan->approval_status == 4){
                                  echo "<button>Hold</button>";
                                }elseif($fetch_replan->approval_status == 0){
                                  echo "<button>Raise</button>";
                                }elseif($fetch_replan->approval_status == 6){
                                  echo "<button>Reject</button>";
                                }elseif($fetch_replan->approval_status == 3){
                                  echo "<button>Recheck Request</button>";
                                }elseif($fetch_replan->approval_status == 2){
                                  echo "<button>Pending</button>";
                                }elseif($fetch_replan->approval_status == 1){
                                  echo "<button>Final Approval</button>";
                                }
                              ?>
                            </td>
                            <td>
                              <!-- Button trigger modal -->
                              <button type="button" class="btn btn-primary" data-toggle="modal" onClick="openporeplanmodal(<?= $ide ?>,<?=$fetch_replan->id?>)" 
                              data-id="<?= $fetch_replan->id ?>" data-target="#exampleModal"><i class="fa-solid fa-eye"></i> VIEW</button>
                              <!-- Modal -->
                              <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                  <div class="modal-content">
                                    
                                    <div class="modal-header">
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                      <h5 class="modal-title" id="exampleModalLabel" style="color: darkred;font-size:25px;text-align:center;"><span>PO Details</span></h5>
                                    </div>
                                    <div class="modal-body">
                                      
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </td>
                          </tr>
                        <?php $i++; } ?>
                      </tbody>
                    <?php } else { ?>
                      <tbody><tr><td colspan='15' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td></tr></tbody>
                    <?php } ?>
                    </table>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                       <div class="panel-heading bg-dark">
                          <h5 class="fw-bolder m-0">Recent Approver Action Message:</h5>
                       </div>
                       <div class="panel-body">
                          <div class="panel-group" id="accordion">
                             <div class="panel panel-default">
                                <div class="panel-heading">
                                   <h4 class="panel-title">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>&nbsp;&nbsp;&nbsp; Status Details :</a>
                                   </h4>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in">
                                   <div class="panel-body p-1">
                                      <div class="table-responsive">
                                        <table class="table table-striped table-bordered mb-0">
                                            <thead>
                                              <tr class="bg-success">
                                                  <th style="width: 73px;">Sl.NO</th>
                                                  <th>Status</th>
                                                  <th>Action By</th>
                                                  <th>Creation Date & Time</th>
                                                  <th>Message</th>
                                                  <th>IP Address</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                              <?php
                                                  $get_amount= mysqli_query($con,"SELECT id FROM `po_replan_amount` WHERE `po_no` ='$get_po_no->po_no'");
                                                  $ch = mysqli_fetch_object($get_amount);

                                                  $query_action = mysqli_query($con , "SELECT * FROM po_replan_amount_history WHERE replan_id = '$ch->id' ORDER BY `id` DESC");

                                                    $i=1;
                                                  while($fatch=mysqli_fetch_object($query_action)){
                                                  ?>
                                              <tr>
                                                  <td><?php echo $i;?></td>
                                                  <td class="text-warning2 fw-bolder">
                                                    <?php
                                                        if($fatch->stage_remark == NULL){
                                                          if($fatch->approval_status == 4){ echo "Hold";
                                                          }else if($fatch->approval_status == 0){ echo "Initial";
                                                          }else if($fatch->approval_status == 6){ echo "Reject";
                                                          }else if($fatch->approval_status == 3){ echo "Recheck Request";
                                                          }else if($fatch->approval_status == 2){echo "Approve";
                                                          }else if($fatch->approval_status == 1){echo "Final Approval";
                                                          }else { echo $fatch->massages; }
                                                        } else {
                                                          echo $fatch->stage_remark;
                                                        }
                                                    ?>
                                                  </td>
                                                  <td><?php  $empdetailsm = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$fatch->raise_prsn'");
                                                    $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                  <td><?php $new_date_created_on = date('d-m-Y g:i A', strtotime($fatch->created_on)); echo $new_date_created_on ?></td>
                                                  <td><?php echo $fatch->message;?></td>
                                                  <td><?php echo $fatch->ip_address;?></td>
                                              </tr>
                                              <?php $i++; } ?>
                                            </tbody>
                                        </table>
                                      </div>
                                   </div>
                                </div>
                             </div>
                          </div>
                       </div>
                    </div>
                 </div>
              </div>
          </div>

        <?php require_once('../../new_footer.php'); ?>
<script>
  function openpomodal(poid){
    $.ajax({
          type: 'POST',
          url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
          data: { poid : poid },
          cache: false,
          success: function(html){
            $("#poopenmodal").find(".modal-body").empty();
            $("#poopenmodal").find(".modal-body").append(html);
        }
    });
  }

  function openporeplanmodal(poid,replan_id){
    $.ajax({
          type: 'POST',
          url: "<?php echo SITE_URL; ?>/basic/purchase/panel/poreplandeatilsreturn.php",
          data: { poid : poid ,replan_id : replan_id},
          cache: false,
          success: function(html){
            $("#exampleModal").find(".modal-body").empty();
            $("#exampleModal").find(".modal-body").append(html);
        }
    });
  }
</script>
