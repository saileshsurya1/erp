<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_id'])) {
 // echo "<pre>"; print_r($_POST); exit;
    $id = $_POST['s_id'];
    $asset_type = $_POST['a_t'];
    $sql = "SELECT auto_serial from `aset_stock_entry`";
    $res = mysqli_query($con, $sql);
    $row = mysqli_fetch_object($res);
?>

      <?php
          // $eq = "SELECT auto_serial FROM `aset_stock_entry` GROUP BY auto_serial ORDER BY id ASC";
          // $efq = mysqli_query($con, $eq);
          
          // while ($egq = mysqli_fetch_object($efq)) {
          //   $select = '';
          //   echo '<option value="' . $egq->id . '"' . $select . '>' . $egq->auto_serial . '</option>';
          // }


          $eq = "SELECT auto_serial FROM `aset_stock_entry` GROUP BY auto_serial ORDER BY id ASC";
          $efq = mysqli_query($con, $eq);
          
          while ($egq = mysqli_fetch_object($efq)) {
            $select = '';
            
            echo '<option value="' . $egq->auto_serial . '"' . $select . '>' . $egq->auto_serial . '</option>';
          }
          ?>
   
   <?php } ?>
