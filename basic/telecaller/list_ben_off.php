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
if(isset($_POST['updatedata'])) // Add query
{
$update_id = $_POST['update_id'];
$name = $_POST['fname'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$alt_contact = $_POST['alt_contact'];
$update_on = date('Y-m-d H:i:s');
$status = 2;

$data = mysqli_query($con,"SELECT COUNT(id) AS number FROM main_add_official_contacts WHERE name = '$name' AND email = '$email'
AND contact = '$contact' AND alt_contact = '$alt_contact'");
        while($row=mysqli_fetch_array($data)){
            $number = $row['number'];
           
        }
if($number != 0){
  $msg1="Contact Already Exist."; 
}else{

	$data1 = mysqli_query($con,"SELECT name,email,contact,alt_contact,created_on FROM main_add_official_contacts WHERE `id`='$update_id'");
			while($row1=mysqli_fetch_array($data1)){
				$name_old = $row1['name'];
				$email_old = $row1['email'];
				$contact_old = $row1['contact'];
				$alt_contact_old = $row1['alt_contact'];
				$created_on = $row1['created_on']; 
			}
			$query2="UPDATE `main_add_official_contacts_history` SET `end_date` = '$update_on'  WHERE `name`='$name_old' AND `email` = '$email_old' AND `contact` = '$contact_old' AND `alt_contact` = '$alt_contact_old'
		     AND `contact_h_id`='$update_id'";

  $sql2 = mysqli_query($con , $query2);

$query="UPDATE `main_add_official_contacts` SET `name`='$name',`email` = '$email',`contact` = '$contact',`alt_contact` = '$alt_contact'
,`created_on` = '$update_on',`status` = 2 WHERE `id`='$update_id'";

$sql = mysqli_query($con , $query);

$query_u_in="INSERT INTO `main_add_official_contacts_history` (`name`, `email`, `contact`,`alt_contact`,`assine_date`,`contact_h_id`,`status`) 
			VALUES ('$name', '$email', '$contact','$alt_contact','$update_on','$update_id',2)";

  $sql_u_in = mysqli_query($con , $query_u_in);

if($sql) {
  $msg="Update Successfully."; 
  
  }
}
}
?>
<?php
if(isset($_POST['approvedata'])){
	$approve_id = $_POST['approve_id'];
	$approve_by = $_SESSION['ERP_SESS_ID'];

$data_approve = mysqli_query($con,"SELECT name,email,contact,alt_contact,created_on FROM main_add_official_contacts WHERE `id`='$approve_id'");
			while($row1=mysqli_fetch_array($data_approve)){
				$name_old = $row1['name'];
				$email_old = $row1['email'];
				$contact_old = $row1['contact'];
				$alt_contact_old = $row1['alt_contact'];
				$created_on = $row1['created_on']; 
			}
			

 $query2_update_list="UPDATE `main_add_official_contacts_history` SET `status_list` = '1'  WHERE `contact_h_id`='$approve_id'";

 $sql2 = mysqli_query($con , $query2_update_list);

 $query2_update="UPDATE `main_add_official_contacts_history` SET `status` = '1',`status_list` = 0 WHERE `name`='$name_old' AND `email` = '$email_old' AND `contact` = '$contact_old' AND `alt_contact` = '$alt_contact_old'
			AND `contact_h_id`='$approve_id'";

 $sql2 = mysqli_query($con , $query2_update);

$query3="UPDATE `main_add_official_contacts` SET `approve_by`='$approve_by',`status` = 1 WHERE `id`='$approve_id'";

$sql3 = mysqli_query($con , $query3);
if($sql3) {
  $msg="Approved Successfully.";
  
  }
}
?>
<?php
if(isset($_POST['rejectdata'])){
	$approve_id = $_POST['reject_id'];
	$approve_by = $_SESSION['ERP_SESS_ID'];
    $update_on = date('Y-m-d H:i:s');
	$data_reject = mysqli_query($con,"SELECT name,email,contact,alt_contact,created_on FROM main_add_official_contacts WHERE `id`='$approve_id'");
	while($row1=mysqli_fetch_array($data_reject)){
		$name_old = $row1['name'];
		$email_old = $row1['email'];
		$contact_old = $row1['contact'];
		$alt_contact_old = $row1['alt_contact'];
		$created_on = $row1['created_on']; 
	}
	$query2_reject="UPDATE `main_add_official_contacts_history` SET `status` = '3',`end_date` = '$update_on'  WHERE `name`='$name_old' AND `email` = '$email_old' AND `contact` = '$contact_old' AND `alt_contact` = '$alt_contact_old'
	AND `contact_h_id`='$approve_id'";

$sql2 = mysqli_query($con , $query2_reject);


// $query2_reject1="UPDATE `main_add_official_contacts_history` SET `status` = '1',`status_list` = 0 WHERE `name`='$name_old' AND `email` = '$email_old' AND `contact` = '$contact_old' AND `alt_contact` = '$alt_contact_old'
// 			AND `contact_h_id`='$approve_id'";

//  $sql6 = mysqli_query($con , $query2_reject1);

	$query4="UPDATE `main_add_official_contacts` SET `approve_by`='$approve_by',`status` = 3 WHERE `id`='$approve_id'";
$sql4 = mysqli_query($con , $query4);
if($sql4) {
  $msg="Reject Successfully."; 
  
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

                        <h4 class="page-header">Assign officials & Beneficiary</h4>
						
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
								<!-- <a href='' class='btn btn-success btn-xs' style='font-weight: bold;'>Add Units & Beneficiary</a> -->
								<!-- <a href='addunitsbeneficiary.php' class='btn btn-success btn-xs' style='font-weight: bold;'>Add Units & Beneficiary</a> -->
                                <a href='adddeptcontacts.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>' class='btn btn-success btn-xs' style='font-weight: bold;'>Add Official Contacts</a>
								</span>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="assign_contact.php"' class="btn btn-warning btn-xs">Back</button>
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

<th>State</th>

<th>District</th>

<th>Block</th>

<th>Gram panchayat</th>

<th>Village</th>

<th>Habitat</th>

<th>NO.OF UNITS</th>

<th>NO.OF CONTACTS</th>

<th>Add Beneficiary</th>

</tr> 


										</thead> 
										

												<tbody id="all_data_show_new">
												<?php
												   $ab = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as unik FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$sub_id' ORDER BY z.`id` ASC ");
												  
												   if(mysqli_num_rows($ab) >0)
													  {
													  $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as unik FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$sub_id' ORDER BY z.`id` ASC");
													  // echo "SELECT x.*,x.id as xid,y.*,z.*,z.id as unik FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$sub_id' ORDER BY z.`id` ASC"; 
													  }
												   else{
												       
												    //   echo "SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$sub_id' ORDER BY`id` ASC";
												       
													  $result = mysqli_query($con,"SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$sub_id' ORDER BY`id` ASC");
													   }
 
// $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,z.id as unik FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$sub_id' ORDER BY z.`id` ASC"); 


$i=1; 

while($fetch=mysqli_fetch_object($result))

{	
// echo "<pre>";
// print_r($fetch);
// exit();


?>

													<tr>

												<td><?php echo $i; ?></td> 
												<td>
												<?php 

$state_name = mysqli_query($con,"SELECT * FROM `prj_state` WHERE id = '".$fetch->sid."' AND status='1'");

$f_state_name = mysqli_fetch_object($state_name);

echo $f_state_name->sname;

?>													

		</td>

<td><?php 

$dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->did."' AND status='1'");

$f_dist_name = mysqli_fetch_object($dist_name);

echo $f_dist_name->distname;

?></td>

<td><?php 

$block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");

$f_block_name = mysqli_fetch_object($block_name);

echo $f_block_name->blockname;

?></td>

<td> 

<?php



$gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."'AND status='1'");

$f_gp_name = mysqli_fetch_object($gname);

echo $f_gp_name->gpname;

?>



</td>

<td> 

<?php



$vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."'AND status='1'");

$f_v_name = mysqli_fetch_object($vname);

echo $f_v_name->villagename;

?>



</td>

 <td><?php echo $fetch->habitatname; ?></td>

 <td><?php echo $fetch->qty; ?></td>

 <td>
	<?php
	$unit_add = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
	oder_add_u_id = '$fetch->unik' AND units = '$fetch->qty' AND project_id = '$p_id' AND sub_project_id = '$sub_id' AND state_id='$fetch->sid' AND dist_id='$fetch->did' AND block_id='$fetch->bid' AND gp_id='$fetch->gid'  AND vill_id='$fetch->vid' AND habi_id='$fetch->habitatname'");
	 $unit_add_no = mysqli_num_rows($unit_add);
	echo $unit_add_no;
	?>
 </td>

 <td><a href="add_beneficiary.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&units=<?php echo $fetch->qty;?>&unik=<?php echo $fetch->unik;?>&state_id=<?php echo $f_state_name->id;?>&dist_id=<?php echo $f_dist_name->id;?>&block_id=<?php echo $f_block_name->id;?>&gp_id=<?php echo $f_gp_name->id;?>&vill_id=<?php echo $f_v_name->id;?>&habi=<?php echo $fetch->habitatname;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Add</b></a></td>




 





 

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

<th>Other Details</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT main_officer_contact.*,main_officer_contact.id as c_id,
								 main_position_master.position_name,main_position_master.id AS po_id,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname FROM (((((((`main_officer_contact` LEFT JOIN main_position_master ON main_officer_contact.position_id = main_position_master.id) LEFT JOIN prj_state ON main_officer_contact.state_id = prj_state.id)
								  LEFT JOIN prj_district ON main_officer_contact.dist_id = prj_district.id) 
								 LEFT JOIN prj_block ON main_officer_contact.block_id = prj_block.id) LEFT JOIN prj_gpanchayat ON main_officer_contact.gp_id = prj_gpanchayat.id) LEFT JOIN prj_village ON main_officer_contact.vill_id = prj_village.id) 
								LEFT JOIN prj_habitat ON main_officer_contact.habi_id = prj_habitat.id) WHERE main_officer_contact.status = 1 AND main_officer_contact.project_id =$p_id
								AND sub_project_id = $sub_id");
								 
										  

								


										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
									<tr> 

<td><?php echo $i; ?></td> 



<td><?php echo $fetch1->name;  ?></td> 

<td><?php echo $fetch1->email;  ?></td> 

<td><?php echo $fetch1->contact;  ?></td>

<!-- <td><?php echo $fetch1->alt_contact;  ?></td>  -->
<td><?php if(($fetch1->alt_contact) != ''){
if(($fetch1->alt_contact) == 'Select')
{ echo "No Record";}else{ echo $fetch1->alt_contact;} }?></td>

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

<!-- <td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a> -->
<!-- <button style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</button> -->

</td>
<td>
<a href="person_hist_officer_contact.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&level=<?php echo $fetch1->level;?>&position_id=<?php echo $fetch1->po_id;?>"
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