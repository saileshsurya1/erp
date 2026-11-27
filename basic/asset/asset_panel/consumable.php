<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
// if(isset($_POST['s_id'])) {
//   $id = $_POST['s_id'];
//   echo "$id";exit;
//   $res = mysqli_query($con, "SELECT * from `aset_item_creation` WHERE `id`=".$id);
//   while($row = mysqli_fetch_object($res)) {
//       if(mysqli_num_rows($res) < 0) {
//         $select='selected';
//        echo $row->consumable;
//        //echo '<option value="'. $row->consumable . '"'.$select.'>'.$row->consumable.'</option>';
//       }
//     }
//     }
if(isset($_POST['s_id'])) {
$id = $_POST['s_id'];
$sql = "SELECT * from `aset_item_creation` where `id`=".$id;
$res = mysqli_query($con, $sql);
    while($row = mysqli_fetch_object($res)) {
      if(mysqli_num_rows($res) > 0) {
        // $select='selected';
    //   echo '<option value="'. $row->consumable . '"'.$select.'>'.$row->consumable.'</option>';
        echo $row->consumable;
      }
    }
}
?>


