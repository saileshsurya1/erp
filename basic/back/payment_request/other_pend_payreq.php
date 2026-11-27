<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../../approvalmatrixfunction.php');?>
<?php 
$action=$_REQUEST['action'];
$whrcon=""; 
		if($action=="getothrfilterdata"){
			if ($_GET['req_number']) {
				$req_number = $_GET['req_number'];
				$whrcon .=" AND x.pr_num LIKE '%".$req_number."%' ";
				}
				if ($_GET['party_name']) {
				$party_name = $_GET['party_name'];
				$whrcon .=" AND x.party_name='".$party_name."' ";
				}
				if ($_GET['prjctnm']) {
				$prjctnm = $_GET['prjctnm'];
				$whrcon .=" AND x.sub_prj='".$prjctnm."' ";
				}
				if ($_GET['from_date'] && $_GET['to_date']) {
				$date1 = date("Y-m-d", strtotime($_GET['from_date']));
				$date2 = date("Y-m-d", strtotime($_GET['to_date']));
				$whrcon .="  AND DATE(x.`payreq_dt`) BETWEEN '$date1' AND '$date2' ";
				}
				if ($_GET['hiddt']) {
				$hiddt = $_GET['hiddt'];
				}else{
				$hiddt = " ";
				}
			}
		
			 $res = mysqli_query($con, $sql);
    	if($_GET['hiddt']!=''){
    		$paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
			  $sql2 = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y WHERE $paystat AND x.`request_for`='Others' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ".$whrcon." ORDER BY x.`id` ASC";

			}else{
				$paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
			  $sql2 = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y WHERE $paystat AND x.`request_for`='Others' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
			}
    
    $res2 = mysqli_query($con, $sql2);
    if (mysqli_num_rows($res2) > 0) {
    while ($row = mysqli_fetch_object($res2)) {
    		$othr_total_amount += $row->payreq_amt;
    	}
    }else{
    		$othr_total_amount = 0.00;
    }
?>
<div class="table-responsive">
	<table id="vendpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
		<div class="row">
			<form name="form" method="get" class="forms-sample">
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Request Form</label>
            <input type="date" name="oth_from_date" id="oth_from_date" class="form-control" placeholder="From Date" />
         </div>
      </div>
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Request To</label>
            <input type="date" name="oth_to_date" id="oth_to_date" class="form-control" placeholder="To Date" />
         </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Request Number</label>
            <input type="text" name="othr_req_number" id="othr_req_number" class="form-control" placeholder="Enter Request Number">
         </div>
      </div>
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
        <div class="form-group">
            <label for="pname">Party Name</label>
            <select name="othr_party_name" id="othr_party_name" class="form-control">
            	<option value="">-- Select Party Name-- </option>
            	<?php
	        		$splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `supplier_name` ASC");
	        		while ($fthsplr = mysqli_fetch_object($splrqr)) {
	        			echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
	        		}
	        	?>
            </select>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Project</label>
            <select class="form-control" name="othr_prjctnm" id="othr_prjctnm">
            	<option value="">-- Select Project-- </option>
								<?php
								$gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` ORDER BY `pname` ASC");
								while ($fthpnm = mysqli_fetch_object($gtpnm)) {
								echo "<option value='".$fthpnm->id."'>".$fthpnm->pname."</option>";
								}

								?>
            </select>
         </div>
      </div>
      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
         <input type="submit" name="search" id="search" value="Filter" onclick="GetOthrPaymentRequest();" class="btn btn-info" /> 
         <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" /> 
				<input type="hidden" name="othr_hiddt" id="othr_hiddt" value="1">
      </div>
		</form>
 	</div>
 	<div class="col-md-12">
		 		<?php 
			   	if(isset($_GET['req_number'])){ 
			    	$othr_req_number = $_GET['req_number']; 
			  	}
			  	if(isset($_GET['party_name'])){ 
			    	$othr_party_name = $_GET['party_name']; 
			  	}
			  	if(isset($_GET['from_date'])){ 
			    	$othr_from_date = $_GET['from_date']; 
			  	}
			  	if(isset($_GET['to_date'])){ 
			    	$othr_to_date = $_GET['to_date']; 
			  	}
			  	if(isset($_GET['hiddt'])){ 
			    	$othr_hiddt = $_GET['hiddt']; 
			  	}
		   ?>
			<form method="post" class="form-inline" action="downld_pending_payment_reprt.php?reqno=<?php echo $othr_req_number ?>&partynm=<?php echo $othr_party_name ?>&othr_from_date=<?php echo $from_date ?>&to_date=<?php echo $othr_to_date ?>&hiddt=<?php echo $othr_hiddt ?>"><input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
			</form>
			<form method="post" class="form-inline" action="downld_pending_payment_reprt_xlxs.php?reqno=<?php echo $othr_req_number ?>&partynm=<?php echo $othr_party_name ?>&othr_from_date=<?php echo $from_date ?>&to_date=<?php echo $othr_to_date ?>&hiddt=<?php echo $othr_hiddt ?>"> 
			<input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
			</form>
   </div>
	<h6 style="color: red;">Total Amount : <?php echo $othr_total_amount; ?></h6>
		<thead>
			<tr> 
				<th>#</th>
        <th>Request Number</th>
        <th>Request By</th>
        <th>Request Date</th>
        <th>Request Amount</th>
        <th>Amount Type</th>
        <th>Party Name</th>
        <th>Project</th>
        <th>Sub Project</th>
        <th>STG-1 APV DATE</th>
        <th>Delay</th>
        <th>STG-2 APV DATE</th>
        <th>Delay</th>
        <th>STG-3 APV DATE</th>
        <th>Delay</th>
        <th>STG-4 APV DATE</th>
        <th>Delay</th>
        <th>STG-5 APV DATE</th>
        <th>Delay</th>
        <th>Final Stage APV DATE</th>
        <th>Delay</th>
        <th>Payment Status</th>
        <th>Final APV AMT</th>
			</tr> 
		</thead>
		<tbody>
			<?php
			  if($action=="getothrfilterdata"){
				$whrconothr=""; 
			if ($_GET['req_number']) {
				$req_number = $_GET['req_number'];
				$whrconothr .=" AND x.pr_num LIKE '%".$req_number."%' ";
				}
				if ($_GET['party_name']) {
				$party_name = $_GET['party_name'];
				$whrconothr .=" AND x.party_name='".$party_name."' ";
				}
				if ($_GET['prjctnm']) {
				$prjctnm = $_GET['prjctnm'];
				$whrconothr .=" AND x.sub_prj='".$prjctnm."' ";
				}
				if ($_GET['from_date'] && $_GET['to_date']) {
				$date1 = date("Y-m-d", strtotime($_GET['othr_from_date']));
				$date2 = date("Y-m-d", strtotime($_GET['othr_to_date']));
				$whrconothr .="  AND DATE(x.`payreq_dt`) BETWEEN '$date1' AND '$date2' ";
				}
				if ($_GET['hiddt']) {
				$hiddt = $_GET['hiddt'];
				}else{
				$hiddt = " ";
				}
			}
    	if($_GET['hiddt']!=''){
    		$paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
			  $sql2 = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y WHERE $paystat AND x.`request_for`='Others' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ".$whrconothr." ORDER BY x.`id` ASC";
			}else{
				$paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
			  $sql2 = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y WHERE $paystat AND x.`request_for`='Others' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
			}
			  $res = mysqli_query($con, $sql2);
			  if (mysqli_num_rows($res) > 0) {
			    $i = 1;
			    while ($row = mysqli_fetch_object($res)) {
			?>
			  <tr class="bg-org">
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
			        $othertype = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `payreq_id`='$row->pay_request_id'");
			          $fthothr = mysqli_fetch_object($othertype);
			          if ($fthothr->prtclr != 0) {
			            $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='".$fthothr->othrhead."'");
			            $otherres = mysqli_fetch_object($sql);
			            $lnkwith=$otherres->lnkwith;
			            $col_nm=$otherres->col_nm;
			            $prclrid = $fthothr->prtclr;
			            $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='".$prclrid."'");
			            $fthprtclr = mysqli_fetch_object($gtprtclr);
			           $cre_to = $fthprtclr->$col_nm;
			          }else{
			            $cre_to = "Not Available";
			          }
			          echo $cre_to;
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
			    <?php 
					$rqstid = $row->pay_request_id;
					$msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid'");
					$apprvidss = array();
					while ($approvaldet=mysqli_fetch_array($msgqr)){
					$apprvidss[] = $approvaldet['id'];
					}
					?>
			    <td style="vertical-align: middle;">
			    	<?php 
						$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[0]."'");
						$getmsg = mysqli_fetch_object($getapprvdt);
						$firstdt = $getmsg->created_on;
						echo $newdate = date('Y:m:d', strtotime($firstdt));
						?>
			    </td>
			    <td style="vertical-align: middle;">
					<?php 
					$newfdate = date('Y-m-d', strtotime($firstdt));
					$newsdate = date('Y-m-d', strtotime($row->payreq_dt));
					$days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
					print $days;
					?>
					</td>
			    <td style="vertical-align: middle;">NA
			    </td>
			    <td style="vertical-align: middle;">NA
			    </td>
			    <td style="vertical-align: middle;">NA
			    </td>
			    <td style="vertical-align: middle;">NA
			    </td>
			    <td style="vertical-align: middle;">NA
			    </td>
			    <td style="vertical-align: middle;">NA
			    </td>
			    <td style="vertical-align: middle;">NA
			    </td>
			    <td style="vertical-align: middle;">NA
			    </td>
			    <td style="vertical-align: middle;">NA
			    </td>
			    <td style="vertical-align: middle;">
					<?php 
					$newtdate = date('Y-m-d', strtotime($firstdt));
					$todatdt = date("Y-m-d");
					$days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
					print $days;
					?>
					</td>
			    <td style="vertical-align: middle;">Pending
			    </td>
			    <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?>
			    </td>
			  </tr>
			<?php $i++; } } else { ?>

			<?php } ?>
		</tbody>
	</table>
</div>