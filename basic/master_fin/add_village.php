<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['villagesbmt'])) // Add query
{
$sid = $_POST['sid'];
$did = $_POST['did'];
$bid = $_POST['bid'];
$gpid = $_POST['gpid'];
$vname = mysqli_real_escape_string($con,$_POST['vname']);
$created_on = date('Y-m-d H:i:s');

$query="INSERT INTO `main_village` (`sid`, `did`, `bid`, `gpid`, `vname`, `created_on`, `status`) 
VALUES ('$sid', '$did', '$bid', '$gpid', '$vname', '$created_on', '1')";

$sql = mysqli_query($con , $query);
if($sql) { 
$msg="Village Name Added Successfully."; 
}
}
?>

<?php 
if(isset($_POST['upvillagesbmt'])) // Update query
{
$id = $_GET['id'];
$sid = $_POST['sid'];
$did = $_POST['did'];
$bid = $_POST['bid'];
$gpid = $_POST['gpid'];
$vname = mysqli_real_escape_string($con,$_POST['vname']);

$up="UPDATE `main_village` SET `sid`='$sid',`did`='$did',`bid`='$bid',`gpid`='$gpid',`vname`='$vname' WHERE `id`=".$id;

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Village Name Updated Successfully."; 
}
}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `main_village` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Village :"; } else { echo "Add Village :" ;} ?> : Suryam Group</title>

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

<!---
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script> -->
 <script>
// Form Validation
$(document).ready(function(){
    
    $("#villagesbmt").click(function(){
    
    var sid = $("#sid").val();
    var did = $("#did").val();
    var bid = $("#bid").val();
    var gpid = $("#gpid").val();
    var vname = $("#vname").val();

    // Checking for Blank Fields.

    if(sid ==''){
        $('#sid').css("border","2px solid #ec1313");
        alert("Enter the Block Name");
        $('#sid').focus();
        return false;
    }
    else if(did ==''){
        $('#sid').css("border","1px solid #D3D3D3");

        $('#did').css("border","2px solid #ec1313");
        alert("Enter the District Name");
        $('#did').focus();
        return false;
    }
    else if(bid ==''){
        $('#sid, #did').css("border","1px solid #D3D3D3");
        
        $('#bid').css("border","2px solid #ec1313");
        alert("Enter the Block Name");
        $('#bid').focus();
        return false;
    }
    else if(gpid ==''){
        $('#sid, #did, #bid').css("border","1px solid #D3D3D3");
        
        $('#gpid').css("border","2px solid #ec1313");
        alert("Enter the Gram Panchayat Name");
        $('#gpid').focus();
        return false;
    }
    else if(vname ==''){
        $('#sid, #did, #bid, #gpid').css("border","1px solid #D3D3D3");
        
        $('#vname').css("border","2px solid #ec1313");
        alert("Enter the Village Name");
        $('#vname').focus();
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
      $("#sid").change(function() { 
        var state_id = $(this).val();
        if(state_id != "") {
          $.ajax({
            url:"dist.php",
            data:{sid:state_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#did").html(resp);
            }
          });
        } else {
          $("#did").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#did").change(function() { 
        var district_id = $(this).val();
        if(district_id != "") {
          $.ajax({
            url:"blocks.php",
            data:{did:district_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#bid").html(resp);
            }
          });
        } else {
          $("#bid").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#bid").change(function() { 
        var block_id = $(this).val();
        if(block_id != "") {
          $.ajax({
            url:"gps.php",
            data:{bid:block_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#gpid").html(resp);
            }
          });
        } else {
          $("#gpid").html("<option value=''>------- Select --------</option>");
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Village :"; } else { echo "Add Village :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right;">
                    <button onClick='javascript:location.href="mng_village.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                </span>              
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                <fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>  
                <div class="col-lg-12">
                    <div class="col-lg-2">              
                        <div class="form-group"> 
                            <label for="sname">State Name</label>
                            <select name="sid" class="form-control" id="sid" required>
                                <?php
                                    if(isset($_GET['id']) && isset($_GET['sid'])) { // Only for Update Purpose

                                    $snameqry=mysqli_query($con,"SELECT * FROM `main_state` WHERE `id` = ".$_GET['sid']." and `status`='1' ORDER BY `sname` ASC");
                                    $getsname = mysqli_fetch_object($snameqry);

                                    echo '<option value="'. $getsname->id . '">' . $getsname->sname .'</option>';
                                    }
                                ?>      
                                <option value="">--Select State--</option>
                                <?php
                                    $prjqry = "SELECT * FROM `main_state` where `status`='1' ORDER BY `sname` ASC"; 
                                    $fetprjqry=mysqli_query($con,$prjqry); 

                                    while ($getprj = mysqli_fetch_object($fetprjqry))
                                    { 
                                        echo '<option value="'. $getprj->id . '">' . $getprj->sname .'</option>';
                                    }
                                ?>
                            </select>
                        </div> 
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group">
                            <label for="dname">District Name</label>
                            <select name="did" class="form-control" id="did" required>
                                <?php
                                    if(isset($_GET['id']) && isset($_GET['did'])) { // Only for Update Purpose

                                        $snameqry=mysqli_query($con,"SELECT * FROM `main_district` WHERE `id` = ".$_GET['did']." and `status`='1'");
                                        $getsname = mysqli_fetch_object($snameqry);

                                        echo '<option value="'. $getsname->id . '">' . $getsname->dname .'</option>';
                                    }
                                ?>
                                <option>Pick A State First</option>
                            </select>
                        </div> 
                    </div>
                    <div class="col-lg-2">              
                        <div class="form-group"> 
                            <label for="bname">Block Name</label>
                            <select name="bid" class="form-control" id="bid" required>
                                <?php
                                if(isset($_GET['id']) && isset($_GET['bid'])) { // Only for Update Purpose

                                $snameqry=mysqli_query($con,"SELECT * FROM `main_block` WHERE `id` = ".$_GET['bid']." and `status`='1'");
                                $getsname = mysqli_fetch_object($snameqry);

                                echo '<option value="'. $getsname->id . '">' . $getsname->bname .'</option>';
                                }
                                ?>
                                <option>Pick A District First</option>
                            </select>
                        </div> 
                    </div>
                    <div class="col-lg-3">              
                        <div class="form-group">
                            <label for="gpname">Gram Panchayat Name</label>
                            <select name="gpid" class="form-control" id="gpid" required>
                                <?php
                                if(isset($_GET['id']) && isset($_GET['gpid'])) { // Only for Update Purpose

                                $snameqry=mysqli_query($con,"SELECT * FROM `main_gp` WHERE `id` = ".$_GET['gpid']." and `status`='1'");
                                $getsname = mysqli_fetch_object($snameqry);

                                echo '<option value="'. $getsname->id . '">' . $getsname->gpname .'</option>';
                                }
                                ?>
                                <option>Pick Block First</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">              
                    <div class="form-group">
                      <label for="vname">Village Name</label>
                       <input type="text" class="form-control" name="vname" id="vname" value="<?php if(isset($_GET['id'])) { echo $row['vname']; } ?>" placeholder="Village Name" autocomplete='off'>
                    </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                            &nbsp; 
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                          <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upvillagesbmt"; } else { echo "villagesbmt" ;} ?>" id="villagesbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
