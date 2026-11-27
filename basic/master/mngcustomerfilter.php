
<?php
include("../config.php");
$output = '';
$whr_prmcontnm = '';
$whr_companynm = '';
$whr_subtypenm = '';
$whr_workph = '';
$whr_gsttreat = '';
$whr_fullname = '';
$whr_date = '';
// print_r($_POST['workph']);
if (($_POST['from_date'] != '' || $_POST['to_date'] != '' || $_POST['prmcontnm'] != '' || $_POST['companynm'] != '' || $_POST['subtypenm'] != '' || $_POST['workph'] != '' || $_POST['gsttreat'] != '' || $_POST['fullname'] != '')) {


    $prmcontnm = $_POST['prmcontnm'];
    $companynm = $_POST['companynm'];
    $subtypenm = $_POST['subtypenm'];
    $workph = $_POST['workph'];
    $gsttreat = $_POST['gsttreat'];
    $fullname = $_POST['fullname'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];


    if (isset($_POST['prmcontnm']) && $_POST['prmcontnm'] != '') {
        $prmcontnm = $_POST['prmcontnm'];
        $whr_prmcontnm .= " AND x.`prmcontnm` = '" . $prmcontnm . "'";
    }
    if (isset($_POST['companynm']) && $_POST['companynm'] != '') {
        $companynm = $_POST['companynm'];
        $whr_companynm .= " AND x.`companynm` = '" . $companynm . "'";
    }
    if (isset($_POST['subtypenm']) && $_POST['subtypenm'] != '') {
        $subtypenm = $_POST['subtypenm'];
        $whr_subtypenm .= " AND x.`subtypenm` = '" . $subtypenm . "'";
    }
    if (isset($_POST['workph']) && $_POST['workph'] != '') {
        $workph = $_POST['workph'];
        $whr_workph .= " AND x.`workph` = '" . $workph . "'";
    }
    if (isset($_POST['gsttreat']) && $_POST['gsttreat'] != '') {
        $gsttreat = $_POST['gsttreat'];
        $whr_gsttreat .= " AND x.`gsttreat` = '" . $gsttreat . "'";
    }
    if (isset($_POST['fullname']) && $_POST['fullname'] != '') {
        $fullname = $_POST['fullname'];
        $whr_fullname .= " AND x.`fullname` = '" . $fullname . "'";
    }
    if ((isset($_POST['from_date']) && $_POST['from_date'] != '') && (isset($_POST['to_date']) && $_POST['to_date'] != '')) {
        $whr_date .= " AND created_on BETWEEN '" . $_POST["from_date"] . "' AND '" . $_POST["to_date"] . "'";
    }
    
    $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_customers` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' AND x.`cust_status`='1' AND `prmcontnm` LIKE '%" . $_POST['prmcontnm'] . "%' AND `companynm` LIKE '%" . $_POST['companynm'] . "%'  AND `gsttreat` LIKE '%" . $_POST['gsttreat'] . "%'  AND `fullname` LIKE '%" . $_POST['fullname'] . "%' ORDER BY x.`created_on` ASC ");
    $i = 1;
    $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><tr class="bg-dark"><th>SL.NO</th><th>Primary Contact</th><th>Company Name</th><th>Sub Type</th><th>Work Phone</th><th>GST Treatment</th><th>Created By</th><th>Created On</tr></thead><tbody>';
    while ($fetch = mysqli_fetch_object($result)) {
        $prmcontnm = $fetch->prmcontnm;
        $companynm = $fetch->companynm;
        $subtypenm = getSubtypeName($con, $fetch->group_subtype);
        $workph = $fetch->workph;
        $gsttreat = $fetch->gsttreat;
        $fullname = $fetch->fullname;
        $creationdate = $fetch->created_on;

        $output .= '<tr><td>' . $i . '</td><td>' . $prmcontnm . '</td><td>' . $companynm . '</td><td>' . $subtypenm . '</td><td>' . $workph . '</td><td>' . $gsttreat . '</td><td>' . $fullname . '</td><td>' . $creationdate . '</td>';
        $output .= '</td></tr>';
        $i++;
    }
    $output .= '</tbody></table>';
    echo $output;
} else {
    echo 5;
}




function getSubtypeName($con, $subtypeid)
{
    $sql = "Select * from `fin_grouping_subtype`  WHERE `status`='1' and  `id`=" . $subtypeid;
    $res = mysqli_query($con, $sql);
    $row = mysqli_fetch_object($res);
    return $row->subtypenm;
}
?>