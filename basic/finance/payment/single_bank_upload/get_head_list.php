<?php
require_once('../../../auth.php'); 
require_once('../../../config.php'); 


//   require_once('../../../new_header.php'); 
// function getHeadDropdown($con, $selected_head_id = '') {
//     $options = "<option value=''>-- Select Head --</option>";

//     $query = "SELECT id, subtypenm FROM fin_grouping_subtype WHERE status = '1' 
//                 AND lnkwith != 'Indivisual' AND lnkwith != '' ORDER BY subtypenm ASC";

//     $result = mysqli_query($con, $query);

//     while ($row = mysqli_fetch_object($result)) {
//         $selected = ($row->id == $selected_head_id) ? 'selected' : '';
//         $options .= "<option value='{$row->id}' {$selected}>{$row->subtypenm}</option>";
//     }
//     return $options;
// }


function getHeadName($con, $head_id) {
    if (empty($head_id)) return 'Na';
    $query = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id='$head_id' LIMIT 1");
    if ($row = mysqli_fetch_assoc($query)) {
        return $row['subtypenm'];
    }
    return '';
}

?>