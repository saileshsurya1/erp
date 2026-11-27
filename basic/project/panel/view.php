<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['dailysbmt'])) // Add query
{
	$id = $_GET['id'];
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
	$district = $_POST['district'];
	$bid = $_POST['bid'];
	$gid = $_POST['gid'];
	$vid = $_POST['vid'];
	$habitat = $_POST['habitat'];
	$site_name = $_POST['site_name'];
	$sub_work = $_POST['sub_work'];
	$vendor_name = $_POST['vendor_name'];
	$activity = $_POST['activity'];
	$work_value = $_POST['work_value'];
	// $file_name = $_FILES['site_pic']['name'];
	$remarks = $_POST['remarks'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(10000,1000000);


	$query = "INSERT INTO `prj_dpr_work` (`project_name`,`district`,`bid`,`gid`,`vid`,`habitat`,`site_name`,`sub_work`,`vendor_name`,`activity`,`work_value`,`remarks`, `created_on`, `status`, `unique_id`) VALUES ('$project_name','$district','$bid','$gid','$vid','$habitat','$site_name','$sub_work','$vendor_name','$activity','$work_value','$remarks', '$created_on', '1', '$random')";

	$sql = mysqli_query($con , $query);

	// File upload configuration
	    $targetDir = "sitepic/";
	    $allowTypes = array('jpg','png','jpeg','gif');
	    
	    $statusMsg = $errorMsg = $insertValuesSQL = $errorUpload = $errorUploadType = '';
	    if(!empty(array_filter($_FILES['site_pic']['name']))){
	        foreach($_FILES['site_pic']['name'] as $key=>$val){
	            // File upload path
	            $fileName = basename($_FILES['site_pic']['name'][$key]);
	            $targetFilePath = $targetDir . $fileName;
	            
	            // Check whether file type is valid
	            $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);
	            if(in_array($fileType, $allowTypes)){
	                // Upload file to server
	                if(move_uploaded_file($_FILES["site_pic"]["tmp_name"][$key], $targetFilePath)){
	                    // Image db insert sql
	                    $insertValuesSQL .= "('".$fileName."', NOW()),";
	                }else{
	                    $errorUpload .= $_FILES['site_pic']['name'][$key].', ';
	                }
	            }else{
	                $errorUploadType .= $_FILES['site_pic']['name'][$key].', ';
	            }
	        }
	        
	        if(!empty($insertValuesSQL)){
	            $insertValuesSQL = trim($insertValuesSQL,',');
	            // Insert image file name into database
	            $insert = mysqli_query($con,"INSERT INTO prj_dpr_sitepic (project_name,sub_work,site_pic, created_on,unique_id,status) VALUES ('$project_name','$sub_work','$insertValuesSQL','$created_on','$random','1')");
	            if($insert){
	                $errorUpload = !empty($errorUpload)?'Upload Error: '.$errorUpload:'';
	                $errorUploadType = !empty($errorUploadType)?'File Type Error: '.$errorUploadType:'';
	                $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType;
	                $statusMsg = "Files are uploaded successfully.".$errorMsg;
	            }else{
	                $statusMsg = "Sorry, there was an error uploading your file.";
	            }
	        }
	    }else{
	        $statusMsg = 'Please select a file to upload.';
	    }

	if ($sql) {

		$matname = count($_POST['mname']);
		for($i=0; $i < $matname ; $i++) { 

	        $mname = mysqli_real_escape_string($con, $_POST['mname'][$i]);
	        $mat_qty = mysqli_real_escape_string($con, $_POST['mat_qty'][$i]);

			$new_query = "INSERT INTO `prj_dpr_material` (`mname`, `mat_qty` , `sub_work`, `unique_id`, `status`, `created_on`) VALUES ('$mname', '$mat_qty' , '$sub_work', '$random', '1', '$created_on')"; 

	    	$new_sql = mysqli_query($con, $new_query);
		}

		$fuel_amount = mysqli_real_escape_string($con,$_POST['fuel_amount']);
		$distance_fuel = $_POST['distance_fuel'];
		$distance_from = $_POST['distance_from'];
		$distance_to = $_POST['distance_to'];
		$auto_amount = $_POST['auto_amount'];
		$distance_auto = $_POST['distance_auto'];
		$auto_distance_from = $_POST['auto_distance_from'];
		$auto_distance_to = $_POST['auto_distance_to'];
		$labour_no = $_POST['labour_no'];
		$labour_amount = $_POST['labour_amount'];
		$local_material_details = $_POST['local_material_details'];
		$local_material_qty = $_POST['local_material_qty'];
		$local_material_amt = $_POST['local_material_amt'];
		$other_details = $_POST['other_details'];
		$other_amount = $_POST['other_amount'];

		$queryexp = "INSERT INTO `prj_dpr_expense` (`fuel_amount`,`distance_fuel`,`distance_from`,`distance_to`,`auto_amount`,`distance_auto`,`auto_distance_from`,`auto_distance_to`,`labour_no`,`labour_amount`,`local_material_details`,`local_material_qty`,`local_material_amt`,`other_details`,`other_amount`, `created_on`, `status`, `unique_id`) VALUES ('$fuel_amount','$distance_fuel','$distance_from','$distance_to','$auto_amount','$distance_auto','$auto_distance_from','$auto_distance_to','$labour_no','$labour_amount','$local_material_details','$local_material_qty','$local_material_amt','$other_details','$other_amount', '$created_on', '1', '$random')";

		$sqlexp = mysqli_query($con , $queryexp);
	}

	if ($sql) {
		$msg="Daily Progress Report Added Successfully.";
		// header( "refresh:3;url=view_orders.php" );
	}
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?> : Suryam Group</title>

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
			#page-wrapper{
				margin-left: 0px !important;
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

<script>
		    $(document).ready(function() {
		      $("#project_name").change(function() { 
		        var project_id = $(this).val();
		        // var url = "daily_progress_report.php";
		        //   	window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
        		// 	history.replaceState({},'',url+'?id='+project_id);
		        if(project_id != "") {
		          $.ajax({
		           url:"getdistrict.php", 
		            data:{p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#did").html(resp);
		            }
		          });
		        } else {
		          $("#did").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#project_name").change(function() { 
		        var project_id = $(this).val();
		        if(project_id != "") {
		          $.ajax({
		           url:"getblocknew.php", 
		            data:{p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#bid").html(resp);
		            }
		          });
		        } else {
		          $("#bid").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#project_name").change(function() { 
		        var project_id = $(this).val();
		        if(project_id != "") {
		          $.ajax({
		            url:"getgpanchayatnew.php",
		            data:{p_id:project_id},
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
      $("#project_name").change(function() { 
        var project_id = $(this).val();
        if(project_id != "") {
          $.ajax({
            url:"getvillage.php",
            data:{p_id:project_id},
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
</script>
<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var project_id = $(this).val();
        if(project_id != "") {
          $.ajax({
            url:"gethabitat.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#habitat").html(resp);
            }
          });
        } else {
          $("#habitat").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var project_id = $(this).val();
        if(project_id != "") {
          $.ajax({
            url:"getsite.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#site_name").html(resp);
            }
          });
        } else {
          $("#site_name").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 

        var project_id = $(this).val();
        if(project_id != "") {
          $.ajax({
            url:"getsubwork.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_work").html(resp);
            }
          });
        } else {
          $("#sub_work").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>
<script>
    $(document).ready(function() {
		
		$("#project_name").change(function() { 

        var project_id = $(this).val();
        if(project_id != "") {
          $.ajax({
            url:"getvendor.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vendor_name").html(resp);
            }
          });
        } else {
          $("#vendor_name").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>
<script>
    $(document).ready(function() {

      $("#sub_work").change(function() { 

      	var sub_id = $(this).val();
      	var url = "daily_progress_report.php";

		window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
       	history.replaceState({},'',url+'?id='+sub_id);
       // alert(sub_id);
        if(sub_id != "") {
          $.ajax({
            url:"getmaterial.php",
            data:{s_id:sub_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#material").html(resp);
            }
          });
        } else {
          $("#material").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>


	<?php 
	if(isset($_GET['id']))  {
	    $id = $_GET['id'];                 
	                          
	    $sql_fetchs = mysqli_query($con,"SELECT x.*,y.* FROM `prj_material_info` x , `prj_material` y WHERE x.sub_work = $id AND x.material_name = y.id AND x.status='1'");
	        
	        }
	    ?>
 <script>
	$(document).ready(function() {
    var max_field      = 10; //Maximum input boxes allowed
    var wrap         = $(".fieldGroup"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
			$(wrap).append('<div class="col-lg-12 fieldGroup newappend"><div class="col-lg-2" id="material"><div class="form-group"><label for="mname">Material Name</label><select name="mname[]" id="mname" class="form-control"><option value="">Select Material Name</option><?php while ($row = mysqli_fetch_array($sql_fetchs)) { echo '<option value="' . $row['material_name'] .'">' . $row['material_name'].'</option>';} ?></select></div></div><div class="col-lg-2" id="material"><div class="form-group"><label for="mat_qty">Quantity</label><input type="text" name="mat_qty[]" id="mat_qty" class="form-control"></div></div><div class="col-lg-2 remove"><br><div class="form-group" id="remove"><button id="addrem" class="btn btn-danger remove">Remove</button></div></div></div>');
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}
    });
   
    $(wrap).on("click",".remove", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).parent('.newappend').remove(); y--;
    });
});
</script>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#dailysbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var site_name = $("#site_name").val();
	var sub_work = $("#sub_work").val();
	var vendor_name = $("#vendor_name").val();
	var activity = $("#activity").val();
	var work_value = $("#work_value").val();
	var site_pic = $("#site_pic").val();
	var mname = $("#mname").val();
	var mat_qty = $("#mat_qty").val();
	var remarks = $("#remarks").val();
	

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Project Name");
	$('#project_name').focus();
	return false;
	}
	else if( site_name ==''){
	$('#project_name').css("border","1px solid #D3D3D3");

	$('#site_name').css("border","2px solid #ec1313");
	alert("Select Site Name");
	$('#site_name').focus();
	return false;
	}
	else if( sub_work ==''){
	$('#project_name,#site_name').css("border","1px solid #D3D3D3");

	$('#sub_work').css("border","2px solid #ec1313");
	alert("Select Sub Work");
	$('#sub_work').focus();
	return false;
	}
	else if( vendor_name ==''){
	$('#project_name,#site_name,#sub_work').css("border","1px solid #D3D3D3");

	$('#vendor_name').css("border","2px solid #ec1313");
	alert("Select Vendor Name");
	$('#vendor_name').focus();
	return false;
	}
	else if( activity ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name').css("border","1px solid #D3D3D3");

	$('#activity').css("border","2px solid #ec1313");
	alert("Select Activity");
	$('#activity').focus();
	return false;
	}
	else if( work_value ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name,#activity').css("border","1px solid #D3D3D3");

	$('#work_value').css("border","2px solid #ec1313");
	alert("Enter Value");
	$('#work_value').focus();
	return false;
	}
	else if( site_pic ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name,#activity,#work_value').css("border","1px solid #D3D3D3");

	$('#site_pic').css("border","2px solid #ec1313");
	alert("Select Site Pic");
	$('#site_pic').focus();
	return false;
	}
	else if( mname ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name,#activity,#work_value,#site_pic').css("border","1px solid #D3D3D3");

	$('#mname').css("border","2px solid #ec1313");
	alert("Select Material Name");
	$('#mname').focus();
	return false;
	}
	else if( mat_qty ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name,#activity,#work_value,#site_pic,#mname').css("border","1px solid #D3D3D3");

	$('#mat_qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#mat_qty').focus();
	return false;
	}
	else if( remarks ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name,#activity,#work_value,#site_pic,#mname,#mat_qty').css("border","1px solid #D3D3D3");

	$('#remarks').css("border","2px solid #ec1313");
	alert("Enter Remarks");
	$('#remarks').focus();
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
      $("#dist").change(function() { 
        var district_id = $(this).val();
        if(district_id != "") {
          $.ajax({
            url:"get_blocks.php",
            data:{d_id:district_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#block").html(resp);
            }
          });
        } else {
          $("#block").html("<option value=''>------- Select --------</option>");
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
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the daily report.</span><br>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="view_orders.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span> -->

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
					<legend><h5><b>Work Details</b></h5></legend>
				</fieldset>
				<div class="col-lg-12">
					<div class="col-lg-2">
						<?php
							$sel = "SELECT x.*,y.* from `prj_order` x , `prj_project` y WHERE x.project_name = y.id AND x.status= '1'";
							$res = mysqli_query($con,$sel); 
						?>
						<div class="form-group">
							<label for="project_name">Project Name</label>
							<select name="project_name" id="project_name" class="form-control">
							  	<option value="">Select Project Name</option>
									<?php while ($row = mysqli_fetch_array($res)) { ?>
										<?php echo "<option value='" . $row['id'] ."'>" . $row['pname']."</option>";
									} ?>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="did">
						<div class="form-group">
							<label for="district">District Name</label>
							<select name="district" id="district" class="form-control" readonly>
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="bid">
						<div class="form-group">
							<label for="bid">Block Name</label>
							<select name="bid" id="bid" class="form-control" readonly>
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="gid">
						<div class="form-group">
							<label for="gid">Gram Panchayat Name</label>
							<select name="gid" id="gid" class="form-control" readonly>
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="vid">
						<div class="form-group">
							<label for="vid">Village Name</label>
							<select name="vid" id="vid" class="form-control" readonly>
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="habitat">
						<div class="form-group">
							<label for="habitat">Habitat Name</label>
							
							<input type="text" name="habitat" id="habitat" class="form-control" readonly>
						</div>
					</div>
				</div><br>

				<div class="col-lg-12">
					<div class="col-lg-2" id="site_name_block">
						<div class="form-group">
							<label for="site_name">Site Name</label>
							<select name="site_name" id="site_name" class="form-control">
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="sub_work_block">
						<div class="form-group">
							<label for="sub_work">Sub Work</label>
							<select name="sub_work" id="sub_work" class="form-control">
								<option value="">------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="vendor_name_block">
						<div class="form-group">
							<label for="vendor_name">Vendor Name</label>
							<select name="vendor_name" id="vendor_name" class="form-control">
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="activity">Activity</label>
							<select name="activity" id="activity" class="form-control">
								<option value="">Select</option>
								<option value="Completed">Completed</option>
								<option value="Partial">Partial</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="work_value">Value</label>
							<input type="text" name="work_value" id="work_value" class="form-control" placeholder="Enter Total  Value">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="site_pic">Picture</label>
							<input type="file" name="site_pic[]" id="site_pic" class="form-control-file" multiple>
						</div>
					</div>
					<!-- <div class="col-lg-1"><br>
						<div class="form-group" id="add">
							<button id="addrem" class="btn btn-primary add">Add</button>
						</div>
					</div> -->
				</div>

				<div class="col-lg-12 fieldGroup">
					<fieldset>
						<legend><h5><b>Material Consumption</b></h5></legend>
					</fieldset>
					<div class="col-lg-2" id="material">
						<div class="form-group">
							<label for="mname">Material Name</label>
							<select name="mname[]" id="mname" class="form-control">
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="mat_qty">Quantity</label>
							<input type="text" name="mat_qty[]" id="mat_qty" class="form-control" placeholder="Enter Quantity">
						</div>
					</div>
					<div class="col-lg-2"><br>
						<div class="form-group" id="add">
							<button id="addrem" class="btn btn-primary add">Add</button>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<fieldset>
						<legend><h5><b>Expenses</b></h5></legend>
					</fieldset>
					<h5 style="text-decoration: underline;">Fuel</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="fuel_amount">Amount</label>
							<input type="text" class="form-control" name="fuel_amount" id="fuel_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_fuel">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_fuel" id="distance_fuel" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_from" id="distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_to" id="distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Auto</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="auto_amount">Amount</label>
							<input type="text" class="form-control" name="auto_amount" id="auto_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_auto">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_auto" id="distance_auto" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_from" id="auto_distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_to" id="auto_distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Labour</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_no">Quantity</label>
							<input type="text" class="form-control" name="labour_no" id="labour_no" placeholder="in Nos">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_amount">Amount</label>
							<input type="text" class="form-control" name="labour_amount" id="labour_amount" placeholder="Amount">
						</div>	
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Local Material Purchase</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_details">Details</label>
							<textarea name="local_material_details" id="local_material_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_qty">Quantity</label>
							<input type="text" class="form-control" name="local_material_qty" id="local_material_qty" placeholder="in Nos">
						</div>	
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_amt">Amount</label>
							<input type="text" class="form-control" name="local_material_amt" id="local_material_amt" placeholder="Amount">
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Others</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_details">Details</label>
							<textarea name="other_details" id="other_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_amount">Amount</label>
							<input type="text" class="form-control" name="other_amount" id="other_amount" placeholder="Amount">
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<fieldset>
						<legend><h5><b>Remarks</b></h5></legend>
					</fieldset>
					<div class="col-lg-6">
						<div class="form-group">
							<label for="remarks">Employee Remarks</label>
							<textarea name="remarks" id="remarks" class="form-control" placeholder="Mention your remarks"></textarea>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
				   <input type="submit" name="dailysbmt" id="dailysbmt"
				   value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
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

        <!-- Check both the address same as billing_details -->

		<!-- <script>
           	$(document).ready(function(){
			    //group add limit
			    var maxGroup = 10;
			    
			    //add more fields group
			    $(".add").click(function(){
			        if($('body').find('.fieldGroup').length < maxGroup){
			            var fieldHTML = '<div class="col-lg-12 fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
			            $('body').find('.fieldGroup:last').after(fieldHTML);
			        }else{
			            alert('Maximum '+maxGroup+' groups are allowed.');
			        }
			    });
			    
			    //remove fields group
			    $("body").on("click",".remove",function(){ 
			        $(this).parents(".fieldGroup").remove();
			    });
			});
		</script> -->

        <script>
 $(function() 
 { 
      $( "#datepicker" ).datepicker({
      changeMonth:true,
      changeYear:true,
      yearRange:"-100:+0",
      dateFormat:"dd MM yy"
     });
 });
</script>

<!-- <script>
	$(document).ready(function(){
  $("#addDays").click(function(event){
    event.preventDefault();
  });
});
</script>  -->

    </body>
</html>
