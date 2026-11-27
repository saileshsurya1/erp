<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
$id = $_GET['id'];
$approve_id = $id;
$data_reject = mysqli_query($con,"SELECT name,email,contact,alt_contact,created_on FROM main_add_official_contacts WHERE `id`='$approve_id'");
while($row1=mysqli_fetch_array($data_reject)){
    $name_old = $row1['name'];
    $email_old = $row1['email'];
    $contact_old = $row1['contact'];
    $alt_contact_old = $row1['alt_contact'];
}
?>
<?php
if(isset($_POST['tsksbmt_update'])) // Add query
{
$update_id = $_GET['id'];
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



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Official Contact :"; } else { echo "ADD Official Contact :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
<!-- // Used For Auto Typing Search-->		
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<?php 
	$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
	$efq=mysqli_query($con,$eq); 
?>


 <script>
// Form Validation
$(document).ready(function(){
	
$("#tsksbmt").click(function(){
  var fname = $("#fname").val();	
var email = $("#email").val();
var c_no = $("#c_no").val();
var ac_no = $("#ac_no").val();
var position = $("#position").val();
var level_select = $("#level_select").val();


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
else if( c_no ==''){
$('#c_no').css("border","1px solid #D3D3D3");

$('#c_no').css("border","2px solid #ec1313");
alert("Enter Contact Number");
$('#c_no').focus();
return false;
}
else if(isNaN(c_no)){
$('#c_no').css("border","1px solid #D3D3D3");

$('#c_no').css("border","2px solid #ec1313");
alert("Enter Right Contact Number");
$('#c_no').focus();
return false;
}

else if(c_no.length != 10){
$('#c_no').css("border","1px solid #D3D3D3");

$('#c_no').css("border","2px solid #ec1313");
alert("Enter Valid Contact Number");
$('#c_no').focus();
return false;
}
// else if( ac_no ==''){
// $('#ac_no').css("border","1px solid #D3D3D3");

// $('#ac_no').css("border","2px solid #ec1313");
// alert("Enter Alternative Contact Number");
// $('#ac_no').focus();
// return false;
// }

// else if(ac_no.length != 10){
// $('#ac_no').css("border","1px solid #D3D3D3");

// $('#ac_no').css("border","2px solid #ec1313");
// alert("Enter Valid Contact Number");
// $('#ac_no').focus();
// return false;
// }
else if(ac_no != ''){
  if( ac_no.length != 10){
$('#ac_no').css("border","1px solid #D3D3D3");

$('#ac_no').css("border","2px solid #ec1313");
alert("Enter Valid Alt Contact Number");
$('#ac_no').focus();
return false;}else{}
}
else if(IsEmail(email) == false){
$('#email').css("border","1px solid #D3D3D3");

$('#email').css("border","2px solid #ec1313");
alert("Enter Valid Email ID");
$('#email').focus();
return false;
}
else if( ac_no == c_no){
$('#ac_no,#c_no').css("border","1px solid #D3D3D3");

$('#ac_no').css("border","2px solid #ec1313");
alert("Alternative Contact Number And Contact Number Are Same");
$('#ac_no').focus();
return false;
}
// else if(isNaN(ac_no)){
// $('#c_no').css("border","1px solid #D3D3D3");

// $('#c_no').css("border","2px solid #ec1313");
// alert("Enter Right Alternative Contact Number");
// $('#c_no').focus();
// return false;
// }
else if(ac_no !=''){
  if(isNaN(ac_no)){
    $('#c_no').css("border","1px solid #D3D3D3");
$('#c_no').css("border","2px solid #ec1313");
alert("Enter Right Alternative Contact Number");
$('#c_no').focus();
return false;
  }else{

  }

}
else if( position ==''){
$('#position').css("border","1px solid #D3D3D3");

$('#position').css("border","2px solid #ec1313");
alert("Enter Select position Name.");
$('#position').focus();
return false;
}
else if( level_select ==''){
$('#level_select').css("border","1px solid #D3D3D3");

$('#level_select').css("border","2px solid #ec1313");
alert("Enter Select Level");
$('#level_select').focus();
return false;
}
else {
	return true;
}

});
});

</script>

<script>
// Getting Device Location w.r.t. Device ID/Name
    function change_status(spid) {
		var url = 'fdata.php?spid='+spid;
		//alert(url);
		$.post(url,get_value);
	}
	function get_value(response) {
		//alert(response);
		$("#spid").html('<option value="0">--Select Sub-Project--</option>');
		$("#spid").append(response);
		//$("#spid").html(response);
	}
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Official Contact :"; } else { echo "ADD Official Contact :" ;} ?></h4>
						<!-- <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the Task.</span> -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="ac_view.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				</span>	
				 						
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
        <?php if(isset($msg1)) { echo "<i style=color:red;>".$msg1."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
			
				<fieldset>
                   
				
				<div class="col-lg-12">
        <div class="col-lg-6">
                    <div class="form-group">
                      <label for="sdate">Name</label>
                      <input type="text" name="fname" oninput="this.value = this.value.toUpperCase()" id="fname" placeholder="Name" value="<?php echo $name_old;?>" class="form-control" autocomplete="off">
                    </div>
				  </div>
				  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="sdate">Email ID</label>
                      <input type="email" name="email" id="email" placeholder="Email_ID" value="<?php echo $email_old;?>" class="form-control" autocomplete="off">
                    </div>
				  </div>

				
				</div>
				<div class="col-lg-12">
        <div class="col-lg-6">
					<div class="form-group">
                      <label for="cdate">Contact Number</label>
                      <input type="text" name="contact" id="c_no" placeholder="Contact Number" value="<?php echo $contact_old;?>" class="form-control" autocomplete="off">
                    </div>
				  </div>
				  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="sdate">Alternative Contact Number</label>
                      <input type="text" name="alt_contact" id="ac_no" placeholder="Alternative Contact Number" value="<?php echo $alt_contact_old;?>" class="form-control" autocomplete="off">
                    </div>
				  </div>

			
				</div>

              
			

            
				
          

             

				</fieldset>

				<div class="col-lg-12">
				   <!-- <input type="submit" name="tsksbmt" id="tsksbmt"
				   value="ASSIGN" class="btn btn-success mr-2" style="float:right;"> -->
                   <input type="submit" name="<?php if(isset($_GET['id'])) { echo "tsksbmt_update"; } else { echo "tsksbmt" ;} ?>" id="tsksbmt"
						value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				</div>                   
                    
					</form>
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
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
