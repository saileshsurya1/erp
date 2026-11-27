<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('function.php');  ?>
<?php require_once('../workflownotif.php');  ?>
<?php
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

$tranid = $_GET['id'];
	$igt = '';
	$csgt = '';
    $igtrcm = '';
	




$result = mysqli_query($con,"SELECT * FROM `transport_entry` WHERE `id`='$tranid' and status='2'"); 
while($fet=mysqli_fetch_object($result))
{
	
/*  `id`, `refno`, `cdat`, `enterby`, `empcode`, `invtype`, `invno`, `userdate`, `transporter`, `project`, `subproj`, `is_rcm_applicable`, `billstate`, `org`, `uniqids`, `descp_fin`, `descp_fin_dt`, `descp_fin_emp`, `descp_commr`, `descp_commr_dt`, `descp_commr_emp`, `updt`, `edt`, `eby`, `status` */
	
	
$idm = $fet->id;
$refno = $fet->refno;
$enterby = $fet->enterby;
$descpp = $fet->descpp;
$cdt = $fet->cdat;
$empcode = $fet->empcode;
$invtype = $fet->invtype;
$invno = $fet->invno;
$userdt = $fet->userdate;
$transporter = $fet->transporter;
$project = $fet->project;
$subproj = $fet->subproj;
$is_rcm_applicable = $fet->is_rcm_applicable;
$billstate = $fet->billstate;
$org = $fet->org;
$uniqid = $fet->uniqids;
$status = $fet->status;
$is_cancel = $fet->is_cancel;
$descp_commr = $fet->descp_commr;

    if($is_rcm_applicable == '1' || $is_rcm_applicable == '0')
	{
		$igtrcm = '';

	}
	else
	{
		$igtrcm = 'disabled="disabled";';
	}

	if($billstate != '20')
	{
		$igt = 'disabled="disabled";';

	}
	else
	{
		$csgt = 'disabled="disabled";';
	}

}

if($status!=2 || ($status==2 && $is_cancel==1)){
	header("location: view_transport.php?id=".$tranid."&stat=3");
	exit();
}

//$trns = getDtls($con,'transport_name','prj_transport','id',$transporter);

$edt = date('d-m-Y');
?>

<?php
$descp = "";
if(isset($_POST['submit'])){
	$created_on = date('Y-m-d H:i:s');	
    $uqid = $_POST['uqid'];
    $tblid = $_POST['tblid'];
    $invno = $_POST['invno'];
    $empcode = $_POST['empcode'];
    $descp_finance = $_POST['descp_finance'];	
	$query = mysqli_query($con,"UPDATE `transport_entry` SET descp_fin='$descp_finance',descp_fin_dt='$created_on',descp_fin_emp='$empid',updt='$created_on',status='3' where id='$tblid' and uniqids='$uqid'") or die(mysqli_error($con));

	if ($query) {
		//=========Work Flow Notification============
			$created_on= date('Y-m-d H:i:s');
			//$page_url="finance/transport_edit_finance.php?id=$tblid";
			$page_url="finance/vw_voucher_transport.php?uid=$uqid";
			$type_name="Transport Invoice"; 
			$msg=$type_name." (".$invno.") is Finally Approved.";
			$apprv_id=$empcode;
			saveNotice($con,$tblid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);			
		//=========Work Flow Notification============
		?>
		<script>
		alert('2nd step assigned Successfully......');
		document.location = "mngtransinvproc.php";
		</script>
		<?php
	}
}

if(isset($_POST['cnclsbmt'])){
	$tblid = $_POST['tblid'];
	$uqid = $_POST['uqid'];
	$invno = $_POST['invno'];
	$empcode = $_POST['empcode'];
	$descp_finance = $_POST['descp_finance'];
	$cancel_by = $_SESSION['ERP_SESS_ID'];
	$cancel_date = date("Y-m-d");
	$query = mysqli_query($con,"UPDATE `transport_entry` SET descp_fin='$descp_finance',descp_fin_dt='$cancel_date',is_cancel=1,cancel_by=$cancel_by, cancel_date='$cancel_date', cinvno=invno, invno=NULL WHERE id='$tblid' AND uniqids='$uqid'") or die(mysqli_error($con));
	if ($query) {
		//=========Work Flow Notification============
			$created_on= date('Y-m-d H:i:s');
			//$page_url="finance/transport_edit_finance.php?id=$tblid";
			$page_url="finance/vw_voucher_transport.php?uid=$uqid";
			$type_name="Transport Invoice"; 
			$msg=$type_name." (".$invno.") is Cancelled.";
			$apprv_id=$empcode;
			saveNotice($con,$tblid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);			
		//=========Work Flow Notification============
		?>
		<script>
			alert('Transport Voucher Cancelled successfully.');
			document.location = "mngtransinvproc.php";
		</script>
	<?php }
}

?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Transport Update : Suryam Group</title>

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
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
		<link rel="shortcut icon" href="images/favicon.png" />
		<style type="text/css">
			label{
				text-align: center;
			}
			table#aptbl>tbody>tr>td{padding: 2px;}
			.form-control {padding: 5px 2px;}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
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
</script>

<script>
    /*$(function () {
        $('#dtt').datetimepicker({format:'YYYY-MM-DD'});
    });*/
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
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
					<div class="col-md-10">
					    <h4 class="page-header"><b>Transport 2nd Stage Approval</b></h4>
					</div>
					<div class="col-md-2" style="padding-top: 35px;" align="right">
					    <a class="btn btn-warning" href="mngtransinvproc.php" style="font-weight: 600;">Transport Voucher List</a>
					</div>
                </div>

                
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  

				
				<!-- <span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span><br><br> -->

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; } 
				?>
			<form name="form" method="post" class="forms-sample">
	           	<input type="hidden" name="uqid" id="uqid" value="<?php echo $uniqid; ?>">
	           	<input type="hidden" name="tblid" id="tblid" value="<?php echo $idm; ?>">
	           	<input type="hidden" name="empcode" value="<?php echo $empcode; ?>">
	           	<input type="hidden" name="invno" value="<?php echo $invno; ?>">

					<div class="fieldVendor">
					
						<div class="col-lg-12">	

						<!--	<div class="col-lg-3">
							 <div class="form-group">
							   <label for="empcode">Emp Code</label>
						       <input type="text" name="empcode" id="empcode" class="form-control" value="<?php echo $empcode; ?>" readonly>
							 </div>
							</div>  --> 
							
						<!--	<div class="col-lg-3">
							 <div class="form-group">
							   <label for="invtp">Invoice Type</label>
							   	<select name="invtp" id="invtp" class="form-control" style="pointer-events:none;" readonly>
								<option value="">--- Select ---</option>
								<option value="Transport"<?php if($invtype =="Transport"){echo 'selected';} ?>><?php echo $invtype; ?></option>
								</select>
							 </div>
							</div> -->
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="invno">Invoice No.</label>
						       <input type="text" name="invno" id="invno" class="form-control" placeholder="Invoice No. ....." value="<?php echo $invno; ?>" readonly>
							 </div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="dtt">Invoice Date</label>
						       <input type="text" name="dtt" id="dtt" class="form-control" placeholder="DD-MM-YYYY" value="<?php echo date("d-m-Y",strtotime($userdt)); ?>" required readonly>
							 </div>
							</div>
							
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="transporter">Transporter Name</label>
						      	<select name="transporter" id="transporter" class="form-control" style="pointer-events:none;" readonly>
								<option value="">Select Transporter</option>
							<?php
								$matts = "SELECT * FROM `prj_transport` WHERE `status`= '1' order by transport_name";
								$ftchmatts = mysqli_query($con,$matts); 
								while ($rowmts = mysqli_fetch_object($ftchmatts)) {
								$trid=$rowmts->id;
								$trnm=$rowmts->transport_name;
							 ?>
							<option value="<?php echo $trid; ?>"<?php if($trid ==$transporter){echo 'selected';} ?>><?php echo $trnm; ?></option>
								<?php
								} 
								?>
							</select>
							 </div>
							</div>
							
										
							
							
							<div class="col-lg-3">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
						          
								   <select name="pr_id" id="pr_id" class="form-control" onchange="getSubProj(this.value)" style="pointer-events:none;" readonly>
									<option value="">Select Project</option>
								  <?php
								  $matt1 = "SELECT * FROM `prj_project` WHERE `status`= '1'";
								  $ftchmatt1 = mysqli_query($con,$matt1);
								  while ($rowmt1 = mysqli_fetch_object($ftchmatt1)) {
									  $pridd = $rowmt1->id;
									  $prnmm = $rowmt1->pname;
							      ?>
								<option value="<?php echo $pridd; ?>"<?php if($pridd ==$project){echo 'selected';} ?>><?php echo $prnmm; ?></option>
										<?php
										} 
										?>
									</select>
								  
								</div>
							</div>
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="subproj">Sub Project</label>
						        <div id="loadsubproj">
								<select name="subproj" id="subproj" class="form-control" style="pointer-events:none;" readonly>
								<option value="">Select Sub Project</option>
							   <?php 
								$mattsw = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE pid='$project' AND `status`= '1'");
								while ($rowmsw = mysqli_fetch_object($mattsw))
								{ 
								$spid = $rowmsw->id;
								$spname = $rowmsw->spname;
                                
								?>
								
								<option value="<?php echo $spid; ?>"<?php if($spid ==$subproj){echo 'selected';} ?>><?php echo $spname; ?></option>

                               <?php
							   
								}

								?>
								</select>
								</div>
							 </div>
							</div>	
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="is_rcm_applicable">Is RCM Applicable</label>
					
								<select name="is_rcm_applicable" id="is_rcm_applicable" class="form-control" onchange="getDtls()" style="pointer-events:none;" readonly>
								<option value="">--- Select ---</option>
								<option value="1"<?php if($is_rcm_applicable =="1"){echo 'selected';} ?>>Yes</option>
								<option value="0"<?php if($is_rcm_applicable =="0"){echo 'selected';} ?>>No</option>
								<option value="2"<?php if($is_rcm_applicable =="2"){echo 'selected';} ?>>Normal</option>
								</select>
								
							 </div>
							</div>
							
								<div class="col-lg-3">
							 <div class="form-group">
							   <label for="billstate">Billing State</label>
							    
								<select name="billstate" id="billstate" class="form-control" onchange="getDtls()" style="pointer-events:none;" readonly>
								<option value="">--- Select ---</option>
								  <?php
								  $matt11 = "SELECT * FROM `prj_state` WHERE `status`= '1'";
								  $ftchmatt11 = mysqli_query($con,$matt11);
								  while ($rowmt11 = mysqli_fetch_object($ftchmatt11)) {
									  $blstid = $rowmt11->id;
									  $blstnm = $rowmt11->sname;
							      ?>
									
									<option value="<?php echo $blstid; ?>"<?php if($blstid ==$billstate){echo 'selected';} ?>><?php echo $blstnm; ?></option>
										<?php
										} 
										?>
								</select>
								
							 </div>
							</div>
							
								<div class="col-lg-3">
							 <div class="form-group">
							   <label for="jobordr">Organization</label>
						        <div id="org">
								<select name="orgs" id="orgs" class="form-control" style="pointer-events:none;" readonly>
								<option value="">---Select Org---</option>
								<?php 
								$sqs = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
								while($rsm = mysqli_fetch_array($sqs))
								{
									$idds = $rsm['id'];
									$organisation = $rsm['organisation'];
									?>
									<option value="<?php echo $idds; ?>"<?php if($idds ==$org){echo 'selected';} ?>><?php echo $organisation; ?></option>
									<?php
								}
								?>
								</select>
								</div>
							 </div>
							</div>

							<div class="col-lg-3">         
							 <div class="form-group">
							   <label for="enteredby">Entered By</label>
						       <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $enterby; ?>">
							 </div>
							</div>
							
							</div>
							
							
						 
							
							</div>
					

					<div class="col-lg-12" style="padding: 0px 27px;">
							<div class="table-responsive">
							<table id="aptbl" width="100%" class="table table-bordered" border="1">
							<tr>
							<th width="27%">T.charges</th>
							<th width="8%">HSN</th>
							<th width="8%">Qty</th>
							<th width="8%">Rate</th>
							<th width="8%">Amount</th>
							<th width="5%">IGST %</th>
							
							<th width="5%">CGST %</th>
							
							<th width="5%">SGST %</th>
							<th width="8%">GST Amount</th>
							<th width="8%">Total</th>
							
							</tr>
							
							
							
							<?php
						   $amntt = 0;
						   $totalamnts = 0;
						   $gsttot = 0;
							$sq = mysqli_query($con,"select * from transport_details where uniqids='$uniqid' and status='1'") or die(mysqli_error($con));
							$totcnt = mysqli_num_rows($sq);						
							for ($i=0; $i<$totcnt; $i++) {
								$fet = mysqli_fetch_object($sq);
								$uniqids = $fet->uniqids;
								$transportig_charg = $fet->transportig_charg;
								$hsn = $fet->hsn;
								$qty = $fet->qty;
								$rt = $fet->rt;
								$amnt = $fet->amnt;
								$igst = $fet->igst;
								$igstamnt = $fet->igstamnt;
								$cgst = $fet->cgst;
								$cgstamnt = $fet->cgstamnt;
								$sgst = $fet->sgst;
								$sgstamnt = $fet->sgstamnt;
								$totalamnt = $fet->totalamnt;
	                            $amntt = $amntt + $amnt;
	                            $amnt=number_format((float)$amnt, 2, '.', '');
	                            $amntt=number_format((float)$amntt, 2, '.', '');
	                            $totalamnts = $totalamnts + $totalamnt;
								$gsttot = $igstamnt + $cgstamnt + $sgstamnt;
	                            $gsttot=number_format((float)$gsttot, 2, '.', '');								
	                            $totalamnt=number_format((float)$totalamnt, 2, '.', '');								
	                            $totalamnts=number_format((float)$totalamnts, 2, '.', '');								
								$transportig_charg_name='';
								if (is_numeric($transportig_charg)) {
									$getbmsqr = mysqli_query($con, "Select * FROM `fin_grouping_subtype` where id='$transportig_charg'"); 
									while ($fthbms = mysqli_fetch_object($getbmsqr)){
										$transportig_charg_name = $fthbms->subtypenm;
										$transportig_charg_name=ucwords(strtolower($transportig_charg_name));
									} 
								} ?>							
								<tr>
									<td>
										<input type="hidden" name="transportig_charg[]" class="form-control" value="<?php echo $transportig_charg; ?>">
										<!-- <input type="text" class="form-control" value="<?php //echo $transportig_charg_name; ?>" style="pointer-events:none;" readonly> -->
										<textarea class="form-control" rows="1" style="resize:none;" readonly><?=$transportig_charg_name?></textarea>
									</td>
									<td>
									<input type="text" name="hsn[]" id="hsn" class="form-control" value="<?php echo $hsn; ?>" style="pointer-events:none;" readonly>
									</td>
									<td> 
									<input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" value="<?php echo $qty; ?>" style="pointer-events:none;" readonly>
									</td>
									<td> 
									<input type="text" name="rt[]" id="rt" class="form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" value="<?php echo $rt; ?>" style="pointer-events:none;" readonly>
									</td>
									<td> 
									<input type="text" name="amnt[]" id="amnt" class="form-control" value="<?php echo $amnt; ?>" style="pointer-events:none;text-align: right;" readonly>
									</td>
									<td>
										<input type="text" name="igst[]" class="form-control" readonly value="<?=$igst?>">
										<input type="hidden" name="igstamnt[]" <?=$csgt?> <?=$igtrcm?> value="<?=$igstamnt?>">

										<!-- <select name="igst[]" id="igst" class="form-control" <?php echo $csgt; ?> <?php echo $igtrcm; ?> onchange="getgValues()" style="pointer-events:none;" readonly>
										<option value="">Select</option>
										<?php /*$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con)); 
										while($rsm = mysqli_fetch_array($sqs)){ 
										$intstrate = $rsm['intstrate']; 
										$gstslab = $rsm['gstslab']; 
										$intstrate = (int)($intstrate); 
										?> 
										<option value="<?php echo $intstrate; ?>"<?php if($intstrate == $igst){echo 'selected';}?>><?php echo $gstslab; ?></option>
										<?php }*/ ?> 
										</select> -->
									</td>
									
									
									
									<td>
										<input type="text" name="cgst[]" class="form-control" readonly value="<?=$cgst?>">
										<input type="hidden" name="cgstamnt[]" <?=$igt?> <?=$igtrcm?> value="<?=$cgstamnt?>">
										<!-- <select name="cgst[]" id="cgst" class="form-control" <?php echo $igt; ?> <?php echo $igtrcm; ?> onchange="getgValues()" style="pointer-events:none;" readonly>
										<option value="">Select</option> 
										<?php 
										/*$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con)); 
										while($rsm = mysqli_fetch_array($sqs)){ 
										$intstrate2 = $rsm['intstrate']; 
										$gstslab = $rsm['gstslab']; ?> 
										<option value="<?php echo $intstrate2; ?>"<?php if($intstrate2 == $cgst){echo 'selected';}?>><?php echo $gstslab; ?></option> 
										<?php }*/ ?>
										</select> -->
									</td> 			
									<td>
										<input type="text" name="sgst[]" class="form-control" readonly value="<?=$sgst?>">
										<input type="hidden" name="sgstamnt[]" <?=$igt?> <?=$igtrcm?> value="<?=$sgstamnt?>">
										<!-- <select name="sgst[]" id="sgst" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="form-control" onchange="getgValues()" style="pointer-events:none;" readonly> 
										<option value="">Select</option>
										<?php /*$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con)); 
										while($rsm = mysqli_fetch_array($sqs)){ 
										$intstrate1 = $rsm['intstrate']; 
										$gstslab = $rsm['gstslab']; 
										?>
										<option value="<?php echo $intstrate1; ?>" <?php if($intstrate1 == $sgst){echo 'selected';}?>><?php echo $gstslab; ?></option>
										<?php }*/ ?> 
										</select> -->
									</td>
									<td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" value="<?php echo $gsttot; ?>" style="text-align: right;" readonly></td>
									<td>
									<input type="text" name="totalamnt[]" id="totalamnt" class="form-control" value="<?php echo $totalamnt; ?>" style="pointer-events:none;text-align: right;" readonly>
									</td>
						
								</tr>							
						  	<?php } ?>
						  	<tr>
							  	<td colspan="4" style="text-align:right;"><strong>Total Amount</strong></td>
							  	<td><div><input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt" value="<?php echo $amntt; ?>"><input type="hidden" name="amtm" id="amtm" value="<?php echo $amntt; ?>"></div></td>
							  	<td colspan="4" style="text-align:right;"><strong>Grand Total</strong></td>
							  	<td><div><input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam" value="<?php echo $totalamnts; ?>"><input type="hidden" name="tammm" id="tammm" value="<?php echo $totalamnts; ?>"></div></td>
						  	</tr>						   
						</table>
					</div>					
					</div>
				</div>
				<div class="col-lg-12">
					<strong>Initial Description :</strong>
		        	<textarea name="descp" id="descp" readonly class="form-control"><?php echo $descpp; ?></textarea>
				</div>
				<div class="col-lg-12" style="margin-top:20px;">
					<strong>Commercial Description :</strong>
		        	<textarea name="descp" id="descp" readonly class="form-control"><?php echo $descp_commr; ?></textarea>
				</div>
						
			    <div class="col-lg-12" style="margin-top:20px;">
			    	<strong>Finance Description :</strong>
		        	<textarea name="descp_finance" id="descp_finance" class="form-control" placeholder="Please add some description here............"></textarea>
				</div>

				<div class="col-lg-9" style="padding-top:10px;">
					<div id="errordiv">
						<strong style="float:right;color:red;font-size:14px;margin-top:5px;" id="errormsg"></strong>
					</div>
				</div> 
				<div class="col-lg-2" style="padding-top:10px;">
					<input type="submit" name="cnclsbmt" id="cnclsbmt" value="Cancel" class="btn btn-danger mr-2" style="float:right;" onclick="return cnfrmcncl()">
				</div>  
				<div class="col-lg-1" style="padding-top:10px;">
					<input type="submit" name="submit" id="submit" value="UPDATE" class="btn btn-success mr-2" style="float:right;" onclick="return cnfrmupdt()">
				</div>                          
			</form>
				<!-- <p style="padding-top:20px;">&nbsp;</p> -->
							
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

        <script>
        	function cnfrmupdt(){
        		var descp=$("#descp_finance").val();
        		if(descp ==''){
					$("#errormsg").html("! Please Enter Finance Description.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#descp_finance").focus();
					return false;
				}else return true;
        	}

        	function cnfrmcncl(){
        		var descp=$("#descp_finance").val();
        		if(descp ==''){
					$("#errormsg").html("! Please Enter Narration.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#descp_finance").focus();
					return false;
				}else if(confirm("Are you sure to Cancel the Voucher ?")){
        			return true;
        		}else{
        			return false;
        		}
        	}
        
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
		  
		  
		  
		  function getgValues(){
			  
			var igsts = 0;
            var cgsts = 0;
            var sgsts = 0;
            var amnts = 0;
            var totalamnt = 0;
            var igstamnts = 0;
            var cgstamnts = 0;
            var sgstamnts = 0;
            var valls = 0;
            var vallsq = 0;
            var totamt = 0;
            var totamts = 0;

            
            var obj = document.getElementsByTagName("*");

            for(var i=0; i<obj.length; i++) {
				
       		  if(obj[i].name == "amnt[]"){ 
                var amnts = obj[i].value;
				totamts  = (parseInt(totamts) + parseInt(amnts)).toFixed(2)   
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
			  
		

			  if(obj[i].name == "igstamnt[]") {
				  
                if(igsts > 0 && amnts > 0){
					
					
                   var vall = (amnts * igsts)/100;
				  
                   obj[i].value = vall.toFixed(2);
				    
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
			  if(obj[i].name == "cgstamnt[]") {
				  
                if(cgsts > 0 && amnts > 0){
					
					
                   var vall = (amnts * cgsts)/100;
				  
                   obj[i].value = vall.toFixed(2);
				    
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
			  if(obj[i].name == "sgstamnt[]") {
				  
                if(sgsts > 0 && amnts > 0){
					
					
                   var vall = (amnts * sgsts)/100;
				  
                   obj[i].value = vall.toFixed(2);
				   
                }
                else{
                  obj[i].value = 0;
                }
              }
			  
	          if(obj[i].name == "igstamnt[]"){ 
              var igstamnts = obj[i].value;  
              }
			  
			  if(obj[i].name == "cgstamnt[]"){ 
              var cgstamnts = obj[i].value;  
              }
			  
			  if(obj[i].name == "sgstamnt[]"){ 
              var sgstamnts = obj[i].value;  
              } 
			  
			   if(obj[i].name == "gstamnt[]") {

				  obj[i].value = 0;

                  var vallsq = (parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);

                   obj[i].value = vallsq;
              
			  }
	
               	  
				  if(obj[i].name == "totalamnt[]") {

				  obj[i].value = 0;

                  var valls = (parseInt(amnts) + parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);
				
                   obj[i].value = valls;
				   totamt  = (parseInt(totamt) + parseInt(valls)).toFixed(2);
			     }
            }
			
				  document.getElementById('amt').value  = totamts; //amt
			      document.getElementById('tam').value  = totamt; //tam
			
          }
		  
			
        
        </script>

    </body>
</html>
