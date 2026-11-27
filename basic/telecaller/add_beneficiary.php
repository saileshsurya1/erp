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
<?php
if(isset($_GET['state_id'])) // Fetch query w.r.t `id` 
{
$state_id = $_GET['state_id'];
}
?>
<?php
if(isset($_GET['dist_id'])) // Fetch query w.r.t `id` 
{
$dist_id = $_GET['dist_id'];
}
?>
<?php
if(isset($_GET['block_id'])) // Fetch query w.r.t `id` 
{
$block_id = $_GET['block_id'];
}
?>
<?php
if(isset($_GET['gp_id'])) // Fetch query w.r.t `id` 
{
$gp_id = $_GET['gp_id'];
}
?>
<?php
if(isset($_GET['vill_id'])) // Fetch query w.r.t `id` 
{
$vill_id = $_GET['vill_id'];
}
?>
<?php
if(isset($_GET['habi'])) // Fetch query w.r.t `id` 
{
$habi = $_GET['habi']; 
}
?>
<?php
$data_addon_count = mysqli_query($con,"SELECT COUNT(id) AS number FROM main_ben_project_subject_wish WHERE project_id = '$p_id'
AND sub_project_id = '$sub_id' AND oder_add_u_id = '$unik' AND state_id='$state_id' AND dist_id='$dist_id' AND block_id='$block_id' AND gp_id='$gp_id'  AND vill_id='$vill_id' AND habi_id='$habi'");
while($row=mysqli_fetch_array($data_addon_count)){
    $n_addon = $row['number'];
   
}
$addon_unit = ($units - $n_addon);
?>
<?php
if(isset($_POST['updatedata'])) // Add query
{
$update_id = $_POST['update_id'];
$name = $_POST['fname'];
$position = $_POST['position'];
$contact = $_POST['contact'];
$alt_contact = $_POST['alt_contact'];
$update_on = date('Y-m-d H:i:s');
$status = 1;

$data = mysqli_query($con,"SELECT COUNT(id) AS number FROM main_ben_project_subject_wish WHERE name = '$name' AND position = '$position'
AND contact = '$contact' AND alt_contact = '$alt_contact'");
        while($row=mysqli_fetch_array($data)){
            $number = $row['number'];
           
        }
if($number != 0){
  $msg1="Contact Already Exist."; 
}else{
    $data1 = mysqli_query($con,"SELECT x.* FROM main_ben_project_subject_wish x WHERE `id`='$update_id'");
    while($row1=mysqli_fetch_array($data1)){
        $name_old = $row1['name'];
        $position_old = $row1['position'];
        $contact_old = $row1['contact'];
        $alt_contact_old = $row1['alt_contact'];
        $created_on_old = $row1['created_on']; 
        $sl_no = $row1['sl_no']; 
    }

    $query_update_data_insert="INSERT INTO `main_ben_project_subject_wish_history` (`name`, `position`, `contact`,`alt_contact`,`created_on`,`m_b_p_s_w_id`,`status`) 
			VALUES ('$name_old', '$position_old', '$contact_old','$alt_contact_old','$created_on_old','$update_id',1)";

  $query_update_data = mysqli_query($con , $query_update_data_insert);

$query="UPDATE `main_ben_project_subject_wish` SET `name`='$name',`position` = '$position',`contact` = '$contact',`alt_contact` = '$alt_contact'
,`created_on` = '$update_on',`status` = 1 WHERE `id`='$update_id'";

$sql = mysqli_query($con , $query);

$query_old_data="UPDATE `main_ben_project_subject_wish_history` SET `update_on` = '$update_on',`status` = 2 
WHERE `m_b_p_s_w_id`='$update_id' AND update_on = '0' AND status = 1";

$sql1 = mysqli_query($con , $query_old_data);

// $query_u_in="INSERT INTO `main_ben_project_subject_wish_history` (`name`, `position`, `contact`,`alt_contact`,`created_on`,`m_b_p_s_w_id`,`status`) 
// 			VALUES ('$name', '$position', '$contact','$alt_contact','$update_on','$update_id',1)";

//   $sql_u_in = mysqli_query($con , $query_u_in);

 

if($sql) {
  $msg="Update Successfully."; 
  
  }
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

<script>
// Form Validation
$(document).ready(function(){
	
$("#updatedata").click(function(){
	
var c_name = $("#fname").val();
var position = $("#position").val();
var contact = $("#contact").val();
var alt_contact = $("#alt_contact").val();

// Checking for Blank Fields.

if(c_name ==''){
$('#fname').css("border","2px solid #ec1313");
alert("Enter the Name");
$('#fname').focus();
return false;
}
else if(position ==''){
$('#position').css("border","2px solid #ec1313");
alert("Enter the Position");
$('#position').focus();
return false;
}
else if(contact ==''){
$('#contact').css("border","2px solid #ec1313");
alert("Enter the Contact Number");
$('#contact').focus();
return false;
}
// else if(alt_contact ==''){
// $('#alt_contact').css("border","2px solid #ec1313");
// alert("Enter the Alt Contact Number");
// $('#alt_contact').focus();
// return false;
// }
// else if(alt_contact.length != 10){
// $('#alt_contact').css("border","2px solid #ec1313");
// alert("Enter the Proper Alt Contact Number");
// $('#alt_contact').focus();
// return false;
// }
else if(alt_contact != ''){
  if( alt_contact.length != 10){
$('#alt_contact').css("border","1px solid #D3D3D3");

$('#alt_contact').css("border","2px solid #ec1313");
alert("Enter Valid Alt Contact Number");
$('#alt_contact').focus();
return false;}else{}
}
else if(contact.length != 10){
$('#contact').css("border","2px solid #ec1313");
alert("Enter the Proper Contact Number");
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
// else if(isNaN(alt_contact)){
// $('#alt_contact').css("border","1px solid #D3D3D3");

// $('#alt_contact').css("border","2px solid #ec1313");
// alert("Enter Right Alt Contact Number");
// $('#alt_contact').focus();
// return false;
// }
else if(alt_contact !=''){
  if(isNaN(alt_contact)){
    $('#alt_contact').css("border","1px solid #D3D3D3");
$('#alt_contact').css("border","2px solid #ec1313");
alert("Enter Right Alternative Contact Number");
$('#alt_contact').focus();
return false;
  }else{

  }

}
else if( contact == alt_contact){
$('#contact').css("border","1px solid #D3D3D3");

$('#contact').css("border","2px solid #ec1313");
alert("Alternative Contact Number And Contact Number Are Same");
$('#contact').focus();
return false;
}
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

                        <h4 class="page-header"> Beneficiary List</h4>
                      
                                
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
                                <span>
                        <?php if($addon_unit == 0){
                                    echo "<button class='btn btn-success btn-xs disabled' style='font-weight: bold;'>ADD Client</button>";
                                }else{?>
                                <span><a href="add_clint_b.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&units=<?php echo $units;?>&unik=<?php echo $unik;?>&state_id=<?php echo $state_id?>&dist_id=<?php echo $dist_id;?>&block_id=<?php echo $block_id;?>&gp_id=<?php echo $gp_id;?>&vill_id=<?php echo $vill_id;?>&habi=<?php echo $habi;?>" 
                                class="btn btn-success btn-xs" style="font-weight: bold;">ADD Beneficiary </a>
								</span>
								<?php }?>
        </span>
						<span style="float:right; padding-right:10px;">
                        <a href="list_ben_off.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;">Back</a>
								</span>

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
                                         
												<th>Sl</th>
                                                <th>Unique Id</th>
												<th>Unit</th>
												<th>Client Name</th> 
												<th>Position</th>
												<th>Contact No</th> 
                                                <th>Alt Contact No</th> 
												<th>Operations</th> 
                                                
											</tr> 


										</thead> 
										

												<tbody id="all_data_show_new">
												<?php

$result = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
`project_id` = $p_id  AND `sub_project_id`=$sub_id AND oder_add_u_id = '$unik' AND state_id='$state_id' AND dist_id='$dist_id' AND block_id='$block_id' AND gp_id='$gp_id'  AND vill_id='$vill_id' AND habi_id='$habi' ORDER BY `id` asc"); 


$i=1; 

while($fetch=mysqli_fetch_object($result))

{	

?>

<tr>

                                        <td><?php echo $i;?></td>
                                        <td><?php echo $fetch->id; ?></td>
                                        <td><?php echo $fetch->sl_no;?></td>
                                       <td><?php echo $fetch->name;?></td>
                                       <td><?php echo $fetch->position;?></td>
                                       <td><?php echo $fetch->contact;?></td>
                                       <td><?php echo $fetch->alt_contact;?></td>
                                       <td>
                                       <a href='beneficiary_view.php?id=<?php echo $fetch->id;?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&units=<?php echo $units;?>&unik=<?php echo $unik;?>' 
                                       style='text-decoration:none' class='btn btn-info btn-xs'><b>View</b></a>
                                       <button style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Edit</button>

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
            	 <!-- EDIT POP UP FORM (Bootstrap MODAL) -->
     <div class="modal fade" id="editmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"> Update Assigned Beneficiary  </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="update_id" id="update_id">

                        <div class="form-group">
                            <label> Name </label>
                            <input type="text"  name="fname" id="fname" class="form-control"
                                placeholder="Enter  Name">
                        </div>

                        <div class="form-group">
                            <label> Position </label>
                            <input type="text" name="position"  id="position" class="form-control"
                                placeholder="Position">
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
                        <button type="submit" id="updatedata" name="updatedata" class="btn btn-primary">Update</button>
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

                $('#update_id').val(data[1]);
                $('#fname').val(data[3]);
                $('#position').val(data[4]);
                $('#contact').val(data[5]);
                $('#alt_contact').val(data[6]);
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