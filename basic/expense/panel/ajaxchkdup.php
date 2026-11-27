<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
$action = $_REQUEST['action'];
  if($action=="checkdup") {
		$empnm = $_POST['empnm'];
		$projectnm = $_POST['projectnm'];
		$subproject = $_POST['subproject'];
		$exp_dt = $_POST['exp_dt'];
		$expres = $_POST['expres'];
		$expresdt = $_POST['expresdt'];
		
		//echo "SELECT u.*, b.* FROM exp_journal_expenditure u, exp_journal_entry b WHERE u.`journal_id` = b.`id` AND `exp_dt`='$exp_dt' AND `expense_reasons`='$expres' AND `expense_reasons_subgroup`='$expresdt' AND b.employee_name='$empnm' AND b.project='$projectnm' AND b.subproject='$subproject' AND b.finl_aprvl!='2'";
		$sql = mysqli_query($con,"SELECT u.*, b.* FROM exp_journal_expenditure u, exp_journal_entry b WHERE u.`journal_id` = b.`id` AND `exp_dt`='$exp_dt' AND `expense_reasons`='$expres' AND `expense_reasons_subgroup`='$expresdt' AND b.employee_name='$empnm' AND b.project='$projectnm' AND b.subproject='$subproject' AND b.finl_aprvl!='2'");
		$count = mysqli_num_rows($sql);
		$total_pages = $count;
		echo $total_pages;
  }
  
  
  if($action=="checkshtnodup") {
		$shtno = $_POST['shtno'];
		$expjrnlexpndtre=mysqli_query($con,"SELECT * FROM exp_journal_entry WHERE shtno='$shtno'"); 
    echo $countexpndtre=mysqli_num_rows($expjrnlexpndtre);
  }
  ?>
  <?php
  	if($action=="empdtls") {
		$empnm = $_POST['empnm'];
	  	$exp_dt = $_POST['exp_dt'];
		$expres = $_POST['expres'];
		$expresdt = $_POST['expresdt'];

		$subqry=mysqli_query($con,"SELECT `subtypenm` FROM fin_grouping_subtype WHERE id='$expres'");
		$submitdt=mysqli_fetch_object($subqry);
		$headname=$submitdt->subtypenm; 
		$sql = "SELECT `fullname` FROM mstr_emp	WHERE `id`='$empnm'";
		$res = mysqli_query($con, $sql);
		$fthsplr = mysqli_fetch_object($res);
	?>
  <div class="panel panel-info" style="margin-bottom: 0px;">
		<div class="panel-body" id="showledgerstmtdiv">
			<div style="height: 450px; overflow: auto">
				<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;">
			    <thead>
			    	<tr><td colspan="6"><strong>Payment Details :</strong></td></tr>
			    	<tr class="warning">
			    		<td colspan="6">
			    			<strong>Customer Name : </strong><?php echo $fthsplr->fullname;?><br>
								<strong>Head Name : </strong><?php echo $headname;?><br>
			    		</td>
			    	</tr>
						<tr class="info">
							<th style="text-align: center;">Slno</th>
				            <th style="text-align: center;">Expense Date</th>
				            <th style="text-align: center;">Reference No.</th>
				            <th style="text-align: center;">Amount</th>
						</tr>
			    </thead>
			    <tbody>
			    	<?php
			    		$qury = mysqli_query($con,"SELECT u.*, b.id as bid, b.ref_no, b.employee_name FROM exp_journal_expenditure u, exp_journal_entry b WHERE u.`journal_id` = b.`id` AND b.`employee_name`='$empnm' AND u.`expense_reasons`='$expres' ORDER BY u.`id` DESC LIMIT 15");
							$st=1;
							$count = mysqli_num_rows($qury);
							if ($count>0) {
							while($row = mysqli_fetch_object($qury)){
							$subqry=mysqli_query($con,"SELECT x.*,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE expense_reasons='$row->expense_reasons' AND y.`id`=x.`expense_reasons` ORDER BY x.`id`");
					    $expendituredata=mysqli_fetch_object($subqry);
					    ?>
						<tr onclick="alldetails(<?php echo $row->journal_id. ',' .$row->expense_reasons. ',' .$row->expense_reasons_subgroup; ?>)" style="cursor: pointer;">
							<td align="center"><?php echo $st; ?></td>
							<td align="center"><?php echo $row->exp_dt; ?></td>
							<td align="center"><?php echo $row->ref_no; ?></td>
							<td align="center"><?php	echo $row->amount;?></td>
						</tr>
						<?php	$st++; } }else{ ?>
							<tr> <td colspan="4" style="text-align:center;">No Records Found </td></tr>
						<?php	} ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
<?php } ?>
<?php
  if($action=="expdtls") {
	$jourid = $_POST['jourid'];
	$headid = $_POST['headid'];
	$subproid = $_POST['subproid'];
	$qury = mysqli_query($con,"SELECT u.*, p.`pname`,y.id as yid,y.col_nm ,y.lnkwith, b.id as bid, b.ref_no, b.employee_name, b.organisation, b.shtno, b.dt, b.entered_by, b.project FROM exp_journal_expenditure u, `prj_project` p,fin_grouping_subtype y , exp_journal_entry b WHERE u.`journal_id` = b.`id` AND u.`journal_id`='$jourid' AND u.`expense_reasons`='$headid' AND u.`expense_reasons_subgroup`='$subproid' AND y.`id`=u.`expense_reasons` AND b.`project`=p.`id`");
	$expdt=mysqli_fetch_object($qury);
  $emp_name=$expdt->employee_name;
	$sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$expdt->employee_name'");
	$fetchqwerty=mysqli_fetch_object($sqlqwerty);
	$sqlentqwerty=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$expdt->entered_by'");
	$entfetchqwerty=mysqli_fetch_object($sqlentqwerty); 
	$sql = "SELECT `fullname` FROM mstr_emp	WHERE `id`='$emp_name'";
	$res = mysqli_query($con, $sql);
	$fthsplr = mysqli_fetch_object($res);
	$orgsql = "select * from prj_organisation where `status`='1' and id='$expdt->organisation'";
	$orgres = mysqli_query($con, $orgsql);
	$orgfthsplr = mysqli_fetch_object($orgres);
?>

  <div class="panel" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-body" id="showledgerstmtdiv">
			<table width="100%" class="table table-bordered" style="margin-bottom:2px;">
				<tr><td colspan="6"><strong>Payment Details :</strong></td></tr>
				<tr>
					<td>
						<strong>Reference No : </strong><?=$expdt->ref_no?><br>
						<strong>Exp Sheet No : </strong><?=$expdt->shtno?><br>
						<strong>Expense Date : </strong><?=$expdt->dt?><br>
						<strong>Entered By : </strong><?=$entfetchqwerty->fullname?><br>
					</td>
					<td>
						<strong>Organisation : </strong><?=$orgfthsplr->organisation?><br>
						<strong>Project : </strong><?=$expdt->pname?><br>
						<strong>Expense For : </strong><?=$fetchqwerty->fullname?>
					</td>					
				</tr>
			</table>
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;">
		    <thead>
				<tr class="info">
					<th style="text-align: center;">Slno</th>
		            <th style="text-align: center;">Expense Date</th>
		            <th style="text-align: center;">Expense Head</th>
		            <th style="text-align: center;">Attachment</th>
		            <th style="text-align: center;">Amount</th>
		            <th style="text-align: center;">Remark</th>
				</tr>
		    </thead>
		    <tbody>
		    	<?php
		    		$allqury = mysqli_query($con,"SELECT * FROM exp_journal_expenditure WHERE journal_id='$jourid'");
					$st=1;
					while($row = mysqli_fetch_object($allqury)){
						$subqry1=mysqli_query($con,"SELECT `subtypenm`,`col_nm`,`lnkwith`  FROM fin_grouping_subtype WHERE id='$row->expense_reasons'");
						$submitdt=mysqli_fetch_object($subqry1);
						$headname=$submitdt->subtypenm; 
						$col_nm=$submitdt->col_nm; 
						$lnkwith=$submitdt->lnkwith; 
						if ($col_nm!=="") {
							$subqry=mysqli_query($con,"SELECT $col_nm  from $lnkwith WHERE id='$expdt->expense_reasons_subgroup'");
							$submitdt1=mysqli_fetch_object($subqry);
							$user_name=$submitdt1->$col_nm; 
						}else{
							$user_name=$headname;
						}
						$user_name=ucwords(strtolower($user_name));				    		
						$headname=ucwords(strtolower($headname));
					    ?>
						<tr>
							<td align="center"><?php echo $st; ?></td>
							<td align="center"><?php echo $row->exp_dt; ?></td>
							<td align="center"><?=$user_name." (".$headname.")"?></td>
							<td align="center">
								<?php if($row->attachment!=''){ ?>
								<a href="dwnload_file.php?download_file=<?php echo $row->attachment; ?>"><?php  echo $row->attachment; ?></a>  
	              				<?php }?>
								<?php
								$queryimg = mysqli_query($con,"SELECT * FROM `exp_journal_attachment` WHERE `journal_id`='$jourid' AND `expenditure_id`='$row->id'");
								while($fetchimg = mysqli_fetch_object($queryimg)){
								 ?>
							 <a href="viewjournalimg.php?imgid=<?php echo $fetchimg->attachment; ?>" target="_blank"><?php  echo $fetchimg->attachment; ?></a> 
							 <?php echo "</br>"; } ?>
							</td>
							<td align="center"><?php echo $row->amount; ?></td>
							<td align="center"><?php echo $row->remark; ?></td>
						</tr>
					<?php $st++; }?>
				</tbody>
			</table>
		</div>
	</div>
<?php } ?>