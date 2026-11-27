<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['ratesbmt'])) // Add query
{

	$created_on = date('Y-m-d H:i:s');
	$random = rand(100000,999999);
	$ven_id = $_POST['ven_id'];
	$vendor_id = $_POST['vendor_id'];
	$ven_mob = $_POST['ven_mob'];
	$ven_gst = $_POST['ven_gst'];
	$ven_pan = $_POST['ven_pan'];
	$ven_accnt = $_POST['ven_accnt'];
	$ven_bnknm = $_POST['ven_bnknm'];
	$ven_ifsc = $_POST['ven_ifsc'];
	$ven_addrs = $_POST['ven_addrs'];
	$pr_id = $_POST['pr_id'];
	$cst_cntr = $_POST['cst_cntr'];
	$bm = $_POST['bm'];
	$descp = $_POST['descp'];
	$qty = $_POST['qty'];
	$uom = $_POST['uom'];
	$unit_rate = $_POST['unit_rate'];
	$total = $_POST['total'];
	$agreed_rate = $_POST['agreed_rate'];
	$gst_prcnt = $_POST['gst_prcnt'];
	$total_amt = $_POST['total_amt'];
	$terms = $_POST['terms'];
	$remarks = $_POST['remarks'];
		
	$query = "INSERT INTO `prj_job_order_rqst` (`ven_id`, `vendor_id`, `ven_mob`, `ven_gst`, `ven_pan`, `ven_accnt`, `ven_bnknm`, `ven_ifsc`,`ven_addrs`, `pr_id`, `cst_cntr`, `bm`, `descp`, `qty`, `uom`, `unit_rate`, `total`, `agreed_rate`, `gst_prcnt`, `total_amt`, `terms`, `remarks`, `unique_id`, `created_on`, `status`) VALUES ('$ven_id', '$vendor_id', '$ven_mob', '$ven_gst', '$ven_pan', '$ven_accnt', '$ven_bnknm' , '$ven_ifsc', '$ven_addrs', '$pr_id', '$cst_cntr', '$bm', '$descp', '$qty', '$uom', '$unit_rate', '$total', '$agreed_rate', '$gst_prcnt', '$total_amt', '$terms', '$remarks', '$random' ,'$created_on', '1')";

	$sql = mysqli_query($con , $query);


	if ($sql) {
		$msg="Job Order Request Generated Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>

<?php

if(isset($_POST['upvendorsbmt'])) // Add query
{

	$delete1 = mysqli_query($con, "DELETE FROM `prj_vendor_assign` WHERE `project_id` = '$_GET[ven_id]'");


	$id = $_GET['ven_id'];
	$created_on = date('Y-m-d H:i:s');
	$random = $_POST['uniid'];

	$vendors = count($_POST['site_name']);

	for ($i=0; $i <$vendors ; $i++) { 
		$site_name = $_POST['site_name'][$i];
		$pr_id = $_POST['pr_id'][$i];
		$sp_id = $_POST['sp_id'][$i];
		$bm = $_POST['bm'][$i];
		$matid = $_POST['matid'][$i];
		$vendor_total = $_POST['vendor_total'][$i];

		
		$query = "INSERT INTO `prj_vendor_assign` (`site_name`, `pr_id`, `sp_id`, `bm`,`matid`,`vendor_total`,`project_id`, `unique_id`, `created_on`, `status`) VALUES ('$site_name', '$pr_id', '$sp_id' , '$bm', '$matid','$vendor_total' ,'$id', '$random' ,'$created_on', '1')";

		$sql = mysqli_query($con , $query);
	}


	if ($sql) {
		$msg="Vendor Assignment Updated Successfully.";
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
       
        <title><?php if(isset($_GET['id'])) { echo "Update Job Order Request :"; } else { echo "Job Order Request :" ;} ?>  Suryam Group</title>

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

        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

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

<script>
    $(document).ready(function() {
      $("#ven_id").change(function() { 
        var vid = $(this).val();
        if(vid != "") {
          $.ajax({
           	url:"getvndr_details.php",
            data:{vnid:vid},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vndr_details").html(resp);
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


<?php
	$prj = "SELECT * FROM `prj_project` WHERE `status`= '1'";
	$ftchprj = mysqli_query($con,$prj); 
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

           $(wrapper).append('<div class="col-lg-12 append" style="border: 4px groove black;padding: 20px;margin-bottom: 15px;"><div class="col-lg-3"><div class="form-group"> <label for="pr_id">Project Name</label><select name="pr_id[]" id="pr_id'+y+'" class="form-control"><option value="">Select Project</option><?php while ($rowp = mysqli_fetch_object($ftchprj)){ echo '<option value="'.$rowp->id.'">' . $rowp->pname .'</option>';} ?> </select></div></div><div class="col-lg-3"><div class="form-group"> <label for="cst_cntr">Cost Centre</label> <input type="text" name="cst_cntr[]" id="cst_cntr" class="form-control" placeholder="Enter Cost Centre"></div></div><div class="col-lg-3"><div class="form-group"> <label for="bm">Billing Milestone</label> <select name="bm[]" id="bm'+y+'" class="form-control"><option value="">------------------</option> </select></div></div><div class="col-lg-3"><div class="form-group"> <label for="desc">Description</label><textarea name="descp[]" id="descp" class="form-control" placeholder="Enter Description"></textarea></div></div><div class="col-lg-2"><div class="form-group"> <label for="qty">Quantity</label> <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Qty"></div></div><div class="col-lg-2"><div class="form-group"> <label for="uom">UOM</label> <input type="text" name="uom[]" id="uom" class="form-control" placeholder="Enter UOM"></div></div><div class="col-lg-2"><div class="form-group"> <label for="unit_rate">Unit Rate</label> <input type="text" name="unit_rate[]" id="unit_rate" class="form-control" placeholder="Enter Unit Rate"></div></div><div class="col-lg-3"><div class="form-group"> <label for="agreed_rate">Agreed Rate</label><br> <input type="checkbox" name="agreed_rate[]" id="agreed_rate" value="Yes"> Yes &nbsp; &nbsp; <input type="checkbox" name="agreed_rate[]" id="agreed_rate" value="No"> No &nbsp; &nbsp;</div></div><div class="col-lg-2"><div class="form-group"> <label for="revised_rate">Revised Rate (If No)</label> <input type="text" name="revised_rate[]" id="revised_rate" class="form-control" placeholder="Enter Revised Rate"></div></div><button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

		$('#matid'+y).selectize({
		    sortField: 'text'
		});

		$("#pr_id"+y).change(function() { 
			var z = y-1;
		    var prjid = $("#pr_id"+z).val();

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

		$('#datetimepicker1'+y).datetimepicker({format:'YYYY-MM-DD'});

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
		$('#ven_id,#pr_id').selectize({
		    sortField: 'text'
		});
	});
</script>

<script>
    $(function () {
        $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

<style>
          .glyphicon{
            line-height: 0 !important;
          }
        </style>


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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Job Order Request :"; } else { echo "Job Order Request :" ;} ?></h4> </div>
                    <!-- /.col-lg-12 -->
                </div>

                
			   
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
					<div class="fieldVendor">
						<div class="col-lg-12">
							<!-- <div class="col-lg-2">
								<div class="form-group">
									<label for="rqst_date">Date</label>
	                              	<div class='input-group date' id='datetimepicker1'>
	                                	<input type="text" class="form-control" name="rqst_date[]" id="rqst_date" required placeholder="Enter Rate Request Date">
	                                	<span class="input-group-addon">
	                                  		<span class="glyphicon glyphicon-calendar"></span>
	                                	</span>
	                              	</div>
	                            </div>
							</div> -->
							<div class="col-lg-3">
								<div class="form-group">
									<label for="ven_id">Vendor Name</label>
									<?php
			                            $mat = "SELECT * FROM `prj_vendor` WHERE `status`= '1'";
			                            $ftchmat = mysqli_query($con,$mat); 
			                        ?>
			                        <select name="ven_id" id="ven_id" class="form-control">
			                            <option value="">Select Vendor</option>
			                            <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                            <?php echo "<option value='" . $rowm->id ."'>" . $rowm->vendor_name."</option>";
			                            } ?>
			                        </select>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="vendor_id">Vendor ID</label>
									<input type="text" name="vendor_id" id="vendor_id" class="form-control" placeholder="Enter Vendor ID">
								</div>
							</div>
							<div class="vndr_details" id="vndr_details">
								<div class="col-lg-2">
									<div class="form-group">
										<label for="ven_mob">Mobile No</label>
										<input type="number" name="ven_mob" id="ven_mob" class="form-control" placeholder="Enter Mobile No">
									</div>
								</div>
								<div class="col-lg-3">
									<div class="form-group">
										<label for="ven_gst">GST No</label>
										<input type="text" name="ven_gst" id="ven_gst" class="form-control" placeholder="Enter GST No">
									</div>
								</div>
								<div class="col-lg-2">
									<div class="form-group">
										<label for="ven_pan">PAN No</label>
										<input type="text" name="ven_pan" id="ven_pan" class="form-control" placeholder="Enter PAN No">
									</div>
								</div><br><br><br><br><br>
								<div class="col-lg-3">
									<div class="form-group">
										<label for="ven_accnt">Bank Account No</label>
										<input type="text" name="ven_accnt" id="ven_accnt" class="form-control" placeholder="Enter Bank Account No">
									</div>
								</div>
								<div class="col-lg-3">
									<div class="form-group">
										<label for="ven_bnknm">Bank Name</label>
										<input type="text" name="ven_bnknm" id="ven_bnknm" class="form-control" placeholder="Enter Bank Name">
									</div>
								</div>
								<div class="col-lg-3">
									<div class="form-group">
										<label for="ven_ifsc">IFSC Code</label>
										<input type="text" name="ven_ifsc" id="ven_ifsc" class="form-control" placeholder="Enter IFSC Code">
									</div>
								</div>
								<div class="col-lg-3">
									<div class="form-group">
										<label for="ven_addrs">Vendor Address</label>
										<textarea name="ven_addrs" id="ven_addrs" class="form-control" placeholder="Enter Vendor Address"></textarea>
									</div>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
									<?php
			                            $mat = "SELECT * FROM `prj_project` WHERE `status`= '1'";
			                            $ftchmat = mysqli_query($con,$mat); 
			                        ?>
			                        <select name="pr_id" id="pr_id" class="form-control">
			                            <option value="">Select Project</option>
			                            <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                            <?php echo "<option value='" . $rowm->id ."'>" . $rowm->pname."</option>";
			                            } ?>
			                        </select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="cst_cntr">Cost Centre</label>
									<input type="text" name="cst_cntr" id="cst_cntr" class="form-control" placeholder="Enter Cost Centre">
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="bm">Billing Milestone</label>
									<select name="bm" id="bm" class="form-control">
										<option value="">------------------</option>
									</select>
								</div>
							</div>
							
			                <div class="col-lg-3">
			                	<div class="form-group">
			                		<label for="descp">Description</label>
			                		<textarea name="descp" id="descp" class="form-control" placeholder="Enter Description"></textarea>
			                	</div>
			                </div>
			                <div class="col-lg-2">
								<div class="form-group">
									<label for="qty">Quantity</label>
									<input type="number" name="qty" id="qty" class="form-control" placeholder="Enter Qty">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="uom">UOM</label>
									<input type="text" name="uom" id="uom" class="form-control" placeholder="Enter UOM">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="unit_rate">Unit Rate</label>
									<input type="number" name="unit_rate" id="unit_rate" class="form-control" placeholder="Enter Unit Rate">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="total">Total</label>
									<input type="number" name="total" id="total" class="form-control" placeholder="Enter Total">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="agreed_rate">Agreed Rate</label>
									<input type="number" name="agreed_rate" id="agreed_rate" class="form-control" placeholder="Enter Agreed Rate">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="gst_prcnt">GST %</label>
									<input type="number" name="gst_prcnt" id="gst_prcnt" class="form-control" placeholder="Enter GST Percent">
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<label for="total_amt">Total Amount</label>
									<input type="number" name="total_amt" id="total_amt" class="form-control" placeholder="Enter Total Amount">
								</div>
							</div>
							<div class="col-lg-4">
			                	<div class="form-group">
			                		<label for="terms">Terms & Conditions</label>
			                		<textarea name="terms" id="terms" class="form-control" placeholder="Enter Terms & Conditions"></textarea>
			                	</div>
			                </div>
			                <div class="col-lg-4">
			                	<div class="form-group">
			                		<label for="remarks">Remarks</label>
			                		<textarea name="remarks" id="remarks" class="form-control" placeholder="Enter Remarks"></textarea>
			                	</div>
			                </div>
						</div>
					</div>

				<div class="col-lg-12"><br>
				   <input type="submit" name="<?php if(isset($_GET['ven_id'])){echo "upratesbmt";} else{echo "ratesbmt";}?>" id="ratesbmt"
				   value="<?php if(isset($_GET['ven_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
			         if(obj[i].name == "bm[]"){var qty = obj[i].value;}
			         if(obj[i].name == "matid[]"){var rate = obj[i].value;}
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
