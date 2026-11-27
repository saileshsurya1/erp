<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../../config.php"); ?>

<?php
// Ensure the required variable is set
if (!isset($_GET['py_req_id']) ) {
    echo "<p style='color: red;'>Error: Payment Request ID is missing.</p>";
    exit;
}
if (!isset($_GET['request_num'])) {
  echo "<p style='color: red;'>Error: Payment Request number is missing.</p>";
  exit;
}else{
  $request_no = $_GET['request_num'];
}


?>
  <!-- <script>
    $(document).ready(function () {
      $('#suplrnm').selectize({
        sortField: 'text'
      });
    });
  </script> -->

  
<!-- End of Scripts -->

<!-- Supplier Form -->
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Supplier Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="suplrnm">Supplier Name</label>
        <select class="form-control" name="suplrnm" id="suplrnm" readonly>
          <?php
              if(isset($_GET['py_req_id'])){
              $pay_req_id = $_GET['py_req_id'];
              $splquery = "SELECT y.*, z.pname, x.*, x.id AS spleqid FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.payreq_id='$pay_req_id' AND x.`prjctnm`=z.`id` AND x.splrnm=y.id";
              $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `supplier_name` ASC");
              $spldetail = mysqli_query($con, $splquery);
              $fthsplr = mysqli_fetch_object($spldetail);
                echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
              }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">Request No.</label>
        <?php
              if(isset($_GET['py_req_id']))
              {
                $all_req = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE pay_request_id='$pay_req_id'");
                $result_all = mysqli_fetch_object($all_req);
              }
        ?>
        <input type="text" name="podate" id="podate" value="<?php echo $result_all->pr_num; ?>" class="form-control" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prj_name">Project Name</label>
        <select class="form-control" name="prj_name" id="prj_name" readonly>
          <option value="<?php echo $fthsplr->pname; ?>"><?php echo $fthsplr->pname; ?></option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="ponum">PO Number</label>
        <select class="form-control" name="ponum" id="ponum" readonly>
          <option value="<?php echo $fthsplr->po_num;?>"><?php echo $fthsplr->po_num;?></option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">PO Date</label>
        <input type="text" name="podate" id="podate" value="<?php echo $fthsplr->podt; ?>" class="form-control" placeholder="yyyy-mm-dd" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="poamnt">PO Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="poamnt" value="<?php echo $fthsplr->poamt; ?>" id="poamnt" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="poamnt">Transportation Amount:</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="transptamt" value="<?php echo $fthsplr->trnsprtamt; ?>" id="transptamt" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="poamnt">Inspection Amount:</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="inspamt" value="<?php echo $fthsplr->inspcamt; ?>" id="inspamt" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    
    
    
  </div>
    <div class="col-lg-12" id="prDtls">
      <div class="col-lg-12">
        <legend><h6><strong style="color: #2bc59b;">PR Details</strong></h6></legend>
        <div class="table-responsive">
          <table class="table table-bordered table-responsive">
            <thead>
              <tr>
                <th>Request No.</th>
                <th>PR No.</th>
                <th>Sub Project</th>
                <th>BMS</th>
                <th>Work Desc(Alias)</th>
                <th>PR Amount</th>
                <th>Request Amount</th>
                <th>Paid</th>
                <th>In process</th>
                <th>Balance</th>
              </tr>
            </thead>
            <tbody>
             <?php
               $prqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_pr` WHERE `payreq_id`='$fthsplr->payreq_id' AND `splr_req_id`='$fthsplr->spleqid' AND `po_num`='$fthsplr->po_num' ");
               $a = 1;
               while ($fthprs = mysqli_fetch_object($prqr)) {
             ?>
              <tr>
                <td>
                  <select class="form-control" name="pr_numbr" id="pr_numbr" readonly>
                    <option><?php echo $fthprs->sreqnum; ?></option>
                  </select>
                </td>
                <td><input type="text" class="form-control" value="<?php echo $fthprs->prnum;?>" readonly></td>
                <td>
                  <input type="text" class="form-control" name="subprj_nm" id="subprj_nm" value="<?php echo $fthprs->subprj ? $fthprs->subprj : "Not Available";; ?>" placeholder="Sub Project Name" readonly>
                </td>
                <td>
                  <input type="text" class="form-control" name="bms_name" id="bms_name" value="<?php echo $fthprs->bmsnm ? $fthprs->bmsnm : "Not Available"; ?>" placeholder="BMS Name" readonly>
                </td>
                <td>
                <?php
                   $work = '';
                   $sub_projectid = mysqli_query($con, "SELECT y.`id` FROM `prj_subproject` y WHERE  y.`spname`='$fthprs->subprj'");
                   $spftchd = mysqli_fetch_object($sub_projectid);
                   $bms_qry = mysqli_query($con, "SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$fthprs->bmsnm' AND  y.`project_id`='$fthsplr->prjctnm' AND y.`sproject_id` = '$spftchd->id'");
                   $bms_ftch = mysqli_fetch_object($bms_qry);
                   if (!empty($bms_ftch->alias_name)) {
                       $work = $bms_ftch->alias_name;
                   } else {
                       $work = "Not Available";
                   };
                ?>
                  <input type="text" class="form-control" name="" id="" value="<?php echo $work;?>" readonly></td>
                <td>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="pramnt" id="pramnt" class="form-control" value="<?php echo $fthprs->pramt; ?>" placeholder="9999.99" readonly>
                  </div>
                </td>
                <td>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="pramnt" id="pramnt" class="form-control" value="<?php echo $fthprs->reqamt; ?>" placeholder="9999.99" readonly>
                  </div>
                </td>
                <td>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="pramnt" id="pramnt" class="form-control" value="<?php echo $fthprs->paid_amt; ?>" placeholder="9999.99" readonly>
                  </div>
                </td>
                <td>
                  <div class="input-group">
                     <?php $process = $processamts->sum_pay - $paidamts->paid_sum;
                      ?>
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="pramnt" id="pramnt" class="form-control" value="<?php echo number_format((float)$process, 2, '.', ''); ?>" placeholder="9999.99" readonly>
                  </div>
                </td>
                <td>
                  <div class="input-group">
                     <?php 
                        $balanc = $fthprs->pramt - $processamts->sum_pay;
                      ?>
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="pramnt" id="pramnt" class="form-control" value="<?php echo number_format((float)$balanc, 2, '.', ''); ?>" placeholder="9999.99" readonly>
                  </div>
                </td>
              </tr>
              <?php $a++;
              } ?>
            </tbody>
            
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-12" id="prDtls">
      <div class="col-lg-12">
        <legend><h6><strong style="color: #2bc59b;">Other Details</strong></h6></legend>
        <div class="table-responsive">
          <table class="table table-bordered table-responsive">
            <thead>
                <tr>
                    <th>Sl No.</th>
                    <th>Request No.</th>
                    <th>Other Reason</th>
                    <th>Request Amount</th>
                    <th>Paid Amount</th>
                    <th>Balance Amount</th>
                </tr>
            </thead>
            <?php
            $prq_id = $fthpr->id;
            $splr_id = $fthsplr->id;
            $strqr = mysqli_query($con, "SELECT x.*,y.subtypenm FROM `fin_payment_request_supplier_transport` x, `fin_grouping_subtype` y WHERE x.`trns_rsn`=y.`id` AND x.`payreq_id`='$fthsplr->payreq_id' AND x.`splr_req_id`='$fthsplr->spleqid'");
            $q = 1;
            while ($fchtr = mysqli_fetch_object($strqr)) {
            ?>
            <tbody>
              <tr>
                  <td><?php echo $q; ?></td>
                  <td><input type="text" class="form-control" value="<?php echo $fchtr->streqnum; ?>" readonly></td>
                  <td><input type="text" class="form-control" value="<?php echo $fchtr->subtypenm; ?>" readonly></td>
                  <td>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="pramnt" id="pramnt" class="form-control" value="<?php echo $fchtr->trans_req; ?>" placeholder="9999.99" readonly>
                    </div>
                  </td>
                  <td>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="pramnt" id="pramnt" class="form-control" value="<?php echo $fchtr->trans_paid_amount; ?>" placeholder="9999.99" readonly>
                   </div>
                  </td>
                  <td>
                    <div class="input-group">
                     <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                     <input type="text" name="pramnt" id="pramnt" class="form-control" value="<?php echo $fthprs->trans_paid_amount; ?>" placeholder="9999.99" readonly>
                    </div>
                  </td>
               </tr>
              </tbody>
              <?php $q++;
                  } ?>
              <tbody>
                <tr>
                    <th colspan="3">Total Transportation Amount: </th>
                    <th>&#x20B9; <?php echo $fthsplr->ttl_trns_amt; ?></th>
                </tr>
              </tbody>
              </table>
        </div>
      </div>
    </div>
  
</div>
<!-- End of Supplier Form -->