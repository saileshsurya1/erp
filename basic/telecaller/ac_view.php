<?php require_once('../auth.php');
require_once('../config.php'); 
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
    color: #FFF;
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
// Form Validation
$(document).ready(function(){
	
$("#updatedata").click(function(){
  var fname = $("#fname").val();	
var email = $("#email").val();
var contact = $("#contact").val();
var alt_contact = $("#alt_contact").val();



// Checking for Blank Fields.

if( email ==''){
$('#email').css("border","2px solid #ec1313");
alert("Select Email ID");
$('#email').focus();
return false;
}
else if( fname ==''){
$('#fname').css("border","1px solid #D3D3D3");

$('#fname').css("border","2px solid #ec1313");
alert("Enter Name");
$('#fname').focus();
return false;
}
else if( contact ==''){
$('#contact').css("border","1px solid #D3D3D3");

$('#contact').css("border","2px solid #ec1313");
alert("Enter Contact Number");
$('#contact').focus();
return false;
}
else if(isNaN(contact)){
$('#contact').css("border","1px solid #D3D3D3");

$('#contact').css("border","2px solid #ec1313");
alert("Enter Right Contact Number");
$('#contact').focus();
return false;
}
else if(contact.length < 7 && contact.length > 10){
$('#contact').css("border","1px solid #D3D3D3");

$('#contact').css("border","2px solid #ec1313");
alert("Enter Valid Contact Number");
$('#contact').focus();
return false;
}
else if( alt_contact ==''){
$('#alt_contact').css("border","1px solid #D3D3D3");

$('#alt_contact').css("border","2px solid #ec1313");
alert("Enter Alternative Contact Number");
$('#alt_contact').focus();
return false;
}
else if( alt_contact == contact){
$('#contact,#alt_contact').css("border","1px solid #D3D3D3");

$('#alt_contact').css("border","2px solid #ec1313");
alert("Alternative Contact Number And Contact Number Are Same");
$('#alt_contact').focus();
return false;
}
else if(isNaN(alt_contact)){
$('#alt_contact').css("border","1px solid #D3D3D3");

$('#alt_contact').css("border","2px solid #ec1313");
alert("Enter Right Alternative Contact Number");
$('#alt_contact').focus();
return false;
}

else if(alt_contact.length < 7 && alt_contact.length > 10){
$('#alt_contact').css("border","1px solid #D3D3D3");

$('#alt_contact').css("border","2px solid #ec1313");
alert("Enter Valid Alternative Contact Number");
$('#alt_contact').focus();
return false;
}
else {
	return true;
}

});
});

</script>
<script>
          $(document).ready(function() { 
            //startclock ();
            $('#all_request_table').DataTable();
            $('#all_request_table2').DataTable();
			$('#my_request_table').DataTable();
			
          })
</script>

<script>    

        function showlist()

  {
	document.getElementById("all_data_show").style.display = 'none';
	document.getElementById("refars").style.display = 'block';
	// $("#all_data_show_new").html('<div id="loader"></div><div id="pageoverlay"></div>');

var lavel = $('#lavel').val();

var state = $('#state').val();

var dist = $('#dist').val();

var name = $('#contact_name_search').val();

var block = $('#block_search').val();

var gp = $('#gp_search').val();

var village = $('#vill_search').val();

var habi = $('#habi_search').val();

var c_number = $('#c_number').val();

var alt_cn = $('#alt_cn').val();

var email_search = $('#email_search').val();

  $.ajax({

	url:"test.php",

	data:{lavel : lavel,state : state,dist : dist,name : name,block :block,
	gp : gp,village : village,habi : habi,c_number : c_number,alt_cn : alt_cn,email_search : email_search },

	type:'POST',

	success:function(response) {
		var resp = $.trim(response);                  

		$("#all_data_show_new").html(resp);

	}

  });
   
                    

        } 

</script>

<script>
function showlist_pending() {

	document.getElementById("all_data_show_pending").style.display = 'none';
	document.getElementById("refars").style.display = 'block';
	

var lavel = $('#lavel_pending').val();

var state = $('#state_pending').val();

var dist = $('#dist_pending').val();

var name = $('#contact_name_search_pending').val();

var block = $('#block_search_pending').val();

var gp = $('#gp_search_pending').val();

var village = $('#vill_search_pending').val();

var habi = $('#habi_search_pending').val();

var c_number = $('#c_number_pending').val();

var alt_cn = $('#alt_cn_pending').val();

var email_search = $('#email_search_pending').val();

  $.ajax({

	url:"ac_view_ajax_pending.php",

	data:{lavel : lavel,state : state,dist : dist,name : name,block :block,
	gp : gp,village : village,habi : habi,c_number : c_number,alt_cn : alt_cn,email_search : email_search },

	type:'POST',

	success:function(response) {
		var resp = $.trim(response);                  

		$("#all_data_show_new_pending").html(resp);

	}

  });
   
                    

        } 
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

                        <h4 class="page-header">OFFICIAL CONTACTS</h4>
						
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
								<?php if(($_SESSION['ERP_SESS_ID'])== 34){echo "
								<a href='add_off_contact.php' class='btn btn-success btn-xs' style='font-weight: bold;'>ADD OFFICIAL CONTACTS</a>";}
?>
								</span>

					</div>

							<!-- panel heading ends-->

						<div class="panel-body">
							
							<ul class="nav nav-tabs" style="margin:10px;">
							       <!---OD--->
								  
                                    <li class="active">
									<a href="#all" data-toggle="tab"><b>All List</b></a>
                                    </li>
                                    
                                    <li>
									<?php if(($_SESSION['ERP_SESS_ID'])== 272){echo "<a href='#my_request' data-toggle='tab'><b>Pending List</b></a>";}else{echo "";}?>	
									
                                    </li>
									<!-- <li>
									<?php if(($_SESSION['ERP_SESS_ID'])== 272){echo "<a href='#all_cl' data-toggle='tab'><b>Approved List</b></a>";}else{echo "";}?>	
									
                                    </li> -->
							
								<span style="float:right; padding-right:10px;">
								<button id="refars" style="display: none;" onClick='javascript:location.href="ac_view.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
								<div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="float:right;">
                                    <form method="post" class="form-inline" action="download_detailsreport.php"> 
                                        <input type="submit" name="ac_view" value="Download Excel" class="btn btn-warning btn-xs" style="margin:5px;"> 
                                    </form> 
                                </div>
                                    
                            </ul>
	
								<div class="tab-content" style="margin:10px;">
								
	<!--------------------------------------All tabs table --start--------------------------------------------------------------->							

	<div class="tab-pane fade in active" id="all">
                                        
        
								

						  <div class="tab-pane fade in active" id="all">



			
						  <div class ="row">            	

<div class="col-lg-12">            

	<div class="panel panel-default">            	

		<div class="panel-heading">                    

			<div class="row">						

		<div class="col-lg-1">

		<label for="status">Position</label>

			<select name="lavel" id="lavel" class="form-control" onchange="showlist()">

								<option value="">Select Position</option>

								<?php 

$sqll = mysqli_query($con,"select * from `main_position_master` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$position_name = $rr->position_name;

	?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			

		

</select>

								

			</select>

 

		</div>

		<div class="col-lg-1">

		<label for="status">State</label>

<select name="state" id="state" class="form-control" onchange="showlist()">

					<option value="">Select State</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_state` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$sname = $rr->sname;

	?><option value="<?php echo $ids; ?>"><?php echo $sname; ?></option><?php	

} ?>			

					

</select>



</div>

<div class="col-lg-1">

<label for="status">District</label>

<select name="dist" id="dist" class="form-control" onchange="showlist()">

					<option value="">Select District</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_district` where status='1' ORDER BY 'distname'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->distname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>
<div class="col-lg-1">
<label for="status">Block</label>
<select name="block_search" id="block_search" class="form-control" onchange="showlist()">

					<option value="">Select Block</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_block` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->blockname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>
<div class="col-lg-1">
<label for="status">GP</label>
<select name="gp_search" id="gp_search" class="form-control" onchange="showlist()">

					<option value="">Select GP</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_gpanchayat` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->gpname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>
<div class="col-lg-1">
<label for="status">Village</label>
<select name="vill_search" id="vill_search" class="form-control" onchange="showlist()">

					<option value="">Select Village</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_village` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->villagename;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>
<div class="col-lg-1">
<label for="status">Habitat</label>
<select name="habi_search" id="habi_search" class="form-control" onchange="showlist()">

					<option value="">Select Habitat</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_habitat` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->habitatname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>

<div class="col-lg-2">
<label for="status">Name</label>
		

			<input type="text" name="contact_name_search" id="contact_name_search" oninput="this.value = this.value.toUpperCase()" class="form-control" placeholder="Search by Contact Name" onchange="showlist()"/>

								

 

		</div>
		<div class="col-lg-1">

		<label for="status">Contact</label>
		

<input type="text" name="c_number" id="c_number"  class="form-control" placeholder="Search by Contact Number" onchange="showlist()"/>

					



</div>



<div class="col-lg-1">

<label for="status">Alt</label>	

<input type="text" name="alt_cn" id="alt_cn"  class="form-control" placeholder="Search by Alt Contact Number" onchange="showlist()"/>

					



</div>
<div class="col-lg-1">

<label for="status">Email</label>	

<input type="text" name="email_search" id="email_search"  class="form-control" placeholder="Search by Contact Email" onchange="showlist()"/>

					



</div>







<!-- /.col-lg-12 -->

</div>

</div>
								</div>
								
</div>

</div>







							
							<div class="table-responsive" id="all_data_show">

								 	<table class="table table-striped" id="all_request_table">
								

								 		<thead> 

										 <tr> 

<th>Sl no.</th>

<!-- <th>Contact ID</th> -->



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

<!-- <th>Created On</th>

<th>Status</th> -->

<th>Operations</th>

</tr> 


										</thead> 

										 <tbody id="all_data_show">

										 	
										 <?php 
								$query = mysqli_query($con , "SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
								prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
								main_add_official_contacts_history.email AS new_email,
								main_add_official_contacts_history.contact AS new_contact,
								main_add_official_contacts_history.alt_contact AS new_alt_contact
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
								 main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
								 AND main_add_official_contacts_history.status_list = 0)ORDER BY main_add_official_contacts.id DESC");
								 
							
										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>

									
<?php if(($fetch1->new_name) != ''){  ?>

	<tr>
	<!-- <td><?php if(($fetch1->new_name) != ''){ echo $i;}else{}?> -->
	<td>
	<?php echo $i; ?>
</td> 

<!-- <td><?php echo $fetch1->id; ?></td>  -->



<td><?php echo $fetch1->new_name;  ?></td> 
<!-- <td>
	<?php if(($fetch1->new_name) != ''){ echo $fetch1->new_name;}else{ echo "";}?>
</td> -->

<td><?php echo $fetch1->new_email;  ?></td> 
<!-- <td><?php if(($fetch1->new_email) != ''){ echo $fetch1->new_email;}else{ echo "";}?></td> -->

<td><?php echo $fetch1->new_contact;  ?></td>
<!-- <td><?php if(($fetch1->new_contact) != ''){ echo $fetch1->new_contact;}else{ echo "";}?></td> -->

<!-- <td><?php echo $fetch1->new_alt_contact;  ?></td>  -->
<!-- <td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "";}?></td> -->
<td><?php if(($fetch1->new_alt_contact) != ''){ echo $fetch1->new_alt_contact;}else{ echo "NA";}?></td>

<td>
	<!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->position_name;}else{}?> -->
	<?php echo $fetch1->position_name;  ?>
</td> 

<td>
	<!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->level;}else{}?> -->
	<?php echo $fetch1->level;  ?>
</td>

<td>
	<!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->sname;}else{}?> -->
	<?php echo $fetch1->sname; ?>
</td>

<td>
	<!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->distname;}else{}?> -->
	<?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "NA";}?>
</td>

<td>
	<!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->blockname;}else{}?> -->
	<?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "NA";}?>
</td>

<td>
	<!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->gpname;}else{}?> -->
	<?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "NA";}?>
</td>

<td>
	<!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->villagename;}else{}?> -->
	<?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "NA";}?>
</td>

<td>
	<!-- <?php if(($fetch1->new_name) != ''){echo $fetch1->habitatname;}else{}?> -->
	<?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "NA";}?>
</td>

<!-- <td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><?php if(($fetch1->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch1->status) == 2){echo "<b style='color:yellow'>Pending</b>";}else if(($fetch1->status) == 3){echo "<b style='color:red'>Reject</b>";} ?></td> -->

<td>
	<?php 
	if(($fetch1->new_name) != ''){echo "<a href='view_contact.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>";}
	else{}
	?>
<?php if(($_SESSION['ERP_SESS_ID'])== 34){?>
	<?php
	$data1 = mysqli_query($con,"SELECT COUNT(id) AS number FROM main_add_official_contacts_history WHERE `contact_h_id`='$fetch1->id'
	AND `status` = 2");
			while($row1=mysqli_fetch_array($data1)){
				$number = $row1['number'];
				
			}
			?>
<?php if($number == '0'){ echo "<a href='contact_edit.php?id=$fetch1->id' style='text-decoration:none' class='btn btn-warning btn-xs'>Edit</button>";}else{;}?>
<?php };?>
</td>	
			  
</tr> 

<?php  $i++; }  } ?>		
								

								
						

												</tbody>
												



												
										
											</table>

                            </div><!-- /.table-responsive -->
                       <div class="table-responsive" id="all_data_show_new">
                        </div>
						</div>
								 
				    </div>
							
	<!--------------------------------------All tabs table --end----------------------------------------------------------------->
	
	
	
	<!--------------------------------------My Request panel --start------------------------------------------------------------->

	
							
									<?php
                                     //if (in_array($_SESSION['ERP_SESS_ID'], $taskID))  
		                           //{ ?>

							<div class="tab-pane fade " id="my_request">
							<div class ="row">            	

<div class="col-lg-12">            

	<div class="panel panel-default">            	

		<div class="panel-heading">                    

			<div class="row">						

		<div class="col-lg-1">

		<label for="status">Position</label>

			<select name="lavel" id="lavel_pending" class="form-control" onchange="showlist_pending()">

								<option value="">Select Position</option>

								<?php 

$sqll = mysqli_query($con,"select * from `main_position_master` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$position_name = $rr->position_name;

	?><option value="<?php echo $ids; ?>"><?php echo $position_name; ?></option><?php	

} ?>			

		

</select>

								

			</select>

 

		</div>

		<div class="col-lg-1">

		<label for="status">State</label>

<select name="state" id="state_pending" class="form-control" onchange="showlist_pending()">

					<option value="">Select State</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_state` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$sname = $rr->sname;

	?><option value="<?php echo $ids; ?>"><?php echo $sname; ?></option><?php	

} ?>			

					

</select>



</div>

<div class="col-lg-1">

<label for="status">District</label>

<select name="dist" id="dist_pending" class="form-control" onchange="showlist_pending()">

					<option value="">Select District</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_district` where status='1' ORDER BY 'distname'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->distname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>
<div class="col-lg-1">
<label for="status">Block</label>
<select name="block_search" id="block_search_pending" class="form-control" onchange="showlist_pending()">

					<option value="">Select Block</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_block` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->blockname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>
<div class="col-lg-1">
<label for="status">GP</label>
<select name="gp_search" id="gp_search_pending" class="form-control" onchange="showlist_pending()">

					<option value="">Select GP</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_gpanchayat` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->gpname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>
<div class="col-lg-1">
<label for="status">Village</label>
<select name="vill_search" id="vill_search_pending" class="form-control" onchange="showlist_pending()">

					<option value="">Select Village</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_village` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->villagename;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>
<div class="col-lg-1">
<label for="status">Habitat</label>
<select name="habi_search" id="habi_search_pending" class="form-control" onchange="showlist_pending()">

					<option value="">Select Habitat</option>

					<?php 

$sqll = mysqli_query($con,"select * from `prj_habitat` where status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

	$ids = $rr->id;

	$distname = $rr->habitatname;

	?><option value="<?php echo $ids; ?>"><?php echo $distname; ?></option><?php	

} ?>

					

</select>



</div>

<div class="col-lg-2">
<label for="status">Name</label>
		

			<input type="text" name="contact_name_search" id="contact_name_search_pending" oninput="this.value = this.value.toUpperCase()" class="form-control" placeholder="Search by Contact Name" onchange="showlist_pending()"/>

								

 

		</div>
		<div class="col-lg-1">

		<label for="status">Contact</label>
		

<input type="text" name="c_number" id="c_number_pending"  class="form-control" placeholder="Search by Contact Number" onchange="showlist_pending()"/>

					



</div>



<div class="col-lg-1">

<label for="status">Alt</label>	

<input type="text" name="alt_cn" id="alt_cn_pending"  class="form-control" placeholder="Search by Alt Contact Number" onchange="showlist_pending()"/>

					



</div>
<div class="col-lg-1">

<label for="status">Email</label>	

<input type="text" name="email_search" id="email_search_pending"  class="form-control" placeholder="Search by Contact Email" onchange="showlist_pending()"/>

					



</div>







<!-- /.col-lg-12 -->

</div>

</div>
								</div>
								
</div>

</div>
								 <div class="table-responsive">
								 	<table class="table table-striped" id="my_request_table">
								 		<thead> 

											<tr> 

												<th>#</th>

												<th></th>

												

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

												<th>Created On</th>

												<th>Operations</th>

											</tr> 

										</thead> 

								<tbody id= "all_data_show_pending">

								<?php 
								$query = mysqli_query($con , "SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname
								FROM
								(((((((`main_add_official_contacts`
								LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
								LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
								LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
								LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
								LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
								LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
								LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) WHERE main_add_official_contacts.status = 2 ORDER BY main_add_official_contacts.id DESC");
								 
										  
										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
										<tr> 

												<td><?php echo $i; ?></td> 

												<td style="visibility:hidden;"><?php echo $fetch1->id; ?></td> 

                                                <td><?php echo $fetch1->name;  ?></td> 

												<td><?php echo $fetch1->email;  ?></td> 
                                            
                                                <td><?php echo $fetch1->contact;  ?></td>

												<td><?php if(($fetch1->alt_contact) != ''){ echo $fetch1->alt_contact;}else{ echo "No Record";}?></td>
                                            
                                                <!-- <td><?php echo $fetch1->alt_contact;  ?></td>  -->
                                            
                                                <td><?php echo $fetch1->position_name;  ?></td> 

												<td><?php echo $fetch1->level;  ?></td>

												<td><?php echo $fetch1->sname; ?></td>

												<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

												<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

												<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

												<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

												<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

												<td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
                                                echo $newDate; ?></td>

												<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
												<?php if(($_SESSION['ERP_SESS_ID'])== 34){echo "<button style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</button>";}else{;}?>
												<?php if(($_SESSION['ERP_SESS_ID']) == 272){ echo "<button class='btn btn-success btn-xs approve'>Approve</button>";}else{ echo "";}?>
												<?php if(($_SESSION['ERP_SESS_ID']) == 272){ echo "<button class='btn btn-danger btn-xs reject'>Reject</button>";}else{ echo "";}?>
											</td>

										
                                                                              
										</tr> 

								<?php $i++; } ?>

								

												</tbody>
												<tbody id="all_data_show_new_pending">

</tbody>
											</table>

									</div><!-- /.table-responsive -->
							</div>
								 
	<!--------------------------------------My Request panel --end------------------------------------------------------------>

	
	
	
	<!--------------------------------------All_cl tabs table --start----------------------------------------------------->							
									

						<div class="tab-pane fade" id="all_cl">
							<div class="table-responsive">

								 	<table class="table table-striped" id="all_cl_request_table">

								 		<thead> 

										 <tr> 

<th>#</th>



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

<th>Created On</th>

<th>Operations</th>

</tr> 

									

										</thead> 

										 <tbody>


										 <?php 
								$query = mysqli_query($con , "SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname
								FROM
								(((((((`main_add_official_contacts`
								LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
								LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
								LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
								LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
								LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
								LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
								LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) WHERE main_add_official_contacts.status = 1");
								 
										  

								


										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
									<tr> 

<td><?php echo $i; ?></td> 



<td><?php echo $fetch1->name;  ?></td> 

<td><?php echo $fetch1->email;  ?></td> 

<td><?php echo $fetch1->contact;  ?></td>

<td><?php echo $fetch1->alt_contact;  ?></td> 

<td><?php echo $fetch1->position_name;  ?></td> 

<td><?php echo $fetch1->level;  ?></td>

<td><?php echo $fetch1->sname; ?></td>

<td><?php if(($fetch1->distname) != ''){ echo $fetch1->distname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->blockname) != ''){ echo $fetch1->blockname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->gpname) != ''){ echo $fetch1->gpname;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->villagename) != ''){ echo $fetch1->villagename;}else{ echo "No Record";}?></td>

<td><?php if(($fetch1->habitatname) != ''){ echo $fetch1->habitatname;}else{ echo "No Record";}?></td>

<td><?php  $newDate = date("d/m/y", strtotime($fetch1->created_on));  
echo $newDate; ?></td>

<td><a href="view_contact.php?id=<?php echo $fetch1->id;?>" style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
<!-- <button style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</button> -->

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
   	
					<!-- /#page-wrapper -->
			<?php require_once('../footer.php'); ?>

		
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
                      <b>Do You Want To Reject This Contact?</b>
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

                $('#reject_id').val(data[1]);
                
            });
        });
    </script>		
 <!-- Approve POP UP FORM (Bootstrap MODAL) -->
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
                      <b>Do You Want To Approve This Contact?</b>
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

                $('#approve_id').val(data[1]);
                
            });
        });
    </script>		

 <!-- EDIT POP UP FORM (Bootstrap MODAL) -->
<div class="modal fade" id="editmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"> Edit Contact Data </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="update_id" id="update_id">

                        <div class="form-group">
                            <label> Name </label>
                            <input type="text" oninput="this.value = this.value.toUpperCase()" name="fname" id="fname" class="form-control"
                                placeholder="Enter  Name">
                        </div>

                        <div class="form-group">
                            <label> Email </label>
                            <input type="email" name="email" id="email" class="form-control"
                                placeholder="Enter Last Name">
                        </div>

                        <div class="form-group">
                            <label> Contact Number </label>
                            <input type="text" name="contact" id="contact" class="form-control"
                                placeholder="Enter Course">
                        </div>

						<div class="form-group">
                            <label> Alternative Contact Number </label>
                            <input type="text" name="alt_contact" id="alt_contact" class="form-control"
                                placeholder="Enter Course">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="updatedata" name="updatedata" class="btn btn-primary">Update Data</button>
                    </div>
                </form>

            </div>
        </div>
    </div> 
<script>
        $(document).ready(function () {

            $('.editbtn').on('click', function () {

                $('#editmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#update_id').val(data[0]);
                $('#fname').val(data[1]);
                $('#email').val(data[2]);
                $('#contact').val(data[3]);
                $('#alt_contact').val(data[4]);
            });
        });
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
			<!-- /#wrapper -->

			<!-- Metis Menu Plugin JavaScript -->

					<script src="../js/metisMenu.min.js"></script>

			  <!-- Custom Theme JavaScript -->

					<script src="../js/startmin.js"></script>

</body>

</html>