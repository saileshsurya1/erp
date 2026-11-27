<?php 
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php';
   ?>
   <?php 
    if(isset($_POST['update'])) { // Update query
   $id = $_GET['id']; 
   $organisation = $_POST['org'];
   $fullname = $_POST['itemname'];
   $description = $_POST['asetname'];
   $qty = $_POST['item_qty'];
   $category = $_POST['asset_category'];
   $sub_category = $_POST['asset_subcategory'];
   $sdate = $_POST['pdate'];
   $inv_no = $_POST['att_doc_te'];
   $supplier = $_POST['supplier'];
   $godown = $_POST['godown'];
   $warrenty = $_POST['warrenty'];
   $serial_no = $_POST['serial_no'];
   $amount = $_POST['amount'];
   $created_on = date('Y-m-d H:i:s');
   $created_by = $_SESSION['ERP_SESS_ID'];
   if(isset($_FILES['att_doc'])) {
    $fname8 = pathinfo($_FILES['att_doc']['name'], PATHINFO_FILENAME);
// Returns Filename without extention  a
$exn8 = pathinfo($_FILES['att_doc']['name'], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['att_doc']['name']=='') // Returns Filename without extention  a)
{ 
  $docs8 =  '';
}
else
{
  $docs8 = $fname8.'-'.time().'.'.$exn8;
}
$target = "attinv/";
$target = $target . $docs8;
$pic=($_FILES['att_doc']['name']);
if(move_uploaded_file($_FILES['att_doc']['tmp_name'], $target)) {
    //Tells you if its all ok
  echo "The file ". basename( $_FILES['att_doc']['name']). " has been uploaded, and your information has been added to the directory";
} else {
    //Gives and error if its not
  echo "Sorry, there was a problem uploading your file.";
}
$update_file4 =  mysqli_query($con,"UPDATE `aset_stock_entry` SET `att_inv` = '$docs8' WHERE `id`='$id'");
}
else if(isset($_FILES['warrenty_att']))
{
$fname6 = pathinfo($_FILES['warrenty_att']['name'], PATHINFO_FILENAME); // Returns Filename without extention  a
$exn6 = pathinfo($_FILES['warrenty_att']['name'], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['warrenty_att']['name']=='') // Returns Filename without extention  a)
{ 
  $docs6 =  '';
}
else
{
  $docs6 = $fname6.'-'.time().'.'.$exn6;
}
// $docs6 = $fname6.'-'.time().'.'.$exn6;
$target5 = "attwar/";
$target = $target5 . $docs6;
$pic=($_FILES['warrenty_att']['name']);
if(move_uploaded_file($_FILES['warrenty_att']['tmp_name'], $target)) {
    //Tells you if its all ok
  echo "The file ". basename( $_FILES['warrenty_att']['name']). " has been uploaded, and your information has been added to the directory of warrenty";
} else {
    //Gives and error if its not
  echo "Sorry, there was a problem uploading your file of warrenty.";
}
$update_file4 =  mysqli_query($con,"UPDATE `aset_stock_entry` SET `att_war` = '$docs6' WHERE `id`='$id'");

}
// echo $created_by;

// print_r($_POST);
// $update = mysqli_query($con,"UPDATE `aset_stock_entry` SET `organisation`='$organisation',`aset_category`='$category',`aset_subcatagory`='$sub_category',`description`='$description',`date_purchase`='$sdate',`inv_no` = '$inv_no',`att_inv` = '$docs8',`supplier` = '$supplier',`godowo`='$godown',`warrenty`='$warrenty',`att_war` = '$docs6',`serial_no`='$serial_no',`amount` = '$amount',`stage`='0',`status`='0' WHERE `id` = '$id' ORDER BY id DESC LIMIT 1");
$update = mysqli_query($con,"UPDATE aset_stock_entry SET organisation='$organisation',aset_category='$category',aset_subcatagory='$sub_category',description='$description',date_purchase='$sdate',inv_no = '$inv_no',supplier = '$supplier',godowo='$godown',warrenty='$warrenty',serial_no='$serial_no',amount = '$amount',stage='0',status='0' WHERE id = '$id' ORDER BY id DESC LIMIT 1");
$qut = mysqli_query($con,"SELECT x.*, y.*  FROM  aset_stock_entry  x, aset_item_creation  y, fin_grouping_subtype  z WHERE x.id =' $id' AND x.item_name = y.id AND y.sub_type = z.id");
$ftch_dtl = mysqli_fetch_object($qut);

$subtype = $ftch_dtl->sub_type;
if($ftch_dtl->sub_type == '6') {
  $rc_name = $_POST['rc_name'];
  $chasis_no = $_POST['chasis_no'];
  $engine_no = $_POST['engine_no'];
  $rc_date = $_POST['cdate'];

  $valid_rc = $_POST['valid'];
  $ins_no = $_POST['ins_no'];
  $valid_ins = $_POST['valid_ins'];
  $poc_no = $_POST['pocc_no'];
  $maintain = $_POST['maintainance'];
  $pc_date = $_POST['valid_poc'];
  $created_on = date('Y-m-d');
  $ins_comp = $_POST['ins_com'];

// if(isset($_FILES['att']))
// {
$fname4 = pathinfo($_FILES['att']['name'], PATHINFO_FILENAME); // Returns Filename without extention  a
$exn4 = pathinfo($_FILES['att']['name'], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['att']['name']=='') // Returns Filename without extention  a)
{ 
  $docs4 = $_POST['att'];
}
else
{
  $docs4 = $fname4.'-'.time().'.'.$exn4;
}
// $docs4 = $fname4.'-'.time().'.'.$exn4;
$target2 = "ve_rc/";
$target = $target2 . $docs4 ;
$pic=($_FILES['att']['name']);
if(move_uploaded_file($_FILES['att']['tmp_name'], $target)) {
    //Tells you if its all ok
  echo "The file ". basename( $_FILES['att']['name']). " has been uploaded, and your information has been added to the directory of RC name";
} else {
    //Gives and error if its not
  echo "Sorry, there was a problem uploading your file of RC name.";
}
// $update_file1 =  mysqli_query($con,"UPDATE `aset_stock_entry_vechile` SET `rc_file` = '$docs4' WHERE `name_id`='$id'");
// }
// else if(isset($_FILES['att_ins']))
// {
$fname2 = pathinfo($_FILES['att_ins']['name'], PATHINFO_FILENAME); // Returns Filename without extention  a
$exn2 = pathinfo($_FILES['att_ins']['name'], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['att_ins']['name'] == '')
{
  $docs3 =  $_POST['att_ins'];
}
else
{
  $docs3 = $fname2.'-'.time().'.'.$exn2;

}
$target3 = "ve_ins/";
$target = $target3 . $docs3;
$pic=($_FILES['att_ins']['name']);
if(move_uploaded_file($_FILES['att_ins']['tmp_name'], $target)) {
    //Tells you if its all ok
  echo "The file ". basename( $_FILES['att_ins']['name']). " has been uploaded, and your information has been added to the directory of ins";
} else {
    //Gives and error if its not
  echo "Sorry, there was a problem uploading your file of ins.";
}
// $update_file2 =  mysqli_query($con,"UPDATE `aset_stock_entry_vechile` SET `ins_file` = '$docs3' WHERE `name_id`='$id'");




$fname3 = pathinfo($_FILES['att_poc']['name'], PATHINFO_FILENAME); // Returns Filename without extention  a
$exn3 = pathinfo($_FILES['att_poc']['name'], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
if($_FILES['att_poc']['name'] == '')
{
  $docs5 =  $_POST['att_poc'];
}
else
{
  $docs5 = $fname3.'-'.time().'.'.$exn3;
}

$target4 = "ve_poc/";
$target = $target4 . $docs5;

$pic=($_FILES['att_poc']['name']);
if(move_uploaded_file($_FILES['att_poc']['tmp_name'], $target)) {
    //Tells you if its all ok
  echo "The file ". basename( $_FILES['att_poc']['name']). " has been uploaded, and your information has been added to the directory of poc";
} else {
    //Gives and error if its not
  echo "Sorry, there was a problem uploading your file of poc.";
}
// $update_file3 =  mysqli_query($con,"UPDATE `aset_stock_entry_vechile` SET `poc_file` = '$docs5' WHERE `name_id`='$id'");
// echo"UPDATE `aset_stock_entry_vechile` SET `poc_file` = '$docs5' WHERE `name_id`='$id'";

// exit();

$update_vechile = mysqli_query($con,"UPDATE `aset_stock_entry_vechile` SET `rc_name`='$rc_name',`chasis`='$chasis_no',`engie`='$engine_no',`rc_date` = '$rc_date',`rc_valid` = '$valid_rc',`ins_no`='$ins_no',`ins_valid`='$valid_ins',`ins_comp`='$ins_comp',`poc_no`='$poc_no',`poc_valid`='$pc_date',`maintain`= '$maintain',`rc_file`='$docs4',`ins_file` = '$docs3',`poc_file`='$docs5' WHERE `name_id` = '$id' ");


$update_file_ins =  mysqli_query($con,"UPDATE `aset_update_ins` SET `attach` = '$docs3',`ins_comp` = '$ins_comp' WHERE `name_id`='$id' ORDER BY id ASC LIMIT 1");
$update_file_poc =  mysqli_query($con,"UPDATE `aset_poc_update` SET `attach` = '$docs5' WHERE `name_id`='$id' ORDER BY id ASC LIMIT 1");


if($maintain == '2')
{
  $up_query = mysqli_query($con,"SELECT * FROM `aset_stock_entry_vechile` WHERE `name_id` = '$id'");
  $up_query_data = mysqli_fetch_object($up_query);
  $vec_id = $up_query_data->id;
  echo $vec_id;
  $duration = $_POST['duration'];
// $days_interval = $_POST['days_interval'];
// $or = $_POST['or'];
// $qty_req = $_POST['QTY'];
  $kms_interval = $_POST['km_interval'];
// $present_reading_date = $_POST['present_reading'];
  $query_maintain = mysqli_query($con,"SELECT * FROM `aset_stock_entry_maintain` WHERE `status` = '1' And `vechile_id` = '$vec_id'");
  if(mysqli_num_rows($query_maintain) >0)
  {
    $update_maintain = mysqli_query($con,"UPDATE `aset_stock_entry_maintain` SET `duration`='$duration',`km_interval`='$kms_interval' WHERE `vechile_id` = '$vec_id'");
  }
  else{
    $update_maintain = mysqli_query($con,"INSERT INTO `aset_stock_entry_maintain` (`duration`,`km_interval`,`vechile_id`,`name_id`) VALUES ('$duration',' $kms_interval','$vec_id','$id')");

  }
}
}

$query_feild = mysqli_query($con,"SELECT x.*,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name= y.id AND x.id = '$id'");
$vet = mysqli_query($con,"SELECT * FROM `aset_feild_entry` WHERE sub_type_id = '$subtype' "); 

while($ftch = mysqli_fetch_object($vet))
{
  $entry = $ftch->feild_name;
  $enter = $ftch->id;
  $entry  = str_replace(' ', '_', $entry);
  $ab = $_POST[$entry];

  $query_select = mysqli_query($con,"SELECT * FROM `aset_stock_entry_other` WHERE `feild_name` = $enter AND `stock_entry_id` = '$id'");
  if (mysqli_num_rows($query_select)>0) {


    $query = "UPDATE `aset_stock_entry_other` SET `value`='$ab' WHERE `stock_entry_id` = '$id' AND `feild_name` = $enter";
    $sql = mysqli_query($con, $query);
  }
  else{


    $query = "INSERT INTO `aset_stock_entry_other` (`feild_id`,`feild_name`, `stock_entry_id`, `value`) VALUES ('$subtype',' $enter', '$id', '$ab')";
    $sql = mysqli_query($con, $query);
  }
  // echo "UPDATE `aset_stock_entry_other` SET `value`='$ab' WHERE `stock_entry_id` = '$id' AND `feild_name` = $enter";


}
 // exit();
if($update){
    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/stock_entry/stock_list_appr.php";
    $menuid = getMenuById($con,$page_url);
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $stage_no = 0;
    $status = 0;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $deptid = getdeptid($con,$sessionid);
    $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
    $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$last_id'AND x.item_name = z.id AND z.sub_type = w.id");
    $fetch_dtl = mysqli_fetch_object($vw);
    $notificationmsg = " Asset named ".$description." under item named ".$fetch_dtl->name." is RECHECKED BY ".$created_by." under stock entry waiting for 1st stage approval in your side."; //notification msg
     

    // sendWfnotification($con, $notificationmsg, $last_id, "stock", '', '',  $reciever, "asset/asset_panel/stock_list_appr.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);
    saveNotice($con, $id, "stock", '', "asset/asset_panel/stock_entry/view_stock_report.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);
    
      echo "<script>alert('Stock entry added successfully');window.location.replace('stock_list.php');</script>";
}
}
//}
?>
<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$edit_data = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE `id`=".$id);
//echo "SELECT * FROM `aset_stock_entry` WHERE `id`=".$id; exit;

$edit_value = mysqli_fetch_object($edit_data);
//echo"<pre>";print_r($edit_value);
}
?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- // Used For Auto Typing Search-->
<style type="text/css">
   .iti {
   position: relative;
   display: block;
   }
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
            <h4 class="m-1">Edit Stock Entry</h4>
         </div>
         <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
            <div class="list_icon text-right mt-1">
               <a href="stock_list.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
            </div>
         </div>
      </div>
      <?php
         if(isset($_GET['id'])) {
           $id = $_GET['id'];
           $idquery = mysqli_query($con,"SELECT x.*,y.consumable FROM `aset_stock_entry` x,aset_item_creation y WHERE  x.item_name=y.id AND x.id = '$id'");
           
           $id_fetch = mysqli_fetch_object($idquery);
           $category = $id_fetch->aset_category; 
           $subcategory = $id_fetch->aset_subcatagory;
           ?>
      <input type="hidden" name="cat_name" id="cat_name" value="<?php echo $category;?>">
      <input type="hidden" name="subcat_name" id="subcat_name" value="<?php echo $subcategory;?>">
      <input type="hidden" name="id_er" id="id_er" value="<?php echo $edit_value->id;?>">
      <?php } ?>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="itemname">Organisation:</label>
                           <select name="org" id="org" class="form-control">
                            <?php
                                $get_arr_cal = mysqli_query($con, "SELECT * FROM `prj_organisation`");
                                while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                    <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->organisation == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->organisation; ?></option>
                                <?php } ?>
                              
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="itemname">Item Name:</label>
                           <select name="itemname" id="itemname" class="form-control select2" >
                              <?php
                                $get_arr_cal = mysqli_query($con, "SELECT * FROM `aset_item_creation`");
                                while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                    <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->item_name == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->name; ?></option>
                                <?php } ?>

                           </select>
                           <!-- ID For Who given the Task -->
                           <div class="col-lg-10">
                              <h6 class="itemnamediv " id="itemnamestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="asetname">Asset Name:</label>
                           <input type="text" class="form-control" name="asetname" id="asetname" value="<?php if(isset($_GET['id'])){echo $id_fetch->description; }?>">
                        </div>
                        <div class="col-lg-10">
                           <h6 class="asetnamediv " id="asetnamestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="item_qty">QTY:</label>
                           <input type="text" class="form-control" name="item_qty" id="item_qty" value="1" readonly="readonly">
                           <!-- ID For Who given the Task -->
                        </div>
                        <?php
                           if(isset($_POST['matid'])) {
                                 $mid = $_POST['matid'];
                                 $m_qry = mysqli_query($con, "SELECT DISTINCT * FROM `prj_material` WHERE `id`=".$mid);
                                 $m_ftch = mysqli_fetch_object($m_qry);
                                   $response = array("material" => $m_ftch->material_name, "uom" => $m_ftch->uom, "hsn" => $m_ftch->hsn_code);
                                    echo json_encode($response);
                               }
                           ?>
                        <div class="col-lg-10">
                           <h6 class="item_qtydiv " id="item_qtystr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="itemtype"> Sub Type</label>
                           <!-- <input type="text" class="form-control" name="sub_type" id="sub_type" value="" readonly="" > -->
                           <select name="itemtype" id="itemtype" class="form-control" value="" readonly disabled="disabled">
                              <option value="">--Select Sub-Type--</option>
                           </select>
                           <div class="col-lg-10">
                              <h6 class="subdiv " id="substr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="assettype"> Item Type</label>
                           <!-- <input type="text" class="form-control" name="sub_type" id="sub_type" value="" readonly="" > -->
                           <!--<select name="assettype" id="assettype" class="form-control" value="" readonly disabled="disabled">-->
                           <!--   <option value=""><?php // echo $id_fetch->consumable;?></option>-->
                           <!--</select>-->
                           <select class="form-control" name="assettype" id="assettype" readonly >
                               <option value="<?php echo $id_fetch->consumable;?>"><?php echo $id_fetch->consumable;?></option>
                           </select>
                        </div>
                        <div class="col-lg-10">
                           <h6 class="descdiv " id="descstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="asset_type"> Asset Type</label>
                           <!-- <input type="text" class="form-control" name="sub_type" id="sub_type" value="" readonly="" > -->
                           <select name="asset_type" id="asset_type" class="form-control" value="" readonly >
                              <option value="">--Select Sub-Type--</option>
                           </select>
                           <div class="col-lg-10">
                              <h6 class="userdiv " id="userstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class=form-group>
                           <label for="category">Category:</label>
                           <select name="asset_category" id="asset_category" class="form-control select2" <?php if(isset($_GET['id']) && ($category != '')){ echo "disabled";}?>>
                              <?php
                                 if (isset($_GET['id']) && ($category != '') ) {
                                          // $id_er = $_GET['id'];
                                  ?>
                              <option value="<?php echo $id_fetch->aset_category ;?> " selected="selected"><?php echo $id_fetch->aset_category;?></option>
                              <?php
                                 }
                                 else{
                                 
                                 
                                  ?> 
                              <option value="">--Select Category--</option>
                              <?php
                                 }
                                 ?> 
                           </select>
                           <div class="col-lg-10">
                              <h6 class="asset_categorydiv " id="asset_categorystr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class=form-group>
                           <label for="">Sub Category:</label>
                           <select name="asset_subcategory" id="asset_subcategory" class="form-control select2"<?php if(isset($_GET['id']) && ($subcategory != '')){ echo "disabled";}?>>
                              <?php
                                 if (isset($_GET['id']) && ($subcategory != '')) {
                                             // $id_er = $_GET['id'];
                                   ?>
                              <option value="<?php echo $id_fetch->aset_subcatagory ;?> " selected="selected"><?php echo $id_fetch->aset_subcatagory;?></option>
                              <?php
                                 }
                                 else
                                 {
                                   ?>
                              <option value="">--Select Sub Category--</option>
                              <?php
                                 }
                                 ?>
                           </select>
                           <div class="col-lg-10">
                              <h6 class="asset_subcategorydiv " id="asset_subcategorystr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3">
                        <div class="form-group" id="assetcode">
                        </div>
                     </div>
                     <div class="col-lg-12" id="formload">    
                     </div>
                     <div class="col-lg-12" id="formload_vechile">    
                     </div>
                     <div class="col-lg-12">
                        <input type="submit" value="Update" name="update" id="validationForm" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
   $("#itemname").change(function(){
    // var state = $(this).val();
    var name = $("#itemname").val();
    if( name != ''){
     $.ajax({
       url:"subtype.php",
       data:{s_d:name},
       type:'POST',
       success:function(data) {
   
         var sd = $.trim(data);
         $("#itemtype").html(sd);
         get_form();
       }
     });
     
     $.ajax({
       url:"consumable.php",
       data:{s_id:name},
       type:'POST',
       success:function(data) {
        // console.log('data :- '+data);
         var sd = $.trim(data);
         $("#assettype").html(sd);
        //  document.getElementById('assettype').innerHTML=sd;
         get_form();   
       }
     });
     $.ajax({
       url:"asset_type.php",
       data:{s_id:name},
       type:'POST',
       success:function(data) {
   
         var sd = $.trim(data);
   
         $("#asset_type").html(sd);
   
         get_code(); 
   
       }
     });
     $.ajax({
       url:"add_category.php",
       data:{s_d:name},
       type:'POST',
       success:function(data) {
   
         var sd = $.trim(data);
         $("#asset_category").html(sd);
              // get_subcategory();
            }
          });
   
   }
   
   
   })
</script>
<?php
   if(isset($_GET['id']))
   {
     ?>
<script type="text/javascript">
   $(document).ready(function(){
    var name = $("#itemname").val();
    var id = $("#id_er").val();
    if( name != ''){
   
     $.ajax({
       url:"subtype.php",
       data:{s_d:name},
       type:'POST',
       success:function(data) {
        console.log(data);
         var sd = $.trim(data);
         $("#itemtype").html(sd);
         get_form();
       }
     });
   
     // $.ajax({
     //   url:"consumable.php",
     //   data:{s_id:name},
     //   type:'POST',
     //   success:function(data) {
     //     var sd = $.trim(data);
     //     $("#assettype").html(sd);
     //     //console.log(data);
     //     get_form();   
     //   }
     // });
     $.ajax({
       url:"asset_type.php",
       data:{s_id:name},
       type:'POST',
       success:function(data) {
         var sd = $.trim(data);
         $("#asset_type").html(sd);
         get_code(); 
   
       }
     });
     var category = $("#cat_name").val();
     var subcategory = $("#subcat_name").val();
   
     if(category == '' && subcategory == '')
     {
       $.ajax({
         url:"add_category.php",
         data:{s_d:name},
         type:'POST',
         success:function(data) {
           var sd = $.trim(data);
           $("#asset_category").html(sd);
            // get_subcategory();
          }
        });
     }
   }
   });
</script>
<?php
   }
   ?>
<script type="text/javascript">
   $("#asset_category").change(function(){
    get_subcategory();
   });
</script>
<script type="text/javascript">
   function get_subcategory() {
     var name = $("#itemname").val();
     var aset_category = $('#asset_category').val();
       if(aset_category != '') {
        $.ajax({
          url:"add_category.php",
          data:{s_id:name,a_t:aset_category},
          type:'POST',
          success:function(data) {
            var sd = $.trim(data);
                  //alert(sd);
                  $("#asset_subcategory").html(sd);
                }
            });
       } else {
        $("#assetcode").html('');
       }
    } 
</script>
<script type="text/javascript">
   function get_code() {
     var name = $("#itemname").val();
     var aset_type = $('#asset_type').val();
     if(aset_type == 'Admin') {
      $.ajax({
        url:"get_asset_code.php",
        data:{s_id:name,a_t:aset_type},
        type:'POST',
        success:function(data) {
          var sd = $.trim(data);
          $("#assetcode").html(sd);
        }
      });
    }
    else {
      $("#assetcode").html('');
    }
   } 
</script>
<script type="text/javascript">
   function get_form() {
     var subtype = $('#itemtype').val();
         if( subtype != ''){
           var a_name = $('#itemname').val();
           var subtype = $('#itemtype').val();
           var id = $("#id_er").val();
               $.ajax({
               url:"form1.php",
               data:{s_id:subtype,a_name:a_name,id:id},
               type:'POST',
               success:function(data) {
                 var sd = $.trim(data);
                 $("#formload").html(sd);
                 loaddate();
               }
               });
               if( subtype == '6'){
               $.ajax({
                 url:"form2.php",
                 data:{s_ty:subtype,id:id},
                 type:'POST',
                 success:function(data) {
                   var sd = $.trim(data);
                   $("#formload_vechile").html(sd);
                   loaddate();
                 }
               });
               } else{
               $("#formload_vechile").html('');
               }
               } else{
               $("#formload").html('');
               }
               }
   function loaddate() {
   $('#pdate,#cdate,#valid,#valid_ins,#valid_poc').datetimepicker({
     format:'YYYY-MM-DD',
     widgetPositioning:{
     horizontal: 'auto',
     vertical: 'bottom'
     }
   });
   }
</script>
