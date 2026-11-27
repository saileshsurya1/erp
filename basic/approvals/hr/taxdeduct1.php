<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>



<!-- Custom CSS -->
<link href="../../css/startmin.css" rel="stylesheet">
<style type="text/css">
 .modal-body {
  overflow-y: auto;
}


</style>

<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();
});
</script>
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#pending_request_table').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
<div class="row">
<div class="col-lg-12">
	<?php 
	if(in_array($_SESSION['ERP_SESS_ID'], array("74","312"))){
	$a = mysqli_query($con, "SELECT COUNT(*) As `cnt` FROM `hr_tax_deduction_master_basic_info` x,`prj_state` y,`fin_grouping_subtype` z, `mstr_emp` a WHERE x.state=y.id AND x.subtype=z.id AND x.status='1' AND x.created_by=a.id AND x.`approve_status`='0'");
	}
	$Cftch = mysqli_fetch_object($a);
	?>
	<button data-toggle="tooltip" title="No of Pending Approval-<?php echo $Cftch->cnt;?>" style="background-color: #555;color:white;" class="btn btn-default btn-md active">PENDING</button>
</div>
</div>
<div class ="row" style="margin-top:10px;">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
      <!-- uy -->
							<div class="tab-content">
                               <div class="tab-pane fade in active" id="pendings">
								 <div class="table-responsive">

								 	<table class="table table-striped" id="pending_request_table">

								 		<thead> 

											<tr> 

												<th>#</th>

												<th>Created By</th>

												<th>State</th>

												<th>SubType</th>

												<th>Created On</th>
												
												<th>Approval Status</th>
												
												<th>Action</th> 

											</tr> 

										</thead> 

								<tbody>

								<?php 
								
							$query = mysqli_query($con, "SELECT x.*, y.sname, z.subtypenm, a.fullname FROM `hr_tax_deduction_master_basic_info` x,`prj_state` y,`fin_grouping_subtype` z, `mstr_emp` a WHERE x.state=y.id AND x.subtype=z.id AND x.status='1' AND x.created_by=a.id AND x.`approve_status`='0' ORDER BY x.id DESC");
								

										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
										<tr> 

												<td><?php echo $i; ?></td> 
												<td><?php echo $fetch1->fullname;  ?></td>
												<td><?php echo $fetch1->sname;  ?></td> 
												<td><?php echo $fetch1->subtypenm;  ?></td> 
												<td><?php echo $fetch1->created_on;  ?></td> 
												<td><?php if ($fetch1->approve_status == '0'){
													echo "Pending";
												} else if($fetch1->approve_status == '1'){
													echo "Approved";
												} else if($fetch1->approve_status == '2'){
													echo "Rejected";
												}?>
												</td> 
                                            
                                                <td nowrap>
												<button onClick="window.location.href='<?php echo SITE_URL; ?>/basic/approvals/hr/mngtaxdeduction_view.php?id=<?php echo $fetch1->id; ?>& page_id2=pending'" style="border:1px solid #28445c;" class="btn btn-primary" >VIEW & APPROVE
												</button>
                                               </td>

										</tr> 

								<?php $i++; } ?>

								              </tbody>

											</table>

									</div><!-- /.table-responsive -->
							</div>
                  </div>
			
		</div>
	</div>
</div>
</div>
