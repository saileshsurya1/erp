<?php include("../config.php"); ?>
<?php
if(isset($_GET['module_nm'])) {
	$m_id = $_GET['module_nm'];
  $sql = "select * from `master_menu` where `parent_id`= '$m_id' AND status = '1' " ;
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
  echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->menu_nme."</option>";
    }
  }
}
if(isset($_GET['page_nm'])) {
  $m_id = $_GET['page_nm'];
  $sql = "select * from `master_menu` where `parent_id`= '$m_id' AND status = '1' " ;
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
  echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->menu_nme."</option>";
    }
  }
}
?>