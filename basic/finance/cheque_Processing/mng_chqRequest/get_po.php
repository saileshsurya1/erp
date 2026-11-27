<?php
include("../../../config.php");

if (!empty($_POST['prjj']) && !empty($_POST['supl']) && !empty($_POST['subprjId'])) {

    $prjid    = mysqli_real_escape_string($con, $_POST['prjj']);
    $splrid   = mysqli_real_escape_string($con, $_POST['supl']);
    $org      = mysqli_real_escape_string($con, $_POST['org']);
    $subprjId = mysqli_real_escape_string($con, $_POST['subprjId']);

    /*$sql = mysqli_query($con,"SELECT prj_pord.unique_id,prj_pord.po_no, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id
            WHERE pur_poturm.chque_amnt!='0' AND prj_pord.po_acceptance_status = '1' AND prj_pord.prj_id='$prjid' AND prj_pord.supl_name='$splrid' AND prj_pord.po_no NOT IN (SELECT chqreqapnd.pono FROM `chq_rqentry` chqentry RIGHT JOIN `chq_rqentry_apnd` chqreqapnd ON chqentry.id=chqreqapnd.chq_rqentryid WHERE chqentry.aprvl_status!='4')");*/
    /*$sql = mysqli_query($con,"SELECT unique_id,po_no FROM `prj_po_order` WHERE `status`='1' AND `prj_id`='$prjid' AND `supl_name`='$splrid'");*/
    //---Old
    /*$sql = mysqli_query($con,"SELECT prj_pord.unique_id,prj_pord.po_no, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id
            WHERE pur_poturm.chque_amnt!='0.00' AND prj_pord.po_acceptance_status = '1' AND prj_pord.prj_id='$prjid' AND prj_pord.supl_name='$splrid' AND prj_pord.org_id='$org' AND prj_pord.sp_id='$subprjId' AND prj_pord.follow_up_status NOT IN ('4','8') ");
        */
    //--- New
    $sql = mysqli_query($con, "SELECT prj_pord.unique_id,prj_pord.po_no, pur_poturm.chque_amnt FROM `prj_po_order` prj_pord 
            LEFT JOIN `pur_po_terms` pur_poturm ON prj_pord.unique_id=pur_poturm.unique_id
            WHERE pur_poturm.chque_amnt!='0.00' AND prj_pord.po_acceptance_status = '1' AND IF(pur_poturm.`lc` = 'YES', prj_pord.`lc_draft_status` = '1', 1) AND prj_pord.prj_id='$prjid' AND prj_pord.supl_name='$splrid' AND prj_pord.org_id='$org' AND prj_pord.sp_id='$subprjId' AND prj_pord.follow_up_status NOT IN ('4','8') ");

    if (mysqli_num_rows($sql) > 0) {
        echo "<option value=''>--- Select PO ---</option>";
        while ($row = mysqli_fetch_object($sql)) {
            //echo "<option value='".$row->unique_id."'>".$row->po_no."</option>";
            echo "<option value='" . $row->po_no . "'>" . $row->po_no . "</option>";
        }
    } else {
        echo "<option value=''>No PO Found</option>";
    }
}
?>

<?php
if (isset($_POST['ponum'])) {
    $ponum = mysqli_real_escape_string($con, $_POST['ponum']);
    $po_qry = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$ponum'");
    $po_ftch = mysqli_fetch_object($po_qry);
    echo $po_ftch->total_sum_all . '#' . date('Y-m-d', strtotime($po_ftch->created_on)) . '#' . $po_ftch->transport_total . '#' . $po_ftch->inspection_total;
}
?>