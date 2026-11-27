<?php

	require_once('../../auth.php');
	require_once('../../config.php');
	require_once('../../new_header.php');
    require_once('../../workflownotif.php');  // Workflow Notification

	require_once('../../approvalmatrixfunction.php'); /// dynamic approval 
    date_default_timezone_set("Asia/Calcutta"); //- for time zone 
	$sessionid = $_SESSION['ERP_SESS_ID'];
// 	error_reporting(E_ALL);
// ini_set('display_errors', 1);
// 	echo "sfdsf";
?>
    <title>View Beneficiary Account Details: Suryam Group</title>
<?php
	$history = "-1";

	$id = $_GET['id'];
	$menu_id = $_GET['menu_id'];  //=menu id
	$totalstage = getTotalapprovalstage($con, $menu_id);  //= get total stage

	//------------Retrive all data------------    
    $query = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id LEFT JOIN `mstr_emp` z ON x.created_by=z.id WHERE x.`id`='$id' ");
	$fetch   = $query->fetch_object();
	$main_id = $fetch->id;
	$axisbnk_benecode = !empty($fetch->benecode) ? $fetch->benecode : 'Not Available'; //--Axis Bank
	$bnkdtls_attch      = $fetch->bnkdtls_attch;
	$bhimscrnshot_attch = $fetch->bhimscrnshot_attch;
	$chqbook_attch_bene = $fetch->chqbook_attch;
	$verifyStatus_bene  = $fetch->verifyStatus;
	$verifyReason_bene  = $fetch->verifyReason;
	$subtypenm          = $fetch->subtypenm;
	$subtype_id         = $fetch->subtype;
	$beneficiary_nmid   = $fetch->beneficiary_nm;
    $created_by         = $fetch->created_by; 

	//== benificiary name
	$sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype_id'");
	$res = mysqli_fetch_object($sql);
	$lnkwith      = $res->lnkwith;
	$col_nm       = $res->col_nm;
    if ($lnkwith == 'Indivisual') {
        $col_nm = 'trnscto';
        $lnkwith = "fin_payment_entry";// replace with actual column name
    }
	$gtbnficiary  = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
	$fthbnficiary = mysqli_fetch_object($gtbnficiary);
	$benificiary_name = $fthbnficiary->$col_nm;
	$account_type     = $fetch->accunt_type;
	$account_no       = $fetch->account_no;
	$banknm           = $fetch->banknm;
	$branchnam        = $fetch->branchnam;
	if ($fetch->accunt_type == 'Domestic') $code      = $fetch->domtic_ifsc;
	if ($fetch->accunt_type == 'International') $code = $fetch->swift_code;
	if ($fetch->accunt_type == 'Domestic') $code_name = "IFSC Code";
	if ($fetch->accunt_type == 'International') $code_name = "SWIFT Code";


    $raised_by_nm  = !empty(getAllemployeedetails($con, $created_by, true)) ? getAllemployeedetails($con, $created_by, true) : "Not Available";
    $created_on    = ($fetch->creation_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->creation_on)) : '';
	//$raised_by = $fetch->fullname;

	$deptid        = getdeptid($con, $created_by); //= department id
	$stage_no      = $fetch->stage_no;
	$apvl_status   = $fetch->apvl_status;
	$reqmsg        = $fetch->reqmsg;


	//----Image regarding 
	$from_where_data = $fetch->from_where;
	$check_from = '';
	if ($from_where_data == '1') {
		$check_from = 'Operator';
	} else if ($from_where_data == '2') {
		$check_from = 'Supplier';
	} else if ($from_where_data == '4') {
		$check_from = 'Vendor';
	} else if ($from_where_data == '5') {
		$check_from = 'Transporter';
	} else if ($from_where_data == '6') {
		$check_from = 'Hr';
	} else if ($from_where_data == '7') {
		$check_from = 'Customer';
	} else if ($from_where_data == '8') {
		$check_from = 'Others';
	} else {
		$check_from = 'Direct Request';
	}
    
	
	$file = $bnkdtls_attch;  //-Bank passbook 

	$bhimfile = $bhimscrnshot_attch;  //-Bhim Scrinshort image 

	$chqbook_final      = $chqbook_attch_bene; //-cheque book image 
	$verifyStatus_final = $verifyStatus_bene;
	$verifyReason_final = $verifyReason_bene;
	//$chqbookFilePath  = 'images/chqbook_attachmnt/' . $chqbook_final;

    if (in_array($from_where_data, ['2', '4', '5', '7','8'])) {
		// Pull the attachment filename from creditor_bank_details instead
		$sqlCreditor = mysqli_query($con, "SELECT `bnkdtls_attch`, `bhimscrnshot_attch`, `chqbook_attch`, `verifyStatus`, `verifyReason` FROM `creditor_bank_details` WHERE `parent_id`='$beneficiary_nmid' AND `subtype`='$subtype_id' ");
		$fetchCreditor = mysqli_fetch_object($sqlCreditor);
		$file = $fetchCreditor->bnkdtls_attch;
		$bhimfile = $fetchCreditor->bhimscrnshot_attch;

		if (in_array($from_where_data, ['2', '4', '5','8'])) {
			$filePath = SITE_URL . '/basic/master/customer_attach/bank_attach/' . $file;
			$bhimFilePath = SITE_URL . '/basic/master/customer_attach/bank_attach/' . $bhimfile;

			// No cheque book 
			$chqbook_final      = '';
			$verifyStatus_final = '';
			$verifyReason_final = '';
			$chqbookFilePath    = '';

		} elseif ($from_where_data == '7') {
			$filePath = SITE_URL . '/basic/master_fin/customer/Bank_Attach/' . $file;
			$bhimFilePath = SITE_URL . '/basic/master_fin/customer/Bank_Attach/' . $bhimfile;

			// Cheque book 
			$chqbook_final      = $fetchCreditor->chqbook_attch;
			$verifyStatus_final = $fetchCreditor->verifyStatus;
			$verifyReason_final = $fetchCreditor->verifyReason;
			$chqbookFilePath    = SITE_URL . '/basic/master_fin/customer/chqbook_attachmnt/' . $chqbook_final;
		}
	} else {
		// original path for the normal case
		$filePath = 'images/bnkdtls_attch/' . $file;
		$bhimFilePath = 'images/bhimscreenshot_attch/' . $bhimfile;
		$chqbookFilePath  = 'images/chqbook_attachmnt/' . $chqbook_final;
	}

	$extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $bhimExtension = strtolower(pathinfo($bhimfile, PATHINFO_EXTENSION));
	$chqbookExtension = strtolower(pathinfo($chqbook_final, PATHINFO_EXTENSION));

?>

	<div id="page-wrapper">
	<section class="top-sec" id="pageContent">
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<h4 class="alert-success p-3 text-center">View Beneficiary Account Details 
					<span class="float-right list_icon mt-1">
						<?php
						if (isset($_GET['types'])) {
							?>
							<a href="../../approvals/pendingapprovals.php" onClick='javascript:void(0)'><i class="fa-solid fa-square-left fa-2xl"></i></a>
							<?php
						} else {
							?>
							<a onclick="javascript:location.href='beneficiary_acuntlist.php'"><i class="fa-solid fa-square-left fa-2xl"></i></a>
							<?php
						}
						?>
					</span>
				</h4> 
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<legend> <h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5> </legend>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Bank Details: </label>
						<?php
						if ($extension == 'pdf') {
							?>
							<div class="">
								<a href="<?php echo $filePath; ?>" target="_blank"><img src="images/pdf_formate.svg" alt="PDF" width="100"></a>
							</div>
							<?php
						} else {
							?>
							<a href="<?php echo $filePath; ?>" download > <?php echo $filePath; ?> </a>
							<div class="imgDiv">
								<img src="<?php echo $filePath; ?>" class="thumbnail ezoom" alt="Image" width="150" height="100" style="margin:0px;">
							</div>
							<?php
						}
						?>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Bhim Screenshot: </label>
						<?php if ($bhimExtension == 'pdf') { ?>
							<div class="">
								<a href="<?php echo $bhimFilePath; ?>" target="_blank"><img src="images/pdf_formate.svg" alt="PDF" width="100"></a>
							</div>
						<?php } else { ?>
							<a href="<?php echo $bhimFilePath; ?>" download><?php echo $bhimFilePath; ?></a>
							<div class="form-group mb-0 imgDiv">
								<img src="<?php echo $bhimFilePath; ?>" class="thumbnail ezoom" alt="Image" width="150" height="100" style="margin:0px">
							</div>
						<?php } ?>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Cheque Book Details: </label>
						<?php if (!empty($chqbook_final)) { ?>
							<?php if ($chqbookExtension == 'pdf') { ?>
								<div class="">
									<a href="<?php echo $chqbookFilePath; ?>" target="_blank"><img src="images/pdf_formate.svg" alt="PDF" width="100"></a>
								</div>
							<?php } else { ?>
								<a href="<?php echo $chqbookFilePath; ?>" download><?php echo $chqbook_final; ?></a>
								<div class="imgDiv">
									<img src="<?php echo $chqbookFilePath; ?>" class="thumbnail ezoom" alt="Image" width="150" height="100" style="margin:0px;">
								</div>
							<?php } ?>

							<?php if ($verifyStatus_final == 1) { ?>
								<span class="badge badge-success" data-toggle="tooltip" title="Verified" style="cursor:pointer;">✔ Verified</span>
							<?php } elseif ($verifyStatus_final == 2) { ?>
								<span class="badge badge-danger" data-toggle="tooltip" title="Unverified: <?php echo htmlspecialchars($verifyReason_final); ?>" style="cursor:pointer;">✘ Unverified</span>
								<div><small class="text-danger"><?php echo htmlspecialchars($verifyReason_final); ?></small></div>
							<?php } ?>
						<?php } else { ?>
							<span class="text-muted">Not Available</span>
						<?php } ?>
					</div>
				</div>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>SubType: </label>
						<?php echo $subtypenm; ?>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Beneficiary : </label>
						<?php echo $benificiary_name; ?>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Account Type: </label>
						<?php echo $account_type; ?>
					</div>
				</div>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">				
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Account Number : </label>
						<?php echo $account_no; ?>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Bank Name: </label>
						<?php echo $banknm; ?>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Branch Name : </label>
						<?php echo $branchnam; ?>
					</div>
				</div>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label><?php echo $code_name; ?>: </label>
						<?php echo $code; ?>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Raised By : </label>
						<?php echo $raised_by_nm; ?>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Message/Remarks : </label>
						<?php echo $reqmsg; ?>
					</div>
				</div>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Where From: </label>
						<span style="color:green;"><?php echo $check_from; ?></span>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<div class="form-group">
						<label>Benecode ( Axis Bank ): </label>
						<?php echo $axisbnk_benecode; ?>
					</div>
				</div>
				<?php if ($fetch->import_type == '1') {
					$sqlImp = mysqli_query($con, "SELECT file_name FROM fin_bulk_bene_files WHERE id = '$fetch->import_id'");
					$ftcsqlImp = mysqli_fetch_object($sqlImp);
					$required_f = 'required';
					?>
					<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
						<div class="form-group">
						<label>Imported File : </label>
						<a href="<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/excel_upload/<?php echo $ftcsqlImp->file_name; ?>" download><?php echo $ftcsqlImp->file_name; ?></a>
						</div>
					</div>
				<?php } ?>

			</div>
			<!----approval start---->
			<?php
			$gettable = 'fin_beneficiary_accunt_apvl'; //refference table
			$colfield1 = 'benficary_acunt_id'; //refference table  ref_id column name
			$refdata1 = $main_id; //main table id
			$colfield2 = 'created_by'; //reffernece tbale column name
			$colfield3 = 'act_status'; //reffernce table status column name

			$approver =  checkbutton($con, $menu_id, $stage_no, $apvl_status, "", "", $deptid, "", $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by);

			$approvers_array = explode(",", $approver);
			$cntapprvrs = count($approvers_array);
			if (in_array($sessionid, $approvers_array) && ($apvl_status == 0 || $apvl_status == 2)) {
				?>				
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="panel panel-default">
						<div class="panel-heading clearfix p-1 bg-dark">
							<div class="pull-left">
								<div class="nav nav-pills">
									<a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
									<a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
									<a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
								</div>
							</div>
						</div>
						<!-- /.panel-heading -->
						<div class="panel-body p-1">
							<div class="tab-content p-0">
								<div class="tab-pane fade active in" id="approvel-pills">
									<div class="row">
										<form method="post" enctype="multipart/form-data" id="approveformdata" name="approveformdata">
											<input type="hidden" name="main_id" value="<?php echo $main_id; ?>" id="main_id">
											<input type="hidden" name="apvl_status" value="<?php echo $apvl_status; ?>" id="apvl_status">
											<input type="hidden" name="menu_id" value="<?php echo $menu_id; ?>" id="menu_id">
											<input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
											<input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
											<input type="hidden" name="action" value="approval_btn" id="action">
											<!--For Bulk Import  -->
											<!-- <?php if ($fetch->import_type == '1' && $stage_no == '0' && $apvl_status == '0' && $bnkdtls_attch == '' && $bhimscrnshot_attch == '') { ?>
												<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group">
													<label for="apvl_attch">Bank Details For Bulk</label>
													<input type="file" name="bnkdtls_attch" id="bnkdtls_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
													<span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
												</div>
												</div>
												<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
												<div class="form-group">
													<label for="apvl_attch">Bhim Screenshot For Bulk</label>
													<input type="file" name="bhimscrnshot_attch" id="bhimscrnshot_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
													<span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
												</div>
												</div>
											<?php } ?> -->
											<!--End for bulk import  -->
											<?php
											if ($totalstage == $stage_no + 1) {
												echo '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display:none">';
												$required = '';
											} else {
												echo '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">';
												$required = 'required';
											}
											?>
												<!-- <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"> -->

												<div class="form-group">
													<label for="apvl_attch">Bank Details</label>
													<input type="file" name="apvl_attch" id="apvl_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" <?= $required ?>>
													<span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
												</div>
											</div>
											<div class="col-lg-4 col-md-3 col-sm-6 col-xs-12">
												<div class="form-group">
												<label for="apvl_msg">Approver Reason</label>
												<textarea class="form-control" name="apvl_msg" id="apvl_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it"></textarea>
												</div>
											</div>
											<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
												<input type="submit" value="Submit" id="approve_Submit" name="approve_Submit" class="btn btn-success mr-2 mt-4">
											</div>
										</form>
									</div>
								</div>
								<div class="tab-pane fade" id="recheck-pills">
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="rechek_msg">Recheck Reason</label>
												<textarea class="form-control" name="rechek_msg" id="rechek_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
											</div>
										</div>
										<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
											<!-- <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('recheck_btn','<?php //echo $main_id; ?>','<?php //echo $stage_no; ?>','<?php //echo $apvl_status; ?>','<?php //echo $menu_id; ?>' '<?php //echo $created_by ;?>')"> -->
											<input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function1('recheck_btn','<?php echo $main_id; ?>','<?php echo $stage_no; ?>','<?php echo $apvl_status; ?>','<?php echo $menu_id; ?>','<?php echo $created_by; ?>')">
										</div>
									</div>
								</div>
								<div class="tab-pane fade" id="reject-pills">
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
											<div class="form-group">
												<label for="cancel_msg">Reject Reason</label>
												<textarea class="form-control" name="cancel_msg" id="cancel_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Reject it"></textarea>
											</div>
										</div>
										<div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
											<input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('reject_btn','<?php echo $main_id; ?>','<?php echo $stage_no; ?>','<?php echo $apvl_status; ?>','<?php echo $menu_id; ?>','<?php echo $created_by; ?>')">
										</div>
									</div>
								</div>
								<strong style="color:red;" class="reqaprvlmsgmsg"></strong>
							</div>
						</div>
						<!-- /.panel-body -->
					</div>
				</div>				
				<?php
			}
			?>
			<!----approval end---->
	    </div>
		<!--Indusind Bank Benecode Details Start-->
		<div class="row mb-3">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="panel panel-default" style="border: 1px solid #e3e3e3; border-radius: 4px; background-color: #fcfcfc;">
					
					<!-- Header Bar -->
					<div class="panel-heading p-2" style="background-color: #fde2ca; border-bottom: 1px solid #f3cbb0; color: #333;">
						<div class="row align-items-center">
							<div class="col-md-6 col-sm-6 fw-bold style-header-title">
								<i class="fa-solid fa-list-check me-1"></i> <b>IndusInd Bank Benecode Details</b>
							</div>
							<div class="col-md-6 col-sm-6 text-right text-end text-primary fw-bold" style="font-size: 13px;">
								<span>Benecode Status = Active / In Active</span>
							</div>
						</div>
					</div>

					<div class="panel-body p-3">
						<!-- Data Table -->
						<div class="table-responsive" style="max-height: 250px; border: 1px solid #ddd;">
							<!-- <table class="table table-bordered table-striped mb-0 text-center" style="font-size: 12px;"> -->
							<table class="table table-bordered table-striped mb-0 text-center">
								<thead style="background-color: #e9ecef; position: sticky; top: 0; z-index: 2;">
									<tr>
										<th>Sl. No.</th>
										<th>Organisation</th>
										<th>Demat Account No.</th>
										<th>Batch Id</th>
										<th>BeneCode</th>
										<th>Beneficiary Account No.</th>
										<th>IFSC/SWIFT Code</th>
										<th>Batch Refence No.</th>
										<th>Status Code</th>
										<th>Status Desc</th>
										<th>Request BY</th>
										<th>Request Date</th>
										<th>Enquiry Code</th>
										<th>Enquiry Desc</th>
										<th>Mapping Details</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$qry_dtls = mysqli_query($con, "SELECT x.`id`, x.`org_id`, x.`demant_account`, x.`BatchId`, x.`BenCode`, x.`BenAcctNo`, x.`BenIFSC`, x.`BatchRefNo`, x.`StatusCode`,  x.`StatusDesc`, x.`StatusCode_enqry`, x.`StatusDesc_enqry`, x.`created_by`, x.`created_date`, o.`organisation` FROM `fin_beneficiary_bencode_details` x LEFT JOIN `prj_organisation` o ON x.`org_id` = o.`id` WHERE x.`bene_req_id`='$main_id'");
									if ($qry_dtls && mysqli_num_rows($qry_dtls) > 0) {
										$sl = 0;
										while ($row_dtls = mysqli_fetch_object($qry_dtls)) {
											$sl++;
                                            $insrtid       = $row_dtls->id;
                                            $org_nm        = $row_dtls->organisation;
                                            $org_id        = $row_dtls->org_id;
                                            $demant_account= $row_dtls->demant_account;
											$BatchId       = $row_dtls->BatchId;
                                            $BenCode       = $row_dtls->BenCode;
                                            $BenAcctNo     = $row_dtls->BenAcctNo;
                                            $BenIFSC       = $row_dtls->BenIFSC;
											$BatchRefNo    = $row_dtls->BatchRefNo;
											$StatusCode    = $row_dtls->StatusCode;
											$StatusDesc    = $row_dtls->StatusDesc;
											$StatusCode_enqry= $row_dtls->StatusCode_enqry;
											$StatusDesc_enqry= $row_dtls->StatusDesc_enqry;
											$created_by    = $row_dtls->created_by;
											$createdNam    = getAllemployeedetails($con, $created_by);
											$created_date  = ($row_dtls->created_date != '') ? date('d-m-Y H:i:s', strtotime($row_dtls->created_date)) : '';
                                            
											$statusClass = ($StatusCode_enqry == 'A' && $StatusDesc_enqry == 'Active') ? 'text-success' : 'text-danger';
											if($StatusCode_enqry =='I' && $StatusDesc_enqry =='InActive' && ($sessionid=='520' || $sessionid=='1')){
												$check_inquiry = '<button type="button" class="btn btn-warning btn-xs mb-1" style="font-size:12px" onclick="raiseEnquiryStatus('.$insrtid.', '.$main_id.', '.$org_id.', \''.$demant_account.'\', \''.$BatchRefNo.'\', \''.$BenCode.'\', \''.$StatusCode.'\')">Active Enquiry Status</button>';
											}else{
												$check_inquiry = '';
											}
											?>
											<tr>
												<td><?php echo $sl; ?></td>
												<td><?php echo $org_nm; ?></td>
												<td><?php echo $demant_account; ?></td>
												<td style="color: blue; font-weight: bold;"><?php echo $BatchId; ?></td>
												<td style="color: maroon; font-weight: bold;"><?php echo $BenCode; ?></td>
												<td><?php echo $BenAcctNo; ?></td>
												<td><?php echo $BenIFSC; ?></td>
												<td style="color: #6f42c1; font-weight: bold;"><?php echo $BatchRefNo; ?></td>
												<td><?php echo $StatusCode; ?></td>
												<td><?php echo $StatusDesc; ?></td>
												<td><?php echo $createdNam; ?></td>
												<td><?php echo $created_date; ?></td>
												<td class="<?php echo $statusClass; ?>"><?php echo $StatusCode_enqry; ?></td>
												<td class="<?php echo $statusClass; ?>"><?php echo $StatusDesc_enqry; ?></td>
												<td>
													<?php echo $check_inquiry;?>
												</td>
											</tr>
											<?php
										}
									} else {
										?>
										<tr>
											<td colspan="15" style="color: #6f42c1; font-weight: bold; text-align: center;">
												No Record Found
											</td>
										</tr>
										<?php
									}
									?>
								</tbody>
							</table>
						</div>

					</div>
				</div>
			</div>
		</div>
		<!--Indusind Bank Benecode Details End-->

		<!--action history-->
		<div class="row">			
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="panel panel-default">
					<div class="panel-heading bg-dark">
						<h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Beneficiary Approved Trail:</h5>
					</div>
					<!-- /.panel-heading -->
					<div class="panel-body">
						<div class="table-responsive" style="max-height:230px">
							<table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
								<thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
									<tr class="bg-success">
										<th style="width: 73px;">Sl.NO</th>
										<th>Approval Remark</th>
										<th>Action By</th>
										<th>Date</th>
										<th>IP Address</th>
										<th>Message</th>
										<th>Attachment</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$sqlquery = mysqli_query($con, "SELECT x.*,y.`fullname` from fin_beneficiary_accunt_apvl x LEFT JOIN mstr_emp y ON x.`aprvl_id`=y.`id` WHERE x.`benficary_acunt_id`='$main_id' ORDER BY x.id DESC");
									$i = 0;
									while ($row = $sqlquery->fetch_object()) {
										$i++;
										$message = $row->msg;
										$ip_address = $row->ip_address;
										$hisry_id = $row->id;
										$histry_img = $row->apvl_attch;
										if ($row->created_at != '0000-00-00 00:00:00') $created_at = $row->created_at;
										else $created_at = $row->updated_on;
										$aprvl_by =  $row->fullname;

										/*if($row->act_status ==0)$remarks = 'Raised';
											else if($row->act_status ==7)$remarks = 'Updated';
											else{
											if($row->remarks!='')$remarks = $row->remarks;
											else $remarks = '';
											}*/
										if ($row->remarks == '0') {
										    $remarks = 'Raised';
										} else {
										    $remarks = $row->remarks;
										}
										?>
										<tr>
										    <td><?php echo $i; ?></td>
											<td><?php echo $remarks; ?></td>
											<td><?php echo $aprvl_by; ?></td>
											<td><?php echo $created_at; ?></td>
											<td><?php echo $ip_address; ?></td>
											<td><?php echo $message; ?></td>
											<td>
												<?php
												if ($histry_img != '') {
													?>
													<a data-toggle="modal" data-target="#fstapvlExampleModal<?php echo $hisry_id; ?>"> <?php echo $histry_img; ?> </a>
													<?php
												}
												?>
												<!-- Modal start Approval-->
												<div class="modal fade" id="fstapvlExampleModal<?php echo $hisry_id; ?>" tabindex="-1" role="dialog">
													<div class="modal-dialog" role="document">
														<div class="modal-content">
															<div class="modal-header">
																<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
																</button>
																<h5 class="modal-title"><b style="text-align: center;">Approval Attachment</b></h5>
															</div>
															<div class="modal-body">
																<div class="text-center imgDiv">
																<img src="<?php echo 'images/approval_attch/' . $histry_img; ?>" class="rounded mx-auto d-block" height="220" width="220">
																</div>
															</div>
															<div class="modal-footer">
																<a href="download_beneficry_img.php?id=<?php echo $hisry_id; ?>&&download_fil_id=images/approval_attch/<?php echo $histry_img; ?>">
																<span class="btn btn-primary">Download</span></a>
															</div>
														</div>
													</div>
												</div>
												<!-- Modal end-->
											</td>
										</tr>
									<?php
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>			
		</div>
		<!--action history-->
	</section>
	    <!-- Start Modal -->
	    <!-- it is show when get any response  or error-->
		<div class="modal fade" id="resultAlertModal" tabindex="-1" data-backdrop="static" data-keyboard="false">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-body text-center" id="resultAlertMsg" style="padding:30px; font-size:15px;"></div>
					<div class="modal-footer justify-content-center">
						<button type="button" class="btn btn-primary" id="resultAlertOkBtn">OK</button>
					</div>
				</div>
			</div>
		</div>
		<!-- Remark Modal -->
        <div class="modal fade" id="remarkModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Raise Enquiry Remark</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="enquiryRemark">Enter Remark <span class="text-danger">*</span></label>
                            <textarea id="enquiryRemark" class="form-control" rows="3" placeholder="Type your remark here..."></textarea>
                            <small id="remarkError" class="text-danger" style="display:none;">Remark is required.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="btnSubmitEnquiry">Submit Enquiry</button>
                    </div>
                </div>
            </div>
        </div>
		<!-- End Modal -->
    </div>
<?php 
require_once('../../new_footer.php'); 
require_once('mng_benecode/function_ajax.php'); 
//============ Get Final Approval stage 
$cashstatus = Checkcashstatus($con, $menu_id); //  financial cash statuse 

$recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menu_id'");
$getrecid = mysqli_fetch_object($recordetails);
$parent_id = $getrecid->id;
if ($cashstatus == '0') {
	$approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $fetch->stage_no . "' ORDER BY stage_no ASC LIMIT 1");
	$getstage_details = mysqli_fetch_object($approval_sqrydtls);
	$appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
	
}
?>


<script type="text/javascript">
	$(document).ready(function() {
		ezoom.onInit($('.imgDiv img'), {
			hideControlBtn: false,
			onClose: function(result) {
				console.log(result);
			},
			onRotate: function(result) {
				console.log(result);
			},
		});

	});
</script>
<script>
	/*if(responese==1){
		swal({
		title: 'Beneficiary Account!',
		text: 'Successfully Approved !',
		type: 'success',
		confirmButtonColor: '#27934b',
		confirmButtonText: 'Ok'
		}).then((result) => {
			if (result.value == true) {
				<?php if (isset($_GET['types'])) { ?>
				window.location.href = '../../approvals/pendingapprovals.php';
				<?php } else { ?>
				window.location.href = 'beneficiary_acuntlist.php';
				<?php } ?>
			}
		});
</script>
<script>
	document.getElementById('approveformdata').addEventListener('submit', function(e) {
		e.preventDefault();
		$('#submit').prop('disabled', true).text('Processing...');
		<?php if ($fetch->import_type == '1' && $stage_no == '0' && $apvl_status == '0' && $bnkdtls_attch == '' && $bhimscrnshot_attch == '') { ?>
			// First call Axis API
			var beneficiaryId = "<?php echo $fetch->beneficiary_nm; ?>";
			var beneficiaryaccountno = "<?php echo $fetch->account_no; ?>";
			<?php if($fetch->accunt_type == 'Domestic'){ ?> 
			var beneficiaryifsc = "<?php echo $fetch->domtic_ifsc; ?>";
			<?php }else{ ?>
			var beneficiaryifsc = "<?php echo $fetch->swift_code; ?>";
			<?php } ?>
			var bankname = "<?php echo $fetch->banknm; ?>";

			$.ajax({
				url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/axisbnkbeneficiaryadd.php',
				type: 'POST',
				data: {
					beneficiaryId: beneficiaryId,
					beneficiaryaccountno: beneficiaryaccountno,
					beneficiaryifsc: beneficiaryifsc,
					bankname: bankname
				},
				success: function(firstResponse) {
					if (firstResponse == 1) {
						// If Axis API success, then call approval AJAX
						var formData = new FormData(document.getElementById('approveformdata'));
						$.ajax({
							url: "beneficiary_aprovalajx.php",
							data: formData,
							type: 'POST',
							contentType: false,
							processData: false,
							success: function(data) {
								if (data == 1) {
									swal({
									title: 'Beneficiary Account',
									text: 'Successfully Approved!',
									type: 'success',
									timer: 500,               // Auto close after 2 seconds
									showConfirmButton: true   // Hide OK button
									});
									setTimeout(function() {
									window.location.href = "<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/beneficiary_acuntlist_pending.php";
									}, 500);
								}
							},
							error: function(xhr, status, error) {
								$('#responseerror').append('<br>Approval AJAX error: ' + error);
								$('#submit').prop('disabled', false).text('Submit');
							}
						});
					} else if (firstResponse == 2) {
						alert('Please Try Again! Record is not updated');
					}
				},
				error: function(xhr, status, error) {
					$('#responseerror').append('<br>Axis API call error: ' + error);
					$('#submit').prop('disabled', false).text('Submit');
				}
			});
        <?php } else if (($fetch->import_type == '0' || $fetch->import_type == '1') && $appro_stage_no == 0) { ?>

		    var beneficiaryId = "<?php echo $fetch->beneficiary_nm; ?>";
			var beneficiaryaccountno = "<?php echo $fetch->account_no; ?>";
			<?php if($fetch->accunt_type == 'Domestic'){ ?> 
			var beneficiaryifsc = "<?php echo $fetch->domtic_ifsc; ?>";
			<?php }else{ ?>
			var beneficiaryifsc = "<?php echo $fetch->swift_code; ?>";
			<?php } ?>
			var bankname = "<?php echo $fetch->banknm; ?>";
			var subtype_id = "<?php echo $fetch->subtype; ?>";
			var main_id = "<?php echo $_GET['id']; ?>";
            //========================================================
			// ---- Show loading overlay ----
            showLoadingOverlay('Processing beneficiary batch, please wait...');

            $.ajax({
				url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/api/indusind_bnk/batch_beneficiary_multi.php',
				type: 'POST',
				data: {
					beneficiaryId: beneficiaryId,
					beneficiaryaccountno: beneficiaryaccountno,
					beneficiaryifsc: beneficiaryifsc,
					bankname: bankname,
					subtype_id: subtype_id,
					main_id: main_id
				},
				dataType: 'json',
				success: function(batchResponse) {
		
					if (!batchResponse.success) {
						// alert('Batch time getting error, please try again.');
						// $('#submit').prop('disabled', false).text('Submit');
						// return;
						hideLoadingOverlay();
						//$('#submit').prop('disabled', false).text('Submit');
						showResultAlert('Batch time getting error, please try again.');
						return;
					}
		            
					//========== Approval Process==============
					// ---- Update loading text ----
					updateLoadingText('Finalizing approval, please wait...');
					var formData = new FormData(document.getElementById('approveformdata'));
					$.ajax({
						url: "beneficiary_aprovalajx.php",
						data: formData,
						type: 'POST',
						contentType: false,
						processData: false,
						success: function(data) {
							if (data == 1) {
								swal({
									title: 'Beneficiary Account',
									text: 'Successfully Approved!',
									type: 'success',
									timer: 500,
									showConfirmButton: true
								});
								setTimeout(function() {
									window.location.href = "<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/beneficiary_acuntlist_pending.php";
								}, 500);
							}
						},
						error: function(xhr, status, error) {
							//$('#responseerror').append('<br>Approval AJAX error: ' + error);
							//$('#submit').prop('disabled', false).text('Submit');
							hideLoadingOverlay();
							//$('#submit').prop('disabled', false).text('Submit');
							showResultAlert('Approval AJAX error: ' + error);
						}
					}); 
				},
				error: function(xhr, status, error) {
					//$('#responseerror').append('<br>Batch AJAX error: ' + error);
					//$('#submit').prop('disabled', false).text('Submit');
					hideLoadingOverlay();
					//$('#submit').prop('disabled', false).text('Submit');
					showResultAlert('Batch AJAX error: ' + error);
				}
			});

            //========================================================
        <?php } else { ?>
            var formData = new FormData(this);
			$.ajax({
				url: "beneficiary_aprovalajx.php",
				data: formData,
				type: 'POST',
				contentType: false,
				processData: false,
				success: function(data) {
					// if (data == 1) {
					
					//   swal({
					//     title: 'Beneficiary Account',
					//     text: 'Successfully Approved !',
					//     type: 'success',
					//     confirmButtonColor: '#27934b'
					//   }, function() {
					//     window.location = "<?php //echo SITE_URL; ?>/basic/master_fin/beneficiary/beneficiary_acuntlist_pending.php";
					//     //window.history.back();
					//   });
					// }
					if (data == 1) {
						swal({
							title: 'Beneficiary Account',
							text: 'Successfully Approved!',
							type: 'success',
							timer: 500,               // Auto close after 2 seconds
							showConfirmButton: true   // Hide OK button
						});
						setTimeout(function() {
						window.location.href = "<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/beneficiary_acuntlist_pending.php";
						}, 500);
					}
				}
			});
        <?php } ?>
    });
</script>
<script>
	//-- rechecked 
	function actionbtn_function1(action, main_id, stage_no, apvl_status, menu_id, creator) {
		//alert(action+','+main_id+','+stage_no+','+apvl_status+','+menu_id+','+creator);

		if (action == 'recheck_btn') {
		var rechek_msg = $("#rechek_msg").val();
		if (rechek_msg == '') {
			$(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
			$(".reqaprvlmsgmsg").delay(4000).fadeOut();
			$('#rechek_msg').css("border", "1px solid #ec1313");
			$('#rechek_msg').focus();
			return false;
		} else {
			$.ajax({
			url: 'beneficiary_aprovalajx.php',
			data: {
				action: action,
				main_id: main_id,
				stage_no: stage_no,
				apvl_status: apvl_status,
				menu_id: menu_id,
				creator: creator,
				rechek_msg: rechek_msg
			},
			type: 'POST',
			success: function(responese) {
				//console.log(responese);
				if (responese == 1) {
				swal({
					title: 'Beneficiary Account!',
					text: 'Successfully Rechecked !',
					type: 'success',
					confirmButtonColor: '#27934b',
					confirmButtonText: 'Ok'
				}, function() {
					//window.location = "beneficiary_acuntlist.php";
					window.history.back();
				});
				}
			}
			})
		}
		}
	}
	//-- Reject
	function actionbtn_function(action, main_id, stage_no, apvl_status, menu_id, creator) {
		//alert(action+','+main_id+','+stage_no+','+apvl_status+','+menu_id+','+creator);
		if (action == 'reject_btn') {
			var cancel_msg = $("#cancel_msg").val();
			if (cancel_msg == '') {
				$(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
				$(".reqaprvlmsgmsg").delay(4000).fadeOut();
				$('#cancel_msg').css("border", "1px solid #ec1313");
				$('#cancel_msg').focus();
				return false;
			} else {
				$.ajax({
					url: 'beneficiary_aprovalajx.php',
					data: {
						action: action,
						main_id: main_id,
						stage_no: stage_no,
						apvl_status: apvl_status,
						menu_id: menu_id,
						creator: creator,
						cancel_msg: cancel_msg
					},
				    type: 'POST',
					success: function(responese) {
						//console.log(responese);
						if (responese == 1) {
						swal({
							title: 'Beneficiary Account!',
							text: 'Successfully Rejected !',
							type: 'success',
							confirmButtonColor: '#f12525',
							confirmButtonText: 'Ok'
						}, function() {
							//window.location = "beneficiary_acuntlist.php";
							window.history.back();
						});
						}
					}
				})
			}
		}
	}
</script>
