<?php
include("../../config.php");
    $prjid = $_POST['prid'];
    $reid = $_POST['rid'];
    //$unq = $_POST['unq_id'];
    if(isset($_POST['prid'])) { 
        $new = mysqli_query($con, "SELECT * FROM `prj_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
        // while($fets = mysqli_fetch_object($new)){
        //   $sup = $fets->supl_name;
        // }
?>

<div class="panel panel-default" style="margin-top: 20px;">
    <div class="panel-heading">
        <b>Quotation Details</b>
    </div>
    <!-- /.panel-heading -->
    <div class="panel-body">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs">
            <?php
                $j = 1;
                while($fetchmX = mysqli_fetch_object($new)){
                  $suplr = $fetchmX->supl_name;
                  //echo $suplr;
            ?>
            <li>
                <a href="#tab<?php echo $j; ?>" data-toggle="tab"><b><?php echo $fetchmX->supl_name; ?></b></a>
            </li>
            <?php $j++; } ?>
            
            <li style="float: right;">
                <a href="rfq_quote.php?rfq_no=<?php echo $reid; ?>" class="btn btn-xs btn-warning"><b style="color:black;">ADD SUPPLIER</b></a>
            </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content">
            <?php
                $newP = mysqli_query($con, "SELECT x.*,y.`created_on` as req_date, y.`sup_loc`, z.`pname` FROM `prj_quotation` x, `prj_rfq` y, `prj_project` z WHERE x.`prj_id` = $prjid AND x.`rfq_no` = $reid AND x.`rfq_no` = y.`rfq_no` AND x.`prj_id` = z.`id`");

                $i = 1;
                while($fetchmP = mysqli_fetch_object($newP)) { 
                $unid = $fetchmP->unique_id; 
            ?>
        
            <div class="tab-pane fade" id="tab<?php echo $i; ?>">
        
                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
                        <tr style="margin-top: 30px;">
                          <th colspan="2">RFQ No</th>
                          <td colspan="3">
                            <?php echo $fetchmP->rfq_no; ?>
                          </td>

                          <th colspan="2">RFQ Date</th>
                          <td colspan="3">
                            <?php 
                              $dt=new DateTime($fetchmP->req_date);
                              echo $dt->format('Y-m-d');
                            ?>
                          </td>
                        </tr>

                      <tr>
                        <th colspan="2">Project Name</th>
                        <td colspan="8"><?php echo $fetchmP->pname; ?></td>
                      </tr>
                      <tr>
                        <th colspan="2">Supply Location</th>
                        <td colspan="8"><?php echo $fetchmP->sup_loc; ?></td>
                      </tr>

                      <tr>
                        <th colspan="2">Project GST No</th>
                        <td colspan="8"><?php echo $fetchmP->gst_no; ?></td>
                      </tr>

                      <tr>
                        <th colspan="2">Supplier Name</th>
                        <td colspan="8"><?php echo $fetchmP->supl_name; ?></td>
                      </tr>
                      <tr>
                        <th colspan="2">Supplier Address</th>
                        <td colspan="8"><?php echo $fetchmP->supl_address; ?></td>
                      </tr>
                      <tr>
                        <th colspan="2">Supplier GST No</th>
                        <td colspan="8"><?php echo $fetchmP->supl_gst; ?></td>
                      </tr>

                      <tr>
                        <th colspan="2">Supplier Mail ID</th>
                        <td colspan="3"><?php echo $fetchmP->supl_mail; ?></td>
                        <th colspan="2">Supplier Contact</th>
                        <td colspan="3"><?php echo $fetchmP->supl_contact; ?></td>
                      </tr>

                      <tr> 
                        <td colspan="10">
                          
                        </td>
                      </tr>

                      <tr>
                        <th>Sl. No</th>
                        <th>Materials</th>
                        <th>Specification</th>
                        <th>HSN Code</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>GST Rate</th>
                        <th>Amount</th>
                        <th>GST Amount</th>
                        <th>Total Amount</th>
                      </tr>

                      <?php
                        $newPa = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_quotation_material` x, `prj_material` y WHERE x.`unique_id` = $unid AND x.`matid` = y.`id`");
                        $k = 1;
                        while($fetchmPa = mysqli_fetch_object($newPa)) {  
                      ?>

                      <tr>
                        <td><?php echo $k; ?></td>
                        <td style="width: 300px;"><?php echo $fetchmPa->material_name; ?></td>
                        <td><?php echo $fetchmPa->specs; ?></td>
                        <td><?php echo $fetchmPa->hsn_code; ?></td>
                        <td><?php echo $fetchmPa->qty." Nos"; ?></td>
                        <td><?php echo "Rs. ".$fetchmPa->rate; ?></td>
                        <td><?php echo $fetchmPa->gst_rate." %"; ?></td>
                        <td><?php echo "Rs. ".$fetchmPa->amount; ?></td>
                        <td><?php echo "Rs. ".$fetchmPa->gst_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchmPa->total_amount; ?></td>
                      </tr>
                    <?php } ?>

                      <tr>
                        <th>Transport</th>
                        <td><?php echo $fetchmP->transport; ?></td>
                        <td colspan="3"></td>
                        <td><?php echo "Rs. ".$fetchmP->transport_rate; ?></td>
                        <td><?php echo $fetchmP->transport_gst_rate." %"; ?></td>
                        <td><?php echo "Rs. ".$fetchmP->transport_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchmP->transport_gst_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchmP->transport_total; ?></td>
                      </tr>

                      <tr>
                        <th>Inspection</th>
                        <td><?php echo $fetchmP->inspection; ?></td>
                        <td colspan="3"></td>
                        <td><?php echo "Rs. ".$fetchmP->inspection_rate; ?></td>
                        <td><?php echo $fetchmP->inspection_gst_rate." %"; ?></td>
                        <td><?php echo "Rs. ".$fetchmP->inspection_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchmP->inspection_gst_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchmP->inspection_total; ?></td>
                      </tr>

                      <tr>
                        <th colspan="7">Total</th>
                        <td style="width: 95px;"><?php echo "Rs. ".$fetchmP->total_sum_amount; ?></td>
                        <td><?php echo "Rs. ".$fetchmP->total_sum_gst; ?></td>
                        <td><?php echo "Rs. ".$fetchmP->total_sum_all; ?></td>
                      </tr>

                      <tr>
                        
                        <td colspan="10">
                          
                        </td>
                        
                      </tr>

                      <tr>
                        <th>Warranty</th>
                        <td><?php echo $fetchmP->warranty; ?></td>
                        <td colspan="8"><?php echo $fetchmP->warranty_days." Years"; ?></td>
                      </tr>

                      <tr>
                        <th colspan="10">Pay Terms</th>
                      </tr>

                      <?php
                        $sql_fetchpay = mysqli_query($con,"SELECT * FROM `prj_quotation_payterm` WHERE unique_id = $unid AND `status` = '1'");
                        $m = 1;
                        while($showpay = mysqli_fetch_object($sql_fetchpay)){
                      ?>

                      <td><?php echo $showpay->pay_terms; ?></td>
                      
                      <?php $m++; } ?>

                      <tr>
                        <th colspan="2">Other Terms</th>
                        <td colspan="8"><?php echo $fetchmP->other_terms; ?></td>
                      </tr>
                      <tr>
                        <th colspan="2">Delivery Schedule</th>
                        <td colspan="8"><?php echo $fetchmP->delivery_schedule; ?></td>
                      </tr>
                <?php
                  $rfq = $fetchmP->rfq_no;
                  //echo $rfq;

                  $prsn_id = $fetchmP->id;
                  //echo $prsn_id;
                  $apv = mysqli_query($con,"SELECT approve FROM `prj_quotation` WHERE rfq_no = $rfq AND `id` = $prsn_id AND approve<>'0'");
                  $ftch = mysqli_fetch_object($apv);
                  $cnta = mysqli_num_rows($apv);
                  //echo $cnta;
                  if($cnta > 0){
                    $aprv = $ftch->approve;
                  }else{
                    $aprv = 0;
                  }                 
                ?>

                <?php
                  $last_id_qry = mysqli_query($con,"SELECT `po_no` FROM `prj_po_order` order by `id` DESC limit 1;");
                  $count = mysqli_num_rows($last_id_qry);
                                       
                    if($count >= 1) {
                      $get_last_id = mysqli_fetch_object($last_id_qry);
                      $req_auto_id = $get_last_id->po_no+1;
                    } else {
                      $req_auto_id = 1;
                    } 
                ?>

            <!-- <form action="" method="POST">                     
              <input type="text" class="form-control" name="po_no" id="po_no" value="<?php //echo $req_auto_id; ?>" readonly>
            </form> -->
                  
                  <a href="?id=<?php echo $fetchmP->id;?>&po_no=<?php echo $req_auto_id; ?>" class="btn btn-success btn-xs" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" onClick="return confirm('Are you sure to Approve?');" <?php if($aprv == '1'){echo "disabled";} ?>><?php if($aprv == '1'){echo "CS IS APPROVED";}else{echo "APPROVE";} ?></a>

                  <a href="?hid=<?php echo $fetchmP->id;?>&po_no=<?php echo $req_auto_id; ?>" class="btn btn-warning btn-xs" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" onClick="return confirm('Are you sure to Hold?');" <?php if($aprv == '2'){echo "disabled";} ?>><?php if($aprv == '2'){echo "CS IS ON HOLD";}else{echo "HOLD";} ?></a>

                  <a href="?cid=<?php echo $fetchmP->id;?>&po_no=<?php echo $req_auto_id; ?>" class="btn btn-danger btn-xs" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" onClick="return confirm('Are you sure to Cancel?');" <?php if($aprv == '3'){echo "disabled";} ?>><?php if($aprv == '3'){echo "CS IS CANCELLED";}else{echo "CANCEL";} ?></a>
                  
                <?php if($aprv =='1' || $aprv =='2' || $aprv =='3'){ ?>
                  <a href="rfq_quote.php?id=<?php echo $fetchmP->id;?>" class="btn btn-primary btn-xs" style="visibility: hidden;">EDIT</a>
                <?php }else{ ?>
                  <a href="rfq_quote.php?id=<?php echo $fetchmP->id;?>" class="btn btn-primary btn-xs" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;">EDIT</a>
                <?php } ?>

              </table>
            </div>

            <?php $i++;  }  } ?>
        </div>
    </div>
    <!-- /.panel-body -->
</div>
<!-- /.panel -->
                    