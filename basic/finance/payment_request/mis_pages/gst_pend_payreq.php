<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php include('../../../approvalmatrixfunction.php');?>
<?php 
$action=$_REQUEST['action'];
$whrcon=""; 
		if($action=="getfilterdata"){
			$_GET['hiddt'];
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
		$paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
			$sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_gst` y WHERE $paystat AND x.`request_for`='GST' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
			$res = mysqli_query($con, $sql);
		$countrec = mysqli_num_rows($res);
    if (mysqli_num_rows($res) > 0 && mysqli_num_rows($res) > 0) {
    $i = 1;
    while ($row = mysqli_fetch_object($res)) {
    	$gst_total_amount += $row->payreq_amt;
    }
    }else{
    	$gst_total_amount = 0.00;
    }
?>
<div class="table-responsive">
	<table id="collpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
		<?php if ($countrec > 0) { ?>
		<div class="row">
			<form name="form" method="get" class="forms-sample">
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Request Form</label>
            <input type="date" name="ven_from_date" id="ven_from_date" class="form-control" placeholder="From Date" />
         </div>
      </div>
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Request To</label>
            <input type="date" name="ven_to_date" id="ven_to_date" class="form-control" placeholder="To Date" />
         </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Request Number</label>
            <input type="text" name="ven_req_number" id="ven_req_number" class="form-control" placeholder="Enter Request Number">
         </div>
      </div>
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
        <div class="form-group">
            <label for="pname">Party Name</label>
            <select name="ven_party_name" id="ven_party_name" class="form-control">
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
            <select class="form-control" name="ven_prjctnm" id="ven_prjctnm">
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
         <input type="submit" name="search" id="search" value="Search" onclick="GetVenPaymentRequest();" class="btn btn-info" /> 
         <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" /> 
			<input type="hidden" name="ven_hiddt" id="ven_hiddt" value="1">
      </div>
		</form>
 	</div>
 	
   <div class="col-md-12">
			<form method="POST" id="excelpdfrm">
				<?php 
			   	if(isset($_GET['req_number'])){ 
			    	$reqno = $_GET['req_number']; 
			  	}
			  	if(isset($_GET['party_name'])){ 
			    	$partynm = $_GET['party_name']; 
			  	}
			  	if(isset($_GET['prjctnm'])){ 
			    	$prjctnm = $_GET['prjctnm']; 
			  	}
			  	if(isset($_GET['from_date'])){ 
			    	$from_date = $_GET['from_date']; 
			  	}
			  	if(isset($_GET['to_date'])){ 
			    	$to_date = $_GET['to_date']; 
			  	}
			  	if(isset($_GET['hiddt'])){ 
			    	$hiddt = $_GET['hiddt']; 
			  	}
		   ?>
				<input type="hidden" name="pgtype" id="pgtype" value="Vendor">
				<input type="hidden" name="reqno" id="reqno" value="<?php echo $reqno ?>">
				<input type="hidden" name="partynm" id="partynm" value="<?php echo $partynm ?>">
				<input type="hidden" name="vprjctnm" id="vprjctnm" value="<?php echo $prjctnm ?>">
				<input type="hidden" name="from_date" id="from_date" value="<?php echo $from_date ?>">
				<input type="hidden" name="to_date" id="to_date" value="<?php echo $to_date ?>">
				<input type="hidden" name="hiddt" id="hiddt" value="<?php echo $hiddt ?>">
				<button type="submit" class="btn btn-primary m-1" onclick="excelpdf(1)">PDF</button>
			<button type="submit" class="btn btn-warning m-1" onclick="excelpdf(2)">Excel</button>
			</form>
   </div><?php } ?>
	<h6 style="color: red;">Total Amount : &#x20B9;  <?php echo $gst_total_amount; ?></h6>
	<h6 style="color: red;">Total Records : <?php echo $countrec; ?></h6>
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
				<th>Approver</th>
				<th>Delay</th>
				<th>STG-2 APV DATE</th>
				<th>Approver</th>
				<th>Delay</th>
				<th>STG-3 APV DATE</th>
				<th>Approver</th>
				<th>Delay</th>
				<th>STG-4 APV DATE</th>
				<th>Approver</th>
				<th>Delay</th>
				<th>STG-5 APV DATE</th>
				<th>Approver</th>
				<th>Delay</th>
				<th>Final Stage APV DATE</th>
				<th>Delay</th>
				<th>Payment Status</th>
				<th>Final APV AMT</th>
			</tr> 
		</thead>
		<tbody>
			<?php
			$paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
			$sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_gst` y WHERE $paystat AND x.`request_for`='GST' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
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
						$getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[0]."'");
					
						$getmsg = mysqli_fetch_object($getapprvdt);
						$firstdt = $getmsg->created_on;
						echo $newdate = date('Y:m:d', strtotime($firstdt));
						?>
					</td>
					<td><?php echo $getmsg->fullname; ?></td>	
					<td style="vertical-align: middle;">
						<?php 
						$newfdate = date('Y-m-d', strtotime($firstdt));
						$newsdate = date('Y-m-d', strtotime($row->payreq_dt));
						$days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
						print $days;
						?>
					</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">
						<?php 
						$newtdate = date('Y-m-d', strtotime($newfdate));
						$todatdt = date("Y-m-d");
						$days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
						print $days;
						?>
					</td>
          <td style="vertical-align: middle;">Pending</td>
          <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
				</tr>
				<?php $i++; } } else  { ?>
				<?php }  ?>
		</tbody>
	</table>
</div>