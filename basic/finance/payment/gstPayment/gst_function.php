<?php include("../../../config.php"); ?>
<?php
// Getting project List
	if(isset($_POST['organisation'])) {
		  $organisation = mysqli_real_escape_string($con, $_POST['organisation']);
		// Getting BMS
		  $orgqr = mysqli_query($con, "SELECT * FROM `prj_project` WHERE status='1' AND (ptype_org='$organisation' OR ptype='Corporate')");
		  
		  if (mysqli_num_rows($orgqr) > 0) {
		  	$prj = "<option value=''>--- Pick Project ---</option>";
		  	while ($getprj = mysqli_fetch_object($orgqr)) {
		  		$prj .= "<option value='".$getprj->id."'>".$getprj->pname."</option>";
		  	}
		  }

		  else {
		  	$prj = "<option value=''>No Project Found</option>";
		  }
		  $final_list = ['tprj' => $prj];
	  echo json_encode($final_list);
	}
	//Getting subproject
	if(isset($_POST['prjid'])) {
		$prjid = mysqli_real_escape_string($con, $_POST['prjid']);

	  $sql = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `status`='1' AND `pid`='$prjid'");

	  if(mysqli_num_rows($sql) > 0) {
	    $sbprj = "<option value=''>--- Pick Sub Project ---</option>";
	    while($row = mysqli_fetch_object($sql)) {
	      $sbprj .= "<option value='".$row->id."'>".$row->spname."</option>";
	    }
	  }

	  else {
	  	$sbprj = "<option value=''>No Sub Project Found</option>";
	  }
	  $final_list = ['subprjs' => $sbprj];
	  echo json_encode($final_list);
	}
	  //Getting gst no
	if(isset($_POST['orgid']) && isset($_POST['stateid'])) {

		$orgid = mysqli_real_escape_string($con, $_POST['orgid']);
		$stateid = mysqli_real_escape_string($con, $_POST['stateid']);

	  $sql = mysqli_query($con,"SELECT * FROM `pur_address` WHERE `status`='1' AND `org_id`='$orgid' AND `sid`='$stateid' AND `addrss_type`='Billing Address'");

	  if (mysqli_num_rows($sql) > 0) {
	  	$fthgst = mysqli_fetch_object($sql);
	  	echo $fthgst->gst_no;
	  }
	  else {
	  	echo "";
	  }
	}


	function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
  {
  	$sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
  	 while ($fetchs = mysqli_fetch_object($sqlqry)) 
  	 {
  		 $returnfld = $fetchs->$scrchfld;
  	 }
  	 return $returnfld;
  }


  if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete_attachment') {
    $file = $_POST['file'];
    $payreq_id = $_POST['payreq_id'];

    $filePath = '../uploads/gstpayment/' . $file;

    // Get current attachments from the database
    $query = "SELECT attachments FROM fin_payment_request_gst WHERE payreq_id = '$payreq_id'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $attachments = $row['attachments'];
        // Convert string to array, remove the file, then convert back to string
        $files = explode(',', $attachments);
        $files = array_map('trim', $files); // Trim whitespace
        $updatedFiles = array_filter($files, function($f) use ($file) {
        	
            return $f !== $file;
        });

        $newAttachments = implode(',', $updatedFiles);

        // Update the database
        $updateSql = "UPDATE fin_payment_request_gst SET attachments = '$newAttachments' WHERE payreq_id = '$payreq_id'";

        $updateResult = mysqli_query($con, $updateSql);

        if ($updateResult) {
            // Delete the file from the server
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            echo "success";
        } else {
            echo "Database update failed.";
        }
    } else {
        echo "Record not found.";
    }
}
?>