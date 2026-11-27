<?php require_once('../../auth.php'); ?>			
<?php require_once("../../config.php");

 ?>
<div class="table-responsive">
			<table id='example' class="table table-bordered table-hover" cellspacing="0" width="100%">
				<thead> 
					<tr class="active">
						<th style="text-align:center;">Sl.no</th>
						<th style="text-align:center;">Entry No.</th>
						<th style="text-align:center;">Description</th> 
						<th style="text-align:center;">Entry Date</th>
						<th style="text-align:center;">Entry By</th>
						<th style="text-align:center;">Organization</th>     
						<th style="text-align:center;">Status</th>
						<th style="text-align:center;">Action</th>
					</tr> 
				</thead> 
				<tbody>
					<?php					
					$projnm="";  
					//=============update==========
						$session_id=$_SESSION['ERP_SESS_ID'];
						$empId = array('1');//kksir
						$empId1 = array('43');//Samarendra
						$i=1;
						if(in_array($session_id, $empId)){
						  	$result = mysqli_query($con,"select * from adjustment_entry where status=3 order by id desc");
						  	$total_results = mysqli_num_rows($result);     
						}else if(in_array($session_id, $empId1)){						  
						  	$result = mysqli_query($con,"select * from adjustment_entry where status=0 order by id desc");
						  	$total_results = mysqli_num_rows($result);
						}else{
							$total_results=0;
						}	
					//=============update==========
						//echo"<br>session_id=".$session_id;
						//echo"<br>total=".$total_results;
					//$result = mysqli_query($con,"select * from adjustment_entry where status IN(0,3) order by id desc"); 
					//$total_results = mysqli_num_rows($result);

					if($total_results == 0) // Set For Record Not Found 
					{
						$Error_message="NO RECORDS FOUND.";
					}

					$cnt = 0;
					while($fetchp=mysqli_fetch_object($result)){
						//`id`, `refno`, `cdat`, `enterby`, `empcode`, `invtype`, `invno`, `userdate`, `transporter`, `project`, `subproj`, `is_rcm_applicable`, `billstate`, `org`, `uniqids`, `descp_fin`, `descp_fin_dt`, `descp_fin_emp`, `descp_commr`, `descp_commr_dt`, `descp_commr_emp`, `updt`, `edt`, `eby`, `status`
						$cnt++;
						$adjid = $fetchp->id;
						$adj_no = $fetchp->adj_no;
						$org_id = $fetchp->org_id;
						$refno = $fetchp->refno;
						$empcode = $fetchp->empcode;
						$entry_date = $fetchp->entry_date;
						$descp = $fetchp->descp;
						$uniqid = $fetchp->uniqid;
						$status = $fetchp->status;
						if($status==0)$status_name="<strong style='color:red;'>Pending</strong>";
						else if($status==1)$status_name="<strong style='color:green;'>Approved</strong>";
						else if($status==3)$status_name="<strong style='color:brown;'>Initially Approved</strong>";
						else if($status==2)$status_name="<strong style='color:red;'>Cancelled</strong>";

						$sq = mysqli_query($con,"select * from mstr_emp where id='$empcode'") or die(mysqli_error($con));
						while($rrs=mysqli_fetch_array($sq)){
							$cnnn = $rrs['fullname'];
						}
						$sqs = mysqli_query($con,"select * from prj_organisation where id='$org_id'") or die(mysqli_error($con));
						while($rrss=mysqli_fetch_array($sqs)){
							$orgnm = $rrss['organisation'];
						}
						$entry_date = date('d-m-Y',strtotime($entry_date));
						?>
						<tr class="bg-org"> 
							<td style="text-align:center;"><?=$cnt?></td> 	
							<td style="text-align:center;"><?=$adj_no?></td>
							<td style="text-align:center;"><?=$descp?></td> 
							<td style="text-align:center;"><?=$entry_date?></td>	
							<td style="text-align:center;"><?=$cnnn?></td>
							<td style="text-align:center;"><?=$orgnm?></td>
							<td style="text-align:center;"><?=$status_name?></td>
							<td style="text-align:center;">
								<a href="../finance/vw_adjmnt.php?id=<?=$adjid?>" class="btn btn-success btn-xs">Details</a>	
							</td>
						</tr> 
						<?php 
					}
					?>
       			</tbody>
         	</table>
         </div>
         	<script type="text/javascript">
         		$('#example').DataTable();
         	</script>