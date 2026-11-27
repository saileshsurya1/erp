<?php
include("../../../config.php");

if (!empty($_POST['prjj']) && !empty($_POST['supl']) && !empty($_POST['subprjId'])) {

    $prjid    = mysqli_real_escape_string($con, $_POST['prjj']);
    $splrid   = mysqli_real_escape_string($con, $_POST['supl']);
    $org      = mysqli_real_escape_string($con, $_POST['org']);
    $subprjId = mysqli_real_escape_string($con, $_POST['subprjId']);

    //--- New
    $sql = mysqli_query($con, "SELECT prj_pord.uniqval,prj_pord.jon, pur_poturm.chque_amnt FROM `prj_joborder_req` prj_pord 
            LEFT JOIN `prj_joborder_lc` pur_poturm ON prj_pord.uniqval=pur_poturm.uniqcode
            WHERE pur_poturm.chque_amnt!='0.00' AND prj_pord.jo_acceptance = '1' AND prj_pord.proj_id='$prjid' AND prj_pord.vendor='$splrid' AND prj_pord.orgn='$org' ");

    if (mysqli_num_rows($sql) > 0) {
        echo "<option value=''>--- Select JO ---</option>";
        while ($row = mysqli_fetch_object($sql)) {
            //echo "<option value='".$row->unique_id."'>".$row->po_no."</option>";
            echo "<option value='" . $row->jon . "'>" . $row->jon . "</option>";
        }
    } else {
        echo "<option value=''>No JO Found</option>";
    }
}
?>

<?php
if (isset($_POST['ponum'])) {
    $ponum = mysqli_real_escape_string($con, $_POST['ponum']);
    $po_qry = mysqli_query($con, "SELECT * FROM `prj_joborder_lc` WHERE `status`='1' AND `jon`='$ponum'");
    $po_ftch = mysqli_fetch_object($po_qry);
    echo $po_ftch->total_amnt . '#' . date('Y-m-d', strtotime($po_ftch->created_on)) . '#' . $po_ftch->chque_amnt . '#' . $po_ftch->chque_days;
}
?>