<?php 
require_once('../config.php');

if (isset($_POST['othrhead'])) {
    $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']); // Sanitize input

    // Fetch `lnkwith` and `col_nm` based on `othrhead`
    $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");
$lnkwith = '-1';
$col_nm = 'NA..';
    if ($sql && mysqli_num_rows($sql) > 0) {
        $res = mysqli_fetch_object($sql);
        $lnkwith = $res->lnkwith;
        $col_nm = $res->col_nm;

        if ($lnkwith == 'Indivisual' || $lnkwith == '' ){
            $lnktype =  0 ;
        } else {
            $lnktype =  1 ;
        }

        $options = "";
        if (!empty($col_nm) && ($lnkwith != 'Indivisual' || $lnkwith != '')) {
            $allowedHeads = [1, 2, 3, 10, 38, 65, 66, 67, 78];
            $where = in_array($othrhead, $allowedHeads) ? "" : " WHERE group_subtype='$othrhead'";
            
            $qury = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` $where");
            if ($qury) {
                while ($row = mysqli_fetch_object($qury)) {
                    $options .= "<option value='" . $row->id. "'>" . $row->$col_nm. "</option>";
                }
            } else {
                $options = "<option value='0'>Error fetching data</option>";
            }
        } else {
            $options = "<option value='0'>-NA-</option>";
        }
    } else {
        $options = "<option value='0'>Invalid Other Head</option>";
        $lnktype = -1; // Indicate error in linking type
    }

    $response = [
        "selectfiled" => $options,
        "lnktype" => $lnktype,
        "lnkwith" => $lnkwith,
        "col_nm" => $col_nm,
    ];

    echo json_encode($response);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
