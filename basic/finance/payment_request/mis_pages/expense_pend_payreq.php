<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php include('../../../approvalmatrixfunction.php');?>
<?php 
$action=$_REQUEST['action'];
$whrcon=""; 
		if($action=="getexpfilterdata"){
			if ($_GET['req_number']) {
			$req_number = $_GET['req_number'];
			$whrcon .=" AND x.req_no LIKE '%".$req_number."%' ";
			}
			if ($_GET['prjctnm']) {
			$prjctnm = $_GET['prjctnm'];
			$whrcon .=" AND x.project_id='".$prjctnm."' ";
			}
			if ($_GET['from_date'] && $_GET['to_date']) {
			$date1 = date("Y-m-d", strtotime($_GET['from_date']));
			$date2 = date("Y-m-d", strtotime($_GET['to_date']));
			$whrcon .=" AND DATE(x.`req_time`) BETWEEN '$date1' AND '$date2' ";
			}
			if ($_GET['hiddt']) {
			$hiddt = $_GET['hiddt'];
			}else{
			$hiddt = " ";
			}
		}
		
  	if($_GET['hiddt']!=''){
		  $sql2 = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE (x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6') AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='43' ".$whrcon." ORDER BY x.`id` DESC";
		}else{
		  $sql2 = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE (x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6') AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='43' ORDER BY x.`id` DESC";
		}
    
    $res2 = mysqli_query($con, $sql2);
		$countrec = mysqli_num_rows($res2);
    if (mysqli_num_rows($res2) > 0) {
    while ($row = mysqli_fetch_object($res2)) {
    		$othr_total_amount += $row->total_amount;
    	}
    }else{
    		$othr_total_amount = 0.00;
    }
?>
<div class="table-responsive">
	<table id="exppeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
		<?php 
	   	if(isset($_GET['req_number'])){ 
	    	$reqno = $_GET['req_number']; 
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
		<?php if ($countrec > 0) { ?>
		<div class="row">
			<form name="form" method="get" class="forms-sample">
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Request Form</label>
            <input type="date" name="exp_from_date" id="exp_from_date" class="form-control" value="<?php echo $from_date; ?>" placeholder="From Date" />
         </div>
      </div>
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Request To</label>
            <input type="date" name="exp_to_date" id="exp_to_date" class="form-control" value="<?php echo $to_date; ?>" placeholder="To Date" />
         </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Request Number</label>
            <input type="text" name="exp_req_number" id="exp_req_number" class="form-control" value="<?php echo $reqno; ?>" placeholder="Enter Request Number">
         </div>
      </div>
      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
         <div class="form-group">
            <label for="pname">Project</label>
            <select class="form-control" name="exp_prjctnm" id="exp_prjctnm">
            	<option value="">-- Select Project-- </option>
								<?php
								$gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` ORDER BY `pname` ASC");
								while ($fthpnm = mysqli_fetch_object($gtpnm)) {
									$selected = ( $fthpnm->id==$_GET['prjctnm'] ? ' selected' : '' );
									echo '<option value="'.$fthpnm->id.'"'.$selected.'>'.$fthpnm->pname.'</option>';
								}

								?>
            </select>
         </div>
      </div>
      <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
         <input type="submit" name="search" id="search" value="Search" onclick="GetExpPaymentRequest();" class="btn btn-info" /> 
         <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" /> 
				<input type="hidden" name="exp_hiddt" id="exp_hiddt" value="1">
      </div>
		</form>
 	</div>
 	<div class="col-md-12">
			<form method="POST" id="expexcelpdfrm">
				<input type="hidden" name="reqno" id="reqno" value="<?php echo $reqno ?>">
				<input type="hidden" name="oprjctnm" id="oprjctnm" value="<?php echo $prjctnm ?>">
				<input type="hidden" name="from_date" id="from_date" value="<?php echo $from_date ?>">
				<input type="hidden" name="to_date" id="to_date" value="<?php echo $to_date ?>">
				<input type="hidden" name="hiddt" id="hiddt" value="<?php echo $hiddt ?>">
				<button type="submit" class="btn btn-primary m-1" onclick="expexcelpdf(1)">PDF</button>
				<button type="submit" class="btn btn-warning m-1" onclick="expexcelpdf(2)">Excel</button>
			</form>
  </div><?php } ?>
	<h6 style="color: red;">Total Amount : <?php echo $othr_total_amount; ?></h6>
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
			  if($action=="getexpfilterdata"){
					$whrconothr=""; 
					if ($_GET['req_number']) {
					$req_number = $_GET['req_number'];
					$whrcon .=" AND x.req_no LIKE '%".$req_number."%' ";
					}
					if ($_GET['prjctnm']) {
					$prjctnm = $_GET['prjctnm'];
					$whrcon .=" AND x.project_id='".$prjctnm."' ";
					}
					if ($_GET['from_date'] && $_GET['to_date']) {
					$date1 = date("Y-m-d", strtotime($_GET['from_date']));
					$date2 = date("Y-m-d", strtotime($_GET['to_date']));
					$whrcon .=" AND DATE(x.`req_time`) BETWEEN '$date1' AND '$date2' ";
					}
					if ($_GET['hiddt']) {
					$hiddt = $_GET['hiddt'];
					}else{
					$hiddt = " ";
					}
				}
    	if($_GET['hiddt']!=''){
			  $sql2 = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE (x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6') AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='43' ".$whrcon." ORDER BY x.`id` DESC";
			}else{
			  $sql2 = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE (x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6') AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='43' ORDER BY x.`id` DESC";
			}
			  $res = mysqli_query($con, $sql2);
			  if (mysqli_num_rows($res) > 0) {
			    $i = 1;
			    while ($row = mysqli_fetch_object($res)) {
			?>
			  <tr>
			    <td style="vertical-align: middle;"><?php echo $i; ?></td>
			    <td style="vertical-align: middle;">
			      <?php 
			      echo $row->req_no;
			      ?>
			    </td>
			    <td style="vertical-align: middle;">
			      <?php 
			      $req_byid = $row->req_by;
						$empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$req_byid'");
						$empnm = mysqli_fetch_object($empqr);

						$req_bynm=$empnm->fullname; 
						echo $req_bynm;
			      ?>
			    </td>
			    <td style="vertical-align: middle;"><?php echo $row->req_time; ?></td>
			    <td style="vertical-align: middle;">&#x20B9; <?php echo $row->total_amount; ?></td>
			    <td style="vertical-align: middle;">Debit</td>
			    <td style="vertical-align: middle;">
			      NA
			    </td>
			    <td style="vertical-align: middle;">
			      <?php 
			 				$sqlprojnm=mysqli_query($con,"SELECT pname,id from `prj_project` where id=$row->project_id");
			 				$prjnm = mysqli_fetch_object($sqlprojnm);
							echo $prjnm->pname; 
						?>
			    </td>
			    <td style="vertical-align: middle;">
			      <?php
			        $sqlsubprojnm=mysqli_query($con,"SELECT `spname` FROM `prj_subproject` WHERE `id`= $row->sub_project_id");
			 				$subprjnm = mysqli_fetch_object($sqlsubprojnm);
							echo $subprjnm->spname; 
			      ?>
			    </td>
			    <?php 
						$msgqr = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `exp_pyrq_aprvl_rcrd` x,`mstr_emp` y WHERE exp_pyrq_id='$row->id'  and x.`aprvr_id`=y.`id` order by x.`created_on`");
						$apprvidss = array();
            while ($approvaldet=mysqli_fetch_array($msgqr)){
              $apprvidss[] = $approvaldet['id'];
            }
		    		$sqlapprv=mysqli_query($con,"SELECT x.fullname,y.* from `mstr_emp` x, `exp_pyrq_aprvl_rcrd` y where x.id=y.aprvr_id and y.id='$apprvidss[0]'");
		    		$fetchqwerty=mysqli_fetch_object($sqlapprv);
		    		$firstdt = date('Y-m-d', strtotime($fetchqwerty->created_on));

		    		$sqlapprv1=mysqli_query($con,"SELECT x.fullname,y.* from `mstr_emp` x, `exp_pyrq_aprvl_rcrd` y where x.id=y.aprvr_id and y.id='$apprvidss[1]'");
		    		$fetchqwerty1=mysqli_fetch_object($sqlapprv1);
		    		$secnddt = date('Y-m-d', strtotime($fetchqwerty1->created_on));

						?>
			    <td style="vertical-align: middle;">
			    	<?php echo $firstdt; ?>
			    </td>
					<td><?php echo $fetchqwerty->fullname; ?></td>
			    <td style="vertical-align: middle;">
					<?php 
						$newfdate = date('Y-m-d', strtotime($firstdt));
						$newsdate = date('Y-m-d', strtotime($row->req_time));
						$days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
						print $days;
					?>
					</td>
			    <td style="vertical-align: middle;">
			    	<?php echo $secnddt; ?>
			    </td>
					<td><?php echo $fetchqwerty1->fullname; ?></td>
			    <td style="vertical-align: middle;">
			    	<?php 
							$newsdate = date('Y-m-d', strtotime($row->req_time));
							$days = (strtotime($secnddt) - strtotime($firstdt)) / (60 * 60 * 24);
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
			    <td style="vertical-align: middle;">
					<?php 
					$newtdate = date('Y-m-d', strtotime($firstdt));
					$todatdt = date("Y-m-d");
					$days = (strtotime($todatdt) - strtotime($secnddt)) / (60 * 60 * 24);
					print $days;
					?>
					</td>
			    <td style="vertical-align: middle;">Pending
			    </td>
			    <td style="vertical-align: middle;">&#x20B9; <?php echo $row->total_amount; ?>
			    </td>
			  </tr>
			<?php $i++; } } else { ?>

			<?php } ?>
		</tbody>
	</table>
</div>