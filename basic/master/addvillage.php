<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php


if(isset($_POST['villagesbmt'])) // Add query
{
$sid = $_POST['sid'];
$did = $_POST['did'];
$bid = $_POST['bid'];
$gid = $_POST['gid'];
$created_on = date('Y-m-d H:i:s');

$vilage = count($_POST['villagename']);
for($i=0;$i<$vilage;$i++){
    $villagename = mysqli_real_escape_string($con,$_POST['villagename'][$i]);

    $query="INSERT INTO `prj_village` (`sid`,`did`, `bid` , `gid` ,`villagename`, `created_on`, `status`) 
            VALUES ('$sid', '$did', '$bid' , '$gid' ,'$villagename', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
}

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
$gid = $_POST['gid'];

$villagenameup = count($_POST['villagename']);
for($i=0; $i < $villagenameup ; $i++) { 
    $villagename = mysqli_real_escape_string($con,$_POST['villagename'][$i]);
}

$up="UPDATE `prj_village` SET `sid`='$sid', `did`='$did' , `bid`='$bid' , `gid`='$gid' ,`villagename`='$villagename' WHERE `id`=".$id;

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
$fetch = mysqli_query($con,"SELECT * FROM `prj_village` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Village Details :"; } else { echo "Add Village :" ;} ?> : Suryam Group</title>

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
		
		<link rel="shortcut icon" href="images/favicon.png" />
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
    	
    $("#villagesbmt").click(function(){
    	
    var villagename = $("#villagename").val();

    // Checking for Blank Fields.

    if(villagename ==''){
    $('#villagename').css("border","2px solid #ec1313");
    alert("Enter the Village Name");
    $('#villagename').focus();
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
            url:"get_districts.php",
            data:{s_id:state_id},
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
            url:"get_blocks.php",
            data:{d_id:district_id},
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
        var gp_id = $(this).val();
        if(gp_id != "") {
          $.ajax({
            url:"get_gpanchayat.php",
            data:{g_id:gp_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#gid").html(resp);
            }
          });
        } else {
          $("#gid").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".add_village"); //Fields wrapper
    var add_button      = $(".add"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 appendvil"><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="villagename[]" id="villagename" value="<?php if(isset($_GET['id'])) { echo $row['villagename']; } ?>" placeholder="Village Name" autocomplete="off"></div></div><button id="remove_field" class="btn btn-danger btn-xs remove_field" style="margin-top:2px;">X</button></div>'); //add input box
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }
    });
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('.appendvil').remove(); x--;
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Village :"; } else { echo "Add Village :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngvillage.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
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

                                    $pnameqry=mysqli_query($con,"SELECT * FROM `prj_state` WHERE `id` = ".$_GET['sid']." and `status`='1'");
                                    $getpname = mysqli_fetch_object($pnameqry);

                                    echo '<option value="'. $getpname->id . '">' . $getpname->sname .'</option>';
                                    }
                                    ?>							    <option value="">--Select State--</option>
											<?php
												$prjqry = "SELECT * FROM `prj_state` where `status`='1' ORDER BY `id`"; 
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
                                <label for="distname">District Name</label>
                                <select name="did" class="form-control" id="did" required>
                                    <?php
                                    if(isset($_GET['id']) && isset($_GET['did'])) { // Only for Update Purpose
                                    $dname = $_GET['did'];
                                    $pnameqry=mysqli_query($con,"SELECT * FROM `prj_district` WHERE `id` = $dname and `status`='1'");
                                    $getpname = mysqli_fetch_object($pnameqry);

                                    echo '<option value="'. $getpname->id . '">' . $getpname->distname .'</option>';
                                    }
                                    ?>
                                                               
                                    
                                        
                                </select>
                            </div>
                        </div>
					    <div class="col-lg-3">				
				            <div class="form-group">
                                <label for="blockname">Block Name</label>
					            <select name="bid" id="bid" class="form-control" required>

                                    <?php
                                    if(isset($_GET['id']) && isset($_GET['bid'])) { // Only for Update Purpose

                                    $pnameqry=mysqli_query($con,"SELECT * FROM `prj_block` WHERE `id` = ".$_GET['bid']." and `status`='1'");
                                    $getpname = mysqli_fetch_object($pnameqry);

                                    echo '<option value="'. $getpname->id . '">' . $getpname->blockname .'</option>';
                                    }
                                    ?>
                                    <option value="">--Select District First--</option>

                                              
                                </select>
                            </div>
					    </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="gpname">Grama Panchayat Name</label>
                                <select name="gid" id="gid" class="form-control" required>

                                    <?php
                                    if(isset($_GET['id']) && isset($_GET['gid'])) { // Only for Update Purpose

                                    $pnameqry=mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE `id` = ".$_GET['gid']." and `status`='1'");
                                    $getpname = mysqli_fetch_object($pnameqry);

                                    echo '<option value="'. $getpname->id . '">' . $getpname->gpname .'</option>';
                                    }
                                    ?>
                                    <option value="">--Select Block First--</option>

                                    
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="add_village">
                        <div class="col-lg-12">
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="villagename">Village Name</label>
                                    <input type="text" class="form-control" name="villagename[]" id="villagename" value="<?php if(isset($_GET['id'])) { echo $row['villagename']; } ?>" placeholder="Village Name" autocomplete='off'>
                                </div>
                            </div>
                            <div class="col-lg-2" style="margin-top: 25px;">
                                <div class="form-group" id="add">
                                    <button id="addrem" class="btn btn-xs btn-primary add">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="col-lg-6">	
                    <div class="form-group">
                    &nbsp; 
					</div>
					</div>
					<div class="col-lg-6">	
                    <div class="form-group">
                      <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upvillagesbmt"; } else { echo "villagesbmt" ;} ?>" id="villagesbmt"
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
