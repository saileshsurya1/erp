<?php
require_once('../../../config.php');
$prid = mysqli_real_escape_string($con, $_POST['prid']);
$sql = "SELECT * FROM `prj_subproject` WHERE `pid` = '$prid' AND `status`='1' ORDER BY `spname` ASC";
$res = mysqli_query($con, $sql);
echo '<option value="">Select Subproject</option>';
while($row = mysqli_fetch_object($res)) {
    echo '<option value="'.$row->id.'">'.$row->spname.'</option>';
}
?>