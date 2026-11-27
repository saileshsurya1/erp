<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['subprjsbmt'])) // Add query
{
$pid = $_POST['pid'];
$spname = mysqli_real_escape_string($con,$_POST['spname']);
$created_on = date('Y-m-d H:i:s');

$check=mysqli_query($con,"SELECT * from prj_subproject where spname='$spname' and pid='$pid'");
  $checkrows=mysqli_num_rows($check);
   if($checkrows>0) {
    $msg="Sub Project Already Exists....";
   } else {  


$query="INSERT INTO `prj_subproject` (`pid`,`spname`, `created_on`, `status`) 
VALUES ('$pid','$spname', '$created_on', '1')";

$sql = mysqli_query($con , $query);
if($sql) { 
$msg="Sub-Project Name Added Successfully."; 
}
}
}
?>

<?php 
if(isset($_POST['upsubprjsbmt'])) // Update query
{
$id = $_GET['id'];
$pid = $_POST['pid'];
$spname = mysqli_real_escape_string($con,$_POST['spname']);

$up="UPDATE `prj_subproject` SET `pid`='$pid',`spname`='$spname' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Sub-Project Name Updated Successfully."; 
}
}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_subproject` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Sub-Project :"; } else { echo "Add Sub-Project :" ;} ?> : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>


 <script>
// Form Validation
$(document).ready(function(){
	
$("#subprjsbmt").click(function(){
	
var pname = $("#spname").val();

// Checking for Blank Fields.

if(pname ==''){
$('#spname').css("border","2px solid #ec1313");
alert("Enter the Sub-Project Name");
$('#spname').focus();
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

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Sub-Project :"; } else { echo "Add Sub-Project :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngsubproject.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
				<div class="col-lg-12">
                    <div class="col-lg-6">				
				    <div class="form-group"> 
						 <label for="pname">Project Name</label>
								<select name="pid" class="form-control" id="pid" required>
<?php
if(isset($_GET['id']) && isset($_GET['pid'])) { // Only for Update Purpose

$pnameqry=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id` = ".$_GET['pid']." and `status`='1'");
$getpname = mysqli_fetch_object($pnameqry);

echo '<option value="'. $getpname->id . '">' . $getpname->pname .'</option>';
}
?>							    <option value="">--Select Project--</option>
											<?php
												$prjqry = "SELECT * FROM `prj_project` where `status`='1' ORDER BY `id`"; 
												$fetprjqry=mysqli_query($con,$prjqry); 

												while ($getprj = mysqli_fetch_object($fetprjqry))
														{ 
													  echo '<option value="'. $getprj->id . '">' . $getprj->pname .'</option>';
														}
											?>
								</select>
					</div> 
					</div>
					<div class="col-lg-6">				
				    <div class="form-group">
                      <label for="pname">Sub-Project Name</label>
					   <input type="text" class="form-control" name="spname" id="spname" value="<?php if(isset($_GET['id'])) { echo $row['spname']; } ?>" placeholder="Sub-Project Name" autocomplete='off'>
                    </div>
					</div>
					<div class="col-lg-6">	
                    <div class="form-group">
                    &nbsp; 
					</div>
					</div>
					<div class="col-lg-6">	
                    <div class="form-group">
                      <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upsubprjsbmt"; } else { echo "subprjsbmt" ;} ?>" id="subprjsbmt"
						value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				    </div>
					</div>
				</div>
				</fieldset> 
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
