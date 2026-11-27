<?php
require_once('../../../auth.php');
require_once('../../../config.php');
// print_r($_POST);  

if ($_POST['bankacc_id'] !== '')   //for edit part
{
    $fin_bankacc = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='" . $_POST['bankacc_id'] . "' ");
    $res_fin_bankacc = mysqli_fetch_object($fin_bankacc);
}

if ($_POST['acctype_val'] == 'bank_acc') {
    echo '<option value="">-- Bank Name (Branch Name) --</option>';
    $fqry = mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `status`='1' ORDER BY `bnkname` ASC");
    if ($fqry->num_rows > 0) {
        while ($getqry = mysqli_fetch_object($fqry)) {

            if ($_POST['bankacc_id'] !== '') //for edit part
            {
                if ($res_fin_bankacc->bnkname == $getqry->id) {
                    echo '<option value="' . $getqry->id . '" selected >' . $getqry->bnkname . ' (' . $getqry->branch . ')</option>';
                }
            } else {
                echo '<option value="' . $getqry->id . '">' . $getqry->bnkname . ' (' . $getqry->branch . ')</option>';
            }
        }
    } else {
        echo '<option value="">NO DATA</option>';
    }
}

if ($_POST['acctype_val'] == 'work_capital_acc') {
    echo '<option value="">-- Alies Name (Branch Name) --</option>';
    $work_capital = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='1' AND `scndstg_apv`='1' ORDER BY `bnkname` ASC");
    if ($work_capital->num_rows > 0) {
        while ($get_work_capital = mysqli_fetch_object($work_capital)) {

            if ($_POST['bankacc_id'] !== '') //for edit part
            {
                if ($res_fin_bankacc->bnkname == $get_work_capital->id) {
                    echo '<option value="' . $get_work_capital->id . '" selected >' . $get_work_capital->alies_name . ' (' . $get_work_capital->bnkloc . ')</option>';
                }
            } else {
                echo '<option value="' . $get_work_capital->id . '">' . $get_work_capital->alies_name . ' (' . $get_work_capital->bnkloc . ')</option>';
            }
        }
    } else {
        echo '<option value="">NO DATA</option>';
    }
}
