<?php require_once('../auth.php');
require_once('../config.php'); 
?>

<?php
if(isset($_GET['id'])) 
{
$id = $_GET['id'];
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
<?php
if(isset($_GET['units'])) // Fetch query w.r.t `id` 
{
$units = $_GET['units'];
}
?>
<?php
if(isset($_GET['unik'])) // Fetch query w.r.t `id` 
{
$unik = $_GET['unik'];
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

                        <h4 class="page-header"> Beneficiary View all History</h4>
						<span style="float:right; padding-right:10px;">
                                <a href="add_beneficiary.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&units=<?php echo $units;?>&unik=<?php echo $unik;?>" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;">Back</a>
								</span>
                                
                    </div>
                    <br>
					<?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>
					<?php if(isset($msg1)) { echo "<i style=color:#red; id='massage_view'>".$msg1."</i>"; } ?>
                    <!-- /.col-lg-12 -->

                    <div class="row">
					
					<div class="col-lg-12">

            		<div class="panel panel-default">
					
					<div class="panel-heading">

                                <!-- <span>
								
								<a href='addunitsbeneficiary.php' class='btn btn-success btn-xs' style='font-weight: bold;'>Add Units & Beneficiary</a>
                                <a href='adddeptcontacts.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>' class='btn btn-warning btn-xs' style='font-weight: bold;'>Add Official Contacts</a>
								</span> -->
								

					</div>

							<!-- panel heading ends-->

						<div class="panel-body">
							
						
	
								<div class="tab-content" style="margin:10px;">
								
	<!--------------------------------------All tabs table --start--------------------------------------------------------------->							

							<div class="tab-pane fade in active" id="all">
                                        
        
								

						  <div class="tab-pane fade in active" id="all">



			
						







							
							<div class="table-responsive">

								 	<table class="table table-striped" id="my_request_table">

								 		<thead> 

                                         <tr> 
												<th>#</th>
                                                <th>Name</th>
												<th>Position Name</th> 
                                                <th>Contact Number</th> 
                                                <th>Alt Contact Number</th> 
												<th>Created On</th>
												<th>End Date</th>  
                                                <th>Status</th>  
											</tr> 


										</thead> 
										

												<tbody id="all_data_show_new">
												<?php

$result = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish_history` where `m_b_p_s_w_id`='$id'  ORDER BY `id` desc"); 


$i=1; 

while($fetch=mysqli_fetch_object($result))

{	

?>

<tr> 
												<td><?php echo $i; ?></td> 

                                                <td><?php echo $fetch->name; ?></td> 
												
												<td><?php echo $fetch->position; ?></td> 

                                                <td><?php echo $fetch->contact; ?></td> 

                                                <td><?php echo $fetch->alt_contact; ?></td> 
                                                <!-- Date formate -->
												<td><?php
                                                $newDate = date("d/m/y", strtotime($fetch->created_on));  
                                                echo $newDate; ?></td>

<td>
    
    <?php
                                                $newDate1 = date("d/m/y", strtotime($fetch->update_on));  
                                                echo $newDate1; ?>
                                                
                                                
                                            </td>
                                            <td><?php if(($fetch->status) == 1 ){ echo "<b style='color:green'>Active</b>";} 
                                            else if(($fetch->status) == 2 ){echo "<b style='color:red'>Inactive</b>";}?>
                                        
                                        </td> 
										</tr> 


		<?php $i++; } ?>


	   </tbody>

										
											</table>

                            </div><!-- /.table-responsive -->
						</div>
								 
				    </div>
							
	<!--------------------------------------All tabs table --end----------------------------------------------------------------->
	
	
	
	
	
	
	
	
	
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