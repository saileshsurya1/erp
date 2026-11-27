<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['prjsbmt'])) // Add query
{

 $material_name = mysqli_real_escape_string($con,$_POST['material_name']);
 $uom = mysqli_real_escape_string($con,$_POST['uom']);
 $lpp = mysqli_real_escape_string($con,$_POST['lpp']);
 $lpd = mysqli_real_escape_string($con,$_POST['lpd']);
 $lpv = mysqli_real_escape_string($con,$_POST['lpv']);
 $created_on = date('Y-m-d H:i:s');

$query="INSERT INTO `main_material` (`material_name`, `uom`, `lpp`, `lpd`, `lpv`, `created_on`, `status`) VALUES ('$material_name', '$uom', '$lpp', '$lpd', '$lpv', '$created_on', '1')";

$sql = mysqli_query($con , $query);

if($sql) { 
$msg="Material Name Added Successfully."; 
}
}
?>


<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{
$id = $_GET['id'];
$material_name = mysqli_real_escape_string($con,$_POST['material_name']);

$up="UPDATE `main_material` SET `material_name`='$material_name' WHERE `id`=".$id;
$upsql = mysqli_query($con , $up);

if($upsql) { 
$msg="Material Name Updated Successfully."; 
}
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `main_material` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Material Name :"; } else { echo "Add Material Name :" ;} ?> : Suryam Group</title>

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

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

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

	

var material_name = $("#material_name").val();



// Checking for Blank Fields.



if(material_name ==''){

$('#material_name').css("border","2px solid #ec1313");

alert("Enter the Material Name");

$('#material_name').focus();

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

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #1d4575;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>



            <div id="page-wrapper">

				 <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Material Name :"; } else { echo "Add Material Name :" ;} ?></h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->  

				<span style="float:right;">

					<button onClick='javascript:location.href="mng_material.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

				</span>					

				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

					<form name="form" method="post" class="forms-sample">

				<fieldset>

                    <legend><h5><b>&nbsp;</b></h5></legend>	 

    				<div class="col-lg-12">

                        <div class="col-lg-6">				

    				        <div class="form-group">

                                <label for="material_name">Material Name</label>

    					        <input type="text" class="form-control" name="material_name" id="material_name" value="<?php if(isset($_GET['id'])) { echo $row['material_name']; } ?>" placeholder="Material Name" autocomplete='off'>

                            </div>

    					</div>

                        <div class="col-lg-6">              

                            <div class="form-group">

                                <label for="uom">Unit Of Measurement</label>

                                <select name="uom" id="uom" class="form-control">

                                    <?php

if(isset($_GET['id'])) { // Only for Update Purpose



$unit=mysqli_query($con,"SELECT * FROM `main_material` WHERE `id` = ".$_GET['id']." and `status`='1'");

$getunit = mysqli_fetch_object($unit);



echo '<option value="'. $getunit->id . '">' . $getunit->uom .'</option>';

}

?>

                                    <option value="">Select Unit</option>

                                    <option value="KG">KG</option>

                                    <option value="Nos">Nos</option>

                                    <option value="Mtr">Mtr</option>

                                    <option value="Ltr">Ltr</option>

                                </select>

                            </div>

                        </div>

                    </div>



                    <div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="lpp">Last Purchased Price</label>

                                <input type="text" class="form-control" name="lpp" id="lpp" value="<?php if(isset($_GET['id'])) { echo $row['lpp']; } ?>" placeholder="Last Purchased Price" autocomplete='off'>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="lpd">Last Purchased Date</label>

                                <input type="date" class="form-control" name="lpd" id="lpd" value="<?php if(isset($_GET['id'])) { echo $row['lpd']; } ?>" placeholder="Last Purchased Date" autocomplete='off'>

                            </div>

                        </div>

                    </div>

    				<div class="col-lg-12">

                        <div class="col-lg-6">

                            <div class="form-group">

                                <label for="lpv">Last Purchased Vendor</label>

                                <input type="text" class="form-control" name="lpv" id="lpv" value="<?php if(isset($_GET['id'])) { echo $row['lpv']; } ?>" placeholder="Last Purchased Vendor" autocomplete='off'>

                            </div>

                        </div>

                        <div class="col-lg-6">  

                            <div class="form-group">

                                <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"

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

