<?php require_once('../auth.php');
require_once('../config.php'); 
?>

<?php
if(isset($_GET['off_id'])) 
{
$off_id = $_GET['off_id'];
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

<script>
$(document).ready(function(){
    $('table tr').click(function(){
        window.location = $(this).attr('src');
        return false;
    });
});
</script>
<style>
tr.point { cursor: pointer; }
</style>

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

                        <h4 class="page-header">Person Wise Project Report for Officer</h4>
						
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
                    <!-- <p><label style="font-size: 16px;font-weight: bold">Project :</label>  <?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?></p>
                    <p>  <label style="font-size: 16px;font-weight: bold"> Sub Project :</label> <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?></p> -->
							 </div>
							 <div class="col-lg-6">
                             <!-- <b> <label style="font-size: 16px;font-weight: bold">Follow up date : </label><?php echo $gdate;  ?></b><br>
                           -->

							 <span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="co_report1.php"' class="btn btn-warning btn-xs">Back</button>
								</span>
							</div>
		</div>
								</span>
					</div>

							<!-- panel heading ends-->

						<div class="panel-body">
							
							<ul class="nav nav-tabs" style="margin:10px;">
							       <!---OD--->
								  
                                    <!-- <li class="active">
									<a href="#all" data-toggle="tab"><b>Officer List</b></a>
                                    </li> -->
                                    
                                   
									<!-- <li>
									<a href='#all_cl' data-toggle='tab'><b>Official Contacts List</b></a>
									
                                    </li> -->
								
                                    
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

<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram Panchayat</th>

<th>Village</th>

<th>Habitat</th>

<th>Flowup By</th>

</tr> 


										</thead> 
										

												<tbody id="all_data_show_new">
												<?php
												 
                    $result = mysqli_query($con,"SELECT x.*,x.id as xxid FROM main_officer_contact x
                    WHERE x.assign_status = 1 AND id=$off_id"); 

$i=1; 

while($fetch=mysqli_fetch_object($result))

{	

?>

													<tr class="point" src="co_o_report3.php?off_id=<?php echo $off_id;?>">

												<td><?php echo $i; ?></td> 
<td>
												<?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->project_id."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
												</td> 
                                               
												
                                                </td> 
                                              
                                              <td>
                                              <?php 
                          $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->sub_project_id."'AND status='1'");

                           $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                           echo $f_subprj_name->spname;
                           ?>
                                              </td>


<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_state WHERE id=$fetch->state_id "); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->sname ;?></td>

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_district WHERE id=$fetch->dist_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->distname;  ?></td> 

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_block WHERE id=$fetch->block_id"); 					
$fetch1=mysqli_fetch_object($result1);

echo $fetch1->blockname;

?></td>
<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_gpanchayat WHERE id=$fetch->gp_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->gpname;  ?></td> 

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_village WHERE id=$fetch->vill_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->villagename;  ?></td> 
<td>
<?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_habitat WHERE id=$fetch->habi_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->habitatname;  ?>   
</td>


<td>
<?php 
$result1 = mysqli_query($con,"SELECT x.* FROM mstr_emp x WHERE x.status='1' AND id = $fetch->caller_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->fullname;  ?>  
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
<!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: prs_report3.php
            # About Page: .
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-09-29 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_officer_contact,main_project_flow_contact_history,main_position_master,
			main_project_flow_ben_history,main_ben_project_subject_wish
        -->