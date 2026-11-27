<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
if(isset($_POST['a_t'])) {
$id = $_POST['a_t'];
$sql = "SELECT * from `prj_subproject` where status='1' AND `pid`=".$id."";
$res = mysqli_query($con, $sql);
 echo '<option value="">--Select Sub Project--</option>';
    while($row = mysqli_fetch_object($res)) {
    	if(mysqli_num_rows($res) > 0) {
           echo '<option value="'. $row->id . '">'.$row->spname.'</option>';
        }
    }
}
?>
