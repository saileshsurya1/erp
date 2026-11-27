<?php
require_once('../auth.php');
require_once('../config.php'); 
$orgns = $_REQUEST['orgns'];  
$fdt = "";
$tdt = "";

$orgns = $_REQUEST['orgns'];  
 
if($_REQUEST['fdts'] !=null && $_REQUEST['tdts']!=null)
{
	$fdt = date('Y-m-d', strtotime($_REQUEST['fdts']));
    $tdt = date('Y-m-d', strtotime($_REQUEST['tdts']));
	$ddt = " and (`userdt` between '$fdt' and '$tdt')";
	
}
else
{
	$ddt = "";
	
}
?>




        <div class="row">	
		<div class="col-lg-12">		
<div class="panel-body" >	

<table id="paginationSimpleNumbers" class="table table-striped table-hover" width="100%">
<thead class="thead-dark"> 
	<tr> 
		<th width="2%"><b><u>#</u></b></th>
		<th width="18%"><b><u>Emp Name</u></b></th>
		<th width="10%"><b><u>Emp Code</u></b></th>
		<th width="14%"><b><u>Openning</u></b></th>
		<th width="14%"><b><u>Debit</u></b></th>
		<th width="14%"><b><u>Credit</u></b></th>
		<th width="14%"><b><u>Gstin</u></b></th>
	</tr>
</thead> 
<tbody>

<?php

$sql = mysqli_query($con,"select DISTINCT employee_name from exp_journal_entry where organisation='$orgns'") or die(mysqli_error($con));
$i = 1; 
while($row=mysqli_fetch_object($sql)){ ?>
							<tr>						
							 	<td><?php echo $i; ?></td>
								<td><?php $fnmsql=mysqli_query($con,"select fullname from mstr_emp where id='$row->employee_name'");
											$fnm=mysqli_fetch_object($fnmsql);
								 ?>
									<a href="report.php?empid=<?php echo $row->employee_name; ?>&org=<?php echo $orgns; ?>">  <?php echo $fnm->fullname; ?></a></td>
								<?php  

								$empcode=mysqli_query($con,"select emp_cre_id from hr_assign_department where empname_id ='$row->employee_name' and status='1'");
									
									$rows=mysqli_num_rows($empcode);
									if($rows>0){
										$empcode=mysqli_fetch_object($empcode);
										$empcode=$empcode->emp_cre_id;
									}else{
										$empcode="NA";
									}   ?>									
								<td> 
									<?php echo $empcode;  ?>									
								</td>
								
								<?php $ext=mysqli_query($con,"select * from fin_opening_balance where seltypname='$row->employee_name' and orgnsn='$orgns'") or die(mysqli_error($con));
								if(mysqli_num_rows($ext)>0){
									$dta=mysqli_fetch_object($ext);
									$amount=$dta->opnbalamt;
								}else{
									$amount=0;
								}
								 ?>
								<td> &#x20B9; <?php echo $amount; ?></td>
								
								<?php 
								$sqlamount=mysqli_query($con,"select y.amount from exp_journal_entry x,exp_journal_expenditure y where x.`organisation`='$orgns' and x.employee_name='$row->employee_name' and x.id=y.journal_id  order by x.id desc") or die(mysqli_error($con));

								$rows=mysqli_num_rows($sqlamount);
									
									$ttlcredit=0;
									while($dataamount=mysqli_fetch_object($sqlamount)){ 
										$credit=$dataamount->amount;
										$ttlcredit=$ttlcredit+$credit;
									}   ?>
								<td>
											<?php     $ttldebit="0"; 
											  echo $ttldebit; ?>
							    </td>
								<td>&#x20B9; <?php echo $ttlcredit; ?></td>
								<td>&#x20B9; <?php $bal=$amount-$ttldebit+$ttlcredit; 
													echo $bal; ?></td>
							</tr>

<?php 
$i++;
 }	

?>

                </tbody>
            </table>
			</div>
			</div>
			</div>

