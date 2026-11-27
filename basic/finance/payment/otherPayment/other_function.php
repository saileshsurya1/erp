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

function getpartynmFromotherhead($con, $othrhead, $particular)
{
    $subtype_query = mysqli_query($con, " SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$othrhead' ");

    $subtype = mysqli_fetch_object($subtype_query);

    if (!$subtype) {
        return 'Not Found';
    }

    $lnkwith = $subtype->lnkwith;
    $col_nm  = $subtype->col_nm;

    /*--------------------------------------------------
        GST SLAB
    --------------------------------------------------*/
    if ($lnkwith == 'fin_gst_slab') {

        $query = mysqli_query($con, " SELECT id, `$col_nm` FROM `$lnkwith` WHERE status='1' AND id='$particular' LIMIT 1 ");

        if ($row = mysqli_fetch_assoc($query)) {
            return htmlspecialchars($row[$col_nm]);
        }

        return 'Not Found';
    }

    /*--------------------------------------------------
        EMPLOYEE
    --------------------------------------------------*/
    if ($lnkwith == 'mstr_emp') {
        $emp = getemployeedetails($con, $particular);
        return !empty(trim($emp)) ? $emp : 'Not Found';
    }

    /*--------------------------------------------------
        OPERATOR
    --------------------------------------------------*/
    if ($lnkwith == 'prj_optr_master') {

        $query = mysqli_query($con, "SELECT m.id, m.operatorname, b.pan FROM prj_optr_master m LEFT JOIN prj_optr_bankdetails b ON b.optrid = m.operatorid WHERE m.status='1' AND m.id='$particular' LIMIT 1 ");

        if ($row = mysqli_fetch_assoc($query)) {

            $partyName = htmlspecialchars($row['operatorname']);

            $pan = '';

            if (!empty($row['pan'])) {
                $decode = base64_decode($row['pan'], true);
                $pan = ($decode !== false) ? $decode : $row['pan'];
                // $pan =  $row['pan'];
            }

            return ($pan != '') ? $partyName . " (PAN : " . $pan . ")" : $partyName;
        }

        return 'Not Found';
    }

    /*--------------------------------------------------
        FIND PAN / TAN / TIN COLUMNS
    --------------------------------------------------*/
    $pan_col = '';
    $tan_col = '';
    $tin_col = '';

    $result = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");

    while ($col = mysqli_fetch_assoc($result)) {

        $field = strtolower($col['Field']);

        if (in_array($field, array('pan', 'supplier_pan', 'vendor_pan')) && empty($pan_col)) {
            $pan_col = $col['Field'];
        }

        if (in_array($field, array('tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan')) && empty($tan_col)) {
            $tan_col = $col['Field'];
        }

        if (in_array($field, array('gstin', 'sup_tin_no', 'tin_no')) && empty($tin_col)) {
            $tin_col = $col['Field'];
        }
    }

    if (empty($pan_col) || empty($tan_col)) {
        return 'Not Found';
    }

    /*--------------------------------------------------
        OPTIONAL GROUP SUBTYPE FILTER
    --------------------------------------------------*/
    $ids = array();

    global $companynm;

    $ids_query = mysqli_query($con, " SELECT id FROM fin_grouping_subtype WHERE col_nm LIKE '%$companynm%' ");

    while ($r = mysqli_fetch_assoc($ids_query)) {
        $ids[] = $r['id'];
    }

    $where = '';

    if (!empty($ids) && in_array($othrhead, $ids)) {
        $where = " AND group_subtype='$othrhead'";
    }

    /*--------------------------------------------------
        FETCH PARTY
    --------------------------------------------------*/
    $sql = " SELECT id, `$col_nm`, `$pan_col` AS pan, `$tan_col` AS tan, `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$lnkwith` WHERE status='1' AND id='$particular' $where LIMIT 1 ";

    $query = mysqli_query($con, $sql);

    if (!$query) {
        return 'Not Found';
    }

    if ($row = mysqli_fetch_assoc($query)) {

        $partyName = htmlspecialchars($row[$col_nm]);

        $pan = ($row['pan_or_tan_prefer'] == 0) ? $row['pan'] : $row['tan'];

        if (empty($pan)) {
            $pan = 'Not Available';
        }

        $tin = !empty($row['tin']) ? htmlspecialchars($row['tin']) : 'Not Available';

        $state = '';

        if (!empty($row['supplyplace'])) {

            $state_id = mysqli_real_escape_string($con, $row['supplyplace']);

            $state_query = mysqli_query($con, " SELECT sname FROM prj_state WHERE id='$state_id' LIMIT 1 ");

            if ($state_row = mysqli_fetch_assoc($state_query)) {
                $state = $state_row['sname'];
            }
        }

        $phone = !empty($row['bilphone']) ? htmlspecialchars($row['bilphone']) : '';
        $dept  = !empty($row['dprtmnt']) ? htmlspecialchars($row['dprtmnt']) : '';

        return $partyName . " (PAN: " . $pan . " / TIN: " . $tin . " / State: " . $state . " / Phone: " . $phone . " / Dept: " . $dept . ")";
    }

    return 'Not Found';
}
?>