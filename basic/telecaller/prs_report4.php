<?php require_once('../auth.php');
require_once('../config.php'); 
?>

<?php
if(isset($_GET['date'])) // Fetch query w.r.t `id` 
{
$gdate = $_GET['date'];
}
?>
<?php
if(isset($_GET['u_id'])) // Fetch query w.r.t `id` 
{
$u_id = $_GET['u_id'];
}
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

                        <h4 class="page-header">Calling Report client & Officials</h4>
						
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
                             <b> <label style="font-size: 16px;font-weight: bold">Follow up date : </label><?php echo $gdate;  ?></b><br>
                             <b><label style="font-size: 16px;font-weight: bold">Follow by : </label><?php 
                                $c_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$u_id."'AND status='1'");
                                $c_name = mysqli_fetch_object($c_name);
                                echo $c_name->fullname;?></b>

							 <span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="prs_report3.php?date=<?php echo $gdate;?>&u_id=<?php echo $u_id;?>"' class="btn btn-warning btn-xs">Back</button>
								</span>
							</div>
		</div>
								</span>
					</div>

							<!-- panel heading ends-->

						<div class="panel-body">
							
							<ul class="nav nav-tabs" style="margin:10px;">
							       <!---OD--->
								  
                                    <li class="active">
									<a href="#all" data-toggle="tab"><b>Beneficiary List</b></a>
                                    </li>
                                    
                                   
									<li>
									<a href='#all_cl' data-toggle='tab'><b>Official Contacts List</b></a>
									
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

<td>Units</td>

<th>Officer Name</th>

<th>Position</th>

<th>Contact No</th>

<th>Alt Contact No</th>

<th>Followup</th>

<th>Status</th>

<th>Next</th>

</tr> 


										</thead> 
										

												<tbody id="all_data_show_new">
												<?php
												 

												 // $result = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $p_id AND sub_project_id = $sub_id AND assign_status = 1"); 
												 // $result = mysqli_query($con,"SELECT x.*,y.*,x.id as xxid FROM main_ben_project_subject_wish x,main_project_flow_ben_history y 
												 // WHERE x.project_id = $p_id AND x.sub_project_id = $sub_id AND y.nxt_date <= '$gdate' AND x.id = y.ben_id  GROUP BY x.id"); 
												 $result = mysqli_query($con,"SELECT x.*,x.id as xxid FROM main_ben_project_subject_wish x
												 WHERE x.project_id = $p_id AND x.sub_project_id = $sub_id AND x.assign_status = 1 GROUP BY x.id"); 
												 
												 $i=1; 
												 
												 while($fetch=mysqli_fetch_object($result))
												 
												 {	
												 
												 ?>
												 
																									 <tr>
												 
																								 <td><?php echo $i; ?></td> 
												 
																								 <td><?php 
																								 
																								 $result12 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE id=$fetch->xxid AND assign_status = 1"); 					
																								 $fetch12=mysqli_fetch_object($result12);
																								 echo $fetch12->units;
																								 ?></td> 
																								 
																								 <td><?php 
																								 $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE id=$fetch->xxid AND assign_status = 1"); 					
																								 $fetch1=mysqli_fetch_object($result1);
																								 echo $fetch1->name;  ?></td> 
												 
												 <td><?php 
												 $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE id=$fetch->xxid AND assign_status = 1"); 					
												 $fetch1=mysqli_fetch_object($result1);
												 
												 echo $fetch1->position; ?></td> 
												 
												 <td><?php 
												 $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE id=$fetch->xxid AND assign_status = 1"); 					
												 $fetch1=mysqli_fetch_object($result1);
												 echo $fetch1->contact;  ?></td>
												 
												 <td><?php 
												 $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE id=$fetch->xxid AND assign_status = 1"); 					
												 $fetch1=mysqli_fetch_object($result1);
												 echo $fetch1->alt_contact;  ?></td> 
												 
												 <td><?php 
												 $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE id=$fetch->xxid AND assign_status = 1"); 					
												 $fetch1=mysqli_fetch_object($result1);
												 
												 $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$fetch->caller_id."'AND status='1'");
												 $f_name = mysqli_fetch_object($name);
												 echo $f_name->fullname;
												 
												 ?></td>
												 
												 <td><?php 
												 $name_st = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
												 WHERE ben_id = '$fetch->xxid' ORDER BY id DESC LIMIT 1");
												 $f_name_st = mysqli_num_rows($name_st);
												 if($f_name_st > 0)
												 {
												 $name_st = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
												 WHERE ben_id = '$fetch->xxid' ORDER BY id DESC LIMIT 1");
												 $f_name_st = mysqli_fetch_object($name_st);
												 $status = $f_name_st->status_update;
												 if($status == 0){
												 echo 'Pending';
												 }else if($status == 1){
												 echo 'Done';
												 }
												 }else{echo 'NA';}
												 ?></td>




<td>
<a href="prs_report5_c.php?ben_id=<?php echo $fetch->xxid ;?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id; ?>&date=<?php echo $gdate;?>&u_id=<?php echo $u_id;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Details</b></a>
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
									

						<div class="tab-pane fade" id="all_cl">
							<div class="table-responsive">

								 	<table class="table table-striped" id="all_cl_request_table">

								 		<thead> 

                                         <tr> 

                                         <th>Sl No</th>


<th>Clint Name</th>

<th>Position</th>

<th>Contact No</th>

<th>Alt Contact No</th>

<th>Followup</th>

<th>Status</th>

<th>Next</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT * FROM main_officer_contact WHERE project_id = $p_id AND sub_project_id = $sub_id AND assign_status = 1;");
								 
										  

								


										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
									<tr> 

<td><?php echo $i; ?></td> 



<td><?php echo $fetch1->name;  ?></td> 

<td><?php 
$vname = mysqli_query($con,"SELECT * FROM `main_position_master` WHERE id = '".$fetch1->position_id."'AND status='1'");

$f_v_name = mysqli_fetch_object($vname);

echo $f_v_name->position_name;

  ?></td> 

<td><?php echo $fetch1->contact;  ?></td>

<!-- <td><?php echo $fetch1->alt_contact;  ?></td>  -->
<td><?php if(($fetch1->alt_contact) != ''){
if(($fetch1->alt_contact) == 'Select')
{ echo "No Record";}else{ echo $fetch1->alt_contact;} }?></td>

<td><?php 
$name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$fetch1->caller_id."'AND status='1'");

$f_name = mysqli_fetch_object($name);

echo $f_name->fullname;

?></td>

<td>
<?php 

$name_st_c = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
WHERE project_id = $p_id AND sub_project_id = $sub_id  AND off_id = $fetch1->id ORDER BY id ");
$f_name_st_c = mysqli_num_rows($name_st_c);
if($f_name_st_c != 0){
$name_st = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
WHERE project_id = $p_id AND sub_project_id = $sub_id  AND off_id = $fetch1->id ORDER BY id DESC LIMIT 1");
$f_name_st = mysqli_fetch_object($name_st);
$status = $f_name_st->status_update;
if($status == 0){
echo 'Pending';
}else if($status == 1){ 
echo 'Done';
}
}else{ echo "NA" ;}
?>
</td>




<td>
<a href="prs_report5_o.php?off_id=<?php echo $fetch1->id ;?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id; ?>&u_id=<?php echo $u_id;?>&date=<?php echo $gdate;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Details</b></a>
</td>

							  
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
<!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: prs_report4.php
            # About Page: .
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-09-29 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_officer_contact,main_project_flow_contact_history,main_position_master,
			main_project_flow_ben_history,main_ben_project_subject_wish
        -->