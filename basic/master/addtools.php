<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['mnpwrsbmt'])) // Add query
{
 $tool_name = mysqli_real_escape_string($con,$_POST['toolname']);
 $created_on = date('Y-m-d H:i:s');


$query="INSERT INTO `prj_tool` (`toolname`, `created_on`, `status`) 
                                    VALUES ('$tool_name', '$created_on', '1')";

$sql = mysqli_query($con , $query);
if($sql) { 
$msg="Machine & Tools Name Added Successfully."; 
}
}
?>

<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{
$id = $_GET['id'];
$tool_name = mysqli_real_escape_string($con,$_POST['toolname']);

$up="UPDATE `prj_tool` SET `toolname`='$tool_name' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Machine & Tools Name Updated Successfully."; 
}
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_tool` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Machine & Tools :"; } else { echo "Add Machine & Tools :" ;} ?> : Suryam Group</title>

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
	
$("#mnpwrsbmt").click(function(){
	
var tool_name = $("#toolname").val();

// Checking for Blank Fields.

if(tool_name ==''){
$('#toolname').css("border","2px solid #ec1313");
alert("Enter the Machine & Tools");
$('#toolname').focus();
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Machine & Tools :"; } else { echo "Add Machine & Tools :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngtools.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
    				<div class="col-lg-12">
                        <div class="col-lg-6">				
    				        <div class="form-group">
                                <label for="name">Manpower Name</label>
    					        <input type="text" class="form-control" name="toolname" id="toolname" value="<?php if(isset($_GET['id'])) { echo $row['toolname']; } ?>" placeholder="Machine & Tools Name" autocomplete='off'>
                            </div>
    					</div>
    				
                        <div class="col-lg-6">  
                            <div class="form-group">
                                <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "mnpwrsbmt" ;} ?>" id="mnpwrsbmt"
                                      value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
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
