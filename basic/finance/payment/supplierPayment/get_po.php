<?php 
    include("../../../config.php"); 
    
    
$response = [
    'po' => '',
    'subproject' => ''
];

if (isset($_POST['prjj']) && isset($_POST['supl'])) {

    $prjid  = mysqli_real_escape_string($con, $_POST['prjj']);
    $splrid = mysqli_real_escape_string($con, $_POST['supl']);

    /* ---------- PO QUERY ---------- */
    // $po_sql = mysqli_query(
    //     $con,
    //     "SELECT po_no FROM prj_po_order 
    //      WHERE status='1' 
    //      AND po_acceptance_status='1' 
    //      AND prj_id='$prjid' 
    //      AND supl_name='$splrid'"
    // );
    $po_sql = mysqli_query($con,"SELECT po.po_no FROM prj_po_order po INNER JOIN pur_po_terms pur ON po.unique_id = pur.unique_id WHERE po.status = '1' AND po.po_acceptance_status = '1' AND ((pur.lc = 'Yes' AND po.lc_draft_status = '1') OR (pur.lc = 'No' AND po.lc_draft_status = ''))  AND po.prj_id = '$prjid' AND po.supl_name = '$splrid'");
    
    if (mysqli_num_rows($po_sql) > 0) {
        $poOptions = "<option value=''>--- Select PO ---</option>";
        while ($row = mysqli_fetch_object($po_sql)) {
            $poOptions .= "<option value='{$row->po_no}'>{$row->po_no}</option>";
        }
        $response['po'] = $poOptions;
    } else {
        $response['po'] = "<option value=''>No PO Found</option>";
    }

    /* ---------- SUB PROJECT QUERY ---------- */
    $sprj_sql = mysqli_query(
        $con,
        "SELECT id, spname FROM prj_subproject 
         WHERE status='1' AND pid='$prjid'"
    );

    if (mysqli_num_rows($sprj_sql) > 0) {
        $spOptions = "<option value=''>--- Select Sub Project ---</option>";
        while ($sprow = mysqli_fetch_object($sprj_sql)) {
            $spOptions .= "<option value='{$sprow->id}'>{$sprow->spname}</option>";
        }
        $response['subproject'] = $spOptions;
    } else {
        $response['subproject'] = "<option value=''>No Sub Project Found</option>";
    }
}

echo json_encode($response);


	
?>