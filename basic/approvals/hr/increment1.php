<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include('../conditionsformatrix.php'); ?>

<?php include('../functions.php'); ?>

<?php include_once('../../approvalmatrixfunction.php'); ?>

<!-- Custom CSS -->

<link href="../../css/startmin.css" rel="stylesheet">

<style type="text/css">
 .modal-body {
  overflow-y: auto;
}
th, td{ white-space:nowrap; }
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

	/*if(in_array($_SESSION['ERP_SESS_ID'], array("24","312"))){

	$a = mysqli_query($con, "SELECT COUNT(*) As `cnt` FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");

	} else if($_SESSION['ERP_SESS_ID'] == '1'){

	$a = mysqli_query($con, "SELECT COUNT(*) As `cnt` FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='HR Approved' AND inc_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");

	}*/

  $sessionid = $_SESSION['ERP_SESS_ID'];

  

                                                

  $url = "hr/increment_allrequest.php?apprv=1";

  

  

	

	//$a = mysqli_query($con, "SELECT COUNT(*) As `cnt` FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='HR Approved' AND inc_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");

	



	?>

	<!--<button data-toggle="tooltip" title="No of Pending Approval-<?php echo $pending_count[0];?>" class="btn btn-warning btn-md active" style="border-radius:25px 0px;">PENDING REQUEST</button>-->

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
                   		<th>Position</th>
                      <th>Department</th>
                      <th>Location</th>
									  	<th>Consolidated</th>
                      <th>PF</th>
										  <th>ESI</th>
										  <th>CTC</th> 
            					<th>Gross</th> 
                      <th>Deduction</th>
										  <th>Net Payable</th>
										  <th>Type</th>
                      <th>Applicable From</th>
                      <th>Last Update Date</th>
									  	<th>Operation</th>
										</tr> 
                  </thead>
                  <tbody>              
										<?php
										//ID-24 Ipsita mam, 
                    /*if(in_array($_SESSION['ERP_SESS_ID'], array("24")))// Setting Up the user id's for Finance Head.
                    {
                			$resultpromo = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND w.inc_last_status_hr='Pending' AND w.`addnl_lst_wrking_dt`='0000-00-00' ORDER BY last_updated_dt DESC");
                    	
                    	//echo "SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='Pending' AND `addnl_lst_wrking_dt`='0000-00-00' ORDER BY last_updated_dt DESC";
                    }
                    else if ($_SESSION['ERP_SESS_ID'] == '1') 
                    {
                			$resultpromo = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='HR Approved' AND inc_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00' ORDER BY last_updated_dt DESC");
                    }*/                       

                                                $menuid = getMenuById($con, $url);      
                                                  
                                                    $resultpromo = mysqli_query($con,"SELECT * FROM (SELECT w.*, x.`lname`, z.`dept_name` FROM `hr_assignment_promotion_archive_new` w, `hr_location` x, `hr_department` z, `hr_employee_service_register` y WHERE z.`id` = w.`department` AND x.`id` = w.`location` AND y.`addnl_lst_wrking_dt`='0000-00-00' AND w.`row_id` = y.`id`) t1 INNER JOIN (SELECT `row_id`, MAX(`from_dt`) AS MAXDATE FROM `hr_assignment_promotion_archive_new` WHERE `status`='1' GROUP BY `row_id`) t2 ON t1.`row_id` = t2.`row_id` AND t1.`from_dt` = t2.MAXDATE");
                                                
                                               
                    $i=1;

				    				while($fetchp=mysqli_fetch_object($resultpromo))
					    			{   $stage_no = $fetchp->stage_no;

                                        $status = $fetchp->status_action;

                                        $approver = checkbutton($con, $menuid, $stage_no, $status);
                            
                                        $approvers_array = explode(",", $approver);
                            
                                        $cntapprvrs = count($approvers_array);
                                        if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1 && $status != '') {?>
	                    <tr> 
                        <td><?php echo $i; ?></td> 
                        <td>
													<?php 
													if($fetchp->promo_new_emp_id == 0){
														$ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id='$fetchp->employee_name'");
													}
													else{
														$ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$fetchp->promo_new_emp_id'");
													}
													$ftchres = mysqli_fetch_object($ftchqry);
													echo $ftchres->fullname;
													
														?>
												</td>

                        

                        

                        

												<td><?php echo $fetchp->designation; ?></td>

                        <td><?php echo $fetchp->dept_name; ?></td>

												<td><?php echo $fetchp->lname; ?></td>

												<td><?php echo $fetchp->consolidated_or_not; ?></td>

												<td><?php echo $fetchp->pf; ?></td>

												<td><?php echo $fetchp->esi; ?></td>

												<td>&#8377; 
                        	<?php                         	
                        	echo $fetchp->inc_present_ctc;
                        	?>
                        </td>

                        <td>&#8377; <?php echo $fetchp->gross; ?></td>
                        <td>&#8377; <?php echo $fetchp->tot_ded; ?></td>
                        <td>&#8377; <?php echo $fetchp->net_sal; ?></td>

												<td><?php echo $fetchp->form_type; ?></td>
                                                
                                                <td><?php echo date('d/m/Y', strtotime($fetchp->from_dt)); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetchp->created_on)); ?></td> 

                        <td nowrap>
													

													<!--<button onclick="window.location.href='<?php echo SITE_URL; ?>/basic/approvals/hr/increment_assign_fields_view.php?viewid=<?php if($fetchp->promo_new_emp_id == '0'){echo $fetchp->employee_name;} else {echo $fetchp->promo_new_emp_id;} ?>&type=<?php if($fetchp->promo_new_emp_id == '0'){echo "old";} else {echo "new";} ?>&page_id=pending'" class="btn btn-primary" data-toggle="tooltip" title="View Details & Approve">View</button>-->
										<a href="<?php echo SITE_URL; ?>/basic/approvals/hr/increment_assign_fields_view.php?viewid=<?php if($fetchp->promo_new_emp_id == '0'){echo $fetchp->employee_name;} else {echo $fetchp->promo_new_emp_id;} ?>&type=<?php if($fetchp->promo_new_emp_id == '0'){echo "old";} else {echo "new";} ?>&page_id=pending" class="btn btn-primary">View</a>

                        
											</td>
                    </tr>

										<?php 
										$i++; 
										}} ?>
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