<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

if(isset($_POST['ratesbmt'])) // Add query
{  

    $refno = 0;
	$sqr = mysqli_query($con,"select * from fin_voucher order by id desc") or die(mysqli_error($con));
	while($rrsr=mysqli_fetch_object($sqr))
	{
		$refno = $rrsr->refno;
	}
	$reff = $refno + 1;
	$created_on = date('Y-m-d H:i:s');                          
	$random = rand(100000,999999);
	
	$enteredby = $_POST['enteredby'];
	$ddt = date('Y-m-d',strtotime($_POST['ddt']));
	$empcode = $_POST['empcode'];
	$invtp = $_POST['invtp'];
	$invno = $_POST['invno'];
	$dtt = date('Y-m-d',strtotime($_POST['dtt']));
	$vendnm = $_POST['vendnm'];
	$pr_id = $_POST['pr_id'];
	$jobordr = $_POST['jobordr'];
	$org = $_POST['org'];
	$billstate = $_POST['billstate'];
	
	$query = mysqli_query($con,"INSERT INTO `fin_voucher` (refno,enterby,cdt,empcode,invtype,invno,userdt,vendornm,projnm,joborder,org,uniqid,billstate) VALUES ('$reff', '$enteredby', '$ddt', '$empcode', '$invtp','$invno', '$dtt', '$vendnm', '$pr_id', '$jobordr', '$org', '$random', '$billstate')") or die(mysqli_error($con));
	
	
	$subprojs = count($_POST['subproj']);            

	for ($i=0; $i <$subprojs ; $i++) { 
		
if(isset($_POST['subproj'][$i])){$subproj = $_POST['subproj'][$i];}else{$subproj = "";}
if(isset($_POST['bm'][$i])){$bm = $_POST['bm'][$i];}else{$bm = 0;}
if(isset($_POST['wnm'][$i])){$wnm = $_POST['wnm'][$i];}else{$wnm = 0;}
if(isset($_POST['qty'][$i])){$qty = $_POST['qty'][$i];}else{$qty = 0;}
if(isset($_POST['rt'][$i])){$rt = $_POST['rt'][$i];}else{$rt = 0;}
if(isset($_POST['amnt'][$i])){$amnt = $_POST['amnt'][$i];}else{$amnt = 0;}
if(isset($_POST['igst'][$i])){$igst = $_POST['igst'][$i];}else{$igst = 0;}
if(isset($_POST['igstamnt'][$i])){$igstamnt = $_POST['igstamnt'][$i];}else{$igstamnt = 0;}
if(isset($_POST['sgst'][$i])){$sgst = $_POST['sgst'][$i];}else{$sgst = 0;}
if(isset($_POST['sgstamnt'][$i])){$sgstamnt = $_POST['sgstamnt'][$i];}else{$sgstamnt = 0;}
if(isset($_POST['cgst'][$i])){$cgst = $_POST['cgst'][$i];}else{$cgst = 0;}
if(isset($_POST['cgstamnt'][$i])){$cgstamnt = $_POST['cgstamnt'][$i];}else{$cgstamnt = 0;}
if(isset($_POST['totl'][$i])){$totl = $_POST['totl'][$i];}else{$totl = 0;}		
		
		
		
    $query = "INSERT INTO `fin_voucher_details` (voucher_uniqid,subproj,bm,wnm,qty,rt,amnt,igst,igstamnt,cgst,cgstamnt,sgst,sgstamnt,totl,date,created_by) VALUES ('$random','$subproj','$bm','$wnm','$qty','$rt','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$totl','$created_on','$empcode')";

		$sql = mysqli_query($con , $query) or die(mysqli_error($con));
	}


	if ($sql) {
		$msg="Voucher Generated Successfully.";
		//header( "refresh:3;url=view_orders.php" );
	}
}
?>

<?php
/*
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
}*/
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Voucher Entry : Suryam Group</title>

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

<?php
	$mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
	$ftchmat = mysqli_query($con,$mat); 
?>


<?php
	$prj = "SELECT * FROM `prj_project` WHERE `status`= '1'";
	$ftchprj = mysqli_query($con,$prj); 
?>
<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
  </script>
<script>

function projLoad(vv)
{
	$('#loadproj').load('get_project.php?id='+vv).fadeIn('fast');
}

function jobordLoad(vvv)
{
	var vndr = document.getElementById('vendnm').value;
	$('#loadjobord').load('get_joborder.php?vendnm='+vndr+'&pjid='+vvv).fadeIn('fast');
}

function getSubProj(vvvs,str)
{
	var vndr = document.getElementById('vendnm').value;
	var pr_id = document.getElementById('pr_id').value;
	$('#loadsub'+str).load('get_subproj.php?vendnm='+vndr+'&jrqid='+vvvs+'&prid='+pr_id).fadeIn('fast');
	//$('#loadsubs').load('get_subproj.php?vendnm='+vndr+'&jrqid='+vvvs+'&prid='+pr_id).fadeIn('fast');
}

</script>
<script>
function getDtls()
{
	var billstate = "";
	billstate = document.getElementById('billstate').value;
	if(billstate=="")
	{
		
		$('#getdtll').load('getdtls_vendor.php').fadeIn('fast');
	}
	else if(billstate != "")
	{
		$('#getdtll').load('getdtls_vendor.php?bst='+billstate).fadeIn('fast');
	}
	
}

</script>



<script>
/*
	$(document).ready(function(){
		
	$("#vendorsbmt").click(function(){
		
	var site_name = $("#site_name").val();
	var pr_id = $("#pr_id").val();
	var sp_id = $("#sp_id").val();
	var bm = $("#bm").val();
	var matid = $("#matid").val();
	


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
	}); */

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
        $('#dtt').datetimepicker({format:'YYYY-MM-DD'});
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
                        <h4 class="page-header">Voucher Entry</h4>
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

				<script>
					/*$(document).on("keyup", ".totalqty", function() {
						var sum = 0;
						$(".totalqty").each(function(){
						   sum += +$(this).val();
						});
						$("#cntqty").val(sum);
					});*/
				</script>

		
					<div class="fieldVendor">
						<?php if(!isset($_GET['ven_id'])){ ?>
						<div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">

						    <div class="col-lg-2">
							 <div class="form-group">
							   <label for="enteredby">Entered By</label>
						       <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $cnnn; ?>">
							 </div>
							</div>
							
								<div class="col-lg-2">
							 <div class="form-group">
							   <label for="ddt">Date</label>
						       <input type="text" name="ddt" id="ddt" class="form-control" value="<?php echo $edt; ?>" readonly>
							 </div>
							</div>	

							<div class="col-lg-2">
							 <div class="form-group">
							   <label for="empcode">Emp Code</label>
						       <input type="text" name="empcode" id="empcode" class="form-control" value="<?php echo $empid; ?>" readonly>
							 </div>
							</div>
							
							<div class="col-lg-2">
							 <div class="form-group">
							   <label for="invtp">Invoice Type</label>
						       <select name="invtp" id="invtp" class="form-control">
							   <!-- <option value="">---Select---<option> -->
							   <option value="Vendor">Vendor</option>
							   </select>
							 </div>
							</div>
							
							<div class="col-lg-2">
							 <div class="form-group">
							   <label for="invno">Invoice No.</label>
						       <input type="text" name="invno" id="invno" class="form-control" placeholder="Invoice No. .....">
							 </div>
							</div>
							
							<div class="col-lg-2">
							 <div class="form-group">
							   <label for="dtt">Date</label>
						       <input type="text" name="dtt" id="dtt" class="form-control">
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
							   <label for="vendnm">Vendor Name</label>
						      
							<?php
								$matt = "SELECT * FROM `prj_vendor` WHERE `status`= '1'";
								$ftchmatt = mysqli_query($con,$matt); 
							?>
							<select name="vendnm" id="vendnm" class="form-control" onchange="projLoad(this.value)">
								<option value="">Select Vendor</option>
								<?php while ($rowmt = mysqli_fetch_object($ftchmatt)) { ?>
								<?php echo "<option value='" . $rowmt->id ."'>" . $rowmt->vendor_name."</option>";
								} ?>
							</select>
							 </div>
							</div>
							
							<div class="col-lg-3">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
						           <div id="loadproj">
								   <select name="pr_id" id="pr_id" class="form-control">
									<option value="">Select Project</option>
									</select>
								   </div>
								</div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="jobordr">Job Order</label>
						        <div id="loadjobord">
								<select name="jobordr" id="jobordr" class="form-control">
								<option value="">Select Job-order</option>
								</select>
								</div>
							 </div>
							</div>
							
								<div class="col-lg-3">
							 <div class="form-group">
							   <label for="jobordr">Organization</label>
						        <div id="org">
								<select name="org" id="org" class="form-control">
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
        
          function getValues() {
            var qty = 0;
            var rate = 0;
            
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].name == "qty[]"){ 
                var qty = obj[i].value;
              }

              if(obj[i].name == "rt[]"){
                var rate = obj[i].value;
              }

              
              if(obj[i].name == "amnt[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty*rate).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }
            }
          }
		  
		  function getgValues() {
            var igsts = 0;
            var cgsts = 0;
            var sgsts = 0;
            var amnts = 0;
            
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
				
              if(obj[i].name == "amnt[]"){ 
                var amnts = obj[i].value;
              }
			  
			  if(obj[i].name == "igst[]"){ 
                var igsts = obj[i].value;
              }

              if(obj[i].name == "cgst[]"){
                var cgsts = obj[i].value;
              }  
			  
			  if(obj[i].name == "sgst[]"){
                var sgsts = obj[i].value;
              }

              
              if(obj[i].name == "totl[]") {
                if(igsts > 0 && cgsts > 0 && sgsts > 0){
					
					
                  var vall = (amnts * (parseInt(igsts) + parseInt(cgsts) + parseInt(sgsts))).toFixed(2);
				  
                  obj[i].value = ((vall/100)+parseInt(amnts)).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }
            }
          }
        
        </script>

    </body>
</html>
