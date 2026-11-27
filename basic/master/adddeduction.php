<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); 
error_reporting(0);
?>

<?php

if(isset($_POST['prjsbmt'])) // Add query
{
$decut_name    = mysqli_real_escape_string($con,$_POST['dname']);
$subgrpnm = mysqli_real_escape_string($con,$_POST['subgroup']);

$created_on = date('Y-m-d H:i:s');
$created_by  = $_SESSION['ERP_SESS_ID'];



$query="INSERT INTO `prj_bomdeduction_mstr` (`decut_name`, `subgrpnm`, `created_on`,`created_by`,`status`) 
                                    VALUES ('$decut_name', '$subgrpnm', '$created_on','$created_by','1')";
$sql = mysqli_query($con , $query);
if($sql) { 
$msg="Deduction Name Added Successfully."; 
?>
 <script>location.href="mngdeduction.php";</script> 
 <?php
}
}
?>

<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{
$id = $_GET['id'];
$decut_name = mysqli_real_escape_string($con,$_POST['dname']);
$subgrpnm = mysqli_real_escape_string($con,$_POST['subgroup']);

$up="UPDATE `prj_bomdeduction_mstr` SET `decut_name`='$decut_name',`subgrpnm`='$subgrpnm' WHERE `id` = $id";

//echo $up; exit();

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Deduction Name Updated Successfully."; ?>
<script>location.href="mngdeduction.php";</script> 
<?php
}
}

?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_bomdeduction_mstr` where `id`=".$id);
$row = mysqli_fetch_object($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Project :"; } else { echo "Add Project :" ;} ?> : Suryam Group</title>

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
	
$("#prjsbmt").click(function(){
	
var dname = $("#dname").val();

// Checking for Blank Fields.

if(dname ==''){
$('#dname').css("border","2px solid #ec1313");
alert("Enter the Deduction Name");
$('#dname').focus();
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Deduction :"; } else { echo "Add Deduction :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngdeduction.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
				<div class="col-lg-12">
                    <div class="col-lg-6">				
				    <div class="form-group">
                      <label for="pname">Deduction Name</label>
					   <input type="text" class="form-control" name="dname" id="dname" value="<?php if(isset($_GET['id'])) { echo $row->decut_name; } ?>" placeholder="Deduction Name" autocomplete='off'>
                    </div>
					</div>
                    <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="subgroup">Subgroup name </label>
                      <select name="subgroup" id="subgroup" class="form-control">
                        <option value="">Select Subgroup</option>
                        <?php
                            if(isset($_GET['id'])){     
                                echo "<option value='$row->ptype'>$row->ptype</option>";
                            }
                            $getres = mysqli_query($con,"SELECT id,subgrpnm from fin_grouping_subgroup where status='1'");
                            while($get_sub = mysqli_fetch_object($getres))
                            {
                           ?>  
                          <option <?php if($get_sub->id==$row->subgrpnm){ ?> selected="selected" <?php }?> value="<?php echo $get_sub->id;?>"><?=$get_sub->subgrpnm;?></option>
                      <?php } ?>
                      </select>

               
                  </option>
                       
                    </div>
                    </div>
					<div class="col-lg-6">	
                    <div class="form-group">
                      <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"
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
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
