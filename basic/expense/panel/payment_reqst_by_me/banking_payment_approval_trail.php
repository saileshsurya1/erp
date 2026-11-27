<?php
    $req_id = $_GET['id'];
    $msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_all_payment_finapprv` x, `mstr_emp` y WHERE x.`apprv_by`=y.`id` AND x.req_type = '2' AND x.`payreq_id`='$req_id'");
    $msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`accnm` FROM `fin_all_payment_finapprv` x, `fin_bankaccount` y WHERE x.`bank_id`=y.`id` AND x.req_type = '2' AND x.`payreq_id`='$req_id'");

    $getbank = mysqli_fetch_object($msgqr1);
    echo "Banking Approval";
    if (mysqli_num_rows($msgqr) > 0) {?>
    	<fieldset>
		    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                   <div class="panel-heading bg-dark">
                     <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Message/Instructions During:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-primary">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Request Type</th>
					                   <th>Stage Remark</th>
					                   <th>Action By</th>
					                   <th>Bank Name</th>
					                   <th>Message/Instructions</th>
					                   <th>Date</th>
					                   <th>Time</th>
					                </tr>
                                 </thead>
                                 <tbody>
					                <?php 
					                 $i = 1;
					                while ($getmsg = mysqli_fetch_object($msgqr)) {
					                   $approveTime = $getmsg->created_on;
					                   $newapproveTime = date('h:i A', strtotime($approveTime));
					                   $newdate = date('Y:m:d', strtotime($approveTime));
					                   ?>
					                <tr>
					                	<td><?php echo $i; ?></td>
					                	<td><?php echo $getmsg->req_type; ?></td>
					                	<td><?php echo $getmsg->stage_remark ? $getmsg->stage_remark:'Not Available'; ?></td>
					                   <td><?php echo $getmsg->fullname; ?></td>
					                   <td><?php echo $getbank->accnm;?></td>
					                   <td><?php echo $getmsg->apprv_msg; ?></td>
					                   <td><?php echo $newdate; ?></td>
					                   <td><?php echo $newapproveTime; ?></td>
					                </tr>
					                <?php $i++;}?>
					             </tbody>
                            
                              </table>
                           </div>
                        </div>
                   </div>
               </div>
              </div>
	    </fieldset>
    <?php }?>


