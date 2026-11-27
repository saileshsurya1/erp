<?php
require_once('../../../auth.php');
require_once('../../../config.php');
//print_r($_POST);  
$today_date = date("Y-m-d");
if ($_POST['captl_loan_id'] == ''  && $_POST['hide_sanc_id'] == '') {
    // echo 33;

    $getsanc = mysqli_query($con, "SELECT  DISTINCT f.id, f.sanc_id FROM `fin_loan_sanction` f INNER JOIN `fin_loan_type` t ON t.loan_sanc_id = f.id WHERE f.`org_id` = '" . $_POST['orgname'] . "' AND f.`finaldd_status` = '1' AND f.`do_exp` >= '" . $today_date . "' AND t.loan_type != 'BG' AND t.loan_type != 'LC' AND NOT EXISTS ( SELECT * FROM `fin_work_capital` wc WHERE t.loan_type = wc.loansub_typ AND wc.sanction_name = f.sanc_id ) GROUP BY f.id, f.sanc_id, t.loan_type ORDER BY f.`sanc_id` ASC;");
    while ($fthsanc = mysqli_fetch_object($getsanc)) {?>
        <option value='<?= $fthsanc->id ?>'><?= $fthsanc->sanc_id ?></option>
    <?php
    }
}
if ($_POST['captl_loan_id'] != '' && $_POST['hide_sanc_id'] != '') {
    // echo 23;

    $fin_work_captl =  mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `id`='" . $_POST['captl_loan_id'] . "'");
    $res_fin_work_captl = mysqli_fetch_object($fin_work_captl);

    $getsanc = mysqli_query($con, "SELECT DISTINCT f.id, f.sanc_id FROM `fin_loan_sanction` f INNER JOIN `fin_loan_type` t ON t.loan_sanc_id = f.id WHERE f.`org_id` = '" . $_POST['orgname'] . "' AND f.`finaldd_status` = '1' AND f.`do_exp` >= '" . $today_date . "' AND t.loan_type != 'BG' AND t.loan_type != 'LC' ORDER BY f.sanc_id ASC");

    while ($fthsanc = mysqli_fetch_object($getsanc)) {
        if (($fthsanc->sanc_id) == ($res_fin_work_captl->sanction_name)) {
            $selected = "selected";
        } else {
            $selected = '';
        }
    ?>
        <option value='<?= $fthsanc->id ?>' <?= $selected ?>><?= $fthsanc->sanc_id ?></option>
<?php
    }
}
?>