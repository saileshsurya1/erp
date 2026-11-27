<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../../corporate_sales/commonFunction.php');
include_once('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';

$sessionid = isset($_SESSION['ERP_SESS_ID']) ? $_SESSION['ERP_SESS_ID'] : 0;
$current_user_nm = getAllemployeedetails($con, $sessionid, true);

if(isset($_GET['posmastid'])){
    $posmastid = (int) $_GET['posmastid'];

    $TenderFetchsql = "SELECT * FROM bidder_positionmaster WHERE id='$posmastid'"; 
    $Tenderforesult = mysqli_query($con, $TenderFetchsql);
    $total_data = mysqli_num_rows($Tenderforesult);

    $row = mysqli_fetch_assoc($Tenderforesult);
        $posmast_id = $row['id'];  
        $posmast_name = $row['posmast_name'];  
        $created_by = $row['created_by'];
        $created_bynm = getAllemployeedetails($con, $created_by); 
        $created_date = date('d-m-Y', strtotime($row['created_date']));
        $updated_bynm = ($row['updated_by'] != 0) ? getAllemployeedetails($con, $row['updated_by']) : 'N/A';
        $updated_date = !empty($row['updated_date']) ? date('d-m-Y H:i:s', strtotime($row['updated_date'])) : 'N/A';
}
?>
	<title> View Position Master: Suryam Group </title>
	<div id="page-wrapper">
		<section class="top-sec">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
					<div class="alert alert-success" style="position:relative; margin-bottom:15px;">
						<h4 style="text-align:center; margin:0; line-height:5px;">
                        View Position Master Details
                    </h4>
						<a href="#" onclick="location.href=document.referrer; return false;" style="position:absolute; right:15px; top:50%; transform:translateY(-50%);"> <i class="fa-solid fa-square-left fa-2xl"> </i> </a>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
						<div class="form-group">
							<label> <strong> Position Name :</strong> </label> <?=$posmast_name?> </div>
					</div>
					<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
						<div class="form-group">
							<label> <strong> Created By :</strong> </label> <?=$created_bynm?> </div>
					</div>
					<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
						<div class="form-group">
							<label> <strong> Created Date :</strong> </label> <?=$created_date?> </div>
					</div>
					<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
						<div class="form-group">
							<label> <strong> Updated By :</strong> </label> <?=$updated_bynm?> </div>
					</div>
					<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
						<div class="form-group">
							<label> <strong> Updated Date :</strong> </label> <?=$updated_date?> </div>
					</div>
				</div>
			</div>
		</section>
	</div>
	<?php require_once('../../../new_footer.php'); ?>