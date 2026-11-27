<?php require_once('../auth.php');
require_once('../config.php'); 
?>
<?php
if(isset($_GET['p_id'])) // Fetch query w.r.t `id` 
{
$p_id = $_GET['p_id'];
}
?>
<?php
if(isset($_GET['sub_id'])) // Fetch query w.r.t `id` 
{
$sub_id = $_GET['sub_id'];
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



</head>

<body>
<!-- <?php include("../../includes/loader.php"); ?> -->
	<div id="wrapper">

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

        <div id="page-wrapper">

        	<div class="row">
                    <div class="col-lg-12">

                        <h4 class="page-header">Todays Followup :</h4>
						
                    </div>

					<?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>
					<?php if(isset($msg1)) { echo "<i style=color:#red; id='massage_view'>".$msg1."</i>"; } ?>
                    <!-- /.col-lg-12 -->

                    <div class="row">
					
					<div class="col-lg-12">

            		<div class="panel panel-default">
					
					<div class="panel-heading">
                    <span>
						<div class="row">
                    <div class="col-lg-6">
                    <p><label style="font-size: 16px;font-weight: bold">Project :</label>  <?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?></p>
                    <p>  <label style="font-size: 16px;font-weight: bold"> Sub Project :</label> <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?></p>
							 </div>
							 <div class="col-lg-6">
                             <b> <label style="font-size: 16px;font-weight: bold">Follow up date : </label><?php echo date("d/m/Y");  ?></b><br>
                             <!-- <b><label style="font-size: 16px;font-weight: bold">Follow by : </label><?php echo $_SESSION['ERP_SESS_FULLNAME'];?></b> -->

							 <span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="caller_c.php"' class="btn btn-warning btn-xs">Back</button>
								</span>
							</div>
		</div>
								</span>
								
                              
					</div>

							<!-- panel heading ends-->

						<div class="panel-body">
						<ul class="nav nav-tabs" style="margin:10px;">
							       <!---OD--->
								  
                                    <li class="active" onclick="b_table()">
									<a data-toggle="tab"><b>Beneficiary</b></a>
                                    </li>
                                    
                                    <li onclick="off_table()">
								<a  href="#allo"data-toggle="tab"><b>OFFICIALS</b></a>
									
                                    </li>
								
                
								
								
                                    
                            </ul>
							
							<ul class="nav nav-tabs"  id="b_id">
							       <!---OD--->
								  
                                    <li class="active">
									<a href="#all"data-toggle="tab"><b>All</b></a>
                                    </li>
                                    
                                    <li>
								     <a href='#my_request' data-toggle='tab'><b>Overdue</b></a>
									
                                    </li>
									<li>
									<a href='#all_cl' data-toggle='tab'><b>Today's</b></a>
									
                                    </li>
								
                                    <!-- <li style="float:right; padding-right:10px;>
                                    <span style="float:right;padding-right:10px;">
								<a href='caller_c.php' class="btn btn-warning btn-xs">Back</a>
								</span>
        </li> -->
								
								
                                    
                            </ul>
							<ul class="nav nav-tabs" style="margin:10px; display: none;" id="off_id">
							       <!---OD--->
								  
								   <li class="active">
									<a href="#allo"data-toggle="tab"><b>All</b></a>
                                    </li>
                                    
                                    <li>
								    <a href='#my_requesto' data-toggle='tab'><b>Overdue</b></a>
									
                                    </li>
									<li>
									<a href='#all_clo' data-toggle='tab'><b>Today's</b></a>
									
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

                                         <th>Sl No</th>

<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<th>Total Unit</th>

<th>Assign Units</th>

<th>Scheduled</th>

<th>Completed</th>

<th>Pending</th>

<th>Follow Up</th>


</tr> 


										</thead> 

										 <tbody id="all_data_show">

										 	
										 <?php 
								// $query = mysqli_query($con , "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,z.id as unik  
                                // FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$sub_id' ORDER BY z.`id` ASC");
								 
										  
								$query = mysqli_query($con,"SELECT x.*,x.id as xid FROM main_ben_project_subject_wish x
								WHERE x.project_id = $p_id AND x.sub_project_id = $sub_id AND x.assign_status = 1 GROUP BY x.id"); 

										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>

									<tr>
                                    <td><?php echo $i; ?></td> 
                                    <td>
												<?php 

// $state_name = mysqli_query($con,"SELECT * FROM `prj_state` WHERE id = '".$fetch->sid."' AND status='1'");

$state_name = mysqli_query($con,"SELECT * FROM `prj_state` WHERE id = '".$fetch->state_id."' AND status='1'");

$f_state_name = mysqli_fetch_object($state_name);

echo $f_state_name->sname;

?>													

		</td>

<td><?php 

// $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->did."' AND status='1'");

$dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->dist_id."' AND status='1'");

$f_dist_name = mysqli_fetch_object($dist_name);

echo $f_dist_name->distname;

?></td>

<td><?php 

// $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");

$block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->block_id."' AND status='1'");

$f_block_name = mysqli_fetch_object($block_name);

echo $f_block_name->blockname;

?></td>

<td> 

<?php



// $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."'AND status='1'");

$gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gp_id."'AND status='1'");

$f_gp_name = mysqli_fetch_object($gname);

echo $f_gp_name->gpname;

?>



</td>

<td> 

<?php



// $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."'AND status='1'");

$vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vill_id."'AND status='1'");

$f_v_name = mysqli_fetch_object($vname);

echo $f_v_name->villagename;

?>



</td>

 <!-- <td><?php echo $fetch->habitatname; ?></td> -->

 <td><?php echo $fetch->habi_id; ?></td>

 <!-- <td><?php echo $fetch->qty; ?></td> -->
	
 <td><?php echo $fetch->units; ?></td>                           
                                    
									   <td>
									   <?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND `oder_add_u_id` = $fetch->oder_add_u_id");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?>
                                       </td>
									   <td>

									   <?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date = DATE(NOW()) AND
							unik_id = '$fetch->oder_add_u_id'AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
									   </td>
									   <td>

									   <?php 
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND status_update = 1 AND
							unik_id = '$fetch->oder_add_u_id'");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
									   </td>
									   <td>

									   <?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND `nxt_date` = DATE(NOW()) AND
							`unik_id` = '$fetch->oder_add_u_id' AND status_update != 1");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
									   </td>
									   <td><a href="beneficiary_followup.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&units=<?php echo $fetch->units;?>&unik=<?php echo $fetch->oder_add_u_id;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Follow Up</b></a></td>
									   
	  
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
                                         <th>Sl No</th>



                                         <th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<th>Total Unit</th>

<th>Assign Units</th>

<th>Scheduled</th>

<th>Completed</th>

<th>Pending</th>

<th>Follow Up</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT * FROM main_project_flow_ben_history WHERE project_id = $p_id AND sub_project_id= $sub_id AND nxt_date < DATE(NOW())
								AND status_update = 0 GROUP BY ben_id");
								 
										  

								


										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
																<tr>
                                    <td><?php echo $i; ?></td> 
                                    <td>
												<?php 
			$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

			$f_state_name_b = mysqli_fetch_object($state_name_b);
			
			// echo $f_state_name->state_id;									

$state_name = mysqli_query($con,"SELECT * FROM `prj_state` WHERE id = '".$f_state_name_b->state_id."' AND status='1'");

$f_state_name = mysqli_fetch_object($state_name);

echo $f_state_name->sname;

?>													

		</td>

<td><?php 
$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

$dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$f_state_name_b->dist_id."' AND status='1'");

$f_dist_name = mysqli_fetch_object($dist_name);

echo $f_dist_name->distname;

?></td>

<td><?php 
$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

$block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$f_state_name_b->block_id."' AND status='1'");

$f_block_name = mysqli_fetch_object($block_name);

echo $f_block_name->blockname;

?></td>

<td> 

<?php

$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

$gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$f_state_name_b->gp_id."'AND status='1'");

$f_gp_name = mysqli_fetch_object($gname);

echo $f_gp_name->gpname;

?>



</td>

<td> 

<?php

$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

$vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$f_state_name_b->vill_id."'AND status='1'");

$f_v_name = mysqli_fetch_object($vname);

echo $f_v_name->villagename;

?>



</td>


 <td><?php 
 $state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

 $f_state_name_b = mysqli_fetch_object($state_name_b);

 echo $f_state_name_b->habi_id; ?></td>

 <td><?php
  $state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

  $f_state_name_b = mysqli_fetch_object($state_name_b);

 echo $f_state_name_b->units; ?></td>
	
                                    
                                    
									   <td>
									   <?php 
 $state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

 $f_state_name_b = mysqli_fetch_object($state_name_b);

                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND `oder_add_u_id` = $f_state_name_b->oder_add_u_id");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?>
                                       </td>
									   <td>

									   <?php 
 $state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

 $f_state_name_b = mysqli_fetch_object($state_name_b);

                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date = DATE(NOW()) AND
							unik_id = '$f_state_name_b->oder_add_u_id' AND status_update!= 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
									   </td>
									   <td>

									   <?php 

$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND status_update = 1 AND
							unik_id = '$f_state_name_b->oder_add_u_id'");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
									   </td>
									   <td>

									   <?php 
$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND `nxt_date` < DATE(NOW()) AND `status_update` = 0 AND
							`unik_id` = '$f_state_name_b->oder_add_u_id'");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
									   </td>
									   <td>
										<?php
						$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

						$f_state_name_b = mysqli_fetch_object($state_name_b);				
										
										?>

									   <a href="beneficiary_followup.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&units=<?php echo $f_state_name_b->units;?>&unik=<?php echo $f_state_name_b->oder_add_u_id;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Follow Up</b></a></td>
									   
	  
</tr> 

								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
                                       
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    

	<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

						<div class="tab-pane fade" id="all_cl">
							<div class="table-responsive">

								 	<table class="table table-striped" id="all_cl_request_table">

								 		<thead> 

									
										 <tr> 

<th>Sl No</th>



<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<th>Total Unit</th>

<th>Assign Units</th>

<th>Scheduled</th>

<th>Completed</th>

<th>Pending</th>

<th>Follow Up</th>

</tr> 
									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT * FROM main_project_flow_ben_history WHERE project_id = $p_id AND sub_project_id= $sub_id AND nxt_date = DATE(NOW()) AND status_update != 1
								GROUP BY ben_id");
								 
										  

								


										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
																		<tr>
                                    <td><?php echo $i; ?></td> 
                                    <td>
												<?php 
			$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

			$f_state_name_b = mysqli_fetch_object($state_name_b);
			
			// echo $f_state_name->state_id;									

$state_name = mysqli_query($con,"SELECT * FROM `prj_state` WHERE id = '".$f_state_name_b->state_id."' AND status='1'");

$f_state_name = mysqli_fetch_object($state_name);

echo $f_state_name->sname;

?>													

		</td>

<td><?php 
$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

$dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$f_state_name_b->dist_id."' AND status='1'");

$f_dist_name = mysqli_fetch_object($dist_name);

echo $f_dist_name->distname;

?></td>

<td><?php 
$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

$block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$f_state_name_b->block_id."' AND status='1'");

$f_block_name = mysqli_fetch_object($block_name);

echo $f_block_name->blockname;

?></td>

<td> 

<?php

$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

$gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$f_state_name_b->gp_id."'AND status='1'");

$f_gp_name = mysqli_fetch_object($gname);

echo $f_gp_name->gpname;

?>



</td>

<td> 

<?php

$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

$vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$f_state_name_b->vill_id."'AND status='1'");

$f_v_name = mysqli_fetch_object($vname);

echo $f_v_name->villagename;

?>



</td>


 <td><?php 
 $state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

 $f_state_name_b = mysqli_fetch_object($state_name_b);

 echo $f_state_name_b->habi_id; ?></td>

 <td><?php
  $state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

  $f_state_name_b = mysqli_fetch_object($state_name_b);

 echo $f_state_name_b->units; ?></td>
	
                                    
                                    
									   <td>
									   <?php 
 $state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

 $f_state_name_b = mysqli_fetch_object($state_name_b);

                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND `oder_add_u_id` = $f_state_name_b->oder_add_u_id");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?>
                                       </td>
									   <td>

									   <?php 
 $state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

 $f_state_name_b = mysqli_fetch_object($state_name_b);

                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date = DATE(NOW()) AND
							unik_id = '$f_state_name_b->oder_add_u_id' AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
									   </td>
									   <td>

									   <?php 

$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND status_update = 1 AND
							unik_id = '$f_state_name_b->oder_add_u_id'");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
									   </td>
									   <td>

									   <?php 
$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

$f_state_name_b = mysqli_fetch_object($state_name_b);

                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND `nxt_date` < CURRENT_TIMESTAMP AND `followup_status` = 0 AND
							`unik_id` = '$f_state_name_b->oder_add_u_id' AND status_update != 1");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
									   </td>
									   <td>
										<?php
						$state_name_b = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE id = '".$fetch->ben_id."' AND status='1'");

						$f_state_name_b = mysqli_fetch_object($state_name_b);				
										
										?>

									   <a href="beneficiary_followup.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&units=<?php echo $f_state_name_b->units;?>&unik=<?php echo $f_state_name_b->oder_add_u_id;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Follow Up</b></a></td>
									   
	  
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

<th>Sl No</th>



<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<!-- <th>Unit</th>

<th>NO. OF UNITS</th> -->

<th>Scheduled</th>

<th>Completed</th>

<th>Pending</th>

<th>Follow Up</th>

</tr> 
									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT main_officer_contact.*,main_officer_contact.id as c_id,
								main_position_master.position_name,main_position_master.id AS po_id,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname,main_project_flow_contact_history.id FROM ((((((((`main_officer_contact` LEFT JOIN main_position_master ON main_officer_contact.position_id = main_position_master.id) LEFT JOIN prj_state ON main_officer_contact.state_id = prj_state.id)
								LEFT JOIN prj_district ON main_officer_contact.dist_id = prj_district.id) 
								LEFT JOIN prj_block ON main_officer_contact.block_id = prj_block.id) LEFT JOIN prj_gpanchayat ON main_officer_contact.gp_id = prj_gpanchayat.id) LEFT JOIN prj_village ON main_officer_contact.vill_id = prj_village.id) 
								LEFT JOIN prj_habitat ON main_officer_contact.habi_id = prj_habitat.id) 
                                LEFT JOIN main_project_flow_contact_history ON main_officer_contact.id = main_project_flow_contact_history.off_id)
                                WHERE main_officer_contact.status = 1 AND main_officer_contact.project_id =$p_id
								AND main_officer_contact.sub_project_id = $sub_id AND main_officer_contact.assign_status = 1 AND main_project_flow_contact_history.nxt_date < DATE(NOW()) AND main_project_flow_contact_history.status_update != 1 GROUP BY main_officer_contact.id;");
								 
										  

								


										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
									<tr> 

									<td><?php echo $i; ?></td> 




<!-- <td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td> -->

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<td>
<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date = DATE(NOW()) AND off_id = $fetch1->c_id
							AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
</td> 
<td>
<?php 
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date < CURRENT_TIMESTAMP AND status_update = 1
							AND off_id = $fetch1->c_id");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
</td> 
<td>
<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date < CURRENT_TIMESTAMP AND status_update = 0
							AND off_id = $fetch1->c_id");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
</td> 
<td><a href="officer_followup.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&off_id=<?php echo $fetch1->c_id;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Follow Up</b></a></td>
</tr> 






							  
</tr> 

								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
                                       
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    

	<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

						<div class="tab-pane fade" id="all_clo">
							<div class="table-responsive">

								 	<table class="table table-striped" id="all_cl_request_tableo">

								 		<thead> 

									
										 <tr> 

<th>Sl No</th>



<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<!-- <th>Unit</th>

<th>NO. OF UNITS</th> -->

<th>Scheduled</th>

<th>Completed</th>

<th>Pending</th>

<th>Follow Up</th>

</tr> 
									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT main_officer_contact.*,main_officer_contact.id as c_id,
								main_position_master.position_name,main_position_master.id AS po_id,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname,main_project_flow_contact_history.id FROM ((((((((`main_officer_contact` LEFT JOIN main_position_master ON main_officer_contact.position_id = main_position_master.id) LEFT JOIN prj_state ON main_officer_contact.state_id = prj_state.id)
								LEFT JOIN prj_district ON main_officer_contact.dist_id = prj_district.id) 
								LEFT JOIN prj_block ON main_officer_contact.block_id = prj_block.id) LEFT JOIN prj_gpanchayat ON main_officer_contact.gp_id = prj_gpanchayat.id) LEFT JOIN prj_village ON main_officer_contact.vill_id = prj_village.id) 
								LEFT JOIN prj_habitat ON main_officer_contact.habi_id = prj_habitat.id) 
                                LEFT JOIN main_project_flow_contact_history ON main_officer_contact.id = main_project_flow_contact_history.off_id)
                                WHERE main_officer_contact.status = 1 AND main_officer_contact.project_id =$p_id
								AND main_officer_contact.sub_project_id = $sub_id AND main_officer_contact.assign_status = 1 AND main_project_flow_contact_history.nxt_date = DATE(NOW()) GROUP BY main_officer_contact.id;");
								 
										  

								


										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
								<tr> 

<td><?php echo $i; ?></td> 




<!-- <td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td> -->

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<td>
<?php 
$prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
`project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date = DATE(NOW()) AND off_id = $fetch1->c_id AND status_update != 1");
$f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
echo $f_prj_bn_sc;
?>
</td> 
<td>
<?php 
$prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
`project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date < CURRENT_TIMESTAMP AND status_update = 1
AND off_id = $fetch1->c_id");
$f_prj_bn_com = mysqli_num_rows($prj_bn_com);
echo $f_prj_bn_com;
?>
</td> 
<td>
<?php 
$prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
`project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date < CURRENT_TIMESTAMP AND status_update = 0
AND off_id = $fetch1->c_id");
$f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
echo $f_prj_bn_ovr;
?>
</td> 
<td><a href="officer_followup.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&off_id=<?php echo $fetch1->c_id;?>"
style='text-decoration:none' class='btn btn-info btn-xs'><b>Follow Up</b></a></td>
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

<th>Sl No</th>

<!-- <th>Contact ID</th> -->





<!-- <th>Position</th>

<th>Level</th> -->

<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<!-- <th>Unit</th>

<th>NO. OF UNITS</th> -->

<th>Scheduled</th>

<th>Completed</th>

<th>Pending</th>

<th>Follow Up</th>

<!-- <th>Created On</th>

<th>Status</th> -->



</tr> 


</thead> 

<tbody id="all_data_show">

	
<?php 
$query1 = mysqli_query($con , "SELECT main_officer_contact.*,main_officer_contact.id as c_id,
main_position_master.position_name,main_position_master.id AS po_id,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname FROM (((((((`main_officer_contact` LEFT JOIN main_position_master ON main_officer_contact.position_id = main_position_master.id) LEFT JOIN prj_state ON main_officer_contact.state_id = prj_state.id)
LEFT JOIN prj_district ON main_officer_contact.dist_id = prj_district.id) 
LEFT JOIN prj_block ON main_officer_contact.block_id = prj_block.id) LEFT JOIN prj_gpanchayat ON main_officer_contact.gp_id = prj_gpanchayat.id) LEFT JOIN prj_village ON main_officer_contact.vill_id = prj_village.id) 
LEFT JOIN prj_habitat ON main_officer_contact.habi_id = prj_habitat.id) WHERE main_officer_contact.status = 1 AND main_officer_contact.project_id =$p_id
AND main_officer_contact.sub_project_id = $sub_id AND main_officer_contact.assign_status = 1");


$i=1;

while($fetch2=mysqli_fetch_object($query1))

{

?>

<tr>



<td><?php echo $i; ?></td> 




<!-- <td><?php echo $fetch2->position_name;  ?></td> 

<td><?php echo $fetch2->level;  ?></td> -->

<td><?php echo $fetch2->sname; ?></td>

<td><?php if(($fetch2->distname) != ''){ echo $fetch2->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch2->blockname) != ''){ echo $fetch2->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch2->gpname) != ''){ echo $fetch2->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch2->villagename) != ''){ echo $fetch2->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch2->habitatname) != ''){ echo $fetch2->habitatname;}else{ echo "No Record";}?></td>

<td>
<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date = DATE(NOW()) AND off_id = $fetch2->c_id
							AND status_update != 1");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
</td> 
<td>
<?php 
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date < CURRENT_TIMESTAMP AND status_update = 1
							AND off_id = $fetch2->c_id");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
</td> 
<td>
<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `project_id` = $p_id  AND `sub_project_id`=$sub_id AND nxt_date < CURRENT_TIMESTAMP AND status_update = 0
							AND off_id = $fetch2->c_id");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
</td> 
<td><a href="officer_followup.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&off_id=<?php echo $fetch2->c_id;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Follow Up</b></a></td>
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
			<script>
function b_table(){
	window.location.href = "bo_flowup.php?p_id=<?php echo $p_id ;?>&sub_id=<?php echo $sub_id ;?>"; 
	

}
function off_table(){
	document.getElementById("b_id").style.display = 'none';
	document.getElementById("off_id").style.display = 'block';
	document.getElementById("all").style.display = 'none';
	document.getElementById("my_request").style.display = 'none';
	document.getElementById("all_cl").style.display = 'none';
}

	</script>
					<script src="../js/metisMenu.min.js"></script>

			  <!-- Custom Theme JavaScript -->

					<script src="../js/startmin.js"></script>

</body>

</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: bo_flowup.php
            # About Page: .
        
            # Creation By: Subhankar Tripathy
            # Creation Date:  

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: 
        -->