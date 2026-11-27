<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$history="-1";
if(isset($_POST['vendorsbmt'])) // Add query
{

	$id = $_GET['id'];
	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");
	$vendor_id = $_POST['vendor_id'];
	$vendor_jo = $_POST['vendor_jo'];
	$spj_id = $_POST['spj_id'];
	
	$query = "INSERT INTO `prj_vendor_assign` (`unique_id`, `vendor_id`, `vendor_jo`, `project_id`, `spj_id`, `created_on`, `status`) VALUES ('$random', '$vendor_id', '$vendor_jo' ,'$id', '$spj_id', '$created_on', '1')";

	$sql = mysqli_query($con , $query);

	if($sql){
		if(isset($_POST['choose_assign'])){
	  		$nm = count($_POST['choose_assign']);
	  		for ($i=0; $i <$nm ; $i++) {  
	  			$numat = $_POST['choose_assign'][$i];

	        	$did = $_POST["did$numat"];
	        	$bid = $_POST["bid$numat"];
	        	$gid = $_POST["gid$numat"];
	        	$vid = $_POST["vid$numat"];
	        	$habitat = $_POST["habitat$numat"];
	        	// $avlbl_qty = $_POST["avlbl_qty$numat"];
	        	// $assign_qty = $_POST["assign_qty$numat"];
	        	$nm1 = count($_POST["bms_check$numat"]);
	        	//echo $nm1;
	  			for ($j=0; $j < $nm1 ; $j++) {
	  				$bms_entry = $_POST["bms_entry$numat"][$j];
	        		$bms_chk = $_POST["bms_check$numat"][$j];

	        		$new_query2 = "INSERT INTO `prj_vndr_bms_assign` (`unique_id`, `habitat`, `bms`, `qty`) VALUES ('$random', '$habitat', '$bms_entry', '$bms_chk')";

	   	 			$new_sql2 = mysqli_query($con, $new_query2);
	        		
	        		//echo $bms_all;
	        	}
	        	
	    		$new_query = "INSERT INTO `prj_vndr_all_assign` (`unique_id`, `did`, `bid`, `gid`, `vid`, `habitat`) VALUES ('$random' , '$did', '$bid', '$gid', '$vid', '$habitat')";

	   	 		$new_sql = mysqli_query($con, $new_query);
	   	 		unset($bms_all);
			}
		}
	}


	if ($sql) {
		$msg="Vendor Assigned Successfully.";
		$history="-2";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Vendor Assign :"; } else { echo "Vendor Assign :" ;} ?>  Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        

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

		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

     <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">   
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<script>
  	$(document).ready(function () {
      	$('#vendor_id').selectize({
          sortField: 'text'
      	});
  	});
</script>

<script>
    $(document).ready(function() {
      	$("#vendor_id").change(function() { 
        	var v_id = $(this).val();
        	var p_id = <?php $pr = $_GET['id']; echo $pr; ?>;
        	var spi = $("#spj_id").val();
        	if(v_id != "") {
          		$.ajax({
           			url:"getvendor_site.php",
            		data:{vendor_id:v_id,prj:p_id,sp_nm:spi},
            		type:'POST',
            		success:function(response) {
	              		var resp = $.trim(response);
	              		$("#vendor_jo").html(resp);
	            	}
          		});
        	} else {
          		$("#vendor_jo").html("<p>NO RECORDS FOUND</p>");
        	}
      	});
    });
</script>

<script>
    $(document).ready(function() {
    	
      	$("#vendor_jo").change(function() { 
        	var v_id = $('#vendor_id').val();
        	var p_id = <?php $pr = $_GET['id']; echo $pr; ?>;
        	var sp_id = $('#spj_id').val();
        	var j_id = $('#vendor_jo').val();
        	if(v_id != "") {
          		$.ajax({
           			url:"getvendor_prj.php",
            		data:{vendor_id:v_id,prj:p_id,spj:sp_id,jo:j_id},
            		type:'POST',
            		success:function(response) {
	              		var resp = $.trim(response);
	              		$("#vndr_prj").html(resp);
	            	}
          		});
        	} else {
          		$("#vndr_prj").html("<p>NO RECORDS FOUND</p>");
        	}
      	});
    });
</script>

<script>
    $(document).ready(function() {
    	
      	$("#vendor_jo").change(function() { 
        	var v_id = $('#vendor_id').val();
        	var p_id = <?php $pr = $_GET['id']; echo $pr; ?>;
        	var sp_id = $('#spj_id').val();
        	var j_id = $('#vendor_jo').val();
        	if(v_id != "") {
          		$.ajax({
           			url:"get_qty.php",
            		data:{vendor_id:v_id,prj:p_id,spj:sp_id,jo:j_id},
            		type:'POST',
            		success:function(response) {
	              		var resp = $.trim(response);
	              		$("#vn_qty").html(resp);
	            	}
          		});
        	} else {
          		$("#vn_qty").html("<p>NO RECORDS FOUND</p>");
        	}
      	});
    });
</script>

<?php if(isset($_GET['ven_id'])){ ?>
<script>
    $(document).ready(function() {
    	
      	//$("#vendor_jo").change(function() { 
        	var v_id = $('#vendor_id').val();
        	var p_id = $('#prj_id').val();
        	var sp_id = $('#spj_id').val();
        	var j_id = $('#vendor_jo').val();
        	var vnd = <?php $pr = $_GET['ven_id']; echo $pr; ?>;
        	if(v_id != "") {
          		$.ajax({
           			url:"getvendor_prj.php",
            		data:{vendor_id:v_id,prj:p_id,spj:sp_id,jo:j_id,vni:vnd},
            		type:'POST',
            		success:function(response) {
	              		var resp = $.trim(response);
	              		$("#vndr_prj").html(resp);
	            	}
          		});
        	} else {
          		$("#vndr_prj").html("<p>NO RECORDS FOUND</p>");
        	}
      	//});
    });
</script>
<?php } ?>

<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#vendorsbmt").click(function(){
		
	var vendor_name = $("#vendor_id").val();
	var vendor_site = $("#vendor_site").val();
	var vendor_sub_work = $("#vendor_sub_work").val();
	var vendor_qty = $("#vendor_qty").val();
	var vendor_rate = $("#vendor_rate").val();
	var vendor_total = $("#vendor_total").val();

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( vendor_name ==''){
	$("#vendor_id").css("border","2px solid #ec1313");
	
	alert("Select Vendor Name");
	$("#vendor_id").focus();
	return false;
	}
	else if( vendor_site ==''){
	$('#vendor_id').css("border","1px solid #D3D3D3");

	$("#vendor_site").css("border","2px solid #ec1313");
	alert("Enter Site Name");
	$("#vendor_site").focus();
	return false;
	}
	else if( vendor_sub_work ==''){
	$('#vendor_id,#vendor_site').css("border","1px solid #D3D3D3");

	$("#vendor_sub_work").css("border","2px solid #ec1313");
	alert("Enter Sub Work");
	$("#vendor_sub_work").focus();
	return false;
	}
	else if( vendor_qty ==''){
	$('#vendor_id,#vendor_site,#vendor_sub_work').css("border","1px solid #D3D3D3");

	$("#vendor_qty").css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$("#vendor_qty").focus();
	return false;
	}
	else if( vendor_rate ==''){
	$('#vendor_id,#vendor_site,#vendor_sub_work,#vendor_qty').css("border","1px solid #D3D3D3");

	$("#vendor_rate").css("border","2px solid #ec1313");
	alert("Enter Rate");
	$("#vendor_rate").focus();
	return false;
	}
	else if( vendor_total ==''){
	$('#vendor_id,#vendor_site,#vendor_sub_work,#vendor_qty,#vendor_rate').css("border","1px solid #D3D3D3");

	$("#vendor_total").css("border","2px solid #ec1313");
	alert("Enter Total Qty");
	$("#vendor_total").focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<script>
  	$(document).keypress(function(event){
    	if (event.which == '13') {
      		event.preventDefault();
    	}
	});
</script>

<script>
	$(document).ready(function(){
		$("#vendorsbmt").hide();
		//$("#vn_qty").hide();
		$("#vendor_jo").change(function(){
			$("#vendorsbmt").show();
			//$("#vn_qty").show();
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Vendor Assign :"; } else { echo "Update Vendor Assign :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <?php
                    if(isset($_GET['id'])) {
                        $pr_ide = $_GET['id'];
                        $pque = mysqli_query($con,"SELECT y.`pname`,y.`id`,a.`spname`,a.`id` as spi FROM `prj_order` x, `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE x.`id` = $pr_ide AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.`project_name` = y.`id` ");
                        $prjct_nm = mysqli_fetch_object($pque);
                    }else{
                        $pr_ided = $_GET['ven_id'];
                        $prji = $_GET['project_id'];
                        $pqued = mysqli_query($con,"SELECT x.*, y.`pname`,y.`id` FROM `prj_vendor_assign` x, `prj_order` z, `prj_project` y WHERE x.`vendor_id` = $pr_ided AND z.`id` = $prji AND z.`project_name` = y.`id` ");
                        $prjct_nmd = mysqli_fetch_object($pqued);
                    }
                ?>
			   
			   <div style="border: 3px double burlywood;border-radius: 15px 30px;">
			   	<div style="margin:10px;">
			   		<h6>Project Name: <b><?php if(isset($_GET['id'])) { echo $prjct_nm->pname; }else{ echo $prjct_nmd->pname; } ?></b></h6>
			   		<input type="hidden" name="prj_id" id="prj_id" value="<?php if(isset($_GET['id'])) { echo $_GET['id']; }else{ echo $prjct_nmd->project_id; } ?>">
			   	</div>

			   	<div style="margin:10px;">
			   		<h6>
			   			Sub Project Name: 
			   			<b>
							<?php 
								if(isset($_GET['ven_id'])){
									$pidw = $_GET['project_id'];
									$spq = mysqli_query($con,"SELECT y.`spname` FROM `prj_vendor_assign` x, `prj_subproject` y WHERE x.`project_id` = $pidw AND x.`spj_id` = y.`id` ");
									$ftsp = mysqli_fetch_object($spq);
								}
								if(isset($_GET['id'])) { echo $prjct_nm->spname; }else{ echo $ftsp->spname; } 
							?>
						</b>
			   		</h6>
			   	</div>
			   </div><br>
                <!-- /.row -->
                <div class="row" style="margin-top: 30px;">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<!-- <?php
					if(isset($_GET['id'])){
					$prid = $_GET['id'];

					$mix = mysqli_query($con, "SELECT SUM(y.`qty`) as mix FROM `prj_order` x, `prj_order_add` y WHERE x.`id`=$prid AND x.`unique_id`=y.`unique_id` ");
					$fetchmix = mysqli_fetch_object($mix);
				}
				?>

				<script>
					$(document).on("keyup", ".totalqty", function() {
						var sum = 0;
						$(".totalqty").each(function(){
						   sum += +$(this).val();
						});
						$("#cntqty").val(sum);
					});
				</script>

				<input type="hidden" name="allqty" id="allqty" value="<?php echo $fetchmix->mix; ?>">
				<input type="hidden" name="cntqty" id="cntqty"> -->
					<div class="fieldVendor">
						<input type="hidden" name="spj_id" id="spj_id" value="<?php if(isset($_GET['id'])) { echo $prjct_nm->spi; } else{ echo $prjct_nmd->spj_id;  } ?>">
						
							
						<div class="col-lg-12">
							<div class="col-lg-3">
								<?php
									if(isset($_GET['ven_id'])){
										$vei = $_GET['ven_id'];
										$prj = $_GET['project_id'];
										$svl = mysqli_query($con,"SELECT DISTINCT y.*,x.* FROM `prj_vendor_assign` x, `prj_vendor` y WHERE x.`vendor_id` = $vei AND x.`vendor_id` = y.`id` AND x.`project_id` = $prj ");
										$fvs = mysqli_fetch_object($svl);
									}
								?>
								<div class="form-group">
									<label for="vendor_id">Vendor Name</label>
									<select name="vendor_id" id="vendor_id" class="form-control">
										<?php
											if(isset($_GET['ven_id'])){ 
												echo "<option value='". $fvs->id."'>" . $fvs->vendor_name."</option>";
											}
										?>
								  		<option value="">Select Vendor Name</option>
										<?php 
										if(isset($_GET['id'])){
											$pr_ide = $_GET['id'];
										}else{
											$pr_ide = $_GET['project_id'];
										}
                        				$pque = mysqli_query($con,"SELECT y.`pname`,y.`id`,a.`spname`,a.`id` as spi FROM `prj_order` x, `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE x.`id` = $pr_ide AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.`project_name` = y.`id` ");
                        				$prjct_nm = mysqli_fetch_object($pque);

											$sel = "SELECT DISTINCT x.* from prj_vendor x, prj_joborder_req y, prj_joborder_req_dtls z WHERE x.`id` = y.`vendor` AND y.`proj_id` = $prjct_nm->id AND y.`uniqval` = z.`uniqcode` AND z.`sub_proj_id` = $prjct_nm->spi AND y.`first_stage_approve` = '1' AND y.`second_stage_approve` = '1'";
											$res = mysqli_query($con,$sel);
											while ($row = mysqli_fetch_object($res)) { 
											echo "<option value='". $row->id."'>" . $row->vendor_name."</option>";
										} ?>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_jo">Job Order No</label>
									<select name="vendor_jo" id="vendor_jo" class="form-control">
										<?php
											if(isset($_GET['ven_id'])){ 
												echo "<option value='". $fvs->vendor_jo."'>" . $fvs->vendor_jo."</option>";
											}
										?>
								  		<option value="">---------------------</option>
									</select>
								</div>
							</div>

							<div class="col-lg-6" id="vn_qty">
								
							</div>
						</div>
						

					</div>

				
				<div class="col-lg-12" id="vndr_prj" style="margin-top: 20px;">
					
				</div>
					
				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['ven_id'])){echo "upvendorsbmt";} else{echo "vendorsbmt";}?>" id="vendorsbmt" value="<?php if(isset($_GET['ven_id'])) { echo "UPDATE"; } else { echo "ASSIGN" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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

        <script>
        	var netamt = 0;
			function getValues()
				{
			        var qty = 0;
			        var rate = 0;
					var vendor_total=0;
					var gst_percent=0;
					var gst_value=0;
			        var obj = document.getElementsByTagName("input");
			        for(var i=0; i<obj.length; i++)
			        {
			         if(obj[i].name == "vendor_qty[]"){var qty = obj[i].value;}
			         if(obj[i].name == "vendor_rate[]"){var rate = obj[i].value;}
					 if(obj[i].name == "vendor_total[]")
					 	{
					 		if(qty > 0 && rate > 0) {

					 			obj[i].value = (qty*rate).toFixed(2);netamt+=eval((obj[i].value*1));
					 			var vendor_total = obj[i].value;
					 		}
			          		else {

			          			obj[i].value = 0;netamt+=(obj[i].value*1);
			          		}
					 	}
			    	}
			        
			        netamt=0;
			    }
        </script>

    </body>
</html>
