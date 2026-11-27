<?php

if(isset($_POST['dailysbmt'])){
	require_once('../../config.php');
// File upload configuration
	    $targetDir = "sitepic/";
	    $allowTypes = array('jpg','png','jpeg','gif');
	    
	    $statusMsg = $errorMsg = $insertValuesSQL = $errorUpload = $errorUploadType = '';
	    if(!empty(array_filter($_FILES['site_pic']['name']))){
	        foreach($_FILES['site_pic']['name'] as $key=>$val){
	            // File upload path
	            $fileName = basename($_FILES['site_pic']['name'][$key]);
	            $targetFilePath = $targetDir . $fileName;
	            
	            // Check whether file type is valid
	            $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);
	            if(in_array($fileType, $allowTypes)){
	                // Upload file to server
	                if(move_uploaded_file($_FILES["site_pic"]["tmp_name"][$key], $targetFilePath)){
	                    // Image db insert sql
	                    $insertValuesSQL .= "('".$fileName."', NOW()),";
	                }else{
	                    $errorUpload .= $_FILES['site_pic']['name'][$key].', ';
	                }
	            }else{
	                $errorUploadType .= $_FILES['site_pic']['name'][$key].', ';
	            }
	        }
	        
	        if(!empty($insertValuesSQL)){
	            $insertValuesSQL = trim($insertValuesSQL,',');
	            // Insert image file name into database
	            $insert = mysqli_query($con,"INSERT INTO prj_dpr_sitepic (project_name,sub_work,site_pic, created_on,unique_id,status) VALUES ('$project_name','$sub_work','$insertValuesSQL','$created_on','$random','1')");
	            if($insert){
	                $errorUpload = !empty($errorUpload)?'Upload Error: '.$errorUpload:'';
	                $errorUploadType = !empty($errorUploadType)?'File Type Error: '.$errorUploadType:'';
	                $errorMsg = !empty($errorUpload)?'<br/>'.$errorUpload.'<br/>'.$errorUploadType:'<br/>'.$errorUploadType;
	                $statusMsg = "Files are uploaded successfully.".$errorMsg;
	            }else{
	                $statusMsg = "Sorry, there was an error uploading your file.";
	            }
	        }
	    }else{
	        $statusMsg = 'Please select a file to upload.';
	    }
	}
?>