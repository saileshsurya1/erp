<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
if(isset($_POST['s_id'])) {
  $asset_no = $_POST['s_id'];
  $query1 = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE auto_serial = '$asset_no' AND `status`='1'");

    ?>

  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-row">
     <?php
$query = "SELECT * FROM `aset_stock_assaignment` WHERE asset_no = '$asset_no'";
$queryAssigned = mysqli_query($con, "$query AND status = '1'");

if (mysqli_num_rows($queryAssigned) > 0) {
    echo "<script>alert('ASSET ALREADY ASSIGNED.');window.location.replace('manage_stock_assign.php');</script>";
} else {
    $queryAll = mysqli_query($con, "$query ORDER BY id DESC LIMIT 1");
    
    if (mysqli_num_rows($queryAll) > 0) {
        $data = mysqli_fetch_object($queryAll);
        ?>
        <label for="used">USED:</label>
        <select name="used" id="used" class="form-control select2">
            <option value="0">--Select--</option>
            <option value="1">Old</option>
            <option value="2">New</option>
        </select>
        <?php
    } else { ?>
        <label for="used">USED:</label>
        <select name="used" id="used" class="form-control select2">
            <option value="0">--Select--</option>
            <option value="1">Old</option>
            <option value="2">New</option>
        </select>
        <?php
    }
}

?>

  </div>
</div>          
 <?php  } ?>


 <script type="text/javascript">
   $(function(){    
    $('.select2').select2();
      });
</script>