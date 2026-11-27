<?php require_once('../auth.php'); ?> 
<?php require_once('../config.php'); ?>
<?php require_once('function.php');  ?>
<?php require_once('../workflownotif.php');  ?>

<?php
$empid = $_SESSION['ERP_SESS_ID'];
$referrer=basename($_SERVER['HTTP_REFERER']);
$igt = '';
$csgt = '';
$supinvid = $_GET['id'];



$result = mysqli_query($con,"SELECT * FROM `fin_voucher` WHERE `id`='$supinvid'"); 
while($fet=mysqli_fetch_object($result)){
	$idm = $fet->id;
	$refno = $fet->refno;
	$enterby = $fet->enterby;
	$cdt = $fet->cdt;
	$empcode = $fet->empcode;
	$uniqid = $fet->uniqid;
	$invtype = $fet->invtype;
	$invno = $fet->invno;
	$userdt = $fet->userdt;
	$vendornm = $fet->vendornm;
	$projnm = $fet->projnm;
	$joborder = $fet->joborder;
	$org = $fet->org;
	$uniqid = $fet->uniqid;
	$billstate = $fet->billstate;
	$status = $fet->status;
	$is_cancel = $fet->is_cancel;
	$descp_commer = $fet->descp_commer;
	$trsm = $fet->trs;
	$tprsm = $fet->tprs;
	$trspamntm = $fet->trspamnt;

	$doc_path = $fet->doc_path;
	if($doc_path!="")$docelement='<a href="'.$doc_path.'" style="text-decoration: none;font-weight: 600;" download>Voucher</a>';
	else{
	$docelement="<strong>N/A</strong>";
	}

	$vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);

	if($billstate != '20')
	{
	$igt = 'disabled="disabled";';

	}
	else
	{
	$csgt = 'disabled="disabled";';
	}
}

if($status!=2){
	header("location: vw_voucher.php?vchr_id=".$idm);
	exit();
}

//$edt = date('d-m-Y');
?>

<?php
$descps = "";
if(isset($_POST['upratesbmt'])){
	$referrer = $_POST['referrer'];
	$tblid = $_POST['tblid'];
	$created_on = date('Y-m-d H:i:s');
	$uqid = $_POST['uqid'];
	$descps = $_POST['descps'];
	$empcode = $_POST['empcode'];
	$uniqid = $_POST['uniqid'];
	$invno = $_POST['invno'];
	$trs = $_POST['trs'];
	$tprs = $_POST['tprs'];
	$trspamnt = $_POST['trspamnt'];

	if($trs!=''){
		$query = mysqli_query($con,"UPDATE `fin_voucher` set descp_finance='$descps',modify_dt_financ='$created_on', modify_by_finance='$empid', status='1', is_tds=1, trs='$trs', tprs='$tprs', trspamnt='$trspamnt', updated='$created_on' WHERE id='$tblid' and uniqid='$uqid'") or die(mysqli_error($con));

		$updated=date("Y-m-d");
		$sqql=mysqli_query($con, "UPDATE vendor_tds SET trs='$trs', tprs='$tprs', trspamnt='$trspamnt', updated='$updated', updated_by='$empid' WHERE voucher_id=$tblid");
	}else{
		$query = mysqli_query($con,"UPDATE `fin_voucher` set descp_finance='$descps',modify_dt_financ='$created_on', modify_by_finance='$empid', status='1', is_tds=0, trs='', tprs='0.00', trspamnt='0.00', updated='$created_on' WHERE id='$tblid' and uniqid='$uqid'") or die(mysqli_error($con));
		$sqql=mysqli_query($con, "DELETE FROM vendor_tds WHERE voucher_id=$tblid");
	}
	
	//$query = mysqli_query($con,"UPDATE `fin_voucher` set descp_finance='$descps',modify_dt_financ='$created_on', modify_by_finance='$empid', status='3', is_tds=1, trs='$trs', tprs='$tprs', trspamnt='$trspamnt' WHERE id='$tblid' and uniqid='$uqid'") or die(mysqli_error($con));
	if ($query) {
		$hisquery = mysqli_query($con,"INSERT INTO `fin_voucher_history` (voucher_id,status,remark,descp,created_by,created) VALUES ($tblid, 1, 'Approved', '$descps', '$empid','$created_on')") or die(mysqli_error($con));
		
		//=========Work Flow Notification============
			$created_on= date('Y-m-d H:i:s');
			$page_url="finance/vw_voucher.php?uid=$uniqid";
			$type_name="Vendor Invoice"; 
			$msg=$type_name." (".$invno.") Approved Successfully.";
			$apprv_id=$empcode;
			saveNotice($con,$tblid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);			
		//=========Work Flow Notification============

		if($referrer=="pendingapprovals.php"){ ?>      
           <script>
              alert("Vendor Voucher Approved Successfully"); 
              window.location.replace("../approvals/pendingapprovals.php");
           </script>
        <?php }else{ ?>
           <script type="text/javascript">
              alert("Vendor Voucher Approved Successfully");
              window.location.replace("mngvndrinvproc.php");
              //history.go(-1);
           </script>
        <?php }
		
	}
}


if(isset($_POST['rechksbmt'])){
	$referrer = $_POST['referrer'];
	//echo"<pre>";print_r($_POST);echo"</pre>";exit();
	$tblid = $_POST['tblid'];
	$descp = $_POST['descps'];
	$uqid = $_POST['uqid'];
	$invno = $_POST['invno'];
	$empcode = $_POST['empcode'];
	$uniqid = $_POST['uniqid'];
	$cancel_date = date('Y-m-d');
	$cancel_by = $_SESSION['ERP_SESS_ID'];
	$created_on= date('Y-m-d H:i:s');
	//$cancel_date = date("Y-m-d");
	$query = mysqli_query($con,"UPDATE fin_voucher SET descp_finance='$descp',modify_dt_financ='$cancel_date',modify_by_finance=$empid,status='4', updated='$created_on' WHERE id='$tblid' AND uniqid='$uqid'") or die(mysqli_error($con));
	if ($query) {
		$hisquery = mysqli_query($con,"INSERT INTO `fin_voucher_history` (voucher_id,status,remark,descp,created_by,created) VALUES ($tblid, 4, 'Recheck Request', '$descp', '$empid','$created_on')") or die(mysqli_error($con));
		//=========Work Flow Notification============
			
			$page_url="finance/edit_voucher.php?recheckid=$tblid";
			$type_name="Vendor Invoice"; 
			$msg=$type_name." (".$invno.") Re-Check Request";
			$apprv_id=$empcode;
			saveNotice($con,$tblid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);			
		//=========Work Flow Notification============

		if($referrer=="pendingapprovals.php"){ ?>      
           <script>
              alert("Vendor Voucher Re-Check Request Sent successfully."); 
              window.location.replace("../approvals/pendingapprovals.php");
           </script>
        <?php }else{ ?>
           <script type="text/javascript">
              alert("Vendor Voucher Re-Check Request Sent successfully.");
              window.location.replace("mngvndrinvproc.php");
              //history.go(-1);
           </script>
        <?php }
    }
}

if(isset($_POST['cnclsbmt'])){
	$referrer = $_POST['referrer'];
	$tblid = $_POST['tblid'];
	$empcode = $_POST['empcode'];
	$uniqid = $_POST['uniqid'];
	$invno = $_POST['invno'];
	$uqid = $_POST['uqid'];
	$descps = $_POST['descps'];
	$cancel_by = $_SESSION['ERP_SESS_ID'];
	$cancel_date = date("Y-m-d");
	$created_on= date('Y-m-d H:i:s');
	$query = mysqli_query($con,"UPDATE `fin_voucher` SET descp_finance='$descps',modify_dt_financ='$cancel_date',status='3',cancel_by=$cancel_by, cancel_date='$cancel_date', cinvno=invno, invno=NULL, updated='$created_on' WHERE id='$tblid' AND uniqid='$uqid'") or die(mysqli_error($con));
	if ($query) {
		$hisquery = mysqli_query($con,"INSERT INTO `fin_voucher_history` (voucher_id,status,remark,descp,created_by,created) VALUES ($tblid, 3, 'Cancelled', '$descps', '$empid','$created_on')") or die(mysqli_error($con));
		//=========Work Flow Notification============
			
			$page_url="finance/vw_voucher.php?uid=$uniqid";
			$type_name="Vendor Invoice"; 
			$msg=$type_name." (".$invno.") is Cancelled.";
			$apprv_id=$empcode;
			saveNotice($con,$tblid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);			
		//=========Work Flow Notification============

		if($referrer=="pendingapprovals.php"){ ?>      
           <script>
              alert("Vendor Voucher Cancelled Successfully"); 
              window.location.replace("../approvals/pendingapprovals.php");
           </script>
        <?php }else{ ?>
           <script type="text/javascript">
              alert("Vendor Voucher Cancelled Successfully");
              window.location.replace("mngvndrinvproc.php");
              //history.go(-1);
           </script>
        <?php }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Voucher Entry : Suryam Group</title>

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
		
		<!-- Calendar -->
		<script type="text/javascript" src="../calendar/datepicker.js"></script>
		<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
		<!-- //Calendar -->

		<!-- select2 -->
		<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
		<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
		<!-- select2 -->
				
		<!--Clock-->
		<script src="../js/clock.js" type="text/javascript"></script>
		<!--//Clock-->


		<style>
			label{
				text-align: center;
			}
			.glyphicon{
			line-height: 0 !important;
			}
			table.aptbl>tbody>tr>td{padding: 2px;}
			.form-control {padding: 5px 2px;}
		</style>
		<script>
			$(document).ready(function() { 
			  startclock ();
			})

			function getAmount()
			{
				var qtys = document.getElementById('qty').value;
				if(qtys !="")
				{
					var qty = qtys;
				}
				else
				{
					var qty = "0.00";
				}
				var urats = document.getElementById('urat').value;
				if(urats !="")
				{
					var urat = urats;
				}
				else
				{
					var urat = "0.00";
				}
				var amnts =(qty * urat);
				document.getElementById('amnt').value =  amnts;
			}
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
					<div class="col-md-10">
					    <h4 class="page-header"><b>Voucher Approval</b></h4>
					</div>

					<div class="col-md-1" style="padding-top: 35px;" align="right">
					    <a class="btn btn-primary" href="mngvndrinvproc.php">Voucher List</a>
					</div>

                   	<div class="col-md-1"  style="padding-top: 35px;" align="right">
                        <a class="btn btn-warning" onClick='javascript:history.go(-1)' href="#">Back</a>
                    </div>
                </div><br>

                
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  

				
				<!-- <span style="float:right;">
					<a href="mngvndrinvproc.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
				</span><br><br> -->

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
		           <input type="hidden" name="uqid" id="uqid" value="<?php echo $uniqid; ?>">
		           <input type="hidden" name="tblid" id="tblid" value="<?php echo $idm; ?>">
					<div class="fieldVendor">
					
						<div class="col-lg-12" style="padding: 5px;">
						
							<div class="col-lg-2">
							 <div class="form-group">
							   <label for="invno">Invoice No.</label>
						       <input type="text" name="invno" id="invno" class="form-control" placeholder="Invoice No. ....." value="<?php echo $invno; ?>" style="pointer-events:none;" readonly>
							 </div>
							</div>
							
							<div class="col-lg-2">
							 <div class="form-group">
							   <label for="dtt">Invoice Date</label>
						       <input type="text" name="dtt" id="dtt" class="form-control" value="<?php echo date('d-m-Y', strtotime($userdt)); ?>" style="pointer-events:none;" readonly>
							 </div>
							</div>
							
							<div class="col-lg-2">
							 <div class="form-group">
							   <label for="invtp">Invoice Type</label>
						       <input type="text" name="invtp" id="invtp" class="form-control" value="<?php echo $invtype; ?>" style="pointer-events:none;" readonly>
							 </div>
							</div>
							<div class="col-lg-2">
							 <div class="form-group">
							   <label for="vendnm">Vendor Name</label>
						      
							<?php
								$matt = "SELECT * FROM `prj_vendor` WHERE `status`= '1'";
								$ftchmatt = mysqli_query($con,$matt); 
							?>
							<select name="vendnm" id="vendnm" class="form-control" onchange="projLoad(this.value)" style="pointer-events:none;" readonly>
								<option value="">Select Vendor</option>
								<?php while ($rowmt = mysqli_fetch_object($ftchmatt)) 
								{
                                    $vid=$rowmt->id;
                                    $vnm=$rowmt->vendor_name;
									?>
									<option value="<?php echo $vid; ?>"<?php if($vid==$vendornm){echo 'selected';}?>><?php echo $vnm; ?></option>
								<?php
								}
								?>
							</select>
							 </div>
							</div>
							<div class="col-lg-2">
								 <div class="form-group">
								   <label for="billstate">Billing State</label>
								      <?php
									  $matt11 = "SELECT * FROM `prj_state` WHERE `status`= '1'";
									  $ftchmatt11 = mysqli_query($con,$matt11); 
								      ?>
									<select name="billstate" id="billstate" class="form-control" style="pointer-events:none;" readonly>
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
							<div class="col-lg-2">
								 <div class="form-group">
								   <label for="jobordr">Organization</label>
							        <div id="org">
									<select name="org" id="org" class="form-control" style="pointer-events:none;" readonly>
									<option value="">---Select Org---</option>
									<?php 
									$sqs = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
									while($rsm = mysqli_fetch_array($sqs))
									{
										$idds = $rsm['id'];
										$organisation = $rsm['organisation'];
										?>
										<option value="<?php echo $idds; ?>"<?php if($idds==$org){echo 'selected'; }?>><?php echo $organisation; ?></option>
										<?php
									}
									?>
									</select>
									</div>
								 </div>
							</div>
							
							<div class="col-lg-4">
								<div class="form-group">
									<label for="pr_id">Project Name</label>
						           <div id="loadproj">
								   <select name="pr_id" id="pr_id" class="form-control" style="pointer-events:none;" readonly>
									<option value="">Select Project</option>
									<?php 
									   $pjid = "";
									   $pname = "";
									   
										$mat = "SELECT * FROM `prj_project` WHERE `status`= '1' ";
										$ftchmat = mysqli_query($con,$mat);    
										while ($rowm = mysqli_fetch_object($ftchmat))
											{ 
											  $pjid = $rowm->id;
											  $pname = $rowm->pname;
											?>

										<option value="<?php echo $pjid; ?>"<?php if($pjid == $projnm){echo 'selected';} ?>><?php echo $pname; ?></option>
                                       <?php
										} 
										?>
									</select>
								   </div>
								</div>
							</div>
							
							<div class="col-lg-2">
							 <div class="form-group">
							   <label for="jobordr">Job Order</label>
						        <div id="loadjobord">
								<select name="jobordr" id="jobordr" class="form-control" style="pointer-events:none;" readonly>
								<option value="">Select Job-order</option>
								<?php 
								$matt = "SELECT * FROM `prj_joborder_req` WHERE `status`= '1'";
                                $ftchmatt = mysqli_query($con,$matt); 
								while ($rowms = mysqli_fetch_object($ftchmatt))
									{ 
									   $joid = $rowms->id;
									   $jon = $rowms->jon;

								?>
								
								<option value="<?php echo $joid; ?>"<?php if($joid==$joborder){echo 'selected'; }?>><?php echo $jon; ?></option>
								<?php 
								} 

								?>
								</select>
								</div>
							 </div>
							</div>
							
						    <div class="col-lg-2">
							 <div class="form-group">
							   <label for="voucherdoc">Document</label><br>
						       <?=$docelement?>
							 </div>
							</div>
							
						    <div class="col-lg-2">
							 <div class="form-group">
							   <label for="enteredby">Entered By</label>
						       <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $enterby; ?>" style="pointer-events:none;" readonly>
						       <input type="hidden" name="empcode" id="empcode" value="<?php echo $empcode; ?>">
						       <input type="hidden" name="uniqid" id="uniqid" value="<?php echo $uniqid; ?>">
							 </div>
							</div>

							<!-- <div class="col-lg-2">
							 <div class="form-group">
							   <label for="empcode">Emp Code</label>
						       <input type="text" name="empcode" id="empcode" class="form-control" value="<?php echo $empcode; ?>" style="pointer-events:none;" readonly>
							 </div>
							</div> -->
							
								<div class="col-lg-2">
							 <div class="form-group">
							   <label for="ddt">Created Date</label>
						       <input type="text" name="ddt" id="ddt" class="form-control" value="<?php echo date('d-m-Y', strtotime($cdt)); ?>" style="pointer-events:none;" readonly>
							 </div>
							</div>
							
							
							
							</div>
							
				
			
							
							<div class="col-lg-12">
							<div class="table-responsive">
						<table width="100%" class="table table-bordered aptbl" border="1">
							<tr>
								<th width="17%">Sub Proj</th>
								<th width="8%">B.M.</th>
								<th width="8%">W.Name</th>
								<th width="7%">Qty</th>
								<th width="7%">Rate</th>
								<th width="7%">Amount</th>
								<th width="5%">IGST %</th>						
								<th width="5%">CGST %</th>							
								<th width="5%">SGST %</th>
								<th width="7%">GST Amount</th>
								<th width="7%">Total</th>
							</tr>
										
							<?php
						    $amntt = 0;
						    $totalamnts = 0;
						    $gsttot = 0;
							$sq = mysqli_query($con,"select * from fin_voucher_details where voucher_uniqid='$uniqid'") or die(mysqli_error($con));
							$totcnt = mysqli_num_rows($sq);
							for ($i=0; $i<$totcnt; $i++) {
								$fet = mysqli_fetch_object($sq);								
								$subproj = $fet->subproj;
								$bm = $fet->bm;
								$wnm = $fet->wnm;
								$wnm=ucwords(strtolower($wnm));
								$qty = $fet->qty;
								$rt = $fet->rt;
								$amnt = $fet->amnt;
								$igst = $fet->igst;
								$cgst = $fet->cgst;
								$sgst = $fet->sgst;
								$igstamnt = $fet->igstamnt;
								$cgstamnt = $fet->cgstamnt;
								$sgstamnt = $fet->sgstamnt;
								$totl = $fet->totl;
							    $amntt = $amntt + $amnt;
			                    $totalamnts = $totalamnts + $totl;
								$gsttot = $igstamnt + $cgstamnt + $sgstamnt ;
								
								$abb = mysqli_query($con,"select * from prj_sub_bms where id='$bm'") or die(mysqli_error($con));
								while($rrs = mysqli_fetch_object($abb)){
									$bmname = $rrs->sub_bms;
									$bmname=ucwords(strtolower($bmname));
								}
								$gsttot = number_format($gsttot, 2, ".", "");
								?>
								<tr>
									<td>
									
									<select name="subproj[]" id="subproj" class="form-control" style="pointer-events:none;" readonly >
									<option value="">---Select---</option>
									<?php 
									$mattswq = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `status`= '1'");
									while ($rowmswq = mysqli_fetch_object($mattswq))
									{ 
									$spid = $rowmswq->id;
									$spname = $rowmswq->spname;
									$spname=ucwords(strtolower($spname));
									?>
									<option value="<?php echo $spid; ?>"<?php if($spid == $subproj){echo 'selected'; }?>><?php echo $spname; ?></option>
									<?php
									}
									?>
									</select>
									
									</td>
						
						
									<td>
									<input type="text" name="bm[]" id="bm" required class="form-control" value="<?php echo $bmname; ?>" style="pointer-events:none;" readonly>
									</td>
									<td>
									<input type="text" name="wnm[]" id="wnm" required class="form-control" value="<?php echo $wnm; ?>" style="pointer-events:none;" readonly>
									</td>

									<td> 
									<input type="text" name="qty[]" id="qty" required class="form-control" value="<?php echo $qty; ?>" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" style="pointer-events:none;" readonly>
									</td>

									<td> 
									<input type="text" name="rt[]" id="rt" required class="form-control" value="<?php echo $rt; ?>" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" style="pointer-events:none;" readonly>
									</td>

									<td> 
									<input type="text" name="amnt[]" id="amnt" required class="form-control" value="<?php echo $amnt; ?>" style="pointer-events:none;text-align: right;" readonly>
									</td>
						
									<td>
										<input type="text" name="igst[]" class="form-control" readonly value="<?=$igst?>">
										<input type="hidden" name="igstamnt[]" <?=$csgt?> value="<?=$igstamnt?>">
										
									</td>
									
									<td>
										<input type="text" name="cgst[]" class="form-control" readonly value="<?=$cgst?>">
										<input type="hidden" name="cgstamnt[]" <?=$igt?> value="<?=$cgstamnt?>">
									</td>
									<td>
										<input type="text" name="sgst[]" class="form-control" readonly value="<?=$sgst?>">
										<input type="hidden" name="sgstamnt[]" <?=$igt?> value="<?=$sgstamnt?>">
									</td>
									<td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" style="pointer-events:none;" value="<?php echo $gsttot; ?>" readonly></td>
									<td><input type="text" name="totalamnt[]" id="totalamnt" class="form-control" value="<?php echo $totl; ?>" style="pointer-events:none;text-align: right;" readonly></td>			
								</tr>

						  	<?php }
							$amntt = number_format($amntt, 2, ".", "");
							$totalamnts = number_format($totalamnts, 2, ".", "");
							?>
							<tr>
								<td colspan="5" style="text-align:right;padding-top:8px;"><strong>Total Amount</strong></td>
								<td><div><input type="text" readonly style="text-align: right;" class="form-control" name="amt" id="amt" value="<?php echo $amntt; ?>"><input type="hidden" name="amtm" id="amtm" value="<?php echo $amntt; ?>"></div></td>
								<td colspan="4" style="text-align:right;padding-top:8px;"><strong>Grand Total</strong></td>
								<td><div><input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam" value="<?php echo $totalamnts; ?>"><input type="hidden" name="tammm" id="tammm" value="<?php echo $totalamnts; ?>"></div></td>
							</tr>
						</table>
					</div>	
			 	</div>
					 
					 
					 
				<div class="col-lg-4" style="text-align:left;">
				 <div class="form-group">
				   <label for="attchfile">TDS</label>				   
					<select name="trs" id="trs" class="form-control select2" onchange="tprsfunc()">
						<option value="">---Select---</option> 
						<?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'"); 
						while ($fthbms = mysqli_fetch_object($getbmsqr)){ ?> 
							<option value="<?php echo $fthbms->id; ?>"<?php if($fthbms->id == $trsm){echo 'selected';} ?>><?php echo $fthbms->subtypenm; ?></option>
						<?php  } ?> 
					</select>
				 </div>
				</div>
				
				<div class="col-lg-4"> 
				 <div class="form-group">
				   <label for="invno">TDS Percentage (%).</label>
			       <input type="text" name="tprs" id="tprs" class="form-control" autocomplete="off" onkeyup="checkper()" onKeyPress="return isNumberKey(event)" value="<?php echo $tprsm; ?>">
				 </div>
				</div>
				
				<div class="col-lg-4">
				 <div class="form-group">
				   <label for="invno">Amount.</label>
			       <input type="text" name="trspamnt" id="trspamnt" class="form-control" readonly placeholder="00.00" value="<?php echo $trspamntm; ?>">
				 </div>
				</div>

				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				   <div class="panel panel-default">
				      <div class="panel-heading"><strong>Approval Trail</strong></div>
				      <div class="panel-body" style="padding: 5px;">
				         <table class="table table-bordered" style="margin-bottom: 0px;">
				            <thead>
				               <tr>
				                  <th>Status</th>
				                  <th>By</th>
				                  <th>Message/ Instruction</th>
				                  <th>Date</th>
				                  <th>Time</th>
				               </tr>
				            </thead>
				            <tbody>
				               <?php $getbmsqr = mysqli_query($con, "Select b.remark, b.descp, b.created_by, b.created, a.fullname FROM fin_voucher_history b LEFT JOIN mstr_emp a ON a.id=b.created_by where b.voucher_id=$supinvid");
				               if(mysqli_num_rows($getbmsqr)>0){ 
					               while ($fthbms = mysqli_fetch_object($getbmsqr)){ 
					                  $remark=$fthbms->remark; 
					                  $fullname=$fthbms->fullname;
					                  $descp=$fthbms->descp;  
					                  $cret_date=date("d-m-Y",strtotime($fthbms->created)); 
					                  $cret_time=date("H:i a",strtotime($fthbms->created)); 
					                  ?>
					                  <tr>
					                     <td><?php echo $remark; ?></td>
					                     <td><?php echo $fullname; ?></td>
					                     <td><?php echo $descp; ?></td>
					                     <td><?php echo $cret_date; ?></td>
					                     <td><?php echo $cret_time; ?></td>
					                  </tr>
					               <?php }
					            }else{
					            	?><tr><td colspan="5"><strong style="color:red;">! No Trail Found</strong></td></tr><?php
					            } ?>
				            </tbody>
				         </table>
				      </div>
				   </div>
				</div> 
									
				<div class="col-lg-12">              
				<div class="form-group">
				<label for="joborder">Narrations: </label>

				</div>
				</div>			
							
							
				<div class="col-lg-12">
		        <textarea name="descp" id="descp" class="form-control" style="float:right;" readonly><?php echo $descp_commer; ?></textarea>
						</div>  
						
				
				
				<div class="col-lg-12" style="margin-top:5px;">
		        <textarea name="descps" id="descps" class="form-control" style="float:right;" required placeholder="Please add some description here............"></textarea>
				</div> 
						
						

				<div class="col-lg-8" style="padding-top:10px;">
					<div id="errordiv">
						<strong style="float:right;color:red;font-size:14px;margin-top:5px;" id="errormsg"></strong>
					</div>
				</div> 

				<div class="col-lg-4" style="padding-top:10px;" align="right">				
					<input type="submit" name="cnclsbmt" id="cnclsbmt" value="Cancel" class="btn btn-danger" style="margin-left:5px;" onclick="return cnfrmcncl()">
        			<input type="submit" name="rechksbmt" id="rechksbmt" value="Re-Check" class="btn btn-warning mr-2" style="font-weight:600;" onclick="return cnfrmrechk()">
					<input type="hidden" name="referrer" value="<?=$referrer?>">				
			        <input type="submit" name="upratesbmt" id="upratesbmt" value="Approve" class="btn btn-success mr-2" onclick="return cnfrmupdt()">		
				</div> 
				
			</form>
			
				<!-- <p style="padding-top:20px;">&nbsp;</p> -->
							

            </div>
            </div>
            </div>
          
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <script>
        	$('.select2').select2();

        	function isNumberKey(evt){
        	    var charCode = (evt.which) ? evt.which : event.keyCode;
        	    //if (charCode > 31 && (charCode < 48 || charCode > 57))//for disallowing Decimal
        	    if (charCode > 31 && (charCode != 46 &&(charCode < 48 || charCode > 57)))//for allowing decimal
        	    return false;
        	    return true;
        	}

			function checkper(){
				var tprs = document.getElementById("tprs").value;  
				var amt = document.getElementById("amt").value; 
				var vas = (tprs * amt)/100;
				document.getElementById("trspamnt").value = vas.toFixed(2);
			}

			function tprsfunc(){
				$("#tprs").val("");
				$("#trspamnt").val("");
			}

        	function cnfrmupdt(){
        		var trs=$("#trs").val();
        		var tprs=$("#tprs").val();
        		var descps=$("#descps").val();
        		if(tprs!='' && tprs>0 && trs ==''){
					$("#errormsg").html("! Please Select TDS.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#trs").focus();
					return false;
				}
        		else if(trs !='' && (tprs=='' || tprs==0)){
					$("#errormsg").html("! Please Enter TDS %.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#tprs").focus();
					return false;
				}
        		else if(descps ==''){
					$("#errormsg").html("! Please Enter Narration.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#descps").focus();
					return false;
				}else return true;
        	}

        	function cnfrmcncl(){
        		var descps=$("#descps").val();
        		if(descps ==''){
					$("#errormsg").html("! Please Enter Narration.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#descps").focus();
					return false;
				}else if(confirm("Are you sure to Cancel the Voucher ?")){
        			return true;
        		}else{
        			return false;
        		}
        	}

        	function cnfrmrechk(){
        		var descp=$("#descps").val();        		
        		if(descp ==''){
					$("#errormsg").html("! Please Enter Narration.");
					$("#errordiv").show().delay(6000).fadeOut();
					$("#descps").focus();
					return false;
				}else if(confirm("Are you sure to send the Voucher for Re-Check ?")){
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
			//var objs = document.getElementsByTagName("select");
            
            for(var i=0; i<obj.length; i++) {
				
       		  if(obj[i].name == "amnt[]"){ 
                var amnts = obj[i].value;
				totamts  = (parseInt(totamts) + parseInt(amnts)).toFixed(2);   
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
