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

    $('#assttbl').DataTable({
    	"pagingType": "simple_numbers"
    });
  });
</script>

<div class="row">

<div class="col-lg-12">

	<?php 

	if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){

	$a = mysqli_query($con, "SELECT COUNT(*) As `cnt` FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");

	} else if($_SESSION['ERP_SESS_ID'] == '1'){

	$a = mysqli_query($con, "SELECT COUNT(*) As `cnt` FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='HR Approved' AND inc_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");

	}

	$Cftch = mysqli_fetch_object($a);

	?>

	<button data-toggle="tooltip" title="No of Pending Approval-<?php echo $Cftch->cnt;?>" class="btn btn-warning btn-md active" style="border-radius:25px 0px;">PENDING REQUEST</button>

</div>

</div>

<div class ="row" style="margin-top:10px;">

  <div class="col-lg-12">

    <div class="panel panel-default">

      <div class="panel-body">

      <!-- uy -->

        <div class="panel tabbed-panel panel-info" >

          <div class="panel-body">
            <div class="tab-content">
							<div class="table-responsive" style="margin:10px;">

                <table class="table table-striped" id="assttbl">
                  <thead> 
                    <tr> 
									  	<th>Sl.No</th>
                   		<th>Emp Name</th>
                     	<!--<th>Grade</th>-->
                      <th>Prev. CTC</th>
                     	<th>Increment</th>
                      <th>Position</th>
                      <th>Department</th>
                      <th>Location</th>
									  	<th>Consolidated</th>
                      <th>PF</th>
										  <th>ESI</th>
										  <th>No. of Increment</th>
										  <th>Last Status</th>
                      <th>Last Update Date</th>
									  	<th>Operation</th>
										</tr> 
                  </thead>
                  <tbody>              
										<?php
										//ID-24 Ipsita mam, 
                    if(in_array($_SESSION['ERP_SESS_ID'], array("24")))// Setting Up the user id's for Finance Head.
                    {
                			$resultpromo = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND w.inc_last_status_hr='Pending' AND w.`addnl_lst_wrking_dt`='0000-00-00' ORDER BY last_updated_dt DESC");
                    	
                    	//echo "SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='Pending' AND `addnl_lst_wrking_dt`='0000-00-00' ORDER BY last_updated_dt DESC";
                    }
                    else if ($_SESSION['ERP_SESS_ID'] == '1') 
                    {
                			$resultpromo = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='HR Approved' AND inc_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00' ORDER BY last_updated_dt DESC");
                    }
                    $i=1;

				    				while($fetchp=mysqli_fetch_object($resultpromo))
					    			{?>
	                    <tr> 
                        <td><?php echo $i; ?></td> 
                        <td>
													<?php 
													if($fetchp->ref_id != 0){
														echo $fetchp->emp_name; 
													}
													else{
														$ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id='$fetchp->emp_name'");
														$ftchres = mysqli_fetch_object($ftchqry);
														echo $ftchres->fullname;
													}?>
												</td>

                        <!--<td><?php //echo $fetchp->grade_name; ?> </td>-->

                        <td> &#8377;<?php echo $fetchp->total_ctc; ?></td>

                        <td>
                        	<?php 
                        	//$prevsal = $fetchp->total_ctc;
                        	echo $fetchp->inc_increment;
                        	?>
                        </td>

												<td><?php echo $fetchp->position; ?></td>

                        <td><?php echo $fetchp->dept_name; ?></td>

												<td><?php echo $fetchp->lname; ?></td>

												<td><?php echo $fetchp->consolidated_or_not; ?></td>

												<td><?php echo $fetchp->pf; ?></td>

												<td><?php echo $fetchp->esi; ?></td>

												<td><?php echo $fetchp->inc_number_of_increment; ?></td>

												<td>
													<b>
														<i style="color:orange;">
														<?php 
														if($fetchp->inc_final_status == 'Pending'){
															echo "Raised";
														}
														else {
															echo $fetchp->inc_final_status;
														}?> 
													</i>
													</b>
												</td>

                        <td><?php echo $fetchp->inc_last_updt_dt; ?></td>

                        <td nowrap>
													<?php if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))) { ?>

													<button onclick="window.location.href='<?php echo SITE_URL; ?>/basic/approvals/hr/increment_assign_fields_view.php?viewid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>&type=<?php if($fetchp->old_or_new == 'old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";} ?>&page_id=pending'" class="btn btn-primary" data-toggle="tooltip" title="View Details & Approve">View</button>

                        <?php } else if($_SESSION['ERP_SESS_ID'] == '1') { ?>

												<button onclick="window.location.href='<?php echo SITE_URL; ?>/basic/approvals/hr/increment_assign_fields_view.php?viewid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>&type=<?php if($fetchp->old_or_new == 'old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";} ?>&page_id2=pending'" class="btn btn-primary" data-toggle="tooltip" title="View Details & Approve">View</button>

												<?php } ?>
											</td>
                    </tr>

										<?php 
										$i++; 
										} ?>
                  </tbody>
                </table>
							</div>                                



                      </div>

                  </div>

              </div>

<!-- uy -->



      </div>

    <!-- panel body ends-->

           </div>

      </div>

  </div>

<!-- /row ends here -->