<?php include_once("../../../config.php"); ?>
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
?>

<?php
  if(isset($_POST['othrhead'])) {

    $othrhead = $_POST['othrhead'];
    $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");

    $res = mysqli_fetch_object($sql);
    $lnkwith=$res->lnkwith;
    $col_nm=$res->col_nm;
?>
    <option value=''>--- Pick A Particular Name ---</option>";
<?php
    if($col_nm != '') {
      // if($othrhead==11 || $othrhead==12 || $othrhead==70 || $othrhead==73 || $othrhead==108)$where=" WHERE group_subtype=$othrhead";
      // else $where="";
      //==========updated 31/01/2023=============
      if($othrhead==1 || $othrhead==2 || $othrhead==3 || $othrhead==10 || $othrhead==38 || $othrhead==65 || $othrhead==66 || $othrhead==67 || $othrhead==78)
      	$where="";
      else 
      	$where=" WHERE group_subtype=$othrhead";
      //==========updated 31/01/2023=============
      $qury=mysqli_query($con,"SELECT `id`, $col_nm FROM $lnkwith".$where);
      while($row = mysqli_fetch_object($qury)){
        echo "<option value='".$row->id."'>".$row->$col_nm."</option>";
      }
    }
    else {
      echo "<option value='0'>NA</option>";
    }
  }
  ?>
  <?php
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

    $filePath = '../uploads/otherpayment/' . $file;

    // Get current attachments from the database
    $query = "SELECT attachments FROM fin_payment_request_others WHERE payreq_id = '$payreq_id'";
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
        $updateSql = "UPDATE fin_payment_request_others SET attachments = '$newAttachments' WHERE payreq_id = '$payreq_id'";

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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete_dd_attachment') {
    $file = $_POST['file'];
    $payreq_id = $_POST['payreq_id'];

    $filePath = '../uploads/ddpayment/' . $file;

    // Get current attachments from the database
    $query = "SELECT attachment FROM fin_payment_request_dd WHERE payreq_id = '$payreq_id'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $attachments = $row['attachment'];
        // Convert string to array, remove the file, then convert back to string
        $files = explode(',', $attachments);
        $files = array_map('trim', $files); // Trim whitespace
        $updatedFiles = array_filter($files, function($f) use ($file) {

            return $f !== $file;
        });

        $newAttachments = implode(',', $updatedFiles);

        // Update the database
        $updateSql = "UPDATE fin_payment_request_dd SET attachment = '$newAttachments' WHERE payreq_id = '$payreq_id'";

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


<?php
function getpartynmFromotherhead($con, $othrhead, $particular) {

    // Step 1: Fetch the lnkwith and col_nm
    $subtype_query = mysqli_query($con, "
        SELECT lnkwith, col_nm 
        FROM fin_grouping_subtype 
        WHERE id = '$othrhead'
    ");
   
    $subtype = mysqli_fetch_object($subtype_query);

    if (!$subtype) {
        return 'Subtype not found';
    }

    $lnkwith = $subtype->lnkwith;
    $col_nm = $subtype->col_nm;

    // Step 2: Special case: fin_gst_slab
    if ($lnkwith === 'fin_gst_slab') {
        $query = mysqli_query($con, "
            SELECT id, `$col_nm` 
            FROM `$lnkwith` 
            WHERE status = '1' AND id = '$particular'
        ");

        if ($row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm]);
        } else {
            return 'No record found in fin_gst_slab';
        }
    }

    // Step 3: Special case: mstr_emp
    if ($lnkwith === 'mstr_emp') {
        return getemployeedetails($con, $particular); // Assuming it returns a string
    }

    // Step 4: Find PAN, TAN, and TIN columns
    $pan_col = '';
    $tan_col = '';
    $tin_col = '';

    $columns = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
    while ($col = mysqli_fetch_assoc($columns)) {
        $colname = strtolower($col['Field']);
        if (in_array($colname, ['pan', 'supplier_pan', 'vendor_pan']) && !$pan_col) {
            $pan_col = $col['Field'];
        }
        if (in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && !$tan_col) {
            $tan_col = $col['Field'];
        }
        if (in_array($colname, ['gstin', 'sup_tin_no', 'tin_no']) && !$tin_col) {
            $tin_col = $col['Field'];
        }
    }

    if (!$pan_col || !$tan_col) {
        return 'PAN/TAN columns not found in the linked table';
    }

    // Optional filtering by group_subtype
    $where = "";
    $ids_query = mysqli_query($con, "
        SELECT id 
        FROM fin_grouping_subtype 
        WHERE col_nm LIKE '%$col_nm%'
    ");
    $ids = [];
    while ($id_row = mysqli_fetch_assoc($ids_query)) {
        $ids[] = $id_row['id'];
    }
    if (!empty($ids) && in_array($othrhead, $ids)) {
        $where = "AND group_subtype = '$othrhead'";
    }

    // Step 5: Final query to fetch party data
    $query = mysqli_query($con, "
        SELECT id, `$col_nm` AS name, `$pan_col` AS pan, `$tan_col` AS tan, 
               `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt 
        FROM `$lnkwith` 
        WHERE status = '1' AND id = '$particular' $where
    ");

    if ($row = mysqli_fetch_assoc($query)) {
        $state = '';
        $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
        $state_query = mysqli_query($con, "SELECT sname FROM prj_state WHERE id = '$state_id'");
        if ($state_row = mysqli_fetch_object($state_query)) {
            $state = $state_row->sname;
        }
        return $row['name'] . " (" . $row['pan'] . ", " . $row['tin'] . ", " . $state . ", " . $row['bilphone'] . ", " . $row['dprtmnt'] . ")";
    } else {
        return 'Party not found';
    }
}
?>