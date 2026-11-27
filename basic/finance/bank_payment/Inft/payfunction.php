<?php
require_once('../../../auth.php');
require_once('../../../authadmin.php');
require_once('../../../config.php');

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}

function getDtls2($con, $scrchfld, $table, $where)
{
    $sql = "SELECT $scrchfld FROM $table WHERE $where";

    $sqlqry = mysqli_query($con, $sql) or die(mysqli_error($con));

    $returnfld = '';

    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }

    return $returnfld;
}
