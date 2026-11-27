<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['upsitesbmt'])) // Add query
{

    $delete1 = mysqli_query($con, "DELETE FROM `prj_site_assign` WHERE `project_id` = '$_GET[id]'");
    $delete2 = mysqli_query($con, "DELETE FROM `prj_site_percent` WHERE `project_id` = '$_GET[id]'");

    $id = $_GET['id'];
    $sites = count($_POST['site_name']);
    for ($i=0; $i < $sites ; $i++) { 
       
       
        $site_id = $_POST['s_id'][$i];
    	$site_name = $_POST['site_name'][$i];
        $sub_id = $_POST['sub_id'][$i];
        $site_incharge = $_POST['site_incharge'][$i];
    	$created_on = date('Y-m-d H:i:s');
    	$random = rand(1000,1000000);

    	$ins = "INSERT INTO `prj_site_assign` (`id`,`site_name`, `sub_id`, `project_id`, `site_incharge`, `created_on`, `unique_id`, `status`) VALUES ('$site_id','$site_name', '$sub_id', '$id', '$site_incharge', '$created_on', '$random', '1')";
    	$sql = mysqli_query($con,$ins);

        $newins = "INSERT INTO `prj_site_percent` (`site_name`, `sub_id`, `project_id`, `value`, `created_on`, `status`) VALUES ('$site_name', '$sub_id', '$id', '0', '$created_on', '1')";
        $newsql = mysqli_query($con,$newins);
    }

	if ($sql) {
		$msg="Site Assigned Successfully.";
		header( "refresh:3;url=view_orders.php" );
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Site Assign :"; } else { echo "Site Assign :" ;} ?> Suryam Group</title>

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

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>
<?php
    $id = $_GET['id'];
    $prjqry = "SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y, `prj_project` z WHERE y.id = $id AND y.project_name = z.id AND x.project_id = y.project_name AND x.`status`='1'"; 
    $fetprjqry=mysqli_query($con,$prjqry);
?>

<?php
    $sel = "SELECT * from mstr_emp WHERE status= '1'";
    $res = mysqli_query($con,$sel); 
?>
<script>
    $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".fieldVendor"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initial text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault(); 
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 fieldVendor append"><div class="col-lg-2"><div class="form-group"><label for="site_name">Site Name</label><input type="text" name="site_name[]" id="site_name" class="form-control"></div></div><div class="col-lg-2"><div class="form-group"><label for="sub_id">Sub Work Name</label><select name="sub_id[]" class="form-control" id="sub_id" required><option value="">--Select Sub Work--</option><?php while ($getprj = mysqli_fetch_object($fetprjqry)) { echo '<option value="'.$getprj->id.'">' . $getprj->type_of_work .'</option>';} ?></select></div></div><div class="col-lg-3"><div class="form-group"><label for="site_incharge">Site Incharge</label><select name="site_incharge[]" id="site_incharge" class="form-control"><option value="">Select Site Incharge</option><?php while ($row = mysqli_fetch_object($res)) { echo '<option value="'.$row->id.'">' . $row->fullname .'</option>';} ?></select></div></div><button id="addrem" class="btn btn-danger remove_field">Remove</button></div>'); //add input box
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('.append').remove(); x--;
    });
});
    
</script>

<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#vendorsbmt").click(function(){
		
	var vendor_name = $("#vendor_name").val();
	var vendor_qty = $("#vendor_qty").val();

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( vendor_name ==''){
	$('#vendor_name').css("border","2px solid #ec1313");
	alert("Select Vendor Name");
	$('#vendor_name').focus();
	return false;
	}
	else if( vendor_qty ==''){
	$('#vendor_name').css("border","1px solid #D3D3D3");

	$('#vendor_qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#vendor_qty').focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<!-- <script>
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
      $("#gid").change(function() { 
        var village_id = $(this).val();
        if(village_id != "") {
          $.ajax({
            url:"get_village.php",
            data:{v_id:village_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vid").html(resp);
            }
          });
        } else {
          $("#vid").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script> -->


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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Site Assign :"; } else { echo "Site Assign :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:location.href="view_orders.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">

                <?php 
                            
    if (isset($_GET['id'])) { //COUNT SITE ASSIGN ROWS
        $ide = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT x.*, y.`type_of_work`, y.`id` as tid, z.`fullname`, z.`id` as pid FROM `prj_site_assign` x, `prj_manpower_tow` y, `mstr_emp` z WHERE x.`project_id` = $ide AND x.`sub_id` = y.`id` AND x.`site_incharge` = z.`id` AND x.`status` = '1'");
                                            
                                                
        $cnt_rows = mysqli_num_rows($fetch);

    }

    if (isset($_GET['id'])){for ($i=0; $i<$cnt_rows; $i++) {    

        $fetchall = mysqli_fetch_object($fetch);                        
?>

				<fieldset>
					<div class="col-lg-12 fieldVendor">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="site_name">Site Name</label>
								<input type="text" name="site_name[]" id="site_name" class="form-control" value="<?php echo $fetchall->site_name;  ?>">
							</div>
						</div>
                        <div class="col-lg-2">              
                            <div class="form-group"> 
                                <label for="sub_id">Sub Work Name</label>
                                <select name="sub_id[]" class="form-control" id="sub_id">
                                    <?php echo "<option value='" . $fetchall->tid ."'>" . $fetchall->type_of_work."</option>";
                                    ?>
                                        <option value="">--Select Sub Work--</option>
                                            <?php
                                            $id = $_GET['id'];
                                                $prjqry = "SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y, `prj_project` z WHERE y.id = $id AND y.project_name = z.id AND x.project_id = y.project_name AND x.`status`='1'"; 
                                                $fetprjqry=mysqli_query($con,$prjqry); 

                                                while ($getprj = mysqli_fetch_object($fetprjqry))
                                                        { 
                                                      echo '<option value="'. $getprj->id . '">' . $getprj->type_of_work .'</option>';
                                                        }
                                            ?>
                                </select>
                            </div>
                        </div>
						<!-- <div class="col-lg-2">				
				            <div class="form-group"> 
						        <label for="sname">State Name</label>
								<select name="sid" class="form-control" id="sid" required>
                                    	<option value="">--Select State--</option>
											
								</select>
                            </div>
                        </div>

                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="distname">District Name</label>
                                <select name="did" class="form-control" id="did" required>
                                    <option value="">--Select State First--</option>
                                </select>
                            </div>
                        </div>
					    <div class="col-lg-2">				
				            <div class="form-group">
                                <label for="blockname">Block Name</label>
					            <select name="bid" id="bid" class="form-control" required>
									<option value="">--Select District First--</option>
								</select>
                            </div>
					    </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="gpname">Grama Panchayat Name</label>
                                <select name="gid" id="gid" class="form-control" required>
                                   <option value="">--Select Block First--</option>
								</select>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="villagename">Village Name</label>
                                <select name="vid" id="vid" class="form-control" required>
                                    <option value="">--Select Grama Panchayat First--</option>
                                </select>
                            </div>
                        </div> -->
                        <div class="col-lg-3">
                            <?php
                                $sel = "SELECT * from mstr_emp WHERE status= '1'";
                                $res = mysqli_query($con,$sel); 
                            ?>
                            <div class="form-group">
                                <label for="site_incharge">Site Incharge</label>
                                <select name="site_incharge[]" id="site_incharge" class="form-control">
                                    <?php echo "<option value='" . $fetchall->pid ."'>" . $fetchall->fullname."</option>";
                                    ?>
                                    <option value="">Select Site Incharge</option>
                                    <?php while ($row = mysqli_fetch_array($res)) { ?>
                                        <?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <input type='hidden' value='<?php echo $fetchall->id; ?>' name='s_id[]'>
						
					</div>
				</fieldset>

            <?php } } ?>

            <div class="col-lg-2">
                            <div class="form-group" id="addv"><br>
                                <button id="addrem" class="btn btn-primary addv">Add</button>
                            </div><br>
                        </div>

				<div class="col-lg-12">
				   <input type="submit" name="upsitesbmt" id="upsitesbmt"
				   value="UPDATE" class="btn btn-success mr-2" style="float:right;">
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
