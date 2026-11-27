<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

$edt = date('d-m-Y');
$cdt = date('Y-m-d');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

if(isset($_POST['submit'])) 
{  

    $refno = 0;
	$sqr = mysqli_query($con,"select * from transport_entry order by id desc") or die(mysqli_error($con));
	while($rrsr=mysqli_fetch_object($sqr))
	{
		$refno = $rrsr->refno;
	}
	$reff = $refno + 1;
	$created_on = date('Y-m-d H:i:s');                          
	$random = rand(100000,999999);

	$enteredby = $_POST['enteredby'];
	
	$empcode = $_POST['empcode'];
	$invtp = $_POST['invtp'];
	$invno = $_POST['invno'];
	$dtt = date('Y-m-d',strtotime($_POST['dtt']));
	$transporter = $_POST['transporter'];
	$pr_id = $_POST['pr_id'];
	$subproj = $_POST['subproj'];
	$is_rcm_applicable = $_POST['is_rcm_applicable'];
	$billstate = $_POST['billstate'];
	$org = $_POST['orgs'];

	$query = mysqli_query($con,"INSERT INTO `transport_entry` (refno,enterby,cdat,empcode,invtype,invno,userdate,transporter,project,subproj,is_rcm_applicable,billstate,org,uniqids,edt,eby,status) VALUES ('$reff', '$enteredby', '$cdt', '$empcode', '$invtp','$invno', '$dtt', '$transporter', '$pr_id', '$subproj', '$is_rcm_applicable', '$billstate', '$org', '$random', '$cdt', '$empid', '1')") or die(mysqli_error($con));
	

	
	$tra = count($_POST['transportig_charg']);            

	for ($i=0; $i < $tra ; $i++) { 
	

if(isset($_POST['transportig_charg'][$i])){$transportig_charg = $_POST['transportig_charg'][$i];}else{$transportig_charg = "";}
if(isset($_POST['hsn'][$i])){$hsn = $_POST['hsn'][$i];}else{$hsn = 0;}
if(isset($_POST['qty'][$i])){$qty = $_POST['qty'][$i];}else{$qty = 0;}
if(isset($_POST['rt'][$i])){$rt = $_POST['rt'][$i];}else{$rt = 0;}
if(isset($_POST['amnt'][$i])){$amnt = $_POST['amnt'][$i];}else{$amnt = 0;}
if(isset($_POST['igst'][$i])){$igst = $_POST['igst'][$i];}else{$igst = 0;}
if(isset($_POST['igstamnt'][$i])){$igstamnt = $_POST['igstamnt'][$i];}else{$igstamnt = 0;}
if(isset($_POST['sgst'][$i])){$sgst = $_POST['sgst'][$i];}else{$sgst = 0;}
if(isset($_POST['sgstamnt'][$i])){$sgstamnt = $_POST['sgstamnt'][$i];}else{$sgstamnt = 0;}
if(isset($_POST['cgst'][$i])){$cgst = $_POST['cgst'][$i];}else{$cgst = 0;}
if(isset($_POST['cgstamnt'][$i])){$cgstamnt = $_POST['cgstamnt'][$i];}else{$cgstamnt = 0;}
if(isset($_POST['totalamnt'][$i])){$totalamnt = $_POST['totalamnt'][$i];}else{$totalamnt = 0;}


		
    $query = "INSERT INTO `transport_details` (uniqids,transportig_charg,hsn,qty,rt,amnt,igst,igstamnt,cgst,cgstamnt,sgst,sgstamnt,totalamnt,edt,eby,status) VALUES ('$random','$transportig_charg','$hsn','$qty','$rt','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$totalamnt','$cdt','$empid','1')";

		$sql = mysqli_query($con , $query) or die(mysqli_error($con));
	}


	if ($sql) {
		$msg="Voucher Generated Successfully.";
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
       
        <title>Voucher Entry Transport : Suryam Group</title>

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
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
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


<?php
	$prj = "SELECT * FROM `prj_project` WHERE `status`= '1'";
	$ftchprj = mysqli_query($con,$prj); 
?>
<script>
function getSubProj(vvvs)
{
	$('#loadsubproj').load('get_sub1.php?pid='+vvvs).fadeIn('fast');
}
function getDtls()
{
	var billstate = "";
	var is_rcm_applicable = "";
	billstate = document.getElementById('billstate').value;
	is_rcm_applicable = document.getElementById('is_rcm_applicable').value;
	if(is_rcm_applicable == "" && billstate=="")
	{
		
		$('#getdtll').load('getdtls2.php').fadeIn('fast');
	}
	else if(is_rcm_applicable == "" && billstate!="")
	{
		$('#getdtll').load('getdtls2.php?bst='+billstate).fadeIn('fast');
	}
	else if(is_rcm_applicable != "" && billstate=="")
	{
		$('#getdtll').load('getdtls2.php?is_rcm_applicable='+is_rcm_applicable).fadeIn('fast');
	}
	else
	{
		$('#getdtll').load('getdtls2.php?is_rcm_applicable='+is_rcm_applicable+'&bst='+billstate).fadeIn('fast');
	}
	
	
	
	
	
	
  
	
}

</script>



<script>
	$(document).ready(function(){
		// enteredby empcode invtp invno  dtt  transporter pr_id  subproj is_rcm_applicable billstate org
		$("#submit").click(function(){		
			var invtp = $("#invtp").val();
			var invno = $("#invno").val();
			var dtt = $("#dtt").val();
			var transporter = $("#transporter").val();
			var pr_id = $("#pr_id").val();
			var subproj = $("#subproj").val();
			var is_rcm_applicable = $("#is_rcm_applicable").val();
			var billstate = $("#billstate").val();
			var orgs = $("#orgs").val();

			if( invtp ==''){
				$("#invtp").css("border","2px solid #ec1313");
				alert("Enter Invoice Type .........");
				$("#invtp").focus();
				return false;
			}
			
			
			if( invno ==''){
				$('#invno').css("border","2px solid #ec1313");

				$("#invtp").css("border","2px solid #5cb85c");
				alert("Please enter invoice no. ......");
				$("#invno").focus();
				return false;
			}
			
			/*if( dtt ==''){
			$('#dtt').css("border","1px solid #D3D3D3");

			$("#invtp").css("border","2px solid #5cb85c");
			$("#invno").css("border","2px solid #5cb85c");
			alert("Please enter Date ......");
			$("#dtt").focus();
			return false;
			}*/
			
			if( transporter ==''){
				$('#transporter').css("border","2px solid #ec1313");

				$("#invtp").css("border","2px solid #5cb85c");
				$("#invno").css("border","2px solid #5cb85c");
				//$("#dtt").css("border","2px solid #5cb85c");
				
				alert("Please select transporter ......");
				$("#transporter").focus();
				return false;
			}
			
			if(pr_id ==''){
				$('#pr_id').css("border","2px solid #ec1313");

				$("#invtp").css("border","2px solid #5cb85c");
				$("#invno").css("border","2px solid #5cb85c");
				//$("#dtt").css("border","2px solid #5cb85c");
				$("#transporter").css("border","2px solid #5cb85c");
				
				alert("Please select project ......");
				$("#pr_id").focus();
				return false;
			}
			
			
			
			/*if( subproj ==''){
			$('#subproj').css("border","2px solid #ec1313");

			$("#invtp").css("border","2px solid #5cb85c");
			$("#invno").css("border","2px solid #5cb85c");
			//$("#dtt").css("border","2px solid #5cb85c");
			$("#transporter").css("border","2px solid #5cb85c");
			$("#pr_id").css("border","2px solid #5cb85c");
			
			alert("Select Sub Project......");
			$("#subproj").focus();
			return false;
			}*/
			
			
			if( is_rcm_applicable ==''){
				$('#is_rcm_applicable').css("border","2px solid #ec1313");

				$("#invtp").css("border","2px solid #5cb85c");
				$("#invno").css("border","2px solid #5cb85c");
				//$("#dtt").css("border","2px solid #5cb85c");
				$("#transporter").css("border","2px solid #5cb85c");
				$("#pr_id").css("border","2px solid #5cb85c");
				
				
				alert("Is RCM Available ???");
				$("#is_rcm_applicable").focus();
				return false;
			}
		
			if( billstate ==''){
				$('#billstate').css("border","2px solid #ec1313");

				$("#invtp").css("border","2px solid #5cb85c");
				$("#invno").css("border","2px solid #5cb85c");
				//$("#dtt").css("border","2px solid #5cb85c");
				$("#transporter").css("border","2px solid #5cb85c");
				$("#pr_id").css("border","2px solid #5cb85c");
				$("#is_rcm_applicable").css("border","2px solid #5cb85c");
				
				alert("Billing State ..........");
				$("#billstate").focus();
				return false;
			}
		
			if( orgs ==''){
				$('#orgs').css("border","2px solid #ec1313");

				$("#invtp").css("border","2px solid #5cb85c");
				$("#invno").css("border","2px solid #5cb85c");
				//$("#dtt").css("border","2px solid #5cb85c");
				$("#transporter").css("border","2px solid #5cb85c");
				$("#pr_id").css("border","2px solid #5cb85c");
				$("#is_rcm_applicable").css("border","2px solid #5cb85c");
				$("#billstate").css("border","2px solid #5cb85c");
				
				alert("Select Organization ..........");
				$("#orgs").focus();
				return false;
			}else {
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

<script>
    $(function () {
        $('#dtt').datetimepicker({format:'DD-MM-YYYY'});
    });
</script>

<style>
          .glyphicon{
            line-height: 0 !important;
          }
        </style>


   </head>
    <body onload="getDtls()">

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Voucher Entry(Transport)</h4>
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
				<?php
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
				<input type="hidden" name="cntqty" id="cntqty">
					<div class="fieldVendor">
						<?php if(!isset($_GET['ven_id'])){ ?>
						<div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">
						
							<!-- <div class="col-lg-2">
								<div class="form-group">
									<label for="refno">Reference No.</label>
						          <input type="text" name="refno" id="refno" class="form-control" placeholder="Enter Reference No. .....">
								</div>
							</div>  --> 
							
							
						    <div class="col-lg-3">         
							 <div class="form-group">
							   <label for="enteredby">Entered By</label>
						       <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $cnnn; ?>">
							 </div>
							</div>
							
		

							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="empcode">Emp Code</label>
						       <input type="text" name="empcode" id="empcode" class="form-control" value="<?php echo $empid; ?>" readonly>
							 </div>
							</div>  
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="invtp">Invoice Type</label>
							   	<select name="invtp" id="invtp" class="form-control">
								<option value="">--- Select ---</option>
								<option value="Transport">Transport</option>
								</select>
							 </div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="invno">Invoice No.</label>
						       <input type="text" name="invno" id="invno" class="form-control" placeholder="Invoice No. .....">
							 </div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="dtt">Date</label>
						       <input type="text" name="dtt" id="dtt" class="form-control" placeholder="DD-MM-YYYY" required>
							 </div>
							</div>
							
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="transporter">Transporter Name</label>
						      	<select name="transporter" id="transporter" class="form-control">
								<option value="">Select Transporter</option>
							<?php
								$matts = "SELECT * FROM `prj_transport` WHERE `status`= '1'";
								$ftchmatts = mysqli_query($con,$matts); 
								while ($rowmts = mysqli_fetch_object($ftchmatts)) {
								$trid=$rowmts->id;
								$trnm=$rowmts->transport_name;
							 ?>

							<option value="<?php echo $trid; ?>"><?php echo $trnm; ?></option>
								<?php
								} 
								?>
							</select>
							 </div>
							</div>
							
							<div class="col-lg-3">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
						          <?php
								  $matt1 = "SELECT * FROM `prj_project` WHERE `status`= '1'";
								  $ftchmatt1 = mysqli_query($con,$matt1); 
							      ?>
								   <select name="pr_id" id="pr_id" class="form-control" onchange="getSubProj(this.value)">
									<option value="">Select Project</option>
										<?php while ($rowmt1 = mysqli_fetch_object($ftchmatt1)) { ?>
										<?php echo "<option value='" . $rowmt1->id ."'>" . $rowmt1->pname."</option>";
										} ?>
									</select>
								  
								</div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="subproj">Sub Project</label>
						        <div id="loadsubproj">
								<select name="subproj" id="subproj" class="form-control">
								<option value="">Select Sub Project</option>
								</select>
								</div>
							 </div>
							</div>	
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="is_rcm_applicable">Is RCM Applicable</label>
					
								<select name="is_rcm_applicable" id="is_rcm_applicable" class="form-control" onchange="getDtls()">
								<option value="">--- Select ---</option>
								<option value="1">Yes</option>
								<option value="0">No</option>
								<option value="2">Normal</option>
								</select>
								
							 </div>
							</div>
							
								<div class="col-lg-3">
							 <div class="form-group">
							   <label for="billstate">Billing State</label>
							      <?php
								  $matt11 = "SELECT * FROM `prj_state` WHERE `status`= '1'";
								  $ftchmatt11 = mysqli_query($con,$matt11); 
							      ?>
								<select name="billstate" id="billstate" class="form-control" onchange="getDtls()">
								<option value="">--- Select ---</option>
									<?php while ($rowmt11 = mysqli_fetch_object($ftchmatt11)) { ?>
										<?php echo "<option value='" . $rowmt11->id ."'>" . $rowmt11->sname."</option>";
										} ?>
								</select>
								
							 </div>
							</div>
							
								<div class="col-lg-3">
							 <div class="form-group">
							   <label for="jobordr">Organization</label>
						        <div id="org">
								<select name="orgs" id="orgs" class="form-control">
								<option value="">---Select Org---</option>
								<?php 
								$sqs = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
								while($rsm = mysqli_fetch_array($sqs))
								{
									$idds = $rsm['id'];
									$organisation = $rsm['organisation'];
									?>
									<option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
									<?php
								}
								?>
								</select>
								</div>
							 </div>
							</div>
							
							</div>

				
							<div id="getdtll">
					
							</div>

					
					<?php } ?>

					</div>

<div class="col-lg-12"><br>
   <input type="submit" name="submit" id="submit"
   value="submit" class="btn btn-success mr-2" style="float:right;">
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
