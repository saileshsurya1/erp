<?php include("../config.php"); ?>
<?php session_start(); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- Custom CSS -->
<!-- <link href="../css/startmin.css" rel="stylesheet"> -->
<script>
   $(document).ready(function() {
     $('#wpays').DataTable({
       pagingType: "full_numbers",
       // stateSave: true
     }); 
   });
</script>
<div class="table-responsive">
   <table class="table table-striped table-bordered" id="wpays">
      <thead>
         <tr class="bg-dark">
            <th>#</th>
            <th>Request No</th>
            <th>Request By</th>
            <th>Request Date</th>
            <th>Request For</th>
            <th>Request Amount</th>
            <th>Amount Type</th>
            <th>Party Name</th>
            <th>Sub-Project</th>
            <th>BMS</th>
            <th>Order No</th>
            <th>Status</th>
            <!-- <th>Start Date</th> -->
            <!-- <th>Status By</th> -->
            <th>Operations</th>
         </tr>
      </thead>
      <tbody>
         <?php
            if(isset($_POST['stat']) && isset($_POST['atrg'])) {
            
            	$stat = mysqli_real_escape_string($con, $_POST['stat']);
            	if ($stat == "pending") {
            		$paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
            	}
            
            	else {
            		$paystat = "(x.`payreq_status`='4' OR x.`payreq_status`='5')";
            	}
            
            
            	$atrg = mysqli_real_escape_string($con, $_POST['atrg']);
            
            	if ($atrg == 0) {
            		$paystat .= '';
            	}
            
            	else {
            		$amntrngqr = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `id`='$atrg'");
            		
            		$amnt = mysqli_fetch_object($amntrngqr);
            
            		$minamt = $amnt->minamt;	
            		$maxamt = $amnt->maxamt;
            
            		if ($maxamt == '') {
            			$paystat .= ' AND x.`payreq_amt` > '.$minamt;
            		}
            		else {
            			$paystat .= ' AND (x.`payreq_amt` BETWEEN '.$minamt.' AND '.$maxamt.')';
            		}
            	}
            
            	$sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_withdraw` y WHERE $paystat AND x.`request_for`='Withdraw' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='$_SESSION[ERP_SESS_ID]' ORDER BY x.`id` ASC";
            
            	$res = mysqli_query($con, $sql);
            
            	if (mysqli_num_rows($res) > 0) {
            		$i = 1;
            		while ($row = mysqli_fetch_object($res)) {
            ?>
         <tr>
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
            <td style="font-weight: bolder; vertical-align: middle;">
               <?php 
                  $stat = $row->payreq_status;
                  if ($stat == 1) {
                  	echo "<span style='color: #0f6d69;'>Request Raised</span>";
                  }
                  else if ($stat == 2) {
                          echo "<span style='color: #305837bf;'>Awaiting Approval</span>";
                        }
                        else if ($stat == 3) {
                          echo "<span style='color: #10e034f7;'>Approved</span>";
                        }
                        else if ($stat == 4) {
                          echo "<span style='color: #9da706;'>Hold</span>";
                        }
                        else if ($stat == 5) {
                          echo "<span style='color: #af750b;'>Object</span>";
                        }
                        else {
                          echo "<span style='color: #ff0000f7;'>Reject</span>";
                        }
                  ?>
            </td>
            <td style="vertical-align: middle;">
               <a href="vwpayrequest.php?id=<?php echo $row->pay_request_id; ?>&reqid=<?php echo $row->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Review</b></a>
            </td>
         </tr>
         <?php $i++; } } else { ?>
         <tr align='center'>
            <td colspan="14">No Records Found</td>
         </tr>
         <?php } } ?>
      </tbody>
   </table>
</div>