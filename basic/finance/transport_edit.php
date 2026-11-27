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
	




$result = mysqli_query($con,"SELECT * FROM `transport_entry` WHERE `id`='$tranid'"); 
while($fet=mysqli_fetch_object($result))
{
	
/*  `id`, `refno`, `cdat`, `enterby`, `empcode`, `invtype`, `invno`, `userdate`, `transporter`, `project`, `subproj`, `is_rcm_applicable`, `billstate`, `org`, `uniqids`, `descp_fin`, `descp_fin_dt`, `descp_fin_emp`, `descp_commr`, `descp_commr_dt`, `descp_commr_emp`, `updt`, `edt`, `eby`, `status` */
	
	
$idm = $fet->id;
$refno = $fet->refno;
$enterby = $fet->enterby;
$cdt = $fet->cdat;
$descpp = $fet->descpp;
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

    if($is_rcm_applicable == '0')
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

if($status!=1 || ($status==1 && $is_cancel==1)){
	header("location: view_transport.php?id=".$idm."&stat=2");
	exit();
}

//$bilstate=$db->shownamefromidAlt("bilstate","prj_transport","id=$transid AND tport_status='1' AND status='1' AND bilstate!=0");
$req = mysqli_query($con,"SELECT bilstate FROM prj_transport WHERE id='$transporter'"); 
while($res=mysqli_fetch_assoc($req)){
	$transbilstate=$res['bilstate'];
}

if($billstate=$transbilstate)$gsttype=2;
else $gsttype=1;
//echo"gst=".$gsttype;

//$trns = getDtls($con,'transport_name','prj_transport','id',$transporter);

$edt = date('d-m-Y');
?>

<?php
$descp = "";
if(isset($_POST['submit'])) {	
	//echo"<pre>";print_r($_POST);echo"</pre>";exit(); 
	$created_on = date('Y-m-d H:i:s');	
    $uqid = $_POST['uqid'];
    $tblid = $_POST['tblid'];
    $tam = $_POST['tam'];
    $descp = $_POST['descp'];
	$query = mysqli_query($con,"UPDATE `transport_entry` SET descp_commr='$descp',descp_commr_dt='$created_on',descp_commr_emp='$empid',updt='$created_on',status='2' where id='$tblid' and uniqids='$uqid'") or die(mysqli_error($con));	
    //$dels = mysqli_query($con,"delete from transport_details where uniqids='$uqid'") or die(mysqli_error($con));	
	$tra = count($_POST['transportig_charg']);
	if($tra>1){
		for ($i=1; $i < $tra ; $i++) {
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

			$query = "INSERT INTO `transport_details` (trans_inv_id,uniqids,transportig_charg,hsn,qty,rt,amnt,igst,igstamnt,cgst,cgstamnt,sgst,sgstamnt,totalamnt,edt,eby,status) VALUES ('$tblid','$uqid','$transportig_charg','$hsn','$qty','$rt','$amnt','$igst','$igstamnt','$cgst','$cgstamnt','$sgst','$sgstamnt','$totalamnt','$cdt','$empid','1')";
			$sql = mysqli_query($con , $query) or die(mysqli_error($con));
		}
	}	
	

	if ($query) {
		//=========Work Flow Notification============
			$created_on= date('Y-m-d H:i:s');
			$page_url="finance/transport_edit_finance.php?id=$tblid";
			$type_name="Transport Invoice"; 
			$msg=$type_name." ".$invno." is Pending for Finance Approval";
			$apprv_id="72";//srimanta
			saveNotice($con,$tblid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);			
		//=========Work Flow Notification============
		?>
		<script>
		alert('Assigned Successfully...........');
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
	$descp = $_POST['descp'];
	//$cancel_by = $_SESSION['ERP_SESS_ID'];
	$cancel_date = date("Y-m-d");
	$query = mysqli_query($con,"UPDATE `transport_entry` SET descp_commr='$descp',descp_commr_dt='$cancel_date',is_cancel=1,cancel_by=$empid, cancel_date='$cancel_date', cinvno=invno, invno=NULL WHERE id='$tblid' AND uniqids='$uqid'") or die(mysqli_error($con));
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

		<style>
			label{
				text-align: center;
			}
			table#aptbl>tbody>tr>td, table#aptbl>tfoot>tr>td{padding: 2px;}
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
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $("#aptbl"); //Fields wrapper
    var add_button      = $(".addrem"); //Add button ID
   	
	
	var vendnm = $("#vendnm").val();
	var pr_id = $("#pr_id").val();
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
	//$('#loadsub').load('get_subproj.php?vendnm='+vndr+'&jrqid='+vvvs+'&prid='+pr_id).fadeIn('fast');
        e.preventDefault();
		
		
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
      
		$(wrapper).append('<tr><td><select name="transportig_charg[]" class="tcharge form-control"><option value="">--Select--</option><?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'"); while ($fthbms = mysqli_fetch_object($getbmsqr)) { ?> <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option> <?php } ?></select></td><td><input type="text" name="hsn[]" class="hsn form-control"></td><td> <input type="text" name="qty[]" class="qty form-control" onkeyup="getValues(),getgValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td><td> <input type="text" name="rt[]" class="rt form-control" onkeyup="getValues(),getgValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57"></td><td> <input type="text" name="amnt[]" class="amnt form-control" style="text-align: right;" readonly></td><td><select name="igst[]" class="igst form-control" <?php echo $igtrcm; ?> <?php echo $csgt; ?> onchange="getgValues()"><option value="">Select</option><?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)){ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; $intstrate = (int)($intstrate); ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php } ?> </select></td><input type="hidden" name="igstamnt[]" <?php echo $igtrcm; ?> <?php echo $csgt; ?> class="igstamnt form-control"><td><select name="cgst[]" class="cgst form-control" <?php echo $igtrcm; ?> <?php echo $igt; ?> onchange="getgValues(this)"><option value="">Select</option> <?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)){ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option> <?php } ?></select></td> <input type="hidden" name="cgstamnt[]" <?php echo $igtrcm; ?> <?php echo $igt; ?> class="cgstamnt form-control"><td><select name="sgst[]" <?php echo $igtrcm; ?> <?php echo $igt; ?> class="sgst form-control" onchange="getgValues()" readonly style="pointer-events:none;"> <option value="">Select</option><?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)){ $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; ?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php } ?> </select></td><input type="hidden" name="sgstamnt[]" <?php echo $igtrcm; ?> <?php echo $igt; ?> class="sgstamnt form-control"><td><input type="text" name="gstamnt[]" class="gstamnt form-control" readonly></td><td><input type="text" name="totalamnt[]" class="totalamnt form-control" style="text-align: right;" readonly></td><td class="remove_field"><button class="btn btn-xs btn-danger" style="margin-top: 5px;">X</button></td></tr>');
		//getSubProj(jobordr,x);
		  
		}
else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
		 
		

    });
	
		$(wrapper).on("click",".remove_field", function(e){ 
        e.preventDefault(); 
		$(this).parent(wrapper).remove();
        //$(this).closest('.wrapper').remove();		
		getgValues();
		x--;
      });


		y++;
   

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
                        <h4 class="page-header"><b>Transport 1st Stage Approval</b></h4>
                    </div>
                    <div class="col-md-2" style="padding-top: 35px;" align="right">
                        <a class="btn btn-warning" href="mngtransinvproc.php" style="font-weight: 600;">Transport Voucher List</a>
                    </div>
                </div>                
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  

				
				<!-- <span style="float:right;">
					<a href="mngtransinvproc.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
				</span><br><br> -->

				<?php if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }  ?>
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
						       <input type="text" name="dtt" id="dtt" class="form-control" placeholder="DD-MM-YYYY" value="<?php echo date('d-m-Y', strtotime($userdt)); ?>" readonly>
							 </div>
							</div>
							
							
							<div class="col-lg-3">
							 <div class="form-group">
							   <label for="transporter">Transporter Name</label>
						      	<select name="transporter" id="transporter" class="form-control" onchange="gettransdtl(this.value)" style="pointer-events:none;" readonly>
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
					
							
							<div class="form-group" style="text-align:right;margin-right: 30px;" id="addre">
								<input type="button" id="addrem" class="btn btn-xs btn-primary addrem" value="+" style="font-weight: 600;">
							</div>
							
					<div class="col-lg-12" style="padding: 0px 27px;">
							<div class="table-responsive">
							<table id="aptbl" width="100%" class="table table-bordered" border="1">
								<thead>
									<tr>
										<th width="20%">T.charges</th>
										<th width="6%">HSN</th>
										<th width="8%">Qty</th>
										<th width="8%">Rate</th>
										<th width="8%">Amount</th>
										<th width="8%">IGST</th>
										
										<th width="8%">CGST</th>
										
										<th width="8%">SGST</th>
										<th width="8%">GST Tot.</th>
										<th width="8%">Total</th>
										<th width="3%">Action</th>
									</tr>
								</thead>
								<tbody>
							
							
							<?php
						   $amntt = 0;
						   $totalamnts = 0;
						   $gsttot = 0;
							$sq = mysqli_query($con,"select * from transport_details where uniqids='$uniqid' and status='1'") or die(mysqli_error($con));
							$totcnt = mysqli_num_rows($sq);

						
							for ($i=0; $i<$totcnt; $i++) {
							$fet = mysqli_fetch_object($sq);
							
							// `uniqids`, `transportig_charg`, `hsn`, `qty`, `rt`, `amnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `totalamnt`, `edt`, `udt`, `eby`, `status`
							
							$uniqids = $fet->uniqids;
							$transportig_charg = $fet->transportig_charg;
							$hsn = $fet->hsn;
							$qty = $fet->qty;
							$rt = $fet->rt;
							$amnt = $fet->amnt;

							if($is_rcm_applicable==1 && $igst==0)$chkigst=-1;
							else $chkigst=$igst;
							if($is_rcm_applicable==1 && $cgst==0)$chkcgst=-1;
							else $chkcgst=$cgst;
							if($is_rcm_applicable==1 && $sgst==0)$chksgst=-1;
							else $chksgst=$sgst;
							
							$igst = $fet->igst;
							$cgst = $fet->cgst;
							$sgst = $fet->sgst;
							$igstamnt = $fet->igstamnt;							
							$cgstamnt = $fet->cgstamnt;							
							$sgstamnt = $fet->sgstamnt;						
							
							$totalamnt = $fet->totalamnt;
                            $amntt = $amntt + $amnt;
                            $totalamnts = $totalamnts + $totalamnt;
							$gsttot = $igstamnt + $cgstamnt + $sgstamnt ;
							
							
							if (is_numeric($transportig_charg)) {
								$getbmsqr = mysqli_query($con, "Select * FROM `fin_grouping_subtype` where id='$transportig_charg'"); 
								while ($fthbms = mysqli_fetch_object($getbmsqr))
								{  
									//$transportig_charg = $fthbms->subtypenm;
									$transportig_charg_name = $fthbms->subtypenm;
									$transportig_charg_name=ucwords(strtolower($transportig_charg_name));
								} 
							}
							
							
							
							?>
							
			<tr>
			<td>
			<input type="text" class="form-control" value="<?php echo $transportig_charg_name; ?>" readonly>
			<input type="hidden" name="transportig_charg[]" class="tcharge form-control" value="<?php echo $transportig_charg; ?>">
			</td>
			<td>
			<input type="text" name="hsn[]" class="hsn form-control" value="<?php echo $hsn; ?>" style="pointer-events:none;" readonly>
			</td>
			<td> 
			<input type="text" name="qty[]" id="qty" class="qty form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" value="<?php echo $qty; ?>" style="pointer-events:none;" readonly>
			</td>
			<td> 
			<input type="text" name="rt[]" class="rt form-control" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" value="<?php echo $rt; ?>" style="pointer-events:none;" readonly>
			</td>
			<td> 
			<input type="text" name="amnt[]" class="amnt form-control" value="<?php echo $amnt; ?>" style="pointer-events:none;text-align: right;" readonly>
			</td>
			<td>
			<select name="igst[]" class="igst form-control" <?php echo $csgt; ?> <?php echo $igtrcm; ?> onchange="getgValues()" style="pointer-events:none;" readonly>
			<option value="">Select</option>
			<?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con)); 
			while($rsm = mysqli_fetch_array($sqs)){ 
			$intstrate = $rsm['intstrate']; 
			$gstslab = $rsm['gstslab']; 
			$intstrate = (int)($intstrate); 
			?> 
			<option value="<?php echo $intstrate; ?>"<?php if($chkigst>0 && $cgst==0 && $intstrate == $chkigst){echo 'selected';}else if($gsttype==1 && $intstrate==0 && $chkigst==0)echo'selected'; ?>><?php echo $gstslab; ?></option>
			<?php } ?> 
			</select>
			</td>
			
			<input type="hidden" name="igstamnt[]" <?php echo $csgt; ?> <?php echo $igtrcm; ?> class="igstamnt form-control" value="<?php echo $igstamnt; ?>" style="pointer-events:none;" readonly>
			
			<td>
			<select name="cgst[]" class="cgst form-control" <?php echo $igt; ?> <?php echo $igtrcm; ?> onchange="getgValues()" style="pointer-events:none;" readonly>
			<option value="">Select</option> 
			<?php 
			$sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con)); 
			while($rsm = mysqli_fetch_array($sqs)){ 
			$intstrate2 = $rsm['intstrate']; 
			$gstslab = $rsm['gstslab']; ?> 
			<option value="<?php echo $intstrate2; ?>"<?php if($chkcgst>0 && $igst==0 && $intstrate2 == $chkcgst){echo 'selected';}else if($gsttype==2 && $intstrate2==0 && $chkcgst==0)echo'selected'; ?>><?php echo $gstslab; ?></option> 
			<?php } ?>
			</select>
			</td> 
			
			<input type="hidden" name="cgstamnt[]" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="cgstamnt form-control" value="<?php echo $cgstamnt; ?>" style="pointer-events:none;" readonly>
			
			<td>
			<select name="sgst[]" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="sgst form-control" onchange="getgValues()" style="pointer-events:none;" readonly> 
			<option value="">Select</option>
			<?php $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con)); 
			while($rsm = mysqli_fetch_array($sqs)){ 
			$intstrate1 = $rsm['intstrate']; 
			$gstslab = $rsm['gstslab']; 
			?>
			<option value="<?php echo $intstrate1; ?>" <?php if($chksgst>0 && $igst==0 && $intstrate1 == $chksgst){echo 'selected';}else if($gsttype==2 && $intstrate1==0 && $chksgst==0)echo'selected'; ?>><?php echo $gstslab; ?></option>
			<?php } ?> 
			</select>
			</td>
			
			<input type="hidden" name="sgstamnt[]" <?php echo $igt; ?> <?php echo $igtrcm; ?> class="sgstamnt form-control" value="<?php echo $sgstamnt; ?>" style="pointer-events:none;" readonly>
			<td><input type="text" name="gstamnt[]" class="gstamnt form-control" value="<?php echo $gsttot; ?>" readonly></td>
			<td>
			<input type="text" name="totalamnt[]" class="totalamnt form-control" value="<?php echo $totalamnt; ?>" style="pointer-events:none;text-align: right;" readonly>
			</td>
			<!-- <td class="remove_field"><button class="btn btn-xs btn-danger" style="margin-top: 5px;">X</button>
			</td> -->
			</tr>
							
						  <?php 
						  
					
							}
			
						   ?>
						</tbody>
						<tfoot>
							<tr>
								<td colspan="4" style="text-align: right;padding-top:10px;"><strong>Total Amount</strong></td>
								<td width="20"><input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt" value="<?php echo $amntt; ?>"><input type="hidden" name="amtm" id="amtm" value="<?php echo $amntt; ?>"></td>
								<td colspan="4" style="text-align: right;padding-top:10px;"><strong>Grand Total</strong></td>
								<td width="20"><input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam" value="<?php echo $totalamnts; ?>"><input type="hidden" name="tammm" id="tammm" value="<?php echo $totalamnts; ?>"></td>
								<td></td>
							</tr>
						</tfoot>   
					</table>
	                <!-- <table width="100%" class="table table-bordered" border="1">
							<tr>
							<td width="30" style="text-align:right;">Total Amount :</td>
							<td width="20"><div><input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt" value="<?php echo $amntt; ?>"><input type="hidden" name="amtm" id="amtm" value="<?php echo $amntt; ?>"></div></td>
							<td width="30" style="text-align:right;">Grand Total :</td>
							<td width="20"><div><input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam" value="<?php echo $totalamnts; ?>"><input type="hidden" name="tammm" id="tammm" value="<?php echo $totalamnts; ?>"></div></td>
							</tr>
							</table> -->
					</div>
					
					
					
					
					
							</div>
					
					
					
					
					
					
					</div>
					
					
					
		<div class="col-lg-12">
			<strong>Initial Description :</strong>
        	<textarea class="form-control" style="float:right;" readonly><?=$descpp?></textarea>
		</div>
		<div class="col-lg-12" style="padding-top: 20px;">
			<strong>Commercial Description :</strong>
        	<textarea name="descp" id="descp" class="form-control" style="float:right;" placeholder="Please add some description here............"></textarea>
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
			<input type="submit" name="submit" id="submit" value="Approve" class="btn btn-success mr-2" style="float:right;" onclick="return cnfrmupdt()">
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

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <script>
        	function cnfrmupdt(){
        		var billstate='<?=$billstate?>';
        		var transbilstate='<?=$transbilstate?>';
        		var gsttype='';
        		if(billstate==transbilstate)gsttype=2;
        		else gsttype=1;
        		var descp=$("#descp").val();
        		var is_rcm_applicable=$("#is_rcm_applicable").val();
        		var issubprjempty=0;
        		var isbmempty=0;
        		var isqtyempty=0;
        		var isrtempty=0;
        		var isigstempty=0;
        		var iscgstempty=0;
        		var issgstempty=0;

				$(".tcharge").each(function (item) {
					var hsn=$(this).parent().parent().find('.hsn').val();
					var qty=$(this).parent().parent().find('.qty').val();
					var rt=$(this).parent().parent().find('.rt').val();
					var igst=$(this).parent().parent().find('.igst').val();
					var cgst=$(this).parent().parent().find('.cgst').val();
					var sgst=$(this).parent().parent().find('.sgst').val();
					//alert("bm="+bm);
					if($(this).val()==""){
						$("#errormsg").html("! Please Select T.Charges");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).focus();
						issubprjempty=Number(issubprjempty+1);
						return false;
					}
					else if(hsn==""){
						$("#errormsg").html("! Please Enter HSN");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).parent().parent().find('.hsn').focus();
						isbmempty=Number(isbmempty+1);
						return false;
					}
					else if(qty==""){
						$("#errormsg").html("! Please Enter Quantity");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).parent().parent().find('.qty').focus();
						isqtyempty=Number(isqtyempty+1);
						return false;
					}
					else if(rt==""){
						$("#errormsg").html("! Please Enter Rate");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).parent().parent().find('.rt').focus();
						isrtempty=Number(isrtempty+1);
						return false;
					}
					else if(is_rcm_applicable==0 && gsttype==1 && igst==""){
						$("#errormsg").html("! Please Select IGST");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).parent().parent().find('.igst').focus();
						isigstempty=Number(isigstempty+1);
						return false;
					}
					else if(is_rcm_applicable==0 && gsttype==2 && cgst==""){
						$("#errormsg").html("! Please Select CGST");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).parent().parent().find('.cgst').focus();
						iscgstempty=Number(iscgstempty+1);
						return false;
					}
					else if(is_rcm_applicable==0 && gsttype==2 && sgst==""){
						$("#errormsg").html("! Please Select SGST");
						$("#errordiv").show().delay(6000).fadeOut();
						$(this).parent().parent().find('.sgst').focus();
						issgstempty=Number(issgstempty+1);
						return false;
					}
		        });

		        if(issubprjempty>0 || isbmempty>0 || isqtyempty>0 || isrtempty>0 || isigstempty>0 || iscgstempty>0 || issgstempty>0){
		        	return false;
		        }else if(descp ==''){
					$("#errormsg").html("! Please Enter Commercial Description.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#descp").focus();
					return false;
				}else return true;
        	}

        	/*function gettransdtl(transid){
        		$("#mat_dtl_div").hide();
        		$("#invno").val("");
        		if(transid!=""){
        			$.ajax({
        				url: "util3.php",
        				type: "POST",
        				data: {action : "gettransdtl",transid:transid},
        				success: function(res){
        					var jsonarray = JSON.parse(res);
        					var gst_no=jsonarray["gst_no"];
        					var bilstate=jsonarray["bilstate"];
        					var sname=jsonarray["sname"];
        					$("#transtate").val(sname);
        					$("#transtateid").val(bilstate);
        					$("#transgst").val(gst_no);							
        					if(bilstate>0){
        						//$('#loadproj').load('get_project.php?id='+transid).fadeIn('fast');
        						var orgbillstate=$("#billstate").val();
        						if(orgbillstate==bilstate){
        							$("#gsttype").val(2);
        						}else{
        							$("#gsttype").val(1);
        						}
        					}else{
        						//$("#pr_id").val("");
        						//$("#pr_id").html("<option value=''>Select Project</option>");
        						//$("#subproj").val("");
        						//$("#subproj").html("<option value=''>Select Sub Project</option>");
        						$("#errormsg").html("! Please Select a Transporter with Billing State.");
        						$("#errordiv").show().delay(6000).fadeOut();
        					}								
        				}
        			});
        		}else{
        			resetmat();
        		}					
        	}*/

        	function cnfrmcncl(){
        		var descp=$("#descp").val();
        		if(descp ==''){
					$("#errormsg").html("! Please Enter Narration.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#descp").focus();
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
		  
		  
		  
		  function getgValues(elmt){
		  	var cgstval=$(elmt).val();
		  	$(elmt).closest("tr").find(".sgst").val(cgstval);
			  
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
