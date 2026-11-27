<?php include("../../../config.php"); ?>
<?php
if(isset($_POST['prjid'])) {
	$prjid = mysqli_real_escape_string($con, $_POST['prjid']);
	$orgid = mysqli_real_escape_string($con, $_POST['organid']);
	// Getting Sub Project
	$sql = mysqli_query($con,"SELECT id,spname FROM `prj_subproject` WHERE `status`='1' AND `pid`='$prjid'");

	if(mysqli_num_rows($sql) > 0) {
	$sbprj = "<option value=''>--- Pick Sub Project ---</option>";
	while($row = mysqli_fetch_object($sql)) {
		$sbprj .= "<option value='".$row->id."'>".$row->spname."</option>";
	}
	}

	else {
	$sbprj = "<option value=''>No Sub Project Found</option>";
	}


	// Getting BMS
	// $bmsqr = mysqli_query($con, "SELECT id,sub_bms FROM `prj_sub_bms` WHERE `project_id`='$prjid'");

	// if (mysqli_num_rows($bmsqr) > 0) {
	// 	$bmss = "<option value=''>--- Pick BMS ---</option>";
	// 	while ($getbms = mysqli_fetch_object($bmsqr)) {
	// 		$bmss .= "<option value='".$getbms->id."'>".$getbms->sub_bms."</option>";
	// 	}
	// }

	// else {
	// 	$bmss = "<option value=''>No BMS Found</option>";
	// }


	// Getting PO List
	$poqr = mysqli_query($con, "SELECT po_no FROM `prj_po_order` WHERE `prj_id`='$prjid' AND `org_id` = '$orgid' AND `status`='1'");

	if (mysqli_num_rows($poqr) > 0) {
	$polist = "<option value=''>--- Pick PO ---</option>";
	while ($getpo = mysqli_fetch_object($poqr)) {
		$polist .= "<option value='".$getpo->po_no."'>".$getpo->po_no."</option>";
	}
	}

	else {
	$polist = "<option value=''>No PO Found</option>";
	}

	$final_list = ['subprjs' => $sbprj, 'tbms' => $bmss, 'pos' => $polist];
	echo json_encode($final_list);
}

//by chinmayee
if(isset($_POST['subprj_id'])) {
		$subprjid = mysqli_real_escape_string($con, $_POST['subprj_id']);
	// Getting BMS
		$bmsqr = mysqli_query($con, "SELECT id,sub_bms FROM `prj_sub_bms` WHERE `sproject_id`='$subprjid'");
		if (mysqli_num_rows($bmsqr) > 0) {
		$bmss = "<option value=''>--- Pick BMS ---</option>";
		while ($getbms = mysqli_fetch_object($bmsqr)) {
			$bmss .= "<option value='".$getbms->id."'>".$getbms->sub_bms."</option>";
		}
		}

		else {
		$bmss = "<option value=''>No BMS Found</option>";
		}
		$final_list = ['tbms' => $bmss];
	echo json_encode($final_list);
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

    $filePath = '../uploads/transporterpayment/' . $file;

    // Get current attachments from the database
    $query = "SELECT attachments FROM fin_payment_request_transporter WHERE payreq_id = '$payreq_id'";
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
        $updateSql = "UPDATE fin_payment_request_transporter SET attachments = '$newAttachments' WHERE payreq_id = '$payreq_id'";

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

if(isset($_POST['trns_id'])){
	$trns_id = mysqli_real_escape_string($con, $_POST['trns_id']);
	$curnt_date = date('Y-m-d');

	$amntcrltm = "0.00";
	$trnscrid  = 0;

	$crlimqr = mysqli_query($con,
		"SELECT id, fromdt, exp_dt, trnsprt_crdt_lmt_amnt
		FROM fin_transport_credit_lmt
		WHERE transport_id = '$trns_id'
		AND approve_status = '1'
		ORDER BY fromdt DESC"
	);

	$activeRecord = null;
	$futureRecord = null;

	while ($row = mysqli_fetch_object($crlimqr)) {

		if ($curnt_date >= $row->fromdt && $curnt_date <= $row->exp_dt) {
			$activeRecord = $row;
			break; // Highest priority
		}

		if ($curnt_date < $row->fromdt) {
			if ($futureRecord === null || $row->fromdt < $futureRecord->fromdt) {
				$futureRecord = $row;
			}
		}
	}

	$selectedRecord = $activeRecord ?? $futureRecord;

	if ($selectedRecord) {
		$tcrltm = number_format($selectedRecord->trnsprt_crdt_lmt_amnt, 2, '.', '');
		$tid  = $selectedRecord->id;
	}
	echo json_encode([
		'tid'   => $tid,
		'tcrltm' => $tcrltm,
	]);
}
?>
