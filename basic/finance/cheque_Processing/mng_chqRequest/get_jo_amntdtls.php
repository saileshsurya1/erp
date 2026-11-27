<?php
include("../../../config.php");


$action = $_REQUEST['action'];
if ($action == "get_po_usedamnt") {
    //print_r($_POST);exit;
    //$po_unique_id = $_POST['po_Id'];  //--po unique id
    $po_num       = trim($_POST['po_num']);
    $prj_id       = $_POST['prj_id'];
    $party_nm     = $_POST['party_nm'];
    $subprjId     = $_POST['subprjId'];
    $org          = $_POST['org'];

    if (!empty($_POST['edit_id'])) {
        $whercon = "AND x.id!='" . $_POST['edit_id'] . "'";
    }

    //- new 
    
    $po_details = mysqli_query($con, "SELECT prj_pord.uniqval,prj_pord.jon, pur_poturm.chque_amnt FROM `prj_joborder_req` prj_pord 
            LEFT JOIN `prj_joborder_lc` pur_poturm ON prj_pord.uniqval=pur_poturm.uniqcode 
            WHERE prj_pord.jon='$po_num' ");


    if ($po_details->num_rows > 0) {
        $pr_ftch = mysqli_fetch_object($po_details);

        $po_no_unqId_actual = $pr_ftch->uniqval;

        $chque_amnt = $pr_ftch->chque_amnt;
        $chque_amnt1 = number_format((float)$chque_amnt, 2, '.', '');
    }else{
        $po_no_unqId_actual = '0';
        $chque_amnt1 = '0';
    }

    $get_chq_usdamt = mysqli_query($con, "SELECT SUM(x.`amount`) AS allamount,x.`prtynm`,y.pono FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON x.id=y.chq_rqentryid WHERE x.`aprvl_status`!='6' AND x.`prpsnm`='8' AND x.`prtynm`='$party_nm' AND y.project='$prj_id' AND y.subprjId='$subprjId' AND y.pono='$po_num' $whercon");

    if ($get_chq_usdamt->num_rows > 0) {
        $ftch_chq_usdamt = $get_chq_usdamt->fetch_object();
        if ($ftch_chq_usdamt->allamount != '') $used_amnt = $ftch_chq_usdamt->allamount;
        else $used_amnt = '0';
    } else {
        $used_amnt = '0';
    }

    echo $chque_amnt1 . "*" . $po_no_unqId_actual . "*" . $used_amnt;
}
