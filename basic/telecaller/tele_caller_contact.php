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
if(isset($_POST['raisededuc'])){
	$caller_c = $_POST['caller_c'];
	$crated_on = date('Y-m-d H:i:s');
	if(!empty($_POST['update'])){
		foreach($_REQUEST["update"] as $updatekey=>$value){//------loop for checked data
  
			$row_id = $_REQUEST['update'][$updatekey];
	$query2_reject=mysqli_query($con,"UPDATE main_officer_contact SET assign_status = 1,caller_id = $caller_c  WHERE id='$row_id'");

	$query_update_data_insert="INSERT INTO `main_officer_assing_hist` (`off_id`, `ap_id`, `crated_on`,`status`) 
	VALUES ('$row_id', '$caller_c', '$crated_on',1)";

$query_update_data = mysqli_query($con , $query_update_data_insert);
	
}
}else{
	$msg = "Select Data";
}
}
?>

<?php
if(isset($_POST['re_update_submit'])){
	$caller_cr = $_POST['caller_re'];
	$crated_on = date('Y-m-d H:i:s');
	if(!empty($_POST['re_update'])){
		foreach($_REQUEST["re_update"] as $re_updatekey=>$value){//------loop for checked data
  
			$row_id1 = $_REQUEST['re_update'][$re_updatekey];
	$query3_reject=mysqli_query($con,"UPDATE main_officer_contact SET caller_id = $caller_cr  WHERE id='$row_id1'");

	$query_update_data_insert="INSERT INTO `main_officer_assing_hist` (`off_id`, `ap_id`, `crated_on`,`status`) 
			VALUES ('$row_id1', '$caller_cr', '$crated_on',1)";

  $query_update_data = mysqli_query($con , $query_update_data_insert);

}
}else{
	$msg = "Select Data";
}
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

<script>$(document).ready(function() {
    $('#select-all').click(function() {
        var checked = this.checked;
        $('.all').each(function() {
        this.checked = checked;
    });
    })
});</script>



<script>$(document).ready(function() {
    $('#select-all_off').click(function() {
        var checked = this.checked;
        $('.all_off').each(function() {
        this.checked = checked;
    });
    })
});</script>

<script>
// Form Validation
$(document).ready(function(){
	
$("#raisededuc").click(function(){
	
var caller_c = $("#caller_c").val();


// Checking for Blank Fields.

if(caller_c ==''){
$('#caller_c').css("border","2px solid #ec1313");
alert("Select");
$('#caller_c').focus();
return false;
}
// else if(co_name ==''){
// $('#co_name').css("border","2px solid #ec1313");
// alert("Select");
// $('#co_name').focus();
// return false;
// }
// else if(co_name ==''){
// $('#co_name,#assign_c').css("border","2px solid #ec1313");
// alert("Select Data");
// $('#co_name,#assign_c').focus();
// return false;
// }
else {
	return true;
}

});
});

</script>

<script>
// Form Validation
$(document).ready(function(){
	
$("#re_update_submit").click(function(){
	
var caller_re = $("#caller_re").val();


// Checking for Blank Fields.

if(caller_re ==''){
$('#caller_re').css("border","2px solid #ec1313");
alert("Select");
$('#caller_re').focus();
return false;
}
// else if(co_name ==''){
// $('#co_name').css("border","2px solid #ec1313");
// alert("Select");
// $('#co_name').focus();
// return false;
// }
// else if(co_name ==''){
// $('#co_name,#assign_c').css("border","2px solid #ec1313");
// alert("Select Data");
// $('#co_name,#assign_c').focus();
// return false;
// }
else {
	return true;
}

});
});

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

                        <h4 class="page-header">Official ASSIGN</h4>
						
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
								
                                <a  class='btn btn-light btn-xs' style='font-weight: bold;'></a>
								</span>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="assign_telecaller.php"' class="btn btn-warning btn-xs">Back</button>
								</span>

					</div>

							<!-- panel heading ends-->

						<div class="panel-body">
							
							<ul class="nav nav-tabs" style="margin:10px;">
							       
								  
                                    <li class="active">
									<a href="#all" data-toggle="tab"><b>Unassigned List</b></a>
                                    </li>
                                    
                                   
									<li>
									<a href='#all_cl' data-toggle='tab'><b>Assigned List</b></a>
									
                                    </li>
								
                                    
                            </ul>
	
								<div class="tab-content" style="margin:10px;">
								
	<!--------------------------------------All tabs table --start--------------------------------------------------------------->							

							<div class="tab-pane fade in active" id="all">
                                        
        
								

						  <div class="tab-pane fade in active" id="all">


							<div class="table-responsive">
							<form name=""  method="post">


							<div class="col-lg-12">            

<div class="panel panel-default">            	

    <div class="panel-heading">                    

        <div class="row">						

    

<div class="col-lg-6">
<label for="status">Caller Name</label>
    

<select name="caller_c" id="caller_c" class="form-control">

<option value="">Select Caller</option>

<?php 

$sq = mysqli_query($con,"SELECT x.* FROM mstr_emp x WHERE x.status='1'  order by x.fullname ASC") or die(mysqli_error($con));

while($co = mysqli_fetch_object($sq)){

$ids = $co->id;

$name = $co->fullname;

?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

} ?>			



</select>




</div>
<div class="col-lg-2">
<label for="status"></label>
                            

<input type="submit" name="raisededuc" id="raisededuc" class="form-control" style="background-color:green;color:white"/>

    </div>
<!-- /.col-lg-12 -->

</div>

</div>
                            </div>
</div>
								 	<table class="table table-striped" id="my_request_table">

								 		<thead> 

										 <tr> 
                                         <th><input type="checkbox" id="select-all_off"> &nbsp;All</th>

                                         <th>Sl No</th>

<th>Name</th>

<th>Email</th>

<th>Contact No</th>

<th>Alternative Contact No</th>

<th>Position</th>

<th>Level</th>

<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<th>View</th>





</tr> 


										</thead> 
										

												<tbody id="all_data_show_new">
												<?php

$result = mysqli_query($con,"SELECT main_officer_contact.*,main_officer_contact.id as c_id,
main_position_master.position_name,main_position_master.id AS po_id,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname FROM (((((((`main_officer_contact` LEFT JOIN main_position_master ON main_officer_contact.position_id = main_position_master.id) LEFT JOIN prj_state ON main_officer_contact.state_id = prj_state.id)
 LEFT JOIN prj_district ON main_officer_contact.dist_id = prj_district.id) 
LEFT JOIN prj_block ON main_officer_contact.block_id = prj_block.id) LEFT JOIN prj_gpanchayat ON main_officer_contact.gp_id = prj_gpanchayat.id) LEFT JOIN prj_village ON main_officer_contact.vill_id = prj_village.id) 
LEFT JOIN prj_habitat ON main_officer_contact.habi_id = prj_habitat.id) WHERE main_officer_contact.status = 1 AND main_officer_contact.project_id =$p_id
AND sub_project_id = $sub_id AND main_officer_contact.assign_status	= 0");



$i=1; 

while($fetch1=mysqli_fetch_object($result))

{	

?>

<tr> 
<td><input type="checkbox" name="update[<?php echo $fetch1->c_id; ?>]" class="form-check-input all_off" value="<?php echo $fetch1->c_id; ?>"></td>

<td><?php echo $i; ?></td> 

<td><?php echo $fetch1->name;  ?></td> 

<td><?php echo $fetch1->email;  ?></td> 

<td><?php echo $fetch1->contact;  ?></td>

<td><?php if(($fetch1->alt_contact) != ''){
if(($fetch1->alt_contact) == 'Select')
{ echo "No Record";}else{ echo $fetch1->alt_contact;} }?></td>
<!-- <td><?php echo $fetch1->alt_contact;  ?></td>  -->

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td> -->



</td>
<td>
<a href="officer_assin_hist.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&off_id=<?php echo $fetch1->c_id;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
</td>

							  
</tr> 


		<?php $i++; } ?>


	   </tbody>

										
											</table>

</form>	
                            </div><!-- /.table-responsive -->
						</div>
								 
				    </div>
							
	<!--------------------------------------All tabs table --end----------------------------------------------------------------->
	
	<div class="tab-pane fade" id="all_cl">
							<div class="table-responsive">
							<form name=""  method="post">


<div class="col-lg-12">            

<div class="panel panel-default">            	

<div class="panel-heading">                    

<div class="row">						



<div class="col-lg-6">
<label for="status">Caller Name</label>


<select name="caller_re" id="caller_re" class="form-control">

<option value="">Select Caller</option>

<?php 

$sq = mysqli_query($con,"SELECT x.* FROM mstr_emp x WHERE x.status='1'  order by x.fullname ASC") or die(mysqli_error($con));

while($co = mysqli_fetch_object($sq)){

$ids = $co->id;

$name = $co->fullname;

?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

} ?>			



</select>





</div>
<div class="col-lg-2">
<label for="status"></label>
		
<input type="submit" name="re_update_submit" id="re_update_submit"  class="form-control" style="background-color:green;color:white"/>


</div>
<!-- /.col-lg-12 -->

</div>

</div>
</div>
</div>
								 	<table class="table table-striped" id="all_cl_request_table">

								 		<thead> 

                                         <tr> 
										 <th><input type="checkbox" id="select-all"> &nbsp;All</th>

<th>Sl No</th>

<th>Name</th>

<th>Email</th>

<th>Contact No</th>

<th>Alternative Contact No</th>



<th>Position</th>

<th>Level</th>

<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<th>Assigned Persons</th>

<th>View</th>



</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT main_officer_contact.*,main_officer_contact.id as c_id,
								main_position_master.position_name,main_position_master.id AS po_id,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname,mstr_emp.fullname
																 FROM ((((((((`main_officer_contact` LEFT JOIN main_position_master ON main_officer_contact.position_id = main_position_master.id) LEFT JOIN prj_state ON main_officer_contact.state_id = prj_state.id)
																  LEFT JOIN prj_district ON main_officer_contact.dist_id = prj_district.id) 
																 LEFT JOIN prj_block ON main_officer_contact.block_id = prj_block.id) LEFT JOIN prj_gpanchayat ON main_officer_contact.gp_id = prj_gpanchayat.id) LEFT JOIN prj_village ON main_officer_contact.vill_id = prj_village.id) 
																LEFT JOIN prj_habitat ON main_officer_contact.habi_id = prj_habitat.id)
								
																	   LEFT JOIN mstr_emp ON main_officer_contact.caller_id = mstr_emp.id)
																		WHERE main_officer_contact.status = 1 AND main_officer_contact.project_id = $p_id
																AND sub_project_id = $sub_id AND main_officer_contact.assign_status = 1;");
								
										  

								


										$i=1;

									while($fetch=mysqli_fetch_object($query))

										{

								?>
									<tr> 
<td><input type="checkbox" name="re_update[<?php echo $fetch->c_id; ?>]" class="form-check-input all" value="<?php echo $fetch->c_id; ?>"></td>

<td><?php echo $i; ?></td> 



<td><?php echo $fetch->name;  ?></td> 

<td><?php echo $fetch->email;  ?></td> 

<td><?php echo $fetch->contact;  ?></td>

<!-- <td><?php echo $fetch->alt_contact;  ?></td>  -->
<td><?php if(($fetch->alt_contact) != ''){
if(($fetch->alt_contact) == 'Select')
{ echo "No Record";}else{ echo $fetch->alt_contact;} }?></td>

<td><?php echo $fetch->position_name;  ?></td> 

<td><?php echo $fetch->level;  ?></td>

<td><?php echo $fetch->sname; ?></td>

<td><?php if(($fetch->distname) != ''){ echo $fetch->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch->blockname) != ''){ echo $fetch->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch->gpname) != ''){ echo $fetch->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch->villagename) != ''){ echo $fetch->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch->habitatname) != ''){ echo $fetch->habitatname;}else{ echo "No Record";}?></td>

<td><?php echo $fetch->fullname;  ?></td> 

<td>
<a href="officer_assin_hist.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&off_id=<?php echo $fetch->c_id;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
</td>
							  
</tr> 

								<?php $i++; } ?>

										 	

									

								

												</tbody>

											</table>
										</form>
                            </div><!-- /.table-responsive -->
						</div>
	
	
	
	
    
				
	
	
	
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
            # Page Name: tele_caller_contact.php
            # About Page: .
        
            # Creation By: Subhankar Tripathy
            # Creation Date:  

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_officer_contact,main_position_master,prj_state,prj_district,prj_gpanchayat
			prj_block,prj_village,prj_habitat
        -->