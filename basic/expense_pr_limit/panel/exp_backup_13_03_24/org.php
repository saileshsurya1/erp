<?php
require_once('../../auth.php');
require_once('../../config.php'); 
$orgns = $_REQUEST['orgns'];

?>		
		<span style="float:right; padding-right:10px;padding-top:10px;">                               
	        <form method="post" class="form-inline" action="print_exp_report.php">                                     
	            <input type="hidden" name="orgn" value="<?php echo $orgns;?>">
	            <input type="submit" name="smtdown_treport" value="Print List" class="btn btn-primary btn-xs">
	        </form>
	    </span>
		<span style="float:right; padding-right:10px;padding-top:10px;">                               
	        <form method="post" class="form-inline" action="dwnlod_exp_report.php">                                     
	            <input type="hidden" name="orgn" value="<?php echo $orgns;?>">
	            <input type="submit" name="smtdown_treport" value="Download List" class="btn btn-primary btn-xs">
	        </form>
	    </span>
        <div class="row">	
			<div class="col-lg-12">		
				<div class="panel-body" >	
					<table id="paginationSimpleNumbers" class="table table-striped table-hover" width="100%">
						<thead class="thead-dark"> 
							<tr> 
								<th width="10%" style="background-color: #85929E;color: white;">SL.NO.</th>
								<th width="24%" style="background-color: #85929E;color: white;">Employees Name</th>
								<th width="15%" style="background-color: #85929E;color: white;">Employees Code</th>
								<th width="12%" style="background-color: #85929E;color: white;">Opening Balance</th>
								<th width="12%" style="background-color: #85929E;color: white;">Debit</th>
								<th width="12%" style="background-color: #85929E;color: white;">Credit</th>
								<th width="15%" style="background-color: #85929E;color: white;">Balance</th>
							</tr>
						</thead>
						<tbody>
							<?php 						
							$sql = mysqli_query($con,"SELECT DISTINCT empname from exp_employee_ledger where org='$orgns'");
							 $total_results = mysqli_num_rows($sql);
							 $i=1;
							 if($total_results>0)
							 {
							  while($row=mysqli_fetch_object($sql)){ ?>  
							<tr>						
							 	<td><?php echo $i;  $i++; ?></td>
								<td><?php $fnmsql=mysqli_query($con,"SELECT fullname from mstr_emp where id='$row->empname'");
									$fnm=mysqli_fetch_object($fnmsql); ?>
									<a href="report.php?empid=<?php echo $row->empname; ?>&org=<?php echo $orgns; ?>">  <?php echo $fnm->fullname; ?></a></td>
								<?php
								$empcode=mysqli_query($con,"SELECT emp_cre_id from hr_assign_department where empname_id ='$row->empname' and status='1'");
									
									$rows=mysqli_num_rows($empcode);
									if($rows>0){
										$empcode=mysqli_fetch_object($empcode);
										$empcode=$empcode->emp_cre_id;
									}else{
										$empcode="NA";
									} ?>									
								<td> 
									<?php echo $empcode;  ?>									
								</td>
								
								<?php $ext=mysqli_query($con,"SELECT * from fin_opening_balance where seltypname='$row->empname' and orgnsn='$orgns'");
								if(mysqli_num_rows($ext)>0){
									$dta=mysqli_fetch_object($ext);
									$amount=$dta->opnbalamt;
								}else{
									$amount=0;
								}
								 ?>
								<td> &#x20B9; <?php echo $amount; ?></td>
								<?php
								$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where org='$orgns' and empname='$row->empname' and amnttyp='credit'  ORDER BY `id` DESC");
								$rows=mysqli_num_rows($sqlamount);									
								$ttlcredit=0;
								if($rows>0){
									$dataamount=mysqli_fetch_object($sqlamount);
									$ttlcredit=$dataamount->sumamount;
								} ?>
								<td>
									<?php     
									$ttldebit="0"; 
									echo $ttldebit; ?>
							    </td>
								<td>&#x20B9; <?php echo $ttlcredit; ?></td>
								<td>&#x20B9; <?php $bal=$amount-$ttldebit+$ttlcredit; 
												   echo $bal; ?></td>
							</tr>
								<?php
							} }else
							{ ?>
								<tr> 
									<td colspan="8" style="text-align: center;"> No records found ...</td>
								</tr>	
					  <?php } ?>														
							</tbody>
						</table>
					</div>
				</div>
			</div>
<script>
	$(document).ready(function () {
	  //Pagination numbers
	  $('#paginationSimpleNumbers').DataTable({
		"pagingType": "simple_numbers"
	  });
	});
</script>