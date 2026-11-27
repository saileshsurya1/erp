<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['vendorsbmt'])) // Add query
{

	$id = $_GET['id'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(1000,1000000);

	$vendors = count($_POST['vendor_id']);

	for ($i=0; $i <$vendors ; $i++) { 
		$vendor_id = $_POST['vendor_id'][$i];
		$vendor_site = $_POST['vendor_site'][$i];
		$vendor_sub_work = $_POST['vendor_sub_work'][$i];
		$vendor_qty = $_POST['vendor_qty'][$i];
		$vendor_rate = $_POST['vendor_rate'][$i];
		$vendor_total = $_POST['vendor_total'][$i];

		
		$query = "INSERT INTO `prj_vendor_assign` (`vendor_id`, `vendor_site`, `vendor_sub_work`, `vendor_qty`,`vendor_rate`,`vendor_total`,`project_id`, `unique_id`, `created_on`, `status`) VALUES ('$vendor_id', '$vendor_site', '$vendor_sub_work' , '$vendor_qty', '$vendor_rate','$vendor_total' ,'$id', '$random' ,'$created_on', '1')";

		$sql = mysqli_query($con , $query);
	}


	if ($sql) {
		$msg="Vendor Assigned Successfully.";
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

	$vendors = count($_POST['vendor_id']);

	for ($i=0; $i <$vendors ; $i++) { 
		$vendor_id = $_POST['vendor_id'][$i];
		$vendor_site = $_POST['vendor_site'][$i];
		$vendor_sub_work = $_POST['vendor_sub_work'][$i];
		$vendor_qty = $_POST['vendor_qty'][$i];
		$vendor_rate = $_POST['vendor_rate'][$i];
		$vendor_total = $_POST['vendor_total'][$i];

		
		$query = "INSERT INTO `prj_vendor_assign` (`vendor_id`, `vendor_site`, `vendor_sub_work`, `vendor_qty`,`vendor_rate`,`vendor_total`,`project_id`, `unique_id`, `created_on`, `status`) VALUES ('$vendor_id', '$vendor_site', '$vendor_sub_work' , '$vendor_qty', '$vendor_rate','$vendor_total' ,'$id', '$random' ,'$created_on', '1')";

		$sql = mysqli_query($con , $query);
	}


	if ($sql) {
		$msg="Vendor Assignment Updated Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
$pr_ides = $_GET['id'];
$sqll = mysqli_query($con,"select project_name from prj_order where id='$pr_ides'") or die(mysqli_error($con));
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Machinary/Tools :"; } else { echo "Machinary/Tools :" ;} ?>  Suryam Group</title>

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

		<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
		
		<!-- Calendar -->
		<script type="text/javascript" src="../../calendar/datepicker.js"></script>
		<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
		<!-- //Calendar -->
		<style>
/* The container */
.container {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 12px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

/* Hide the browser's default radio button */
.container input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}

/* Create a custom radio button */
.checkmark {
  position: absolute;
  top: 0;
  left: 0;
  height: 25px;
  width: 25px;
  background-color: #eee;
  border-radius: 50%;
}

/* On mouse-over, add a grey background color */
.container:hover input ~ .checkmark {
  background-color: #ccc;
}

/* When the radio button is checked, add a blue background */
.container input:checked ~ .checkmark {
  background-color: #2196F3;
}

/* Create the indicator (the dot/circle - hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

/* Show the indicator (dot/circle) when checked */
.container input:checked ~ .checkmark:after {
  display: block;
}

/* Style the indicator (dot/circle) */
.container .checkmark:after {
 	top: 9px;
	left: 9px;
	width: 8px;
	height: 8px;
	border-radius: 50%;
	background: white;
}
</style>
				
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
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $("#vend"); //Fields wrapper
    var add_button      = $("#add"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment

			
           $(wrapper).append('<br><br><div class="row"><div class="col-md-3"><div class="form-group"><label for="vendor_rate">Used for BM(Work)</label><select name="usedbm" id="usedbm" class="form-control"><option value="">---Select---</option><?php while($ro = mysqli_fetch_array($sqll)){$pjid = $ro['project_name'];$sqll = mysqli_query($con,"select id,type_of_work from prj_manpower_tow where id='$pjid'") or die(mysqli_error($con));while($ro = mysqli_fetch_array($sqll)){$tid = $ro['id'];$type_of_works = $ro['type_of_work'];}?><option value="<?php echo $tid; ?>"><?php echo $type_of_works; ?></option><?php } ?></select></div></div><div class="col-md-3"><div class="form-group"><label for="vendor_rate">Machinery Or Tools Name</label><select name="toolss" id="toolss" class="form-control"><option value="">---Select---</option><?php $sql2 = mysqli_query($con,"select id,toolname from prj_tool where id>'0'") or die(mysqli_error($con));while($ro2 = mysqli_fetch_array($sql2)){$tlid = $ro2['id'];$tlnm = $ro2['toolname'];?><option value="<?php echo $tlid;?>"><?php echo $tlnm; ?></option><?php } ?></select></div></div>	<div class="col-md-3"><div class="form-group"><label for="vendor_rate">UOM</label><input type="text" name="uom" id="uom" class="form-control" placeholder="** Only support number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57"></div></div></div>'); 
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

			$("#addv").click(function() {
		    	var z = y-1;
		    	//alert(z);
		      $("#vendor_id"+z).change(function() { 
		        var v_id = $(this).val();
		        //alert(v_id);
		        var p_id = <?php $pr = $_GET['id']; echo $pr; ?>;
		        //alert(p_id);
		        if(v_id != "") {
		          $.ajax({
		           	url:"getvendor_site.php", 
		            data:{vendor_id:v_id,prj:p_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#vendor_site"+z).html(resp);
		            }
		          });
		        } else {
		          $("#vendor_site"+z).html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });

					$(document).on("keyup", ".totalqty", function() {
						var sum = 0;
						$(".totalqty").each(function(){
						    sum += +$(this).val();
						});
						$("#cntqty").val(sum);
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
		
	  $("#show-me").hide();
	  $("#hide-me").hide();
  $('input[name=dpr]').click(function () {
    if (this.id == "vscope") {
        $("#show-me").show();
		$("#hide-me").hide();
    } else {
		 $("#show-me").hide();
        $("#hide-me").show();
    }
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Machinary/Tools :"; } else { echo "Machinary/Tools :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <?php
                    if(isset($_GET['id'])) {
                        $pr_ide = $_GET['id'];
                        $pque = mysqli_query($con,"SELECT project_name,unique_id from prj_order where id='$pr_ide'");
                        while($prjct_nm = mysqli_fetch_array($pque))
						{
							$pnmid = $prjct_nm['project_name'];
							$uid = $prjct_nm['unique_id'];
							
							$pque2 = mysqli_query($con,"SELECT pname from prj_project where id='$pnmid'");
							while($rr1 = mysqli_fetch_array($pque2))
							{
								$pnm = $rr1['pname'];	
							}	
						}
						$pque1 = mysqli_query($con,"SELECT sp_name from prj_order_details where unique_id='$uid'");
						while($rr = mysqli_fetch_array($pque1))
						{
							$sp_name = $rr['sp_name'];	
							
							$pque3 = mysqli_query($con,"SELECT spname from prj_subproject where id='$sp_name'");
							while($rr1 = mysqli_fetch_array($pque3))
							{
								$sppnm = $rr1['spname'];	
							}
							
						}
                    }else{
                        $pr_ided = $_GET['ven_id'];
                        $pqued = mysqli_query($con,"SELECT y.`pname` FROM `prj_order` x, `prj_project` y WHERE x.`id` = $pr_ided AND x.`project_name` = y.`id` ");
                        $prjct_nmd = mysqli_fetch_object($pqued);
                    }
                ?>

                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br>
				
				<div class="row">
				<div class="col-md-3">
				<input type="text" name="pnm" id="pnm" class="form-control" value="<?php echo $pnm; ?>" readonly>
				</div>
				<div class="col-md-3">
				<input type="text" name="pnm" id="pnm" class="form-control" value="<?php echo $sppnm; ?>" readonly>
				</div>
				</div><br>
				
				<div class="row">
				<div class="col-md-6">
				
                   <p style="border-left: 6px solid red; background-color: #A3E4D7; text-align:center; height:30px;">
					<label class="container">Vendor Scope
				    <input type="radio" name="dpr" id="vscope" value="Yes">
				    <span class="checkmark"></span>
				    </label>
					</p>
					<p style="border-left: 6px solid red; background-color: #A3E4D7; text-align:center; height:30px;">
				    <label class="container">Surya Scope
				    <input type="radio" name="dpr" id="suryscope" value="No">
				    <span class="checkmark"></span>
				    </label>
                   </p>					
                
				</div>
			
				</div><br><br>
						
				<div id="show-me">
			          	    <div class="row">
							<div class="col-md-12" style="text-align:right;">
							<input type="button" name="add" id="add" class="btn btn-info" value="+ADD">
							</div>
							</div><br><br>
				
							<div class="row">
							<div class="col-md-3">
							<div class="form-group">
							<label for="vendor_rate">Used for BM(Work)</label>
							<select name="usedbm" id="usedbm" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sqll = mysqli_query($con,"select project_name from prj_order where id='$pr_ide'") or die(mysqli_error($con));
							while($ro = mysqli_fetch_array($sqll))
							{
								$pjid = $ro['project_name'];
								
								$sqll = mysqli_query($con,"select id,type_of_work from prj_manpower_tow where id='$pjid'") or die(mysqli_error($con));
								while($ro = mysqli_fetch_array($sqll))
								{
									$tid = $ro['id'];
									$type_of_works = $ro['type_of_work'];
								}
								
								?>
								<option value="<?php echo $tid; ?>"><?php echo $type_of_works; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
							<div class="col-md-3">
							<div class="form-group">
							<label for="vendor_rate">Machinery Or Tools Name</label>
							<select name="toolss" id="toolss" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sql2 = mysqli_query($con,"select id,toolname from prj_tool where id>'0'") or die(mysqli_error($con));
							while($ro2 = mysqli_fetch_array($sql2))
							{
								$tlid = $ro2['id'];
								$tlnm = $ro2['toolname'];
								
								
								?>
								<option value="<?php echo $tlid;?>"><?php echo $tlnm; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
					
							<div class="col-md-3">
							<div class="form-group">
							<label for="vendor_rate">UOM</label>
							<input type="text" name="uom" id="uom" class="form-control" placeholder="** Only support number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-3">
							<div class="form-group">
							<label for="vendor_rate">Quantity</label>
							<input type="text" name="qty" id="qty" class="form-control" placeholder="** Only support number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-6">
							<div class="form-group">
							<label for="vendor_rate">Machinery Or Tools Specs</label>
							<textarea name="toolspecf" id="toolspecf" class="form-control"></textarea>
							</div>
							</div>

							
							</div>
							
							<div id="vend"></div>

				</div>
				<div id="hide-me">
				
				            <div class="row">
							<div class="col-md-12" style="text-align:right;">
							<input type="button" name="add" id="adds" class="btn btn-info" value="+ADD">
							</div>
							</div><br><br>
				
							<div class="row">
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Used for BM(Work)</label>
							<select name="usedbm1" id="usedbm1" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sqll = mysqli_query($con,"select project_name from prj_order where id='$pr_ide'") or die(mysqli_error($con));
							while($ro = mysqli_fetch_array($sqll))
							{
								$pjid = $ro['project_name'];
								
								$sqll = mysqli_query($con,"select id,type_of_work from prj_manpower_tow where id='$pjid'") or die(mysqli_error($con));
								while($ro = mysqli_fetch_array($sqll))
								{
									$tid = $ro['id'];
									$type_of_works = $ro['type_of_work'];
								}
								
								?>
								<option value="<?php echo $tid; ?>"><?php echo $type_of_works; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Machinery Or Tools Name</label>
							<select name="toolss1" id="toolss1" class="form-control">
							<option value="">---Select---</option>
							<?php 
							$sql2 = mysqli_query($con,"select id,toolname from prj_tool where id>'0'") or die(mysqli_error($con));
							while($ro2 = mysqli_fetch_array($sql2))
							{
								$tlid = $ro2['id'];
								$tlnm = $ro2['toolname'];
								
								
								?>
								<option value="<?php echo $tlid;?>"><?php echo $tlnm; ?></option>
								<?php
							}
							?>
							</select>
							</div>
							</div>
							
					
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">UOM</label>
							<input type="text" name="uom1" id="uom1" class="form-control" placeholder="** Only support number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Quantity</label>
							<input type="text" name="qty1" id="qty1" class="form-control" placeholder="** Only support number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Unit Rate</label>
							<input type="text" name="urat1" id="urat1" class="form-control" placeholder="** Only support number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-2">
							<div class="form-group">
							<label for="vendor_rate">Amount</label>
							<input type="text" name="amnt1" id="amnt1" class="form-control" placeholder="** Only support number format ......." onkeypress="return event.charCode >= 48 && event.charCode <= 57">
							</div>
							</div>
							
							<div class="col-md-6">
							<div class="form-group">
							<label for="vendor_rate">Machinery Or Tools Specs</label>
							<textarea name="toolspecf1" id="toolspecf1" class="form-control"></textarea>
							</div>
							</div>
							
							</div>
				            <div id="sur"></div>
				
				</div>

							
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
