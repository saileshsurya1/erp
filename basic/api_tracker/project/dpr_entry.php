<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>

<?php 

if(isset($_POST['dailysbmt'])) // Add query
{
	
	$report = $_SESSION['ERP_SESS_ID'];
	$remarks = $_POST['remarks'];
	//$reason = $_POST['reason'];
	$dpr_value = $_GET['value'];
	$created_on = date('Y-m-d H:i:s');
	$random = date("Ymdhis");

	$queryd = "INSERT INTO `prj_dpr_work` (`report_submit_by`, `dpr_value`, `remarks`, `created_on`, `status`, `unique_id`) VALUES ('$report', '$dpr_value',  '$remarks', '$created_on', '1', '$random')";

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

			if($activity == 'Completed'){
				$cmpl_dt = date('Y-m-d H:i:s');
				$cmplt_unit = $wrkng_unit;
			}else{
				$cmpl_dt = '';
				$cmplt_unit = '0';
			}

			$work_remark = mysqli_real_escape_string($con,$_POST['work_remark'][$j]);

			 //echo 'Sub-in-loop: '.$sub_work;

			$inssub = mysqli_query($con, "INSERT INTO `prj_dpr_subwork` (`project_name`, `sub_prj_id`,`did`,`bid`,`gid`,`vid`,`habitat`, `total_unit`, `cmplt_unit`, `wrkng_unit`, `sub_work`, `vendor_name`,`jo_no`, `no_of_labour`, `work_value`, `work_percent`, `habi_work_percent`,`activity`, `cmpl_dt`, `work_remark`, `unique_id`, `status`, `created_on`) VALUES ('$project_name', '$sp_id', '$did','$bid','$gid','$vid','$habitat', '$total_unit', '$cmplt_unit', '$wrkng_unit', '$sub_work', '$vendor_name','$jo_no', '$no_of_labour', '$work_value', '$work_percent','$habi_work_percent', '$activity', '$cmpl_dt', '$work_remark', '$random', '1', '$created_on') ");
			$lstid=mysqli_insert_id($con);


		// File upload configuration
	    $targetDir = "sitepic/";
	    $allowTypes = array('jpg','png','jpeg','gif');
	    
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
	            $insert = mysqli_query($con,"INSERT INTO `prj_dpr_sitepic`(`project_name`,`site_name`,`site_pic`, `created_on`,`unique_id`,`status`) VALUES ('$project_name','$habitat','$insertFile','$created_on','$random','1')");
	            if($insert){
	                $errorUpload = !empty($errorUpload)?'Upload Error: '.$errorUpload:'';
	                $errorUploadType = !empty($errorUploadType)?'File Type Error: '.$errorUploadType:'';
	                $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType;
	                $statusMsg = "Files are uploaded successfully.".$errorMsg;
	            }else{
	                $statusMsg = "Sorry, there was an error uploading your file.";
	            }
	        }
			
	    } 
	 } 
	  else{
	         $statusMsg = 'Please select a file to upload.';
	     }

	    
	     	if(isset($_POST['choose_mat'])){
		      $nm = count($_POST['choose_mat']);
		   
		    	for ($i=0; $i <$nm ; $i++) { 

			        $numat = $_POST['choose_mat'][$i];
			     	$material_name = mysqli_real_escape_string($con, $_POST["material_name$numat"]);
			        $uom = mysqli_real_escape_string($con, $_POST["uom$numat"]);
			        $used_quantity = mysqli_real_escape_string($con,$_POST["used_quantity$numat"]);
			        $quantity_dmg = mysqli_real_escape_string($con,$_POST["quantity_dmg$numat"]);
			        $theft_qty = mysqli_real_escape_string($con,$_POST["theft_qty$numat"]);
			        $pndng_qty = mysqli_real_escape_string($con,$_POST["pndng_qty$numat"]);

					$new_query = "INSERT INTO `prj_dpr_material` (`sub_work`,`material_name`, `uom`, `used_quantity`, `quantity_dmg`, `theft_qty`, `pndng_qty`, `unique_id`, `status`, `created_on`) VALUES ('$sub_work','$material_name', '$uom', '$used_quantity', '$quantity_dmg', '$theft_qty', '$pndng_qty', '$random', '1', '$created_on')"; 

			    	$new_sql = mysqli_query($con, $new_query);


	    		}
	    	}
		
	}

		$issue = count($_POST['site_issue']);
		for($k=0; $k<$issue;$k++){

			$issues = $_POST['issues'][$k];
			if($issues != 'noissue'){
				$site_issue = mysqli_real_escape_string($con, $_POST['site_issue'][$k]);
			}else{
				$site_issue = '';
			}
			

			$new_issue = mysqli_query($con, "INSERT INTO `prj_dpr_site_issue` (`issues`,`site_issue`, `unique_id`, `status`, `created_on`) VALUES ('$issues', '$site_issue', '$random', '1', '$created_on') ");
		}

	}

	if(isset($_POST['local_lbr'])){

		$cnt = count($_POST['head_labour']);

		for($i=0;$i<$cnt;$i++){

			$head_labour = $_POST['head_labour'][$i];
			$lbr_cntct_no = $_POST['lbr_cntct_no'][$i];
			$lbr_qty = $_POST['lbr_qty'][$i];
			$lbr_amt = $_POST['lbr_amt'][$i];
			$lbr_remarks = $_POST['lbr_remarks'][$i];
			$lbr_pndng = $_POST['lbr_pndng'][$i];

			$lbr_ins = mysqli_query($con, "INSERT INTO `prj_dpr_labour` (`head_labour`, `lbr_cntct_no`, `lbr_qty`, `lbr_amt`, `lbr_remarks`, `lbr_pndng`, `unique_id`, `status`, `created_on`) VALUES ('$head_labour', '$lbr_cntct_no', '$lbr_qty', '$lbr_amt', '$lbr_remarks', '$lbr_pndng', '$random', '1', '$created_on') ");
		}
	 }


	    $fuel_amount = mysqli_real_escape_string($con,$_POST['fuel_amount']);
		$distance_fuel = mysqli_real_escape_string($con,$_POST['distance_fuel']);
		$distance_from = mysqli_real_escape_string($con,$_POST['distance_from']);
		$distance_to = mysqli_real_escape_string($con,$_POST['distance_to']);
		$auto_amount = mysqli_real_escape_string($con,$_POST['auto_amount']);
		$distance_auto = mysqli_real_escape_string($con,$_POST['distance_auto']);
		$auto_distance_from = mysqli_real_escape_string($con,$_POST['auto_distance_from']);
		$auto_distance_to = mysqli_real_escape_string($con,$_POST['auto_distance_to']);
		$labour_no = mysqli_real_escape_string($con,$_POST['labour_no']);
		$labour_amount = mysqli_real_escape_string($con,$_POST['labour_amount']);
		$local_material_details = mysqli_real_escape_string($con,$_POST['local_material_details']);
		$local_material_qty = mysqli_real_escape_string($con,$_POST['local_material_qty']);
		$local_material_amt = mysqli_real_escape_string($con,$_POST['local_material_amt']);

		if($_FILES['local_material_file']['name'] != ''){
			$exto8 = pathinfo($_FILES['local_material_file']['name'], PATHINFO_EXTENSION);
			$file_name1 = time().rand(100000,999999).'.'.$exto8;
		}else{
			$file_name1 = '';
		}

		if($_FILES['other_file']['name'] != ''){
			$exto9 = pathinfo($_FILES['other_file']['name'], PATHINFO_EXTENSION);
			$file_name2 = time().rand(100000,999999).'.'.$exto9; 
		}else{
			$file_name2 = '';
		}
		$other_details = mysqli_real_escape_string($con,$_POST['other_details']);
		$other_amount = mysqli_real_escape_string($con,$_POST['other_amount']);

		$upl1 = move_uploaded_file($_FILES['local_material_file']['tmp_name'], 'local_material_receipt/'.$file_name1);
		$upl2 = move_uploaded_file($_FILES['other_file']['tmp_name'], 'other_receipt/'.$file_name2);

		$queryexp = "INSERT INTO `prj_dpr_expense` (`fuel_amount`,`distance_fuel`,`distance_from`,`distance_to`,`auto_amount`,`distance_auto`,`auto_distance_from`,`auto_distance_to`,`labour_no`,`labour_amount`,`local_material_details`,`local_material_qty`,`local_material_amt`,`local_material_file`,`other_details`,`other_amount`, `other_file`, `created_on`, `status`, `unique_id`) VALUES ('$fuel_amount','$distance_fuel','$distance_from','$distance_to','$auto_amount','$distance_auto','$auto_distance_from','$auto_distance_to','$labour_no','$labour_amount','$local_material_details','$local_material_qty','$local_material_amt', '$file_name1','$other_details','$other_amount', '$file_name2', '$created_on', '1', '$random')";

		$sqlexp = mysqli_query($con , $queryexp);

		$pm = count($_POST['pmid']);
		for($l=0;$l<$pm;$l++){

			$pmid = $_POST['pmid'][$l];

			$approveins = mysqli_query($con,"INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')");
		}
		//Raise status update
		$squeryl = mysqli_query($con,"INSERT INTO `prj_dpr_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$random','raised','$report','$created_on','0')");

	if ($inssub) {

		//WF Notification added
		/*$proj_nm = getDtls($con,'pname','prj_project','id',$project_name);
        $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$sub_prj_id);

        $notmsg = "New Work update for Project: ". $proj_nm. " and sub project: ".$sub_proj_nm." Habitat:". $habitat. " and created on date:".$created_on." Work update by:".$_SESSION['ERP_SESS_FULLNAME']." is pending for approval";
        sendWfnotification($con,$notmsg,$lstid,"Work update",'','',$pmid,"project/panel/dpr_approve.php",$report_id);*/
        //End Notification

		$msg="Daily Progress Report Submitted Successfully.";
		$response1['status'] = 'success';
	 	$response1['message'] = $msg;
	}
	else{
		 $response1['status'] = 'failed';
	 	$response1['message'] = 'DPR Entry  failed';	
	}
}
else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'DPR Entry  failed';

	}
					

 echo json_encode($response1);

?>