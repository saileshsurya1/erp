<?php 
include("../../../config.php"); 

if (isset($_REQUEST['prjct']) && !empty($_REQUEST['prjct'])) {
    $prj = intval($_REQUEST['prjct']);

    $getsprj = mysqli_query($con, "SELECT `id`, `spname` FROM `prj_subproject` WHERE `status`='1' AND `pid` = '$prj'");

    if (mysqli_num_rows($getsprj) > 0) {
        echo "<option value=''>---Select Sub Project---</option>";
        while ($row = mysqli_fetch_object($getsprj)) {
            echo "<option value='" . htmlspecialchars($row->id, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row->spname, ENT_QUOTES, 'UTF-8') . "</option>";
        }
    } else {
        echo "<option value=''>No Record Found</option>";
    }
    exit(); 
}
?>
