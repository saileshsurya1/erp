<?php
	//======================================================================================
	# Module Name: Expense Module
	# Page Name: payrequestutil.php
	# About Page: This page is used for Functionalities of Finance Reports.
	# Creation By: Banita
	# Creation Date: 2022-09-19
	# Linked Page(s): dbFunctions.php
	//======================================================================================

	//=======functions for Vendor, transporter and employees financial report.

	require_once('../../../auth.php');
	require_once('../../../config.php');
	include_once('../../../approvalmatrixfunction.php');
	include "dbFunctions.php";
	$db = new Dbfunctions($con);
	$action=$_REQUEST['action'];
	if($action=="singleempledgerstmt"){
		$from_date=$_POST['from_date'];
		$to_date= $_POST['to_date'];
		$orgns=$_POST['orgns'];
		$cust_id=$_POST['cust_id'];
		$fmfd=date("Y-m-d",strtotime($from_date));
		$fmtd=date("Y-m-d",strtotime($to_date));
		//echo"<br>from_date=".$from_date;
		//==============use function=========
		$en_ledgdtls=$db->getEmpLedgerstatement($fmfd,$fmtd,$orgns,$cust_id);
		$ledgdtls=json_decode($en_ledgdtls,true);
		$fromdate=$ledgdtls['fromdate'];
		$todate=$ledgdtls['todate'];
		$organisation=$ledgdtls['organisation'];
		$companynm=$ledgdtls['companynm'];
		$ob=$ledgdtls['ob'];
		if(isset($ledgdtls['filter_ledg_array'])){
			$filter_ledg_array=$ledgdtls['filter_ledg_array'];		
		}
		//==============use function=========
?>
		<!-- date picker -->
		<!-- <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
		<script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script> -->
		<!-- date picker -->
		<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
			<div class="panel-heading">
				<div class="row">
					<!-- <div class="col-lg-2">
						<div class="form-group">
							<input type="text" name="fdts" id="fdts" value="<?php echo $fmfd; ?>" class="form-control dtt2" readonly>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<input type="text" name="tdts" id="tdts" value="<?php echo $fmtd; ?>" class="form-control dtt2" readonly>
						</div>
					</div>	 -->		
					<div class="col-lg-9 col-md-9 col-sm-6 col-xs-12">
						<strong><?=ucwords(strtolower($companynm))?> LEDGER</strong>
					</div>
				</div>
			</div>
			<div class="panel-body" id="showledgerstmtdiv">
				<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
					<thead>
						<tr class="warning">
							<td colspan="4">
								<strong>Employee Name : </strong><?=$companynm?><br>
								<strong>Organisation : </strong><?=$organisation?>
							</td>
							<td colspan="3">
								<?php if(isset($ob)){ ?><strong>Opening Balance : </strong>&#8377;<?=$ob?><?php } ?>
							</td>
						</tr>
						<tr class="info">
							<th style="text-align: center;">S/N</th>
							<th style="text-align: center;">Date</th>
							<th style="text-align: center;">Reference</th>
							<th style="text-align: center;">Particulars</th>
							<th style="text-align: right;">Dr.</th>
							<th style="text-align: right;">Cr.</th>
							<th style="text-align: right;">Balance</th>
						</tr>
					</thead>
					<tbody>
						<?php if(count($filter_ledg_array)>0){
							$sl=0;
							$all_dr=0;
							$all_cr=0;
							$all_bal=0;
							//echo'<pre>';print_r($filter_ledg_array);
							foreach ($filter_ledg_array as $key => $custrec) {

								$type=$custrec['type'];
								$id=$custrec['id'];
								$invoice_no=$custrec['invoice_no'];

								/*if($type==2){
									$reference=$custrec['particular_name'];
									$particular_name=$invoice_no;
								}
								else*/ 
								if($type==6 || $type==5 || $type==3 || $type==2){
									$particular_name=$custrec['particular_name'];
									$reference=$invoice_no;
								}else{
									$particular_name=$invoice_no;
									$reference='';
								}
								$all_dr+=$dr=$custrec['dr'];
								if($dr=="")$dr='0.00';
								$all_cr+=$cr=$custrec['cr'];
								if($cr=="")$cr='0.00';
								$all_bal+=$bal=$custrec['bal'];
								$dr=number_format((float)$dr, 2, '.', '');
								$cr=number_format((float)$cr, 2, '.', '');
								$bal=number_format((float)$bal, 2, '.', '');
								$createddate=$custrec['createddate'];
								$createddate=date("d-m-Y",strtotime($createddate));
								$sl++;
								if($type==7){ ?>
									<tr>
								<?php }else{ ?>
									<tr onclick="showVendInvDtls(<?=$type?>,<?=$id?>,4)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
								<?php } ?>
									<td align="center"><?=$sl?></td>
									<td align="center"><?=$createddate?></td>
									<td align="center"><?=$reference?></td>
									<td align="center"><?=$particular_name?></td>
									<td align="right">&#8377;<?=$dr?></td>
									<td align="right">&#8377;<?=$cr?></td>
									<td align="right">&#8377;<?=$bal?></td>
								</tr>
								<?php
							}
							$all_dr=number_format((float)$all_dr, 2, '.', '');
							$all_cr=number_format((float)$all_cr, 2, '.', '');
							$all_bal=number_format((float)$all_bal, 2, '.', '');
							?>
							<tr>
								<td colspan="4" align="right"><strong>Total</strong></td>
								<td align="right">&#8377;<strong><?=$all_dr?></strong></td>
								<td align="right">&#8377;<strong><?=$all_cr?></strong></td>
								<td align="right">&#8377;<strong><?=$bal?></strong></td>
							</tr>
						<?php }else{ ?>
							<tr>
								<td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
								<td align="right">&#8377;0.00</td>
								<td align="right">&#8377;0.00</td>
								<td align="right">&#8377;<?=$ob?></td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
<?php
	}
	if($action=="emppaymenthist"){
	 	$cust_id=$_POST['cust_id'];
?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-body" id="showledgerstmtdiv">
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
					<tr> 
            			<?php $session_id =$_SESSION['ERP_SESS_ID']; ?>
						<th>Sl. No.</th>                                            
						<th>Request No.</th>
						<th>Request By</th>
						<th>Request for</th>
						<th>Total Amount</th>
						<th>Project</th>
						<th>Department</th>
						<th>Organisation</th>
						<th>Purpose</th>
						<th>Request Date</th>
						<th>Status</th>
						<th>Status Details</th>
					</tr>
			    </thead>
			    <tbody>
            		<?php            
						$enteredid=$_SESSION['ERP_SESS_ID'];
            			$result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`project_id`,x.`sub_project_id`,x.`bill_milestone`,x.`dept_id`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,x.stg_count_progrs,x.created_by,x.pay_type,x.prj_org_id,a.`fullname`,b.`pname`,h.`id` AS dpid,h.`dept_name`,o.`organisation` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b,`hr_department` h ,`prj_organisation` o where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`dept_id`=h.`id` AND x.`req_for`='$cust_id'  AND x.`status`='1' AND x.`prj_org_id`=o.`id`  order by x.`id` desc LIMIT 10");
            			$total_results = mysqli_num_rows($result); 
            			$st=1;
            			while($fetch=mysqli_fetch_object($result))  
            			{ 
					?>
              		<tr> 
                		<td><?php echo $st; ?></td> 
                		<td><?php echo $fetch->req_no; 
								$requestno=$fetch->req_no;
							?>
						</td>
                		<td>
                  			<?php
                  				$sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$fetch->req_by' and status='1'");
                  				$fetchqwerty=mysqli_fetch_object($sqlqwerty);
                  			?>
                  			<?php  echo $fetchqwerty->fullname; ?>
						</td>
                		<td><?php echo $fetch->fullname; ?></td>
                		<!-- <td><?php // if($fetch->req_for_emp_code=="0"){ echo "NA";}else{ echo $fetch->req_for_emp_code;} ?></td>  -->
                		<td> &#x20B9;<?php echo $fetch->total_amount; ?></td>
                		<td><?php echo $fetch->pname; ?></td>
                		<?php 
                  			if ($fetch->dept_id!="0") {
                   				$deptartment = $fetch->dept_name;
                  			}else{
                    			$deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->req_for' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->req_for')");
                    			$fetchdept = mysqli_fetch_object($deptquery);
                    			$dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
                    			$fetchdptnm = mysqli_fetch_object($dptnmquery);
                    			$department = $fetchdptnm->dept_name;
                  			}
						?>
                		<td><?php echo $deptartment; ?></td>
                			<td><?php echo $fetch->organisation; ?></td>
                		<td><?php echo $fetch->purpose; ?></td>
                		<td><?php echo date("d-m-Y",strtotime($fetch->created_on)); ?></td>
                		<!-- <td>Purpose</td> --> 
                		<!-- <td><?php //echo $fetch->debit_balnc; ?></td> -->
                		<td>
                  			<?php 
								$stat = $fetch->is_approve_show;
								if ($stat == 1) {
                                    echo "<span style='color: #10e034f7;'>Approved</span>";
                                }
                                else if ($stat == 0) {
                                    echo "<span style='color: #0f6d69;'>Request Raised</span>";
                                }
                                else if ($stat == 2) {
                                    echo "<span style='color: #305837bf;'>Pending</span>";
                                }
                                else if ($stat == 3) {
                                    echo "<span style='color: #10e034f7;'>Recheck</span>";
                                }
                                else if ($stat == 4) {
                                    echo "<span style='color: #9da706;'>Hold</span>";
                                }
                                else if($stat == 6) {
                                    echo "<span style='color: #ff0000f7;'>Reject</span>";
                                }
							?>           
                		</td>
                		<td>
                  			<?php
                    			// $expenditure = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `exp_pyrq_aprvl_rcrd` x,`mstr_emp` y WHERE exp_pyrq_id='$fetch->id'  and x.`aprvr_id`=y.`id` ORDER BY x.`id` DESC LIMIT 1");
                    			// $apprvrcd=mysqli_fetch_object($expenditure);
                  				// if ($fetch->is_approve_show == 1 || $fetch->is_approve_show == 2) {
                    			// 	$apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(x.fullname) AS frstemp ,y.* from `mstr_emp` x ,`exp_pyrq_payaprv_emp` y where x.id IN(y.pyrq_empnm) AND `pyrq_amtid`='$fetch->amt_range_id' AND `pyrq_stage`='$fetch->nxt_aprvl_stage'");
								// 	$apprvdata=mysqli_fetch_object($apprvchk);
                    			// 	echo "<span style='color: #0f6d69;'>Pending With ".$apprvdata->frstemp."</span>";
                  				// }if($fetch->is_approve_show == 3){
                    			// 	echo "<span style='color: #0f6d69;'>Approved by ".$apprvrcd->fullname."</span>";
                  				// }if($fetch->is_approve_show == 4){
                    			// 	echo "<span style='color: #0f6d69;'>Hold by ".$apprvrcd->fullname."</span>";
                  				// }if($fetch->is_approve_show == 5){  
                    			// 	echo "<span style='color: #0f6d69;'>Object by ".$apprvrcd->fullname."</span>";
                  				// }if($fetch->is_approve_show == 6){
                    			// 	echo "<span style='color: #0f6d69;'>Reject by ".$apprvrcd->fullname."</span>";
                  				// }
								  
								if ($fetch->pay_type == 'Infra') {
									$url = "expense/panel/payment_reqst_by_me/infrapayreqbyme.php";	
								} else {
									$url = "expense/panel/payment_reqst_by_me/payreqbyme.php";	
								}	
								$menuid = getMenuById($con, $url);  
								$i = $start + 1;
								$stat = $fetch->is_approve_show;
								$stage_no = $fetch->stg_count_progrs;
								$projectid= $fetch->project_id;
								$subprjectid= $fetch->sub_project_id;
								$requestamt = $fetch->total_amount;
								$table = "exp_pyrq_aprvl_rcrd";
								$fieldname = "exp_pyrq_id";
								$refid = $fetch->id;
								$refcolmn = "approve_status";
								$empid = $fetch->created_by;
								$deptid = getdeptid($con, $empid);
								$approver_array=[];
								$employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
								if ($stat == 0) {
									$status = 'Request Raised';
									//$color = 'color:orange';
								} else {
									$getfield = "action";
									$status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
									//$color = 'color:green';
								}
								if ($stat == 0 || $stat == 2) {
									
									$data = payliststatuswith($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
									$color1 = 'color:Red';
								} else {
									$data = statuswithother($con, 'exp_pyrq_aprvl_rcrd', 'exp_pyrq_id', $fetch->id, $stat, 'aprvr_id');
									
									$color1 = 'color:Green';
								}
								echo '<font color="' . $color1 . '">' . (!empty($data) ? $data : 'Not Available') . '</font>';	
								
                  			?>
                		</td>
              		</tr> 
            		<?php 
						$st++; 
            			}
            			// Error Message For Record Not Found.
            		?>
          		</tbody>
			</table>
		</div>
	</div>
<?php
	}
?>
<?php
	if($action=="emppaymentledg"){
	 	$cust_id=$_POST['cust_id'];
?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-body" id="showledgerstmtdiv">
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
					<tr> 
	            		<?php $session_id =$_SESSION['ERP_SESS_ID']; ?>
						<th>Sl. No.</th>                                            
						<th>Request No.</th>
						<th>Request By</th>
						<th>Request for</th>
						<th>Project</th>
						<th>Department</th>
						<th>Purpose</th>
						<th>Request Date</th>
						<th>Total Amount</th>
	          		</tr>
			    </thead>
				<tbody>
          			<?php            
          				$enteredid=$_SESSION['ERP_SESS_ID'];
          				$result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`project_id`,x.`sub_project_id`,x.`bill_milestone`,x.`dept_id`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,a.`fullname`,b.`pname`,h.`id` AS dpid,h.`dept_name` from `exp_payment_request` x, `mstr_emp` a,`prj_project` b,`hr_department` h where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`dept_id`=h.`id` AND x.`req_for`='$cust_id'  AND x.`status`='1'  order by x.`id` desc LIMIT 10");
						$total_results = mysqli_num_rows($result); 
						$st=1;
						$total_price = 0;
						while($fetch=mysqli_fetch_object($result))  
						{
          					$total_price += $fetch->total_amount;
           			?>
          			<a onclick="showemplelegderdtls()"> 
          			<tr> 
              			<td><?php echo $st; ?></td> 
              			<td><?php echo $fetch->req_no; 
              				$requestno=$fetch->req_no;
              				?>
						</td>
              			<td>
              				<?php
              					$sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$session_id' and status='1'");
              					$fetchqwerty=mysqli_fetch_object($sqlqwerty);
              				?>
              				<?php echo $fetchqwerty->fullname; ?>
						</td>
              				<td><?php echo $fetch->fullname; ?></td>
              			<td><?php echo $fetch->pname; ?></td>
						<?php 
							if ($fetch->dept_id!="0") {
								$deptartment = $fetch->dept_name;
							}else{
								$deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->req_for' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->req_for')");
								$fetchdept = mysqli_fetch_object($deptquery);
								$dptnmquery = mysqli_query($con,"SELECT `dept_name` FROM `hr_department` WHERE `id`='$fetchdept->department_id'");
								$fetchdptnm = mysqli_fetch_object($dptnmquery);
								$department = $fetchdptnm->dept_name;
							}
						?>
              			<td><?php echo $deptartment; ?></td>
              			<td><?php echo $fetch->purpose; ?></td>
              			<td><?php echo date("d-m-Y",strtotime($fetch->created_on)); ?></td>
              			<td> &#x20B9;<?php echo $fetch->total_amount; ?></td>
            		</tr> 
          			</a>
          			<?php 
						$st++; 
          				}
          				// Error Message For Record Not Found.
          			?>
					<tr>
						<td colspan="8" style="text-align: right;">Total Amount</td>
						<td>&#x20B9;<?php echo $total_price; ?></td>
					</tr>
        		</tbody>
			</table>
		</div>
	</div>
<?php } ?>
<?php
	if($action=="inprocessrcd"){
	 	$cust_id=$_POST['cust_id'];
?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-body" id="showledgerstmtdiv">
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Reference</th>
						<th style="text-align: center;">Particulars</th>
						<th style="text-align: right;">Dr.</th>
						<th style="text-align: right;">Cr.</th>
					</tr>
			    </thead>
			    <tbody style="overflow:scroll; height:400px;">
					<?php 
						$result = mysqli_query($con,"SELECT * FROM (
							(SELECT 2 AS type, b.id, b.req_no AS invoice_no, NULL AS cr, b.total_amount AS dr, b.created_on AS createddate, NULL AS invtype, b.req_for AS particulars FROM exp_payment_request b, `fin_payment_entry_expense` a WHERE b.req_for=$cust_id AND  a.`expreqno`!='' AND a.`expreqno`!=b.`req_no` AND b.is_approve_show!='1' AND b.is_approve_show!='6' AND b.created_on>='2024-01-01' GROUP BY b.req_no)
							UNION ALL
							(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=0  AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=1 AND a.entry_date>='2024-01-01' AND nm=$cust_id))
							UNION ALL
							(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=0 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=2 AND a.entry_date>='2024-01-01' AND nm=$cust_id))
							UNION ALL
							(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.pay_approval_stat !='6' AND a.trnscto='Expense' AND a.trnsc_type='Credit' AND c.transac_dt>='2024-01-01' AND b.expns_for=$cust_id)
							UNION ALL
							(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.pay_approval_stat !='6' AND a.trnscto='Expense' AND a.trnsc_type='Debit' AND c.transac_dt>='2024-01-01' AND b.expns_for=$cust_id)
							UNION ALL
							(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.pay_approval_stat !='6' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND c.transac_dt>='2024-01-01' AND b.particlr=$cust_id AND b.othrhd=78)
							UNION ALL
							(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.pay_approval_stat !='6' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND c.transac_dt>='2024-01-01' AND b.particlr=$cust_id AND b.othrhd=78)
							) results
							ORDER BY createddate ASC");
						$total_results = mysqli_num_rows($result); 
						$st=1;
						$total_price = 0;
						while($fetch=mysqli_fetch_object($result))  
						{
							$type=$fetch->type;
							$id=$fetch->id;
							$invoice_no=$fetch->invoice_no;
							if($type==6 || $type==5 || $type==3 || $type==2){
								$particular_name=$fetch->particular_name;
								$reference=$invoice_no;
							}else{
								$particular_name=$invoice_no;
								$reference='';
							}
					?>
					<tr>
						<td align="center"><?php echo $st?></td>
						<td align="center"><?php echo $fetch->createddate; ?></td>
						<td align="center"><?php echo $reference?></td>
						<td align="center"><?php echo $fetch->particular_name?></td>
						<td align="right">&#8377;
							<?php
								if ($fetch->dr=="") {
									echo	"0.00";
								}else{
									echo $fetch->dr;
								}
							?>
						</td>
						<td align="right">&#8377;
							<?php
								if ($fetch->cr=="") {
									echo	"0.00";
								}else{
									echo $fetch->cr;
								}
							?>
						</td>
					</tr>
					<?php $st++; } ?>
				</tbody>
			</table>
		</div>
	</div>
<?php } ?>
<?php
	if($action=="edtinprocessrcd"){
		$cust_id=$_POST['cust_id'];
	 	$editedid=$_POST['acteditedid'];
?>
	<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
		<div class="panel-body" id="showledgerstmtdiv">
			<table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
			    <thead>
					<tr class="info">
						<th style="text-align: center;">S/N</th>
						<th style="text-align: center;">Date</th>
						<th style="text-align: center;">Reference</th>
						<th style="text-align: center;">Particulars</th>
						<th style="text-align: right;">Dr.</th>
						<th style="text-align: right;">Cr.</th>
					</tr>
			    </thead>
			    <tbody style="overflow:scroll; height:400px;">
					<?php 
						$result = mysqli_query($con,"SELECT * FROM (
							(SELECT 2 AS type, b.id, b.req_no AS invoice_no, NULL AS cr, b.total_amount AS dr, b.created_on AS createddate, NULL AS invtype, b.req_for AS particulars FROM exp_payment_request b, `fin_payment_entry_expense` a WHERE b.req_for=$cust_id AND  a.`expreqno`!='' AND a.`expreqno`!=b.`req_no` AND b.`id`!=$editedid AND b.is_approve_show!='1' AND b.is_approve_show!='6' AND b.created_on>='2024-01-01' GROUP BY b.req_no)
							UNION ALL
							(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=0  AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=1 AND a.entry_date>='2024-01-01' AND nm=$cust_id))
							UNION ALL
							(SELECT 5 AS type, a.id, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate, b.inv_typ, b.nm FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id WHERE a.status=0 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE inv_typ=78 AND dc_typ=2 AND a.entry_date>='2024-01-01' AND nm=$cust_id))
							UNION ALL
							(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.trnscto='Expense' AND a.trnsc_type='Credit' AND c.transac_dt>='2024-01-01' AND b.expns_for=$cust_id)
							UNION ALL
							(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.trnscto='Expense' AND a.trnsc_type='Debit' AND c.transac_dt>='2024-01-01' AND b.expns_for=$cust_id)
							UNION ALL
							(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.trnscto='Others' AND a.trnsc_type='Credit' AND c.transac_dt>='2024-01-01' AND b.particlr=$cust_id AND b.othrhd=78)
							UNION ALL
							(SELECT 6 AS type, a.id, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate, NULL AS invtype, a.bankacc_id FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id WHERE a.pay_approval_stat!='2' AND a.trnscto='Others' AND a.trnsc_type='Debit' AND c.transac_dt>='2024-01-01' AND b.particlr=$cust_id AND b.othrhd=78)
							) results
							ORDER BY createddate ASC");
						$total_results = mysqli_num_rows($result); 
						$st=1;
						$total_price = 0;
						while($fetch=mysqli_fetch_object($result))  
						{
						    $type=$fetch->type;
				    		$id=$fetch->id;
				    		$invoice_no=$fetch->invoice_no;
				    		if($type==6 || $type==5 || $type==3 || $type==2){
				    			$particular_name=$fetch->particular_name;
				    			$reference=$invoice_no;
				    		}else{
				    			$particular_name=$invoice_no;
				    			$reference='';
				    		}
					?>
					<tr>
						<td align="center"><?php echo $st?></td>
						<td align="center"><?php echo $fetch->createddate; ?></td>
						<td align="center"><?php echo $reference?></td>
						<td align="center"><?php echo $fetch->particular_name?></td>
						<td align="right">&#8377;
							<?php
							if ($fetch->dr=="") {
								echo	"0.00";
							}else{
								echo $fetch->dr;
							}
							?>
						</td>
						<td align="right">&#8377;
							<?php
							if ($fetch->cr=="") {
								echo	"0.00";
							}else{
								echo $fetch->cr;
							}
							?>
						</td>
					</tr>
					<?php $st++; } ?>
				</tbody>
			</table>
		</div>
	</div>
<?php } ?>