<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php
	if(isset($_POST['invsbmt'])){

		$mat_id = $_GET['mat_id'];
		$uom = $_POST['uom'];
		$matching_id = $_GET['id'];
		$created_on = date('Y-m-d H:i:s');
  		$random = rand(100000,999999);
  		$inserted_by = $_SESSION['ERP_SESS_ID'];

  		$ins_qry = "INSERT INTO `pur_inventory`(`mat_id`, `uom`, `matching_id`, `unique_id`, `created_on`, `inserted_by`, `status`) VALUES ('$mat_id', '$uom', '$matching_id', '$random', '$created_on', '$inserted_by', '1')";
  		$sql = mysqli_query($con,$ins_qry);

  		if ($sql) {
    		if(isset($_POST['po_no'])){
      			$nm = count($_POST['po_no']);
      			for ($i=0; $i <$nm ; $i++) {

      				$po_no = $_POST['po_no'][$i];
      				$qty = $_POST['qty'][$i];
      				$cst_cntr = $_POST['cst_cntr'][$i];
      				$rate = $_POST['rate'][$i];
      				$gst = $_POST['gst'][$i];
      				$total = $_POST['total'][$i];

      				$new_ins = "INSERT INTO `pur_inventory_po`(`matching_id`, `unique_id`, `po_no`, `qty`, `cst_cntr`, `rate`, `gst`, `total`, `created_on`, `inserted_by`, `status`) VALUES ('$matching_id', '$random', '$po_no', '$qty', '$cst_cntr', '$rate', '$gst', '$total', '$created_on', '$inserted_by', '1')";
      				$new_sql = mysqli_query($con,$new_ins);
      			}
      		}
      	}

      	if($sql) {
		    $msg="Inventory Added Successfully.";
		    echo "<script>setTimeout('self.close()', 2000 )</script>";
		}
	} 
?>

<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['ed_id'])) { echo "Update Inventory Details :"; } else { echo "Inventory :" ;} ?> Suryam Group</title>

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

		    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
		    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
		     
		    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

		<!-- DATETIMEPICKER CDNs -->

		<!--Clock-->
		<script src="../../js/clock.js" type="text/javascript"></script>
		<!--//Clock-->

		<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

		<script>
			$(document).ready(function() { 
			  startclock ();
			})
		</script>

		<script>
			$(function () {
		    	$('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
		    });
		</script>

		<script>
            $(document).ready(function() {
                $("#po_no").change(function() { 
                  	var po_n = $(this).val();
                  	if(po_n != "") {
                    	$.ajax({
                      		url:"getcstcntr.php",
                      		data:{po_num:po_n},
                      		type:'POST',
                      		success:function(response) {
                        		var resp = $.trim(response);
                        		$("#cst_cntr").html(resp);
                      		}
                    	});
                  	}
                });
            });
        </script>

<?php
	$matid = $_GET['mat_id'];
	$fetcpo = mysqli_query($con,"SELECT x.`po_no` FROM `prj_po_order` x, `prj_quotation_material` y WHERE y.`matid` = $matid AND y.`unique_id` = x.`unique_id` AND x.`status`='1'"); 
?>

		<script>
			$(document).ready(function() {
			    var max_fields      = 100; //Maximum input boxes allowed
			    var wrapper         = $(".inventory_mat"); //Fields wrapper
			    var add_button      = $(".add"); //Add button ID
		   
		    	var x = 1; //initial text box count
		    	var y = 10;
		    	
		    	$(add_button).click(function(e){ //on add input button click
		        	e.preventDefault();
		        	if(x < max_fields){ //max input box allowed
		            	x++; //text box increment
					
		           		$(wrapper).append('<div class="col-lg-12 appends"><div class="col-lg-2"><div class="form-group"><select name="po_no[]" id="po_no'+y+'" class="form-control" required><option value="">Select PO</option> <?php while ($rowm = mysqli_fetch_object($fetcpo)) { echo '<option value="' . $rowm->po_no .'">'. $rowm->po_no.'</option>'; } ?> </select></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="qty[]" id="qty'+y+'" class="form-control" placeholder="Enter Qty" required></div></div><div class="col-lg-2"><div class="form-group"><select name="cst_cntr[]" id="cst_cntr'+y+'" class="form-control" required><option value="">----------------------</option></select></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="rate[]" id="rate'+y+'" class="form-control" placeholder="Enter Rate" onkeyup="getValues()" required></div></div><div class="col-lg-1"><div class="form-group"><input type="text" name="gst[]" id="gst'+y+'" class="form-control" placeholder="Enter GST" onkeyup="getValues()" required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="total[]" id="total" class="form-control" placeholder="Enter Total" onkeyup="getValues()" readonly required></div></div><button id="remove_fields" class="btn btn-xs btn-danger remove_fields" style="margin-top:2px;">X</button></div>');
				  
					}else{
						alert('Maximum '+max_fields+' groups are allowed.');
					}

					$("#po_no"+y).change(function() { 
						var z = y-1;
	                  	var po_n = $("#po_no"+z).val();
	                  	if(po_n != "") {
	                    	$.ajax({
	                      		url:"getcstcntr.php",
	                      		data:{po_num:po_n},
	                      		type:'POST',
	                      		success:function(response) {
	                        		var resp = $.trim(response);
	                        		$("#cst_cntr"+z).html(resp);
	                      		}
	                    	});
	                  	}
	                });

					y++;
		    	});
		   
		    	$(wrapper).on("click",".remove_fields", function(e){ //user click on remove text
		        	e.preventDefault(); 
					$(this).parent('.appends').remove(); x--;
		    	});
			});	
		</script>

		<script>
            // Form Validation
            $(document).ready(function(){
	            $("#invsbmt").click(function(){
		            var po_no = $("#po_no").val();
		            var qty = $("#qty").val();
		            var cst_cntr = $("#cst_cntr").val();
		            var rate = $("#rate").val();
		            var gst = $("#gst").val();

		            // Checking for Blank Fields.

		            if( po_no ==''){
			            $('#po_no').css("border","2px solid #ec1313");
			            alert("Select PO No");
			            $('#po_no').focus();
			            return false;
		            }
		            else if( qty ==''){
			            $('#po_no').css("border","1px solid #D3D3D3");

			            $('#qty').css("border","2px solid #ec1313");
			            alert("Enter Qty");
			            $('#qty').focus();
			            return false;
		            }

		            else if( cst_cntr ==''){
			            $('#po_no,#qty').css("border","1px solid #D3D3D3");

			            $('#cst_cntr').css("border","2px solid #ec1313");
			            alert("Select Cost Center");
			            $('#cst_cntr').focus();
			            return false;
		            }

		            else if( rate ==''){
			            $('#po_no,#qty,#cst_cntr').css("border","1px solid #D3D3D3");

			            $('#rate').css("border","2px solid #ec1313");
			            alert("Enter Rate");
			            $('#rate').focus();
			            return false;
		            }

		            else if( gst ==''){
			            $('#po_no,#qty,#cst_cntr,#rate').css("border","1px solid #D3D3D3");

			            $('#gst').css("border","2px solid #ec1313");
			            alert("Enter GST");
			            $('#gst').focus();
			            return false;
		            }

		            else {
		              return true;
		            }
	            });
            });

        </script>
	</head>

    <body>
        <div id="wrapper">
        	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

			   <?php require_once('../../header.php'); // include Header Portion ?>

			   <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['ed_id'])) { echo "Update Details :"; } else { echo "Inventory Entry :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->  

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>

			<form name="form" method="post" class="forms-sample">
				<fieldset>
					<div class="col-lg-12">
						<?php
							$mat = $_GET['mat_id'];

							$mat_query = mysqli_query($con,"SELECT `material_name`, `uom` FROM `prj_material` WHERE `id` = $mat ");
							$ftch_mat = mysqli_fetch_object($mat_query); 
						?>
	                    <div class="col-lg-3" style="margin-bottom: 20px;">
                        	<label for="material">Material Name</label>                                   
                            <input type="text" class="form-control" name="material" id="material" value="<?php echo $ftch_mat->material_name; ?>" readonly>
                        </div>
                        <div class="col-lg-1">
							<div class="form-group">
								<label for="uom">UOM</label>
								<input type="text" name="uom" id="uom" class="form-control" placeholder="Enter UOM" value="<?php echo $ftch_mat->uom; ?>" readonly>
							</div>
						</div>
                    </div>

                    <div class="inventory_mat">
                    	<div class="col-lg-12">
							<div class="col-lg-2">
								<div class="form-group">
									<label for="po_no">PO No</label>
									<select name="po_no[]" id="po_no" class="form-control">
										<option value="">Select PO</option>
										<?php
											$matid = $_GET['mat_id'];
											$fetcpo=mysqli_query($con,"SELECT x.`po_no` FROM `prj_po_order` x, `prj_quotation_material` y WHERE y.`matid` = $matid AND y.`unique_id` = x.`unique_id` AND x.`status`='1'"); 
											while ($getpo = mysqli_fetch_object($fetcpo))
												{ 
													echo '<option value="'. $getpo->po_no . '">' . $getpo->po_no .'</option>';
												}
										?>
									</select>
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<label for="qty">Qty</label>
									<input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Qty">
								</div>
							</div>

							<div class="col-lg-2">	
								<div class="form-group"> 
									<label for="cst_cntr">Cost Centre</label>
									<select name="cst_cntr[]" id="cst_cntr" class="form-control">
										<option value="">----------------------</option>
									</select>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="rate">Rate</label>
									<input type="text" name="rate[]" id="rate" class="form-control" placeholder="Enter Rate" onkeyup="getValues()">
								</div>
							</div>
							<div class="col-lg-1">
								<div class="form-group">
									<label for="gst">GST</label>
									<input type="text" name="gst[]" id="gst" class="form-control" placeholder="Enter GST" onkeyup="getValues()">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="total">Total</label>
									<input type="text" name="total[]" id="total" class="form-control" placeholder="Enter Total" onkeyup="getValues()" readonly>
								</div>
							</div>
							<div class="col-lg-1" style="margin-top: 25px;">
								<div class="form-group" id="add">
									<button id="addrem" class="btn btn-xs btn-primary add">+</button>
								</div>
							</div>	
						</div>
                    </div>
				</fieldset><br>

				<script>
				    function getValues() {
					    var rate = 0;
					    var gst = 0;
					    var obj = document.getElementsByTagName("input");
					            
					    for(var i=0; i<obj.length; i++) {
					        if(obj[i].name == "rate[]"){ 
					            var rate = obj[i].value;
					        }

					        if(obj[i].name == "gst[]"){
					            var gst = obj[i].value;
					        }

					        if(obj[i].name == "total[]") {
					            if(rate > 0 && gst > 0){
					               	var cln = (rate*gst)/100;
					               	var total = +rate+cln;
					                obj[i].value = total.toFixed(2);
					           	}
					            else{
					                obj[i].value = 0;
					            }
					        }
					    }
				    }
				</script>

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['ed_id'])){echo "upinvsbmt";} else{echo "invsbmt";}?>" id="invsbmt" value="<?php if(isset($_GET['ed_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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

