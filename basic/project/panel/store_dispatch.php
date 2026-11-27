<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['vendorsbmt'])) // Add query
{
	$pr_id = $_POST['pr_id'];
	$sp_id = $_POST['sp_id'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(100000,999999);
	$created_by = $_SESSION['ERP_SESS_ID'];

	$ins_qry = mysqli_query($con,"INSERT INTO `prj_store_site_dsptch_main` (`unique_id`,`pr_id`,`sp_id`,`created_on`,`created_by`,`status`) VALUES ('$random','$pr_id','$sp_id','$created_on','$created_by','1') ");

	if($ins_qry){
		$site_nam = count($_POST['site_name']);

		for ($i=0; $i <$site_nam ; $i++) { 
			$site_name = $_POST['site_name'][$i];
			$bm = $_POST['bm'][$i];
			$matid = $_POST['matid'][$i];
			$no_site = $_POST['no_site'][$i];
			$mtrl_reqd_site = $_POST['mtrl_reqd_site'][$i];
			$mtrl_trns_site = $_POST['mtrl_trns_site'][$i];
			$mat_qty = $_POST['mat_qty'][$i];
			$dsptch_loc = $_POST['dsptch_loc'][$i];
			$mtrl_rcvd = $_POST['mtrl_rcvd'][$i];
			$mtrl_used = $_POST['mtrl_used'][$i];
			$pndng_mtrl = $_POST['pndng_mtrl'][$i];
			
			$query = "INSERT INTO `prj_store_site_dsptch` (`site_name`, `bm`, `matid`, `no_site`, `mtrl_reqd_site`, `mtrl_trns_site`, `mat_qty`, `dsptch_loc`, `mtrl_rcvd`, `mtrl_used`, `pndng_mtrl`, `unique_id`, `created_on`, `status`) VALUES ('$site_name', '$bm', '$matid', '$no_site', '$mtrl_reqd_site', '$mtrl_trns_site', '$mat_qty', '$dsptch_loc' , '$mtrl_rcvd' , '$mtrl_used', '$pndng_mtrl', '$random' ,'$created_on', '1')";

			$sql = mysqli_query($con , $query);
		}
	}


	if ($ins_qry) {
		$msg="Dispatched Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>

<?php

if(isset($_POST['upvendorsbmt'])) // Add query
{

	$unique_id = $_POST['unique_id'];
	$created_on = date('Y-m-d H:i:s');
	$pr_id = $_POST['pr_id'];
	$sp_id = $_POST['sp_id'];
	$idnew = $_GET['id'];
	$created_by = $_SESSION['ERP_SESS_ID'];

	$query = mysqli_query($con,"UPDATE `prj_store_site_dsptch_main` SET `pr_id`='$pr_id', `sp_id`='$sp_id', `unique_id`='$unique_id', `created_on`='$created_on', `created_by`='$created_by', `status`='1' WHERE id=$idnew");

	if($query){

		$delete1 = mysqli_query($con, "DELETE FROM `prj_store_site_dsptch` WHERE `unique_id` = $unique_id");

		$site_nam = count($_POST['site_name']);

			for ($i=0; $i <$site_nam ; $i++) { 
				$site_name = $_POST['site_name'][$i];
				$bm = $_POST['bm'][$i];
				$matid = $_POST['matid'][$i];
				$no_site = $_POST['no_site'][$i];
				$mtrl_reqd_site = $_POST['mtrl_reqd_site'][$i];
				$mtrl_trns_site = $_POST['mtrl_trns_site'][$i];
				$mat_qty = $_POST['mat_qty'][$i];
				$dsptch_loc = $_POST['dsptch_loc'][$i];
				$mtrl_rcvd = $_POST['mtrl_rcvd'][$i];
				$mtrl_used = $_POST['mtrl_used'][$i];
				$pndng_mtrl = $_POST['pndng_mtrl'][$i];
				
				$query = "INSERT INTO `prj_store_site_dsptch` (`site_name`, `bm`, `matid`, `no_site`, `mtrl_reqd_site`, `mtrl_trns_site`, `mat_qty`, `dsptch_loc`, `mtrl_rcvd`, `mtrl_used`, `pndng_mtrl`, `unique_id`, `created_on`, `status`) VALUES ('$site_name', '$bm', '$matid', '$no_site', '$mtrl_reqd_site', '$mtrl_trns_site', '$mat_qty', '$dsptch_loc' , '$mtrl_rcvd' , '$mtrl_used', '$pndng_mtrl', '$unique_id' ,'$created_on', '1')";

				$sql = mysqli_query($con , $query);
			}
	}


	if ($query) {
		$msg="Updated Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Store to Site Dispatch :"; } else { echo "Store to Site Dispatch :" ;} ?>  Suryam Group</title>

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

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<script>
		    $(document).ready(function() {
		      $("#pr_id").change(function() { 
		        var prjid = $(this).val();
		        if(prjid != "") {
		          $.ajax({
		           	url:"getsp.php", 
		            data:{prid:prjid},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#sp_id").html(resp);
		            }
		          });
		        }
		      });
		    });
		  
</script>

<script>
		    $(document).ready(function() {
		      $("#pr_id").change(function() { 
		        var prjid = $(this).val();
		        if(prjid != "") {
		          $.ajax({
		           	url:"getbm.php", 
		            data:{prid:prjid},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#bm").html(resp);
		            }
		          });
		        }
		      });
		    });
		  
</script>

<?php
	$mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
	$ftchmat = mysqli_query($con,$mat); 
?>

<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".fieldVendor"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment

           $(wrapper).append('<div class="col-lg-12 append" style="border: 4px groove black;padding: 20px;margin-bottom: 15px;"><div class="col-lg-2"><div class="form-group"><label for="site_name">Site Name/ Ward No</label><input type="text" name="site_name[]" id="site_name" class="form-control" placeholder="Enter Site Name"></div></div><div class="col-lg-2"><div class="form-group"><label for="bm">Billing Milestone</label><select name="bm[]" id="bm'+y+'" class="form-control"><option value="">------------------</option></select></div></div><div class="col-lg-2"> <div class="form-group"> <label for="matid">Material Name</label><select name="matid[]" id="matid'+y+'" class="form-control"> <option value="">Select Material</option> <?php while ($row = mysqli_fetch_object($ftchmat)){ echo '<option value="'.$row->id.'">' . $row->material_name .'</option>';} ?> </select> </div></div><div class="col-lg-2"><div class="form-group"><label for="no_site">No of Site</label><input type="text" name="no_site[]" id="no_site" class="form-control" placeholder="Enter No of Sites"></div></div><div class="col-lg-2"><div class="form-group"><label for="mtrl_reqd_site">Material Reqd. at Site</label><input type="text" name="mtrl_reqd_site[]" id="mtrl_reqd_site" class="form-control" placeholder="Enter Quantity"></div></div><div class="col-lg-2"><div class="form-group"><label for="mtrl_trns_site">Material Transferred</label><input type="text" name="mtrl_trns_site[]" id="mtrl_trns_site" class="form-control" placeholder="Enter Quantity"></div></div><br><br><br><br><br><br><div class="col-lg-2"><div class="form-group"><label for="mat_qty">Quantity Dispatched</label><input type="text" name="mat_qty[]" id="mat_qty" class="form-control" placeholder="Enter Quantity"></div></div><div class="col-lg-2"><div class="form-group"><label for="dsptch_loc">Dispatched Location</label><input type="text" name="dsptch_loc[]" id="dsptch_loc" class="form-control" placeholder="Enter Location"></div></div><div class="col-lg-2"><div class="form-group"><label for="mtrl_rcvd">Material Rcvd at Site</label><input type="text" name="mtrl_rcvd[]" id="mtrl_rcvd" class="form-control" placeholder="Enter Quantity"></div></div><div class="col-lg-2"><div class="form-group"><label for="mtrl_used">Material Used at Site</label><input type="text" name="mtrl_used[]" id="mtrl_used" class="form-control" placeholder="Enter Quantity"></div></div><div class="col-lg-3"><div class="form-group"><label for="pndng_mtrl">Pending Material at Site</label><input type="text" name="pndng_mtrl[]" id="pndng_mtrl" class="form-control" placeholder="Enter Quantity"></div></div><button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

		$('#matid'+y).selectize({
		    sortField: 'text'
		});

		$('#addv').on('click',function() {
			var z = y-1;
		    var prjid = $("#pr_id").val();
		    if(prjid != "") {
		        $.ajax({
		           	url:"getbm.php",
		            data:{prid:prjid},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#bm"+z).html(resp);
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


<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#vendorsbmt").click(function(){
		
	var site_name = $("#site_name").val();
	var pr_id = $("#pr_id").val();
	var sp_id = $("#sp_id").val();
	var bm = $("#bm").val();
	var matid = $("#matid").val();
	

	// Checking for Blank Fields.

	if( site_name ==''){
	$("#site_name").css("border","2px solid #ec1313");
	alert("Enter Site Name");
	$("#site_name").focus();
	return false;
	}
	else if( pr_id ==''){
	$('#site_name').css("border","1px solid #D3D3D3");

	$("#pr_id").css("border","2px solid #ec1313");
	alert("Select Cost Centre");
	$("#pr_id").focus();
	return false;
	}
	else if( sp_id ==''){
	$('#site_name,#pr_id').css("border","1px solid #D3D3D3");

	$("#sp_id").css("border","2px solid #ec1313");
	alert("Select Sub Project");
	$("#sp_id").focus();
	return false;
	}
	else if( bm ==''){
	$('#site_name,#pr_id,#sp_id').css("border","1px solid #D3D3D3");

	$("#bm").css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$("#bm").focus();
	return false;
	}
	else if( matid ==''){
	$('#site_name,#pr_id,#sp_id,#bm').css("border","1px solid #D3D3D3");

	$("#matid").css("border","2px solid #ec1313");
	alert("Enter Rate");
	$("#matid").focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<script>
	$(document).ready(function () {
		$('#matid').selectize({
		    sortField: 'text'
		});
	});
</script>


   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Store to Site Dispatch :"; } else { echo "Store to Site Dispatch :" ;} ?></h4>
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
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">

				<div class="col-lg-12" style="margin-bottom: 20px;">
					<div class="col-lg-3">
						<div class="form-group">
							<label for="pr_id">Cost Centre</label>
							<?php
			                    $mat = "SELECT * FROM `prj_project` WHERE `status`= '1'";
			                    $ftchmat = mysqli_query($con,$mat); 
			                ?>
			                <select name="pr_id" id="pr_id" class="form-control">

			                	<?php
									if(isset($_GET['id'])) { // Only for Update Purpose
										$idp = $_GET['id'];
										$unitprj=mysqli_query($con,"SELECT x.*,y.pname, y.id as prid FROM `prj_store_site_dsptch_main` x, `prj_project` y WHERE x.`id` = $idp AND x.`pr_id` = y.`id` AND x.`status`='1'");
										$getunitprj = mysqli_fetch_object($unitprj);

										echo '<option value="'. $getunitprj->prid . '">' . $getunitprj->pname .'</option>';
									}
								?>
			                    <option value="">Select Project</option>
			                    <?php 
			                    	while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                    <?php echo "<option value='" . $rowm->id ."'>" . $rowm->pname."</option>";
			                    } ?>
			                </select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="sp_id">Sub Project</label>
							<select name="sp_id" id="sp_id" class="form-control">

								<?php
									if(isset($_GET['id'])) { // Only for Update Purpose
										$idp = $_GET['id'];
										$unitprj=mysqli_query($con,"SELECT x.*,y.spname, y.id as spid FROM `prj_store_site_dsptch_main` x, `prj_subproject` y WHERE x.`id` = $idp AND x.`sp_id` = y.`id` AND x.`status`='1'");
										$getunitprj = mysqli_fetch_object($unitprj);

										echo '<option value="'. $getunitprj->spid . '">' . $getunitprj->spname .'</option>';
									}
								?>
								<option value="">------------------</option>	
							</select>
						</div>
						<?php
						if(isset($_GET['id'])){
							$unid = $_GET['id'];
							$unq = mysqli_query($con,"SELECT unique_id FROM prj_store_site_dsptch_main WHERE id= $unid ");
							$ftchun = mysqli_fetch_object($unq); 
						?>
						<input type="hidden" name="unique_id" id="unique_id" value="<?php echo $ftchun->unique_id; ?>">
					<?php } ?>
					</div>
				</div>

				<input type="hidden" name="allqty" id="allqty" value="<?php echo $fetchmix->mix; ?>">
				<input type="hidden" name="cntqty" id="cntqty">
					<div class="fieldVendor">
						<?php if(!isset($_GET['id'])){ ?>
						<div class="col-lg-12" style="border: 4px groove black;padding: 20px;margin-bottom: 15px;">
							<div class="col-lg-2">
								<div class="form-group">
									<label for="site_name">Site Name/ Ward No</label>
									<input type="text" name="site_name[]" id="site_name" class="form-control" placeholder="Enter Site Name">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="bm">Billing Milestone</label>
									<select name="bm[]" id="bm" class="form-control">
										<option value="">------------------</option>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
			                    <div class="form-group">
			                        <label for="matid">Material Name</label>
			                        <?php
			                            $mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
			                            $ftchmat = mysqli_query($con,$mat); 
			                        ?>
			                        <select name="matid[]" id="matid" class="form-control">
			                            <option value="">Select Material</option>
			                            <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                            <?php echo "<option value='" . $rowm->id ."'>" . $rowm->material_name."</option>";
			                            } ?>
			                        </select>
			                    </div>
			                </div>
			                <div class="col-lg-2">
								<div class="form-group">
									<label for="no_site">No of Site</label>
									<input type="text" name="no_site[]" id="no_site" class="form-control" placeholder="Enter No of Sites">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mtrl_reqd_site">Material Reqd. at Site</label>
									<input type="text" name="mtrl_reqd_site[]" id="mtrl_reqd_site" class="form-control" placeholder="Enter Quantity">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mtrl_trns_site">Material Transferred</label>
									<input type="text" name="mtrl_trns_site[]" id="mtrl_trns_site" class="form-control" placeholder="Enter Quantity">
								</div>
							</div><br><br><br><br><br><br>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mat_qty">Quantity Dispatched</label>
									<input type="text" name="mat_qty[]" id="mat_qty" class="form-control" placeholder="Enter Quantity">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="dsptch_loc">Dispatched Location</label>
									<input type="text" name="dsptch_loc[]" id="dsptch_loc" class="form-control" placeholder="Enter Location">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mtrl_rcvd">Material Rcvd at Site</label>
									<input type="text" name="mtrl_rcvd[]" id="mtrl_rcvd" class="form-control" placeholder="Enter Quantity">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mtrl_used">Material Used at Site</label>
									<input type="text" name="mtrl_used[]" id="mtrl_used" class="form-control" placeholder="Enter Quantity">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="pndng_mtrl">Pending Material at Site</label>
									<input type="text" name="pndng_mtrl[]" id="pndng_mtrl" class="form-control" placeholder="Enter Quantity">
								</div>
							</div>
							<div class="col-lg-1" style="margin-top: 10px;">
								<div class="form-group" id="addv"><br>
									<button id="addrem" class="btn btn-xs btn-primary addv">+</button>
								</div><br>
							</div>
						</div>
					<?php } ?>

			<?php if(isset($_GET['id'])){ ?>

					<div class="col-lg-2" style="margin-top: 10px;">
						<div class="form-group" id="addv"><br>
							<button id="addrem" class="btn btn-xs btn-primary addv">+</button>
						</div><br>
					</div>

<?php 
							
		$ide = $_GET['id'];
		$fetch = mysqli_query($con,"SELECT b.*,z.`type_of_work`,y.`material_name`,z.id as tid,y.id as matide FROM `prj_store_site_dsptch_main` x, `prj_store_site_dsptch` b, `prj_manpower_tow` z, `prj_material` y WHERE x.`id` = '$ide' AND x.`unique_id` = b.`unique_id` AND b.`bm` = z.`id` AND b.`matid` = y.`id`");
											
		$m = 1;										
		$cnt_rows = mysqli_num_rows($fetch);

	}

	if (isset($_GET['id'])){for ($i=0; $i<$cnt_rows; $i++) {	

		$fetchall = mysqli_fetch_object($fetch);						
?>

<script>
	$(document).ready(function () {
		$('#matid').selectize({
		    sortField: 'text'
		});
	});
</script>
					<div class="col-lg-12 append" style="border: 4px groove black;padding: 20px;margin-bottom: 15px;">
						<div class="col-lg-2">
								<div class="form-group">
									<label for="site_name">Site Name/ Ward No</label>
									<input type="text" name="site_name[]" id="site_name" class="form-control" placeholder="Enter Site Name" value="<?php echo $fetchall->site_name; ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="bm">Billing Milestone</label>
									<select name="bm[]" id="bm" class="form-control">
										<?php

											echo '<option value="'. $fetchall->tid . '">' . $fetchall->type_of_work .'</option>'; 
										?>
										<option value="">------------------</option>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
			                    <div class="form-group">
			                        <label for="matid">Material Name</label>
			                        <?php
			                            $mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
			                            $ftchmat = mysqli_query($con,$mat); 
			                        ?>
			                        <select name="matid[]" id="matid" class="form-control">
			                        	<?php

											echo '<option value="'. $fetchall->matide . '">' . $fetchall->material_name .'</option>'; 
										?>
			                            <option value="">Select Material</option>
			                            <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                            <?php echo "<option value='" . $rowm->id ."'>" . $rowm->material_name."</option>";
			                            } ?>
			                        </select>
			                    </div>
			                </div>
			                <div class="col-lg-2">
								<div class="form-group">
									<label for="no_site">No of Site</label>
									<input type="text" name="no_site[]" id="no_site" class="form-control" placeholder="Enter No of Sites" value="<?php echo $fetchall->no_site; ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mtrl_reqd_site">Material Reqd. at Site</label>
									<input type="text" name="mtrl_reqd_site[]" id="mtrl_reqd_site" class="form-control" placeholder="Enter Quantity" value="<?php echo $fetchall->mtrl_reqd_site; ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mtrl_trns_site">Material Transferred</label>
									<input type="text" name="mtrl_trns_site[]" id="mtrl_trns_site" class="form-control" placeholder="Enter Quantity" value="<?php echo $fetchall->mtrl_trns_site; ?>">
								</div>
							</div><br><br><br><br><br><br><br>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mat_qty">Quantity Dispatched</label>
									<input type="text" name="mat_qty[]" id="mat_qty" class="form-control" placeholder="Enter Quantity" value="<?php echo $fetchall->mat_qty; ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="dsptch_loc">Dispatched Location</label>
									<input type="text" name="dsptch_loc[]" id="dsptch_loc" class="form-control" placeholder="Enter Location" value="<?php echo $fetchall->dsptch_loc; ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mtrl_rcvd">Material Rcvd at Site</label>
									<input type="text" name="mtrl_rcvd[]" id="mtrl_rcvd" class="form-control" placeholder="Enter Quantity" value="<?php echo $fetchall->mtrl_rcvd; ?>">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="mtrl_used">Material Used at Site</label>
									<input type="text" name="mtrl_used[]" id="mtrl_used" class="form-control" placeholder="Enter Quantity" value="<?php echo $fetchall->mtrl_used; ?>">
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label for="pndng_mtrl">Pending Material at Site</label>
									<input type="text" name="pndng_mtrl[]" id="pndng_mtrl" class="form-control" placeholder="Enter Quantity" value="<?php echo $fetchall->pndng_mtrl; ?>">
								</div>
							</div>
						

						<?php if($m>1) {?>
							<button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button>
						<?php } ?>
						
					</div>

			<?php $m++; } } ?>
					</div>

				<div class="col-lg-12"><br>
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upvendorsbmt";} else{echo "vendorsbmt";}?>" id="vendorsbmt"
				   value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				</div>                              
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

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
