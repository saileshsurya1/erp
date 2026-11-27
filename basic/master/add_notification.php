<?php require_once('../auth.php'); ?>
<?php // Avoid to EDIT other employeee data For Normal User 
	if(isset($_GET['id'])) 
	{	
		if ($_SESSION['ERP_SESS_ID']!=$_GET['id']) {
			require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible
		}
	} 
?>
<?php if(!isset($_GET['id'])) { require_once('authSadmin.php'); } // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
	{
	$id = $_GET['id'];
	$fetch = mysqli_query($con,"SELECT * FROM `dl_notification_mstr` where `id`=".$id);
	$row = mysqli_fetch_array($fetch);
	}
?>
<?php
	if(isset($_POST['usrsbmt'])) // Add query
	{
		$module_nm = $_POST['module_nm'];
		$page_nm = $_POST['page_nm'];
		$spage_nm = $_POST['spage_nm'];
		if ($spage_nm!="") {
			$page = $_POST['spage_nm'];
		}else{
			$page = $_POST['page_nm'];
		}
		 $fresult = mysqli_query($con,"SELECT `menu_nme`,`menu_link` FROM `master_menu` WHERE `id`='$page'");
         $fetchrec = mysqli_fetch_object($fresult);
         $pagenm = $fetchrec->menu_nme;
         $url = $fetchrec->menu_link;

		$notif_start_frm = $_POST['notif_start_frm'];
		$notif_duration = $_POST['notif_duration'];
		$created_by = $_SESSION['ERP_SESS_ID'];
		$created_at = date('Y-m-d H:i:s');

		if($_POST['hidid']!=''){
			$up="UPDATE `dl_notification_mstr` SET `module_nm`='$module_nm',`page_nm`='$page',`notif_start_frm`='$notif_start_frm',`notif_duration`='$notif_duration' WHERE `id`=".$id;
			$upsql = mysqli_query($con , $up);
			if($upsql) { 
				$msg="Notification Details Updated Successfully."; 
			}
		}else{
			$query="INSERT INTO `dl_notification_mstr` (`module_nm`, `page_nm`, `act_page`, `page_url`, `notif_start_frm`, `notif_duration`, `is_active`, `status`, `created_by`,`created_at`) 
			VALUES ('$module_nm', '$page', '$pagenm', '$url', '$notif_start_frm', '$notif_duration', '0', '1', '$created_by','$created_at')";
			$sql = mysqli_query($con , $query);
			if($sql) { 
				$msg="Notification Added Successfully."; 
			}
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Notification :" ;} ?> : Suryam Group</title>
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
		<link href="../css/custom-menu.css" rel="stylesheet" type="text/css">
		<link href="../css/responcive.css" rel="stylesheet" type="text/css">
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
				$("#usrsbmt").click(function(){
					var module_nm = $("#module_nm").val();
					var page_nm = $("#page_nm").val();
					var dt_clmn = $("#dt_clmn").val();
					var notif_start_frm = $("#notif_start_frm").val();
					var notif_duration = $("#notif_duration").val();
					// Checking for Blank Fields.
					if( module_nm ==''){
						$('#module_nm').css("border","2px solid #ec1313");
						alert("Enter Module Name");
						$('#module_nm').focus();
						return false;
					}
					else if( page_nm ==''){
						$('#module_nm').css("border","1px solid #D3D3D3");
						$('#page_nm').css("border","2px solid #ec1313");
						alert("Enter Page Name");
						$('#page_nm').focus();
						return false;
					}
					else if( dt_clmn ==''){
						$('#module_nm, #page_nm, #page_link, #tbl_name').css("border","1px solid #D3D3D3");
						$('#dt_clmn').css("border","2px solid #ec1313");
						alert("Enter Date Column");
						$('#dt_clmn').focus();
						return false;
					}
					else if( notif_start_frm ==''){
						$('#module_nm, #page_nm, #page_link, #tbl_name,#dt_clmn,#col_name,#renew_by').css("border","1px solid #D3D3D3");
						$('#notif_start_frm').css("border","2px solid #ec1313");
						alert("Enter Starts From");
						$('#notif_start_frm').focus();
						return false;
					}
					else if( notif_duration ==''){
						$('#module_nm, #page_nm, #page_link, #tbl_name, #notif_start_frm').css("border","1px solid #D3D3D3");
						$('#notif_duration').css("border","2px solid #ec1313");
						alert("Enter Duration");
						$('#notif_duration').focus();
						return false;
					}
					else {
						return true;
					}
				});
			});
		</script>
		<script type="text/javascript">
		  $(document).ready(function(){
		    $(document).on('change', '#module_nm', function(){
		      var module_nm = $(this).val();
		        if (module_nm != "") {
		          $.ajax({
		            url:"get_page.php",
		            data:{module_nm:module_nm},
		            type:'GET',
		            success:function(response) {
		              var resp = $.trim(response);
		              if (resp!="") {
		                document.getElementById("page_nm").value = resp;
		                $("#page_nm").html(resp);
		              }else{
		                $("#page_nm").html("<option value=''>No Result Found</option>");
		              }
		            }
		          });
		        }
		        else {
		          $("#page_nm").val("<option value=''>No Result Found</option>");
		        }
		    });
		    $(document).on('change', '#page_nm', function(){
		      var page_nm = $(this).val();
		        if (page_nm != "") {
		          $.ajax({
		            url:"get_page.php",
		            data:{page_nm:page_nm},
		            type:'GET',
		            success:function(response) {
		              var resp = $.trim(response);
		              if (resp!="") {
		                document.getElementById("spage_nm").value = resp;
		                $("#spage_nm").html(resp);
		              }else{
		                $("#spage_nm").html("<option value=''>No Result Found</option>");
		              }
		            }
		          });
		        }
		        else {
		          $("#page_nm").val("<option value=''>No Result Found</option>");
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
						<h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Notification :" ;} ?></h4>
					</div>
				<!-- /.col-lg-12 -->
				</div>
				<!-- /.row -->
				<div class="row">
				<!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='window.location.href="mng_notification.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>		
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
						<fieldset>
							<legend><h5><b>Basic info:</b></h5></legend>	
							<div class="col-lg-12">
								<div class="col-lg-6">	
									<div class="form-group">
										<label for="module_nm">Module Name</label>
										<select class="form-control" name="module_nm" id="module_nm">
										 <?php       
										 if(isset($_GET['id'])) {
											$id = $row['module_nm'];
		                                     $empid=mysqli_query($con,"SELECT menu_nme,id FROM `master_menu` WHERE id='$id'");
		                                     $emp_iddata=mysqli_fetch_object($empid); ?>
		                                     <option value="<?php echo $emp_iddata->id; ?>"><?php echo $emp_iddata->menu_nme; ?> </option>

		                                 <?php } else{  ?>
											 <option value="">--- Select ---</option>
						                      <?php
						                        $getorgs = mysqli_query($con, "SELECT * FROM `master_menu`  WHERE `parent_id`='0' AND `status`='1'");
						                        while ($fthorg = mysqli_fetch_object($getorgs)) {
						                        echo "<option value='".$fthorg->id."'>".$fthorg->menu_nme."</option>";
						                        }
						                      ?>
                                
                                <?php }?>
										</select>
									</div>
								</div>
								<div class="col-lg-6">	
									<div class="form-group">
										<label for="page_nm">Menu Name</label>
										<select class="form-control" name="page_nm" id="page_nm">
											<?php       
										 if(isset($_GET['id'])) {
											$id = $row['page_nm'];
		                                     $empid=mysqli_query($con,"SELECT menu_nme,id FROM `master_menu` WHERE id='$id'");
		                                     $emp_iddata=mysqli_fetch_object($empid); ?>
		                                     <option value="<?php echo $emp_iddata->id; ?>"><?php echo $emp_iddata->menu_nme; ?> </option>

		                                 <?php } else{  ?>
											 <option value="">--- Select ---</option>
						                      <?php
						                        $getorgs = mysqli_query($con, "SELECT * FROM `master_menu`  WHERE `parent_id`='0' AND `status`='1'");
						                        while ($fthorg = mysqli_fetch_object($getorgs)) {
						                        echo "<option value='".$fthorg->id."'>".$fthorg->menu_nme."</option>";
						                        }
						                      ?>
						                  <?php } ?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="col-lg-6">	
									<div class="form-group">
										<label for="spage_nm">Submenu Name</label>
										<select class="form-control" name="spage_nm" id="spage_nm">
											<option>----- Select Submenu Menu ----</option>
										</select>
									</div>
								</div>
									<div class="col-lg-6">
										<div class="form-group">
											<label for="notif_start_frm">Notification Starts from</label>
											<input type="number" class="form-control" name="notif_start_frm" id="notif_start_frm" value="<?php if(isset($_GET['id'])) { echo $row['notif_start_frm']; } ?>" placeholder="Notification Starts from">
										</div>
									</div>
							</div>
							<div class="col-lg-12">
								<div class="col-lg-6">
									<div class="form-group">
										<label for="notif_duration">Duration</label>
										<input type="number" class="form-control" name="notif_duration" id="notif_duration" value="<?php if(isset($_GET['id'])) { echo $row['notif_duration']; } ?>" placeholder="Duration">
									</div>
								</div>
							</div>
						</fieldset>
						<div class="col-lg-12">
							<input type="hidden" name="hidid" value="<?php if(isset($_GET['id'])) { echo $row['id']; } ?>">
							<input type="submit" name="usrsbmt" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
		<script src="../js/custom-menu.js"></script>
		<!-- Custom Theme JavaScript -->
		<script src="../js/startmin.js"></script>
	</body>
</html>