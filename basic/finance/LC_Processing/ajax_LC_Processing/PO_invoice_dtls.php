<?php
require_once('../../../config.php');

$invoice_option_arr = [];
$invoice_option_arr['invoice_option_arr'] = [];

if (isset($_POST['lcnumid'])) {

    $lcnumid = $_POST['lcnumid'];

    /* ==========================
       FETCH PO + LC DETAILS
    =========================== */
    $sql_qry = mysqli_query(
        $con,
        "SELECT 
    Lce.lcnum,
    Lcr.purpose,

    CASE 
        WHEN Lcr.purpose = 'Supplier' THEN Prj_PO.po_no
        WHEN Lcr.purpose = 'Vendor' THEN Prj_Joe.jon
    END AS PO_Name
    FROM fin_lce Lce
    LEFT JOIN fin_lcr Lcr ON Lce.lcrreqnum = Lcr.id
    LEFT JOIN fin_lcr_po_dtls LcrPO ON Lce.lcrreqnum = LcrPO.lcr_id
    LEFT JOIN prj_po_order Prj_PO ON LcrPO.po_no = Prj_PO.id AND Lcr.purpose = 'Supplier'
    LEFT JOIN prj_joborder_req Prj_Joe ON LcrPO.po_no = Prj_Joe.id AND Lcr.purpose = 'Vendor' WHERE Lce.id = '$lcnumid' AND Lce.status = '1'"
    );

    $arr_PO_Name = [];
    while ($res = mysqli_fetch_object($sql_qry)) {
        $arr_PO_Name[] = [
            'po_name' => $res->PO_Name,
            'lcnum'   => $res->lcnum,
            'purpose'   => $res->purpose
        ];
    }

    /* ==========================
       HOLDERS
    =========================== */
    $dispatchInvoices = []; // inv_no => data
    $lcasgnInvoices   = []; // inv_no => data

    foreach ($arr_PO_Name as $row) {

        $po_name = $row['po_name'];
        $lcnum   = $row['lcnum'];
        $purpose = $row['purpose'];

        /* ==========================
           DISPATCH
        =========================== */
        if ($purpose == "Supplier") {
            $dispatch = mysqli_query(
                $con,
                "SELECT DISTINCT 
                Prj_dis.id,
                invS.challan_no AS inv_no,
                IPM.unique_id
             FROM prj_dispatch_initial_po_material IPM
             INNER JOIN prj_dispatch Prj_dis ON IPM.unique_id = Prj_dis.unique_id
             INNER JOIN prj_mrn mrn ON mrn.unique_id = IPM.unique_id
             LEFT JOIN fin_inv_proc_supplier invS ON invS.mrnid = mrn.id
             WHERE IPM.po_no = '$po_name'
               AND Prj_dis.status = '1'
               AND mrn.is_supplier_assign = '1'"
            );
        } else if ($purpose == "Vendor") {
            $dispatch = mysqli_query($con, "SELECT DISTINCT jobO.id, Fin_voucher.invno AS inv_no, jobO.uniqval AS unique_id FROM fin_voucher Fin_voucher INNER JOIN prj_joborder_req jobO ON jobO.id = Fin_voucher.joborder WHERE jobO.jon = '$po_name' AND jobO.jo_acceptance = '1' AND jobO.app_status = '1' AND Fin_voucher.invno IS NOT NULL");
        }

        while ($row = mysqli_fetch_object($dispatch)) {
            $dispatchInvoices[$row->inv_no] = [
                "prj_dispatch_id" => $row->id,
                "unique_id"       => $row->unique_id,
                "inv_no"          => $row->inv_no,
                "source"          => "dispatch | Job order",
                "nody"            => "1"
            ];
        }

        /* ==========================
           LC ASSIGN
        =========================== */
        $lcasgn = mysqli_query(
            $con,
            "SELECT 
                lcasgn.invcno,
                lcasgn.PO_uniq_id,
                lcasgn.prj_dispatch_id
             FROM fin_lcasgn lcassign
             INNER JOIN fin_lcasgn_dtls lcasgn ON lcassign.id = lcasgn.lcasgnid
             INNER JOIN fin_lce lce ON lce.id = lcassign.lcnumid
             WHERE lcasgn.po_no = '$po_name'
               AND lce.lcnum = '$lcnum'
               AND lcasgn.aprv_status != '6'"
        );

        while ($row = mysqli_fetch_object($lcasgn)) {
            $lcasgnInvoices[$row->invcno] = [
                "prj_dispatch_id" => $row->prj_dispatch_id,
                "unique_id"       => $row->PO_uniq_id,
                "inv_no"          => $row->invcno,
                "source"          => "lcasgn",
                "nody"            => "1"
            ];
        }
    }

    /* ==========================
       EXCLUDE COMMON INVOICES
    =========================== */
    $commonInvoices = array_intersect_key($dispatchInvoices, $lcasgnInvoices);

    // Remove common invoices
    foreach ($commonInvoices as $inv_no => $val) {
        unset($dispatchInvoices[$inv_no]);
        unset($lcasgnInvoices[$inv_no]);
    }

    /* ==========================
       FINAL RESULT
    =========================== */
    $finalInvoices = $dispatchInvoices + $lcasgnInvoices;

    if (!empty($finalInvoices)) {
        foreach ($finalInvoices as $invoice) {
            $invoice_option_arr['invoice_option_arr'][] = $invoice;
        }
    } else {
        $invoice_option_arr['invoice_option_arr'][] = ["nody" => "0"];
    }
}

echo json_encode($invoice_option_arr);
