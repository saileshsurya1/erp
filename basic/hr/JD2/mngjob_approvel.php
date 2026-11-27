<?php require_once('../auth.php');
require_once('../config.php'); 
?>

<?php
if(isset($_POST['approvedata1'])){
	$id=$_POST['approve1_id'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];
	
    $upqry=mysqli_query($con, "UPDATE hr_job_description SET stage_approve = '1' WHERE jrno=".$id);
	$query1="INSERT INTO hr_jd_action_msg (jd_id,message,created_on,message_by,stage) VALUES ($id,'$message','$created_on','$user_id',1)";
$sql = mysqli_query($con , $query1);
 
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

	

 }
}
	?>


<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Outstation Duty: Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">

		<!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

		

		 <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../js/bootstrap.min.js"></script>

		<!-- Data tables start-->
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
		
		<!-- sweet alert cdn-->
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.min.css">
		<script src="//cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.28.2/sweetalert2.all.js"></script>
		<!-- //-->
		
		<link rel="shortcut icon" href="../images/favicon.png" />
		
	<link href="../css/startmin.css" rel="stylesheet">	

<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>
<script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
<!--//Clock-->

<!-- Custom CSS -->

        
<style>
.nav-tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover {
    color: #555;
    cursor: default;
    background-color: #f0ad4e;
    border: 1px solid #ddd;
    border-bottom-color: transparent;
}
.nav-tabs>li>a {
    margin-right: 2px;
    line-height: 1.42857143;
    border: 2px solid transparent;
    border-radius: 15px 15px 0 0;
}


/* table { 
 
    border-collapse: separate;
    empty-cells: hide;
} */
</style>
<script>

$(document).ready(function() { 

  startclock ();

})

</script>
<script>
$('a[data-bs-toggle="tab"]').on("shown.bs.tab", function (e) {
        $.fn.dataTable.tables({ visible: true})
        .columns.adjust()
        .responsive.recalc();
    });
</script>
<script>
          $(document).ready(function() { 
            //startclock ();
            $('#all_request_table').DataTable();
			$('#my_request_table').DataTable();
			$('#pending_request_table').DataTable();
			$('#all_cl_request_table').DataTable();

			$('#my_request_tableo').DataTable();
			$('#pending_request_tableo').DataTable();
			$('#all_cl_request_tableo').DataTable();

			$('#all_cl_request_table').DataTable();
			$('#pending_cl_tl_request_table').DataTable();
			$('#pending_cl_hr_request_table').DataTable();
          })
</script>

<script>

window.onload = function()
    {
        timedHide(document.getElementById('massage_view'), 10);
        function timedHide(element, seconds)
    {
        if (element) {
            setTimeout(function() {
                element.style.display = 'none';
            }, seconds*1000);
        }
    }
    }
</script>

</head>

<body>

	<div id="wrapper">

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

        <div id="page-wrapper">

        	<div class="row">
                    <div class="col-lg-12">

                        <h4 class="page-header">Manage Job Description Action List</h4>
						
                    </div>

					<?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>
					<?php if(isset($msg1)) { echo "<i style=color:#red; id='massage_view'>".$msg1."</i>"; } ?>
                    <!-- /.col-lg-12 -->

                    <div class="row">
					
					<div class="col-lg-12">

            		<div class="panel panel-default">
					
					

							<!-- panel heading ends-->

						<div class="panel-body">
					
							
							<ul class="nav nav-tabs">
							       <!---OD--->
								   <?php
								 $query_all_count1 = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'");   
								 $query_all_count = mysqli_num_rows($query_all_count1);
                                 $hr4ID = array("24","577");
                                 $hr5ID = array("1","577");
                                 if (in_array($_SESSION['ERP_SESS_ID'], $hr4ID)){ 

                                    $query_pending_count1 = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                    AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 0
                                    ");   
                                    $query_pending_count = mysqli_num_rows($query_pending_count1);

                                 }
                               if(in_array($_SESSION['ERP_SESS_ID'], $hr5ID)){ 

                                    $query_pending_count1 = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                    AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 1
                                     ");   
								 $query_pending_count = mysqli_num_rows($query_pending_count1);
                                    
                                 }
                                //  else{
                                //     $query_pending_count1 = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                //  AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0");   
								//  $query_pending_count = mysqli_num_rows($query_pending_count1);
                                //             }


								 $query_approve_count1 = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                 AND h.is_job_des_added = 'Completed' AND h.id = x.mnpwr_req_id");   
								 $query_approve_count = mysqli_num_rows($query_approve_count1);
								 $query_cancel_count1 = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                 AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 3");   
								 $query_cancel_count = mysqli_num_rows($query_cancel_count1);
								 $query_recheck_count1 = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                 AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 2");   
								 $query_recheck_count = mysqli_num_rows($query_recheck_count1);
								  ?>
								  
                                    <li class="active">
									<a href="#all"data-toggle="tab"><b>All (<span style="color:#a94442"><?php echo $query_all_count;?>)</span></b></a>
                                    </li>
                                    
                                    <li>
								     <a href='#my_request' data-toggle='tab'><b>My Pending (<span style="color:#a94442"><?php echo $query_pending_count;?>)</span></b></a>
									
                                    </li>
									<li>
									<a href='#all_cl' data-toggle='tab'><b>Approve (<span style="color:#a94442"><?php echo $query_approve_count;?>)</span></b></a>
									
                                    </li>
									<li>
									<a href="#my_requesto"data-toggle="tab"><b>Reject (<span style="color:#a94442"><?php echo $query_cancel_count;?>)</span></b></a>
                                    </li>
                                    
                                    <li>
								    <a href='#allo' data-toggle='tab'><b>Recheck (<span style="color:#a94442"><?php echo $query_recheck_count;?>)</span></b></a>
									
                                    </li>
								
								
								
                                    
                            </ul>
							
	
								<div class="tab-content" style="margin:10px;" >
								
	<!--------------------------------------All tabs table --start--------------------------------------------------------------->	
						

							<div class="tab-pane fade in active" id="all" >
                                        
        
								

						  <div class="tab-pane fade in" id="all">


							<div class="table-responsive">

								 	<table class="table table-striped" id="my_request_table">

								 		<thead> 

                                         <tr> 												

<th>#</th>																								

<th>JD No.</th>																								

<th>JD Date</th>																								

<th>JR No.</th>																								

<th>JR Date</th>												

<th>Department</th>												

<th>Job Title</th>												

<th>Experience</th>												

<th>Job Location</th>

<th>Status</th>

<th>Operations</th> 											

</tr>


										</thead> 

										 <tbody id="all_data_show">

										 	
										 <?php 
						
										  
								$query = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1' ORDER BY x.id DESC"); 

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
<?php $qry1 = mysqli_query($con,"SELECT * FROM `hr_manpower_requisition` WHERE `id` =". $fetch->mnpwr_req_id);		

$ftch_gry1 = mysqli_fetch_object($qry1);

$status =  $ftch_gry1->is_job_des_added;

$status1 = $fetch->status_for_approve;

if($status == 'Pending' && $status1 == 0){ echo "Pending";}
else if($status == 'Pending' && $status1 == 3){ echo "Cancel";}
else if($status == 'Pending' && $status1 == 2){ echo "Recheck";}
else if($status == 'Completed'){ echo "Approved";}
?>	  

</td>

<td><a href="viewjob.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

<!--<a href="jobdes.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>-->

</td>						

</tr>

								<?php $i++; } ?>

								
						

												</tbody>
												



			

										
											</table>

                            </div><!-- /.table-responsive -->
						</div>
								 
				    </div>
							
	<!--------------------------------------All tabs table --end----------------------------------------------------------------->
	
	
	
	<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

    <div class="tab-pane fade" id="my_request">
							<div class="table-responsive">

								 	<table class="table table-striped" id="pending_request_table">

								 		<thead> 

                                     
                                         <tr> 												

<th>#</th>																								

<th>JD No.</th>																								

<th>JD Date</th>																								

<th>JR No.</th>																								

<th>JR Date</th>												

<th>Department</th>												

<th>Job Title</th>												

<th>Experience</th>												

<th>Job Location</th>	

<th>Status</th>

<th>Operations</th> 											

</tr>
									

										</thead> 

										 <tbody>


										 <?php
                                           $hr1ID = array("24","577");
                                           $hr2ID = array("1","577");
                                           if (in_array($_SESSION['ERP_SESS_ID'], $hr1ID)){ 
                                              $query = mysqli_query($con , "SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                              AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 0
                                               ORDER BY x.id DESC");
                                           }
                                          if(in_array($_SESSION['ERP_SESS_ID'], $hr2ID)){ 
                                              $query = mysqli_query($con , "SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                              AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 1
                                               ORDER BY x.id DESC");
                                           }
                              
								 
										  

								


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

<td><?php 
if(($fetch->status_for_approve) == 0){
if(($fetch->stage_approve) == 0){
echo "Pending";
}else if(($fetch->stage_approve) == 1){
	echo "Hold";
}else if(($fetch->aprove_stage) == 2){
	echo "Approved";
}
}else {
}  ?></td>

<td><a href="jd_action_view.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
    <?php 
$check = mysqli_query($con,"SELECT * FROM hr_job_description WHERE status='1' AND id=".$fetch->id);

$check_ftch = mysqli_fetch_object($check);

$stg1 = $check_ftch->stage_approve;

if($stg1 == 0){
    $hrID = array("24","577");
	if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ 
    ?>
    <button style="text-decoration:none;" class="btn btn-info btn-xs approve_stage1"><b>Approval</b></button>
	<button style="text-decoration:none;" class="btn btn-success btn-xs recheck"><b>Recheck</b></button>
	<button style="text-decoration:none;" class="btn btn-danger btn-xs reject"><b>Reject</b></button>
<!--<a href="jobdes.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>-->
<?php } }else if($stg1 == 1) {
      $hrID = array("1","577");
      if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ 
    ?>
    <button style="text-decoration:none;" class="btn btn-info btn-xs approve"><b>Approval</b></button>
	<button style="text-decoration:none;" class="btn btn-success btn-xs recheck"><b>Recheck</b></button>
	<button style="text-decoration:none;" class="btn btn-danger btn-xs reject"><b>Reject</b></button>
    <?php } }?>
</td>						

</tr>

								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
                                       
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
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

                <form name="form" method="POST">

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

                <form name="form" method="POST">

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

                <form name="form" method="POST">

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

                <form name="form" method="POST">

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
	<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

						<div class="tab-pane fade" id="all_cl">
							<div class="table-responsive">

								 	<table class="table table-striped" id="all_cl_request_table">

								 		<thead> 

                                         <tr> 												

<th>#</th>																								

<th>JD No.</th>																								

<th>JD Date</th>																								

<th>JR No.</th>																								

<th>JR Date</th>												

<th>Department</th>												

<th>Job Title</th>												

<th>Experience</th>												

<th>Job Location</th>												

<th>Operations</th> 											

</tr>
									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                AND h.is_job_des_added = 'Completed' AND h.id = x.mnpwr_req_id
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

<!-- <td>
<?php $qry1 = mysqli_query($con,"SELECT * FROM `hr_manpower_requisition` WHERE `id` =". $fetch->mnpwr_req_id);		

$ftch_gry1 = mysqli_fetch_object($qry1);

$status =  $ftch_gry1->is_job_des_added;

$status1 = $fetch->status_for_approve;

if(($status == 'Pending') AND ($status1 == 0)){ echo "Pending";}
else if($status == '' && $status1 == 3){ echo "Cancel";}
else if($status == '' && $status1 == 2){ echo "Recheck";}
else if($status == 'Completed'){ echo "Approved";}
?>	  

</td> -->

<td><a href="viewjob.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

<!--<a href="jobdes.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>-->

</td>						

</tr>


								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    
				
	
	
	
				    



					
										
					<!-- <div class="tab-content" style="margin:10px; display: none;" id="off_id">


hello


										</div> -->
									
									

<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

<div class="tab-pane fade" id="my_requesto">
							<div class="table-responsive">

								 	<table class="table table-striped" id="pending_request_tableo">

								 	<thead> 

									
									
                                     <tr> 												

<th>#</th>																								

<th>JD No.</th>																								

<th>JD Date</th>																								

<th>JR No.</th>																								

<th>JR Date</th>												

<th>Department</th>												

<th>Job Title</th>												

<th>Experience</th>												

<th>Job Location</th>												

<th>Operations</th> 											

</tr>

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 3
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



<td><a href="viewjob.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

<!--<a href="jobdes.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>-->

</td>						

</tr>

								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
                                       
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    			
	
    
	
						<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

						<div class="tab-pane fade" id="allo">
							<div class="table-responsive">

								 	<table class="table table-striped" id="pending_cl_tl_request_table">

									 <thead> 

                                     <tr> 												

<th>#</th>																								

<th>JD No.</th>																								

<th>JD Date</th>																								

<th>JR No.</th>																								

<th>JR Date</th>												

<th>Department</th>												

<th>Job Title</th>												

<th>Experience</th>												

<th>Job Location</th>												

<th>Operations</th> 											

</tr>

</thead> 

<tbody id="all_data_show">

	
<?php 
								$query = mysqli_query($con , "SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
                                AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 2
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



<td><a href="viewjob.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

<!--<a href="jobdes.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>-->

<a href="jd_recheck.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
</td>						

</tr>

<?php $i++; } ?>




	   </tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    

							
	
								<!-- /.table-responsive -->

							</div>	

							</div>

							<!-- panel body ends-->

						</div>
						</div>
						</div>
						</div>
						</div>

					<!-- /#page-wrapper -->
			<?php require_once('../footer.php'); ?>

			</div>

			<!-- /#wrapper -->

			<!-- Metis Menu Plugin JavaScript -->

					<script src="../js/metisMenu.min.js"></script>

			  <!-- Custom Theme JavaScript -->

					<script src="../js/startmin.js"></script>

</body>

</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: mngmpwr_approve_new.php
            # About Page: 
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 13/11/22 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): viewmanp.php,view_for_mnreq_pending.php,manpreq.php
            # Database Tables: hr_manpower_requisition,hr_department,hr_manpowerreq_message
        -->