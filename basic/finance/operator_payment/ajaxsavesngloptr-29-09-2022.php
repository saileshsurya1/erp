<?php require_once('../../config.php'); ?>

<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<?php
	#Code to save Single Operators Rate
	if( $_REQUEST["selprojname2"] && $_REQUEST['selsubprj2'] && $_REQUEST['seloperator'])
	{
		$projectid = $_REQUEST['selprojname2'];
		$subprojectid = $_REQUEST['selsubprj2'];
		$optrid = $_REQUEST['seloperator'];

		$stateid = $_REQUEST['hidstate'];
		$distid = $_REQUEST['hiddist'];
		$blockid = $_REQUEST['hidblock'];
		$gpid = $_REQUEST['hidgp'];
		$villageid = $_REQUEST['hidvillage'];

		$habitatid = $_REQUEST['hidhabitat'];
		$projectrate = $_REQUEST['projrate2'];
   
		$assignedcost = $_REQUEST['txtassignedrate']; 
		$ratefor = $_REQUEST['hidratefor'];

		
		# Duplicate Record Checking
		if($optrid!="" && $assignedcost < 0 || $assignedcost=="" || $assignedcost==null){
			$duplicatesql =  "SELECT * FROM `prj_optr_rate` WHERE `operatorid`='$optrid' AND status='1'";
			$duplicatedata = mysqli_query($con, $duplicatesql);
			$numRows = mysqli_num_rows($duplicatedata);
			if($numRows >=1){
				$response = 2;
			}
		}
		else if($optrid!="" && $assignedcost > 0){
			$approvalchk = "SELECT * FROM `prj_optr_rate` WHERE `operatorid`='$optrid' AND aprvstatus='1' OR aprvstatus='2'";
			$alreadyaprvd = mysqli_query($con, $approvalchk);
			$affectedrows = mysqli_affected_rows($con);
			if($affectedrows==1){
				$response = 3;
			}
			else{
				$updtoptrcost = "UPDATE `prj_optr_rate` SET `optrrate`='$projectrate' 
								WHERE `projectid`='$projectid' AND `subprojectid`='$subprojectid' AND `operatorid`='$optrid' AND aprvstatus!='1' AND aprvstatus!='2' AND status!='0'";
			
				$mstr_updated = mysqli_query($con, $updtoptrcost);
				$affectedrows = mysqli_affected_rows($con);
				if($affectedrows==1){
					$response = 1;
				}else{
					$response = 0;
				}
			}
		}
		/*else if($ratefor=='sngl_optr' && $assignedcost > 0)
		{
			$updtoptrcost = "UPDATE `prj_optr_rate` SET `optrrate`='$projectrate' 
							WHERE `projectid`='$projectid' AND `subprojectid`='$subprojectid' AND `operatorid`='$optrid' AND aprvstatus!='1' AND aprvstatus!='2'";
			
			$mstr_updated = mysqli_query($con, $updtoptrcost);
			$affectedrows = mysqli_affected_rows($con);
			if($affectedrows==1){
				$response = 1;
			}
			else{
				$response = 3;
			}
		}
		else if($ratefor=='all_optr' && $assignedcost > 0)
		{
			$updtoptrcost = "UPDATE `prj_optr_rate` SET `optrrate`='$projectrate' 
							WHERE `projectid`='$projectid' AND `subprojectid`='$subprojectid' AND `operatorid`='$optrid' AND aprvstatus!='1' AND aprvstatus!='2'";
			
			$mstr_updated = mysqli_query($con, $updtoptrcost);
			$affectedrows = mysqli_affected_rows($con);
			if($affectedrows==1){
				$response = 1;
			}
			else{
				$response = 3;
			}
		}*/
		else
		{
			$prjoptrrateInsert = "INSERT INTO `prj_optr_rate` (`projectid`, `subprojectid`, `operatorid`, `optr_ratefor`, `stateid`, `distid`, `blockid`, `gpid`, `villageid`, `habitatid`, `optrrate`, `aprvstatus`, `holdstatus`, `approvedby`, `approvaldate`, `updatestatus`, `updatedby`, `updateddate`, `status`) 
			VALUES('$projectid', '$subprojectid', '$optrid', 'sngl_optr', '$stateid', '$distid', '$blockid', '$gpid', '$villageid', '$habitatid', '$projectrate', '0', '0', '$sesid', NOW(), '0', '0', '', '1')";

			$prjoptrrateInsertAprvl = "INSERT INTO `prj_optr_rate_approval_details`(optrid, approvaldate, approvalstatus, holdstatus, approvedby, remarks)
			VALUES('$optrid', NOW(), '0', '0', '$sesid', 'Raised')";

			$projrate_inserted = mysqli_query($con, $prjoptrrateInsert);
			$projrate_insertedAprvl = mysqli_query($con, $prjoptrrateInsertAprvl);

			if($projrate_inserted && $projrate_insertedAprvl){
				$response = 1;
			}
			else{
				$response = 0;
			}
		}
		echo $response;
	}
?>