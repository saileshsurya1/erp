<?php
    $req_id = $_GET['id'];

    $msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$req_id'");

    if (mysqli_num_rows($msgqr) > 0) {?>
    	<fieldset>
		    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Message/Instructions During Approval:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-primary">
                                       <th style="width: 73px;">Sl.NO</th>
					                   <th>Stage Status</th>
					                   <!-- <th>Approval Stage</th> -->
					                   <th>Action Done By</th>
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
					                   if($getmsg->reqaprvstg == '0'){
					                   	  $reqaprvstg = 'First Stage';
					                   }elseif($getmsg->reqaprvstg == '1'){
					                   		$reqaprvstg = 'Second Stage';
					                   }elseif($getmsg->reqaprvstg == '2'){
					                   		$reqaprvstg = 'Third Stage';
					                   }elseif($getmsg->reqaprvstg == '3'){
					                   		$reqaprvstg = 'Fourth Stage';
					                   }
					                   ?>
					                <tr>
					                	<td><?php echo $i; ?></td>
					                	<td><?php echo $getmsg->stage_remark ? $getmsg->stage_remark:'Not Available'; ?></td>
					                  <!--  <td><?php //echo $reqaprvstg; ?></td> -->
					                   <td><?php echo $getmsg->fullname; ?></td>
					                   <td><?php echo $getmsg->reqaprvlmsg; ?></td>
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


