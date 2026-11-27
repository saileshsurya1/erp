<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_id']))
{
  $id =  $_POST['s_id'];
// echo $id;
  $query1 = mysqli_query($con,"SELECT * FROM `aset_req_details` WHERE `asset_id` = '$id' ORDER BY id DESC LIMIT 1");
  $fetch_id = mysqli_fetch_object($query1);
  $id_ftch = $fetch_id->id;
  $cql_p = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE `asset_id` ='$id_ftch' AND change_type ='1'   order by id desc  LIMIT 1,1");
                        $ftch_last = mysqli_fetch_object($cql_p);
                          $cql = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE `asset_id` = '$id_ftch' AND change_type ='1'");
                        $ftch = mysqli_fetch_object($cql);
                        $cql_t = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE `asset_id` ='$id_ftch' AND change_type ='2'   order by id desc   LIMIT 1,1");
                        $ftch_last = mysqli_fetch_object($cql_t);
                        $pql = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE `asset_id` = '$id_ftch' AND `change_type` = '2'");
$ftch = mysqli_fetch_object($pql);
$dueryer = mysqli_query($con,"SELECT x.* ,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$id '");
  $ftch_aset_no = mysqli_fetch_object($dueryer);

 if( $ftch_aset_no->sub_type == '6')
                    {
$cql = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE `asset_id` = '$id ' AND `change_type` = '1' ORDER BY`id` DESC LIMIT 1");
$ftch = mysqli_fetch_object($cql);

  ?>
<div class="row">
  <div class="col-lg-3">
    <div class="form-group">
         <label for="oil_change">Oil Changes:</label>
          <input type="checkbox" name="oil_change" id="oil_change" value="1" >
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
         <label for="last_r_km">Last Reading Km:</label>
        <input type="text" name="last_r_km" id="last_r_km" class="form-control" value="<?php if(isset($ftch->reading_km)){echo $ftch->reading_km;}?>" disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
        <label for="last_r_dt">Present Reading Km:</label>
        <input type="text" name="present_r_km" id="present_r_km" class="form-control" disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
         <label for="amount_oil">Amount:</label>
        <input type="text" name="amount_oil" id="amount_oil" class="form-control" disabled >
     </div>
  </div>
</div>
<div class="row">
  <div class="col-lg-3">
    <div class="form-group">
         <label for="last_r_dt"></label>
        <input type="hidden"  class="form-control"  disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
         <label for="last_r_dt">Last Reading Date:</label>
        <input type="text" name="last_r_dt" id="last_r_dt" class="form-control" value="<?php if(isset($ftch->reading_dt )){echo $ftch->reading_dt;}?>" disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
        <label for="present_r_dt">Present Reading Date:</label>
       <input type="text" name="present_r_dt" id="present_r_dt" class="form-control" disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
        <label for="amount_oil_dt">Amount:</label>
        <input type="text" name="amount_oil_dt" id="amount_oil_dt" class="form-control " disabled>
     </div>
  </div>
  
</div>
<?php
$pql = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE `asset_id` = '$id ' AND `change_type` = '2' ORDER BY`id` DESC LIMIT 1");
$ftch1 = mysqli_fetch_object($pql);
?>
<div class="row">
  <div class="col-lg-3">
    <div class="form-group">
         <label for="tyre_change">Tyre Changes:</label>
        <input type="checkbox" name="tyre_change" id="tyre_change" value="2" >
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
        <label for="last_r_km_tyre">Last Reading Km:</label>
        <input type="text" name="last_r_km_tyre" id="last_r_km_tyre" class="form-control" value="<?php if(isset($ftch1->reading_km )){echo $ftch1->reading_km;} ?>" disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
         <label for="last_r_dt_tyre">Present Reading Km:</label>
        <input type="text" name="present_r_km_tyre" id="present_r_km_tyre" class="form-control" disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
         <label for="amount_tyre">Amount:</label>
        <input type="text" name="amount_tyre" id="amount_tyre" class="form-control" disabled>
     </div>
  </div>
</div>
<div class ="row">
  <div class="col-lg-3">
    <div class="form-group">
         <label for="last_r_dt"></label>
        <input type="hidden"  class="form-control"  disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
         <label for="last_r_dt">Last Reading Date:</label>
        <input type="text" name="last_r_dt_tyre" id="last_r_dt_tyre" class="form-control" value="<?php if(isset($ftch1->reading_dt )){echo $ftch1->reading_dt;} ?>" disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
         <label for="present_r_dt">Present Reading Date:</label>
        <input type="text" name="present_r_dt_tyre" id="present_r_dt_tyre" class="form-control " disabled>
     </div>
  </div>
  <div class="col-lg-3">
    <div class="form-group">
         <label for="present_r_dt">Amount:</label>
        <input type="text" name="amount_tyre_dt" id="amount_tyre_dt" class="form-control " disabled>
     </div>
  </div>
</div>
<?php
}
}
?>