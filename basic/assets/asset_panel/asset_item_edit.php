<?php require_once('../../config.php'); 
      require_once('../../auth.php');
      require_once '../../new_header.php';
?>
<?php 
if(isset($_POST['update'])) { // Update querya
   // print_r($_POST);exit;
  $id            = $_GET['id']; 
  $sub_type      = $_POST['subtype'];
  $consumable    = $_POST['consumable'];
  $description   = $_POST['desc'];
  $asset_type    = $_POST['assettype'];
  $stage_no = 0;
  $status = 0;

  $sql = mysqli_query($con, "UPDATE `aset_item_creation` SET `sub_type`='$sub_type',`consumable`='$consumable',`description`='$description',`asset_type`='$asset_type',status='$status' WHERE  id ='$id'");
  $sql1 = mysqli_query($con, $sql);

  if ($sql) {
  echo"<script>alert('Asset item Updated successfully');
                document.location.href='asset_listing.php';</script>";
}
}
?>
<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$edit_data = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id`=".$id);

$edit_value = mysqli_fetch_object($edit_data);
//echo"<pre>";print_r($edit_value);
}
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
              <h4 class="m-1"> Update Asset Item Dtls Form</h4>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
             <div class="list_icon text-right mt-1">
                 <a href="asset_listing.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
               </div>
           </div>
        </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form class="form-row" name="form" method="POST" class="forms-sample" >
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                         <label for="itemname">Item Type:</label>
                                         <select name="consumable" id="consumable" class="form-control" >
                                          <?php
                                                $get_arr_cal = mysqli_query($con, "SELECT * FROM aset_item_type ");
                                                while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                                    <option value="<?php echo $get_arr_cal_res->itemtype; ?>" <?php if($edit_value->consumable == $get_arr_cal_res->itemtype) {echo "selected";} ?>><?php echo $get_arr_cal_res->itemtype; ?></option>
                                                <?php } ?>
                                          </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                         <label for="itemname">Item Name:</label>
                                         <input class="form-control" value="<?php echo $edit_value->name; ?>" readonly>
                                        </div>
                                    </div>
                                     <div class="col-lg-3">
                                        <div class="form-group">
                                         <label for="arrear">Uom:</label>
                                         <input type="hidden" name="arrear" id = "arrear" value="<?php echo $edit_value->cId; ?>">
                                         <input class="form-control" value="<?php echo $edit_value->UOM; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                         <label for="arrear">HSN Code:</label>
                                         <input type="hidden" name="arrear" id = "arrear" value="<?php echo $edit_value->cId; ?>">
                                         <input class="form-control" value="<?php echo $edit_value->hsn; ?>" readonly>
                                        </div>
                                    </div>
                                <div class="col-lg-3">
                                       <div class="form-group">
                                          <label for="consumable">Under Sub Type</label>
                                            <select name="subtype" id="subtype" class="form-control" >
                                          <?php
                                                $get_arr_cal = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE undergrp='Type' AND grptypnm='1'");
                                                while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                                    <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->sub_type == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->subtypenm; ?></option>
                                                <?php } ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="ltr_ctg_nm1"> Description : </label>
                                        <textarea  id="desc" name="desc" class="form-control" rows="3"    style="resize:none"><?php echo $edit_value->description; ?></textarea>
                                    </div>
                                </div>
                                    <div class="col-lg-3">
                                       <div class="form-group">
                                          <label for="asettype">User Type</label>
                                           <select name="assettype" id="assettype" class="form-control" >
                                          <?php
                                                $get_arr_cal = mysqli_query($con, "SELECT * FROM aset_aset_type ");
                                                while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                                    <option value="<?php echo $get_arr_cal_res->asettype; ?>" <?php if($edit_value->asset_type == $get_arr_cal_res->asettype) {echo "selected";} ?>><?php echo $get_arr_cal_res->asettype; ?></option>
                                                <?php } ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <input type="submit" value="Update" name="update" class="btn btn-primary btn-md " id="validationForm">
                                    </div>
                                </form>
                            </div> 
                         </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php require_once('../../new_footer.php'); ?>
   <script type='text/javascript'>
$("#validationForm").click(function(){
    // Make quick references to our fields
    //alert("hiiiiiii");
    var arrear_cal = document.getElementById('arr_c').value;
    var apdate = document.getElementById('id_0').value;
    var desc = document.getElementById('desc').value;
    var remark = document.getElementById('myCheck').value;

    if( arrear_cal=="" || arrear_cal==null){
         alert("Please Select arrear calculation on");
         return false;
     }if( apdate=="" || apdate==null){
         alert("Please Enter applicable date");
         return false;
     }if( desc=="" || desc==null){
         alert("Please Enter description");
         return false;
     }if( remark=="" || remark==null){
         alert("Please Enter remark");
         return false;
     }
});
</script>

   </body>
</html>



  



  