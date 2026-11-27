<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>                            

<?php
$lcreq_PO = array();
$lcreq_PO["arr_lcreq_PO"] = array();

$lcr_po_dtls = array();

$pr_id = $_POST['pr_id'];
$org = $_POST['org'];
$party = $_POST['party'];
$edit_id = $_POST['edit_id'];
$perpose = $_REQUEST['perpose'];

if ($perpose == 'Supplier') {
  $sqs = mysqli_query($con, "SELECT po_order.*, po_terms.lc FROM prj_po_order AS po_order LEFT JOIN pur_po_terms AS po_terms ON po_order.unique_id = po_terms.unique_id WHERE po_terms.lc = 'Yes' AND po_order.prj_id = '$pr_id' AND po_order.org_id = '$org' AND po_order.supl_name = '$party' AND po_order.status = '1' AND po_order.po_acceptance_status = '1'
    AND NOT EXISTS ( SELECT 1 FROM fin_lcr_po_dtls a INNER JOIN fin_lcr b ON a.lcr_id = b.id WHERE a.po_no = po_order.id AND b.aprv_status IN (0, 1, 2, 3, 4, 5, 6, 7, 8, 9) AND b.purpose = '$perpose');");


  if ($sqs->num_rows > 0) {
    while ($rsm = mysqli_fetch_array($sqs)) {

      $sta_lcreq = array(
        "poid" => $rsm['id'],
        "po_no" => $rsm['po_no'],
        "nody" => "1"
      );
      array_push($lcreq_PO["arr_lcreq_PO"], $sta_lcreq);
    }
  } else {

    $sta_lcreq = array(
      "nody" => "0"
    );
    array_push($lcreq_PO["arr_lcreq_PO"], $sta_lcreq);
  }

  echo json_encode($lcreq_PO);
} else if ($perpose == 'Vendor') {

  $sqs = mysqli_query($con, "SELECT a.id, a.jon,b.id AS jrnLCid, b.uniqcode,b.lc_amnt FROM prj_joborder_req a INNER JOIN prj_joborder_lc b ON a.uniqval = b.uniqcode WHERE a.vendor='$party' AND a.proj_id='$pr_id' AND a.jon !='' AND a.app_status='1' AND a.block_req_raise !='1'  AND a.jo_acceptance='1' AND b.lc = 'Yes' AND NOT EXISTS ( SELECT 1 FROM fin_lcr_po_dtls aa INNER JOIN fin_lcr bb ON aa.lcr_id = bb.id WHERE aa.po_no = a.jon AND bb.aprv_status IN (0, 1, 2, 3, 4, 5, 6, 7, 8, 9) AND bb.purpose = '$perpose') GROUP BY a.jon ;");
  if ($sqs->num_rows > 0) {
    while ($rsm = mysqli_fetch_array($sqs)) {

      $sta_lcreq = array(
        "poid" => $rsm['id'],
        "po_no" => $rsm['jon'],
        "nody" => "1"
      );
      array_push($lcreq_PO["arr_lcreq_PO"], $sta_lcreq);
    }
  } else {

    $sta_lcreq = array(
      "nody" => "0"
    );
    array_push($lcreq_PO["arr_lcreq_PO"], $sta_lcreq);
  }
  echo json_encode($lcreq_PO);
}
