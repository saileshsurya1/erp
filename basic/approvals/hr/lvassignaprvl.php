 <?php //require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
	<script>
		$(document).ready(function() {
		   
		   
		   $('#pro_id').DataTable({
		   
			pagingType: "full_numbers",
			stateSave: true
		   
		   
		   });
		   
		   
		} );
	</script>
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

</head>
<body>

				<div class="row">
                    <div class="col-lg-12">
							<?php $a = mysqli_query($con, "SELECT COUNT(*) As `count` FROM `hr_employee_service_register_demo` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND w.`apprv_rcnt_status` = 'Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
							$Cftch = mysqli_fetch_object($a);
							?>
							<button data-toggle="tooltip" title="No of Pending Approval-<?php echo $Cftch->count;?>" class="btn btn-warning btn-md active" style="border-radius:25px 0px;">PENDING REQUEST</button>
							
							
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
  
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" >
								<p id="msging"><?php if(isset($msg)) { ?>
								  <script>
								$(document).ready(function(){
									$("#msging").fadeOut(3000);
								});
								</script>
								<?php echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }?></p>
							</div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id'>

                                        <thead> 

                                      <tr> 

                                      <th>Sl.No</th>
                                     
                                      <th>Emp Name</th>
                                      <!--<th>Grade</th>-->
                                      <th>Joining Date</th>
                                      <th>CTC</th> 
                                      <th>Position</th>
                                      <th>Department</th>
                                      <th>Location</th>
                                      <th>Consolidated</th>
                                      <th>Leave Balance</th>
									  <th>Date</th>
									  <th>Last Status</th>
                                      <th>Last Update Date</th>
									  <th>Operation</th>
                                      </tr> 

                                        </thead> 

                                         <tbody>

                                            
<?php
                $result = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_demo` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND w.`apprv_rcnt_status` = 'Pending' AND `addnl_lst_wrking_dt`='0000-00-00'  ORDER BY id ");

                  

					$i=1;

                    while($fetchp=mysqli_fetch_object($result))



                        {



                ?>


                    <tr> 

                               
                        <td><?php echo $i; ?></td> 
                        <td>
						<?php 
						if($fetchp->ref_id != 0){
						echo $fetchp->emp_name; 
						} else{
							$ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id='$fetchp->emp_name'");
							$ftchres = mysqli_fetch_object($ftchqry);
							echo $ftchres->fullname;
						}
						?>
						</td>
                        <!--<td><?php //echo $fetchp->grade_name; ?> </td>-->
                        <td><?php echo $fetchp->date_of_joining; ?></td>
						<td> &#8377;<?php echo $fetchp->total_ctc; ?></td>
						<td><?php echo $fetchp->position; ?></td>
                        <td><?php echo $fetchp->dept_name; ?></td>
						<td><?php echo $fetchp->lname; ?></td>
                        <td><?php echo $fetchp->consolidated_or_not; ?></td>
						<td><?php echo $fetchp->lv_blnc; ?></td>
						<td><?php echo $fetchp->entrydt; ?></td>
						<td> 
						<?php 
						if($fetchp->apprv_rcnt_status == 'Pending'){
							echo "Raised";
						} else {
							echo $fetchp->apprv_rcnt_status;
						}
						?> 
						</td>
                        <td><?php echo $fetchp->last_updated_dt; ?></td>
                       
                       
                        <td nowrap>
						<button onclick="window.location.href='<?php echo SITE_URL; ?>/basic/approvals/hr/assign_fields_view.php?viewid=<?php if($fetchp->old_or_new == 'old'){echo $fetchp->emp_name;} else if($fetchp->old_or_new =='new'){echo $fetchp->ref_id;} ?>& type=<?php if($fetchp->old_or_new == 'old'){echo "old";} else if($fetchp->old_or_new =='new'){echo "new";} ?>& page_id=pending'" class="btn btn-primary" data-toggle="tooltip" title="View Details & Approve" class="">View</button>
                        </td>
					</tr>


<?php $i++; } ?>




                                        </tbody>

                                    </table>

                                </div>
                                
                            </div>
                            
                        </div>
                        
                    </div>                          
                     
                </div>
        </body>
</html>
