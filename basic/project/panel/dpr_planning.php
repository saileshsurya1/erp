<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['dailysbmt'])) // Add query
{
	$id = $_GET['id'];
	$assign_to = $_POST['assign_to'];
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
	$plng_date = $_POST['plng_date'];
	$pmid = $_POST['pmid'];
	$report = $_SESSION['ERP_SESS_ID'];
	$district = $_POST['district'];
	$bid = $_POST['bid'];
	$gid = $_POST['gid'];
	$vid = $_POST['vid'];
	$habitat = $_POST['habitat'];
	$site_name = $_POST['site_name'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(10000,99999);


	$query = "INSERT INTO `prj_dpr_plan` (`assign_to`,`project_name`, `plng_date`, `pmid`, `report_submit_by`, `district`,`bid`,`gid`,`vid`,`habitat`,`site_name`, `created_on`, `status`, `unique_id`) VALUES ('$assign_to', '$project_name', '$plng_date', '$pmid', '$report', '$district','$bid','$gid','$vid','$habitat','$site_name', '$created_on', '1', '$random')";

	$sql = mysqli_query($con , $query);


	if ($sql) {

		$subw = count($_POST['sub_work']);
		for($i=0; $i < $subw ; $i++) { 

	        $sub_work = $_POST['sub_work'][$i];
			$vendor_name = $_POST['vendor_name'][$i];
			$work_percent = $_POST['work_percent'][$i];
			$work_value = $_POST['work_value'][$i];

			$new_query = "INSERT INTO `prj_dpr_plan_add` (`sub_work`, `vendor_name` , `work_percent`, `work_value`, `unique_id`, `status`, `created_on`) VALUES ('$sub_work', '$vendor_name' , '$work_percent', '$work_value', '$random', '1', '$created_on')"; 

	    	$new_sql = mysqli_query($con, $new_query);
		}

	}

	if ($sql) {
		$msg="DPR Planning Added Successfully.";
		header( "refresh:3;url=view_dpr_planning.php" );
	}
}
?>

<?php 
	
	if (isset($_POST['updailysbmt'])) {
		
		$delete1 = mysqli_query($con, "DELETE FROM `prj_dpr_plan` WHERE `unique_id` = '$_POST[uniid]'");
		$delete2 = mysqli_query($con, "DELETE FROM `prj_dpr_plan_add` WHERE `unique_id` = '$_POST[uniid]'");

		$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
		$plng_date = $_POST['plng_date'];
		$pmid = $_POST['pmid'];
		$report = $_SESSION['ERP_SESS_ID'];
		$district = $_POST['district'];
		$bid = $_POST['bid'];
		$gid = $_POST['gid'];
		$vid = $_POST['vid'];
		$habitat = $_POST['habitat'];
		$site_name = $_POST['site_name'];
		$created_on = date('Y-m-d H:i:s');
		$random = $_POST['uniid'];


		$query = "INSERT INTO `prj_dpr_plan` (`project_name`, `plng_date`, `pmid`, `report_submit_by`, `district`,`bid`,`gid`,`vid`,`habitat`,`site_name`, `created_on`, `status`, `unique_id`) VALUES ('$project_name', '$plng_date', '$pmid', '$report', '$district','$bid','$gid','$vid','$habitat','$site_name', '$created_on', '1', '$random')";

		$sql = mysqli_query($con , $query);


		if ($sql) {

			$subw = count($_POST['sub_work']);
			for($i=0; $i < $subw ; $i++) { 

		        $sub_work = $_POST['sub_work'][$i];
				$vendor_name = $_POST['vendor_name'][$i];
				$work_percent = $_POST['work_percent'][$i];
				$work_value = $_POST['work_value'][$i];

				$new_query = "INSERT INTO `prj_dpr_plan_add` (`sub_work`, `vendor_name` , `work_percent`, `work_value`, `unique_id`, `status`, `created_on`) VALUES ('$sub_work', '$vendor_name' , '$work_percent', '$work_value', '$random', '1', '$created_on')"; 

		    	$new_sql = mysqli_query($con, $new_query);
			}

		}

		if ($sql) {
			$msg="DPR Planning Updated Successfully.";
			header( "refresh:3;url=view_dpr_planning.php" );
		}
	}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['unique_id'])) { echo "Update DPR Planning :"; } else { echo "DPR Planning :" ;} ?> : Suryam Group</title>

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

			.glyphicon{
				line-height: 0 !important;
			}
		</style>
		
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/moment../js/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/../js/bootstrap.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
		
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
		           url:"getdprdis.php", 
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
		        var url = "dpr_planning.php";
		          	window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
        			history.replaceState({},'',url+'?id='+project_id);
		        if(project_id != "") {
		          $.ajax({
		           url:"getpmid.php", 
		            data:{p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#pmid").html(resp);
		            }
		          });
		        } else {
		          $("#pmid").html("<p>NO RECORDS FOUND</p>");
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
            url:"getdprvil.php",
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
            url:"getdprhabitat.php",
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
	// Form Validation
	$(document).ready(function(){
		
	$("#dailysbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var plng_date = $("#plng_date").val();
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
	alert("Select Cost Center");
	$('#project_name').focus();
	return false;
	}
	else if(plng_date == ''){
		$('#project_name').css("border","2px solid #ec1313");
		alert("Select Planning Date");
		$('#plng_date').focus();
		return false;
	}
	else if( site_name ==''){
	$('#project_name,#plng_date').css("border","1px solid #D3D3D3");

	$('#site_name').css("border","2px solid #ec1313");
	alert("Select Site Name");
	$('#site_name').focus();
	return false;
	}
	else if( sub_work ==''){
	$('#project_name,#plng_date,#site_name').css("border","1px solid #D3D3D3");

	$('#sub_work').css("border","2px solid #ec1313");
	alert("Select Sub Work");
	$('#sub_work').focus();
	return false;
	}
	else if( vendor_name ==''){
	$('#project_name,#plng_date,#site_name,#sub_work').css("border","1px solid #D3D3D3");

	$('#vendor_name').css("border","2px solid #ec1313");
	alert("Select Vendor Name");
	$('#vendor_name').focus();
	return false;
	}
	else if( activity ==''){
	$('#project_name,#plng_date,#site_name,#sub_work,#vendor_name').css("border","1px solid #D3D3D3");

	$('#activity').css("border","2px solid #ec1313");
	alert("Select Activity");
	$('#activity').focus();
	return false;
	}
	else if( work_value ==''){
	$('#project_name,#plng_date,#site_name,#sub_work,#vendor_name,#activity').css("border","1px solid #D3D3D3");

	$('#work_value').css("border","2px solid #ec1313");
	alert("Enter Value");
	$('#work_value').focus();
	return false;
	}
	else if( site_pic ==''){
	$('#project_name,#plng_date,#site_name,#sub_work,#vendor_name,#activity,#work_value').css("border","1px solid #D3D3D3");

	$('#site_pic').css("border","2px solid #ec1313");
	alert("Select Site Pic");
	$('#site_pic').focus();
	return false;
	}
	else if( mname ==''){
	$('#project_name,#plng_date,#site_name,#sub_work,#vendor_name,#activity,#work_value,#site_pic').css("border","1px solid #D3D3D3");

	$('#mname').css("border","2px solid #ec1313");
	alert("Select Material Name");
	$('#mname').focus();
	return false;
	}
	else if( mat_qty ==''){
	$('#project_name,#plng_date,#site_name,#sub_work,#vendor_name,#activity,#work_value,#site_pic,#mname').css("border","1px solid #D3D3D3");

	$('#mat_qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#mat_qty').focus();
	return false;
	}
	else if( remarks ==''){
	$('#project_name,#plng_date,#site_name,#sub_work,#vendor_name,#activity,#work_value,#site_pic,#mname,#mat_qty').css("border","1px solid #D3D3D3");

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

<?php 
	
	if(isset($_GET['id'])){
		$pid = $_GET['id'];
		$details = mysqli_query($con, "SELECT x.* FROM `prj_manpower_tow` x, `prj_order` y WHERE y.`project_name` = '$pid' AND x.`project_id` = y.`project_name` AND x.`status` = '1'  ");

		$sql_fetchs = mysqli_query($con,"SELECT x.*, y.vendor_name FROM `prj_vendor_assign` x , `prj_vendor` y, `prj_order` z WHERE z.project_name = $pid AND z.id = x.project_id AND x.vendor_id = y.id AND x.status='1'");
	}
?>

<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".fieldapp"); //Fields wrapper
    var add_button      = $(".add"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-2" id="sub_work_block"><div class="form-group"><label for="sub_work">Sub Work</label><select name="sub_work[]" id="sub_work'+y+'" class="form-control" required><option value="">Select Sub Work</option><?php if(isset($_GET['id'])){ while ($row = mysqli_fetch_object($details)){ echo '<option value="'.$row->id.'">' . $row->type_of_work .'</option>';} } ?></select></div></div><div class="col-lg-2" id="vendor_name_block"><div class="form-group"><label for="vendor_name">Vendor Name</label><select name="vendor_name[]" id="vendor_name'+y+'" class="form-control" required><option value="">Select Vendor</option><?php if(isset($_GET['id'])){ while ($row = mysqli_fetch_object($sql_fetchs)){ echo '<option value="'.$row->id.'">' . $row->vendor_name .'</option>';} } ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="work_value">Value</label><input type="text" name="work_value[]" id="work_value" class="form-control" placeholder="Enter Total  Value" required></div></div><div class="col-lg-2"><div class="form-group"><label for="work_percent">Percent of Work</label><input type="text" name="work_percent[]" id="work_percent" class="form-control" required></div></div><button id="remove_field" class="btn btn-danger btn-xs remove_field" style="margin-top:25px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

		$('#add').on('click',function(){
       // var project_id = $(this).val();
       var z = y-1;
    
       var project_id = $("#project_name").val();
      // alert(project_id);
        if(project_id != "") {
          $.ajax({
            url:"getsubwork.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $('#sub_work'+z).html(resp);
            }
          });
        }
});

		$('#add').on('click',function(){
		var z = y-1;
        var project_id = $("#project_name").val();
        if(project_id != "") {
          $.ajax({
            url:"getvendor.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $('#vendor_name'+z).html(resp);
            }
          });
        }
    });
        y++;
    });
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.append').remove(); x--;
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "DPR Planning :"; } else { echo "DPR Planning :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the DPR planning.</span><br>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:location.href="view_dpr_planning.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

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
							$sel = "SELECT x.*,y.pname from `prj_order` x, `prj_project` y WHERE x.project_name = y.id AND  x.status= '1'";
							$res = mysqli_query($con,$sel); 
						?>
						<div class="form-group">
							<label for="project_name">Cost Center</label>
							<select name="project_name" id="project_name" class="form-control">

								<?php
									if(isset($_GET['unique_id'])) { // Only for Update Purpose
										$idp = $_GET['unique_id'];
$unitprj=mysqli_query($con,"SELECT x.*,y.pname,z.distname,z.id as did, a.blockname, a.id as bid, b.gpname, b.id as gid, c.villagename, c.id as vid, d.site_name, d.id as stid FROM `prj_dpr_plan` x, `prj_project` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_site_assign` d WHERE x.`id` = $idp AND x.`project_name` = y.`id` AND x.`district` = z.`id` AND x.`bid` = a.`id` AND x.`gid`= b.`id` AND x.`vid` = c.`id` AND x.`site_name` = d.`id` AND x.`status`='1' ORDER BY `pname` ASC");
										$getunitprj = mysqli_fetch_object($unitprj);

										echo '<option value="'. $getunitprj->project_name . '">' . $getunitprj->pname .'</option>';
									}
									?>

							  	<option value="">Select Cost Center</option>
									<?php while ($row = mysqli_fetch_array($res)) { 
										 echo "<option value='" . $row['project_name'] ."'>" . $row['pname']."</option>";
									} ?>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group"> 
							<label for="plng_date">Planning Date</label>
							<div class='input-group date' id='datetimepicker1'>
								<input type="text" class="form-control" name="plng_date" id="plng_date" required value="<?php if(isset($_GET['unique_id'])){ echo $getunitprj->plng_date; } ?>">
								<span class="input-group-addon">
	                          		<span class="glyphicon glyphicon-calendar"></span>
	                        	</span>
                    		</div>
						</div>
					</div>
					<div class="col-lg-2" id="did">
						<div class="form-group">
							<label for="district">District Name</label>
							<select name="district" id="district" class="form-control" readonly>

								<?php
									if(isset($_GET['unique_id'])){
										echo '<option value="'. $getunitprj->did . '">' . $getunitprj->distname .'</option>';
									}
								?>
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="bid">
						<div class="form-group">
							<label for="bid">Block Name</label>
							<select name="bid" id="bid" class="form-control" readonly>

								<?php
									if(isset($_GET['unique_id'])){
										echo '<option value="'. $getunitprj->bid . '">' . $getunitprj->blockname .'</option>';
									}
								?>
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="gid">
						<div class="form-group">
							<label for="gid">Gram Panchayat</label>
							<select name="gid" id="gid" class="form-control" readonly>

								<?php
									if(isset($_GET['unique_id'])){
										echo '<option value="'. $getunitprj->gid . '">' . $getunitprj->gpname .'</option>';
									}
								?>
								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="vid">
						<div class="form-group">
							<label for="vid">Village Name</label>
							<select name="vid" id="vid" class="form-control" readonly>

								<?php
									if(isset($_GET['unique_id'])){
										echo '<option value="'. $getunitprj->vid . '">' . $getunitprj->villagename .'</option>';
									}
								?>
								<option value="">--------</option>
							</select>
						</div>
					</div>
				</div><br>

				<div class="col-lg-12">
					<div class="col-lg-2" id="habitat">
						<div class="form-group">
							<label for="habitat">Habitat Name</label>
							
							<input type="text" name="habitat" id="habitat" class="form-control" readonly value="<?php if(isset($_GET['unique_id'])){echo $getunitprj->habitat; } ?>">
						</div>
					</div>

					<div class="col-lg-2" id="site_name_block">
						<div class="form-group">
							<label for="site_name">Site Name</label>
							<select name="site_name" id="site_name" class="form-control">

								<?php
									if(isset($_GET['unique_id'])){
										echo '<option value="'. $getunitprj->stid . '">' . $getunitprj->site_name .'</option>';
									}
								?>
								<option value="">--------</option>
								<?php 
									if(isset($_GET['unique_id'])){
										$plid = $_GET['unique_id'];
										$fetsite = mysqli_query($con, "SELECT z.* FROM `prj_dpr_plan` x, `prj_order` y, `prj_site_assign` z WHERE x.`id` = $plid AND x.`project_name` = y.`project_name` AND y.`id` = z.`project_id` AND x.`status` = '1'");
										
									}
								?>
								<?php
									if(isset($_GET['unique_id'])){
										while($fetchnew = mysqli_fetch_object($fetsite)){
										echo '<option value="'. $fetchnew->id . '">' . $fetchnew->site_name .'</option>'; 
									} }
								?>
							</select>
						</div>
					</div>

					<div class="col-lg-2" id="pmid">
						<?php 
							if (isset($_GET['unique_id'])) { 

								$vid = $_GET['unique_id'];	
								$pmview = mysqli_query($con, "SELECT `pmid` FROM `prj_dpr_plan` WHERE `id` = $vid");
								$fetchs = mysqli_fetch_object($pmview);
						?>
								
								<input type="hidden" name="pmid" id="pmid" class="form-control" value="<?php echo $fetchs->pmid; ?>">
							<?php }
						?>
					</div>
				</div>

				<div class="fieldapp">
					<?php if(!isset($_GET['unique_id'])){ ?>
					<div class="col-lg-12">
						<div class="col-lg-2" id="sub_work_block">
							<div class="form-group">
								<label for="sub_work">Sub Work</label>
								<select name="sub_work[]" id="sub_work" class="form-control">
									<option value="">------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2" id="vendor_name_block">
							<div class="form-group">
								<label for="vendor_name">Vendor Name</label>
								<select name="vendor_name[]" id="vendor_name" class="form-control">
									<option value="">--------</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_value">Value</label>
								<input type="text" name="work_value[]" id="work_value" class="form-control" placeholder="Enter Total  Value">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="work_percent">Percent of Work</label>
								<input type="text" name="work_percent[]" id="work_percent" class="form-control">
							</div>
						</div>
						<div class="col-lg-2" style="margin-top: 25px;">
							<div class="form-group" id="add">
								<button id="addrem" class="btn btn-xs btn-primary add">+</button>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<?php
									$sel = "SELECT * from mstr_emp WHERE status= '1'";
									$res = mysqli_query($con,$sel); 
								?>
								<label for="assign_to">Assigned To</label>
								<select name="assign_to" id="assign_to" class="form-control" style="border: 2px solid black;">
									<option value="">Select Employee</option>
									<?php while ($row = mysqli_fetch_object($res)) { ?>
										<?php echo "<option value='" . $row->id ."'>" . $row->fullname."</option>";
									} ?>
								</select>
							</div>
						</div>
					</div>
					<?php } ?>

					<?php if(isset($_GET['unique_id'])){ ?>

					<div class="col-lg-2" style="margin-top: 25px;">
							<div class="form-group" id="add">
								<button id="addrem" class="btn btn-xs btn-primary add">+</button>
							</div>
					</div> 

					<?php	

						$plan_id = $_GET['unique_id'];

						$plan_add = mysqli_query($con, "SELECT x.*, z.`type_of_work`, z.`id` as subid, a.`vendor_name`, a.`id` as vid FROM `prj_dpr_plan_add` x, `prj_dpr_plan` y, `prj_manpower_tow` z, `prj_vendor` a WHERE y.`id` = $plan_id AND x.`unique_id` = y.`unique_id` AND x.`sub_work` = z.`id` AND x.`vendor_name` = a.`id` AND x.`status` = '1' ");
						$m = 1;
						$cntplan = mysqli_num_rows($plan_add);
					}

					if (isset($_GET['unique_id'])){for ($i=0; $i<$cntplan; $i++) {

						$fetchplan = mysqli_fetch_object($plan_add);
					?>
						<div class="col-lg-12 append">
							<input type="hidden" name="uniid" id="uniid" value="<?php echo $fetchplan-> unique_id;  ?>">
							<div class="col-lg-2" id="sub_work_block">
								<div class="form-group">
									<label for="sub_work">Sub Work</label>
									<select name="sub_work[]" id="sub_work" class="form-control">
										<?php
											if(isset($_GET['unique_id'])){
												echo '<option value="'. $fetchplan->subid . '">' . $fetchplan->type_of_work .'</option>';
											}
										?>
										<option value="">------</option>
										<?php 
										if(isset($_GET['unique_id'])){
											$plnid = $_GET['unique_id'];
											$fetsitem = mysqli_query($con, "SELECT z.* FROM `prj_dpr_plan` x, `prj_order` y, `prj_manpower_tow` z, `prj_dpr_plan_add` a WHERE x.`id` = $plnid AND x.`unique_id` = a.`unique_id` AND x.`project_name` = y.`project_name` AND x.`project_name` = z.`project_id` AND a.`status` = '1'");
											
										}
									?>
									<?php
										if(isset($_GET['unique_id'])){
											while($fetchnewm = mysqli_fetch_object($fetsitem)){
											echo '<option value="'. $fetchnewm->id . '">' . $fetchnewm->type_of_work .'</option>'; 
										} }
									?>
									</select>
								</div>
							</div>
							<div class="col-lg-2" id="vendor_name_block">
								<div class="form-group">
									<label for="vendor_name">Vendor Name</label>
									<select name="vendor_name[]" id="vendor_name" class="form-control">
										<?php
											if(isset($_GET['unique_id'])){
												echo '<option value="'. $fetchplan->vid . '">' . $fetchplan->vendor_name .'</option>';
											}
										?>
										<option value="">--------</option>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="work_value">Value</label>
									<input type="text" name="work_value[]" id="work_value" class="form-control" placeholder="Enter Total  Value" value="<?php echo $fetchplan->work_value; ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="work_percent">Percent of Work</label>
									<input type="text" name="work_percent[]" id="work_percent" class="form-control" value="<?php echo $fetchplan->work_percent; ?>">
								</div>
							</div>
							<!-- <div class="col-lg-2" style="margin-top: 25px;">
								<div class="form-group" id="add"> -->
								<?php if($m>1) {?>
									<button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button>
								<?php } ?>
								<!-- </div>
							</div> -->
						</div>
					<?php $m++; } } ?>
				</div>

				<div class="col-lg-12" style="margin-top: 30px;">
				   <input type="submit" name="<?php if(isset($_GET['unique_id'])){echo "updailysbmt";} else{echo "dailysbmt";}?>" id="dailysbmt"
				   value="<?php if(isset($_GET['unique_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float:right;">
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
