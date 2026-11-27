<?php require_once('../../../config.php');

$today_date = date("Y-m-d"); ?>



<?php

$invoice_date_arr = array();

$invoice_date_arr['invoice_date_arr'] = array();
$purpose = $_POST['purpose'];
if ($purpose == "Supplier") {
  $dispatch_invoice_dt = mysqli_query($con, "SELECT DISTINCT spinv.id,spinv.`challan_no`,IPM.unique_id, IPM.po_no, Prj_dis.inv_no, Prj_dis.invc_dte, sptot.billed_tot,po.total_sum_all as po_amnt FROM prj_dispatch AS Prj_dis INNER JOIN prj_dispatch_initial_po_material AS IPM ON IPM.unique_id = Prj_dis.unique_id INNER JOIN prj_mrn AS mrn ON mrn.unique_id = Prj_dis.unique_id INNER JOIN fin_inv_proc_supplier AS spinv ON spinv.mrnid = mrn.id INNER JOIN fin_inv_proc_supplier_tcs AS sptot ON sptot.sup_id = spinv.id LEFT JOIN prj_po_order AS po ON po.po_no = IPM.po_no WHERE Prj_dis.id = '" . $_POST['prj_disp_id'] . "' AND Prj_dis.status = '1'");
} else {

  $dispatch_invoice_dt = mysqli_query($con, "SELECT inv.id, inv.invno AS inv_no, inv.totalamount AS billed_tot, job.jon AS po_no, job.uniqval AS unique_id, job.jondt AS invc_dte, ( SELECT SUM(total) FROM prj_joborder_req_dtls WHERE uniqcode = job.uniqval ) AS po_amnt FROM prj_joborder_req job INNER JOIN fin_voucher inv ON inv.joborder = job.id WHERE job.id = '" . $_POST['prj_disp_id'] . "' AND inv.invno = '" . $_POST['inv_no'] . "' AND job.app_status = '1' AND job.jo_acceptance = '1' GROUP BY inv.invno");
}




if ($dispatch_invoice_dt->num_rows > 0) {

  while ($res_dispatch = mysqli_fetch_object($dispatch_invoice_dt)) {

    $invoice_date = array(

      "unique_id" => $res_dispatch->unique_id,

      "inv_no" => $res_dispatch->inv_no,

      "invc_dte" =>  $res_dispatch->invc_dte,
      "po_no" => $res_dispatch->po_no,
      "po_amnt" => $res_dispatch->po_amnt,
      "invoice_amnt" => $res_dispatch->billed_tot,
      "nody" => "1"

    );

    array_push($invoice_date_arr["invoice_date_arr"], $invoice_date);
  }
} else {

  $invoice_date = array(

    "unique_id" => "No Record Found",

    "inv_no" => "No Record Found",

    "invc_dte" =>  "No Record Found",
    "po_no" => "No Record Found",
    "po_amnt" => "No Record Found",
    "invoice_amnt" => "No Record Found",

    "nody" => "0"

  );

  array_push($invoice_date_arr["invoice_date_arr"], $invoice_date);
}



echo json_encode($invoice_date_arr);

?>

