<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_id'])) {
  $asset_no = $_POST['s_id'];
  $query1 = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE auto_serial = '$asset_no' AND `status`='1'");

    ?>
<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-row">
      <?php
      $query2 = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE asset_no = '$asset_no' AND status = '1'");
      if(mysqli_num_rows($query1) > 0) {
        $query2 = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE asset_no = '$asset_no' AND status = '1'");
        $query3 = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE asset_no = '$asset_no' ORDER BY id DESC LIMIT 1");
        // $query3 = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE asset_no = '$asset_no'");
        $data= mysqli_fetch_object($query3);
        // echo $data->status;
        if(mysqli_num_rows($query2) > 0) {
            // echo "<i style=color:#D71313;>"."ASSET ALREADY ASSIGNED"."</i>";
           echo "<script>alert('ASSET ALREADY ASSIGNED.');window.location.replace('manage_stock_assign.php');</script>";
           
        }
       //   elseif ( $data->appr_status == 6) {
       //  //   // echo "<i style=color:#D71313;>"."ASSET NOT ASSIGNED"."</i>";
       //       echo "<script>alert('Asset till not assigned,plz assigned it through list page.');window.location.replace('manage_stock_assign.php');</script>";
       // }
        else{
          ?>
          <label for="used">USED:</label>
        <select name = "used" id="used" class="form-control">
          <option value="0">--Select--</option>
          <option value="1">Old</option>
          <option value="2">New</option>
        </select>
        <?php  } } else  {
            echo "<i style=color:#D71313;>"."NO SUCH ASSET EXIST"."</i>";
          }
          ?>
  </div>
</div>          
 <?php  } ?>