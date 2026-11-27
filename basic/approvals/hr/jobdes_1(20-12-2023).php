<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include('../conditionsformatrix.php'); ?>

<?php include('../functions.php'); ?>


<?php
if(isset($_POST['approvedata1'])){
	$id=$_POST['approve1_id'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];
	
    $upqry=mysqli_query($con, "UPDATE hr_job_description SET stage_approve = '1' WHERE jrno=".$id);
	$query1="INSERT INTO hr_jd_action_msg (jd_id,message,created_on,message_by,stage) VALUES ($id,'$message','$created_on','$user_id',1)";
$sql = mysqli_query($con , $query1);
?>
 <script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
 <?php
}
	?>
<?php
if(isset($_POST['approvedata'])){
	$id=$_POST['approve_id'];

    $approval = '1';

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];
	
    $upqry=mysqli_query($con, "UPDATE hr_job_description SET status_for_approve = '$approval',stage_approve = '2' WHERE jrno=".$id);
	$query1="INSERT INTO hr_jd_action_msg (jd_id,message,created_on,message_by,stage) VALUES ($id,'$message','$created_on','$user_id',2)";
$sql = mysqli_query($con , $query1);
 
if($upqry){

        $upsql = mysqli_query($con, "UPDATE `hr_manpower_requisition` SET `is_job_des_added`='Completed' WHERE jrno=".$id);
        ?>
        <script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
        <?php

}
}
	?>
<?php
if(isset($_POST['rejectdata'])){
	$id=$_POST['reject_id'];

    $approval = 3;

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

    $dept_qry = mysqli_query($con,"SELECT * FROM hr_job_description WHERE jrno =".$id);
	$dept_ftch = mysqli_fetch_object($dept_qry);
	$status_stage1 = $dept_ftch->stage_approve; 
	$status_stage = $dept_ftch->apprv_status; 
	if($status_stage1 == 0){
		$stage = 1;
	}else if($status_stage1 == 1){
		$stage = 2;
	}
	
    $upqry=mysqli_query($con, "UPDATE hr_job_description SET status_for_approve = '$approval' WHERE jrno=".$id);
	$query1="INSERT INTO hr_jd_action_msg (jd_id,message,created_on,message_by,stage) VALUES ($id,'$message','$created_on','$user_id','$stage')";
	$sql = mysqli_query($con , $query1);
if($upqry){
  ?>
  <script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
  <?php

 }
}
	?>
	<?php
if(isset($_POST['recheckdata'])){
	$id=$_POST['recheck_id'];

    $approval = '2';

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

    $dept_qry = mysqli_query($con,"SELECT * FROM hr_job_description WHERE jrno =".$id);
	$dept_ftch = mysqli_fetch_object($dept_qry);
	$status_stage1 = $dept_ftch->stage_approve; 
	$status_stage = $dept_ftch->apprv_status; 
	if($status_stage1 == 0){
		$stage = 1;
	}else if($status_stage1 == 1){
		$stage = 2;
	}
	
    $upqry=mysqli_query($con, "UPDATE hr_job_description SET status_for_approve = '$approval' WHERE jrno=".$id);
	$query1="INSERT INTO hr_jd_action_msg (jd_id,message,created_on,message_by,stage) VALUES ($id,'$message','$created_on','$user_id','$stage')";
	$sql = mysqli_query($con , $query1);
if($upqry){

	?>
  <script>window.location ='<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php'</script>
  <?php

 }
}
	?>
<script>

  $(document).ready(function() {

    $('#telecaller_table').DataTable({

      pagingType: "full_numbers",

      stateSave: true

    });

  });

</script>
<?php session_start(); ?>


<?php if(in_array($_SESSION['ERP_SESS_ID'], array("24"))){?>


<div class="table-responsive">
  <table class="table table-striped table-bordered" id="telecaller_table">
    <thead>
    <tr style="background:#5cb85c"> 

    <th>#</th>																								

<th>JD No.</th>																								

<th>JD Date</th>																								

<th>JR No.</th>																								

<th>JR Date</th>												

<th>Department</th>												

<th>Job Title</th>												

<th>Experience(Month)</th>												

<th>Job Location</th>	

<th>Operations</th> 											


</tr> 
		</thead> 
    <tbody>
		<?php
			
              			
		
            $query = mysqli_query($con , "SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
            AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 0
             ORDER BY x.id DESC");
										  
										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
										<tr> 

                                        <td><?php echo $i; ?></a></td> 

<td><?php echo $fetch->jdno; ?></td>	

<td><?php echo $fetch->created_on; ?></td>	

<?php $qry = mysqli_query($con,"SELECT * FROM `hr_manpower_requisition` WHERE `id` =". $fetch->	mnpwr_req_id);		

$ftch_gry = mysqli_fetch_object($qry);?>									

<td>		

<?php echo $fetch->jrno;?>		

</td>						

<td><?php echo $ftch_gry->created_on;?></td>	

<td><?php echo $fetch->dept_name; ?></td> 	

<td><?php echo $fetch->job_title; ?></td>

<td><?php echo $fetch->experience; ?></td>	

<td><?php echo $fetch->lname; ?></td>	

<td>
<a onclick="window.open('<?php echo SITE_URL; ?>/basic/approvals/hr/viewjd.php?id=<?php echo $fetch->id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
    <button style="text-decoration:none;" class="btn btn-info btn-xs approve_stage1"><b>Approval</b></button>
	<button style="text-decoration:none;" class="btn btn-success btn-xs recheck"><b>Recheck</b></button>
	<button style="text-decoration:none;" class="btn btn-danger btn-xs reject"><b>Reject</b></button>
<!--<a href="jobdes.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>-->

</td>						

										
                                                                              
										</tr> 
                                        <?php $i++; } ?>

			
                                        </tbody>

                                        </table>
                                        <?php } 
           if(in_array($_SESSION['ERP_SESS_ID'], array("1"))){
           ?>





<div class="table-responsive">
  <table class="table table-striped table-bordered" id="telecaller_table">
    <thead>
    <tr style="background:#e6f04ed1"> 

    <th>#</th>																								

<th>JD No.</th>																								

<th>JD Date</th>																								

<th>JR No.</th>																								

<th>JR Date</th>												

<th>Department</th>												

<th>Job Title</th>												

<th>Experience(Month)</th>												

<th>Job Location</th>	



<th>Operations</th> 

</tr> 
		</thead> 
    <tbody>
		<?php
			
              			
		
            $query = mysqli_query($con , "SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
            AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 1
             ORDER BY x.id DESC");
										  
										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
										<tr> 

                                        <td><?php echo $i; ?></a></td> 

<td><?php echo $fetch->jdno; ?></td>	

<td><?php echo $fetch->created_on; ?></td>	

<?php $qry = mysqli_query($con,"SELECT * FROM `hr_manpower_requisition` WHERE `id` =". $fetch->	mnpwr_req_id);		

$ftch_gry = mysqli_fetch_object($qry);?>									

<td>		

<?php echo $fetch->jrno;?>		

</td>						

<td><?php echo $ftch_gry->created_on;?></td>	

<td><?php echo $fetch->dept_name; ?></td> 	

<td><?php echo $fetch->job_title; ?></td>

<td><?php echo $fetch->experience; ?></td>	

<td><?php echo $fetch->lname; ?></td>	



<td>
 
<a onclick="window.open('<?php echo SITE_URL; ?>/basic/approvals/hr/viewjd.php?id=<?php echo $fetch->id; ?>' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
    <button style="text-decoration:none;" class="btn btn-info btn-xs approve"><b>Approval</b></button>
	<button style="text-decoration:none;" class="btn btn-success btn-xs recheck"><b>Recheck</b></button>
	<button style="text-decoration:none;" class="btn btn-danger btn-xs reject"><b>Reject</b></button>
    
</td>						

										
                                                                              
										</tr> 
                                        <?php $i++; } ?>

			
                                        </tbody>

                                        </table>

                                        <?php }
?>
                                      
                                       <!-- Approve 1st POP UP FORM (Bootstrap MODAL) -->
 <div class="modal fade" id="approve1modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="<?php echo SITE_URL; ?>/basic/approvals/hr/jobdes_1.php" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="approve1_id" id="approve1_id">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="approvedata1" name="approvedata1" class="btn btn-primary">Approve</button>
						<!-- <button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button> -->
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.approve_stage1').on('click', function () {

                $('#approve1modal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#approve1_id').val(data[3]);
                
            });
        });
    </script>
 <!-- Approve 2st POP UP FORM (Bootstrap MODAL) -->
 <div class="modal fade" id="approvemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="<?php echo SITE_URL; ?>/basic/approvals/hr/jobdes_1.php" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="approve_id" id="approve_id">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button>
						<!-- <button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button> -->
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.approve').on('click', function () {

                $('#approvemodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#approve_id').val(data[3]);
                
            });
        });
    </script>
	<!-- Reject POP UP FORM (Bootstrap MODAL) -->
	<div class="modal fade" id="rejectmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="<?php echo SITE_URL; ?>/basic/approvals/hr/jobdes_1.php" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="reject_id" id="reject_id">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button> -->
						<button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.reject').on('click', function () {

                $('#rejectmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#reject_id').val(data[3]);
                
            });
        });
    </script>		
	<!-- Recheck POP UP FORM (Bootstrap MODAL) -->
	<div class="modal fade" id="recheckmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="<?php echo SITE_URL; ?>/basic/approvals/hr/jobdes_1.php" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="recheck_id" id="recheck_id">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button> -->
						<button type="submit" id="recheckdata" name="recheckdata" class="btn btn-success">Recheck</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.recheck').on('click', function () {

                $('#recheckmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#recheck_id').val(data[3]);
                
            });
        });
    </script>	
    <!-- 
            ::Page Nomenclature::

            # Module Name: HR(Pending Approvel)
            # Page Name: jobdes_1.php
            # About Page: 
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-11-23

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: hr_jd_action_msg,hr_job_description
        -->