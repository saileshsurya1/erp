<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php
    $last_id_qry = mysqli_query($con,"SELECT `ref_no` FROM `pur_invoice` order by `id` DESC limit 1;");
    $count = mysqli_num_rows($last_id_qry);
                             
        if($count >= 1) {
            $get_last_id = mysqli_fetch_object($last_id_qry);
            $req_auto_id = $get_last_id->ref_no+1;
        } else {
            $req_auto_id = 1;
        }
?>

<?php
	if(isset($_POST['invcsbmt'])){

		$ref_no = $_POST['ref_no'];
		$invc_type = $_POST['invc_type'];
		$invc_no = $_POST['invc_no'];
		$invc_date = $_POST['invc_date'];
		$suplr_name = $_POST['suplr_name'];
		$organisation = $_POST['organisation'];
		$trns_amount = $_POST['trns_amount'];
		$trns_gst = $_POST['trns_gst'];
		$trns_total = $_POST['trns_total'];
		$insp_amount = $_POST['insp_amount'];
		$insp_gst = $_POST['insp_gst'];
		$insp_total = $_POST['insp_total'];
		$othr_amount = $_POST['othr_amount'];
		$othr_gst = $_POST['othr_gst'];
		$othr_total = $_POST['othr_total'];
		$mix_total = $_POST['mix_total'];
		$descp = $_POST['desc'];
		$created_on = date('Y-m-d H:i:s');
  		$random = rand(100000,999999);
  		$inserted_by = $_SESSION['ERP_SESS_ID'];

  		$ins_qry = "INSERT INTO `pur_invoice`(`ref_no`, `unique_id`, `invc_type`, `invc_no`, `invc_date`, `suplr_name`, `organisation`, `trns_amount`, `trns_gst`, `trns_total`, `insp_amount`, `insp_gst`, `insp_total`, `othr_amount`, `othr_gst`, `othr_total`, `mix_total`, `descp`, `created_on`, `inserted_by`, `status`) VALUES ('$ref_no', '$random', '$invc_type', '$invc_no', '$invc_date', '$suplr_name', '$organisation', '$trns_amount', '$trns_gst', '$trns_total', '$insp_amount', '$insp_gst', '$insp_total', '$othr_amount', '$othr_gst', '$othr_total', '$mix_total', '$descp', '$created_on', '$inserted_by', '1')";
  		$sql = mysqli_query($con,$ins_qry);

  		if ($sql) {
    		if(isset($_POST['matid'])){
      			$nm = count($_POST['matid']);
      			for ($i=0; $i <$nm ; $i++) {

      				$matid = $_POST['matid'][$i];
      				$qty = $_POST['qty'][$i];
      				$uom = $_POST['uom'][$i];
      				$amount = $_POST['amount'][$i];
      				$gst = $_POST['gst'][$i];
      				$total = $_POST['total'][$i];
      				$count_mat = $_POST['count_mat'][$i];
      				$matching_id = $ref_no.$count_mat;

      				$new_ins = "INSERT INTO `pur_invoice_mat`(`matching_id`, `unique_id`, `matid`, `qty`, `uom`, `amount`, `gst`, `total`, `created_on`, `inserted_by`, `status`) VALUES ('$matching_id', '$random', '$matid', '$qty', '$uom', '$amount', '$gst', '$total', '$created_on', '$inserted_by', '1')";
      				$new_sql = mysqli_query($con,$new_ins);
      			}
      		}
      	}

      	if($sql) {
		    $msg="Invoice Processed Successfully.";
		}
	} 
?> 

<!DOCTYPE html>

<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Invoice Details :"; } else { echo "Invoice :" ;} ?> Suryam Group</title>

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
			$(function() {
		    	$('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
		    });
		</script>

		<script>
		 	$(document).ready(function () {
		      	$('#matid').selectize({
		          sortField: 'text'
		      	});

		      	$("#matid").change(function() { 
			        var mat_id = $(this).val();
			        if(mat_id != "") {
			          $.ajax({
			           url:"getuomnew.php", 
			            data:{m_id:mat_id},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);
			              $("#uom").val(resp);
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
			    var wrapper         = $(".invc_mat"); //Fields wrapper
			    var add_button      = $(".add"); //Add button ID
		   
		    	var x = 1; //initlal text box count
		    	var y = 10;
		    	var a = 101;
		    	var b = 0;
		    	$(add_button).click(function(e){ //on add input button click
		        	e.preventDefault();
		        	if(x < max_fields){ //max input box allowed
		            	x++; //text box increment
					
		           		$(wrapper).append('<div class="col-lg-12 appends"><div class="col-lg-3"><div class="form-group"><select name="matid[]" id="matid'+y+'" class="form-control" required><option value="">Select Material</option><?php while ($rowm = mysqli_fetch_object($ftchmat)) { echo '<option value="'. $rowm->id . '">' . $rowm->material_name .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Qty" required><button name="invsbmt" id="invsbmt'+y+'" class="btn btn-success btn-xs">Inventory Entry</button></div></div><div class="col-lg-1"><div class="form-group"><input type="text" name="uom[]" id="uom'+y+'" class="form-control" readonly required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="amount[]" id="amount" class="form-control" onkeyup="getValues()" required></div></div><div class="col-lg-1"><div class="form-group"><input type="text" name="gst[]" id="gst" class="form-control" onkeyup="getValues()" required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="total[]" id="total" class="form-control" value="0" readonly><input type="hidden" name="count_mat[]" id="count_mat'+y+'" value="'+a+'"></div></div><button id="addrem" class="btn btn-danger btn-xs remove_fields" style="margin-top:2px;">X</button></div>');
				  
					}else{
						alert('Maximum '+max_fields+' groups are allowed.');
					}


					$("#matid"+y).selectize({
			          sortField: 'text'
			      	});

			      	$("#matid"+y).change(function() { 
			      		var z = y-1;
				        var mat_id = $("#matid"+z).val();
				        if(mat_id != "") {
				          $.ajax({
				           	url:"getuomnew.php", 
				            data:{m_id:mat_id},
				            type:'POST',
				            success:function(response) {
				              var resp = $.trim(response);
				              $("#uom"+z).val(resp);
				            }
				          });
				        }
			        });

			        $(document).on("click", "#invsbmt"+y, function(e) {
			        	e.preventDefault();
			        	var z = y-1;
						var ref = $("#ref_no").val();
						var cntmt = $("#count_mat"+z).val();
						//alert(cntmt);
						var mat = $("#matid"+z).val();

						url= "inventory_invc.php?id="+ref+cntmt+"&mat_id="+mat;
						window.open(url,'_blank');
					});
		        	
			        y++;
			        a++;
			        b++;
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
	            $("#invcsbmt").click(function(){
		            var invc_type = $("#invc_type").val();
		            var invc_no = $("#invc_no").val();
		            var invc_date = $("#invc_date").val();
		            var suplr_name = $("#suplr_name").val();
		            var organisation = $("#organisation").val();
		            var matid = $("#matid").val();
		            var qty = $("#qty").val();
		            var amount = $("#amount").val();
		            var gst = $("#gst").val();

		            // Checking for Blank Fields.

		            if( invc_type ==''){
			            $('#invc_type').css("border","2px solid #ec1313");
			            alert("Select Invoice Type");
			            $('#invc_type').focus();
			            return false;
		            }
		            else if( invc_no ==''){
			            $('#invc_type').css("border","1px solid #D3D3D3");

			            $('#invc_no').css("border","2px solid #ec1313");
			            alert("Enter Invoice No");
			            $('#invc_no').focus();
			            return false;
		            }

		            else if( invc_date ==''){
			            $('#invc_type,#invc_no').css("border","1px solid #D3D3D3");

			            $('#invc_date').css("border","2px solid #ec1313");
			            alert("Select Invoice Date");
			            $('#invc_date').focus();
			            return false;
		            }

		            else if( suplr_name ==''){
			            $('#invc_type,#invc_no,#invc_date').css("border","1px solid #D3D3D3");

			            $('#suplr_name').css("border","2px solid #ec1313");
			            alert("Enter Supplier Name");
			            $('#suplr_name').focus();
			            return false;
		            }

		            else if( organisation ==''){
			            $('#invc_type,#invc_no,#invc_date,#suplr_name').css("border","1px solid #D3D3D3");

			            $('#organisation').css("border","2px solid #ec1313");
			            alert("Enter Organization");
			            $('#organisation').focus();
			            return false;
		            }

		            else if( matid ==''){
			            $('#invc_type,#invc_no,#invc_date,#suplr_name,#organisation').css("border","1px solid #D3D3D3");

			            $('#matid').css("border","2px solid #ec1313");
			            alert("Select Material");
			            $('#matid').focus();
			            return false;
		            }

		            else if( qty ==''){
			            $('#invc_type,#invc_no,#invc_date,#suplr_name,#organisation,#matid').css("border","1px solid #D3D3D3");

			            $('#qty').css("border","2px solid #ec1313");
			            alert("Enter Qty");
			            $('#qty').focus();
			            return false;
		            }

		            else if( amount ==''){
			            $('#invc_type,#invc_no,#invc_date,#suplr_name,#organisation,#matid,#qty').css("border","1px solid #D3D3D3");

			            $('#amount').css("border","2px solid #ec1313");
			            alert("Enter Amount");
			            $('#amount').focus();
			            return false;
		            }

		            else if( gst ==''){
			            $('#invc_type,#invc_no,#invc_date,#suplr_name,#organisation,#matid,#qty,#amount').css("border","1px solid #D3D3D3");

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

            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

			   <?php require_once('../../header.php'); // include Header Portion ?>

			   <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Invoice Process :" ;} ?></h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the invoice.</span>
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
					<button onClick='javascript:location.href="view_invoice.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>

			<form name="form" method="post" class="forms-sample">

				<fieldset>
                    <legend><h5><b>Invoice Details:</b></h5></legend>

					<div class="col-lg-12">
	                    <div class="col-lg-3" style="margin-bottom: 20px;">
                        	<label for="ref_no">REF No</label>                        	                       
                            <input type="text" class="form-control" name="ref_no" id="ref_no" value="<?php echo $req_auto_id; ?>" readonly>
                        </div> 

						<div class="col-lg-3">	
							<div class="form-group"> 
								<label for="invc_type">Invoice Type</label>
								<select name="invc_type" id="invc_type" class="form-control">
									<option value="">Select Type</option>
									<option value="tax_invoice">Tax Invoice</option>
									<option value="debit_note">Debit Note</option>
									<option value="credit_note">Credit Note</option>
								</select>
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="invc_no">Invoice No</label>
								<input type="text" name="invc_no" id="invc_no" class="form-control" placeholder="Enter Invoice No">
							</div>
						</div>

						<div class="col-lg-3">
							<div class="form-group">
								<label for="invc_date">Date</label>
                              	<div class='input-group date' id='datetimepicker1'>
                                	<input type="text" class="form-control" name="invc_date" id="invc_date" required placeholder="Enter Date">
                                	<span class="input-group-addon">
                                  		<span class="glyphicon glyphicon-calendar"></span>
                                	</span>
                              	</div>
                            </div>
						</div>	
					</div>

					<div class="col-lg-12">
						<div class="col-lg-4">
							<label for="suplr_name">Supplier Name</label>
							<input type="text" name="suplr_name" id="suplr_name" class="form-control" placeholder="Enter Supplier Name">
						</div>

						<div class="col-lg-3">	
							<?php
	                            $sel = "SELECT * from prj_organisation WHERE status= '1' ORDER BY `organisation` ASC  ";
	                            $res = mysqli_query($con,$sel);
	                          ?>
                          	<div class="form-group">
                          		<label for="organisation">Organization</label>
                            	<select name="organisation" id="organisation" class="form-control">
                              		<option value="">Select Organisation Name</option>
                              		<?php while ($row = mysqli_fetch_array($res)) { ?>
                                	<?php echo "<option value='" . $row['id'] ."'>" . $row['organisation']."</option>";
                              		} ?>
                            	</select>
                          	</div>
						</div>
					</div>

				</fieldset>

				<fieldset>
                    <legend><h5><b>Material Details:</b></h5></legend>

                    <div class="invc_mat">
                    	<div class="col-lg-12">
	                    	<div class="col-lg-3">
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

			                <script>
			                	$(document).on("click", "#invsbmt", function(e) {
			                		e.preventDefault();
						    		var ref = $("#ref_no").val();
						    		var cntmt = $("#count_mat").val();
						    		var mat = $("#matid").val();

						    		url= "inventory_invc.php?id="+ref+cntmt+"&mat_id="+mat;
						    		window.open(url,'_blank');
								});
			                </script>

			                <div class="col-lg-2">
			                	<div class="form-group">
			                		<label for="qty">Quantity</label>
			                		<input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Qty">
			                		<button name="invsbmt" id="invsbmt" class="btn btn-success btn-xs">Inventory Entry</button>
			                	</div>
			                </div>

			                <div class="col-lg-1">
		                        <div class="form-group">
		                        	<label for="UOM">UOM</label>
		                        	<input type="text" name="uom[]" id="uom" class="form-control" readonly>
		                        </div>
		                    </div>

		                    <div class="col-lg-2">
		                        <div class="form-group">
		                        	<label for="amount">Amount</label>
		                        	<input type="text" name="amount[]" id="amount" class="form-control" onkeyup="getValues()">
		                        </div>
		                    </div>

		                    <div class="col-lg-1">
		                        <div class="form-group">
		                        	<label for="gst">GST</label>
		                        	<input type="text" name="gst[]" id="gst" class="form-control" onkeyup="getValues()">
		                        </div>
		                    </div>

		                    <div class="col-lg-2">
		                        <div class="form-group">
		                        	<label for="total">Total</label>
		                        	<input type="text" name="total[]" id="total" class="form-control" value="0" readonly>
									<input type="hidden" name="count_mat[]" id="count_mat" value="100">
		                        </div>
		                    </div>

		                    <div class="col-lg-1" style="margin-top: 25px;">
								<div class="form-group" id="add">
									<button id="addrem" class="btn btn-xs btn-primary add">+</button>
								</div>
							</div>
	                    </div>
                    </div>
                </fieldset>

                <fieldset>
                	<div class="col-lg-12">
                		<div class="col-lg-6">
                			<h5><b>Transportation</b></h5>
                		</div>
                		<div class="col-lg-2">
		                    <div class="form-group">
		                       	<!-- <label for="trns_amount">Amount</label> -->
		                        <input type="text" name="trns_amount" id="trns_amount" class="form-control" onkeyup="getTrns()">
		                    </div>
		                </div>

		                <div class="col-lg-1">
		                    <div class="form-group">
		                       	<!-- <label for="trns_gst">GST</label> -->
		                        <input type="text" name="trns_gst" id="trns_gst" class="form-control" onkeyup="getTrns()">
		                    </div>
		                </div>

		                <div class="col-lg-2">
		                    <div class="form-group">
		                       	<!-- <label for="trns_total">Total</label> -->
		                        <input type="text" name="trns_total" id="trns_total" class="form-control" onkeyup="getTrns()" value="0" readonly>
		                    </div>
		                </div>
                	</div>
                </fieldset>

                <fieldset>
                	<div class="col-lg-12">
                		<div class="col-lg-6">
                			<h5><b>Inspection</b></h5>
                		</div>
                		<div class="col-lg-2">
		                    <div class="form-group">
		                       	<!-- <label for="insp_amount">Amount</label> -->
		                        <input type="text" name="insp_amount" id="insp_amount" class="form-control" onkeyup="getInsp()">
		                    </div>
		                </div>

		                <div class="col-lg-1">
		                    <div class="form-group">
		                       	<!-- <label for="insp_gst">GST</label> -->
		                        <input type="text" name="insp_gst" id="insp_gst" class="form-control" onkeyup="getInsp()">
		                    </div>
		                </div>

		                <div class="col-lg-2">
		                    <div class="form-group">
		                       	<!-- <label for="insp_total">Total</label> -->
		                        <input type="text" name="insp_total" id="insp_total" class="form-control" onkeyup="getInsp()" value="0" readonly>
		                    </div>
		                </div>
                	</div>
                </fieldset>

                <fieldset>
                	<div class="col-lg-12">
                		<div class="col-lg-6">
                			<h5><b>Others</b></h5>
                		</div>
                		<div class="col-lg-2">
		                    <div class="form-group">
		                       	<!-- <label for="othr_amount">Amount</label> -->
		                        <input type="text" name="othr_amount" id="othr_amount" class="form-control" onkeyup="getOther()">
		                    </div>
		                </div>

		                <div class="col-lg-1">
		                    <div class="form-group">
		                       	<!-- <label for="othr_gst">GST</label> -->
		                        <input type="text" name="othr_gst" id="othr_gst" class="form-control" onkeyup="getOther()">
		                    </div>
		                </div>

		                <div class="col-lg-2">
		                    <div class="form-group">
		                       	<!-- <label for="othr_total">Total</label> -->
		                        <input type="text" name="othr_total" id="othr_total" class="form-control" onkeyup="getOther()" value="0" readonly>
		                    </div>
		                </div>
                	</div>
                </fieldset>

                <fieldset>
                	<div class="col-lg-12">
                		<div class="col-lg-9">
                			<h5><b>Total</b></h5>
                		</div>

		                <div class="col-lg-2">
		                    <div class="form-group">
		                       	<!-- <label for="othr_total">Total</label> -->
		                        <input type="text" name="mix_total" id="mix_total" class="form-control" readonly>
		                        <br>
		                        <input type="hidden" name="allttl" id="allttl" class="form-control">
		                    </div>
		                </div>
                	</div>
                </fieldset>

                <fieldset>
                	<div class="col-lg-6">
		                <div class="form-group">
		                    <label for="desc">Description</label>
		                    <textarea name="desc" id="desc" class="form-control" placeholder="Enter Description"></textarea>
		                </div>
                	</div>
                </fieldset>

                <script>
		          	function getValues() {
		            	var amount = 0;
		            	var gst = 0;
		            	var obj = document.getElementsByTagName("input");
		            
		            	for(var i=0; i<obj.length; i++) {
		              		if(obj[i].name == "amount[]"){ 
		                		var amount = obj[i].value;
		              		}

		              		if(obj[i].name == "gst[]"){
		                		var gst = obj[i].value;
		              		}

		              		if(obj[i].name == "total[]") {
		                		if(amount > 0 && gst > 0){
		                			var cln = (amount*gst)/100;
		                			var total = +amount+cln;
		                  			obj[i].value = total.toFixed(2);
		                		}
		                		else{
		                  			obj[i].value = 0;
		                		}
		              		}
		            	}
		          	}
		        
		        	function getTrns() {
		            	var trns_amount = 0;
		            	var trns_gst = 0;
		            	var obj = document.getElementsByTagName("input");
		            
		            	for(var i=0; i<obj.length; i++) {
		              		if(obj[i].name == "trns_amount"){ 
		                		var trns_amount = obj[i].value;
		              		}

		              		if(obj[i].name == "trns_gst"){
		                		var trns_gst = obj[i].value;
		              		}

		              		if(obj[i].name == "trns_total") {
		                		if(trns_amount > 0 && trns_gst > 0){
		                			var cln = (trns_amount*trns_gst)/100;
		                			var trns_total = +trns_amount+cln;
		                  			obj[i].value = trns_total.toFixed(2);
		                		}
		                		else{
		                  			obj[i].value = 0;
		                		}
		              		}
		            	}
		          	}

		          	function getInsp() {
		            	var insp_amount = 0;
		            	var insp_gst = 0;
		            	var obj = document.getElementsByTagName("input");
		            
		            	for(var i=0; i<obj.length; i++) {
		              		if(obj[i].name == "insp_amount"){ 
		                		var insp_amount = obj[i].value;
		              		}

		              		if(obj[i].name == "insp_gst"){
		                		var insp_gst = obj[i].value;
		              		}

		              		if(obj[i].name == "insp_total") {
		                		if(insp_amount > 0 && insp_gst > 0){
		                			var cln = (insp_amount*insp_gst)/100;
		                			var insp_total = +insp_amount+cln;
		                  			obj[i].value = insp_total.toFixed(2);
		                		}
		                		else{
		                  			obj[i].value = 0;
		                		}
		              		}
		            	}
		          	}

		          	function getOther() {
		            	var othr_amount = 0;
		            	var othr_gst = 0;
		            	var obj = document.getElementsByTagName("input");
		            
		            	for(var i=0; i<obj.length; i++) {
		              		if(obj[i].name == "othr_amount"){ 
		                		var othr_amount = obj[i].value;
		              		}

		              		if(obj[i].name == "othr_gst"){
		                		var othr_gst = obj[i].value;
		              		}

		              		if(obj[i].name == "othr_total") {
		                		if(othr_amount > 0 && othr_gst > 0){
		                			var cln = (othr_amount*othr_gst)/100;
		                			var othr_total = +othr_amount+cln;
		                  			obj[i].value = othr_total.toFixed(2);
		                		}
		                		else{
		                  			obj[i].value = 0;
		                		}
		              		}
		            	}
		          	}
		        </script>

		        <script>
		        	$(document).on("keyup", "#gst", function() {
			    		var sum = 0;
			    		$("[id='total']").each(function(){
			        		sum += +$(this).val();
			    		});
			    		$("#allttl").val(sum);
					});
		        </script>

		        <script>
		        	$(document).on("blur", "#gst,#trns_gst,#insp_gst,#othr_gst", function() {
					    var allttl = $("#allttl").val();
					    var trns_total = $("#trns_total").val();
					    var insp_total = $("#insp_total").val();
					    var othr_total = $("#othr_total").val();

					    var sum = +allttl+(+trns_total)+(+insp_total)+(+othr_total);
					    
					    $("#mix_total").val(sum);
					});
		        </script>


				<div class="col-lg-12">

				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upinvcsbmt";} else{echo "invcsbmt";}?>" id="invcsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">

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

