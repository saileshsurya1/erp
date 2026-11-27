<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
	//require_once('function.php');
    error_reporting(E_ERROR | E_PARSE);

	$report_id = $_SESSION['ERP_SESS_ID'];
	$prj_id = $_GET['prj_id'];
	$projecttype = $_GET['ptype'];
	$sub_prj_id = $_GET['sub_prj_id'];
	$unique_val = $_GET['unique_val'];

?>
 <?php require_once('../../workflownotif.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: daily_progress_report.php <self page name>
# About Page: This page is used to enter Daily progress report for site employee.
        
# Modification By: subham behera
# Modification Date: 2023-06-28

# Linked Page(s): getpmid.php, get_dpr_loctn.php, get_dpr_site.php, get_dpr_subwork.php, getsp.php, get_dpr_vendor.php, get_dpr_unit.php, get_show_percent.php, get_bmvlu.php, getmaterial.php, get_asgn_qty.php, get_dpr_district.php, get_ttl_prcnt.php
# Database Tables: prj_dpr_work, prj_dpr_pm, prj_dpr_subwork, prj_dpr_sitepic, prj_dpr_material, prj_dpr_site_issue, prj_dpr_labour, prj_dpr_expense, prj_dpr_approval, prj_store_dpr_work, prj_store_dpr_pm, prj_store_dpr_remarks, prj_site_dpr_work, prj_site_dpr_pm, prj_site_work_detail

-->

<?php 
	// $new_val = $_GET['value'];
	// if($new_val == 'yes'){ 
?>
<?php

$history = "-1";
if(isset($_POST['dailysbmt'])) // Add query
{
	
	$report = $_SESSION['ERP_SESS_ID'];
	$remarks = $_POST['remarks'];
	//$reason = $_POST['reason'];
	$dpr_value = $_GET['value'];
	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");
	include_once('../../approvalmatrixfunction.php');
	$menulink = "project/panel/all_job_order_list.php";
	$menudlt="SELECT `id`,`menu_link` FROM master_menu WHERE menu_link ='".$menulink."'";
	$menudetails = mysqli_query($con,$menudlt);
	$menudetls=mysqli_fetch_object($menudetails);
	$menuid =  $menudetls->id;
	$query = mysqli_query($con,"SELECT * FROM module_approval_matrix  WHERE menu_id ='$menuid'");
	$fetch = mysqli_fetch_object($query);
	$parentmatrixid = $fetch->id;

	$totalstage="SELECT * FROM module_approval_matrix_details  WHERE parent_id ='$parentmatrixid'";
	$querydtls = mysqli_query($con,$totalstage);
	$totalaprstages = mysqli_num_rows($querydtls);

	$queryd = "INSERT INTO `prj_adj_job_dpr_work` (`report_submit_by`, `dpr_value`, `remarks`, `created_on`, `status`, `unique_id`,`totalapprovalstage`,`currentapprovalstage`,`nextapprovalstage`) VALUES ('$report', '$dpr_value',  '$remarks', '$created_on', '0', '$random','$totalaprstages','0','1')";

	$sqld = mysqli_query($con , $queryd);
	

	$pmngr = count($_POST['pmid']);
	for($n=0;$n<$pmngr;$n++){

		$pmid = $_POST['pmid'][$n];

		$query = "INSERT INTO `prj_dpr_pm` (`pmid`, `created_on`, `status`, `unique_id`) VALUES ('$pmid', '$created_on', '1', '$random')";

		$sql = mysqli_query($con , $query);
	}


	if ($sql) {

		$sub = count($_POST['project_name']);
		for($j=0;$j<$sub;$j++){

			$project_name = $_POST['project_name'][$j];
			$sp_id = $_POST['sub_project'][$j];
			$did = $_POST['did'][$j];
			$bid = $_POST['bid'][$j];
			$gid = $_POST['gid'][$j];
			$vid = $_POST['vid'][$j];
			$habitat = $_POST['habitat'][$j];
			$total_unit = $_POST['total_unit'][$j];
			
			$wrkng_unit = $_POST['wrkng_unit'][$j];
			$sub_work = $_POST['sub_work'][$j];
			$vendor_name = $_POST['vendor_name'][$j];
			$jo_no = $_POST['jo_no'][$j];
			$no_of_labour = mysqli_real_escape_string($con, $_POST['no_of_labour'][$j]);
			//$compl_vendor = mysqli_real_escape_string($con, $_POST['compl_vendor'][$j]);
			$work_value = mysqli_real_escape_string($con, $_POST['work_value'][$j]);
			$work_percent = mysqli_real_escape_string($con, $_POST['work_percent'][$j]);
			$habi_work_percent = mysqli_real_escape_string($con, $_POST['totalwork_percent'][$j]);
			    $activity = $_POST['activity'][$j];
				$resp_name = $_POST['resp_name'][$j];

			if($activity == 'Completed'){
				$cmpl_dt = date('Y-m-d H:i:s');
				$cmplt_unit = $wrkng_unit;
			}else{
				$cmpl_dt = '';
				$cmplt_unit = '0';
			}

			$work_remark = mysqli_real_escape_string($con,$_POST['work_remark'][$j]);

			 //echo 'Sub-in-loop: '.$sub_work;
			    $chk="select * from prj_adj_job_subwork where jo_no='$jo_no' AND unique_id='$random'";
                $checkkey=mysqli_query($con,$chk);
                $checkrowkey=mysqli_num_rows($checkkey);

                    if($checkrowkey>0){
					}else{
						$inssub = mysqli_query($con, "INSERT INTO `prj_adj_job_subwork` (`project_name`, `sub_prj_id`, `total_unit`, `cmplt_unit`, `wrkng_unit`, `sub_work`, `vendor_name`,`jo_no`, `no_of_labour`, `work_value`, `work_percent`, `habi_work_percent`,`activity`,`resp_name`, `cmpl_dt`, `work_remark`, `unique_id`, `status`, `created_on`,`ptype`) VALUES ('$project_name', '$sp_id', '$total_unit', '$cmplt_unit', '$wrkng_unit', '$sub_work', '".trim($vendor_name)."','$jo_no', '$no_of_labour', '$work_value', '$work_percent','$habi_work_percent', '$activity','$resp_name','$cmpl_dt', '$work_remark', '$random', '1', '$created_on','$projecttype') ");
						$lstid=mysqli_insert_id($con);
						 $updtsql = mysqli_query($con, "UPDATE prj_adj_job_dpr_work SET pj_id= $project_name,spj_id=$sp_id WHERE unique_id=" . $random);
		

					}

			

		// File upload configuration
	    $targetDir = "sitepic/";
	    $allowTypes =array('jpg', 'png', 'jpeg', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx','txt');
	    //array('jpg','png','jpeg','gif','pdf');
	   // array('jpg', 'png', 'jpeg', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx','txt');
	    
	    $statusMsg = $errorMsg = $insertValuesSQL = $errorUpload = $errorUploadType = '';
		
		//	$c = count($_FILES['site_pic'.$j]['name']);
		//	echo $c;
	
	    if(!empty(array_filter($_FILES['site_pic'.$j]['name']))){
	        foreach($_FILES['site_pic'.$j]['name'] as $key=>$val){
	            // File upload path
	            $fileName = basename($_FILES['site_pic'.$j]['name'][$key]);
	            $targetFilePath = $targetDir . $fileName;
	            
	            // Check whether file type is valid
	            $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);
	            $file_name = time().rand(10000,99999).'.'.$fileType;
	            if(in_array($fileType, $allowTypes)){
	                // Upload file to server
	                if(move_uploaded_file($_FILES["site_pic".$j]["tmp_name"][$key], 'sitepic/'.$file_name)){
	                    // Image db insert sql
	                   // $insertValuesSQL .= "('".$fileName."', NOW()),";
					   
					       $insertFile = $file_name;
	                }else{
	                    $errorUpload .= $_FILES['site_pic'.$j]['name'][$key].', ';
	                }
	            }else{
	                $errorUploadType .= $_FILES['site_pic'.$j]['name'][$key].', ';
	            }
	        //}
	        
	        if(!empty($insertFile)){
	            $insertFile = trim($insertFile,',');
	              //echo 'Sub-in-image: '.$sub_work;
	            // Insert image file name into database
				// $chk2="select * from prj_adj_job_sitepic where created_on='$created_on'";
                // $checkkey2=mysqli_query($con,$chk2);
                // $checkrowkey2=mysqli_num_rows($checkkey2);

                //     if($checkrowkey2>0){
				// 	}else{
						$insert = mysqli_query($con,"INSERT INTO `prj_adj_job_sitepic`(`project_name`,`site_name`,`site_pic`, `created_on`,`unique_id`,`status`) VALUES ('$project_name','$habitat','$insertFile','$created_on','$random','1')");
					//}
	           
	            if($insert){
	                $errorUpload = !empty($errorUpload)?'Upload Error: '.$errorUpload:'';
	                $errorUploadType = !empty($errorUploadType)?'File Type Error: '.$errorUploadType:'';
	                $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType;
	                $statusMsg = "Files are uploaded successfully.".$errorMsg;
					echo '<script>
					function myFunction() {
					  location.replace("additional_job_order_list_user.php")
					}
					</script>' ;

	            }else{
	                $statusMsg = "Sorry, there was an error uploading your file.";
	            }
	        }
			
	    } 
	 } 
	  else{
	         $statusMsg = 'Please select a file to upload.';
	     }

	    
	     	// if(isset($_POST['choose_mat'])){
		    //   $nm = count($_POST['choose_mat']);
		   
		    // 	for ($i=0; $i <$nm ; $i++) { 

			//         $numat = $_POST['choose_mat'][$i];
			//      	$material_name = mysqli_real_escape_string($con, $_POST["material_name$numat"]);
			//         $uom = mysqli_real_escape_string($con, $_POST["uom$numat"]);
			//         $used_quantity = mysqli_real_escape_string($con,$_POST["used_quantity$numat"]);
			//         $quantity_dmg = mysqli_real_escape_string($con,$_POST["quantity_dmg$numat"]);
			//         $theft_qty = mysqli_real_escape_string($con,$_POST["theft_qty$numat"]);
			//         $pndng_qty = mysqli_real_escape_string($con,$_POST["pndng_qty$numat"]);

			// 		$new_query = "INSERT INTO `prj_dpr_material` (`sub_work`,`material_name`, `uom`, `used_quantity`, `quantity_dmg`, `theft_qty`, `pndng_qty`, `unique_id`, `status`, `created_on`) VALUES ('$sub_work','$material_name', '$uom', '$used_quantity', '$quantity_dmg', '$theft_qty', '$pndng_qty', '$random', '1', '$created_on')"; 

			//     	$new_sql = mysqli_query($con, $new_query);


	    	// 	}
	    	// }
		
	}

		// $issue = count($_POST['site_issue']);
		// for($k=0; $k<$issue;$k++){

		// 	$issues = $_POST['issues'][$k];
		// 	if($issues != 'noissue'){
		// 		$site_issue = mysqli_real_escape_string($con, $_POST['site_issue'][$k]);
		// 	}else{
		// 		$site_issue = '';
		// 	}
			

		// 	$new_issue = mysqli_query($con, "INSERT INTO `prj_dpr_site_issue` (`issues`,`site_issue`, `unique_id`, `status`, `created_on`) VALUES ('$issues', '$site_issue', '$random', '1', '$created_on') ");
		// }

	}

	// if(isset($_POST['local_lbr'])){

	// 	$cnt = count($_POST['head_labour']);

	// 	for($i=0;$i<$cnt;$i++){

	// 		$head_labour = $_POST['head_labour'][$i];
	// 		$lbr_cntct_no = $_POST['lbr_cntct_no'][$i];
	// 		$lbr_qty = $_POST['lbr_qty'][$i];
	// 		$lbr_amt = $_POST['lbr_amt'][$i];
	// 		$lbr_remarks = $_POST['lbr_remarks'][$i];
	// 		$lbr_pndng = $_POST['lbr_pndng'][$i];

	// 		$lbr_ins = mysqli_query($con, "INSERT INTO `prj_dpr_labour` (`head_labour`, `lbr_cntct_no`, `lbr_qty`, `lbr_amt`, `lbr_remarks`, `lbr_pndng`, `unique_id`, `status`, `created_on`) VALUES ('$head_labour', '$lbr_cntct_no', '$lbr_qty', '$lbr_amt', '$lbr_remarks', '$lbr_pndng', '$random', '1', '$created_on') ");
	// 	}
	//  }


// 	    $fuel_amount = mysqli_real_escape_string($con,$_POST['fuel_amount']);
// 		$distance_fuel = mysqli_real_escape_string($con,$_POST['distance_fuel']);
// 		$distance_from = mysqli_real_escape_string($con,$_POST['distance_from']);
// 		$distance_to = mysqli_real_escape_string($con,$_POST['distance_to']);
// 		$auto_amount = mysqli_real_escape_string($con,$_POST['auto_amount']);
// 		$distance_auto = mysqli_real_escape_string($con,$_POST['distance_auto']);
// 		$auto_distance_from = mysqli_real_escape_string($con,$_POST['auto_distance_from']);
// 		$auto_distance_to = mysqli_real_escape_string($con,$_POST['auto_distance_to']);
// 		$labour_no = mysqli_real_escape_string($con,$_POST['labour_no']);
// 		$labour_amount = mysqli_real_escape_string($con,$_POST['labour_amount']);
// 		$local_material_details = mysqli_real_escape_string($con,$_POST['local_material_details']);
// 		$local_material_qty = mysqli_real_escape_string($con,$_POST['local_material_qty']);
// 		$local_material_amt = mysqli_real_escape_string($con,$_POST['local_material_amt']);

// 		if($_FILES['local_material_file']['name'] != ''){
// 			$exto8 = pathinfo($_FILES['local_material_file']['name'], PATHINFO_EXTENSION);
// 			$file_name1 = time().rand(100000,999999).'.'.$exto8;
// 		}else{
// 			$file_name1 = '';
// 		}

// 		if($_FILES['other_file']['name'] != ''){
// 			$exto9 = pathinfo($_FILES['other_file']['name'], PATHINFO_EXTENSION);
// 			$file_name2 = time().rand(100000,999999).'.'.$exto9; 
// 		}else{
// 			$file_name2 = '';
// 		}
// 		$other_details = mysqli_real_escape_string($con,$_POST['other_details']);
// 		$other_amount = mysqli_real_escape_string($con,$_POST['other_amount']);

// 		$upl1 = move_uploaded_file($_FILES['local_material_file']['tmp_name'], 'local_material_receipt/'.$file_name1);
// 		$upl2 = move_uploaded_file($_FILES['other_file']['tmp_name'], 'other_receipt/'.$file_name2);

// 		$queryexp = "INSERT INTO `prj_dpr_expense` (`fuel_amount`,`distance_fuel`,`distance_from`,`distance_to`,`auto_amount`,`distance_auto`,`auto_distance_from`,`auto_distance_to`,`labour_no`,`labour_amount`,`local_material_details`,`local_material_qty`,`local_material_amt`,`local_material_file`,`other_details`,`other_amount`, `other_file`, `created_on`, `status`, `unique_id`) VALUES ('$fuel_amount','$distance_fuel','$distance_from','$distance_to','$auto_amount','$distance_auto','$auto_distance_from','$auto_distance_to','$labour_no','$labour_amount','$local_material_details','$local_material_qty','$local_material_amt', '$file_name1','$other_details','$other_amount', '$file_name2', '$created_on', '1', '$random')";

// 		$sqlexp = mysqli_query($con , $queryexp);

// 		$pm = count($_POST['pmid']);
// 		for($l=0;$l<$pm;$l++){

// 			$pmid = $_POST['pmid'][$l];

// 			$approveins = mysqli_query($con,"INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')");
// 		}
// 		//Raise status update
// 		$squeryl = mysqli_query($con,"INSERT INTO `prj_dpr_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$random','raised','$report','$created_on','0')");

// 	if ($inssub) {
		
// 		//WF Notification added
// 		$proj_nm = getDtls($con,'pname','prj_project','id',$project_name);
//         $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$sub_prj_id);

//         $notmsg = "New Work update for Project: ". $proj_nm. " and sub project: ".$sub_proj_nm." Habitat:". $habitat. " and created on date:".$created_on." Work update by:".$_SESSION['ERP_SESS_FULLNAME']." is pending for approval";
//         sendWfnotification($con,$notmsg,$lstid,"Work update",'','',$pmid,"project/panel/dpr_approve.php",$report_id);
//         //End Notification

// 		$msg="Daily Progress Report Submitted Successfully.";
// 		$history = "-2";
// 		header( "refresh:2;url=view_report.php" );
// 	}
// }
// ?>
 <?php //} ?>

<?php 
// 	// $new_val = $_GET['value'];
// 	// if($new_val == 'no'){ ?>
	
	<?php
// 	$history = "-1";
// 		if(isset($_POST['dailysbmt'])) // Add query
// {
// 		$report = $_SESSION['ERP_SESS_ID'];
// 		$reason = $_POST['reason'];
// 		$dpr_value = $_GET['value'];
// 		$created_on = date('Y-m-d H:i:s');
// 		$random = rand(100000,999999);

// 		$queryd = "INSERT INTO `prj_dpr_work` (`report_submit_by`, `reason`, `dpr_value`, `created_on`, `status`, `unique_id`) VALUES ('$report', '$reason', '$dpr_value', '$created_on', '1', '$random')";

// 		$sqld = mysqli_query($con , $queryd);

// 		$pmngr = count($_POST['pmid']);
// 		for($n=0;$n<$pmngr;$n++){

// 			$pmid = $_POST['pmid'][$n];

// 			$query = "INSERT INTO `prj_dpr_pm` (`pmid`, `created_on`, `status`, `unique_id`) VALUES ('$pmid', '$created_on', '1', '$random')";

// 			$sql = mysqli_query($con , $query);
// 		}

// 		$project_name = $_POST['project_name'];
// 		$sp_id = $_POST['sub_project_no'];
// 		$insprj = mysqli_query($con, "INSERT INTO `prj_dpr_subwork` (`project_name`, `sub_prj_id`, `unique_id`, `status`, `created_on`) VALUES ('$project_name', '$sp_id', '$random', '1', '$created_on') ");

// 		$fuel_amount = mysqli_real_escape_string($con,$_POST['fuel_amount']);
// 		$distance_fuel = mysqli_real_escape_string($con,$_POST['distance_fuel']);
// 		$distance_from = mysqli_real_escape_string($con,$_POST['distance_from']);
// 		$distance_to = mysqli_real_escape_string($con,$_POST['distance_to']);
// 		$auto_amount = mysqli_real_escape_string($con,$_POST['auto_amount']);
// 		$distance_auto = mysqli_real_escape_string($con,$_POST['distance_auto']);
// 		$auto_distance_from = mysqli_real_escape_string($con,$_POST['auto_distance_from']);
// 		$auto_distance_to = mysqli_real_escape_string($con,$_POST['auto_distance_to']);
// 		$labour_no = mysqli_real_escape_string($con,$_POST['labour_no']);
// 		$labour_amount = mysqli_real_escape_string($con,$_POST['labour_amount']);
// 		$local_material_details = mysqli_real_escape_string($con,$_POST['local_material_details']);
// 		$local_material_qty = mysqli_real_escape_string($con,$_POST['local_material_qty']);
// 		$local_material_amt = mysqli_real_escape_string($con,$_POST['local_material_amt']);

// 		if($_FILES['local_material_file']['name'] != ''){
// 			$exto6 = pathinfo($_FILES['local_material_file']['name'], PATHINFO_EXTENSION);
// 			$file_name1 = time().rand(100000,999999).'.'.$exto6;
// 		}else{
// 			$file_name1='';
// 		}

// 		if($_FILES['other_file']['name'] != ''){
// 			$exto7 = pathinfo($_FILES['other_file']['name'], PATHINFO_EXTENSION);
// 			$file_name2 = time().rand(100000,999999).'.'.$exto7; 
// 		}else{
// 			$file_name2='';
// 		}

// 		$other_details = mysqli_real_escape_string($con,$_POST['other_details']);
// 		$other_amount = mysqli_real_escape_string($con,$_POST['other_amount']);

// 		$upl1 = move_uploaded_file($_FILES['local_material_file']['tmp_name'], 'local_material_receipt/'.$file_name1);
// 		$upl2 = move_uploaded_file($_FILES['other_file']['tmp_name'], 'other_receipt/'.$file_name2);

// 		$queryexp = "INSERT INTO `prj_dpr_expense` (`fuel_amount`,`distance_fuel`,`distance_from`,`distance_to`,`auto_amount`,`distance_auto`,`auto_distance_from`,`auto_distance_to`,`labour_no`,`labour_amount`,`local_material_details`,`local_material_qty`,`local_material_amt`,`local_material_file`,`other_details`,`other_amount`, `other_file`, `created_on`, `status`, `unique_id`) VALUES ('$fuel_amount','$distance_fuel','$distance_from','$distance_to','$auto_amount','$distance_auto','$auto_distance_from','$auto_distance_to','$labour_no','$labour_amount','$local_material_details','$local_material_qty','$local_material_amt', '$file_name1','$other_details','$other_amount', '$file_name2', '$created_on', '1', '$random')";

// 		$sqlexp = mysqli_query($con , $queryexp);

// 		$pm = count($_POST['pmid']);
// 			for($l=0;$l<$pm;$l++){

// 				$pmid = $_POST['pmid'][$l];

// 				$approveins = mysqli_query($con,"INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')");
// 			}

// 		if ($sql) {
// 			$msg="Daily Progress Report Submitted Successfully.";
// 			$history = "-2";
// 			//header( "refresh:2;url=view_report.php" );
// 		}
} 
	?>


<?php //} ?>

<?php 
	// $new_val = $_GET['value'];
	// if($new_val == 'store'){ ?>
	
	<?php
// 	$history = "-1";
// 		if(isset($_POST['dailysbmt'])) // Add query
//    {
// 		$report = $_SESSION['ERP_SESS_ID'];
// 		$dpr_value = $_GET['value'];
// 		$project_id = $_POST['project_name'];
// 		$sub_project = $_POST['sub_project'];
// 		$dist_id = $_POST['dist_id'];
// 		$material_issue = $_POST['material_issue'];
// 		$material_rcv = $_POST['material_rcv'];

// 		if($_FILES['store_pic']['name'] != ''){
// 			$exto5 = pathinfo($_FILES['store_pic']['name'], PATHINFO_EXTENSION);
// 			$store_pic = time().rand(100000,999999).'.'.$exto5;
// 		}else{
// 			$store_pic='';
// 		}
// 		$fuel_amount = $_POST['fuel_amount'];
// 		$distance_fuel = $_POST['distance_fuel'];
// 		$distance_from = $_POST['distance_from'];
// 		$distance_to = $_POST['distance_to'];
// 		$auto_amount = $_POST['auto_amount'];
// 		$distance_auto = $_POST['distance_auto'];
// 		$auto_distance_from = $_POST['auto_distance_from'];
// 		$auto_distance_to = $_POST['auto_distance_to'];
// 		$labour_no = $_POST['labour_no'];
// 		$labour_amount = $_POST['labour_amount'];
// 		$local_material_details = $_POST['local_material_details'];
// 		$local_material_qty = $_POST['local_material_qty'];
// 		$local_material_amt = $_POST['local_material_amt'];

// 		if($_FILES['local_material_file']['name'] != ''){
// 			$exto3 = pathinfo($_FILES['local_material_file']['name'], PATHINFO_EXTENSION);
// 			$file_name1 = time().rand(100000,999999).'.'.$exto3;
// 		}else{
// 			$file_name1='';
// 		}
// 		$other_details = $_POST['other_details'];
// 		$other_amount = $_POST['other_amount'];

// 		if($_FILES['other_file']['name'] != ''){
// 			$exto4 = pathinfo($_FILES['other_file']['name'], PATHINFO_EXTENSION);
// 			$file_name2 = time().rand(100000,999999).'.'.$exto4;
// 		}else{
// 			$file_name2='';
// 		}
// 		$created_on = date('Y-m-d H:i:s');
// 		$random = rand(100000,999999);

// 		$upl1 = move_uploaded_file($_FILES['local_material_file']['tmp_name'], 'store_material_receipt/'.$file_name1);
// 		$upl2 = move_uploaded_file($_FILES['other_file']['tmp_name'], 'store_other_receipt/'.$file_name2);
// 		$upl3 = move_uploaded_file($_FILES['store_pic']['tmp_name'], 'store_pic/'.$store_pic);

// 		$queryd = "INSERT INTO `prj_store_dpr_work` (`report_submit_by`, `dpr_value`, `project_id`,`sub_prj_id`, `dist_id`, `material_issue`, `material_rcv`, `store_pic`, `fuel_amount`, `distance_fuel`, `distance_from`, `distance_to`, `auto_amount`, `distance_auto`, `auto_distance_from`, `auto_distance_to`, `labour_no`, `labour_amount`, `local_material_details`, `local_material_qty`, `local_material_amt`, `local_material_file`, `other_details`, `other_amount`, `other_file`, `created_on`, `status`, `unique_id`) VALUES ('$report', '$dpr_value', '$project_id','$sub_project', '$dist_id', '$material_issue', '$material_rcv', '$store_pic', '$fuel_amount', '$distance_fuel', '$distance_from', '$distance_to', '$auto_amount', '$distance_auto', '$auto_distance_from', '$auto_distance_to', '$labour_no', '$labour_amount', '$local_material_details', '$local_material_qty', '$local_material_amt', '$file_name1', '$other_details', '$other_amount', '$file_name2', '$created_on', '1', '$random')";

// 		$sqld = mysqli_query($con , $queryd);
// 	if(isset($_POST['pmid'])){
// 		$pmngr = count($_POST['pmid']);
// 		for($n=0;$n<$pmngr;$n++){

// 			$pmid = $_POST['pmid'][$n];

// 			$query = "INSERT INTO `prj_store_dpr_pm` (`pmid`, `created_on`, `status`, `unique_id`) VALUES ('$pmid', '$created_on', '1', '$random')";

// 			$sql = mysqli_query($con , $query);
// 		}
// 	}

// 		$rem = count($_POST['store_remarks']);
// 		for($k=0;$k<$rem;$k++){
// 			$store_remarks = $_POST['store_remarks'][$k];
// 			$insprj = mysqli_query($con, "INSERT INTO `prj_store_dpr_remarks` (`store_remarks`, `unique_id`, `status`, `created_on`) VALUES ('$store_remarks', '$random', '1', '$created_on') ");
// 		}

// 	if (isset($_POST['pmid'])) {
// 		$pm = count($_POST['pmid']);
		
// 			for($l=0;$l<$pm;$l++){

// 				$pmid = $_POST['pmid'][$l];

// 				$approveins = mysqli_query($con,"INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')");
// 			}
// 		}

// 		if ($sqld) {
// 			$msg="Daily Progress Report Submitted Successfully.";
// 			$history = "-2";
// 			//header( "refresh:2;url=view_report.php" );
// 		}
// } 
// 	?>


<?php //} ?>

<?php 
// 	// $new_val = $_GET['value'];
// 	// if($new_val == 'Site_Visit'){ ?>
	
	<?php
// 	$history = "-1";
// 		if(isset($_POST['dailysbmt'])) // Add query
// {
// 		$report = $_SESSION['ERP_SESS_ID'];
// 		$dpr_value = $_GET['value'];
// 		$project_id = $_POST['project_name'];
// 		$sub_prj_id = $_POST['sub_project'];
// 		$dist_id = $_POST['dist_id'];
// 		$blk_id = $_POST['blk_id'];
// 		$remarks = $_POST['remarks'];

// 		if($_FILES['store_pic']['name'] != ''){
// 			$exto2 = pathinfo($_FILES['store_pic']['name'], PATHINFO_EXTENSION);
// 			$store_pic = time().rand(100000,999999).'.'.$exto2;
// 		}else{
// 			$store_pic='';
// 		}
// 		$fuel_amount = $_POST['fuel_amount'];
// 		$distance_fuel = $_POST['distance_fuel'];
// 		$distance_from = $_POST['distance_from'];
// 		$distance_to = $_POST['distance_to'];
// 		$auto_amount = $_POST['auto_amount'];
// 		$distance_auto = $_POST['distance_auto'];
// 		$auto_distance_from = $_POST['auto_distance_from'];
// 		$auto_distance_to = $_POST['auto_distance_to'];
// 		$labour_no = $_POST['labour_no'];
// 		$labour_amount = $_POST['labour_amount'];
// 		$local_material_details = $_POST['local_material_details'];
// 		$local_material_qty = $_POST['local_material_qty'];
// 		$local_material_amt = $_POST['local_material_amt'];

// 		if($_FILES['local_material_file']['name'] != ''){
// 			$exto = pathinfo($_FILES['local_material_file']['name'], PATHINFO_EXTENSION);
// 			$file_name1 = time().rand(100000,999999).'.'.$exto;
// 		}else{
// 			$file_name1='';
// 		}
// 		$other_details = $_POST['other_details'];
// 		$other_amount = $_POST['other_amount'];

// 		if($_FILES['other_file']['name'] != ''){
// 			$exto1 = pathinfo($_FILES['other_file']['name'], PATHINFO_EXTENSION);
// 			$file_name2 = time().rand(100000,999999).'.'.$exto1;
// 		}else{
// 			$file_name2='';
// 		}
// 		$created_on = date('Y-m-d H:i:s');
// 		$random = rand(100000,999999);

// 		$upl1 = move_uploaded_file($_FILES['local_material_file']['tmp_name'], 'store_material_receipt/'.$file_name1);
// 		$upl2 = move_uploaded_file($_FILES['other_file']['tmp_name'], 'store_other_receipt/'.$file_name2);
// 		$upl3 = move_uploaded_file($_FILES['store_pic']['tmp_name'], 'store_pic/'.$store_pic);

// 		$queryd = "INSERT INTO `prj_site_dpr_work` (`report_submit_by`, `dpr_value`, `project_id`, `sub_prj_id`, `dist_id`, `blk_id`, `remarks`, `store_pic`, `fuel_amount`, `distance_fuel`, `distance_from`, `distance_to`, `auto_amount`, `distance_auto`, `auto_distance_from`, `auto_distance_to`, `labour_no`, `labour_amount`, `local_material_details`, `local_material_qty`, `local_material_amt`, `local_material_file`, `other_details`, `other_amount`, `other_file`, `created_on`, `status`, `unique_id`) VALUES ('$report', '$dpr_value', '$project_id','$sub_prj_id', '$dist_id','$blk_id', '$remarks', '$store_pic', '$fuel_amount', '$distance_fuel', '$distance_from', '$distance_to', '$auto_amount', '$distance_auto', '$auto_distance_from', '$auto_distance_to', '$labour_no', '$labour_amount', '$local_material_details', '$local_material_qty', '$local_material_amt', '$file_name1', '$other_details', '$other_amount', '$file_name2', '$created_on', '1', '$random')";

// 		$sqld = mysqli_query($con , $queryd);
// 		if(isset($_POST['pmid'])){
// 			$pmngr = count($_POST['pmid']);
// 			for($n=0;$n<$pmngr;$n++){

// 				$pmid = $_POST['pmid'][$n];

// 				$query = "INSERT INTO `prj_site_dpr_pm` (`pmid`, `created_on`, `status`, `unique_id`) VALUES ('$pmid', '$created_on', '1', '$random')";

// 				$sql = mysqli_query($con , $query);
// 			}
// 		}

// 		$rem = count($_POST['work_detail']);
// 		for($k=0;$k<$rem;$k++){
// 			$work_detail = $_POST['work_detail'][$k];
// 			$insprj = mysqli_query($con, "INSERT INTO `prj_site_work_detail` (`work_detail`, `unique_id`, `status`, `created_on`) VALUES ('$work_detail', '$random', '1', '$created_on') ");
// 		}

	if (isset($_POST['pmid'])) {
		$pm = count($_POST['pmid']);
		
			for($l=0;$l<$pm;$l++){

				$pmid = $_POST['pmid'][$l];

				$approveins = mysqli_query($con,"INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')");
			}
		}

		if ($sqld) {
			$msg="Daily Progress Report Submitted Successfully.";
			$history = "-2";
			//header( "refresh:2;url=view_report.php" );
		}
  // } 
	?>


<?php //} ?>

<!DOCTYPE html>
<html lang="en">
    <head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<title><?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?> : Suryam Group</title>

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
		<script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
		<![endif]-->

		<!-- jQuery -->
		<script src="../../js/jquery.min.js"></script>
		<!-- Bootstrap Core JavaScript -->
		<script src="../../js/bootstrap.min.js"></script>

		<link href='jquery-ui.css' rel='stylesheet' type='text/css'>
		<!-- <script src='jquery-3.2.1.min.js' type='text/javascript'></script> -->
		<script src='jquery-ui.js' type='text/javascript'></script>
		<script src='script.js' type='text/javascript'></script>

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
		<!-- select2 -->
		<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
		<!-- select2 -->
		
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
        		$('.select2').select2();

            });
        </script>

		<script>
		    $(document).ready(function() {
		      $("#project_name").change(function() { 
		        var project_id = $("#project_name").val();
		        // var url = "daily_progress_report.php";
		        //   	window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
        		// 	history.replaceState({},'',url+'?id='+project_id);
		        if(project_id != "") {
		          $.ajax({
		           url:"getpmid.php", 
		            data:{p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#pmid").html(resp);
		            }
		          });
		        } else {
		          $("#pmid").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		</script>

		<script>
		    $(document).ready(function() {
		      $("#did").change(function() { 
		        var dist_id = $("#did").val();
		        var prj_id = $("#project_name").val();
        		var sub_project = $("#sub_project").val();
		        
		        if(dist_id != "") {
		        	$.ajax({
		           		url:"get_dpr_loctn.php", 
		            	data:{d_id:dist_id,pj_id:prj_id,sp_id:sub_project},
		            	type:'POST',
		            	success:function(response) {
		              		var resp = $.trim(response);
		              		$("#bid").html(resp);
		            	}
		          	});
		        } else {
		          $("#bid").html("<p>NO RECORDS FOUND</p>");
		        }
		      });

		      $("#bid").change(function() { 
		        var blk_id = $("#bid").val();
		        var prj_id = $("#project_name").val();
        		var sub_project = $("#sub_project").val();
		        
		        if(blk_id != "") {
		        	$.ajax({
		           		url:"get_dpr_loctn.php", 
		            	data:{b_id:blk_id,pj_id:prj_id,sp_id:sub_project},
		            	type:'POST',
		            	success:function(response) {
		              		var resp = $.trim(response);
		              		$("#gid").html(resp);
		            	}
		          	});
		        } else {
		          $("#gid").html("<p>NO RECORDS FOUND</p>");
		        }
		      });

		      $("#gid").change(function() { 
		        var gp_id = $("#gid").val();
		        var prj_id = $("#project_name").val();
        		var sub_project = $("#sub_project").val();
		        
		        if(gp_id != "") {
		        	$.ajax({
		           		url:"get_dpr_loctn.php", 
		            	data:{g_id:gp_id,pj_id:prj_id,sp_id:sub_project},
		            	type:'POST',
		            	success:function(response) {
		              		var resp = $.trim(response);
		              		$("#vid").html(resp);
		            	}
		          	});
		        } else {
		          $("#vid").html("<p>NO RECORDS FOUND</p>");
		        }
		      });

		      $("#vid").change(function() { 
		        var vl_id = $("#vid").val();
		        var prj_id = $("#project_name").val();
        		var sub_project = $("#sub_project").val();
		        
		        if(vl_id != "") {
		        	$.ajax({
		           		url:"get_dpr_loctn.php", 
		            	data:{v_id:vl_id,pj_id:prj_id,sp_id:sub_project},
		            	type:'POST',
		            	success:function(response) {
		              		var resp = $.trim(response);
		              		$("#habitat").html(resp);
		            	}
		          	});
		        } else {
		          $("#habitat").html("<p>NO RECORDS FOUND</p>");
		        }
		      });
		    });
		</script>

<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".fieldapp"); //Fields wrapper
    var add_button      = $(".add"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-3"><div class="form-group"><select name="issues[]" id="issues" class="form-control" required><option value="">Select Issue</option><option value="vendor">Vendor</option><option value="supply">Supply</option><option value="internal">Internal</option><option value="fundclient">Fund Client</option><option value="quality">Quality</option><option value="manpower">Manpower</option><option value="labour">Labour</option><option value="localotherissue">Local Other Issue</option><option value="noissue">No Issue</option></select></div></div><div class="col-lg-4"><div class="form-group"><textarea name="site_issue[]" id="site_issue" placeholder="Enter Site Issue" class="form-control" required></textarea></div></div><button id="remove_field" class="btn btn-danger btn-xs remove_field" style="margin-top:10px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
    });
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.append').remove(); x--;
    });
});
	
</script>

<?php
	$report_id = $_SESSION['ERP_SESS_ID'];
	//$sit_id = $_GET['unique_id'];
	$sel = "SELECT DISTINCT y.`pname`,y.`id` as prid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z, `prj_manpower` a WHERE z.`company_supervisor`= $report_id AND a.`prj_id` = x.`id` AND a.`unique_id` = z.`unique_id` AND x.`project_name` = y.`id` ";

	//echo "SELECT DISTINCT y.`pname`,y.`id` as prid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z, `prj_manpower` a WHERE z.`company_supervisor`= $report_id AND a.`prj_id` = x.`id` AND a.`unique_id` = z.`unique_id` AND x.`project_name` = y.`id` ";exit;
	$res = mysqli_query($con,$sel); 
					
?>



<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".newAdd"); //Fields wrapper
    var add_button      = $(".adds"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
	var z = 0;
    
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			z++;
			
           $(wrapper).append('<div class="col-lg-12 appends" style="border: 3px double darkgrey;padding: 10px;margin-bottom: 20px;margin-top:25px;border-radius:15px 30px;"><div class="col-lg-2"><div class="form-group"><label for="project_name">Cost Center</label><select name="project_name[]" id="project_name'+y+'" class="form-control" required><option value="">Select Cost Center</option><?php while($row=mysqli_fetch_array($res)){echo '<option value="' . $row['prid'] .'">' . $row['pname'].'</option>';}?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="sub_project">Sub Project</label><select name="sub_project[]" id="sub_project'+y+'" class="form-control"><option value="">Select Sub Project</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="district">District Name</label><select name="did[]" id="did'+y+'" class="form-control" required><option value="">Select District</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="bid">Block Name</label><select name="bid[]" id="bid'+y+'" class="form-control" required><option value="">Select Block</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="gid">Gram Panchayat</label><select name="gid[]" id="gid'+y+'" class="form-control" required><option value="">Select Grampanchayat</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="vid">Village Name</label><select name="vid[]" id="vid'+y+'" class="form-control" required><option value="">Select Village</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="habitat">Site / Habitat Name</label><select name="habitat[]" id="habitat'+y+'" class="form-control" required><option value="">Select Habitat</option></select></div></div><div class="col-lg-2" id="sub_work_block'+y+'"><div class="form-group"> <label for="sub_work">Sub Work</label> <select name="sub_work[]" id="sub_work'+y+'" class="form-control" required><option value="">Select Sub Work</option> </select></div></div><div class="col-lg-2" id="vendor_name_block'+y+'"><div class="form-group"> <label for="vendor_name">Vendor Name</label> <select name="vendor_name[]" id="vendor_name'+y+'" class="form-control" required><option value="">Select Vendor</option> </select></div></div><div class="col-lg-2"><div class="form-group"><label for="total_unit">Total Unit</label><input type="text" name="total_unit[]" id="total_unit'+y+'" class="form-control" readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="asgnd_unit">Assigned Unit</label><input type="text" name="asgnd_unit[]" id="asgnd_unit'+y+'" class="form-control" readonly=""></div></div><div class="col-lg-2"><div class="form-group"><label for="total_unit">No of unit left</label><input type="text" name="lft_unit[]" id="lft_unit'+y+'" class="form-control" readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="total_unit">Working Unit</label><input type="text" name="wrkng_unit[]" id="wrkng_unit'+y+'" class="form-control"></div></div><input type="hidden" name="test_vlu" id="test_vlu'+y+'"><div class="col-lg-2"><div class="form-group"> <label for="work_percent">% of Work</label> <input type="text" name="work_percent[]" id="work_percent'+y+'" class="form-control" placeholder="Enter Percent Of Work" required></div></div><div class="col-lg-2"><div class="form-group"> <label for="work_value">Value</label> <input type="text" name="work_value[]" id="work_value'+y+'" class="form-control" placeholder="Enter Total Value" required readonly></div></div><div id="vendor_block"><div class="col-lg-2"><div class="form-group"> <label for="no_of_labour">No of Labours Used</label> <input type="text" name="no_of_labour[]" id="no_of_labour" class="form-control" required placeholder="Enter No of Labour"></div></div></div><div class="col-lg-2"><div class="form-group"> <label for="activity">Achievement</label> <select name="activity[]" id="activity'+y+'" class="form-control" required><option value="">Select</option><option value="Completed">Completed</option><option value="Partial">Partial</option> </select></div></div><div class="col-lg-2"><div class="form-group"><label for="site_pic">Site Picture</label><input type="file" name="site_pic'+z+'[]" id="site_pic" class="form-control-file" multiple></div></div><div id="pmid"></div><div class="col-lg-4"><div class="form-group"><label for="work_remark">Remarks</label><textarea name="work_remark[]" id="work_remark" class="form-control"></textarea></div></div><div class="fieldGroup"><div class="col-lg-12" id="show_percent'+y+'"></div></div><div id="matid'+y+'"></div><button id="remove_fields" class="btn btn-xs btn-danger" style="float:right;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}

		
    //$(document).ready(function() {
      $("#adds").click(function() {
      	//alert(y);
      	var m = y-1;
      	//alert(m);
      	$("#sub_project"+m).change(function(){
      		//alert("HELLO");
	      	var sup_id = '<?php echo $report_id; ?>'
	      	//alert(sup_id);
	      	//alert(y);
	      	//alert(m);
	        var prj_id = $("#project_name"+m).val();
	        var sub_project = $("#sub_project"+m).val();
	        //alert(prj_id);

	        

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_site.php",
	            data:{p_id:prj_id, sid:sup_id, sp_id:sub_project},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#site_name"+m).html(resp);
	            }
	          });
	        }

	        if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_subwork.php",
	            data:{p_id:prj_id, sid:sup_id, sp_id:sub_project},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#sub_work"+m).html(resp);
	            }
	          });
	        }
      	});

      	$("#project_name"+m).change(function() { 
		        var prj_id = $("#project_name"+m).val();
		        if(prj_id != "") {
		          $.ajax({
		            url:"getsp.php",
		            data:{prid:prj_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              //alert(m);
		              $("#sub_project"+m).html(resp);
		            }
		          });
		        }
		    });
      	$("#wrkng_unit"+m).keyup(function(){

			$wrk = $("#wrkng_unit"+m).val(); 
			$cmp = $("#lft_unit"+m).val();

			if($wrk > $cmp){
				alert("Working unit should not be greater than No of unit left");

			}
		});
      });

      $("#adds").click(function() {
      	var l = y-1;
      	//alert(l);
      	//alert(y);
      	$("#habitat"+l).change(function() { 
      		var sup_id = '<?php echo $report_id; ?>';
      		//alert(sup_id);
        	var prj_id = $("#project_name"+l).val();
        	var sub_project = $("#sub_project"+l).val();
        	var hab = $("#habitat"+l).val();
        	var vlg_id = $("#vid"+l).val();
        	var sub_work = $("#sub_work"+l).val();

        	if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_vendor.php",
	            data:{p_id:prj_id, sid:sub_project, hab_nm:hab, vlg:vlg_id,sub_work:sub_work},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#vendor_name"+l).html(resp);
	            }
	          });
	        }
    	});

    	$("#habitat"+l).change(function() { 
      		var sup_id = '<?php echo $report_id; ?>'
      		//alert(sup_id);
        	var prj_id = $("#project_name"+l).val();
        	var sub_project = $("#sub_project"+l).val();
        	var hab = $("#habitat"+l).val();
        	// var vlg_id = $("#vid").val();

        	if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_unit.php",
	            data:{p_id:prj_id, sid:sub_project, hab_nm:hab},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              //$("#total_unit").val(resp);
	              var str = resp;
		          var unit_ida = str.split("*");

		          $("#total_unit"+l).val(unit_ida[0]);
		          $("#curnt_unit"+l).val(unit_ida[1]);
	            }
	          });
	        }
    	});

    	$("#vendor_name"+l).change(function() { 
        	var sub_work = $("#sub_work"+l).val();
        	var habitat = $("#habitat"+l).val();
        	var vendor_name = $("#vendor_name"+l).val();
        	var z = 1001;

        	if(vendor_name != "") {
	          $.ajax({
	            url:"get_show_percent.php",
	            data:{vid:vendor_name, sid:sub_work, hab_nm:habitat, zi:z},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#show_percent"+l).html(resp);
	            }
	          });
	        }
    	});



    		$("#vendor_name"+l).change(function() { 
		        var sub_id = $("#sub_work"+l).val();
		        var prj = $("#project_name"+l).val();
		        var spj = $("#sub_project"+l).val();
		        var vndr = $("#vendor_name"+l).val();
		        var jo_no = $("#jo_no"+l).val();
		        if(sub_id != "") {
		          $.ajax({
		            url:"get_bmvlu_addj.php",
		            data:{s_id:sub_id,pid:prj,sp_id:spj,vndr_id:vndr,jo_no:jo_no},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#test_vlu"+l).val(resp);
		            }
		          });
		        }
		      });

		      $("#work_percent"+l).keyup(function(){
		      	var prcnt = $(this).val();
		      	var ttl = $("#test_vlu"+l).val();

		      	var new_val = ((prcnt*ttl)/100).toFixed(2);
		      	$("#work_value"+l).val(new_val);
		    });
      });


      $("#adds").click(function() {
      	var z = y-1;
		      $("#vendor_name"+z).change(function() { 
		      	//alert("HELLO");
		        var sub_id = $("#sub_work"+z).val();
		        var prj = $("#project_name"+z).val();
        		var spj = $("#sub_project"+z).val();
		      	

		        if(sub_id != "") {
		          $.ajax({
		            url:"getmaterial.php",
		            data:{s_id:sub_id,pid:prj,sp_id:spj},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#matid"+z).html(resp);
		            }
		          });
		        }
		      });

		      	$("#vendor_name"+z).change(function() { 
		        	var sub_work = $("#sub_work"+z).val();
		        	var habitat = $("#habitat"+z).val();
		        	var vendor_name = $("#vendor_name"+z).val();
		        	var project_name = $("#project_name"+z).val();
		        	var sub_project = $("#sub_project"+z).val();
		        	var zt = 1;

		        	if(vendor_name != "") {
			          $.ajax({
			            url:"get_asgn_qty_addj.php",
			            data:{vid:vendor_name, sid:sub_work, hab_nm:habitat, zi:zt, p_nm:project_name, sp_nm:sub_project},
			            type:'POST',
			            success:function(response) {
			              var resp = $.trim(response);
			              var str = resp;
				          var unit_id = str.split("*");

				          //$("#total_unit").val(unit_id[0]);
			              $("#asgnd_unit"+z).val(unit_id[0]);
			              $("#lft_unit"+z).val(unit_id[1]);
			            }
			          });
			        }
		    	});
		    });
      y++;
    //});

    });
   
    $(wrapper).on("click","#remove_fields", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.appends').remove(); x--;
    });
});
	
</script>

<?php 
	// $new_val = $_GET['value'];
	// if($new_val == 'yes'){ ?>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#dailysbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var sub_project = $("#sub_project").val();
	var did = $("#did").val();
	var bid = $("#bid").val();
	var gid = $("#gid").val();
	var vid = $("#vid").val();
	var habitat = $("#habitat").val();
	//var site_name = $("#site_name").val();
	//var site_pic = $("#site_pic").val();
	var sub_work = $("#sub_work").val();
	var vendor_name = $("#vendor_name").val();
	//var work_value = $("#work_value").val();
	var work_percent = $("#work_percent").val();
	//var activity = $("#activity").val();
	var issues = $("#issues").val();
	var site_issue = $("#site_issue").val();
	var remarks = $("#remarks").val();
	

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Cost Center");
	$('#project_name').focus();
	return false;
	}
	else if( sub_project ==''){
	$('#project_name').css("border","1px solid #D3D3D3");
	$('#sub_project').css("border","2px solid #ec1313");
	alert("Select Sub Project");
	$('#sub_project').focus();
	return false;
	}
	else if( did ==''){
	$('#project_name,#sub_project').css("border","1px solid #D3D3D3");

	$('#did').css("border","2px solid #ec1313");
	alert("Select District");
	$('#did').focus();
	return false;
	}
	else if( bid ==''){
	$('#project_name,#sub_project,#did').css("border","1px solid #D3D3D3");

	$('#bid').css("border","2px solid #ec1313");
	alert("Select Block");
	$('#bid').focus();
	return false;
	}
	else if( gid ==''){
	$('#project_name,#sub_project,#did,#bid').css("border","1px solid #D3D3D3");

	$('#gid').css("border","2px solid #ec1313");
	alert("Select Grampanchayat");
	$('#gid').focus();
	return false;
	}
	else if( vid ==''){
	$('#project_name,#sub_project,#did,#bid,#gid').css("border","1px solid #D3D3D3");

	$('#vid').css("border","2px solid #ec1313");
	alert("Select Village");
	$('#vid').focus();
	return false;
	}
	else if( habitat ==''){
	$('#project_name,#sub_project,#did,#bid,#gid,#vid').css("border","1px solid #D3D3D3");

	$('#habitat').css("border","2px solid #ec1313");
	alert("Select Habitat");
	$('#habitat').focus();
	return false;
	}
	else if( sub_work ==''){
	$('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat').css("border","1px solid #D3D3D3");

	$('#sub_work').css("border","2px solid #ec1313");
	alert("Select Sub Work");
	$('#sub_work').focus();
	return false;
	}
	else if( vendor_name ==''){
	$('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat,#sub_work').css("border","1px solid #D3D3D3");

	$('#vendor_name').css("border","2px solid #ec1313");
	alert("Select Vendor");
	$('#vendor_name').focus();
	return false;
	}
	// else if( work_value ==''){
	// $('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name').css("border","1px solid #D3D3D3");

	// $('#work_value').css("border","2px solid #ec1313");
	// alert("Enter Work Value");
	// $('#work_value').focus();
	// return false;
	// }
	else if( work_percent ==''){
	$('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name').css("border","1px solid #D3D3D3");

	$('#work_percent').css("border","2px solid #ec1313");
	alert("Enter Work Percent");
	$('#work_percent').focus();
	return false;
	}
	
	else if( issues =='' && issues != 'noissue' ){
	$('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name,#work_percent').css("border","1px solid #D3D3D3");

	$('#issues').css("border","2px solid #ec1313");
	alert("Select Type of Issue");
	$('#issues').focus();
	return false;
	}
	else if( site_issue =='' && issues != 'noissue'){
	$('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name,#work_percent,#issues').css("border","1px solid #D3D3D3");

	$('#site_issue').css("border","2px solid #ec1313");
	alert("Enter Issues");
	$('#site_issue').focus();
	return false;
	}
	else if( remarks ==''){
	$('#project_name,#sub_project,#did,#bid,#gid,#vid,#habitat,#sub_work,#vendor_name,#work_percent,#issues,#site_issue').css("border","1px solid #D3D3D3");

	$('#remarks').css("border","2px solid #ec1313");
	alert("Enter Remarks");
	$('#remarks').focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<script type="text/javascript">
	$(document).ready(function(){
		$("#dailysbmt").click(function(){
			//alert("HELLO");
			//$("#wrkng_unit").keyup(function(){
			var wrk = parseInt($("#wrkng_unit").val());
			var cmp = parseInt($("#lft_unit").val());

			if(wrk > cmp){
				alert("Working unit should not be greater than no of unit left");
				$("#wrkng_unit").focus();
				return false;
			}else{
				return true;
			}
		});
	});
</script>

<?php //} ?>

<?php 
	// $new_val = $_GET['value'];
	// if($new_val == 'no'){ ?>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#dailysbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var sub_project_no = $("#sub_project_no").val();
	var reason = $("#reason").val();

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Cost Center");
	$('#project_name').focus();
	return false;
	}
	else if( sub_project_no ==''){
	$('#project_name').css("border","1px solid #D3D3D3");
	$('#sub_project_no').css("border","2px solid #ec1313");
	alert("Select Sub Project");
	$('#sub_project_no').focus();
	return false;
	}
	else if( reason ==''){
	$('#project_name,#sub_project_no').css("border","1px solid #D3D3D3");

	$('#reason').css("border","2px solid #ec1313");
	alert("Enter Reason");
	$('#reason').focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<?php //} ?>

<?php 
	// $new_val = $_GET['value'];
	// if($new_val == 'store'){ ?>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#dailysbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var sub_project = $("#sub_project").val();
	var dist_id = $("#dist_id").val();
	var material_issue = $("#material_issue").val();
	var material_rcv = $("#material_rcv").val();

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Cost Center");
	$('#project_name').focus();
	return false;
	}
	else if( sub_project ==''){
	$('#project_name').css("border","1px solid #D3D3D3");
	$('#sub_project').css("border","2px solid #ec1313");
	alert("Select Sub Project");
	$('#sub_project').focus();
	return false;
	}
	else if( dist_id ==''){
	$('#project_name,#sub_project').css("border","1px solid #D3D3D3");

	$('#dist_id').css("border","2px solid #ec1313");
	alert("Enter Reason");
	$('#dist_id').focus();
	return false;
	}
	else if( material_issue ==''){
	$('#project_name,#sub_project,#dist_id').css("border","1px solid #D3D3D3");

	$('#material_issue').css("border","2px solid #ec1313");
	alert("Enter Material Issue");
	$('#material_issue').focus();
	return false;
	}
	else if( material_rcv ==''){
	$('#project_name,#sub_project,#dist_id,#material_issue').css("border","1px solid #D3D3D3");

	$('#material_rcv').css("border","2px solid #ec1313");
	alert("Enter Material Received");
	$('#material_rcv').focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<?php //} ?>

<?php 
	// $new_val = $_GET['value'];
	// if($new_val == 'Site_Visit'){ ?>

 <script>
	// Form Validation
	$(document).ready(function(){
		
	$("#dailysbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var sub_project = $("#sub_project").val();
	var dist_id = $("#dist_id").val();
	var blk_id = $("#blk_id").val();
	var remarks = $("#remarks").val();

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Cost Center");
	$('#project_name').focus();
	return false;
	}
	else if( sub_project ==''){
	$('#project_name').css("border","1px solid #D3D3D3");
	$('#sub_project').css("border","2px solid #ec1313");
	alert("Select Sub Project");
	$('#sub_project').focus();
	return false;
	}
	else if( dist_id ==''){
	$('#project_name,#sub_project').css("border","1px solid #D3D3D3");

	$('#dist_id').css("border","2px solid #ec1313");
	alert("Enter Reason");
	$('#dist_id').focus();
	return false;
	}
	else if( blk_id ==''){
	$('#project_name,#sub_project,#dist_id').css("border","1px solid #D3D3D3");

	$('#blk_id').css("border","2px solid #ec1313");
	alert("Select Block");
	$('#blk_id').focus();
	return false;
	}
	else if( remarks ==''){
	$('#project_name,#sub_project,#dist_id,#blk_id').css("border","1px solid #D3D3D3");

	$('#remarks').css("border","2px solid #ec1313");
	alert("Enter Remarks");
	$('#remarks').focus();
	return false;
	}
	else {
		return true;
	}

	});
	});

</script>

<?php //} ?>

<script type="text/javascript">
  $(document).ready(function(){
    $('#site_pic').change(function(){
      var fp = $("#site_pic");
      var lg = fp[0].files.length; // get length
      var items = fp[0].files;
      var fileSize = 0;
       
      if (lg > 0) {
        for (var i = 0; i < lg; i++) {
          fileSize = fileSize+items[i].size; // get file size
        }
        if(fileSize > 600000) {
          alert('Image size must not be more than 600 KB');
          $('#site_pic').val('');
        }
      }
    });
  });
</script>

<script>
    $(document).ready(function() {
      $("#sub_project").change(function() { 
      
      	var unique = '<?php echo $_GET["unique_val"]; ?>';
      	var ptype = '<?php echo $_GET['ptype']; ?>';
     
        var prj_id = $("#project_name").val();
        var sub_project =$("#sub_project").val();
        
       
        
        if(prj_id != "") {
          $.ajax({
            url:"get_dpr_subworkadj.php",
            data:{p_id:prj_id,unique:unique,sub_project:sub_project,ptype:ptype},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_work").html(resp);
            }
          });
        }

      });
    });
</script>

<script>
	$(document).ready(function() {
      	$("#habitat").change(function() { 
      		var sup_id = '<?php echo $report_id; ?>'
      		//alert(sup_id);
        	var prj_id = $("#project_name").val();
        	var sub_project = $("#sub_project").val();
        	var hab = $("#habitat").val();
        	var vlg_id = $("#vid").val();
        	var sub_work = $("#sub_work").val();

        	if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_vendor.php",
	            data:{p_id:prj_id, sid:sub_project, hab_nm:hab, vlg:vlg_id,sub_work:sub_work},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#vendor_name").html(resp);
	            }
	          });
	        }
    	});
    	// $("#sub_work").change(function() { 
      	// 	var sup_id = '<?php //echo $report_id; ?>'
      	// 	//alert(sup_id);
        // 	var prj_id = $("#project_name").val();
        // 	var sub_project = $("#sub_project").val();
        // 	var hab = $("#habitat").val();
        // 	var vlg_id = $("#vid").val();
        // 	var sub_work = $("#sub_work").val();

        // 	if(prj_id != "") {
	    //       $.ajax({
	    //         url:"get_dpr_vendor.php",
	    //         data:{p_id:prj_id, sid:sub_project, hab_nm:hab, vlg:vlg_id,sub_work:sub_work},
	    //         type:'POST',
	    //         success:function(response) {
	    //           var resp = $.trim(response);
	    //           $("#vendor_name").html(resp);
	    //         }
	    //       });
	    //     }
    	// });
        // 	$("#sub_work").change(function() { 
      	// 	var sup_id = '<?php //echo $report_id; ?>'
      	// 	//alert(sup_id);
        // 	var prj_id = $("#project_name").val();
        // 	var sub_project = $("#sub_project").val();
        // 	var hab = $("#habitat").val();
        // 	var vlg_id = $("#vid").val();
        // 	var sub_work = $("#sub_work").val();

        // 	if(prj_id != "") {
	    //       $.ajax({
	    //         url:"get_dpr_jo_no.php",
	    //         data:{p_id:prj_id, sid:sub_project, hab_nm:hab, vlg:vlg_id,sub_work:sub_work},
	    //         type:'POST',
	    //         success:function(response) {
	    //           var resp = $.trim(response);
	    //           $("#jo_no").html(resp);
	    //         }
	    //       });
	    //     }
    	// });

    	// $("#vendor_name").change(function() { 
      	// 	var sup_id = '<?php //echo $report_id; ?>'
      	// 	//alert(sup_id);
        // 	var prj_id = $("#project_name").val();
        // 	var sub_project = $("#sub_project").val();
        // 	var hab = $("#habitat").val();
        // 	var vlg_id = $("#vid").val();
        // 	var sub_work = $("#sub_work").val();
        // 	var vendor_id = $("#vendor_name").val();

        // 	if(prj_id != "") {
	    //       $.ajax({
	    //         url:"get_dpr_vendor_jo.php",
	    //         data:{p_id:prj_id, sid:sub_project, hab_nm:hab, vlg:vlg_id,sub_work:sub_work,vendor_id:vendor_id},
	    //         type:'POST',
	    //         success:function(response) {
	    //           var resp = $.trim(response);
	    //           $("#jo_no").html(resp);
	    //         }
	    //       });
	    //     }
    	// });
  	});
</script>

<script>
	$(document).ready(function(){
		$("#issues").change(function(){
			var isu = $(this).val();
			if(isu == 'noissue'){
				$(".hideisu").hide();
			}else{
				$(".hideisu").show();
			}
		})
	})
</script>

<script>
	$(document).ready(function() {
      	$("#habitat").change(function() { 
      		var sup_id = '<?php echo $report_id; ?>'
      		//alert(sup_id);
        	var prj_id = $("#project_name").val();
        	var sub_project = $("#sub_project").val();
        	var hab = $("#habitat").val();
        	// var vlg_id = $("#vid").val();

        	if(prj_id != "") {
	          $.ajax({
	            url:"get_dpr_unit.php",
	            data:{p_id:prj_id, sid:sub_project, hab_nm:hab},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              //$("#total_unit").val(resp);
	              var str = resp;
		          var unit_id = str.split("*");

		          $("#total_unit").val(unit_id[0]);
		          $("#curnt_unit").val(unit_id[1]);
	            }
	          });
	        }
    	});
  	});
</script>

<script>
	$(document).ready(function(){
		
		$("#wrkng_unit").keyup(function(){
			//var wrk = parseInt($("#wrkng_unit").val());
			var wrk = $('#wrkng_unit').val() || 0;
			var spj = $("#sub_project").val();
			var prjid = $("#project_name").val();
			var sub_work = $("#sub_work").val();
			var jo_no = $("#jo_no").val();

			var wrkpcntage = "";
			var wrkvalue = "";
			var ttlwrk = parseFloat($("#total_unit").val());
			var cmp = parseFloat($("#lft_unit").val());
			//alert(cmp);
			var pendingunit=cmp-wrk;
			//alert(cmp);
			// if(wrk != "") {
			// $("#lft_unit").val(pendingunit);
			// }
			// if(wrk == ""){
			// 	$("#lft_unit").val(cmp);
			// 	$("#work_percent").val(wrkpcntage);
			// 	$("#work_value").val(wrkvalue);
			// }
			var workprcnt=wrk/ttlwrk*100;
			$("#work_percent").val(workprcnt);
			  
			
			var unit_prcnt = $("#unit_prcnt").val();
			var ttl = $("#test_vlu").val();

			var ttl_wrk_unt = $("#ttl_wrk_unt").val();
			var shw_pctn = $("#shw_pctn").val();


			if(wrk > cmp){
				$("#wrkng_unit").val('');
				 $("#work_percent").val('');
		          $("#work_value").val('');
		          $("#work_percent1").val('');
				  $("#lft_unit").val(cmp);
		          wrk='';
				alert("Working unit should not be greater than no of unit left");
			}
			//else{
			if(wrk != "") {
	          $.ajax({
	            url:"get_ttl_prcnt_addj.php",
	            data:{wrk_unt:wrk, untp:unit_prcnt, ttl_vlu:ttl, ttlw:ttl_wrk_unt, shwp:shw_pctn,cmp:cmp,ttlwrk:ttlwrk,prjid:prjid,sub_work:sub_work,jo_no:jo_no},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
				  //console.log(resp);
	              var str = resp;
		          var unit_id = str.split("*");

		          $("#work_percent").val(unit_id[0]);

		          $("#work_value").val(unit_id[1]);
		          $("#work_percent1").val(unit_id[2]);

		         var workp = (unit_id[0]);
                 var shw = $("#shw_pctsn").val();
		          var totshw = 100-(shw);
		            if(workp !="")
		          {
		          	if(shw !="")
		          	{
		            var toalpercs = totshw*(workp/100).toFixed(2);
		          	$("#totalwork_percent").val(toalpercs);
		            }
		          }
	            }
	          });
	        }
	      //}
		});
	});
</script>





<script>
	$(document).ready(function(){
		$(".content1").hide();
		$("#activity").change(function(){
			var actvt = $(this).val();

			if(actvt == 'Completed'){
				$('#wrkng_unit').attr('required',true);
				$(".content1").show();
			}else{
				$('#wrkng_unit').attr('required',false);
				$(".content1").hide();
				$("#wrkng_unit").val('');
				 $("#work_percent").val('');
		          $("#work_value").val('');
		          $("#work_percent1").val('');
			}
		});
	});
</script>

<script>
	$(document).ready(function(){
		
		$("#sub_work").change(function(){
			var spj = $("#sub_project").val();
			var prjid = $("#project_name").val();
			var sub_work = $("#sub_work").val();
        	var habitat = $("#habitat").val();
        	var vendor_name = $("#vendor_name").val();
        	var did = $("#did").val();
        	var bid = $("#bid").val();
        	var gid = $("#gid").val();
        	var vid = $("#vid").val();
        	var jo_no = $("#jo_no").val();

			if(jo_no != "") {
	          $.ajax({
	            url:"get_ttl_prcnt_addj.php",
	            data:{pjd:prjid, spjd:spj,did:did,bid:bid,gid:gid,vid:vid,habitat:habitat,sub_work:sub_work,vendor_name:vendor_name,jo_no:jo_no},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
				  console.log(resp);
	              var str = resp;
		          var unit_id = str.split("*");
				  //$("#vendor_name").html(resp);
		          $("#ttl_prcnt").val(unit_id[0]);
		          $("#shw_pct").text(unit_id[1]);
		          $("#shw_pctn").val(unit_id[2]);
		          $("#shw_vlu").text(unit_id[3]);
		          $("#ttl_wrk_unt").val(unit_id[4]);
		          $("#total_unit").val(unit_id[5]);
		          $("#lft_unit").val(unit_id[6]);
		          $("#pmid").val(unit_id[9]);
				  //$("#vendor_name").text(unit_id[7]);
				  var x='';	
				  $vendid=(unit_id[8]);
				  $vendname=(unit_id[7]);
				  
				  x+='<option value="'+$vendid+'">'+$vendname+'</option>';

				  document.getElementById('vendor_name').innerHTML=x;

				  
				  
	            }
	          });
	        }
		});

		$("#sub_work").change(function(){
			var spj = $("#sub_project").val();
			var prjid = $("#project_name").val();
			var sub_work = $("#sub_work").val();
        	var habitat = $("#habitat").val();
        	//var vendor_name = $("#vendor_name").val();
        	var did = $("#did").val();
        	var bid = $("#bid").val();
        	var gid = $("#gid").val();
        	var vid = $("#vid").val();
        	var jo_no = $("#jo_no").val();

			if(jo_no != "") {
	          $.ajax({
	            url:"get_worktotal_addj.php",
	            data:{pjd:prjid, spjd:spj,did:did,bid:bid,gid:gid,vid:vid,habitat:habitat,sub_work:sub_work,jo_no:jo_no},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);

	              if(resp != "")
	              {
	              	
	              	$("#worktotal").show();
	              	$("#shw_pcts").text(resp);
	              	$("#shw_pctsn").val(resp);

	              }else{
	              	$("#worktotal").hide();
	              	$("#shw_pcts").text('');
	              	$("#shw_pctsn").val('');
	              }
	             
	            }
	          });



	           $.ajax({
	            url:"joborder_worktotal.php",
	            data:{pjd:prjid, spjd:spj,did:did,bid:bid,gid:gid,vid:vid,habitat:habitat,sub_work:sub_work,vendor_name:vendor_name,jo_no:jo_no},
	            type:'POST',
	            success:function(response) {
	              var respd = $.trim(response);

	          	 
	              if(respd != "")
	              {
	             	$("#shw_pcts").text(respd); 	


	              }
		        
	            }
	          });

	           $.ajax({
	            url:"joborder_workupdate_chk.php",
	            data:{pjd:prjid, spjd:spj,did:did,bid:bid,gid:gid,vid:vid,habitat:habitat,sub_work:sub_work,vendor_name:vendor_name,jo_no:jo_no},
	            type:'POST',
	            success:function(response) {
	              var respd = $.trim(response);	          	 
	              if(respd != "")
	              {
	             	$("#shw_err").html(respd); 	
	             	$("#dailysbmt").prop('disabled',true);


	              }
	              else{
	              	$("#shw_err").html(''); 	
	             	$("#dailysbmt").prop('disabled',false);
	              }
		        
	            }
	          });

	        }
		});






	});
</script>
<script>
	$(document).ready(function(){
		
		$("#work_percent").blur(function(){
			var prcnt = parseFloat($(this).val());

			var ttl_prcnt = parseFloat($("#ttl_prcnt").val());
			//alert(ttl_prcnt);

			var ttl_wrk_unt = $("#wrkng_unit").val();
			var asgnd_unit = $("#asgnd_unit").val();
			var completed_unit=$("#shw_pctn").val();

			var wp = parseFloat($("#work_percent1").val());

			 //alert(prcnt);
			 //alert(wp);

			if(prcnt < wp){
				alert("Work Percent should not be less than "+wp+'%');
				$("#work_percent").val(wp);
			}

			if((prcnt == 100) && (ttl_wrk_unt != asgnd_unit)){
				$("#wrkng_unit").val('');
				 $("#work_percent").val('');
		          $("#work_value").val('');
		          $("#work_percent1").val('');
				alert("For 100% of work assigned qty should be match with given working unit.");
			}

			var smprcnt = prcnt+ttl_prcnt;
			//alert(smprcnt);

			if(smprcnt > 100){
				$("#wrkng_unit").val('');
				 $("#work_percent").val('');
		          $("#work_value").val('');
		          $("#work_percent1").val('');
				alert("Percent of work should not be greater than 100%");
			}

			if(smprcnt==100 && (ttl_wrk_unt != asgnd_unit))
			{
				$("#wrkng_unit").val('');
				 $("#work_percent").val('');
		          $("#work_value").val('');
		          $("#work_percent1").val('');
				alert("For 100%  work complete  No of unit left must be same with working unit.");
			}
		});
	});
</script>


<script>
	$(document).ready(function() {
      	$("#vendor_name").change(function() { 
        	var sub_work = $("#sub_work").val();
        	var habitat = $("#habitat").val();
        	var vendor_name = $("#vendor_name").val();
        	var z = 1;

        	if(vendor_name != "") {
	          $.ajax({
	            url:"get_show_percent.php",
	            data:{vid:vendor_name, sid:sub_work, hab_nm:habitat, zi:z},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#show_percent").html(resp);
	            }
	          });
	        }
    	});
  	});
</script>

<script>
	$(document).ready(function() {
      	/*$("#vendor_name").change(function() { 
        	var sub_work = $("#sub_work").val();
        	var habitat = $("#habitat").val();
        	var vendor_name = $("#vendor_name").val();
        	var project_name = $("#project_name").val();
        	var sub_project = $("#sub_project").val();
        	var z = 1;

        	if(vendor_name != "") {
	          $.ajax({
	            url:"get_asgn_qty.php",
	            data:{vid:vendor_name, sid:sub_work, hab_nm:habitat, zi:z, p_nm:project_name, sp_nm:sub_project},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              var str = resp;
		          var unit_id = str.split("*");

		          //$("#total_unit").val(unit_id[0]);
	              $("#asgnd_unit").val(unit_id[0]);
	              $("#lft_unit").val(unit_id[1]);
	              $("#unit_prcnt").val(unit_id[2]);
	            }
	          });
	        }
    	});*/
    	$("#sub_work").change(function() { 
        	var sub_work = $("#sub_work").val();
        	var habitat = $("#habitat").val();
        	var vendor_name = $("#vendor_name").val();
        	var project_name = $("#project_name").val();
        	var sub_project = $("#sub_project").val();
        	var jo_no = $("#jo_no").val();
        	var z = 1;

        	if(jo_no != "") {
	          $.ajax({
	            url:"get_asgn_qty.php",
	            data:{vid:vendor_name, sid:sub_work, hab_nm:habitat, zi:z, p_nm:project_name, sp_nm:sub_project,jo_no:jo_no},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              var str = resp;
		          var unit_id = str.split("*");

		          //$("#total_unit").val(unit_id[0]);
	              $("#asgnd_unit").val(unit_id[0]);
	              $("#lft_unit").val(unit_id[1]);
	              $("#unit_prcnt").val(unit_id[2]);

	              //if( $("#asgnd_unit").val()!='')
	              //{
	              	 //$("#assign").show();
	             // }
	            }
	          });
	        }
	        else{
	        	$("#asgnd_unit").val('');
	              $("#lft_unit").val('');
	              $("#unit_prcnt").val('');
	        }

    	});
  	});
</script>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getsp.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_project").html(resp);
            }
          });
        } else {
          $("#sub_project").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>
<style>
.notes {
  background-color: lightgrey;
  width: 800px;
  border: 3px solid red;
  padding: 5px;
  margin: 5px;
  font-style: italic;
}
</style>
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
                        <h4 class="page-header">Additional Job Order Work :</h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form data.</span><br>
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
					<a href="additional_job_order_list_user.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>

			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
					<legend><h5 style="color: darkred;"><b>Work Details</b></h5></legend>

				</fieldset>
				<div id="shw_err"></div>
				<?php
					$report_id = $_SESSION['ERP_SESS_ID'];
					//echo $report_id;
					//$sit_id = $_GET['unique_id'];
					//  $sel = "SELECT DISTINCT y.`pname`,y.`id` as prid FROM `prj_order` x, `prj_project` y, `prj_supervisor_assign` z, `prj_manpower` a WHERE z.`company_supervisor`= $report_id AND a.`prj_id` = x.`id` AND a.`unique_id` = z.`unique_id` AND x.`project_name` = y.`id` and x.`first_stage_aprrove`='1' and x.`sec_stage_approve`='1' AND "; 

					$qry="SELECT prj_joborder_req.*,prj_joborder_req_dtls.sub_proj_id,prj_joborder_req_dtls.bm,prj_project.pname,prj_subproject.spname,prj_sub_bms.sub_bms,prj_sub_bms.alias_name AS alias_nm,prj_vendor.vendor_name as vendname FROM prj_joborder_req 
						LEFT JOIN prj_joborder_req_dtls ON prj_joborder_req_dtls.uniqcode = prj_joborder_req.uniqval
							LEFT JOIN prj_project ON prj_project.id = prj_joborder_req.proj_id
							LEFT JOIN prj_subproject ON prj_subproject.id = prj_joborder_req_dtls.sub_proj_id
							LEFT JOIN prj_sub_bms ON prj_sub_bms.id = prj_joborder_req_dtls.bm 
							LEFT JOIN prj_vendor ON prj_vendor.id = prj_joborder_req.vendor
							WHERE prj_joborder_req.proj_id = '$prj_id' AND prj_joborder_req.uniqval='$unique_val'";
					$res = mysqli_query($con,$qry);
					$pgq = mysqli_fetch_object($res);

					$ptype = $_GET['ptype'];

					if($ptype == "1" || $ptype == "5"){
						$qry3="SELECT prj_joborder_req.*,prj_joborder_req_dtls.sub_proj_id,prj_joborder_req_dtls.bm,prj_project.pname,prj_subproject.spname,prj_sub_bms.sub_bms,prj_sub_bms.alias_name AS alias_nm,prj_vendor.vendor_name as vendname FROM prj_joborder_req 
						LEFT JOIN prj_joborder_req_dtls ON prj_joborder_req_dtls.uniqcode = prj_joborder_req.uniqval
							LEFT JOIN prj_project ON prj_project.id = prj_joborder_req.proj_id
							LEFT JOIN prj_subproject ON prj_subproject.id = prj_joborder_req_dtls.sub_proj_id
							LEFT JOIN prj_sub_bms ON prj_sub_bms.id = prj_joborder_req_dtls.bm 
							LEFT JOIN prj_vendor ON prj_vendor.id = prj_joborder_req.vendor
							WHERE prj_joborder_req.proj_id = '$prj_id'  AND prj_joborder_req.uniqval='$unique_val'";
					    $res3 = mysqli_query($con,$qry3);
					}else{
						  $qry3="SELECT prj_joborder_req.*,prj_joborder_req_dtls.sub_proj_id,prj_joborder_req_dtls.bm,prj_project.pname,prj_subproject.spname,prj_sub_bms_rate.sub_bms,prj_sub_bms_rate.alias_name AS alias_nm,prj_vendor.vendor_name as vendname FROM prj_joborder_req 
						LEFT JOIN prj_joborder_req_dtls ON prj_joborder_req_dtls.uniqcode = prj_joborder_req.uniqval
							LEFT JOIN prj_project ON prj_project.id = prj_joborder_req.proj_id
							LEFT JOIN prj_subproject ON prj_subproject.id = prj_joborder_req_dtls.sub_proj_id
							LEFT JOIN prj_sub_bms_rate ON prj_sub_bms_rate.id = prj_joborder_req_dtls.bm 
							LEFT JOIN prj_vendor ON prj_vendor.id = prj_joborder_req.vendor
							WHERE prj_joborder_req.proj_id = '$prj_id'  AND prj_joborder_req.uniqval='$unique_val'";
					    $res3 = mysqli_query($con,$qry3);
					}

					
					$joborder_no=$_GET['jon'];

				?>

				<?php 
					// $new = $_GET['value'];
					// if($new == 'yes'){
				?>

				<div class="newAdd">
					<div class="col-lg-12" style="border: 3px double darkgrey;padding: 10px;border-radius: 15px 30px;">

				<!-- <div class="col-lg-12"> -->
				    <input type="hidden" name="pmid[]" id="pmid" class="form-control">
					<div class="col-lg-12">
						<div class="col-lg-2">
						<div class="form-group">
							<label for="project_name">Project</label>
							<select name="project_name[]" id="project_name" readonly="" class="form-control">
								<option value="">Select Project</option>
							<?php
								if(isset($_GET['prj_id'])){
									
									$selected = ( $pgq->proj_id==$_GET['prj_id'] ? ' selected' : '' );
									echo '<option value="'.$pgq->proj_id.'"'.$selected.'>'.$pgq->pname.'</option>';
									
								}
								else{
									echo '<option value="'.$pgq->proj_id.'">'.$pgq->pname.'</option>';
								}
								
							?>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="sub_project">Sub Project</label>
							<select name="sub_project[]" id="sub_project"  class="form-control">
								<option value="">Select Sub Project</option>
								<?php
								
								$resss = mysqli_query($con,"SELECT prj_joborder_req_dtls.sub_proj_id,prj_subproject.spname FROM prj_joborder_req_dtls LEFT JOIN prj_subproject ON prj_subproject.id = prj_joborder_req_dtls.sub_proj_id WHERE prj_joborder_req_dtls.`uniqcode`='$unique_val' group by prj_joborder_req_dtls.sub_proj_id;"); 
									
								 while ($rowb = mysqli_fetch_object($resss)) {
									
										echo '<option value="'.$rowb->sub_proj_id.'">'.$rowb->spname.'</option>';
									
								 }
									
							?>
								
							</select>
						</div>
					</div>
				
					<div class="col-lg-2" id="sub_work_block">
						<div class="form-group">
							<label for="sub_work">Sub Work</label>
							<select name="sub_work[]" id="sub_work" class="form-control select2">
								<option value="">Select Sub Work</option>
								<?php
								while ($pgqs = mysqli_fetch_object($res3)){
									//$all_nm = $pgqs->sub_bms. ' ( ' .$pgqs->alias_nm. ' ) ';
									echo '<option value="'.$pgqs->bm.'">'.$pgqs->sub_bms. ' ( ' .$pgqs->alias_nm. ' ) </option>';
								}
							?>
							</select>
						</div>
					</div>
                    <div class="col-lg-2" id="vendor_name_block">
						<div class="form-group">
							<label for="jo_no">Job order No</label>
							<input type="text" name="jo_no[]" id="jo_no" value="<?php echo $joborder_no; ?>" class="form-control" readonly>
						</div>
					</div>
					<div class="col-lg-2" id="vendor_name_block">
						<div class="form-group">
							<label for="vendor_name">Vendor Name</label>
							<select name="vendor_name[]" id="vendor_name" readonly="" class="form-control">
								<?php
										if(isset($_GET['vend'])){
											$selected = ( $pgq->vendor==$_GET['vend'] ? ' selected' : '' );
											echo '<option value="'.$pgq->vendor.'"'.$selected.'>'.$pgq->vendname.'</option>';
										}
										else{
											echo '<option value="'.$pgq->vendor.'">'.$pgq->spname.'</option>';
										}
								?>
								<?php //echo '<option value="'.$pgq->vendor.'">'.$pgq->vendname.'</option>'; ?>
							</select>
						</div>
					</div>
					

				
					<div class="col-lg-2">
						<div class="form-group" id="assign" style="display:none;">
							<label for="asgnd_unit">Assigned Unit</label>
							<input type="text" name="asgnd_unit[]" id="asgnd_unit" class="form-control" readonly>
							<input type="hidden" name="unit_prcnt" id="unit_prcnt" readonly class="form-control">
						</div>
					</div>
                    <div class="col-lg-2">
						<div class="form-group">
							<label for="total_unit">Total Unit</label>
							<input type="text" name="total_unit[]" id="total_unit" class="form-control" readonly>
							<input type="hidden" name="work_percent1" id="work_percent1">
						</div>
					</div>

					<div class="col-lg-2">
						<div class="form-group">
							<label for="lft_unit">No of unit left</label>
							<input type="text" name="lft_unit[]" id="lft_unit" class="form-control" readonly>
							<input type="hidden" name="ttl_prcnt" id="ttl_prcnt" class="form-control" readonly>
							<input type="hidden" name="ttl_wrk_unt" id="ttl_wrk_unt" class="form-control" readonly>
						</div>
					</div>

					<div class="col-lg-2">
						<div class="form-group">
							<label for="activity">Achievement</label>
							<select name="activity[]" id="activity" class="form-control">
								<option value="">Select</option>
								<option value="Completed">Completed</option>
								
							</select>
						</div>
					</div>

					<!-- <div class="col-lg-2">
						<div class="form-group">
							<label for="curnt_unit">Currently Working Unit</label>
							<input type="text" name="curnt_unit[]" id="curnt_unit" class="form-control" readonly>
						</div>
					</div> -->

					
					<div class="col-lg-2 content1">
						<div class="form-group">
							<label for="wrkng_unit">Working Unit</label>
							<input type="text" name="wrkng_unit[]" id="wrkng_unit" class="form-control wrkng">
						</div>
					</div>



		<script>
		    $(document).ready(function() {
		      $("#vendor_name").change(function() { 
		        var sub_id = $("[id='sub_work']").val();
		        var prj = $("#project_name").val();
		        var spj = $("#sub_project").val();
		        var vnd_id = $("#vendor_name").val();
		        var habt = $("#habitat").val();

		        if(sub_id != "") {
		          $.ajax({
		            url:"getmaterial.php",
		            data:{s_id:sub_id,pid:prj,sp_id:spj,vndrn:vnd_id,hab_nmd:habt},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("[id='matid']").html(resp);
		            }
		          });
		        } else{
		        	$("#mat_id").hide();
		        }
		      });
		    });
		</script>

		<!-- <script>
			$(document).ready(function() {
		    	$("#dailysbmt").click(function() {
		    		var shp = $("#shw_pctn").val();
		    		var work_percent = $("#work_percent").val();

		    		var mixpr = shp+work_percent;
		    		if(mixpr > 100){
		    			alert("Work percent should not be greater than 100%");
		    		}
		      	});
		    });
		</script> -->
					
					
		<div class="col-lg-2">
			<div class="form-group">
				<label for="work_percent">% of Work<span style="color: green;font-weight: bold;">(Compltd = <span id="shw_pct"></span>%)</span></label>
				<input type="text" name="work_percent[]" id="work_percent" class="form-control" placeholder="Enter Percent Of Work" onkeypress="ValidateNumberOnly();">
				<input type="hidden" name="shw_pctn" id="shw_pctn">
			</div>
		</div>

		<div class="col-lg-2" id="worktotal" style="display:none">
			<div class="form-group">
				<label for="work_percent">% of Worktotal<span style="color: green;font-weight: bold;">(Compltd = <span id="shw_pcts"></span>%)</label>
				<input type="text" name="totalwork_percent[]" id="totalwork_percent" class="form-control" onkeypress="ValidateNumberOnly();" readonly>
			<input type="hidden" name="shw_pctsn" id="shw_pctsn">
			</div>
		</div>
		<div class="col-lg-2">
			<div class="form-group">
				<label for="work_value">Value<span style="color: green;font-weight: bold;">(Completed = <span id="shw_vlu"></span>)</span></label>
				<input type="text" name="work_value[]" id="work_value" required class="form-control" placeholder="Enter Total  Value" readonly >
			</div>
		</div>

					<script>
					    $(document).ready(function() {
					    	$("#work_percent").keyup(function() { 
								var prcnt = $(this).val();
					        	var sub_id = $("#sub_work").val();
					        	var prj = $("#project_name").val();
					        	var spj = $("#sub_project").val();
					        	var vndr = $("#vendor_name").val();
					        	var hab = $("#habitat").val();
								var jo_no = $("#jo_no").val();
					        	if(sub_id != "") {
						          $.ajax({
						            url:"get_bmvlu_addj.php",
						            data:{s_id:sub_id,pid:prj,sp_id:spj,vndr_id:vndr,habt:hab,jo_no:jo_no,prcnt:prcnt},
						            type:'POST',
						            success:function(response) {
						              var resp = $.trim(response);
						              $("#work_value").val(resp);
						            }
						          });
						        }
					      	});

					      	// $("#work_percent").blur(function(){
					      	// 	var prcnt = $(this).val();
							// 	//console.log(prcnt);
					      	// 	var ttl = $("#test_vlu").val();
					      	// 	var totalwork = $("#totalwork_percent").val();
					      	// 	//var new_val = ((prcnt*ttl)/100).toFixed(2);
							// 	$new_val=ttl*prcnt/100;

			
					      	// 	$("#work_value").val($new_val);
					      	// 	var shw_pctsn = $("#shw_pctsn").val();
					      	// 	if(shw_pctsn!="")
					      	// 	{
					      	// 	var rem_pct = 100 -(shw_pctsn)
					      	// 	var toalperc = rem_pct*(prcnt/100).toFixed(2);

					      	// 	$("#totalwork_percent").val(toalperc);
					      	// 	}

					      	// });
					    });
					</script>

					<input type="hidden" name="test_vlu" id="test_vlu">
					<div id="vendor_block">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="no_of_labour">No of Labour Used</label>
								<input type="text" name="no_of_labour[]" id="no_of_labour" class="form-control" placeholder="Enter No of Labour">
							</div>
						</div>
					</div>
				
					<div class="col-lg-2">
						<div class="form-group">
							<label for="vendor_name">Responsible Person</label>
							<select name="resp_name[]" id="resp_name" class="form-control select2" required>
								<option value="">Responsible Person</option>
            
                                    <?php
            
                                  $qrye = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status = '1' ");
                                
                                  while ($rore = mysqli_fetch_object($qrye)) { 
            
                                    echo "<option value='". $rore->id."'>" . $rore->fullname."</option>";
            
                                  }
            
                                ?>
								

							</select>
						</div>
					</div>
						
						
		
					
				
				
					<div class="col-lg-2">
						<div class="form-group">
							<label for="site_pic">Site Picture</label>
							<?php $i = 0; ?>
							<input type="file" name="site_pic<?php echo $i;?>[]" id="site_pic" class="form-control-file" multiple>
						</div>
					</div>
						<div id="pmid">
							
						</div>
					</div>
					<div class="col-lg-12">
						<div class="col-lg-4" style="margin-top: 20px;">
							<div class="form-group">
								<label for="work_remark">Remarks</label>
								<textarea name="work_remark[]" id="work_remark" class="form-control"></textarea>
							</div>
						</div>
					</div>

					<div class="fieldGroup" style="margin-top: 30px;">
						<div class="col-lg-12" id="show_percent">
							
						</div>
					</div>

					
					<div id="matid">
					<!-- <fieldset>
						<legend><h5><b>Material Consumption</b></h5></legend>
					</fieldset> -->
					</div>
					<!-- <div class="col-lg-2" style="margin-top: 25px;float: right;">
							<div class="form-group" id="adds">
								<button id="addrem" class="btn btn-xs btn-primary adds" style="float: right;">+</button>
							</div>
						</div> -->
					</div><br>

				</div>

<script type="text/javascript">
  $(document).ready(function(){
    $("[id='local_lbr']").click(function(){
      //alert(this.value);
      if($("#local_lbr").is(":checked")){
        $("[id='lbr_list']").show();
      }
      else {
        $("[id='lbr_list']").hide();
      }
      });
  });
</script>

<script>
	$(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".addLabour"); //Fields wrapper
    var add_button      = $(".addlbr"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment

			
           $(wrapper).append('<div class="col-lg-12 append" id="lbr_list" style="border:2px dashed darkgrey;margin-top: 15px;padding:20px;"><div class="col-lg-2"><div class="form-group"> <label for="name_head">Head Labour Name</label> <input type="text" name="head_labour[]" id="head_labour" class="form-control" placeholder="Enter Head Labour Name"></div></div><div class="col-lg-2"><div class="form-group"> <label for="lbr_cntct_no">Contact No</label> <input type="text" name="lbr_cntct_no[]" id="lbr_cntct_no" class="form-control" placeholder="Enter Number"></div></div><div class="col-lg-1"><div class="form-group"> <label for="lbr_qty">Quantity</label> <input type="text" name="lbr_qty[]" id="lbr_qty" class="form-control" placeholder="Enter Qty"></div></div><div class="col-lg-2"><div class="form-group"> <label for="lbr_amt">Amount</label> <input type="text" name="lbr_amt[]" id="lbr_amt" class="form-control" placeholder="Enter Amount"></div></div><div class="col-lg-2"><div class="form-group"> <label for="lbr_remarks">Remarks</label><textarea name="lbr_remarks[]" id="lbr_remarks" class="form-control" placeholder="Enter Remarks"></textarea></div></div><div class="col-lg-2"><div class="form-group"> <label for="lbr_pndng">Pending</label> <input type="text" name="lbr_pndng[]" id="lbr_pndng" class="form-control" placeholder="Enter Pending"></div></div><button id="remove_field" class="btn btn-xs btn-danger" style="margin-top: 25px;">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
	
    });
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.append').remove(); x--;
    });
});
	
</script>

				<!-- <div class="col-lg-12" style="margin-top: 30px;">
					<label for="local">Local Labour (if hired)</label>
					<input type="checkbox" class="form-check-input" id="local_lbr" name="local_lbr">
				</div>

				<div class="addLabour">
					<div class="col-lg-12" id="lbr_list" style="display: none;border: 2px dashed darkgrey;margin-top: 15px;padding:20px;">
						<div class="col-lg-2">
							<div class="form-group">
								<label for="name_head">Head Labour Name</label>
								<input type="text" name="head_labour[]" id="head_labour" class="form-control" placeholder="Enter Head Labour Name">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="lbr_cntct_no">Contact No</label>
								<input type="text" name="lbr_cntct_no[]" id="lbr_cntct_no" class="form-control" placeholder="Enter Number">
							</div>
						</div>
						<div class="col-lg-1">
							<div class="form-group">
								<label for="lbr_qty">Quantity</label>
								<input type="text" name="lbr_qty[]" id="lbr_qty" class="form-control" placeholder="Enter Qty">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="lbr_amt">Amount</label>
								<input type="text" name="lbr_amt[]" id="lbr_amt" class="form-control" placeholder="Enter Amount">
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="lbr_remarks">Remarks</label>
								<textarea name="lbr_remarks[]" id="lbr_remarks" class="form-control" placeholder="Enter Remarks"></textarea>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="lbr_pndng">Pending</label>
								<input type="text" name="lbr_pndng[]" id="lbr_pndng" class="form-control" placeholder="Enter Pending">
							</div>
						</div>
						<div class="col-lg-1" style="margin-top: 25px;">
							<div class="form-group" id="addlbr">
								<button id="addlbr" class="btn btn-xs btn-primary addlbr">+</button>
							</div>
						</div>
					</div>
				</div> -->

				

				<!-- <div class="fieldapp">
					<div class="col-lg-12" style="margin-top: 55px;">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="site_issue">Issues</label>
								<select name="issues[]" id="issues" class="form-control">
									<option value="">Select Issue</option>
									<option value="vendor">Vendor</option>
									<option value="supply">Supply</option>
									<option value="internal">Internal</option>
									<option value="fundclient">Fund Client</option>
									<option value="quality">Quality</option>
									<option value="manpower">Manpower</option>
									<option value="labour">Labour</option>
									<option value="localotherissue">Local Other Issue</option>
									<option value="noissue">No Issue</option>
								</select>
							</div>
						</div>
						<div class="col-lg-4 hideisu">
							<div class="form-group">
								<label for="site_issue">Enter Issue</label>
								<textarea name="site_issue[]" id="site_issue" placeholder="Enter Site Issue" class="form-control"></textarea>
							</div>
						</div>
						<div class="col-lg-2 hideisu" style="margin-top: 25px;">
							<div class="form-group" id="add">
								<button id="addrem" class="btn btn-xs btn-primary add">+</button>
							</div>
						</div>
					</div>
				</div> -->

				<!-- <div class="col-lg-12">
					<fieldset>
						<legend><h5 style="color: darkred;"><b>Expenses</b></h5></legend>
					</fieldset>
				</div>

				<div class="col-lg-12" style="border: 3px double darkgray;border-radius: 15px 30px;">
					
					
					<h5 style="text-decoration: underline;font-weight: bold;">Fuel</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="fuel_amount">Amount</label>
							<input type="text" class="form-control" name="fuel_amount" id="fuel_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_fuel">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_fuel" id="distance_fuel" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_from" id="distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_to" id="distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
					
				</div>
				<i class="fa fa-angle-double-down fa-lg fa-3x" id="arrow" aria-hidden="true" style="margin-left: 629px;margin-top: 10px;"></i>

				<div class="col-lg-12" style="border: 3px double darkgray;border-radius: 15px 30px;margin-top: 20px;">
					
					<h5 style="text-decoration: underline;font-weight: bold;">Auto</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="auto_amount">Amount</label>
							<input type="text" class="form-control" name="auto_amount" id="auto_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_auto">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_auto" id="distance_auto" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_from" id="auto_distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_to" id="auto_distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div>

				<i class="fa fa-angle-double-down fa-lg fa-3x" id="arrow" aria-hidden="true" style="margin-left: 629px;margin-top: 10px;"></i>

				<div class="col-lg-12" class="col-lg-12" style="border: 3px double darkgray;border-radius: 15px 30px;margin-top: 20px;">
					<h5 style="text-decoration: underline; font-weight: bold;">Labour</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_no">Quantity</label>
							<input type="text" class="form-control" name="labour_no" id="labour_no" placeholder="in Nos">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_amount">Amount</label>
							<input type="text" class="form-control" name="labour_amount" id="labour_amount" placeholder="Amount">
						</div>
					</div>
				</div>

				<i class="fa fa-angle-double-down fa-lg fa-3x" id="arrow" aria-hidden="true" style="margin-left: 629px;margin-top: 10px;"></i>

				<div class="col-lg-12" class="col-lg-12" style="border: 3px double darkgrey;border-radius: 15px 30px;margin-top: 20px;">
					<h5 style="text-decoration: underline;font-weight: bold;">Local Material Purchase</h5>
					<div class="col-lg-4">
						<div class="form-group">
							<label for="local_material_details">Details</label>
							<textarea name="local_material_details" id="local_material_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_qty">Quantity</label>
							<input type="text" class="form-control" name="local_material_qty" id="local_material_qty" placeholder="in Nos">
						</div>	
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_amt">Amount</label>
							<input type="text" class="form-control" name="local_material_amt" id="local_material_amt" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_file">Attach File</label>
							<input type="file" class="form-control-file" name="local_material_file" id="local_material_file">
						</div>
					</div>
				</div>

				<i class="fa fa-angle-double-down fa-lg fa-3x" id="arrow" aria-hidden="true" style="margin-left: 629px;margin-top: 10px;"></i>

				<div class="col-lg-12" class="col-lg-12" style="border: 3px double darkgray;border-radius: 15px 30px;margin-top: 20px;">
					<h5 style="text-decoration: underline;font-weight: bold;">Others</h5>
					<div class="col-lg-4">
						<div class="form-group">
							<label for="other_details">Details</label>
							<textarea name="other_details" id="other_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_amount">Amount</label>
							<input type="text" class="form-control" name="other_amount" id="other_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_file">Attach File</label>
							<input type="file" class="form-control-file" name="other_file" id="other_file">
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<fieldset>
						<legend><h5 style="color: darkred;"><b>Remarks</b></h5></legend>
					</fieldset>
					<div class="col-lg-6">
						<div class="form-group">
							<label for="remarks">Employee Remarks</label>
							<textarea name="remarks" id="remarks" class="form-control" placeholder="Mention your remarks"></textarea>
						</div>
					</div>
				</div> -->
			<?php //} ?>

	<?php
		// $new = $_GET['value'];
		// if ($new == 'no') { 
	?>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getspnew.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sub_project_no").html(resp);
            }
          });
        }
      });
    });
</script>
						<!-- <div class="col-lg-2">
							<div class="form-group">
								<label for="project_name">Project</label>
								<select name="project_name" id="project_name" class="form-control" required>
									<option value="">Select Project Name</option>
									<?php  
										while($row = mysqli_fetch_array($res)){
											echo "<option value='" . $row['prid'] ."'>" . $row['pname']."</option>";
										}
									 ?>
								</select>
							</div>
						</div>

						<div class="col-lg-2">
							<div class="form-group">
								<label for="sub_project">Sub Project</label>
								<select name="sub_project_no" id="sub_project_no" class="form-control">
									<option value="">Select Sub Project</option>
									
								</select>
							</div>
						</div>
					
						<div class="col-lg-2">
							<div class="form-group">
								<label for="reason">Enter Reason</label>
								<textarea name="reason" id="reason" placeholder="Enter Reason" class="form-control" style="width: 300px;" required></textarea>
							</div>
						</div>
						<div id="pmid">
						
						</div>

						<div class="col-lg-12">
							<fieldset>
								<legend><h4 style="color: darkred;"><b>Expenses</b></h4></legend>
							</fieldset>
							<h5 style="text-decoration: underline;">Fuel</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="fuel_amount">Amount</label>
							<input type="text" class="form-control" name="fuel_amount" id="fuel_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_fuel">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_fuel" id="distance_fuel" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_from" id="distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_to" id="distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div> -->

				<!-- <div class="col-lg-12">
					<h5 style="text-decoration: underline;">Auto</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="auto_amount">Amount</label>
							<input type="text" class="form-control" name="auto_amount" id="auto_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_auto">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_auto" id="distance_auto" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_from" id="auto_distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_to" id="auto_distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div> -->

				<!-- <div class="col-lg-12">
					<h5 style="text-decoration: underline;">Labour</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_no">Quantity</label>
							<input type="text" class="form-control" name="labour_no" id="labour_no" placeholder="in Nos">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_amount">Amount</label>
							<input type="text" class="form-control" name="labour_amount" id="labour_amount" placeholder="Amount">
						</div>	
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Local Material Purchase</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_details">Details</label>
							<textarea name="local_material_details" id="local_material_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_qty">Quantity</label>
							<input type="text" class="form-control" name="local_material_qty" id="local_material_qty" placeholder="in Nos">
						</div>	
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_amt">Amount</label>
							<input type="text" class="form-control" name="local_material_amt" id="local_material_amt" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_file">Attach File</label>
							<input type="file" class="form-control-file" name="local_material_file" id="local_material_file">
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Others</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_details">Details</label>
							<textarea name="other_details" id="other_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_amount">Amount</label>
							<input type="text" class="form-control" name="other_amount" id="other_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_file">Attach File</label>
							<input type="file" class="form-control-file" name="other_file" id="other_file">
						</div>
					</div>
				</div> -->
			<?php //} ?>

<?php
	// $new = $_GET['value'];
	// if ($new == 'store') { ?>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var prj_id = $(this).val();
        
        if(prj_id != "") {
          $.ajax({
            url:"get_store_district.php",
            data:{p_id:prj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#dist_id").html(resp);
            }
          });
        }
      });
    });
</script>

<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addWork"); //Fields wrapper
    var add_button      = $(".addp"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increament
			
           $(wrapper).append('<div class="col-lg-12 appendp"><div class="col-lg-3"><div class="form-group"><textarea name="store_remarks[]" id="store_remarks" placeholder="Enter Remark" class="form-control" required></textarea></div></div><button id="remove_fieldp" class="btn btn-danger btn-xs remove_fieldp">X</button></div>');
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
    });
   
    $(wrapper).on("click","#remove_fieldp", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('.appendp').remove(); x--;
    });
});
	
</script>

<?php
	$ftch_prj = mysqli_query($con,"SELECT DISTINCT y.`pname`,y.`id` FROM `prj_order` x, `prj_project` y WHERE x.`project_name` = y.`id` AND x.`status` = '1' "); 
	
?>

						<!-- <div class="col-lg-12">
							<div class="col-lg-2">
								<div class="form-group">
									<label for="project_name">Project</label>
									<select name="project_name" id="project_name" class="form-control">
										<option value="">Select Project  Name</option>
										<?php  
											while($ftch_id = mysqli_fetch_object($ftch_prj)){
												echo "<option value='$ftch_id->id'>$ftch_id->pname</option>";
											}
										 ?>
									</select>
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<label for="sub_project">Sub Project</label>
									<select name="sub_project" id="sub_project" class="form-control">
										<option value="">Select Sub Project</option>
										
									</select>
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<label for="dist_id">District</label>
									<select name="dist_id" id="dist_id" class="form-control">
										<option value="">Select District</option>
										
									</select>
								</div>
							</div>

							<div class="col-lg-3">
								<div class="form-group">
									<label for="material_issue">Material Issue</label>
									<textarea name="material_issue" id="material_issue" placeholder="Enter Material Issue Details" class="form-control"></textarea>
								</div>
							</div>
						
							<div class="col-lg-3">
								<div class="form-group">
									<label for="material_rcv">Material Receive</label>
									<textarea name="material_rcv" id="material_rcv" placeholder="Enter Materials Received Details" class="form-control"></textarea>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="store_pic">Picture</label>
									<input type="file" name="store_pic" id="store_pic" class="form-control-file">
								</div>
							</div>
						</div>
						<div class="addWork">
							<div class="col-lg-12">
								<div class="col-lg-3">
									<div class="form-group">
										<label for="store_remarks">Remarks</label>
										<textarea name="store_remarks[]" id="store_remarks" placeholder="Enter Remarks" class="form-control" required></textarea>
									</div>
								</div>
								<div class="col-lg-1" style="margin-top: 8px;">
									<div class="form-group" id="addp"><br>
										<button id="addrem" class="btn btn-primary btn-xs addp">+</button>
									</div><br>
								</div>
							</div>
						</div>
						<div class="col-lg-12" id="pmid">
						
						</div>

				<div class="col-lg-12">
					<fieldset>
						<legend><h5><b>Expenses</b></h5></legend>
					</fieldset>
					<h5 style="text-decoration: underline;">Fuel</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="fuel_amount">Amount</label>
							<input type="text" class="form-control" name="fuel_amount" id="fuel_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_fuel">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_fuel" id="distance_fuel" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_from" id="distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="distance_to" id="distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Auto</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="auto_amount">Amount</label>
							<input type="text" class="form-control" name="auto_amount" id="auto_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="distance_auto">Distance Travelled</label>
							<input type="text" class="form-control" name="distance_auto" id="distance_auto" placeholder="in Kms">
						</div>	
					</div>
					<div class="col-lg-4">
						<center><label for="distance">Travelled Area</label></center> 
						<div class="col-lg-12">
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_from" id="auto_distance_from" placeholder="From">
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" name="auto_distance_to" id="auto_distance_to" placeholder="To">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Labour</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_no">Quantity</label>
							<input type="text" class="form-control" name="labour_no" id="labour_no" placeholder="in Nos">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="labour_amount">Amount</label>
							<input type="text" class="form-control" name="labour_amount" id="labour_amount" placeholder="Amount">
						</div>	
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Local Material Purchase</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_details">Details</label>
							<textarea name="local_material_details" id="local_material_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_qty">Quantity</label>
							<input type="text" class="form-control" name="local_material_qty" id="local_material_qty" placeholder="in Nos">
						</div>	
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_amt">Amount</label>
							<input type="text" class="form-control" name="local_material_amt" id="local_material_amt" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="local_material_file">Attach File</label>
							<input type="file" class="form-control-file" name="local_material_file" id="local_material_file">
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<h5 style="text-decoration: underline;">Others</h5>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_details">Details</label>
							<textarea name="other_details" id="other_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_amount">Amount</label>
							<input type="text" class="form-control" name="other_amount" id="other_amount" placeholder="Amount">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="other_file">Attach File</label>
							<input type="file" class="form-control-file" name="other_file" id="other_file">
						</div>
					</div>
				</div> -->
	<?php //} ?>

<?php
	// $new = $_GET['value'];
	// if ($new == 'Site_Visit') { ?>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var prj_id = $(this).val();
        
        if(prj_id != "") {
          $.ajax({
            url:"get_store_district.php",
            data:{p_id:prj_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#dist_id").html(resp);
            }
          });
        }
      });
    });
   
</script>

<script>
    $(document).ready(function() {
      $("#dist_id").change(function() { 
        var ds_id = $(this).val();
        
        if(ds_id != "") {
          $.ajax({
            url:"get_block_site.php",
            data:{d_id:ds_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#blk_id").html(resp);
            }
          });
        }
      });
    });
</script>

<script>
	$(document).ready(function() {
	    var max_fields      = 10; //Maximum input boxes allowed
	    var wrapper         = $(".addDetail"); //Fields wrapper
	    var add_button      = $(".addw"); //Add button ID
	   
	    var x = 1; //initlal text box count
	    $(add_button).click(function(e){ //on add input button click
	        e.preventDefault();
	        if(x < max_fields){ //max input box allowed
	            x++; //text box increment
				
	           $(wrapper).append('<div class="col-lg-12 appendw"><div class="col-lg-3"><div class="form-group"><label for="work_detail">Work Details</label><textarea name="work_detail[]" id="work_detail" placeholder="Enter Work Details" class="form-control" required></textarea></div></div><button id="remove_fieldw" class="btn btn-danger btn-xs remove_fieldw" style="margin-top:25px;">X</button></div>');
			  
			}else{
				alert('Maximum '+max_fields+' groups are allowed.');
			}
	    });
	   
	    $(wrapper).on("click","#remove_fieldw", function(e){ //user click on remove text
	        e.preventDefault(); 
			$(this).parent('.appendw').remove(); x--;
	    });
	});
</script>

<?php
	$ftch_prj = mysqli_query($con,"SELECT DISTINCT y.`pname`,y.`id` FROM `prj_order` x, `prj_project` y WHERE x.`project_name` = y.`id` AND x.`status` = '1' "); 
	
?>

						<!-- <div class="col-lg-12">
							<div class="col-lg-2">
								<div class="form-group">
									<label for="project_name">Project</label>
									<select name="project_name" id="project_name" class="form-control">
										<option value="">Select Project Name</option>
										<?php  
											while($ftch_id = mysqli_fetch_object($ftch_prj)){
												echo "<option value='$ftch_id->id'>$ftch_id->pname</option>";
											}
										?>
									</select>
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<label for="sub_project">Sub Project</label>
									<select name="sub_project" id="sub_project" class="form-control">
										<option value="">Select Sub Project</option>
									</select>
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<label for="dist_id">District</label>
									<select name="dist_id" id="dist_id" class="form-control">
										<option value="">Select District</option>
										
									</select>
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<label for="blk_id">Block</label>
									<select name="blk_id" id="blk_id" class="form-control">
										<option value="">Select Block</option>
									</select>
								</div>
							</div>

							<div class="col-lg-2">
								<div class="form-group">
									<label for="remarks">Remarks</label>
									<textarea name="remarks" id="remarks" placeholder="Enter Remarks" class="form-control"></textarea>
								</div>
							</div>
						
							<div class="col-lg-2">
								<div class="form-group">
									<label for="store_pic">Picture</label>
									<input type="file" name="store_pic" id="store_pic" class="form-control-file">
								</div>
							</div>
						</div>
						<div class="addDetail">
							<div class="col-lg-12">
								<div class="col-lg-3">
									<div class="form-group">
										<label for="work_detail">Work Details</label>
										<textarea name="work_detail[]" id="work_detail" placeholder="Enter Work Details" class="form-control" required></textarea>
									</div>
								</div>
								<div class="col-lg-1" style="margin-top: 8px;">
									<div class="form-group" id="addw"><br>
										<button id="addrem" class="btn btn-primary btn-xs addw">+</button>
									</div><br>
								</div>
							</div>
						</div>
						<div class="col-lg-12" id="pmid">
						
						</div>

						<div class="col-lg-12">
							<fieldset>
								<legend><h5><b>Expenses</b></h5></legend>
							</fieldset>
							<h5 style="text-decoration: underline;">Fuel</h5>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="fuel_amount">Amount</label>
									<input type="text" class="form-control" name="fuel_amount" id="fuel_amount" placeholder="Amount">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="distance_fuel">Distance Travelled</label>
									<input type="text" class="form-control" name="distance_fuel" id="distance_fuel" placeholder="in Kms">
								</div>	
							</div>
							<div class="col-lg-4">
								<center><label for="distance">Travelled Area</label></center> 
								<div class="col-lg-12">
									<div class="col-lg-6">
										<div class="form-group">
											<input type="text" class="form-control" name="distance_from" id="distance_from" placeholder="From">
										</div>
									</div>
									<div class="col-lg-6">
										<div class="form-group">
											<input type="text" class="form-control" name="distance_to" id="distance_to" placeholder="To">
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="col-lg-12">
							<h5 style="text-decoration: underline;">Auto</h5>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="auto_amount">Amount</label>
									<input type="text" class="form-control" name="auto_amount" id="auto_amount" placeholder="Amount">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="distance_auto">Distance Travelled</label>
									<input type="text" class="form-control" name="distance_auto" id="distance_auto" placeholder="in Kms">
								</div>	
							</div>
							<div class="col-lg-4">
								<center><label for="distance">Travelled Area</label></center> 
								<div class="col-lg-12">
									<div class="col-lg-6">
										<div class="form-group">
											<input type="text" class="form-control" name="auto_distance_from" id="auto_distance_from" placeholder="From">
										</div>
									</div>
									<div class="col-lg-6">
										<div class="form-group">
											<input type="text" class="form-control" name="auto_distance_to" id="auto_distance_to" placeholder="To">
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="col-lg-12">
							<h5 style="text-decoration: underline;">Labour</h5>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="labour_no">Quantity</label>
									<input type="text" class="form-control" name="labour_no" id="labour_no" placeholder="in Nos">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="labour_amount">Amount</label>
									<input type="text" class="form-control" name="labour_amount" id="labour_amount" placeholder="Amount">
								</div>	
							</div>
						</div>

						<div class="col-lg-12">
							<h5 style="text-decoration: underline;">Local Material Purchase</h5>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="local_material_details">Details</label>
									<textarea name="local_material_details" id="local_material_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="local_material_qty">Quantity</label>
									<input type="text" class="form-control" name="local_material_qty" id="local_material_qty" placeholder="in Nos">
								</div>	
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="local_material_amt">Amount</label>
									<input type="text" class="form-control" name="local_material_amt" id="local_material_amt" placeholder="Amount">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="local_material_file">Attach File</label>
									<input type="file" class="form-control-file" name="local_material_file" id="local_material_file">
								</div>
							</div>
						</div>

						<div class="col-lg-12">
							<h5 style="text-decoration: underline;">Others</h5>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="other_details">Details</label>
									<textarea name="other_details" id="other_details" class="form-control" placeholder="Specify the details" style="resize: none;"></textarea>
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="other_amount">Amount</label>
									<input type="text" class="form-control" name="other_amount" id="other_amount" placeholder="Amount">
								</div>
							</div>
							<div class="col-lg-2">
								<div class="form-group">
									<label for="other_file">Attach File</label>
									<input type="file" class="form-control-file" name="other_file" id="other_file">
								</div>
							</div>
						</div> -->
					<?php //} ?>

				<div class="col-lg-12">
				   <input type="submit" name="dailysbmt" id="dailysbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
                <div id="popover_html" style="display:none;">  
					<p><label>Total Unit :</label>p_ttl</p>  
					<p><label>Completed Unit : </label>p_cmplt</p>
					<p><label>No of Unit Left: </label>p_left</p>
				</div>
            </div>
            <!-- /#page-wrapper -->


        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

        <!-- Check both the address same as billing_details -->

		<!-- <script>
           	$(document).ready(function(){
			    //group add limit
			    var maxGroup = 10;
			    
			    //add more fields group
			    $(".add").click(function(){
			        if($('body').find('.fieldGroup').length < maxGroup){
			            var fieldHTML = '<div class="col-lg-12 fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
			            $('body').find('.fieldGroup:last').after(fieldHTML);
			        }else{
			            alert('Maximum '+maxGroup+' groups are allowed.');
			        }
			    });
			    
			    //remove fields group
			    $("body").on("click",".remove",function(){ 
			        $(this).parents(".fieldGroup").remove();
			    });
			});
		</script> -->

        

<!-- <script>
	$(document).ready(function(){
  $("#addDays").click(function(event){
    event.preventDefault();
  });
});
</script>  -->
<script type="text/javascript">
	 function ValidateNumberOnly()
    {
    if ((event.keyCode < 48 || event.keyCode > 57)) 
    {
       event.returnValue = false;
    }
    }
</script>

    </body>
</html>
