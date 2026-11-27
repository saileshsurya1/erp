<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['positionsbmt'])) // Add query
{
    
$lname = $_POST['lname'];
$created_on = date('Y-m-d H:i:s');


$data = mysqli_query($con,"SELECT COUNT(id) AS number FROM main_position_master WHERE position_name = '$lname'");
        while($row=mysqli_fetch_array($data)){
            $number = $row['number'];
           
        }

if($number != 0){
    $msg1="Position Name Already Exist.";  
}else{
     
    $query="INSERT INTO `main_position_master` (`position_name`, `created_on`, `status`) 
VALUES ('$lname', '$created_on', '1')";

$sql = mysqli_query($con , $query);
if($sql) {
$msg="Position Name Added Successfully."; 
header( 'Location: p_view.php?msg ='.$msg );

}
}
    
}
?>

<?php 
if(isset($_POST['positionsbmt_update'])) // Update query
{
$id = $_GET['id'];
$lname = $_POST['lname'];

$data_check = mysqli_query($con,"SELECT COUNT(id) AS number FROM main_position_master WHERE position_name = '$lname'");
        while($row=mysqli_fetch_array($data_check)){
            $number_update = $row['number'];
           
        }

        if($number_update != 0){
            $msg1="Position Name Already Exist.";  
        }else{
$up="UPDATE `main_position_master` SET `position_name`='$lname' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { $msg="Position Name Updated Successfully."; }
header( 'Location: p_view.php?msg ='.$msg );
}
}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `main_position_master` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Position :"; } else { echo "Add Position :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>


<script>
// Form Validation
$(document).ready(function(){
	
$("#locsbmt").click(function(){
	
var lname = $("#lname").val();

// Checking for Blank Fields.

if(lname ==''){
$('#lname').css("border","2px solid #ec1313");
alert("Enter the Positan Name");
$('#lname').focus();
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Position :"; } else { echo "Add Position :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="p_view.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>
                <?php if(isset($msg1)) { echo "<i style=color:red; id='massage_view'>".$msg1."</i>"; } ?>
                

					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
				<div class="col-lg-12">
                    <div class="col-lg-6">				
				    <div class="form-group">
                      <label for="pname">Position Name</label>
					   <input type="text" class="form-control"  oninput="this.value = this.value.toUpperCase()"  name="lname" id="lname" value="<?php if(isset($_GET['id'])) { echo $row['position_name']; } ?>" placeholder="Positon Name" autocomplete='off'>
                    </div>
                    <!-- onkeydown="return /[a-z]/i.test(event.key)" -->
					</div>
					<div class="col-lg-6">	
                    <div class="form-group">
						<input type="submit" name="<?php if(isset($_GET['id'])) { echo "positionsbmt_update"; } else { echo "positionsbmt" ;} ?>" id="locsbmt"
						value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
<!-- msg time manage -->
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


        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
