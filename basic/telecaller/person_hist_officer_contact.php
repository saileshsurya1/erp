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
<?php
if(isset($_GET['level'])) // Fetch query w.r.t `id` 
{
$level = $_GET['level'];
}
?>
<?php
if(isset($_GET['state_id'])) // Fetch query w.r.t `id` 
{
$state_id = $_GET['state_id'];
}
?>
<?php
if(isset($_GET['position_id'])) // Fetch query w.r.t `id` 
{
$position_id = $_GET['position_id'];
}
?>



<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Tele: Suryam Group</title>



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
</style>
<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>
          $(document).ready(function() { 
            //startclock ();
            $('#all_request_table').DataTable();
			$('#my_request_table').DataTable();
			$('#pending_request_table').DataTable();
			$('#all_cl_request_table').DataTable();
			$('#my_request_cl_table').DataTable();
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

                        <h4 class="page-header">Report of officer's contact list</h4>
						
                    </div>
					<!-- <?php
$msg = $_GET['msg_'];

?> -->
					<?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>
					<?php if(isset($msg1)) { echo "<i style=color:#red; id='massage_view'>".$msg1."</i>"; } ?>
                    <!-- /.col-lg-12 -->

                    <div class="row">
					
					<div class="col-lg-12">

            		<div class="panel panel-default">
					
					<!-- <div class="panel-heading">

                                <span>
								
								<a href='addunitsbeneficiary.php' class='btn btn-success btn-xs' style='font-weight: bold;'>Add Units & Beneficiary</a>
                                <a href='adddeptcontacts.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>' class='btn btn-warning btn-xs' style='font-weight: bold;'>Add Official Contacts</a>
								</span>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="assign_contact.php"' class="btn btn-warning btn-xs">Back</button>
								</span>

					</div> -->

							<!-- panel heading ends-->

						<div class="panel-body">
							
							<ul class="nav nav-tabs" style="margin:10px;">
							       <!---OD--->
								  
                                    <li class="active">
									<a href="#all" data-toggle="tab"><b>project details</b></a>
                                    </li>
                                    
                                   
									<li>
									<a href='#all_cl' data-toggle='tab'><b>contact details </b></a>
									
                                    </li>
								<li style="float:right; padding-right:10px;>
                                    <span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="list_ben_off.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning btn-xs">Back</button>
								</span>
        </li>
                            </ul>
	
								<div class="tab-content" style="margin:10px;">
								
	<!--------------------------------------All tabs table --start--------------------------------------------------------------->							

							<div class="tab-pane fade in active" id="all">
                                        
        
								

						  <div class="tab-pane fade in active" id="all">



			
						







							
							<div class="table-responsive">

								 	<table class="table table-striped" id="my_request_table">

								 		<thead> 

										 <tr> 

<th>Sl No</th>

<th>Project</th>

<th>Sub Project</th>

<th>Position</th>

<th>State</th>

<th>Dist</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>


</tr> 


										</thead> 
										

												<tbody id="all_data_show_new">
												<?php

$result = mysqli_query($con,"SELECT main_officer_contact.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
prj_habitat.habitatname,prj_project.pname,prj_subproject.spname
FROM
(((((((((`main_officer_contact`
LEFT JOIN main_position_master ON main_officer_contact.position_id = main_position_master.id)
LEFT JOIN prj_state ON main_officer_contact.state_id = prj_state.id)
LEFT JOIN prj_district ON main_officer_contact.dist_id = prj_district.id)
LEFT JOIN prj_block ON main_officer_contact.block_id = prj_block.id)
LEFT JOIN prj_gpanchayat ON main_officer_contact.gp_id = prj_gpanchayat.id)
LEFT JOIN prj_village ON main_officer_contact.vill_id = prj_village.id)
LEFT JOIN prj_habitat ON main_officer_contact.habi_id = prj_habitat.id) 
LEFT JOIN prj_project ON main_officer_contact.project_id = prj_project.id) 
LEFT JOIN prj_subproject ON main_officer_contact.sub_project_id = prj_subproject.id) 
WHERE main_officer_contact.level = '$level' AND main_officer_contact.position_id = $position_id
"); 


$i=1; 

while($fetch=mysqli_fetch_object($result))

{	

?>

													<tr>

												<td><?php echo $i; ?></td> 
												<td><?php echo $fetch->pname;  ?></td>
												<td><?php echo $fetch->spname;  ?></td>
												<td><?php echo $fetch->position_name;  ?></td>
												<td><?php echo $fetch->sname;  ?></td>
												<td><?php if(($fetch->distname) != ''){ echo $fetch->distname;}else{echo 'No Record';}  ?></td>
												<td><?php if(($fetch->blockname) != ''){ echo $fetch->blockname;}else{echo 'No Record';}  ?></td>
												<td><?php if(($fetch->gpname) != ''){ echo $fetch->gpname;}else{echo 'No Record';}  ?></td>
												<td><?php if(($fetch->villagename) != ''){ echo $fetch->villagename;}else{echo 'No Record';}?></td>
												<td><?php if(($fetch->habitatname) != ''){ echo $fetch->habitatname;}else{echo 'No Record';}?></td>
 

		</tr>


		<?php $i++; } ?>


	   </tbody>

										
											</table>

                            </div><!-- /.table-responsive -->
						</div>
								 
				    </div>
							
	<!--------------------------------------All tabs table --end----------------------------------------------------------------->
	
	
	
	
	
	
	<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

						<div class="tab-pane fade" id="all_cl">
							<div class="table-responsive">

								 	<table class="table table-striped" id="all_cl_request_table">

								 		<thead> 

                                         <tr> 

<th>Sl No</th>

<th>Name</th>

<th>Level</th>

<th>State</th>

<th>District</th>



<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<th>Email</th>

<th>Contact</th>

<th>Alt Contact</th>

<th>From Date</th>

<th>To Date</th>



</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
								prj_habitat.habitatname
								,main_add_official_contacts_history.name AS new_name,
								main_add_official_contacts_history.email AS new_email,
								main_add_official_contacts_history.contact AS new_contact,
								main_add_official_contacts_history.alt_contact AS new_alt_contact,
								main_add_official_contacts_history.*
								FROM
								((((((((`main_add_official_contacts`
								LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
								LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
								LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
								LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
								LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
								LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
								LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
								LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
								 main_add_official_contacts_history.contact_h_id) WHERE main_add_official_contacts.level = '$level' AND main_add_official_contacts.position_id = $position_id;
								");
								 
										  

								


										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
									<tr> 

<td><?php echo $i; ?></td> 



<td><?php echo $fetch1->name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td> 

<td><?php echo $fetch1->sname;  ?></td> 

<td><?php echo $fetch1->distname;  ?></td> 

<td><?php echo $fetch1->blockname;  ?></td> 

<td><?php echo $fetch1->gpname;  ?></td> 

<td><?php echo $fetch1->villagename;  ?></td> 

<td><?php echo $fetch1->habitatname;  ?></td> 

<td><?php echo $fetch1->email;  ?></td> 

<td><?php echo $fetch1->contact;  ?></td>

<td><?php echo $fetch1->alt_contact;  ?></td> 

<td><?php echo $fetch1->assine_date;  ?></td> 

<td><?php echo $fetch1->end_date;  ?></td> 



							  
</tr> 

								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
						</div>
						
						<!--------------------------------------All_cl tabs table --end----------------------------------------------------------------->
    
				
	
	
	
				    </div>
							
	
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