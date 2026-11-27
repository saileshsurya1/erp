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

<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
$(document).ready(function(){
    $('table tr.point').click(function(){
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

                        <h4 class="page-header">Calling Report client & Officials</h4>
						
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

							 <!-- <span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="pj_report2.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning btn-xs">Back</button>
								</span> -->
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



			
						

						  <span>
								<button id="refars" style="display: none;" onClick='javascript:location.href="co_report1.php"' class="btn btn-primary btn-xs">Refresh</button>
								<button onClick="b_download();" class="btn btn-primary btn-xs">Download</button>
                            </span>





							
							<div class="table-responsive" id="all_data_show">

								 	<table class="table table-striped" id="all_request_table">
                                    
								 		<thead> 

										 <tr> 

<th>Sl No</th>

<th><label for="status">Name</label>
    <!-- <input type="text" name="contact_name_search" id="name_search"  class="form-control" placeholder="Search by Name" onchange="showlist()"/></th> -->
	<select name="name_search" id="name_search" class="form-control" onchange="showlist()">

<option value=""></option>

<?php 

$sqll = mysqli_query($con,"select * from `main_ben_project_subject_wish` where assign_status='1' GROUP BY name") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->name;

$position_name = $rr->name;

?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			

</select>
<th>
<label for="status">Project</label>

<select name="project" id="project" class="form-control" onchange="showlist()">

                    <option value=""></option>

                    <?php 

$sqll = mysqli_query($con,"select * from `prj_project` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$position_name = $rr->pname;

?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			

</select>
</th>

<th>
<label for="status">Sub-Project</label>

<select name="sub_project" id="sub_project" class="form-control" onchange="showlist()">

                    <option value=""></option>

                    <?php 

$sqll = mysqli_query($con,"select * from `prj_subproject` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$position_name = $rr->spname;

?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			

</select>
</th>

<th>
<label for="status">Level</label>

<select name="lavel" id="lavel" class="form-control" onchange="showlist()">

                    <option value=""></option>

                    <?php 

$sqll = mysqli_query($con,"select * from `main_ben_project_subject_wish` GROUP BY position") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->position;

$position_name = $rr->position;

?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			



</select>
</th>

<th>
<label for="status">State</label>

<select name="state" id="state" class="form-control" onchange="showlist()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_state` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$sname = $rr->sname;

	?><option value="<?php echo $ids; ?>"><?php echo $sname; ?></option><?php	

} ?>			

					

</select>
</th>

<th>
<label for="status">District</label>

<select name="dist" id="dist" class="form-control" onchange="showlist()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_district` where status='1' ORDER BY 'distname'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->distname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>
</th>

<th>
<label for="status">Block</label>
<select name="block_search" id="block_search" class="form-control" onchange="showlist()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_block` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->blockname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>
</th>

<th>
<label for="status">GP</label>
<select name="gp_search" id="gp_search" class="form-control" onchange="showlist()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_gpanchayat` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->gpname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>
</th>

<th>
<label for="status">Village</label>
<select name="vill_search" id="vill_search" class="form-control" onchange="showlist()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_village` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->villagename;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>
</th>

<th>
<label for="status">Habitat</label>
<select name="habi_search" id="habi_search" class="form-control" onchange="showlist()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_habitat` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->habitatname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

</select>
</th>

<th>Unit</th>

<th>ASSIGNED DATE</th>

<th>NO OF FOLLOW UP</th>

</tr> 


										</thead> 
										

												<tbody id="all_data_show">
												<?php
												 
                    $result = mysqli_query($con,"SELECT x.*,x.id as xxid FROM main_ben_project_subject_wish x
                    WHERE x.assign_status = 1 GROUP BY x.id"); 

$i=1; 

while($fetch=mysqli_fetch_object($result))

{	

?>

													<tr class="point" src="co_b_report2.php?ben_id=<?php echo $fetch->id;?>">

												<td><?php echo $i; ?></td> 
<td><?php echo $fetch->name ;?></td>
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

<td><?php echo $fetch->position ;?></td> 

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
<td><?php echo $fetch->habi_id ;?></td>
<td>
    <?php echo $fetch->units ;?>
</td>
<td>
    <?php echo $fetch->created_on ;?>
</td>
<td>
    <?php  $prj_bn_sc = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
                            WHERE ben_id = $fetch->id");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;?>
</td>
		</tr>


		<?php $i++; } ?>


	   </tbody>
      
										
											</table>

                            </div><!-- /.table-responsive -->
							<div class="table-responsive" id="all_data_show_new">

</div>
						</div>
								 
				    </div>
							
	<!--------------------------------------All tabs table --end----------------------------------------------------------------->
	
	
	
	
	
	
	<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

						<div class="tab-pane fade" id="all_cl">
						<span>
								<button id="refars_c" style="display: none;" onClick='javascript:location.href="co_report1.php"' class="btn btn-primary btn-xs">Refresh</button>
                                <button onClick="o_download();" class="btn btn-primary btn-xs">Download</button>	
                            </span>
							<div class="table-responsive" id="c_table">

							<table class="table table-striped" id="all_cl_request_table">
                                  
								 		<thead> 

                                         <tr> 

                                         <th>Sl No</th>

                                         <th><label for="status">Name</label>
    <!-- <input type="text" name="contact_name_search" id="name_search_c"  class="form-control" placeholder="Search by Name" onchange="showlist_c()"/></th> -->
	<select name="name_search_c" id="name_search_c" class="form-control" onchange="showlist_c()">

<option value=""></option>

<?php 

$sqll = mysqli_query($con,"select * from `main_officer_contact` where assign_status='1' GROUP BY name") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->name;

$position_name = $rr->name;

?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			

</select>
<th>
<label for="status">Project</label>

<select name="project" id="project_c" class="form-control" onchange="showlist_c()">

                    <option value=""></option>

                    <?php 

$sqll = mysqli_query($con,"select * from `prj_project` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$position_name = $rr->pname;

?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			

</select>
</th>

<th>
<label for="status">Sub-Project</label>

<select name="sub_project" id="sub_project_c" class="form-control" onchange="showlist_c()">

                    <option value=""></option>

                    <?php 

$sqll = mysqli_query($con,"select * from `prj_subproject` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$position_name = $rr->spname;

?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			

</select>
</th>

<th>
<label for="status">Level</label>

<select name="lavel" id="lavel_c" class="form-control" onchange="showlist_c()">

                    <option value=""></option>

                    <?php 

$sqll = mysqli_query($con,"select * from `main_position_master` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$position_name = $rr->position_name;

?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			



</select>
</th>

<th>
<label for="status">State</label>

<select name="state" id="state_c" class="form-control" onchange="showlist_c()">

					<option value="">Select State</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_state` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$sname = $rr->sname;

	?><option value="<?php echo $ids; ?>"><?php echo $sname; ?></option><?php	

} ?>			

					

</select>
</th>

<th>
<label for="status">District</label>

<select name="dist" id="dist_c" class="form-control" onchange="showlist_c()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_district` where status='1' ORDER BY 'distname'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->distname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>
</th>

<th>
<label for="status">Block</label>
<select name="block_search" id="block_search_c" class="form-control" onchange="showlist_c()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_block` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->blockname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>
</th>

<th>
<label for="status">GP</label>
<select name="gp_search" id="gp_search_c" class="form-control" onchange="showlist_c()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_gpanchayat` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->gpname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>
</th>

<th>
<label for="status">Village</label>
<select name="vill_search" id="vill_search_c" class="form-control" onchange="showlist_c()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_village` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->villagename;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>
</th>

<th>
<label for="status">Habitat</label>
<select name="habi_search" id="habi_search_c" class="form-control" onchange="showlist_c()">

					<option value=""></option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_habitat` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->habitatname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

</select>
</th>

<th>ASSIGNED DATE</th>

<th>NO OF Follow up</th>

</tr> 

									

										</thead> 

										 <tbody id="c_table">


										 <?php 
								// $query = mysqli_query($con , "SELECT * FROM main_officer_contact WHERE project_id = $p_id AND sub_project_id = $sub_id AND assign_status = 1;");
								 
										  
                                $query = mysqli_query($con,"SELECT * FROM main_officer_contact
                                WHERE assign_status = 1 GROUP BY id");
								


										$i=1;

									while($fetchc=mysqli_fetch_object($query))

										{

								?>
									<tr class="point" src="co_o_report2.php?off_id=<?php echo $fetchc->id;?>"> 

<td><?php echo $i; ?></td> 



<td><?php echo $fetchc->name ;?></td>
<td>
												<?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetchc->project_id."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
												</td> 
                                               
												
                                                </td> 
                                              
                                              <td>
                                              <?php 
                          $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetchc->sub_project_id."'AND status='1'");

                           $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                           echo $f_subprj_name->spname;
                           ?>
                                              </td>

<td>
<?php 
$result1 = mysqli_query($con,"SELECT * FROM main_position_master WHERE id=$fetchc->position_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->position_name ;?>  
</td> 

<td>
<?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_state WHERE id=$fetchc->state_id "); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->sname ;?> 
</td>

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_district WHERE id=$fetchc->dist_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->distname;  ?></td> 

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_block WHERE id=$fetchc->block_id "); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->blockname;

?></td>
<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_gpanchayat WHERE id=$fetchc->gp_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->gpname;  ?></td> 

<td><?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_village WHERE id=$fetchc->vill_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->villagename;  ?></td> 
<td>
<?php 
$result1 = mysqli_query($con,"SELECT * FROM prj_habitat WHERE id=$fetchc->habi_id"); 					
$fetch1=mysqli_fetch_object($result1);
echo $fetch1->habitatname;  ?>   
</td>

<td>
    <?php echo $fetchc->created_on ;?>
</td>

<td>
    <?php  $prj_bn_sc = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                            WHERE off_id = $fetchc->id");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;?>
</td>
							  
</tr> 

								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>

                            </div><!-- /.table-responsive -->
							<div class="table-responsive" id="all_data_show_c">

</div>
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

            <script>    
        function o_download()
  {
	var lavel = $('#lavel_c').val();

var state = $('#state_c').val();

var dist = $('#dist_c').val();

var block = $('#block_search_c').val();

var gp = $('#gp_search_c').val();

var village = $('#vill_search_c').val();

var habi = $('#habi_search_c').val();

var name_search = $('#name_search_c').val();

var project = $('#project_c').val();

var sub_project = $('#sub_project_c').val();
console.log(project);
$.ajax({

url:"co_report1_download2.php",

data:{name_search : name_search,lavel : lavel,state : state,dist : dist,name : name,block :block,
gp : gp,village : village,habi : habi,project : project,sub_project : sub_project },

type:'POST',

	success:function(response) {
		// alert("Report is downloaded.");
		var downloadLink = document.createElement("a");
              var fileData = ['\ufeff'+response];

              var blobObject = new Blob(fileData,{
                 type: "text/csv;charset=utf-8;"
               });

              var url = URL.createObjectURL(blobObject);
              downloadLink.href = url;
              downloadLink.download = "Calling_Report_Officials.csv";

              /*
               * Actually download CSV
               */
              document.body.appendChild(downloadLink);
              downloadLink.click();
              document.body.removeChild(downloadLink);
	}

  });
        } 
</script>

            <script>    
        function b_download()
  {
	var lavel = $('#lavel').val();

var state = $('#state').val();

var dist = $('#dist').val();

var block = $('#block_search').val();

var gp = $('#gp_search').val();

var village = $('#vill_search').val();

var habi = $('#habi_search').val();

var name_search = $('#name_search').val();

var project = $('#project').val();

var sub_project = $('#sub_project').val();
console.log(project);
$.ajax({

url:"co_report1_download1.php",

data:{name_search : name_search,lavel : lavel,state : state,dist : dist,name : name,block :block,
gp : gp,village : village,habi : habi,project : project,sub_project : sub_project },

type:'POST',

	success:function(response) {
		// alert("Report is downloaded.");
		var downloadLink = document.createElement("a");
              var fileData = ['\ufeff'+response];

              var blobObject = new Blob(fileData,{
                 type: "text/csv;charset=utf-8;"
               });

              var url = URL.createObjectURL(blobObject);
              downloadLink.href = url;
              downloadLink.download = "Calling_Report_client.csv";

              /*
               * Actually download CSV
               */
              document.body.appendChild(downloadLink);
              downloadLink.click();
              document.body.removeChild(downloadLink);
	}

  });
        } 
</script>
            <script>    

function showlist_c()

{
document.getElementById("c_table").style.display = 'none';
document.getElementById("refars_c").style.display = 'block';

var lavel = $('#lavel_c').val();

var state = $('#state_c').val();

var dist = $('#dist_c').val();

var block = $('#block_search_c').val();

var gp = $('#gp_search_c').val();

var village = $('#vill_search_c').val();

var habi = $('#habi_search_c').val();

var name_search = $('#name_search_c').val();

var project = $('#project_c').val();

var sub_project = $('#sub_project_c').val();
console.log(project);
$.ajax({

url:"co_report1_ajax2.php",

data:{name_search : name_search,lavel : lavel,state : state,dist : dist,name : name,block :block,
gp : gp,village : village,habi : habi,project : project,sub_project : sub_project },

type:'POST',

success:function(response) {
var resp = $.trim(response);                  

$("#all_data_show_c").html(resp);

}

});

            

} 

</script>
            <script>    

function showlist()

{
document.getElementById("all_data_show").style.display = 'none';
document.getElementById("refars").style.display = 'block';

var lavel = $('#lavel').val();

var state = $('#state').val();

var dist = $('#dist').val();

var block = $('#block_search').val();

var gp = $('#gp_search').val();

var village = $('#vill_search').val();

var habi = $('#habi_search').val();

var name_search = $('#name_search').val();

var project = $('#project').val();

var sub_project = $('#sub_project').val();
console.log(project);
$.ajax({

url:"co_report1_ajax.php",

data:{name_search : name_search,lavel : lavel,state : state,dist : dist,name : name,block :block,
gp : gp,village : village,habi : habi,project : project,sub_project : sub_project },

type:'POST',

success:function(response) {
var resp = $.trim(response);                  

$("#all_data_show_new").html(resp);

}

});

            

} 

</script>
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