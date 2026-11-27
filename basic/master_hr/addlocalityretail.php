<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['districtsbmt'])) // Add query
{
$sid = $_POST['sid'];
$distid = $_POST['distid'];
$localityname = mysqli_real_escape_string($con,$_POST['localityname']);
$created_on = date('Y-m-d H:i:s');

$query="INSERT INTO `crmretail_locality` (`sid`,`distid`,`localityname`, `created_on`, `status`) 
VALUES ('$sid','$distid', '$localityname','$created_on', '1')";

$sql = mysqli_query($con , $query);
if($sql) { 
$msg="Locality Name Added Successfully."; 
}
}
?>

<?php 
if(isset($_POST['updistrictsbmt'])) // Update query
{
$id = $_GET['id'];
$sid = $_POST['sid'];
$distid = $_POST['distid'];
$localityname = mysqli_real_escape_string($con,$_POST['localityname']);

$up="UPDATE `crmretail_locality` SET `sid`='$sid',`distid`='$distid',`localityname`='$localityname' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Locality Name Updated Successfully."; 
}
}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `crmretail_locality` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Locality :"; } else { echo "Add Locality :" ;} ?> : Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and retailia queries -->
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

    $("#districtsbmt").click(function(){
    
var sid = $("#sid").val();

// Checking for Blank Fields.

if(sid ==''){
$('#sid').css("border","2px solid #ec1313");
alert("Enter the State Name");
$('#sid').focus();
return false;
}
else {
    return true;
}

});
    
$("#districtsbmt").click(function(){
    
var distname = $("#distname").val();

// Checking for Blank Fields.

if(distname ==''){
$('#distname').css("border","2px solid #ec1313");
alert("Enter the Locality Name");
$('#distname').focus();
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;" style="background-color: #00266b;">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Locality :"; } else { echo "Add Locality :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick='javascript:location.href="mnglocalityretail.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                </span>                 
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                <fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>  
                <div class="col-lg-12">
                    <div class="col-lg-4">              
                    <div class="form-group"> 
                         <label for="pname">State Name</label>
                                <select name="sid" class="form-control" id="sid" required>
<?php
if(isset($_GET['id']) && isset($_GET['sid'])) { // Only for Update Purpose

$pnameqry=mysqli_query($con,"SELECT * FROM `crmwtp_state` WHERE `id` = ".$_GET['sid']." and `status`='1'");
$getpname = mysqli_fetch_object($pnameqry);

echo '<option value="'. $getpname->id . '">' . $getpname->sname .'</option>';
}
?>                              <option value="">--Select State--</option>
                                            <?php
                                                $prjqry = "SELECT * FROM `crmwtp_state` where `status`='1' ORDER BY `id`"; 
                                                $fetprjqry=mysqli_query($con,$prjqry); 

                                                while ($getprj = mysqli_fetch_object($fetprjqry))
                                                        { 
                                                      echo '<option value="'. $getprj->id . '">' . $getprj->sname .'</option>';
                                                        }
                                            ?>
                                </select>
                    </div> 
                    </div>
                    <div class="col-lg-4">              
                    <div class="form-group"> 
                         <label for="pname">District Name</label>
                                <select name="distid" class="form-control" id="distid" required>
                                    <?php
                                        if(isset($_GET['id'])) { // Only for Update Purpose

                                        $pnameqry=mysqli_query($con,"SELECT * FROM `crmwtp_district` WHERE `id` = ".$row['distid']." and `status`='1'");
                                        $getpname = mysqli_fetch_object($pnameqry);

                                        echo '<option value="'. $getpname->id . '">' . $getpname->distname .'</option>';
                                        }
                                         if(!isset($_GET['id'])) {?>
                                          <option value="">--Select--</option>
                                   <?php }?>
                                </select>
                    </div> 
                    </div>
                    <div class="col-lg-4">              
                    <div class="form-group">
                      <label for="localityname">Locality Name</label>
                       <input type="text" class="form-control" name="localityname" id="localityname" value="<?php if(isset($_GET['id'])) { echo $row['localityname']; } ?>" placeholder="Locality Name" autocomplete='off'>
                    </div>
                    </div>
                    <div class="col-lg-6">  
                    <div class="form-group">
                    &nbsp; 
                    </div>
                    </div>
                    <div class="col-lg-6">  
                    <div class="form-group">
                      <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updistrictsbmt"; } else { echo "districtsbmt" ;} ?>" id="districtsbmt"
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
<script>
    
    $("#sid").change(function() { 
        var state = $("#sid").val();
        if(state != "") {
          $.ajax({
            url:"check_districts.php",
            data:{s_id:state},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#distid").html(resp);
            }
          });
        } 
    });
</script>