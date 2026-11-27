<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  require_once('../../new_header.php');
  include_once('../../approvalmatrixfunction.php');
  include_once('../../workflownotif.php');
?>

<?php
  $ip_address = $_SERVER['REMOTE_ADDR'];
  if (isset($_POST["rfqsbmt"])) {
    // echo '<pre>';print_r($_POST);exit;
    $total_sum_all = $_POST["p_amount"];
    $po_no = $_POST["po_no"];

    $raise_prsn = $_SESSION['ERP_SESS_ID'];

    if (!$_POST["lc_amnt"] == "") {
      $lc_amnt = $_POST["lc_amnt"];
    } else {
      $lc_amnt = "0.00";
    }
    $lc_days = $_POST["lc_days"];
    if (!$_POST["chque_amnt"] == "") {
      $chque_amnt = $_POST["chque_amnt"];
    } else {
      $chque_amnt = "0.00";
    }
    $chque_days = $_POST["chque_days"];
    if (!$_POST["crdt_amnt"] == "") {
      $crdt_amnt = $_POST["crdt_amnt"];
    } else {
      $crdt_amnt = "0.00";
    }
    $crdt_days = $_POST["crdt_days"];
    if (!$_POST["advnc_amt"] == "") {
      $advnc_amt = $_POST["advnc_amt"];
    } else {
      $advnc_amt = "0.00";
    }
    if (!$_POST["intrm_amt"] == "") {
      $intrm_amt = $_POST["intrm_amt"];
    } else {
      $intrm_amt = "0.00";
    }
    if (!$_POST["final_amt"] == "") {
      $final_amt = $_POST["final_amt"];
    } else {
      $final_amt = "0.00";
    }
    $created_on = date("Y-m-d H:i:s");

    $get_amount= mysqli_query($con,"SELECT p.`id` AS pid,p.`approval_status` FROM `prj_po_order` y,`po_replan_amount` p WHERE y.`po_no` = p.`po_no` AND y.`id` = '".$_GET['id']."' ORDER BY p.`created_on` DESC LIMIT 1");
    $res_amount = mysqli_fetch_object($get_amount);
      if($res_amount->approval_status != '3'){
        $newpoquery = "INSERT INTO `po_replan_amount`(`po_no`, `total_sum_all`, `lc_amnt`, `lc_days`, `chque_amnt`, `chque_days`, `crdt_amnt`, `crdt_days`, `advnc_amt`, `intrm_amt`, `final_amt`, `approval_status`, `approval_stage`, `created_on`, `created_by`,`approve_by`, `status`) VALUES ('$po_no', '$total_sum_all', '$lc_amnt', '$lc_days', '$chque_amnt', '$chque_days', '$crdt_amnt', '$crdt_days', '$advnc_amt', '$intrm_amt','$final_amt', '0', '0', '$created_on', '$raise_prsn','0','1')";
        $sql = mysqli_query($con, $newpoquery);

        if($sql){
          $last_ins_id = mysqli_insert_id($con);
          $newpohstryquery = "INSERT INTO `po_replan_amount_history`(`replan_id`, `raise_prsn`, `approval_status`, `approval_stage`, `stage_remark`, `message`, `ip_address`, `created_on`, `status`) VALUES ('$last_ins_id', '$raise_prsn', '0', '0', 'Raise', 'Replanning Amount Raised', '$ip_address', '$created_on','1')";
          $sqlhstry = mysqli_query($con, $newpohstryquery);

            $created_on = date('Y-m-d H:i:s');
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'purchase/panel/po_replan_approval.php';
            $menuid = getMenuById($con, $url);
            $stage_no = 0;
            $status = 0;
            $qry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$raise_prsn'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $raise_prsn);

            $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$sessionid);

            $notificationmsg = "New Replan PO(".$po_no.") Amount is Created  by :  " .$_SESSION['ERP_SESS_FULLNAME'] . " and pending for Approval in your side. ";

             //notification msg
            saveNotice($con, $last_ins_id,"Replan PO Amount", '', $url, '', $notificationmsg, $reciever, $sessionid, $created_on);
            // echo "<script>window.location.href = 'po_amount_list.php'</script>";
        }
      } else if($res_amount->approval_status = '3'){
        $updstat = mysqli_query($con, "UPDATE `po_replan_amount` SET `lc_amnt`='$lc_amnt' , `lc_days`='$lc_days', `chque_amnt`='$chque_amnt', `chque_days`='$chque_days', `crdt_amnt`='$crdt_amnt', `crdt_days`='$crdt_days', `advnc_amt`='$advnc_amt', `intrm_amt`='$intrm_amt', `final_amt`='$final_amt', `approval_status`='0',`approval_stage`='0',`approve_by` = '0' WHERE `id`='$res_amount->pid'");

        if($updstat){
          $last_ins_id = $res_amount->pid;
          $newpohstryquery = "INSERT INTO `po_replan_amount_history`(`replan_id`, `raise_prsn`, `approval_status`, `approval_stage`, `stage_remark`, `message`, `ip_address`, `created_on`, `status`) VALUES ('$last_ins_id', '$raise_prsn', '0', '0', 'Verified', 'Replanning Amount Verified', '$ip_address', '$created_on','1')";
          $sqlhstry = mysqli_query($con, $newpohstryquery);

            $created_on = date('Y-m-d H:i:s');
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'purchase/panel/po_replan_approval.php';
            $menuid = getMenuById($con, $url);
            $stage_no = 0;
            $status = 0;
            $qry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$raise_prsn'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $raise_prsn);

            $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '',$sessionid);

            $notificationmsg = "New Replan PO Amount is Verified  by :  " .$_SESSION['ERP_SESS_FULLNAME'] . " and pending for Approval in your side. ";

             //notification msg
            saveNotice($con, $last_ins_id,"Replan PO(".$po_no.") Amount", '', $url, '', $notificationmsg, $reciever, $sessionid, $created_on);
            // echo "<script>window.location.href = 'po_amount_list.php'</script>";

        }

      }
            echo "<script>window.location.href = 'po_amount_list.php'</script>";

  }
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
        <title>PO Replan Form Details : Suryam Group</title>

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

                          // $cash_data = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(c.payreq_amt) as ttl_cash_amount FROM `fin_payment_request` a INNER JOIN `fin_payment_request_supplier` b ON a.reqbyid = b.payreq_id INNER JOIN `fin_all_pay_request` c ON a.id = c.pay_request_id WHERE a.`status` = '1' AND c.`payreq_status`='2' AND b.`po_num`='$get_po_no->po_no'"));

                          $cash_data = mysqli_fetch_object(mysqli_query($con,"SELECT SUM(y.pr_paid_amnt) AS ttl_cash_amount FROM fin_payment_entry x, fin_payment_entry_supplier y WHERE x.id= y.payent_id AND x.pay_approval_stat='2' AND x.trnscto = 'Supplier' AND y.ponum='$get_po_no->po_no'"));
                          $ttl_cash = $cash_data->ttl_cash_amount;
                        ?>

                          <input type="hidden" name="p_amount" id="total_sum_all" value="<?= $fetch_plan->total_sum_all; ?>">
                          <input type="hidden" name="c_amount" id="paid_cheque_amount" value="<?= $ttl_chq; ?>">
                          <input type="hidden" name="csh_amount" id="paid_cash_amount" value="<?= $ttl_cash; ?>">
                          <input type="hidden" name="po_no" value="<?= $get_po_no->po_no; ?>">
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
                                <input type="text" name="lc_amnt" id="lc_amnt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Enter LG/BG Amount" value="<?php if (
                                    isset($ide)
                                ) {
                                    echo $fetch_plan->total_sum_all;
                                } ?>">
                              </div>
                            </td>
                            <td>
                              <div class="input-group">
                                <input type="number" name="lc_days" id="lc_days" class="form-control" autocomplete="off" placeholder="Enter Days" value="">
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
                                <input type="text" name="chque_amnt" id="chque_amnt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Cheque" readonly value="">
                              </div>
                            </td>
                            <td>
                              <div class="input-group">
                                <input type="number" name="chque_days" id="chque_days" class="form-control" autocomplete="off" placeholder="Enter Days" value="">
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
                                <input type="text" name="crdt_amnt" id="crdt_amnt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Credit Amount" value="" readonly>
                                <input type="hidden" name="crdt_amnt_hddn" id="crdt_amnt_hddn" class="form-control"  value="">
                              </div>
                            </td>
                            <td>
                              <div class="input-group">
                                <input type="number" name="crdt_days" id="crdt_days" class="form-control" autocomplete="off" placeholder="Enter Days" value="">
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
                                <input type="text" name="advnc_amt" id="advnc_amt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Enter Advance Amount" value="" readonly>
                                <input type="hidden" name="advnc_amt_hddn" id="advnc_amt_hddn" class="form-control" placeholder="Enter Advance Amount" value="" >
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
                                <input type="text" name="intrm_amt" id="intrm_amt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Enter Interim Amount" value="" readonly>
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
                                <input type="text" name="final_amt" id="final_amt" class="form-control" placeholder="Enter Final Amount" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" value="" readonly>
                                 <input type="hidden" name="final_amt_hddn" id="final_amt_hddn" class="form-control" placeholder="Enter Final Amount" autocomplete="off" value="">
                              </div>
                            </td>
                            <td></td>
                          </tr>
                          <tr>
                            <td>Total Cash</td>
                            <td><?php echo $fetch_plan->crdt_amnt+$fetch_plan->advnc_amt+$fetch_plan->intrm_amt+$fetch_plan->final_amt; ?></td>
                            <td><?php echo $ttl_cash ? $ttl_cash : '0.00'; ?><input type="hidden" id="ttl_paid_cash_amt"  name="ttl_paid_cash_amt" value="<?php echo $ttl_cash;?>" /></td>
                            <td>
                              <div class="input-group">
                                <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                                <input type="text" name="ttl_amt" id="ttl_paid_cash_amt1" class="form-control" placeholder="Total Cash Amount" autocomplete="off" value="" readonly>
                              </div>
                              <span class="fw-bolder text-danger" id="err"></span>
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
                                <input type="text" name="ttl_amt" id="ttl_replanning_amt" class="form-control" placeholder="Total Replanning Amount" autocomplete="off" value="" readonly>
                              </div>
                            </td>
                            <td id='balanchChk'>
                              <input type="submit" name="rfqsbmt" id="rfqsbmt" value="SUBMIT" class="btn btn-success float-right">
                            </td>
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
                          <th>Created Date</th>
                          <th>Created By</th>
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
                            <td><?= date('d-m-Y g:i A', strtotime($fetch_replan->created_on)) ;?></td>
                            <td><?= $fetch_replan->fullname ;?></td>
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
                      <tbody><tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td></tr></tbody>
                    <?php } ?>
                    </table>
                </div>
              </div>
          </div>

        <?php require_once('../../new_footer.php'); ?>

  <script>
    function nwgetValues2(obj) {
      var po_amnt = $('#total_sum_all').val();
      if( parseFloat(obj) > parseFloat(po_amnt)){
        alert("Replanning amount Can't Be Greater Than PO Amount.");
        // return false;
      }
    }

    function getTotalCash(){
      var paid_cash_amnt = $('#ttl_paid_cash_amt').val();
      var crdt_amnt = parseFloat($("#crdt_amnt").val());
      var advnc_amt = parseFloat($("#advnc_amt").val());
      var intrm_amt = parseFloat($("#intrm_amt").val());
      var final_amt = parseFloat($("#final_amt").val());

      crdt_amnt = isNaN(crdt_amnt) ? 0 : crdt_amnt;
      advnc_amt = isNaN(advnc_amt) ? 0 : advnc_amt;
      intrm_amt = isNaN(intrm_amt) ? 0 : intrm_amt;
      final_amt = isNaN(final_amt) ? 0 : final_amt;

      var ttl_cash_amount = crdt_amnt + +advnc_amt + +intrm_amt + +final_amt;
      $('#ttl_paid_cash_amt1').val(ttl_cash_amount);
      if(parseFloat(ttl_cash_amount) < parseFloat(paid_cash_amnt)){
        $("#err").text("Total Cash Amount shouldn't be less than Paid Cash Amount()");
        $("#rfqsbmt").prop('disabled', true);

      } else {
        $("#err").text("");
        $("#rfqsbmt").prop('disabled', false);
      }
    }

    function getTotalReplanningAmount(){

      var po_amnt = $('#total_sum_all').val();

      var lc_amnt = parseFloat($("#lc_amnt").val());
      var chque_amnt = parseFloat($("#chque_amnt").val());
      var crdt_amnt = parseFloat($("#crdt_amnt").val());
      var advnc_amt = parseFloat($("#advnc_amt").val());
      var intrm_amt = parseFloat($("#intrm_amt").val());
      var final_amt = parseFloat($("#final_amt").val());

      lc_amnt = isNaN(lc_amnt) ? 0 : lc_amnt;
      chque_amnt = isNaN(chque_amnt) ? 0 : chque_amnt;
      crdt_amnt = isNaN(crdt_amnt) ? 0 : crdt_amnt;
      advnc_amt = isNaN(advnc_amt) ? 0 : advnc_amt;
      intrm_amt = isNaN(intrm_amt) ? 0 : intrm_amt;
      final_amt = isNaN(final_amt) ? 0 : final_amt;

      var ttl_replanning = lc_amnt + +chque_amnt + +crdt_amnt + +advnc_amt + +intrm_amt + +final_amt;

      $('#ttl_replanning_amt').val(ttl_replanning);
      if(ttl_replanning != parseFloat(po_amnt)){
        alert("Replanning Amount should be equal to Planning Amount");
        $("#balanchChk").html('<input type="button" name="rfqsbmt" id="rfqsbmt" value="SUBMIT" class="btn btn-danger float-right">');
      } else {
        $("#balanchChk").html('<input type="submit" name="rfqsbmt" id="rfqsbmt" value="SUBMIT" class="btn btn-success float-right">');
      }
      return getTotalCash();
    }
  </script>

  <script>
    $(document).ready(function(){
      var po_amnt = $('#total_sum_all').val();
      $("#lc_amnt").val(po_amnt);
      $('#chque_amnt').attr('readonly', true);
      $('#chque_days').attr('readonly', true);
      $('#crdt_amnt').attr('readonly', true);
      $('#crdt_days').attr('readonly', true);
      $('#advnc_amt').attr('readonly', true);
      $('#final_amt').attr('readonly', true);
      $('#intrm_amt').attr('readonly', true);
      $("#chque_amnt").val('');
      $('#chque_days').val('');
      $("#crdt_amnt").val('');
      $("#crdt_days").val('');
      $("#advnc_amt").val('');
      $("#intrm_amt").val('');
      $("#final_amt").val('');

      var pd_chq = $("#paid_cheque_amount").val();
      var pd_csh = $("#paid_cash_amount").val();
      $("#lc_amnt").val(po_amnt - (pd_chq + pd_csh));
      $("#chque_amnt").val(pd_chq);
      $("#crdt_amnt").val(pd_csh);
      // getTotalCash();
      getTotalReplanningAmount();

      var pd_chq = $("#paid_cheque_amount").val();
      $("#chque_amnt").on("change", function(){
        var amount = $(this).val();
        if(parseFloat(amount) < parseFloat(pd_chq)){
            alert("Cheque Amount must be at least "+pd_chq);
            $('#crdt_amnt').attr('readonly', true);
            $('#crdt_days').attr('readonly', true);
            $('#advnc_amt').attr('readonly', true);
            $('#final_amt').attr('readonly', true);
            $('#intrm_amt').attr('readonly', true);
            $("#chque_amnt").val('');
            $('#chque_days').val('');
            $("#crdt_amnt").val('');
            $("#crdt_days").val('');
            $("#advnc_amt").val('');
            $("#intrm_amt").val('');
            $("#final_amt").val('');
            $("#rfqsbmt").prop('disabled', true);
        } else {
            $("#rfqsbmt").prop('disabled', false);
        }
        // getTotalCash();
        getTotalReplanningAmount();
      });

      $("#lc_amnt").keyup(function(){
        var chque_amnt = parseFloat($("#lc_amnt").val());
        var crdt_amnt = parseFloat($("#crdt_amnt").val());
        var po_amnt = $("#total_sum_all").val();
        $('#chque_amnt').removeAttr('readonly');
        $('#chque_days').removeAttr('readonly');
        if(crdt_amnt > 0){
          var nw_amnt = po_amnt - (chque_amnt + crdt_amnt)
        } else {
          var nw_amnt = po_amnt - chque_amnt;
        }
        $("#chque_amnt").val(nw_amnt);
        // getTotalCash();
        getTotalReplanningAmount();
      })

      $("#chque_amnt").keyup(function(){
        var chq_amnt = $("#chque_amnt").val();
        var lc_amt = $("#lc_amnt").val();
        var po_amnt = $("#total_sum_all").val();
        var po_amnt2 = po_amnt - lc_amt;
        var nw_amnt = po_amnt2 - chq_amnt;
        $("#crdt_amnt_vw").show();
        $("#crdt_days_vw").show();
        $('#crdt_amnt').removeAttr('readonly');
        $('#crdt_days').removeAttr('readonly');
        $("#crdt_amnt_hddn").val(nw_amnt);
        $("#crdt_amnt").val(nw_amnt);
        // getTotalCash();
        getTotalReplanningAmount();
      })

      $("#crdt_amnt").keyup(function(){
        var crdt_amnt_cal =  $("#crdt_amnt").val();
        var crdt_nw =  $("#crdt_amnt_hddn").val();
        var amnt = crdt_nw - crdt_amnt_cal;
        $("#advnc_amt_vw").show();
        $("#intrm_amt_vw").show();
        $("#final_amt_vw").show();
        $('#advnc_amt').removeAttr('readonly');
        $("#advnc_amt").val(amnt);
        $("#advnc_amt_hddn").val(amnt);
        // getTotalCash();
        getTotalReplanningAmount();
      })

      $("#advnc_amt").keyup(function(){
        var advnc_amt_cal =  $("#advnc_amt").val();
        var advnc_amt_nw =  $("#advnc_amt_hddn").val();
        var amnt_adv = advnc_amt_nw - advnc_amt_cal;
        $('#intrm_amt').removeAttr('readonly');
        $("#final_amt").val(amnt_adv);
        $("#final_amt_hddn").val(amnt_adv);
        // getTotalCash();
        getTotalReplanningAmount();
      })

      $("#intrm_amt").keyup(function(){
        var fnl =  $("#final_amt_hddn").val();
        var intrm  =  $("#intrm_amt").val();
        var calc = fnl - intrm;
        $("#final_amt").val(calc);
        // getTotalCash();
        getTotalReplanningAmount();
      })

    })
  </script>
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